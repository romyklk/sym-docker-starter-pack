<?php

declare(strict_types=1);

namespace App\Message;

use App\Entity\Invite;

final class WorshipInviteMessage
{
    public const TEMPLATE_WORSHIP_INVITE = 'emails/invitation_worship.html.twig';

    public function __construct(public Invite $invite)
    {
    }

    public function getInvite(): Invite
    {
        return $this->invite;
    }
}
