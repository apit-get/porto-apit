# Sistem Pakar Diagnosa Penyakit Bebek

**Academic project — original coursework archive and modernization track**

This project is based on the supplied college project ZIP. The original application is legacy PHP using the removed `mysql_*` extension and a MySQL database named `dbbebek`.

## Project tracks
- `legacy/`: original source files and SQL dump are to be retained unchanged.
- `modern/`: PHP 8+ / PDO modernization, separated from the original implementation.

## Original application scope
The supplied source describes a duck-disease expert system. Users register basic identity details, answer YES/NO symptom questions, and view a disease analysis. The SQL dump contains 14 disease records, 42 symptom records, and disease-symptom relations.

## Modernization status
The modern folder is a safe starting point, not a clinically validated diagnostic product. Its matching output is a rule-overlap score based on the original `relasi` table, not a statistically validated probability. Veterinary assessment is required before treatment decisions.

## Run locally
1. Install PHP 8.1+ and MySQL/MariaDB.
2. Create a database and import `legacy/dbbebek.sql` after reviewing/removing historical test rows and the obsolete `pakar` credentials.
3. Copy `modern/config.example.php` to `modern/config.php` and set local DB credentials.
4. From this directory run: `php -S 127.0.0.1:8000 -t modern`.
5. Open `http://127.0.0.1:8000`.

Do not deploy with default credentials or expose database configuration. Use HTTPS, least-privilege DB accounts, input validation, and operational backups.

## Provenance
The original ZIP was supplied by the project owner. Keep its original files unchanged in the `legacy/` directory when importing the full archive. The modern implementation must remain clearly identified as a modernization, not the original college submission.