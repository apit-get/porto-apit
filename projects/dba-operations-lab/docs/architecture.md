# Architecture and Lab Design

## Logical architecture
```text
                  DBA / Student
                       |
        +--------------+--------------+
        |              |              |
    SSMS / ADS    SQL Developer    SSH / Terminal
        |           / SQL*Plus          |
    SQL Server       Oracle           Linux VM
    Lab Instance     Lab DB            Host
        |              |                |
    - DB state     - Instance       - CPU / load
    - File size    - Tablespace     - Memory
    - Backup       - Datafiles      - Filesystem
    - Requests     - RMAN report    - Uptime
        +--------------+--------------+
                       |
              DBA Evidence & Report
       Query output / screenshots / incident notes
```

## Suggested components
| Component | Beginner option | Purpose |
|---|---|---|
| SQL Server | Developer or Express | Primary hands-on database |
| Client | SSMS / Azure Data Studio | T-SQL execution |
| Oracle | Oracle Free / XE / authorized lab | Oracle SQL and views |
| Oracle client | SQL Developer / SQL*Plus | Oracle checks |
| Linux | Ubuntu VM / WSL | Host health checks |

A single computer with SQL Server, Oracle, and WSL is acceptable for learning. It is not a production high-availability architecture.

## Security principles
- Keep database ports private to the lab network.
- Do not expose SQL Server or Oracle listener ports to the public internet.
- Use separate lab accounts and prefer read-only monitoring permissions.
- Never commit passwords, connection strings, private IPs, or real customer data to GitHub.
- Sanitize screenshots before publishing.

## Workflow
1. Confirm host availability.
2. Confirm database/instance state.
3. Review storage and tablespace utilization.
4. Verify backup history or RMAN metadata.
5. Inspect workload when performance is in question.
6. Record findings, impact, and next action.
7. Escalate changes or recovery through an approved process.

## Out of scope
This beginner lab is manual. It does not implement centralized automated alerting, replication, failover, or automatic remediation. Those are future intermediate projects.
