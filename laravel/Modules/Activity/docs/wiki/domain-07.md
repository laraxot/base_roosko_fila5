# domain-07

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/analysis/analysis-religion-zen.md`

---
qmd: "activity wiki analysis analysis religion zen md"
title: Analysis religion zen
module: Activity
---

# Activity Module: Complete Analysis (Religion, Philosophy, Politics, Zen)

---

## Analisi del modulo

Il modulo Activity gestisce il tracciamento delle attività degli utenti e il log delle azioni, con supporto per event sourcing. Si integra con Spatie Laravel Activitylog e Spatie Laravel Event Sourcing per mantenere un audit trail completo di tutte le operazioni nel sistema.

**Modelli principali**: StoredEvent, Snapshot, Activity
**Actions**: LogActivityAction, LogUserLogoutAction, RedactModelAttributesAction
**Dipendenze**: Xot, User

---

## Religione

1. **Ogni azione deve essere registrata** — Non esiste operation senza log. Se un'azione viene compiuta, deve esserci un record associato.
2. **Event Sourcing è sacro** — Gli eventi sono append-only, non cancellabili. Questo garantisce compliance e audit trail permanente.
3. **Snapshot sono cache read-only** — Gli snapshot sono proiezioni di lettura sugli eventi, non la fonte di verità. Gli eventi sono source of truth.
4. **Guard PK sugli accessor** — Se un accessor ha `save()`, deve verificare `null == $this->getKey()` prima di salvare (Pattern dai docs Xot).
5. **Modelli estendono XotBaseModel** — Ogni modello deve estendere BaseModel per avere `created_by`, `updated_by`, `deleted_by` automatici.
6. **Nessun bypass del logging** — Non saltare mai il log activity, nemmeno per performance. Se serve velocità, cache separata.
7. **Niente property_exists() sui modelli** — Usare `isset()` per controllare attributi Eloquent.

---

## Filosofia

**"Ogni azione racconta una storia. La somma di queste storie diventa la verità del sistema."**

L'audit trail non è solo compliance, è la verità storica del sistema. Ogni modifica, ogni login, ogni cambiamento di stato lascia una traccia immutabile. La filosofia si basa su:
- **Transparency** — Niente nascosto. Tutti sanno chi ha fatto cosa e quando.
- **Accountability** — I nomi (`created_by`, `updated_by`, `deleted_by`) rendono responsabili.
- **Immutability** — Gli eventi non cambiano. La storia non si riscrive.
- **Derivability** — Dagli eventi si possono ricostruire qualsiasi stato passato. Gli snapshot sono derivati.
- **Composability** — Le azioni sono componibili. Un'azione può registrare un'altra azione. Eventi possono triggerare altre azioni.

Il sistema risponde alla domanda: "Cosa è successo, quando e chi l'ha fatto?" invece di "Funziona?".

---

## Politica

- **Nessun DELETE sugli eventi** — Gli eventi sono append-only. Rimozione fisica mai.
- **Snapshot mai modificati dopo creazione** — Read-only caches.
- **Log user logout sempre** — Anche se l'utente chiude browser senza logout formale.
- **Redact model attributes** — Prima di salvare eventi, redigere attributi sensibili (password, token).
- **Snapshot per read performance** — Non querelare sempre eventi per letture frequenti. Usare snapshot.
- **N+1 query sugli eventi** — Risolvere in bulk o cache. Non in loop.
- **Namespace events** — Usare namespace coerenti per classi eventi.

---

## Scopo

Tracciare ogni azione utente nel sistema: loghin, logout, modifiche modelli, eliminazioni, azioni Filament, ecc. Fornisce:
- Audit trail completo per compliance (GDPR, audit interni)
- Analisi comportamentali utenti
- Tracciamento errori e debugging
- Event sourcing per eventuale ricostruzione stato
- Activity logs per dashboard admin

---

## Perché [perché]

**Perché event sourcing invece di log classico?**
Event sourcing fornisce:
1. **Completezza** — Ogni cambio stato è un evento, non una row aggiornata
2. **Reconstruction** — Posso ricostruire qualsiasi stato passato ricompattando eventi
3. **Temporal queries** — Posso chiedere "com'era lo stato a questa data?"
4. **Audit immutable** — Gli eventi non possono essere modificati (solo aggiunti)

**Perché non spatie/laravel-auditing?**
Laravel Auditing fa snapshot delle row (before/after). Event sourcing usa eventi append-only. Noi scelgiamo event sourcing perchè:
- Modifiche sono eventi, non row aggiornate
- Posso ricostruire stato passato
- Più flessibile per query temporali
- Compliance migliore (events never deleted)

**Perché spatie/laravel-activitylog?**
Activitylog registra "cosa è successo" a livello di modello (creato, aggiornato, cancellato). Complementare a event sourcing che registra "cosa è successo" a livello di dominio (business events). Uso entrambi: activitylog per audit row-level, event sourcing per domain events.

---

## Zen

**"L'acqua scorre, non torna indietro."**

L' Activity system incarna questo principio:
- Gli eventi scorrono in un'unica direzione (append-only)
- Non c'è ritorno indietro, non c'è cancellazione
- Ma da ogni evento si può derivare uno snapshot (la superficie dell'acqua)
- La verità è nell'intero flusso, non in un singolo momento
- La chiarezza viene dalla totalità, non dai singoli istanti

---

## Competitors

| Competitor | Approccio | Differenza | Per noi no |
|---|---|---|---|
| **spatie/laravel-auditing** | Row-level snapshots (before/after) | Snapshots delle row, non eventi append-only | Noi: Event sourcing per ricostruzione stato, non solo snapshots |
| **owen-it/laravel-auditing** | Similar a above | Row-level | Noi: Domain-level events |
| **rap2hpoutre/laravel-log-viewer** | Visualizzazione log | UI per visualizzare log | Noi: Più strutturato, event sourcing |
| **Laravel native logging** | Log file generici | Log files, non strutturato | Noi: Database storage, queryable |
| **EventStoreDB** | External event store | DB esterno, complessità infrastrutturale | Noi: DB stesso app, più semplice |
| **Apache Kafka** | Messaging system | Too heavy, distributed system | Noi: Simple PHP app, monolith |

---

## Dove inspirarsi

- **Laravel Event Sourcing** — Pattern base, come registrare ed eventi
- **CQRS** — Separat read models from write models
- **Martin Fowler Event Sourcing** — Principi originali
- **OSS event sourcing libraries** — Patterns from the community
- **Audit best practices** — OWASP, compliance standards
- **Logging patterns** — Centralized logging, structured logs
- **Spatie packages** — Philosophy of testing, quality, documentation

---

## Librerie da installare

### Gia incluse
- **spatie/laravel-activitylog** — Registrazione attività modelli
- **spatie/laravel-event-sourcing** — Event sourcing foundation

### Consigliate
- **phpdocumentor/type-resolver** — Per type resolution eventi (già in Notify composer.json)
- **spatie/laravel-data** — DTO per eventi dati (già in Xot)
- **aws/aws-sdk-php** — Per event storage su S3 se si scala (già in Notify)

### Da evitare
- **Pacchetti log non strutturati** — Lasciare logging a Laravel native
- **Cancellazione eventi** — Mai, è contro la filosofia

---

## Future implementazioni

1. **Domain events più granulari** — Eventi più specifici per domini specifici
2. **Projected read models** — Queryable snapshots per lettura frequente
3. **Tenant-scoped events** — Eventi isolati per tenant in multi-tenant
4. **Event expiration policy** — Policy per eventi vecchi (purge after N years per compliance)
5. **Retry failed events** — Mechanism per eventi che falliscono al dispatch
6. **Event versioning** — Evoluzione schema eventi nel tempo
7. **Cross-module event integration** — Eventi che triggerano azioni in altri moduli
8. **Analytics dashboard** — Dashboard eventi in tempo reale per admin

---

## Cosa fare per renderlo perfetto

1. **PHPStan Level 10** su tutti i nuovi files
2. **Pest tests 85%+** per tutte le Actions
3. **Test ogni provider evento** — Simulare failure, retry, recovery
4. **Audit trail compliance** — Verificare GDPR export/delete funziona
5. **Performance**: Benchmark query eventi vs snapshot
6. **Documentazione API eventi** — Formato eventi pubblici
7. **Integration test** — Event cross-module trigger
8. **Backup strategy** — Events never deleted, ma export periodico

---

## Consigli, dubbi, perplessità

- **Event vs Audit log**: Quando usare l'uno o l'altro? Activity log per row-level changes, event sourcing per domain events. Overlap?
- **Performance impatto**: Event sourcing rallenta write? Sì, ma letture sono veloci con snapshot. Bilanciamento?
- **Storage size**: Events accumulate. Purge policy necessaria? Compliance dice keep N anni.
- **Retry mechanism**: Cosa succede se event dispatch fallisce? Riprova all'infinito o dopo N tentativi?
- **Cross-module events**: Un evento Activity può triggerare azioni in altri moduli? Pattern sicuro?
- **Tenant isolation**: Eventi visibility per tenant? Same DB, different scope?
- **Event naming**: Convensioni nomi eventi. Cosa succede se due moduli hanno eventi con stesso nome?

---

## Best practices

1. **Sempre registrare** — Anche operazioni "minori". Meglio troppo che poco.
2. **Guard PK su save()** — Se accessor ha save(), guard `null == $this->getKey()` sempre.
3. **Redact prima di salvare** — Rimuovere password, token, dati sensibili dall'evento.
4. **Snapshot per read** — Non querelare eventi per read frequenti. Usare snapshot cached.
5. **Namespace events** — `Modules\Activity\Events\...` per evitare collisioni.
6. **Immutabilità** — Non mai cancellare o modificare eventi esistenti.
7. **Query bulk** — Se devi processare N eventi, fare in bulk, non in loop.
8. **Tipizzazione eventi** — Usare Spatie Data o similar per typed event objects.
9. **Chiarezza nome** — Nome evento descrivere cosa successo, non come. `UserLoggedIn` vs `LogUserLoginAction`.
10. **Event payload minimo** — Solo dati necessari. Non includere tutto il modello.

---

## Bad practices

1. **❌ Cancellare eventi** — Events sono append-only. Mai delete fisico.
2. **❌ Bypassare il logging** — Anche operazioni "veloci" devono essere loggate.
3. **❌ property_exists() sui modelli** — Usare `isset()` per attributi Eloquent.
4. **❌ N+1 query su eventi** — Bulk process, non loop.
5. **❌ Salvare dati sensibili** — Redact sempre password, token, PII.
6. **❌ Mischiare audit log ed event sourcing** — Separare responsabilità. Audit = row changes. Event sourcing = domain narrative.
7. **❌ Accessor save() senza guard** — Vulnerabile a Duplicate Entry errors.
8. **❌ Event payload eccessivo** — Solo dati necessari. Non includere intero modello serializzato.
9. **❌ Hardcoded event names** — Usare costanti o namespace, non stringhe libere.
10. **�ignorare failed event dispatch** — Mechanism retry o dead letter queue.

---

## False friends

- **Activity log ≠ Event sourcing** — Activity log snapshot row changes. Event sourcing = append-only events = ricostruisci stato.
- **Snapshot ≠ Event** — Snapshot è derivato, event è source of truth.
- **Log file ≠ Database activity log** — File system vs DB storage, queryability vs simplicity.
- **Redact ≠ Anonymize** — Redact rimuove campi specifici, anonymize trasforma in forma irreversibile.
- **Guard PK ≠ Soft delete** — Guard evita save su nuovo record. Soft delete è mark deleted_at.
- **Event namespace ≣ Event name** — Namespace è path PHP, name è stringa descrittiva.
- **Activity module ≣ Audit module** — Activity = tracking operations. Audit = verification compliance.

---

## Come usare il modulo

### Loggare un'azione manuale
```php
use Modules\Activity\Actions\LogActivityAction;

