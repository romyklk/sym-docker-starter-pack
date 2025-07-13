<?php

namespace App\Message;

use App\Entity\User;

final class NewMemberMessage
{
    // Template pour le nouvel utilisateur
    public const TEMPLATE_NEW_MEMBER = 'emails/creat_member_count_link.html.twig';

    // Template pour l’administrateur
    public const TEMPLATE_ADMIN_NOTIFICATION = 'emails/creat_member_count_link_admin.html.twig';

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
