# operations-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/qmd-setup.md`

---
title: "QMD Setup — Module Activity"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [qmd, search, docs, performance]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
qmd: "qmd setup per module **activity** activity"
---

# QMD Setup per Module **Activity**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in  che include:

```yaml
collection:
  name: fixcity
  source: docs/wiki  # Include tutti i moduli
  
paths:
  include:
    - docs/wiki/rules/**/*.md
    - docs/wiki/skills/**/*.md
    - docs/wiki/commands/**/*.md
    - docs/wiki/memories/**/*.md
    - ./laravel/Modules/Activity/docs/wiki/**/*.md  # ← Questo modulo
```

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
```bash
qmd search "<topic>" -c Activity
# Cerca solo in ./laravel/Modules/Activity/docs/wiki/
```

**Ricerca globale** (tutto il progetto):
```bash
qmd search "<topic>"
# Cerca in docs/wiki/ + tutti i moduli
```

### Cache Location

- **Cache path**: ${HOME}/.cache/qmd-cache/
- **Fuori dal repo**: ✅ OK — non committata
- **Pulizia cache**: `rm -rf ~/.cache/qmd-cache/`

### Performance Tips

1. **Rebuild index dopo modifiche**:
```bash
qmd index rebuild --force
```

2. **Usa -c per limitare scope**:
```bash
qmd search "form" -c Activity   # Solo questo modulo
```

3. **Evita query troppo generiche** — più specifico = risultati migliori

## Integrazione con l'On-Demand Pattern

```mermaid
graph TD
    A[Task Trigger] --> B{Consult<br/>Trigger Map}
    B -->|Match| C[Load Specific File]
    B -->|No Match| D[qmd Search]
    D --> E[BM25 Retrieval]
    E --> C
    C --> F[Apply Rule/Skill]
```

## Troubleshooting

| Problema | Soluzione |
|----------|-----------|
| Risultati non aggiornati | `qmd index rebuild --force` |
| Ricerca lenta | Limita con `-c Activity` |
| Cache corrotta | `rm -rf ~/.cache/qmd-cache/` |

## Riferimenti

- [Global QMD Config](../qmd.md) (root docs)
- [Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](architecture-01.md)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*


---

## Fonte: `docs/troubleshooting/properties-vuote-activity-log.md`

---
title: "Troubleshooting: Properties Vuote in Activity Log"
qmd: "activity troubleshooting properties vuote activity log md"
type: note
tags: [documentation]
---

# Troubleshooting: Properties Vuote in Activity Log

## Problema

Le attività vengono create correttamente (description='updated', subject registrato), ma le **properties sono VUOTE** - non vengono salvati i dati dei campi modificati.

## Sintomo

```php
$activity = Activity::latest()->first();
echo $activity->description;  // "updated" ✅ OK
echo $activity->subject_type;  // "Modules\..." ✅ OK
print_r($activity->properties);  // [] ❌ VUOTO!
```

**Risultato**: Non puoi vedere QUALI campi sono stati modificati e quali erano i valori vecchi/nuovi.

## Causa Radice

### Configurazione Incompleta in `getActivitylogOptions()`

Il trait `LogsActivity` richiede configurazione esplicita di **QUALI campi tracciare**.

#### ❌ Configurazione ERRATA (Properties Vuote)

```php
// Modules/Ptv/app/Models/BaseScheda.php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        // ->logOnly(['field1', 'field2'])  ← COMMENTATO!
        ->logOnlyDirty();  // ← Da solo NON basta!
}
```

**Problema**: `->logOnlyDirty()` dice "traccia solo campi modificati", ma se non specifichi QUALI campi con `->logOnly()` o `->logAll()`, non traccia NULLA!

#### ✅ Configurazione CORRETTA (Properties Complete)

