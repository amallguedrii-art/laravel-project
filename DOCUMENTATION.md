# 📚 Blog REST API - Documentation Complète

## Table des Matières
1. [Vue d'ensemble](#vue-densemble)
2. [Architecture du Projet](#architecture-du-projet)
3. [Installation](#installation)
4. [Configuration](#configuration)
5. [Structure de la Base de Données](#structure-de-la-base-de-données)
6. [Endpoints API](#endpoints-api)
7. [Authentification JWT](#authentification-jwt)
8. [Tests](#tests)
9. [Exemples d'Utilisation](#exemples-dutilisation)

---

## Vue d'ensemble

### Description
API RESTful complète pour la gestion d'un blog développée avec **Laravel 12** et **JWT Authentication**. Cette API permet la gestion des utilisateurs, l'authentification sécurisée, et les opérations CRUD sur les articles de blog.

### Technologies Utilisées
- **Framework**: Laravel 12
- **Langage**: PHP 8.2+
- **Base de données**: MySQL / SQLite
- **Authentification**: JWT (tymon/jwt-auth)
- **Validation**: Laravel Form Requests
- **Tests**: Postman

### Fonctionnalités Principales
✅ Inscription et connexion utilisateur  
✅ Authentification par token JWT  
✅ CRUD complet sur les articles  
✅ Gestion des brouillons et articles publiés  
✅ Autorisation basée sur la propriété  
✅ Validation des données  
✅ Rate limiting  

---

## Architecture du Projet

### Structure des Dossiers
```
blog-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php      # Gestion authentification
│   │   │   └── PostController.php      # Gestion articles
│   │   ├── Requests/
│   │   │   ├── RegisterRequest.php     # Validation inscription
│   │   │   ├── LoginRequest.php        # Validation connexion
│   │   │   ├── StorePostRequest.php    # Validation création article
│   │   │   └── UpdatePostRequest.php   # Validation modification article
│   │   └── Middleware/
│   └── Models/
│       ├── User.php                     # Modèle utilisateur + JWT
│       └── Post.php                     # Modèle article
├── config/
│   ├── auth.php                         # Configuration JWT guard
│   └── jwt.php                          # Configuration JWT
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   └── 2025_12_22_111150_create_posts_table.php
│   └── seeders/
│       └── DatabaseSeeder.php           # Données de test
├── routes/
│   ├── api.php                          # Routes API
│   └── web.php                          # Routes web
└── bootstrap/
    └── app.php                          # Configuration routes
```

### Flux de Données

```
Client (Postman/Frontend)
    ↓
Routes API (/api/*)
    ↓
Middleware (JWT Auth)
    ↓
Controllers (Auth/Post)
    ↓
Form Requests (Validation)
    ↓
Models (User/Post)
    ↓
Database (MySQL/SQLite)
```

---

## Installation

### Prérequis
- PHP >= 8.2
- Composer
- MySQL ou SQLite
- Git (optionnel)

### Étapes d'Installation

#### 1. Cloner ou Accéder au Projet
```bash
cd c:\Users\MSI\OneDrive\Desktop\chayma\blog-api
```

#### 2. Installer les Dépendances
```bash
composer install
```

#### 3. Configuration de l'Environnement
```bash
# Copier le fichier d'environnement
copy .env.example .env

# Générer la clé d'application
php artisan key:generate
```

#### 4. Configurer la Base de Données
Modifier le fichier `.env` :

**Pour MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_api
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

**Pour SQLite (déjà configuré):**
```env
DB_CONNECTION=sqlite
```

#### 5. Créer la Base de Données (MySQL uniquement)
```sql
CREATE DATABASE blog_api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### 6. Exécuter les Migrations et Seeders
```bash
php artisan migrate:fresh --seed
```

Cette commande va :
- Créer les tables `users`, `posts`, `sessions`, etc.
- Insérer 5 utilisateurs de test
- Créer 20+ articles (brouillons et publiés)
- Créer un utilisateur de test spécifique

#### 7. Démarrer le Serveur
```bash
php artisan serve
```

Le serveur démarre sur : **http://localhost:8000**

---

## Configuration

### JWT Configuration
Le JWT est déjà configuré. Paramètres par défaut :
- **TTL (Time To Live)**: 60 minutes
- **Algorithme**: HS256
- **Secret**: Généré automatiquement dans `.env`

Pour modifier le TTL :
```php
// config/jwt.php
'ttl' => 60, // en minutes
```

### CORS (si nécessaire pour frontend)
Installer le package CORS si vous avez un frontend :
```bash
composer require fruitcake/laravel-cors
```

---

## Structure de la Base de Données

### Table `users`
| Colonne | Type | Description |
|---------|------|-------------|
| id | BIGINT | Clé primaire |
| name | VARCHAR(255) | Nom de l'utilisateur |
| email | VARCHAR(255) | Email unique |
| password | VARCHAR(255) | Mot de passe hashé |
| email_verified_at | TIMESTAMP | Date de vérification email |
| remember_token | VARCHAR(100) | Token de session |
| created_at | TIMESTAMP | Date de création |
| updated_at | TIMESTAMP | Date de modification |

### Table `posts`
| Colonne | Type | Description |
|---------|------|-------------|
| id | BIGINT | Clé primaire |
| user_id | BIGINT | Clé étrangère → users.id |
| title | VARCHAR(255) | Titre de l'article |
| content | TEXT | Contenu de l'article |
| status | ENUM | 'draft' ou 'published' |
| created_at | TIMESTAMP | Date de création |
| updated_at | TIMESTAMP | Date de modification |

### Relations
- **User** `hasMany` **Posts**
- **Post** `belongsTo` **User**
- Suppression en cascade : si un utilisateur est supprimé, ses articles le sont aussi

---

## Endpoints API

### Base URL
```
http://localhost:8000/api
```

### Endpoints Publics (Sans Authentification)

#### 1. Inscription
```http
POST /api/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Réponse (201):**
```json
{
    "message": "User registered successfully",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com"
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

#### 2. Connexion
```http
POST /api/login
Content-Type: application/json

{
    "email": "test@example.com",
    "password": "password123"
}
```

**Réponse (200):**
```json
{
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {
        "id": 6,
        "name": "Test User",
        "email": "test@example.com"
    }
}
```

#### 3. Liste des Articles Publiés
```http
GET /api/posts
```

**Réponse (200):**
```json
{
    "current_page": 1,
    "data": [
        {
            "id": 1,
            "title": "Mon Premier Article",
            "content": "Contenu de l'article...",
            "status": "published",
            "created_at": "2025-12-22T11:11:50.000000Z",
            "user": {
                "id": 6,
                "name": "Test User",
                "email": "test@example.com"
            }
        }
    ],
    "per_page": 15,
    "total": 12
}
```

#### 4. Voir un Article
```http
GET /api/posts/{id}
```

**Réponse (200):**
```json
{
    "id": 1,
    "title": "Mon Premier Article",
    "content": "Contenu complet...",
    "status": "published",
    "user": {
        "id": 6,
        "name": "Test User"
    }
}
```

### Endpoints Protégés (Authentification Requise)

**Header requis pour tous les endpoints protégés:**
```http
Authorization: Bearer {votre_token_jwt}
```

#### 5. Utilisateur Connecté
```http
GET /api/me
Authorization: Bearer {token}
```

**Réponse (200):**
```json
{
    "id": 6,
    "name": "Test User",
    "email": "test@example.com",
    "created_at": "2025-12-22T11:11:50.000000Z"
}
```

#### 6. Rafraîchir le Token
```http
POST /api/refresh
Authorization: Bearer {token}
```

**Réponse (200):**
```json
{
    "access_token": "nouveau_token...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {...}
}
```

#### 7. Déconnexion
```http
POST /api/logout
Authorization: Bearer {token}
```

**Réponse (200):**
```json
{
    "message": "Successfully logged out"
}
```

#### 8. Mes Articles
```http
GET /api/my-posts
Authorization: Bearer {token}
```

**Réponse (200):** Liste paginée de tous vos articles (brouillons + publiés)

#### 9. Créer un Article
```http
POST /api/posts
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Nouveau Article",
    "content": "Contenu de mon article...",
    "status": "published"  // ou "draft"
}
```

**Réponse (201):**
```json
{
    "message": "Post created successfully",
    "post": {
        "id": 15,
        "title": "Nouveau Article",
        "content": "Contenu...",
        "status": "published",
        "user_id": 6,
        "user": {...}
    }
}
```

#### 10. Modifier un Article
```http
PUT /api/posts/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Titre Modifié",
    "status": "published"
}
```

**Réponse (200):**
```json
{
    "message": "Post updated successfully",
    "post": {...}
}
```

**Note:** Seul l'auteur peut modifier son article (403 sinon)

#### 11. Supprimer un Article
```http
DELETE /api/posts/{id}
Authorization: Bearer {token}
```

**Réponse (200):**
```json
{
    "message": "Post deleted successfully"
}
```

**Note:** Seul l'auteur peut supprimer son article (403 sinon)

---

## Authentification JWT

### Fonctionnement
1. L'utilisateur se connecte via `/api/login`
2. Le serveur génère un token JWT
3. Le client stocke le token
4. Le client envoie le token dans le header `Authorization` pour chaque requête protégée
5. Le serveur vérifie et décode le token

### Format du Header
```http
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```

### Durée de Vie
- Token valide pendant **60 minutes**
- Utiliser `/api/refresh` pour obtenir un nouveau token avant expiration

### Gestion des Erreurs
| Code | Message | Solution |
|------|---------|----------|
| 401 | Unauthenticated | Token manquant ou invalide |
| 401 | Token has expired | Utiliser `/api/refresh` |
| 403 | Unauthorized | Pas le propriétaire de la ressource |

---

## Tests

### Données de Test
**Utilisateur de test:**
```
Email: test@example.com
Mot de passe: password123
```

**Autres utilisateurs:** 5 utilisateurs générés aléatoirement  
**Articles:** 20+ articles (mix brouillons/publiés)

### Avec Postman

#### 1. Importer la Collection
- Fichier: `Blog_API_Postman_Collection.json`
- Ouvrir Postman → Import → Sélectionner le fichier

#### 2. Tester l'Authentification
1. Ouvrir **Authentication** → **Login**
2. Cliquer **Send**
3. Le token est automatiquement sauvegardé

#### 3. Tester les Endpoints Protégés
- Le token est automatiquement ajouté aux requêtes
- Tester **Posts - Protected** → **Create Post**

### Avec le Script de Test
```bash
php test_api.php
```

Ce script teste automatiquement :
- Liste des articles publics
- Connexion
- Récupération utilisateur connecté
- Création d'article

### Réinitialiser les Données
```bash
php artisan migrate:fresh --seed
```

---

## Exemples d'Utilisation

### Scénario Complet : Créer et Publier un Article

#### Étape 1 : Inscription
```bash
POST /api/register
{
    "name": "Alice",
    "email": "alice@example.com",
    "password": "securepass123",
    "password_confirmation": "securepass123"
}
```

#### Étape 2 : Connexion (ou utiliser le token de l'inscription)
```bash
POST /api/login
{
    "email": "alice@example.com",
    "password": "securepass123"
}
# Récupérer le token de la réponse
```

#### Étape 3 : Créer un Brouillon
```bash
POST /api/posts
Authorization: Bearer {token}
{
    "title": "Mon Article en Cours",
    "content": "Contenu à compléter...",
    "status": "draft"
}
# Récupérer l'ID de l'article créé
```

#### Étape 4 : Modifier et Publier
```bash
PUT /api/posts/15
Authorization: Bearer {token}
{
    "content": "Contenu finalisé et complet",
    "status": "published"
}
```

#### Étape 5 : Vérifier la Publication
```bash
GET /api/posts
# L'article apparaît maintenant dans la liste publique
```

### Règles de Visibilité
- **Articles publiés** : Visibles par tous (même sans connexion)
- **Brouillons** : Visibles uniquement par l'auteur
- **Modification/Suppression** : Uniquement par l'auteur

---

## Codes de Statut HTTP

| Code | Signification | Utilisation |
|------|---------------|-------------|
| 200 | OK | Requête réussie |
| 201 | Created | Ressource créée avec succès |
| 401 | Unauthorized | Non authentifié ou token invalide |
| 403 | Forbidden | Pas les droits (pas le propriétaire) |
| 404 | Not Found | Ressource introuvable |
| 422 | Unprocessable Entity | Erreur de validation |
| 429 | Too Many Requests | Rate limit dépassé |

---

## Validation des Données

### Règles de Validation

**Inscription:**
- `name`: requis, string, max 255 caractères
- `email`: requis, email valide, unique
- `password`: requis, min 8 caractères, confirmation requise

**Connexion:**
- `email`: requis, email valide
- `password`: requis

**Création d'Article:**
- `title`: requis, string, max 255 caractères
- `content`: requis, string
- `status`: optionnel, 'draft' ou 'published' (défaut: 'draft')

**Modification d'Article:**
- Tous les champs sont optionnels
- `status`: si fourni, doit être 'draft' ou 'published'

### Exemple d'Erreur de Validation
```json
{
    "message": "The email has already been taken.",
    "errors": {
        "email": ["The email has already been taken."],
        "password": ["The password must be at least 8 characters."]
    }
}
```

---

## Commandes Utiles

```bash
# Voir toutes les routes
php artisan route:list

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Recréer la base de données
php artisan migrate:fresh --seed

# Générer un nouveau JWT secret
php artisan jwt:secret

# Démarrer le serveur
php artisan serve

# Voir les informations du projet
php artisan about
```

---

## Dépannage

### Problème : Routes API non trouvées (404)
**Solution:**
```bash
php artisan config:clear
php artisan route:clear
```

### Problème : Token invalide
**Solution:**
- Vérifier que le header `Authorization: Bearer {token}` est correct
- Vérifier que le token n'a pas expiré (60 min)
- Utiliser `/api/refresh` pour un nouveau token

### Problème : Base de données vide
**Solution:**
```bash
php artisan migrate:fresh --seed
```

### Problème : JWT secret manquant
**Solution:**
```bash
php artisan jwt:secret
```

---

## Sécurité

### Bonnes Pratiques Implémentées
✅ Hashage des mots de passe (bcrypt)  
✅ Validation stricte des entrées  
✅ Protection CSRF désactivée pour API  
✅ Tokens JWT avec expiration  
✅ Autorisation basée sur la propriété  
✅ Rate limiting configuré  

### Recommandations Production
- Utiliser HTTPS
- Configurer CORS correctement
- Utiliser des variables d'environnement sécurisées
- Activer le cache de configuration
- Mettre en place un monitoring
- Sauvegardes régulières de la base de données

---

## Licence

MIT License

---

## Support

Pour toute question ou problème :
1. Vérifier cette documentation
2. Consulter les logs : `storage/logs/laravel.log`
3. Tester avec Postman
4. Vérifier la configuration `.env`

---

**Développé avec Laravel 12 & JWT Authentication**  
**Version:** 1.0.0  
**Date:** Décembre 2025
