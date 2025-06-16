<?php

namespace App\Controller\Middle\UserProfil;

use App\Entity\User;
use App\Service\UserProfil\ExceptionHandler;
use App\Service\UserProfil\FormErrorHandler;
use App\Service\UserProfil\UserAccessValidator;
use App\Service\UserProfil\UserFormFactory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Contrôleur dédié aux paramètres utilisateur (mot de passe, édition profil).
 */
#[IsGranted('VIEW_ENTITE')]
final class UserSettingsController extends AbstractController
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly EntityManagerInterface $entityManager,
        private readonly UserAccessValidator $accessValidator,
        private readonly UserFormFactory $formFactory,
        private readonly FormErrorHandler $formErrorHandler,
        private readonly ExceptionHandler $exceptionHandler,
    ) {
    }

    /**
     * Affiche la page des paramètres utilisateur.
     */
    #[Route('middle/user/settings/{_locale}/account', name: 'app_middle_user_settings_account', methods: ['GET'])]
    public function settings(): Response
    {
        $user = $this->accessValidator->getAuthenticatedUser();
        $passwordForm = $this->formFactory->createPasswordForm();
        $editForm = $this->formFactory->createProfileEditForm($user);

        return $this->render('middle/profil/account/_settings.html.twig', [
            'member' => $user,
            'passwordForm' => $passwordForm,
            'editForm' => $editForm,
        ]);
    }

    /**
     * Change le mot de passe d'un utilisateur.
     */
    #[Route('middle/user/settings/{_locale}/change-password/{id}', name: 'app_middle_user_settings_change_password', methods: ['POST'])]
    public function changePassword(
        Request $request,
        #[MapEntity] ?User $user = null,
    ): Response {
        $form = $this->formFactory->createPasswordForm();
        $form->handleRequest($request);

        try {
            if ($form->isSubmitted() && $form->isValid()) {
                $currentUser = $this->accessValidator->getAuthenticatedUser();
                $user ??= $currentUser;

                $newPassword = $form->get('newPassword')->getData();
                $hashedPassword = $this->passwordHasher->hashPassword($user, $newPassword);
                $user->setPassword($hashedPassword);

                $this->entityManager->flush();
                $this->formErrorHandler->addSuccess('profil.success.password_updated');
            } elseif ($form->isSubmitted()) {
                $this->formErrorHandler->handleErrors($form);
            }
        } catch (\Exception $e) {
            return $this->exceptionHandler->handleWithRedirect(
                $e,
                'profil.error.password_update_error',
                'app_middle_user_profil_account'
            );
        }

        return $this->redirectToRoute('app_middle_user_profil_account');
    }

    /**
     * Modifie le profil d'un utilisateur.
     */
    #[Route('middle/user/settings/{_locale}/edit-profile/{id}', name: 'app_middle_user_settings_edit_profile', methods: ['POST'])]
    public function editProfile(
        Request $request,
        #[MapEntity] ?User $user = null,
    ): Response {
        $currentUser = $this->accessValidator->getAuthenticatedUser();
        $this->accessValidator->checkProfileEditAccess($currentUser, $user);

        assert($user instanceof User);

        $form = $this->formFactory->createProfileEditForm($user);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if (!$form->isValid()) {
                $this->formErrorHandler->handleErrors($form);
            } else {
                try {
                    $user->setPictureFile(null);
                    $this->entityManager->persist($user);
                    $this->entityManager->flush();
                    $this->formErrorHandler->addSuccess('profil.success.profile_updated');
                } catch (\Exception $e) {
                    $this->exceptionHandler->handleWithoutRedirect($e, 'profil.error.profile_update_error');
                }
            }
        }

        return $this->redirectToRoute('app_middle_user_profil_account', [
            'id' => $user->getId(),
        ]);
    }

    /**
     * Supprime le compte d'un utilisateur.
     */
    #[Route('middle/user/settings/{_locale}/delete-account/{id}', name: 'app_middle_user_settings_delete_account', methods: ['POST'])]
    public function deleteAccount(
        #[MapEntity] ?User $user,
        Request $request,
    ): Response {
        try {
            $currentUser = $this->accessValidator->getAuthenticatedUser();
            $this->accessValidator->checkAccountDeletionAccess($currentUser, $user);

            // $user ne peut plus être null après la vérification d'accès
            assert($user instanceof User);

            $this->entityManager->remove($user);
            $this->entityManager->flush();

            $session = $request->getSession();
            $session->invalidate();
            $this->container->get('security.token_storage')->setToken(null);

            return $this->redirectToRoute('app_login');
        } catch (\Exception $e) {
            return $this->exceptionHandler->handleWithRedirect(
                $e,
                'profil.error.account_deletion_error',
                'app_login'
            );
        }
    }
}
