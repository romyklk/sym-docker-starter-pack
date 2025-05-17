<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250516UpdateMeetingStatus extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Convertit tous les statuts in_progress en pending';
    }

    public function up(Schema $schema): void
    {
        // Mettre à jour tous les meetings avec statut in_progress vers pending
        $this->addSql('UPDATE meeting SET status = \'pending\' WHERE status = \'in_progress\'');
    }

    public function down(Schema $schema): void
    {
        // Pas de retour en arrière possible car in_progress n'existe plus dans l'énumération
        $this->addSql("-- Pas de rollback possible");
    }
}
