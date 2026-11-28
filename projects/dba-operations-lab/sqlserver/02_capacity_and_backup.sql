/*
 DBA Operations Lab | SQL Server
 02_capacity_and_backup.sql
 Read-only capacity and backup-history checks.
*/
-- 1. Allocated data and log file size per database
SELECT DB_NAME(database_id) AS database_name, type_desc,
       SUM(size) * 8.0 / 1024 AS allocated_size_mb
FROM sys.master_files
GROUP BY database_id, type_desc
ORDER BY database_name, type_desc;

-- 2. Space used by the current database; run in the database being inspected
SELECT DB_NAME() AS database_name,
       SUM(size) * 8.0 / 1024 AS allocated_size_mb,
       SUM(FILEPROPERTY(name, 'SpaceUsed')) * 8.0 / 1024 AS used_space_mb,
       (SUM(size) - SUM(FILEPROPERTY(name, 'SpaceUsed'))) * 8.0 / 1024 AS approximate_free_space_mb
FROM sys.database_files
WHERE type_desc = 'ROWS';

-- 3. Latest backup per database and backup type; requires msdb read access
WITH BackupHistory AS
(
    SELECT database_name, type, backup_start_date, backup_finish_date,
           backup_size, is_copy_only,
           ROW_NUMBER() OVER
           (PARTITION BY database_name, type ORDER BY backup_finish_date DESC) AS rn
    FROM msdb.dbo.backupset
)
SELECT database_name,
       CASE type WHEN 'D' THEN 'FULL' WHEN 'I' THEN 'DIFFERENTIAL'
                 WHEN 'L' THEN 'LOG' ELSE type END AS backup_type,
       backup_start_date, backup_finish_date,
       CAST(backup_size / 1048576.0 AS DECIMAL(18,2)) AS backup_size_mb,
       is_copy_only
FROM BackupHistory
WHERE rn = 1
ORDER BY database_name, backup_type;

-- 4. Databases with no backupset record in msdb (not proof that no external backup exists)
SELECT d.name AS database_name, d.recovery_model_desc
FROM sys.databases AS d
LEFT JOIN msdb.dbo.backupset AS b ON b.database_name = d.name
WHERE d.database_id > 4 AND b.database_name IS NULL
ORDER BY d.name;

/*
A backup history record does not prove the backup file is restorable.
Check external backup platforms and perform restore tests only in a disposable lab.
For FULL recovery model, understand the transaction-log backup schedule.
*/
