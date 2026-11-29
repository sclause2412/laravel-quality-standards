# Project name

Project name is a Laravel 13 + Livewire 4 application for ...

## Tech Stack

- PHP 8.4
- Laravel 13
- Livewire 4
- Flux UI
- Tailwind CSS 4 + Vite
- Pest 4 for testing
- SQLite by default (configurable)

## Requirements

- PHP 8.4+
- Composer
- Node.js 22+ and npm
- SQLite (default) or another supported Laravel database

## Quick Start

1. Install dependencies:

```bash
composer install
npm ci
```

2. Create your environment file:

```bash
cp .env.example .env
```

3. Generate the application key and prepare the database:

```bash
php artisan key:generate
php artisan migrate --seed
```

4. Start development services:

```bash
composer run dev
```

This starts the Laravel application server and Vite development server.

Alternatively, start services in separate terminals:

```bash
php artisan serve
npm run dev
php artisan schedule:work
```

## Environment Variables

Minimum required values:

```dotenv
APP_NAME="Example app"
APP_ENV=local
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite
```

See `.env.example` for the complete list of environment variables.

## Web Routes

Document the main routes provided by the application here. For example:

- `/` — home page

## Scheduled Tasks

To run the scheduler locally:

```bash
php artisan schedule:work
```

## Deployment

Typical production flow:

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

Build frontend assets during deployment:

```bash
npm ci
npm run build
```

### Install the Scheduler on Linux (Cron)

Add this cron entry for the deploy user:

```cron
* * * * * cd /var/www/site_name && php artisan schedule:run >> /dev/null 2>&1
```

Edit the user's crontab with:

```bash
crontab -e
```

### Install the Scheduler on Windows (Task Scheduler)

1. Open Task Scheduler and create a new task.
2. Set the trigger to repeat every minute indefinitely.
3. Set the action to start a program.
4. Program/script: `php`
5. Add arguments: `artisan schedule:run`
6. Set the start-in directory to the project directory, for example `C:\xampp\htdocs\site_name`.

The web server should point to the application's `public/` directory.

## Useful Commands

```bash
# Run tests
php artisan test --compact

# Run one test by filter
php artisan test --compact --filter SomeTestName

# Format PHP and Blade files
composer lint

# Run the configured quality checks and test suite
composer test
```

## Database Seed Data

`php artisan migrate --seed` creates the database schema and runs the configured seeders. Use it when the application requires seed data.

## Database Identifiers

Eloquent models use ULIDs by default, including the `User` model and the users table. Keep foreign-key column types consistent with the ULID primary keys they reference.

## Troubleshooting

- If frontend changes do not appear, run the Vite development server (`npm run dev`) or rebuild the assets (`npm run build`).
