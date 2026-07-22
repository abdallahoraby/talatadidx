#!/bin/bash

# ─────────────────────────────────────────────
# threeddx — MySQL Database Dumper
# ─────────────────────────────────────────────

CONTAINER="threeddx_db"
DB_NAME="threeddx"
DB_USER="threeddx"
DB_PASS="threeddx"
DUMP_DIR="./dumps"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
DUMP_FILE="$DUMP_DIR/${DB_NAME}_${TIMESTAMP}.sql"

# Create dumps folder if it doesn't exist
mkdir -p "$DUMP_DIR"

echo "📦 Dumping database '$DB_NAME' from container '$CONTAINER'..."

docker exec "$CONTAINER" \
  mysqldump \
    -u "$DB_USER" \
    -p"$DB_PASS" \
    --single-transaction \
    --routines \
    --triggers \
    --add-drop-table \
    "$DB_NAME" > "$DUMP_FILE"

if [ $? -eq 0 ]; then
  echo "✅ Dump saved to: $DUMP_FILE"
else
  echo "❌ Dump failed. Make sure the container '$CONTAINER' is running."
  exit 1
fi
