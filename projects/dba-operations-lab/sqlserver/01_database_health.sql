/*
 DBA Operations Lab | SQL Server
 01_database_health.sql
 Read-only overview. Run in SSMS using a lab account.
*/
-- 1. Instance identity and version
SELECT @@SERVERNAME AS server_name, @@VERSION AS sql_server_version, GETDATE() AS checked_at;

-- 2. Database state and recovery model
SELECT name AS database_name, state_desc, recovery_model_desc,
       user_access_desc, is_read_only, create_date
FROM sys.databases
ORDER BY name;

-- 3. Database files and allocated size
SELECT DB_NAME(database_id) AS database_name,
       name AS logical_file_name, type_desc, physical_name,
       CAST(size * 8.0 / 1024 AS DECIMAL(18,2)) AS size_mb
FROM sys.master_files
ORDER BY database_name, type_desc;

-- 4. Databases not ONLINE; an empty result is generally expected in a healthy lab
SELECT name AS database_name, state_desc, user_access_desc
FROM sys.databases
WHERE state_desc <> 'ONLINE'
ORDER BY name;

/*
Interpretation:
ONLINE = available; RESTORING = restore not complete;
RECOVERING / RECOVERY_PENDING = investigate error log and storage;
SUSPECT = recovery failed and requires DBA investigation.
File size is allocated size, not necessarily actual used data.
*/
