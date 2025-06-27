<?php

namespace App\Message;

use App\Entity\Meeting;

class MeetingConfirmedMessage
{
    public const TEMPLATE_MEETING_CONFIRMED = 'emails/meeting_confirmed.html.twig';
    public const TEMPLATE_MEETING_CONFIRMED_ADMIN = 'emails/meeting_confirmed_admin.html.twig';

    private Meeting $meeting;

    public function __construct(Meeting $meeting)
    {
        $this->meeting = $meeting;
    }

    public function getMeeting(): Meeting
    {
        return $this->meeting;
    }
}
