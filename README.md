## Project context

This repository is based on an existing application developed during **SAÉ 3.01** and has been **forked** to continue its development as part of **SAÉ 4.Real.01** in the **BUT Informatique** program.

The objective of this project is to improve and extend the existing application by working on several aspects such as user experience (UX), code quality, security, automated testing, and developer experience (DX). New features will also be designed and implemented according to the project requirements.

This work is carried out collaboratively using **GitLab**, following an **Agile workflow** (issues, branches, merge requests, and code reviews).

## Team

| Name | GitLab username | Role |
|----------|-----------------|------|
| Simisola Agbe | @agbe0001 | Maintainer |
| Gaël Lefèvre | @lefe0306 | Maintainer |
| Antoine Barthélémy | @bart0104 | Owner |
| Tony Hadj Sadoun | @hadj0030 | Maintainer |



<!--

Ancienne version du README. Appuyons-nous sur ce qui a déjà été fait pour construire un README en anglais et plus précis.

# SAE 3.01 Développement d’une application

## Auteurs


## Installation / Configuration

### Installation par `Composer`

Lancer `composer install` pour installer [PHP Coding Standards Fixer](https://cs.symfony.com/) et le configurer dans PhpStorm (le fichier `.php-cs-fixer.php` contient les règles personnalisées basées sur la recommandation [Symfony](https://symfony.com/doc/current/contributing/code/standards.html)).

### Configurer PhpStorm

Configurer l'intégration de PHP Coding Standards Fixer dans PhpStorm en fixant le jeu de règles sur `Custom` et en désignant `.php-cs-fixer.php` comme fichier de configuration de règles de codage.

## Serveur Web local

### Démarrer le serveur Web

```bash
composer start
```

### Accéder au serveur Web

Naviguez alors à partir de cette adresse : [https://127.0.0.1:8000/](https://127.0.0.1:8000/)

## Configuration de la base de données

Le projet utilise **Doctrine ORM** pour la gestion de la base de données.

### Paramètres de connexion

La configuration de la base de données se fait dans le fichier `.env` situé à la racine du projet.
Modifiez la variable `DATABASE_URL` avec vos identifiants (utilisateur, mot de passe, hôte, nom de la base).

### Création et mise à jour de la base

Pour initialiser complètement la base de données (création, migrations et chargement des données de test), exécutez la commande suivante :

```bash
composer db
```

### Identifiants de connexion (Fixtures)

Une fois la base de données générée, vous pouvez vous connecter avec les comptes suivants :

#### Propriétaires (6) :

-   **Email :** `prop1@example.com` (Propriétaire 1), `prop2@example.com`, etc.
-   **Mot de passe :** `test`

Ces comptes disposent du rôle `ROLE_PROPRIETAIRE` et permettent d'accéder à l'interface de gestion du restaurant.

#### Serveurs (10) :

-   **Email :** `serv1@example.com` (Serveur 1), `serv1@example.com`, etc.
-   **Mot de passe :** `test`

-   Ces comptes disposent du rôle `ROLE_SERVEUR`.

## Style de codage

Le code suit la recommandation [Symfony](https://symfony.com/doc/current/contributing/code/standards.html) :

## Scripts disponibles

-   `composer start` : lance le serveur web de test (`symfony serve`) sans restriction de durée d'exécution
-   `composer test:phpcs` : vérifie le code PHP avec PHP CS Fixer
-   `composer fix:phpcs` : corrige le code PHP avec PHP CS Fixer
-   `composer test:twigcs` : vérifie le code Twig avec Twig CS Fixer
-   `composer fix:twigcs` : corrige le code Twig avec Twig CS Fixer
-   `composer test` : exécute `test:phpcs` et `test:twigcs`
-   `composer fix` : exécute `fix:phpcs` et `fix:twigcs`
-   `composer migration` : exécute `doctrine:migrations:migrate` pour effectuer les migrations
-   `composer db` : exécute `composer db` Génére de façon fiable une nouvelle base de donnée et qui exécute les commandes suivantes :
    -   `php bin/console doctrine:database:drop --force --if-exists` : Destruction forcée de la base de données.
    -   `php bin/console doctrine:database:create` : Création de la base de données.
    -   `php bin/console doctrine:migrations:migrate --no-interaction` : Application des migrations successives sans questions interactives .
    -   `php bin/console doctrine:fixtures:load --no-interaction` : Génération des données factices sans questions interactives .

    
