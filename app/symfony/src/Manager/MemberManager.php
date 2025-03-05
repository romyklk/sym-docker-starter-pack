<?php

namespace App\Manager;

use App\Entity\User;
use App\Enum\RoleEnum;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class MemberManager
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserRepository $userRepository,
        private readonly UserPasswordHasherInterface $userPasswordHasher,
    ) {
    }

    /**
     * @return array{success: bool, member: User|null, message: string}
     */
    public function getMember(User $member, ?User $currentUser = null): array
    {
        if (!$currentUser) {
            return [
                'success' => false,
                'member' => null,
                'message' => 'Utilisateur non connecté',
            ];
        }

        if (!$this->canViewMember($currentUser, $member)) {
            return [
                'success' => false,
                'member' => null,
                'message' => 'Veuillez contacter votre admin',
            ];
        }

        return [
            'success' => true,
            'member' => $member,
            'message' => '',
        ];
    }

    /**
     * @return array{success: bool, member: User|null, message: string}
     */
    public function getMyAccount(User $member, ?User $currentUser = null): array
    {
        if (!$currentUser) {
            return [
                'success' => false,
                'member' => null,
                'message' => 'Utilisateur non connecté',
            ];
        }

        if ($currentUser->getId() !== $member->getId()) {
            return [
                'success' => false,
                'member' => null,
                'message' => 'Accès non autorisé',
            ];
        }

        return [
            'success' => true,
            'member' => $member,
            'message' => '',
        ];
    }

    public function deleteMember(User $member): void
    {
        $this->entityManager->remove($member);
        $this->entityManager->flush();
    }

    private function generateRandomPassword(): string
    {
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $special = '@#$%^&*()_-+=<>?';

        $password = [
            $lowercase[random_int(0, strlen($lowercase) - 1)],
            $uppercase[random_int(0, strlen($uppercase) - 1)],
            $numbers[random_int(0, strlen($numbers) - 1)],
            $special[random_int(0, strlen($special) - 1)],
        ];

        $allCharacters = $lowercase.$uppercase.$numbers.$special;
        $length = strlen($allCharacters);

        while (count($password) < 12) {
            $password[] = $allCharacters[random_int(0, $length - 1)];
        }

        shuffle($password);

        return implode('', $password);
    }

    /**
     * @return array{success: bool, password: string|null, message: string}
     */
    public function createFromMember(User $user, User $creator): array
    {
        try {
            $plainPassword = $this->generateRandomPassword();
            $encodedPassword = $this->userPasswordHasher->hashPassword($user, $plainPassword);
            $user->setPassword($encodedPassword);
            $user->setEnabled(false);
            $user->setRole(RoleEnum::ROLE_USER);
            $user->setEntite($creator->getEntite());

            $this->entityManager->persist($user);
            $this->entityManager->flush();

            if (null !== $user->getId()) {
                return [
                    'success' => true,
                    'password' => $plainPassword,
                    'message' => 'Membre créé avec succès',
                ];
            }

            return [
                'success' => false,
                'password' => null,
                'message' => 'Erreur lors de la création du membre',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'password' => null,
                'message' => 'Erreur lors de la création du membre : '.$e->getMessage(),
            ];
        }
    }

    /**
     * @return User[]
     */
    public function listByEntite(User $user): array
    {
        $filter = $this->entityManager->getFilters()->enable('soft_deleteable');

        return $this->userRepository->findBy(
            ['entite' => $user->getEntite()],
            ['createdAt' => 'DESC']
        );
    }

    public function canViewMember(User $user, User $member): bool
    {
        return $user->getEntite() === $member->getEntite();
    }
}
