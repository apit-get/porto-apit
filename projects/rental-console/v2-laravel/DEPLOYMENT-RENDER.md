# Render deployment notes — Rental Console Laravel

This is an initial Docker runtime configuration, not a production security approval.

## Security status

The app currently requires Laravel Framework ^10.48. Do not expose this version publicly with real customer data, identity documents, production credentials, or business transactions. Upgrade Laravel and dependencies to a currently supported release and review Composer security advisories before public exposure. The Dockerfile does not upgrade the framework or prove the dependency set is vulnerability-free.

Use only fictional data for a disposable portfolio demo. Render's free filesystem is ephemeral; uploaded private identity images and local files can disappear on restart/redeploy. Do not upload real identity documents.

## Render settings

- Service: Web Service
- Runtime: Docker
- Branch: main
- Root Directory: projects/rental-console/v2-laravel
- Dockerfile Path (relative to Root Directory): Dockerfile
- Instance: Free (sleeping portfolio demo only)

## Environment variables

Set secrets in Render only; never commit them:

- APP_NAME=Rental Console
- APP_ENV=production
- APP_DEBUG=false
- APP_KEY: generate locally with `php artisan key:generate --show`
- APP_URL: Render HTTPS service URL
- LOG_CHANNEL=stderr
- LOG_LEVEL=warning
- DB_CONNECTION=mysql
- DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD: from managed MySQL-compatible provider
- SESSION_DRIVER=file
- CACHE_DRIVER=file
- QUEUE_CONNECTION=sync
- FILESYSTEM_DISK=local
- PRIVATE_UPLOAD_DIR=/var/www/private/identity
- RENTAL_PASSWORD_RESET_KEY: leave unset/empty for a public portfolio demo unless verified user identity is implemented

## Database and release notes

- Use a managed MySQL-compatible database, not a local container database.
- Confirm provider TLS requirements and use certificate verification; do not disable TLS verification.
- Review database migrations and seeders before running them. Seed only fictional demo data.
- Do not run destructive migrations or seeders automatically at each container startup.
- The container entrypoint deliberately does not run migrations or seeders.
- Persistent storage, backups, monitoring, authorization review, and a supported Laravel baseline are prerequisites for production use.

## First deployment checklist

1. Upgrade Laravel and dependencies to a supported release; resolve security advisories.
2. Test locally with the same PHP version and MySQL-compatible database.
3. Review authentication, authorization, password reset, uploads, CSRF, and seeded credentials.
4. Create the managed database and configure Render environment variables.
5. Deploy, then run migrations/seeding deliberately using a controlled release process.
6. Verify login, CRUD permissions, invoices/receipts, DB connectivity, HTTPS, and logs.
