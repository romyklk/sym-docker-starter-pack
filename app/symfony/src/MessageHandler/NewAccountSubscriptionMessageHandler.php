<?php

namespace App\MessageHandler;

use App\Message\NewAccountSubscriptionMessage;
use App\Service\MailerService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class NewAccountSubscriptionMessageHandler
{
    public function __construct(
        private readonly MailerService $mailerService,
        private readonly ParameterBagInterface $parameterBag,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function __invoke(NewAccountSubscriptionMessage $message): void
    {
        $emailService = $this->parameterBag->get('app.email.service');
        $emailAdmin = $this->parameterBag->get('app.email.admin');
        $user = $message->getUser();

        // Envoi de l'email à l'administrateur
        $this->mailerService->send(
            'Nouvelle inscription de votre compte sur ChurchManager de votre organisation',
            $emailService,
            $emailAdmin,
            NewAccountSubscriptionMessage::TEMPLATE_NEW_ACCOUNT_SUBSCRIPTION,
            [
                'user' => $message->getUser(),
                'newPasswordNoHash' => $message->getNewPasswordNoHash(),
                'organizationName' => $message->getOrganizationName(),
                'church'=> $message ->getUser() -> getEntite(),
            ]
        );

        // Envoi de l'email de confirmation à l'utilisateur
        $this->mailerService->send(
            'Nouvelle inscription de votre compte sur ChurchManager de votre organisation',
            $emailService,
            $user->getEmail(),
            NewAccountSubscriptionMessage::TEMPLATE_NEW_ACCOUNT_SUBSCRIPTION,
            [
                'user' => $message->getUser(),
                'newPasswordNoHash' => $message->getNewPasswordNoHash(),
                'organizationName' => $message->getOrganizationName(),
                'church'=> $message ->getUser() -> getEntite(),
            ]
        );
    }
}
