<?php

namespace App\Twig\Extension;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class PhoneNumberExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('phone_format', [$this, 'formatPhoneNumber']),
        ];
    }

    public function formatPhoneNumber(?string $phoneNumber): string
    {
        if (!$phoneNumber) {
            return 'Non renseigné';
        }

        // Supprimer tous les caractères non numériques
        $number = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // Format: XX XX XX XX XX
        return trim(chunk_split($number, 2, ' '));
    }
}
