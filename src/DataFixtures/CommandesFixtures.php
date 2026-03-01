<?php

namespace App\DataFixtures;

use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Entity\Produit;
use App\Entity\Restaurant;
use App\Entity\Serveur;
use App\Entity\Table;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class CommandesFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $restaurants = $manager->getRepository(Restaurant::class)->findAll();

        foreach ($restaurants as $restaurant) {
            $produits = $manager->getRepository(Produit::class)->findBy(['restaurant' => $restaurant]);
            $serveurs = $manager->getRepository(Serveur::class)->findBy(['restaurant' => $restaurant]);
            $tables = $manager->getRepository(Table::class)->findBy(['restaurant' => $restaurant]);

            for ($i = 0; $i < 5; ++$i) {
                $unServeur = $serveurs[array_rand($serveurs)];
                $uneTable = $tables[array_rand($tables)];
                shuffle($produits);

                $selection = array_slice($produits, 0, rand(1, min(10, count($produits))));
                $commande = new Commande();
                $total = 0;
                foreach ($selection as $p) {
                    $ligne = new LigneCommande();
                    $ligne->setProduit($p);
                    $ligne->setQuantite(rand(1, 3));
                    $ligne->setPrixUnitaire($p->getPrixProduit());
                    $commande->addLigne($ligne);

                    $total += $p->getPrixProduit() * $ligne->getQuantite();
                }

                $commande->setRestaurant($restaurant);
                $commande->setServeur($unServeur);
                $commande->setTable($uneTable);
                $commande->setPrixCommande($total);
                $commande->setPrixTotal($total);

                $manager->persist($commande);
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            RestaurantFixtures::class,
            ProduitFixtures::class,
            ServeurFixtures::class,
            TableFixtures::class,
        ];
    }
}
