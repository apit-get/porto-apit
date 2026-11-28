# Legacy source archive

The original archive **SistemPakarBebek-original.zip** is preserved unchanged in this directory. Its contents have also been extracted into `SistemPakarBebek/` for browsing and inspection.

## Extraction verification

The GitHub directory listing confirms all **23 original entries** are present:

- 14 files in the project root (PHP pages, HTML, CSS, and SQL)
- 3 PHP helper files in `librari/`
- 6 files in `img/` (5 image assets and the original `Thumbs.db`)

The original ZIP remains alongside the extracted folder as an untouched archive copy.

## Legacy compatibility and security

The historical application uses the removed PHP `mysql_*` API and an old MySQL schema. It is not expected to run unchanged on current PHP versions.

The SQL dump includes obsolete demo credentials and test data. Do not import it into a public or production database, reuse its credentials, or expose the legacy application to the internet. For local study, work from a separate sanitized database copy.

The maintained demonstration is in `../modern/`. It is a separate modernization track and does not replace or rewrite the original source.
