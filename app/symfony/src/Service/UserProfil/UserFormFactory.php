<?php

namespace App\Service\UserProfil;

use App\Entity\User;
use App\Form\AddMemberType;
use App\Form\ProfilePasswordType;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;

/**
 * Service centralisé pour la création de formulaires de profil utilisateur.
 * uniquement sur la création et la configuration des formulaires.
 */
class UserFormFactory
{
    public function __construct(
        private readonly FormFactoryInterface $formFactory,
    ) {
    }

    /**
     * Crée un formulaire de changement de mot de passe avec la configuration standard.
     */
    public function createPasswordForm(): FormInterface
    {
        return $this->formFactory->create(ProfilePasswordType::class, null, [
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'change_user_password',
        ]);
    }

    /**
     * Crée un formulaire d'édition de profil avec la configuration standard.
     */
    public function createProfileEditForm(User $user): FormInterface
    {
        return $this->formFactory->create(AddMemberType::class, $user, [
            'show_picture_field' => true,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'edit_user_profile',
        ]);
    }

    /**
     * Crée un formulaire personnalisé avec des options spécifiques.
     *
     * @param array<string, mixed> $options
     */
    public function createCustomForm(string $formType, mixed $data = null, array $options = []): FormInterface
    {
        return $this->formFactory->create($formType, $data, $options);
    }
}
