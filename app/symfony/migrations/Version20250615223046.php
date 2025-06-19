<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250615223046 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create contact table with fields for last name, first name, email, number, message, privacy acceptance, service type, and timestamps.';
    }

    public function up(Schema $schema): void
    {
        $schemaManager = $this->connection->createSchemaManager();

        if (!$schemaManager->tablesExist(['contact'])) {
            $this->addSql(<<<'SQL'
                CREATE TABLE contact (
                    id INT AUTO_INCREMENT NOT NULL,
                    last_name VARCHAR(255) NOT NULL,
                    first_name VARCHAR(255) NOT NULL,
                    email VARCHAR(255) NOT NULL,
                    number VARCHAR(50) DEFAULT NULL,
                    message LONGTEXT DEFAULT NULL,
                    privacy_accepted TINYINT(1) NOT NULL,
                    service_type VARCHAR(255) DEFAULT NULL,
                    updated_at DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)',
                    created_at DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)',
                    PRIMARY KEY(id)
                ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
            SQL);
        }
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            DROP TABLE contact
        SQL);
    }
}
