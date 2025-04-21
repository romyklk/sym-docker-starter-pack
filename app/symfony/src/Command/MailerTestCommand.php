<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

#[AsCommand(
    name: 'app:mailer:test',
    description: 'Add a short description for your command',
)]
class MailerTestCommand extends Command
{
    public const SUBJECT_TEST = '🧪 Test SMTP Symfony';
    public const FROM_EMAIL = 'jonathan.kablan@gmail.com';
    public const TO_EMAIL = 'hello@churchmanager.fr';

    public function __construct(private MailerInterface $mailer)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->section('Préparation de l\'email...');

        $email = (new Email())
            ->from(self::FROM_EMAIL)
            ->to(self::TO_EMAIL)
            ->subject(self::SUBJECT_TEST)
            ->text('Ceci est un test d\'envoi SMTP depuis une commande Symfony.')
            ->html('<p><strong>Ceci est un test SMTP</strong> depuis la commande <code>app:mailer:test</code>.</p>');

        try {
            $this->mailer->send($email);
            $io->success('Email envoyé avec succès à '.self::TO_EMAIL);
        } catch (\Exception $e) {
            $io->error('Erreur lors de l\'envoi de l\'email : '.$e->getMessage());

            return Command::FAILURE;
        } catch (TransportExceptionInterface $e) {
            $io->error('Erreur de transport lors de l\'envoi de l\'email : '.$e->getMessage());

            return Command::FAILURE;
        } catch (\Throwable $e) {
            $io->error('Erreur inattendue : '.$e->getMessage());

            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
