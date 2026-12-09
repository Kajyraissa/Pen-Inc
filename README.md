# Pen-Inc – FlightPHP + SQLite

## Prérequis
- PHP 8+
- Extension PHP `pdo_sqlite`
- Composer
- SQLite3

## Installation
```bash
composer install
sqlite3 database/pen-inc.sqlite < database/schema.sql
sqlite3 database/pen-inc.sqlite < database/seed.sql
```

## Lancement
Depuis la racine du projet :
```bash
php -S localhost:8000 -t public public/index.php
```

Puis ouvrir :
```text
http://localhost:8000
```

## Comptes de test
Mot de passe commun : `Demo123!`

| Email | Rôle |
|---|---|
| admin@gmail.com | 3 – Administrateur |
| learasoa@gmail.com | 2 – Gestionnaire |
| petit@gmail.com | 1 – Utilisateur |
| doe@yahoo.com | 1 – Utilisateur |

## Fonctionnalités
- Inscription avec validation AJAX et revalidation côté serveur.
- Connexion avec `password_hash()` et `password_verify()`.
- Déconnexion avec destruction de la session.
- Protection des pages selon les rôles.
- Gestion des clients avec pagination.
- `/users` et `/security` réservés aux administrateurs.
- `/reports` et `/settings` réservés aux gestionnaires et administrateurs.

## Routes principales
- `GET /register` : formulaire d'inscription.
- `POST /register` : inscription.
- `POST /api/validate/register` : validation AJAX.
- `GET /login` : formulaire de connexion.
- `POST /login` : connexion.
- `GET /logout` : déconnexion.
- `GET /customers` : liste des clients.
- `GET /customers/new` : création d’un client.
- `POST /customers` : enregistrement d’un client.
- `GET /customers/@id` : détail d’un client.

La sécurité reste vérifiée côté serveur : les contrôles ne doivent jamais reposer uniquement sur l’affichage du menu ou des boutons.
