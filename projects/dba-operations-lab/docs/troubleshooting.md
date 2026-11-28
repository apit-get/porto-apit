# Beginner DBA Troubleshooting Scenarios

Use a disposable lab database. Never deliberately break production services.

## 1. SQL Server database is not ONLINE
**Symptom:** A database state is not ONLINE.

**Checks**
1. Run `sqlserver/01_database_health.sql`.
2. Record database name, state, and timestamp.
3. Review SQL Server error log with an authorized administrator.
4. Check host disk availability and whether restore/maintenance is in progress.

**Possible causes:** Restore incomplete, storage unavailable, recovery failure, or intentional offline state.

**Safe response:** Do not run emergency repair commands. Preserve evidence and escalate to the responsible DBA.

## 2. SQL Server backup history appears missing
**Symptom:** Query 4 in `02_capacity_and_backup.sql` lists a lab database with no msdb record.

**Checks:** Confirm instance and database; verify msdb access; ask whether an external backup platform is used; inspect approved schedule and job result.

**Possible causes:** Backup never ran, msdb history was purged, or backup is managed externally.

**Safe response:** Do not conclude no backup exists until the backup platform and destination are checked. Do not run an unapproved backup job.

## 3. Oracle tablespace utilization is high
**Symptom:** Used percentage approaches the lab's chosen threshold.

**Checks:** Run Oracle tablespace query; review total/free/used and autoextend; identify permanent, temporary, or undo tablespace; compare multiple snapshots.

**Possible causes:** Data growth, insufficient datafile capacity, autoextend disabled, or temporary workload.

**Safe response:** Do not resize/add datafiles without capacity review and approved change. One snapshot is not a growth trend.

## 4. Linux filesystem is nearly full
**Symptom:** `df -hT` shows a filesystem close to capacity.

**Checks:** Identify mount point; determine whether it hosts database files, logs, archive logs, or backups; correlate with database checks; identify large directories using approved read-only commands.

**Safe response:** Never manually delete database, archive-log, or backup files. Escalate to the system/DBA owner and follow retention procedures.

## 5. SQL query is slow
**Symptom:** Application or lab query response time increases.

**Checks:** Capture query and time window; inspect active requests; review execution plan, logical reads, CPU, waits, and blocking; compare repeated samples.

**Safe response:** Do not kill sessions or create/drop indexes blindly. Identify query owner and test tuning in the lab first.

## Incident record template
| Field | Record |
|---|---|
| Incident ID | LAB-YYYYMMDD-001 |
| Detected at | Date and time |
| System | SQL Server / Oracle / Linux |
| Symptom | What was observed |
| Impact | Lab-only impact |
| Evidence | Query output / screenshot |
| Root cause | Confirmed cause or under investigation |
| Action | Safe action taken |
| Result | Verified outcome |
| Follow-up | Prevention / owner |

Distinguish confirmed root cause from hypothesis.
