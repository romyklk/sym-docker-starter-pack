<?php

declare(strict_types=1);

namespace App\Service\Translation;

use App\Entity\Post;
use App\Service\EntityTranslatableService;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Service spécialisé pour gérer les traductions des entités Post (Blog).
 * Utilise le service générique EntityTranslatableService.
 */
class PostTranslatableService
{
    /** @var array<string> */
    private const TRANSLATABLE_FIELDS = ['title', 'content', 'shortDescription'];

    public function __construct(
        private EntityTranslatableService $translatableService,
        private EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * Récupère toutes les traductions d'un post.
     *
     * @return array<string, array<string, string>>
     */
    public function getPostTranslations(Post $post): array
    {
        return $this->translatableService->getTranslations($post);
    }

    /**
     * Traduit un post dans une locale spécifique.
     *
     * @param array<string, string> $translations
     */
    public function translatePost(Post $post, string $locale, array $translations): void
    {
        $this->translatableService->translateEntity(
            $post,
            $locale,
            $translations,
            self::TRANSLATABLE_FIELDS
        );
    }

    /**
     * Récupère un post traduit dans une locale spécifique.
     */
    public function getTranslatedPost(Post $post, string $locale): Post
    {
        /** @var Post $translatedPost */
        $translatedPost = $this->translatableService->getTranslatedEntity($post, $locale);

        return $translatedPost;
    }

    /**
     * Récupère les locales disponibles pour un post.
     *
     * @return array<string>
     */
    public function getAvailableLocales(Post $post): array
    {
        return $this->translatableService->getAvailableLocales($post);
    }

    /**
     * Supprime les traductions d'un post pour une locale spécifique.
     */
    public function removePostTranslation(Post $post, string $locale): void
    {
        $this->translatableService->removeTranslation($post, $locale);
    }

    /**
     * Migre tous les posts existants vers le système de traduction.
     *
     * @return array{migrated: int, skipped: int}
     */
    public function migrateExistingPosts(string $defaultLocale = 'fr'): array
    {
        $posts = $this->entityManager->getRepository(Post::class)->findAll();

        return $this->translatableService->migrateExistingEntities(
            $posts,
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
