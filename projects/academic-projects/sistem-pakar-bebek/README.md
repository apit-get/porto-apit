# Sistem Pakar Diagnosa Penyakit Bebek

**Academic project — legacy source and modernization**

Based on the college project ZIP supplied by the owner. The original application is legacy PHP using the removed `mysql_*` extension and a MySQL database named `dbbebek`.

## Project tracks
- `legacy/`: preservation area for the original coursework files. See `legacy/IMPORT-NOTE.md` for the exact preservation status.
- `legacy/dbbebek.sql`: a sanitized/reconstructed schema and sample knowledge-base snapshot prepared for this repository. It is **not byte-for-byte identical** to the original SQL dump.
- `modern/`: separate PHP 8+ / PDO modernization.

## Original application scope
The supplied source describes a duck-disease expert system. Users register basic identity details, answer YES/NO symptom questions, and view a disease analysis. The supplied SQL dump includes 14 disease codes, 42 symptom codes, and disease-symptom relations.

## Modernization status
The modern folder is a demonstration, not a clinically validated diagnostic product. Its matching output is a rule-overlap score based on disease-symptom relations, not a statistically validated probability. Veterinary assessment is required before treatment decisions.

## Run locally
1. Install PHP 8.1+ and MySQL/MariaDB.
2. Create a database and import a reviewed `dbbebek` schema.
3. Copy `modern/config.example.php` to `modern/config.php` and set local DB credentials.
4. From this directory run: `php -S 127.0.0.1:8000 -t modern`.
5. Open `http://127.0.0.1:8000`.

Do not deploy with default credentials or expose database configuration. Use HTTPS, least-privilege DB accounts, input validation, and operational backups.

## Provenance and limitations
The original ZIP contains 23 entries (PHP, HTML, CSS, SQL, and image assets). The exact ZIP and every original file have **not yet been committed**. The import note records this explicitly. The legacy SQL export contains an obsolete `admin/admin` credential and test data; do not deploy it as-is.
