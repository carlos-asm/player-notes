# Player Notes - Setup Instructions

## Requirements

- PHP 8.2+
- Composer
- MySQL or SQLite
- Node.js & NPM (for Vite assets)

## Installation

1. **Install dependencies**

   ```bash
   composer install
   npm install
   ```

   > **Note (Windows):** If `composer install` fails with "Could not delete vendor/..." due to antivirus or file locking, try closing other processes (IDE, terminals) or temporarily disabling antivirus scanning for the project folder, then run `composer install` again.

2. **Configure environment**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Publish Spatie Permission assets** (required for permissions)

   ```bash
   php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
   ```

4. **Run migrations**

   ```bash
   php artisan migrate
   ```

5. **Seed database** (creates permission + test user with "player-notes.create" permission)

   ```bash
   php artisan db:seed
   ```

6. **Build frontend assets**

   ```bash
   npm run build
   ```

7. **Optional: Install Laravel Breeze for authentication**

   To enable login/register and full permission testing:

   ```bash
   composer require laravel/breeze --dev
   php artisan breeze:install livewire
   npm install && npm run build
   php artisan migrate
   php artisan db:seed
   ```

   Then assign the permission to your user:

   ```php
   $user = User::find(1);
   $user->givePermissionTo('player-notes.create');
   ```

## Running the Application

```bash
php artisan serve
```

Visit: `http://localhost:8000/players/1/notes` (replace `1` with a valid user ID)

## Running Tests

```bash
php artisan test
```

Or specifically the Player Note feature test:

```bash
php artisan test tests/Feature/PlayerNoteTest.php
```
