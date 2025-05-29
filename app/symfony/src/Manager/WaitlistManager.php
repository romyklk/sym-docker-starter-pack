<?php

namespace App\Manager;

use App\Entity\Waitlist;
use App\Message\WaitlistMessage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

class WaitlistManager
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly MessageBusInterface $messageBus,
    ) {
    }

    /**
     * Process the waitlist form submission.
     */
    public function processWaitlistForm(Waitlist $waitlist): bool
    {
        try {
            $this->entityManager->persist($waitlist);
            $this->entityManager->flush();

            $this->dispatchWaitlistMessage($waitlist->getEmail());

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function dispatchWaitlistMessage(string $email): void
    {
        $this->messageBus->dispatch(new WaitlistMessage($email));
    }
}
