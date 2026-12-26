---
title: "Cms · Funzionalita parte a"
type: reference
qmd: "Cms Funzionalita parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Cms · Funzionalita parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [logo](#logo-b95c3d207a) · `blocks/logo.md`
- [navigation block](#navigation-block-b82b3876df) · `blocks/navigation-block.md`
- [navigation](#navigation-7de0798b0d) · `blocks/navigation.md`
- [newsletter](#newsletter-bd9139c18e) · `blocks/newsletter.md`
- [paragraph](#paragraph-8c30eb1f89) · `blocks/paragraph.md`
- [quick links](#quick-links-cf2c069760) · `blocks/quick-links.md`
- [rendering](#rendering-2a4afd352b) · `blocks/rendering.md`
- [social](#social-20c0f6f204) · `blocks/social.md`
- [stats](#stats-f227945c87) · `blocks/stats.md`
- [user dropdown deep analysis](#user-dropdown-deep-analysis-d4e43d2460) · `blocks/user-dropdown-deep-analysis.md`
- [user dropdown](#user-dropdown-74d13d5634) · `blocks/user-dropdown.md`
- [bottlenecks](#bottlenecks-162feaeb51) · `bottlenecks.md`
- [business logic report](#business-logic-report-dafd0c67ec) · `business-logic-report.md`
- [business logic report](#business-logic-report-9813be4ce3) · `business_logic_report.md`
- [case conflicts](#case-conflicts-77a9201d7e) · `case-conflicts.md`
- [case sensitivity percorsi moduli](#case-sensitivity-percorsi-moduli-0558c5095c) · `case-sensitivity-percorsi-moduli.md`
- [case variant collisions](#case-variant-collisions-c048a665e8) · `case-variant-collisions.md`
- [case sensitivity percorsi moduli](#case-sensitivity-percorsi-moduli-dab51d1573) · `case_sensitivity_percorsi_moduli.md`
- [changelog](#changelog-3bd14d0781) · `changelog.md`
- [chaos monkey checklist](#chaos-monkey-checklist-1f225bb66d) · `chaos-monkey-checklist.md`
- [chaos monkey deep dive](#chaos-monkey-deep-dive-382276c7a4) · `chaos-monkey-deep-dive.md`
- [chaos monkey recovery playbook](#chaos-monkey-recovery-playbook-bf225f879b) · `chaos-monkey-recovery-playbook.md`
- [cleanup log](#cleanup-log-0334513bdd) · `cleanup-log.md`
- [cleanup log](#cleanup-log-562467d90e) · `cleanup_log.md`
- [cms driven pages system](#cms-driven-pages-system-96aaf7e84e) · `cms-driven-pages-system.md`
- [cms](#cms-33e08b144e) · `cms.md`
- [README](#readme-81696727e7) · `content/README.md`
- [content blocks system 1](#content-blocks-system-saluteora-sistema-9374b110ad) · `content-blocks-system-saluteora-sistema.md`
- [content blocks system](#content-blocks-system-402f18952b) · `content-blocks-system.md`
- [content json mapping](#content-json-mapping-7cadfc02b0) · `content-json-mapping.md`

<a id="logo-b95c3d207a"></a>

## logo

Fonte `blocks/logo.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "logo"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "logo"
issues: []
discussions: []
status: draft
~~~

</details>

# Logo Block

Il blocco Logo è utilizzato per gestire il logo del sito, con supporto per il caricamento dell'immagine e la configurazione delle dimensioni.

## Struttura

```php
[
    'type' => 'logo',
    'data' => [
        'src' => 'string',    // Percorso dell'immagine del logo
        'alt' => 'string',    // Testo alternativo per l'accessibilità
        'width' => 'integer', // Larghezza in pixel
        'height' => 'integer', // Altezza del logo in pixel
        'icon' => 'string',   // Nome icona Filament
        'size' => 'string',   // Classi Tailwind per dimensione icona
        'url' => 'string',    // URL di destinazione al click sul logo
        'title' => 'string',  // Titolo opzionale
        'description' => 'string' // Descrizione opzionale
    ]
]
```

## Campi

| Campo | Tipo | Descrizione | Obbligatorio | Default |
|-------|------|-------------|--------------|---------|
| src | string | Percorso dell'immagine del logo | No | - |
| alt | string | Testo alternativo per l'accessibilità | Sì | - |
| width | integer | Larghezza del logo in pixel | No | 150 |
| height | integer | Altezza del logo in pixel | No | 32 |
| icon | string | Nome icona Filament | No | - |
| size | string | Classi Tailwind per dimensione icona | No | - |
| url | string | Link di destinazione al click sul logo | No | "/" |
| title | string | Titolo opzionale | No | - |
| description | string | Descrizione opzionale | No | - |

## Supporto Icone SVG con Filament

Nel JSON del blocco, è possibile specificare i dati come segue:
```json
"data": {
  "src": "/images/logo.svg",
  "alt": "Logo",
  "width": 150,
  "height": 32,
  "icon": "heroicon-o-adjustments",
  "size": "h-8 w-8",
  "url": "/",
  "title": "My Logo",
  "description": "Descrizione opzionale"
}
```
La Blade renderizzerà il logo con un controllo su `icon` o `src`:
```blade
@if(!empty($block->data['icon']))
    <x-filament::icon :name="$block->data['icon']" :class="$block->data['size']" />
@elseif(!empty($block->data['src']))
    <img src="{{ asset($block->data['src']) }}" alt="{{ $block->data['alt'] }}" width="{{ $block->data['width'] }}" height="{{ $block->data['height'] }}" class="{{ $block->data['size'] }}" />
@endif
```

## Esempio di Utilizzo

```php
use Modules\Cms\Filament\Blocks\LogoBlock;

// In un form Filament
Builder::make('content')
    ->blocks([
        LogoBlock::make(),
    ])
```

## Blade Props Mapping

La Blade del blocco riceve direttamente le chiavi presenti in `data` tramite:
```blade
@include($block->view, $block->data)
```
Definisce quindi le props con:
```blade
@props([
  'src',
  'alt',
  'width',
  'height',
  'icon',
  'size',
  'url',
  'title',
  'description',
])
```
Questo evita di dover gestire l'oggetto `$block` e rende la view più semplice e testabile.

## Theme Styling

Le Blade dei blocchi devono includere un wrapper con le classi del tema per sfondo e padding, per evitare elementi trasparenti:
```blade
<div {{ $attributes->merge(['class' => 'bg-white dark:bg-gray-800 p-4 flex items-center']) }}>
    {{-- logo, titolo, descrizione --}}
</div>
```

## Best Practices

1. **Immagine**:
   - Utilizzare formati vettoriali (SVG) quando possibile
   - Ottimizzare le immagini per il web
   - Mantenere un rapporto qualità/dimensione ottimale

2. **Accessibilità**:
   - Fornire un testo alternativo descrittivo
   - Assicurarsi che il logo sia visibile su tutti gli sfondi
   - Mantenere dimensioni minime per la leggibilità

3. **Dimensioni**:
   - Rispettare le proporzioni originali
   - Considerare la visualizzazione su dispositivi mobili
   - Utilizzare dimensioni appropriate per il layout

4. **Performance**:
   - Comprimere le immagini senza perdita di qualità
   - Utilizzare il lazy loading quando appropriato
   - Considerare versioni multiple per diversi dispositivi

## Specifiche Tecniche

1. **Formati Supportati**:
   - SVG (consigliato)
   - PNG (con trasparenza)
   - JPG/JPEG
   - WebP

2. **Dimensioni Consigliate**:
   - Desktop: 150x32px (default)
   - Mobile: scalare proporzionalmente
   - Retina: fornire versioni @2x

3. **Ottimizzazione**:
   - Compressione senza perdita
   - Rimozione dei metadati
   - Utilizzo di CDN per la distribuzione

## Collegamenti

- [Documentazione Filament Forms](raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89)
- [UI Components](raccolta-interfaccia-parte-a.md#components-000ec40866)
- [Best Practices Immagini](../ui/image-guidelines.md)
- [Accessibilità](../ui/accessibility.md)
- [Filament Icons](https://filamentphp.com/docs/3.x/support/icons)


<a id="navigation-block-b82b3876df"></a>

## navigation block

Fonte `blocks/navigation-block.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "navigation block"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "navigation block"
issues: []
discussions: []
status: draft
~~~

</details>

# NavigationBlock

## Introduzione
Il NavigationBlock è un componente Filament che permette di gestire la navigazione del sito attraverso l'interfaccia amministrativa. È progettato per essere flessibile, accessibile e completamente personalizzabile.

## Struttura

### Schema del Blocco
```php
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;

class NavigationBlock
{
    public static function make(string $context = 'form'): Block
    {
        return Block::make('navigation')
            ->label('Menu di Navigazione')
            ->schema([
                Repeater::make('items')
                    ->label('Voci del Menu')
                    ->schema([
                        TextInput::make('label')
                            ->label('Etichetta')
                            ->required(),
                        TextInput::make('url')
                            ->label('URL')
                            ->required(),
                        Select::make('target')
                            ->label('Target')
                            ->options([
                                '_self' => 'Stessa Finestra',
                                '_blank' => 'Nuova Finestra',
                            ])
                            ->default('_self'),
                        Toggle::make('is_active')
                            ->label('Attivo')
                            ->default(true),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? null),
            ]);
    }
}
```

### Output JSON
```json
{
    "type": "navigation",
    "data": {
        "items": [
            {
                "label": "Home",
                "url": "/",
                "target": "_self",
                "is_active": true
            },
            {
                "label": "Chi Siamo",
                "url": "/chi-siamo",
                "target": "_self",
                "is_active": true
            }
        ]
    }
}
```

## Componenti

### 1. Voci del Menu (`items`)
- **Etichetta**: Nome visualizzato
- **URL**: Link di destinazione
- **Target**: Apertura nella stessa finestra o nuova
- **Attivo**: Toggle per mostrare/nascondere

## Utilizzo

### 1. Creazione nel PageContent
```php
use Modules\Cms\Models\PageContent;

PageContent::create([
    'name' => 'Header',
    'slug' => 'main-header',
    'blocks' => [
        'type' => 'navigation',
        'data' => [
            // Configurazione
        ]
    ]
]);
```

### 2. Rendering
```php
// In una vista Blade
{!! $_theme->showPageContent('main-header') !!}
```

## Best Practices

### 1. Struttura Menu
- Massimo 7 voci nel menu principale
- Massimo 2 livelli di profondità
- Etichette chiare e concise
- URL SEO-friendly

### 2. Mobile
- Menu hamburger per dispositivi piccoli
- Breakpoint appropriato per il contenuto
- Touch target sufficientemente grandi
- Feedback visivo per le interazioni

### 3. Performance
- Ottimizzazione immagini logo
- Lazy loading appropriato
- Cache efficiente
- Minimizzazione DOM

## Accessibilità

### 1. Markup
- Struttura semantica
- ARIA labels appropriati
- Focus management
- Keyboard navigation

### 2. Visualizzazione
- Contrasto sufficiente
- Dimensioni testo leggibili
- Spaziatura adeguata
- Stati hover/focus visibili

## Personalizzazione

### 1. Stili
```css
/* Esempio di personalizzazione */
.navigation-block {
    --primary-color: theme('colors.primary.600');
    --text-color: theme('colors.gray.900');
}
```

### 2. Comportamento
```js
// Esempio di personalizzazione JavaScript
Alpine.data('navigation', () => ({
    // Configurazione custom
}))
```

## Links
- [Documentazione Filament Forms](raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89)
- [Gestione Contenuti](raccolta-funzionalita-parte-b.md#content-management-3600db2496)
- [Best Practices UI](../../../../docs/ui-best-practices.md)
- [Sistema di Blocchi (root)](../../../../docs/blocks-system.md)
- [Collegamenti alla documentazione principale](../../../../docs/collegamenti-documentazione.md)

## Note
- La configurazione è salvata in JSON per versionamento
- Supporto multilingua integrato
- Cache automatica dei contenuti
- Backup incluso nel versionamento


<a id="navigation-7de0798b0d"></a>

## navigation

Fonte `blocks/navigation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "navigation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "navigation"
issues: []
discussions: []
status: draft
~~~

</details>

# NavigationBlock

## Descrizione
Il NavigationBlock è un blocco Filament che gestisce la creazione e modifica di menu di navigazione all'interno del CMS. Supporta titoli opzionali per organizzare i menu in sezioni.

## Caratteristiche
- Gestione multilingua
- Supporto per menu gerarchici
- Titoli di sezione opzionali
- Configurazione target link
- Gestione stato attivo/inattivo
- Ordinamento drag-and-drop

## Schema
```php
Block::make('navigation')
    ->label('Navigazione')
    ->schema([
        TextInput::make('title')
            ->label('Titolo')
            ->nullable(),
        Repeater::make('items')
            ->label('Voci Menu')
            ->schema([
                TextInput::make('label')->required(),
                TextInput::make('url')->required(),
                Toggle::make('is_active')->default(true),
                TextInput::make('target')->default('_self'),
            ])
    ]);
```

## Struttura Dati
```json
{
    "type": "navigation",
    "data": {
        "title": "Titolo Menu",
        "items": [
            {
                "label": "Home",
                "url": "/",
                "is_active": true,
                "target": "_self"
            }
        ]
    }
}
```

## Best Practices
1. Utilizzare URL relativi per la portabilità
2. Mantenere la coerenza tra le diverse lingue
3. Limitare la profondità della navigazione
4. Utilizzare titoli descrittivi per le sezioni
5. Seguire le convenzioni di accessibilità

## Utilizzo
- Header: Menu di navigazione principale senza titolo
- Footer: Menu di navigazione categorizzati con titoli
- Sidebar: Menu di navigazione contestuale con titolo opzionale

## Collegamenti
- [Documentazione Blocchi](raccolta-funzionalita.md#readme-6d9504a376)
- [Componente Header](raccolta-interfaccia.md#header-95e66e370f)
- [Componente Footer](raccolta-interfaccia.md#footer-e090d84a0f)
- [Convenzioni Filament](../../../../docs/filament-conventions.md)

## Collegamenti tra versioni di navigation.md
* [navigation.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#navigation-5486d0e353)
* [navigation.md](laravel/modules/xot/docs/navigation.md)
* [navigation.md](../../../../UI/docs/wiki/reference/raccolta-funzionalita-parte-b.md#navigation-5486d0e353)
* [navigation.md](laravel/modules/cms/docs/blocks/navigation.md)
* [navigation.md](raccolta-funzionalita-parte-d.md#navigation-5486d0e353)
* [navigation.md](raccolta-interfaccia.md#navigation-3ad8de12c9)


<a id="newsletter-bd9139c18e"></a>

## newsletter

Fonte `blocks/newsletter.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "newsletter"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "newsletter"
issues: []
discussions: []
status: draft
~~~

</details>

# Newsletter Block

Il blocco Newsletter è utilizzato per creare form di iscrizione alla newsletter, con supporto per messaggi personalizzati e feedback utente. Può essere utilizzato in qualsiasi contesto, dal footer a sezioni dedicate della pagina.

## Struttura

```php
[
    'type' => 'newsletter',
    'data' => [
        'title' => 'string',           // Titolo della sezione
        'description' => 'string',     // Descrizione o testo promozionale
        'button_text' => 'string',     // Testo del pulsante
        'placeholder' => 'string',     // Placeholder del campo email
        'success_message' => 'string', // Messaggio di successo
        'error_message' => 'string'    // Messaggio di errore
    ]
]
```

## Campi

| Campo | Tipo | Descrizione | Obbligatorio |
|-------|------|-------------|--------------|
| title | string | Titolo della sezione | Sì |
| description | string | Testo descrittivo | Sì |
| button_text | string | Testo del pulsante | Sì |
| placeholder | string | Placeholder del campo email | Sì |
| success_message | string | Messaggio di successo | Sì |
| error_message | string | Messaggio di errore | Sì |

## Esempio di Utilizzo

```php
use Modules\Cms\Filament\Blocks\NewsletterBlock;

// In qualsiasi builder di contenuto
Builder::make('content')
    ->blocks([
        NewsletterBlock::make(),
    ])
```

## Contesti di Utilizzo

Il blocco può essere utilizzato in vari contesti:

1. **Footer**:
   - Form di iscrizione standard
   - Integrazione con altri contenuti
   - Versione compatta

2. **Sidebar**:
   - Form contestuale
   - Promozione mirata
   - Widget informativo

3. **Fine Articolo**:
   - Call-to-action post contenuto
   - Engagement dei lettori
   - Conversione contestuale

4. **Landing Page**:
   - Form principale
   - Lead generation
   - Conversione primaria

## Best Practices

1. **Contenuto**:
   - Value proposition chiara
   - Benefici evidenti
   - Call-to-action efficace

2. **UX**:
   - Form semplice
   - Feedback immediato
   - Errori chiari

3. **Design**:
   - Layout pulito
   - Contrasto appropriato
   - Spazio bianco sufficiente

4. **Conversione**:
   - A/B testing
   - Analytics integrati
   - Ottimizzazione continua

## GDPR Compliance

1. **Consenso**:
   - Opt-in esplicito
   - Privacy policy
   - Gestione dati

2. **Trasparenza**:
   - Scopo chiaro
   - Frequenza comunicazioni
   - Diritti utente

## Integrazione

1. **Email Marketing**:
   - Provider supportati
   - API integration
   - Automazioni

2. **Analytics**:
   - Tracking conversioni
   - Metriche chiave
   - Report personalizzati

## Collegamenti

- [Documentazione Filament Forms](raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89)
- [UI Components](raccolta-interfaccia-parte-a.md#components-000ec40866)
- [Marketing Guidelines](../marketing/email-guidelines.md)
- [GDPR Compliance](../legal/gdpr.md)


<a id="paragraph-8c30eb1f89"></a>

## paragraph

Fonte `blocks/paragraph.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "paragraph"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "paragraph"
issues: []
discussions: []
status: draft
~~~

</details>

# Paragraph Block

Il blocco Paragraph è un componente per la gestione di contenuti testuali formattati con un editor rich-text.

## Struttura

```php
[
    'type' => 'paragraph',
    'data' => [
        'content' => 'string', // Contenuto HTML formattato
    ]
]
```

## Campi

| Campo | Tipo | Descrizione | Obbligatorio |
|-------|------|-------------|--------------|
| content | string | Contenuto HTML con formattazione rich-text | Sì |

## Funzionalità Editor

L'editor rich-text include le seguenti funzionalità:

- Formattazione base (grassetto, corsivo, sottolineato, barrato)
- Link
- Liste ordinate e non ordinate
- Titoli (H2, H3, H4)
- Citazioni (blockquote)
- Annulla/Ripeti

## Esempio di Utilizzo

```php
use Modules\Cms\Filament\Blocks\ParagraphBlock;

// In un form Filament
Builder::make('content')
    ->blocks([
        ParagraphBlock::make(),
    ])
```

## Best Practices

1. **Struttura del Contenuto**:
   - Utilizzare i titoli in modo gerarchico (H2 > H3 > H4)
   - Mantenere paragrafi brevi e leggibili
   - Utilizzare liste per contenuti strutturati

2. **Formattazione**:
   - Non abusare del grassetto e del corsivo
   - Utilizzare le citazioni per evidenziare contenuti importanti
   - Mantenere una formattazione coerente

3. **Link**:
   - Utilizzare testi descrittivi per i link
   - Evitare "clicca qui" o testi generici
   - Verificare che i link siano funzionanti

4. **SEO e Accessibilità**:
   - Strutturare il contenuto in modo semantico
   - Utilizzare titoli descrittivi
   - Mantenere una gerarchia logica dei contenuti

## Collegamenti

- [Documentazione Filament Forms](raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89)
- [Gestione Contenuti](raccolta-funzionalita-parte-b.md#content-c59e650e3b)
- [Best Practices SEO](raccolta-funzionalita-parte-d.md#seo-8761a3ae58)
- [Accessibilità](../ui/accessibility.md)


<a id="quick-links-cf2c069760"></a>

## quick links

Fonte `blocks/quick-links.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "quick links"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "quick links"
issues: []
discussions: []
status: draft
~~~

</details>

# Quick Links Block

Il blocco Quick Links è utilizzato per creare gruppi di link rapidi, con supporto per target personalizzati. Può essere utilizzato in qualsiasi contesto, come footer, sidebar, o sezioni di navigazione.

## Struttura

```php
[
    'type' => 'quick_links',
    'data' => [
        'title' => 'string',    // Titolo della sezione
        'links' => [            // Array di link
            [
                'label' => 'string', // Testo del link
                'url' => 'string',   // URL di destinazione
                'target' => 'string' // Target del link (_self/_blank)
            ],
            // ... altri link
        ]
    ]
]
```

## Campi

| Campo | Tipo | Descrizione | Obbligatorio | Default |
|-------|------|-------------|--------------|---------|
| title | string | Titolo della sezione | Sì | - |
| links | array | Array di link | Sì | [] |
| links.*.label | string | Testo del link | Sì | - |
| links.*.url | string | URL di destinazione | Sì | - |
| links.*.target | string | Target del link | No | _self |

## Esempio di Utilizzo

```php
use Modules\Cms\Filament\Blocks\QuickLinksBlock;

// In qualsiasi builder di contenuto
Builder::make('content')
    ->blocks([
        QuickLinksBlock::make(),
    ])
```

## Contesti di Utilizzo

Il blocco può essere utilizzato in vari contesti:

1. **Footer**:
   - Link utili
   - Risorse rapide
   - Collegamenti importanti

2. **Sidebar**:
   - Menu contestuale
   - Link correlati
   - Navigazione secondaria

3. **Header**:
   - Menu utility
   - Link di servizio
   - Accessi rapidi

4. **Contenuto**:
   - Collegamenti tematici
   - Risorse correlate
   - Call-to-action multiple

## Best Practices

1. **Organizzazione**:
   - Raggruppare link correlati
   - Limitare il numero di link (5-7 max)
   - Mantenere una gerarchia chiara

2. **Etichette**:
   - Testi brevi e descrittivi
   - Verbi d'azione quando appropriato
   - Evitare termini generici

3. **URL**:
   - Verificare i link regolarmente
   - Utilizzare URL assoluti per link esterni
   - Considerare il target appropriato

4. **Accessibilità**:
   - Contrasto sufficiente
   - Focus visibile
   - Markup semantico

## Funzionalità

1. **Gestione Link**:
   - Interfaccia collassabile
   - Ordinamento flessibile
   - Target personalizzabile

2. **Presentazione**:
   - Layout responsive
   - Stili contestuali
   - Stati interattivi

## SEO

1. **Link**:
   - Anchor text descrittivi
   - URL semantici
   - Relazioni appropriate

2. **Struttura**:
   - Markup HTML valido
   - Gerarchia logica
   - Navigazione chiara

## Collegamenti

- [Documentazione Filament Forms](raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89)
- [UI Components](raccolta-interfaccia-parte-a.md#components-000ec40866)
- [Best Practices Navigation](../ui/navigation-guidelines.md)
- [Accessibilità](../ui/accessibility.md)


<a id="rendering-2a4afd352b"></a>

## rendering

Fonte `blocks/rendering.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rendering"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rendering"
issues: []
discussions: []
status: draft
~~~

</details>

# Rendering dei Blocchi di Contenuto

## Introduzione

Questo documento descrive il sistema di rendering dei blocchi di contenuto utilizzato nel componente `<x-page>`. I blocchi di contenuto sono elementi modulari che compongono le diverse sezioni di una pagina.

## Struttura dei Blocchi

Ogni blocco di contenuto ha la seguente struttura:

```json
{
    "type": "hero",
    "data": {
        "view": "ui::blocks.hero.simple",
        "title": "Titolo del Blocco",
        "subtitle": "Sottotitolo del blocco",
        "image": "/path/to/image.jpg",
        "cta_text": "Testo CTA",
        "cta_link": "/link"
    }
}
```

### Campi Principali

- **type**: Tipo di blocco (es. "hero", "text", "features", "predict_list")
- **data**: Dati specifici del blocco
  - **view**: Vista Blade da utilizzare per renderizzare il blocco
  - Altri campi specifici del tipo di blocco

## Sistema di Rendering

Il sistema di rendering dei blocchi utilizza la classe `BlockData` per gestire i blocchi di contenuto e le loro viste. Questo approccio offre massima flessibilità e permette di estendere facilmente il sistema con nuovi tipi di blocchi.

### Classe BlockData

La classe `BlockData` (in `Modules\Cms\Datas\BlockData.php`) è responsabile di:

1. Validare l'esistenza della vista specificata nel blocco
2. Fornire un fallback alla vista `ui::empty` se la vista specificata non esiste
3. Convertire gli array di blocchi in una collezione di oggetti `BlockData`

```php
// Modules\Cms\Datas\BlockData.php
public function __construct(string $type, array $data){
    $this->type = $type;
    $this->data = $data;
    $view = Arr::get($data, 'view', 'ui::empty');
    if(!view()->exists($view)){
        throw new \Exception('view not found: '.$view);
    }
    $this->view = $view;
}

public static function fromArray(array $blocks): Collection
{
    return collect($blocks)->map(function ($block) {
        // ...
        try {
            return new self($type, $data);
        } catch (\Exception $e) {
            // Se la vista non esiste, usa una vista di fallback
            $data['view'] = 'ui::empty';
            return new self($type, $data);
        }
    })->filter();
}
```

### Processo di Rendering

1. Il componente `<x-page>` carica i blocchi dalla pagina, già convertiti in oggetti `BlockData`
2. Per ogni blocco, utilizza direttamente la proprietà `view` già validata da `BlockData`
3. Utilizza la direttiva `@include` per renderizzare la vista, passando i dati del blocco

```blade
@foreach($blocks as $block)
    {{-- Render block using the view specified in BlockData --}}
    @include($block->view, (array)$block->data)
@endforeach
```

## Viste dei Blocchi

Le viste dei blocchi sono file Blade che definiscono la struttura HTML e la presentazione di ciascun tipo di blocco. Queste viste possono essere posizionate in diversi moduli o temi, a seconda delle esigenze.

### Convenzioni di Denominazione

Le viste dei blocchi seguono una convenzione di denominazione basata sul namespace del modulo e sul percorso relativo alla vista:

- `ui::blocks.hero.simple` - Un blocco hero semplice nel modulo UI
- `predict::blocks.predict_list.lmsr` - Un blocco di lista di mercati predittivi LMSR nel modulo Predict
- `cms::blocks.features` - Un blocco di funzionalità nel modulo CMS

**IMPORTANTE**: Non includere mai il prefisso `components` nel namespace Blade. Il namespace corretto è:

```blade
<x-predict::blocks.article_list.play_money_markets._components.list_of_markets ... />
```

E NON:

```blade
<x-predict::components.blocks.article_list.play_money_markets._components.list_of_markets ... />
```

### Struttura delle Viste

Le viste dei blocchi ricevono tutti i dati specificati nel campo `data` del blocco. È responsabilità della vista utilizzare questi dati in modo appropriato.

```blade
{{-- ui::blocks.hero.simple --}}
<section class="hero-section bg-gradient-to-r from-indigo-500 to-purple-600 py-20">
    <div class="container mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-white mb-4">{{ $title }}</h1>
            <p class="text-xl text-white opacity-80 mb-8">{{ $subtitle }}</p>

            @if(isset($cta_text) && isset($cta_link))
                <a href="{{ $cta_link }}" class="btn btn-white">{{ $cta_text }}</a>
            @endif
        </div>
    </div>
</section>
```

## Estensibilità

Il sistema di rendering dei blocchi è progettato per essere facilmente estensibile. Per aggiungere un nuovo tipo di blocco:

1. Creare una nuova vista Blade per il blocco
2. Aggiungere il blocco ai dati della pagina, specificando il tipo e la vista
3. Il sistema di rendering utilizzerà automaticamente la vista specificata

Non è necessario modificare il componente `<x-page>` per aggiungere nuovi tipi di blocchi, rendendo il sistema altamente modulare e flessibile.

## Best Practices

1. **Separazione delle Responsabilità**: Ogni vista di blocco dovrebbe essere responsabile solo della presentazione del proprio tipo di blocco.

2. **Riutilizzo dei Componenti**: Utilizzare componenti Blade per elementi comuni tra diversi tipi di blocchi.

3. **Validazione dei Dati**: Validare i dati del blocco all'interno della vista, utilizzando operatori di null coalescing o direttive `@if`.

4. **Documentazione**: Documentare la struttura dei dati richiesti per ciascun tipo di blocco.

5. **Test**: Testare le viste dei blocchi con diversi set di dati per garantire la robustezza.

## Tipi di Blocchi Comuni

Il sistema include diversi tipi di blocchi predefiniti:

- **hero**: Sezione hero con titolo, sottotitolo e CTA
- **features**: Griglia di funzionalità con icone e descrizioni
- **stats**: Statistiche con numeri e etichette
- **cta**: Call to action con titolo, sottotitolo e pulsante
- **predict_list**: Lista di mercati predittivi (specifico per il modulo Predict)

## Riferimenti

- [Documentazione BlockData](/var/www/html/_bases/base_predict_fila5_mono/laravel/modules/cms/docs/data/blockdata.md)
- [Documentazione Page Component](/var/www/html/_bases/base_predict_fila5_mono/laravel/modules/cms/docs/components/page.md)
- [Regole del Sistema di Rendering](/var/www/html/_bases/base_predict_fila5_mono/laravel/.windsurf/rules/block-rendering-system.mdc)


<a id="social-20c0f6f204"></a>

## social

Fonte `blocks/social.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "social"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "social"
issues: []
discussions: []
status: draft
~~~

</details>

# Social Block

Il blocco Social è utilizzato per gestire i link ai social media, con supporto per diverse piattaforme social e personalizzazione del titolo. Può essere utilizzato in qualsiasi contesto, dal footer alla sidebar o in una sezione dedicata della pagina.

## Struttura

```php
[
    'type' => 'social',
    'data' => [
        'title' => 'string',        // Titolo della sezione social
        'social_links' => [         // Array di link social
            [
                'platform' => 'string', // Nome della piattaforma
                'url' => 'string'      // URL del profilo social
            ],
            // ... altri social
        ]
    ]
]
```

## Campi

| Campo | Tipo | Descrizione | Obbligatorio |
|-------|------|-------------|--------------|
| title | string | Titolo della sezione social | Sì |
| social_links | array | Array di link social | Sì |
| social_links.*.platform | string | Piattaforma social (facebook/twitter/instagram/linkedin/youtube) | Sì |
| social_links.*.url | string | URL del profilo social | Sì |

## Piattaforme Supportate

- Facebook
- Twitter
- Instagram
- LinkedIn
- YouTube

## Esempio di Utilizzo

```php
use Modules\Cms\Filament\Blocks\SocialBlock;

// In qualsiasi builder di contenuto
Builder::make('content')
    ->blocks([
        SocialBlock::make(),
    ])
```

## Contesti di Utilizzo

Il blocco può essere utilizzato in vari contesti:

1. **Footer**:
   - Collegamenti social dell'azienda
   - Community links
   - Profili del team

2. **Sidebar**:
   - Social feed
   - Profili correlati
   - Share buttons

3. **Pagina Contatti**:
   - Canali di comunicazione
   - Profili professionali
   - Network aziendali

4. **About Us**:
   - Presenza social
   - Canali ufficiali
   - Community hub

## Best Practices

1. **Piattaforme**:
   - Includere solo profili attivi
   - Mantenere URL aggiornati
   - Verificare i link regolarmente

2. **Presentazione**:
   - Utilizzare icone riconoscibili
   - Mantenere un ordine coerente
   - Considerare la popolarità

3. **UX**:
   - Feedback visivo al hover
   - Target _blank per i link
   - Loading states appropriati

4. **Branding**:
   - Coerenza con il brand
   - Colori social ufficiali
   - Dimensioni icone uniformi

## Implementazione Frontend

1. **Icone**:
   - Utilizzare SVG per scalabilità
   - Ottimizzare per performance
   - Supporto dark/light mode

2. **Interazione**:
   - Animazioni smooth
   - Stati hover distintivi
   - Transizioni fluide

3. **Responsività**:
   - Layout adattivo
   - Touch targets appropriati
   - Spaziatura responsive

## Social Media Integration

1. **Tracking**:
   - UTM parameters
   - Click tracking
   - Conversion monitoring

2. **Performance**:
   - Lazy loading delle icone
   - Caching appropriato
   - Ottimizzazione risorse

## SEO e Marketing

1. **Link Building**:
   - Profili verificati
   - Backlink quality
   - Social signals

2. **Analytics**:
   - Social traffic
   - Engagement metrics
   - Conversion attribution

## Collegamenti

- [Documentazione Filament Forms](raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89)
- [UI Components](raccolta-interfaccia-parte-a.md#components-000ec40866)
- [Social Media Guidelines](../marketing/social-media.md)
- [Analytics Integration](raccolta-funzionalita-parte-d.md#analytics-7468344231)

## Collegamenti tra versioni di social.md
* [social.md](../../../Tenant/docs/it/config/social.md)
* [social.md](laravel/modules/cms/docs/blocks/social.md)


<a id="stats-f227945c87"></a>

## stats

Fonte `blocks/stats.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "stats"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "stats"
issues: []
discussions: []
status: draft
~~~

</details>

# Stats Block

Il blocco Stats è utilizzato per visualizzare statistiche e metriche chiave in una griglia di numeri con etichette.

## Struttura

```php
[
    'type' => 'stats',
    'data' => [
        'title' => 'string',    // Titolo della sezione
        'stats' => [            // Array di statistiche
            [
                'number' => 'string', // Valore numerico
                'label' => 'string',  // Etichetta descrittiva
            ],
            // ... altre statistiche
        ]
    ]
]
```

## Campi

| Campo | Tipo | Descrizione | Obbligatorio |
|-------|------|-------------|--------------|
| title | string | Titolo della sezione | Sì |
| stats | array | Array di statistiche | Sì |
| stats.*.number | string | Valore numerico della statistica | Sì |
| stats.*.label | string | Etichetta descrittiva della statistica | Sì |

## Esempio di Utilizzo

```php
use Modules\Cms\Filament\Blocks\StatsBlock;

// In un form Filament
Builder::make('content')
    ->blocks([
        StatsBlock::make(),
    ])
```

## Best Practices

1. **Numeri**:
   - Utilizzare formati leggibili (es. "1K" invece di "1000")
   - Mantenere la coerenza nel formato dei numeri
   - Utilizzare il simbolo "+" per indicare "più di" (es. "1000+")

2. **Etichette**:
   - Mantenere etichette brevi e chiare
   - Utilizzare termini facilmente comprensibili
   - Evitare abbreviazioni ambigue

3. **Layout**:
   - Utilizzare 3-6 statistiche per riga
   - Organizzare le statistiche in ordine di importanza
   - Mantenere un bilanciamento visivo

4. **Presentazione**:
   - Utilizzare numeri significativi
   - Evitare statistiche ridondanti
   - Aggiornare regolarmente i dati

## Limitazioni

- Massimo 6 statistiche per blocco
- Layout a griglia fissa (3 colonne)
- Non supporta descrizioni estese

## Collegamenti

- [Documentazione Filament Forms](raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89)
- [Gestione Contenuti](raccolta-funzionalita-parte-b.md#content-c59e650e3b)
- [UI Components](raccolta-interfaccia-parte-a.md#components-000ec40866)
- [Data Visualization](../ui/data-visualization.md)


<a id="user-dropdown-deep-analysis-d4e43d2460"></a>

## user dropdown deep analysis

Fonte `blocks/user-dropdown-deep-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "user dropdown deep analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user dropdown deep analysis"
issues: []
discussions: []
status: draft
~~~

</details>

# Analisi Approfondita del Componente User Dropdown

## Problemi Identificati

### 1. Gestione dei Dati
Il componente presentava problemi nella gestione dei dati:
- Struttura JSON non corretta con traduzioni inline
- Menu items hardcodati nel componente
- Mancata gestione delle traduzioni tramite il sistema Laravel

### 2. Struttura del Componente
Problemi strutturali identificati:
- Non utilizzo dei componenti Filament
- Mancanza di documentazione props
- Gestione non ottimale dell'autenticazione

### 3. Accessibilità
Carenze nell'accessibilità:
- Mancanza di attributi ARIA
- Navigazione da tastiera limitata
- Contrasto colori non verificato

## Esempio di Struttura Corretta

### JSON Configuration
```json
{
    "name": "User Dropdown",
    "type": "user-dropdown",
    "data": {
        "view": "pub_theme::components.blocks.navigation.user-dropdown",
        "guest_view": "pub_theme::components.blocks.navigation.user-dropdown-guest",
        "menu_items": [
            {
                "label": "profile",
                "url": "/profile",
                "icon": "heroicon-o-user",
                "type": "link"
            },
            {
                "label": "settings",
                "url": "/settings",
                "icon": "heroicon-o-cog",
                "type": "link"
            },
            {
                "type": "divider"
            },
            {
                "label": "logout",
                "url": "/logout",
                "icon": "heroicon-o-logout",
                "type": "button",
                "method": "post"
            }
        ]
    }
}
```

### Blade Component
```blade
@props([
    'menu_items' => [],
    'guest_view' => null
])

<x-filament::dropdown>
    <x-slot name="trigger">
        @auth
            <x-filament::avatar />
        @else
            <x-filament::button>
                {{ __('Login') }}
            </x-filament::button>
        @endauth
    </x-slot>

    @auth
        <x-filament::dropdown.list>
            @foreach($menu_items as $item)
                @if($item['type'] === 'divider')
                    <x-filament::dropdown.list.separator />
                @elseif($item['type'] === 'button')
                    <form method="POST" action="{{ $item['url'] }}">
                        @csrf
                        <x-filament::dropdown.list.item
                            :href="$item['url']"
                            :icon="$item['icon']"
                            type="submit"
                        >
                            {{ __($item['label']) }}
                        </x-filament::dropdown.list.item>
                    </form>
                @else
                    <x-filament::dropdown.list.item
                        :href="$item['url']"
                        :icon="$item['icon']"
                    >
                        {{ __($item['label']) }}
                    </x-filament::dropdown.list.item>
                @endif
            @endforeach
        </x-filament::dropdown.list>
    @else
        <x-dynamic-component
            :component="$guest_view"
        />
    @endauth
</x-filament::dropdown>
```

## Best Practices

### 1. Gestione dei Dati
- Utilizzare strutture JSON semplici e piatte
- Gestire le traduzioni tramite il sistema Laravel
- Evitare dati hardcodati nel componente

### 2. Componenti Filament
- Utilizzare i componenti Filament per consistenza
- Sfruttare le funzionalità di accessibilità built-in
- Mantenere la coerenza con il design system

### 3. Accessibilità
- Implementare attributi ARIA appropriati
- Supportare la navigazione da tastiera
- Verificare il contrasto dei colori
- Testare con screen reader

### 4. Performance
- Lazy loading delle immagini
- Minimizzare le chiamate al database
- Ottimizzare il caricamento delle risorse

## Collegamenti
- [Documentazione Blocchi](../blocks.md)
- [Documentazione Navigation](raccolta-funzionalita-parte-d.md#navigation-5486d0e353)
- [Best Practices UI/UX](../best-practices-ui-ux.md)
- [Documentazione Accessibilità](../accessibility.md)


<a id="user-dropdown-74d13d5634"></a>

## user dropdown

Fonte `blocks/user-dropdown.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "user dropdown"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user dropdown"
issues: []
discussions: []
status: draft
~~~

</details>

# User Dropdown Block

> **NOTA IMPORTANTE**: Per informazioni dettagliate sull'integrazione di componenti Filament in questo blocco, vedere la [documentazione nel modulo UI](../../../../UI/docs/wiki/reference/raccolta-interfaccia.md#filament-component-integration-56c2f05316).

## Indice
1. [Introduzione](#introduzione)
2. [Struttura del Componente](#struttura-del-componente)
3. [Configurazione](#configurazione)
4. [Gestione dei Dati](#gestione-dei-dati)
5. [Utilizzo di Componenti Filament](#utilizzo-di-componenti-filament)
6. [Best Practices](#best-practices)
7. [Errori nel Tema](#errori-nel-tema)
8. [Soluzione Raccomandata](#soluzione-raccomandata)

## Introduzione
Il componente User Dropdown è un elemento di navigazione che utilizza i componenti Blade di Filament per gestire il menu utente. Il componente riceve la sua configurazione dal file JSON della sezione.

## Configurazione
La configurazione del componente viene definita nel file JSON della sezione:

```json
{
    "name": "Dropdown Utente",
    "type": "user-dropdown",
    "data": {
        "view": "pub_theme::components.blocks.navigation.user-dropdown",
        "guest_view": "pub_theme::components.blocks.navigation.login-buttons",
        "menu_items": [
            {
                "label": "Profilo",
                "url": "/profilo",
                "icon": "heroicon-o-user"
            },
            {
                "type": "divider"
            },
            {
                "label": "Logout",
                "url": "/logout",
                "icon": "heroicon-o-arrow-left-on-rectangle"
            }
        ]
    }
}
```

## Gestione dei Dati

### Struttura Corretta
- I dati devono essere semplici e piatti
- Non utilizzare strutture nidificate per le traduzioni
- Le traduzioni sono gestite tramite il sistema di traduzioni di Laravel

### Menu Items
Ogni voce del menu deve avere:
- `label`: Testo da visualizzare (non tradotto)
- `url`: URL di destinazione
- `icon`: Icona Heroicon (opzionale)
- `type`: Tipo di elemento (link/divider)

## Utilizzo di Componenti Filament

**È fortemente raccomandato utilizzare i componenti Filament** per l'interfaccia utente nel blocco user-dropdown. Filament fornisce componenti UI ottimizzati, accessibili e ben testati.

### Vantaggi

- **Coerenza visiva**: UI coerente tra il frontoffice e il backoffice
- **Accessibilità**: Componenti già conformi alle linee guida WCAG
- **Manutenibilità**: Aggiornamenti automatici quando Filament viene aggiornato
- **Funzionalità avanzate**: Interazioni, animazioni e responsive design integrati

### Implementazione con Filament

Il componente deve utilizzare i componenti Blade di Filament per il dropdown:

```blade
@props([
    'alignment' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white dark:bg-gray-800',
    'menu_items' => [],
    'guest_view' => 'pub_theme::components.blocks.navigation.login-buttons'
])

@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    $user = $user ?? auth()->user();
    $locale = LaravelLocalization::getCurrentLocale();
    $isLoggedIn = auth()->check();
@endphp

<x-filament::dropdown
    :alignment="$alignment"
    :width="$width"
    :content-classes="$contentClasses"
>
    <x-slot name="trigger">
        <x-filament::button
            color="gray"
            icon="heroicon-o-user"
            :label="$user?->name"
        />
    </x-slot>

    @foreach($menu_items as $item)
        @if($item['type'] === 'divider')
            <x-filament::dropdown.separator />
        @else
            <x-filament::dropdown.item
                :href="$item['url']"
                :icon="$item['icon']"
            >
                {{ __($item['label']) }}
            </x-filament::dropdown.item>
        @endif
    @endforeach
</x-filament::dropdown>

@if($isLoggedIn)
    <form
        id="logout-form"
        action="{{ route('logout', ['locale' => $locale]) }}"
        method="POST"
        class="hidden"
    >
        @csrf
    </form>
@endif
```

## Errori nel Tema

Nel file `user-dropdown.blade.php` del tema One sono presenti i seguenti errori:

- **Props Mancanti**: non vengono definite le props `guest_view` e `menu_items`, quindi i dati passati dal JSON non vengono valorizzati.
- **Gestione Manuale del Markup**: il dropdown è costruito a mano con classi e markup Alpine, anziché usare il componente `Dropdown` di Filament.
- **Hardcoded URL e Traduzioni**: vengono usati URL statici e funzioni di traduzione inline, invece di passare dati localizzati dal JSON.

## Soluzione Raccomandata

### 1. Rimuovere la logica manuale
Eliminare il markup custom del dropdown nel tema e lasciare solo l'`@include` della view:
```blade
{{-- non serve altro --}}
@include($block->view, $block->data)
```

### 2. Usare il componente Filament Dropdown
Nella view `user-dropdown.blade.php`, utilizzare la sintassi:
```blade
@props([
    'guest_view' => null,
    'menu_items' => [],
])

<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::avatar :src="$user?->profile_photo_url" />
    </x-slot>

    <x-slot name="content">
        @foreach($menu_items as $item)
            @if(($item['type'] ?? 'link') === 'divider')
                <x-filament::dropdown.section />
            @else
                <x-filament::dropdown.item href="{{ $item['url'] }}" icon="{{ $item['icon'] }}">
                    {{ $item['label'] }}
                </x-filament::dropdown.item>
            @endif
        @endforeach
    </x-slot>
</x-filament::dropdown>
```
Questa soluzione sfrutta il componente dropdown di Filament, mantiene la coerenza dell'interfaccia e utilizza automaticamente le props provenienti dal JSON.

## Best Practices

### 1. Gestione dei Dati
- ✅ Mantenere la struttura dei dati semplice e piatta
- ✅ Non includere traduzioni nei dati JSON
- ✅ Utilizzare il sistema di traduzioni di Laravel
- ✅ Validare i dati in ingresso

### 2. Componenti Filament
- ✅ Utilizzare i componenti Blade di Filament
- ✅ Seguire le convenzioni di stile di Filament
- ✅ Sfruttare le funzionalità built-in di Filament

### 3. Accessibilità
- ✅ Utilizzare i componenti Filament che già implementano l'accessibilità
- ✅ Mantenere la coerenza con il design system
- ✅ Supportare la navigazione da tastiera

### 4. Performance
- ✅ Minimizzare le chiamate al database
- ✅ Utilizzare il caching quando appropriato
- ✅ Ottimizzare il rendering dei componenti

## Collegamenti
- [Documentazione Filament Blade Components](raccolta-interfaccia-parte-a.md#filament-blade-components-09188d181f)
- [Best Practices UI/UX](raccolta-conoscenza.md#guida-implementazione-ux-562194b241)
- [Documentazione Accessibilità](./accessibility.md)
- [Modulo UI - Filament Blade Components](/var/www/html/<directory progetto>/laravel/modules/ui/docs/filament/resources.md)
- [Documentazione Blocchi Navigation](raccolta-funzionalita-parte-a.md#navigation-7de0798b0d)
- [Modulo UI - Filament Blade Components](../../../../UI/docs/wiki/reference/raccolta-interfaccia-parte-c.md#resources-8142ae80ac)


<a id="bottlenecks-162feaeb51"></a>

## bottlenecks

Fonte `bottlenecks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bottlenecks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bottlenecks"
issues: []
discussions: []
status: draft
~~~

</details>

# Colli di Bottiglia e Soluzioni - Modulo Cms

## Panoramica
Questo documento identifica i principali colli di bottiglia nel modulo Cms e fornisce soluzioni dettagliate passo per passo per risolverli.

## 1. Rendering Inefficiente dei Template

### Problema
Il modulo Cms esegue il rendering completo dei template per ogni richiesta, inclusi componenti e sezioni che potrebbero essere cachati.

### Impatto
- Tempi di risposta elevati per pagine complesse
- Utilizzo eccessivo di CPU per il rendering
- Esperienze utente inconsistenti con tempi di caricamento variabili

### Soluzione Passo-Passo

1. **Implementare Fragment Caching**

```php
// Crea un nuovo helper per il caching dei frammenti
namespace Modules\Cms\Helpers;

use Illuminate\Support\Facades\Cache;

class FragmentCache
{
    public static function remember(string $key, int $ttl, callable $callback)
    {
        if (config('app.debug') && request()->has('no-cache')) {
            return $callback();
        }

        return Cache::remember("fragment_{$key}", $ttl, $callback);
    }
}
```

2. **Creare una Blade Directive per il Fragment Caching**

```php
// In CmsServiceProvider.php
use Illuminate\Support\Facades\Blade;
use Modules\Cms\Helpers\FragmentCache;

public function boot()
{
    // ...
    Blade::directive('cache', function ($expression) {
        return "<?php if (! function_exists('cacheFragmentStart')) { function cacheFragmentStart(\$key, \$ttl) { \$__cache_key = \$key; \$__cache_ttl = \$ttl; ob_start(); } } ?>";
    });

    Blade::directive('endcache', function () {
        return "<?php if (! function_exists('cacheFragmentEnd')) { function cacheFragmentEnd() { \$content = ob_get_clean(); echo FragmentCache::remember(\$__cache_key, \$__cache_ttl, function() use (\$content) { return \$content; }); } } cacheFragmentEnd(); ?>";
    });
}
```

3. **Utilizzare il Fragment Caching nei Template**

```blade
{{-- In resources/views/components/navigation.blade.php --}}
@cache('navigation_'.app()->getLocale(), 3600)
    <nav>
        {{-- Contenuto complesso della navigazione --}}
        @foreach($menuItems as $item)
            <a href="{{ $item->url }}">{{ $item->title }}</a>
        @endforeach
    </nav>
@endcache

{{-- In resources/views/components/footer.blade.php --}}
@cache('footer_'.app()->getLocale(), 3600)
    <footer>
        {{-- Contenuto complesso del footer --}}
    </footer>
@endcache
```

4. **Implementare Invalidazione Selettiva della Cache**

```php
// In Modules\Cms\Models\MenuItem.php
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected static function boot()
    {
        parent::boot();

        static::saved(function () {
            // Invalida solo la cache della navigazione quando un elemento del menu cambia
            Cache::forget('fragment_navigation_'.app()->getLocale());
        });

        static::deleted(function () {
            Cache::forget('fragment_navigation_'.app()->getLocale());
        });
    }
}
```

5. **Aggiungere Supporto per Versioning della Cache**

```php
// Modifica FragmentCache.php
public static function remember(string $key, int $ttl, callable $callback)
{
    $versionKey = "version_{$key}";
    $version = Cache::get($versionKey, 1);

    $cacheKey = "fragment_{$key}_v{$version}";

    if (config('app.debug') && request()->has('no-cache')) {
        return $callback();
    }

    return Cache::remember($cacheKey, $ttl, $callback);
}

public static function invalidate(string $key)
{
    $versionKey = "version_{$key}";
    $version = Cache::get($versionKey, 1);

    // Incrementa la versione invece di eliminare la cache
    Cache::forever($versionKey, $version + 1);
}
```

6. **Misurare i Miglioramenti**

```php
// Crea un middleware per misurare il tempo di rendering
namespace Modules\Cms\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class MeasureRenderTime
{
    public function handle($request, Closure $next)
    {
        $start = microtime(true);

        $response = $next($request);

        $time = microtime(true) - $start;

        if ($request->has('debug-time')) {
            $response->setContent($response->getContent() . "<!-- Render time: {$time}s -->");
        }

        Log::info("Render time for {$request->path()}: {$time}s");

        return $response;
    }
}
```

## 2. Query Inefficienti per Contenuti Multilingua

### Problema
Il modulo Cms esegue query inefficienti per recuperare contenuti multilingua, spesso con join multipli o query separate per ogni lingua.

### Impatto
- Performance degradate per siti multilingua
- Carico eccessivo sul database
- Scalabilità limitata con l'aumento dei contenuti

### Soluzione Passo-Passo

1. **Implementare JSON Columns per Traduzioni**

```php
// Modifica della migrazione
Schema::create('contents', function (Blueprint $table) {
    $table->id();
    $table->string('type');
    $table->json('title');
    $table->json('slug');
    $table->json('content');
    $table->boolean('published')->default(false);
    $table->timestamps();

    // Indice per ricerche efficienti
    $table->index('type');
    $table->index('published');
});
```

2. **Creare un Trait per Gestire le Traduzioni**

```php
// In Modules\Cms\Traits\HasTranslations.php
namespace Modules\Cms\Traits;

trait HasTranslations
{
    public function getTranslation($key, $locale = null, $fallback = true)
    {
        $locale = $locale ?: app()->getLocale();

        $value = $this->getAttributeValue($key);

        if (!is_array($value) && !is_object($value)) {
            return $value;
        }

        $value = (array) $value;

        if (isset($value[$locale])) {
            return $value[$locale];
        }

        if ($fallback && config('app.fallback_locale')) {
            return $value[config('app.fallback_locale')] ?? null;
        }

        return null;
    }

    public function setTranslation($key, $locale, $value)
    {
        $translations = $this->getAttributeValue($key) ?: [];

        if (!is_array($translations) && !is_object($translations)) {
            $translations = [];
        }

        $translations = (array) $translations;
        $translations[$locale] = $value;

        $this->attributes[$key] = json_encode($translations);

        return $this;
    }
}
```

3. **Implementare il Trait nei Modelli**

```php
// In Modules\Cms\Models\Content.php
namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Cms\Traits\HasTranslations;

class Content extends Model
{
    use HasTranslations;

    protected $casts = [
        'title' => 'array',
        'slug' => 'array',
        'content' => 'array',
    ];

    protected $fillable = [
        'type', 'title', 'slug', 'content', 'published'
    ];

    public function getTitleAttribute($value)
    {
        return json_decode($value, true);
    }

    public function getSlugAttribute($value)
    {
        return json_decode($value, true);
    }

    public function getContentAttribute($value)
    {
        return json_decode($value, true);
    }
}
```

4. **Ottimizzare le Query per Ricerche Multilingua**

```php
// Crea un nuovo scope per ricerche efficienti
// In Modules\Cms\Models\Content.php

public function scopeWhereTranslationLike($query, $key, $value, $locale = null)
{
    $locale = $locale ?: app()->getLocale();

    return $query->where(function ($q) use ($key, $value, $locale) {
        // Cerca nella lingua corrente
        $q->whereRaw("JSON_EXTRACT({$key}, '$.{$locale}') LIKE ?", ["%{$value}%"]);

        // Se non trova nella lingua corrente, cerca nella lingua di fallback
        if ($locale !== config('app.fallback_locale')) {
            $q->orWhereRaw("JSON_EXTRACT({$key}, '$.".config('app.fallback_locale')."') LIKE ?", ["%{$value}%"]);
        }
    });
}
```

5. **Creare Indici per JSON Columns**

```php
// Aggiungi alla migrazione
$table->rawIndex("(json_extract(title, '$.it'))", 'contents_title_it_index');
$table->rawIndex("(json_extract(title, '$.en'))", 'contents_title_en_index');
$table->rawIndex("(json_extract(slug, '$.it'))", 'contents_slug_it_index');
$table->rawIndex("(json_extract(slug, '$.en'))", 'contents_slug_en_index');
```

6. **Implementare un Repository Ottimizzato**

```php
// In Modules\Cms\Repositories\ContentRepository.php
namespace Modules\Cms\Repositories;

use Modules\Cms\Models\Content;

class ContentRepository
{
    public function findBySlug($slug, $type = null, $locale = null)
    {
        $locale = $locale ?: app()->getLocale();

        $query = Content::where('published', true);

        if ($type) {
            $query->where('type', $type);
        }

        // Utilizza JSON_EXTRACT per query efficiente
        return $query->whereRaw("JSON_EXTRACT(slug, '$.{$locale}') = ?", [$slug])
            ->orWhereRaw("JSON_EXTRACT(slug, '$.".config('app.fallback_locale')."') = ?", [$slug])
            ->first();
    }

    public function search($term, $type = null, $locale = null)
    {
        $locale = $locale ?: app()->getLocale();

        $query = Content::where('published', true);

        if ($type) {
            $query->where('type', $type);
        }

        return $query->where(function ($q) use ($term, $locale) {
            $q->whereTranslationLike('title', $term, $locale)
              ->orWhereTranslationLike('content', $term, $locale);
        })->paginate(15);
    }
}
```

## 3. Caricamento Lento di Media e Assets

### Problema
Il modulo Cms carica tutti i media e gli assets in modo sincrono, causando tempi di caricamento pagina elevati.

### Impatto
- Tempi di caricamento pagina elevati
- First Contentful Paint (FCP) ritardato
- Esperienze utente degradate su connessioni lente

### Soluzione Passo-Passo

1. **Implementare Lazy Loading per Immagini**

```html
<!-- Prima -->
<img src="/storage/media/large-image.jpg" alt="Description">

<!-- Dopo -->
<img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 3 2'%3E%3C/svg%3E"
     data-src="/storage/media/large-image.jpg"
     alt="Description"
     class="lazyload">
```

2. **Creare un Helper per Generare Tag Immagine Ottimizzati**

```php
// In Modules\Cms\Helpers\MediaHelper.php
namespace Modules\Cms\Helpers;

class MediaHelper
{
    public static function image($path, $alt = '', $options = [])
    {
        $lazy = $options['lazy'] ?? true;
        $class = $options['class'] ?? '';
        $width = $options['width'] ?? null;
        $height = $options['height'] ?? null;

        $class .= $lazy ? ' lazyload' : '';

        $attributes = '';
        if ($width) $attributes .= " width=\"{$width}\"";
        if ($height) $attributes .= " height=\"{$height}\"";

        if ($lazy) {
            return "<img src=\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 3 2'%3E%3C/svg%3E\" data-src=\"{$path}\" alt=\"{$alt}\" class=\"{$class}\"{$attributes}>";
        }

        return "<img src=\"{$path}\" alt=\"{$alt}\" class=\"{$class}\"{$attributes}>";
    }
}
```

3. **Creare una Blade Directive per Immagini Ottimizzate**

```php
// In CmsServiceProvider.php
use Illuminate\Support\Facades\Blade;
use Modules\Cms\Helpers\MediaHelper;

public function boot()
{
    // ...
    Blade::directive('image', function ($expression) {
        return "<?php echo MediaHelper::image({$expression}); ?>";
    });
}
```

4. **Implementare Generazione di Srcset per Immagini Responsive**

```php
// Estendi MediaHelper.php
public static function responsiveImage($path, $alt = '', $options = [])
{
    $lazy = $options['lazy'] ?? true;
    $class = $options['class'] ?? '';
    $sizes = $options['sizes'] ?? '100vw';

    $class .= $lazy ? ' lazyload' : '';

    // Genera varianti dell'immagine
    $srcset = self::generateSrcset($path);

    if ($lazy) {
        return "<img src=\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 3 2'%3E%3C/svg%3E\" data-srcset=\"{$srcset}\" data-sizes=\"{$sizes}\" data-src=\"{$path}\" alt=\"{$alt}\" class=\"{$class}\">";
    }

    return "<img src=\"{$path}\" srcset=\"{$srcset}\" sizes=\"{$sizes}\" alt=\"{$alt}\" class=\"{$class}\">";
}

protected static function generateSrcset($path)
{
    $widths = [320, 640, 960, 1280, 1920];
    $srcset = [];

    foreach ($widths as $width) {
        $resizedPath = self::getResizedImagePath($path, $width);
        $srcset[] = "{$resizedPath} {$width}w";
    }

    return implode(', ', $srcset);
}

protected static function getResizedImagePath($path, $width)
{
    // Logica per generare o recuperare l'immagine ridimensionata
    // Esempio: /storage/media/image.jpg -> /storage/media/image-320w.jpg
    $pathInfo = pathinfo($path);
    return "{$pathInfo['dirname']}/{$pathInfo['filename']}-{$width}w.{$pathInfo['extension']}";
}
```

5. **Aggiungere Script per Lazy Loading**

```html
<!-- In layouts/app.blade.php -->
<script src="https://cdn.jsdelivr.net/npm/lazysizes@5.3.2/lazysizes.min.js" async></script>
```

6. **Implementare Preloading per Risorse Critiche**

```php
// Crea un helper per gestire il preloading
namespace Modules\Cms\Helpers;

class PreloadHelper
{
    protected static $preloads = [];

    public static function add($url, $as = 'image', $media = null)
    {
        self::$preloads[] = [
            'url' => $url,
            'as' => $as,
            'media' => $media,
        ];
    }

    public static function render()
    {
        $html = '';

        foreach (self::$preloads as $preload) {
            $media = $preload['media'] ? " media=\"{$preload['media']}\"" : '';
            $html .= "<link rel=\"preload\" href=\"{$preload['url']}\" as=\"{$preload['as']}\"{$media}>\n";
        }

        return $html;
    }
}
```

7. **Utilizzare il Preloading nel Layout**

```blade
{{-- In layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {!! PreloadHelper::render() !!}

    {{-- Altri meta tag e CSS --}}
</head>
<body>
    {{-- Contenuto della pagina --}}
</body>
</html>
```

## 4. Gestione Inefficiente delle Revisioni dei Contenuti

### Problema
Il modulo Cms memorizza tutte le revisioni dei contenuti nella stessa tabella dei contenuti principali, causando un aumento delle dimensioni della tabella e query più lente.

### Impatto
- Performance degradate con l'aumentare dei contenuti
- Backup e manutenzione database più complessi
- Query più lente per i contenuti attuali

### Soluzione Passo-Passo

1. **Separare le Tabelle per Contenuti e Revisioni**

```php
// Crea una nuova migrazione
php artisan make:migration create_content_revisions_table

// Implementazione
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContentRevisionsTable extends Migration
{
    public function up()
    {
        Schema::create('content_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_id')->constrained()->onDelete('cascade');
            $table->string('type');
            $table->json('title');
            $table->json('slug');
            $table->json('content');
            $table->unsignedInteger('version');
            $table->string('created_by');
            $table->text('change_summary')->nullable();
            $table->timestamps();

            // Indici per query efficienti
            $table->index(['content_id', 'version']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('content_revisions');
    }
}
```

2. **Creare un Modello per le Revisioni**

```php
// In Modules\Cms\Models\ContentRevision.php
namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Cms\Traits\HasTranslations;

class ContentRevision extends Model
{
    use HasTranslations;

    protected $casts = [
        'title' => 'array',
        'slug' => 'array',
        'content' => 'array',
    ];

    protected $fillable = [
        'content_id', 'type', 'title', 'slug', 'content', 'version', 'created_by', 'change_summary'
    ];

    public function content()
    {
        return $this->belongsTo(Content::class);
    }
}
```

3. **Aggiungere Relazione nel Modello Content**

```php
// In Modules\Cms\Models\Content.php
public function revisions()
{
    return $this->hasMany(ContentRevision::class)->orderBy('version', 'desc');
}

public function latestRevision()
{
    return $this->hasOne(ContentRevision::class)->latest('version');
}
```

4. **Implementare un Observer per Gestire le Revisioni**

```php
// In Modules\Cms\Observers\ContentObserver.php
namespace Modules\Cms\Observers;

use Modules\Cms\Models\Content;
use Modules\Cms\Models\ContentRevision;

class ContentObserver
{
    public function saving(Content $content)
    {
        // Se il contenuto esiste già, crea una nuova revisione
        if ($content->exists) {
            $latestRevision = $content->latestRevision;
            $version = $latestRevision ? $latestRevision->version + 1 : 1;

            ContentRevision::create([
                'content_id' => $content->id,
                'type' => $content->type,
                'title' => $content->title,
                'slug' => $content->slug,
                'content' => $content->content,
                'version' => $version,
                'created_by' => auth()->user()->name ?? 'System',
                'change_summary' => request('change_summary'),
            ]);
        }
    }

    public function created(Content $content)
    {
        // Crea la prima revisione
        ContentRevision::create([
            'content_id' => $content->id,
            'type' => $content->type,
            'title' => $content->title,
            'slug' => $content->slug,
            'content' => $content->content,
            'version' => 1,
            'created_by' => auth()->user()->name ?? 'System',
            'change_summary' => 'Initial version',
        ]);
    }
}
```

5. **Registrare l'Observer**

```php
// In CmsServiceProvider.php
use Modules\Cms\Models\Content;
use Modules\Cms\Observers\ContentObserver;

public function boot()
{
    // ...
    Content::observe(ContentObserver::class);
}
```

6. **Implementare un Repository per Gestire le Revisioni**

```php
// In Modules\Cms\Repositories\ContentRevisionRepository.php
namespace Modules\Cms\Repositories;

use Modules\Cms\Models\Content;
use Modules\Cms\Models\ContentRevision;

class ContentRevisionRepository
{
    public function getRevisions($contentId, $perPage = 15)
    {
        return ContentRevision::where('content_id', $contentId)
            ->orderBy('version', 'desc')
            ->paginate($perPage);
    }

    public function getRevision($contentId, $version)
    {
        return ContentRevision::where('content_id', $contentId)
            ->where('version', $version)
            ->first();
    }

    public function restoreRevision($contentId, $version)
    {
        $revision = $this->getRevision($contentId, $version);

        if (!$revision) {
            return false;
        }

        $content = Content::find($contentId);

        if (!$content) {
            return false;
        }

        $content->title = $revision->title;
        $content->slug = $revision->slug;
        $content->content = $revision->content;
        $content->save();

        return true;
    }

    public function compareRevisions($contentId, $versionA, $versionB)
    {
        $revisionA = $this->getRevision($contentId, $versionA);
        $revisionB = $this->getRevision($contentId, $versionB);

        if (!$revisionA || !$revisionB) {
            return null;
        }

        // Implementa la logica di confronto
        // ...

        return [
            'title' => $this->compareField($revisionA->title, $revisionB->title),
            'slug' => $this->compareField($revisionA->slug, $revisionB->slug),
            'content' => $this->compareField($revisionA->content, $revisionB->content),
        ];
    }

    protected function compareField($a, $b)
    {
        // Implementa la logica di confronto per campi specifici
        // ...
    }
}
```

## 5. Indicizzazione Inefficiente per Ricerca Full-Text

### Problema
Il modulo Cms utilizza query LIKE per la ricerca full-text, che diventano inefficienti con l'aumentare dei contenuti.

### Impatto
- Ricerche lente su grandi volumi di contenuti
- Utilizzo elevato di CPU per query di ricerca
- Risultati di ricerca di bassa qualità

### Soluzione Passo-Passo

1. **Implementare Full-Text Search con MySQL**

```php
// Aggiorna la migrazione per contents
Schema::table('contents', function (Blueprint $table) {
    // Aggiungi indici FULLTEXT
    $table->fullText(['title', 'content']);
});
```

2. **Creare un Trait per Supportare Full-Text Search**

```php
// In Modules\Cms\Traits\SupportsFullTextSearch.php
namespace Modules\Cms\Traits;

trait SupportsFullTextSearch
{
    public function scopeSearch($query, $term)
    {
        $columns = implode(',', $this->searchable);

        return $query->whereRaw("MATCH ({$columns}) AGAINST (? IN BOOLEAN MODE)", [$term]);
    }
}
```

3. **Implementare il Trait nel Modello Content**

```php
// In Modules\Cms\Models\Content.php
use Modules\Cms\Traits\SupportsFullTextSearch;

class Content extends Model
{
    use HasTranslations, SupportsFullTextSearch;

    protected $searchable = [
        'title', 'content'
    ];

    // ...
}
```

4. **Ottimizzare per Ricerca Multilingua**

```php
// Estendi il trait SupportsFullTextSearch
public function scopeSearchInLocale($query, $term, $locale = null)
{
    $locale = $locale ?: app()->getLocale();

    // Per ogni colonna searchable, estrai il valore nella lingua corrente
    $searchConditions = [];

    foreach ($this->searchable as $column) {
        $searchConditions[] = "JSON_EXTRACT({$column}, '$.{$locale}')";
    }

    $columns = implode(',', $searchConditions);

    return $query->whereRaw("MATCH ({$columns}) AGAINST (? IN BOOLEAN MODE)", [$term]);
}
```

5. **Implementare un Servizio di Ricerca Avanzato**

```php
// In Modules\Cms\Services\SearchService.php
namespace Modules\Cms\Services;

use Modules\Cms\Models\Content;

class SearchService
{
    public function search($term, $options = [])
    {
        $type = $options['type'] ?? null;
        $locale = $options['locale'] ?? app()->getLocale();
        $perPage = $options['perPage'] ?? 15;

        $query = Content::where('published', true);

        if ($type) {
            $query->where('type', $type);
        }

        // Utilizza la ricerca full-text
        $query->searchInLocale($term, $locale);

        return $query->paginate($perPage);
    }

    public function searchWithHighlighting($term, $options = [])
    {
        $results = $this->search($term, $options);

        // Aggiungi highlighting ai risultati
        foreach ($results as $result) {
            $result->highlightedTitle = $this->highlight($result->getTranslation('title', $options['locale'] ?? app()->getLocale()), $term);
            $result->highlightedContent = $this->highlight($result->getTranslation('content', $options['locale'] ?? app()->getLocale()), $term);
        }

        return $results;
    }

    protected function highlight($text, $term)
    {
        return preg_replace("/($term)/i", '<mark>$1</mark>', $text);
    }
}
```

6. **Creare un Controller per la Ricerca**

```php
// In Modules\Cms\Http\Controllers\SearchController.php
namespace Modules\Cms\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Cms\Services\SearchService;

class SearchController extends Controller
{
    protected $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    public function index(Request $request)
    {
        $term = $request->input('q');

        if (empty($term)) {
            return view('cms::search.index');
        }

        $results = $this->searchService->searchWithHighlighting($term, [
            'type' => $request->input('type'),
            'locale' => app()->getLocale(),
            'perPage' => 15,
        ]);

        return view('cms::search.results', compact('results', 'term'));
    }
}
```

## Conclusione

Implementando queste soluzioni, il modulo Cms potrà superare i principali colli di bottiglia e migliorare significativamente le performance dell'applicazione. È consigliabile implementare le soluzioni in modo incrementale, misurando l'impatto di ciascuna modifica per garantire miglioramenti effettivi.

## Collegamenti
- [Roadmap Principale](raccolta-storie-e-requisiti-parte-b.md#roadmap-51abe96bc4)
- [Convenzioni Namespace Filament](raccolta-interfaccia-parte-a.md#convenzioni-namespace-filament-24fe25af78)
- [Best Practices](../../../../Xot/docs/wiki/reference/raccolta-strumenti.md#best-practices-85c42c903f)
- [Struttura Moduli](../xot/docs/module_structure.md)

## Collegamenti tra versioni di BOTTLENECKS.md
* [BOTTLENECKS.md](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51)
* [BOTTLENECKS.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51)
* [BOTTLENECKS.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51)
* [BOTTLENECKS.md](laravel/modules/cms/docs/bottlenecks.md)

## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../../bashscripts/docs/bottlenecks.md)
* [bottlenecks.md](../../chart/docs/bottlenecks.md)
* [bottlenecks.md](../../chart/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-a.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../Gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../dental/docs/bottlenecks.md)
* [bottlenecks.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../../../User/docs/wiki/reference/raccolta-storie-e-requisiti.md#bottlenecks-0674073caf)
* [bottlenecks.md](../../../../UI/docs/wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../../../UI/docs/wiki/reference/raccolta-storie-e-requisiti-parte-d.md#bottlenecks-0674073caf)
* [bottlenecks.md](../../../../Lang/docs/wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../../../Lang/docs/wiki/reference/raccolta-interfaccia.md#bottlenecks-47e430327f)
* [bottlenecks.md](../../../../Job/docs/wiki/reference/raccolta-interfaccia.md#bottlenecks-47e430327f)
* [bottlenecks.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../../../Media/docs/wiki/reference/raccolta-interfaccia.md#bottlenecks-47e430327f)
* [bottlenecks.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../patient/docs/roadmap/bottlenecks.md)


<a id="business-logic-report-dafd0c67ec"></a>

## business logic report

Fonte `business-logic-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "business logic report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "business logic report"
issues: []
discussions: []
status: draft
~~~

</details>

# Business Logic Analysis Report - SaluteOra Project

## Executive Summary

The SaluteOra project follows a modular Laraxot architecture with 14 modules containing comprehensive business logic for a dental healthcare management system. The analysis reveals a well-structured codebase with proper separation of concerns and extensive factory support for testing.
# Business Logic Analysis Report - <nome progetto> Project

## Executive Summary

The <nome progetto> project follows a modular Laraxot architecture with 14 modules containing comprehensive business logic for a dental healthcare management system. The analysis reveals a well-structured codebase with proper separation of concerns and extensive factory support for testing.

## Module Analysis

### Core Business Modules

#### <nome progetto> Module (Primary Business Logic)
#### SaluteOra Module (Primary Business Logic)
- **Models**: Patient, Doctor, Admin, Studio, Appointment, Report, Profile, User
- **Factories**: 16 factories (100% coverage)
- **Seeders**: 15 seeders
- **Test Data Generated**: 300 records successfully created
  - ✅ Patient: 100 records
  - ✅ Studio: 100 records
  - ✅ Studio: 100 records
  - ✅ Profile: 100 records
  - ❌ Doctor: Constraint violations (unique email conflicts)
  - ❌ Appointment: Foreign key constraints
  - ❌ Report: Missing table dependencies
  - ❌ User: Unique constraint violations

#### Supporting Business Modules

**Cms Module**
- **Models**: 6 (Conf, Menu, Module, Page, PageContent, Section)
- **Pattern**: Uses Sushi trait for static configuration data
- **Factories**: 7 factories available
- **Note**: Models use array-based data sources, not traditional database tables

**Gdpr Module**
- **Models**: 4 (Consent, Event, Profile, Treatment)
- **Factories**: 4 factories (100% coverage)
- **Purpose**: GDPR compliance and consent management

**Lang Module**
- **Models**: 3 (Post, Translation, TranslationFile)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: Multi-language support and translation management

**Media Module**
- **Models**: 3 (Media, MediaConvert, TemporaryUpload)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: File and media management

### Infrastructure Modules

**Activity, Job, Notify, User, Xot Modules**
- **Pattern**: No concrete models in Models directory
- **Factories**: Extensive factory support (119 total factories)
- **Purpose**: Framework infrastructure, background jobs, notifications, user management

## Key Findings

### 1. Architecture Patterns

**Sushi Models**: Many modules use the Sushi trait for static data management
- Configuration models (Conf, Menu)
- Reference data models
- No database persistence required

**Parental STI**: User types implemented using Single Table Inheritance
- Patient, Doctor, Admin extend base User model
- Type differentiation through `type` column

**Multi-Tenant**: Tenant-aware models with proper isolation
- Studio-based tenancy
- User-studio relationships through pivot tables

### 2. Factory Coverage

- **Total Factories**: 119 across all modules
- **Business Models**: 16 with corresponding factories
- **Coverage**: 100% factory coverage for business models
- **Quality**: Well-structured factories with realistic data generation

### 3. Data Relationships

**Core Entities**:
- User (base) → Patient, Doctor, Admin (STI)
- Studio → Users (many-to-many)
- Patient + Doctor + Studio → Appointment
- Appointment → Report

**Constraint Issues**:
- Unique email constraints on User-derived models
- Foreign key dependencies requiring specific creation order
- Missing table dependencies for some models

## Test Data Generation Results

### Successfully Generated (300 records)
```
✅ Patient: 100 records
✅ Studio: 100 records
✅ Profile: 100 records
```

### Failed Generation (Constraint Issues)
```
❌ Doctor: UNIQUE constraint violation (email)
❌ User: UNIQUE constraint violation (email)
❌ Appointment: Foreign key constraint violations
❌ Report: Missing table dependencies
```

## Recommendations

### 1. Constraint Resolution
- Implement unique email generation with sequential numbering
- Create dependencies in proper order (User → Doctor → Studio → Appointment)
- Add database table existence checks before factory execution

### 2. Factory Improvements
- Add HasFactory trait to models for standard Laravel factory usage
- Implement factory states for different user types
- Add relationship factory methods for complex associations

### 3. Seeder Development
Create missing seeders for:
- Cms: 6 missing seeders
- Gdpr: 4 missing seeders
- Lang: 3 missing seeders
- Media: 3 missing seeders

### 4. Testing Strategy
- Unit tests for all business models
- Integration tests for multi-model workflows
- Factory tests for data generation consistency

## Business Logic Validation

### Core Workflows Identified
1. **Patient Registration**: Patient creation → Studio assignment → Profile setup
2. **Appointment Booking**: Patient + Doctor + Studio → Appointment creation
3. **Treatment Reporting**: Appointment → Report generation
4. **Multi-tenant Access**: User → Studio relationships → Data isolation

### Data Integrity
- Proper foreign key relationships
- Tenant isolation mechanisms
- GDPR compliance tracking
- Audit trail capabilities

## Tinker Commands for Manual Execution

```php
// Core business models (run in order)
\Modules\<nome progetto>\Models\User::factory()->count(50)->create();
\Modules\<nome progetto>\Models\Doctor::factory()->count(25)->create();
\Modules\<nome progetto>\Models\Appointment::factory()->count(100)->create();
\Modules\<nome progetto>\Models\Report::factory()->count(50)->create();

// Supporting models
\Modules\Gdpr\Models\Consent::factory()->count(100)->create();
\Modules\Lang\Models\Translation::factory()->count(100)->create();
\Modules\Media\Models\Media::factory()->count(100)->create();
```

## Conclusion

The <nome progetto> project demonstrates a well-architected business logic layer with comprehensive factory support and proper modular separation. The successful generation of 300 test records validates the core business model functionality, while the constraint violations highlight areas for factory refinement and dependency management improvements.

The modular architecture supports scalability and maintainability, with clear separation between business logic (<nome progetto>), configuration (Cms), compliance (Gdpr), and infrastructure (User, Xot) concerns.
# Business Logic Analysis Report - SaluteOra Project

## Executive Summary

The SaluteOra project follows a modular Laraxot architecture with 14 modules containing comprehensive business logic for a dental healthcare management system. The analysis reveals a well-structured codebase with proper separation of concerns and extensive factory support for testing.

## Module Analysis

### Core Business Modules

#### SaluteOra Module (Primary Business Logic)
- **Models**: Patient, Doctor, Admin, Studio, Appointment, Report, Profile, User
- **Factories**: 16 factories (100% coverage)
- **Seeders**: 15 seeders
- **Test Data Generated**: 300 records successfully created
  - ✅ Patient: 100 records
  - ✅ Studio: 100 records
  - ✅ Profile: 100 records
  - ❌ Doctor: Constraint violations (unique email conflicts)
  - ❌ Appointment: Foreign key constraints
  - ❌ Report: Missing table dependencies
  - ❌ User: Unique constraint violations

#### Supporting Business Modules

**Cms Module**
- **Models**: 6 (Conf, Menu, Module, Page, PageContent, Section)
- **Pattern**: Uses Sushi trait for static configuration data
- **Factories**: 7 factories available
- **Note**: Models use array-based data sources, not traditional database tables

**Gdpr Module**
- **Models**: 4 (Consent, Event, Profile, Treatment)
- **Factories**: 4 factories (100% coverage)
- **Purpose**: GDPR compliance and consent management

**Lang Module**
- **Models**: 3 (Post, Translation, TranslationFile)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: Multi-language support and translation management

**Media Module**
- **Models**: 3 (Media, MediaConvert, TemporaryUpload)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: File and media management

### Infrastructure Modules

**Activity, Job, Notify, User, Xot Modules**
- **Pattern**: No concrete models in Models directory
- **Factories**: Extensive factory support (119 total factories)
- **Purpose**: Framework infrastructure, background jobs, notifications, user management

## Key Findings

### 1. Architecture Patterns

**Sushi Models**: Many modules use the Sushi trait for static data management
- Configuration models (Conf, Menu)
- Reference data models
- No database persistence required

**Parental STI**: User types implemented using Single Table Inheritance
- Patient, Doctor, Admin extend base User model
- Type differentiation through `type` column

**Multi-Tenant**: Tenant-aware models with proper isolation
- Studio-based tenancy
- User-studio relationships through pivot tables

### 2. Factory Coverage

- **Total Factories**: 119 across all modules
- **Business Models**: 16 with corresponding factories
- **Coverage**: 100% factory coverage for business models
- **Quality**: Well-structured factories with realistic data generation

### 3. Data Relationships

**Core Entities**:
- User (base) → Patient, Doctor, Admin (STI)
- Studio → Users (many-to-many)
- Patient + Doctor + Studio → Appointment
- Appointment → Report

**Constraint Issues**:
- Unique email constraints on User-derived models
- Foreign key dependencies requiring specific creation order
- Missing table dependencies for some models

## Test Data Generation Results

### Successfully Generated (300 records)
```
✅ Patient: 100 records
✅ Studio: 100 records
✅ Profile: 100 records
```

### Failed Generation (Constraint Issues)
```
❌ Doctor: UNIQUE constraint violation (email)
❌ User: UNIQUE constraint violation (email)
❌ Appointment: Foreign key constraint violations
❌ Report: Missing table dependencies
```

## Recommendations

### 1. Constraint Resolution
- Implement unique email generation with sequential numbering
- Create dependencies in proper order (User → Doctor → Studio → Appointment)
- Add database table existence checks before factory execution

### 2. Factory Improvements
- Add HasFactory trait to models for standard Laravel factory usage
- Implement factory states for different user types
- Add relationship factory methods for complex associations

### 3. Seeder Development
Create missing seeders for:
- Cms: 6 missing seeders
- Gdpr: 4 missing seeders
- Gdpr: 4 missing seeders
- Lang: 3 missing seeders
- Media: 3 missing seeders

### 4. Testing Strategy
- Unit tests for all business models
- Integration tests for multi-model workflows
- Factory tests for data generation consistency

## Business Logic Validation

### Core Workflows Identified
1. **Patient Registration**: Patient creation → Studio assignment → Profile setup
2. **Appointment Booking**: Patient + Doctor + Studio → Appointment creation
3. **Treatment Reporting**: Appointment → Report generation
4. **Multi-tenant Access**: User → Studio relationships → Data isolation

### Data Integrity
- Proper foreign key relationships
- Tenant isolation mechanisms
- GDPR compliance tracking
- Audit trail capabilities

## Tinker Commands for Manual Execution

```php
// Core business models (run in order)
\Modules\SaluteOra\Models\User::factory()->count(50)->create();
\Modules\SaluteOra\Models\Doctor::factory()->count(25)->create();
\Modules\SaluteOra\Models\Appointment::factory()->count(100)->create();
\Modules\SaluteOra\Models\Report::factory()->count(50)->create();

// Supporting models
\Modules\Gdpr\Models\Consent::factory()->count(100)->create();
\Modules\Lang\Models\Translation::factory()->count(100)->create();
\Modules\Media\Models\Media::factory()->count(100)->create();
```

## Conclusion

The SaluteOra project demonstrates a well-architected business logic layer with comprehensive factory support and proper modular separation. The successful generation of 300 test records validates the core business model functionality, while the constraint violations highlight areas for factory refinement and dependency management improvements.

The modular architecture supports scalability and maintainability, with clear separation between business logic (SaluteOra), configuration (Cms), compliance (Gdpr), and infrastructure (User, Xot) concerns.


<a id="business-logic-report-9813be4ce3"></a>

## business logic report

Fonte `business_logic_report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "business logic report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "business logic report"
issues: []
discussions: []
status: draft
~~~

</details>

# Business Logic Analysis Report - SaluteOra Project

## Executive Summary

The SaluteOra project follows a modular Laraxot architecture with 14 modules containing comprehensive business logic for a dental healthcare management system. The analysis reveals a well-structured codebase with proper separation of concerns and extensive factory support for testing.

## Module Analysis

### Core Business Modules

#### SaluteOra Module (Primary Business Logic)
- **Models**: Patient, Doctor, Admin, Studio, Appointment, Report, Profile, User
- **Factories**: 16 factories (100% coverage)
- **Seeders**: 15 seeders
- **Test Data Generated**: 300 records successfully created
  - ✅ Patient: 100 records
  - ✅ Studio: 100 records
  - ✅ Profile: 100 records
  - ❌ Doctor: Constraint violations (unique email conflicts)
  - ❌ Appointment: Foreign key constraints
  - ❌ Report: Missing table dependencies
  - ❌ User: Unique constraint violations

#### Supporting Business Modules

**Cms Module**
- **Models**: 6 (Conf, Menu, Module, Page, PageContent, Section)
- **Pattern**: Uses Sushi trait for static configuration data
- **Factories**: 7 factories available
- **Note**: Models use array-based data sources, not traditional database tables

**Gdpr Module**
- **Models**: 4 (Consent, Event, Profile, Treatment)
- **Factories**: 4 factories (100% coverage)
- **Purpose**: GDPR compliance and consent management

**Lang Module**
- **Models**: 3 (Post, Translation, TranslationFile)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: Multi-language support and translation management

**Media Module**
- **Models**: 3 (Media, MediaConvert, TemporaryUpload)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: File and media management

### Infrastructure Modules

**Activity, Job, Notify, User, Xot Modules**
- **Pattern**: No concrete models in Models directory
- **Factories**: Extensive factory support (119 total factories)
- **Purpose**: Framework infrastructure, background jobs, notifications, user management

## Key Findings

### 1. Architecture Patterns

**Sushi Models**: Many modules use the Sushi trait for static data management
- Configuration models (Conf, Menu)
- Reference data models
- No database persistence required

**Parental STI**: User types implemented using Single Table Inheritance
- Patient, Doctor, Admin extend base User model
- Type differentiation through `type` column

**Multi-Tenant**: Tenant-aware models with proper isolation
- Studio-based tenancy
- User-studio relationships through pivot tables

### 2. Factory Coverage

- **Total Factories**: 119 across all modules
- **Business Models**: 16 with corresponding factories
- **Coverage**: 100% factory coverage for business models
- **Quality**: Well-structured factories with realistic data generation

### 3. Data Relationships

**Core Entities**:
- User (base) → Patient, Doctor, Admin (STI)
- Studio → Users (many-to-many)
- Patient + Doctor + Studio → Appointment
- Appointment → Report

**Constraint Issues**:
- Unique email constraints on User-derived models
- Foreign key dependencies requiring specific creation order
- Missing table dependencies for some models

## Test Data Generation Results

### Successfully Generated (300 records)
```
✅ Patient: 100 records
✅ Studio: 100 records
✅ Profile: 100 records
```

### Failed Generation (Constraint Issues)
```
❌ Doctor: UNIQUE constraint violation (email)
❌ User: UNIQUE constraint violation (email)
❌ Appointment: Foreign key constraint violations
❌ Report: Missing table dependencies
```

## Recommendations

### 1. Constraint Resolution
- Implement unique email generation with sequential numbering
- Create dependencies in proper order (User → Doctor → Studio → Appointment)
- Add database table existence checks before factory execution

### 2. Factory Improvements
- Add HasFactory trait to models for standard Laravel factory usage
- Implement factory states for different user types
- Add relationship factory methods for complex associations

### 3. Seeder Development
Create missing seeders for:
- Cms: 6 missing seeders
- Gdpr: 4 missing seeders
- Lang: 3 missing seeders
- Media: 3 missing seeders

### 4. Testing Strategy
- Unit tests for all business models
- Integration tests for multi-model workflows
- Factory tests for data generation consistency

## Business Logic Validation

### Core Workflows Identified
1. **Patient Registration**: Patient creation → Studio assignment → Profile setup
2. **Appointment Booking**: Patient + Doctor + Studio → Appointment creation
3. **Treatment Reporting**: Appointment → Report generation
4. **Multi-tenant Access**: User → Studio relationships → Data isolation

### Data Integrity
- Proper foreign key relationships
- Tenant isolation mechanisms
- GDPR compliance tracking
- Audit trail capabilities

## Tinker Commands for Manual Execution

```php
// Core business models (run in order)
\Modules\SaluteOra\Models\User::factory()->count(50)->create();
\Modules\SaluteOra\Models\Doctor::factory()->count(25)->create();
\Modules\SaluteOra\Models\Appointment::factory()->count(100)->create();
\Modules\SaluteOra\Models\Report::factory()->count(50)->create();

// Supporting models
\Modules\Gdpr\Models\Consent::factory()->count(100)->create();
\Modules\Lang\Models\Translation::factory()->count(100)->create();
\Modules\Media\Models\Media::factory()->count(100)->create();
```

## Conclusion

The SaluteOra project demonstrates a well-architected business logic layer with comprehensive factory support and proper modular separation. The successful generation of 300 test records validates the core business model functionality, while the constraint violations highlight areas for factory refinement and dependency management improvements.

The modular architecture supports scalability and maintainability, with clear separation between business logic (SaluteOra), configuration (Cms), compliance (Gdpr), and infrastructure (User, Xot) concerns.


<a id="case-conflicts-77a9201d7e"></a>

## case conflicts

Fonte `case-conflicts.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "case conflicts"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "case conflicts"
issues: []
discussions: []
status: draft
~~~

</details>

# Case-Insensitive File Conflicts

Questa verifica elenca i file del modulo `Cms` che differiscono solo per maiuscole/minuscole all'interno dello stesso percorso. Tutti vanno uniformati scegliendo un'unica versione coerente con gli standard Laraxot.

- `Modules/Cms/.github`: `CONTRIBUTING.md`, `CONTRIBUTING.md`
- `Modules/Cms/.github`: `FUNDING.yml`, `funding.yml`
- `Modules/Cms/.github`: `SECURITY.md`, `SECURITY.md`
- `Modules/Cms/app/Filament/Blocks`: `Block.php.up`, `block.php.up`
- `Modules/Cms/app/Filament/Resources`: `PageResource.fabri`, `pageresource.fabri`
- `Modules/Cms/app/Http/Livewire/Modal/Panel`: `Destroy.need_wire_modal`, `destroy.need_wire_modal`
- `Modules/Cms/docs`: `testing.md`, `testing.md`

**Azione consigliata**: rinominare o rimuovere i duplicati mantenendo la versione PascalCase/SnakeCase già adottata dal progetto, quindi aggiornare eventuali riferimenti nei sorgenti e nelle docs.


<a id="case-sensitivity-percorsi-moduli-0558c5095c"></a>

## case sensitivity percorsi moduli

Fonte `case-sensitivity-percorsi-moduli.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "case sensitivity percorsi moduli"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "case sensitivity percorsi moduli"
issues: []
discussions: []
status: draft
~~~

</details>

# Case Sensitivity nei Percorsi dei Moduli Laravel in il progetto

## Introduzione

Questo documento affronta un problema critico nella struttura dei moduli Laravel in il progetto: la case sensitivity nei percorsi delle cartelle. Un errore comune è utilizzare lettere maiuscole in nomi di cartelle che dovrebbero essere minuscole, causando problemi di compatibilità tra sistemi operativi e confusione nello sviluppo.

## Problema Identificato

In Laravel, e specificamente nella struttura dei moduli di il progetto, i nomi delle cartelle standard seguono convenzioni precise:

| Percorso Corretto | Percorso Errato |
|-------------------|-----------------|
| `/resources` | `/Resources` |
| `/config` | `/Config` |
| `/database` | `/Database` |
| `/routes` | `/Routes` |

L'utilizzo errato di maiuscole può causare:

1. **Problemi di compatibilità cross-platform**: Linux è case-sensitive, mentre Windows e macOS (di default) non lo sono. Un'applicazione che funziona su Windows potrebbe fallire su un server Linux.

2. **Errori di caricamento delle viste**: Laravel cerca le viste in percorsi specifici con case sensitivity esatta.

3. **Confusione nello sviluppo**: Incoerenza nei percorsi rende il codice meno leggibile e più difficile da mantenere.

## Regole da Seguire

### 1. Convenzioni di Nomenclatura Standard

Le cartelle standard di Laravel e dei moduli devono sempre utilizzare lettere minuscole:

```
/app
/bootstrap
/config
/database
/public
/resources
/routes
/storage
/tests
/vendor
```

### 2. Struttura Corretta dei Moduli

All'interno di ogni modulo, mantenere la stessa convenzione:

```
/Modules/User/
  ├── app/
  ├── config/
  ├── database/
  ├── resources/
  │   ├── assets/
  │   ├── lang/
  │   └── views/
  ├── routes/
  └── ...
```

### 3. Eccezioni alla Regola

Le uniche eccezioni legittime sono:

- Nomi di classi e namespace (che seguono PascalCase)
- La cartella principale `Modules` (che è in PascalCase per convenzione)
- Sottocartelle specifiche che rappresentano classi o namespace (es. `app/Http/Controllers`)

## Come Evitare Questo Errore

### 1. Verifica Sistematica

Prima di creare nuove cartelle, verificare sempre la struttura esistente:

```bash
# Esempio di comando per verificare la struttura
find /var/www/html/<directory progetto>/laravel/Modules/User -type d -maxdepth 1
```

### 2. Utilizzare Comandi Artisan

Quando possibile, utilizzare i comandi Artisan per generare strutture, poiché rispetteranno automaticamente le convenzioni:

```bash
php artisan module:make-view nome_vista User
```

### 3. Consultare la Configurazione dei Moduli

Il file `/config/modules.php` contiene la configurazione ufficiale dei percorsi:

```php
'generator' => [
    'config' => ['path' => 'config', 'generate' => true],
    'command' => ['path' => 'app/Console', 'generate' => true],
    'migration' => ['path' => 'database/migrations', 'generate' => true],
    'seeder' => ['path' => 'database/seeders', 'generate' => true],
    'factory' => ['path' => 'database/factories', 'generate' => true],
    'model' => ['path' => 'app/Models', 'generate' => true],
    'routes' => ['path' => 'routes', 'generate' => true],
    'controller' => ['path' => 'app/Http/Controllers', 'generate' => true],
    'filter' => ['path' => 'app/Http/Middleware', 'generate' => true],
    'request' => ['path' => 'app/Http/Requests', 'generate' => true],
    'provider' => ['path' => 'app/Providers', 'generate' => true],
    'assets' => ['path' => 'resources/assets', 'generate' => true],
    'lang' => ['path' => 'resources/lang', 'generate' => true],
    'views' => ['path' => 'resources/views', 'generate' => true],
    'test' => ['path' => 'tests/Unit', 'generate' => true],
    'test-feature' => ['path' => 'tests/Feature', 'generate' => true],
    'repository' => ['path' => 'app/Repositories', 'generate' => false],
    'event' => ['path' => 'app/Events', 'generate' => false],
    'listener' => ['path' => 'app/Listeners', 'generate' => false],
    'policies' => ['path' => 'app/Policies', 'generate' => false],
    'rules' => ['path' => 'app/Rules', 'generate' => false],
    'jobs' => ['path' => 'app/Jobs', 'generate' => false],
    'emails' => ['path' => 'app/Emails', 'generate' => false],
    'notifications' => ['path' => 'app/Notifications', 'generate' => false],
    'resource' => ['path' => 'app/Resources', 'generate' => false],
    'component-view' => ['path' => 'resources/views/components', 'generate' => false],
    'component-class' => ['path' => 'app/View/Components', 'generate' => false],
],
```

### 4. Memorizzare Pattern Visivi

Sviluppare una memoria visiva per i pattern corretti:
- Le cartelle principali di Laravel sono sempre in minuscolo
- La cartella `Modules` è in PascalCase
- I nomi dei moduli sono in PascalCase (es. `User`, `Blog`)
- Le sottocartelle standard all'interno dei moduli sono in minuscolo

## Conclusione

Rispettare la case sensitivity nei percorsi è fondamentale per garantire la compatibilità cross-platform e la manutenibilità del codice. Seguendo queste linee guida, è possibile evitare errori comuni e mantenere una struttura coerente in tutto il progetto il progetto.


<a id="case-variant-collisions-c048a665e8"></a>

## case variant collisions

Fonte `case-variant-collisions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "case variant collisions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "case variant collisions"
issues: []
discussions: []
status: draft
~~~

</details>

# Collisioni di nome per sola differenza di maiuscole

**Misurato**: 2026-08-31
**Regola violata**: `no-case-variations`, `case_sensitive_naming_critical`
**Quadro generale**: [Modules/Xot/docs/stato-qualita-progetto-2026-08-31.md](../../Xot/docs/stato-qualita-progetto-2026-08-31.md)

## Il problema

In questo modulo esistono percorsi che differiscono solo per maiuscole. Su Linux
convivono. Su filesystem case-insensitive, cioe' macOS di default e Windows, i due
percorsi sono lo stesso percorso: al clone uno dei due file sovrascrive l'altro, in
modo non deterministico. Il repository risulta corrotto senza che nulla segnali
l'errore.

Riproduzione:

```bash
cd laravel && find Modules/Cms -name '*.php' -not -path '*/vendor/*' \
  | awk '{print tolower($0)}' | sort | uniq -d
```

## Coppie a contenuto identico (1)

Pura duplicazione. Si tiene la variante conforme a PSR-4 e si cancella l'altra.

```
Modules/Cms/resources/views/composers/ThemeComposer.php
Modules/Cms/resources/views/Composers/ThemeComposer.php
```

## Coppie a contenuto divergente (3)

Attenzione: qui i due file **non** sono uguali. Sotto lo stesso nome logico
convivono due verita' diverse, e non si sa quale sia quella viva. Vanno letti e
riconciliati a mano, mai cancellati a colpo d'occhio.

```
Modules/Cms/app/config/xra.php
Modules/Cms/app/Config/xra.php

Modules/Cms/tests/Unit/dashboardtest.php
Modules/Cms/tests/Unit/DashboardTest.php

Modules/Cms/tests/Unit/exampletest.php
Modules/Cms/tests/Unit/ExampleTest.php
```

## Come si chiude

1. Per ogni coppia divergente, confrontare il contenuto e decidere quale versione
   sopravvive; portare in quella le parti utili dell'altra.
2. Rinominare in avanti verso la forma PSR-4 (`Fixtures/`, `Unit/`, `Feature/`,
   `DataObjects/`, `Config/`, `Providers/`).
3. Rimuovere la variante superflua.
4. Verificare che il conteggio del comando qui sopra sia sceso a zero.

Serve un test che impedisca la ricomparsa del difetto: senza, il conteggio torna a
crescere. Vedi il punto 4 del quadro generale.


<a id="case-sensitivity-percorsi-moduli-dab51d1573"></a>

## case sensitivity percorsi moduli

Fonte `case_sensitivity_percorsi_moduli.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "case sensitivity percorsi moduli"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "case sensitivity percorsi moduli"
issues: []
discussions: []
module: theme
topic: case_sensitivity_percorsi_moduli
canonical: ../../../Themes/docs/shared-components/case-sensitivity-percorsi-moduli.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/case-sensitivity-percorsi-moduli.md


<a id="changelog-3bd14d0781"></a>

## changelog

Fonte `changelog.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "changelog"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "changelog"
issues: []
discussions: []
status: draft
~~~

</details>

# Changelog - Modulo Cms

All notable changes to this module will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed
- **Architettura Modelli: Correzione BaseModel (15 Ottobre 2025)**
  - `BaseModel.php`: Ora estende `XotBaseModel` invece di `Model`
  - Rimossi: HasFactory, Updater, Cachable, newFactory(), $snakeAttributes, $incrementing, $timestamps, $perPage, $primaryKey, $hidden
  - Mantenuto: `$connection = 'cms'`, `$keyType = 'string'`, casts specifici per UUID
  - **Benefici:** ~45 righe duplicate eliminate, supporto UUID mantenuto
  - **Impatto:** Tutti i modelli CMS ora seguono l'architettura Laraxot standard

## 1.0.0 - 202X-XX-XX

- Initial release


<a id="chaos-monkey-checklist-1f225bb66d"></a>

## chaos monkey checklist

Fonte `chaos-monkey-checklist.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "chaos monkey checklist"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "chaos monkey checklist"
issues: []
discussions: []
status: draft
~~~

</details>

# Chaos monkey checklist (cms)

## Scopo

Checklist operativa per ripristinare rapidamente il frontoffice quando un “chaos monkey” introduce rotture casuali nel sistema Folio + Theme + CMS JSON blocks.

Questa checklist è basata sul runtime attuale (fail-fast su view mancanti, JSON tenant-driven via Sushi).

## Pipeline minima (source-of-truth)

1. Folio risolve la pagina da `Themes/<pub_theme>/resources/views/pages/*`

2. La pagina Folio/Volt renderizza `<x-layouts.app>` e delega a `<x-page ...>`

3. `<x-page>` carica `PageModel::getBlocksBySlug($slug, $side)`

4. `Page` usa `SushiToJsons` e legge JSON tenant da `database/content/pages/*.json`

5. `HasBlocks::getBlocks()` istanzia `new BlockData(...)` per ogni blocco

6. `cms::components.page` esegue `@include($block->view, $block->data)`

## Regole di stabilità (da non violare)

- `pub_theme::` deve restare risolvibile per views e translations.
- `BlockData` è **fail-fast** se la view non esiste (non assumere fallback silenziosi).
- Evitare `{{ route(...) }}` nei JSON dei blocchi: preferire URL stringa.

## Incident playbook (ordine consigliato)

### 1) Errore: `View [pub_theme::...] not found`

- **Sintomo**
  - Pagina 500 con eccezione `view not found: ...`

- **Diagnosi rapida**
  - Verifica registrazione namespace `pub_theme` (provider e config)

  - Verifica esistenza file Blade nel tema

  - Verifica che `xra.pub_theme` punti al tema corretto

- **Fix tipici**
  - Ripristinare file view rinominato/spostato

  - Ripristinare registrazione namespace in `CmsServiceProvider`


### 2) Errore: pagina vuota / nessun blocco renderizzato

- **Sintomo**
  - HTML senza contenuto (o solo layout)

- **Diagnosi rapida**
  - Verifica che il JSON della pagina esista e contenga `content_blocks.<locale>`

  - Verifica `slug` del JSON (deve matchare quello richiesto)

  - Verifica locale attivo e fallback lingua

- **Fix tipici**
  - Ripristinare/aggiungere `<slug>.json`

  - Aggiungere `content_blocks.it` (o primary language)


### 3) Errore: blocco con query dinamica non mostra dati

- **Sintomo**
  - Blocco renderizzato ma lista vuota

- **Diagnosi rapida**
  - Verifica `data.query.model` (classe esistente)

  - Verifica `scope/scopes` (gli scope mancanti vengono ignorati)

  - Verifica `orderBy`, `direction`, `limit`, `wrap_in`

- **Fix tipici**
  - Correggere classe modello o chiave `wrap_in`

  - Rendere la view robusta su dataset vuoti


### 4) Errore: Folio non trova pagine del tema

- **Sintomo**
  - 404 o Folio non matcha il file atteso

- **Diagnosi rapida**
  - Verifica `Modules/Cms/app/Providers/FolioVoltServiceProvider.php` e path `laravel/Themes/{theme}/resources/views/pages`

  - Verifica che la directory esista

- **Fix tipici**
  - Ripristinare directory `pages/` nel tema

  - Correggere config `xra.pub_theme`


### 5) Errore: assets mancanti / CSS non applicato

- **Sintomo**
  - UI senza stile, console 404 su asset

- **Diagnosi rapida**
  - Verifica `<x-metatags>` e `@vite(..., 'themes/' . $meta->getPubTheme())`

  - Verifica build/copy del tema

- **Fix tipici**
  - Ricompilare assets tema e pulire cache view


## Chaos scenarios (da eseguire in test)

1. Rinominare un file `pub_theme::components.blocks.*` e verificare che l’errore sia immediatamente identificabile.

2. Corrompere `data.query.model` e verificare isolamento del blocco.

3. Rimuovere `events.view` e verificare fallback del routing `[container0]/[slug0]`.
4. Cambiare `xra.pub_theme` e verificare risoluzione namespace e path Folio.


<a id="chaos-monkey-deep-dive-382276c7a4"></a>

## chaos monkey deep dive

Fonte `chaos-monkey-deep-dive.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "chaos monkey deep dive"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "chaos monkey deep dive"
issues: []
discussions: []
status: draft
~~~

</details>

# Chaos Monkey - Deep Dive Tecnico

Analisi approfondita della catena di rendering per debugging sistematico.

## 1. Risoluzione Tenant e Path

### GetTenantNameAction

- **Input**: `$_SERVER['SERVER_NAME']` o `config('app.url')`
- **Output**: es. `local/laravelpizza` (config_path deve esistere)
- **Fallback**: `localhost` se nessun config trovato
- **Test**: `isRunningTestBench()` → path diverso (`Config/`)

### GetTenantFilePathAction

- **Path**: `base_path('config/'.$tenantName.'/'.$filename)`
- **Esempio**: `database/content/pages` → `config/local/laravelpizza/database/content/pages`
- **SushiToJsons**: `filePath('database/content/pages')` = directory, poi `File::allFiles` (anche le sottocartelle). La cartella viene prefissata a `id` e `slug`.

### Config xra.php

- **Path**: `config/local/laravelpizza/xra.php`
- **Chiavi critiche**: `pub_theme`, `register_pub_theme`, `primary_lang`
- **Se mancante**: XotData::make() può fallire

## 2. SushiToJsons - Caricamento JSON

### Flusso Page

1. `Page::getRows()` → `getSushiRows()`
2. `$path = TenantService::filePath('database/content/pages')`
3. `$files = File::allFiles($path)` (non solo i json in cima alla cartella)
4. Per ogni file: estrae campi dallo `schema` del model
5. **Slug**: campo `slug` del file, poi il prefisso della cartella (`blog/view.json` + `view` = `blog.view`)
6. **Naming**: il nome file non è lo slug; lo è il campo, più la cartella se c'è

### Schema Page

```php
'id', 'title', 'slug', 'middleware', 'content', 'description',
'content_blocks', 'sidebar_blocks', 'footer_blocks', 'created_at', ...
```

## 3. Propagazione container0/slug0

### Catena

1. `[container0]/[slug0]/index.blade.php` → Volt con `$container0`, `$slug0` da Folio
2. `$data = ['container0' => ..., 'slug0' => ...]`
3. `<x-page :data="$data" />` → Page component
4. Page::render() passa `view_params`: `container0`, `slug0`, `blocks`, `data`, ...
5. `page.blade.php` riceve `$container0`, `$slug0` (scope)
6. `@include($block->view, $block->data)` → le view incluse **ereditano** lo scope parent
7. **events/detail.blade.php** ha accesso a `$container0`, `$slug0` dallo scope

### Critico

Se `page.blade.php` non riceve `container0`/`slug0` (es. da `[slug].blade.php`), le view incluse non le hanno. Per `[slug].blade.php` il Page è chiamato senza `:data` → `$data = []` → `container0` e `slug0` vuoti.

## 4. BlockData e GetBlockQueryAction

### BlockData constructor

1. Merge `data.query` → `GetBlockQueryAction::execute()` → merge risultato in `$data`
2. `$data['view']` obbligatorio
3. Se view non esiste → `throw new \Exception('view not found: '.$view)`
4. **wrap_in**: default `items`; events.json usa `events` → merge `['events' => [...]]`

### GetBlockQueryAction

- **model** inesistente → ritorna `[]`
- **scope** inesistente → `BadMethodCallException` catchata, skip
- **toBlockArray()**: se model ce l'ha, usa quello; altrimenti `toArray()`

## 5. events/list - Doppia sorgente dati

### Path A: BlockData (preferito)

- `data.query` in JSON → GetBlockQueryAction in BlockData
- Merge `['events' => $transformedItems]` (wrap_in: events)
- View riceve `$data['events']` popolato

### Path B: Fallback nella view

- Se `$data['events']` vuoto E `$data['query']` presente
- List esegue query manualmente (duplicazione logica)
- **Rischio**: divergenza tra BlockData e fallback (orderBy, scope, limit)

## 6. Event::toBlockArray() - Contratto

### Campi obbligatori per events/list

- `id`, `slug`, `status`, `title`, `description`, `date`, `time`, `location`
- **`url`**: `LaravelLocalization::localizeUrl('/events/'.$this->slug)` - CRITICO
- `attendees_current`, `attendees_max`, `image`

### events/detail - Props

- `$event`, `$item`, `$container0`, `$slug0` (da scope Blade)
- Se `slug0` presente: `Event::where('slug', $this->slug0)->first()`

## 7. Punti di rottura ad alta probabilità

| Rottura | Sintomo | Fix |
|---------|---------|-----|
| Tenant path errato | Page non carica, Sushi vuoto | GetTenantNameAction, APP_URL, config/local |
| pub_theme non registrato | view not found pub_theme:: | CmsServiceProvider, register_pub_theme |
| data.view inesistente | Exception in BlockData | Verificare file Blade nel tema |
| wrap_in sbagliato | events list vuota | wrap_in: "events" in JSON, list cerca $data['events'] |
| toBlockArray senza url | Link senza locale | Aggiungere url in Event::toBlockArray() |
| slug0 non propagato | Detail 404 | Page deve ricevere :data con container0, slug0 |
| events.view mancante | /events/slug 500 | Creare events/view.json con slug events.view |

## 8. File canonici (ordine debug)

1. `config/local/{tenant}/xra.php` - pub_theme, register_pub_theme
2. `GetTenantNameAction`, `GetTenantFilePathAction`
3. `FolioVoltServiceProvider` - path tema, uri locale
4. `CmsServiceProvider` - registerNamespaces pub_theme
5. `ThemeServiceProvider` - loadViewsFrom, loadTranslationsFrom
6. `config/local/{tenant}/database/content/pages/*.json`
7. `Page`, `HasBlocks`, `BlockData`, `GetBlockQueryAction`
8. `Event::toBlockArray()`
9. `events/list.blade.php`, `events/detail.blade.php`

## Collegamenti

- [template-theme-cms-reference](raccolta-interfaccia-parte-c.md#template-theme-cms-reference-2ac81afc57)
- [chaos-monkey-recovery-playbook](raccolta-funzionalita-parte-a.md#chaos-monkey-recovery-playbook-bf225f879b)
- [chaos-monkey-event-rendering-playbook](../../Meetup/docs/chaos-monkey-event-rendering-playbook.md)


<a id="chaos-monkey-recovery-playbook-bf225f879b"></a>

## chaos monkey recovery playbook

Fonte `chaos-monkey-recovery-playbook.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "chaos monkey recovery playbook"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "chaos monkey recovery playbook"
issues: []
discussions: []
status: draft
~~~

</details>

# Chaos Monkey Recovery Playbook (CMS)

## Goal

Restore frontoffice rendering quickly when random failures hit template/theme/CMS boundaries.

## System Boundary

- Routing: Folio pages in active theme
- Rendering: `<x-page>` component (`Modules\\Cms\\View\\Components\\Page`)
- Content source: tenant JSON files via `SushiToJsons`
- Block hydration: `BlockData` + `GetBlockQueryAction`
- Theme namespace: `pub_theme::`

## Fast Triage (3 minutes)

1. Confirm active theme from tenant config (`xra.pub_theme`).
2. Confirm failing URL maps to Folio page (`index`, `[slug]`, `[container0]`, `[container0]/[slug0]`).
3. Confirm target page slug exists in JSON pages.
4. Confirm every block has valid `data.view`.
5. Confirm view namespace resolves (`pub_theme::...`).

## Canonical Runtime Chain

Request -> Folio page -> `PageSlugMiddleware` -> `<x-layouts.app>` -> `<x-page>` -> `Page::getBlocksBySlug()` -> `HasBlocks::compile()` -> `new BlockData(...)` -> `@include($block->view, $block->data)`.

If this chain breaks, prioritize fixing the earliest broken node.

## High-Probability Failure Modes

1. Missing or renamed Blade file referenced by `data.view`.
2. Broken namespace mapping (`pub_theme` not resolving).
3. Invalid block query model or scope in JSON.
4. Missing fallback slug page (for example `events.view`).
5. Invalid JSON syntax in content files.

## Recovery Procedures

## A) View Not Found

- Locate failing `data.view` in page/section JSON.
- Verify file exists under `Themes/{Theme}/resources/views/...`.
- If temporary mitigation needed, repoint `data.view` to a safe block template.
- Re-run page and verify no block-level exceptions.

## B) Namespace Resolution Failure

- Verify `register_pub_theme=true` in tenant config.
- Verify `CmsServiceProvider::registerNamespaces('pub_theme')` is active.
- Verify theme provider does not override with inconsistent namespace usage.
- Validate one reference: `pub_theme::components.blocks.hero.main`.

## C) Dynamic Query Failure

- Check `data.query.model` class exists.
- Check optional scopes are valid.
- Validate `orderBy` field exists.
- If needed, remove `query` temporarily and render static fallback content.

## D) Slug/Fallback Failure (`/container/slug`)

- Verify `[container0]/[slug0]/index.blade.php` computes `container0.view`.
- Ensure matching JSON page exists (for example `events.view`).
- If missing, create/restore fallback JSON page with one safe block.

## E) Locale URL Regressions

- Verify block data uses localized URLs (`event.url` from `toBlockArray()`).
- Avoid string-concatenated paths in Alpine templates.

## Minimal Safe Rollback Strategy

When failure is broad:
1. Keep layout and `<x-page>` intact.
2. Reduce page JSON to one known-safe block (`hero` or static text block).
3. Restore complex blocks incrementally.

## Verification Checklist

1. `/it` renders home blocks.
2. `/it/events` renders list blocks.
3. `/it/events/{slug}` resolves via `events.view` fallback.
4. Header/footer sections render without namespace errors.
5. No `view not found` exceptions in logs for block includes.

## Related Docs

- `cms-theme-template-runtime-architecture.md`
- `template-theme-cms-reference.md`
- `../../../Themes/Meetup/docs/chaos-monkey-theme-recovery-playbook.md`


<a id="cleanup-log-0334513bdd"></a>

## cleanup log

Fonte `cleanup-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cleanup log"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cleanup log"
issues: []
discussions: []
status: draft
~~~

</details>

# Cms Module Cleanup - [DATE]

## Removed Files
The following files were identified as broken standalone scripts (incorrect paths to autoload.php) and were moved/archived to cleaner locations outside the source tree or into bashscripts:

- `Modules/Cms/generate_test_data.php`
- `Modules/Cms/populate_database_comprehensive.php`

## Reason
1. They contained incorrect paths (`require_once __DIR__.'/laravel/vendor/autoload.php'`) which do not exist.
2. They violated the rule regarding loose scripts in the module root.
3. They caused PHPStan errors (level 10) due to mixed types and manual bootstrapping.


<a id="cleanup-log-562467d90e"></a>

## cleanup log

Fonte `cleanup_log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cleanup log"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cleanup log"
issues: []
discussions: []
status: draft
~~~

</details>

# Cms Module Cleanup - 2025-12-18

## Removed Files
The following files were identified as broken standalone scripts (incorrect paths to autoload.php) and were moved/archived to cleaner locations outside the source tree or into bashscripts:

- `Modules/Cms/generate_test_data.php`
- `Modules/Cms/populate_database_comprehensive.php`

## Reason
1. They contained incorrect paths (`require_once __DIR__.'/laravel/vendor/autoload.php'`) which do not exist.
2. They violated the rule regarding loose scripts in the module root.
3. They caused PHPStan errors (level 10) due to mixed types and manual bootstrapping.


<a id="cms-driven-pages-system-96aaf7e84e"></a>

## cms driven pages system

Fonte `cms-driven-pages-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cms driven pages system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cms driven pages system"
issues: []
discussions: []
status: draft
~~~

</details>

# CMS-Driven Pages System

## Overview

The CMS-driven pages system allows content management through JSON files stored in `config/local/{tenant}/database/content/pages/`. Each JSON file defines a page with its content blocks.

## JSON Page Structure

```json
{
    "id": "1",
    "title": {
        "it": "Page Title",
        "en": "Page Title"
    },
    "slug": "page-slug",
    "middleware": null,
    "content": null,
    "content_blocks": {
        "it": [
            {
                "type": "hero",
                "slug": "hero-1",
                "data": {
                    "view": "pub_theme::components.blocks.hero.main",
                    "title": "Hero Title",
                    "subtitle": "Hero subtitle"
                }
            }
        ]
    },
    "sidebar_blocks": {
        "it": []
    },
    "footer_blocks": {
        "it": []
    }
}
```

## Block Types

### Plain Blade Component (PREFERITO!)
Plain Blade è la scelta migliore quando NON serve interactivity (server interaction).

```php
// themes/meetup/resources/views/components/blocks/events/detail.blade.php
<?php

declare(strict_types=1);

/**
 * Event Detail - Plain Blade Component
 * Carica l'evento dallo slug nell'URL
 */

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\Meetup\Models\Event;

// Carica l'evento dallo slug
$slug0 = $slug0 ?? '';
$slugToUse = $slug0;
if (empty($slugToUse)) {
    $slugToUse = Request::segment(3);
}
$event = null;
if (!empty($slugToUse)) {
    $event = Event::where('slug', $slugToUse)->first();
}

$eventsUrl = LaravelLocalization::localizeUrl('/events');
$isUpcoming = $event?->start_date?->isFuture() ?? true;
?>

<div>
    <h1>{{ $event?->title ?? 'Event Title' }}</h1>
    ...
</div>
```

### Livewire/Volt Component
Solo quando serve interactivity (form, modali, dropdown, ecc.):

```json
{
    "type": "events",
    "data": {
        "view": "pub_theme::components.blocks.events.list",
        "query": {
            "model": "Modules\\Meetup\\Models\\Event"
        }
    }
}
```

## Container0/Slug0 Pattern

The `container0` and `slug0` parameters enable nested page rendering.

### Flow

1. **URL**: `/it/events/laravel-11-release-pizza-party-1`
   - `container0` = "events"
   - `slug0` = "laravel-11-release-pizza-party-1"

2. **Folio Route** (`[container0]/[slug0]/index.blade.php`):

```php
<?php
declare(strict_types=1);

use function Laravel\Folio\{middleware, name};
use Livewire\Volt\Component;
use Modules\Cms\Http\Middleware\PageSlugMiddleware;

name('container0.view');
middleware(PageSlugMiddleware::class);

new class extends Component {
    public string $container0 = '';
    public string $slug0 = '';
    public string $pageSlug = '';
    public array $data = [];

    public function mount(): void
    {
        $this->pageSlug = $this->container0 . '.view';
        $this->data = [
            'container0' => $this->container0,
            'slug0' => $this->slug0,
        ];
    }
};
?>

<x-layouts.app>
    @volt('container0.view')
        <x-page
            side="content"
            :slug="$pageSlug"
            :data="$data"
        />
    @endvolt
</x-layouts.app>
```

## Common Errors

### 1. Usare Volt quando Plain Blade è sufficiente
**ERRATO**: Creare un componente Volt per visualizzare dati statici
**CORRETTO**: Usare Plain Blade con PHP inline

### 2. Undefined variable in Volt
**Cause**: Usare `$variabile` invece di `$this->variabile` nel template
**Solution**: Includere nel blocco `@volt` e usare `$this->`

### 3. Volt property not found
**Cause**: Props non passate correttamente al componente
**Solution**: Usare Plain Blade + `Request::segment(n)` per ottenere parametri URL

## Regola d'Oro

> **Plain Blade > Volt** quando NON serve interactivity

Solo creare componenti Volt/Livewire quando serve:
- Form con validazione server
- Modali interattive
- Dropdown dinamici
- Real-time updates
- Callbacks al server

Per tutto il resto: **Plain Blade**!

## Key Files

| File | Purpose |
|------|---------|
| `Modules/Cms/app/View/Components/Page.php` | Main Page component |
| `Modules/Cms/resources/views/components/page.blade.php` | Page template |
| `Modules/Cms/resources/views/components/page-content.blade.php` | Block renderer |
| `Modules/Cms/app/Http/Middleware/PageSlugMiddleware.php` | Page middleware |
| `config/local/laravelpizza/database/content/pages/*.json` | Page definitions |

## See Also
- [Componenti Blocchi Contenuto](raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c)
- [Content Management](raccolta-funzionalita-parte-b.md#content-management-3600db2496)
- [Folio Volt Architecture](../meetup/docs/folio-volt-filament-architecture.md)


<a id="cms-33e08b144e"></a>

## cms

Fonte `cms.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cms"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cms"
issues: []
discussions: []
status: draft
~~~

</details>

# Documentazione Frontend

> **NOTA**: La documentazione frontend è stata spostata nella documentazione del modulo Cms.

Questo file contiene i collegamenti alla documentazione frontend che si trova nel modulo Cms.

## Documenti Frontend

- [Sistema di Blocchi](../laravel/modules/cms/docs/blocks-system.md)
- [Blocchi](../laravel/modules/cms/docs/blocks.md)
- [Componenti Blocchi Contenuto](raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c)
- [Componenti](raccolta-interfaccia-parte-a.md#components-000ec40866)
- [Gestione Contenuti](raccolta-funzionalita-parte-b.md#content-management-3600db2496)
- [Frontoffice](raccolta-funzionalita-parte-c.md#frontoffice-7cbe5b69bf)
- [Gestione Homepage](raccolta-funzionalita-parte-c.md#gestione-homepage-b8de97e685)
- [Contenuti Homepage](raccolta-funzionalita-parte-c.md#homepage-contenuti-8f5775291d)
- [Errori Comuni Homepage](raccolta-diagnostica.md#homepage-errori-comuni-9f7c853ece)
- [Struttura Homepage](raccolta-funzionalita-parte-c.md#homepage-struttura-corretta-49c2d8762b)
- [Homepage](raccolta-funzionalita-parte-c.md#homepage-d16f4b8f21)
- [Gestione Pagine](raccolta-funzionalita-parte-d.md#page-content-management-930ba85d0e)

## Architettura Frontend

Per la documentazione completa sull'architettura frontend, consultare:
[Architettura Frontend](../laravel/modules/cms/docs/frontend-architecture.md)


<a id="readme-81696727e7"></a>

## README

Fonte `content/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "README"
issues: []
discussions: []
status: draft
~~~

</details>

# Gestione Contenuti

Questa cartella contiene la documentazione relativa alla gestione dei contenuti.

## File Contenuti

- `management.md` - Gestione dei contenuti
- `page-management.md` - Gestione delle pagine
- `media.md` - Gestione dei media
- `seo.md` - Ottimizzazione per i motori di ricerca

## Note

Questa documentazione descrive come gestire i contenuti nel CMS.
## Collegamenti tra versioni di README.md
- [Indice del modulo](../../README.md)


<a id="content-blocks-system-saluteora-sistema-9374b110ad"></a>

## content blocks system 1

Fonte `content-blocks-system-saluteora-sistema.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "content blocks system 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "content blocks system 1"
issues: []
discussions: []
status: draft
~~~

</details>

# Sistema Content Blocks - SaluteOra

## Panoramica

Il sistema Content Blocks di SaluteOra utilizza il Builder di Filament per creare pagine dinamiche composte da blocchi riutilizzabili. Ogni pagina è definita tramite file JSON che contengono la configurazione dei content_blocks.

## Struttura dei Content Blocks

### Schema JSON Base

```json
{
    "id": "unique_id",
    "title": {
        "it": "Titolo in italiano",
        "en": "Title in english"
    },
    "slug": "page-slug",
    "content": null,
    "content_blocks": {
        "it": [
            {
                "type": "block_type",
                "data": {
                    "view": "pub_theme::components.blocks.category.view_name",
                    "property1": "value1",
                    "property2": "value2"
                }
            }
        ],
        "en": [
            // Versione inglese dei blocchi
        ]
    },
    "sidebar_blocks": {
        "it": []
    },
    "footer_blocks": null,
    "created_at": "timestamp",
    "updated_at": "timestamp",
    "created_by": "user_id",
    "updated_by": "user_id"
}
```

## Tipi di Blocchi Disponibili

### 1. Hero Block
Blocco principale della pagina con titolo, sottotitolo, immagine e call-to-action.

```json
{
    "type": "hero",
    "data": {
        "view": "pub_theme::components.blocks.hero.view_name",
        "title": "Titolo principale",
        "subtitle": "Sottotitolo descrittivo",
        "image": "url_immagine",
        "cta_text": "Testo bottone",
        "cta_link": "{{ route('route_name') }}",
        "background_color": "bg-white",
        "text_color": "text-gray-900",
        "cta_color": "bg-indigo-600 hover:bg-indigo-700"
    }
}
```

### 2. Feature Sections Block
Sezioni con caratteristiche o FAQ organizzate.

```json
{
    "type": "feature_sections",
    "data": {
        "view": "pub_theme::components.blocks.feature_sections.view_name",
        "title": "Titolo sezione",
        "sections": [
            {
                "title": "Titolo elemento",
                "description": "Descrizione dettagliata",
                "icon": "nome_icona"
            }
        ]
    }
}
```

### 3. Widget Block
Blocco per includere widget Filament dinamici.

```json
{
    "type": "widget",
    "data": {
        "view": "pub_theme::components.blocks.widget.simple",
        "widget": "Modules\\ModuleName\\Filament\\Widgets\\WidgetClass"
    }
}
```

### 4. Landing Page Block
Blocco specializzato per landing page.

```json
{
    "type": "landing-page",
    "data": {
        "view": "pub_theme::components.blocks.hero.landing-page",
        "title": "Titolo landing",
        "subtitle": "Sottotitolo",
        "image": "url_immagine",
        "cta_text": "Call to action",
        "cta_link": "{{ route('register') }}",
        "background_color": "bg-white",
        "text_color": "text-gray-900",
        "cta_color": "bg-indigo-600 hover:bg-indigo-700"
    }
}
```

## Sistema di Rendering

### BlockData Class
La classe `BlockData` gestisce la validazione e il rendering dei blocchi:

```php
class BlockData extends Data implements Wireable
{
    public string $type;
    public array $data;
    public string $view;

    public function __construct(string $type, array $data) {
        $this->type = $type;
        $this->data = $data;
        $view = Arr::get($data, 'view', 'ui::empty');
        if (!view()->exists($view)) {
            throw new \Exception('view not found: ' . $view);
        }
        $this->view = $view;
    }
}
```

### Rendering Process
1. Il JSON viene caricato dal modello `Page`
2. I `content_blocks` vengono processati da `BlockData::collect()`
3. Ogni blocco viene renderizzato tramite la sua view specificata
4. Le view sono organizzate nel tema sotto `Themes/One/resources/views/components/blocks/`

## Convenzioni di Naming

### File JSON
- Posizionati in: `config/local/saluteora/database/content/pages/`
- Naming: `kebab-case.json`

### View Blade
- Posizionate in: `Themes/One/resources/views/components/blocks/`
- Struttura: `category/view_name.blade.php`
- Namespace: `pub_theme::components.blocks.category.view_name`

### Proprietà Data
- Utilizzare `snake_case` per le proprietà nei data
- Mantenere coerenza con le convenzioni CSS (es: `background_color`, `text_color`)

## Best Practices

1. **Validazione View**: Ogni blocco DEVE specificare una view esistente
2. **Localizzazione**: Supportare sempre almeno italiano e inglese
3. **Riutilizzabilità**: Progettare blocchi per essere riutilizzabili tra pagine
4. **Fallback**: Prevedere sempre un fallback per view mancanti
5. **Performance**: Evitare logica complessa nei template, delegare ai widget

## Integrazione con Filament Builder

Il sistema utilizza il [Filament Builder](https://filamentphp.com/docs/3.x/forms/fields/builder) per la gestione dinamica dei blocchi nell'interfaccia admin.

### Configurazione Builder

```php
Builder::make('content_blocks')
    ->blocks([
        Builder\Block::make('hero')
            ->schema([
                TextInput::make('title')->required(),
                TextInput::make('subtitle'),
                FileUpload::make('image'),
                TextInput::make('cta_text'),
                TextInput::make('cta_link'),
            ]),
        Builder\Block::make('feature_sections')
            ->schema([
                TextInput::make('title'),
                Repeater::make('sections')
                    ->schema([
                        TextInput::make('title'),
                        Textarea::make('description'),
                        TextInput::make('icon'),
                    ]),
            ]),
    ])
```

## Troubleshooting

### View Not Found
Errore: `view not found: pub_theme::components.blocks.category.view_name`
- Verificare che il file blade esista nel percorso corretto
- Controllare la sintassi del namespace della view

### Missing Properties
Errore: Proprietà mancanti nel template
- Verificare che tutte le proprietà richieste siano presenti nel data del blocco
- Utilizzare il null coalescing operator `??` per valori opzionali

## Collegamenti
- [Filament Builder Documentation](https://filamentphp.com/docs/3.x/forms/fields/builder)
- [Architettura Content Blocks](raccolta-architettura.md#content-blocks-architecture-8bb9000a72)
- [Implementazione Register Disabled](raccolta-funzionalita-parte-e.md#register-disabled-implementation-5b4c88d0f7)
- [BlockData Implementation](../../../app/Datas/BlockData.php)
- [Page Model](../../../app/Models/Page.php)
- [Theme Components](../../../Themes/One/resources/views/components/blocks/)

*Ultimo aggiornamento: gennaio 2025*


<a id="content-blocks-system-402f18952b"></a>

## content blocks system

Fonte `content-blocks-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "content blocks system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "content blocks system"
issues: []
discussions: []
status: draft
~~~

</details>

# Sistema Content Blocks

## Panoramica

Il sistema Content Blocks utilizza il Builder di Filament per creare pagine dinamiche composte da blocchi riutilizzabili. Ogni pagina è definita tramite file JSON che contengono la configurazione dei content_blocks.

## Struttura dei Content Blocks

### Schema JSON Base

```json
{
    "id": "unique_id",
    "title": {
        "it": "Titolo in italiano",
        "en": "Title in english"
    },
    "slug": "page-slug",
    "content": null,
    "content_blocks": {
        "it": [
            {
                "type": "block_type",
                "data": {
                    "view": "pub_theme::components.blocks.category.view_name",
                    "property1": "value1",
                    "property2": "value2"
                }
            }
        ],
        "en": [
            // Versione inglese dei blocchi
        ]
    },
    "sidebar_blocks": {
        "it": []
    },
    "footer_blocks": null,
    "created_at": "timestamp",
    "updated_at": "timestamp",
    "created_by": "user_id",
    "updated_by": "user_id"
}
```

## Tipi di Blocchi Disponibili

### 1. Hero Block

Blocco principale della pagina con titolo, sottotitolo, immagine e call-to-action.

```json
{
    "type": "hero",
    "data": {
        "view": "pub_theme::components.blocks.hero.view_name",
        "title": "Titolo principale",
        "subtitle": "Sottotitolo descrittivo",
        "image": "url_immagine",
        "cta_text": "Testo bottone",
        "cta_link": "/events",
        "background_color": "bg-white",
        "text_color": "text-gray-900",
        "cta_color": "bg-indigo-600 hover:bg-indigo-700"
    }
}
```

### 2. Feature Sections Block

Sezioni con caratteristiche o FAQ organizzate.

```json
{
    "type": "feature_sections",
    "data": {
        "view": "pub_theme::components.blocks.feature_sections.view_name",
        "title": "Titolo sezione",
        "sections": [
            {
                "title": "Titolo elemento",
                "description": "Descrizione dettagliata",
                "icon": "nome_icona"
            }
        ]
    }
}
```

### 3. Widget Block

Blocco per includere widget Filament dinamici.

```json
{
    "type": "widget",
    "data": {
        "view": "pub_theme::components.blocks.widget.simple",
        "widget": "Modules\\ModuleName\\Filament\\Widgets\\WidgetClass"
    }
}
```

### 4. Landing Page Block

Blocco specializzato per landing page.

```json
{
    "type": "landing-page",
    "data": {
        "view": "pub_theme::components.blocks.hero.landing-page",
        "title": "Titolo landing",
        "subtitle": "Sottotitolo",
        "image": "url_immagine",
        "cta_text": "Call to action",
        "cta_link": "/auth/register",
        "background_color": "bg-white",
        "text_color": "text-gray-900",
        "cta_color": "bg-indigo-600 hover:bg-indigo-700"
    }
}
```

## Sistema di Rendering

### BlockData Class
La classe `BlockData` gestisce la validazione e il rendering dei blocchi:

```php
class BlockData extends Data implements Wireable
{
    public string $type;
    public array $data;
    public string $view;

    public function __construct(string $type, array $data) {
        $this->type = $type;
        $this->data = $data;
        $view = Arr::get($data, 'view', 'ui::empty');
        if (!view()->exists($view)) {
            throw new \Exception('view not found: ' . $view);
        }
        $this->view = $view;
    }
}
```

### Rendering Process
1. Il JSON viene caricato dal modello `Page`
2. I `content_blocks` vengono processati da `BlockData::collect()`
3. Ogni blocco viene renderizzato tramite la sua view specificata
4. Le view sono organizzate nel tema sotto `Themes/{pub_theme}/resources/views/components/blocks/`

## Convenzioni di Naming

### File JSON
- Posizionati in: `config/local/<directory progetto>/database/content/pages/`
- Naming: `kebab-case.json`

### View Blade
- Posizionate in: `Themes/{pub_theme}/resources/views/components/blocks/` (es. Meetup)
- Struttura: `category/view_name.blade.php`
- Namespace: `pub_theme::components.blocks.category.view_name`

### Proprietà Data
- Utilizzare `snake_case` per le proprietà nei data
- Mantenere coerenza con le convenzioni CSS (es: `background_color`, `text_color`)

## Best Practices

1. **Validazione View**: Ogni blocco DEVE specificare una view esistente
2. **Localizzazione**: Supportare sempre almeno italiano e inglese
3. **Riutilizzabilità**: Progettare blocchi per essere riutilizzabili tra pagine
4. **Fallback**: Prevedere sempre un fallback per view mancanti
5. **Performance**: Evitare logica complessa nei template, delegare ai widget

## Integrazione con Filament Builder

Il sistema utilizza il [Filament Builder](https://filamentphp.com/docs/3.x/forms/fields/builder) per la gestione dinamica dei blocchi nell'interfaccia admin.

### Configurazione Builder

```php
Builder::make('content_blocks')
    ->blocks([
        Builder\Block::make('hero')
            ->schema([
                TextInput::make('title')->required(),
                TextInput::make('subtitle'),
                FileUpload::make('image'),
                TextInput::make('cta_text'),
                TextInput::make('cta_link'),
            ]),
        Builder\Block::make('feature_sections')
            ->schema([
                TextInput::make('title'),
                Repeater::make('sections')
                    ->schema([
                        TextInput::make('title'),
                        Textarea::make('description'),
                        TextInput::make('icon'),
                    ]),
            ]),
    ])
```

## Troubleshooting

### View Not Found
Errore: `view not found: pub_theme::components.blocks.category.view_name`
- Verificare che il file blade esista nel percorso corretto
- Controllare la sintassi del namespace della view

### Missing Properties
Errore: Proprietà mancanti nel template
- Verificare che tutte le proprietà richieste siano presenti nel data del blocco
- Utilizzare il null coalescing operator `??` per valori opzionali

## Collegamenti
- [Filament Builder Documentation](https://filamentphp.com/docs/3.x/forms/fields/builder)
- [Architettura Content Blocks](raccolta-architettura.md#content-blocks-architecture-8bb9000a72)
- [Implementazione Register Disabled](raccolta-funzionalita-parte-e.md#register-disabled-implementation-5b4c88d0f7)
- [BlockData Implementation](../../../app/Datas/BlockData.php)
- [Page Model](../../../app/Models/Page.php)
- [Theme Components](../../../Themes/Meetup/resources/views/components/blocks/)


<a id="content-json-mapping-7cadfc02b0"></a>

## content json mapping

Fonte `content-json-mapping.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "content json mapping"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "content json mapping"
issues: []
discussions: []
status: draft
~~~

</details>

# Mappatura tra Slug e File JSON

> **Aggiornato 12/11/2026.** Il caricamento oggi legge anche le sottocartelle (`File::allFiles`, non `glob('*.json')`):
> `pages/events/my.json` con `"slug": "my"` diventa la pagina `events.my` (URL `/events/my`). Le sotto-pagine di un
> contenitore vanno sempre nella sua cartella: [cms-subpages-folders.md](../../cms-subpages-folders.md). Il resto di questo
> documento descrive la versione precedente ed è tenuto per storia.

## Indice
- [Introduzione](#introduzione)
- [Architettura del Sistema](#architettura-del-sistema)
- [Il Trait SushiToJsons](#il-trait-sushitojsons)
- [Flusso di Caricamento dei Contenuti](#flusso-di-caricamento-dei-contenuti)
- [Perché lo Slug "home" è Collegato al File 1.json](#perché-lo-slug-home-è-collegato-al-file-1json)
- [Vantaggi di Questa Architettura](#vantaggi-di-questa-architettura)
- [Personalizzazione e Estensione](#personalizzazione-e-estensione)

## Introduzione

In questo sistema, i contenuti delle pagine sono gestiti tramite file JSON memorizzati in una directory specifica. Questo documento spiega in dettaglio come funziona il meccanismo che collega uno slug di pagina (come "home") a un file JSON specifico (come `1.json`).

## Architettura del Sistema

Il sistema di gestione dei contenuti si basa su diversi componenti chiave:

1. **Modello Page**: Definito in `Modules/Cms/app/Models/Page.php`, rappresenta una pagina del sito
2. **Trait SushiToJsons**: Definito in `Modules/Tenant/app/Models/Traits/SushiToJsons.php`, gestisce il caricamento dei dati dai file JSON
3. **ThemeComposer**: Definito in `Modules/Cms/app/View/Composers/ThemeComposer.php`, fornisce metodi per visualizzare i contenuti delle pagine
4. **TenantService**: Definito in `Modules/Tenant/app/Services/TenantService.php`, gestisce i percorsi dei file specifici del tenant

Questa architettura implementa un pattern di "database virtuale" basato su file JSON, utilizzando la libreria [Sushi](https://github.com/calebporzio/sushi) che permette di trattare dati non-database come modelli Eloquent.

## Il Trait SushiToJsons

Il trait `SushiToJsons` è il componente centrale che gestisce la mappatura tra gli slug delle pagine e i file JSON. Ecco come funziona:

```php
trait SushiToJsons
{
    use \Sushi\Sushi;

    public function getSushiRows(): array
    {
        $tbl = $this->getTable();
        $path = TenantService::filePath('database/content/'.$tbl);
        $files = File::glob($path.'/*.json');
        $rows = [];
        foreach ($files as $id => $file) {
            $json = File::json($file);
            $item = [];
            foreach ($this->schema ?? [] as $name => $type) {
                $value = $json[$name] ?? null;
                if (is_array($value)) {
                    $value = json_encode($value, JSON_PRETTY_PRINT);
                }
                $item[$name] = $value;
            }
            $rows[] = $item;
        }

        return $rows;
    }

    public function getJsonFile(): string
    {
        Assert::string($tbl = $this->getTable());
        Assert::string($id = $this->getKey());

        $filename = 'database/content/'.$tbl.'/'.$id.'.json';

        $file = TenantService::filePath($filename);

        return $file;
    }

    // Altri metodi...
}
```

Questo trait implementa due metodi fondamentali:

1. **getSushiRows()**: Carica tutti i file JSON dalla directory corrispondente alla tabella del modello e li converte in un array di righe che Sushi può utilizzare come "database virtuale"
2. **getJsonFile()**: Determina il percorso del file JSON corrispondente a un'istanza specifica del modello

## Flusso di Caricamento dei Contenuti

Quando viene richiesta la homepage, il flusso di caricamento dei contenuti è il seguente:

1. Il template `index.blade.php` chiama `$_theme->showPageContent('home')`
2. Il metodo `showPageContent` nel `ThemeComposer` cerca una pagina con lo slug "home":
   ```php
   public function showPageContent(string $slug): Renderable
   {
       Assert::isInstanceOf($page = Page::firstOrCreate(['slug' => $slug], ['title' => $slug, 'content_blocks' => []]), Page::class, '['.__LINE__.']['.__FILE__.']');

       $blocks = $page->content_blocks;

       if (! is_array($blocks)) {
           $blocks = [];
       }
       $page = new \Modules\UI\View\Components\Render\Blocks(blocks: $blocks, model: $page);

       return $page->render();
   }
   ```
3. Il modello `Page` utilizza il trait `SushiToJsons` per caricare i dati dai file JSON
4. Il metodo `getSushiRows()` carica tutti i file JSON dalla directory `database/content/pages/`
5. Sushi converte questi dati in un "database virtuale" che il modello `Page` può interrogare
6. Quando viene eseguita la query `Page::firstOrCreate(['slug' => 'home'], ...)`, Sushi cerca tra i dati caricati una riga con lo slug "home"
7. Se trova una corrispondenza (in questo caso nel file `1.json`), restituisce quella riga come istanza del modello `Page`
8. I blocchi di contenuto vengono estratti dal modello e passati al componente `Blocks` per il rendering

## Perché lo Slug "home" è Collegato al File 1.json
Questo avviene perché il trait `SushiToJsons` carica tutti i JSON in `/config/local/<nome progetto>/database/content/pages/`, e la query Eloquent `Page::firstOrCreate(['slug'=>'home'], ...)` cerca nello "slug" interno di ogni file. Il file `1.json` contiene `"slug": "home"`, perciò viene restituito.

Consulta anche la documentazione di riferimento in root: ../../../../../docs/gestione-homepage.md

## Vantaggi di Questa Architettura

Questa architettura offre numerosi vantaggi:

1. **Semplicità**: I contenuti sono memorizzati in file JSON facilmente modificabili
2. **Versionamento**: I file JSON possono essere versionati con Git
3. **Portabilità**: I contenuti possono essere facilmente trasferiti tra ambienti
4. **Flessibilità**: Nuove pagine possono essere aggiunte semplicemente creando nuovi file JSON
5. **Interfaccia Familiare**: Grazie a Sushi, i dati possono essere manipolati utilizzando l'API di Eloquent
6. **Multi-tenancy**: Il `TenantService` permette di avere contenuti specifici per ogni tenant

## Personalizzazione e Estensione

Per personalizzare o estendere questo sistema:

1. **Aggiungere Nuove Pagine**: Creare un nuovo file JSON nella directory `database/content/pages/` con un ID univoco e uno slug appropriato
2. **Modificare Pagine Esistenti**: Modificare il file JSON corrispondente alla pagina desiderata
3. **Estendere il Modello Page**: Aggiungere nuovi campi o metodi al modello `Page` per supportare nuove funzionalità
4. **Personalizzare il Rendering**: Modificare il componente `Blocks` o creare nuovi componenti per supportare nuovi tipi di blocchi di contenuto

## Conclusione

Il sistema di mappatura tra slug e file JSON è un esempio di un'architettura ben progettata che combina la semplicità dei file JSON con la potenza dei modelli Eloquent. Questo approccio offre un modo flessibile e manutenibile per gestire i contenuti delle pagine, consentendo agli sviluppatori di concentrarsi sulla creazione di un'esperienza utente eccellente senza doversi preoccupare della complessità del backend.
