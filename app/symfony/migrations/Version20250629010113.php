<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250629010113 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'update packaging table with new fields';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE packaging ADD description VARCHAR(255) DEFAULT NULL, ADD option1 VARCHAR(255) DEFAULT NULL, ADD option2 VARCHAR(255) DEFAULT NULL, ADD option3 VARCHAR(255) DEFAULT NULL, ADD option4 VARCHAR(255) DEFAULT NULL, ADD option5 VARCHAR(255) DEFAULT NULL, ADD option6 VARCHAR(255) DEFAULT NULL, ADD option7 VARCHAR(255) DEFAULT NULL, ADD option8 VARCHAR(255) DEFAULT NULL, ADD option9 VARCHAR(255) DEFAULT NULL, ADD option10 VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE packaging DROP description, DROP option1, DROP option2, DROP option3, DROP option4, DROP option5, DROP option6, DROP option7, DROP option8, DROP option9, DROP option10');
    }
}
