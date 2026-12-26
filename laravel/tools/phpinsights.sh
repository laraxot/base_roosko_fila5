#!/usr/bin/env bash
# PHPInsights standalone: installato in laravel/tools/phpinsights/ con il suo composer.json e il suo
# composer.lock, fuori dal composer.json dell'app (le dipendenze di PHPInsights, per esempio
# PHP_CodeSniffer e php-cs-fixer, non devono vincolare quelle del progetto).
#
#   tools/phpinsights.sh <cartelle...> [opzioni di "phpinsights analyse"]
#   tools/phpinsights.sh Modules/Waste/app --min-quality=80 --min-complexity=80 --min-architecture=80 --min-style=80
#   tools/phpinsights.sh analyse Modules/Waste/app --format=json
#   tools/phpinsights.sh --version
#
# Alla prima esecuzione, o quando composer.lock cambia, fa "composer install" dal lock (versione fissata).
# Senza --config-path usa la configurazione del progetto, laravel/phpinsights.php.
# Senza soglie --min-* PHPInsights esce 0 anche con punteggi bassi: nel gate passale sempre.
set -euo pipefail

TOOLS_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
INSTALL_DIR="$TOOLS_DIR/phpinsights"
BIN="$INSTALL_DIR/vendor/bin/phpinsights"
STAMP="$INSTALL_DIR/vendor/composer/installed.json"
CONFIG="$(dirname "$TOOLS_DIR")/phpinsights.php"

if [ ! -x "$BIN" ] || [ ! -f "$STAMP" ] || [ "$INSTALL_DIR/composer.lock" -nt "$STAMP" ]; then
    echo "phpinsights.sh: installo PHPInsights da $INSTALL_DIR/composer.lock" >&2
    # --no-plugins: il plugin di PHP_CodeSniffer non serve (PHPInsights carica gli sniff per classe)
    # e cosi' l'installazione e' la stessa in locale, da root e in CI.
    composer install --working-dir="$INSTALL_DIR" --no-interaction --no-progress --prefer-dist --no-plugins --quiet
    touch "$STAMP"
fi

if [ $# -eq 0 ]; then
    sed -n '2,13p' "${BASH_SOURCE[0]}" | sed 's/^# \{0,1\}//'
    exit 1
fi

case "$1" in
    -V|--version|-h|--help|list|help) exec php "$BIN" "$@" ;;
    analyse|analyze) shift ;;
esac

args=(analyse --no-interaction)
case " $* " in
    *" --config-path"*) ;;
    *) args+=("--config-path=$CONFIG") ;;
esac

exec php "$BIN" "${args[@]}" "$@"
