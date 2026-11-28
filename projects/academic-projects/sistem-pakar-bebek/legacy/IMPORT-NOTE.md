# Legacy source archive — import status

Original upload supplied by the project owner:
`SistemPakarBebek-20261128T175559Z-1-001.zip`

The ZIP contains 23 entries: PHP source, HTML pages, CSS, image assets, and the original `dbbebek.sql`.

## Important status
The original ZIP and its 23 entries are **not yet committed to this repository**. The available GitHub connection supports creating text files and Git objects, but does not provide a direct binary upload from the conversation's local attachment. The archive must be uploaded through GitHub's web interface or a local authenticated Git client.

Upload the ZIP unchanged to this directory as:
`SistemPakarBebek-original.zip`

Then extract it into this `legacy/` directory (preserve the original `SistemPakarBebek/` folder hierarchy). Do not replace the original files with reconstructed copies.

## Security review
The original SQL dump includes obsolete demo credentials (admin/admin), test records, and legacy MySQL/MyISAM structures. Treat it as historical coursework only. Never deploy it as-is or expose the original credentials. Create a separate sanitized database copy for local testing.

The modern implementation lives in `../modern/` and is intentionally separate from the legacy coursework.
