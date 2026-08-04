# threeddx — WordPress Local & Deployment Setup

## Prerequisites
- Docker Desktop installed: https://www.docker.com/products/docker-desktop/
- Docker Compose (included with Docker Desktop)

---

## Quick Start

Instead of running `docker-compose up -d` manually, use the all-in-one setup script:

```bash
chmod +x setup.sh
./setup.sh
```

This single script will:
1. Verify Docker is running
2. Scan `./dumps/` for the latest `.sql` backup
3. Start all containers via `docker-compose`
4. Wait for the database to be healthy
5. Auto-restore the backup if one was found — or start fresh if not

### Open WordPress in your browser
```
http://localhost:8080
```

### Complete the WordPress installation wizard (fresh install only)
- Site title, admin username, password, and email

---

## Useful Commands

| Command | Description |
|---|---|
| `docker-compose up -d` | Start all services in background |
| `docker-compose down` | Stop all services |
| `docker-compose down -v` | Stop and delete all data (volumes) |
| `docker-compose logs -f` | Follow live logs |
| `docker-compose ps` | Check running containers |
| `docker-compose restart wordpress` | Restart only WordPress |

---

## Plugins & Themes

Drop your plugin/theme folders into the respective directories **before** running `setup.sh` and they will be automatically copied into the WordPress container on startup.

### 🔌 Installing Plugins

1. Download a plugin `.zip` from https://wordpress.org/plugins/
2. Unzip it into `./plugins/`:
   ```
   plugins/
   └── contact-form-7/
       └── wp-contact-form-7.php
   ```
3. Run `./setup.sh` — the plugin will be copied automatically.
4. Activate it via **WordPress Admin → Plugins**.

Or activate via WP-CLI:
```bash
docker exec threeddx_app wp plugin activate contact-form-7 --allow-root
```

---

### 🎨 Installing Themes

1. Download a theme `.zip` from https://wordpress.org/themes/
2. Unzip it into `./themes/`:
   ```
   themes/
   └── astra/
       ├── style.css
       └── index.php
   ```
3. Run `./setup.sh` — the theme will be copied automatically.
4. Activate it via **WordPress Admin → Appearance → Themes**.

Or activate via WP-CLI:
```bash
docker exec threeddx_app wp theme activate astra --allow-root
```

---

### 📦 Create a Dump (local)

Make the script executable (first time only):
```bash
chmod +x db-dump.sh
```

Run the dump:
```bash
./db-dump.sh
```

This saves a timestamped `.sql` file inside the `./dumps/` folder:
```
dumps/threeddx_20250513_120000.sql
```

The dump includes all tables, triggers, and routines and uses `--single-transaction` to avoid locking the DB while WordPress is running.

---

### ♻️ Restore a Dump (manually)

Make the script executable (first time only):
```bash
chmod +x db-restore.sh
```

Run the restore, passing your dump file as an argument:
```bash
./db-restore.sh ./dumps/threeddx_20250513_120000.sql
```

> Use this to force-restore on an existing running container (e.g. overwrite data on a staging/production server).

---

### 🚀 Auto-Import on Deployment (first boot)

The `docker-compose.yml` mounts the `./dumps/` folder into MySQL's init directory:
```yaml
- ./dumps:/docker-entrypoint-initdb.d:ro
```

MySQL automatically imports any `.sql` file found there **on first boot**, but only when the database volume is empty (i.e. a fresh deployment).

**Deployment steps:**
1. Copy your dump file into `./dumps/`
2. Run `docker-compose up -d`
3. MySQL auto-imports the dump — no manual restore needed ✅

> ⚠️ The auto-import is skipped if the volume already has data. Use `db-restore.sh` for existing containers.

---

## Project File Structure

```
threeddx/
├── docker-compose.yml       # Main Docker services config
├── Dockerfile               # Custom WordPress image (optional)
├── setup.sh                 # ⭐ All-in-one setup: start + auto-restore
├── db-dump.sh               # Script to export the database
├── db-restore.sh            # Script to import a database dump
├── dumps/                   # Dump files stored here
│   └── threeddx_YYYYMMDD_HHMMSS.sql
└── README.md                # This file
```

---

## Accessing the Database

Connect to MySQL directly:
```bash
docker exec -it threeddx_db mysql -u threeddx -pthreeddx threeddx
```

Or use a GUI tool (e.g. TablePlus, DBeaver) with:
- Host: `127.0.0.1`
- Port: `3306`
- User: `threeddx`
- Password: `threeddx`
- Database: `threeddx`

---

## Using the Custom Dockerfile (Optional)

If you want to build from the custom `Dockerfile` instead of the plain image,
update `docker-compose.yml` — replace the `wordpress` service's `image:` line with:

```yaml
  wordpress:
    build: .          # <-- use this
    # image: wordpress:latest   # <-- comment this out
```

Then rebuild:
```bash
docker-compose up -d --build
```

---

## Credentials (change before going to production!)

| Setting | Value |
|---|---|
| MySQL Root Password | `rootpassword` |
| MySQL User | `threeddx` |
| MySQL Password | `threeddx` |
| MySQL Database | `threeddx` |
| WordPress URL | http://localhost:8080/wp-admin |
| WP User | threeddx |
| WP Password | threeddx |

---

## Data Persistence

All data is stored in named Docker volumes:
- `flairstech_db_data` — MySQL database files
- `flairstech_wordpress_data` — WordPress core, plugins, themes, uploads

Data survives container restarts. Use `docker-compose down -v` only when you want a clean slate.
