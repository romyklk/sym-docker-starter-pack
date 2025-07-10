<?php

namespace App\Service\Dashboard;

use App\Entity\Entite;
use App\Repository\UserRepository;
use App\Twig\Runtime\AvatarRuntime;

/**
 * Service spécialisé pour la gestion de l'équipe dans le dashboard.
 * Respecte le principe de responsabilité unique (SRP).
 */
class DashboardTeamService
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly AvatarRuntime $avatarRuntime,
    ) {
    }

    /**
     * Récupère les membres admin de l'équipe formatés pour le dashboard.
     *
     * @param Entite|null $entite L'entité concernée
     * @param int         $limit  Le nombre maximum de membres à récupérer
     *
     * @return array{success: bool, teamMembers: array<array{name: string, role: string, avatar: string, fonction: string, user: \App\Entity\User, picture: ?string}>}
     */
    public function getAdminTeamMembers(?Entite $entite, int $limit = 4): array
    {
        $teamMembers = [];

        if ($entite) {
            $adminUsers = $this->userRepository->findAdminUsersForEntity($entite, $limit);

            foreach ($adminUsers as $user) {
                $teamMembers[] = $this->formatUserForDashboard($user);
            }
        }

        return [
            'success' => true,
            'teamMembers' => $teamMembers,
        ];
    }

    /**
     * Formate un utilisateur pour l'affichage dans le dashboard.
     *
     * @param \App\Entity\User $user L'utilisateur à formater
     *
     * @return array{name: string, role: string, avatar: string, fonction: string, user: \App\Entity\User, picture: ?string}
     */
    private function formatUserForDashboard(\App\Entity\User $user): array
    {
        // Nom complet
        $fullName = trim($user->getFirstName().' '.$user->getLastName());

        // Avatar (utiliser l'image de l'utilisateur ou générer un avatar par défaut)
        $avatar = $this->getUserAvatar($user);

        // Fonction/rôle
        $fonction = $this->getUserFunction($user);

        // Titre basé sur le rôle
        $roleTitle = $this->getRoleTitle($user);

        return [
            'name' => $fullName ?: 'Nom non renseigné',
            'role' => $roleTitle,
            'avatar' => $avatar,
            'fonction' => $fonction,
            'user' => $user, // Objet User complet pour accéder aux propriétés dans le template
            'picture' => $user->getPicture(), // Photo de profil
        ];
    }

    /**
     * Récupère l'avatar de l'utilisateur.
     */
    private function getUserAvatar(\App\Entity\User $user): string
    {
        // Si l'utilisateur a une photo de profil
        if ($user->getPicture()) {
            return '/uploads/member_pictures/'.$user->getPicture();
        }

        // Sinon, utiliser l'extension Twig Avatar existante
        return $this->avatarRuntime->showAvatar($user);
    }

    /**
     * Récupère la fonction de l'utilisateur.
     */
    private function getUserFunction(\App\Entity\User $user): string
    {
        if ($user->getFonction()) {
            return $user->getFonction()->getName();
        }

        return 'Fonction non définie';
    }

    /**
     * Récupère le titre basé sur le rôle de l'utilisateur.
     */
    private function getRoleTitle(\App\Entity\User $user): string
    {
        return match ($user->getRole()) {
            \App\Enum\RoleEnum::ROLE_ADMIN => 'Administrateur',
            \App\Enum\RoleEnum::ROLE_PASTORAL => 'Pasteur',
            \App\Enum\RoleEnum::ROLE_LEADERSHIP => 'Direction',
            \App\Enum\RoleEnum::ROLE_MANAGER => 'Manager',
            \App\Enum\RoleEnum::ROLE_ADMIN_FINANCE => 'Admin Finance',
            \App\Enum\RoleEnum::ROLE_SUPER_ADMIN => 'Super Admin',
            default => 'Membre de l\'équipe',
        };
    }
}
