<?php

declare(strict_types=1);

namespace App\Manager;

use App\Entity\Packaging;
use App\Entity\Subscription;
use App\Entity\User;
use App\Enum\StateSubscriptionEnum;
use App\Repository\SubscriptionRepository;
use App\Service\StripeService;
use Doctrine\ORM\EntityManagerInterface;

class SubscriptionManager
{
    public function __construct(
        private readonly StripeService $stripeService,
        private readonly EntityManagerInterface $em,
        private readonly SubscriptionRepository $subscriptionRepository,
    ) {
    }

    /**
     * @return Subscription[]
     */
    public function getSubscriptionByUser(User $user): array
    {
        return $this->subscriptionRepository->getSubscriptionByUser($user);
    }

    /**
     * @return array{subscriptionId: string}
     */
    public function createSubscription(User $user, Packaging $packaging, string $setupIntentId): array
    {
        $response = $this->stripeService->createSubscription($user, $packaging, $setupIntentId);

        // Update the user with the subscription
        $this->createSubscriptionEntity($user, $packaging, $response['subscriptionId'], $response['invoiceUrl']);

        return [
            'subscriptionId' => $response['subscriptionId'],
            'invoiceUrl' => $response['invoiceUrl'],
        ];
    }

    public function createSubscriptionEntity(
        User $user,
        Packaging $packaging,
        string $subscriptionId,
        string $invoiceUrl,
    ): void {
        $subscription = new Subscription();
        $subscription->setStatus(StateSubscriptionEnum::ACTIVE);
        $subscription->setStartedAt(new \DateTimeImmutable());
        $subscription->setEndedAt(new \DateTimeImmutable('+1 month'));
        $subscription->setPackaging($packaging);
        $subscription->setUser($user);
        $subscription->setStripeSubscription($subscriptionId);
        $subscription->setInvoiceUrl($invoiceUrl);
        $this->em->persist($subscription);
        $this->em->flush();
    }

    public function getPublicKey(): string
    {
        return $this->stripeService->getPublicKey();
    }

    public function createSetupIntent(User $user): string
    {
        $stripeCustomerId = $this->checkCustomer($user);

        return $this->stripeService->createSetupIntent($stripeCustomerId);
    }

    public function checkCustomer(User $user): string
    {
        $stripeCustomerId = $user->getStripeCustomer();

        if (null === $stripeCustomerId) {
            $stripeCustomerId = $this->stripeService->createCustomer($user);

            if ($stripeCustomerId) {
                $user->setStripeCustomer($stripeCustomerId);
                $this->em->persist($user);
                $this->em->flush();
            } else {
                throw new \RuntimeException('Failed to create Stripe customer.');
            }
        }

        return $stripeCustomerId;
    }
}
