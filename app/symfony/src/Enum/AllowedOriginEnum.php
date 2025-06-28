<?php

namespace App\Enum;

enum AllowedOriginEnum: string
{
    case LOCALHOST = 'localhost';
    case LOCALHOST_IP = '127.0.0.1';
    case CHURCHMANAGER = 'churchmanager.fr';
    case CHURCHMANAGER_WWW = 'www.churchmanager.fr';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(fn (self $case): string => $case->value, self::cases());
    }
}
