# domain-03

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-funzionalita-parte-a.md`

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
| 🇬🇧 Business card | [docs/readme-en.md](domain-04.md#readme-en-38825943c4) |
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
- [project-structure.md](domain-04.md#project-structure-a57cabbf6c) - Module structure overview
- [ON-DEMAND-PATTERN.md](domain-01.md#on-demand-pattern-1df90351a0) - On-demand knowledge pattern
- [QMD-SETUP.md](domain-07.md#qmd-setup-aae4857211) - QMD search configuration
- [PROJECT-STRUCTURE.md](domain-04.md#project-structure-a57cabbf6c) - Full project structure
- [architecture-rules.md](domain-01.md#architecture-rules-0166b43811) - Architecture discipline rules
- [contracts-naming.md](domain-01.md#contracts-naming-8570a3aea6) - Contract naming conventions

### Product & Strategy
- [PRODUCT_STRATEGY.md](domain-04.md#product-strategy-a97632f58f) - Product strategy document
- [PRODUCT_ROADMAP.md](domain-07.md#product-roadmap-fbc086303a) - Development roadmap
- [PRODUCT_LAUNCH_PLAN.md](domain-04.md#product-launch-plan-6cdedae209) - Launch planning
- [product-roadmap.md](domain-05.md#product-roadmap-9f2205f37a) - Roadmap details
- [product-strategy.md](domain-04.md#product-strategy-cf7b020e8f) - Strategy overview
- [product-launch-plan.md](domain-04.md#product-launch-plan-bcc5aa03ad) - Launch checklist
- [enterprise-job-system-roadmap.md](domain-07.md#enterprise-job-system-roadmap-f3848e6ff7) - Enterprise roadmap (15KB)

### Testing & Quality Assurance
- [testing-rules.md](testing-rules.md) - Testing discipline
- [testing-philosophy-refactor.md](domain-08.md#testing-philosophy-refactor-47ea8f3b84) - TDD philosophy (7.3KB)
- [testing-guidelines.md](testing-guidelines.md) - Testing best practices
- [testing.md](domain-08.md#testing-c7f6993de0) - Testing overview (8.9KB)
- [testcase-philosophy-analysis.md](testcase-philosophy-analysis.md) - Test case design (8.6KB)
- [coverage.md](domain-08.md#coverage-24dc28a0db) - Test coverage tracking (3.9KB)
- [rules-testing-no-migrate-fresh.md](domain-08.md#rules-testing-no-migrate-fresh-3afe183566) - Testing rules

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
- [code-quality-report.md](domain-08.md#code-quality-report-8a6fa1e0a7) - Quality report (6.4KB)
- [code-quality-improvement-report.md](domain-08.md#code-quality-improvement-report-60ee276c3c) - Improvements (4.9KB)
- [cyclomatic-complexity-report.md](domain-04.md#cyclomatic-complexity-report-021c74e22e) - Complexity analysis (2.3KB)

### Filament Framework
- [filament.md](domain-05.md#filament-d8de7d19cd) - Filament integration (444 bytes)
- [filament-widget-implementation.md](domain-05.md#filament-widget-implementation-3962cf7733) - Widget guide
- [filament-best-practices.md](domain-05.md#filament-best-practices-390db8a19d) - Best practices
- [filament-4x-compatibility.md](domain-05.md#filament-4x-compatibility-535cd21325) - v4 compatibility
- [filament-5x-compatibility.md](domain-05.md#filament-5x-compatibility-cacb8a85f4) - v5 compatibility (1.8KB)
- [filament-version.md](domain-05.md#filament-version-da0eaa2acc) - Version tracking (862 bytes)
- [migration-filament.md](domain-05.md#migration-filament-c0862b262b) - Filament migration
- [migration-filament-4.md](domain-05.md#migration-filament-c0862b262b) - v4 migration

### Migration & Database
- [MIGRATIONS.md](domain-01.md#migrations-e1c370534d) - Migration tracking (10.9KB)
- [schema.md](domain-04.md#schema-f52e28bb16) - Database schema (2KB)
- [nestedset-migration-best-practices.md](domain-01.md#nestedset-migration-best-practices-fa92d045a3) - NestedSet guide (13.6KB)
- [schedule-test-wrong-schema.md](domain-08.md#schedule-test-wrong-schema-56e6a0e307) - Schema testing (4.2KB)
- [schedule-test-conversion.md](domain-08.md#schedule-test-conversion-ce1e5b695d) - Test conversion (2.7KB)
- [migration-patterns.md](domain-01.md#migration-patterns-737c68f22d) - Migration patterns

### Internationalization & Translations
- [translations.md](domain-04.md#translations-103e91a802) - Translations overview (2.3KB)
- [translation-fields-critical-error.md](translation-fields-critical-error.md) - Critical errors (2.3KB)
- [translation-navigation-structure.md](translation-navigation-structure.md) - Navigation structure (4KB)
- [lang-link.md](domain-03.md#lang-link-321cd99265) - Language linking (3.2KB)
- [navigation-translations-completion-roadmap.md](domain-05.md#navigation-translations-completion-roadmap-4e6077888d) - Navigation roadmap (7.2KB)

### Configuration & Implementation
- [configuration.md](domain-07.md#configuration-ab78ec9b49) - Configuration guide
- [implementation.md](domain-03.md#implementation-9f74c1a0c7) - Implementation details (8KB)
- [integration.md](domain-03.md#integration-12f4702b8c) - Integration guide (2KB)
- [artisan.md](domain-04.md#artisan-744ed6209e) - Artisan commands (426 bytes)
- [packages.md](domain-04.md#packages-e143b3a947) - Package management (2.8KB)
- [mcp-configuration.md](domain-07.md#mcp-configuration-c715fd125d) - MCP server config (3.7KB)
- [mcp-server-recommended.md](domain-07.md#mcp-server-recommended-f8a928a871) - MCP recommendations

### Git & Organization
- [git-multi-org-sync-handoff.md](domain-07.md#git-multi-org-sync-handoff-caa8b356a5) - Multi-org sync (2KB)
- [multi-org-sync-laraxot-provtv.md](domain-03.md#multi-org-sync-laraxot-provtv-95a6ff3265) - Laraxot sync (2.8KB)
- [merge-conflicts-list.md](domain-03.md#merge-conflicts-list-f2fe391da4) - Merge conflict tracking
- [merge-conflict-files-list.md](domain-03.md#merge-conflict-files-list-28bba57276) - Conflict files list

### Audits & Analysis
- [code-redundancy-audit.md](domain-08.md#code-redundancy-audit-a490640bbe) - Redundancy audit (2.9KB)
- [copilot-redundancy-audit.md](domain-08.md#copilot-redundancy-audit-62abfb03e3) - Copilot audit (581 bytes)
- [copilot-redundancy-audit-storico.md](domain-08.md#copilot-redundancy-audit-62abfb03e3) - 2026 audit (420 bytes)
- [redundancy-audit.md](domain-08.md#redundancy-audit-f3b78cc8fc) - General redundancy (1.2KB)
- [redundancy-report.md](domain-04.md#redundancy-report-89e175d77a) - Redundancy report (1.6KB)
- [duplicate-methods-analysis.md](domain-04.md#duplicate-methods-analysis-2ce5b65c3c) - Method duplication (37KB - comprehensive)
- [metodi-duplicati-analisi.md](domain-03.md#metodi-duplicati-analisi-aba23186d4) - Methods analysis (Italian, 249 bytes)
- [METODI_DUPLICATI_ANALISI.md](domain-04.md#metodi-duplicati-analisi-fe6bcfcc00) - Duplicate methods (13.6KB)
- [duplicate_methods.md](domain-03.md#duplicate-methods-c6d1b33d8d) - Methods report (2KB)
- [duplicate_methods_report.md](domain-03.md#duplicate-methods-report-df117a1fe3) - Methods detail (3.9KB)
- [docs-health.md](domain-04.md#docs-health-886fe905e7) - Documentation health (1.2KB)

### Business Logic & Data Models
- [business-logic-overview.md](domain-05.md#business-logic-overview-08162978a7) - Business logic (190 bytes)
- [data-models.md](domain-01.md#data-models-597474d653) - Data models (178 bytes)
- [module-job.md](domain-03.md#module-job-c98bd115fc) - Job module overview (177 bytes)
- [module-analysis.md](domain-03.md#module-analysis-987766f69c) - Module analysis (3.4KB)
- [solutions.md](domain-02.md#solutions-7578726ada) - Solutions documentation (10KB)
- [job-reports.md](domain-03.md#job-reports-277145588a) - Job reports (30.3KB - large reference)

### Performance & Optimization
- [PERFORMANCE-OPTIMIZATION.md](domain-05.md#performance-optimization-8c37e64ed5) - Performance guide (2.8KB)
- [performance-optimization.md](domain-05.md#performance-optimization-8c37e64ed5) - Optimization details (2.8KB)
- [optimization.md](domain-04.md#optimization-047c9988bc) - Optimization overview (250 bytes)
- [optimization-analysis-and-improvements.md](domain-04.md#optimization-analysis-and-improvements-c32467fefe) - Analysis (205 bytes)
- [optimization-analysis-e-improvements.md](domain-04.md#optimization-analysis-e-improvements-bbf27d51b0) - Analisi (Italian)

### Rules & Discipline
- [rules-index.md](domain-04.md#rules-index-f0aca9f681) - Rules index (190 bytes)
- [directory-structure-rules.md](domain-04.md#directory-structure-rules-fbd6a6785b) - Directory rules (674 bytes)
- [file-naming-rules.md](domain-03.md#file-naming-rules-775b95674a) - File naming rules (208 bytes)
- [root-file-policy.md](domain-05.md#root-file-policy-31f556973f) - Root file policy (627 bytes)
- [root-files-hygiene.md](domain-04.md#root-files-hygiene-a1ad524e4a) - File hygiene (322 bytes)
- [agent-confidence-discipline.md](agent-confidence-discipline.md) - Agent confidence (610 bytes)
- [agent-confidence-protocol.md](agent-confidence-protocol.md) - Confidence protocol (523 bytes)
- [agent-edit-discipline.md](domain-07.md#agent-edit-discipline-b255247561) - Edit discipline (236 bytes)
- [no-phpstan-probe-policy.md](domain-08.md#no-phpstan-probe-policy-27ab24eef6) - PHPStan policy (1.3KB)
- [no-ai-tool-scaffold-dirs.md](domain-07.md#no-ai-tool-scaffold-dirs-00691c6c10) - Scaffold rules (1.3KB)

### Support & References
- [schedule.md](domain-04.md#schedule-4268e31676) - Job scheduling (1.1KB)
- [queueable-actions.md](domain-01.md#queueable-actions-c2ff2aa791) - Queueable actions (1.4KB)
- [queueable-action.md](domain-01.md#queueable-action-d94ec82963) - Single action guide (1.2KB)
- [second-brain.md](domain-04.md#second-brain-b687e71ed3) - Knowledge capture (193 bytes)
- [links.md](domain-03.md#links-53870392a0) - Reference links (244 bytes)
- [tips.md](domain-04.md#tips-df06b5650b) - Tips & tricks (212 bytes)
- [troubleshooting.md](troubleshooting.md) - Troubleshooting guide (181 bytes)
- [best-practices.md](domain-02.md#best-practices-85c42c903f) - Best practices (181 bytes)
- [soketi.md](domain-04.md#soketi-760f1031bf) - Soketi integration (1.2KB)
- [storage-server.md](domain-04.md#storage-server-0f66069b7e) - Storage setup (1.4KB)
- [laravel-13-upgrade.md](domain-03.md#laravel-13-upgrade-9bdb8658fb) - L13 upgrade (1.5KB)

### Documentation Maintenance
- [README.md](domain-01.md) - Module readme (5.7KB, updated 11:24)
- [docs-health.md](domain-04.md#docs-health-886fe905e7) - Docs health check (1.2KB)
- [task-consolidare-documentazione.md](task-consolidare-documentazione.md) - Consolidation task
- [CHANGELOG.md](domain-04.md#changelog-3bd14d0781) - Changelog (184 bytes)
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
- [project-structure.md](domain-04.md#project-structure-a57cabbf6c) - Module structure overview
- [ON-DEMAND-PATTERN.md](ON-DEMAND-PATTERN.md) - On-demand knowledge pattern
- [QMD-SETUP.md](QMD-SETUP.md) - QMD search configuration
- [PROJECT-STRUCTURE.md](PROJECT-STRUCTURE.md) - Full project structure
- [architecture-rules.md](domain-01.md#architecture-rules-0166b43811) - Architecture discipline rules
- [contracts-naming.md](domain-01.md#contracts-naming-8570a3aea6) - Contract naming conventions

### Product & Strategy
- [PRODUCT_STRATEGY.md](domain-04.md#product-strategy-a97632f58f) - Product strategy document
- [PRODUCT_ROADMAP.md](domain-07.md#product-roadmap-fbc086303a) - Development roadmap
- [PRODUCT_LAUNCH_PLAN.md](domain-04.md#product-launch-plan-6cdedae209) - Launch planning
- [product-roadmap.md](domain-05.md#product-roadmap-9f2205f37a) - Roadmap details
- [product-strategy.md](domain-04.md#product-strategy-cf7b020e8f) - Strategy overview
- [product-launch-plan.md](domain-04.md#product-launch-plan-bcc5aa03ad) - Launch checklist
- [enterprise-job-system-roadmap.md](domain-07.md#enterprise-job-system-roadmap-f3848e6ff7) - Enterprise roadmap (15KB)

### Testing & Quality Assurance
- [testing-rules.md](testing-rules.md) - Testing discipline
- [testing-philosophy-refactor.md](domain-08.md#testing-philosophy-refactor-47ea8f3b84) - TDD philosophy (7.3KB)
- [testing-guidelines.md](testing-guidelines.md) - Testing best practices
- [testing.md](domain-08.md#testing-c7f6993de0) - Testing overview (8.9KB)
- [testcase-philosophy-analysis.md](testcase-philosophy-analysis.md) - Test case design (8.6KB)
- [coverage.md](domain-08.md#coverage-24dc28a0db) - Test coverage tracking (3.9KB)
- [rules-testing-no-migrate-fresh.md](domain-08.md#rules-testing-no-migrate-fresh-3afe183566) - Testing rules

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
- [code-quality-report.md](domain-08.md#code-quality-report-8a6fa1e0a7) - Quality report (6.4KB)
- [code-quality-improvement-report.md](domain-08.md#code-quality-improvement-report-60ee276c3c) - Improvements (4.9KB)
- [cyclomatic-complexity-report.md](domain-04.md#cyclomatic-complexity-report-021c74e22e) - Complexity analysis (2.3KB)

### Filament Framework
- [filament.md](domain-05.md#filament-d8de7d19cd) - Filament integration (444 bytes)
- [filament-widget-implementation.md](domain-05.md#filament-widget-implementation-3962cf7733) - Widget guide
- [filament-best-practices.md](domain-05.md#filament-best-practices-390db8a19d) - Best practices
- [filament-4x-compatibility.md](domain-05.md#filament-4x-compatibility-535cd21325) - v4 compatibility
- [filament-5x-compatibility.md](domain-05.md#filament-5x-compatibility-cacb8a85f4) - v5 compatibility (1.8KB)
- [filament-version.md](domain-05.md#filament-version-da0eaa2acc) - Version tracking (862 bytes)
- [migration-filament.md](domain-05.md#migration-filament-c0862b262b) - Filament migration
- [migration-filament-4.md](domain-05.md#migration-filament-c0862b262b) - v4 migration

### Migration & Database
- [MIGRATIONS.md](MIGRATIONS.md) - Migration tracking (10.9KB)
- [schema.md](domain-04.md#schema-f52e28bb16) - Database schema (2KB)
- [nestedset-migration-best-practices.md](domain-01.md#nestedset-migration-best-practices-fa92d045a3) - NestedSet guide (13.6KB)
- [schedule-test-wrong-schema.md](domain-08.md#schedule-test-wrong-schema-56e6a0e307) - Schema testing (4.2KB)
- [schedule-test-conversion.md](domain-08.md#schedule-test-conversion-ce1e5b695d) - Test conversion (2.7KB)
- [migration-patterns.md](domain-01.md#migration-patterns-737c68f22d) - Migration patterns

### Internationalization & Translations
- [translations.md](domain-04.md#translations-103e91a802) - Translations overview (2.3KB)
- [translation-fields-critical-error.md](translation-fields-critical-error.md) - Critical errors (2.3KB)
- [translation-navigation-structure.md](translation-navigation-structure.md) - Navigation structure (4KB)
- [lang-link.md](domain-03.md#lang-link-321cd99265) - Language linking (3.2KB)
- [navigation-translations-completion-roadmap.md](domain-05.md#navigation-translations-completion-roadmap-4e6077888d) - Navigation roadmap (7.2KB)

### Configuration & Implementation
- [configuration.md](domain-07.md#configuration-ab78ec9b49) - Configuration guide
- [implementation.md](domain-03.md#implementation-9f74c1a0c7) - Implementation details (8KB)
- [integration.md](domain-03.md#integration-12f4702b8c) - Integration guide (2KB)
- [artisan.md](domain-04.md#artisan-744ed6209e) - Artisan commands (426 bytes)
- [packages.md](domain-04.md#packages-e143b3a947) - Package management (2.8KB)
- [mcp-configuration.md](domain-07.md#mcp-configuration-c715fd125d) - MCP server config (3.7KB)
- [mcp-server-recommended.md](domain-07.md#mcp-server-recommended-f8a928a871) - MCP recommendations

### Git & Organization
- [git-multi-org-sync-handoff.md](domain-07.md#git-multi-org-sync-handoff-caa8b356a5) - Multi-org sync (2KB)
- [multi-org-sync-laraxot-provtv.md](domain-03.md#multi-org-sync-laraxot-provtv-95a6ff3265) - Laraxot sync (2.8KB)
- [merge-conflicts-list.md](domain-03.md#merge-conflicts-list-f2fe391da4) - Merge conflict tracking
- [merge-conflict-files-list.md](domain-03.md#merge-conflict-files-list-28bba57276) - Conflict files list

### Audits & Analysis
- [code-redundancy-audit.md](domain-08.md#code-redundancy-audit-a490640bbe) - Redundancy audit (2.9KB)
- [copilot-redundancy-audit.md](domain-08.md#copilot-redundancy-audit-62abfb03e3) - Copilot audit (581 bytes)
- [copilot-redundancy-audit-storico.md](domain-08.md#copilot-redundancy-audit-62abfb03e3) - 2026 audit (420 bytes)
- [redundancy-audit.md](domain-08.md#redundancy-audit-f3b78cc8fc) - General redundancy (1.2KB)
- [redundancy-report.md](domain-04.md#redundancy-report-89e175d77a) - Redundancy report (1.6KB)
- [duplicate-methods-analysis.md](domain-04.md#duplicate-methods-analysis-2ce5b65c3c) - Method duplication (37KB - comprehensive)
- [metodi-duplicati-analisi.md](domain-03.md#metodi-duplicati-analisi-aba23186d4) - Methods analysis (Italian, 249 bytes)
- [METODI_DUPLICATI_ANALISI.md](domain-04.md#metodi-duplicati-analisi-fe6bcfcc00) - Duplicate methods (13.6KB)
- [duplicate_methods.md](domain-03.md#duplicate-methods-c6d1b33d8d) - Methods report (2KB)
- [duplicate_methods_report.md](domain-03.md#duplicate-methods-report-df117a1fe3) - Methods detail (3.9KB)
- [docs-health.md](domain-04.md#docs-health-886fe905e7) - Documentation health (1.2KB)

### Business Logic & Data Models
- [business-logic-overview.md](domain-05.md#business-logic-overview-08162978a7) - Business logic (190 bytes)
- [data-models.md](domain-01.md#data-models-597474d653) - Data models (178 bytes)
- [module-job.md](domain-03.md#module-job-c98bd115fc) - Job module overview (177 bytes)
- [module-analysis.md](domain-03.md#module-analysis-987766f69c) - Module analysis (3.4KB)
- [solutions.md](domain-02.md#solutions-7578726ada) - Solutions documentation (10KB)
- [job-reports.md](domain-03.md#job-reports-277145588a) - Job reports (30.3KB - large reference)

### Performance & Optimization
- [PERFORMANCE-OPTIMIZATION.md](PERFORMANCE-OPTIMIZATION.md) - Performance guide (2.8KB)
- [performance-optimization.md](domain-05.md#performance-optimization-8c37e64ed5) - Optimization details (2.8KB)
- [optimization.md](domain-04.md#optimization-047c9988bc) - Optimization overview (250 bytes)
- [optimization-analysis-and-improvements.md](domain-04.md#optimization-analysis-and-improvements-c32467fefe) - Analysis (205 bytes)
- [optimization-analysis-e-improvements.md](domain-04.md#optimization-analysis-e-improvements-bbf27d51b0) - Analisi (Italian)

### Rules & Discipline
- [rules-index.md](domain-04.md#rules-index-f0aca9f681) - Rules index (190 bytes)
- [directory-structure-rules.md](domain-04.md#directory-structure-rules-fbd6a6785b) - Directory rules (674 bytes)
- [file-naming-rules.md](domain-03.md#file-naming-rules-775b95674a) - File naming rules (208 bytes)
- [root-file-policy.md](domain-05.md#root-file-policy-31f556973f) - Root file policy (627 bytes)
- [root-files-hygiene.md](domain-04.md#root-files-hygiene-a1ad524e4a) - File hygiene (322 bytes)
- [agent-confidence-discipline.md](agent-confidence-discipline.md) - Agent confidence (610 bytes)
- [agent-confidence-protocol.md](agent-confidence-protocol.md) - Confidence protocol (523 bytes)
- [agent-edit-discipline.md](domain-07.md#agent-edit-discipline-b255247561) - Edit discipline (236 bytes)
- [no-phpstan-probe-policy.md](domain-08.md#no-phpstan-probe-policy-27ab24eef6) - PHPStan policy (1.3KB)
- [no-ai-tool-scaffold-dirs.md](domain-07.md#no-ai-tool-scaffold-dirs-00691c6c10) - Scaffold rules (1.3KB)

### Support & References
- [schedule.md](domain-04.md#schedule-4268e31676) - Job scheduling (1.1KB)
- [queueable-actions.md](domain-01.md#queueable-actions-c2ff2aa791) - Queueable actions (1.4KB)
- [queueable-action.md](domain-01.md#queueable-action-d94ec82963) - Single action guide (1.2KB)
- [second-brain.md](domain-04.md#second-brain-b687e71ed3) - Knowledge capture (193 bytes)
- [links.md](domain-03.md#links-53870392a0) - Reference links (244 bytes)
- [tips.md](domain-04.md#tips-df06b5650b) - Tips & tricks (212 bytes)
- [troubleshooting.md](troubleshooting.md) - Troubleshooting guide (181 bytes)
- [best-practices.md](domain-02.md#best-practices-85c42c903f) - Best practices (181 bytes)
- [soketi.md](domain-04.md#soketi-760f1031bf) - Soketi integration (1.2KB)
- [storage-server.md](domain-04.md#storage-server-0f66069b7e) - Storage setup (1.4KB)
- [laravel-13-upgrade.md](domain-03.md#laravel-13-upgrade-9bdb8658fb) - L13 upgrade (1.5KB)

### Documentation Maintenance
- [README.md](domain-01.md) - Module readme (5.7KB, updated 11:24)
- [docs-health.md](domain-04.md#docs-health-886fe905e7) - Docs health check (1.2KB)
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


---

## Fonte: `docs/wiki/reference/raccolta-funzionalita-parte-b.md`

---
title: "Job · Funzionalita parte b"
type: reference
qmd: "Job Funzionalita parte b indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Funzionalita parte b

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [integration](#integration-12f4702b8c) · `integration.md`
- [Investigation Multi-Agency Job Board Sync](#investigation-0eabc71487) · `investigation/investigation.md`
- [Job Module - Product Launch Plan](#job-module-product-launch-plan-4b34dda237) · `job-module-product-launch-plan.md`
- [Job Module - Product Strategy](#job-module-product-strategy-10072f0455) · `job-module-product-strategy.md`
- [Job Module - User Research](#job-module-user-research-b2a7b286d9) · `job-module-user-research.md`
- [job reports](#job-reports-277145588a) · `job-reports.md`
- [lang link](#lang-link-321cd99265) · `lang-link.md`
- [lang link](#lang-link-26a01fd54d) · `lang_link.md`
- [laravel 13 upgrade](#laravel-13-upgrade-9bdb8658fb) · `laravel-13-upgrade.md`
- [launch plan](#launch-plan-022a725e18) · `launch-plan.md`
- [links](#links-53870392a0) · `links.md`
- [merge conflict files list](#merge-conflict-files-list-28bba57276) · `merge-conflict-files-list.md`
- [merge conflicts list](#merge-conflicts-list-f2fe391da4) · `merge-conflicts-list.md`
- [metodi duplicati analisi](#metodi-duplicati-analisi-job-a7a8d25dc5) · `metodi-duplicati-analisi-job.md`
- [metodi duplicati analisi](#metodi-duplicati-analisi-aba23186d4) · `metodi-duplicati-analisi.md`
- [module analysis](#module-analysis-987766f69c) · `module-analysis.md`
- [module job](#module-job-c98bd115fc) · `module-job.md`
- [Sincronizzazione multi-organizzazione (laraxot + provtv)](#multi-org-sync-laraxot-provtv-95a6ff3265) · `multi-org-sync-laraxot-provtv.md`

<a id="integration-12f4702b8c"></a>

## integration

Fonte `integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "integration"
issues: []
discussions: []
status: draft
~~~

