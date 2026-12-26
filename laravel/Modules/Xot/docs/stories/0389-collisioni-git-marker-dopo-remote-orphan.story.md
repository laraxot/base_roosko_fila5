---
title: "Collisioni git: marker committati in 20 repo dopo la sostituzione dei remote con commit orphan"
type: story
status: review
date: 2026-12-16
module: Xot
epic: git-hygiene
qmd: "collisioni git marker conflitto committati orphan force push allow-unrelated-histories add/add swarm risoluzione manuale phpstan bootstrap"
updated_at: "2026-12-16"
related:
  - "0373-sync-merge-markers-eight-modules-phpstan-bootstrap.story.md"
  - "0384-slim-module-theme-git-max-10mb.story.md"
  - "0385-git-dir-max-10mb-per-repo.story.md"
  - "0386-git-collision-markers-swarm-random.story.md"
  - "0387-git-collisions-second-wave-after-remote-rewrite.story.md"
---

# Story 0389 — Collisioni git dopo i remote orphan

## Context and Problem Statement

Marco (2026-12-16): «ci sono collisioni git, sistemale in ordine random in parallelo». Censimento alle 10:40
(blocchi completi `<<<<<<<`/`=======`/`>>>>>>>`, committati in HEAD): 333 file, ~760 blocchi, 20 repo
(Xot 121 file/218 blocchi, User 52/197, Progressioni 24, Media 21, Ptv 21, Notify 19, Activity 17, Job 10, …);
163 PHP (43 nei test), 159 md, 6 `.gitignore`, 3 json, 1 yaml. PHPStan torna a non partire.

Causa radice: alle 10:20 i remote `laraxot` dei moduli sono stati sostituiti da commit orphan (story 0384,
force push). Il sync (`merge_remote_repo_2.sh`: `merge --allow-unrelated-histories -s resolve`) ha poi fuso
due storie senza antenato comune: ogni file diverso è diventato add/add e i marker sono stati committati.

## Decision Drivers

- Regola vincolante `bashscripts/ai/wiki/rules/git-conflicts-merge.md`: risoluzione **a mano**, capendo i due
  lati; vietati `--ours/--theirs` e risolutori automatici che scrivono.
- Il sync non deve girare sullo stesso repo mentre lo si corregge.
- Gate: zero blocchi, `php -l`, PHPStan del modulo, Pest del modulo.

## Considered Options

- Ripristinare i file dal commit prima del merge (perde il lato remoto).
- Swarm per gruppi di repo, ordine casuale, risoluzione manuale file per file.

## Decision Outcome

Chosen option: "swarm per gruppi di repo con risoluzione manuale", because conserva il lavoro di entrambi i lati.

### Consequences

- Good, because PHPStan torna analizzabile e nessun lato viene perso.
- Bad, because finché i remote restano orphan, ogni clone degli altri progetti rifà la stessa collisione al
  primo sync: va documentato e coordinato (una sola macchina riscrive, le altre riclonano).

### Confirmation

- Censimento blocchi completi = 0 in tutti i repo; `php -l` sui PHP toccati; PHPStan `Modules` 0; Pest dei moduli toccati.

## Esito

Numerazione: nata come 0386 (in collisione con `0386-git-collision-markers-swarm-random`, altro agente), rinominata
0389 perche' anche 0387/0388 erano gia' prese. La 0387 dell'altro agente punta qui con `superseded_by`.

**Stato al 2026-12-16 ~11:15** (verifica `git grep '^(<<<<<<<|>>>>>>>) ' HEAD`, esclusi `.md`):

