<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Message\SendWelcomeEmailMessage;
use App\Service\MailerService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Translation\TranslatorInterface;

#[AsMessageHandler]
final readonly class SendWelcomeEmailMessageHandler
{
    public function __construct(
        private MailerService $mailerService,
        private ParameterBagInterface $parameterBag,
        private TranslatorInterface $translator,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function __invoke(SendWelcomeEmailMessage $message): void
    {
        $emailService = $this->parameterBag->get('app.email.service');
        $user = $message->getUser();

        $this->mailerService->send(
            $this->translator->trans('app.member.email.welcome_subject'),
            $emailService,
            $user->getEmail(),
            SendWelcomeEmailMessage::TEMPLATE_WELCOME_EMAIL,
            [
                'member' => $user,
                'password' => $message->getPlainPassword(),
            ]
        );
    }
}
