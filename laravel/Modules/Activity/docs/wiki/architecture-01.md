# architecture-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/accessor-delegation-pattern.md`

---
title: "Accessor Delegation Pattern (SACRO)"
qmd: "activity accessor delegation pattern md"
type: note
tags: [documentation]
---

# Accessor Delegation Pattern (SACRO)

Questo documento descrive il pattern di delegazione per gli accessor Eloquent con auto-persistenza, parte degli standard architetturali del modulo.

## Descrizione

Il pattern separa l'orchestrazione dell'accessor dalla logica di calcolo pura. Questo garantisce testabilità, performance e pulizia del codice.

### Struttura

1.  **Accessor (`getSomeValueAttribute`)**: Gestisce il controllo della cache (DB), l'orchestrazione e la persistenza silenziosa.
2.  **Metodo Puro (`getSomeValue`)**: Contiene la logica di calcolo complessa, senza dipendenze dal DB o effetti collaterali. Deve essere posizionato **vicino** all'accessor per facilità di lettura.

## Esempio

```php
protected function getSomeValueAttribute(?float $value): ?float
{
    if (is_float($value)) {
        return $value;
    }

    $result = $this->getSomeValue();

    if ($this->exists) {
        static::withoutEvents(function () use ($result): void {
            $this->update(['some_value' => $result]);
        });
    }

    return $result;
}

protected function getSomeValue(): float
{
    // Logica complessa...
    return 42.0;
}
```

---
**Riferimenti**:
- [Documento Canonico AI Agents](../../../../.agents/docs/accessor-auto-persistence.md)
- [00-index.md](domain-01.md)


---

## Fonte: `docs/advanced-event-sourcing-patterns.md`

---
title: "Advanced Event Sourcing Patterns for Healthcare Applications"
qmd: "activity advanced event sourcing patterns md"
type: note
tags: [documentation]
---

# Advanced Event Sourcing Patterns for Healthcare Applications

