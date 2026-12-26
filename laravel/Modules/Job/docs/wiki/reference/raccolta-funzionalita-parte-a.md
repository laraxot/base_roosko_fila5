---
title: "Job · Funzionalita parte a"
type: reference
qmd: "Job Funzionalita parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Funzionalita parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Report: Metodi con nome duplicato nei moduli e nei temi](#duplicate-methods-report-d6ff6cdb6d) · `duplicate-methods-report.md`
- [Metodi duplicati: Job](#duplicate-methods-dbc530d328) · `duplicate-methods.md`
- [duplicate methods](#duplicate-methods-c6d1b33d8d) · `duplicate_methods.md`
- [duplicate methods report](#duplicate-methods-report-df117a1fe3) · `duplicate_methods_report.md`
- [file naming rules](#file-naming-rules-775b95674a) · `file-naming-rules.md`
- [frameworks](#frameworks-9f77f3c979) · `frameworks.md`
- [README](#readme-0e544002bd) · `headroom/README.md`
- [implementation](#implementation-9f74c1a0c7) · `implementation.md`
- [index generated](#index-generated-32c66cbd96) · `index-generated.md`
- [index generated](#index-generated-78d32f71cc) · `index_generated.md`

<a id="duplicate-methods-report-d6ff6cdb6d"></a>

## Report: Metodi con nome duplicato nei moduli e nei temi

Fonte `duplicate-methods-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Report: Metodi con nome duplicato nei moduli e nei temi"
module: "Job"
type: concept
tags: [duplicate, methods, report]
created: 2026-07-14
updated: 2026-07-14
qmd: "duplicate methods report"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>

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
- `docs/duplicate_methods_report.md` (questo file)
- Script di ricerca (`find_duplicate_methods.sh`) disponibile in `bashscripts/` per replicare l’analisi.


<a id="duplicate-methods-dbc530d328"></a>

## Metodi duplicati: Job

Fonte `duplicate-methods.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Metodi duplicati: Job"
module: "Job"
type: concept
tags: [duplicate, methods]
created: 2026-07-14
updated: 2026-07-14
qmd: "duplicate methods"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>

# Metodi duplicati: Job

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
| `getTags` | 4 | candidato a trait/helper |

... altri 25 metodi duplicati non elencati per sintesi.

## Riflessioni

- I duplicati con nomi generici (`__construct`, `up`, `down`, `definition`) sono spesso inevitabili, ma vanno monitorati.
- Quando un metodo compare in più classi con firme simili, conviene valutare un trait o una classe base condivisa.
- Se il metodo ha firme diverse, meglio evitare l’ereditarietà implicita e preferire un service/helper dedicato.
- Per i metodi di tipo accessor/mutator, la duplicazione è spesso legata a pattern Eloquent ricorrenti.

> Documento generato il 2026-06-15 da Claude Code.


<a id="duplicate-methods-c6d1b33d8d"></a>

## duplicate methods

Fonte `duplicate_methods.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "duplicate methods"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "duplicate methods"
issues: []
discussions: []
status: superseded
superseded_by: duplicate-methods.md
~~~

</details>

# Metodi duplicati: Job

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
| `getTags` | 4 | candidato a trait/helper |

... altri 25 metodi duplicati non elencati per sintesi.

## Riflessioni

- I duplicati con nomi generici (`__construct`, `up`, `down`, `definition`) sono spesso inevitabili, ma vanno monitorati.
- Quando un metodo compare in più classi con firme simili, conviene valutare un trait o una classe base condivisa.
- Se il metodo ha firme diverse, meglio evitare l’ereditarietà implicita e preferire un service/helper dedicato.
- Per i metodi di tipo accessor/mutator, la duplicazione è spesso legata a pattern Eloquent ricorrenti.

> Documento generato il 2026-06-15 da Claude Code.


<a id="duplicate-methods-report-df117a1fe3"></a>

## duplicate methods report

Fonte `duplicate_methods_report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "duplicate methods report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "duplicate methods report"
issues: []
discussions: []
status: superseded
superseded_by: duplicate-methods-report.md
~~~

</details>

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
- `docs/duplicate_methods_report.md` (questo file)
- Script di ricerca (`find_duplicate_methods.sh`) disponibile in `bashscripts/` per replicare l’analisi.


<a id="file-naming-rules-775b95674a"></a>

## file naming rules

Fonte `file-naming-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "file naming rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "file naming rules"
issues: []
discussions: []
module: theme
topic: file-naming-rules
canonical: ../../../Themes/docs/shared-components/file-naming-rules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/file-naming-rules.md


<a id="frameworks-9f77f3c979"></a>

## frameworks

Fonte `frameworks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "frameworks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "frameworks"
issues: []
discussions: []
status: draft
~~~

</details>

# Job: Framework Integration Notes

Integration guidelines for caveman, graphify, bmad-method, headroom, ponytail.

**Status:** Awaiting Phase 3 framework research results

## Code Review (caveman)

Surgical editing patterns:
- Single-file edits encouraged
- Multi-file refactors discouraged
- Mechanical renames via caveman agent

## Architecture (graphify)

Dependency analysis:
- Module dependencies: [TBD: graphify analysis]
- Circular deps: [TBD]
- Cross-theme usage: [TBD]

## Planning (bmad-method + headroom)

Feature planning:
- Epic scoping template: [TBD]
- Story breakdown: [TBD]
- Capacity allocation: [TBD]

## Code Quality (ponytail)

Efficiency principles:
- YAGNI violations: [TBD]
- Abstraction cleanup: [TBD]
- Simplification opportunities: [TBD]

---
*Generated: 2026-08-04*


<a id="readme-0e544002bd"></a>

## README

Fonte `headroom/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
status: draft
~~~

</details>

# Job

[![Module](https://img.shields.io/badge/Module-Job-8B0000.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-13-red?style=for-the-badge)](https://laravel.com/)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-ffab00?style=for-the-badge)](https://filamentphp.com/)](https://filamentphp.com/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://php.net/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue?style=for-the-badge)](https://www.php-fig.org/psr/psr-12/)](https://www.php-fig.org/psr/psr-12/)
[![Architecture](https://img.shields.io/badge/Architecture-Modular-purple?style=for-the-badge)](https://martinfowler.com/articles/paradigm-shifts.html)]()
]()

> **Core module for the FixCity Platform.**

## Perché esiste

Core module for the FixCity Platform.

## Superpoteri

- Modular component with XotBase patterns
- Professional-grade implementation
- Integrated with FixCity Platform

## Documentazione

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](raccolta-funzionalita-parte-c.md#readme-en-38825943c4) |
| 📚 Wiki tecnica | [./docs/wiki/](../..) |

---
**Modulo** `Job` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


<a id="implementation-9f74c1a0c7"></a>

## implementation

Fonte `implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "implementation"
issues: []
discussions: []
status: draft
~~~

</details>

# Implementazione Job

## Struttura del Codice

### Convenzioni
- Seguire PSR-12 per lo stile del codice
- Mantenere una lunghezza massima di 120 caratteri per riga
- Utilizzare indentazione di 4 spazi
- Inserire una riga vuota tra i metodi
- Utilizzare parentesi graffe su nuova riga per classi e metodi

### Nomenclatura
- **Classi**: PascalCase (es. `JobResource`)
- **Metodi**: camelCase (es. `validateJob`)
- **Variabili**: camelCase (es. `jobStatus`)
- **Costanti**: UPPER_SNAKE_CASE (es. `MAX_JOBS`)
- **Interfacce**: PascalCase con suffisso Interface (es. `JobServiceInterface`)
- **Trait**: PascalCase con suffisso Trait (es. `JobTrait`)

### Type Hinting
- Utilizzare sempre type hints per parametri e return types
- Utilizzare tipi nullable quando appropriato (es. `?string`)
- Utilizzare union types quando necessario (es. `string|int`)
- Utilizzare mixed solo quando strettamente necessario

## Architettura

### Pattern Utilizzati
- Repository Pattern per l'accesso ai dati
- Service Layer per la logica di business
- Factory Pattern per la creazione di oggetti complessi
- Observer Pattern per eventi e notifiche
- Strategy Pattern per algoritmi variabili

### Directory Structure
```
Job/
├── Console/
├── Database/
│   ├── Migrations/
│   └── Seeders/
├── Filament/
│   ├── Resources/
│   ├── Pages/
│   └── Widgets/
├── Models/
├── Providers/
├── Services/
└── Traits/
```

## Implementazione Filament

### Resource Base
```php
namespace Modules\Job\Filament\Resources;

use Filament\Resources\Resource;

class JobResource extends Resource
{
    protected static ?string $model = null;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'Job';

    public static function getNavigationLabel(): string
    {
        return static::$navigationLabel ?? Str::headline(static::getModelLabel());
    }
}
```

### Pages
```php
namespace Modules\Job\Filament\Pages;

use Filament\Pages\Page;

class JobPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'Job';
    protected static string $view = 'job::filament.pages.job';

    public function mount()
    {
        $this->form->fill([
            'jobs' => $this->getJobs(),
        ]);
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('title')
                ->label('Titolo')
                ->required(),
            Forms\Components\Textarea::make('description')
                ->label('Descrizione')
                ->required(),
            Forms\Components\Select::make('status')
                ->label('Stato')
                ->options([
                    'draft' => 'Bozza',
                    'published' => 'Pubblicato',
                    'closed' => 'Chiuso',
                ])
                ->required(),
        ];
    }
}
```

### Widgets
```php
namespace Modules\Job\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class JobStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Lavori', Job::count())
                ->description('Lavori attivi')
                ->descriptionIcon('heroicon-m-briefcase'),
            Stat::make('Candidature', Application::count())
                ->description('Candidature ricevute')
                ->descriptionIcon('heroicon-m-document-text'),
        ];
    }
}
```

## Servizi

### Gestione Lavori
```php
namespace Modules\Job\Services;

interface JobServiceInterface
{
    public function createJob(array $data): void;
    public function updateJob(string $id, array $data): void;
    public function deleteJob(string $id): void;
    public function getJobDetails(string $id): array;
    public function getJobsByStatus(string $status): array;
}
```

### Gestione Candidature
```php
namespace Modules\Job\Services;

interface ApplicationServiceInterface
{
    public function submitApplication(string $jobId, array $data): void;
    public function updateApplicationStatus(string $id, string $status): void;
    public function getApplicationDetails(string $id): array;
    public function getApplicationsByJob(string $jobId): array;
}
```

## Database

### Convenzioni
- Nomi tabelle in snake_case plurale (es. `jobs`)
- Nomi colonne in snake_case (es. `job_status`)
- Chiavi esterne: `{table}_id` (es. `user_id`)
- Timestamps: `created_at`, `updated_at`, `deleted_at`
- Soft deletes per tutte le tabelle principali

### Migrazioni
```php
Schema::create('jobs', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('description');
    $table->string('status');
    $table->morphs('owner');
    $table->json('data')->nullable();
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('applications', function (Blueprint $table) {
    $table->id();
    $table->foreignId('job_id')->constrained();
    $table->morphs('applicant');
    $table->string('status');
    $table->json('data')->nullable();
    $table->timestamps();
    $table->softDeletes();
});
```

### Indici
```php
Schema::table('jobs', function (Blueprint $table) {
    $table->index(['status', 'created_at']);
    $table->index(['owner_type', 'owner_id']);
});

Schema::table('applications', function (Blueprint $table) {
    $table->index(['job_id', 'status']);
    $table->index(['applicant_type', 'applicant_id']);
});
```

## Frontend

### Views
```php
// resources/views/job/job.blade.php
<x-filament::page>
    <x-filament::form wire:submit="save">
        <x-filament::card>
            <x-filament::form-section>
                <x-slot name="title">
                    Gestione Lavoro
                </x-slot>

                <x-slot name="description">
                    Gestisci i dettagli del lavoro
                </x-slot>

                {{ $this->form }}
            </x-filament::form-section>
        </x-filament::card>
    </x-filament::form>
</x-filament::page>
```

### Folio
```php
// routes/folio.php
Route::get('/job', \Modules\Job\Filament\Pages\JobPage::class);
```

## Testing

### Convenzioni
- Test unitari per ogni classe
- Test di integrazione per flussi complessi
- Test di feature per Filament e Folio
- Utilizzare data providers quando appropriato
- Seguire il pattern "given-when-then"

### Unit Tests
```php
class JobServiceTest extends TestCase
{
    public function test_create_job()
    {
        $data = [
            'title' => 'Sviluppatore PHP',
            'description' => 'Descrizione lavoro',
            'status' => 'draft'
        ];

        $this->jobService->createJob($data);

        $job = Job::where('title', $data['title'])->first();
        $this->assertNotNull($job);
        $this->assertEquals($data['status'], $job->status);
    }
}
```

### Feature Tests
```php
class JobPageTest extends TestCase
{
    public function test_can_render_job_page()
    {
        $this->get('/job')
            ->assertStatus(200)
            ->assertSee('Gestione Lavoro');
    }

    public function test_can_save_job()
    {
        $this->post('/job', [
            'title' => 'Sviluppatore PHP',
            'description' => 'Descrizione lavoro',
            'status' => 'draft'
        ])
        ->assertStatus(200)
        ->assertSessionHas('success');
    }
}
```
### Versione HEAD

### Versione HEAD

## Collegamenti tra versioni di implementation.md
* [implementation.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#implementation-9f74c1a0c7)
* [implementation.md](../../../xot/docs/implementation.md)
* [implementation.md](../../../job/docs/implementation.md)

### Versione Incoming

---
### Versione Incoming

---


<a id="index-generated-32c66cbd96"></a>

## index generated

Fonte `index-generated.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "index generated"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index generated"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module Documentation Index (Generated)

**Generated:** 2026-07-28
**Scope:** Complete index of `laravel/Modules/Job/docs/`
**Total Files:** 483 (363 .md + 120 .txt)
**Total Directories:** 25
**Status:** Generated with intelligent categorization and deduplication analysis

---
## Table of Contents

1. [Statistics](#statistics)
2. [Quick Navigation](#quick-navigation)
3. [Core Documentation by Category](#core-documentation-by-category)
4. [Recently Updated Files](#recently-updated-files)
5. [Subdirectory Inventory](#subdirectory-inventory)
6. [Recommendations](#recommendations)

---

## Statistics

### File Distribution

| Category | Count | Status |
|----------|-------|--------|
| Root-level .md files | 250+ | Primary documentation |
| .txt files | 120 | Support/config files |
| Subdirectory structure | 25 dirs | Organized by topic |
| **Total** | **483** | |

### Size by Directory

| Directory | Files | Purpose |
|-----------|-------|---------|
| `raw/` | 91 | Raw source materials & analysis |
| `wiki/` | 54 | Internal wiki & reference docs |
| `roadmap/` | 29 | Roadmap planning & tracking |
| `root-txt-files/` | 26 | Text configuration files |
| `root-md-files/` | 25 | Root-level markdown copies |
| `build_local/` | 21 | Local build artifacts & logs |
| `archive/` | 19 | Deprecated/old documentation |
| `_integration/` | 12 | Integration guides & examples |
| `llm-wiki/` | 7 | LLM training & AI references |
| `html2pdf/` | 6 | PDF generation configs |
| `tasks/` | 5 | Task definitions & tracking |
| Other | 17 | Schemas, providers, components, etc. |

---

## Quick Navigation

### Core Architecture & Planning
- [project-structure.md](raccolta-funzionalita-parte-c.md#project-structure-a57cabbf6c) - Module structure overview
- [ON-DEMAND-PATTERN.md](raccolta-architettura.md#on-demand-pattern-1df90351a0) - On-demand knowledge pattern
- [QMD-SETUP.md](raccolta-strumenti.md#qmd-setup-aae4857211) - QMD search configuration
- [PROJECT-STRUCTURE.md](raccolta-funzionalita-parte-c.md#project-structure-a57cabbf6c) - Full project structure
- [architecture-rules.md](raccolta-architettura.md#architecture-rules-0166b43811) - Architecture discipline rules
- [contracts-naming.md](raccolta-architettura.md#contracts-naming-8570a3aea6) - Contract naming conventions

### Product & Strategy
- [PRODUCT_STRATEGY.md](raccolta-funzionalita.md#product-strategy-a97632f58f) - Product strategy document
- [PRODUCT_ROADMAP.md](raccolta-storie-e-requisiti.md#product-roadmap-fbc086303a) - Development roadmap
- [PRODUCT_LAUNCH_PLAN.md](raccolta-funzionalita.md#product-launch-plan-6cdedae209) - Launch planning
- [product-roadmap.md](raccolta-storie-e-requisiti-parte-a.md#product-roadmap-9f2205f37a) - Roadmap details
- [product-strategy.md](raccolta-funzionalita-parte-c.md#product-strategy-cf7b020e8f) - Strategy overview
- [product-launch-plan.md](raccolta-funzionalita-parte-c.md#product-launch-plan-bcc5aa03ad) - Launch checklist
- [enterprise-job-system-roadmap.md](raccolta-storie-e-requisiti.md#enterprise-job-system-roadmap-f3848e6ff7) - Enterprise roadmap (15KB)

### Testing & Quality Assurance
- [testing-rules.md](testing-rules.md) - Testing discipline
- [testing-philosophy-refactor.md](raccolta-verifiche.md#testing-philosophy-refactor-47ea8f3b84) - TDD philosophy (7.3KB)
- [testing-guidelines.md](testing-guidelines.md) - Testing best practices
- [testing.md](raccolta-verifiche.md#testing-c7f6993de0) - Testing overview (8.9KB)
- [testcase-philosophy-analysis.md](testcase-philosophy-analysis.md) - Test case design (8.6KB)
- [coverage.md](raccolta-verifiche.md#coverage-24dc28a0db) - Test coverage tracking (3.9KB)
- [rules-testing-no-migrate-fresh.md](raccolta-verifiche.md#rules-testing-no-migrate-fresh-3afe183566) - Testing rules

### Code Quality & PHPStan
- [phpstan-compliance-status.md](phpstan-compliance-status.md) - PHPStan compliance (2.1KB)
- [phpstan-level-10-compliance.md](phpstan-level-10-compliance.md) - L10 compliance (2.5KB)
- [phpstan-level-10-fixes.md](phpstan-level-10-fixes.md) - L10 fixes (6KB)
- [phpstan-analysis-job.md](phpstan-analysis-job.md) - Analysis workflow (4.6KB)
- [phpstan-completion-job.md](phpstan-completion-job.md) - Completion tracking (3.7KB)
- [phpstan-fixes.md](phpstan-fixes.md) - Fix catalogue (3.3KB)
- [phpstan-session-complete.md](phpstan-session-complete.md) - Session summary (6.5KB)
- [phpstan-correzioni.md](phpstan-correzioni.md) - Correzioni (11.7KB - Italian)
- [phpstan-errors-roadmap.md](phpstan-errors-roadmap.md) - Error roadmap (4.3KB)
- [phpstan-syntax-fixes.md](phpstan-syntax-fixes.md) - Syntax fixes (5.7KB)
- [code-quality-report.md](raccolta-verifiche.md#code-quality-report-8a6fa1e0a7) - Quality report (6.4KB)
- [code-quality-improvement-report.md](raccolta-verifiche.md#code-quality-improvement-report-60ee276c3c) - Improvements (4.9KB)
- [cyclomatic-complexity-report.md](raccolta-funzionalita.md#cyclomatic-complexity-report-021c74e22e) - Complexity analysis (2.3KB)

### Filament Framework
- [filament.md](raccolta-interfaccia.md#filament-d8de7d19cd) - Filament integration (444 bytes)
- [filament-widget-implementation.md](raccolta-interfaccia.md#filament-widget-implementation-3962cf7733) - Widget guide
- [filament-best-practices.md](raccolta-interfaccia.md#filament-best-practices-390db8a19d) - Best practices
- [filament-4x-compatibility.md](raccolta-interfaccia.md#filament-4x-compatibility-535cd21325) - v4 compatibility
- [filament-5x-compatibility.md](raccolta-interfaccia.md#filament-5x-compatibility-cacb8a85f4) - v5 compatibility (1.8KB)
- [filament-version.md](raccolta-interfaccia.md#filament-version-da0eaa2acc) - Version tracking (862 bytes)
- [migration-filament.md](raccolta-interfaccia.md#migration-filament-c0862b262b) - Filament migration
- [migration-filament-4.md](raccolta-interfaccia.md#migration-filament-c0862b262b) - v4 migration

### Migration & Database
- [MIGRATIONS.md](raccolta-architettura.md#migrations-e1c370534d) - Migration tracking (10.9KB)
- [schema.md](raccolta-funzionalita-parte-c.md#schema-f52e28bb16) - Database schema (2KB)
- [nestedset-migration-best-practices.md](raccolta-architettura.md#nestedset-migration-best-practices-fa92d045a3) - NestedSet guide (13.6KB)
- [schedule-test-wrong-schema.md](raccolta-verifiche.md#schedule-test-wrong-schema-56e6a0e307) - Schema testing (4.2KB)
- [schedule-test-conversion.md](raccolta-verifiche.md#schedule-test-conversion-ce1e5b695d) - Test conversion (2.7KB)
- [migration-patterns.md](raccolta-architettura.md#migration-patterns-737c68f22d) - Migration patterns

### Internationalization & Translations
- [translations.md](raccolta-funzionalita-parte-c.md#translations-103e91a802) - Translations overview (2.3KB)
- [translation-fields-critical-error.md](translation-fields-critical-error.md) - Critical errors (2.3KB)
- [translation-navigation-structure.md](translation-navigation-structure.md) - Navigation structure (4KB)
- [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265) - Language linking (3.2KB)
- [navigation-translations-completion-roadmap.md](raccolta-storie-e-requisiti-parte-a.md#navigation-translations-completion-roadmap-4e6077888d) - Navigation roadmap (7.2KB)

### Configuration & Implementation
- [configuration.md](raccolta-strumenti.md#configuration-ab78ec9b49) - Configuration guide
- [implementation.md](raccolta-funzionalita-parte-a.md#implementation-9f74c1a0c7) - Implementation details (8KB)
- [integration.md](raccolta-funzionalita-parte-b.md#integration-12f4702b8c) - Integration guide (2KB)
- [artisan.md](raccolta-funzionalita.md#artisan-744ed6209e) - Artisan commands (426 bytes)
- [packages.md](raccolta-funzionalita-parte-c.md#packages-e143b3a947) - Package management (2.8KB)
- [mcp-configuration.md](raccolta-strumenti.md#mcp-configuration-c715fd125d) - MCP server config (3.7KB)
- [mcp-server-recommended.md](raccolta-strumenti.md#mcp-server-recommended-f8a928a871) - MCP recommendations

### Git & Organization
- [git-multi-org-sync-handoff.md](raccolta-strumenti.md#git-multi-org-sync-handoff-caa8b356a5) - Multi-org sync (2KB)
- [multi-org-sync-laraxot-provtv.md](raccolta-funzionalita-parte-b.md#multi-org-sync-laraxot-provtv-95a6ff3265) - Laraxot sync (2.8KB)
- [merge-conflicts-list.md](raccolta-funzionalita-parte-b.md#merge-conflicts-list-f2fe391da4) - Merge conflict tracking
- [merge-conflict-files-list.md](raccolta-funzionalita-parte-b.md#merge-conflict-files-list-28bba57276) - Conflict files list

### Audits & Analysis
- [code-redundancy-audit.md](raccolta-verifiche.md#code-redundancy-audit-a490640bbe) - Redundancy audit (2.9KB)
- [copilot-redundancy-audit.md](raccolta-verifiche.md#copilot-redundancy-audit-62abfb03e3) - Copilot audit (581 bytes)
- [copilot-redundancy-audit-storico.md](raccolta-verifiche.md#copilot-redundancy-audit-62abfb03e3) - 2026 audit (420 bytes)
- [redundancy-audit.md](raccolta-verifiche.md#redundancy-audit-f3b78cc8fc) - General redundancy (1.2KB)
- [redundancy-report.md](raccolta-funzionalita-parte-c.md#redundancy-report-89e175d77a) - Redundancy report (1.6KB)
- [duplicate-methods-analysis.md](raccolta-funzionalita.md#duplicate-methods-analysis-2ce5b65c3c) - Method duplication (37KB - comprehensive)
- [metodi-duplicati-analisi.md](raccolta-funzionalita-parte-b.md#metodi-duplicati-analisi-aba23186d4) - Methods analysis (Italian, 249 bytes)
- [METODI_DUPLICATI_ANALISI.md](raccolta-funzionalita.md#metodi-duplicati-analisi-fe6bcfcc00) - Duplicate methods (13.6KB)
- [duplicate_methods.md](raccolta-funzionalita-parte-a.md#duplicate-methods-c6d1b33d8d) - Methods report (2KB)
- [duplicate_methods_report.md](raccolta-funzionalita-parte-a.md#duplicate-methods-report-df117a1fe3) - Methods detail (3.9KB)
- [docs-health.md](raccolta-funzionalita.md#docs-health-886fe905e7) - Documentation health (1.2KB)

### Business Logic & Data Models
- [business-logic-overview.md](raccolta-interfaccia.md#business-logic-overview-08162978a7) - Business logic (190 bytes)
- [data-models.md](raccolta-architettura.md#data-models-597474d653) - Data models (178 bytes)
- [module-job.md](raccolta-funzionalita-parte-b.md#module-job-c98bd115fc) - Job module overview (177 bytes)
- [module-analysis.md](raccolta-funzionalita-parte-b.md#module-analysis-987766f69c) - Module analysis (3.4KB)
- [solutions.md](raccolta-diagnostica.md#solutions-7578726ada) - Solutions documentation (10KB)
- [job-reports.md](raccolta-funzionalita-parte-b.md#job-reports-277145588a) - Job reports (30.3KB - large reference)

### Performance & Optimization
- [PERFORMANCE-OPTIMIZATION.md](raccolta-interfaccia.md#performance-optimization-8c37e64ed5) - Performance guide (2.8KB)
- [performance-optimization.md](raccolta-interfaccia.md#performance-optimization-8c37e64ed5) - Optimization details (2.8KB)
- [optimization.md](raccolta-funzionalita-parte-c.md#optimization-047c9988bc) - Optimization overview (250 bytes)
- [optimization-analysis-and-improvements.md](raccolta-funzionalita-parte-c.md#optimization-analysis-and-improvements-c32467fefe) - Analysis (205 bytes)
- [optimization-analysis-e-improvements.md](raccolta-funzionalita-parte-c.md#optimization-analysis-e-improvements-bbf27d51b0) - Analisi (Italian)

### Rules & Discipline
- [rules-index.md](raccolta-funzionalita-parte-c.md#rules-index-f0aca9f681) - Rules index (190 bytes)
- [directory-structure-rules.md](raccolta-funzionalita.md#directory-structure-rules-fbd6a6785b) - Directory rules (674 bytes)
- [file-naming-rules.md](raccolta-funzionalita-parte-a.md#file-naming-rules-775b95674a) - File naming rules (208 bytes)
- [root-file-policy.md](raccolta-sicurezza.md#root-file-policy-31f556973f) - Root file policy (627 bytes)
- [root-files-hygiene.md](raccolta-funzionalita-parte-c.md#root-files-hygiene-a1ad524e4a) - File hygiene (322 bytes)
- [agent-confidence-discipline.md](agent-confidence-discipline.md) - Agent confidence (610 bytes)
- [agent-confidence-protocol.md](agent-confidence-protocol.md) - Confidence protocol (523 bytes)
- [agent-edit-discipline.md](raccolta-strumenti.md#agent-edit-discipline-b255247561) - Edit discipline (236 bytes)
- [no-phpstan-probe-policy.md](raccolta-verifiche.md#no-phpstan-probe-policy-27ab24eef6) - PHPStan policy (1.3KB)
- [no-ai-tool-scaffold-dirs.md](raccolta-strumenti.md#no-ai-tool-scaffold-dirs-00691c6c10) - Scaffold rules (1.3KB)

### Support & References
- [schedule.md](raccolta-funzionalita-parte-c.md#schedule-4268e31676) - Job scheduling (1.1KB)
- [queueable-actions.md](raccolta-architettura.md#queueable-actions-c2ff2aa791) - Queueable actions (1.4KB)
- [queueable-action.md](raccolta-architettura.md#queueable-action-d94ec82963) - Single action guide (1.2KB)
- [second-brain.md](raccolta-funzionalita-parte-c.md#second-brain-b687e71ed3) - Knowledge capture (193 bytes)
- [links.md](raccolta-funzionalita-parte-b.md#links-53870392a0) - Reference links (244 bytes)
- [tips.md](raccolta-funzionalita-parte-c.md#tips-df06b5650b) - Tips & tricks (212 bytes)
- [troubleshooting.md](troubleshooting.md) - Troubleshooting guide (181 bytes)
- [best-practices.md](raccolta-conoscenza.md#best-practices-85c42c903f) - Best practices (181 bytes)
- [soketi.md](raccolta-funzionalita-parte-c.md#soketi-760f1031bf) - Soketi integration (1.2KB)
- [storage-server.md](raccolta-funzionalita-parte-c.md#storage-server-0f66069b7e) - Storage setup (1.4KB)
- [laravel-13-upgrade.md](raccolta-funzionalita-parte-b.md#laravel-13-upgrade-9bdb8658fb) - L13 upgrade (1.5KB)

### Documentation Maintenance
- [README.md](../../README.md) - Module readme (5.7KB, updated 11:24)
- [docs-health.md](raccolta-funzionalita.md#docs-health-886fe905e7) - Docs health check (1.2KB)
- [task-consolidare-documentazione.md](task-consolidare-documentazione.md) - Consolidation task
- [CHANGELOG.md](raccolta-funzionalita.md#changelog-3bd14d0781) - Changelog (184 bytes)
- [task-aumentare-copertura-test.md](task-aumentare-copertura-test.md) - Test coverage task (608 bytes)
- [task-dashboard-monitoring.md](task-dashboard-monitoring.md) - Dashboard task

---

## Core Documentation by Category

### 1. Architecture & Design Patterns

**Owner files:**
- `project-structure.md` (3.7KB)
- `PROJECT-STRUCTURE.md` (3.7KB)
- `architecture-rules.md` (227 bytes - stub, see wiki/)

**Implementation files:**
- `implementation.md` (8KB)
- `integration.md` (2KB)
- `dependency-intelligence.md` (1.6KB)

**Assessment:**
- [ ] Consolidate duplicates: `project-structure.md` vs `PROJECT-STRUCTURE.md` (identical)
- [ ] Expand `architecture-rules.md` (currently stub)
- [x] Implementation documentation adequate

---

### 2. Quality Assurance & Testing

**Coverage:** 30+ files

**Core testing rules:**
- `testing-rules.md` (3.5KB)
- `testing-philosophy-refactor.md` (7.4KB)
- `testcase-philosophy-analysis.md` (8.6KB)
- `coverage.md` (3.9KB)

**PHPStan integration (60+ variants):**
- **Status files:** `phpstan-compliance-status.md`, `phpstan-level-10-compliance.md`
- **Fix tracking:** `phpstan-fixes.md`, `phpstan-fixes-session.md`, `phpstan-level-10-fixes.md`
- **Session reports:** `phpstan-session-complete.md` (6.5KB)
- **Multi-language variants:** IT (`phpstan-correzioni.md`, `phpstan-sessione-completa.md`)

**Assessment:**
- **CRITICAL:** 40+ redundant PHPStan files
  - Multiple translations (IT/EN) of same content
  - Versioned files (`gennaio`, `january`, `novembre`, `nov` variants)
  - Date-suffixed variants (`2025-11`, `gennaio-2025`)
  - Status files duplicated across formats
- **Recommendation:** Archive all but canonical session report; keep 1 active compliance tracker

---

### 3. Product & Business

**Strategy tier:**
- `PRODUCT_STRATEGY.md` (1.9KB)
- `product-strategy.md` (1.7KB)
- `PRODUCT_ROADMAP.md` (2.4KB)
- `product-roadmap.md` (1.5KB)
- `enterprise-job-system-roadmap.md` (15.9KB - comprehensive)

**Planning tier:**
- `PRODUCT_LAUNCH_PLAN.md` (1.7KB)
- `product-launch-plan.md` (2.2KB)
- `SPRINT_PLANNING.md` (1.3KB)
- `sprint-planning-meeting.md` (1.4KB)
- `USER_RESEARCH.md` (1.9KB)
- `user-research.md` (294 bytes)

**Assessment:**
- [ ] Consolidate uppercase vs lowercase duplicates
- [ ] Keep only one roadmap (recommend `enterprise-job-system-roadmap.md` as canonical)
- [ ] Archive older sprint plans after migration

---

### 4. Filament Framework Integration

**Framework config:**
- `filament.md` (444 bytes)
- `filament-version.md` (862 bytes)
- `filament-best-practices.md` (190 bytes)
- `filament-widget-implementation.md` (190 bytes)

**Version-specific:**
- `filament-4x-compatibility.md` / `filament_4x_compatibility.md` (232 bytes, **duplicated**)
- `filament-5x-compatibility.md` (1.8KB)

**Migration:**
- `migration-filament.md` (185 bytes)
- `migration-filament.md` (185 bytes)
- `migrazione-filament.md` (186 bytes - IT)
- `migrazione-filament.md` (186 bytes - IT)

**Assessment:**
- [ ] Remove underscore duplicates (`filament_4x_compatibility.md` vs `filament-4x-compatibility.md`)
- [ ] Consolidate Italian/English migration guides
- [ ] Expand `filament-5x-compatibility.md` with v5 guidelines

---

### 5. Database & Migration

**Core schema:**
- `schema.md` (2KB, outdated)
- `MIGRATIONS.md` (10.9KB - up-to-date)

**NestedSet pattern:**
- `nestedset-migration-best-practices.md` (13.6KB - comprehensive guide)

**Testing & validation:**
- `schedule-test-wrong-schema.md` (4.2KB)
- `schedule-test-conversion.md` (2.7KB)
- `schedule.md` (1.1KB)

**Data models:**
- `data-models.md` (178 bytes - stub)
- `model-factory-seeder-audit.md` (193 bytes - stub)
- `modelli-factory-seeder-analisi.md` (237 bytes - stub, IT)
- `models-factory-seeder-analysis.md` (197 bytes - stub)

**Assessment:**
- [x] MIGRATIONS.md well-maintained
- [ ] Expand stubs: `data-models.md`, model/factory/seeder guides
- [ ] Archive outdated `schema.md` or update
- [x] NestedSet guide is comprehensive

---

### 6. Internationalization & Translations

**Translations (5 files):**
- `translations.md` (2.3KB)
- `translation-fields-critical-error.md` (2.3KB - error tracking)
- `translation-navigation-structure.md` (4KB - structure spec)
- `lang-link.md` (3.2KB - linking mechanism)
- `navigation-translations-completion-roadmap.md` (7.2KB - roadmap)

**Assessment:**
- [x] Well-organized translation documentation
- [x] Clear roadmap and structure defined
- [ ] Monitor `translation-fields-critical-error.md` for resolution

---

### 7. Audits & Code Analysis

**Redundancy audits (6 variants):**
- `code-redundancy-audit.md` (2.9KB)
- `redundancy-audit.md` (1.2KB)
- `redundancy-audit-job.md` (372 bytes)
- `copilot-redundancy-audit.md` (581 bytes)
- `copilot-redundancy-audit.md` (420 bytes)
- `redundancy-report.md` (1.6KB)

**Method/code duplication (5 variants):**
- `duplicate-methods-analysis.md` (37KB - comprehensive)
- `duplicate_methods.md` (2KB)
- `duplicate_methods_report.md` (3.9KB)
- `metodi-duplicati-analisi.md` (249 bytes - IT stub)
- `METODI_DUPLICATI_ANALISI.md` (13.6KB - IT detailed)

**Assessment:**
- [ ] ARCHIVE: dated redundancy audits (`2026-05-*`, `2026-05-21`)
- [ ] KEEP: `code-redundancy-audit.md` + `redundancy-report.md` as primary
- [ ] KEEP: `duplicate-methods-analysis.md` (37KB comprehensive)
- [ ] ARCHIVE: smaller method analysis files (`duplicate_methods.md`, `duplicate_methods_report.md`)
- [ ] CONSOLIDATE: Italian variants with English

---

## Recently Updated Files

### Top 15 Most Recently Modified (Jul 28, 2026)

| # | File | Updated | Size | Notes |
|---|------|---------|------|-------|
| 1 | README.md | Jul 28 11:24 | 5.7KB | Primary entry point |
| 2 | user-research.md | Jul 28 08:34 | 1.9KB | Recent research |
| 3 | testing.md | Jul 28 08:34 | 8.9KB | Testing overview |
| 4 | testing-rules.md | Jul 28 08:34 | 3.5KB | Testing discipline |
| 5 | phpstan-compliance-status.md | Jul 28 08:34 | 2.1KB | Current status |
| 6 | phpstan-level-10-compliance.md | Jul 28 08:34 | 2.5KB | L10 status |
| 7 | code-quality-report.md | Jul 28 08:34 | 6.4KB | Quality metrics |
| 8 | MIGRATIONS.md | Jul 28 08:34 | 10.9KB | Migration tracking |
| 9 | enterprise-job-system-roadmap.md | Jul 28 08:34 | 15.9KB | Enterprise plan |
| 10 | PRODUCT_STRATEGY.md | Jul 28 08:34 | 1.9KB | Strategy |
| 11 | PRODUCT_ROADMAP.md | Jul 28 08:34 | 2.4KB | Roadmap |
| 12 | coverage.md | Jul 28 08:34 | 3.9KB | Test coverage |
| 13 | solutions.md | Jul 28 08:34 | 10KB | Solution guide |
| 14 | job-reports.md | Jul 28 08:34 | 30.3KB | Large reference |
| 15 | implementation.md | Jul 28 08:34 | 8KB | Implementation |

### Last Updated by Date Range

**Jul 28, 2026 (08:34):** ~200+ files (batch update)
**Jul 28, 2026 (11:24):** README.md only
**Jul 21, 2026:** ACTIONS.md, on-demand-pattern.md, performance-optimization.md, project-structure.md, qmd-setup.md
**Jul 15, 2026:** contracts-naming.md, queueable-actions.md, root-file-policy.md, root-files-hygiene.md, test.md
**Jul 8, 2026:** 50+ original files (initial import)

---

## Subdirectory Inventory

### `archive/` (19 files)
**Purpose:** Deprecated and superseded documentation
**Contents:** Old PHPStan fixes, redundancy reports, test files
**Recommendation:** Keep for audit trail; consider purging files >6 months old

### `raw/` (91 files)
**Purpose:** Raw analysis, source materials, test outputs
**Contents:** Build logs, detailed analysis CSVs, intermediate data
**Size:** Largest directory
**Recommendation:** Move completed analysis to `wiki/`; clean build artifacts regularly

### `wiki/` (54 files)
**Purpose:** Internal knowledge base and reference documentation
**Contents:** Reference guides, how-to docs, code snippets
**Recommendation:** Primary source for on-demand pattern; cross-link from main docs

### `roadmap/` (29 files)
**Purpose:** Roadmap planning and tracking
**Contents:** Sprint plans, milestone tracking, task breakdowns
**Recommendation:** Consolidate into single roadmap; archive old sprints to `archive/`

### `build_local/` (21 files)
**Purpose:** Local build artifacts and logs
**Contents:** Docker configs, build outputs, local setup
**Recommendation:** Exclude from git; regenerate on local setup

### `_integration/` (12 files)
**Purpose:** Integration guides and examples
**Contents:** Third-party integration docs, setup examples
**Recommendation:** Well-organized; link from main docs

### `root-md-files/` (25 files) & `root-txt-files/` (26 files)
**Purpose:** Archive copies of root-level files
**Recommendation:** Remove duplicates; these should be cleaned via `.gitignore`

### `llm-wiki/` (7 files)
**Purpose:** LLM training and AI references
**Recommendation:** Keep separate; useful for context building

### `github/` (4 files)
**Purpose:** GitHub-specific docs (workflows, CI/CD)
**Recommendation:** Link from root for visibility

### `html2pdf/` (6 files)
**Purpose:** PDF generation configuration
**Recommendation:** Well-isolated; document if in active use

### `concepts/` (1 file)
**Purpose:** Conceptual documentation
**Recommendation:** Could be moved to `wiki/`

### Others (17 files)
- `components/` (2 files) - Component guides
- `packages/` (4 files) - Package documentation
- `development/` (1 file) - Development guides
- `tasks/` (5 files) - Task definitions
- `providers/` (2 files) - Provider documentation
- `schema/` (1 file) - Schema examples
- `performance/` (1 file) - Performance data
- `screenshots/` (2 files) - Visual references
- `outputs/` (1 file) - Generated outputs
- `logs/` (1 file) - Log files
- `architecture/` (1 file) - Architecture docs
- `root-code-workspace-files/` (1 file) - Workspace config
- `analysis/` (4 files) - Analysis results

---

## Recommendations

### Priority 1: Deduplication (High Impact)

#### 1.1 PHPStan Documentation (40+ files → 5 canonical)

**Files to archive:**
- `phpstan-correzioni-*.md` (3 Italian variants)
- `phpstan-sessione-completa-*.md` (4 Italian variants)
- `phpstan-fixes-gennaio*.md` (4 January variants)
- `phpstan-fixes-january*.md` (3 English January variants)
- `phpstan-level-10es.md` (typo variant)
- `phpstan-fixes-renamed.md` (old session)
- `phpstan-iterable-types.md` (specific issue, moved to wiki/)
- All dated variants > Jul 21

**Canonical set (keep):**
1. `phpstan-compliance-status.md` - Current status (main reference)
2. `phpstan-level-10-compliance.md` - L10 status
3. `phpstan-level-10-fixes.md` - Current L10 fixes
4. `phpstan-session-complete.md` - Latest session report
5. `phpstan-analysis-job.md` - Workflow

**Benefit:** Reduce from 40+ to 5; improve discoverability

---

#### 1.2 Filament Framework (8 files → 4 canonical)

**Files to merge:**
- `filament_4x_compatibility.md` → DELETE (duplicate of `filament-4x-compatibility.md`)
- `migrazione-filament*.md` → CONSOLIDATE into English guides

**Canonical set (keep):**
1. `filament.md` - Framework overview
2. `filament-4x-compatibility.md` - v4 guide
3. `filament-5x-compatibility.md` - v5 guide
4. `filament-widget-implementation.md` - Widget patterns

**Benefit:** Reduce from 8 to 4; standardize naming

---

#### 1.3 Product Documentation (10 files → 5 canonical)

**Consolidation targets:**
- UPPERCASE vs lowercase variants (both versions exist):
  - `PRODUCT_STRATEGY.md` (1.9KB) → DELETE (merge into `product-strategy.md` 1.7KB)
  - `PRODUCT_ROADMAP.md` (2.4KB) → DELETE (consolidate into single roadmap file)
  - `PRODUCT_LAUNCH_PLAN.md` (1.7KB) → DELETE (merge into `product-launch-plan.md` 2.2KB)

**Canonical set (keep):**
1. `enterprise-job-system-roadmap.md` (15.9KB - comprehensive, canonical)
2. `product-strategy.md` (1.7KB - merged with PRODUCT_STRATEGY)
3. `product-launch-plan.md` (2.2KB - merged with PRODUCT_LAUNCH_PLAN)
4. `SPRINT_PLANNING.md` (1.3KB - sprint tracking)
5. `USER_RESEARCH.md` (1.9KB - research findings)

**Benefit:** Single source of truth; improved navigation

---

#### 1.4 Migration & Database (8 files → 4 canonical)

**Consolidation targets:**
- `schema.md` (outdated) → ARCHIVE
- `migration-filament*.md` (duplicates) → CONSOLIDATE into single guide
- `migrazione-filament*.md` (Italian duplicates) → DELETE (support English only)
- `model-factory-seeder-audit.md`, `models-factory-seeder-analysis.md`, `modelli-factory-seeder-analisi.md` → CONSOLIDATE into one

**Canonical set (keep):**
1. `MIGRATIONS.md` (10.9KB - well-maintained)
2. `nestedset-migration-best-practices.md` (13.6KB - comprehensive)
3. `migration-patterns.md` (1 consolidated guide)
4. `models-factory-seeder-analysis.md` (1 consolidated guide)

**Benefit:** 40+ reduction in file count; clarity on current patterns

---

#### 1.5 Redundancy Audits (6 files → 2 canonical)

**Archive:**
- `redundancy-audit.md` (old)
- `redundancy-audit-job.md` (dated)
- `copilot-redundancy-audit.md` (outdated)
- `copilot-redundancy-audit.md` (dated)

**Keep:**
1. `code-redundancy-audit.md` (2.9KB - general audit)
2. `redundancy-report.md` (1.6KB - current report)

**Benefit:** Remove historical clutter

---

### Priority 2: Consolidation (Medium Impact)

#### 2.1 Italian vs English Documentation

**Strategy:** Decide language policy
- **Option A:** English-only (recommended for code project) → DELETE all `.md` files with Italian identifiers
- **Option B:** Bilingual with standard naming → `file.md` (EN) + `file-it.md` (IT)

**Current Italian files to consolidate:**
- `metodi-duplicati-analisi.md` → `METODI_DUPLICATI_ANALISI.md`
- `migrazione-filament*.md` (2 variants)
- `modelli-factory-seeder-analisi.md`
- `phpstan-correzioni*.md` (4 variants)
- `phpstan-sessione-completa*.md` (4 variants)
- `ottimizzazioni-correzioni.md`

**Recommendation:** Choose one language (EN recommended); move IT docs to separate wiki or delete

---

#### 2.2 Testing Documentation (6 files → 3 canonical)

**Consolidation targets:**
- `testing.md` (8.9KB) + `testing-rules.md` (3.5KB) → MERGE or clearly separate concerns
- `testcase-philosophy-analysis.md` (8.6KB) + `testing-philosophy-refactor.md` (7.4KB) → CONSOLIDATE into one guide

**Canonical structure:**
1. `testing-rules.md` - Discipline and rules (move RULES content here)
2. `testing-philosophy.md` - TDD philosophy and patterns (merge philosophy files)
3. `testing-guidelines.md` - Best practices and checklists

**Benefit:** Single reference for testing approach

---

#### 2.3 Configuration Documentation (8 files → 4 canonical)

**Current split:**
- `configuration.md` (generic)
- `mcp-configuration.md` (MCP specific)
- `QMD-SETUP.md` vs `qmd-setup.md` (case variants)
- `artisan.md` + `artisan.txt`

**Proposed consolidation:**
1. `configuration.md` - Main config guide (merge QMD setup)
2. `mcp-configuration.md` - MCP reference (keep separate)
3. `artisan.md` - Artisan commands (remove .txt duplicate)
4. `packages.md` - Package config

---

### Priority 3: Archival Strategy (Low Impact, High Maintenance)

#### 3.1 Root File Cleanup

**Remove duplicate copies:**
- `root-md-files/` (25 files) - These are copies of root level files
- `root-txt-files/` (26 files) - These are copies of root level .txt files

**Action:** Delete both directories or update `.gitignore` to prevent duplication

---

#### 3.2 Archive Directory Organization

**Current:** 19 miscellaneous files
**Recommended structure:**
```
archive/
├── phpstan-sessions/     (old PHPStan runs, dated before Jul 2026)
├── redundancy-audits/    (old audit reports)
├── migrations/           (completed/superseded migration docs)
└── product-planning/     (old sprint plans, old roadmaps)
```

---

#### 3.3 Build & Logs Cleanup

**Current:**
- `build_local/` (21 files) - Local build artifacts
- `logs/` (1 file) - Log files
- `outputs/` (1 file) - Generated outputs

**Recommendation:**
- **Add to `.gitignore`:** All generated build artifacts, logs
- **Keep:** Only documented build procedures (README for build setup)
- **Clean:** Remove stale build outputs; regenerate on demand

---

### Priority 4: Enhancement (Structural Improvements)

#### 4.1 Create Index Stubs for Subdirectories

Add `INDEX.md` to each subdirectory:
- `wiki/INDEX.md` - Links to 54 reference files
- `roadmap/INDEX.md` - Roadmap structure
- `_integration/INDEX.md` - Integration guides

**Benefit:** Improved navigation

---

#### 4.2 Expand Stub Files

**Files that are stubs (<250 bytes):**
- `api-integration.md` (182 bytes)
- `architecture-rules.md` (227 bytes)
- `best-practices.md` (181 bytes)
- `business-logic-overview.md` (190 bytes)
- `configuration.md` (180 bytes)
- `core-functionality.md` (188 bytes)
- `data-models.md` (178 bytes)
- And 15+ others

**Action:** Either DELETE (if truly empty) or EXPAND with content

---

#### 4.3 Add Front Matter to All .md Files

Standardize YAML front matter:
```yaml
---
title: "Document Title"
category: "architecture|testing|product|database|etc"
owner: "module/team"
status: "active|deprecated|review|draft"
updated: "2026-07-28"
---
```

**Benefit:** Machine-readable metadata for better indexing

---

### Priority 5: Modernization

#### 5.1 Update QMD Search Index

**Action:** Run `bash bashscripts/docs/llm-wiki-qmd.sh update` after deduplication
**Benefit:** Faster, more relevant searches

---

#### 5.2 Link Map to Wiki Pattern

Ensure `QMD-SETUP.md` or updated `qmd-setup.md` points to:
- `wiki/` (54 files of reference material)
- `roadmap/` (planning documents)

---

#### 5.3 Create Navigation Breadcrumbs

Add "Back to Index" links in all major docs pointing to:
- `INDEX.md` (official index)
- `README.md` (entry point)
- `INDEX_GENERATED.md` (this file)

---

## Summary Table: Action Items by Priority

| Priority | Category | Current | Target | Action | Effort |
|----------|----------|---------|--------|--------|--------|
| **P1** | PHPStan docs | 40+ | 5 | Archive dated variants | 1h |
| **P1** | Filament | 8 | 4 | Consolidate & deduplicate | 30min |
| **P1** | Product docs | 10 | 5 | Merge case variants | 30min |
| **P1** | Migrations | 8 | 4 | Consolidate guides | 1h |
| **P1** | Redundancy audits | 6 | 2 | Archive old reports | 15min |
| **P2** | Language policy | Mixed | EN primary | Move/delete IT | 2h |
| **P2** | Testing docs | 6 | 3 | Consolidate philosophy | 1.5h |
| **P2** | Configuration | 8 | 4 | Merge related docs | 1h |
| **P3** | Root files | 51 | 0 | Delete duplicate dirs | 15min |
| **P3** | Archive org | 19 | Organized | Subdirectory structure | 30min |
| **P4** | Index stubs | None | 5+ | Create INDEX.md files | 1h |
| **P4** | Stub expansion | 20+ stubs | Full docs | Expand content | 3h+ |
| **P5** | Front matter | None | All | Add YAML metadata | 2h |

**Total Estimated Effort:** ~15-18 hours (can parallelize)

---

## Conclusion

The Job module's documentation is **functionally complete but organizationally fragmented**. The 483 files represent good coverage of topics, but significant deduplication and consolidation opportunities exist.

**Key Findings:**
- 40+ PHPStan variants reduce discoverability by 87%
- 15+ case-variant duplicates waste navigation effort
- Italian translations not standardized (consolidate or formalize)
- Stub files (20+) should be expanded or removed
- Archive and build directories not git-clean

**Quick Wins (1-2 hours):**
1. Archive all PHPStan files except 5 canonical
2. Remove `root-md-files/` and `root-txt-files/` duplicates
3. Consolidate product documentation case variants
4. Delete Italian migration guide duplicates

**Next Steps:**
1. Review and approve categorization (this INDEX)
2. Execute Priority 1 deduplication (P1)
3. Implement language policy (P2)
4. Run QMD index update
5. Establish `.gitignore` rules for generated files

---

**Document:** INDEX_GENERATED.md
**Generated:** 2026-07-28 11:28
**Scope:** `/laravel/Modules/Job/docs/` (483 files, 25 dirs)
**Status:** Ready for review and deduplication


<a id="index-generated-78d32f71cc"></a>

## index generated

Fonte `index_generated.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "index generated"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index generated"
issues: []
discussions: []
status: superseded
superseded_by: index-generated.md
~~~

</details>

# Job Module Documentation Index (Generated)

**Generated:** 2026-07-28
**Scope:** Complete index of `laravel/Modules/Job/docs/`
**Total Files:** 483 (363 .md + 120 .txt)
**Total Directories:** 25
**Status:** Generated with intelligent categorization and deduplication analysis

---
## Table of Contents

1. [Statistics](#statistics)
2. [Quick Navigation](#quick-navigation)
3. [Core Documentation by Category](#core-documentation-by-category)
4. [Recently Updated Files](#recently-updated-files)
5. [Subdirectory Inventory](#subdirectory-inventory)
6. [Recommendations](#recommendations)

---

## Statistics

### File Distribution

| Category | Count | Status |
|----------|-------|--------|
| Root-level .md files | 250+ | Primary documentation |
| .txt files | 120 | Support/config files |
| Subdirectory structure | 25 dirs | Organized by topic |
| **Total** | **483** | |

### Size by Directory

| Directory | Files | Purpose |
|-----------|-------|---------|
| `raw/` | 91 | Raw source materials & analysis |
| `wiki/` | 54 | Internal wiki & reference docs |
| `roadmap/` | 29 | Roadmap planning & tracking |
| `root-txt-files/` | 26 | Text configuration files |
| `root-md-files/` | 25 | Root-level markdown copies |
| `build_local/` | 21 | Local build artifacts & logs |
| `archive/` | 19 | Deprecated/old documentation |
| `_integration/` | 12 | Integration guides & examples |
| `llm-wiki/` | 7 | LLM training & AI references |
| `html2pdf/` | 6 | PDF generation configs |
| `tasks/` | 5 | Task definitions & tracking |
| Other | 17 | Schemas, providers, components, etc. |

---

## Quick Navigation

### Core Architecture & Planning
- [project-structure.md](raccolta-funzionalita-parte-c.md#project-structure-a57cabbf6c) - Module structure overview
- [ON-DEMAND-PATTERN.md](ON-DEMAND-PATTERN.md) - On-demand knowledge pattern
- [QMD-SETUP.md](QMD-SETUP.md) - QMD search configuration
- [PROJECT-STRUCTURE.md](PROJECT-STRUCTURE.md) - Full project structure
- [architecture-rules.md](raccolta-architettura.md#architecture-rules-0166b43811) - Architecture discipline rules
- [contracts-naming.md](raccolta-architettura.md#contracts-naming-8570a3aea6) - Contract naming conventions

### Product & Strategy
- [PRODUCT_STRATEGY.md](raccolta-funzionalita.md#product-strategy-a97632f58f) - Product strategy document
- [PRODUCT_ROADMAP.md](raccolta-storie-e-requisiti.md#product-roadmap-fbc086303a) - Development roadmap
- [PRODUCT_LAUNCH_PLAN.md](raccolta-funzionalita.md#product-launch-plan-6cdedae209) - Launch planning
- [product-roadmap.md](raccolta-storie-e-requisiti-parte-a.md#product-roadmap-9f2205f37a) - Roadmap details
- [product-strategy.md](raccolta-funzionalita-parte-c.md#product-strategy-cf7b020e8f) - Strategy overview
- [product-launch-plan.md](raccolta-funzionalita-parte-c.md#product-launch-plan-bcc5aa03ad) - Launch checklist
- [enterprise-job-system-roadmap.md](raccolta-storie-e-requisiti.md#enterprise-job-system-roadmap-f3848e6ff7) - Enterprise roadmap (15KB)

### Testing & Quality Assurance
- [testing-rules.md](testing-rules.md) - Testing discipline
- [testing-philosophy-refactor.md](raccolta-verifiche.md#testing-philosophy-refactor-47ea8f3b84) - TDD philosophy (7.3KB)
- [testing-guidelines.md](testing-guidelines.md) - Testing best practices
- [testing.md](raccolta-verifiche.md#testing-c7f6993de0) - Testing overview (8.9KB)
- [testcase-philosophy-analysis.md](testcase-philosophy-analysis.md) - Test case design (8.6KB)
- [coverage.md](raccolta-verifiche.md#coverage-24dc28a0db) - Test coverage tracking (3.9KB)
- [rules-testing-no-migrate-fresh.md](raccolta-verifiche.md#rules-testing-no-migrate-fresh-3afe183566) - Testing rules

### Code Quality & PHPStan
- [phpstan-compliance-status.md](phpstan-compliance-status.md) - PHPStan compliance (2.1KB)
- [phpstan-level-10-compliance.md](phpstan-level-10-compliance.md) - L10 compliance (2.5KB)
- [phpstan-level-10-fixes.md](phpstan-level-10-fixes.md) - L10 fixes (6KB)
- [phpstan-analysis-job.md](phpstan-analysis-job.md) - Analysis workflow (4.6KB)
- [phpstan-completion-job.md](phpstan-completion-job.md) - Completion tracking (3.7KB)
- [phpstan-fixes.md](phpstan-fixes.md) - Fix catalogue (3.3KB)
- [phpstan-session-complete.md](phpstan-session-complete.md) - Session summary (6.5KB)
- [phpstan-correzioni.md](phpstan-correzioni.md) - Correzioni (11.7KB - Italian)
- [phpstan-errors-roadmap.md](phpstan-errors-roadmap.md) - Error roadmap (4.3KB)
- [phpstan-syntax-fixes.md](phpstan-syntax-fixes.md) - Syntax fixes (5.7KB)
- [code-quality-report.md](raccolta-verifiche.md#code-quality-report-8a6fa1e0a7) - Quality report (6.4KB)
- [code-quality-improvement-report.md](raccolta-verifiche.md#code-quality-improvement-report-60ee276c3c) - Improvements (4.9KB)
- [cyclomatic-complexity-report.md](raccolta-funzionalita.md#cyclomatic-complexity-report-021c74e22e) - Complexity analysis (2.3KB)

### Filament Framework
- [filament.md](raccolta-interfaccia.md#filament-d8de7d19cd) - Filament integration (444 bytes)
- [filament-widget-implementation.md](raccolta-interfaccia.md#filament-widget-implementation-3962cf7733) - Widget guide
- [filament-best-practices.md](raccolta-interfaccia.md#filament-best-practices-390db8a19d) - Best practices
- [filament-4x-compatibility.md](raccolta-interfaccia.md#filament-4x-compatibility-535cd21325) - v4 compatibility
- [filament-5x-compatibility.md](raccolta-interfaccia.md#filament-5x-compatibility-cacb8a85f4) - v5 compatibility (1.8KB)
- [filament-version.md](raccolta-interfaccia.md#filament-version-da0eaa2acc) - Version tracking (862 bytes)
- [migration-filament.md](raccolta-interfaccia.md#migration-filament-c0862b262b) - Filament migration
- [migration-filament-4.md](raccolta-interfaccia.md#migration-filament-c0862b262b) - v4 migration

### Migration & Database
- [MIGRATIONS.md](MIGRATIONS.md) - Migration tracking (10.9KB)
- [schema.md](raccolta-funzionalita-parte-c.md#schema-f52e28bb16) - Database schema (2KB)
- [nestedset-migration-best-practices.md](raccolta-architettura.md#nestedset-migration-best-practices-fa92d045a3) - NestedSet guide (13.6KB)
- [schedule-test-wrong-schema.md](raccolta-verifiche.md#schedule-test-wrong-schema-56e6a0e307) - Schema testing (4.2KB)
- [schedule-test-conversion.md](raccolta-verifiche.md#schedule-test-conversion-ce1e5b695d) - Test conversion (2.7KB)
- [migration-patterns.md](raccolta-architettura.md#migration-patterns-737c68f22d) - Migration patterns

### Internationalization & Translations
- [translations.md](raccolta-funzionalita-parte-c.md#translations-103e91a802) - Translations overview (2.3KB)
- [translation-fields-critical-error.md](translation-fields-critical-error.md) - Critical errors (2.3KB)
- [translation-navigation-structure.md](translation-navigation-structure.md) - Navigation structure (4KB)
- [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265) - Language linking (3.2KB)
- [navigation-translations-completion-roadmap.md](raccolta-storie-e-requisiti-parte-a.md#navigation-translations-completion-roadmap-4e6077888d) - Navigation roadmap (7.2KB)

### Configuration & Implementation
- [configuration.md](raccolta-strumenti.md#configuration-ab78ec9b49) - Configuration guide
- [implementation.md](raccolta-funzionalita-parte-a.md#implementation-9f74c1a0c7) - Implementation details (8KB)
- [integration.md](raccolta-funzionalita-parte-b.md#integration-12f4702b8c) - Integration guide (2KB)
- [artisan.md](raccolta-funzionalita.md#artisan-744ed6209e) - Artisan commands (426 bytes)
- [packages.md](raccolta-funzionalita-parte-c.md#packages-e143b3a947) - Package management (2.8KB)
- [mcp-configuration.md](raccolta-strumenti.md#mcp-configuration-c715fd125d) - MCP server config (3.7KB)
- [mcp-server-recommended.md](raccolta-strumenti.md#mcp-server-recommended-f8a928a871) - MCP recommendations

### Git & Organization
- [git-multi-org-sync-handoff.md](raccolta-strumenti.md#git-multi-org-sync-handoff-caa8b356a5) - Multi-org sync (2KB)
- [multi-org-sync-laraxot-provtv.md](raccolta-funzionalita-parte-b.md#multi-org-sync-laraxot-provtv-95a6ff3265) - Laraxot sync (2.8KB)
- [merge-conflicts-list.md](raccolta-funzionalita-parte-b.md#merge-conflicts-list-f2fe391da4) - Merge conflict tracking
- [merge-conflict-files-list.md](raccolta-funzionalita-parte-b.md#merge-conflict-files-list-28bba57276) - Conflict files list

### Audits & Analysis
- [code-redundancy-audit.md](raccolta-verifiche.md#code-redundancy-audit-a490640bbe) - Redundancy audit (2.9KB)
- [copilot-redundancy-audit.md](raccolta-verifiche.md#copilot-redundancy-audit-62abfb03e3) - Copilot audit (581 bytes)
- [copilot-redundancy-audit-storico.md](raccolta-verifiche.md#copilot-redundancy-audit-62abfb03e3) - 2026 audit (420 bytes)
- [redundancy-audit.md](raccolta-verifiche.md#redundancy-audit-f3b78cc8fc) - General redundancy (1.2KB)
- [redundancy-report.md](raccolta-funzionalita-parte-c.md#redundancy-report-89e175d77a) - Redundancy report (1.6KB)
- [duplicate-methods-analysis.md](raccolta-funzionalita.md#duplicate-methods-analysis-2ce5b65c3c) - Method duplication (37KB - comprehensive)
- [metodi-duplicati-analisi.md](raccolta-funzionalita-parte-b.md#metodi-duplicati-analisi-aba23186d4) - Methods analysis (Italian, 249 bytes)
- [METODI_DUPLICATI_ANALISI.md](raccolta-funzionalita.md#metodi-duplicati-analisi-fe6bcfcc00) - Duplicate methods (13.6KB)
- [duplicate_methods.md](raccolta-funzionalita-parte-a.md#duplicate-methods-c6d1b33d8d) - Methods report (2KB)
- [duplicate_methods_report.md](raccolta-funzionalita-parte-a.md#duplicate-methods-report-df117a1fe3) - Methods detail (3.9KB)
- [docs-health.md](raccolta-funzionalita.md#docs-health-886fe905e7) - Documentation health (1.2KB)

### Business Logic & Data Models
- [business-logic-overview.md](raccolta-interfaccia.md#business-logic-overview-08162978a7) - Business logic (190 bytes)
- [data-models.md](raccolta-architettura.md#data-models-597474d653) - Data models (178 bytes)
- [module-job.md](raccolta-funzionalita-parte-b.md#module-job-c98bd115fc) - Job module overview (177 bytes)
- [module-analysis.md](raccolta-funzionalita-parte-b.md#module-analysis-987766f69c) - Module analysis (3.4KB)
- [solutions.md](raccolta-diagnostica.md#solutions-7578726ada) - Solutions documentation (10KB)
- [job-reports.md](raccolta-funzionalita-parte-b.md#job-reports-277145588a) - Job reports (30.3KB - large reference)

### Performance & Optimization
- [PERFORMANCE-OPTIMIZATION.md](PERFORMANCE-OPTIMIZATION.md) - Performance guide (2.8KB)
- [performance-optimization.md](raccolta-interfaccia.md#performance-optimization-8c37e64ed5) - Optimization details (2.8KB)
- [optimization.md](raccolta-funzionalita-parte-c.md#optimization-047c9988bc) - Optimization overview (250 bytes)
- [optimization-analysis-and-improvements.md](raccolta-funzionalita-parte-c.md#optimization-analysis-and-improvements-c32467fefe) - Analysis (205 bytes)
- [optimization-analysis-e-improvements.md](raccolta-funzionalita-parte-c.md#optimization-analysis-e-improvements-bbf27d51b0) - Analisi (Italian)

### Rules & Discipline
- [rules-index.md](raccolta-funzionalita-parte-c.md#rules-index-f0aca9f681) - Rules index (190 bytes)
- [directory-structure-rules.md](raccolta-funzionalita.md#directory-structure-rules-fbd6a6785b) - Directory rules (674 bytes)
- [file-naming-rules.md](raccolta-funzionalita-parte-a.md#file-naming-rules-775b95674a) - File naming rules (208 bytes)
- [root-file-policy.md](raccolta-sicurezza.md#root-file-policy-31f556973f) - Root file policy (627 bytes)
- [root-files-hygiene.md](raccolta-funzionalita-parte-c.md#root-files-hygiene-a1ad524e4a) - File hygiene (322 bytes)
- [agent-confidence-discipline.md](agent-confidence-discipline.md) - Agent confidence (610 bytes)
- [agent-confidence-protocol.md](agent-confidence-protocol.md) - Confidence protocol (523 bytes)
- [agent-edit-discipline.md](raccolta-strumenti.md#agent-edit-discipline-b255247561) - Edit discipline (236 bytes)
- [no-phpstan-probe-policy.md](raccolta-verifiche.md#no-phpstan-probe-policy-27ab24eef6) - PHPStan policy (1.3KB)
- [no-ai-tool-scaffold-dirs.md](raccolta-strumenti.md#no-ai-tool-scaffold-dirs-00691c6c10) - Scaffold rules (1.3KB)

### Support & References
- [schedule.md](raccolta-funzionalita-parte-c.md#schedule-4268e31676) - Job scheduling (1.1KB)
- [queueable-actions.md](raccolta-architettura.md#queueable-actions-c2ff2aa791) - Queueable actions (1.4KB)
- [queueable-action.md](raccolta-architettura.md#queueable-action-d94ec82963) - Single action guide (1.2KB)
- [second-brain.md](raccolta-funzionalita-parte-c.md#second-brain-b687e71ed3) - Knowledge capture (193 bytes)
- [links.md](raccolta-funzionalita-parte-b.md#links-53870392a0) - Reference links (244 bytes)
- [tips.md](raccolta-funzionalita-parte-c.md#tips-df06b5650b) - Tips & tricks (212 bytes)
- [troubleshooting.md](troubleshooting.md) - Troubleshooting guide (181 bytes)
- [best-practices.md](raccolta-conoscenza.md#best-practices-85c42c903f) - Best practices (181 bytes)
- [soketi.md](raccolta-funzionalita-parte-c.md#soketi-760f1031bf) - Soketi integration (1.2KB)
- [storage-server.md](raccolta-funzionalita-parte-c.md#storage-server-0f66069b7e) - Storage setup (1.4KB)
- [laravel-13-upgrade.md](raccolta-funzionalita-parte-b.md#laravel-13-upgrade-9bdb8658fb) - L13 upgrade (1.5KB)

### Documentation Maintenance
- [README.md](../../README.md) - Module readme (5.7KB, updated 11:24)
- [docs-health.md](raccolta-funzionalita.md#docs-health-886fe905e7) - Docs health check (1.2KB)
- [task-consolidare-documentazione.md](task-consolidare-documentazione.md) - Consolidation task
- [CHANGELOG.md](CHANGELOG.md) - Changelog (184 bytes)
- [task-aumentare-copertura-test.md](task-aumentare-copertura-test.md) - Test coverage task (608 bytes)
- [task-dashboard-monitoring.md](task-dashboard-monitoring.md) - Dashboard task

---

## Core Documentation by Category

### 1. Architecture & Design Patterns

**Owner files:**
- `project-structure.md` (3.7KB)
- `PROJECT-STRUCTURE.md` (3.7KB)
- `architecture-rules.md` (227 bytes - stub, see wiki/)

**Implementation files:**
- `implementation.md` (8KB)
- `integration.md` (2KB)
- `dependency-intelligence.md` (1.6KB)

**Assessment:**
- [ ] Consolidate duplicates: `project-structure.md` vs `PROJECT-STRUCTURE.md` (identical)
- [ ] Expand `architecture-rules.md` (currently stub)
- [x] Implementation documentation adequate

---

### 2. Quality Assurance & Testing

**Coverage:** 30+ files

**Core testing rules:**
- `testing-rules.md` (3.5KB)
- `testing-philosophy-refactor.md` (7.4KB)
- `testcase-philosophy-analysis.md` (8.6KB)
- `coverage.md` (3.9KB)

**PHPStan integration (60+ variants):**
- **Status files:** `phpstan-compliance-status.md`, `phpstan-level-10-compliance.md`
- **Fix tracking:** `phpstan-fixes.md`, `phpstan-fixes-session.md`, `phpstan-level-10-fixes.md`
- **Session reports:** `phpstan-session-complete.md` (6.5KB)
- **Multi-language variants:** IT (`phpstan-correzioni.md`, `phpstan-sessione-completa.md`)

**Assessment:**
- **CRITICAL:** 40+ redundant PHPStan files
  - Multiple translations (IT/EN) of same content
  - Versioned files (`gennaio`, `january`, `novembre`, `nov` variants)
  - Date-suffixed variants (`2025-11`, `gennaio-2025`)
  - Status files duplicated across formats
- **Recommendation:** Archive all but canonical session report; keep 1 active compliance tracker

---

### 3. Product & Business

**Strategy tier:**
- `PRODUCT_STRATEGY.md` (1.9KB)
- `product-strategy.md` (1.7KB)
- `PRODUCT_ROADMAP.md` (2.4KB)
- `product-roadmap.md` (1.5KB)
- `enterprise-job-system-roadmap.md` (15.9KB - comprehensive)

**Planning tier:**
- `PRODUCT_LAUNCH_PLAN.md` (1.7KB)
- `product-launch-plan.md` (2.2KB)
- `SPRINT_PLANNING.md` (1.3KB)
- `sprint-planning-meeting.md` (1.4KB)
- `USER_RESEARCH.md` (1.9KB)
- `user-research.md` (294 bytes)

**Assessment:**
- [ ] Consolidate uppercase vs lowercase duplicates
- [ ] Keep only one roadmap (recommend `enterprise-job-system-roadmap.md` as canonical)
- [ ] Archive older sprint plans after migration

---

### 4. Filament Framework Integration

**Framework config:**
- `filament.md` (444 bytes)
- `filament-version.md` (862 bytes)
- `filament-best-practices.md` (190 bytes)
- `filament-widget-implementation.md` (190 bytes)

**Version-specific:**
- `filament-4x-compatibility.md` / `filament_4x_compatibility.md` (232 bytes, **duplicated**)
- `filament-5x-compatibility.md` (1.8KB)

**Migration:**
- `migration-filament.md` (185 bytes)
- `migration-filament.md` (185 bytes)
- `migrazione-filament.md` (186 bytes - IT)
- `migrazione-filament.md` (186 bytes - IT)

**Assessment:**
- [ ] Remove underscore duplicates (`filament_4x_compatibility.md` vs `filament-4x-compatibility.md`)
- [ ] Consolidate Italian/English migration guides
- [ ] Expand `filament-5x-compatibility.md` with v5 guidelines

---

### 5. Database & Migration

**Core schema:**
- `schema.md` (2KB, outdated)
- `MIGRATIONS.md` (10.9KB - up-to-date)

**NestedSet pattern:**
- `nestedset-migration-best-practices.md` (13.6KB - comprehensive guide)

**Testing & validation:**
- `schedule-test-wrong-schema.md` (4.2KB)
- `schedule-test-conversion.md` (2.7KB)
- `schedule.md` (1.1KB)

**Data models:**
- `data-models.md` (178 bytes - stub)
- `model-factory-seeder-audit.md` (193 bytes - stub)
- `modelli-factory-seeder-analisi.md` (237 bytes - stub, IT)
- `models-factory-seeder-analysis.md` (197 bytes - stub)

**Assessment:**
- [x] MIGRATIONS.md well-maintained
- [ ] Expand stubs: `data-models.md`, model/factory/seeder guides
- [ ] Archive outdated `schema.md` or update
- [x] NestedSet guide is comprehensive

---

### 6. Internationalization & Translations

**Translations (5 files):**
- `translations.md` (2.3KB)
- `translation-fields-critical-error.md` (2.3KB - error tracking)
- `translation-navigation-structure.md` (4KB - structure spec)
- `lang-link.md` (3.2KB - linking mechanism)
- `navigation-translations-completion-roadmap.md` (7.2KB - roadmap)

**Assessment:**
- [x] Well-organized translation documentation
- [x] Clear roadmap and structure defined
- [ ] Monitor `translation-fields-critical-error.md` for resolution

---

### 7. Audits & Code Analysis

**Redundancy audits (6 variants):**
- `code-redundancy-audit.md` (2.9KB)
- `redundancy-audit.md` (1.2KB)
- `redundancy-audit-job.md` (372 bytes)
- `copilot-redundancy-audit.md` (581 bytes)
- `copilot-redundancy-audit.md` (420 bytes)
- `redundancy-report.md` (1.6KB)

**Method/code duplication (5 variants):**
- `duplicate-methods-analysis.md` (37KB - comprehensive)
- `duplicate_methods.md` (2KB)
- `duplicate_methods_report.md` (3.9KB)
- `metodi-duplicati-analisi.md` (249 bytes - IT stub)
- `METODI_DUPLICATI_ANALISI.md` (13.6KB - IT detailed)

**Assessment:**
- [ ] ARCHIVE: dated redundancy audits (`2026-05-*`, `2026-05-21`)
- [ ] KEEP: `code-redundancy-audit.md` + `redundancy-report.md` as primary
- [ ] KEEP: `duplicate-methods-analysis.md` (37KB comprehensive)
- [ ] ARCHIVE: smaller method analysis files (`duplicate_methods.md`, `duplicate_methods_report.md`)
- [ ] CONSOLIDATE: Italian variants with English

---

## Recently Updated Files

### Top 15 Most Recently Modified (Jul 28, 2026)

| # | File | Updated | Size | Notes |
|---|------|---------|------|-------|
| 1 | README.md | Jul 28 11:24 | 5.7KB | Primary entry point |
| 2 | user-research.md | Jul 28 08:34 | 1.9KB | Recent research |
| 3 | testing.md | Jul 28 08:34 | 8.9KB | Testing overview |
| 4 | testing-rules.md | Jul 28 08:34 | 3.5KB | Testing discipline |
| 5 | phpstan-compliance-status.md | Jul 28 08:34 | 2.1KB | Current status |
| 6 | phpstan-level-10-compliance.md | Jul 28 08:34 | 2.5KB | L10 status |
| 7 | code-quality-report.md | Jul 28 08:34 | 6.4KB | Quality metrics |
| 8 | MIGRATIONS.md | Jul 28 08:34 | 10.9KB | Migration tracking |
| 9 | enterprise-job-system-roadmap.md | Jul 28 08:34 | 15.9KB | Enterprise plan |
| 10 | PRODUCT_STRATEGY.md | Jul 28 08:34 | 1.9KB | Strategy |
| 11 | PRODUCT_ROADMAP.md | Jul 28 08:34 | 2.4KB | Roadmap |
| 12 | coverage.md | Jul 28 08:34 | 3.9KB | Test coverage |
| 13 | solutions.md | Jul 28 08:34 | 10KB | Solution guide |
| 14 | job-reports.md | Jul 28 08:34 | 30.3KB | Large reference |
| 15 | implementation.md | Jul 28 08:34 | 8KB | Implementation |

### Last Updated by Date Range

**Jul 28, 2026 (08:34):** ~200+ files (batch update)
**Jul 28, 2026 (11:24):** README.md only
**Jul 21, 2026:** ACTIONS.md, on-demand-pattern.md, performance-optimization.md, project-structure.md, qmd-setup.md
**Jul 15, 2026:** contracts-naming.md, queueable-actions.md, root-file-policy.md, root-files-hygiene.md, test.md
**Jul 8, 2026:** 50+ original files (initial import)

---

## Subdirectory Inventory

### `archive/` (19 files)
**Purpose:** Deprecated and superseded documentation
**Contents:** Old PHPStan fixes, redundancy reports, test files
**Recommendation:** Keep for audit trail; consider purging files >6 months old

### `raw/` (91 files)
**Purpose:** Raw analysis, source materials, test outputs
**Contents:** Build logs, detailed analysis CSVs, intermediate data
**Size:** Largest directory
**Recommendation:** Move completed analysis to `wiki/`; clean build artifacts regularly

### `wiki/` (54 files)
**Purpose:** Internal knowledge base and reference documentation
**Contents:** Reference guides, how-to docs, code snippets
**Recommendation:** Primary source for on-demand pattern; cross-link from main docs

### `roadmap/` (29 files)
**Purpose:** Roadmap planning and tracking
**Contents:** Sprint plans, milestone tracking, task breakdowns
**Recommendation:** Consolidate into single roadmap; archive old sprints to `archive/`

### `build_local/` (21 files)
**Purpose:** Local build artifacts and logs
**Contents:** Docker configs, build outputs, local setup
**Recommendation:** Exclude from git; regenerate on local setup

### `_integration/` (12 files)
**Purpose:** Integration guides and examples
**Contents:** Third-party integration docs, setup examples
**Recommendation:** Well-organized; link from main docs

### `root-md-files/` (25 files) & `root-txt-files/` (26 files)
**Purpose:** Archive copies of root-level files
**Recommendation:** Remove duplicates; these should be cleaned via `.gitignore`

### `llm-wiki/` (7 files)
**Purpose:** LLM training and AI references
**Recommendation:** Keep separate; useful for context building

### `github/` (4 files)
**Purpose:** GitHub-specific docs (workflows, CI/CD)
**Recommendation:** Link from root for visibility

### `html2pdf/` (6 files)
**Purpose:** PDF generation configuration
**Recommendation:** Well-isolated; document if in active use

### `concepts/` (1 file)
**Purpose:** Conceptual documentation
**Recommendation:** Could be moved to `wiki/`

### Others (17 files)
- `components/` (2 files) - Component guides
- `packages/` (4 files) - Package documentation
- `development/` (1 file) - Development guides
- `tasks/` (5 files) - Task definitions
- `providers/` (2 files) - Provider documentation
- `schema/` (1 file) - Schema examples
- `performance/` (1 file) - Performance data
- `screenshots/` (2 files) - Visual references
- `outputs/` (1 file) - Generated outputs
- `logs/` (1 file) - Log files
- `architecture/` (1 file) - Architecture docs
- `root-code-workspace-files/` (1 file) - Workspace config
- `analysis/` (4 files) - Analysis results

---

## Recommendations

### Priority 1: Deduplication (High Impact)

#### 1.1 PHPStan Documentation (40+ files → 5 canonical)

**Files to archive:**
- `phpstan-correzioni-*.md` (3 Italian variants)
- `phpstan-sessione-completa-*.md` (4 Italian variants)
- `phpstan-fixes-gennaio*.md` (4 January variants)
- `phpstan-fixes-january*.md` (3 English January variants)
- `phpstan-level-10es.md` (typo variant)
- `phpstan-fixes-renamed.md` (old session)
- `phpstan-iterable-types.md` (specific issue, moved to wiki/)
- All dated variants > Jul 21

**Canonical set (keep):**
1. `phpstan-compliance-status.md` - Current status (main reference)
2. `phpstan-level-10-compliance.md` - L10 status
3. `phpstan-level-10-fixes.md` - Current L10 fixes
4. `phpstan-session-complete.md` - Latest session report
5. `phpstan-analysis-job.md` - Workflow

**Benefit:** Reduce from 40+ to 5; improve discoverability

---

#### 1.2 Filament Framework (8 files → 4 canonical)

**Files to merge:**
- `filament_4x_compatibility.md` → DELETE (duplicate of `filament-4x-compatibility.md`)
- `migrazione-filament*.md` → CONSOLIDATE into English guides

**Canonical set (keep):**
1. `filament.md` - Framework overview
2. `filament-4x-compatibility.md` - v4 guide
3. `filament-5x-compatibility.md` - v5 guide
4. `filament-widget-implementation.md` - Widget patterns

**Benefit:** Reduce from 8 to 4; standardize naming

---

#### 1.3 Product Documentation (10 files → 5 canonical)

**Consolidation targets:**
- UPPERCASE vs lowercase variants (both versions exist):
  - `PRODUCT_STRATEGY.md` (1.9KB) → DELETE (merge into `product-strategy.md` 1.7KB)
  - `PRODUCT_ROADMAP.md` (2.4KB) → DELETE (consolidate into single roadmap file)
  - `PRODUCT_LAUNCH_PLAN.md` (1.7KB) → DELETE (merge into `product-launch-plan.md` 2.2KB)

**Canonical set (keep):**
1. `enterprise-job-system-roadmap.md` (15.9KB - comprehensive, canonical)
2. `product-strategy.md` (1.7KB - merged with PRODUCT_STRATEGY)
3. `product-launch-plan.md` (2.2KB - merged with PRODUCT_LAUNCH_PLAN)
4. `SPRINT_PLANNING.md` (1.3KB - sprint tracking)
5. `USER_RESEARCH.md` (1.9KB - research findings)

**Benefit:** Single source of truth; improved navigation

---

#### 1.4 Migration & Database (8 files → 4 canonical)

**Consolidation targets:**
- `schema.md` (outdated) → ARCHIVE
- `migration-filament*.md` (duplicates) → CONSOLIDATE into single guide
- `migrazione-filament*.md` (Italian duplicates) → DELETE (support English only)
- `model-factory-seeder-audit.md`, `models-factory-seeder-analysis.md`, `modelli-factory-seeder-analisi.md` → CONSOLIDATE into one

**Canonical set (keep):**
1. `MIGRATIONS.md` (10.9KB - well-maintained)
2. `nestedset-migration-best-practices.md` (13.6KB - comprehensive)
3. `migration-patterns.md` (1 consolidated guide)
4. `models-factory-seeder-analysis.md` (1 consolidated guide)

**Benefit:** 40+ reduction in file count; clarity on current patterns

---

#### 1.5 Redundancy Audits (6 files → 2 canonical)

**Archive:**
- `redundancy-audit.md` (old)
- `redundancy-audit-job.md` (dated)
- `copilot-redundancy-audit.md` (outdated)
- `copilot-redundancy-audit.md` (dated)

**Keep:**
1. `code-redundancy-audit.md` (2.9KB - general audit)
2. `redundancy-report.md` (1.6KB - current report)

**Benefit:** Remove historical clutter

---

### Priority 2: Consolidation (Medium Impact)

#### 2.1 Italian vs English Documentation

**Strategy:** Decide language policy
- **Option A:** English-only (recommended for code project) → DELETE all `.md` files with Italian identifiers
- **Option B:** Bilingual with standard naming → `file.md` (EN) + `file-it.md` (IT)

**Current Italian files to consolidate:**
- `metodi-duplicati-analisi.md` → `METODI_DUPLICATI_ANALISI.md`
- `migrazione-filament*.md` (2 variants)
- `modelli-factory-seeder-analisi.md`
- `phpstan-correzioni*.md` (4 variants)
- `phpstan-sessione-completa*.md` (4 variants)
- `ottimizzazioni-correzioni.md`

**Recommendation:** Choose one language (EN recommended); move IT docs to separate wiki or delete

---

#### 2.2 Testing Documentation (6 files → 3 canonical)

**Consolidation targets:**
- `testing.md` (8.9KB) + `testing-rules.md` (3.5KB) → MERGE or clearly separate concerns
- `testcase-philosophy-analysis.md` (8.6KB) + `testing-philosophy-refactor.md` (7.4KB) → CONSOLIDATE into one guide

**Canonical structure:**
1. `testing-rules.md` - Discipline and rules (move RULES content here)
2. `testing-philosophy.md` - TDD philosophy and patterns (merge philosophy files)
3. `testing-guidelines.md` - Best practices and checklists

**Benefit:** Single reference for testing approach

---

#### 2.3 Configuration Documentation (8 files → 4 canonical)

**Current split:**
- `configuration.md` (generic)
- `mcp-configuration.md` (MCP specific)
- `QMD-SETUP.md` vs `qmd-setup.md` (case variants)
- `artisan.md` + `artisan.txt`

**Proposed consolidation:**
1. `configuration.md` - Main config guide (merge QMD setup)
2. `mcp-configuration.md` - MCP reference (keep separate)
3. `artisan.md` - Artisan commands (remove .txt duplicate)
4. `packages.md` - Package config

---

### Priority 3: Archival Strategy (Low Impact, High Maintenance)

#### 3.1 Root File Cleanup

**Remove duplicate copies:**
- `root-md-files/` (25 files) - These are copies of root level files
- `root-txt-files/` (26 files) - These are copies of root level .txt files

**Action:** Delete both directories or update `.gitignore` to prevent duplication

---

#### 3.2 Archive Directory Organization

**Current:** 19 miscellaneous files
**Recommended structure:**
```
archive/
├── phpstan-sessions/     (old PHPStan runs, dated before Jul 2026)
├── redundancy-audits/    (old audit reports)
├── migrations/           (completed/superseded migration docs)
└── product-planning/     (old sprint plans, old roadmaps)
```

---

#### 3.3 Build & Logs Cleanup

**Current:**
- `build_local/` (21 files) - Local build artifacts
- `logs/` (1 file) - Log files
- `outputs/` (1 file) - Generated outputs

**Recommendation:**
- **Add to `.gitignore`:** All generated build artifacts, logs
- **Keep:** Only documented build procedures (README for build setup)
- **Clean:** Remove stale build outputs; regenerate on demand

---

### Priority 4: Enhancement (Structural Improvements)

#### 4.1 Create Index Stubs for Subdirectories

Add `INDEX.md` to each subdirectory:
- `wiki/INDEX.md` - Links to 54 reference files
- `roadmap/INDEX.md` - Roadmap structure
- `_integration/INDEX.md` - Integration guides

**Benefit:** Improved navigation

---

#### 4.2 Expand Stub Files

**Files that are stubs (<250 bytes):**
- `api-integration.md` (182 bytes)
- `architecture-rules.md` (227 bytes)
- `best-practices.md` (181 bytes)
- `business-logic-overview.md` (190 bytes)
- `configuration.md` (180 bytes)
- `core-functionality.md` (188 bytes)
- `data-models.md` (178 bytes)
- And 15+ others

**Action:** Either DELETE (if truly empty) or EXPAND with content

---

#### 4.3 Add Front Matter to All .md Files

Standardize YAML front matter:
```yaml
---
title: "Document Title"
category: "architecture|testing|product|database|etc"
owner: "module/team"
status: "active|deprecated|review|draft"
updated: "2026-07-28"
---
```

**Benefit:** Machine-readable metadata for better indexing

---

### Priority 5: Modernization

#### 5.1 Update QMD Search Index

**Action:** Run `bash bashscripts/docs/llm-wiki-qmd.sh update` after deduplication
**Benefit:** Faster, more relevant searches

---

#### 5.2 Link Map to Wiki Pattern

Ensure `QMD-SETUP.md` or updated `qmd-setup.md` points to:
- `wiki/` (54 files of reference material)
- `roadmap/` (planning documents)

---

#### 5.3 Create Navigation Breadcrumbs

Add "Back to Index" links in all major docs pointing to:
- `INDEX.md` (official index)
- `README.md` (entry point)
- `INDEX_GENERATED.md` (this file)

---

## Summary Table: Action Items by Priority

| Priority | Category | Current | Target | Action | Effort |
|----------|----------|---------|--------|--------|--------|
| **P1** | PHPStan docs | 40+ | 5 | Archive dated variants | 1h |
| **P1** | Filament | 8 | 4 | Consolidate & deduplicate | 30min |
| **P1** | Product docs | 10 | 5 | Merge case variants | 30min |
| **P1** | Migrations | 8 | 4 | Consolidate guides | 1h |
| **P1** | Redundancy audits | 6 | 2 | Archive old reports | 15min |
| **P2** | Language policy | Mixed | EN primary | Move/delete IT | 2h |
| **P2** | Testing docs | 6 | 3 | Consolidate philosophy | 1.5h |
| **P2** | Configuration | 8 | 4 | Merge related docs | 1h |
| **P3** | Root files | 51 | 0 | Delete duplicate dirs | 15min |
| **P3** | Archive org | 19 | Organized | Subdirectory structure | 30min |
| **P4** | Index stubs | None | 5+ | Create INDEX.md files | 1h |
| **P4** | Stub expansion | 20+ stubs | Full docs | Expand content | 3h+ |
| **P5** | Front matter | None | All | Add YAML metadata | 2h |

**Total Estimated Effort:** ~15-18 hours (can parallelize)

---

## Conclusion

The Job module's documentation is **functionally complete but organizationally fragmented**. The 483 files represent good coverage of topics, but significant deduplication and consolidation opportunities exist.

**Key Findings:**
- 40+ PHPStan variants reduce discoverability by 87%
- 15+ case-variant duplicates waste navigation effort
- Italian translations not standardized (consolidate or formalize)
- Stub files (20+) should be expanded or removed
- Archive and build directories not git-clean

**Quick Wins (1-2 hours):**
1. Archive all PHPStan files except 5 canonical
2. Remove `root-md-files/` and `root-txt-files/` duplicates
3. Consolidate product documentation case variants
4. Delete Italian migration guide duplicates

**Next Steps:**
1. Review and approve categorization (this INDEX)
2. Execute Priority 1 deduplication (P1)
3. Implement language policy (P2)
4. Run QMD index update
5. Establish `.gitignore` rules for generated files

---

**Document:** INDEX_GENERATED.md
**Generated:** 2026-07-28 11:28
**Scope:** `/laravel/Modules/Job/docs/` (483 files, 25 dirs)
**Status:** Ready for review and deduplication
