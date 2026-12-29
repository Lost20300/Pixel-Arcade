# Pixel Arcade

**English** | [Français](README.fr.md)

Pixel Arcade is a retro-styled website for an online gaming centre. Players create an account, sign in, and reach a dashboard of games, a profile page and their game history. Three of us built it for CS 215 at the University of Regina in Winter 2026, with PHP, MariaDB and plain JavaScript, and no framework.

![The dashboard, with pixel-art chess, coin flip and tic-tac-toe](docs/dashboard.jpg)

## What it does

- **Accounts**: sign up, sign in, sign out and delete your account.
- **Protected pages**: the dashboard, profile and history send you to the login page unless you're signed in.
- **Dashboard**: an animated banner and a grid of games.
- **Profile**: shows your nickname, avatar and date of birth, and saves changes without reloading the page.

## How it works

| Part | Technology |
|---|---|
| Pages and server logic | PHP, with sessions for signed-in players |
| Database | MariaDB, through PDO |
| Browser code | Plain JavaScript and the Fetch API |
| Look | Hand-written CSS and the Press Start 2P font |

**Passwords** are stored as hashes made with `password_hash` and checked with `password_verify`.

**Every query that takes user input is a prepared statement**, so what someone types is never run as SQL.

**The database has three tables.** `game_history` links a player, an opponent and a game with foreign keys. Deleting a player deletes their history, while a deleted opponent is only blanked out, so the other player keeps the match.

```mermaid
erDiagram
    users ||--o{ game_history : plays
    users |o--o{ game_history : "is the opponent in"
    games ||--o{ game_history : "is played in"
```

## Who did what

This is a public copy of our team's private repository, published without its commit history.

| Person | Main work |
|---|---|
| Jean-Baptiste | Database, database connection, sign-up, login, logout and dashboard |
| Michael | Profile saving, form validation, game history page and shared stylesheet |
| Jieun Yoon | Profile page layout, and styles for the profile and history pages |

## Running it

You need PHP 8 with PDO for MySQL, and MariaDB or MySQL.

1. Create a database and import `DB.sql` into it.
2. Copy `db_config.example.php` to `db_config.php`, and put your own database name, user and password there.
3. Run `php -S localhost:8000` in this folder.
4. Open `http://localhost:8000/signup.php` and create an account. The sample players in `DB.sql` can't sign in, because their passwords use a different hash format.

## Current state

This is a course project, and some parts aren't finished:

- The games themselves aren't built, so the Play links lead nowhere yet.
- The history page shows sample matches instead of reading `game_history`.
- The photo upload button isn't connected.
