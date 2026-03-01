<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260227120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Added/renamed tables_id to table_id';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE commande ADD table_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE commande ADD CONSTRAINT FK_COMMANDE_TABLE FOREIGN KEY (table_id) REFERENCES `table` (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE commande DROP FOREIGN KEY FK_COMMANDE_TABLE');
        $this->addSql('ALTER TABLE commande DROP COLUMN table_id');
    }
}
