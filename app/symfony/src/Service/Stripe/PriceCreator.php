<?php

namespace App\Service\Stripe;

use App\Entity\Packaging;
use App\Service\Stripe\Interface\PriceCreatorInterface;

class PriceCreator implements PriceCreatorInterface
{
    public function __construct(private readonly string $secretKey)
    {
    }

    /**
     * @throws \Stripe\Exception\ApiErrorException
     */
    public function createPrice(Packaging $packaging, string $productId): string
    {
        $stripe = StripeClientSingleton::getInstance($this->secretKey);

        $price = $stripe->prices->create([
            'unit_amount' => (int) round($packaging->getPrice() * 100), // Stripe requires the amount in cents
            'currency' => 'eur',
            'recurring' => ['interval' => 'month'],
            'product' => $productId,
        ]);

        return $price->id;
    }
}
