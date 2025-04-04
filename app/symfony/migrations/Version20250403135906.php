<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250403135906 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Conversion des relations avec type_operation en champs enum directs. Remplace les clés étrangères type_operation_id par des champs VARCHAR avec enum dans les tables donation, storie_operation et storie_solde.';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE donation DROP FOREIGN KEY FK_31E581A0C3EF8F86');
        $this->addSql('DROP INDEX IDX_31E581A0C3EF8F86 ON donation');
        $this->addSql('ALTER TABLE donation ADD type_operation VARCHAR(50) DEFAULT NULL, DROP type_operation_id');
        $this->addSql('ALTER TABLE storie_operation ADD type_operation VARCHAR(50) DEFAULT NULL');
        $this->addSql('ALTER TABLE storie_solde DROP FOREIGN KEY FK_D302163EC3EF8F86');
        $this->addSql('DROP INDEX IDX_D302163EC3EF8F86 ON storie_solde');
        $this->addSql('ALTER TABLE storie_solde ADD type_operation VARCHAR(50) DEFAULT NULL, DROP type_operation_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE donation ADD type_operation_id INT DEFAULT NULL, DROP type_operation');
        $this->addSql('ALTER TABLE donation ADD CONSTRAINT FK_31E581A0C3EF8F86 FOREIGN KEY (type_operation_id) REFERENCES type_operation (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_31E581A0C3EF8F86 ON donation (type_operation_id)');
        $this->addSql('ALTER TABLE storie_operation DROP type_operation');
        $this->addSql('ALTER TABLE storie_solde ADD type_operation_id INT DEFAULT NULL, DROP type_operation');
        $this->addSql('ALTER TABLE storie_solde ADD CONSTRAINT FK_D302163EC3EF8F86 FOREIGN KEY (type_operation_id) REFERENCES type_operation (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_D302163EC3EF8F86 ON storie_solde (type_operation_id)');
    }
}
