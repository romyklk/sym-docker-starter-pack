<?php

namespace App\Manager;

use App\Entity\CategoryFonction;
use App\Entity\Fonction;
use App\Entity\LinkRegister;
use App\Entity\LinkRegisterGroup;
use App\Entity\User;
use App\Enum\RoleEnum;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class UserRegisterManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        private readonly UserPasswordHasherInterface $userPasswordHasher,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return array{success: bool, message: string}
     */
    public function create(User $user): array
    {
        try {
            $plainPassword = $user->getPassword();

            if (null === $plainPassword) {
                return [
                    'success' => false,
                    'message' => $this->translator->trans('app.user.flash.error.password_null'),
                ];
            }

            $encodedPassword = $this->userPasswordHasher->hashPassword($user, $plainPassword);

            $user->setPassword($encodedPassword);
            $user->setEnabled(false);
            $user->setRole(RoleEnum::ROLE_USER);
            $this->entityManager->persist($user);
            $this->entityManager->flush();

            return [
                'success' => true,
                'message' => $this->translator->trans('app.user.flash.created'),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $this->translator->trans('app.user.flash.error.create', ['%message%' => $e->getMessage()]),
            ];
        }
    }

    public function addMemberToLinkRegisterGroup(User $member, LinkRegister $linkRegister): void
    {
        $linkRegisterGroup = new LinkRegisterGroup();
        $linkRegisterGroup->setMember($member);
        $linkRegisterGroup->setLinkRegister($linkRegister);

        $this->entityManager->persist($linkRegisterGroup);
        $this->entityManager->flush();
    }

    /**
     * @return Fonction[]
     */
    public function getFunctionsByCategory(?CategoryFonction $categoryFonction = null): array
    {
        if (null === $categoryFonction) {
            return $this->entityManager->getRepository(Fonction::class)->findBy([], ['name' => 'ASC']);
        }

        return $this->entityManager->getRepository(Fonction::class)->findBy(['category' => $categoryFonction], ['name' => 'ASC']);
    }
}
