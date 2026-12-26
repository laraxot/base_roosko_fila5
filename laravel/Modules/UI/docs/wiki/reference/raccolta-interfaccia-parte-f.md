---
title: "UI · Interfaccia parte f"
type: reference
qmd: "UI Interfaccia parte f indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Interfaccia parte f

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [struttura themes folio](#struttura-themes-folio-25aaa2a3f4) · `struttura-themes-folio.md`
- [Struttura Themes e Folio in SaluteOra](#struttura-themes-folio-3eb842f8ef) · `struttura_themes_folio.md`
- [table components](#table-components-dd2c170c40) · `table-components.md`
- [table layout enum analysis](#table-layout-enum-analysis-c68545373e) · `table-layout-enum-analysis.md`
- [table layout enum complete guide](#table-layout-enum-complete-guide-5871580dd2) · `table-layout-enum-complete-guide.md`
- [table layout enum comprehensive](#table-layout-enum-comprehensive-23b41af36b) · `table-layout-enum-comprehensive.md`
- [table layout enum implementation example](#table-layout-enum-implementation-example-365c2d0a68) · `table-layout-enum-implementation-example.md`
- [table layout enum usage](#table-layout-enum-usage-77b78df1aa) · `table-layout-enum-usage.md`
- [Toggle griglia/lista delle tabelle, come funziona](#table-layout-toggle-904550e993) · `table-layout-toggle.md`
- [table components](#table-components-916893cce9) · `table_components.md`
- [table layout enum analysis](#table-layout-enum-analysis-65c23e2422) · `table_layout_enum_analysis.md`
- [table layout enum implementation example](#table-layout-enum-implementation-example-3c22a24ed1) · `table_layout_enum_implementation_example.md`
- [table layout enum usage](#table-layout-enum-usage-4875fbce66) · `table_layout_enum_usage.md`
- [theme build](#theme-build-d4499c2ee4) · `theme-build.md`
- [theme translation sync](#theme-translation-sync-e0e53e62ba) · `theme-translation-sync.md`

<a id="struttura-themes-folio-25aaa2a3f4"></a>

## struttura themes folio

Fonte `struttura-themes-folio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "struttura themes folio"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "struttura themes folio"
issues: []
discussions: []
module: theme
topic: struttura-themes-folio
canonical: ../../../Themes/docs/shared-components/struttura-themes-folio.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/struttura-themes-folio.md


<a id="struttura-themes-folio-3eb842f8ef"></a>

## Struttura Themes e Folio in SaluteOra

Fonte `struttura_themes_folio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Struttura Themes e Folio in SaluteOra"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "struttura themes e folio in saluteora ui"
~~~

</details>

# Struttura Themes e Folio in SaluteOra

## ⚠️ ATTENZIONE CRITICA

**NON CREARE MAI FILE IN**: `/laravel/resources/views/pages/`

**CREARE SEMPRE FILE IN**: `/laravel/Themes/One/resources/views/pages/`

## Struttura del Progetto

Il progetto SaluteOra utilizza un sistema di **Themes** che modifica la struttura standard di Laravel Folio:

```
/laravel/
├── resources/views/pages/          # ❌ NON USARE MAI
└── Themes/
    ├── One/                        # Theme principale
    │   └── resources/
    │       └── views/
    │           └── pages/          # ✅ USARE SEMPRE QUESTO
    │               ├── index.blade.php
    │               ├── patient/
    │               │   └── book.blade.php
    │               └── ...
    └── Two/                        # Theme secondario
```

## Configurazione Theme

Il theme attivo è configurato in `/laravel/config/theme.php`:

```php
return [
    'name' => 'One',                              # Theme attivo
    'views_path' => 'Themes/One/resources/views', # Path delle views
    'assets_path' => 'Themes/One/assets',         # Path degli assets
];
```

## Laravel Folio con Themes

### Come Funziona

1. **FolioServiceProvider** standard punta a `resources/views/pages`
2. Ma il sistema di **Themes** sovrascrive questo comportamento
3. Le route vengono risolte da `Themes/One/resources/views/pages/`

### Esempio di Route

URL: `/it/patient/book`

File corretto: `/laravel/Themes/One/resources/views/pages/patient/book.blade.php`

### Struttura File Blade con Folio

```php
<?php
declare(strict_types=1);

use Livewire\Volt\Component;
use function Laravel\Folio\{middleware, name};

name('patient.book'); // Nome della route

new class extends Component
{
    // Logica del componente Volt
};
?>

<x-layouts.app>
    @volt('patient.book')
        <!-- Contenuto della pagina -->
    @endvolt
</x-layouts.app>
```

## Localizzazione con Themes

Il parametro `[locale]` NON è gestito come directory dinamica ma attraverso il middleware di localizzazione:

- URL: `/it/patient/book`
- File: `/Themes/One/resources/views/pages/patient/book.blade.php`
- La locale è gestita da `mcamara/laravel-localization`

## Errori Comuni da Evitare

### ❌ ERRORE 1: Creare file nella struttura standard
```bash

# SBAGLIATO
/laravel/resources/views/pages/[locale]/patient/book.blade.php
```

### ❌ ERRORE 2: Dimenticare il sistema di Themes
```php
// SBAGLIATO - cerca nel posto sbagliato
Folio::path(resource_path('views/pages'));
```

### ❌ ERRORE 3: Creare directory [locale]
```bash

# SBAGLIATO - [locale] non è una directory fisica
mkdir -p resources/views/pages/[locale]/patient
```

## Come Creare Nuove Pagine

### 1. Identifica il Theme Attivo
```bash
cat /laravel/config/theme.php | grep "'name'"
```

### 2. Crea il File nel Theme Corretto
```bash

# Esempio per pagina /it/services/cardiology
touch /laravel/Themes/One/resources/views/pages/services/cardiology.blade.php
```

### 3. Struttura Base del File
```php
<?php
declare(strict_types=1);

use function Laravel\Folio\name;

name('services.cardiology');
?>

<x-layouts.app>
    <!-- Contenuto pagina -->
</x-layouts.app>
```

## Debugging

### Verificare il Theme Attivo
```php
config('theme.name') // Output: "One"
```

### Verificare il Path delle Views
```php
config('theme.views_path') // Output: "Themes/One/resources/views"
```

### Errori Comuni e Soluzioni

1. **404 Not Found**: Verifica che il file sia in `Themes/One/` e non in `resources/views/`
2. **View not found**: Controlla il theme attivo in `config/theme.php`
3. **Route non funzionante**: Assicurati che Folio sia configurato per il theme

## Checklist Pre-Creazione File

- [ ] Ho verificato il theme attivo?
- [ ] Sto creando il file in `Themes/One/resources/views/pages/`?
- [ ] NON sto creando in `resources/views/pages/`?
- [ ] Ho capito che `[locale]` non è una directory fisica?
- [ ] Ho incluso `declare(strict_types=1)`?

## Link Utili

- [Documentazione Laravel Folio](https://laravel.com/docs/folio)
- [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
- Configurazione Theme: `/laravel/config/theme.php`


<a id="table-components-dd2c170c40"></a>

## table components

Fonte `table-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "table components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "table components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Table

## Introduzione
I componenti table forniscono una gestione efficiente e personalizzabile dei dati tabulari, con funzionalità avanzate di ordinamento, filtro e paginazione.

## Componenti Disponibili

### DataTable
```blade
<x-ui::datatable
    :columns="[
        ['name' => 'id', 'label' => 'ID', 'sortable' => true],
        ['name' => 'name', 'label' => 'Nome', 'sortable' => true],
        ['name' => 'email', 'label' => 'Email', 'sortable' => true],
        ['name' => 'created_at', 'label' => 'Data Creazione', 'sortable' => true],
    ]"
    :data="$users"
    :per-page="10"
    :searchable="true"
    :sortable="true"
    :filterable="true"
    :exportable="true"
/>
```

### StatusBadge
```blade
<x-ui::status-badge
    :status="$user->status"
    :options="[
        'active' => ['label' => 'Attivo', 'color' => 'success'],
        'inactive' => ['label' => 'Inattivo', 'color' => 'danger'],
        'pending' => ['label' => 'In attesa', 'color' => 'warning'],
    ]"
/>
```

### ActionButtons
```blade
<x-ui::action-buttons
    :actions="[
        [
            'type' => 'view',
            'url' => route('users.show', $user),
            'icon' => 'eye',
            'label' => 'Visualizza'
        ],
        [
            'type' => 'edit',
            'url' => route('users.edit', $user),
            'icon' => 'pencil',
            'label' => 'Modifica'
        ],
        [
            'type' => 'delete',
            'url' => route('users.destroy', $user),
            'icon' => 'trash',
            'label' => 'Elimina',
            'confirm' => true
        ]
    ]"
/>
```

## Funzionalità

### Ordinamento
- Multi-colonna
- Direzione (asc/desc)
- Personalizzazione
- Cache risultati

### Filtri
- Testo libero
- Select multipli
- Date range
- Custom filters

### Paginazione
- Server-side
- Client-side
- Personalizzazione
- Cache pagine

## Integrazione

### Livewire
```php
use Livewire\Component;

class UserTable extends Component
{
    public $sortField = 'name';
    public $sortDirection = 'asc';
    public $search = '';
    public $perPage = 10;

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.user-table', compact('users'));
    }
}
```

## Best Practices

### Utilizzo
- Ottimizzazione query
- Cache risultati
- Lazy loading
- Responsive design

### Performance
- Indici database
- Query ottimizzate
- Cache paginazione
- Lazy loading colonne

## Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Componenti Form](raccolta-interfaccia-parte-e.md#form-components-0f18395d3d)
- [Componenti Chart](raccolta-interfaccia.md#chart-components-7684c5059c)
- [Componenti Layout](raccolta-interfaccia-parte-e.md#layout-components-98dc05305c)
- [Documentazione Frontend](../cms/docs/frontend-architecture.md)
# Componenti Table

## Introduzione
I componenti table forniscono una gestione efficiente e personalizzabile dei dati tabulari, con funzionalità avanzate di ordinamento, filtro e paginazione.

## Componenti Disponibili

### DataTable
```blade
<x-ui::datatable
    :columns="[
        ['name' => 'id', 'label' => 'ID', 'sortable' => true],
        ['name' => 'name', 'label' => 'Nome', 'sortable' => true],
        ['name' => 'email', 'label' => 'Email', 'sortable' => true],
        ['name' => 'created_at', 'label' => 'Data Creazione', 'sortable' => true],
    ]"
    :data="$users"
    :per-page="10"
    :searchable="true"
    :sortable="true"
    :filterable="true"
    :exportable="true"
/>
```

### StatusBadge
```blade
<x-ui::status-badge
    :status="$user->status"
    :options="[
        'active' => ['label' => 'Attivo', 'color' => 'success'],
        'inactive' => ['label' => 'Inattivo', 'color' => 'danger'],
        'pending' => ['label' => 'In attesa', 'color' => 'warning'],
    ]"
/>
```

### ActionButtons
```blade
<x-ui::action-buttons
    :actions="[
        [
            'type' => 'view',
            'url' => route('users.show', $user),
            'icon' => 'eye',
            'label' => 'Visualizza'
        ],
        [
            'type' => 'edit',
            'url' => route('users.edit', $user),
            'icon' => 'pencil',
            'label' => 'Modifica'
        ],
        [
            'type' => 'delete',
            'url' => route('users.destroy', $user),
            'icon' => 'trash',
            'label' => 'Elimina',
            'confirm' => true
        ]
    ]"
/>
```

## Funzionalità

### Ordinamento
- Multi-colonna
- Direzione (asc/desc)
- Personalizzazione
- Cache risultati

### Filtri
- Testo libero
- Select multipli
- Date range
- Custom filters

### Paginazione
- Server-side
- Client-side
- Personalizzazione
- Cache pagine

## Integrazione

### Livewire
```php
use Livewire\Component;

class UserTable extends Component
{
    public $sortField = 'name';
    public $sortDirection = 'asc';
    public $search = '';
    public $perPage = 10;

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.user-table', compact('users'));
    }
}
```

## Best Practices

### Utilizzo
- Ottimizzazione query
- Cache risultati
- Lazy loading
- Responsive design

### Performance
- Indici database
- Query ottimizzate
- Cache paginazione
- Lazy loading colonne

## Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Componenti Form](raccolta-interfaccia-parte-e.md#form-components-0f18395d3d)
- [Componenti Chart](raccolta-interfaccia.md#chart-components-7684c5059c)
- [Componenti Layout](raccolta-interfaccia-parte-e.md#layout-components-98dc05305c)
- [Documentazione Frontend](../cms/project_docs/frontend-architecture.md)
- [Documentazione Frontend](../cms/project_docs/frontend-architecture.md)
- [Documentazione Frontend](../cms/project_docs/frontend-architecture.md)


<a id="table-layout-enum-analysis-c68545373e"></a>

## table layout enum analysis

Fonte `table-layout-enum-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "table layout enum analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "table layout enum analysis"
issues: []
discussions: []
status: draft
~~~

</details>

# Analisi Completa TableLayoutEnum

## Data: [DATE]

## Panoramica

Il `TableLayoutEnum` è un enum PHP che gestisce i layout delle tabelle nei componenti Filament UI. Fornisce un sistema standardizzato per alternare tra visualizzazioni a lista e griglia con configurazioni responsive appropriate.

## Scopo e Funzionalità

### Obiettivo Principale
- **Gestione Layout**: Alternare tra layout lista e griglia
- **Responsive Design**: Configurazioni grid per diverse dimensioni schermo
- **Type Safety**: Implementazione con interfacce Filament per colori, icone e label
- **UX Consistency**: Esperienza utente coerente attraverso l'applicazione

### Caso d'Uso
```php
// Esempio di utilizzo in ListRecords
class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid());
    }
}
```

## Analisi Tecnica

### Interfacce Implementate
- `HasColor`: Fornisce colori per UI components
- `HasIcon`: Fornisce icone Heroicon
- `HasLabel`: Fornisce label tradotte

### Metodi Principali

#### 1. `init()` - Layout di Default
```php
public static function init(): self
{
    return self::LIST;
}
```
- **Scopo**: Fornisce layout predefinito
- **Valore**: `LIST` (layout tradizionale)

#### 2. `getLabel()` - Traduzioni
```php
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```
- **Scopo**: Label tradotte per UI
- **Dipendenze**: File traduzioni `ui::table-layout.*`

#### 3. `getColor()` - Colori UI
```php
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```
- **Scopo**: Colori per componenti UI
- **Valori**: `primary` per lista, `secondary` per griglia

#### 4. `getIcon()` - Icone Heroicon
```php
public function getIcon(): string
{
    return match ($this) {
        self::LIST => 'heroicon-o-list-bullet',
        self::GRID => 'heroicon-o-squares-2x2',
    };
}
```
- **Scopo**: Icone per toggle buttons
- **Icone**: Lista e griglia con Heroicon

#### 5. `toggle()` - Alternanza Layout
```php
public function toggle(): self
{
    return match ($this) {
        self::LIST => self::GRID,
        self::GRID => self::LIST,
    };
}
```
- **Scopo**: Alternare tra layout
- **Pattern**: Bidirezionale LIST ↔ GRID

#### 6. `getTableContentGrid()` - Configurazione Responsive
```php
public function getTableContentGrid(): ?array
{
    return $this->isGridLayout()
        ? [
            'sm' => 1,
            'md' => 2,
            'lg' => 3,
            'xl' => 4,
            '2xl' => 5,
        ]
        : null;
}
```
- **Scopo**: Grid responsive per layout griglia
- **Breakpoints**: sm, md, lg, xl, 2xl
- **Colonne**: 1-5 colonne in base alla dimensione

#### 7. `getTableColumns()` - Colonne Dinamiche
```php
public function getTableColumns(array $listColumns, array $gridColumns): array
{
    return $this->isGridLayout() ? $gridColumns : $listColumns;
}
```
- **Scopo**: Selezionare colonne appropriate per layout
- **Parametri**: Array espliciti per type safety
- **Approccio**: Esplicito invece di debug_backtrace

## Architettura e Design Patterns

### 1. Enum Pattern
- **Vantaggi**: Type safety, immutabilità, centralizzazione
- **Uso**: Gestione stati layout con valori predefiniti

### 2. Strategy Pattern
- **Implementazione**: Metodi che cambiano comportamento in base al layout
- **Esempio**: `getTableColumns()` con strategie diverse per lista/griglia

### 3. Factory Pattern
- **Implementazione**: `getOptions()` crea array di opzioni
- **Uso**: Popolamento dropdown e select

### 4. Interface Segregation
- **Interfacce**: `HasColor`, `HasIcon`, `HasLabel`
- **Vantaggio**: Implementazione selettiva delle funzionalità

## Dipendenze e Integrazione

### Traduzioni Richieste
```php
// File: Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
    ],
];
```

### Integrazione Filament
- **Table Components**: Integrazione con `Filament\Tables`
- **Content Grid**: Supporto per `contentGrid()` method
- **Responsive Design**: Breakpoints Tailwind CSS

## Best Practices Implementate

### 1. Type Safety
- `declare(strict_types=1);`
- Type hints espliciti
- Return types specifici

### 2. PHPDoc Completo
- Documentazione per ogni metodo
- Esempi di utilizzo
- Collegamenti a documentazione correlata

### 3. Naming Conventions
- Metodi descrittivi (`isGridLayout()`, `isListLayout()`)
- Costanti chiare (`LIST`, `GRID`)
- Nomi file in minuscolo

### 4. Error Handling
- Match expressions per gestione sicura
- Valori di default appropriati
- Null safety per grid configuration

## Esempi di Utilizzo

### 1. ListRecords Implementation
```php
class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        $this->layout = TableLayoutEnum::init();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->icon($this->layout->getIcon())
                ->color($this->layout->getColor())
                ->label($this->layout->getLabel())
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                }),
        ];
    }
}
```

### 2. Table Configuration
```php
public function table(Table $table): Table
{
    return $table
        ->columns($this->getColumnsForLayout())
        ->contentGrid($this->layout->getTableContentGrid())
        ->paginated([10, 25, 50])
        ->defaultSort('created_at', 'desc');
}
```

### 3. Column Selection
```php
protected function getColumnsForLayout(): array
{
    $listColumns = [
        Tables\Columns\TextColumn::make('name')->sortable(),
        Tables\Columns\TextColumn::make('email')->searchable(),
        Tables\Columns\TextColumn::make('created_at')->dateTime(),
    ];

    $gridColumns = [
        Tables\Columns\Layout\Stack::make([
            Tables\Columns\TextColumn::make('name')->weight(FontWeight::Bold),
            Tables\Columns\TextColumn::make('email'),
        ]),
    ];

    return $this->layout->getTableColumns($listColumns, $gridColumns);
}
```

## Considerazioni di Performance

### 1. Memory Usage
- **Enum**: Valori immutabili, memoria efficiente
- **Match**: Più veloce di switch per enum

### 2. CPU Usage
- **Match Expressions**: Ottimizzate dal compilatore PHP
- **Method Calls**: Minimi overhead

### 3. Network Impact
- **Responsive Grid**: CSS nativo, nessun JS aggiuntivo
- **Icon Loading**: Heroicon già caricato

## Sicurezza e Validazione

### 1. Input Validation
- **Enum Values**: Solo valori predefiniti validi
- **Type Safety**: Previene errori runtime

### 2. XSS Prevention
- **Label Translation**: Escape automatico da Laravel
- **Icon Names**: Stringhe sicure, non user input

### 3. CSRF Protection
- **Toggle Actions**: Protezione CSRF di Filament
- **Form Submissions**: Token automatici

## Testing Strategy

### 1. Unit Tests
```php
class TableLayoutEnumTest extends TestCase
{
    public function test_init_returns_list(): void
    {
        $this->assertEquals(TableLayoutEnum::LIST, TableLayoutEnum::init());
    }

    public function test_toggle_switches_layout(): void
    {
        $layout = TableLayoutEnum::LIST;
        $this->assertEquals(TableLayoutEnum::GRID, $layout->toggle());
        $this->assertEquals(TableLayoutEnum::LIST, $layout->toggle()->toggle());
    }
}
```

### 2. Integration Tests
- Test con componenti Filament reali
- Verifica responsive behavior
- Test traduzioni

## Roadmap e Miglioramenti

### 1. Short Term
- [ ] Implementare traduzioni mancanti
- [ ] Aggiungere test unitari completi
- [ ] Documentare esempi avanzati

### 2. Medium Term
- [ ] Supporto per layout personalizzati
- [ ] Animazioni di transizione
- [ ] Persistenza preferenze utente

### 3. Long Term
- [ ] Layout masonry
- [ ] Layout timeline
- [ ] Layout calendar

## Collegamenti

- [Usage Guide](raccolta-interfaccia-parte-f.md#table-layout-enum-usage-77b78df1aa)
- [Conflict Resolution](raccolta-interfaccia-parte-b.md#conflict-resolution-tablelayoutenum-8262cdff16)
- [Translation Standards](../../../../docs/translation_standards.md)
- [Filament Best Practices](../../../../docs/filament_best_practices.md)

# Analisi Completa TableLayoutEnum

## Data: [DATE]

## Panoramica

Il `TableLayoutEnum` è un enum PHP che gestisce i layout delle tabelle nei componenti Filament UI. Fornisce un sistema standardizzato per alternare tra visualizzazioni a lista e griglia con configurazioni responsive appropriate.

## Scopo e Funzionalità

### Obiettivo Principale
- **Gestione Layout**: Alternare tra layout lista e griglia
- **Responsive Design**: Configurazioni grid per diverse dimensioni schermo
- **Type Safety**: Implementazione con interfacce Filament per colori, icone e label
- **UX Consistency**: Esperienza utente coerente attraverso l'applicazione

### Caso d'Uso
```php
// Esempio di utilizzo in ListRecords
class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid());
    }
}
```

## Analisi Tecnica

### Interfacce Implementate
- `HasColor`: Fornisce colori per UI components
- `HasIcon`: Fornisce icone Heroicon
- `HasLabel`: Fornisce label tradotte

### Metodi Principali

#### 1. `init()` - Layout di Default
```php
public static function init(): self
{
    return self::LIST;
}
```
- **Scopo**: Fornisce layout predefinito
- **Valore**: `LIST` (layout tradizionale)

#### 2. `getLabel()` - Traduzioni
```php
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```
- **Scopo**: Label tradotte per UI
- **Dipendenze**: File traduzioni `ui::table-layout.*`

#### 3. `getColor()` - Colori UI
```php
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```
- **Scopo**: Colori per componenti UI
- **Valori**: `primary` per lista, `secondary` per griglia

#### 4. `getIcon()` - Icone Heroicon
```php
public function getIcon(): string
{
    return match ($this) {
        self::LIST => 'heroicon-o-list-bullet',
        self::GRID => 'heroicon-o-squares-2x2',
    };
}
```
- **Scopo**: Icone per toggle buttons
- **Icone**: Lista e griglia con Heroicon

#### 5. `toggle()` - Alternanza Layout
```php
public function toggle(): self
{
    return match ($this) {
        self::LIST => self::GRID,
        self::GRID => self::LIST,
    };
}
```
- **Scopo**: Alternare tra layout
- **Pattern**: Bidirezionale LIST ↔ GRID

#### 6. `getTableContentGrid()` - Configurazione Responsive
```php
public function getTableContentGrid(): ?array
{
    return $this->isGridLayout()
        ? [
            'sm' => 1,
            'md' => 2,
            'lg' => 3,
            'xl' => 4,
            '2xl' => 5,
        ]
        : null;
}
```
- **Scopo**: Grid responsive per layout griglia
- **Breakpoints**: sm, md, lg, xl, 2xl
- **Colonne**: 1-5 colonne in base alla dimensione

#### 7. `getTableColumns()` - Colonne Dinamiche
```php
public function getTableColumns(array $listColumns, array $gridColumns): array
{
    return $this->isGridLayout() ? $gridColumns : $listColumns;
}
```
- **Scopo**: Selezionare colonne appropriate per layout
- **Parametri**: Array espliciti per type safety
- **Approccio**: Esplicito invece di debug_backtrace

## Architettura e Design Patterns

### 1. Enum Pattern
- **Vantaggi**: Type safety, immutabilità, centralizzazione
- **Uso**: Gestione stati layout con valori predefiniti

### 2. Strategy Pattern
- **Implementazione**: Metodi che cambiano comportamento in base al layout
- **Esempio**: `getTableColumns()` con strategie diverse per lista/griglia

### 3. Factory Pattern
- **Implementazione**: `getOptions()` crea array di opzioni
- **Uso**: Popolamento dropdown e select

### 4. Interface Segregation
- **Interfacce**: `HasColor`, `HasIcon`, `HasLabel`
- **Vantaggio**: Implementazione selettiva delle funzionalità

## Dipendenze e Integrazione

### Traduzioni Richieste
```php
// File: Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
    ],
];
```

### Integrazione Filament
- **Table Components**: Integrazione con `Filament\Tables`
- **Content Grid**: Supporto per `contentGrid()` method
- **Responsive Design**: Breakpoints Tailwind CSS

## Best Practices Implementate

### 1. Type Safety
- `declare(strict_types=1);`
- Type hints espliciti
- Return types specifici

### 2. PHPDoc Completo
- Documentazione per ogni metodo
- Esempi di utilizzo
- Collegamenti a documentazione correlata

### 3. Naming Conventions
- Metodi descrittivi (`isGridLayout()`, `isListLayout()`)
- Costanti chiare (`LIST`, `GRID`)
- Nomi file in minuscolo

### 4. Error Handling
- Match expressions per gestione sicura
- Valori di default appropriati
- Null safety per grid configuration

## Esempi di Utilizzo

### 1. ListRecords Implementation
```php
class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        $this->layout = TableLayoutEnum::init();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->icon($this->layout->getIcon())
                ->color($this->layout->getColor())
                ->label($this->layout->getLabel())
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                }),
        ];
    }
}
```

### 2. Table Configuration
```php
public function table(Table $table): Table
{
    return $table
        ->columns($this->getColumnsForLayout())
        ->contentGrid($this->layout->getTableContentGrid())
        ->paginated([10, 25, 50])
        ->defaultSort('created_at', 'desc');
}
```

### 3. Column Selection
```php
protected function getColumnsForLayout(): array
{
    $listColumns = [
        Tables\Columns\TextColumn::make('name')->sortable(),
        Tables\Columns\TextColumn::make('email')->searchable(),
        Tables\Columns\TextColumn::make('created_at')->dateTime(),
    ];

    $gridColumns = [
        Tables\Columns\Layout\Stack::make([
            Tables\Columns\TextColumn::make('name')->weight(FontWeight::Bold),
            Tables\Columns\TextColumn::make('email'),
        ]),
    ];

    return $this->layout->getTableColumns($listColumns, $gridColumns);
}
```

## Considerazioni di Performance

### 1. Memory Usage
- **Enum**: Valori immutabili, memoria efficiente
- **Match**: Più veloce di switch per enum

### 2. CPU Usage
- **Match Expressions**: Ottimizzate dal compilatore PHP
- **Method Calls**: Minimi overhead

### 3. Network Impact
- **Responsive Grid**: CSS nativo, nessun JS aggiuntivo
- **Icon Loading**: Heroicon già caricato

## Sicurezza e Validazione

### 1. Input Validation
- **Enum Values**: Solo valori predefiniti validi
- **Type Safety**: Previene errori runtime

### 2. XSS Prevention
- **Label Translation**: Escape automatico da Laravel
- **Icon Names**: Stringhe sicure, non user input

### 3. CSRF Protection
- **Toggle Actions**: Protezione CSRF di Filament
- **Form Submissions**: Token automatici

## Testing Strategy

### 1. Unit Tests
```php
class TableLayoutEnumTest extends TestCase
{
    public function test_init_returns_list(): void
    {
        $this->assertEquals(TableLayoutEnum::LIST, TableLayoutEnum::init());
    }

    public function test_toggle_switches_layout(): void
    {
        $layout = TableLayoutEnum::LIST;
        $this->assertEquals(TableLayoutEnum::GRID, $layout->toggle());
        $this->assertEquals(TableLayoutEnum::LIST, $layout->toggle()->toggle());
    }
}
```

### 2. Integration Tests
- Test con componenti Filament reali
- Verifica responsive behavior
- Test traduzioni

## Roadmap e Miglioramenti

### 1. Short Term
- [ ] Implementare traduzioni mancanti
- [ ] Aggiungere test unitari completi
- [ ] Documentare esempi avanzati

### 2. Medium Term
- [ ] Supporto per layout personalizzati
- [ ] Animazioni di transizione
- [ ] Persistenza preferenze utente

### 3. Long Term
- [ ] Layout masonry
- [ ] Layout timeline
- [ ] Layout calendar

## Collegamenti

- [Usage Guide](raccolta-interfaccia-parte-f.md#table-layout-enum-usage-77b78df1aa)
- [Conflict Resolution](raccolta-interfaccia-parte-b.md#conflict-resolution-tablelayoutenum-8262cdff16)
- [Translation Standards](../../../../docs/translation_standards.md)
- [Filament Best Practices](../../../../docs/filament_best_practices.md)


<a id="table-layout-enum-complete-guide-5871580dd2"></a>

## table layout enum complete guide

Fonte `table-layout-enum-complete-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "table layout enum complete guide"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "table layout enum complete guide"
issues: []
discussions: []
status: draft
~~~

</details>

# TableLayoutEnum - Guida Completa

## Panoramica

Il `TableLayoutEnum` è un componente fondamentale del modulo UI che gestisce i layout delle tabelle in Filament. Fornisce un sistema standardizzato per alternare tra visualizzazioni a lista e a griglia, migliorando l'esperienza utente e la flessibilità dell'interfaccia.

## Scopo e Funzionalità

### Obiettivo Principale
- **Gestione Layout**: Fornisce due modalità di visualizzazione per le tabelle Filament
- **Responsive Design**: Adatta automaticamente il layout per diversi dispositivi
- **User Experience**: Permette agli utenti di scegliere la visualizzazione preferita
- **Consistenza**: Standardizza il comportamento dei layout in tutto il progetto

### Layout Disponibili

#### 1. LIST Layout
- **Tipo**: Visualizzazione tradizionale a tabella
- **Icona**: `heroicon-o-list-bullet`
- **Colore**: `primary`
- **Caratteristiche**:
  - Righe di tabella standard
  - Colonne ben definite
  - Ordinamento e filtri tradizionali
  - Ideale per dati strutturati

#### 2. GRID Layout
- **Tipo**: Visualizzazione a griglia con carte
- **Icona**: `heroicon-o-squares-2x2`
- **Colore**: `secondary`
- **Caratteristiche**:
  - Carte responsive
  - Layout adattivo per dispositivi mobili
  - Visualizzazione più moderna
  - Ideale per contenuti multimediali

## Implementazione Tecnica

### Struttura Base

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    case LIST = 'list';
    case GRID = 'grid';

    // Metodi di implementazione...
}
```

### Interfacce Implementate

1. **HasLabel**: Fornisce etichette tradotte per l'interfaccia
2. **HasColor**: Assegna colori specifici per ogni layout
3. **HasIcon**: Fornisce icone Heroicon per i controlli

### Metodi Principali

#### `getLabel()`
```php
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

#### `getColor()`
```php
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```

#### `getIcon()`
```php
public function getIcon(): string
{
    return match ($this) {
        self::LIST => 'heroicon-o-list-bullet',
        self::GRID => 'heroicon-o-squares-2x2',
    };
}
```

#### `toggle()`
```php
public function toggle(): self
{
    return match ($this) {
        self::LIST => self::GRID,
        self::GRID => self::LIST,
    };
}
```

#### `getTableContentGrid()`
```php
public function getTableContentGrid(): ?array
{
    return $this->isGridLayout()
        ? [
            'sm' => 1,
            'md' => 2,
            'lg' => 3,
            'xl' => 4,
            '2xl' => 5,
        ]
        : null;
}
```

#### `getTableColumns()`
```php
public function getTableColumns(array $listColumns, array $gridColumns): array
{
    return $this->isGridLayout() ? $gridColumns : $listColumns;
}
```

## Utilizzo nelle Classi Filament

### Esempio Completo

```php
<?php

declare(strict_types=1);

namespace Modules\YourModule\Filament\Resources;

use Filament\Tables;
use Filament\Tables\Table;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\Xot\Filament\Resources\XotBaseListRecords;

class YourResourceListRecords extends XotBaseListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function mount(): void
    {
        parent::mount();
        $this->layout = TableLayoutEnum::LIST;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid())
            ->actions([
                Tables\Actions\Action::make('toggleLayout')
                    ->icon($this->layout->getIcon())
                    ->color($this->layout->getColor())
                    ->action(function () {
                        $this->layout = $this->layout->toggle();
                    }),
            ]);
    }

    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('email')
                ->searchable(),
            Tables\Columns\TextColumn::make('created_at')
                ->dateTime(),
        ];

        $gridColumns = [
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('name')
                    ->weight(\Filament\Support\Enums\FontWeight::Bold),
                Tables\Columns\TextColumn::make('email'),
            ]),
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),
            ]),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }
}
```

## Configurazione Responsive

### Breakpoint Grid
Il layout GRID utilizza una configurazione responsive:

```php
[
    'sm' => 1,   // Mobile: 1 colonna
    'md' => 2,   // Tablet: 2 colonne
    'lg' => 3,   // Desktop piccolo: 3 colonne
    'xl' => 4,   // Desktop medio: 4 colonne
    '2xl' => 5,  // Desktop grande: 5 colonne
]
```

### CSS Classes
Ogni layout ha le sue classi CSS:

```php
public function getContainerClasses(): string
{
    return match ($this) {
        self::LIST => 'table-layout-list',
        self::GRID => 'table-layout-grid',
    };
}
```

## Traduzioni

### Struttura File di Traduzione
```php
// laravel/Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione tradizionale in formato tabella',
        'tooltip' => 'Mostra i dati in righe di tabella',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia responsive',
        'tooltip' => 'Mostra i dati in formato griglia con carte',
    ],
    'toggle' => [
        'label' => 'Cambia Layout',
        'tooltip' => 'Alterna tra visualizzazione lista e griglia',
    ],
];
```

## Best Practices

### 1. Definizione Colonne
- **List Columns**: Usare colonne standard per dati strutturati
- **Grid Columns**: Usare `Layout\Stack` per contenuti complessi
- **Separazione**: Mantenere logica separata per ogni layout

### 2. Traduzioni Enum
- **SEMPRE** usare `transClass()` negli enum per le traduzioni
- **MAI** usare `__()` o `trans()` direttamente negli enum
- **SEMPRE** struttura espansa nei file di traduzione
- **SEMPRE** `use TransTrait;` negli enum

### 2. Performance
- **Lazy Loading**: Caricare colonne solo quando necessario
- **Caching**: Memorizzare il layout preferito dell'utente
- **Optimization**: Minimizzare il numero di colonne per il grid

### 3. Accessibilità
- **ARIA Labels**: Fornire etichette appropriate per screen reader
- **Keyboard Navigation**: Supportare navigazione da tastiera
- **Focus Management**: Gestire correttamente il focus

### 4. Responsive Design
- **Mobile First**: Progettare prima per mobile
- **Breakpoints**: Utilizzare breakpoint standard
- **Touch Friendly**: Rendere i controlli touch-friendly

## Testing

### Test Unitari
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit\Enums;

use Modules\UI\Enums\TableLayoutEnum;
use Tests\TestCase;

class TableLayoutEnumTest extends TestCase
{
    /** @test */
    public function it_returns_correct_labels(): void
    {
        $this->assertEquals('Lista', TableLayoutEnum::LIST->getLabel());
        $this->assertEquals('Griglia', TableLayoutEnum::GRID->getLabel());
    }

    /** @test */
    public function it_toggles_correctly(): void
    {
        $this->assertEquals(TableLayoutEnum::GRID, TableLayoutEnum::LIST->toggle());
        $this->assertEquals(TableLayoutEnum::LIST, TableLayoutEnum::GRID->toggle());
    }

    /** @test */
    public function it_returns_correct_grid_configuration(): void
    {
        $gridConfig = TableLayoutEnum::GRID->getTableContentGrid();

        $this->assertIsArray($gridConfig);
        $this->assertEquals(1, $gridConfig['sm']);
        $this->assertEquals(5, $gridConfig['2xl']);
    }
}
```

## Troubleshooting

### Problemi Comuni

1. **Layout non cambia**:
   - Verificare che il metodo `toggle()` sia chiamato
   - Controllare che il componente sia reattivo

2. **Colonne non si aggiornano**:
   - Verificare che `getTableColumns()` riceva i parametri corretti
   - Controllare che le colonne siano definite per entrambi i layout

3. **Responsive non funziona**:
   - Verificare che `getTableContentGrid()` restituisca la configurazione corretta
   - Controllare che il CSS sia caricato

### Debug
```php
// Debug del layout corrente
dd($this->layout->value);

// Debug delle colonne
dd($this->getColumnsForLayout());

// Debug della configurazione grid
dd($this->layout->getTableContentGrid());
```

## Collegamenti

- [UI Components](../components.md)
- [Filament Tables](https://filamentphp.com/docs/3.x/tables/overview)
- [Translation Standards](../../xot/docs/translation-standards.md)
- [Enum Standards](../../../../docs/enum_standards.md)

## Ultimo Aggiornamento
[DATE] - Documentazione completa TableLayoutEnum


<a id="table-layout-enum-comprehensive-23b41af36b"></a>

## table layout enum comprehensive

Fonte `table-layout-enum-comprehensive.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "table layout enum comprehensive"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "table layout enum comprehensive"
issues: []
discussions: []
status: draft
~~~

</details>

# TableLayoutEnum - Documentazione Completa

## Panoramica

Il `TableLayoutEnum` è un componente fondamentale del modulo UI che gestisce i layout delle tabelle in Filament. Fornisce un sistema standardizzato per alternare tra visualizzazioni lista e griglia, con supporto completo per traduzioni, icone e colori.

## REGOLA CRITICA: SEMPRE TransTrait

**ALWAYS use TransTrait and transClass() for enum translations, NEVER implement match() manually**

### Implementazione Corretta con TransTrait

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Filament\Traits\TransTrait;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case LIST = 'list';
    case GRID = 'grid';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value.'.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }

    public function getDescription(): string
    {
        return $this->transClass(self::class, $this->value.'.description');
    }

    public function getTooltip(): string
    {
        return $this->transClass(self::class, $this->value.'.tooltip');
    }

    public function getHelperText(): string
    {
        return $this->transClass(self::class, $this->value.'.helper_text');
    }

    // Metodi di utilità
    public static function init(): self
    {
        return self::LIST;
    }

    public function toggle(): self
    {
        return match ($this) {
            self::LIST => self::GRID,
            self::GRID => self::LIST,
        };
    }

    public function isListLayout(): bool
    {
        return $this === self::LIST;
    }

    public function isGridLayout(): bool
    {
        return $this === self::GRID;
    }

    public function getTableContentGrid(): ?array
    {
        return match ($this) {
            self::LIST => null,
            self::GRID => [
                'sm' => 1,
                'md' => 2,
                'lg' => 3,
                'xl' => 4,
                '2xl' => 5,
            ],
        };
    }

    public function getTableColumns(array $listColumns, array $gridColumns): array
    {
        return match ($this) {
            self::LIST => $listColumns,
            self::GRID => $gridColumns,
        };
    }

    public function getOptions(): array
    {
        return [
            'list' => self::LIST,
            'grid' => self::GRID,
        ];
    }

    public function getContainerClasses(): string
    {
        return match ($this) {
            self::LIST => 'table-layout-list',
            self::GRID => 'table-layout-grid',
        };
    }
}
```

### Perché TransTrait è Obbligatorio

1. **DRY Principle**: Elimina duplicazione di codice
2. **Framework Consistency**: Approccio uniforme in tutti gli enum
3. **Automatic Fallbacks**: Meccanismi di fallback integrati
4. **Performance**: Cache delle traduzioni ottimizzata
5. **Maintainability**: Logica di traduzione centralizzata

## Scopo e Funzionalità

### Obiettivo Principale
- **Gestione Layout**: Fornisce un enum tipizzato per gestire i layout delle tabelle
- **Interfaccia Filament**: Implementa le interfacce `HasColor`, `HasIcon`, `HasLabel` per integrazione nativa
- **Responsive Design**: Supporta configurazioni responsive per diversi dispositivi
- **Type Safety**: Garantisce type safety completo con PHP 8.1+ enum

### Funzionalità Core

#### 1. Layout Types
```php
enum TableLayoutEnum: string
{
    case LIST = 'list';  // Layout tradizionale a righe
    case GRID = 'grid';  // Layout a griglia responsive
}
```

#### 2. Interfacce Filament
```php
implements HasColor, HasIcon, HasLabel
```
- `HasColor`: Fornisce colori per UI
- `HasIcon`: Fornisce icone per UI
- `HasLabel`: Fornisce etichette tradotte

#### 3. Metodi di Traduzione (TransTrait)
```php
public function getLabel(): string
{
    return $this->transClass(self::class, $this->value.'.label');
}

public function getColor(): string
{
    return $this->transClass(self::class, $this->value.'.color');
}

public function getIcon(): string
{
    return $this->transClass(self::class, $this->value.'.icon');
}
```

## File di Traduzione

### Struttura Obbligatoria
```php
// Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Visualizzazione tradizionale a righe',
        'tooltip' => 'Mostra i dati in righe di tabella',
        'helper_text' => 'Layout ottimizzato per dati tabellari',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'secondary',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Visualizzazione a griglia responsive',
        'tooltip' => 'Mostra i dati in formato griglia con card',
        'helper_text' => 'Layout ottimizzato per dispositivi mobili',
    ],
];
```

### Lingue Supportate
- `Modules/UI/lang/it/table-layout.php` (Italiano)
- `Modules/UI/lang/en/table-layout.php` (Inglese)
- `Modules/UI/lang/de/table-layout.php` (Tedesco)

## Utilizzo nelle Pagine Filament

### Esempio Completo
```php
<?php

declare(strict_types=1);

namespace Modules\Example\Filament\Resources\UserResource\Pages;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
use Modules\Xot\Filament\Traits\HasXotTable;

class ListUsers extends XotBaseListRecords
{
    use HasXotTable;

    protected static string $resource = UserResource::class;
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        parent::mount();
        $this->layout = TableLayoutEnum::init();
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid())
            ->extraAttributes([
                'class' => $this->layout->getContainerClasses(),
            ]);
    }

    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('email')
                ->searchable(),
            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ];

        $gridColumns = [
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('name')
                    ->weight(\Filament\Support\Enums\FontWeight::Bold)
                    ->size('lg'),
                Tables\Columns\TextColumn::make('email')
                    ->color('gray'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->size('sm'),
            ])->space(2),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                    $this->resetTable();
                }),
        ];
    }
}
```

## API Reference

### Metodi Principali

#### `init(): self`
Restituisce il layout di default (LIST).

#### `toggle(): self`
Alterna tra LIST e GRID.

#### `isListLayout(): bool`
Verifica se il layout corrente è LIST.

#### `isGridLayout(): bool`
Verifica se il layout corrente è GRID.

#### `getTableContentGrid(): ?array`
Restituisce la configurazione responsive per il layout griglia.

#### `getTableColumns(array $listColumns, array $gridColumns): array`
Restituisce le colonne appropriate per il layout corrente.

#### `getOptions(): array`
Restituisce tutte le opzioni di layout come array.

#### `getContainerClasses(): string`
Restituisce le classi CSS per il styling del container.

### Metodi di Traduzione (TransTrait)

#### `getLabel(): string`
Restituisce l'etichetta tradotta per il layout.

#### `getColor(): string`
Restituisce il colore per il layout.

#### `getIcon(): string`
Restituisce l'icona per il layout.

#### `getDescription(): string`
Restituisce la descrizione tradotta per il layout.

#### `getTooltip(): string`
Restituisce il tooltip tradotto per il layout.

#### `getHelperText(): string`
Restituisce il testo di aiuto tradotto per il layout.

## Configurazione Responsive

### Layout Griglia
```php
[
    'sm' => 1,   // 1 colonna su schermi piccoli
    'md' => 2,   // 2 colonne su schermi medi
    'lg' => 3,   // 3 colonne su schermi grandi
    'xl' => 4,   // 4 colonne su schermi extra grandi
    '2xl' => 5,  // 5 colonne su schermi 2xl
]
```

### CSS Classes
```css
.table-layout-list {
    /* Stili per layout lista */
}

.table-layout-grid {
    /* Stili per layout griglia */
    display: grid;
    gap: 1rem;
}
```

## Best Practices

### 1. Implementazione Enum
- **SEMPRE** usare `TransTrait`
- **SEMPRE** usare `transClass()` per le traduzioni
- **MAI** implementare traduzioni manualmente
- **MAI** usare `match()` per le traduzioni

### 2. File di Traduzione
- Struttura espansa obbligatoria
- Tutte le lingue supportate
- Chiavi in inglese, valori nella lingua target

### 3. Utilizzo nelle Pagine
- Inizializzare layout nel `mount()`
- Usare `toggle()` per cambiare layout
- Reset table dopo cambio layout

### 4. Testing
- Testare tutti i metodi dell'enum
- Verificare traduzioni
- Controllare cambio layout

## Troubleshooting

### Problema: Traduzioni non visualizzate
**Soluzione**: Verificare che il file di traduzione esista e contenga le chiavi corrette.

### Problema: Layout non cambia
**Soluzione**: Verificare che il metodo `toggle()` sia chiamato correttamente.

### Problema: Errori PHPStan
**Soluzione**: Verificare che tutti i metodi abbiano tipi di ritorno espliciti.

## Collegamenti

- [TransTrait Documentation](../../xot/docs/filament/trans-trait.md)
- [UI Module Architecture](raccolta-architettura.md#architecture-rules-4501b5ba69)
- [Filament Best Practices](../../../../docs/filament_best_practices.md)
- [Translation Standards](../../../../docs/translation_standards.md)
- [Table Components](raccolta-interfaccia-parte-f.md#table-components-dd2c170c40)

---
**Ultimo aggiornamento**: Gennaio 2025
**Versione**: 2.0.0
**Compatibilità**: Filament 3.x, Laravel 10.x, PHP 8.1+


<a id="table-layout-enum-implementation-example-365c2d0a68"></a>

## table layout enum implementation example

Fonte `table-layout-enum-implementation-example.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "table layout enum implementation example"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "table layout enum implementation example"
issues: []
discussions: []
status: draft
~~~

</details>

# Esempio Implementazione TableLayoutEnum

## Data: [DATE]

## Scenario
Implementazione di una lista utenti con toggle tra layout lista e griglia utilizzando il `TableLayoutEnum`.

## Implementazione Completa

### 1. ListRecords Class

```php
<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Pages;

use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Support\Enums\FontWeight;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\Xot\Filament\Resources\XotBaseListRecords;

class ListUsers extends XotBaseListRecords
{
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        parent::mount();
        $this->layout = TableLayoutEnum::init();
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid())
            ->paginated([10, 25, 50])
            ->defaultSort('created_at', 'desc')
            ->searchable()
            ->filterable();
    }

    /**
     * Restituisce le colonne appropriate per il layout corrente
     */
    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            TextColumn::make('name')
                ->searchable()
                ->sortable(),
            TextColumn::make('email')
                ->searchable()
                ->sortable(),
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'danger',
                    default => 'gray',
                }),
        ];

        $gridColumns = [
            Stack::make([
                TextColumn::make('name')
                    ->weight(FontWeight::Bold)
                    ->searchable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime(),
            ]),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'danger',
                    default => 'gray',
                }),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }

    /**
     * Azioni header con toggle layout
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->icon($this->layout->getIcon())
                ->color($this->layout->getColor())
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                }),
            // Altre azioni...
        ];
    }

    /**
     * Azioni bulk per il layout corrente
     */
    protected function getBulkActions(): array
    {
        return [
            Tables\Actions\BulkAction::make('activate')
                ->icon('heroicon-o-check-circle')
                ->action(function ($records) {
                    // Logica attivazione
                })
                ->visible(fn () => $this->layout->isListLayout()),
            Tables\Actions\BulkAction::make('deactivate')
                ->icon('heroicon-o-x-circle')
                ->action(function ($records) {
                    // Logica disattivazione
                })
                ->visible(fn () => $this->layout->isListLayout()),
        ];
    }
}
```

### 2. Traduzioni Richieste

#### File: `Modules/User/lang/it/fields.php`
```php
<?php

