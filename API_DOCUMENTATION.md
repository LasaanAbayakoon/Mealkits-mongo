# MealKits API Documentation

## Overview
This API provides endpoints for managing meals and user authentication using Laravel Sanctum token-based authentication with MongoDB as the database.

## Base URL
```
http://your-domain.com/api/v1
```

## Authentication
This API uses Bearer token authentication via Laravel Sanctum. Include the token in the Authorization header:
```
Authorization: Bearer {your-access-token}
```

## Endpoints

### Authentication Endpoints

#### POST /register
Register a new user account.

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response (201):**
```json
{
    "success": true,
    "data": {
        "user": {
            "_id": "user_id",
            "name": "John Doe",
            "email": "john@example.com"
        },
        "access_token": "your_access_token",
        "token_type": "Bearer"
    },
    "message": "User registered successfully"
}
```

#### POST /login
Login with existing credentials.

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "user": {
            "_id": "user_id",
            "name": "John Doe",
            "email": "john@example.com"
        },
        "access_token": "your_access_token",
        "token_type": "Bearer"
    },
    "message": "Login successful"
}
```

#### GET /profile
Get authenticated user's profile. **Requires authentication.**

**Response (200):**
```json
{
    "success": true,
    "data": {
        "_id": "user_id",
        "name": "John Doe",
        "email": "john@example.com"
    },
    "message": "Profile retrieved successfully"
}
```

#### POST /logout
Logout and revoke current token. **Requires authentication.**

**Response (200):**
```json
{
    "success": true,
    "message": "Logged out successfully"
}
```

### Meal Endpoints

#### GET /meals
Get all meals (public endpoint).

**Response (200):**
```json
{
    "success": true,
    "data": [
        {
            "_id": "meal_id",
            "name": "Grilled Chicken Meal",
            "description": "Delicious grilled chicken with vegetables",
            "price": 15.99,
            "quantity": 10,
            "image": "path/to/image.jpg"
        }
    ],
    "message": "Meals retrieved successfully from MongoDB"
}
```

#### GET /meals/{id}
Get a specific meal by ID (public endpoint).

**Response (200):**
```json
{
    "success": true,
    "data": {
        "_id": "meal_id",
        "name": "Grilled Chicken Meal",
        "description": "Delicious grilled chicken with vegetables",
        "price": 15.99,
        "quantity": 10,
        "image": "path/to/image.jpg"
    },
    "message": "Meal retrieved successfully"
}
```

#### GET /meals/search?q=chicken
Search meals by name or description (public endpoint).

**Query Parameters:**
- `q`: Search query string

**Response (200):**
```json
{
    "success": true,
    "data": [
        {
            "_id": "meal_id",
            "name": "Grilled Chicken Meal",
            "description": "Delicious grilled chicken with vegetables",
            "price": 15.99,
            "quantity": 10
        }
    ],
    "message": "Search results for: chicken",
    "total": 1
}
```

#### POST /meals
Create a new meal. **Requires authentication and admin privileges.**

**Request Body:**
```json
{
    "name": "New Meal",
    "description": "Description of the new meal",
    "price": 12.99,
    "quantity": 5,
    "image": "path/to/image.jpg"
}
```

**Response (201):**
```json
{
    "success": true,
    "data": {
        "_id": "new_meal_id",
        "name": "New Meal",
        "description": "Description of the new meal",
        "price": 12.99,
        "quantity": 5,
        "image": "path/to/image.jpg"
    },
    "message": "Meal created successfully in MongoDB"
}
```

#### PUT /meals/{id}
Update an existing meal. **Requires authentication and admin privileges.**

**Request Body (partial update allowed):**
```json
{
    "price": 14.99,
    "quantity": 8
}
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "_id": "meal_id",
        "name": "Updated Meal",
        "description": "Updated description",
        "price": 14.99,
        "quantity": 8
    },
    "message": "Meal updated successfully"
}
```

#### DELETE /meals/{id}
Delete a meal. **Requires authentication and admin privileges.**

**Response (200):**
```json
{
    "success": true,
    "message": "Meal deleted successfully"
}
```

## Error Responses

### 400 Bad Request
```json
{
    "success": false,
    "message": "Search query is required"
}
```

### 401 Unauthorized
```json
{
    "success": false,
    "message": "Invalid credentials"
}
```

### 403 Forbidden
```json
{
    "success": false,
    "message": "Unauthorized. Admin access required."
}
```

### 404 Not Found
```json
{
    "success": false,
    "message": "Meal not found"
}
```

### 422 Validation Error
```json
{
    "success": false,
    "message": "Validation failed",
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password field is required."]
    }
}
```

### 500 Internal Server Error
```json
{
    "success": false,
    "message": "Internal server error",
    "error": "Error details"
}
```

## Features

### MongoDB Integration
- All data is stored in MongoDB Atlas
- Uses MongoDB's flexible document structure
- Optimized for NoSQL operations

### Security Features
- Laravel Sanctum token-based authentication
- Password hashing using Laravel's Hash facade
- CSRF protection for web routes
- Input validation on all endpoints
- Admin-only routes for data modification

### API Features
- RESTful API design
- JSON responses with consistent format
- Comprehensive error handling
- Search functionality for meals
- Token management (logout, revoke all tokens)

## Usage Examples

### Register and Login Flow
1. Register: `POST /api/v1/register`
2. Login: `POST /api/v1/login` (receive token)
3. Use token for protected routes: `Authorization: Bearer {token}`
4. Access profile: `GET /api/v1/profile`
5. Logout: `POST /api/v1/logout`

### Meal Management Flow (Admin)
1. Login as admin user
2. Create meal: `POST /api/v1/meals`
3. Update meal: `PUT /api/v1/meals/{id}`
4. Delete meal: `DELETE /api/v1/meals/{id}`

### Public Access
- View all meals: `GET /api/v1/meals`
- View specific meal: `GET /api/v1/meals/{id}`
- Search meals: `GET /api/v1/meals/search?q=chicken`