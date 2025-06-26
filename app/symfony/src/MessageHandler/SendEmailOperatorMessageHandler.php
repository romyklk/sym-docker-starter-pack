<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Message\SendEmailOperatorMessage;
use App\Service\EmailOperator\ContactEmailProvider;
use App\Service\EmailOperator\EmailVariableProviderInterface;
use App\Service\EmailOperator\UserEmailProvider;
use App\Service\EmailOperator\WaitlistEmailProvider;
use App\Service\MailerService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class SendEmailOperatorMessageHandler
{
    public function __construct(
        private readonly MailerService $mailerService,
        private readonly ParameterBagInterface $parameterBag,
    ) {
    }

    public function __invoke(SendEmailOperatorMessage $message): void
    {
        $emailOperator = $message->getEmailOperator();
        $emailService = $this->parameterBag->get('app.email.service');
        $provider = $this->resolveProvider($message);

        if (!$provider) {
            return;
        }

        $content = str_replace(
            array_keys($provider->getReplacements()),
            array_values($provider->getReplacements()),
            $emailOperator->getContent() ?? ''
        );

        $this->mailerService->send(
            $emailOperator->getSubject() ?? '(Sans objet)',
            $emailService,
            $provider->getEmail(),
            SendEmailOperatorMessage::TEMPLATE_EMAIL_OPERATOR,
            ['htmlContent' => $content]
        );
    }

    /**
     * Remplace les variables dans le contenu brut.
     */
    private function resolveProvider(SendEmailOperatorMessage $message): ?EmailVariableProviderInterface
    {
        if ($message->getUser()) {
            return new UserEmailProvider($message->getUser());
        }

        if ($message->getContact()) {
            return new ContactEmailProvider($message->getContact());
        }

        if ($message->getWaitlist()) {
            return new WaitlistEmailProvider($message->getWaitlist());
        }

        return null;
    }
}
