<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250715085801 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Fix migration - status column already exists';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        // Note: La colonne status existe déjà dans la table contribution
        // Cette migration ne fait rien car la colonne est déjà présente
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        // Ne rien faire car nous n'avons rien ajouté
    }
}
