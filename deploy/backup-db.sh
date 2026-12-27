#!/usr/bin/env bash
# Backup dei due database MySQL/MariaDB di Roosko in laravel/storage/backups (30 giorni).
# Legge DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD e le varianti *_USER da laravel/.env.
#
# Ogni giro scrive UN archivio, roosko-<data>.zip, con i due dump nel formato di spatie/laravel-backup:
#   db-dumps/<driver>-<database>.sql.gz         (applicazione)
#   db-dumps/<driver>-<database_utenti>.sql.gz  (modulo User: utenti, ruoli, permessi)
# cosi' `php artisan database:restore` lo verifica per intero (gzip, istruzioni, tabelle) prima di scrivere.
# Ripristino a mano, se serve: unzip -p <archivio>.zip db-dumps/<driver>-<db>.sql.gz | gunzip | mysql ... <db>
# Procedura completa e prova di ripristino: laravel/Modules/Roosko/docs/operations/production-runbook.md
#
# Il registro di carico e scarico e le trasmissioni RENTRI sono dati legali: tenere anche una copia
# fuori dal server (es. rsync notturno di storage/backups verso un altro host).
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
ENV_FILE="$ROOT/laravel/.env"
DEST="${BACKUP_DIR:-$ROOT/laravel/storage/backups}"
KEEP_DAYS="${BACKUP_KEEP_DAYS:-30}"

env_value() { { grep -E "^$1=" "$ENV_FILE" || true; } | tail -n1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//'; }

DRIVER="$(env_value DB_CONNECTION)"
if [ "$DRIVER" != "mysql" ] && [ "$DRIVER" != "mariadb" ]; then
    echo "backup-db: DB_CONNECTION=$DRIVER, backup previsto solo per mysql/mariadb" >&2
    exit 0
fi

# I dump contengono hash delle password e dati legali: leggibili solo dall'utente che li scrive.
umask 077
mkdir -p "$DEST"
chmod 700 "$DEST"
STAMP="$(date +%Y%m%d-%H%M%S)"
WORK="$(mktemp -d "$DEST/.tmp-$STAMP-XXXXXX")"
trap 'rm -f "$WORK"/db-dumps/*.sql.gz; rmdir "$WORK/db-dumps" "$WORK" 2>/dev/null || true' EXIT
mkdir -p "$WORK/db-dumps"

# MariaDB >= 10.11.8 apre il dump con `/*M!999999\- enable the sandbox mode */`: un comando del client
# (backslash) che il client mysql di MySQL non conosce e che la verifica di `database:restore` rifiuta
# come ogni comando client. Il dump e' nostro e il ripristino verificato rifiuta comunque i comandi client:
# la riga si toglie, solo se e' la prima e solo quella.
SANDBOX_LINE='1{/^\/\*M!999999\\- enable the sandbox mode \*\/ *$/d;}'

dump() {
    local database="$1" user="$2" password="$3" file="$WORK/db-dumps/$DRIVER-$1.sql.gz"
    MYSQL_PWD="$password" mysqldump \
        --host="$(env_value DB_HOST)" --port="${DB_PORT_OVERRIDE:-$(env_value DB_PORT)}" --user="$user" \
        --single-transaction --routines --triggers --hex-blob \
        "$database" | sed -e "$SANDBOX_LINE" | gzip > "$file"
    gzip -t "$file"
}

dump "$(env_value DB_DATABASE)" "$(env_value DB_USERNAME)" "$(env_value DB_PASSWORD)"
USER_DB="$(env_value DB_DATABASE_USER)"
USER_NAME="$(env_value DB_USERNAME_USER)"
USER_PASSWORD="$(env_value DB_PASSWORD_USER)"
dump "${USER_DB:-roosko_user}" "${USER_NAME:-$(env_value DB_USERNAME)}" "${USER_PASSWORD:-$(env_value DB_PASSWORD)}"

# Archivio zip con l'estensione PHP zip (requisito del server): i dump sono gia' compressi, si salvano cosi'.
ARCHIVE="$DEST/roosko-$STAMP.zip"
php -r '
    [$archive, $dir] = [$argv[1], $argv[2]];
    $zip = new ZipArchive();
    if ($zip->open($archive, ZipArchive::CREATE | ZipArchive::EXCL) !== true) { fwrite(STDERR, "backup-db: archivio non creato\n"); exit(1); }
    foreach (glob($dir."/db-dumps/*.sql.gz") as $file) {
        $entry = "db-dumps/".basename($file);
        $zip->addFile($file, $entry);
        $zip->setCompressionName($entry, ZipArchive::CM_STORE);
    }
    exit($zip->close() ? 0 : 1);
' "$ARCHIVE" "$WORK"
echo "backup-db: $ARCHIVE"

find "$DEST" -maxdepth 1 \( -name 'roosko-*.zip' -o -name '*.sql.gz' \) -mtime +"$KEEP_DAYS" -delete
