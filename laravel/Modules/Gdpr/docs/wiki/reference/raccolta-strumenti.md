---
title: "Gdpr · Strumenti"
type: reference
qmd: "Gdpr Strumenti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Strumenti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [QMD Setup — Module Gdpr](#qmd-setup-b64aa36846) · `QMD-SETUP.md`
- [agent edit discipline — puntatore](#agent-edit-discipline-b255247561) · `agent-edit-discipline.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-a940d1b8c5) · `agents/agent-confidence-discipline.md`
- [configuration](#configuration-ab78ec9b49) · `configuration.md`
- [Agenti: wiki Gdpr](#agents-5697e42d78) · `llm-wiki/AGENTS.md`
- [mcp configuration](#mcp-configuration-c715fd125d) · `mcp-configuration.md`
- [MCP Server Consigliati per il Modulo Gdpr](#mcp-server-recommended-f8a928a871) · `mcp-server-recommended.md`
- [mcp server recommended](#mcp-server-recommended-1a40b1adf4) · `mcp_server_recommended.md`
- [fix](#fix-c7c111792a) · `prompts/fix.md`
- [Agenti: wiki Gdpr](#agents-254792b8f5) · `wiki/AGENTS.md`

<a id="qmd-setup-b64aa36846"></a>

## QMD Setup — Module Gdpr

Fonte `QMD-SETUP.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "QMD SETUP"
issues: []
discussions: []
title: "QMD Setup — Module Gdpr"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [qmd, search, docs, performance]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# QMD Setup per Module **Gdpr**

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
    - ./laravel/Modules/Gdpr/docs/wiki/**/*.md  # ← Questo modulo
```

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
```bash
qmd search "<topic>" -c Gdpr
# Cerca solo in ./laravel/Modules/Gdpr/docs/wiki/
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
qmd search "form" -c Gdpr   # Solo questo modulo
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
| Ricerca lenta | Limita con `-c Gdpr` |
| Cache corrotta | `rm -rf ~/.cache/qmd-cache/` |

## Riferimenti

- [Global QMD Config](../qmd.md) (root docs)
- [Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](raccolta-architettura.md#on-demand-pattern-f9bad3ffd7)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*


<a id="agent-edit-discipline-b255247561"></a>

## agent edit discipline — puntatore

Fonte `agent-edit-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "agent edit discipline"
issues: []
discussions: []
title: agent edit discipline — puntatore
type: reference
updated: 2026-05-19
status: draft
~~~

</details>

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussione e ragionamenti in GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124).

## Link operativi (relativi al repo)

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) §3 (FLVP)

## Perché questo file

Chi lavora solo nel subtree del modulo/tema trova subito la policy globale senza copiare contenuti lunghi.


<a id="agent-confidence-discipline-a940d1b8c5"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `agents/agent-confidence-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "agent confidence discipline"
issues: []
discussions: []
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/152"
status: superseded
superseded_by: ../agent-confidence-discipline.md
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.


<a id="configuration-ab78ec9b49"></a>

## configuration

Fonte `configuration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "configuration"
type: note
status: draft
updated: 2026-10-18
tags: [docs, gdpr]
qmd: "configuration gdpr"
~~~

</details>




<a id="agents-5697e42d78"></a>

## Agenti: wiki Gdpr

Fonte `llm-wiki/AGENTS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agenti: wiki Gdpr"
type: reference
created: 2026-09-26
updated: 2026-12-16
~~~

</details>

# AGENTS.md — wiki Gdpr

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../../Xot/docs/wiki/AGENTS.md).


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

# MCP Server Configuration - Gdpr Module


**Status**: ✅ Configured
**MCP Servers**: Asana, ClickUp, Filesystem, Database, Redmine (Planned)

---
## 📋 Overview

The Gdpr module's MCP configuration enables AI assistants to interact with:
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
      "description": "Access to Gdpr module files"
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
"Create task in '<nome progetto> - Gdpr Module' project: 'Implement user data export feature'"

# Update status
"Update task 'Increase test coverage to 90%' status to 'In Progress'"

# Log time
"Log 3 hours on task 'Consolidate documentation'"
```

### ClickUp Integration
```bash
# Create task
"Create task in 'Gdpr Development' space: 'Implement user data export feature'"

# Update status
"Update task 'Increase test coverage to 90%' status to 'In Progress'"

# Log time
"Log 3 hours on task 'Consolidate documentation'"
```

### Redmine Integration (Planned)
```bash
# Create issue
"Create issue in project 'Gdpr Module': task 'Implement user data export feature' (Priority: High)"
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

1. **Task Naming Convention**: Include module prefix `[Gdpr]`
2. **Tagging**: Use consistent tags across platforms
3. **Use Asana for**: Established workflows, team collaboration
4. **Use ClickUp for**: Time tracking, executive reports
5. **Use Redmine for**: Self-hosted requirements (when implemented)

---

## 📚 Related Documentation

- [Asana MCP Configuration](../../../../docs/mcp-asana-configuration.md)
- [ClickUp MCP Configuration](../../../../docs/mcp-clickup-configuration.md)
- [Redmine MCP Configuration](../../../../docs/mcp-redmine-configuration.md)
- [Gdpr Module Roadmap](./roadmap-[date].md)

---

## 🔄 Updates

- **[DATE]**: Added ClickUp support
- **[DATE]**: Planned Redmine integration
- **Servers Active**: 4 (Asana, ClickUp, Filesystem, Database)

---

**Module**: Gdpr (Data Privacy & Compliance)
**MCP Version**: 2.0.0
**Last Review**: 31 Gennaio 2026


<a id="mcp-server-recommended-f8a928a871"></a>

## MCP Server Consigliati per il Modulo Gdpr

Fonte `mcp-server-recommended.md`

# MCP Server Consigliati per il Modulo Gdpr

## Scopo del Modulo
Gestione privacy, consensi e compliance GDPR.

## Server MCP Consigliati
- `filesystem`: Per archiviazione consensi e log privacy.
- `memory`: Per gestione temporanea delle sessioni di consenso.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}
```

## Note
- Adatta la configurazione a seconda dei requisiti di compliance e audit.
# MCP Server Consigliati per il Modulo Gdpr

## Scopo del Modulo
Gestione privacy, consensi e compliance GDPR.

## Server MCP Consigliati
- `filesystem`: Per archiviazione consensi e log privacy.
- `memory`: Per gestione temporanea delle sessioni di consenso.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}
```

## Note
- Adatta la configurazione a seconda dei requisiti di compliance e audit.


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
canonical: ../../../Themes/docs/shared-components/mcp-server-recommended-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/mcp-server-recommended-Modules.md


<a id="fix-c7c111792a"></a>

## fix

Fonte `prompts/fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "fix"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "fix"
issues: []
discussions: []
status: draft
~~~

</details>

aggiungere

        'gdpr' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE_GDPR', 'laravel_gdpr'),
            'username' => env('DB_USERNAME_GDPR', env('DB_USERNAME', 'marco')),
            'password' => env('DB_PASSWORD_GDPR', env('DB_PASSWORD')),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
        ],

a laravel/config/*/*/database.php  o a laravel/config/*/database.php
e' sbagliato e' un errore GRAVE ! devi capire il perche' aggiornare le tue rules e memories e cartelle docs e anche quelle degli altri agenti ai, questo errore non deve mai piu' accadere, poi correggi e controlla
poi git commit e git push


<a id="agents-254792b8f5"></a>

## Agenti: wiki Gdpr

Fonte `wiki/AGENTS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agenti: wiki Gdpr"
type: reference
created: 2026-09-26
updated: 2026-12-16
~~~

</details>

# AGENTS.md — wiki Gdpr

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../../Xot/docs/wiki/AGENTS.md). Indice di questa wiki: [index.md](../index.md).
