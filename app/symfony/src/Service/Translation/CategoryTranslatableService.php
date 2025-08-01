<?php

declare(strict_types=1);

namespace App\Service\Translation;

use App\Entity\Category;
use App\Service\EntityTranslatableService;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Service spécialisé pour gérer les traductions des entités Category.
 * Utilise le service générique EntityTranslatableService.
 */
class CategoryTranslatableService
{
    /** @var array<string> */
    private const TRANSLATABLE_FIELDS = ['name'];

    public function __construct(
        private EntityTranslatableService $translatableService,
        private EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * Récupère toutes les traductions d'une catégorie.
     *
     * @return array<string, array<string, string>>
     */
    public function getCategoryTranslations(Category $category): array
    {
        return $this->translatableService->getTranslations($category);
    }

    /**
     * Traduit une catégorie dans une locale spécifique.
     *
     * @param array<string, string> $translations
     */
    public function translateCategory(Category $category, string $locale, array $translations): void
    {
        $this->translatableService->translateEntity(
            $category,
            $locale,
            $translations,
            self::TRANSLATABLE_FIELDS
        );
    }

    /**
     * Récupère une catégorie traduite dans une locale spécifique.
     */
    public function getTranslatedCategory(Category $category, string $locale): Category
    {
        /** @var Category $translatedCategory */
        $translatedCategory = $this->translatableService->getTranslatedEntity($category, $locale);

        return $translatedCategory;
    }

    /**
     * Récupère les locales disponibles pour une catégorie.
     *
     * @return array<string>
     */
    public function getAvailableLocales(Category $category): array
    {
        return $this->translatableService->getAvailableLocales($category);
    }

    /**
     * Supprime les traductions d'une catégorie pour une locale spécifique.
     */
    public function removeCategoryTranslation(Category $category, string $locale): void
    {
        $this->translatableService->removeTranslation($category, $locale);
    }

    /**
     * Migre toutes les catégories existantes vers le système de traduction.
     *
     * @return array{migrated: int, skipped: int}
     */
    public function migrateExistingCategories(string $defaultLocale = 'fr'): array
    {
        $categories = $this->entityManager->getRepository(Category::class)->findAll();

        return $this->translatableService->migrateExistingEntities(
            $categories,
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
