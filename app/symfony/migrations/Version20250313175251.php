<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250313175251 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'add invite table';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE invite (id INT AUTO_INCREMENT NOT NULL, worship_id INT DEFAULT NULL, created_by_id INT DEFAULT NULL, gender VARCHAR(10) NOT NULL, last_name VARCHAR(255) DEFAULT NULL, first_name VARCHAR(255) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, phone VARCHAR(255) DEFAULT NULL, role VARCHAR(255) DEFAULT NULL, type VARCHAR(255) DEFAULT NULL, updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_C7E210D7C58AC00C (worship_id), INDEX IDX_C7E210D7B03A8386 (created_by_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE invite ADD CONSTRAINT FK_C7E210D7C58AC00C FOREIGN KEY (worship_id) REFERENCES worship (id)');
        $this->addSql('ALTER TABLE invite ADD CONSTRAINT FK_C7E210D7B03A8386 FOREIGN KEY (created_by_id) REFERENCES `user` (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE invite DROP FOREIGN KEY FK_C7E210D7C58AC00C');
        $this->addSql('ALTER TABLE invite DROP FOREIGN KEY FK_C7E210D7B03A8386');
        $this->addSql('DROP TABLE invite');
    }
}
