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
            new TwigFunction('can_cancel_meeting', [$this, 'canCancelMeeting']),
        ];
    }

    public function canCancelMeeting(Meeting $meeting): bool
    {
        return $this->meetingManager->canCancelMeeting($meeting);
    }
}