## Table of Contents
- [Introduction](#introduction)
- [Core Concepts](#core-concepts)
- [Implementation in Healthcare](#implementation-in-healthcare)
- [Practical Examples](#practical-examples)
- [Performance Considerations](#performance-considerations)
- [Best Practices](#best-practices)
- [Real-world Use Cases](#real-world-use-cases)

## Introduction

Event Sourcing is particularly valuable in healthcare applications like `saluteora` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.
Event Sourcing is particularly valuable in healthcare applications like `saluteora` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.=======
Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.
Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.
Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.
Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.

## Core Concepts

### 1. Event Sourcing Fundamentals
- **Events as Source of Truth**: Store all state changes as immutable events
- **Event Store**: Append-only database for events
- **Projections**: Materialized views built from events
- **CQRS**: Separate read and write models

### 2. Advanced Patterns
- **Aggregate Roots**: Transactional boundaries and consistency
- **Sagas/Process Managers**: Complex workflows across aggregates
- **Event Versioning**: Handling schema evolution
- **Snapshots**: Performance optimization for large aggregates

## Implementation in Healthcare

### Patient Management
```mermaid
sequenceDiagram
    participant C as Client
    participant A as API
    participant AR as PatientAggregate
    participant ES as Event Store

---

## Fonte: `docs/anti-pattern-model-env-hack.md`

---
title: "Anti-Pattern: Environment-Specific Logic in Models"
qmd: "activity anti pattern model env hack md"
type: note
tags: [documentation]
---

# Anti-Pattern: Environment-Specific Logic in Models

## Il Problema

```php
// ❌ ERRATO - MAI FARE QUESTO
class Activity extends Model
{
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        
        // HACK: Anti-pattern!
        if (app()->environment('testing')) {
            $this->connection = config('database.default');
        }
    }
}
```

## Perché è una Cagata

1. **Violazione Single Responsibility Principle**
   - Il modello gestisce dati, non configurazione ambientale
   - Mescola logica di business con logica di deployment

2. **Mascheramento del Problema Reale**
   - Il problema è la configurazione DB di test, non il modello
   - Invece di fixare `.env.testing` o `TestCase`, si bypassa
   - Il debito tecnico rimane nascosto

3. **Comportamento Implicito e Pericoloso**
   - Non è ovvio leggendo il codice
   - Può causare bug subdoli in produzione
   - Difficile da debuggare quando fallisce

4. **Accoppiamento Indesiderato**
   - Il modello dipende dall'ambiente
   - Non è più riutilizzabile in contesti diversi
   - Testing diventa più difficile, non più facile

## Soluzione Corretta

### Opzione 1: Configurazione TestCase (Consigliata)

```php
// ✅ CORRETTO
class TestCase extends XotBaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Configura DB per test
        config(['database.connections.activity' => [
            'driver' => 'mysql',
            'database' => 'test_db',
            // ...
        ]]);
    }
}
```

### Opzione 2: phpunit.xml Configuration

```xml
<!-- ✅ CORRETTO -->
<phpunit>
    <php>
        <env name="DB_CONNECTION" value="mysql"/>
        <env name="DB_DATABASE" value="test_db"/>
    </php>
</phpunit>
```

### Opzione 3: TenantServiceProvider per Test

```php
// ✅ CORRETTO - Configurazione dinamica nel provider
class TenantServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->environment('testing')) {
            // Clona connessione di default per tenant
            $this->cloneDefaultConnectionForTesting();
        }
    }
}
```

## Zen del Testing

> "Se il test richiede un hack nel modello, il test sbagliato non è."

La filosofia DRY + KISS + Laraxot richiede:
- Configurazione esplicita, non implicita
- Separazione chiara tra codice e configurazione
- Nessun accoppiamento tra modelli e ambiente

## Collegamenti

- [Testing Strategy](./testing-strategy.md)
- [XotBaseTestCase Rule](./xotbasetestcase-rule.md)

---

## Fonte: `docs/architecture/dedicated-connection.md`

---
title: "Activity Module — Database Connection: Pattern Corretto"
qmd: "activity architecture dedicated connection md"
type: note
tags: [documentation]
---

# Activity Module — Database Connection: Pattern Corretto

## Regola definitiva

**Tutti i modelli del modulo Activity DEVONO dichiarare:**

```php
/** @var string */
protected $connection = 'activity';
```

Questo vale per: `BaseModel`, `Activity`, `Snapshot`, `StoredEvent`.

---

## Perché `/** @var string */` e NON `/** @var string|null */`

- La connessione `'activity'` è **garantita e sempre presente** in `database.php`
- Il tipo `string` (non nullable) è più preciso — non c'è caso in cui la connessione sia null
- `XotBaseModel` usa la stessa convenzione: `/** @var string */ $connection = 'xot'`
- I moduli che sovrascrivono `$connection` mantengono il tipo `string` non nullable

```
Eloquent\Model::$connection      → protected $connection;     (implicitly nullable)
XotBaseModel::$connection        → /** @var string */ = 'xot' (stringa garantita)
BaseModel::$connection           → /** @var string */ = 'activity' (stessa convenzione)
Activity/Snapshot/StoredEvent    → /** @var string */ = 'activity' (tutti allineati)
```

---

## Configurazione in database.php

La connessione `activity` deve esistere in `config/database.php` con fallback ai valori default:

```php
'activity' => [
    'driver' => 'mysql',
    'url' => env('DB_URL'),
    'host' => env('DB_HOST_ACTIVITY', env('DB_HOST', '127.0.0.1')),
    'port' => env('DB_PORT_ACTIVITY', env('DB_PORT', '3306')),
    'database' => env('DB_DATABASE_ACTIVITY', env('DB_DATABASE', 'laravel')),
    'username' => env('DB_USERNAME_ACTIVITY', env('DB_USERNAME', 'root')),
    'password' => env('DB_PASSWORD_ACTIVITY', env('DB_PASSWORD', '')),
    // ... parametri standard mysql
],
```

Il **doppio fallback** `env('DB_DATABASE_ACTIVITY', env('DB_DATABASE'))` è la chiave:
- **In testing**: nessun `DB_DATABASE_ACTIVITY` in `.env.testing` → usa `DB_DATABASE` → stesso DB fisico
- **In production**: se si vuole DB separato, aggiungere `DB_DATABASE_ACTIVITY` al `.env`

---

## .env.testing — NESSUNA variabile ACTIVITY

```bash
# ✅ CORRETTO: .env.testing
DB_DATABASE=<nome progetto>_data_test=======
DB_DATABASE=techplanner_data_test
DB_USERNAME=marco
DB_PASSWORD=marco
# NESSUNA DB_DATABASE_ACTIVITY, DB_USERNAME_ACTIVITY, DB_PASSWORD_ACTIVITY
```

Il fallback in `database.php` garantisce che la connessione `activity` usi automaticamente
`<nome progetto>_data_test` senza configurazione aggiuntiva nei test.

`techplanner_data_test` senza configurazione aggiuntiva nei test.

`<nome progetto>_data_test` senza configurazione aggiuntiva nei test.=======

---

## TestCase — connectionsToTransact

Il `TestCase` del modulo Activity deve includere `'activity'` per il rollback automatico:

```php
protected $connectionsToTransact = [
    'mysql',
    'activity',
    'user',
];
```

---

## Anti-Pattern da evitare

```php
// ❌ SBAGLIATO — nullable quando non serve
/** @var string|null */
protected $connection = 'activity';

// ❌ SBAGLIATO — null annulla la connessione dedicata, usa mysql default
protected $connection = null;

// ❌ SBAGLIATO — nessuna connessione = eredita 'xot' da XotBaseModel
// (per modelli Activity NON è corretto usare la connessione 'xot')
```

---

## Lezione appresa

- La connessione `'activity'` deve **esistere in database.php** — senza di essa tutti i test falliscono
- Il fallback `env('DB_DATABASE_ACTIVITY', env('DB_DATABASE'))` permette testing senza DB separato
- Il pattern `user` (OAuth/Passport) e il pattern `activity` seguono la stessa logica: connessione named con fallback
- Doc correlata: `laravel/Modules/Activity/docs/database-connections.md`


---

## Fonte: `docs/architecture/structure.md`

---
title: "Modulo Activity"
qmd: "activity architecture structure md"
type: note
tags: [documentation]
---

# Modulo Activity

Data: 2025-04-23 19:09:55

## Informazioni generali

- **Namespace principale**: Modules\\Activity
Modules\\Activity\\Database\\Factories
Modules\\Activity\\Database\\Seeders
Workbench\\App
Workbench\\Database\\Factories
Workbench\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_activity_fila5
Marco Sottana
- **Dipendenze**: spatie/laravel-activitylog * spatie/laravel-event-sourcing * repositories type path url ../Xot type path url ../Tenant type path url ../UI scripts post-autoload-dump
- **Totale file PHP**: 55
- **Totale classi/interfacce**: 30

## Struttura delle directory

```

.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/02
.git/objects/03
.git/objects/04
.git/objects/05
.git/objects/06
.git/objects/08
.git/objects/09
.git/objects/0a
.git/objects/0c
.git/objects/11
.git/objects/14
.git/objects/16
.git/objects/17
.git/objects/19
.git/objects/1e
.git/objects/20
.git/objects/21
.git/objects/22
.git/objects/24
.git/objects/25
.git/objects/26
.git/objects/27
.git/objects/29
.git/objects/2b
.git/objects/2e
.git/objects/31
.git/objects/32
.git/objects/33
.git/objects/34
.git/objects/35
.git/objects/36
.git/objects/37
.git/objects/3a
.git/objects/3b
.git/objects/3e
.git/objects/3f
.git/objects/42
.git/objects/43
.git/objects/48
.git/objects/49
.git/objects/4b
.git/objects/4c
.git/objects/4d
.git/objects/50
.git/objects/51
.git/objects/53
.git/objects/56
.git/objects/57
.git/objects/58
.git/objects/59
.git/objects/5c
.git/objects/5d
.git/objects/5e
.git/objects/60
.git/objects/61
.git/objects/63
.git/objects/65
.git/objects/66
.git/objects/67
.git/objects/69
.git/objects/6a
.git/objects/6c
.git/objects/6d
.git/objects/6e
.git/objects/70
.git/objects/73
.git/objects/75
.git/objects/76
.git/objects/79
.git/objects/7a
.git/objects/7d
.git/objects/7e
.git/objects/80
.git/objects/81
.git/objects/82
.git/objects/83
.git/objects/86
.git/objects/8f
.git/objects/90
.git/objects/91
.git/objects/93
.git/objects/95
.git/objects/96
.git/objects/97
.git/objects/99
.git/objects/9a
.git/objects/9d
.git/objects/9e
.git/objects/a0
.git/objects/a2
.git/objects/a4
.git/objects/a5
.git/objects/a6
.git/objects/a7
.git/objects/a8
.git/objects/a9
.git/objects/ab
.git/objects/ac
.git/objects/ad
.git/objects/af
.git/objects/b2
.git/objects/b4
.git/objects/b5
.git/objects/b7
.git/objects/bd
.git/objects/be
.git/objects/bf
.git/objects/c0
.git/objects/c1
.git/objects/c3
.git/objects/c4
.git/objects/c6
.git/objects/c7
.git/objects/c9
.git/objects/ca
.git/objects/cb
.git/objects/cd
.git/objects/ce
.git/objects/cf
.git/objects/d0
.git/objects/d3
.git/objects/d4
.git/objects/d5
.git/objects/d6
.git/objects/d7
.git/objects/d8
.git/objects/d9
.git/objects/da
.git/objects/db
.git/objects/dc
.git/objects/dd
.git/objects/de
.git/objects/df
.git/objects/e1
.git/objects/e2
.git/objects/e6
.git/objects/e8
.git/objects/ea
.git/objects/ec
.git/objects/ed
.git/objects/ee
.git/objects/ef
.git/objects/f0
.git/objects/f1
.git/objects/f2
.git/objects/f3
.git/objects/f4
.git/objects/f7
.git/objects/f9
.git/objects/fc
.git/objects/fd
.git/objects/fe
.git/objects/ff
.git/objects/info
.git/objects/pack
.git/refs
.git/refs/heads
.git/refs/remotes
.git/refs/remotes/aurmich
.git/refs/tags
.github
.github/ISSUE_TEMPLATE
.github/workflows
.vscode
View
View/Components
_docs
app
app/Actions
app/Console
app/Console/Commands
app/Enums
app/Events
app/Filament
app/Filament/Forms
app/Filament/Forms/Components
app/Filament/Pages
app/Filament/Resources
app/Filament/Resources/ActivityResource
app/Filament/Resources/ActivityResource/Pages
app/Filament/Resources/SnapshotResource
app/Filament/Resources/SnapshotResource/Pages
app/Filament/Resources/StoredEventResource
app/Filament/Resources/StoredEventResource/Pages
app/Http
app/Http/Controllers
app/Http/Livewire
app/Http/Middleware
app/Http/Requests
app/Listeners
app/Models
app/Models/Policies
app/Providers
app/Providers/Filament
app/View
app/View/Components
bashscripts
config
database
database/factories
database/migrations
database/seeders
docs
docs/.github
docs/.github/workflows
docs/archivedd
docs/archivedd/.github
docs/archivedd/.github/workflows
docs/database
docs/phpstan
lang
lang/it
resources
resources/assets
resources/assets/js
resources/assets/sass
resources/svg
resources/views
resources/views/admin
resources/views/admin/dashboard
resources/views/components
resources/views/filament
resources/views/filament/pages
resources/views/filament/tables
resources/views/filament/tables/columns
resources/views/layouts
routes
tests
tests/Feature
tests/Unit
tests/tests
tests/tests/Feature
tests/tests/Unit
tests_old
workbench
workbench/app
workbench/app/Models
workbench/app/Providers
workbench/database
workbench/database/factories
workbench/database/migrations
workbench/database/seeders
workbench/resources
workbench/resources/views
workbench/routes
```

## Namespace e autoload

## Collegamenti

- [Torna a README](./README.md)
- [Torna a README](./README.md)
- [Vai a Roadmap](./roadmap.md)
- [Vai a Bottlenecks](./bottlenecks.md)

```json
    "autoload": {
        "psr-4": {
            "Modules\\Activity\\": "app/",
            "Modules\\Activity\\Database\\Factories\\": "database/factories/",
            "Modules\\Activity\\Database\\Seeders\\": "database/seeders/"
        }
    },
    "require": {
        "spatie/laravel-activitylog": "*",
        "spatie/laravel-event-sourcing": "*"
    },
    "require-dev": {},
    "repositories": [
        {
            "type": "path",
            "url": "../Xot"
--
        "post-autoload-dump": [],
        "post-update-cmd": [
            "Illuminate\\Foundation\\ComposerScripts::postUpdate"
        ],
        "analyse": "vendor/bin/phpstan analyse",
        "test": "./vendor/bin/pest --no-coverage",
        "test-coverage": "vendor/bin/pest --coverage-html coverage",
        "format": "vendor/bin/php-cs-fixer fix --allow-risky=yes",
        "clear": "@php vendor/bin/testbench package:purge-skeleton --ansi",
        "prepare": "@php vendor/bin/testbench package:discover --ansi",
        "build": "@php vendor/bin/testbench workbench:build --ansi",
        "serve": [
            "Composer\\Config::disableProcessTimeout",
            "@build",
            "@php vendor/bin/testbench serve"
        ],
--
    "autoload-dev": {
        "psr-4": {
            "Workbench\\App\\": "workbench/app/",
            "Workbench\\Database\\Factories\\": "workbench/database/factories/",
            "Workbench\\Database\\Seeders\\": "workbench/database/seeders/"
        }
    }
}
```

## Dipendenze da altri moduli

-       4 Modules\Xot\Database\Migrations\XotBaseMigration;
-       3 Modules\Xot\Filament\Resources\XotBaseResource;
-       3 Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
-       1 Modules\Xot\Traits\Updater;
-       1 Modules\Xot\Providers\XotBaseServiceProvider;
-       1 Modules\Xot\Providers\XotBaseRouteServiceProvider;
-       1 Modules\Xot\Providers\Filament\XotBasePanelProvider;
-       1 Modules\Xot\Actions\Factory\GetFactoryAction;

## Collegamenti alla documentazione generale

- [Analisi strutturale complessiva](/docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/docs/phpstan/)

## Collegamenti tra versioni di structure.md
* [structure.md](bashscripts/docs/structure.md)
* [structure.md](laravel/modules/gdpr/docs/structure.md)
* [structure.md](laravel/modules/notify/docs/structure.md)
* [structure.md](laravel/modules/xot/docs/structure.md)
* [structure.md](laravel/modules/xot/docs/base/structure.md)
* [structure.md](laravel/modules/xot/docs/config/structure.md)
* [structure.md](laravel/modules/user/docs/structure.md)
* [structure.md](laravel/modules/ui/docs/structure.md)
* [structure.md](laravel/modules/lang/docs/structure.md)
* [structure.md](laravel/modules/job/docs/structure.md)
* [structure.md](laravel/modules/media/docs/structure.md)
* [structure.md](laravel/modules/tenant/docs/structure.md)
* [structure.md](laravel/modules/activity/docs/structure.md)
* [structure.md](laravel/modules/cms/docs/structure.md)
* [structure.md](laravel/modules/cms/docs/themes/structure.md)
* [structure.md](laravel/modules/cms/docs/components/structure.md)
* [structure.md](laravel/Modules/Gdpr/docs/structure.md)
* [structure.md](laravel/Modules/Notify/docs/structure.md)
* [structure.md](laravel/Modules/Xot/docs/structure.md)
* [structure.md](laravel/Modules/Xot/docs/base/structure.md)
* [structure.md](laravel/Modules/Xot/docs/config/structure.md)
* [structure.md](laravel/Modules/User/docs/structure.md)
* [structure.md](laravel/Modules/UI/docs/structure.md)
* [structure.md](laravel/Modules/Lang/docs/structure.md)
* [structure.md](laravel/Modules/Job/docs/structure.md)
* [structure.md](laravel/Modules/Media/docs/structure.md)
* [structure.md](laravel/Modules/Tenant/docs/structure.md)
* [structure.md](laravel/Modules/Activity/docs/structure.md)
* [structure.md](laravel/Modules/Cms/docs/structure.md)
* [structure.md](laravel/Modules/Cms/docs/themes/structure.md)
* [structure.md](laravel/Modules/Cms/docs/components/structure.md)

## Architettura Event Sourcing e Activity Log

- **Event Store**: tabella/event store per la persistenza degli eventi
- **Aggregate**: classi che rappresentano la logica di dominio e ricostruiscono lo stato tramite replay eventi
- **Projector**: classi che trasformano eventi in viste/materializzazioni (es. ActivityProjector, UserActivityProjector)
- **Reactor**: classi che reagiscono agli eventi per side effect (es. invio notifiche)
- **Snapshot**: meccanismo per salvare lo stato corrente e velocizzare il replay

### Esempio struttura directory
```
Modules/Activity/
├── app/
│   ├── Aggregates/
│   │   └── UserActivityAggregate.php
│   ├── Projectors/
│   │   ├── ActivityProjector.php
│   │   └── UserActivityProjector.php
│   ├── Reactors/
│   │   └── NotificationReactor.php
│   ├── Events/
│   │   └── UserLoggedIn.php
│   ├── Snapshots/
│   │   └── UserActivitySnapshot.php
│   └── ...
```

### Integrazione con activitylog
- Le proiezioni possono scrivere anche su activity_log per compatibilità legacy
- È possibile sincronizzare eventi e log tramite reactor dedicati

### Collegamenti
- [Best Practice Event Sourcing .mdc](../../.cursor/rules/ACTIVITY_EVENT_SOURCING_BEST_PRACTICES.mdc)

---

## Fonte: `docs/architecture-rules.md`

---
title: "Architecture rules (puntatore)"
qmd: "activity architecture rules md"
type: note
tags: [documentation]
---

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament_extension_rules.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.
---
title: architecture rules — puntatore
type: reference
updated: 2026-05-21
---

# Architecture rules (puntatore)

Regole globali: [../../../../docs/wiki/rules/00-TRIGGER_MAP.md](../../../../docs/wiki/rules/00-TRIGGER_MAP.md).

---

## Fonte: `docs/architecture.md`

---
title: "Activity: architettura (diagramma non allineato al codice)"
type: reference
status: stale
module: Activity
updated: 2026-12-24
tags: [activity, architecture, stale]
qmd: "activity architettura diagramma repositories services projections stale"
---

# Architecture Documentation
---
title: "Activity Module Architecture"
type: architecture
tags: [module, architecture, audit]
created: 2026-07-28
updated: 2026-07-28
---
---
title: "Activity: architettura (diagramma non allineato al codice)"
type: reference
status: stale
module: Activity
updated: 2026-10-14
tags: [activity, architecture, stale]
qmd: "activity architettura diagramma repositories services projections stale"
---

> Nota 2026-10-14 (docs-audit): il diagramma elenca Repositories, Services, Commands e Projections che non esistono in `app/` (cartelle reali: Actions, Adapters, Console, Contracts, Datas, Enums, Events, Exceptions, Filament, Http, Listeners, Models, Providers, Traits, View; `Support` assente, riverificato 2026-10-23). Il modulo non ha un layer Services (regola no-services). Fonte corretta: [README.md](domain-01.md) e [wiki/concepts/queueable-action-execute-entrypoint.md](domain-07.md). Contenuto non riscritto, verificare prima di usarlo.

# Architecture Documentation
## Activity Module Architecture

### System Overview

The Activity module provides a comprehensive activity logging and event sourcing system for the Laraxot ecosystem. This document describes the module's architecture, components, and design patterns.

### Core Components

Vedi [wiki/concepts/queueable-action-execute-entrypoint.md](domain-07.md) per la mappa Actions attuale (no Services layer).

```
Activity Module Architecture
┌─────────────────────────────────────────────────────────────┐
│                     Activity Module                          │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Models     │  │ Repositories │  │  Services    │       │
│  │              │  │              │  │              │       │
│  │ ActivityLog  │  │ ActivityRepo │  │ ActivitySvc  │       │
│  │ StoredEvent  │  │ EventRepo    │  │ EventSvc     │       │
│  │ Snapshot     │  │ SnapRepo     │  │ SnapSvc      │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Events     │  │   Commands   │  │  Projections │       │
│  │              │  │              │  │              │       │
│  │ DomainEvent  │  │ CreateAct    │  │ ActivityView │       │
│  │ StoredEvt    │  │ UpdateAct    │  │ EventView    │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Policies   │  │   Actions    │  │   Pages      │       │
│  │              │  │              │  │              │       │
│  │ ActPolicy    │  │ LogAct       │  │ ActListPage  │       │
│  │ EvtPolicy    │  │ RevAct       │  │ EvtListPage  │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
└─────────────────────────────────────────────────────────────┘
```

### Data Flow

## Quality Gates
✅ PHPStan L10: Executed (2026-07-28)# Architecture Documentation

## Activity Module Architecture

### System Overview

The Activity module provides a comprehensive activity logging and event sourcing system for the Laraxot ecosystem. This document describes the module's architecture, components, and design patterns.

### Core Components

Vedi [wiki/concepts/queueable-action-execute-entrypoint.md](domain-07.md) per la mappa Actions attuale (no Services layer).

```
Activity Module Architecture
┌─────────────────────────────────────────────────────────────┐
│                     Activity Module                          │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Models     │  │ Repositories │  │  Services    │       │
│  │              │  │              │  │              │       │
│  │ ActivityLog  │  │ ActivityRepo │  │ ActivitySvc  │       │
│  │ StoredEvent  │  │ EventRepo    │  │ EventSvc     │       │
│  │ Snapshot     │  │ SnapRepo     │  │ SnapSvc      │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Events     │  │   Commands   │  │  Projections │       │
│  │              │  │              │  │              │       │
│  │ DomainEvent  │  │ CreateAct    │  │ ActivityView │       │
│  │ StoredEvt    │  │ UpdateAct    │  │ EventView    │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Policies   │  │   Actions    │  │   Pages      │       │
│  │              │  │              │  │              │       │
│  │ ActPolicy    │  │ LogAct       │  │ ActListPage  │       │
│  │ EvtPolicy    │  │ RevAct       │  │ EvtListPage  │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
└─────────────────────────────────────────────────────────────┘
```

### Data Flow

## Quality Gates
✅ PHPStan L10: Executed (2026-07-28)
# Architecture Documentation

## Activity Module Architecture

### System Overview

The Activity module provides a comprehensive activity logging and event sourcing system for the Laraxot ecosystem. This document describes the module's architecture, components, and design patterns.

### Core Components

Vedi [wiki/concepts/queueable-action-execute-entrypoint.md](domain-07.md) per la mappa Actions attuale (no Services layer).

```
Activity Module Architecture
┌─────────────────────────────────────────────────────────────┐
│                     Activity Module                          │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Models     │  │ Repositories │  │  Services    │       │
│  │              │  │              │  │              │       │
│  │ ActivityLog  │  │ ActivityRepo │  │ ActivitySvc  │       │
│  │ StoredEvent  │  │ EventRepo    │  │ EventSvc     │       │
│  │ Snapshot     │  │ SnapRepo     │  │ SnapSvc      │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Events     │  │   Commands   │  │  Projections │       │
│  │              │  │              │  │              │       │
│  │ DomainEvent  │  │ CreateAct    │  │ ActivityView │       │
│  │ StoredEvt    │  │ UpdateAct    │  │ EventView    │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Policies   │  │   Actions    │  │   Pages      │       │
│  │              │  │              │  │              │       │
│  │ ActPolicy    │  │ LogAct       │  │ ActListPage  │       │
│  │ EvtPolicy    │  │ RevAct       │  │ EvtListPage  │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
└─────────────────────────────────────────────────────────────┘
```

### Data Flow

1. **Event Creation**: User actions trigger domain events
2. **Event Storage**: Events persisted to `stored_events` table
3. **Snapshot Creation**: Aggregates create snapshots for performance
4. **Projection Update**: Read models updated via event handlers
5. **Query Handling**: Projections queried for activity listings

### Database Schema

```sql
-- Activity Logs
CREATE TABLE activity_log (
    id BIGINT PRIMARY KEY,
    log_name VARCHAR(255),
    description TEXT,
    subject_type VARCHAR(255),
    subject_id BIGINT,
    causer_type VARCHAR(255),
    causer_id BIGINT,
    properties JSON,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Event Sourcing Tables
CREATE TABLE stored_events (
    id BIGINT PRIMARY KEY,
    event_name VARCHAR(255),
    aggregate_id VARCHAR(255),
    aggregate_type VARCHAR(255),
    event_data JSON,
    created_at TIMESTAMP
);

CREATE TABLE snapshots (
    id BIGINT PRIMARY KEY,
    aggregate_id VARCHAR(255),
    aggregate_type VARCHAR(255),
    version INTEGER,
    data JSON,
    created_at TIMESTAMP
);
```

### Design Patterns

#### 1. Repository Pattern
```php
interface ActivityRepositoryInterface
{
    public function find(int $id): ?Activity;
    public function findBySubject(string $type, int $id): Collection;
    public function paginate(int $perPage): LengthAwarePaginator;
}
```

#### 2. CQRS Pattern
- **Command Side**: Handles mutations, validates business rules
- **Query Side**: Optimized read models via projections

#### 3. Event Sourcing
```php
class ActivityCreated extends ShouldBroadcast
{
    public function __construct(
        public readonly string $activityType,
        public readonly array $data
    ) {}
}
```

#### 4. Policy-Based Authorization
```php
class ActivityPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('activities.view');
    }
}
```

### Integration Points

| Component | Integration | Purpose |
|-----------|-------------|---------|
| Xot | BaseRepository | Generic repository patterns |
| User | UserModel | User activity tracking |
| Filament | ActivityResource | Admin UI integration |
| spatie/laravel-activitylog | Third-party | Alternative logging |
| spatie/laravel-event-sourcing | Core dependency | Event sourcing engine |

### Performance Considerations

1. **Database Indexing**: Composite indexes on `subject_type`, `causer_type`
2. **Caching**: Redis cache for activity counts (TTL: 5 minutes)
3. **Pagination**: Cursor-based pagination for large datasets
4. **Archiving**: Old events archived to separate table

### Scaling Strategy

- **Horizontal**: Read replicas for query-heavy operations
- **Vertical**: Index optimization for write-heavy periods
- **Event Sourcing**: Enables temporal querying and replay

### Extension Points

1. **Event Handlers**: Add custom handlers via service container
2. **Projectors**: Create new projections for specialized views
3. **Middleware**: Add activity logging middleware to routes
4. **Custom Events**: Extend base event classes

### Related Documentation

- [Security](domain-17.md#security-f6ed156e4b)
- [Quality](QUALITY.md)
- [Performance](PERFORMANCE.md)
- [Testing](domain-29.md#testing-4da5f2fd7b)
- [Testing](domain-29.md#testing-4da5f2fd7b)
- [Security](domain-06.md)
- [Quality](product-stories-02.md)
- [Performance](PERFORMANCE.md) _(target mancante, verificato 2026-10-14)_
- [Testing](domain-06.md)


---

## Fonte: `docs/brainstorm-testcase-architecture.md`

---
title: "Brainstorm: TestCase Architecture for Laravel Modules"
date: 2026-06-10
created_at: '2026-06-10'
objective: "Valutare se Modules/<Module>/tests/TestCase.php debba estendere XotBaseTestCase e se XotBaseTestCase debba estendere un BaseTestCase Nwidart"
status: "completed"
issues:
  - https://github.com/laraxot/base_ptv_fila5/issues/316
discussions:
  - https://github.com/laraxot/base_ptv_fila5/discussions/316
sources:
  - https://laravelmodules.com/docs/13/advanced/tests
  - https://github.com/nWidart/laravel-modules
type: note
updated: 2026-10-07
tags: [docs, activity]
qmd: "brainstorm: testcase architecture for laravel modules activity"
---

# Brainstorm: TestCase Architecture for Laravel Modules

## Objective

Valutare la proposta:

```text
Modules/<Module>/tests/TestCase.php
  -> XotBaseTestCase
  -> Nwidart\Modules\Tests\BaseTestCase
```

## Facts First

- La documentazione ufficiale Laravel Modules v13 sui test mostra Pest con `uses(Tests\TestCase::class)` e runner `vendor/bin/pest`.
- Il package installato in `composer.lock` e' `nwidart/laravel-modules v13.0.0`.
- Nel vendor installato non esiste `Nwidart\Modules\Tests\BaseTestCase`.
- Gli stub test del package usano `Tests\TestCase`, non una base class Nwidart.

## Convergence

La parte corretta della proposta e': i TestCase dei moduli devono convergere su `Modules\Xot\Tests\XotBaseTestCase` per ridurre duplicazioni.

La parte da scartare e': far estendere `XotBaseTestCase` a `Nwidart\Modules\Tests\BaseTestCase`, perche' la classe non esiste nella versione installata.

## Canonical Hierarchy

```text
Modules/<Module>/tests/TestCase.php
  -> Modules\Xot\Tests\XotBaseTestCase
  -> Illuminate\Foundation\Testing\TestCase
```

## Layer Responsibilities

`XotBaseTestCase`:

- bootstrap Laraxot condiviso
- `CreatesApplication`
- provider Xot
- helper comuni
- cleanup connessioni

`Modules/<Module>/tests/TestCase.php`:

- `DatabaseTransactions` se serve
- `$connectionsToTransact`
- provider del modulo e dipendenze
- helper specifici del modulo

## Reverse Brainstorming

Come fallire:

- basarsi su una classe vendor non verificata
- mettere connessioni Activity dentro Xot
- usare `RefreshDatabase` o `migrate:fresh` in un DB condiviso
- convertire Pest in PHPUnit per aggirare PHPStan
- modificare `phpstan.neon` per nascondere errori

Inverso operativo:

- verificare vendor/composer prima di ogni regola architetturale
- tenere Xot base condiviso e moduli espliciti
- usare `DatabaseTransactions` con connessioni dichiarate
- mantenere Pest e correggere typing/helper
- lasciare `phpstan.neon` all'utente

## Action Taken

- `Modules/Activity/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `Modules/Xot/tests/TestCase.php` ora estende `XotBaseTestCase`.
- `XotBaseTestCase` documenta che le transazioni appartengono ai TestCase dei moduli.
- PHPStan mirato sui tre file e' pulito usando `laravel/phpstan.neon`.

## Verification Command

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Activity/tests/TestCase.php Modules/Xot/tests/TestCase.php Modules/Xot/tests/XotBaseTestCase.php --error-format=raw --no-progress
```

## Full migration completed (2026-06-10)

All 16 `Modules/*/tests/TestCase.php` files now extend `XotBaseTestCase`.
Modules migrated: User, Geo, Media, UI, Lang, Notify, Gdpr, Job, Fixcity, Tenant, Seo, Rating.
See canonical rule: `Modules/Xot/docs/wiki/rules/module-testcase-xotbase-hierarchy.md`
PHPStan after migration: 0 parse errors, 0 pure prod errors.


---

## Fonte: `docs/filament-table-architecture.md`

---
title: "Dove si configura la tabella di una Resource Filament"
type: guideline
module: Activity
updated: 2026-09-01
qmd: "tabella filament resource table class getTableFilters XotBaseResourceTable HasXotTable list page activity"
status: draft
tags: [docs, activity]
---

# La tabella si configura nella Table class, non nella pagina

Vale per ogni Resource di questo modulo.

## La regola

Colonne, filtri e azioni di una Resource stanno in
`app/Filament/Resources/<Nome>Resource/Tables/<Plurale>Table.php`, che estende
`Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable`.

**Non** nella pagina `Pages/List<Plurale>.php`. Quello che scrivi li' dentro non viene
letto da nessuno.

```php
namespace Modules\Activity\Filament\Resources\FooResource\Tables;

use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class FoosTable extends XotBaseResourceTable
{
    /** @return array<string, Column> */
    public function getTableColumns(): array { return [...]; }

    /** @return array<string|int, BaseFilter> */
    public function getTableFilters(): array { return [...]; }
}
```

## Il percorso, per intero

```
List<Plurale>  (estende XotBaseListRecords)
  -> Filament: ListRecords::table()
    -> <Nome>Resource::table()            (XotBaseResource)
      -> ::getTableClass()                risolve <Plurale>Table
        -> XotBaseResourceTable::configure()
          -> HasXotTable::table()          legge getTableColumns/Filters/Actions
