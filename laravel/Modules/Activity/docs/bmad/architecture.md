---
title: "Activity — Architettura BMAD"
type: architecture
module: Activity
tags: [module, architecture, activity, audit, log, event-sourcing, spatie]
created: 2026-07-28
updated: 2026-12-03
qmd: "Activity architettura moduli Spatie activity event sourcing log viewer contratti modelli schema tabelle performance"
related:
  - ./architecture/module-boundary.md
  - ./architecture/module-map.md
  - ./brainstorming.md
  - ./epics/module-roadmap.md
  - ./README.md
  - ../wiki/concepts/queueable-action-execute-entrypoint.md
issues: []
discussions: []
---

# Activity — architettura BMAD

> **SUMMARY**: mappa reale del modulo `Modules/Activity` (alias `activity`): due
> sottosistemi distinti — audit delle azioni utente su Spatie Activity + event
> sourcing, e un visualizzatore dei log di file Laravel — con tre Resource
> Filament, 32 Action e 8 DTO (misura 2026-12-03).

Questo documento assorbe il vecchio alias `ARCHITECTURE.md`, che non puo'
coesistere con questo nome su macOS e Windows. L'alias conteneva una descrizione
*a progetto* (pattern previsti, schema SQL ipotizzato, strategie di scaling) che
in diversi punti non corrispondeva al codice: le differenze sono conservate qui
sotto come note di correzione, non cancellate in silenzio.

## Identita del modulo

Da `module.json`: alias `activity`, `requires: ["Xot", "User"]`, `order: 5`,
priority 0, `minimumCoreVersion 10.0`, `phpVersion ^8.1` (`composer.json` del
modulo chiede invece `php: ^8.3`: i due vincoli non sono allineati). Da
`config/config.php`: rotte abilitate con middleware `web, auth`, navigation
`sort: 20`, icona `activity-icon`.

Il modulo dichiara due provider in `module.json` e in `composer.json`
(`ActivityServiceProvider`, `Filament\AdminPanelProvider`) e uno solo in
`config/config.php` (`ActivityServiceProvider`).

## Vista d'insieme

I componenti che esistono davvero, per strato:

```
Activity Module
┌──────────────────────────────────────────────────────────────────────┐
│  Filament (app/Filament)                                             │
│  ActivityResource · SnapshotResource · StoredEventResource           │
│  Pages: Dashboard · LogViewer · ListLogActivities · SettingPage      │
│  Actions: ListLogActivitiesAction                                    │
├──────────────────────────────────────────────────────────────────────┤
│  Action (app/Actions, 32)                                            │
│  radice (11) · Log (12) · Query (6) · Schema (2) · Config (1)        │
├──────────────────────────────────────────────────────────────────────┤
│  Contratti e adattatori      │  DTO (app/Datas, 8)                   │
│  ActivityRecorderContract    │  ActivityConfigData + 7 del log viewer│
│  Adapters\ActivityRecorder   │                                       │
│  Adapters\ActivityLogger     │                                       │
├──────────────────────────────────────────────────────────────────────┤
│  Modelli (app/Models)        │  Policy (app/Models/Policies)         │
│  Activity (Spatie)           │  ActivityPolicy · SnapshotPolicy      │
│  StoredEvent · Snapshot      │  StoredEventPolicy                    │
│  BaseModel · TestModel       │  ActivityBasePolicy (astratta)        │
├──────────────────────────────────────────────────────────────────────┤
│  Persistenza (connessione `activity`)                                │
│  activity_log · stored_events · snapshots · test_models              │
└──────────────────────────────────────────────────────────────────────┘
```

> **Nota di correzione.** L'alias deprecato disegnava tre strati
> `Models / Repositories / Services` e due colonne `Commands / Projections`.
> Nessuno dei quattro esiste: `rg ActivityRepository` e `rg Projector|Projection`
> su `app/` non trovano nulla, non c'e' una directory `Repositories` ne'
> `Services`, e la mappa Actions e' quella descritta in
> [queueable-action-execute-entrypoint.md](../wiki/concepts/queueable-action-execute-entrypoint.md).
> Il modulo usa Action al posto dei Service per scelta, non per omissione.

