# Mechanical workshop management API

## Phase 1: Project Setup & Environment Configuration

-   Create new Laravel project: `composer create-project --prefer-dist laravel/laravel workshop-api`
-   Install Laravel Sanctum for API authentication: `composer require laravel/sanctum`
-   Set up `.env` file with MySQL database credentials (DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
-   Run migrations to set up Sanctum tables: `php artisan migrate`
-   Create API routes and middleware: `php artisan make:controller Api/AuthController`

-   Auth sanctum
-   CRUD operations
-   token management
-   websockets for realtime updates and notifications
