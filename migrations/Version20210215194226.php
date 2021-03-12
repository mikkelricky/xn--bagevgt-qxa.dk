<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20210215194226 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_item ADD created_at DATETIME NOT NULL, ADD updated_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement ADD created_at DATETIME NOT NULL, ADD updated_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_volume_unit ADD created_at DATETIME NOT NULL, ADD updated_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_weight_unit ADD created_at DATETIME NOT NULL, ADD updated_at DATETIME NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_item DROP created_at, DROP updated_at');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement DROP created_at, DROP updated_at');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_volume_unit DROP created_at, DROP updated_at');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_weight_unit DROP created_at, DROP updated_at');
    }
}
