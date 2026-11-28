#!/usr/bin/env bash
# DBA Operations Lab - Linux host health check
# Read-only: no service stop, configuration changes, or file deletion.
set -u

echo "======================================"
echo " DBA LAB - LINUX HEALTH CHECK"
echo "======================================"
echo "Timestamp : $(date '+%Y-%m-%d %H:%M:%S %Z')"
echo "Hostname  : $(hostname)"
echo "Uptime    : $(uptime -p 2>/dev/null || uptime)"
echo

echo "[CPU / LOAD]"
command -v nproc >/dev/null 2>&1 && echo "CPU cores : $(nproc)"
uptime
echo

echo "[MEMORY]"
if command -v free >/dev/null 2>&1; then free -h; else echo "free command unavailable"; fi
echo

echo "[FILESYSTEM]"
df -hT
echo

echo "[TOP PROCESSES]"
ps -eo pid,comm,%cpu,%mem --sort=-%cpu | head -n 11
echo

echo "[COMMON DATABASE SERVICE UNITS]"
if command -v systemctl >/dev/null 2>&1; then
  for service in mssql-server oracle-xe; do
    if systemctl list-unit-files "${service}.service" --no-legend 2>/dev/null | grep -q "${service}.service"; then
      printf "%s: " "$service"
      systemctl is-active "$service" 2>/dev/null || true
    else
      echo "$service: service unit not found (may be expected)"
    fi
  done
else
  echo "systemctl unavailable; service status not checked"
fi

echo
echo "Health check completed. Correlate metrics with database symptoms."
