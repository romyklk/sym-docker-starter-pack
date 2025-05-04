<?php

namespace App\MessageHandler;

use App\Message\MeetingCanceledMessage;
use App\Service\MailerService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class MeetingCanceledMessageHandler
{

    public function __construct(
        private readonly MailerService $mailerService,
        private readonly ParameterBagInterface $parameterBag,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function __invoke(MeetingCanceledMessage $message): void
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
            'Confirmation d\'annulation de votre rendez-vous',
            $emailService,
            $recipientEmail,
            MeetingCanceledMessage::TEMPLATE_MEETING_CANCELED,
            [
                'meeting' => $meeting,
                'name' => $recipientName ?: 'Utilisateur'
            ]
        );
        
        // Si le rendez-vous a une entité, on envoie également un email aux administrateurs
        if ($meeting->getEntite()) {
            $this->mailerService->send(
                'Annulation d\'un rendez-vous - ' . $meeting->getSubject(),
                $emailService,
                $emailAdmin,
                MeetingCanceledMessage::TEMPLATE_MEETING_CANCELED_ADMIN,
                [
                    'meeting' => $meeting,
                    'name' => $recipientName ?: 'Utilisateur',
                    'recipient_email' => $recipientEmail
                ]
            );
        }
    }
}