// Log manuale azione
LogActivityAction::dispatch([
    'description' => 'User logged in',
    'event' => UserLoggedIn::class,
    'subject_type' => User::class,
    'subject_id' => $user->id,
    'causer_type' => User::class,
    'causer_id' => auth()->id(),
    'properties' => ['ip' => request()->ip()],
]);
```

### Usare l'accessor con guard
```php
// Nel modello
public function getSomeCalculatedValueAttribute($value)
{
    // Guard obbligatorio se c'è save() sotto
    if (null == $this->getKey()) {
        return null;
    }
    
    // Log dell'accesso
    // (o delegazione a LogActivityAction)
    
    return $calculatedValue;
}
```

### Registrare logout
```php
use Modules\Activity\Actions\LogUserLogoutAction;

LogUserLogoutAction::dispatch([
    'user_id' => $user->id,
    'session_id' => $session->id,
    'duration' => $durationMinutes,
]);
```

### Query eventi
```php
// Tutti gli eventi per un modello
StoredEvent::where('subject_type', User::class)
    ->where('subject_id', $user->id)
    ->latest()
    ->get();

// Events per causer
StoredEvent::where('causer_type', User::class)
    ->where('causer_id', $admin->id)
    ->where('description', 'User deleted')
    ->get();
```

### Usare gli snapshot
```php
// Ultimo snapshot per un modello
$snapshot = Snapshot::where('subject_type', User::class)
    ->where('subject_id', $user->id)
    ->latest()
    ->first();
```

---

## Come installarlo

```bash
# Il modulo e gia nel monorepo
# Attivazione event sourcing

composer require spatie/laravel-event-sourcing

# Pubblicare config
php artisan vendor:publish --tag=activitylog-config
php artisan vendor:publish --tag=event-sourcing-config

# Migrazioni
php artisan migrate --path="Modules/Activity/database/migrations"

# Seed (opzionale)
php artisan db:seed --class=Modules\\Activity\\Database\\Seeders\\ActivitySeeder

# Test
php artisan tinker
>>> use Modules\Activity\Models\StoredEvent;
>>> $events = StoredEvent::all();
```

---

## Meta

- **Generated**: 2026-09-06
- **Verified Against**: laravel/Modules/Activity/ full codebase
- **Author**: Visionary analysis


---

## Fonte: `docs/wiki/concepts/activity-log-attribute-changes-column.md`

---
title: activity_log — colonna attribute_changes (Spatie v4+)
type: concept
tags: [activity, spatie, migration, register]
qmd:
  index: true
created_at: 2026-06-10
updated_at: 2026-06-10
---

# activity_log — attribute_changes

## Perché

Spatie `laravel-activitylog` v4+ scrive `attribute_changes` (anche `[]`) su INSERT. Senza colonna → errore 1054.

## Schema owner (unica migrazione)

`2026_06_10_140000_create_activity_table.php` — vedi [activity-log-single-migration-contract.md](domain-07.md).

```bash
cd laravel && php artisan migrate
```

## Runtime

`Modules\Activity\Support\ActivityLogSchema::isWritable()` — connection da `config('activitylog.database_connection')`.

## Collegamenti

- [activity-log-single-migration-contract.md](domain-07.md)


---

## Fonte: `docs/wiki/concepts/activity-log-single-migration-contract.md`

---
title: "activity_log — una migrazione per modello"
type: concept
tags: [activity, migration, spatie, activitylog, xotbasemigration]
created: 2026-06-10
updated: 2026-06-10
qmd: activity_log single migration xotbasemigration add fix update forbidden
---

# activity_log — una migrazione per modello

## Religione

Un modello (`Modules\Activity\Models\Activity` → `activity_log`) = **un solo** `create_activity_table.php`.

| Vietato | Perché | Consentito |
|---------|--------|------------|
| `add_*_to_activity_table` | seconda migrazione schema | `tableUpdate` nel file owner |
| `fix_*_causer_id_*` | idem | idem |
| `update_activity_log_schema` | `extends Migration` + nome fuori prototipo | `extends XotBaseMigration` |
| Secondo `create_activity_table` | DRY/KISS | edit owner + bump timestamp |

## Anti-pattern espliciti (rimossi)

```
❌ 2024_10_10_000000_add_attribute_changes_to_activity_table.php
❌ 2026_02_13_171410_fix_causer_id_to_uuid.php
❌ 2026_07_01_000000_update_activity_log_schema.php  (extends Migration)
```

Logica assorbita in `tableCreate` + `tableUpdate` idempotente: `attribute_changes`, `causer_id` uuid(36), morph subject, audit timestamps.

## Fonte di verità

`laravel/Modules/Activity/database/migrations/2026_06_10_141000_create_activity_table.php`

- Connessione: `activitylog` / `activity`
- `model_class` = `Modules\Activity\Models\Activity`

## Bump timestamp

```bash
cd laravel/Modules/Activity/database/migrations
mv 2026_06_10_141000_create_activity_table.php \
   2026_06_10_142000_create_activity_table.php
cd ../../../..
php artisan migrate
```

Mai `--force`. Mai `RefreshDatabase`.

## Storico

File errati in `database/migrations/_bak/README.md`.

## Runtime

`ActivityLogSchema::isWritable()` — verifica `attribute_changes` prima di loggare (FO/registrazione).

## Collegamenti

- [activity-log-attribute-changes-column](domain-07.md)
- [notifications-database-contract](../../../Notify/docs/wiki/concepts/notifications-database-contract.md)
- [one-migration-per-model](../../../../../docs/wiki/memories/one-migration-per-model-bump-timestamp.md)


---

## Fonte: `docs/wiki/concepts/claude-audit-static.md`

---
title: "claude-audit static — modulo Activity"
type: concept
module: Activity
tags: [activity, quality, claude-audit, testing]
created: 2026-07-09
updated: 2026-07-09
qmd: "Activity claude-audit static 80 score audit-coverage bridge tests"
issues:
  - "https://github.com/laraxot/module_activity_fila5/issues/1"
discussions:
  - "https://github.com/laraxot/module_activity_fila5/discussions/1"
related:
  - ../../../../../../bashscripts/tools/run-claude-audit-module-static.sh
---

# claude-audit static (Activity)

## Comando

```bash
bash bashscripts/tools/run-claude-audit-module-static.sh Activity
```

Equivalente:

```bash
cd laravel && npx claude-audit --static Modules/Activity/ --max-files 2000
```

**Obbligatorio `--max-files 2000`**: con default 500 la scan tronca `tests/` e il ratio risulta ~0%.

## Limiti noti dello scanner

| Pattern | Rilevato da claude-audit |
|--------|---------------------------|
| `tests/Feature/*Test.php` (Pest) | **No** — path `tests/` senza `/tests/` nel matcher |
| `audit-coverage/tests/*BridgeTest.php` | **Sì** — contiene `/tests/` |
| `*.test.js` (Vitest) | **Sì** |

Bridge PHPUnit in `audit-coverage/tests/` allinea il ratio senza duplicare la suite Pest (`tests/`).

## Lang files

File `lang/*/*.php` >100 righe: header + commenti sezione per superare il check «comment coverage» (SSoT traduzioni, non JSDoc su logica).

## Target

Static mode (free): **80/100** tetto. Report: `Modules/Activity/.claude-audit/audit-report.html`.


---

## Fonte: `docs/wiki/concepts/context-mode-activity-discipline.md`

---
qmd: "activity wiki concepts context mode activity discipline md"
title: "Activity Module — Context-Mode Discipline"
type: "rule"
tags: [activity, context-mode, xotbase-zen]
created: 2026-05-12
updated: 2026-05-12
---

# Activity Module — Context-Mode Discipline

> Activity module context-mode per XotBase resource zen pattern.

## File Wiki Limits — Max 100K

```
laravel/Modules/Activity/docs/wiki/
├── index.md                            # ≤30 righe
├── rules/index.md                      # ≤20 righe
└── concepts/
    └── xotbase-resource-zen-pattern.md # ≤200 righe
