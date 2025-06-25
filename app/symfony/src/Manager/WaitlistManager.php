<?php

namespace App\Manager;

use App\Entity\Waitlist;
use App\Message\WaitlistMessage;
use App\Repository\WaitlistRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

class WaitlistManager
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly MessageBusInterface $messageBus,
        private readonly WaitlistRepository $waitlistRepository,
    ) {
    }

    /**
     * Process the waitlist form submission.
     * Returns an array with success status and message.
     *
     * @return array{success: bool, message: string, email: string}
     */
    public function processWaitlistForm(Waitlist $waitlist): array
    {
        try {
            // Vérifier si l'email existe déjà
            if ($this->waitlistRepository->emailExists($waitlist->getEmail())) {
                return [
                    'success' => false,
                    'message' => 'already_exists',
                    'email' => $waitlist->getEmail(),
                ];
            }

            $this->entityManager->persist($waitlist);
            $this->entityManager->flush();

            $this->dispatchWaitlistMessage($waitlist->getEmail());

            return [
                'success' => true,
                'message' => 'registration_success',
                'email' => $waitlist->getEmail(),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'registration_error',
                'email' => $waitlist->getEmail(),
            ];
        }
    }

    private function dispatchWaitlistMessage(string $email): void
    {
        $this->messageBus->dispatch(new WaitlistMessage($email));
    }
}
