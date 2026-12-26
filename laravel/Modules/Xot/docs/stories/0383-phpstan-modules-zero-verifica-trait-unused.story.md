---
title: "PHPStan Modules a zero: verifica indipendente e audit delle 22 soppressioni trait.unused"
type: story
status: done
date: 2026-12-16
module: Xot
epic: quality-gates
qmd: "phpstan analyse Modules zero errori verifica tmpDir isolato phpstan-ignore trait.unused codice morto trait condivisi fleet fixcity quaeris"
updated_at: "2026-12-16"
related:
  - "0373-sync-merge-markers-eight-modules-phpstan-bootstrap.story.md"
  - "0381-story-solo-in-docs-stories-migrazione.story.md"
---

# Story 0383 — PHPStan Modules a zero: verifica e audit delle soppressioni

## Context and Problem Statement

Marco ha chiesto `./vendor/bin/phpstan analyse Modules` a zero, intervenendo sulla causa e senza baseline,
ignore o esclusioni. Dopo la story 0373 (marker di merge nei moduli) l'analisi riparte: è davvero a zero, e
lo zero è onesto o poggia su soppressioni?

## Decision Drivers

- Niente baseline, niente `ignoreErrors`, niente annotazioni che nascondono errori.
- I moduli sono condivisi da più progetti (fixcity, ptvx, quaeris + fleet laraxot): togliere API pubblica
  è una modifica di contratto e richiede conferma di Marco.

## Considered Options

- Accettare lo zero così com'è.
- Verificare lo zero con tmpDir isolato e misurare ogni soppressione contro l'uso reale nei 3 progetti locali.

## Decision Outcome

Chosen option: "verificare e misurare", because uno zero ottenuto con `@phpstan-ignore` non dimostra nulla.

### Consequences

- Good, because lo zero è confermato e le uniche soppressioni sono censite con evidenza.
- Bad, because la rimozione dei trait morti resta in attesa di decisione (contratto pubblico condiviso).

### Confirmation

- `phpstan analyse Modules -c <neon con tmpDir isolato> --error-format=json` → `{"errors":0,"file_errors":0}`
  (2026-12-16, PHPStan 2.3.7, level max, 18 moduli, `ignoreErrors` vuoto, nessuna baseline).

## Esito

- PHPStan Modules: **0 errori**, level max, nessuna baseline, `ignoreErrors:` vuoto in `phpstan.neon`.
- Soppressioni nel codice: 22 `@phpstan-ignore`, **tutte** `trait.unused`, su 16 trait. Uso misurato in
  fixcity, ptvx, quaeris (Modules, Themes, app; esclusi vendor/docs):

| Trait | Uso reale | Proposta |
|---|---|---|
| `Activity\Traits\HasSnapshots` | nessuno; corpo vuoto (placeholder) | rimuovere (YAGNI) |
| `Rating\Models\Traits\RatingTrait` | nessuno | rimuovere dopo verifica fleet |
| `Xot\Traits\EnumIntegerTrait` | nessuno (trade-off documentato in `enum-pattern-filament.md`) | decisione Marco |
| `Xot\Models\Traits\HasUuid` | nessuno (Laravel ha `HasUuids`) | rimuovere: duplica il framework |
| `User\Models\Traits\HasTeamsMembershipAdministration` | nessuno | rimuovere dopo verifica fleet |
| `TableLayoutTrait`, `HasYearsConfig`, `HasRoles` (User) | usati in fixcity/ptvx | ok, ignore motivato |
| `SushiToCsv`, `SushiToPhpArray`, `HasCustomModelLabel`, `HasTableFunctionsTrait`, `HasCsrfToken`, `HasDynamicFillable`, `BaseUserUniqueNameAttribute`, `HasPassportConfiguration` | solo fixture/test | API tenuta in vita dai test: decidere se è API o codice morto |

- Nessuna rimozione eseguita: è una modifica di contratto pubblico dei moduli condivisi (serve conferma).
- Pint/Pest: vedi sezione Verifica.

## Chiusura (claude-opus, 2026-12-16)

- **PHPStan `Modules`** (level max, tmpDir isolato, nessuna baseline): `{"errors":0,"file_errors":0}`, rimisurato
  dopo tutte le modifiche della giornata (ultima misura dopo Pint e fix TestCase).
- **Pint**: `pint --test Modules` dava 105 file da formattare (il risultato del task delle 10:14 era vecchio: 87).
  Applicato solo ai file senza modifiche altrui né lock; commit per modulo (Activity `91ec736`, ICL `7bee689`,
  Job `51d7d9f`, Ptv `695cedc`, Sigma `4e2324e`, Tenant `59a427b`, UI `01e2c8c`, User `2d0286d`, Xot `8f8a896`;
  Lang/Media/Notify/Rating gia' presi dal sync). Rilancio: **`passed`, 0 file**.
- **Regressione trovata e corretta**: il fixer `php_unit_method_casing` ha rinominato la definizione
  `testFileDeclaresGroup()` → `test_file_declares_group()` nei TestCase di ICL e Ptv, non le chiamate (PHPStan
  "undefined method", 6 errori). Causa: un helper con prefisso `test` in un TestCase e' trattato come test da
  PHPUnit e da Pint. Rinominato `fileDeclaresGroup()` (commit modulo `33ee944`, `d89208b`; le `.git` dei moduli
  sono poi sparite alle 11:50, il codice e' nel root e su laraxot va ripristinato dalla story 0410).
- **Pest**: `IndennitaCondizioniLavoro/tests/Unit/DalAlIntegerTest.php` verde col DB scratch (il TestCase con
  l'helper rinominato si avvia). `Ptv/tests/Unit/Concerns`: 5 rossi `SQLiteDatabaseDoesNotExistException` sulla
  connessione `ptv` (driver sqlite con il nome del DB scratch): configurazione d'ambiente dello script scratch per
  la connessione PTV, indipendente dal rinomina (la logica di `fileDeclaresGroup` e' invariata). Follow-up.
  Senza DB scratch `TestDatabaseGuard` blocca all'avvio tutti i test (host DB non locale).
- **Trait inutilizzati** (tabella sopra): nessuna rimozione — modifica di contratto dei moduli condivisi tra tre
  progetti, resta decisione di Marco. Le 22 `@phpstan-ignore trait.unused` sono censite e motivate.
