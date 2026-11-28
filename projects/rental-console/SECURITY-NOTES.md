# Security notes before production use

This is a legacy PHP application. Do not deploy it directly to the public internet before a security review.

- Replace string-concatenated SQL with prepared statements.
- Replace MD5/plain-text password handling with password_hash() and password_verify().
- Remove hard-coded local database credentials and centralize configuration outside the web root.
- Add authorization checks to every write/read endpoint and CSRF protection to forms.
- Validate and escape all input/output; do not rely on ctype_alnum() as the only validation.
- Disable detailed database errors in production.
- Review the legacy login scripts (coding/ceklogin.php and coding/cekloginfix.php) and remove obsolete code.
- Install a supported mPDF release only after checking compatibility and license requirements.
- The original SQL dump was intentionally excluded because it contains names, addresses, phone numbers, and weak demo credentials.
