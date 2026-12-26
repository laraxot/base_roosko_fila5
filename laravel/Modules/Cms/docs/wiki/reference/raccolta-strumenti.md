---
title: "Cms · Strumenti"
type: reference
qmd: "Cms Strumenti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Cms · Strumenti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [bashscripts script location](#bashscripts-script-location-fac492f8b6) · `bashscripts-script-location.md`
- [chaos readiness toolkit](#chaos-readiness-toolkit-f56e15c882) · `chaos-readiness-toolkit.md`
- [configuration](#configuration-ab78ec9b49) · `configuration.md`
- [git conflict resolution 2026 07 31](#git-conflict-resolution-c07f1dea9b) · `git-conflict-resolution.md`
- [git conflicts list](#git-conflicts-list-069505b2cc) · `git-conflicts-list.md`
- [git conflicts resolution impact](#git-conflicts-resolution-impact-38c5ae831e) · `git-conflicts-resolution-impact.md`
- [Agenti: wiki Cms](#agents-5697e42d78) · `llm-wiki/AGENTS.md`
- [localization setup](#localization-setup-69bb19b765) · `localization/localization-setup.md`
- [mcp configuration](#mcp-configuration-c715fd125d) · `mcp-configuration.md`
- [mcp server recommended](#mcp-server-recommended-f8a928a871) · `mcp-server-recommended.md`
- [mcp ui ux](#mcp-ui-ux-147c41118b) · `mcp-ui-ux.md`
- [mcp server recommended](#mcp-server-recommended-1a40b1adf4) · `mcp_server_recommended.md`
- [No AI/tool scaffold directories in module tree](#no-ai-tool-scaffold-dirs-00691c6c10) · `no-ai-tool-scaffold-dirs.md`
- [Regole per i prompt di Cms](#prompt-rules-link-71d9abed53) · `prompt-rules-link.md`
- [01](#01-02b0eb4941) · `prompts/01.md`
- [Prompt 02 — Filament layout Cms head/foot](#02-d7a6c3b25b) · `prompts/02.md`
- [debugbar](#debugbar-9b006de2c5) · `prompts/debugbar.md`
- [wcag](#wcag-4231407abc) · `prompts/wcag.md`
- [QMD Setup — Module Cms](#qmd-setup-aae4857211) · `qmd-setup.md`
- [script placement governance](#script-placement-governance-e365e4abcd) · `script-placement-governance.md`
- [script placement rules](#script-placement-rules-96f053d88f) · `script-placement-rules.md`
- [script placement rules](#script-placement-rules-470ac814ce) · `script_placement_rules.md`
- [Taste-Skill Config — CMS Homepage](#taste-skill-config-48fd19f45d) · `taste-skill-config.md`
- [Agenti: wiki Cms](#agents-254792b8f5) · `wiki/AGENTS.md`
- [git merge conflict inventory 2026 04 28](#git-merge-conflict-inventory-537ef5e8b0) · `wiki/troubleshooting/git-merge-conflict-inventory.md`
- [git merge](#git-merge-e594136512) · `wiki/troubleshooting/git-merge.md`

<a id="bashscripts-script-location-fac492f8b6"></a>

## bashscripts script location

Fonte `bashscripts-script-location.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bashscripts script location"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bashscripts script location"
issues: []
discussions: []
status: draft
~~~

</details>

# Bashscripts Script Location

Gli script eseguibili o di supporto operativo non devono stare dentro `Modules/Cms/`.

Regola pratica:
- file PHP/Bash/Python usati come script manuali o di automazione vanno in `laravel/bashscripts/`
- usare una sottocartella tematica, per esempio `laravel/bashscripts/cms/`
- nei moduli devono restare solo codice applicativo, config, migration, test e documentazione

Caso concreto corretto il 2026-03-12:
- `Modules/Cms/generate_test_data.php` era nel posto sbagliato
- la collocazione corretta e riallineata ai progetti gemelli è `laravel/bashscripts/cms/generate_test_data.php`

Riferimenti:
- [Bashscripts Location Policy](../../Xot/docs/bashscripts-location-policy.md)


<a id="chaos-readiness-toolkit-f56e15c882"></a>

## chaos readiness toolkit

Fonte `chaos-readiness-toolkit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "chaos readiness toolkit"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "chaos readiness toolkit"
issues: []
discussions: []
status: draft
~~~

</details>

# Chaos Readiness Toolkit - CMS

## Runner

```bash
bashscripts/quality/chaos-readiness-check.sh --tenant=laravelpizza
```

## Focus CMS

1. JSON pages/sections parseable.
2. `data.view` risolvibile su namespace noti (`pub_theme::`, `cms::`, `ui::`).
3. Presenza pagine baseline: `home.json`, `events.json`, `events/view.json`.

## Hardening applicato

- Footer section JSON riparata e normalizzata:
  - `config/local/laravelpizza/database/content/sections/footer.json`
- Fallback contact block view aggiunta:
  - `Themes/Meetup/resources/views/components/blocks/contact/main.blade.php`

## Uso in incident

1. Eseguire script.
2. Se `FAIL`, correggere prima JSON/view mapping.
3. Se `WARN`, aprire remediation task con file e linea.


<a id="configuration-ab78ec9b49"></a>

## configuration

Fonte `configuration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "configuration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "configuration"
issues: []
discussions: []
status: draft
~~~

</details>

# Configurazione

Questo documento descrive le opzioni di configurazione disponibili per il modulo CMS.

## File di Configurazione

Il file di configurazione principale è `config/cms.php`. Tutte le opzioni possono essere sovrascritte tramite variabili d'ambiente.

## Opzioni Principali

### Cache

```php
'cache' => [
    // Abilita/disabilita la cache
    'enabled' => env('CMS_CACHE_ENABLED', true),

    // Tempo di vita della cache in secondi
    'ttl' => env('CMS_CACHE_TTL', 3600),

    // Driver della cache
    'driver' => env('CMS_CACHE_DRIVER', 'redis'),

    // Prefisso per le chiavi di cache
    'prefix' => env('CMS_CACHE_PREFIX', 'cms'),
],
```

### Media

```php
'media' => [
    // Disco di storage predefinito
    'disk' => env('CMS_MEDIA_DISK', 'public'),

    // Tipi di file permessi
    'allowed_types' => [
        'jpg', 'jpeg', 'png', 'gif', 'pdf',
        'doc', 'docx', 'xls', 'xlsx',
    ],

    // Dimensione massima in KB
    'max_size' => env('CMS_MEDIA_MAX_SIZE', 10240),

    // Conversioni automatiche
    'conversions' => [
        'thumb' => [
            'width' => 100,
            'height' => 100,
            'fit' => 'crop',
        ],
        'preview' => [
            'width' => 400,
            'height' => 300,
            'fit' => 'contain',
        ],
    ],
],
```

### API

```php
'api' => [
    // Prefisso per le route API
    'prefix' => env('CMS_API_PREFIX', 'api/cms'),

    // Middleware predefiniti
    'middleware' => [
        'api',
        'auth:sanctum',
    ],

    // Rate limiting
    'throttle' => [
        'enabled' => true,
        'attempts' => 60,
        'minutes' => 1,
    ],
],
```

### Database

```php
'database' => [
    // Prefisso per le tabelle
    'prefix' => env('CMS_DB_PREFIX', 'cms_'),

    // Connection predefinita
    'connection' => env('CMS_DB_CONNECTION', null),

    // Soft deletes
    'soft_deletes' => true,
],
```

### Views

```php
'views' => [
    // Namespace predefinito
    'namespace' => 'cms',

    // Path delle views
    'path' => resource_path('views/vendor/cms'),

    // Cache delle views
    'cache' => [
        'enabled' => env('CMS_VIEW_CACHE', true),
        'path' => storage_path('framework/views'),
    ],
],
```

## Personalizzazione

### Override delle Configurazioni

Per sovrascrivere le configurazioni predefinite:

1. Pubblicare il file di configurazione:
```bash
php artisan vendor:publish --tag=cms-config
```

2. Modificare il file `config/cms.php`

3. Utilizzare variabili d'ambiente nel `.env`

### Estensione delle Configurazioni

Per estendere le configurazioni esistenti:

```php
Config::set('cms.custom_option', [
    'key' => 'value',
]);
```

## Validazione

`Modules\Cms\Support\ConfigValidator` **non esiste** (religione no `app/Support`).
Lo schema pagina pubblica passa da `BuildPageSchemaAction` (`app/Actions/`).
Vedi [no-app-support-queueable-actions](../concepts/no-app-support-queueable-actions.md).

## Collegamenti

- [Installazione](installation.md)
- [Architettura](raccolta-architettura.md#architecture-177dd4024e)
- [API](api.md)
- [Cache](cache.md)

## Collegamenti tra versioni di configuration.md
* [configuration.md](docs/configuration.md)
* [configuration.md](laravel/modules/xot/docs/configuration.md)
* [configuration.md](laravel/modules/cms/docs/configuration.md)


<a id="git-conflict-resolution-c07f1dea9b"></a>

## git conflict resolution 2026 07 31

Fonte `git-conflict-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "git conflict resolution 2026 07 31"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "git conflict resolution 2026 07 31"
issues: []
discussions: []
status: draft
~~~

</details>

# Audit collisioni Git committate in bashscripts

Risoluzione deterministica per singolo blocco: lato non vuoto, superset, metadata `updated` più recente, quindi HEAD come spareggio conservativo.

| File | Blocchi | Decisioni | SHA-256 prima → dopo |
|---|---:|---|---|
| `laravel/Modules/Cms/docs/wiki/_archive/filament-4x-compatibility.md` | 1 | shorter_tiebreak=1 | `ad4d86c76511` → `81b15ed04b66` |


<a id="git-conflicts-list-069505b2cc"></a>

## git conflicts list

Fonte `git-conflicts-list.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "git conflicts list"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "git conflicts list"
issues: []
discussions: []
status: draft
~~~

</details>

# Git Conflicts List

## Files with unresolved conflicts

| File | Status | Notes |
|------|--------|-------|
| `database/seeders/CmsMassSeeder.php` | RESOLVED | Conflict markers removed manually |

## Resolution date: 2026-04-22

## How to resolve conflicts

When resolving git conflicts manually:

1. **Understand both versions** - Read HEAD (incoming) vs working tree
2. **Keep the cleaner code** - Prefer readable Italian comments over emojis
3. **Test after resolving** - Run seeder to verify
4. **Commit resolution** - Never leave conflict markers

## This file

Updated: 2026-04-22


<a id="git-conflicts-resolution-impact-38c5ae831e"></a>

## git conflicts resolution impact

Fonte `git-conflicts-resolution-impact.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "git conflicts resolution impact"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "git conflicts resolution impact"
issues: []
discussions: []
status: draft
~~~

</details>

# Impatto Risoluzione Conflitti Git - Modulo Cms

## Data: [DATE]

## Contesto
Il modulo Cms è stato coinvolto indirettamente nella risoluzione di conflitti Git che hanno interessato moduli correlati. Questo documento analizza l'impatto e le implicazioni per il sistema di gestione contenuti.

## Conflitti Risolti (Indiretti)

### 1. Modulo Geo (Correlato)
**Impatto su Cms**:
- ✅ Funzionalità di mappe mantenute
- ✅ Integrazione con indirizzi funzionante
- ✅ Traduzioni coerenti per contenuti geografici

### 2. Tema Two (Correlato)
**Impatto su Cms**:
- ✅ Stati utente funzionanti per moderazione contenuti
- ✅ Badge colorati corretti per stati contenuti
- ✅ Traduzioni coerenti per interfaccia utente

## Impatto su Funzionalità Cms

### 1. Gestione Contenuti
- ✅ Creazione/modifica contenuti mantenuta
- ✅ Sistema di blocchi funzionante
- ✅ Gestione pagine e sezioni operativa

### 2. Integrazione Filament
- ✅ Resources Cms funzionanti
- ✅ Widget di registrazione operativo
- ✅ Form personalizzati mantenuti

### 3. Traduzioni Contenuti
- ✅ Traduzioni contenuti coerenti
- ✅ Gestione multilingua funzionante
- ✅ Localizzazione mantenuta

## Lezioni Apprese per Cms

### 1. Gestione Dipendenze
**Problema**: Conflitti in moduli correlati possono impattare Cms
**Soluzione**:
- Monitorare sempre i moduli correlati (Geo, User)
- Testare integrazioni dopo risoluzioni
- Documentare dipendenze cross-modulo

### 2. Traduzioni Contenuti
**Problema**: Inconsistenze nei file di traduzione
**Soluzione**:
- Standardizzare struttura traduzioni contenuti
- Usare sempre `declare(strict_types=1);`
- Evitare duplicazioni di chiavi

### 3. Integrazione Filament
**Problema**: Conflitti in risorse Filament
**Soluzione**:
- Seguire sempre convenzioni XotBase
- Mantenere coerenza tra moduli
- Testare integrazioni cross-modulo

## Best Practices per Cms

### 1. Gestione Contenuti
```php
// SEMPRE verificare dipendenze
use Modules\Geo\Models\Address;
use Modules\Xot\Contracts\UserContract;

// SEMPRE usare tipizzazione rigorosa
declare(strict_types=1);

// SEMPRE gestire contenuti in modo sicuro
use function Safe\json_decode;
```

### 2. Traduzioni Contenuti
```php
// SEMPRE struttura coerente
return [
    'content' => [
        'label' => 'Contenuto',
        'type' => 'text',
    ],
];

// MAI duplicazioni
// MAI chiavi mancanti
// SEMPRE declare(strict_types=1);
```

### 3. Integrazione Filament
```php
// SEMPRE estendere classi base Xot
class PageResource extends XotBaseResource
{
    // SEMPRE seguire convenzioni
    protected static ?string $navigationGroup = "Cms";
}
```

## Verifiche Post-Correzione

### 1. Test Integrazione
```bash
# Test modulo Cms
php artisan test --filter=Cms

# Test integrazione con Geo
php artisan test --filter=Geo

# Test integrazione con User
php artisan test --filter=User
```

### 2. Validazione PHPStan
```bash
./vendor/bin/phpstan analyze Modules/Cms --level=9
```

### 3. Controllo Traduzioni
```bash
php artisan lang:check
```

## Impatto su Cms

### 1. Funzionalità Mantenute
- ✅ Gestione pagine e contenuti
- ✅ Sistema di blocchi
- ✅ Gestione sezioni
- ✅ Integrazione mappe
- ✅ Sistema notifiche

### 2. Miglioramenti Applicati
- ✅ Codice più pulito
- ✅ Traduzioni coerenti
- ✅ Errori PHPStan risolti
- ✅ Documentazione aggiornata

### 3. Stabilità Sistema
- ✅ Nessun conflitto rimanente
- ✅ Dipendenze funzionanti
- ✅ Integrazioni testate

## Documentazione Correlata

### Moduli Correlati
- [Geo Conflict Resolution](../../../../Geo/docs/wiki/reference/raccolta-diagnostica.md#conflict-resolution-a4141ba3a2)
- [User Theme Conflicts](../../../../User/docs/wiki/reference/raccolta-interfaccia.md#theme-translation-conflicts-resolution-eea0e8dd3f)
- [Xot Git Conflicts](../../xot/project_docs/git-conflicts-resolution-[date].md)

### Documentazione Cms
- [Content Management](raccolta-funzionalita-parte-b.md#content-management-3600db2496)
- [Filament Integration](raccolta-interfaccia-parte-b.md#filament-integration-565a2b0d77)
- [Architecture](raccolta-architettura.md#architecture-177dd4024e)

## Note per Sviluppatori Cms

### 1. Prevenzione Conflitti
- **Sempre** fare pull prima di modifiche
- **Sempre** testare integrazioni con moduli correlati
- **Sempre** verificare traduzioni contenuti
- **Sempre** documentare modifiche

### 2. Manutenzione
- **Sempre** aggiornare documentazione correlata
- **Sempre** testare funzionalità cross-modulo
- **Sempre** verificare PHPStan
- **Sempre** controllare traduzioni contenuti

### 3. Qualità Codice
- **Sempre** seguire convenzioni Laraxot
- **Sempre** usare tipizzazione rigorosa
- **Sempre** gestire contenuti in modo sicuro
- **Sempre** testare in ambiente di sviluppo

## Checklist Post-Correzione

- [x] Tutti i conflitti Git risolti
- [x] Integrazioni con moduli correlati testate
- [x] Traduzioni contenuti coerenti
- [x] PHPStan passa senza errori
- [x] Funzionalità Cms mantenute
- [x] Documentazione aggiornata
- [x] Collegamenti bidirezionali creati

## Collegamenti Correlati

### Documentazione Moduli
- [Geo Conflict Resolution](../../../../Geo/docs/wiki/reference/raccolta-diagnostica.md#conflict-resolution-a4141ba3a2)
- [User Theme Conflicts](../../../../User/docs/wiki/reference/raccolta-interfaccia.md#theme-translation-conflicts-resolution-eea0e8dd3f)
- [Xot Git Conflicts](../../xot/project_docs/git-conflicts-resolution-[date].md)

### Documentazione Cms
- [Content Management](raccolta-funzionalita-parte-b.md#content-management-3600db2496)
- [Filament Integration](raccolta-interfaccia-parte-b.md#filament-integration-565a2b0d77)
- [Architecture](raccolta-architettura.md#architecture-177dd4024e)

---

**Ultimo aggiornamento**: [DATE]
**Autore**: Sistema di correzione automatica
**Stato**: ✅ Completato


<a id="agents-5697e42d78"></a>

## Agenti: wiki Cms

Fonte `llm-wiki/AGENTS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agenti: wiki Cms"
type: reference
created: 2026-09-26
updated: 2026-12-16
~~~

</details>

# AGENTS.md — wiki Cms

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../../../../docs/project/llm-wiki-qmd-workflow.md).

Conserva le fonti grezze in `docs/raw/`. Aggiorna la wiki locale con riferimenti verificabili, frontmatter YAML e collegamenti agli indici.


<a id="localization-setup-69bb19b765"></a>

## localization setup

Fonte `localization/localization-setup.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "localization setup"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "localization setup"
issues: []
discussions: []
status: draft
~~~

</details>

# Configurazione della Localizzazione

## Pacchetto mcamara/laravel-localization

Il progetto utilizza il pacchetto `mcamara/laravel-localization` per gestire la localizzazione e gli URL multilingua.

## Configurazione corretta

### 1. File .env

Il file `.env` deve contenere la configurazione della locale predefinita:

```env
APP_LOCALE=it
APP_FALLBACK_LOCALE=en
```

### 2. File config/laravellocalization.php

**IMPORTANTE**: Ogni locale definita in `APP_LOCALE` DEVE essere presente nell'array `supportedLocales` del file `config/laravellocalization.php`:

```php
'supportedLocales' => [
    'it' => [
        'name' => 'Italian',
        'script' => 'Latn',
        'native' => 'italiano',
        'regional' => 'it_IT',
    ],
    'en' => [
        'name' => 'English',
        'script' => 'Latn',
        'native' => 'English',
        'regional' => 'en_GB',
    ],
    // Altre lingue supportate...
],
```

### 3. Aggiungere una nuova lingua

Per aggiungere una nuova lingua al progetto:

1. Aggiungerla all'array `supportedLocales` in `config/laravellocalization.php`
2. Creare i file di traduzione corrispondenti in `resources/lang/{locale}/`
3. Eseguire `php artisan config:clear` per aggiornare la cache

## Errori comuni

### UnsupportedLocaleException

Se si riceve l'errore:

```
Mcamara\LaravelLocalization\Exceptions\UnsupportedLocaleException
Laravel default locale is not in the supportedLocales array.
```

Significa che la locale predefinita configurata in `APP_LOCALE` non è presente nell'array `supportedLocales`.

**Soluzione**:
1. Verificare il valore di `APP_LOCALE` nel file `.env`
2. Assicurarsi che questa locale sia presente nell'array `supportedLocales` in `config/laravellocalization.php`
3. Eseguire `php artisan config:clear` dopo ogni modifica

## Best Practices

1. **Convenzioni di naming**:
   - Utilizzare codici lingua standard ISO (`it`, `en`, `es`, ecc.)
   - Mantenere coerenza nelle chiavi di traduzione

2. **Organizzazione file**:
   - Suddividere le traduzioni per modulo
   - Utilizzare namespace gerarchici nelle chiavi

3. **URL localizzati**:
   - Seguire sempre lo schema `/{locale}/{path}`
   - Usare i metodi del pacchetto per generare URL
   - Verificare che tutti i link includano il prefisso della lingua


<a id="mcp-configuration-c715fd125d"></a>

## mcp configuration

Fonte `mcp-configuration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "mcp configuration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp configuration"
issues: []
discussions: []
status: draft
~~~

</details>

# MCP Server Configuration - Cms Module


**Status**: ✅ Configured
**MCP Servers**: Asana, ClickUp, Filesystem, Database, Redmine (Planned)

---

## 📋 Overview

The Cms module's MCP configuration enables AI assistants to interact with:
- **Asana Work Graph** - Task and project management
- **ClickUp Workspace** - Advanced task workflows and time tracking
- **Redmine** - Project management (planned, requires self-hosted instance)
- **Filesystem** - Direct file access
- **Database** - SQLite queries for data inspection

---

## 🔧 Configuration

### Active MCP Servers

```json
{
  "mcpServers": {
    "asana": {
      "command": "npx",
      "args": ["mcp-remote", "https://mcp.asana.com/sse"],
      "description": "Asana Work Graph integration"
    },
    "clickup": {
      "command": "npx",
      "args": ["-y", "mcp-remote", "https://mcp.clickup.com/mcp"],
      "description": "ClickUp workspace integration"
    },
    "filesystem": {
      "command": "npx",
      "args": ["-y", "@modelcontextprotocol/server-filesystem", "./laravel"],
      "description": "Access to Cms module files"
    },
    "database": {
      "command": "npx",
      "args": ["-y", "@bytebase/dbhub"],
      "env": {
        "DATABASE_URL": "sqlite://./laravel/database/database.sqlite"
      },
      "description": "SQLite database queries"
    }
  }
}
```

---

## 🚀 Usage Examples

### Asana Integration
```bash
# Create task
"Create task in 'LaravelPizza - Cms Module' project: 'Complete blocks system implementation'"

# Update status
"Update task 'Implement page versioning' status to 'In Progress'"

# Log time
"Log 4 hours on task 'Complete blocks system implementation'"
```

### ClickUp Integration
```bash
# Create task
"Create task in 'Cms Development' space: 'Complete blocks system implementation'"

# Update status
"Update task 'Implement page versioning' status to 'In Progress'"

# Log time
"Log 4 hours on task 'Complete blocks system implementation'"
```

### Redmine Integration (Planned)
```bash
# Create issue
"Create issue in project 'Cms Module': task 'Complete blocks system implementation' (Priority: High)"
```

---

## 📊 MCP Servers Comparison

| Server | Status | Auth | Best For |
|--------|--------|------|----------|
| **Asana** | ✅ Active | OAuth | Established workflows |
| **ClickUp** | ✅ Active | OAuth | Time tracking, reports |
| **Redmine** | 🔄 Planned | API Key | Self-hosted, custom workflows |
| **Filesystem** | ✅ Active | N/A | Direct file access |
| **Database** | ✅ Active | N/A | Schema inspection |

---

## 📝 Best Practices

1. **Task Naming Convention**: Include module prefix `[Cms]`
2. **Tagging**: Use consistent tags across platforms
3. **Use Asana for**: Established workflows, team collaboration
4. **Use ClickUp for**: Time tracking, executive reports
5. **Use Redmine for**: Self-hosted requirements (when implemented)

---

## 📚 Related Documentation

- [Asana MCP Configuration](../../../../docs/mcp-asana-configuration.md)
- [ClickUp MCP Configuration](../../../../docs/mcp-clickup-configuration.md)
- [Redmine MCP Configuration](../../../../docs/mcp-redmine-configuration.md)
- [Cms Module Roadmap](./roadmap-[date].md)

---

## 🔄 Updates

- **[DATE]**: Added ClickUp support
- **[DATE]**: Planned Redmine integration
- **Servers Active**: 4 (Asana, ClickUp, Filesystem, Database)

---

**Module**: Cms (Content Management)
**MCP Version**: 2.0.0
**Last Review**: 31 Gennaio 2026


<a id="mcp-server-recommended-f8a928a871"></a>

## mcp server recommended

Fonte `mcp-server-recommended.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "mcp server recommended"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp server recommended"
issues: []
discussions: []
status: draft
~~~

</details>

# MCP Server Consigliati per il Modulo Cms

## Scopo del Modulo
Gestione contenuti, pagine, menu e asset digitali del sito.

## Server MCP Consigliati
- `filesystem`: Per gestione asset, immagini, file e media.
- `fetch`: Per integrazione con API esterne (es. import/export contenuti).
- `memory`: Per caching temporaneo dei contenuti durante l'editing.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}
```

## Note
- Estendi la configurazione se il CMS gestisce workflow avanzati o automazioni.


<a id="mcp-ui-ux-147c41118b"></a>

## mcp ui ux

Fonte `mcp-ui-ux.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "mcp ui ux"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp ui ux"
issues: []
discussions: []
status: draft
~~~

</details>

# MCP Servers per UI/UX - Modulo Cms


## Scopo

Il modulo Cms gestisce il rendering dei temi frontend (pub_theme) e la registrazione delle view/componenti Blade. Questo documento descrive come gli MCP UI/UX si integrano con il flusso Cms.

## Flusso Tema → MCP

1. `CmsServiceProvider` legge `pub_theme` da `XotData` (config tenant `xra.php`)
2. Registra view path, traduzioni e componenti Blade del tema attivo
3. Il tema usa Tailwind CSS v4 + Filament v5 + Vite per il build
4. Gli MCP UI/UX forniscono contesto per generare componenti compatibili

## MCP Rilevanti per il Modulo Cms

| MCP Server | Uso nel contesto Cms |
| --- | --- |
| flowbite | Generare layout, navbar, footer, hero sections per i temi |
| shadcn | Cercare e installare componenti da registry |
| daisyui | Generare pagine complete con qualità alta |

## Regole per Componenti Generati via MCP

- Output HTML va adattato a Blade (`<x-componente>` con slot)
- Le view vanno in `Themes/{ThemeName}/resources/views/`
- I componenti condivisi vanno in `Modules/UI/resources/views/components/ui/`
- Nessuna stringa hardcoded — usare file di traduzione del modulo
- Il build Vite del tema deve produrre `manifest.json` in `public_html/themes/{ThemeName}/dist/`

## Collegamenti

- [CmsServiceProvider](../../../app/Providers/CmsServiceProvider.php)
- [MCP UI/UX Tema Two](../../themes/two/docs/mcp-ui-ux.md)
- [MCP UI/UX Modulo UI](../../../laravel/modules/ui/docs/mcp-ui-ux.md)
- [Status MCP Progetto](../../../../docs/mcp-servers-status.md)


<a id="mcp-server-recommended-1a40b1adf4"></a>

## mcp server recommended

Fonte `mcp_server_recommended.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "mcp server recommended"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp server recommended"
issues: []
discussions: []
module: theme
topic: mcp_server_recommended
canonical: ../../../Themes/docs/shared-components/mcp-server-recommended.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/mcp-server-recommended.md


<a id="no-ai-tool-scaffold-dirs-00691c6c10"></a>

## No AI/tool scaffold directories in module tree

Fonte `no-ai-tool-scaffold-dirs.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "no ai tool scaffold dirs"
issues: []
discussions: []
title: No AI/tool scaffold directories in module tree
status: draft
~~~

</details>

# Perché queste cartelle non devono esistere qui

Regola canonica: [module-theme-root-cleanup.md — Rule 5](../../../../docs/wiki/rules/module-theme-root-cleanup.md).

Rimosse in questo modulo: `_docs/`, `scripts/`, `bashscripts/`, `docs/archive|archived|legacy|workbench/`, `.circleci/`, `.claude-audit/`, `tests/.claude-audit/`, `_bmad-output/`, `test-results/`, `.devcontainer/`, `.kilocode/`, `.kiro/`, `.ralph/` (dove presenti) e aggiunte al `.gitignore` di questo modulo.

**Perché**: questo modulo vive anche come repo Git indipendente (multi-repo); ogni agente/tool AI o pipeline CI che gira in quella root scrive lì la propria cache/scaffold locale (skill `.kiro/`, output `_bmad-output/`, stato `.ralph/`, audit `.claude-audit/`, log `test-results/`), ignorando che quella root è in realtà un sotto-albero del monorepo con le proprie convenzioni: `docs/` unica per la conoscenza riusabile, `bashscripts/` unica alla root del monorepo, `build/` unico per gli artefatti generati. Un secondo posto per la stessa categoria di contenuto è entropia, non struttura — se il tool lo rigenera, il `.gitignore` aggiornato lo tiene fuori dal tracking invece di doverlo ripulire ogni sessione.


<a id="prompt-rules-link-71d9abed53"></a>

## Regole per i prompt di Cms

Fonte `prompt-rules-link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Regole per i prompt di Cms"
type: reference
tags: [cms, prompts, xot]
created: 2026-09-26
updated: 2026-12-23
qmd: "Regole per i prompt di Cms Laraxot cms prompts xot"
issues:
  - "https://github.com/laraxot/base_predict_fila5/issues/221"
discussions:
  - "https://github.com/laraxot/base_predict_fila5/discussions/222"
~~~

</details>

# Regole per i prompt di Cms

Per distinguere i prompt su una riga dalle guide Markdown e riusare i controlli di qualità, consulta le [regole condivise di Xot](../../../../Xot/docs/wiki/reference/raccolta-strumenti.md#prompt-rules-29bc5668d4).


<a id="01-02b0eb4941"></a>

## 01

Fonte `prompts/01.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "01"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "01"
issues: []
discussions: []
status: draft
~~~

</details>

# 01

studia a fondo
https://www.berger.team/it/website/kinetisches-webdesign-bewegung-als-zentrales-designelement/
https://www.flaviobiscaldi.it/servizi/siti-web/siti-web-dinamici#:~:text=sito%20web%20dinamico-,Cosa%20sono%20i%20siti%20web%20dinamici,per%20la%20memorizzazione%20di%20dati.
https://www.evoluzioneinformatica.it/2026/02/web-design-immersivo-nel-2026-cose-e-perche-sta-cambiando-il-modo-di-progettare-i-siti/
https://www.visibilia.net/2025/01/a-cosa-servono-le-animazioni-web/
https://www.sparkinweb.com/post/micro-interazioni-sul-sito-quanto-sono-importanti/
https://hotel-webdesign.com/it/il-ruolo-dellanimazione-nel-web-design-5/
https://it.siteground.com/kb/sito-web-statico-vs-dinamico/
https://www.daimonart.it/differenza-tra-sito-statico-e-sito-dinamico/
https://gruppominelli.it/it/blog/come-riconoscere-un-sito-internet-fatto-bene-le-cose-da-tenere-in-considerazione-30
https://www.shellrent.com/blog/sito-web-dinamico-per-una-presenza-online-flessibile-e-interattiva/
https://interactiveanddesign.com/articolo/design-emozionale-tecniche-di-web-design-per-creare-connessione-e-fiducia
https://www.ed-vision.it/website-seo/le-10-caratteristiche-che-un-buon-sito-internet-deve-avere/
https://www.marcoloprete.it/accessibilita-per-i-siti-web-perche-e-importante-e-come-implementarla/
https://it.site123.com/learn/tendenze-di-progettazione-di-siti-web-che-devi-conoscere
https://www.gung.it/blog/accessibilita-web-cose-come-rendere-sito-conforme/
https://rispondoxte.it/guida-definitiva-su-come-creare-un-sito-web-efficace/
https://legalblink.it/post/legge-accessibilita-domande-e-risposte.html
https://www.veronicagentili.com/blog/le-5-regole-per-avere-un-sito-web-efficace-ed-attrattivo/
https://www.argemonya.it/lo-sviluppo-di-un-sito-internet-nella-tua-strategia-digitale/
https://www.inputcomm.it/regole-sito-web-efficace/
https://trepuntozero.pro/caratteristiche-sito-web-moderno-performante/
https://www.infobasic.it/differenza-tra-sito-web-statico-e-dinamico/
https://www.webnode.com/it/blog/cosa-si-intende-con-buon-web-design/
https://www.annafranchin.it/come-usare-lo-storytelling-visivo-per-valorizzare-il-tuo-sito-web/
https://shop.acconsento.click/accessibilita-digitale-una-guida-pratica-per-web-designer/
https://blog.insidecomunicazione.it/quali-caratteristiche-deve-avere-un-sito-web-oggi
https://sayagency.com/accessibilita-web-il-tuo-sito-rispetta-la-nuova-normativa/
https://www.gruppodigi.it/cms/it/servizi/articoli-seo/1008-sviluppo-siti-web-dinamici-come-ottimizzare-la-velocita-e-lindicizzazione
https://www.webheroes.it/blog/il-sito-web-non-e-un-mobile-perche-deve-evolversi-insieme-alla-tua-azienda/
https://maintainablecss.com/chapters/semantics/
https://www.w3schools.com/Html/html5_semantic_elements.asp
https://css-tricks.com/semantic-class-names/
https://robdodson.me/posts/css-semantics/

studia e aggiorna utilizzando gli indici e controllando la ridondanza e che non ci siano file duplicati nelle cartelle docs dentro i moduli e dentro i temi, le tue rules, le tue memories, le tue skills; utilizza BMAD e GSD

creati una checklist con i requisiti e mettiamoli come obbligatori per tutte le pagine del front office, inizia a controllare la nostra homepage

aggiorna, studia e migliora le tue docs, le tue rules, le tue memories, le tue skills; ricorda che dopo aver modificato un file devi controllarlo con phpstan, phpmd, phpinsights e pest; ricorda che questo task lo diamo a piu' agenti AI, percio' comportati di conseguenza e cerca di unire le forze con gli altri agenti AI; utilizza BMAD e GSD


<a id="02-d7a6c3b25b"></a>

## Prompt 02 — Filament layout Cms head/foot

Fonte `prompts/02.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Prompt 02 — Filament layout Cms head/foot"
type: operational_prompt
module: Cms
status: active
qmd: "filamentStyles filamentScripts cms head foot notifications filament 5 layout"
related:
  - ../bmad/filament-layout-styles-scripts.md
  - ../bmad/head-component-adoption-plan.md
~~~

</details>

# Prompt 02 — Filament layout obbligatorio

## Contratto (Filament 5.x)

Fonte: [Configuring your layout](https://filamentphp.com/docs/5.x/introduction/installation#configuring-your-layout).

1. `resources/views/components/head.blade.php` → **obbligatorio** `@filamentStyles` (prima di `@vite` CSS tema)
2. `resources/views/components/foot.blade.php` → **obbligatorio** `@filamentScripts` (dopo notifications, prima di `@vite` JS)
3. Notifications: solo `@livewire('notifications')` — **mai** dentro `@auth`

SSoT: [filament-layout-styles-scripts.md](../../bmad/filament-layout-styles-scripts.md)

## Gate

```bash
cd laravel && ./vendor/bin/pest Modules/Cms/tests/Unit/Views/FilamentLayoutDirectivesTest.php
```


<a id="debugbar-9b006de2c5"></a>

## debugbar

Fonte `prompts/debugbar.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "debugbar"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "debugbar"
issues: []
discussions: []
status: draft
~~~

</details>

# Debugbar

studia a fondo
https://github.com/fruitcake/laravel-debugbar
https://laravelmodules.com/docs/13/getting-started/introduction

come avrai capito il file laravel/composer.json deve essere minimo e fruitcake/laravel-debugbar deve essere installato dentro un modulo, in questo caso dentro il modulo Xot, percio' nel file laravel/Modules/Xot/composer.json

poi cerca di capire come mai non si vede la debugbar dentro l'indirizzo http://127.0.0.1:8000/it/tests/homepage , voglio vedere la debugbar ! trova la soluzione , la documenti, la implementi e controlli


<a id="wcag-4231407abc"></a>

## wcag

Fonte `prompts/wcag.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "wcag"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "wcag"
issues: []
discussions: []
status: draft
~~~

</details>

# Wcag

studia a fondo
https://www.w3.org/WAI/WCAG21/Techniques/html/H44
https://www.w3.org/WAI/WCAG21/Techniques/failures/F78
https://www.w3.org/WAI/WCAG21/Techniques/general/G195
https://www.w3.org/WAI/WCAG21/Techniques/html/H30
https://www.w3.org/WAI/WCAG21/Techniques/css/C8
https://www.w3.org/WAI/WCAG21/Techniques/failures/F78
https://www.w3.org/WAI/WCAG21/Techniques/general/G195
https://www.w3.org/WAI/WCAG21/Techniques/css/C38
https://www.w3.org/WAI/WCAG21/Techniques/general/G18
https://www.w3.org/WAI/WCAG21/Techniques/html/H98
https://www.w3.org/WAI/WCAG21/Techniques/aria/ARIA6
https://www.w3.org/WAI/WCAG21/Techniques/html/H44

poi aggiorna, studia e migliora le cartelle docs dentro i moduli e dentro i temi, poi aggiorna le tue rules, le tue memories e le tue skills

poi in questo progetto utilizziamo il tema Two

percio' dentro le cartelle laravel/Themes/Two/docs  devi scrivere come intendi risolvere i problemi di wcag del sito, poi devi creare una github issue e una github disccusion se esistono gia' interagisci con la github issue e la github discussion

ricordandoti che questo preciso prompt lo sto dando a piu' agenti ai , percio' ragiona


<a id="qmd-setup-aae4857211"></a>

## QMD Setup — Module Cms

Fonte `qmd-setup.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "qmd setup"
issues: []
discussions: []
title: "QMD Setup — Module Cms"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [qmd, search, docs, performance]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# QMD Setup per Module **Cms**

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
    - ./laravel/Modules/Cms/docs/wiki/**/*.md  # ← Questo modulo
```

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
```bash
qmd search "<topic>" -c Cms
# Cerca solo in ./laravel/Modules/Cms/docs/wiki/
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
qmd search "form" -c Cms   # Solo questo modulo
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
| Ricerca lenta | Limita con `-c Cms` |
| Cache corrotta | `rm -rf ~/.cache/qmd-cache/` |

## Riferimenti

- [Global QMD Config](../qmd.md) (root docs)
- [Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](raccolta-architettura-parte-a.md#on-demand-pattern-1df90351a0)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*


<a id="script-placement-governance-e365e4abcd"></a>

## script placement governance

Fonte `script-placement-governance.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "script placement governance"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "script placement governance"
issues: []
discussions: []
status: draft
~~~

</details>

# Script Placement Governance

## Regola

Gli script standalone di supporto, manutenzione, quality, import/export o generazione dati non devono vivere dentro `laravel/Modules/*`.

Il loro posto corretto e' una sottocartella di `bashscripts/` nel repository root.

## Applicazione al modulo Cms

- `generate_test_data.php` non appartiene al runtime del modulo.
- Il path corretto e' `bashscripts/cms/generate_test_data.php`.
- Le docs del modulo possono documentarne l'uso, ma non devono piu` referenziare `Modules/Cms/generate_test_data.php` come posizione valida.

## Motivo tecnico

- I moduli Laravel devono contenere codice di runtime, test, asset e documentazione di dominio.
- Gli script standalone hanno bootstrap e ciclo di vita operativo diversi.
- Tenerli sotto `bashscripts/` evita dipendenze architetturali ambigue e riduce confusione durante remediation PHPStan.

## Regola collegata

Se uno script standalone e' nel posto sbagliato, il fix corretto non e' solo tipizzarlo: bisogna anche ricollocarlo sotto `bashscripts/`.


<a id="script-placement-rules-96f053d88f"></a>

## script placement rules

Fonte `script-placement-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "script placement rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "script placement rules"
issues: []
discussions: []
status: superseded
superseded_by: script_placement_rules.md
~~~

</details>

# Script Placement Rules

## Rule: Standalone Operational Scripts Location

**CRITICAL**: Standalone operational scripts MUST NOT be placed inside `Modules/*/` directories.

### Correct Location
All standalone operational scripts (test data generators, database populators, utility scripts) belong under:

```
bashscripts/{module_name}/
```

### Examples

| Script Type | WRONG Location | CORRECT Location |
|-------------|----------------|------------------|
| Test data generator | `Modules/Cms/generate_test_data.php` | `bashscripts/cms/generate_test_data.php` |
| Database populator | `Modules/Cms/populate_database_comprehensive.php` | `bashscripts/cms/populate_database_comprehensive.php` |
| Module utility | `Modules/Predict/utility.php` | `bashscripts/predict/utility.php` |

### Why This Rule Exists

1. **PHPStan Compliance**: Scripts in Modules are analyzed and cause type errors
2. **Clean Architecture**: Modules should contain only application code
3. **Separation of Concerns**: Operational scripts are dev/ops tools, not app code
4. **phpstan.neon excludePaths**: The `excludePaths` in `phpstan.neon` already excludes `bashscripts/`

### Files Affected by This Rule

- `generate_test_data.php` → moved to `bashscripts/cms/`
- `populate_database_comprehensive.php` → moved to `bashscripts/cms/`
- `tinker_commands.php` → should be in `bashscripts/cms/`
- Any `*.php` scripts at module root level (not in app/, database/, etc.)

### Module Structure

Modules should follow this structure:
```
ModuleName/
├── app/
├── config/
├── database/
├── docs/
├── resources/
├── routes/
├── tests/
├── module.json
└── composer.json
```

**NO** `.php` files should exist at the module root level unless they are:
- `module.json`
- `composer.json`
- Configuration files that belong there

### Reference Projects

- `base_laravelpizza`: Fully PHPStan compliant (0 errors)
- `base_quaeris_fila5_mono`: Follows same pattern

### Update History

- 2026-03-12: Rule established after discovering misplaced scripts causing PHPStan errors
- Files moved: `generate_test_data.php`, `populate_database_comprehensive.php`


<a id="script-placement-rules-470ac814ce"></a>

## script placement rules

Fonte `script_placement_rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "script placement rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "script placement rules"
issues: []
discussions: []
~~~

</details>

# Script Placement Rules

## Rule: Standalone Operational Scripts Location

**CRITICAL**: Standalone operational scripts MUST NOT be placed inside `Modules/*/` directories.

### Correct Location
All standalone operational scripts (test data generators, database populators, utility scripts) belong under:

```
bashscripts/{module_name}/
```

### Examples

| Script Type | WRONG Location | CORRECT Location |
|-------------|----------------|------------------|
| Test data generator | `Modules/Cms/generate_test_data.php` | `bashscripts/cms/generate_test_data.php` |
| Database populator | `Modules/Cms/populate_database_comprehensive.php` | `bashscripts/cms/populate_database_comprehensive.php` |
| Module utility | `Modules/Predict/utility.php` | `bashscripts/predict/utility.php` |

### Why This Rule Exists

1. **PHPStan Compliance**: Scripts in Modules are analyzed and cause type errors
2. **Clean Architecture**: Modules should contain only application code
3. **Separation of Concerns**: Operational scripts are dev/ops tools, not app code
4. **phpstan.neon excludePaths**: The `excludePaths` in `phpstan.neon` already excludes `bashscripts/`

### Files Affected by This Rule

- `generate_test_data.php` → moved to `bashscripts/cms/`
- `populate_database_comprehensive.php` → moved to `bashscripts/cms/`
- `tinker_commands.php` → should be in `bashscripts/cms/`
- Any `*.php` scripts at module root level (not in app/, database/, etc.)

### Module Structure

Modules should follow this structure:
```
ModuleName/
├── app/
├── config/
├── database/
├── docs/
├── resources/
├── routes/
├── tests/
├── module.json
└── composer.json
```

**NO** `.php` files should exist at the module root level unless they are:
- `module.json`
- `composer.json`
- Configuration files that belong there

### Reference Projects

- `base_laravelpizza`: Fully PHPStan compliant (0 errors)
- `base_quaeris_fila5_mono`: Follows same pattern

### Update History

- 2026-03-12: Rule established after discovering misplaced scripts causing PHPStan errors
- Files moved: `generate_test_data.php`, `populate_database_comprehensive.php`


<a id="taste-skill-config-48fd19f45d"></a>

## Taste-Skill Config — CMS Homepage

Fonte `taste-skill-config.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: taste-skill-config
title: "Taste-Skill Config — CMS Homepage"
description: "Config taste-skill dials per homepage redesign. Reads DESIGN.md tokens."
links: {github_issue: "#500", taste-skill-repo: leonxlnx/taste-skill}
status: draft
updated: 2026-10-08
tags: [docs, cms]
qmd: "taste-skill config   cms homepage cms"
~~~

</details>

# Taste-Skill Config — CMS Homepage

## Design Read (before anything)
Homepage = landing page / redesign (preserve brand, modernize). Direction: editorial / ledger / exp. material (DESIGN.md tokens `forest #1E6B50` + `paper #F6F4EE`).

## Three Dials (per taste-skill Section 1)
- DESIGN_VARIANCE: 7 (moderate asymmetry, editorial grid)
- MOTION_INTENSITY: 3 (subtle hover/focus, reduced-motion fallback)
- VISUAL_DENSITY: 5 (medium — KPI + featured, not cockpit)

## Anti-Features (banned — per taste-skill v2 / UX discipline)
- NO glassmorphism (`backdrop-filter`)
- NO gradient orbs / purple glow
- NO neon-on-dark
- NO default-card (`rounded-2xl shadow-lg` untouched)
- NO 1px gray border (`border-zinc`/`gray` default)
- NO tracked-out eyebrow (ALL-CAPS meta dots)
- NO tinted near-black (`#0B0B0B` / `#111` for black)
- NO permanent dark-mode reflex

## Stack
- Tailwind v4 (preferred per taste-skill 3.A; existing project uses v3 → keep v3 compatibility, no breaking change)
- Motion (framer-motion legacy alias) only for one orchestrated reveal — not scattered
- Fonts: `next/font` equivalent (self-hosted via `assets/fonts/` in `public_html/`)

## Preflight (Section 14) — must pass before output
- [ ] Design Read declared (one line)
- [ ] Brief 5 fields produced (job / inventory / tokens / states / reference)
- [ ] Dials set (7/3/5)
- [ ] Token mapping ≥ 8/10 components
- [ ] APCA contrast ≥75 body / ≥45 large-bold verified
- [ ] States: default + hover + focus-visible + active + disabled
- [ ] prefers-reduced-motion fallback present
- [ ] Zero slop tells (glassmorphism, gradient orbs, neon glow, default-card, 1px gray, tracked eyebrow, tinted near-black)
- [ ] No unrequested abstraction (factory/interface with 1 impl)

## Evidence
- `taste-skill` v2 installed at `.pi/skills/taste-skill/skills/SKILL.md` (1206 lines, indexed)
- Source: https://github.com/leonxlnx/taste-skill (fetched + indexed)
- Local registry: `.pi/skills/taste-skill/skills/` (SKILL.md + examples)

## Improvement to Homepage (from audit findings)
- Apply `DESIGN_VARIANCE: 7` layout (editorial / slightly asymmetric) instead of centered-default
- Apply `VISUAL_DENSITY: 5` content budget (KPI + featured sections, not sparse gallery)
- Use `forest` accent for CTAs / badges, `paper` background, `ink` text
- One signature element: oversized index numeral / glyph from Italian subject's writing (e.g., `§` or `N°`) at reduced opacity
- Punctuation kit: 2–3 deliberate marks (accent terminal, stamp badge, index numeral)


<a id="agents-254792b8f5"></a>

## Agenti: wiki Cms

Fonte `wiki/AGENTS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agenti: wiki Cms"
type: reference
created: 2026-09-26
updated: 2026-12-16
~~~

</details>

# AGENTS.md — wiki Cms

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../../../../docs/project/llm-wiki-qmd-workflow.md). Indice di questa wiki: [index.md](../index.md).

Conserva le fonti grezze in `docs/raw/`. Aggiorna la wiki locale con riferimenti verificabili, frontmatter YAML e collegamenti agli indici.


<a id="git-merge-conflict-inventory-537ef5e8b0"></a>

## git merge conflict inventory 2026 04 28

Fonte `wiki/troubleshooting/git-merge-conflict-inventory.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "git merge conflict inventory 2026 04 28"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "git merge conflict inventory 2026 04 28"
issues: []
discussions: []
status: superseded
superseded_by: git-merge.md
~~~

</details>

# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/Cms
- Files with conflict markers: 9

## Files

- docs/phpstan-scripts-roadmap.md
- docs/quality-status.md
- docs/quality-status-activity-module-november.md
- docs/roadmap.md
- docs/roadmap/legacy/legacy-roadmap-content-management.md
- docs/roadmap/legacy/legacy-roadmap-x.md
- docs/wiki/README.md
- docs/wiki/_archive/filament-4x-compatibility.md
- tests/Feature/FilamentBuilderBlocksTest.php

## Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.


<a id="git-merge-e594136512"></a>

## git merge

Fonte `wiki/troubleshooting/git-merge.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "git merge"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "git merge"
issues: []
discussions: []
status: draft
~~~

</details>

# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/Cms
- Files with conflict markers: 9

## Files

- docs/phpstan-scripts-roadmap.md
- docs/quality-status.md
- docs/quality-status-activity-module-november.md
- docs/roadmap.md
- docs/roadmap/legacy/legacy-roadmap-content-management.md
- docs/roadmap/legacy/legacy-roadmap-x.md
- docs/wiki/README.md
- docs/wiki/_archive/filament-4x-compatibility.md
- tests/Feature/FilamentBuilderBlocksTest.php

## Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.
