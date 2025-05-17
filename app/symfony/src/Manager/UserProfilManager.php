<?php

namespace App\Manager;

use App\Entity\Availability;
use App\Entity\Meeting;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Contracts\Translation\TranslatorInterface;

class UserProfilManager
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly TokenStorageInterface $tokenStorage,
        private readonly AuthorizationCheckerInterface $authChecker,
        private readonly UserRepository $userRepository,
        private readonly TranslatorInterface $translator,
    ) {
    }

    public function getCurrentUser(): ?User
    {
        $token = $this->tokenStorage->getToken();
        if (!$token) {
            return null;
        }

        $user = $token->getUser();

        return $user instanceof User ? $user : null;
    }

    /**
     * @throws AccessDeniedException
     */
    public function checkUserAuthorizationForPictureUpload(User $targetUser): void
    {
        $currentUser = $this->getCurrentUser();

        if (!$currentUser) {
            throw new AccessDeniedException($this->translator->trans('app.userProfil.flash.error.not_logged_in'));
            // Message de base : Utilisateur non connecté
        }

        if ($currentUser->getId() !== $targetUser->getId() && !$this->authChecker->isGranted('ROLE_ADMIN')) {
            throw new AccessDeniedException($this->translator->trans('app.userProfil.flash.error.not_authorized'));
            // Message de base : Vous n'êtes pas autorisé à modifier cette image de profil
        }
    }

    /**
     * @throws \Exception
     */
    public function uploadProfilePicture(User $user, ?UploadedFile $file): void
    {
        if (!$file) {
            throw new \Exception($this->translator->trans('app.userProfil.flash.error.no_file'));
            // Message de base : Aucun fichier n'a été téléchargé
        }

        try {
            $oldPicture = $user->getPicture();
            $user->setPictureFile($file);
            $this->entityManager->persist($user);
            $this->entityManager->flush();
            $user->setPictureFile(null);
        } catch (\Exception $e) {
            throw new \Exception($this->translator->trans('app.userProfil.flash.error.upload_failed').': '.$e->getMessage());
            // Message de base : Erreur lors de l\'upload de l\'image: [message d'erreur]
        }
    }

    public function getProfilePictureUrl(Request $request, User $user): string
    {
        return $request->getUriForPath('/uploads/members/'.$user->getPicture());
    }

    /* availability & meeting */

    /**
     * Récupère les disponibilités de l'entité du membre connecté.
     *
     * @return array<int, Availability>
     */
    public function getUserEntiteAvailabilities(User $user): array
    {
        if (!$user->getEntite()) {
            return [];
        }

        $query = $this->userRepository->findAvailabilitiesForUserEntite($user);
        $availabilities = $query->getResult();

        return $availabilities;
    }

    /**
     * Récupère le nombre d'événements à venir à partir d'aujourd'hui.
     */
    public function getUpcomingEventsCount(User $user): int
    {
        if (!$user->getEntite()) {
            return 0;
        }

        return $this->userRepository->countUpcomingEventsForUserEntite($user);
    }

    /**
     * Récupère la liste des événements à venir pour le mois en cours.
     *
     * @return array<int, Availability>
     */
    public function getUpcomingEventsForCurrentMonth(User $user): array
    {
        if (!$user->getEntite()) {
            return [];
        }

        return $this->userRepository->findUpcomingEventsForCurrentMonth($user);
    }

    /**
     * Récupère les détails d'une disponibilité pour un utilisateur.
     */
    public function getAvailabilityDetails(User $user, int $availabilityId): ?Availability
    {
        if (!$user->getEntite()) {
            return null;
        }

        return $this->entityManager->getRepository(Availability::class)
            ->findOneBy([
                'id' => $availabilityId,
                'entite' => $user->getEntite(),
            ]);
    }
}
