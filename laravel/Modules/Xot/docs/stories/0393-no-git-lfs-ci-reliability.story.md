---
updated: 2026-12-16
title: "Correggere la CI no-git-lfs senza dipendere da file non tracciati"
type: story
status: in-review
module: Xot
epic: quality/ci
qmd: "no git lfs github actions missing bashscripts tool exit 127 self contained tracked pointer check"
related:
  - https://github.com/provtv/base_ptv_fila5/actions/workflows/no-git-lfs.yml
  - ../wiki/memories/phpstan-gate-wrapper-integrity.md
---

# CI no-git-lfs: recuperare un controllo reale

## Context and Problem Statement

Sul commit `54657779c48f8d7007ea159804e6800848003cb2` il workflow
`no-git-lfs` falliva con exit code 127: `bashscripts/tools/check-no-git-lfs.sh:
No such file or directory`. La CI non verificava puntatori LFS, falliva
prima di qualsiasi controllo e spendeva un checkout dell'intera storia
(`fetch-depth: 0`).

## Decision Drivers

- La root `bashscripts/` non compare nell'albero Git di questo repository:
  non affidare un quality gate a un file esterno assente dal checkout.
- Preservare la semantica no-LFS, senza `lfs: true` durante checkout.
- Evitare dipendenze/azioni aggiuntive, script duplicati e scansioni
  dell'intera cronologia quando basta esaminare l'indice corrente.
- Nessun accesso a DB o secrets; `permissions: contents: read`.

## Decision Outcome

Il workflow usa soltanto Bash e Git inclusi nel runner: `git grep --cached`
seleziona file tracciati che citano la firma di un puntatore LFS e verifica
che sia la prima riga, con `oid sha256` e `size` corretti. Se trovato,
il job fallisce. `fetch-depth: 1` basta per i file dell'HEAD.

## Verifiche

- [x] Lettura del log del job 152032085893: confermato errore file mancante.
- [x] `bash -n` sul controllo standalone.
- [x] Git test isolato: file Markdown che cita la firma non viene segnalato.
- [x] Git test isolato: puntatore LFS tracciato viene segnalato con exit 1.
- [x] GitHub Actions [run #49756289356](https://github.com/provtv/base_ptv_fila5/actions/runs/49756289356) sul commit `46524c4e43d2e508203bf5c27829afd3fe6ffdb9`: `no-git-lfs` **success**, 16 dicembre 2026.
- [ ] Code review indipendente e aggiornamento QMD/Graphify.
- [ ] Nessuna regressione su pull_request e push.

## Checkpoint

1. Obiettivo principale: ripristinare il gate no-git-lfs, non aggirarlo.
2. Contesto e vincoli: dev, no prod, no nuovo tooling, nessun bypass.
3. Decisioni e risultati: verifica autosufficiente testata in repository Git
   isolato; risultato del runner remoto ancora da controllare.
4. Dati e codice chiave: `.github/workflows/no-git-lfs.yml`, job
   `152032085893`, `fetch-depth: 1`.
5. Prossimo passo: leggere i log della prima Action sul commit corretto;
   dichiarare done solo se verde e dopo review.