declare(strict_types=1);

return [
    'name' => [
        'label' => 'Nome',
        'placeholder' => 'Inserisci nome',
        'tooltip' => 'Nome completo dell\'utente',
        'helper_text' => 'Nome e cognome dell\'utente',
    ],
    'email' => [
        'label' => 'Email',
        'placeholder' => 'Inserisci email',
        'tooltip' => 'Indirizzo email dell\'utente',
        'helper_text' => 'Email valida per le comunicazioni',
    ],
    'created_at' => [
        'label' => 'Data Creazione',
        'placeholder' => '',
        'tooltip' => 'Data di registrazione dell\'utente',
        'helper_text' => 'Data di creazione dell\'account',
    ],
    'status' => [
        'label' => 'Stato',
        'placeholder' => '',
        'tooltip' => 'Stato attuale dell\'utente',
        'helper_text' => 'Stato attivo o inattivo',
    ],
];
```

#### File: `Modules/User/lang/it/actions.php`
```php
<?php

declare(strict_types=1);

return [
    'activate' => [
        'label' => 'Attiva',
        'tooltip' => 'Attiva gli utenti selezionati',
        'helper_text' => 'Rendi attivi gli utenti selezionati',
    ],
    'deactivate' => [
        'label' => 'Disattiva',
        'tooltip' => 'Disattiva gli utenti selezionati',
        'helper_text' => 'Rendi inattivi gli utenti selezionati',
    ],
];
```

#### File: `Modules/UI/lang/it/table-layout.php` (aggiornato)
```php
<?php