```

`XotBaseListRecords` **non usa** `HasXotTable`. Se lo usasse, definirebbe `table()` sulla
pagina, e in Filament il `table()` della pagina vince su quello della Resource: la Table
class non verrebbe mai eseguita. E' esattamente quello che succedeva fino al 1 settembre
2026, con 166 classi `*Table` scritte e mai chiamate.

## I nomi dei metodi non hanno prefisso

Si chiamano `getTableColumns()`, `getTableFilters()`, `getTableActions()`,
`getTableBulkActions()`, `getTableHeaderActions()`, `getTableHeading()`,
`getTableEmptyStateActions()`, `getTableFiltersLayout()`,
`getTableRecordActionsPosition()`, e: sulla sola `XotBaseResourceTable` -
`getTableSortColumn()` / `getTableSortDirection()`.

**Il nome dell'hook decide quanta impalcatura serve.** Tre casi:

| Il nome è… | Esito | Esempio |
|---|---|---|
| libero in Filament | `table()` lo chiama e basta | `getTableFiltersLayout()` |
| occupato da un metodo `@deprecated` | serve un resolver a reflection, per non far scattare `method.deprecated` | `getTableFilters()`, `getTableActions()` |
| occupato da un metodo **vivo del contratto** `HasTable` | dichiararlo nel trait rompe il framework | `getTableSortColumn()` |

Il terzo caso è il più insidioso: i metodi di un trait vincono su quelli ereditati dalla
classe padre, quindi un `getTableSortColumn()` nel trait sostituirebbe l'accessor che
Filament usa per leggere lo stato di sort corrente (`$tableSort`), e il click
sull'intestazione di colonna smetterebbe di funzionare. Per questo quei due hook stanno
**solo su `XotBaseResourceTable`**, che non implementa `HasTable`; relation manager e
widget, che invece lo implementano, usano il default privato del trait.

**Niente costanti hardcoded dentro `table()`.** Ogni scelta di configurazione passa da un
hook: il trait fornisce il default, la Table class lo cambia sovrascrivendo il metodo,
senza dover riscrivere `table()`. Un `->filtersLayout(FiltersLayout::AboveContent)` scritto
inline non e' un default, e' un muro: obbliga a duplicare tutto `table()` per cambiare una
riga.

**Niente `array_values()` sui risultati degli hook.** Filament reindicizza da solo
(`foreach (Arr::wrap($actions) as $action) { ...[] = $action; }`), quindi le chiavi
stringa degli array associativi non danno fastidio: normalizzare al chiamante e' rumore
ripetuto a ogni riga.

**`getXotTableFilters()` e i suoi fratelli non esistono piu'.** Erano nati per non
collidere con i metodi omonimi e deprecati di `Filament\Resources\Pages\ListRecords`,
quando il trait stava sulla pagina. Da quando sta solo su `XotBaseResourceTable`: che e'
una classe normale, non una pagina Filament: la collisione non c'e' e il prefisso non ha
piu' ragione di esistere.

Il prefisso non era neutro: `table()` chiamava il nome prefissato mentre le sottoclassi
overridavano quello semplice, quindi ogni override veniva **ignorato in silenzio**. Nessun
errore, nessun warning, nessun test rosso: solo filtri che non compaiono.

## Il nome della Table class

`getTableClass()` prova due candidati, in quest'ordine:

1. dal **model**: `Str::plural(class_basename(getModel())).'Table'`;
2. dalla **Resource**: `Str::plural(<Resource senza il suffisso Resource>).'Table'`.

Il secondo esiste perche' i file seguono la Resource e non sempre il model: `PesiResource`
ha `PesisTable` ma il suo model e' `Peso`, e `SettlementResource` non dichiara `$model`
affatto. Senza quel candidato si finiva nel fallback per model, che su alcune Resource
restituiva la Table class **di un altro modulo**.

Se nessuno dei due esiste, `getTableClass()` alza `LogicException`: una Resource senza
Table class non degrada a tabella vuota, va in errore. Il contratto e' tenuto da
`Modules/Xot/tests/Unit/ListPageHasTableClassTest.php`, che percorre tutte le list page
concrete del progetto.

## Come accorgersi che si sta sbagliando

Il sintomo e' sempre lo stesso: **la pagina si apre, la tabella c'e', i filtri no**.
Nessun errore da nessuna parte.

```bash
# la Table class che verra' usata davvero
php artisan tinker --execute="echo <Nome>Resource::getTableClass();"
```

Se quello che vedi a schermo non corrisponde a quel file, stai modificando il file
sbagliato.

## Storia, per non ripeterla

- **19 agosto 2026**: rename da `getTableX()` a `getXotTableX()` per schivare la
  deprecazione Filament. Fatto solo dentro `table()`: le sottoclassi restano al nome
  vecchio e diventano mute. `getTableColumns` fu l'unico salvato, con un adapter a
  reflection.
- **1 settembre 2026**: segnalazione utente: i filtri non compaiono su
  `/indennitaresponsabilita/admin/scheda-dips`. La catena reale passava per
  `BaseListSchedas::getTableFilters()`, col nome vecchio.
- **1 settembre 2026**: `use HasXotTable;` tolto da `XotBaseListRecords`, prefisso `Xot`
  rimosso dai nomi, candidato per-Resource in `getTableClass()`, test di regressione.


---

## Fonte: `docs/on-demand-pattern.md`

---
title: "On-Demand Pattern — Module Activity"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../../../docs/wiki/rules/on-demand-pattern.md
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
qmd: "on-demand pattern   module **activity** activity"
---

# On-Demand Pattern — Module **Activity**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo Module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

```bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
```

### Local vs Global

- **Locali** → Usa  (module-specific)
- **Globali** → Usa  (project-wide)

## Struttura di Questo Modulo

```
./laravel/Modules/Activity/docs/
├── wiki/                    # Knowledge base locale
│   ├── rules/index.md      # Indice rules modulo-specifiche
│   ├── skills/index.md     # Indice skills modulo-specifiche
│   ├── commands/index.md   # Indici commands
│   └── memories/index.md   # Indice memories
└── on-demand-pattern.md     # Questo file
```

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c Activity` |
| Wiki locale | `Read ./laravel/Modules/Activity/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante** — Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need** — Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata** — Dopo ogni task, aggiorna ./laravel/Modules/Activity/docs/wiki/log.md
4. **Rispetta la trigger map** — Se esiste, usala; altrimenti usa qmd search

## Eccezioni

- **Emergency fixes**: Puoi caricare regole aggiuntive se bloccante
- **Cross-module**: Quando un task tocca più moduli, carica i rispettivi local wiki

## Riferimenti

- [Global On-Demand Pattern](../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](domain-07.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


---

## Fonte: `docs/patterns.md`

---
title: "Activity Module Patterns"
type: guide
tags: [activity, patterns]
created: 2026-07-28
updated: 2026-07-28
status: draft
qmd: "activity module   patterns activity"
---

# Activity Module: Patterns

## Audit Trail Pattern

✅ Log all state changes in Actions:
```php
class UpdateUserAction {
    public function execute(User $user, array $data) {
        $oldEmail = $user->email;
        $user->update($data);

        (new LogActivityAction)->execute([
            'description' => 'Email changed',
            'type' => 'user.email_changed',
            'properties' => ['old' => $oldEmail, 'new' => $data['email']],
        ]);
    }
}
```

## Event Sourcing Pattern

✅ Use event sourcing for critical workflows:
- Log immutable events in `activities` table
- Never delete activities (only archive)
- Replay events to reconstruct state

## Query Pattern

✅ Filter by causer, subject, type:
```php
Activity::where('causer_type', User::class)
    ->where('type', 'post.created')
    ->orderBy('created_at', 'desc')
    ->get();
