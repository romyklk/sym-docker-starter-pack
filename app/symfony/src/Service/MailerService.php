<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

class MailerService
{
    public const string NAME_APPLICATION = 'Church Manager';

    public function __construct(
        private readonly MailerInterface $mailer,
    ) {
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function send(string $subject, string $mailFrom, string $mailTo, string $template, array $parameters): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address($mailFrom, self::NAME_APPLICATION))
            ->to($mailTo)
            ->priority(Email::PRIORITY_HIGH)
            ->subject($subject)
            ->htmlTemplate($template)
            ->context($parameters)
        ;

        try {
            $this->mailer->send($email);
        } catch (TransportExceptionInterface $e) {
            throw new TransportException($e->getMessage());
        }
    }
}
