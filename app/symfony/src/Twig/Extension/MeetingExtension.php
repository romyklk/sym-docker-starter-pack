<?php

namespace App\Twig\Extension;

use App\Entity\Meeting;
use App\Manager\MeetingManager;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class MeetingExtension extends AbstractExtension
{
    public function __construct(
        private MeetingManager $meetingManager,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('is_meeting_expired', [$this, 'isMeetingExpired']),
        ];
    }

    /**
     * Vérifie si un meeting est expiré.
     */
    public function isMeetingExpired(Meeting $meeting): bool
    {
        return $this->meetingManager->isMeetingExpired($meeting);
    }
}
