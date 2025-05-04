<?php

namespace App\Message;

use App\Entity\Meeting;

class MeetingCanceledMessage
{
    public const TEMPLATE_MEETING_CANCELED = 'emails/meeting_canceled.html.twig';
    public const TEMPLATE_MEETING_CANCELED_ADMIN = 'emails/meeting_canceled_admin.html.twig';
    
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