declare(strict_types=1);

return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
        'helper_text' => 'Layout tradizionale con righe e colonne',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'success',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
        'helper_text' => 'Layout a griglia con card responsive',
    ],
    'toggle' => [
        'label' => 'Cambia Layout',
        'tooltip' => 'Alterna tra visualizzazione lista e griglia',
        'helper_text' => 'Cambia il tipo di visualizzazione',
    ],
];
```

### 3. CSS Personalizzato (Opzionale)

```css
/* File: Modules/UI/resources/css/table-layout.css */
.table-layout-list {
    @apply bg-white rounded-lg shadow-sm;
}

.table-layout-grid {
    @apply bg-gray-50 rounded-lg p-4;
}

.table-layout-grid .filament-tables-table {
    @apply grid gap-4;
}

.table-layout-grid .filament-tables-row {
    @apply bg-white rounded-lg shadow-sm p-4;
}
```

### 4. Test Unitario

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit\Enums;

use Modules\UI\Enums\TableLayoutEnum;
use PHPUnit\Framework\TestCase;

class TableLayoutEnumTest extends TestCase
{
    public function test_init_returns_list(): void
    {
        $this->assertEquals(TableLayoutEnum::LIST, TableLayoutEnum::init());
    }

    public function test_toggle_switches_layout(): void
    {
        $layout = TableLayoutEnum::LIST;
        $this->assertEquals(TableLayoutEnum::GRID, $layout->toggle());
        $this->assertEquals(TableLayoutEnum::LIST, $layout->toggle()->toggle());
    }

    public function test_get_label_returns_translated_string(): void
    {
        $listLabel = TableLayoutEnum::LIST->getLabel();
        $gridLabel = TableLayoutEnum::GRID->getLabel();

        $this->assertIsString($listLabel);
        $this->assertIsString($gridLabel);
        $this->assertNotEmpty($listLabel);
        $this->assertNotEmpty($gridLabel);
    }

    public function test_get_color_returns_valid_color(): void
    {
        $listColor = TableLayoutEnum::LIST->getColor();
        $gridColor = TableLayoutEnum::GRID->getColor();

        $this->assertIsString($listColor);
        $this->assertIsString($gridColor);
        $this->assertNotEmpty($listColor);
        $this->assertNotEmpty($gridColor);
    }

    public function test_get_icon_returns_valid_icon(): void
    {
        $listIcon = TableLayoutEnum::LIST->getIcon();
        $gridIcon = TableLayoutEnum::GRID->getIcon();

        $this->assertIsString($listIcon);
        $this->assertIsString($gridIcon);
        $this->assertNotEmpty($listIcon);
        $this->assertNotEmpty($gridIcon);
    }

    public function test_get_table_content_grid_returns_null_for_list(): void
    {
        $this->assertNull(TableLayoutEnum::LIST->getTableContentGrid());
    }

    public function test_get_table_content_grid_returns_array_for_grid(): void
    {
        $grid = TableLayoutEnum::GRID->getTableContentGrid();

        $this->assertIsArray($grid);
        $this->assertArrayHasKey('sm', $grid);
        $this->assertArrayHasKey('md', $grid);
        $this->assertArrayHasKey('lg', $grid);
        $this->assertArrayHasKey('xl', $grid);
        $this->assertArrayHasKey('2xl', $grid);
    }

    public function test_get_table_columns_returns_correct_columns(): void
    {
        $listColumns = ['name', 'email'];
        $gridColumns = ['stack'];

        $result = TableLayoutEnum::LIST->getTableColumns($listColumns, $gridColumns);
        $this->assertEquals($listColumns, $result);

        $result = TableLayoutEnum::GRID->getTableColumns($listColumns, $gridColumns);
        $this->assertEquals($gridColumns, $result);
    }

    public function test_is_grid_layout_returns_correct_boolean(): void
    {
        $this->assertTrue(TableLayoutEnum::GRID->isGridLayout());
        $this->assertFalse(TableLayoutEnum::LIST->isGridLayout());
    }

    public function test_is_list_layout_returns_correct_boolean(): void
    {
        $this->assertTrue(TableLayoutEnum::LIST->isListLayout());
        $this->assertFalse(TableLayoutEnum::GRID->isListLayout());
    }

    public function test_get_options_returns_all_options(): void
    {
        $options = TableLayoutEnum::getOptions();

        $this->assertIsArray($options);
        $this->assertArrayHasKey('list', $options);
        $this->assertArrayHasKey('grid', $options);
        $this->assertCount(2, $options);
    }

    public function test_get_container_classes_returns_valid_classes(): void
    {
        $listClasses = TableLayoutEnum::LIST->getContainerClasses();
        $gridClasses = TableLayoutEnum::GRID->getContainerClasses();

        $this->assertEquals('table-layout-list', $listClasses);
        $this->assertEquals('table-layout-grid', $gridClasses);
    }
}
```

