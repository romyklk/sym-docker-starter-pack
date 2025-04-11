<?php

declare(strict_types=1);

namespace App\Enum;

use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum OperationTypeEnum: string implements TranslatableInterface
{
    case CHECK = 'check';
    case CASH = 'cash';
    case ONLINE = 'online';
    case BANK_TRANSFERT = 'bank_transfert';

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans($this->name, locale: $locale);
    }
}
