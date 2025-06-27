<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250421114903 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'add member_id to availability and category_fonction_id to budget table';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE availability ADD member_id INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE availability ADD CONSTRAINT FK_3FB7A2BF7597D3FE FOREIGN KEY (member_id) REFERENCES `user` (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_3FB7A2BF7597D3FE ON availability (member_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE budget ADD category_fonction_id INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE budget ADD CONSTRAINT FK_73F2F77BE013DB4B FOREIGN KEY (category_fonction_id) REFERENCES category_fonction (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_73F2F77BE013DB4B ON budget (category_fonction_id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE availability DROP FOREIGN KEY FK_3FB7A2BF7597D3FE
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_3FB7A2BF7597D3FE ON availability
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE availability DROP member_id
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE budget DROP FOREIGN KEY FK_73F2F77BE013DB4B
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_73F2F77BE013DB4B ON budget
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE budget DROP category_fonction_id
        SQL);
    }
}
