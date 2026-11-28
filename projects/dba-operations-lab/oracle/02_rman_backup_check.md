# Oracle RMAN Backup Verification — Beginner Runbook

This is a guided read-only reporting exercise, not a recovery procedure.

## Connect on an authorized Oracle lab host

```bash
rman target /
```

Use the approved connection method. Never put passwords in shell history or Git.

## Read-only backup metadata commands

At the RMAN prompt:

```text
LIST BACKUP SUMMARY;
LIST BACKUP;
REPORT OBSOLETE;
```

`REPORT OBSOLETE` reports backups considered obsolete under the configured retention policy; it does not delete them.

## Questions to answer
- When was the last full or level 0 backup?
- Are archived log backups being generated?
- Which backup pieces are available?
- Does the retention policy match the recovery requirement?
- Has a restore test been completed in an isolated lab?

## Evidence
Record command, execution timestamp, sanitized database identity, and relevant output. Hide hostnames, paths, database identifiers, and sensitive operational details.

## Restore testing
Restore testing is outside this beginner read-only runbook. Do it only in a disposable lab with a known backup, sufficient storage, and a documented recovery plan. Never test recovery against production.
