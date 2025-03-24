<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250323234743 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'created address, address_audit, added address_id to entite, added description to expense, added organization_id to user';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE address (id INT AUTO_INCREMENT NOT NULL, street VARCHAR(255) DEFAULT NULL, street2 VARCHAR(255) DEFAULT NULL, postal_code VARCHAR(255) DEFAULT NULL, city VARCHAR(255) DEFAULT NULL, state VARCHAR(255) DEFAULT NULL, country VARCHAR(255) DEFAULT NULL, latitude NUMERIC(10, 5) DEFAULT NULL, longitude NUMERIC(10, 5) DEFAULT NULL, updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE address_audit (id INT UNSIGNED AUTO_INCREMENT NOT NULL, type VARCHAR(10) NOT NULL COLLATE `utf8mb4_unicode_ci`, object_id VARCHAR(255) NOT NULL COLLATE `utf8mb4_unicode_ci`, discriminator VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, transaction_hash VARCHAR(40) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, diffs JSON DEFAULT NULL, blame_id VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user_fqdn VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user_firewall VARCHAR(100) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, ip VARCHAR(45) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX type_17bec7d9f348389c02e98349268aae47_idx (type), INDEX object_id_17bec7d9f348389c02e98349268aae47_idx (object_id), INDEX discriminator_17bec7d9f348389c02e98349268aae47_idx (discriminator), INDEX transaction_hash_17bec7d9f348389c02e98349268aae47_idx (transaction_hash), INDEX blame_id_17bec7d9f348389c02e98349268aae47_idx (blame_id), INDEX created_at_17bec7d9f348389c02e98349268aae47_idx (created_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE entite ADD address_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE entite ADD CONSTRAINT FK_1A291827F5B7AF75 FOREIGN KEY (address_id) REFERENCES address (id)');
        $this->addSql('CREATE INDEX IDX_1A291827F5B7AF75 ON entite (address_id)');
        $this->addSql('ALTER TABLE expense ADD description VARCHAR(255) DEFAULT NULL, CHANGE note note VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE user ADD organization_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT FK_8D93D64932C8A3DE FOREIGN KEY (organization_id) REFERENCES organization (id)');
        $this->addSql('CREATE INDEX IDX_8D93D64932C8A3DE ON user (organization_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE entite DROP FOREIGN KEY FK_1A291827F5B7AF75');
        $this->addSql('DROP TABLE address');
        $this->addSql('DROP TABLE address_audit');
        $this->addSql('DROP INDEX IDX_1A291827F5B7AF75 ON entite');
        $this->addSql('ALTER TABLE entite DROP address_id');
        $this->addSql('ALTER TABLE expense DROP description, CHANGE note note VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE `user` DROP FOREIGN KEY FK_8D93D64932C8A3DE');
        $this->addSql('DROP INDEX IDX_8D93D64932C8A3DE ON `user`');
        $this->addSql('ALTER TABLE `user` DROP organization_id');
    }
}