## Vantaggi dell'Implementazione

### 1. Type Safety
- Enum garantisce valori validi
- Type hints espliciti
- Previene errori runtime

### 2. Responsive Design
- Grid configurabile per breakpoints
- CSS nativo senza JS aggiuntivo
- Performance ottimizzata

### 3. UX Consistency
- Icone e colori coerenti
- Traduzioni centralizzate
- Comportamento prevedibile

### 4. Maintainability
- Codice DRY e riutilizzabile
- Separazione responsabilità
- Testabilità migliorata

## Regole Critiche Implementate

### ❌ MAI usare ->label()
```php
// ERRORE - Non fare mai questo
TextColumn::make('name')->label('Nome')

// ✅ CORRETTO - Usa il sistema di traduzioni automatico
TextColumn::make('name')
```

### ✅ Sistema Traduzioni Automatico
- Il LangServiceProvider gestisce automaticamente le traduzioni
- Le chiavi vengono generate automaticamente dal nome del campo
- Struttura: `modulo::risorsa.fields.campo.label`

### ✅ Enum Translation Pattern
- **SEMPRE** usare `transClass()` negli enum per le traduzioni
- **MAI** usare `__()` o `trans()` direttamente negli enum
- **SEMPRE** struttura espansa nei file di traduzione
- **SEMPRE** `use TransTrait;` negli enum

