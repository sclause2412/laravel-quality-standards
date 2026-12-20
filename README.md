# Laravel project baseline

This repository contains files and recommendations for setting up Laravel applications. It is not a standalone application and must not be used as the new project itself.

The baseline focuses on PHP and Blade formatting, static analysis, testing, and ULID primary keys. It is optimized for Laravel 13.

## Using this repository with an AI coding assistant

Create the Laravel application first, then ask the coding assistant to use this repository as a required specification. Replace the example URL with this repository's actual URL:

> I have created a new Laravel project. Use the requirements and files in `https://github.com/sclause2412/laravel-quality-standards` as a **mandatory baseline**. Before running any project commands, check whether `.ddev/config.yaml` exists in the project root. If it does, read `_DDEV.md`, copy it to the project as `DDEV.md`, and use DDEV for every Composer, npm, PHP, and Artisan command from the start. If it does not, do not copy `_DDEV.md` and use the project's normal commands. Read the complete `README.md` and all other applicable Markdown files. Apply the linting, static-analysis, and testing setup; use the model and migration stubs to make ULIDs the default primary keys for new application models and tables. Among models and tables predefined by Laravel, its starter kits, or packages, convert ONLY the `User` model and `users` table to ULID primary keys. Preserve all other predefined primary keys, especially those of the `passkeys` table, while adapting foreign keys that reference `users` to its ULID type. Copy `_README.md`, `_CONTRIBUTING.md`, and `_SECURITY.md` to the new project as `README.md`, `CONTRIBUTING.md`, and `SECURITY.md`, and copy `_docs/` into `docs/`, preserving their contents and changing only project-specific details that must be accurate. Keep the project README short and focused on purpose, features, and documentation links; keep development and deployment instructions in `docs/`. Do not replace these files with AI-specific instructions. Merge configuration into the new project without overwriting existing project-specific settings or dependencies. Adapt the examples and dependencies to the project's Laravel and PHP versions. Run the required lint and test commands and fix failures before finishing.

The instructions and setup described here are mandatory requirements, not optional suggestions.

### AI-assisted project specification

For projects using AI-assisted development, copy `AI-INSTRUCTIONS.md` to the target project root if it does not already exist. Merge `.github/copilot-instructions.md` into the target project's file without overwriting existing project-specific instructions. If using Kilo copy the file `kilo.json` too.

`AI-INSTRUCTIONS.md` is intentionally a placeholder: this baseline cannot specify the target application's behavior. Before implementing application features, the assistant must tell the user that the project is not yet specified and offer to guide them through creating a detailed specification in that file. The user may also provide an existing specification. The assistant must obtain explicit approval before marking the specification approved and implementing features.

Preserve any existing specification; clarify gaps with the user instead of replacing it with the placeholder. Explicitly requested documentation and technical-baseline work may proceed as described in `AI-INSTRUCTIONS.md`, without inventing application behavior.

### DDEV detection during setup

Before running any setup or verification command, inspect the target project's root for `.ddev/config.yaml`.

- If it exists, read `_DDEV.md` and copy it to the target project as `DDEV.md`. Follow its DDEV command rules from the beginning of the integration, including dependency installation, linting, and tests. Do not run the plain Composer, npm, PHP, or Artisan commands shown below directly on the host.
- If it does not exist, do not copy `_DDEV.md`; use the regular commands below.

This check is required even when an AI assistant is applying the baseline. Do not wait for a host command to fail before checking for DDEV.

## Create the Laravel project

Create the application using Laravel's installer:

```bash
laravel new projectname
```

For the configuration this baseline is designed around, select:

- Starter kit: Yes
- Frontend stack: Livewire
- Authentication provider: Laravel
- Single-file Livewire components: Yes
- Teams support: No
- Authentication features: As required by the application
- Boost features: All
- Third-party features: All
- Integrations: None
- AI agents: GitHub Copilot or Claude Code (if using Kilo)

These are setup recommendations; adapt them when the application has different requirements.

## Add the baseline files

Copy these files and directories into the Laravel project:

