<?php

declare(strict_types=1);

namespace App\Message;

use App\Entity\Contact;
use App\Entity\EmailOperator;
use App\Entity\User;
use App\Entity\Waitlist;

final readonly class SendEmailOperatorMessage
{
    public const string TEMPLATE_EMAIL_OPERATOR = 'emails/email_operator.html.twig';

    public function __construct(
        public EmailOperator $emailOperator,
        public ?Waitlist $waitlist,
        public ?Contact $contact,
        public ?User $user,
    ) {
    }

    public function getEmailOperator(): EmailOperator
    {
        return $this->emailOperator;
    }

    public function getWaitlist(): ?Waitlist
    {
        return $this->waitlist;
    }

    public function getContact(): ?Contact
    {
        return $this->contact;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }
}