```


---

## Fonte: `docs/project-structure.md`

---
title: "Project Structure — Module Activity"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [structure, architecture, module]
status: draft
qmd: "project structure   module **activity** activity"
---

# Project Structure — Module **Activity**

## Directory Structure

```
./laravel/Modules/Activity/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-index.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── memories/                 # Memorie progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── decisions/                # Architecture decision records
│   └── troubleshooting/          # Bug fixes, error resolutions
├── on-demand-pattern.md          # 🌟 QUESTO FILE — Pattern on-demand
├── qmd-setup.md                  # Configurazione QMD
├── performance-optimization.md    # Metriche e best practice
├── architecture.md               # (opzionale) Architettura modulo
└── README.md                     # (opzionale) Overview modulo
```

## File Chiave

| File | Purpose |
|------|---------|
|  | Catalogo di tutto il sapere del modulo |
|  | Storico attività (ingest/query/lint) |
|  | Regole + trigger map locale |
|  | Concetti specifici del modulo |
|  | **Leggi prima** — pattern da seguire |

## Convenzioni

### Naming

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

### Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: []  # Solo per raw sources
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - ../concepts/related.md
---
```

### Link Rules

- **Interno modulo**: `[[concepts/page]]` o `[link](./concepts/page.md)`
- **Modulo altro**: `[[../../OtherModule/docs/wiki/concepts/page]]`
- **Project wiki**: `[Global rule](../../docs/wiki/rules/rule.md)`

## Workflow con On-Demand Pattern

```mermaid
graph TD
    A[Task Received] --> B{Has trigger?}
    B -->|Yes| C[Read trigger_map]
    C --> D[Load specific file]
    B -->|No| E[qmd search]
    E --> D
    D --> F[Apply knowledge]
    F --> G[Update wiki/log]
```

## Riferimenti Globali

- [Project Wiki Root](../../docs/wiki/)
- [Global Rules](wiki/rules)
- [Global Skills](wiki/skills)
- [Global Commands](wiki/commands)
- [Global Memories](wiki/memories)

## Setup Initiale (per nuovi moduli)

```bash
# 1. Crea struttura wiki
mkdir -p docs/wiki/{rules,skills,commands,memories,concepts,entities,decisions,troubleshooting}

# 2. Crea INDEX files
cp docs/wiki/rules/index.md docs/wiki/rules/
cp docs/wiki/skills/index.md docs/wiki/skills/
# ... etc

# 3. Aggiungi a QMD collection (opzionale, già incluso global)
# Il .qmd/index.yml include automaticamente docs/**/wiki/

# 4. Committa
git add docs/
git commit -m "docs: add wiki structure for Activity"
```

