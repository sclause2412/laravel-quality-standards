# Development

See [Contributing](../CONTRIBUTING.md) for the issue and pull request workflow, or return to the [project overview](../README.md).

## Requirements

- PHP 8.4+
- Composer
- Node.js 22+ and npm
- SQLite (default) or another supported Laravel database
- A coverage driver for coverage checks: Xdebug on the host, or PCOV with DDEV

The application uses Laravel 13, Livewire 4, Flux UI, Tailwind CSS 4 with Vite, and Pest 5.

## Choose Your Environment

Before running any setup or verification command, check directly in the
project filesystem whether `.ddev/config.yaml` exists in the project root
(for example, with `test -f .ddev/config.yaml`). Do not use Git tracking,
status, or search results for this check: `.ddev/` may be ignored by Git and
still contain a valid local DDEV configuration.

- If it exists, read the root `DDEV.md`, start DDEV, and use its wrappers for every Composer, npm, PHP, and Artisan command below. Do not run these commands directly on the host.
- Otherwise, use the commands below with your local runtime.

## Local Setup

Clone the repository and enter its directory:

```bash
git clone <repository URL>
cd <project directory>
```

Install dependencies and configure the application:

```bash
composer install
npm ci
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

Configure `.env` for your local environment before running migrations. Typical values include:

```dotenv
APP_NAME="Project name"
APP_ENV=local
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
```

See `.env.example` for the available settings. Never commit `.env` or credentials.

If the application requires seed data, run `php artisan db:seed` after migrations. On a new database, `php artisan migrate --seed` runs both.

For local development without DDEV:

```bash
composer run dev
```

This starts the services configured in the project's Composer `dev` script. Alternatively, start the application server and Vite in separate terminals with `php artisan serve` and `npm run dev`. In DDEV, use its web server and follow `DDEV.md` for Vite.

If the application defines scheduled tasks, run `php artisan schedule:work` in a separate terminal, through DDEV when applicable.

## Quality Checks

Apply the configured refactoring and formatting tools:

```bash
composer lint
```

This runs Rector and formats PHP with Laravel Pint and Blade files with Prettier.

Run the configured checks:

```bash
composer test
```

This includes the Rector dry run, PHP formatting check, Pest coverage and type-coverage checks, and PHPStan analysis.

For focused test runs:

```bash
php artisan test --compact
php artisan test --compact --filter YourTestName
```

Feature tests live in `tests/Feature/`; unit tests live in `tests/Unit/`. The default test configuration uses an in-memory SQLite database.

For host coverage checks, enable Xdebug coverage (for example, `xdebug.mode=coverage`). For DDEV, follow the PCOV instructions in `DDEV.md`.

## Database Identifiers

New application models and tables use ULID primary keys by default. Among models and tables predefined by Laravel, its starter kits, or packages, only the `User` model and `users` table are converted to ULIDs. All other predefined models and tables retain their original primary keys and identifier-generation behavior; in particular, do not convert the `passkeys` table's primary key or its model to ULIDs.

Keep foreign-key column types consistent with the ULID primary keys they reference, including references to `users` in otherwise unchanged predefined tables.

## Editor Support

For VS Code, consider the Laravel extension and a PHP language extension such as PHP Tools by DEVSENSE or PHP Intelephense.

Generate optional IDE helper files with `composer run ide-helper`.

## Troubleshooting

If frontend changes do not appear, start Vite with `npm run dev` or build the assets with `npm run build`. In DDEV, use the corresponding DDEV commands.
