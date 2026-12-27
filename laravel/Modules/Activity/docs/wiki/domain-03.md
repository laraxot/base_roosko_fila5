# domain-03

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/documentation-archive.md`

---
title: "documentation archive 1"
qmd: "activity documentation archive 1 md"
type: note
tags: [documentation]
---



---

## Fonte: `docs/dry-kiss-analysis-.md`

---
title: "dry kiss analysis (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded dry-kiss-analysis-.md"
superseded_by: "./dry-kiss-analysis.md"
---

# dry kiss analysis

Stub alias post-strip data/timestamp. Canonico: [./dry-kiss-analysis.md](domain-03.md).


---

## Fonte: `docs/dry-kiss-analysis-1.md`

---
module: theme
topic: dry-kiss-analysis-1
canonical: ../../../Themes/docs/shared-components/dry-kiss-analysis-1.md
---

See canonical documentation: ../../../Themes/docs/shared-components/dry-kiss-analysis-1.md
See canonical documentation: ../../../Themes/docs/shared-components/dry-kiss-analysis-1.md
See canonical documentation: ../../../Themes/docs/shared-components/dry-kiss-analysis-1.md


---

## Fonte: `docs/dry-kiss-analysis.md`

---
title: "DRY & KISS Analysis - Modulo Activity"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "dry & kiss analysis - modulo activity activity"
---
# DRY & KISS Analysis - Modulo Activity

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 97%
**KISS Score:** ✅ 94%

## ✅ Stato Attuale

### BaseModel Ottimo
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'activity';

    protected function casts(): array {
        return array_merge(parent::casts(), [
            // Module-specific casts only (attualmente nessuno)
        ]);
    }
}
```

**Righe:** 12
**DRY Level:** ✅ 97%

## 🎯 Raccomandazioni
- ✅ BaseModel: Eccellente
- ✅ Integrazione Spatie Activity Log
- 🔄 ServiceProvider: Auto-detect nome

---
[DRY/KISS Global](../../docs/DRY_KISS_ANALYSIS.md)
---
module: theme
topic: dry-kiss-analysis
canonical: ../../../Themes/docs/shared-components/dry-kiss-analysis--Modules.md
---

    protected function casts(): array {
        return array_merge(parent::casts(), [
            // Module-specific casts only (attualmente nessuno)
        ]);
    }
}
```

**Righe:** 12
**DRY Level:** ✅ 97%

## 🎯 Raccomandazioni
- ✅ BaseModel: Eccellente
- ✅ Integrazione Spatie Activity Log
- 🔄 ServiceProvider: Auto-detect nome

---
[DRY/KISS Global](../../docs/DRY_KISS_ANALYSIS.md)
---
module: theme
topic: dry-kiss-analysis
canonical: ../../../Themes/docs/shared-components/dry-kiss-analysis--Modules.md
---

See canonical documentation: ../../../Themes/docs/shared-components/dry-kiss-analysis--Modules.md

---

## Contenuto unito da `dry-kiss-analysis.md`

# dry kiss analysis

Stub alias post-strip data/timestamp. Canonico: [./dry-kiss-analysis.md](domain-03.md).


---

## Fonte: `docs/dry-kiss.md`

---
title: "DRY & KISS Analysis - Modulo Activity"
qmd: "activity dry kiss md"
type: note
tags: [documentation]
---

# DRY & KISS Analysis - Modulo Activity

**Data:** 15 Ottobre 2025  
**DRY Score:** ✅ 97%  
**KISS Score:** ✅ 94%

## ✅ Stato Attuale

### BaseModel Ottimo
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'activity';
    
    protected function casts(): array {
        return array_merge(parent::casts(), [
            // Module-specific casts only (attualmente nessuno)
        ]);
    }
}
```

**Righe:** 12  
**DRY Level:** ✅ 97%

## 🎯 Raccomandazioni
- ✅ BaseModel: Eccellente
- ✅ Integrazione Spatie Activity Log
- 🔄 ServiceProvider: Auto-detect nome

---
[DRY/KISS Global](../../../docs/dry_kiss_analysis_[date].md)

---

## Fonte: `docs/duplicate-methods-report.md`

---
title: "Report: Metodi con nome duplicato nei moduli e nei temi"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "report: metodi con nome duplicato nei moduli e nei temi activity"
---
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
| 146 | `getHeaderActions` |
| 144 | `setUp` |
| 130 | `casts` |
| 124 | `update` |
| 117 | `getInfolistSchema` |
| 116 | `getPages` |
| 115 | `delete` |
| 113 | `create` |
| 107 | `viewAny` |
| 105 | `view` |
|  94 | `handle` |
|  87 | `toArray` |
|  86 | `mount` |
|  79 | `restore` |
|  74 | `getDefaultName` |
|  71 | `getTableFilters` |
|  69 | `make` |
|  68 | `run` |
|  64 | `fromArray` |
|  54 | `render` |
|  53 | `getEloquentQuery` |
|  34 | `configureEmailVerification` |
|  30 | `table` |
|  29 | `getForms` |
|  25 | `getModel` |
|  23 | `getLabel` |
|  22 | `getTableHeaderActions` |
|  22 | `fillForms` |
|  22 | `boot` |
|  21 | `save` |

### Osservazioni
1. **Metodi di ciclo di vita diEloquent/Doctrine** (`up`, `down`, `boot`, `__construct`) sono presenti in quasi tutti i modelli e le classi di migrazione; la loro abbondanza è prevista dal design del framework Laravel.
2. **Metodi di query e risposta** (`getFormSchema`, `getTableSchema`, `getRelations`) compaiono frequentemente nelle classi di repository e dei controller, riflettendo un modello di “*builder*” riutilizzabile.
3. Alcuni metodi come `definition`, `execute` e `handle` sono usati internamente da Laravel per definire comandi Artisan e per la gestione di eventi; la loro presenza multipla è intenzionale.
4. Metodi più specifici del dominio (es. `up`, `down` nelle migrazioni, `mount` nei componenti Livewire, `restore` nelle classi di recupero) mostrano una distribuzione regolare ma non emergono duplicati *inaspettati* al di fuori della struttura di Laravel.

## Conclusioni
- Non sono emersi **metodi con nome duplicato** che violino le convenzioni di Laravel; tutti i nomi ricorrenti sono parte integrante dell’architettura del framework.
- La presenza multipla di metodi come `up`, `definition` e `execute` è **prevista** e non indica errori di progettazione.
- Per future revisioni del codice, potrebbe essere utile:
  1. **Documentare** le classi che sovrascrivono metodi Laravel con intenti specifici, aggiungendo commenti esplicativi.
  2. **Rinominare** eventuali metodi custom che coincidentalmente condividono nomi generici di Laravel per evitare ambiguità (es.: `up` potrebbe essere stato scelto come nome custom in qualche modulo; verificare se necessario).
  3. **Implementare** un piccolo script di linting che evidenzi override non documentati di metodi del nucleo.

## Allegati
- `docs/duplicate-methods-report.md` (questo file)
- Script di ricerca (`find_duplicate_methods.sh`) disponibile in `bashscripts/` per replicare l’analisi.

---

## Fonte: `docs/duplicate-methods.md`

---
title: "Metodi duplicati: Activity"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "metodi duplicati   activity activity"
---
# Metodi duplicati: Activity

Analisi sintetica dei metodi PHP con lo stesso nome all’interno di questo ambito.

- File PHP analizzati: **92**
- Metodi duplicati trovati: **24**

## Metodi duplicati

| Metodo | Occorrenze | Note |
|--------|----------|------|
| `up` | 11 | candidato a trait/helper |
| `__construct` | 7 | candidato a trait/helper |
| `execute` | 7 | candidato a trait/helper |
| `getTableColumns` | 7 | candidato a trait/helper |
| `getFormSchema` | 6 | candidato a trait/helper |
| `run` | 6 | candidato a trait/helper |
| `definition` | 4 | candidato a trait/helper |
| `casts` | 3 | candidato a trait/helper |
| `create` | 3 | candidato a trait/helper |
| `delete` | 3 | candidato a trait/helper |
| `forceDelete` | 3 | candidato a trait/helper |
| `getInfolistSchema` | 3 | candidato a trait/helper |
| `restore` | 3 | candidato a trait/helper |
| `update` | 3 | candidato a trait/helper |
| `view` | 3 | candidato a trait/helper |
| `viewAny` | 3 | candidato a trait/helper |
| `boot` | 2 | possibile duplicazione |
| `getPages` | 2 | possibile duplicazione |
| `getRelations` | 2 | possibile duplicazione |
| `getTableActions` | 2 | possibile duplicazione |

... altri 4 metodi duplicati non elencati per sintesi.

## Riflessioni

- I duplicati con nomi generici (`__construct`, `up`, `down`, `definition`) sono spesso inevitabili, ma vanno monitorati.
- Quando un metodo compare in più classi con firme simili, conviene valutare un trait o una classe base condivisa.
- Se il metodo ha firme diverse, meglio evitare l’ereditarietà implicita e preferire un service/helper dedicato.
- Per i metodi di tipo accessor/mutator, la duplicazione è spesso legata a pattern Eloquent ricorrenti.

> Documento generato il 2026-06-15 da Claude Code.


---

## Fonte: `docs/duplicate_methods.md`

---
title: "Metodi duplicati — Activity"
qmd: "activity duplicate methods md"
type: note
tags: [documentation]
---

# Metodi duplicati — Activity

Analisi sintetica dei metodi PHP con lo stesso nome all’interno di questo ambito.

- File PHP analizzati: **92**
- Metodi duplicati trovati: **24**

## Metodi duplicati

| Metodo | Occorrenze | Note |
|--------|----------|------|
| `up` | 11 | candidato a trait/helper |
| `__construct` | 7 | candidato a trait/helper |
| `execute` | 7 | candidato a trait/helper |
| `getTableColumns` | 7 | candidato a trait/helper |
| `getFormSchema` | 6 | candidato a trait/helper |
| `run` | 6 | candidato a trait/helper |
| `definition` | 4 | candidato a trait/helper |
| `casts` | 3 | candidato a trait/helper |
| `create` | 3 | candidato a trait/helper |
| `delete` | 3 | candidato a trait/helper |
| `forceDelete` | 3 | candidato a trait/helper |
| `getInfolistSchema` | 3 | candidato a trait/helper |
| `restore` | 3 | candidato a trait/helper |
| `update` | 3 | candidato a trait/helper |
| `view` | 3 | candidato a trait/helper |
| `viewAny` | 3 | candidato a trait/helper |
| `boot` | 2 | possibile duplicazione |
| `getPages` | 2 | possibile duplicazione |
| `getRelations` | 2 | possibile duplicazione |
| `getTableActions` | 2 | possibile duplicazione |

... altri 4 metodi duplicati non elencati per sintesi.

## Riflessioni

- I duplicati con nomi generici (`__construct`, `up`, `down`, `definition`) sono spesso inevitabili, ma vanno monitorati.
- Quando un metodo compare in più classi con firme simili, conviene valutare un trait o una classe base condivisa.
- Se il metodo ha firme diverse, meglio evitare l’ereditarietà implicita e preferire un service/helper dedicato.
- Per i metodi di tipo accessor/mutator, la duplicazione è spesso legata a pattern Eloquent ricorrenti.

> Documento generato il 2026-06-15 da Claude Code.


---

## Fonte: `docs/ecc/00-index.md`

---
title: "ECC — indice operativo Activity"
type: index
status: in-progress
updated: 2026-11-16
module: Activity
qmd: "ECC indice Activity stato controlli verification gates PHPStan Pest security"
---

# ECC — modulo Activity

Collega le verifiche ECC al workflow PTVX (BMAD → lock → fix → PHPStan/Pest → docs).