---
*Pattern: On-Demand | Source: docs/wiki/*


---

## Fonte: `docs/raw/articles/karpathy-llm-wiki-pattern.md`

# Karpathy LLM Wiki Pattern

**Source:** Andrej Karpathy's GitHub gist and social media posts  
**Date:** 2026-04-07  
**Type:** Architecture Pattern

## Summary

Andrej Karpathy shared a simple but powerful pattern for maintaining LLM knowledge: a `raw/` folder for unorganized source material and a `wiki/` folder where the LLM synthesizes structured markdown. This eliminates the need for vector databases at moderate scale (~100-500 sources).

## Core Insight

> "The raw folder has one rule: nothing in it needs to be organized. You throw things in, and the LLM organizes them later."

### Why This Works

1. **Humans are bad at organizing** — we drop files, forget to categorize
2. **LLMs are great at synthesizing** — they can read chaos and create structure
3. **Git handles versioning** — no need for complex databases
4. **Markdown is universal** — portable, readable, LLM-friendly

## Three Operations

### 1. Ingest
- Drop raw file in `raw/`
- Tell LLM: "Ingest docs/raw/articles/{filename}"
- LLM reads, synthesizes wiki pages, updates index

### 2. Query
- Ask LLM: "Based on the wiki, {question}"
- LLM reads index, finds relevant pages, synthesizes answer
- High-value insights get filed as new wiki pages

### 3. Lint
- Tell LLM: "Lint the wiki — find contradictions and orphans"
- LLM scans for broken links, missing concepts, contradictions
- Maintains knowledge quality over time

## Application to PTVX

This pattern is perfect for PTVX because:

- **35 modules** with scattered documentation
- **Multiple AI agents** working simultaneously
- **Cross-project reuse** — knowledge must be portable
- **Long-term maintenance** — git tracks knowledge evolution

## Implementation

Each module gets:
```
docs/
├── wiki/          # LLM-owned knowledge
│   ├── index.md   # Content catalog
│   ├── log.md     # Activity log
│   ├── concepts/  # Synthesized topics
│   ├── entities/  # Named things (models, people)
│   ├── sources/   # Raw file summaries
│   └── comparisons/ # Analyses
├── raw/           # Human-owned chaos
│   ├── articles/
│   ├── papers/
│   ├── code-examples/
│   └── decisions/
└── schema.md      # Rules for this module
```

## Tools

- **qmd** — Local markdown search engine (Shopify CEO)
  - Hybrid search: BM25 + vector + LLM re-ranking
  - On-device via node-llama-cpp
  - MCP server for AI agent integration
- **Git** — Version control for knowledge
- **Obsidian** — Optional visual interface

## Performance

- Direct file reading handles ~200k tokens per session
- qmd kicks in at ~100 sources per module
- MCP servers allow parallel queries across modules
- No vector database needed until 1000+ sources

---

**Tags:** #knowledge-management #llm #architecture #karpathy #documentation
**Related:** [[docs/wiki/overview.md]], [[docs/llm-wiki-architecture.md]]


---

## Fonte: `docs/structure.md`

---
title: "Modulo Activity"
qmd: "activity structure md"
type: note
tags: [documentation]
---

# Modulo Activity

Data: [DATE] 19:09:55
Data: 2025-04-23 19:09:55
Data: [DATE] 19:09:55Data: 2025-04-23 19:09:55
Data: [DATE] 19:09:55

## Informazioni generali

- **Namespace principale**: Modules\\Activity
Modules\\Activity\\Database\\Factories
Modules\\Activity\\Database\\Seeders
Workbench\\App
Workbench\\Database\\Factories
Workbench\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_activity_fila5
Marco Sottana
- **Dipendenze**: spatie/laravel-activitylog * spatie/laravel-event-sourcing * repositories type path url ../Xot type path url ../Tenant type path url ../UI scripts post-autoload-dump
- **Totale file PHP**: 55
- **Totale classi/interfacce**: 30

## Struttura delle directory

```

.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/02
.git/objects/03
.git/objects/04
.git/objects/05
.git/objects/06
.git/objects/08
.git/objects/09
.git/objects/0a
.git/objects/0c
.git/objects/11
.git/objects/14
.git/objects/16
.git/objects/17
.git/objects/19
.git/objects/1e
.git/objects/20
.git/objects/21
.git/objects/22
.git/objects/24
.git/objects/25
.git/objects/26
.git/objects/27
.git/objects/29
.git/objects/2b
.git/objects/2e
.git/objects/31
.git/objects/32
.git/objects/33
.git/objects/34
.git/objects/35
.git/objects/36
.git/objects/37
.git/objects/3a
.git/objects/3b
.git/objects/3e
.git/objects/3f
.git/objects/42
.git/objects/43
.git/objects/48
.git/objects/49
.git/objects/4b
.git/objects/4c
.git/objects/4d
.git/objects/50
.git/objects/51
.git/objects/53
.git/objects/56
.git/objects/57
.git/objects/58
.git/objects/59
.git/objects/5c
.git/objects/5d
.git/objects/5e
.git/objects/60
.git/objects/61
.git/objects/63
.git/objects/65
.git/objects/66
.git/objects/67
.git/objects/69
.git/objects/6a
.git/objects/6c
.git/objects/6d
.git/objects/6e
.git/objects/70
.git/objects/73
.git/objects/75
.git/objects/76
.git/objects/79
.git/objects/7a
.git/objects/7d
.git/objects/7e
.git/objects/80
.git/objects/81
.git/objects/82
.git/objects/83
.git/objects/86
.git/objects/8f
.git/objects/90
.git/objects/91
.git/objects/93
.git/objects/95
.git/objects/96
.git/objects/97
.git/objects/99
.git/objects/9a
.git/objects/9d
.git/objects/9e
.git/objects/a0
.git/objects/a2
.git/objects/a4
.git/objects/a5
.git/objects/a6
.git/objects/a7
.git/objects/a8
.git/objects/a9
.git/objects/ab
.git/objects/ac
.git/objects/ad
.git/objects/af
.git/objects/b2
.git/objects/b4
.git/objects/b5
.git/objects/b7
.git/objects/bd
.git/objects/be
.git/objects/bf
.git/objects/c0
.git/objects/c1
.git/objects/c3
.git/objects/c4
.git/objects/c6
.git/objects/c7
.git/objects/c9
.git/objects/ca
.git/objects/cb
.git/objects/cd
.git/objects/ce
.git/objects/cf
.git/objects/d0
.git/objects/d3
.git/objects/d4
.git/objects/d5
.git/objects/d6
.git/objects/d7
.git/objects/d8
.git/objects/d9
.git/objects/da
.git/objects/db
.git/objects/dc
.git/objects/dd
.git/objects/de
.git/objects/df
.git/objects/e1
.git/objects/e2
.git/objects/e6
.git/objects/e8
.git/objects/ea
.git/objects/ec
.git/objects/ed
.git/objects/ee
.git/objects/ef
.git/objects/f0
.git/objects/f1
.git/objects/f2
.git/objects/f3
.git/objects/f4
.git/objects/f7
.git/objects/f9
.git/objects/fc
.git/objects/fd
.git/objects/fe
.git/objects/ff
.git/objects/info
.git/objects/pack
.git/refs
.git/refs/heads
.git/refs/remotes
.git/refs/remotes/aurmich
.git/refs/tags
.github
.github/ISSUE_TEMPLATE
.github/workflows
.vscode
View
View/Components
_docs
app
app/Actions
app/Console
app/Console/Commands
app/Enums
app/Events
app/Filament
app/Filament/Forms
app/Filament/Forms/Components
app/Filament/Pages
app/Filament/Resources
app/Filament/Resources/ActivityResource
app/Filament/Resources/ActivityResource/Pages
app/Filament/Resources/SnapshotResource
app/Filament/Resources/SnapshotResource/Pages
app/Filament/Resources/StoredEventResource
app/Filament/Resources/StoredEventResource/Pages
app/Http
app/Http/Controllers
app/Http/Livewire
app/Http/Middleware
app/Http/Requests
app/Listeners
app/Models
app/Models/Policies
app/Providers
app/Providers/Filament
app/View
app/View/Components
bashscripts
config
database
database/factories
database/migrations
database/seeders
docs
docs/.github
docs/.github/workflows
docs/archivedd
docs/archivedd/.github
docs/archivedd/.github/workflows
docs/database
docs/phpstan
lang
lang/it
resources
resources/assets
resources/assets/js
resources/assets/sass
resources/svg
resources/views
resources/views/admin
resources/views/admin/dashboard
resources/views/components
resources/views/filament
resources/views/filament/pages
resources/views/filament/tables
resources/views/filament/tables/columns
resources/views/layouts
routes
tests
tests/Feature
tests/Unit
tests/tests
tests/tests/Feature
tests/tests/Unit
tests_old
workbench
workbench/app
workbench/app/Models
workbench/app/Providers
workbench/database
workbench/database/factories
workbench/database/migrations
workbench/database/seeders
workbench/resources
workbench/resources/views
workbench/routes
```

## Namespace e autoload

## Collegamenti

- [Torna a README](domain-01.md)
- [Torna a README](domain-01.md)
- [Vai a Roadmap](domain-06.md)
- [Vai a Bottlenecks](domain-01.md)

```json
    "autoload": {
        "psr-4": {
            "Modules\\Activity\\": "app/",
            "Modules\\Activity\\Database\\Factories\\": "database/factories/",
            "Modules\\Activity\\Database\\Seeders\\": "database/seeders/"
        }
    },
    "require": {
        "spatie/laravel-activitylog": "*",
        "spatie/laravel-event-sourcing": "*"
    },
    "require-dev": {},
    "repositories": [
        {
            "type": "path",
            "url": "../Xot"
--
        "post-autoload-dump": [],
        "post-update-cmd": [
            "Illuminate\\Foundation\\ComposerScripts::postUpdate"
        ],
        "analyse": "vendor/bin/phpstan analyse",
        "test": "./vendor/bin/pest --no-coverage",
        "test-coverage": "vendor/bin/pest --coverage-html coverage",
        "format": "vendor/bin/php-cs-fixer fix --allow-risky=yes",
        "clear": "@php vendor/bin/testbench package:purge-skeleton --ansi",
        "prepare": "@php vendor/bin/testbench package:discover --ansi",
        "build": "@php vendor/bin/testbench workbench:build --ansi",
        "serve": [
            "Composer\\Config::disableProcessTimeout",
            "@build",
            "@php vendor/bin/testbench serve"
        ],
--
    "autoload-dev": {
        "psr-4": {
            "Workbench\\App\\": "workbench/app/",
            "Workbench\\Database\\Factories\\": "workbench/database/factories/",
            "Workbench\\Database\\Seeders\\": "workbench/database/seeders/"
        }
    }
}
```

## Dipendenze da altri moduli

-       4 Modules\Xot\Database\Migrations\XotBaseMigration;
-       3 Modules\Xot\Filament\Resources\XotBaseResource;
-       3 Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
-       1 Modules\Xot\Traits\Updater;
-       1 Modules\Xot\Providers\XotBaseServiceProvider;
-       1 Modules\Xot\Providers\XotBaseRouteServiceProvider;
-       1 Modules\Xot\Providers\Filament\XotBasePanelProvider;
-       1 Modules\Xot\Actions\Factory\GetFactoryAction;

## Collegamenti alla documentazione generale

- [Analisi strutturale complessiva](/docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/docs/phpstan/)

## Collegamenti tra versioni di structure.md
* [structure.md](bashscripts/docs/structure.md)
* [structure.md](laravel/modules/gdpr/docs/structure.md)
* [structure.md](laravel/modules/notify/docs/structure.md)
* [structure.md](laravel/modules/xot/docs/structure.md)
* [structure.md](laravel/modules/xot/docs/base/structure.md)
* [structure.md](laravel/modules/xot/docs/config/structure.md)
* [structure.md](laravel/modules/user/docs/structure.md)
* [structure.md](laravel/modules/ui/docs/structure.md)
* [structure.md](laravel/modules/lang/docs/structure.md)
* [structure.md](laravel/modules/job/docs/structure.md)
* [structure.md](laravel/modules/media/docs/structure.md)
* [structure.md](laravel/modules/tenant/docs/structure.md)
* [structure.md](laravel/modules/activity/docs/structure.md)
* [structure.md](laravel/modules/cms/docs/structure.md)
* [structure.md](laravel/modules/cms/docs/themes/structure.md)
* [structure.md](laravel/modules/cms/docs/components/structure.md)
* [structure.md](laravel/Modules/Gdpr/docs/structure.md)
* [structure.md](laravel/Modules/Notify/docs/structure.md)
* [structure.md](laravel/Modules/Xot/docs/structure.md)
* [structure.md](laravel/Modules/Xot/docs/base/structure.md)
* [structure.md](laravel/Modules/Xot/docs/config/structure.md)
* [structure.md](laravel/Modules/User/docs/structure.md)
* [structure.md](laravel/Modules/UI/docs/structure.md)
* [structure.md](laravel/Modules/Lang/docs/structure.md)
* [structure.md](laravel/Modules/Job/docs/structure.md)
* [structure.md](laravel/Modules/Media/docs/structure.md)
* [structure.md](laravel/Modules/Tenant/docs/structure.md)
* [structure.md](laravel/Modules/Activity/docs/structure.md)
* [structure.md](laravel/Modules/Cms/docs/structure.md)
* [structure.md](laravel/Modules/Cms/docs/themes/structure.md)
* [structure.md](laravel/Modules/Cms/docs/components/structure.md)

## Architettura Event Sourcing e Activity Log

- **Event Store**: tabella/event store per la persistenza degli eventi
- **Aggregate**: classi che rappresentano la logica di dominio e ricostruiscono lo stato tramite replay eventi
- **Projector**: classi che trasformano eventi in viste/materializzazioni (es. ActivityProjector, UserActivityProjector)
- **Reactor**: classi che reagiscono agli eventi per side effect (es. invio notifiche)
- **Snapshot**: meccanismo per salvare lo stato corrente e velocizzare il replay

### Esempio struttura directory
```
Modules/Activity/
├── app/
│   ├── Aggregates/
│   │   └── UserActivityAggregate.php
│   ├── Projectors/
│   │   ├── ActivityProjector.php
│   │   └── UserActivityProjector.php
│   ├── Reactors/
│   │   └── NotificationReactor.php
│   ├── Events/
│   │   └── UserLoggedIn.php
│   ├── Snapshots/
│   │   └── UserActivitySnapshot.php
│   └── ...
```

### Integrazione con activitylog
- Le proiezioni possono scrivere anche su activity_log per compatibilità legacy
- È possibile sincronizzare eventi e log tramite reactor dedicati

### Collegamenti
- [Best Practice Event Sourcing .mdc](../../.cursor/rules/ACTIVITY_EVENT_SOURCING_BEST_PRACTICES.mdc)

---

## Fonte: `docs/use_cases/bank/architecture.md`

---
title: "Architettura di Larabank con Event Sourcing"
qmd: "activity use cases bank architecture md"
type: note
tags: [documentation]
---

# Architettura di Larabank con Event Sourcing

## Introduzione

Larabank è un'applicazione di esempio creata da Spatie per illustrare l'uso dell'Event Sourcing in Laravel attraverso aggregate e proiettori. Questa documentazione analizza l'architettura di Larabank per adattarla come caso d'uso nel modulo `Activity`.

## Componenti Principali

### 1. Radice Aggregate: AccountAggregateRoot

La radice aggregate incapsula la logica di business per un conto bancario. Garantisce che le operazioni rispettino le regole definite, come il limite di saldo di -5000.

- **Responsabilità**:
  - Gestione delle transazioni (depositi e prelievi).
  - Verifica dei limiti di saldo.
  - Registrazione degli eventi rilevanti.
- **Eventi Gestiti**:
  - `AccountCreated`
  - `MoneyDeposited`
  - `MoneyWithdrawn`
  - `LimitHit`
  - `LoanProposalSent`

### 2. Eventi

Gli eventi rappresentano azioni significative nel sistema bancario. Ogni evento è immutabile e cattura un cambiamento di stato.

- **AccountCreated**: Registra la creazione di un nuovo conto con un saldo iniziale.
- **MoneyDeposited**: Registra un deposito sul conto.
- **MoneyWithdrawn**: Registra un prelievo dal conto.
- **LimitHit**: Registra quando il saldo raggiunge il limite di -5000.
- **LoanProposalSent**: Registra l'invio di una proposta di prestito dopo tre tentativi consecutivi di superare il limite.

### 3. Proiettori

I proiettori costruiscono viste di lettura ottimizzate per le query, basate sugli eventi registrati.

- **AccountBalanceProjector**: Aggiorna il saldo corrente di ogni conto.
- **LimitHitProjector**: Conta quante volte un conto ha raggiunto il limite, triggerando una proposta di prestito se necessario.
- **TransactionHistoryProjector**: Registra la cronologia delle transazioni per report dettagliati.

### 4. Modelli di Lettura

I modelli di lettura sono tabelle o collezioni costruite dai proiettori per query efficienti.

- **AccountBalance**: Contiene il saldo attuale di ogni conto.
- **LimitHitCount**: Tiene traccia del numero di volte che il limite è stato raggiunto.
- **TransactionHistory**: Memorizza lo storico di tutte le transazioni.

## Flusso dei Dati

1. **Comando**: Un comando (es. `DepositMoney`, `WithdrawMoney`) viene inviato alla radice aggregate.
2. **Validazione**: La radice aggregate valida il comando in base allo stato corrente (es. verifica se un prelievo porterebbe il saldo sotto il limite).
3. **Evento**: Se valido, un evento viene generato e registrato nel flusso di eventi.
4. **Applicazione**: L'evento viene applicato alla radice aggregate per aggiornare lo stato.
5. **Proiezione**: I proiettori ascoltano l'evento e aggiornano i modelli di lettura.
6. **Query**: Le interfacce utente o API interrogano i modelli di lettura per mostrare dati aggiornati.

## Schema Architetturale

```
[Comando] --> [Radice Aggregate] --> [Eventi] --> [Flusso Eventi]
                                                  |
                                           [Proiettori]
                                                  |
                                        [Modelli di Lettura] --> [UI/API]
```

## Considerazioni Tecniche

- **Persistenza Eventi**: Gli eventi sono salvati in un database con metadati (UUID, tipo evento, dati, timestamp).
- **Rigiocata Eventi**: Gli eventi possono essere rigiocati per ricostruire lo stato o creare nuovi modelli di lettura.
- **Snapshot**: Per conti con molte transazioni, salvare snapshot periodici dello stato della radice aggregate per ridurre il numero di eventi da rigiocare.
- **Scalabilità**: Utilizzare code (es. Laravel Queue) per processare eventi e proiezioni in background.

## Adattamento al Modulo Activity

L'architettura di Larabank può essere adattata per gestire attività finanziarie nel contesto sanitario, come la gestione di budget per campagne o pagamenti per servizi. La radice aggregate potrebbe rappresentare un'entità finanziaria (es. un budget di progetto), mentre i proiettori creano report per amministratori o stakeholder.

## Conclusione

L'architettura di Larabank separa chiaramente le responsabilità tra logica di business (radice aggregate), registrazione storica (eventi) e query ottimizzate (proiettori e modelli di lettura). Questo approccio garantisce tracciabilità e flessibilità, rendendo il sistema bancario scalabile e adattabile a contesti come il nostro modulo `Activity`.


---

## Fonte: `docs/use_cases/prediction_market/architecture.md`

---
title: "🏗️ Architettura del Modulo <nome progetto>ion Market"
qmd: "activity use cases prediction market architecture md"
type: note
tags: [documentation]
---

# 🏗️ Architettura del Modulo <nome progetto>ion Market

## 🌟 Panoramica dell'Architettura

L'architettura del modulo <nome progetto>ion Market è progettata seguendo i principi del **Domain-Driven Design (DDD)** e dell'**Event Sourcing**, garantendo scalabilità, manutenibilità e tracciabilità completa di tutte le operazioni.

## 🧱 Componenti Fondamentali

### 1. Dominio (Domain Layer)

#### Aggregate Roots

##### Market Aggregate
- **Responsabilità**:
  - Gestione del ciclo di vita del mercato (creazione, aggiornamento, chiusura)
  - Validazione delle operazioni in base allo stato corrente
  - Emissione di eventi di dominio
- **Regole di Business**:
  - Un mercato può accettare scommesse solo se nello stato `OPEN`
  - Le quote vengono ricalcolate ad ogni scommessa secondo la regola LMSR (Logarithmic Market Scoring Rule) per garantire prezzi dinamici e liquidità automatica
  - La risoluzione è consentita solo dopo la data di chiusura

##### UserBettingProfile Aggregate
- **Responsabilità**:
  - Gestione del saldo utente
  - Tracciamento delle scommesse attive
  - Validazione della capacità di scommessa

#### Value Objects
- `MarketId`: Identificatore univoco del mercato (UUID v4)
- `UserId`: Identificativo dell'utente
- `BetId`: Identificativo univoco della scommessa
- `Money`: Value object per gestire gli importi monetari
- `Odds`: Calcolo e gestione delle quote
- `TimeRange`: Periodo di validità del mercato

### 2. Applicazione (Application Layer)

#### Comandi (Commands)
- `CreateMarketCommand`: Crea un nuovo mercato
- `PlaceBetCommand`: Registra una nuova scommessa
- `CancelBetCommand`: Annulla una scommessa esistente
- `ResolveMarketCommand`: Risolve un mercato con l'esito
- `DistributePayoutsCommand`: Distribuisce i pagamenti

#### Query (Queries)
- `GetActiveMarketsQuery`: Elenca i mercati aperti
- `GetMarketDetailsQuery`: Dettagli di un mercato specifico
- `GetUserBetsQuery`: Storico scommesse utente
- `GetMarketOddsQuery`: Quote aggiornate di un mercato

### 3. Infrastruttura (Infrastructure Layer)

#### Repository
- `MarketRepository`: Gestisce il salvataggio/recupero degli aggregate
- `UserBettingProfileRepository`: Gestisce i profili di scommessa
- `EventStore`: Memorizza gli eventi in modo persistente

#### Proiezioni (Projections)
- `MarketStatusProjection`: Stato corrente dei mercati
- `UserBalanceProjection`: Saldo e storico transazioni
- `MarketOddsProjection`: Calcolo in tempo reale delle quote
- `BetHistoryProjection`: Storico delle scommesse con filtri

#### Process Manager
- `BettingProcessManager`: Gestisce i flussi di lavoro complessi
- `PayoutProcessManager`: Coordina la distribuzione dei pagamenti

## Lezioni Apprese dai Progetti Spatie

Analizzando i progetti `laravel-shop-main` e `laravel-shop-command-bus`, ho identificato diversi principi architetturali che possono essere applicati al nostro mercato delle previsioni:

- **Event Sourcing come Fondamento**: Entrambi i progetti utilizzano Event Sourcing per tracciare ogni modifica allo stato del sistema (es. aggiunta di un articolo al carrello). Nel contesto del mercato delle previsioni, possiamo usare eventi come `<nome progetto>ionMade`, `MarketResolved` o `BetPlaced` per costruire una storia immutabile delle interazioni degli utenti. Questo garantisce tracciabilità e auditabilità, cruciali per un sistema che gestisce scommesse o previsioni.
- **Aggregate Root per la Logica di Business**: Nei progetti Spatie, gli aggregate come `CartAggregateRoot` centralizzano la logica di business, decidendo quali eventi generare in risposta a comandi. Per il nostro sistema, possiamo creare un `MarketAggregate` che gestisce la creazione di mercati, l'accettazione di previsioni e la risoluzione dei risultati.
- **Proiettori per Viste Ottimizzate**: Spatie utilizza proiettori per trasformare eventi in viste ottimizzate per le query (es. una tabella che mostra il contenuto del carrello). Possiamo adottare lo stesso approccio per generare viste in tempo reale delle classifiche degli utenti, dei mercati attivi e dei risultati storici.

## Struttura Modulare e Domain-Driven Design

Basandoci sulla documentazione di Laravel Modules ([https://laravelmodules.com/docs/12/getting-started/introduction](https://laravelmodules.com/docs/12/getting-started/introduction)), possiamo strutturare il nostro mercato delle previsioni come un modulo isolato all'interno del progetto più ampio:

- **Isolamento del Modulo**: Creare un modulo `<nome progetto>ionMarket` in `Modules/<nome progetto>ionMarket` ci permette di sviluppare e testare il sistema in modo indipendente, con la possibilità di riutilizzarlo in altri progetti. Questo modulo avrà la propria struttura di directory con `app`, `config`, `database`, ecc.
- **Organizzazione DDD Interna**: All'interno del modulo, possiamo adottare una struttura ispirata al Domain-Driven Design, simile a quella di Spatie. Ad esempio, `Modules/<nome progetto>ionMarket/app/Domain/Market` conterrà aggregate, eventi e proiettori relativi ai mercati delle previsioni.

## Architettura Proposta

### Componenti Principali

- **Modulo <nome progetto>ionMarket**: Isolato e riutilizzabile, contiene tutta la logica del mercato delle previsioni.
- **Domain/Market**: Contiene `MarketAggregate` per la logica di business, eventi come `<nome progetto>ionMade` e proiettori per viste come `MarketSummary`.
- **Domain/User<nome progetto>ion**: Gestisce le previsioni degli utenti con eventi come `BetPlaced` e viste per le statistiche personali.
- **Controllers**: Punti di ingresso per comandi utente, come creare un mercato o fare una previsione.
- **Projections**: Tabelle ottimizzate per query, come classifiche e mercati attivi.

### Flusso di Dati

1. Un utente invia un comando tramite un controller (es. creare un mercato).
2. L'aggregate `MarketAggregate` valida il comando e genera eventi (es. `MarketCreated`).
3. Gli eventi sono salvati nel database per la tracciabilità (Event Sourcing).
4. I proiettori aggiornano viste ottimizzate per le query (es. una lista di mercati attivi).
5. Le viste sono utilizzate per mostrare dati agli utenti in modo efficiente.

### Vantaggi di Questo Approccio

- **Tracciabilità**: Grazie a Event Sourcing, ogni azione nel mercato delle previsioni è registrata come evento, garantendo un audit trail completo.
- **Scalabilità**: La struttura modulare consente di sviluppare e distribuire il sistema indipendentemente, mentre l'organizzazione DDD mantiene la logica di business chiara.
- **Manutenzione**: La separazione tra logica di scrittura (aggregate) e lettura (proiettori) facilita gli aggiornamenti e le ottimizzazioni.

## Flusso dei Dati

### 4. Interfaccia (Interface Layer)

#### API REST
- `MarketController`: Gestione mercati
- `BetController`: Gestione scommesse
- `ReportController`: Generazione report

#### Comandi Console
```bash

# Gestione Mercati
market:create
market:close
market:resolve

# Gestione Scommesse
bet:place
bet:cancel
bet:refund

# Report e Manutenzione
market:report
user:balance:recalculate
```

## 🔄 Flusso dei Dati

### 1. Flusso di Creazione Mercato
```mermaid
sequenceDiagram
    participant C as Client
    participant API as API Controller
    participant Cmd as Command Handler
    participant AR as Aggregate Root
    participant ES as Event Store

    C->>API: POST /api/markets
    API->>Cmd: CreateMarketCommand
    Cmd->>AR: handle()
    AR->>AR: validate()
    AR->>AR: apply(MarketCreated)
    AR->>ES: save([MarketCreated])
    ES-->>AR: Confirmed
    AR-->>Cmd: MarketCreatedEvent
    Cmd-->>API: 201 Created
    API-->>C: { marketId, status }
```

### 2. Flusso di Piazzamento Scommessa
```mermaid
sequenceDiagram
    participant C as Client
    participant API as API Controller
    participant Cmd as Command Handler
    participant AR as Market Aggregate
    participant UP as UserProfile Aggregate
    participant ES as Event Store

    C->>API: POST /api/bets
    API->>Cmd: PlaceBetCommand
    Cmd->>AR: handle()
    AR->>AR: validateMarket()
    AR->>UP: canPlaceBet()
    UP-->>AR: true/false
    AR->>AR: apply(BetPlaced)
    AR->>ES: save([BetPlaced])
    ES-->>AR: Confirmed
    AR-->>Cmd: BetPlacedEvent
    Cmd-->>API: 202 Accepted
    API-->>C: { betId, status }
```

## 🏗️ Modello dei Dati

### Modello Eventi
```typescript
interface MarketCreated {
  eventType: 'MarketCreated';
  marketId: string;
  title: string;
  description: string;
  outcomes: string[];
  opensAt: string;
  closesAt: string;
  createdBy: string;
  createdAt: string;
}

interface BetPlaced {
  eventType: 'BetPlaced';
  betId: string;
  marketId: string;
  userId: string;
  outcome: string;
  amount: number;
  odds: number;
  placedAt: string;
}
```

### Modello di Lettura
```sql
CREATE TABLE market_summaries (
  id UUID PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  status ENUM('PENDING', 'OPEN', 'CLOSED', 'RESOLVED') NOT NULL,
  total_bets INT DEFAULT 0,
  total_amount DECIMAL(15, 2) DEFAULT 0.00,
  winning_outcome VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL,
  updated_at TIMESTAMP NOT NULL,
  resolved_at TIMESTAMP NULL
);

CREATE TABLE user_bets (
  id UUID PRIMARY KEY,
  market_id UUID NOT NULL,
  user_id UUID NOT NULL,
  outcome VARCHAR(255) NOT NULL,
  amount DECIMAL(15, 2) NOT NULL,
  potential_payout DECIMAL(15, 2) NOT NULL,
  status ENUM('PENDING', 'WON', 'LOST', 'CANCELLED') NOT NULL,
  placed_at TIMESTAMP NOT NULL,
  resolved_at TIMESTAMP NULL,
  FOREIGN KEY (market_id) REFERENCES market_summaries(id)
);
```

## 🛡️ Considerazioni sulla Sicurezza

1. **Autenticazione e Autorizzazione**
   - Tutti gli endpoint richiedono autenticazione JWT
   - Controlli di autorizzazione basati sui ruoli (USER, MARKET_MAKER, ADMIN)
   - Validazione degli input per prevenire SQL injection e XSS

2. **Protezione Dati**
   - Crittografia dei dati sensibili a riposo
   - Mascheramento delle informazioni sensibili nei log
   - Audit trail completo di tutte le operazioni

3. **Conformità**
   - GDPR per la gestione dei dati personali
   - KYC/AML per i pagamenti
   - Conservazione dei registri secondo le normative

## ⚡ Ottimizzazioni delle Performance

1. **Caching**
   - Cache Redis per le query più frequenti
   - Cache a più livelli (application, database, CDN)
   - Invalidazione intelligente della cache basata sugli eventi

2. **Elaborazione Asincrona**
   - Code di lavoro per operazioni pesanti
   - Elaborazione in batch per i report
   - WebSockets per aggiornamenti in tempo reale

3. **Ottimizzazioni del Database**
   - Indicizzazione ottimizzata per le query più comuni
   - Partizionamento delle tabelle di grandi dimensioni
   - Archiviazione a caldo/freddo per i dati storici

## 📈 Metriche e Monitoraggio

1. **Metriche Chiave**
   - Numero di mercati attivi
   - Volume delle scommesse
   - Tempo di risposta medio delle API
   - Tasso di conversione (visite → scommesse)

2. **Allarmi**
   - Errori di validazione
   - Tempi di risposta elevati
   - Tassi di errore delle API
   - Anomalie nei volumi di scommesse

## 🔄 Deployment e Scalabilità

### Configurazione Consigliata
- **Web Server**: 2+ istanze con bilanciamento del carico
- **Database**: Replica master-slave con letture scalabili
- **Cache**: Cluster Redis con persistenza
- **Code**: RabbitMQ o AWS SQS
- **Storage**: S3 compatibile per i file

### Strategie di Scalabilità
- **Orizzontale**: Aggiunta di nuovi nodi al cluster
- **Verticale**: Upgrade delle risorse dei server esistenti
- **Sharding**: Partizionamento dei dati per mercato/utente

## 🧪 Testing

### Test Unitari
- Test delle regole di business negli aggregate
- Test dei value objects
- Test degli handler dei comandi

### Test di Integrazione
- Test end-to-end dei flussi principali
- Test di persistenza degli eventi
- Test delle proiezioni

### Test di Performance
- Test di carico con migliaia di richieste concorrenti
- Test di stress per identificare i colli di bottiglia
- Benchmark delle query più critiche

## 🔄 Manutenzione e Operazioni

### Backup
- Backup incrementali ogni ora
- Backup completi giornalieri
- Test di ripristino settimanali

### Manutenzione Programmata
- Pulizia dei dati obsoleti
- Ricalcolo periodico delle statistiche
- Ottimizzazione degli indici del database

## 🔮 Roadmap Futura

1. **Integrazione con Pagamenti**
   - Supporto per più gateway di pagamento
   - Criptovalute e stablecoin
   - Sistemi di referral e bonus

2. **Funzionalità Avanzate**
   - Mercati condizionali
   - Scommesse in-game
   - Social features e competizioni

3. **Miglioramenti Tecnici**
   - Migrazione a microservizi
   - Implementazione di CQRS avanzato
   - Ottimizzazioni blockchain per la trasparenza
3. **Evento**: Se valido, un evento viene generato e registrato nel flusso di eventi.
4. **Applicazione**: L'evento viene applicato alla radice aggregate per aggiornare lo stato.
5. **Proiezione**: I proiettori ascoltano l'evento e aggiornano i modelli di lettura.
6. **Query**: Le interfacce utente o API interrogano i modelli di lettura per mostrare dati aggiornati.

## Schema Architetturale

```
[Comando] --> [Radice Aggregate] --> [Eventi] --> [Flusso Eventi]
                                                  |
                                           [Proiettori]
                                                  |
                                        [Modelli di Lettura] --> [UI/API]
```

## Considerazioni Tecniche

- **Persistenza Eventi**: Gli eventi sono salvati in un database (es. tabella `events`) con metadati (UUID, tipo evento, dati, timestamp).
- **Rigiocata Eventi**: In caso di necessità, gli eventi possono essere rigiocati per ricostruire lo stato o creare nuovi modelli di lettura.
- **Snapshot**: Per mercati con molte scommesse, salvare snapshot periodici dello stato della radice aggregate per ridurre il numero di eventi da rigiocare.
- **Scalabilità**: Utilizzare code (es. Laravel Queue) per processare eventi e proiezioni in background.

## Conclusione

Questa architettura separa chiaramente le responsabilità tra logica di business (radice aggregate), registrazione storica (eventi) e query ottimizzate (proiettori e modelli di lettura). L'Event Sourcing garantisce tracciabilità e flessibilità, rendendo il sistema di <nome progetto>ion Market scalabile e manutenibile.


---

## Fonte: `docs/wiki/accessor-delegation-pattern.md`

---
qmd: "activity wiki accessor delegation pattern md"
title: Accessor delegation pattern
module: Activity
---

# Accessor Delegation Pattern (SACRO)

Questo documento descrive il pattern di delegazione per gli accessor Eloquent con auto-persistenza, parte degli standard architetturali del modulo.

## Descrizione

Il pattern separa l'orchestrazione dell'accessor dalla logica di calcolo pura. Questo garantisce testabilità, performance e pulizia del codice.

### Struttura

1.  **Accessor (`getSomeValueAttribute`)**: Gestisce il controllo della cache (DB), l'orchestrazione e la persistenza silenziosa.
2.  **Metodo Puro (`getSomeValue`)**: Contiene la logica di calcolo complessa, senza dipendenze dal DB o effetti collaterali. Deve essere posizionato **vicino** all'accessor per facilità di lettura.

## Esempio

```php
protected function getSomeValueAttribute(?float $value): ?float
{
    if (is_float($value)) {
        return $value;
    }

    $result = $this->getSomeValue();

    if ($this->exists) {
        static::withoutEvents(function () use ($result): void {
            $this->update(['some_value' => $result]);
        });
    }

    return $result;
}

protected function getSomeValue(): float
{
    // Logica complessa...
    return 42.0;
}
```

---
**Riferimenti**:
- [Documento Canonico AI Agents](../../../../.agents/docs/accessor-auto-persistence.md)
- [00-index.md](domain-06.md)


---

## Fonte: `docs/wiki/actions-convention.md`

---
qmd: "activity wiki actions convention md"
title: Actions convention
module: Activity
---

# Actions Convention

All classes under `app/Actions/` MUST use the **Spatie QueueableAction** trait
(`Spatie\QueueableAction\QueueableAction`) and expose a single **`execute()`**
method as the primary entry point.

## Rationale

- Consistent dispatch: any action can be queued with `dispatch()` without
  changing its signature.
- Uniform call site: `(new SomeAction)->execute(...)` across the entire
  module, making it easy to switch between sync and async execution.

## Enforcement

PHPStan rule `RequireQueueableAction` (see `phpstan.neon`) ensures every
concrete class in `app/Actions/` uses the trait and declares `execute()`.

## Creation checklist

When adding a new Action class:

```php
use Spatie\QueueableAction\QueueableAction;

class MyAction
{
    use QueueableAction;

    public function execute(/* … */): /* … */
    {
        // …
    }
}
```

## Dispatching

```php
// synchronous
(new MyAction)->execute($arg);