```php
// Modules/Ptv/app/Models/BaseScheda.php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logAll()  // ← Traccia TUTTI i campi fillable
        ->logOnlyDirty()  // ← Solo campi modificati
        ->dontSubmitEmptyLogs();  // ← Non salvare log senza modifiche
}
```

O se vuoi tracciare solo campi specifici:

```php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logOnly(['stabi', 'coordinamento', 'responsabilita', 'tot'])  // ← Campi specifici
        ->logOnlyDirty()
        ->dontSubmitEmptyLogs();
}
```

## Analisi Approfondita

### Comportamento LogOptions::defaults()

Secondo [documentazione Spatie Activity Log](https://github.com/spatie/laravel-activitylog):

```php
LogOptions::defaults()
```

Equivale a:

```php
return LogOptions::make()
    ->logFillable()  // ← Traccia campi fillable MA solo se esplicitato!
    ->logOnlyDirty()  // ← Solo campi dirty
    ->dontSubmitEmptyLogs();  // ← Non salvare log vuoti
```

**MA** il problema è che `defaults()` **NON attiva automaticamente** il logging di tutti i campi!

### Cosa Serve per Tracciare Campi

Per tracciare i cambiamenti effettivi serve UNO di questi:

1. **`->logAll()`**: Traccia TUTTI gli attributi
2. **`->logFillable()`**: Traccia solo campi $fillable
3. **`->logOnly(['field1', 'field2'])`**: Traccia campi specifici

**SENZA** uno di questi, le properties saranno vuote anche con `->logOnlyDirty()`.

### Spiegazione Tecnica

```php
// Scenario attuale:
->logOnlyDirty()  // "Traccia solo campi modificati"

// MA quali campi? Nessuno specificato!
// Risultato: [] (properties vuote)

// Fix:
->logAll()  // "Traccia tutti i campi"
->logOnlyDirty()  // "Ma solo quelli modificati"

// Risultato: Properties con old/attributes complete!
```

## Soluzione Step-by-Step

### Soluzione 1: Tracciare Tutti i Campi (Raccomandato per Audit)

```php
// Modules/Ptv/app/Models/BaseScheda.php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logAll()  // ← AGGIUNGERE QUESTO
        ->logOnlyDirty()
        ->dontSubmitEmptyLogs();
}
```

**Pro**:
- ✅ Traccia tutte le modifiche
- ✅ Audit trail completo
- ✅ Facile debug

**Contro**:
- ⚠️ Più dati salvati (ma solo campi dirty)
- ⚠️ Potrebbe includere campi sensibili

### Soluzione 2: Tracciare Solo Campi Business-Critical

```php
// Modules/Ptv/app/Models/BaseScheda.php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logOnly([
            'stabi',
            'repar',
            'anno',
            'coordinamento',
            'responsabilita',
            'complessita',
            'tot',
            'ha_diritto',
            'valutatore_id',
        ])
        ->logOnlyDirty()
        ->dontSubmitEmptyLogs();
}
```

**Pro**:
- ✅ Traccia solo campi rilevanti
- ✅ Meno dati salvati
- ✅ Focus su business logic

**Contro**:
- ⚠️ Campi non listati non vengono tracciati

### Soluzione 3: Override in IndennitaResponsabilita

Se BaseScheda è condivisa da molti modelli e non vuoi modificarla:

```php
// Modules/IndennitaResponsabilita/app/Models/IndennitaResponsabilita.php
use Spatie\Activitylog\LogOptions;

class IndennitaResponsabilita extends BaseScheda
{
    /**
     * Override configurazione Activity Log.
     *
     * Specifica esplicitamente i campi da tracciare per questo modello.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'stabi',
                'repar',
                'coordinamento',
                'responsabilita',
                'complessita',
                'tot',
                'ha_diritto',
                'valutatore_id',
                'valore_economico_attribuito',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('indennita_responsabilita');
    }
}
```

## Test di Verifica

### Test Manuale

```bash
cd laravel
php artisan tinker
```

```php
use Modules\IndennitaResponsabilita\Models\IndennitaResponsabilita;
use Spatie\Activitylog\Models\Activity;

// Modifica record
$record = IndennitaResponsabilita::first();
$record->stabi = 999;
$record->coordinamento = 5;
$record->save();

// Verifica activity
$activity = Activity::latest()->first();
print_r($activity->properties->toArray());

// DEVE mostrare:
// [
//     'attributes' => ['stabi' => 999, 'coordinamento' => 5, ...],
//     'old' => ['stabi' => 510, 'coordinamento' => 3, ...]
// ]
```

### Test Automatico Pest

```php
// tests/Feature/Models/IndennitaResponsabilitaActivityLogTest.php

test('activity log saves field changes in properties', function () {
    $record = IndennitaResponsabilita::factory()->create([
        'stabi' => 100,
        'coordinamento' => 1,
    ]);

    $record->update([
        'stabi' => 200,
        'coordinamento' => 2,
    ]);

    $activity = Activity::latest()->first();

    expect($activity->properties)
        ->not->toBeEmpty('Properties non devono essere vuote!')
        ->toHaveKey('attributes')
        ->toHaveKey('old');

    expect($activity->properties['attributes'])
        ->toHaveKey('stabi')
        ->toHaveKey('coordinamento');

    expect($activity->properties['attributes']['stabi'])->toBe(200);
    expect($activity->properties['old']['stabi'])->toBe(100);
});
```

## Problemi Correlati

### Connessioni Database Multiple

**Attenzione**: Il modello usa `protected $connection = 'indennita_responsabilita'` mentre Activity Log usa connessione `'activity'`.

**Verificare** che entrambe le connessioni siano configurate correttamente:

```php
// config/database.php
'connections' => [
    'activity' => [
        'driver' => 'mysql',
        'host' => env('DB_HOST_ACTIVITY', '127.0.0.1'),
        // ...
    ],
    'indennita_responsabilita' => [
        'driver' => 'mysql',
        'host' => env('DB_HOST_INDENNITA', '127.0.0.1'),
        // ...
    ],
],
```

### Eventi Eloquent Silenzati

Se usi `Model::withoutEvents()` o disabiliti observers, Activity Log non funzionerà:

```php
// ❌ Questo NON crea activity
IndennitaResponsabilita::withoutEvents(function () {
    $record->update(['stabi' => 999]);
});

// ✅ Questo crea activity
$record->update(['stabi' => 999]);
```

## Best Practice

### 1. Specifica Sempre Campi da Tracciare

```php
// ✅ SEMPRE specificare logOnly() o logAll()
->logAll()  // Tutti i campi
// OPPURE
->logOnly(['field1', 'field2'])  // Campi specifici
```

### 2. Usa logOnlyDirty per Performance

```php
->logOnlyDirty()  // Traccia solo campi effettivamente modificati
```

### 3. Non Salvare Log Vuoti

```php
->dontSubmitEmptyLogs()  // Non salvare se nessun campo è cambiato
```

### 4. Escludi Campi Sensibili

```php
->logAll()
->logExcept(['password', 'remember_token', 'api_token'])
```

### 5. Usa Log Name per Categorizzazione

```php
->useLogName('indennita_responsabilita')  // Categorizza i log
```

## Collegamenti

### Documentazione Spatie
- [Spatie Activity Log - GitHub](https://github.com/spatie/laravel-activitylog)
- [Spatie Docs - Logging Options](https://spatie.be/docs/laravel-activitylog/v4/advanced-usage/logging-model-events)

### Documentazione Interna
- [Activity Module - README](domain-01.md)
- [BaseScheda Configuration](../../Ptv/docs/models/base-scheda-activity-log.md)
- [IndennitaResponsabilita Integration](../../IndennitaResponsabilita/docs/activity-log-integration.md)
- [Activity Module - README](domain-01.md)
- [BaseScheda Configuration](../../ptv/docs/models/base-scheda-activity-log.md)
- [IndennitaResponsabilita Integration](../../indennitaresponsabilita/docs/activity-log-integration.md)

---

**

**Ultimo aggiornamento**: 27 Ottobre 2025

**Severità**: Media (funziona ma properties vuote)
**Soluzione**: Aggiungere `->logAll()` o `->logOnly()` in getActivitylogOptions()

---

## Fonte: `docs/wiki/troubleshooting/git-merge-conflict-inventory-.md`

---
title: "git merge conflict inventory (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded git-merge-conflict-inventory-.md"
superseded_by: "./git-merge-conflict-inventory.md"
---

# git merge conflict inventory

Stub alias post-strip data/timestamp. Canonico: [./git-merge-conflict-inventory.md](operations-01.md).


---

## Fonte: `docs/wiki/troubleshooting/git-merge-conflict-inventory-april.md`

---
title: "Git Conflict Inventory"
type: guide
qmd: "git merge conflict inventory april"
---
# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/Activity
- Files with conflict markers: 21

## Files

- docs/anti-pattern-model-env-hack.md
- docs/archive/module-analysis.md
- docs/business-logic-analysis-1.md
- docs/business-logic-analysis.md
- docs/business-logic.md
- docs/coverage-full.md
- docs/dual-label-chart-widget-implementation.md
- docs/env-development-configuration.md
- docs/errori/subject-id-causer-id-uuid-migration-fix.md
- docs/filament-5-nested-resources-complete-guide.md
- docs/filament/archive/filament-v4-icon-size-fix.md
- docs/filament/filament-v4-icon-size-fix.md
- docs/index.md
- docs/jpgraph-class-reference-comprehensive-analysis.md
- docs/module.md
- docs/nested-resources.md
- docs/prd.md
- docs/roadmap/README.md
- docs/roadmap/legacy/legacy-roadmap-vision.md
- docs/simplechartwidget-quality-analysis.md
- docs/testing.md

## Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.


---

## Fonte: `docs/wiki/troubleshooting/git-merge-conflict-inventory.md`

---
title: "Git Conflict Inventory"
qmd: "activity wiki troubleshooting git merge conflict inventory md"
type: note
tags: [documentation]
created: 2026-04-28
---

# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/Activity
- Files with conflict markers: 21

## Files

- docs/anti-pattern-model-env-hack.md
- docs/archive/module-analysis.md
- docs/business-logic-analysis-1.md
- docs/business-logic-analysis.md
- docs/business-logic.md
- docs/coverage-full.md
- docs/dual-label-chart-widget-implementation.md
- docs/env-development-configuration.md
- docs/errori/subject-id-causer-id-uuid-migration-fix.md
- docs/filament-5-nested-resources-complete-guide.md
- docs/filament/archive/filament-v4-icon-size-fix.md
- docs/filament/filament-v4-icon-size-fix.md
- docs/index.md
- docs/jpgraph-class-reference-comprehensive-analysis.md
- docs/module.md
- docs/nested-resources.md
- docs/prd.md
- docs/roadmap/README.md
- docs/roadmap/legacy/legacy-roadmap-vision.md
- docs/simplechartwidget-quality-analysis.md
- docs/testing.md

## Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.

---

## Contenuto unito da `git-merge-conflict-inventory.md`

# git merge conflict inventory

Stub alias post-strip data/timestamp. Canonico: [./git-merge-conflict-inventory.md](operations-01.md).


---

## Fonte: `docs/wiki/troubleshooting/git-push-dual-remote.md`

---
title: "Git push dual-remote Activity (shallow + divergenza laraxot/provtv)"
type: rule
module: Activity
tags: [git, push, shallow, dual-remote, multi-org, activity, forward-only]
created: 2026-07-22
updated: 2026-07-22
qmd: "Activity module_activity_fila5 push deepen no-thin merge provtv laraxot"
issues:
  - https://github.com/provtv/module_activity_fila5/issues/15
discussions:
  - https://github.com/provtv/base_ptv_fila5/discussions/204
related:
  - "../reference/raccolta-funzionalita-parte-a.md#multi-org-sync-laraxot-provtv-95a6ff3265"
  - "../reference/raccolta-strumenti.md#git-multi-org-sync-handoff-caa8b356a5"
  - "../reference/raccolta-funzionalita-parte-b.md#second-brain-b687e71ed3"
  - "../../../../UI/docs/wiki/troubleshooting/git-push-lfs-missing-objects.md"
status: draft
---

# Git push dual-remote: modulo Activity

## Perché

`Modules/Activity` è un repo git indipendente con due remote:

- `laraxot` → `laraxot/module_activity_fila5`
- `provtv` → `provtv/module_activity_fila5`

Scopo: tip `dev` **identico** su entrambi (ahead/behind `0 0`), senza force e senza rewrite.

## Come è stato corretto (2026-07-22)

Tip finale: **`25ac1e70`** (`merge: allinea provtv/dev in Activity (dual-remote, forward-only)`).

### Sintomi

1. Clone **shallow** → conteggi ahead/behind falsi (es. “ahead 1177”) e rischio `did not receive expected object`.
2. `laraxot/dev` e `provtv/dev` **divergenti** (commit paralleli con stesso messaggio, SHA diversi) → `non-fast-forward`.
3. Push FF su un solo remote lasciava l’altro dietro.
4. Race multi-agente: i tip cambiano in corsa: sempre re-fetch prima di agire.

### Fix (ordine)

```bash
cd laravel/Modules/Activity

# 1) Storia completa
git fetch laraxot --deepen=2000
git fetch provtv --deepen=2000
# oppure: git fetch --unshallow

# 2) Allinea locale a un remote (qui: laraxot già a posto)
git fetch laraxot && git status -sb
# vs laraxot: 0 0

# 3) Integra l’altro org (forward-only: NO rebase cieco, NO force)
git merge provtv/dev -m "merge: allinea provtv/dev in Activity (dual-remote, forward-only)"
# conflitti: risolvere a mano; tip↔tip aveva solo fix quality-gate minori

# 4) Push pack completo su entrambi
git -c pack.useSparse=false push --no-thin laraxot HEAD:dev
git -c pack.useSparse=false push --no-thin provtv HEAD:dev

# 5) Verifica
git fetch laraxot && git fetch provtv
git rev-list --left-right --count laraxot/dev...HEAD   # 0 0
git rev-list --left-right --count provtv/dev...HEAD    # 0 0
```

### Esito

| Remote | Dopo |
|--------|------|
| `laraxot/dev` | `25ac1e70` |
| `provtv/dev` | `25ac1e70` |

Verifica sessione: entrambi **Everything up-to-date**. Niente LFS in questo modulo (`git lfs ls-files` = 0). Per LFS vedi playbook UI.

### Cosa non fare

- `git push --force` / `reset --soft` / `git restore` per “aggiustare”
- Push su un solo remote lasciando tip divergenti
- Fidarsi dei conteggi “ahead N” su clone shallow senza deepen
- Rebase cieco tra org quando ci sono commit paralleli omonimi

## Cross-reference

- Multi-org: [../../multi-org-sync-laraxot-provtv.md](domain-12.md#multi-org-sync-laraxot-provtv-95a6ff3265)
- Handoff: [../../git-multi-org-sync-handoff.md](domain-22.md#git-multi-org-sync-handoff-caa8b356a5)
- LFS / `--no-thin` (UI SSoT): [../../../../UI/docs/wiki/troubleshooting/git-push-lfs-missing-objects.md](../../../../UI/docs/wiki/troubleshooting/git-push-lfs-missing-objects.md)
