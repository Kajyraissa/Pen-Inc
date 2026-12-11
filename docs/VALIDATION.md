# Règles de validation des formulaires

La validation de référence est **côté serveur** (`app/services/Validator.php`). Le navigateur applique les mêmes limites (`maxlength`) et, pour l'inscription, appelle le même validateur en AJAX (`POST /api/validate/register`) : le client n'est donc jamais plus permissif ni plus strict que le serveur.

Chaque message d'erreur s'affiche **sous le champ concerné** (`.invalid-feedback`), et la saisie est **conservée** après une erreur (sauf les mots de passe, volontairement).

## Inscription (`/register`) et Ajout d'un client (`/customers/new`)

| Champ | Règles | Message d'erreur |
|---|---|---|
| Nom | obligatoire, 2 à 100 caractères | « Le nom doit contenir au moins 2 caractères. » / « …ne doit pas dépasser 100 caractères. » |
| Prénom | obligatoire, 2 à 100 caractères | idem |
| E-mail | obligatoire, format valide, 254 caractères max, enregistré en minuscules, unique (sans tenir compte de la casse) | « L'email est obligatoire. » / « L'email n'est pas valide… » / « Cet email est déjà utilisé. » |
| Téléphone | obligatoire, espaces ignorés, chiffres uniquement, 8 à 15 chiffres | « Le téléphone doit contenir entre 8 et 15 chiffres. » / « …que des chiffres. » |
| Mot de passe | obligatoire, 8 à 72 caractères (limite de bcrypt) | « Le mot de passe doit contenir au moins 8 caractères. » / « …ne doit pas dépasser 72 caractères. » |
| Confirmation | obligatoire, identique au mot de passe | « Veuillez confirmer le mot de passe. » / « Les mots de passe ne correspondent pas. » |
| Adresse (client seulement) | facultative, 255 caractères max | « L'adresse ne doit pas dépasser 255 caractères. » |

## Modification d'un client (`/customers/@id/edit`)

Mêmes règles que ci-dessus, **sans mot de passe**. L'unicité de l'e-mail ignore le compte du client modifié (il peut garder son e-mail).

## Connexion (`/login`)

| Champ | Règles | Message d'erreur |
|---|---|---|
| E-mail | obligatoire, format valide, 254 max (insensible à la casse) | « L'email est obligatoire. » / « L'email n'est pas valide… » |
| Mot de passe | obligatoire | « Le mot de passe est obligatoire. » |
| Identifiants | doivent correspondre à un compte | « Email ou mot de passe incorrect. » (volontairement générique : on ne révèle pas si l'e-mail existe) |

## Suppression d'un client (`/customers/@id/delete`)

Pas de champ de saisie : page de confirmation avec jeton à usage unique. Refusée si le client a des commandes.

## Protection contre le double envoi

- **Jeton à usage unique** (`app/services/FormToken.php`) dans un champ caché `form_token` sur l'inscription, la connexion, l'ajout et la modification d'un client (la suppression avait déjà le sien). Il est consommé à chaque envoi : renvoyer le même formulaire (double clic, actualisation de la page, rejeu) est refusé avec le message « Ce formulaire a déjà été envoyé ou a expiré… », sans créer de doublon. Après une erreur de validation, un nouveau jeton est émis avec le formulaire réaffiché.
- **Bouton désactivé** pendant l'envoi (`public/js/form-guard.js`, et `validation-ajax.js` pour l'inscription) ; il est réactivé si la validation échoue.
- En cas d'inscriptions simultanées avec le même e-mail, la contrainte `UNIQUE` de la base tranche et l'erreur « Cet email est déjà utilisé » s'affiche au lieu d'une erreur 500.
