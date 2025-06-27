<?php

namespace App\Controller\Api;

use App\Enum\AllowedOriginEnum;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class MapsApiKeyController extends AbstractController
{
    // Domaines autorisés pour l'API Google Maps (via enum)

    public function __construct(
        #[Autowire('%google_maps_api_key%')] private string $googleMapsApiKey,
    ) {
    }

    #[Route('/api/config/maps-api-key', name: 'app_api_config_maps_api_key', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function getMapsApiKey(Request $request): JsonResponse
    {
        // Validation de l'origine via l'objet Request Symfony
        $origin = $request->headers->get('Origin');
        $referer = $request->headers->get('Referer');
        $host = $request->getHost();

        // Vérification que la requête provient d'un domaine autorisé
        if (!$this->isOriginAllowed($origin, $host) && !$this->isRefererAllowed($referer, $host)) {
            return new JsonResponse([
                'error' => 'Access denied',
                'message' => 'Origin not allowed',
            ], 403);
        }

        // Vérification que la clé API est configurée
        if (empty($this->googleMapsApiKey)) {
            return new JsonResponse([
                'error' => 'Service unavailable',
                'message' => 'API key not configured',
            ], 503);
        }

        return new JsonResponse(['key' => $this->googleMapsApiKey]);
    }

    /**
     * Vérifie si l'origine est autorisée.
     */
    private function isOriginAllowed(?string $origin, string $host): bool
    {
        if (!$origin) {
            return false;
        }

        $parsedOrigin = parse_url($origin, PHP_URL_HOST);

        return $parsedOrigin === $host || in_array($parsedOrigin, AllowedOriginEnum::values(), true);
    }

    /**
     * Vérifie si le referer est autorisé.
     */
    private function isRefererAllowed(?string $referer, string $host): bool
    {
        if (!$referer) {
            return false;
        }

        $parsedReferer = parse_url($referer, PHP_URL_HOST);

        return $parsedReferer === $host || in_array($parsedReferer, AllowedOriginEnum::values(), true);
    }
}
