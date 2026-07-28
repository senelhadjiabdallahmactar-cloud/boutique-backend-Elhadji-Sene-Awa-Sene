# Boutique Backend — CCP 2026

Backend Laravel de l'application **Gestion de Boutique** : application web (Blade) avec authentification et gestion des rôles, API REST documentée avec Swagger.

## Membres du binôme

- Elhadji Abdallah Mactar SENE
- Awa SENE

## Stack technique

- Laravel 11
- MySQL
- Laravel Sanctum (authentification API par token)
- L5-Swagger (documentation API)

## Installation

### Prérequis

- PHP >= 8.2
- Composer
- MySQL (via XAMPP ou autre)

### Étapes

1. Cloner le dépôt :
```bash
git clone https://github.com/senelhadjiabdallahmactar-cloud/boutique-backend-Elhadji-Sene-Awa-Sene.git
cd boutique-backend-Elhadji-Sene-Awa-Sene
```

2. Installer les dépendances :
```Terminal
composer install
```

3. Copier le fichier d'environnement et générer la clé d'application :
```Terminal
cp .env.example .env
php artisan key:generate
```

4. Configurer la base de données dans `.env` :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=boutique
DB_USERNAME=root
DB_PASSWORD=
```

5. Créer la base de données `boutique` dans MySQL (via phpMyAdmin ou en ligne de commande).

6. Lancer les migrations et les seeders (données de démo) :
```Terminal
php artisan migrate --seed
```

7. Générer la documentation Swagger :
```Terminal
php artisan l5-swagger:generate
```

8. Lancer le serveur :
```Terminal
php artisan serve
```

L'application est accessible sur `http://127.0.0.1:8000`.

## Comptes de test

| Rôle | Email | Mot de passe |
|---|---|---|
| Admin | admin@boutique.com | password123 |
| Gestionnaire | gestionnaire@boutique.com | password123 |
| Employé | employe@boutique.com | password123 |

## URLs importantes

| Page / Endpoint | URL |
|---|---|
| Application web (Blade) | http://127.0.0.1:8000 |
| Documentation Swagger | http://127.0.0.1:8000/api/documentation |
| Base URL de l'API | http://127.0.0.1:8000/api |

## Rôles et permissions

| Fonctionnalité | Non connecté | Employé | Gestionnaire | Admin |
|---|:---:|:---:|:---:|:---:|
| Consulter la page d'accueil | ✅ | ✅ | ✅ | ✅ |
| Consulter le catalogue produits | ✅ | ✅ | ✅ | ✅ |
| Consulter les catégories | ❌ | ✅ | ✅ | ✅ |
| Consulter les acheteurs | ❌ | ✅ | ✅ | ✅ |
| Enregistrer un achat | ❌ | ✅ | ✅ | ✅ |
| CRUD catégories/produits/acheteurs | ❌ | ❌ | ✅ | ✅ |
| Gérer les utilisateurs et leurs rôles | ❌ | ❌ | ❌ | ✅ |

## Repository lié

Frontend React : https://github.com/senelhadjiabdallahmactar-cloud/boutique-frontend-Elhadji-Sene-Awa-Sene

## Notes du binôme
README relu et validé par Awa SENE.