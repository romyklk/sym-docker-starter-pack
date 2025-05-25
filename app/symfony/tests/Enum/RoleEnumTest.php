<?php

namespace App\Tests\Enum;

use App\Enum\RoleEnum;

class RoleEnumTest extends AbstractEnumTest
{
    protected function getEnumClass(): string
    {
        return RoleEnum::class;
    }

    protected function getExpectedCases(): array
    {
        return [
            'ROLE_USER' => 'ROLE_USER',
            'ROLE_ADMIN' => 'ROLE_ADMIN',
            'ROLE_AUDITOR' => 'ROLE_AUDITOR',
            'ROLE_SUPER_ADMIN' => 'ROLE_SUPER_ADMIN',
            'ROLE_LEADERSHIP' => 'ROLE_LEADERSHIP',
            'ROLE_COLLABORATEUR' => 'ROLE_COLLABORATEUR',
            'ROLE_MANAGER' => 'ROLE_MANAGER',
            'ROLE_MEMBRE' => 'ROLE_MEMBRE',
            'ROLE_PASTORAL' => 'ROLE_PASTORAL',
            'ROLE_ADMIN_FINANCE' => 'ROLE_ADMIN_FINANCE',
            'ROLE_LOUANGE_ADORATION' => 'ROLE_LOUANGE_ADORATION',
            'ROLE_PROTOCOLE' => 'ROLE_PROTOCOLE',
            'ROLE_INTEGRATION' => 'ROLE_INTEGRATION',
            'ROLE_MULTIMEDIA' => 'ROLE_MULTIMEDIA',
            'ROLE_ENTRETIEN' => 'ROLE_ENTRETIEN',
            'ROLE_SANTE' => 'ROLE_SANTE',
            'ROLE_AIDE_SOCIALE' => 'ROLE_AIDE_SOCIALE',
            'ROLE_FEMMES' => 'ROLE_FEMMES',
            'ROLE_HOMMES' => 'ROLE_HOMMES',
            'ROLE_EVANGELISATION' => 'ROLE_EVANGELISATION',
            'ROLE_JEUNESSE' => 'ROLE_JEUNESSE',
            'ROLE_EDUCATION_CHRETIENNE' => 'ROLE_EDUCATION_CHRETIENNE',
            'ROLE_INTERCESSION' => 'ROLE_INTERCESSION',
            'ROLE_ARTS_CULTURE' => 'ROLE_ARTS_CULTURE',
            'ROLE_SECURITE' => 'ROLE_SECURITE',
            'ROLE_COMMUNICATION' => 'ROLE_COMMUNICATION',
            'ROLE_JURIDIQUE' => 'ROLE_JURIDIQUE',
            'ROLE_RESPONSABLE' => 'ROLE_RESPONSABLE',
            'ROLE_TRADUCTION' => 'ROLE_TRADUCTION',
            'ROLE_ENFANTS' => 'ROLE_ENFANTS',
            'ROLE_INFORMATIQUE' => 'ROLE_INFORMATIQUE',
            'ROLE_SENIORS' => 'ROLE_SENIORS',
        ];
    }
}