<?php

namespace App\Manager;

use App\Entity\User;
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
}
