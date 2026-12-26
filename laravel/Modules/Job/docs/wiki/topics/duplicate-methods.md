---
title: "Topic duplicate-methods"
type: digest
status: active
qmd: "digest ceiling 100 duplicate-methods"
---

# Topic duplicate-methods

Sintesi automatica di 3 documenti (chiave `duplicate-methods`).

## Analisi Metodi Duplicati - Modulo Job

_Fonte: `duplicate-methods-analysis.md`_

# Analisi Metodi Duplicati - Modulo Job

**Totale Gruppi di Duplicati**:

## Sommario Esecutivo

Questo documento identifica i metodi duplicati nel modulo **Job** che potrebbero beneficiare di refactoring.

### Statistiche

| Tipo Refactoring | Conteggio |
|------------------|----------:|
| **Trait** | 0 |
| **Base Class** | 2 |
| **Interface** | 6 |
| **Altro** | 2 |

## Dettaglio Metodi Duplicati

### 1. Metodo: `scopeActive`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ✅ 75%

**Trovato in  file4 file**:

- `Category::scopeActive` - [Modules/Fixcity/app/Models/Category.php:155](Modules/Fixcity/app/Models/Category.php) (Modulo: Fixcity)
- `FaqCategory::scopeActive` - [Modules/Fixcity/app/Models/FaqCategory.php:94](Modules/Fixcity/app/Models/FaqCategory.php) (Modulo: Fixcity)
- `Schedule::scopeActive` - [Modules/Job/app/Models/Schedule.php:254](Modules/Job/app/Models/Schedule.php)
- `NotificationTemplate::scopeActive` - [Modules/Notify/app/Models/NotificationTemplate.php:239](Modules/Notify/app/Models/NotificationTemplate.php) (Modulo: Notify)

## Report: Metodi con nome duplicato nei moduli e nei temi

_Fonte: `duplicate-methods-report.md`_

# Report: Metodi con nome duplicato nei moduli e nei temi

## Introduzione
Questo documento elenca i metodi PHP presenti nei sotto‑directory `laravel/Modules` e `laravel/Themes` che compaiono più di una volta nel codicebase.  
L’analisi è stata effettuata mediante **grep** ricorsivo sui file `.php` e il conteggio delle occorrenze è mostrato per ciascun metodo.

## Metodologia
```bash
grep -rhE "function\s+[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" laravel/Modules --include="*.php" | \
  grep -oE "[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" | \
  sed 's/($//' | \
  sort | \
  uniq -c | \
  sort -rn
```

Il comando restituisce il numero di occorrenze di ogni firma di metodo (`function nome()`).  
Sono stati considerati tutti i metodi pubblici, protetti e privati dichiarati all’interno dei file PHP dei moduli e dei temi.

## Risultati
Di seguito la classifica dei metodi più frequenti (solo quelli con più di una occorrenza).

| Conteggio | Nome metodo |
|---------|-------------|
| 500 | `up` |
| 467 | `definition` |
| 463 | `execute` |
| 320 | `down` |
| 257 | `getFormSchema` |
| 208 | `__construct` |

## Metodi duplicati — Job

_Fonte: `duplicate-methods.md`_

# Metodi duplicati — Job

Analisi sintetica dei metodi PHP con lo stesso nome all’interno di questo ambito.

- File PHP analizzati: **211**
- Metodi duplicati trovati: **45**

## Metodi duplicati

| Metodo | Occorrenze | Note |
|--------|----------|------|
| `getTableColumns` | 21 | candidato a trait/helper |
| `getFormSchema` | 19 | candidato a trait/helper |
| `casts` | 15 | candidato a trait/helper |
| `definition` | 15 | candidato a trait/helper |
| `up` | 13 | candidato a trait/helper |
| `update` | 11 | candidato a trait/helper |
| `__construct` | 10 | candidato a trait/helper |
| `getInfolistSchema` | 9 | candidato a trait/helper |
| `execute` | 8 | candidato a trait/helper |
| `create` | 7 | candidato a trait/helper |
| `delete` | 7 | candidato a trait/helper |
| `view` | 7 | candidato a trait/helper |
| `viewAny` | 7 | candidato a trait/helper |
| `getRelations` | 6 | candidato a trait/helper |
| `getHeaderActions` | 5 | candidato a trait/helper |
| `getPages` | 5 | candidato a trait/helper |
| `forceDelete` | 4 | candidato a trait/helper |
| `getTableActions` | 4 | candidato a trait/helper |
| `getTableBulkActions` | 4 | candidato a trait/helper |
