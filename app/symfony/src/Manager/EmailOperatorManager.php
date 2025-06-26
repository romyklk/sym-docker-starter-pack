<?php

declare(strict_types=1);

namespace App\Manager;

use Symfony\Component\Messenger\MessageBusInterface;

class EmailOperatorManager
{
    public function __construct(public MessageBusInterface $messageBus)
    {
    }
}
