<?php

namespace App\MessageHandler;

use App\Message\WaitlistMessage;
use App\Service\MailerService;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Translation\TranslatorInterface;

#[AsMessageHandler]
final class WaitlistMessageHandler
{
    public function __construct(
        private readonly MailerService $mailerService,
        private readonly LoggerInterface $logger,
        private readonly TranslatorInterface $translator,
        private readonly ParameterBagInterface $parameterBag,
    ) {
    }

    public function __invoke(WaitlistMessage $message): void
    {
        $emailAdmin = $this->parameterBag->get('app.email.admin');
        $emailService = $this->parameterBag->get('app.email.service');

        $this->logger->info('Processing waitlist registration', [
            'email' => $message->getEmail(),
        ]);

        // Envoi de l'email à l'administrateur
        $this->mailerService->send(
            $this->translator->trans('waitlist.email.admin.subject', [], 'messages'),
            $emailService,
            $emailAdmin,
            WaitlistMessage::TEMPLATE_WAITLIST_ADMIN,
            [
                'userEmail' => $message->getEmail(),
                'date' => new \DateTime(),
            ]
        );

        // Envoi de l'email de confirmation à l'utilisateur
        $this->mailerService->send(
            $this->translator->trans('waitlist.email.confirmation.subject', [], 'messages'),
            $emailService,
            $message->getEmail(),
            WaitlistMessage::TEMPLATE_WAITLIST_CONFIRMATION,
            [
                'benefits' => [
                    '30 jours d\'essai gratuit de toutes les fonctionnalités premium',
                    'Accompagnement personnalisé pour la mise en place',
                    '-20% sur votre abonnement la première année',
                ],
            ]
        );

        $this->logger->info('Waitlist registration emails sent successfully', [
            'email' => $message->getEmail(),
        ]);
    }
}
