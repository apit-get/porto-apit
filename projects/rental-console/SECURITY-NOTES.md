# Security notes before production use

This is a legacy PHP application. Do not deploy it directly to the public internet before a full security review.

## Changes applied in this repository
- Removed the original `legacy/rentalconsole.sql` dump from the current branch because it contained personal sample records and weak demo credentials.
- Replaced the old login handlers with a prepared-statement lookup and PHP `password_verify()`.
- Moved database connection settings to environment variables in `legacy/coding/koneksi.php`.
- Expanded the clean schema password column to VARCHAR(255) and added a migration for existing databases.

## Required before running
1. Configure `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in the PHP hosting environment. Do not commit production credentials.
2. Back up the existing database, then run `database/migrations/2026-11-30-password-hash-column.sql` if the database already exists.
3. Reset all staff passwords. Store new values generated with PHP `password_hash($password, PASSWORD_DEFAULT)`. Existing MD5/plain-text demo passwords will not authenticate with the updated login handler.
4. Confirm every protected page and every write endpoint checks the authenticated session and the user's authorization. The login handler alone does not secure the rest of the application.
5. Replace all remaining string-concatenated SQL with prepared statements.
6. Add CSRF protection, server-side validation, output escaping, rate limiting, and secure session cookie settings.
7. Disable detailed errors in production and use HTTPS.
8. Review and update the legacy mPDF dependency before enabling PDF reports.

## Important history limitation
Deleting a file from the current branch does not erase it from earlier Git commits, forks, clones, or cached copies. The removed SQL dump may remain accessible through Git history until the repository history is rewritten. A history rewrite requires a coordinated force-push and collaborators to re-clone. If any real password or sensitive credential was ever committed, rotate it immediately.

## Deployment
This application requires a PHP web server and MySQL/MariaDB. GitHub Pages cannot execute PHP or provide a MySQL backend. Do not treat the repository as production-ready.
