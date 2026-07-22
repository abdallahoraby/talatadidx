#!/bin/bash

# ──────────────────────────────────────────────
# threeddx — MySQL Database Restore
# ──────────────────────────────────────────────

CONTAINER="threeddx_db"
DB_NAME="threeddx"
DB_USER="threeddx"
DB_PASS="threeddx"
DUMP_FILE="$1"

# Validate argument
if [ -z "$DUMP_FILE" ]; then
  echo "Usage: ./db-restore.sh ./dumps/<filename>.sql"
  exit 1
fi

if [ ! -f "$DUMP_FILE" ]; then
  echo "❌ File not found: $DUMP_FILE"
  exit 1
fi

echo "♻️  Restoring '$DB_NAME' from: $DUMP_FILE"

docker exec -i "$CONTAINER" \
  mysql \
    -u "$DB_USER" \
    -p"$DB_PASS" \
    "$DB_NAME" < "$DUMP_FILE"

if [ $? -eq 0 ]; then
  echo "✅ Database restored successfully."
else
  echo "❌ Restore failed. Make sure the container '$CONTAINER' is running."
  exit 1
fi
