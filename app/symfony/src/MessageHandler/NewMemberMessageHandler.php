<?php

namespace App\MessageHandler;

use App\Message\NewMemberMessage;
use App\Service\MailerService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class NewMemberMessageHandler
{
    public function __construct(
        private readonly MailerService $mailerService,
        private readonly ParameterBagInterface $parameterBag,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function __invoke(NewMemberMessage $message): void
    {
        $emailService = $this->parameterBag->get('app.email.service');
        $emailAdmin = $this->parameterBag->get('app.email.admin');
        $user = $message->getUser();

        // Utilisation des constantes pour les templates Twig
        $adminTemplate = NewMemberMessage::TEMPLATE_ADMIN_NOTIFICATION;
        $userTemplate = NewMemberMessage::TEMPLATE_NEW_MEMBER;

        // Envoi de l'e-mail à l'administrateur
        $this->mailerService->send(
            'Nouvelle inscription dans votre compte Church Manager',
            $emailService,
            $emailAdmin,
            $adminTemplate,
            [
                'user' => $user,
                'newPasswordNoHash' => $message->getNewPasswordNoHash(),
                'organizationName' => $message->getOrganizationName(),
                'church' => $user->getEntite(),
            ]
        );

        // Envoi de l'e-mail à l'utilisateur
        $this->mailerService->send(
            'Bienvenue sur Church Manager, votre compte a été créé !' ,
            $emailService,
            $user->getEmail(),
            $userTemplate,
            [
                'user' => $user,
                'newPasswordNoHash' => $message->getNewPasswordNoHash(),
                'organizationName' => $message->getOrganizationName(),
                'church' => $user->getEntite(),
            ]
        );
    }
}
