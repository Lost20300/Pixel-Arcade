# Pixel Arcade

[English](README.md) | **Français**

Pixel Arcade est un site web au style rétro pour un centre de jeux en ligne. Les joueurs créent un compte, se connectent, et accèdent à un tableau de bord avec les jeux, à leur profil et à l'historique de leurs parties. Nous l'avons créé à trois pour le cours CS 215 de l'Université de Regina, à l'hiver 2026, avec PHP, MariaDB et du JavaScript pur, sans framework.

![Le tableau de bord, avec les échecs, le pile ou face et le morpion en pixel art](docs/dashboard.jpg)

## Ce que fait le site

- **Comptes** : inscription, connexion, déconnexion et suppression du compte.
- **Pages protégées** : le tableau de bord, le profil et l'historique renvoient à la page de connexion si vous n'êtes pas connecté.
- **Tableau de bord** : une bannière animée et une grille de jeux.
- **Profil** : affiche votre pseudo, votre avatar et votre date de naissance, et enregistre les changements sans recharger la page.

## Comment ça marche

| Élément | Technologie |
|---|---|
| Pages et logique du serveur | PHP, avec des sessions pour les joueurs connectés |
| Base de données | MariaDB, avec PDO |
| Code du navigateur | JavaScript pur et l'API Fetch |
| Apparence | CSS écrit à la main et la police Press Start 2P |

**Les mots de passe** sont enregistrés sous forme de hachages créés avec `password_hash` et vérifiés avec `password_verify`.

**Chaque requête qui reçoit une saisie de l'utilisateur est une requête préparée** : ce que quelqu'un tape n'est donc jamais exécuté comme du SQL.

**La base de données contient trois tables.** `game_history` relie un joueur, un adversaire et un jeu avec des clés étrangères. Supprimer un joueur supprime son historique. Si c'est l'adversaire qui est supprimé, il est seulement effacé de la partie, et l'autre joueur la garde.

```mermaid
erDiagram
    users ||--o{ game_history : joue
    users |o--o{ game_history : "est l'adversaire dans"
    games ||--o{ game_history : "est joué dans"
```

## Qui a fait quoi

Ce dépôt est une copie publique du dépôt privé de notre équipe, publiée sans l'historique des commits.

| Personne | Travail principal |
|---|---|
| Jean-Baptiste | Base de données, connexion à la base, inscription, connexion, déconnexion et tableau de bord |
| Michael | Enregistrement du profil, validation des formulaires, page d'historique et feuille de style commune |
| Jieun Yoon | Mise en page du profil, et styles des pages de profil et d'historique |

## L'installer

Il faut PHP 8 avec PDO pour MySQL, et MariaDB ou MySQL.

1. Créez une base de données et importez-y `DB.sql`.
2. Copiez `db_config.example.php` sous le nom `db_config.php`, et mettez-y le nom de votre base, votre utilisateur et votre mot de passe.
3. Lancez `php -S localhost:8000` dans ce dossier.
4. Ouvrez `http://localhost:8000/signup.php` et créez un compte. Les joueurs d'exemple de `DB.sql` ne peuvent pas se connecter, car leurs mots de passe utilisent un autre format de hachage.

## État actuel

C'est un projet de cours, et certaines parties ne sont pas terminées :

- Les jeux eux-mêmes ne sont pas programmés, donc les liens Play ne mènent encore nulle part.
- La page d'historique affiche des parties d'exemple au lieu de lire `game_history`.
- Le bouton d'envoi de photo n'est pas encore relié.
