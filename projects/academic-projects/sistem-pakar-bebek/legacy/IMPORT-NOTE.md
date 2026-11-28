# Legacy source archive

The original project archive is stored here as **SistemPakarBebek-original.zip** and preserved unchanged as the source-of-truth copy supplied by the project owner.

## Contents verified from the archive

The ZIP contains 23 entries under `SistemPakarBebek/`: PHP application pages for patient registration, consultation, symptom and disease listings, result analysis, shared PHP includes, HTML/CSS, the original `dbbebek.sql` dump, and image assets.

The archive remains a ZIP to preserve provenance. Individual files have not yet been expanded into this Git directory.

## Legacy compatibility and security

The historical application uses the removed PHP `mysql_*` API and an old MySQL schema. It is not expected to run unchanged on current PHP versions.

The SQL dump includes obsolete demo credentials and test data. Do not import it into a public or production database, reuse its credentials, or expose the legacy application to the internet. For local study, work from a separate sanitized database copy.

The maintained demonstration is in `../modern/`. It is a separate modernization track and does not replace or rewrite the original archive.
