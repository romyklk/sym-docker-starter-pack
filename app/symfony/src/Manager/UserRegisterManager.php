<?php

namespace App\Manager;

use App\Entity\CategoryFonction;
use App\Entity\Fonction;
use App\Entity\LinkRegister;
use App\Entity\LinkRegisterGroup;
use App\Entity\User;
use App\Enum\RoleEnum;
use App\Message\NewMemberMessage;
use App\Repository\FonctionRepository;
use App\Service\FlashMessageService;
use App\Service\MailerService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use SymfonyCasts\Bundle\ResetPassword\Model\ResetPasswordToken;

class UserRegisterManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        private readonly UserPasswordHasherInterface $userPasswordHasher,
        private readonly FonctionRepository $fonctionRepository,
        private readonly MailerService $mailerService,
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

            $user->setUsername($user->getEmail());
            $user->setPassword($encodedPassword);
            $user->setEnabled(false);
            $user->setRole(RoleEnum::ROLE_MEMBER);
            $this->entityManager->persist($user);
            $this->entityManager->flush();

            $this->messageBus->dispatch(new NewMemberMessage($user, $plainPassword, $user->getEntite()->getOrganization()->getName()));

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
        return $this->fonctionRepository->findByCategory($categoryFonction);
    }

    public function sendResetPasswordEmail(User $user, ResetPasswordToken $resetToken): void
    {
        $this->mailerService->send(
            $this->translator->trans('app.reset_password.email_subject'),
            (string) $_ENV['APP_EMAIL_SERVICE'],
            (string) $user->getEmail(),
            'emails/email_registration_manual.html.twig',
            [
                'resetToken' => $resetToken,
                'user' => $user->getUserIdentifier(),
            ]
        );
    }
}
