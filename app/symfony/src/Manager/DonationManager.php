<?php

namespace App\Manager;

use App\Entity\Donation;
use App\Entity\Entite;
use App\Entity\User;
use App\Entity\Worship;
use App\Repository\DonationRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class DonationManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        public DonationRepository $donationRepository,
        private Security $security,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return Donation[]
     */
    public function getByWorship(Worship $worship): array
    {
        return $this->donationRepository->getByWorship($worship);
    }

    /**
     * @return Donation[]
     */
    public function getByEntite(?Entite $entite): array
    {
        if (null === $entite) {
            return [];
        }

        return $this->donationRepository->getALLByEntite($entite);
    }

    /**
     * @return array<int, Donation>
     */
    public function getByCurrentUserEntite(): array
    {
        $user = $this->security->getUser();
        $entite = null;

        if ($user instanceof User) {
            $entite = $user->getEntite();
        }

        return $this->getByEntite($entite);
    }

    public function create(Donation $donation): void
    {
        // Toujours utiliser l'entité de l'utilisateur connecté
        $user = $this->security->getUser();
        if ($user instanceof User && $user->getEntite()) {
            $donation->setEntite($user->getEntite());
        } else {
            throw new \InvalidArgumentException('Vous devez être connecté pour créer une donation.');
        }

        $this->entityManager->persist($donation);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.donation.flashMessage.create');
    }

    public function edit(Donation $donation): void
    {
        // S'assurer que l'entité de l'utilisateur connecté est utilisée
        $user = $this->security->getUser();
        if ($user instanceof User && $user->getEntite()) {
            $donation->setEntite($user->getEntite());
        }

        $this->entityManager->persist($donation);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.donation.flashMessage.edit');
    }

    public function delete(Donation $donation): void
    {
        $this->entityManager->remove($donation);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.donation.flashMessage.delete');
    }
}
