<?php

namespace App\Controller\Middle;

use App\Entity\User;
use App\Form\AddMemberType;
use App\Form\ProfilePasswordType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

#[Route('middle/user/profil', name: 'app_middle_user_profil_')]
final class UserProfilController extends AbstractController
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    #[Route('/account/{id}', name: 'account', methods: ['GET', 'POST'])]
    public function myAccount(#[MapEntity] ?User $user = null): Response
    {
        return $this->render('middle/profil/dashboard.html.twig', [
            'member' => $user ?? $this->getUser(),
        ]);
    }

    #[Route('/account/{id}/change-password', name: 'change_password', methods: ['POST'])]
    public function changePassword(
        Request $request,
        #[MapEntity] ?User $user = null,
    ): Response {
        $form = $this->createForm(ProfilePasswordType::class);
        $form->handleRequest($request);

        try {
            if ($form->isSubmitted() && $form->isValid()) {
                $currentUser = $this->getUser();
                if (!$currentUser instanceof User) {
                    throw new AccessDeniedException('Utilisateur non connecté');
                }
                $user = $user ?? $currentUser;

                $newPassword = $form->get('newPassword')->getData();
                // L'utilisateur est déjà vérifié comme étant une instance de User
                $hashedPassword = $this->passwordHasher->hashPassword($user, $newPassword);
                $user->setPassword($hashedPassword);

                $this->entityManager->flush();
                $this->addFlash('success', 'Mot de passe mis à jour avec succès');
            } else {
                foreach ($form->getErrors(true) as $error) {
                    $this->addFlash('error', $error->getMessage());
                }
            }
        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors de la mise à jour du mot de passe');
        }

        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
        }

        return $this->redirectToRoute('app_middle_user_profil_account', ['id' => $user?->getId() ?? $currentUser->getId()]);
    }

    #[Route('/account/{id}/delete', name: 'delete_account', methods: ['POST'])]
    public function deleteAccount(
        #[MapEntity] ?User $user,
        Request $request,
    ): Response {
        try {
            if (!$user) {
                return $this->redirectToRoute('app_middle_user_profil_account');
            }

            $currentUser = $this->getUser();
            if (!$currentUser instanceof User || $currentUser !== $user) {
                return $this->redirectToRoute('app_middle_user_profil_account');
            }

            $this->entityManager->remove($user);
            $this->entityManager->flush();

            $session = $request->getSession();

            $session->invalidate();
            $this->container->get('security.token_storage')->setToken(null);

            return $this->redirectToRoute('app_login');
        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors de la suppression du compte');

            return $this->redirectToRoute('app_middle_user_profil_account');
        }
    }

    #[Route('/account/{id}/edit', name: 'edit_account', methods: ['POST'])]
    public function editAccount(
        #[MapEntity] ?User $user,
        Request $request,
    ): Response {
        // Vérifier si l'utilisateur est connecté
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Vous devez être connecté pour modifier votre profil');
        }

        // Vérifier si l'utilisateur existe
        if (!$user) {
            throw $this->createNotFoundException('Utilisateur non trouvé');
        }

        // Vérifier si l'utilisateur modifie son propre compte
        if ($currentUser->getId() !== $user->getId()) {
            throw new AccessDeniedException('Vous ne pouvez pas modifier le profil d\'un autre utilisateur');
        }

        // Créer et traiter le formulaire
        $form = $this->createForm(AddMemberType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                // Persister les changements
                $this->entityManager->flush();

                // Recharger l'utilisateur pour éviter les problèmes de sérialisation
                $this->entityManager->refresh($user);
                $user->setPictureFile(null);

                $this->addFlash('success', 'Votre profil a été mis à jour avec succès');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la mise à jour du profil');
            }
        } else {
            foreach ($form->getErrors(true) as $error) {
                $this->addFlash('error', $error->getMessage());
            }
        }

        return $this->redirectToRoute('app_middle_user_profil_account', [
            'id' => $user->getId(),
        ]);
    }

    #[Route('/api/account/activities', name: 'activities')]
    public function activities(): Response
    {
        return $this->render('middle/profil/account/_activities.html.twig', [
            'member' => $this->getUser(),
        ]);
    }

    #[Route('/api/account/settings', name: 'settings')]
    public function settings(): Response
    {
        $user = $this->getUser();
        $passwordForm = $this->createForm(ProfilePasswordType::class);
        $editForm = $this->createForm(AddMemberType::class, $user);

        return $this->render('middle/profil/account/_settings.html.twig', [
            'member' => $user,
            'passwordForm' => $passwordForm->createView(),
            'editForm' => $editForm->createView(),
        ]);
    }
}
