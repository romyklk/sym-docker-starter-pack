<?php

namespace App\Twig\Runtime;

use App\Entity\Subscription;
use Twig\Extension\RuntimeExtensionInterface;

class AppRuntime implements RuntimeExtensionInterface
{
    public function __construct()
    {
    }

    public function calculateSubscriptionProgress(Subscription $subscription): float
    {
        $now = new \DateTime();
        $start = $subscription->getDateStart()->getTimestamp();
        $end = $subscription->getDateEnd()->getTimestamp();
        $nowTimestamp = $now->getTimestamp();

        if ($nowTimestamp < $start) {
            return 0; // Pas encore commencé
        }

        if ($nowTimestamp > $end) {
            return 100; // Déjà terminé
        }

        $totalDuration = $end - $start;
        $elapsed = $nowTimestamp - $start;
        $progress = ($elapsed / $totalDuration) * 100;

        return max(0, min(100, $progress));
    }
}
