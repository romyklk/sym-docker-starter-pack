<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Message\ToggleUserStatusMessage;
use App\Service\MailerService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Translation\TranslatorInterface;

#[AsMessageHandler]
final readonly class ToggleUserStatusMessageHandler
{
    public function __construct(
        private MailerService $mailerService,
        private ParameterBagInterface $parameterBag,
        private TranslatorInterface $translator,
    ) {
    }

    public function __invoke(ToggleUserStatusMessage $message): void
    {
        $emailService = $this->parameterBag->get('app.email.service');
        $user = $message->getUser();
        $status = $user->isEnabled() ? 'enabled' : 'disabled';
        $subject = $this->translator->trans("app.user.email.subject.status_{$status}");

        $template = $user->isEnabled()
            ? ToggleUserStatusMessage::TEMPLATE_USER_STATUS_ENABLED
            : ToggleUserStatusMessage::TEMPLATE_USER_STATUS_DISABLED;

        $this->mailerService->send(
            $subject,
            $emailService,
            $user->getEmail(),
            $template,
            ['user' => $user]
        );
    }
}
