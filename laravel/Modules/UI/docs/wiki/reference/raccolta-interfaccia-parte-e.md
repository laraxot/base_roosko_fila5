---
title: "UI · Interfaccia parte e"
type: reference
qmd: "UI Interfaccia parte e indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Interfaccia parte e

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Componenti SVG Bandiere nel Modulo UI](#flags-components-d4cca00002) · `flags_components.md`
- [form components](#form-components-0f18395d3d) · `form-components.md`
- [form filament widgets](#form-filament-widgets-e626242298) · `form-filament-widgets.md`
- [form components](#form-components-f7d7367139) · `form_components.md`
- [frontend](#frontend-3f67f97059) · `frontend.md`
- [layout components](#layout-components-98dc05305c) · `layout-components.md`
- [layout components](#layout-components-47e86f4ec5) · `layout_components.md`
- [master](#master-dc847a8e9c) · `layouts/master.md`
- [layouts and themes](#layouts-and-themes-a7d38d445a) · `layouts-and-themes.md`
- [layouts and themes](#layouts-and-themes-ccfa11d50a) · `layouts_and_themes.md`
- [ImageSpatie / SpatieDocumentUpload: Filament Blueprint](#mobile-camera-filament-blueprint-8ce689c055) · `mobile-camera-filament-blueprint.md`
- [module icons design system](#module-icons-design-system-9c1c64f095) · `module-icons-design-system.md`
- [navigation components](#navigation-components-559f42e0a1) · `navigation-components.md`
- [Componenti di Navigazione](#navigation-components-2e2c4ff9a8) · `navigation_components.md`
- [radio collection component](#radio-collection-component-c029450d06) · `radio-collection-component.md`
- [radio collection component](#radio-collection-component-0513b87ee0) · `radio_collection_component.md`
- [resolution conflitti tablelayouttrait](#resolution-conflitti-tablelayouttrait-415192a056) · `resolution-conflitti-tablelayouttrait.md`
- [Risoluzione Conflitti in TableLayoutTrait](#risoluzione-conflitti-tablelayouttrait-405c34fc96) · `risoluzione-conflitti-tablelayouttrait.md`
- [performance](#performance-bd547b8812) · `standards/performance.md`

<a id="flags-components-d4cca00002"></a>

## Componenti SVG Bandiere nel Modulo UI

Fonte `flags_components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Componenti SVG Bandiere nel Modulo UI"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "componenti svg bandiere nel modulo ui ui"
~~~

</details>

# Componenti SVG Bandiere nel Modulo UI

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Documentazione UI](/laravel/Modules/UI/docs/README.md)
- [Documentazione sezioni](/docs/sections.md)
- [Header: Lingua e Utente](/laravel/Themes/One/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)
- [Implementazione CMS](/laravel/Modules/Cms/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)

## Panoramica

Il modulo UI di SaluteOra include una vasta collezione di SVG di bandiere nazionali che possono essere utilizzati come componenti Blade. Questi componenti sono autoregistrati e possono essere facilmente integrati in qualsiasi parte dell'applicazione, incluso il selettore di lingue nell'header.

## Struttura dei Componenti Bandiera

I file SVG delle bandiere sono archiviati in:
```
/var/www/html/saluteora/laravel/Modules/UI/resources/svg/flags/
```

Ogni bandiera è rappresentata da un file SVG con il codice ISO del paese come nome file (ad esempio, `it.svg` per l'Italia, `gb.svg` per il Regno Unito).

## Registrazione Automatica

I componenti SVG sono autoregistrati tramite il metodo `registerBladeIcons()` nel `XotBaseServiceProvider`. Questo metodo configura i set di icone Blade con il prefisso del modulo, consentendo di utilizzare i componenti SVG delle bandiere in qualsiasi vista Blade.

```php
public function registerBladeIcons(): void
{
    // ...
    $svgPath = module_path($this->name, $relativePath.'/../svg');
    // ...
    Config::set('blade-icons.sets.'.$this->nameLower.'.path', $svgPath);
    Config::set('blade-icons.sets.'.$this->nameLower.'.prefix', $this->nameLower);
}
```

## Utilizzo dei Componenti Bandiera

### Sintassi Base

I componenti SVG delle bandiere possono essere utilizzati con la seguente sintassi:

```blade
<x-ui-flags.it class="h-5 w-5" />
<x-ui-flags.gb class="h-5 w-5" />
<x-ui-flags.fr class="h-5 w-5" />
```

Dove:
- `ui` è il prefisso del modulo (in minuscolo)
- `flags` è la sottodirectory all'interno della cartella `svg`
- `it`, `gb`, `fr` sono i codici ISO dei paesi

### Attributi Supportati

I componenti SVG supportano tutti gli attributi HTML standard, inclusi:

- `class`: Per applicare classi CSS
- `style`: Per applicare stili inline
- `width` e `height`: Per dimensionare l'SVG
- `title`: Per aggiungere un titolo accessibile
- `aria-*`: Per migliorare l'accessibilità

### Esempio con Attributi

```blade
<x-ui-flags.it
    class="h-6 w-6 rounded-full shadow-sm"
    title="Italiano"
    aria-label="Seleziona lingua italiana"
/>
```

## Utilizzo dei Componenti Bandiera con Filament

### Sintassi Corretta
Le bandiere devono essere utilizzate come icone Filament:

```blade
{{-- Per icone semplici --}}
<x-filament::icon
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5 text-gray-500 dark:text-gray-400"
    :label="$flagCode"
    aria-hidden="true"
/>

{{-- Per pulsanti con icone --}}
<x-filament::icon-button
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5"
    :label="$flagCode"
    aria-hidden="true"
/>
```

### Vantaggi dell'Uso dei Componenti Filament
1. **Coerenza**: Mantiene lo stile del design system
2. **Tema Scuro**: Gestione automatica del tema scuro
3. **Accessibilità**: Componenti già ottimizzati per l'accessibilità
4. **Manutenibilità**: Codice più pulito e standardizzato

### Implementazione nel Selettore di Lingue
```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::icon-button
            :icon="'ui-flags.' . $flagCode"
            class="h-5 w-5"
            :label="$flagCode"
            aria-hidden="true"
        />
    </x-slot>

    <x-filament::dropdown.list>
        @foreach($languages as $code => $language)
            <x-filament::dropdown.list.item>
                <x-filament::icon
                    :icon="'ui-flags.' . $code"
                    class="h-5 w-5 text-gray-500 dark:text-gray-400"
                    :label="$code"
                />
                <span>{{ $language['name'] }}</span>
            </x-filament::dropdown.list.item>
        @endforeach
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

## Vantaggi dell'Utilizzo dei Componenti SVG

1. **Qualità Visiva**: Gli SVG sono vettoriali e mantengono la qualità a qualsiasi dimensione
2. **Personalizzazione**: Facile da personalizzare con classi CSS
3. **Prestazioni**: Gli SVG sono leggeri e non richiedono richieste HTTP aggiuntive
4. **Accessibilità**: Possibilità di aggiungere attributi di accessibilità
5. **Coerenza**: Utilizzo di componenti nativi di SaluteOra

## Bandiere Disponibili

Il modulo UI include bandiere per tutti i paesi ISO, tra cui:

- `it.svg`: Italia
- `gb.svg`: Regno Unito
- `fr.svg`: Francia
- `de.svg`: Germania
- `es.svg`: Spagna
- `us.svg`: Stati Uniti
- ... e molti altri

## Gestione delle Proporzioni delle Bandiere

### Proporzioni Originali
Le bandiere SVG hanno proporzioni specifiche che devono essere rispettate:
- Bandiere standard: rapporto 3:2 (es. Italia, Francia)
- Bandiere speciali: rapporto 2:1 (es. Regno Unito)

### Implementazione Corretta
Per visualizzare correttamente le bandiere, è necessario:

1. **Contenitore**:
   ```blade
   <div class="relative w-6 h-6 overflow-hidden rounded-full">
   ```

2. **Bandiera**:
   ```blade
   <x-dynamic-component
       :component="'ui-flags.' . $flagCode"
       class="w-6 h-4 absolute inset-0 object-contain"
       aria-hidden="true"
   />
   ```

### Note Importanti
- Usare `object-contain` invece di `object-cover` per mantenere le proporzioni
- Impostare l'altezza della bandiera a 2/3 della larghezza per il rapporto 3:2
- Per bandiere con rapporto 2:1, usare altezza = larghezza/2

### Esempio di Implementazione
```blade
<div class="relative w-6 h-6 overflow-hidden rounded-full ring-1 ring-gray-200">
    <x-dynamic-component
        :component="'ui-flags.' . $flagCode"
        class="w-6 h-4 absolute inset-0 object-contain"
        aria-hidden="true"
    />
</div>
```

## Conclusione

L'utilizzo dei componenti SVG delle bandiere del modulo UI è il modo più efficace per rendere il selettore di lingue nell'header più accattivante e visibile. Questi componenti sono già integrati  e possono essere facilmente utilizzati in qualsiasi parte dell'applicazione.


<a id="form-components-0f18395d3d"></a>

## form components

Fonte `form-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "form components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "form components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Form

## Introduzione
I componenti form forniscono elementi di input e validazione per la creazione di form complessi e interattivi.
## Componenti Disponibili
### InlineDatePicker
Un componente avanzato per la selezione di date che mostra un calendario inline con la possibilità di abilitare/disabilitare date specifiche.
```php
use Modules\UI\Filament\Forms\Components\InlineDatePicker;
InlineDatePicker::make('appointment_date')
    ->enabledDates(['[DATE]', '[DATE]', '[DATE]'])
    ->calendarConfig([
        'locale' => 'it',
        'firstDayOfWeek' => 1, // Lunedì come primo giorno della settimana
        'numberOfMonths' => 1, // Numero di mesi da mostrare
    ])
    ->required();
```
#### Caratteristiche Principali
- **Selezione Controllata**: Solo le date specificate in `enabledDates()` sono selezionabili
- **Interfaccia Intuitiva**: Navigazione tra mesi con frecce e visualizzazione chiara
- **Accessibilità Completa**: Supporto per screen reader e navigazione da tastiera
- **Design Responsivo**: Si adatta perfettamente a qualsiasi dispositivo
- **Personalizzabile**: Aspetto e comportamento completamente personalizzabili
- **Internazionalizzazione**: Supporto integrato per diverse lingue e formati di data
- **Performance Ottimizzate**: Caricamento lazy dei dati e rendering efficiente
#### Metodi Disponibili
| Metodo | Parametri | Descrizione |
|--------|-----------|-------------|
| `enabledDates` | `array|Closure $dates` | Imposta le date selezionabili (formato Y-m-d) |
| `calendarConfig` | `array $config` | Configura i parametri del calendario |
| `getEnabledDates` | - | Restituisce l'array delle date abilitate |
| `isDateEnabled` | `string $date` | Verifica se una data è abilitata |
| `generateMonthGrid` | `?int $year`, `?int $month` | Genera la griglia del mese per visualizzazione |
#### Configurazione Avanzata
    ->enabledDates(function () {
        // Logica dinamica per generare le date abilitate
        return [
            now()->format('Y-m-d'),
            now()->addDays(2)->format('Y-m-d'),
            now()->addWeek()->format('Y-m-d'),
        ];
    })
        'locale' => app()->getLocale(),
        'firstDayOfWeek' => 1, // Lunedì
        'numberOfMonths' => 2,  // Mostra 2 mesi affiancati
        'inline' => true,       // Mostra sempre il calendario
    ]);
#### Personalizzazione dello Stile
Lo stile del componente può essere personalizzato sovrascrivendo le classi CSS nel file di vista:
`resources/views/vendor/filament/forms/components/inline-date-picker.blade.php`
#### Gestione degli Eventi
    ->enabledDates($enabledDates)
    ->live()
    ->afterStateUpdated(function (Set $set, $state) {
        // Azioni da eseguire quando viene selezionata una data
        $set('related_field', $state);
    });
#### Accesso ai Dati
// Ottenere le date abilitate
$enabledDates = $datePicker->getEnabledDates();
// Verificare se una data è abilitata
$isEnabled = $datePicker->isDateEnabled('[DATE]');
// Generare la griglia di un mese specifico
$monthGrid = $datePicker->generateMonthGrid(2025, 6);
#### Best Practice
1. **Performance**: Per un gran numero di date, utilizzare una closure per generare le date abilitate in modo lazy
2. **Accessibilità**: Assicurarsi che il componente sia accessibile da tastiera
3. **Localizzazione**: Configurare correttamente la lingua e il formato della data
4. **Validazione**: Aggiungere sempre la validazione appropriata per il campo data
5. **Stati di Caricamento**: Implementare indicatori di caricamento per operazioni asincrone
#### Esempio Completo
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
public function form(Form $form): Form
public function form(Form $form): Form
public function form(Form $form): Form
{
    return $form->schema([
        Section::make('Prenotazione Appuntamento')
            ->schema([
                InlineDatePicker::make('appointment_date')
                    ->label('Seleziona una data')
                    ->enabledDates(function () {
                        // Esempio: abilita solo i prossimi 30 giorni lavorativi
                        $dates = [];
                        $date = now();
                        $count = 0;

                        while ($count < 30) {
                            if (!$date->isWeekend()) {
                                $dates[] = $date->format('Y-m-d');
                                $count++;
                            }
                            $date->addDay();
                        }
                        return $dates;
                    })
                    ->calendarConfig([
                        'locale' => 'it',
                        'firstDayOfWeek' => 1,
                        'numberOfMonths' => 2,
                    ])
                    ->required()
                    ->columnSpanFull(),
            ])
}
### Input
```blade
<x-ui::input
    name="email"
    type="email"
    label="Email"
    placeholder="Inserisci la tua email"
    :required="true"
    :disabled="false"
    :readonly="false"
    :autofocus="false"
    :autocomplete="true"
    :error="$errors->first('email')"
/>
### Select
<x-ui::select
    name="role"
    label="Ruolo"
    :options="[
        'admin' => 'Amministratore',
        'user' => 'Utente',
        'guest' => 'Ospite'
    ]"
    :multiple="false"
    :searchable="true"
    :clearable="true"
    :error="$errors->first('role')"
### Checkbox
<x-ui::checkbox
    name="terms"
    label="Accetto i termini e condizioni"
    :checked="false"
    :error="$errors->first('terms')"
### Radio
<x-ui::radio
    name="gender"
    label="Genere"
        'male' => 'Maschio',
        'female' => 'Femmina',
        'other' => 'Altro'
    :error="$errors->first('gender')"
### Textarea
<x-ui::textarea
    name="message"
    label="Messaggio"
    placeholder="Inserisci il tuo messaggio"
    :rows="4"
    :error="$errors->first('message')"
## Validazione
### Regole
- Required
- Min/Max length
- Pattern
- Custom rules
### Messaggi
- Personalizzazione messaggi errore
- Localizzazione
- Tooltip di aiuto
## Integrazione
### Livewire
use Livewire\Component;
class UserForm extends Component
    public $name;
    public $email;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
    ];
    public function save()
    {
        $this->validate();
        // Salva i dati
    }
### JavaScript
```javascript
// Validazione lato client
const form = document.querySelector('form');
form.addEventListener('submit', (e) => {
    if (!form.checkValidity()) {
        e.preventDefault();
        // Mostra errori
});
## Best Practices
### Utilizzo
- Validazione lato server e client
- Feedback immediato
- Accessibilità
- UX ottimizzata
### Performance
- Lazy loading
- Debounce input
- Cache validazione
- Ottimizzazione risorse
## Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Componenti Table](raccolta-interfaccia-parte-f.md#table-components-dd2c170c40)
- [Componenti Chart](raccolta-interfaccia.md#chart-components-7684c5059c)
- [Componenti Layout](#layout-components-98dc05305c)
- [Documentazione Frontend](../cms/project_docs/frontend-architecture.md)
## Collegamenti tra versioni di form-components.md
* [form-components.md](../../../ui/project_docs/form-components.md)
* [form-components.md](../../../ui/project_docs/roadmap/form-components.md)
- [Documentazione Frontend](../cms/docs/frontend-architecture.md)
* [form-components.md](../../../ui/docs/form-components.md)
* [form-components.md](../../../ui/docs/roadmap/form-components.md)
# Componenti Form

## Introduzione

I componenti form forniscono elementi di input e validazione per la creazione di form complessi e interattivi.

## Componenti Disponibili

### InlineDatePicker

Un componente avanzato per la selezione di date che mostra un calendario inline con la possibilità di abilitare/disabilitare date specifiche.

```php
use Modules\UI\Filament\Forms\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->enabledDates(['[DATE]', '[DATE]', '[DATE]'])
    ->calendarConfig([
        'locale' => 'it',
        'firstDayOfWeek' => 1, // Lunedì come primo giorno della settimana
        'numberOfMonths' => 1, // Numero di mesi da mostrare
    ])
    ->required();
```

#### Caratteristiche Principali

- **Selezione Controllata**: Solo le date specificate in `enabledDates()` sono selezionabili
- **Interfaccia Intuitiva**: Navigazione tra mesi con frecce e visualizzazione chiara
- **Accessibilità Completa**: Supporto per screen reader e navigazione da tastiera
- **Design Responsivo**: Si adatta perfettamente a qualsiasi dispositivo
- **Personalizzabile**: Aspetto e comportamento completamente personalizzabili
- **Internazionalizzazione**: Supporto integrato per diverse lingue e formati di data
- **Performance Ottimizzate**: Caricamento lazy dei dati e rendering efficiente

#### Metodi Disponibili

| Metodo | Parametri | Descrizione |
|--------|-----------|-------------|
| `enabledDates` | `array|Closure $dates` | Imposta le date selezionabili (formato Y-m-d) |
| `calendarConfig` | `array $config` | Configura i parametri del calendario |
| `getEnabledDates` | - | Restituisce l'array delle date abilitate |
| `isDateEnabled` | `string $date` | Verifica se una data è abilitata |
| `generateMonthGrid` | `?int $year`, `?int $month` | Genera la griglia del mese per visualizzazione |

#### Configurazione Avanzata

```php
InlineDatePicker::make('appointment_date')
    ->enabledDates(function () {
        // Logica dinamica per generare le date abilitate
        return [
            now()->format('Y-m-d'),
            now()->addDays(2)->format('Y-m-d'),
            now()->addWeek()->format('Y-m-d'),
        ];
    })
    ->calendarConfig([
        'locale' => app()->getLocale(),
        'firstDayOfWeek' => 1, // Lunedì
        'numberOfMonths' => 2,  // Mostra 2 mesi affiancati
        'inline' => true,       // Mostra sempre il calendario
    ]);
```

#### Personalizzazione dello Stile

Lo stile del componente può essere personalizzato sovrascrivendo le classi CSS nel file di vista:
`resources/views/vendor/filament/forms/components/inline-date-picker.blade.php`

#### Gestione degli Eventi

```php
InlineDatePicker::make('appointment_date')
    ->enabledDates($enabledDates)
    ->live()
    ->afterStateUpdated(function (Set $set, $state) {
        // Azioni da eseguire quando viene selezionata una data
        $set('related_field', $state);
    });
```

#### Accesso ai Dati

```php
// Ottenere le date abilitate
$enabledDates = $datePicker->getEnabledDates();

// Verificare se una data è abilitata
$isEnabled = $datePicker->isDateEnabled('[DATE]');

// Generare la griglia di un mese specifico
$monthGrid = $datePicker->generateMonthGrid(2025, 6);
```

#### Best Practice

1. **Performance**: Per un gran numero di date, utilizzare una closure per generare le date abilitate in modo lazy
2. **Accessibilità**: Assicurarsi che il componente sia accessibile da tastiera
3. **Localizzazione**: Configurare correttamente la lingua e il formato della data
4. **Validazione**: Aggiungere sempre la validazione appropriata per il campo data
5. **Stati di Caricamento**: Implementare indicatori di caricamento per operazioni asincrone

#### Esempio Completo

```php
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Modules\UI\Filament\Forms\Components\InlineDatePicker;

public function form(Form $form): Form
public function form(Form $form): Form
public function form(Form $form): Form
{
    return $form->schema([
        Section::make('Prenotazione Appuntamento')
            ->schema([
                InlineDatePicker::make('appointment_date')
                    ->label('Seleziona una data')
                    ->enabledDates(function () {
                        // Esempio: abilita solo i prossimi 30 giorni lavorativi
                        $dates = [];
                        $date = now();
                        $count = 0;

                        while ($count < 30) {
                            if (!$date->isWeekend()) {
                                $dates[] = $date->format('Y-m-d');
                                $count++;
                            }
                            $date->addDay();
                        }

                        return $dates;
                    })
                    ->calendarConfig([
                        'locale' => 'it',
                        'firstDayOfWeek' => 1,
                        'numberOfMonths' => 2,
                    ])
                    ->required()
                    ->columnSpanFull(),
            ])
    ]);
}
```

### Input
```blade
<x-ui::input
    name="email"
    type="email"
    label="Email"
    placeholder="Inserisci la tua email"
    :required="true"
    :disabled="false"
    :readonly="false"
    :autofocus="false"
    :autocomplete="true"
    :error="$errors->first('email')"
/>
```

### Select
```blade
<x-ui::select
    name="role"
    label="Ruolo"
    :options="[
        'admin' => 'Amministratore',
        'user' => 'Utente',
        'guest' => 'Ospite'
    ]"
    :required="true"
    :multiple="false"
    :searchable="true"
    :clearable="true"
    :error="$errors->first('role')"
/>
```

### Checkbox
```blade
<x-ui::checkbox
    name="terms"
    label="Accetto i termini e condizioni"
    :required="true"
    :checked="false"
    :disabled="false"
    :error="$errors->first('terms')"
/>
```

### Radio
```blade
<x-ui::radio
    name="gender"
    label="Genere"
    :options="[
        'male' => 'Maschio',
        'female' => 'Femmina',
        'other' => 'Altro'
    ]"
    :required="true"
    :error="$errors->first('gender')"
/>
```

### Textarea
```blade
<x-ui::textarea
    name="message"
    label="Messaggio"
    placeholder="Inserisci il tuo messaggio"
    :rows="4"
    :required="true"
    :disabled="false"
    :readonly="false"
    :error="$errors->first('message')"
/>
```

## Validazione

### Regole
- Required
- Min/Max length
- Pattern
- Custom rules

### Messaggi
- Personalizzazione messaggi errore
- Localizzazione
- Tooltip di aiuto

## Integrazione

### Livewire
```php
use Livewire\Component;

class UserForm extends Component
{
    public $name;
    public $email;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
    ];

    public function save()
    {
        $this->validate();
        // Salva i dati
    }
}
```

### JavaScript
```javascript
// Validazione lato client
const form = document.querySelector('form');
form.addEventListener('submit', (e) => {
    if (!form.checkValidity()) {
        e.preventDefault();
        // Mostra errori
    }
});
```

## Best Practices

### Utilizzo
- Validazione lato server e client
- Feedback immediato
- Accessibilità
- UX ottimizzata

### Performance
- Lazy loading
- Debounce input
- Cache validazione
- Ottimizzazione risorse

## Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Componenti Table](raccolta-interfaccia-parte-f.md#table-components-dd2c170c40)
- [Componenti Chart](raccolta-interfaccia.md#chart-components-7684c5059c)
- [Componenti Layout](raccolta-interfaccia-parte-e.md#layout-components-98dc05305c)
- [Documentazione Frontend](../cms/project_docs/frontend-architecture.md)
## Collegamenti tra versioni di form-components.md
* [form-components.md](../../../ui/project_docs/form-components.md)
* [form-components.md](../../../ui/project_docs/roadmap/form-components.md)


<a id="form-filament-widgets-e626242298"></a>

## form filament widgets

Fonte `form-filament-widgets.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "form filament widgets"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "form filament widgets"
issues: []
discussions: []
status: draft
~~~

</details>

# Utilizzo dei Widget Filament per i Form in il progetto

## Indice
- [Introduzione](#introduzione)
- [Perché Filament per i Form](#perché-filament-per-i-form)
- [Vantaggi nell'Ecosistema il progetto](#vantaggi-nellecosistema-<nome progetto>)
- [Esempi di Implementazione](#esempi-di-implementazione)
- [Documentazione Dettagliata](#documentazione-dettagliata)

## Introduzione

il progetto utilizza esclusivamente i widget Filament per la creazione e gestione dei form in tutta l'applicazione. Questa scelta architetturale non è casuale, ma il risultato di una valutazione attenta dei vantaggi che questo approccio offre in termini di sviluppo, manutenibilità e coerenza dell'interfaccia utente.

## Perché Filament per i Form

La scelta di utilizzare i widget Filament per tutti i form di il progetto è basata su diversi fattori chiave:

### 1. Consistenza dell'Interfaccia Utente

Utilizzando lo stesso sistema di componenti per tutti i form, il progetto garantisce una consistenza visiva e funzionale in tutta l'applicazione. Questo migliora l'esperienza utente, riducendo la curva di apprendimento e creando un'interfaccia coerente e professionale.

### 2. Integrazione con l'Ecosistema Laravel

Filament è progettato specificamente per Laravel e si integra perfettamente con tutte le sue funzionalità, inclusi:
- Sistema di validazione
- Gestione delle autorizzazioni
- ORM Eloquent
- Sistema di localizzazione

### 3. Tipizzazione Forte e Robustezza

il progetto adotta un approccio fortemente tipizzato in tutto il codice. I widget Filament supportano nativamente la tipizzazione forte, migliorando la robustezza del codice e facilitando il refactoring.

### 4. Riduzione del Tempo di Sviluppo

L'utilizzo di componenti predefiniti e ben testati riduce significativamente il tempo necessario per sviluppare nuove funzionalità, permettendo al team di concentrarsi sulla logica di business piuttosto che sull'implementazione dell'interfaccia utente.

## Vantaggi nell'Ecosistema il progetto

Nel contesto specifico di il progetto, l'utilizzo dei widget Filament offre ulteriori vantaggi:

### 1. Modularità e Riutilizzo

il progetto è strutturato in moduli indipendenti. I widget Filament facilitano la creazione di componenti riutilizzabili che possono essere condivisi tra moduli diversi, riducendo la duplicazione del codice e migliorando la manutenibilità.

### 2. Gestione Avanzata dei Contenuti

Per un'applicazione come il progetto, che gestisce contenuti complessi come pagine, profili utente e dati medici, i widget Filament offrono funzionalità avanzate come:
- Editor WYSIWYG
- Upload di file e immagini
- Selezione di relazioni
- Form dinamici basati sulle condizioni

### 3. Accessibilità

il progetto deve essere accessibile a un'ampia gamma di utenti, inclusi quelli con disabilità. I widget Filament sono progettati con l'accessibilità in mente, rispettando gli standard WCAG.

### 4. Estensibilità

Il sistema è stato esteso con componenti personalizzati specifici per il progetto, come:
- `PageContent` per la gestione dei blocchi di contenuto delle pagine
- `LeftSidebarContent` per la gestione dei contenuti della sidebar
- Campi personalizzati per la gestione di dati medici specifici

## Esempi di Implementazione

In il progetto, i form Filament sono implementati attraverso la classe base `XotBaseResource` che tutti i Resource estendono. Ecco un esempio semplificato di come viene definito un form per la gestione delle pagine:

```php
public static function getFormSchema(): array
{
    return [
        Forms\Components\Grid::make()->columns(2)->schema([
            Forms\Components\TextInput::make('title')
                ->columnSpan(1)
                ->required()
                ->lazy()
                ->afterStateUpdated(static function ($set, $get, $state): void {
                    if ($get('slug')) {
                        return;
                    }
                    $set('slug', Str::slug($state));
                }),

            Forms\Components\TextInput::make('slug')
                ->required()
                ->columnSpan(1),
        ]),

        Forms\Components\Section::make('Contenuto della Pagina')->schema([
            PageContent::make('content_blocks')
                ->label('Blocchi Contenuto')
                ->required()
                ->columnSpanFull(),
        ]),
    ];
}
```

Questo approccio dichiarativo permette di definire form complessi in modo chiaro e manutenibile.

## Documentazione Dettagliata

Per una documentazione più approfondita sull'utilizzo dei widget Filament in il progetto, consulta:

- [Utilizzo dei Widget Filament per i Form](../laravel/modules/cms/docs/filament_forms.md) - Documentazione tecnica dettagliata
- [Creazione di Componenti Personalizzati](../laravel/modules/cms/docs/custom_filament_components.md) (da creare)
- [Best Practices per i Form in il progetto](../laravel/modules/cms/docs/form_best_practices.md) (da creare)

## Conclusione

L'utilizzo esclusivo dei widget Filament per i form in il progetto rappresenta una scelta strategica che ha portato a un'interfaccia utente coerente, robusta e facilmente manutenibile. Questa decisione architetturale supporta gli obiettivi del progetto in termini di qualità del codice, velocità di sviluppo e esperienza utente.
# Utilizzo dei Widget Filament per i Form in il progetto

## Indice
- [Introduzione](#introduzione)
- [Perché Filament per i Form](#perché-filament-per-i-form)
- [Vantaggi nell'Ecosistema il progetto](#vantaggi-nellecosistema-<nome progetto>)
- [Esempi di Implementazione](#esempi-di-implementazione)
- [Documentazione Dettagliata](#documentazione-dettagliata)

## Introduzione

il progetto utilizza esclusivamente i widget Filament per la creazione e gestione dei form in tutta l'applicazione. Questa scelta architetturale non è casuale, ma il risultato di una valutazione attenta dei vantaggi che questo approccio offre in termini di sviluppo, manutenibilità e coerenza dell'interfaccia utente.

## Perché Filament per i Form

La scelta di utilizzare i widget Filament per tutti i form di il progetto è basata su diversi fattori chiave:

### 1. Consistenza dell'Interfaccia Utente

Utilizzando lo stesso sistema di componenti per tutti i form, il progetto garantisce una consistenza visiva e funzionale in tutta l'applicazione. Questo migliora l'esperienza utente, riducendo la curva di apprendimento e creando un'interfaccia coerente e professionale.

### 2. Integrazione con l'Ecosistema Laravel

Filament è progettato specificamente per Laravel e si integra perfettamente con tutte le sue funzionalità, inclusi:
- Sistema di validazione
- Gestione delle autorizzazioni
- ORM Eloquent
- Sistema di localizzazione

### 3. Tipizzazione Forte e Robustezza

il progetto adotta un approccio fortemente tipizzato in tutto il codice. I widget Filament supportano nativamente la tipizzazione forte, migliorando la robustezza del codice e facilitando il refactoring.

### 4. Riduzione del Tempo di Sviluppo

L'utilizzo di componenti predefiniti e ben testati riduce significativamente il tempo necessario per sviluppare nuove funzionalità, permettendo al team di concentrarsi sulla logica di business piuttosto che sull'implementazione dell'interfaccia utente.

## Vantaggi nell'Ecosistema il progetto

Nel contesto specifico di il progetto, l'utilizzo dei widget Filament offre ulteriori vantaggi:

### 1. Modularità e Riutilizzo

il progetto è strutturato in moduli indipendenti. I widget Filament facilitano la creazione di componenti riutilizzabili che possono essere condivisi tra moduli diversi, riducendo la duplicazione del codice e migliorando la manutenibilità.

### 2. Gestione Avanzata dei Contenuti

Per un'applicazione come il progetto, che gestisce contenuti complessi come pagine, profili utente e dati medici, i widget Filament offrono funzionalità avanzate come:
- Editor WYSIWYG
- Upload di file e immagini
- Selezione di relazioni
- Form dinamici basati sulle condizioni

### 3. Accessibilità

il progetto deve essere accessibile a un'ampia gamma di utenti, inclusi quelli con disabilità. I widget Filament sono progettati con l'accessibilità in mente, rispettando gli standard WCAG.

### 4. Estensibilità

Il sistema è stato esteso con componenti personalizzati specifici per il progetto, come:
- `PageContent` per la gestione dei blocchi di contenuto delle pagine
- `LeftSidebarContent` per la gestione dei contenuti della sidebar
- Campi personalizzati per la gestione di dati medici specifici

## Esempi di Implementazione

In il progetto, i form Filament sono implementati attraverso la classe base `XotBaseResource` che tutti i Resource estendono. Ecco un esempio semplificato di come viene definito un form per la gestione delle pagine:

```php
public static function getFormSchema(): array
{
    return [
        Forms\Components\Grid::make()->columns(2)->schema([
            Forms\Components\TextInput::make('title')
                ->columnSpan(1)
                ->required()
                ->lazy()
                ->afterStateUpdated(static function ($set, $get, $state): void {
                    if ($get('slug')) {
                        return;
                    }
                    $set('slug', Str::slug($state));
                }),

            Forms\Components\TextInput::make('slug')
                ->required()
                ->columnSpan(1),
        ]),

        Forms\Components\Section::make('Contenuto della Pagina')->schema([
            PageContent::make('content_blocks')
                ->label('Blocchi Contenuto')
                ->required()
                ->columnSpanFull(),
        ]),
    ];
}
```

Questo approccio dichiarativo permette di definire form complessi in modo chiaro e manutenibile.

## Documentazione Dettagliata

Per una documentazione più approfondita sull'utilizzo dei widget Filament in il progetto, consulta:

- [Utilizzo dei Widget Filament per i Form](../laravel/modules/cms/docs/filament_forms.md) - Documentazione tecnica dettagliata
- [Creazione di Componenti Personalizzati](../laravel/modules/cms/docs/custom_filament_components.md) (da creare)
- [Best Practices per i Form in il progetto](../laravel/modules/cms/docs/form_best_practices.md) (da creare)

## Conclusione

L'utilizzo esclusivo dei widget Filament per i form in il progetto rappresenta una scelta strategica che ha portato a un'interfaccia utente coerente, robusta e facilmente manutenibile. Questa decisione architetturale supporta gli obiettivi del progetto in termini di qualità del codice, velocità di sviluppo e esperienza utente.


<a id="form-components-f7d7367139"></a>

## form components

Fonte `form_components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "form components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "form components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Form

## Introduzione

I componenti form forniscono elementi di input e validazione per la creazione di form complessi e interattivi.

## Componenti Disponibili

### InlineDatePicker

Un componente avanzato per la selezione di date che mostra un calendario inline con la possibilità di abilitare/disabilitare date specifiche.

```php
use Modules\UI\Filament\Forms\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->enabledDates(['2025-06-05', '2025-06-21', '2025-06-25'])
    ->calendarConfig([
        'locale' => 'it',
        'firstDayOfWeek' => 1, // Lunedì come primo giorno della settimana
        'numberOfMonths' => 1, // Numero di mesi da mostrare
    ])
    ->required();
```

#### Caratteristiche Principali

- **Selezione Controllata**: Solo le date specificate in `enabledDates()` sono selezionabili
- **Interfaccia Intuitiva**: Navigazione tra mesi con frecce e visualizzazione chiara
- **Accessibilità Completa**: Supporto per screen reader e navigazione da tastiera
- **Design Responsivo**: Si adatta perfettamente a qualsiasi dispositivo
- **Personalizzabile**: Aspetto e comportamento completamente personalizzabili
- **Internazionalizzazione**: Supporto integrato per diverse lingue e formati di data
- **Performance Ottimizzate**: Caricamento lazy dei dati e rendering efficiente

#### Metodi Disponibili

| Metodo | Parametri | Descrizione |
|--------|-----------|-------------|
| `enabledDates` | `array|Closure $dates` | Imposta le date selezionabili (formato Y-m-d) |
| `calendarConfig` | `array $config` | Configura i parametri del calendario |
| `getEnabledDates` | - | Restituisce l'array delle date abilitate |
| `isDateEnabled` | `string $date` | Verifica se una data è abilitata |
| `generateMonthGrid` | `?int $year`, `?int $month` | Genera la griglia del mese per visualizzazione |

#### Configurazione Avanzata

```php
InlineDatePicker::make('appointment_date')
    ->enabledDates(function () {
        // Logica dinamica per generare le date abilitate
        return [
            now()->format('Y-m-d'),
            now()->addDays(2)->format('Y-m-d'),
            now()->addWeek()->format('Y-m-d'),
        ];
    })
    ->calendarConfig([
        'locale' => app()->getLocale(),
        'firstDayOfWeek' => 1, // Lunedì
        'numberOfMonths' => 2,  // Mostra 2 mesi affiancati
        'inline' => true,       // Mostra sempre il calendario
    ]);
```

#### Personalizzazione dello Stile

Lo stile del componente può essere personalizzato sovrascrivendo le classi CSS nel file di vista:
`resources/views/vendor/filament/forms/components/inline-date-picker.blade.php`

#### Gestione degli Eventi

```php
InlineDatePicker::make('appointment_date')
    ->enabledDates($enabledDates)
    ->live()
    ->afterStateUpdated(function (Set $set, $state) {
        // Azioni da eseguire quando viene selezionata una data
        $set('related_field', $state);
    });
```

#### Accesso ai Dati

```php
// Ottenere le date abilitate
$enabledDates = $datePicker->getEnabledDates();

// Verificare se una data è abilitata
$isEnabled = $datePicker->isDateEnabled('2025-06-15');

// Generare la griglia di un mese specifico
$monthGrid = $datePicker->generateMonthGrid(2025, 6);
```

#### Best Practice

1. **Performance**: Per un gran numero di date, utilizzare una closure per generare le date abilitate in modo lazy
2. **Accessibilità**: Assicurarsi che il componente sia accessibile da tastiera
3. **Localizzazione**: Configurare correttamente la lingua e il formato della data
4. **Validazione**: Aggiungere sempre la validazione appropriata per il campo data
5. **Stati di Caricamento**: Implementare indicatori di caricamento per operazioni asincrone

#### Esempio Completo

```php
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Modules\UI\Filament\Forms\Components\InlineDatePicker;

public function form(\Filament\Schemas\Schema $form): \Filament\Schemas\Schema
{
    return $form->schema([
        Section::make('Prenotazione Appuntamento')
            ->schema([
                InlineDatePicker::make('appointment_date')
                    ->label('Seleziona una data')
                    ->enabledDates(function () {
                        // Esempio: abilita solo i prossimi 30 giorni lavorativi
                        $dates = [];
                        $date = now();
                        $count = 0;

                        while ($count < 30) {
                            if (!$date->isWeekend()) {
                                $dates[] = $date->format('Y-m-d');
                                $count++;
                            }
                            $date->addDay();
                        }

                        return $dates;
                    })
                    ->calendarConfig([
                        'locale' => 'it',
                        'firstDayOfWeek' => 1,
                        'numberOfMonths' => 2,
                    ])
                    ->required()
                    ->columnSpanFull(),
            ])
    ]);
}
```

### Input
```blade
<x-ui::input
    name="email"
    type="email"
    label="Email"
    placeholder="Inserisci la tua email"
    :required="true"
    :disabled="false"
    :readonly="false"
    :autofocus="false"
    :autocomplete="true"
    :error="$errors->first('email')"
/>
```

### Select
```blade
<x-ui::select
    name="role"
    label="Ruolo"
    :options="[
        'admin' => 'Amministratore',
        'user' => 'Utente',
        'guest' => 'Ospite'
    ]"
    :required="true"
    :multiple="false"
    :searchable="true"
    :clearable="true"
    :error="$errors->first('role')"
/>
```

### Checkbox
```blade
<x-ui::checkbox
    name="terms"
    label="Accetto i termini e condizioni"
    :required="true"
    :checked="false"
    :disabled="false"
    :error="$errors->first('terms')"
/>
```

### Radio
```blade
<x-ui::radio
    name="gender"
    label="Genere"
    :options="[
        'male' => 'Maschio',
        'female' => 'Femmina',
        'other' => 'Altro'
    ]"
    :required="true"
    :error="$errors->first('gender')"
/>
```

### Textarea
```blade
<x-ui::textarea
    name="message"
    label="Messaggio"
    placeholder="Inserisci il tuo messaggio"
    :rows="4"
    :required="true"
    :disabled="false"
    :readonly="false"
    :error="$errors->first('message')"
/>
```

## Validazione

### Regole
- Required
- Min/Max length
- Pattern
- Custom rules

### Messaggi
- Personalizzazione messaggi errore
- Localizzazione
- Tooltip di aiuto

## Integrazione

### Livewire
```php
use Livewire\Component;

class UserForm extends Component
{
    public $name;
    public $email;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
    ];

    public function save()
    {
        $this->validate();
        // Salva i dati
    }
}
```

### JavaScript
```javascript
// Validazione lato client
const form = document.querySelector('form');
form.addEventListener('submit', (e) => {
    if (!form.checkValidity()) {
        e.preventDefault();
        // Mostra errori
    }
});
```

## Best Practices

### Utilizzo
- Validazione lato server e client
- Feedback immediato
- Accessibilità
- UX ottimizzata

### Performance
- Lazy loading
- Debounce input
- Cache validazione
- Ottimizzazione risorse

## Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Componenti Table](raccolta-interfaccia-parte-f.md#table-components-dd2c170c40)
- [Componenti Chart](raccolta-interfaccia.md#chart-components-7684c5059c)
- [Componenti Layout](raccolta-interfaccia-parte-e.md#layout-components-98dc05305c)
- [Documentazione Frontend](../Cms/docs/frontend-architecture.md)
## Collegamenti tra versioni di form-components.md
* [form-components.md](../../../UI/docs/form-components.md)
* [form-components.md](../../../UI/docs/roadmap/form-components.md)
- [Documentazione Frontend](../Cms/project_docs/frontend-architecture.md)
## Collegamenti tra versioni di form-components.md
* [form-components.md](../../../UI/project_docs/form-components.md)
* [form-components.md](../../../UI/project_docs/roadmap/form-components.md)


<a id="frontend-3f67f97059"></a>

## frontend

Fonte `frontend.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "frontend"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "frontend"
issues: []
discussions: []
status: draft
~~~

</details>

# Frontend e Sistema di Componenti

## Struttura della Homepage

La homepage del sito è costruita utilizzando un sistema di componenti modulare basato su blocchi. La configurazione della homepage si trova in:

```
config/local/<nome progetto>/database/content/pages/1.json
config/local/<nome progetto>/database/content/pages/1.json
config/local/<nome progetto>/database/content/pages/1.json
config/local/<nome progetto>/database/content/pages/1.json
config/local/<nome progetto>/database/content/pages/1.json
config/local/<nome progetto>/database/content/pages/1.json
```

### Componenti Disponibili

Il modulo UI fornisce i seguenti blocchi per la costruzione delle pagine:

1. **Hero**
   - Sezione principale con titolo, sottotitolo e immagine di sfondo
   - Supporto per CTA (Call to Action)

2. **Feature Sections**
   - Sezioni con icone e descrizioni
   - Ideale per presentare caratteristiche o servizi

3. **Stats**
   - Visualizzazione di statistiche e numeri
   - Supporto per icone e etichette

4. **Testimonials**
   - Testimonianze di utenti o professionisti
   - Supporto per immagini e citazioni

5. **Blog**
   - Lista di articoli del blog
   - Supporto per immagini e preview

6. **Newsletter**
   - Form di iscrizione alla newsletter
   - Personalizzabile con titolo e descrizione

7. **CTA (Call to Action)**
   - Sezioni di invito all'azione
   - Supporto per pulsanti e link

8. **Image Gallery**
   - Galleria di immagini
   - Supporto per lightbox e filtri

9. **Slider**
   - Carosello di contenuti
   - Supporto per immagini e testo

10. **Paragraph**
    - Blocchi di testo
    - Supporto per formattazione

### Come Funziona

1. **Configurazione JSON**
   - Ogni pagina è definita in un file JSON
   - I blocchi sono organizzati in `content_blocks`
   - Supporto multilingua con chiavi per ogni lingua

2. **Rendering**
   - Il tema One (`../Themes/One`) gestisce il rendering
   - Il tema One (`../Themes/One`) gestisce il rendering
   - Il tema One (`../Themes/One`) gestisce il rendering
   - Il tema One (`../Themes/One`) gestisce il rendering
   - Il tema One (`../Themes/One`) gestisce il rendering
   - Il tema One (`../Themes/One`) gestisce il rendering
   - I componenti sono caricati dinamicamente dal modulo UI
   - Il layout è gestito da `x-layouts.marketing`

3. **Personalizzazione**
   - Ogni blocco può essere personalizzato tramite il JSON
   - Supporto per stili e classi CSS
   - Possibilità di aggiungere nuovi blocchi

### Best Practices

1. **Struttura**
   - Mantenere una gerarchia logica dei blocchi
   - Usare titoli e sottotitoli appropriati
   - Includere CTA strategici

2. **Contenuti**
   - Mantenere i testi concisi e chiari
   - Usare immagini di alta qualità
   - Assicurare la coerenza del messaggio

3. **Performance**
   - Ottimizzare le immagini
   - Minimizzare il numero di blocchi
   - Usare lazy loading quando possibile

### Esempio di Configurazione

```json
{
    "content_blocks": {
        "it": [
            {
                "type": "hero",
                "data": {
                    "title": "Titolo",
                    "subtitle": "Sottotitolo",
                    "image": "/img/hero.jpg",
                    "cta_text": "Scopri di più",
                    "cta_link": "#about"
                }
            }
        ]
    }
}
```

## Manutenzione

### Aggiungere Nuovi Blocchi

1. Creare il componente in `laravel/Modules/UI/resources/views/components/blocks/`
2. Aggiungere la logica nel service provider del modulo UI
3. Aggiornare la documentazione

### Modificare Blocchi Esistenti

1. Modificare il componente nel modulo UI
2. Aggiornare la configurazione JSON
3. Testare la retrocompatibilità

### Debugging

1. Verificare i log di Laravel
2. Controllare la console del browser
3. Verificare la struttura JSON


<a id="layout-components-98dc05305c"></a>

## layout components

Fonte `layout-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "layout components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "layout components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Layout

## 📐 Struttura Base

### Container
```html
<div class="container">
  <!-- Contenuto -->
</div>

<div class="container-fluid">
  <!-- Contenuto a larghezza piena -->
</div>
```

### Grid System
```html
<div class="row">
  <div class="col-md-6">
    <!-- Colonna 1 -->
  </div>
  <div class="col-md-6">
    <!-- Colonna 2 -->
  </div>
</div>
```

## 🎯 Layout Specifici

### Header
```html
<header class="header">
  <div class="header-brand">
    <img src="logo.png" alt="Logo">
    <h1>Nome Applicazione</h1>
  </div>
  <nav class="header-nav">
    <!-- Menu -->
  </nav>
  <div class="header-actions">
    <!-- Azioni -->
  </div>
</header>
```

### Sidebar
```html
<aside class="sidebar">
  <div class="sidebar-header">
    <h2>Menu</h2>
  </div>
  <nav class="sidebar-nav">
    <ul>
      <li class="active">
        <a href="#">
          <i class="fas fa-home"></i>
          Dashboard
        </a>
      </li>
      <!-- Altri elementi menu -->
    </ul>
  </nav>
</aside>
```

### Footer
```html
<footer class="footer">
  <div class="footer-content">
    <div class="footer-section">
      <h3>Contatti</h3>
      <!-- Contatti -->
    </div>
    <div class="footer-section">
      <h3>Link Utili</h3>
      <!-- Link -->
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2024 Nome Applicazione</p>
  </div>
</footer>
```

## 📱 Responsive

### Breakpoints
```scss
$breakpoints: (
  'xs': 0,
  'sm': 576px,
  'md': 768px,
  'lg': 992px,
  'xl': 1200px,
  'xxl': 1400px
);
```

### Media Queries
```scss
@mixin media-up($breakpoint) {
  @if map-has-key($breakpoints, $breakpoint) {
    @media (min-width: map-get($breakpoints, $breakpoint)) {
      @content;
    }
  }
}

// Utilizzo
.element {
  @include media-up('md') {
    // Stili per schermi md e superiori
  }
}
```

## 🎨 Utility

### Spacing
```html
<div class="m-3 p-3">Margine e padding</div>
<div class="mt-2 mb-4">Margine top e bottom</div>
<div class="px-4">Padding orizzontale</div>
```

### Display
```html
<div class="d-flex">Flexbox</div>
<div class="d-grid">Grid</div>
<div class="d-none d-md-block">Nascosto su mobile</div>
```

### Position
```html
<div class="position-relative">
  <div class="position-absolute top-0 end-0">
    <!-- Elemento posizionato -->
  </div>
</div>
```

## 🔗 Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Performance](raccolta-interfaccia-parte-e.md#performance-bd547b8812)
- [Accessibilità](raccolta-funzionalita-parte-c.md#accessibility-6ebca0e8e4)
# Componenti Layout

## 📐 Struttura Base

### Container
```html
<div class="container">
  <!-- Contenuto -->
</div>

<div class="container-fluid">
  <!-- Contenuto a larghezza piena -->
</div>
```

### Grid System
```html
<div class="row">
  <div class="col-md-6">
    <!-- Colonna 1 -->
  </div>
  <div class="col-md-6">
    <!-- Colonna 2 -->
  </div>
</div>
```

## 🎯 Layout Specifici

### Header
```html
<header class="header">
  <div class="header-brand">
    <img src="logo.png" alt="Logo">
    <h1>Nome Applicazione</h1>
  </div>
  <nav class="header-nav">
    <!-- Menu -->
  </nav>
  <div class="header-actions">
    <!-- Azioni -->
  </div>
</header>
```

### Sidebar
```html
<aside class="sidebar">
  <div class="sidebar-header">
    <h2>Menu</h2>
  </div>
  <nav class="sidebar-nav">
    <ul>
      <li class="active">
        <a href="#">
          <i class="fas fa-home"></i>
          Dashboard
        </a>
      </li>
      <!-- Altri elementi menu -->
    </ul>
  </nav>
</aside>
```

### Footer
```html
<footer class="footer">
  <div class="footer-content">
    <div class="footer-section">
      <h3>Contatti</h3>
      <!-- Contatti -->
    </div>
    <div class="footer-section">
      <h3>Link Utili</h3>
      <!-- Link -->
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2024 Nome Applicazione</p>
  </div>
</footer>
```

## 📱 Responsive

### Breakpoints
```scss
$breakpoints: (
  'xs': 0,
  'sm': 576px,
  'md': 768px,
  'lg': 992px,
  'xl': 1200px,
  'xxl': 1400px
);
```

### Media Queries
```scss
@mixin media-up($breakpoint) {
  @if map-has-key($breakpoints, $breakpoint) {
    @media (min-width: map-get($breakpoints, $breakpoint)) {
      @content;
    }
  }
}

// Utilizzo
.element {
  @include media-up('md') {
    // Stili per schermi md e superiori
  }
}
```

## 🎨 Utility

### Spacing
```html
<div class="m-3 p-3">Margine e padding</div>
<div class="mt-2 mb-4">Margine top e bottom</div>
<div class="px-4">Padding orizzontale</div>
```

### Display
```html
<div class="d-flex">Flexbox</div>
<div class="d-grid">Grid</div>
<div class="d-none d-md-block">Nascosto su mobile</div>
```

### Position
```html
<div class="position-relative">
  <div class="position-absolute top-0 end-0">
    <!-- Elemento posizionato -->
  </div>
</div>
```

## 🔗 Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Performance](raccolta-interfaccia-parte-e.md#performance-bd547b8812)
- [Accessibilità](raccolta-funzionalita-parte-c.md#accessibility-6ebca0e8e4)


<a id="layout-components-47e86f4ec5"></a>

## layout components

Fonte `layout_components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "layout components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "layout components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Layout

## 📐 Struttura Base

### Container
```html
<div class="container">
  <!-- Contenuto -->
</div>

<div class="container-fluid">
  <!-- Contenuto a larghezza piena -->
</div>
```

### Grid System
```html
<div class="row">
  <div class="col-md-6">
    <!-- Colonna 1 -->
  </div>
  <div class="col-md-6">
    <!-- Colonna 2 -->
  </div>
</div>
```

## 🎯 Layout Specifici

### Header
```html
<header class="header">
  <div class="header-brand">
    <img src="logo.png" alt="Logo">
    <h1>Nome Applicazione</h1>
  </div>
  <nav class="header-nav">
    <!-- Menu -->
  </nav>
  <div class="header-actions">
    <!-- Azioni -->
  </div>
</header>
```

### Sidebar
```html
<aside class="sidebar">
  <div class="sidebar-header">
    <h2>Menu</h2>
  </div>
  <nav class="sidebar-nav">
    <ul>
      <li class="active">
        <a href="#">
          <i class="fas fa-home"></i>
          Dashboard
        </a>
      </li>
      <!-- Altri elementi menu -->
    </ul>
  </nav>
</aside>
```

### Footer
```html
<footer class="footer">
  <div class="footer-content">
    <div class="footer-section">
      <h3>Contatti</h3>
      <!-- Contatti -->
    </div>
    <div class="footer-section">
      <h3>Link Utili</h3>
      <!-- Link -->
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2024 Nome Applicazione</p>
  </div>
</footer>
```

## 📱 Responsive

### Breakpoints
```scss
$breakpoints: (
  'xs': 0,
  'sm': 576px,
  'md': 768px,
  'lg': 992px,
  'xl': 1200px,
  'xxl': 1400px
);
```

### Media Queries
```scss
@mixin media-up($breakpoint) {
  @if map-has-key($breakpoints, $breakpoint) {
    @media (min-width: map-get($breakpoints, $breakpoint)) {
      @content;
    }
  }
}

// Utilizzo
.element {
  @include media-up('md') {
    // Stili per schermi md e superiori
  }
}
```

## 🎨 Utility

### Spacing
```html
<div class="m-3 p-3">Margine e padding</div>
<div class="mt-2 mb-4">Margine top e bottom</div>
<div class="px-4">Padding orizzontale</div>
```

### Display
```html
<div class="d-flex">Flexbox</div>
<div class="d-grid">Grid</div>
<div class="d-none d-md-block">Nascosto su mobile</div>
```

### Position
```html
<div class="position-relative">
  <div class="position-absolute top-0 end-0">
    <!-- Elemento posizionato -->
  </div>
</div>
```

## 🔗 Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Performance](raccolta-interfaccia-parte-e.md#performance-bd547b8812)
- [Accessibilità](raccolta-funzionalita-parte-c.md#accessibility-6ebca0e8e4)


<a id="master-dc847a8e9c"></a>

## master

Fonte `layouts/master.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "master"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "master"
issues: []
discussions: []
status: draft
~~~

</details>

# Master Layout Documentation

## Overview
Il layout `master.blade.php` è il template base per il modulo UI, fornendo la struttura HTML fondamentale per tutte le pagine.

## Struttura

### Meta Tags
```html
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
```

### Asset Management
- Supporto per Laravel Vite
- CSS e JS caricati tramite helper `module_vite()`
- Assets organizzati per modulo

### Content Yield
- Sezione principale del contenuto tramite `@yield('content')`

## Utilizzo
```php
@extends('ui::layouts.master')

@section('content')
    // Contenuto della pagina
@endsection
```

## Recent Changes
- Rimossi conflitti di merge
- Standardizzata l'indentazione
- Migliorata la gestione degli assets con Vite
- Aggiunta documentazione del layout


<a id="layouts-and-themes-a7d38d445a"></a>

## layouts and themes

Fonte `layouts-and-themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "layouts and themes"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "layouts and themes"
issues: []
discussions: []
status: draft
~~~

</details>

### Versione HEAD

# Struttura dei Temi

## Posizionamento Corretto dei Temi

Nel progetto, è fondamentale mantenere una chiara separazione tra moduli funzionali e temi. I temi devono essere posizionati nella directory `Themes`, non nella directory `Modules`.

### Struttura Corretta

```
/laravel/
├── Modules/        # Contiene i moduli funzionali
│   ├── Xot/
│   ├── User/
│   ├── Patient/
│   └── ...
└── Themes/         # Contiene i temi dell'applicazione
    ├── One/        # Tema principale
    └── ...
```

### Errore Identificato

È stato identificato un errore di implementazione: il tema One è stato erroneamente posizionato come modulo in:

```
/laravel/Modules/ThemeOne
```

Quando invece dovrebbe essere posizionato in:

```
/laravel/Themes/One
```

## Conseguenze dell'Errore

Questo posizionamento errato può causare diversi problemi:

1. **Caricamento errato del tema**: Laravel e i gestori di temi cercano i temi nella directory `Themes`
2. **Conflitti di namespace**: I namespace dei temi dovrebbero essere `Themes\NomeTema` e non `Modules\NomeTema`
3. **Problemi di autoloading**: I service provider dei temi potrebbero non essere caricati correttamente
4. **Conflitti con il sistema di moduli**: Il sistema di gestione moduli potrebbe tentare di caricare il tema come un modulo, causando comportamenti imprevisti

## Azione Correttiva

Per correggere questa situazione, è necessario:

1. Spostare il contenuto della directory `Modules/ThemeOne` in `Themes/One`
2. Aggiornare i riferimenti al tema nel codice
3. Aggiornare eventuali service provider che registrano il tema
4. Rigenerare l'autoloader

```bash

# Creare la directory Themes se non esiste
mkdir -p /laravel/Themes

# Spostare il tema nella posizione corretta
mv /laravel/Modules/ThemeOne /laravel/Themes/One

# Rigenerare l'autoloader
cd /laravel
composer dump-autoload -o
```

## Linee Guida per la Gestione dei Temi

### Utilizzo di git subtree

Quando si aggiunge un tema con git subtree, utilizzare il seguente formato:

```bash

# Corretto
git subtree add -P Themes/NomeTema git@repository:owner/theme.git branch --squash

# NON utilizzare (errato)
git subtree add -P Modules/ThemeNome git@repository:owner/theme.git branch --squash
```

### Namespace

I namespace nei file del tema dovrebbero seguire la convenzione:

```php
namespace Themes\NomeTema;
```

e non:

```php
namespace Modules\ThemeNome;
```

## Gestione dei Temi

### Importante: Integrazione con il Modulo Cms

Un'importante considerazione sulla struttura dei temi è che tutta la logica di gestione dei temi è già implementata dal **modulo Cms**. Non è necessario creare un service provider dedicato (come `ThemeServiceProvider`) poiché il modulo Cms si occupa già di:

- Registrare le viste dei temi
- Registrare i componenti Blade dei temi
- Gestire le configurazioni dei temi
- Fornire i meccanismi di switch tra temi diversi

Questo approccio centralizzato garantisce coerenza e riduce la duplicazione del codice, semplificando la manutenzione dell'applicazione.

### Come Funziona l'Integrazione

Il modulo Cms rileva automaticamente i temi nella directory `Themes/` e li registra nel sistema, rendendo disponibili:

- Viste e layout dei temi
- Componenti Blade
- Asset e risorse statiche
- Configurazioni specifiche dei temi

Qualsiasi tentativo di implementare un service provider dedicato per i temi sarebbe ridondante e potrebbe causare conflitti con la gestione esistente implementata dal modulo Cms.

## Struttura Directory

```
laravel/Themes/
├── One/
│   ├── resources/
│   │   ├── views/
│   │   │   ├── home.blade.php
│   │   │   ├── welcome.blade.php
│   │   │   └── ...
│   │   ├── assets/
│   │   └── ...
│   └── ...
└── ...
```

## Componenti del Tema

### Views

Le viste sono organizzate in:
- `home.blade.php`: Template principale della homepage
- `welcome.blade.php`: Template di benvenuto
- Altri template specifici per sezioni

### Assets

Ogni tema può avere i propri:
- CSS
- JavaScript
- Immagini
- Altri file statici

## Sistema di Caricamento

Il contenuto viene caricato dinamicamente attraverso:
```php
{{ $_theme->showPageContent('nome_pagina') }}
```

## Personalizzazione

### Modificare un Tema

1. Identificare il tema corrente
2. Modificare i file necessari
3. Testare le modifiche
4. Documentare i cambiamenti

### Creare un Nuovo Tema

1. Creare una nuova directory in `laravel/Themes/`
2. Copiare la struttura base
3. Personalizzare i file
4. Registrare il tema nel sistema

## Best Practices

- Mantenere la compatibilità con il sistema di temi
- Documentare tutte le personalizzazioni
- Testare su diversi dispositivi
- Seguire le convenzioni di naming
- Mantenere il codice pulito e organizzato

# Layouts e Temi UI

## Gestione conflitti e pulizia componenti hero

## Gestione conflitti azione icone (GetAllIconsAction)

Nel file GetAllIconsAction.php è stato risolto un conflitto mantenendo una sola versione coerente e tipizzata della funzione execute. Sono stati rimossi duplicati e marcatori git, garantendo:
- Robustezza e chiarezza della logica di recupero icone
- Coerenza con le convenzioni PSR-12 e PHP 8.2+
- Facilità di manutenzione futura

Questa scelta evita ambiguità e possibili errori runtime nella gestione delle icone dinamiche.

Per il ragionamento generale sulle strategie di risoluzione, vedi la [documentazione centrale](../../../../../../../docs/risoluzione_conflitti_git.md).

In caso di conflitti nei componenti hero (es. simple.blade.php), è fondamentale:
- Rimuovere codice commentato o superfluo lasciato da template generici o da sviluppi temporanei.
- Mantenere solo la versione corretta e validata dei contenuti (es. titoli, testi, markup).
- Garantire che i componenti hero siano semplici, puliti e aderenti alle specifiche di design del progetto.

**Decisione architetturale**: In simple.blade.php è stato rimosso un blocco di codice commentato relativo a header e menu di esempio, mantenendo solo la struttura effettivamente utilizzata e correggendo il titolo. Questa scelta assicura chiarezza, manutenibilità e coerenza visiva.

Per ulteriori dettagli sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../../../docs/risoluzione_conflitti_git.md).

## Layout System

### Grid System
```blade
{{-- Grid base a 12 colonne --}}
<x-ui::grid cols="12">
    <x-ui::col span="4">Sidebar</x-ui::col>
    <x-ui::col span="8">Content</x-ui::col>
</x-ui::grid>

{{-- Grid responsive --}}
<x-ui::grid cols="1" sm="2" md="3" lg="4">
    <x-ui::col>Item 1</x-ui::col>
    <x-ui::col>Item 2</x-ui::col>
</x-ui::grid>

{{-- Grid con gap --}}
<x-ui::grid cols="3" gap="4">
    <x-ui::col>Card 1</x-ui::col>
    <x-ui::col>Card 2</x-ui::col>
</x-ui::grid>
```

### Container
```blade
{{-- Container standard --}}
<x-ui::container>
    <x-ui::content>
        <!-- Contenuto principale -->
    </x-ui::content>
</x-ui::container>

{{-- Container fluid --}}
<x-ui::container fluid>
    <!-- Contenuto full-width -->
</x-ui::container>

{{-- Container con padding personalizzato --}}
<x-ui::container class="px-4 py-8">
    <!-- Contenuto con padding -->
</x-ui::container>
```

### Layouts Predefiniti

#### AdminLayout
```php
use Modules\UI\Layouts\AdminLayout;

class Dashboard extends Component
{
    protected static string $layout = AdminLayout::class;

    protected function getLayoutData(): array
    {
        return [
            'title' => 'Dashboard',
            'breadcrumbs' => [
                'Home' => route('home'),
                'Dashboard' => null
            ],
            'menu' => [
                [
                    'label' => 'Portafoglio',
                    'icon' => 'heroicon-o-briefcase',
                    'items' => [
                        [
                            'label' => 'Polizze',
                            'route' => 'polizze.index'
                        ]
                    ]
                ]
            ]
        ];
    }
}
```

#### PrintLayout
```php
use Modules\UI\Layouts\PrintLayout;

class StampaPratica extends Component
{
    protected static string $layout = PrintLayout::class;

    protected function getLayoutData(): array
    {
        return [
            'title' => 'Pratica #123',
            'orientation' => 'portrait',
            'pageSize' => 'a4',
            'margins' => [
                'top' => 20,
                'right' => 15,
                'bottom' => 20,
                'left' => 15
            ],
            'header' => view('header'),
            'footer' => view('footer')
        ];
    }
}
```

## Sistema dei Temi

### Configurazione
```php
// config/ui.php
return [
    'theme' => [
        // Colori principali
        'colors' => [
            'primary' => [
                50 => '#f0fdf4',
                100 => '#dcfce7',
                500 => '#22c55e',
                700 => '#15803d',
                900 => '#14532d',
            ],
            'secondary' => [
                500 => '#3b82f6',
            ],
            'success' => '#22c55e',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
        ],

        // Tipografia
        'typography' => [
            'fonts' => [
                'base' => 'Inter var',
                'mono' => 'JetBrains Mono',
            ],
            'sizes' => [
                'base' => '1rem',
                'lg' => '1.125rem',
                'xl' => '1.25rem',
            ],
        ],

        // Spaziature
        'spacing' => [
            'base' => '1rem',
            'lg' => '1.5rem',
            'xl' => '2rem',
        ],

        // Bordi
        'border' => [
            'radius' => '0.375rem',
            'width' => '1px',
        ],

        // Ombre
        'shadows' => [
            'sm' => '0 1px 2px 0 rgb(0 0 0 / 0.05)',
            'md' => '0 4px 6px -1px rgb(0 0 0 / 0.1)',
            'lg' => '0 10px 15px -3px rgb(0 0 0 / 0.1)',
        ],
    ],
];
```

### Personalizzazione Tema

#### Override CSS
```css
/* resources/css/theme.css */
:root {
    --color-primary-500: #22c55e;
    --font-family-base: 'Inter var';
    --spacing-base: 1rem;
}

.dark {
    --color-primary-500: #4ade80;
}
```

#### Estensione Tailwind
```js
// tailwind.config.js
module.exports = {
    theme: {
        extend: {
            colors: {
                primary: {
                    50: 'var(--color-primary-50)',
                    500: 'var(--color-primary-500)',
                    900: 'var(--color-primary-900)',
                },
            },
            fontFamily: {
                sans: ['var(--font-family-base)'],
                mono: ['var(--font-family-mono)'],
            },
            spacing: {
                base: 'var(--spacing-base)',
            },
        },
    },
};
```

### Dark Mode
```php
// Attivazione dark mode
AdminLayout::make()
    ->darkMode(true)
    ->darkModeToggle(true);

// Stili condizionali
<div class="bg-white dark:bg-gray-800">
    <h1 class="text-gray-900 dark:text-white">
        Titolo
    </h1>
</div>
```

### Responsive Design
```blade
{{-- Breakpoints standard --}}
<div class="hidden sm:block md:hidden lg:block">
    <!-- Visibile su small e large, nascosto su medium -->
</div>

{{-- Layout responsive --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
    <!-- Grid responsive -->
</div>

{{-- Tipografia responsive --}}
<h1 class="text-xl md:text-2xl lg:text-3xl">
    <!-- Titolo responsive -->
</h1>
```

### Best Practices

1. **Consistenza**
   - Utilizzare le variabili del tema
   - Mantenere una palette colori coerente
   - Seguire le scale tipografiche

2. **Accessibilità**
   - Garantire contrasto sufficiente
   - Supportare dark mode
   - Testare con screen reader

3. **Performance**
   - Ottimizzare assets
   - Utilizzare lazy loading
   - Minimizzare CSS

4. **Manutenibilità**
   - Documentare personalizzazioni
   - Seguire convenzioni di naming
   - Centralizzare configurazioni
### Versione HEAD

# Struttura dei Temi

## Posizionamento Corretto dei Temi

Nel progetto, è fondamentale mantenere una chiara separazione tra moduli funzionali e temi. I temi devono essere posizionati nella directory `Themes`, non nella directory `Modules`.

### Struttura Corretta

```
/laravel/
├── Modules/        # Contiene i moduli funzionali
│   ├── Xot/
│   ├── User/
│   ├── Patient/
│   └── ...
└── Themes/         # Contiene i temi dell'applicazione
    ├── One/        # Tema principale
    └── ...
```

### Errore Identificato

È stato identificato un errore di implementazione: il tema One è stato erroneamente posizionato come modulo in:

```
/laravel/Modules/ThemeOne
```

Quando invece dovrebbe essere posizionato in:

```
/laravel/Themes/One
```

## Conseguenze dell'Errore

Questo posizionamento errato può causare diversi problemi:

1. **Caricamento errato del tema**: Laravel e i gestori di temi cercano i temi nella directory `Themes`
2. **Conflitti di namespace**: I namespace dei temi dovrebbero essere `Themes\NomeTema` e non `Modules\NomeTema`
3. **Problemi di autoloading**: I service provider dei temi potrebbero non essere caricati correttamente
4. **Conflitti con il sistema di moduli**: Il sistema di gestione moduli potrebbe tentare di caricare il tema come un modulo, causando comportamenti imprevisti

## Azione Correttiva

Per correggere questa situazione, è necessario:

1. Spostare il contenuto della directory `Modules/ThemeOne` in `Themes/One`
2. Aggiornare i riferimenti al tema nel codice
3. Aggiornare eventuali service provider che registrano il tema
4. Rigenerare l'autoloader

```bash
# Creare la directory Themes se non esiste
mkdir -p /laravel/Themes

# Spostare il tema nella posizione corretta
mv /laravel/Modules/ThemeOne /laravel/Themes/One

# Rigenerare l'autoloader
cd /laravel
composer dump-autoload -o
```

## Linee Guida per la Gestione dei Temi

### Utilizzo di git subtree

Quando si aggiunge un tema con git subtree, utilizzare il seguente formato:

```bash
# Corretto
git subtree add -P Themes/NomeTema git@repository:owner/theme.git branch --squash

# NON utilizzare (errato)
git subtree add -P Modules/ThemeNome git@repository:owner/theme.git branch --squash
```

### Namespace

I namespace nei file del tema dovrebbero seguire la convenzione:

```php
namespace Themes\NomeTema;
```

e non:

```php
namespace Modules\ThemeNome;
```

## Gestione dei Temi

### Importante: Integrazione con il Modulo Cms

Un'importante considerazione sulla struttura dei temi è che tutta la logica di gestione dei temi è già implementata dal **modulo Cms**. Non è necessario creare un service provider dedicato (come `ThemeServiceProvider`) poiché il modulo Cms si occupa già di:

- Registrare le viste dei temi
- Registrare i componenti Blade dei temi
- Gestire le configurazioni dei temi
- Fornire i meccanismi di switch tra temi diversi

Questo approccio centralizzato garantisce coerenza e riduce la duplicazione del codice, semplificando la manutenzione dell'applicazione.

### Come Funziona l'Integrazione

Il modulo Cms rileva automaticamente i temi nella directory `Themes/` e li registra nel sistema, rendendo disponibili:

- Viste e layout dei temi
- Componenti Blade
- Asset e risorse statiche
- Configurazioni specifiche dei temi

Qualsiasi tentativo di implementare un service provider dedicato per i temi sarebbe ridondante e potrebbe causare conflitti con la gestione esistente implementata dal modulo Cms.

## Struttura Directory

```
laravel/Themes/
├── One/
│   ├── resources/
│   │   ├── views/
│   │   │   ├── home.blade.php
│   │   │   ├── welcome.blade.php
│   │   │   └── ...
│   │   ├── assets/
│   │   └── ...
│   └── ...
└── ...
```

## Componenti del Tema

### Views

Le viste sono organizzate in:
- `home.blade.php`: Template principale della homepage
- `welcome.blade.php`: Template di benvenuto
- Altri template specifici per sezioni

### Assets

Ogni tema può avere i propri:
- CSS
- JavaScript
- Immagini
- Altri file statici

## Sistema di Caricamento

Il contenuto viene caricato dinamicamente attraverso:
```php
{{ $_theme->showPageContent('nome_pagina') }}
```

## Personalizzazione

### Modificare un Tema

1. Identificare il tema corrente
2. Modificare i file necessari
3. Testare le modifiche
4. Documentare i cambiamenti

### Creare un Nuovo Tema

1. Creare una nuova directory in `laravel/Themes/`
2. Copiare la struttura base
3. Personalizzare i file
4. Registrare il tema nel sistema

## Best Practices

- Mantenere la compatibilità con il sistema di temi
- Documentare tutte le personalizzazioni
- Testare su diversi dispositivi
- Seguire le convenzioni di naming
- Mantenere il codice pulito e organizzato

# Layouts e Temi UI

## Gestione conflitti e pulizia componenti hero

## Gestione conflitti azione icone (GetAllIconsAction)

Nel file GetAllIconsAction.php è stato risolto un conflitto mantenendo una sola versione coerente e tipizzata della funzione execute. Sono stati rimossi duplicati e marcatori git, garantendo:
- Robustezza e chiarezza della logica di recupero icone
- Coerenza con le convenzioni PSR-12 e PHP 8.2+
- Facilità di manutenzione futura

Questa scelta evita ambiguità e possibili errori runtime nella gestione delle icone dinamiche.

Per il ragionamento generale sulle strategie di risoluzione, vedi la [documentazione centrale](../../../../../../../docs/project/risoluzione_conflitti_git.md).
Per il ragionamento generale sulle strategie di risoluzione, vedi la [documentazione centrale](../../../../../../../docs/project/risoluzione_conflitti_git.md).
Per il ragionamento generale sulle strategie di risoluzione, vedi la [documentazione centrale](../../../../../../../docs/project/risoluzione_conflitti_git.md).

In caso di conflitti nei componenti hero (es. simple.blade.php), è fondamentale:
- Rimuovere codice commentato o superfluo lasciato da template generici o da sviluppi temporanei.
- Mantenere solo la versione corretta e validata dei contenuti (es. titoli, testi, markup).
- Garantire che i componenti hero siano semplici, puliti e aderenti alle specifiche di design del progetto.

**Decisione architetturale**: In simple.blade.php è stato rimosso un blocco di codice commentato relativo a header e menu di esempio, mantenendo solo la struttura effettivamente utilizzata e correggendo il titolo. Questa scelta assicura chiarezza, manutenibilità e coerenza visiva.

Per ulteriori dettagli sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../../../docs/project/risoluzione_conflitti_git.md).
Per ulteriori dettagli sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../../../docs/project/risoluzione_conflitti_git.md).
Per ulteriori dettagli sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../../../docs/project/risoluzione_conflitti_git.md).

## Layout System

### Grid System
```blade
{{-- Grid base a 12 colonne --}}
<x-ui::grid cols="12">
    <x-ui::col span="4">Sidebar</x-ui::col>
    <x-ui::col span="8">Content</x-ui::col>
</x-ui::grid>

{{-- Grid responsive --}}
<x-ui::grid cols="1" sm="2" md="3" lg="4">
    <x-ui::col>Item 1</x-ui::col>
    <x-ui::col>Item 2</x-ui::col>
</x-ui::grid>

{{-- Grid con gap --}}
<x-ui::grid cols="3" gap="4">
    <x-ui::col>Card 1</x-ui::col>
    <x-ui::col>Card 2</x-ui::col>
</x-ui::grid>
```

### Container
```blade
{{-- Container standard --}}
<x-ui::container>
    <x-ui::content>
        <!-- Contenuto principale -->
    </x-ui::content>
</x-ui::container>

{{-- Container fluid --}}
<x-ui::container fluid>
    <!-- Contenuto full-width -->
</x-ui::container>

{{-- Container con padding personalizzato --}}
<x-ui::container class="px-4 py-8">
    <!-- Contenuto con padding -->
</x-ui::container>
```

### Layouts Predefiniti

#### AdminLayout
```php
use Modules\UI\Layouts\AdminLayout;

class Dashboard extends Component
{
    protected static string $layout = AdminLayout::class;

    protected function getLayoutData(): array
    {
        return [
            'title' => 'Dashboard',
            'breadcrumbs' => [
                'Home' => route('home'),
                'Dashboard' => null
            ],
            'menu' => [
                [
                    'label' => 'Portafoglio',
                    'icon' => 'heroicon-o-briefcase',
                    'items' => [
                        [
                            'label' => 'Polizze',
                            'route' => 'polizze.index'
                        ]
                    ]
                ]
            ]
        ];
    }
}
```

#### PrintLayout
```php
use Modules\UI\Layouts\PrintLayout;

class StampaPratica extends Component
{
    protected static string $layout = PrintLayout::class;

    protected function getLayoutData(): array
    {
        return [
            'title' => 'Pratica #123',
            'orientation' => 'portrait',
            'pageSize' => 'a4',
            'margins' => [
                'top' => 20,
                'right' => 15,
                'bottom' => 20,
                'left' => 15
            ],
            'header' => view('header'),
            'footer' => view('footer')
        ];
    }
}
```

## Sistema dei Temi

### Configurazione
```php
// config/ui.php
return [
    'theme' => [
        // Colori principali
        'colors' => [
            'primary' => [
                50 => '#f0fdf4',
                100 => '#dcfce7',
                500 => '#22c55e',
                700 => '#15803d',
                900 => '#14532d',
            ],
            'secondary' => [
                500 => '#3b82f6',
            ],
            'success' => '#22c55e',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
        ],

        // Tipografia
        'typography' => [
            'fonts' => [
                'base' => 'Inter var',
                'mono' => 'JetBrains Mono',
            ],
            'sizes' => [
                'base' => '1rem',
                'lg' => '1.125rem',
                'xl' => '1.25rem',
            ],
        ],

        // Spaziature
        'spacing' => [
            'base' => '1rem',
            'lg' => '1.5rem',
            'xl' => '2rem',
        ],

        // Bordi
        'border' => [
            'radius' => '0.375rem',
            'width' => '1px',
        ],

        // Ombre
        'shadows' => [
            'sm' => '0 1px 2px 0 rgb(0 0 0 / 0.05)',
            'md' => '0 4px 6px -1px rgb(0 0 0 / 0.1)',
            'lg' => '0 10px 15px -3px rgb(0 0 0 / 0.1)',
        ],
    ],
];
```

### Personalizzazione Tema

#### Override CSS
```css
/* resources/css/theme.css */
:root {
    --color-primary-500: #22c55e;
    --font-family-base: 'Inter var';
    --spacing-base: 1rem;
}

.dark {
    --color-primary-500: #4ade80;
}
```

#### Estensione Tailwind
```js
// tailwind.config.js
module.exports = {
    theme: {
        extend: {
            colors: {
                primary: {
                    50: 'var(--color-primary-50)',
                    500: 'var(--color-primary-500)',
                    900: 'var(--color-primary-900)',
                },
            },
            fontFamily: {
                sans: ['var(--font-family-base)'],
                mono: ['var(--font-family-mono)'],
            },
            spacing: {
                base: 'var(--spacing-base)',
            },
        },
    },
};
```

### Dark Mode
```php
// Attivazione dark mode
AdminLayout::make()
    ->darkMode(true)
    ->darkModeToggle(true);

// Stili condizionali
<div class="bg-white dark:bg-gray-800">
    <h1 class="text-gray-900 dark:text-white">
        Titolo
    </h1>
</div>
```

### Responsive Design
```blade
{{-- Breakpoints standard --}}
<div class="hidden sm:block md:hidden lg:block">
    <!-- Visibile su small e large, nascosto su medium -->
</div>

{{-- Layout responsive --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
    <!-- Grid responsive -->
</div>

{{-- Tipografia responsive --}}
<h1 class="text-xl md:text-2xl lg:text-3xl">
    <!-- Titolo responsive -->
</h1>
```

### Best Practices

1. **Consistenza**
   - Utilizzare le variabili del tema
   - Mantenere una palette colori coerente
   - Seguire le scale tipografiche

2. **Accessibilità**
   - Garantire contrasto sufficiente
   - Supportare dark mode
   - Testare con screen reader

3. **Performance**
   - Ottimizzare assets
   - Utilizzare lazy loading
   - Minimizzare CSS

4. **Manutenibilità**
   - Documentare personalizzazioni
   - Seguire convenzioni di naming
   - Centralizzare configurazioni


<a id="layouts-and-themes-ccfa11d50a"></a>

## layouts and themes

Fonte `layouts_and_themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "layouts and themes"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "layouts and themes"
issues: []
discussions: []
status: draft
~~~

</details>

### Versione HEAD

# Struttura dei Temi

## Posizionamento Corretto dei Temi

Nel progetto, è fondamentale mantenere una chiara separazione tra moduli funzionali e temi. I temi devono essere posizionati nella directory `Themes`, non nella directory `Modules`.

### Struttura Corretta

```
/laravel/
├── Modules/        # Contiene i moduli funzionali
│   ├── Xot/
│   ├── User/
│   ├── Patient/
│   └── ...
└── Themes/         # Contiene i temi dell'applicazione
    ├── One/        # Tema principale
    └── ...
```

### Errore Identificato

È stato identificato un errore di implementazione: il tema One è stato erroneamente posizionato come modulo in:

```
/laravel/Modules/ThemeOne
```

Quando invece dovrebbe essere posizionato in:

```
/laravel/Themes/One
```

## Conseguenze dell'Errore

Questo posizionamento errato può causare diversi problemi:

1. **Caricamento errato del tema**: Laravel e i gestori di temi cercano i temi nella directory `Themes`
2. **Conflitti di namespace**: I namespace dei temi dovrebbero essere `Themes\NomeTema` e non `Modules\NomeTema`
3. **Problemi di autoloading**: I service provider dei temi potrebbero non essere caricati correttamente
4. **Conflitti con il sistema di moduli**: Il sistema di gestione moduli potrebbe tentare di caricare il tema come un modulo, causando comportamenti imprevisti

## Azione Correttiva

Per correggere questa situazione, è necessario:

1. Spostare il contenuto della directory `Modules/ThemeOne` in `Themes/One`
2. Aggiornare i riferimenti al tema nel codice
3. Aggiornare eventuali service provider che registrano il tema
4. Rigenerare l'autoloader

```bash
# Creare la directory Themes se non esiste
mkdir -p /laravel/Themes

# Spostare il tema nella posizione corretta
mv /laravel/Modules/ThemeOne /laravel/Themes/One

# Rigenerare l'autoloader
cd /laravel
composer dump-autoload -o
```

## Linee Guida per la Gestione dei Temi

### Utilizzo di git subtree

Quando si aggiunge un tema con git subtree, utilizzare il seguente formato:

```bash
# Corretto
git subtree add -P Themes/NomeTema git@repository:owner/theme.git branch --squash

# NON utilizzare (errato)
git subtree add -P Modules/ThemeNome git@repository:owner/theme.git branch --squash
```

### Namespace

I namespace nei file del tema dovrebbero seguire la convenzione:

```php
namespace Themes\NomeTema;
```

e non:

```php
namespace Modules\ThemeNome;
```

## Gestione dei Temi

### Importante: Integrazione con il Modulo Cms

Un'importante considerazione sulla struttura dei temi è che tutta la logica di gestione dei temi è già implementata dal **modulo Cms**. Non è necessario creare un service provider dedicato (come `ThemeServiceProvider`) poiché il modulo Cms si occupa già di:

- Registrare le viste dei temi
- Registrare i componenti Blade dei temi
- Gestire le configurazioni dei temi
- Fornire i meccanismi di switch tra temi diversi

Questo approccio centralizzato garantisce coerenza e riduce la duplicazione del codice, semplificando la manutenzione dell'applicazione.

### Come Funziona l'Integrazione

Il modulo Cms rileva automaticamente i temi nella directory `Themes/` e li registra nel sistema, rendendo disponibili:

- Viste e layout dei temi
- Componenti Blade
- Asset e risorse statiche
- Configurazioni specifiche dei temi

Qualsiasi tentativo di implementare un service provider dedicato per i temi sarebbe ridondante e potrebbe causare conflitti con la gestione esistente implementata dal modulo Cms.

## Struttura Directory

```
laravel/Themes/
├── One/
│   ├── resources/
│   │   ├── views/
│   │   │   ├── home.blade.php
│   │   │   ├── welcome.blade.php
│   │   │   └── ...
│   │   ├── assets/
│   │   └── ...
│   └── ...
└── ...
```

## Componenti del Tema

### Views

Le viste sono organizzate in:
- `home.blade.php`: Template principale della homepage
- `welcome.blade.php`: Template di benvenuto
- Altri template specifici per sezioni

### Assets

Ogni tema può avere i propri:
- CSS
- JavaScript
- Immagini
- Altri file statici

## Sistema di Caricamento

Il contenuto viene caricato dinamicamente attraverso:
```php
{{ $_theme->showPageContent('nome_pagina') }}
```

## Personalizzazione

### Modificare un Tema

1. Identificare il tema corrente
2. Modificare i file necessari
3. Testare le modifiche
4. Documentare i cambiamenti

### Creare un Nuovo Tema

1. Creare una nuova directory in `laravel/Themes/`
2. Copiare la struttura base
3. Personalizzare i file
4. Registrare il tema nel sistema

## Best Practices

- Mantenere la compatibilità con il sistema di temi
- Documentare tutte le personalizzazioni
- Testare su diversi dispositivi
- Seguire le convenzioni di naming
- Mantenere il codice pulito e organizzato

# Layouts e Temi UI

## Gestione conflitti e pulizia componenti hero

## Gestione conflitti azione icone (GetAllIconsAction)

Nel file GetAllIconsAction.php è stato risolto un conflitto mantenendo una sola versione coerente e tipizzata della funzione execute. Sono stati rimossi duplicati e marcatori git, garantendo:
- Robustezza e chiarezza della logica di recupero icone
- Coerenza con le convenzioni PSR-12 e PHP 8.2+
- Facilità di manutenzione futura

Questa scelta evita ambiguità e possibili errori runtime nella gestione delle icone dinamiche.

Per il ragionamento generale sulle strategie di risoluzione, vedi la [documentazione centrale](../../../../../../../docs/risoluzione_conflitti_git.md).

In caso di conflitti nei componenti hero (es. simple.blade.php), è fondamentale:
- Rimuovere codice commentato o superfluo lasciato da template generici o da sviluppi temporanei.
- Mantenere solo la versione corretta e validata dei contenuti (es. titoli, testi, markup).
- Garantire che i componenti hero siano semplici, puliti e aderenti alle specifiche di design del progetto.

**Decisione architetturale**: In simple.blade.php è stato rimosso un blocco di codice commentato relativo a header e menu di esempio, mantenendo solo la struttura effettivamente utilizzata e correggendo il titolo. Questa scelta assicura chiarezza, manutenibilità e coerenza visiva.

Per ulteriori dettagli sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../../../docs/risoluzione_conflitti_git.md).

## Layout System

### Grid System
```blade
{{-- Grid base a 12 colonne --}}
<x-ui::grid cols="12">
    <x-ui::col span="4">Sidebar</x-ui::col>
    <x-ui::col span="8">Content</x-ui::col>
</x-ui::grid>

{{-- Grid responsive --}}
<x-ui::grid cols="1" sm="2" md="3" lg="4">
    <x-ui::col>Item 1</x-ui::col>
    <x-ui::col>Item 2</x-ui::col>
</x-ui::grid>

{{-- Grid con gap --}}
<x-ui::grid cols="3" gap="4">
    <x-ui::col>Card 1</x-ui::col>
    <x-ui::col>Card 2</x-ui::col>
</x-ui::grid>
```

### Container
```blade
{{-- Container standard --}}
<x-ui::container>
    <x-ui::content>
        <!-- Contenuto principale -->
    </x-ui::content>
</x-ui::container>

{{-- Container fluid --}}
<x-ui::container fluid>
    <!-- Contenuto full-width -->
</x-ui::container>

{{-- Container con padding personalizzato --}}
<x-ui::container class="px-4 py-8">
    <!-- Contenuto con padding -->
</x-ui::container>
```

### Layouts Predefiniti

#### AdminLayout
```php
use Modules\UI\Layouts\AdminLayout;

class Dashboard extends Component
{
    protected static string $layout = AdminLayout::class;

    protected function getLayoutData(): array
    {
        return [
            'title' => 'Dashboard',
            'breadcrumbs' => [
                'Home' => route('home'),
                'Dashboard' => null
            ],
            'menu' => [
                [
                    'label' => 'Portafoglio',
                    'icon' => 'heroicon-o-briefcase',
                    'items' => [
                        [
                            'label' => 'Polizze',
                            'route' => 'polizze.index'
                        ]
                    ]
                ]
            ]
        ];
    }
}
```

#### PrintLayout
```php
use Modules\UI\Layouts\PrintLayout;

class StampaPratica extends Component
{
    protected static string $layout = PrintLayout::class;

    protected function getLayoutData(): array
    {
        return [
            'title' => 'Pratica #123',
            'orientation' => 'portrait',
            'pageSize' => 'a4',
            'margins' => [
                'top' => 20,
                'right' => 15,
                'bottom' => 20,
                'left' => 15
            ],
            'header' => view('header'),
            'footer' => view('footer')
        ];
    }
}
```

## Sistema dei Temi

### Configurazione
```php
// config/ui.php
return [
    'theme' => [
        // Colori principali
        'colors' => [
            'primary' => [
                50 => '#f0fdf4',
                100 => '#dcfce7',
                500 => '#22c55e',
                700 => '#15803d',
                900 => '#14532d',
            ],
            'secondary' => [
                500 => '#3b82f6',
            ],
            'success' => '#22c55e',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
        ],

        // Tipografia
        'typography' => [
            'fonts' => [
                'base' => 'Inter var',
                'mono' => 'JetBrains Mono',
            ],
            'sizes' => [
                'base' => '1rem',
                'lg' => '1.125rem',
                'xl' => '1.25rem',
            ],
        ],

        // Spaziature
        'spacing' => [
            'base' => '1rem',
            'lg' => '1.5rem',
            'xl' => '2rem',
        ],

        // Bordi
        'border' => [
            'radius' => '0.375rem',
            'width' => '1px',
        ],

        // Ombre
        'shadows' => [
            'sm' => '0 1px 2px 0 rgb(0 0 0 / 0.05)',
            'md' => '0 4px 6px -1px rgb(0 0 0 / 0.1)',
            'lg' => '0 10px 15px -3px rgb(0 0 0 / 0.1)',
        ],
    ],
];
```

### Personalizzazione Tema

#### Override CSS
```css
/* resources/css/theme.css */
:root {
    --color-primary-500: #22c55e;
    --font-family-base: 'Inter var';
    --spacing-base: 1rem;
}

.dark {
    --color-primary-500: #4ade80;
}
```

#### Estensione Tailwind
```js
// tailwind.config.js
module.exports = {
    theme: {
        extend: {
            colors: {
                primary: {
                    50: 'var(--color-primary-50)',
                    500: 'var(--color-primary-500)',
                    900: 'var(--color-primary-900)',
                },
            },
            fontFamily: {
                sans: ['var(--font-family-base)'],
                mono: ['var(--font-family-mono)'],
            },
            spacing: {
                base: 'var(--spacing-base)',
            },
        },
    },
};
```

### Dark Mode
```php
// Attivazione dark mode
AdminLayout::make()
    ->darkMode(true)
    ->darkModeToggle(true);

// Stili condizionali
<div class="bg-white dark:bg-gray-800">
    <h1 class="text-gray-900 dark:text-white">
        Titolo
    </h1>
</div>
```

### Responsive Design
```blade
{{-- Breakpoints standard --}}
<div class="hidden sm:block md:hidden lg:block">
    <!-- Visibile su small e large, nascosto su medium -->
</div>

{{-- Layout responsive --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
    <!-- Grid responsive -->
</div>

{{-- Tipografia responsive --}}
<h1 class="text-xl md:text-2xl lg:text-3xl">
    <!-- Titolo responsive -->
</h1>
```

### Best Practices

1. **Consistenza**
   - Utilizzare le variabili del tema
   - Mantenere una palette colori coerente
   - Seguire le scale tipografiche

2. **Accessibilità**
   - Garantire contrasto sufficiente
   - Supportare dark mode
   - Testare con screen reader

3. **Performance**
   - Ottimizzare assets
   - Utilizzare lazy loading
   - Minimizzare CSS

4. **Manutenibilità**
   - Documentare personalizzazioni
   - Seguire convenzioni di naming
   - Centralizzare configurazioni


<a id="mobile-camera-filament-blueprint-8ce689c055"></a>

## ImageSpatie / SpatieDocumentUpload: Filament Blueprint

Fonte `mobile-camera-filament-blueprint.md`

# ImageSpatie / SpatieDocumentUpload: Filament Blueprint

## Component Design (BMAD + Ponytail)
- `SpatieDocumentUpload::make()` standardizes upload: `SpatieMediaLibraryFileUpload`, `disk('private')`, `preserveFilenames()`, `maxSize(10240)`, `acceptedFileTypes` includes `image/heic`, `image/webp`
- `ImageSpatie` block uses `SpatieMediaLibraryFileUpload::make('image')` with `live()`, `imagePreviewHeight('666')`, `maxSize(102400)` (100MB), `disk('local')`
- After state update: `$record->addMedia($state)->withResponsiveImages()->toMediaCollection($collectionName)`

## Mobile Upload Fix Integration
- `media-library` config: `image_driver=imagick` (required for HEIC), `max_file_size=50MB`
- PHP limits: `upload_max_filesize=20M`, `post_max_size=20M`
- Without Imagick active (`conf.d/20-imagick.ini` linked), `withResponsiveImages()` fails on iPhone HEIC

## Verification
- `php -m | grep imagick`: active
- `php artisan config:clear`: apply media-library settings


<a id="module-icons-design-system-9c1c64f095"></a>

## module icons design system

Fonte `module-icons-design-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module icons design system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module icons design system"
issues: []
discussions: []
status: draft
~~~

</details>

# Sistema di Design per Icone SVG dei Moduli

## Principi di Design

### Coerenza Visiva

- **Viewbox standardizzato**: `0 0 24 24` per tutte le icone
- **Stroke width**: `1.5` come standard, `1` per dettagli fini, `2` per elementi enfatizzati
- **Colore**: Utilizzo di `currentColor` per adattarsi automaticamente al tema
- **Accessibilità**: `aria-hidden="true"` e `role="img"` per screen reader

### Animazioni Sottili

- **Durata**: 1.5-3 secondi per cicli completi
- **Easing**: `ease-in-out` per movimenti naturali
- **Rispetto accessibilità**: `@media (prefers-reduced-motion: reduce)` disabilita animazioni
- **Performance**: Animazioni CSS invece di JavaScript

### Supporto Dark Theme

- **Opacità variabile**: Utilizzata per creare profondità senza colori fissi
- **currentColor**: Si adatta automaticamente al tema corrente
- **Contrasti**: Testati sia in light che dark mode

## Icone per Modulo

### Chart Module
**Concetto**: Visualizzazione dati con grafici a barre e linee di trend
**Animazioni**:
- Barre che crescono (`growBar`)
- Linea che si disegna (`drawLine`)
- Punti che pulsano (`pulse`)

### CMS Module
**Concetto**: Gestione contenuti con documento e strumenti di editing
**Animazioni**:
- Pagina che scivola (`slideIn`)
- Testo che appare come macchina da scrivere (`typewriter`)
- Icona di modifica che pulsa (`editPulse`)

### Geo Module
**Concetto**: Localizzazione geografica con globo e pin
**Animazioni**:
- Pin che rimbalza (`bounce`)
- Cerchi di localizzazione che si espandono (`ripple`)
- Globo che ruota lentamente (`rotate`)

### <nome progetto> Module
**Concetto**: Salute e medicina con cuore e simboli medici
**Animazioni**:
- Cuore che batte (`heartbeat`)
- Croce medica che brilla (`glow`)
- Linea del battito cardiaco (`pulse`)

### FormBuilder Module (Migliorato)
**Concetto**: Costruzione form con campi e strumenti
**Animazioni**:
- Campi che scivolano verso l'alto (`slideUp`)
- Cursore che lampeggia (`blink`)
- Checkbox che si anima (`checkmark`)

## Linee Guida Tecniche

### Struttura File SVG
```xml
<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg"
     fill="none"
     viewBox="0 0 24 24"
     stroke="currentColor"
     stroke-width="1.5"
     aria-hidden="true"
     role="img">
    <style>
        /* Animazioni CSS */
        @media (prefers-reduced-motion: reduce) {
            * { animation: none; }
        }
    </style>
    <!-- Contenuto SVG -->
</svg>
```

### Best Practices
1. **Posizionamento**: Ogni modulo deve avere `resources/svg/icon.svg`
2. **Naming**: File sempre chiamato `icon.svg`
3. **Dimensioni**: Ottimizzato per 24x24px ma scalabile
4. **Performance**: Animazioni leggere, max 3 elementi animati per icona
5. **Semantica**: Icona deve rappresentare chiaramente la funzione del modulo

### Registrazione nei ServiceProvider
```php
// Nel ServiceProvider del modulo
FilamentAsset::register([
    Svg::make('module-icon', __DIR__.'/../resources/svg/icon.svg'),
], $this->module_name);

FilamentIcon::register([
    'module-prefix-icon' => 'module-icon',
]);
```

### Utilizzo nei File di Traduzione
```php
// Modules/{ModuleName}/lang/it/navigation.php
return [
    'label' => 'Nome Modulo',
    'icon' => 'module-prefix-icon',
];
```

## Validazione Design

### Checklist Qualità
- [ ] Icona rappresenta chiaramente la funzione del modulo
- [ ] Animazioni sono sottili e non distraggono
- [ ] Supporta sia light che dark theme
- [ ] Rispetta le preferenze di accessibilità
- [ ] File ottimizzato (< 5KB)
- [ ] Testato su diverse dimensioni (16px, 24px, 32px)

### Test di Compatibilità
- [ ] Chrome/Chromium
- [ ] Firefox
- [ ] Safari
- [ ] Edge
- [ ] Mobile browsers

## Manutenzione

### Aggiornamenti
- Mantenere coerenza con il design system esistente
- Testare sempre in entrambi i temi (light/dark)
- Validare accessibilità dopo ogni modifica
- Documentare cambiamenti significativi

### Troubleshooting
- **Icona non appare**: Verificare registrazione nel ServiceProvider
- **Animazione non funziona**: Controllare supporto CSS animations nel browser
- **Colori sbagliati**: Verificare uso di `currentColor` invece di colori fissi

## Collegamenti
- [UI Module Icons](../laravel/modules/ui/docs/icons.md)
- [Filament Icon Registration](../laravel/modules/xot/docs/filament-assets.md)
- [Accessibility Guidelines](../../docs/accessibility-standards.md)


<a id="navigation-components-559f42e0a1"></a>

## navigation components

Fonte `navigation-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "navigation components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "navigation components"
issues: []
discussions: []
module: theme
topic: navigation-components
canonical: ../../../Themes/docs/shared-components/navigation-components.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/navigation-components.md


<a id="navigation-components-2e2c4ff9a8"></a>

## Componenti di Navigazione

Fonte `navigation_components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Componenti di Navigazione"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "componenti di navigazione ui"
~~~

</details>

# Componenti di Navigazione

## Indice
- [Panoramica](#panoramica)
- [Componenti Disponibili](#componenti-disponibili)
- [Gestione dell'Autenticazione](#gestione-dellautenticazione)
- [Localizzazione](#localizzazione)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti di navigazione , con particolare attenzione alla gestione condizionale dell'autenticazione e alla localizzazione.

## Componenti Disponibili

### Componenti di Navigazione Principali

- `<x-blocks.navigation.user-dropdown>` - Dropdown utente (visualizzato solo per utenti autenticati)
- `<x-blocks.navigation.login-buttons>` - Pulsanti di login/registrazione (visualizzati solo per utenti non autenticati)
- `<x-blocks.navigation.language-switcher>` - Selettore della lingua

## Gestione dell'Autenticazione

Il componente `user-dropdown` è progettato per gestire automaticamente la visualizzazione condizionale in base allo stato di autenticazione dell'utente:

```blade
@props([
    'alignment' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white dark:bg-gray-800',
])

@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    $user = $user ?? auth()->user();
    $locale = LaravelLocalization::getCurrentLocale();
    $isLoggedIn = auth()->check();
@endphp

@if($isLoggedIn)
    {{-- Dropdown per utente loggato --}}
    <!-- Contenuto del dropdown utente -->
@else
    {{-- Link di login/register per utente non loggato --}}
    <div class="flex items-center space-x-4">
        <a href="/{{ $locale }}/auth/login" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
            {{ __('auth.login.title') }}
        </a>
        <a href="/{{ $locale }}/auth/register" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
            {{ __('auth.register.title') }}
        </a>
    </div>
@endif
```

## Localizzazione

I componenti di navigazione devono utilizzare sempre le funzioni di localizzazione di Laravel e mcamara/laravel-localization:

```blade
@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    $locale = LaravelLocalization::getCurrentLocale();
@endphp

<a href="/{{ $locale }}/profile">{{ __('auth.user_dropdown.profile') }}</a>
```

### Traduzioni Necessarie

Assicurarsi che le seguenti chiavi di traduzione siano definite in `/var/www/html/saluteora/laravel/lang/{locale}/auth.php`:

```php
return [
    'login' => [
        'title' => 'Accedi',
        // altri campi
    ],
    'register' => [
        'title' => 'Registrati',
        // altri campi
    ],
    'user_dropdown' => [
        'manage_account' => 'Gestisci Account',
        'profile' => 'Profilo',
        'settings' => 'Impostazioni',
        'logout' => 'Esci',
    ],
    // altre sezioni
];
```

## Best Practices

1. **Gestione condizionale dell'autenticazione**:
   - Utilizzare sempre `auth()->check()` per verificare lo stato di autenticazione
   - Mostrare il dropdown utente solo per utenti autenticati
   - Mostrare i pulsanti di login/registrazione solo per utenti non autenticati

2. **Percorsi localizzati**:
   - Utilizzare sempre `LaravelLocalization::getCurrentLocale()` per ottenere la lingua corrente
   - Costruire i percorsi con il prefisso della lingua: `/{{ $locale }}/percorso`
   - Non utilizzare `route()` per percorsi frontend, a meno che non siano rotte predefinite di Laravel

3. **Traduzioni**:
   - Utilizzare sempre le chiavi di traduzione complete (es. `auth.user_dropdown.profile`)
   - Non utilizzare stringhe hardcoded
   - Assicurarsi che tutte le chiavi utilizzate esistano nei file di traduzione

4. **Componenti Filament**:
   - Utilizzare i componenti Filament per icone e avatar: `<x-filament::icon>`, `<x-filament::avatar>`
   - Utilizzare i componenti Filament per i dropdown quando possibile
   - Utilizzare i separatori corretti nei dropdown (div con bordo, non componenti inesistenti)


<a id="radio-collection-component-c029450d06"></a>

## radio collection component

Fonte `radio-collection-component.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "radio collection component"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "radio collection component"
issues: []
discussions: []
status: draft
~~~

</details>

# RadioCollection Component

## Overview

The RadioCollection component provides a customizable radio button group for Filament forms, allowing for custom item rendering and flexible data binding.

## Architecture

### Class Structure

- **Namespace**: `Modules\UI\Filament\Forms\Components`
- **Extends**: `Filament\Forms\Components\Field`
- **Key Methods**:
  - `options(Collection $options)`: Set the collection of options
  - `itemView(string $view)`: Set custom item view
  - `valueKey(string $key)`: Set the key used for option values

### Template Structure

- **Location**: `resources/views/filament/forms/components/radio-collection.blade.php`
- **Features**:
  - Custom item rendering
  - Hover and active states
  - Accessibility support
  - Dark mode compatibility

## Usage

### Basic Usage

```php
RadioCollection::make('status')
    ->options(collect([
        ['id' => 'active', 'name' => 'Active'],
        ['id' => 'inactive', 'name' => 'Inactive']
    ]))
    ->itemView('path.to.custom-view')
    ->valueKey('id')
```

### Custom Item View

Create a Blade view that will be rendered for each item:

```blade
<!-- resources/views/path/to/custom-view.blade.php -->
<div>
    <h3 class="font-medium">{{ $item['name'] }}</h3>
    @if(isset($item['description']))
        <p class="text-sm text-gray-500">{{ $item['description'] }}</p>
    @endif
</div>
```

## Known Issues

### Selection Problems

If radio buttons are not selecting properly, check:

1. Ensure `wire:key` is unique for each option
2. Verify that `$getStatePath()` is resolving correctly
3. Check for JavaScript errors in the console
4. Ensure the component is properly initialized in a Livewire context

## Best Practices

1. Always provide a unique `valueKey` if not using 'id'
2. Keep item views simple and focused
3. Test in both light and dark modes
4. Verify accessibility of custom item views

## Troubleshooting

### Radio Buttons Not Selecting

1. Check browser console for JavaScript errors
2. Verify Livewire component is properly initialized
3. Ensure the state path is correct and accessible
4. Test with default item view to isolate the issue

### State Not Updating

1. Verify the `wire:model` binding is correct
2. Check if any JavaScript is preventing form submission
3. Ensure the parent form is properly set up for Livewire

## Related Components

- `CheckboxList`
- `Select`
- `Radio`

## Changelog

### [DATE]

- Initial documentation
- Added troubleshooting section for selection issues
# RadioCollection Component

## Overview

The RadioCollection component provides a customizable radio button group for Filament forms, allowing for custom item rendering and flexible data binding.

## Architecture

### Class Structure

- **Namespace**: `Modules\UI\Filament\Forms\Components`
- **Extends**: `Filament\Forms\Components\Field`
- **Key Methods**:
  - `options(Collection $options)`: Set the collection of options
  - `itemView(string $view)`: Set custom item view
  - `valueKey(string $key)`: Set the key used for option values

### Template Structure

- **Location**: `resources/views/filament/forms/components/radio-collection.blade.php`
- **Features**:
  - Custom item rendering
  - Hover and active states
  - Accessibility support
  - Dark mode compatibility

## Usage

### Basic Usage

```php
RadioCollection::make('status')
    ->options(collect([
        ['id' => 'active', 'name' => 'Active'],
        ['id' => 'inactive', 'name' => 'Inactive']
    ]))
    ->itemView('path.to.custom-view')
    ->valueKey('id')
```

### Custom Item View

Create a Blade view that will be rendered for each item:

```blade
<!-- resources/views/path/to/custom-view.blade.php -->
<div>
    <h3 class="font-medium">{{ $item['name'] }}</h3>
    @if(isset($item['description']))
        <p class="text-sm text-gray-500">{{ $item['description'] }}</p>
    @endif
</div>
```

## Known Issues

### Selection Problems

If radio buttons are not selecting properly, check:

1. Ensure `wire:key` is unique for each option
2. Verify that `$getStatePath()` is resolving correctly
3. Check for JavaScript errors in the console
4. Ensure the component is properly initialized in a Livewire context

## Best Practices

1. Always provide a unique `valueKey` if not using 'id'
2. Keep item views simple and focused
3. Test in both light and dark modes
4. Verify accessibility of custom item views

## Troubleshooting

### Radio Buttons Not Selecting

1. Check browser console for JavaScript errors
2. Verify Livewire component is properly initialized
3. Ensure the state path is correct and accessible
4. Test with default item view to isolate the issue

### State Not Updating

1. Verify the `wire:model` binding is correct
2. Check if any JavaScript is preventing form submission
3. Ensure the parent form is properly set up for Livewire

## Related Components

- `CheckboxList`
- `Select`
- `Radio`

## Changelog

### [DATE]

- Initial documentation
- Added troubleshooting section for selection issues


<a id="radio-collection-component-0513b87ee0"></a>

## radio collection component

Fonte `radio_collection_component.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "radio collection component"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "radio collection component"
issues: []
discussions: []
status: draft
~~~

</details>

# RadioCollection Component

## Overview

The RadioCollection component provides a customizable radio button group for Filament forms, allowing for custom item rendering and flexible data binding.

## Architecture

### Class Structure

- **Namespace**: `Modules\UI\Filament\Forms\Components`
- **Extends**: `Filament\Forms\Components\Field`
- **Key Methods**:
  - `options(Collection $options)`: Set the collection of options
  - `itemView(string $view)`: Set custom item view
  - `valueKey(string $key)`: Set the key used for option values

### Template Structure

- **Location**: `resources/views/filament/forms/components/radio-collection.blade.php`
- **Features**:
  - Custom item rendering
  - Hover and active states
  - Accessibility support
  - Dark mode compatibility

## Usage

### Basic Usage

```php
RadioCollection::make('status')
    ->options(collect([
        ['id' => 'active', 'name' => 'Active'],
        ['id' => 'inactive', 'name' => 'Inactive']
    ]))
    ->itemView('path.to.custom-view')
    ->valueKey('id')
```

### Custom Item View

Create a Blade view that will be rendered for each item:

```blade
<!-- resources/views/path/to/custom-view.blade.php -->
<div>
    <h3 class="font-medium">{{ $item['name'] }}</h3>
    @if(isset($item['description']))
        <p class="text-sm text-gray-500">{{ $item['description'] }}</p>
    @endif
</div>
```

## Known Issues

### Selection Problems

If radio buttons are not selecting properly, check:

1. Ensure `wire:key` is unique for each option
2. Verify that `$getStatePath()` is resolving correctly
3. Check for JavaScript errors in the console
4. Ensure the component is properly initialized in a Livewire context

## Best Practices

1. Always provide a unique `valueKey` if not using 'id'
2. Keep item views simple and focused
3. Test in both light and dark modes
4. Verify accessibility of custom item views

## Troubleshooting

### Radio Buttons Not Selecting

1. Check browser console for JavaScript errors
2. Verify Livewire component is properly initialized
3. Ensure the state path is correct and accessible
4. Test with default item view to isolate the issue

### State Not Updating

1. Verify the `wire:model` binding is correct
2. Check if any JavaScript is preventing form submission
3. Ensure the parent form is properly set up for Livewire

## Related Components

- `CheckboxList`
- `Select`
- `Radio`

## Changelog

### 2025-06-27

- Initial documentation
- Added troubleshooting section for selection issues


<a id="resolution-conflitti-tablelayouttrait-415192a056"></a>

## resolution conflitti tablelayouttrait

Fonte `resolution-conflitti-tablelayouttrait.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "resolution conflitti tablelayouttrait"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "resolution conflitti tablelayouttrait"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitti in TableLayoutTrait

## Panoramica

Questo documento descrive la risoluzione dei conflitti nel file `TableLayoutTrait.php` all'interno del modulo UI. Il trait fornisce funzionalità per la gestione del layout delle tabelle nelle interfacce utente, consentendo di passare tra visualizzazione a griglia e a lista.

## Analisi del Problema

### Contesto Funzionale
Il `TableLayoutTrait` è un componente chiave del sistema di layout delle tabelle nel modulo UI, utilizzato principalmente nelle pagine di elenco di Filament per permettere agli utenti di passare tra diverse visualizzazioni dei dati.

### Problemi Identificati

1. **Conflitto di Namespace**: Esistevano due versioni diverse del namespace:
   - `namespace Modules\UI\Traits;`
   - `namespace Modules\UI\app\Traits;`

2. **Incoerenza nella Formattazione del Codice**: Presenza di linee vuote e spazi bianchi inconsistenti.

3. **Potenziali Problemi di Autoloading**: L'utilizzo di un namespace non allineato con la struttura delle directory poteva causare problemi di autoloading.

## Risoluzione Adottata

### 1. Standardizzazione del Namespace

È stata mantenuta la versione `namespace Modules\UI\app\Traits;` per i seguenti motivi:
- Allineamento con la struttura delle directory (`app/Traits`)
- Coerenza con i namespace utilizzati in altri moduli
- Compatibilità con il sistema di autoloading di Laravel e Composer
- Riferimenti esistenti a questo namespace in altri file, come `BaseListRecords.php`

### 2. Pulizia della Formattazione

- Rimozione delle linee vuote superflue
- Standardizzazione degli spazi
- Mantenimento della coerenza stilistica con il resto del codice

### 3. Verifica della Funzionalità

Dopo la risoluzione, sono stati analizzati i file che fanno riferimento a questo trait per garantire che le modifiche non provocassero errori o comportamenti inaspettati:
- `BaseListRecords.php`: Utilizza il trait per fornire la funzionalità di cambio layout alle pagine di elenco
- Altri file che usano l'enum `TableLayout` per gestire lo stato del layout

## Contesto Architetturale

Il trait `TableLayoutTrait` lavora in sinergia con:

1. **Enum `TableLayout`**: Definisce i possibili stati del layout (GRID e LIST)
2. **Componenti Filament**: Integrazione con le tabelle Filament e le pagine di elenco
3. **Sistema di Sessione di Laravel**: Utilizzo di `Session` per persistere le preferenze dell'utente

## Decisioni Tecniche

- **Mantenimento della Sessione**: Il trait utilizza `Session::get/put` per mantenere la preferenza dell'utente tra le richieste
- **Implementazione Predefinita di `resetTable()`**: Fornisce un'implementazione di base che può essere sovrascritta dalle classi che utilizzano il trait
- **Utilizzo dell'Enum `TableLayout`**: Garantisce tipo-sicurezza nelle operazioni di layout

## Collegamento con Altri File

Questo trait è strettamente correlato a:
- `TableLayout.php`: L'enum che definisce i possibili stati del layout
- `BaseListRecords.php`: La classe base che utilizza il trait
- `TableLayoutToggleTableAction.php`: L'azione che consente di cambiare il layout nella tabella

## Conclusione

La risoluzione dei conflitti in `TableLayoutTrait.php` è stata effettuata mantenendo il namespace corretto allineato con la struttura delle directory e garantendo la coerenza con il resto del codebase. Questa soluzione permette il corretto funzionamento del sistema di layout delle tabelle nel modulo UI, fornendo agli utenti la possibilità di scegliere tra visualizzazioni diverse dei dati.


<a id="risoluzione-conflitti-tablelayouttrait-405c34fc96"></a>

## Risoluzione Conflitti in TableLayoutTrait

Fonte `risoluzione-conflitti-tablelayouttrait.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Risoluzione Conflitti in TableLayoutTrait"
type: note
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
status: superseded
superseded_by: resolution-conflitti-tablelayouttrait.md
~~~

</details>

# Risoluzione Conflitti in TableLayoutTrait

## Panoramica

Questo documento descrive la risoluzione dei conflitti nel file `TableLayoutTrait.php` all'interno del modulo UI. Il trait fornisce funzionalità per la gestione del layout delle tabelle nelle interfacce utente, consentendo di passare tra visualizzazione a griglia e a lista.

## Analisi del Problema

### Contesto Funzionale
Il `TableLayoutTrait` è un componente chiave del sistema di layout delle tabelle nel modulo UI, utilizzato principalmente nelle pagine di elenco di Filament per permettere agli utenti di passare tra diverse visualizzazioni dei dati.

### Problemi Identificati

1. **Conflitto di Namespace**: Esistevano due versioni diverse del namespace:
   - `namespace Modules\UI\Traits;`
   - `namespace Modules\UI\app\Traits;`

2. **Incoerenza nella Formattazione del Codice**: Presenza di linee vuote e spazi bianchi inconsistenti.

3. **Potenziali Problemi di Autoloading**: L'utilizzo di un namespace non allineato con la struttura delle directory poteva causare problemi di autoloading.

## Risoluzione Adottata

### 1. Standardizzazione del Namespace

È stata mantenuta la versione `namespace Modules\UI\app\Traits;` per i seguenti motivi:
- Allineamento con la struttura delle directory (`app/Traits`)
- Coerenza con i namespace utilizzati in altri moduli
- Compatibilità con il sistema di autoloading di Laravel e Composer
- Riferimenti esistenti a questo namespace in altri file, come `BaseListRecords.php`

### 2. Pulizia della Formattazione

- Rimozione delle linee vuote superflue
- Standardizzazione degli spazi
- Mantenimento della coerenza stilistica con il resto del codice

### 3. Verifica della Funzionalità

Dopo la risoluzione, sono stati analizzati i file che fanno riferimento a questo trait per garantire che le modifiche non provocassero errori o comportamenti inaspettati:
- `BaseListRecords.php`: Utilizza il trait per fornire la funzionalità di cambio layout alle pagine di elenco
- Altri file che usano l'enum `TableLayout` per gestire lo stato del layout

## Contesto Architetturale

Il trait `TableLayoutTrait` lavora in sinergia con:

1. **Enum `TableLayout`**: Definisce i possibili stati del layout (GRID e LIST)
2. **Componenti Filament**: Integrazione con le tabelle Filament e le pagine di elenco
3. **Sistema di Sessione di Laravel**: Utilizzo di `Session` per persistere le preferenze dell'utente

## Decisioni Tecniche

- **Mantenimento della Sessione**: Il trait utilizza `Session::get/put` per mantenere la preferenza dell'utente tra le richieste
- **Implementazione Predefinita di `resetTable()`**: Fornisce un'implementazione di base che può essere sovrascritta dalle classi che utilizzano il trait
- **Utilizzo dell'Enum `TableLayout`**: Garantisce tipo-sicurezza nelle operazioni di layout

## Collegamento con Altri File

Questo trait è strettamente correlato a:
- `TableLayout.php`: L'enum che definisce i possibili stati del layout
- `BaseListRecords.php`: La classe base che utilizza il trait
- `TableLayoutToggleTableAction.php`: L'azione che consente di cambiare il layout nella tabella

## Conclusione

La risoluzione dei conflitti in `TableLayoutTrait.php` è stata effettuata mantenendo il namespace corretto allineato con la struttura delle directory e garantendo la coerenza con il resto del codebase. Questa soluzione permette il corretto funzionamento del sistema di layout delle tabelle nel modulo UI, fornendo agli utenti la possibilità di scegliere tra visualizzazioni diverse dei dati.


<a id="performance-bd547b8812"></a>

## performance

Fonte `standards/performance.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "performance"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "performance"
issues: []
discussions: []
status: draft
~~~

</details>

# Standard di Performance

## 🚀 Metriche Core Web Vitals

### LCP (Largest Contentful Paint)
- Obiettivo: < 2.5s
- Ottimizzazioni:
  - Lazy loading immagini
  - Preload risorse critiche
  - Ottimizzazione server

### FID (First Input Delay)
- Obiettivo: < 100ms
- Ottimizzazioni:
  - Code splitting
  - Defer script non critici
  - Minimizzare task lunghi

### CLS (Cumulative Layout Shift)
- Obiettivo: < 0.1
- Ottimizzazioni:
  - Dimensioni esplicite immagini
  - Riservare spazio per contenuti dinamici
  - Font display swap

## 📊 Ottimizzazioni

### Asset
```html
<!-- Preload risorse critiche -->
<link rel="preload" href="font.woff2" as="font" type="font/woff2" crossorigin>

<!-- Lazy loading immagini -->
<img src="image.jpg" loading="lazy" alt="Descrizione">

<!-- Dimensioni esplicite -->
<img src="image.jpg" width="800" height="600" alt="Descrizione">
```

### JavaScript
```javascript
// Code splitting
import('./module.js').then(module => {
  // Usa il modulo
});

// Defer script non critici
<script src="non-critico.js" defer></script>

// Minimizzare task lunghi
setTimeout(() => {
  // Task pesante
}, 0);
```

### CSS
```css
/* Font display swap */
@font-face {
  font-family: 'Inter';
  src: url('inter.woff2') format('woff2');
  font-display: swap;
}

/* Contenitori con aspect ratio */
.aspect-container {
  position: relative;
  padding-top: 56.25%; /* 16:9 */
}

.aspect-container img {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
}
```

## 🛠 Strumenti di Monitoraggio

### Lighthouse
- Audit completo
- Suggerimenti ottimizzazione
- Metriche Core Web Vitals

### WebPageTest
- Test da diverse location
- Filmstrip rendering
- Waterfall chart

### Chrome DevTools
- Performance panel
- Network panel
- Coverage tool

## 🔗 Collegamenti
- [Standard UI](../ui-standards.md)
- [Accessibilità](raccolta-funzionalita-parte-c.md#accessibility-6ebca0e8e4)
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
## Collegamenti tra versioni di performance.md
* [performance.md](laravel/vendor/spatie/laravel-data/docs/advanced-usage/performance.md)
* [performance.md](../../../xot/docs/features/performance.md)
* [performance.md](../../../xot/docs/packages/performance.md)
* [performance.md](../../../xot/docs/roadmap/architecture/performance.md)
* [performance.md](../../../ui/docs/standards/performance.md)
* [performance.md](../../../lang/docs/packages/performance.md)
* [performance.md](../../../job/docs/packages/performance.md)
* [performance.md](../../../cms/docs/frontoffice/performance.md)
