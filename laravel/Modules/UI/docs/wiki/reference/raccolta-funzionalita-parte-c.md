---
title: "UI · Funzionalita parte c"
type: reference
qmd: "UI Funzionalita parte c indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Funzionalita parte c

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [packages](#packages-e143b3a947) · `packages.md`
- [paths and assets](#paths-and-assets-5bc28a1d59) · `paths-and-assets.md`
- [AVVISO IMPORTANTE (2025-05-13)](#paths-and-assets-ed1c3202e1) · `paths_and_assets.md`
- [Lacune di completamento: UI](#project-completion-gaps-864d728f9e) · `project-completion-gaps.md`
- [public resources management](#public-resources-management-a4ab72e23f) · `public-resources-management.md`
- [Gestione delle Risorse Pubbliche](#public-resources-management-84524dd280) · `public_resources_management.md`
- [UI: scopo del modulo](#purpose-8379d77865) · `purpose.md`
- [selectstatecolumn confirmation modal](#selectstatecolumn-confirmation-modal-8fb0100213) · `selectstatecolumn-confirmation-modal.md`
- [selectstatecolumn](#selectstatecolumn-495595696d) · `selectstatecolumn.md`
- [selectstatecolumn confirmation modal](#selectstatecolumn-confirmation-modal-7dc34ff3cf) · `selectstatecolumn_confirmation_modal.md`
- [Standard UI](#readme-5aa908a6af) · `standards/README.md`
- [accessibility](#accessibility-6ebca0e8e4) · `standards/accessibility.md`
- [state transitions](#state-transitions-43ca3bffc0) · `state-transitions.md`
- [state transitions](#state-transitions-8889cffab4) · `state_transitions.md`
- [strict types implementation](#strict-types-implementation-ecddf17c6d) · `strict-types-implementation.md`
- [Implementazione di stricttypes nel Modulo UI](#strict-types-implementation-710e033c04) · `strict_types_implementation.md`
- [structure](#structure-762facfb81) · `structure.md`
- [studio card selector implementation](#studio-card-selector-implementation-caa85c8e7a) · `studio-card-selector-implementation.md`
- [studio card selector implementation](#studio-card-selector-implementation-69ac4d20e1) · `studio_card_selector_implementation.md`
- [Sostenibilità: responsabilità UI](#sustainability-and-funding-df458da2ac) · `sustainability-and-funding.md`
- [transclass rule](#transclass-rule-fe34221547) · `transclass_rule.md`
- [lang service provider](#lang-service-provider-261879e766) · `translations/lang-service-provider.md`
- [ui](#ui-e31a39032e) · `ui.md`
- [validation files multilingua](#validation-files-multilingua-aeb49cf179) · `validation-files-multilingua.md`
- [validation files multilingua](#validation-files-multilingua-74e41b7c8f) · `validation_files_multilingua.md`

<a id="packages-e143b3a947"></a>

## packages

Fonte `packages.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "packages"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "packages"
issues: []
discussions: []
status: draft
~~~

</details>

# Pacchetti del Modulo UI

## Pacchetti Utilizzati

### Core
- [laraxot/module_xot_fila5](../xot/docs/packages.md) - Modulo base per funzionalità comuni
- [filament/filament](https://filamentphp.com) - Admin panel e componenti UI
- [tailwindcss/tailwindcss](https://tailwindcss.com) - Framework CSS utility-first

### Componenti UI
- [filament/forms](https://filamentphp.com/docs/forms) - Form builder
- [filament/tables](https://filamentphp.com/docs/tables) - Tabelle avanzate
- [filament/notifications](https://filamentphp.com/docs/notifications) - Sistema notifiche

## Pacchetti di Riferimento

### Frontend
- [alpinejs/alpine](https://github.com/alpinejs/alpine) - JavaScript framework
- [livewire/livewire](https://laravel-livewire.com) - Full-stack framework
- [spatie/laravel-menu](https://github.com/spatie/laravel-menu) - Gestione menu

### Styling
- [tailwindcss/typography](https://github.com/tailwindlabs/tailwindcss-typography) - Typography
- [tailwindcss/forms](https://github.com/tailwindlabs/tailwindcss-forms) - Form styling
- [tailwindcss/aspect-ratio](https://github.com/tailwindlabs/tailwindcss-aspect-ratio) - Aspect ratio

## Pacchetti Potenziali

### Componenti Avanzati
- [filament/spatie-laravel-tags-plugin](https://github.com/filamentphp/spatie-laravel-tags-plugin) - Tags
- [filament/spatie-laravel-translatable-plugin](https://github.com/filamentphp/spatie-laravel-translatable-plugin) - Traduzioni
- [filament/spatie-laravel-media-library-plugin](https://github.com/filamentphp/spatie-laravel-media-library-plugin) - Media

### Performance
- [spatie/laravel-responsecache](https://github.com/spatie/laravel-responsecache) - Cache risposte
- [spatie/laravel-image-optimizer](https://github.com/spatie/laravel-image-optimizer) - Ottimizzazione immagini
- [spatie/laravel-sitemap](https://github.com/spatie/laravel-sitemap) - Sitemap

## Pacchetti da Non Utilizzare

### UI Framework
- [bootstrap/bootstrap](https://github.com/twbs/bootstrap) - Non compatibile con Tailwind
- [vuejs/vue](https://github.com/vuejs/vue) - Non necessario con Livewire

### Componenti
- [laravel/nova](https://nova.laravel.com) - Non compatibile con Filament
- [laravel-admin](https://github.com/z-song/laravel-admin) - Obsoleto

## Documentazione Collegata

- [Componenti](packages/components.md)
- [Styling](packages/styling.md)
- [Performance](packages/performance.md)
- [Accessibilità](packages/accessibility.md)
### Versione HEAD

## Collegamenti tra versioni di packages.md
* [packages.md](../../../gdpr/docs/packages.md)
* [packages.md](../../../notify/docs/packages.md)
* [packages.md](../../../xot/docs/packages.md)
* [packages.md](../../../user/docs/packages.md)
* [packages.md](../../../ui/docs/packages.md)
* [packages.md](../../../lang/docs/packages.md)
* [packages.md](../../../job/docs/packages.md)
* [packages.md](../../../media/docs/packages.md)
* [packages.md](../../../tenant/docs/packages.md)

### Versione Incoming

---


<a id="paths-and-assets-5bc28a1d59"></a>

## paths and assets

Fonte `paths-and-assets.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "paths and assets"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "paths and assets"
issues: []
discussions: []
status: draft
~~~

</details>

# AVVISO IMPORTANTE ([DATE])

> **ATTENZIONE:** Tutti i componenti UI condivisi (come `logo.blade.php`) devono essere SEMPRE posizionati in `Modules/UI/resources/views/components/ui/` e MAI in `resources/views/components/`. Qualsiasi violazione di questa regola causa errori di rendering, override errati, problemi di modularità e manutenzione.
>
> **Errore riscontrato:** Il componente `logo.blade.php` era stato posizionato erroneamente in `resources/views/components/ui/` invece che in `Modules/UI/resources/views/components/ui/`.
>
> **Causa:** Dimenticanza della regola di modularità Laraxot: tutti i componenti Blade UI condivisi devono essere sempre nel modulo UI, mai nella root Laravel.
>
> **Soluzione:** Seguire SEMPRE la regola documentata qui sotto e aggiornata anche in README.md e nella root docs/links.md.

# Gestione dei Percorsi e degli Asset

## Collegamenti correlati
- [README modulo UI](/laravel/modules/ui/docs/readme.md)
- [Architettura Modulare](/laravel/modules/ui/docs/architecture.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Percorsi Corretti per gli Asset

### Struttura delle Directory

, è fondamentale rispettare la struttura corretta delle directory per gli asset pubblici:

```
/var/www/html/Quaeris/
├── laravel/                 # Applicazione Laravel (codice sorgente)
│   ├── Modules/             # Moduli dell'applicazione
│   ├── resources/           # Risorse non compilate
│   └── ...
└── public_html/             # Directory pubblica (web root)
    ├── images/              # Immagini pubbliche
    │   ├── avatars/         # Avatar utenti
    │   └── ...
    ├── css/                 # File CSS compilati
    ├── js/                  # File JavaScript compilati
    └── ...
```

### Percorsi Corretti vs Percorsi Errati

| Tipo di Asset | ✅ Percorso Corretto | ❌ Percorso Errato |
|---------------|---------------------|-------------------|
| Immagini | `/var/www/html/Quaeris/public_html/images/` | `/var/www/html/Quaeris/laravel/public/images/` |
| CSS | `/var/www/html/Quaeris/public_html/css/` | `/var/www/html/Quaeris/laravel/public/css/` |
| JavaScript | `/var/www/html/Quaeris/public_html/js/` | `/var/www/html/Quaeris/laravel/public/js/` |
| SVG | `/var/www/html/Quaeris/public_html/images/` | `/var/www/html/Quaeris/laravel/public/images/` |

## Utilizzo degli Asset nei Componenti Blade

### Helper `asset()`

Quando si fa riferimento agli asset nei componenti Blade, utilizzare sempre l'helper `asset()` che punta automaticamente alla directory pubblica corretta:

```php
<img src="{{ asset('images/avatars/default-1.svg') }}" alt="Avatar">
```

### Gestione dei Fallback

Per garantire una buona esperienza utente, implementare sempre un fallback per le immagini che potrebbero non essere disponibili:

```php
<img
    src="{{ asset('images/avatars/default-' . $avatarNumber . '.svg') }}"
    alt="{{ $user->name ?? 'User' }}"
    onerror="this.src='{{ asset('images/default-avatar.svg') }}'"
/>
```

## Componenti SVG

### SVG come Componenti Blade

Gli SVG utilizzati come icone o componenti UI dovrebbero essere implementati come componenti Blade in:

```
/var/www/html/Quaeris/laravel/Themes/One/resources/views/components/ui/
```

### SVG come Asset Pubblici

Gli SVG utilizzati come immagini (avatar, loghi, ecc.) dovrebbero essere posizionati in:

```
/var/www/html/Quaeris/public_html/images/
```

## Gestione dei Componenti UI

### Componente Avatar

Il componente avatar è implementato in:

```
/var/www/html/Quaeris/laravel/Themes/One/resources/views/components/ui/avatar.blade.php
```

E utilizza gli avatar SVG dalla directory pubblica:

```
/var/www/html/Quaeris/public_html/images/avatars/
```

### Componente Icon

Il componente icon è implementato in:

```
/var/www/html/Quaeris/laravel/Themes/One/resources/views/components/ui/icon.blade.php
```

E include le definizioni SVG direttamente nel componente.

## Regola sui Componenti Blade UI

> **IMPORTANTE:** Tutti i componenti Blade UI condivisi (es. logo, button, badge, ecc.) devono essere posizionati esclusivamente in:
>
> `/var/www/html/ptvx/laravel/Modules/UI/resources/views/components/ui/`
>
> **MAI** in `resources/views/components/ui/` della root Laravel.

### Motivazione
- Garantisce la modularità e la possibilità di override a livello di modulo
- Evita conflitti e duplicazioni tra moduli e root
- Permette una gestione centralizzata e documentata dei componenti UI
- Segue la filosofia Laraxot di separazione delle responsabilità

### Esempio di errore e correzione

**❌ Errato:**
```
/var/www/html/ptvx/laravel/resources/views/components/ui/logo.blade.php
```
**✅ Corretto:**
```
/var/www/html/ptvx/laravel/Modules/UI/resources/views/components/ui/logo.blade.php
```

## Best Practices

1. **MAI utilizzare percorsi assoluti hardcoded** nei componenti Blade
2. **SEMPRE utilizzare l'helper `asset()`** per riferirsi agli asset pubblici
3. **Implementare fallback** per le immagini che potrebbero non essere disponibili
4. **Verificare l'esistenza delle directory** prima di salvare nuovi asset
5. **Seguire le convenzioni di naming** per mantenere la coerenza
6. **Documentare i percorsi corretti** per evitare confusione

## Errori Comuni

1. **Utilizzo del percorso Laravel public**: Utilizzare `/var/www/html/Quaeris/laravel/public/` invece di `/var/www/html/Quaeris/public_html/`
2. **Riferimenti diretti ai file**: Utilizzare percorsi assoluti invece dell'helper `asset()`
3. **Mancanza di fallback**: Non fornire alternative quando un'immagine non è disponibile
4. **Inconsistenza nei nomi dei file**: Utilizzare convenzioni di naming diverse per file simili


<a id="paths-and-assets-ed1c3202e1"></a>

## AVVISO IMPORTANTE (2025-05-13)

Fonte `paths_and_assets.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "AVVISO IMPORTANTE (2025-05-13)"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "avviso importante (2025-05-13) ui"
~~~

</details>

# AVVISO IMPORTANTE (2025-05-13)

> **ATTENZIONE:** Tutti i componenti UI condivisi (come `logo.blade.php`) devono essere SEMPRE posizionati in `Modules/UI/resources/views/components/ui/` e MAI in `resources/views/components/`. Qualsiasi violazione di questa regola causa errori di rendering, override errati, problemi di modularità e manutenzione.
>
> **Errore riscontrato:** Il componente `logo.blade.php` era stato posizionato erroneamente in `resources/views/components/ui/` invece che in `Modules/UI/resources/views/components/ui/`.
>
> **Causa:** Dimenticanza della regola di modularità Laraxot: tutti i componenti Blade UI condivisi devono essere sempre nel modulo UI, mai nella root Laravel.
>
> **Soluzione:** Seguire SEMPRE la regola documentata qui sotto e aggiornata anche in README.md e nella root docs/links.md.

# Gestione dei Percorsi e degli Asset

## Collegamenti correlati
- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Architettura Modulare](/laravel/Modules/UI/docs/ARCHITECTURE.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Percorsi Corretti per gli Asset

### Struttura delle Directory

, è fondamentale rispettare la struttura corretta delle directory per gli asset pubblici:

```
/var/www/html/saluteora/
├── laravel/                 # Applicazione Laravel (codice sorgente)
│   ├── Modules/             # Moduli dell'applicazione
│   ├── resources/           # Risorse non compilate
│   └── ...
└── public_html/             # Directory pubblica (web root)
    ├── images/              # Immagini pubbliche
    │   ├── avatars/         # Avatar utenti
    │   └── ...
    ├── css/                 # File CSS compilati
    ├── js/                  # File JavaScript compilati
    └── ...
```

### Percorsi Corretti vs Percorsi Errati

| Tipo di Asset | ✅ Percorso Corretto | ❌ Percorso Errato |
|---------------|---------------------|-------------------|
| Immagini | `/var/www/html/saluteora/public_html/images/` | `/var/www/html/saluteora/laravel/public/images/` |
| CSS | `/var/www/html/saluteora/public_html/css/` | `/var/www/html/saluteora/laravel/public/css/` |
| JavaScript | `/var/www/html/saluteora/public_html/js/` | `/var/www/html/saluteora/laravel/public/js/` |
| SVG | `/var/www/html/saluteora/public_html/images/` | `/var/www/html/saluteora/laravel/public/images/` |

## Utilizzo degli Asset nei Componenti Blade

### Helper `asset()`

Quando si fa riferimento agli asset nei componenti Blade, utilizzare sempre l'helper `asset()` che punta automaticamente alla directory pubblica corretta:

```php
<img src="{{ asset('images/avatars/default-1.svg') }}" alt="Avatar">
```

### Gestione dei Fallback

Per garantire una buona esperienza utente, implementare sempre un fallback per le immagini che potrebbero non essere disponibili:

```php
<img
    src="{{ asset('images/avatars/default-' . $avatarNumber . '.svg') }}"
    alt="{{ $user->name ?? 'User' }}"
    onerror="this.src='{{ asset('images/default-avatar.svg') }}'"
/>
```

## Componenti SVG

### SVG come Componenti Blade

Gli SVG utilizzati come icone o componenti UI dovrebbero essere implementati come componenti Blade in:

```
/var/www/html/saluteora/laravel/Themes/One/resources/views/components/ui/
```

### SVG come Asset Pubblici

Gli SVG utilizzati come immagini (avatar, loghi, ecc.) dovrebbero essere posizionati in:

```
/var/www/html/saluteora/public_html/images/
```

## Gestione dei Componenti UI

### Componente Avatar

Il componente avatar è implementato in:

```
/var/www/html/saluteora/laravel/Themes/One/resources/views/components/ui/avatar.blade.php
```

E utilizza gli avatar SVG dalla directory pubblica:

```
/var/www/html/saluteora/public_html/images/avatars/
```

### Componente Icon

Il componente icon è implementato in:

```
/var/www/html/saluteora/laravel/Themes/One/resources/views/components/ui/icon.blade.php
```

E include le definizioni SVG direttamente nel componente.

## Regola sui Componenti Blade UI

> **IMPORTANTE:** Tutti i componenti Blade UI condivisi (es. logo, button, badge, ecc.) devono essere posizionati esclusivamente in:
>
> `/var/www/html/ptvx/laravel/Modules/UI/resources/views/components/ui/`
>
> **MAI** in `resources/views/components/ui/` della root Laravel.

### Motivazione
- Garantisce la modularità e la possibilità di override a livello di modulo
- Evita conflitti e duplicazioni tra moduli e root
- Permette una gestione centralizzata e documentata dei componenti UI
- Segue la filosofia Laraxot di separazione delle responsabilità

### Esempio di errore e correzione

**❌ Errato:**
```
/var/www/html/ptvx/laravel/resources/views/components/ui/logo.blade.php
```
**✅ Corretto:**
```
/var/www/html/ptvx/laravel/Modules/UI/resources/views/components/ui/logo.blade.php
```

## Best Practices

1. **MAI utilizzare percorsi assoluti hardcoded** nei componenti Blade
2. **SEMPRE utilizzare l'helper `asset()`** per riferirsi agli asset pubblici
3. **Implementare fallback** per le immagini che potrebbero non essere disponibili
4. **Verificare l'esistenza delle directory** prima di salvare nuovi asset
5. **Seguire le convenzioni di naming** per mantenere la coerenza
6. **Documentare i percorsi corretti** per evitare confusione

## Errori Comuni

1. **Utilizzo del percorso Laravel public**: Utilizzare `/var/www/html/saluteora/laravel/public/` invece di `/var/www/html/saluteora/public_html/`
2. **Riferimenti diretti ai file**: Utilizzare percorsi assoluti invece dell'helper `asset()`
3. **Mancanza di fallback**: Non fornire alternative quando un'immagine non è disponibile
4. **Inconsistenza nei nomi dei file**: Utilizzare convenzioni di naming diverse per file simili


<a id="project-completion-gaps-864d728f9e"></a>

## Lacune di completamento: UI

Fonte `project-completion-gaps.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lacune di completamento: UI"
type: audit
status: open
created: 2026-10-28
updated: 2026-10-28
tags: [project-readiness, documentation, module]
qmd: "UI module lacune completamento progetto backlog documentazione qualità gate test integrazione"
related:
  - "../../Xot/docs/project-completion-readiness.md"
~~~

</details>

# Lacune di completamento: UI

## Esito

Questo censimento documentale non certifica il completamento funzionale del module.
Il completamento resta **non dimostrato** finché non sono chiusi e verificati i criteri
sotto elencati e le story aperte del modulo/tema in `docs/sprint-status.yaml`.

## Evidenza documentale rilevata

- Markdown sotto `docs/`: **444**.
- Story BMAD trovate (`*.story.md`): **22**; il conteggio non implica che siano
  concluse né che coprano tutti i requisiti.
- Frontmatter iniziale presente: **444/444**.
- README/purpose mancanti: Nessun README/purpose mancante nella verifica.
- Controllo frontmatter: Tutti i Markdown censiti iniziano con frontmatter; validità semantica completa non controllata per ciascun documento.

## Lavoro necessario per poter chiudere

1. Riconciliare i requisiti del module con le story BMAD: nessun requisito senza AC,
   owner, dipendenze e stato verificabile.
2. Chiudere le story non concluse nel relativo sprint status; non dedurre `done` dal
   solo fatto che il codice o una story esistano.
3. Verificare le boundary del modulo/tema con i consumatori, permessi, tenant, dati e
   contratti di integrazione applicabili; registrare le prove nella story owner.
4. Eseguire i gate applicabili (Pest, PHPStan per modulo e controlli di qualità) e
   riportare comando, esito e limiti ambientali. Nessuna verifica funzionale è stata
   eseguita da questo censimento documentale.
5. Aggiornare i documenti e gli indici QMD dopo ogni chiusura; i nomi `.md` restano
   kebab-case stabili, senza date o timestamp.

## Criterio di chiusura

Story e acceptance criteria pertinenti chiusi; regressioni assenti nei gate applicabili;
integrazioni reali documentate; documentazione e QMD aggiornati. Questo file va aggiornato
solo con evidenze nuove, non con supposizioni.

## Story BMAD non concluse nel corpus owner

Lettura read-only delle 22 story locali (`*.story.md`): 13 hanno uno stato diverso da done/completed/superseded/invalid o non hanno stato esplicito. I conteggi descrivono il frontmatter delle story, non sostituiscono `docs/sprint-status.yaml`.

| Stato | Numero |
|---|---:|
| `active` | 1 |
| `in-progress` | 1 |
| `in_progress` | 2 |
| `ready-for-dev` | 3 |
| `review` | 2 |
| `backlog` | 2 |
| `todo` | 1 |
| `done` | 8 |
| `partial` | 1 |
| `superseded` | 1 |

### Esempi prioritari da riconciliare

- `in_progress`: [`1.4-phpstan-ui-fixes.story.md`](raccolta-storie-e-requisiti-parte-a.md#1-4-phpstan-ui-fixes-story-56bf594f2b)
- `in_progress`: [`group-column-type-enum-getlabel-fix.story.md`](raccolta-storie-e-requisiti-parte-b.md#group-column-type-enum-getlabel-fix-story-ae98a0c6d7)
- `in-progress`: [`resolve-conflict-markers-ui.story.md`](../../stories/resolve-conflict-markers-ui.story.md)
- `active`: [`schema-org-reusable-components.story.md`](raccolta-storie-e-requisiti-parte-b.md#schema-org-reusable-components-story-fd8a742679)
- `ready-for-dev`: [`module-bmad-audit.story.md`](raccolta-storie-e-requisiti-parte-b.md#module-bmad-audit-story-8ee01854da)
- `ready-for-dev`: [`ui-filament-contract-and-livewire-retire.story.md`](raccolta-storie-e-requisiti-parte-d.md#ui-filament-contract-and-livewire-retire-story-50e0ceb728)
- `ready-for-dev`: [`ui-module-bmad-setup.story.md`](raccolta-storie-e-requisiti-parte-d.md#ui-module-bmad-setup-story-57ebaa11f3)
- `review`: [`app-header-guest-ux.story.md`](../../bmad/stories/app-header-guest-ux.story.md)

Prima di lavorare su questi elementi, verificare lo stato canonico nello sprint status, claim/lock e dipendenze. Una story senza `status` non va considerata automaticamente completata.


<a id="public-resources-management-a4ab72e23f"></a>

## public resources management

Fonte `public-resources-management.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "public resources management"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "public resources management"
issues: []
discussions: []
module: theme
topic: public-resources-management
canonical: ../../../Themes/docs/shared-components/public-resources-management.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/public-resources-management.md


<a id="public-resources-management-84524dd280"></a>

## Gestione delle Risorse Pubbliche

Fonte `public_resources_management.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Gestione delle Risorse Pubbliche"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "gestione delle risorse pubbliche ui"
~~~

</details>

# Gestione delle Risorse Pubbliche

## Indice
- [Panoramica](#panoramica)
- [Struttura delle Cartelle](#struttura-delle-cartelle)
- [Tipi di Risorse](#tipi-di-risorse)
- [Best Practices](#best-practices)
- [Esempi di Utilizzo](#esempi-di-utilizzo)

## Panoramica

Questo documento descrive la corretta gestione delle risorse pubbliche (immagini, CSS, JavaScript, ecc.) , con particolare attenzione alla struttura delle cartelle e alle best practices da seguire.

## Struttura delle Cartelle

La struttura corretta per le risorse pubbliche  è la seguente:

```
/var/www/html/saluteora/
├── public_html/           # Directory pubblica principale
│   ├── images/            # Immagini pubbliche
│   ├── css/               # File CSS
│   ├── js/                # File JavaScript
│   ├── fonts/             # Font
│   └── assets/            # Altre risorse statiche
└── laravel/               # Applicazione Laravel (NON contiene file pubblici)
```

> **IMPORTANTE**: MAI utilizzare `/var/www/html/saluteora/laravel/public/` per i file pubblici. Questa cartella non è accessibile via web nel setup di SaluteOra.

## Tipi di Risorse

### Immagini

Le immagini devono essere posizionate in `/var/www/html/saluteora/public_html/images/` e organizzate in sottocartelle per tipologia:

- `/images/avatars/` - Avatar utenti
- `/images/logos/` - Loghi
- `/images/icons/` - Icone
- `/images/backgrounds/` - Sfondi

### CSS e JavaScript

I file CSS e JavaScript compilati devono essere posizionati in:

- `/public_html/css/` - File CSS
- `/public_html/js/` - File JavaScript

### Font

I font devono essere posizionati in `/public_html/fonts/` e organizzati per famiglia.

## Best Practices

1. **Utilizzo nei Template Blade**

   ```blade
   <img src="{{ asset('images/default-avatar.svg') }}" alt="Avatar utente">
   ```

   > **Nota**: La funzione `asset()` punta automaticamente alla directory pubblica corretta.

2. **Generazione di URL per Risorse Pubbliche**

   ```php
   $avatarUrl = asset('images/default-avatar.svg');
   ```

3. **Risorse Localizzate**

   Per risorse che variano in base alla lingua, utilizzare la struttura:

   ```
   /public_html/images/localized/{locale}/image.svg
   ```

   E accedervi con:

   ```php
   $localizedImage = asset('images/localized/' . LaravelLocalization::getCurrentLocale() . '/image.svg');
   ```

4. **Versionamento delle Risorse**

   Per gestire la cache del browser, aggiungere un parametro di versione:

   ```php
   $cssWithVersion = asset('css/app.css') . '?v=' . config('app.version');
   ```

5. **SVG vs Raster**

   - Preferire SVG per icone, loghi e illustrazioni vettoriali
   - Utilizzare WebP o JPEG ottimizzati per fotografie
   - Fornire fallback per browser più vecchi

## Esempi di Utilizzo

### Avatar Utente

```blade
<img
    src="{{ $user->avatar ? asset('images/avatars/' . $user->avatar) : asset('images/default-avatar.svg') }}"
    alt="{{ $user->name }}"
    class="h-10 w-10 rounded-full"
>
```

### Logo nell'Header

```blade
<a href="{{ LaravelLocalization::getLocalizedURL(LaravelLocalization::getCurrentLocale(), route('home')) }}">
    <img
        src="{{ asset('images/logos/saluteora-logo.svg') }}"
        alt="SaluteOra"
        class="h-8"
    >
</a>
```

### CSS e JavaScript

```blade
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<script src="{{ asset('js/app.js') }}" defer></script>
```

## Conclusione

Seguendo queste linee guida per la gestione delle risorse pubbliche, si garantisce che tutte le risorse siano correttamente accessibili via web e organizzate in modo coerente, facilitando la manutenzione e l'evoluzione del progetto SaluteOra.


<a id="purpose-8379d77865"></a>

## UI: scopo del modulo

Fonte `purpose.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: scopo del modulo"
type: concept
status: active
updated: 2026-10-27
~~~

</details>

# UI: scopo del modulo

## Scopo

UI e' il vocabolario visivo condiviso: colonne, componenti di form, widget, layout di
tabella e blocchi che gli altri moduli usano come mattoni, senza riscriverli. Il README
lo descrive come "componenti UI riutilizzabili e design system ... senza logica di
dominio" (`laravel/Modules/UI/README.md`, frontespizio).

Evidenza dei mattoni: `app/Filament/Tables/Columns/` (colonne come `PersonColumn`,
`OrganizationColumn`), `app/Filament/Forms/Components/` (`EnumSelect`, `TreeField`,
`InlineDatePicker`), `app/Enums/TableLayoutEnum.php` e
`app/Filament/Actions/Table/TableLayoutToggleTableAction.php`.

Consumatori reali fuori da UI: Incentivi, IndennitaCondizioniLavoro, IndennitaResponsabilita,
Media, Performance, Progressioni, Ptv, User e Xot (conteggio con
`grep -rl 'Modules\\UI\\' laravel/Modules`).

## Come raggiungerlo meglio

1. **Dichiarare chi possiede i dati.** UI ha tre migrazioni
   (`database/migrations/2026_07_15_100000_create_categories_table.php`, `..._100001_create_collections_table.php`,
   `..._100002_create_field_options_table.php`) e modelli `Category`, `Collection`,
   `FieldOption` (`app/Models/Category.php:60`). Un "vocabolario visivo" che persiste
   dati contraddice il README. **Azione:** o spostare queste tabelle nel modulo che le
   usa, o scrivere l'eccezione nel README.

2. **Togliere la dipendenza da User.** `app/Actions/GetUserDataAction.php:10` importa
   `Modules\User\Models\Profile`. Un componente di UI non dovrebbe conoscere il profilo
   utente. **Azione:** passare i dati gia' pronti come parametro o DTO.

3. **Rendere esplicita la dipendenza da Cms.** `app/Actions/Block/ResolveLocalizedBlockDataAction.php:23`
   cita `Modules\Cms\Actions\...` come stringa, protetta da `class_exists` (riga 25).
   Il modulo Cms non esiste in `laravel/Modules`. Il codice funziona senza, ma la
   dipendenza e' invisibile. **Azione:** un contratto vuoto in UI, implementato da Cms
   quando esiste.

## Confini

Il modulo NON fa:

- logica di dominio (indennita', valutazione, progressioni, anagrafica): le colonne
  mostrano il dato, non decidono nulla;
- definizione di ruoli, permessi o tenant: quelli stanno in User e Tenant;
- gestione della lingua: i testi vengono da Lang.

Dipendenze verso Xot: UI estende `Modules\Xot\Providers\XotBaseServiceProvider`
(`app/Providers/UIServiceProvider.php:8`). Un centinaio di riferimenti a Xot sono
attesi, perche' Xot e' la base. Il vincolo "Xot non dipende da nessuno" resta
violato da Xot verso UI (vedi `Xot/docs/purpose.md`).


<a id="selectstatecolumn-confirmation-modal-8fb0100213"></a>

## selectstatecolumn confirmation modal

Fonte `selectstatecolumn-confirmation-modal.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "selectstatecolumn confirmation modal"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "selectstatecolumn confirmation modal"
issues: []
discussions: []
status: draft
~~~

</details>

# SelectStateColumn - Aggiunta Modal di Conferma

## Panoramica
Questo documento descrive l'implementazione di una modale di conferma con textarea per il componente `SelectStateColumn`. La modale richiederà all'utente di confermare la transizione di stato e fornire un messaggio opzionale.

## Requisiti
- Aggiungere una modale di conferma prima della transizione di stato
- Includere una textarea per inserire un messaggio
- Passare il messaggio al metodo `transitionTo`
- Mantenere la compatibilità con il funzionamento esistente

## Specifiche Tecniche

### Flusso Utente
1. L'utente seleziona un nuovo stato dal menu a discesa
2. Viene visualizzata una modale di conferma con una textarea
3. L'utente può inserire un messaggio opzionale
4. Alla conferma, viene eseguita la transizione con il messaggio
5. In caso di annullamento, la transizione viene interrotta

### Dati
- Il messaggio della textarea deve essere passato come secondo parametro a `transitionTo`
- La modale deve essere chiusa correttamente in entrambi i casi (conferma/annulla)
- Lo stato del form deve essere resettato dopo la chiusura

### Integrazione con Filament
- Utilizzare i componenti modale di Filament
- Implementare la logica di conferma nel metodo `beforeStateUpdated`
- Gestire lo stato della modale con Livewire

## Considerazioni sulla Sicurezza
- Validare l'input della textarea
- Implementare il rate limiting per evitare abusi
- Verificare i permessi dell'utente prima di consentire la transizione

## Documentazione Correlata
- [SelectStateColumn.md](raccolta-funzionalita-parte-c.md#selectstatecolumn-495595696d)
- [Filament Modals Documentation](https://filamentphp.com/docs/3.x/panels/modals)
- [State Management](./state-management.md)

## Note di Implementazione
- La modale dovrebbe essere disabilitabile tramite configurazione
- Considerare l'aggiunta di un hook per la validazione personalizzata
- Documentare il formato del messaggio atteso dalle transizioni

## Test
Verificare che:
1. La modale venga visualizzata correttamente
2. Il messaggio venga passato correttamente alla transizione
3. La modale si chiuda in entrambi gli scenari
4. Lo stato venga aggiornato correttamente nel database
5. Gli errori vengano gestiti in modo appropriato
# SelectStateColumn - Aggiunta Modal di Conferma

## Panoramica
Questo documento descrive l'implementazione di una modale di conferma con textarea per il componente `SelectStateColumn`. La modale richiederà all'utente di confermare la transizione di stato e fornire un messaggio opzionale.

## Requisiti
- Aggiungere una modale di conferma prima della transizione di stato
- Includere una textarea per inserire un messaggio
- Passare il messaggio al metodo `transitionTo`
- Mantenere la compatibilità con il funzionamento esistente

## Specifiche Tecniche

### Flusso Utente
1. L'utente seleziona un nuovo stato dal menu a discesa
2. Viene visualizzata una modale di conferma con una textarea
3. L'utente può inserire un messaggio opzionale
4. Alla conferma, viene eseguita la transizione con il messaggio
5. In caso di annullamento, la transizione viene interrotta

### Dati
- Il messaggio della textarea deve essere passato come secondo parametro a `transitionTo`
- La modale deve essere chiusa correttamente in entrambi i casi (conferma/annulla)
- Lo stato del form deve essere resettato dopo la chiusura

### Integrazione con Filament
- Utilizzare i componenti modale di Filament
- Implementare la logica di conferma nel metodo `beforeStateUpdated`
- Gestire lo stato della modale con Livewire

## Considerazioni sulla Sicurezza
- Validare l'input della textarea
- Implementare il rate limiting per evitare abusi
- Verificare i permessi dell'utente prima di consentire la transizione

## Documentazione Correlata
- [SelectStateColumn.md](raccolta-funzionalita-parte-c.md#selectstatecolumn-495595696d)
- [Filament Modals Documentation](https://filamentphp.com/project_docs/3.x/panels/modals)
- [Filament Modals Documentation](https://filamentphp.com/project_docs/3.x/panels/modals)
- [Filament Modals Documentation](https://filamentphp.com/project_docs/3.x/panels/modals)
- [State Management](./state-management.md)

## Note di Implementazione
- La modale dovrebbe essere disabilitabile tramite configurazione
- Considerare l'aggiunta di un hook per la validazione personalizzata
- Documentare il formato del messaggio atteso dalle transizioni

## Test
Verificare che:
1. La modale venga visualizzata correttamente
2. Il messaggio venga passato correttamente alla transizione
3. La modale si chiuda in entrambi gli scenari
4. Lo stato venga aggiornato correttamente nel database
5. Gli errori vengano gestiti in modo appropriato


<a id="selectstatecolumn-495595696d"></a>

## selectstatecolumn

Fonte `selectstatecolumn.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "selectstatecolumn"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "selectstatecolumn"
issues: []
discussions: []
status: draft
~~~

</details>

# Analisi SelectStateColumn

## Problemi Identificati

### 1. Gestione Stati Null
- Il codice non gestisce correttamente il caso in cui lo stato è null
- Non c'è validazione del risultato di `getDefaultStateFor()`
- Il fallback a `getStatesFor()` potrebbe non essere appropriato

### 2. Gestione Eccezioni
- Il blocco try-catch è troppo generico
- Non viene registrato l'errore per il debugging
- Il fallback a `getStatesFor()` potrebbe non essere appropriato

### 3. Problemi di Tipizzazione
- Non c'è controllo del tipo di `$state`
- L'accesso a `$state::$name` potrebbe fallire se `$state` non è un oggetto valido
- Mancano controlli di tipo per i parametri delle funzioni

### 4. Problemi di Array
- Non c'è controllo se gli array hanno la stessa lunghezza per `array_combine`
- Potrebbe generare warning se gli array sono vuoti
- Non viene validato il risultato di `transitionableStates()`

### 5. Problemi di Transizione
- Non c'è validazione dell'oggetto stato prima della transizione
- Non viene verificata l'esistenza del metodo `transitionTo`
- Mancano controlli di sicurezza per la transizione di stato

## Raccomandazioni

1. **Migliorare la Gestione degli Stati Null**
   - Aggiungere controlli espliciti per `$state === null`
   - Validare il risultato di `getDefaultStateFor()`
   - Implementare un fallback più robusto

2. **Migliorare la Gestione delle Eccezioni**
   - Aggiungere logging dettagliato degli errori
   - Gestire separatamente gli errori per il fallback
   - Tracciare lo stack trace per il debugging

3. **Aggiungere Controlli di Tipo**
   - Verificare che `$state` sia un oggetto valido
   - Controllare l'esistenza del metodo `transitionableStates()`
   - Aggiungere type hints per i parametri delle funzioni

4. **Migliorare la Gestione degli Array**
   - Controllare che gli array non siano vuoti prima di `array_combine`
   - Validare il risultato di `transitionableStates()`
   - Gestire appropriatamente i casi di fallimento

5. **Migliorare la Transizione di Stato**
   - Validare l'oggetto stato prima della transizione
   - Verificare l'esistenza del metodo `transitionTo`
   - Aggiungere controlli di sicurezza

## Esempio di Implementazione Corretta

```php
// Esempio di come dovrebbe essere implementato
protected function setUp(): void
{
    parent::setUp();

    $this->options(function (Model $record, $state): array {
        $name = $this->getName();

        try {
            if ($state === null) {
                $defaultStates = $record->getDefaultStateFor($name);
                if (empty($defaultStates)) {
                    Log::warning("Nessuno stato predefinito trovato per {$name}");
                    return [];
                }
                $states = Arr::wrap($defaultStates);
            } else {
                if (!is_object($state) || !method_exists($state, 'transitionableStates')) {
                    Log::error("Stato non valido per {$name}", ['state' => $state]);
                    return [];
                }

                $states = $state->transitionableStates();
                if (!empty($state::$name)) {
                    $states = [$state::$name, ...$states];
                }
            }

            if (empty($states)) {
                Log::warning("Nessuno stato disponibile per {$name}");
                return [];
            }

            return array_combine($states, $states);

        } catch (Exception $e) {
            Log::error("Errore nel recupero degli stati per {$name}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            try {
                $fallbackStates = $record->getStatesFor($name)->toArray();
                return !empty($fallbackStates) ? array_combine($fallbackStates, $fallbackStates) : [];
            } catch (Exception $e) {
                Log::error("Errore nel fallback degli stati per {$name}", [
                    'error' => $e->getMessage()
                ]);
                return [];
            }
        }
    });

    $this->beforeStateUpdated(function (Model $record, $state) {
        try {
            if (!is_object($record->state) || !method_exists($record->state, 'transitionTo')) {
                throw new Exception("Metodo transitionTo non disponibile");
            }
            $record->state->transitionTo($state);
        } catch (Exception $e) {
            Log::error("Errore nella transizione di stato", [
                'error' => $e->getMessage(),
                'state' => $state
            ]);
            throw $e;
        }
    });
}
```

## Note Aggiuntive

- Implementare un sistema di logging appropriato per tracciare gli errori
- Aggiungere test unitari per verificare il comportamento in vari scenari
- Documentare chiaramente i requisiti e le dipendenze
- Considerare l'aggiunta di un sistema di cache per migliorare le performance
- Implementare un meccanismo di fallback più robusto per gli stati non validi


<a id="selectstatecolumn-confirmation-modal-7dc34ff3cf"></a>

## selectstatecolumn confirmation modal

Fonte `selectstatecolumn_confirmation_modal.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "selectstatecolumn confirmation modal"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "selectstatecolumn confirmation modal"
issues: []
discussions: []
module: theme
topic: selectstatecolumn_confirmation_modal
canonical: ../../../Themes/docs/shared-components/selectstatecolumn-confirmation-modal-1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/selectstatecolumn-confirmation-modal-1.md


<a id="readme-5aa908a6af"></a>

## Standard UI

Fonte `standards/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Standard UI"
qmd: "ui standards readme md"
type: note
tags: [documentation]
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
namespace Modules\UI\app\View\Components;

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
## Collegamenti tra versioni di README.md
* [README.md](bashscripts/docs/readme.md)
* [README.md](bashscripts/docs/it/readme.md)
* [README.md](docs/laravel-app/phpstan/readme.md)
* [README.md](docs/laravel-app/readme.md)
* [README.md](docs/moduli/struttura/readme.md)
* [README.md](docs/moduli/readme.md)
* [README.md](docs/moduli/manutenzione/readme.md)
* [README.md](docs/moduli/core/readme.md)
* [README.md](docs/moduli/installati/readme.md)
* [README.md](docs/moduli/comandi/readme.md)
* [README.md](docs/phpstan/readme.md)
* [README.md](docs/readme.md)
* [README.md](docs/module-links/readme.md)
* [README.md](docs/troubleshooting/git-conflicts/readme.md)
* [README.md](docs/tecnico/laraxot/readme.md)
* [README.md](docs/modules/readme.md)
* [README.md](docs/conventions/readme.md)
* [README.md](docs/amministrazione/backup/readme.md)
* [README.md](docs/amministrazione/monitoraggio/readme.md)
* [README.md](docs/amministrazione/deployment/readme.md)
* [README.md](docs/translations/readme.md)
* [README.md](docs/roadmap/readme.md)
* [README.md](docs/ide/cursor/readme.md)
* [README.md](docs/implementazione/api/readme.md)
* [README.md](docs/implementazione/testing/readme.md)
* [README.md](docs/implementazione/pazienti/readme.md)
* [README.md](docs/implementazione/ui/readme.md)
* [README.md](docs/implementazione/dental/readme.md)
* [README.md](docs/implementazione/core/readme.md)
* [README.md](docs/implementazione/reporting/readme.md)
* [README.md](docs/implementazione/isee/readme.md)
* [README.md](docs/it/readme.md)
* [README.md](laravel/vendor/mockery/mockery/docs/readme.md)
* [README.md](../../../chart/docs/readme.md)
* [README.md](../../../reporting/docs/readme.md)
* [README.md](../../../gdpr/docs/phpstan/readme.md)
* [README.md](../../../gdpr/docs/readme.md)
* [README.md](../../../notify/docs/phpstan/readme.md)
* [README.md](../../../notify/docs/readme.md)
* [README.md](../../../xot/docs/filament/readme.md)
* [README.md](../../../xot/docs/phpstan/readme.md)
* [README.md](../../../xot/docs/exceptions/readme.md)
* [README.md](../../../xot/docs/readme.md)
* [README.md](../../../xot/docs/standards/readme.md)
* [README.md](../../../xot/docs/conventions/readme.md)
* [README.md](../../../xot/docs/development/readme.md)
* [README.md](../../../dental/docs/readme.md)
* [README.md](../../../user/docs/phpstan/readme.md)
* [README.md](../../../user/docs/readme.md)
* [README.md](../../../user/docs/readme.md)
* [README.md](../../../ui/docs/phpstan/readme.md)
* [README.md](../../../ui/docs/readme.md)
* [README.md](../../../ui/docs/standards/readme.md)
* [README.md](../../../ui/docs/themes/readme.md)
* [README.md](../../../ui/docs/components/readme.md)
* [README.md](../../../lang/docs/phpstan/readme.md)
* [README.md](../../../lang/docs/readme.md)
* [README.md](../../../job/docs/phpstan/readme.md)
* [README.md](../../../job/docs/readme.md)
* [README.md](../../../media/docs/phpstan/readme.md)
* [README.md](../../../media/docs/readme.md)
* [README.md](../../../tenant/docs/phpstan/readme.md)
* [README.md](../../../tenant/docs/readme.md)
* [README.md](../../../activity/docs/phpstan/readme.md)
* [README.md](../../../activity/docs/readme.md)
* [README.md](../../../patient/docs/readme.md)
* [README.md](../../../patient/docs/standards/readme.md)
* [README.md](../../../patient/docs/value-objects/readme.md)
* [README.md](../../../cms/docs/blocks/readme.md)
* [README.md](../../../cms/docs/readme.md)
* [README.md](../../../cms/docs/standards/readme.md)
* [README.md](../../../cms/docs/content/readme.md)
* [README.md](../../../cms/docs/frontoffice/readme.md)
* [README.md](../../../cms/docs/components/readme.md)
* [README.md](../../../../themes/two/docs/readme.md)
* [README.md](../../../../themes/one/docs/readme.md)

* [README.md](bashscripts/docs/README.md)
* [README.md](bashscripts/docs/it/README.md)
* [README.md](docs/laravel-app/phpstan/README.md)
* [README.md](docs/laravel-app/README.md)
* [README.md](docs/moduli/struttura/README.md)
* [README.md](docs/moduli/README.md)
* [README.md](docs/moduli/manutenzione/README.md)
* [README.md](docs/moduli/core/README.md)
* [README.md](docs/moduli/installati/README.md)
* [README.md](docs/moduli/comandi/README.md)
* [README.md](docs/phpstan/README.md)
* [README.md](docs/README.md)
* [README.md](docs/module-links/README.md)
* [README.md](docs/troubleshooting/git-conflicts/README.md)
* [README.md](docs/tecnico/laraxot/README.md)
* [README.md](docs/modules/README.md)
* [README.md](docs/conventions/README.md)
* [README.md](docs/amministrazione/backup/README.md)
* [README.md](docs/amministrazione/monitoraggio/README.md)
* [README.md](docs/amministrazione/deployment/README.md)
* [README.md](docs/translations/README.md)
* [README.md](docs/roadmap/README.md)
* [README.md](docs/ide/cursor/README.md)
* [README.md](docs/implementazione/api/README.md)
* [README.md](docs/implementazione/testing/README.md)
* [README.md](docs/implementazione/pazienti/README.md)
* [README.md](docs/implementazione/ui/README.md)
* [README.md](docs/implementazione/dental/README.md)
* [README.md](docs/implementazione/core/README.md)
* [README.md](docs/implementazione/reporting/README.md)
* [README.md](docs/implementazione/isee/README.md)
* [README.md](docs/it/README.md)
* [README.md](laravel/vendor/mockery/mockery/docs/README.md)
* [README.md](../../../../Chart/docs/README.md)
* [README.md](../../../reporting/docs/README.md)
* [README.md](../../../gdpr/docs/phpstan/README.md)
* [README.md](../../../../Gdpr/docs/README.md)
* [README.md](../../../notify/docs/phpstan/README.md)
* [README.md](../../../notify/docs/README.md)
* [README.md](../../../xot/docs/filament/README.md)
* [README.md](../../../xot/docs/phpstan/README.md)
* [README.md](../../../xot/docs/exceptions/README.md)
* [README.md](../../../../Xot/docs/README.md)
* [README.md](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#readme-c3185c252e)
* [README.md](../../../xot/docs/conventions/README.md)
* [README.md](../../../xot/docs/development/README.md)
* [README.md](../../../dental/docs/README.md)
* [README.md](../../../user/docs/phpstan/README.md)
* [README.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#readme-5a831ea67c)
* [README.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#readme-5a831ea67c)
* [README.md](../../../ui/docs/phpstan/README.md)
* [README.md](../../README.md)
* [README.md](raccolta-funzionalita-parte-c.md#readme-5aa908a6af)
* [README.md](../../../ui/docs/themes/README.md)
* [README.md](../../../ui/docs/components/README.md)
* [README.md](../../../lang/docs/phpstan/README.md)
* [README.md](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-d.md#readme-5a831ea67c)
* [README.md](../../../job/docs/phpstan/README.md)
* [README.md](../../../../Job/docs/README.md)
* [README.md](../../../media/docs/phpstan/README.md)
* [README.md](../../../media/docs/README.md)
* [README.md](../../../tenant/docs/phpstan/README.md)
* [README.md](../../../../Tenant/docs/README.md)
* [README.md](../../../activity/docs/phpstan/README.md)
* [README.md](../../../activity/docs/README.md)
* [README.md](../../../patient/docs/README.md)
* [README.md](../../../patient/docs/standards/README.md)
* [README.md](../../../patient/docs/value-objects/README.md)
* [README.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita.md#readme-6d9504a376)
* [README.md](../../../../Cms/docs/README.md)
* [README.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-f.md#readme-5aa908a6af)
* [README.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-a.md#readme-81696727e7)
* [README.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#readme-036d95de51)
* [README.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia.md#readme-84e458b4ef)
* [README.md](../../../../themes/two/docs/README.md)
* [README.md](../../../../themes/one/docs/README.md)


<a id="accessibility-6ebca0e8e4"></a>

## accessibility

Fonte `standards/accessibility.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "accessibility"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "accessibility"
issues: []
discussions: []
status: draft
~~~

</details>

# Standard di Accessibilità

## 🎯 WCAG 2.1

### Livello A
- [ ] 1.1.1 Contenuti non testuali
- [ ] 1.2.1 Solo audio e solo video preregistrati
- [ ] 1.2.2 Sottotitoli per video preregistrati
- [ ] 1.3.1 Informazioni e relazioni
- [ ] 1.3.2 Sequenza significativa
- [ ] 1.3.3 Caratteristiche sensoriali
- [ ] 1.4.1 Uso del colore
- [ ] 1.4.2 Controllo audio
- [ ] 2.1.1 Tastiera
- [ ] 2.1.2 Nessuna trappola per la tastiera
- [ ] 2.2.1 Timing regolabile
- [ ] 2.2.2 Pausa, ferma, nascondi
- [ ] 2.3.1 Tre lampeggi o soglia inferiore
- [ ] 2.4.1 Evitare blocchi
- [ ] 2.4.2 Titoli di pagina
- [ ] 2.4.3 Ordine focus
- [ ] 2.4.4 Scopo del link
- [ ] 3.1.1 Lingua della pagina
- [ ] 3.2.1 Al focus
- [ ] 3.2.2 All'input
- [ ] 3.3.1 Identificazione errore
- [ ] 3.3.2 Etichette o istruzioni
- [ ] 4.1.1 Parsing
- [ ] 4.1.2 Nome, ruolo, valore

### Livello AA
- [ ] 1.2.4 Sottotitoli per video live
- [ ] 1.2.5 Descrizione audio per video preregistrati
- [ ] 1.4.3 Contrasto minimo
- [ ] 1.4.4 Ridimensionamento testo
- [ ] 1.4.5 Immagini di testo
- [ ] 2.4.5 Percorsi multipli
- [ ] 2.4.6 Intestazioni ed etichette
- [ ] 2.4.7 Focus visibile
- [ ] 3.1.2 Lingua parti
- [ ] 3.2.3 Navigazione coerente
- [ ] 3.2.4 Identificazione coerente
- [ ] 3.3.3 Suggerimenti per errori
- [ ] 3.3.4 Prevenzione errori

## 🛠️ Strumenti

### Validatori
- [WAVE](https://wave.webaim.org/)
- [aXe](https://www.deque.com/axe/)
- [Lighthouse](https://developers.google.com/web/tools/lighthouse)

### Screen Reader
- [NVDA](https://www.nvaccess.org/)
- [JAWS](https://www.freedomscientific.com/products/software/jaws/)
- [VoiceOver](https://www.apple.com/accessibility/mac/vision/)

## 📝 Checklist

### HTML
```html
<!-- Struttura semantica -->
<header>
  <nav aria-label="Navigazione principale">
    <ul>
      <li><a href="/">Home</a></li>
    </ul>
  </nav>
</header>

<main>
  <h1>Titolo principale</h1>

  <section aria-labelledby="section-title">
    <h2 id="section-title">Titolo sezione</h2>
    <p>Contenuto</p>
  </section>
</main>

<footer>
  <p>Copyright © 2024</p>
</footer>
```

### Form
```html
<form>
  <div class="form-group">
    <label for="email">Email</label>
    <input
      type="email"
      id="email"
      name="email"
      required
      aria-required="true"
      aria-describedby="email-help"
    >
    <small id="email-help">Inserisci la tua email</small>
  </div>

  <button type="submit">Invia</button>
</form>
```

### Immagini
```html
<img
  src="logo.png"
  alt="Logo dell'azienda"
  width="200"
  height="100"
>
```

## Tecniche W3C di riferimento

Per implementazioni dettagliate (label, focus, link, contrasto, autocomplete, aria-label, reflow):

- [H44](https://www.w3.org/WAI/WCAG21/Techniques/html/H44) – Label associati ai form controls
- [F78](https://www.w3.org/WAI/WCAG21/Techniques/failures/F78) / [G195](https://www.w3.org/WAI/WCAG21/Techniques/general/G195) – Focus visibile
- [H30](https://www.w3.org/WAI/WCAG21/Techniques/html/H30) – Scopo del link
- [C8](https://www.w3.org/WAI/WCAG21/Techniques/css/C8) – Letter-spacing
- [C38](https://www.w3.org/WAI/WCAG21/Techniques/css/C38) – Reflow (label/input)
- [G18](https://www.w3.org/WAI/WCAG21/Techniques/general/G18) – Contrasto 4.5:1
- [H98](https://www.w3.org/WAI/WCAG21/Techniques/html/H98) – Autocomplete
- [ARIA6](https://www.w3.org/WAI/WCAG21/Techniques/aria/ARIA6) – aria-label

Piano di risoluzione per il tema Two: `laravel/Themes/Two/docs/wcag-techniques-resolution.md`.

## 🔗 Collegamenti
- [Performance](raccolta-interfaccia-parte-e.md#performance-bd547b8812)
- [UI Standards](./ui-standards.md)
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)


<a id="state-transitions-43ca3bffc0"></a>

## state transitions

Fonte `state-transitions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "state transitions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "state transitions"
issues: []
discussions: []
status: draft
~~~

</details>

# State Transitions Guide

## Overview
This document outlines the standards and patterns for implementing state transitions in the application.

## Transition Class Structure

### Required Structure
```php
class ExampleTransition extends Transition
{
    public function __construct(
        public Model $model,
        public ?string $message = ''
    ) {}

    public function handle(): Model
    {
        // Transition logic here
        return $this->model;
    }
}
```

### Key Points
- Always extend `Spatie\ModelStates\Transition`
- Constructor must accept the model as first parameter
- Optional message parameter with empty string as default
- `handle()` must return the updated model

## Implementation Notes

### Required Parameters
1. `$model`: The model instance being transitioned
2. `$message`: Optional message for the transition (default: empty string)

### File Naming
- Use `PascalCase` for transition class names
- Suffix with `Transition` (e.g., `ActiveToSuspendedTransition`)
- Place in `app/States/{ModelName}/Transitions/`

### Best Practices
- Keep transition logic simple and focused
- Use type hints for all parameters
- Document complex transitions with PHPDoc blocks
- Always provide default values for optional parameters

## Related Documentation
- [State Management](./state-management.md)
- [SelectStateColumn Documentation](./select-state-column.md)
# State Transitions Guide

## Overview
This document outlines the standards and patterns for implementing state transitions in the application.

## Transition Class Structure

### Required Structure
```php
class ExampleTransition extends Transition
{
    public function __construct(
        public Model $model,
        public ?string $message = ''
    ) {}

    public function handle(): Model
    {
        // Transition logic here
        return $this->model;
    }
}
```

### Key Points
- Always extend `Spatie\ModelStates\Transition`
- Constructor must accept the model as first parameter
- Optional message parameter with empty string as default
- `handle()` must return the updated model

## Implementation Notes

### Required Parameters
1. `$model`: The model instance being transitioned
2. `$message`: Optional message for the transition (default: empty string)

### File Naming
- Use `PascalCase` for transition class names
- Suffix with `Transition` (e.g., `ActiveToSuspendedTransition`)
- Place in `app/States/{ModelName}/Transitions/`

### Best Practices
- Keep transition logic simple and focused
- Use type hints for all parameters
- Document complex transitions with PHPDoc blocks
- Always provide default values for optional parameters

## Related Documentation
- [State Management](./state-management.md)
- [SelectStateColumn Documentation](./select-state-column.md)


<a id="state-transitions-8889cffab4"></a>

## state transitions

Fonte `state_transitions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "state transitions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "state transitions"
issues: []
discussions: []
status: draft
~~~

</details>

# State Transitions Guide

## Overview
This document outlines the standards and patterns for implementing state transitions in the application.

## Transition Class Structure

### Required Structure
```php
class ExampleTransition extends Transition
{
    public function __construct(
        public Model $model,
        public ?string $message = ''
    ) {}

    public function handle(): Model
    {
        // Transition logic here
        return $this->model;
    }
}
```

### Key Points
- Always extend `Spatie\ModelStates\Transition`
- Constructor must accept the model as first parameter
- Optional message parameter with empty string as default
- `handle()` must return the updated model

## Implementation Notes

### Required Parameters
1. `$model`: The model instance being transitioned
2. `$message`: Optional message for the transition (default: empty string)

### File Naming
- Use `PascalCase` for transition class names
- Suffix with `Transition` (e.g., `ActiveToSuspendedTransition`)
- Place in `app/States/{ModelName}/Transitions/`

### Best Practices
- Keep transition logic simple and focused
- Use type hints for all parameters
- Document complex transitions with PHPDoc blocks
- Always provide default values for optional parameters

## Related Documentation
- [State Management](./state-management.md)
- [SelectStateColumn Documentation](./select-state-column.md)


<a id="strict-types-implementation-ecddf17c6d"></a>

## strict types implementation

Fonte `strict-types-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "strict types implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "strict types implementation"
issues: []
discussions: []
status: draft
~~~

</details>

# Implementazione di strict_types nel Modulo UI

## Importanza di declare(strict_types=1)

L'utilizzo di `declare(strict_types=1)` è **obbligatorio** in tutti i file PHP del modulo UI che contengono logica di business, in conformità con le [regole generali del progetto](../../xot/docs/php-strict-types.md) e per garantire la compatibilità con PHPStan livello 10.

### Vantaggi per il Modulo UI

1. **Sicurezza dei tipi nei componenti UI**: Garantisce che i dati passati ai componenti UI siano del tipo corretto, prevenendo errori di rendering.
2. **Prevenzione di errori nei Service Provider**: Assicura che i metodi di registrazione dei componenti ricevano e restituiscano i tipi corretti.
3. **Compatibilità con PHPStan livello 10**: Requisito fondamentale per superare l'analisi statica al livello più alto.
4. **Coerenza con l'architettura modulare**: Mantiene la coerenza con gli altri moduli del sistema.

## Implementazione Corretta

```php
<?php

declare(strict_types=1);

namespace Modules\UI\YourNamespace;

// Resto del codice
```

## File che Richiedono strict_types nel Modulo UI

- **Providers**: Tutti i Service Provider (`UIServiceProvider.php`, ecc.)
- **Components**: Tutti i componenti Blade personalizzati
- **Helpers**: Funzioni helper specifiche per UI
- **Traits**: Traits utilizzati dai componenti UI
- **Interfaces**: Interfacce per componenti e servizi UI

## Errori Comuni da Evitare

1. **Omissione della dichiarazione**: Non includere `declare(strict_types=1)` nei file PHP
2. **Posizionamento errato**: Inserire la dichiarazione dopo il namespace o altri elementi
3. **Inconsistenza**: Applicare la dichiarazione solo in alcuni file del modulo

## Processo di Verifica

Per verificare che tutti i file PHP del modulo UI abbiano la dichiarazione `strict_types`:

```bash
find Modules/UI -name "*.php" -type f -not -path "*/vendor/*" -exec grep -L "declare(strict_types=1)" {} \;
```

## Risoluzione dei Conflitti Git

Durante la risoluzione dei conflitti Git, è fondamentale assicurarsi che la dichiarazione `declare(strict_types=1)` sia sempre presente e posizionata correttamente nei file PHP, subito dopo il tag di apertura PHP e prima di qualsiasi altro elemento.

## Collegamenti

- [Regole Generali per strict_types](../../xot/docs/php-strict-types.md)
- [Linee Guida PHPStan Livello 10](../../xot/docs/phpstan/level10_linee_guida.md)
- [Conflitti Merge Risolti](./conflitti_merge_risolti.md)
- [README del Modulo UI](./readme.md)


<a id="strict-types-implementation-710e033c04"></a>

## Implementazione di stricttypes nel Modulo UI

Fonte `strict_types_implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione di stricttypes nel Modulo UI"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "implementazione di strict_types nel modulo ui ui"
~~~

</details>

# Implementazione di strict_types nel Modulo UI

## Importanza di declare(strict_types=1)

L'utilizzo di `declare(strict_types=1)` è **obbligatorio** in tutti i file PHP del modulo UI che contengono logica di business, in conformità con le [regole generali del progetto](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#php-strict-types-bc759710df) e per garantire la compatibilità con PHPStan livello 10.

### Vantaggi per il Modulo UI

1. **Sicurezza dei tipi nei componenti UI**: Garantisce che i dati passati ai componenti UI siano del tipo corretto, prevenendo errori di rendering.
2. **Prevenzione di errori nei Service Provider**: Assicura che i metodi di registrazione dei componenti ricevano e restituiscano i tipi corretti.
3. **Compatibilità con PHPStan livello 10**: Requisito fondamentale per superare l'analisi statica al livello più alto.
4. **Coerenza con l'architettura modulare**: Mantiene la coerenza con gli altri moduli del sistema.

## Implementazione Corretta

```php
<?php

declare(strict_types=1);

namespace Modules\UI\YourNamespace;

// Resto del codice
```

## File che Richiedono strict_types nel Modulo UI

- **Providers**: Tutti i Service Provider (`UIServiceProvider.php`, ecc.)
- **Components**: Tutti i componenti Blade personalizzati
- **Helpers**: Funzioni helper specifiche per UI
- **Traits**: Traits utilizzati dai componenti UI
- **Interfaces**: Interfacce per componenti e servizi UI

## Errori Comuni da Evitare

1. **Omissione della dichiarazione**: Non includere `declare(strict_types=1)` nei file PHP
2. **Posizionamento errato**: Inserire la dichiarazione dopo il namespace o altri elementi
3. **Inconsistenza**: Applicare la dichiarazione solo in alcuni file del modulo

## Processo di Verifica

Per verificare che tutti i file PHP del modulo UI abbiano la dichiarazione `strict_types`:

```bash
find Modules/UI -name "*.php" -type f -not -path "*/vendor/*" -exec grep -L "declare(strict_types=1)" {} \;
```

## Risoluzione dei Conflitti Git

Durante la risoluzione dei conflitti Git, è fondamentale assicurarsi che la dichiarazione `declare(strict_types=1)` sia sempre presente e posizionata correttamente nei file PHP, subito dopo il tag di apertura PHP e prima di qualsiasi altro elemento.

## Collegamenti

- [Regole Generali per strict_types](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#php-strict-types-bc759710df)
- [Linee Guida PHPStan Livello 10](../../Xot/docs/PHPStan/LEVEL10_LINEE_GUIDA.md)
- [Conflitti Merge Risolti](./CONFLITTI_MERGE_RISOLTI.md)
- [README del Modulo UI](../../README.md)


<a id="structure-762facfb81"></a>

## structure

Fonte `structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "structure"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "structure"
issues: []
discussions: []
status: draft
~~~

</details>

# Modulo UI

Data: [DATE] 19:09:56

## Informazioni generali

- **Namespace principale**: Modules\\UI
Modules\\UI\\Database\\Factories
Modules\\UI\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_ui_fila5
Marco Sottana
- **Dipendenze**: owenvoke/blade-fontawesome * repositories type path url ../User type path url ../Tenant type path url ../Xot scripts post-autoload-dump1 @php vendor/bin/testbench package:discover --ansi
- **Totale file PHP**: 330
- **Totale classi/interfacce**: 56

## Struttura delle directory

```

.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/00
.git/objects/01
.git/objects/02
.git/objects/03
.git/objects/04
.git/objects/05
.git/objects/06
.git/objects/07
.git/objects/08
.git/objects/09
.git/objects/0a
.git/objects/0b
.git/objects/0c
.git/objects/0d
.git/objects/0e
.git/objects/0f
.git/objects/10
.git/objects/11
.git/objects/12
.git/objects/13
.git/objects/14
.git/objects/15
.git/objects/16
.git/objects/17
.git/objects/18
.git/objects/19
.git/objects/1a
.git/objects/1b
.git/objects/1c
.git/objects/1d
.git/objects/1e
.git/objects/1f
.git/objects/21
.git/objects/22
.git/objects/23
.git/objects/24
.git/objects/25
.git/objects/26
.git/objects/27
.git/objects/28
.git/objects/29
.git/objects/2a
.git/objects/2b
.git/objects/2c
.git/objects/2d
.git/objects/2e
.git/objects/2f
.git/objects/30
.git/objects/31
.git/objects/32
.git/objects/33
.git/objects/34
.git/objects/35
.git/objects/36
.git/objects/37
.git/objects/38
.git/objects/39
.git/objects/3a
.git/objects/3b
.git/objects/3c
.git/objects/3d
.git/objects/3e
.git/objects/3f
.git/objects/40
.git/objects/41
.git/objects/42
.git/objects/43
.git/objects/44
.git/objects/45
.git/objects/46
.git/objects/47
.git/objects/48
.git/objects/49
.git/objects/4a
.git/objects/4b
.git/objects/4c
.git/objects/4d
.git/objects/4e
.git/objects/4f
.git/objects/50
.git/objects/51
.git/objects/52
.git/objects/53
.git/objects/54
.git/objects/55
.git/objects/56
.git/objects/57
.git/objects/58
.git/objects/59
.git/objects/5a
.git/objects/5b
.git/objects/5c
.git/objects/5d
.git/objects/5e
.git/objects/5f
.git/objects/60
.git/objects/61
.git/objects/62
.git/objects/63
.git/objects/64
.git/objects/65
.git/objects/66
.git/objects/67
.git/objects/68
.git/objects/69
.git/objects/6a
.git/objects/6b
.git/objects/6c
.git/objects/6d
.git/objects/6e
.git/objects/6f
.git/objects/70
.git/objects/71
.git/objects/72
.git/objects/73
.git/objects/74
.git/objects/75
.git/objects/76
.git/objects/77
.git/objects/78
.git/objects/79
.git/objects/7a
.git/objects/7b
.git/objects/7c
.git/objects/7d
.git/objects/7e
.git/objects/7f
.git/objects/80
.git/objects/81
.git/objects/82
.git/objects/83
.git/objects/84
.git/objects/85
.git/objects/86
.git/objects/87
.git/objects/88
.git/objects/89
.git/objects/8a
.git/objects/8b
.git/objects/8c
.git/objects/8d
.git/objects/8e
.git/objects/8f
.git/objects/90
.git/objects/91
.git/objects/92
.git/objects/93
.git/objects/94
.git/objects/95
.git/objects/96
.git/objects/97
.git/objects/98
.git/objects/99
.git/objects/9a
.git/objects/9b
.git/objects/9c
.git/objects/9d
.git/objects/9e
.git/objects/9f
.git/objects/a0
.git/objects/a1
.git/objects/a2
.git/objects/a3
.git/objects/a4
.git/objects/a5
.git/objects/a6
.git/objects/a7
.git/objects/a8
.git/objects/a9
.git/objects/aa
.git/objects/ab
.git/objects/ac
.git/objects/ad
.git/objects/ae
.git/objects/af
.git/objects/b0
.git/objects/b1
.git/objects/b2
.git/objects/b3
.git/objects/b4
.git/objects/b5
.git/objects/b6
.git/objects/b7
.git/objects/b8
.git/objects/b9
.git/objects/ba
.git/objects/bb
.git/objects/bc
.git/objects/bd
.git/objects/be
.git/objects/bf
.git/objects/c0
.git/objects/c2
.git/objects/c3
.git/objects/c4
.git/objects/c5
.git/objects/c6
.git/objects/c7
.git/objects/c8
.git/objects/c9
.git/objects/ca
.git/objects/cb
.git/objects/cc
.git/objects/cd
.git/objects/ce
.git/objects/cf
.git/objects/d0
.git/objects/d1
.git/objects/d2
.git/objects/d3
.git/objects/d4
.git/objects/d5
.git/objects/d6
.git/objects/d7
.git/objects/d8
.git/objects/d9
.git/objects/da
.git/objects/db
.git/objects/dc
.git/objects/dd
.git/objects/de
.git/objects/df
.git/objects/e0
.git/objects/e1
.git/objects/e2
.git/objects/e3
.git/objects/e4
.git/objects/e5
.git/objects/e6
.git/objects/e7
.git/objects/e9
.git/objects/ea
.git/objects/eb
.git/objects/ec
.git/objects/ed
.git/objects/ee
.git/objects/ef
.git/objects/f0
.git/objects/f1
.git/objects/f2
.git/objects/f3
.git/objects/f4
.git/objects/f5
.git/objects/f6
.git/objects/f7
.git/objects/f8
.git/objects/f9
.git/objects/fa
.git/objects/fb
.git/objects/fc
.git/objects/fd
.git/objects/fe
.git/objects/ff
.git/objects/info
.git/objects/pack
.git/refs
.git/refs/heads
.git/refs/remotes
.git/refs/remotes/aurmich
.git/refs/tags
.github
.github/ISSUE_TEMPLATE
.github/workflows
.vscode
_docs
app
app/Actions
app/Actions/Block
app/Actions/Icon
app/Console
app/Console/Commands
app/Datas
app/Enums
app/Filament
app/Filament/Actions
app/Filament/Actions/Header
app/Filament/Actions/Table
app/Filament/Blocks
app/Filament/Forms
app/Filament/Forms/Components
app/Filament/Forms/Components/Field
app/Filament/Pages
app/Filament/Resources
app/Filament/Resources/Pages
app/Filament/Tables
app/Filament/Tables/Columns
app/Filament/Widgets
app/Http
app/Http/Controllers
app/Http/Livewire
app/Http/Middleware
app/Http/Requests
app/Models
app/Models/Policies
app/Providers
app/Providers/Filament
app/Services
app/Traits
app/View
app/View/Components
app/View/Components/Page
app/View/Components/Render
app/View/Composers
app/View/View
app/View/View/Components
app_old
config
config_old
database
database/Factories_
database/factories
database/migrations
database/seeders
database_old
docs
docs/actions
docs/components
docs/layouts
docs/phpstan
docs/roadmap
lang
lang/ar
lang/cs
lang/de
lang/en
lang/es
lang/fr
lang/it
lang/nl
lang/pt_BR
lang/pt_PT
lang/ru
resources
resources/assets
resources/assets/js
resources/assets/sass
resources/css
resources/dist
resources/img
resources/img/flags
resources/img/screenshots
resources/js
resources/svg
resources/svg/flags
resources/views
resources/views/components
resources/views/components/blocks
resources/views/components/blocks/blog
resources/views/components/blocks/blog/archivied
resources/views/components/blocks/cta
resources/views/components/blocks/cta/archivied
resources/views/components/blocks/feature_sections
resources/views/components/blocks/feature_sections/archivied
resources/views/components/blocks/header
resources/views/components/blocks/header/archivied
resources/views/components/blocks/hero
resources/views/components/blocks/images_gallery
resources/views/components/blocks/newsletter
resources/views/components/blocks/newsletter/archivied
resources/views/components/blocks/paragraph
resources/views/components/blocks/pricing
resources/views/components/blocks/pricing/archivied
resources/views/components/blocks/slider
resources/views/components/blocks/stats
resources/views/components/blocks/stats/archived
resources/views/components/blocks/testimonials
resources/views/components/blocks/testimonials/archivied
resources/views/components/blocks/title
resources/views/components/bread-link
resources/views/components/buttons
resources/views/components/headernav
resources/views/components/layouts
resources/views/components/logo
resources/views/components/menu
resources/views/components/navigation
resources/views/components/navigation/back
resources/views/components/navigation/forward
resources/views/components/navigation/navscroll
resources/views/components/navigation/thumbnav
resources/views/components/navigation/toolbar
resources/views/components/navigation/top
resources/views/components/page
resources/views/components/page/with-sidebar
resources/views/components/profile
resources/views/components/render
resources/views/components/render/block
resources/views/components/render/blocks
resources/views/components/std
resources/views/components/svg
resources/views/components/ui
resources/views/components/ui/app
resources/views/components/ui/marketing
resources/views/filament
resources/views/filament/forms
resources/views/filament/forms/components
resources/views/filament/forms/components/field
resources/views/filament/pages
resources/views/filament/table
resources/views/filament/tables
resources/views/filament/tables/columns
resources/views/filament/widgets
resources/views/layouts
resources/views/livewire
resources/views/livewire/dark-mode
resources/views/svg
resources/views/svg/flags
resources/views/svg/illustrations
resources_old
routes
routes_old
tests
tests/Feature
tests/Unit
tests_old
```

## Namespace e autoload

```json
    "autoload": {
        "psr-4": {
            "Modules\\UI\\": "app/",
            "Modules\\UI\\Database\\Factories\\": "database/factories/",
            "Modules\\UI\\Database\\Seeders\\": "database/seeders/"
        }
    },
    "require": {
        "owenvoke/blade-fontawesome": "*"
    },
    "require-dev": {},
    "repositories": [
        {
            "type": "path",
            "url": "../User"
        },
--
        "post-autoload-dump1": [
            "@php vendor/bin/testbench package:discover --ansi"
        ],
        "post-update-cmd": [
            "Illuminate\\Foundation\\ComposerScripts::postUpdate"
        ],
        "analyse": "vendor/bin/phpstan analyse",
        "test": "./vendor/bin/pest --no-coverage",
        "test-coverage": "vendor/bin/pest --coverage-html coverage",
        "format": "vendor/bin/php-cs-fixer fix --allow-risky=yes"
    },
    "config": {
        "sort-packages": true,
        "allow-plugins": {
            "pestphp/pest-plugin": true,
            "dealerdirect/phpcodesniffer-composer-installer": true,
```

## Dipendenze da altri moduli

-       8 Modules\Xot\Actions\GetViewAction;
-       5 Modules\Xot\View\Components\XotBaseComponent;
-       4 Modules\Xot\Actions\Filament\Block\GetViewBlocksOptionsByTypeAction;
-       3 Modules\Xot\Actions\View\GetViewsSiblingsAndSelfAction;
-       1 Modules\Xot\Providers\XotBaseServiceProvider;
-       1 Modules\Xot\Providers\XotBaseRouteServiceProvider;
-       1 Modules\Xot\Providers\Filament\XotBasePanelProvider;
-       1 Modules\Xot\Filament\Widgets\XotBaseWidget;
-       1 Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
-       1 Modules\Xot\Filament\Blocks\XotBaseBlock;

## Collegamenti alla documentazione generale

- [Analisi strutturale complessiva](/docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/docs/phpstan/)

## Collegamenti tra versioni di structure.md
* [structure.md](bashscripts/docs/structure.md)
* [structure.md](../../../gdpr/docs/structure.md)
* [structure.md](../../../notify/docs/structure.md)
* [structure.md](../../../xot/docs/structure.md)
* [structure.md](../../../xot/docs/base/structure.md)
* [structure.md](../../../xot/docs/config/structure.md)
* [structure.md](../../../user/docs/structure.md)
* [structure.md](../../../ui/docs/structure.md)
* [structure.md](../../../lang/docs/structure.md)
* [structure.md](../../../job/docs/structure.md)
* [structure.md](../../../media/docs/structure.md)
* [structure.md](../../../tenant/docs/structure.md)
* [structure.md](../../../activity/docs/structure.md)
* [structure.md](../../../cms/docs/structure.md)
* [structure.md](../../../cms/docs/themes/structure.md)
* [structure.md](../../../cms/docs/components/structure.md)


<a id="studio-card-selector-implementation-caa85c8e7a"></a>

## studio card selector implementation

Fonte `studio-card-selector-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "studio card selector implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "studio card selector implementation"
issues: []
discussions: []
status: draft
~~~

</details>

# StudioCardSelector Component - Modulo UI

## 🎯 **Panoramica**
Componente Filament Form altamente riutilizzabile per la selezione di studi medici/odontoiatrici attraverso un'interfaccia card visuale moderna e responsive.

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**
## 🏗️ **Architettura Component**
### Classe PHP
```php
// Modules/UI/app/Forms/Components/StudioCardSelector.php
<?php
declare(strict_types=1);
namespace Modules\UI\Forms\Components;
use Filament\Forms\Components\Field;
use Illuminate\Database\Eloquent\Collection;
use Closure;

declare(strict_types=1);
namespace Modules\UI\Forms\Components;
use Filament\Forms\Components\Field;
use Illuminate\Database\Eloquent\Collection;
use Closure;
class StudioCardSelector extends Field
{
    protected string $view = 'ui::forms.components.studio-card-selector';

    // Dati studios da visualizzare
    protected Collection|Closure|null $studios = null;

    // Personalizzazioni UI
    protected bool $showDistance = false;
    protected bool $showSpecializations = false;
    protected bool $showPhone = false;
    protected string $cardLayout = 'default'; // 'default', 'compact', 'detailed'

    // Configure studios data source
    public function studios(Collection|Closure $studios): static
    {
        $this->studios = $studios;
        return $this;
    }
    // Enable/disable features
    public function showDistance(bool $show = true): static
        $this->showDistance = $show;
    public function showSpecializations(bool $show = true): static
        $this->showSpecializations = $show;
    public function showPhone(bool $show = true): static
        $this->showPhone = $show;
    // Layout variants
    public function compact(): static
        $this->cardLayout = 'compact';
    public function detailed(): static
        $this->cardLayout = 'detailed';
    // Data getters for view
    public function getStudios(): Collection
        return $this->evaluate($this->studios) ?? collect();
    public function getCardLayout(): string
        return $this->cardLayout;
    public function shouldShowDistance(): bool
        return $this->showDistance;
    public function shouldShowSpecializations(): bool
        return $this->showSpecializations;
    public function shouldShowPhone(): bool
        return $this->showPhone;
}
```
## 🔧 **Utilizzo nel Widget**
### Implementazione Base
// Nel widget FindDoctorAndAppointmentWidget
use Modules\UI\Forms\Components\StudioCardSelector;
protected function getStudioStepSchema(): array

    // Enable/disable features
    public function showDistance(bool $show = true): static
        $this->showDistance = $show;
    public function showSpecializations(bool $show = true): static
        $this->showSpecializations = $show;
    public function showPhone(bool $show = true): static
        $this->showPhone = $show;
    // Layout variants
    public function compact(): static
        $this->cardLayout = 'compact';
    public function detailed(): static
        $this->cardLayout = 'detailed';
    // Data getters for view
    public function getStudios(): Collection
        return $this->evaluate($this->studios) ?? collect();
    public function getCardLayout(): string
        return $this->cardLayout;
    public function shouldShowDistance(): bool
        return $this->showDistance;
    public function shouldShowSpecializations(): bool
        return $this->showSpecializations;
    public function shouldShowPhone(): bool
        return $this->showPhone;
}
```
## 🔧 **Utilizzo nel Widget**
### Implementazione Base
// Nel widget FindDoctorAndAppointmentWidget
use Modules\UI\Forms\Components\StudioCardSelector;
protected function getStudioStepSchema(): array
    return [
        'selected_studio' => StudioCardSelector::make('selected_studio')
            ->studios(fn (Get $get) => $this->getStudiosForLocation($get))
            ->showDistance()
            ->showPhone()
            ->required()
    ];
private function getStudiosForLocation(Get $get): Collection
    $cap = $get('cap');
    $province = $get('province');
    $region = $get('region');
    if (!$cap || !$province || !$region) {
        return collect();
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome progetto>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
}

    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome progetto>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
}

private function getStudiosForLocation(Get $get): Collection
    $cap = $get('cap');
    $province = $get('province');
    $region = $get('region');
    if (!$cap || !$province || !$region) {
        return collect();
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome progetto>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome progetto>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome progetto>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
        $q->where('postal_code', $cap)
          ->where('administrative_area_level_3', $province)
          ->where('administrative_area_level_2', $region);
    })
    ->where('active', true)
    ->with(['address', 'doctors', 'specializations'])
    ->get();
}
```

## 🌐 **Sistema Traduzioni**
### File Traduzioni UI
// Modules/UI/lang/it/studio-selector.php
}
```

## 🌐 **Sistema Traduzioni**
### File Traduzioni UI
// Modules/UI/lang/it/studio-selector.php
## 🌐 **Sistema Traduzioni**
### File Traduzioni UI
// Modules/UI/lang/it/studio-selector.php
return [
    'actions' => [
        'select' => [
            'label' => 'Seleziona',
            'description' => 'Scegli questo studio',
        ],
    ],
    'empty' => [
        'title' => 'Nessuno studio trovato',
        'description' => 'Non ci sono studi disponibili per la zona selezionata.',
    ],
    ],
    ],
    ],
    ],
    ],
    'fields' => [
        'distance' => [
            'label' => 'Distanza',
            'helper_text' => 'Distanza approssimativa dalla tua posizione',
        'phone' => [
            'label' => 'Telefono',
            'helper_text' => 'Numero di telefono dello studio',
        'specializations' => [
            'label' => 'Specializzazioni',
            'helper_text' => 'Servizi offerti dallo studio',
];
## 📖 **Collegamenti Documentazione**
### Modulo UI
- [Components Overview](./components.md)
- [Form Components Guide](./form-components.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo <nome progetto>
- [Widget Analysis](../<nome progetto>/docs/widgets/find-doctor-widget-studio-step-analysis.md)

---
title: "studio card selector implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "studio card selector implementation"
issues: []
discussions: []
**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible


        ],

---
**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible


        ],
        'phone' => [
            'label' => 'Telefono',
            'helper_text' => 'Numero di telefono dello studio',
        'specializations' => [
            'label' => 'Specializzazioni',
            'helper_text' => 'Servizi offerti dallo studio',
];
## 📖 **Collegamenti Documentazione**
### Modulo UI
- [Components Overview](./components.md)
- [Form Components Guide](./form-components.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo <nome progetto>
- [Widget Analysis](../<nome progetto>/docs/widgets/find-doctor-widget-studio-step-analysis.md)

---
**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible




---
**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible



---
**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible

# StudioCardSelector Component - Modulo UI

## 🎯 **Panoramica**
Componente Filament Form altamente riutilizzabile per la selezione di studi medici/odontoiatrici attraverso un'interfaccia card visuale moderna e responsive.

## 🏗️ **Architettura Component**

### Classe PHP
```php
// Modules/UI/app/Forms/Components/StudioCardSelector.php
<?php

declare(strict_types=1);

namespace Modules\UI\Forms\Components;

use Filament\Forms\Components\Field;
use Illuminate\Database\Eloquent\Collection;
use Closure;

class StudioCardSelector extends Field
{
    protected string $view = 'ui::forms.components.studio-card-selector';

    // Dati studios da visualizzare
    protected Collection|Closure|null $studios = null;

    // Personalizzazioni UI
    protected bool $showDistance = false;
    protected bool $showSpecializations = false;
    protected bool $showPhone = false;
    protected string $cardLayout = 'default'; // 'default', 'compact', 'detailed'

    // Configure studios data source
    public function studios(Collection|Closure $studios): static
    {
        $this->studios = $studios;
        return $this;
    }

    // Enable/disable features
    public function showDistance(bool $show = true): static
    {
        $this->showDistance = $show;
        return $this;
    }

    public function showSpecializations(bool $show = true): static
    {
        $this->showSpecializations = $show;
        return $this;
    }

    public function showPhone(bool $show = true): static
    {
        $this->showPhone = $show;
        return $this;
    }

    // Layout variants
    public function compact(): static
    {
        $this->cardLayout = 'compact';
        return $this;
    }

    public function detailed(): static
    {
        $this->cardLayout = 'detailed';
        return $this;
    }

    // Data getters for view
    public function getStudios(): Collection
    {
        return $this->evaluate($this->studios) ?? collect();
    }

    public function getCardLayout(): string
    {
        return $this->cardLayout;
    }

    public function shouldShowDistance(): bool
    {
        return $this->showDistance;
    }

    public function shouldShowSpecializations(): bool
    {
        return $this->showSpecializations;
    }

    public function shouldShowPhone(): bool
    {
        return $this->showPhone;
    }
}
```

## 🔧 **Utilizzo nel Widget**

### Implementazione Base
```php
// Nel widget FindDoctorAndAppointmentWidget
use Modules\UI\Forms\Components\StudioCardSelector;

protected function getStudioStepSchema(): array
{
    return [
        'selected_studio' => StudioCardSelector::make('selected_studio')
            ->studios(fn (Get $get) => $this->getStudiosForLocation($get))
            ->showDistance()
            ->showPhone()
            ->required()
    ];
}

private function getStudiosForLocation(Get $get): Collection
{
    $cap = $get('cap');
    $province = $get('province');
    $region = $get('region');

    if (!$cap || !$province || !$region) {
        return collect();
    }

    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
        $q->where('postal_code', $cap)
          ->where('administrative_area_level_3', $province)
          ->where('administrative_area_level_2', $region);
    })
    ->where('active', true)
    ->with(['address', 'doctors', 'specializations'])
    ->get();
}
```

## 🌐 **Sistema Traduzioni**

### File Traduzioni UI
```php
// Modules/UI/lang/it/studio-selector.php
<?php

return [
    'actions' => [
        'select' => [
            'label' => 'Seleziona',
            'description' => 'Scegli questo studio',
        ],
    ],
    'empty' => [
        'title' => 'Nessuno studio trovato',
        'description' => 'Non ci sono studi disponibili per la zona selezionata.',
    ],
    'fields' => [
        'distance' => [
            'label' => 'Distanza',
            'helper_text' => 'Distanza approssimativa dalla tua posizione',
        ],
        'phone' => [
            'label' => 'Telefono',
            'helper_text' => 'Numero di telefono dello studio',
        ],
        'specializations' => [
            'label' => 'Specializzazioni',
            'helper_text' => 'Servizi offerti dallo studio',
        ],
    ],
];
```

## 📖 **Collegamenti Documentazione**

### Modulo UI
- [Components Overview](raccolta-interfaccia-parte-b.md#components-000ec40866)
- [Form Components Guide](raccolta-interfaccia-parte-e.md#form-components-0f18395d3d)

### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)

---

**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible


<a id="studio-card-selector-implementation-69ac4d20e1"></a>

## studio card selector implementation

Fonte `studio_card_selector_implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "studio card selector implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "studio card selector implementation"
issues: []
discussions: []
status: draft
~~~

</details>

# StudioCardSelector Component - Modulo UI

## 🎯 **Panoramica**
Componente Filament Form altamente riutilizzabile per la selezione di studi medici/odontoiatrici attraverso un'interfaccia card visuale moderna e responsive.

## 🏗️ **Architettura Component**

### Classe PHP
```php
// Modules/UI/app/Forms/Components/StudioCardSelector.php
<?php

declare(strict_types=1);

namespace Modules\UI\Forms\Components;

use Filament\Forms\Components\Field;
use Illuminate\Database\Eloquent\Collection;
use Closure;

class StudioCardSelector extends Field
{
    protected string $view = 'ui::forms.components.studio-card-selector';

    // Dati studios da visualizzare
    protected Collection|Closure|null $studios = null;

    // Personalizzazioni UI
    protected bool $showDistance = false;
    protected bool $showSpecializations = false;
    protected bool $showPhone = false;
    protected string $cardLayout = 'default'; // 'default', 'compact', 'detailed'

    // Configure studios data source
    public function studios(Collection|Closure $studios): static
    {
        $this->studios = $studios;
        return $this;
    }

    // Enable/disable features
    public function showDistance(bool $show = true): static
    {
        $this->showDistance = $show;
        return $this;
    }

    public function showSpecializations(bool $show = true): static
    {
        $this->showSpecializations = $show;
        return $this;
    }

    public function showPhone(bool $show = true): static
    {
        $this->showPhone = $show;
        return $this;
    }

    // Layout variants
    public function compact(): static
    {
        $this->cardLayout = 'compact';
        return $this;
    }

    public function detailed(): static
    {
        $this->cardLayout = 'detailed';
        return $this;
    }

    // Data getters for view
    public function getStudios(): Collection
    {
        return $this->evaluate($this->studios) ?? collect();
    }

    public function getCardLayout(): string
    {
        return $this->cardLayout;
    }

    public function shouldShowDistance(): bool
    {
        return $this->showDistance;
    }

    public function shouldShowSpecializations(): bool
    {
        return $this->showSpecializations;
    }

    public function shouldShowPhone(): bool
    {
        return $this->showPhone;
    }
}
```

## 🔧 **Utilizzo nel Widget**

### Implementazione Base
```php
// Nel widget FindDoctorAndAppointmentWidget
use Modules\UI\Forms\Components\StudioCardSelector;

protected function getStudioStepSchema(): array
{
    return [
        'selected_studio' => StudioCardSelector::make('selected_studio')
            ->studios(fn (Get $get) => $this->getStudiosForLocation($get))
            ->showDistance()
            ->showPhone()
            ->required()
    ];
}

private function getStudiosForLocation(Get $get): Collection
{
    $cap = $get('cap');
    $province = $get('province');
    $region = $get('region');

    if (!$cap || !$province || !$region) {
        return collect();
    }

    return \Modules\<nome progetto>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
        $q->where('postal_code', $cap)
          ->where('administrative_area_level_3', $province)
          ->where('administrative_area_level_2', $region);
    })
    ->where('active', true)
    ->with(['address', 'doctors', 'specializations'])
    ->get();
}
```

## 🌐 **Sistema Traduzioni**

### File Traduzioni UI
```php
// Modules/UI/lang/it/studio-selector.php
<?php

return [
    'actions' => [
        'select' => [
            'label' => 'Seleziona',
            'description' => 'Scegli questo studio',
        ],
    ],
    'empty' => [
        'title' => 'Nessuno studio trovato',
        'description' => 'Non ci sono studi disponibili per la zona selezionata.',
    ],
    'fields' => [
        'distance' => [
            'label' => 'Distanza',
            'helper_text' => 'Distanza approssimativa dalla tua posizione',
        ],
        'phone' => [
            'label' => 'Telefono',
            'helper_text' => 'Numero di telefono dello studio',
        ],
        'specializations' => [
            'label' => 'Specializzazioni',
            'helper_text' => 'Servizi offerti dallo studio',
        ],
    ],
];
```

## 📖 **Collegamenti Documentazione**

### Modulo UI
- [Components Overview](raccolta-interfaccia-parte-b.md#components-000ec40866)
- [Form Components Guide](raccolta-interfaccia-parte-e.md#form-components-0f18395d3d)

### Modulo <nome progetto>
- [Widget Analysis](../<nome progetto>/docs/widgets/find-doctor-widget-studio-step-analysis.md)

---
**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible
**Last Updated**: January 2025


<a id="sustainability-and-funding-df458da2ac"></a>

## Sostenibilità: responsabilità UI

Fonte `sustainability-and-funding.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sostenibilità: responsabilità UI"
type: bmad-reference
status: decision-input
updated: 2026-10-15
tags: [ui, sustainability, bmad, accessibility]
qmd: "confine ui ui"
~~~

</details>

<!--
gateguard: supersedes thin pointer; linked from how-to-sustain.md;
user verbatim: "studia come potremmo sostenere il progetto e documenta tutto dentro le cartelle docs dentro i moduli e dentro i temi , fa tutto con bmad + second brain"
-->

# Confine UI

Pattern condivisi per loghi partner, disclosure e CTA devono rispettare
contrasto, focus, reflow, text spacing e alt text. Niente componenti «ad slot»
o caroselli forzati.

## Post-GO

- Componenti sobri tipizzati (logo + nome + link opzionale).
- Stati disabled/assenti senza layout rotto.
- Preferire lista accessibile a griglia banner.

## SSoT

- [ux-design.md](../../../../bmad-output/footer-sponsorship/ux-design.md)
- [how-to-sustain.md](../../../../bmad-output/footer-sponsorship/how-to-sustain.md)

## Dossier sostenibilità (SSoT)

- [project-sustainability](../../../../bmad-output/project-sustainability/README.md)
- Ponte: [how-to-sustain.md](../../../../bmad-output/footer-sponsorship/how-to-sustain.md)


<a id="transclass-rule-fe34221547"></a>

## transclass rule

Fonte `transclass_rule.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "transclass rule"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "transclass rule"
issues: []
discussions: []
status: draft
~~~

</details>

# REGOLA CRITICA: Usa SEMPRE transClass() negli Enum

## Data: 2025-01-06

## ✅ CORRETTO - Implementazione Enum con TransTrait

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Filament\Traits\TransTrait;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case LIST = 'list';
    case GRID = 'grid';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value . '.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value . '.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value . '.icon');
    }

    public function getDescription(): string
    {
        return $this->transClass(self::class, $this->value . '.description');
    }

    public function getTooltip(): string
    {
        return $this->transClass(self::class, $this->value . '.tooltip');
    }

    public function getHelperText(): string
    {
        return $this->transClass(self::class, $this->value . '.helper_text');
    }
}
```

## ❌ ERRORE - Non fare mai questo

```php
// ❌ ERRORE - Non usare mai match() per traduzioni
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}

// ❌ ERRORE - Non hardcodare valori
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```

## Perché questa Regola è Critica

### 1. Centralizzazione Traduzioni
- Tutte le traduzioni sono nei file `lang/`
- Facile manutenzione e aggiornamento
- Sincronizzazione automatica tra lingue

### 2. Type Safety
- Il `transClass()` gestisce automaticamente le traduzioni
- Controllo automatico delle traduzioni mancanti
- Struttura coerente per tutti gli enum

### 3. Performance
- Cache delle traduzioni ottimizzata
- Nessun overhead di match() per ogni chiamata
- Codice più pulito e manutenibile

### 4. Estensibilità
- Facile aggiungere nuove proprietà
- Struttura scalabile per enum complessi
- Pattern riutilizzabile

## Struttura Traduzioni Obbligatoria

### File: `Modules/UI/lang/it/table-layout.php`
```php
<?php

declare(strict_types=1);

return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
        'helper_text' => 'Layout tradizionale con righe e colonne',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
        'helper_text' => 'Layout a griglia con card responsive',
        'color' => 'secondary',
        'icon' => 'heroicon-o-squares-2x2',
    ],
];
```

## Pattern Standard per Enum

### 1. Import TransTrait
```php
use Modules\Xot\Filament\Traits\TransTrait;

enum MyEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case VALUE1 = 'value1';
    case VALUE2 = 'value2';
}
```

### 2. Metodi Standard
```php
public function getLabel(): string
{
    return $this->transClass(self::class, $this->value . '.label');
}

public function getColor(): string
{
    return $this->transClass(self::class, $this->value . '.color');
}

public function getIcon(): string
{
    return $this->transClass(self::class, $this->value . '.icon');
}

public function getDescription(): string
{
    return $this->transClass(self::class, $this->value . '.description');
}

public function getTooltip(): string
{
    return $this->transClass(self::class, $this->value . '.tooltip');
}

public function getHelperText(): string
{
    return $this->transClass(self::class, $this->value . '.helper_text');
}
```

### 3. Struttura Traduzioni
```php
// File: Modules/ModuleName/lang/it/enum_name.php
return [
    'value1' => [
        'label' => 'Etichetta 1',
        'description' => 'Descrizione 1',
        'tooltip' => 'Tooltip 1',
        'helper_text' => 'Helper text 1',
        'color' => 'primary',
        'icon' => 'heroicon-o-icon1',
    ],
    'value2' => [
        'label' => 'Etichetta 2',
        'description' => 'Descrizione 2',
        'tooltip' => 'Tooltip 2',
        'helper_text' => 'Helper text 2',
        'color' => 'secondary',
        'icon' => 'heroicon-o-icon2',
    ],
];
```

## Checklist Pre-Implementazione

Prima di creare un nuovo Enum:

- [ ] Importare `TransTrait`
- [ ] Implementare tutti i metodi standard con `transClass()`
- [ ] Creare file traduzioni in `lang/it/`, `lang/en/`, `lang/de/`
- [ ] Struttura espansa completa per ogni valore
- [ ] Sincronizzazione IT/EN/DE
- [ ] Testare traduzioni in ambiente di sviluppo

## Esempi di Errori Comuni

### ❌ ERRORE - Match per traduzioni
```php
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

### ✅ CORRETTO - transClass()
```php
public function getLabel(): string
{
    return $this->transClass(self::class, $this->value . '.label');
}
```

### ❌ ERRORE - Valori hardcoded
```php
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```

### ✅ CORRETTO - transClass()
```php
public function getColor(): string
{
    return $this->transClass(self::class, $this->value . '.color');
}
```

## Verifica Automatica

### PHPStan Rule (Ideale)
```php
// Regola PHPStan per rilevare match() in enum
// Implementare in phpstan.neon
rules:
    - rule: Never use match() for translations in enums
```

### Code Review Checklist
- [ ] TransTrait importato
- [ ] Tutti i metodi usano `transClass()`
- [ ] Nessun `match()` per traduzioni
- [ ] Traduzioni implementate in tutte le lingue
- [ ] Struttura espansa completa

## Penalità per Violazioni

### Livello 1 - Warning
- Commento nel code review
- Richiesta di correzione

### Livello 2 - Blocco
- Blocco del merge
- Correzione obbligatoria

### Livello 3 - Sanzione
- Documentazione della violazione
- Training obbligatorio

## Collegamenti

- [Translation Standards](../../../docs/translation_standards.md)
- [Filament Best Practices](../../../docs/filament_best_practices.md)
- [TransTrait Documentation](../../Xot/docs/trans_trait_usage.md)

## Memoria Permanente

**RICORDA SEMPRE**:
- SEMPRE `TransTrait` negli enum
- SEMPRE `transClass()` per traduzioni
- MAI `match()` per traduzioni
- SEMPRE struttura espansa nelle traduzioni
- SEMPRE sincronizzazione IT/EN/DE

*Ultimo aggiornamento: 2025-01-06*


<a id="lang-service-provider-261879e766"></a>

## lang service provider

Fonte `translations/lang-service-provider.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang service provider"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang service provider"
issues: []
discussions: []
status: draft
~~~

</details>

# Gestione delle Traduzioni con LangServiceProvider

## Collegamenti Bidirezionali
- [Best Practices UI](raccolta-conoscenza.md#best-practices-85c42c903f)
- [Errori Comuni UI](raccolta-interfaccia-parte-c.md#filament-components-errors-489a9e5045)
- [Form Schema Rules](../form-schema-rules.md)
- [Convenzioni di Naming](raccolta-funzionalita.md#convenzioni-naming-campi-d3fb5dad2d)

## Regola: No Label Method

### ❌ NON FARE
```php
Forms\Components\TextInput::make('first_name')
    ->label('Nome')  // ❌ Non usare il metodo label()
    ->placeholder('Inserisci il nome');

Forms\Components\TextInput::make('first_name')
    ->label(trans('prefix.fields.first_name.label'))  // ❌ Non usare neanche trans()
    ->placeholder('Inserisci il nome');
```

### ✅ FARE
```php
Forms\Components\TextInput::make('first_name')  // ✅ Il LangServiceProvider gestirà automaticamente la label
    ->placeholder('Inserisci il nome');
```

## Struttura File di Traduzione

```php
// lang/it/module-name.php
return [
    'fields' => [
        'first_name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci il nome',
            'help' => 'Inserisci il tuo nome di battesimo',
        ],
    ],
];
```

## Motivazioni

1. **Centralizzazione**:
   - Tutte le traduzioni sono gestite centralmente
   - Evita duplicazione di stringhe
   - Facilita la manutenzione

2. **Convenzioni**:
   - Struttura standardizzata dei file di traduzione
   - Naming consistente delle chiavi
   - Pattern predefiniti per i campi

3. **Automazione**:
   - LangServiceProvider gestisce automaticamente le label
   - Riduce il codice boilerplate
   - Previene errori di inconsistenza

4. **Internazionalizzazione**:
   - Supporto multilingua semplificato
   - Gestione coerente delle traduzioni
   - Facilità di aggiunta nuove lingue

## Come Funziona

1. **Registrazione Automatica**:
   - LangServiceProvider registra i file di traduzione
   - Scansiona le directory dei moduli
   - Carica le traduzioni in base alla lingua corrente

2. **Convenzioni di Naming**:
   - `fields.{field_name}.label`: Label del campo
   - `fields.{field_name}.placeholder`: Placeholder del campo
   - `fields.{field_name}.help`: Testo di aiuto
   - `fields.{field_name}.hint`: Suggerimento

3. **Risoluzione Label**:
   - Campo: `first_name`
   - Modulo: `Patient`
   - File: `Patient/lang/it/doctor-resource.php`
   - Chiave: `fields.first_name.label`

## Best Practices

1. **Struttura File**:
   - Un file per risorsa
   - Organizzazione gerarchica delle chiavi
   - Documentazione delle chiavi complesse

2. **Naming**:
   - Chiavi in snake_case
   - Nomi descrittivi e coerenti
   - Evitare abbreviazioni

3. **Manutenzione**:
   - Aggiornare tutte le lingue insieme
   - Mantenere le chiavi ordinate
   - Documentare i cambiamenti

## Esempi di Implementazione

```php
// Modules/Patient/lang/it/doctor-resource.php
return [
    'fields' => [
        'first_name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci il nome',
            'help' => 'Nome di battesimo del medico',
        ],
        'last_name' => [
            'label' => 'Cognome',
            'placeholder' => 'Inserisci il cognome',
            'help' => 'Cognome del medico',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Nuovo Medico',
            'success' => 'Medico creato con successo',
        ],
    ],
];

// Modules/Patient/Filament/Resources/DoctorResource.php
public static function getFormSchema(): array
{
    return [
        Forms\Components\TextInput::make('first_name'),  // La label viene gestita automaticamente
        Forms\Components\TextInput::make('last_name'),   // La label viene gestita automaticamente
    ];
}
```

## Note Importanti

1. Mai usare il metodo `label()`
2. Mantenere i file di traduzione aggiornati
3. Seguire le convenzioni di naming
4. Documentare le chiavi di traduzione

## Collegamenti Correlati

- [Laravel Localization](https://laravel.com/docs/localization)
- [Filament Forms](https://filamentphp.com/docs/forms)
- [Best Practices Internazionalizzazione](../../../../docs/i18n/best-practices.md)


<a id="ui-e31a39032e"></a>

## ui

Fonte `ui.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ui"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ui"
issues: []
discussions: []
status: draft
~~~

</details>

# Documentazione UI

> **NOTA**: La documentazione UI è stata spostata nella documentazione del modulo UI.

Questo file contiene i collegamenti alla documentazione UI che si trova nel modulo UI.

## Temi e Stili

- [Compilazione Temi](../laravel/modules/ui/docs/compilazione_temi.md)
## Collegamenti tra versioni di ui.md
* [ui.md](../../../xot/docs/roadmap/bottlenecks/ui.md)
* [ui.md](../../../ui/docs/ui.md)


<a id="validation-files-multilingua-aeb49cf179"></a>

## validation files multilingua

Fonte `validation-files-multilingua.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "validation files multilingua"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "validation files multilingua"
issues: []
discussions: []
status: draft
~~~

</details>

# File Validation Multilingua - Modulo UI

## Panoramica

I file `validation.php` contengono i messaggi di validazione specifici del modulo UI e devono esistere per tutte le lingue supportate dal progetto <nome progetto>.

## Struttura File Validation

### File Creati/Aggiornati
- `Modules/UI/lang/it/validation.php` ✅ (esistente, aggiornato)
- `Modules/UI/lang/en/validation.php` ✅ (creato)
- `Modules/UI/lang/de/validation.php` ✅ (creato)
- `Modules/UI/lang/it/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/en/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/de/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)

### Contenuto Standardizzato

Ogni file contiene la sezione `opening_hours` con:

```php
return [
    'opening_hours' => [
        'morning' => 'Mattina|Morning|Vormittag',
        'afternoon' => 'Pomeriggio|Afternoon|Nachmittag',
        'morning_before_afternoon' => 'Messaggio localizzato per sequenza orari',
        'missing_closing_time' => 'Messaggio per orario chiusura mancante',
        'missing_opening_time' => 'Messaggio per orario apertura mancante',
        'opening_before_closing' => 'Messaggio per validazione apertura/chiusura',
    ],
];
```

## Integrazione con TransTrait

### Utilizzo nel Codice
La classe `OpeningHoursRule` ora utilizza il `TransTrait` per accedere alle traduzioni:

```php
use Modules\Xot\Filament\Traits\TransTrait;

class OpeningHoursRule implements ValidationRule
{
    use TransTrait;

    // Utilizzo nelle validazioni
    $fail(static::trans('validation.opening_hours.morning_before_afternoon', params: [
        'day' => $dayLabel
    ]));
}
```

### Vantaggi del TransTrait
1. **Namespace automatico** del modulo corrente
2. **Sintassi semplificata** rispetto a `__('ui::...')`
3. **Supporto parametri** tramite `params:`
4. **Fallback automatico** alle traduzioni di base
5. **Performance ottimizzate** per traduzioni frequenti

## Traduzioni per Lingua

### Italiano (it/validation.php)
```php
'opening_hours' => [
    'morning' => 'Mattina',
    'afternoon' => 'Pomeriggio',
    'morning_before_afternoon' => 'Per :day, l\'orario di chiusura mattina deve essere precedente all\'apertura pomeridiana.',
    'missing_closing_time' => 'Se specifichi l\'orario di apertura :day :session, devi specificare anche quello di chiusura.',
    'missing_opening_time' => 'Se specifichi l\'orario di chiusura :day :session, devi specificare anche quello di apertura.',
    'opening_before_closing' => 'L\'orario di apertura :day :session deve essere precedente a quello di chiusura.',
],
```

### Inglese (en/validation.php)
```php
'opening_hours' => [
    'morning' => 'Morning',
    'afternoon' => 'Afternoon',
    'morning_before_afternoon' => 'For :day, morning closing time must be before afternoon opening time.',
    'missing_closing_time' => 'If you specify :day :session opening time, you must also specify closing time.',
    'missing_opening_time' => 'If you specify :day :session closing time, you must also specify opening time.',
    'opening_before_closing' => 'The :day :session opening time must be before closing time.',
],
```

### Tedesco (de/validation.php)
```php
'opening_hours' => [
    'morning' => 'Vormittag',
    'afternoon' => 'Nachmittag',
    'morning_before_afternoon' => 'Für :day muss die Vormittags-Schließzeit vor der Nachmittags-Öffnungszeit liegen.',
    'missing_closing_time' => 'Wenn Sie :day :session Öffnungszeit angeben, müssen Sie auch die Schließzeit angeben.',
    'missing_opening_time' => 'Wenn Sie :day :session Schließzeit angeben, müssen Sie auch die Öffnungszeit angeben.',
    'opening_before_closing' => 'Die :day :session Öffnungszeit muss vor der Schließzeit liegen.',
],
```

## Parametri Dinamici

### Parametri Supportati
- `:day` - Nome del giorno localizzato (es: "Lunedì", "Monday", "Montag")
- `:session` - Sessione localizzata (es: "mattina", "morning", "Vormittag")

### Esempio di Utilizzo
```php
// Input: day = "Monday", session = "morning"
// Output IT: "Per Monday, l'orario di chiusura mattina deve essere..."
// Output EN: "For Monday, morning closing time must be..."
// Output DE: "Für Monday muss die Vormittags-Schließzeit..."
```

## Best Practices Implementate

### Struttura File
1. **Strict types** declaration in tutti i file
2. **Array syntax breve** `[]` invece di `array()`
3. **Struttura gerarchica** con sezioni logiche
4. **Naming consistente** tra le lingue

### Localizzazione
1. **Nessuna stringa hardcoded** nel codice PHP
2. **Traduzioni complete** per tutte le lingue supportate
3. **Parametri dinamici** per personalizzazione messaggi
4. **Terminologia appropriata** per dominio medico

### Code Quality
1. **TransTrait** per performance e consistenza
2. **Parametri tipizzati** per sicurezza
3. **Messaggi user-friendly** e informativi
4. **Struttura scalabile** per nuove validazioni

## Estensibilità

### Aggiunta Nuove Validazioni
Per aggiungere nuove validazioni agli orari di apertura:

1. **Aggiungere chiave** in tutti e tre i file validation.php
2. **Implementare logica** in OpeningHoursRule.php
3. **Utilizzare TransTrait** per accedere alle traduzioni
4. **Testare** in tutte le lingue

### Aggiunta Nuove Lingue
Per supportare una nuova lingua (es: francese):

1. **Creare** `Modules/UI/lang/fr/validation.php`
2. **Tradurre** tutti i messaggi appropriatamente
3. **Testare** la validazione nella nuova lingua
4. **Aggiornare** documentazione

## Testing Multilingua

### Test per Ogni Lingua
```php
// Test italiano
App::setLocale('it');
$rule = new OpeningHoursRule();
// Verificare messaggi in italiano

// Test inglese
App::setLocale('en');
$rule = new OpeningHoursRule();
// Verificare messaggi in inglese

// Test tedesco
App::setLocale('de');
$rule = new OpeningHoursRule();
// Verificare messaggi in tedesco
```

### Validazione Parametri
Verificare che i parametri `:day` e `:session` vengano sostituiti correttamente in tutte le lingue.

## Benefici della Implementazione

### Per gli Utenti
- **Messaggi nella lingua nativa** per migliore comprensione
- **Terminologia medica appropriata** per ogni cultura
- **User experience coerente** in tutte le lingue

### Per il Team di Sviluppo
- **Codice pulito** senza stringhe hardcoded
- **Manutenibilità migliorata** delle traduzioni
- **Scalabilità** per nuove lingue
- **Conformità** alle best practices Laravel

### Per il Progetto
- **Supporto internazionale** completo
- **Professionalità** nell'approccio multilingua
- **Facilità di espansione** in nuovi mercati

## Collegamenti
- [Opening Hours Rule](../../../app/Rules/OpeningHoursRule.php)
- [TransTrait Documentation](../../xot/docs/trans_trait.md)
- [Opening Hours Field](./opening_hours_field.md)
- [Localization Guidelines](./localization_guidelines.md)

*Implementazione completata: gennaio 2025*
# File Validation Multilingua - Modulo UI

## Panoramica

I file `validation.php` contengono i messaggi di validazione specifici del modulo UI e devono esistere per tutte le lingue supportate dal progetto <nome progetto>.

## Struttura File Validation

### File Creati/Aggiornati
- `Modules/UI/lang/it/validation.php` ✅ (esistente, aggiornato)
- `Modules/UI/lang/en/validation.php` ✅ (creato)
- `Modules/UI/lang/de/validation.php` ✅ (creato)
- `Modules/UI/lang/it/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/en/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/de/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)

### Contenuto Standardizzato

Ogni file contiene la sezione `opening_hours` con:

```php
return [
    'opening_hours' => [
        'morning' => 'Mattina|Morning|Vormittag',
        'afternoon' => 'Pomeriggio|Afternoon|Nachmittag',
        'morning_before_afternoon' => 'Messaggio localizzato per sequenza orari',
        'missing_closing_time' => 'Messaggio per orario chiusura mancante',
        'missing_opening_time' => 'Messaggio per orario apertura mancante',
        'opening_before_closing' => 'Messaggio per validazione apertura/chiusura',
    ],
];
```

## Integrazione con TransTrait

### Utilizzo nel Codice
La classe `OpeningHoursRule` ora utilizza il `TransTrait` per accedere alle traduzioni:

```php
use Modules\Xot\Filament\Traits\TransTrait;

class OpeningHoursRule implements ValidationRule
{
    use TransTrait;

    // Utilizzo nelle validazioni
    $fail(static::trans('validation.opening_hours.morning_before_afternoon', params: [
        'day' => $dayLabel
    ]));
}
```

### Vantaggi del TransTrait
1. **Namespace automatico** del modulo corrente
2. **Sintassi semplificata** rispetto a `__('ui::...')`
3. **Supporto parametri** tramite `params:`
4. **Fallback automatico** alle traduzioni di base
5. **Performance ottimizzate** per traduzioni frequenti

## Traduzioni per Lingua

### Italiano (it/validation.php)
```php
'opening_hours' => [
    'morning' => 'Mattina',
    'afternoon' => 'Pomeriggio',
    'morning_before_afternoon' => 'Per :day, l\'orario di chiusura mattina deve essere precedente all\'apertura pomeridiana.',
    'missing_closing_time' => 'Se specifichi l\'orario di apertura :day :session, devi specificare anche quello di chiusura.',
    'missing_opening_time' => 'Se specifichi l\'orario di chiusura :day :session, devi specificare anche quello di apertura.',
    'opening_before_closing' => 'L\'orario di apertura :day :session deve essere precedente a quello di chiusura.',
],
```

### Inglese (en/validation.php)
```php
'opening_hours' => [
    'morning' => 'Morning',
    'afternoon' => 'Afternoon',
    'morning_before_afternoon' => 'For :day, morning closing time must be before afternoon opening time.',
    'missing_closing_time' => 'If you specify :day :session opening time, you must also specify closing time.',
    'missing_opening_time' => 'If you specify :day :session closing time, you must also specify opening time.',
    'opening_before_closing' => 'The :day :session opening time must be before closing time.',
],
```

### Tedesco (de/validation.php)
```php
'opening_hours' => [
    'morning' => 'Vormittag',
    'afternoon' => 'Nachmittag',
    'morning_before_afternoon' => 'Für :day muss die Vormittags-Schließzeit vor der Nachmittags-Öffnungszeit liegen.',
    'missing_closing_time' => 'Wenn Sie :day :session Öffnungszeit angeben, müssen Sie auch die Schließzeit angeben.',
    'missing_opening_time' => 'Wenn Sie :day :session Schließzeit angeben, müssen Sie auch die Öffnungszeit angeben.',
    'opening_before_closing' => 'Die :day :session Öffnungszeit muss vor der Schließzeit liegen.',
],
```

## Parametri Dinamici

### Parametri Supportati
- `:day` - Nome del giorno localizzato (es: "Lunedì", "Monday", "Montag")
- `:session` - Sessione localizzata (es: "mattina", "morning", "Vormittag")

### Esempio di Utilizzo
```php
// Input: day = "Monday", session = "morning"
// Output IT: "Per Monday, l'orario di chiusura mattina deve essere..."
// Output EN: "For Monday, morning closing time must be..."
// Output DE: "Für Monday muss die Vormittags-Schließzeit..."
```

## Best Practices Implementate

### Struttura File
1. **Strict types** declaration in tutti i file
2. **Array syntax breve** `[]` invece di `array()`
3. **Struttura gerarchica** con sezioni logiche
4. **Naming consistente** tra le lingue

### Localizzazione
1. **Nessuna stringa hardcoded** nel codice PHP
2. **Traduzioni complete** per tutte le lingue supportate
3. **Parametri dinamici** per personalizzazione messaggi
4. **Terminologia appropriata** per dominio medico

### Code Quality
1. **TransTrait** per performance e consistenza
2. **Parametri tipizzati** per sicurezza
3. **Messaggi user-friendly** e informativi
4. **Struttura scalabile** per nuove validazioni

## Estensibilità

### Aggiunta Nuove Validazioni
Per aggiungere nuove validazioni agli orari di apertura:

1. **Aggiungere chiave** in tutti e tre i file validation.php
2. **Implementare logica** in OpeningHoursRule.php
3. **Utilizzare TransTrait** per accedere alle traduzioni
4. **Testare** in tutte le lingue

### Aggiunta Nuove Lingue
Per supportare una nuova lingua (es: francese):

1. **Creare** `Modules/UI/lang/fr/validation.php`
2. **Tradurre** tutti i messaggi appropriatamente
3. **Testare** la validazione nella nuova lingua
4. **Aggiornare** documentazione

## Testing Multilingua

### Test per Ogni Lingua
```php
// Test italiano
App::setLocale('it');
$rule = new OpeningHoursRule();
// Verificare messaggi in italiano

// Test inglese
App::setLocale('en');
$rule = new OpeningHoursRule();
// Verificare messaggi in inglese

// Test tedesco
App::setLocale('de');
$rule = new OpeningHoursRule();
// Verificare messaggi in tedesco
```

### Validazione Parametri
Verificare che i parametri `:day` e `:session` vengano sostituiti correttamente in tutte le lingue.

## Benefici della Implementazione

### Per gli Utenti
- **Messaggi nella lingua nativa** per migliore comprensione
- **Terminologia medica appropriata** per ogni cultura
- **User experience coerente** in tutte le lingue

### Per il Team di Sviluppo
- **Codice pulito** senza stringhe hardcoded
- **Manutenibilità migliorata** delle traduzioni
- **Scalabilità** per nuove lingue
- **Conformità** alle best practices Laravel

### Per il Progetto
- **Supporto internazionale** completo
- **Professionalità** nell'approccio multilingua
- **Facilità di espansione** in nuovi mercati

## Collegamenti
- [Opening Hours Rule](../../../app/Rules/OpeningHoursRule.php)
- [TransTrait Documentation](../../xot/docs/trans_trait.md)
- [Opening Hours Field](./opening_hours_field.md)
- [Localization Guidelines](./localization_guidelines.md)

*Implementazione completata: gennaio 2025*


<a id="validation-files-multilingua-74e41b7c8f"></a>

## validation files multilingua

Fonte `validation_files_multilingua.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "validation files multilingua"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "validation files multilingua"
issues: []
discussions: []
status: draft
~~~

</details>

# File Validation Multilingua - Modulo UI

## Panoramica

I file `validation.php` contengono i messaggi di validazione specifici del modulo UI e devono esistere per tutte le lingue supportate dal progetto <nome progetto>.

## Struttura File Validation

### File Creati/Aggiornati
- `Modules/UI/lang/it/validation.php` ✅ (esistente, aggiornato)
- `Modules/UI/lang/en/validation.php` ✅ (creato)
- `Modules/UI/lang/de/validation.php` ✅ (creato)
- `Modules/UI/lang/it/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/en/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/de/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)

### Contenuto Standardizzato

Ogni file contiene la sezione `opening_hours` con:

```php
return [
    'opening_hours' => [
        'morning' => 'Mattina|Morning|Vormittag',
        'afternoon' => 'Pomeriggio|Afternoon|Nachmittag',
        'morning_before_afternoon' => 'Messaggio localizzato per sequenza orari',
        'missing_closing_time' => 'Messaggio per orario chiusura mancante',
        'missing_opening_time' => 'Messaggio per orario apertura mancante',
        'opening_before_closing' => 'Messaggio per validazione apertura/chiusura',
    ],
];
```

## Integrazione con TransTrait

### Utilizzo nel Codice
La classe `OpeningHoursRule` ora utilizza il `TransTrait` per accedere alle traduzioni:

```php
use Modules\Xot\Filament\Traits\TransTrait;

class OpeningHoursRule implements ValidationRule
{
    use TransTrait;

    // Utilizzo nelle validazioni
    $fail(static::trans('validation.opening_hours.morning_before_afternoon', params: [
        'day' => $dayLabel
    ]));
}
```

### Vantaggi del TransTrait
1. **Namespace automatico** del modulo corrente
2. **Sintassi semplificata** rispetto a `__('ui::...')`
3. **Supporto parametri** tramite `params:`
4. **Fallback automatico** alle traduzioni di base
5. **Performance ottimizzate** per traduzioni frequenti

## Traduzioni per Lingua

### Italiano (it/validation.php)
```php
'opening_hours' => [
    'morning' => 'Mattina',
    'afternoon' => 'Pomeriggio',
    'morning_before_afternoon' => 'Per :day, l\'orario di chiusura mattina deve essere precedente all\'apertura pomeridiana.',
    'missing_closing_time' => 'Se specifichi l\'orario di apertura :day :session, devi specificare anche quello di chiusura.',
    'missing_opening_time' => 'Se specifichi l\'orario di chiusura :day :session, devi specificare anche quello di apertura.',
    'opening_before_closing' => 'L\'orario di apertura :day :session deve essere precedente a quello di chiusura.',
],
```

### Inglese (en/validation.php)
```php
'opening_hours' => [
    'morning' => 'Morning',
    'afternoon' => 'Afternoon',
    'morning_before_afternoon' => 'For :day, morning closing time must be before afternoon opening time.',
    'missing_closing_time' => 'If you specify :day :session opening time, you must also specify closing time.',
    'missing_opening_time' => 'If you specify :day :session closing time, you must also specify opening time.',
    'opening_before_closing' => 'The :day :session opening time must be before closing time.',
],
```

### Tedesco (de/validation.php)
```php
'opening_hours' => [
    'morning' => 'Vormittag',
    'afternoon' => 'Nachmittag',
    'morning_before_afternoon' => 'Für :day muss die Vormittags-Schließzeit vor der Nachmittags-Öffnungszeit liegen.',
    'missing_closing_time' => 'Wenn Sie :day :session Öffnungszeit angeben, müssen Sie auch die Schließzeit angeben.',
    'missing_opening_time' => 'Wenn Sie :day :session Schließzeit angeben, müssen Sie auch die Öffnungszeit angeben.',
    'opening_before_closing' => 'Die :day :session Öffnungszeit muss vor der Schließzeit liegen.',
],
```

## Parametri Dinamici

### Parametri Supportati
- `:day` - Nome del giorno localizzato (es: "Lunedì", "Monday", "Montag")
- `:session` - Sessione localizzata (es: "mattina", "morning", "Vormittag")

### Esempio di Utilizzo
```php
// Input: day = "Monday", session = "morning"
// Output IT: "Per Monday, l'orario di chiusura mattina deve essere..."
// Output EN: "For Monday, morning closing time must be..."
// Output DE: "Für Monday muss die Vormittags-Schließzeit..."
```

## Best Practices Implementate

### Struttura File
1. **Strict types** declaration in tutti i file
2. **Array syntax breve** `[]` invece di `array()`
3. **Struttura gerarchica** con sezioni logiche
4. **Naming consistente** tra le lingue

### Localizzazione
1. **Nessuna stringa hardcoded** nel codice PHP
2. **Traduzioni complete** per tutte le lingue supportate
3. **Parametri dinamici** per personalizzazione messaggi
4. **Terminologia appropriata** per dominio medico

### Code Quality
1. **TransTrait** per performance e consistenza
2. **Parametri tipizzati** per sicurezza
3. **Messaggi user-friendly** e informativi
4. **Struttura scalabile** per nuove validazioni

## Estensibilità

### Aggiunta Nuove Validazioni
Per aggiungere nuove validazioni agli orari di apertura:

1. **Aggiungere chiave** in tutti e tre i file validation.php
2. **Implementare logica** in OpeningHoursRule.php
3. **Utilizzare TransTrait** per accedere alle traduzioni
4. **Testare** in tutte le lingue

### Aggiunta Nuove Lingue
Per supportare una nuova lingua (es: francese):

1. **Creare** `Modules/UI/lang/fr/validation.php`
2. **Tradurre** tutti i messaggi appropriatamente
3. **Testare** la validazione nella nuova lingua
4. **Aggiornare** documentazione

## Testing Multilingua

### Test per Ogni Lingua
```php
// Test italiano
App::setLocale('it');
$rule = new OpeningHoursRule();
// Verificare messaggi in italiano

// Test inglese
App::setLocale('en');
$rule = new OpeningHoursRule();
// Verificare messaggi in inglese

// Test tedesco
App::setLocale('de');
$rule = new OpeningHoursRule();
// Verificare messaggi in tedesco
```

### Validazione Parametri
Verificare che i parametri `:day` e `:session` vengano sostituiti correttamente in tutte le lingue.

## Benefici della Implementazione

### Per gli Utenti
- **Messaggi nella lingua nativa** per migliore comprensione
- **Terminologia medica appropriata** per ogni cultura
- **User experience coerente** in tutte le lingue

### Per il Team di Sviluppo
- **Codice pulito** senza stringhe hardcoded
- **Manutenibilità migliorata** delle traduzioni
- **Scalabilità** per nuove lingue
- **Conformità** alle best practices Laravel

### Per il Progetto
- **Supporto internazionale** completo
- **Professionalità** nell'approccio multilingua
- **Facilità di espansione** in nuovi mercati

## Collegamenti
- [Opening Hours Rule](../../../app/Rules/OpeningHoursRule.php)
- [TransTrait Documentation](../../Xot/docs/trans_trait.md)
- [Opening Hours Field](./opening_hours_field.md)
- [Localization Guidelines](./localization_guidelines.md)

*Implementazione completata: gennaio 2025*
