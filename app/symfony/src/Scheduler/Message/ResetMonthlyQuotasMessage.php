<?php

namespace App\Scheduler\Message;

/**
 * Message pour la réinitialisation mensuelle des quotas de duplication.
 */
class ResetMonthlyQuotasMessage
{
    public function __construct(
        private readonly string $monthYear,
    ) {
    }

    public function getMonthYear(): string
    {
        return $this->monthYear;
    }
}
