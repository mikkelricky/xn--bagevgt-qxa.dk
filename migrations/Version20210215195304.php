<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20210215195304 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement ADD volume_unit_id VARCHAR(255) NOT NULL, ADD weight_unit_id VARCHAR(255) NOT NULL, DROP volume_unit, DROP weight_unit');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement ADD CONSTRAINT FK_AB34E33193825455 FOREIGN KEY (volume_unit_id) REFERENCES xn__bagevgt_qxa_dk_volume_unit (id)');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement ADD CONSTRAINT FK_AB34E3317794469 FOREIGN KEY (weight_unit_id) REFERENCES xn__bagevgt_qxa_dk_weight_unit (id)');
        $this->addSql('CREATE INDEX IDX_AB34E33193825455 ON xn__bagevgt_qxa_dk_measurement (volume_unit_id)');
        $this->addSql('CREATE INDEX IDX_AB34E3317794469 ON xn__bagevgt_qxa_dk_measurement (weight_unit_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement DROP FOREIGN KEY FK_AB34E33193825455');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement DROP FOREIGN KEY FK_AB34E3317794469');
        $this->addSql('DROP INDEX IDX_AB34E33193825455 ON xn__bagevgt_qxa_dk_measurement');
        $this->addSql('DROP INDEX IDX_AB34E3317794469 ON xn__bagevgt_qxa_dk_measurement');
        $this->addSql('ALTER TABLE xn__bagevgt_qxa_dk_measurement ADD volume_unit VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, ADD weight_unit VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, DROP volume_unit_id, DROP weight_unit_id');
    }
}
