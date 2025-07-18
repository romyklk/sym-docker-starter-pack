<?php

namespace App\Message;

use App\Entity\User;

class NewSubscriptionAlertAdminMessage
{
    public const TEMPLATE_NEW_SUBSCRIPTION_ALERT_ADMIN = 'emails/new_alert_subscription.html.twig';

    public function __construct(
        private readonly User $user,
        private readonly string $organizationName,
        private readonly \DateTimeInterface $subscriptionDate,
    ) {
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getOrganizationName(): string
    {
        return $this->organizationName;
    }

    public function getSubscriptionDate(): \DateTimeInterface
    {
        return $this->subscriptionDate;
    }
}
