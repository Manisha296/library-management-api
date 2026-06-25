# Library Management System API

## Overview

A RESTful API built using Laravel and MySQL for managing books, categories, users, and borrowing operations.

## Features

- User Registration & Login using Laravel Sanctum
- Book Management
- Category Management
- Borrow Book System
- User Dashboard
- API Resources
- Form Request Validation
- Service Repository Pattern
- Eloquent Relationships
- Pagination

## Tech Stack

- PHP
- Laravel
- MySQL
- Laravel Sanctum

## Project Structure

- Controllers
- Services
- Repositories
- Models
- Resources
- Form Requests

## API Endpoints

### Authentication

POST /api/register

POST /api/login

### Books

GET /api/books

POST /api/books

### Categories

GET /api/categories

POST /api/categories

### Borrow

POST /api/borrow-book

GET /api/borrowed-books

### Dashboard

GET /api/dashboard/{id}

## Installation

```bash
git clone <repository-url>

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan serve
```

## Author

Manisha
