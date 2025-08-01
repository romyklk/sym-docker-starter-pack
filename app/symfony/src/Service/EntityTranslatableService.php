<?php

declare(strict_types=1);

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;
use Gedmo\Translatable\Entity\Repository\TranslationRepository;
use Gedmo\Translatable\Translatable;
use Gedmo\Translatable\TranslatableListener;

/**
 * Service générique pour gérer les traductions d'entités stockées en base de données.
 * Utilise Gedmo Translatable pour persister les traductions.
 * Respecte les principes SOLID, KISS et DRY.
 */
class EntityTranslatableService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private TranslatableListener $translatableListener,
    ) {
    }

    /**
     * Définit la locale courante pour les traductions.
     */
    public function setLocale(string $locale): void
    {
        $this->translatableListener->setTranslatableLocale($locale);
    }

    /**
     * Récupère toutes les traductions d'une entité.
     *
     * @return array<string, array<string, string>>
     */
    public function getTranslations(Translatable $entity): array
    {
        /** @var TranslationRepository $repository */
        $repository = $this->entityManager->getRepository('Gedmo\Translatable\Entity\Translation');

        return $repository->findTranslations($entity);
    }

    /**
     * Traduit une entité dans une locale spécifique.
     *
     * @param array<string, string> $translations
     * @param array<string>         $allowedFields
     */
    public function translateEntity(
        Translatable $entity,
        string $locale,
        array $translations,
        array $allowedFields = [],
    ): void {
        /** @var TranslationRepository $repository */
        $repository = $this->entityManager->getRepository('Gedmo\Translatable\Entity\Translation');

        foreach ($translations as $field => $value) {
            if (empty($allowedFields) || in_array($field, $allowedFields, true)) {
                $repository->translate($entity, $field, $locale, $value);
            }
        }

        $this->entityManager->flush();
    }

    /**
     * Récupère une entité traduite dans une locale spécifique.
     *
     * @template T of Translatable
     *
     * @param T $entity
     *
     * @return T
     */
    public function getTranslatedEntity(Translatable $entity, string $locale): Translatable
    {
        $this->setLocale($locale);
        $this->entityManager->refresh($entity);

        return $entity;
    }

    /**
     * Récupère les locales disponibles pour une entité.
     *
     * @return array<string>
     */
    public function getAvailableLocales(Translatable $entity): array
    {
        $translations = $this->getTranslations($entity);

        return array_keys($translations);
    }

    /**
     * Supprime les traductions d'une entité pour une locale spécifique.
     */
    public function removeTranslation(Translatable $entity, string $locale): void
    {
        /** @var TranslationRepository $repository */
        $repository = $this->entityManager->getRepository('Gedmo\Translatable\Entity\Translation');

        $entityClass = $entity::class;
        $entityId = method_exists($entity, 'getId') ? (string) $entity->getId() : '';

        $translations = $repository->createQueryBuilder('t')
            ->where('t.objectClass = :class')
            ->andWhere('t.foreignKey = :key')
            ->andWhere('t.locale = :locale')
            ->setParameter('class', $entityClass)
            ->setParameter('key', $entityId)
            ->setParameter('locale', $locale)
            ->getQuery()
            ->getResult();

        foreach ($translations as $translation) {
            $this->entityManager->remove($translation);
        }

        $this->entityManager->flush();
    }

    /**
     * Migre les données existantes d'une entité vers le système de traduction.
     *
     * @param array<Translatable> $entities
     * @param array<string>       $translatableFields
     *
     * @return array{migrated: int, skipped: int}
     */
    public function migrateExistingEntities(
        array $entities,
        array $translatableFields,
        string $defaultLocale = 'fr',
    ): array {
        /** @var TranslationRepository $repository */
        $repository = $this->entityManager->getRepository('Gedmo\Translatable\Entity\Translation');

        $migrated = 0;
        $skipped = 0;

        foreach ($entities as $entity) {
            $entityMigrated = false;

            foreach ($translatableFields as $field) {
                $getter = 'get'.ucfirst($field);
                if (method_exists($entity, $getter)) {
                    $value = $entity->$getter();
                    if ($value) {
                        // Vérifier si la traduction existe déjà
                        $entityClass = $entity::class;
                        $entityId = method_exists($entity, 'getId') ? (string) $entity->getId() : '';

                        $existingTranslation = $repository->createQueryBuilder('t')
                            ->where('t.objectClass = :class')
                            ->andWhere('t.foreignKey = :key')
                            ->andWhere('t.field = :field')
                            ->andWhere('t.locale = :locale')
                            ->setParameter('class', $entityClass)
                            ->setParameter('key', $entityId)
                            ->setParameter('field', $field)
                            ->setParameter('locale', $defaultLocale)
                            ->getQuery()
                            ->getOneOrNullResult();

                        if (!$existingTranslation) {
                            $repository->translate($entity, $field, $defaultLocale, $value);
                            $entityMigrated = true;
                        }
                    }
                }
            }

            if ($entityMigrated) {
                ++$migrated;
            } else {
                ++$skipped;
            }
        }

        $this->entityManager->flush();

        return [
            'migrated' => $migrated,
            'skipped' => $skipped,
        ];
    }
}
