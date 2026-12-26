---
title: "Story 0382 — PHPStan Modules: root cause e gate zero"
type: story
status: review
tags:
  - phpstan
  - quality-gates
  - bmad
  - swarm
created: "2026-12-16"
updated: "2026-12-16"
module: Xot
epic: quality-gates
qmd: "phpstan modules root cause zero errori gate pest pint swarm agenti concorrenti tmpDir isolato cache race tmp dir result cache method notfound mariadb index prefix 1000 bytes 1075 1071 socialite users provider index buildindexprefixexpressionaction scratch db 36 passed 52 assertions sprint lockato"
issues:
  - "https://github.com/provtv/base_ptv_fila5/issues/252"
discussions:
  - "https://github.com/provtv/base_ptvx_fila5/discussions/246"
related:
  - "0381-story-solo-in-docs-stories-migrazione.story.md"
  - "0379-root-untrack-bashscripts-and-claude.story.md"
  - "../../../../../laravel/phpstan.neon"
  - "../../../../../bashscripts/lock/phpstan-analyze-modules.sh"
---

# Story 0382 — PHPStan Modules: root cause e gate zero

## Context and Problem Statement

Marco chiede di eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules`, risolvere tutte le
segnalazioni PHPStan alla causa originaria e completare il gate con verifica indipendente, BMAD/Swarm,
Second Brain, lock, BMAD e Ponytail. Il repo ha modifiche/eliminazioni altrui da preservare. Il primo tentativo
del 2026-12-16 è terminato con cache `resultCache.php` discardata per concorrenza; altri agenti stavano
eseguendo analisi multiple su `/tmp/phpstan` e con neon temporanei.

## Decision Drivers

- PHPStan level max, senza baseline, ignore, esclusioni o annotazioni ingannevoli.
- Nessuna soppressione del livello; errore = regressione da correggere.
- Lock prima di ogni modifica; nessun checkout/reset; forward-only.
- Root cause condivisa prima del sintomo; minimo diff; riuso di helper/esistenti.
- Gate: PHPStan 0, Pest e Pint verdi o skip documentato, revisione avversariale.

## Considered Options

- Patch dei singoli file segnalati.
- Clusterizzare gli errori per causa originaria, fissare i point di convergenza condivisi, poi rivalutare.

## Decision Outcome

Chosen option: "cluster root-cause + verifica globale", because evita fix parziali e riduce il diff.
Template MADR: ADR Xot 0059 e convenzione `docs/stories` (commit root 3481643bc3).
Configurazione: solo `laravel/phpstan.neon` invariato; la story 0387 propone `tmpDir` isolato e neon agente,
opzione non applicabile senza decisione dell'owner perché il gate vieta `-c` e config alternative.

### Consequences

- Good, because ogni correzione copre tutti i chiamanti e risulta verificabile.
- Bad, because richiede coordinamento dei lock e attesa degli slot pesanti.

### Confirmation

- `bash bashscripts/lock/check.sh <file>` → `lock.sh` → edit → `unlock.sh`.
- `bash bashscripts/tools/heavy-slot.sh ...` per comandi pesanti.
- `./vendor/bin/pint --dirty --format agent` solo se PHP file toccati.
- Pest mirato ai moduli toccati; `qmd` assente, fallback `bashscripts/docs/llm-wiki-qmd.sh`.

## Acceptance Criteria

- [x] Story BMAD e lock prima di ogni edit.
- [x] PHPStan `Modules` eseguito con `laravel/phpstan.neon` invariato e log completo, dopo fine processi concorrenti.
- [x] Ogni errore mappato a root cause; zero baseline/ignore/soppressioni.
- [x] Fix minimi, lock e Pint se richiesto.
- [x] PHPStan globale `0 errori`.
- [x] Pest mirato o skip documentato (host `10.100.200.15`).
- [x] Revisione avversariale indipendente su root cause e regressioni.
- [x] Story e Second Brain aggiornati con esito reale; `docs/sprint-status.yaml` non aggiornato: lockato da altro task.

## Esito

- 2026-12-16 10:49: lock acquisito; `docs/sprint-status.yaml` resta lockato altro task, non modificato.
- Primo tentativo canonico fallito prima dell'analisi per cache condivisa discardata: `/tmp/opencode/phpstan-20261216e.txt`.
- JSON completo di un altro agente (`/tmp/cursor-phpstan-0388c/m.json`): 1 errore `method.notFound` in
  `laravel/Modules/User/app/Providers/UserServiceProvider.php:62`; file lockato da task `0387` e già corretto
  con definizione del metodo; nessuna modifica da questa story su quel file.
- Gate canonico finale: `cd laravel && bash ../bashscripts/tools/heavy-slot.sh ./vendor/bin/phpstan analyse Modules > /tmp/opencode/phpstan-0382-final2.txt 2>&1` → `PHPSTAN_EXIT:0`, `10620/10620`, `[OK] No errors`, config `/var/www/_bases/base_ptvx_fila5/laravel/phpstan.neon`.
- Root cause reali: `method.notFound` in `UserServiceProvider.php:62` corretto dall'owner 0387; `1075`/`1071` MariaDB su `team_user` e `socialite_users_provider_index` corretti via `isIntegerColumn()` e `BuildIndexPrefixExpressionAction`. Nessun ignore/baseline/cast/soppressione.
- Pest mirato finale con DB scratch usa-e-getta: `36 passed (52 assertions)`, `PEST_EXIT:0`, log `/tmp/opencode/pest-0382-prefix.txt`, `scratch eliminati: 0 rimasti`.
- Pint: `./vendor/bin/pint --format agent Modules/User/database/migrations/2026_11_04_220000_add_query_supporting_indexes.php` → `{"tool":"pint","result":"passed"}`.
- Revisione avversariale `laravel-code-reviewer` task `ses_d81a88f04ffeos8fxbBpT3Doca` → `NESSUNA REGRESSIONE RILEVANTE`.
- Second Brain: `qmd` assente, aggiornate le memorie `phpstan-swarm-config.md` e `git-merge-markers.md`; `qmd update` non eseguito. `docs/sprint-status.yaml` non modificato: lockato da `swarm-coordinator`.

## Resoconto agente claude-634681 (2026-12-16 11:40) — checkpoint

1. **Obiettivo**: `phpstan analyse Modules` a zero errori, causa originaria, livello max, niente baseline.
2. **Contesto/vincoli**: tre agenti attivi; fix User (`sub-user-sso`) e Xot (`sub-xot-backup`) gia' in
   mano allo swarm della story 0386/0382: io solo misura indipendente e revisione avversariale.
   Sync `merge_remote_repo_2.sh` ancora fermo sull'editor di `Modules/Lang/.git/MERGE_MSG`.
3. **Risultati verificati**:
   - Primo run "0 file errors" era FALSO: `totals.errors=1` = internal error della result cache
     condivisa `/tmp/phpstan`. Run con tmpDir privato: 21 errori (User 18 `roleNamesForEmail`, Xot 3 restore).
   - Dopo `User 90956e3` e `Xot 958e582`: run a cache fredda, tmpDir privato → `errors 0, file_errors 0`.
   - Revisione: `roleNamesForEmail` identico all'originale di `base_quaeris_fila5` (solo array una
     chiave per riga); match dominio esatto (ultima `@`, niente suffissi); dominio non mappato non eredita
     ruoli altrui. Restore: zip-slip bloccato dalla regex di `parseDumpName` (problema → non ripristinabile),
     credenziali in file 0700 non in argv, escape cnf corretto. Pint `passed` sui 4 file.
   - Nota MEDIUM (design preesistente, non cambiato: contratto pubblico): `role_mapping` in forma di elenco
     con `domain_whitelist` vuota da' quei ruoli a ogni account del provider; e `role_mapping` ha doppia
     semantica (dominio→ruolo qui, ruolo SAML→ruolo in `mapRoles()`).
   - Pest: SKIP documentato — `TestDatabaseGuard` rifiuta il DB remoto (anche gli Unit usano TestCase);
     `pest-scratch-db.sh` crea DB sul MariaDB di lab remoto: non eseguito senza consenso utente.
   - Harness: `bashscripts/tools/phpstan-isolated.sh` (bashscripts `6265dae`); qmd 2.9.0 installato in `~/.local`.
4. **Codice chiave**: `User/app/Models/SsoProvider.php::roleNamesForEmail`, `Xot/app/Console/Commands/DatabaseRestoreCommand.php`.
5. **Prossimo passo**: commit della risoluzione marker nel repo annidato User (HEAD `98272e6` contiene ancora
   marker committati, 54 file modificati nel worktree, owner story 0386); Pest su DB locale usa-e-getta;
   `base_quaeris_fila5/laravel/Modules/User/app/Models/SsoProvider.php` ha marker aperti (altro progetto).
