# 📋 Blog API - Project Summary

## Project Information

**Project Name:** Blog REST API  
**Framework:** Laravel 12  
**Language:** PHP 8.2+  
**Database:** MySQL / SQLite  
**Authentication:** JWT (JSON Web Tokens)  
**Status:** ✅ Fully Functional  

---

## What This Project Does

This is a **complete REST API** for managing a blog system. It provides:

1. **User Management**
   - User registration with validation
   - Secure login with JWT tokens
   - Token refresh mechanism
   - User profile access

2. **Blog Post Management**
   - Create, read, update, and delete articles
   - Draft and published status
   - Only authors can edit/delete their own posts
   - Public access to published articles
   - Private access to draft articles

3. **Security Features**
   - JWT token-based authentication
   - Password hashing (bcrypt)
   - Input validation on all endpoints
   - Ownership-based authorization
   - Rate limiting (60 requests/minute)

---

## Project Structure

```
blog-api/
│
├── 📁 app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php      ← Handles login, register, logout
│   │   │   └── PostController.php      ← Handles CRUD for posts
│   │   └── Requests/
│   │       ├── RegisterRequest.php     ← Validates registration
│   │       ├── LoginRequest.php        ← Validates login
│   │       ├── StorePostRequest.php    ← Validates post creation
│   │       └── UpdatePostRequest.php   ← Validates post updates
│   └── Models/
│       ├── User.php                    ← User model with JWT
│       └── Post.php                    ← Post model with relationships
│
├── 📁 database/
│   ├── migrations/
│   │   └── create_posts_table.php      ← Posts table structure
│   └── seeders/
│       └── DatabaseSeeder.php          ← Test data (5 users, 20+ posts)
│
├── 📁 routes/
│   └── api.php                         ← All API endpoints defined here
│
├── 📁 config/
│   ├── auth.php                        ← JWT guard configuration
│   └── jwt.php                         ← JWT settings
│
├── 📄 DOCUMENTATION.md                 ← Complete documentation (French)
├── 📄 API_ENDPOINTS.md                 ← API reference with examples
├── 📄 README.md                        ← Quick start guide
└── 📄 Blog_API_Postman_Collection.json ← Postman test collection
```

---

## Key Features Implemented

### ✅ Authentication System
- [x] User registration with email uniqueness
- [x] Login with JWT token generation
- [x] Token expiration (60 minutes)
- [x] Token refresh endpoint
- [x] Logout functionality
- [x] Get current user endpoint

### ✅ Post Management
- [x] List all published posts (public)
- [x] View single post (public for published, author-only for drafts)
- [x] Create new post (authenticated users)
- [x] Update own post (author only)
- [x] Delete own post (author only)
- [x] Get user's own posts (all statuses)
- [x] Draft/Published status system
- [x] Pagination (15 posts per page)

### ✅ Security & Validation
- [x] JWT token authentication
- [x] Password hashing with bcrypt
- [x] Request validation (Form Requests)
- [x] Authorization checks (ownership)
- [x] Rate limiting configured
- [x] Proper HTTP status codes

### ✅ Database
- [x] Users table with authentication fields
- [x] Posts table with foreign key to users
- [x] Cascade delete (delete user → delete posts)
- [x] Eloquent relationships (User hasMany Posts, Post belongsTo User)
- [x] Database seeder with test data

---

## API Endpoints Summary

### Public Endpoints (No Authentication)
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/register` | Register new user |
| POST | `/api/login` | Login and get token |
| GET | `/api/posts` | List published posts |
| GET | `/api/posts/{id}` | View single post |

### Protected Endpoints (Require JWT Token)
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/me` | Get current user |
| POST | `/api/logout` | Logout |
| POST | `/api/refresh` | Refresh token |
| GET | `/api/my-posts` | Get user's posts |
| POST | `/api/posts` | Create post |
| PUT | `/api/posts/{id}` | Update post |
| DELETE | `/api/posts/{id}` | Delete post |

**Total:** 11 API endpoints

---

## Database Schema

### Users Table
```sql
- id (primary key)
- name (varchar 255)
- email (varchar 255, unique)
- password (varchar 255, hashed)
- email_verified_at (timestamp, nullable)
- remember_token (varchar 100, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

### Posts Table
```sql
- id (primary key)
- user_id (foreign key → users.id, cascade on delete)
- title (varchar 255)
- content (text)
- status (enum: 'draft', 'published', default 'draft')
- created_at (timestamp)
- updated_at (timestamp)
```

---

## Technologies & Packages

### Core
- **Laravel 12** - PHP framework
- **PHP 8.2.12** - Programming language
- **MySQL/SQLite** - Database

### Packages
- **tymon/jwt-auth (2.2.1)** - JWT authentication
- **Laravel Eloquent** - ORM for database
- **Laravel Validation** - Input validation
- **Laravel Pagination** - Results pagination

---

## How to Run

### Quick Start
```bash
# 1. Navigate to project
cd c:\Users\MSI\OneDrive\Desktop\chayma\blog-api

