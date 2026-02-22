# MiamMCP

> Projet de demonstration dans le cadre d'un article publie sur [yoandev.co](https://yoandev.co).

Application de commande de nourriture avec **Symfony 8** et **WebMCP**.

Article complet : [WebMCP : Quand vos pages web parlent directement a l'IA](https://yoandev.co/webmcp-symfony-food-ordering/).

## Principe

MiamMCP expose 4 outils WebMCP via `navigator.modelContext.registerTool()` en JavaScript vanilla. L'IA (Claude via l'extension Chrome) peut :

- Chercher des restaurants par cuisine
- Consulter le menu d'un restaurant
- Passer une commande
- Consulter les commandes en cours (invisible dans l'UI)

## Prerequis

- PHP 8.4+
- [Symfony CLI](https://symfony.com/download)
- [Chrome Beta](https://www.google.com/chrome/beta/) 146+ avec le flag `chrome://flags/#enable-webmcp-testing` active
- [Extension Claude](https://chromewebstore.google.com/detail/claude/danfohhfmhbpjfaonkbpimhpfdpejmck) pour Chrome

## Installation

```bash
# Installer les dependances
composer install

# Creer la base de donnees SQLite et executer les migrations
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate --no-interaction

# Charger les fixtures (5 restaurants, 34 plats)
php bin/console doctrine:fixtures:load --no-interaction

# Lancer le serveur
symfony serve
```

Ouvrir http://localhost:8000 dans Chrome Beta.

## Stack

- Symfony 8 (webapp)
- SQLite
- Doctrine ORM
- JavaScript vanilla (aucune dependance front)

## API

| Methode | Route | Description |
|---------|-------|-------------|
| GET | `/api/restaurants` | Liste des restaurants (filtre `?cuisine=`) |
| GET | `/api/restaurants/{id}/menu` | Menu d'un restaurant |
| GET | `/api/orders` | Commandes en cours |
| POST | `/api/orders` | Passer une commande |

## Outils WebMCP

| Outil | Description |
|-------|-------------|
| `search_restaurants` | Recherche par cuisine |
| `get_menu` | Carte d'un restaurant |
| `place_order` | Passe une commande |
| `get_pending_orders` | Commandes en cours (invisible dans l'UI) |

## Licence

MIT
