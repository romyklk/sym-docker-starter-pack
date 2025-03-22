<?php

namespace App\Enum;

enum TransactionTypeEnum: string
{
    case DEPOSIT = 'deposit';
    case WITHDRAWAL = 'withdrawal';

    /**
     * @return array<string, string>
     */
    public static function getValues(): array
    {
        return [
            self::DEPOSIT->value => 'Dépôt',
            self::WITHDRAWAL->value => 'Retrait',
        ];
    }

    /**
     * @return array<string, self>
     */
    public static function getCases(): array
    {
        return [
            'deposit' => self::DEPOSIT,
            'withdrawal' => self::WITHDRAWAL,
        ];
    }
}
