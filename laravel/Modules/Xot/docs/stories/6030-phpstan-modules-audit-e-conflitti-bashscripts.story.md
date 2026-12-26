---
updated: 2026-12-22
title: "Audit PHPStan Modules e correzione warning PHP e conflitti bashscripts"
type: story
status: in-progress
date: 2026-12-22
module: Xot
epic: 227
related:
  - ./phpstan-xot-azzeramento-la-causa-era-la-configurazione.story.md
  - ./phpstan-modules-zero-remediation.story.md
  - ../../../../../bashscripts/docs/stories/0057-risoluzione-marker-conflitto-merge-dev.story.md
qmd: "phpstan modules level max audit zero errori LogViewerPageTest warning use non-compound bashscripts conflitti git TestDatabaseGuard"
---

# Audit PHPStan Modules e correzione warning PHP e conflitti bashscripts

## Context and Problem Statement

La richiesta richiede di eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules` e risolvere tutte le segnalazioni alla causa originaria senza baseline o `ignoreErrors`, verificando inoltre lo stato reale dell'ecosistema (`Themes`, `app`, `config`, `routes`, `php -l`, `bashscripts/docs/prompts/`, test Pest). Come mantenere affidabili l'analisi statica, la sintassi e gli strumenti operativi preservando il lavoro già presente sul branch `dev`?

## Decision Drivers

- PHPStan (`laravel/phpstan.neon`) è a `level: max` con `bleedingEdge.neon` e senza baseline; `phpstan/extension-installer` registra automaticamente `larastan`, `carbon`, `phpstan-safe-rule`, `pest-plugin-phpstan`, `deprecation-rules`, `type-coverage`, `invade`, `composer/pcre`.
- Nessuna scorciatoia (`@phpstan-ignore`, baseline, `ignoreErrors`, abbassamento livello).
- Preservare integralmente il lavoro preesistente nel working tree (1288 file modificati) e su `bashscripts/` (`ai/.agents/opencode.json`, `git/fix.md`).
- Dati sacri: mai aggirare `TestDatabaseGuard` (`10.100.200.53` bloccato in test Laravel).

## Considered Options

- Dichiarare completato dopo il solo `phpstan analyse Modules` verde senza ispezionare file esclusi, warning PHP, `bashscripts/` e test.
- Eseguire un audit reale multi-livello: confermare `Modules` e `Themes` con PHPStan, verificare `php -l` sui file PHP modificati, risolvere il warning reale su `LogViewerPageTest.php`, riparare tutti i 31 file con marker di conflitto git nel repo `bashscripts/` tramite subagent paralleli su lane disgiunte, e tracciare puntualmente il debito residuo fuori perimetro (`app/Http/Middleware/VerifyCsrfToken.php`, `config/`, 9 test documentali rossi, 6 trait con `@phpstan-ignore trait.unused` duplicato).

## Decision Outcome

Chosen option: "Eseguire un audit reale multi-livello con interventi chirurgici verificabili", because trasforma il run in evidenza oggettiva e risolve i difetti concreti attivi (script shell rotti, prompt con conflitti, warning `php -l`) senza introdurre regressioni su codice di produzione non testabile contro il DB remoto.

### Consequences

- Good, because `bashscripts/` (prompt operativi, wiki e 11 script eseguibili tra cui `pest-scratch-db.sh` e `quality-gate-checklist.sh`) torna sintatticamente valido e privo di marker di conflitto.
- Good, because `LogViewerPageTest.php` elimina i 2 warning `php -l` (`use Mockery;`, `use Throwable;`).
- Neutral, because `app/Http/Middleware/VerifyCsrfToken.php` (deprecazione Laravel 13 `PreventRequestForgery`), gli errori in `config/` e i 9 test documentali preesistenti restano tracciati come debito verificato (non modificati alla cieca).

### Confirmation

- `cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules --no-progress --error-format=json` → exit 0, `{"errors":0,"file_errors":0}`.
- `cd laravel && ./vendor/bin/phpstan analyse Themes --no-progress --error-format=json` → exit 0, `{"errors":0,"file_errors":0}`.
- `php -l laravel/Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php` → 0 warning, 0 errori.
- `cd laravel && ./vendor/bin/pint --test Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php` → `passed`.
- `rg --no-ignore -l '^(<<<<<<< |>>>>>>> )' bashscripts/` → 0 file.
- `bash -n` sui 11 script `.sh` riparati → exit 0.

## Evidenze iniziali misurate

- `phpstan analyse Modules` (level max, senza baseline): **0 errori** (`exit 0`).
- `phpstan analyse Themes`: **0 errori** (`exit 0`).
- `phpstan analyse app`: **1 errore** (`app/Http/Middleware/VerifyCsrfToken.php:7` estende classe deprecata `Illuminate\Foundation\Http\Middleware\VerifyCsrfToken`; Laravel 13 usa `PreventRequestForgery`).
- `phpstan analyse app config routes`: **387 errori** (principalmente in `config/`, fuori da `phpstan.neon` `paths`).
- `php -l` sui 321 file PHP modificati nel working tree: **0 errori di sintassi**, **2 warning** in `laravel/Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php` (`use Mockery;` linea 9, `use Throwable;` linea 15).
- `@phpstan-ignore` in `laravel/Modules/`: 16 file PHP, tutti `trait.unused` (API di piattaforma); 6 file (`HasCustomModelLabel`, `HasTableFunctionsTrait`, `HasCsrfToken`, `HasDynamicFillable`, `HasYearsConfig`, `SushiToCsv`) hanno l'annotazione duplicata docblock + inline.
- `bashscripts/` (repo git separato, branch `dev`, HEAD `21877df`): **31 file con marker di conflitto git** (11 prompt in `docs/prompts/`, 11 script `.sh` tutti con `SYNTAX_FAIL` a `bash -n`, 9 file wiki/doc/story).
- `pest Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php`: bloccato da `TestDatabaseGuard` (host `10.100.200.53` non locale).
- `pest Modules/Xot/tests/Unit/Docs/{AdrFilenamesAreNumberedTest,StoryFilenamesAreNumberedTest,AdrsAreMadrFormatTest,BmadStoriesAreMadrFormatTest}.php`: 9 failed / 5 passed preesistenti (file story non numerati/non MADR).

## Acceptance Criteria

- [x] Misura PHPStan su `Modules` e `Themes` completata a `level: max` senza baseline (0 errori).
- [x] Audit reale su `app`, `config`, `routes`, `php -l` sui 321 file sporchi e `@phpstan-ignore` completato e documentato.
- [ ] Warning `php -l` in `LogViewerPageTest.php` rimossi e verificati con `php -l`, `pint`, `phpstan`.
- [ ] Tutti i 31 file con marker di conflitto in `bashscripts/` risolti semanticamente e verificati (`rg` = 0, `bash -n` = 0).
- [ ] Revisione critica indipendente superata.
- [ ] Sprint key `Xot/phpstan-modules-audit-e-conflitti-bashscripts` aggiornata in `docs/sprint-status.yaml`.

## Esito

In corso.
