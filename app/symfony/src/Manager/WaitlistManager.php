<?php

namespace App\Manager;

use App\Entity\Waitlist;
use App\Message\WaitlistMessage;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class WaitlistManager
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly MessageBusInterface $messageBus,
        private readonly FlashMessageService $flashMessageService,
        private readonly TranslatorInterface $translator,
    ) {}

    /**
     * Process the waitlist form submission.
     */
    public function processWaitlistForm(Waitlist $waitlist): bool
    {
        try {
            // Enregistrer l'entité en base de données
            $this->entityManager->persist($waitlist);
            $this->entityManager->flush();

            // Envoyer le message pour traitement asynchrone (envoi d'emails)
            $this->dispatchWaitlistMessage($waitlist->getEmail());

            return true;
        } catch (\Exception $e) {
            // Log l'erreur si nécessaire
            return false;
        }
    }

    private function dispatchWaitlistMessage(string $email): void
    {
        $this->messageBus->dispatch(new WaitlistMessage($email));
    }
}
