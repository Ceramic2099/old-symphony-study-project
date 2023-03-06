<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230223143629 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE catalog DROP FOREIGN KEY FK_1B2C3247727ACA70');
        $this->addSql('DROP TABLE parent_catalog');
        $this->addSql('ALTER TABLE banner CHANGE disc `desc` VARCHAR(255) DEFAULT NULL');
        $this->addSql('DROP INDEX IDX_1B2C3247727ACA70 ON catalog');
        $this->addSql('ALTER TABLE catalog ADD sort INT NOT NULL, DROP parent_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE parent_catalog (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, image VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE banner CHANGE `desc` disc VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE catalog ADD parent_id INT DEFAULT NULL, DROP sort');
        $this->addSql('ALTER TABLE catalog ADD CONSTRAINT FK_1B2C3247727ACA70 FOREIGN KEY (parent_id) REFERENCES parent_catalog (id)');
        $this->addSql('CREATE INDEX IDX_1B2C3247727ACA70 ON catalog (parent_id)');
    }
}
