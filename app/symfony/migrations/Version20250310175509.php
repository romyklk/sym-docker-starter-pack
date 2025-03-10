<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250310175509 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'add name budget - add picture , typeColor groupMember';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE budget ADD name VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE group_member ADD type_color VARCHAR(50) DEFAULT NULL, ADD picture VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE budget DROP name');
        $this->addSql('ALTER TABLE group_member DROP type_color, DROP picture');
    }
}
