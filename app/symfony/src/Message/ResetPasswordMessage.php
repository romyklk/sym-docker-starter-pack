<?php

declare(strict_types=1);

namespace App\Message;

use App\Entity\User;
use SymfonyCasts\Bundle\ResetPassword\Model\ResetPasswordToken;

final class ResetPasswordMessage
{
    public const TEMPLATE_RESET_PASSWORD = 'emails/email_mdp_reset.html.twig';

    public function __construct(public User $user, public ResetPasswordToken $resetToken)
    {
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getResetToken(): ResetPasswordToken
    {
        return $this->resetToken;
    }
}