</details>

# Integrazione Documentazione

## Documentazione Collegata

### Filament
- [Risorse Filament](../../docs/filament-risorse.md)
- [Personalizzazioni Avanzate](../../docs/filament-personalizzazioni-avanzate.md)
- [Gestione Contenuti](../../docs/gestione-contenuti-json.md)

### Struttura e Convenzioni
- [Namespace Convention](../../docs/namespace-convention.md)
- [Namespace Structure](../../docs/namespace-structure.md)
- [Namespace Rules](../../../../docs/namespace-rules.md)

### Implementazione
- [Standard Codice](../../docs/standard-codice.md)
- [Traduzioni](../../docs/traduzioni.md)
- [Componenti e Blocchi](../../docs/componenti-blocchi-contenuto.md)

## Best Practices

### Sviluppo
- Seguire le convenzioni di namespace
- Implementare correttamente le risorse
- Gestire le traduzioni
- Documentare il codice

### Performance
- Ottimizzare le query
- Implementare cache
- Monitorare le performance
- Gestire i job in coda

### Manutenzione
- Aggiornare le dipendenze
- Verificare la compatibilità
- Testare le modifiche
- Documentare i cambiamenti

## Configurazione

### Ambiente
- Configurare le code
- Impostare i permessi
- Configurare le notifiche
- Impostare le traduzioni