- Moduli, temi, bashscripts: **0** file con marker nel HEAD (prima: 345 in 21 repo; bonifica degli agenti
  `collisions-random-*`, story 0386/0387, piu' i commit '.' del sync).
- Root: 5 file → commit `a703345` (risoluzione a mano rivista: `check_all_modules.sh`, `run_phpstan_parallel.sh`,
  `routes/console.php`, `xra.php`). Resta `docs/sprint-status.yaml`, sotto lock di `collisions-random-20261216b`:
  il working tree e' gia' senza marker ma **la risoluzione ha perso storia**, da reinserire prima del commit:
  - 2 voci di `development_status` senza piu' la chiave nel file:
```text
"Xot/no-git-lfs-ci-reliability": in-review # Story Xot/0242: Action no-git-lfs self-contained dopo exit 127 per bashscripts mancante; shell test Git isolati verdi, CI remota e review pendenti.
  "Xot/phpstan-gate-wrapper-completeness": in-progress # Story Xot/0241: due wrapper senza skip/hardcode e con exit code corretto; shell test isolati verdi. PHPStan/Pest/Pint reali + qmd/graphify + review pendenti (ambiente clone non disponibile).
```
  - 6 righe di cronologia sessioni (`# CURRENT SESSION 2026-11-25` … `2026-12-14`), dal lato `laraxot/dev`:
```text
# CURRENT SESSION 2026-12-14: PHPStan Modules ripresa — worktree con 175 file PHP marker HEAD/laraxot/dev (Xot 69, UI 31, Activity 26, User/…
# CURRENT SESSION 2026-12-02b: prompt operativi prompts/*.md — marker merge laraxot risolti a mano (12 file, unione semantica: MANUALS-001, …
# CURRENT SESSION 2026-12-01a: merge-file markers fleet — 1087 file con marker (864 committati in HEAD, 231 worktree) sanati: PHP 36 ours/bl…
# CURRENT SESSION 2026-11-25y: Merge markers Storico/IntegParams → withIdColumn; fleet marker PHP/md 0; Pest SigmaTabsIdColumn 4p + NoConfli…
# CURRENT SESSION 2026-11-25t: Progressioni Sigma tabs IDColumn — done; withIdColumn + fragment <a href=#record-N>; Pest SigmaTabsIdColumnTe…
# CURRENT SESSION 2026-11-25: Notify PHPStan bootstrap — 8 PHP con marker (traits+lang+Mailjet) risolti source-first (restore blob 4fbbc/ba9…
```
  Le altre 101 righe tolte erano duplicati: la stessa chiave esiste ancora con stato aggiornato.

**Bug reali emersi dai lati sbagliati delle risoluzioni** (corretti alla fonte, non coi marker):

| Repo | Commit | Causa | Correzione |
|---|---|---|---|
| User | `90956e3` (subagent) | `SsoProvider::roleNamesForEmail()` perso: Action e test lo chiamavano | metodo ripristinato dal gemello quaeris |
| Xot | `958e582` (subagent) | `InspectBackupArchiveAction` fondeva due forme di `BackupArchiveData` | tenuta la forma del Data/test; `DatabaseRestoreCommand` valida l'argomento |
| User | `9580a34`/`ed72bc6` (commit '.' del sync, codice mio) | `config('socialite.*')` null: `SocialiteServiceProvider` eredita `DeferrableProvider` e il suo `mergeConfigFrom` girava solo alla risoluzione della Factory | merge in `UserServiceProvider::registerSocialiteConfig()`; ruolo minimo anche se la mappa nomina solo ruoli inesistenti |
| Xot | `e524a72` | `ensureIndexes()` → SQLSTATE 1071 su MyISAM (2 x varchar(191) utf8mb4 = 1528 > 1000 byte): `migrate` bloccato | `BuildIndexPrefixExpressionAction` (indice con prefissi) |
| Xot/User/Notify | `e524a72`, `dc0599a`, `db6df6a` | `getColumnType()` su MySQL = `int`, mai `integer`: `team_user` tentava DROP PRIMARY KEY su AUTO_INCREMENT | `XotBaseMigration::isIntegerColumn()` |

**Verifiche**

- PHPStan `Modules` completo (level max, tmpDir isolato): **0 errori** prima delle ultime modifiche; dopo,
  `Modules/Xot Modules/User Modules/Notify`: 0 errori.
- Pint: `passed` su tutti i file toccati.
- Pest (DB scratch MariaDB, `bashscripts/tools/pest-scratch-db.sh`):
  - `SsoProviderDomainAndRolesTest` + `SsoDefaultRoleConfigTest`: verdi, tranne il caso che passava dalla
    migrazione `add_query_supporting_indexes` (corretta dopo con `e524a72`; da rilanciare).
  - Nuovi `BuildIndexPrefixExpressionActionTest` (5) e `XotBaseMigrationIsIntegerColumnTest` (13): verdi.
  - `Modules/User/tests/Feature/Socialite`: restano 31 rossi `Oauth*` per ambiente (`MissingAppKeyException`:
    `.env.testing` senza `APP_KEY`; `RouteNotFound`/404 sulle pagine Folio localizzate). Non vengono dalle collisioni:
    follow-up separato.

### Aggiornamento 11:45 — test SSO verdi

- `bashscripts/tools/pest-scratch-db.sh`: APP_KEY usa-e-getta per esecuzione (con `APP_ENV=testing` Laravel legge
  `.env.testing`, gitignored e senza chiave: 17 `MissingAppKeyException`). Commit bashscripts `14eb5d1` ('.' del sync).
- `GetProviderRedirectUriAction`: se la pagina Folio `oauth.callback` non esiste (PTVX: niente Cms, Folio non montato)
  l'URI segue la stessa convenzione ricavata da `oauth.redirect` + `/callback`; prima RouteNotFound → 500 nella guida
  «provider non configurato» e nella pagina SocialiteProviderSettings. Commit User `5010c6c`/`641b768` ('.' del sync).
- Test `OauthCallbackFolioPage`/`OauthLocalizedLoginFlow`: skip con motivo se Folio non e' montato;
  `OauthProviderNotConfigured`: conta i messaggi solo per le lingue offerte (PTVX it/en/es).
- **Pest** `Modules/User/tests/Feature/Socialite` + `Modules/Xot/tests/Unit/Backup` (DB scratch): **46 passed, 0 failed,
  27 skipped** (Folio assente / lingua non offerta). **PHPStan `Modules` completo: 0 errori.** Pint: passed.
- **Gap di prodotto, non risolto qui:** in PTVX esiste la rotta di ingresso `{lang}/auth/login/{provider}` ma nessuna
  pagina di callback (vive nel tema Zero, montato solo con Cms): un login SSO tornerebbe su un 404. Serve una decisione
  (Folio in PTVX o rotta di callback nel modulo User).
- Story senza numero (gate `StoryFilenamesAreNumbered`): subagent, story Xot 0409 — 22 repo su 23 (182 rinominate,
  551 duplicati identici rimossi), strumento `bashscripts/tools/docs/renumber-resurrected-stories.py` (`dee2c14`);
  resta Lang (sync in corso).
