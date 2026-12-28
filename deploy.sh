#!/usr/bin/env bash
# Rilascio di Roosko sul server. Uso (dalla radice del progetto, utente del web server o con sudo):
#
#   ./deploy.sh                # rilascio completo
#   BUILD_ASSETS=1 ./deploy.sh # ricompila anche gli asset Vite (serve Node 20+; di norma no: sono versionati)
#   SKIP_BACKUP=1 ./deploy.sh  # senza backup del database (sconsigliato)
#
# Passi: manutenzione -> backup DB -> dipendenze -> link degli asset -> migrazioni -> cache -> riavvio code -> controlli.
# Se un passo fallisce l'app RESTA in manutenzione: si guarda l'errore, si corregge e si rilancia;
# `php artisan up` a mano solo se si e' sicuri che il database e il codice sono coerenti.
set -euo pipefail

ROOT="$(cd "$(dirname "$0")" && pwd)"
APP="$ROOT/laravel"
ASSET_DIRS="${ASSET_DIRS:-Modules/Geo Modules/Roosko Themes/TwentyOne}"
cd "$APP"

step() { printf '\n==> %s\n' "$*"; }

# Cartelle scrivibili che git non porta (il .gitignore esclude ogni `cache/`): senza bootstrap/cache
# il `package:discover` di composer si ferma alla prima installazione.
mkdir -p bootstrap/cache storage/logs storage/framework/cache/data storage/framework/sessions \
    storage/framework/views storage/framework/testing storage/app/private storage/app/public

if [ ! -f .env ]; then
    echo "deploy: manca laravel/.env (copiarlo da laravel/.env.production.example e compilarlo)" >&2
    exit 1
fi

# Configurazione del tenant: il modulo Tenant cerca config/<dominio rovesciato> (roosko.esempio.it ->
# config/it/esempio/roosko) e, se non la trova, ricade su config/localhost, che NON e' quella di Roosko
# (fuso orario, notifiche, SPA, connessione dei reset password). In produzione il dominio vero si collega
# con un link relativo alla configurazione versionata, TENANT_CONFIG (default local/roosko).
TENANT_CONFIG="${TENANT_CONFIG:-local/roosko}"
APP_HOST="$({ grep -E '^APP_URL=' .env || true; } | tail -n1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//' -e 's#^[a-z]*://##' -e 's#[:/].*$##' -e 's/^www\.//')"
if [ -n "$APP_HOST" ] && [ -d "config/$TENANT_CONFIG" ]; then
    TENANT_PATH="$(echo "$APP_HOST" | tr "A-Z" "a-z" | tr '.' '\n' | tac | paste -sd/ -)"
    if [ "$TENANT_PATH" != "$TENANT_CONFIG" ] && [ ! -e "config/$TENANT_PATH" ]; then
        UP="$(echo "$TENANT_PATH" | awk -F/ '{ s=""; for (i = 1; i < NF; i++) s = s "../"; print s }')"
        mkdir -p "config/$(dirname "$TENANT_PATH")"
        ln -s "$UP$TENANT_CONFIG" "config/$TENANT_PATH"
        echo "tenant: config/$TENANT_PATH -> $UP$TENANT_CONFIG"
    fi
fi

# Fino alle migrazioni la cache sta in memoria: con CACHE_STORE=database su un database nuovo la tabella
# `cache` non esiste ancora e gia' il boot (structure caching di laravel-data) si fermerebbe.
# Una variabile d'ambiente vince sul .env; si toglie prima di ricostruire le cache.
export CACHE_STORE=array

# Alla prima installazione vendor/ non c'e' ancora: niente artisan prima di composer.
FIRST_INSTALL=0
[ -f vendor/autoload.php ] || FIRST_INSTALL=1

step "Manutenzione"
if [ "$FIRST_INSTALL" = "0" ]; then
    php artisan down --retry=60 --refresh=15 || true
else
    echo "prima installazione: vendor/ assente, la manutenzione parte dopo le dipendenze"
fi

if [ "${SKIP_BACKUP:-0}" != "1" ]; then
    step "Backup del database"
    "$ROOT/deploy/backup-db.sh"
fi

step "Dipendenze PHP"
export COMPOSER_ALLOW_SUPERUSER=1
if [ -f composer.lock ]; then
    lock_before="$(sha256sum composer.lock)"
    cp composer.lock storage/composer.lock.versioned
    composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
    # Con vendor/ vuota il merge-plugin, appena installato, lancia un `composer update` interno: riscrive il lock e
    # porta versioni mai provate dalla CI. Si rimette il lock versionato e si reinstalla da quello (#37).
    if [ "$(sha256sum composer.lock)" != "$lock_before" ]; then
        cp storage/composer.lock.versioned composer.lock
        composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
    fi
    rm -f storage/composer.lock.versioned
else
    # Senza composer.lock la risoluzione avviene qui (vedi README): il secondo giro applica il merge-plugin.
    composer install --no-dev --prefer-dist --no-interaction --no-scripts
    composer update --no-dev --prefer-dist --optimize-autoloader --no-interaction
fi

# APP_KEY: si genera una sola volta, alla prima installazione (cifra la password del certificato RENTRI).
# Una chiave gia' presente non si tocca mai: per ruotarla vedi il runbook (APP_PREVIOUS_KEYS).
if ! grep -qE '^APP_KEY=.+' .env; then
    step "Chiave dell'applicazione (prima installazione)"
    php artisan key:generate --force --no-interaction
fi

if [ "$FIRST_INSTALL" = "1" ]; then
    step "Manutenzione"
    php artisan down --retry=60 --refresh=15 || true
fi

# Gli asset compilati sono nel repository, nella cartella public/ di ogni modulo e tema. La document root
# li vede con symlink RELATIVI, che restano validi ovunque stia il progetto:
#   public_html/assets/<modulo> -> ../../laravel/Modules/<Modulo>/public
#   public_html/themes/<Tema>   -> ../../laravel/Themes/<Tema>/public
# Nessuna copia in public_html. I comandi sono idempotenti: un link gia' giusto resta com'e'.
step "Link degli asset di moduli e temi"
php artisan xot:module-link
php artisan xot:theme-link

if [ "${BUILD_ASSETS:-0}" = "1" ]; then
    step "Ricompilazione degli asset (Vite): $ASSET_DIRS"
    for dir in $ASSET_DIRS; do
        [ -f "$dir/package.json" ] || continue
        ( cd "$dir" && { [ -f package-lock.json ] && npm ci --no-audit --no-fund || npm install --no-audit --no-fund; } && npm run build )
    done
fi

step "Migrazioni"
php artisan migrate --force --no-interaction

unset CACHE_STORE

step "Cache di configurazione, route, viste ed eventi"
# Non `cache:clear`: svuoterebbe la cache applicativa, compreso il battito dello scheduler che
# roosko:production-check legge alla fine (falso «scheduler mai eseguito» a ogni rilascio).
php artisan optimize:clear --except=cache
php artisan permission:cache-reset
php artisan optimize
php artisan filament:optimize

step "Riavvio dei worker delle code (ripartono con il codice nuovo)"
php artisan queue:restart

step "Permessi delle cartelle scrivibili"
chmod -R ug+rwX storage bootstrap/cache

step "Fuori manutenzione"
php artisan up

step "Controlli di produzione"
php artisan roosko:production-check

echo "DEPLOY_SUCCESS"
