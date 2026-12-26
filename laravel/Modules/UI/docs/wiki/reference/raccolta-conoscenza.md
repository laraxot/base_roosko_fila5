---
title: "UI · Conoscenza"
type: reference
qmd: "UI Conoscenza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Conoscenza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [naming conventions](#naming-conventions-9513d1ed8d) · `best-practices/naming-conventions.md`
- [best practices](#best-practices-85c42c903f) · `best-practices.md`
- [Decision Log: UI](#decision-log-bb8b5a454e) · `decision-log.md`
- [infolist schema guidelines](#infolist-schema-guidelines-11229c5574) · `infolist-schema-guidelines.md`
- [UI Module Wiki Index](#index-f8a87b09f0) · `llm-wiki/index.md`
- [UI Module Philosophy](#philosophy-7b0270b522) · `philosophy.md`
- [carousel slider](#carousel-slider-c0c9c00f49) · `wiki/_integration/carousel_slider.md`
- [Changelog](#changelog-d4dd13f6e7) · `wiki/_integration/changelog.md`
- [chunk](#chunk-7d1aafa695) · `wiki/_integration/chunk.md`
- [custom firm fields](#custom-firm-fields-ceb080fd9f) · `wiki/_integration/custom_firm_fields.md`
- [eav](#eav-13f5c38b39) · `wiki/_integration/eav.md`
- [global search](#global-search-c4fac6b418) · `wiki/_integration/global-search.md`
- [media](#media-f28288b82b) · `wiki/_integration/media.md`
- [page_builder](#page-builder-fd13c7bf8b) · `wiki/_integration/page-builder.md`
- [page builder](#page-builder-ae7d5fa67a) · `wiki/_integration/page_builder.md`
- [qrcode](#qrcode-dfb81add7f) · `wiki/_integration/qrcode.md`
- [ai methodologies](#ai-methodologies-12cad6adbb) · `wiki/ai-methodologies.md`
- [Commands Index](#index-a9e785de64) · `wiki/commands/index.md`
- [concepts index — UI](#index-8b9cfb3d76) · `wiki/concepts/index.md`
- [UI wiki log](#log-4440800135) · `wiki/log.md`
- [Memories Index](#index-ea9abe25cb) · `wiki/memories/index.md`
- [UI: scopo del modulo e come raggiungerlo meglio](#purpose-cdcef9b403) · `wiki/purpose.md`
- [LLM Wiki (module)](#readme-33175a5247) · `wiki/readme.md`
- [Rules Index](#index-fb08723a83) · `wiki/rules/index.md`
- [UI: Scopo modulo](#scope-032bcfdd5f) · `wiki/scope.md`
- [Standard UI](#readme-36d59c1d1b) · `wiki/standards/readme.md`
- [Standard UI](#ui-standards-884bf84567) · `wiki/standards/ui-standards.md`
- [Topic 00-index](#00-index-8812cbd3f0) · `wiki/topics/00-index.md`
- [Topic custom-firm](#custom-firm-339705cb3c) · `wiki/topics/custom-firm.md`
- [Topic enum-select](#enum-select-f9bf336df6) · `wiki/topics/enum-select.md`
- [Topic flip-cards](#flip-cards-db95d3c3fc) · `wiki/topics/flip-cards.md`
- [Topic page-builder](#page-builder-2d2ad31850) · `wiki/topics/page-builder.md`
- [Topic ui-module](#ui-module-6785fca6c5) · `wiki/topics/ui-module.md`

<a id="naming-conventions-9513d1ed8d"></a>

## naming conventions

Fonte `best-practices/naming-conventions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "naming conventions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "naming conventions"
issues: []
discussions: []
status: draft
~~~

</details>

## Collegamenti tra versioni di naming-conventions.md
* [naming-conventions.md](../../../../../../docs/naming-conventions.md)
* [naming-conventions.md](../../xot/docs/naming-conventions.md)
* [naming-conventions.md](../../patient/docs/naming-conventions.md)


<a id="best-practices-85c42c903f"></a>

## best practices

Fonte `best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "best practices"
issues: []
discussions: []
status: draft
~~~

</details>

# Best Practices UI

## Principi Generali

### 1. Consistenza
- Utilizzare componenti standard
- Mantenere uno stile uniforme
- Seguire le convenzioni di naming
- Riutilizzare pattern comuni

### 2. Accessibilità
- Supportare la navigazione da tastiera
- Utilizzare attributi ARIA
- Mantenere contrasto adeguato
- Fornire testi alternativi

### 3. Performance
- Ottimizzare il caricamento
- Minimizzare le dipendenze
- Utilizzare lazy loading
- Implementare caching

### 4. Responsive Design
- Mobile-first approach
- Breakpoint standard
- Layout fluidi
- Testing multi-device

## Sviluppo Componenti

### 1. Struttura
```php
class CustomComponent extends Component
{
    // Proprietà pubbliche con type hint
    public string $label;
    public ?string $hint = null;

    // Proprietà private per stato interno
    private bool $isLoading = false;

    // Metodi pubblici con return type
    public function render(): View
    {
        return view('ui::components.custom');
    }
}
```

### 2. Template
```blade
<div class="custom-component">
    {{-- Utilizzare slot nominati --}}
    <div class="header">
        {{ $header ?? '' }}
    </div>

    {{-- Gestire stati condizionali --}}
    <div class="content {{ $isLoading ? 'loading' : '' }}">
        {{ $slot }}
    </div>

    {{-- Fornire fallback --}}
    <div class="footer">
        {{ $footer ?? 'Default Footer' }}
    </div>
</div>
```

### 3. Stili
```scss
// Utilizzare BEM naming
.custom-component {
    &__header { }
    &__content { }
    &__footer { }

    // Stati
    &--loading { }
    &--disabled { }

    // Varianti
    &--primary { }
    &--secondary { }
}
```

## Form Components

### 1. Validazione
```php
// Definire regole di validazione
public array $rules = [
    'email' => ['required', 'email'],
    'password' => ['required', 'min:8'],
];

// Messaggi personalizzati
public array $messages = [
    'email.required' => 'trans.validation.email.required',
];
```

### 2. Eventi
```php
// Emettere eventi standard
$this->emit('saved');
$this->emit('deleted', $id);

// Ascoltare eventi
protected $listeners = [
    'refresh' => '$refresh',
];
```

### 3. Loading States
```php
// Gestire stati di caricamento
public function save()
{
    $this->loading = true;
    // ...
    $this->loading = false;
}
```

## Table Components

### 1. Configurazione
```php
// Definire colonne in modo chiaro
protected function getColumns(): array
{
    return [
        Column::make('name')->sortable()->searchable(),
        Column::make('email')->searchable(),
    ];
}

// Configurare filtri
protected function getFilters(): array
{
    return [
        Filter::make('active')->query(fn ($query) => $query->where('active', true)),
    ];
}
```

### 2. Actions
```php
// Definire azioni in modo modulare
protected function getActions(): array
{
    return [
        Action::make('edit')->visible(fn ($record) => $this->can('edit', $record)),
        Action::make('delete')->requiresConfirmation(),
    ];
}
```

## Chart Components

### 1. Dati
```php
// Formattare dati in modo standard
protected function getData(): array
{
    return [
        'labels' => ['Gen', 'Feb', 'Mar'],
        'datasets' => [
            [
                'label' => 'Vendite',
                'data' => [10, 20, 30],
            ],
        ],
    ];
}
```

### 2. Opzioni
```php
// Configurare opzioni in modo chiaro
protected function getOptions(): array
{
    return [
        'responsive' => true,
        'maintainAspectRatio' => false,
        'plugins' => [
            'legend' => [
                'position' => 'bottom',
            ],
        ],
    ];
}
```

## Testing

### 1. Unit Tests
```php
public function test_component_renders()
{
    $component = Livewire::test(CustomComponent::class);
    $component->assertSee('Expected Content');
}
```

### 2. Browser Tests
```php
public function test_component_interaction()
{
    $this->browse(function (Browser $browser) {
        $browser->visit('/page')
            ->click('@button')
            ->assertSee('Result');
    });
}
```

## Documentazione

### 1. PHPDoc
```php
/**
 * Componente per la gestione di form avanzati.
 *
 * @property string $label Label del componente
 * @property string|null $hint Suggerimento opzionale
 *
 * @method void save() Salva i dati del form
 * @method void reset() Resetta il form
 */
class AdvancedForm extends Component
```

### 2. README
- Descrizione chiara
- Esempi di utilizzo
- Configurazioni disponibili
### Versione HEAD

- Breaking changes
## Collegamenti tra versioni di best-practices.md
* [best-practices.md](docs/tecnico/filament/best-practices.md)
* [best-practices.md](../../../xot/docs/laraxot/best-practices.md)
* [best-practices.md](../../../ui/docs/best-practices.md)
* [best-practices.md](../../../../themes/one/docs/best-practices.md)

### Versione Incoming

- Breaking changes

---
# Best Practices UI

## Principi Generali

### 1. Consistenza
- Utilizzare componenti standard
- Mantenere uno stile uniforme
- Seguire le convenzioni di naming
- Riutilizzare pattern comuni

### 2. Accessibilità
- Supportare la navigazione da tastiera
- Utilizzare attributi ARIA
- Mantenere contrasto adeguato
- Fornire testi alternativi

### 3. Performance
- Ottimizzare il caricamento
- Minimizzare le dipendenze
- Utilizzare lazy loading
- Implementare caching

### 4. Responsive Design
- Mobile-first approach
- Breakpoint standard
- Layout fluidi
- Testing multi-device

## Sviluppo Componenti

### 1. Struttura
```php
class CustomComponent extends Component
{
    // Proprietà pubbliche con type hint
    public string $label;
    public ?string $hint = null;

    // Proprietà private per stato interno
    private bool $isLoading = false;

    // Metodi pubblici con return type
    public function render(): View
    {
        return view('ui::components.custom');
    }
}
```

### 2. Template
```blade
<div class="custom-component">
    {{-- Utilizzare slot nominati --}}
    <div class="header">
        {{ $header ?? '' }}
    </div>

    {{-- Gestire stati condizionali --}}
    <div class="content {{ $isLoading ? 'loading' : '' }}">
        {{ $slot }}
    </div>

    {{-- Fornire fallback --}}
    <div class="footer">
        {{ $footer ?? 'Default Footer' }}
    </div>
</div>
```

### 3. Stili
```scss
// Utilizzare BEM naming
.custom-component {
    &__header { }
    &__content { }
    &__footer { }

    // Stati
    &--loading { }
    &--disabled { }

    // Varianti
    &--primary { }
    &--secondary { }
}
```

## Form Components

### 1. Validazione
```php
// Definire regole di validazione
public array $rules = [
    'email' => ['required', 'email'],
    'password' => ['required', 'min:8'],
];

// Messaggi personalizzati
public array $messages = [
    'email.required' => 'trans.validation.email.required',
];
```

### 2. Eventi
```php
// Emettere eventi standard
$this->emit('saved');
$this->emit('deleted', $id);

// Ascoltare eventi
protected $listeners = [
    'refresh' => '$refresh',
];
```

### 3. Loading States
```php
// Gestire stati di caricamento
public function save()
{
    $this->loading = true;
    // ...
    $this->loading = false;
}
```

## Table Components

### 1. Configurazione
```php
// Definire colonne in modo chiaro
protected function getColumns(): array
{
    return [
        Column::make('name')->sortable()->searchable(),
        Column::make('email')->searchable(),
    ];
}

// Configurare filtri
protected function getFilters(): array
{
    return [
        Filter::make('active')->query(fn ($query) => $query->where('active', true)),
    ];
}
```

### 2. Actions
```php
// Definire azioni in modo modulare
protected function getActions(): array
{
    return [
        Action::make('edit')->visible(fn ($record) => $this->can('edit', $record)),
        Action::make('delete')->requiresConfirmation(),
    ];
}
```

## Chart Components

### 1. Dati
```php
// Formattare dati in modo standard
protected function getData(): array
{
    return [
        'labels' => ['Gen', 'Feb', 'Mar'],
        'datasets' => [
            [
                'label' => 'Vendite',
                'data' => [10, 20, 30],
            ],
        ],
    ];
}
```

### 2. Opzioni
```php
// Configurare opzioni in modo chiaro
protected function getOptions(): array
{
    return [
        'responsive' => true,
        'maintainAspectRatio' => false,
        'plugins' => [
            'legend' => [
                'position' => 'bottom',
            ],
        ],
    ];
}
```

## Testing

### 1. Unit Tests
```php
public function test_component_renders()
{
    $component = Livewire::test(CustomComponent::class);
    $component->assertSee('Expected Content');
}
```

### 2. Browser Tests
```php
public function test_component_interaction()
{
    $this->browse(function (Browser $browser) {
        $browser->visit('/page')
            ->click('@button')
            ->assertSee('Result');
    });
}
```

## Documentazione

### 1. PHPDoc
```php
/**
 * Componente per la gestione di form avanzati.
 *
 * @property string $label Label del componente
 * @property string|null $hint Suggerimento opzionale
 *
 * @method void save() Salva i dati del form
 * @method void reset() Resetta il form
 */
class AdvancedForm extends Component
```

### 2. README
- Descrizione chiara
- Esempi di utilizzo
- Configurazioni disponibili
### Versione HEAD

- Breaking changes
## Collegamenti tra versioni di best-practices.md
* [best-practices.md](docs/tecnico/filament/best-practices.md)
* [best-practices.md](../../../xot/project_docs/laraxot/best-practices.md)
* [best-practices.md](../../../ui/project_docs/best-practices.md)
* [best-practices.md](../../../../themes/one/project_docs/best-practices.md)
* [best-practices.md](../../../xot/project_docs/laraxot/best-practices.md)
* [best-practices.md](../../../ui/project_docs/best-practices.md)
* [best-practices.md](../../../../themes/one/project_docs/best-practices.md)
* [best-practices.md](../../../xot/project_docs/laraxot/best-practices.md)
* [best-practices.md](../../../ui/project_docs/best-practices.md)
* [best-practices.md](../../../../themes/one/project_docs/best-practices.md)

### Versione Incoming

- Breaking changes

---


<a id="decision-log-bb8b5a454e"></a>

## Decision Log: UI

Fonte `decision-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Decision Log: UI"
type: note
status: draft
updated: 2026-10-08
tags: [docs, ui]
qmd: "decision log   ui ui"
~~~

</details>

# Decision Log: UI

A threaded, append-only record of decisions made across BMAD planning workflows.
Every later skill (brief, PRD, architecture, stories) appends here so the reasoning
behind the plan stays visible and consistent.

**How to use:** add a new entry at the top of the log (newest first). Never rewrite
or delete past entries: supersede them with a new entry that references the old one.

### 2026-10-14: Un solo ingresso del docs, README come identita' del modulo
- **Choose**: `00-INDEX.md` e' l'unico indice canonico del `docs/` di UI; `README.md` descrive identita', ownership, codice, quick start e limiti con dati verificati; gli indici di `wiki/` e `bmad/` restano come legacy, dichiarati tali.
- **Over**: Creare un `index.md` alla radice (vietato dal contratto) o riscrivere gli indici di `wiki/` e `bmad/`.
- **Because**: Il vecchio `00-INDEX.md` linkava `schema/`, che non esiste; i quattro indici di `wiki/` si contraddicevano (versione 2.3.0 mai dichiarata dal modulo).
- **Verifica**: conteggi da `find`/`ls` su `laravel/Modules/UI`, PHPStan `Modules/UI` exit 0, Pest 218 passati e 16 falliti (cause non indagate). Story: [2026-10-14-docs-ui-studio-e-ingressi](raccolta-storie-e-requisiti-parte-d.md#docs-ui-studio-e-ingressi-story-9d1056730c).

### 2026-10-08: Ripristino GetUserDataAction regredita dal re-import del 07/10
- **Choose**: Ripristinare `Actions/GetUserDataAction.php` dallo stato del monorepo al 06/10.
- **Over**: Tenere la versione del commit `c83cb5a03` (07/10 13:09, senza genitori, 3102 file).
- **Because**: Re-import da una copia vecchia; nessun commit successivo tocca il file. Criterio: contenuto attuale identico byte per byte a una versione più vecchia già sostituita; per ogni file controllata la storia completa (`--full-history`) per non perdere commit successivi.
- **Verifica**: `php -l`; PHPStan su `Modules` senza errori in UI; test prima/dopo identici.

### YYYY-MM-DD: Initial commit
- **Decision:** Initial BMAD documentation setup for UI module
- **Rationale:** Establish decision trail for module development
- **Made by:** bmad-init
- **Supersedes:** none


<a id="infolist-schema-guidelines-11229c5574"></a>

## infolist schema guidelines

Fonte `infolist-schema-guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "infolist schema guidelines"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "infolist schema guidelines"
issues: []
discussions: []
status: draft
~~~

</details>

# Linee Guida per l'Implementazione di getInfolistSchema

## Requisiti Fondamentali

La funzione `getInfolistSchema()` deve **sempre** restituire un array con chiavi di tipo stringa. Questo documento fornisce le linee guida per garantire un'implementazione corretta e coerente in tutto il progetto.

## Implementazione Corretta

### Struttura Base

L'unico approccio corretto per implementare `getInfolistSchema()` è utilizzare array associativi con chiavi di tipo stringa:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'id' => TextEntry::make('id'),
        'nome' => TextEntry::make('nome'),
        'email' => TextEntry::make('email'),
        // Altri componenti...
    ];
}
```

### Documentazione PHPDoc Corretta

Per PHPStan livello 9 e superiore, è fondamentale documentare correttamente il tipo di array restituito:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
```

## Esempi Pratici

### Struttura con Sezioni e Griglie

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'informazioni_personali' => Section::make('Informazioni Personali')
            ->schema([
                'grid0'=>Grid::make(['default' => 2])
                    ->schema([
                        'nome'=>TextEntry::make('nome')
                            ,
                        'cognome'=>TextEntry::make('cognome')
                            ,
                        'email'=>TextEntry::make('email')
                            ,
                        'telefono'=>TextEntry::make('telefono')
                            ,
                    ]),
            ]),

        'dettagli_account' => Section::make('Dettagli Account')
            ->schema([
                // Altri componenti...
            ]),
    ];
}
```

### Struttura con Componenti Personalizzati

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'info_personali' => Section::make('Informazioni Personali')
            ->schema([
                // Componenti per informazioni personali...
            ]),
        'dettagli_account' => Section::make('Dettagli Account')
            ->schema([
                // Componenti per dettagli account...
            ]),
        'preferenze' => Section::make('Preferenze')
            ->schema([
                // Componenti per preferenze...
            ]),
    ];
}
```

## Vantaggi dell'Uso di Chiavi di Tipo Stringa

1. **Accesso Diretto ai Componenti**: Le chiavi di tipo stringa consentono di accedere direttamente ai componenti dell'array
2. **Maggiore Leggibilità**: Il codice è più chiaro e facile da comprendere
3. **Prevenzione di Errori**: Evita problemi quando si accede ai componenti tramite chiave
4. **Compatibilità con PHPStan**: Aiuta a superare le verifiche di PHPStan di livello 9 e 10

## Casi Speciali

### Combinazione di Components e Layouts

Quando si utilizzano sia componenti di visualizzazione che componenti di layout (Section, Grid, etc.), è importante mantenere sempre chiavi di tipo stringa:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'identificativo' => TextEntry::make('id'),
        'informazioni' => Section::make('Informazioni')
            ->schema([
                // Componenti all'interno della sezione...
            ]),
    ];
}
```

### Array con Sezioni Generate Dinamicamente

Quando si generano sezioni dinamicamente, è importante assegnare chiavi stringa significative:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
public function getInfolistSchema(): array
{
    $sections = [];

    // Aggiungiamo dinamicamente le sezioni con chiavi stringa
    $sections['informazioni_base'] = Section::make('Informazioni Base')
        ->schema([
            // Componenti...
        ]);

    if ($this->record->hasDocuments()) {
        $sections['documenti'] = Section::make('Documenti')
            ->schema([
                // Componenti per documenti...
            ]);
    }

    return $sections;
}
```

## Migrando da Array Numerici ad Array Associativi

Se hai implementazioni esistenti che utilizzano array numerici, segui questi passaggi per correggerle:

1. Identifica tutti i componenti nell'array
2. Assegna a ciascun componente una chiave stringa significativa
3. Aggiorna il PHPDoc per specificare `@return array<string, \Filament\Infolists\Components\Component>`
4. Testa la vista per assicurarti che funzioni correttamente

### Prima:
```php
return [
    TextEntry::make('id'),
    TextEntry::make('nome'),
];
```

### Dopo:
```php
return [
    'id_entry' => TextEntry::make('id'),
    'nome_entry' => TextEntry::make('nome'),
];
```

## Migliori Pratiche

1. **Usa SEMPRE Chiavi di Tipo Stringa**: Non utilizzare mai array sequenziali con indici numerici impliciti
2. **Documentazione PHPDoc Accurata**: Specifica sempre `@return array<string, \Filament\Infolists\Components\Component>`
3. **Nomi Significativi per le Chiavi**: Scegli nomi di chiave che riflettano il contenuto o lo scopo del componente
4. **Rispetta la Struttura di Filament**: Segui le convenzioni di Filament per la struttura dei componenti

## Conclusione

Seguendo queste linee guida, garantirai un'implementazione corretta e coerente del metodo `getInfolistSchema()`, facilitando la manutenzione del codice e prevenendo errori di tipo rilevati da PHPStan. Ricorda: usa **sempre** chiavi di tipo stringa per gli array restituiti.
# Linee Guida per l'Implementazione di getInfolistSchema

## Requisiti Fondamentali

La funzione `getInfolistSchema()` deve **sempre** restituire un array con chiavi di tipo stringa. Questo documento fornisce le linee guida per garantire un'implementazione corretta e coerente in tutto il progetto.

## Implementazione Corretta

### Struttura Base

L'unico approccio corretto per implementare `getInfolistSchema()` è utilizzare array associativi con chiavi di tipo stringa:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'id' => TextEntry::make('id'),
        'nome' => TextEntry::make('nome'),
        'email' => TextEntry::make('email'),
        // Altri componenti...
    ];
}
```

### Documentazione PHPDoc Corretta

Per PHPStan livello 9 e superiore, è fondamentale documentare correttamente il tipo di array restituito:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
```

## Esempi Pratici

### Struttura con Sezioni e Griglie

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'informazioni_personali' => Section::make('Informazioni Personali')
            ->schema([
                'grid0'=>Grid::make(['default' => 2])
                    ->schema([
                        'nome'=>TextEntry::make('nome')
                            ,
                        'cognome'=>TextEntry::make('cognome')
                            ,
                        'email'=>TextEntry::make('email')
                            ,
                        'telefono'=>TextEntry::make('telefono')
                            ,
                    ]),
            ]),

        'dettagli_account' => Section::make('Dettagli Account')
            ->schema([
                // Altri componenti...
            ]),
    ];
}
```

### Struttura con Componenti Personalizzati

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'info_personali' => Section::make('Informazioni Personali')
            ->schema([
                // Componenti per informazioni personali...
            ]),
        'dettagli_account' => Section::make('Dettagli Account')
            ->schema([
                // Componenti per dettagli account...
            ]),
        'preferenze' => Section::make('Preferenze')
            ->schema([
                // Componenti per preferenze...
            ]),
    ];
}
```

## Vantaggi dell'Uso di Chiavi di Tipo Stringa

1. **Accesso Diretto ai Componenti**: Le chiavi di tipo stringa consentono di accedere direttamente ai componenti dell'array
2. **Maggiore Leggibilità**: Il codice è più chiaro e facile da comprendere
3. **Prevenzione di Errori**: Evita problemi quando si accede ai componenti tramite chiave
4. **Compatibilità con PHPStan**: Aiuta a superare le verifiche di PHPStan di livello 9 e 10

## Casi Speciali

### Combinazione di Components e Layouts

Quando si utilizzano sia componenti di visualizzazione che componenti di layout (Section, Grid, etc.), è importante mantenere sempre chiavi di tipo stringa:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'identificativo' => TextEntry::make('id'),
        'informazioni' => Section::make('Informazioni')
            ->schema([
                // Componenti all'interno della sezione...
            ]),
    ];
}
```

### Array con Sezioni Generate Dinamicamente

Quando si generano sezioni dinamicamente, è importante assegnare chiavi stringa significative:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
public function getInfolistSchema(): array
{
    $sections = [];

    // Aggiungiamo dinamicamente le sezioni con chiavi stringa
    $sections['informazioni_base'] = Section::make('Informazioni Base')
        ->schema([
            // Componenti...
        ]);

    if ($this->record->hasDocuments()) {
        $sections['documenti'] = Section::make('Documenti')
            ->schema([
                // Componenti per documenti...
            ]);
    }

    return $sections;
}
```

## Migrando da Array Numerici ad Array Associativi

Se hai implementazioni esistenti che utilizzano array numerici, segui questi passaggi per correggerle:

1. Identifica tutti i componenti nell'array
2. Assegna a ciascun componente una chiave stringa significativa
3. Aggiorna il PHPDoc per specificare `@return array<string, \Filament\Infolists\Components\Component>`
4. Testa la vista per assicurarti che funzioni correttamente

### Prima:
```php
return [
    TextEntry::make('id'),
    TextEntry::make('nome'),
];
```

### Dopo:
```php
return [
    'id_entry' => TextEntry::make('id'),
    'nome_entry' => TextEntry::make('nome'),
];
```

## Migliori Pratiche

1. **Usa SEMPRE Chiavi di Tipo Stringa**: Non utilizzare mai array sequenziali con indici numerici impliciti
2. **Documentazione PHPDoc Accurata**: Specifica sempre `@return array<string, \Filament\Infolists\Components\Component>`
3. **Nomi Significativi per le Chiavi**: Scegli nomi di chiave che riflettano il contenuto o lo scopo del componente
4. **Rispetta la Struttura di Filament**: Segui le convenzioni di Filament per la struttura dei componenti

## Conclusione

Seguendo queste linee guida, garantirai un'implementazione corretta e coerente del metodo `getInfolistSchema()`, facilitando la manutenzione del codice e prevenendo errori di tipo rilevati da PHPStan. Ricorda: usa **sempre** chiavi di tipo stringa per gli array restituiti.


<a id="index-f8a87b09f0"></a>

## UI Module Wiki Index

Fonte `llm-wiki/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI Module Wiki Index"
qmd: "ui llm wiki index md"
type: note
tags: [documentation]
~~~

</details>

# UI Module Wiki Index

> **Module**: UI
> **Purpose**: Module-specific knowledge catalog
> **Created**: 2026-04-15

---

## Concepts

_No concept pages created yet_

## Entities

_No entity pages created yet_

## Sources

_No source summaries created yet_

## Patterns

_No pattern pages created yet_

## Decisions

_No architecture decision records yet_

## Troubleshooting

_No troubleshooting pages created yet_

---

## Statistics

- **Total Pages**: 0
- **Last Ingestion**: None yet
- **Last Lint**: None yet

## Project Wiki Cross-References

### Related Project Concepts

- [Laraxot Architecture](../../docs/wiki/concepts/laraxot-architecture.md)
- [Actions Over Services](../../docs/wiki/concepts/0017-actions-over-services.md)
- [PHPStan Level 10](../../docs/wiki/concepts/phpstan-level10.md)

## Module's Role in Project

_UI provides specific functionality for the Laraxot ecosystem._

See project wiki for cross-module integration.


<a id="philosophy-7b0270b522"></a>

## UI Module Philosophy

Fonte `philosophy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui philosophy md"
module: UI
topic: PHILOSOPHY
canonical: ../../Lang/docs/philosophy-3.md
status: living-document
updated: "2026-09-06"
maintenance: Marco Sottana
~~~

</details>

# UI Module Philosophy

A design system is not a collection of components. It is a covenant about how an interface thinks.

This document captures the philosophical and technical foundations of the UI module. It is not a tutorial; it is the reasoning behind the constraints.

---

## Religione: The Non-Negotiable Dogmas

### 1. UI is Vocabulary, Not Clothing

The UI module defines **what exists** in the interface. The theme defines **how it appears**.

**The distinction is not academic.**

A component born in UI is portable: it can migrate to another project in the ecosystem. A component born in a theme is poisoned: it carries style assumptions that other projects do not share.

**The boundary is reusability, not convenience of the moment.**

Example: A `GroupColumn` Filament component is generic (UI). A button styled as "FixCity primary blue" is specific (Theme). Never extract the second into the first.

---

### 2. Unidirectional Dependency

The arrow points one direction:

```
Xot ← UI ← User, Activity, Notify, Tenant, Employee, Sixteen, Ptv, Seo, Geo
```

- **UI never depends on domain modules.** Not on `User`, not on `Tenant`, not on business logic.
- **Domain modules may depend on UI.** They import `GroupColumn`, `IconStateColumn`, custom form fields.
- **A component that knows what a Card is: that is UI.** A component that knows what a `Patient` Card is: that is `Ptv`, not UI.

If you write a component that performs a business operation (checks a user role, loads a patient, validates a tenant), it does not belong in UI.

---

### 3. Extract Only After Measuring Duplication

**Never extract in anticipation. Never assume reusability.**

The pattern is proven by repetition:

```bash
grep -rl "getTableColumns" laravel/Modules/*/app
```

Count the matches. If fewer than 2, leave it inline. If 3+, extract. The measurement prevents premature abstraction and the maintenance burden it carries.

**The trap is subtle.** A `Section` extracted without a default heading becomes a different component than the version it replaced. The heading disappears. No error. No log. Just silent failure.

---

### 4. Accessibility is the Highest Contribution

The UI module is published to a public administration portal in Italy. It has **legal obligations** under the Digital Accessibility Act (Legge 4/2004).

If accessibility lives in the components, it scales across every page and module that consumes them. If it lives in each page, it does not get built.

**Accessibility is not an afterthought.** It is the first filter for every component:

- WCAG 2.1 Level AA minimum
- ARIA attributes for screen readers
- Keyboard navigation (Tab, Enter, Escape, Arrow keys)
- Color contrast ratios ≥ 4.5:1
- Semantic HTML (button, link, form, heading hierarchy)
- Focus visible states

---

### 5. Type Safety is Non-Negotiable

**No string magic values.** No `if ($layout === 'list')`.

All state and selection use Enums:

```php
// ✅ CORRECT
if ($layout === TableLayoutEnum::LIST) { }

// ❌ WRONG
if ($layout === 'list') { }
```

Enums eliminate typos. They add IDE autocomplete. They document intent.

---

## Filosofia: The Founding Ideas

### Component Philosophy: Composition Over Inheritance

UI follows the principle of **composition by default, inheritance as a last resort.**

- **Blade components** are functions: they accept slots and props, they render a view.
- **Filament custom fields** extend `Filament\Forms\Components\Field`: single inheritance, no deep hierarchies.
- **Widgets** are self-contained pieces: they own their data, their state, their styling.

Every component answers: "Can this component exist independently?" If the answer is no, it is not a component—it is a fragment. Move it to a helper function or a trait.

---

### Styling Philosophy: Tailwind First, Custom CSS Last

**Tailwind CSS v4 is the law.** 90% of styling is Tailwind utilities. 10% is custom CSS for animations, complex effects, or theme-specific behavior.

**Never inline styles.** Never `style="color: red"`. Styles belong in Tailwind classes, which are compiled, tree-shaken, and responsive.

```blade
<!-- ✅ CORRECT -->
<div class="bg-blue-600 p-4 rounded-lg shadow-md text-white dark:bg-blue-900">
  <p class="text-lg font-semibold">Title</p>
</div>

<!-- ❌ WRONG -->
<div style="background-color: #2563eb; padding: 16px; border-radius: 8px;">
  <p style="font-size: 18px; font-weight: 600;">Title</p>
</div>
```

Why? Inline styles are not compiled. They are not responsive. They cannot be tree-shaken. They pollute markup.

---

### Localization Philosophy: Everything in Lang Files

**Zero hardcoded strings.** Not in PHP classes, not in Blade templates.

Every label, every button text, every heading belongs in translation files:

```php
// lang/it/widgets.php
return [
    'calendar' => [
        'heading' => 'Calendario',
        'no_events' => 'Nessun evento',
    ],
];

// lang/en/widgets.php
return [
    'calendar' => [
        'heading' => 'Calendar',
        'no_events' => 'No events',
    ],
];
```

Why? It enables true multilingua without recompilation. It creates a single source of truth. It scales.

---

### Filament Integration Philosophy: Composition, Not Reimplementation

**Never reimplement Filament components.** Never create a `CustomTextInput` that duplicates what `Filament\Forms\Components\TextInput` already does.

Instead:

1. **Extend when you add behavior.** `class SpecializedTextInput extends TextInput` adds validation, transforms data, or changes rendering.
2. **Compose when you combine components.** Use `ComponentContainer` or field groups to assemble complex forms.
3. **Create helpers when you simplify setup.** Macros like `Form::addressField()` reduce boilerplate without reimplementation.

---

### Testing Philosophy: Behavior, Not Implementation

Tests verify the contract, not the internals.

```php
// ✅ CORRECT: Test behavior
test('icon column renders status icon', function () {
    $component = Livewire::test(IconStateColumn::class, ['record' => $record])
        ->assertSee('ui-check'); // Observable outcome
});

// ❌ WRONG: Test implementation
test('icon column calls getIconName method', function () {
    $mock = Mockery::mock(...);
    $mock->shouldReceive('getIconName')->once();
    // Brittle; breaks on refactor
});
```

---

## Politica: The Rules and Constraints

### File Organization

```
Modules/UI/
├── app/
│   ├── Actions/                 # Queueable business logic
│   ├── Datas/                   # Spatie Data objects
│   ├── Enums/                   # Type-safe enumerations
│   ├── Filament/
│   │   ├── Actions/             # Filament actions
│   │   ├── Blocks/              # Page builder blocks
│   │   ├── Components/          # Custom field components
│   │   ├── Forms/Components/    # Form field wrappers
│   │   ├── Pages/               # Filament pages
│   │   ├── Resources/           # Filament resources
│   │   ├── Tables/Columns/      # Table column types
│   │   ├── Traits/              # Shared behavior
│   │   └── Widgets/             # Dashboard widgets
│   ├── Http/
│   │   ├── Controllers/         # HTTP controllers
│   │   ├── Livewire/            # Livewire components
│   │   └── Middleware/          # HTTP middleware
│   ├── Models/                  # Eloquent models (rare in UI)
│   ├── Services/                # Deprecated; use Actions instead
│   ├── Traits/                  # Shared component logic
│   ├── View/Components/         # Blade components
│   └── Providers/               # Service providers
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── docs/                        # This documentation
├── lang/                        # Translation files
│   ├── en/
│   └── it/
├── resources/
│   ├── css/
│   ├── svg/                     # SVG icons (ui- prefix)
│   └── views/
│       ├── components/          # Blade component views
│       ├── filament/            # Filament views
│       └── livewire/            # Livewire views
├── routes/
├── tests/
│   ├── Feature/
│   └── Unit/
├── README.md
└── CHANGELOG.md
```

(`ARCHITECTURE.md`, `TESTING.md`, `GETTING_STARTED.md` and `PHILOSOPHY.md` were moved from the module root into `docs/root-md-files/` and `docs/` proper; they are inside the collapsed `docs/` entry above.)

├── ARCHITECTURE.md

(`architecture.md`, `testing.md`, `GETTING_STARTED.md` and `PHILOSOPHY.md` were moved from the module root into `docs/root-md-files/` and `docs/` proper; they are inside the collapsed `docs/` entry above.)

├── architecture.md
└── CHANGELOG.md
```

---

### Blade Component Naming

All Blade components use the prefix `x-ui::ui.`:

```blade
<!-- ✅ CORRECT -->
<x-ui::ui.button label="Submit" color="primary" />
<x-ui::ui.card>...</x-ui::ui.card>
<x-ui::ui.modal open="true">...</x-ui::ui.modal>

<!-- ❌ WRONG: No prefix (collides with other packages) -->
<x-button label="Submit" />
<x-card>...</x-card>
```

The prefix prevents namespace collisions with Filament native components and third-party packages.

---

### Filament Component Registration

All Filament custom components extend native Filament classes:

```php
// ✅ CORRECT
namespace Modules\UI\Filament\Forms\Components;

use Filament\Forms\Components\Field;

final class AddressField extends Field
{
    protected string $view = 'ui::filament.forms.components.address';
}

// Registration via macro
Form::macro('addressField', fn() => AddressField::make('address'));

// Usage
$form->addressField()
    ->label('Address')
    ->required();

// ❌ WRONG: Custom class without inheritance
class AddressField
{
    public function render() { ... }
}
```

---

### Icon System

All icons live in `resources/svg/` and use the `ui-` prefix:

```
resources/svg/
├── login.svg
├── user.svg
├── settings.svg
├── trash.svg
└── ...
```

Icons are auto-registered by `UIServiceProvider`:

```php
// In Blade
@svg('ui-login', 'w-6 h-6 text-blue-500')

// In Filament forms
TextInput::make('email')->prefixIcon('ui-login')

// In Filament tables
TextColumn::make('name')->icon('ui-user')
```

SVG files should:

- Use `viewBox="0 0 24 24"` for consistency
- Use `stroke="currentColor"` to inherit color from context
- Include `aria-hidden="true"` for accessibility
- Be optimized (remove unnecessary attributes)

---

### Translation File Structure

Every module that contributes UI strings maintains translation files:

```
lang/
├── en/
│   ├── widgets.php
│   ├── forms.php
│   ├── tables.php
│   ├── blocks.php
│   └── messages.php
└── it/
    ├── widgets.php
    ├── forms.php
    ├── tables.php
    ├── blocks.php
    └── messages.php
```

Keys are hierarchical and descriptive:

```php
// lang/it/widgets.php
return [
    'calendar' => [
        'heading' => 'Calendario',
        'no_events' => 'Nessun evento trovato',
        'button.add' => 'Aggiungi evento',
    ],
    'stats_overview' => [
        'heading' => 'Panoramica Statistiche',
        'total_users' => 'Utenti totali',
    ],
];
```

---

### Enum Naming

Enum keys use `TitleCase`:

```php
enum TableLayoutEnum: string
{
    case LIST = 'list';
    case GRID = 'grid';
    case COMPACT = 'compact';
}

enum FieldTypeEnum: string
{
    case TEXT = 'text';
    case NUMBER = 'number';
    case SELECT = 'select';
    case DATE = 'date';
}
```

---

### PHPStan Compliance

All code must pass `PHPStan Level 10`:

```bash
./vendor/bin/phpstan analyse Modules/UI --memory-limit=-1
```

Verified: 2026-09-02, `[OK] No errors`.

---

## Scopo: Purpose and Scope

### Why UI Exists

UI is the shared vocabulary of the interface. It is the place where a block of markup or a set of fields stops being copied and becomes a word that all modules pronounce the same way.

**Measurement (2026-09-02):**

- 9 modules import UI (40 files)
- Most reused export: `Filament\Tables\Columns\GroupColumn` (29 files)
- Outgoing dependencies: 73 files to `Xot`, 1 file to `User`
- Incoming dependencies: correct (unidirectional arrow)
- Blade components: 243 components, 1 invoked from outside (correct isolation)

### What Belongs in UI

1. **Reusable form fields.** `AddressField`, `InlineDatePicker`, `OpeningHoursField`, `IconPicker`.
2. **Custom table columns.** `IconColumn`, `IconStateColumn`, `GroupColumn`, `SelectStateColumn`.
3. **Blade components.** Logo, Navbar, Sidebar, page layouts, blocks.
4. **Icons.** SVG system with automatic registration.
5. **Widgets.** Dashboard widgets, charts, stats.
6. **Traits and actions.** Shared component logic, data transformation.

### What Does NOT Belong in UI

1. **Theme and styling specifics.** Move to `Themes/`. (FixCity is blue? That is a theme choice.)
2. **Business logic.** `if ($user->isAdmin)` does not belong in a component.
3. **Domain models.** `App/Models/Patient`, `App/Models/Card`. These belong in their domain modules.
4. **Domain-specific form fields.** A field that knows what a `Patient` is: that is `Ptv`, not `UI`.
5. **Filament base classes.** These live in `Xot`, not `UI`.

---

## Zen: The Essence

The UI module is an exercise in **elegant constraint.**

### What Makes a Component Reusable

1. **It has no assumption about domain.** A `Card` component has no idea what a patient is.
2. **It has complete accessibility built in.** Not added later. Not optional. Wired from first line.
3. **It documents its contract.** PHPDoc blocks list all properties, return types, and examples.
4. **It is tested through its public API.** Tests verify behavior, not internals.
5. **It is extracted only after proven duplication.** Not in anticipation. Not for convenience.

### What Makes a Codebase Maintainable

1. **Clear boundaries.** Every file, every class, every function has one reason to change.
2. **Explicit dependencies.** Type hints, interfaces, and constructor injection make relationships clear.
3. **Honest naming.** `getGroupedUsers()` means grouped. `formatAsJson()` means JSON. No secrets.
4. **Minimal coupling.** A change in `Notify` should not require a change in `UI`.
5. **Comprehensive documentation.** Code is read more often than it is written.

---

## Librerie da Installare

These packages are required and already installed:

| Library | Version | Purpose |
|---|---|---|
| PHP | `^8.3` | Language runtime |
| Laravel | `^13.0` | Framework |
| Filament | `^5.0` | Admin UI framework |
| Tailwind CSS | `^4` | Utility-first CSS |
| Blade Icons | `^1.x` | SVG icon system |
| Livewire | `^3.x` | Real-time components |
| Pest | `^3.x` | Testing framework |
| PHPStan | `^max` | Static analysis |

No additional packages are recommended without explicit justification.

---

## Future Implementazioni

### Dark Mode (In Progress)

- [ ] Complete Tailwind dark mode configuration (`@media (prefers-color-scheme: dark)`)
- [ ] Test all components in both light and dark modes
- [ ] Update widget styles for dark mode
- [ ] Document color semantic tokens (not hex values)

### Animation System

- [ ] CSS animation library for page transitions
- [ ] Respect `prefers-reduced-motion` media query
- [ ] Microinteractions: loading states, success confirmations, error feedback
- [ ] Performance audit: use CSS animations, never JavaScript for UI transitions

### Accessibility Enhancements

- [ ] Complete WCAG 2.1 Level AAA audit
- [ ] Screen reader testing with NVDA and JAWS
- [ ] Keyboard navigation testing (Tab, Enter, Escape, Arrow keys)
- [ ] Form error messaging with ARIA live regions

### Chart Components

- [ ] Custom chart wrapper with data labels
- [ ] Ensure legends are keyboard accessible
- [ ] Tooltip accessibility
- [ ] Alternative text for charts (data table fallback)

### Documentation

- [ ] Visual component storybook (Blade component browser)
- [ ] Live examples with interactive toggles
- [ ] Copy-to-clipboard code snippets

---

## Competitors & Inspirations

### shadcn/ui

**Approach:** Component composition. Copy-paste components, no npm package.

**Inspiration:** Radical honesty about component ownership. No black-box library; every component is yours to modify.

**What we learn:** Composition patterns, documentation clarity, component testing strategies.

### Filament

**Approach:** Native Laravel admin UI. Extensions through inheritance and macros.

**Why we integrate:** Filament is the admin standard in Laravel. UI extends, never reimplements.

**What we learn:** Service provider patterns, form and table field architecture, widget structure.

### DaisyUI

**Approach:** Component classes built on Tailwind. Theme system via CSS variables.

**Inspiration:** Semantic naming, theme flexibility, accessibility defaults.

**What we learn:** Component layer on top of utilities, naming conventions, dark mode patterns.

### Mantine

**Approach:** React component library with comprehensive documentation.

**Inspiration:** Component API design, hooks patterns, accessibility documentation.

**What we learn:** API design principles (what methods are on a component?), testing strategies, documentation structure.

### Material Design

**Approach:** Design system with strict rules, comprehensive documentation.

**Inspiration:** Color semantic tokens, spacing scale, type system.

**What we learn:** Design system rigor, accessibility defaults, semantic color usage.

---

## Best Practices

### Component Development

1. **Start with the public API.** What will a developer call on this component? Design the method signatures before the internals.

2. **Document all properties with PHPDoc.** Every public property, every method parameter, every return type.

```php
/**
 * Form address field with autocomplete integration.
 *
 * @property string $name Field name
 * @property string|null $label Display label
 * @property bool $required Whether field is required
 * @property string|null $helperText Helper text below field
 *
 * @method self required(bool $condition = true) Mark as required
 * @method self disabled(bool $condition = true) Disable field
 */
final class AddressField extends Field
{
}
```

3. **Test through the public API, not internals.** Verify behavior, not implementation details.

4. **Provide sensible defaults.** A component should work out of the box for 80% of use cases.

5. **Use factory functions for test data.** Never `let` in setup. Always factory:

```php
// ✅ CORRECT
$user = User::factory()->create();
$user2 = User::factory()->admin()->create();

// ❌ WRONG
$users = [];
beforeEach(function () {
    global $users;
    $users[] = User::create([...]);
});
```

---

### Accessibility Guidelines

1. **Semantic HTML first.** Use `<button>` for buttons, not `<div>` with role="button".

2. **ARIA attributes for complex widgets.** `aria-label`, `aria-describedby`, `aria-live` for dynamic content.

3. **Keyboard navigation.** Every interactive element must be reachable by Tab. All functionality must be accessible without a mouse.

4. **Color contrast.** Foreground/background must meet WCAG AA (4.5:1 for text).

5. **Focus visible.** `:focus-visible` styles must be clear and distinctive.

6. **Alternative text.** All images must have alt text. SVG icons must have `aria-hidden="true"` or a label.

```blade
<!-- ✅ CORRECT -->
<button class="px-4 py-2 bg-blue-600 text-white rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400"
        aria-label="Submit form">
    {{ __('ui.forms.submit') }}
</button>

<!-- ❌ WRONG: No accessible focus, hardcoded text -->
<div onclick="handleSubmit()" style="cursor: pointer;">
    Submit
</div>
```

---

### Testing Guidelines

1. **Feature tests for component integration.** Does the form field work in a Filament resource?

2. **Unit tests for complex logic.** Does `GetAllIconsAction` correctly list all SVG files?

3. **Browser tests for interactions.** Does the modal open when the button is clicked?

```php
// Feature test: Component in context
test('address field renders in form', function () {
    $component = Livewire::test(CreateUserForm::class)
        ->assertSeeComponent(AddressField::class);
});

// Unit test: Business logic
test('get all icons returns correct prefix', function () {
    $icons = app(GetAllIconsAction::class)->execute();
    expect(array_keys($icons))
        ->toContain('ui');
});
```

---

### Documentation Guidelines

Every component must have:

1. **A purpose statement.** One sentence: what does this solve?

2. **Basic usage example.** Copy-paste code that works immediately.

3. **All properties and methods.** What can a developer do with this?

4. **Accessibility notes.** What did we do to make this accessible?

5. **Known limitations.** What can this NOT do?

```markdown
## AddressField

An address input field with Google Autocomplete integration.

### Usage

```php
AddressField::make('address')
    ->label('Address')
    ->required()
    ->placeholder('Enter address...')
```
```

---

## Bad Practices

### 1. Hardcoded Labels in Classes

```php
// ❌ WRONG
class CalendarWidget extends Widget
{
    protected static ?string $heading = 'Calendar'; // Hardcoded
}

// ✅ CORRECT
class CalendarWidget extends Widget
{
    protected static ?string $heading = null;
    // Loaded from lang/it/widgets.php: 'calendar.heading' => 'Calendario'
}
```

Why? Hardcoding prevents multilingua and centralizes text into a single source of truth.

---

### 2. Inline Styles in Templates

```blade
<!-- ❌ WRONG -->
<div style="color: red; font-size: 16px; margin: 8px;">
    Error message
</div>

<!-- ✅ CORRECT -->
<div class="text-red-600 text-base m-2">
    Error message
</div>
```

Why? Inline styles are not compiled, not tree-shaken, not responsive.

---

### 3. String Magic Values Instead of Enums

```php
// ❌ WRONG
if ($layout === 'list') {
    // Prone to typos: 'list', 'lst', 'List'?
}

// ✅ CORRECT
if ($layout === TableLayoutEnum::LIST) {
    // IDE autocomplete, compile-time checking, no typos
}
```

---

### 4. Duplicating Filament Native Components

```php
// ❌ WRONG: Reimplements TextInput
class CustomTextInput extends Component
{
    public function render() {
        // Duplicate Filament logic
    }
}

// ✅ CORRECT: Extends and specializes
class EmailInput extends \Filament\Forms\Components\TextInput
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->email()
            ->prefixIcon('ui-login');
    }
}
```

---

### 5. Mixing Logic and Presentation

```blade
<!-- ❌ WRONG: Logic in template -->
<div>
    @foreach ($users as $user)
        @if ($user->role === 'admin' && $user->is_active)
            <span>{{ strtoupper($user->name) }}</span>
        @endif
    @endforeach
</div>

<!-- ✅ CORRECT: Logic in PHP, template renders -->
<!-- Controller prepares $adminUsers -->
<div>
    @foreach ($adminUsers as $user)
        <span>{{ $user->name }}</span>
    @endforeach
</div>
```

---

### 6. ChartJS Without Data Labels

```php
// ❌ WRONG: Chart unreadable
ChartWidget::make([
    'datasets' => [
        [
            'label' => 'Revenue',
            'data' => [100, 200, 150],
            // Numbers visible only on hover
        ],
    ],
]);

// ✅ CORRECT: Labels visible for clarity
ChartWidget::make([
    'options' => [
        'plugins' => [
            'datalabels' => [
                'display' => true,
                'color' => '#000',
                'font' => ['weight' => 'bold'],
            ],
        ],
    ],
]);
```

---

### 7. Extracting Before Measuring Duplication

```php
// ❌ WRONG: Extracted after one use
class UserCardComponent extends Component { ... }
// Used only in UserProfile.php

// ✅ CORRECT: Extracted after 3+ uses
// grep -rl "user.*card" laravel/Modules/*/app shows 4 files
// Now extract: UserCardComponent
```

---

## False Friends: Gotchas and Traps

### Tailwind v3 vs v4

**Change:** Opacity syntax.

```tailwind
/* Tailwind v3 */
bg-blue-500/50 /* Unsupported in v4 */

/* Tailwind v4 */
bg-blue-500/50 /* Works; slash syntax is standard */
```

**Change:** `corePlugins` configuration.

```javascript
// Tailwind v3
module.exports = {
    corePlugins: {
        preflight: false, // Disables base styles
    },
};

// Tailwind v4
// corePlugins not supported; use @layer directives instead
@layer base {
    /* Custom base styles here */
}
```

---

### Dark Mode Configuration

**Trap:** Dark mode looks configured but doesn't work.

```css
/* ❌ WRONG: Assumes user system preference */
@media (prefers-color-scheme: dark) {
    /* Styles */
}

/* ✅ CORRECT: Class-based dark mode, manual toggle */
:root.dark {
    /* Styles */
}
```

The app must support manual dark mode toggle (not just system preference).

---

### Component Extraction Timing

**Trap:** Extract a component early to avoid repetition, then discover the use cases diverge.

```php
// ❌ WRONG: Extracted too early
class FormField extends Component
{
    public function render()
    {
        // Generic, but missing features some callers need
    }
}

// Later, 3 different variations exist
class EmailField extends FormField { ... }
class PhoneField extends FormField { ... }
class AddressField extends FormField { ... }

// ✅ CORRECT: Measure first
// grep -rl "form.*field" → 0 matches
// Leave inline for now
// 6 months later: grep -rl "form.*field" → 4 matches
// NOW extract with confidence
```

---

### Form Validation: Client vs Server

**Trap:** Assume client-side validation is enough.

```javascript
// ❌ WRONG: Only client validation
<input type="email" required>
// User can send raw HTTP request and bypass

// ✅ CORRECT: Server validation is law
// Client validation: UX improvement
// Server validation: security requirement
```

All form data must be validated on the server, always. Client validation is UX enhancement only.

---

### Icon Prefix Collisions

**Trap:** Custom icons shadow Filament native icons.

```blade
<!-- ❌ WRONG: No prefix -->
@svg('login') <!-- Ambiguous: which module? -->

<!-- ✅ CORRECT: Prefixed -->
@svg('ui-login') <!-- Clear: UI module -->
@svg('filament-login') <!-- Clear: Filament -->
```

---

### Widget Test Bootstrap

**Trap:** Widgets require full Laravel container to render.

```php
// ❌ WRONG: Widget test fails with BindingResolutionException
test('widget renders', function () {
    $widget = new CalendarWidget();
    $widget->render(); // View factory not available
});

// ✅ CORRECT: Use Livewire test harness
test('widget renders', function () {
    Livewire::test(CalendarWidget::class)
        ->assertSeeComponent(CalendarWidget::class);
});
```

---

### Blade Component Slot Defaults

**Trap:** Slot defaults in component view work in isolation but fail in production.

```php
// Component.php
// ❌ WRONG: No default provided in PHP
class Card extends Component { }

// component-view.blade.php
<!-- ❌ WRONG: Slot default in template is hidden -->
<div class="card">
    {{ $slot ?? 'Default Title' }}
</div>
```

Always provide defaults in the PHP class, not the view.

```php
// ✅ CORRECT
class Card extends Component
{
    public function __construct(
        public string $title = 'Untitled Card',
    ) {}
}
```

---

## Come Usarlo: Using UI Components

### In Blade Templates

```blade
<!-- Import UI namespace -->
<x-ui::ui.button
    label="Submit"
    color="primary"
    size="lg"
/>

<!-- With slots -->
<x-ui::ui.card>
    <x-slot name="header">
        <h2>{{ __('ui.forms.title') }}</h2>
    </x-slot>

    <p>Card content here</p>

    <x-slot name="footer">
        <x-ui::ui.button label="Close" wire:click="close" />
    </x-slot>
</x-ui::ui.card>

<!-- With conditional classes -->
<div class="p-4 @if ($isDanger) bg-red-100 @else bg-gray-100 @endif">
    Message
</div>
```

---

### In Filament Resources

```php
// Form fields
use Modules\UI\Filament\Forms\Components\AddressField;
use Modules\UI\Filament\Forms\Components\IconPicker;

Forms\Section::make('Contact')
    ->schema([
        AddressField::make('address')
            ->required(),
        IconPicker::make('icon')
            ->label(__('ui.forms.icon')),
    ])

// Table columns
use Modules\UI\Filament\Tables\Columns\GroupColumn;
use Modules\UI\Filament\Tables\Columns\IconStateColumn;

Tables\Columns\TextColumn::make('name')
    ->sortable()
    ->searchable(),

GroupColumn::make('tags')
    ->label(__('ui.tables.tags')),

IconStateColumn::make('status')
    ->label(__('ui.tables.status'))
```

---

### In Livewire Components

```php
namespace App\Livewire;

use Livewire\Component;
use Modules\UI\Actions\GetAllIconsAction;

class IconSelector extends Component
{
    public array $icons = [];

    public function mount()
    {
        $this->icons = app(GetAllIconsAction::class)->execute();
    }

    public function render()
    {
        return view('livewire.icon-selector');
    }
}
```

---

### Icon Usage

```blade
<!-- In Blade templates -->
@svg('ui-login', 'w-6 h-6 text-blue-500')
@svg('ui-check', ['class' => 'w-4 h-4', 'aria-hidden' => 'true'])

<!-- In Filament forms -->
TextInput::make('email')
    ->prefixIcon('ui-login')
    ->suffixIcon('ui-google')

<!-- In Filament tables -->
TextColumn::make('status')
    ->icon('ui-check')
    ->color('success')

<!-- In Filament actions -->
Action::make('login')
    ->icon('ui-login')
    ->url('/login')
```

---

## Come Installarlo: Installation and Setup

### Already Installed

The UI module is already part of the Laravel project structure:

```bash
laravel/Modules/UI/
```

No separate composer package installation is needed.

---

### Enable the Module

```bash
php artisan module:enable UI
```

---

### Publish Assets (if needed)

```bash
php artisan vendor:publish --provider="Modules\UI\Providers\UIServiceProvider"
```

---

### Register Blade Components (auto)

Blade components are auto-discovered via the service provider:

```php
// UIServiceProvider automatically registers x-ui:: components
// No manual registration needed
```

---

### Configure Tailwind (already done)

Tailwind configuration already includes UI module paths:

```javascript
// tailwind.config.js
content: [
    './laravel/Modules/UI/resources/views/**/*.blade.php',
    './laravel/Modules/*/resources/views/**/*.blade.php',
]
```

---

### Build CSS

```bash
npm run build
```

For development with watch:

```bash
npm run dev
```

---

### Test Installation

```bash
php artisan tinker
>>> app('blade-icons')->getRegisteredSets()
# Should show: ['ui' => [...], ...]

>>> @svg('ui-login')
# Should render login icon
```

---

## Coverage Analysis

### Test Status (2026-09-02)

```
Tests:    76 failed, 1 risky, 39 skipped, 42 passed (90 assertions)
Duration: 33.74s
```

### Failures Breakdown

**Widget Bootstrap Issues (76 failing tests)**

The majority of failures stem from widget test setup:

```
BindingResolutionException: Target [Illuminate\Contracts\View\Factory] is not instantiable
```

Widgets require full Laravel container to render. Unit tests fail because view factory is not bound. Solution: migrate to Livewire::test() harness.

---

### Passing Tests (42 tests)

Core functionality tests pass:

- Icon system tests
- Action tests (GetAllIconsAction)
- Data transformation tests
- Basic component tests

---

### Static Analysis

**PHPStan Level 10:** `[OK] No errors` (verified 2026-09-02)

---

### Coverage Gaps

- Widget integration tests: low coverage
- Form field validation: incomplete
- Accessibility testing: none (manual audit needed)
- Chart component testing: none

---

### Recommended Coverage Improvements

1. **Convert widget unit tests to feature tests** using `Livewire::test()`.
2. **Add form field validation tests** for each custom field type.
3. **Add accessibility audit suite** using `axe-core` or similar.
4. **Add snapshot tests** for Blade component rendering.

---

## References and Links

### Core Documentation

- [README.md](../../README.md) — Module overview
- [ARCHITECTURE.md](./ARCHITECTURE.md) — System architecture
- [ARCHITECTURE.md](./ARCHITECTURE.md) — System architecture
- architecture.md — System architecture
- [ARCHITECTURE.md](./ARCHITECTURE.md) — System architecture
- [ARCHITECTURE.md](./ARCHITECTURE.md) — System architecture
- architecture.md — System architecture
- architecture.md — System architecture
- architecture.md — System architecture
- architecture.md — System architecture
- architecture.md — System architecture
- patterns.md — Design patterns and workflows
- [icon-system.md](icons/icon-system.md) — Icon system details

### Best Practices

- [best-practices-1.md](./best-practices-1.md) — Development best practices
- [naming-conventions-1.md](raccolta-funzionalita.md#documenti-condensati-a67bf47cb7) — Naming rules
- [module-icons-design-system.md](raccolta-interfaccia-parte-e.md#module-icons-design-system-9c1c64f095) — Icon design system

### Related Modules

- [Xot](../Xot/docs/) — Base classes and utilities
- [Themes/](../Themes/) — Styling and theming
- [User](../User/docs/) — User authentication and profiles

---

## Versioning and Maintenance

| Version | Date | Notes |
|---|---|---|
| 1.0 | 2026-09-06 | Philosophy document created |

**Next Review:** 2026-12-06

**Maintainer:** Marco Sottana

---

## Questions and Feedback

This philosophy is a living document. It will evolve as the system matures.

For questions, clarifications, or philosophical debates, consult the related documentation files or propose changes through the standard review process.

Remember: **A design system is not a collection of components. It is a covenant about how an interface thinks.**


<a id="carousel-slider-c0c9c00f49"></a>

## carousel slider

Fonte `wiki/_integration/carousel_slider.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "carousel slider"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "carousel slider"
issues: []
discussions: []
status: draft
~~~

</details>

# carousel_slider

<!-- Contenuto migrato da _docs/carousel_slider.txt -->

https://www.embla-carousel.com/examples/predefined/



https://tw-elements.com/docs/standard/components/carousel/

https://keen-slider.io/examples

https://thefullstack.network/u/MananTank/project/blaze-slider-the-fastest-slider-library


<a id="changelog-d4dd13f6e7"></a>

## Changelog

Fonte `wiki/_integration/changelog.md`

# Changelog

Tutte le variazioni importanti di UI saranno generate automaticamente da semantic-release.


<a id="chunk-7d1aafa695"></a>

## chunk

Fonte `wiki/_integration/chunk.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "chunk"
type: concept
tags: [chunk]
created: 2026-07-14
updated: 2026-07-14
qmd: "chunk chunk"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./api.md"
  - "./blocks.md"
  - "./carousel-slider-1.md"
  - "./carousel-slider.md"
  - "./ci.md"
  - "./custom-firm-fields-1.md"
  - "./custom-firm-fields.md"
  - "./custom-theme-1.md"
status: draft
~~~

</details>

# chunk

<!-- Contenuto migrato da _docs/chunk.txt -->

https://github.com/owainjones74/filament-chunked-file-uploads/tree/main


<a id="custom-firm-fields-ceb080fd9f"></a>

## custom firm fields

Fonte `wiki/_integration/custom_firm_fields.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "custom firm fields"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "custom firm fields"
issues: []
discussions: []
status: draft
~~~

</details>

# custom_firm_fields

<!-- Contenuto migrato da _docs/custom_firm_fields.txt -->

https://github.com/tanthammar/filament-extras


//--- with nested ?
https://github.com/saade/filament-extra


https://laracasts.com/discuss/channels/livewire/laravel-filament-custom-field-call-function


<a id="eav-13f5c38b39"></a>

## eav

Fonte `wiki/_integration/eav.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "eav"
type: concept
tags: [eav]
created: 2026-07-14
updated: 2026-07-14
qmd: "eav eav"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./api.md"
  - "./blocks.md"
  - "./carousel-slider-1.md"
  - "./carousel-slider.md"
  - "./chunk.md"
  - "./ci.md"
  - "./custom-firm-fields-1.md"
  - "./custom-firm-fields.md"
status: draft
~~~

</details>

# eav

<!-- Contenuto migrato da _docs/eav.txt -->

https://github.com/yemenpoint/filament-custom-fields


<a id="global-search-c4fac6b418"></a>

## global search

Fonte `wiki/_integration/global-search.md`

https://github.com/spatie/laravel-searchable


<a id="media-f28288b82b"></a>

## media

Fonte `wiki/_integration/media.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "media"
type: concept
tags: [media]
created: 2026-07-14
updated: 2026-07-14
qmd: "media media"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./api.md"
  - "./blocks.md"
  - "./carousel-slider-1.md"
  - "./carousel-slider.md"
  - "./chunk.md"
  - "./ci.md"
  - "./custom-firm-fields-1.md"
  - "./custom-firm-fields.md"
status: draft
~~~

</details>

# media

<!-- Contenuto migrato da _docs/media.txt -->

https://naxon.dev/blog/laravel-media-library-load-only-1st-picture-efficiently

https://www.answeroverflow.com/m/1158821463168659496


<a id="page-builder-fd13c7bf8b"></a>

## page_builder

Fonte `wiki/_integration/page-builder.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "page_builder"
type: concept
tags: [page, builder]
created: 2026-07-14
updated: 2026-07-14
qmd: "page-builder page_builder"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./api.md"
  - "./blocks.md"
  - "./carousel-slider.md"
  - "./carousel-slider.md"
  - "./chunk.md"
  - "./ci.md"
  - "./custom-firm-fields.md"
  - "./custom-firm-fields.md"
status: draft
~~~

</details>

# page_builder
<!-- Contenuto migrato da _docs/page_builder.txt -->
https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891


<a id="page-builder-ae7d5fa67a"></a>

## page builder

Fonte `wiki/_integration/page_builder.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "page builder"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "page builder"
issues: []
discussions: []
status: draft
~~~

</details>

# page_builder

<!-- Contenuto migrato da _docs/page_builder.txt -->

https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891


<a id="qrcode-dfb81add7f"></a>

## qrcode

Fonte `wiki/_integration/qrcode.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "qrcode"
type: concept
tags: [qrcode]
created: 2026-07-14
updated: 2026-07-14
qmd: "qrcode qrcode"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./api.md"
  - "./blocks.md"
  - "./carousel-slider-1.md"
  - "./carousel-slider.md"
  - "./chunk.md"
  - "./ci.md"
  - "./custom-firm-fields-1.md"
  - "./custom-firm-fields.md"
status: draft
~~~

</details>

# qrcode

<!-- Contenuto migrato da _docs/qrcode.txt -->

https://github.com/tecnickcom/TCPDF

simplesoftwareio/simple-qrcode
https://laravel-news.com/package/simplesoftwareio-simple-qrcode

https://github.com/giauphan/laravel-qr-code


<a id="ai-methodologies-12cad6adbb"></a>

## ai methodologies

Fonte `wiki/ai-methodologies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: ai-methodologies
canonical: ../../../Themes/docs/shared-components/ai-methodologies.md
title: "ai methodologies"
type: note
status: stub
updated: 2026-10-08
tags: [docs, ui, wiki]
qmd: "ai methodologies ui"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/ai-methodologies.md


<a id="index-a9e785de64"></a>

## Commands Index

Fonte `wiki/commands/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Commands Index"
type: index
created: 2026-05-11
updated: 2026-05-11
tags: [commands, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
status: draft
qmd: "commands index ui"
~~~

</details>

# Commands Index

Le Commands progettuali vivono qui, nel wiki del Module **UI**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

## Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Commands wiki pertinente

## Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Commands specifica | `Read ../commands/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

## Note

- La sorgente di verita' per le Commands e' sempre il wiki locale
- Non embeddare Commands nei prompt di avvio
- Per Commands globali, consulta il [wiki root](../../docs/wiki/commands/index-2.md)

## Aggiungere una Nuova COMMANDS

1. Crea `../commands/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Commands e' ricorrente
4. Committa: `docs: add commands <nome>`


<a id="index-8b9cfb3d76"></a>

## concepts index — UI

Fonte `wiki/concepts/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui wiki concepts index md"
title: "concepts index — UI"
type: index
tags: [concepts, UI]
created: 2026-05-11
updated: 2026-05-11
~~~

</details>

# concepts Index — UI

Concetti specifici del modulo UI. Carica on-demand via `qmd search` o consulta il [trigger map root](/docs/wiki/rules/00-TRIGGER_MAP.md).

- `auth-register-focus-loss-overlay.md` — bug focus form registrazione causato da overlay header mobile fullscreen.


<a id="log-4440800135"></a>

## UI wiki log

Fonte `wiki/log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI wiki log"
type: log
status: active
created: 2026-10-14
updated: 2026-10-14
module: UI
tags: [ui, log, docs]
qmd: "ui wiki log docs studio ingressi"
~~~

</details>

# UI wiki log

Registro cronologico inverso. Esisteva solo come riferimento (`./log.md`) da `INDEX.md`, `overview.md` e `readme.md` di questa cartella,
senza il file. Le decisioni stanno in [decision-log](raccolta-conoscenza.md#decision-log-bb8b5a454e).

## 2026-10-14

Studio del modulo contro i docs (story [2026-10-14-docs-ui-studio-e-ingressi](raccolta-storie-e-requisiti-parte-d.md#docs-ui-studio-e-ingressi-story-9d1056730c)).

- `README.md` e `00-INDEX.md` riscritti con percorsi e conteggi verificati sul codice; il link a `schema/` (cartella inesistente alla
  radice di `docs/`) e' stato tolto.
- Codice: 17 colonne, 19 campi form, 14 blocchi, 12 widget, 6 Actions, 3 modelli piu' `BaseModel`; nessuna Resource CRUD; rotte vuote.
- PHPStan `Modules/UI` exit 0. Pest `Modules/UI/tests`: 218 passati, 16 falliti, 1 risky, 109 saltati (sqlite in memoria, 99 s).
- Link non risolti nel perimetro: 1522 eventi in 159 file (misura con `--busy-minutes 0`); 891 vengono da `_archive/INDEX.md`, un elenco
  generato che punta a sottocartelle che non esistono piu'.
- `bmad/architecture.md` e `wiki/purpose.md`: aggiunta in coda una verifica datata (la mappa del codice conteneva numeri e percorsi superati).
- `bmad/purpose.md` e `wiki/purpose.md` hanno lo stesso corpo (diff vuoto): il canonico e' quello in `wiki/`.
- Segnalato fuori perimetro: `laravel/Modules/UI/README.md` contiene marker di merge non risolti.


<a id="index-ea9abe25cb"></a>

## Memories Index

Fonte `wiki/memories/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Memories Index"
type: index
created: 2026-05-11
updated: 2026-05-11
tags: [memories, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
status: draft
qmd: "memories index ui"
~~~

</details>

# Memories Index

Le Memories progettuali vivono qui, nel wiki del Module **UI**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

## Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Memories wiki pertinente

## Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Memories specifica | `Read ../memories/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

## Note

- La sorgente di verita' per le Memories e' sempre il wiki locale
- Non embeddare Memories nei prompt di avvio
- Per Memories globali, consulta il [wiki root](../../docs/wiki/memories/index.md)

## Aggiungere una Nuova MEMORIES

1. Crea `../memories/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Memories e' ricorrente
4. Committa: `docs: add memories <nome>`


<a id="purpose-cdcef9b403"></a>

## UI: scopo del modulo e come raggiungerlo meglio

Fonte `wiki/purpose.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: scopo del modulo e come raggiungerlo meglio"
type: concept
status: active
created: 2026-09-02
tags: [ui, purpose, design-system, componenti, accessibilita, blade]
qmd: "ui scopo modulo design system componenti blade widget accessibilita agid coerenza visiva"
updated: 2026-09-02
issues:
  # DA CREARE: `gh` non autenticato: mai numeri inventati.
  # gh issue create --repo provtv/module_ui_fila5 --title "<argomento del file>"
  - "https://github.com/provtv/module_ui_fila5/issues/"
discussions:
  # DA CREARE: vedi sopra.
  - "https://github.com/provtv/module_ui_fila5/discussions/"
~~~

</details>

# UI: perche' esiste

## Lo scopo in una frase

**UI e' il vocabolario visivo condiviso: fa si' che la stessa cosa abbia lo stesso
aspetto e lo stesso comportamento in tutti i moduli, senza che nessuno debba
ricordarselo.**

## L'evidenza

- **Zero Resource, 11 Widget, 107 file PHP.** Non ha dominio: e' composto di pezzi che
  altri usano.
- 779 documenti in `docs/`: e' il quarto modulo per volume documentale. Sproporzionato
  rispetto al codice, e il segnale che qui si e' discusso molto.

## Perche' un modulo separato, e non "componenti nel tema"

Il tema decide **come appare** questo progetto. UI decide **cosa esiste** come mattone.
La distinzione conta:

- Un componente in UI e' riusabile in un altro progetto dell'ecosistema.
- Un componente nel tema e' legato a questo progetto.

Se un pezzo generico finisce nel tema, il progetto successivo lo riscrive. Se un pezzo
specifico finisce in UI, lo importa chi non lo vuole. **Il confine e' la riusabilita',
non la comodita' del momento.**

## Il criterio per estrarre un componente

Regola gia' fissata nel progetto e da tenere ferma: **si estrae solo dopo aver misurato
la duplicazione** (`grep -rl`), mai in previsione. Un componente creato per un solo
consumatore e' un'astrazione senza evidenza, e va mantenuta comunque.

Corollario verificato: una `Section` estratta senza heading di default **perde il
titolo** rispetto all'inline: regressione muta, nessun errore.

## Come raggiungerlo **meglio**

### 1. L'accessibilita' e' un requisito di legge, non una rifinitura

Un portale di pubblica amministrazione italiana e' soggetto agli obblighi di
accessibilita'. Se l'accessibilita' non e' nei componenti, va rifatta in ogni pagina -
cioe' non si fa.

**Azione:** ogni componente dichiara nel proprio doc il comportamento con tastiera, i
ruoli ARIA e il contrasto. E un test automatico di contrasto sui token di colore. E'
il contributo piu' alto che questo modulo puo' dare al progetto.

### 2. Serve una vetrina, non solo la documentazione

779 documenti e nessun posto dove **vedere** i componenti. Chi deve scegliere apre il
codice, non trova, e ne scrive uno nuovo: e' cosi' che nasce la duplicazione che il
modulo dovrebbe evitare.

**Azione:** una pagina catalogo (anche una Folio protetta) che renda ogni componente
nei suoi stati: normale, con errore, disabilitato, vuoto, in caricamento.

### 3. Gli stati "brutti" vanno progettati una volta per tutte

Vuoto, errore, caricamento, permesso negato: sono gli stati che ogni modulo reinventa
peggio.

**Azione:** un componente per ciascuno, e la regola che nessuna schermata li scriva a
mano. La qualita' percepita di un gestionale si misura li', non sul caso felice.

### 4. La parita' Forms ↔ Tables vale anche qui

La regola nata in Ptv: a ogni componente di form corrisponde una colonna che mostra lo
stesso concetto: e' una regola di **vocabolario**, e il vocabolario e' questo modulo.

**Azione:** dove UI offre un componente di input per un concetto ricorrente, offrire
anche la colonna corrispondente.

### 5. La documentazione va ridotta per essere usata

Come Xot, Notify e Activity: un `index.md` a una schermata, un canonico per argomento.

## Confini: cosa **non** appartiene a UI

- Il **tema** e le scelte cromatiche di questo progetto: `Themes/`.
- Qualunque **regola di dominio**. Un componente che sa cos'e' una scheda non e' un
  componente di UI: e' un componente di Ptv.
- Le **classi base Filament**: Xot.

## Collegamenti

- `laravel/Modules/Ptv/docs/form-column-parity.md`: la parita' come regola
- `docs/wiki/rules/filament-form-components-vocabulary.md`: quando estrarre
- `./architecture.md`: architettura tecnica del modulo (componenti, Filament, Blocks)

## Verifica del 2026-10-14

Il testo sopra non e' stato riscritto; i numeri e due collegamenti sono superati.

- "Zero Resource" e' ancora vero (`app/Filament/Resources/` ha solo `Pages/BaseListRecords.php`). I widget sono 12 (non 11) e i file PHP
  in `app/` 123 (non 107).
- I documenti in `docs/` sono 294 file `.md` (327 file in tutto), non 779: il riordino del 2026-10 ha ridotto il volume, ma 148 `.md`
  stanno ancora in `_archive/`.
- `./architecture.md` non esiste in `wiki/`; la mappa del codice e' [../bmad/architecture.md](raccolta-storie-e-requisiti.md#architecture-93fb08bfac).
- `laravel/Modules/Ptv/docs/form-column-parity.md`: il modulo Ptv non esiste in questo repo (moduli presenti: AI, Activity, Blog, Cms,
  Comment, Fixcity, Gdpr, Geo, Job, Lang, Media, Mobile, Notify, Rating, Seo, Tenant, UI, User, Xot).
- Dei punti "come raggiungerlo meglio" non risulta realizzato il catalogo dei componenti ne' un test automatico di contrasto sui token:
  nei test del modulo l'unico riferimento al contrasto e' un test in `DarkModeToggleTest`.
- Una copia identica di questo file e' `bmad/purpose.md`; il canonico e' questo.


<a id="readme-33175a5247"></a>

## LLM Wiki (module)

Fonte `wiki/readme.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "LLM Wiki (module)"
type: note
status: draft
created: 2026-04-21
updated: 2026-10-15
module: UI
tags: [docs, ui, wiki]
qmd: "llm wiki (module) ui"
~~~

</details>

# LLM Wiki (module)

Questa cartella contiene la wiki curata del modulo per uso LLM.

Usa `docs/` come sorgente raw e `docs/wiki/` come livello compilato/sintetico.

## Cosa mettere qui

- sintesi riusabili
- convenzioni e guardrail del modulo
- pagine indice e log cronologico

## Struttura consigliata

- `docs/raw/` sorgenti originali
- `docs/wiki/` pagine compilate per LLM
- `docs/wiki/index.md` indice
- `docs/wiki/log.md` log append-only

QMD: [https://github.com/tobi/qmd](https://github.com/tobi/qmd)
[![Module](https://img.shields.io/badge/Module-LLM Wiki (module)-8B0000.svg)]()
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
| 🇬🇧 Business card | [docs/readme-en.md](raccolta-storie-e-requisiti-parte-a.md#readme-en-c8f47ad8ea) |
| 📚 Wiki tecnica | [./docs/wiki/](../..) |

---

**Modulo** `UI` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


<a id="index-fb08723a83"></a>

## Rules Index

Fonte `wiki/rules/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rules Index"
type: index
created: 2026-05-11
updated: 2026-05-11
tags: [rules, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
qmd: "rules index ui"
status: superseded
superseded_by: INDEX.md
~~~

</details>

# Rules Index

Le Rules progettuali vivono qui, nel wiki del Module **UI**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

## Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Rules wiki pertinente

## Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Rules specifica | `Read ../rules/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

## Note

- La sorgente di verita' per le Rules e' sempre il wiki locale
- Non embeddare Rules nei prompt di avvio
- Per Rules globali, consulta il [wiki root](../../docs/wiki/rules/INDEX.md)

## Aggiungere una Nuova RULES

1. Crea `../rules/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Rules e' ricorrente
4. Committa: `docs: add rules <nome>`


<a id="scope-032bcfdd5f"></a>

## UI: Scopo modulo

Fonte `wiki/scope.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: Scopo modulo"
status: active
type: note
updated: 2026-10-08
tags: [docs, ui, wiki]
qmd: "scope ui"
~~~

</details>

SCOPO: componenti visuali, rendering block e primitive riusabili per temi/moduli. Contratti tra blocchi e temi, coerenza visiva. Nessun look-and-feel autonomo; dipende da Xot.


<a id="readme-36d59c1d1b"></a>

## Standard UI

Fonte `wiki/standards/readme.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Standard UI"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-15
module: UI
tags: [docs, ui, wiki]
qmd: "standard ui ui"
~~~

</details>

# Standard UI

Questo documento contiene gli standard specifici per il modulo UI.

## Componenti

### Nomenclatura
- Nome in PascalCase
- Prefisso `XotBase` per le classi base
- Suffisso `Component` per i componenti Blade
- Suffisso `Widget` per i widget Filament

### Struttura
```php
namespace Modules\UI\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class XotBaseButton extends Component
{
    public function __construct(
        public string $type = 'button',
        public ?string $color = null,
        public ?string $size = null,
        public bool $disabled = false
    ) {}

    public function render(): View
    {
        return view('ui::components.button');
    }
}
```

### Blade
- Utilizzare componenti Blade per tutto
- Evitare direttive personalizzate
- Mantenere la logica nel componente PHP
- Utilizzare slots per contenuto dinamico

### Stili
- Utilizzare Tailwind CSS
- Evitare CSS personalizzato
- Utilizzare variabili CSS per colori e dimensioni
- Mantenere la coerenza visiva

## Widgets Filament

### Nomenclatura
- Nome in PascalCase
- Suffisso `Widget`
- Prefisso `XotBase` per le classi base

### Struttura
```php
namespace Modules\UI\app\Filament\Widgets;

use Filament\Widgets\Widget;

class XotBaseStatsOverview extends Widget
{
    protected static string $view = 'ui::widgets.stats-overview';

    protected function getViewData(): array
    {
        return [
            'stats' => $this->getStats(),
        ];
    }
}
```

### Performance
- Ottimizzare le query
- Utilizzare cache quando appropriato
- Evitare N+1 query
- Lazy loading per dati pesanti

## Temi

### Struttura
- Un tema per tenant
- Estensione del tema base
- Override solo delle variabili necessarie
- Documentazione delle variabili disponibili

### Personalizzazione
- Utilizzare variabili CSS
- Mantenere la coerenza
- Documentare le personalizzazioni
- Testare su tutti i dispositivi

## Accessibilità

### Requisiti
- WCAG 2.1 AA compliance
- Supporto screen reader
- Navigazione da tastiera
- Contrasto sufficiente

### Testing
- Test automatici
- Test manuali
- Test con screen reader
- Test su diversi dispositivi

## Performance Frontend

### Ottimizzazioni
- Lazy loading immagini
- Code splitting
- Minificazione assets
- Cache browser

### Monitoring
- Core Web Vitals
- Performance budget
- Errori JavaScript
- Tempi di caricamento

[Indice UI](../../00-index.md)


<a id="ui-standards-884bf84567"></a>

## Standard UI

Fonte `wiki/standards/ui-standards.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Standard UI"
type: rule
tags: [standards]
created: 2026-07-14
updated: 2026-07-14
qmd: "ui-standards standard ui"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./accessibility.md"
  - "./auth-form-standards-1.md"
  - "./auth-form-standards.md"
  - "./form-standards-1.md"
  - "./form-standards.md"
  - "./performance.md"
status: draft
~~~

</details>

# Standard UI

## 🎨 Design System

### Colori
```scss
// Palette principale
$primary: #007bff;
$secondary: #6c757d;
$success: #28a745;
$danger: #dc3545;
$warning: #ffc107;
$info: #17a2b8;

// Gradienti
$gradient-primary: linear-gradient(135deg, $primary, darken($primary, 10%));
$gradient-success: linear-gradient(135deg, $success, darken($success, 10%));
```

### Tipografia
```scss
// Font stack
$font-family-base: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
$font-family-heading: 'Montserrat', $font-family-base;

// Scale
$font-size-base: 1rem;
$font-size-sm: 0.875rem;
$font-size-lg: 1.125rem;

// Pesanti
$font-weight-normal: 400;
$font-weight-medium: 500;
$font-weight-bold: 700;
```

### Spaziatura
```scss
// Scale
$spacer: 1rem;
$spacers: (
  0: 0,
  1: $spacer * 0.25,
  2: $spacer * 0.5,
  3: $spacer,
  4: $spacer * 1.5,
  5: $spacer * 3
);
```

## 📱 Componenti

### Bottoni
```html
<!-- Primario -->
<button class="btn btn-primary">
  <i class="fas fa-plus"></i>
  Aggiungi
</button>

<!-- Secondario -->
<button class="btn btn-secondary">
  <i class="fas fa-edit"></i>
  Modifica
</button>

<!-- Pericolo -->
<button class="btn btn-danger">
  <i class="fas fa-trash"></i>
  Elimina
</button>
```

### Form
```html
<!-- Input -->
<div class="form-group">
  <label for="email">Email</label>
  <input type="email" id="email" class="form-control" placeholder="Inserisci email">
  <small class="form-text text-muted">Non condivideremo mai la tua email</small>
</div>

<!-- Select -->
<div class="form-group">
  <label for="role">Ruolo</label>
  <select id="role" class="form-control">
    <option value="">Seleziona un ruolo</option>
    <option value="admin">Amministratore</option>
    <option value="user">Utente</option>
  </select>
</div>
```

### Card
```html
<div class="card">
  <div class="card-header">
    <h5 class="card-title">Titolo Card</h5>
  </div>
  <div class="card-body">
    <p class="card-text">Contenuto della card</p>
  </div>
  <div class="card-footer">
    <button class="btn btn-primary">Azione</button>
  </div>
</div>
```

## 🎨 Stati

### Hover
- Bottoni: `hover:bg-opacity-90`
- Links: `hover:text-primary-600`
- Cards: `hover:shadow-lg`

### Focus
- Input: `focus:ring-2 focus:ring-primary-500`
- Bottoni: `focus:outline-none focus:ring-2 focus:ring-primary-500`

### Disabled
- `opacity-50 cursor-not-allowed`

## 📱 Responsive Design

### Mobile First
```css
/* Base styles (mobile) */
.component {
  padding: 1rem;
}

/* Tablet */
@media (min-width: 768px) {
  .component {
    padding: 1.5rem;
  }
}

/* Desktop */
@media (min-width: 1024px) {
  .component {
    padding: 2rem;
  }
}
```

### Grid System
```html
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
  <div class="col-span-1">Item 1</div>
  <div class="col-span-1">Item 2</div>
  <div class="col-span-1">Item 3</div>
</div>
```

## 🔗 Collegamenti
- [Performance](./performance.md)
- [Accessibilità](./accessibility.md)
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)


<a id="00-index-8812cbd3f0"></a>

## Topic 00-index

Fonte `wiki/topics/00-index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic 00-index"
type: digest
status: active
qmd: "digest ceiling 100 00-index"
~~~

</details>

# Topic 00-index

Sintesi automatica di 4 documenti (chiave `00-index`).

## 📚 **Indice Documentazione Modulo UI**

_Fonte: `00-index.md`_

# 📚 **Indice Documentazione Modulo UI**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

## 🪮 Ponytail audit

- [ponytail-audit-over-engineering.md](./ponytail-audit-over-engineering.md)
- [wiki/concepts/ponytail-audit.md](./wiki/concepts/ponytail-audit.md)

## 🎯 **Lettura Essenziale**
1. [README.md](./README.md) - Design System e overview componenti.
2. [roadmap.md](./roadmap.md) - Evoluzione 2026: Tailwind v4 e Flux UI integration.
3. [philosophy.md](./philosophy.md) - "La Bellezza è Funzionale": filosofia del design in Laraxot.

## 🏗️ **Core Design System**
- 🎨 **[Layouts & Themes](./layouts-and-themes.md)** - Gestione dei temi per tenant e dark mode.
- 📐 **[Architecture Rules](./architecture.md)** - Regole per la creazione di nuovi componenti UI.
- 🖋️ **[Icon System](icons/icon-system.md)** - Integrazione di Blade Icons e set personalizzati.

## 🧱 **Componenti & Widget**
- 🧩 **[Blade Components](./blade-components.md)** - Libreria di componenti atomici riutilizzabili.
- ⚡ **[Filament Components](archive/filament-components-usage.md)** - Custom columns, fields e widgets per l'Admin Panel.
- 📍 **[Location Selector](./filament-components-location-studio.md)** - Componente avanzato per la selezione geografica.
- 🏛️ **[Design Comuni FAQ Components](./design-comuni-faq-components.md)** - Componenti UI per pagina FAQ (Accordion, Hero, Breadcrumb, Search) ✅ 90%

## 🏛️ **Design Comuni Italia - Replication**

### Documentazione UI

## Indice BMAD — UI

_Fonte: `bmad/00-index.md`_

# Indice BMAD — UI

- [Purpose](raccolta-funzionalita.md#documenti-condensati-a67bf47cb7)
- [Audit](./audit.md)
- [Audit dettagliato](./audits/ui-audit.md)
- [Piano di miglioramento](./piano-miglioramento.md)
- [Epic e story](./epics.md)
- [Decision log](./decision-log.md)
- [Brainstorming](./brainstorming.md)
- [Story audit modulo](stories/0015-module-bmad-audit-3.story.md)
- [ECC](../ecc/00-index.md)
- Purpose root
- Qualità PHPStan (SSoT root docs): [phpstan-corrections.md](../phpstan-corrections.md), [phpstan-fixes.md](../phpstan-fixes.md) — snapshot month = stub/`*-historical`

## UI Module - Roadmap

_Fonte: `roadmap/00-index.md`_

# UI Module - Roadmap

> Ecosistema UI Headless-first: Tailwind v4, Flux, Design Tokens.

## Indice

- [Visione](vision.md)
- [Fasi di sviluppo](phases.md)
- [Checklist qualità](quality.md)

## Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Accessibilità | Target WCAG 2.1 AA |
| Lighthouse | Target > 90 |

## Collegamenti

- 00-index modulo

## 📚 **Indice Documentazione Modulo UI**

_Fonte: `wiki/00-index.md`_

# 📚 **Indice Documentazione Modulo UI**

**Last Update**: 31 Gennaio 2026
**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

## 🎯 **Lettura Essenziale**
1. [README.md](./README.md) - Design System e overview componenti.
2. [roadmap.md](../roadmap.md) - Evoluzione 2026: Tailwind v4 e Flux UI integration.
3. [philosophy.md](./philosophy.md) - "La Bellezza è Funzionale": filosofia del design in Laraxot.

## 🏗️ **Core Design System**
- 🎨 **[Layouts & Themes](./layouts-and-themes.md)** - Gestione dei temi per tenant e dark mode.
- 📐 **[Architecture Rules](./architecture.md)** - Regole per la creazione di nuovi componenti UI.
- 🖋️ **[Icon System](../icons/icon-system.md)** - Integrazione di Blade Icons e set personalizzati.

## 🧱 **Componenti & Widget**
- 🧩 **[Blade Components](./blade-components.md)** - Libreria di componenti atomici riutilizzabili.
- ⚡ **[Filament Components](../archive/filament-components-usage.md)** - Custom columns, fields e widgets per l'Admin Panel.
- 📍 **[Location Selector](./filament-components-location-studio.md)** - Componente avanzato per la selezione geografica.

## 🛠️ **Integrazioni Tecniche**
- 🏗️ **[Tailwind v4 Upgrade](./filament-v4-theme-upgrade.md)** - Guida alla migrazione verso l'ultima versione di Tailwind.
- 🛣️ **[Folio & Volt Themes](../archive/struttura-themes-folio.md)** - Gestione dei temi nelle pagine Folio.
- 🧪 **[Table Layout Enum](./table-layout-enum-complete-guide.md)** - Standardizzazione dei layout tabelle.


<a id="custom-firm-339705cb3c"></a>

## Topic custom-firm

Fonte `wiki/topics/custom-firm.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic custom-firm"
type: digest
status: active
qmd: "digest ceiling 100 custom-firm"
~~~

</details>

# Topic custom-firm

Sintesi automatica di 4 documenti (chiave `custom-firm`).

## custom_firm_fields

_Fonte: `_integration/custom-firm-fields.md`_

# custom_firm_fields

<!-- Contenuto migrato da _docs/custom_firm_fields.txt -->

https://github.com/tanthammar/filament-extras

//--- with nested ?
https://github.com/saade/filament-extra

https://laracasts.com/discuss/channels/livewire/laravel-filament-custom-field-call-function

## Custom firm fields — risorse esterne

_Fonte: `custom-firm-fields-2.md`_

# Custom firm fields — risorse esterne

> Fonti raccolte durante lo studio dell'argomento. Una fonte vale quando la si
> collega a un punto del codice: leggila, poi trova dove è già applicata.

## Note

- //--- with nested ?

## Riferimenti

- <https://github.com/tanthammar/filament-extras>
- <https://github.com/saade/filament-extra>
- <https://laracasts.com/discuss/channels/livewire/laravel-filament-custom-field-call-function>

## custom_firm_fields

_Fonte: `wiki/_integration/custom-firm-fields-2.md`_

# custom_firm_fields

<!-- Contenuto migrato da _docs/custom_firm_fields.txt -->

https://github.com/tanthammar/filament-extras

//--- with nested ?
https://github.com/saade/filament-extra

https://laracasts.com/discuss/channels/livewire/laravel-filament-custom-field-call-function

## custom_firm_fields

_Fonte: `wiki/_integration/custom-firm-fields.md`_

# custom_firm_fields

<!-- Contenuto migrato da _docs/custom_firm_fields.txt -->

https://github.com/tanthammar/filament-extras

//--- with nested ?
https://github.com/saade/filament-extra

https://laracasts.com/discuss/channels/livewire/laravel-filament-custom-field-call-function


<a id="enum-select-f9bf336df6"></a>

## Topic enum-select

Fonte `wiki/topics/enum-select.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic enum-select"
type: digest
status: active
qmd: "digest ceiling 100 enum-select"
~~~

</details>

# Topic enum-select

Sintesi automatica di 5 documenti (chiave `enum-select`).

## enum-select

_Fonte: `prompts/enum-select.md`_

bmad-create-story Agisci come un senior Laravel engineer specializzato in Filament v5 e Livewire v4 e devi progettare e implementare da zero un componente riutilizzabile chiamato EnumSelect nel namespace Modules\UI\Filament\Forms\Components seguendo rigorosamente le best practices ufficiali e producendo codice production-ready ultra DRY, KISS e clean code; prima di scrivere codice devi studiare attentamente e usare come riferimento primario le fonti ufficiali verificate Filament v5 Select docs https://filamentphp.com/docs/5.x/forms/select
 Filament v5 custom fields https://filamentphp.com/docs/5.x/forms/custom-fields
 Filament v5 forms overview https://filamentphp.com/docs/5.x/forms/overview
 Livewire v4 JavaScript https://livewire.laravel.com/docs/4.x/javascript
 Livewire v4 properties https://livewire.laravel.com/docs/4.x/properties
 Livewire v4 wire:model https://livewire.laravel.com/docs/4.x/wire-model
 Tom Select docs https://tom-select.js.org/docs/
 e devi anche studiare repository e codice reale da cui prendere spunto come Filament core repository https://github.com/filamentphp/filament
 Laravel framework https://github.com/laravel/framework
 e cercare esempi reali di enum UI patterns con Filament e PHP backed enums; il tuo obiettivo è costruire un componente EnumSelect che estende Filament\Forms\Components\Select e che accetta direttamente una enum PHP backed tramite ->enum(MyEnum::class) eliminando boilerplate nei form e centralizzando tutta la logica di mapping valu

## Overview

_Fonte: `wiki/concepts/enum-select-best-practices.md`_

## Overview
`EnumSelect` è un componente riutilizzabile per enum PHP-backed in Filament v5.

## Best Practices
- **Extend `Select`** and keep the component thin; delegate label/icon handling to the enum.
- **Validate enum class** with `enum_exists` and `is_subclass_of(..., BackedEnum::class)`.
- **Support `HasLabel` / `HasIcon`** interfaces; fallback to `label()` / `icon()` methods, then to case name.
- **Enable HTML labels** only when needed via `htmlLabels()` – this automatically disables native select rendering.
- **Use lazy evaluation** (`$this->evaluate($this->enumClass)`) to allow closures.
- **Return empty array** for missing or non‑string enum class to avoid errors.

## Bad Practices
- Hard‑coding label strings inside the component.
- Directly accessing enum cases without validation (may throw errors for non‑backed enums).
- Adding view‑related logic inside the component; keep UI concerns in Blade templates.

## False Friends
- Using `enum(string $enum)` instead of allowing closures; this prevents dynamic enum resolution.
- Calling `$this->native(true)` after setting options – defeats the TOM‑Select HTML mode.
- Assuming `BackedEnum` implements `HasLabel`/`HasIcon`; always check with `instanceof`.

## References
- `bashscripts/ai/wiki/concepts/filament-widgets.md#filament5-section-namespace`
- `docs/wiki/concepts/filament5-infolist-wizard-summary.md`
- `memory/feedback_filament5_section_namespace.md`

## EnumSelect Component Specification

_Fonte: `wiki/concepts/enum-select-component.md`_

## EnumSelect Component Specification

A reusable Iron Select for PHP-backed enums in Filament v5.

**Key Features:**
- : Enums via `->enum(MyEnum::class)`
- : Handles HasLabel/HasIcon interfaces
- : Fallback labels/icons via case name
- : HTML support in labels
- : Tom Select compatibility

**Usage Example:**
```php
use Modules\UI\Filament\Forms\Components\EnumSelect;

EnumSelect::make('type_id')
    ->enum(TicketTypeEnum::class)
    ->required()
    ->searchable()
```

... (continued in next file)

## EnumSelect Contract And False Friends

_Fonte: `wiki/concepts/enum-select-contract-and-false-friends.md`_

# EnumSelect Contract And False Friends

## Context

Durante il lavoro su `Modules\UI\Filament\Forms\Components\EnumSelect` sono emersi errori runtime e di compatibilita' con Filament:

- signature incompatibile di `make()`
- problemi di autoload PSR-4
- rischio di override con visibilita' incompatibile rispetto ai metodi parent

Questa pagina fissa il contratto minimo del componente.

## Best Practices

- Estendere `Filament\Forms\Components\Select` mantenendo compatibilita' totale con la API parent.
- Dichiarare `public static function make(?string $name = null): static`.
- Mantenere **identica** la firma di `enum()` al parent Filament: `enum(string|Closure|null $enum): static`.
- Validare sempre che la classe passata a `->enum()` sia una backed enum esistente.
- Centralizzare nel componente la trasformazione `case -> value/label/icon`.
- Usare fallback deterministici per label e icona:
  - `HasLabel` / `HasIcon` se implementati
  - `label()` / `icon()` se esistono
  - `name` del case come fallback finale
- Tenere il componente DRY: i form devono solo dichiarare `->enum(MyEnum::class)`.
- Prima di chiamare `tryFrom()`, filtrare esplicitamente il valore su `int|string`.
- Usare annotazioni di tipo (`class-string<BackedEnum>`) dove PHPStan non riesce a inferire il contratto.

## Bad Practices

## Overview

_Fonte: `wiki/concepts/enum-select-usage.md`_

## Overview
`EnumSelect` is a reusable Iron Select for PHP-backed enums in Filament v5.

**Key Features:**
- : Enums via `->enum(MyEnum::class)`
- : Handles HasLabel/HasIcon interfaces
- : Fallback labels/icons via case name
- : HTML support in labels
- : Tom Select compatibility

**Usage Example:**
```php
use Modules\UI\Filament\Forms\Components\EnumSelect;
use App\Enums\TicketTypeEnum;

EnumSelect::make('type_id')
    ->enum(TicketTypeEnum::class)
    ->required()
    ->searchable()
    ->preload();
```

## Icon Support
If your enum implements `Filament\Support\Contracts\HasIcon`, you can enable icons:
```php
EnumSelect::make('status')
    ->enum(StatusEnum::class)
    ->icons()
    ->htmlLabels(); // required for icon HTML rendering

```


<a id="flip-cards-db95d3c3fc"></a>

## Topic flip-cards

Fonte `wiki/topics/flip-cards.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic flip-cards"
type: digest
status: active
qmd: "digest ceiling 100 flip-cards"
~~~

</details>

# Topic flip-cards

Sintesi automatica di 3 documenti (chiave `flip-cards`).

## flip_cards

_Fonte: `_integration/flip-cards.md`_

# flip_cards

<!-- Contenuto migrato da _docs/flip_cards.txt -->

https://github.com/Mridul2820/css-js/tree/master/CSS-Projects/3d-responsive-flip-card-effect

https://codepen.io/desandro/pen/LmWozd

https://codepen.io/riizkyyrmdnn/pen/dyaKgxJ

https://dev.to/adetutu/how-to-design-a-css-card-flip-animation-creating-flipping-cards-on-hover-5ha6

https://www.smashingmagazine.com/2020/02/magic-flip-cards-common-sizing-problem/

https://helpcenter.flourish.studio/hc/en-us/articles/8761537838095-How-to-create-flip-cards-with-custom-HTML
# flip_cards

<!-- Contenuto migrato da _docs/flip_cards.txt -->

https://github.com/Mridul2820/css-js/tree/master/CSS-Projects/3d-responsive-flip-card-effect

https://codepen.io/desandro/pen/LmWozd

https://codepen.io/riizkyyrmdnn/pen/dyaKgxJ

https://dev.to/adetutu/how-to-design-a-css-card-flip-animation-creating-flipping-cards-on-hover-5ha6

https://www.smashingmagazine.com/2020/02/magic-flip-cards-common-sizing-problem/

## Flip cards — risorse esterne

_Fonte: `flip-cards.md`_

# Flip cards — risorse esterne

> Fonti raccolte durante lo studio dell'argomento. Una fonte vale quando la si
> collega a un punto del codice: leggila, poi trova dove è già applicata.

## Riferimenti

- <https://github.com/Mridul2820/css-js/tree/master/CSS-Projects/3d-responsive-flip-card-effect>
- <https://codepen.io/desandro/pen/LmWozd>
- <https://codepen.io/riizkyyrmdnn/pen/dyaKgxJ>
- <https://dev.to/adetutu/how-to-design-a-css-card-flip-animation-creating-flipping-cards-on-hover-5ha6>
- <https://www.smashingmagazine.com/2020/02/magic-flip-cards-common-sizing-problem/>
- <https://helpcenter.flourish.studio/hc/en-us/articles/8761537838095-How-to-create-flip-cards-with-custom-HTML>

## flip_cards

_Fonte: `wiki/_integration/flip-cards.md`_

# flip_cards

<!-- Contenuto migrato da _docs/flip_cards.txt -->

https://github.com/Mridul2820/css-js/tree/master/CSS-Projects/3d-responsive-flip-card-effect

https://codepen.io/desandro/pen/LmWozd

https://codepen.io/riizkyyrmdnn/pen/dyaKgxJ

https://dev.to/adetutu/how-to-design-a-css-card-flip-animation-creating-flipping-cards-on-hover-5ha6

https://www.smashingmagazine.com/2020/02/magic-flip-cards-common-sizing-problem/

https://helpcenter.flourish.studio/hc/en-us/articles/8761537838095-How-to-create-flip-cards-with-custom-HTML


<a id="page-builder-2d2ad31850"></a>

## Topic page-builder

Fonte `wiki/topics/page-builder.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic page-builder"
type: digest
status: active
qmd: "digest ceiling 100 page-builder"
~~~

</details>

# Topic page-builder

Sintesi automatica di 3 documenti (chiave `page-builder`).

## page_builder

_Fonte: `_integration/page-builder.md`_

# page_builder

<!-- Contenuto migrato da _docs/page_builder.txt -->

https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891
# page_builder

<!-- Contenuto migrato da _docs/page_builder.txt -->

https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891

## Page builder — risorse esterne

_Fonte: `page-builder.md`_

# Page builder — risorse esterne

> Fonti raccolte durante lo studio dell'argomento. Una fonte vale quando la si
> collega a un punto del codice: leggila, poi trova dove è già applicata.

## Riferimenti

- <https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891>

## page_builder

_Fonte: `wiki/_integration/page-builder.md`_

# page_builder
<!-- Contenuto migrato da _docs/page_builder.txt -->
https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891


<a id="ui-module-6785fca6c5"></a>

## Topic ui-module

Fonte `wiki/topics/ui-module.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic ui-module"
type: digest
status: active
qmd: "digest ceiling 100 ui-module"
~~~

</details>

# Topic ui-module

Sintesi automatica di 3 documenti (chiave `ui-module`).

## Analisi Qualità - Modulo UI

_Fonte: `quality-analysis/ui-module-quality-report.md`_

# Analisi Qualità - Modulo UI

**Data Analisi**: 2025-01-22
**Analista**: AI Assistant
**Status**: In Progress

## 📊 Risultati Strumenti Qualità

### PHPStan Livello 10 ✅
- **Errori**: **0** ✅
- **Status**: Perfetto
- **Note**: Tutti i file passano PHPStan livello 10

### PHPMD ⚠️
- **Violations**: ~15 (StaticAccess warnings)
- **Categorie**: cleancode, codesize, design
- **Status**: Accettabile (warnings su Facades Laravel, accettati)

**Violations Identificate**:
1. `GetAllBlocksAction.php` - StaticAccess a `Assert`, `File`, `Arr`, `Str`, `ComponentFileData` (7)
2. `GetDaysMappingAction.php` - StaticAccess a `Carbon` (1)
3. `GetUserDataAction.php` - StaticAccess a `Auth` (1)
4. `GetAllIconsAction.php` - StaticAccess a `App`, `File` (2)
5. `ApplyCalendarToPanelAction.php` - StaticAccess a `Log` (1)
6. `TableLayoutTrait.php` - StaticAccess a `Session` (3)
7. `Hero.php` - StaticAccess a `TextInput` (1)

**Analisi**: Le violazioni sono principalmente su Facades Laravel (`File`, `Auth`, `App`, `Log`, `Session`, `Str`, `Arr`) e classi static (`Assert`, `Carbon`, `TextInput`). Per Laravel, l'uso di Facades è accettato e documentato.

## UI Module Documentation

_Fonte: `ui-module.md`_

# UI Module Documentation

## Overview

The UI module provides common Filament components, themes, and utilities used across all PTVX modules.

## Core Components

### GroupColumn
**Location:** `app/Filament/Tables/Columns/GroupColumn.php`
**View:** `resources/views/filament/tables/columns/group.blade.php`
**Documentation:** `docs/GroupColumn.md`

A flexible table column that groups multiple fields in a single cell with support for:
- Dot notation relationships (`valutatore.nome_diri`)
- Automatic label translation
- Empty value handling
- Search capabilities

### Theme System
**Location:** `resources/views/themes/`

The UI module provides centralized theming for:
- Table layouts
- Form components
- Navigation elements
- Responsive design patterns

## Translation System

## UI Module — Overview

_Fonte: `wiki/overviews/ui-module.md`_

# UI Module — Overview

> **Ruolo**: Layer di presentazione centralizzato — componenti Blade/Filament riutilizzabili, design system, governance UI per tutti i moduli.

## Responsabilità del Modulo

Il modulo UI è il **fornitore di componenti UI** per l'intera applicazione:

- Registra e scopre componenti Blade e Livewire riutilizzabili via `GetModulePathByGeneratorAction`
- Fornisce il design system condiviso (tipografia, colori, spaziatura)
- Gestisce il pannello Filament Admin (`AdminPanelProvider`)
- Separa la logica di presentazione dalla business logic dei moduli
- Dipende da: **User, Tenant, Xot**

## Philosophy

> _"Zen": un'interfaccia armoniosa dove gli utenti interagiscono senza sforzo, e i developer costruiscono con fiducia su componenti consistenti._

Principi guida:
- **Component-driven**: ogni elemento UI è un componente riutilizzabile e indipendente
- **Separation of concerns**: logica UI separata dalla business logic
- **Xot alignment**: estende `XotBaseServiceProvider`, eredita i pattern fondamentali
- **UI standardization**: governa e impone consistenza visiva in tutti i moduli

## Componenti Blade Principali

### Layout e Struttura

```blade

```
