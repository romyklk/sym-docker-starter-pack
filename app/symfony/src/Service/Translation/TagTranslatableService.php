<?php

declare(strict_types=1);

namespace App\Service\Translation;

use App\Entity\Tag;
use App\Service\EntityTranslatableService;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Service spécialisé pour gérer les traductions des entités Tag.
 * Utilise le service générique EntityTranslatableService.
 */
class TagTranslatableService
{
    /** @var array<string> */
    private const TRANSLATABLE_FIELDS = ['name'];

    public function __construct(
        private EntityTranslatableService $translatableService,
        private EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * Récupère toutes les traductions d'un tag.
     *
     * @return array<string, array<string, string>>
     */
    public function getTagTranslations(Tag $tag): array
    {
        return $this->translatableService->getTranslations($tag);
    }

    /**
     * Traduit un tag dans une locale spécifique.
     *
     * @param array<string, string> $translations
     */
    public function translateTag(Tag $tag, string $locale, array $translations): void
    {
        $this->translatableService->translateEntity(
            $tag,
            $locale,
            $translations,
            self::TRANSLATABLE_FIELDS
        );
    }

    /**
     * Récupère un tag traduit dans une locale spécifique.
     */
    public function getTranslatedTag(Tag $tag, string $locale): Tag
    {
        /** @var Tag $translatedTag */
        $translatedTag = $this->translatableService->getTranslatedEntity($tag, $locale);

        return $translatedTag;
    }

    /**
     * Récupère les locales disponibles pour un tag.
     *
     * @return array<string>
     */
    public function getAvailableLocales(Tag $tag): array
    {
        return $this->translatableService->getAvailableLocales($tag);
    }

    /**
     * Supprime les traductions d'un tag pour une locale spécifique.
     */
    public function removeTagTranslation(Tag $tag, string $locale): void
    {
        $this->translatableService->removeTranslation($tag, $locale);
    }

    /**
     * Migre tous les tags existants vers le système de traduction.
     *
     * @return array{migrated: int, skipped: int}
     */
    public function migrateExistingTags(string $defaultLocale = 'fr'): array
    {
        $tags = $this->entityManager->getRepository(Tag::class)->findAll();

        return $this->translatableService->migrateExistingEntities(
            $tags,
            self::TRANSLATABLE_FIELDS,
            $defaultLocale
        );
    }

    /**
     * Définit la locale courante pour les traductions.
     */
    public function setLocale(string $locale): void
    {
        $this->translatableService->setLocale($locale);
    }
}