## Modelli (`app/Models`)

| Classe | Base | Ruolo |
|---|---|---|
| `Activity` | `Spatie\Activitylog\Models\Activity` (`SpatieActivity`) | una riga di audit per azione su modello; `properties` castata a `SchemalessAttributes`, `attribute_changes` a `collection` |
| `StoredEvent` | `Spatie\EventSourcing\StoredEvents\Models\EloquentStoredEvent` | evento persistito per replay; `meta_data` schemaless |
| `Snapshot` | `Spatie\EventSourcing\Snapshots\EloquentSnapshot` | snapshot Eloquent per proiezioni |
| `BaseModel` | — | base interna del modulo |
| `TestModel` | — | appoggio ai test (tabella `test_models`, migrazione 2026_03_05) |

`Activity` sta sulla connessione `activity` e sulla tabella `activity_log`
(`app/Models/Activity.php:53-55`) ed espone due entrypoint tipizzati,
`typedQuery()` e `typedGet()`, per non far uscire dal modulo i builder larghi di
Spatie.

Tutti i modelli di dominio usano `Modules\Xot\Models\Traits\HasXotFactory` e una
factory in `database/factories/` (`ActivityFactory`, `BaseActivityFactory`,
`SnapshotFactory`, `StoredEventFactory`).

Trait propri in `app/Traits`: `ActivityScopes`, `HasEvents`, `HasSnapshots`.
Non esiste un `Modules\Activity\Traits\LogsActivity`: il trait di logging
automatico e' quello di Spatie (`Spatie\Activitylog\Traits\LogsActivity`).

## Contratti e adattatori

- `app/Contracts/ActivityRecorderContract.php` — `record(class-string, int|string, create|update|delete|restore, array $changes)` e `getLog(string, int|string): array`. Il docblock impone: *"Modules should dispatch ActivityRecorded events instead of calling this directly"*.
- `app/Models/Contracts/ActivityRecorderContract.php` — contratto gemello sotto `Models/`, non vincolato al tipaggio stretto.
- `app/Adapters/ActivityRecorder.php` e `app/Adapters/ActivityLogger.php` — implementazioni concrete.
- `app/Enums/LogLevelEnum.php` e `app/Exceptions/InvalidLogFileException.php` completano il contorno del log viewer.

> **Nota di correzione.** Una versione precedente di questo documento citava
> `app/Contracts/ActivityRecorderInterface.php` come "interfaccia gemella": quel
> file non esiste. Il contratto gemello e' quello sotto `app/Models/Contracts/`.

## Action — cinque famiglie (32 file)

**Radice (`app/Actions`, 11)** — scrittura e manutenzione del registro:
`ActivityLogger`, `LogActivityAction`, `LogModelCreatedAction`,
`LogModelUpdatedAction`, `LogModelDeletedAction`, `LogUserLoginAction`,
`LogUserLogoutAction`, `RecordSubjectActivityAction`,
`RedactModelAttributesAction`, `RestoreActivityAction`,
`ActivityMaintenanceAction`.

`LogActivityAction` (`app/Actions/LogActivityAction.php`) e' l'entrypoint
documentato per registrare un evento: prende `type`, `user`, `subject`,
`properties`, `description`, risolve il causer da `Auth::id()` quando non e'
passato e crea la riga via `Activity::typedQuery()->create(...)`. E' una
`QueueableAction`, come quasi tutte le Action del modulo.

**Log (`app/Actions/Log`, 12)** — il visualizzatore dei log di file:
`ResolveLogDirectoryAction`, `ResolveLogFilePathAction`, `GetLogDirectoryAction`,
`GetLogFilePathAction`, `ListLogFilesAction`, `BuildLogFileTreeAction`,
`ReadLogTailAction`, `DownloadLogFileAction`, `FilterLogEntriesAction`,
`ParseLogEntriesAction`, `BuildLogViewerStateAction`, `AuthorizeLogAccessAction`.

