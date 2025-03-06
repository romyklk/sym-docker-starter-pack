<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250306182231 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE fonction ADD category_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE fonction ADD CONSTRAINT FK_900D5BD12469DE2 FOREIGN KEY (category_id) REFERENCES category_fonction (id)');
        $this->addSql('CREATE INDEX IDX_900D5BD12469DE2 ON fonction (category_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE fonction DROP FOREIGN KEY FK_900D5BD12469DE2');
        $this->addSql('DROP INDEX IDX_900D5BD12469DE2 ON fonction');
        $this->addSql('ALTER TABLE fonction DROP category_id');
    }
}
