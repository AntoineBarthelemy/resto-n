<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260228112116 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE ligne_commande (id INT AUTO_INCREMENT NOT NULL, commande_id INT NOT NULL, produit_id INT NOT NULL, quantite INT NOT NULL, prix_unitaire DOUBLE PRECISION NOT NULL, INDEX IDX_COMMANDE (commande_id), INDEX IDX_PRODUIT (produit_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE ligne_commande ADD CONSTRAINT FK_LIGNE_COMMANDE FOREIGN KEY (commande_id) REFERENCES commande(id)');
        $this->addSql('ALTER TABLE ligne_commande ADD CONSTRAINT FK_LIGNE_PRODUIT FOREIGN KEY (produit_id) REFERENCES produit(id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE ligne_commande DROP FOREIGN KEY FK_LIGNE_COMMANDE');
        $this->addSql('ALTER TABLE ligne_commande DROP FOREIGN KEY FK_LIGNE_PRODUIT');
        $this->addSql('DROP TABLE ligne_commande');
    }
}