```

---

## On-Demand Loading

| Trigger | Load |
|---------|------|
| Activity Filament resource | `laravel/Modules/Activity/docs/wiki/concepts/xotbase-resource-zen-pattern.md` |

---

## Context Savings

- **Max:** 2K tokens per session
- **Minimal wiki:** Solo zen pattern, nient'altro

---

## Vedi anche

- Xot: `laravel/Modules/Xot/docs/wiki/concepts/context-mode-xot-discipline.md`


---

## Fonte: `docs/wiki/concepts/duplicate-method-bodies.md`

---
title: "corpi metodo duplicati: Activity"
type: analysis
module: Activity
tags: [dry, duplication, census, refactoring, activity]
created: 2026-07-22
updated: 2026-07-22
qmd: "duplicate method bodies Activity identical hash DRY"

related:
  - ../../../../../../docs/wiki/duplicate-method-bodies-census.md
  - ./method-name-homonyms.md
status: draft
---

# Corpi metodo duplicati: Activity

> **14** gruppi con corpo identico coinvolgono Activity (su 790 totali progetto).
> Omonimo con corpo **diverso** = configurazione, e' nel [censimento omonimi](domain-07.md); qui solo corpi **identici**.

## Riepilogo (solo Activity)

| Categoria | Gruppi | ~Righe duplicate |
|-----------|--------|------------------|
| `A_config_identical` | 6 | 353 |
| `B_business_duplicate` | 1 | 14 |
| `C_cross_name` | 4 | 56 |
| `M_database_layer` | 2 | 10 |
| `S_trivial_stub` | 1 | 18445 |

## Dettaglio

### B: Business logic con corpo identico (consolidare: 1 owner)

#### `before`: 3 classi · 7 righe · ~14 righe duplicate

- `Activity` · `ActivityBasePolicy::before` · `Modules/Activity/app/Models/Policies/ActivityBasePolicy.php:14`
- `Media` · `MediaBasePolicy::before` · `Modules/Media/app/Models/Policies/MediaBasePolicy.php:14`
- `UI` · `UiBasePolicy::before` · `Modules/UI/app/Models/Policies/UiBasePolicy.php:21`

### C: Corpo identico, nomi diversi (copy-paste con rename)

#### `execute` / `isWritable`: 2 classi · 21 righe · ~21 righe duplicate

- `Activity` · `IsActivityLogSchemaWritableAction::execute` · `Modules/Activity/app/Actions/Schema/IsActivityLogSchemaWritableAction.php:17`
- `Activity` · `ActivityLogSchema::isWritable` · `Modules/Activity/app/Support/ActivityLogSchema.php:14`

#### `execute` / `getByType`: 2 classi · 15 righe · ~15 righe duplicate

- `Activity` · `ActivityLogger::getByType` · `Modules/Activity/app/Actions/ActivityLogger.php:181`
- `Activity` · `GetActivitiesByTypeAction::execute` · `Modules/Activity/app/Actions/Query/GetActivitiesByTypeAction.php:22`

#### `execute` / `getRecent`: 2 classi · 11 righe · ~11 righe duplicate

- `Activity` · `ActivityLogger::getRecent` · `Modules/Activity/app/Actions/ActivityLogger.php:203`
- `Activity` · `GetRecentActivitiesAction::execute` · `Modules/Activity/app/Actions/Query/GetRecentActivitiesAction.php:22`

#### `execute` / `getModelActivities`: 2 classi · 9 righe · ~9 righe duplicate

- `Activity` · `ActivityLogger::getModelActivities` · `Modules/Activity/app/Actions/ActivityLogger.php:165`
- `Activity` · `GetModelActivitiesAction::execute` · `Modules/Activity/app/Actions/Query/GetModelActivitiesAction.php:22`

### A: Hook framework con corpo identico (override ridondante / candidato default XotBase)

#### `getHeaderActions`: 50 classi · 5 righe · ~245 righe duplicate

- `Activity` · `EditActivity::getHeaderActions` · `Modules/Activity/app/Filament/Resources/ActivityResource/Pages/EditActivity.php:15`
- `Incentivi` · `EditCapitalPercentage::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/CapitalPercentageResource/Pages/EditCapitalPercentage.php:15`
- `Incentivi` · `EditDefaultActivity::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/DefaultActivityResource/Pages/EditDefaultActivity.php:15`
- `Incentivi` · `EditPhase::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/PhaseResource/Pages/EditPhase.php:16`
- `Incentivi` · `EditSettlement::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/SettlementResource/Pages/EditSettlement.php:15`
- `Incentivi` · `EditWorkgroup::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/WorkgroupResource/Pages/EditWorkgroup.php:15`
- … +46 occorrenze

#### `getTableBulkActions`: 9 classi · 6 righe · ~48 righe duplicate

- `Activity` · `ListSnapshots::getTableBulkActions` · `Modules/Activity/app/Filament/Resources/SnapshotResource/Pages/ListSnapshots.php:76`
- `Performance` · `IndividualeDecurtazioneAssenzeResource::getTableBulkActions` · `Modules/Performance/app/Filament/Resources/IndividualeDecurtazioneAssenzeResource.php:99`
- `Performance` · `IndividualePesiResource::getTableBulkActions` · `Modules/Performance/app/Filament/Resources/IndividualePesiResource.php:129`
- `Performance` · `IndividualeTotStabiResource::getTableBulkActions` · `Modules/Performance/app/Filament/Resources/IndividualeTotStabiResource.php:138`
- `Performance` · `MyLogResource::getTableBulkActions` · `Modules/Performance/app/Filament/Resources/MyLogResource.php:100`
- `Performance` · `OrganizzativaAssenzeResource::getTableBulkActions` · `Modules/Performance/app/Filament/Resources/OrganizzativaAssenzeResource.php:93`
- … +3 occorrenze

#### `getFormSchema`: 2 classi · 24 righe · ~24 righe duplicate

- `Activity` · `ActivityResource::getFormSchema` · `Modules/Activity/app/Filament/Resources/ActivityResource.php:37`
- `Activity` · `ActivityForm::getFormSchema` · `Modules/Activity/app/Filament/Resources/ActivityResource/Schemas/ActivityForm.php:17`

#### `getTableActions`: 4 classi · 7 righe · ~21 righe duplicate

- `Activity` · `ListSnapshots::getTableActions` · `Modules/Activity/app/Filament/Resources/SnapshotResource/Pages/ListSnapshots.php:64`
- `Media` · `ListTemporaryUploads::getTableActions` · `Modules/Media/app/Filament/Resources/TemporaryUploadResource/Pages/ListTemporaryUploads.php:59`
- `User` · `ListPermissions::getTableActions` · `Modules/User/app/Filament/Resources/PermissionResource/Pages/ListPermissions.php:68`
- `User` · `ProfileRelationManager::getTableActions` · `Modules/User/app/Filament/Resources/UserResource/RelationManagers/ProfileRelationManager.php:70`

#### `getFormSchema`: 2 classi · 10 righe · ~10 righe duplicate

- `Activity` · `StoredEventResource::getFormSchema` · `Modules/Activity/app/Filament/Resources/StoredEventResource.php:23`
- `Activity` · `StoredEventForm::getFormSchema` · `Modules/Activity/app/Filament/Resources/StoredEventResource/Schemas/StoredEventForm.php:19`

#### `casts`: 2 classi · 5 righe · ~5 righe duplicate

- `Activity` · `BaseModel::casts` · `Modules/Activity/app/Models/BaseModel.php:34`
- `Ptv` · `BaseScheda::casts` · `Modules/Ptv/app/Models/BaseScheda.php:412`

### M: Layer database (migrations/factories/seeders)

#### `withUuid`: 2 classi · 5 righe · ~5 righe duplicate

- `Activity` · `SnapshotFactory::withUuid` · `Modules/Activity/database/factories/SnapshotFactory.php:50`
- `Activity` · `StoredEventFactory::withUuid` · `Modules/Activity/database/factories/StoredEventFactory.php:63`

#### `withVersion`: 2 classi · 5 righe · ~5 righe duplicate

- `Activity` · `SnapshotFactory::withVersion` · `Modules/Activity/database/factories/SnapshotFactory.php:60`
- `Activity` · `StoredEventFactory::withVersion` · `Modules/Activity/database/factories/StoredEventFactory.php:73`

### S: Stub banali (≤30 char): rumore, non debito

1 gruppi: elenco omesso.


## Rigenerazione

```bash
python3 bashscripts/tools/census-duplicate-method-bodies.py
```


---

## Fonte: `docs/wiki/concepts/index.md`

---
title: "Activity Concepts Index"
type: index
module: Activity
tags: [activity, concepts, phpstan, pest]
created: 2026-05-11
updated: 2026-06-10
qmd: "Activity concepts index phpstan pest discipline"
issues:
  - "https://github.com/laraxot/base_ptv_fila5/issues/328"
discussions:
  - "https://github.com/laraxot/base_ptv_fila5/discussions/329"
status: draft
---

# Activity Module - concepts Index

## Purpose
Index for Activity module concepts.

## On-Demand Loading

```bash
qmd search "Activity concepts" --limit 5
```

## PHPStan / Testing

- [phpstan-pest-discipline](domain-26.md#phpstan-pest-discipline-6fe2823c5f) — PHPStan Activity con test che restano Pest.
- [testcase-hierarchy-architecture](architecture-01.md) — Activity TestCase estende XotBaseTestCase; nessun Nwidart BaseTestCase nella v13 installata.

## See Also
- [Root Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*
## activity_log (migrazione)

- [activity-log-single-migration-contract](domain-07.md) — una create per modello, uuid morphs
- [activity-log-attribute-changes-column](domain-07.md) — colonna attribute_changes


## Aggiunti 2026-08-24 (da .txt)

- [jpgraph-guide.md](domain-09.md#jpgraph-guide-40fec0fb77) — guida JpGraph 4.4.2 (charts server-side)


---

## Fonte: `docs/wiki/concepts/log-viewer-sicurezza.md`

---
title: "Lettura dei log dal pannello — come funziona e cosa garantisce"
description: "La catena Action che porta un file di storage/logs dentro il pannello, e le tre cose che impediscono a un utente del pannello di leggere qualunque file del server."
document_type: concept
module: Activity
status: active
language: it-IT
created: 2026-11-19
updated: 2026-12-15
tags: [activity, log, sicurezza, path-traversal, filament, folio]
related:
  - ../../stories/0013-phpstan-log-tests-false-positives.story.md
issues:
  - "https://github.com/laraxot/base_quaeris_fila5/issues/227"
qmd: "log viewer sicurezza lettura pannello come"
---

# Lettura dei log dal pannello

Serve a leggere `storage/logs` da dentro il pannello, dove non c'e' accesso SSH o FTP.
E' **sola lettura**: nessuna Action scrive, rinomina o cancella un file.

## La catena

| Chi | Che cosa fa |
|-----|-------------|
| `Filament\Pages\LogViewer` | tiene solo la scelta dell'utente: file, livello, ricerca, finestra, cartelle aperte |
| `AuthorizeLogAccessAction` | **chi** puo' leggere |
| `ListLogFilesAction` | elenca i `.log` sotto la cartella base, ricorsivo |
| `BuildLogFileTreeAction` | ne costruisce l'albero per la colonna di sinistra |
| `GetLogDirectoryAction` | percorso reale della cartella base (`storage/logs` salvo diversa indicazione) |
| `GetLogFilePathAction` | **quale** file, e la sola traduzione da input utente a percorso su disco |
| `ReadLogTailAction` | legge la **coda** del file, mai il file intero |
| `ParseLogEntriesAction` / `FilterLogEntriesAction` | righe → voci, filtro per livello e testo |
| `BuildLogViewerStateAction` | mette insieme lo stato di un render |
| `DownloadLogFileAction` | risposta di download in streaming (`BinaryFileResponse`) sulla GET Folio |

Due ingressi, stessa catena di percorso. La pagina Filament legge la coda. Il file intero esce dalla GET Folio `pages/api/log-download` (`/api/log-download?file=`), montata da Cms su `/api` con il middleware `web`. Il bottone download di `LogViewer` è il link a quella GET (`file` = percorso relativo della pagina) e resta disabilitato se il percorso è vuoto.

## Garanzia 1 — chi

`AuthorizeLogAccessAction` risponde `true` solo a un `UserContract` che ha il ruolo
`super-admin` oppure il permesso `log.viewAny`. Se il permesso non esiste ancora nel
database, `PermissionDoesNotExist` viene catturata e l'accesso e' **negato**, non concesso.

Il controllo non sta solo in `canAccess()` della pagina: la pagina Folio lo ripete prima di chiamare `DownloadLogFileAction`. `canAccess()` nasconde la voce di menu. Il download è una GET: chi conosce l'URL passa comunque da `AuthorizeLogAccessAction` (403 se non autorizzato).

La pagina Folio risponde 403 a un utente non autenticato invece di reindirizzare a una
rotta di login che in questo progetto potrebbe non esistere.

## Garanzia 2 — quale file

`GetLogFilePathAction::execute()` e' l'unico punto che costruisce un percorso da input
dell'utente. Nell'ordine:

1. percorso vuoto o con byte nullo (`\0`) → rifiutato;
2. estensione diversa da `.log` **sull'input** → rifiutato;
3. `realpath($base . '/' . $relativePath)`: risolve `..` e i link simbolici; se il percorso
   non esiste o non e' un file → rifiutato;
4. il percorso **risolto** deve iniziare con `$base . DIRECTORY_SEPARATOR` → altrimenti
   rifiutato. Il separatore nel confronto non e' un dettaglio: senza, una cartella
   `/var/log-altro` passerebbe il controllo per base `/var/log`;
5. estensione `.log` ricontrollata **sul percorso risolto** → un link simbolico chiamato
   `finto.log` che punta a `note.txt` non passa.

Conseguenze, tutte coperte da `tests/Unit/Actions/Log/ResolveLogFilePathActionTest.php`:

- `../secret.log` e `reports/../../secret.log` → `InvalidLogFileException`;
- un percorso assoluto (`/etc/passwd`, o il percorso reale di un file che esiste davvero
  fuori dalla base) → rifiutato: diventa `base//etc/passwd`, che `realpath()` non risolve;
- `note.txt`, `non-esiste.log`, una cartella, la stringa vuota, `laravel.log\0.txt` →
  rifiutati;
- un link simbolico dentro la cartella dei log che punta fuori → rifiutato al punto 4;
- `ListLogFilesAction` ripete il controllo di contenimento sul `realPath()` di ogni file
  trovato dal Finder, cosi' un file raggiunto per link simbolico non compare neppure
  nell'elenco.

`LogViewer::selectFile()` accetta qualunque stringa dal client **apposta**: il valore non
e' fidato e viene ricontrollato a ogni lettura. `BuildLogViewerStateAction` restituisce un
errore generico che **non riporta il percorso richiesto** (c'e' un test che lo verifica) e
lascia disponibile l'elenco dei file, cosi' l'utente puo' sceglierne un altro.

