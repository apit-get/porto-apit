# Sistem Pakar Diagnosa Penyakit Bebek

**Academic project — legacy coursework and modernization track**

Based on the college project ZIP supplied by the owner. The original application is legacy PHP using the removed `mysql_*` extension and a MySQL database named `dbbebek`.

## Project tracks
- `legacy/`: preservation area for the original coursework files. See `legacy/IMPORT-NOTE.md` for the upload status.
- `modern/`: separate PHP 8+ / PDO modernization demo.

## Original application scope
The supplied source describes a duck-disease expert system. Users register basic identity details, answer YES/NO symptom questions, and view a disease analysis. The supplied SQL dump contains disease, symptom, and disease-symptom relation tables.

## Modernization status
The modern folder is a demonstration, not a clinically validated diagnostic product. Its matching output is a rule-overlap score based on disease-symptom relations, not a statistically validated probability. Veterinary assessment is required before treatment decisions.

## Run locally
1. Install PHP 8.1+ and MySQL/MariaDB.
2. Upload/extract the original ZIP into `legacy/` as documented in `legacy/IMPORT-NOTE.md`.
3. Review the original SQL dump and import a sanitized copy into a local database.
4. Copy `modern/config.example.php` to `modern/config.php` and set local DB credentials.
5. From this directory run: `php -S 127.0.0.1:8000 -t modern`.
6. Open `http://127.0.0.1:8000`.

Do not deploy with default credentials or expose database configuration. The historical dump contains obsolete demo credentials and test data. Use HTTPS, least-privilege DB accounts, input validation, and backups.

## Provenance
The original ZIP contains 23 entries (PHP, HTML, CSS, SQL, and image assets). The exact ZIP and all original files have **not yet been committed**. The import note records the remaining upload step. The original source must be preserved unchanged; the modern implementation must remain clearly identified as a modernization.
