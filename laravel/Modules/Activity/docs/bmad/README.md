---
title: "Activity — README BMAD"
description: "Scopo, uso reale e workflow BMAD del modulo Activity"
type: index
module: "Activity"
alias: "activity"
version: "1.0.0"
priority: 0
active: true
status: "core-foundation"
author: "Team Laraxot"
license: "MIT"
php_version: "^8.3"
core_version: "10.0"
dependencies: ["Xot", "User"]
extends: []
extended_by: 40
bmad_version: "6.2.0"
bmad_track: "core-foundation"
tags: [docs, activity, bmad, audit, event-sourcing]
created: 2026-05-27
updated: 2026-12-03
qmd: "Activity README BMAD audit trail event sourcing log viewer quick start configurazione workflow agenti"
issues: []
discussions: []
---

# Activity — README BMAD

[![Module](https://img.shields.io/badge/Module-Activity-8B0000.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-13-red.svg)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4.svg)](https://php.net/)
[![PHPStan](https://img.shields.io/badge/PHPStan-max-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)

> Questo file assorbe il vecchio alias `readme.md`, che non poteva coesistere con
> `README.md` su macOS e Windows. L'alias era una pila di quattro documenti
> generati in tempi diversi: quello che descriveva il codice reale e' stato
> portato qui e verificato sul sorgente; quello che descriveva funzioni mai
> implementate e' segnalato nella sezione
> [Affermazioni rimosse](#affermazioni-rimosse-perche-non-vere).

## Perche' esiste

**Activity risponde alla domanda "chi ha cambiato cosa, quando e com'era prima"** —
che in una pubblica amministrazione non e' curiosita', e' un obbligo
([purpose.md](./purpose.md)).

Il modulo tiene insieme due meccanismi che e' importante non confondere:

| Modello | Meccanismo | Domanda a cui risponde |
|---|---|---|
| `Activity` | activity log (`spatie/laravel-activitylog`) | "chi ha toccato questo record" |
| `StoredEvent`, `Snapshot` | event sourcing (`spatie/laravel-event-sourcing`) | "come si e' arrivati a questo stato" |

A questi si aggiunge un terzo sottosistema, indipendente dai primi due: il
**visualizzatore dei log di file** di Laravel (`LogViewer` + 12 Action in
`app/Actions/Log`).

## Cosa fa, in concreto

- **Audit trail** — una riga in `activity_log` per ogni azione tracciata, con subject, causer, `properties` e `attribute_changes`.
- **Event sourcing** — `stored_events` e `snapshots` per replay e ricostruzione dello stato.
- **Restore** — riporta un record ai valori precedenti registrati nell'attivita' (`RestoreActivityAction`).
- **Log viewer** — albero dei file di log, tail, parsing e filtri, dietro autorizzazione.
- **Statistiche** — conteggi per tipo/giorno/settimana/mese, in cache 5 minuti.
- **Retention** — cancellazione delle attivita' oltre N giorni (default 90), a blocchi di 1000.
- **Pannello Filament** — tre Resource (`Activity`, `StoredEvent`, `Snapshot`), pagina di storico per record, pagina impostazioni.

Per la mappa completa del codice: [architecture.md](./architecture.md).

## Religione BMAD per Activity

Activity segue i principi BMAD di:

1. **Il log permane** — anche quando il token scade, il log resta.
2. **Ogni azione ha una traccia** — nessuna operazione significativa e' invisibile.
3. **Actions, non Services** — la logica di logging passa per Actions (0 Services nel modulo).
4. **PHPStan al massimo livello** — sicurezza tipografica non negoziabile.
5. **Mai estendere Filament direttamente** — tutte le risorse admin passano per `XotBase*`.
6. **La docs e' memoria** — ogni decisione di audit deve essere documentata.

In BMAD questo modulo rappresenta l'**osservabilita'** del sistema: registra ogni
azione significativa per debugging, compliance e analytics.

## Quick start

```bash
cd laravel

# Verifica che Activity sia abilitato (module:status non esiste: usare module:list)
php artisan module:list | grep Activity

# Migrazioni del modulo
php artisan migrate --path=Modules/Activity/database/migrations

# Pubblicare la config del modulo (il tag e' `config`, non `activity-config`);
# il file arriva in config/activity.php
php artisan vendor:publish --tag=config

# Quality gate
./vendor/bin/phpstan analyse Modules/Activity --memory-limit=-1
vendor/bin/pest --test-directory=Modules/Activity/tests Modules/Activity/tests
```

I due argomenti di Pest servono entrambi e fanno cose diverse:
`--test-directory=` dice a Pest dove fare il bootstrap, il percorso come
argomento limita la raccolta al modulo. Regola completa in
`docs/rules/eseguire-i-test-rule.md`.

## Configurazione

Il modulo ha **un solo file di config**, `config/config.php`, pubblicato come
`config/activity.php`:

```php
return [
    'name' => 'Activity',
    'description' => 'Modulo per il tracciamento delle attività degli utenti',
    'icon' => 'activity-icon',
    'navigation' => [
        'enabled' => true,
        'sort' => 20,
    ],
    'routes' => [
        'enabled' => true,
        'middleware' => ['web', 'auth'],
    ],
    'providers' => [
        'Modules\\Activity\\Providers\\ActivityServiceProvider',
    ],
];
```

Le opzioni di *cosa* loggare non stanno qui: sono quelle del pacchetto
`spatie/laravel-activitylog`, e il modulo ci arriva per due strade.

1. `SettingPage` (Filament) salva le impostazioni del tenant.
2. `ApplyActivityConfigAction`, chiamata da `ActivityServiceProvider::boot()`, le
   riversa nella config del pacchetto. Il DTO e' `app/Datas/ActivityConfigData.php`.

La retention non e' una chiave di config: e' il parametro `$days` di
`ActivityMaintenanceAction::execute()`, default 90.

## Uso

### Logging automatico sul modello

```php
use Spatie\Activitylog\Traits\LogsActivity;   // il trait e' di Spatie
use Spatie\Activitylog\LogOptions;

class User extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'status'])
            ->useLogName('user_activity')
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
```

### Logging manuale

Il percorso reale negli altri moduli e' il helper `activity()` di Spatie:

```php
activity()
    ->performedOn($user)
    ->causedBy(auth()->user())
    ->withProperties(['reason' => 'profile_update'])
    ->log('User profile updated');
```

### Entrypoint del modulo

`LogActivityAction` e' l'Action documentata per registrare un evento dal codice
del modulo:

```php
use Modules\Activity\Actions\LogActivityAction;

app(LogActivityAction::class, [
    'type' => 'profile.updated',
    'user' => auth()->user(),      // se null, il causer arriva da Auth::id()
    'subject' => $user,
    'properties' => ['old' => $oldData, 'new' => $data],
])->execute();
```

E' una `QueueableAction`: `->onQueue()` la manda in coda.

### Lettura

Le letture passano dalle sei Action di `app/Actions/Query`, non da un
repository:

```php
use Modules\Activity\Actions\Query\GetRecentActivitiesAction;
use Modules\Activity\Actions\Query\GetUserActivitiesAction;
use Modules\Activity\Actions\Query\GetActivityStatisticsAction;

$recent = app(GetRecentActivitiesAction::class)->execute(limit: 50);
$mine   = app(GetUserActivitiesAction::class)->execute($user);
$stats  = app(GetActivityStatisticsAction::class)->execute($user); // in cache 5 min
```

## Integrazione Filament

- **`ListLogActivitiesAction`** (`app/Filament/Actions/`) — Action da tabella che apre lo storico di un record.
- **`ListLogActivities`** (`app/Filament/Pages/`) — classe **astratta** con paginazione custom (`CanPaginate`); da usare in `getPages()` delle Resource. Estende `XotBasePage` di `Resources/Pages/`, non quella di `Pages/`.
- **`LogViewer`** — visualizzatore dei log di file, protetto da `AuthorizeLogAccessAction` (`super-admin` o `log.viewAny`).
- **`SettingPage`** — impostazioni del modulo per il tenant.
- **`ActivityResource` / `StoredEventResource` / `SnapshotResource`** — ognuna con `Schemas/`, `Tables/` e `Pages/` separati, base `XotBase*`.
- **`ActivityServiceProvider`** — registra traduzioni, config, viste, migrazioni e componenti Blade via `XotBaseServiceProvider`; **non** monta Folio (lo fa `Cms/FolioVoltServiceProvider`).

Nel modulo **non ci sono Widget**: le dashboard di analytics sono una voce di
roadmap, non codice esistente.

## Best practice

### Logging

```php
// ✅ properties strutturate, nomi di evento al passato, niente dati sensibili
activity()
    ->performedOn($user)
    ->causedBy(auth()->user())
    ->withProperties([
        'old' => $oldData,
        'new' => $data,
        'changed_fields' => array_keys(array_diff_assoc($data, $oldData)),
    ])
    ->log('ProfileUpdated');
```

Per i campi da nascondere c'e' `RedactModelAttributesAction`: i segreti non
redatti prima del log sono un finding aperto
([P1-3](../stories/0008-activity-audit.md#p1-3--i-segreti-non-vengono-redatti-prima-del-log)).

### Eventi immutabili

```php
final class UserRegisteredEvent
{
    public function __construct(
        public readonly string $userId,
        public readonly string $email,
        public readonly DateTimeImmutable $occurredAt,
    ) {}
}
```

### Convenzioni

- **Event naming**: sempre al passato (`UserRegistered`, `ProfileUpdated`).
- **Properties**: sempre strutturate e tipizzate.
- **Query**: sempre eager loading di `causer`/`subject` e indici verificati.
- **Sicurezza**: mai loggare dati sensibili.
- **Manutenzione**: pulire i log vecchi, monitorare la dimensione della tabella, backup periodici.

## Troubleshooting

| Sintomo | Dove guardare |
|---|---|
| Attivita' che non compaiono | la tabella e' scrivibile? `CheckActivityLogWritableAction` / `IsActivityLogSchemaWritableAction`. Poi la config applicata da `ApplyActivityConfigAction`. |
| Login non tracciato | atteso: `LoginListener::handle()` e' vuoto, il login lo traccia il modulo User ([P1-1](../stories/0008-activity-audit.md#p1-1--loginlistener-è-un-segnaposto-registrato)) |
| Storico lento su tabelle grandi | `CanPaginate` supporta `PaginationMode::Cursor`; verificare gli indici su `subject_*`/`causer_*` |
| Statistiche "ferme" | sono in cache 5 minuti (`activity.statistics.*`) |
| Tabella che cresce | `ActivityMaintenanceAction::execute($days)`; non esiste un comando artisan, va schedulata |
| `route() does not exist` sulla pagina storico | si estende la `XotBasePage` sbagliata: vedi `docs/errori/route-method-does-not-exist.md` |

## Workflow BMAD consigliati

### Phase 1 — Analysis (fondamentale per l'osservabilita')

```bash
bmad-domain-research      # Studio dominio audit, logging, compliance
bmad-technical-research   # Valutazione architettura event sourcing
bmad-create-product-brief # Breve su cosa Activity deve tracciare
```

### Phase 2 — Planning

```bash
bmad-create-prd           # PRD modulo Activity: cosa loggare, come, per quanto tempo
bmad-create-architecture  # Architettura di logging (tabelle, indici, retention)
```

### Phase 3 — Solutioning

```bash
bmad-create-epics-and-stories        # Epic: user actions, system events, compliance reports
bmad-check-implementation-readiness  # Validate prima di implementare
```

### Phase 4 — Implementation

```bash
bmad-sprint-planning      # Sprint iniziale per feature di logging
bmad-create-story         # Story: model ActivityLog, migrazione
bmad-dev-story            # Implementazione azioni di logging
bmad-code-review          # Review con focus su performance e privacy
```

### Quick flow

```bash
bmad-quick-dev "Aggiungi logging per evento X"
bmad-quick-spec "Specifica per retention log Y giorni"
```

## Agenti specializzati

| Agente | Ruolo | Quando usarlo |
|--------|-------|---------------|
| Mary 📊 | Analyst | Studio dominio audit, ricerca best practice logging |
| John 📋 | PM | PRD retention policy, compliance requirements |
| Winston 🏗️ | Architect | Architettura tabelle log, indici, partitioning |
| Amelia 💻 | Developer | Implementazione Actions logging, middleware |
| Quinn 🧪 | QA | Test logging, performance, privacy, GDPR compliance |

## Configurazione

```bash
# Verifica che Activity sia abilitato (module:status non esiste: usare module:list)
php artisan module:list | grep Activity

# Esegui migration
php artisan migrate --path=modules/Activity/database/migrations

# Verifica PHPStan
./vendor/bin/phpstan analyse Modules/Activity --memory-limit=-1

# Test logging
php artisan test --testsuite=Activity
```

## Struttura Output BMAD

```
_bmad-output/
├── planning-artifacts/
│   ├── PRD.md              # Requisiti modulo Activity
│   ├── architecture.md     # Architettura logging e retention
│   └── epics/
│       ├── epic-001-user-actions.md
│       ├── epic-002-system-events.md
│       └── epic-003-compliance.md
└── implementation-artifacts/
    ├── sprint-status.yaml
    └── story-001-activitylog-model.md
```

## Struttura del modulo

```
Activity/
├── app/
│   ├── Actions/        # 32 file: radice, Log, Query, Schema, Config
│   ├── Adapters/       # ActivityRecorder, ActivityLogger
│   ├── Contracts/      # ActivityRecorderContract
│   ├── Datas/          # 8 DTO (spatie/laravel-data)
│   ├── Enums/          # LogLevelEnum
│   ├── Events/         # ActivityEvent
│   ├── Filament/       # 3 Resource, 4 Pages, 1 Action
│   ├── Listeners/      # LoginListener (vuoto), LogoutListener
│   ├── Models/         # Activity, StoredEvent, Snapshot, BaseModel, TestModel + Policies
│   ├── Providers/      # ActivityServiceProvider, EventServiceProvider, RouteServiceProvider, Filament/AdminPanelProvider
│   └── Traits/         # ActivityScopes, HasEvents, HasSnapshots
├── config/config.php
├── database/migrations/   # 9 attive + 7 in _bak/
├── docs/
├── lang/                  # 20 locale
├── resources/
├── routes/                # web.php e api.php: tutto commentato
└── tests/                 # 147 file PHP, 104 *Test.php
```

## Dipendenze

- [Xot](../../../Xot/docs/) — base del modulo (provider, migrazioni, Filament `XotBase*`, `UserContract`).
- [User](../../../User/docs/) — identita, permessi, `UserBasePolicy`.
- `spatie/laravel-activitylog`, `spatie/laravel-event-sourcing`, `spatie/laravel-data`, `spatie/queueable-action`.

## Kit BMAD del modulo

| Documento | Ruolo |
|---|---|
| [00-index.md](./00-index.md) | entry point del pack |
| [purpose.md](./purpose.md) | perche' esiste il modulo |
| [architecture.md](./architecture.md) | mappa reale del codice |
| [decision-log.md](./decision-log.md) | decisioni (D-0…D-4) |
| [epics.md](./epics.md) | epic E1–E5 dai finding |
| [brainstorming.md](./brainstorming.md) | opzioni aperte |
| [audit.md](./audit.md) | sintesi + gate |
| [audits/0008-activity-audit.md](../stories/0008-activity-audit.md) | **audit profondo** (SSoT dei finding) |
| [piano-miglioramento.md](./piano-miglioramento.md) | piano P1/P2 |
| [quick-reference.md](./quick-reference.md) | riferimento rapido |
| [setup-guide.md](./setup-guide.md) | setup |
| [bmad-dossier.md](./bmad-dossier.md) | dossier sintetico |
| [stories/](../stories/) | story del modulo |
| [ECC](../ecc/00-index.md) | checklist e stato controlli |

## Documentazione tecnica del modulo

| Tema | Documento |
|---|---|
| Event sourcing | [../event-sourcing.md](../wiki/reference/raccolta-funzionalita-parte-a.md#event-sourcing-af5d5c03b3), [../event-sourcing-examples.md](../event-sourcing-examples.md), [advanced_event_sourcing_patterns.md](../wiki/reference/raccolta-storie-e-requisiti.md#advanced-event-sourcing-patterns-94f81b14ce) |
| Struttura del logging | [../structure.md](../structure.md) |
| Filament | [../filament.md](../wiki/reference/raccolta-interfaccia.md#filament-d8de7d19cd), [../filament-resources.md](../filament-resources.md) |
| Performance | [../bottlenecks.md](../bottlenecks.md) |
| Traduzioni | [../translations.md](../translations.md) |
| Testing | [../testing.md](../testing.md), [../testing-structure-login-analysis.md](../wiki/reference/raccolta-verifiche-parte-d.md#testing-structure-login-analysis-6c5f1c85a9) |
| API interna | [api.md](./api.md) |
| Wiki tecnica | [../wiki/](../wiki/) |
| Business card EN | [../readme-en.md](../readme-en.md) |
| Report PDF | [activity-pdf-reports.md](../wiki/reference/raccolta-storie-e-requisiti.md#activity-pdf-reports-9713d6754c) |

## Roadmap (temi aperti)

Non sono funzioni presenti: sono le direzioni registrate negli
[epic](./epics.md) e nel [piano di miglioramento](./piano-miglioramento.md).

- **Analytics e dashboard** — widget di statistiche, aggiornamento in tempo reale.
- **Event replay** — ricostruzione dello stato da `stored_events`.
- **Retention e archivio** — oggi la manutenzione cancella; conservare a lungo termine richiede una tabella o uno storage di archivio.
- **Immutabilita' del registro** — oggi le attivita' sono modificabili e cancellabili da UI ([P1-2](../stories/0008-activity-audit.md#p1-2--il-registro-si-può-modificare-e-cancellare-da-ui)).
- **Redazione dei segreti** — applicare `RedactModelAttributesAction` sul percorso di scrittura ([P1-3](../stories/0008-activity-audit.md#p1-3--i-segreti-non-vengono-redatti-prima-del-log)).
- **Test end-to-end di autorizzazione e UI** — 0 `Livewire::test` oggi ([P1-5](../stories/0008-activity-audit.md#p1-5--autorizzazione-e-ui-senza-test-end-to-end)).
- **Consolidamento migrazioni** — cinque migrazioni creano la stessa tabella.
- **Compliance GDPR** — cosa si logga, per quanto, con quale base giuridica.

## Checklist di contribuzione

- [ ] Il codice passa `phpstan analyse Modules/Activity` al livello del progetto (`max`)
- [ ] Test Pest aggiunti e verdi
- [ ] Documentazione aggiornata (questo file o `docs/bmad/`)
- [ ] Traduzioni allineate nelle locale usate dal progetto
- [ ] Niente dati sensibili nei `properties`
- [ ] Performance verificata sulle query nuove

## Supporto

- **Repository**: [laraxot/module_activity_fila5](https://github.com/laraxot/module_activity_fila5)
- **Issue e discussion**: sul repository del modulo; ogni documento di questo pack dovrebbe citarle nel frontmatter.
- **Team**: Laraxot.

## Affermazioni rimosse perche' non vere

Il vecchio `readme.md` descriveva il modulo come piu' ricco di quanto sia. Le
voci qui sotto sono state eliminate dopo verifica sul codice, non dimenticate.

| Affermazione | Verifica |
|---|---|
| "Core module for the FixCity Platform" | questo e' Quaeris; il riferimento FixCity arriva da un generatore |
| Modelli `ActivityType` e `ActivityLog` | non esistono: i modelli sono `Activity`, `StoredEvent`, `Snapshot`, `BaseModel`, `TestModel` |
| API REST `/api/activities` (GET/POST/DELETE) | `routes/api.php` e' interamente commentato e `app/Http/Controllers` e' vuota |
| `Modules\Activity\Traits\LogsActivity` | `app/Traits` contiene `ActivityScopes`, `HasEvents`, `HasSnapshots`; il trait di logging e' di Spatie |
| `config/activity.php` con `log_events`, `cleanup`, `prune_after_days` | il modulo ha solo `config/config.php` (name, icon, navigation, routes, providers) |
| Comandi `activity:setup-cleanup`, `activity:cleanup`, `activity:check-indexes`, `activity:test-events`, `activity:test-dashboard` | `app/Console/Commands` e' vuota: nessun comando artisan proprio |
| Eventi `ActivityCreated` / `ActivityUpdated` / `ActivityDeleted`, classe `EventStore` | in `app/Events` c'e' solo `ActivityEvent` |
| Widget `ActivityStatsWidget`, `ActivityOverviewWidget`, `RecentActivityWidget`, `ActivityChartWidget` | nessun Widget nel modulo |
| `ActivityRepository` / `ActivityRepositoryInterface` | nessun repository: le letture sono le Action di `app/Actions/Query` |
| "PHPStan Level 9 — 6/6 file core certificati", "Quality Score 85%", "Test Coverage 94%", "Performance Score 94/100" | PHPStan gira a `level: max`; le percentuali non hanno fonte nel repo |
| "1M+ attivita' tracciate", "500K+ eventi", "8 widget", "15+ filtri" | numeri senza fonte |
| Laravel 12.x / Filament 4.x nei badge | lo stack reale e' Laravel 13 + Filament 5 (`laravel/AGENTS.md`) |
| Traduzioni "IT / EN / DE" | `lang/` contiene 20 locale |
| Contatti `activity@laraxot.com`, Discord, `docs.laraxot.com/activity`, repo `laraxot/activity-module` | non verificabili; il repo reale e' `laraxot/module_activity_fila5` |
| Link del kit BMAD a `bmad-planning.md`, `bmad-brainstorming.md`, `bmad-workflow-catalog.md`, `filament-blueprint.md`, `project-context.md` | nessuno dei cinque file esiste: il kit reale e' nella tabella sopra |

## TODO

- [ ] Aprire issue e discussion per questo pack e metterle nel frontmatter (oggi `issues: []`).
- [ ] Decidere se i cinque documenti BMAD mancanti vanno scritti o cancellati dai riferimenti.
- [ ] Portare a termine i finding P1 dell'[audit](../stories/0008-activity-audit.md).
