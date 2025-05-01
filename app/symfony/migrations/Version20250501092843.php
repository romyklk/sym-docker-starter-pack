<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250501092843 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'availability meeting relation updated';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE meeting_availability (meeting_id INT NOT NULL, availability_id INT NOT NULL, INDEX IDX_1FF4470267433D9C (meeting_id), INDEX IDX_1FF4470261778466 (availability_id), PRIMARY KEY(meeting_id, availability_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE meeting_availability ADD CONSTRAINT FK_1FF4470267433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE meeting_availability ADD CONSTRAINT FK_1FF4470261778466 FOREIGN KEY (availability_id) REFERENCES availability (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE availability DROP FOREIGN KEY FK_3FB7A2BF67433D9C
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_3FB7A2BF67433D9C ON availability
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE availability DROP meeting_id
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE meeting_availability DROP FOREIGN KEY FK_1FF4470267433D9C
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE meeting_availability DROP FOREIGN KEY FK_1FF4470261778466
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE meeting_availability
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE availability ADD meeting_id INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE availability ADD CONSTRAINT FK_3FB7A2BF67433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id) ON UPDATE NO ACTION ON DELETE NO ACTION
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_3FB7A2BF67433D9C ON availability (meeting_id)
        SQL);
    }
}