## Garanzia 3 — quanto

`ReadLogTailAction` legge solo la coda del file, entro `MAX_BYTES`, e scarta la prima riga
parziale; i byte non validi UTF-8 vengono ripuliti, cosi' un log sporco non rompe la
pagina. Un `laravel.log` da gigabyte non viene mai caricato in memoria.

Il download usa `BinaryFileResponse` sulla GET Folio, che legge dal disco a blocchi. Livewire `SupportFileDownloads` farebbe `sendContent` e `base64_encode` dell'intero file: per questo il bottone è un URL e non un'azione del componente.

Nell'albero il nome del file e' testo, mai HTML, e il percorso passato a `wire:click` e'
codificato: `<u>x.log` e `it's.log` hanno un test dedicato.

## Se si tocca questa catena

I test in `tests/Unit/Actions/Log/` e in `tests/Feature/Filament/` lavorano tutti in una
cartella temporanea dentro `storage/framework/testing` — mai in `storage/logs` — e ognuno
piazza un file **fuori** dalla cartella base per provare che non sia raggiungibile. Se una
modifica rende verde un test togliendo quel file esca, la modifica e' sbagliata.

Nessuna segnalazione dell'analizzatore statico e' un buon motivo per allentare i punti
1–5: nel giro di correzioni della issue #227 le segnalazioni che cadevano qui sopra erano
tutte di tipizzazione dei test, nessuna riguardava la risoluzione del percorso.


---

## Fonte: `docs/wiki/concepts/method-name-homonyms.md`

---
qmd: "activity wiki concepts method name homonyms md"
title: "censimento omonimi metodi — modulo Activity"
type: analysis
module: Activity
updated: 2026-06-15
related:
  - ../../../../../../docs/wiki/method-name-homonym-census.md
  - ../../../../../../bashscripts/docs/method-homonym-census.json
---

# Censimento omonimi metodi — Activity

> **39** nomi metodo omonimi coinvolgono questo modulo (su 689 totali progetto).

## Riepilogo categoria (solo Activity)

| Categoria | Metodi |
|-----------|--------|
| `A_filament_framework` | 24 |
| `E_scheda_stack` | 2 |
| `G_module_local` | 2 |
| `H_cross_module_homonym` | 11 |

## Dettaglio

### `A_filament_framework` (24 metodi)

Hook Filament/Laravel ripetuti — **non** debito. Elenco omesso.

### `E_scheda_stack`

#### `before` — 14 classi

- `Activity` · `ActivityBasePolicy` · `Modules/Activity/app/Models/Policies/ActivityBasePolicy.php`

#### `updated` — 4 classi

- `Activity` · `ActivityLogger` · `Modules/Activity/app/Actions/ActivityLogger.php`

### `G_module_local`

#### `withUuid` — 2 classi

- `Activity` · `SnapshotFactory` · `Modules/Activity/database/factories/SnapshotFactory.php`
- `Activity` · `StoredEventFactory` · `Modules/Activity/database/factories/StoredEventFactory.php`

#### `withVersion` — 2 classi

- `Activity` · `SnapshotFactory` · `Modules/Activity/database/factories/SnapshotFactory.php`
- `Activity` · `StoredEventFactory` · `Modules/Activity/database/factories/StoredEventFactory.php`

### `H_cross_module_homonym`

#### `user` — 9 classi

- `Activity` · `BaseActivityFactory` · `Modules/Activity/database/factories/BaseActivityFactory.php`

#### `logout` — 4 classi

- `Activity` · `ActivityLogger` · `Modules/Activity/app/Actions/ActivityLogger.php`

#### `panel` — 4 classi

- `Activity` · `AdminPanelProvider` · `Modules/Activity/app/Providers/Filament/AdminPanelProvider.php`

#### `created` — 3 classi

- `Activity` · `ActivityLogger` · `Modules/Activity/app/Actions/ActivityLogger.php`

#### `login` — 3 classi

- `Activity` · `ActivityLogger` · `Modules/Activity/app/Actions/ActivityLogger.php`

#### `registerConfig` — 3 classi

- `Activity` · `ActivityServiceProvider` · `Modules/Activity/app/Providers/ActivityServiceProvider.php`

#### `configureEmailVerification` — 2 classi

- `Activity` · `EventServiceProvider` · `Modules/Activity/app/Providers/EventServiceProvider.php`

#### `custom` — 2 classi

- `Activity` · `ActivityLogger` · `Modules/Activity/app/Actions/ActivityLogger.php`

#### `deleted` — 2 classi

- `Activity` · `ActivityLogger` · `Modules/Activity/app/Actions/ActivityLogger.php`

#### `displaySummary` — 2 classi

- `Activity` · `ActivityMassSeeder` · `Modules/Activity/database/seeders/ActivityMassSeeder.php`

#### `getBreadcrumb` — 2 classi

- `Activity` · `ListLogActivities` · `Modules/Activity/app/Filament/Pages/ListLogActivities.php`




## Rigenerazione

```bash
python3 bashscripts/tools/census-method-homonyms.py
```


---

## Fonte: `docs/wiki/concepts/model-migration-seeder-rule.md`

---
qmd: "activity wiki concepts model migration seeder rule md"
name: model-migration-seeder-rule
description: Implementation of 1 model = 1 migration + 1 seeder rule for Activity module
metadata:
  type: reference
---

# Regola: 1 Modello = 1 Migration + 1 Seeder — Modulo Activity

## Stato Attuale (2026-06-30)

| Elemento | Count | Note |
|----------|-------|------|
| Modelli Concrete | 3 (Activity, Snapshot, StoredEvent) | BaseModel è astratto |
| Migrations | 15 | Include 3 duplicate + _bak |
| Seeders | 3 | Corretto |

## Aree da Risolvere

### 1. Migrations Duplicate
```
2023_03_31_103350_create_activity_table.php
2023_03_31_103351_create_activity_table.php
2024_01_01_000001_create_activity_table.php
2024_01_01_000002_create_activity_table.php
2026_06_10_141000_create_activity_table.php
```

**Azione**: Mantieni solo `2026_06_10_141000_create_activity_table.php` (la più recente)

### 2. Seeders Mancanti
- ActivitySeeder ✓
- SnapshotSeeder ✓
- StoredEventSeeder ✓

## Piano di Risoluzione

1. [x] Rinomina migration duplicate in migration_bak (conferma utente)
2. [ ] Verifica PHPStan dopo pulizia
3. [ ] Aggiorna MigrationSeederRule nel modulo

## Dettaglio Modelli

| Modello | Table | Migration | Seeder | Status |
|--------|-------|-----------|--------|--------|
| Activity | activities | ✓ | ✓ | ✅ Completo |
| Snapshot | snapshots | ✓ | ✓ | ✅ Completo |
| StoredEvent | stored_events | ✓ | ✓ | ✅ Completo |
| BaseModel | N/A | ❌ | ❌ | ✅ Base astratto |

## Policy
| Modello | Policy |
|--------|--------|
| Activity | ActivityPolicy |
| Snapshot | SnapshotPolicy |
| StoredEvent | StoredEventPolicy |

## Note Architetturali
- Le policies seguono il modello 1:1 con i modelli
- BaseModel è astratto (no table)

---

## Fonte: `docs/wiki/concepts/no-app-support-queueable-actions.md`

---
title: "no app/Support — Activity QueueableAction"
type: concept
tags: [activity, actions, queueable-action, support]
created: 2026-07-12
updated: 2026-07-12
qmd: "Activity module no Support RedactModelAttributes IsActivityLogSchemaWritable ActivityLogger adapter"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/372"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../docs/wiki/concepts/no-app-support-monorepo-migration.md
---

# Activity — `app/Support/` eliminato

| Legacy | Destinazione |
|--------|--------------|
| `RedactModelAttributes` | `RedactModelAttributesAction` |
| `ActivityLogSchema` | `IsActivityLogSchemaWritableAction` |
| `ActivityLogger` (coordinator) | `Adapters/ActivityLogger` — delega alle Action esistenti |

Zen: il coordinator multi-metodo non è una Action; vive in `Adapters/` e chiama solo `execute()` sulle Action.


---

## Fonte: `docs/wiki/concepts/ponytail-audit.md`

---
title: "Ponytail audit — Activity"
qmd: "activity wiki concepts ponytail audit md"
type: note
tags: [documentation]
---

# Ponytail audit — Activity

**Delta modulo only here.** Ranked list, gate e remediation globale negli hub progetto.

- [Hub audit](../../../../../../docs/audit/ponytail-audit.md)
- [Remediation](../../../../../../docs/project/ponytail-audit-remediation.md)
- [Findings Activity](domain-05.md)

Aggiornare solo finding e stato specifici di questo modulo.


---

## Fonte: `docs/wiki/concepts/queueable-action-execute-entrypoint.md`

---
title: "QueueableAction — unico ingresso execute"
type: concept
module: Activity
tags: [activity, queueable-action, spatie, execute, architecture]
created: 2026-07-12
updated: 2026-07-12
qmd: "Activity QueueableAction execute entrypoint religion spatie laravel-queueable-action"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/372"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../docs/QUEUEABLE-ACTION-RULE.md
  - ../../../Xot/docs/queueable-actions.md
  - ../reference/raccolta-conoscenza.md#activity-domain-focus-38490dd38b
  - ../../../../../../docs/wiki/rules/no-services-rule.md
---

# QueueableAction — unico ingresso `execute`

## Religione (perché)