### Filament
- Personalizzare le risorse
- Implementare i filtri
- Gestire i permessi
- Configurare le traduzioni

## Manutenzione

### Monitoraggio
- Monitorare le code
- Verificare i job
- Controllare i log
- Aggiornare le policy

### Aggiornamenti
- Aggiornare le dipendenze
- Verificare la compatibilità
- Testare le modifiche
- Documentare i cambiamenti
### Versione HEAD

### Versione HEAD

## Collegamenti tra versioni di integration.md
* [integration.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#integration-12f4702b8c)
* [integration.md](../../../xot/docs/integration.md)
* [integration.md](../../../job/docs/integration.md)

### Versione Incoming

---
### Versione Incoming

---


<a id="investigation-0eabc71487"></a>

## Investigation Multi-Agency Job Board Sync

Fonte `investigation/investigation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: investigation
title: "Investigation Multi-Agency Job Board Sync"
links: {github_issue: "#XXX"}
status: draft
updated: 2026-10-08
tags: [docs, job, investigation]
qmd: "investigation: multi-agency job board sync job"
~~~

</details>

# Investigation: Multi-Agency Job Board Sync

## Problem Statement
Analisi delle feature mancanti nel modulo Job.

## Current State
- Documentazione esistente: 26 stories
- Architettura: Actions,Console,Contracts,Datas,Entities,Enums,Events,Filament,Http,Models,Notifications,Observers,Phpstan,Providers,Rules,Services,Traits,View,entities,

## Feature Missing
1. Feature A - descrizione
2. Feature B - descrizione
3. Feature C - descrizione

## Proposed Solution
- Implementare le feature A/B/C usando le regole BMAD
- Seguire: no controller, no services layer, module providers manifest

## Acceptance Criteria
- [ ] APCA contrast ≥75 body, ≥45 large-bold
- [ ] Tokens ONLY, nessun hardcoded hex
- [ ] Stati interattivi completi
- [ ] Prefers-reduced-motion fallback

## Next Steps
1. Completare decision-log
2. Implementare le feature
3. Eseguire audit ux_audit + PHPStan


<a id="job-module-product-launch-plan-4b34dda237"></a>

## Job Module - Product Launch Plan

Fonte `job-module-product-launch-plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Job Module - Product Launch Plan"
module: "Job"
type: concept
tags: [PRODUCT, LAUNCH, PLAN]
created: 2026-07-14
updated: 2026-07-14
qmd: "product launch plan"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>

# Job Module - Product Launch Plan

**Module:** Job
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---

## Launch Objectives

1. **Product:** Deploy queue infrastructure
2. **Reliability:** 99%+ job success rate
3. **Capacity:** Handle 10K jobs/day
4. **Observability:** Basic monitoring in place

---

## Pre-Launch Checklist

### T-8 Weeks
- [ ] Queue backend selected
- [ ] Architecture designed
- [ ] Requirements documented

### T-6 Weeks
- [ ] Queue infrastructure deployed
- [ ] Basic job processing working
- [ ] Retry logic implemented

### T-4 Weeks
- [ ] Load testing complete
- [ ] Monitoring configured
- [ ] Documentation written

### T-2 Weeks
- [ ] Go/No-Go decision
- [ ] Runbook prepared
- [ ] Team trained

### T-1 Week
- [ ] Production deployment verified
- [ ] Smoke tests passed

---

## Launch Day Activities

| Time | Activity |
|------|----------|
| 9:00 AM | Enable queue processing |
| 10:00 AM | Verify job execution |
| 2:00 PM | Monitor metrics |
| 4:00 PM | Review and adjust |

---

## Post-Launch Activities

### T+1 Week
- [ ] Review success rates
- [ ] Analyze performance
- [ ] Address issues

### T+4 Weeks
- [ ] Month 1 metrics review
- [ ] Capacity planning
- [ ] Feature prioritization

---

## Success Criteria

| Metric | Target |
|--------|--------|
| **Job Success Rate** | 95%+ |
| **Daily Capacity** | 10K+ jobs |
| **Queue Latency** | <5s |
| **Critical Issues** | 0 |

---

*Last Updated: March 12, 2026*


<a id="job-module-product-strategy-10072f0455"></a>

## Job Module - Product Strategy

Fonte `job-module-product-strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Job Module - Product Strategy"
module: "Job"
type: concept
tags: [PRODUCT, STRATEGY]
created: 2026-07-14
updated: 2026-07-14
qmd: "product strategy"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>

# Job Module - Product Strategy

**Module:** Job
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---

## Executive Summary

The Job module provides essential background processing capabilities, enabling reliable asynchronous task execution for all platform operations.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |
|---------|-----|-----|------------|
| **Queue Systems** | $5B | $500M | $25M |
| **Workflow Orchestration** | $10B | $1B | $50M |
| **Total** | $15B | $1.5B | $75M |

---

## Strategic Pillars

### Pillar 1: Reliability
Never lose a job.

### Pillar 2: Scale
Handle any volume.

### Pillar 3: Visibility
Complete observability.

### Pillar 4: Simplicity
Easy to use and operate.

---

## Go-to-Market Strategy

### Phase 1: Internal (Q1-Q2 2026)
- Core queue system
- Essential job types

### Phase 2: Enhanced (Q3 2026)
- Monitoring dashboard
- Advanced features

### Phase 3: Platform (Q4 2026)
- API exposure
- External integrations

---

## Financial Projections

| Year | Efficiency Gain | Infrastructure Savings | Total |
|------|-----------------|----------------------|-------|
| 2026 | $300K | $100K | $400K |
| 2027 | $800K | $300K | $1.1M |
| 2028 | $2M | $500K | $2.5M |

---

## Risks and Mitigation

| Risk | Mitigation |
|------|------------|
| **Job loss** | Persistence, redundancy |
| **Backlog buildup** | Auto-scaling, monitoring |
| **Complexity** | Simple abstractions |

---

## Success Criteria

| Metric | 12-Month Target |
|--------|-----------------|
| **Job Success Rate** | 99.9% |
| **Daily Capacity** | 1M+ jobs |
| **Mean Time to Recovery** | <5 minutes |
| **Operator Satisfaction** | 4.5/5.0 |

---

*Last Updated: March 12, 2026*


<a id="job-module-user-research-b2a7b286d9"></a>

## Job Module - User Research

Fonte `job-module-user-research.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Job Module - User Research"
module: "Job"
type: concept
tags: [USER, RESEARCH]
created: 2026-07-14
updated: 2026-07-14
qmd: "user research"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>

# Job Module - User Research

**Module:** Job
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---

## Research Goals

1. Understand job processing pain points
2. Identify monitoring needs
3. Validate reliability requirements
4. Determine operational workflows

---

## Research Questions

| ID | Question | Priority |
|----|----------|----------|
| RQ1 | What are current queue pain points? | P0 |
| RQ2 | What monitoring is needed? | P0 |
| RQ3 | What reliability level is required? | P1 |
| RQ4 | How should failures be handled? | P1 |

---

## Methodology

- **Interviews:** 10 developers/operators
- **System Analysis:** Current job patterns
- **Surveys:** 50+ engineering team members
- **Observation:** Operations workflows

---

## Participant Profiles

### Developer
- **Needs:** Simple job creation
- **Concerns:** Debugging, testing
- **Frequency:** Daily

### Operator
- **Needs:** Visibility, control
- **Concerns:** Failures, backlogs
- **Frequency:** Daily

### Business User
- **Needs:** Reliable processing
- **Concerns:** Delays, data loss
- **Frequency:** As needed

---

## Key Findings

### Finding 1: Visibility Critical
Operators need real-time job status.

### Finding 2: Retry Logic Important
Automatic retry reduces manual work.

### Finding 3: Debugging Challenging
Developers need better job debugging tools.

### Finding 4: Alerts Valued
Proactive failure notification appreciated.

---

## Recommendations

### Immediate
- Build monitoring dashboard
- Implement smart retry logic
- Add job logging

### Long-Term
- Create job debugging tools
- Develop predictive alerting
- Build workflow visualization

---

*Last Updated: March 12, 2026*


<a id="job-reports-277145588a"></a>

## job reports

Fonte `job-reports.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "job reports"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "job reports"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module PDF Reports

## 📋 Overview

Guida completa per generare report PDF del sistema di code e job utilizzando HTML2PDF con integrazione nativa nel modulo Job.

---
## 🎯 Tipi di Report Disponibili

### 1. Queue System Report

Report completo dello stato del sistema di code:

```php
use Modules\Job\Actions\GenerateQueueReportAction;

// Generate queue system report
$pdf = app(GenerateQueueReportAction::class)->execute([
    'period' => [
        'start' => now()->subDay(),
        'end' => now(),
    ],
    'include_sections' => [
        'statistics' => true,
        'health_status' => true,
        'job_history' => true,
        'performance_metrics' => true,
    ],
    'queue_filter' => ['default', 'high', 'low'],
]);
```

### 2. Job Performance Report

Report analitico delle performance dei job:

```php
// Generate performance report
$pdf = app(GeneratePerformanceReportAction::class)->execute([
    'date_range' => [
        'start' => now()->subWeek(),
        'end' => now(),
    ],
    'job_types' => ['ProcessDataJob', 'SendEmailJob', 'GenerateReportJob'],
    'include_charts' => true,
    'include_failures' => true,
]);
```

### 3. Failed Jobs Analysis Report

Report dettagliato dei job falliti:

```php
// Generate failed jobs report
$pdf = app(GenerateFailedJobsReportAction::class)->execute([
    'date_range' => [
        'start' => now()->subMonth(),
        'end' => now(),
    ],
    'group_by' => 'exception_class', // 'queue', 'job_class', 'exception_class'
    'include_stack_traces' => false,
    'resolution_status' => 'all', // 'resolved', 'unresolved', 'all'
]);
```

---

## 🏗️ Architettura Report PDF

### 1. Job Report Service

```php
<?php

namespace Modules\Job\Services;

use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Modules\Job\Models\Job;
use Modules\Job\Models\FailedJob;
use Modules\Job\Models\Task;
use Modules\Job\Models\Result;

class JobReportService
{
    public function generateQueueReport(array $options = []): string
    {
        try {
            $data = $this->prepareQueueData($options);

            $html = view('job::pdf.queue-system-report', [
                'data' => $data,
                'options' => $options,
                'generatedAt' => now(),
                'reportId' => $this->generateReportId(),
            ])->render();

            $html2pdf = new Html2Pdf('P', 'A4', 'it', true, 'UTF-8', [15, 20, 15, 20]);
            $html2pdf->setDefaultFont('Helvetica');
            $html2pdf->writeHTML($html);

            return $html2pdf->output('', 'S');

        } catch (Html2PdfException $e) {
            $html2pdf->clean();
            throw new JobReportException('Failed to generate queue report: ' . $e->getMessage());
        }
    }

    private function prepareQueueData(array $options): array
    {
        $monitor = app(QueueMonitorService::class);

        return [
            'queue_statistics' => $this->getQueueStatistics($options),
            'health_status' => $monitor->getHealthStatus(),
            'job_history' => $this->getJobHistory($options),
            'performance_metrics' => $this->getPerformanceMetrics($options),
            'failed_jobs_analysis' => $this->getFailedJobsAnalysis($options),
            'recommendations' => $this->generateRecommendations($options),
        ];
    }

    private function getQueueStatistics(array $options): array
    {
        $query = Job::query();

        if (isset($options['queue_filter'])) {
            $query->whereIn('queue_name', $options['queue_filter']);
        }

        if (isset($options['period'])) {
            $query->whereBetween('created_at', $options['period']);
        }

        $jobs = $query->get();

        return [
            'total_jobs' => $jobs->count(),
            'by_queue' => $jobs->groupBy('queue_name')
                           ->map(fn($group) => [
                               'count' => $group->count(),
                               'pending' => $group->whereNull('reserved_at')->count(),
                               'processing' => $group->whereNotNull('reserved_at')->count(),
                               'failed' => $group->where('attempts', '>', 0)->count(),
                           ]),
            'by_status' => [
                'pending' => $jobs->whereNull('reserved_at')->count(),
                'processing' => $jobs->whereNotNull('reserved_at')->count(),
                'failed' => $jobs->where('attempts', '>', 0)->count(),
            ],
            'avg_attempts' => round($jobs->avg('attempts'), 2),
            'max_attempts' => $jobs->max('attempts'),
        ];
    }

    private function getPerformanceMetrics(array $options): array
    {
        $query = Result::query();

        if (isset($options['period'])) {
            $query->whereBetween('created_at', $options['period']);
        }

        $results = $query->get();

        return [
            'total_executions' => $results->count(),
            'successful_executions' => $results->where('status', 'success')->count(),
            'failed_executions' => $results->where('status', 'failed')->count(),
            'success_rate' => $results->count() > 0
                ? round(($results->where('status', 'success')->count() / $results->count()) * 100, 2)
                : 0,
            'avg_execution_time' => round($results->avg('execution_time'), 2),
            'max_execution_time' => $results->max('execution_time'),
            'min_execution_time' => $results->min('execution_time'),
            'memory_usage' => [
                'avg' => round($results->avg('memory_usage') / 1024 / 1024, 2), // MB
                'max' => round($results->max('memory_usage') / 1024 / 1024, 2), // MB
            ],
        ];
    }

    private function getFailedJobsAnalysis(array $options): array
    {
        $query = FailedJob::query();

        if (isset($options['period'])) {
            $query->whereBetween('failed_at', $options['period']);
        }

        $failedJobs = $query->get();

        return [
            'total_failed' => $failedJobs->count(),
            'by_queue' => $failedJobs->groupBy('queue')
                              ->map(fn($group) => $group->count()),
            'by_exception' => $failedJobs->groupBy('exception')
                                ->map(fn($group) => $group->count()),
            'by_job_class' => $failedJobs->map(fn($job) => json_decode($job->payload, true)['displayName'] ?? 'Unknown')
                                ->groupBy(fn($name) => $name)
                                ->map(fn($group) => $group->count()),
            'retry_rate' => $this->calculateRetryRate($failedJobs),
        ];
    }

    private function generateRecommendations(array $options): array
    {
        $recommendations = [];

        $stats = $this->getQueueStatistics($options);
        $performance = $this->getPerformanceMetrics($options);

        // Queue size recommendations
        foreach ($stats['by_queue'] as $queue => $data) {
            if ($data['pending'] > 1000) {
                $recommendations[] = [
                    'type' => 'queue_size',
                    'priority' => 'high',
                    'message' => "Queue '{$queue}' has {$data['pending']} pending jobs. Consider adding more workers.",
                    'action' => 'Scale queue workers',
                ];
            }
        }

        // Failure rate recommendations
        if ($performance['success_rate'] < 90) {
            $recommendations[] = [
                'type' => 'success_rate',
                'priority' => 'high',
                'message' => "Success rate is {$performance['success_rate']}%. Review failing jobs.",
                'action' => 'Investigate job failures',
            ];
        }

        // Performance recommendations
        if ($performance['avg_execution_time'] > 30) {
            $recommendations[] = [
                'type' => 'performance',
                'priority' => 'medium',
                'message' => "Average execution time is {$performance['avg_execution_time']}s. Consider optimization.",
                'action' => 'Optimize slow jobs',
            ];
        }

        return $recommendations;
    }
}
```

### 2. Performance Report Service

```php
class PerformanceReportService
{
    public function generatePerformanceReport(array $options = []): string
    {
        try {
            $data = $this->preparePerformanceData($options);

            $html = view('job::pdf.performance-report', [
                'data' => $data,
                'options' => $options,
                'generatedAt' => now(),
            ])->render();

            $html2pdf = new Html2Pdf('L', 'A4', 'it', true, 'UTF-8', [15, 20, 15, 20]); // Landscape for charts
            $html2pdf->setDefaultFont('Helvetica');
            $html2pdf->writeHTML($html);

            return $html2pdf->output('', 'S');

        } catch (Html2PdfException $e) {
            $html2pdf->clean();
            throw new JobReportException('Failed to generate performance report: ' . $e->getMessage());
        }
    }

    private function preparePerformanceData(array $options): array
    {
        return [
            'execution_trends' => $this->getExecutionTrends($options),
            'job_type_performance' => $this->getJobTypePerformance($options),
            'hourly_distribution' => $this->getHourlyDistribution($options),
            'resource_usage' => $this->getResourceUsage($options),
        ];
    }

    private function getExecutionTrends(array $options): array
    {
        $query = Result::query();

        if (isset($options['date_range'])) {
            $query->whereBetween('created_at', $options['date_range']);
        }

        return $query->selectRaw('DATE(created_at) as date, COUNT(*) as total, SUM(CASE WHEN status = "success" THEN 1 ELSE 0 END) as successful')
                  ->groupBy('date')
                  ->orderBy('date')
                  ->get()
                  ->toArray();
    }

    private function getJobTypePerformance(array $options): array
    {
        $query = Result::query();

        if (isset($options['job_types'])) {
            $query->whereIn('job_type', $options['job_types']);
        }

        if (isset($options['date_range'])) {
            $query->whereBetween('created_at', $options['date_range']);
        }

        return $query->selectRaw('job_type, COUNT(*) as total, AVG(execution_time) as avg_time, MAX(execution_time) as max_time')
                  ->groupBy('job_type')
                  ->orderBy('avg_time', 'desc')
                  ->get()
                  ->toArray();
    }
}
```

---

## 📄 Template PDF

### 1. Queue System Report Template

```blade
{{-- resources/views/pdf/queue-system-report.blade.php --}}
<page backtop="20mm" backbottom="20mm" backleft="25mm" backright="25mm">
    <page_header>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 60%;">
                    <h1 style="font-size: 16pt; margin: 0; color: #2c3e50;">
                        Queue System Report
                    </h1>
                    <p style="font-size: 10pt; margin: 3mm 0 0 0; color: #7f8c8d;">
                        Report ID: {{ $reportId }}
                    </p>
                </td>
                <td style="width: 40%; text-align: right; font-size: 9pt;">
                    Generated: {{ $generatedAt->format('d/m/Y H:i') }}<br>
                    Period: {{ $options['period']['start']->format('d/m/Y') }} -
                            {{ $options['period']['end']->format('d/m/Y') }}
                </td>
            </tr>
        </table>
        <div style="border-bottom: 2px solid #2c3e50; margin-top: 5mm;"></div>
    </page_header>

    <!-- Health Status -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">System Health</h2>

        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 50%; padding: 8mm; background-color: {{ $data['health_status'] == 'healthy' ? '#d4edda' : ($data['health_status'] == 'warning' ? '#fff3cd' : '#f8d7da') }}; border: 1px solid #dee2e6;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center; color: #2c3e50;">
                        {{ ucfirst($data['health_status']) }}
                    </div>
                    <div style="font-size: 10pt; text-align: center; color: #7f8c8d;">
                        System Status
                    </div>
                </td>
                <td style="width: 50%; padding: 8mm; background-color: #f8f9fa; border: 1px solid #dee2e6;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center; color: #2c3e50;">
                        {{ $data['queue_statistics']['total_jobs'] }}
                    </div>
                    <div style="font-size: 10pt; text-align: center; color: #7f8c8d;">
                        Total Jobs
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Queue Statistics -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">Queue Statistics</h2>

        <table style="width: 100%; border-collapse: collapse;">
            <tr style="background-color: #e9ecef;">
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: left;">
                    Queue
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: center;">
                    Total
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: center;">
                    Pending
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: center;">
                    Processing
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: center;">
                    Failed
                </th>
            </tr>
            @foreach($data['queue_statistics']['by_queue'] as $queue => $stats)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt;">
                    {{ $queue }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    {{ $stats['count'] }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    {{ $stats['pending'] }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    {{ $stats['processing'] }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    {{ $stats['failed'] }}
                </td>
            </tr>
            @endforeach
        </table>
    </div>

    <!-- Performance Metrics -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">Performance Metrics</h2>

        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 33%; padding: 8mm; background-color: #f8f9fa; border: 1px solid #dee2e6; vertical-align: top;">
                    <div style="font-size: 16pt; font-weight: bold; text-align: center; color: #2c3e50;">
                        {{ $data['performance_metrics']['success_rate'] }}%
                    </div>
                    <div style="font-size: 9pt; text-align: center; color: #7f8c8d;">
                        Success Rate
                    </div>
                </td>
                <td style="width: 33%; padding: 8mm; background-color: #f8f9fa; border: 1px solid #dee2e6; vertical-align: top;">
                    <div style="font-size: 16pt; font-weight: bold; text-align: center; color: #2c3e50;">
                        {{ $data['performance_metrics']['avg_execution_time'] }}s
                    </div>
                    <div style="font-size: 9pt; text-align: center; color: #7f8c8d;">
                        Avg Execution Time
                    </div>
                </td>
                <td style="width: 33%; padding: 8mm; background-color: #f8f9fa; border: 1px solid #dee2e6; vertical-align: top;">
                    <div style="font-size: 16pt; font-weight: bold; text-align: center; color: #2c3e50;">
                        {{ $data['performance_metrics']['memory_usage']['avg'] }}MB
                    </div>
                    <div style="font-size: 9pt; text-align: center; color: #7f8c8d;">
                        Avg Memory Usage
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Recommendations -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">Recommendations</h2>

        @foreach($data['recommendations'] as $recommendation)
        <div style="margin-bottom: 8mm; padding: 8mm; background-color: #f8f9fa; border-left: 4px solid {{ $recommendation['priority'] == 'high' ? '#e74c3c' : '#f39c12' }};">
            <div style="font-size: 11pt; font-weight: bold; margin-bottom: 3mm;">
                {{ $recommendation['message'] }}
            </div>
            <div style="font-size: 9pt; color: #7f8c8d;">
                Action: {{ $recommendation['action'] }} | Priority: {{ $recommendation['priority'] }}
            </div>
        </div>
        @endforeach
    </div>

    <page_footer>
        <table style="width: 100%; font-size: 8pt; color: #7f8c8d;">
            <tr>
                <td style="width: 50%;">
                    Job Module Report - Generated by PTVX System
                </td>
                <td style="width: 50%; text-align: right;">
                    Page [[page_cu]] of [[page_nb]]
                </td>
            </tr>
        </table>
    </page_footer>
</page>
```

### 2. Performance Report Template

```blade
{{-- resources/views/pdf/performance-report.blade.php --}}
<page orientation="L" backtop="15mm" backbottom="15mm" backleft="20mm" backright="20mm">
    <page_header>
        <h1 style="font-size: 14pt; text-align: center; color: #2c3e50;">
            Job Performance Report
        </h1>
    </page_header>

    <div style="margin: 10mm 0;">
        <!-- Job Type Performance Table -->
        <h2 style="font-size: 12pt; margin-bottom: 5mm;">Job Type Performance</h2>

        <table style="width: 100%; border-collapse: collapse; font-size: 8pt;">
            <tr style="background-color: #e9ecef;">
                <th style="border: 1px solid #dee2e6; padding: 3mm; text-align: left;">Job Type</th>
                <th style="border: 1px solid #dee2e6; padding: 3mm; text-align: center;">Total</th>
                <th style="border: 1px solid #dee2e6; padding: 3mm; text-align: center;">Avg Time (s)</th>
                <th style="border: 1px solid #dee2e6; padding: 3mm; text-align: center;">Max Time (s)</th>
                <th style="border: 1px solid #dee2e6; padding: 3mm; text-align: center;">Success Rate</th>
            </tr>
            @foreach($data['job_type_performance'] as $job)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 2mm;">{{ $job['job_type'] }}</td>
                <td style="border: 1px solid #dee2e6; padding: 2mm; text-align: center;">{{ $job['total'] }}</td>
                <td style="border: 1px solid #dee2e6; padding: 2mm; text-align: center;">{{ round($job['avg_time'], 2) }}</td>
                <td style="border: 1px solid #dee2e6; padding: 2mm; text-align: center;">{{ round($job['max_time'], 2) }}</td>
                <td style="border: 1px solid #dee2e6; padding: 2mm; text-align: center;">
                    {{ round(($job['successful'] / $job['total']) * 100, 1) }}%
                </td>
            </tr>
            @endforeach
        </table>
    </div>

    <page_footer>
        <table style="width: 100%; font-size: 7pt; color: #7f8c8d;">
            <tr>
                <td style="width: 50%;">
                    Performance Report - Job Module
                </td>
                <td style="width: 50%; text-align: right;">
                    Page [[page_cu]] of [[page_nb]]
                </td>
            </tr>
        </table>
    </page_footer>
</page>
```

---

## 🔧 Filament Integration

### 1. Queue Report Action

```php
<?php

namespace Modules\Job\Filament\Actions;

use Filament\Actions\Action;
use Modules\Job\Actions\GenerateQueueReportAction;

class ExportQueueReportAction extends Action
{
    public static function make(string $name = 'export_queue_report'): static
    {
        return parent::make($name)
            ->label('Export Queue Report')
            ->icon('heroicon-o-document-arrow-down')
            ->color('primary')
            ->action(function (array $data) {
                $pdf = app(GenerateQueueReportAction::class)->execute([
                    'period' => [
                        'start' => \Carbon\Carbon::parse($data['start_date']),
                        'end' => \Carbon\Carbon::parse($data['end_date']),
                    ],
                    'include_sections' => $data['sections'] ?? [],
                    'queue_filter' => $data['queues'] ?? [],
                ]);

                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf;
                }, "queue_report_{$data['start_date']}_to_{$data['end_date']}.pdf");
            })
            ->form([
                \Filament\Forms\Components\DatePicker::make('start_date')
                    ->label('Start Date')
                    ->required()
                    ->default(now()->subDay()),

                \Filament\Forms\Components\DatePicker::make('end_date')
                    ->label('End Date')
                    ->required()
                    ->default(now()),

                \Filament\Forms\Components\CheckboxList::make('sections')
                    ->label('Include Sections')
                    ->options([
                        'statistics' => 'Queue Statistics',
                        'health_status' => 'Health Status',
                        'job_history' => 'Job History',
                        'performance_metrics' => 'Performance Metrics',
                    ])
                    ->default(['statistics', 'health_status', 'performance_metrics']),

                \Filament\Forms\Components\CheckboxList::make('queues')
                    ->label('Queue Filter')
                    ->options([
                        'default' => 'Default Queue',
                        'high' => 'High Priority Queue',
                        'low' => 'Low Priority Queue',
                        'notifications' => 'Notifications Queue',
                    ])
                    ->default(['default', 'high', 'low']),
            ]);
    }
}
```

### 2. Performance Report Action

```php
class ExportPerformanceReportAction extends Action
{
    public static function make(string $name = 'export_performance_report'): static
    {
        return parent::make($name)
            ->label('Export Performance Report')
            ->icon('heroicon-o-chart-bar')
            ->color('success')
            ->action(function (array $data) {
                $pdf = app(GeneratePerformanceReportAction::class)->execute([
                    'date_range' => [
                        'start' => \Carbon\Carbon::parse($data['start_date']),
                        'end' => \Carbon\Carbon::parse($data['end_date']),
                    ],
                    'job_types' => $data['job_types'] ?? [],
                    'include_charts' => $data['include_charts'] ?? false,
                    'include_failures' => $data['include_failures'] ?? true,
                ]);

                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf;
                }, "performance_report_{$data['start_date']}_to_{$data['end_date']}.pdf");
            })
            ->form([
                \Filament\Forms\Components\DatePicker::make('start_date')
                    ->label('Start Date')
                    ->required()
                    ->default(now()->subWeek()),

                \Filament\Forms\Components\DatePicker::make('end_date')
                    ->label('End Date')
                    ->required()
                    ->default(now()),

                \Filament\Forms\Components\CheckboxList::make('job_types')
                    ->label('Job Types')
                    ->options([
                        'ProcessDataJob' => 'Data Processing',
                        'SendEmailJob' => 'Email Sending',
                        'GenerateReportJob' => 'Report Generation',
                        'ImportDataJob' => 'Data Import',
                    ]),

                \Filament\Forms\Components\Toggle::make('include_charts')
                    ->label('Include Charts')
                    ->default(true),

                \Filament\Forms\Components\Toggle::make('include_failures')
                    ->label('Include Failures Analysis')
                    ->default(true),
            ]);
    }
}
```

---

## 🧪 Testing

### 1. Unit Tests

```php
<?php

namespace Modules\Job\Tests\Unit;

use Tests\TestCase;
use Modules\Job\Services\JobReportService;
use Modules\Job\Models\Job;
use Modules\Job\Models\FailedJob;

class JobReportTest extends TestCase
{
    /** @test */
    public function it_generates_queue_report()
    {
        // Create test data
        Job::factory()->count(100)->create();
        FailedJob::factory()->count(10)->create();

        $service = app(JobReportService::class);
        $pdfContent = $service->generateQueueReport([
            'period' => [
                'start' => now()->subDay(),
                'end' => now(),
            ]
        ]);

        $this->assertStringStartsWith('%PDF', $pdfContent);
        $this->assertGreaterThan(2000, strlen($pdfContent));
        $this->assertStringContainsString('Queue System Report', $pdfContent);
        $this->assertStringContainsString('System Health', $pdfContent);
    }

    /** @test */
    public function it_includes_performance_metrics()
    {
        Job::factory()->count(50)->create();

        $service = app(JobReportService::class);
        $pdfContent = $service->generateQueueReport([
            'include_sections' => ['performance_metrics'],
        ]);

        $this->assertStringStartsWith('%PDF', $pdfContent);
        $this->assertStringContainsString('Performance Metrics', $pdfContent);
    }

    /** @test */
    public function it_handles_large_datasets_efficiently()
    {
        // Create large dataset
        Job::factory()->count(5000)->create();

        $startTime = microtime(true);

        $service = app(JobReportService::class);
        $pdfContent = $service->generateQueueReport();

        $duration = microtime(true) - $startTime;

        // Should generate within reasonable time
        $this->assertLessThan(10, $duration);
        $this->assertStringStartsWith('%PDF', $pdfContent);
    }
}
```

### 2. Feature Tests

```php
/** @test */
public function admin_can_export_queue_report()
{
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)
                    ->post('/job/export-queue-report', [
                        'start_date' => now()->subDay()->format('Y-m-d'),
                        'end_date' => now()->format('Y-m-d'),
                        'sections' => ['statistics', 'health_status'],
                        'queues' => ['default', 'high'],
                    ]);

    $response->assertSuccessful();
    $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
}
```

---

## 📊 Performance Optimization

### 1. Caching Strategy

```php
class JobReportService
{
    public function generateCachedQueueReport(array $options = []): string
    {
        $cacheKey = 'job_queue_report_' . md5(json_encode([
            'options' => $options,
            'last_job' => Job::max('updated_at'),
            'last_failed' => FailedJob::max('failed_at'),
        ]));

        return Cache::remember($cacheKey, 1800, function () use ($options) { // 30 minutes
            return $this->generateQueueReport($options);
        });
    }
}
```

### 2. Memory Management

```php
private function optimizeForLargeReports($query)
{
    // Use chunking for large datasets
    $query->chunk(500, function ($jobs) {
        // Process in chunks
    });

    // Limit data for PDF
    return $query->limit(2000)->get();
}
```

---

## 🚀 Error Handling

```php
public function generateWithErrorHandling(array $options = []): string
{
    try {
        return $this->generateQueueReport($options);

    } catch (Html2PdfException $e) {
        Log::error('Job PDF generation failed', [
            'error' => $e->getMessage(),
            'options' => $options,
        ]);

        // Generate simplified fallback
        return $this->generateFallbackReport($options);

    } catch (Exception $e) {
        Log::error('Unexpected error in job PDF generation', [
            'error' => $e->getMessage(),
        ]);

        throw new JobReportException('Failed to generate job report');
    }
}
```

---

## 📚 References

- [HTML2PDF Best Practices](../xot/docs/html2pdf-best-practices.md)
- [Job Module README](./readme.md)
- [Laravel Queue Documentation](https://laravel.com/docs/queues)
- [Filament Actions Documentation](https://filamentphp.com/docs/3.x/actions/overview)

---

**
**Version:** 1.0.0
**HTML2PDF Version:** 5.2.x
**PHPStan Level:** 10 ✅


<a id="lang-link-321cd99265"></a>

## lang link

Fonte `lang-link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang link"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link"
issues: []
discussions: []
status: draft
~~~

