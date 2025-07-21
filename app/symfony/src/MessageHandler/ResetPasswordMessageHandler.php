<?php

namespace App\MessageHandler;

use App\Message\ResetPasswordMessage;
use App\Service\MailerService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Translation\TranslatorInterface;

#[AsMessageHandler]
final readonly class ResetPasswordMessageHandler
{
    public function __construct(
        private MailerService $mailerService,
        private TranslatorInterface $translator,
        private ParameterBagInterface $parameterBag,
    ) {
    }

    public function __invoke(ResetPasswordMessage $message): void
    {
        $emailService = $this->parameterBag->get('app.email.service');

        $this->mailerService->send(
            $this->translator->trans('app.reset_password.email_subject', [], 'messages'),
            $emailService,
            $message->getUser()->getEmail(),
            ResetPasswordMessage::TEMPLATE_RESET_PASSWORD,
            [
                'resetToken' => $message->getResetToken(),
                'user' => $message->getUser(),
            ]
        );
    }
}
