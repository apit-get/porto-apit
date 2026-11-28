/*
 DBA Operations Lab | SQL Server
 03_activity_and_performance.sql
 Read-only activity and performance inspection.
*/
-- 1. Current requests
SELECT r.session_id, r.status, r.command, r.cpu_time, r.total_elapsed_time,
       r.logical_reads, r.reads, r.writes, DB_NAME(r.database_id) AS database_name,
       st.text AS sql_text
FROM sys.dm_exec_requests AS r
CROSS APPLY sys.dm_exec_sql_text(r.sql_handle) AS st
WHERE r.session_id <> @@SPID
ORDER BY r.total_elapsed_time DESC;

-- 2. User sessions by status
SELECT status, COUNT(*) AS session_count
FROM sys.dm_exec_sessions
WHERE is_user_process = 1
GROUP BY status
ORDER BY session_count DESC;

-- 3. Top cached statements by total CPU time
SELECT TOP (10) qs.execution_count,
       qs.total_worker_time / 1000 AS total_cpu_ms,
       qs.total_elapsed_time / 1000 AS total_elapsed_ms,
       qs.total_logical_reads,
       DB_NAME(st.dbid) AS database_name,
       LEFT(st.text, 4000) AS query_text
FROM sys.dm_exec_query_stats AS qs
CROSS APPLY sys.dm_exec_sql_text(qs.sql_handle) AS st
ORDER BY qs.total_worker_time DESC;

-- 4. Top wait types (a single wait snapshot is not a diagnosis)
SELECT TOP (15) wait_type, waiting_tasks_count, wait_time_ms, signal_wait_time_ms
FROM sys.dm_os_wait_stats
WHERE wait_type NOT LIKE 'SLEEP%'
ORDER BY wait_time_ms DESC;

/*
DMV access may require VIEW SERVER STATE or, on newer versions,
VIEW SERVER PERFORMANCE STATE. Request minimum read permissions.
Do not grant sysadmin for a monitoring exercise. Correlate repeated samples
with application symptoms before drawing conclusions.
*/
