<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250417044924 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'add meeting and meeting_audit tables';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE meeting (id INT AUTO_INCREMENT NOT NULL, entite_id INT DEFAULT NULL, member_id INT DEFAULT NULL, gender VARCHAR(255) DEFAULT \'MAN\', first_name VARCHAR(255) DEFAULT NULL, last_name VARCHAR(255) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, phone VARCHAR(50) DEFAULT NULL, subject VARCHAR(255) DEFAULT NULL, description LONGTEXT DEFAULT NULL, number_of_people INT NOT NULL, status VARCHAR(255) DEFAULT \'in_progress\', mode VARCHAR(255) DEFAULT \'presentiel\', type VARCHAR(255) DEFAULT \'confession\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_F515E1399BEA957A (entite_id), INDEX IDX_F515E1397597D3FE (member_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE meeting_audit (id INT UNSIGNED AUTO_INCREMENT NOT NULL, type VARCHAR(10) NOT NULL COLLATE `utf8mb4_unicode_ci`, object_id VARCHAR(255) NOT NULL COLLATE `utf8mb4_unicode_ci`, discriminator VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, transaction_hash VARCHAR(40) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, diffs JSON DEFAULT NULL, blame_id VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user_fqdn VARCHAR(255) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, blame_user_firewall VARCHAR(100) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, ip VARCHAR(45) DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX type_39fa3685ae1b9d1a9a8cb415f7a708de_idx (type), INDEX object_id_39fa3685ae1b9d1a9a8cb415f7a708de_idx (object_id), INDEX discriminator_39fa3685ae1b9d1a9a8cb415f7a708de_idx (discriminator), INDEX transaction_hash_39fa3685ae1b9d1a9a8cb415f7a708de_idx (transaction_hash), INDEX blame_id_39fa3685ae1b9d1a9a8cb415f7a708de_idx (blame_id), INDEX created_at_39fa3685ae1b9d1a9a8cb415f7a708de_idx (created_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE meeting ADD CONSTRAINT FK_F515E1399BEA957A FOREIGN KEY (entite_id) REFERENCES entite (id)');
        $this->addSql('ALTER TABLE meeting ADD CONSTRAINT FK_F515E1397597D3FE FOREIGN KEY (member_id) REFERENCES `user` (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE meeting DROP FOREIGN KEY FK_F515E1399BEA957A');
        $this->addSql('ALTER TABLE meeting DROP FOREIGN KEY FK_F515E1397597D3FE');
        $this->addSql('DROP TABLE meeting');
        $this->addSql('DROP TABLE meeting_audit');
    }
}