| Controllo | Stato | Evidenza |
|---|---|---|
| Inventario statico | verificato (2026-11-16) | [audit profondo](product-stories-02.md) |
| PHPStan `Modules/Activity` | **0 errori** | comando in audit |
| Pest | parziale: 25 pass in 2 probe (`ActivityManagementTest`, `BaseModelBusinessLogicTest`); suite completa in timeout (900 s); `tests/Feature` 0 failed / 181 passed / 9 skipped dopo i fix | [audit § Gate](product-stories-02.md#gate) |
| Security review | **aperta** — 3 P1 (registro mutabile, segreti non redatti, login) | [finding](product-stories-02.md#finding) |
| Docs pack | aggiornato | [audit](product-stories-01.md), [piano](product-stories-01.md), [epics](product-stories-01.md) |

Dettaglio: [activity-ecc-audit.md](domain-03.md)


---

## Fonte: `docs/ecc/activity-ecc-audit.md`

---
title: "ECC audit operativo — Activity"
type: ecc-audit
status: review
updated: 2026-11-16
module: Activity
qmd: "ECC audit Activity checklist security-review clean-code verification-loop inventario misurato finding"
related:
  - ./00-index.md
  - ../bmad/audits/0008-activity-audit.md
  - ../bmad/audit.md
---

# ECC audit operativo — Activity

## Contratto PTVX

ECC non sostituisce `AGENTS.md`/BMAD. Ogni finding: story BMAD, lock, fix alla causa,
PHPStan + Pest, aggiornamento docs/QMD. Dettaglio dei finding: [audit profondo](product-stories-02.md).

## Checklist (stato misurato 2026-11-16)

| Skill ECC | Stato | Evidenza |
|---|---|---|
| `clean-code` | **parziale** | 0 Services, 0 label hardcoded; duplicati: 2× `ActivityRecorderContract`, 2× `ActivityLogger`, `ActivityBasePolicy` orfana |
| `security-review` | **aperto** | P1-2 registro mutabile da UI; P1-3 segreti non redatti (latente); P1-1 login non loggato |
| `laravel-verification` | **parziale** | migration: 5 `create_activity_table` + `fix_*` vs contratto "unica"; `_bak/` con `dropColumn`; `TestModel` in prod |
| `verification-loop` | **PHPStan ok / Pest vedi sotto** | PHPStan 0; Pest: parziale (25 pass in 2 probe; suite completa in timeout a 900 s) |
| `tdd-workflow` | **aperto** | 8 test file vuoti, 19 skip, 0 `Livewire::test` |
| `documentation-sync` | **parziale** | pack BMAD aggiornato; 331/782 `.md` senza frontmatter; 8 `.md` alla root del modulo |
| `context-engineering` | ok | QMD/graphify prima, decision-log dopo |

## Inventario misurato

| Voce | N |
|---|---:|
| app PHP | 92 |
| test PHP / `*Test.php` / casi Pest | 152 / 100 / 486 |
| Models / Policy / Resource | 5 / 4 / 3 |
| Pagine standalone / pagine Resource / Widget | 5 / 10 / 0 |
| Actions / Services | 30 / 0 |
| Migration (top-level / `_bak`) | 9 / 7 |
| Lang IT | 19 |
| `return true` in Policy (solo `before()`) | 2 |
| `@phpstan-ignore` | 1 |
| Marker conflitto | 0 |

## Gate osservati

- PHPStan `Modules/Activity` (`--no-progress`): **0 errori**.
- Pest `Modules/Activity/tests` su scratch DB (`bashscripts/tools/pest-scratch-db.sh`): **parziale** — suite completa non terminata (timeout 900 s, macchina con load ≈ 50; 16 pass e 40 ⨯ al momento dello stop, **non riproducibili in isolamento**: `BaseModelBusinessLogicTest` 21 pass); probe `ActivityManagementTest` 4 pass. Causa dei ⨯ del run completo non determinata.

## Anti-pattern vietati (verificati assenti)

`migrate:fresh`, `RefreshDatabase`, `--force`: 0 usi. Baseline PHPStan: assente. `@phpstan-ignore` senza motivo: **1** (`Traits/HasSnapshots.php:7`).
Test svuotati per silenziare: **8 file** (vedi P1-4).

## Riferimenti

- [00-index](domain-03.md)
- [BMAD audit](product-stories-01.md)

## Confine Folio (ECC)

Activity **non** chiama `Folio::path`. File `pages/` sì, mount no.
Owner mount: `Cms/FolioVolt` (FO); progetti senza Cms → niente surrogato in Activity/App.
Story: [folio-routing-centralization](product-stories-02.md).


---

## Fonte: `docs/env-development-configuration.md`

---
title: "Configurazione .env.development - Ambiente di Sviluppo"
qmd: "activity env development configuration md"
type: note
tags: [documentation]
---

# Configurazione .env.development - Ambiente di Sviluppo

## Panoramica

Il file `.env.development` è la configurazione di sviluppo standard per l'ambiente locale di Quaeris Fila5 Mono. Questa configurazione è ottimizzata per lo sviluppo rapido e zero-setup, differenziandosi significativamente dalla configurazione di produzione.
Il file `.env.development` è la configurazione di sviluppo standard per l'ambiente locale di healthcare_app Fila5 Mono. Questa configurazione è ottimizzata per lo sviluppo rapido e zero-setup, differenziandosi significativamente dalla configurazione di produzione.

## Differenze Chiave con .env.example

### 1. Database Configuration

#### SQLite per Sviluppo (`.env.development`)
```bash
# SQLite per development - Zero setup required
DB_CONNECTION=sqlite
DB_DATABASE=$PROJECT_ROOT/database/database.sqlite
```

#### MySQL per Produzione (`.env.example`)
```bash
# MySQL per produzione
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Cache e Queue Configuration

#### Sviluppo
```bash
# Cache e Queue per development
CACHE_DRIVER=array
QUEUE_CONNECTION=sync
```

#### Produzione
```bash
CACHE_STORE=database
CACHE_PREFIX=
QUEUE_CONNECTION=database
```

### 3. Session Configuration

#### Sviluppo
```bash
# Session development
SESSION_DRIVER=array
SESSION_LIFETIME=120
```

#### Produzione
```bash
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
```

### 4. Mail Configuration

#### Sviluppo
```bash
# Development mail
MAIL_MAILER=log
MAIL_FROM_ADDRESS="${APP_NAME}"
MAIL_FROM_NAME="${APP_NAME}"
```

#### Produzione
```bash
MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## Perché Questa Configurazione?

### 1. Zero Setup per Sviluppo
- **SQLite**: Nessuna configurazione del database richiesta
- **Array Cache**: Cache in-memory per performance durante lo sviluppo
- **Sync Queue**: Esecuzione immediata delle attività senza coda

### 2. Ottimizzazione per Sviluppo
- **Session Array**: Maggiore velocità per sessioni di test
- **Log Mailer**: Output mail in log per debugging
- **Array Cache**: Performance ottimizzata per sviluppo rapido

### 3. Compatibilità con Laravel 12.x
- Configurazione conforme alle best practices Laravel 12.x
- Variabili d'ambiente ottimizzate per ambiente di sviluppo
- Supporto completo per tutte le funzionalità di Laravel

## Struttura del File .env.development

```bash
# Development Environment - Laraxot Standard
# Database: SQLite per sviluppo locale immediato

APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# SQLite per development - Zero setup required
DB_CONNECTION=sqlite
DB_DATABASE=$PROJECT_ROOT/database/database.sqlite

# Cache e Queue per development
CACHE_DRIVER=array
QUEUE_CONNECTION=sync

# Development mail
MAIL_MAILER=log
MAIL_FROM_ADDRESS="${APP_NAME}"
MAIL_FROM_NAME="${APP_NAME}"

# Session development
SESSION_DRIVER=array
SESSION_LIFETIME=120

# Redis per development
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Broadcasting
BROADCAST_DRIVER=log
```

## Variabili di Ambiente Importanti

### 1. $PROJECT_ROOT
```bash
DB_DATABASE=$PROJECT_ROOT/database/database.sqlite
```
- Riferimento automatico alla directory di progetto
- Permette setup uniforme in ambienti diversi
- Facilita il deployment e la portabilità

### 2. CACHE_DRIVER=array
- Cache in-memory per performance sviluppo
- Riduce overhead file system
- Ottimizzato per cicli di test rapidi

### 3. QUEUE_CONNECTION=sync
- Esecuzione immediata attività
- Debug più semplice
- Performance durante lo sviluppo

## Quando Usare .env.development

### ✅ Per Sviluppo Locale
- Setup rapido senza configurazione database
- Testing funzionalità senza dipendenze esterne
- Debugging più efficiente

### ✅ Per Testing
- Test unitari e integration test
- Cicli di sviluppo rapidi
- Debugging locale

### ❌ Per Produzione
- Usare sempre `.env` con configurazione MySQL
- Configurazione Redis per cache e sessioni
- Database connection pooling per performance

## Best Practices per l'Utilizzo

### 1. Setup Iniziale
```bash
# Copiare il file di sviluppo come configurazione base
cp .env.development .env

# Generare la chiave applicazione
php artisan key:generate

# Eseguire le migrazioni
php artisan migrate
```

### 2. Sviluppo Continuo
```bash
# Svuotare cache dopo modifiche
php artisan optimize:clear

# Eseguire test
php artisan test
```

### 3. Debugging
```bash
# Abilitare debugbar per debugging
DEBUGBAR_ENABLED=true

# Verificare log dettagliati
LOG_LEVEL=debug
```

## Compatibilità con Laravel 12.x

### ✅ Compatibile
- Tutte le funzionalità Laravel 12.x
- Configurazione database SQLite standard
- Supporto completo per Redis
- Compatibilità con Filament 5.x

### 🔄 Configurazioni Automatiche
- Laravel 12.x riconosce automaticamente SQLite
- Configurazione Redis ottimizzata
- Supporto per tutte le funzionalità di sviluppo

## Migrazioni da .env.development a Produzione

### 1. Database
```bash
# Da
DB_CONNECTION=sqlite
DB_DATABASE=$PROJECT_ROOT/database/database.sqlite

# A
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=Quaeris_data
DB_DATABASE=healthcare_app_data
DB_USERNAME=marco
DB_PASSWORD=marco
```

### 2. Cache e Queue
```bash
# Da
CACHE_DRIVER=array
QUEUE_CONNECTION=sync

# A
CACHE_STORE=database
CACHE_PREFIX=
QUEUE_CONNECTION=database
```

### 3. Sessioni
```bash
# Da
SESSION_DRIVER=array
SESSION_LIFETIME=120

# A
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
```

## Conclusione

Il file `.env.development` rappresenta la configurazione ottimale per lo sviluppo rapido e efficiente di Quaeris Fila5 Mono. La sua struttura differenzia significativamente dalla produzione per favorire setup zero-setup, performance ottimizzate e debugging più semplice. Questa configurazione è essenziale per mantenere un ambiente di sviluppo fluido e produttivo.
Il file `.env.development` rappresenta la configurazione ottimale per lo sviluppo rapido e efficiente di healthcare_app Fila5 Mono. La sua struttura differenzia significativamente dalla produzione per favorire setup zero-setup, performance ottimizzate e debugging più semplice. Questa configurazione è essenziale per mantenere un ambiente di sviluppo fluido e produttivo.


---

## Fonte: `docs/errori/attributerawvalues-null-firstorcreate.md`

---
title: "Errore: Attempt to read property \"attributeRawValues\" on null durante firstOrCreate"
qmd: "activity errori attributerawvalues null firstorcreate md"
type: note
tags: [documentation]
---

# Errore: Attempt to read property "attributeRawValues" on null durante firstOrCreate

## Problema

Quando si utilizza `firstOrCreate()` su un modello che usa il trait `LogsActivity` di Spatie, si verifica l'errore:

```
ErrorException - Internal Server Error
Attempt to read property "attributeRawValues" on null
```

### Stack Trace

L'errore si verifica in:
- `vendor/spatie/laravel-activitylog/src/Traits/LogsActivity.php:352`
- Durante l'esecuzione di `firstOrCreate()` su un modello che estende `BaseScheda`

### Causa Radice

Il trait `LogsActivity` cerca di accedere alla proprietà `attributeRawValues` durante la creazione di un nuovo modello con `firstOrCreate()`. Tuttavia, durante la fase di creazione iniziale, questa proprietà è `null` perché il modello non è ancora stato completamente inizializzato.

**Sequenza del problema**:
1. `firstOrCreate()` viene chiamato con dati array
2. Il modello viene istanziato per verificare se esiste già
3. Se non esiste, viene creato un nuovo modello
4. Durante la creazione, `LogsActivity` tenta di accedere a `attributeRawValues`
5. `attributeRawValues` è `null` perché il modello non è ancora stato salvato
6. Errore: "Attempt to read property 'attributeRawValues' on null"

## Soluzione

Disabilitare temporaneamente gli eventi Eloquent (e quindi il logging di Activity Log) durante `firstOrCreate()` usando `withoutEvents()`:

```php
// ❌ ERRATO - Causa errore
$model::firstOrCreate($data);

// ✅ CORRETTO - Disabilita temporaneamente LogsActivity
$model::withoutEvents(function () use ($model, $data): void {
    $model::firstOrCreate($data);
});
```

### Implementazione in PopulateByYearAction

```php
foreach ($adds as $add) {
    if (! is_array($add)) {
        continue;
    }
    /** @var array<string, mixed> $addData */
    $addData = $add;
    $addData[$fieldName] = $year;
    
    // Disabilita temporaneamente LogsActivity durante firstOrCreate per evitare
    // errore "Attempt to read property 'attributeRawValues' on null"
    // Il trait LogsActivity cerca di accedere a attributeRawValues che è null
    // durante la creazione di un nuovo modello con firstOrCreate()
    $validatedModelClass::withoutEvents(function () use ($validatedModelClass, $addData): void {
        $validatedModelClass::firstOrCreate($addData);
    });
}
```

## Quando Usare withoutEvents()

### ✅ DO - Usare withoutEvents() per:

1. **Operazioni batch con firstOrCreate()**
   ```php
   Model::withoutEvents(function () use ($data): void {
       Model::firstOrCreate($data);
   });
   ```

2. **Creazioni multiple in loop**
   ```php
   foreach ($items as $item) {
       Model::withoutEvents(function () use ($item): void {
           Model::firstOrCreate($item);
       });
   }
   ```

3. **Migrazioni e seeding**
   ```php
   Model::withoutEvents(function (): void {
       Model::factory()->count(100)->create();
   });
   ```

### ❌ DON'T - NON usare withoutEvents() per:

1. **Operazioni normali di creazione/update**
   ```php
   // ❌ NON fare questo per operazioni normali
   Model::withoutEvents(function (): void {
       $model->update(['field' => 'value']);
   });
   ```

2. **Quando serve tracciare le modifiche**
   ```php
   // ❌ NON disabilitare se serve audit trail
   Model::withoutEvents(function (): void {
       $model->save(); // Perderà il log!
   });
   ```

## Pattern Alternativi

### Pattern 1: Usare first() + create() separatamente

```php
$model = Model::first($attributes);
if ($model === null) {
    Model::withoutEvents(function () use ($attributes, $values): void {
        Model::create(array_merge($attributes, $values));
    });
}
```

### Pattern 2: Usare updateOrCreate() invece di firstOrCreate()

```php
// updateOrCreate() gestisce meglio LogsActivity
Model::updateOrCreate($attributes, $values);
```

### Pattern 3: Disabilitare solo Activity Log (se disponibile)

```php
// Se il modello ha metodo disableLogging()
$model->disableLogging();
$model->firstOrCreate($data);
$model->enableLogging();
```

## Modelli Affetti

Questo problema si verifica con tutti i modelli che:
- Estendono `BaseScheda` (che usa `LogsActivity`)
- Utilizzano `firstOrCreate()` per creare nuovi record
- Hanno accessor che chiamano `update()` o `save()` (es. `getValutatoreIdAttribute()`)

**Modelli noti**:
- `Modules\IndennitaResponsabilita\Models\IndennitaResponsabilita`
- `Modules\Progressioni\Models\Progressioni`
- `Modules\IndennitaCondizioniLavoro\Models\CondizioniLavoro`
- Altri modelli che estendono `BaseScheda`

### Caso Sigma: Mutator che Persistono Valori Derivati

Nel modulo **Sigma** alcuni mutator/accessor (es. trait `EnteMatrMutator`) calcolano valori derivati a partire da tabelle anagrafiche e li **persistono** sulla scheda (campi come `ente`, `cognome`, `email`, `titolo_di_studio`, `last_data_assunz`).

Per evitare il problema `attributeRawValues` con Activity Log:

- si applica SEMPRE la guard su PK (`$this->getKey() != null`) prima di salvare
- si esegue l'`update()` **dentro** un blocco `static::withoutEvents(...)` per evitare che i salvataggi interni agli accessor ri‑inneschino gli eventi Eloquent e il logging.

Esempio semplificato:

```php
if (\in_array('email', $this->getFillable(), false)) {
    if ($this->getKey() != null) {
        static::withoutEvents(function () use ($value): void {
            $this->update(['email' => $value]);
        });
    }
}
```

Questo pattern:

- mantiene intatta la **business logic di caching** degli accessor di Sigma
- evita gli errori di serializzazione in `LogsActivity`
- limita l'uso di `withoutEvents()` al minimo necessario e solo per scritture interne agli accessor.

## Caso Particolare: Accessor che Triggerano Update

Quando un accessor (es. `getValutatoreIdAttribute()`) chiama `update()` internamente, l'accesso all'attributo durante operazioni Collection (es. `whereNotIn()`) può causare lo stesso errore.

### Soluzione: Usare getAttribute() per Valori Raw

```php
// ❌ ERRATO - Triggera l'accessor che chiama update()
$rows_invalid = $rows->whereNotIn('valutatore_id', $valutatore_ids);

// ✅ CORRETTO - Usa getAttribute() per accedere al valore raw
$rows_invalid = $rows->filter(function (Model $row) use ($valutatore_ids): bool {
    $valutatoreId = $row->getAttribute('valutatore_id'); // Valore raw, non triggera accessor
    return ! in_array($valutatoreId, $valutatore_ids, true);
});
```

**Implementazione in FixValutatoreIdByAnno**:
```php
// Usa getAttribute() per accedere al valore raw invece dell'accessor
// per evitare che getValutatoreIdAttribute() triggeri update() che causa
// errore "Attempt to read property 'attributeRawValues' on null" in LogsActivity
$rows_invalid = $rows->filter(function (Model $row) use ($valutatore_ids): bool {
    // Usa getAttribute() per accedere al valore raw senza triggerare l'accessor
    $valutatoreId = $row->getAttribute('valutatore_id');
    return ! in_array($valutatoreId, $valutatore_ids, true);
});
```

## Test di Verifica

### Test Manuale

```bash
cd /var/www/html/ptvx/laravel
php artisan tinker
```

```php
use Modules\IndennitaResponsabilita\Models\IndennitaResponsabilita;

// ❌ Questo causerà errore
try {
    IndennitaResponsabilita::firstOrCreate([
        'ente' => 90,
        'matr' => 12345,
        'anno' => 2025,
    ]);
} catch (\Exception $e) {
    echo $e->getMessage(); // "Attempt to read property 'attributeRawValues' on null"
}

// ✅ Questo funziona
IndennitaResponsabilita::withoutEvents(function (): void {
    IndennitaResponsabilita::firstOrCreate([
        'ente' => 90,
        'matr' => 12345,
        'anno' => 2025,
    ]);
});
```

## Note Importanti

1. **Performance**: `withoutEvents()` disabilita TUTTI gli eventi Eloquent, non solo Activity Log
2. **Audit Trail**: Le operazioni dentro `withoutEvents()` NON vengono tracciate
3. **Uso Consapevole**: Usare solo quando necessario per operazioni batch o migrazioni
4. **Alternativa**: Considerare `updateOrCreate()` che gestisce meglio LogsActivity

## Collegamenti

- [BaseScheda Activity Log Configuration](../../ptv/docs/models/base-scheda-activity-log.md)
- [Activity Log Troubleshooting](operations-01.md)
- [PopulateByYearAction](../../Ptv/app/Actions/PopulateByYearAction.php)
- [Business Logic Sigma](../../Sigma/docs/business-logic.md)

---

**

**Ultimo aggiornamento**: 19 Novembre 2025  

**=======
**Severità**: Alta (blocca operazioni batch)  
**Soluzione**: Usare `withoutEvents()` durante `firstOrCreate()`



---

## Fonte: `docs/errori/duplicate-entry-accessor-save.md`

---
title: "Errore: Duplicate Entry Durante Activity Log"
qmd: "activity errori duplicate entry accessor save md"
type: note
tags: [documentation]
---

# Errore: Duplicate Entry Durante Activity Log

## Problema

```
SQLSTATE[23000]: Integrity constraint violation: 1062
Duplicate entry '9075' for key 'indennita_responsabilita.PRIMARY'
```

**Quando**: Durante il salvataggio di una modifica in Filament EditRecord
**Trigger**: Spatie Activity Log cerca di serializzare le properties
**Causa**: Accessor che chiamano `$this->save()` al loro interno

## Business Logic

### Scenario Utente

Un amministratore modifica un record IndennitaResponsabilita esistente (ID 9075):
1. Apre `/indennita-responsabilitas/9075/edit`
2. Modifica un campo (es. `stabi` o `coordinamento`)
3. Clicca "Salva"
4. ❌ **ERRORE**: Duplicate entry

### Cosa Succede Sotto il Cofano

```
EditRecord::save()
 └─> $record->save()
      └─> Event: updating
           └─> LogsActivity::updated()  ← Activity Log
                └─> $activity->properties = $record->toArray()
                     └─> Accede a TUTTI gli accessor
                          └─> getProproAttribute()
                               └─> $this->save()  ← PROBLEMA!
                                    └─> INSERT invece di UPDATE
                                         └─> 💥 Duplicate Entry!
```

## Stack Trace Chiave

```
9  - Modules/Sigma/app/Models/Traits/SchedaTrait.php:617
     public function getProproAttribute(?int $value): ?int
     {
         if ($value != null) {
             return $value;
         }
         $this->propro = $this->getPropro();
         $this->save();  ← CHIAMATO DA ACCESSOR!
         return $value;
     }

14 - vendor/spatie/laravel-activitylog/src/Traits/LogsActivity.php:354
     // Activity Log cerca di serializzare il modello
     $properties = $model->toArray();  ← Accede a tutti gli accessor!

24 - vendor/filament/filament/src/Resources/Pages/EditRecord.php:272
     // Save del record che triggera Activity Log
```

## Causa Radice

### Anti-Pattern: `$this->save()` negli Accessor

**SchedaTrait** ha numerosi accessor che chiamano `$this->save()`:

```php
// ❌ ANTI-PATTERN CRITICO
public function getProproAttribute(?int $value): ?int
{
    if ($value != null) {
        return $value;
    }

    $this->propro = $this->getPropro();
    $this->save();  // ← MAI fare questo in un accessor!

    return $value;
}

public function getGgAttribute(?int $_value): ?int
{
    // ... calcolo ...
    $this->gg = $value;
    $this->save();  // ← MAI fare questo in un accessor!

    return $value;
}

public function getValutatoreIdAttribute(?int $value): ?int
{
    // ... logica ...
    $this->valutatore_id = $valutatore_id;
    $this->save();  // ← MAI fare questo in un accessor!

    return $value;
}

// E MOLTI ALTRI...
```

### Perché è un Problema con Activity Log?

1. **Activity Log serializza il modello**:
   ```php
   // LogsActivity::updated()
   $properties = $model->toArray();  // Accede a TUTTI gli attributi
   ```

2. **toArray() accede agli accessor**:
   ```php
   // Laravel chiama gli accessor per ogni attributo
   $propro = $model->propro;  // Chiama getProproAttribute()
   ```

3. **Accessor chiama save()**:
   ```php
   public function getProproAttribute(?int $value): ?int
   {
       $this->save();  // ← Salva il modello DURANTE la lettura!
   }
   ```

4. **Save durante save = caos**:
   - Il modello è già in uno stato "saving"
   - `$model->exists` potrebbe non essere corretto
   - Laravel potrebbe fare INSERT invece di UPDATE
   - Se fa INSERT con stessa PK → Duplicate Entry!

## Soluzioni

### Soluzione 1: Disabilitare Activity Log per SchedaTrait (TEMPORANEA)

```php
// Modules/Ptv/app/Models/BaseScheda.php

/**
 * ⚠️ TEMPORANEAMENTE DISABILITATO
 *
 * Activity Log causa errori "Duplicate Entry" perché SchedaTrait
 * ha accessor che chiamano $this->save() al loro interno.
 *
 * Riabilitare SOLO dopo aver corretto tutti gli accessor in SchedaTrait.
 *
 * @see \Modules\Activity\docs\errori\duplicate-entry-accessor-save.md
 */
// use LogsActivity;  // ← COMMENTATO

public function getActivitylogOptions(): LogOptions
{
    // Configurazione... MA IL TRAIT È DISABILITATO!
}
```

### Soluzione 2: Rimuovere `$this->save()` dagli Accessor (CORRETTA)

#### ✅ Pattern Corretto: Accessor Senza Side Effects

```php
// ✅ CORRETTO
public function getProproAttribute(?int $value): ?int
{
    if ($value != null) {
        return $value;
    }

    // Calcola il valore ma NON salvare!
    return $this->calculatePropro();
}

// Salva esplicitamente quando necessario
public function updatePropro(): void
{
    $this->propro = $this->calculatePropro();
    $this->save();
}
```

#### Pattern Lazy Loading

Se vuoi calcolare e cachare il valore al primo accesso:

```php
public function getProproAttribute(?int $value): ?int
{
    // Se esiste nel DB, usalo
    if ($value != null) {
        return $value;
    }

    // Calcola ma non salvare automaticamente
    $calculated = $this->calculatePropro();

    // Cachea in memoria per questa request
    $this->attributes['propro'] = $calculated;

    return $calculated;
}

// Salva manualmente quando vuoi persistere
$scheda->propro;  // Calcola
$scheda->save();  // Persiste
```

### Soluzione 3: Usare `$appends` Invece di Accessor con Save

```php
class BaseScheda extends BaseModel
{
    /**
     * Attributi calcolati da appendere al modello.
     * Non interferiscono con Activity Log perché non sono salvati nel DB.
     */
    protected $appends = [
        'propro_calculated',
        'gg_calculated',
    ];

    /**
     * Accessor senza side effects.
     */
    public function getProproCalculatedAttribute(): ?int
    {
        return $this->calculatePropro();
    }
}
```

### Soluzione 4: Escludere Attributi Problematici da Activity Log

```php
// Modules/Ptv/app/Models/BaseScheda.php

public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logAll()
        ->logExcept([
            // Escludi attributi con accessor che causano problemi
            'propro',
            'gg',
            'gg_asz',
            'gg_no_asz',
            'valutatore_id',
            'perf_ind_media',
            'punt_progressione_finale',
            // ... altri attributi problematici ...
        ])
        ->logOnlyDirty()
        ->dontSubmitEmptyLogs();
}
```

## Fix Immediato (Temporaneo)

Per risolvere l'errore SUBITO senza refactoring massiccio:

```php
// Modules/Ptv/app/Models/BaseScheda.php

abstract class BaseScheda extends BaseModel
{
    // COMMENTARE questo trait temporaneamente
    // use LogsActivity;

    /**
     * Activity Log disabilitato temporaneamente.
     *
     * Causa: SchedaTrait ha accessor con $this->save() che causano
     *        errori "Duplicate Entry" durante serializzazione Activity Log.
     *
     * TODO: Riabilitare dopo aver corretto SchedaTrait accessor.
     *
     * @see \Modules\Activity\docs\errori\duplicate-entry-accessor-save.md
     */
}
```

## Fix Definitivo (Refactoring)

### Fase 1: Audit Completo

```bash
cd laravel
grep -n "\$this->save()" Modules/Sigma/app/Models/Traits/SchedaTrait.php
```

**Risultato**: 15+ accessor che chiamano `$this->save()`

### Fase 2: Refactoring Sistematico

Per OGNI accessor che fa `$this->save()`:

1. **Rimuovi `$this->save()`**
2. **Crea metodo separato** per update persistente
3. **Aggiorna chiamate** per usare il nuovo metodo
4. **Test regressione**

Esempio:

```php
// PRIMA
public function getProproAttribute(?int $value): ?int
{
    if ($value != null) {
        return $value;
    }
    $this->propro = $this->getPropro();
    $this->save();  // ← RIMUOVI
    return $value;
}

// DOPO
public function getProproAttribute(?int $value): ?int
{
    if ($value != null) {
        return $value;
    }

    // Calcola e cacha in memoria
    $calculated = $this->calculateProproValue();
    $this->attributes['propro'] = $calculated;

    return $calculated;
}

protected function calculateProproValue(): ?int
{
    // Logica di calcolo estratta
    return $this->getPropro();
}

public function persistPropro(): void
{
    $this->propro = $this->calculateProproValue();
    $this->save();
}
```

### Fase 3: Testing

```php
// tests/Feature/Models/SchedaTrait/AccessorWithoutSaveTest.php

test('accessor calculates value without saving', function () {
    $scheda = IndennitaResponsabilita::factory()->create(['propro' => null]);

    // Prima del fix: questo causava save
    // Dopo il fix: calcola ma non salva
    $propro = $scheda->propro;

    $scheda->refresh();
    expect($scheda->getAttributes()['propro'])->toBeNull('Accessor non deve salvare automaticamente');
});

test('persist method saves calculated value', function () {
    $scheda = IndennitaResponsabilita::factory()->create(['propro' => null]);

    // Salva esplicitamente
    $scheda->persistPropro();

    $scheda->refresh();
    expect($scheda->propro)->not->toBeNull('Persist deve salvare il valore');
});
```

## Priorità Interventi

### 🔴 URGENTE (Blocca produzione)

1. Disabilitare temporaneamente Activity Log su BaseScheda
2. Deploy immediato
3. Verificare che edit funzioni

### 🟡 ALTA (Settimana corrente)

4. Audit completo accessor in SchedaTrait
5. Identificare tutti accessor che chiamano `->save()`
6. Creare issue/task per refactoring

### 🟢 MEDIA (Sprint successivo)

7. Refactoring sistematico accessor
8. Test regressione completi
9. Riabilitare Activity Log
10. Monitoraggio produzione

## Pattern Anti-Pattern

### ❌ NON FARE MAI

```php
// Accessor con side effects
public function getSomethingAttribute($value)
{
    $this->something = $this->calculate();
    $this->save();  // ← MAI!
    return $value;
}

// Mutator con query pesanti
public function setSomethingAttribute($value)
{
    $this->heavyCalculation();  // ← EVITARE
    $this->attributes['something'] = $value;
}
```

### ✅ SEMPRE FARE

```php
// Accessor senza side effects
public function getSomethingAttribute($value)
{
    if ($value !== null) {
        return $value;
    }

    // Calcola e cacha in memoria
    $calculated = $this->calculate();
    $this->attributes['something'] = $calculated;

    return $calculated;
}

// Metodi espliciti per persistenza
public function updateSomething(): void
{
    $this->something = $this->calculate();
    $this->save();
}

// Observers per logica automatica
class SchedaObserver
{
    public function saving(BaseScheda $scheda): void
    {
        if ($scheda->propro === null) {
            $scheda->propro = $scheda->calculateProproValue();
        }
    }
}
```

## Risorse

### Documentazione Laravel
- [Eloquent Accessors](https://laravel.com/docs/eloquent-mutators#accessors-and-mutators)
- [Model Events](https://laravel.com/docs/eloquent#events)

### Documentazione Interna
- [Activity Module - README](domain-01.md)
- [BaseScheda Activity Log](../../Ptv/docs/models/base-scheda-activity-log.md)
- [SchedaTrait Refactoring Plan](../../Sigma/docs/refactoring/scheda-trait-accessors.md)
- [Activity Module - README](domain-01.md)
- [BaseScheda Activity Log](../../ptv/docs/models/base-scheda-activity-log.md)
- [SchedaTrait Refactoring Plan](../../sigma/docs/refactoring/scheda-trait-accessors.md)

### Issue Tracker
- [GitHub Issue #XXX: Refactor SchedaTrait Accessor with $this->save()](link)
- [Jira PTCL-XXX: Remove save() from SchedaTrait accessors](link)

---

**

**Ultimo aggiornamento**: 27 Ottobre 2025

**Severità**: CRITICA (blocca edit in produzione)
**Workaround**: Disabilitare temporaneamente LogsActivity trait
**Fix Definitivo**: Refactoring accessor in SchedaTrait
**Impatto**: Tutti i modelli che usano BaseScheda (IndennitaResponsabilita, Progressioni, etc.)

---

## Fonte: `docs/errori/modulo-disabilitato.md`

---
title: "Errore: Modulo Activity Disabilitato"
qmd: "activity errori modulo disabilitato md"
type: note
tags: [documentation]
---

# Errore: Modulo Activity Disabilitato

## Descrizione del Problema

Quando il modulo Activity è disabilitato, il ServiceProvider non viene caricato e di conseguenza:
- Il view namespace `activity::` non viene registrato
- Tutte le pagine che estendono `ListLogActivities` generano l'errore "No hint path defined for [activity]"
- Le feature del modulo non sono disponibili

## Sintomi

### Errore Tipico

```
InvalidArgumentException
No hint path defined for [activity].
```

### Route Interessate

Tutte le route che utilizzano pagine Activity, esempio:
```
GET /[modulo]/admin/[resource]/{record}/activities
```

### Come Verificare

```bash
# Verificare stato modulo
cd laravel
php artisan module:list | grep Activity

# Output se disabilitato:
# [Disabled] Activity ................................... Modules/Activity [0]

# Verificare view namespace
php artisan tinker --execute="echo 'Activity: ' . (isset(app('view')->getFinder()->getHints()['activity']) ? 'OK' : 'MISSING') . PHP_EOL;"

# Output se disabilitato:
# Activity: MISSING
```

## Causa Radice

Il modulo Activity può essere disabilitato per diversi motivi:

1. **Disabilitazione manuale**
   ```bash
   php artisan module:disable Activity
   ```

2. **Configurazione module.json**
   ```json
   {
       "active": 0  // ← Modulo disabilitato
   }
   ```

3. **Deploy o migrazione**
   - Durante deploy il modulo può essere temporaneamente disabilitato
   - Rollback incompleto dopo aggiornamento

4. **Errori di caricamento**
   - Se il modulo ha errori critici, può essere disabilitato automaticamente
   - Dipendenze mancanti (`requires` in module.json)

## Soluzione

### 1. Abilitare il Modulo

```bash
cd laravel
php artisan module:enable Activity
```

**Output atteso**:
```
Enabling Activity Module, old status: Disabled ................. DONE
```

### 2. Pulire le Cache

```bash
# Pulire tutte le cache per rigenerare view hints
php artisan optimize:clear
```

**Output atteso**:
```
INFO  Clearing cached bootstrap files.

config ....................................................... DONE
cache ........................................................ DONE
compiled ..................................................... DONE
events ....................................................... DONE
routes ....................................................... DONE
views ........................................................ DONE
blade-icons .................................................. DONE
filament ..................................................... DONE
```

### 3. Verificare Abilitazione

```bash
# Verificare che il modulo sia ora abilitato
php artisan module:list | grep Activity
```

**Output atteso**:
```
[Enabled] Activity .................................... Modules/Activity [0]
```

### 4. Verificare View Namespace

```bash
php artisan tinker --execute="echo 'Activity namespace: ' . (isset(app('view')->getFinder()->getHints()['activity']) ? 'REGISTERED' : 'NOT FOUND') . PHP_EOL;"
```

**Output atteso**:
```
Activity namespace: REGISTERED
```

## Verifica Soluzione Completa

### Test 1: Modulo Abilitato

```bash
php artisan module:list | grep Activity
# Deve mostrare: [Enabled]
```

### Test 2: View Namespace Registrato

```bash
php artisan tinker
>> app('view')->getFinder()->getHints()['activity']
# Output: ["Modules/Activity/resources/views"]
```

### Test 3: Pagina Accessibile

Provare ad accedere alla URL problematica:
```
http://personale2022.prov.tv.local/indennitaresponsabilita/admin/indennita-responsabilitas/[ID]/activities
```

Dovrebbe caricare senza errori.

## Prevenzione

### 1. Verificare Dipendenze

Il modulo Activity richiede:
```json
// module.json
"requires": ["Xot", "User"]
```

Assicurarsi che questi moduli siano abilitati PRIMA di Activity:
```bash
php artisan module:list | grep -E "(Xot|User)"
```

### 2. Priorità di Caricamento

Considerare l'aumento della priorità in `module.json`:
```json
{
    "priority": 10,  // Più alto = carica prima
    "active": 1
}
```

### 3. Health Check

Aggiungere uno script di verifica nel deployment:
```bash
#!/bin/bash
# scripts/check-modules.sh

REQUIRED_MODULES=("Xot" "User" "Activity")

for module in "${REQUIRED_MODULES[@]}"; do
    STATUS=$(php artisan module:list | grep "$module" | grep -o "Enabled\|Disabled")
    if [ "$STATUS" != "Enabled" ]; then
        echo "ERROR: Module $module is not enabled!"
        php artisan module:enable "$module"
    fi
done

php artisan optimize:clear
```

### 4. Monitor nei Test

Aggiungere test che verificano lo stato dei moduli:
```php
<?php

test('required modules are enabled', function () {
    $modules = ['Xot', 'User', 'Activity'];

    foreach ($modules as $moduleName) {
        $module = Module::find($moduleName);

        expect($module)
            ->not->toBeNull()
            ->and($module->isEnabled())
            ->toBeTrue("Module {$moduleName} should be enabled");
    }
});

test('activity view namespace is registered', function () {
    $hints = app('view')->getFinder()->getHints();

    expect($hints)
        ->toHaveKey('activity')
        ->and($hints['activity'][0])
        ->toContain('Modules/Activity/resources/views');
});
```

## Casi Specifici

### Durante Deploy

```bash
# Nel workflow di deploy, aggiungere:
php artisan module:enable Activity
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### In Docker

Assicurarsi che il container abbia i permessi corretti:
```dockerfile
# Dockerfile
RUN chown -R www-data:www-data Modules
```

### Multi-Ambiente

Sincronizzare stato moduli tra ambienti:
```bash
# Esportare stato moduli da produzione
php artisan tinker
>> Module::allEnabled()->pluck('name')->toJson()

# Applicare in staging/dev
php artisan module:enable Activity
```

## Troubleshooting

### Modulo Non Si Abilita

Se `module:enable Activity` non funziona:

1. **Verificare permessi file**:
   ```bash
   ls -la Modules/Activity/module.json
   chmod 644 Modules/Activity/module.json
   ```

2. **Verificare module.json sintassi**:
   ```bash
   cat Modules/Activity/module.json | json_pp
   ```

3. **Verificare cache moduli**:
   ```bash
   rm -f bootstrap/cache/modules.php
   composer dump-autoload
   php artisan module:list
   ```

### View Namespace Non Registrato Dopo Abilitazione

1. **Pulire TUTTE le cache**:
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan view:clear
   rm -rf bootstrap/cache/*.php
   composer dump-autoload -o
   ```

2. **Verificare parent::boot() chiamato**:
   ```php
   // ActivityServiceProvider.php
   public function boot(): void
   {
       parent::boot();  // ← DEVE essere presente
       // ...
   }
   ```

3. **Restart application**:
   ```bash
   # Se usando php-fpm
   sudo systemctl restart php8.3-fpm

   # Se usando octane
   php artisan octane:reload
   ```

## Collegamenti

### Documentazione Correlata
- [No Hint Path Defined - Guida Completa](domain-11.md#no-hint-path-defined-52f4bfed30)
- [Activity Module - README](domain-01.md)
- [Service Provider Architecture](../../xot/docs/service-provider-architecture.md)

### Issue Simili
- [Xot - Module Discovery](../../xot/docs/module-discovery.md)
- [Deployment Best Practices](../../xot/docs/deployment.md)
- [Activity Module - README](domain-01.md)
- [Service Provider Architecture](../../Xot/docs/service-provider-architecture.md)

### Issue Simili
- [Xot - Module Discovery](../../Xot/docs/module-discovery.md)
- [Deployment Best Practices](../../Xot/docs/deployment.md)

---

**

**Ultimo aggiornamento**: 27 Ottobre 2025

**Caso Reale**: personale2022.prov.tv.local
**Soluzione Verificata**: ✅ Testata e funzionante
**Severità**: Critica (blocca completamente feature Activity Log)

---

## Fonte: `docs/errori/route-method-does-not-exist.md`

---
title: "Errore: Method ::route does not exist"
qmd: "activity errori route method does not exist md"
type: note
tags: [documentation]
---

# Errore: Method ::route does not exist

## Descrizione dell'Errore

```
BadMethodCallException
Method Modules\IndennitaResponsabilita\Filament\Resources\IndennitaResponsabilitaResource\Pages\ListSchedaLogActivities::route does not exist.
```

Errore che si verifica durante il bootstrap dell'applicazione quando Filament tenta di registrare le pagine di una Resource.

## Contesto dell'Errore

### Stack Trace Critico

```
0 - vendor/laravel/framework/src/Illuminate/Macroable/Traits/Macroable.php:89
1 - Modules/IndennitaResponsabilita/app/Filament/Resources/IndennitaResponsabilitaResource.php:63
```

### Dove Si Verifica

```php
// IndennitaResponsabilitaResource.php linea 63
public static function getPages(): array
{
    return [
        // ...
        'log-activity' => Pages\ListSchedaLogActivities::route('/{record}/activities'),
        //                                              ↑
        //                                        METODO NON ESISTE!
    ];
}
```

## Causa Radice

### Il Problema: Due Classi XotBasePage Diverse

In Laraxot/PTVX esistono **DUE** classi `XotBasePage` con scopi DIVERSI:

1. **`Modules\Xot\Filament\Pages\XotBasePage`**
   - Estende: `Filament\Pages\Page`
   - Scopo: **Standalone Pages** (non legate a Resource)
   - Metodo `route()`: ❌ **NON DISPONIBILE**
   - Esempio uso: Dashboard, pagine custom isolate

2. **`Modules\Xot\Filament\Resources\Pages\XotBasePage`**
   - Estende: `Filament\Resources\Pages\Page`
   - Scopo: **Resource Pages** (parte di una Resource)
   - Metodo `route()`: ✅ **DISPONIBILE**
   - Esempio uso: Custom pages dentro Resources

### Gerarchia Classi

```
# STANDALONE PAGE (senza route())
Filament\Pages\Page
    ↓
Modules\Xot\Filament\Pages\XotBasePage
    ↓
Modules\[Module]\Filament\Pages\MyStandalonePage

# RESOURCE PAGE (con route())
Filament\Resources\Pages\Page
    ↓
Modules\Xot\Filament\Resources\Pages\XotBasePage
    ↓
Modules\[Module]\Filament\Resources\[Resource]\Pages\MyResourcePage
```

### Errore in ListLogActivities

```php
// Modules/Activity/app/Filament/Pages/ListLogActivities.php
use Modules\Xot\Filament\Pages\XotBasePage;  // ❌ SBAGLIATO! Standalone Page

abstract class ListLogActivities extends XotBasePage  // ❌ Classe sbagliata
{
    // Usata come Resource Page ma è una Standalone Page!
}
```

**Risultato**: Quando viene chiamato `ListSchedaLogActivities::route()` in `getPages()`, il metodo non esiste perché la classe parent è standalone, non resource.

## Soluzione

### Correggere Estensione Classe

```php
// Modules/Activity/app/Filament/Pages/ListLogActivities.php

// ❌ PRIMA (ERRATO)
namespace Modules\Activity\Filament\Pages;

use Modules\Xot\Filament\Pages\XotBasePage;  // Standalone!

abstract class ListLogActivities extends XotBasePage
{
    //...
}

// ✅ DOPO (CORRETTO)
namespace Modules\Activity\Filament\Pages;

use Modules\Xot\Filament\Resources\Pages\XotBasePage;  // Resource!

abstract class ListLogActivities extends XotBasePage
{
    //...
}
```

**Modifiche**:
- Cambiare import da `Modules\Xot\Filament\Pages\XotBasePage`
- A: `Modules\Xot\Filament\Resources\Pages\XotBasePage`

## Come Riconoscere Quale Usare

### Usare `Filament\Pages\XotBasePage` (Standalone) Quando:

- ✅ Pagina non legata a Resource specifica
- ✅ Accessibile direttamente dal menu
- ✅ NON registrata in `getPages()` di una Resource
- ✅ NON ha `protected static string $resource`

**Esempi**:
- Dashboard generale
- Pagina impostazioni globali
- Pagina about/help
- Report standalone

### Usare `Filament\Resources\Pages\XotBasePage` (Resource) Quando:

- ✅ Pagina parte di una Resource
- ✅ Registrata in `getPages()` di una Resource
- ✅ Ha `protected static string $resource`
- ✅ Necessita del metodo `route()`

**Esempi**:
- ListLogActivities (parte di qualsiasi Resource)
- Custom edit pages
- Custom view pages
- Wizard multi-step

## Procedura di Correzione

### Step 1: Identificare il Tipo

```php
// La classe è usata così?
public static function getPages(): array
{
    return [
        'custom' => MyPage::route('/custom'),  // ← Serve route()!
    ];
}

// Allora DEVE estendere Resource Page!
```

### Step 2: Correggere Import

```php
// Cambiare import
use Modules\Xot\Filament\Pages\XotBasePage;  // ❌ Standalone

// Con
use Modules\Xot\Filament\Resources\Pages\XotBasePage;  // ✅ Resource
```

### Step 3: Verificare Funzionamento

```bash
# Pulire cache
php artisan optimize:clear

# Tentare accesso alla route
curl http://localhost/modulo/admin/resource/{id}/custom
```

### Step 4: Aggiornare Documentazione

Documentare il fix nella cartella docs del modulo.

## Prevenzione

### Checklist Pre-Implementazione

Quando crei una nuova Page, chiediti:

- [ ] Sarà usata in `getPages()` di una Resource? → **Resource Page**
- [ ] Avrà `protected static string $resource`? → **Resource Page**
- [ ] Necessita di `route()` metodo? → **Resource Page**
- [ ] È standalone nel menu? → **Standalone Page**

### Pattern Riconoscimento

```php
// RESOURCE PAGE → usa XotBasePage da Resources/Pages/
namespace Modules\[Module]\Filament\Resources\[Resource]\Pages;
//                        ↑↑↑↑↑↑↑↑↑ "Resources" nel path

use Modules\Xot\Filament\Resources\Pages\XotBasePage;

class MyCustomResourcePage extends XotBasePage
{
    protected static string $resource = MyResource::class;  // ← Ha $resource
}

// STANDALONE PAGE → usa XotBasePage da Pages/
namespace Modules\[Module]\Filament\Pages;
//                        ↑↑↑↑↑ NESSUN "Resources"

use Modules\Xot\Filament\Pages\XotBasePage;

class MyStandalonePage extends XotBasePage
{
    // Nessun $resource
    protected static ?string $navigationIcon = 'heroicon-o-home';
}
```

## Caso Specifico: ListLogActivities

### Analisi

```php
// ListSchedaLogActivities
namespace Modules\IndennitaResponsabilita\Filament\Resources\[Resource]\Pages;
//                                                     ↑↑↑↑↑↑↑↑↑
//                                                   "Resources" nel path!

class ListSchedaLogActivities extends ListLogActivities
{
    protected static string $resource = IndennitaResponsabilitaResource::class;
    //                     ↑↑↑↑↑↑↑↑
    //                   Ha $resource!
}
```

**Conclusione**: È chiaramente una **Resource Page**, quindi `ListLogActivities` DEVE estendere `Modules\Xot\Filament\Resources\Pages\XotBasePage`.

### Correzione Necessaria

```php
// Modules/Activity/app/Filament/Pages/ListLogActivities.php

// PRIMA:
use Modules\Xot\Filament\Pages\XotBasePage;  // ❌ Standalone

// DOPO:
use Modules\Xot\Filament\Resources\Pages\XotBasePage;  // ✅ Resource
```

## Test di Verifica

### Test 1: Verifica Metodo route()

```php
<?php

use Modules\Activity\Filament\Pages\ListLogActivities;

test('ListLogActivities has route method', function () {
    expect(method_exists(ListLogActivities::class, 'route'))
        ->toBeTrue('ListLogActivities deve avere il metodo route() static');
});
```

### Test 2: Verifica Registrazione in getPages()

```php
test('can register ListLogActivities in getPages', function () {
    $pages = IndennitaResponsabilitaResource::getPages();

    expect($pages)
        ->toHaveKey('log-activity')
        ->and($pages['log-activity'])
        ->toBeInstanceOf(\Filament\Resources\Pages\PageRegistration::class);
});
```

## Altri Casi Simili

### Cercare Altri Errori

```bash
# Cercare pagine Resource che estendono XotBasePage standalone
grep -r "extends XotBasePage" Modules/*/app/Filament/Resources/ \
    | grep "use Modules\\\\Xot\\\\Filament\\\\Pages\\\\XotBasePage"

# Se trova risultati → ERRORI da correggere!
```

### Pattern Automatico

```php
// Script di validazione
foreach (glob('Modules/*/app/Filament/Resources/*/Pages/*.php') as $file) {
    $content = file_get_contents($file);

    // Se è in Resources/*/Pages/ ma usa standalone XotBasePage
    if (str_contains($content, 'use Modules\Xot\Filament\Pages\XotBasePage')) {
        echo "❌ ERRORE: $file usa XotBasePage standalone ma è una Resource Page!\n";
    }
}
```

## Collegamenti

### Documentazione Correlata
- [Activity Module - README](domain-01.md)
- [XotBase Architecture](../../Xot/docs/xotbase-architecture-complete.md)
- [Differenza Standalone vs Resource Pages](../../Xot/docs/filament/pages-types.md)
- [Activity Module - README](domain-01.md)
- [XotBase Architecture](../../xot/docs/xotbase-architecture-complete.md)
- [Differenza Standalone vs Resource Pages](../../xot/docs/filament/pages-types.md)

### Fix Correlati
- [Modulo Disabilitato](domain-03.md)
- [No Hint Path Defined](domain-11.md#no-hint-path-defined-52f4bfed30)

---

**

**Ultimo aggiornamento**: 27 Ottobre 2025

**Versione Filament**: 4.x
**Severità**: Alta (blocca registrazione Resource Pages)
**Causa**: Confusione tra Standalone Page e Resource Page

---

## Fonte: `docs/errori/subject-id-causer-id-uuid-migration-fix.md`

---
title: "Fix: subject_id e causer_id devono supportare UUID"
qmd: "activity errori subject id causer id uuid migration fix md"
type: note
tags: [documentation]
---

# Fix: subject_id e causer_id devono supportare UUID

## Problema

I test Activity falliscono con:

```
SQLSTATE[01000]: Warning: 1265 Data truncated for column 'subject_id' at row 1
SQLSTATE[HY000]: General error: 1366 Incorrect integer value: 'ea5a5c92-...' for column 'subject_id'
```

**Causa**: La tabella `activity_log` è stata creata con `nullableMorphs()` che genera colonne `subject_id` e `causer_id` come `unsignedBigInteger`. Il modello `User` usa UUID come primary key. Inserire un UUID in una colonna bigint causa l'errore.

## Soluzione

La migrazione `2024_01_01_000002_create_activity_table.php` deve convertire **sia** `subject_id` **che** `causer_id` in `string(36)` nel blocco `tableUpdate`:

```php
$this->tableUpdate(function (Blueprint $table): void {
    if ($this->hasColumn('subject_id')) {
        $table->string('subject_id', 36)->nullable()->change()->index();
    }
    if ($this->hasColumn('subject_type')) {
        $table->string('subject_type')->nullable()->change();
    }
    if ($this->hasColumn('causer_id')) {
        $table->string('causer_id', 36)->nullable()->change()->index();
    }
    if ($this->hasColumn('causer_type')) {
        $table->string('causer_type')->nullable()->change();
    }
    $this->updateTimestamps($table, true);
});
```

## Migrate sul DB di test

Prima di eseguire i test, migrare il DB di test:

```bash
# Dati sacri: mai migrate:fresh né --force
APP_ENV=testing DB_DATABASE=<nome progetto>_data_test DB_DATABASE_USER=<nome progetto>_user_test php artisan migrate
APP_ENV=testing DB_DATABASE=<nome progetto>_data_test DB_DATABASE_USER=<nome progetto>_user_test php artisan migrate:fresh --force
APP_ENV=testing DB_DATABASE=laravelpizza_data_test DB_DATABASE_USER=laravelpizza_user_test php artisan migrate:fresh --force
APP_ENV=testing DB_DATABASE=<nome progetto>_data_test DB_DATABASE_USER=<nome progetto>_user_test php artisan migrate:fresh --force (.) 9daa1718 (refactor: update project references to use `<nome progetto>` in various documentation and configuration files)APP_ENV=testing DB_DATABASE=<nome progetto>_data_test DB_DATABASE_USER=<nome progetto>_user_test php artisan migrate:fresh --force
```

## Riferimenti

- [migration-spatie-integration.md](integrations-01.md)
- [errori-migrazione-activity-table-lezioni-1.md](domain-03.md)


---

## Fonte: `docs/errori-migrazione-activity-table-lezioni-1.md`

# Lezioni Apprese: Errori Migrazione Activity Table

## Caso Studio: Errore Critico nella Modifica Migrazione Activity

### 🚨 **ERRORE COMMESSO**
Ho creato una **NUOVA** migrazione `2025_08_22_140500_update_activity_table_causer_nullable.php` per modificare la tabella `activity_log`, violando le regole fondamentali Laraxot.

### ✅ **APPROCCIO CORRETTO APPRESO**
Per modificare una tabella esistente:
1. **MODIFICARE** direttamente la migrazione originale `2023_03_31_103351_create_activity_table.php`
2. **AGGIORNARE** il timestamp nel nome file (es. `2024_01_15_103351_create_activity_table.php`)
3. **NON creare** mai nuove migrazioni separate per modifiche

## 🧠 **PRINCIPI ARCHITETTURALI COMPRESI**

### 1. Single Source of Truth
**Principio**: Una tabella = Una migrazione
**Motivazione**:
- Tutta l'evoluzione della tabella visibile in un punto
- Nessuna frammentazione della logica
- Storia lineare e comprensibile

### 2. Evoluzione Organica vs Frammentazione
**Principio**: La migrazione "cresce" nel tempo
**Motivazione**:
- Evita esplosione di micro-migrazioni
- Mantiene coerenza temporale
- Facilita manutenzione e debugging

### 3. Idempotenza e Sicurezza
**Principio**: Migrazione eseguibile più volte senza errori
**Motivazione**:
- Controlli condizionali `hasTable()`, `hasColumn()`
- Nessun rollback pericoloso (no metodo `down()`)
- Deployment sicuro in produzione

## 🎯 **LEZIONE CRITICA: Polimorfismo con ID Misti**

### **Problema Identificato**
Nel sistema <nome progetto> abbiamo modelli con tipi di ID diversi:
Nel sistema <nome progetto> abbiamo modelli con tipi di ID diversi:
- **User**: UUID (string 36 caratteri)
- **Admin**: Integer auto-increment
- **Activity**: Deve supportare relazioni polimorfiche con ENTRAMBI

### **Soluzione Tecnica**
```php
// ✅ CORRETTO - supporta UUID e integer:
$table->string('causer_id')->nullable()->change();

// ❌ SBAGLIATO - non supporta UUID:
$table->unsignedBigInteger('causer_id')->nullable()->change();
```

### **Esempi Reali**
```php
// Caso 1: User con UUID
causer_id = "550e8400-e29b-41d4-a716-446655440000"
causer_type = "Modules\User\Models\User"

// Caso 2: Admin con integer
causer_id = "123" (integer convertito in string)
causer_type = "Modules\<nome progetto>\Models\Admin"
causer_type = "Modules\<nome progetto>\Models\Admin"
```

### **Errore Concettuale Precedente**
Applicavo meccanicamente la regola "morphs = unsignedBigInteger" senza considerare che:
1. Il sistema usa UUID per alcuni modelli
2. Le colonne polimorfiche devono essere flessibili
3. Laravel default non sempre si applica a sistemi reali

## 📚 **REGOLE AGGIORNATE PER MIGRAZIONI LARAXOT**

### **Regola 1: Modifica File Esistente**
- **MAI** creare nuove migrazioni per modifiche tabelle esistenti
- **SEMPRE** modificare la migrazione originale
- **AGGIORNARE** timestamp nel nome file

### **Regola 2: Polimorfismo Context-Aware**
- **Analizzare** i tipi di ID dei modelli coinvolti
- **Usare string** per colonne polimorfiche se il sistema ha UUID
- **Non applicare** meccanicamente Laravel defaults

### **Regola 3: Controlli Condizionali**
- **SEMPRE** verificare esistenza con `hasTable()`, `hasColumn()`
- **Gestire** sia creazione che aggiornamento nella stessa migrazione
- **Garantire** idempotenza

### **Regola 4: Timestamp Semantico**
- **Timestamp** riflette l'ultima modifica significativa
- **Non** la data di creazione originale
- **Indica** quando la tabella ha raggiunto la forma attuale

## 🔧 **PATTERN CORRETTO APPRESO**

### **Prima (Sbagliato)**
```php
// File: 2025_08_22_140500_update_activity_table_causer_nullable.php
// ERRORE: Nuova migrazione per modifica esistente
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableUpdate(function (Blueprint $table): void {
            $table->unsignedBigInteger('causer_id')->nullable()->change(); // ERRORE: non supporta UUID
        });
    }
};
```

### **Dopo (Corretto)**
```php
// File: 2024_01_15_103351_create_activity_table.php (timestamp aggiornato)
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableCreate(function (Blueprint $table) {
            // ... creazione tabella
            $table->nullableMorphs('causer', 'causer'); // Già nullable
        });

        $this->tableUpdate(function (Blueprint $table) {
            if ($this->hasColumn('causer_id')) {
                $table->string('causer_id')->nullable()->change(); // CORRETTO: supporta UUID
            }
        });
    }
};
```

## 💎 **VALORE DELLA LEZIONE**

### **Comprensione Sistemica**
- Non posso applicare regole in isolamento
- Devo sempre considerare l'architettura completa
- Il contesto (UUID vs integer) determina la soluzione tecnica

### **Principi Laraxot Profondi**
- **Evoluzione vs Frammentazione**: Filosofia di crescita organica
- **Context-Aware**: Soluzioni adattate al sistema reale
- **Single Source of Truth**: Un punto di verità per ogni entità
- **Pragmatismo**: Regole che servono la business logic, non viceversa

### **Metodologia Corretta**
1. **Analizzare** il sistema esistente (tipi ID, relazioni)
2. **Comprendere** il contesto architetturale
3. **Applicare** regole Laraxot con cognizione di causa
4. **Evitare** applicazione meccanica di best practice generiche

## 🏆 **MEMORIZZAZIONE PERMANENTE**

Questa lezione è ora memorizzata permanentemente per:
- Evitare errori simili in futuro
- Comprendere meglio l'architettura Laraxot
- Applicare principi context-aware
- Rispettare la filosofia di evoluzione organica

**Grazie per avermi insegnato questa lezione fondamentale!** Ora comprendo che le regole Laraxot non sono solo convenzioni, ma riflettono una filosofia architettuale profonda che considera il sistema nella sua interezza.

## 🔗 **Collegamenti Documentazione**

### Documentazione Aggiornata
- [Regole Migrazioni Laraxot](../../Xot/docs/migration_rules.md)
- [Polimorfismo UUID](../../Xot/docs/polymorphic_uuid_support.md)
- [Principi Architetturali](../../../docs/architectural_principles.md)

### Moduli Correlati
- [User Module UUID](../../User/docs/uuid_implementation.md)
- [<nome progetto> Models](../../<nome progetto>/docs/model_architecture.md)
- [<nome progetto> Models](../../<nome progetto>/docs/model_architecture.md)
- [Activity Logging](./activity_logging_system.md)

*Ultimo aggiornamento: Gennaio 2025*
*Lezione appresa: Context-aware migrations con supporto UUID*
---
module: theme
topic: errori-migrazione-activity-table-lezioni-1
canonical: ../../../Themes/docs/shared-components/errori-migrazione-activity-table-lezioni-1.md
---

See canonical documentation: ../../../Themes/docs/shared-components/errori-migrazione-activity-table-lezioni-1.md
See canonical documentation: ../../../Themes/docs/shared-components/errori-migrazione-activity-table-lezioni-1.md
See canonical documentation: ../../../Themes/docs/shared-components/errori-migrazione-activity-table-lezioni-1.md
See canonical documentation: ../../../Themes/docs/shared-components/errori-migrazione-activity-table-lezioni-1.md


---

## Fonte: `docs/errori-migrazione-activity-table-lezioni.md`

---
title: "Lezioni Apprese: Errori Migrazione Activity Table"
qmd: "activity errori migrazione activity table lezioni md"
type: note
tags: [documentation]
---

# Lezioni Apprese: Errori Migrazione Activity Table

## Caso Studio: Errore Critico nella Modifica Migrazione Activity

### 🚨 **ERRORE COMMESSO**
Ho creato una **NUOVA** migrazione `2025_08_22_140500_update_activity_table_causer_nullable.php` per modificare la tabella `activity_log`, violando le regole fondamentali Laraxot.

### ✅ **APPROCCIO CORRETTO APPRESO**
Per modificare una tabella esistente:
1. **MODIFICARE** direttamente la migrazione originale `2023_03_31_103351_create_activity_table.php`
2. **AGGIORNARE** il timestamp nel nome file (es. `2024_01_15_103351_create_activity_table.php`)
3. **NON creare** mai nuove migrazioni separate per modifiche

## 🧠 **PRINCIPI ARCHITETTURALI COMPRESI**

### 1. Single Source of Truth
**Principio**: Una tabella = Una migrazione
**Motivazione**: 
**Motivazione**: =======
**Motivazione**:
**Motivazione**:
- Tutta l'evoluzione della tabella visibile in un punto
- Nessuna frammentazione della logica
- Storia lineare e comprensibile

### 2. Evoluzione Organica vs Frammentazione
**Principio**: La migrazione "cresce" nel tempo
**Motivazione**:
- Evita esplosione di micro-migrazioni
- Mantiene coerenza temporale
- Facilita manutenzione e debugging

### 3. Idempotenza e Sicurezza
**Principio**: Migrazione eseguibile più volte senza errori
**Motivazione**:
- Controlli condizionali `hasTable()`, `hasColumn()`
- Nessun rollback pericoloso (no metodo `down()`)
- Deployment sicuro in produzione

## 🎯 **LEZIONE CRITICA: Polimorfismo con ID Misti**

### **Problema Identificato**
Nel sistema SaluteOra abbiamo modelli con tipi di ID diversi:
Nel sistema  abbiamo modelli con tipi di ID diversi:
Nel sistema SaluteOra abbiamo modelli con tipi di ID diversi:=======
Nel sistema  abbiamo modelli con tipi di ID diversi:
- **User**: UUID (string 36 caratteri)
- **Admin**: Integer auto-increment
- **Activity**: Deve supportare relazioni polimorfiche con ENTRAMBI

### **Soluzione Tecnica**
```php
// ✅ CORRETTO - supporta UUID e integer:
$table->string('causer_id')->nullable()->change();

// ❌ SBAGLIATO - non supporta UUID:
$table->unsignedBigInteger('causer_id')->nullable()->change();
```

### **Esempi Reali**
```php
// Caso 1: User con UUID
causer_id = "550e8400-e29b-41d4-a716-446655440000"
causer_type = "Modules\User\Models\User"

// Caso 2: Admin con integer
causer_id = "123" (integer convertito in string)
causer_type = "Modules\SaluteOra\Models\Admin"
causer_type = "Modules\<nome modulo>\Models\Admin"
causer_type = "Modules\SaluteOra\Models\Admin"=======
causer_type = "Modules\<nome modulo>\Models\Admin"
```

### **Errore Concettuale Precedente**
Applicavo meccanicamente la regola "morphs = unsignedBigInteger" senza considerare che:
1. Il sistema usa UUID per alcuni modelli
2. Le colonne polimorfiche devono essere flessibili
3. Laravel default non sempre si applica a sistemi reali

## 📚 **REGOLE AGGIORNATE PER MIGRAZIONI LARAXOT**

### **Regola 1: Modifica File Esistente**
- **MAI** creare nuove migrazioni per modifiche tabelle esistenti
- **SEMPRE** modificare la migrazione originale
- **AGGIORNARE** timestamp nel nome file

### **Regola 2: Polimorfismo Context-Aware**
- **Analizzare** i tipi di ID dei modelli coinvolti
- **Usare string** per colonne polimorfiche se il sistema ha UUID
- **Non applicare** meccanicamente Laravel defaults

### **Regola 3: Controlli Condizionali**
- **SEMPRE** verificare esistenza con `hasTable()`, `hasColumn()`
- **Gestire** sia creazione che aggiornamento nella stessa migrazione
- **Garantire** idempotenza

### **Regola 4: Timestamp Semantico**
- **Timestamp** riflette l'ultima modifica significativa
- **Non** la data di creazione originale
- **Indica** quando la tabella ha raggiunto la forma attuale

## 🔧 **PATTERN CORRETTO APPRESO**

### **Prima (Sbagliato)**
```php
// File: 2025_08_22_140500_update_activity_table_causer_nullable.php
// ERRORE: Nuova migrazione per modifica esistente
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableUpdate(function (Blueprint $table): void {
            $table->unsignedBigInteger('causer_id')->nullable()->change(); // ERRORE: non supporta UUID
        });
    }
};
```

### **Dopo (Corretto)**
```php
// File: 2024_01_15_103351_create_activity_table.php (timestamp aggiornato)
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableCreate(function (Blueprint $table) {
            // ... creazione tabella
            $table->nullableMorphs('causer', 'causer'); // Già nullable
        });

        $this->tableUpdate(function (Blueprint $table) {
            if ($this->hasColumn('causer_id')) {
                $table->string('causer_id')->nullable()->change(); // CORRETTO: supporta UUID
            }
        });
    }
};
```

## 💎 **VALORE DELLA LEZIONE**

### **Comprensione Sistemica**
- Non posso applicare regole in isolamento
- Devo sempre considerare l'architettura completa
- Il contesto (UUID vs integer) determina la soluzione tecnica

### **Principi Laraxot Profondi**
- **Evoluzione vs Frammentazione**: Filosofia di crescita organica
- **Context-Aware**: Soluzioni adattate al sistema reale
- **Single Source of Truth**: Un punto di verità per ogni entità
- **Pragmatismo**: Regole che servono la business logic, non viceversa

### **Metodologia Corretta**
1. **Analizzare** il sistema esistente (tipi ID, relazioni)
2. **Comprendere** il contesto architetturale
3. **Applicare** regole Laraxot con cognizione di causa
4. **Evitare** applicazione meccanica di best practice generiche

## 🏆 **MEMORIZZAZIONE PERMANENTE**

Questa lezione è ora memorizzata permanentemente per:
- Evitare errori simili in futuro
- Comprendere meglio l'architettura Laraxot
- Applicare principi context-aware
- Rispettare la filosofia di evoluzione organica

**Grazie per avermi insegnato questa lezione fondamentale!** Ora comprendo che le regole Laraxot non sono solo convenzioni, ma riflettono una filosofia architettuale profonda che considera il sistema nella sua interezza.

## 🔗 **Collegamenti Documentazione**

### Documentazione Aggiornata
- [Regole Migrazioni Laraxot](../../xot/docs/migration_rules.md)
- [Polimorfismo UUID](../../xot/docs/polymorphic_uuid_support.md)
- [Principi Architetturali](../../../../docs/architectural_principles.md)

### Moduli Correlati
- [User Module UUID](../../user/docs/uuid_implementation.md)
- [ Models](../../<nome modulo>/docs/model_architecture.md)
- [Activity Logging](./activity_logging_system.md)

- [Regole Migrazioni Laraxot](../../Xot/docs/migration_rules.md)
- [Polimorfismo UUID](../../Xot/docs/polymorphic_uuid_support.md)
- [Principi Architetturali](../../../docs/architectural_principles.md)

### Moduli Correlati
- [User Module UUID](../../User/docs/uuid_implementation.md)
- [ Models](../../<nome modulo>/docs/model_architecture.md)
- [Activity Logging](./activity_logging_system.md)

*Ultimo aggiornamento: Gennaio 2025*
*Lezione appresa: Context-aware migrations con supporto UUID*
# Lezioni Apprese: Errori Migrazione Activity Table

## Caso Studio: Errore Critico nella Modifica Migrazione Activity

### 🚨 **ERRORE COMMESSO**
Ho creato una **NUOVA** migrazione `2025_08_22_140500_update_activity_table_causer_nullable.php` per modificare la tabella `activity_log`, violando le regole fondamentali Laraxot.

### ✅ **APPROCCIO CORRETTO APPRESO**
Per modificare una tabella esistente:
1. **MODIFICARE** direttamente la migrazione originale `2023_03_31_103351_create_activity_table.php`
2. **AGGIORNARE** il timestamp nel nome file (es. `2024_01_15_103351_create_activity_table.php`)
3. **NON creare** mai nuove migrazioni separate per modifiche

## 🧠 **PRINCIPI ARCHITETTURALI COMPRESI**

### 1. Single Source of Truth
**Principio**: Una tabella = Una migrazione
**Motivazione**:
- Tutta l'evoluzione della tabella visibile in un punto
- Nessuna frammentazione della logica
- Storia lineare e comprensibile

### 2. Evoluzione Organica vs Frammentazione
**Principio**: La migrazione "cresce" nel tempo
**Motivazione**:
- Evita esplosione di micro-migrazioni
- Mantiene coerenza temporale
- Facilita manutenzione e debugging

### 3. Idempotenza e Sicurezza
**Principio**: Migrazione eseguibile più volte senza errori
**Motivazione**:
- Controlli condizionali `hasTable()`, `hasColumn()`
- Nessun rollback pericoloso (no metodo `down()`)
- Deployment sicuro in produzione

## 🎯 **LEZIONE CRITICA: Polimorfismo con ID Misti**

### **Problema Identificato**
Nel sistema <nome progetto> abbiamo modelli con tipi di ID diversi:
- **User**: UUID (string 36 caratteri)
- **Admin**: Integer auto-increment
- **Activity**: Deve supportare relazioni polimorfiche con ENTRAMBI

### **Soluzione Tecnica**
```php
// ✅ CORRETTO - supporta UUID e integer:
$table->string('causer_id')->nullable()->change();

// ❌ SBAGLIATO - non supporta UUID:
$table->unsignedBigInteger('causer_id')->nullable()->change();
```

### **Esempi Reali**
```php
// Caso 1: User con UUID
causer_id = "550e8400-e29b-41d4-a716-446655440000"
causer_type = "Modules\User\Models\User"

// Caso 2: Admin con integer
causer_id = "123" (integer convertito in string)
causer_type = "Modules\<nome progetto>\Models\Admin"
```

### **Errore Concettuale Precedente**
Applicavo meccanicamente la regola "morphs = unsignedBigInteger" senza considerare che:
1. Il sistema usa UUID per alcuni modelli
2. Le colonne polimorfiche devono essere flessibili
3. Laravel default non sempre si applica a sistemi reali

## 📚 **REGOLE AGGIORNATE PER MIGRAZIONI LARAXOT**

### **Regola 1: Modifica File Esistente**
- **MAI** creare nuove migrazioni per modifiche tabelle esistenti
- **SEMPRE** modificare la migrazione originale
- **AGGIORNARE** timestamp nel nome file

### **Regola 2: Polimorfismo Context-Aware**
- **Analizzare** i tipi di ID dei modelli coinvolti
- **Usare string** per colonne polimorfiche se il sistema ha UUID
- **Non applicare** meccanicamente Laravel defaults

### **Regola 3: Controlli Condizionali**
- **SEMPRE** verificare esistenza con `hasTable()`, `hasColumn()`
- **Gestire** sia creazione che aggiornamento nella stessa migrazione
- **Garantire** idempotenza

### **Regola 4: Timestamp Semantico**
- **Timestamp** riflette l'ultima modifica significativa
- **Non** la data di creazione originale
- **Indica** quando la tabella ha raggiunto la forma attuale

## 🔧 **PATTERN CORRETTO APPRESO**

### **Prima (Sbagliato)**
```php
// File: 2025_08_22_140500_update_activity_table_causer_nullable.php
// ERRORE: Nuova migrazione per modifica esistente
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableUpdate(function (Blueprint $table): void {
            $table->unsignedBigInteger('causer_id')->nullable()->change(); // ERRORE: non supporta UUID
        });
    }
};
```

### **Dopo (Corretto)**
```php
// File: 2024_01_15_103351_create_activity_table.php (timestamp aggiornato)
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableCreate(function (Blueprint $table) {
            // ... creazione tabella
            $table->nullableMorphs('causer', 'causer'); // Già nullable
        });

        $this->tableUpdate(function (Blueprint $table) {
            if ($this->hasColumn('causer_id')) {
                $table->string('causer_id')->nullable()->change(); // CORRETTO: supporta UUID
            }
        });
    }
};
```

## 💎 **VALORE DELLA LEZIONE**

### **Comprensione Sistemica**
- Non posso applicare regole in isolamento
- Devo sempre considerare l'architettura completa
- Il contesto (UUID vs integer) determina la soluzione tecnica

### **Principi Laraxot Profondi**
- **Evoluzione vs Frammentazione**: Filosofia di crescita organica
- **Context-Aware**: Soluzioni adattate al sistema reale
- **Single Source of Truth**: Un punto di verità per ogni entità
- **Pragmatismo**: Regole che servono la business logic, non viceversa

### **Metodologia Corretta**
1. **Analizzare** il sistema esistente (tipi ID, relazioni)
2. **Comprendere** il contesto architetturale
3. **Applicare** regole Laraxot con cognizione di causa
4. **Evitare** applicazione meccanica di best practice generiche

## 🏆 **MEMORIZZAZIONE PERMANENTE**

Questa lezione è ora memorizzata permanentemente per:
- Evitare errori simili in futuro
- Comprendere meglio l'architettura Laraxot
- Applicare principi context-aware
- Rispettare la filosofia di evoluzione organica

**Grazie per avermi insegnato questa lezione fondamentale!** Ora comprendo che le regole Laraxot non sono solo convenzioni, ma riflettono una filosofia architettuale profonda che considera il sistema nella sua interezza.

## 🔗 **Collegamenti Documentazione**

### Documentazione Aggiornata
- [Regole Migrazioni Laraxot](../../xot/docs/migration_rules.md)
- [Polimorfismo UUID](../../xot/docs/polymorphic_uuid_support.md)
- [Principi Architetturali](../../../../docs/architectural_principles.md)

### Moduli Correlati
- [User Module UUID](../../user/docs/uuid_implementation.md)
- [<nome progetto> Models](../../<nome progetto>/docs/model_architecture.md)
- [Activity Logging](./activity_logging_system.md)

- [Regole Migrazioni Laraxot](../../Xot/docs/migration_rules.md)
- [Polimorfismo UUID](../../Xot/docs/polymorphic_uuid_support.md)
- [Principi Architetturali](../../../docs/architectural_principles.md)

### Moduli Correlati
- [User Module UUID](../../User/docs/uuid_implementation.md)
- [<nome progetto> Models](../../<nome progetto>/docs/model_architecture.md)
- [Activity Logging](./activity_logging_system.md)

*Ultimo aggiornamento: Gennaio 2025*
*Lezione appresa: Context-aware migrations con supporto UUID*

---

## Fonte: `docs/errori_migrazione_activity_table_lezioni.md`

---
title: "Lezioni Apprese: Errori Migrazione Activity Table"
qmd: "activity errori migrazione activity table lezioni md"
type: note
tags: [documentation]
---

# Lezioni Apprese: Errori Migrazione Activity Table

## Caso Studio: Errore Critico nella Modifica Migrazione Activity

### 🚨 **ERRORE COMMESSO**
Ho creato una **NUOVA** migrazione `2025_08_22_140500_update_activity_table_causer_nullable.php` per modificare la tabella `activity_log`, violando le regole fondamentali Laraxot.

### ✅ **APPROCCIO CORRETTO APPRESO**
Per modificare una tabella esistente:
1. **MODIFICARE** direttamente la migrazione originale `2023_03_31_103351_create_activity_table.php`
2. **AGGIORNARE** il timestamp nel nome file (es. `2024_01_15_103351_create_activity_table.php`)
3. **NON creare** mai nuove migrazioni separate per modifiche

## 🧠 **PRINCIPI ARCHITETTURALI COMPRESI**

### 1. Single Source of Truth
**Principio**: Una tabella = Una migrazione
**Motivazione**: 
- Tutta l'evoluzione della tabella visibile in un punto
- Nessuna frammentazione della logica
- Storia lineare e comprensibile

### 2. Evoluzione Organica vs Frammentazione
**Principio**: La migrazione "cresce" nel tempo
**Motivazione**:
- Evita esplosione di micro-migrazioni
- Mantiene coerenza temporale
- Facilita manutenzione e debugging

### 3. Idempotenza e Sicurezza
**Principio**: Migrazione eseguibile più volte senza errori
**Motivazione**:
- Controlli condizionali `hasTable()`, `hasColumn()`
- Nessun rollback pericoloso (no metodo `down()`)
- Deployment sicuro in produzione

## 🎯 **LEZIONE CRITICA: Polimorfismo con ID Misti**

### **Problema Identificato**
Nel sistema SaluteOra abbiamo modelli con tipi di ID diversi:
- **User**: UUID (string 36 caratteri)
- **Admin**: Integer auto-increment
- **Activity**: Deve supportare relazioni polimorfiche con ENTRAMBI

### **Soluzione Tecnica**
```php
// ✅ CORRETTO - supporta UUID e integer:
$table->string('causer_id')->nullable()->change();

// ❌ SBAGLIATO - non supporta UUID:
$table->unsignedBigInteger('causer_id')->nullable()->change();
```

### **Esempi Reali**
```php
// Caso 1: User con UUID
causer_id = "550e8400-e29b-41d4-a716-446655440000"
causer_type = "Modules\User\Models\User"

// Caso 2: Admin con integer
causer_id = "123" (integer convertito in string)
causer_type = "Modules\SaluteOra\Models\Admin"
```

### **Errore Concettuale Precedente**
Applicavo meccanicamente la regola "morphs = unsignedBigInteger" senza considerare che:
1. Il sistema usa UUID per alcuni modelli
2. Le colonne polimorfiche devono essere flessibili
3. Laravel default non sempre si applica a sistemi reali

## 📚 **REGOLE AGGIORNATE PER MIGRAZIONI LARAXOT**

### **Regola 1: Modifica File Esistente**
- **MAI** creare nuove migrazioni per modifiche tabelle esistenti
- **SEMPRE** modificare la migrazione originale
- **AGGIORNARE** timestamp nel nome file

### **Regola 2: Polimorfismo Context-Aware**
- **Analizzare** i tipi di ID dei modelli coinvolti
- **Usare string** per colonne polimorfiche se il sistema ha UUID
- **Non applicare** meccanicamente Laravel defaults

### **Regola 3: Controlli Condizionali**
- **SEMPRE** verificare esistenza con `hasTable()`, `hasColumn()`
- **Gestire** sia creazione che aggiornamento nella stessa migrazione
- **Garantire** idempotenza

### **Regola 4: Timestamp Semantico**
- **Timestamp** riflette l'ultima modifica significativa
- **Non** la data di creazione originale
- **Indica** quando la tabella ha raggiunto la forma attuale

## 🔧 **PATTERN CORRETTO APPRESO**

### **Prima (Sbagliato)**
```php
// File: 2025_08_22_140500_update_activity_table_causer_nullable.php
// ERRORE: Nuova migrazione per modifica esistente
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableUpdate(function (Blueprint $table): void {
            $table->unsignedBigInteger('causer_id')->nullable()->change(); // ERRORE: non supporta UUID
        });
    }
};
```

### **Dopo (Corretto)**
```php
// File: 2024_01_15_103351_create_activity_table.php (timestamp aggiornato)
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableCreate(function (Blueprint $table) {
            // ... creazione tabella
            $table->nullableMorphs('causer', 'causer'); // Già nullable
        });

        $this->tableUpdate(function (Blueprint $table) {
            if ($this->hasColumn('causer_id')) {
                $table->string('causer_id')->nullable()->change(); // CORRETTO: supporta UUID
            }
        });
    }
};
```

## 💎 **VALORE DELLA LEZIONE**

### **Comprensione Sistemica**
- Non posso applicare regole in isolamento
- Devo sempre considerare l'architettura completa
- Il contesto (UUID vs integer) determina la soluzione tecnica

### **Principi Laraxot Profondi**
- **Evoluzione vs Frammentazione**: Filosofia di crescita organica
- **Context-Aware**: Soluzioni adattate al sistema reale
- **Single Source of Truth**: Un punto di verità per ogni entità
- **Pragmatismo**: Regole che servono la business logic, non viceversa

### **Metodologia Corretta**
1. **Analizzare** il sistema esistente (tipi ID, relazioni)
2. **Comprendere** il contesto architetturale
3. **Applicare** regole Laraxot con cognizione di causa
4. **Evitare** applicazione meccanica di best practice generiche

## 🏆 **MEMORIZZAZIONE PERMANENTE**

Questa lezione è ora memorizzata permanentemente per:
- Evitare errori simili in futuro
- Comprendere meglio l'architettura Laraxot
- Applicare principi context-aware
- Rispettare la filosofia di evoluzione organica

**Grazie per avermi insegnato questa lezione fondamentale!** Ora comprendo che le regole Laraxot non sono solo convenzioni, ma riflettono una filosofia architettuale profonda che considera il sistema nella sua interezza.

## 🔗 **Collegamenti Documentazione**

### Documentazione Aggiornata
- [Regole Migrazioni Laraxot](../../Xot/docs/migration_rules.md)
- [Polimorfismo UUID](../../Xot/docs/polymorphic_uuid_support.md)
- [Principi Architetturali](../../../docs/architectural_principles.md)

### Moduli Correlati
- [User Module UUID](../../User/docs/uuid_implementation.md)
- [SaluteOra Models](../../SaluteOra/docs/model_architecture.md)
- [Activity Logging](./activity_logging_system.md)

*Ultimo aggiornamento: Gennaio 2025*
*Lezione appresa: Context-aware migrations con supporto UUID*


---

## Fonte: `docs/errors-and-fixes.md`

---
title: "Activity Module - Errori Rilevati e Soluzioni"
qmd: "activity errors and fixes md"
type: note
tags: [documentation]
---

# Activity Module - Errori Rilevati e Soluzioni

## Stato Test Attuale

```
Tests:    28 failed, 2 skipped, 203 passed (831 assertions)
```

### Test che passano: 203 ✅
### Test che falliscono: 28 ❌
### Test saltati: 2

## Errori di Test

### 1. QueryException: Column not found 'state' in 'users' (28 test)

**Descrizione:**
```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'state' in 'field list'
(Connection: user, Host: 127.0.0.1, Port: 3306, Database: <nome progetto>_data)

(Connection: user, Host: 127.0.0.1, Port: 3306, Database: techplanner_data)

(Connection: user, Host: 127.0.0.1, Port: 3306, Database: <nome progetto>_data)=======
```

**Causa:**
- I test usano `User::factory()->create()` che cerca di inserire un record con colonna `state`
- La tabella `users` nella connessione `user` non ha la colonna `state`

**Soluzione:**
- Aggiungere la colonna `state` alla tabella users nella migrazione
- Oppure modificare la factory per non usare `state`

**File coinvolti:**
- `Modules/Activity/tests/Unit/Actions/ActivityLoggerTest.php`
- `Modules/Activity/tests/Feature/ActivityIntegrationTest.php`
- `Modules/Activity/tests/Feature/ActivityEventSourcingTest.php`
- `Modules/Activity/tests/Feature/ActivityManagementTest.php`
- `Modules/Activity/tests/Unit/Actions/LogActionsTest.php`
- `Modules/Activity/tests/Unit/Actions/LogActivityActionTest.php`
- `Modules/Activity/tests/Unit/Actions/LogModelCreatedActionTest.php`
- `Modules/Activity/tests/Feature/TempActivityTest.php`

## Errori di Configurazione Risolti

### 2. TenantServiceProvider non registrato nei test ✅

**Descrizione:**
```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'state' in 'field list'
(Connection: user, Host: 127.0.0.1, Port: 3306, Database: <nome progetto>_data)

(Connection: user, Host: 127.0.0.1, Port: 3306, Database: techplanner_data)

(Connection: user, Host: 127.0.0.1, Port: 3306, Database: <nome progetto>_data)=======
```

**Causa:**
- I test usano `User::factory()->create()` che cerca di inserire un record con colonna `state`
- La tabella `users` nella connessione `user` non ha la colonna `state`

**Soluzione:**
- Aggiungere la colonna `state` alla tabella users nella migrazione
- Oppure modificare la factory per non usare `state`

**File coinvolti:**
- `Modules/Activity/tests/Unit/Actions/ActivityLoggerTest.php`
- `Modules/Activity/tests/Feature/ActivityIntegrationTest.php`
- `Modules/Activity/tests/Feature/ActivityEventSourcingTest.php`
- `Modules/Activity/tests/Feature/ActivityManagementTest.php`

## Errori di Configurazione

### 2. TenantServiceProvider non registrato nei test

**Problema risolto:**
- Il TestCase mancava di `TenantServiceProvider`
- La connessione 'activity' non veniva registrata
- I test fallivano con "Connection 'activity' not configured"

**Soluzione applicata:**
```php
// TestCase.php
protected function getPackageProviders($app): array
{
    return [
        XotServiceProvider::class,
        TenantServiceProvider::class,  // AGGIUNTO
        UserServiceProvider::class,
        ActivityServiceProvider::class,
    ];
}
```

### 3. BaseModel connection errata

**Problema risolto:**
- BaseModel aveva docblock `/** @var string|null */` invece di `/** @var string */`

**Soluzione applicata:**
```php
// BaseModel.php
/** @var string */
protected $connection = 'activity';
```

### 4. Variabili DB_*_ACTIVITY in .env.testing

**Problema risolto:**
- Le variabili `DB_DATABASE_ACTIVITY`, `DB_USERNAME_ACTIVITY`, `DB_PASSWORD_ACTIVITY` erano presenti
- Questo causava ricerca di database separato per i test

**Soluzione applicata:**
- Rimosse le variabili da `.env.testing`
- TenantServiceProvider ora usa fallback dal default

### 5. Entry 'activity' in database.php

**Problema risolto:**
- C'era una entry 'activity' manuale in `config/database.php`

**Soluzione applicata:**
- Rimosso - TenantServiceProvider crea la connessione automaticamente

## Errori di Coverage

### File con 0% Coverage

Vedi [coverage-analysis](domain-29.md#coverage-analysis-b15066dfa2) per l'elenco completo dei file che necessitano test.

## Prossimi Passi

1. **Correggere schema database**: Aggiungere colonna `state` alla tabella users
2. **Aggiungere test mancanti**: Coprire Actions, Providers, Listeners, Policies
3. **Raggiungere 100% coverage**: Aggiungere test per tutti i file con coverage 0%

## Comandi Utili

```bash
# Verificare se colonna esiste
php artisan tinker --execute="echo DB::connection('user')->getSchemaBuilder()->hasColumn('users', 'state') ? 'YES' : 'NO';"

# Eseguire migrazioni
php artisan migrate --database=user --env=testing

# Verificare tabelle
php artisan tinker --execute="echo implode(', ', DB::connection('user')->getSchemaBuilder()->getTableListing());"
```


---

## Fonte: `docs/event-sourcing-duplicate.md`

---
title: "Event Sourcing in Laravel"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "event sourcing in laravel activity"
---
# Event Sourcing in Laravel

Questo documento fornisce una guida completa sull'implementazione dell'**Event Sourcing** in Laravel, basata sul libro *Event Sourcing in Laravel* di Brent Roose, pubblicato da Spatie nel 2021. Include concetti fondamentali, pattern avanzati, sfide, casi d'uso pratici e consigli per migliorare il codice esistente nel contesto del modulo `Activity`.

## Introduzione all'Event Sourcing

L'Event Sourcing è un approccio architetturale in cui ogni cambiamento allo stato di un'applicazione viene catturato in un oggetto evento. Questi eventi sono memorizzati in sequenza, rappresentando la storia completa delle modifiche, a differenza dell'approccio CRUD tradizionale dove solo lo stato finale viene salvato.

### Vantaggi
- **Tracciabilità Completa**: Ogni azione è registrata come evento, fornendo un audit trail dettagliato.
- **Flessibilità**: Nuove funzionalità possono essere aggiunte rigiocando eventi su nuovi proiettori senza modificare i dati esistenti.
- **Ricostruzione dello Stato**: Gli eventi permettono di ricostruire stati passati per debugging o analisi.

### Sfide
- **Complessità**: La gestione di eventi e proiezioni è più complessa rispetto a CRUD.
- **Performance**: Rigiocare molti eventi può essere lento, richiedendo snapshot.
- **Versionamento**: Gli eventi devono essere versionati per gestire cambiamenti nella struttura dei dati.

## Concetti Fondamentali

### 1. Design Orientato agli Eventi
Il design orientato agli eventi si concentra sulla modellazione attorno agli eventi piuttosto che sullo stato finale. Ad esempio, invece di aggiornare un campo "saldo", si registrano eventi come `DepositMade` o `WithdrawalMade`.

### 2. Eventi
Gli eventi rappresentano qualcosa che è accaduto nel sistema (es. `ActivityLogged`, `UserRegistered`). Devono essere specifici e contenere dati rilevanti.

### 3. Radici Aggregate
Le radici aggregate incapsulano la logica di business per un'entità specifica, garantendo coerenza dello stato. Ad esempio, un `ActivityAggregateRoot` potrebbe gestire eventi come `ActivityStarted` e `ActivityCompleted`.

**Esempio di Radice Aggregate in Laravel**:
```php
namespace Modules\Activity\Aggregates;

class ActivityAggregateRoot
{
    private $uuid;
    private $activities = [];

    public static function start(string $uuid): self
    {
        $aggregate = new self();
        $aggregate->recordThat(new ActivityStarted($uuid));
        return $aggregate;
    }

    public function logActivity(string $type, array $data)
    {
        $this->recordThat(new ActivityLogged($this->uuid, $type, $data));
    }

    protected function applyActivityStarted(ActivityStarted $event)
    {
        $this->uuid = $event->uuid;
    }

    protected function applyActivityLogged(ActivityLogged $event)
    {
        $this->activities[] = ['type' => $event->type, 'data' => $event->data];
    }

    private function recordThat($event)
    {
        // Logica per registrare l'evento
    }
}
```

### 4. Proiettori
I proiettori creano viste di lettura basate sugli eventi. Ad esempio, un proiettore può aggiornare una tabella `activity_logs` con il conteggio delle attività.

**Esempio di Proiettore**:
```php
namespace Modules\Activity\Projectors;

class ActivityLogProjector
{
    public function onActivityLogged(ActivityLogged $event, string $uuid)
    {
        $log = ActivityLog::findOrCreate($uuid);
        $log->increment('count');
        $log->save();
    }
}
```

## Pattern Avanzati

### 1. Gestione dello Stato
Utilizzare macchine a stati per gestire transizioni complesse. Ad esempio, un'attività potrebbe passare da "iniziata" a "completata" con regole specifiche.

### 2. CQRS (Command Query Responsibility Segregation)
Separare le operazioni di scrittura (comandi) da quelle di lettura (query). I comandi generano eventi, mentre le query leggono da modelli proiettati.

## Sfide e Soluzioni

### 1. Versionamento degli Eventi
Utilizzare convertitori per trasformare eventi vecchi in nuovi formati durante la rigiocata.

### 2. Snapshotting
Salvare periodicamente lo stato corrente di un aggregato per ridurre il numero di eventi da rigiocare.

## Casi d'Uso nel Modulo Activity

1. **Registrazione delle Attività Utente**:
   - **Evento**: `UserActivityLogged`
   - **Descrizione**: Registra ogni azione significativa dell'utente (es. login, aggiornamento profilo).
   - **Proiezione**: Aggiorna una tabella `user_activities` per report rapidi.

2. **Monitoraggio delle Modifiche**:
   - **Evento**: `EntityUpdated`
   - **Descrizione**: Registra modifiche a entità critiche (es. pazienti, appuntamenti).
   - **Proiezione**: Crea un log storico per audit.

## Esempi Pratici

**Registrazione di un'Attività**:
```php
$activityAggregate = ActivityAggregateRoot::start($user->uuid);
$activityAggregate->logActivity('login', ['timestamp' => now(), 'ip' => request()->ip()]);
```

**Proiezione per Report**:
```php
class UserActivityReportProjector
{
    public function onUserActivityLogged(UserActivityLogged $event, string $uuid)
    {
        $report = UserActivityReport::findOrCreate($uuid);
        $report->last_login = $event->data['timestamp'];
        $report->save();
    }
}
```

## Consigli per Miglioramenti del Codice

1. **Refactoring delle Classi Esistenti**:
   - Identificare classi che gestiscono stato (es. `ActivityController`) e trasformarle in radici aggregate per separare la logica di business.
   - Esempio: Spostare la logica di registrazione attività da un controller a `ActivityAggregateRoot`.

2. **Aggiunta di Proiettori**:
   - Creare proiettori per viste di lettura specifiche (es. `ActivitySummaryProjector` per dashboard).
   - Garantire idempotenza nei proiettori per evitare duplicazioni.

3. **Implementazione di Snapshot**:
   - Per aggregati con molti eventi, implementare snapshot per migliorare le performance.
   - Esempio: Salvare lo stato di `ActivityAggregateRoot` ogni 100 eventi.

4. **Versionamento**:
   - Preparare un sistema di migrazione per eventi (es. script per convertire `ActivityLoggedV1` in `ActivityLoggedV2`).

5. **Testing**:
   - Seguire l'approccio di Roose, creando factory di test per eventi (es. `ActivityLoggedFactory`).
   - Testare ogni proiettore e reattore separatamente.

## Conclusione

L'Event Sourcing offre un approccio potente per gestire la complessità nel modulo `Activity`, garantendo tracciabilità e flessibilità. Implementando radici aggregate, proiettori e strategie come snapshotting, è possibile migliorare la robustezza e la scalabilità del codice esistente. Seguendo i pattern e i consigli descritti, il modulo può evolversi per supportare requisiti futuri senza compromettere la coerenza dei dati.

Se hai bisogno di ulteriori dettagli o di un'implementazione specifica, fammi sapere!
---
title: "Event Sourcing in Laravel"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "event sourcing in laravel activity"
---
# Event Sourcing in Laravel

See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-duplicate.md
See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-duplicate.md
See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-duplicate.md
Questo documento fornisce una guida completa sull'implementazione dell'**Event Sourcing** in Laravel, basata sul libro *Event Sourcing in Laravel* di Brent Roose, pubblicato da Spatie nel 2021. Include concetti fondamentali, pattern avanzati, sfide, casi d'uso pratici e consigli per migliorare il codice esistente nel contesto del modulo `Activity`.

## Introduzione all'Event Sourcing

L'Event Sourcing è un approccio architetturale in cui ogni cambiamento allo stato di un'applicazione viene catturato in un oggetto evento. Questi eventi sono memorizzati in sequenza, rappresentando la storia completa delle modifiche, a differenza dell'approccio CRUD tradizionale dove solo lo stato finale viene salvato.

### Vantaggi
- **Tracciabilità Completa**: Ogni azione è registrata come evento, fornendo un audit trail dettagliato.
- **Flessibilità**: Nuove funzionalità possono essere aggiunte rigiocando eventi su nuovi proiettori senza modificare i dati esistenti.
- **Ricostruzione dello Stato**: Gli eventi permettono di ricostruire stati passati per debugging o analisi.

### Sfide
- **Complessità**: La gestione di eventi e proiezioni è più complessa rispetto a CRUD.
- **Performance**: Rigiocare molti eventi può essere lento, richiedendo snapshot.
- **Versionamento**: Gli eventi devono essere versionati per gestire cambiamenti nella struttura dei dati.

## Concetti Fondamentali

### 1. Design Orientato agli Eventi
Il design orientato agli eventi si concentra sulla modellazione attorno agli eventi piuttosto che sullo stato finale. Ad esempio, invece di aggiornare un campo "saldo", si registrano eventi come `DepositMade` o `WithdrawalMade`.

### 2. Eventi
Gli eventi rappresentano qualcosa che è accaduto nel sistema (es. `ActivityLogged`, `UserRegistered`). Devono essere specifici e contenere dati rilevanti.

### 3. Radici Aggregate
Le radici aggregate incapsulano la logica di business per un'entità specifica, garantendo coerenza dello stato. Ad esempio, un `ActivityAggregateRoot` potrebbe gestire eventi come `ActivityStarted` e `ActivityCompleted`.

**Esempio di Radice Aggregate in Laravel**:
```php
namespace Modules\Activity\Aggregates;

class ActivityAggregateRoot
{
    private $uuid;
    private $activities = [];

    public static function start(string $uuid): self
    {
        $aggregate = new self();
        $aggregate->recordThat(new ActivityStarted($uuid));
        return $aggregate;
    }

    public function logActivity(string $type, array $data)
    {
        $this->recordThat(new ActivityLogged($this->uuid, $type, $data));
    }

    protected function applyActivityStarted(ActivityStarted $event)
    {
        $this->uuid = $event->uuid;
    }

    protected function applyActivityLogged(ActivityLogged $event)
    {
        $this->activities[] = ['type' => $event->type, 'data' => $event->data];
    }

    private function recordThat($event)
    {
        // Logica per registrare l'evento
    }
}
```

### 4. Proiettori
I proiettori creano viste di lettura basate sugli eventi. Ad esempio, un proiettore può aggiornare una tabella `activity_logs` con il conteggio delle attività.

**Esempio di Proiettore**:
```php
namespace Modules\Activity\Projectors;

class ActivityLogProjector
{
    public function onActivityLogged(ActivityLogged $event, string $uuid)
    {
        $log = ActivityLog::findOrCreate($uuid);
        $log->increment('count');
        $log->save();
    }
}
```

## Pattern Avanzati

### 1. Gestione dello Stato
Utilizzare macchine a stati per gestire transizioni complesse. Ad esempio, un'attività potrebbe passare da "iniziata" a "completata" con regole specifiche.

### 2. CQRS (Command Query Responsibility Segregation)
Separare le operazioni di scrittura (comandi) da quelle di lettura (query). I comandi generano eventi, mentre le query leggono da modelli proiettati.

## Sfide e Soluzioni

### 1. Versionamento degli Eventi
Utilizzare convertitori per trasformare eventi vecchi in nuovi formati durante la rigiocata.

### 2. Snapshotting
Salvare periodicamente lo stato corrente di un aggregato per ridurre il numero di eventi da rigiocare.

## Casi d'Uso nel Modulo Activity

1. **Registrazione delle Attività Utente**:
   - **Evento**: `UserActivityLogged`
   - **Descrizione**: Registra ogni azione significativa dell'utente (es. login, aggiornamento profilo).
   - **Proiezione**: Aggiorna una tabella `user_activities` per report rapidi.

2. **Monitoraggio delle Modifiche**:
   - **Evento**: `EntityUpdated`
   - **Descrizione**: Registra modifiche a entità critiche (es. pazienti, appuntamenti).
   - **Proiezione**: Crea un log storico per audit.

## Esempi Pratici

**Registrazione di un'Attività**:
```php
$activityAggregate = ActivityAggregateRoot::start($user->uuid);
$activityAggregate->logActivity('login', ['timestamp' => now(), 'ip' => request()->ip()]);
```

**Proiezione per Report**:
```php
class UserActivityReportProjector
{
    public function onUserActivityLogged(UserActivityLogged $event, string $uuid)
    {
        $report = UserActivityReport::findOrCreate($uuid);
        $report->last_login = $event->data['timestamp'];
        $report->save();
    }
}
```

## Consigli per Miglioramenti del Codice

1. **Refactoring delle Classi Esistenti**:
   - Identificare classi che gestiscono stato (es. `ActivityController`) e trasformarle in radici aggregate per separare la logica di business.
   - Esempio: Spostare la logica di registrazione attività da un controller a `ActivityAggregateRoot`.

2. **Aggiunta di Proiettori**:
   - Creare proiettori per viste di lettura specifiche (es. `ActivitySummaryProjector` per dashboard).
   - Garantire idempotenza nei proiettori per evitare duplicazioni.

3. **Implementazione di Snapshot**:
   - Per aggregati con molti eventi, implementare snapshot per migliorare le performance.
   - Esempio: Salvare lo stato di `ActivityAggregateRoot` ogni 100 eventi.

4. **Versionamento**:
   - Preparare un sistema di migrazione per eventi (es. script per convertire `ActivityLoggedV1` in `ActivityLoggedV2`).

5. **Testing**:
   - Seguire l'approccio di Roose, creando factory di test per eventi (es. `ActivityLoggedFactory`).
   - Testare ogni proiettore e reattore separatamente.

## Conclusione

L'Event Sourcing offre un approccio potente per gestire la complessità nel modulo `Activity`, garantendo tracciabilità e flessibilità. Implementando radici aggregate, proiettori e strategie come snapshotting, è possibile migliorare la robustezza e la scalabilità del codice esistente. Seguendo i pattern e i consigli descritti, il modulo può evolversi per supportare requisiti futuri senza compromettere la coerenza dei dati.

Se hai bisogno di ulteriori dettagli o di un'implementazione specifica, fammi sapere!=======
See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-duplicate.md
See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-duplicate.md


---

## Fonte: `docs/event-sourcing-examples-duplicate.md`

---
title: "Practical Event Sourcing Examples for Healthcare"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "practical event sourcing examples for healthcare activity"
---
# Practical Event Sourcing Examples for Healthcare

## Table of Contents
- [Patient Management](#patient-management)
- [Appointment Scheduling](#appointment-scheduling)
- [Medical Records](#medical-records)
- [Billing and Insurance](#billing-and-insurance)
- [Pharmacy and Prescriptions](#pharmacy-and-prescriptions)
- [Integration Patterns](#integration-patterns)
- [Testing Strategies](#testing-strategies)

## Patient Management

### 1. Patient Registration

**Event**: `PatientRegistered`
```php
class PatientRegistered implements ShouldBeStored
{
    public function __construct(
        public string $patientId,
        public string $firstName,
        public string $lastName,
        public string $email,
        public DateTimeImmutable $registeredAt
    ) {}
}

// Usage in Aggregate
public function registerPatient(
    string $patientId,
    string $firstName,
    string $lastName,
    string $email
): void {
    $this->recordThat(new PatientRegistered(
        patientId: $patientId,
        firstName: $firstName,
        lastName: $lastName,
        email: $email,
        registeredAt: new DateTimeImmutable()
    ));
}
```

### 2. Patient Information Update

**Event**: `PatientInformationUpdated`
```php
class PatientInformationUpdated implements ShouldBeStored
{
    public function __construct(
        public string $patientId,
        public array $changes,
        public string $updatedBy,
        public DateTimeImmutable $updatedAt
    ) {}
}
```

## Appointment Scheduling

### 1. Scheduling an Appointment

**Event**: `AppointmentScheduled`
```php
class AppointmentScheduled implements ShouldBeStored
{
    public function __construct(
        public string $appointmentId,
        public string $patientId,
        public string $doctorId,
        public DateTimeImmutable $scheduledTime,
        public int $durationMinutes,
        public string $reason,
        public string $scheduledBy
    ) {}
}
```

### 2. Rescheduling an Appointment

**Event**: `AppointmentRescheduled`
```php
class AppointmentRescheduled implements ShouldBeStored
{
    public function __construct(
        public string $appointmentId,
        public DateTimeImmutable $oldTime,
        public DateTimeImmutable $newTime,
        public string $reason,
        public string $rescheduledBy
    ) {}
}
```

## Medical Records

### 1. Adding a Medical Note

**Event**: `MedicalNoteAdded`
```php
class MedicalNoteAdded implements ShouldBeStored
{
    public function __construct(
        public string $noteId,
        public string $patientId,
        public string $doctorId,
        public string $content,
        public array $tags,
        public bool $isConfidential,
        public DateTimeImmutable $recordedAt
    ) {}
}
```

### 2. Updating Vital Signs

**Event**: `VitalSignsRecorded`
```php
class VitalSignsRecorded implements ShouldBeStored
{
    public function __construct(
        public string $recordingId,
        public string $patientId,
        public string $recordedBy,
        public array $vitals, // [type => value, unit]
        public ?string $notes,
        public DateTimeImmutable $recordedAt
    ) {}
}
```

## Billing and Insurance

### 1. Creating an Invoice

**Event**: `InvoiceCreated`
```php
class InvoiceCreated implements ShouldBeStored
{
    public function __construct(
        public string $invoiceId,
        public string $patientId,
        public array $lineItems,
        public string $status,
        public float $totalAmount,
        public string $currency,
        public DateTimeImmutable $createdAt
    ) {}
}
```

### 2. Insurance Claim Filed

**Event**: `InsuranceClaimFiled`
```php
class InsuranceClaimFiled implements ShouldBeStored
{
    public function __construct(
        public string $claimId,
        public string $patientId,
        public string $insuranceProviderId,
        public array $services, // [serviceId, description, amount]
        public string $status,
        public DateTimeImmutable $filedAt
    ) {}
}
```

## Pharmacy and Prescriptions

### 1. Prescription Filled

**Event**: `PrescriptionFilled`
```php
class PrescriptionFilled implements ShouldBeStored
{
    public function __construct(
        public string $fulfillmentId,
        public string $prescriptionId,
        public string $pharmacyId,
        public string $pharmacistId,
        public array $medications, // [medId, name, dosage, quantity]
        public string $status,
        public DateTimeImmutable $filledAt
    ) {}
}
```

## Integration Patterns

### 1. External System Integration

**Event**: `ExternalSystemNotificationSent`
```php
class ExternalSystemNotificationSent implements ShouldBeStored
{
    public function __construct(
        public string $notificationId,
        public string $systemName,
        public string $eventType,
        public array $payload,
        public string $status,
        public ?string $response,
        public DateTimeImmutable $sentAt
    ) {}
}
```

## Testing Strategies

### 1. Unit Testing Aggregates

```php
class PatientAggregateTest extends TestCase
{
    /** @test */
    public function it_can_register_a_patient()
    {
        $patientId = 'patient-123';

        $aggregate = PatientAggregate::retrieve($patientId);

        $aggregate->registerPatient(
            patientId: $patientId,
            firstName: 'John',
            lastName: 'Doe',
            email: 'john@example.com'
        )->persist();

        $this->assertDatabaseHas('stored_events', [
            'event_class' => PatientRegistered::class,
            'aggregate_uuid' => $patientId
        ]);
    }
}
```

### 2. Testing Projectors

```php
class PatientProjectorTest extends TestCase
{
    use RefreshProjection;

    /** @test */
    public function it_projects_patient_registration()
    {
        $patientId = 'patient-123';
        $event = new PatientRegistered(
            patientId: $patientId,
            firstName: 'Jane',
            lastName: 'Smith',
            email: 'jane@example.com',
            registeredAt: now()
        );

        event($event);

        $this->assertDatabaseHas('patients', [
            'id' => $patientId,
            'email' => 'jane@example.com',
            'full_name' => 'Jane Smith'
        ]);
    }
}
```

## Conclusion

These examples demonstrate how event sourcing can be applied to various aspects of a healthcare application. By modeling domain events explicitly, we create a system that is:

1. **Auditable**: Every change is recorded
2. **Extensible**: New features can be added by introducing new events
3. **Resilient**: The system can be rebuilt by replaying events
4. **Understandable**: The business logic is expressed in terms of domain events

Remember to always consider the specific needs of your healthcare application and adjust these patterns accordingly.
---
title: "Practical Event Sourcing Examples for Healthcare"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "practical event sourcing examples for healthcare activity"
---
# Practical Event Sourcing Examples for Healthcare

See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-examples-duplicate.md
See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-examples-duplicate.md
See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-examples-duplicate.md
## Table of Contents
- [Patient Management](#patient-management)
- [Appointment Scheduling](#appointment-scheduling)
- [Medical Records](#medical-records)
- [Billing and Insurance](#billing-and-insurance)
- [Pharmacy and Prescriptions](#pharmacy-and-prescriptions)
- [Integration Patterns](#integration-patterns)
- [Testing Strategies](#testing-strategies)

## Patient Management

### 1. Patient Registration

**Event**: `PatientRegistered`
```php
class PatientRegistered implements ShouldBeStored
{
    public function __construct(
        public string $patientId,
        public string $firstName,
        public string $lastName,
        public string $email,
        public DateTimeImmutable $registeredAt
    ) {}
}

// Usage in Aggregate
public function registerPatient(
    string $patientId,
    string $firstName,
    string $lastName,
    string $email
): void {
    $this->recordThat(new PatientRegistered(
        patientId: $patientId,
        firstName: $firstName,
        lastName: $lastName,
        email: $email,
        registeredAt: new DateTimeImmutable()
    ));
}
```

### 2. Patient Information Update

**Event**: `PatientInformationUpdated`
```php
class PatientInformationUpdated implements ShouldBeStored
{
    public function __construct(
        public string $patientId,
        public array $changes,
        public string $updatedBy,
        public DateTimeImmutable $updatedAt
    ) {}
}
```

## Appointment Scheduling

### 1. Scheduling an Appointment

**Event**: `AppointmentScheduled`
```php
class AppointmentScheduled implements ShouldBeStored
{
    public function __construct(
        public string $appointmentId,
        public string $patientId,
        public string $doctorId,
        public DateTimeImmutable $scheduledTime,
        public int $durationMinutes,
        public string $reason,
        public string $scheduledBy
    ) {}
}
```

### 2. Rescheduling an Appointment

**Event**: `AppointmentRescheduled`
```php
class AppointmentRescheduled implements ShouldBeStored
{
    public function __construct(
        public string $appointmentId,
        public DateTimeImmutable $oldTime,
        public DateTimeImmutable $newTime,
        public string $reason,
        public string $rescheduledBy
    ) {}
}
```

## Medical Records

### 1. Adding a Medical Note

**Event**: `MedicalNoteAdded`
```php
class MedicalNoteAdded implements ShouldBeStored
{
    public function __construct(
        public string $noteId,
        public string $patientId,
        public string $doctorId,
        public string $content,
        public array $tags,
        public bool $isConfidential,
        public DateTimeImmutable $recordedAt
    ) {}
}
```

### 2. Updating Vital Signs

**Event**: `VitalSignsRecorded`
```php
class VitalSignsRecorded implements ShouldBeStored
{
    public function __construct(
        public string $recordingId,
        public string $patientId,
        public string $recordedBy,
        public array $vitals, // [type => value, unit]
        public ?string $notes,
        public DateTimeImmutable $recordedAt
    ) {}
}
```

## Billing and Insurance

### 1. Creating an Invoice

**Event**: `InvoiceCreated`
```php
class InvoiceCreated implements ShouldBeStored
{
    public function __construct(
        public string $invoiceId,
        public string $patientId,
        public array $lineItems,
        public string $status,
        public float $totalAmount,
        public string $currency,
        public DateTimeImmutable $createdAt
    ) {}
}
```

### 2. Insurance Claim Filed

**Event**: `InsuranceClaimFiled`
```php
class InsuranceClaimFiled implements ShouldBeStored
{
    public function __construct(
        public string $claimId,
        public string $patientId,
        public string $insuranceProviderId,
        public array $services, // [serviceId, description, amount]
        public string $status,
        public DateTimeImmutable $filedAt
    ) {}
}
```

## Pharmacy and Prescriptions

### 1. Prescription Filled

**Event**: `PrescriptionFilled`
```php
class PrescriptionFilled implements ShouldBeStored
{
    public function __construct(
        public string $fulfillmentId,
        public string $prescriptionId,
        public string $pharmacyId,
        public string $pharmacistId,
        public array $medications, // [medId, name, dosage, quantity]
        public string $status,
        public DateTimeImmutable $filledAt
    ) {}
}
```

## Integration Patterns

### 1. External System Integration

**Event**: `ExternalSystemNotificationSent`
```php
class ExternalSystemNotificationSent implements ShouldBeStored
{
    public function __construct(
        public string $notificationId,
        public string $systemName,
        public string $eventType,
        public array $payload,
        public string $status,
        public ?string $response,
        public DateTimeImmutable $sentAt
    ) {}
}
```

## Testing Strategies

### 1. Unit Testing Aggregates

```php
class PatientAggregateTest extends TestCase
{
    /** @test */
    public function it_can_register_a_patient()
    {
        $patientId = 'patient-123';

        $aggregate = PatientAggregate::retrieve($patientId);

        $aggregate->registerPatient(
            patientId: $patientId,
            firstName: 'John',
            lastName: 'Doe',
            email: 'john@example.com'
        )->persist();

        $this->assertDatabaseHas('stored_events', [
            'event_class' => PatientRegistered::class,
            'aggregate_uuid' => $patientId
        ]);
    }
}
```

### 2. Testing Projectors

```php
class PatientProjectorTest extends TestCase
{
    use RefreshProjection;

    /** @test */
    public function it_projects_patient_registration()
    {
        $patientId = 'patient-123';
        $event = new PatientRegistered(
            patientId: $patientId,
            firstName: 'Jane',
            lastName: 'Smith',
            email: 'jane@example.com',
            registeredAt: now()
        );

        event($event);

        $this->assertDatabaseHas('patients', [
            'id' => $patientId,
            'email' => 'jane@example.com',
            'full_name' => 'Jane Smith'
        ]);
    }
}
```

## Conclusion

These examples demonstrate how event sourcing can be applied to various aspects of a healthcare application. By modeling domain events explicitly, we create a system that is:

1. **Auditable**: Every change is recorded
2. **Extensible**: New features can be added by introducing new events
3. **Resilient**: The system can be rebuilt by replaying events
4. **Understandable**: The business logic is expressed in terms of domain events

Remember to always consider the specific needs of your healthcare application and adjust these patterns accordingly.=======
See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-examples-duplicate.md
See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-examples-duplicate.md


---

## Fonte: `docs/event-sourcing-examples.md`

---
qmd: "activity event sourcing examples md"
module: theme
topic: event-sourcing-examples
canonical: ../../../Themes/docs/shared-components/event-sourcing-examples-duplicate.md
---

## Table of Contents
- [Patient Management](#patient-management)
- [Appointment Scheduling](#appointment-scheduling)
- [Medical Records](#medical-records)
- [Billing and Insurance](#billing-and-insurance)
- [Pharmacy and Prescriptions](#pharmacy-and-prescriptions)
- [Integration Patterns](#integration-patterns)
- [Testing Strategies](#testing-strategies)

## Patient Management

### 1. Patient Registration

**Event**: `PatientRegistered`
```php
class PatientRegistered implements ShouldBeStored
{
    public function __construct(
        public string $patientId,
        public string $firstName,
        public string $lastName,
        public string $email,
        public DateTimeImmutable $registeredAt
    ) {}
}

// Usage in Aggregate
public function registerPatient(
    string $patientId,
    string $firstName,
    string $lastName,
    string $email
): void {
    $this->recordThat(new PatientRegistered(
        patientId: $patientId,
        firstName: $firstName,
        lastName: $lastName,
        email: $email,
        registeredAt: new DateTimeImmutable()
    ));
```

### 2. Patient Information Update

**Event**: `PatientInformationUpdated`
class PatientInformationUpdated implements ShouldBeStored
        public array $changes,
        public string $updatedBy,
        public DateTimeImmutable $updatedAt

## Appointment Scheduling

### 1. Scheduling an Appointment

**Event**: `AppointmentScheduled`
class AppointmentScheduled implements ShouldBeStored
        public string $appointmentId,
        public string $doctorId,
        public DateTimeImmutable $scheduledTime,
        public int $durationMinutes,
        public string $reason,
        public string $scheduledBy

### 2. Rescheduling an Appointment

**Event**: `AppointmentRescheduled`
class AppointmentRescheduled implements ShouldBeStored
        public DateTimeImmutable $oldTime,
        public DateTimeImmutable $newTime,
        public string $rescheduledBy

## Medical Records

### 1. Adding a Medical Note

**Event**: `MedicalNoteAdded`
class MedicalNoteAdded implements ShouldBeStored
        public string $noteId,
        public string $content,
        public array $tags,
        public bool $isConfidential,
        public DateTimeImmutable $recordedAt

### 2. Updating Vital Signs

**Event**: `VitalSignsRecorded`
class VitalSignsRecorded implements ShouldBeStored
        public string $recordingId,
        public string $recordedBy,
        public array $vitals, // [type => value, unit]
        public ?string $notes,

## Billing and Insurance

### 1. Creating an Invoice

**Event**: `InvoiceCreated`
class InvoiceCreated implements ShouldBeStored
        public string $invoiceId,
        public array $lineItems,
        public string $status,
        public float $totalAmount,
        public string $currency,
        public DateTimeImmutable $createdAt

### 2. Insurance Claim Filed

**Event**: `InsuranceClaimFiled`
class InsuranceClaimFiled implements ShouldBeStored
        public string $claimId,
        public string $insuranceProviderId,
        public array $services, // [serviceId, description, amount]
        public DateTimeImmutable $filedAt

## Pharmacy and Prescriptions

### 1. Prescription Filled

**Event**: `PrescriptionFilled`
class PrescriptionFilled implements ShouldBeStored
        public string $fulfillmentId,
        public string $prescriptionId,
        public string $pharmacyId,
        public string $pharmacistId,
        public array $medications, // [medId, name, dosage, quantity]
        public DateTimeImmutable $filledAt

## Integration Patterns

### 1. External System Integration

**Event**: `ExternalSystemNotificationSent`
class ExternalSystemNotificationSent implements ShouldBeStored
        public string $notificationId,
        public string $systemName,
        public string $eventType,
        public array $payload,
        public ?string $response,
        public DateTimeImmutable $sentAt

## Testing Strategies

### 1. Unit Testing Aggregates

class PatientAggregateTest extends TestCase
    /** @test */
    public function it_can_register_a_patient()
        $patientId = 'patient-123';

        $aggregate = PatientAggregate::retrieve($patientId);

        $aggregate->registerPatient(
            firstName: 'John',
            lastName: 'Doe',
            email: 'john@example.com'
        )->persist();

        $this->assertDatabaseHas('stored_events', [
            'event_class' => PatientRegistered::class,
            'aggregate_uuid' => $patientId
        ]);

### 2. Testing Projectors

class PatientProjectorTest extends TestCase
    use RefreshProjection;

    public function it_projects_patient_registration()
        $event = new PatientRegistered(
            firstName: 'Jane',
            lastName: 'Smith',
            email: 'jane@example.com',
            registeredAt: now()
        );

        event($event);

        $this->assertDatabaseHas('patients', [
            'id' => $patientId,
            'email' => 'jane@example.com',
            'full_name' => 'Jane Smith'

## Conclusion

These examples demonstrate how event sourcing can be applied to various aspects of a healthcare application. By modeling domain events explicitly, we create a system that is:

1. **Auditable**: Every change is recorded
2. **Extensible**: New features can be added by introducing new events
3. **Resilient**: The system can be rebuilt by replaying events
4. **Understandable**: The business logic is expressed in terms of domain events

Remember to always consider the specific needs of your healthcare application and adjust these patterns accordingly.
---
title: "Practical Event Sourcing Examples for Healthcare"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "practical event sourcing examples for healthcare activity"
---
# Practical Event Sourcing Examples for Healthcare

## Table of Contents
- [Patient Management](#patient-management)
- [Appointment Scheduling](#appointment-scheduling)
- [Medical Records](#medical-records)
- [Billing and Insurance](#billing-and-insurance)
- [Pharmacy and Prescriptions](#pharmacy-and-prescriptions)
- [Integration Patterns](#integration-patterns)
- [Testing Strategies](#testing-strategies)

## Patient Management

### 1. Patient Registration

**Event**: `PatientRegistered`
```php
class PatientRegistered implements ShouldBeStored
{
    public function __construct(
        public string $patientId,
        public string $firstName,
        public string $lastName,
        public string $email,
        public DateTimeImmutable $registeredAt
    ) {}
}

// Usage in Aggregate
public function registerPatient(
    string $patientId,
    string $firstName,
    string $lastName,
    string $email
): void {
    $this->recordThat(new PatientRegistered(
        patientId: $patientId,
        firstName: $firstName,
        lastName: $lastName,
        email: $email,
        registeredAt: new DateTimeImmutable()
    ));
}
```

### 2. Patient Information Update

**Event**: `PatientInformationUpdated`
```php
class PatientInformationUpdated implements ShouldBeStored
{
    public function __construct(
        public string $patientId,
        public array $changes,
        public string $updatedBy,
        public DateTimeImmutable $updatedAt
    ) {}
}
```

## Appointment Scheduling

### 1. Scheduling an Appointment

**Event**: `AppointmentScheduled`
```php
class AppointmentScheduled implements ShouldBeStored
{
    public function __construct(
        public string $appointmentId,
        public string $patientId,
        public string $doctorId,
        public DateTimeImmutable $scheduledTime,
        public int $durationMinutes,
        public string $reason,
        public string $scheduledBy
    ) {}
}
```

### 2. Rescheduling an Appointment

**Event**: `AppointmentRescheduled`
```php
class AppointmentRescheduled implements ShouldBeStored
{
    public function __construct(
        public string $appointmentId,
        public DateTimeImmutable $oldTime,
        public DateTimeImmutable $newTime,
        public string $reason,
        public string $rescheduledBy
    ) {}
}
```

## Medical Records

### 1. Adding a Medical Note

**Event**: `MedicalNoteAdded`
```php
class MedicalNoteAdded implements ShouldBeStored
{
    public function __construct(
        public string $noteId,
        public string $patientId,
        public string $doctorId,
        public string $content,
        public array $tags,
        public bool $isConfidential,
        public DateTimeImmutable $recordedAt
    ) {}
}
```

### 2. Updating Vital Signs

**Event**: `VitalSignsRecorded`
```php
class VitalSignsRecorded implements ShouldBeStored
{
    public function __construct(
        public string $recordingId,
        public string $patientId,
        public string $recordedBy,
        public array $vitals, // [type => value, unit]
        public ?string $notes,
        public DateTimeImmutable $recordedAt
    ) {}
}
```

## Billing and Insurance

### 1. Creating an Invoice

**Event**: `InvoiceCreated`
```php
class InvoiceCreated implements ShouldBeStored
{
    public function __construct(
        public string $invoiceId,
        public string $patientId,
        public array $lineItems,
        public string $status,
        public float $totalAmount,
        public string $currency,
        public DateTimeImmutable $createdAt
    ) {}
}
```

### 2. Insurance Claim Filed

**Event**: `InsuranceClaimFiled`
```php
class InsuranceClaimFiled implements ShouldBeStored
{
    public function __construct(
        public string $claimId,
        public string $patientId,
        public string $insuranceProviderId,
        public array $services, // [serviceId, description, amount]
        public string $status,
        public DateTimeImmutable $filedAt
    ) {}
}
```

## Pharmacy and Prescriptions

### 1. Prescription Filled

**Event**: `PrescriptionFilled`
```php
class PrescriptionFilled implements ShouldBeStored
{
    public function __construct(
        public string $fulfillmentId,
        public string $prescriptionId,
        public string $pharmacyId,
        public string $pharmacistId,
        public array $medications, // [medId, name, dosage, quantity]
        public string $status,
        public DateTimeImmutable $filledAt
    ) {}
}
```

## Integration Patterns

### 1. External System Integration

**Event**: `ExternalSystemNotificationSent`
```php
class ExternalSystemNotificationSent implements ShouldBeStored
{
    public function __construct(
        public string $notificationId,
        public string $systemName,
        public string $eventType,
        public array $payload,
        public string $status,
        public ?string $response,
        public DateTimeImmutable $sentAt
    ) {}
}
```

## Testing Strategies

### 1. Unit Testing Aggregates

```php
class PatientAggregateTest extends TestCase
{
    /** @test */
    public function it_can_register_a_patient()
    {
        $patientId = 'patient-123';
        
        $aggregate = PatientAggregate::retrieve($patientId);
        
        $aggregate->registerPatient(
            patientId: $patientId,
            firstName: 'John',
            lastName: 'Doe',
            email: 'john@example.com'
        )->persist();
        
        $this->assertDatabaseHas('stored_events', [
            'event_class' => PatientRegistered::class,
            'aggregate_uuid' => $patientId
        ]);
    }
}
```

### 2. Testing Projectors

```php
class PatientProjectorTest extends TestCase
{
    use RefreshProjection;
    
    /** @test */
    public function it_projects_patient_registration()
    {
        $patientId = 'patient-123';
        $event = new PatientRegistered(
            patientId: $patientId,
            firstName: 'Jane',
            lastName: 'Smith',
            email: 'jane@example.com',
            registeredAt: now()
        );
        
        event($event);
        
        $this->assertDatabaseHas('patients', [
            'id' => $patientId,
            'email' => 'jane@example.com',
            'full_name' => 'Jane Smith'
        ]);
    }
}
```

## Conclusion

These examples demonstrate how event sourcing can be applied to various aspects of a healthcare application. By modeling domain events explicitly, we create a system that is:

1. **Auditable**: Every change is recorded
2. **Extensible**: New features can be added by introducing new events
3. **Resilient**: The system can be rebuilt by replaying events
4. **Understandable**: The business logic is expressed in terms of domain events

Remember to always consider the specific needs of your healthcare application and adjust these patterns accordingly.---
module: theme
topic: event-sourcing-examples
canonical: ../../../Themes/docs/shared-components/event-sourcing-examples-duplicate.md

See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-examples-duplicate.md
See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-examples-duplicate.md


---

## Fonte: `docs/event-sourcing-introduction-duplicate.md`

---
title: "Event Sourcing in `<nome progetto>`"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "event sourcing in `<nome progetto>` activity"
---
# Event Sourcing in `<nome progetto>`

## Introduction to Event Sourcing
Event Sourcing is an architectural pattern where application state is derived from a sequence of events. Instead of storing the current state in a database, the application stores all events that led to the current state. This approach is particularly beneficial in a healthcare context like `<nome progetto>` for tracking patient activities, medical records, and system interactions with full auditability.
# Event Sourcing in `<nome progetto>`

## Introduction to Event Sourcing
Event Sourcing is an architectural pattern where application state is derived from a sequence of events. Instead of storing the current state in a database, the application stores all events that led to the current state. This approach is particularly beneficial in a healthcare context like `<nome progetto>` for tracking patient activities, medical records, and system interactions with full auditability.

### Key Concepts
- **Events**: Discrete actions or changes in the system (e.g., `PatientRegistered`, `AppointmentScheduled`).
- **Event Store**: A database or log where all events are stored in sequence.
- **Aggregates**: Domain objects that handle commands and produce events (e.g., a `Patient` aggregate).
- **Projectors**: Components that listen to events and build read models or projections for querying.
- **Reactors**: Components that react to events to trigger side effects (e.g., sending notifications).

### Benefits for Healthcare Applications
- **Audit Trail**: Every action is recorded, crucial for compliance with healthcare regulations.
- **Reconstruction**: Ability to reconstruct past states for debugging or analysis.
- **Flexibility**: Easy to extend with new features by adding new event types and projectors.
- **Accuracy**: Ensures data integrity by replaying events to validate current state.

## Spatie Laravel Event Sourcing
The `spatie/laravel-event-sourcing` package provides a robust implementation of event sourcing for Laravel applications. It simplifies creating aggregates, storing events, and building projections.

### Installation
```bash
composer require spatie/laravel-event-sourcing
php artisan vendor:publish --provider="Spatie\EventSourcing\EventSourcingServiceProvider" --tag="event-sourcing-migrations"
php artisan migrate
```

### Core Components
1. **Aggregates**: Represent domain entities and handle business logic.
2. **Events**: Define what happened in the system.
3. **Projectors**: Build read models from events for efficient querying.
4. **Reactors**: Handle side effects like notifications or external API calls.

## Application in `<nome progetto>`
In a healthcare system like `<nome progetto>`, event sourcing can be applied to:
## Application in `<nome progetto>`
In a healthcare system like `<nome progetto>`, event sourcing can be applied to:
- **Patient Management**: Track registration, updates to personal information, and medical history as events.
- **Appointment Scheduling**: Record scheduling, rescheduling, and cancellation of appointments.
- **Medical Records**: Log diagnoses, treatments, and prescriptions with full history.
- **Billing and Insurance**: Track financial transactions and claims processing.

### Example: Patient Registration
```php
// app/Aggregates/PatientAggregate.php
namespace App\Aggregates;

use Spatie\EventSourcing\AggregateRoots\AggregateRoot;
use App\Events\PatientRegistered;
use App\Events\PatientUpdated;

class PatientAggregate extends AggregateRoot
{
    public function register(array $data)
    {
        $this->recordThat(new PatientRegistered($data));
        return $this;
    }

    public function update(array $data)
    {
        $this->recordThat(new PatientUpdated($data));
        return $this;
    }
}

// app/Events/PatientRegistered.php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class PatientRegistered extends ShouldBeStored
{
    public function __construct(public array $data)
    {
    }
}

// app/Events/PatientUpdated.php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class PatientUpdated extends ShouldBeStored
{
    public function __construct(public array $data)
    {
    }
}

// app/Projectors/PatientProjector.php
namespace App\Projectors;

use Spatie\EventSourcing\Projectionist\EloquentStoredEventRepository;
use Spatie\EventSourcing\Projectionist\Projector;
use App\Events\PatientRegistered;
use App\Events\PatientUpdated;
use App\Models\Patient;

class PatientProjector implements Projector
{
    public function onPatientRegistered(PatientRegistered $event, string $aggregateUuid)
    {
        Patient::create([
            'uuid' => $aggregateUuid,
            'data' => $event->data,
        ]);
    }

    public function onPatientUpdated(PatientUpdated $event, string $aggregateUuid)
    {
        $patient = Patient::where('uuid', $aggregateUuid)->first();
        $patient->update(['data' => array_merge($patient->data, $event->data)]);
    }
}
```

### Usage in Controller
```php
// app/Http/Controllers/PatientController.php
use App\Aggregates\PatientAggregate;

public function store(Request $request)
{
    $patientData = $request->validate([
        'name' => 'required',
        'dob' => 'required|date',
        'address' => 'required',
    ]);

    PatientAggregate::make()->register($patientData)->persist();

    return redirect()->route('patients.index');
}
```

## Best Practices for `<nome progetto>`
## Best Practices for `<nome progetto>`
1. **Granular Events**: Define specific events for each action (e.g., `PatientRegistered`, `AppointmentScheduled`) to ensure detailed tracking.
2. **Audit Compliance**: Store events indefinitely to meet healthcare audit requirements.
3. **Performance Optimization**: Use projectors to build efficient read models for frequent queries, avoiding real-time event replay in production.
4. **Security**: Encrypt sensitive event data (e.g., patient information) within the event store.
5. **Reactors for Notifications**: Implement reactors for sending emails or SMS notifications on critical events like appointment confirmations.

## Resources
- [Spatie Laravel Event Sourcing](https://github.com/spatie/laravel-event-sourcing)
- [Spatie Documentation](https://docs.spatie.be/laravel-event-projector/v1/introduction)
- [Microsoft Azure Event Sourcing Pattern](https://docs.microsoft.com/en-us/azure/architecture/patterns/event-sourcing)
- [Larabank Examples](https://github.com/spatie/larabank-traditional)

This introduction to event sourcing sets the foundation for implementing a robust activity tracking system in `<nome progetto>`, ensuring full traceability and compliance with healthcare standards.
This introduction to event sourcing sets the foundation for implementing a robust activity tracking system in `<nome progetto>`, ensuring full traceability and compliance with healthcare standards.
---
title: "Event Sourcing in `<nome progetto>`"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "event sourcing in `<nome progetto>` activity"
---
# Event Sourcing in `<nome progetto>`

See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-introduction-duplicate.md
See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-introduction-duplicate.md
See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-introduction-duplicate.md
## Introduction to Event Sourcing
Event Sourcing is an architectural pattern where application state is derived from a sequence of events. Instead of storing the current state in a database, the application stores all events that led to the current state. This approach is particularly beneficial in a healthcare context like `<nome progetto>` for tracking patient activities, medical records, and system interactions with full auditability.
# Event Sourcing in `<nome progetto>`

## Introduction to Event Sourcing
Event Sourcing is an architectural pattern where application state is derived from a sequence of events. Instead of storing the current state in a database, the application stores all events that led to the current state. This approach is particularly beneficial in a healthcare context like `<nome progetto>` for tracking patient activities, medical records, and system interactions with full auditability.

### Key Concepts
- **Events**: Discrete actions or changes in the system (e.g., `PatientRegistered`, `AppointmentScheduled`).
- **Event Store**: A database or log where all events are stored in sequence.
- **Aggregates**: Domain objects that handle commands and produce events (e.g., a `Patient` aggregate).
- **Projectors**: Components that listen to events and build read models or projections for querying.
- **Reactors**: Components that react to events to trigger side effects (e.g., sending notifications).

### Benefits for Healthcare Applications
- **Audit Trail**: Every action is recorded, crucial for compliance with healthcare regulations.
- **Reconstruction**: Ability to reconstruct past states for debugging or analysis.
- **Flexibility**: Easy to extend with new features by adding new event types and projectors.
- **Accuracy**: Ensures data integrity by replaying events to validate current state.

## Spatie Laravel Event Sourcing
The `spatie/laravel-event-sourcing` package provides a robust implementation of event sourcing for Laravel applications. It simplifies creating aggregates, storing events, and building projections.

### Installation
```bash
composer require spatie/laravel-event-sourcing
php artisan vendor:publish --provider="Spatie\EventSourcing\EventSourcingServiceProvider" --tag="event-sourcing-migrations"
php artisan migrate
```

### Core Components
1. **Aggregates**: Represent domain entities and handle business logic.
2. **Events**: Define what happened in the system.
3. **Projectors**: Build read models from events for efficient querying.
4. **Reactors**: Handle side effects like notifications or external API calls.

## Application in `<nome progetto>`
In a healthcare system like `<nome progetto>`, event sourcing can be applied to:
## Application in `<nome progetto>`
In a healthcare system like `<nome progetto>`, event sourcing can be applied to:
- **Patient Management**: Track registration, updates to personal information, and medical history as events.
- **Appointment Scheduling**: Record scheduling, rescheduling, and cancellation of appointments.
- **Medical Records**: Log diagnoses, treatments, and prescriptions with full history.
- **Billing and Insurance**: Track financial transactions and claims processing.

### Example: Patient Registration
```php
// app/Aggregates/PatientAggregate.php
namespace App\Aggregates;

use Spatie\EventSourcing\AggregateRoots\AggregateRoot;
use App\Events\PatientRegistered;
use App\Events\PatientUpdated;

class PatientAggregate extends AggregateRoot
{
    public function register(array $data)
    {
        $this->recordThat(new PatientRegistered($data));
        return $this;
    }

    public function update(array $data)
    {
        $this->recordThat(new PatientUpdated($data));
        return $this;
    }
}

// app/Events/PatientRegistered.php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class PatientRegistered extends ShouldBeStored
{
    public function __construct(public array $data)
    {
    }
}

// app/Events/PatientUpdated.php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class PatientUpdated extends ShouldBeStored
{
    public function __construct(public array $data)
    {
    }
}

// app/Projectors/PatientProjector.php
namespace App\Projectors;

use Spatie\EventSourcing\Projectionist\EloquentStoredEventRepository;
use Spatie\EventSourcing\Projectionist\Projector;
use App\Events\PatientRegistered;
use App\Events\PatientUpdated;
use App\Models\Patient;

class PatientProjector implements Projector
{
    public function onPatientRegistered(PatientRegistered $event, string $aggregateUuid)
    {
        Patient::create([
            'uuid' => $aggregateUuid,
            'data' => $event->data,
        ]);
    }

    public function onPatientUpdated(PatientUpdated $event, string $aggregateUuid)
    {
        $patient = Patient::where('uuid', $aggregateUuid)->first();
        $patient->update(['data' => array_merge($patient->data, $event->data)]);
    }
}
```

### Usage in Controller
```php
// app/Http/Controllers/PatientController.php
use App\Aggregates\PatientAggregate;

public function store(Request $request)
{
    $patientData = $request->validate([
        'name' => 'required',
        'dob' => 'required|date',
        'address' => 'required',
    ]);

    PatientAggregate::make()->register($patientData)->persist();

    return redirect()->route('patients.index');
}
```

## Best Practices for `<nome progetto>`
## Best Practices for `<nome progetto>`
1. **Granular Events**: Define specific events for each action (e.g., `PatientRegistered`, `AppointmentScheduled`) to ensure detailed tracking.
2. **Audit Compliance**: Store events indefinitely to meet healthcare audit requirements.
3. **Performance Optimization**: Use projectors to build efficient read models for frequent queries, avoiding real-time event replay in production.
4. **Security**: Encrypt sensitive event data (e.g., patient information) within the event store.
5. **Reactors for Notifications**: Implement reactors for sending emails or SMS notifications on critical events like appointment confirmations.

## Resources
- [Spatie Laravel Event Sourcing](https://github.com/spatie/laravel-event-sourcing)
- [Spatie Documentation](https://docs.spatie.be/laravel-event-projector/v1/introduction)
- [Microsoft Azure Event Sourcing Pattern](https://docs.microsoft.com/en-us/azure/architecture/patterns/event-sourcing)
- [Larabank Examples](https://github.com/spatie/larabank-traditional)

This introduction to event sourcing sets the foundation for implementing a robust activity tracking system in `<nome progetto>`, ensuring full traceability and compliance with healthcare standards.
This introduction to event sourcing sets the foundation for implementing a robust activity tracking system in `<nome progetto>`, ensuring full traceability and compliance with healthcare standards.=======
See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-introduction-duplicate.md
See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-introduction-duplicate.md


---

## Fonte: `docs/event-sourcing-introduction.md`

---
title: "Event Sourcing in `saluteora`"
qmd: "activity event sourcing introduction md"
type: note
tags: [documentation]
---

# Event Sourcing in `saluteora`

## Introduction to Event Sourcing
Event Sourcing is an architectural pattern where application state is derived from a sequence of events. Instead of storing the current state in a database, the application stores all events that led to the current state. This approach is particularly beneficial in a healthcare context like `saluteora` for tracking patient activities, medical records, and system interactions with full auditability.

### Key Concepts
- **Events**: Discrete actions or changes in the system (e.g., `PatientRegistered`, `AppointmentScheduled`).
- **Event Store**: A database or log where all events are stored in sequence.
- **Aggregates**: Domain objects that handle commands and produce events (e.g., a `Patient` aggregate).
- **Projectors**: Components that listen to events and build read models or projections for querying.
- **Reactors**: Components that react to events to trigger side effects (e.g., sending notifications).

### Benefits for Healthcare Applications
- **Audit Trail**: Every action is recorded, crucial for compliance with healthcare regulations.
- **Reconstruction**: Ability to reconstruct past states for debugging or analysis.
- **Flexibility**: Easy to extend with new features by adding new event types and projectors.
- **Accuracy**: Ensures data integrity by replaying events to validate current state.

## Spatie Laravel Event Sourcing
The `spatie/laravel-event-sourcing` package provides a robust implementation of event sourcing for Laravel applications. It simplifies creating aggregates, storing events, and building projections.

### Installation
```bash
composer require spatie/laravel-event-sourcing
php artisan vendor:publish --provider="Spatie\EventSourcing\EventSourcingServiceProvider" --tag="event-sourcing-migrations"
php artisan migrate
```

### Core Components
1. **Aggregates**: Represent domain entities and handle business logic.
2. **Events**: Define what happened in the system.
3. **Projectors**: Build read models from events for efficient querying.
4. **Reactors**: Handle side effects like notifications or external API calls.

## Application in `saluteora`
In a healthcare system like `saluteora`, event sourcing can be applied to:
- **Patient Management**: Track registration, updates to personal information, and medical history as events.
- **Appointment Scheduling**: Record scheduling, rescheduling, and cancellation of appointments.
- **Medical Records**: Log diagnoses, treatments, and prescriptions with full history.
- **Billing and Insurance**: Track financial transactions and claims processing.

### Example: Patient Registration
```php
// app/Aggregates/PatientAggregate.php
namespace App\Aggregates;

use Spatie\EventSourcing\AggregateRoots\AggregateRoot;
use App\Events\PatientRegistered;
use App\Events\PatientUpdated;

class PatientAggregate extends AggregateRoot
{
    public function register(array $data)
    {
        $this->recordThat(new PatientRegistered($data));
        return $this;
    }

    public function update(array $data)
    {
        $this->recordThat(new PatientUpdated($data));
        return $this;
    }
}

// app/Events/PatientRegistered.php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class PatientRegistered extends ShouldBeStored
{
    public function __construct(public array $data)
    {
    }
}

// app/Events/PatientUpdated.php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class PatientUpdated extends ShouldBeStored
{
    public function __construct(public array $data)
    {
    }
}

// app/Projectors/PatientProjector.php
namespace App\Projectors;

use Spatie\EventSourcing\Projectionist\EloquentStoredEventRepository;
use Spatie\EventSourcing\Projectionist\Projector;
use App\Events\PatientRegistered;
use App\Events\PatientUpdated;
use App\Models\Patient;

class PatientProjector implements Projector
{
    public function onPatientRegistered(PatientRegistered $event, string $aggregateUuid)
    {
        Patient::create([
            'uuid' => $aggregateUuid,
            'data' => $event->data,
        ]);
    }

    public function onPatientUpdated(PatientUpdated $event, string $aggregateUuid)
    {
        $patient = Patient::where('uuid', $aggregateUuid)->first();
        $patient->update(['data' => array_merge($patient->data, $event->data)]);
    }
}
```

### Usage in Controller
```php
// app/Http/Controllers/PatientController.php
use App\Aggregates\PatientAggregate;

public function store(Request $request)
{
    $patientData = $request->validate([
        'name' => 'required',
        'dob' => 'required|date',
        'address' => 'required',
    ]);

    PatientAggregate::make()->register($patientData)->persist();

    return redirect()->route('patients.index');
}
```

## Best Practices for `saluteora`
1. **Granular Events**: Define specific events for each action (e.g., `PatientRegistered`, `AppointmentScheduled`) to ensure detailed tracking.
2. **Audit Compliance**: Store events indefinitely to meet healthcare audit requirements.
3. **Performance Optimization**: Use projectors to build efficient read models for frequent queries, avoiding real-time event replay in production.
4. **Security**: Encrypt sensitive event data (e.g., patient information) within the event store.
5. **Reactors for Notifications**: Implement reactors for sending emails or SMS notifications on critical events like appointment confirmations.

## Resources
- [Spatie Laravel Event Sourcing](https://github.com/spatie/laravel-event-sourcing)
- [Spatie Documentation](https://docs.spatie.be/laravel-event-projector/v1/introduction)
- [Microsoft Azure Event Sourcing Pattern](https://docs.microsoft.com/en-us/azure/architecture/patterns/event-sourcing)
- [Larabank Examples](https://github.com/spatie/larabank-traditional)

This introduction to event sourcing sets the foundation for implementing a robust activity tracking system in `saluteora`, ensuring full traceability and compliance with healthcare standards.---
module: theme
topic: event-sourcing-introduction
canonical: ../../../Themes/docs/shared-components/event-sourcing-introduction-duplicate.md

# Event Sourcing in `<nome progetto>`

## Introduction to Event Sourcing
Event Sourcing is an architectural pattern where application state is derived from a sequence of events. Instead of storing the current state in a database, the application stores all events that led to the current state. This approach is particularly beneficial in a healthcare context like `<nome progetto>` for tracking patient activities, medical records, and system interactions with full auditability.

### Key Concepts
- **Events**: Discrete actions or changes in the system (e.g., `PatientRegistered`, `AppointmentScheduled`).
- **Event Store**: A database or log where all events are stored in sequence.
- **Aggregates**: Domain objects that handle commands and produce events (e.g., a `Patient` aggregate).
- **Projectors**: Components that listen to events and build read models or projections for querying.
- **Reactors**: Components that react to events to trigger side effects (e.g., sending notifications).

### Benefits for Healthcare Applications
- **Audit Trail**: Every action is recorded, crucial for compliance with healthcare regulations.
- **Reconstruction**: Ability to reconstruct past states for debugging or analysis.
- **Flexibility**: Easy to extend with new features by adding new event types and projectors.
- **Accuracy**: Ensures data integrity by replaying events to validate current state.

## Spatie Laravel Event Sourcing
The `spatie/laravel-event-sourcing` package provides a robust implementation of event sourcing for Laravel applications. It simplifies creating aggregates, storing events, and building projections.

### Installation
```bash
composer require spatie/laravel-event-sourcing
php artisan vendor:publish --provider="Spatie\EventSourcing\EventSourcingServiceProvider" --tag="event-sourcing-migrations"
php artisan migrate
```

### Core Components
1. **Aggregates**: Represent domain entities and handle business logic.
2. **Events**: Define what happened in the system.
3. **Projectors**: Build read models from events for efficient querying.
4. **Reactors**: Handle side effects like notifications or external API calls.

## Application in `<nome progetto>`
In a healthcare system like `<nome progetto>`, event sourcing can be applied to:
- **Patient Management**: Track registration, updates to personal information, and medical history as events.
- **Appointment Scheduling**: Record scheduling, rescheduling, and cancellation of appointments.
- **Medical Records**: Log diagnoses, treatments, and prescriptions with full history.
- **Billing and Insurance**: Track financial transactions and claims processing.

### Example: Patient Registration
```php
// app/Aggregates/PatientAggregate.php
namespace App\Aggregates;

use Spatie\EventSourcing\AggregateRoots\AggregateRoot;
use App\Events\PatientRegistered;
use App\Events\PatientUpdated;

class PatientAggregate extends AggregateRoot
{
    public function register(array $data)
        $this->recordThat(new PatientRegistered($data));
        return $this;
    }

    public function update(array $data)
        $this->recordThat(new PatientUpdated($data));

// app/Events/PatientRegistered.php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class PatientRegistered extends ShouldBeStored
    public function __construct(public array $data)

// app/Events/PatientUpdated.php


class PatientUpdated extends ShouldBeStored

// app/Projectors/PatientProjector.php
namespace App\Projectors;

use Spatie\EventSourcing\Projectionist\EloquentStoredEventRepository;
use Spatie\EventSourcing\Projectionist\Projector;
use App\Models\Patient;

class PatientProjector implements Projector
    public function onPatientRegistered(PatientRegistered $event, string $aggregateUuid)
        Patient::create([
            'uuid' => $aggregateUuid,
            'data' => $event->data,
        ]);

    public function onPatientUpdated(PatientUpdated $event, string $aggregateUuid)
        $patient = Patient::where('uuid', $aggregateUuid)->first();
        $patient->update(['data' => array_merge($patient->data, $event->data)]);

### Usage in Controller
// app/Http/Controllers/PatientController.php
use App\Aggregates\PatientAggregate;

public function store(Request $request)
    $patientData = $request->validate([
        'name' => 'required',
        'dob' => 'required|date',
        'address' => 'required',

    PatientAggregate::make()->register($patientData)->persist();

    return redirect()->route('patients.index');

## Best Practices for `<nome progetto>`
1. **Granular Events**: Define specific events for each action (e.g., `PatientRegistered`, `AppointmentScheduled`) to ensure detailed tracking.
2. **Audit Compliance**: Store events indefinitely to meet healthcare audit requirements.
3. **Performance Optimization**: Use projectors to build efficient read models for frequent queries, avoiding real-time event replay in production.
4. **Security**: Encrypt sensitive event data (e.g., patient information) within the event store.
5. **Reactors for Notifications**: Implement reactors for sending emails or SMS notifications on critical events like appointment confirmations.

## Resources
- [Spatie Laravel Event Sourcing](https://github.com/spatie/laravel-event-sourcing)
- [Spatie Documentation](https://docs.spatie.be/laravel-event-projector/v1/introduction)
- [Microsoft Azure Event Sourcing Pattern](https://docs.microsoft.com/en-us/azure/architecture/patterns/event-sourcing)
- [Larabank Examples](https://github.com/spatie/larabank-traditional)

This introduction to event sourcing sets the foundation for implementing a robust activity tracking system in `saluteora`, ensuring full traceability and compliance with healthcare standards.

## Application in `saluteora`
In a healthcare system like `saluteora`, event sourcing can be applied to:
- **Patient Management**: Track registration, updates to personal information, and medical history as events.
- **Appointment Scheduling**: Record scheduling, rescheduling, and cancellation of appointments.
- **Medical Records**: Log diagnoses, treatments, and prescriptions with full history.
- **Billing and Insurance**: Track financial transactions and claims processing.

### Example: Patient Registration
```php
// app/Aggregates/PatientAggregate.php
namespace App\Aggregates;

use Spatie\EventSourcing\AggregateRoots\AggregateRoot;
use App\Events\PatientRegistered;
use App\Events\PatientUpdated;

class PatientAggregate extends AggregateRoot
{
    public function register(array $data)
    {
        $this->recordThat(new PatientRegistered($data));
        return $this;
    }

    public function update(array $data)
    {
        $this->recordThat(new PatientUpdated($data));
        return $this;
    }
}

// app/Events/PatientRegistered.php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class PatientRegistered extends ShouldBeStored
{
    public function __construct(public array $data)
    {
    }
}

// app/Events/PatientUpdated.php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class PatientUpdated extends ShouldBeStored
{
    public function __construct(public array $data)
    {
    }
}

// app/Projectors/PatientProjector.php
namespace App\Projectors;

use Spatie\EventSourcing\Projectionist\EloquentStoredEventRepository;
use Spatie\EventSourcing\Projectionist\Projector;
use App\Events\PatientRegistered;
use App\Events\PatientUpdated;
use App\Models\Patient;

class PatientProjector implements Projector
{
    public function onPatientRegistered(PatientRegistered $event, string $aggregateUuid)
    {
        Patient::create([
            'uuid' => $aggregateUuid,
            'data' => $event->data,
        ]);
    }

    public function onPatientUpdated(PatientUpdated $event, string $aggregateUuid)
    {
        $patient = Patient::where('uuid', $aggregateUuid)->first();
        $patient->update(['data' => array_merge($patient->data, $event->data)]);
    }
}
```

### Usage in Controller
```php
// app/Http/Controllers/PatientController.php
use App\Aggregates\PatientAggregate;

public function store(Request $request)
{
    $patientData = $request->validate([
        'name' => 'required',
        'dob' => 'required|date',
        'address' => 'required',
    ]);

    PatientAggregate::make()->register($patientData)->persist();

    return redirect()->route('patients.index');
}
```

## Best Practices for `saluteora`
1. **Granular Events**: Define specific events for each action (e.g., `PatientRegistered`, `AppointmentScheduled`) to ensure detailed tracking.
2. **Audit Compliance**: Store events indefinitely to meet healthcare audit requirements.
3. **Performance Optimization**: Use projectors to build efficient read models for frequent queries, avoiding real-time event replay in production.
4. **Security**: Encrypt sensitive event data (e.g., patient information) within the event store.
5. **Reactors for Notifications**: Implement reactors for sending emails or SMS notifications on critical events like appointment confirmations.

## Resources
- [Spatie Laravel Event Sourcing](https://github.com/spatie/laravel-event-sourcing)
- [Spatie Documentation](https://docs.spatie.be/laravel-event-projector/v1/introduction)
- [Microsoft Azure Event Sourcing Pattern](https://docs.microsoft.com/en-us/azure/architecture/patterns/event-sourcing)
- [Larabank Examples](https://github.com/spatie/larabank-traditional)

This introduction to event sourcing sets the foundation for implementing a robust activity tracking system in `saluteora`, ensuring full traceability and compliance with healthcare standards.
# Event Sourcing in `saluteora`

## Introduction to Event Sourcing
Event Sourcing is an architectural pattern where application state is derived from a sequence of events. Instead of storing the current state in a database, the application stores all events that led to the current state. This approach is particularly beneficial in a healthcare context like `saluteora` for tracking patient activities, medical records, and system interactions with full auditability.

### Key Concepts
- **Events**: Discrete actions or changes in the system (e.g., `PatientRegistered`, `AppointmentScheduled`).
- **Event Store**: A database or log where all events are stored in sequence.
- **Aggregates**: Domain objects that handle commands and produce events (e.g., a `Patient` aggregate).
- **Projectors**: Components that listen to events and build read models or projections for querying.
- **Reactors**: Components that react to events to trigger side effects (e.g., sending notifications).

### Benefits for Healthcare Applications
- **Audit Trail**: Every action is recorded, crucial for compliance with healthcare regulations.
- **Reconstruction**: Ability to reconstruct past states for debugging or analysis.
- **Flexibility**: Easy to extend with new features by adding new event types and projectors.
- **Accuracy**: Ensures data integrity by replaying events to validate current state.

## Spatie Laravel Event Sourcing
The `spatie/laravel-event-sourcing` package provides a robust implementation of event sourcing for Laravel applications. It simplifies creating aggregates, storing events, and building projections.

### Installation
```bash
composer require spatie/laravel-event-sourcing
php artisan vendor:publish --provider="Spatie\EventSourcing\EventSourcingServiceProvider" --tag="event-sourcing-migrations"
php artisan migrate
```

### Core Components
1. **Aggregates**: Represent domain entities and handle business logic.
2. **Events**: Define what happened in the system.
3. **Projectors**: Build read models from events for efficient querying.
4. **Reactors**: Handle side effects like notifications or external API calls.

## Application in `saluteora`
In a healthcare system like `saluteora`, event sourcing can be applied to:
- **Patient Management**: Track registration, updates to personal information, and medical history as events.
- **Appointment Scheduling**: Record scheduling, rescheduling, and cancellation of appointments.
- **Medical Records**: Log diagnoses, treatments, and prescriptions with full history.
- **Billing and Insurance**: Track financial transactions and claims processing.

### Example: Patient Registration
```php
// app/Aggregates/PatientAggregate.php
namespace App\Aggregates;

use Spatie\EventSourcing\AggregateRoots\AggregateRoot;
use App\Events\PatientRegistered;
use App\Events\PatientUpdated;

class PatientAggregate extends AggregateRoot
{
    public function register(array $data)
    {
        $this->recordThat(new PatientRegistered($data));
        return $this;
    }

    public function update(array $data)
    {
        $this->recordThat(new PatientUpdated($data));
        return $this;
    }
}

// app/Events/PatientRegistered.php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class PatientRegistered extends ShouldBeStored
{
    public function __construct(public array $data)
    {
    }
}

// app/Events/PatientUpdated.php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class PatientUpdated extends ShouldBeStored
{
    public function __construct(public array $data)
    {
    }
}

// app/Projectors/PatientProjector.php
namespace App\Projectors;

use Spatie\EventSourcing\Projectionist\EloquentStoredEventRepository;
use Spatie\EventSourcing\Projectionist\Projector;
use App\Events\PatientRegistered;
use App\Events\PatientUpdated;
use App\Models\Patient;

class PatientProjector implements Projector
{
    public function onPatientRegistered(PatientRegistered $event, string $aggregateUuid)
    {
        Patient::create([
            'uuid' => $aggregateUuid,
            'data' => $event->data,
        ]);
    }

    public function onPatientUpdated(PatientUpdated $event, string $aggregateUuid)
    {
        $patient = Patient::where('uuid', $aggregateUuid)->first();
        $patient->update(['data' => array_merge($patient->data, $event->data)]);
    }
}
```

### Usage in Controller
```php
// app/Http/Controllers/PatientController.php
use App\Aggregates\PatientAggregate;

public function store(Request $request)
{
    $patientData = $request->validate([
        'name' => 'required',
        'dob' => 'required|date',
        'address' => 'required',
    ]);

    PatientAggregate::make()->register($patientData)->persist();

    return redirect()->route('patients.index');
}
```

## Best Practices for `saluteora`
1. **Granular Events**: Define specific events for each action (e.g., `PatientRegistered`, `AppointmentScheduled`) to ensure detailed tracking.
2. **Audit Compliance**: Store events indefinitely to meet healthcare audit requirements.
3. **Performance Optimization**: Use projectors to build efficient read models for frequent queries, avoiding real-time event replay in production.
4. **Security**: Encrypt sensitive event data (e.g., patient information) within the event store.
5. **Reactors for Notifications**: Implement reactors for sending emails or SMS notifications on critical events like appointment confirmations.

## Resources
- [Spatie Laravel Event Sourcing](https://github.com/spatie/laravel-event-sourcing)
- [Spatie Documentation](https://docs.spatie.be/laravel-event-projector/v1/introduction)
- [Microsoft Azure Event Sourcing Pattern](https://docs.microsoft.com/en-us/azure/architecture/patterns/event-sourcing)
- [Larabank Examples](https://github.com/spatie/larabank-traditional)

This introduction to event sourcing sets the foundation for implementing a robust activity tracking system in `saluteora`, ensuring full traceability and compliance with healthcare standards.
---
module: theme
topic: event-sourcing-introduction
canonical: ../../../Themes/docs/shared-components/event-sourcing-introduction-duplicate.md
---

See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-introduction-duplicate.md
This introduction to event sourcing sets the foundation for implementing a robust activity tracking system in `saluteora`, ensuring full traceability and compliance with healthcare standards.


---

## Fonte: `docs/filament/filament-v4-icon-size-fix.md`

---
title: "Filament v4 Icon Size Attribute Fix"
qmd: "activity filament filament v4 icon size fix md"
type: note
tags: [documentation]
---

# Filament v4 Icon Size Attribute Fix

## Issue Description
After upgrading to Filament v4, the application was throwing `TypeError` when using `x-filament::icon` components with string `size` attributes.

**Error Message:**
```
TypeError - Internal Server Error
Filament\Support\generate_icon_html(): Argument #4 ($size) must be of type ?Filament\Support\Enums\IconSize, string given
```

## Root Cause
In Filament v4, the `size` attribute for icons changed from accepting string values to requiring the `IconSize` enum type.

**Before (Filament v3):**
```blade
<x-filament::icon icon="fas-futbol" size="24" />
<x-filament::icon :icon="$icon" :size="24" />
```

**After (Filament v4):**
```blade
<x-filament::icon icon="fas-futbol" class="w-6 h-6" />
<x-filament::icon :icon="$icon" class="size-6" />
```

## Files Fixed

1. **Modules/UI/resources/views/filament/widgets/stat-with-icon.blade.php**
   - Removed `size="24"` from icon component
   - Kept `class="w-auto h-12"` for size control

2. **Modules/UI/resources/views/filament/widgets/overlook.blade.php**
   - Removed `:size="24"` from icon component
   - Size controlled via CSS classes `h-36`

3. **Modules/Quaeris/resources/views/filament/widgets/overlook-stats.blade.php**
3. **Modules/<nome progetto>/resources/views/filament/widgets/overlook-stats.blade.php**
3. **Modules/Quaeris/resources/views/filament/widgets/overlook-stats.blade.php**3. **Modules/<nome progetto>/resources/views/filament/widgets/overlook-stats.blade.php**
   - Removed `:size="24"` from two icon instances
   - Size controlled via CSS classes `size-4` and `h-36`

4. **Modules/Chart/resources/views/filament/widgets/samples/overlook.blade.php**
   - Removed `:size="24"` from icon component
   - Size controlled via CSS classes `h-24`

5. **Modules/Chart/resources/views/filament/widgets/samples/overlook-v2.blade.php**
   - Removed `:size="24"` from icon component
   - Size controlled via CSS classes `h-36`

## Solution Applied
- **Removed all `size` attributes** from `x-filament::icon` components
- **Maintained sizing** using Tailwind CSS classes in the `class` attribute
- **Cleared view cache** to ensure changes are reflected

## Best Practices for Filament v4 Icons
1. Use CSS classes for icon sizing instead of the `size` attribute
2. Use Tailwind utilities like `size-4`, `w-6 h-6`, etc.
3. If enum is required, use `IconSize::ExtraLarge` etc.

## Verification
After applying these fixes:
- ✅ Server starts without errors on port 8002
- ✅ No more `TypeError` related to icon size
- ✅ Icons maintain their visual appearance through CSS classes
- ✅ All Blade templates compile successfully

## Related Documentation
- [Filament v4 Upgrade Guide](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Filament v4 Icon Component](https://filamentphp.com/docs/4.x/support/icons)
# Filament v4 Icon Size Attribute Fix

## Issue Description
After upgrading to Filament v4, the application was throwing `TypeError` when using `x-filament::icon` components with string `size` attributes.

**Error Message:**
```
TypeError - Internal Server Error
Filament\Support\generate_icon_html(): Argument #4 ($size) must be of type ?Filament\Support\Enums\IconSize, string given
```

## Root Cause
In Filament v4, the `size` attribute for icons changed from accepting string values to requiring the `IconSize` enum type.

**Before (Filament v3):**
```blade
<x-filament::icon icon="fas-futbol" size="24" />
<x-filament::icon :icon="$icon" :size="24" />
```

**After (Filament v4):**
```blade
<x-filament::icon icon="fas-futbol" class="w-6 h-6" />
<x-filament::icon :icon="$icon" class="size-6" />
```

## Files Fixed

1. **Modules/UI/resources/views/filament/widgets/stat-with-icon.blade.php**
   - Removed `size="24"` from icon component
   - Kept `class="w-auto h-12"` for size control

2. **Modules/UI/resources/views/filament/widgets/overlook.blade.php**
   - Removed `:size="24"` from icon component
   - Size controlled via CSS classes `h-36`

3. **Modules/Quaeris/resources/views/filament/widgets/overlook-stats.blade.php**
3. **Modules/Quaeris/resources/views/filament/widgets/overlook-stats.blade.php**
3. **Modules/healthcare_app/resources/views/filament/widgets/overlook-stats.blade.php**
   - Removed `:size="24"` from two icon instances
   - Size controlled via CSS classes `size-4` and `h-36`

4. **Modules/Chart/resources/views/filament/widgets/samples/overlook.blade.php**
   - Removed `:size="24"` from icon component
   - Size controlled via CSS classes `h-24`

5. **Modules/Chart/resources/views/filament/widgets/samples/overlook-v2.blade.php**
   - Removed `:size="24"` from icon component
   - Size controlled via CSS classes `h-36`

## Solution Applied
- **Removed all `size` attributes** from `x-filament::icon` components
- **Maintained sizing** using Tailwind CSS classes in the `class` attribute
- **Cleared view cache** to ensure changes are reflected

## Best Practices for Filament v4 Icons
1. Use CSS classes for icon sizing instead of the `size` attribute
2. Use Tailwind utilities like `size-4`, `w-6 h-6`, etc.
3. If enum is required, use `IconSize::ExtraLarge` etc.

## Verification
After applying these fixes:
- ✅ Server starts without errors on port 8002
- ✅ No more `TypeError` related to icon size
- ✅ Icons maintain their visual appearance through CSS classes
- ✅ All Blade templates compile successfully

## Related Documentation
- [Filament v4 Upgrade Guide](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Filament v4 Icon Component](https://filamentphp.com/docs/4.x/support/icons)
- [Filament v4 Icon Component](https://filamentphp.com/docs/4.x/support/icons)
- [Filament v4 Icon Component](https://filamentphp.com/docs/4.x/support/icons)