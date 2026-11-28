# DBA Operations & Database Health Monitoring Lab

**Level:** Beginner | **Focus:** DBA | **Environment:** SQL Server + Oracle + Linux

## Objective
Build a repeatable DBA lab to check database availability, storage, backup history, basic performance indicators, and host resources. This is a learning project using synthetic data and read-only monitoring queries, not a production automation tool.

## Scope
| Area | SQL Server | Oracle | Linux |
|---|---|---|---|
| Availability | Database state | Instance status | Host uptime |
| Capacity | Data/log file size | Tablespace/datafile | Filesystem usage |
| Backup | msdb backup history | RMAN report reference | Backup filesystem capacity |
| Performance | Active requests and cached query stats | Session overview | CPU and memory |

## Structure
```text
projects/dba-operations-lab/
├── README.md
├── docs/architecture.md
├── docs/troubleshooting.md
├── docs/evidence-checklist.md
├── sqlserver/01_database_health.sql
├── sqlserver/02_capacity_and_backup.sql
├── sqlserver/03_activity_and_performance.sql
├── oracle/01_instance_and_tablespace.sql
├── oracle/02_rman_backup_check.md
└── linux/health_check.sh
```

## Prerequisites
- SQL Server Developer/Express and SSMS or Azure Data Studio.
- Oracle lab (19c or compatible) and SQL Developer / SQL*Plus.
- Linux VM or WSL.
- Lab account with minimum read permissions.

## Implementation
1. Read docs/architecture.md.
2. Run SQL Server scripts in numeric order.
3. Run Oracle checks using an account authorized to read the referenced views.
4. Run linux/health_check.sh on Linux or WSL.
5. Record real outputs using docs/evidence-checklist.md.
6. Practice scenarios in docs/troubleshooting.md.

## Safety
- Monitoring scripts are read-only; they do not repair or change database configuration.
- Some SQL Server DMVs and Oracle V$/DBA_ views require elevated read permissions. Ask the lab administrator for minimum permissions; never grant broad production privileges just to run a query.
- Backup records do not prove a backup is restorable. Restore tests belong in a disposable lab.
- Never run restore, recovery, resize, kill-session, or delete commands against production as part of this exercise.
- Linux script reads system metrics only. It does not stop services or delete files.
- Sanitize hostnames, IPs, credentials, database identifiers, and business data before publishing evidence.

## Success criteria
- [ ] SQL Server database states and file sizes are understood.
- [ ] SQL Server backup history is reviewed.
- [ ] Active requests can be inspected.
- [ ] Oracle instance and tablespace reports are generated (subject to permissions).
- [ ] Linux CPU, memory, disk, uptime report is generated.
- [ ] At least three troubleshooting records are documented.
- [ ] Genuine, sanitized evidence is added to the portfolio.

## Portfolio summary
Built a beginner DBA operations lab using SQL Server, Oracle Database, and Linux to practice database health checks, capacity monitoring, backup verification, basic performance inspection, and operational troubleshooting.

**Do not claim production implementation or measurable business impact unless you actually performed and measured it.**
