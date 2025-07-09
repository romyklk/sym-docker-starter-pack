<?php

namespace App\Message;

use App\Entity\Contribution;

class ContributionMessage
{
    public const string TEMPLATE_CONTRIBUTION = 'emails/contribution.html.twig';

    public function __construct(
        public Contribution $contribution,
    ) {
    }

    public function getTemplate(): string
    {
        return self::TEMPLATE_CONTRIBUTION;
    }

    public function getContribution(): Contribution
    {
        return $this->contribution;
    }
}