**Query (`app/Actions/Query`, 6)** — letture per il pannello:
`GetActivitiesByTypeAction`, `GetActivityStatisticsAction`,
`GetModelActivitiesAction`, `GetRecentActivitiesAction`,
`GetSubjectActivityLogAction`, `GetUserActivitiesAction`.

**Schema (`app/Actions/Schema`, 2)** — `CheckActivityLogWritableAction` e
`IsActivityLogSchemaWritableAction`: verificano se la tabella di audit e la
struttura del log sono scrivibili prima di tentare l'operazione.

**Config (`app/Actions/Config`, 1)** — `ApplyActivityConfigAction`: porta al
pacchetto `activitylog` le impostazioni salvate dal tenant in `SettingPage`,
ed e' chiamata da `ActivityServiceProvider::boot()`.

## DTO (`app/Datas`, 8)

`ActivityConfigData` (configurazione del modulo) e `FilteredLogEntriesData`,
`LogEntryData`, `LogFileData`, `LogTailData`, `LogTreeData`,
`LogViewerStateData`, `ResolvedLogFileData` — questi ultimi sette coprono
l'intero flusso del log viewer: risoluzione percorso -> lista -> albero -> tail
-> parsing -> filtro -> stato UI.

## Filament (`app/Filament`)

Tre Resource, ciascuna con `Schemas/`, `Tables/` e `Pages/` in sottodirectory
proprie: `ActivityResource`, `SnapshotResource`, `StoredEventResource`.

Pagine: `Dashboard` (estende `XotBaseDashboard`, corpo commentato), `LogViewer`,
`SettingPage` e `ListLogActivities`.

`ListLogActivities` e' **astratta** ed estende
`Modules\Xot\Filament\Resources\Pages\XotBasePage` (la Resource Page, non la
Standalone Page: serve il metodo `route()` per `getPages()`). Pagina il risultato
con il trait proprio `Pages/Concerns/CanPaginate`, che supporta
`PaginationMode::Default`, `Simple` e `Cursor`; il default e'
`PaginationMode::Default`, quindi `LengthAwarePaginator`
(`app/Filament/Pages/ListLogActivities.php:118-120`).

`app/Filament/Actions/ListLogActivitiesAction.php` e' l'Action da tabella che
apre quella pagina sullo storico di un record.

Le directory `app/Filament/Forms` e `Forms/Components` esistono ma sono **vuote**,
e nel modulo non c'e' nessun Widget: i widget citati in giro nella
documentazione (`ActivityStatsWidget`, `ActivityOverviewWidget`,
`RecentActivityWidget`, `ActivityChartWidget`) non sono implementati qui.
Vuote anche `app/Http/Controllers`, `app/Http/Middleware`, `app/Http/Requests`
e `app/Console/Commands`.

## Provider (`app/Providers`)

`ActivityServiceProvider` (estende `XotBaseServiceProvider`),
`EventServiceProvider`, `RouteServiceProvider` e `Filament/AdminPanelProvider`
(registrato in `module.json` e `composer.json`).

`ActivityServiceProvider` non monta Folio per scelta — il mount e'
cross-cutting e sta in `Modules\Cms\Providers\FolioVoltServiceProvider`; il test
`ActivityServiceProviderNoFolioMountTest` fallisce se il mount ricompare nel
sorgente. Il suo `registerConfig()` pubblica `config/config.php` su
`config/activity.php` col tag **`config`** e fa `mergeConfigFrom(..., 'activity')`.

## Rotte

`routes/web.php` e `routes/api.php` esistono ma sono **interamente commentati**:
il modulo non espone endpoint HTTP propri. Non esiste una API REST
`/api/activities`, nonostante la documentazione storica la descrivesse.

## Migrazioni e schema dati

9 migrazioni attive + 7 copie in `_bak/` = 16 file in `database/migrations`.

Attenzione: la tabella dell'audit e' creata da **cinque** migrazioni distinte
(`2023_03_31_103350`, `2023_03_31_103351`, `2024_01_01_000001`,
`2024_01_01_000002` e `2026_06_10_141000`, piu
`2026_02_13_171410_fix_causer_id_to_uuid`), piu `stored_events`, `snapshots`,
`test_models`. Questa sovrapposizione e un punto noto (vedi
[brainstorming](./brainstorming.md)).

