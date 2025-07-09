<?php

namespace App\Message;

use App\Entity\User;

final class NewMemberMessage
{
    public const string TEMPLATE_NEW_MEMBER = 'emails/email_registration_manuel.html.twig';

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
