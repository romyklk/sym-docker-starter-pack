<?php

namespace App\Twig\Runtime;

use App\Entity\User;
use App\Entity\GroupMember;
use Twig\Extension\RuntimeExtensionInterface;

class AvatarRuntime implements RuntimeExtensionInterface
{
    public const AVATAR_PATH = 'https://api.dicebear.com/8.x/initials/png?seed=';

    public function __construct()
    {
        // Inject dependencies if needed
    }

    public function showAvatar(User $user): string
    {
        return self::AVATAR_PATH.$user->getFirstName().'+'.$user->getLastName();
    }

    public function showLogo(GroupMember $groupMember): string
    {
        return self::AVATAR_PATH . $groupMember->getName();
    }



}
