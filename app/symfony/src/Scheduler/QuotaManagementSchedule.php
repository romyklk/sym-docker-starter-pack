<?php

namespace App\Scheduler;

use App\Scheduler\Message\ResetMonthlyQuotasMessage;
use Symfony\Component\Scheduler\Attribute\AsSchedule;
use Symfony\Component\Scheduler\RecurringMessage;
use Symfony\Component\Scheduler\Schedule;
use Symfony\Component\Scheduler\ScheduleProviderInterface;

#[AsSchedule('quota_management')]
class QuotaManagementSchedule implements ScheduleProviderInterface
{
    public function getSchedule(): Schedule
    {
        return (new Schedule())
            ->with(
                // Exécuter le 1er de chaque mois à 00:01
                RecurringMessage::cron(
                    '1 0 1 * *', // minute=1, heure=0, jour=1, mois=*, jour_semaine=*
                    new ResetMonthlyQuotasMessage((new \DateTimeImmutable())->format('Y-m'))
                ),

                // Alternative avec @monthly (minuit le 1er de chaque mois)
                // RecurringMessage::cron('@monthly', new ResetMonthlyQuotasMessage(...))
            );
    }
}
