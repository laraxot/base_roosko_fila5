---
title: "UI — Design System E Integrazione BMAD"
type: documentation
tags: [ui, bmad, design-system, filament, componenti, traduzioni]
created: 2026-05-27
updated: 2026-12-03
qmd: "UI Design System E Integrazione BMAD"
issues: [122, 123, 166, 176]
discussions: []
module: UI
alias: ui
bmad_version: "6.2.0"
bmad_track: design-system
bmad_status: active
scope: ui-docs
status: core-foundation
priority: 0
php_version: "^8.1"
license: MIT
dependencies: ["Xot"]
---

# UI — Design System e Integrazione BMAD

[![Laravel 13.x](https://img.shields.io/badge/Laravel-13.x-red.svg)](https://laravel.com/)
[![Filament 5.x](https://img.shields.io/badge/Filament-5.x-blue.svg)](https://filamentphp.com/)
[![PHPStan max](https://img.shields.io/badge/PHPStan-max-brightgreen.svg)](https://phpstan.org/)
[![Blade Components](https://img.shields.io/badge/Blade-Components%20Ready-orange.svg)](https://laravel.com/docs/blade)
[![Design System](https://img.shields.io/badge/Design-System%20Ready-purple.svg)](https://designsystem.digital.gov/)

> **Modulo UI**: componenti Blade, widget Filament e design system condivisi da
> tutti i moduli e da tutti i temi dell'ecosistema.

## Nota sulla provenienza di questo documento

Questo file nasce dall'unione di `README.md` e `readme.md`, che convivevano in
questa cartella differendo solo per le maiuscole. Due file tracciati che
differiscono solo per il caso **non possono coesistere su macOS e Windows**:
`git clone` ne scrive uno sopra l'altro e lascia l'albero sporco, quindi il
repository non era clonabile
([docs/audits/collisioni-maiuscole-nomi-file.md](../../../../../docs/audits/collisioni-maiuscole-nomi-file.md)).
Il nome maiuscolo resta perche' `README` e' fra i nomi convenzionali esentati
dalla regola del minuscolo
([docs/rules/convenzione-file-md-rule.md](../../../../../docs/rules/convenzione-file-md-rule.md)).

Entrambi i file erano il prodotto di merge automatici mal risolti (vedi
[stories/0026-ui-merge-conflict-resolution.story.md](../stories/0026-ui-merge-conflict-resolution.story.md)
e [stories/0025-ui-readme-architecture-conflict-cleanup.story.md](../stories/0025-ui-readme-architecture-conflict-cleanup.story.md)):
sezioni ripetute tre volte, frontmatter YAML finiti nel corpo del testo, recinti
di codice ```` ``` ```` spariti da meta' del documento. Nell'unione le
ripetizioni sono state eliminate una volta sola e **ogni affermazione su come
funziona il codice e' stata verificata contro `laravel/Modules/UI/`**: dove i
due lati si contraddicevano, o dove entrambi dicevano il falso, il testo riporta
oggi il comportamento reale con il riferimento `file:riga`. Le sezioni
"Verificato contro il codice" raccolgono le correzioni piu' rilevanti.

## Scopo

UI e' il sistema di componenti riutilizzabili e il design system per interfacce
utente coerenti. Fornisce i building block visivi che tutti i moduli
condividono: componenti Tailwind, layout, temi, pattern di design per Filament
v5. Garantisce che ogni modulo dell'ecosistema abbia la stessa esperienza visiva
senza dover reinventare la ruota.

In BMAD questo modulo rappresenta l'**esperienza utente** su cui tutti gli altri
moduli fanno affidamento.

Cosa fornisce:

- **Componenti Blade** riutilizzabili e modulari
- **Widget Filament** personalizzati per il pannello admin
- **Layout responsive** adattivo
- **Traduzioni automatiche** tramite il sistema `Lang`/`TransTrait`
- **Design system** coerente
- **Gestione orari di apertura** e componenti calendario
- **`TableLayoutEnum`**: layout lista/griglia per le tabelle Filament

## Religione

- **"Il sistema di componenti e' sacro"**: ogni modulo che estende Xot deve usare i componenti del sistema
- **"Tailwind e' l'unico linguaggio visivo"**: nessun CSS custom fuori da Tailwind, nessun framework CSS alternativo
- **"Filament v5 e' il patto admin"**: tutti i componenti admin devono essere costruiti sopra i pattern Filament
- **"XotBase come fondamento"**: `XotBaseResource`, `XotBasePage`, `XotBaseWidget` e le loro specializzazioni sono i punti di ingresso obbligatori
- **"Design tokens da config"**: `MetatagData` (title, logo, colors) e' la fonte unica di verita' per il branding

## Filosofia

UI crede che **la coerenza visiva sia un diritto dell'utente, non un optional**.
Ogni componente condiviso e' un patto: l'utente che naviga tra moduli diversi
non dovrebbe mai percepire un cambio di paradigma visivo. Il sistema e'
progettato per l'**estensione controllata**: i moduli possono specializzare i
componenti ma non possono rompere il contratto visivo.

Vedi anche [philosophy.md](philosophy.md), che approfondisce purpose, zen e
business logic del modulo.

## Politica

- **Design system vs custom components**: ogni modulo che crea un componente deve chiedersi "questo e' riutilizzabile in altri moduli?" Se si', va in UI.
- **Tailwind config condivisa**: `tailwind.config.js` e' la configurazione di sistema
- **Filament v5 come standard**: l'admin panel non e' un design pattern, e' il framework di riferimento
- **Responsive by default**: ogni componente deve essere responsive senza configurazione aggiuntiva
- **Accessibility come politica**: WCAG 2.1 AA e' il livello minimo accettabile

## Zen

> **"Semplicita' vince sulla complessita'. Il codice chiaro e' piu' potente di mille righe di commenti."**

Lo Zen di UI e' la **chiarezza visiva**. Ogni componente deve comunicare il suo
scopo senza ambiguita'. Se un utente deve chiedersi "cos'e' questo?", il
componente ha fallito.

## Perche' esiste

L'ecosistema condivide una sola interfaccia admin fra tutti i moduli. Senza un
design system ogni modulo avrebbe creato i propri componenti, portando a
frammentazione visiva e incoerenza. UI esiste per **centralizzare la decisione
visiva** e rendere ogni modulo coerente con il resto.

> **Verificato contro il codice**: i due file originali dichiaravano "40+
> moduli" ed `extended_by: 40`. Il repository ne ha **19** (`laravel/Modules/`:
> AI, Activity, Chart, CloudStorage, Cms, DbForge, Gdpr, Geo, Job, Lang,
> Limesurvey, Media, Notify, Quaeris, Setting, Tenant, UI, User, Xot), quindi 18
> oltre a UI stesso. Il "40+" e' un residuo di un altro progetto della stessa
> famiglia.

## Struttura dei componenti

```
Modules/UI/resources/views/components/
├── ui/                     # componenti del design system
│   ├── button.blade.php
│   ├── card.blade.php
│   ├── input.blade.php
│   ├── modal.blade.php
│   ├── badge.blade.php
│   ├── accordion.blade.php
│   ├── slide-over.blade.php
│   ├── light-dark-switch.blade.php
│   ├── app/
│   └── marketing/
├── std/                    # varianti "standard" (button, card, input, select)
├── buttons/
├── layouts/
├── blocks/
├── filament/
├── menu/  dropdown/  page/  profile/  render/  svg/  logo/  headernav/
├── nav-item.blade.php
├── nav-link.blade.php
└── icon.blade.php
```

### Come si usano i componenti

```blade
{{-- forma idiomatica, usata in tutto il codice --}}
<x-ui.button variant="primary">Salva</x-ui.button>

<x-ui.card>
    <x-slot:header><h2>Dashboard</h2></x-slot>
    <x-ui.button variant="primary">Crea Nuovo</x-ui.button>
</x-ui.card>

{{-- componenti fuori da components/ui/, via namespace del modulo --}}
<x-ui::nav-item :href="$href" />
```

> **Verificato contro il codice (contraddizione fra i due file)**: il lato
> maiuscolo imponeva `<x-ui::ui.componente />` come "prefisso obbligatorio", il
> lato minuscolo usava `<x-ui.card>`. Vince il secondo.
> `Modules/Xot/app/Providers/XotBaseServiceProvider.php:127` registra
> `Blade::anonymousComponentPath($componentViewPath)` **senza prefisso**, quindi
> `components/ui/button.blade.php` si raggiunge come `<x-ui.button>`; e' la
> forma usata nel codice (25 occorrenze di `<x-ui.button>`, 25 di
> `<x-ui.nav-link>`, 14 di `<x-ui.input>`).
> `XotBaseServiceProvider.php:100` fa anche `loadViewsFrom($viewPath, 'ui')`, e
> `XotBaseServiceProvider.php:136` registra il namespace di classe
> `Modules\UI\View\Components` come `ui`, quindi `<x-ui::nav-item>` risolve i
> componenti che stanno direttamente sotto `components/`. Entrambe le forme
> funzionano: `<x-ui.*>` e' quella corrente per i componenti del design system.

> **Verificato contro il codice**: i due file originali dedicavano tre sezioni
> ("Data Display", "Form Components", "Interactive Components") a esempi di
> `<x-ui.data-table>`, `<x-ui.form>`, `<x-ui.select>` e `<x-ui.calendar>` con
> props, slot e paginazione. **Nessuno di quei quattro componenti esiste**: sotto
> `components/` non c'e' alcun `data-table.blade.php`, `form.blade.php`,
> `calendar.blade.php`, e `select.blade.php` esiste solo come `std/select.blade.php`
> (quindi `<x-std.select>`, non `<x-ui.select>`). Esistono e si usano come
> documentato `ui/button`, `ui/input`, `ui/card`, `ui/modal`, `ui/badge`. Gli
> esempi inventati sono stati rimossi invece di essere riportati: un esempio che
> non compila e' peggio di nessun esempio. Se `data-table` e `form` servono, sono
> due componenti da scrivere, non da documentare.

### Posizionamento e regole fondamentali

1. **MAI posizionare componenti nella root** `resources/views/components/` dell'applicazione — solo in `Modules/UI/resources/views/components/`, e i componenti del design system in `components/ui/`
2. **Nomi file in minuscolo**
3. **PHPDoc completo** per ogni componente
4. **Organizzazione in sottocartelle logiche**
5. **Props sempre tipizzate**
6. **ARIA label sempre implementate**

Il percorso dei componenti non e' hardcoded: `UIServiceProvider::getComponentViewPath()`
lo ricava da `GetModulePathByGeneratorAction` per rispettare la struttura dei
moduli (`Modules/UI/app/Providers/UIServiceProvider.php:29-32`).

## Widget Filament

I 12 widget di produzione stanno in `Modules/UI/app/Filament/Widgets/`:

| Widget | Base |
|--------|------|
| `UserCalendarWidget` | `XotBaseSchemaWidget` |
| `HeroWidget`, `GroupWidget`, `RowWidget`, `ToastWidget`, `RedirectWidget`, `OverlookWidget`, `DarkModeSwitcherWidget`, `TestWidget` | `XotBaseSchemaWidget` |
| `StatsOverviewWidget`, `StatWithIconWidget` | `XotBaseStatsOverviewWidget` |
| `TestChartWidget` | `XotBaseChartWidget` |

```php
// Widget calendario: la view e' una proprieta' di istanza, non statica
class UserCalendarWidget extends XotBaseSchemaWidget
{
    public string $type;

    /** @var view-string */
    protected string $view;

    public function __construct()
    {
        /** @var view-string $view */
        $view = 'ui::filament.widgets.user-calendar';
        $this->view = $view;

        parent::__construct();
    }
}
```

> **Verificato contro il codice**: entrambi i file mostravano
> `class UserCalendarWidget extends XotBaseWidget` con
> `protected static string $view` e un metodo `getViewData()`. Nessuna delle tre
> cose e' vera oggi. `XotBaseWidget` esiste
> (`Modules/Xot/app/Filament/Widgets/XotBaseWidget.php`) ma nessun widget di UI
> lo estende direttamente; `UserCalendarWidget` estende `XotBaseSchemaWidget`
> (`Modules/UI/app/Filament/Widgets/UserCalendarWidget.php:15`), `$view` e' una
> proprieta' **non statica** assegnata nel costruttore (righe 19-28) e
> `getViewData()` non esiste. Il passaggio a `static` e' impossibile: il valore
> dipende da `$this`.

Il componente calendario integra FullCalendar; `StatsOverviewWidget` espone le
statistiche di dashboard, `TestChartWidget` i grafici.

## Enum e utilities

### TableLayoutEnum

- **Scopo**: gestione del layout delle tabelle Filament (lista/griglia)
- **Funzionalita'**: toggle, configurazione responsive, traduzioni, colori, icone
- **Interfacce**: `HasColor`, `HasIcon`, `HasLabel`
- **Pattern**: selezione esplicita delle colonne per layout. I due file lo
  chiamavano "Strategy Pattern per colonne dinamiche"; il PHPDoc di
  `getTableColumns()` dice perche' la forma attuale e' quella giusta — «replaces
  the old `debug_backtrace` approach with explicit parameter passing for better
  type safety and testability»
  (`Modules/UI/app/Enums/TableLayoutEnum.php:85-94`). Le colonne si passano come
  argomenti, non si indovinano dallo stack di chiamata.
- **Implementazione**: `Modules\Xot\Traits\EnumTrait` (che a sua volta usa `TransTrait`)

```php
// Modules/UI/app/Enums/TableLayoutEnum.php
enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;              // Modules\Xot\Traits\EnumTrait

    case LIST = 'list';
    case GRID = 'grid';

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

    /** @return array<string, int>|null null per il layout lista */
    public function getTableContentGrid(): ?array
    {
        return $this->isGridLayout()
            ? ['sm' => 1, 'md' => 2, 'lg' => 3, 'xl' => 4, '2xl' => 5]
            : null;
    }

    /**
     * @param  array<Column|ColumnGroup|Component>  $listColumns
     * @param  array<Column|ColumnGroup|Component>  $gridColumns
     * @return array<Column|ColumnGroup|Component>
     */
    public function getTableColumns(array $listColumns, array $gridColumns): array
    {
        return $this->isGridLayout() ? $gridColumns : $listColumns;
    }
}
```

Utilizzo in una pagina Filament:

```php
use Modules\UI\Enums\TableLayoutEnum;

class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->layout->getTableColumns($listColumns, $gridColumns))
            ->contentGrid($this->layout->getTableContentGrid());
    }
}
```

> **Verificato contro il codice (tre affermazioni false in entrambi i file)**:
>
> 1. **Il trait non e' `TransTrait`**. Entrambi i file mostravano
>    `use Modules\Xot\Filament\Traits\TransTrait;`. Il codice usa
>    `Modules\Xot\Traits\EnumTrait`
>    (`Modules/UI/app/Enums/TableLayoutEnum.php:13,26`), che include `TransTrait`
>    al suo interno (`Modules/Xot/app/Traits/EnumTrait.php:14`) e fornisce
>    `getLabel()`, `getColor()`, `getIcon()`, `getDescription()` gia' pronti.
>    Per questo l'enum non li ridefinisce: i `getLabel()`/`getColor()` scritti a
>    mano nei due file originali non esistono nel codice.
> 2. **La griglia non e' quella documentata**. I due file dicevano
>    `self::LIST => ['md' => 1]` e `self::GRID => ['md' => 2, 'lg' => 3]`. Il
>    codice restituisce `null` per la lista e
>    `['sm' => 1, 'md' => 2, 'lg' => 3, 'xl' => 4, '2xl' => 5]` per la griglia, e
>    il tipo di ritorno e' `?array`
>    (`Modules/UI/app/Enums/TableLayoutEnum.php:72-83`). `contentGrid(null)`
>    disattiva la griglia: e' il motivo per cui il tipo e' nullable.
> 3. **La chiave di traduzione non e' `ui::table-layout.*`**. La regola
>    "MAI usa `match()` per le traduzioni" era illustrata con
>    `__('ui::table-layout.list.label')`. La chiave reale la calcola
>    `TransTrait::getKeyTransClass()`
>    (`Modules/Xot/app/Filament/Traits/TransTrait.php:53-69`) dal FQCN: per
>    `Modules\UI\Enums\TableLayoutEnum` diventa `ui::table_layout_enum`, e
>    `EnumTrait::getLabel()` vi aggiunge `values.<case>.label`
>    (`Modules/Xot/app/Traits/EnumTrait.php:16-19`). La traduzione effettiva sta
>    quindi in `lang/{locale}/table_layout_enum.php` sotto `values.list.label`,
>    non in `table-layout.php`.
>
> **Difetto noto, non corretto qui** (questo documento non modifica codice):
> `TableLayoutEnum::getTooltip()` e `getHelperText()` sovrascrivono i metodi di
> `EnumTrait` usando la chiave `$this->value.'.tooltip'`
> (`Modules/UI/app/Enums/TableLayoutEnum.php:36-44`), cioe' **senza** il
> segmento `values.` che il file di lingua usa. Entrambe finiscono nel ramo di
> fallback di `transClass()` (`TransTrait.php:81-93`) e restituiscono
> `fix:ui::table_layout_enum.<case>.tooltip`. Vanno allineate a
> `'values.'.$this->value.'.tooltip'` oppure rimosse, perche' `EnumTrait` le
> fornisce gia' corrette.

## Traduzioni

### Sistema automatico

- `LangServiceProvider` gestisce automaticamente le traduzioni
- Le chiavi vengono generate dal nome del campo
- Struttura: `modulo::risorsa.fields.campo.label`
- **SEMPRE** implementare le traduzioni nei file `lang/` **prima** di usare i componenti

### MAI usare `->label()`

```php
// ERRORE - non fare mai questo
TextColumn::make('name')->label('Nome')
Action::make('save')->label('Salva')

// CORRETTO - il sistema di traduzioni automatico se ne occupa
TextColumn::make('name')
Action::make('save')
```

### MAI usare `match()` per le traduzioni negli Enum

```php
// ERRORE - la traduzione finisce nel codice
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table_layout_enum.values.list.label'),
        self::GRID => __('ui::table_layout_enum.values.grid.label'),
    };
}

// CORRETTO - usa EnumTrait, che implementa getLabel() via transClass()
use Modules\Xot\Traits\EnumTrait;
```

### Enum con traduzioni automatiche

```php
enum StatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
}
// getLabel() cerca <modulo>::status_enum.values.active.label
```

### Componenti modulari

```php
class DataTableComponent extends Component
{
    public function __construct(
        public readonly Collection $data,
        public readonly array $columns,
        public readonly TableLayoutEnum $layout = TableLayoutEnum::LIST,
    ) {}

    public function render(): View
    {
        return view('ui::components.data-table', [
            'data' => $this->data,
            'columns' => $this->columns,
            'layout' => $this->layout,
        ]);
    }
}
```

### Sincronizzazione lingue

- **TUTTI** i file `lang/en/` devono avere le stesse voci di `lang/it/`
- **SEMPRE** confrontare IT e EN prima di una modifica
- **SEMPRE** aggiungere le nuove voci in entrambe le lingue
- Aggiungere anche il tedesco (DE)

### Struttura dei file di traduzione

- Struttura espansa obbligatoria per tutti i campi
- Sintassi moderna `[]` invece di `array()`
- `declare(strict_types=1);` sempre presente
- `tooltip` e `helper_text` per ogni campo
- `helper_text` vuoto quando sarebbe uguale alla chiave

### File di traduzione principali

| File | Contenuto |
|------|-----------|
| `opening_hours.php` | gestione orari di apertura |
| `opening_hours_field.php` | campi orari, con sincronizzazione fra lingue |
| `user_calendar.php` | calendario utente |
| `components.php` | componenti UI |
| `table_layout_enum.php` | `TableLayoutEnum` — **la chiave letta dall'enum** |
| `table-layout.php` | variante a chiavi piatte, residuo storico |

> **Verificato contro il codice**: i due file elencavano solo `table-layout.php`
> e dichiaravano "Languages: 3 (IT, EN, DE)". `Modules/UI/lang/` contiene **11
> locale** (ar, cs, de, en, es, fr, it, nl, pt_BR, pt_PT, ru) piu' `it.json`.
> `opening_hours.php`, `opening_hours_field.php`, `user_calendar.php`,
> `components.php` e `table-layout.php` esistono in it/en/de;
> `table_layout_enum.php` — l'unico che l'enum legge davvero — esiste in **it ed
> en, ma non in de**: in tedesco le etichette di `TableLayoutEnum` ricadono sul
> fallback. Ridurre la famiglia `table-layout*.php` / `table_layout*.php` a un
> solo file e aggiungere la versione DE sono due interventi aperti.

## Quick start

### Abilitare il modulo

```bash
# dalla cartella laravel/
php artisan module:enable UI

# compilare gli asset
npm run build
```

### Configurazione

La configurazione del modulo e' `Modules/UI/config/config.php`, caricata da
`XotBaseServiceProvider::registerConfig()`, che fa il glob di tutti i `*.php`
sotto `config/` del modulo (`XotBaseServiceProvider.php:181-188`):

```php
// Modules/UI/config/config.php
return [
    'name' => 'UI',
    'description' => 'Modulo per la gestione dell\'interfaccia utente e componenti',
    'icon' => 'ui-icon',
    'navigation' => [
        'enabled' => true,
        'sort' => 90,
    ],
    'routes' => [
        'enabled' => true,
        'middleware' => ['web', 'auth'],
    ],
    'providers' => [
        'Modules\\UI\\Providers\\UIServiceProvider',
    ],
];
```

### Test

```bash
cd laravel

# i due argomenti servono entrambi: --test-directory dice a Pest dove fare il
# bootstrap, il percorso limita la raccolta al modulo (vedi laravel/AGENTS.md)
vendor/bin/pest --test-directory=Modules/UI/tests Modules/UI/tests

# analisi statica
vendor/bin/phpstan analyse Modules/UI
```

> **Verificato contro il codice**: il "Quick Start" dei due file era inventato
> per intero e qui e' stato riscritto, non riportato.
> `php artisan vendor:publish --tag=ui-config` non pubblica niente e
> `config/ui.php` non esiste (la config del modulo e' `config/config.php`);
> `php artisan ui:publish-components`, `ui:list-components` e
> `ui:test-components` non esistono — `Modules/UI/app/Console/Commands/`
> contiene solo `_components.json`, nessun comando;
> `php artisan test --testsuite=UI` non esiste, `phpunit.xml:13-15` definisce
> una sola testsuite, `Application`, su `Modules/*/tests`;
> `./vendor/bin/phpstan analyze Modules/UI --level=9` sbaglia due cose — il
> sottocomando e' `analyse` e il livello non va passato, perche' `phpstan.neon:65`
> fissa `level: max`.
>
> Il `config/ui.php` immaginario dichiarava quattro cose che restano desiderata
> utili, non implementate: `components.prefix`, `components.auto_discovery`,
> `components.cache`, `themes.default`/`themes.dark_mode` e
> `table_layouts.default`. Oggi il prefisso dei componenti non e' configurabile
> (lo fissa `anonymousComponentPath`, senza prefisso), il dark mode vive in
> `DarkModeSwitcherWidget` e in `ui/light-dark-switch.blade.php`, e il layout di
> default lo da' `TableLayoutEnum::init()`, che restituisce `LIST`
> (`Modules/UI/app/Enums/TableLayoutEnum.php:31-34`). Se la configurabilita'
> serve, sono feature da aprire come issue.

## Troubleshooting

### Componente non trovato

Controllare che il file stia sotto `Modules/UI/resources/views/components/` e che
il nome sia in minuscolo. Non esiste un comando `artisan` che elenchi i
componenti: la registrazione avviene a runtime in
`XotBaseServiceProvider::registerBladeComponents()` (riga 121), che ignora
silenziosamente un percorso non valido (righe 126-130) — un componente che non
compare e' quasi sempre un percorso sbagliato, non una cache.

```bash
php artisan view:clear
php artisan optimize:clear
```

### Traduzione mancante, oppure a schermo compare `fix:...`

`TransTrait::transClass()` restituisce `fix:<chiave completa>` quando non trova
niente (`TransTrait.php:93`): la stringa `fix:` sullo schermo dice esattamente
quale chiave manca. Controllare `Modules/UI/lang/{locale}/`, ricordando che per
gli Enum la chiave e' `<modulo>::<classe_snake>.values.<case>.<campo>`.

### Layout non responsive

Verificare il valore di `TableLayoutEnum`: `getTableContentGrid()` restituisce
`null` per `LIST`, e `contentGrid(null)` **disattiva** la griglia. Per avere le
colonne responsive serve `TableLayoutEnum::GRID`.

## Integrazione BMAD

### Kit BMAD owner (canonico)

- [Indice BMAD del modulo](00-index.md)
- [Audit](audit.md)
- [Epic e story](epics.md)
- [Brainstorming](brainstorming.md)
- [Decision log](decision-log.md)
- [Philosophy](philosophy.md)
- [Inventario Livewire](livewire-inventory.md)
- [Story del modulo](../stories/)

### Workflow consigliati

#### Fase 1 — Analysis

```bash
bmad-domain-research      # Studio design system, componenti
bmad-technical-research   # Valutazione Tailwind, Filament v5
```

#### Fase 2 — Planning

```bash
bmad-create-prd           # PRD design system: tokens, componenti, temi
bmad-create-ux-design     # UX per componenti UI
```

#### Fase 3 — Solutioning

```bash
bmad-create-architecture        # Architettura design system
bmad-create-epics-and-stories   # Epic: componenti, temi, tokens
```

#### Fase 4 — Implementation

```bash
bmad-sprint-planning      # Sprint planning
bmad-dev-story            # Implementazione componenti
bmad-code-review          # Review con focus su accessibilita'
```

### Agenti specializzati

| Agente | Ruolo | Quando usarlo |
|--------|-------|---------------|
| Sally | UX Designer | Design system, componenti |
| Amelia | Developer | Implementazione componenti |
| Quinn | QA | Test di accessibilita' |

## Contributing

### Checklist

- [ ] Il codice passa `vendor/bin/phpstan analyse Modules/UI` (`level: max`)
- [ ] Test aggiunti ed eseguiti con Pest sul modulo
- [ ] Documentazione aggiornata
- [ ] Traduzioni complete e sincronizzate (almeno IT/EN/DE)
- [ ] Componenti testati
- [ ] Responsive design verificato
- [ ] ARIA label presenti

### Convenzioni

- **Nomi dei componenti**: sempre minuscoli, separati da trattini
- **Chiavi di traduzione**: `modulo::component.field.label`
- **Props**: sempre tipizzate
- **Accessibility**: ARIA label sempre
- **Nomi dei file `.md`**: minuscoli, senza date; le date stanno nel frontmatter
  ([convenzione-file-md-rule.md](../../../../../docs/rules/convenzione-file-md-rule.md))

## Stato qualita'

| Voce | Valore | Fonte |
|------|--------|-------|
| PHPStan | `level: max` configurato per tutti i moduli | `laravel/phpstan.neon:65` |
| Laravel | `^13.0` | `Modules/Xot/composer.json` |
| Filament | `^5.11.2` | `Modules/Xot/composer.json` |
| Componenti Blade | 248 file `.blade.php` sotto `components/` | conteggio su disco |
| Widget Filament | 12 in `app/Filament/Widgets/` | conteggio su disco |
| Locale di traduzione | 11 (+ `it.json`) | `Modules/UI/lang/` |
| Moduli nell'ecosistema | 19, di cui 18 oltre a UI | `laravel/Modules/` |
| Licenza | MIT | `Modules/UI/composer.json` |

> **Verificato contro il codice**: la tabella sostituisce i blocchi "Stato
> Qualita' / Achievements / Statistics" dei due file, che erano ripetuti tre
> volte a testa e si contraddicevano fra "PHPStan Level 9" e "PHPStan level 10"
> nella stessa riga. `phpstan.neon:65` fissa `level: max`, quindi entrambe le
> etichette sono superate: il livello e' quello massimo che la versione
> installata di PHPStan offre, e non va riscritto a mano nei documenti.
> "50+ Blade components" e "20+ widget" erano sottostimati il primo (248) e
> sovrastimati il secondo (12). Le metriche non verificabili dei due file —
> "Component Rendering < 50ms", "Bundle Size < 200KB", "Accessibility Score
> 98/100", "Test Coverage 95%", "Performance Score 97/100" — non sono riportate:
> nessuna misura nel repository le sostiene, e nessuno dei due file citava uno
> strumento che le avesse prodotte. Vanno rimesse solo insieme al comando che le
> genera. Anche la licenza era in contraddizione: il frontmatter del lato
> maiuscolo diceva `Proprietary`, il corpo diceva `MIT`; `composer.json` dice
> MIT.

### CI e semantic versioning

Workflow: `.github/workflows/semantic-versioning.yml`.
Il rispetto della convenzione sui nomi e sul frontmatter dei file `.md` e'
verificato da `.github/workflows/guard.yml` sui soli file aggiunti o modificati
dalla pull request.

## Gap analysis

Cosa mancherebbe al design system, dal piu' al meno urgente:

| Gap | Severita' | Suggerimento |
|-----|-----------|--------------|
| Nessun sistema di componenti React/Vue separato | Alta | Creare `UI/Components` come package JS separato con storybook |
| Manca un tema dark/light mode nativo | Alta | Aggiungere un componente `ThemeSwitch` e la configurazione in `MetatagData` |
| Nessuna component library per il frontend pubblico | Alta | Creare `UI/PublicComponents` con componenti Folio/Volt esportabili |
| Mancano design tokens per tipografia e spacing | Media | Definire `DesignTokens` con scala tipografica e spacing system |
| Nessun sistema di componenti iconografici | Media | Aggiungere `IconRegistry` con SVG sprites |
| Manca documentazione visuale dei componenti | Media | Creare `UI/ComponentCatalogue` con esempi interattivi |
| Nessun sistema di responsive preview | Bassa | Aggiungere un tool di preview per dispositivi |
| Mancano componenti per dashboard avanzate | Bassa | Chart widget avanzati (grafici, mappe, heatmap) |
| Nessun a11y testing automatizzato | Bassa | Aggiungere `pa11y` o `axe-core` nella pipeline CI |

### Roadmap

Temi, in ordine di priorita' e senza date — i due file originali li attribuivano
a "Q1/Q2/Q3 2025", trimestri gia' passati alla data di questa unione:

- **Advanced Components** — componenti interattivi avanzati
- **Theme System** — sistema di temi personalizzabili
- **Animation Library** — libreria di animazioni CSS
- **Component Builder** — builder visuale dei componenti
- **Accessibility Tools** — strumenti di accessibilita'
- **Performance Monitoring** — monitoraggio delle performance dei componenti
- **Advanced Layouts** — layout avanzati e dinamici
- **AI Component Generation** — generazione automatica di componenti
- **Real-time Collaboration** — collaborazione in tempo reale

## Collegamenti

### Documentazione del modulo (esiste)

- [Indice docs UI](../index.md) · [00-index](../00-index.md)
- [Architettura](../architecture.md) · [Pattern di architettura](../architecture-patterns.md)
- [ADR](../adr/index.md) · [Contratti delle Action](../contracts/index.md)
- [Philosophy](philosophy.md) · [Philosophy e regole dev](../philosophy-dev-rules.md)
- [On-Demand Pattern](../on-demand-pattern.md) · [Performance](../performance-optimization.md) · [Project Structure](../project-structure.md)
- [Glossario](../glossary.md) · [Pattern](../patterns.md) · [Troubleshooting](../troubleshooting.md)
- [Conflitti di maiuscole nel modulo](../case-conflicts.md)
- [Bugfix: icone mancanti](../bugfix-icons-missing.md) · [Bugfix: action di table layout](../bugfix-table-layout-action.md)
- [Analisi DRY/KISS](../dry-kiss-analysis.md) · [Audit di ridondanza](../redundancy-audit.md)
- [Manuale d'uso per attori](../manuale-uso-attori.md) · [Manuali](../manuals/)
- [ECC](../ecc/00-index.md) · [LLM wiki](../llm-wiki/) · [Standard](../standards/)
- [Report upgrade Filament 4.x](../filament-4x-upgrade-report.md) · [Changelog](../changelog.md)

### Moduli collegati

- [Xot](../../../Xot/docs/) — framework core e convenzioni
- [User](../../../User/docs/) — gestione utenti e autenticazione
- [Lang](../../../Lang/docs/) — gestione traduzioni
- [Cms](../../../Cms/docs/) — blocchi e contenuti
- [Media](../../../Media/docs/) — asset e upload

> **Verificato contro il codice (contraddizione fra i due file)**: il lato
> minuscolo linkava i moduli come `../Xot/docs/README.md`, il lato maiuscolo come
> `../../../Xot/docs/README.md`. Vince il secondo: da
> `Modules/UI/docs/bmad/`, `../../../` risale a `Modules/`. Il lato maiuscolo
> sbagliava comunque `Performance`, `Progressioni` (`../Performance/docs/`) e
> questi due moduli **non esistono** in questo repository — vengono da un altro
> progetto della stessa famiglia e sono stati rimossi dalla lista.

### Regole di progetto

- [Regole operative](../../../../../docs/rules/)
- [Convenzione dei file markdown](../../../../../docs/rules/convenzione-file-md-rule.md)
- [Collisioni di maiuscole nei nomi dei file](../../../../../docs/audits/collisioni-maiuscole-nomi-file.md)
- [AGENTS.md](../../../../AGENTS.md) — stack con le versioni reali e quick start

### Documenti citati dai file originali che non esistono

Conservati qui perche' il riferimento e' informazione — qualcuno aveva in mente
questi documenti — ma **non linkati**, per non alimentare il 61% di link rotti
della documentazione ([#225](https://github.com/laraxot/base_quaeris_fila5/issues/225)).
Da scrivere o da cancellare dalla lista:

`components.md`, `design-system.md`, `best-practices-3.md`, `blade-components.md`,
`form-components.md`, `table-components.md`, `filament-components-2.md`,
`table-layout-enum-complete-guide.md`, `table-layout-enum-usage.md`,
`filament-fileupload.md`, `filament-best-practices-2.md`,
`theme-translation-sync.md`, `translation_rules.md`,
`opening_hours_translation_improvement.md`, `widgets.md`, `phpstan/README.md`,
`clean-code/README.md`, `ai-methodologies.md`, `qmd-setup.md`,
`bmad/quick-reference.md`, `bmad/setup-guide.md`, `bmad/filament-blueprint.md`,
`bmad/project-context.md`, `bmad-planning.md`, `bmad-brainstorming.md`,
`archive/architecture-rules-2.md`, `archive/navigation-components.md`,
`archive/table_layout_enum_analysis.md`, `archive/never_use_label_rule.md`,
`archive/transclass_rule.md`, `archive/opening_hours_translation_fix.md`,
`wiki/_integration/widgets.md`, `s3test-bugfix-null-errorcode.md`,
`awstest-bugfix-undefined-variable.md`, `s3test-method-duplication-bugfix.md`,
`phpstan-level10-bugfixes-comprehensive.md`,
`../../.cursor/rules/ui-components-rules.mdc`.

Stessa sorte per la sezione "Standard Rules & Workflow", che puntava a tre
documenti di metodologia fuori dal modulo, nessuno dei quali esiste:
`docs/wiki/concepts/bmad-method.md`,
`docs/wiki/concepts/llm-wiki-governance.md` e
`bashscripts/ai/wiki/concepts/context-token-optimization.md#context-engineering`.
E' lo stesso buco che `CLAUDE.md` documenta per `docs/wiki/rules/`: le regole
vere stanno in [docs/rules/](../../../../../docs/rules/), la wiki `concepts/` non
e' mai stata scritta.

I quattro bugfix `s3test*`/`awstest*` riguardano il modulo `CloudStorage`, non
UI: erano arrivati qui con uno dei merge automatici.

## Support e maintainer

- **Team**: Laraxot Development Team
- **Issue**: [GitHub Issues del progetto](https://github.com/laraxot/base_quaeris_fila5/issues)
- **Repository del modulo**: [laraxot/module_ui_fila5](https://github.com/laraxot/module_ui_fila5)
- **Autore**: Marco Sottana — `marco.sottana@gmail.com` (`Modules/UI/composer.json`)

> **Verificato contro il codice**: i due file indicavano `ui@laraxot.com`,
> `https://github.com/laraxot/ui-module/issues`, `https://docs.laraxot.com/ui` e
> un invito Discord. Nessuno dei quattro corrisponde a qualcosa in questo
> repository: `Modules/UI/composer.json` dichiara
> `homepage: https://github.com/laraxot/module_ui_fila5.git` e un solo autore.
> I recapiti non verificabili sono stati rimossi.
