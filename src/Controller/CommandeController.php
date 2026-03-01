<?php

namespace App\Controller;

use App\Entity\Boisson;
use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Entity\Menu;
use App\Entity\Plat;
use App\Entity\Produit;
use App\Entity\Restaurant;
use App\Entity\Table;
use App\Form\CommandeType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\ExpressionLanguage\Expression;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(new Expression('is_granted("ROLE_SERVEUR") or is_granted("ROLE_PROPRIETAIRE")'))]
class CommandeController extends AbstractController
{
    #[Route('/{id}/commandes', name: 'app_commande_index')]
    public function index(Restaurant $restaurant, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $isProprio = ($restaurant->getProprietaire() === $user);
        $isServeurDuResto = $restaurant->getServeurs()->contains($user);

        if (!$isProprio && !$isServeurDuResto) {
            throw $this->createAccessDeniedException('Accès interdit');
        }

        $commandes = $restaurant->getCommandes();

        return $this->render('commande/index.html.twig', [
            'restaurant' => $restaurant,
            'commandes' => $commandes,
        ]);
    }

    #[Route('/{id}/{table}/commande/create', name: 'app_commande_create')]
    public function create(Restaurant $restaurant, Table $table, Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $isProprio = $restaurant->getProprietaire() === $user;
        $isServeur = $restaurant->getServeurs()->contains($user);

        if (!$isProprio && !$isServeur) {
            throw $this->createAccessDeniedException();
        }

        if ($table->getRestaurant() !== $restaurant) {
            throw $this->createAccessDeniedException();
        }

        $commande = $em->getRepository(Commande::class)->findCommandeEnCours($restaurant, $table);
        if (!$commande) {
            $commande = new Commande();
            $commande->setRestaurant($restaurant);
            $commande->setTable($table);
            $commande->setStatut('EN_COURS');
            $commande->setDateCommande(new \DateTime());
            $commande->setServeur($isServeur ? $user : null);
            $commande->setPrixTotal(0.0);
        }

        $form = $this->createForm(CommandeType::class, $commande);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $qtys = $request->request->all('qtys');
            $total = 0;

            $commande->getLignes()->clear();

            foreach ($qtys as $produitId => $qty) {
                if ($qty < 1) continue;
                $produit = $em->getRepository(Produit::class)->find($produitId);
                if (!$produit) continue;

                $ligne = new LigneCommande();
                $ligne->setCommande($commande);
                $ligne->setProduit($produit);
                $ligne->setQuantite($qty);
                $ligne->setPrixUnitaire($produit->getPrixProduit());
                $commande->addLigne($ligne);

                $total += $produit->getPrixProduit() * $qty;
            }

            $commande->setPrixTotal($total);
            $commande->setPrixCommande($total);

            $table->setDisponible(false);

            $em->persist($commande);
            $em->flush();

            return $this->redirectToRoute('app_commande_index', ['id' => $restaurant->getId()]);
        }

        $produitsGroupes = [
            'Entrées' => [],
            'Plats' => [],
            'Desserts' => [],
            'Boissons' => [],
            'Menus' => [],
        ];

        foreach ($restaurant->getProduits() as $produit) {
            if ($produit instanceof Boisson) {
                $produitsGroupes['Boissons'][] = $produit;
            } elseif ($produit instanceof Menu) {
                $produitsGroupes['Menus'][] = $produit;
            } elseif ($produit instanceof Plat) {
                $type = $produit->getTypePlat()->getLib();
                $produitsGroupes[$type.'s'][] = $produit;
            }
        }

        return $this->render('commande/create.html.twig', [
            'form' => $form->createView(),
            'restaurant' => $restaurant,
            'table' => $table,
            'serveur' => $user,
            'produitsGroupes' => array_filter($produitsGroupes),
            'commande' => $commande,
        ]);
    }

    #[Route('/{id}/commandes/{commande}/payer', name: 'app_commande_payer')]
    public function payer(Restaurant $restaurant, Commande $commande, EntityManagerInterface $em): Response
    {
        $commande->setIsPaye(true);
        $commande->setStatut('PAYEE');

        $table = $commande->getTable();
        if ($table) {
            foreach ($table->getReservations() as $reservation) {
                if ('Occupee' === $reservation->getStatus()) {
                    $reservation->setStatus('Terminee');
                }
            }
        }
        $em->flush();

        return $this->redirectToRoute('app_commande_index', ['id' => $restaurant->getId()]);
    }

    #[Route('/{id}/commande/{commandeId}/update', name: 'app_commande_update')]
    public function update(Restaurant $restaurant, int $commandeId, Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $commande = $em->getRepository(Commande::class)->find($commandeId);

        if (!$commande || $commande->getRestaurant() !== $restaurant) {
            throw $this->createNotFoundException('Commande introuvable');
        }

        $isProprio = ($restaurant->getProprietaire() === $user);
        $isServeurDuResto = $restaurant->getServeurs()->contains($user);
        if (!$isProprio && !$isServeurDuResto) {
            throw $this->createAccessDeniedException('Accès interdit');
        }

        $form = $this->createForm(CommandeType::class, $commande);
        $form->handleRequest($request);

        $produitsGroupes = ['Entrées' => [], 'Plats' => [], 'Desserts' => [], 'Boissons' => [], 'Menus' => []];
        foreach ($restaurant->getProduits() as $produit) {
            if ($produit instanceof Boisson) {
                $produitsGroupes['Boissons'][] = $produit;
            } elseif ($produit instanceof Menu) {
                $produitsGroupes['Menus'][] = $produit;
            } elseif ($produit instanceof Plat) {
                $type = $produit->getTypePlat()->getLib();
                $produitsGroupes[$type.'s'][] = $produit;
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $qtys = $request->request->all('qtys');
            $total = 0;

            $commande->getLignes()->clear();

            foreach ($qtys as $produitId => $qty) {
                if ($qty < 1) continue;
                $produit = $em->getRepository(Produit::class)->find($produitId);
                if (!$produit) continue;

                $ligne = new LigneCommande();
                $ligne->setCommande($commande);
                $ligne->setProduit($produit);
                $ligne->setQuantite($qty);
                $ligne->setPrixUnitaire($produit->getPrixProduit());
                $commande->addLigne($ligne);

                $total += $produit->getPrixProduit() * $qty;
            }

            $commande->setPrixTotal($total);
            $commande->setPrixCommande($total);

            $em->flush();

            return $this->redirectToRoute('app_commande_index', ['id' => $restaurant->getId()]);
        }

        return $this->render('commande/create.html.twig', [
            'form' => $form->createView(),
            'restaurant' => $restaurant,
            'table' => $commande->getTable(),
            'serveur' => $user,
            'produitsGroupes' => array_filter($produitsGroupes),
        ]);
    }
}
