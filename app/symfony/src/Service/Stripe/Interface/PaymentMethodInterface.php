<?php

namespace App\Service\Stripe\Interface;

use App\Entity\User;

/**
 * Interface PaymentMethodInterface.
 *
 * @author Jonathan Kablan
 */
interface PaymentMethodInterface
{
    public function createPaymentMethod(User $user): string;
}