# 2. Install dependencies (if not done)
composer install

# 3. Setup database
php artisan migrate:fresh --seed

# 4. Start server
php artisan serve
```

Server runs on: **http://localhost:8000**

### Test Credentials
```
Email: test@example.com
Password: password123
```

---

## Testing the API

### Option 1: Postman (Recommended)
1. Import `Blog_API_Postman_Collection.json`
2. Test **Authentication → Login**
3. Token auto-saves for protected endpoints

### Option 2: Test Script
```bash
php test_api.php
```

### Option 3: Manual (Browser/Tools)
- Public endpoint: `http://localhost:8000/api/posts`
- Login endpoint: `POST http://localhost:8000/api/login`

---

## Documentation Files

| File | Description |
|------|-------------|
| `DOCUMENTATION.md` | Complete documentation in French |
| `API_ENDPOINTS.md` | Detailed API reference with examples |
| `README.md` | Quick start guide |
| `Blog_API_Postman_Collection.json` | Postman test collection |
| `test_api.php` | PHP test script |

---

## What Makes This Project Complete

### ✅ Backend Functionality
- Full CRUD operations
- Secure authentication
- Data validation
- Error handling
- Proper HTTP responses

### ✅ Security
- JWT tokens
- Password hashing
- Authorization checks
- Input validation
- Rate limiting

### ✅ Code Quality
- MVC architecture
- Eloquent relationships
- Form Request validation
- RESTful design
- Clean code structure

### ✅ Documentation
- Installation guide
- API reference
- Code examples
- Troubleshooting
- Postman collection

### ✅ Testing
- Seeded test data
- Postman collection
- Test script
- Multiple test users

---

## Use Cases

This API can be used for:

1. **Blog Website Backend**
   - Connect with React, Vue, or Angular frontend
   - Mobile app backend (iOS/Android)

2. **Learning Project**
   - Study Laravel 12 features
   - Learn JWT authentication
   - Practice REST API design

3. **Portfolio Project**
   - Demonstrate backend skills
   - Show API development knowledge
   - Prove security understanding

4. **Starting Point**
   - Extend with comments system
   - Add categories/tags
   - Implement image uploads
   - Add admin panel

---

## Future Enhancements (Optional)

- [ ] Admin role for managing all posts
- [ ] Categories and tags system
- [ ] Comments on posts
- [ ] Image upload for posts
- [ ] Search functionality
- [ ] Post likes/views counter
- [ ] Email verification
- [ ] Password reset
- [ ] Social media sharing
- [ ] API versioning

---

## Performance

- **Pagination**: 15 posts per page
- **Token TTL**: 60 minutes
- **Rate Limit**: 60 requests/minute
- **Database**: Optimized with indexes and relationships
- **Queries**: Eager loading to prevent N+1 problems

---

## Compliance

✅ **RESTful Standards** - Proper HTTP methods and status codes  
✅ **JSON Responses** - All responses in JSON format  
✅ **CORS Ready** - Can be configured for frontend  
✅ **Scalable** - Can handle multiple users  
✅ **Maintainable** - Clean, documented code  

---

## Project Metrics

- **Total Files Created**: 15+
- **Lines of Code**: ~1,500+
- **API Endpoints**: 11
- **Database Tables**: 2 (users, posts)
- **Test Users**: 5 + 1 specific
- **Test Posts**: 20+
- **Documentation Pages**: 4

---

## Success Criteria Met

✅ User registration and login  
✅ JWT authentication working  
✅ CRUD operations for posts  
✅ Authorization (ownership checks)  
✅ Validation on all inputs  
✅ Public and protected routes  
✅ Database properly structured  
✅ Test data seeded  
✅ Postman collection created  
✅ Complete documentation  

---

## Conclusion

This is a **production-ready REST API** for blog management. It demonstrates:
- Modern Laravel development
- Secure authentication practices
- RESTful API design
- Clean code architecture
- Comprehensive documentation

**Status: ✅ Complete and Functional**

---

**Developed:** December 2025  
**Framework:** Laravel 12  
**Authentication:** JWT  
**Version:** 1.0.0
