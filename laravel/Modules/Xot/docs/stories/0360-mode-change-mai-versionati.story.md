---
created: 2026-12-15
document_type: story
updated: 2026-12-16
title: "I mode change non si versionano mai: core.fileMode=false in ogni repo e un controllo in CI"
status: review # proposed | in-progress | review | done | superseded
date: 2026-12-15
module: Xot
decision-makers: [team back office]
consulted: []
informed: [tutti i moduli e i temi Laraxot]
related:
  - ../adr/0057-mode-change-mai-versionati.md
  - ../../../../../docs/rules/no-mode-changes-rule.md
  - ../../../../../.github/workflows/guard.yml
qmd: "bmad story 0360 mode change mai versionati core.fileMode false 100755 100644 passaparola jarvis kling-chatgpt-plugin guard.yml mode-change hook vietati"
---

# I mode change non si versionano mai: core.fileMode=false in ogni repo e un controllo in CI

## Context and Problem Statement

L'utente, il 2026-12-15: «non voglio che siano versionati in git i mode change 100755 => 100644, non versionare i mode
change mai in nessun progetto». `~/.gitconfig` aveva gia' `core.fileMode=false`, e questo repo anche in locale: eppure
il rumore c'e'. Misurato: il config locale batte il globale, e 3 repo su 281 sotto `_bases` avevano `filemode = true`
(`base_passaparola_fila5`, `jarvis`, `tataele/plugins/kling-chatgpt-plugin`). In `base_passaparola_fila5` tre commit
hanno versionato `100755 => 100644` su 14.417, 3.693 e 870 file; in `laravel/Modules/Job` due commit `.` su 1 e 6 file.
Gli hook git sono vietati dal progetto (`install-conflict-marker-hooks.sh`: DEPRECATO, «creano solo rogne»).

Come si impedisce che un mode change entri in un commit, in ogni progetto, senza hook?

## Decision Drivers

- Regola dell'utente, senza eccezioni.
- Il config locale vince sul globale: il globale da solo non basta.
- Niente hook git.
- Forward-only: nessuna riscrittura dei commit gia' fatti.

## Considered Options

- `core.fileMode=false` in ogni repo piu' un job in CI
- Hook `pre-commit`
- `GIT_CONFIG_COUNT` nell'ambiente della macchina
- `chmod` di massa nell'albero

## Decision Outcome

Chosen option: "`core.fileMode=false` in ogni repo piu' un job in CI", because rispetta «nessun hook» e vale anche dove
la config non arriva. Decisione completa e confronto: [ADR Xot 0057](../adr/0057-mode-change-mai-versionati.md).

### Consequences

- Good, because i tre repo scorretti non producono piu' rumore e la regola ha una verifica ripetibile.
- Bad, because i file nuovi entrano `100644`: uno script nuovo si lancia con `bash script.sh`, e un `+x` voluto
  (`deploy.sh`, 2026-12-03 e 2026-12-11) ora e' rifiutato dalla CI.
- Neutral, because la CI oggi non da' segnale (fatturazione GitHub): la barriera reale e' la config.

### Confirmation

- Censimento: 281 repo sotto `_bases`, 278 `false` e 3 `true` prima; 281 `false` dopo (comando nell'ADR 0057).
- `git diff --summary` nei tre repo corretti: 0 mode change nel worktree con la config attiva.
- Job `mode-change` di `guard.yml`: lo script estratto dal file vero e' stato eseguito su un repo sintetico, exit 1 con
  `100755 => 100644`, exit 0 su ramo pulito, exit 0 (salto) con base irraggiungibile; YAML valido, 8 job.
- **Non verificato**: il job non e' stato eseguito su GitHub; Pest non e' stato lanciato (story solo di docs, config e CI).

## Acceptance Criteria

- [x] `git config --local core.fileMode` vale `false` in tutti i repo sotto `_bases` (281 su 281)
- [x] ADR Xot 0057 in MADR, con indice aggiornato
- [x] Regola operativa `docs/rules/no-mode-changes-rule.md`, nel README delle regole
- [x] Job `mode-change` in `.github/workflows/guard.yml`, logica provata in locale
- [x] Second brain: memoria `git-mode-changes-never-versioned`, wiki `git-workflow.md` e `memories/`
- [ ] Il job `mode-change` ha girato su una PR vera su GitHub
- [x] Issue base_quaeris_fila5#333 aperta, commit pubblicato su `dev` senza PR (richiesta dell'utente del 2026-12-15)
- [x] Sprint key `Xot/mode-change-mai-versionati-20261215` in `docs/sprint-status.yaml`

## Esito

Config: 281 su 281 repo con `fileMode=false`. CI: job `mode-change` aggiunto, non eseguito su GitHub. Docs: ADR 0057,
regola, story. Pest: non applicabile (nessun codice PHP). PHPStan: non applicabile. Commit su `dev` (#333); story rinumerata 0240 -> 0360 perche' 0240 era gia' del peer (laravel 13.47.0 in conflict). Lavoro prima lasciato
nell'albero di lavoro di radice, Xot e `bashscripts`.
