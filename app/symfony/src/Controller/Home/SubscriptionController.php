<?php

declare(strict_types=1);

namespace App\Controller\Home;

use App\Entity\Packaging;
use App\Entity\Subscription;
use App\Exception\Subscription\EmailAlreadyExistsException;
use App\Manager\PackagingManager;
use App\Manager\SubscriptionManager;
use App\Service\SubscriptionTokenService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

final class SubscriptionController extends AbstractController
{
    public function __construct(
        private readonly SubscriptionManager $subscriptionManager,
        private readonly PackagingManager $packagingManager,
        private readonly EntityManagerInterface $entityManager,
        private readonly SubscriptionTokenService $tokenService,
        private readonly TranslatorInterface $translator,
    ) {
    }

    #[Route('/process/subscription/{id}/create/{_locale}', name: 'app_process_subscription_create')]
    public function index(Packaging $packaging): Response
    {
        return $this->render('pricing/subscription/create.html.twig', [
            'user' => null,
            'stripePublicKey' => $this->subscriptionManager->getPublicKey(),
            'packaging' => $packaging,
        ]);
    }

    #[Route('/process/subscription/valide/{_locale}', name: 'app_process_subscription_valide', methods: ['POST', 'GET'])]
    public function create(Request $request): JsonResponse|Response
    {
        try {
            $data = json_decode($request->getContent(), true);

            $paymentMethodId = $data['paymentMethodId'] ?? null;
            $packagingId = $data['packagingId'] ?? null;
            if (!$paymentMethodId || !$packagingId) {
                return new JsonResponse(['error' => 'Payment Method ID and Packaging ID are required.'], Response::HTTP_BAD_REQUEST);
            }

            $packaging = $this->packagingManager->getPackagingById($packagingId);
            if (!$packaging) {
                return new JsonResponse(['error' => 'Package not found.'], Response::HTTP_NOT_FOUND);
            }

            $response = $this->subscriptionManager->createNewOrganizationByAccount($data);

            if (!isset($response['user'])) {
                return new JsonResponse(['error' => 'User creation failed.'], Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            // Créer l'abonnement avec le Payment Method directement
            $subscriptionResult = $this->subscriptionManager->createSubscription($response['user'], $packaging, $paymentMethodId, null);

            // Récupérer la subscription créée depuis la BDD
            $user = $response['user'];
            $subscriptions = $this->subscriptionManager->getSubscriptionByUser($user);
            $subscription = $subscriptions[0] ?? null; // La plus récente

            if (!$subscription) {
                return new JsonResponse(['error' => 'Subscription creation failed.'], Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            // Générer un token unique pour la page de succès
            $successToken = $this->tokenService->generateSuccessToken($subscription);

            // Nettoyer la session et stocker uniquement le minimum nécessaire
            $request->getSession()->set('subscription_data', [
                'user' => [
                    'firstname' => $data['firstname'],
                    'lastname' => $data['lastname'],
                    'email' => $data['email'],
                ],
                'created_at' => new \DateTime(),
            ]);

            return new JsonResponse([
                'success' => true,
                'redirectUrl' => $this->generateUrl('app_process_subscription_success', ['token' => $successToken]),
            ]);
        } catch (EmailAlreadyExistsException $e) {
            // Ajouter le message flash pour affichage via le système existant
            $existingUser = $e->getExistingUser();
            $this->addFlash('danger', $this->translator->trans('subscription.email_already_exists', [
                '%email%' => $existingUser->getEmail(),
            ], 'subscription'));

            // Retourner une instruction pour recharger la page et afficher le flash message
            return new JsonResponse([
                'error' => 'email_exists',
                'action' => 'reload_page',
                'loginUrl' => $this->generateUrl('app_login'),
            ], Response::HTTP_CONFLICT);
        } catch (\Exception $e) {
            return new JsonResponse([
                'error' => $this->translator->trans('subscription.technical_error', [], 'subscription'),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/process/subscription/cancel/{token}/{_locale}', name: 'app_process_subscription_cancel', methods: ['GET'])]
    public function cancel(Request $request, string $token): Response
    {
        // Valider le token d'annulation
        $tokenData = $this->tokenService->validateAndConsumeCancelToken($token);

        if (!$tokenData) {
            $this->addFlash('error', $this->translator->trans('subscription.invalid_cancel_link', [], 'subscription'));

            return $this->redirectToRoute('app_home');
        }

        return $this->render('pricing/subscription/cancel.html.twig', [
            'userEmail' => $tokenData['user_email'],
        ]);
    }

    #[Route('/process/subscription/success/{token}/{_locale}', name: 'app_process_subscription_success', methods: ['GET'])]
    public function success(Request $request, string $token): Response
    {
        // Valider le token d'accès unique
        $tokenData = $this->tokenService->validateAndConsumeSuccessToken($token);

        if (!$tokenData) {
            $this->addFlash('error', $this->translator->trans('subscription.invalid_confirmation_link', [], 'subscription'));

            return $this->redirectToRoute('app_home');
        }

        // Récupérer la subscription depuis la BDD avec le token validé
        $subscription = $this->entityManager->getRepository(Subscription::class)
            ->find($tokenData['subscription_id']);

        if (!$subscription) {
            $this->addFlash('error', $this->translator->trans('subscription.subscription_not_found', [], 'subscription'));

            return $this->redirectToRoute('app_home');
        }

        $packaging = $subscription->getPackaging();
        $user = $subscription->getUser();

        // Données de session pour les informations utilisateur (fallback si nécessaire)
        $sessionData = $request->getSession()->get('subscription_data', []);

        return $this->render('pricing/subscription/success.html.twig', [
            'subscription' => $subscription,
            'packaging' => $packaging,
            'user' => $user,
            'sessionData' => $sessionData,
        ]);
    }
}
