<?php

namespace App\Service\Stripe;

use App\Entity\User;
use App\Service\Stripe\Interface\PaymentMethodInterface;

class PaymentMethod implements PaymentMethodInterface
{
    public function __construct(private readonly string $secretKey)
    {
    }

    /**
     * @throws \Stripe\Exception\ApiErrorException
     */
    public function createPaymentMethod(User $user): string
    {
        $stripe = StripeClientSingleton::getInstance($this->secretKey);

        $paymentMethod = $stripe->paymentMethods->create([
            'type' => 'sepa_debit',
            'sepa_debit' => [
                'iban' => 'DE89370400440532013000',
            ],
            'billing_details' => [
                'name' => $user->getUserIdentifier(),
                'email' => $user->getEmail(),
            ],
        ]);

        if (!$paymentMethod->id) {
            throw new \RuntimeException('Failed to create payment method on Stripe.');
        }

        return $paymentMethod->id;
    }
}
