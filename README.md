# Pen-Inc – FlightPHP + SQLite

## Lancement (PHP 8+, extension `pdo_sqlite` requise)
```bash
php -S localhost:8000 -t public public/index.php
```
Puis ouvrir http://localhost:8000 (important : le dossier `public/` doit être la racine du site).

## Comptes de test (mot de passe : `Demo123!`)
| Email | Rôle |
|---|---|
| admin@gmail.com | 3 – Administrateur (tout) |
| learasoa@gmail.com | 2 – Gestionnaire (+ /reports, /settings) |
| petit@gmail.com | 1 – Utilisateur (pages de base) |

## Fonctionnalités
- Inscription (`/register`) avec validation AJAX + revalidation serveur, rôle 1 par défaut
- Connexion (`/login`) avec `password_hash` / `password_verify`
- Déconnexion (`/logout`)
- Pages protégées par rôle (`Auth::requireRole`) : /users, /security = admin ; /reports, /settings = gestionnaire+admin ; 403 sinon
- Menu filtré selon le rôle
