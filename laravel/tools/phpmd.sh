#!/usr/bin/env bash
# PHPMD standalone (PHAR ufficiale), fuori dal composer.json dell'app.
#
#   tools/phpmd.sh <percorsi...> [opzioni di "phpmd analyze"]
#   tools/phpmd.sh Modules/Waste/app Modules/Rentri/app
#   tools/phpmd.sh Modules/Waste/app --format=json
#   tools/phpmd.sh --version
#
# Alla prima esecuzione scarica la release fissata da GitHub e ne verifica lo SHA-256: un file
# diverso (download corrotto, versione cambiata a mano) viene rifiutato e riscaricato.
# Senza --ruleset usa il ruleset del progetto, laravel/phpmd.ruleset.xml.
# Exit di PHPMD 3: 0 pulito, 2 violazioni, 1 errore di esecuzione.
set -euo pipefail

PHPMD_VERSION=3.0.0
# sha256 di https://github.com/phpmd/phpmd/releases/download/3.0.0/phpmd.phar, identico alla copia su
# phpmd.org/static/3.0.0/phpmd.phar; firma GPG (phpmd.phar.asc) verificata con la chiave
# E7A745102ECC980F7338B3079093F8B32E4815AA "PHPMD (PHP Mess Detector) <pgp@phpmd.org>".
PHPMD_SHA256=0d6ba223b7bf41119e02e1ef23faac3cb93e5f0fc6d06ea42211873edf6a8236
PHPMD_URL="https://github.com/phpmd/phpmd/releases/download/${PHPMD_VERSION}/phpmd.phar"

TOOLS_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PHAR="$TOOLS_DIR/phpmd.phar"
RULESET="$(dirname "$TOOLS_DIR")/phpmd.ruleset.xml"

phar_ok() { [ -f "$PHAR" ] && echo "$PHPMD_SHA256  $PHAR" | sha256sum --check --status; }

if ! phar_ok; then
    echo "phpmd.sh: scarico PHPMD $PHPMD_VERSION in $PHAR" >&2
    tmp="$(mktemp "$TOOLS_DIR/.phpmd.XXXXXX")"
    trap 'rm -f "$tmp"' EXIT
    curl -fsSL --retry 3 -o "$tmp" "$PHPMD_URL"
    if ! echo "$PHPMD_SHA256  $tmp" | sha256sum --check --status; then
        echo "phpmd.sh: SHA-256 di $PHPMD_URL diverso da quello atteso, file scartato" >&2
        exit 1
    fi
    chmod +x "$tmp"
    mv "$tmp" "$PHAR"
    trap - EXIT
fi

if [ $# -eq 0 ]; then
    sed -n '2,13p' "${BASH_SOURCE[0]}" | sed 's/^# \{0,1\}//'
    exit 1
fi

case "$1" in
    -V|--version|-h|--help|list|help) exec php "$PHAR" "$@" ;;
    analyze) shift ;;
esac

args=(analyze --no-progress)
case " $* " in
    *" --ruleset"*) ;;
    *) args+=("--ruleset=$RULESET") ;;
esac

exec php "$PHAR" "${args[@]}" "$@"
