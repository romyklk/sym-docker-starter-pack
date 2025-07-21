<?php

namespace App\MessageHandler;

use App\Message\WorshipInviteMessage;
use App\Message\WorshipMessage;
use App\Service\MailerService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Translation\TranslatorInterface;

#[AsMessageHandler]
final readonly class WorshipInviteMessageHandler
{
    public function __construct(
        private MailerService $mailerService,
        private TranslatorInterface $translator,
        private ParameterBagInterface $parameterBag,
    ) {
    }

    public function __invoke(WorshipInviteMessage $message): void
    {
        $emailService = $this->parameterBag->get('app.email.service');

        // send mail to user
        $this->mailerService->send(
            $this->translator->trans('workship.email.invite.subject_user', [], 'worship'),
            $emailService,
            $message->getInvite()->getEmail(),
            WorshipMessage::TEMPLATE_WORSHIP_CREATED,
            [
                'invite' => $message->getInvite(),
            ]
        );
    }
}
