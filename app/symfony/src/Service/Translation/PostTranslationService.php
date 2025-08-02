<?php

declare(strict_types=1);

namespace App\Service\Translation;

use App\Entity\Post;
use App\Service\TranslationService;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Service spécialisé pour la traduction des entités Post.
 * Utilise le service générique TranslationService (principe DRY).
 */
class PostTranslationService
{
    private const TRANSLATABLE_FIELDS = ['title', 'content', 'shortDescription'];

    public function __construct(
        private TranslationService $translationService,
        private EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @return array<string, array<string, string>>
     */
    public function getPostTranslations(Post $post): array
    {
        return $this->translationService->getTranslations($post);
    }

    /**
     * @param array<string, string> $translations
     */
    public function translatePost(Post $post, string $locale, array $translations): void
    {
        $this->translationService->translateEntity($post, $locale, $translations, self::TRANSLATABLE_FIELDS);
    }

    public function getTranslatedPost(Post $post, string $locale): Post
    {
        /** @var Post $translatedPost */
        $translatedPost = $this->translationService->getTranslatedEntity($post, $locale);

        return $translatedPost;
    }

    /**
     * @return array<string>
     */
    public function getAvailableLocales(Post $post): array
    {
        return $this->translationService->getAvailableLocales($post);
    }

    public function removePostTranslation(Post $post, string $locale): void
    {
        $this->translationService->removeTranslation($post, $locale);
    }

    public function migrateExistingPosts(string $defaultLocale = 'fr'): void
    {
        $posts = $this->entityManager->getRepository(Post::class)->findAll();
        $this->translationService->migrateExistingEntities($posts, self::TRANSLATABLE_FIELDS, $defaultLocale);
    }
}
