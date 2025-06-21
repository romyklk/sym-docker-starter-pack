<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250619185847 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Manages duplication quotas for entities';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE entite_duplication_quota (id INT AUTO_INCREMENT NOT NULL, entite_id INT NOT NULL, month_year VARCHAR(7) NOT NULL, used_duplications INT NOT NULL, max_duplications INT NOT NULL, updated_at DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)', created_at DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)', INDEX IDX_69DA9CA09BEA957A (entite_id), UNIQUE INDEX entite_month_unique (entite_id, month_year), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE entite_duplication_quota_audit (id INT UNSIGNED AUTO_INCREMENT NOT NULL, type VARCHAR(10) NOT NULL COLLATE `utf8mb4_unicode_ci`, object_id VARCHAR(255) NOT NULL COLLATE `utf8mb4_unicode_ci`, discriminator VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, transaction_hash VARCHAR(40) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, diffs JSON DEFAULT NULL, blame_id VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user_fqdn VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user_firewall VARCHAR(100) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, ip VARCHAR(45) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', INDEX type_aff9f49e6067ee4fd7eeca1d4770b6da_idx (type), INDEX object_id_aff9f49e6067ee4fd7eeca1d4770b6da_idx (object_id), INDEX discriminator_aff9f49e6067ee4fd7eeca1d4770b6da_idx (discriminator), INDEX transaction_hash_aff9f49e6067ee4fd7eeca1d4770b6da_idx (transaction_hash), INDEX blame_id_aff9f49e6067ee4fd7eeca1d4770b6da_idx (blame_id), INDEX created_at_aff9f49e6067ee4fd7eeca1d4770b6da_idx (created_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE entite_duplication_quota ADD CONSTRAINT FK_69DA9CA09BEA957A FOREIGN KEY (entite_id) REFERENCES entite (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE packaging ADD max_duplications_per_month INT DEFAULT NULL
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE entite_duplication_quota DROP FOREIGN KEY FK_69DA9CA09BEA957A
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE entite_duplication_quota
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE entite_duplication_quota_audit
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE packaging DROP max_duplications_per_month
        SQL);
    }
}