`2026_06_10_141000_create_activity_table.php` si dichiara **unica owner** di
`activity_log` e vieta migrazioni `add_*` / `fix_*` / `update_*` sullo stesso
modello: l'evoluzione si fa modificando quel file e bumpando il timestamp
(contratto in
[activity-log-single-migration-contract.md](../wiki/concepts/activity-log-single-migration-contract.md)).

Lo schema effettivo, letto dalle migrazioni:

```sql
-- activity_log (connessione `activity`), owner: 2026_06_10_141000
CREATE TABLE activity_log (
    id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    log_name          VARCHAR(255) NULL,          -- INDEX
    description       TEXT NOT NULL,
    subject_type      VARCHAR(255) NULL,          -- nullableUuidMorphs('subject')
    subject_id        CHAR(36) NULL,
    causer_type       VARCHAR(255) NULL,          -- nullableUuidMorphs('causer')
    causer_id         CHAR(36) NULL,
    properties        JSON NULL,
    attribute_changes JSON NULL,
    batch_uuid        CHAR(36) NULL,
    event             VARCHAR(255) NULL,
    created_at        TIMESTAMP NULL,
    updated_at        TIMESTAMP NULL
);

-- stored_events, owner: 2023_10_30_103350
CREATE TABLE stored_events (
    id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    aggregate_uuid    CHAR(36) NULL,              -- INDEX
    aggregate_version BIGINT UNSIGNED NULL,
    event_version     TINYINT UNSIGNED NOT NULL DEFAULT 1,
    event_class       VARCHAR(255) NOT NULL,      -- INDEX
    event_properties  JSONB NOT NULL,
    meta_data         JSONB NOT NULL,
    created_at        TIMESTAMP NOT NULL,
    UNIQUE (aggregate_uuid, aggregate_version)
);

-- snapshots, owner: 2023_10_31_103350
CREATE TABLE snapshots (
    id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    aggregate_uuid    CHAR(36) NOT NULL,          -- INDEX
    aggregate_version INT UNSIGNED NOT NULL,
    state             JSONB NOT NULL
);
```

