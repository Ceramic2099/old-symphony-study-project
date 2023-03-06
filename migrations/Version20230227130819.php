<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230227130819 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE goods (id INT AUTO_INCREMENT NOT NULL, catalog_id INT DEFAULT NULL, name VARCHAR(255) NOT NULL, img VARCHAR(255) DEFAULT NULL, description VARCHAR(255) DEFAULT NULL, activ TINYINT(1) NOT NULL, price INT NOT NULL, disc_price INT DEFAULT NULL, count INT NOT NULL, INDEX IDX_563B92DCC3C66FC (catalog_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE goods_seller (goods_id INT NOT NULL, seller_id INT NOT NULL, INDEX IDX_78CAD331B7683595 (goods_id), INDEX IDX_78CAD3318DE820D9 (seller_id), PRIMARY KEY(goods_id, seller_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE seller (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, phone VARCHAR(255) DEFAULT NULL, adres VARCHAR(255) DEFAULT NULL, email VARCHAR(255) NOT NULL, description VARCHAR(255) DEFAULT NULL, img VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE goods ADD CONSTRAINT FK_563B92DCC3C66FC FOREIGN KEY (catalog_id) REFERENCES catalog (id)');
        $this->addSql('ALTER TABLE goods_seller ADD CONSTRAINT FK_78CAD331B7683595 FOREIGN KEY (goods_id) REFERENCES goods (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE goods_seller ADD CONSTRAINT FK_78CAD3318DE820D9 FOREIGN KEY (seller_id) REFERENCES seller (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE goods DROP FOREIGN KEY FK_563B92DCC3C66FC');
        $this->addSql('ALTER TABLE goods_seller DROP FOREIGN KEY FK_78CAD331B7683595');
        $this->addSql('ALTER TABLE goods_seller DROP FOREIGN KEY FK_78CAD3318DE820D9');
        $this->addSql('DROP TABLE goods');
        $this->addSql('DROP TABLE goods_seller');
        $this->addSql('DROP TABLE seller');
    }
}
