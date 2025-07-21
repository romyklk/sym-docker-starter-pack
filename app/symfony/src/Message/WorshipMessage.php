<?php

declare(strict_types=1);

namespace App\Message;

use App\Entity\Worship;

final class WorshipMessage
{
    public const TEMPLATE_WORSHIP_ADMIN = 'emails/worship_admin.html.twig';
    public const TEMPLATE_WORSHIP_CREATED = 'emails/worship_created.html.twig';

    public function __construct(public Worship $worship)
    {
    }

    public function getWorship(): Worship
    {
        return $this->worship;
    }
}