> **Nota di correzione.** L'alias deprecato pubblicava un DDL diverso e mai
> esistito: tabella `activity_log` con `subject_id`/`causer_id` `BIGINT` (sono
> UUID da `2026_02_13_171410_fix_causer_id_to_uuid`, consolidata
> nell'owner), senza `attribute_changes`, `batch_uuid` ed `event`; e tabelle
> `stored_events (event_name, aggregate_id, aggregate_type, event_data)` e
> `snapshots (aggregate_id, aggregate_type, version, data)`. I nomi veri sono
> quelli di Spatie Event Sourcing: `event_class`, `event_properties`,
> `aggregate_uuid`, `aggregate_version`, `state`.

## Flussi di dati (verificati sul codice, 2026-12-03)

1. **Audit (percorso reale):** le Action degli altri moduli chiamano il helper `activity()` di Spatie
   (es. `Ptv/app/Actions/Scheda/LogEmailSentAction.php:45`, `User/app/Actions/Activity/LogRegistrationAction.php:21`);
   solo 2 file fuori da Activity usano il trait `LogsActivity`. Risultato: riga in `activity_log`
   (connessione `activity`) con `properties`/`attribute_changes`.
   Nessun modulo chiama `Adapters\ActivityLogger` o `LogModel*Action` (`rg` fuori da `tests`/`docs`).
2. **Login/logout:** `EventServiceProvider` collega `Login` → `LoginListener` (**vuoto**: `handle()` senza corpo, `app/Listeners/LoginListener.php:12`)
   e `Logout` → `LogoutListener` (registra guard, IP, user agent). Il login e' tracciato dal modulo User.
   Il provider ha anche `$shouldDiscoverEvents = true`.
3. **Event sourcing:** `StoredEvent` e `Snapshot` (Spatie Event Sourcing) con Resource di sola gestione.
   Il ciclo completo *evento di dominio → stored_events → snapshot → proiezione → query* e' quello
   del pacchetto Spatie: il modulo persiste e consulta, ma **non definisce proiettori propri**
   (nessun `Projector` in `app/`), quindi non c'e' un passo "aggiornamento read model" interno al modulo.
4. **Log viewer:** `LogViewer::canAccess` → `AuthorizeLogAccessAction` (`super-admin` o `log.viewAny`) →
   catena `Resolve*` → `ListLogFiles` → `BuildLogFileTree` → `ReadLogTail` → `Parse`/`Filter` → stato UI.
5. **Restore da attivita':** `ListLogActivities::restoreActivity` (riga 153) → `canRestoreActivity()`
   → gate `canRestore` della Resource → `RestoreActivityAction::execute($record, $oldProperties)`,
   che fa `Assert::notEmpty($oldProperties)` e poi `update($oldProperties)` sul record corrente.
6. **Configurazione:** `SettingPage` salva le impostazioni del tenant →
   `ApplyActivityConfigAction` (chiamata in `ActivityServiceProvider::boot()`) le riversa
   nella config del pacchetto `activitylog`.

## Autorizzazione

Policy per permesso (`activity.*`, `snapshot.*`, `stored_event.*`) su
`UserBasePolicy`:

```php
class ActivityPolicy extends UserBasePolicy   // app/Models/Policies/ActivityPolicy.php:10
{
    public function viewAny(UserContract $user): bool { /* permesso activity.view-any */ }
    // view, create, update, delete, restore, forceDelete
}
```

`ActivityBasePolicy` e' una classe **astratta** con un `before()` che bypassa per
`super-admin` e per il ruolo che apre il pannello del modulo (`activity::admin`,
ADR Xot *module-admin-role-policy-bypass*). Nessuna policy del modulo la estende —
`ActivityPolicy`, `SnapshotPolicy` e `StoredEventPolicy` estendono tutte
`UserBasePolicy`; le uniche sottoclassi vivono nei test
(`tests/Unit/ActivityBasePolicyTest.php:37`, classe anonima). Vedi
[audit P2](../stories/0008-activity-audit.md#p2--debito).

L'accesso al log viewer e' deciso da `AuthorizeLogAccessAction`: `super-admin`
oppure permesso `log.viewAny`.

## Pattern utilizzati

- **Action invece di Service** (0 Services), quasi tutte `QueueableAction` di Spatie.
- **CQRS "leggero"**: la scrittura passa dalle Action di radice, la lettura da `app/Actions/Query` — senza command bus ne' read model separati.
- **Event sourcing** delegato a `spatie/laravel-event-sourcing` (`StoredEvent`, `Snapshot`, trait `HasEvents`/`HasSnapshots`).
- **Autorizzazione per policy e permesso**, con bypass di ruolo documentato.
- **Resource con `Schemas/` e `Tables/` separati**, base `XotBase*`; mai estendere Filament direttamente.
- **DTO `spatie/laravel-data`** per tutto lo stato del log viewer.
- **Array una chiave per riga.**
- **Livewire**: la regola di progetto preferisce i Widget Filament a Livewire, ma `ListLogActivities` usa `Livewire\WithPagination` (`app/Filament/Pages/ListLogActivities.php:20,45`) perche' la paginazione dello storico e' custom.
- **Repository pattern: non usato.** L'alias deprecato mostrava una
  `ActivityRepositoryInterface` con `find()`/`findBySubject()`/`paginate()`: non
  esiste e non e' mai esistita nel modulo. L'equivalente sono le sei Action di
  `app/Actions/Query`.

## Integrazioni

| Componente | Punto di contatto | Scopo |
|---|---|---|
| Xot | `XotBaseServiceProvider`, `XotBaseMigration`, `XotBase*` Filament, `UserContract`, `HasXotFactory` | base del modulo |
| User | `UserBasePolicy`, tracciamento del login | identita e permessi |
| Cms | `FolioVoltServiceProvider` | mount Folio delle pagine (non fatto qui) |
| Filament | tre Resource + quattro Pages | UI di amministrazione |
| spatie/laravel-activitylog | dipendenza in `composer.json` | motore dell'audit log |
| spatie/laravel-event-sourcing | dipendenza in `composer.json` | motore di event sourcing |
| spatie/laravel-data | DTO in `app/Datas` | stato tipizzato del log viewer |
| spatie/queueable-action | trait `QueueableAction` | Action eseguibili in coda |

## Performance

1. **Indici reali:** `log_name` su `activity_log`, piu gli indici compositi creati
   da `nullableUuidMorphs` su `subject_type`/`subject_id` e
   `causer_type`/`causer_id`; su `stored_events` indici su `event_class` e
   `aggregate_uuid` e un `UNIQUE (aggregate_uuid, aggregate_version)`; su
   `snapshots` indice su `aggregate_uuid`.
2. **Cache delle statistiche:** `GetActivityStatisticsAction` usa
   `Cache::remember('activity.statistics.<utente|global>', 5 minuti, ...)`
   (`app/Actions/Query/GetActivityStatisticsAction.php:41`). Il driver e' quello
   configurato dall'applicazione; il modulo non impone Redis.
3. **Paginazione:** `CanPaginate` offre anche `cursorPaginate()`
   (`PaginationMode::Cursor`), utile sui registri grandi, ma il default dello
   storico e' la paginazione classica.
4. **Retention:** `ActivityMaintenanceAction::execute(int $days = 90)` **cancella**
   le attivita' piu vecchie di `$days`, a blocchi di 1000 via `chunkById`, e
   logga il conteggio. Non le archivia.

> **Nota di correzione.** L'alias deprecato annunciava *"Archiving: old events
> archived to separate table"*. Non esiste nessuna tabella di archivio: il dato
> viene eliminato (`app/Actions/ActivityMaintenanceAction.php:36-40`). Se la
> conservazione a lungo termine e' un requisito, oggi non e' soddisfatta — e'
> una voce di roadmap, non una funzione presente.

## Direzioni di scaling e punti di estensione (previsti, non implementati)

Dall'alias deprecato, conservati come intenzione architetturale:

- **Scaling orizzontale:** read replica per il lato query.
- **Scaling verticale:** revisione degli indici nelle finestre di scrittura intensa.
- **Event sourcing** come abilitatore di query temporali e replay.
- **Estensione:** listener propri via service container, proiettori nuovi per
  viste specializzate, middleware di logging sulle rotte, sottoclassi degli
  eventi base.

Nessuno di questi punti ha oggi un corrispettivo nel codice del modulo: la
directory `app/Http/Middleware` e' vuota e non ci sono proiettori.

## Test (`tests/`, 147 file PHP, 104 `*Test.php`)

Alto numero ma qualita da verificare: file senza casi, punti di skip, 0
`Livewire::test`
([audit](../stories/0008-activity-audit.md#p1-4--test-svuotati-e-saltati)).

Comando (vedi `laravel/AGENTS.md`):

```bash
cd laravel
vendor/bin/pest --test-directory=Modules/Activity/tests Modules/Activity/tests
./vendor/bin/phpstan analyse Modules/Activity --memory-limit=-1
```

PHPStan gira a `level: max` sulla configurazione del progetto: i riferimenti a
"Level 9" nella documentazione storica del modulo sono superati.

## Da leggere

- [module-boundary.md](./architecture/module-boundary.md) — confini del modulo.
- [module-map.md](./architecture/module-map.md) — mappa file -> responsabilita, una riga per file.
- [brainstorming.md](./brainstorming.md) — decisioni prese e problemi aperti.
- [README.md](./README.md) — scopo, kit BMAD e quick start del modulo.
- [audits/0008-activity-audit.md](../stories/0008-activity-audit.md) — SSoT dei finding.
- [queueable-action-execute-entrypoint.md](../wiki/concepts/queueable-action-execute-entrypoint.md) — mappa Actions e contratto di `execute()`.
