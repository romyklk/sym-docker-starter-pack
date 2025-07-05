<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration to fix OperationTypeEnum default value from CASH to cash.
 */
final class Version20250705104216 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Fix donation type_operation default value from CASH to cash';
    }

    public function up(Schema $schema): void
    {
        // Change the default value from 'CASH' to 'cash' for type_operation column
        $this->addSql("ALTER TABLE donation CHANGE type_operation type_operation VARCHAR(50) DEFAULT 'cash'");
    }

    public function down(Schema $schema): void
    {
        // Revert back to 'CASH' default value
        $this->addSql("ALTER TABLE donation CHANGE type_operation type_operation VARCHAR(50) DEFAULT 'CASH'");
    }
}
