# Player Notes Module

Technical assessment built with Laravel 10 and Livewire.

This module allows support agents to create internal notes related to
players while enforcing role-based access control.

------------------------------------------------------------------------

## Requirements

Before installing, make sure your system meets the following requirements:

- PHP 8.1+
- Composer 2.x
- Node.js 18+
- NPM
- MySQL 8+

------------------------------------------------------------------------

## Tech Stack

-   Laravel 10+
-   Livewire
-   Spatie Laravel Permission
-   MySQL
-   PHPUnit
-   Vite

------------------------------------------------------------------------

## Features

-   Player notes linked to:
    -   `user_id` (player)
    -   `author_id` (creator)
-   Repository Pattern implementation
-   Role-based authorization
-   Livewire reactive UI (no page reload)
-   Validation: required + max 1000 characters
-   Feature test included
-   Database indexes for performance

------------------------------------------------------------------------

## Roles

The system includes three roles:

  Role      Permissions
  --------- -----------------------------------------
  Admin     Full access (including role assignment)
  Support   Can view players and create notes
  Player    Read-only access to player list

### Default Seeded Users

  Email                 Password   Role
  --------------------- ---------- ---------
  admin@example.com     password   Admin
  support@example.com   password   Support
  player@example.com    password   Player

Newly registered users do **not** receive a role automatically.
Roles must be assigned by an Admin.

------------------------------------------------------------------------

## Architecture

The project follows a layered approach:

-   Livewire (UI layer)
-   Controllers (Application layer)
-   Repositories (Data abstraction layer)
-   Models (Domain layer)

Repositories are bound via dependency injection to comply with SOLID principles.

------------------------------------------------------------------------

## Authorization

Authorization is handled using:

-   Spatie roles & permissions
-   Permission-based Blade directives (`@can`)
-   Backend authorization checks to prevent unauthorized access
-   Admin-only role assignment

Unauthorized actions return HTTP 403.
No role logic is hardcoded in views.

------------------------------------------------------------------------

## Database

### player_notes

-   id
-   user_id (player reference)
-   author_id (creator reference)
-   content (max 1000 chars)
-   timestamps

Indexes included for performance.

------------------------------------------------------------------------

## Installation

1. Clone the repository

```bash
git clone https://github.com/carlos-asm/player-notes.git
cd player-notes

2. Install dependencies

    composer install
    npm install


3. Setup environment

    cp .env.example .env
    php artisan key:generate


4. Configure database

    Update your .env file with your database credentials:

    DB_DATABASE=your_database
    DB_USERNAME=your_username
    DB_PASSWORD=your_password

5. Run migrations and seeders

    php artisan migrate --seed


6. Build assets

    npm run build


7. Start the server

    php artisan serve


Application will be available at:
http://127.0.0.1:8000
http://localhost:8000

Run Tests
php artisan test


Feature test verifies that a note is correctly stored in the database.

Testing Role Behavior

Login as Support → Can create notes.

Login as Player → Cannot see "Add Note" button.

Login as Admin → Full access.

Unauthorized attempts return 403 Forbidden.
