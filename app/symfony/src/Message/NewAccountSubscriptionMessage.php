<?php

namespace App\Message;

use App\Entity\User;

final class NewAccountSubscriptionMessage
{
    public const string TEMPLATE_NEW_ACCOUNT_SUBSCRIPTION = 'emails/new_account_subscription.html.twig';
    // public const string TEMPLATE_NEW_SUBS_ALERT_ADMIN = 'emails/new_alert_subscription.html.twig';
    private string $newPasswordNoHash;
    private User $user;
    private string $organizationName;

    public function __construct(User $user, string $newPasswordNoHash = '', string $organizationName = '')
    {
        $this->user = $user;
        $this->newPasswordNoHash = $newPasswordNoHash;
        $this->organizationName = $organizationName;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getNewPasswordNoHash(): string
    {
        return $this->newPasswordNoHash;
    }

    public function getOrganizationName(): string
    {
        return $this->organizationName;
    }
}