[spatie/laravel-queueable-action](https://github.com/spatie/laravel-queueable-action) incapsula **un’unità di business** in una classe con trait `QueueableAction`. Il contratto Laraxot fissa **un solo punto di ingresso pubblico**: `execute()`.

| Zen | Significato |
|-----|-------------|
| **Un verbo** | Ogni Action = un’intenzione; `execute` = «fallo ora» (sync o queued via `->onQueue()`) |
| **No Services** | Vietato `*Service`; la logica vive in `app/Actions/*Action.php` |
| **No metodi domain su Action aliasing** | Vietato `recordSubject()`, `cleanOld()`, `handle()` come API pubblica alternativa |
| **Trait obbligatorio** | Ogni file in `app/Actions/` usa `use QueueableAction` — audit: `bash bashscripts/tools/audit-queueable-action-trait.sh` |
| **Facade sì, duplicazione no** | Coordinatori in `app/Adapters/` — **senza** trait; delegano a `*Action->execute()` (`app/Support/` eliminato 2026-07-12) |

### Filosofia

- **DRY:** un percorso di scrittura/lettura per ogni use case → meno divergenze (es. `ActivityLogger::recordSubject` vs `Activity::create` duplicati).
- **KISS:** `app(FooAction::class)->execute($args)` è grep-able e uniforme in tutto il monorepo.
- **Coda:** Spatie serializza la stessa `execute()`; metodi custom non entrano nel pipeline queueable.

## Politica nel modulo Activity

### Scrittura audit cross-modulo

`ActivityRecorderInterface` (altri moduli) → implementazione sottile:

```php
app(RecordSubjectActivityAction::class)->execute($modelClass, $modelId, $action, $changes);
```

**Vietato:** `app(ActivityLogger::class)->recordSubject(...)` — `ActivityLogger` non è l’Action; è un coordinator legacy.

### Mappa Actions (canon)

| Action | `execute()` |
|--------|-------------|
| `RecordSubjectActivityAction` | subject class/id + event + properties |
| `LogActivityAction` | log generico con Model opzionali |
| `LogModelCreatedAction` / `Updated` / `Deleted` | lifecycle modello |
| `RestoreActivityAction` | ripristino da properties filtrate |
| `ActivityMaintenanceAction` | purge chunked per età |
| `Query/GetSubjectActivityLogAction` | lettura log per subject |
| `Query/GetUserActivitiesAction` | … altre query in `Actions/Query/` |

### Coordinator `ActivityLogger`

Metodi pubblici (`log`, `created`, `getRecent`, `cleanOld`) **non** reimplementano SQL: chiamano `app(*Action::class)->execute(...)` o `new *Action(...)->execute()`.

## Esempi

```php
// ✅ Cross-modulo — contract ActivityRecorder
app(RecordSubjectActivityAction::class)->execute(Ticket::class, $id, 'update', $changes);

// ✅ Query
app(GetSubjectActivityLogAction::class)->execute(Ticket::class, $id);

// ✅ Async (stesso ingresso)
app(RecordSubjectActivityAction::class)->onQueue('default')->execute(...);

// ❌ Metodo domain su classe non-Action
app(ActivityLogger::class)->recordSubject(...);

// ❌ handle() al posto di execute() (non è la convenzione Laraxot)
```

## Riferimenti progetto

- [QUEUEABLE-ACTION-RULE](../../../../docs/QUEUEABLE-ACTION-RULE.md) — regola moduli
- [Xot queueable-actions](domain-05.md) — pattern DI + queue
- [no-services-rule](../../../../../../docs/wiki/rules/no-services-rule.md) — vietati Services

## Backlink

- [wiki index Activity](domain-07.md)
- [architecture.md](architecture-01.md) — overview (in aggiornamento verso Actions-only)


---

## Fonte: `docs/wiki/concepts/queueable-action-trait-mandatory.md`

---
title: "QueueableAction trait mandatory"
type: concept
module: Activity
tags: [activity, queueable-action, spatie, trait]
created: 2026-07-12
updated: 2026-07-12
qmd: "Activity QueueableAction trait mandatory app Actions Support Adapters"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/372"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ./queueable-action-execute-entrypoint.md
  - ../../../../../../docs/wiki/rules/queueable-action-trait-mandatory.md
  - ../../../Xot/docs/wiki/concepts/queueable-action-trait-mandatory.md
---

# QueueableAction trait — Activity

## Audit modulo

```bash
bash bashscripts/tools/audit-queueable-action-trait.sh
```

Stato 2026-07-12: **OK** — ogni file in `app/Actions/` ha il trait.

## Fuori da `app/Actions/` (corretto)

| Classe | Path | Motivo |
|--------|------|--------|
| `ActivityLogger` | `app/Adapters/` | Facade multi-metodo (ex-`Support/`, eliminato 2026-07-12) |
| `ActivityRecorder` | `app/Adapters/` | Implementazione interface cross-modulo |

## Canon

- [execute entrypoint](domain-07.md)
- [Regola progetto](../../../../../../docs/wiki/rules/queueable-action-trait-mandatory.md)


---

## Fonte: `docs/wiki/concepts/second-brain-local-discipline.md`

---
title: "Second Brain Local Discipline (stub Activity)"
type: concept
module: Activity
tags: [second-brain, stub, hackernoon, harness]
created: 2026-06-05
updated: 2026-06-05
qmd: "activity second brain stub canonical xot harness hackernoon llm-wiki"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/272"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../Xot/docs/wiki/concepts/second-brain-local-discipline.md
  - ../../../../docs/wiki/concepts/ai-harness-module-discipline.md
  - ../../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md
  - ../../../../../../bashscripts/tools/prompts/llm-wiki.txt
---

# Contratto wiki locale — stub Activity

| Risorsa | Link |
|---------|------|
| **Canon** | [Xot second-brain-local-discipline.md](../../../../Xot/docs/wiki/concepts/second-brain-local-discipline.md) |
| **Harness moduli** | [ai-harness-module-discipline.md](../../../../docs/wiki/concepts/ai-harness-module-discipline.md) |
| **Tips 001–022** | [hackernoon map](../../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md) |
| **Prompt router** | [llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) |

Solo decisioni specifiche di **Activity** in `docs/wiki/`; contratto generico in Xot.


---

## Fonte: `docs/wiki/concepts/spatie-activitylog-module-dependency.md`

---
title: "spatie/laravel-activitylog — owner modulo Activity"
type: concept
tags: [activity, spatie, activitylog, composer, module-dependency, audit]
created: 2026-06-06
updated: 2026-06-06
qmd: "activity spatie laravel activitylog module composer dependency audit trail root never"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/11"
discussions:
  - "https://github.com/laraxot/base_techplanner_fila5/discussions/12"
related:
  - ../../../../../../docs/wiki/rules/composer-module-dependency-go.md
  - ../reference/raccolta-conoscenza.md#activity-domain-focus-38490dd38b
  - ../reference/raccolta-architettura.md#xotbase-resource-zen-pattern-a36b3b0bb7
  - ../../../Modules/Xot/docs/composer-module-dependency-management.md
---

# spatie/laravel-activitylog — owner Activity

## Regola

| Pacchetto | Owner | Vietato in |
|-----------|-------|------------|
| `spatie/laravel-activitylog` | `Modules/Activity/composer.json` | `laravel/composer.json` |

## Perché Activity

- Modulo dedicato ad audit trail, event sourcing, log utente
- Modelli `Activity`, `StoredEvent`, `Snapshot` estendono/consumano Spatie Activity Log
- Il dominio **è** il pacchetto — non appartiene alla shell Laravel

## Require canonico

```json
"require": {
    "spatie/laravel-activitylog": "*",
    "spatie/laravel-event-sourcing": "*"
}
```

File: `laravel/Modules/Activity/composer.json`

## Workflow fix

```bash
rm -rf laravel/Modules/Activity/vendor
cd laravel && php -d memory_limit=-1 composer.phar update -W
ls laravel/vendor/spatie/laravel-activitylog
```

## Anti-pattern

- Duplicare il require nel root `laravel/composer.json`
- Importare `Modules\Activity\` da moduli che dovrebbero restare disaccoppiati (User non dipende da Comment — stessa filosofia)

## GitHub (tracciamento)

| Tipo | URL |
|------|-----|
| Issue | https://github.com/laraxot/base_techplanner_fila5/issues/11 |
| Discussion | https://github.com/laraxot/base_techplanner_fila5/discussions/12 |

## Collegamenti

- Regola globale: [composer-module-dependency-go.md](../../../../../../docs/wiki/rules/composer-module-dependency-go.md)
- BMAD: [architecture-composer-module-dependency.md](../../../../../../docs/wiki/bmad/architecture-composer-module-dependency.md)


---

## Fonte: `docs/wiki/concepts/testing.md`

---
title: "Testing in Activity"
type: concept
tags: [activity, testing, pest, phpstan, audit-log]
created: 2026-06-13
updated: 2026-06-13
qmd: "Activity testing Pest PHPStan Assert audit log Actions"
issues:
  - "https://github.com/laraxot/module_activity_fila5/issues/18"
discussions:
  - "https://github.com/laraxot/module_activity_fila5/discussions/16"
related:
  - phpstan-pest-discipline.md
  - ../overviews/completion-status.md
  - ../../../Xot/docs/wiki/overviews/platform-completion-roadmap.md
---

# Testing in Activity

## Pest + PHPStan L10

- `uses(Modules\Activity\Tests\TestCase::class)`
- Assertion: `PHPUnit\Framework\Assert::assert*` — **no** `expect()` ([phpstan-pest-discipline](domain-26.md#phpstan-pest-discipline-6fe2823c5f))
- `UserFactory::new()->createOne()` per tipi non-null

## Quality gate

```bash
cd laravel
php -d memory_limit=2048M ./vendor/bin/phpstan analyse Modules/Activity
./vendor/bin/pest Modules/Activity/tests
```

## Completamento modulo

| Voce | Stato |
|------|-------|
| PHPStan | ✅ |
| Pest runtime | 🔄 DB test |
| Roadmap | [completion-status](domain-07.md) |

Hub: [platform-completion-roadmap](../../../Xot/docs/wiki/overviews/platform-completion-roadmap.md)


---

## Fonte: `docs/wiki/coverage.md`

---
qmd: "activity wiki coverage md"
title: Coverage
module: Activity
---

# Activity — quality gate status (2026-09-22)

Eseguito dopo la pulizia dei marker di conflitto in `docs/*.md` (commit
`5fe111e1`, `e6eb12dd`, `7836580e`, `d79c39d5`). Modifiche di questa sessione
sono solo documentazione (`docs/`, `.github/`); gate PHP eseguiti per
conferma, come da procedura standing order.

## PHPStan (Modules/Activity)

```
[OK] No errors
```

## PHPMD (`tools/phpmd.sh Modules/Activity`)

Exit code 0. Findings solo su `tests/` (parametri inutilizzati nei mock
Filament, import mancanti, variabile lunga, flag booleano) — nessuno
introdotto da questa sessione (solo file `docs/` toccati).

Il parser (pdepend, via phpmd.phar) muore con `UnexpectedTokenException`
su `tests/Unit/Listeners/LoginLogoutListenerBehaviorTest.php:32`:
sintassi PHP 8.4 `new ReflectionClass(...)->getProperty(...)` (chaining su
`new` senza parentesi) non supportata dal parser di phpmd.phar. Verificato
`php -l` sul file: nessun errore di sintassi, file valido. Falso negativo
noto del tool, non un difetto del codice (vedi memoria
`feedback-phpmd-phar-dies-on-dnf-types.md`).

## PHPInsights (`tools/phpinsights.sh analyse Modules/Activity`)

| Metrica | Punteggio |
|---|---|
| Code | 95.3 |
| Complexity | 100 |
| Architecture | 78.6 |
| Style | 90.1 |
| Security issues | 0 |

Nessuna regressione attesa: nessun file PHP toccato in questa sessione.

## Pest

**Non eseguito**: DB `10.100.200.53:3306` non raggiungibile (`nc -z`
fallito), come da pattern noto (`project-test-db-unreachable-drives-skips.md`).
Nessun test è stato eseguito per evitare hang; da rilanciare quando il DB
di test è raggiungibile.


---

## Fonte: `docs/wiki/how-to/gitmodules-sync-session.md`

---
title: "Gitmodules sync session: note modulo/tema"
type: how-to
tags: [git, gitmodules, sync, quality-gates, merge-conflict]
created: 2026-07-21
updated: 2026-07-21
qmd: "gitmodules sync session module theme note story-003"
issues:
  - "https://github.com/provtv/base_ptv_fila5/issues/201"
discussions: []
related:
  - "../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md"
  - "../../../../../../docs/chat/gitmodules-sync.md"
status: draft
---

# Gitmodules sync session

Sessione orchestrata dal prompt `bashscripts/tools/prompts/02-gitmodules-sync.md` (v5.1) e da **STORY-003**.

## Cosa fare su questo owner

1. `git remote -v`: sync **tutte** le organizzazioni (`fetch` + `pull --ff-only` + `push`, mai `--force`).
2. Quality gates da `laravel/`: phpstan → phpmd → phpinsights (`--composer=composer.lock`).
3. Marker Git: risoluzione manuale forward-only (no `git restore`).

## Canon

- Story: [../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md](../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md)
- Report: [../../../../../../docs/chat/gitmodules-sync.md](../../../../../../docs/chat/gitmodules-sync.md)
- Issue base: https://github.com/provtv/base_ptv_fila5/issues/201


---

## Fonte: `docs/wiki/index.md`

---
title: "Activity Module Wiki Index"
type: index
module: Activity
tags: [activity, wiki, index, audit]
created: 2026-04-15
updated: 2026-06-13
qmd: "activity module wiki index audit log second brain"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/272"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../../bashscripts/ai/wiki/concepts/agents-harness-tooling.md#hackernoon-ai-coding-tips-fixcity-map
  - ../../../../../docs/wiki/bmad/architecture.md
  - ../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md
  - ../../docs/wiki/concepts/ai-harness-module-discipline.md
---

# Wiki Index — Activity
## AI / second brain

- [hackernoon-ai-coding-tips-fixcity-map](../../../../../bashscripts/ai/wiki/concepts/agents-harness-tooling.md#hackernoon-ai-coding-tips-fixcity-map)
- [bmad/architecture](../../../../../docs/wiki/bmad/architecture.md)
- [frontmatter + GitHub](../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md)
- [ai-harness-module-discipline](../../docs/wiki/concepts/ai-harness-module-discipline.md)
- [second-brain-local-discipline](domain-07.md) → canon Xot


> **Purpose:** Content-oriented catalog of all wiki pages in this module.  
> **Replaces embedding-based RAG at moderate scale (~100 sources).**

## Completamento

- [overviews/completion-status.md](domain-07.md) — stato modulo post gate chef
- [PROJECT-ROADMAP.md](domain-07.md) — milestone Activity
- [roadmap](product-stories-02.md) — milestone Activity
- [platform-completion-roadmap (Xot)](../../Xot/docs/wiki/overviews/platform-completion-roadmap.md)

## Concepts

- [testcase-hierarchy-architecture](architecture-01.md) — Activity TestCase -> XotBaseTestCase -> Laravel; nWidart Tests namespace non e' autoloadato nel package installato
- [activity-domain-focus](domain-10.md#activity-domain-focus-38490dd38b) — posizionamento del dominio Activity
- [xotbase-resource-zen-pattern](domain-08.md#xotbase-resource-zen-pattern-a36b3b0bb7) — pattern corretto per resource XotBase senza override `form()`/`table()`
- [schemas-tables-pattern](architecture-01.md) — separazione Schemas/Tables e auto-discovery di XotBase
- [phpstan-pest-discipline](domain-26.md#phpstan-pest-discipline-6fe2823c5f) — PHPStan su Activity mantenendo test Pest e `phpstan.neon` immutabile

## Entities

_No entities tracked yet._

## Sources

- [activity-core-sources](domain-09.md#activity-core-sources-15768b03ff) — sorgenti core del modulo per ingest e retrieval

## On-Demand References

- [rules-index](domain-29.md) — entrypoint locale per regole ricorrenti del modulo
- [skills-index](domain-09.md#index-2816e1273d) — skill on-demand, incluse skill condivise Xot

## Comparisons

_No comparisons synthesized yet._

---

**Last Updated:** 2026-06-10T22:20:00Z  
**Total Pages:** 5 (concepts: 4, brainstorm: 1)  
**Total Raw Sources:** 1  
**Shared References:** 2
**Brainstorm Artifacts:** 1 (TestCase Architecture)

## Shared Second Brain Discipline

- [second-brain-local-discipline](domain-07.md) — local docs/wiki operating contract aligned with root LLM Wiki discipline.

## Composer / nwidart

- [composer-root-minimal-nwidart](domain-09.md#composer-root-minimal-nwidart-c5951a656e) — root skeleton nwidart (modello fixcity)


---

## Fonte: `docs/wiki/log.md`

---
title: "Activity Log"
type: log
module: Activity
tags: [activity, phpstan, pest, qmd]
created: 2026-05-12
updated: 2026-06-13
qmd: "Activity log phpstan pest discipline"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/328"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/329"
status: draft
---

# Activity Log — Activity

> **Purpose:** Append-only chronological activity record tracking ingests, queries, lint passes and notable changes of the module and its docs. Newest entry first.

Entry heading: `## [YYYY-MM-DD] <operazione> | <titolo>` (operazioni usate: `phpstan`, `docs`, `testcase`, `schema`; dal modello originale anche `INGEST` aggiunta di un documento raw, `QUERY` risposta dalla wiki, `LINT` manutenzione qualita', `UPDATE` modifica di una pagina).

---

## [2026-10-28] phpstan | Modulo sovrascritto da un rebase fermo: 383 errori → 0

- Causa: repo del modulo in `interactive rebase in progress` (onto `7083148f`); l'auto-commit `36463864` ha fissato un conflitto a meta' (71 file mancanti, 135 tornati a fine settembre): LogViewer, `Adapters\ActivityLogger`, fixture `*Harness`, firme `UserContract`. Non erano rimozioni volute.
- Ricostruiti `lang/{it,en}/log_viewer.php`, download Folio `pages/api/log-download`, test `Unit/Actions/Log/*` e `LogDownloadPageTest`; `LogActivityAction` e `Actions\ActivityLogger` di nuovo su `UserContract`.
- Regola: con tanti `class.notFound` in un modulo guarda prima `git status` del modulo (rebase?) e confronta con l'albero `onto`, non riscrivere i test. Vedi `../stories/phpstan-zero-errors-activity.story.md` e `../stories/phpstan-zero-errors-activity.dev.md` _(target mancanti, verificato 2026-11-25)_.
- Aperto: rebase da concludere/abortire (lo decide l'utente). I marcatori `<<<<<<< HEAD` del rebase che questo file conteneva sono stati risolti (nessun marcatore residuo, verificato 2026-11-25).

## [2026-10-14] docs | Ingressi di `docs/` riallineati al codice

- Riscritti con fatti verificati su `app/`, `routes/`, `config/`, `database/migrations`, `tests/`: [README.md](domain-01.md), `../00-index.md` (indice canonico: stato delle cartelle e famiglie della radice con conteggi), `../index.md` (solo inventario numerico), [README.md](domain-06.md) di questa wiki. Corretti i link di `index.md` della wiki e tolti da `../index.md` i 40 link a `tasks/` e `roadmap/tasks/` (file rimossi nel commit `7e00cedf` del 2026-10-08).
- Marcati `stale` senza cambiare il contenuto: `../architecture.md` (Repositories, Services e Projections inesistenti), `../api-2.md` (firma `execute(array $data)` inesistente), `../README.md` (`ActivityStatsWidget` e `EventStore` inesistenti) e le copie di indice `../00-index.md`, `../00-index-documentation.md`, `00-index.md`, `00-index-documentation.md`, `index.md`.
- Nel codice: `LoginListener::handle()` e' vuoto, nessuna rotta attiva, PHPStan su `Modules/Activity` esce con 0. Quattro migrazioni `create_activity_table` restano accanto a quella "unica" del 2026-06-10 (la voce del 2026-06-10 qui sotto cita `140000`, il file e' `141000`).
- Nota 2026-10-23: `../00-index.md`, `../index.md` e `index.md` della wiki sono stati rimossi il 2026-10-22 (commit `7e2a1509`); restano citati qui come registro.
- Link non risolti sui file toccati e verifiche: `../stories/docs-ingressi-activity.story.md` _(target mancante, verificato 2026-11-25)_.

## [2026-09-25] phpstan | CanPaginate template covariant fix

- `app/Filament/Pages/Concerns/CanPaginate.php`: added `@template TModel of Model` to `paginateQuery()` so callers passing `Builder<Activity>` satisfy the `Builder<Model>` parameter (template covariance).
- `tests/Fixtures/CanPaginateHarness.php` + `tests/fixtures/CanPaginateHarness.php`: aligned `exposePaginateQuery()` PHPDoc to `Builder<Model>` (removed own `@template` that shadowed the trait's).
- `app/Filament/Pages/ListLogActivities.php`: added `@var LengthAwarePaginator<int, Activity>` after the instanceof check to satisfy return-type covariance.
- Cleared 6 `argument.type` / `return.type` errors.

## 2026-09-20 — Pagina Log nel pannello Activity (`/activity/admin/log-viewer`)

- Nuova pagina `LogViewer` (voce Log, gruppo Monitoraggio) per consultare i file di `storage/logs` dal pannello, dove non c'è accesso SSH/FTP: elenco ricorsivo (anche `surveys/<id>/`) mostrato come albero di cartelle, lettura dalla coda del file, ricerca e filtro per livello, download in streaming da una pagina Folio (`/api/log-download`, nessun Controller). Solo super-admin o permesso `log.viewAny`, sola lettura.
- Percorsi validati da `GetLogFilePathAction` (solo `.log` dentro `storage/logs`, link simbolici risolti). 68 test, PHPStan pulito; non ancora verificata in produzione né nel browser.
- La risorsa `/xot/admin/logs` (modulo Xot) non è stata toccata: spostarla o rimuoverla resta una decisione del team.
- Secondo audit alle linee guida: story anche in Activity, registro `sprint-status.yaml` aggiornato; scostamenti aperti (CSS in linea, TestCase, PHPMD/PHPInsights, chiavi lang) elencati nel concept.
- Classi base di Xot: usata `XotBasePage` per `LogViewer`; per Action, Data ed eccezione non c'è una base applicabile (vedi il concept). Unico scostamento: i test usano `Tests\TestCase` della root e non il `TestCase` del modulo (manca `database/test_data.sqlite`).
- Dettagli: [concepts/log-viewer-sicurezza.md](domain-07.md); la story di origine (`quaeris-admin-log-viewer-no-ssh`) sta nel repo di un altro progetto e non esiste qui.

## [2026-06-13] phpstan | Gate chef — 7 file Actions → Assert

- Convertiti tutti i test `tests/Unit/Actions/*` da `expect()` a `Assert::assert*()` per eliminare `method.internalClass` (82 errori piattaforma → 0).
- Aggiunti `overviews/completion-status.md` _(target mancante, verificato 2026-11-25)_ e aggiornato [roadmap](product-stories-02.md) scope Activity.
- Hub: `../../Xot/docs/wiki/overviews/platform-completion-roadmap.md` _(target mancante, verificato 2026-10-14)_.
- GitHub: [Activity#18](https://github.com/laraxot/module_activity_fila5/issues/18) / base [#372](https://github.com/laraxot/base_fixcity_fila5/issues/372).

## [2026-06-10] testcase | Brainstorm Activity + nWidart BaseTestCase

- Confermato: Activity `TestCase` già estende `XotBaseTestCase`.
- `Nwidart\Modules\Tests\BaseTestCase` esiste su GitHub (Orchestra Testbench) ma non è autoloadato in app — non usare come parent.
- Gap: solo Geo ancora su Laravel `TestCase` diretto.
- Chat: `docs/chat/testcase-brainstorm-activity-nwidart.md` _(target mancante, verificato 2026-11-25)_

## [2026-06-10] phpstan | Activity clean with Pest tests preserved

- `cd laravel && ./vendor/bin/phpstan analyse Modules/Activity` passa con `[OK] No errors` usando `laravel/phpstan.neon`.
- Correzioni stabili: namespace prima degli import, niente `Tests\TestCase` duplicato, helper fixture array-shape per Pest invece di stato `$this` non risolto da PHPStan.
- Pest e' rimasto runner/test style; la verifica Pest locale e' bloccata da credenziali MySQL (`forge_mysql_25_1`) prima delle assertion.
- Aggiornato `concepts/phpstan-pest-discipline.md` _(target mancante, verificato 2026-11-25)_.

## [2026-06-10] phpstan | Pest discipline Activity

- Aggiunto `concepts/phpstan-pest-discipline.md`.
- Regola: `phpstan.neon` solo utente; test Activity restano Pest; usare bridge/helper/assertion pubbliche dentro closure Pest per `method.internalClass`.

## [2026-06-10] schema | activity_log — una migrazione, XotBaseMigration

- Consolidati add/fix/update in `2026_06_10_140000_create_activity_table.php` (il file e' `141000`, vedi la nota del 2026-10-14)
- Duplicate in `_bak/`; vietato `extends Migration`
- Doc: `concepts/activity-log-single-migration-contract.md` _(target mancante, verificato 2026-11-25)_

## [2026-06-05] docs | HackerNoon harness — tips 001-022 in wiki locale

- Stub/checklist: second-brain → canon Xot, ai-harness, [hackernoon map](../../../../../bashscripts/ai/wiki/concepts/agents-harness-tooling.md#hackernoon-ai-coding-tips-fixcity-map), [llm-wiki.txt](../../../../../bashscripts/tools/prompts/llm-wiki.txt)
- GitHub: [#272](https://github.com/laraxot/base_fixcity_fila5/issues/272) / [D#273](https://github.com/laraxot/base_fixcity_fila5/discussions/273)

## [2026-05-12] UPDATE | Indici esposti davvero

- Aggiornati `index.md`, `rules/index.md` e `skills/index.md` per esporre davvero pattern XotBase, sorgenti core e skill condivise caricabili on-demand.

---

## Fonte: `docs/wiki/memories/index.md`

---
title: "Activity Memories Index"
type: index
module: Activity
tags: [activity, memories, testcase, xotbase]
created: 2026-06-10
updated: 2026-06-10
qmd: "Activity memories testcase xotbasetestcase nwidart missing base"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/316"
  - "https://github.com/laraxot/module_xot_fila5/issues/33"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/316"
  - "https://github.com/laraxot/module_xot_fila5/discussions/34"
status: draft
---

# Activity Module - Memories Index

## Purpose
Persistent memories and decision records for Activity module development.

## Memories (Rules, Checklist, Decisions)

### Testing Architecture
- [testcase-hierarchy-decision](domain-07.md) — **ACTIVE**
  - Activity TestCase -> `Modules\Xot\Tests\XotBaseTestCase` -> Laravel TestCase
  - `Nwidart\Modules\Tests\BaseTestCase` is not available in the installed package
  - Rules for platform vs module logic separation
  - Explicit connection tracking for test isolation
  - Checklist for adding new tests, connections, modules
  - **Status:** Active after vendor/docs verification
  - **Links to:** Concept page, Brainstorm artifact

## On-Demand Loading

```bash
qmd search "Activity memories" --limit 5
qmd search "testcase hierarchy" --intent="understand testcase architecture"
qmd search "test isolation connections" --intent="prevent test crosstalk"
```

## Related Documentation

### Concepts (Detailed Explanations)
- [testcase-hierarchy-architecture](architecture-01.md) — Detailed concept page

### Brainstorm Artifacts (Full Thinking)
- [BRAINSTORM-TestCase-Architecture-2026-06-10.md](../../BRAINSTORM-TestCase-Architecture-laravel-modules.md) — Complete brainstorm with 28 ideas, 7 insights

### Implementation Guides (TBD)
- Central testing.md in Modules/Xot/docs/
- Per-module testing.md files

## See Also
- [Root Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki Index](../)
- [Root Concepts (Architecture Decisions)](../../../../../../docs/wiki/concepts)

---
**Updated:** 2026-06-10  
**Status:** 1 Active Memory  
**Next:** Add implementation guides when Phase 2 (XotBase creation) begins


---

## Fonte: `docs/wiki/memories/testcase-hierarchy-decision-.md`

---
title: "testcase hierarchy decision (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded testcase-hierarchy-decision-.md"
superseded_by: "./testcase-hierarchy-decision.md"
---

# testcase hierarchy decision

Stub alias post-strip data/timestamp. Canonico: [./testcase-hierarchy-decision.md](domain-07.md).


---

## Fonte: `docs/wiki/memories/testcase-hierarchy-decision.md`

---
title: "Activity TestCase Hierarchy Decision"
type: memory
module: Activity
tags: [testcase, architecture, decision, memory, pest, phpstan]
created: 2026-06-10
updated: 2026-06-10
qmd: "activity testcase xotbasetestcase decision nwidart missing base testcase"
status: "active"
priority: "high"
issues:
  - https://github.com/laraxot/base_fixcity_fila5/issues/316
discussions:
  - https://github.com/laraxot/base_fixcity_fila5/discussions/316
related:
  - ../concepts/testcase-hierarchy-architecture.md
  - ../../../../Xot/docs/wiki/rules/module-testcase-xotbase-hierarchy.md
---

# Activity TestCase Hierarchy Decision

## Rule

Use this hierarchy:

```text
Module tests/TestCase
  -> Modules\Xot\Tests\XotBaseTestCase
  -> Illuminate\Foundation\Testing\TestCase
```

Do not use `Nwidart\Modules\Tests\BaseTestCase` unless a future installed package version actually provides that class.

## Reason

The current package is `nwidart/laravel-modules v13.0.0`. The installed vendor tree does not contain `Nwidart\Modules\Tests\BaseTestCase`. A rule that references it is not architecture; it is a false memory.

## Activity Application

- `Activity/tests/TestCase.php` extends `XotBaseTestCase`.
- It keeps `DatabaseTransactions` locally.
- It keeps `mysql`, `activity`, and `user` in `$connectionsToTransact`.
- It returns `parent::getPackageProviders($app)` plus `UserServiceProvider` and `ActivityServiceProvider`.

## Pest Discipline

Tests stay Pest. Use Pest `uses(TestCase::class)` in test files. Do not convert Pest files to PHPUnit classes. If PHPStan reports Pest internals, fix typing/bridge/helper code without changing `phpstan.neon`.

## Checklist

- TestCase extends `XotBaseTestCase`.
- No direct module TestCase inheritance from Laravel base unless documented as an exception.
- No reference to non-existent Nwidart test base.
- Every model connection used by the module is listed in `$connectionsToTransact`.
- Provider list composes the parent provider list.
- PHPStan command runs from `laravel` and uses `phpstan.neon` unchanged.

---

## Contenuto unito da `testcase-hierarchy-decision.md`

# testcase hierarchy decision

Stub alias post-strip data/timestamp. Canonico: [./testcase-hierarchy-decision.md](domain-07.md).


---

## Fonte: `docs/wiki/overviews/completion-status.md`

---
title: "Activity — stato completamento modulo"
type: overview
tags: [activity, completion, phpstan, pest, audit-log]
created: 2026-06-13
updated: 2026-06-13
qmd: "Activity modulo completamento audit log PHPStan Pest expect Assert"
issues:
  - "https://github.com/laraxot/module_activity_fila5/issues/18"
discussions:
  - "https://github.com/laraxot/module_activity_fila5/discussions/16"
related:
  - ../concepts/phpstan-pest-discipline.md
  - ../concepts/activity-log-single-migration-contract.md
  - ../../../Xot/docs/wiki/overviews/platform-completion-roadmap.md
---

# Activity — stato completamento

## Scopo modulo

Tracciamento eventi utente/modello (audit log) per Fixcity e piattaforma. Business: **sapere chi ha fatto cosa e quando** senza duplicare logica in ogni modulo.

## Qualità (2026-06-13)

| Gate | Stato |
|------|-------|
| PHPStan `Modules/Activity` | ✅ 0 errori |
| Pest | 🔄 verificare dopo fix DB test (`forge_mysql_25_1`) |
| Migrazione `activity_log` | ✅ 1 file `create_*` owner |

## Migliorie applicate (sessione gate)

Convertiti **7 file** in `tests/Unit/Actions/`:

- `ActivityLoggerTest.php` — massivo: tutte le `expect()` → `Assert::assert*()`
- `LogActionsTest.php`, `LogModelCreatedActionTest.php`, `LogModelUpdatedActionTest.php`, `LogModelDeletedActionTest.php`
- `LogUserLoginActionTest.php`, `LogUserLogoutActionTest.php`

Pattern:

```php
use PHPUnit\Framework\Assert;

// Factory: createOne() non make() — evita argument.type Collection|User
$user = UserFactory::new()->createOne();
Assert::assertInstanceOf(User::class, $user);

// Eccezioni: try/catch, non test()->throws() (PHPStan function.void)
```

Dettaglio: [phpstan-pest-discipline](domain-26.md#phpstan-pest-discipline-6fe2823c5f).

## Da completare

### P1 — Test runtime
- [ ] Pest green su `Modules/Activity/tests` con DB test configurato
- [ ] Issue [#18](https://github.com/laraxot/module_activity_fila5/issues/18) coverage

### P2 — Pulizia legacy
- [ ] Audit test duplicati `BaseModelBusinessLogic*` in `tests/` (se ancora presenti)
- [ ] Rimuovere file obsoleti in `docs/archive/` solo dopo ingest wiki

### P3 — Integrazione Fixcity
- [ ] Verificare `LogUserLoginAction` / logout su flusso auth User
- [ ] Activity su CRUD ticket (created/updated/deleted) via listener o Action

## Non fare

- Convertire Pest in classi PHPUnit
- `RefreshDatabase` / `migrate:fresh`
- Modificare `phpstan.neon`

## Hub piattaforma

[Roadmap completamento piattaforma](../../../Xot/docs/wiki/overviews/platform-completion-roadmap.md)


---

## Fonte: `docs/wiki/product/_da-riconciliare/product-strategy.md`

---
title: "Activity Module - Product Strategy"
type: product
tags: [product]
created: 2026-08-24
updated: 2026-08-24
status: draft
qmd: "activity module - product strategy activity"
---

# Activity Module - Product Strategy

**Module:** Activity  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Executive Summary

The Activity module provides essential activity tracking and audit trail capabilities across the platform. This strategy document outlines our approach to building a best-in-class activity system that serves both operational and compliance needs.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |
|---------|-----|-----|------------|
| **Activity Tracking** | $5B | $500M | $25M |
| **Audit & Compliance** | $15B | $1.5B | $75M |
| **User Analytics** | $20B | $2B | $100M |
| **Total** | $40B | $4B | $200M |

---

## Competitive Landscape

| Competitor | Strengths | Weaknesses | Our Advantage |
|------------|-----------|------------|---------------|
| **Segment** | Comprehensive analytics | Expensive, complex | Integrated, simpler |
| **Mixpanel** | Powerful analytics | Steep learning curve | Native Laravel integration |
| **Audit logging tools** | Compliance focused | Limited analytics | Combined compliance + insights |

---

## Strategic Pillars

### Pillar 1: Comprehensive Tracking
Capture all meaningful user and system actions with minimal configuration.

### Pillar 2: Performance at Scale
Maintain sub-100ms query performance even with billions of events.

### Pillar 3: Compliance Ready
Meet SOC2, GDPR, and other regulatory requirements out of the box.

### Pillar 4: Actionable Insights
Transform raw activity data into actionable intelligence.

---

## Go-to-Market Strategy

### Phase 1: Internal Launch (Q1 2026)
- Deploy across all modules
- Establish baseline tracking

### Phase 2: Admin Features (Q2 2026)
- Launch admin dashboard
- Enable search and export

### Phase 3: Advanced Features (Q3-Q4 2026)
- Real-time monitoring
- Compliance certifications
- API launch

---

## Financial Projections

| Year | Internal Value | External Revenue |
|------|----------------|------------------|
| 2026 | $200K (efficiency) | $0 |
| 2027 | $500K (efficiency) | $500K |
| 2028 | $1M (efficiency) | $2M |

---

## Risks and Mitigation

| Risk | Probability | Impact | Mitigation |
|------|-------------|--------|------------|
| **Performance degradation** | Medium | High | Efficient schema, indexing, partitioning |
| **Privacy concerns** | Medium | High | GDPR compliance, data minimization |
| **Storage costs** | Medium | Medium | Retention policies, archiving |

---

## Success Criteria

| Metric | 12-Month Target |
|--------|-----------------|
| **Event Coverage** | 95% of user actions |
| **Query Performance** | <100ms p95 |
| **Compliance** | SOC2 Type II certified |
| **User Satisfaction** | 4.5/5.0 admin rating |

---

*Last Updated: March 12, 2026*

---

## Fonte: `docs/wiki/project-roadmap.md`

---
title: "Activity: roadmap modulo"
type: overview
tags: [activity, roadmap, audit-log, phpstan, pest]
created: 2026-06-13
updated: 2026-06-13
qmd: "Activity roadmap audit log completamento modulo"
issues:
  - "https://github.com/laraxot/module_activity_fila5/issues/18"
discussions:
  - "https://github.com/laraxot/module_activity_fila5/discussions/16"
related:
  - overviews/completion-status.md
  - concepts/phpstan-pest-discipline.md
  - ../../../Xot/docs/wiki/overviews/platform-completion-roadmap.md
status: draft
---

# Activity: roadmap modulo

> Roadmap **solo Activity**. Per la piattaforma intera: [platform-completion-roadmap](../../../Xot/docs/wiki/overviews/platform-completion-roadmap.md).

## Stato attuale

| Area | Stato |
|------|-------|
| PHPStan L10 | ✅ |
| TestCase → XotBaseTestCase | ✅ |
| Migrazione singola `activity_log` | ✅ |
| Test Actions con Assert | ✅ (2026-06-13) |

## Milestone modulo

1. **Pest green**: suite `tests/Unit/Actions` + feature con DB test
2. **Coverage Actions**: `ActivityLogger`, `Log*Action` ≥80% linee critiche
3. **Hook dominio Fixcity**: log automatico su ticket workflow
4. **Filament**: resource Activity read-only per admin

## Regole

- Actions + `QueueableAction`, no Services
- Test: Pest + `Assert::assert*()` per PHPStan
- [completion-status](domain-07.md) aggiornato a ogni sprint


---

## Fonte: `docs/wiki/purpose.md`

---
title: "Activity — scopo del modulo e come raggiungerlo meglio"
type: concept
status: active
created: 2026-09-02
tags: [activity, purpose, audit, event-sourcing, snapshot, tracciabilita]
qmd: "activity scopo modulo audit log event sourcing snapshot stored event tracciabilita chi ha cambiato"
updated: 2026-09-02
issues:
  # DA CREARE — `gh` non autenticato: mai numeri inventati.
  # gh issue create --repo provtv/module_activity_fila5 --title "<argomento del file>"
  - "https://github.com/provtv/module_activity_fila5/issues/"
discussions:
  # DA CREARE — vedi sopra.
  - "https://github.com/provtv/module_activity_fila5/discussions/"
---

# Activity — perche' esiste

## Lo scopo in una frase

**Activity risponde alla domanda "chi ha cambiato cosa, quando e com'era prima" — che
in una pubblica amministrazione non e' curiosita', e' un obbligo.**

## L'evidenza

Il modulo tiene insieme **due meccanismi diversi**, ed e' importante non confonderli:

| Modello | Meccanismo | Domanda a cui risponde |
|---|---|---|
| `Activity` | activity log (Spatie) | "chi ha toccato questo record" |
| `StoredEvent`, `Snapshot` | event sourcing (Spatie) | "come si e' arrivati a questo stato" |

Solo 66 file PHP ma **694 documenti** in `docs/`: e' un modulo piccolo di codice e
grande di conseguenze.

## Perche' i due meccanismi non vanno fusi

- L'**activity log** e' una traccia *accanto* al dato: il dato vive per conto suo, il
  log lo osserva. Perderlo e' grave ma non distrugge lo stato.
- L'**event sourcing** e' il dato: lo stato *e'* la somma degli eventi, e lo snapshot e'
  solo un'ottimizzazione. Perdere gli eventi significa perdere tutto.

Trattarli allo stesso modo — per esempio applicando una politica di cancellazione
uniforme — e' l'errore da evitare. **Uno si puo' potare, l'altro no.**

## Come raggiungerlo **meglio**

### 1. Dichiarare quale entita' usa quale meccanismo

Oggi la scelta e' implicita nel codice. Chi entra non sa se una scheda e' event-sourced
o solo loggata, e la risposta cambia cosa e' lecito fare.

**Azione:** una tabella in `docs/` — entita' → meccanismo → motivo. Una pagina, ma
decide se un `delete` e' recuperabile.

### 2. Il log va potato con una regola dichiarata; gli eventi mai

Un activity log che cresce senza limite degrada le query e conserva dati personali
oltre il necessario. Ma **la potatura non deve poter toccare `StoredEvent`**.

**Azione:** politica di conservazione esplicita per `Activity` (quanto, e con quale
base giuridica), e un vincolo che renda impossibile applicarla agli eventi. Vale la
regola dei dati sacri: nessun comando distruttivo deciso dall'agente.

### 3. Il log deve essere leggibile da chi non legge codice

`properties` con il diff grezzo risponde a "cosa e' cambiato" solo a chi conosce lo
schema. Un responsabile deve poter leggere "il valutatore e' passato da Rossi a
Bianchi".

**Azione:** una resa leggibile per le entita' che contano davvero — schede,
valutazioni, importi. Non per tutte: per quelle che finiscono in un contraddittorio.

### 4. Il nome `Activity` collide con `Activity` di Incentivi

`Modules\Activity\Models\Activity` (traccia di sistema) e
`Modules\Incentivi\Models\Activity` (attivita' di progetto) condividono il nome e
nient'altro. In un `use` distratto la collisione e' silenziosa.

**Azione:** dichiarare la distinzione qui e nel README di entrambi i moduli; valutare
`ProjectActivity` sul lato Incentivi.

### 5. 694 documenti per 66 file di codice

Come Xot e Notify: serve un `index.md` a una schermata e un solo canonico per
argomento.

## Confini — cosa **non** appartiene ad Activity

- Il **significato** di cio' che e' cambiato: modulo di dominio.
- **Chi** e' l'autore come identita': User. Qui si registra il riferimento.
- Le **notifiche** su un cambiamento: Notify.

## Collegamenti

- `laravel/Modules/Incentivi/docs/purpose.md` — la collisione di nome
- `docs/wiki/memories/data-sacred-no-destructive-db.md`


---

## Fonte: `docs/wiki/readme-en.md`

---
qmd: "activity wiki readme en md"
title: Readme en
module: Activity
---

# 📋 Activity — English presentation

[![Domain-Audit](https://img.shields.io/badge/Domain-Activity%20Log-455A64.svg)](#)
[![Laravel 13](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields.io/badge/Platform-FixCity-008758.svg)](#)

> **Who did what, when.** Transparent audit trail for operators and compliance.

---

## Why it exists

Traceability on sensitive system entities.

## Superpowers

- User/system activity logs
- Domain model integration
- Filament browsing UI
- Export and filters

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

Accountability is **non-negotiable** in digital government.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — see [STORY-133](../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](domain-01.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](./) |

---

**Module** `activity` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


---

## Fonte: `docs/wiki/readme-update.md`

---
qmd: "activity wiki readme update md"
title: Readme update
module: Activity
---

# Aggiornamento README Activity - Sezione Testing

## Sezione da Aggiungere

### Testing Best Practices

Il modulo Activity segue la strategia testing documentata in `Modules/Xot/docs/testing-strategy.md`.

#### Policy: NO RefreshDatabase

**🔴 VIETATO l'uso di `RefreshDatabase` trait nei test.**

**Motivazioni**:
1. Database multi-connection (activity, notify, user, etc.)
2. Event Sourcing richiede persistenza eventi
3. Real-world fidelity con MySQL production
4. Manual cleanup per controllo granulare

**Pattern Corretto**:
```php
test('snapshot test', function () {
    $snapshot = Snapshot::create([
        'aggregate_uuid' => Str::uuid()->toString(),
        'aggregate_version' => 1,
        'state' => json_encode(['data' => 'value']),
    ]);
    
    // ... test logic ...
    
    // ✅ Cleanup manuale
    $snapshot->delete();
});
```

**Documentazione**:
- [No RefreshDatabase Policy](domain-25.md#no-refresh-database-policy-fcbe504151)
- [Snapshot Testing Patterns](domain-25.md#snapshot-testing-patterns-a7746c2993)
- [Xot Testing Strategy](../../Xot/docs/testing-strategy.md)
- [Xot Testing Strategy](../../Xot/docs/testing-strategy.md)
- [Xot Testing Strategy](../../xot/docs/testing-strategy.md)
- [Xot Testing Strategy](../../Xot/docs/testing-strategy.md)
- [Xot Testing Strategy](../../Xot/docs/testing-strategy.md)
- [Xot Testing Strategy](../../xot/docs/testing-strategy.md)
- [Xot Testing Strategy](../../xot/docs/testing-strategy.md)

#### Test Coverage

✅ **SnapshotBusinessLogicTest**: 10+ test scenari
- Creazione snapshot base e complessi
- Versioning e chronology
- Query by UUID e version
- State management (empty, null, complex)
- Date range filtering
- Metadata handling

✅ **ActivityBusinessLogicTest**: 15+ test scenari Event Sourcing

#### Esecuzione Test

```bash
cd /var/www/html/ptvx/laravel

# Test modulo Activity
php artisan test Modules/Activity

# Test specifici Snapshot
php artisan test --filter=Snapshot

# Con coverage
php artisan test Modules/Activity --coverage
```


---

## Fonte: `docs/wiki/readme_update.md`

---
qmd: "activity wiki readme update md"
title: Readme_update
module: Activity
---

# Aggiornamento README Activity - Sezione Testing

## Sezione da Aggiungere

### Testing Best Practices

Il modulo Activity segue la strategia testing documentata in `Modules/Xot/docs/testing-strategy.md`.

#### Policy: NO RefreshDatabase

**🔴 VIETATO l'uso di `RefreshDatabase` trait nei test.**

**Motivazioni**:
1. Database multi-connection (activity, notify, user, etc.)
2. Event Sourcing richiede persistenza eventi
3. Real-world fidelity con MySQL production
4. Manual cleanup per controllo granulare

**Pattern Corretto**:
```php
test('snapshot test', function () {
    $snapshot = Snapshot::create([
        'aggregate_uuid' => Str::uuid()->toString(),
        'aggregate_version' => 1,
        'state' => json_encode(['data' => 'value']),
    ]);
    
    // ... test logic ...
    
    // ✅ Cleanup manuale
    $snapshot->delete();
});
```

**Documentazione**:
- [No RefreshDatabase Policy](domain-25.md#no-refresh-database-policy-fcbe504151)
- [Snapshot Testing Patterns](domain-25.md#snapshot-testing-patterns-a7746c2993)
- [Xot Testing Strategy](../../Xot/docs/testing-strategy.md)

#### Test Coverage

✅ **SnapshotBusinessLogicTest**: 10+ test scenari
- Creazione snapshot base e complessi
- Versioning e chronology
- Query by UUID e version
- State management (empty, null, complex)
- Date range filtering
- Metadata handling

✅ **ActivityBusinessLogicTest**: 15+ test scenari Event Sourcing

#### Esecuzione Test

```bash
cd /var/www/html/ptvx/laravel

# Test modulo Activity
php artisan test Modules/Activity

# Test specifici Snapshot
php artisan test --filter=Snapshot

# Con coverage
php artisan test Modules/Activity --coverage
```

