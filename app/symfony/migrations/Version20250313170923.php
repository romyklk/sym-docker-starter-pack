<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250313170923 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'remove programme and programme_donation tables and their relations with other tables';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE count_attendance DROP FOREIGN KEY FK_323E091662BB7AEE');
        $this->addSql('ALTER TABLE storie_event DROP FOREIGN KEY FK_8E3D9FFE62BB7AEE');
        $this->addSql('ALTER TABLE programme_donation DROP FOREIGN KEY FK_4B54784562BB7AEE');
        $this->addSql('ALTER TABLE programme_donation DROP FOREIGN KEY FK_4B5478454DC1279C');
        $this->addSql('DROP TABLE programme');
        $this->addSql('DROP TABLE programme_donation');
        $this->addSql('DROP INDEX IDX_323E091662BB7AEE ON count_attendance');
        $this->addSql('ALTER TABLE count_attendance DROP programme_id');
        $this->addSql('ALTER TABLE storie_event DROP FOREIGN KEY FK_8E3D9FFE9A1887DC');
        $this->addSql('ALTER TABLE storie_event DROP FOREIGN KEY FK_8E3D9FFE4E7B3801');
        $this->addSql('ALTER TABLE storie_event DROP FOREIGN KEY FK_8E3D9FFE9BEA957A');
        $this->addSql('ALTER TABLE storie_event DROP FOREIGN KEY FK_8E3D9FFE32C8A3DE');
        $this->addSql('ALTER TABLE storie_event DROP FOREIGN KEY FK_8E3D9FFEF675F31B');
        $this->addSql('ALTER TABLE storie_event DROP FOREIGN KEY FK_8E3D9FFE4DC1279C');
        $this->addSql('DROP INDEX IDX_8E3D9FFE9BEA957A ON storie_event');
        $this->addSql('DROP INDEX IDX_8E3D9FFE9A1887DC ON storie_event');
        $this->addSql('DROP INDEX IDX_8E3D9FFE62BB7AEE ON storie_event');
        $this->addSql('DROP INDEX IDX_8E3D9FFE4E7B3801 ON storie_event');
        $this->addSql('DROP INDEX IDX_8E3D9FFE32C8A3DE ON storie_event');
        $this->addSql('DROP INDEX IDX_8E3D9FFE4DC1279C ON storie_event');
        $this->addSql('DROP INDEX IDX_8E3D9FFEF675F31B ON storie_event');
        $this->addSql('ALTER TABLE storie_event DROP author_id, DROP entite_id, DROP packaging_id, DROP subscription_id, DROP organization_id, DROP programme_id, DROP donation_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE programme (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, number INT DEFAULT NULL, event_date DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', description VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE programme_donation (programme_id INT NOT NULL, donation_id INT NOT NULL, INDEX IDX_4B54784562BB7AEE (programme_id), INDEX IDX_4B5478454DC1279C (donation_id), PRIMARY KEY(programme_id, donation_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE programme_donation ADD CONSTRAINT FK_4B54784562BB7AEE FOREIGN KEY (programme_id) REFERENCES programme (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE programme_donation ADD CONSTRAINT FK_4B5478454DC1279C FOREIGN KEY (donation_id) REFERENCES donation (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE count_attendance ADD programme_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE count_attendance ADD CONSTRAINT FK_323E091662BB7AEE FOREIGN KEY (programme_id) REFERENCES programme (id)');
        $this->addSql('CREATE INDEX IDX_323E091662BB7AEE ON count_attendance (programme_id)');
        $this->addSql('ALTER TABLE storie_event ADD author_id INT DEFAULT NULL, ADD entite_id INT DEFAULT NULL, ADD packaging_id INT DEFAULT NULL, ADD subscription_id INT DEFAULT NULL, ADD organization_id INT DEFAULT NULL, ADD programme_id INT DEFAULT NULL, ADD donation_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE storie_event ADD CONSTRAINT FK_8E3D9FFE9A1887DC FOREIGN KEY (subscription_id) REFERENCES subscription (id)');
        $this->addSql('ALTER TABLE storie_event ADD CONSTRAINT FK_8E3D9FFE4E7B3801 FOREIGN KEY (packaging_id) REFERENCES packaging (id)');
        $this->addSql('ALTER TABLE storie_event ADD CONSTRAINT FK_8E3D9FFE9BEA957A FOREIGN KEY (entite_id) REFERENCES entite (id)');
        $this->addSql('ALTER TABLE storie_event ADD CONSTRAINT FK_8E3D9FFE32C8A3DE FOREIGN KEY (organization_id) REFERENCES organization (id)');
        $this->addSql('ALTER TABLE storie_event ADD CONSTRAINT FK_8E3D9FFE62BB7AEE FOREIGN KEY (programme_id) REFERENCES programme (id)');
        $this->addSql('ALTER TABLE storie_event ADD CONSTRAINT FK_8E3D9FFEF675F31B FOREIGN KEY (author_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE storie_event ADD CONSTRAINT FK_8E3D9FFE4DC1279C FOREIGN KEY (donation_id) REFERENCES donation (id)');
        $this->addSql('CREATE INDEX IDX_8E3D9FFE9BEA957A ON storie_event (entite_id)');
        $this->addSql('CREATE INDEX IDX_8E3D9FFE9A1887DC ON storie_event (subscription_id)');
        $this->addSql('CREATE INDEX IDX_8E3D9FFE62BB7AEE ON storie_event (programme_id)');
        $this->addSql('CREATE INDEX IDX_8E3D9FFE4E7B3801 ON storie_event (packaging_id)');
        $this->addSql('CREATE INDEX IDX_8E3D9FFE32C8A3DE ON storie_event (organization_id)');
        $this->addSql('CREATE INDEX IDX_8E3D9FFE4DC1279C ON storie_event (donation_id)');
        $this->addSql('CREATE INDEX IDX_8E3D9FFEF675F31B ON storie_event (author_id)');
    }
}
