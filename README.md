# Library Management API

A RESTful API built using Laravel for managing books, categories, users, and book borrowing operations.

## Features

- User Registration
- User Login (Laravel Sanctum)
- Category Management
- Book Management
- User Management
- Borrow Books
- Dashboard Statistics
- Service Repository Pattern

## Tech Stack

- PHP
- Laravel
- MySQL
- Sanctum Authentication
- Postman

## Installation

```bash
git clone https://github.com/Manisha296/library-management-api.git
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## API Endpoints

### Authentication

- POST /api/register
- POST /api/login

### Books

- GET /api/booksget
- GET /api/bookswithcategory
- POST /api/books

### Users

- POST /api/newuser
- GET /api/showalluser
- GET /api/showbyuserid/{id}
- PUT /api/updateuser/{id}
- DELETE /api/destroyuser/{id}

### Borrow

- POST /api/borrow
- GET /api/borrowedbooks

## Author

Manisha
