# domain-04

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/mcp-configuration.md`

---
issues: []
discussions: []
title: "MCP Server Configuration - Lang Module"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# MCP Server Configuration - Lang Module


**Status**: ✅ Configured
**MCP Servers**: Asana, ClickUp, Filesystem, Database, Redmine (Planned)

---

## 📋 Overview

The Lang module's MCP configuration enables AI assistants to interact with:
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
      "description": "Access to Lang module files"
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
"Create task in '<nome progetto> - Lang Module' project: 'Implement translation export feature'"

# Update status
"Update task 'Add translation memory support' status to 'In Progress'"

# Log time
"Log 2 hours on task 'Implement auto-translation sync'"
```

### ClickUp Integration
```bash
# Create task
"Create task in 'Lang Development' space: 'Implement translation export feature'"

# Update status
"Update task 'Add translation memory support' status to 'In Progress'"

# Log time
"Log 2 hours on task 'Implement auto-translation sync'"
```

### Redmine Integration (Planned)
```bash
# Create issue
"Create issue in project 'Lang Module': task 'Implement translation export feature' (Priority: Medium)"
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

1. **Task Naming Convention**: Include module prefix `[Lang]`
2. **Tagging**: Use consistent tags across platforms
3. **Use Asana for**: Established workflows, team collaboration
4. **Use ClickUp for**: Time tracking, executive reports
5. **Use Redmine for**: Self-hosted requirements (when implemented)

---

## 📚 Related Documentation

- [Asana MCP Configuration](../../../../docs/mcp-asana-configuration.md)
- [ClickUp MCP Configuration](../../../../docs/mcp-clickup-configuration.md)
- [Redmine MCP Configuration](../../../../docs/mcp-redmine-configuration.md)
- [Lang Module Roadmap](./roadmap-[date].md)

---

## 🔄 Updates

- **[DATE]**: Added ClickUp support
- **[DATE]**: Planned Redmine integration
- **Servers Active**: 4 (Asana, ClickUp, Filesystem, Database)

---

**Module**: Lang (Translation & Localization)
**MCP Version**: 2.0.0
**Last Review**: 31 Gennaio 2026


---

## Fonte: `docs/mcp-server-recommended.md`

---
issues: []
discussions: []
title: "MCP Server Consigliati per il Modulo Lang"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# MCP Server Consigliati per il Modulo Lang

## Scopo del Modulo
Gestione traduzioni, localizzazione e internazionalizzazione.

## Server MCP Consigliati
- `filesystem`: Per gestione file di traduzione e risorse linguistiche.
- `memory`: Per caching temporaneo delle traduzioni.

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
- Estendi la configurazione per supportare traduzioni dinamiche o servizi esterni.
# MCP Server Consigliati per il Modulo Lang

## Scopo del Modulo
Gestione traduzioni, localizzazione e internazionalizzazione.

## Server MCP Consigliati
- `filesystem`: Per gestione file di traduzione e risorse linguistiche.
- `memory`: Per caching temporaneo delle traduzioni.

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
- Estendi la configurazione per supportare traduzioni dinamiche o servizi esterni.


---

## Fonte: `docs/merge-conflicts-list.md`

---
issues: []
discussions: []
title: "Merge conflict markers — file list"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
---
# Merge conflict markers — file list

Elenco dei file trovati contenenti marker di merge (<<<<<<<, >>>>>>>, .merge_file). Seguire la lista per assegnare task agli agenti.

## Lista (auto-generata)

- memory/MEMORY.md
- _bmad/bmm/4-implementation/bmad-create-story/stories/1-1-segnalazione-ui-ux-improvement.md
- laravel/Themes/Sixteen/public/manifest.json
- docs/wiki/concepts/no-docs-archive-rule.md
- docs/wiki/index.md
- docs/wiki/log.md
- laravel/Themes/Sixteen/docs/wiki/index.md
- laravel/Themes/Sixteen/docs/wiki/log.md
- laravel/Modules/Lang/docs/module-analysis.md
- laravel/Modules/Lang/docs/translatable/json-content-translation.md
- laravel/Modules/Lang/docs/module.md
- laravel/Modules/Notify/docs/wiki/index.md
- laravel/Modules/Geo/resources/js/components/coordinate-picker-styles.js
- laravel/Modules/Geo/docs/wiki/index.md
- laravel/Modules/Geo/docs/wiki/log.md
- laravel/Modules/Geo/docs/wiki/AGENTS.md
- laravel/Modules/Project/docs/wiki/index.md
- laravel/Modules/Project/docs/wiki/log.md
- laravel/Modules/Project/docs/wiki/README.md
- laravel/Modules/Xot/docs/phpstan-fixes.md
- laravel/Modules/Project/resources/views/filament/widgets/ticket-create-wizard.blade.php
- laravel/Modules/Xot/docs/phpstan-audit.md
- laravel/Modules/Xot/docs/filament-4-laraxot-e5a872.md
- laravel/Modules/Xot/docs/mcp-database-tools.md
- laravel/Modules/Xot/docs/laraxot.md
- laravel/Modules/Xot/docs/comprehensive-code.md
- laravel/Modules/Xot/docs/model-inheritance-audit.md
- laravel/Modules/Xot/docs/comprehensive-improvement-recommendations.md
- laravel/Modules/Xot/docs/file-structure.md
- laravel/Modules/Xot/docs/property-exists-elimination.md
- laravel/Modules/Xot/docs/moduleocumentation-standard.md
- laravel/Modules/Xot/docs/filament-installation-and-charts.md
- laravel/Modules/Xot/docs/property-exists-elimination-report.md
- laravel/Modules/Xot/docs/base-model.md
- laravel/Modules/Xot/docs/comprehensive-chart-pdf-guide.md
- laravel/Modules/Xot/docs/models/dry-kiss-analysis.md
- laravel/Modules/Project/resources/views/filament/widgets/ticket-create-wizard.blade.php

## Stato

- [x] laravel/Modules/Project/resources/views/filament/widgets/ticket-create-wizard.blade.php — risolto (merge markers rimossi e unione logica applicata)
- [ ] gli altri file: da verificare e risolvere

## Note

- Regola: ogni modulo e tema deve avere un file `docs/merge-conflicts-list.md` con la lista locale e lo stato di avanzamento.
- Quando si risolve un file, aggiornare lo stato nella lista e sincronizzare l'LLM Wiki (qmd embed) per ingestione.


---

## Fonte: `docs/metodi-duplicati-analisi.md`

---
title: "Metodi Duplicati Analisi"
type: note
created: 2026-09-26
updated: 2026-12-24
qmd: "METODI DUPLICATI ANALISI"
issues: []
discussions: []
module: Lang
topic: METODI_DUPLICATI_ANALISI
tags: [metodi-duplicati, refactoring]
canonical: ../../../Themes/One/docs/shared-components/METODI_DUPLICATI_ANALISI.md

canonical: ../../../Themes/One/docs/shared-components/metodi_duplicati_analisi.md
---

# Metodi Duplicati — Analisi Lang

Elenco dei metodi duplicati (cross-file e cross-modulo) che coinvolgono il modulo **Lang**, estratti dal report globale generato da `/tmp/metodi_duplicati_domain_report.md`.

## Metodo: `before` (14 occorrenze)

**Moduli coinvolti:** Activity, Gdpr, Job, Lang, Media, Performance, Progressioni, Setting, Sigma, Tenant, UI, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Models/Policies/LangBasePolicy.php`