// queued
MyAction::dispatch($arg);
```


---

## Fonte: `docs/wiki/architecture-rules.md`

---
qmd: "activity wiki architecture rules md"
title: Architecture rules
module: Activity
---

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament-extension-rules-2.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.
---
title: architecture rules — puntatore
type: reference
updated: 2026-05-21
---

# Architecture rules (puntatore)

Regole globali: [../../../../docs/wiki/rules/00-TRIGGER_MAP.md](../../../../docs/wiki/rules/00-TRIGGER_MAP.md).

---

## Fonte: `docs/wiki/concepts/accessor-delegation-pattern.md`

---
qmd: "activity wiki concepts accessor delegation pattern md"
title: Accessor delegation pattern
module: Activity
---

# Accessor Delegation Pattern (SACRO)

Questo documento descrive il pattern di delegazione per gli accessor Eloquent con auto-persistenza, parte degli standard architetturali del modulo.

## Descrizione

Il pattern separa l'orchestrazione dell'accessor dalla logica di calcolo pura. Questo garantisce testabilità, performance e pulizia del codice.

### Struttura

1.  **Accessor (`getSomeValueAttribute`)**: Gestisce il controllo della cache (DB), l'orchestrazione e la persistenza silenziosa.
2.  **Metodo Puro (`getSomeValue`)**: Contiene la logica di calcolo complessa, senza dipendenze dal DB o effetti collaterali. Deve essere posizionato **vicino** all'accessor per facilità di lettura.

## Esempio

```php
protected function getSomeValueAttribute(?float $value): ?float
{
    if (is_float($value)) {
        return $value;
    }

    $result = $this->getSomeValue();

    if ($this->exists) {
        static::withoutEvents(function () use ($result): void {
            $this->update(['some_value' => $result]);
        });
    }

    return $result;
}

