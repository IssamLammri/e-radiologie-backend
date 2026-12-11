<?php

declare(strict_types=1);

namespace DoctrineMigrations\MySQL;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261211160000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute les images multiples des planchages et le contenu HTML des règles de classification.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE dems_exercise ADD image_paths JSON DEFAULT NULL');
        $this->addSql('UPDATE dems_exercise SET image_paths = JSON_ARRAY(image_path) WHERE image_path <> \'\'');
        $this->addSql("UPDATE dems_exercise SET image_paths = JSON_ARRAY() WHERE image_path = ''");
        $this->addSql('ALTER TABLE dems_exercise MODIFY image_paths JSON NOT NULL');
        $this->addSql("ALTER TABLE medical_classification ADD rules_mode VARCHAR(16) NOT NULL DEFAULT 'STRUCTURED', ADD rules_html LONGTEXT DEFAULT NULL");
        $this->addSql("UPDATE medical_classification SET rules_html = ''");
        $this->addSql('ALTER TABLE medical_classification MODIFY rules_mode VARCHAR(16) NOT NULL');
        $this->addSql('ALTER TABLE medical_classification MODIFY rules_html LONGTEXT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE dems_exercise DROP image_paths');
        $this->addSql('ALTER TABLE medical_classification DROP rules_mode, DROP rules_html');
    }
}
