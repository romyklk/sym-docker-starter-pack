<?php

declare(strict_types=1);

namespace App\Controller\Home;

use App\Entity\Packaging;
use App\Manager\PackagingManager;
use App\Manager\SubscriptionManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SubscriptionController extends AbstractController
{
    public function __construct(
        private readonly SubscriptionManager $subscriptionManager,
        private readonly PackagingManager $packagingManager,
    ) {
    }

    #[Route('/process/subscription/{id}/create', name: 'app_process_subscription_create')]
    public function index(Packaging $packaging): Response
    {
        return $this->render('pricing/subscription/create.html.twig', [
            'user' => null,
            'stripePublicKey' => $this->subscriptionManager->getPublicKey(),
            'clientSecret' => $this->subscriptionManager->createSetupIntent(null),
            'packaging' => $packaging,
        ]);
    }

    /**
     * @throws \Stripe\Exception\ApiErrorException
     */
    #[Route('/process/subscription/valide', name: 'app_process_subscription_valide', methods: ['POST', 'GET'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $paymentMethodId = $data['paymentMethodId'] ?? null;
        $packagingId = $data['packagingId'] ?? null;
        if (!$paymentMethodId || !$packagingId) {
            return new JsonResponse(['error' => 'Setup Intent ID and Packaging ID are required.'], Response::HTTP_BAD_REQUEST);
        }

        $packaging = $this->packagingManager->getPackagingById($packagingId);
        if (!$packaging) {
            throw new \InvalidArgumentException('Packaging not found.');
        }

        $response = $this->subscriptionManager->createNewOrganizationByAccount($data);

        if (!isset($response['user'])) {
            return new JsonResponse(['error' => 'User creation failed.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $this->subscriptionManager->createSubscription($response['user'], $packaging, $paymentMethodId);

        return new JsonResponse([
            'success' => true,
        ]);
    }

    #[Route('/process/subscription/cancel', name: 'app_process_subscription_cancel', methods: ['POST'])]
    public function cancel(): Response
    {
        return $this->render('pricing/subscription/cancel.html.twig');
    }

    #[Route('/process/subscription/success', name: 'app_process_subscription_success', methods: ['GET'])]
    public function success(): Response
    {
        return $this->render('pricing/subscription/success.html.twig');
    }
}