protected function getSomeValue(): float
{
    // Logica complessa...
    return 42.0;
}
```

---
**Riferimenti**:
- [Documento Canonico AI Agents](../../../../.agents/docs/accessor-auto-persistence.md)
- [00-index.md](00-index.md)


---

## Fonte: `docs/wiki/concepts/anti-pattern-model-env-hack.md`

---
qmd: "activity wiki concepts anti pattern model env hack md"
title: Anti pattern model env hack
module: Activity
---

# Anti-Pattern: Environment-Specific Logic in Models

## Il Problema

```php
// ❌ ERRATO - MAI FARE QUESTO
class Activity extends Model
{
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        
        // HACK: Anti-pattern!
        if (app()->environment('testing')) {
            $this->connection = config('database.default');
        }
    }
}
```

## Perché è una Cagata

1. **Violazione Single Responsibility Principle**
   - Il modello gestisce dati, non configurazione ambientale
   - Mescola logica di business con logica di deployment

2. **Mascheramento del Problema Reale**
   - Il problema è la configurazione DB di test, non il modello
   - Invece di fixare `.env.testing` o `TestCase`, si bypassa
   - Il debito tecnico rimane nascosto

3. **Comportamento Implicito e Pericoloso**
   - Non è ovvio leggendo il codice
   - Può causare bug subdoli in produzione
   - Difficile da debuggare quando fallisce

4. **Accoppiamento Indesiderato**
   - Il modello dipende dall'ambiente
   - Non è più riutilizzabile in contesti diversi
   - Testing diventa più difficile, non più facile

## Soluzione Corretta

### Opzione 1: Configurazione TestCase (Consigliata)

```php
// ✅ CORRETTO
class TestCase extends XotBaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Configura DB per test
        config(['database.connections.activity' => [
            'driver' => 'mysql',
            'database' => 'test_db',
            // ...
        ]]);
    }
}
```

### Opzione 2: phpunit.xml Configuration

```xml
<!-- ✅ CORRETTO -->
<phpunit>
    <php>
        <env name="DB_CONNECTION" value="mysql"/>
        <env name="DB_DATABASE" value="<nome progetto>_test"/>
    </php>
