<?php

namespace App\MessageHandler;

use App\Message\WorshipMessage;
use App\Service\MailerService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Translation\TranslatorInterface;

#[AsMessageHandler]
final readonly class WorshipMessageHandler
{
    public function __construct(
        private MailerService $mailerService,
        private TranslatorInterface $translator,
        private ParameterBagInterface $parameterBag,
    ) {
    }

    public function __invoke(WorshipMessage $message): void
    {
        $emailAdmin = $this->parameterBag->get('app.email.admin');
        $emailService = $this->parameterBag->get('app.email.service');

        // send mail to admin
        $this->mailerService->send(
            $this->translator->trans('workship.email.created.subject_admin', [], 'worship'),
            $emailService,
            $emailAdmin,
            WorshipMessage::TEMPLATE_WORSHIP_ADMIN,
            [
                'user' => $message->getWorship()->getCreatedBy(),
            ]
        );

        // send mail to user
        $this->mailerService->send(
            $this->translator->trans('workship.email.created.subject_user', [], 'worship'),
            $emailService,
            $message->getWorship()->getCreatedBy()->getEmail(),
            WorshipMessage::TEMPLATE_WORSHIP_CREATED,
            [
                'worship' => $message->getWorship(),
            ]
        );
    }
}
