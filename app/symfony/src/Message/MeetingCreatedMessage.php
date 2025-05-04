<?php

namespace App\Message;

use App\Entity\Meeting;

class MeetingCreatedMessage
{
    public const TEMPLATE_MEETING_CREATED = 'emails/meeting_created.html.twig';
    public const TEMPLATE_MEETING_CREATED_ADMIN = 'emails/meeting_created_admin.html.twig';
    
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