- `app/Console/Commands/`
- `stubs/`
- `tests/Feature/WebsiteWorkingTest.php` (adapt if the application has no working `/` page)
- `tests/Unit/ArchTest.php`
- `tests/TestCase.php`
- `.prettierignore`
- `.prettierrc`
- `phpstan.neon`
- `pint.json`
- `rector.php`

Copy `.github/pull_request_template.md` to the target project if it uses GitHub.

Merge the relevant settings from these files with the files already present in the Laravel project:

- `composer.json` — merge the scripts and required packages; do not overwrite existing dependencies or scripts.
- `phpunit.xml` — merge test suite, source, and environment settings.
- `tests/Pest.php` — adapt the examples and helpers to the application's models and authorization.
- `.env.example` — merge `ASSET_URL` if it is needed by the application.
- `resources/css/app.css` — optional; merge only if its styles are needed.
- `.gitignore` — add lines but do not remove any existing ones.

The tests and Pest helpers in this repository include application-specific examples. Review and adapt them rather than copying assumptions about particular models or permissions.

### ULID primary keys

Use `stubs/model.stub` and `stubs/migration.create.stub` as the project's Laravel stubs for new application models and tables. The model stub adds `HasUlids`, and the create-migration stub defines a ULID primary key.

Among models and tables predefined by Laravel, its starter kits, or packages, ONLY the `User` model and `users` table must be converted to ULID primary keys. Preserve the original primary-key types and identifier-generation behavior of all other predefined models and tables. In particular, do not convert the `passkeys` table's primary key or its model to ULIDs; its internal implementation relies on the original identifiers. Do not apply the ULID stubs retroactively to these predefined models or tables.

Foreign keys that reference ULID-backed models must still use matching types, including references to `users` in otherwise unchanged predefined tables. This does not require changing those tables' own primary keys. Check relationships, factories, seeders, route binding, and tests for assumptions that user IDs are integers.

## Install dependencies

Install the development tools and helpers used by this baseline:

The commands below are for projects that do not use DDEV. In a DDEV project, use the corresponding commands from `_DDEV.md` instead.

```bash
composer require --dev barryvdh/laravel-ide-helper calebdw/larastan-livewire driftingly/rector-laravel fruitcake/laravel-debugbar larastan/larastan pestphp/pest-plugin-type-coverage phpstan/phpstan
npm install --save-dev autoprefixer @shufo/prettier-plugin-blade prettier
```

The command includes the quality tools as well as local-development helpers. The Laravel application must also have Pest, Laravel Pint, and the dependencies required by its existing Laravel setup. Resolve version constraints against the target project's PHP and Laravel versions rather than forcing incompatible versions.

## Update and verify the project

On a new, empty development database, run:

These commands are for projects that do not use DDEV. For DDEV projects, use the corresponding DDEV commands from `_DDEV.md`.

```bash
php artisan migrate
npm run build
composer lint
composer test
```

`composer lint` runs Rector and formats PHP and Blade files. It may change files. `composer test` runs the configured Rector dry run, PHP formatting check, Pest coverage and type-coverage checks, and PHPStan analysis.

## Project documentation

Copy these files to the new project, preserving their content and making only the project-specific corrections needed:

- `_README.md` to `README.md`
- `_CONTRIBUTING.md` to `CONTRIBUTING.md`
- `_SECURITY.md` to `SECURITY.md`
- `_docs/development.md` to `docs/development.md`
- `_docs/deployment.md` to `docs/deployment.md`

They are intended to be usable project documentation, not replaced with AI instructions. Replace template placeholders with accurate project details before publishing, including the project description, features, repository URL, supported versions, and private security contact. Update the stack, environment, deployment, and repository workflow where necessary.

Keep the project's `README.md` short and informative for GitHub visitors: describe its purpose, main features, and technology, and link to further documentation. Do not include development or deployment instructions in it. Keep those details in `docs/development.md` and `docs/deployment.md`, and keep contribution workflow details in `CONTRIBUTING.md`. Merge the documentation into any existing `docs/` directory without overwriting unrelated content, and preserve working relative links.

Copy `_DDEV.md` to `DDEV.md` **only** when the target project's root contains `.ddev/config.yaml`. Do not copy it to projects that do not use DDEV.
