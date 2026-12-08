# Mini squelette FlightPHP MVC – Validation AJAX (PHP 7 + Bootstrap)

## Objectif
- Formulaire d’inscription avec **validation AJAX** (endpoint JSON) + **soumission finale** (POST classique).
- **Une seule source de vérité** des règles de validation côté serveur (`app/services/Validator.php`).

## Prérequis
- PHP 7.x
- SQLite
- Apache (XAMPP/WAMP/MAMP)
- FlightPHP installé (recommandé via Composer)

## Installation Flight (option Composer)
1) Ouvrir un terminal dans le dossier du projet
2) Installer les dépendances :
```bash
composer install
```
> Si vous êtes offline, vous pouvez préparer le dossier `vendor/` une fois en ligne et le copier sur les PCs des étudiants.

## Configuration DB
1) Créer la base et la table : `database/schema.sql`
2) Configurer l’accès DB : `app/config.php`

*Si base n'est pas encore initialisé*
3) Initialiser la base et insérer les données test
```bash
sqlite3 database/pen-inc.sqlite < database/schema.sql
sqlite3 database/pen-inc.sqlite < database/seed.sql
```

## Lancement
- Placez le projet dans `htdocs/` (ou équivalent).
- Accès (via terminal) : `php -S localhost:8000 -t public public/index`

## Routes
- GET  /register                 -> page formulaire
- POST /register                 -> inscription (revalide + insert)
- POST /api/validate/register     -> validation AJAX (JSON)

## Notes pédagogiques
- AJAX améliore l’UX.
- La sécurité reste côté serveur : `POST /register` **revalide toujours**.