## Collegamenti

- [Analisi TableLayoutEnum](raccolta-interfaccia-parte-f.md#table-layout-enum-analysis-65c23e2422)
- [Usage Guide](raccolta-interfaccia-parte-f.md#table-layout-enum-usage-77b78df1aa)
- [Translation Standards](../../../../docs/translation_standards.md)
- [Filament Best Practices](../../../../docs/filament_best_practices.md)
- [Enum Translation Pattern](../../../../docs/enum-translation-pattern.md)

# Esempio Implementazione TableLayoutEnum

## Data: [DATE]

## Scenario
Implementazione di una lista utenti con toggle tra layout lista e griglia utilizzando il `TableLayoutEnum`.

## Implementazione Completa

### 1. ListRecords Class

```php
<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Pages;

use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Support\Enums\FontWeight;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\Xot\Filament\Resources\XotBaseListRecords;

class ListUsers extends XotBaseListRecords
{
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        parent::mount();
        $this->layout = TableLayoutEnum::init();
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid())
            ->paginated([10, 25, 50])
            ->defaultSort('created_at', 'desc')
            ->searchable()
            ->filterable();
    }

    /**
     * Restituisce le colonne appropriate per il layout corrente
     */
    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            TextColumn::make('name')
                ->searchable()
                ->sortable(),
            TextColumn::make('email')
                ->searchable()
                ->sortable(),
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'danger',
                    default => 'gray',
                }),
        ];

        $gridColumns = [
            Stack::make([
                TextColumn::make('name')
                    ->weight(FontWeight::Bold)
                    ->searchable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime(),
            ]),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'danger',
                    default => 'gray',
                }),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }

    /**
     * Azioni header con toggle layout
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->icon($this->layout->getIcon())
                ->color($this->layout->getColor())
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                }),
            // Altre azioni...
        ];
    }

    /**
     * Azioni bulk per il layout corrente
     */
    protected function getBulkActions(): array
    {
        return [
            Tables\Actions\BulkAction::make('activate')
                ->icon('heroicon-o-check-circle')
                ->action(function ($records) {
                    // Logica attivazione
                })
                ->visible(fn () => $this->layout->isListLayout()),
            Tables\Actions\BulkAction::make('deactivate')
                ->icon('heroicon-o-x-circle')
                ->action(function ($records) {
                    // Logica disattivazione
                })
                ->visible(fn () => $this->layout->isListLayout()),
        ];
    }
}
```

### 2. Traduzioni Richieste

#### File: `Modules/User/lang/it/fields.php`
```php
<?php

declare(strict_types=1);

return [
    'name' => [
        'label' => 'Nome',
        'placeholder' => 'Inserisci nome',
        'tooltip' => 'Nome completo dell\'utente',
        'helper_text' => 'Nome e cognome dell\'utente',
    ],
    'email' => [
        'label' => 'Email',
        'placeholder' => 'Inserisci email',
        'tooltip' => 'Indirizzo email dell\'utente',
        'helper_text' => 'Email valida per le comunicazioni',
    ],
    'created_at' => [
        'label' => 'Data Creazione',
        'placeholder' => '',
        'tooltip' => 'Data di registrazione dell\'utente',
        'helper_text' => 'Data di creazione dell\'account',
    ],
    'status' => [
        'label' => 'Stato',
        'placeholder' => '',
        'tooltip' => 'Stato attuale dell\'utente',
        'helper_text' => 'Stato attivo o inattivo',
    ],
];
```

#### File: `Modules/User/lang/it/actions.php`
```php
<?php

declare(strict_types=1);

return [
    'activate' => [
        'label' => 'Attiva',
        'tooltip' => 'Attiva gli utenti selezionati',
        'helper_text' => 'Rendi attivi gli utenti selezionati',
    ],
    'deactivate' => [
        'label' => 'Disattiva',
        'tooltip' => 'Disattiva gli utenti selezionati',
        'helper_text' => 'Rendi inattivi gli utenti selezionati',
    ],
];
```

#### File: `Modules/UI/lang/it/table-layout.php` (aggiornato)
```php
<?php

declare(strict_types=1);

return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
        'helper_text' => 'Layout tradizionale con righe e colonne',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'success',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
        'helper_text' => 'Layout a griglia con card responsive',
    ],
    'toggle' => [
        'label' => 'Cambia Layout',
        'tooltip' => 'Alterna tra visualizzazione lista e griglia',
        'helper_text' => 'Cambia il tipo di visualizzazione',
    ],
];
```

### 3. CSS Personalizzato (Opzionale)

```css
/* File: Modules/UI/resources/css/table-layout.css */
.table-layout-list {
    @apply bg-white rounded-lg shadow-sm;
}

.table-layout-grid {
    @apply bg-gray-50 rounded-lg p-4;
}

.table-layout-grid .filament-tables-table {
    @apply grid gap-4;
}

.table-layout-grid .filament-tables-row {
    @apply bg-white rounded-lg shadow-sm p-4;
}
```

### 4. Test Unitario

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit\Enums;

use Modules\UI\Enums\TableLayoutEnum;
use PHPUnit\Framework\TestCase;

class TableLayoutEnumTest extends TestCase
{
    public function test_init_returns_list(): void
    {
        $this->assertEquals(TableLayoutEnum::LIST, TableLayoutEnum::init());
    }

    public function test_toggle_switches_layout(): void
    {
        $layout = TableLayoutEnum::LIST;
        $this->assertEquals(TableLayoutEnum::GRID, $layout->toggle());
        $this->assertEquals(TableLayoutEnum::LIST, $layout->toggle()->toggle());
    }

    public function test_get_label_returns_translated_string(): void
    {
        $listLabel = TableLayoutEnum::LIST->getLabel();
        $gridLabel = TableLayoutEnum::GRID->getLabel();

        $this->assertIsString($listLabel);
        $this->assertIsString($gridLabel);
        $this->assertNotEmpty($listLabel);
        $this->assertNotEmpty($gridLabel);
    }

    public function test_get_color_returns_valid_color(): void
    {
        $listColor = TableLayoutEnum::LIST->getColor();
        $gridColor = TableLayoutEnum::GRID->getColor();

        $this->assertIsString($listColor);
        $this->assertIsString($gridColor);
        $this->assertNotEmpty($listColor);
        $this->assertNotEmpty($gridColor);
    }

    public function test_get_icon_returns_valid_icon(): void
    {
        $listIcon = TableLayoutEnum::LIST->getIcon();
        $gridIcon = TableLayoutEnum::GRID->getIcon();

        $this->assertIsString($listIcon);
        $this->assertIsString($gridIcon);
        $this->assertNotEmpty($listIcon);
        $this->assertNotEmpty($gridIcon);
    }

    public function test_get_table_content_grid_returns_null_for_list(): void
    {
        $this->assertNull(TableLayoutEnum::LIST->getTableContentGrid());
    }

    public function test_get_table_content_grid_returns_array_for_grid(): void
    {
        $grid = TableLayoutEnum::GRID->getTableContentGrid();

        $this->assertIsArray($grid);
        $this->assertArrayHasKey('sm', $grid);
        $this->assertArrayHasKey('md', $grid);
        $this->assertArrayHasKey('lg', $grid);
        $this->assertArrayHasKey('xl', $grid);
        $this->assertArrayHasKey('2xl', $grid);
    }

    public function test_get_table_columns_returns_correct_columns(): void
    {
        $listColumns = ['name', 'email'];
        $gridColumns = ['stack'];

        $result = TableLayoutEnum::LIST->getTableColumns($listColumns, $gridColumns);
        $this->assertEquals($listColumns, $result);

        $result = TableLayoutEnum::GRID->getTableColumns($listColumns, $gridColumns);
        $this->assertEquals($gridColumns, $result);
    }

    public function test_is_grid_layout_returns_correct_boolean(): void
    {
        $this->assertTrue(TableLayoutEnum::GRID->isGridLayout());
        $this->assertFalse(TableLayoutEnum::LIST->isGridLayout());
    }

    public function test_is_list_layout_returns_correct_boolean(): void
    {
        $this->assertTrue(TableLayoutEnum::LIST->isListLayout());
        $this->assertFalse(TableLayoutEnum::GRID->isListLayout());
    }

    public function test_get_options_returns_all_options(): void
    {
        $options = TableLayoutEnum::getOptions();

        $this->assertIsArray($options);
        $this->assertArrayHasKey('list', $options);
        $this->assertArrayHasKey('grid', $options);
        $this->assertCount(2, $options);
    }

    public function test_get_container_classes_returns_valid_classes(): void
    {
        $listClasses = TableLayoutEnum::LIST->getContainerClasses();
        $gridClasses = TableLayoutEnum::GRID->getContainerClasses();

        $this->assertEquals('table-layout-list', $listClasses);
        $this->assertEquals('table-layout-grid', $gridClasses);
    }
}
```

## Vantaggi dell'Implementazione

### 1. Type Safety
- Enum garantisce valori validi
- Type hints espliciti
- Previene errori runtime

### 2. Responsive Design
- Grid configurabile per breakpoints
- CSS nativo senza JS aggiuntivo
- Performance ottimizzata

### 3. UX Consistency
- Icone e colori coerenti
- Traduzioni centralizzate
- Comportamento prevedibile

### 4. Maintainability
- Codice DRY e riutilizzabile
- Separazione responsabilità
- Testabilità migliorata

## Regole Critiche Implementate

### ❌ MAI usare ->label()
```php
// ERRORE - Non fare mai questo
TextColumn::make('name')->label('Nome')

// ✅ CORRETTO - Usa il sistema di traduzioni automatico
TextColumn::make('name')
```

### ✅ Sistema Traduzioni Automatico
- Il LangServiceProvider gestisce automaticamente le traduzioni
- Le chiavi vengono generate automaticamente dal nome del campo
- Struttura: `modulo::risorsa.fields.campo.label`

### ✅ Enum Translation Pattern
- **SEMPRE** usare `transClass()` negli enum per le traduzioni
- **MAI** usare `__()` o `trans()` direttamente negli enum
- **SEMPRE** struttura espansa nei file di traduzione
- **SEMPRE** `use TransTrait;` negli enum

## Collegamenti

- [Analisi TableLayoutEnum](raccolta-interfaccia-parte-f.md#table-layout-enum-analysis-65c23e2422)
- [Usage Guide](raccolta-interfaccia-parte-f.md#table-layout-enum-usage-77b78df1aa)
- [Translation Standards](../../../../docs/translation_standards.md)
- [Filament Best Practices](../../../../docs/filament_best_practices.md)
- [Enum Translation Pattern](../../../../docs/enum-translation-pattern.md)


<a id="table-layout-enum-usage-77b78df1aa"></a>

## table layout enum usage

Fonte `table-layout-enum-usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "table layout enum usage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "table layout enum usage"
issues: []
discussions: []
status: draft
~~~

</details>

# TableLayoutEnum Usage Guide

## Nuovo Approccio (Corretto)

Dopo la correzione del problema di visibilità, il metodo `getTableColumns()` ora richiede parametri espliciti invece di usare debug_backtrace.

### Esempio di uso nelle classi ListRecords:

```php
use Modules\UI\Enums\TableLayoutEnum;
## Overview

The `TableLayoutEnum` provides standardized layout options for Filament tables and data grids, allowing users to toggle between list and grid views with appropriate styling and column configurations.

## Features

- **Type Safety**: Complete PHPDoc documentation and explicit parameter types
- **Translation Support**: Multilingual labels via TransTrait and transClass()
- **Responsive Design**: Enhanced grid configuration with multiple breakpoints
- **Clean API**: No more debug_backtrace, explicit parameter passing
- **Framework Compliance**: Uses TransTrait for all translation methods
- **Extensible**: Additional utility methods for layout management

## CRITICAL RULE: TransTrait Usage

**ALWAYS use TransTrait and transClass() for enum translations, NEVER implement match() manually**

### Correct Implementation

```php
use Modules\Xot\Filament\Traits\TransTrait;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case LIST = 'list';
    case GRID = 'grid';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value.'.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }
}
```

### Why TransTrait is Required

1. **DRY Principle**: Eliminates code duplication
2. **Framework Consistency**: Uniform approach across all enums
3. **Automatic Fallbacks**: Built-in translation fallback mechanisms
4. **Performance**: Optimized translation caching
5. **Maintainability**: Centralized translation logic

## New Approach (Implemented)

After resolving Git conflicts and removing the deprecated debug_backtrace approach, the `getTableColumns()` method now requires explicit parameters for better type safety and testability.

### Example Usage in ListRecords Classes

```php
use Modules\UI\Enums\TableLayoutEnum;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Support\Enums\FontWeight;

class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        $this->layout = TableLayoutEnum::LIST;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid());
    }

    /**
     * Restituisce le colonne appropriate per il layout corrente
            ->contentGrid($this->layout->getTableContentGrid())
            ->extraAttributes([
                'class' => $this->layout->getContainerClasses(),
            ]);
    }

    /**
     * Get appropriate columns for current layout.
     */
    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            Tables\Columns\TextColumn::make('name'),
            Tables\Columns\TextColumn::make('email'),
            Tables\Columns\TextColumn::make('created_at'),
        ];

        $gridColumns = [
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('name')
                    ->weight(FontWeight::Bold),
                Tables\Columns\TextColumn::make('email'),
            ]),
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('email')
                ->searchable(),
            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ];

        $gridColumns = [
            Stack::make([
                Tables\Columns\TextColumn::make('name')
                    ->weight(FontWeight::Bold)
                    ->size('lg'),
                Tables\Columns\TextColumn::make('email')
                    ->color('gray'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->size('sm'),
            ])->space(2),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }

    /**
     * Layout toggle action.
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                    $this->resetTable();
                }),
        ];
    }
}
```

### Vantaggi del nuovo approccio:

1. **Type Safety**: Non usa più reflection o debug_backtrace
2. **Chiarezza**: Esplicito su quali colonne usare per ogni layout
3. **Testabilità**: Più facile da testare senza dipendenze nascoste
4. **Performance**: Nessun overhead di debug_backtrace

### Breaking Change:

Il metodo `getTableColumns()` ora richiede due parametri:
- `$listColumns`: Array delle colonne per layout lista
- `$gridColumns`: Array delle colonne per layout griglia
### Advantages of the New Approach

1. **Type Safety**: No longer uses reflection or debug_backtrace
2. **Clarity**: Explicit about which columns to use for each layout
3. **Testability**: Easier to test without hidden dependencies
4. **Performance**: No debug_backtrace overhead
5. **Documentation**: Complete PHPDoc and translations
6. **Maintainability**: Clean, well-structured code

### Breaking Change

The `getTableColumns()` method now requires two parameters:

- `$listColumns`: Array of columns for list layout
- `$gridColumns`: Array of columns for grid layout

### New Features Added

1. **Complete PHPDoc**: All methods now have comprehensive documentation
2. **Translation Support**: Labels are now translatable via `ui::table-layout.*`
3. **Additional Methods**: `isListLayout()`, `getOptions()`, `getContainerClasses()`
4. **Improved Grid Configuration**: Enhanced responsive breakpoints
5. **Better Color Scheme**: Distinct colors for list (primary) and grid (secondary)

## Translation Files

The enum now supports multilingual labels through translation files:

- `Modules/UI/lang/it/table-layout.php` (Italian)
- `Modules/UI/lang/en/table-layout.php` (English)
- `Modules/UI/lang/de/table-layout.php` (German)

### Translation Structure

```php
return [
    'list' => [
        'label' => 'List',
        'description' => 'Traditional table row display',
        'tooltip' => 'Show data in table rows',
    ],
    'grid' => [
        'label' => 'Grid',
        'description' => 'Responsive grid card display',
        'tooltip' => 'Show data in grid format with cards',
    ],
    'toggle' => [
        'label' => 'Toggle Layout',
        'tooltip' => 'Switch between list and grid view',
    ],
];
```

## API Reference

### Methods

- `init()`: Returns the default layout (LIST)
- `getLabel()`: Returns translated label for the layout
- `getColor()`: Returns color identifier (primary/secondary)
- `getIcon()`: Returns Heroicon identifier
- `toggle()`: Switches between LIST and GRID
- `isGridLayout()`: Checks if current layout is GRID
- `isListLayout()`: Checks if current layout is LIST
- `getTableContentGrid()`: Returns responsive grid configuration
- `getTableColumns()`: Returns appropriate columns for layout
- `getOptions()`: Returns all layout options as array
- `getContainerClasses()`: Returns CSS classes for styling

### Grid Configuration

The responsive grid configuration includes:

```php
[
    'sm' => 1,   // 1 column on small screens
    'md' => 2,   // 2 columns on medium screens
    'lg' => 3,   // 3 columns on large screens
    'xl' => 4,   // 4 columns on extra large screens
    '2xl' => 5,  // 5 columns on 2xl screens
]
```

## Migration Guide

### From Old Approach

```php
// OLD (deprecated)
$columns = $this->layout->getTableColumns();

// NEW (required)
$columns = $this->layout->getTableColumns($listColumns, $gridColumns);
```

### Update Your ListRecords Classes

1. Define separate column arrays for list and grid layouts
2. Pass both arrays to `getTableColumns()`
3. Use `getContainerClasses()` for styling
4. Implement proper toggle actions with new methods

## Related Documentation

- [UI Module Architecture](raccolta-architettura.md#architecture-rules-4501b5ba69)
- [Filament Components Guide](raccolta-interfaccia-parte-b.md#components-000ec40866)
- [Translation Standards](translations.md)
- [Table Components](raccolta-interfaccia-parte-f.md#table-components-dd2c170c40)
- [HasXotTable Trait](../../xot/docs/has-xot-table.md)
- [Root Documentation: UI Components](../../../../docs/components/ui-components.md)
# TableLayoutEnum Usage Guide

## Nuovo Approccio (Corretto)

Dopo la correzione del problema di visibilità, il metodo `getTableColumns()` ora richiede parametri espliciti invece di usare debug_backtrace.

### Esempio di uso nelle classi ListRecords:

```php
use Modules\UI\Enums\TableLayoutEnum;

class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        $this->layout = TableLayoutEnum::LIST;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid());
    }

    /**
     * Restituisce le colonne appropriate per il layout corrente
     */
    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            Tables\Columns\TextColumn::make('name'),
            Tables\Columns\TextColumn::make('email'),
            Tables\Columns\TextColumn::make('created_at'),
        ];

        $gridColumns = [
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('name')
                    ->weight(FontWeight::Bold),
                Tables\Columns\TextColumn::make('email'),
            ]),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }

    /**
     * Toggle del layout tramite action
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->icon($this->layout->getIcon())
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                }),
        ];
    }
}
```

### Vantaggi del nuovo approccio:

1. **Type Safety**: Non usa più reflection o debug_backtrace
2. **Chiarezza**: Esplicito su quali colonne usare per ogni layout
3. **Testabilità**: Più facile da testare senza dipendenze nascoste
4. **Performance**: Nessun overhead di debug_backtrace

### Breaking Change:

Il metodo `getTableColumns()` ora richiede due parametri:
- `$listColumns`: Array delle colonne per layout lista
- `$gridColumns`: Array delle colonne per layout griglia


<a id="table-layout-toggle-904550e993"></a>

## Toggle griglia/lista delle tabelle, come funziona

Fonte `table-layout-toggle.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Toggle griglia/lista delle tabelle, come funziona
type: concept
module: UI
status: active
updated: 2026-10-28
repository: "https://github.com/provtv/base_ptv_fila5_mono"
github_issue: "https://github.com/provtv/base_ptv_fila5_mono/issues"
github_discussion: "https://github.com/provtv/base_ptv_fila5_mono/discussions"
qmd: "table layout toggle griglia lista grid mobile TableLayoutToggleTableAction HasXotTable sessione"
related:
  - ../../Xot/docs/stories/list-header-buttons-and-grid-toggle.story.md
  - ./bugfix-table-layout-action.md
~~~

</details>

# Toggle griglia/lista delle tabelle, come funziona

## Perche' esiste

La vista a griglia (card impilate, `contentGrid` 1 colonna su `sm`) serve a usare le liste dal
cellulare: una tabella con 7 colonne su 360 px costringe allo scroll orizzontale. Il bottone e'
nell'header della tabella, grigio (cambia la vista, non i dati), solo icona con etichetta per
screen reader e tooltip che dice dove porta ("Griglia" / "Lista").

## Flusso

1. Preferenza in sessione: chiave `table_layout_default` (`TableLayoutTrait`). Una sola per
   utente: chi sceglie la griglia sul telefono la ritrova su tutte le liste.
2. Costruzione tabella: `HasXotTable::table()`.
   - Componenti Livewire con `HasTableLayoutPage` (widget, relation manager): `$layoutView`
     letto in `bootHasXotTable()`.
   - `*Table` class delle Resource (es. `SchedasTable`): **non** sono componenti Livewire, quindi
     `table()` legge la sessione direttamente. Prima di 2026-10-28 restavano sempre in lista.
3. Clic: `TableLayoutToggleTableAction::toggleLayout()` salva il nuovo layout, aggiorna
   `layoutView` se il componente lo ha (`applyLayoutView()`), poi ricostruisce la tabella con
   `bootedInteractsWithTable()`.

## Errori da non ripetere

| Errore | Effetto |
|--------|---------|
| Uscire se la pagina non usa `HasTableLayoutPage` | Le list page non lo usano: il toggle non faceva nulla. |
| `resetTable()` per ridisegnare | In Filament 5 azzera anche i filtri: passando a griglia si perdeva l'anno. |
| `HasTableLayoutPage::readLayoutFrom()` chiamato staticamente sul trait | Deprecato da PHP 8.1, warning a runtime in 8.4. Usare l'istanza. |
| Verificare il toggle solo su un widget | Il caso principale sono le list page con `*Table` class. |

## Test

`Modules/Progressioni/tests/Feature/Filament/SchedaListLayoutToggleTest.php` (lista schede:
griglia attiva dopo il toggle, filtri invariati).


<a id="table-components-916893cce9"></a>

## table components

Fonte `table_components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "table components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "table components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Table

## Introduzione
I componenti table forniscono una gestione efficiente e personalizzabile dei dati tabulari, con funzionalità avanzate di ordinamento, filtro e paginazione.

## Componenti Disponibili

### DataTable
```blade
<x-ui::datatable
    :columns="[
        ['name' => 'id', 'label' => 'ID', 'sortable' => true],
        ['name' => 'name', 'label' => 'Nome', 'sortable' => true],
        ['name' => 'email', 'label' => 'Email', 'sortable' => true],
        ['name' => 'created_at', 'label' => 'Data Creazione', 'sortable' => true],
    ]"
    :data="$users"
    :per-page="10"
    :searchable="true"
    :sortable="true"
    :filterable="true"
    :exportable="true"
/>
```

### StatusBadge
```blade
<x-ui::status-badge
    :status="$user->status"
    :options="[
        'active' => ['label' => 'Attivo', 'color' => 'success'],
        'inactive' => ['label' => 'Inattivo', 'color' => 'danger'],
        'pending' => ['label' => 'In attesa', 'color' => 'warning'],
    ]"
/>
```

### ActionButtons
```blade
<x-ui::action-buttons
    :actions="[
        [
            'type' => 'view',
            'url' => route('users.show', $user),
            'icon' => 'eye',
            'label' => 'Visualizza'
        ],
        [
            'type' => 'edit',
            'url' => route('users.edit', $user),
            'icon' => 'pencil',
            'label' => 'Modifica'
        ],
        [
            'type' => 'delete',
            'url' => route('users.destroy', $user),
            'icon' => 'trash',
            'label' => 'Elimina',
            'confirm' => true
        ]
    ]"
/>
```

## Funzionalità

### Ordinamento
- Multi-colonna
- Direzione (asc/desc)
- Personalizzazione
- Cache risultati

### Filtri
- Testo libero
- Select multipli
- Date range
- Custom filters

### Paginazione
- Server-side
- Client-side
- Personalizzazione
- Cache pagine

## Integrazione

### Livewire
```php
use Livewire\Component;

class UserTable extends Component
{
    public $sortField = 'name';
    public $sortDirection = 'asc';
    public $search = '';
    public $perPage = 10;

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.user-table', compact('users'));
    }
}
```

## Best Practices

### Utilizzo
- Ottimizzazione query
- Cache risultati
- Lazy loading
- Responsive design

### Performance
- Indici database
- Query ottimizzate
- Cache paginazione
- Lazy loading colonne

## Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Componenti Form](raccolta-interfaccia-parte-e.md#form-components-0f18395d3d)
- [Componenti Chart](raccolta-interfaccia.md#chart-components-7684c5059c)
- [Componenti Layout](raccolta-interfaccia-parte-e.md#layout-components-98dc05305c)
- [Documentazione Frontend](../Cms/docs/frontend-architecture.md)


<a id="table-layout-enum-analysis-65c23e2422"></a>

## table layout enum analysis

Fonte `table_layout_enum_analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "table layout enum analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "table layout enum analysis"
issues: []
discussions: []
status: draft
~~~

</details>

# Analisi Completa TableLayoutEnum

## Data: 2025-01-06

## Panoramica

Il `TableLayoutEnum` è un enum PHP che gestisce i layout delle tabelle nei componenti Filament UI. Fornisce un sistema standardizzato per alternare tra visualizzazioni a lista e griglia con configurazioni responsive appropriate.

## Scopo e Funzionalità

### Obiettivo Principale
- **Gestione Layout**: Alternare tra layout lista e griglia
- **Responsive Design**: Configurazioni grid per diverse dimensioni schermo
- **Type Safety**: Implementazione con interfacce Filament per colori, icone e label
- **UX Consistency**: Esperienza utente coerente attraverso l'applicazione

### Caso d'Uso
```php
// Esempio di utilizzo in ListRecords
class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid());
    }
}
```

## Analisi Tecnica

### Interfacce Implementate
- `HasColor`: Fornisce colori per UI components
- `HasIcon`: Fornisce icone Heroicon
- `HasLabel`: Fornisce label tradotte

### Metodi Principali

#### 1. `init()` - Layout di Default
```php
public static function init(): self
{
    return self::LIST;
}
```
- **Scopo**: Fornisce layout predefinito
- **Valore**: `LIST` (layout tradizionale)

#### 2. `getLabel()` - Traduzioni
```php
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```
- **Scopo**: Label tradotte per UI
- **Dipendenze**: File traduzioni `ui::table-layout.*`

#### 3. `getColor()` - Colori UI
```php
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```
- **Scopo**: Colori per componenti UI
- **Valori**: `primary` per lista, `secondary` per griglia

#### 4. `getIcon()` - Icone Heroicon
```php
public function getIcon(): string
{
    return match ($this) {
        self::LIST => 'heroicon-o-list-bullet',
        self::GRID => 'heroicon-o-squares-2x2',
    };
}
```
- **Scopo**: Icone per toggle buttons
- **Icone**: Lista e griglia con Heroicon

#### 5. `toggle()` - Alternanza Layout
```php
public function toggle(): self
{
    return match ($this) {
        self::LIST => self::GRID,
        self::GRID => self::LIST,
    };
}
```
- **Scopo**: Alternare tra layout
- **Pattern**: Bidirezionale LIST ↔ GRID

#### 6. `getTableContentGrid()` - Configurazione Responsive
```php
public function getTableContentGrid(): ?array
{
    return $this->isGridLayout()
        ? [
            'sm' => 1,
            'md' => 2,
            'lg' => 3,
            'xl' => 4,
            '2xl' => 5,
        ]
        : null;
}
```
- **Scopo**: Grid responsive per layout griglia
- **Breakpoints**: sm, md, lg, xl, 2xl
- **Colonne**: 1-5 colonne in base alla dimensione

#### 7. `getTableColumns()` - Colonne Dinamiche
```php
public function getTableColumns(array $listColumns, array $gridColumns): array
{
    return $this->isGridLayout() ? $gridColumns : $listColumns;
}
```
- **Scopo**: Selezionare colonne appropriate per layout
- **Parametri**: Array espliciti per type safety
- **Approccio**: Esplicito invece di debug_backtrace

## Architettura e Design Patterns

### 1. Enum Pattern
- **Vantaggi**: Type safety, immutabilità, centralizzazione
- **Uso**: Gestione stati layout con valori predefiniti

### 2. Strategy Pattern
- **Implementazione**: Metodi che cambiano comportamento in base al layout
- **Esempio**: `getTableColumns()` con strategie diverse per lista/griglia

### 3. Factory Pattern
- **Implementazione**: `getOptions()` crea array di opzioni
- **Uso**: Popolamento dropdown e select

### 4. Interface Segregation
- **Interfacce**: `HasColor`, `HasIcon`, `HasLabel`
- **Vantaggio**: Implementazione selettiva delle funzionalità

## Dipendenze e Integrazione

### Traduzioni Richieste
```php
// File: Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
    ],
];
```

### Integrazione Filament
- **Table Components**: Integrazione con `Filament\Tables`
- **Content Grid**: Supporto per `contentGrid()` method
- **Responsive Design**: Breakpoints Tailwind CSS

## Best Practices Implementate

### 1. Type Safety
- `declare(strict_types=1);`
- Type hints espliciti
- Return types specifici

### 2. PHPDoc Completo
- Documentazione per ogni metodo
- Esempi di utilizzo
- Collegamenti a documentazione correlata

### 3. Naming Conventions
- Metodi descrittivi (`isGridLayout()`, `isListLayout()`)
- Costanti chiare (`LIST`, `GRID`)
- Nomi file in minuscolo

### 4. Error Handling
- Match expressions per gestione sicura
- Valori di default appropriati
- Null safety per grid configuration

## Esempi di Utilizzo

### 1. ListRecords Implementation
```php
class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        $this->layout = TableLayoutEnum::init();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->icon($this->layout->getIcon())
                ->color($this->layout->getColor())
                ->label($this->layout->getLabel())
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                }),
        ];
    }
}
```

### 2. Table Configuration
```php
public function table(Table $table): Table
{
    return $table
        ->columns($this->getColumnsForLayout())
        ->contentGrid($this->layout->getTableContentGrid())
        ->paginated([10, 25, 50])
        ->defaultSort('created_at', 'desc');
}
```

### 3. Column Selection
```php
protected function getColumnsForLayout(): array
{
    $listColumns = [
        Tables\Columns\TextColumn::make('name')->sortable(),
        Tables\Columns\TextColumn::make('email')->searchable(),
        Tables\Columns\TextColumn::make('created_at')->dateTime(),
    ];

    $gridColumns = [
        Tables\Columns\Layout\Stack::make([
            Tables\Columns\TextColumn::make('name')->weight(FontWeight::Bold),
            Tables\Columns\TextColumn::make('email'),
        ]),
    ];

    return $this->layout->getTableColumns($listColumns, $gridColumns);
}
```

## Considerazioni di Performance

### 1. Memory Usage
- **Enum**: Valori immutabili, memoria efficiente
- **Match**: Più veloce di switch per enum

### 2. CPU Usage
- **Match Expressions**: Ottimizzate dal compilatore PHP
- **Method Calls**: Minimi overhead

### 3. Network Impact
- **Responsive Grid**: CSS nativo, nessun JS aggiuntivo
- **Icon Loading**: Heroicon già caricato

## Sicurezza e Validazione

### 1. Input Validation
- **Enum Values**: Solo valori predefiniti validi
- **Type Safety**: Previene errori runtime

### 2. XSS Prevention
- **Label Translation**: Escape automatico da Laravel
- **Icon Names**: Stringhe sicure, non user input

### 3. CSRF Protection
- **Toggle Actions**: Protezione CSRF di Filament
- **Form Submissions**: Token automatici

## Testing Strategy

### 1. Unit Tests
```php
class TableLayoutEnumTest extends TestCase
{
    public function test_init_returns_list(): void
    {
        $this->assertEquals(TableLayoutEnum::LIST, TableLayoutEnum::init());
    }

    public function test_toggle_switches_layout(): void
    {
        $layout = TableLayoutEnum::LIST;
        $this->assertEquals(TableLayoutEnum::GRID, $layout->toggle());
        $this->assertEquals(TableLayoutEnum::LIST, $layout->toggle()->toggle());
    }
}
```

### 2. Integration Tests
- Test con componenti Filament reali
- Verifica responsive behavior
- Test traduzioni

## Roadmap e Miglioramenti

### 1. Short Term
- [ ] Implementare traduzioni mancanti
- [ ] Aggiungere test unitari completi
- [ ] Documentare esempi avanzati

### 2. Medium Term
- [ ] Supporto per layout personalizzati
- [ ] Animazioni di transizione
- [ ] Persistenza preferenze utente

### 3. Long Term
- [ ] Layout masonry
- [ ] Layout timeline
- [ ] Layout calendar

## Collegamenti

- [Usage Guide](raccolta-interfaccia-parte-f.md#table-layout-enum-usage-77b78df1aa)
- [Conflict Resolution](raccolta-interfaccia-parte-b.md#conflict-resolution-tablelayoutenum-8262cdff16)
- [Translation Standards](../../../docs/translation_standards.md)
- [Filament Best Practices](../../../docs/filament_best_practices.md)

*Ultimo aggiornamento: 2025-01-06*


<a id="table-layout-enum-implementation-example-3c22a24ed1"></a>

## table layout enum implementation example

Fonte `table_layout_enum_implementation_example.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "table layout enum implementation example"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "table layout enum implementation example"
issues: []
discussions: []
status: draft
~~~

</details>

# Esempio Implementazione TableLayoutEnum

## Data: 2025-01-27

## Scenario
Implementazione di una lista utenti con toggle tra layout lista e griglia utilizzando il `TableLayoutEnum`.

## Implementazione Completa

### 1. ListRecords Class

```php
<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Pages;

use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Support\Enums\FontWeight;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\Xot\Filament\Resources\XotBaseListRecords;

class ListUsers extends XotBaseListRecords
{
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        parent::mount();
        $this->layout = TableLayoutEnum::init();
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid())
            ->paginated([10, 25, 50])
            ->defaultSort('created_at', 'desc')
            ->searchable()
            ->filterable();
    }

    /**
     * Restituisce le colonne appropriate per il layout corrente
     */
    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            TextColumn::make('name')
                ->searchable()
                ->sortable(),
            TextColumn::make('email')
                ->searchable()
                ->sortable(),
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'danger',
                    default => 'gray',
                }),
        ];

        $gridColumns = [
            Stack::make([
                TextColumn::make('name')
                    ->weight(FontWeight::Bold)
                    ->searchable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime(),
            ]),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'danger',
                    default => 'gray',
                }),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }

    /**
     * Azioni header con toggle layout
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->icon($this->layout->getIcon())
                ->color($this->layout->getColor())
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                }),
            // Altre azioni...
        ];
    }

    /**
     * Azioni bulk per il layout corrente
     */
    protected function getBulkActions(): array
    {
        return [
            Tables\Actions\BulkAction::make('activate')
                ->icon('heroicon-o-check-circle')
                ->action(function ($records) {
                    // Logica attivazione
                })
                ->visible(fn () => $this->layout->isListLayout()),
            Tables\Actions\BulkAction::make('deactivate')
                ->icon('heroicon-o-x-circle')
                ->action(function ($records) {
                    // Logica disattivazione
                })
                ->visible(fn () => $this->layout->isListLayout()),
        ];
    }
}
```

### 2. Traduzioni Richieste

#### File: `Modules/User/lang/it/fields.php`
```php
<?php

