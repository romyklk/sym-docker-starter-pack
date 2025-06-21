<?php

namespace App\MessageHandler;

use App\Message\ContactMessage;
use App\Service\MailerService;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Translation\TranslatorInterface;

#[AsMessageHandler]
final class ContactMessageHandler
{
    public function __construct(
        private readonly MailerService $mailerService,
        private readonly LoggerInterface $logger,
        private readonly TranslatorInterface $translator,
        private readonly ParameterBagInterface $parameterBag,
    ) {
    }

    public function __invoke(ContactMessage $message): void
    {
        $emailAdmin = $this->parameterBag->get('app.email.admin');
        $emailService = $this->parameterBag->get('app.email.service');

        $this->logger->info('Processing contact form submission', [
            'email' => $message->getEmail(),
            'service_type' => $message->getServiceType(),
        ]);

        // Envoi de l'email à l'administrateur
        $this->mailerService->send(
            $this->translator->trans('waitlist.contact.you_receive', [], 'waitlist'),
            $emailService,
            $emailAdmin,
            ContactMessage::TEMPLATE_CONTACT_ADMIN,
            [
                'firstName' => $message->getFirstName(),
                'lastName' => $message->getLastName(),
                'userEmail' => $message->getEmail(),
                'phone' => $message->getNumber(),
                'serviceType' => $message->getServiceType(),
                'message' => $message->getMessage(),
            ]
        );

        // Envoi de l'email de confirmation à l'utilisateur
        $this->mailerService->send(
            $this->translator->trans('waitlist.contact.email.confirmation.subject', [], 'waitlist'),
            $emailService,
            $message->getEmail(),
            ContactMessage::TEMPLATE_CONTACT_CONFIRMATION,
            [
                'firstName' => $message->getFirstName(),
                'lastName' => $message->getLastName(),
                'serviceType' => $message->getServiceType(),
            ]
        );

        $this->logger->info('Contact form emails sent successfully', [
            'email' => $message->getEmail(),
        ]);
    }
}
