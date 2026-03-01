<?php

namespace App\Factory;

use App\Entity\Commande;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Commande>
 */
final class CommandeFactory extends PersistentProxyObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
        parent::__construct();
    }

    #[\Override]
    public static function class(): string
    {
        return Commande::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'dateCommande' => \DateTime::createFromFormat('Y-m-d H:i:s', self::faker()->dateTimeBetween('-1 day', 'now')->format('Y-m-d H:i:s')),
            'prixCommande' => 0.0,
            'prixTotal' => 0.0,
            'statut' => 'en cours',
            'isPaye' => true,
            'table' => TableFactory::random(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Commande $commande): void {})
            ;
    }
}
