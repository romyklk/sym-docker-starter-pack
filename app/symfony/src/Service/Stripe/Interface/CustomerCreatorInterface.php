<?php

namespace App\Service\Stripe\Interface;

use App\Entity\User;

/**
 * Interface CustomerCreatorInterface.
 *
 * @author Jonathan Kablan
 */
interface CustomerCreatorInterface
{
    public function createCustomer(User $user): string;
}
