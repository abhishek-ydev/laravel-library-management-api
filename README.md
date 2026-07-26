# Library Management API

> A production-quality REST API for library inventory management, built with Laravel 12 and MySQL, demonstrating clean service-repository architecture and role-based access control.

## Overview

The Library Management API provides a complete backend for managing a library's book inventory and borrowing system. It supports user registration/authentication, book catalog management (admin), and book borrowing/returning (members). The project is designed as a portfolio piece to showcase clean code architecture, proper separation of concerns, and enterprise-grade patterns in a Laravel application.

## Tech Stack

- **Framework**: Laravel 12 (PHP 8.2+)
- **Database**: MySQL
- **Authentication**: Laravel Sanctum (token-based API auth)
- **Architecture**: Service-Repository Pattern
- **Authorization**: Custom RBAC middleware

## Architecture

This project follows the **Controller → Service → Repository → Model** layered architecture pattern:

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── AuthController.php          # Handles HTTP request/response only
│   │   ├── BookController.php          # Delegates to BookService
│   │   └── BorrowController.php        # Delegates to BorrowService
│   ├── Requests/
│   │   ├── StoreBookRequest.php        # Input validation for book creation
│   │   └── UpdateBookRequest.php       # Input validation for book updates
│   └── Middleware/
│       └── CheckRole.php               # Custom RBAC middleware
├── Services/
│   ├── BookService.php                 # Book business logic
│   └── BorrowService.php              # Borrowing business logic
├── Repositories/
│   ├── Contracts/
│   │   ├── BookRepositoryInterface.php
│   │   └── BorrowRepositoryInterface.php
│   ├── BookRepository.php             # Eloquent queries for books
│   └── BorrowRepository.php          # Eloquent queries for borrow records
├── Models/
│   ├── User.php
│   ├── Book.php
│   └── BorrowRecord.php
└── Providers/
    └── RepositoryServiceProvider.php   # Interface-to-implementation bindings
```

### Why This Pattern?

- **Separation of Concerns**: Controllers handle only HTTP concerns (parsing requests, returning JSON). Services contain business logic (validation rules, quantity checks, date calculations). Repositories encapsulate all database queries.
- **Testability**: Each layer can be unit tested independently. Services can be tested with mocked repositories. Controllers can be tested with mocked services.
- **Swappable Data Layer**: Repository interfaces allow swapping the Eloquent implementation for another data source (e.g., an external API, a different ORM) without touching business logic or controllers.

## RBAC Explanation

Authorization is handled by a **custom `CheckRole` middleware** (`app/Http/Middleware/CheckRole.php`), not a third-party package.

### How It Works

1. The middleware is registered as a route middleware alias `role` in `bootstrap/app.php`
2. Routes are protected using the middleware parameter syntax: `middleware('role:admin')` or `middleware('role:member')`
3. When a request hits a protected route, the middleware:
   - Checks if the user is authenticated (returns 401 if not)
   - Compares the user's `role` field against the allowed role(s)
   - Returns a 403 JSON response if the role doesn't match
   - Passes the request through if authorized

### Permission Matrix

| Action | Admin | Member |
|--------|-------|--------|
| List/search books | ✅ | ✅ |
| View borrow history | ✅ (own) | ✅ (own) |
| Create/update/delete books | ✅ | ❌ |
| View all borrow records | ✅ | ❌ |
| Borrow a book | ❌ | ✅ |
| Return a book | ❌ | ✅ (own only) |

## Data Models

### User
- Fields: `id`, `name`, `email`, `password` (hashed), `role` (enum: admin, member), `timestamps`
- Relationships: `hasMany(BorrowRecord)`

### Book
- Fields: `id`, `title`, `author`, `category`, `total_quantity`, `available_quantity`, `status` (enum: available, unavailable), `timestamps`
- Relationships: `hasMany(BorrowRecord)`

### BorrowRecord
- Fields: `id`, `user_id` (FK), `book_id` (FK), `borrowed_at`, `due_at`, `returned_at` (nullable), `status` (enum: active, returned, overdue), `timestamps`
- Relationships: `belongsTo(User)`, `belongsTo(Book)`
- Foreign keys with cascade deletes

## API Endpoints

| Method | Endpoint | Access | Description |
|--------|----------|--------|-------------|
| `POST` | `/api/register` | Public | Register a new user (default role: member) |
| `POST` | `/api/login` | Public | Login and receive a Sanctum token |
| `POST` | `/api/logout` | Authenticated | Revoke the current access token |
| `GET` | `/api/books` | Authenticated | List/search/filter books by category |
| `POST` | `/api/books` | Admin only | Create a new book |
| `PUT` | `/api/books/{id}` | Admin only | Update a book |
| `DELETE` | `/api/books/{id}` | Admin only | Delete a book |
| `POST` | `/api/borrow/{bookId}` | Member only | Borrow a book (validates availability) |
| `POST` | `/api/return/{borrowId}` | Member (own) | Return a borrowed book |
| `GET` | `/api/my-borrows` | Authenticated | Current user's borrow history |
| `GET` | `/api/admin/borrows` | Admin only | All borrow records (filterable by status) |

### Query Parameters

- **`GET /api/books`**: `?search=term` (searches title & author), `?category=Fiction` (exact match)
- **`GET /api/admin/borrows`**: `?status=active` (filter by: active, returned, overdue)

## Setup Instructions

### Prerequisites
- PHP 8.2+
- Composer
- MySQL server

### Installation

```bash
# 1. Clone the repository
git clone <repository-url>
cd library-management-api

# 2. Install PHP dependencies
composer install

# 3. Configure environment
cp .env.example .env

# 4. Edit .env and set your MySQL credentials
#    DB_DATABASE=library_management
#    DB_USERNAME=root
#    DB_PASSWORD=your_password

# 5. Generate application key
php artisan key:generate

# 6. Create the database
#    Make sure to create the 'library_management' database in MySQL first

# 7. Run migrations and seed the database
php artisan migrate --seed

# 8. Start the development server
php artisan serve
```

The API will be available at `http://localhost:8000/api`

## Scheduled Task

### `borrows:mark-overdue`

An Artisan command that scans all active borrow records and marks any with a past `due_at` date as `overdue`.

```bash
# Run manually
php artisan borrows:mark-overdue

# The command is registered in the Laravel scheduler to run daily
# To activate the scheduler, add this cron entry to your server:
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## Testing

### Postman Collection

A complete Postman collection is included at `docs/library-api.postman_collection.json`.

**To use it:**
1. Open Postman
2. Click **Import** → select the JSON file
3. The collection includes a `base_url` variable (defaults to `http://localhost:8000/api`)
4. Run a **Login** request first — the token is automatically saved to the collection variable
5. All subsequent requests will use the saved token in the `Authorization` header

The collection is organized into folders:
- **Auth**: Register, Login (Admin), Login (Member), Logout
- **Books**: List, Search, Filter, Create, Update, Delete
- **Borrowing**: Borrow, Return, My Borrows, All Borrows (Admin)

## Default Credentials

After running `php artisan migrate --seed`, the following test accounts are available:

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@library.test` | `password` |
| Member | `member1@library.test` | `password` |
| Member | `member2@library.test` | `password` |

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
