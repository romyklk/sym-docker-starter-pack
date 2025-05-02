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

class UserProfilManager
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly TokenStorageInterface $tokenStorage,
        private readonly AuthorizationCheckerInterface $authChecker,
        private readonly UserRepository $userRepository,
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
            throw new AccessDeniedException('Utilisateur non connecté');
        }

        if ($currentUser->getId() !== $targetUser->getId() && !$this->authChecker->isGranted('ROLE_ADMIN')) {
            throw new AccessDeniedException('Vous n\'êtes pas autorisé à modifier cette image de profil');
        }
    }

    /**
     * @throws \Exception
     */
    public function uploadProfilePicture(User $user, ?UploadedFile $file): void
    {
        if (!$file) {
            throw new \Exception('Aucun fichier n\'a été téléchargé');
        }

        try {
            $oldPicture = $user->getPicture();
            $user->setPictureFile($file);
            $this->entityManager->persist($user);
            $this->entityManager->flush();
            $user->setPictureFile(null);
        } catch (\Exception $e) {
            throw new \Exception('Erreur lors de l\'upload de l\'image: '.$e->getMessage());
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
     * @param User $user L'utilisateur connecté
     *
     * @return array<int, Availability> Les disponibilités sous forme de tableau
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
     *
     * @param User $user L'utilisateur connecté
     *
     * @return int Le nombre d'événements à venir
     */
    public function getUpcomingEventsCount(User $user): int
    {
        if (!$user->getEntite()) {
            return 0;
        }

        return $this->userRepository->countUpcomingEventsForUserEntite($user);
    }

    /**
     * Récupère les détails d'une disponibilité pour un utilisateur.
     *
     * @param User $user           L'utilisateur connecté
     * @param int  $availabilityId L'ID de la disponibilité
     *
     * @return Availability|null La disponibilité si elle existe et est accessible à l'utilisateur
     */
    public function getAvailabilityDetails(User $user, int $availabilityId): ?Availability
    {
        if (!$user->getEntite()) {
            return null;
        }

        // On délègue la recherche au repository
        return $this->entityManager->getRepository(Availability::class)
            ->findOneBy([
                'id' => $availabilityId,
                'entite' => $user->getEntite(),
            ]);
    }
}
