#!/bin/bash

# Database backup script
BACKUP_DIR="/backups"
DATE=$(date +"%Y%m%d_%H%M%S")
DB_NAME=${DB_DATABASE:-voya_voice}
DB_USER=${DB_USERNAME:-postgres}
DB_HOST=${DB_HOST:-postgres}

echo "Starting backup of database ${DB_NAME}..."

# Create backup
pg_dump -h ${DB_HOST} -U ${DB_USER} ${DB_NAME} > ${BACKUP_DIR}/db_backup_${DATE}.sql

if [ $? -eq 0 ]; then
    echo "Database backup completed successfully: db_backup_${DATE}.sql"
    
    # Keep only last 7 days of backups
    find ${BACKUP_DIR} -name "db_backup_*.sql" -mtime +7 -delete
    echo "Old backups cleaned up"
else
    echo "Database backup failed"
    exit 1
fi