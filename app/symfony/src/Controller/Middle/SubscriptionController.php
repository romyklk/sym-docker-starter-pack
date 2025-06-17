<?php

declare(strict_types=1);

namespace App\Controller\Middle;

use App\Entity\Packaging;
use App\Entity\User;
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

    #[Route('/middle/subscription/{id}/create', name: 'app_middle_subscription_create')]
    public function index(Packaging $packaging, Request $request): Response
    {
        $userCurrent = $this->getUser();
        if (!$userCurrent instanceof User) {
            return $this->redirectToRoute('app_middle_home');
        }

        return $this->render('middle/subscription/create.html.twig', [
            'user' => $userCurrent,
            'stripePublicKey' => $this->subscriptionManager->getPublicKey(),
            'clientSecret' => $this->subscriptionManager->createSetupIntent($userCurrent),
            'packaging' => $packaging,
        ]);
    }

    /**
     * @throws \Stripe\Exception\ApiErrorException
     */
    #[Route('/middle/subscription/valide', name: 'app_middle_subscription_valide', methods: ['POST', 'GET'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $paymentMethodId = $data['paymentMethodId'] ?? null;
        $packagingId = $data['packagingId'] ?? null;
        if (!$paymentMethodId || !$packagingId) {
            return new JsonResponse(['error' => 'Setup Intent ID and Packaging ID are required.'], Response::HTTP_BAD_REQUEST);
        }
        $userCurrent = $this->getUser();
        if (!$userCurrent instanceof User) {
            return new JsonResponse(['error' => 'User not found.'], Response::HTTP_UNAUTHORIZED);
        }

        $packaging = $this->packagingManager->getPackagingById($packagingId);
        if (!$packaging) {
            throw new \InvalidArgumentException('Packaging not found.');
        }

        $this->subscriptionManager->createSubscription($userCurrent, $packaging, $paymentMethodId);

        return new JsonResponse([
            'success' => true,
        ]);
    }

    #[Route('/middle/subscription/cancel', name: 'app_middle_subscription_cancel', methods: ['POST'])]
    public function cancel(): Response
    {
        return $this->render('middle/subscription/cancel.html.twig');
    }

    #[Route('/middle/subscription/success', name: 'app_middle_subscription_success', methods: ['GET'])]
    public function success(): Response
    {
        return $this->render('middle/subscription/success.html.twig');
    }
}
