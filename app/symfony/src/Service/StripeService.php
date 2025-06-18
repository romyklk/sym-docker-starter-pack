<?php

namespace App\Service;

use App\Entity\Packaging;
use App\Entity\User;
use App\Service\Stripe\Interface\CustomerCreatorInterface;
use App\Service\Stripe\Interface\PaymentMethodInterface;
use App\Service\Stripe\Interface\PaymentSetupInterface;
use App\Service\Stripe\Interface\PriceCreatorInterface;
use App\Service\Stripe\Interface\ProductCreatorInterface;
use App\Service\Stripe\Interface\SubscriptionCreatorInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class StripeService
{
    public function __construct(
        private readonly ProductCreatorInterface $productCreator,
        private readonly PriceCreatorInterface $priceCreator,
        private readonly SubscriptionCreatorInterface $subscriptionCreator,
        private readonly PaymentSetupInterface $paymentSetup,
        private readonly PaymentMethodInterface $paymentMethod,
        private readonly CustomerCreatorInterface $customerCreator,
        private readonly ParameterBagInterface $parameterBag,
    ) {
    }

    /**
     * @return array{productId: string, priceId: string}
     */
    public function createProductAndPrice(Packaging $packaging): array
    {
        // Create the product in Stripe
        $productId = $this->productCreator->createProduct($packaging);

        if ($packaging->getPrice() <= 0) {
            throw new \InvalidArgumentException('The price must be greater than 0.');
        }

        // Create the price for the product
        $priceId = $this->priceCreator->createPrice($packaging, $productId);

        return [
            'productId' => $productId,
            'priceId' => $priceId,
        ];
    }

    /**
     * @return array{subscriptionId: string, invoiceUrl: string}
     *                                                           Creates a subscription for the given user and packaging
     */
    public function createSubscription(User $user, Packaging $packaging, ?string $setupIntentId, ?string $paymentMethod): array
    {
        // Create the subscription in Stripe
        $subscription = $this->subscriptionCreator->createSubscription($user, $packaging, $setupIntentId, $paymentMethod);

        return [
            'subscriptionId' => $subscription['subscriptionId'],
            'invoiceUrl' => $subscription['invoiceUrl'],
        ];
    }

    /**
     * @return string
     *                Creates a setup intent for the given Stripe customer ID
     */
    public function createSetupIntent(string $stripeCustomerId): string
    {
        // Create the setup intent in Stripe
        $setupIntent = $this->paymentSetup->createSetupIntent($stripeCustomerId);

        return $setupIntent;
    }

    public function createCustomer(User $user): string
    {
        return $this->customerCreator->createCustomer($user);
    }

    public function createPaymentMethod(User $user): string
    {
        return $this->paymentMethod->createPaymentMethod($user);
    }

    public function getPublicKey(): string
    {
        $value = $this->parameterBag->get('app.stripe.apiKey.public');

        if (!is_string($value)) {
            throw new \UnexpectedValueException('Stripe public key must be a string.');
        }

        return $value;
    }
}
