<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20210214170505 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE xn__bagevgt_qxa_dk_measurement (id INT AUTO_INCREMENT NOT NULL, item_id BINARY(16) NOT NULL COMMENT \'(DC2Type:ulid)\', item_name VARCHAR(255) NOT NULL, volume_amount NUMERIC(10, 6) NOT NULL, volume_unit VARCHAR(255) NOT NULL, weight_amount NUMERIC(10, 6) NOT NULL, weight_unit VARCHAR(255) NOT NULL, INDEX IDX_AB34E331126F525E (item_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement ADD CONSTRAINT FK_AB34E331126F525E FOREIGN KEY (item_id) REFERENCES xn__bagevgt_qxa_dk_item (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE xn__bagevgt_qxa_dk_measurement');
    }
}