[Riflessione: Presente in 13 moduli diversi — forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `get` (11 occorrenze)

**Moduli coinvolti:** Lang, Media, Notify, Seo, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Casts/LangField.php`
- `./laravel/Modules/Lang/app/Services/TranslatorService.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `getRows` (11 occorrenze)

**Moduli coinvolti:** Lang, Setting, Sigma, Tenant, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Models/TranslationFile.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `trans` (8 occorrenze)

**Moduli coinvolti:** Lang, Media, Tenant, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Actions/TransArrayAction.php`
- `./laravel/Modules/Lang/app/Actions/TransCollectionAction.php`

[Riflessione: Presente in 4 moduli diversi — forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getData` (8 occorrenze)

**Moduli coinvolti:** Lang, UI, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Datas/TranslationData.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `canView` (7 occorrenze)

**Moduli coinvolti:** Gdpr, Lang, UI, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Widgets/LanguageSwitcherWidget.php`

[Riflessione: Presente in 5 moduli diversi — forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `collection` (6 occorrenze)

**Moduli coinvolti:** Lang, Progressioni, Ptv, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Datas/LangData.php`

[Riflessione: Presente in 4 moduli diversi — forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `afterSave` (6 occorrenze)

**Moduli coinvolti:** Incentivi, Lang, Setting, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php`

[Riflessione: Presente in 5 moduli diversi — forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `mutateFormDataBeforeSave` (5 occorrenze)

**Moduli coinvolti:** Lang, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php`

[Riflessione: Presente in 3 moduli diversi — forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getSlugOptions` (4 occorrenze)

**Moduli coinvolti:** Lang, Notify, Rating, User

**File in Lang:**

- `./laravel/Modules/Lang/app/Models/Post.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `getModules` (4 occorrenze)

**Moduli coinvolti:** Lang, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `set` (3 occorrenze)

**Moduli coinvolti:** Lang, Seo, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Casts/LangField.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `saveTranslations` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php`

[Riflessione: Presente in 2 moduli — valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `mergeTranslations` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php`

[Riflessione: Presente in 2 moduli — valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `linkable` (3 occorrenze)

**Moduli coinvolti:** Incentivi, Lang, Notify

**File in Lang:**

- `./laravel/Modules/Lang/app/Models/Post.php`

[Riflessione: Presente in 3 moduli diversi — forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getTranslatableLocales` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Resources/LangBaseResource.php`
- `./laravel/Modules/Lang/app/Filament/Resources/TranslationFileResource.php`
- `./laravel/Modules/Lang/app/Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `getLanguageUrl` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Widgets/LanguageSwitcherWidget.php`
- `./laravel/Modules/Lang/resources/views/components/language-switcher.blade.php`
- `./laravel/Modules/Lang/resources/views/filament/widgets/language-switcher.blade.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `getLanguageFromPath` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/docs/italian-text-audit-script.php`
- `./laravel/Modules/Lang/docs/italian-text-validation-refined.php`
- `./laravel/Modules/Lang/docs/obbligatorio-audit-script.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `changeLanguage` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Widgets/LanguageSwitcherWidget.php`
- `./laravel/Modules/Lang/resources/views/components/language-switcher.blade.php`
- `./laravel/Modules/Lang/resources/views/filament/widgets/language-switcher.blade.php`

[Riflessione: Duplicato interno al modulo Lang — valutare estrazione in trait di modulo o classe base]

---

## Metodo: `arrayToPhp` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Actions/ReadTranslationFileAction.php`
- `./laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php`

[Riflessione: Presente in 2 moduli — valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `translatableComponents` (2 occorrenze)

**Moduli coinvolti:** Lang, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Providers/LangServiceProvider.php`

[Riflessione: Presente in 2 moduli — valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `registerTranslator` (2 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Providers/LangServiceProvider.php`
- `./laravel/Modules/Lang/app/Providers/Traits/TranslatorTrait.php`

[Riflessione: Duplicato interno al modulo Lang — valutare estrazione in trait di modulo o classe base]

---

## Metodo: `registerLang` (2 occorrenze)

**Moduli coinvolti:** Lang, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Providers/RouteServiceProvider.php`

[Riflessione: Presente in 2 moduli — valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `loadTranslations` (2 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php`

[Riflessione: Presente in 2 moduli — valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `getTranslation` (2 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Models/Contracts/HasTranslationsContract.php`
- `./laravel/Modules/Lang/app/Models/Traits/HasStrictTranslations.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `getFilename` (2 occorrenze)

**Moduli coinvolti:** Lang, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Datas/TranslationData.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `getDefaultTranslatableLocale` (2 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Resources/LangBaseResource.php`
- `./laravel/Modules/Lang/app/Filament/Resources/TranslationFileResource.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `getDefaultChildComponents` (2 occorrenze)

**Moduli coinvolti:** Lang, UI

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Forms/Components/TranslationEditor.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `generateReport` (2 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/docs/helper-text-audit-script.php`

[Riflessione: Presente in 2 moduli — valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Riflessioni per Lang

- **Totale metodi duplicati che coinvolgono Lang:** 29
- **Di cui cross-modulo:** 17
- **Di cui interni al modulo:** 12

### Pattern di riflessione

- **refactoring in trait/classe base/helper:** 22 metodi
- **altro:** 7 metodi

### Moduli con maggiori duplicazioni incrociate

- **Xot:** 27 metodi in comune
- **User:** 11 metodi in comune
- **Tenant:** 6 metodi in comune
- **UI:** 5 metodi in comune
- **Media:** 4 metodi in comune
- **Seo:** 4 metodi in comune
- **Gdpr:** 3 metodi in comune
- **Setting:** 3 metodi in comune
- **Notify:** 3 metodi in comune
- **Incentivi:** 3 metodi in comune

---
_Report generato automaticamente — fonte: `/tmp/metodi_duplicati_domain_report.md`_


---

## Fonte: `docs/metodi_duplicati_analisi.md`

---
title: "METODI DUPLICATI ANALISI"
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "METODI DUPLICATI ANALISI"
issues: []
discussions: []
module: Lang
topic: METODI_DUPLICATI_ANALISI
tags: [metodi-duplicati, refactoring]
canonical: ../../../Themes/One/docs/shared-components/METODI_DUPLICATI_ANALISI.md

canonical: ../../../Themes/One/docs/shared-components/metodi_duplicati_analisi.md
status: superseded
superseded_by: metodi_duplicati_analisi.md
---

# Metodi Duplicati: Analisi Lang

Elenco dei metodi duplicati (cross-file e cross-modulo) che coinvolgono il modulo **Lang**, estratti dal report globale generato da `/tmp/metodi_duplicati_domain_report.md`.

## Metodo: `before` (14 occorrenze)

**Moduli coinvolti:** Activity, Gdpr, Job, Lang, Media, Performance, Progressioni, Setting, Sigma, Tenant, UI, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Models/Policies/LangBasePolicy.php`

[Riflessione: Presente in 13 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `get` (11 occorrenze)

**Moduli coinvolti:** Lang, Media, Notify, Seo, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Casts/LangField.php`
- `./laravel/Modules/Lang/app/Services/TranslatorService.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `getRows` (11 occorrenze)

**Moduli coinvolti:** Lang, Setting, Sigma, Tenant, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Models/TranslationFile.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `trans` (8 occorrenze)

**Moduli coinvolti:** Lang, Media, Tenant, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Actions/TransArrayAction.php`
- `./laravel/Modules/Lang/app/Actions/TransCollectionAction.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getData` (8 occorrenze)

**Moduli coinvolti:** Lang, UI, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Datas/TranslationData.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `canView` (7 occorrenze)

**Moduli coinvolti:** Gdpr, Lang, UI, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Widgets/LanguageSwitcherWidget.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `collection` (6 occorrenze)

**Moduli coinvolti:** Lang, Progressioni, Ptv, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Datas/LangData.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `afterSave` (6 occorrenze)

**Moduli coinvolti:** Incentivi, Lang, Setting, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `mutateFormDataBeforeSave` (5 occorrenze)

**Moduli coinvolti:** Lang, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php`

[Riflessione: Presente in 3 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getSlugOptions` (4 occorrenze)

**Moduli coinvolti:** Lang, Notify, Rating, User

**File in Lang:**

- `./laravel/Modules/Lang/app/Models/Post.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `getModules` (4 occorrenze)

**Moduli coinvolti:** Lang, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `set` (3 occorrenze)

**Moduli coinvolti:** Lang, Seo, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Casts/LangField.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `saveTranslations` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `mergeTranslations` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `linkable` (3 occorrenze)

**Moduli coinvolti:** Incentivi, Lang, Notify

**File in Lang:**

- `./laravel/Modules/Lang/app/Models/Post.php`

[Riflessione: Presente in 3 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getTranslatableLocales` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Resources/LangBaseResource.php`
- `./laravel/Modules/Lang/app/Filament/Resources/TranslationFileResource.php`
- `./laravel/Modules/Lang/app/Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `getLanguageUrl` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Widgets/LanguageSwitcherWidget.php`
- `./laravel/Modules/Lang/resources/views/components/language-switcher.blade.php`
- `./laravel/Modules/Lang/resources/views/filament/widgets/language-switcher.blade.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `getLanguageFromPath` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/docs/italian-text-audit-script.php`
- `./laravel/Modules/Lang/docs/italian-text-validation-refined.php`
- `./laravel/Modules/Lang/docs/obbligatorio-audit-script.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `changeLanguage` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Widgets/LanguageSwitcherWidget.php`
- `./laravel/Modules/Lang/resources/views/components/language-switcher.blade.php`
- `./laravel/Modules/Lang/resources/views/filament/widgets/language-switcher.blade.php`

[Riflessione: Duplicato interno al modulo Lang: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `arrayToPhp` (3 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Actions/ReadTranslationFileAction.php`
- `./laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `translatableComponents` (2 occorrenze)

**Moduli coinvolti:** Lang, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Providers/LangServiceProvider.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `registerTranslator` (2 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Providers/LangServiceProvider.php`
- `./laravel/Modules/Lang/app/Providers/Traits/TranslatorTrait.php`

[Riflessione: Duplicato interno al modulo Lang: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `registerLang` (2 occorrenze)

**Moduli coinvolti:** Lang, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Providers/RouteServiceProvider.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `loadTranslations` (2 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `getTranslation` (2 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Models/Contracts/HasTranslationsContract.php`
- `./laravel/Modules/Lang/app/Models/Traits/HasStrictTranslations.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `getFilename` (2 occorrenze)

**Moduli coinvolti:** Lang, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Datas/TranslationData.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `getDefaultTranslatableLocale` (2 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Resources/LangBaseResource.php`
- `./laravel/Modules/Lang/app/Filament/Resources/TranslationFileResource.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `getDefaultChildComponents` (2 occorrenze)

**Moduli coinvolti:** Lang, UI

**File in Lang:**

- `./laravel/Modules/Lang/app/Filament/Forms/Components/TranslationEditor.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `generateReport` (2 occorrenze)

**Moduli coinvolti:** Lang

**File in Lang:**

- `./laravel/Modules/Lang/docs/helper-text-audit-script.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Riflessioni per Lang

- **Totale metodi duplicati che coinvolgono Lang:** 29
- **Di cui cross-modulo:** 17
- **Di cui interni al modulo:** 12

### Pattern di riflessione

- **refactoring in trait/classe base/helper:** 22 metodi
- **altro:** 7 metodi

### Moduli con maggiori duplicazioni incrociate

- **Xot:** 27 metodi in comune
- **User:** 11 metodi in comune
- **Tenant:** 6 metodi in comune
- **UI:** 5 metodi in comune
- **Media:** 4 metodi in comune
- **Seo:** 4 metodi in comune
- **Gdpr:** 3 metodi in comune
- **Setting:** 3 metodi in comune
- **Notify:** 3 metodi in comune
- **Incentivi:** 3 metodi in comune

---
_Report generato automaticamente: fonte: `/tmp/metodi_duplicati_domain_report.md`_


---

## Fonte: `docs/migration-best-practices.md`

---
issues: []
discussions: []
title: "Best Practices per le Migrazioni - Modulo Lang"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
---
# Best Practices per le Migrazioni - Modulo Lang

## Panoramica

Questo documento descrive le best practices specifiche per le migrazioni del modulo Lang, che gestisce il sistema di traduzioni multilanguage del progetto.

## Struttura Standard delle Migrazioni

### Template Base

Tutte le migrazioni del modulo Lang devono seguire questo template:

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione per [scopo della migrazione].
 *
 * Questa migrazione gestisce [descrizione specifica].
 *
 * @see docs/migration_standards.md
 */
return new class extends XotBaseMigration
{
    /**
     * Nome della tabella.
     *
     * @var string
     */
    protected string $table = 'nome_tabella';

    /**
     * Connessione al database.
     *
     * @var string
     */
    protected ?string $connection = 'mysql';

    /**
     * Classe del modello associato.
     *
     * @var string|null
     */
    protected ?string $model_class = Translation::class;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                // Definizione dei campi

                // Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
                $this->updateTimestamps($table, true);
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                // Verifiche e aggiornamenti

                $this->updateTimestamps($table, true);
            }
        );
    }
};
```

## Proprietà Obbligatorie

### 1. `$table`

**Definizione**: Nome della tabella nel database
**Esempio**: `protected string $table = 'language_lines';`

### 2. `$connection`

**Definizione**: Connessione al database da utilizzare
**Valori possibili**:
- `'mysql'` - Connessione principale (default)
- `'user'` - Connessione per dati utente
- `'tenant'` - Connessione per dati tenant

### 3. `$model_class`

**Definizione**: Classe del modello Eloquent associato
**Esempio**: `protected ?string $model_class = Translation::class;`

## Tabelle Specifiche del Modulo Lang

### 1. `language_lines`

Tabella principale per le traduzioni:

```php
protected string $table = 'language_lines';
protected ?string $connection = 'mysql';
protected ?string $model_class = Translation::class;
```

**Campi**:
- `id` - Chiave primaria
- `group` - Gruppo di traduzione (es. validation, auth)
- `key` - Chiave di traduzione
- `text` - Testo tradotto in formato JSON
- `locale` - Locale della lingua (es. en, it, de)
- `created_at`, `updated_at`, `deleted_at` - Timestamps

**Indici**:
- `group` - Indice per ottimizzare le query per gruppo
- `locale` - Indice per ottimizzare le query per lingua
- `language_lines_unique` - Indice unique su (group, key, locale)

### 2. `translation_groups`

Tabella per i gruppi di traduzione:

```php
protected string $table = 'translation_groups';
protected ?string $connection = 'mysql';
protected ?string $model_class = TranslationGroup::class;
```

### 3. `translation_keys`

Tabella per le chiavi di traduzione:

```php
protected string $table = 'translation_keys';
protected ?string $connection = 'mysql';
protected ?string $model_class = TranslationKey::class;
```

## Best Practices Specifiche

### 1. Gestione delle Traduzioni JSON

```php
// ✅ Corretto - Campo JSON per le traduzioni
$table->json('text')->comment('Translation text in JSON format');

// ❌ Sbagliato - Campo text semplice
$table->text('text');
```

### 2. Indici per Performance

```php
// Indici per ottimizzare le query più frequenti
$table->string('group')->index();
$table->string('locale')->index();
$table->unique(['group', 'key', 'locale'], 'language_lines_unique');
```

### 3. Commenti Descriptivi

```php
$table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
$table->string('key')->comment('Translation key');
$table->json('text')->comment('Translation text in JSON format');
$table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
```

### 4. Verifica Esistenza Colonne

```php
$this->tableUpdate(
    function (Blueprint $table): void {
        if (! $this->hasColumn('group')) {
            $table->string('group')->index()->comment('Translation group');
        }

        if (! $this->hasColumn('key')) {
            $table->string('key')->comment('Translation key');
        }

        // Verifica indice unique
        if (! $this->hasIndex('language_lines_unique')) {
            $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
        }

        $this->updateTimestamps($table, true);
    }
);
```

## Errori Comuni e Correzioni

### 1. Mancanza delle Proprietà Obbligatorie

**❌ Errore**:
```php
return new class extends XotBaseMigration
{
    public function up(): void
    {
        // Mancano le proprietà $table e $connection
    }
};
```

**✅ Correzione**:
```php
return new class extends XotBaseMigration
{
    protected string $table = 'language_lines';
    protected ?string $connection = 'mysql';
    protected ?string $model_class = Translation::class;

    public function up(): void
    {
        // ...
    }
};
```

### 2. Campo JSON Non Definito Correttamente

**❌ Errore**:
```php
$table->text('text'); // Campo text semplice
```

**✅ Correzione**:
```php
$table->json('text')->comment('Translation text in JSON format');
```

### 3. Mancanza di Indici

**❌ Errore**:
```php
$table->string('group'); // Senza indice
$table->string('locale'); // Senza indice
```

**✅ Correzione**:
```php
$table->string('group')->index();
$table->string('locale')->index();
$table->unique(['group', 'key', 'locale'], 'language_lines_unique');
```

### 4. Timestamps Non Gestiti

**❌ Errore**:
```php
// Mancano i timestamp
```

**✅ Correzione**:
```php
$this->updateTimestamps($table, true); // Include soft delete
```

## Esempio Completo Corretto

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione per la creazione della tabella language_lines.
 *
 * Questa tabella gestisce le traduzioni del sistema multilanguage,
 * memorizzando le chiavi di traduzione e i testi in formato JSON
 * per supportare multiple lingue.
 *
 * @see docs/migration_standards.md
 */
return new class extends XotBaseMigration
{
    /**
     * Nome della tabella.
     *
     * @var string
     */
    protected string $table = 'language_lines';

    /**
     * Connessione al database.
     *
     * @var string
     */
    protected ?string $connection = 'mysql';

    /**
     * Classe del modello associato.
     *
     * @var string|null
     */
    protected ?string $model_class = Translation::class;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                $table->id();
                $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
                $table->string('key')->comment('Translation key');
                $table->json('text')->comment('Translation text in JSON format');
                $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
                $table->unique(['group', 'key', 'locale'], 'language_lines_unique');

                // Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
                $this->updateTimestamps($table, true);
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                // Verifica se le colonne esistono prima di aggiungerle
                if (! $this->hasColumn('group')) {
                    $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
                }

                if (! $this->hasColumn('key')) {
                    $table->string('key')->comment('Translation key');
                }

                if (! $this->hasColumn('text')) {
                    $table->json('text')->comment('Translation text in JSON format');
                }

                if (! $this->hasColumn('locale')) {
                    $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
                }

                // Verifica se l'indice unique esiste
                if (! $this->hasIndex('language_lines_unique')) {
                    $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
                }

                $this->updateTimestamps($table, true);
            }
        );
    }
};
```

## Conclusione

Seguire queste best practices per le migrazioni del modulo Lang garantisce:

- ✅ **Coerenza** con gli standard del progetto
- ✅ **Performance** ottimizzate con indici appropriati
- ✅ **Manutenibilità** con codice ben documentato
- ✅ **Robustezza** con verifiche di esistenza
- ✅ **Scalabilità** per supportare multiple lingue

Consultare sempre la documentazione generale delle migrazioni in `Modules/Xot/docs/migration_standards.md` per ulteriori dettagli.
# Best Practices per le Migrazioni - Modulo Lang

## Panoramica

Questo documento descrive le best practices specifiche per le migrazioni del modulo Lang, che gestisce il sistema di traduzioni multilanguage del progetto.

## Struttura Standard delle Migrazioni

### Template Base

Tutte le migrazioni del modulo Lang devono seguire questo template:

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione per [scopo della migrazione].
 *
 * Questa migrazione gestisce [descrizione specifica].
 *
 * @see docs/migration_standards.md
 */
return new class extends XotBaseMigration
{
    /**
     * Nome della tabella.
     *
     * @var string
     */
    protected string $table = 'nome_tabella';

    /**
     * Connessione al database.
     *
     * @var string
     */
    protected ?string $connection = 'mysql';

    /**
     * Classe del modello associato.
     *
     * @var string|null
     */
    protected ?string $model_class = Translation::class;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                // Definizione dei campi

                // Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
                $this->updateTimestamps($table, true);
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                // Verifiche e aggiornamenti

                $this->updateTimestamps($table, true);
            }
        );
    }
};
```

## Proprietà Obbligatorie

### 1. `$table`

**Definizione**: Nome della tabella nel database
**Esempio**: `protected string $table = 'language_lines';`

### 2. `$connection`

**Definizione**: Connessione al database da utilizzare
**Valori possibili**:
- `'mysql'` - Connessione principale (default)
- `'user'` - Connessione per dati utente
- `'tenant'` - Connessione per dati tenant

### 3. `$model_class`

**Definizione**: Classe del modello Eloquent associato
**Esempio**: `protected ?string $model_class = Translation::class;`

## Tabelle Specifiche del Modulo Lang

### 1. `language_lines`

Tabella principale per le traduzioni:

```php
protected string $table = 'language_lines';
protected ?string $connection = 'mysql';
protected ?string $model_class = Translation::class;
```

**Campi**:
- `id` - Chiave primaria
- `group` - Gruppo di traduzione (es. validation, auth)
- `key` - Chiave di traduzione
- `text` - Testo tradotto in formato JSON
- `locale` - Locale della lingua (es. en, it, de)
- `created_at`, `updated_at`, `deleted_at` - Timestamps

**Indici**:
- `group` - Indice per ottimizzare le query per gruppo
- `locale` - Indice per ottimizzare le query per lingua
- `language_lines_unique` - Indice unique su (group, key, locale)

### 2. `translation_groups`

Tabella per i gruppi di traduzione:

```php
protected string $table = 'translation_groups';
protected ?string $connection = 'mysql';
protected ?string $model_class = TranslationGroup::class;
```

### 3. `translation_keys`

Tabella per le chiavi di traduzione:

```php
protected string $table = 'translation_keys';
protected ?string $connection = 'mysql';
protected ?string $model_class = TranslationKey::class;
```

## Best Practices Specifiche

### 1. Gestione delle Traduzioni JSON

```php
// ✅ Corretto - Campo JSON per le traduzioni
$table->json('text')->comment('Translation text in JSON format');

// ❌ Sbagliato - Campo text semplice
$table->text('text');
```

### 2. Indici per Performance

```php
// Indici per ottimizzare le query più frequenti
$table->string('group')->index();
$table->string('locale')->index();
$table->unique(['group', 'key', 'locale'], 'language_lines_unique');
```

### 3. Commenti Descriptivi

```php
$table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
$table->string('key')->comment('Translation key');
$table->json('text')->comment('Translation text in JSON format');
$table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
```

### 4. Verifica Esistenza Colonne

```php
$this->tableUpdate(
    function (Blueprint $table): void {
        if (! $this->hasColumn('group')) {
            $table->string('group')->index()->comment('Translation group');
        }

        if (! $this->hasColumn('key')) {
            $table->string('key')->comment('Translation key');
        }

        // Verifica indice unique
        if (! $this->hasIndex('language_lines_unique')) {
            $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
        }

        $this->updateTimestamps($table, true);
    }
);
```

## Errori Comuni e Correzioni

### 1. Mancanza delle Proprietà Obbligatorie

**❌ Errore**:
```php
return new class extends XotBaseMigration
{
    public function up(): void
    {
        // Mancano le proprietà $table e $connection
    }
};
```

**✅ Correzione**:
```php
return new class extends XotBaseMigration
{
    protected string $table = 'language_lines';
    protected ?string $connection = 'mysql';
    protected ?string $model_class = Translation::class;

    public function up(): void
    {
        // ...
    }
};
```

### 2. Campo JSON Non Definito Correttamente

**❌ Errore**:
```php
$table->text('text'); // Campo text semplice
```

**✅ Correzione**:
```php
$table->json('text')->comment('Translation text in JSON format');
```

### 3. Mancanza di Indici

**❌ Errore**:
```php
$table->string('group'); // Senza indice
$table->string('locale'); // Senza indice
```

**✅ Correzione**:
```php
$table->string('group')->index();
$table->string('locale')->index();
$table->unique(['group', 'key', 'locale'], 'language_lines_unique');
```

### 4. Timestamps Non Gestiti

**❌ Errore**:
```php
// Mancano i timestamp
```

**✅ Correzione**:
```php
$this->updateTimestamps($table, true); // Include soft delete
```

## Esempio Completo Corretto

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione per la creazione della tabella language_lines.
 *
 * Questa tabella gestisce le traduzioni del sistema multilanguage,
 * memorizzando le chiavi di traduzione e i testi in formato JSON
 * per supportare multiple lingue.
 *
 * @see docs/migration_standards.md
 */
return new class extends XotBaseMigration
{
    /**
     * Nome della tabella.
     *
     * @var string
     */
    protected string $table = 'language_lines';

    /**
     * Connessione al database.
     *
     * @var string
     */
    protected ?string $connection = 'mysql';

    /**
     * Classe del modello associato.
     *
     * @var string|null
     */
    protected ?string $model_class = Translation::class;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                $table->id();
                $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
                $table->string('key')->comment('Translation key');
                $table->json('text')->comment('Translation text in JSON format');
                $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
                $table->unique(['group', 'key', 'locale'], 'language_lines_unique');

                // Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
                $this->updateTimestamps($table, true);
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                // Verifica se le colonne esistono prima di aggiungerle
                if (! $this->hasColumn('group')) {
                    $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
                }

                if (! $this->hasColumn('key')) {
                    $table->string('key')->comment('Translation key');
                }

                if (! $this->hasColumn('text')) {
                    $table->json('text')->comment('Translation text in JSON format');
                }

                if (! $this->hasColumn('locale')) {
                    $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
                }

                // Verifica se l'indice unique esiste
                if (! $this->hasIndex('language_lines_unique')) {
                    $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
                }

                $this->updateTimestamps($table, true);
            }
        );
    }
};
```

## Conclusione

Seguire queste best practices per le migrazioni del modulo Lang garantisce:

- ✅ **Coerenza** con gli standard del progetto
- ✅ **Performance** ottimizzate con indici appropriati
- ✅ **Manutenibilità** con codice ben documentato
- ✅ **Robustezza** con verifiche di esistenza
- ✅ **Scalabilità** per supportare multiple lingue

Consultare sempre la documentazione generale delle migrazioni in `Modules/Xot/docs/migration_standards.md` per ulteriori dettagli.


---

## Fonte: `docs/migration-filament.md`

---
issues: []
discussions: []
title: "Migration Filament"
module: "Lang"
type: concept
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
---



---

## Fonte: `docs/migrations.md`

---
title: "Migrations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "migrations"
issues: []
discussions: []
status: draft
---

# Migrations: Lang Module

Questo documento descrive le migrazioni nel modulo Lang e il loro contratto con
`XotBaseMigration`.

## Philosophy

Nel modulo Lang, ogni modello database-backed ha esattamente una migrazione corrispondente:

| Model | Migration | Status |
|-------|-----------|--------|
| `LanguageLine` | `2024_03_20_000001_create_language_lines_table.php` | ✅ DB-backed |
| `Post` | owner `2026_12_16_140000_create_posts_table.php`, più le versioni precedenti elencate sotto | ✅ DB-backed |
| `Translation` | owner `2026_12_16_140001_create_translations_table.php`, più le versioni precedenti elencate sotto | ✅ DB-backed |
| `TranslationFile` | *none* (uses Sushi trait) | ✅ In-memory |

**Parity Rule**: `TranslationFile` estende `BaseModel` con il trait `Sushi` (in-memory model), quindi non richiede una migrazione di creazione. Le migrazioni additive di aggiornamento sono distinte dalle migrazioni di creazione e non violano la parità modello/tabella.

## Key Models Explained

### LanguageLine

Memorizza singole linee di traduzione organizzate per gruppo, chiave e locale.

- **Columns**: `id`, `group`, `key`, `text` (JSON), `locale`
- **Purpose**: Gestione granulare di stringhe traducibili
- **Unique constraint**: `(group, key, locale)`: una sola traduzione per combo

### Post

Modello versatile per post, pagine, e contenuti editoriali con metadati SEO.

- **Columns**: `id` (string primary key), `user_id`, `title`, `content`, `slug`, `status`, `published_at`, `image_*`, `meta_*`, `url_lang` (JSON)
- **Purpose**: Gestione articoli, pagine blog, contenuti multilingue
- **Key features**: Sluggable, Updater trait, supports parent posts via `post_id`

### Translation

Traduzione di chiavi namespace/group gestita da Laravel Translation Manager.

- **Columns**: `id`, `lang`, `key`, `value`, `namespace`, `group`, `item`, `locale`, `user_id`
- **Purpose**: Archiviazione e sincronizzazione traduzioni da file a database
- **Modeled after**: [barryvdh/laravel-translation-manager](https://github.com/barryvdh/laravel-translation-manager)

### TranslationFile

Modello Sushi (in-memory, non-persistent) che carica dinamicamente file di traduzione dal filesystem.

- **Type**: Sushi (no DB table)
- **Data source**: File system translations via `GetAllTranslationAction`
- **Why Sushi**: Riflessione sulle strutture file senza persistenza: perfetto per strumenti admin

## Migration Naming Convention

Tutti i filename mantengono timestamp, azione, tabella owner plurale in
`snake_case` e suffisso `_table.php`. Le creazioni seguono
`YYYY_MM_DD_HHMMSS_create_<table_plurale>_table.php`; `XotBaseMigration`
singolarizza la tabella e ricava il modello. Le migrazioni additive usano un
verbo descrittivo (per esempio `update_<table_plurale>_table`) e dichiarano
`$model_class`, perché il modello non è derivabile dal pattern `create_*_table`.
Una tabella ha una sola migrazione
owner `create_*_table`: i cambi colonna si applicano dentro il suo `tableUpdate()`
e si cambia il timestamp (one-migration-per-model). Le eccezioni `add_*` /
`update_*` / `fix_*` già pubblicate restano finché non sono consolidate.

File presenti in `Modules/Lang/database/migrations/` (13, elencati il 2026-12-24):

- `2024_03_20_000001_create_language_lines_table.php`: `LanguageLine`.
- `create_posts_table`: `2026_01_21_211814`, `2026_08_06_190000`, `2026_11_05_100000`, `2026_12_16_140000`.
- `create_translations_table`: `2026_01_21_211815`, `2026_08_06_190100`, `2026_11_05_100001`, `2026_12_16_140001`.
- `2026_11_05_100000_update_posts_table.php` e `2026_11_05_100000_update_user_id_uuid_on_posts_table.php`: UUID su `Post`.
- `2026_11_05_100001_update_translations_table.php` e `2026_11_05_100001_update_user_id_uuid_on_translations_table.php`: UUID su `Translation`.

L'audit del naming sulle migrazioni dei moduli è documentato nella
[story BMAD di convenzione](product-stories-03.md):
245 file su 252 in `Modules/*/database/migrations/` rispettano il formato
`timestamp_azione_modello-plurale_table.php`; `Themes/*/database/migrations/`
non contiene migrazioni. Le sette eccezioni già pubblicate sono censite nella
story BMAD Xot e non si rinominano retroattivamente: una variazione del filename
cambia la chiave nel ledger Laravel.

Il ledger Laravel identifica una migrazione per filename: una rinomina può far
considerare pendente lo stesso file. Queste due migrazioni additive mantengono il
timestamp, dichiarano `$model_class` e delegano a un helper idempotente che salta
una colonna già UUID e rifiuta dati legacy non mappati. Per gli altri file già
distribuiti, verificare sempre il ledger e usare una correzione forward-only;
non rinominare alla cieca una migrazione non idempotente.

## Timestamp & Audit Columns

Tutte le migrazioni del Lang utilizzano `$this->updateTimestamps()` per aggiungere colonne di audit:

```php
$this->tableUpdate(function (Blueprint $table): void {
    $this->updateTimestamps($table, false);  // false = no soft deletes
});
```

**Columns added**:
- `created_at`: Timestamp creazione record
- `updated_at`: Timestamp ultimo aggiornamento
- `created_by`: User ID creatore
- `updated_by`: User ID last updater
- `deleted_at`: (optional, if soft deletes enabled)
- `deleted_by`: (optional, if soft deletes enabled)

Nessun modello Lang usa soft deletes, quindi `deleted_at` e `deleted_by` NON vengono aggiunti.

## XotBaseMigration Pattern

Ogni migrazione estende `XotBaseMigration`. La classe modello è **opzionale**: XotBaseMigration la deriva dal nome file:

**Template (Minimale - Raccomandato):**
```php
<?php
declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration {
    // Il modello è derivato dal filename: 2026_01_21_211814_create_posts_table.php → Post
    // Aggiungi $model_class solo se serve esplicitazione

    public function up(): void
    {
        // CREATE: Table structure
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('column_name');
        });

        // UPDATE: Audit columns
        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table, false);  // false = no soft deletes
        });
    }
};
```

**Template (Esplicito - Opzionale):**
```php
<?php
declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Post;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration {
    // Specifica il modello se vuoi esplicitazione nella migrazione
    protected ?string $model_class = Post::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('column_name');
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table, false);
        });
    }
};
```

### Key Methods

| Method | Purpose |
|--------|---------|
| `$this->tableCreate($closure)` | Crea la tabella (idempotente) |
| `$this->tableUpdate($closure)` | Modifica la tabella (idempotente) |
| `$this->hasColumn($name)` | Verifica se colonna esiste |
| `$this->updateTimestamps($table, $softDeletes)` | Aggiunge colonne di audit |
| `$this->getTable()` | Ottiene nome tabella dal modello |
| `$this->getConn()` | Ottiene connessione dal modello |

### Why XotBaseMigration

- **Single source of truth**: Nome tabella e connessione derivano dal modello, mai hardcoded
- **Idempotent**: `tableCreate()` e `tableUpdate()` sono safe da re-run
- **Audit built-in**: Colonne di audit aggiunte automaticamente
- **Error prevention**: Fallisce fast se il modello non esiste
- **Connection safety**: Connessioni custom derivano dal modello, non ripetute

## Automatic Connection Resolution

### 7. Connessione Automatica: Niente `$connection` nelle Migrazioni

**Regola fondamentale**: Le migrazioni che estendono `XotBaseMigration` **NON devono dichiarare** la proprietà `$connection`.

```php
// ❌ VIETATO: Non serve e crea duplicazione
return new class extends XotBaseMigration {
    protected ?string $model_class = Project::class;
    protected string $connection = 'tenant_db'; // RIMOVI QUESTO
    // ...
};

// ✅ CORRETTO: La connessione deriva automaticamente dal modello
return new class extends XotBaseMigration {
    protected ?string $model_class = Project::class; // Project ha $connection = 'tenant_db'
    // ...
};
```

**Perché**:
1. **Single source of truth**: La connessione è definita **una sola volta** nel Model (`protected $connection = 'tenant_db';`)
2. **XotBaseMigration la calcola**: Il metodo `$this->getConn()` legge la proprietà `$connection` dal modello specificato in `$model_class`
3. **Zero duplicazione**: Evita errori di sincronizzazione se la connessione cambia nel modello
4. **Fail fast**: Se il modello non ha `$connection` definito, usa la default (`mysql`): comportamento esplicito e prevedibile

**Come funziona internamente** (in `XotBaseMigration`):
```php
protected function getConn(): string
{
    if ($this->model_class) {
        $model = new $this->model_class();
        return $model->getConnectionName(); // Legge $model->connection
    }
    return config('database.default');
}
```

**Verifica**: Grep per confermare assenza di `$connection` nelle migrazioni:
```bash
grep -r "protected.*\$connection" laravel/Modules/*/database/migrations/*.php
# Deve restituire 0 risultati
```

## Verification Checklist

Prima di considerare una migrazione completa:

- [ ] Estende `XotBaseMigration` (non `Migration`)
- [ ] Ha `protected ?string $model_class = ModelClass::class;`
- [ ] Usa `$this->tableCreate()` per la struttura iniziale
- [ ] Usa `$this->tableUpdate()` per colonne di audit
- [ ] Chiama `$this->updateTimestamps($table, false)` (o `true` per soft deletes)
- [ ] Non ha hardcoded table names (usa `$this->getTable()`)
- [ ] Non ha hardcoded connections (deriva dal modello)
- [ ] Nome file segue formato: `YYYY_MM_DD_HHMMSS_create_<table>_table.php`
- [ ] File è in `database/migrations/` (non in sottocartelle)
- [ ] PHPStan L10 non segnala errori

## Discovery Commands

### Count models vs migrations (verify parity)

```bash
# Count concrete models (not base, trait, policy, contract)
MODELS=$(grep -l "^class.*extends.*Model" Modules/Lang/app/Models/*.php | wc -l)

# Count migrations
MIGRATIONS=$(ls Modules/Lang/database/migrations/*.php 2>/dev/null | wc -l)

echo "Models with DB: $(( MODELS - 1 ))"  # -1 for TranslationFile (Sushi)
echo "Migrations: $MIGRATIONS"
```

**Expected**:
```
Models with DB: 3
Migrations: 13
```

### List migrations with their models

```bash
for file in Modules/Lang/database/migrations/*.php; do
    grep -o "class.*extends XotBaseMigration" "$file" >/dev/null && \
    MODEL=$(grep -o "protected ?string \$model_class = [^;]*" "$file") && \
    echo "$(basename "$file") → $MODEL"
done
```

**Expected output**:
```
2024_03_20_000001_create_language_lines_table.php → protected ?string $model_class = LanguageLine::class;
2026_01_21_211814_create_posts_table.php → protected ?string $model_class = Post::class;
2026_01_21_211815_create_translations_table.php → protected ?string $model_class = Translation::class;
```

### Check migration naming compliance

```bash
# All should start with YYYY_MM_DD_HHMMSS_create_
ls -1 Modules/Lang/database/migrations/*.php | \
  grep -v "^[0-9]\{4\}_[0-9]\{2\}_[0-9]\{2\}_[0-9]\{6\}_create_"
# Should output nothing
```

### Validate XotBaseMigration inheritance

```bash
# All migrations must extend XotBaseMigration
grep -L "extends XotBaseMigration" Modules/Lang/database/migrations/*.php
# Should output nothing
```

## Quality Gates

Quando si modifica una migrazione o se ne aggiunge una nuova:

```bash
# 1. Syntax check
php -l Modules/Lang/database/migrations/YYYY_MM_DD_HHMMSS_create_name_table.php

# 2. PHPStan (L10)
php vendor/bin/phpstan analyse \
  Modules/Lang/database/migrations/YYYY_MM_DD_HHMMSS_create_name_table.php \
  --level=10

# 3. PHPMD
php vendor/bin/phpmd Modules/Lang/database/migrations \
  text codesize,naming,unusedcode

# 4. Run migrations
php artisan migrate --path=Modules/Lang/database/migrations

# 5. Rollback test
php artisan migrate:rollback --path=Modules/Lang/database/migrations
php artisan migrate --path=Modules/Lang/database/migrations
```

## Related Documentation

- **XotBaseMigration source**: `Modules/Xot/app/Database/Migrations/XotBaseMigration.php`
- **XotBaseMigration docs**: `Modules/Xot/docs/migrations.md`
- **Migration naming standard**: `docs/wiki/rules/migration-naming-standard.md`
- **Migration parity pattern**: `docs/wiki/patterns/migration-naming-and-parity-convention.md`
- **BaseModel traits**: `Modules/Lang/app/Models/BaseModel.php`

## Audit Status

**Date**: 2026-07-15 (prima delle migrazioni di agosto, novembre e dicembre: da rifare)  
**Status**: ✅ COMPLIANT: 100% parity (3 DB models = 3 migrations)  
**XotBaseMigration compliance**: ✅ All 3 migrations conform  
**Naming compliance**: ✅ All follow `create_` prefix convention  
**Soft deletes**: ❌ None use soft deletes (correct for Lang domain)

---
*Last updated: 2026-07-15*


---

## Fonte: `docs/migrazione-filament.md`

---
issues: []
discussions: []
title: "Migrazione Filament"
module: "Lang"
type: concept
tags: [migrazione, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament"
related:
  - "./italian-text-refined-audit-report.md"
---



---

## Fonte: `docs/model-factory-seeder-audit.md`

---
issues: []
discussions: []
title: "Model/Factory/Seeder Audit"
module: "Lang"
type: concept
tags: [links]
created: 2026-07-14
updated: 2026-07-14
qmd: "links"
related:
  - "./italian-text-refined-audit-report.md"
---
# Model/Factory/Seeder Audit

Generated: 2025-08-22 16:29
Generated: 2025-08-22 16:29
Generated: [DATE] 16:29

## Coverage
| Model | Factory | Seeded |
|---|---|---|
| Translation | yes | no |
| TranslationFile | yes | no |
| Post | yes | no |
| LinkedTrait | n/a | n/a |
| HasStrictTranslations | n/a | n/a |
| HasTranslationsContract | n/a | n/a |

Seeder: `database/seeders/LangDatabaseSeeder.php`

## Missing / Actions
- Add exemplar seeding for `Translation`/`TranslationFile`/`Post` if needed for demos/tests.
- Traits/contracts are infra; exclude from factories/seeders.

## Likely non-business-critical
- All trait/contract entries (infra-only).
- All trait/contract entries (infra-only).
- All trait/contract entries (infra-only).
- All trait/contract entries (infra-only).
- All trait/contract entries (infra-only).


---

## Fonte: `docs/model-translations.md`

---
issues: []
discussions: []
title: "Model Translations in `<nome progetto>`"
module: "Lang"
type: concept
tags: [readme.es, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "readme.es 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Model Translations in `<nome progetto>`

## Overview
In a healthcare application like `<nome progetto>`, translating model data such as medical content, patient information, or service descriptions is critical for user accessibility across different languages. This document outlines how to implement model translations without packages and explores package-based solutions for more complex needs.

## Approach 1: Manual Model Translations (Without Packages)

This approach involves creating separate tables for translatable content, ensuring full control over the database structure and translation logic.

### Database Structure
- **Base Table**: Stores non-translatable data (e.g., IDs, dates).
- **Translation Table**: Stores translatable fields linked to the base table by ID and locale.

Example for a `Service` model in a healthcare context:
```php
// Migration for services table
Schema::create('services', function (Blueprint $table) {
    $table->id();
    $table->dateTime('created_at')->nullable();
    $table->softDeletes();
    $table->timestamps();
});

// Migration for service_translations table
Schema::create('service_translations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('service_id')->constrained()->cascadeOnDelete();
    $table->string('locale');
    $table->string('name');
    $table->text('description');
    $table->softDeletes();
    $table->timestamps();
});
```

### Model Setup
- **Base Model**: Defines relationships and attribute accessors to fetch translations automatically based on the current locale.
- **Translation Model**: Manages the translated content.

```php
// app/Models/Service.php
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [];

    protected $with = ['defaultTranslation'];

    public function name(): Attribute
    {
        return new Attribute(get: fn() => $this->defaultTranslation->name);
    }

    public function description(): Attribute
    {
        return new Attribute(get: fn() => $this->defaultTranslation->description);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(ServiceTranslation::class);
    }

    public function defaultTranslation(): HasOne
    {
        return $this->translations()->one()->where('locale', app()->getLocale());
    }
}

// app/Models/ServiceTranslation.php
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceTranslation extends Model
{
    use SoftDeletes;

    protected $fillable = ['service_id', 'locale', 'name', 'description'];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
```

### Controller Logic
Handle creation and updates by managing translations for each supported locale:

```php
// app/Http/Controllers/ServiceController.php
public function store(Request $request): RedirectResponse
{
    $rules = [];
    foreach (config('app.available_locales') as $locale) {
        $rules += [
            'name.' . $locale => ['required', 'string'],
            'description.' . $locale => ['required', 'string'],
        ];
    }
    $this->validate($request, $rules);

    $service = Service::create([]);
    foreach (config('app.available_locales') as $locale) {
        $service->translations()->create([
            'locale' => $locale,
            'name' => $request->input('name.' . $locale),
            'description' => $request->input('description.' . $locale),
        ]);
    }
    return redirect()->route('services.index');
}
```

### View Integration
Create forms that allow input for each language:

```php
// resources/views/services/create.blade.php
<form action="{{ route('services.store') }}" method="POST">
    @csrf
    @foreach(config('app.available_locales') as $locale)
        <fieldset class="border-2 w-full p-4 rounded-lg mb-4">
            <legend>Content for {{ strtoupper($locale) }}</legend>
            <div class="mb-4">
                <label for="name[{{$locale}}]">Name</label>
                <input type="text" name="name[{{$locale}}]" id="name[{{$locale}}]" class="bg-gray-100 border-2 w-full p-4 rounded-lg" value="{{ old('name.'.$locale) }}">
                @error('name.'.$locale)
                    <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="description[{{$locale}}]">Description</label>
                <textarea name="description[{{$locale}}]" id="description[{{$locale}}]" cols="30" rows="4" class="bg-gray-100 border-2 w-full p-4 rounded-lg">{{ old('description.'.$locale) }}</textarea>
                @error('description.'.$locale)
                    <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                @enderror
            </div>
        </fieldset>
    @endforeach
    <button type="submit" class="bg-blue-500 text-white px-4 py-3 rounded font-medium w-full">Create Service</button>
</form>
```

## Approach 2: Using Packages for Model Translations

### Spatie Laravel Translatable
- **Purpose**: Simplifies model translations by storing translations in a JSON column.
- **Key Features**:
  - JSON-based storage for translations
  - Easy attribute access with current locale
  - Fallback locale support
- **Implementation**:
  ```bash
  composer require spatie/laravel-translatable
  ```
  Add the `HasTranslations` trait to models:
  ```php
  // app/Models/Service.php
  use Spatie\Translatable\HasTranslations;
  class Service extends Model
  {
      use HasTranslations;
      public $translatable = ['name', 'description'];
  }
  ```
  Store translations:
  ```php
  $service = new Service();
  $service->setTranslation('name', 'en', 'Medical Consultation');
  $service->setTranslation('name', 'it', 'Consultazione Medica');
  $service->save();
  ```
  Retrieve:
  ```php
  echo $service->name; // Returns based on current locale
  ```

### Astrotomic Laravel Translatable
- **Purpose**: Uses a separate translation table per model, similar to the manual approach but with built-in helpers.
- **Key Features**:
  - Dedicated translation tables
  - Automatic relationship management
  - Fallback support
- **Implementation**:
  ```bash
  composer require astrotomic/laravel-translatable
  php artisan vendor:publish --provider="Astrotomic\Translatable\TranslatableServiceProvider"
  php artisan migrate
  ```
  Configure models with `Translatable` contract and trait, defining translatable fields.

## Recommendation for `<nome progetto>`
- **Primary Approach**: Start with **Spatie Laravel Translatable** for its simplicity and efficiency with JSON columns. This is ideal for most healthcare content models where quick setup and maintenance are priorities.
- **Fallback**: For complex models requiring detailed translation tracking or separate table structures (e.g., for audit purposes), consider the manual approach or **Astrotomic Laravel Translatable**.

This strategy ensures flexibility to adapt based on model complexity while maintaining ease of use for developers and translators in a healthcare setting.
# Model Translations in `<nome progetto>`

## Overview
In a healthcare application like `<nome progetto>`, translating model data such as medical content, patient information, or service descriptions is critical for user accessibility across different languages. This document outlines how to implement model translations without packages and explores package-based solutions for more complex needs.

## Approach 1: Manual Model Translations (Without Packages)

This approach involves creating separate tables for translatable content, ensuring full control over the database structure and translation logic.

### Database Structure
- **Base Table**: Stores non-translatable data (e.g., IDs, dates).
- **Translation Table**: Stores translatable fields linked to the base table by ID and locale.

Example for a `Service` model in a healthcare context:
```php
// Migration for services table
Schema::create('services', function (Blueprint $table) {
    $table->id();
    $table->dateTime('created_at')->nullable();
    $table->softDeletes();
    $table->timestamps();
});

// Migration for service_translations table
Schema::create('service_translations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('service_id')->constrained()->cascadeOnDelete();
    $table->string('locale');
    $table->string('name');
    $table->text('description');
    $table->softDeletes();
    $table->timestamps();
});
```

### Model Setup
- **Base Model**: Defines relationships and attribute accessors to fetch translations automatically based on the current locale.
- **Translation Model**: Manages the translated content.

```php
// app/Models/Service.php
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [];

    protected $with = ['defaultTranslation'];

    public function name(): Attribute
    {
        return new Attribute(get: fn() => $this->defaultTranslation->name);
    }

    public function description(): Attribute
    {
        return new Attribute(get: fn() => $this->defaultTranslation->description);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(ServiceTranslation::class);
    }

    public function defaultTranslation(): HasOne
    {
        return $this->translations()->one()->where('locale', app()->getLocale());
    }
}

// app/Models/ServiceTranslation.php
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceTranslation extends Model
{
    use SoftDeletes;

    protected $fillable = ['service_id', 'locale', 'name', 'description'];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
```

### Controller Logic
Handle creation and updates by managing translations for each supported locale:

```php
// app/Http/Controllers/ServiceController.php
public function store(Request $request): RedirectResponse
{
    $rules = [];
    foreach (config('app.available_locales') as $locale) {
        $rules += [
            'name.' . $locale => ['required', 'string'],
            'description.' . $locale => ['required', 'string'],
        ];
    }
    $this->validate($request, $rules);

    $service = Service::create([]);
    foreach (config('app.available_locales') as $locale) {
        $service->translations()->create([
            'locale' => $locale,
            'name' => $request->input('name.' . $locale),
            'description' => $request->input('description.' . $locale),
        ]);
    }
    return redirect()->route('services.index');
}
```

### View Integration
Create forms that allow input for each language:

```php
// resources/views/services/create.blade.php
<form action="{{ route('services.store') }}" method="POST">
    @csrf
    @foreach(config('app.available_locales') as $locale)
        <fieldset class="border-2 w-full p-4 rounded-lg mb-4">
            <legend>Content for {{ strtoupper($locale) }}</legend>
            <div class="mb-4">
                <label for="name[{{$locale}}]">Name</label>
                <input type="text" name="name[{{$locale}}]" id="name[{{$locale}}]" class="bg-gray-100 border-2 w-full p-4 rounded-lg" value="{{ old('name.'.$locale) }}">
                @error('name.'.$locale)
                    <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="description[{{$locale}}]">Description</label>
                <textarea name="description[{{$locale}}]" id="description[{{$locale}}]" cols="30" rows="4" class="bg-gray-100 border-2 w-full p-4 rounded-lg">{{ old('description.'.$locale) }}</textarea>
                @error('description.'.$locale)
                    <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                @enderror
            </div>
        </fieldset>
    @endforeach
    <button type="submit" class="bg-blue-500 text-white px-4 py-3 rounded font-medium w-full">Create Service</button>
</form>
```

## Approach 2: Using Packages for Model Translations

### Spatie Laravel Translatable
- **Purpose**: Simplifies model translations by storing translations in a JSON column.
- **Key Features**:
  - JSON-based storage for translations
  - Easy attribute access with current locale
  - Fallback locale support
- **Implementation**:
  ```bash
  composer require spatie/laravel-translatable
  ```
  Add the `HasTranslations` trait to models:
  ```php
  // app/Models/Service.php
  use Spatie\Translatable\HasTranslations;
  class Service extends Model
  {
      use HasTranslations;
      public $translatable = ['name', 'description'];
  }
  ```
  Store translations:
  ```php
  $service = new Service();
  $service->setTranslation('name', 'en', 'Medical Consultation');
  $service->setTranslation('name', 'it', 'Consultazione Medica');
  $service->save();
  ```
  Retrieve:
  ```php
  echo $service->name; // Returns based on current locale
  ```

### Astrotomic Laravel Translatable
- **Purpose**: Uses a separate translation table per model, similar to the manual approach but with built-in helpers.
- **Key Features**:
  - Dedicated translation tables
  - Automatic relationship management
  - Fallback support
- **Implementation**:
  ```bash
  composer require astrotomic/laravel-translatable
  php artisan vendor:publish --provider="Astrotomic\Translatable\TranslatableServiceProvider"
  php artisan migrate
  ```
  Configure models with `Translatable` contract and trait, defining translatable fields.

## Recommendation for `<nome progetto>`
- **Primary Approach**: Start with **Spatie Laravel Translatable** for its simplicity and efficiency with JSON columns. This is ideal for most healthcare content models where quick setup and maintenance are priorities.
- **Fallback**: For complex models requiring detailed translation tracking or separate table structures (e.g., for audit purposes), consider the manual approach or **Astrotomic Laravel Translatable**.

This strategy ensures flexibility to adapt based on model complexity while maintaining ease of use for developers and translators in a healthcare setting.


---

## Fonte: `docs/navigation-translation-standard.md`

---
qmd: "navigation translation standard"
issues: []
discussions: []
title: "Standard per le traduzioni di navigazione Filament"
type: standard
module: Lang
created: 2026-09-17
updated: 2026-12-09
tags: [traduzioni, filament, navigazione]
related:
  - wiki/reference/raccolta-conoscenza.md#translation-keys-best-practices-beb0767b93
  - ./TRANSLATION_PROCESS.md
---

# Standard per le traduzioni di navigazione Filament

## Regola

In `lang/it/*.php`, la sezione `navigation` contiene valori runtime, non chiavi
di traduzione. `label` e `group` devono essere testi italiani leggibili; `icon`
deve essere un nome Heroicon valido, ad esempio `heroicon-o-cog-6-tooth`.

La stringa `{file}.navigation` può rimanere soltanto in un campo `key` usato
dal catalogo delle traduzioni. Non deve comparire nei valori visualizzati.

## Checklist

- mantenere invariata la struttura delle chiavi;
- tradurre `label`, `group`, `name` e `plural` quando sono mostrati all'utente;
- usare icone semantiche, senza testo o chiavi nel campo `icon`;
- preservare `sort` e gli altri metadati non interessati;
- controllare la sintassi con `php -l` e cercare nuovamente i placeholder;
- un valore che finisce con `.navigation` è un segnaposto generato: si sistema in **tutte** le
  `lang/<locale>/` del modulo, creando il file mancante con le stesse chiavi di `it`
  (esempio e guardia Pest: `Progressioni/docs/adr/0012-navigation-placeholder-translations.md`).

Il modulo Lang è il riferimento comune; i moduli dominio possono aggiungere
terminologia specifica, mentre i temi devono limitarsi a presentare le label.


---

## Fonte: `docs/no-git-lfs.md`

---
tags: [documentation]
created: 2026-09-26
issues: ["quaeris-tv/base_quaeris_fila5#1288"]
discussions: []
title: "Git LFS vietato: linea guida e prototipo .gitattributes"
type: guideline
module: Lang
updated: 2026-12-23
qmd: "git lfs vietato gitattributes prototipo binari blob normali lang puntatori immagini"
---

# Git LFS non si usa in questo progetto

Vale anche per il modulo Lang: i binari (immagini, font, PDF, archivi) sono blob git
normali, il `.gitattributes` del modulo e' la copia del prototipo e non si modifica a mano.

Regola completa, perche', prototipo, verifica e bonifica:
[docs/rules/no-git-lfs-rule.md](../../../../docs/rules/no-git-lfs-rule.md).


---

## Fonte: `docs/obbligatorio-audit-report.md`

---
issues: []
discussions: []
title: "Audit 'Obbligatorio' in Non-Italian Translation Files"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
---
# Audit "Obbligatorio" in Non-Italian Translation Files

**Data**: 2025-08-08 12:29:30
**Data**: 2025-08-08 12:29:30
**Scope**: Identificazione della parola "obbligatorio" e varianti in file di traduzione non italiani

## ✅ Risultato Audit

**Nessuna occorrenza di "obbligatorio" trovata nei file di traduzione non italiani!**

Tutti i file di traduzione sono conformi e non contengono la parola "obbligatorio" in italiano.

## Riepilogo

- **File con problemi**: 0
- **Problemi totali**: 0

## Traduzioni Standard

| Italiano | English | German | Spanish | French |
|----------|---------|--------|---------|--------|
| obbligatorio | required | erforderlich | obligatorio | obligatoire |
| è obbligatorio | is required | ist erforderlich | es obligatorio | est obligatoire |
| campo obbligatorio | required field | Pflichtfeld | campo obligatorio | champ obligatoire |

## Regola Applicata

**La parola "obbligatorio" e sue varianti NON devono apparire in file di traduzione non italiani.**

Ogni occorrenza deve essere tradotta nella lingua appropriata del file.
Ogni occorrenza deve essere tradotta nella lingua appropriata del file.
Ogni occorrenza deve essere tradotta nella lingua appropriata del file.
Ogni occorrenza deve essere tradotta nella lingua appropriata del file.
Ogni occorrenza deve essere tradotta nella lingua appropriata del file.


---

## Fonte: `docs/ottimizzazioni-approfondite-modulo-lang.md`

---
issues: []
discussions: []
title: "Ottimizzazioni Approfondite Modulo Lang - DRY + KISS"
module: "Lang"
type: concept
tags: [filament4, migration]
created: 2026-07-14
updated: 2026-07-14
qmd: "filament4 migration"
related:
  - "./italian-text-refined-audit-report.md"
---
# Ottimizzazioni Approfondite Modulo Lang - DRY + KISS

## Panoramica
Questo documento identifica e propone ottimizzazioni approfondite per il modulo Lang seguendo i principi DRY (Don't Repeat Yourself) e KISS (Keep It Simple, Stupid). Include ottimizzazioni sia per la documentazione che per il codice.

## 🚨 Problemi Critici Identificati

### 1. Cartelle con Naming Inconsistente
**Problema:** Cartelle con maiuscole che violano convenzioni
**Impatto:** MEDIO - Inconsistenza con standard progetto

**Cartelle problematiche:**
- `Console/` (dovrebbe essere `console/`)
- `View/` (dovrebbe essere `view/`)
- `Database/` (dovrebbe essere `database/`)
- `_docs/` (dovrebbe essere `docs/` o eliminata)

**Soluzione DRY + KISS:**
1. **Rinominare** tutte le cartelle in minuscolo
2. **Eliminare** cartella `_docs/` se duplicata
3. **Aggiornare** namespace nei file PHP
4. **Verificare** autoload dopo rinominazione

### 2. File di Configurazione Duplicati
**Problema:** File di configurazione duplicati e obsoleti
**Impatto:** MEDIO - Confusione configurazione e manutenzione

**File duplicati identificati:**
- `.php-cs-fixer.php` vs `.php-cs-fixer.dist.php`
- `phpstan.neon.dist` vs `phpstan-baseline.neon`
- `CHANGELOG.md` vs `CHANGELOG.md`

**Soluzione DRY + KISS:**
1. **Mantenere** solo file attivi e necessari
2. **Eliminare** file obsoleti e duplicati
3. **Standardizzare** naming convenzioni
4. **Documentare** scopo di ogni file di configurazione

### 3. Duplicazione Cartelle Documentazione
**Problema:** Cartelle `docs/` e `_docs/` che creano confusione
**Impatto:** MEDIO - Confusione struttura e possibili conflitti

**Struttura problematica:**
```
Modules/Lang/
├── docs/          # ❌ DUPLICAZIONE
├── _docs/         # ❌ DUPLICAZIONE
└── ...
```

**Soluzione DRY + KISS:**
1. **Analizzare** contenuto di entrambe le cartelle
2. **Consolidare** in una sola cartella `docs/`
3. **Eliminare** duplicazioni di file
4. **Aggiornare** collegamenti e riferimenti

### 4. File di Configurazione Obsoleti
**Problema:** File di configurazione per tool non utilizzati
**Impatto:** BASSO - Confusione ma non impatto funzionale

**File obsoleti identificati:**
- `webpack.mix.js` (Laravel Mix deprecato)
- `vite.config.js` (duplicato)
- `grumphp.yml` (tool non utilizzato)
- `psalm.xml` (tool non utilizzato)

**Soluzione DRY + KISS:**
1. **Eliminare** file per tool non utilizzati
2. **Mantenere** solo configurazioni attive
3. **Documentare** tool utilizzati
4. **Standardizzare** configurazioni

## 📚 Ottimizzazioni Documentazione

### 1. Consolidamento Cartelle Documentazione
**Azione:** Consolidare `docs/` e `_docs/` in una sola cartella
**Priorità:** ALTA
**Impatto:** Eliminazione confusione struttura

**Processo:**
```bash
# 1. Analizzare contenuto cartelle
ls -la docs/
ls -la _docs/

# 2. Spostare file unici da _docs/ a docs/
find _docs/ -type f -exec cp {} docs/ \;

# 3. Eliminare cartella _docs/
rm -rf _docs/

# 4. Verificare non duplicazioni
find docs/ -name "*.md" | sort
```

### 2. Standardizzazione Naming File
**Azione:** Rinominare tutti i file seguendo convenzioni corrette
**Priorità:** ALTA
**Impatto:** Coerenza sistema

**File da rinominare:**
```bash
# Esempi di rinominazione
CHANGELOG.md → CHANGELOG.md (già corretto)
CHANGELOG.md → CHANGELOG.md (eliminare duplicato)
```

### 3. Consolidamento Contenuto
**Azione:** Unire contenuto simile in file singoli
**Priorità:** MEDIA
**Impatto:** Riduzione duplicazioni

**Contenuto da consolidare:**
- **Changelog:** Unire in `CHANGELOG.md`
- **Documentazione tool:** Unire in `tools-configuration.md`
- **Guide sviluppo:** Unire in `development-guide.md`

## 💻 Ottimizzazioni Codice

### 1. Standardizzazione Naming Cartelle
**Problema:** Cartelle con maiuscole
**Soluzione:** Rinominare in minuscolo

**Processo:**
```bash
# Rinominare cartelle
mv Console/ console/
mv View/ view/
mv Database/ database/
```

### 2. Verifica Estensioni Classi
**Problema:** Verificare estensioni corrette
**Soluzione:** Controllare estensioni base

**File da controllare:**
- `app/Models/BaseModel.php` → deve estendere `XotBaseModel`
- `app/Providers/LangServiceProvider.php` → deve estendere `XotBaseServiceProvider`
- `app/Filament/Resources/LangResource.php` → deve estendere `XotBaseResource`

### 3. Consolidamento Configurazioni
**Problema:** File di configurazione duplicati
**Soluzione:** Eliminare duplicazioni

**File da eliminare:**
- `.php-cs-fixer.php` (mantenere solo `.dist`)
- `CHANGELOG.md` (mantenere solo `CHANGELOG.md`)
- `webpack.mix.js` (obsoleto)
- `grumphp.yml` (non utilizzato)
- `psalm.xml` (non utilizzato)

## 🔧 Implementazione Ottimizzazioni

### Fase 1: Consolidamento Documentazione (Priorità ALTA)
```bash
# Consolidare cartelle docs
if [ -d "_docs" ]; then
    find _docs/ -type f -exec cp {} docs/ \;
    rm -rf _docs/
fi

# Eliminare file duplicati
rm -f CHANGELOG.md
```

### Fase 2: Standardizzazione Cartelle (Priorità ALTA)
```bash
# Rinominare cartelle con maiuscole
cd app/
for dir in */; do
    if [[ "$dir" =~ [A-Z] ]]; then
        newname=$(echo "$dir" | tr '[:upper:]' '[:lower:]')
        mv "$dir" "$newname"
    fi
done

# Rinominare cartelle root
cd ..
mv Console/ console/
mv View/ view/
mv Database/ database/
```

### Fase 3: Pulizia File Configurazione (Priorità MEDIA)
```bash
# Eliminare file obsoleti
rm -f .php-cs-fixer.php
rm -f webpack.mix.js
rm -f grumphp.yml
rm -f psalm.xml

# Standardizzare naming
mv phpstan.neon.dist phpstan.neon
```

### Fase 4: Verifica Codice (Priorità MEDIA)
```bash
# Verificare estensioni corrette
grep -r "extends.*ServiceProvider" app/Providers/
grep -r "extends.*Model" app/Models/
grep -r "extends.*Resource" app/Filament/Resources/

# Verificare autoload
composer dump-autoload
```

### Fase 5: Testing e Validazione (Priorità BASSA)
```bash
# Eseguire test
php artisan test --testsuite=Lang

# Verificare PHPStan
./vendor/bin/phpstan analyse app/ --level=9
```

## 📊 Metriche di Successo

### Prima dell'Ottimizzazione
- **Cartelle duplicate:** 1 (docs/ vs _docs/)
- **Naming inconsistente:** 60% delle cartelle
- **File config duplicati:** 5+ file
- **File obsoleti:** 8+ file
- **Manutenibilità:** MEDIA

### Dopo l'Ottimizzazione
- **Cartelle duplicate:** 0
- **Naming consistente:** 100% delle cartelle
- **File config duplicati:** 0
- **File obsoleti:** 0
- **Manutenibilità:** ALTA

## 🎯 Benefici Attesi

### 1. Struttura Codice
- **Eliminazione** confusione struttura cartelle
- **Standardizzazione** naming convenzioni
- **Consolidamento** cartelle duplicate
- **Miglioramento** navigabilità codice

### 2. Configurazione
- **Eliminazione** file obsoleti e duplicati
- **Standardizzazione** naming file configurazione
- **Documentazione** scopo di ogni file
- **Facilitazione** manutenzione

### 3. Documentazione
- **Consolidamento** in struttura unica
- **Eliminazione** duplicazioni contenuto
- **Standardizzazione** formato e struttura
- **Integrazione** con sistema centralizzato

## 📋 Checklist Implementazione

### Struttura Cartelle
- [ ] Consolidare cartelle `docs/` e `_docs/`
- [ ] Rinominare cartelle con maiuscole in minuscolo
- [ ] Verificare autoload dopo rinominazione
- [ ] Aggiornare namespace se necessario

### Configurazione
- [ ] Eliminare file obsoleti e duplicati
- [ ] Standardizzare naming file configurazione
- [ ] Documentare scopo di ogni file
- [ ] Verificare compatibilità

### Documentazione
- [ ] Consolidare contenuto simile
- [ ] Rinominare file con convenzioni corrette
- [ ] Creare struttura logica
- [ ] Fare riferimento al sistema centralizzato

### Codice
- [ ] Verificare estensioni corrette Service Providers
- [ ] Standardizzare estensioni Models
- [ ] Consolidare componenti duplicati
- [ ] Eseguire PHPStan livello 9

### Testing
- [ ] Testare funzionalità dopo ottimizzazioni
- [ ] Verificare non regressioni
- [ ] Aggiornare test se necessario
- [ ] Documentare cambiamenti

## 🔗 Collegamenti Sistema

- [**Documentazione Core Sistema**](../../../docs/core/)
- [**PHPStan Guide**](../../../docs/core/phpstan-guide.md)
- [**Filament Best Practices**](../../../docs/core/filament-best-practices.md)
- [**Convenzioni Sistema**](../../../docs/core/conventions.md)
- [**Template Moduli**](../../../docs/templates/)
- [**Documentazione Core Sistema**](../../docs/core/)
- [**PHPStan Guide**](../../docs/core/phpstan-guide.md)
- [**Filament Best Practices**](../../docs/core/filament-best-practices.md)
- [**Convenzioni Sistema**](../../docs/core/conventions.md)
- [**Template Moduli**](../../docs/templates/)

---

**Priorità:** MEDIA (modulo utility del sistema)
**Impatto:** Team Lang e sviluppatori correlati
**Stato:** In attesa implementazione
**Responsabile:** Team Lang
**Data:** 2025-01-XX
**Data:** 2025-01-XX
**Data:** 2025-01-XX
**Data:** 2025-01-XX
**Data:** 2025-01-XX


---

## Fonte: `docs/outputs/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

# LLM Wiki Outputs

Persistent answers, research reports, and generated summaries derived from this package wiki belong here.

Outputs should cite the wiki or raw files they used, so later agents can audit the reasoning.


---

## Fonte: `docs/packages/performance.md`

---
issues: []
discussions: []
title: "Performance"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Performance

## Pacchetti Utilizzati

### Cache
- [spatie/laravel-translation-loader](https://github.com/spatie/laravel-translation-loader)
  - Cache traduzioni
  - Ottimizzazione query
  - Gestione memoria

### Response Cache
- [spatie/laravel-responsecache](https://github.com/spatie/laravel-responsecache)
  - Cache risposte per lingua
  - Gestione cache utente
  - Invalido cache automatico

## Implementazione

### Cache Traduzioni
```php
use Spatie\TranslationLoader\TranslationLoaderManager;

class TranslationServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('translation.loader', function ($app) {
            return new TranslationLoaderManager($app['files'], $app['path.lang']);
        });
    }
}
```

### Response Cache
```php
use Spatie\ResponseCache\Middlewares\CacheResponse;

Route::middleware([
    'localeSessionRedirect',
    'localizationRedirect',
    CacheResponse::class
])->group(function () {
    Route::get('/', 'HomeController@index');
});
```

## Best Practices

### Cache
1. Implementare strategie appropriate
2. Gestire invalidazione cache
3. Monitorare hit/miss ratio

### Query
1. Ottimizzare query traduzioni
2. Utilizzare eager loading
3. Implementare indici

## Performance

### Ottimizzazioni
- Implementare CDN per assets
- Utilizzare HTTP/2
- Minificare assets
- Implementare compressione

### Monitoring
- Monitorare utilizzo memoria
- Tracciare query lente
- Analizzare performance cache

## Tools

### Sviluppo
- Laravel Debugbar
- Laravel Telescope
- Blackfire

### Testing
- Test performance query
- Test cache hit/miss
- Test memoria

## Collegamenti

- [Torna a packages.md](domain-04.md)
- [Localizzazione](domain-19.md#localization-93a84db23a)
- [Traduzioni](domain-04.md)
### Versione HEAD

## Collegamenti tra versioni di performance.md
* [performance.md](laravel/vendor/spatie/laravel-data/docs/advanced-usage/performance.md)
* [performance.md](../../../xot/docs/features/performance.md)
* [performance.md](../../../xot/docs/packages/performance.md)
* [performance.md](../../../xot/docs/roadmap/architecture/performance.md)
* [performance.md](../../../ui/docs/standards/performance.md)
* [performance.md](../../../lang/docs/packages/performance.md)
* [performance.md](../../../job/docs/packages/performance.md)
* [performance.md](../../../cms/docs/frontoffice/performance.md)

* [performance.md](domain-04.md)
* [performance.md](../../../Job/docs/wiki/reference/raccolta-interfaccia.md#performance-4bbada0061)
* [performance.md](../../../Cms/docs/frontoffice/performance.md)
* [performance.md](../../../Xot/docs/features/performance.md)
* [performance.md](../../../Xot/docs/packages/performance.md)
* [performance.md](../../../Xot/docs/roadmap/architecture/performance.md)
* [performance.md](../../../UI/docs/wiki/reference/raccolta-interfaccia-parte-e.md#performance-bd547b8812)
* [performance.md](../../../Lang/docs/packages/performance.md)
* [performance.md](../../../Job/docs/wiki/reference/raccolta-interfaccia.md#performance-4bbada0061)
* [performance.md](../../../Cms/docs/frontoffice/performance.md)

### Versione Incoming

---


---

## Fonte: `docs/packages/translations.md`

---
issues: []
discussions: []
title: "Traduzioni"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Traduzioni

## Pacchetti Utilizzati

### Core
- [spatie/laravel-translatable](https://github.com/spatie/laravel-translatable)
  - Gestione modelli tradotti
  - Supporto multilingua
  - Query builder

## Implementazione

### Modello Tradotto
```php
use Spatie\Translatable\HasTranslations;

class Post extends Model
{
    use HasTranslations;

    public $translatable = ['title', 'content'];

    public function toArray()
    {
        $attributes = parent::toArray();

        foreach ($this->getTranslatableAttributes() as $field) {
            $attributes[$field] = $this->getTranslation($field, app()->getLocale());
        }

        return $attributes;
    }
}
```

### Utilizzo
```php
$post = Post::create([
    'title' => [
        'en' => 'Hello World',
        'it' => 'Ciao Mondo'
    ],
    'content' => [
        'en' => 'This is a post',
        'it' => 'Questo è un post'
    ]
]);

echo $post->getTranslation('title', 'it'); // Ciao Mondo
```

## Best Practices

### Database
1. Utilizzare JSON per campi tradotti
2. Implementare indici appropriati
3. Gestire fallback language

### Cache
1. Implementare cache traduzioni
2. Gestire invalidazione cache
3. Ottimizzare query

## Performance

### Ottimizzazioni
- Utilizzare eager loading
- Implementare cache query
- Ottimizzare indici

### Monitoring
- Tracciare query lente
- Monitorare utilizzo memoria
- Analizzare performance

## Tools

### Sviluppo
- Laravel Debugbar
- Laravel Telescope
- Query Monitor

### Testing
- Test traduzioni mancanti
- Test fallback language
- Test performance

## Collegamenti

- [Torna a packages.md](domain-04.md)
- [Localizzazione](domain-19.md#localization-93a84db23a)
- [Performance](domain-04.md)
### Versione HEAD

## Collegamenti tra versioni di translations.md
* [translations.md](../../../chart/docs/translations.md)
* [translations.md](../../../reporting/docs/translations.md)
* [translations.md](../../../gdpr/docs/translations.md)
* [translations.md](../../../notify/docs/translations.md)
* [translations.md](../../../xot/docs/roadmap/lang/translations.md)
* [translations.md](../../../xot/docs/translations.md)
* [translations.md](../../../dental/docs/translations.md)
* [translations.md](../../../user/docs/translations.md)
* [translations.md](../../../ui/docs/translations.md)
* [translations.md](../../../lang/docs/packages/translations.md)
* [translations.md](../../../lang/docs/translations.md)
* [translations.md](../../../job/docs/translations.md)
* [translations.md](../../../media/docs/translations.md)
* [translations.md](../../../tenant/docs/translations.md)
* [translations.md](../../../activity/docs/translations.md)

* [translations.md](../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translations-103e91a802)
* [translations.md](../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#translations-103e91a802)
* [translations.md](../../../xot/docs/roadmap/lang/translations.md)
* [translations.md](../../../xot/docs/translations.md)
* [translations.md](../../../dental/docs/translations.md)
* [translations.md](../../../User/docs/wiki/reference/raccolta-funzionalita.md#translations-103e91a802)
* [translations.md](../../../UI/docs/translations.md)
* [translations.md](domain-04.md)
* [translations.md](domain-06.md)
* [translations.md](../../../Job/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translations-103e91a802)
* [translations.md](../../../Media/docs/translations.md)
* [translations.md](../../../Tenant/docs/translations.md)
* [translations.md](../../../Activity/docs/translations.md)
* [translations.md](../../../patient/docs/translations.md)
* [translations.md](../../../cms/docs/translations.md)
* [translations.md](../../../Chart/docs/translations.md)
* [translations.md](../../../Reporting/docs/translations.md)
* [translations.md](../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translations-103e91a802)
* [translations.md](../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#translations-103e91a802)
* [translations.md](../../../Xot/docs/roadmap/lang/translations.md)
* [translations.md](../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#translations-103e91a802)
* [translations.md](../../../Dental/docs/translations.md)
* [translations.md](../../../User/docs/wiki/reference/raccolta-funzionalita.md#translations-103e91a802)
* [translations.md](../../../UI/docs/translations.md)
* [translations.md](../../../Lang/docs/packages/translations.md)
* [translations.md](../../../Lang/docs/translations.md)
* [translations.md](../../../Job/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translations-103e91a802)
* [translations.md](../../../Media/docs/translations.md)
* [translations.md](../../../Tenant/docs/translations.md)
* [translations.md](../../../Activity/docs/translations.md)
* [translations.md](../../../Patient/docs/translations.md)
* [translations.md](../../../Cms/docs/translations.md)

### Versione Incoming

---


---

## Fonte: `docs/packages.md`

---
issues: []
discussions: []
title: "Pacchetti del Modulo Lang"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Pacchetti del Modulo Lang

## Pacchetti Utilizzati

### Core
- [laraxot/module_xot_fila3](../Xot/docs/packages.md) - Modulo base per funzionalità comuni
- [laraxot/module_ui](../UI/docs/packages.md) - Componenti UI e temi
- [laraxot/module_tenant_fila3](../Tenant/docs/packages.md) - Gestione multi-tenant
- [laraxot/module_xot_fila5](../Xot/docs/packages.md) - Modulo base per funzionalità comuni
- [laraxot/module_ui](../UI/docs/packages.md) - Componenti UI e temi
- [laraxot/module_tenant_fila3](../Tenant/docs/packages.md) - Gestione multi-tenant
- [laraxot/module_xot_fila5](../Xot/docs/packages.md) - Modulo base per funzionalità comuni
- [laraxot/module_ui](../UI/docs/packages.md) - Componenti UI e temi
- [laraxot/module_tenant_fila5](../Tenant/docs/packages.md) - Gestione multi-tenant

### Localizzazione
- [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
  - Gestione lingue e traduzioni
  - Routing multilingua
  - Middleware per lingua
- [lara-zeus/spatie-translatable](../packages/lara-zeus/spatie-translatable/docs/introduction.md)
  - Supporto Filament per campi translatable
  - Pacchetto locale gestito via `path` repository

### Slug
- [spatie/laravel-sluggable](https://github.com/spatie/laravel-sluggable)
  - Generazione slug automatica
  - Gestione URL friendly
  - Supporto multilingua

## Pacchetti di Riferimento

### Localizzazione
- [laravel-lang/lang](https://github.com/Laravel-Lang/lang) - Traduzioni ufficiali Laravel
- [caouecs/laravel-lang](https://github.com/caouecs/Laravel-lang) - Traduzioni community
- [spatie/laravel-translatable](https://github.com/spatie/laravel-translatable) - Gestione modelli tradotti

### SEO
- [spatie/laravel-translatable](https://github.com/spatie/laravel-translatable) - SEO multilingua
- [spatie/laravel-sitemap](https://github.com/spatie/laravel-sitemap) - Sitemap multilingua

## Pacchetti Potenziali

### Traduzioni
- [spatie/laravel-translation-loader](https://github.com/spatie/laravel-translation-loader) - Caricamento traduzioni da DB
- [barryvdh/laravel-translation-manager](https://github.com/barryvdh/laravel-translation-manager) - Gestione interfaccia traduzioni

### Cache
- [spatie/laravel-translation-loader](https://github.com/spatie/laravel-translation-loader) - Cache traduzioni
- [spatie/laravel-responsecache](https://github.com/spatie/laravel-responsecache) - Cache risposte per lingua

## Pacchetti da Non Utilizzare

### Localizzazione
- [jenssegers/laravel-date](https://github.com/jenssegers/laravel-date) - Obsoleto, usare Carbon
- [laravel/framework](https://github.com/laravel/framework) (solo per traduzioni) - Usare pacchetti dedicati

### Slug
- [cviebrock/eloquent-sluggable](https://github.com/cviebrock/eloquent-sluggable) - Meno mantenuto di Spatie

## Documentazione Collegata

- [Localizzazione](domain-19.md#localization-93a84db23a)
- [Traduzioni](domain-04.md)
- [SEO](domain-19.md#seo-8761a3ae58)
- [Performance](domain-04.md)
- [Composer merge plugin](domain-24.md#composer-merge-plugin-47f88d56b1)
### Versione HEAD

## Collegamenti tra versioni di packages.md
* [packages.md](../../../Gdpr/docs/packages.md)
* [packages.md](../../../Notify/docs/packages.md)
* [packages.md](../../../Xot/docs/packages.md)
* [packages.md](../../../User/docs/packages.md)
* [packages.md](../../../UI/docs/packages.md)
* [packages.md](../../../Lang/docs/packages.md)
* [packages.md](../../../Job/docs/packages.md)
* [packages.md](../../../Media/docs/packages.md)
* [packages.md](../../../Tenant/docs/packages.md)

### Versione Incoming

---
---
---
---
---


---

## Fonte: `docs/performance/bottlenecks.md`

---
issues: []
discussions: []
title: "Lang Module Performance Bottlenecks"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Lang Module Performance Bottlenecks

## Translation Management

### 1. AutoLabelAction
File: `app/Actions/Filament/AutoLabelAction.php`

**Bottlenecks:**
- Generazione ripetitiva di chiavi di traduzione
- Lookup inefficiente nei file di traduzione
- Cache non utilizzato per chiavi frequenti

**Soluzioni:**
```php
// 1. Cache per chiavi frequenti
public function execute($object_class) {
    $cacheKey = "translation_key_".md5($object_class);
    return Cache::tags(['translations'])
        ->remember($cacheKey, now()->addDay(),
            fn() => $this->generateTransKey($object_class)
        );
}

// 2. Ottimizzare lookup
protected function findTranslation($key) {
    return LazyCollection::make(function() {
        yield from $this->getTranslationFiles();
    })->first(fn($file) =>
        isset($file[$key])
    );
}
```

### 2. Translation Loading
File: `app/Services/TranslationLoaderService.php`

**Bottlenecks:**
- Caricamento di tutte le traduzioni in memoria
- File scanning inefficiente
- Nessuna cache per file di traduzione

**Soluzioni:**
```php
// 1. Lazy loading traduzioni
public function loadTranslations($locale) {
    return new LazyCollection(function() use ($locale) {
        yield from $this->scanTranslationFiles($locale);
    });
}

// 2. Cache file traduzioni
protected function getTranslationFile($locale, $group) {
    $cacheKey = "trans_{$locale}_{$group}";
    return Cache::remember($cacheKey, now()->addHour(),
        fn() => $this->loadTranslationFile($locale, $group)
    );
}
```

## Filament Integration

### 1. Label Generation
File: `app/Services/FilamentLabelService.php`

**Bottlenecks:**
- Generazione label per ogni campo
- Lookup ripetitivo nelle traduzioni
- Nessuna cache per label comuni

**Soluzioni:**
```php
// 1. Cache per label comuni
public function generateLabel($field, $resource) {
    $cacheKey = "label_{$resource}_{$field}";
    return Cache::tags(['filament_labels'])
        ->remember($cacheKey, now()->addHour(),
            fn() => $this->buildLabel($field, $resource)
        );
}

// 2. Batch label generation
public function generateLabels($fields, $resource) {
    return collect($fields)
        ->mapWithKeys(fn($field) => [
            $field => $this->generateLabel($field, $resource)
        ])
        ->filter();
}
```

## Translation File Management

### 1. File Operations
File: `app/Services/TranslationFileService.php`

**Bottlenecks:**
- I/O sincrono per operazioni file
- Parsing inefficiente dei file
- Nessun controllo concorrenza

**Soluzioni:**
```php
// 1. Operazioni file ottimizzate
public function writeTranslations($locale, $group, $translations) {
    return DB::transaction(function() use ($locale, $group, $translations) {
        $this->acquireLock("trans_{$locale}_{$group}");
        $this->writeTranslationFile($locale, $group, $translations);
        $this->releaseLock("trans_{$locale}_{$group}");
    });
}

// 2. Parsing efficiente
protected function parseTranslationFile($content) {
    return Cache::remember(
        "parse_".md5($content),
        now()->addMinutes(30),
        fn() => $this->doParseFile($content)
    );
}
```

## Memory Management

### 1. Translation Registry
File: `app/Services/TranslationRegistryService.php`

**Bottlenecks:**
- Memoria eccessiva per registry completo
- Caricamento non necessario di traduzioni
- Gestione inefficiente delle varianti

**Soluzioni:**
```php
// 1. Registry ottimizzato
public function registerTranslations() {
    return LazyCollection::make(function() {
        yield from $this->getTranslationPaths();
    })->each(fn($path) =>
        $this->registerPath($path)
    );
}

// 2. Gestione memoria efficiente
protected function loadTranslations($path) {
    return new LazyCollection(function() use ($path) {
        $handle = fopen($path, 'r');
        while (($line = fgets($handle)) !== false) {
            yield $this->parseLine($line);
        }
        fclose($handle);
    });
}
```

## Monitoring Recommendations

### 1. Performance Metrics
Monitorare:
- Tempo di generazione label
- Cache hit ratio
- Memoria utilizzata
- I/O file

### 2. Alerting
Alert per:
- Cache miss eccessivi
- Memoria alta
- File lock timeout
- Errori parsing

### 3. Logging
Implementare:
- Translation access logging
- Performance profiling
- Error tracking
- Cache statistics

## Immediate Actions

1. **Implementare Caching:**
   ```php
   // Cache strategico
   public function getTranslation($key, $locale) {
       return Cache::tags(['translations'])
           ->remember("{$locale}.{$key}",
               now()->addDay(),
               fn() => $this->lookupTranslation($key, $locale)
           );
   }
   ```

2. **Ottimizzare File Operations:**
   ```php
   // File operations ottimizzate
   public function updateTranslations($translations) {
       return collect($translations)
           ->chunk(100)
           ->each(fn($chunk) =>
               $this->writeTranslationChunk($chunk)
           );
   }
   ```

3. **Gestione Memoria:**
   ```php
   // Gestione efficiente memoria
   public function processTranslations() {
       return LazyCollection::make(function () {
           yield from $this->getTranslationIterator();
       })->remember()
         ->chunk(1000);
   }
   ```
### Versione HEAD

## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../user/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../ui/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../lang/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../job/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../media/docs/performance/bottlenecks.md)

* [bottlenecks.md](../../../Gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../User/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../ui/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](domain-04.md)
* [bottlenecks.md](../../../Job/docs/wiki/reference/raccolta-interfaccia.md#bottlenecks-47e430327f)
* [bottlenecks.md](../../../Media/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../patient/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../Gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../../Xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../Xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../User/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../UI/docs/wiki/reference/raccolta-storie-e-requisiti-parte-d.md#bottlenecks-0674073caf)
* [bottlenecks.md](../../../Lang/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../Job/docs/wiki/reference/raccolta-interfaccia.md#bottlenecks-47e430327f)
* [bottlenecks.md](../../../Media/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../Patient/docs/roadmap/bottlenecks.md)

### Versione Incoming

---


---

## Fonte: `docs/performance-optimization.md`

---
qmd: "PERFORMANCE OPTIMIZATION"
issues: []
discussions: []
title: "Performance Optimization: Module Lang"
type: documentation
created: 2026-05-11
updated: 2026-12-24
tags: [performance, optimization, tokens, context]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
---

# Performance Optimization: Module **Lang**

## Ottimizzazioni Applicate

### 1. On-Demand Loading (principale)

**Prima**: Bootstrap caricava tutte le rules (50K+ token)
**Dopo**: Carico solo what's needed (~2K startup)

\`\`\`diff
- 150+ rules embeddate in AGENTS.md
+ 0 rules embeddate: tutte on-demand
\`\`\`

### 2. Cache Esterna al Repo

\`\`\`diff
- .cache/ (8KB nel repo)
+ ~/.cache/qmd-cache/ (fuori da git)
\`\`\`

**Risultato**:
- Clone più veloce (nessuna cache da scaricare)
- Git history pulito
- Nessun rischio di commit cache

### 3. Node Modules Puliti

\`\`\`diff
- bashscripts/ai/.agents/node_modules/ (58MB)
+ laravel/node_modules/ (singola installazione)
\`\`\`

### 4. Wiki Indici Locali

Ogni modulo ha i propri `rules/skills/commands/memories/index.md`:
- Ricerca più rapida (scope limitato)
- Context rilevante per il modulo
- Non mischia contenuti eterogenei

## Metriche Attuali

| Metric | Before | After |
|--------|--------|-------|
| **Token startup** | ~50,000 | ~2,000 |
| **Context usage** | 90% | 60-70% |
| **Ricerca regole** | 500ms (grep) | 30ms (qmd) |
| **Repo size** | +58MB | -58MB |
| **Cache in git** | 8KB tracked | 0KB |

## Best Practice per Sviluppatori

### Caricamento Efficiente

\`\`\`python
# ❌ MAI fare così
Read all_rules = Read docs/wiki/rules/*.md  # TOO MANY TOKENS

# ✅ SEMPRE fare così
trigger = detect_task_trigger()
if trigger in trigger_map:
    Read specific_rule = Read docs/wiki/rules/$trigger.md
\`\`\`

### Query QMD Efficienti

\`\`\`bash
# ❌ Troppo generico: risultati enormi
qmd search "form"

# ✅ Specifico: risultati precisi
qmd search "filament form schema conventions"
\`\`\`

### Limitare lo Scope

\`\`\`bash
# Cerca solo nel modulo corrente
qmd search "validation" -c lang

# Cerca globalmente (solo se necessario)
qmd search "global validation rules"
\`\`\`

## Prossimi Miglioramenti (TODO)

1. **Auto-index rebuild**: Dopo 500 file changes, `qmd index rebuild`
2. **Hooks pre-task**: Auto-memory sync
3. **Context-mode batch**: Convertire script in batch exec
4. **Permissions allowlist**: .claude/settings.json

## Monitoring

Controlla performance attuali:

\`\`\`bash
# Dimensione cache
du -sh ~/.cache/qmd-cache/

# Token usage (se disponibile)
context-mode ctx-stats
\`\`\`

## Riferimenti

- [Global Performance Guide](../../docs/wiki/concepts/performance-optimization.md)
- [On-Demand Pattern](architecture-01.md)
- [QMD Setup](operations-01.md)

---
*Status: Ottimizzato | Token risparmiati: ~48K per session*


---

## Fonte: `docs/philosophy.md`

---
tags: [documentation]
created: 2026-09-26
qmd: "PHILOSOPHY"
issues: []
discussions: []
title: "Lang Module Philosophy"
module: "Lang"
type: "philosophy"
version: "1.0"
updated: 2026-12-24
status: "stable"
---

# Lang Module: A Philosophy of Localization

> **The Essence**: Italiano in UI, English in code. Structured keys, zero hardcoded labels in Filament, unified translations across 20 modular subsystems.

---

## RELIGIONE (i18n Dogmas)

The Lang module enshrines five immutable principles:

### 1. The PHP File Hierarchy is Sacred

Translations live in **native PHP arrays**, not databases, not JSON. Why?

- **Immutability by revision control**: Changes to translations are Git-tracked, audited, versioned.
- **Structure scales**: Nested keys allow context: `patient.profile.name.label` is unambiguous across modules.
- **Performance**: No database round-trips. Artisan can validate file syntax before deploy.
- **Simplicity**: A translator receives `/lang/en/patient.php`, edits values, returns it. No UI needed.

**Dogma**: Each module owns its `/lang/{locale}/` directory. Central sync ensures no island translations.

### 2. Three Sacred Languages

- **it**: Italian. The default, the homeland, the lingua franca of the UI.
- **en**: English. The lingua of code comments, error logs, developer docs, fallback.
- **de**: German. The proof that the system scales beyond 2 languages.

Exactly three. No more. No less. Locales are not a kitchen sink.

### 3. Fallback Chain is Law

```
User requests 'de' → German file found? YES → return German
User requests 'de' → German file found? NO → fallback to 'en' → English file found? YES → return English
User requests 'de' → German file found? NO → English file found? NO → return KEY (last resort)
```

**Dogma**: Never return untranslated keys to users in production. Either translate completely or fallback gracefully.

### 4. Filament Labels Resolve Automatically

The **LangServiceProvider** intercepts component `make('field_name')` and resolves:

```
TextInput::make('email')
  → looks for: it/user::field.email.label
  → looks for: it/user::field.email (shorthand fallback)
  → looks for: it/field.email.label (global)
  → returns: TextInput with label auto-set
```

No `->label('Email')` cluttering component definitions. **Write once, translate once.**

### 5. Missing Keys Are Recorded, Not Ignored

When a key is requested but not found, the **TranslatorAdapter** catches it, logs it to the database via **RecordMissingTranslationAction**, and proceeds with fallback. This creates a living audit trail of what remains untranslated.

---

## FILOSOFIA (Why Lang Exists)

### The Problem Lang Solves

In a 20-module Laravel platform:

- **FixCity**: admin, geo, survey, communication, analytics, reports, settings: each with their own UI.
- **Without Lang**: Each module hardcodes labels in Blade/Filament. Translators receive Blade files. Nightmarish.
- **With Lang**: Each module contributes `/lang/it/module.php`. Translators work with PHP arrays. Sync ensures consistency.

### Why Not Native Laravel Localization?

Laravel's default localization (`resources/lang/`) is:

- **Centralized to the core app**, not module-aware.
- **Weak on structure**: `trans('messages.welcome')` doesn't scale to 500+ keys per module.
- **Silent on fallback**: Returns the key if missing, cluttering UI.
- **Not Filament-integrated**: Filament components require explicit labels.

**Lang improves by**:

1. **Module ownership**: Each module manages its translations. No central bottleneck.
2. **Hierarchical keys**: `patient.profile.name.label` is self-documenting.
3. **Audited missing keys**: Missing translations are tracked and reported.
4. **Filament hooks**: Labels auto-resolve from files, not hardcoded.
5. **File sync**: Keeps all languages in sync structurally, even if translation lags.

### The Architecture Insight

Lang is a **facade over Laravel's translator**, not a replacement. It:

- Extends `Illuminate\Translation\Translator` via **TranslatorAdapter**.
- Respects Laravel's fallback chain but adds **database audit trail**.
- Works alongside **Spatie Translatable** for model-level multi-language attributes.

Two layers:

| Layer | Tool | Use Case |
|-------|------|----------|
| **UI/System Strings** | Lang (PHP files) | "Save", "Delete", validation messages, page titles |
| **Model Attributes** | Spatie Translatable + HasTranslations | Survey title (translatable in DB), product description, patient notes |

---

## POLITICA (Supported Languages & RTL Handling)

### Configured Locales

```php
'available_locales' => ['it', 'en', 'de'],
'default_locale' => 'it',
'fallback_locale' => 'en',
```

### Language Metadata

| Locale | Name | Native | Direction | Status |
|--------|------|--------|-----------|--------|
| `it` | Italiano | Italiano | LTR | Default, complete |
| `en` | English | English | LTR | Fallback, complete |
| `de` | Deutsch | Deutsch | LTR | Complete |

### RTL Support (Future)

The architecture **prepares for RTL** (e.g., Arabic, Hebrew):

- **No hardcoded `dir="ltr"`** in UI. Direction resolves from config.
- **Flag component** (`app/View/Components/Flag.php`) is locale-aware.
- **Config structure** allows per-locale metadata (not yet enabled).

**Current state**: LTR only. RTL requires:

1. Additional locales in config: `ar`, `he`.
2. Direction metadata per locale.
3. CSS alignment flips (Tailwind handles this).
4. Testing with native speakers.

---

## SCOPO (Purpose in FixCity)

The Lang module exists to serve a **20+ module healthcare platform** where:

- **Users in Italy, Germany, Austria** expect Italian, English, German UI.
- **Admin screens** (Filament) need consistent, professional labeling across all modules.
- **API responses** return localized validation messages, notifications, errors.
- **Reports, surveys, patient communications** are fully translatable.
- **Changelog, audit logs** stay in English for developer access.

**Specific FixCity responsibilities**:

1. **Quaeris integration**: Survey titles, chart labels, question translations.
2. **CMS integration**: Page content, menu titles, rich text descriptions.
3. **Email/Notification templates**: Multi-language messages, dynamic placeholders.
4. **Form validation**: 50+ validation rules, each translated to 3 languages.
5. **Admin UI**: 200+ Filament fields auto-labeled from translation files.

---

## ZEN (The Essence)

```
Italiano in UI. English in code.
```

This is the whole philosophy compressed:

- **End-user sees Italian**. Everything in the UI is Italian-first.
- **Developers write English**. Comments, variable names, docstrings, keys are in English.
- **Translators work once per release**. They receive PHP files, edit values, submit.
- **Scale is automatic**. Add a field, add a key, run sync, field is available in all 3 languages.

The system trusts that:

1. **Structure beats configuration**. A well-named key (`patient.profile.email.label`) is clearer than a dropdown menu.
2. **Files beat databases**. Translations are code, not user data. Git tracks them.
3. **Consistency beats flexibility**. All modules follow the same naming convention. Developers know where to look.

---

## LIBRERIE DA INSTALLARE (Dependencies)

### Required

1. **spatie/laravel-translatable** (v6.8+)
   - Model-level multi-language attribute storage.
   - Used by `HasStrictTranslations` trait.
   - Stores JSON in database columns: `title` becomes `{"it": "...", "en": "..."}`.

2. **spatie/laravel-queueable-action** (v3.0+)
   - Queues long-running translation operations.
   - Used by `SyncTranslationsAction`, `PublishTranslationAction`.
   - Decouples translation sync from HTTP request cycle.

### Optional (Future)

1. **google/cloud-translate** (v1.15+)
   - Auto-translation via Google Translate API.
   - Config flag: `auto_translate.enabled = false` (not yet enabled).
   - When enabled: `SyncTranslationsAction` auto-fills missing target languages.

2. **locale/helper** (custom)
   - Language detection from Accept-Language header, User-Agent, geolocation.
   - **Not yet bundled**. Future middleware: `SetLocaleFromRequest`.

3. **phpstan/phpstan** (v1.10+, dev-only)
   - Validates type coverage on Translation model.
   - Config: `paramTypeCoverage` level 100% for Lang module (current: 85%).

### Bundled (in packages/ folder)

1. **lara-zeus/spatie-translatable**
   - Filament integration for Spatie Translatable.
   - Provides form component: `TranslationEditor`.
   - Lives in `Modules/Lang/packages/lara-zeus/spatie-translatable/`.

---

## FUTURE IMPLEMENTAZIONI (Planned Features)

Based on config structure, these are roadmapped:

### 1. Auto-Translation Service

```php
'auto_translate' => [
    'enabled' => false,
    'provider' => 'google',
    'api_key' => null,
    'fallback_chain' => [
        'it' => ['en', 'de'],
        'de' => ['en', 'it'],
        'en' => ['it', 'de'],
    ],
    'quality_check' => true,
],
```

When enabled:

- New keys in Italian auto-translate to EN/DE via Google Translate API.
- Quality check runs: word count must stay within ±30% of source.
- Flagged for human review if quality suspect.

**Timeline**: Q4 2026 (pending API budget approval).

### 2. Advanced Missing Key Detection

Current: Keys are logged when requested but not found.

Planned:

- Artisan command: `php artisan lang:audit --module=Quaeris --threshold=90`
- Report: "Module Quaeris has 87% translation coverage. Missing: 15 keys in German."
- Dashboard widget in Filament showing coverage per module per language.

**Timeline**: Q3 2026.

### 3. Translation Memory / Glossary

Store a glossary of recurring terms (`patient_id`, `appointment`, `status`):

```php
$glossary = [
    'patient_id' => [
        'it' => 'ID Paziente',
        'en' => 'Patient ID',
        'de' => 'Patienten-ID',
    ],
];
```

Translator consults glossary before translating new strings. Ensures `patient_id` is always translated the same way, never as `paziente_numero` or `patient_numero`.

**Timeline**: Q2 2027.

### 4. RTL Support (Arabic, Hebrew, Farsi)

- Add locales `ar`, `he`, `fa` to config.
- Metadata: `'direction' => 'rtl'`.
- UI flips via Tailwind's `dir="rtl"` attribute.
- Validation messages adapt (e.g., date format).

**Timeline**: 2027 (pending business requirement).

### 5. Multi-Workspace Translations

Per-workspace language overrides:

```php
Workspace::find(1)->setSetting('language', 'de');
// This workspace sees all translations in German, ignoring user locale.
```

**Timeline**: Pending organization/multi-tenancy feature (roadmap TBD).

---

## COMPETITORS & INSPIRATIONS

### Spatie Translatable

**What it does**: Model-level multi-language attributes stored as JSON columns.

**Overlap**: None. Lang handles *UI strings*; Spatie handles *model data*.

**Lesson learned**: Separation of concerns is elegant. Don't conflate string translations with content translations.

### Laravel's Native Localization (`resources/lang/`)

**What it does**: File-based translations, centralized in the app, simple and proven.

**Why Lang extends it**: 

- Laravel localization is monolithic. Lang is modular (each module owns `/lang/`).
- Laravel doesn't audit missing keys. Lang does (via database logging).
- Laravel requires explicit Filament labels. Lang auto-resolves them.

**Lesson learned**: Don't replace, extend. `TranslatorAdapter` inherits from Laravel's `Translator`.

### Gettext (`.po` / `.pot` files)

**What it does**: Standard translation format, supported by professional translation tools.

**Why Lang doesn't use it**:

- Gettext is verbose. A single translated string generates multiple lines in `.po`.
- Gettext is compiled (`.mo` files). Requires build step.
- PHP arrays are simpler, faster, and version-control-friendly.

**Lesson learned**: Simplicity over standards. PHP arrays are good enough and understood by all Laravel developers.

### i18next (JavaScript)

**What it does**: Client-side i18n for single-page apps, JSON-based, with namespaces and nesting.

**How Lang differs**:

- i18next is **client-heavy**. Translations are bundled with JS.
- Lang is **server-heavy**. Translator resolves on the server, sends rendered HTML.
- i18next is **JSON-native**. Lang is **PHP-native**.

**Lesson learned**: Server-side translation is simpler for server-rendered apps (Laravel Blade + Filament). Avoids exposing translation keys to users.

---

## BEST PRACTICES

### 1. Namespace by Module

Each module owns its namespace:

```php
// Modules/Patient/lang/it/patient.php
return [
    'profile' => [
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci nome',
            'help' => 'Nome completo del paziente',
        ],
    ],
];
```

Access: `__('patient::patient.profile.name.label')`.

**Why**: Avoids collisions. `patient.php` in module Patient is unambiguous.

### 2. Expand Keys for UI Components

Every Filament/Livewire component needs 3 keys: label, placeholder, help text.

```php
'field' => [
    '{field_name}' => [
        'label' => '...',
        'placeholder' => '...',
        'help' => '...',
    ],
],
```

The **AutoLabelAction** in Filament reads these automatically:

```php
TextInput::make('name')
  // Filament resolves: it/patient::field.name.label, placeholder, help
  // Result: TextInput is fully localized
```

### 3. Sync Before Deploy

Run before each release:

```bash
php artisan lang:sync --module=Patient --source=it --target=en,de
```

This ensures:

- All keys in Italian exist in English/German (even if empty).
- No orphaned keys.
- Consistent structure across languages.

### 4. Test Translations

Write tests for untranslated keys:

```php
test('patient module has all keys in german', function () {
    $de = include base_path('Modules/Patient/lang/de/patient.php');
    $it = include base_path('Modules/Patient/lang/it/patient.php');
    
    expect(count($de))->toBe(count($it));
});
```

Prevents silent partial translations.

### 5. Use Validation Messages from Files

Never hardcode validation messages:

```php
// WRONG
->rule('required', __('Obbligatorio'))

// RIGHT
->rule('required') // Resolves from lang/it/validation.php
```

Validation rules are language-agnostic. Let the translator handle the message.

### 6. Pluralization via trans_choice()

For counts:

```php
// lang/it/messages.php
return [
    'messages' => '{0} Nessun messaggio|{1} Un messaggio|[2,*] :count messaggi',
];

// In Blade
{{ trans_choice('messages.messages', $count) }}
// Output (count=0): "Nessun messaggio"
// Output (count=1): "Un messaggio"
// Output (count=5): "5 messaggi"
```

**Why**: Pluralization rules vary by language. English: `{1} item` vs `{2,*} items`. Italian: `{0} elementi|{1} elemento|[2,*] elementi`. Store the rule, not hardcoded conditions.

### 7. Comment Keys for Translators

```php
// File: lang/it/patient.php
return [
    'profile' => [
        'name' => [
            // Translator note: This is the patient's full legal name.
            // Max 100 chars. Used on ID card, reports.
            'label' => 'Nome Completo',
        ],
    ],
];
```

**Why**: Translators need context. A comment in the source file saves back-and-forth emails.

### 8. Lazy-Load Large Translation Files

For modules with 500+ keys:

```php
// Instead of loading all 500 keys:
$all = trans('patient');

// Load a subset:
$profile = trans('patient.profile');
```

Config enables `'lazy_loading' => true`. Only requested groups are loaded.

---

## BAD PRACTICES (Anti-Patterns)

### 1. Hardcoded Labels in Blade

```blade
<!-- WRONG -->
<label>{{ 'Email' }}</label>

<!-- RIGHT -->
<label>{{ __('patient::field.email.label') }}</label>
```

Hardcoded strings are invisible to translators. They slip into production untranslated.

### 2. Translation Keys That Change

```php
// WRONG: Key changes per release
'label_' . date('Y') => 'Label for Year ' . date('Y')

// RIGHT: Key is stable
'annual_label' => 'Annual Report Label'
```

Changing keys breaks existing translations. Keys are contracts.

### 3. Storing Translations in Database for System UI

```php
// WRONG
Translation::create([
    'key' => 'welcome_message',
    'locale' => 'it',
    'value' => 'Benvenuto',
]);

// RIGHT: Store in lang/it/messages.php
return [
    'welcome_message' => 'Benvenuto',
];
```

Database translations should be for **user-generated content** (posts, surveys), not **system UI** (buttons, labels). System UI is code.

### 4. Missing Fallback

```php
// WRONG: No fallback
$text = trans('patient.profile.title', [], 'de', false);
// Returns key if missing: "patient.profile.title" (visible to user, ugly)

// RIGHT: With fallback
$text = trans('patient.profile.title', [], 'de', true);
// Returns key if missing, then tries fallback 'en'
```

Always enable fallback. Users shouldn't see keys.

### 5. Mixing Languages in a Single File

```php
// WRONG
return [
    'name' => 'Nome',  // Italian
    'email' => 'Email',  // English (oops)
    'address' => 'Indirizzo',  // Italian
];

// RIGHT: One language per file
// lang/it/patient.php returns Italian
// lang/en/patient.php returns English
```

One language per file. Easy to spot inconsistencies.

### 6. Using Keys as Display Text

```blade
<!-- WRONG -->
{{ __('patient.profile.email.label') }} <!-- Outputs: "patient.profile.email.label" if missing -->

<!-- RIGHT: Always verify key exists -->
{{ __('patient.profile.email.label') ?? 'Email' }}
```

The `??` fallback is a safety net. Prevents ugly key-dumps in UI.

### 7. Not Syncing Before Translating

```bash
# WRONG: Translate without knowing what keys exist
translator$ nano lang/en/patient.php
translator$ (edits 10 keys, misses 5 new keys added yesterday)

# RIGHT: Sync first
admin$ php artisan lang:sync --module=Patient --source=en --target=de
translator$ nano lang/de/patient.php
translator$ (all keys are present, can't miss any)
```

Sync ensures translator works on a complete, consistent set.

---

## FALSE FRIENDS (Easy Mistakes)

### 1. Locale vs Language

| Term | Meaning | Example |
|------|---------|---------|
| **Locale** | Language + regional variant | `it_IT`, `en_US`, `de_AT` |
| **Language** | Just the language code | `it`, `en`, `de` |

**Lang uses**: Language codes only (`it`, `en`, `de`). No regional variants.

**Mistake**: Calling `setLocale()` with `it_IT` when code expects `it`.

**Fix**: In Lang, always use 2-letter codes.

### 2. Translation vs Localization

| Term | Meaning |
|------|---------|
| **Translation** | Converting text from one language to another |
| **Localization (L10n)** | Adapting UI, date/time format, currency, RTL, etc. for a region |

**Lang does**: Both. It translates strings AND provides hooks for locale-specific formatting (date/time, currency).

**Mistake**: Thinking Lang only handles text translation. It also handles cultural adaptation (via config).

### 3. Pluralization vs Plurals

| Term | Meaning |
|------|---------|
| **Pluralization rule** | Logic: how many forms? (English: 2; Polish: 4) |
| **Plural form** | The actual string (e.g., "1 item" vs "2 items") |

**Lang uses**: CLDR (Common Locale Data Repository) pluralization rules. English has 2 forms; Italian also has 2 forms; German has 2 forms.

**Mistake**: Thinking English plural logic works everywhere. Polish has: zero, one, few, many, other (5 forms).

**Fix**: Don't hardcode plural logic. Use `trans_choice()` and let Laravel handle CLDR rules.

### 4. Timezone vs Language

| Concept | Handled By |
|---------|------------|
| **Timezone** (e.g., UTC, CET, PST) | Laravel config, middleware, User model |
| **Language/Locale** (e.g., it, en) | Lang module |

**Mistake**: Setting timezone in the locale config. They're orthogonal.

```php
// WRONG
'timezone' => 'Europe/Rome',  // In lang.php config

// RIGHT
// lang.php handles languages
// app.php handles timezone
'timezone' => 'Europe/Rome',  // In config/app.php
```

### 5. Translation Files vs Translation Models

| Type | Storage | Use Case |
|------|---------|----------|
| **Translation files** (`lang/it/patient.php`) | Filesystem, versioned | System UI: buttons, labels, validation messages |
| **Translation models** (`Translation` Eloquent model) | Database, user-managed | User content: posts, surveys, reports (via Spatie Translatable) |

**Mistake**: Using the `Translation` model for UI strings.

**Fix**: UI strings live in files. Content lives in the database.

---

## COME USARLO (Usage Guide)

### A. Basic Translation in Blade

```blade
<!-- Get a translation -->
<p>{{ __('patient::messages.welcome') }}</p>

<!-- With parameters -->
<p>{{ __('patient::messages.greeting', ['name' => $patient->name]) }}</p>

<!-- Fallback if key missing -->
<p>{{ __('patient::messages.welcome') ?? 'Welcome' }}</p>
```

### B. Translation in Controller / Action

```php
namespace Modules\Patient\Http\Controllers;

class PatientController
{
    public function show(Patient $patient)
    {
        $title = __('patient::patient.profile.title');
        
        return view('patient.show', [
            'title' => $title,
            'patient' => $patient,
        ]);
    }
}
```

### C. Filament Auto-Label (No Hardcoding)

```php
namespace Modules\Patient\Filament\Resources\PatientResource;

use Filament\Forms;

class PatientForm
{
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name'),
                  // Automatically resolves it/patient::field.name.label
                  // No ->label('Nome') needed
                
                Forms\Components\TextInput::make('email'),
                  // Automatically resolves it/patient::field.email.label
                
                Forms\Components\Textarea::make('notes'),
                  // Automatically resolves it/patient::field.notes.label
            ]);
    }
}
```

### D. Using with Spatie Translatable (Model Attributes)

```php
namespace Modules\Survey\Models;

use Spatie\Translatable\HasTranslations;

class Survey extends BaseModel
{
    use HasTranslations;
    
    public array $translatable = ['title', 'description'];
}

// Usage
$survey = Survey::find(1);
$survey->setTranslation('title', 'it', 'Questionario Soddisfazione');
$survey->setTranslation('title', 'en', 'Satisfaction Survey');
$survey->setTranslation('title', 'de', 'Zufriedenheitsumfrage');
$survey->save();

// Retrieve
echo $survey->getTranslation('title', 'de');  // 'Zufriedenheitsumfrage'
```

### E. Syncing Translations Across Modules

```bash
# Sync Patient module: ensure all keys exist in EN and DE (source is IT)
php artisan lang:sync --module=Patient --source=it --target=en,de

# Sync all modules at once
php artisan lang:sync

# Sync with specific target language
php artisan lang:sync --module=Quaeris --target=de
```

### F. Validating Translation Completeness

```bash
# Check Patient module: all keys translated?
php artisan lang:validate --module=Patient

# Check all modules
php artisan lang:validate --all

# Report coverage percentage
php artisan lang:coverage
```

### G. Recording Missing Translations Manually

```php
use Modules\Lang\Actions\Translation\RecordMissingTranslationAction;

app(RecordMissingTranslationAction::class)->execute(
    key: 'patient::patient.profile.age.label',
    locale: 'it',
);
// This logs the missing key to the database for later translation.
```

### H. Fallback Chain in Action

```php
// User is set to German (de)
// But German file doesn't have the key

// Step 1: Look in de/patient.php
$result = trans('patient::patient.profile.title', [], 'de');
// Not found

// Step 2: Fallback to en/patient.php
// Found! Return English version.

// Step 3 (never reached): Return key
```

---

## COME INSTALLARLO (Installation Guide)

### Prerequisites

- Laravel 13+
- PHP 8.3+
- Filament 5 (optional, for admin UI)

### Step 1: Enable the Module

```bash
cd laravel
php artisan module:enable Lang
```

### Step 2: Run Migrations

```bash
php artisan migrate
```

Creates tables:

- `translations`: Record of all translation keys/values
- `translation_files`: File sync metadata
- `language_lines`: Missing key audit trail (optional)

### Step 3: Publish Config (Optional)

```bash
php artisan vendor:publish --provider="Modules\Lang\Providers\LangServiceProvider" --tag="config"
```

Copies config to `config/lang.php` (or edit `Modules/Lang/config/lang.php` directly).

### Step 4: Create Language Files

```bash
# Create structure
mkdir -p Modules/YourModule/lang/{it,en,de}

# Create base file in Italian
cat > Modules/YourModule/lang/it/yourmodule.php << 'EOF'
<?php

declare(strict_types=1);

return [
    'profile' => [
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci nome',
        ],
    ],
];
EOF
```

### Step 5: Sync to Other Languages

```bash
php artisan lang:sync --module=YourModule --source=it --target=en,de
```

Creates `Modules/YourModule/lang/en/yourmodule.php` and `de/yourmodule.php` with same keys (values empty, ready to translate).

### Step 6: Register in Service Provider (If Not Auto-Discovered)

```php
// Modules/YourModule/Providers/YourModuleServiceProvider.php

public function boot()
{
    $this->loadTranslationsFrom(
        base_path('Modules/YourModule/lang'),
        'yourmodule'
    );
}
```

### Step 7: Use in Blade

```blade
<label>{{ __('yourmodule::profile.name.label') }}</label>
<input placeholder="{{ __('yourmodule::profile.name.placeholder') }}" />
```

### Step 8: Filament Auto-Label (If Using Filament)

```php
// No extra setup needed
Forms\Components\TextInput::make('name')
  // Automatically looks for it/yourmodule::field.name.label, etc.
```

### Step 9: Test

```bash
# Check completeness
php artisan lang:validate --module=YourModule

# View coverage
php artisan lang:coverage
```

### Optional: Configure Auto-Translation (Q4 2026)

```php
// config/lang.php
'auto_translate' => [
    'enabled' => true,
    'provider' => 'google',
    'api_key' => env('GOOGLE_TRANSLATE_API_KEY'),
],

// .env
GOOGLE_TRANSLATE_API_KEY=your_api_key_here
```

Then run:

```bash
php artisan lang:auto-translate --module=YourModule
```

---

## COVERAGE ANALYSIS

### Current State

| Metric | Value | Status |
|--------|-------|--------|
| **Modules with Lang** | 20+ | Green |
| **Languages Supported** | 3 (IT/EN/DE) | Green |
| **Translation Completeness** | ~95% (IT), 85% (EN), 80% (DE) | Yellow |
| **Auto-Label Coverage** | 95% of Filament fields | Green |
| **Missing Key Audit** | Active (database logged) | Green |
| **Test Coverage** | 75% (unit + feature) | Yellow |
| **PHPStan Level** | 10 | Green |
| **Type Strictness** | 85% type coverage | Yellow |

### Bottlenecks

1. **German Translation Lag**
   - German translations often fall back to English.
   - Cause: Limited German speakers on team.
   - Fix: Hire translator for ongoing localization.

2. **Missing Keys in Edge Cases**
   - New Filament components sometimes lack label keys.
   - Cause: Developers forget to add keys before launching.
   - Fix: Pre-commit hook checks for missing keys.

3. **Spatie Translatable Type Safety**
   - `HasTranslations` returns `mixed`. PHPStan complains.
   - Cause: Spatie's return types are loose.
   - Fix: Use `HasStrictTranslations` trait (narrows return types).

### Future Metrics (2026-2027)

| Goal | Target | Timeline |
|------|--------|----------|
| Auto-translation API integrated | 100% new keys auto-translated | Q4 2026 |
| Translation memory | 99% consistency (glossary) | Q2 2027 |
| RTL support | 2+ RTL languages | 2027 |
| Type coverage | 100% | Q3 2026 |
| Test coverage | 95% | Q3 2026 |

---

## Summary: The Lang Philosophy Compressed

| Principle | Implementation |
|-----------|-----------------|
| **Dogma: Files are Law** | All translations live in `/lang/{locale}/` PHP arrays, versioned in Git. |
| **Dogma: Three Languages** | IT (default), EN (fallback), DE (proof of scale). No more, no less. |
| **Dogma: Auto-Label Filament** | Components resolve labels automatically. Zero hardcoded labels. |
| **Dogma: Audit Missing Keys** | Missing translations are logged to database, creating a living audit trail. |
| **Dogma: Modular Ownership** | Each module owns its `/lang/` directory. No central bottleneck. |
| **Pattern: Expand Keys** | Every field needs label, placeholder, help. `field.{name}.{type}` structure. |
| **Pattern: Sync Before Deploy** | Run `lang:sync` before each release. Ensures all languages have same structure. |
| **Anti-Pattern: Hardcoded Strings** | Never embed text in Blade/PHP. Always use translation keys. |
| **Anti-Pattern: Mixed Languages** | One language per file. Easy to spot errors. |
| **Tool: Spatie Translatable** | For model attributes (user-generated content), not system UI. |
| **Tool: Fallback Chain** | IT → EN → Key. Ensures users never see untranslated keys. |
| **Tool: File Sync** | `SyncTranslationsAction` keeps all languages in sync structurally. |

---

**Last Updated**: 2026-09-06  
**Module Status**: Stable, production-ready  
**Next Review**: Q4 2026 (post auto-translation release)


---

## Fonte: `docs/pluralization-and-localization.md`

---
issues: []
discussions: []
title: "Plurale/Singolare e Localizzazione Date/Valute"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
---
# Plurale/Singolare e Localizzazione Date/Valute

## Pluralizzazione

### Uso di `trans_choice()` e `@choice()`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```
- Sintassi delle regole plurali:
  - `{0}`: caso zero
  - `{1}`: caso singolare
  - `[2,*]`: da 2 in poi
  - Usa `:count` per il numero
- Plurale in JSON: supportato ma meno leggibile, preferire i file PHP.
- Modifiche proposte:
  - Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
  - Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
  - Evitare l'uso del JSON per le stringhe plurali.

### 1.4 Modifiche Proposte ai File
- **File PHP**: Inserire tutte le stringhe plurali in file dedicati (es. `lang/en/messages.php` e `lang/it/messages.php`).
- **Blade**: Sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
- **File JSON**: Evitare l'uso per le stringhe plurali, salvo casi di necessità per traduttori non-dev.

### 1.5 Esempio Completo
- `lang/en/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- `lang/it/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} Non hai nuovi messaggi|{1} Hai 1 nuovo messaggio|[2,*] Hai :count nuovi messaggi',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```

### 1.6 Checklist
- [ ] Tutte le stringhe plurali sono in file PHP dedicati
- [ ] Si usano chiavi descrittive e strutturate
- [ ] Si documenta la presenza di stringhe plurali nei file PHP
- [ ] Si versionano i file di traduzione dopo ogni modifica

---

## Localizzazione Date con Carbon

### Setup
- In `app/Providers/AppServiceProvider.php`:
  ```php
  use Carbon\Carbon;
  public function boot()
  {
      Carbon::setLocale(app()->getLocale());
  }
  ```
- In Blade:
  ```blade
  {{ now()->isoFormat('dddd, D MMMM YYYY') }}
  // Output: lunedì, 3 aprile 2023 (it) | Monday, 3 April 2023 (en)
  ```

### Localizzazione differenze temporali
- In Controller:
  ```php
  $start = now()->subMinutes(56)->subSeconds(33)->subHour();
  $end = now();
  $difference = $end->longRelativeDiffForHumans($start, 5);
  // Output: 1 ora 56 minuti 33 secondi dopo (it)
  ```

### Formati diversi per lingua
- Per cambiare l'ordine/casing, usa formati diversi per ogni lingua:
  ```php
  __('date_format.full') // Definisci la chiave in lang/{locale}/date.php
  // es: 'full' => 'dddd, D MMMM YYYY'
  ```
  E in Blade:
  ```blade
  {{ now()->isoFormat(__('date_format.full')) }}
  ```

---

## Localizzazione Valute con NumberFormatter

### Prerequisiti
- Abilita l'estensione PHP `intl` nel tuo ambiente (php.ini).

### Esempio base
- In Controller:
  ```php
  $formatter = new \NumberFormatter('it_IT', \NumberFormatter::CURRENCY);
  echo $formatter->formatCurrency(35578.883, 'EUR');
  // Output: 35.578,88 €
  ```

### Helper globale
- In `app/helpers.php`:
  ```php
  if (! function_exists('formatCurrency')) {
      function formatCurrency($amount, $locale = null, $currency = 'EUR')
      {
          $locale = $locale ?: app()->getLocale();
          $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
          return $formatter->formatCurrency($amount, $currency);
      }
  }
  ```
- In Blade:
  ```blade
  {{ formatCurrency(35578.883) }}
  // Output: 35.578,88 € (it) | $35,578.88 (en)
  ```

### Modifiche proposte
- Aggiungi/aggiorna `app/helpers.php` con la funzione `formatCurrency`.
- Usa sempre il locale corrente per formattare date e valute.
- Definisci i formati data in `/lang/{locale}/date.php` per ogni lingua.
- Documenta l'uso di Carbon e NumberFormatter nei README dei moduli coinvolti.

---

## Middleware e Configurazione Locale

### Middleware SetLocale
- Per gestire la lingua da URL, sessione o DB, crea un middleware dedicato (`app/Http/Middleware/SetLocale.php`).
- Esempio:
  ```php
  public function handle($request, Closure $next)
  {
      $locale = ... // da URL, session, DB
      app()->setLocale($locale);
      Carbon::setLocale($locale);
      return $next($request);
  }
  ```

### Configurazione
- In `config/app.php`:
  ```php
  'locale' => 'it',
  'available_locales' => ['it', 'en', 'es'],
  ```

---

## Riferimenti
- [Carbon Docs](https://carbon.nesbot.com/project_docs/)
- [NumberFormatter PHP](https://www.php.net/manual/en/class.numberformatter.php)
- [Laravel Localization](https://laravel.com/project_docs/12.x/localization)
- [Corso Laravel Daily](https://laraveldaily.com/course/multi-language-laravel)

---

## 3. FAQ e Problemi Comuni

- **Come gestire plurale/singolare in più lingue?**
  Usa sempre file PHP e chiavi strutturate, sfrutta `trans_choice()` e `@choice()`.
- **Come localizzare date e valute?**
  Usa Carbon per le date e NumberFormatter per le valute, impostando la locale corretta.

---

## 4. Collegamenti correlati

- [translations-faq.md](domain-23.md#translations-faq-2dadb1a948)
- [TRANSLATION_KEYS_BEST_PRACTICES.md](domain-15.md#translation-keys-best-practices-beb0767b93)
- [translations-storage.md](domain-23.md#translations-storage-65615e04d8)
- [translation-process.md](domain-06.md)
- [README.md](domain-01.md)
# Plurale/Singolare e Localizzazione Date/Valute

## Pluralizzazione

### Uso di `trans_choice()` e `@choice()`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```
- Sintassi delle regole plurali:
  - `{0}`: caso zero
  - `{1}`: caso singolare
  - `[2,*]`: da 2 in poi
  - Usa `:count` per il numero
- Plurale in JSON: supportato ma meno leggibile, preferire i file PHP.
- Modifiche proposte:
  - Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
  - Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
  - Evitare l'uso del JSON per le stringhe plurali.

### 1.4 Modifiche Proposte ai File
- **File PHP**: Inserire tutte le stringhe plurali in file dedicati (es. `lang/en/messages.php` e `lang/it/messages.php`).
- **Blade**: Sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
- **File JSON**: Evitare l'uso per le stringhe plurali, salvo casi di necessità per traduttori non-dev.

### 1.5 Esempio Completo
- `lang/en/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- `lang/it/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} Non hai nuovi messaggi|{1} Hai 1 nuovo messaggio|[2,*] Hai :count nuovi messaggi',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```

### 1.6 Checklist
- [ ] Tutte le stringhe plurali sono in file PHP dedicati
- [ ] Si usano chiavi descrittive e strutturate
- [ ] Si documenta la presenza di stringhe plurali nei file PHP
- [ ] Si versionano i file di traduzione dopo ogni modifica

---

## Localizzazione Date con Carbon

### Setup
- In `app/Providers/AppServiceProvider.php`:
  ```php
  use Carbon\Carbon;
  public function boot()
  {
      Carbon::setLocale(app()->getLocale());
  }
  ```
- In Blade:
  ```blade
  {{ now()->isoFormat('dddd, D MMMM YYYY') }}
  // Output: lunedì, 3 aprile 2023 (it) | Monday, 3 April 2023 (en)
  ```

### Localizzazione differenze temporali
- In Controller:
  ```php
  $start = now()->subMinutes(56)->subSeconds(33)->subHour();
  $end = now();
  $difference = $end->longRelativeDiffForHumans($start, 5);
  // Output: 1 ora 56 minuti 33 secondi dopo (it)
  ```

### Formati diversi per lingua
- Per cambiare l'ordine/casing, usa formati diversi per ogni lingua:
  ```php
  __('date_format.full') // Definisci la chiave in lang/{locale}/date.php
  // es: 'full' => 'dddd, D MMMM YYYY'
  ```
  E in Blade:
  ```blade
  {{ now()->isoFormat(__('date_format.full')) }}
  ```

---

## Localizzazione Valute con NumberFormatter

### Prerequisiti
- Abilita l'estensione PHP `intl` nel tuo ambiente (php.ini).

### Esempio base
- In Controller:
  ```php
  $formatter = new \NumberFormatter('it_IT', \NumberFormatter::CURRENCY);
  echo $formatter->formatCurrency(35578.883, 'EUR');
  // Output: 35.578,88 €
  ```

### Helper globale
- In `app/helpers.php`:
  ```php
  if (! function_exists('formatCurrency')) {
      function formatCurrency($amount, $locale = null, $currency = 'EUR')
      {
          $locale = $locale ?: app()->getLocale();
          $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
          return $formatter->formatCurrency($amount, $currency);
      }
  }
  ```
- In Blade:
  ```blade
  {{ formatCurrency(35578.883) }}
  // Output: 35.578,88 € (it) | $35,578.88 (en)
  ```

### Modifiche proposte
- Aggiungi/aggiorna `app/helpers.php` con la funzione `formatCurrency`.
- Usa sempre il locale corrente per formattare date e valute.
- Definisci i formati data in `/lang/{locale}/date.php` per ogni lingua.
- Documenta l'uso di Carbon e NumberFormatter nei README dei moduli coinvolti.

---

## Middleware e Configurazione Locale

### Middleware SetLocale
- Per gestire la lingua da URL, sessione o DB, crea un middleware dedicato (`app/Http/Middleware/SetLocale.php`).
- Esempio:
  ```php
  public function handle($request, Closure $next)
  {
      $locale = ... // da URL, session, DB
      app()->setLocale($locale);
      Carbon::setLocale($locale);
      return $next($request);
  }
  ```

### Configurazione
- In `config/app.php`:
  ```php
  'locale' => 'it',
  'available_locales' => ['it', 'en', 'es'],
  ```

---

## Riferimenti
- [Carbon Docs](https://carbon.nesbot.com/docs/)
- [NumberFormatter PHP](https://www.php.net/manual/en/class.numberformatter.php)
- [Laravel Localization](https://laravel.com/docs/12.x/localization)
- [Corso Laravel Daily](https://laraveldaily.com/course/multi-language-laravel)

---

## 3. FAQ e Problemi Comuni

- **Come gestire plurale/singolare in più lingue?**
  Usa sempre file PHP e chiavi strutturate, sfrutta `trans_choice()` e `@choice()`.
- **Come localizzare date e valute?**
  Usa Carbon per le date e NumberFormatter per le valute, impostando la locale corretta.

---

## 4. Collegamenti correlati

- [translations-faq.md](domain-23.md#translations-faq-2dadb1a948)
- [TRANSLATION_KEYS_BEST_PRACTICES.md](domain-15.md#translation-keys-best-practices-beb0767b93)
- [translations-storage.md](domain-23.md#translations-storage-65615e04d8)
- [translation-process.md](domain-06.md)
- [README.md](domain-01.md)
- [README.md](domain-01.md)
- [README.md](domain-01.md)
- [README.md](domain-01.md)
- [README.md](domain-01.md)


---

## Fonte: `docs/ponytail-audit-over-engineering.md`

---
issues: []
discussions: []
title: "Ponytail audit — Lang (over-engineering)"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
---
# Ponytail audit — Lang (over-engineering)

**Ultimo run:** 2026-06-30  
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md)
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../docs/project/ponytail-audit-remediation.md)
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/base_ptvx_fila5/issues/221) · [Discussion #222](https://github.com/laraxot/base_ptvx_fila5/discussions/222) · [Discussion #228](https://github.com/laraxot/base_ptvx_fila5/discussions/228)

## Esito run 2026-06-30

Lean già sul perimetro codice principale. Nessun finding P0–P1 nel run repo-wide.

Eventuali voci storiche (ActivityLogger, contratti Geo) sono in [docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md).

## Collegamenti

- [wiki/concepts/ponytail-audit.md](domain-06.md)


---

## Fonte: `docs/prd.md`

---
qmd: "PRD"
issues: []
discussions: []
title: "Product Requirements Document (PRD) - Lang Module"
module: "Lang"
type: concept
tags: [PRD, lang]
created: 2026-08-04
updated: 2026-12-24
---

# Product Requirements Document (PRD) - Lang Module

**Module**: Lang
**Version**: 1.0
**Status**: Draft
**Author**: Product Team

---

## Document Control

| Version | Date | Author | Changes |
|---------|------|--------|---------|
| 1.0 | 2026-08-04 | Product Team | Initial draft |

---

## 1. Executive Summary

### 1.1 Problem Statement
Translation and localization management module Without a dedicated module, this functionality requires manual processes and inconsistent data handling.

### 1.2 Proposed Solution
The Lang module provides a structured framework for managing lang operations within the Laraxot ecosystem, integrated with Xot base models and Filament admin interface.

### 1.3 Business Value Proposition
- **Primary Value**: Automated, consistent lang operations
- **Secondary Value**: Integration with dependent modules for holistic workflow
- **Strategic Alignment**: Platform standardization, compliance, operational efficiency

### 1.4 Success Metrics (High-Level)
| Metric | Current | Target | Timeline |
|--------|---------|--------|----------|
| Processing Time | Manual | <5 min | Q3 2026 |
| Data Accuracy | Variable | >99% | Q3 2026 |
| Audit Trail | Partial | 100% | Q3 2026 |

---

## 2. Goals & Objectives

### 2.1 Primary Goals (SMART)
1. **Specific**: Build Lang functionality with proper data models and UI
2. **Measurable**: 100% of core operations automated and tested
3. **Achievable**: Leverage existing Xot, User, Activity modules
4. **Relevant**: Critical for lang workflow
5. **Time-bound**: MVP by Q3 2026

### 2.2 Secondary Goals
- PDF/export capabilities
- Integration with dependent modules
- Dashboard and analytics

### 2.3 Non-Goals
- External system integration (unless specified)
- Real-time dashboards (future phase)

### 2.4 Key Results (OKRs)
| Objective | Key Result | Target | Status |
|-----------|------------|--------|--------|
| Automation | Core operations | 100% | Pending |
| Reporting | Export capabilities | Available | Pending |
| Audit | Trail coverage | 100% | Pending |

---

## 3. Target Users

### 3.1 User Personas

#### Persona 1: Administrator
| Attribute | Details |
|-----------|---------|
| Role | Admin |
| Goals | Configure and manage lang |
| Pain Points | Manual processes, no audit trail |
| Technical Level | Intermediate |
| Usage Frequency | Daily |

**User Story**:
> As an Administrator, I want to manage lang operations, so that I can ensure consistent and auditable processes.

#### Persona 2: End User
| Attribute | Details |
|-----------|---------|
| Role | End User |
| Goals | Use lang features in daily workflow |
| Pain Points | Complex manual steps |
| Technical Level | Basic |
| Usage Frequency | Weekly |

**User Story**:
> As an End User, I want to access lang features easily, so that I can complete my tasks efficiently.

### 3.2 Use Cases
| ID | Use Case | Actor | Trigger | Outcome |
|----|----------|-------|---------|---------|
| UC-001 | CRUD operations | Admin | Create/Update | Record managed |
| UC-002 | Bulk operations | Admin | Batch import | Records processed |
| UC-003 | Export data | Admin | Report request | File exported |
| UC-004 | View audit log | Auditor | Compliance check | Audit trail shown |

### 3.3 Pain Points Addressed
| Pain Point | Severity | How Solved |
|------------|----------|------------|
| Manual processing | High | Automated operations |
| No audit trail | High | Activity module integration |
| Inconsistent data | Medium | Standardized models |

---

## 4. Functional Requirements

### 4.1 Requirements Matrix

| ID | Requirement | Description | Priority | Acceptance Criteria |
|----|-------------|-------------|----------|---------------------|
| FR-001 | CRUD Operations | Create, read, update, delete records | P0 | Full CRUD via Filament |
| FR-002 | Bulk Import | Import records from CSV/JSON | P0 | Import with validation |
| FR-003 | Export | Export data to PDF/CSV | P1 | Download available |
| FR-004 | Audit Trail | Log all changes | P1 | Activity log entries |
| FR-005 | Filtering | Search and filter records | P1 | Filters on table |
| FR-006 | Integration | Connect to dependent modules | P2 | Data sync working |

### 4.2 Priority Definitions
- **P0 (Critical)**: CRUD operations, bulk import
- **P1 (High)**: Export, audit trail, filtering
- **P2 (Medium)**: Integration with dependent modules

---

## 5. Non-Functional Requirements

### 5.1 Performance Requirements
| Metric | Requirement | Measurement |
|--------|-------------|-------------|
| CRUD Operations | <100ms per operation | Response time |
| Bulk Import | <1 min for 1000 records | Batch processing |
| Export | <5 seconds for report generation | PDF/CSV generation |

### 5.2 Security Requirements
- [x] Authentication for all access
- [x] Authorization via Filament policies
- [x] Audit logging for all changes
- [x] Data isolation via tenant scoping

### 5.3 Scalability Requirements
- Support 10,000+ records
- Database indexing on key fields
- Queue-based bulk operations

---

## 6. User Experience

### 6.1 User Flows


### 6.3 Design Principles
- Consistent with Laraxot patterns
- Simple CRUD interface
- Bulk operations support
- Clear feedback on actions

---

## 7. Technical Considerations

### 7.1 Architecture Overview
```
┌─────────────────────────────────────────────┐
│              Lang Module                     │
│  ┌──────────────┐  ┌──────────────┐         │
│  │ Models       │  │ Actions      │         │
│  └──────────────┘  └──────────────┘         │
│  ┌──────────────┐  ┌──────────────┐         │
│  │ Filament     │  │ Exports      │         │
│  │ Resources    │  │              │         │
│  └──────────────┘  └──────────────┘         │
└─────────────────────────────────────────────┘
       │              │
       ▼              ▼
┌─────────────┐ ┌─────────────┐
│   Xot       │ │   Activity  │
│   Module    │ │   Module    │
└─────────────┘ └─────────────┘
```

### 7.2 Dependencies
| Dependency | Type | Version | Criticality |
|------------|------|---------|-------------|
| Laravel | Framework | 12.x | Critical |
| Filament | UI Framework | 5.x | High |
| Xot Module | Internal | 1.x | Critical |
| Activity Module | Internal | 1.x | High |

### 7.3 Technical Constraints
- PHP 8.3+ required
- Laravel 13+ required
---
- Laravel 12+ required
- Filament v5 for UI
- MySQL 8.0+

---

## 8. Release Criteria
- 100% PHPStan Level 10 compliance
- Pest test coverage >90%
- All CRUD operations functional
- Integration with Xot base verified
- Documentation complete (this PRD, ARCHITECTURE, TECH_SPEC)

---

## 9. Timeline & Milestones

| Milestone | Date | Status |
|-----------|------|--------|
| Requirements Complete | 2026-08-04 | Complete |
| Design Complete | 2026-08-15 | Pending |
| Development Start | 2026-08-16 | Pending |
| MVP (P0) | 2026-09-15 | Pending |
| Full Release | 2026-10-15 | Pending |

---

## 10. Open Questions

| ID | Question | Owner | Due Date | Status |
|----|----------|-------|----------|--------|
| Q-001 | What are the specific business rules for Lang? | Product | 2026-08-10 | Open |
| Q-002 | Should reports be customizable per tenant? | Design | 2026-08-12 | Open |

---

## Appendix

### Glossary
| Term | Definition |
|------|------------|
| Lang | Translation and localization management module |
| Module | Self-contained Laravel module following Laraxot conventions |

### Related Documents
- [Architecture](architecture-01.md)
---
- [Architecture](architecture-01.md)
---
- [Architecture](architecture-01.md)
- [Technical Specification](domain-20.md#tech-spec-f13ef1e743)
- [User Stories](domain-28.md#lang-epics-and-stories-9a55499378)


---

## Fonte: `docs/product-launch-plan.md`

---
issues: []
discussions: []
title: "Lang Module - Product Launch Plan"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
---
# Lang Module - Product Launch Plan

**Module:** Lang  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Launch Objectives

1. **Product:** Deploy multi-language support
2. **Coverage:** Support 2 languages (EN, ES)
3. **User:** Auto-detect and switch language
4. **Quality:** 90%+ translation accuracy

---

## Pre-Launch Checklist

### T-8 Weeks
- [ ] Language requirements defined
- [ ] Translation system selected
- [ ] Initial translations commissioned

### T-6 Weeks
- [ ] i18n infrastructure implemented
- [ ] Language detection working
- [ ] Translation files structured

### T-4 Weeks
- [ ] Translations completed
- [ ] Quality review done
- [ ] Documentation written

### T-2 Weeks
- [ ] Go/No-Go decision
- [ ] Fallback tested
- [ ] Support prepared

### T-1 Week
- [ ] Production deployment verified
- [ ] All languages tested

---

## Launch Day Activities

| Time | Activity |
|------|----------|
| 9:00 AM | Enable multi-language |
| 10:00 AM | Verify detection |
| 2:00 PM | Test all languages |
| 4:00 PM | Review metrics |

---

## Post-Launch Activities

### T+1 Week
- [ ] Review language usage
- [ ] Check for missing translations
- [ ] Gather user feedback

### T+4 Weeks
- [ ] Month 1 analysis
- [ ] Quality assessment
- [ ] Next language planning

---

## Success Criteria

| Metric | Target |
|--------|--------|
| **Languages Live** | 2+ |
| **Detection Accuracy** | 95%+ |
| **Missing Translations** | <50 |
| **User Satisfaction** | 4.0/5.0 |

---

*Last Updated: March 12, 2026*


---

## Fonte: `docs/product-roadmap.md`

---
issues: []
discussions: []
title: "Lang Module - Product Roadmap"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Lang Module - Product Roadmap

**Module:** Lang  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team  
**Status:** In Development

---

## Vision Statement

To provide **comprehensive internationalization (i18n) and localization (l10n) capabilities** that enable seamless multi-language experiences, making the platform accessible to users worldwide.

### Vision Pillars

1. **Global Reach:** Support all major languages
2. **Quality Translations:** Accurate, natural translations
3. **Easy Management:** Simple translation workflows
4. **Auto-Detection:** Smart language selection
5. **Consistency:** Unified terminology across platform

---

## Quarterly Timeline (2026)

### Q1 2026 - Core i18n
- Translation system
- Language detection
- Basic translations

### Q2 2026 - Management
- Translation dashboard
- Import/export
- Version control

### Q3 2026 - Advanced Features
- AI translation assistance
- Translation memory
- Quality checks

### Q4 2026 - Scale
- Community translations
- Regional variants
- Analytics

---

## Now / Next / Later

### NOW
- [ ] Translation system infrastructure
- [ ] Language detection
- [ ] English and Spanish translations
- [ ] Translation file management

### NEXT
- [ ] Translation dashboard
- [ ] Import/export functionality
- [ ] Additional languages (French, German, Italian)
- [ ] Fallback handling

### LATER
- [ ] AI-assisted translation
- [ ] Translation memory
- [ ] Community contribution
- [ ] Regional variants

---

## Milestones

| Milestone | Target | Success Criteria |
|-----------|--------|------------------|
| **M1: Core i18n** | March 31, 2026 | Multi-language support working |
| **M2: Dashboard** | June 30, 2026 | Translation management UI |
| **M3: 10 Languages** | September 30, 2026 | Major languages covered |
| **M4: AI Assist** | December 31, 2026 | Automated translation |

---

## Dependencies

| Module | Type |
|--------|------|
| **User** | Optional |
| **Geo** | Optional |
| **AI** | Optional |

---

## Success Metrics

| Metric | Q1 | Q2 | Q3 | Q4 |
|--------|-----|-----|-----|-----|
| **Languages Supported** | 2 | 5 | 10 | 20 |
| **Translation Coverage** | 60% | 80% | 95% | 100% |
| **Translation Quality** | 85% | 90% | 95% | 98% |
| **Missing Keys** | 100 | 50 | 10 | 0 |

---

*Last Updated: March 12, 2026*


---

## Fonte: `docs/product-strategy.md`

---
issues: []
discussions: []
title: "Lang Module - Product Strategy"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
---
# Lang Module - Product Strategy

**Module:** Lang  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Executive Summary

The Lang module enables global accessibility through comprehensive internationalization, allowing the platform to serve users in their preferred language.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |
|---------|-----|-----|------------|
| **Localization Services** | $50B | $5B | $250M |
| **Translation Tech** | $10B | $1B | $50M |
| **Total** | $60B | $6B | $300M |

---

## Strategic Pillars

### Pillar 1: Coverage
Support all major world languages.

### Pillar 2: Quality
Ensure accurate, natural translations.

### Pillar 3: Efficiency
Streamline translation workflows.

### Pillar 4: Intelligence
Leverage AI for scale.

---

## Go-to-Market Strategy

### Phase 1: Foundation (Q1 2026)
- Core i18n system
- Key language support

### Phase 2: Expansion (Q2-Q3 2026)
- More languages
- Management tools

### Phase 3: Intelligence (Q4 2026)
- AI assistance
- Community features

---

## Financial Projections

| Year | Market Expansion | Efficiency Gain | Total |
|------|------------------|-----------------|-------|
| 2026 | $500K | $100K | $600K |
| 2027 | $2M | $300K | $2.3M |
| 2028 | $5M | $500K | $5.5M |

---

## Risks and Mitigation

| Risk | Mitigation |
|------|------------|
| **Poor translations** | Professional review, QA |
| **Missing content** | Coverage tracking, alerts |
| **Maintenance burden** | Automation, workflows |

---

## Success Criteria

| Metric | 12-Month Target |
|--------|-----------------|
| **Languages** | 20+ |
| **Coverage** | 100% |
| **Quality Score** | 95%+ |
| **User Satisfaction** | 4.5/5.0 |

---

*Last Updated: March 12, 2026*
