<?php

namespace App\MessageHandler;

use App\Message\ContributionMessage;
use App\Service\MailerService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class ContributionMessageHandler
{
    public function __construct(
        private MailerService $mailerService,
        private ParameterBagInterface $parameterBag,
    ) {
    }

    public function __invoke(ContributionMessage $message): void
    {
        $emailAdmin = $this->parameterBag->get('app.email.admin');
        $emailService = $this->parameterBag->get('app.email.service');

        $contribution = $message->getContribution();

        $this->mailerService->send(
            'Nouvelle contribution enregistrée : '.$contribution->getName(),
            $emailAdmin,
            $emailService,
            $message->getTemplate(),
            [
                'name' => $contribution->getName(),
                'balance' => $contribution->getBalance(),
                'targetBalance' => $contribution->getTargetBalance(),
                'createdAt' => $contribution->getCreatedAt(),
                'createdBy' => $contribution->getCreatedBy()?->getEmail(),
            ]
        );
    }
}
