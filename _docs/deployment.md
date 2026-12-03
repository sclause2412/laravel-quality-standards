# Deployment

This guide describes a typical Laravel deployment. Adapt it to the project's hosting platform and release process.

See the [development guide](development.md) for runtime requirements, or return to the [project overview](../README.md).

## Production Configuration

- Point the web server at the application's `public/` directory, not the repository root.
- Configure production environment variables and secrets outside version control.
- Set `APP_ENV=production`, `APP_DEBUG=false`, and the correct `APP_URL`.
- Ensure an application key is configured. Preserve the existing key across deployments.
- Configure the production database and any services the application uses.
- Ensure the web server can write to `storage/` and `bootstrap/cache/`.

Back up the database before migrations and follow the project's rollback process if a release fails.

## Release Commands

Install production PHP dependencies and build frontend assets in the appropriate release or build environment:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

With the production environment configured, apply migrations and cache the application configuration:

```bash
php artisan migrate --force
php artisan optimize
```

If the application uses long-running queue workers, restart them as part of the release using the process manager or queue system configured for the project.

## Scheduled Tasks

Configure the scheduler if the application defines scheduled tasks.

### Linux (Cron)

Add this entry to the deploy user's crontab with `crontab -e`. Replace the path with the deployed application directory:

```cron
* * * * * cd /var/www/site_name && php artisan schedule:run >> /dev/null 2>&1
```

### Windows (Task Scheduler)

1. Create a task that repeats every minute indefinitely.
2. Set the action to start `php` (or the full path to its executable).
3. Set the arguments to `artisan schedule:run`.
4. Set the starting directory to the deployed application directory, for example `C:\xampp\htdocs\site_name`.

## Verify the Release

Confirm that the application responds at its production URL and that its key user flows work. Check application logs and any configured queues or scheduled tasks for errors.