declare(strict_types=1);

return [
    'name' => [
        'label' => 'Nome',
        'placeholder' => 'Inserisci nome',
        'tooltip' => 'Nome completo dell\'utente',
        'helper_text' => 'Nome e cognome dell\'utente',
    ],
    'email' => [
        'label' => 'Email',
        'placeholder' => 'Inserisci email',
        'tooltip' => 'Indirizzo email dell\'utente',
        'helper_text' => 'Email valida per le comunicazioni',
    ],
    'created_at' => [
        'label' => 'Data Creazione',
        'placeholder' => '',
        'tooltip' => 'Data di registrazione dell\'utente',
        'helper_text' => 'Data di creazione dell\'account',
    ],
    'status' => [
        'label' => 'Stato',
        'placeholder' => '',
        'tooltip' => 'Stato attuale dell\'utente',
        'helper_text' => 'Stato attivo o inattivo',
    ],
];
```

#### File: `Modules/User/lang/it/actions.php`
```php
<?php

declare(strict_types=1);

return [
    'activate' => [
        'label' => 'Attiva',
        'tooltip' => 'Attiva gli utenti selezionati',
        'helper_text' => 'Rendi attivi gli utenti selezionati',
    ],
    'deactivate' => [
        'label' => 'Disattiva',
        'tooltip' => 'Disattiva gli utenti selezionati',
        'helper_text' => 'Rendi inattivi gli utenti selezionati',
    ],
];
```

#### File: `Modules/UI/lang/it/table-layout.php` (aggiornato)
```php
<?php

