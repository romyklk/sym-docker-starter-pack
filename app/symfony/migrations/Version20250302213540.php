<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250302213540 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE group_member (id INT AUTO_INCREMENT NOT NULL, entite_id INT DEFAULT NULL, name VARCHAR(255) NOT NULL, description VARCHAR(255) DEFAULT NULL, updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_A36222A89BEA957A (entite_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE group_member_list (id INT AUTO_INCREMENT NOT NULL, member_id INT DEFAULT NULL, groupe_id INT DEFAULT NULL, tag VARCHAR(255) DEFAULT NULL, INDEX IDX_9DF8CB857597D3FE (member_id), INDEX IDX_9DF8CB857A45358C (groupe_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE group_member ADD CONSTRAINT FK_A36222A89BEA957A FOREIGN KEY (entite_id) REFERENCES entite (id)');
        $this->addSql('ALTER TABLE group_member_list ADD CONSTRAINT FK_9DF8CB857597D3FE FOREIGN KEY (member_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE group_member_list ADD CONSTRAINT FK_9DF8CB857A45358C FOREIGN KEY (groupe_id) REFERENCES group_member (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE group_member DROP FOREIGN KEY FK_A36222A89BEA957A');
        $this->addSql('ALTER TABLE group_member_list DROP FOREIGN KEY FK_9DF8CB857597D3FE');
        $this->addSql('ALTER TABLE group_member_list DROP FOREIGN KEY FK_9DF8CB857A45358C');
        $this->addSql('DROP TABLE group_member');
        $this->addSql('DROP TABLE group_member_list');
    }
}
