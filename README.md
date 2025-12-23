# Blog API REST - Laravel 12

API RESTful complète pour la gestion d'un blog avec authentification JWT, développée avec Laravel 12.

## 🚀 Fonctionnalités

### Authentification
- ✅ Inscription utilisateur avec validation
- ✅ Connexion avec génération de token JWT
- ✅ Rafraîchissement du token
- ✅ Déconnexion
- ✅ Récupération des informations de l'utilisateur connecté

### Gestion des Articles
- ✅ Créer un article (brouillon ou publié)
- ✅ Modifier ses propres articles
- ✅ Supprimer ses propres articles
- ✅ Lister tous les articles publiés (public)
- ✅ Voir un article spécifique
- ✅ Lister ses propres articles

### Sécurité
- ✅ Authentification par token JWT
- ✅ Validation des autorisations (propriété des articles)
- ✅ Validation des requêtes
- ✅ Limitation du taux de requêtes (Rate Limiting)
- ✅ Hashage des mots de passe

## 📋 Prérequis

- PHP 8.2 ou supérieur
- Composer
- MySQL
- Postman (pour tester l'API)

## 🔧 Installation

### 1. Cloner le projet
```bash
cd c:\Users\MSI\OneDrive\Desktop\chayma\blog-api
```

### 2. Installer les dépendances
```bash
composer install
```

### 3. Configuration de l'environnement
```bash
# Copier le fichier .env.example
copy .env.example .env

# Générer la clé d'application
php artisan key:generate

# Le JWT secret est déjà généré
```

### 4. Configurer la base de données
Modifier le fichier `.env` avec vos paramètres MySQL :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_api
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

### 5. Créer la base de données
```sql
CREATE DATABASE blog_api;
```

### 6. Exécuter les migrations et seeders
```bash
php artisan migrate:fresh --seed
```

### 7. Démarrer le serveur
```bash
php artisan serve
```

L'API sera accessible sur : `http://localhost:8000`

## 📚 Documentation API

### Endpoints Publics

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/posts` | Liste des articles publiés |
| GET | `/api/posts/{id}` | Voir un article |
| POST | `/api/register` | Inscription |
| POST | `/api/login` | Connexion |

### Endpoints Protégés (Token requis)

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/me` | Utilisateur connecté |
| POST | `/api/logout` | Déconnexion |
| POST | `/api/refresh` | Rafraîchir le token |
| GET | `/api/my-posts` | Mes articles |
| POST | `/api/posts` | Créer un article |
| PUT | `/api/posts/{id}` | Modifier un article |
| DELETE | `/api/posts/{id}` | Supprimer un article |

## 🧪 Tests avec Postman

### Importer la collection
1. Ouvrir Postman
2. Importer le fichier `Blog_API_Postman_Collection.json`
3. La collection contient tous les endpoints organisés par catégorie

### Identifiants de test
```
Email: test@example.com
Mot de passe: password123
```

### Exemple de test

**1. Connexion**
```http
POST http://localhost:8000/api/login
Content-Type: application/json

{
  "email": "test@example.com",
  "password": "password123"
}
```

**Réponse :**
```json
{
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "token_type": "bearer",
  "expires_in": 3600,
  "user": {
    "id": 1,
    "name": "Test User",
    "email": "test@example.com"
  }
}
```

**2. Créer un article**
```http
POST http://localhost:8000/api/posts
Authorization: Bearer {votre_token}
Content-Type: application/json

{
  "title": "Mon premier article",
  "content": "Contenu de l'article",
  "status": "published"
}
```

## 🗄️ Structure de la Base de Données

### Table `users`
- id
- name
- email (unique)
- password (hashé)
- timestamps

### Table `posts`
- id
- user_id (foreign key)
- title
- content
- status (draft/published)
- timestamps

## 🔐 Sécurité

- **JWT Token** : Durée de vie de 60 minutes
- **Validation** : Toutes les entrées sont validées
- **Autorisation** : Seul l'auteur peut modifier/supprimer ses articles
- **Brouillons** : Visibles uniquement par l'auteur
- **Rate Limiting** : 60 requêtes par minute

## 📁 Structure du Projet

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   └── PostController.php
│   └── Requests/
│       ├── RegisterRequest.php
│       ├── LoginRequest.php
│       ├── StorePostRequest.php
│       └── UpdatePostRequest.php
├── Models/
│   ├── User.php
│   └── Post.php
database/
├── migrations/
│   └── 2025_12_22_111150_create_posts_table.php
└── seeders/
    └── DatabaseSeeder.php
routes/
└── api.php
```

## 🛠️ Technologies Utilisées

- **Framework** : Laravel 12
- **Authentification** : tymon/jwt-auth
- **Base de données** : MySQL
- **Validation** : Form Requests Laravel
- **Tests** : Postman

## 📝 Données de Test

Le seeder crée automatiquement :
- 5 utilisateurs aléatoires
- 20+ articles (mélange de brouillons et publiés)
- 1 utilisateur de test avec 2 articles

## 🚦 Codes de Statut HTTP

- `200` : Succès
- `201` : Créé avec succès
- `401` : Non authentifié
- `403` : Non autorisé (pas le propriétaire)
- `404` : Ressource non trouvée
- `422` : Erreur de validation
- `429` : Trop de requêtes

## 📖 Exemples de Réponses

### Succès
```json
{
  "message": "Post created successfully",
  "post": {
    "id": 1,
    "title": "Mon article",
    "content": "Contenu...",
    "status": "published",
    "user": {
      "id": 1,
      "name": "Test User"
    }
  }
}
```

### Erreur de Validation
```json
{
  "message": "The email has already been taken.",
  "errors": {
    "email": ["The email has already been taken."]
  }
}
```

### Erreur d'Autorisation
```json
{
  "message": "Unauthorized to update this post"
}
```

## 🎯 Améliorations Possibles

- [ ] Rôle administrateur
- [ ] Catégories et tags
- [ ] Système de commentaires
- [ ] Upload d'images
- [ ] Recherche avancée
- [ ] Compteur de vues
- [ ] Vérification email

## 📄 Licence

MIT

## 👨‍💻 Auteur

Développé dans le cadre de la formation Framework côté serveur.

---

**Note** : Pour plus de détails, consultez la documentation complète dans le fichier Postman ou la collection d'endpoints.
