<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Post;
use Doctrine\ORM\EntityManagerInterface;
use Gedmo\Translatable\Entity\Repository\TranslationRepository;
use Gedmo\Translatable\TranslatableListener;

class EntityTranslationService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private TranslatableListener $translatableListener,
    ) {}

    /**
     * Définit la locale courante pour les traductions.
     */
    public function setLocale(string $locale): void
    {
        $this->translatableListener->setTranslatableLocale($locale);
    }

    /**
     * Récupère toutes les traductions d'un post.
     *
     * @return array<string, array<string, string>>
     */
    public function getPostTranslations(Post $post): array
    {
        /** @var TranslationRepository $repository */
        $repository = $this->entityManager->getRepository('Gedmo\Translatable\Entity\Translation');

        return $repository->findTranslations($post);
    }

    /**
     * Traduit un post dans une locale spécifique.
     *
     * @param array<string, string> $translations
     */
    public function translatePost(Post $post, string $locale, array $translations): void
    {
        /** @var TranslationRepository $repository */
        $repository = $this->entityManager->getRepository('Gedmo\Translatable\Entity\Translation');

        foreach ($translations as $field => $value) {
            if (in_array($field, ['title', 'content', 'shortDescription'], true)) {
                $repository->translate($post, $field, $locale, $value);
            }
        }

        $this->entityManager->flush();
    }

    /**
     * Récupère un post traduit dans une locale spécifique.
     */
    public function getTranslatedPost(Post $post, string $locale): Post
    {
        $this->setLocale($locale);
        $this->entityManager->refresh($post);

        return $post;
    }

    /**
     * Migre les données existantes vers le système de traduction.
     */
    public function migrateExistingPosts(string $defaultLocale = 'fr'): void
    {
        $posts = $this->entityManager->getRepository(Post::class)->findAll();
        /** @var TranslationRepository $repository */
        $repository = $this->entityManager->getRepository('Gedmo\Translatable\Entity\Translation');

        foreach ($posts as $post) {
            // Sauvegarde le contenu actuel comme traduction par défaut
            if ($post->getTitle()) {
                $repository->translate($post, 'title', $defaultLocale, $post->getTitle());
            }
            if ($post->getContent()) {
                $repository->translate($post, 'content', $defaultLocale, $post->getContent());
            }
            if ($post->getShortDescription()) {
                $repository->translate($post, 'shortDescription', $defaultLocale, $post->getShortDescription());
            }
        }

        $this->entityManager->flush();
    }

    /**
     * Récupère les locales disponibles pour un post.
     *
     * @return array<string>
     */
    public function getAvailableLocales(Post $post): array
    {
        /** @var TranslationRepository $repository */
        $repository = $this->entityManager->getRepository('Gedmo\Translatable\Entity\Translation');
        $translations = $repository->findTranslations($post);

        return array_keys($translations);
    }

    /**
     * Supprime les traductions d'un post pour une locale spécifique.
     */
    public function removePostTranslation(Post $post, string $locale): void
    {
        /** @var TranslationRepository $repository */
        $repository = $this->entityManager->getRepository('Gedmo\Translatable\Entity\Translation');

        $translations = $repository->createQueryBuilder('t')
            ->where('t.objectClass = :class')
            ->andWhere('t.foreignKey = :key')
            ->andWhere('t.locale = :locale')
            ->setParameter('class', Post::class)
            ->setParameter('key', (string) $post->getId())
            ->setParameter('locale', $locale)
            ->getQuery()
            ->getResult();

        foreach ($translations as $translation) {
            $this->entityManager->remove($translation);
        }

        $this->entityManager->flush();
    }
}
