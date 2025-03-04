<?php

namespace App\MessageHandler;

use App\Message\BudgetMessage;
use App\Service\MailerService;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class BudgetMessageHandler
{
    public function __construct(
        private readonly MailerService $mailerService,
        private readonly ParameterBagInterface $parameterBag,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function __invoke(BudgetMessage $message): void
    {
        // send mail
        $emailAdmin = $this->parameterBag->get('app.email.admin');
        $emailService = $this->parameterBag->get('app.email.service');

        $budget = $message->getBudget();

        $this->mailerService->send(
            'Un budget enregistrée - '.$budget->getAmount(),
            $emailAdmin,
            $emailService,
            BudgetMessage::TEMPLATE_BUDGET_ADD,
            [
                'amount' => $budget->getAmount(),
            ]
        );
    }
}
