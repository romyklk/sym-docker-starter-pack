<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Post;
use App\Service\EntityTranslationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/post-translations', name: 'admin_post_translations_')]
class PostTranslationController extends AbstractController
{
    public function __construct(
        private EntityTranslationService $translationService,
    ) {}

    /**
     * Affiche toutes les traductions d'un post.
     */
    #[Route('/{id}/translations', name: 'show', methods: ['GET'])]
    public function showTranslations(Post $post): JsonResponse
    {
        $translations = $this->translationService->getPostTranslations($post);
        $availableLocales = $this->translationService->getAvailableLocales($post);

        return $this->json([
            'post_id' => $post->getId(),
            'translations' => $translations,
            'available_locales' => $availableLocales,
        ]);
    }

    /**
     * Traduit un post dans une locale spécifique.
     */
    #[Route('/{id}/translate', name: 'translate', methods: ['POST'])]
    public function translatePost(Post $post, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['locale']) || !isset($data['translations'])) {
            return $this->json(['error' => 'Locale et traductions requises'], 400);
        }

        $locale = $data['locale'];
        $translations = $data['translations'];

        try {
            $this->translationService->translatePost($post, $locale, $translations);

            return $this->json([
                'success' => true,
                'message' => sprintf('Post traduit en %s avec succès', $locale),
            ]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Récupère un post traduit dans une locale spécifique.
     */
    #[Route('/{id}/locale/{locale}', name: 'get_translated', methods: ['GET'])]
    public function getTranslatedPost(Post $post, string $locale): JsonResponse
    {
        try {
            $translatedPost = $this->translationService->getTranslatedPost($post, $locale);

            return $this->json([
                'id' => $translatedPost->getId(),
                'title' => $translatedPost->getTitle(),
                'content' => $translatedPost->getContent(),
                'shortDescription' => $translatedPost->getShortDescription(),
                'locale' => $locale,
            ]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Supprime les traductions d'un post pour une locale.
     */
    #[Route('/{id}/locale/{locale}', name: 'delete_translation', methods: ['DELETE'])]
    public function deleteTranslation(Post $post, string $locale): JsonResponse
    {
        try {
            $this->translationService->removePostTranslation($post, $locale);

            return $this->json([
                'success' => true,
                'message' => sprintf('Traductions supprimées pour la locale %s', $locale),
            ]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }
}
