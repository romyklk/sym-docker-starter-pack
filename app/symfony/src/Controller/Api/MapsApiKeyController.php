<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class MapsApiKeyController extends AbstractController
{
    public function __construct(
        #[Autowire('%google_maps_api_key%')] private string $googleMapsApiKey,
    ) {
    }

    #[Route('/api/config/maps-api-key', name: 'app_api_config_maps_api_key')]
    public function getMapsApiKey(): JsonResponse
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? null;
        $host = $_SERVER['HTTP_HOST'] ?? null;

        if (!$referer || !str_contains($referer, $host)) {
            return new JsonResponse(['error' => 'Unauthorized'], 403);
        }

        return new JsonResponse(['key' => $this->googleMapsApiKey]);
    }
}
