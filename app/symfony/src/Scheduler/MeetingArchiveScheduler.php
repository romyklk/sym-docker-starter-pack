<?php

namespace App\Scheduler;

use App\Message\ArchiveExpiredMeetingsMessage;
use Symfony\Component\Scheduler\RecurringMessage;
use Symfony\Component\Scheduler\Schedule;
use Symfony\Component\Scheduler\ScheduleProviderInterface;

class MeetingArchiveScheduler implements ScheduleProviderInterface
{
    public function getSchedule(): Schedule
    {
        $schedule = new Schedule();

        // Planifier l'exécution tous les jours à 2h du matin
        $schedule->add(
            RecurringMessage::cron('0 2 * * *', new ArchiveExpiredMeetingsMessage())
        );

        return $schedule;
    }
}
