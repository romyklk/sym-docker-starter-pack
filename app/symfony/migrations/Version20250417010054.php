<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250417010054 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'update donation and storie_solde to use type_operation as string instead of FK to type_operation table';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE donation DROP FOREIGN KEY FK_31E581A0C3EF8F86');
        $this->addSql('ALTER TABLE storie_solde DROP FOREIGN KEY FK_D302163EC3EF8F86');
        $this->addSql('DROP TABLE type_operation');
        $this->addSql('DROP TABLE type_operation_audit');
        $this->addSql('DROP INDEX IDX_31E581A0C3EF8F86 ON donation');
        $this->addSql('ALTER TABLE donation ADD type_operation VARCHAR(50) DEFAULT \'CASH\', DROP type_operation_id');
        $this->addSql('DROP INDEX IDX_D302163EC3EF8F86 ON storie_solde');
        $this->addSql('ALTER TABLE storie_solde ADD type_operation VARCHAR(50) DEFAULT NULL, DROP type_operation_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE type_operation (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE type_operation_audit (id INT UNSIGNED AUTO_INCREMENT NOT NULL, type VARCHAR(10) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, object_id VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, discriminator VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, transaction_hash VARCHAR(40) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, diffs JSON DEFAULT NULL, blame_id VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user_fqdn VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user_firewall VARCHAR(100) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, ip VARCHAR(45) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX type_9df41dd81406ab2b77b3ec2d34d4dde5_idx (type), INDEX discriminator_9df41dd81406ab2b77b3ec2d34d4dde5_idx (discriminator), INDEX blame_id_9df41dd81406ab2b77b3ec2d34d4dde5_idx (blame_id), INDEX object_id_9df41dd81406ab2b77b3ec2d34d4dde5_idx (object_id), INDEX transaction_hash_9df41dd81406ab2b77b3ec2d34d4dde5_idx (transaction_hash), INDEX created_at_9df41dd81406ab2b77b3ec2d34d4dde5_idx (created_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE donation ADD type_operation_id INT DEFAULT NULL, DROP type_operation');
        $this->addSql('ALTER TABLE donation ADD CONSTRAINT FK_31E581A0C3EF8F86 FOREIGN KEY (type_operation_id) REFERENCES type_operation (id)');
        $this->addSql('CREATE INDEX IDX_31E581A0C3EF8F86 ON donation (type_operation_id)');
        $this->addSql('ALTER TABLE storie_solde ADD type_operation_id INT DEFAULT NULL, DROP type_operation');
        $this->addSql('ALTER TABLE storie_solde ADD CONSTRAINT FK_D302163EC3EF8F86 FOREIGN KEY (type_operation_id) REFERENCES type_operation (id)');
        $this->addSql('CREATE INDEX IDX_D302163EC3EF8F86 ON storie_solde (type_operation_id)');
    }
}
