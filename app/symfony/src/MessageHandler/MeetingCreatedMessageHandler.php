<?php

namespace App\MessageHandler;

use App\Message\MeetingCreatedMessage;
use App\Service\MailerService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class MeetingCreatedMessageHandler
{
    public function __construct(
        private readonly MailerService $mailerService,
        private readonly ParameterBagInterface $parameterBag,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function __invoke(MeetingCreatedMessage $message): void
    {
        $emailAdmin = $this->parameterBag->get('app.email.admin');
        $emailService = $this->parameterBag->get('app.email.service');
        
        $meeting = $message->getMeeting();
        
        // Déterminer l'adresse email du destinataire
        $recipientEmail = null;
        $recipientName = null;
        
        // Si le meeting a un email spécifié dans le formulaire
        if ($meeting->getEmail()) {
            $recipientEmail = $meeting->getEmail();
            $recipientName = $meeting->getFirstName() . ' ' . $meeting->getLastName();
        } 
        // Sinon, si le meeting est associé à un membre
        elseif ($meeting->getMember() && $meeting->getMember()->getEmail()) {
            $recipientEmail = $meeting->getMember()->getEmail();
            $recipientName = $meeting->getMember()->getFirstName() . ' ' . $meeting->getMember()->getLastName();
        }
        
        // Si aucun email n'a été trouvé, on ne peut pas envoyer d'email
        if (!$recipientEmail) {
            return;
        }
        
        // Envoi de l'email à l'utilisateur
        $this->mailerService->send(
            'Confirmation de votre demande de rendez-vous',
            $emailService,
            $recipientEmail,
            MeetingCreatedMessage::TEMPLATE_MEETING_CREATED,
            [
                'meeting' => $meeting,
                'name' => $recipientName ?: 'Utilisateur'
            ]
        );
        
        // Si le rendez-vous a une entité, on envoie également un email aux administrateurs
        if ($meeting->getEntite()) {
            $this->mailerService->send(
                'Nouvelle demande de rendez-vous - ' . $meeting->getSubject(),
                $emailService,
                $emailAdmin,
                MeetingCreatedMessage::TEMPLATE_MEETING_CREATED_ADMIN,
                [
                    'meeting' => $meeting,
                    'name' => $recipientName ?: 'Utilisateur',
                    'recipient_email' => $recipientEmail
                ]
            );
        }
    }
}

