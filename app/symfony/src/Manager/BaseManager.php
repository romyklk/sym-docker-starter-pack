<?php

namespace App\Manager;

use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class BaseManager
{
    public function __construct(
        public EntityManagerInterface $entityManager,
        public FlashMessageService $flashMessageService,
        public MessageBusInterface $messageBus,
        public TranslatorInterface $translator,
    ) {
    }
}
