<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Packaging;

/**
 * Service utilitaire pour les forfaits.
 */
class PackagingMappingService
{
    private const POPULAR_PACKAGES = [
        'Alliance',
        'Alliance Annuel',
    ];

    /**
     * Vérifie si un forfait est populaire.
     */
    public function isPopular(Packaging $packaging): bool
    {
        return in_array($packaging->getName(), self::POPULAR_PACKAGES, true);
    }

    /**
     * Vérifie si un forfait est annuel.
     */
    public function isYearly(Packaging $packaging): bool
    {
        return str_contains($packaging->getName(), 'Annuel');
    }
}
