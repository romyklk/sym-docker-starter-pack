<?php

namespace App\Manager;

use App\Entity\LinkRegister;
use App\Entity\User;
use App\Repository\LinkRegisterRepository;
use App\Service\FlashMessageService;
use App\Service\QrCodeService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class LinkRegisterManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        public LinkRegisterRepository $linkRegisterRepository,
        private readonly QrCodeService $qrCodeService,
        private readonly UrlGeneratorInterface $urlGenerator,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return LinkRegister[]
     */
    public function listByOrganization(User $user): array
    {
        return $this->linkRegisterRepository->listByOrganization($user);
    }

    /**
     * @param array<string, string> $filters
     *
     * @return LinkRegister[]
     */
    public function getFilteredLinks(User $user, array $filters = []): array
    {
        return $this->linkRegisterRepository->findFiltered($user, $filters);
    }

    /**
     * @throws \Endroid\QrCode\Exception\ValidationException
     */
    public function create(LinkRegister $linkRegister): void
    {
        $token = $this->generateToken();

        $url = $this->urlGenerator->generate(
            'app_middle_user_register',
            ['token' => $token],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        $qrcodeName = $this->qrCodeService->qrcode($url);
        $linkRegister->setQrcode($qrcodeName);
        $linkRegister->setToken($token);
        $this->entityManager->persist($linkRegister);
        $this->entityManager->flush();
    }

    public function generateToken(): string
    {
        return bin2hex(random_bytes(32));
    }
}
