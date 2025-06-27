<?php

namespace App\Service\Stripe;

use App\Entity\Packaging;
use App\Service\Stripe\Interface\ProductCreatorInterface;

class ProductCreator implements ProductCreatorInterface
{
    public function __construct(private readonly string $secretKey)
    {
    }

    /**
     * @throws \Stripe\Exception\ApiErrorException
     */
    public function createProduct(Packaging $packaging): string
    {
        $stripe = StripeClientSingleton::getInstance($this->secretKey);

        $product = $stripe->products->create([
            'name' => $packaging->getName() ?? '',
            'description' => 'Abonnement mensuel à '.$packaging->getName(),
        ]);

        return $product->id;
    }
}
