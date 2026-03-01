<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260115073609 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE personne CHANGE roles roles JSON NOT NULL');
        $this->addSql("ALTER TABLE commande ADD statut VARCHAR(50) NOT NULL DEFAULT 'en cours'");
        $this->addSql("ALTER TABLE commande ADD prix_total DECIMAL(10,2) NOT NULL DEFAULT 0");
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE personne CHANGE roles roles LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql("ALTER TABLE commande DROP COLUMN statut");
        $this->addSql("ALTER TABLE commande DROP COLUMN prix_total");
    }
}
