<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250401221119 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'update new_member table with invited_by, has_church, reception_feedback fields';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE new_member ADD invited_by VARCHAR(255) DEFAULT NULL, ADD has_church TINYINT(1) DEFAULT NULL, ADD reception_feedback VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE new_member DROP invited_by, DROP has_church, DROP reception_feedback');
    }
}
