#!/usr/bin/env bash
# Compatibilità con il percorso usato dalla wiki.
set -euo pipefail
exec bash "$(dirname -- "${BASH_SOURCE[0]}")/../consolidate.sh" "$@"
