# Player Notes Module

Technical assessment built with Laravel and Livewire.

This module allows support agents to create internal notes related to
players while enforcing role-based access control.

------------------------------------------------------------------------

## Tech Stack

-   Laravel 10+
-   Livewire
-   Spatie Laravel Permission
-   MySQL
-   PHPUnit

------------------------------------------------------------------------

## Features

-   Player notes linked to:
    -   `user_id` (player)
    -   `author_id` (creator)
-   Repository Pattern implementation
-   Role-based authorization
-   Livewire reactive UI
-   Feature test included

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

Newly registered users do **not** receive a role automatically.\
Roles must be assigned by an Admin.

------------------------------------------------------------------------

## Architecture

The project follows a layered approach:

-   Livewire (UI layer)
-   Controllers (Application layer)
-   Repositories (Data abstraction layer)
-   Models (Domain layer)

Repositories are bound via dependency injection to comply with SOLID
principles.

------------------------------------------------------------------------

## Authorization

Authorization is handled using:

-   Spatie roles & permissions
-   Permission-based Blade directives (`@can`)
-   Admin-only role assignment

No role logic is hardcoded in views.

------------------------------------------------------------------------

## Database

### player_notes

-   id
-   user_id
-   author_id
-   content (max 1000 chars)
-   timestamps

Indexes included for performance.

------------------------------------------------------------------------

## Installation

``` bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

------------------------------------------------------------------------

## Run Tests

``` bash
php artisan test
```

------------------------------------------------------------------------

## What This Demonstrates

-   Clean architecture separation
-   Repository pattern
-   Role-based access control
-   Testable structure
-   Modern Laravel practices
