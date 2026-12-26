---
title: "Topic index-2"
type: digest
status: active
qmd: "digest ceiling 100 index-2"
---

# Topic index-2

Sintesi automatica di 3 documenti (chiave `index-2`).

## Indice dei contratti — Activity

_Fonte: `contracts/index-2.md`_

# Indice dei contratti — Activity

Copertura = `coperto` solo se per ogni ID esiste `->group('<ID>')` nei test del modulo
(`rg -n "group\('ACT-" laravel/Modules/Activity/tests`: nessun risultato). Esiste solo il gruppo `no-activity-db` (in `tests/Unit/Datas/ActivityConfigDataTest.php` e `tests/Unit/Actions/RedactModelAttributesActionTest.php`), che non e' un ID di invariante.

| Operazione | Contract | Classe | Invarianti | Copertura | Comando |
|---|---|---|---|---|---|
| Risolvere il file di log scelto dall'utente | [get-log-file-path-action](../../contracts/get-log-file-path-action.md) | `Modules\Activity\Actions\Log\GetLogFilePathAction` | ACT-LOGPATH-INV-1, ACT-LOGPATH-INV-2, ACT-LOGPATH-INV-3, ACT-LOGPATH-INV-4 | non coperto (test esistenti senza group) | `vendor/bin/pest --group=ACT-LOGPATH-INV-1` |
| Autorizzare l'accesso ai log | [authorize-log-access-action](../../contracts/authorize-log-access-action.md) | `Modules\Activity\Actions\Log\AuthorizeLogAccessAction` | ACT-LOGAUTH-INV-1, ACT-LOGAUTH-INV-2 | non coperto (test esistenti senza group) | `vendor/bin/pest --group=ACT-LOGAUTH-INV-1` |
| Cancellare le attivita' vecchie | [activity-maintenance-action](../../contracts/activity-maintenance-action.md) | `Modules\Activity\Actions\ActivityMaintenanceAction` | ACT-CLEAN-INV-1, ACT-CLEAN-INV-2 | non coperto | `vendor/bin/pest --group=ACT-CLEAN-INV-1` |

I comandi `--group` darebbero zero test finche' i gruppi non sono aggiunti (fuori scope docs).
Marker `@contract` mancante in tutte e tre le classi (fuori

## Indice — Activity

_Fonte: `index-2.md`_

# Indice — Activity

- [Purpose](./purpose.md)
- [BMAD](./bmad/00-index.md)
- [ECC](./ecc/00-index.md)
- [Audit](./bmad/audit.md)
- [Piano di miglioramento](../../bmad/piano-miglioramento.md)

> Deprecated alias. Canonico: [./index.md](./index.md).

## Skills — Activity Module Wiki

_Fonte: `wiki/skills/index-2.md`_

# Skills — Activity Module Wiki

> Skill on-demand rilevanti per il modulo Activity.

## Available Skills

- [filament-page-creation](../../../../Xot/docs/wiki/skills/filament-page-creation.md) — skill condivisa Xot per creare page Filament coerenti con XotBase
- [phpstan-pest-remediation](../../../../../docs/wiki/skills/phpstan-pest-remediation.md) — remediation PHPStan su test Pest senza conversione a PHPUnit

## Usage

```bash
qmd search "Activity module skill filament xotbase" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
