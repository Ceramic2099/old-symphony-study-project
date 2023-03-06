<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230222084306 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE parent_catalog (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE catalog DROP FOREIGN KEY FK_1B2C3247CC3C66FC');
        $this->addSql('DROP INDEX IDX_1B2C3247CC3C66FC ON catalog');
        $this->addSql('ALTER TABLE catalog CHANGE catalog_id parent_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE catalog ADD CONSTRAINT FK_1B2C3247727ACA70 FOREIGN KEY (parent_id) REFERENCES parent_catalog (id)');
        $this->addSql('CREATE INDEX IDX_1B2C3247727ACA70 ON catalog (parent_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE catalog DROP FOREIGN KEY FK_1B2C3247727ACA70');
        $this->addSql('DROP TABLE parent_catalog');
        $this->addSql('DROP INDEX IDX_1B2C3247727ACA70 ON catalog');
        $this->addSql('ALTER TABLE catalog CHANGE parent_id catalog_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE catalog ADD CONSTRAINT FK_1B2C3247CC3C66FC FOREIGN KEY (catalog_id) REFERENCES catalog (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('CREATE INDEX IDX_1B2C3247CC3C66FC ON catalog (catalog_id)');
    }
}
