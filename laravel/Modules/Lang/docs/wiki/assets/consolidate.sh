#!/usr/bin/env bash
# Report dei duplicati Markdown del solo modulo Lang, senza scritture nell'albero del progetto.
set -euo pipefail

if (( $# != 0 )); then
    printf '%s\n' 'Uso: bash consolidate.sh (solo analisi)' >&2
    exit 2
fi

docs_dir=$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd -P)
repo_root=$(cd -- "$docs_dir/../../../.." && pwd -P)
export REPO_ROOT="$repo_root"
exec python3 "$repo_root/bashscripts/tools/docs/consolidate-exact-dups.py" \
    --scope module --roots "$repo_root/laravel/Modules/Lang"
