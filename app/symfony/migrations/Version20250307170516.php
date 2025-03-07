<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250307170516 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE link_register_group (id INT AUTO_INCREMENT NOT NULL, member_id INT DEFAULT NULL, link_register_id INT DEFAULT NULL, INDEX IDX_AFB6447E7597D3FE (member_id), INDEX IDX_AFB6447E84F6472D (link_register_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE link_register_group ADD CONSTRAINT FK_AFB6447E7597D3FE FOREIGN KEY (member_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE link_register_group ADD CONSTRAINT FK_AFB6447E84F6472D FOREIGN KEY (link_register_id) REFERENCES link_register (id)');
        $this->addSql('ALTER TABLE link_register ADD category_fonction_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE link_register ADD CONSTRAINT FK_925320DDE013DB4B FOREIGN KEY (category_fonction_id) REFERENCES category_fonction (id)');
        $this->addSql('CREATE INDEX IDX_925320DDE013DB4B ON link_register (category_fonction_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE link_register_group DROP FOREIGN KEY FK_AFB6447E7597D3FE');
        $this->addSql('ALTER TABLE link_register_group DROP FOREIGN KEY FK_AFB6447E84F6472D');
        $this->addSql('DROP TABLE link_register_group');
        $this->addSql('ALTER TABLE link_register DROP FOREIGN KEY FK_925320DDE013DB4B');
        $this->addSql('DROP INDEX IDX_925320DDE013DB4B ON link_register');
        $this->addSql('ALTER TABLE link_register DROP category_fonction_id');
    }
}