</phpunit>
```

### Opzione 3: TenantServiceProvider per Test

```php
// ✅ CORRETTO - Configurazione dinamica nel provider
class TenantServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->environment('testing')) {
            // Clona connessione di default per tenant
            $this->cloneDefaultConnectionForTesting();
        }
    }
}
```

## Zen del Testing

> "Se il test richiede un hack nel modello, il test sbagliato non è."

La filosofia DRY + KISS + Laraxot richiede:
- Configurazione esplicita, non implicita
- Separazione chiara tra codice e configurazione
- Nessun accoppiamento tra modelli e ambiente

## Collegamenti

- [Testing Strategy](./testing-strategy.md)
- [XotBaseTestCase Rule](./xotbasetestcase-rule.md)

---

## Fonte: `docs/wiki/concepts/schemas-tables-pattern.md`

---
title: "Schemas & Tables Pattern"
qmd: "activity wiki concepts schemas tables pattern md"
type: note
tags: [documentation]
---

# Schemas & Tables Pattern

## 1. Overview
The **Schemas & Tables Pattern** is an architectural decision to extract the configuration of Filament forms, tables, and infolists from the main `Resource` class into specialized, reusable classes. This improves maintainability, reduces class size, and facilitates testing.

## 2. Structure
For a given resource (e.g., `ActivityResource`), the structure is:
- `ActivityResource.php` (Orchestrator)
- `ActivityResource/`
    - `Schemas/`
        - `ActivityForm.php`
        - `ActivityInfolist.php`
    - `Tables/`
        - `ActivitiesTable.php`

## 3. Implementation Rules
- **Naming**: Classes in `Schemas/` are singular (`ModelNameForm`), while classes in `Tables/` are pluralized (`ModelNamesTable`) to match `XotBaseResource` auto-resolution.
- **Base Classes**:
    - Forms extend `Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm`.
    - Tables extend `Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable`.
    - Infolists extend `Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist`.
- **Translations**: Do NOT use `->label()` calls. The `LangServiceProvider` auto-resolves labels based on the namespace and key.

## 4. Resource Integration
`XotBaseResource` automatically attempts to resolve these classes in its `form()`, `table()`, and `infolist()` methods. If found, it calls the `configure()` method on them.

```php
// Example in ActivityResource.php
public static function getFormSchema(): array
{
    return []; // Logic moved to ActivityForm.php
}
```

## 5. Benefits
- **Separation of Concerns**: UI logic is decoupled from resource orchestration.
- **DRY**: Schemas can be reused across different resources or widgets.
- **Clean Code**: Individual files are smaller and easier to audit with PHPStan.


---

## Fonte: `docs/wiki/concepts/testcase-hierarchy-architecture.md`

---
title: "Activity TestCase Hierarchy Architecture"
type: concept
module: Activity
tags: [testcase, architecture, hierarchy, inheritance, testing, pest, phpstan]
created: 2026-06-10
updated: 2026-06-10
qmd: "activity testcase xotbasetestcase laravel modules pest phpstan hierarchy"
status: "active"
issues:
  - https://github.com/laraxot/base_fixcity_fila5/issues/316
discussions:
  - https://github.com/laraxot/base_fixcity_fila5/discussions/316
related:
  - ../../../../Xot/docs/wiki/rules/module-testcase-xotbase-hierarchy.md
  - ../../../tests/TestCase.php
  - ../../../tests/Pest.php
sources:
  - https://laravelmodules.com/docs/13/advanced/tests
  - https://github.com/nWidart/laravel-modules
---

# Activity TestCase Hierarchy Architecture

## Decision

`Modules\Activity\Tests\TestCase` extends `Modules\Xot\Tests\XotBaseTestCase`.

It must not extend `Nwidart\Modules\Tests\BaseTestCase` because that class is not present in the installed `nwidart/laravel-modules v13.0.0` package.

```text
Modules\Activity\Tests\TestCase
  -> Modules\Xot\Tests\XotBaseTestCase
  -> Illuminate\Foundation\Testing\TestCase
```

## Why

Activity needs Laraxot bootstrap from Xot, but must keep Activity-specific concerns local:

- `DatabaseTransactions` remains in Activity `TestCase`.
- `connectionsToTransact` explicitly includes `mysql`, `activity`, and `user`.
- Providers are composed with `parent::getPackageProviders($app)`, then `UserServiceProvider` and `ActivityServiceProvider`.

This keeps DRY/KISS without hiding module database boundaries.

## Verified Facts

- Official Laravel Modules v13 test docs show Pest usage through `uses(Tests\TestCase::class)` and `vendor/bin/pest`.
- Upstream `tests/BaseTestCase.php` (GitHub v13.0.0) extends Orchestra Testbench — dev-only, not in consumer autoload.
- Local vendor package has no autoloaded `Nwidart\Modules\Tests\BaseTestCase` class.
- The upstream test stubs use the application `Tests\TestCase`, not a package-provided test base.

## Anti-Patterns

- Extending `Illuminate\Foundation\Testing\TestCase` directly in module test cases duplicates Laraxot bootstrap.
- Extending a non-existent `Nwidart\Modules\Tests\BaseTestCase` creates `class.notFound` and runtime fatal errors.
- Moving Activity providers or Activity connections into `XotBaseTestCase` pollutes the platform layer.
- Replacing Pest files with PHPUnit classes violates the current test rule.

## Activity Pattern

```php
abstract class TestCase extends XotBaseTestCase
{
    use DatabaseTransactions;

    protected $connectionsToTransact = [
        'mysql',
        'activity',
        'user',
    ];

    protected function getPackageProviders(mixed $app): array
    {
        return [
            ...parent::getPackageProviders($app),
            UserServiceProvider::class,
            ActivityServiceProvider::class,
        ];
    }
}
```

## Verification

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Activity/tests/TestCase.php Modules/Xot/tests/TestCase.php Modules/Xot/tests/XotBaseTestCase.php
./vendor/bin/pest Modules/Activity/tests --filter="Activity"
```


---

## Fonte: `docs/wiki/topics/architecture.md`

---
title: "Topic architecture"
type: digest
status: active
qmd: "digest ceiling 100 architecture"
---

# Topic architecture

Sintesi automatica di 4 documenti (chiave `architecture`).

## Architecture Documentation

_Fonte: `architecture.md`_

> Nota 2026-10-14 (docs-audit): il diagramma elenca Repositories, Services, Commands e Projections che non esistono in `app/` (cartelle reali: Actions, Adapters, Console, Contracts, Datas, Enums, Events, Exceptions, Filament, Http, Listeners, Models, Providers, Traits, View; `Support` assente, riverificato 2026-10-23). Il modulo non ha un layer Services (regola no-services). Fonte corretta: [README.md](./README.md) e [wiki/concepts/queueable-action-execute-entrypoint.md](./wiki/concepts/queueable-action-execute-entrypoint.md). Contenuto non riscritto, verificare prima di usarlo.

# Architecture Documentation
## Activity Module Architecture

### System Overview

The Activity module provides a comprehensive activity logging and event sourcing system for the Laraxot ecosystem. This document describes the module's architecture, components, and design patterns.

### Core Components

Vedi [wiki/concepts/queueable-action-execute-entrypoint.md](wiki/concepts/queueable-action-execute-entrypoint.md) per la mappa Actions attuale (no Services layer).

```
Activity Module Architecture
┌─────────────────────────────────────────────────────────────┐
│                     Activity Module                          │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Models     │  │ Repositories │  │  Services    │       │
│  │              │  │              │  │              │       │
│  │ ActivityLog  │  │ Act

## Activity — architettura BMAD

_Fonte: `bmad/architecture.md`_

# Activity — architettura BMAD

> **SUMMARY**: mappa reale del modulo `Modules/Activity` (alias `activity`): due
> sottosistemi distinti — audit delle azioni utente su Spatie Activity + event
> sourcing, e un visualizzatore dei log di file Laravel — con tre Resource
> Filament, 30 Action e 8 DTO (misura 2026-11-19; 7 DTO del log viewer + `ActivityConfigData`).

## Identita del modulo

Da `module.json`: alias `activity`, `requires: ["Xot", "User"]`, `order: 5`,
priority 0, `minimumCoreVersion 10.0`, `phpVersion ^8.1`. Da `config/config.php`:
rotte abilitate con middleware `web, auth`, navigation `sort: 20`.

## Modelli (`app/Models`)

| Classe | Base | Ruolo |
|---|---|---|
| `Activity` | `Spatie\Activitylog\Models\Activity` (`SpatieActivity`) | una riga di audit per azione su modello; `properties` castata a `SchemalessAttributes` |
| `StoredEvent` | `Spatie\EventSourcing\StoredEvents\Models\EloquentStoredEvent` | evento persistito per replay; `meta_data` schemaless |
| `Snapshot` | `Spatie\EventSourcing\Snapshots\EloquentSnapshot` | snapshot Eloquent per proiezioni |
| `BaseModel` | — | base interna del modulo |
| `TestModel` | — | appoggio ai test (tabella `test_models`, migrazione 2026_03_05) |

Tutti i modelli di dominio usano `Modules\Xot\Models\Traits\HasXotFactory` e una
factory in `database/factories/` (`ActivityFactory`, `SnapshotFactory`,
`StoredEventFactory`). `app/Models/Contracts/ActivityRecorderContract.php`
e il **contratto pubblico** del modulo.

## Contratti e

## Architettura di Larabank con Event Sourcing

_Fonte: `use_cases/bank/architecture.md`_

# Architettura di Larabank con Event Sourcing

## Introduzione

Larabank è un'applicazione di esempio creata da Spatie per illustrare l'uso dell'Event Sourcing in Laravel attraverso aggregate e proiettori. Questa documentazione analizza l'architettura di Larabank per adattarla come caso d'uso nel modulo `Activity`.

## Componenti Principali

### 1. Radice Aggregate: AccountAggregateRoot

La radice aggregate incapsula la logica di business per un conto bancario. Garantisce che le operazioni rispettino le regole definite, come il limite di saldo di -5000.

- **Responsabilità**:
  - Gestione delle transazioni (depositi e prelievi).
  - Verifica dei limiti di saldo.
  - Registrazione degli eventi rilevanti.
- **Eventi Gestiti**:
  - `AccountCreated`
  - `MoneyDeposited`
  - `MoneyWithdrawn`
  - `LimitHit`
  - `LoanProposalSent`

### 2. Eventi

Gli eventi rappresentano azioni significative nel sistema bancario. Ogni evento è immutabile e cattura un cambiamento di stato.

- **AccountCreated**: Registra la creazione di un nuovo conto con un saldo iniziale.
- **MoneyDeposited**: Registra un deposito sul conto.

## 🏗️ Architettura del Modulo <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/architecture.md`_

# 🏗️ Architettura del Modulo <nome progetto>ion Market

## 🌟 Panoramica dell'Architettura

L'architettura del modulo <nome progetto>ion Market è progettata seguendo i principi del **Domain-Driven Design (DDD)** e dell'**Event Sourcing**, garantendo scalabilità, manutenibilità e tracciabilità completa di tutte le operazioni.

## 🧱 Componenti Fondamentali

### 1. Dominio (Domain Layer)

#### Aggregate Roots

##### Market Aggregate
- **Responsabilità**:
  - Gestione del ciclo di vita del mercato (creazione, aggiornamento, chiusura)
  - Validazione delle operazioni in base allo stato corrente
  - Emissione di eventi di dominio
- **Regole di Business**:
  - Un mercato può accettare scommesse solo se nello stato `OPEN`
  - Le quote vengono ricalcolate ad ogni scommessa secondo la regola LMSR (Logarithmic Market Scoring Rule) per garantire prezzi dinamici e liquidità automatica
  - La risoluzione è consentita solo dopo la data di chiusura

##### UserBettingProfile Aggregate
- **Responsabilità**:
  - Gestione del saldo utente
  - Tracciamento delle scommesse attive
  - Validazione della capacità di scommessa

#### Value Objects
