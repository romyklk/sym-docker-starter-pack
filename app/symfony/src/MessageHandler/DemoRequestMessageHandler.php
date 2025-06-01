<?php

namespace App\MessageHandler;

use App\Message\DemoRequestMessage;
use App\Service\MailerService;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Translation\TranslatorInterface;

#[AsMessageHandler]
final class DemoRequestMessageHandler
{
    public function __construct(
        private readonly MailerService $mailerService,
        private readonly LoggerInterface $logger,
        private readonly TranslatorInterface $translator,
        private readonly ParameterBagInterface $parameterBag,
    ) {
    }

    public function __invoke(DemoRequestMessage $message): void
    {
        $emailAdmin = $this->parameterBag->get('app.email.admin');
        $emailService = $this->parameterBag->get('app.email.service');

        $this->logger->info('Processing demo request submission', [
            'phone' => $message->getPhone(),
            'ip' => $message->getUserIp(),
        ]);

        // Envoi de l'email à l'administrateur
        $this->mailerService->send(
            $this->translator->trans('demo_request.email.admin.subject', [], 'messages'),
            $emailService,
            $emailAdmin,
            DemoRequestMessage::TEMPLATE_DEMO_REQUEST_ADMIN,
            [
                'phone' => $message->getPhone(),
                'userIp' => $message->getUserIp(),
                'userAgent' => $message->getUserAgent(),
                'referrer' => $message->getReferrer(),
                'date' => new \DateTime(),
            ]
        );

        $this->logger->info('Demo request email sent successfully');
    }
}
