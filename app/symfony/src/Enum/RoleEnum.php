<?php

declare(strict_types=1);

namespace App\Enum;

use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum RoleEnum: string implements TranslatableInterface
{
    case ROLE_USER = 'ROLE_USER';
    case ROLE_ADMIN = 'ROLE_ADMIN';
    case ROLE_AUDITOR = 'ROLE_AUDITOR';
    case ROLE_SUPER_ADMIN = 'ROLE_SUPER_ADMIN';
    case ROLE_LEADERSHIP = 'ROLE_LEADERSHIP';
    case ROLE_COLLABORATEUR = 'ROLE_COLLABORATEUR';
    case ROLE_MANAGER = 'ROLE_MANAGER';
    case ROLE_MEMBRE = 'ROLE_MEMBRE';
    case ROLE_PASTORAL = 'ROLE_PASTORAL';
    case ROLE_ADMIN_FINANCE = 'ROLE_ADMIN_FINANCE';
    case ROLE_LOUANGE_ADORATION = 'ROLE_LOUANGE_ADORATION';
    case ROLE_PROTOCOLE = 'ROLE_PROTOCOLE';
    case ROLE_INTEGRATION = 'ROLE_INTEGRATION';
    case ROLE_MULTIMEDIA = 'ROLE_MULTIMEDIA';
    case ROLE_ENTRETIEN = 'ROLE_ENTRETIEN';
    case ROLE_SANTE = 'ROLE_SANTE';
    case ROLE_AIDE_SOCIALE = 'ROLE_AIDE_SOCIALE';
    case ROLE_FEMMES = 'ROLE_FEMMES';
    case ROLE_HOMMES = 'ROLE_HOMMES';
    case ROLE_EVANGELISATION = 'ROLE_EVANGELISATION';
    case ROLE_JEUNESSE = 'ROLE_JEUNESSE';
    case ROLE_EDUCATION_CHRETIENNE = 'ROLE_EDUCATION_CHRETIENNE';
    case ROLE_INTERCESSION = 'ROLE_INTERCESSION';
    case ROLE_ARTS_CULTURE = 'ROLE_ARTS_CULTURE';
    case ROLE_SECURITE = 'ROLE_SECURITE';
    case ROLE_COMMUNICATION = 'ROLE_COMMUNICATION';
    case ROLE_JURIDIQUE = 'ROLE_JURIDIQUE';
    case ROLE_RESPONSABLE = 'ROLE_RESPONSABLE';
    case ROLE_TRADUCTION = 'ROLE_TRADUCTION';
    case ROLE_ENFANTS = 'ROLE_ENFANTS';
    case ROLE_INFORMATIQUE = 'ROLE_INFORMATIQUE';
    case ROLE_SENIORS = 'ROLE_SENIORS';

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans($this->name, locale: $locale);
    }
}
