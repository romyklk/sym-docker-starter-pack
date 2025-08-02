<?php

declare(strict_types=1);

namespace App\Service\Translation;

use App\Entity\Tag;
use App\Service\TranslationService;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Service spécialisé pour la traduction des entités Tag.
 * Exemple de réutilisation du service générique.
 */
class TagTranslationService
{
    private const TRANSLATABLE_FIELDS = ['name', 'description']; // Ajustez selon vos champs

    public function __construct(
        private TranslationService $translationService,
        private EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @return array<string, array<string, string>>
     */
    public function getTagTranslations(Tag $tag): array
    {
        return $this->translationService->getTranslations($tag);
    }

    /**
     * @param array<string, string> $translations
     */
    public function translateTag(Tag $tag, string $locale, array $translations): void
    {
        $this->translationService->translateEntity($tag, $locale, $translations, self::TRANSLATABLE_FIELDS);
    }

    public function getTranslatedTag(Tag $tag, string $locale): Tag
    {
        /** @var Tag $translatedTag */
        $translatedTag = $this->translationService->getTranslatedEntity($tag, $locale);

        return $translatedTag;
    }

    /**
     * @return array<string>
     */
    public function getAvailableLocales(Tag $tag): array
    {
        return $this->translationService->getAvailableLocales($tag);
    }

    public function removeTagTranslation(Tag $tag, string $locale): void
    {
        $this->translationService->removeTranslation($tag, $locale);
    }

    public function migrateExistingTags(string $defaultLocale = 'fr'): void
    {
        $tags = $this->entityManager->getRepository(Tag::class)->findAll();
        $this->translationService->migrateExistingEntities($tags, self::TRANSLATABLE_FIELDS, $defaultLocale);
    }
}
