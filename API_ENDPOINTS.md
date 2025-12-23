# API Endpoints Reference

## Quick Reference

### Base URL
```
http://localhost:8000/api
```

### Authentication
All protected endpoints require:
```http
Authorization: Bearer {your_jwt_token}
```

---

## Public Endpoints

### 1. Register User
```http
POST /api/register
```

**Request Body:**
```json
{
    "name": "string (required, max:255)",
    "email": "string (required, email, unique)",
    "password": "string (required, min:8)",
    "password_confirmation": "string (required, must match password)"
}
```

**Response (201):**
```json
{
    "message": "User registered successfully",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "created_at": "2025-12-22T11:11:50.000000Z",
        "updated_at": "2025-12-22T11:11:50.000000Z"
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

---

### 2. Login
```http
POST /api/login
```

**Request Body:**
```json
{
    "email": "string (required, email)",
    "password": "string (required)"
}
```

**Response (200):**
```json
{
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {
        "id": 6,
        "name": "Test User",
        "email": "test@example.com",
        "email_verified_at": null,
        "created_at": "2025-12-22T11:11:50.000000Z",
        "updated_at": "2025-12-22T11:11:50.000000Z"
    }
}
```

**Error Response (401):**
```json
{
    "message": "Invalid credentials"
}
```

---

### 3. List Published Posts
```http
GET /api/posts
```

**Query Parameters:**
- `page` (optional): Page number for pagination

**Response (200):**
```json
{
    "current_page": 1,
    "data": [
        {
            "id": 1,
            "user_id": 6,
            "title": "My First Blog Post",
            "content": "This is a test blog post...",
            "status": "published",
            "created_at": "2025-12-22T11:11:50.000000Z",
            "updated_at": "2025-12-22T11:11:50.000000Z",
            "user": {
                "id": 6,
                "name": "Test User",
                "email": "test@example.com"
            }
        }
    ],
    "first_page_url": "http://localhost:8000/api/posts?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://localhost:8000/api/posts?page=1",
    "links": [...],
    "next_page_url": null,
    "path": "http://localhost:8000/api/posts",
    "per_page": 15,
    "prev_page_url": null,
    "to": 12,
    "total": 12
}
```

---

### 4. View Single Post
```http
GET /api/posts/{id}
```

**Response (200) - Published Post:**
```json
{
    "id": 1,
    "user_id": 6,
    "title": "My First Blog Post",
    "content": "This is a test blog post created by the test user...",
    "status": "published",
    "created_at": "2025-12-22T11:11:50.000000Z",
    "updated_at": "2025-12-22T11:11:50.000000Z",
    "user": {
        "id": 6,
        "name": "Test User",
        "email": "test@example.com"
    }
}
```

**Error Response (403) - Draft Post (not author):**
```json
{
    "message": "Unauthorized to view this post"
}
```

**Error Response (404):**
```json
{
    "message": "No query results for model [App\\Models\\Post] {id}"
}
```

---

## Protected Endpoints

### 5. Get Current User
```http
GET /api/me
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "id": 6,
    "name": "Test User",
    "email": "test@example.com",
    "email_verified_at": null,
    "created_at": "2025-12-22T11:11:50.000000Z",
    "updated_at": "2025-12-22T11:11:50.000000Z"
}
```

**Error Response (401):**
```json
{
    "message": "Unauthenticated."
}
```

---

### 6. Logout
```http
POST /api/logout
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "message": "Successfully logged out"
}
```

---

### 7. Refresh Token
```http
POST /api/refresh
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "access_token": "new_token_here...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {
        "id": 6,
        "name": "Test User",
        "email": "test@example.com"
    }
}
```

---

### 8. Get My Posts
```http
GET /api/my-posts
Authorization: Bearer {token}
```

**Query Parameters:**
- `page` (optional): Page number for pagination

**Response (200):**
```json
{
    "current_page": 1,
    "data": [
        {
            "id": 1,
            "user_id": 6,
            "title": "My First Blog Post",
            "content": "...",
            "status": "published",
            "created_at": "2025-12-22T11:11:50.000000Z",
            "updated_at": "2025-12-22T11:11:50.000000Z"
        },
        {
            "id": 2,
            "user_id": 6,
            "title": "Draft Post - Work in Progress",
            "content": "...",
            "status": "draft",
            "created_at": "2025-12-22T11:11:50.000000Z",
            "updated_at": "2025-12-22T11:11:50.000000Z"
        }
    ],
    "per_page": 15,
    "total": 2
}
```

---

### 9. Create Post
```http
POST /api/posts
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "title": "string (required, max:255)",
    "content": "string (required)",
    "status": "string (optional, 'draft' or 'published', default: 'draft')"
}
```

**Example:**
```json
{
    "title": "My New Blog Post",
    "content": "This is the content of my new blog post. It can be as long as needed.",
    "status": "published"
}
```

**Response (201):**
```json
{
    "message": "Post created successfully",
    "post": {
        "id": 15,
        "user_id": 6,
        "title": "My New Blog Post",
        "content": "This is the content...",
        "status": "published",
        "created_at": "2025-12-22T12:30:00.000000Z",
        "updated_at": "2025-12-22T12:30:00.000000Z",
        "user": {
            "id": 6,
            "name": "Test User",
            "email": "test@example.com"
        }
    }
}
```

**Error Response (422) - Validation:**
```json
{
    "message": "The title field is required.",
    "errors": {
        "title": ["The title field is required."],
        "content": ["The content field is required."]
    }
}
```

---

### 10. Update Post
```http
PUT /api/posts/{id}
Authorization: Bearer {token}
```

**Request Body (all fields optional):**
```json
{
    "title": "string (optional, max:255)",
    "content": "string (optional)",
    "status": "string (optional, 'draft' or 'published')"
}
```

**Example:**
```json
{
    "title": "Updated Title",
    "status": "published"
}
```

**Response (200):**
```json
{
    "message": "Post updated successfully",
    "post": {
        "id": 15,
        "user_id": 6,
        "title": "Updated Title",
        "content": "Original content...",
        "status": "published",
        "created_at": "2025-12-22T12:30:00.000000Z",
        "updated_at": "2025-12-22T12:35:00.000000Z",
        "user": {
            "id": 6,
            "name": "Test User",
            "email": "test@example.com"
        }
    }
}
```

**Error Response (403) - Not Author:**
```json
{
    "message": "Unauthorized to update this post"
}
```

**Error Response (404):**
```json
{
    "message": "No query results for model [App\\Models\\Post] {id}"
}
```

---

### 11. Delete Post
```http
DELETE /api/posts/{id}
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "message": "Post deleted successfully"
}
```

**Error Response (403) - Not Author:**
```json
{
    "message": "Unauthorized to delete this post"
}
```

**Error Response (404):**
```json
{
    "message": "No query results for model [App\\Models\\Post] {id}"
}
```

---

## HTTP Status Codes

| Code | Meaning | When Used |
|------|---------|-----------|
| 200 | OK | Successful GET, PUT, DELETE |
| 201 | Created | Successful POST (resource created) |
| 401 | Unauthorized | Missing or invalid token |
| 403 | Forbidden | Not authorized (not the owner) |
| 404 | Not Found | Resource doesn't exist |
| 422 | Unprocessable Entity | Validation failed |
| 429 | Too Many Requests | Rate limit exceeded |

---

## Rate Limiting

- **Limit**: 60 requests per minute per IP
- **Header**: `X-RateLimit-Limit`, `X-RateLimit-Remaining`
- **Response (429)**:
```json
{
    "message": "Too Many Attempts."
}
```

---

## Test Credentials

```
Email: test@example.com
Password: password123
```

---

## Postman Collection

Import `Blog_API_Postman_Collection.json` for pre-configured requests with:
- All endpoints
- Auto-token management
- Example requests
- Error cases
