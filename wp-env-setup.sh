#!/bin/bash

# ═══════════════════════════════════════════════════════════
#   threeddx — Docker Setup with Auto DB Restore
#   + Host-side unzip (fixes container DNS issues)
#   + Auto-activation via WP-CLI
#   + Bind-mount theme for live development
# ═══════════════════════════════════════════════════════════

CONTAINER_DB="threeddx_db"
CONTAINER_APP="threeddx_app"
DB_NAME="threeddx"
DB_USER="threeddx"
DB_PASS="threeddx"
DUMPS_DIR="./dumps"
PLUGINS_DIR="./plugins"
THEMES_DIR="./themes"

# ── Theme development paths ─────────────────────────────────
THEME_SOURCE_DIR="./themes/threeddx"
THEME_ZIP_PATH="./themes/threeddx.zip"
THEME_MOUNT_TARGET="/var/www/html/wp-content/themes/threeddx"

# ── Colors ──────────────────────────────────────────────────
GREEN="\033[0;32m"
YELLOW="\033[1;33m"
RED="\033[0;31m"
CYAN="\033[0;36m"
RESET="\033[0m"

log()    { echo -e "${CYAN}[INFO]${RESET}  $1"; }
ok()     { echo -e "${GREEN}[OK]${RESET}    $1"; }
warn()   { echo -e "${YELLOW}[WARN]${RESET}  $1"; }
error()  { echo -e "${RED}[ERROR]${RESET} $1"; exit 1; }

echo ""
echo -e "${CYAN}═══════════════════════════════════════════════${RESET}"
echo -e "${CYAN}   threeddx — Docker Setup         ${RESET}"
echo -e "${CYAN}═══════════════════════════════════════════════${RESET}"
echo ""

# ── Step 1: Check Docker is running ─────────────────────────
log "Checking Docker..."
if ! docker info > /dev/null 2>&1; then
  error "Docker is not running. Please start Docker Desktop and try again."
fi
ok "Docker is running."

# ── Step 2: Check for existing backup ───────────────────────
log "Scanning '$DUMPS_DIR' for database backups..."

BACKUP_FILE=""
mkdir -p "$DUMPS_DIR"

