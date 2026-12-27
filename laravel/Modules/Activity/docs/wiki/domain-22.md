# domain-22

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-strumenti.md`

---
title: "Activity · Strumenti"
type: reference
qmd: "Activity Strumenti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Activity · Strumenti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [MCP Server Consigliati per il Modulo Activity](#mcp-server-recommended-c8404265f6) · `MCP-SERVER-RECOMMENDED.md`
- [MCP_SERVER_RECOMMENDED](#mcp-server-recommended-99e55cb8ea) · `MCP_SERVER_RECOMMENDED.md`
- [QMD Setup — Module Activity](#qmd-setup-b64aa36846) · `QMD-SETUP.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-48e1c9807b) · `agent-confidence-discipline.md`
- [Massima confidenza agente](#agent-confidence-protocol-90e3946804) · `agent-confidence-protocol.md`
- [agent edit discipline: puntatore](#agent-edit-discipline-b255247561) · `agent-edit-discipline.md`
- [Configurazione .env.development - Ambiente di Sviluppo](#env-development-configuration-793dce3545) · `env-development-configuration.md`
- [Risoluzione Conflitti Git - Modulo Activity](#git-conflicts-resolution-summary-9fda2151cf) · `git-conflicts-resolution-summary.md`
- [git conflicts resolution sumy](#git-conflicts-resolution-sumy-bc198487ee) · `git-conflicts-resolution-sumy.md`
- [Handoff multi-org sync (STORY-003)](#git-multi-org-sync-handoff-caa8b356a5) · `git-multi-org-sync-handoff.md`
- [Agent instructions](#agents-5697e42d78) · `llm-wiki/AGENTS.md`
- [Agenti: wiki Activity](#agents-06e19313a1) · `llm-wiki/agents.md`
- [MCP Server Configuration - Activity Module](#mcp-configuration-c715fd125d) · `mcp-configuration.md`
- [MCP Server Consigliati per il Modulo Activity](#mcp-server-recommended-f8a928a871) · `mcp-server-recommended.md`
- [mcp_server_recommended](#mcp-server-recommended-99e55cb8ea) · `mcp_server_recommended.md`
- [No AI/tool scaffold directories in module tree](#no-ai-tool-scaffold-dirs-00691c6c10) · `no-ai-tool-scaffold-dirs.md`
- [Git LFS vietato: linea guida e prototipo .gitattributes](#no-git-lfs-d89610fbd1) · `no-git-lfs.md`
- [Fix](#fix-c7c111792a) · `prompts/fix.md`
- [Fix: Connessione database 'activity' - Regola corretta](#fix01-3e19755bd8) · `prompts/fix01.md`
- [Fix: Rimuovere 'activity' da database.php](#fix02-4523ca5534) · `prompts/fix02.md`
- [Fix: .env.testing - NON usare variabili DB_*_ACTIVITY](#fix03-bc3021bfba) · `prompts/fix03.md`
- [QMD Setup — Module Activity](#qmd-setup-aae4857211) · `qmd-setup.md`
- [Massima confidenza agente](#agent-confidence-protocol-022cefdbef) · `wiki/agent-confidence-protocol.md`
- [Agenti: wiki Activity](#agents-34947056f5) · `wiki/agents.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-40df40d419) · `wiki/howto/agent-confidence-discipline.md`
- [Massima confidenza agente](#agent-confidence-protocol-6d8e80a0af) · `wiki/howto/agent-confidence-protocol.md`
- [agent edit discipline — puntatore](#agent-edit-discipline-ccfe80a495) · `wiki/howto/agent-edit-discipline.md`
- [Topic agent-edit](#agent-edit-1b90040499) · `wiki/topics/agent-edit.md`
- [Git Conflict Inventory](#git-merge-conflict-inventory-537ef5e8b0) · `wiki/troubleshooting/git-merge-conflict-inventory.md`
- [Git push dual-remote Activity (shallow + divergenza laraxot/provtv)](#git-push-dual-remote-e68cf03e81) · `wiki/troubleshooting/git-push-dual-remote.md`

<a id="mcp-server-recommended-c8404265f6"></a>

## MCP Server Consigliati per il Modulo Activity

Fonte `MCP-SERVER-RECOMMENDED.md`

# MCP Server Consigliati per il Modulo Activity

## Scopo del Modulo
Gestione delle attività utente, log, cron e tracciamento eventi.

## Server MCP Consigliati
- `memory`: Per tracciare lo stato temporaneo delle attività.
- `filesystem`: Per log persistenti e archiviazione file attività.
- `fetch`: Per invio/ricezione di eventi da servizi esterni.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] },
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] }
  }
}
```

## Note
- Adatta la configurazione se il modulo interagisce con sistemi di terze parti.


<a id="mcp-server-recommended-99e55cb8ea"></a>

## MCP_SERVER_RECOMMENDED

Fonte `MCP_SERVER_RECOMMENDED.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: MCP_SERVER_RECOMMENDED
canonical: ../../../Themes/docs/shared-components/MCP-SERVER-RECOMMENDED.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/MCP-SERVER-RECOMMENDED.md


<a id="qmd-setup-b64aa36846"></a>

## QMD Setup — Module Activity

Fonte `QMD-SETUP.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "QMD Setup — Module Activity"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [qmd, search, docs, performance]
related:
  - ../../docs/wiki/concepts/llm-wiki-operational-discipline.md
~~~

</details>

# QMD Setup per Module **Activity**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in  che include:

```yaml
collection:
  name: ptv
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
- [Operational Discipline](../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](domain-08.md#on-demand-pattern-f9bad3ffd7)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*


<a id="agent-confidence-discipline-48e1c9807b"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `agent-confidence-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
status: approved
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/152"
qmd: "disciplina agenti per massimizzare la confidenza activity"
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.


<a id="agent-confidence-protocol-90e3946804"></a>

## Massima confidenza agente

Fonte `agent-confidence-protocol.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Massima confidenza agente"
type: reference
status: approved
tags: [agents, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../../../docs/wiki/rules/agent-confidence-protocol.md"
qmd: "massima confidenza agente activity"
~~~

</details>

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.


<a id="agent-edit-discipline-b255247561"></a>

## agent edit discipline: puntatore

Fonte `agent-edit-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: agent edit discipline: puntatore
type: reference
updated: 2026-05-21
status: draft
tags: [docs, activity]
qmd: "disciplina edit e qualità (puntatore) activity"
~~~

</details>

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

## Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Context overflow / Autocompact: [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)
- Deduplica docs: [../../../../docs/wiki/how-to/module-docs-deduplication.md](../../../../docs/wiki/how-to/module-docs-deduplication.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)


<a id="env-development-configuration-793dce3545"></a>

## Configurazione .env.development - Ambiente di Sviluppo

Fonte `env-development-configuration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Configurazione .env.development - Ambiente di Sviluppo"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "configurazione .env.development - ambiente di sviluppo activity"
~~~

</details>

# Configurazione .env.development - Ambiente di Sviluppo

## Panoramica

Il file `.env.development` è la configurazione di sviluppo standard per l'ambiente locale di Quaeris Fila5 Mono. Questa configurazione è ottimizzata per lo sviluppo rapido e zero-setup, differenziandosi significativamente dalla configurazione di produzione.
Il file `.env.development` è la configurazione di sviluppo standard per l'ambiente locale di healthcare_app Fila5 Mono. Questa configurazione è ottimizzata per lo sviluppo rapido e zero-setup, differenziandosi significativamente dalla configurazione di produzione.

## Differenze Chiave con .env.example

### 1. Database Configuration

#### SQLite per Sviluppo (`.env.development`)
```bash
# SQLite per development - Zero setup required
DB_CONNECTION=sqlite
DB_DATABASE=$PROJECT_ROOT/database/database.sqlite
```

#### MySQL per Produzione (`.env.example`)
```bash
# MySQL per produzione
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Cache e Queue Configuration

#### Sviluppo
```bash
# Cache e Queue per development
CACHE_DRIVER=array
QUEUE_CONNECTION=sync
```

#### Produzione
```bash
CACHE_STORE=database
CACHE_PREFIX=
QUEUE_CONNECTION=database
```

### 3. Session Configuration

#### Sviluppo
```bash
# Session development
SESSION_DRIVER=array
SESSION_LIFETIME=120
```

#### Produzione
```bash
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
```

### 4. Mail Configuration

#### Sviluppo
```bash
# Development mail
MAIL_MAILER=log
MAIL_FROM_ADDRESS="${APP_NAME}"
MAIL_FROM_NAME="${APP_NAME}"
```

#### Produzione
```bash
MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## Perché Questa Configurazione?

### 1. Zero Setup per Sviluppo
- **SQLite**: Nessuna configurazione del database richiesta
- **Array Cache**: Cache in-memory per performance durante lo sviluppo
- **Sync Queue**: Esecuzione immediata delle attività senza coda

### 2. Ottimizzazione per Sviluppo
- **Session Array**: Maggiore velocità per sessioni di test
- **Log Mailer**: Output mail in log per debugging
- **Array Cache**: Performance ottimizzata per sviluppo rapido

### 3. Compatibilità con Laravel 13.x
- Configurazione conforme alle best practices Laravel 13.x
- Variabili d'ambiente ottimizzate per ambiente di sviluppo
- Supporto completo per tutte le funzionalità di Laravel

## Struttura del File .env.development

```bash
# Development Environment - Laraxot Standard
# Database: SQLite per sviluppo locale immediato

APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# SQLite per development - Zero setup required
DB_CONNECTION=sqlite
DB_DATABASE=$PROJECT_ROOT/database/database.sqlite

# Cache e Queue per development
CACHE_DRIVER=array
QUEUE_CONNECTION=sync

# Development mail
MAIL_MAILER=log
MAIL_FROM_ADDRESS="${APP_NAME}"
MAIL_FROM_NAME="${APP_NAME}"

# Session development
SESSION_DRIVER=array
SESSION_LIFETIME=120

# Redis per development
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Broadcasting
BROADCAST_DRIVER=log
```

## Variabili di Ambiente Importanti

### 1. $PROJECT_ROOT
```bash
DB_DATABASE=$PROJECT_ROOT/database/database.sqlite
```
- Riferimento automatico alla directory di progetto
- Permette setup uniforme in ambienti diversi
- Facilita il deployment e la portabilità

### 2. CACHE_DRIVER=array
- Cache in-memory per performance sviluppo
- Riduce overhead file system
- Ottimizzato per cicli di test rapidi

### 3. QUEUE_CONNECTION=sync
- Esecuzione immediata attività
- Debug più semplice
- Performance durante lo sviluppo

## Quando Usare .env.development

### ✅ Per Sviluppo Locale
- Setup rapido senza configurazione database
- Testing funzionalità senza dipendenze esterne
- Debugging più efficiente

### ✅ Per Testing
- Test unitari e integration test
- Cicli di sviluppo rapidi
- Debugging locale

### ❌ Per Produzione
- Usare sempre `.env` con configurazione MySQL
- Configurazione Redis per cache e sessioni
- Database connection pooling per performance

## Best Practices per l'Utilizzo

### 1. Setup Iniziale
```bash
# Copiare il file di sviluppo come configurazione base
cp .env.development .env

# Generare la chiave applicazione
php artisan key:generate

# Eseguire le migrazioni
php artisan migrate
```

### 2. Sviluppo Continuo
```bash
# Svuotare cache dopo modifiche
php artisan optimize:clear

# Eseguire test
php artisan test
```

### 3. Debugging
```bash
# Abilitare debugbar per debugging
DEBUGBAR_ENABLED=true

# Verificare log dettagliati
LOG_LEVEL=debug
```

## Compatibilità con Laravel 13.x

### ✅ Compatibile
- Tutte le funzionalità Laravel 13.x
- Configurazione database SQLite standard
- Supporto completo per Redis
- Compatibilità con Filament 5.x

### 🔄 Configurazioni Automatiche
- Laravel 13.x riconosce automaticamente SQLite
- Configurazione Redis ottimizzata
- Supporto per tutte le funzionalità di sviluppo

## Migrazioni da .env.development a Produzione

### 1. Database
```bash
# Da
DB_CONNECTION=sqlite
DB_DATABASE=$PROJECT_ROOT/database/database.sqlite

# A
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=Quaeris_data
DB_DATABASE=healthcare_app_data
DB_USERNAME=marco
DB_PASSWORD=[segreto locale, non nel repo]
```

### 2. Cache e Queue
```bash
# Da
CACHE_DRIVER=array
QUEUE_CONNECTION=sync

# A
CACHE_STORE=database
CACHE_PREFIX=
QUEUE_CONNECTION=database
```

### 3. Sessioni
```bash
# Da
SESSION_DRIVER=array
SESSION_LIFETIME=120

# A
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
```

## Conclusione

Il file `.env.development` rappresenta la configurazione ottimale per lo sviluppo rapido e efficiente di Quaeris Fila5 Mono. La sua struttura differenzia significativamente dalla produzione per favorire setup zero-setup, performance ottimizzate e debugging più semplice. Questa configurazione è essenziale per mantenere un ambiente di sviluppo fluido e produttivo.
Il file `.env.development` rappresenta la configurazione ottimale per lo sviluppo rapido e efficiente di healthcare_app Fila5 Mono. La sua struttura differenzia significativamente dalla produzione per favorire setup zero-setup, performance ottimizzate e debugging più semplice. Questa configurazione è essenziale per mantenere un ambiente di sviluppo fluido e produttivo.


<a id="git-conflicts-resolution-summary-9fda2151cf"></a>

## Risoluzione Conflitti Git - Modulo Activity

Fonte `git-conflicts-resolution-summary.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Risoluzione Conflitti Git - Modulo Activity"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "risoluzione conflitti git - modulo activity activity"
~~~

</details>

# Risoluzione Conflitti Git - Modulo Activity

## Data Risoluzione
4 Agosto 2025 - 11:23:36

## File Risolti

### File di Traduzione
- `lang/it/activity.php` - Traduzioni complete per navigazione, campi e azioni
- `lang/it/stored_event.php` - Traduzioni per eventi memorizzati

### Documentazione
- `docs/README.md` - Documentazione principale del modulo
- `docs/event-sourcing.md` - Architettura event sourcing
- `docs/use_cases/<nome progetto>ion_market/` - Documentazione completa casi d'uso

## Modifiche Applicate

### Traduzioni Activity
Il file `lang/it/activity.php` ora contiene la struttura espansa completa:
- **Navigation**: Nome, plurale, gruppo, label, sort, icon
- **Fields**: Struttura gerarchica per user (name, email, role), action (con opzioni), timestamps
- **Actions**: Create, update, delete con label, icon, color
- **Messages**: Success, error, validation

### Architettura Event Sourcing
La documentazione è stata aggiornata per riflettere:
- Pattern di event sourcing implementati
- Gestione degli stored events
- Integrazione con il sistema di attività

### <nome progetto>ion Market Use Cases
Documentazione completa per:
- Introduzione e architettura
- Esempi pratici di implementazione
- Best practices e glossario

## Conformità Standards

Tutti i file risolti rispettano:
- ✅ Struttura espansa per traduzioni
- ✅ Naming convention lowercase per docs
- ✅ PHPDoc completi dove applicabile
- ✅ Principi DRY e KISS

## Collegamenti

- [Documentazione Root Activity](../../../../docs/modules/activity.md)
- [Event Sourcing Architecture](domain-12.md#event-sourcing-af5d5c03b3)
- [<nome progetto>ion Market Use Cases](./use_cases/<nome progetto>ion_market/index.md)

---
*Aggiornato automaticamente dopo risoluzione conflitti Git*


<a id="git-conflicts-resolution-sumy-bc198487ee"></a>

## git conflicts resolution sumy

Fonte `git-conflicts-resolution-sumy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: git-conflicts-resolution-sumy
canonical: ../../../Themes/docs/shared-components/git-conflicts-resolution-summary-Modules.md
title: "git conflicts resolution sumy"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity]
qmd: "git conflicts resolution sumy activity"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/git-conflicts-resolution-summary-Modules.md


<a id="git-multi-org-sync-handoff-caa8b356a5"></a>

## Handoff multi-org sync (STORY-003)

Fonte `git-multi-org-sync-handoff.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Handoff multi-org sync (STORY-003)"
type: handoff
tags: [git, multi-org, bmad, story-003]
created: 2026-07-21
updated: 2026-07-23
module: "Activity"
issues:
  - "https://github.com/provtv/module_activity_fila5/issues/15"
discussions:
  - "https://github.com/provtv/base_ptv_fila5/discussions/204"
~~~

</details>

# Handoff — multi-org sync (STORY-003)

## Scopo

Allineare questo owner ai remote raggiungibili (**0 0**, working tree clean) e documentare decisioni di sessione 2026-07-21.

## Perché

Un tree dirty o un remote dietro/avanti **non** è sincronizzato, anche se l’altro org è a posto. Su PTVX i path vivono in `gitmodules.ini` con org `provtv` (+ `laraxot` se esiste).

## Link

| Tipo | URL |
|------|-----|
| Issue owner | https://github.com/provtv/module_activity_fila5/issues/15 |
| Discussion | https://github.com/provtv/base_ptv_fila5/discussions/204 |
| Hub base issue | https://github.com/provtv/base_ptv_fila5/issues/203 |
| Hub base discussion | https://github.com/provtv/base_ptv_fila5/discussions/204 |
| Story monorepo | `docs/stories/STORY-003-multi-org-sync-geo-boundary-bashscripts.md` |

## Regole rapide

1. `cd` owner → `git remote -v` → fetch tutti → merge senza force → push tutti
2. Dopo edit PHP: phpstan/phpmd/phpinsights scoped (prompt `02-gitmodules-sync.md`)
3. Mai `git restore` — forward-only
4. UI: non reintrodurre `InteractiveMap` (dominio Geo)

## Note owner

Seguire sync multi-org e mantenere docs allineate alla story.

### Sessione push 2026-07-22

Tip `25ac1e70` su `laraxot` + `provtv` (`0 0`). Blocco = **non-fast-forward** / shallow fuorviante, non LFS.
Playbook: [wiki/troubleshooting/git-push-dual-remote.md](domain-22.md#git-push-dual-remote-e68cf03e81).

### Caso User 2026-07-23 (unrelated)

`merge-base` vuoto vs un org → STOP. User: laraxot `3ea7273a` OK; provtv unrelated.
[../User/docs/wiki/troubleshooting/git-push-dual-remote-unrelated.md](../User/docs/wiki/troubleshooting/git-push-dual-remote-unrelated.md).


<a id="agents-5697e42d78"></a>

## Agent instructions

Fonte `llm-wiki/AGENTS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agent instructions"
type: reference
tags: [agents, coding-agent, llm-wiki]
created: 2026-07-01
updated: 2026-07-01
qmd: "istruzioni agenti LLM wiki modulo"
issues: []
discussions: []
related:
  - ./coding-agent-manifests.md
~~~

</details>

# Activity Module LLM Wiki Agent Instructions

> **Module/Theme:** Activity
> **Scope:** Activity-specific knowledge only
> **Created:** 2026-04-28
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Activity Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: 2026-04-28
updated: 2026-04-28
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links


<a id="agents-06e19313a1"></a>

## Agenti: wiki Activity

Fonte `llm-wiki/agents.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agenti: wiki Activity"
type: reference
created: 2026-12-16
updated: 2026-12-16
~~~

</details>

# AGENTS.md — wiki Activity

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#documenti-condensati-a67bf47cb7).


<a id="mcp-configuration-c715fd125d"></a>

## MCP Server Configuration - Activity Module

Fonte `mcp-configuration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "MCP Server Configuration - Activity Module"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "mcp server configuration - activity module activity"
~~~

</details>

# MCP Server Configuration - Activity Module


**Status**: ✅ Configured
**MCP Servers**: Asana, ClickUp, Filesystem, Database, Redmine (Planned)

---

## 📋 Overview

The Activity module's MCP configuration enables AI assistants to interact with:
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
      "args": ["-y", "@modelcontextprotocol/server-filesystem", ". progetto>/laravel"],
      "description": "Access to Activity module files"
    },
    "database": {
      "command": "npx",
      "args": ["-y", "@bytebase/dbhub"],
      "env": {
        "DATABASE_URL": "sqlite://. progetto>/laravel/database/database.sqlite"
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
"Create task in '<nome progetto> - Activity Module' project: 'Implement anomaly detection feature'"

# Update status
"Update task 'Add activity filters' status to 'In Progress'"

# Log time
"Log 3 hours on task 'Implement security violation detection'"
```

### ClickUp Integration
```bash
# Create task
"Create task in 'Activity Development' space: 'Implement anomaly detection feature'"

# Update status
"Update task 'Add activity filters' status to 'In Progress'"

# Log time
"Log 3 hours on task 'Implement security violation detection'"
```

### Redmine Integration (Planned)
```bash
# Create issue
"Create issue in project 'Activity Module': task 'Implement anomaly detection feature' (Priority: High)"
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

1. **Task Naming Convention**: Include module prefix `[Activity]`
2. **Tagging**: Use consistent tags across platforms
3. **Use Asana for**: Established workflows, team collaboration
4. **Use ClickUp for**: Time tracking, executive reports
5. **Use Redmine for**: Self-hosted requirements (when implemented)

---

## 📚 Related Documentation

- [Asana MCP Configuration](../../../../docs/mcp-asana-configuration.md)
- [ClickUp MCP Configuration](../../../../docs/mcp-clickup-configuration.md)
- [Redmine MCP Configuration](../../../../docs/mcp-redmine-configuration.md)
- [Activity Module Roadmap](./roadmap-[date].md)

---

## 🔄 Updates

- **[DATE]**: Added ClickUp support
- **[DATE]**: Planned Redmine integration
- **Servers Active**: 4 (Asana, ClickUp, Filesystem, Database)

---

**Module**: Activity (Logging & Tracking)
**MCP Version**: 2.0.0
**Last Review**: 31 Gennaio 2026


<a id="mcp-server-recommended-f8a928a871"></a>

## MCP Server Consigliati per il Modulo Activity

Fonte `mcp-server-recommended.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: MCP_SERVER_RECOMMENDED
canonical: ../../../Themes/docs/shared-components/MCP-SERVER-RECOMMENDED.md
title: "MCP Server Consigliati per il Modulo Activity"
type: note
status: stub
updated: 2026-10-08
tags: [docs, activity]
qmd: "mcp server consigliati per il modulo activity activity"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/MCP-SERVER-RECOMMENDED.md

# MCP Server Consigliati per il Modulo Activity

## Scopo del Modulo
Gestione delle attività utente, log, cron e tracciamento eventi.

## Server MCP Consigliati
- `memory`: Per tracciare lo stato temporaneo delle attività.
- `filesystem`: Per log persistenti e archiviazione file attività.
- `fetch`: Per invio/ricezione di eventi da servizi esterni.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] },
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] }
  }
}
```

## Note
- Adatta la configurazione se il modulo interagisce con sistemi di terze parti.


<a id="no-ai-tool-scaffold-dirs-00691c6c10"></a>

## No AI/tool scaffold directories in module tree

Fonte `no-ai-tool-scaffold-dirs.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: No AI/tool scaffold directories in module tree
~~~

</details>

# Perché queste cartelle non devono esistere qui

Regola canonica: [module-theme-root-cleanup.md — Rule 5](../../../../docs/wiki/rules/module-theme-root-cleanup.md).

Rimosse in questo modulo: `_docs/`, `scripts/`, `bashscripts/`, `docs/archive|archived|legacy|workbench/`, `.circleci/`, `.claude-audit/`, `tests/.claude-audit/`, `_bmad-output/`, `test-results/`, `.devcontainer/`, `.kilocode/`, `.kiro/`, `.ralph/` (dove presenti) e aggiunte al `.gitignore` di questo modulo.

**Perché**: questo modulo vive anche come repo Git indipendente (multi-repo); ogni agente/tool AI o pipeline CI che gira in quella root scrive lì la propria cache/scaffold locale (skill `.kiro/`, output `_bmad-output/`, stato `.ralph/`, audit `.claude-audit/`, log `test-results/`), ignorando che quella root è in realtà un sotto-albero del monorepo con le proprie convenzioni: `docs/` unica per la conoscenza riusabile, `bashscripts/` unica alla root del monorepo, `build/` unico per gli artefatti generati. Un secondo posto per la stessa categoria di contenuto è entropia, non struttura — se il tool lo rigenera, il `.gitignore` aggiornato lo tiene fuori dal tracking invece di doverlo ripulire ogni sessione.


<a id="no-git-lfs-d89610fbd1"></a>

## Git LFS vietato: linea guida e prototipo .gitattributes

Fonte `no-git-lfs.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Git LFS vietato: linea guida e prototipo .gitattributes"
type: guideline
module: Activity
updated: 2026-09-01
qmd: "git lfs vietato gitattributes prototipo binari blob normali activity puntatori immagini"
~~~

</details>

# Git LFS non si usa in questo progetto

Vale per il repo root, per `bashscripts/` e per ogni modulo e tema. Questo modulo non fa
eccezione.

## La regola

I binari — immagini, font, PDF, archivi — si versionano come **blob git normali**.

Vietato:

- aggiungere `filter=lfs diff=lfs merge=lfs` in un qualunque `.gitattributes`;
- eseguire `git lfs install` o `git lfs track` dentro questo repo;
- committare come contenuto di un file il testo `version https://git-lfs.github.com/spec/v1`.

## Perche'

Non e' una preferenza di stile, e' il risultato di incidenti ripetuti.

- **Gli asset sono piccoli.** Circa 10 MB in tutto il progetto: LFS non porta nessun
  beneficio e aggiunge un punto di rottura.
- **I puntatori orfani.** LFS ha prodotto piu' volte file il cui contenuto committato era
  il testo del puntatore invece del binario. Il push viene respinto con
  `GH008: unknown Git LFS objects`, e a runtime immagini e SVG sono rotti.
- **Il workflow multi-org lo rende irrecuperabile.** Questo progetto pubblica su due
  organizzazioni (`laraxot` e `provtv`). Gli oggetti LFS non erano presenti su entrambe:
  un puntatore che punta a un oggetto che nessun remote ha e' un file perduto.

## Il prototipo

Fonte unica: `bashscripts/templates/gitattributes.module`. Il `.gitattributes` di questo
modulo ne e' una copia identica e **non va modificato a mano**: si modifica il prototipo e
si rilancia il sync, altrimenti alla propagazione successiva la modifica sparisce.

```bash
bash bashscripts/templates/sync-gitattributes-modules.sh
```

```gitattributes
# Prototipo .gitattributes per laravel/Modules/* e laravel/Themes/*
# Canon: bashscripts/ai/wiki/rules/no-git-lfs.md
# Sync:  bash bashscripts/templates/sync-gitattributes-modules.sh
#
# Git LFS VIETATO. I binari sono blob git normali.
# Mai: filter=lfs / diff=lfs / merge=lfs

* text=auto

*.css linguist-vendored
*.scss linguist-vendored
*.js linguist-vendored
CHANGELOG.md export-ignore

# Binari come blob git normali — NIENTE git-lfs.
# `binary` disattiva diff e normalizzazione di fine riga.
# `!filter` annulla un eventuale filter.lfs ereditato dalla configurazione di sistema:
# e' questa la protezione vera, perche' filter.lfs.* puo' restare installato sulla
# macchina per altri progetti e senza `!filter` verrebbe applicato anche qui.
*.png binary !filter
*.jpg binary !filter
*.jpeg binary !filter
*.gif binary !filter
*.webp binary !filter
*.ico binary !filter
*.svg binary !filter
*.pdf binary !filter
*.zip binary !filter
*.woff binary !filter
*.woff2 binary !filter
*.ttf binary !filter
*.eot binary !filter
*.otf binary !filter
*.mp4 binary !filter
*.psd binary !filter
*.phar binary !filter
*.db binary !filter
*.sqlite binary !filter
```

### Perche' `binary !filter` e non solo `binary`

`binary` disattiva diff e normalizzazione di fine riga, ma **non** impedisce a un filtro
LFS di intervenire. `!filter` annulla per path qualunque `filter.lfs` ereditato.

Serve davvero: su questa macchina `filter.lfs.*` e' installato a livello **system**
(`git config --system`) e serve ad altri progetti — `base_predict_fila5` ha 38 file
legittimamente in LFS. Non si disinstalla il pacchetto. Cio' che tiene questo monorepo
fuori da LFS non e' l'assenza del filtro, e' il `!filter` del prototipo.

### Una sola `.gitattributes` per modulo

Solo la root del modulo puo' averne una. Una `.gitattributes` in una sottocartella
sovrascrive la policy per i path che copre, ed e' il modo in cui LFS e' rientrato dalla
finestra le altre volte. Lo script di sync le cancella.

## Verifica

```bash
bash bashscripts/tools/check-no-git-lfs.sh
```

Esce 0 se pulito, 1 con l'elenco. Controlla sei cose: righe `filter=lfs` attive nei
`.gitattributes` (le righe di commento del prototipo citano la stringa e sono escluse),
marker di conflitto negli stessi file, puntatori nei file committati, file tracciati da
LFS, hook LFS in `.git/hooks/`, e testo di puntatore annegato dentro artefatti di build.

Due trappole che quel controllo evita e che a mano si sbagliano:

1. **`grep filter=lfs` da 12 risultati anche quando tutto e' pulito**, perche' il
   prototipo cita la stringa nella propria intestazione. Va cercata la riga *attiva*:
   `grep "^[^#]*filter=lfs"`.
2. **Invocare `git lfs` ricrea cio' che si sta verificando.** Un `git lfs ls-files` di
   controllo riscrive `lfs.repositoryformatversion` nel config locale. Se la sezione
   `[lfs]` ricompare dopo un check, l'ha creata il check.

## Se LFS e' rientrato

Ripulire i `.gitattributes` non basta: `git lfs install` lascia hook e configurazione
dentro `.git/`, che nessuna ricerca sui file versionati trova. Il monorepo ha un repo per
la root, uno per `laravel/`, uno per `bashscripts/` e uno per ogni modulo e tema: la
bonifica va ripetuta su ognuno.

```bash
for d in . laravel bashscripts laravel/Modules/*/ laravel/Themes/*/; do
  [ -e "$d/.git" ] || continue
  (cd "$d" && git lfs uninstall --local)
  (cd "$d" && git config --local --remove-section lfs 2>/dev/null)
done
```

`--local` e' la parola chiave: agisce sul singolo repository e non tocca l'installazione
di sistema.

## Se un file e' diventato un puntatore

In un conflitto fra un lato puntatore e un lato con contenuto reale, si tiene **sempre il
contenuto reale**. Se entrambi i lati sono puntatori, si recupera dalla cache locale:

```bash
oid=$(sed -n 's|^oid sha256:||p' path/al/file.svg | head -1)
cp ".git/lfs/objects/${oid:0:2}/${oid:2:2}/$oid" path/al/file.svg
```

Il caso peggiore non e' il puntatore ma il **blob ibrido**: le tre righe del puntatore e,
subito sotto, il payload reale, nato da un merge risolto concatenando invece di scegliere.
`git lfs ls-files` non lo elenca perche' non e' un puntatore valido, il file si apre e
sembra pieno, ma nessun parser lo accetta. Si riconosce dalla dimensione: pesa esattamente
il payload piu' l'intestazione.

## Non tutto cio' che sembra rotto viene da LFS

Verificato su questo progetto il 1 settembre 2026: **1355 fra immagini e PDF esaminati per
magic number, zero puntatori**. Le 43 immagini con header non valido avevano due cause
diverse, nessuna delle due LFS:

- **39** erano placeholder da 3 byte con dentro la stringa `png`, artefatti di un test
  finiti committati;
- **4** erano stub markdown a cui era rimasta l'estensione `.png` / `.jpg`, prodotti da una
  de-duplicazione che aveva sostituito il binario con un rimando a un percorso canonico
  mai esistito. Recuperate dalla storia del modulo.

Prima di dare la colpa a LFS conviene guardare i primi byte del file: un puntatore comincia
con `version https://git-lfs.github.com/spec/v1`, e qualunque altra cosa e' un altro
problema.

## Canone

`bashscripts/ai/wiki/rules/no-git-lfs.md` — regola completa, storico degli incidenti e
procedura per gli oggetti mancanti in push.


<a id="fix-c7c111792a"></a>

## Fix

Fonte `prompts/fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: 'Fix'
module: Activity
type: reference
slug: fix
description: "in laravel/Modules/Activity/tests/TestCase.php ci sono collisioni git, ma entrambe fan schifo , non dobbiamo usare migrated , perche' sempre facciamo la migrazione senza force completa ovvero php arti"
tags: [migrato-da-txt, activity]
converted_from: fix.txt
created: 2026-08-24
updated: 2026-08-24
~~~

</details>

in laravel/Modules/Activity/tests/TestCase.php  ci sono collisioni git, ma entrambe fan schifo , non dobbiamo usare migrated , perche' sempre facciamo la migrazione senza force completa ovvero php artisan migrate , senza specificare modulo, la vogliamo completa, tanto i test devono usare la configurazione .env.testing che deve essere la copia carbone di .env tranne che i nomi dei database son concatenati a _test , tutto questo lo trovi gia' nelle cartelle docs, nelle tue rules, nelle tue memories , se non trovi aggiorna, non dobbiamo neppure fare
config(['xra.pub_theme' => 'Meetup']);
        config(['xra.main_module' => 'User']);
ancora piu' sbagliato fare
 \Modules\Xot\Datas\XotData::make()->update([
            'pub_theme' => 'Meetup',
            'main_module' => 'User',
        ]);

sbagliato anche
protected $connectionsToTransact = [
        'mysql',
        'user',
    ];
cercati da solo il perche' ,
hai fatto un sacco di errori, devi cercare di andare molto a fondo con la tua analisi e fare il possibile per migliorarti , dai tuoi errori cerca sempre di imparare , e costantemente devi aumentare il tuo livello di confidenza, ti ricordo che devi sempre costantemente aggiornare, studiare e migliorare le cartelle docs che sono sia la tua memoria che la memoria degli altri agenti ai percio' trovi anche le analisi degli altri agenti ai, nel caso aggiorna e migliora anche le tue rules le tue memories e le tue skills


<a id="fix01-3e19755bd8"></a>

## Fix: Connessione database 'activity' - Regola corretta

Fonte `prompts/fix01.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Fix: Connessione database 'activity' - Regola corretta"
module: Activity
type: reference
slug: fix01
description: "1. **database.php**: NON aggiungere 'activity' in config/database.php 2. **Modelli**: DEVONO avere `protected $connection = 'activity'`"
tags: [migrato-da-txt, activity]
converted_from: fix01.txt
created: 2026-08-24
updated: 2026-08-24
~~~

</details>

# Fix: Connessione database 'activity' - Regola corretta

## Regola

1. **database.php**: NON aggiungere 'activity' in config/database.php
2. **Modelli**: DEVONO avere `protected $connection = 'activity'`

## Perché

TenantServiceProvider crea la connessione 'activity' a runtime per ogni modulo (getSnakeName = 'activity'). La connessione punta allo stesso DB del default, con eventuali override via env (DB_DATABASE_ACTIVITY, ecc.). I modelli devono dichiarare `$connection = 'activity'` per:
- DatabaseTransactions: sapere quali connessioni wrappare
- Coerenza: il modulo dichiara quale connessione logica usa
- Multi-tenant: ogni modulo può avere config dedicata via env

## Modelli che devono avere $connection = 'activity'

- StoredEvent.php
- Activity.php
- Snapshot.php
- BaseModel.php (Activity)
- BaseActivity.php (Xot)

Pattern PHPDoc: `/** @var string */` (valore sempre 'activity')

## Perché NON $connection = null

$connection = null significa "usa connessione default (mysql)". Nel modulo Activity sarebbe errato:
- Rompe coerenza con Activity, Snapshot, StoredEvent che usano 'activity'
- DatabaseTransactions non rollback corretto
- Perde possibilità DB_DATABASE_ACTIVITY per multi-tenant
Vedi [basemodel-connection-why-activity-not-null](domain-08.md#basemodel-connection-why-activity-not-null-d0e5a3a403)

## Verifica

- database.php NON deve contenere 'activity'
- I modelli Activity DEVONO avere protected $connection = 'activity'
- MAI usare protected $connection = null nel modulo Activity


<a id="fix02-4523ca5534"></a>

## Fix: Rimuovere 'activity' da database.php

Fonte `prompts/fix02.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Fix: Rimuovere 'activity' da database.php"
module: Activity
type: reference
slug: fix02
description: "Rimuovere la connessione `'activity'` da `laravel/config/database.php` (se presente)."
tags: [migrato-da-txt, activity]
converted_from: fix02.txt
created: 2026-08-24
updated: 2026-08-24
~~~

</details>

# Fix: Rimuovere 'activity' da database.php

## Azione

Rimuovere la connessione `'activity'` da `laravel/config/database.php` (se presente).

Blocco da rimuovere (variante con url e DB_*_ACTIVITY):
```php
'activity' => [
    'driver' => 'mysql',
    'url' => env('DB_URL'),
    'host' => env('DB_HOST_ACTIVITY', env('DB_HOST', '127.0.0.1')),
    ...
],
```

## Perché

TenantServiceProvider crea la connessione `'activity'` a runtime per ogni modulo attivo (getSnakeName = 'activity'). Avere la stessa connessione in database.php causa:
- **Duplicazione (DRY)**: due fonti di verità per la stessa config
- **Conflitti**: TenantServiceProvider sovrascrive/merge le connections - la entry statica in database.php può interferire
- **Coerenza**: fix01 e database-connections stabiliscono che database.php NON deve contenere 'activity'

## Regola

database.php NON deve contenere la connessione 'activity'. I modelli Activity hanno `$connection = 'activity'` e usano la connessione creata da TenantServiceProvider.

## Verifica

```bash
grep -n "activity" laravel/config/database.php
# Nessun output atteso
```

## Collegamenti

- [fix01](fix01.txt)
- [database-connections](domain-08.md#database-connections-2314aebb91)


<a id="fix03-bc3021bfba"></a>

## Fix: .env.testing - NON usare variabili DB_*_ACTIVITY

Fonte `prompts/fix03.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: 'Fix: .env.testing - NON usare variabili DB_*_ACTIVITY'
module: Activity
type: reference
slug: fix03
description: 'NON aggiungere (o rimuovere se presenti) in `.env.testing`: - DB_DATABASE_ACTIVITY - DB_USERNAME_ACTIVITY - DB_PASSWORD_ACTIVITY'
tags: [migrato-da-txt, activity]
converted_from: fix03.txt
created: 2026-08-24
updated: 2026-08-24
status: draft
qmd: "fix: .env.testing - non usare variabili db_*_activity activity"
~~~

</details>

# Fix: .env.testing - NON usare variabili DB_*_ACTIVITY

## Azione

NON aggiungere (o rimuovere se presenti) in `.env.testing`:
- DB_DATABASE_ACTIVITY
- DB_USERNAME_ACTIVITY
- DB_PASSWORD_ACTIVITY

## Perché

TenantServiceProvider crea la connessione 'activity' a runtime. Per ogni modulo usa:
```php
env("DB_DATABASE_ACTIVITY", $databaseFallback)  // fallback = default connection
env("DB_USERNAME_ACTIVITY", $usernameFallback)
env("DB_PASSWORD_ACTIVITY", $passwordFallback)
```

Se le variabili non sono impostate, usa i valori della connessione default (mysql). In testing:
- **DRY**: stesso DB per tutto (<nome progetto>_data_test)=======
- **DRY**: stesso DB per tutto (techplanner_data_test)
- **Semplicità**: una sola configurazione DB da gestire
- **Coerenza**: activity e mysql puntano allo stesso database di test

## Regola

.env.testing deve avere solo DB_DATABASE, DB_USERNAME, DB_PASSWORD (e DB_DATABASE_USER per modulo User). NON aggiungere DB_*_ACTIVITY.

## Collegamenti

- [fix01](fix01.txt)
- [fix02](fix02.txt)
- [testing-coverage-policy](domain-25.md#testing-coverage-policy-cea5b8c103)

## Modelli Activity - $connection obbligatoria

Nei file Activity.php, BaseModel.php, Snapshot.php, StoredEvent.php deve esserci:
```php
/** @var string */
protected $connection = 'activity';
```

Regola: fix01. TenantServiceProvider crea la connessione; i modelli la dichiarano.


<a id="qmd-setup-aae4857211"></a>

## QMD Setup — Module Activity

Fonte `qmd-setup.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "QMD Setup — Module Activity"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [qmd, search, docs, performance]
related:
  - ../../docs/wiki/concepts/llm-wiki-operational-discipline.md
~~~

</details>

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
- [Operational Discipline](../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](domain-08.md#on-demand-pattern-f9bad3ffd7)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*


<a id="agent-confidence-protocol-022cefdbef"></a>

## Massima confidenza agente

Fonte `wiki/agent-confidence-protocol.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Massima confidenza agente"
type: reference
status: approved
tags: [agents, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../../../../docs/wiki/rules/agent-confidence-protocol.md"
qmd: "massima confidenza agente activity"
~~~

</details>

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.


<a id="agents-34947056f5"></a>

## Agenti: wiki Activity

Fonte `wiki/agents.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agenti: wiki Activity"
type: reference
created: 2026-07-01
updated: 2026-12-16
~~~

</details>

# AGENTS.md — wiki Activity

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#documenti-condensati-a67bf47cb7). Indice di questa wiki: index.md.


<a id="agent-confidence-discipline-40df40d419"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `wiki/howto/agent-confidence-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/152"
qmd: "disciplina agenti per massimizzare la confidenza activity"
status: superseded
superseded_by: ../../agent-confidence-discipline.md
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.


<a id="agent-confidence-protocol-6d8e80a0af"></a>

## Massima confidenza agente

Fonte `wiki/howto/agent-confidence-protocol.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Massima confidenza agente"
type: reference
status: approved
tags: [agents, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../../../../../docs/wiki/rules/agent-confidence-protocol.md"
qmd: "massima confidenza agente activity"
~~~

</details>

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.


<a id="agent-edit-discipline-ccfe80a495"></a>

## agent edit discipline — puntatore

Fonte `wiki/howto/agent-edit-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: agent edit discipline — puntatore
type: reference
updated: 2026-05-21
status: draft
tags: [docs, activity, wiki]
qmd: "disciplina edit e qualità (puntatore) activity"
~~~

</details>

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

## Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Context overflow / Autocompact: [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)
- Deduplica docs: [../../../../docs/wiki/how-to/module-docs-deduplication.md](../../../../../../docs/wiki/how-to/module-docs-deduplication.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)


<a id="agent-edit-1b90040499"></a>

## Topic agent-edit

Fonte `wiki/topics/agent-edit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic agent-edit"
type: digest
status: active
qmd: "digest ceiling 100 agent-edit"
~~~

</details>

# Topic agent-edit

Sintesi automatica di 3 documenti (chiave `agent-edit`).

## Disciplina edit e qualità (puntatore)

_Fonte: `agent-edit-discipline.md`_

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

## Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../bashscripts/ai/wiki/how-to/git-github.md#github-issue-agent-discipline](../../../../bashscripts/ai/wiki/how-to/git-github.md#github-issue-agent-discipline)
- Context overflow / Autocompact: [../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery](../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery)
- Deduplica docs: [../../../../bashscripts/ai/wiki/how-to/modules-ops.md#module-docs-deduplication](../../../../bashscripts/ai/wiki/how-to/modules-ops.md#module-docs-deduplication)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery](../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery)

## Disciplina edit e qualità (puntatore)

_Fonte: `wiki/agent-edit-discipline.md`_

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

## Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../../bashscripts/ai/wiki/how-to/git-github.md#github-issue-agent-discipline](../../../../../bashscripts/ai/wiki/how-to/git-github.md#github-issue-agent-discipline)
- Context overflow / Autocompact: [../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery](../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery)
- Deduplica docs: [../../../../../bashscripts/ai/wiki/how-to/modules-ops.md#module-docs-deduplication](../../../../../bashscripts/ai/wiki/how-to/modules-ops.md#module-docs-deduplication)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery](../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery)

## Disciplina edit e qualità (puntatore)

_Fonte: `wiki/howto/agent-edit-discipline.md`_

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

## Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../../../bashscripts/ai/wiki/how-to/git-github.md#github-issue-agent-discipline](../../../../../../bashscripts/ai/wiki/how-to/git-github.md#github-issue-agent-discipline)
- Context overflow / Autocompact: [../../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery](../../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery)
- Deduplica docs: [../../../../../../bashscripts/ai/wiki/how-to/modules-ops.md#module-docs-deduplication](../../../../../../bashscripts/ai/wiki/how-to/modules-ops.md#module-docs-deduplication)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery](../../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery)


<a id="git-merge-conflict-inventory-537ef5e8b0"></a>

## Git Conflict Inventory

Fonte `wiki/troubleshooting/git-merge-conflict-inventory.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Git Conflict Inventory"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, wiki]
qmd: "git conflict inventory activity"
~~~

</details>

# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/Activity
- Files with conflict markers: 21

## Files

- docs/anti-pattern-model-env-hack.md
- docs/archive/module-analysis.md
- docs/business-logic-analysis-activity-module.md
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


<a id="git-push-dual-remote-e68cf03e81"></a>

## Git push dual-remote Activity (shallow + divergenza laraxot/provtv)

Fonte `wiki/troubleshooting/git-push-dual-remote.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
  - "../../multi-org-sync-laraxot-provtv.md"
  - "../../git-multi-org-sync-handoff.md"
  - "../../second-brain.md"
  - "../../../../UI/docs/wiki/troubleshooting/git-push-lfs-missing-objects.md"
~~~

</details>

# Git push dual-remote — modulo Activity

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
4. Race multi-agente: i tip cambiano in corsa — sempre re-fetch prima di agire.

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

# 3) Integra l’altro org (forward-only — NO rebase cieco, NO force)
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