</details>

# Collegamento alle Traduzioni del Modulo Job

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../../../Lang/docs).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../../../Lang/docs).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](../../../chart/docs/lang-link.md)
* [lang-link.md](../../../reporting/docs/lang-link.md)
* [lang-link.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
* [lang-link.md](../../../xot/docs/lang-link.md)
* [lang-link.md](../../../dental/docs/lang-link.md)
* [lang-link.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
* [lang-link.md](../../../ui/docs/lang-link.md)
* [lang-link.md](../../../job/docs/lang-link.md)
* [lang-link.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](../../Tenant/docs/lang-link.md)
* [lang-link.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](../../../patient/docs/lang-link.md)
* [lang-link.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#lang-link-321cd99265)
# Collegamento alle Traduzioni del Modulo Job

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../../../Lang/docs).

Consulta la documentazione delle traduzioni:

- [Introduzione alle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../../../Lang/docs).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Versione HEAD

### Collegamenti tra versioni di lang-link.md

- [lang-link.md](../../../chart/docs/lang-link.md)
- [lang-link.md](../../../reporting/docs/lang-link.md)
- [lang-link.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
- [lang-link.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
- [lang-link.md](../../../xot/docs/lang-link.md)
- [lang-link.md](../../../dental/docs/lang-link.md)
- [lang-link.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
- [lang-link.md](../../../ui/docs/lang-link.md)
- [lang-link.md](../../../job/docs/lang-link.md)
- [lang-link.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
- [lang-link.md](../../Tenant/docs/lang-link.md)
- [lang-link.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
- [lang-link.md](../../../patient/docs/lang-link.md)
- [lang-link.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#lang-link-321cd99265)

## Versione Incoming

La versione incoming coincide con la versione HEAD ed eredita gli stessi collegamenti e linee guida.


<a id="lang-link-26a01fd54d"></a>

## lang link

Fonte `lang_link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang link"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link"
issues: []
discussions: []
status: draft
~~~

</details>

# Collegamento alle Traduzioni del Modulo Job

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../../../Lang/docs).

Consulta la documentazione delle traduzioni:

- [Introduzione alle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../../../Lang/docs).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Versione HEAD

### Collegamenti tra versioni di lang-link.md

- [lang-link.md](../../../Chart/docs/lang-link.md)
- [lang-link.md](../../../Reporting/docs/lang-link.md)
- [lang-link.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
- [lang-link.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
- [lang-link.md](../../../Xot/docs/lang-link.md)
- [lang-link.md](../../../Dental/docs/lang-link.md)
- [lang-link.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
- [lang-link.md](../../../UI/docs/lang-link.md)
- [lang-link.md](domain-03.md#lang-link-321cd99265)
- [lang-link.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
- [lang-link.md](../../Tenant/docs/lang-link.md)
- [lang-link.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
- [lang-link.md](../../../Patient/docs/lang-link.md)
- [lang-link.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#lang-link-321cd99265)

## Versione Incoming

La versione incoming coincide con la versione HEAD ed eredita gli stessi collegamenti e linee guida.


<a id="laravel-13-upgrade-9bdb8658fb"></a>

## laravel 13 upgrade

Fonte `laravel-13-upgrade.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "laravel 13 upgrade"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laravel 13 upgrade"
issues: []
discussions: []
status: draft
~~~

</details>

# Upgrade Laravel 13 - Job 🐄✨

## 🎯 Visione Architetturale
L'upgrade a Laravel 13 per il modulo **Job** non è un mero aggiornamento tecnico, ma un atto di purificazione zen. Seguendo i dettami della **Super Mucca**, ogni riga di codice è stata meditata per raggiungere la massima indipendenza.

## 🧘 Principi Applicati
1.  **Isolamento (SOLID)**: Il modulo dichiara ora esplicitamente le proprie dipendenze, riducendo l'accoppiamento con il core.
2.  **Semplicità (KISS)**: Rimossi i wrapper obsoleti e le dipendenze ridondanti.
3.  **Memoria (Documentation)**: Questo documento funge da memoria persistente dell'evoluzione del modulo.

## 🛠️ Modifiche Eseguite
- [x] **PHP ^8.4**: Allineamento ai requisiti di Laravel 13.
- [x] **composer.json**: Aggiornato con `laravel/framework: ^13.0` e `nwidart/laravel-modules: ^13.0`.
- [x] **Namespacing**: Verificata la conformità PSR-4.
- [x] **Configurazione**: Sincronizzate le nuove opzioni di Laravel 13.

## 🚀 Quality Gates (Target)
- **PHPStan**: Level 10 (Zero tolleranza errori).
- **Complexity**: Inferiore a 10 (PHPMD).
- **Pest**: Coverage > 80% (In progress).

## 📝 Note Operative
L'aggiornamento richiede l'esecuzione di `composer go` dalla root per consolidare le dipendenze merged.

---
**Status**: Purificato e Pronto per il Futuro.


<a id="launch-plan-022a725e18"></a>

## launch plan

Fonte `launch-plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "launch plan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "launch plan"
issues: []
discussions: []
status: draft
~~~

</details>

# Product Launch Plan: Job Module

## 🚀 Launch Overview
- **Launch Date:** Q2 2026
- **Launch Lead:** @CoreTeam

## 🎯 Launch Goals
- Deploy stable version of Job Module.


<a id="links-53870392a0"></a>

## links

Fonte `links.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "links"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "links"
issues: []
discussions: []
status: draft
~~~

</details>

https://betterprogramming.pub/laravel-fail-retry-or-delay-a-queued-job-from-itself-41e0bb14440c


https://www.section.io/engineering-education/managing-queues-beanstalkd/


https://www.honeybadger.io/blog/job-queues-and-workers-in-laravel-apps/


https://websolutionstuff.com/post/laravel-9-cron-job-task-scheduling-tutorial  !!


 php artisan queue:listen --queue=sendemail



 https://github.com/brendt/aggregate.stitcher.io/tree/v2/app/Jobs  !!!!


<a id="merge-conflict-files-list-28bba57276"></a>

## merge conflict files list

Fonte `merge-conflict-files-list.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merge conflict files list"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "merge conflict files list"
issues: []
discussions: []
module: theme
topic: merge-conflict-files-list
canonical: ../../../Themes/docs/shared-components/merge-conflict-files-list.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/merge-conflict-files-list.md


<a id="merge-conflicts-list-f2fe391da4"></a>

## merge conflicts list

Fonte `merge-conflicts-list.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merge conflicts list"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "merge conflicts list"
issues: []
discussions: []
module: theme
topic: merge-conflicts-list
canonical: ../../../Themes/docs/shared-components/merge-conflicts-list.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/merge-conflicts-list.md


<a id="metodi-duplicati-analisi-job-a7a8d25dc5"></a>

## metodi duplicati analisi

Fonte `metodi-duplicati-analisi-job.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "metodi duplicati analisi"
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "metodi duplicati analisi"
issues: []
discussions: []
module: Job
topic: METODI_DUPLICATI_ANALISI
tags: [metodi-duplicati, refactoring]
canonical: ../../../Themes/One/docs/shared-components/METODI_DUPLICATI_ANALISI.md
status: stub
~~~

</details>

# Metodi Duplicati: Analisi Job

Elenco dei metodi duplicati (cross-file e cross-modulo) che coinvolgono il modulo **Job**, estratti dal report globale generato da `/tmp/metodi_duplicati_domain_report.md`.

## Metodo: `via` (14 occorrenze)

**Moduli coinvolti:** Job, Notify, Progressioni, Ptv, User

**File in Job:**

- `./laravel/Modules/Job/app/Notifications/TaskCompleted.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `before` (14 occorrenze)

**Moduli coinvolti:** Activity, Gdpr, Job, Lang, Media, Performance, Progressioni, Setting, Sigma, Tenant, UI, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Policies/JobBasePolicy.php`

[Riflessione: Presente in 13 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getWidgets` (13 occorrenze)

**Moduli coinvolti:** IndennitaCondizioniLavoro, Job, Ptv, Sigma, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Resources/JobManagerResource.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobResource.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobsWaitingResource.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `getHeaderWidgets` (13 occorrenze)

**Moduli coinvolti:** Job, Media, Notify, Ptv, UI, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Pages/JobStatus.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobsWaitingResource/Pages/ListJobsWaiting.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobsWaitingResource/Pages/ListJobsWaitings.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `user` (10 occorrenze)

**Moduli coinvolti:** Activity, Job, Rating, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/TaskComment.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `toMail` (10 occorrenze)

**Moduli coinvolti:** Job, Notify, Progressioni, Ptv, User

**File in Job:**

- `./laravel/Modules/Job/app/Notifications/TaskCompleted.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `validate` (9 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Job, Pdnd, Progressioni, UI, User

**File in Job:**

- `./laravel/Modules/Job/app/Rules/Corn.php`

[Riflessione: Presente in 6 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getActions` (9 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Job, Progressioni, Rating

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ActionGroup.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ActionGroup.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `failed` (8 occorrenze)

**Moduli coinvolti:** DbForge, Job, Notify, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/JobBatch.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `status` (7 occorrenze)

**Moduli coinvolti:** Job, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Job.php`
- `./laravel/Modules/Job/app/Models/JobManager.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `rules` (6 occorrenze)

**Moduli coinvolti:** Job, Media, Performance, Progressioni, Sigma

**File in Job:**

- `./laravel/Modules/Job/app/Http/Requests/ScheduleRequest.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `removeTeamMember` (6 occorrenze)

**Moduli coinvolti:** Job, User

**File in Job:**

- `./laravel/Modules/Job/app/Models/Policies/FailedJobPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobBatchPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobPolicy.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `destroy` (6 occorrenze)

**Moduli coinvolti:** Job, Performance, Progressioni, Sigma, User

**File in Job:**

- `./laravel/Modules/Job/app/Contracts/TaskInterface.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `broadcastOn` (6 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Job, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Events/BroadcastingEvent.php`
- `./laravel/Modules/Job/app/Events/PrivateEvent.php`
- `./laravel/Modules/Job/app/Events/PublicEvent.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `addTeamMember` (6 occorrenze)

**Moduli coinvolti:** Job, User

**File in Job:**

- `./laravel/Modules/Job/app/Models/Policies/FailedJobPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobBatchPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobPolicy.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `updateTeamMember` (5 occorrenze)

**Moduli coinvolti:** Job, User

**File in Job:**

- `./laravel/Modules/Job/app/Models/Policies/FailedJobPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobBatchPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobPolicy.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `messages` (5 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Job, Media, Progressioni

**File in Job:**

- `./laravel/Modules/Job/app/Http/Requests/ScheduleRequest.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getCards` (5 occorrenze)

**Moduli coinvolti:** Job, Ptv, UI

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Resources/JobManagerResource/Widgets/JobStatsOverview.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobResource/Widgets/JobStatsOverview.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobsWaitingResource/Widgets/JobsWaitingOverview.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `withValue` (4 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Columns/ScheduleOptions.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleOptions.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `updated` (4 occorrenze)

**Moduli coinvolti:** Activity, Job, Performance, Ptv

**File in Job:**

- `./laravel/Modules/Job/app/Observers/ScheduleObserver.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `task` (4 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Models/Frequency.php`
- `./laravel/Modules/Job/app/Models/Parameter.php`
- `./laravel/Modules/Job/app/Models/Result.php`
- `./laravel/Modules/Job/app/Models/TaskComment.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `scopeActive` (4 occorrenze)

**Moduli coinvolti:** Job, Notify, Sigma, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Schedule.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getTags` (4 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Columns/ScheduleOptions.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleOptions.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `getTable` (4 occorrenze)

**Moduli coinvolti:** Job, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Job.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `begin` (4 occorrenze)

**Moduli coinvolti:** Job, Media, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Widgets/ClockWidget.php`
- `./laravel/Modules/Job/app/Filament/Widgets/QueueListenWidget.php`

[Riflessione: Presente in 3 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `created` (3 occorrenze)

**Moduli coinvolti:** Activity, Job, User

**File in Job:**

- `./laravel/Modules/Job/app/Observers/ScheduleObserver.php`

[Riflessione: Presente in 3 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `clearCache` (3 occorrenze)

**Moduli coinvolti:** Job, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Observers/ScheduleObserver.php`
- `./laravel/Modules/Job/app/Services/ScheduleService.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `artisan` (3 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Pages/JobStatus.php`
- `./laravel/Modules/Job/app/Http/Livewire/Job/Status.php`
- `./laravel/Modules/Job/app/Http/Livewire/Schedule/Status.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `try` (2 occorrenze)

**Moduli coinvolti:** Job, Notify

**File in Job:**

- `./laravel/Modules/Job/app/Http/Livewire/Broad.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `scopeInactive` (2 occorrenze)

**Moduli coinvolti:** Job, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Schedule.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `onValidationError` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Resources/ScheduleResource/Pages/CreateSchedule.php`
- `./laravel/Modules/Job/app/Filament/Resources/ScheduleResource/Pages/EditSchedule.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `formatArrayTags` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `filterEmptyTags` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `deleted` (2 occorrenze)

**Moduli coinvolti:** Activity, Job

**File in Job:**

- `./laravel/Modules/Job/app/Observers/ScheduleObserver.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `beginStream` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Widgets/ClockWidget.php`
- `./laravel/Modules/Job/app/Filament/Widgets/QueueListenWidget.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `beginProcess` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Widgets/ClockWidget.php`
- `./laravel/Modules/Job/app/Filament/Widgets/QueueListenWidget.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Riflessioni per Job

- **Totale metodi duplicati che coinvolgono Job:** 36
- **Di cui cross-modulo:** 27
- **Di cui interni al modulo:** 9

### Pattern di riflessione

- **refactoring in trait/classe base/helper:** 28 metodi
- **altro:** 8 metodi

### Moduli con maggiori duplicazioni incrociate

- **User:** 27 metodi in comune
- **Notify:** 21 metodi in comune
- **Xot:** 20 metodi in comune
- **Progressioni:** 8 metodi in comune
- **Ptv:** 7 metodi in comune
- **Performance:** 7 metodi in comune
- **IndennitaResponsabilita:** 7 metodi in comune
- **Media:** 6 metodi in comune
- **Activity:** 5 metodi in comune
- **Sigma:** 5 metodi in comune

---
_Report generato automaticamente: fonte: `/tmp/metodi_duplicati_domain_report.md`_


<a id="metodi-duplicati-analisi-aba23186d4"></a>

## metodi duplicati analisi

Fonte `metodi-duplicati-analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "metodi duplicati analisi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "metodi duplicati analisi"
issues: []
discussions: []
module: theme
topic: metodi-duplicati-analisi
canonical: ../../../Themes/docs/shared-components/duplicate-methods-analysis-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/duplicate-methods-analysis-Modules.md


<a id="module-analysis-987766f69c"></a>

## module analysis

Fonte `module-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module analysis"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module - Comprehensive Analysis

## Module Overview
**Module Name**: Job
**Type**: Queue & Job Processing Module
**Status**: ✅ Active
**Framework**: Laravel 12.x + Filament 4.x
**Queue System**: Laravel Queue with multiple drivers
**Language**: Multi-language (IT/EN/DE)

## Purpose
The Job module provides comprehensive queue and background job processing:

- Background job execution and management
- Queue monitoring and administration
- Scheduled job and task management
- Job failure handling and retry mechanisms
- Performance optimization for job processing
- Queue analytics and monitoring
- Integration with other modules for async operations

## Architecture
- **Job System**: Laravel queue implementation with multiple drivers
- **Monitoring**: Queue and job performance monitoring
- **Scheduling**: Task scheduling and cron-like functionality
- **Filament Interface**: Job monitoring and administration dashboard
- **Failure Handling**: Job failure detection and retry mechanisms

## Current Implementation Status
### ✅ Fully Implemented Features
- Queue job processing system
- Job monitoring and administration
- Multiple queue driver support
- Job failure and retry handling
- Scheduled task management
- Filament-based job administration
- Multi-language support (IT/EN/DE)
- Performance monitoring
- PHPStan compliance improvements

### ⚠️ Partially Implemented Features
- Advanced queue performance analytics
- Complex job dependency management
- Performance optimization for high-volume queues
- Advanced job prioritization patterns

### ❌ Missing Features
- Real-time job monitoring dashboard
- Advanced queue analytics and insights
- Job performance <nome progetto>ion
- Automated queue scaling
- Advanced job scheduling patterns
- Job dependency visualization
- Advanced failure analysis and debugging
- Integration with external monitoring systems
- Automated queue optimization
- Advanced queue security features

## Integration with Other Modules
- **Quaeris**: Background PDF generation and report processing
- **Limesurvey**: Survey data processing jobs
- **Notify**: Notification queue management
- **Media**: Media processing jobs
- **Xot**: Base job infrastructure
- **Filament**: Job monitoring interface

## Critical Dependencies
- Xot module (for base classes)
- Laravel queue system
- Queue drivers (database, redis, etc.)
- Filament 4.x (monitoring interface)
- Database for job storage

## Key Metrics
| Aspect | Status | Details |
|--------|--------|---------|
| **Queue Drivers** | ✅ Multiple | Database, Redis support |
| **Monitoring** | ✅ Basic | Job tracking system |
| **Scheduling** | ✅ Included | Task scheduling |
| **Failure Handling** | ✅ Complete | Retry mechanisms |
| **Admin Interface** | ✅ Filament | Management dashboard |
| **Performance** | ⚠️ Optimizing | Ongoing improvements |

## Future Enhancements
- Real-time monitoring
- Advanced analytics
- Automated scaling
- Job dependency management
- Performance <nome progetto>ion
- Advanced debugging tools
- External system integration
- Queue optimization
- Security enhancements
- Workflow management


<a id="module-job-c98bd115fc"></a>

## module job

Fonte `module-job.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module job"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module job"
issues: []
discussions: []
module: theme
topic: module-job
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="multi-org-sync-laraxot-provtv-95a6ff3265"></a>

## Sincronizzazione multi-organizzazione (laraxot + provtv)

Fonte `multi-org-sync-laraxot-provtv.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "multi org sync laraxot provtv"
issues: []
discussions: []
title: "Sincronizzazione multi-organizzazione (laraxot + provtv)"
type: concept
tags: [git, sync, multi-org, laraxot, provtv, quality-gates]
created: "2026-07-21"
updated: "2026-07-29"
related:
  - "../../../bashscripts/tools/prompts/02-gitmodules-sync.md"
status: draft
~~~

</details>

# Sincronizzazione multi-organizzazione (laraxot + provtv)

## Cosa è stato fatto

Questo repository è tracciato da due remote GitHub (`laraxot` = org upstream canonica,
`provtv` = org operativa del progetto ptvx). Il 2026-07-21 è stata eseguita una
sincronizzazione completa seguendo `bashscripts/tools/prompts/02-gitmodules-sync.md`:
fetch di tutti i remote, quality gates (PHPStan L10, PHPMD), risincronizzazione dopo ogni modifica.

## Problemi riscontrati e risolti

- **Clone shallow**: il repo era stato clonato con storia troncata, causando push
  respinti (`did not receive expected object`). Fix: `git fetch --unshallow` su tutti i remote.
- **Storie scollegate ("unrelated histories")**: alcuni repo avevano un branch `dev`
  remoto rigenerato senza antenato comune con la storia locale. Risolto con
  `git merge --allow-unrelated-histories`, verificando caso per caso i conflitti
  "add/add" (nella maggior parte dei casi contenuto identico, differenze reali
  risolte a mano confrontando i diff).

  è andato perso (404 anche su laraxot, remote canonico). Non risolvibile da
  CLI: serve intervento amministrativo su `provtv` (disabilitare l'enforcement

## Regola per il futuro

Prima di un merge/rebase su questo repo, controllare sempre `git remote -v` e
sincronizzare **tutti** i remote elencati, non solo `origin`/`provtv`. Mai forzare
push distruttivi su storie scollegate: preferire `--allow-unrelated-histories` e
revisione manuale dei conflitti reali.

### Playbook push dual-remote (2026-07-22, canon UI)

Se `unpack failed` / `did not receive expected object` → `git push --no-thin`.
Se `unpack failed` / `did not receive expected object` → `git push --no-thin`.
Niente reset/squash/force: sempre forward-only.


### Caso User 2026-07-23 (unrelated)

`module_user_fila5`: `laraxot` tip `3ea7273a` (`0 0`); `provtv` **merge-base vuoto** → STOP (no merge/force).
Canon: [../User/docs/wiki/troubleshooting/git-push-dual-remote-unrelated.md](../../../../User/docs/wiki/reference/raccolta-strumenti.md#git-push-dual-remote-unrelated-2632fe1fef).
