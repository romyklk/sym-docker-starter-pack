<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250313175458 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'add worship_id to new_member table';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE new_member ADD worship_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE new_member ADD CONSTRAINT FK_887EC252C58AC00C FOREIGN KEY (worship_id) REFERENCES worship (id)');
        $this->addSql('CREATE INDEX IDX_887EC252C58AC00C ON new_member (worship_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE new_member DROP FOREIGN KEY FK_887EC252C58AC00C');
        $this->addSql('DROP INDEX IDX_887EC252C58AC00C ON new_member');
        $this->addSql('ALTER TABLE new_member DROP worship_id');
    }
}