declare(strict_types=1);

return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
        'helper_text' => 'Layout tradizionale con righe e colonne',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'success',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
        'helper_text' => 'Layout a griglia con card responsive',
    ],
    'toggle' => [
        'label' => 'Cambia Layout',
        'tooltip' => 'Alterna tra visualizzazione lista e griglia',
        'helper_text' => 'Cambia il tipo di visualizzazione',
    ],
];
```

### 3. CSS Personalizzato (Opzionale)

```css
/* File: Modules/UI/resources/css/table-layout.css */
.table-layout-list {
    @apply bg-white rounded-lg shadow-sm;
}

.table-layout-grid {
    @apply bg-gray-50 rounded-lg p-4;
}

.table-layout-grid .filament-tables-table {
    @apply grid gap-4;
}

.table-layout-grid .filament-tables-row {
    @apply bg-white rounded-lg shadow-sm p-4;
}
```

### 4. Test Unitario

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit\Enums;

use Modules\UI\Enums\TableLayoutEnum;
use PHPUnit\Framework\TestCase;

class TableLayoutEnumTest extends TestCase
{
    public function test_init_returns_list(): void
    {
        $this->assertEquals(TableLayoutEnum::LIST, TableLayoutEnum::init());
    }

    public function test_toggle_switches_layout(): void
    {
        $layout = TableLayoutEnum::LIST;
        $this->assertEquals(TableLayoutEnum::GRID, $layout->toggle());
        $this->assertEquals(TableLayoutEnum::LIST, $layout->toggle()->toggle());
    }

    public function test_get_label_returns_translated_string(): void
    {
        $listLabel = TableLayoutEnum::LIST->getLabel();
        $gridLabel = TableLayoutEnum::GRID->getLabel();

        $this->assertIsString($listLabel);
        $this->assertIsString($gridLabel);
        $this->assertNotEmpty($listLabel);
        $this->assertNotEmpty($gridLabel);
    }

    public function test_get_color_returns_valid_color(): void
    {
        $listColor = TableLayoutEnum::LIST->getColor();
        $gridColor = TableLayoutEnum::GRID->getColor();

        $this->assertIsString($listColor);
        $this->assertIsString($gridColor);
        $this->assertNotEmpty($listColor);
        $this->assertNotEmpty($gridColor);
    }

    public function test_get_icon_returns_valid_icon(): void
    {
        $listIcon = TableLayoutEnum::LIST->getIcon();
        $gridIcon = TableLayoutEnum::GRID->getIcon();

        $this->assertIsString($listIcon);
        $this->assertIsString($gridIcon);
        $this->assertNotEmpty($listIcon);
        $this->assertNotEmpty($gridIcon);
    }

    public function test_get_table_content_grid_returns_null_for_list(): void
    {
        $this->assertNull(TableLayoutEnum::LIST->getTableContentGrid());
    }

    public function test_get_table_content_grid_returns_array_for_grid(): void
    {
        $grid = TableLayoutEnum::GRID->getTableContentGrid();

        $this->assertIsArray($grid);
        $this->assertArrayHasKey('sm', $grid);
        $this->assertArrayHasKey('md', $grid);
        $this->assertArrayHasKey('lg', $grid);
        $this->assertArrayHasKey('xl', $grid);
        $this->assertArrayHasKey('2xl', $grid);
    }

    public function test_get_table_columns_returns_correct_columns(): void
    {
        $listColumns = ['name', 'email'];
        $gridColumns = ['stack'];

        $result = TableLayoutEnum::LIST->getTableColumns($listColumns, $gridColumns);
        $this->assertEquals($listColumns, $result);

        $result = TableLayoutEnum::GRID->getTableColumns($listColumns, $gridColumns);
        $this->assertEquals($gridColumns, $result);
    }

    public function test_is_grid_layout_returns_correct_boolean(): void
    {
        $this->assertTrue(TableLayoutEnum::GRID->isGridLayout());
        $this->assertFalse(TableLayoutEnum::LIST->isGridLayout());
    }

    public function test_is_list_layout_returns_correct_boolean(): void
    {
        $this->assertTrue(TableLayoutEnum::LIST->isListLayout());
        $this->assertFalse(TableLayoutEnum::GRID->isListLayout());
    }

    public function test_get_options_returns_all_options(): void
    {
        $options = TableLayoutEnum::getOptions();

        $this->assertIsArray($options);
        $this->assertArrayHasKey('list', $options);
        $this->assertArrayHasKey('grid', $options);
        $this->assertCount(2, $options);
    }

    public function test_get_container_classes_returns_valid_classes(): void
    {
        $listClasses = TableLayoutEnum::LIST->getContainerClasses();
        $gridClasses = TableLayoutEnum::GRID->getContainerClasses();

        $this->assertEquals('table-layout-list', $listClasses);
        $this->assertEquals('table-layout-grid', $gridClasses);
    }
}
```

