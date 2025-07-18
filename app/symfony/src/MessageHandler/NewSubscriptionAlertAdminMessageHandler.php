<?php

namespace App\MessageHandler;

use App\Message\NewSubscriptionAlertAdminMessage;
use App\Service\MailerService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class NewSubscriptionAlertAdminMessageHandler
{
    public function __construct(
        private readonly MailerService $mailerService,
        private readonly ParameterBagInterface $parameterBag,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function __invoke(NewSubscriptionAlertAdminMessage $message): void
    {
        $emailService = $this->parameterBag->get('app.email.service');
        $emailAdmin = $this->parameterBag->get('app.email.admin');

        // Envoi de l'email de félicitation à l'administrateur
        $this->mailerService->send(
            'Félicitations ! Nouvelle souscription sur ChurchManager',
            $emailService,
            $emailAdmin,
            NewSubscriptionAlertAdminMessage::TEMPLATE_NEW_SUBSCRIPTION_ALERT_ADMIN,
            [
                'user' => $message->getUser(),
                'organizationName' => $message->getOrganizationName(),
                'subscriptionDate' => $message->getSubscriptionDate(),
            ]
        );
    }
}
