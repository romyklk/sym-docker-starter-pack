<?php

declare(strict_types=1);

namespace App\Service\EmailOperator;

interface EmailVariableProviderInterface
{
    /**
     * @return array<string, string>
     */
    public function getReplacements(): array;

    public function getEmail(): string;
}
