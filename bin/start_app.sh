#!/usr/bin/env bash
set -Eeuo pipefail

APP_DIR="/var/www/html"
SEED_IMAGES_DIR="/opt/divingems/seed-images"

MIGRATE_ONLY="false"

if [ "${1:-}" = "--migrate-only" ]; then
    MIGRATE_ONLY="true"
fi

log() {
    printf '[start_app] %s\n' "$*"
}

fail() {
    printf '[start_app] ERROR: %s\n' "$*" >&2
    exit 1
}

trap 'fail "Startup failed unexpectedly on line ${LINENO}."' ERR

cd "${APP_DIR}"

# Environment variables are injected by Docker Stack env_file.
log "Using environment variables injected by Docker Stack."

export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"

# Validate required environment variables.
for required_var in APP_ENV DB_CONNECTION DB_HOST DB_DATABASE DB_USERNAME; do
    if [ -z "${!required_var:-}" ]; then
        fail "Required environment variable ${required_var} is missing."
    fi
done

# Validate APP_KEY for AES-256-CBC.
if ! php -r '
    $key = trim((string) getenv("APP_KEY"));

    if ($key === "") {
        fwrite(STDERR, "APP_KEY is empty.\n");
        exit(1);
    }

    if (!str_starts_with($key, "base64:")) {
        fwrite(STDERR, "APP_KEY must use base64 encoding.\n");
        exit(1);
    }

    $raw = base64_decode(substr($key, 7), true);

    if ($raw === false || strlen($raw) !== 32) {
        fwrite(STDERR, "APP_KEY must decode to exactly 32 bytes for AES-256-CBC.\n");
        exit(1);
    }

    if (strlen(count_chars($raw, 3)) <= 2) {
        fwrite(STDERR, "APP_KEY appears to be a placeholder or weak key.\n");
        exit(1);
    }
'; then
    fail "Invalid APP_KEY for AES-256-CBC. Generate a key using php artisan key:generate --show."
fi

log "APP_KEY validation passed for AES-256-CBC."

# Validate Laravel writable directories.
CORE_REQUIRED_DIRS=(
    "${APP_DIR}/storage"
    "${APP_DIR}/bootstrap/cache"
)

for dir in "${CORE_REQUIRED_DIRS[@]}"; do
    [ -d "${dir}" ] || mkdir -p "${dir}"
    [ -w "${dir}" ] || fail "Directory is not writable: ${dir}"
done

# Create Laravel storage directories.
mkdir -p \
    "${APP_DIR}/storage/app/private" \
    "${APP_DIR}/storage/app/public" \
    "${APP_DIR}/storage/framework/cache/data" \
    "${APP_DIR}/storage/framework/sessions" \
    "${APP_DIR}/storage/framework/testing" \
    "${APP_DIR}/storage/framework/views" \
    "${APP_DIR}/storage/logs"

# Migration-only mode.
if [ "${MIGRATE_ONLY}" = "true" ]; then

    case "${RUN_MIGRATIONS:-false}" in
        true|1)
            log "Running database migrations..."
            php artisan migrate --force --no-interaction
            log "Database migrations completed."
            ;;
        *)
            fail "Migration-only mode requires RUN_MIGRATIONS=true."
            ;;
    esac

    exit 0
fi

# Normal application startup.
case "${RUN_MIGRATIONS:-false}" in
    true|1)
        log "Running database migrations..."
        php artisan migrate --force --no-interaction
        log "Database migrations completed."
        ;;
    *)
        log "Automatic migrations are disabled."
        ;;
esac

# Prepare web writable directories.
mkdir -p \
    "${APP_DIR}/public/images" \
    "${APP_DIR}/public/images/uploads" \
    "${APP_DIR}/public/images/categories" \
    "${APP_DIR}/public/images/hero" \
    "${APP_DIR}/public/images/about" \
    "${APP_DIR}/public/images/themes" \
    "${APP_DIR}/public/images/products" \
    /var/run/apache2 \
    /var/lock/apache2

for dir in \
    "${APP_DIR}/public/images" \
    /var/run/apache2 \
    /var/lock/apache2; do

    [ -w "${dir}" ] || fail "Directory is not writable: ${dir}"

done

# Restore seed images without overwriting existing files.
if [ -d "${SEED_IMAGES_DIR}" ]; then
    log "Restoring seed images..."
    cp -rn "${SEED_IMAGES_DIR}/." "${APP_DIR}/public/images/"
else
    log "Seed images directory not found; skipping image restoration."
fi

# Run product catalog seeder automatically.
log "Creating production catalog prerequisites..."
php artisan db:seed \
    --class=ProductionCatalogPrerequisitesSeeder \
    --force \
    --no-interaction || log "ProductionCatalogPrerequisitesSeeder skipped or already seeded."

log "Running Official30ProductCatalogSeeder..."
php artisan db:seed \
    --class=Official30ProductCatalogSeeder \
    --force \
    --no-interaction || log "Official30ProductCatalogSeeder skipped or already seeded."

# Run HomepageDesignerSeeder so homepage sections (Hero, Categories, etc.) are populated.
log "Running HomepageDesignerSeeder..."
php artisan db:seed \
    --class=HomepageDesignerSeeder \
    --force \
    --no-interaction || log "HomepageDesignerSeeder skipped or warning."

# Sync local journal articles and categories to production.
log "Running LocalArticlesSyncSeeder..."
php artisan db:seed \
    --class=LocalArticlesSyncSeeder \
    --force \
    --no-interaction || log "LocalArticlesSyncSeeder skipped or warning."

# Run DatabaseSeeder for client demo data (non-fatal if already seeded).
log "Running DatabaseSeeder for client demo data..."
php artisan db:seed \
    --class=DatabaseSeeder \
    --force \
    --no-interaction || log "DatabaseSeeder already seeded; continuing startup."

# Laravel cache preparation.
log "Clearing route cache..."
php artisan route:clear --no-interaction

log "Building configuration cache..."
php artisan config:cache --no-interaction

log "Building view cache..."
php artisan view:cache --no-interaction

# Remove stale Apache PID files.
rm -f /var/run/apache2/*.pid

log "Starting Apache..."

exec apache2-foreground