BACKUP_FILE=$(ls -t "$DUMPS_DIR"/*.sql 2>/dev/null | head -n 1)

if [ -n "$BACKUP_FILE" ]; then
  ok "Backup found: $BACKUP_FILE"
  RESTORE_AFTER_START=true
else
  warn "No backup found in '$DUMPS_DIR'. Starting with a fresh database."
  RESTORE_AFTER_START=false
fi

# ── Step 2b: Prepare local theme for bind-mount ─────────────
log "Setting up theme for live development..."

# If local folder doesn't exist but zip does, extract it first
if [ ! -d "$THEME_SOURCE_DIR" ] && [ -f "$THEME_ZIP_PATH" ]; then
  log "Theme folder not found. Extracting zip to local directory..."
  mkdir -p "$THEMES_DIR"
  TMP_DIR=$(mktemp -d)
  if unzip -q "$THEME_ZIP_PATH" -d "$TMP_DIR" 2>/dev/null; then
    EXTRACTED_DIR=$(find "$TMP_DIR" -maxdepth 1 -type d | grep -v "^$TMP_DIR$" | head -n 1)
    if [ -n "$EXTRACTED_DIR" ]; then
      mv "$EXTRACTED_DIR" "$THEME_SOURCE_DIR"
    else
      mkdir -p "$THEME_SOURCE_DIR"
      mv "$TMP_DIR"/* "$THEME_SOURCE_DIR"/ 2>/dev/null || true
    fi
    rm -rf "$TMP_DIR"
    ok "Theme extracted to: $THEME_SOURCE_DIR"
  else
    warn "Failed to extract $THEME_ZIP_PATH"
    rm -rf "$TMP_DIR"
  fi
fi

# If we now have a local theme folder, create the Docker override
if [ -d "$THEME_SOURCE_DIR" ]; then
  ok "Local theme ready: $THEME_SOURCE_DIR"

  # Detect WordPress service name from docker-compose.yml
  WP_SERVICE="wordpress"
  if [ -f "docker-compose.yml" ]; then
    DETECTED=$(grep -B1 "image:.*wordpress" docker-compose.yml 2>/dev/null | grep -E "^[a-zA-Z0-9_-]+:" | head -n 1 | sed 's/://g' | tr -d '[:space:]')
    [ -n "$DETECTED" ] && WP_SERVICE="$DETECTED"
  fi

  OVERRIDE_FILE="docker-compose.override.yml"
  if [ ! -f "$OVERRIDE_FILE" ]; then
    cat > "$OVERRIDE_FILE" <<EOF
services:
  ${WP_SERVICE}:
    volumes:
      - ${THEME_SOURCE_DIR}:${THEME_MOUNT_TARGET}
EOF
    ok "Created $OVERRIDE_FILE (service: $WP_SERVICE)."
    log "Container will be recreated with bind-mount on next start."
  else
    warn "$OVERRIDE_FILE already exists."
    warn "Ensure it contains: ${THEME_SOURCE_DIR}:${THEME_MOUNT_TARGET}"
  fi
else
  warn "No local theme found at '$THEME_SOURCE_DIR'."
  warn "Place your theme files there (or add a .zip) to enable live editing."
fi

# ── Step 3: Start Docker containers ─────────────────────────
log "Starting Docker containers..."
docker-compose up -d

if [ $? -ne 0 ]; then
  error "Failed to start Docker containers. Check your docker-compose.yml."
fi
ok "Containers started."

# ── Step 4: Wait for DB to be healthy ───────────────────────
log "Waiting for database to be ready..."
RETRIES=20
until docker exec "$CONTAINER_DB" mysqladmin ping -u root -prootpassword --silent > /dev/null 2>&1; do
  RETRIES=$((RETRIES - 1))
  if [ "$RETRIES" -le 0 ]; then
    error "Database did not become healthy in time. Run 'docker-compose logs db' for details."
  fi
  echo -ne "  ⏳ Still waiting... ($RETRIES retries left)\r"
  sleep 3
done
echo ""
ok "Database is ready."

# ── Step 5: Restore backup if found ─────────────────────────
if [ "$RESTORE_AFTER_START" = true ]; then
  log "Restoring database from: $BACKUP_FILE ..."

  docker exec -i "$CONTAINER_DB" \
    env MYSQL_PWD="$DB_PASS" mysql -u "$DB_USER" "$DB_NAME" < "$BACKUP_FILE"

  if [ $? -eq 0 ]; then
    ok "Database restored successfully from '$BACKUP_FILE'."
  else
    warn "Restore encountered an issue. The database may already have data."
    warn "To force a clean restore: run 'docker-compose down -v' then re-run this script."
  fi
else
  log "Skipping restore — WordPress will set up a fresh database on first visit."
fi

# ── Helper: extract ZIP on HOST, copy folder to container ─────
_install_from_zip() {
  local ZIP_PATH="$1"
  local CONTAINER_TARGET="$2"
  local TMP_DIR
  TMP_DIR=$(mktemp -d)
  local ITEM_NAME

  if ! unzip -q "$ZIP_PATH" -d "$TMP_DIR" 2>/dev/null; then
    warn "  ✗ Failed to extract $(basename "$ZIP_PATH") on host"
    rm -rf "$TMP_DIR"
    return 1
  fi

  ITEM_NAME=$(ls -1 "$TMP_DIR" | head -n 1)

  if [ -z "$ITEM_NAME" ]; then
    rm -rf "$TMP_DIR"
    return 1
  fi

  if ! docker cp "$TMP_DIR/$ITEM_NAME" "$CONTAINER_APP:$CONTAINER_TARGET/" 2>/dev/null; then
    warn "  ✗ docker cp failed for $ITEM_NAME"
    rm -rf "$TMP_DIR"
    return 1
  fi

  docker exec "$CONTAINER_APP" chown -R www-data:www-data "$CONTAINER_TARGET/$ITEM_NAME" > /dev/null 2>&1

  rm -rf "$TMP_DIR"
  echo "$ITEM_NAME"
}

# ── Helper: ensure WP-CLI is available in container ───────────
_ensure_wp_cli() {
  if docker exec "$CONTAINER_APP" which wp > /dev/null 2>&1; then
    return 0
  fi

  log "WP-CLI not found. Downloading on host and installing into container..."
  if ! curl -fsL -o wp-cli.phar https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar; then
    warn "Failed to download WP-CLI on host. Skipping activation."
    return 1
  fi

  chmod +x wp-cli.phar
  docker cp wp-cli.phar "$CONTAINER_APP:/usr/local/bin/wp" > /dev/null 2>&1
  docker exec "$CONTAINER_APP" chmod +x /usr/local/bin/wp
  rm -f wp-cli.phar

  if docker exec "$CONTAINER_APP" which wp > /dev/null 2>&1; then
    ok "WP-CLI installed in container."
    return 0
  else
    warn "WP-CLI installation failed. Skipping activation."
    return 1
  fi
}

# ── Arrays to track what was installed ──────────────────────
INSTALLED_PLUGINS=()

# ── Step 6: Install Plugins from .zip files ──────────────────
log "Scanning '$PLUGINS_DIR' for plugin .zip files..."

PLUGIN_COUNT=0
mkdir -p "$PLUGINS_DIR"

shopt -s nullglob
PLUGIN_ZIPS=("$PLUGINS_DIR"/*.zip)
shopt -u nullglob

if [ "${#PLUGIN_ZIPS[@]}" -eq 0 ]; then
  warn "No .zip files found in '$PLUGINS_DIR'. Add plugin zips there to auto-install."
else
  for ZIP in "${PLUGIN_ZIPS[@]}"; do
    PLUGIN_NAME=$(basename "$ZIP" .zip)
    log "Installing plugin: $PLUGIN_NAME"

    PLUGIN_DIR=$(_install_from_zip "$ZIP" "/var/www/html/wp-content/plugins")
    if [ -n "$PLUGIN_DIR" ]; then
      ok "Plugin installed: $PLUGIN_DIR"
      INSTALLED_PLUGINS+=("$PLUGIN_DIR")
      PLUGIN_COUNT=$((PLUGIN_COUNT + 1))
    else
      warn "Failed to install plugin: $PLUGIN_NAME"
    fi
  done
fi

# ── Step 7: Activate Plugins ────────────────────────────────
if [ "$PLUGIN_COUNT" -gt 0 ]; then
  if _ensure_wp_cli; then
    log "Activating plugins..."
    for P in "${INSTALLED_PLUGINS[@]}"; do
      if docker exec "$CONTAINER_APP" wp plugin activate "$P" --allow-root --path=/var/www/html --quiet 2>/dev/null; then
        ok "Plugin activated: $P"
      else
        warn "Failed to activate plugin: $P"
      fi
    done
  fi
fi

# ── Step 8: Activate Bind-Mounted Theme ─────────────────────
if [ -d "$THEME_SOURCE_DIR" ]; then
  if _ensure_wp_cli; then
    log "Activating theme..."
    if docker exec "$CONTAINER_APP" wp theme activate "threeddx" --allow-root --path=/var/www/html --quiet 2>/dev/null; then
      ok "Theme activated: threeddx"
    else
      warn "Theme activation failed (WordPress may need initial setup first)."
    fi
  fi
fi

# ── Done ─────────────────────────────────────────────────────
echo ""
echo -e "${GREEN}═══════════════════════════════════════════════${RESET}"
echo -e "${GREEN}   ✅ Setup complete!                          ${RESET}"
echo -e "${GREEN}   🌐 Open: http://localhost:8080              ${RESET}"
if [ -d "$THEME_SOURCE_DIR" ]; then
echo -e "${GREEN}   🎨 Theme bind-mounted: ${THEME_SOURCE_DIR}  ${RESET}"
fi
echo -e "${GREEN}   🔌 Plugins installed: $PLUGIN_COUNT         ${RESET}"
echo -e "${GREEN}═══════════════════════════════════════════════${RESET}"
echo ""
