<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20210313084035 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE xn__bagevgt_qxa_dk_item (id BINARY(16) NOT NULL COMMENT \'(DC2Type:ulid)\', name VARCHAR(255) NOT NULL, weight NUMERIC(10, 6) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE xn__bagevgt_qxa_dk_measurement (id INT AUTO_INCREMENT NOT NULL, item_id BINARY(16) NOT NULL COMMENT \'(DC2Type:ulid)\', volume_unit_id VARCHAR(255) NOT NULL, weight_unit_id VARCHAR(255) NOT NULL, item_name VARCHAR(255) NOT NULL, volume_amount NUMERIC(10, 6) NOT NULL, weight_amount NUMERIC(10, 6) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_AB34E331126F525E (item_id), INDEX IDX_AB34E33193825455 (volume_unit_id), INDEX IDX_AB34E3317794469 (weight_unit_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE xn__bagevgt_qxa_dk_unit (id VARCHAR(255) NOT NULL, name VARCHAR(255) NOT NULL, factor NUMERIC(10, 6) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, type VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement ADD CONSTRAINT FK_AB34E331126F525E FOREIGN KEY (item_id) REFERENCES xn__bagevgt_qxa_dk_item (id)');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement ADD CONSTRAINT FK_AB34E33193825455 FOREIGN KEY (volume_unit_id) REFERENCES xn__bagevgt_qxa_dk_unit (id)');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement ADD CONSTRAINT FK_AB34E3317794469 FOREIGN KEY (weight_unit_id) REFERENCES xn__bagevgt_qxa_dk_unit (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement DROP FOREIGN KEY FK_AB34E331126F525E');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement DROP FOREIGN KEY FK_AB34E33193825455');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement DROP FOREIGN KEY FK_AB34E3317794469');
        $this->addSql('DROP TABLE xn__bagevgt_qxa_dk_item');
        $this->addSql('DROP TABLE xn__bagevgt_qxa_dk_measurement');
        $this->addSql('DROP TABLE xn__bagevgt_qxa_dk_unit');
    }
}
