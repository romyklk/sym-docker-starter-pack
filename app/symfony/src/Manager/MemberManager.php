<?php

namespace App\Manager;

use App\Entity\Entite;
use App\Entity\User;
use App\Enum\RoleEnum;
use App\Message\SendWelcomeEmailMessage;
use App\Message\ToggleUserStatusMessage;
use App\Repository\UserRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class MemberManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        private UserRepository $userRepository,
        private readonly UserPasswordHasherInterface $userPasswordHasher,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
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
                'message' => $this->translator->trans('app.member.flash.error.not_logged_in'),
            ];
        }

        if (!$this->canViewMember($currentUser, $member)) {
            return [
                'success' => false,
                'member' => null,
                'message' => $this->translator->trans('app.member.flash.error.contact_admin'),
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
                'message' => $this->translator->trans('app.member.flash.error.not_logged_in'),
            ];
        }

        if ($currentUser->getId() !== $member->getId()) {
            return [
                'success' => false,
                'member' => null,
                'message' => $this->translator->trans('app.member.flash.error.unauthorized'),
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

            $this->messageBus->dispatch(new SendWelcomeEmailMessage($user, $plainPassword));

            if (null !== $user->getId()) {
                return [
                    'success' => true,
                    'password' => $plainPassword,
                    'message' => $this->translator->trans('app.member.flash.created.success'),
                ];
            }

            return [
                'success' => false,
                'password' => null,
                'message' => $this->translator->trans('app.member.flash.error.create'),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'password' => null,
                'message' => $this->translator->trans('app.member.flash.error.create_with_message', ['%message%' => $e->getMessage()]),
            ];
        }
    }

    public function listByEntite(User $user): Query
    {
        return $this->userRepository->findByEntite($user->getEntite());
    }

    public function countMembersByEntite(Entite $entite): int
    {
        return $this->userRepository->countByEntite($entite);
    }

    public function listByEntiteSorted(User $user, string $sortBy = 'createdAt', string $direction = 'DESC'): Query
    {
        return $this->userRepository->findByEntiteSorted($user->getEntite(), $sortBy, $direction);
    }

    /**
     * Recherche des membres par mot-clé.
     */
    public function searchMembers(User $user, string $keyword, string $sortBy = 'createdAt', string $direction = 'DESC'): Query
    {
        return $this->userRepository->searchByKeyword($user->getEntite(), $keyword, $sortBy, $direction);
    }

    public function canViewMember(User $user, User $member): bool
    {
        return $user->getEntite() === $member->getEntite();
    }

    /**
     * @return array{success: bool, isEnabled: bool|null, message: string}
     */
    public function toggleMemberStatus(User $member): array
    {
        $member->setEnabled(!$member->isEnabled());
        $this->entityManager->flush();
        $messageKey = $member->isEnabled()
            ? 'app.user.api.success.status_updated.enabled'
            : 'app.user.api.success.status_updated.disabled';

        $this->messageBus->dispatch(new ToggleUserStatusMessage($member));

        return [
            'success' => true,
            'isEnabled' => $member->isEnabled(),
            'message' => $this->translator->trans($messageKey),
        ];
    }
}
