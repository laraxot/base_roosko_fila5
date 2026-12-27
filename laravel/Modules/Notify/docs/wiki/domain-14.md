# domain-14

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/rules/index-2.md`

---
qmd: "INDEX"
issues: []
discussions: []
title: "Rules Index"
type: index
created: 2026-05-11
updated: 2026-11-23
tags: [rules, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
---

# Rules Index

Le Rules progettuali vivono qui, nel wiki del Module **Notify**, e vengono caricate **on-demand**.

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
- Per Rules globali, consulta il [wiki root](../../docs/wiki/rules/index.md)

## Aggiungere una Nuova RULES

1. Crea `../rules/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Rules e' ricorrente
4. Committa: `docs: add rules <nome>`



---

## Fonte: `docs/wiki/rules/index.md`

---
qmd: "index"
issues: []
discussions: []
title: "Rules Index"
type: index
created: 2026-05-11
updated: 2026-11-23
tags: [rules, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
---

# Rules Index

Le Rules progettuali vivono qui, nel wiki del Module **Notify**, e vengono caricate **on-demand**.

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
- Per Rules globali, consulta il [wiki root](../../docs/wiki/rules/index.md)
- Per Rules globali, consulta il [wiki root](../../docs/wiki/rules/index.md)

## Aggiungere una Nuova RULES

1. Crea `../rules/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Rules e' ricorrente
4. Committa: `docs: add rules <nome>`



---

## Fonte: `docs/wiki/schema.md`

---
title: "schema"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "schema"
issues: []
discussions: []
---

# LLM Wiki Schema — FixCity

Questo file è il "agents-2.md" della wiki: istruzioni per l'LLM su come mantenere la wiki.
# LLM Wiki Schema — Notify

Questo file è il "agents-2.md" della wiki: istruzioni per l'LLM su come mantenere la wiki.

---

title: "schema"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "schema"
issues: []
discussions: []
## Regole Fondamentali

### R1 — Raw è Immutabile
I file in `docs/` (il "raw") **non vengono mai modificati** durante operazioni wiki.
Si leggono, si sintetizzano, si linkano. Mai editare direttamente.

### R2 — Wiki è Proprietà dell'LLM
I file in `docs/wiki/` vengono **creati e aggiornati** dall'LLM.
L'umano li può leggere e correggere, ma la manutenzione è delegata all'LLM.

### R3 — Log è Append-Only
`log.md` si aggiunge soltanto. Non si modificano voci precedenti.
Formato entry: `## [YYYY-MM-DD] Operazione — Descrizione`

### R4 — Index è la Porta d'Ingresso
`index.md` viene letto **per primo** in ogni sessione.
Ogni nuova pagina wiki **deve essere registrata** in `index.md`.

### R5 — Wikilink per Cross-Reference
Usare sintassi `[[PageName]]` o link markdown `[text](./path.md)`.
Ogni pagina deve avere almeno un link in entrata (niente pagine orfane).

### R6 — Una Pagina per Entità
No duplicati. Se esiste già una pagina per un concetto, aggiornarla.
Prima di creare una nuova pagina, cercare in `index.md`.

---

## Formato Pagina Wiki

```markdown
# Titolo Pagina

**Tipo:** [concept | guide | entity | architecture | decision]  
**Modulo/Tema:** [nome]  
**Ultimo aggiornamento:** YYYY-MM-DD  
**Raw sources:** [link ai file docs/ da cui è derivata]

---

## Sintesi

[2-5 righe: cosa è, perché esiste]

## Dettagli

[contenuto compilato — non copiare verbatim dal raw, sintetizzare]

## Decisioni Chiave

[se è una pagina architetturale — le decisioni prese e perché]

## Cross-Reference

- [[PageName]] — relazione
- [[OtherPage]] — relazione

## Domande Aperte

- [ ] domanda da investigare
```

---

## Workflow Ingest

Quando arriva un nuovo file in `docs/`:

```
1. Leggi il file sorgente
2. Cerca in index.md se esiste già una pagina wiki per questo topic
3a. Se esiste → aggiorna la pagina esistente con nuove informazioni
3b. Se non esiste → crea nuova pagina in docs/wiki/<category>/
4. Aggiorna index.md con il nuovo entry (o aggiorna quello esistente)
5. Aggiorna i cross-link nelle pagine wiki correlate
6. Appendi a log.md: "## [date] INGEST — <filename> → <wiki-page>"
```

---

## Workflow Query

```
1. Leggi index.md
2. Identifica le pagine wiki rilevanti
3. Leggi quelle pagine
4. Formula risposta con citazioni
5. Se la risposta è riutilizzabile → salva come nuova pagina wiki
6. Appendi a log.md: "## [date] QUERY — <topic> → <risposta-salvata o no>"
```

---

## Workflow Lint

```
1. Leggi index.md — lista tutte le pagine
2. Per ogni pagina:
   a. Verifica che i raw sources esistano ancora
   b. Verifica che i cross-link siano validi
   c. Cerca claim che contraddicono altri claim
3. Cerca pagine in wiki/ non registrate in index.md
4. Genera report in docs/wiki/lint-YYYY-MM-DD.md
5. Appendi a log.md: "## [date] LINT — <n> issues found"
```

---

## Categorie Wiki

Per il **root wiki** (`docs/wiki/`):

| Categoria     | Path                    | Contenuto                              |
|---------------|-------------------------|----------------------------------------|
| `concepts/`   | `wiki/concepts/`        | Concetti architetturali Laraxot/Xot    |
| `modules/`    | `wiki/modules/`         | Pagina sintetica per ogni modulo       |
| `themes/`     | `wiki/themes/`          | Pagina sintetica per ogni tema         |
| `guides/`     | `wiki/guides/`          | Guide compilate (how-to)               |
| `entities/`   | `wiki/entities/`        | Model, Service, Repository chiave      |
| `decisions/`  | `wiki/decisions/`       | Architectural Decision Records (ADR)   |

Per wiki di **modulo** (`Modules/<Name>/docs/wiki/`):

| File/Dir          | Contenuto                                   |
|-------------------|---------------------------------------------|
| `index.md`        | Indice del modulo                           |
| `overview.md`     | Panoramica, scopo, dipendenze               |
| `architecture.md` | Struttura interna, pattern usati            |
| `api-2.md`          | Interfacce pubbliche (Actions, Models, API) |
| `guides/`         | How-to specifici del modulo                 |
| `log.md`          | Log append-only del modulo                  |

---

## Stack FixCity — Vocabolario Wiki
## Stack Notify — Vocabolario Wiki

Termini specifici del progetto da usare consistentemente:

| Termine          | Significato                                               |
|------------------|-----------------------------------------------------------|
| `Laraxot`        | Framework base, pattern architetturale                    |
| `XotBase*`       | Classi base (XotBaseModel, XotBaseAction, etc.)           |
| `Folio`          | Routing file-based Laravel (frontend)                     |
| `Filament`       | Panel admin (backend)                                     |
| `Volt`           | Componenti Livewire single-file                           |
| `Module`         | Unità funzionale in `laravel/Modules/`                    |
| `Theme`          | Presentazione in `laravel/Themes/`                        |
| `SSOT`           | Single Source of Truth — documento master per un topic    |
| `raw`            | File in `docs/` — sorgenti immutabili                     |
| `wiki`           | File in `docs/wiki/` — conoscenza compilata               |

---

## Note sul Contesto FixCity
## Note sul Contesto Notify

- **13.174+ file raw** nei moduli — non si leggono tutti in una sessione
- **Molti archivi obsoleti** (Xot/archive/, Cms/archive/, etc.) — ignorarli nel lint
- **DRY**: niente duplicati — aggiornare SSOT esistente
- **Lingua**: documentazione mista italiano/inglese — accettabile
- **Modulo Xot** = base di tutto, compilare la sua wiki per prima


---

## Fonte: `docs/wiki/session-summary.md`

---
title: "LLM Wiki Integration - Session Summary"
type: concept
tags: [session, summary]
created: 2026-07-14
updated: 2026-11-23
qmd: "session-summary llm wiki integration - session summary"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./agents-2.md"
  - "./bmad-method.md"
  - "./index.md"
  - "./log.md"
  - "./notify-conflict-check-2.md"
  - "./notify-conflict-check-1.md"
  - "reference/raccolta-conoscenza.md#notify-conflict-check-ddad6f1993"
  - "./notify-restore-2.md"
---

# LLM Wiki Integration - Session Summary

> **Date**: 2026-04-15
> **Based on**: Karpathy's LLM Wiki pattern
> **Source**: https://gist.github.com/karpathy/442a6bf555914893e9891c11519de94f
> **Status**: ✅ Complete and Committed

## What Was Done

### 1. ✅ Research and Analysis

- Studied Karpathy's LLM Wiki concept from multiple sources
- Analyzed the three-layer architecture (raw/wiki/schema)
- Understood ingest/query/lint workflows
- Mapped Karpathy's structure to our Laraxot project conventions

### 2. ✅ Project-Wide Wiki Structure

Created complete wiki structure in `./docs/wiki/`:

```
docs/wiki/
├── README.md                 # Complete integration guide
├── agents-2.md                 # Schema file for LLM agents (16KB)
├── quick-reference.md        # Quick daily reference
├── overview.md               # High-level synthesis
├── index.md                  # Content catalog
├── log.md                    # Activity log
├── schema.md                 # Additional schema documentation
│
├── _templates/               # Page templates
│   ├── concept.md
│   ├── entity.md
│   ├── source.md
│   └── comparison.md
│
├── raw/                      # Immutable sources
│   ├── articles/
│   ├── papers/
│   └── notes/
│
└── wiki/                     # LLM-generated content
    ├── concepts/
    ├── entities/
    ├── sources/
    ├── comparisons/
    ├── decisions/
    ├── troubleshooting/
    └── _archive/
```

### 3. ✅ Agent Instructions (agents-2.md)

Created comprehensive 16KB schema file with:

- **Role Definition**: LLM Wiki Maintainer
- **Strict Rules**: 
  - raw/ is READ-ONLY
  - All pages MUST use frontmatter
  - DRY knowledge (one concept = one page)
  - Link heavily (3+ incoming, 3+ outgoing)
  - Atomic commits
- **Three Workflows**:
  - **Ingest**: source → wiki pages
  - **Query**: synthesize with citations
  - **Lint**: resolve contradictions/orphans/stale
- **Examples**: Valid pages, index entries, log entries
- **Quality Gates**: Checklists before committing

### 4. ✅ Module Wiki Integration

Created `Modules/Xot/docs/llm-wiki-integration.md`:

- When to use module wiki vs project wiki
- Module wiki structure and templates
- Cross-linking strategies (module ↔ project)
- Module-specific ingestion workflow
- Best practices for module wikis

### 5. ✅ Obsidian Configuration

Complete Obsidian setup in `docs/.obsidian/`:

- `app.json` - Core settings (wikilinks enabled, attachment path)
- `appearance.json` - Theme and fonts
- `hotkeys.json` - Keyboard shortcuts
- `README.md` - Setup guide with plugin recommendations

**Recommended Plugins**:
- Dataview (frontmatter queries)
- Templater (advanced templates)
- QuickAdd (rapid page creation)
- Obsidian Git (auto-commit)

### 6. ✅ Tool Installation

- **qmd**: Installed globally (`npm install -g --prefix "$HOME/.npm-global" @tobilu/qmd`)
  - Local markdown search engine
  - Hybrid BM25 + vector + LLM re-ranking
  - Usage: `qmd serve ./docs/wiki`

### 7. ✅ Automation Scripts

Created `bashscripts/ai/init-llm-wiki.sh`:

- Initialize wiki structure for any module or theme
- Usage: `bashscripts/ai/init-llm-wiki.sh {module|theme} {Name}`
- Example: `bashscripts/ai/init-llm-wiki.sh module App`
- Creates complete directory structure with templates
- Generates module-specific agents-2.md

### 8. ✅ Documentation Updates

- **qwen-2.md**: Added LLM Wiki rules to memories
- **Modules**: Created wiki structure in all modules (already existed from previous session)
- **Themes**: Created wiki structure in all themes (already existed from previous session)

### 9. ✅ Git Commits

All changes committed and pushed:

```bash
# Bashscripts submodule
commit 4977db76: feat: add init-llm-wiki.sh for LLM Wiki initialization

# Main repository
commit a21032a60: docs: integrate Karpathy LLM Wiki pattern
```

## Architecture Summary

### Three-Layer Model

| Layer | Location | Purpose | Mutable? |
|-------|----------|---------|----------|
| **raw/** | `docs/raw/` | Immutable sources | ❌ NEVER |
| **wiki/** | `docs/wiki/` | LLM-generated knowledge | ✅ YES |
| **schema** | `docs/wiki/agents-2.md` | Agent instructions | ✅ YES |

### Module Wiki

| Layer | Location | Purpose |
|-------|----------|---------|
| **raw/** | `Modules/{Name}/docs/llm-wiki/raw/` | Module sources | ❌ NEVER |
| **wiki/** | `Modules/{Name}/docs/llm-wiki/` | Module knowledge | ✅ YES |
| **schema** | `Modules/{Name}/docs/llm-wiki/agents-2.md` | Module agent rules | ✅ YES |

## Workflows

### Ingest Workflow

```
1. Place source in docs/raw/articles/
2. User: "ingest docs/raw/articles/filename.md"
3. LLM reads source, extracts concepts
4. Creates/updates wiki pages
5. Updates index.md and log.md
6. Commits changes
```

### Query Workflow

```
1. User asks question
2. LLM searches wiki/index.md
3. Reads relevant wiki pages
4. Synthesizes answer with citations
5. Creates new pages for valuable insights
```

### Lint Workflow

```
1. User: "lint wiki"
2. LLM scans for:
   - Contradictions
   - Orphan pages
   - Stale claims
   - Missing cross-references
3. Reports findings
4. Applies fixes (if approved)
```

## Next Steps

### Immediate (This Week)

1. **Ingest First Source**:
   ```bash
   # Place a source file
   cp ~/Downloads/article.md docs/raw/articles/
   
   # Ingest via LLM
   User: "ingest docs/raw/articles/article.md"
   ```

2. **Configure Obsidian**:
   - Open `./docs` folder as vault
   - Enable plugins (Dataview, Templater)
   - Install Web Clipper browser extension

3. **Initialize Module Wikis** (if not already done):
   ```bash
   bashscripts/ai/init-llm-wiki.sh module App
   bashscripts/ai/init-llm-wiki.sh module Forecast
   bashscripts/ai/init-llm-wiki.sh theme Sixteen
   ```

### Short-Term (Next 2 Weeks)

1. **Ingest 5-10 Critical Documents**:
   - Architecture decisions
   - Pattern documentation
   - Troubleshooting guides
   - Technology deep-dives

2. **Set Up Weekly Lint Schedule**:
   - Run lint every Friday
   - Resolve contradictions
   - Archive stale sources

3. **Train Team Agents**:
   - Show AI agents how to use wiki
   - Add wiki rules to agent instructions
   - Create examples in log.md

### Long-Term (Ongoing)

1. **Use Wiki for All Architecture Queries**
2. **Cross-Link Module Wikis ↔ Project Wiki**
3. **Grow to 50+ Pages** (then install qmd for search)
4. **Export Presentations** via Marp from wiki content

## Files Created/Modified

### Project Root (docs/)

- ✅ `docs/wiki/README.md` - Integration guide
- ✅ `docs/wiki/agents-2.md` - Agent instructions (16KB)
- ✅ `docs/wiki/quick-reference.md` - Quick reference
- ✅ `docs/wiki/overview.md` - High-level synthesis
- ✅ `docs/wiki/index.md` - Content catalog
- ✅ `docs/wiki/log.md` - Activity log
- ✅ `docs/wiki/schema.md` - Schema docs
- ✅ `docs/wiki/_templates/concept.md`
- ✅ `docs/wiki/_templates/entity.md`
- ✅ `docs/wiki/_templates/source.md`
- ✅ `docs/wiki/_templates/comparison.md`
- ✅ `docs/.obsidian/app.json`
- ✅ `docs/.obsidian/appearance.json`
- ✅ `docs/.obsidian/hotkeys.json`
- ✅ `docs/.obsidian/README.md`
- ✅ `docs/raw/articles/` (directory)
- ✅ `docs/raw/papers/` (directory)
- ✅ `docs/raw/notes/` (directory)

### Modules

- ✅ `Modules/Xot/docs/llm-wiki-integration.md` - Module wiki guide

### Scripts

- ✅ `bashscripts/ai/init-llm-wiki.sh` - Wiki initialization script

### Configuration

- ✅ `qwen-2.md` - Updated with LLM Wiki rules

## Tools Installed

- ✅ **qmd** (npm global) - Local markdown search
- ✅ **Obsidian** configuration - Wiki browsing
- ⏳ **Marp** (optional) - Markdown-to-slides (not installed yet)
- ⏳ **Dataview** (optional) - Obsidian plugin (user needs to install)

## Related Documentation

- [Karpathy's Original Gist](https://gist.github.com/karpathy/442a6bf555914893e9891c11519de94f)
- [Complete Integration Guide](docs/wiki/README.md)
- [Agent Instructions](docs/wiki/agents-2.md)
- [Quick Reference](domain-07.md)
- [Module Wiki Guide](Modules/Xot/docs/llm-wiki-integration.md)
- [Obsidian Setup](docs/.obsidian/README.md)

## Success Criteria

- ✅ Wiki structure created and documented
- ✅ Agent instructions comprehensive
- ✅ Templates ready for use
- ✅ Obsidian configured
- ✅ Automation script available
- ✅ All changes committed and pushed
- ⏳ First source ingested (next step)
- ⏳ Weekly lint schedule established (next step)
- ⏳ 50+ wiki pages created (ongoing)

---

**Session Complete** - Ready for first ingestion! 🚀

---

<!-- Merged from session-summary-2.md, which collided with this file on case-insensitive filesystems. -->

---
# LLM Wiki Integration - Session Summary

> **Date**: 2026-04-15
> **Based on**: Karpathy's LLM Wiki pattern
> **Source**: https://gist.github.com/karpathy/442a6bf555914893e9891c11519de94f
> **Status**: ✅ Complete and Committed

## What Was Done

### 1. ✅ Research and Analysis

- Studied Karpathy's LLM Wiki concept from multiple sources
- Analyzed the three-layer architecture (raw/wiki/schema)
- Understood ingest/query/lint workflows
- Mapped Karpathy's structure to our Laraxot project conventions

### 2. ✅ Project-Wide Wiki Structure

Created complete wiki structure in `./docs/wiki/`:

```
docs/wiki/
├── README.md                 # Complete integration guide
├── agents-2.md                 # Schema file for LLM agents (16KB)
├── quick-reference.md        # Quick daily reference
├── overview.md               # High-level synthesis
├── index.md                  # Content catalog
├── log.md                    # Activity log
├── schema.md                 # Additional schema documentation
│
├── _templates/               # Page templates
│   ├── concept.md
│   ├── entity.md
│   ├── source.md
│   └── comparison.md
│
├── raw/                      # Immutable sources
│   ├── articles/
│   ├── papers/
│   └── notes/
│
└── wiki/                     # LLM-generated content
    ├── concepts/
    ├── entities/
    ├── sources/
    ├── comparisons/
    ├── decisions/
    ├── troubleshooting/
    └── _archive/
```

### 3. ✅ Agent Instructions (agents-2.md)

Created comprehensive 16KB schema file with:

- **Role Definition**: LLM Wiki Maintainer
- **Strict Rules**: 
  - raw/ is READ-ONLY
  - All pages MUST use frontmatter
  - DRY knowledge (one concept = one page)
  - Link heavily (3+ incoming, 3+ outgoing)
  - Atomic commits
- **Three Workflows**:
  - **Ingest**: source → wiki pages
  - **Query**: synthesize with citations
  - **Lint**: resolve contradictions/orphans/stale
- **Examples**: Valid pages, index entries, log entries
- **Quality Gates**: Checklists before committing

### 4. ✅ Module Wiki Integration

Created `Modules/Xot/docs/llm-wiki-integration.md`:

- When to use module wiki vs project wiki
- Module wiki structure and templates
- Cross-linking strategies (module ↔ project)
- Module-specific ingestion workflow
- Best practices for module wikis

### 5. ✅ Obsidian Configuration

Complete Obsidian setup in `docs/.obsidian/`:

- `app.json` - Core settings (wikilinks enabled, attachment path)
- `appearance.json` - Theme and fonts
- `hotkeys.json` - Keyboard shortcuts
- `README.md` - Setup guide with plugin recommendations

**Recommended Plugins**:
- Dataview (frontmatter queries)
- Templater (advanced templates)
- QuickAdd (rapid page creation)
- Obsidian Git (auto-commit)

### 6. ✅ Tool Installation

- **qmd**: Installed globally (`npm install -g --prefix "$HOME/.npm-global" @tobilu/qmd`)
  - Local markdown search engine
  - Hybrid BM25 + vector + LLM re-ranking
  - Usage: `qmd serve ./docs/wiki`

### 7. ✅ Automation Scripts

Created `bashscripts/ai/init-llm-wiki.sh`:

- Initialize wiki structure for any module or theme
- Usage: `bashscripts/ai/init-llm-wiki.sh {module|theme} {Name}`
- Example: `bashscripts/ai/init-llm-wiki.sh module Fixcity`
- Creates complete directory structure with templates
- Generates module-specific agents-2.md

### 8. ✅ Documentation Updates

- **qwen-2.md**: Added LLM Wiki rules to memories
- **Modules**: Created wiki structure in all modules (already existed from previous session)
- **Themes**: Created wiki structure in all themes (already existed from previous session)

### 9. ✅ Git Commits

All changes committed and pushed:

```bash
# Bashscripts submodule
commit 4977db76: feat: add init-llm-wiki.sh for LLM Wiki initialization

# Main repository
commit a21032a60: docs: integrate Karpathy LLM Wiki pattern
```

## Architecture Summary

### Three-Layer Model

| Layer | Location | Purpose | Mutable? |
|-------|----------|---------|----------|
| **raw/** | `docs/raw/` | Immutable sources | ❌ NEVER |
| **wiki/** | `docs/wiki/` | LLM-generated knowledge | ✅ YES |
| **schema** | `docs/wiki/agents-2.md` | Agent instructions | ✅ YES |

### Module Wiki

| Layer | Location | Purpose |
|-------|----------|---------|
| **raw/** | `Modules/{Name}/docs/llm-wiki/raw/` | Module sources | ❌ NEVER |
| **wiki/** | `Modules/{Name}/docs/llm-wiki/` | Module knowledge | ✅ YES |
| **schema** | `Modules/{Name}/docs/llm-wiki/agents-2.md` | Module agent rules | ✅ YES |

## Workflows

### Ingest Workflow

```
1. Place source in docs/raw/articles/
2. User: "ingest docs/raw/articles/filename.md"
3. LLM reads source, extracts concepts
4. Creates/updates wiki pages
5. Updates index.md and log.md
6. Commits changes
```

### Query Workflow

```
1. User asks question
2. LLM searches wiki/index.md
3. Reads relevant wiki pages
4. Synthesizes answer with citations
5. Creates new pages for valuable insights
```

### Lint Workflow

```
1. User: "lint wiki"
2. LLM scans for:
   - Contradictions
   - Orphan pages
   - Stale claims
   - Missing cross-references
3. Reports findings
4. Applies fixes (if approved)
```

## Next Steps

### Immediate (This Week)

1. **Ingest First Source**:
   ```bash
   # Place a source file
   cp ~/Downloads/article.md docs/raw/articles/
   
   # Ingest via LLM
   User: "ingest docs/raw/articles/article.md"
   ```

2. **Configure Obsidian**:
   - Open `./docs` folder as vault
   - Enable plugins (Dataview, Templater)
   - Install Web Clipper browser extension

3. **Initialize Module Wikis** (if not already done):
   ```bash
   bashscripts/ai/init-llm-wiki.sh module Fixcity
   bashscripts/ai/init-llm-wiki.sh module Predict
   bashscripts/ai/init-llm-wiki.sh theme Sixteen
   ```

### Short-Term (Next 2 Weeks)

1. **Ingest 5-10 Critical Documents**:
   - Architecture decisions
   - Pattern documentation
   - Troubleshooting guides
   - Technology deep-dives

2. **Set Up Weekly Lint Schedule**:
   - Run lint every Friday
   - Resolve contradictions
   - Archive stale sources

3. **Train Team Agents**:
   - Show AI agents how to use wiki
   - Add wiki rules to agent instructions
   - Create examples in log.md

### Long-Term (Ongoing)

1. **Use Wiki for All Architecture Queries**
2. **Cross-Link Module Wikis ↔ Project Wiki**
3. **Grow to 50+ Pages** (then install qmd for search)
4. **Export Presentations** via Marp from wiki content

## Files Created/Modified

### Project Root (docs/)

- ✅ `docs/wiki/README.md` - Integration guide
- ✅ `docs/wiki/agents-2.md` - Agent instructions (16KB)
- ✅ `docs/wiki/quick-reference.md` - Quick reference
- ✅ `docs/wiki/overview.md` - High-level synthesis
- ✅ `docs/wiki/index.md` - Content catalog
- ✅ `docs/wiki/log.md` - Activity log
- ✅ `docs/wiki/schema.md` - Schema docs
- ✅ `docs/wiki/_templates/concept.md`
- ✅ `docs/wiki/_templates/entity.md`
- ✅ `docs/wiki/_templates/source.md`
- ✅ `docs/wiki/_templates/comparison.md`
- ✅ `docs/.obsidian/app.json`
- ✅ `docs/.obsidian/appearance.json`
- ✅ `docs/.obsidian/hotkeys.json`
- ✅ `docs/.obsidian/README.md`
- ✅ `docs/raw/articles/` (directory)
- ✅ `docs/raw/papers/` (directory)
- ✅ `docs/raw/notes/` (directory)

### Modules

- ✅ `Modules/Xot/docs/llm-wiki-integration.md` - Module wiki guide

### Scripts

- ✅ `bashscripts/ai/init-llm-wiki.sh` - Wiki initialization script

### Configuration

- ✅ `qwen-2.md` - Updated with LLM Wiki rules

## Tools Installed

- ✅ **qmd** (npm global) - Local markdown search
- ✅ **Obsidian** configuration - Wiki browsing
- ⏳ **Marp** (optional) - Markdown-to-slides (not installed yet)
- ⏳ **Dataview** (optional) - Obsidian plugin (user needs to install)

## Related Documentation

- [Karpathy's Original Gist](https://gist.github.com/karpathy/442a6bf555914893e9891c11519de94f)
- [Complete Integration Guide](docs/wiki/README.md)
- [Agent Instructions](docs/wiki/agents-2.md)
- [Quick Reference](domain-07.md)
- [Module Wiki Guide](Modules/Xot/docs/llm-wiki-integration.md)
- [Obsidian Setup](docs/.obsidian/README.md)

## Success Criteria

- ✅ Wiki structure created and documented
- ✅ Agent instructions comprehensive
- ✅ Templates ready for use
- ✅ Obsidian configured
- ✅ Automation script available
- ✅ All changes committed and pushed
- ⏳ First source ingested (next step)
- ⏳ Weekly lint schedule established (next step)
- ⏳ 50+ wiki pages created (ongoing)

---

**Session Complete** - Ready for first ingestion! 🚀


---

## Fonte: `docs/wiki/theme/sixteen/analysis/index.md`

---
title: "index.md (alias)"
status: superseded
superseded_by: "../../../../theme/sixteen/analysis/index.md"
type: alias
updated: 2026-11-25
qmd: "index.md alias superseded consolidate"
---

# Alias (superseded)

Canonico: [`../../../../theme/sixteen/analysis/index.md`](domain-07.md).

Questo path resta solo per link storici; non aggiungere contenuto qui.


---

## Fonte: `docs/work-completed-01.md`

---
title: "work completed 2025 10 01"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "work completed 2025 10 01"
issues: []
discussions: []
---

# ✅ LAVORO COMPLETATO - 2025-10-01

**Data**: 2025-10-01  
**Tipo**: Aggiornamento Roadmap e Documentazione  
**Status**: ✅ COMPLETATO  

---

title: "work completed 2025 10 01"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "work completed 2025 10 01"
issues: []
discussions: []
## 🎯 OBIETTIVO

Aggiornare e sincronizzare tutte le roadmap e la documentazione dei moduli e temi del progetto FixCity,
portandole allo stato attuale (Q4 2025) e allineandole con i progressi effettivi del progetto.

---

## ✅ LAVORO SVOLTO

### 1. 📊 Analisi Stato Attuale
- ✅ Analizzate tutte le roadmap esistenti
- ✅ Verificato stato documentazione di 18 moduli
- ✅ Verificato stato documentazione di 2 temi
- ✅ Identificate aree da aggiornare

### 2. 📝 Aggiornamento Roadmap Principali

#### roadmap-status-summary-2.md
- ✅ Aggiornata data a 2025-10-01
- ✅ Aggiornato status generale: Fase 1 completata, Fase 2 in corso
- ✅ Aggiunte metriche: Test Coverage 65%, Production Status: STAGING READY
- ✅ Aggiornato Executive Summary con focus Q4 2025
- ✅ Aggiornata sezione progressi chiave
- ✅ Aggiornato footer con Current Sprint: Q4 2025 - Feature Expansion

**File**: `/roadmap-status-summary-2.md`

---

### 3. 📚 Nuovi Documenti Creati

#### DOCUMENTATION_STATUS.md
**Contenuto**:
- ✅ Stato documentazione per tutti i 18 moduli
- ✅ Stato documentazione per 2 temi
- ✅ Metriche coverage: Core 90%, Support 70%, Features 50%, Enterprise 40%
- ✅ Priorità immediate per prossimi 30 giorni
- ✅ Roadmap documentazione Q4 2025
- ✅ Collegamenti a tutte le roadmap

**File**: `/project_docs/DOCUMENTATION_STATUS.md`

---

#### documentation-index.md
**Contenuto**:
- ✅ Indice completo di tutta la documentazione progetto
- ✅ Sezioni per ogni modulo con link a docs
- ✅ Sezioni per temi con link a docs
- ✅ Roadmap strategiche
- ✅ Guide e best practices
- ✅ Strumenti e qualità
- ✅ Timeline progetto Q4 2025 - Q2 2026
- ✅ Metriche di successo
- ✅ Link utili e contatti

**File**: `/documentation-index.md`

---

#### quick-start-2.md
**Contenuto**:
- ✅ Guida rapida per sviluppatori
- ✅ Prerequisiti e setup iniziale
- ✅ Regole fondamentali Laraxot (CRITICAL)
- ✅ Cosa NON fare mai
- ✅ Struttura progetto
- ✅ Comandi utili
- ✅ Workflow sviluppo
- ✅ Sistema traduzioni
- ✅ Testing
- ✅ Debug tools
- ✅ Best practices
- ✅ Troubleshooting
- ✅ Link utili

**File**: `/quick-start-2.md`

---

### 4. 🎫 Aggiornamento Roadmap Modulo Fixcity

**File**: `/laravel/Modules/Fixcity/docs/ROADMAP_2025.md`

**Modifiche**:
- ✅ Aggiornato status API Development: 20% → 45%
- ✅ Aggiornato status Mobile Optimization: 30% → 55%
- ✅ Aggiornato timeline: Q1 2025 → Q4 2025 (in corso)
- ✅ Aggiornato status Code Quality: 95% con nota PHPStan Level 9
- ✅ Aggiornato status Documentation: 60% → 75%
- ✅ Spostato AI/ML Integration: Q2 2025 → Q1 2026
- ✅ Spostato Advanced Analytics: Q2 2025 → Q1 2026
- ✅ Spostato Workflow Automation: Q3 2025 → Q2 2026
- ✅ Aggiornato Implementation Plan: Q1-Q3 2025 → Q4 2025-Q2 2026
- ✅ Aggiornato Success Criteria: Q1 2025 Goals → Q4 2025 Goals (Current)
- ✅ Aggiornato Last Updated: 2025-10-01

---

### 5. 👥 Aggiornamento Roadmap Modulo User

**File**: `/laravel/Modules/User/docs/ROADMAP.md`

**Modifiche**:
- ✅ Ristrutturato "Prossimi Passi" in Q4 2025 e Q1 2026
- ✅ Aggiunto status percentuale per task Q4 2025:
  - 2FA: 60% completato
  - Social Login: 40% completato
  - Performance auth: 30% completato
- ✅ Spostato SSO e Security Hardening a Q1 2026
- ✅ Aggiunti nuovi task Q1 2026: API authentication, User analytics
- ✅ Corretto line length per compliance markdown
- ✅ Corretta numerazione liste

---

### 6. 🎨 Aggiornamento Roadmap Tema Sixteen

**File**: `/laravel/Themes/Sixteen/docs/ROADMAP_2025.md`

**Modifiche**:
- ✅ Aggiornato status generale: 70% → 75%
- ✅ Aggiornato AGID Compliance: 85% → 90%
- ✅ Aggiunto Last Updated: 2025-10-01
- ✅ Aggiornato status AGID Compliance Completion: 85% → 90%
- ✅ Aggiornato status Mobile Optimization: 60% → 70%
- ✅ Aggiornato timeline: Q1 2025 → Q4 2025 (in corso)
- ✅ Aggiornato status Performance Optimization: 70% → 78%
- ✅ Aggiunta nota: Lighthouse score 85/100
- ✅ Aggiornato status Documentation: 50% → 65%
- ✅ Spostato Advanced Design System: Q2 2025 → Q1 2026
- ✅ Spostato Advanced Components: Q2 2025 → Q1 2026
- ✅ Spostato Developer Experience: Q3 2025 → Q2 2026
- ✅ Aggiornato Implementation Plan: Q1-Q3 2025 → Q4 2025-Q2 2026
- ✅ Aggiornato Success Criteria: Q1 2025 Goals → Q4 2025 Goals (Current)

---

## 📊 METRICHE FINALI

### Documenti Aggiornati
- ✅ 1 roadmap master aggiornata
- ✅ 3 roadmap moduli aggiornate (Fixcity, User, Sixteen)
- ✅ 3 nuovi documenti creati

### Documenti Creati
- ✅ DOCUMENTATION_STATUS.md (65% coverage documentazione)
- ✅ documentation-index.md (indice completo)
- ✅ quick-start-2.md (guida sviluppatori)
- ✅ WORK_COMPLETED_2025-10-01.md (questo documento)

### Coverage Documentazione
- **Moduli Core**: 90% ✅
- **Moduli Support**: 70% 🚧
- **Moduli Features**: 50% 🚧
- **Moduli Enterprise**: 40% 📋
- **Temi**: 60% 🚧
- **Generale**: 65% 🚧

---

## 🎯 STATO PROGETTO POST-AGGIORNAMENTO

### Timeline Corrente
- **Q4 2025 (Ottobre-Dicembre)**: CURRENT
  - Focus: API Development, Mobile Optimization, AGID Compliance
  - Status: IN CORSO

### Prossimi Milestone
- **Dicembre 2025**: Completamento Fase 2 (Feature Expansion)
- **Marzo 2026**: Completamento AI/ML Integration
- **Giugno 2026**: Completamento Workflow Automation

### Metriche Chiave
- **PHPStan Level 9**: ✅ 0 errori
- **Filament 4.x**: ✅ Compatibile
- **Test Coverage**: 🚧 65% (target 80%)
- **AGID Compliance**: 🚧 90% (target 100%)
- **Documentation**: 🚧 65% (target 95%)

---

## 📋 PROSSIMI PASSI CONSIGLIATI

### Immediate (Prossimi 7 giorni)
1. ✅ Completato: Aggiornamento roadmap
2. 📋 Review team delle roadmap aggiornate
3. 📋 Validazione timeline Q4 2025
4. 📋 Pianificazione sprint ottobre

### Short Term (Prossimi 30 giorni)
1. 📋 Completare API documentation Fixcity
2. 📋 Completare User guide 2FA/SSO
3. 📋 Completare UI component documentation
4. 📋 Raggiungere AGID compliance 100%

### Medium Term (Q4 2025)
1. 📋 API v1 Fixcity completa
2. 📋 Mobile interface ottimizzata
3. 📋 Test coverage 70%
4. 📋 Documentation 75%

---

## 🔗 DOCUMENTI PRINCIPALI

### Roadmap
- **[ROADMAP_STATUS_SUMMARY.md](domain-12.md#roadmap-status-summary-d922d02b36)** - Status generale
- **[MASTER_ROADMAP.md](./laravel/master_roadmap.md)** - Roadmap strategica 18 mesi
- **[roadmap-master.md](domain-12.md#roadmap-master-f83e3cc5ab)** - Consolidamento moduli

### Documentazione
- **[documentation-index.md](integrations-03.md)** - Indice completo
- **[DOCUMENTATION_STATUS.md](./project_docs/documentation-status-3.md)** - Stato documentazione
- **[quick-start-2.md](integrations-05.md)** - Guida rapida sviluppatori

### Moduli Principali
- **[Fixcity ROADMAP_2025.md](./laravel/Modules/Fixcity/docs/roadmap_2025.md)**

---

## ✅ CHECKLIST COMPLETAMENTO

### Analisi
- [x] Analizzate tutte le roadmap esistenti
- [x] Verificato stato documentazione moduli
- [x] Identificate aree da aggiornare

### Aggiornamenti
- [x] roadmap-status-summary-2.md aggiornato
- [x] Fixcity ROADMAP_2025.md aggiornato
- [x] User ROADMAP.md aggiornato
- [x] Sixteen ROADMAP_2025.md aggiornato

### Nuovi Documenti
- [x] DOCUMENTATION_STATUS.md creato
- [x] documentation-index.md creato
- [x] quick-start-2.md creato
- [x] WORK_COMPLETED_2025-10-01.md creato

### Qualità
- [x] Markdown lint errors corretti
- [x] Link verificati
- [x] Date aggiornate
- [x] Timeline sincronizzate

---

## 📞 CONTATTI

Per domande su questo aggiornamento:
- **Email**: dev@fixcity.it
- **Slack**: #fixcity-dev
- **GitHub**: [laraxot/fixcity](https://github.com/laraxot/fixcity)
- **Email**: dev@ptv.it
- **Slack**: #ptv-dev
- **GitHub**: [laraxot/ptv](https://github.com/laraxot/ptv)

---

**Completato da**: Cascade AI  
**Data Completamento**: 2025-10-01  
**Durata Lavoro**: ~2 ore  
**Status**: ✅ COMPLETATO  

---

*Questo documento riassume tutto il lavoro svolto per l'aggiornamento delle roadmap e della documentazione.
Per dettagli specifici, consultare i singoli file aggiornati.*


---

## Fonte: `docs/work-completed-3.md`

---
title: "work completed 2025 10 01"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "work completed 2025 10 01"
issues: []
discussions: []
---

# ✅ LAVORO COMPLETATO - 2025-10-01

**Data**: 2025-10-01  
**Tipo**: Aggiornamento Roadmap e Documentazione  
**Status**: ✅ COMPLETATO  

## 🎯 OBIETTIVO

## ✅ LAVORO SVOLTO

### 1. 📊 Analisi Stato Attuale
- ✅ Analizzate tutte le roadmap esistenti
- ✅ Verificato stato documentazione di 18 moduli
- ✅ Verificato stato documentazione di 2 temi
- ✅ Identificate aree da aggiornare

### 2. 📝 Aggiornamento Roadmap Principali

#### roadmap-status-summary-2.md
- ✅ Aggiornata data a 2025-10-01
- ✅ Aggiornato status generale: Fase 1 completata, Fase 2 in corso
- ✅ Aggiunte metriche: Test Coverage 65%, Production Status: STAGING READY
- ✅ Aggiornato Executive Summary con focus Q4 2025
- ✅ Aggiornata sezione progressi chiave
- ✅ Aggiornato footer con Current Sprint: Q4 2025 - Feature Expansion

**File**: `/roadmap-status-summary-2.md`

---

### 3. 📚 Nuovi Documenti Creati

#### DOCUMENTATION_STATUS.md
**Contenuto**:
- ✅ Stato documentazione per tutti i 18 moduli
- ✅ Stato documentazione per 2 temi
- ✅ Metriche coverage: Core 90%, Support 70%, Features 50%, Enterprise 40%
- ✅ Priorità immediate per prossimi 30 giorni
- ✅ Roadmap documentazione Q4 2025
- ✅ Collegamenti a tutte le roadmap

**File**: `/project_docs/DOCUMENTATION_STATUS.md`

---

#### documentation-index.md
**Contenuto**:
- ✅ Indice completo di tutta la documentazione progetto
- ✅ Sezioni per ogni modulo con link a docs
- ✅ Sezioni per temi con link a docs
- ✅ Roadmap strategiche
- ✅ Guide e best practices
- ✅ Strumenti e qualità
- ✅ Timeline progetto Q4 2025 - Q2 2026
- ✅ Metriche di successo
- ✅ Link utili e contatti

**File**: `/documentation-index.md`

---

#### quick-start-2.md
**Contenuto**:
- ✅ Guida rapida per sviluppatori
- ✅ Prerequisiti e setup iniziale
- ✅ Regole fondamentali Laraxot (CRITICAL)
- ✅ Cosa NON fare mai
- ✅ Struttura progetto
- ✅ Comandi utili
- ✅ Workflow sviluppo
- ✅ Sistema traduzioni
- ✅ Testing
- ✅ Debug tools
- ✅ Best practices
- ✅ Troubleshooting
- ✅ Link utili

**File**: `/quick-start-2.md`

---

### 4. 🎫 Aggiornamento Roadmap Modulo Fixcity

**File**: `/laravel/Modules/Fixcity/docs/ROADMAP_2025.md`

**Modifiche**:
- ✅ Aggiornato status API Development: 20% → 45%
- ✅ Aggiornato status Mobile Optimization: 30% → 55%
- ✅ Aggiornato timeline: Q1 2025 → Q4 2025 (in corso)
- ✅ Aggiornato status Code Quality: 95% con nota PHPStan Level 9
- ✅ Aggiornato status Documentation: 60% → 75%
- ✅ Spostato AI/ML Integration: Q2 2025 → Q1 2026
- ✅ Spostato Advanced Analytics: Q2 2025 → Q1 2026
- ✅ Spostato Workflow Automation: Q3 2025 → Q2 2026
- ✅ Aggiornato Implementation Plan: Q1-Q3 2025 → Q4 2025-Q2 2026
- ✅ Aggiornato Success Criteria: Q1 2025 Goals → Q4 2025 Goals (Current)
- ✅ Aggiornato Last Updated: 2025-10-01

---

### 5. 👥 Aggiornamento Roadmap Modulo User

**File**: `/laravel/Modules/User/docs/roadmap-2.md`

**Modifiche**:
- ✅ Ristrutturato "Prossimi Passi" in Q4 2025 e Q1 2026
- ✅ Aggiunto status percentuale per task Q4 2025:
  - 2FA: 60% completato
  - Social Login: 40% completato
  - Performance auth: 30% completato
- ✅ Spostato SSO e Security Hardening a Q1 2026
- ✅ Aggiunti nuovi task Q1 2026: API authentication, User analytics
- ✅ Corretto line length per compliance markdown
- ✅ Corretta numerazione liste

---

### 6. 🎨 Aggiornamento Roadmap Tema Sixteen

**File**: `/laravel/Themes/Sixteen/docs/ROADMAP_2025.md`

**Modifiche**:
- ✅ Aggiornato status generale: 70% → 75%
- ✅ Aggiornato AGID Compliance: 85% → 90%
- ✅ Aggiunto Last Updated: 2025-10-01
- ✅ Aggiornato status AGID Compliance Completion: 85% → 90%
- ✅ Aggiornato status Mobile Optimization: 60% → 70%
- ✅ Aggiornato timeline: Q1 2025 → Q4 2025 (in corso)
- ✅ Aggiornato status Performance Optimization: 70% → 78%
- ✅ Aggiunta nota: Lighthouse score 85/100
- ✅ Aggiornato status Documentation: 50% → 65%
- ✅ Spostato Advanced Design System: Q2 2025 → Q1 2026
- ✅ Spostato Advanced Components: Q2 2025 → Q1 2026
- ✅ Spostato Developer Experience: Q3 2025 → Q2 2026
- ✅ Aggiornato Implementation Plan: Q1-Q3 2025 → Q4 2025-Q2 2026
- ✅ Aggiornato Success Criteria: Q1 2025 Goals → Q4 2025 Goals (Current)

---

## 📊 METRICHE FINALI

### Documenti Aggiornati
- ✅ 1 roadmap master aggiornata
- ✅ 3 roadmap moduli aggiornate (Fixcity, User, Sixteen)
- ✅ 3 nuovi documenti creati

### Documenti Creati
- ✅ DOCUMENTATION_STATUS.md (65% coverage documentazione)
- ✅ documentation-index.md (indice completo)
- ✅ quick-start-2.md (guida sviluppatori)
- ✅ WORK_COMPLETED_2025-10-01.md (questo documento)

### Coverage Documentazione
- **Moduli Core**: 90% ✅
- **Moduli Support**: 70% 🚧
- **Moduli Features**: 50% 🚧
- **Moduli Enterprise**: 40% 📋
- **Temi**: 60% 🚧
- **Generale**: 65% 🚧

---

## 🎯 STATO PROGETTO POST-AGGIORNAMENTO

### Timeline Corrente
- **Q4 2025 (Ottobre-Dicembre)**: CURRENT
  - Focus: API Development, Mobile Optimization, AGID Compliance
  - Status: IN CORSO

### Prossimi Milestone
- **Dicembre 2025**: Completamento Fase 2 (Feature Expansion)
- **Marzo 2026**: Completamento AI/ML Integration
- **Giugno 2026**: Completamento Workflow Automation

### Metriche Chiave
- **PHPStan Level 9**: ✅ 0 errori
- **Filament 4.x**: ✅ Compatibile
- **Test Coverage**: 🚧 65% (target 80%)
- **AGID Compliance**: 🚧 90% (target 100%)
- **Documentation**: 🚧 65% (target 95%)

---

## 📋 PROSSIMI PASSI CONSIGLIATI

### Immediate (Prossimi 7 giorni)
1. ✅ Completato: Aggiornamento roadmap
2. 📋 Review team delle roadmap aggiornate
3. 📋 Validazione timeline Q4 2025
4. 📋 Pianificazione sprint ottobre

### Short Term (Prossimi 30 giorni)
1. 📋 Completare API documentation Fixcity
2. 📋 Completare User guide 2FA/SSO
3. 📋 Completare UI component documentation
4. 📋 Raggiungere AGID compliance 100%

### Medium Term (Q4 2025)
1. 📋 API v1 Fixcity completa
2. 📋 Mobile interface ottimizzata
3. 📋 Test coverage 70%
4. 📋 Documentation 75%

---

## 🔗 DOCUMENTI PRINCIPALI

### Roadmap
- **[roadmap-status-summary-2.md](domain-07.md)** - Status generale
- **[master-roadmap-2.md](master-roadmap-2.md)** - Roadmap strategica 18 mesi
- **[roadmap-master.md](domain-12.md#roadmap-master-f83e3cc5ab)** - Consolidamento moduli

### Documentazione
- **[documentation-index.md](domain-10.md#documentation-index-aa7192c054)** - Indice completo
- **[DOCUMENTATION_STATUS.md](domain-10.md#documentation-status-5aeaabed59)** - Stato documentazione
- **[quick-start-2.md](integrations-05.md)** - Guida rapida sviluppatori

### Moduli Principali
- **[Fixcity ROADMAP_2025.md](./laravel/Modules/Fixcity/docs/ROADMAP_2025.md)**
- **[User ROADMAP.md](./laravel/Modules/User/docs/roadmap-2.md)**
- **[Sixteen roadmap-3.md](../../User/docs/roadmap-3.md)**

---

## ✅ CHECKLIST COMPLETAMENTO

### Analisi
- [x] Analizzate tutte le roadmap esistenti
- [x] Verificato stato documentazione moduli
- [x] Identificate aree da aggiornare

### Aggiornamenti
- [x] roadmap-status-summary-2.md aggiornato
- [x] Fixcity roadmap-3.md aggiornato
- [x] User ROADMAP.md aggiornato
- [x] Sixteen ROADMAP_2025.md aggiornato

### Nuovi Documenti
- [x] DOCUMENTATION_STATUS.md creato
- [x] documentation-index.md creato
- [x] quick-start-2.md creato
- [x] WORK_COMPLETED_2025-10-01.md creato

### Qualità
- [x] Markdown lint errors corretti
- [x] Link verificati
- [x] Date aggiornate
- [x] Timeline sincronizzate

---

## 📞 CONTATTI

Per domande su questo aggiornamento:
- **Email**: dev@fixcity.it
- **Slack**: #fixcity-dev
- **GitHub**: [laraxot/fixcity](https://github.com/laraxot/fixcity)
- **Email**: dev@ptv.it
- **Slack**: #ptv-dev
- **GitHub**: [laraxot/ptv](https://github.com/laraxot/ptv)

---

**Completato da**: Cascade AI  
**Data Completamento**: 2025-10-01  
**Durata Lavoro**: ~2 ore  
**Status**: ✅ COMPLETATO  

---

*Questo documento riassume tutto il lavoro svolto per l'aggiornamento delle roadmap e della documentazione.
Per dettagli specifici, consultare i singoli file aggiornati.*


---

## Fonte: `docs/work-completed.md`

---
title: "work completed 2025 10"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "work completed 2025 10"
issues: []
discussions: []
---

# ✅ LAVORO COMPLETATO - 2025-10-01

**Data**: 2025-10-01  
**Tipo**: Aggiornamento Roadmap e Documentazione  
**Status**: ✅ COMPLETATO  

## 🎯 OBIETTIVO

## ✅ LAVORO SVOLTO

### 1. 📊 Analisi Stato Attuale
- ✅ Analizzate tutte le roadmap esistenti
- ✅ Verificato stato documentazione di 18 moduli
- ✅ Verificato stato documentazione di 2 temi
- ✅ Identificate aree da aggiornare

### 2. 📝 Aggiornamento Roadmap Principali

#### roadmap-status-summary-2.md
- ✅ Aggiornata data a 2025-10-01
- ✅ Aggiornato status generale: Fase 1 completata, Fase 2 in corso
- ✅ Aggiunte metriche: Test Coverage 65%, Production Status: STAGING READY
- ✅ Aggiornato Executive Summary con focus Q4 2025
- ✅ Aggiornata sezione progressi chiave
- ✅ Aggiornato footer con Current Sprint: Q4 2025 - Feature Expansion

**File**: `/roadmap-status-summary-2.md`

---

### 3. 📚 Nuovi Documenti Creati

#### DOCUMENTATION_STATUS.md
**Contenuto**:
- ✅ Stato documentazione per tutti i 18 moduli
- ✅ Stato documentazione per 2 temi
- ✅ Metriche coverage: Core 90%, Support 70%, Features 50%, Enterprise 40%
- ✅ Priorità immediate per prossimi 30 giorni
- ✅ Roadmap documentazione Q4 2025
- ✅ Collegamenti a tutte le roadmap

**File**: `/project_docs/DOCUMENTATION_STATUS.md`

---

#### documentation-index.md
**Contenuto**:
- ✅ Indice completo di tutta la documentazione progetto
- ✅ Sezioni per ogni modulo con link a docs
- ✅ Sezioni per temi con link a docs
- ✅ Roadmap strategiche
- ✅ Guide e best practices
- ✅ Strumenti e qualità
- ✅ Timeline progetto Q4 2025 - Q2 2026
- ✅ Metriche di successo
- ✅ Link utili e contatti

**File**: `/documentation-index.md`

---

#### quick-start-2.md
**Contenuto**:
- ✅ Guida rapida per sviluppatori
- ✅ Prerequisiti e setup iniziale
- ✅ Regole fondamentali Laraxot (CRITICAL)
- ✅ Cosa NON fare mai
- ✅ Struttura progetto
- ✅ Comandi utili
- ✅ Workflow sviluppo
- ✅ Sistema traduzioni
- ✅ Testing
- ✅ Debug tools
- ✅ Best practices
- ✅ Troubleshooting
- ✅ Link utili

**File**: `/quick-start-2.md`

---

### 4. 🎫 Aggiornamento Roadmap Modulo Fixcity

**File**: `/laravel/Modules/Fixcity/docs/ROADMAP_2025.md`

**Modifiche**:
- ✅ Aggiornato status API Development: 20% → 45%
- ✅ Aggiornato status Mobile Optimization: 30% → 55%
- ✅ Aggiornato timeline: Q1 2025 → Q4 2025 (in corso)
- ✅ Aggiornato status Code Quality: 95% con nota PHPStan Level 9
- ✅ Aggiornato status Documentation: 60% → 75%
- ✅ Spostato AI/ML Integration: Q2 2025 → Q1 2026
- ✅ Spostato Advanced Analytics: Q2 2025 → Q1 2026
- ✅ Spostato Workflow Automation: Q3 2025 → Q2 2026
- ✅ Aggiornato Implementation Plan: Q1-Q3 2025 → Q4 2025-Q2 2026
- ✅ Aggiornato Success Criteria: Q1 2025 Goals → Q4 2025 Goals (Current)
- ✅ Aggiornato Last Updated: 2025-10-01

---

### 5. 👥 Aggiornamento Roadmap Modulo User

**File**: `/laravel/Modules/User/docs/roadmap.md`

**Modifiche**:
- ✅ Ristrutturato "Prossimi Passi" in Q4 2025 e Q1 2026
- ✅ Aggiunto status percentuale per task Q4 2025:
  - 2FA: 60% completato
  - Social Login: 40% completato
  - Performance auth: 30% completato
- ✅ Spostato SSO e Security Hardening a Q1 2026
- ✅ Aggiunti nuovi task Q1 2026: API authentication, User analytics
- ✅ Corretto line length per compliance markdown
- ✅ Corretta numerazione liste

---

### 6. 🎨 Aggiornamento Roadmap Tema Sixteen

**File**: `/laravel/Themes/Sixteen/docs/ROADMAP_2025.md`

**Modifiche**:
- ✅ Aggiornato status generale: 70% → 75%
- ✅ Aggiornato AGID Compliance: 85% → 90%
- ✅ Aggiunto Last Updated: 2025-10-01
- ✅ Aggiornato status AGID Compliance Completion: 85% → 90%
- ✅ Aggiornato status Mobile Optimization: 60% → 70%
- ✅ Aggiornato timeline: Q1 2025 → Q4 2025 (in corso)
- ✅ Aggiornato status Performance Optimization: 70% → 78%
- ✅ Aggiunta nota: Lighthouse score 85/100
- ✅ Aggiornato status Documentation: 50% → 65%
- ✅ Spostato Advanced Design System: Q2 2025 → Q1 2026
- ✅ Spostato Advanced Components: Q2 2025 → Q1 2026
- ✅ Spostato Developer Experience: Q3 2025 → Q2 2026
- ✅ Aggiornato Implementation Plan: Q1-Q3 2025 → Q4 2025-Q2 2026
- ✅ Aggiornato Success Criteria: Q1 2025 Goals → Q4 2025 Goals (Current)

---

## 📊 METRICHE FINALI

### Documenti Aggiornati
- ✅ 1 roadmap master aggiornata
- ✅ 3 roadmap moduli aggiornate (Fixcity, User, Sixteen)
- ✅ 3 nuovi documenti creati

### Documenti Creati
- ✅ DOCUMENTATION_STATUS.md (65% coverage documentazione)
- ✅ documentation-index.md (indice completo)
- ✅ quick-start-2.md (guida sviluppatori)
- ✅ WORK_COMPLETED_2025-10-01.md (questo documento)

### Coverage Documentazione
- **Moduli Core**: 90% ✅
- **Moduli Support**: 70% 🚧
- **Moduli Features**: 50% 🚧
- **Moduli Enterprise**: 40% 📋
- **Temi**: 60% 🚧
- **Generale**: 65% 🚧

---

## 🎯 STATO PROGETTO POST-AGGIORNAMENTO

### Timeline Corrente
- **Q4 2025 (Ottobre-Dicembre)**: CURRENT
  - Focus: API Development, Mobile Optimization, AGID Compliance
  - Status: IN CORSO

### Prossimi Milestone
- **Dicembre 2025**: Completamento Fase 2 (Feature Expansion)
- **Marzo 2026**: Completamento AI/ML Integration
- **Giugno 2026**: Completamento Workflow Automation

### Metriche Chiave
- **PHPStan Level 9**: ✅ 0 errori
- **Filament 4.x**: ✅ Compatibile
- **Test Coverage**: 🚧 65% (target 80%)
- **AGID Compliance**: 🚧 90% (target 100%)
- **Documentation**: 🚧 65% (target 95%)

---

## 📋 PROSSIMI PASSI CONSIGLIATI

### Immediate (Prossimi 7 giorni)
1. ✅ Completato: Aggiornamento roadmap
2. 📋 Review team delle roadmap aggiornate
3. 📋 Validazione timeline Q4 2025
4. 📋 Pianificazione sprint ottobre

### Short Term (Prossimi 30 giorni)
1. 📋 Completare API documentation Fixcity
2. 📋 Completare User guide 2FA/SSO
3. 📋 Completare UI component documentation
4. 📋 Raggiungere AGID compliance 100%

### Medium Term (Q4 2025)
1. 📋 API v1 Fixcity completa
2. 📋 Mobile interface ottimizzata
3. 📋 Test coverage 70%
4. 📋 Documentation 75%

---

## 🔗 DOCUMENTI PRINCIPALI

### Roadmap
- **[roadmap-status-summary-2.md](domain-07.md)** - Status generale
- **[master-roadmap-2.md](./laravel/master-roadmap-2.md)** - Roadmap strategica 18 mesi
- **[roadmap-master.md](domain-12.md#roadmap-master-f83e3cc5ab)** - Consolidamento moduli

### Documentazione
- **[documentation-index.md](integrations-03.md)** - Indice completo
- **[DOCUMENTATION_STATUS.md](./project_docs/documentation-status-3.md)** - Stato documentazione
- **[quick-start-2.md](integrations-05.md)** - Guida rapida sviluppatori

### Moduli Principali
- **[Fixcity ROADMAP_2025.md](./laravel/Modules/Fixcity/docs/roadmap_2025.md)**
- **[User roadmap.md](./laravel/Modules/User/docs/roadmap.md)**
- **[Sixteen roadmap-3.md](../../User/docs/roadmap-3.md)**

---

## ✅ CHECKLIST COMPLETAMENTO

### Analisi
- [x] Analizzate tutte le roadmap esistenti
- [x] Verificato stato documentazione moduli
- [x] Identificate aree da aggiornare

### Aggiornamenti
- [x] roadmap-status-summary-2.md aggiornato
- [x] Fixcity roadmap-3.md aggiornato
- [x] User roadmap.md aggiornato
- [x] Sixteen ROADMAP_2025.md aggiornato

### Nuovi Documenti
- [x] DOCUMENTATION_STATUS.md creato
- [x] documentation-index.md creato
- [x] quick-start-2.md creato
- [x] WORK_COMPLETED_2025-10-01.md creato

### Qualità
- [x] Markdown lint errors corretti
- [x] Link verificati
- [x] Date aggiornate
- [x] Timeline sincronizzate

---

## 📞 CONTATTI

Per domande su questo aggiornamento:
- **Email**: dev@fixcity.it
- **Slack**: #fixcity-dev
- **GitHub**: [laraxot/fixcity](https://github.com/laraxot/fixcity)
- **Email**: dev@ptv.it
- **Slack**: #ptv-dev
- **GitHub**: [laraxot/ptv](https://github.com/laraxot/ptv)

---

**Completato da**: Cascade AI  
**Data Completamento**: 2025-10-01  
**Durata Lavoro**: ~2 ore  
**Status**: ✅ COMPLETATO  

---

*Questo documento riassume tutto il lavoro svolto per l'aggiornamento delle roadmap e della documentazione.
Per dettagli specifici, consultare i singoli file aggiornati.*
issues: []
discussions: []
title: "WORK_COMPLETED_2025-10-01"
type: concept
tags: [deprecated]
created: 2026-07-14
updated: 2026-07-14
qmd: "work_completed_2025-10-01 deprecated"
status: deprecated
related:
  - "./00-index-1.md"
  - "./00-index-2.md"
  - "./00-index.md"
  - "./absolute-completion-100.md"
  - "./acronym-naming-conventions.md"
  - "./acronym-naming-conventions-2.md"
  - "./acronym-naming-conventions.md"
  - "./action-plan-immediate.md"
---

> Questo file è stato rinominato in [work-completed.md](domain-14.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.


---

## Fonte: `docs/xot-base-classes-analysis-2.md`

---
title: "xot base classes analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "xot base classes analysis"
issues: []
discussions: []
---

# Analisi: Utilizzo delle Classi Base Xot

## Contesto
Nel nostro progetto, abbiamo deciso di non estendere direttamente le classi Filament, ma di utilizzare classi base personalizzate nel modulo Xot. Questo approccio ha diverse implicazioni e vantaggi.

## Perché Non Estendere Direttamente Filament

### 1. Problemi con l'Estensione Diretta
```php
// ❌ Non fare questo
use Filament\Pages\Page;
class SendSMSPage extends Page { }

// ✅ Fare questo
use Modules\Xot\Filament\Pages\XotBasePage;
class SendSMSPage extends XotBasePage { }
```

#### Problemi Evitati:
1. **Fragilità**: Le modifiche in Filament potrebbero rompere il nostro codice
2. **Duplicazione**: Dovremmo replicare le modifiche in ogni classe
3. **Inconsistenza**: Ogni sviluppatore potrebbe implementare le modifiche in modo diverso
4. **Manutenibilità**: Difficile tracciare e aggiornare le modifiche

### 2. Vantaggi dell'Approccio Xot

#### Centralizzazione
```php
// In XotBasePage.php
abstract class XotBasePage extends Page
{
    // Modifiche comuni a tutte le pagine
    protected function getHeaderActions(): array
    {
        return [
            // Azioni standard
        ];
    }
    
    // Logica comune
    protected function getDefaultNavigationSort(): int
    {
        return 100;
    }
}
```

#### Controllo
- Gestione centralizzata delle dipendenze
- Validazione consistente
- Logging standardizzato
- Gestione errori uniforme

#### Estensibilità
- Facile aggiungere nuove funzionalità
- Modifiche applicate a tutte le pagine
- Override controllato dei metodi

## Implementazione Pratica

### 1. Struttura delle Directory
```
Modules/
├── Xot/                    # Modulo base
│   └── Filament/
│       └── Pages/
│           └── XotBasePage.php
└── Notify/                 # Modulo specifico
    └── Filament/
        └── Clusters/
            └── Test/
                └── Pages/
                    └── SendSMSPage.php
```

### 2. Flusso di Ereditarietà
```
Filament\Pages\Page
    ↓
Modules\Xot\Filament\Pages\XotBasePage
    ↓
Modules\Notify\Filament\Clusters\Test\Pages\SendSMSPage
```

### 3. Esempio di Modifica Centralizzata
```php
// In XotBasePage.php
protected function getNavigationBadge(): ?string
{
    return static::$navigationBadge;
}

// In tutte le pagine che estendono XotBasePage
protected static ?string $navigationBadge = null;
```

## Best Practices

### 1. Import
```php
// ❌ Non fare questo
use Filament\Pages\Page;

// ✅ Fare questo
use Modules\Xot\Filament\Pages\XotBasePage;
```

### 2. Estensione
```php
// ❌ Non fare questo
class SendSMSPage extends Page

// ✅ Fare questo
class SendSMSPage extends XotBasePage
```

### 3. Documentazione
```php
/**
 * @property ComponentContainer $form
 * @extends XotBasePage
 */
class SendSMSPage extends XotBasePage
```

## Vantaggi a Lungo Termine

1. **Manutenibilità**
   - Modifiche centralizzate
   - Codice più pulito
   - Meno duplicazione

2. **Sicurezza**
   - Validazione consistente
   - Gestione errori uniforme
   - Logging standardizzato

3. **Performance**
   - Caching ottimizzato
   - Caricamento lazy
   - Gestione risorse efficiente

4. **Sviluppo**
   - Onboarding più facile
   - Codice più prevedibile
   - Testing semplificato

## Conclusione
L'utilizzo delle classi base Xot è una scelta architetturale che:
- Migliora la manutenibilità
- Riduce la duplicazione
- Aumenta la consistenza
- Facilita l'estensione
- Centralizza il controllo

Questa convenzione dovrebbe essere seguita rigorosamente in tutto il progetto per mantenere la coerenza e la qualità del codice. 


---

## Fonte: `docs/xot-base-classes-checklist-2.md`

---
title: "xot base classes checklist"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "xot base classes checklist"
issues: []
discussions: []
---

# Checklist: Verifica Classi Base Xot

## 1. Import
- [ ] Non importare mai direttamente le classi Filament
- [ ] Usare sempre l'import da `Modules\Xot\Filament\Pages\XotBasePage`
- [ ] Rimuovere eventuali import non utilizzati

## 2. Estensione
- [ ] La classe estende `XotBasePage` invece di `Page`
- [ ] Non ci sono estensioni multiple
- [ ] L'ordine delle estensioni è corretto

## 3. Documentazione
- [ ] PHPDoc include `@extends XotBasePage`
- [ ] Documentate tutte le proprietà pubbliche
- [ ] Documentati tutti i metodi pubblici

## 4. Struttura
- [ ] La classe è nella directory corretta
- [ ] Il namespace è corretto
- [ ] Il nome del file corrisponde al nome della classe

## 5. Implementazione
- [ ] Non override di metodi base senza motivo
- [ ] Uso corretto dei trait
- [ ] Implementazione corretta delle interfacce

## 6. Best Practices
- [ ] Codice formattato secondo PSR-12
- [ ] Nomi di metodi e proprietà consistenti
- [ ] Gestione errori standardizzata

## Esempio di Verifica
```php
<?php

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Modules\Notify\Datas\SmsData;
use Illuminate\Support\Facades\Log;
use Filament\Forms\ComponentContainer;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Filament\Clusters\Test;
use Modules\Xot\Filament\Pages\XotBasePage;  // ✅ Import corretto
use Illuminate\Support\Facades\Notification;
use Illuminate\Contracts\Auth\Authenticatable;
use Filament\Forms\Concerns\InteractsWithForms;
use Modules\Notify\Notifications\SmsNotification;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;
use Filament\Notifications\Notification as FilamentNotification;

/**
 * @property ComponentContainer $smsForm
 * @extends XotBasePage  // ✅ Documentazione corretta
 */
class SendSMSPage extends XotBasePage implements HasForms  // ✅ Estensione corretta
{
    // ... implementazione
}
```

## Correzione Automatica
Per correggere automaticamente i file che non seguono queste convenzioni:

1. Rimuovere l'import di `Filament\Pages\Page`
2. Aggiungere l'import di `Modules\Xot\Filament\Pages\XotBasePage`
3. Cambiare l'estensione da `Page` a `XotBasePage`
4. Aggiornare la documentazione PHPDoc

## Note Importanti
- Verificare sempre la checklist prima di committare
- Mantenere aggiornata la documentazione
- Seguire le convenzioni di naming
- Usare gli strumenti di analisi statica 


---

## Fonte: `docs/zen-of-app-2.md`

---
qmd: "ZEN OF APP"
issues: []
discussions: []
title: "Zen of Notify - Complete Philosophy"
module: notify
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
updated: 2026-11-23
---

# 🧘 Zen of Notify - Complete Philosophy

**Version**: 2.0  
**Created**: 2026-03-30  
**Status**: ✅ Active  
**Owner**: Multi-Agent Team

---

## 🎯 The Five Pillars

### 1. **Git Forward-Only** 🚀

> **Non si torna mai indietro. Si studia il passato per migliorare.**

**Principi**:
- ✅ `git rebase` invece di `git reset`
- ✅ `git revert` invece di `git checkout <old-commit>`
- ✅ Studiare commit history per capire decisioni
- ✅ Documentare lezioni apprese
- ✅ Mai force-push su branch condivisi

**Comandi**:
```bash
# ✅ CORRETTO: Rebase per pulire history
git rebase -i HEAD~5

# ✅ CORRETTO: Revert per annullare cambiamenti
git revert <commit-hash>

# ❌ SBAGLIATO: Reset che distrugge history
git reset --hard HEAD~5

# ❌ SBAGLIATO: Checkout di vecchi commit
git checkout abc123
```

**Perché**:
- La history è sacra
- Ogni commit racconta una storia
- Si può imparare dal passato
- I team collaborano meglio

---

### 2. **DRY + KISS** 📐

> **Ogni concetto UNA volta. Semplice, non stupido.**

**DRY (Don't Repeat Yourself)**:
- Ogni concetto documentato UNA volta
- Codice riutilizzabile, non copiato
- Single Source of Truth (SSOT)
- Cross-reference invece di duplicazione

**KISS (Keep It Simple, Stupid)**:
- Max 3 livelli di nesting
- File < 500 righe
- Funzioni < 50 righe
- Naming descrittivo

**Esempi**:

**❌ SBAGLIATO** (38 file identici):
```
pages/tests/argomenti.blade.php
pages/tests/homepage.blade.php
pages/tests/servizi.blade.php
... (35 più)
```

**✅ CORRETTO** (1 file dinamico):
```
pages/tests/[slug].blade.php  // Gestisce 38 pagine
```

---

### 3. **Universal Block Taxonomy** 🧱

> **I blocchi vengono da Flowbite, Tailwind UI, DaisyUI.**

**10 Categorie Universali**:

| Categoria | Scopo | Esempi |
|-----------|-------|--------|
| `navigation` | Navigazione | navbar, breadcrumb, steps, tabs |
| `hero` | Header pagina | center, left, right, with-image |
| `marketing` | Promozione | features, cta, testimonials, faq |
| `content` | Contenuto | text, image, video, cards, topics-grid |
| `layout` | Struttura | container, grid, columns, divider |
| `data` | Dati | stats, table, list, description-list |
| `forms` | Input | contact-form, search-form, signin |
| `feedback` | Feedback | alert, banner, toast, progress |
| `ecommerce` | Shopping | product-card, cart, checkout |
| `dashboard` | Admin | stats-cards, activity-feed |

**Golden Rule**:
```
Block type: <category>/<block_type>
View: pub_theme::components.blocks.<category>.<block_type>
File: blocks/<category>/<block_type>.blade.php
```

**Esempio Corretto**:
```json
{
  "type": "content/topics-grid",
  "data": {
    "view": "pub_theme::components.blocks.content.topics-grid"
  }
}
```

**❌ SBAGLIATO**:
```json
{
  "type": "argomenti",
  "data": {
    "view": "pub_theme::components.blocks.tests.argomenti"
  }
}
```

---

### 4. **Folio + Volt Routing** ⚡

> **File-based routing, zero configurazione.**

**Pattern**:
```
pages/
├── tests/
│   ├── [slug].blade.php    // Dynamic: 38 pages
│   └── index.blade.php     // Static: index
```

**[slug].blade.php**:
```php
new class extends Component {
    public function mount(string $slug): void
    {
        $this->pageSlug = 'tests.'.$slug;
    }
};
```

**Perché**:
- ✅ 38 pagine → 1 file
- ✅ Zero routing configuration
- ✅ Automatico, convenzionale
- ✅ DRY + KISS compliant

---

### 5. **Multi-Agent Collaboration** 🤖

> **Più agenti AI lavorano insieme. Coordina, non isolare.**

**Strumenti**:

| Strumento | Scopo | Comando |
|-----------|-------|---------|
| **OpenViking** | Context preservation | `openviking add-memory` |
| **BMAD** | Requirements & Architecture | `_bmad/threads/` |
| **GSD** | Phase execution | `.planning/phases/` |
| **Ralph Loop** | Autonomous tasks | `ralph-loop run` |
| **NotebookLM** | Source-grounded Q&A | `python scripts/run.py ask_question.py` |

**Protocollo**:
1. Check OpenViking context
2. Check BMAD threads
3. Declare intention su GitHub
4. Execute con GSD phases
5. Log decisions
6. Run quality gates
7. Commit with evidence

---

## 📚 Documentation Philosophy

### Living Documentation

> **La documentazione che si aggiorna da sola.**

**Strumenti**:
- **PHPDoc** → Genera API docs automaticamente
- **Tests** → Documentano comportamento
- **Type hints** → Documentano contratti
- **Git history** → Traccia cambiamenti temporali

**❌ SBAGLIATO**:
```markdown
# Last Updated: 2026-03-30
# Version: 1.0.0
```

**✅ CORRETTO**:
```markdown
<!-- No temporal strings -->
<!-- Use git log --follow docs/file.md for history -->
```

### Single Source of Truth

> **Ogni concetto documentato UNA volta.**

**Struttura**:
```
docs/                              # Root (SSOT)
├── master-documentation-index-2.md
├── zen-of-documentation-2.md
├── architecture/
├── guides/
└── conventions/

laravel/Modules/*/docs/            # Module-specific (1 index)
├── 00-index.md
├── architecture/
└── guides/

laravel/Themes/*/docs/             # Theme-specific (1 index)
├── 00-index.md
└── design-comuni/
```

**Regole**:
- 1 index per modulo
- Cross-reference invece di duplicazione
- No temporal strings
- Bidirectional linking

---

## 🛠️ Quality Gates

### Git Forward-Only

```bash
# Pre-commit hook
if git rev-parse --verify HEAD >/dev/null 2>&1; then
    # Check for reset/revert attempts
    if git diff --cached --name-only | grep -q "reset\|revert"; then
        echo "❌ Use git revert, not git reset"
        exit 1
    fi
fi
```

### DRY Check

```bash
# Find duplicate content
./bashscripts/docs/check-duplicates.sh

# Target: <1% duplicate content
```

### Block View Validation

```bash
# Validate block views exist
./bashscripts/docs/validate-block-views.sh

# Target: 100% compliance
```

### Documentation Index

```bash
# Check all docs are indexed
./bashscripts/docs/check-orphans.sh

# Target: <5% orphaned files
```

---

## 📊 Metrics

| Metric | Target | Current | Status |
|--------|--------|---------|--------|
| Git Reset/Revert | 0 | 0 | ✅ |
| Duplicate Content | <1% | 43-57% | 🔴 |
| Universal Block Compliance | 100% | 10% | 🔴 |
| Folio + Volt Pages | 100% | 100% | ✅ |
| Documentation Indexed | 95%+ | 50% | 🔴 |
| Multi-Agent Coordination | 100% | 80% | 🟡 |

---

## 🚀 Implementation Roadmap

### Phase 1: Foundation ✅
- [x] Define Zen philosophy
- [x] Create documentation structure
- [x] Establish Git forward-only

### Phase 2: Block Taxonomy 🟡
- [x] Define universal categories
- [ ] Create all block views (GSD Phase 06)
- [ ] Refactor JSON files

### Phase 3: Documentation Cleanup ⏳
- [ ] Remove duplicates
- [ ] Create indices
- [ ] Add cross-references

### Phase 4: Automation ⏳
- [ ] CI/CD quality gates
- [ ] Automated validation
- [ ] Ralph Loop maintenance

---

## 📞 Coordination

### OpenViking Context

```bash
openviking add-memory \
  --title="Zen of Notify" \
  --content="5 pillars: Git Forward-Only, DRY+KISS, Universal Blocks, Folio+Volt, Multi-Agent"
```

### BMAD Thread

```
_bmad/threads/zen-documentation.md
```

### GSD Phases

```
.planning/phases/
├── 05-create-tests-blocks/
├── 06-create-universal-blocks/
├── 07-documentation-cleanup/
└── 08-automation/
```

---

## 🎯 Success Criteria

- ✅ Git history preservata (no reset/revert)
- ✅ 0% duplicate content
- ✅ 100% universal block compliance
- ✅ 100% Folio + Volt routing
- ✅ 95%+ documentation indexed
- ✅ Multi-agent coordination 100%

---

**Last Updated**: 2026-03-30  
**Next Review**: After Phase 2 completion  
**Owner**: Multi-Agent Team


---

## Fonte: `docs/zen-of-app.md`

---
title: "🧘 Zen of Notify - Complete Philosophy"
type: concept
tags: [zen, laraxot]
created: 2026-07-14
updated: 2026-11-23
qmd: "zen-of-laraxot 🧘 zen of laraxot - complete philosophy"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-1.md"
  - "./00-index-2.md"
  - "./00-index.md"
  - "./absolute-completion-100.md"
  - "./acronym-naming-conventions.md"
  - "./acronym-naming-conventions-2.md"
  - "./acronym-naming-conventions.md"
  - "./action-plan-immediate.md"
---

# 🧘 Zen of Notify - Complete Philosophy

**Version**: 2.0  
**Created**: 2026-03-30  
**Status**: ✅ Active  
**Owner**: Multi-Agent Team

---

## 🎯 The Five Pillars

### 1. **Git Forward-Only** 🚀

> **Non si torna mai indietro. Si studia il passato per migliorare.**

**Principi**:
- ✅ `git rebase` invece di `git reset`
- ✅ `git revert` invece di `git checkout <old-commit>`
- ✅ Studiare commit history per capire decisioni
- ✅ Documentare lezioni apprese
- ✅ Mai force-push su branch condivisi

**Comandi**:
```bash
# ✅ CORRETTO: Rebase per pulire history
git rebase -i HEAD~5

# ✅ CORRETTO: Revert per annullare cambiamenti
git revert <commit-hash>

# ❌ SBAGLIATO: Reset che distrugge history
git reset --hard HEAD~5

# ❌ SBAGLIATO: Checkout di vecchi commit
git checkout abc123
```

**Perché**:
- La history è sacra
- Ogni commit racconta una storia
- Si può imparare dal passato
- I team collaborano meglio

---

### 2. **DRY + KISS** 📐

> **Ogni concetto UNA volta. Semplice, non stupido.**

**DRY (Don't Repeat Yourself)**:
- Ogni concetto documentato UNA volta
- Codice riutilizzabile, non copiato
- Single Source of Truth (SSOT)
- Cross-reference invece di duplicazione

**KISS (Keep It Simple, Stupid)**:
- Max 3 livelli di nesting
- File < 500 righe
- Funzioni < 50 righe
- Naming descrittivo

**Esempi**:

**❌ SBAGLIATO** (38 file identici):
```
pages/tests/argomenti.blade.php
pages/tests/homepage.blade.php
pages/tests/servizi.blade.php
... (35 più)
```

**✅ CORRETTO** (1 file dinamico):
```
pages/tests/[slug].blade.php  // Gestisce 38 pagine
```

---

### 3. **Universal Block Taxonomy** 🧱

> **I blocchi vengono da Flowbite, Tailwind UI, DaisyUI.**

**10 Categorie Universali**:

| Categoria | Scopo | Esempi |
|-----------|-------|--------|
| `navigation` | Navigazione | navbar, breadcrumb, steps, tabs |
| `hero` | Header pagina | center, left, right, with-image |
| `marketing` | Promozione | features, cta, testimonials, faq |
| `content` | Contenuto | text, image, video, cards, topics-grid |
| `layout` | Struttura | container, grid, columns, divider |
| `data` | Dati | stats, table, list, description-list |
| `forms` | Input | contact-form, search-form, signin |
| `feedback` | Feedback | alert, banner, toast, progress |
| `ecommerce` | Shopping | product-card, cart, checkout |
| `dashboard` | Admin | stats-cards, activity-feed |

**Golden Rule**:
```
Block type: <category>/<block_type>
View: pub_theme::components.blocks.<category>.<block_type>
File: blocks/<category>/<block_type>.blade.php
```

**Esempio Corretto**:
```json
{
  "type": "content/topics-grid",
  "data": {
    "view": "pub_theme::components.blocks.content.topics-grid"
  }
}
```

**❌ SBAGLIATO**:
```json
{
  "type": "argomenti",
  "data": {
    "view": "pub_theme::components.blocks.tests.argomenti"
  }
}
```

---

### 4. **Folio + Volt Routing** ⚡

> **File-based routing, zero configurazione.**

**Pattern**:
```
pages/
├── tests/
│   ├── [slug].blade.php    // Dynamic: 38 pages
│   └── index.blade.php     // Static: index
```

**[slug].blade.php**:
```php
new class extends Component {
    public function mount(string $slug): void
    {
        $this->pageSlug = 'tests.'.$slug;
    }
};
```

**Perché**:
- ✅ 38 pagine → 1 file
- ✅ Zero routing configuration
- ✅ Automatico, convenzionale
- ✅ DRY + KISS compliant

---

### 5. **Multi-Agent Collaboration** 🤖

> **Più agenti AI lavorano insieme. Coordina, non isolare.**

**Strumenti**:

| Strumento | Scopo | Comando |
|-----------|-------|---------|
| **OpenViking** | Context preservation | `openviking add-memory` |
| **BMAD** | Requirements & Architecture | `_bmad/threads/` |
| **GSD** | Phase execution | `.planning/phases/` |
| **Ralph Loop** | Autonomous tasks | `ralph-loop run` |
| **NotebookLM** | Source-grounded Q&A | `python scripts/run.py ask_question.py` |

**Protocollo**:
1. Check OpenViking context
2. Check BMAD threads
3. Declare intention su GitHub
4. Execute con GSD phases
5. Log decisions
6. Run quality gates
7. Commit with evidence

---

## 📚 Documentation Philosophy

### Living Documentation

> **La documentazione che si aggiorna da sola.**

**Strumenti**:
- **PHPDoc** → Genera API docs automaticamente
- **Tests** → Documentano comportamento
- **Type hints** → Documentano contratti
- **Git history** → Traccia cambiamenti temporali

**❌ SBAGLIATO**:
```markdown
# Last Updated: 2026-03-30
# Version: 1.0.0
```

**✅ CORRETTO**:
```markdown
<!-- No temporal strings -->
<!-- Use git log --follow docs/file.md for history -->
```

### Single Source of Truth

> **Ogni concetto documentato UNA volta.**

**Struttura**:
```
docs/                              # Root (SSOT)
├── master-documentation-index-2.md
├── zen-of-documentation.md
├── architecture/
├── guides/
└── conventions/

laravel/Modules/*/docs/            # Module-specific (1 index)
├── 00-index.md
├── architecture/
└── guides/

laravel/Themes/*/docs/             # Theme-specific (1 index)
├── 00-index.md
└── design-comuni/
```

**Regole**:
- 1 index per modulo
- Cross-reference invece di duplicazione
- No temporal strings
- Bidirectional linking

---

## 🛠️ Quality Gates

### Git Forward-Only

```bash
# Pre-commit hook
if git rev-parse --verify HEAD >/dev/null 2>&1; then
    # Check for reset/revert attempts
    if git diff --cached --name-only | grep -q "reset\|revert"; then
        echo "❌ Use git revert, not git reset"
        exit 1
    fi
fi
```

### DRY Check

```bash
# Find duplicate content
./bashscripts/docs/check-duplicates.sh

# Target: <1% duplicate content
```

### Block View Validation

```bash
# Validate block views exist
./bashscripts/docs/validate-block-views.sh

# Target: 100% compliance
```

### Documentation Index

```bash
# Check all docs are indexed
./bashscripts/docs/check-orphans.sh

# Target: <5% orphaned files
```

---

## 📊 Metrics

| Metric | Target | Current | Status |
|--------|--------|---------|--------|
| Git Reset/Revert | 0 | 0 | ✅ |
| Duplicate Content | <1% | 43-57% | 🔴 |
| Universal Block Compliance | 100% | 10% | 🔴 |
| Folio + Volt Pages | 100% | 100% | ✅ |
| Documentation Indexed | 95%+ | 50% | 🔴 |
| Multi-Agent Coordination | 100% | 80% | 🟡 |

---

## 🚀 Implementation Roadmap

### Phase 1: Foundation ✅
- [x] Define Zen philosophy
- [x] Create documentation structure
- [x] Establish Git forward-only

### Phase 2: Block Taxonomy 🟡
- [x] Define universal categories
- [ ] Create all block views (GSD Phase 06)
- [ ] Refactor JSON files

### Phase 3: Documentation Cleanup ⏳
- [ ] Remove duplicates
- [ ] Create indices
- [ ] Add cross-references

### Phase 4: Automation ⏳
- [ ] CI/CD quality gates
- [ ] Automated validation
- [ ] Ralph Loop maintenance

---

## 📞 Coordination

### OpenViking Context

```bash
openviking add-memory \
  --title="Zen of Notify" \
  --content="5 pillars: Git Forward-Only, DRY+KISS, Universal Blocks, Folio+Volt, Multi-Agent"
```

### BMAD Thread

```
_bmad/threads/zen-documentation.md
```

### GSD Phases

```
.planning/phases/
├── 05-create-tests-blocks/
├── 06-create-universal-blocks/
├── 07-documentation-cleanup/
└── 08-automation/
```

---

## 🎯 Success Criteria

- ✅ Git history preservata (no reset/revert)
- ✅ 0% duplicate content
- ✅ 100% universal block compliance
- ✅ 100% Folio + Volt routing
- ✅ 95%+ documentation indexed
- ✅ Multi-agent coordination 100%

---

**Last Updated**: 2026-03-30  
**Next Review**: After Phase 2 completion  
**Owner**: Multi-Agent Team


---

## Fonte: `docs/zen-of-documentation.md`

---
title: "🧘 Zen of Documentation - Filosofia Unificata"
type: concept
tags: [zen, documentation]
created: 2026-07-14
updated: 2026-11-23
qmd: "zen-of-documentation 🧘 zen of documentation - filosofia unificata"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-1.md"
  - "./00-index-2.md"
  - "./00-index.md"
  - "./absolute-completion-100.md"
  - "./acronym-naming-conventions.md"
  - "./acronym-naming-conventions-2.md"
  - "./acronym-naming-conventions.md"
  - "./action-plan-immediate.md"
---

# 🧘 Zen of Documentation - Filosofia Unificata

## Premessa Fondamentale

> **"La migliore documentazione è quella che non deve essere mantenuta"**

Questo non significa non documentare. Significa documentare in modo **intelligente, sostenibile e automatico**.

---

## 🎯 I Cinque Principi dello Zen

### 1. 📦 **Single Source of Truth (SSOT)**

Ogni concetto viene documentato **UNA SOLA VOLTA** nel luogo più appropriato:

```
❌ SBAGLIATO:
- Stesso concetto in 10 file diversi
- Documentazione duplicata in moduli diversi
- README multipli con contenuto sovrapposto

✅ CORRETTO:
- Concetto documentato UNA volta
- Altri file linkano al concetto originale
- Cross-reference invece di duplicazione
```

**Regola del "Dove"**:
- **Architettura globale** → `docs/architecture/`
- **Pattern di modulo** → `laravel/Modules/*/docs/architecture/`
- **Configurazione specifica** → `laravel/Modules/*/docs/guides/`
- **Riferimento API** → `laravel/Modules/*/docs/reference/`
- **Temi** → `laravel/Themes/*/docs/`

### 2. 🔄 **Documentazione Viva (Living Docs)**

La documentazione deve essere **automaticamente aggiornata**:

```php
/**
 * Questa documentazione SI AGGIORNA DA SOLA
 * 
 * @see \Modules\Cms\Filament\Blocks\HeroBlock
 * @see tests/Unit/Blocks/HeroBlockTest.php
 */
```

**Strumenti**:
- **PHPDoc** → Genera documentazione API automaticamente
- **Test** → Documentano il comportamento esperado
- **Type hints** → Documentano i contratti
- **Git history** → Traccia cambiamenti temporali

### 3. 🗂️ **Indicizzazione Bidirezionale**

Ogni documento deve essere:
- **Trovabile** → Linkato da almeno un indice
- **Collegato** → Linka ad almeno un altro documento
- **Context-aware** → Sa dove si trova nella gerarchia

```markdown
# Hero Block

**Posizione**: CMS → Blocks → Content Blocks
**Genitore**: [Content Blocks System](../../Cms/docs/content-blocks-system-2.md)
**Figli**: [Hero Block Test](../../tests/blocks/hero-block.md)
**Correlati**: [BlockData Class](../../datas/BlockData.md)
```

### 4. 🚫 **No Temporal Strings**

**MAI** includere date nei nomi dei file o nel contenuto:

```bash
# ❌ CATTIVO
phpstan-analysis-.md.md
session-report-january.md
achievement-2025-10-10.md

# ✅ BUONO
phpstan-analysis.md
session-report.md
achievement.md

# Per la storia: usa git
git log --follow docs/phpstan-analysis.md
```

**Perché**:
- Le date scadono immediatamente
- Git già traccia quando è stato modificato
- Mantiene la documentazione "timeless"
- Riduce il churn dei file

### 5. 🤖 **Multi-Agent Collaboration**

La documentazione è progettata per **AI agents multipli**:

```markdown
## 🤖 AI Agent Notes

**Context**: Questo documento è stato creato per coordinare agenti AI multipli.
**Last Agent**: gsd-codebase-mapper
**Session**: 2026-03-30
**Next Steps**: Vedi issue #123 su GitHub

### Agent Coordination
- **OpenViking Context**: `openviking add-memory --title="Zen Doc"`
- **BMAD Thread**: `_bmad/threads/zen-documentation.md`
- **GSD Phase**: `.planning/phases/zen-docs/`
```

---

## 📐 Sistema di Indicizzazione Avanzato

### Indice a Strati (Layered Indexing)

```
livello-0/ (Root)
└── master-documentation-index-2.md

livello-1/ (Module)
└── Modules/Cms/docs/00-index.md

livello-2/ (Category)
└── Modules/Cms/docs/blocks/00-index.md

livello-3/ (Specific)
└── Modules/Cms/docs/blocks/hero-block.md
```

### Regole di Indicizzazione

1. **Ogni livello ha UN indice** → `00-index.md`
2. **L'indice punta ai figli** → Lista completa
3. **I figli puntano al genitore** → Breadcrumb
4. **Cross-reference laterali** → Documenti correlati

### Controllo Ridondanza

Prima di creare un documento:

```bash
# 1. Cerca se esiste già
find . -name "*.md" -type f | xargs grep -l "Hero Block"

# 2. Controlla duplicati (90%+ similarità)
./bashscripts/docs/check-duplicates.sh

# 3. Se esiste, aggiungi cross-reference
# 4. Se non esiste, crea nel luogo appropriato
```

---

## 🎨 Pattern per Documentazione Multi-Blocco

### Problema Attuale

I file JSON delle pagine hanno **un solo blocco** `reference-page`:

```json
{
  "content_blocks": {
    "it": [
      {
        "type": "page_block",
        "data": {
          "view": "pub_theme::components.blocks.tests.reference-page"
        }
      }
    ]
  }
}
```

### Soluzione: Multi-Blocco Filament

Ogni pagina viene **spezzata in blocchi riutilizzabili**:

```json
{
  "content_blocks": {
    "it": [
      {
        "type": "hero",
        "data": {
          "title": "Appuntamento Confermato",
          "subtitle": "La tua richiesta è stata registrata",
          "image": "/images/confirmation-hero.jpg"
        }
      },
      {
        "type": "steps_summary",
        "data": {
          "steps": [
            {"title": "Dati richiedente", "status": "completed"},
            {"title": "Scelta appuntamento", "status": "completed"},
            {"title": "Verifica finale", "status": "completed"}
          ]
        }
      },
      {
        "type": "details_card",
        "data": {
          "service": "Carta d'identità",
          "location": "Municipio",
          "datetime": "2026-04-17 10:30",
          "code": "FC-AP-2026-0417"
        }
      },
      {
        "type": "cta_buttons",
        "data": {
          "primary": {"label": "Scarica PDF", "action": "download"},
          "secondary": {"label": "Torna alla home", "url": "/"}
        }
      }
    ]
  }
}
```

### Vantaggi

1. **Riutilizzabilità** → Stessi blocchi in pagine diverse
2. **Manutenibilità** → Modifica un blocco, aggiorna tutte le pagine
3. **Consistenza** → UX coerente attraverso il sito
4. **Filament-native** → Usa il Forms Builder come previsto

---

## 🔧 Strumenti e Integrazioni

### OpenViking (Global Context)

```bash
# Aggiungi contesto globale
openviking add-memory \
  --title="Zen of Documentation" \
  --content="Single source of truth, no temporal strings, multi-agent collaboration"

# Recupera contesto
openviking get-context --query="documentation philosophy"
```

### BMAD (Requirements & Architecture)

```
_bmad/
├── prd/
│   └── documentation-system.md
├── architecture/
│   └── documentation-architecture.md
├── epics/
│   └── doc-system-epics.md
└── threads/
    └── zen-documentation.md
```

### GSD (Execution)

```
.planning/
├── phases/
│   ├── 01-doc-audit/
│   ├── 02-deduplication/
│   ├── 03-indexing/
│   └── 04-multi-block-json/
└── roadmap.md
```

### Ralph Loop (Autonomous)

```bash
# Esecuzione autonoma di task ripetitivi
ralph-loop run \
  --task="Find and merge duplicate documentation files" \
  --until="No duplicates remain"
```

### NotebookLM (Knowledge Base)

```bash
# Crea source dalla documentazione
python scripts/notebooklm/create_source.py \
  --name="FixCity Documentation" \
  --files="docs/**/*.md"

# Fai domande contestuali
python scripts/run.py ask_question.py \
  --question="How do blocks work in Filament?"
```

---

## 📋 Checklist di Qualità

### Prima di Creare Documentazione

- [ ] Ho cercato se esiste già documentazione sull'argomento
- [ ] Ho identificato il luogo appropriato (SSOT)
- [ ] Ho definito lo scopo e il pubblico target
- [ ] Ho preparato esempi di codice reali
- [ ] Ho pianificato cross-reference

### Dopo Aver Creato Documentazione

- [ ] Ho aggiornato l'indice del modulo
- [ ] Ho aggiunto breadcrumb di navigazione
- [ ] Ho linkato documenti correlati
- [ ] Ho verificato che non ci siano duplicati
- [ ] Ho aggiunto note per AI agents (se applicabile)

### Manutenzione Continua

- [ ] Eseguo `check-duplicates.sh` settimanalmente
- [ ] Aggiorno gli indici mensilmente
- [ ] Archivia report temporanei trimestralmente
- [ ] Eseguo audit DRY/KISS semestralmente

---

## 🎯 Metriche di Successo

| Metrica | Attuale | Target | Come Misurare |
|---------|---------|--------|---------------|
| **Duplicate Content** | 43-57% | <1% | `check-duplicates.sh` |
| **Index Files per Modulo** | 5-10 | 1-2 | Count `*index*.md` |
| **Orphaned Files** | 43-57% | <5% | Link analysis |
| **Temporal Filenames** | 500+ | 0 | `find *-202*.md` |
| **Code Examples** | 60% | 80% | Sample audit |
| **Cross-References** | 50% | 90% | Link density |

---

## 🚀 Implementazione Roadmap

### Fase 1: Foundation (Settimana 1-2)
- [ ] Creare indici unificati per modulo
- [ ] Rimuovere nomi temporali dai file
- [ ] Configurare OpenViking globale
- [ ] Creare BMAD threads per coordinamento

### Fase 2: Deduplication (Settimana 3-4)
- [ ] Eseguire audit duplicati
- [ ] Unire contenuti duplicati
- [ ] Creare cross-reference
- [ ] Archiviare documenti storici

### Fase 3: Multi-Block JSON (Mese 2)
- [ ] Definire blocchi Filament per pagine statiche
- [ ] Convertire JSON da single-block a multi-block
- [ ] Testare rendering con Filament Forms Builder
- [ ] Documentare pattern di conversione

### Fase 4: Automation (Mese 3)
- [ ] Creare script di validazione automatica
- [ ] Integrare NotebookLM per query contestuali
- [ ] Configurare Ralph Loop per manutenzione
- [ ] Implementare quality gates in CI/CD

---

## 📚 Risorse Correlate

- [Documentation Governance](../../docs/documentation-governance.md)
- [Multi-Agent Collaboration](../../docs/multi-agent-collaboration.md)
- [Filament Blocks System](../../Cms/docs/content-blocks-system-2.md)
- [OpenViking Global Context](../../bashscripts/ai/openviking.md)

---

**Stato**: ✅ Draft
**Ultima Revisione**: 2026-03-30
**Prossima Revisione**: Dopo Fase 1 completion
**Owner**: Multi-Agent Team (BMAD + GSD + Ralph)


---

## Fonte: `docs/zen-of-fixcity.md`

---
title: "🧘 Zen of FixCity - Complete Philosophy"
type: concept
tags: [zen, fixcity]
created: 2026-07-14
updated: 2026-11-23
qmd: "zen-of-fixcity 🧘 zen of fixcity - complete philosophy"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-1.md"
  - "./00-index-2.md"
  - "./00-index.md"
  - "./absolute-completion-100.md"
  - "./acronym-naming-conventions.md"
  - "./acronym-naming-conventions-2.md"
  - "./acronym-naming-conventions.md"
  - "./action-plan-immediate.md"
---

# 🧘 Zen of FixCity - Complete Philosophy

**Version**: 2.0  
**Created**: 2026-03-30  
**Status**: ✅ Active  
**Owner**: Multi-Agent Team

---

## 🎯 The Five Pillars

### 1. **Git Forward-Only** 🚀

> **Non si torna mai indietro. Si studia il passato per migliorare.**

**Principi**:
- ✅ `git rebase` invece di `git reset`
- ✅ `git revert` invece di `git checkout <old-commit>`
- ✅ Studiare commit history per capire decisioni
- ✅ Documentare lezioni apprese
- ✅ Mai force-push su branch condivisi

**Comandi**:
```bash
# ✅ CORRETTO: Rebase per pulire history
git rebase -i HEAD~5

# ✅ CORRETTO: Revert per annullare cambiamenti
git revert <commit-hash>

# ❌ SBAGLIATO: Reset che distrugge history
git reset --hard HEAD~5

# ❌ SBAGLIATO: Checkout di vecchi commit
git checkout abc123
```

**Perché**:
- La history è sacra
- Ogni commit racconta una storia
- Si può imparare dal passato
- I team collaborano meglio

---

### 2. **DRY + KISS** 📐

> **Ogni concetto UNA volta. Semplice, non stupido.**

**DRY (Don't Repeat Yourself)**:
- Ogni concetto documentato UNA volta
- Codice riutilizzabile, non copiato
- Single Source of Truth (SSOT)
- Cross-reference invece di duplicazione

**KISS (Keep It Simple, Stupid)**:
- Max 3 livelli di nesting
- File < 500 righe
- Funzioni < 50 righe
- Naming descrittivo

**Esempi**:

**❌ SBAGLIATO** (38 file identici):
```
pages/tests/argomenti.blade.php
pages/tests/homepage.blade.php
pages/tests/servizi.blade.php
... (35 più)
```

**✅ CORRETTO** (1 file dinamico):
```
pages/tests/[slug].blade.php  // Gestisce 38 pagine
```

---

### 3. **Universal Block Taxonomy** 🧱

> **I blocchi vengono da Flowbite, Tailwind UI, DaisyUI.**

**10 Categorie Universali**:

| Categoria | Scopo | Esempi |
|-----------|-------|--------|
| `navigation` | Navigazione | navbar, breadcrumb, steps, tabs |
| `hero` | Header pagina | center, left, right, with-image |
| `marketing` | Promozione | features, cta, testimonials, faq |
| `content` | Contenuto | text, image, video, cards, topics-grid |
| `layout` | Struttura | container, grid, columns, divider |
| `data` | Dati | stats, table, list, description-list |
| `forms` | Input | contact-form, search-form, signin |
| `feedback` | Feedback | alert, banner, toast, progress |
| `ecommerce` | Shopping | product-card, cart, checkout |
| `dashboard` | Admin | stats-cards, activity-feed |

**Golden Rule**:
```
Block type: <category>/<block_type>
View: pub_theme::components.blocks.<category>.<block_type>
File: blocks/<category>/<block_type>.blade.php
```

**Esempio Corretto**:
```json
{
  "type": "content/topics-grid",
  "data": {
    "view": "pub_theme::components.blocks.content.topics-grid"
  }
}
```

**❌ SBAGLIATO**:
```json
{
  "type": "argomenti",
  "data": {
    "view": "pub_theme::components.blocks.tests.argomenti"
  }
}
```

---

### 4. **Folio + Volt Routing** ⚡

> **File-based routing, zero configurazione.**

**Pattern**:
```
pages/
├── tests/
│   ├── [slug].blade.php    // Dynamic: 38 pages
│   └── index.blade.php     // Static: index
```

**[slug].blade.php**:
```php
new class extends Component {
    public function mount(string $slug): void
    {
        $this->pageSlug = 'tests.'.$slug;
    }
};
```

**Perché**:
- ✅ 38 pagine → 1 file
- ✅ Zero routing configuration
- ✅ Automatico, convenzionale
- ✅ DRY + KISS compliant

---

### 5. **Multi-Agent Collaboration** 🤖

> **Più agenti AI lavorano insieme. Coordina, non isolare.**

**Strumenti**:

| Strumento | Scopo | Comando |
|-----------|-------|---------|
| **OpenViking** | Context preservation | `openviking add-memory` |
| **BMAD** | Requirements & Architecture | `_bmad/threads/` |
| **GSD** | Phase execution | `.planning/phases/` |
| **Ralph Loop** | Autonomous tasks | `ralph-loop run` |
| **NotebookLM** | Source-grounded Q&A | `python scripts/run.py ask_question.py` |

**Protocollo**:
1. Check OpenViking context
2. Check BMAD threads
3. Declare intention su GitHub
4. Execute con GSD phases
5. Log decisions
6. Run quality gates
7. Commit with evidence

---

## 📚 Documentation Philosophy

### Living Documentation

> **La documentazione che si aggiorna da sola.**

**Strumenti**:
- **PHPDoc** → Genera API docs automaticamente
- **Tests** → Documentano comportamento
- **Type hints** → Documentano contratti
- **Git history** → Traccia cambiamenti temporali

**❌ SBAGLIATO**:
```markdown
# Last Updated: 2026-03-30
# Version: 1.0.0
```

**✅ CORRETTO**:
```markdown
<!-- No temporal strings -->
<!-- Use git log --follow docs/file.md for history -->
```

### Single Source of Truth

> **Ogni concetto documentato UNA volta.**

**Struttura**:
```
docs/                              # Root (SSOT)
├── master-documentation-index-2.md
├── zen-of-documentation.md
├── architecture/
├── guides/
└── conventions/

laravel/Modules/*/docs/            # Module-specific (1 index)
├── 00-index.md
├── architecture/
└── guides/

laravel/Themes/*/docs/             # Theme-specific (1 index)
├── 00-index.md
└── design-comuni/
```

**Regole**:
- 1 index per modulo
- Cross-reference invece di duplicazione
- No temporal strings
- Bidirectional linking

---

## 🛠️ Quality Gates

### Git Forward-Only

```bash
# Pre-commit hook
if git rev-parse --verify HEAD >/dev/null 2>&1; then
    # Check for reset/revert attempts
    if git diff --cached --name-only | grep -q "reset\|revert"; then
        echo "❌ Use git revert, not git reset"
        exit 1
    fi
fi
```

### DRY Check

```bash
# Find duplicate content
./bashscripts/docs/check-duplicates.sh

# Target: <1% duplicate content
```

### Block View Validation

```bash
# Validate block views exist
./bashscripts/docs/validate-block-views.sh

# Target: 100% compliance
```

### Documentation Index

```bash
# Check all docs are indexed
./bashscripts/docs/check-orphans.sh

# Target: <5% orphaned files
```

---

## 📊 Metrics

| Metric | Target | Current | Status |
|--------|--------|---------|--------|
| Git Reset/Revert | 0 | 0 | ✅ |
| Duplicate Content | <1% | 43-57% | 🔴 |
| Universal Block Compliance | 100% | 10% | 🔴 |
| Folio + Volt Pages | 100% | 100% | ✅ |
| Documentation Indexed | 95%+ | 50% | 🔴 |
| Multi-Agent Coordination | 100% | 80% | 🟡 |

---

## 🚀 Implementation Roadmap

### Phase 1: Foundation ✅
- [x] Define Zen philosophy
- [x] Create documentation structure
- [x] Establish Git forward-only

### Phase 2: Block Taxonomy 🟡
- [x] Define universal categories
- [ ] Create all block views (GSD Phase 06)
- [ ] Refactor JSON files

### Phase 3: Documentation Cleanup ⏳
- [ ] Remove duplicates
- [ ] Create indices
- [ ] Add cross-references

### Phase 4: Automation ⏳
- [ ] CI/CD quality gates
- [ ] Automated validation
- [ ] Ralph Loop maintenance

---

## 📞 Coordination

### OpenViking Context

```bash
openviking add-memory \
  --title="Zen of FixCity" \
  --content="5 pillars: Git Forward-Only, DRY+KISS, Universal Blocks, Folio+Volt, Multi-Agent"
```

### BMAD Thread

```
_bmad/threads/zen-documentation.md
```

### GSD Phases

```
.planning/phases/
├── 05-create-tests-blocks/
├── 06-create-universal-blocks/
├── 07-documentation-cleanup/
└── 08-automation/
```

---

## 🎯 Success Criteria

- ✅ Git history preservata (no reset/revert)
- ✅ 0% duplicate content
- ✅ 100% universal block compliance
- ✅ 100% Folio + Volt routing
- ✅ 95%+ documentation indexed
- ✅ Multi-agent coordination 100%

---

**Last Updated**: 2026-03-30  
**Next Review**: After Phase 2 completion  
**Owner**: Multi-Agent Team


---

## Fonte: `docs/zen.md`

---
title: "🧘 Zen of Documentation - Complete Philosophy"
type: concept
tags: [zen, documentation]
created: 2026-07-14
updated: 2026-11-23
qmd: "zen-of-documentation 🧘 zen of documentation - complete philosophy"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
   - "./00-index-1.md"
   - "./00-index-2.md"
   - "./00-index.md"
   - "./absolute-completion-100.md"
   - "./acronym-naming-conventions.md"
   - "./acronym-naming-conventions-2.md"
   - "./acronym-naming-conventions.md"
   - "./action-plan-immediate.md"
---

# 🧘 Zen of Documentation - Complete Philosophy

**Version**: 2.0  
**Created**: 2026-03-30  
**Status**: ✅ Active  
**Owner**: Multi-Agent Team

---

## 🎯 The Five Pillars

### 1. **Git Forward-Only** 🚀

> **Non si torna mai indietro. Si studia il passato per migliorare.**

**Principi**:
- ✅ `git rebase` invece di `git reset`
- ✅ `git revert` invece di `git checkout <old-commit>`
- ✅ Studiare commit history per capire decisioni
- ✅ Documentare lezioni apprese
- ✅ Mai force-push su branch condivisi

**Comandi**:
```bash
# ✅ CORRETTO: Rebase per pulire history
git rebase -i HEAD~5

# ✅ CORRETTO: Revert per annullare cambiamenti
git revert <commit-hash>

# ❌ SBAGLIATO: Reset che distrugge history
git reset --hard HEAD~5

# ❌ SBAGLIATO: Checkout di vecchi commit
git checkout abc123
```

**Perché**:
- La history è sacra
- Ogni commit racconta una storia
- Si può imparare dal passato
- I team collaborano meglio

---

### 2. **DRY + KISS** 📐

> **Ogni concetto UNA volta. Semplice, non stupido.**

**DRY (Don't Repeat Yourself)**:
- Ogni concetto documentato UNA volta
- Codice riutilizzabile, non copiato
- Single Source of Truth (SSOT)
- Cross-reference invece di duplicazione

**KISS (Keep It Simple, Stupid)**:
- Max 3 livelli di nesting
- File < 500 righe
- Funzioni < 50 righe
- Naming descrittivo

**Esempi**:

**❌ SBAGLIATO** (38 file identici):
```
pages/tests/argomenti.blade.php
pages/tests/homepage.blade.php
pages/tests/servizi.blade.php
... (35 più)
```

**✅ CORRETTO** (1 file dinamico):
```
pages/tests/[slug].blade.php  // Gestisce 38 pagine
```

---

### 3. **Universal Block Taxonomy** 🧱

> **I blocchi vengono da Flowbite, Tailwind UI, DaisyUI.**

**10 Categorie Universali**:

| Categoria | Scopo | Esempi |
|-----------|-------|--------|
| `navigation` | Navigazione | navbar, breadcrumb, steps, tabs |
| `hero` | Header pagina | center, left, right, with-image |
| `marketing` | Promozione | features, cta, testimonials, faq |
| `content` | Contenuto | text, image, video, cards, topics-grid |
| `layout` | Struttura | container, grid, columns, divider |
| `data` | Dati | stats, table, list, description-list |
| `forms` | Input | contact-form, search-form, signin |
| `feedback` | Feedback | alert, banner, toast, progress |
| `ecommerce` | Shopping | product-card, cart, checkout |
| `dashboard` | Admin | stats-cards, activity-feed |

**Golden Rule**:
```
Block type: <category>/<block_type>
View: pub_theme::components.blocks.<category>.<block_type>
File: blocks/<category>/<block_type>.blade.php
```

**Esempio Corretto**:
```json
{
  "type": "content/topics-grid",
  "data": {
    "view": "pub_theme::components.blocks.content.topics-grid"
  }
}
```

**❌ SBAGLIATO**:
```json
{
  "type": "argomenti",
  "data": {
    "view": "pub_theme::components.blocks.tests.argomenti"
  }
}
```

---

### 4. **Folio + Volt Routing** ⚡

> **File-based routing, zero configurazione.**

**Pattern**:
```
pages/
├── tests/
│   ├── [slug].blade.php    // Dynamic: 38 pages
│   └── index.blade.php     // Static: index
```

**[slug].blade.php**:
```php
new class extends Component {
    public function mount(string $slug): void
    {
        $this->pageSlug = 'tests.'.$slug;
    }
};
```

**Perché**:
- ✅ 38 pagine → 1 file
- ✅ Zero routing configuration
- ✅ Automatico, convenzionale
- ✅ DRY + KISS compliant

---

### 5. **Multi-Agent Collaboration** 🤖

> **Più agenti AI lavorano insieme. Coordina, non isolare.**

**Strumenti**:

| Strumento | Scopo | Comando |
|-----------|-------|---------|
| **OpenViking** | Context preservation | `openviking add-memory` |
| **BMAD** | Requirements & Architecture | `_bmad/threads/` |
| **GSD** | Phase execution | `.planning/phases/` |
| **Ralph Loop** | Autonomous tasks | `ralph-loop run` |
| **NotebookLM** | Source-grounded Q&A | `python scripts/run.py ask_question.py` |

**Protocollo**:
1. Check OpenViking context
2. Check BMAD threads
3. Declare intention su GitHub
4. Execute con GSD phases
5. Log decisions
6. Run quality gates
7. Commit with evidence

---

## 📚 Documentation Philosophy

### Living Documentation

> **La documentazione che si aggiorna da sola.**

**Strumenti**:
- **PHPDoc** → Genera API docs automaticamente
- **Tests** → Documentano comportamento
- **Type hints** → Documentano contratti
- **Git history** → Traccia cambiamenti temporali

**❌ SBAGLIATO**:
```markdown
# Last Updated: 2026-03-30
# Version: 1.0.0
```

**✅ CORRETTO**:
```markdown
<!-- No temporal strings -->
<!-- Use git log --follow docs/file.md for history -->
```

### Single Source of Truth

> **Ogni concetto documentato UNA volta.**

**Struttura**:
```
docs/                              # Root (SSOT)
├── master-documentation-index-2.md
├── zen-of-documentation.md
├── architecture/
├── guides/
└── conventions/

laravel/Modules/*/docs/            # Module-specific (1 index)
├── 00-index.md
├── architecture/
└── guides/

laravel/Themes/*/docs/             # Theme-specific (1 index)
├── 00-index.md
└── design-comuni/
```

**Regole**:
- 1 index per modulo
- Cross-reference invece di duplicazione
- No temporal strings
- Bidirectional linking

---

## 🛠️ Quality Gates

### Git Forward-Only

```bash
# Pre-commit hook
if git rev-parse --verify HEAD >/dev/null 2>&1; then
    # Check for reset/revert attempts
    if git diff --cached --name-only | grep -q "reset\|revert"; then
        echo "❌ Use git revert, not git reset"
        exit 1
    fi
fi
```

### DRY Check

```bash
# Find duplicate content
./bashscripts/docs/check-duplicates.sh

# Target: <1% duplicate content
```

### Block View Validation

```bash
# Validate block views exist
./bashscripts/docs/validate-block-views.sh

# Target: 100% compliance
```

### Documentation Index

```bash
# Check all docs are indexed
./bashscripts/docs/check-orphans.sh

# Target: <5% orphaned files
```

---

## 📊 Metrics

| Metric | Target | Current | Status |
|--------|--------|---------|--------|
| Git Reset/Revert | 0 | 0 | ✅ |
| Duplicate Content | <1% | 43-57% | 🔴 |
| Universal Block Compliance | 100% | 10% | 🔴 |
| Folio + Volt Pages | 100% | 100% | ✅ |
| Documentation Indexed | 95%+ | 50% | 🔴 |
| Multi-Agent Coordination | 100% | 80% | 🟡 |

---

## 🚀 Implementation Roadmap

### Phase 1: Foundation ✅
- [x] Define Zen philosophy
- [x] Create documentation structure
- [x] Establish Git forward-only

### Phase 2: Block Taxonomy 🟡
- [x] Define universal categories
- [ ] Create all block views (GSD Phase 06)
- [ ] Refactor JSON files

### Phase 3: Documentation Cleanup ⏳
- [ ] Remove duplicates
- [ ] Create indices
- [ ] Add cross-references

### Phase 4: Automation ⏳
- [ ] CI/CD quality gates
- [ ] Automated validation
- [ ] Ralph Loop maintenance

---

## 📞 Coordination

### OpenViking Context

```bash
openviking add-memory \
  --title="Zen of Documentation" \
  --content="5 pillars: Git Forward-Only, DRY+KISS, Universal Blocks, Folio+Volt, Multi-Agent"
```

### BMAD Thread

```
_bmad/threads/zen-documentation.md
```

### GSD Phases

```
.planning/phases/
├── 05-create-tests-blocks/
├── 06-create-universal-blocks/
├── 07-documentation-cleanup/
└── 08-automation/
```

---

## 🎯 Success Criteria

- ✅ Git history preservata (no reset/revert)
- ✅ 0% duplicate content
- ✅ 100% universal block compliance
- ✅ 100% Folio + Volt routing
- ✅ 95%+ documentation indexed
- ✅ Multi-agent coordination 100%

---

**Last Updated**: 2026-03-30  
**Next Review**: After Phase 2 completion  
**Owner**: Multi-Agent Team


---

## Contenuto assorbito da `ZEN.md`

# 🧘 Zen of FixCity - Complete Philosophy

**Version**: 2.0  
**Created**: 2026-03-30  
**Status**: ✅ Active  
**Owner**: Multi-Agent Team

---

## 🎯 The Five Pillars

### 1. **Git Forward-Only** 🚀

> **Non si torna mai indietro. Si studia il passato per migliorare.**

**Principi**:
- ✅ `git rebase` invece di `git reset`
- ✅ `git revert` invece di `git checkout <old-commit>`
- ✅ Studiare commit history per capire decisioni
- ✅ Documentare lezioni apprese
- ✅ Mai force-push su branch condivisi

**Comandi**:
```bash
# ✅ CORRETTO: Rebase per pulire history
git rebase -i HEAD~5

# ✅ CORRETTO: Revert per annullare cambiamenti
git revert <commit-hash>

# ❌ SBAGLIATO: Reset che distrugge history
git reset --hard HEAD~5

# ❌ SBAGLIATO: Checkout di vecchi commit
git checkout abc123
```

**Perché**:
- La history è sacra
- Ogni commit racconta una storia
- Si può imparare dal passato
- I team collaborano meglio

---

### 2. **DRY + KISS** 📐

> **Ogni concetto UNA volta. Semplice, non stupido.**

**DRY (Don't Repeat Yourself)**:
- Ogni concetto documentato UNA volta
- Codice riutilizzabile, non copiato
- Single Source of Truth (SSOT)
- Cross-reference invece di duplicazione

**KISS (Keep It Simple, Stupid)**:
- Max 3 livelli di nesting
- File < 500 righe
- Funzioni < 50 righe
- Naming descrittivo

**Esempi**:

**❌ SBAGLIATO** (38 file identici):
```
pages/tests/argomenti.blade.php
pages/tests/homepage.blade.php
pages/tests/servizi.blade.php
... (35 più)
```

**✅ CORRETTO** (1 file dinamico):
```
pages/tests/[slug].blade.php  // Gestisce 38 pagine
```

---

### 3. **Universal Block Taxonomy** 🧱

> **I blocchi vengono da Flowbite, Tailwind UI, DaisyUI.**

**10 Categorie Universali**:

| Categoria | Scopo | Esempi |
|-----------|-------|--------|
| `navigation` | Navigazione | navbar, breadcrumb, steps, tabs |
| `hero` | Header pagina | center, left, right, with-image |
| `marketing` | Promozione | features, cta, testimonials, faq |
| `content` | Contenuto | text, image, video, cards, topics-grid |
| `layout` | Struttura | container, grid, columns, divider |
| `data` | Dati | stats, table, list, description-list |
| `forms` | Input | contact-form, search-form, signin |
| `feedback` | Feedback | alert, banner, toast, progress |
| `ecommerce` | Shopping | product-card, cart, checkout |
| `dashboard` | Admin | stats-cards, activity-feed |

**Golden Rule**:
```
Block type: <category>/<block_type>
View: pub_theme::components.blocks.<category>.<block_type>
File: blocks/<category>/<block_type>.blade.php
```

**Esempio Corretto**:
```json
{
  "type": "content/topics-grid",
  "data": {
    "view": "pub_theme::components.blocks.content.topics-grid"
  }
}
```

**❌ SBAGLIATO**:
```json
{
  "type": "argomenti",
  "data": {
    "view": "pub_theme::components.blocks.tests.argomenti"
  }
}
```

---

### 4. **Folio + Volt Routing** ⚡

> **File-based routing, zero configurazione.**

**Pattern**:
```
pages/
├── tests/
│   ├── [slug].blade.php    // Dynamic: 38 pages
│   └── index.blade.php     // Static: index
```

**[slug].blade.php**:
```php
new class extends Component {
    public function mount(string $slug): void
    {
        $this->pageSlug = 'tests.'.$slug;
    }
};
```

**Perché**:
- ✅ 38 pagine → 1 file
- ✅ Zero routing configuration
- ✅ Automatico, convenzionale
- ✅ DRY + KISS compliant

---

### 5. **Multi-Agent Collaboration** 🤖

> **Più agenti AI lavorano insieme. Coordina, non isolare.**

**Strumenti**:

| Strumento | Scopo | Comando |
|-----------|-------|---------|
| **OpenViking** | Context preservation | `openviking add-memory` |
| **BMAD** | Requirements & Architecture | `_bmad/threads/` |
| **GSD** | Phase execution | `.planning/phases/` |
| **Ralph Loop** | Autonomous tasks | `ralph-loop run` |
| **NotebookLM** | Source-grounded Q&A | `python scripts/run.py ask_question.py` |

**Protocollo**:
1. Check OpenViking context
2. Check BMAD threads
3. Declare intention su GitHub
4. Execute con GSD phases
5. Log decisions
6. Run quality gates
7. Commit with evidence

---

## 📚 Documentation Philosophy

### Living Documentation

> **La documentazione che si aggiorna da sola.**

**Strumenti**:
- **PHPDoc** → Genera API docs automaticamente
- **Tests** → Documentano comportamento
- **Type hints** → Documentano contratti
- **Git history** → Traccia cambiamenti temporali

**❌ SBAGLIATO**:
```markdown
# Last Updated: 2026-03-30
# Version: 1.0.0
```

**✅ CORRETTO**:
```markdown
<!-- No temporal strings -->
<!-- Use git log --follow docs/file.md for history -->
```

### Single Source of Truth

> **Ogni concetto documentato UNA volta.**

**Struttura**:
```
docs/                              # Root (SSOT)
├── master-documentation-index-2.md
├── zen-of-documentation-2.md
├── architecture/
├── guides/
└── conventions/

laravel/Modules/*/docs/            # Module-specific (1 index)
├── 00-index.md
├── architecture/
└── guides/

laravel/Themes/*/docs/             # Theme-specific (1 index)
├── 00-index.md
└── design-comuni/
```

**Regole**:
- 1 index per modulo
- Cross-reference invece di duplicazione
- No temporal strings
- Bidirectional linking

---

## 🛠️ Quality Gates

### Git Forward-Only

```bash
# Pre-commit hook
if git rev-parse --verify HEAD >/dev/null 2>&1; then
    # Check for reset/revert attempts
    if git diff --cached --name-only | grep -q "reset\|revert"; then
        echo "❌ Use git revert, not git reset"
        exit 1
    fi
fi
```

### DRY Check

```bash
# Find duplicate content
./bashscripts/docs/check-duplicates.sh

# Target: <1% duplicate content
```

### Block View Validation

```bash
# Validate block views exist
./bashscripts/docs/validate-block-views.sh

# Target: 100% compliance
```

### Documentation Index

```bash
# Check all docs are indexed
./bashscripts/docs/check-orphans.sh

# Target: <5% orphaned files
```

---

## 📊 Metrics

| Metric | Target | Current | Status |
|--------|--------|---------|--------|
| Git Reset/Revert | 0 | 0 | ✅ |
| Duplicate Content | <1% | 43-57% | 🔴 |
| Universal Block Compliance | 100% | 10% | 🔴 |
| Folio + Volt Pages | 100% | 100% | ✅ |
| Documentation Indexed | 95%+ | 50% | 🔴 |
| Multi-Agent Coordination | 100% | 80% | 🟡 |

---

## 🚀 Implementation Roadmap

### Phase 1: Foundation ✅
- [x] Define Zen philosophy
- [x] Create documentation structure
- [x] Establish Git forward-only

### Phase 2: Block Taxonomy 🟡
- [x] Define universal categories
- [ ] Create all block views (GSD Phase 06)
- [ ] Refactor JSON files

### Phase 3: Documentation Cleanup ⏳
- [ ] Remove duplicates
- [ ] Create indices
- [ ] Add cross-references

### Phase 4: Automation ⏳
- [ ] CI/CD quality gates
- [ ] Automated validation
- [ ] Ralph Loop maintenance

---

## 📞 Coordination

### OpenViking Context

```bash
openviking add-memory \
  --title="Zen of FixCity" \
  --content="5 pillars: Git Forward-Only, DRY+KISS, Universal Blocks, Folio+Volt, Multi-Agent"
```

### BMAD Thread

```
_bmad/threads/zen-documentation.md
```

### GSD Phases

```
.planning/phases/
├── 05-create-tests-blocks/
├── 06-create-universal-blocks/
├── 07-documentation-cleanup/
└── 08-automation/
```

---

## 🎯 Success Criteria

- ✅ Git history preservata (no reset/revert)
- ✅ 0% duplicate content
- ✅ 100% universal block compliance
- ✅ 100% Folio + Volt routing
- ✅ 95%+ documentation indexed
- ✅ Multi-agent coordination 100%

---

**Last Updated**: 2026-03-30  
**Next Review**: After Phase 2 completion  
**Owner**: Multi-Agent Team
