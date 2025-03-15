<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250313173644 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create worship for : culte';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE worship (id INT AUTO_INCREMENT NOT NULL, created_by_id INT DEFAULT NULL, entity_id INT DEFAULT NULL, name VARCHAR(255) NOT NULL, subtitle VARCHAR(255) DEFAULT NULL, start_date DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', end_date DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', description LONGTEXT DEFAULT NULL, theme VARCHAR(255) DEFAULT NULL, subtheme VARCHAR(255) DEFAULT NULL, speaker VARCHAR(255) DEFAULT NULL, leader VARCHAR(255) DEFAULT NULL, estimated_members INT NOT NULL, speaker_photo VARCHAR(255) DEFAULT NULL, leader_photo VARCHAR(255) DEFAULT NULL, updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_15670BC3B03A8386 (created_by_id), INDEX IDX_15670BC381257D5D (entity_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE worship ADD CONSTRAINT FK_15670BC3B03A8386 FOREIGN KEY (created_by_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE worship ADD CONSTRAINT FK_15670BC381257D5D FOREIGN KEY (entity_id) REFERENCES entite (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE worship DROP FOREIGN KEY FK_15670BC3B03A8386');
        $this->addSql('ALTER TABLE worship DROP FOREIGN KEY FK_15670BC381257D5D');
        $this->addSql('DROP TABLE worship');
    }
}
