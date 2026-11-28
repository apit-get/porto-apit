/*
 DBA Operations Lab | Oracle
 01_instance_and_tablespace.sql
 Read-only checks; concepts compatible with Oracle 19c and similar releases.
*/
-- 1. Database identity and open mode
SELECT name, db_unique_name, open_mode, database_role FROM v$database;

-- 2. Instance status
SELECT instance_name, host_name, version, status, database_status, startup_time
FROM v$instance;

-- 3. Tablespace allocation and free space (DBA_* view access required)
SELECT df.tablespace_name,
       ROUND(df.total_mb, 2) AS total_mb,
       ROUND(NVL(fs.free_mb, 0), 2) AS free_mb,
       ROUND(df.total_mb - NVL(fs.free_mb, 0), 2) AS used_mb,
       ROUND(CASE WHEN df.total_mb > 0
         THEN (df.total_mb - NVL(fs.free_mb, 0)) / df.total_mb * 100
         ELSE 0 END, 2) AS used_pct
FROM
 (SELECT tablespace_name, SUM(bytes)/1024/1024 AS total_mb
  FROM dba_data_files GROUP BY tablespace_name) df
LEFT JOIN
 (SELECT tablespace_name, SUM(bytes)/1024/1024 AS free_mb
  FROM dba_free_space GROUP BY tablespace_name) fs
ON df.tablespace_name = fs.tablespace_name
ORDER BY used_pct DESC;

-- 4. Datafile size and autoextend setting
SELECT tablespace_name, file_name, status,
       ROUND(bytes/1024/1024, 2) AS size_mb,
       autoextensible, ROUND(maxbytes/1024/1024, 2) AS max_size_mb
FROM dba_data_files
ORDER BY tablespace_name, file_name;

-- 5. User session count
SELECT status, COUNT(*) AS session_count
FROM v$session
WHERE type = 'USER'
GROUP BY status
ORDER BY status;

-- 6. Invalid objects
SELECT owner, object_type, COUNT(*) AS invalid_count
FROM dba_objects
WHERE status = 'INVALID'
GROUP BY owner, object_type
ORDER BY owner, object_type;

/*
V$ and DBA_* views require appropriate catalog privileges.
ORA-00942 / ORA-01031 may indicate missing view access.
Do not grant DBA or SELECT ANY DICTIONARY broadly. For schema-only practice,
start with USER_TABLES and USER_OBJECTS.
*/
