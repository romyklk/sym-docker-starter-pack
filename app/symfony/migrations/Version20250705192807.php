<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250705192807 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'created contribution_audit table';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE contact_audit (id INT UNSIGNED AUTO_INCREMENT NOT NULL, type VARCHAR(10) NOT NULL COLLATE `utf8mb4_unicode_ci`, object_id VARCHAR(255) NOT NULL COLLATE `utf8mb4_unicode_ci`, discriminator VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, transaction_hash VARCHAR(40) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, diffs JSON DEFAULT NULL, blame_id VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user_fqdn VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user_firewall VARCHAR(100) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, ip VARCHAR(45) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX type_9fbf430ebf277fdd3f0935e1d5fc6817_idx (type), INDEX object_id_9fbf430ebf277fdd3f0935e1d5fc6817_idx (object_id), INDEX discriminator_9fbf430ebf277fdd3f0935e1d5fc6817_idx (discriminator), INDEX transaction_hash_9fbf430ebf277fdd3f0935e1d5fc6817_idx (transaction_hash), INDEX blame_id_9fbf430ebf277fdd3f0935e1d5fc6817_idx (blame_id), INDEX created_at_9fbf430ebf277fdd3f0935e1d5fc6817_idx (created_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE contribution_audit (id INT UNSIGNED AUTO_INCREMENT NOT NULL, type VARCHAR(10) NOT NULL COLLATE `utf8mb4_unicode_ci`, object_id VARCHAR(255) NOT NULL COLLATE `utf8mb4_unicode_ci`, discriminator VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, transaction_hash VARCHAR(40) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, diffs JSON DEFAULT NULL, blame_id VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user_fqdn VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user_firewall VARCHAR(100) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, ip VARCHAR(45) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX type_fc4a71de29590a1d8123d09cff2e236b_idx (type), INDEX object_id_fc4a71de29590a1d8123d09cff2e236b_idx (object_id), INDEX discriminator_fc4a71de29590a1d8123d09cff2e236b_idx (discriminator), INDEX transaction_hash_fc4a71de29590a1d8123d09cff2e236b_idx (transaction_hash), INDEX blame_id_fc4a71de29590a1d8123d09cff2e236b_idx (blame_id), INDEX created_at_fc4a71de29590a1d8123d09cff2e236b_idx (created_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE contribution ADD created_by_id INT DEFAULT NULL, ADD church_id INT DEFAULT NULL, ADD target_balance NUMERIC(10, 0) DEFAULT NULL, ADD updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD created_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE contribution ADD CONSTRAINT FK_EA351E15B03A8386 FOREIGN KEY (created_by_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE contribution ADD CONSTRAINT FK_EA351E15C1538FD4 FOREIGN KEY (church_id) REFERENCES entite (id)');
        $this->addSql('CREATE INDEX IDX_EA351E15B03A8386 ON contribution (created_by_id)');
        $this->addSql('CREATE INDEX IDX_EA351E15C1538FD4 ON contribution (church_id)');
        $this->addSql('ALTER TABLE contribution_transaction ADD contribution_id INT DEFAULT NULL, ADD created_by_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE contribution_transaction ADD CONSTRAINT FK_65738007FE5E5FBD FOREIGN KEY (contribution_id) REFERENCES contribution (id)');
        $this->addSql('ALTER TABLE contribution_transaction ADD CONSTRAINT FK_65738007B03A8386 FOREIGN KEY (created_by_id) REFERENCES `user` (id)');
        $this->addSql('CREATE INDEX IDX_65738007FE5E5FBD ON contribution_transaction (contribution_id)');
        $this->addSql('CREATE INDEX IDX_65738007B03A8386 ON contribution_transaction (created_by_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE contact_audit');
        $this->addSql('DROP TABLE contribution_audit');
        $this->addSql('ALTER TABLE contribution DROP FOREIGN KEY FK_EA351E15B03A8386');
        $this->addSql('ALTER TABLE contribution DROP FOREIGN KEY FK_EA351E15C1538FD4');
        $this->addSql('DROP INDEX IDX_EA351E15B03A8386 ON contribution');
        $this->addSql('DROP INDEX IDX_EA351E15C1538FD4 ON contribution');
        $this->addSql('ALTER TABLE contribution DROP created_by_id, DROP church_id, DROP target_balance, DROP updated_at, DROP created_at');
        $this->addSql('ALTER TABLE contribution_transaction DROP FOREIGN KEY FK_65738007FE5E5FBD');
        $this->addSql('ALTER TABLE contribution_transaction DROP FOREIGN KEY FK_65738007B03A8386');
        $this->addSql('DROP INDEX IDX_65738007FE5E5FBD ON contribution_transaction');
        $this->addSql('DROP INDEX IDX_65738007B03A8386 ON contribution_transaction');
        $this->addSql('ALTER TABLE contribution_transaction DROP contribution_id, DROP created_by_id');
    }
}
