# Project Evidence Checklist

Capture evidence from your own lab execution. Do not fabricate screenshots or results.

## SQL Server
- [ ] Instance/version output (sanitize host details).
- [ ] Database state output.
- [ ] Database file allocation output.
- [ ] msdb backup history output.
- [ ] Active request/session output.
- [ ] Execution plan or measured query comparison, if performed.

## Oracle
- [ ] Database identity and open mode (sanitize identifiers).
- [ ] Instance status.
- [ ] Tablespace usage report.
- [ ] Datafile autoextend report.
- [ ] RMAN backup summary, if available and authorized.
- [ ] Permission limitations documented accurately.

## Linux
- [ ] Health-check script output.
- [ ] Filesystem usage.
- [ ] Memory and uptime output.
- [ ] Service status, where a service unit exists.

## Troubleshooting
- [ ] At least three incident records.
- [ ] Evidence before and after the lab issue.
- [ ] Root cause marked confirmed or unconfirmed.
- [ ] Recovery/action tested only in disposable lab.

## Publish safely
- [ ] Remove passwords, tokens, connection strings, customer information, private IPs, hostnames, and sensitive database names.
- [ ] Do not upload production screenshots or data.
- [ ] Do not claim uptime, time savings, performance gains, or production outcomes unless measured and approved.
- [ ] Include tool versions and execution date.
