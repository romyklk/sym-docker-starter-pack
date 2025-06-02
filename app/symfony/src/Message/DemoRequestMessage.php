<?php

namespace App\Message;

final class DemoRequestMessage
{
    public const TEMPLATE_DEMO_REQUEST_ADMIN = 'emails/demo_request_admin.html.twig';

    private string $phone;
    private ?string $userIp;
    private ?string $userAgent;
    private ?string $referrer;

    public function __construct(
        string $phone,
        ?string $userIp = null,
        ?string $userAgent = null,
        ?string $referrer = null,
    ) {
        $this->phone = $phone;
        $this->userIp = $userIp;
        $this->userAgent = $userAgent;
        $this->referrer = $referrer;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getUserIp(): ?string
    {
        return $this->userIp;
    }

    public function getUserAgent(): ?string
    {
        return $this->userAgent;
    }

    public function getReferrer(): ?string
    {
        return $this->referrer;
    }
}
