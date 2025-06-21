<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use App\Enum\DuplicationQuotaEnum;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration pour initialiser les quotas de duplication dans les packagings existants.
 */
final class Version20250619190818 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Initialize maxDuplicationsPerMonth values for existing Packaging records using DuplicationQuotaEnum';
    }

    public function up(Schema $schema): void
    {
        // Récupérer les quotas depuis l'Enum
        $basicQuota = DuplicationQuotaEnum::BASIC->value;
        $standardQuota = DuplicationQuotaEnum::STANDARD->value;
        $premiumQuota = DuplicationQuotaEnum::PREMIUM->value;

        // Initialisation des quotas de duplication selon les niveaux de packaging
        $this->addSql(<<<SQL
            UPDATE packaging 
            SET max_duplications_per_month = CASE 
                WHEN LOWER(name) LIKE '%basic%' THEN {$basicQuota}
                WHEN LOWER(name) LIKE '%standard%' OR LOWER(name) LIKE '%pro%' THEN {$standardQuota}
                WHEN LOWER(name) LIKE '%premium%' OR LOWER(name) LIKE '%enterprise%' OR LOWER(name) LIKE '%ultimate%' THEN {$premiumQuota}
                ELSE {$basicQuota}
            END
            WHERE max_duplications_per_month IS NULL
        SQL);
    }

    public function down(Schema $schema): void
    {
        // Réinitialiser les valeurs à NULL
        $this->addSql('UPDATE packaging SET max_duplications_per_month = NULL');
    }
}
