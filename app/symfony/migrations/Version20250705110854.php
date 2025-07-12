<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250705110854 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create entite_id column in donation table and set foreign key constraint';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        if (!$schema->getTable('donation')->hasColumn('entite_id')) {
            $this->addSql('ALTER TABLE donation ADD entite_id INT NOT NULL');
            $this->addSql('ALTER TABLE donation ADD CONSTRAINT FK_31E581A09BEA957A FOREIGN KEY (entite_id) REFERENCES entite (id)');
            $this->addSql('CREATE INDEX IDX_31E581A09BEA957A ON donation (entite_id)');
        }
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE donation DROP FOREIGN KEY FK_31E581A09BEA957A');
        $this->addSql('DROP INDEX IDX_31E581A09BEA957A ON donation');
        $this->addSql('ALTER TABLE donation DROP entite_id');
    }
}