## Vantaggi dell'Implementazione

### 1. Type Safety
- Enum garantisce valori validi
- Type hints espliciti
- Previene errori runtime

### 2. Responsive Design
- Grid configurabile per breakpoints
- CSS nativo senza JS aggiuntivo
- Performance ottimizzata

### 3. UX Consistency
- Icone e colori coerenti
- Traduzioni centralizzate
- Comportamento prevedibile

### 4. Maintainability
- Codice DRY e riutilizzabile
- Separazione responsabilità
- Testabilità migliorata

## Regole Critiche Implementate

### ❌ MAI usare ->label()
```php
// ERRORE - Non fare mai questo
TextColumn::make('name')->label('Nome')

// ✅ CORRETTO - Usa il sistema di traduzioni automatico
TextColumn::make('name')
```

### ✅ Sistema Traduzioni Automatico
- Il LangServiceProvider gestisce automaticamente le traduzioni
- Le chiavi vengono generate automaticamente dal nome del campo
- Struttura: `modulo::risorsa.fields.campo.label`

### ✅ Enum Translation Pattern
- **SEMPRE** usare `transClass()` negli enum per le traduzioni
- **MAI** usare `__()` o `trans()` direttamente negli enum
- **SEMPRE** struttura espansa nei file di traduzione
- **SEMPRE** `use TransTrait;` negli enum

## Collegamenti

- [Analisi TableLayoutEnum](raccolta-interfaccia-parte-f.md#table-layout-enum-analysis-65c23e2422)
- [Usage Guide](raccolta-interfaccia-parte-f.md#table-layout-enum-usage-77b78df1aa)
- [Translation Standards](../../../docs/translation_standards.md)
- [Filament Best Practices](../../../docs/filament_best_practices.md)
- [Enum Translation Pattern](../../../docs/enum-translation-pattern.md)

*Ultimo aggiornamento: 2025-01-27*


<a id="table-layout-enum-usage-4875fbce66"></a>

## table layout enum usage

Fonte `table_layout_enum_usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "table layout enum usage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "table layout enum usage"
issues: []
discussions: []
module: theme
topic: table_layout_enum_usage
canonical: ../../../Themes/docs/shared-components/table-layout-enum-usage_1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/table-layout-enum-usage_1.md


<a id="theme-build-d4499c2ee4"></a>

## theme build

Fonte `theme-build.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "theme build"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "theme build"
issues: []
discussions: []
status: draft
~~~

</details>

# Theme Build & Publish Guide

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

## Installazione dipendenze

All'interno di `Themes/One`, installa i plugin necessari per Filament 3.x con:
```bash
npm install tailwindcss@3 @tailwindcss/forms @tailwindcss/typography postcss postcss-nesting autoprefixer --save-dev
```

Per aggiornare il tema **One**, eseguire i seguenti passi all'interno della cartella del tema:

```bash
cd Themes/One

# 1. Compilare asset (Tailwind, JavaScript, CSS):
npm run build

# 2. Niente copia: public_html/themes/<Tema> e' un symlink a Themes/<Tema>/public
#    (php artisan xot:theme-link, una volta per installazione)
```

> **Requisito:** Filament 3.x supporta solo **Tailwind CSS 3.x**. Verificare in `package.json` di avere `"tailwindcss": "^3.x"` come dipendenza.

Se è la prima volta, verificare di aver eseguito `npm install` per le dipendenze.


<a id="theme-translation-sync-e0e53e62ba"></a>

## theme translation sync

Fonte `theme-translation-sync.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "theme translation sync"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "theme translation sync"
issues: []
discussions: []
status: draft
~~~

</details>

# Sincronizzazione Traduzioni Temi

## Panoramica

Questo documento descrive il processo di sincronizzazione delle traduzioni per i temi One e Two del progetto .
Questo documento descrive il processo di sincronizzazione delle traduzioni per i temi One e Two del progetto <nome progetto>.
Questo documento descrive il processo di sincronizzazione delle traduzioni per i temi One e Two del progetto .
Questo documento descrive il processo di sincronizzazione delle traduzioni per i temi One e Two del progetto <nome progetto>.
Questo documento descrive il processo di sincronizzazione delle traduzioni per i temi One e Two del progetto .
Questo documento descrive il processo di sincronizzazione delle traduzioni per i temi One e Two del progetto <nome progetto>.

## Struttura dei Temi

### Tema One
- **Percorso**: `/laravel/Themes/One/lang/`
- **Lingue supportate**: `it/`, `en/`, `de/`
- **File di traduzione**: 12 file per lingua (aggiornato)

### Tema Two
- **Percorso**: `/laravel/Themes/Two/lang/`
- **Lingue supportate**: `it/`, `en/`, `de/`
- **File di traduzione**: 12 file per lingua (aggiornato)

## File di Traduzione

Entrambi i temi contengono i seguenti file di traduzione:

1. `auth.php` - Autenticazione e registrazione
2. `password-reset.php` - Reset password
3. `appointment.php` - Gestione appuntamenti (aggiornato con sezione fields)
4. `appointment_states.php` - Stati degli appuntamenti
5. `doctor.php` - Gestione dottori
6. `opening_hours.php` - Orari di apertura
7. `patient_states.php` - Stati del paziente
8. `txt.php` - Testi generali (corretto per multilingua, aggiornato con sezione report)
9. `widgets.php` - Widget Filament (nuovo)
10. `doctor_states.php` - Stati del dottore
11. `patient.php` - Gestione pazienti
12. `studio.php` - Gestione studi

## Correzioni Applicate ([DATE])

### 1. Problema: Traduzione mancante `pub_theme::appointment.fields.state.label`

**Causa**: Il file `appointment/item.blade.php` cercava una traduzione che non esisteva.

**Soluzione**: Aggiunta sezione `fields` completa in tutti i file `appointment.php`:
- `laravel/Themes/One/lang/it/appointment.php`
- `laravel/Themes/One/lang/en/appointment.php`
- `laravel/Themes/One/lang/de/appointment.php`

### 2. Problema: Traduzioni in italiano nei file inglesi e tedeschi

**Causa**: I file `txt.php` in inglese e tedesco contenevano ancora traduzioni in italiano.

**Soluzione**: Corrette tutte le traduzioni:
- `laravel/Themes/One/lang/en/txt.php` - Traduzioni in inglese
- `laravel/Themes/One/lang/de/txt.php` - Traduzioni in tedesco

### 3. Problema: Sezione fields mancante in appointment.php

**Causa**: I file `appointment.php` non avevano la sezione `fields` necessaria per i form.

**Soluzione**: Aggiunta sezione completa con tutti i campi:
- `state` - Stato appuntamento
- `date` - Data
- `time` - Orario
- `notes` - Note
- `patient` - Paziente
- `doctor` - Dottore
- `studio` - Studio
- `service` - Servizio
- `duration` - Durata
- `emergency` - Emergenza

### 4. Problema: Testo hardcoded in italiano per i referti ([DATE])

**Causa**: Il file `appointment/item.blade.php` conteneva testo hardcoded in italiano per la sezione referti:
- "Il tuo referto è pronto!"
- "Scarica referto!"

**Soluzione**:
1. Aggiunta sezione `report` in tutti i file `txt.php`:
   - `laravel/Themes/One/lang/it/txt.php`
   - `laravel/Themes/One/lang/en/txt.php`
   - `laravel/Themes/One/lang/de/txt.php`

2. Aggiornato il template Blade per usare le traduzioni:
   - Sostituito testo hardcoded con `@lang('pub_theme::txt.report.ready_title')`
   - Sostituito testo hardcoded con `@lang('pub_theme::txt.report.download_button')`

**Traduzioni aggiunte**:
```php
'report' => [
    'ready_title' => 'Il tuo referto è pronto!', // IT
    'ready_title' => 'Your report is ready!',     // EN
    'ready_title' => 'Ihr Bericht ist bereit!',   // DE
    'download_button' => 'Scarica referto!',      // IT
    'download_button' => 'Download report!',      // EN
    'download_button' => 'Bericht herunterladen!', // DE
],
```

## Struttura Standard per File di Traduzione

### Sintassi Array Breve
```php
<?php

declare(strict_types=1);

return [
    'section' => [
        'key' => [
            'label' => 'Label',
            'placeholder' => 'Placeholder',
            'help' => 'Help text',
        ],
    ],
];
```

### Sezione Fields Completa
Ogni file che gestisce form deve avere una sezione `fields` con:
- `label` - Etichetta del campo
- `placeholder` - Testo placeholder
- `help` - Testo di aiuto

### Sezione Report (Nuova)
Per la gestione dei referti, aggiungere sezione `report` in `txt.php`:
- `ready_title` - Titolo quando il referto è pronto
- `download_button` - Testo del pulsante di download

## Regole di Sincronizzazione

### 1. Coerenza Strutturale
- Tutti i file devono avere la stessa struttura
- Se un file ha una sezione, tutti i file nelle altre lingue devono averla
- Mantenere l'ordine delle chiavi identico

### 2. Traduzioni Semantiche
- Non tradurre letteralmente, ma semanticamente
- Considerare il contesto sanitario
- Mantenere la professionalità del linguaggio

### 3. Sintassi Standard
- Utilizzare sempre `declare(strict_types=1);`
- Utilizzare sempre sintassi array breve `[]`
- Organizzare gerarchicamente le traduzioni

### 4. Controlli Qualità
- Verificare che non ci siano traduzioni hardcoded
- Controllare che tutte le lingue abbiano le stesse sezioni
- Validare la coerenza terminologica

### 5. Multilingua Obbligatorio
- **MAI** usare testo hardcoded in qualsiasi lingua
- **SEMPRE** usare `@lang()` o `{{ __('') }}` per tutti i testi
- **SEMPRE** aggiungere traduzioni per tutte le lingue supportate

## Processo di Aggiornamento

### Fase 1: Identificazione
1. Cercare errori di traduzione nei log
2. Verificare file Blade per riferimenti `@lang()`
3. Controllare coerenza tra file di traduzione
4. Cercare testo hardcoded nelle view

### Fase 2: Correzione
1. Aggiungere sezioni mancanti
2. Correggere traduzioni errate
3. Mantenere coerenza strutturale
4. Sostituire testo hardcoded con traduzioni

### Fase 3: Validazione
1. Testare tutte le lingue
2. Verificare che non ci siano errori
3. Aggiornare documentazione

## File di Riferimento

### Template Standard
```php
<?php

declare(strict_types=1);

return [
    'section' => [
        'key' => [
            'label' => 'Label',
            'placeholder' => 'Placeholder',
            'help' => 'Help text',
            'tooltip' => 'Tooltip text',
        ],
    ],
    'actions' => [
        'action_name' => [
            'label' => 'Action Label',
            'success' => 'Success message',
            'error' => 'Error message',
        ],
    ],
    'messages' => [
        'message_key' => 'Message text',
    ],
    'report' => [
        'ready_title' => 'Report ready message',
        'download_button' => 'Download button text',
    ],
];
```

## Note Importanti

1. **Mai rimuovere**: Non eliminare mai traduzioni esistenti
2. **Solo aggiungere**: Aggiungere o migliorare traduzioni
3. **Coerenza**: Mantenere coerenza tra tutte le lingue
4. **Documentazione**: Aggiornare sempre la documentazione
5. **Multilingua**: Mai usare testo hardcoded, sempre traduzioni

## Collegamenti

- [Theme Widget Translations](raccolta-interfaccia-parte-g.md#theme-widget-translations-2d535b7690)
- [Translation Helper Text Standards](translation-helper-text-standards.md)
- [Modules/<nome modulo>/docs/translation_quality_standards.md](../laravel/modules/<nome modulo>/docs/translation_quality_standards.md)
- [Modules/<nome progetto>/docs/translation_quality_standards.md](../laravel/modules/<nome progetto>/docs/translation_quality_standards.md)
- [Modules/<nome modulo>/docs/translation_quality_standards.md](../laravel/modules/<nome modulo>/docs/translation_quality_standards.md)
- [Modules/<nome progetto>/docs/translation_quality_standards.md](../laravel/modules/<nome progetto>/docs/translation_quality_standards.md)
- [Modules/<nome modulo>/docs/translation_quality_standards.md](../laravel/modules/<nome modulo>/docs/translation_quality_standards.md)
- [Modules/<nome progetto>/docs/translation_quality_standards.md](../laravel/modules/<nome progetto>/docs/translation_quality_standards.md)

---
**Ultimo aggiornamento**: [DATE]
**Versione**: 2.2
**Autore**: AI Assistant
