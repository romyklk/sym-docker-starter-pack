<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250319172501 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE donation ADD type_donation_id INT DEFAULT NULL, ADD worship_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE donation ADD CONSTRAINT FK_31E581A06D8F00D FOREIGN KEY (type_donation_id) REFERENCES type_donation (id)');
        $this->addSql('ALTER TABLE donation ADD CONSTRAINT FK_31E581A0C58AC00C FOREIGN KEY (worship_id) REFERENCES worship (id)');
        $this->addSql('CREATE INDEX IDX_31E581A06D8F00D ON donation (type_donation_id)');
        $this->addSql('CREATE INDEX IDX_31E581A0C58AC00C ON donation (worship_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE donation DROP FOREIGN KEY FK_31E581A06D8F00D');
        $this->addSql('ALTER TABLE donation DROP FOREIGN KEY FK_31E581A0C58AC00C');
        $this->addSql('DROP INDEX IDX_31E581A06D8F00D ON donation');
        $this->addSql('DROP INDEX IDX_31E581A0C58AC00C ON donation');
        $this->addSql('ALTER TABLE donation DROP type_donation_id, DROP worship_id');
    }
}
