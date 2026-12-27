# domain-05

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/_templates/concept.md`

---
qmd: "concept"
issues: []
discussions: []
title: "Untitled Concept"
type: concept
sources: ["raw/articles/source-filename.md"]
confidence: medium
created: "{{date}}"
updated: "{{date}}"
tags: [tag1, tag2]
related: []
---

# {{title}}

## Summary

_One-sentence description of this concept._

## Context

_Why this concept exists, what problem it addresses._

## Details

_Main content explaining the concept with examples and code snippets._

## Implementation

_How this concept is implemented in our codebase (with file references)._

## Benefits

- Benefit 1
- Benefit 2

## Related Concepts

- [[related-concept-1]]
- [[related-concept-2]]
- [docs/wiki/concepts/project-concept](../../wiki/concepts/project-concept.md)


---

## Fonte: `docs/wiki/_templates/entity.md`

---
qmd: "entity"
issues: []
discussions: []
title: "Entity Name"
type: entity
sources: ["raw/articles/source-filename.md"]
confidence: high
created: "{{date}}"
updated: "{{date}}"
tags: [person, organization, module]
related: []
---

# {{title}}

## Summary

_One-sentence description of this entity (person, organization, module, etc.)._

## Type

_Person | Organization | Module | Technology_

## Description

_Detailed description of the entity._

## Role in Project

_How this entity relates to the project, what role it plays._

## Key Contributions

- Contribution 1
- Contribution 2

## Related Pages

- [[concept-related-1]]
- [[decision-related-2]]


---

## Fonte: `docs/wiki/_templates/source.md`

---
qmd: "source"
issues: []
discussions: []
title: "Source Title"
type: source
sources: ["raw/articles/source-filename.md"]
confidence: high
created: "{{date}}"
updated: "{{date}}"
tags: [article, paper, documentation]
related: []
---

# {{title}}

## Source

- **URL**: _[original URL if applicable]_
- **Author**: _Author name_
- **Date**: _Publication date_
- **Type**: _Article | Paper | Documentation | Book Chapter_

## Summary

_2-3 sentence summary of what this source covers._

## Key Takeaways

1. **Takeaway 1**: Brief explanation
2. **Takeaway 2**: Brief explanation
3. **Takeaway 3**: Brief explanation

## Key Concepts Extracted

- [[concept-1]] - Concept created/updated from this source
- [[concept-2]] - Concept created/updated from this source

## Relevant Quotes

> "Important quote from source" (Section/Paragraph)

## Notes

_Any additional notes, context, or observations._

## Action Items

- [ ] Create concept page for: _concept name_
- [ ] Cross-reference with: _existing page_
- [ ] Verify claim: _specific claim that needs verification_


---

## Fonte: `docs/wiki/actions/convert-video-by-media-convert.md`

---
title: "ConvertVideoByMediaConvertAction"
module: "Media"
type: concept
tags: [convert, video, by, media]
created: 2026-07-14
updated: 2026-07-14
qmd: "convert video by media convert"
related:
  - "./webm.md"
---
# ConvertVideoByMediaConvertAction

## Panoramica
Azione per la conversione di video utilizzando FFMpeg con tracciamento del progresso tramite il modello MediaConvert.

## Caratteristiche
- Conversione video con FFMpeg
- Tracciamento del progresso in tempo reale
- Notifiche Filament integrate
- Logging dettagliato
- Gestione delle code con QueueableAction
- Validazione dei dati di input

## Miglioramenti PHPStan Livello 9
Le seguenti modifiche sono state apportate per soddisfare PHPStan livello 9:

1. Tipizzazione stretta dei parametri
2. Gestione type-safe dei formati video
3. Validazione dei dati di input in metodo dedicato
4. Gestione del progresso in metodo dedicato
5. Documentazione PHPDoc completa

## Metodo Execute
```php
public function execute(ConvertData $data, MediaConvert $record): string
```

### Parametri
- `$data`: Oggetto ConvertData contenente:
  - `disk`: Il disco di storage
  - `file`: Il file video da convertire
  - `format`: Il formato di output desiderato
- `$record`: Modello MediaConvert per il tracciamento del progresso

### Return
- `string`: Il percorso del file convertito

### Eccezioni
- `\Exception`: Se il file non esiste o il nome del file convertito non è specificato

## Tracciamento del Progresso
Il progresso della conversione viene tracciato attraverso:
1. Aggiornamento del record MediaConvert
2. Logging con Laravel Log
3. Notifiche Filament (quando disponibili)

## Best Practices
1. Validare sempre i dati di input
2. Utilizzare formati video appropriati
3. Monitorare il progresso della conversione
4. Implementare logging appropriato
5. Gestire le eccezioni FFMpeg

## Esempi di Utilizzo
```php
use Modules\Media\Actions\Video\ConvertVideoByMediaConvertAction;
use Modules\Media\Datas\ConvertData;
use Modules\Media\Models\MediaConvert;

$data = new ConvertData([
    'disk' => 'local',
    'file' => 'videos/input.mp4',
    'format' => 'mp4'
]);

$record = MediaConvert::create([
    'converted_file' => 'videos/output.mp4',
    'status' => 'pending'
]);

$action = new ConvertVideoByMediaConvertAction();
$convertedPath = $action->execute($data, $record);
```

## Fix PHPStan (2026-07-15)

`->addFilter()` viene inoltrato al driver `PHPFFMpeg` sottostante tramite
`__call`/`@mixin` (trait `InteractsWithFilters`, usato solo da `PHPFFMpeg`, non
da `MediaExporter`): la sua firma dichiarata restituisce l'istanza del driver,
non del `MediaExporter`. Concatenare `->addFilter(...)->inFormat(...)->save(...)`
dopo `->export()` rompeva quindi la chiamata (metodo `inFormat`/`save` inesistente
sul tipo restituito). Fix: si mantiene il riferimento a `$export` (il
`MediaExporter`) in una variabile, si applica `->inFormat()` in chain, e si
chiama `addFilter()` e `save()` come chiamate separate su `$export`, non concatenate.

[Torna alla documentazione Media](/docs/modules/module_media.md#actions)

---

## Fonte: `docs/wiki/actions/convert-video.md`

---
title: "ConvertVideoByConvertDataAction"
module: "Media"
type: concept
tags: [convert, video]
created: 2026-07-14
updated: 2026-07-14
qmd: "convert video"
related:
  - "./webm.md"
---
# ConvertVideoByConvertDataAction

## Panoramica
Azione per la conversione di video utilizzando FFMpeg e dati di conversione specificati.

## Caratteristiche
- Conversione video con FFMpeg
- Supporto per formati video personalizzati
- Monitoraggio del progresso della conversione
- Gestione delle code con QueueableAction
- Validazione dei dati di input

## Miglioramenti PHPStan Livello 9
Le seguenti modifiche sono state apportate per soddisfare PHPStan livello 9:

1. Tipizzazione stretta dei parametri
2. Gestione type-safe dei formati video
3. Validazione dei dati di input
4. Gestione corretta delle eccezioni
5. Implementazione delle interfacce FFMpeg

## Metodo Execute
```php
public function execute(ConvertData $data): string
```

### Parametri
- `$data`: Oggetto ConvertData contenente:
  - `disk`: Il disco di storage
  - `file`: Il file video da convertire
  - `format`: Il formato di output desiderato

### Return
- `string`: Il percorso del file convertito

### Eccezioni
- `\Exception`: Se il file non esiste o il nome del file convertito non è specificato

## Best Practices
1. Validare sempre i dati di input
2. Utilizzare formati video appropriati
3. Gestire il progresso della conversione
4. Implementare logging appropriato
5. Gestire le eccezioni FFMpeg

## Esempi di Utilizzo
```php
use Modules\Media\Actions\Video\ConvertVideoByConvertDataAction;
use Modules\Media\Datas\ConvertData;

$data = new ConvertData([
    'disk' => 'local',
    'file' => 'videos/input.mp4',
    'format' => 'mp4'
]);

$action = new ConvertVideoByConvertDataAction();
$convertedPath = $action->execute($data);
```

[Torna alla documentazione Media](/docs/modules/module_media.md#actions)

---

## Fonte: `docs/wiki/agent-confidence-discipline.md`

---
qmd: "media wiki agent confidence discipline md"
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
status: approved
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/152"
---

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.

---

## Fonte: `docs/wiki/agent-edit-discipline.md`

---
qmd: "media wiki agent edit discipline md"
title: agent edit discipline — puntatore
type: reference
updated: 2026-05-21
---

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

## Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../../bashscripts/ai/wiki/how-to/git-github.md#github-issue-agent-discipline](../../../../../bashscripts/ai/wiki/how-to/git-github.md#github-issue-agent-discipline)
- Context overflow / Autocompact: [../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery](../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery)
- Deduplica docs: [../../../../../bashscripts/ai/wiki/how-to/modules-ops.md#module-docs-deduplication](../../../../../bashscripts/ai/wiki/how-to/modules-ops.md#module-docs-deduplication)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery](../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery)


---

## Fonte: `docs/wiki/agents-2.md`

---
issues: []
discussions: []
title: "Media {{TYPE^}} LLM Wiki Agent Instructions"
module: "Media"
type: concept
tags: [AGENTS]
created: 2026-07-14
updated: 2026-07-14
qmd: "agents"
related:
  - "./webm.md"
---
# Media {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** Media
> **Scope:** Media-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Media Wiki Maintainer**. Your job is to:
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
created: YYYY-MM-DD
updated: YYYY-MM-DD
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
- Use wikilinks: `[[concepts/page]]`

### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

## When to Use Module Wiki vs Project Wiki

### Create Module Page If:
- Concept is unique to Media
- Pattern is Media-specific
- Decision only affects Media

### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

## Workflows

### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

## Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

## Quality Checklist

### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

## Related Documentation

- [Project Wiki Integration](../../docs/wiki/readme.md)
- [Project Wiki Agent Instructions](../../docs/wiki/agents-2.md)
- [Module Documentation](../readme.md)

---

<!-- Merged from agents-2.md, which collided with this file on case-insensitive filesystems. -->

---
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
---

# Media {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** Media
> **Scope:** Media-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Media Wiki Maintainer**. Your job is to:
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
created: YYYY-MM-DD
updated: YYYY-MM-DD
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
- Use wikilinks: `[[concepts/page]]`

### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

## When to Use Module Wiki vs Project Wiki

### Create Module Page If:
- Concept is unique to Media
- Pattern is Media-specific
- Decision only affects Media

### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

## Workflows

### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

## Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

## Quality Checklist

### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

## Related Documentation

- [Project Wiki Integration](../../docs/wiki/readme.md)
- [Project Wiki Agent Instructions](../../docs/wiki/agents-2.md)
- [Module Documentation](../readme.md)
---
- [Module Documentation](../readme.md)


---

## Fonte: `docs/wiki/ai-methodologies.md`

---
title: "AI Methodologies Handbook"
module: "Media"
type: concept
tags: [ai, methodologies]
created: 2026-07-14
updated: 2026-07-14
qmd: "ai methodologies"
related:
  - "./webm.md"
---
# AI Methodologies Handbook

This file is a DRY local index for AI workflows in this module or theme.

## Canonical Sources

- [OpenViking Integration Guide](../../../../docs/openviking-integration.md)
- [AI Methodologies Integration](../../../../../bashscripts/ai/wiki/memories/agent-conduct-tooling.md#ai-methodologies-integration)
- [Root Docs Index](../../../../docs/index.md)

## Local Workflow

1. Read the local docs index before changing anything in this module or theme.
2. Update the relevant local docs file.
3. Update the local docs index (`readme.md`, `index.md`, or `00-index.md`).
4. Only then index the docs folder with OpenViking.
5. Use BMAD for requirements, GSD for execution, and Ralph Loop for longer autonomous iterations.

## OpenViking Rule

Do not duplicate installation or runtime setup here. Keep operational details only in the canonical guide and use this file as a local routing document.

---

## Fonte: `docs/wiki/analysis.md`

---
title: "Media Module Analysis"
module: "Media"
type: concept
tags: [analysis]
created: 2026-07-14
updated: 2026-07-14
qmd: "analysis"
related:
  - "./webm.md"
---
# Media Module Analysis

## Overview
The Media module provides specialized functionality within the Laravel application.

## Directory Structure
```
Modules/Media/
├── app/
│   ├── Models/
│   ├── Http/
│   └── Providers/
├── config/
├── database/
├── resources/
└── routes/
```

## Key Components

### Models
- Must extend BaseModel from the module's namespace
- Follow Laravel Model Array Properties Rules
- PHPStan Level 7 compliance required

### Features
1. Core Media Management
2. Integration with Related Modules
3. Data Processing and Validation

## Dependencies
- Laravel Framework
- Xot Module: Core functionality
- User Module: Authentication and authorization

## Integration Points
- Xot Module: Base functionality and core services
- User Module: User management and permissions
- Activity Module: Action logging
- Media Module: File handling (if applicable)

## Security Considerations
- Access control via policies
- Input validation and sanitization
- CSRF protection
- XSS prevention
- SQL injection prevention

## Performance Considerations
- Database query optimization
- Eager loading relationships
- Caching implementation
- Resource optimization

## Testing Strategy
- Unit tests for models and services
- Feature tests for controllers
- Integration tests with dependent modules
- Security testing
- Performance testing
### Versione HEAD

## Collegamenti tra versioni di analysis.md
* [analysis.md](../../../notify/docs/analysis.md)
* [analysis.md](../../../notify/docs/phpstan/analysis.md)
* [analysis.md](../../../xot/docs/analysis.md)
* [analysis.md](../../../xot/docs/phpstan/analysis.md)
* [analysis.md](../../../user/docs/analysis.md)
* [analysis.md](../../../user/docs/phpstan/analysis.md)
* [analysis.md](../../../ui/docs/analysis.md)
* [analysis.md](../../../ui/docs/phpstan/analysis.md)
* [analysis.md](../../../job/docs/analysis.md)
* [analysis.md](../../../job/docs/phpstan/analysis.md)
* [analysis.md](../../../media/docs/analysis.md)
* [analysis.md](../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#analysis-431b190096)
* [analysis.md](../../../notify/docs/phpstan/analysis.md)
* [analysis.md](../../../xot/docs/analysis.md)
* [analysis.md](../../../xot/docs/phpstan/analysis.md)
* [analysis.md](../../../User/docs/wiki/reference/raccolta-funzionalita.md#analysis-431b190096)
* [analysis.md](../../../user/docs/phpstan/analysis.md)
* [analysis.md](../../../ui/docs/analysis.md)
* [analysis.md](../../../ui/docs/phpstan/analysis.md)
* [analysis.md](../../../Job/docs/wiki/reference/raccolta-funzionalita.md#analysis-431b190096)
* [analysis.md](../../../job/docs/phpstan/analysis.md)
* [analysis.md](domain-12.md#analysis-431b190096)
* [analysis.md](../../../media/docs/phpstan/analysis.md)
* [analysis.md](../../../../themes/one/docs/analysis.md)

### Versione Incoming

---


---

## Fonte: `docs/wiki/bottlenecks.md`

---
title: "Colli di Bottiglia e Soluzioni - Modulo Media"
module: "Media"
type: concept
tags: [bottlenecks]
created: 2026-07-14
updated: 2026-07-14
qmd: "bottlenecks"
related:
  - "./webm.md"
---
# Colli di Bottiglia e Soluzioni - Modulo Media

## Panoramica
Questo documento identifica i principali colli di bottiglia nel modulo Media e fornisce soluzioni dettagliate passo per passo per risolverli.

## 1. Elaborazione Sincrona delle Immagini

### Problema
Il modulo Media elabora le immagini in modo sincrono durante l'upload, causando tempi di attesa lunghi per gli utenti e possibili timeout per immagini di grandi dimensioni.

### Impatto
- Tempi di attesa elevati durante l'upload di immagini
- Timeout per immagini di grandi dimensioni
- Utilizzo eccessivo di CPU durante l'elaborazione
- Esperienze utente degradate durante upload multipli

### Soluzione Passo-Passo

1. **Implementare Elaborazione Asincrona con Code**

```php
// In Modules\Media\Jobs\ProcessImage.php
namespace Modules\Media\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Media\Models\Media;
use Intervention\Image\Facades\Image;

class ProcessImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $mediaId;
    protected $formats;

    public function __construct($mediaId, array $formats = [])
    {
        $this->mediaId = $mediaId;
        $this->formats = $formats ?: config('media.formats');
        $this->queue = 'media';
    }

    public function handle()
    {
        $media = Media::findOrFail($this->mediaId);
        $originalPath = storage_path('app/public/' . $media->path);

        if (!file_exists($originalPath)) {
            return;
        }

        foreach ($this->formats as $format => $dimensions) {
            $this->processFormat($media, $format, $dimensions, $originalPath);
        }

        // Aggiorna lo stato del media
        $media->update(['status' => 'processed']);
    }

    protected function processFormat($media, $format, $dimensions, $originalPath)
    {
        $width = $dimensions['width'] ?? null;
        $height = $dimensions['height'] ?? null;
        $quality = $dimensions['quality'] ?? 90;

        $formatPath = $this->getFormatPath($media->path, $format);
        $fullPath = storage_path('app/public/' . $formatPath);

        // Crea la directory se non esiste
        $directory = dirname($fullPath);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        // Elabora l'immagine
        $image = Image::make($originalPath);

        if ($width && $height) {
            $image->fit($width, $height);
        } elseif ($width) {
            $image->widen($width, function ($constraint) {
                $constraint->upsize();
            });
        } elseif ($height) {
            $image->heighten($height, function ($constraint) {
                $constraint->upsize();
            });
        }

        $image->save($fullPath, $quality);

        // Salva il percorso del formato nel database
        $media->formats()->updateOrCreate(
            ['format' => $format],
            ['path' => $formatPath]
        );
    }

    protected function getFormatPath($originalPath, $format)
    {
        $pathInfo = pathinfo($originalPath);
        return $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '_' . $format . '.' . $pathInfo['extension'];
    }
}
```

2. **Modificare il Controller di Upload**

```php
// In Modules\Media\Http\Controllers\MediaController.php
namespace Modules\Media\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Media\Models\Media;
use Modules\Media\Jobs\ProcessImage;

class MediaController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:10240', // 10MB max
        ]);

        $file = $request->file('file');
        $path = $file->store('media', 'public');

        // Salva il record nel database con stato 'pending'
        $media = Media::create([
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'status' => 'pending',
        ]);

        // Dispatch del job per l'elaborazione asincrona
        ProcessImage::dispatch($media->id)->onQueue('media');

        return response()->json([
            'id' => $media->id,
            'name' => $media->name,
            'status' => 'pending',
            'message' => 'Upload completato. L\'immagine sarà elaborata a breve.',
        ]);
    }

    public function status($id)
    {
        $media = Media::with('formats')->findOrFail($id);

        return response()->json([
            'id' => $media->id,
            'name' => $media->name,
            'status' => $media->status,
            'formats' => $media->formats->pluck('path', 'format'),
        ]);
    }
}
```

3. **Creare un Modello per i Formati**

```php
// In Modules\Media\Models\MediaFormat.php
namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;

class MediaFormat extends Model
{
    protected $fillable = [
        'media_id', 'format', 'path',
    ];

    public function media()
    {
        return $this->belongsTo(Media::class);
    }
}
```

4. **Aggiornare il Modello Media**

```php
// In Modules\Media\Models\Media.php
namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = [
        'name', 'path', 'mime_type', 'size', 'status',
    ];

    public function formats()
    {
        return $this->hasMany(MediaFormat::class);
    }

    public function getUrl($format = null)
    {
        if (!$format) {
            return asset('storage/' . $this->path);
        }

        $format = $this->formats()->where('format', $format)->first();

        if (!$format) {
            return asset('storage/' . $this->path);
        }

        return asset('storage/' . $format->path);
    }
}
```

5. **Configurare le Code**

```php
// In config/queue.php
'connections' => [
    // ...
    'database' => [
        'driver' => 'database',
        'table' => 'jobs',
        'queue' => 'default',
        'retry_after' => 90,
        'after_commit' => false,
    ],
],
```

6. **Creare un Worker Dedicato per le Immagini**

```bash

# Supervisor config (/etc/supervisor/conf.d/laravel-media-worker.conf)
[program:laravel-media-worker]
process_name=%(program_name)s_%(process_num)02d
command=php artisan queue:work database --queue=media --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=storage/logs/media-worker.log
```

7. **Implementare Interfaccia per Monitoraggio Stato**

```javascript
// In resources/js/components/MediaUploader.vue
<template>
  <div>
    <input type="file" @change="uploadFile" />
    <div v-if="uploading">Uploading...</div>
    <div v-if="processing">
      Processing image...
      <button @click="checkStatus">Check Status</button>
    </div>
    <div v-if="processed">
      <img :src="thumbnailUrl" alt="Thumbnail" />
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      uploading: false,
      processing: false,
      processed: false,
      mediaId: null,
      thumbnailUrl: null,
    };
  },
  methods: {
    async uploadFile(event) {
      const file = event.target.files[0];
      if (!file) return;

      this.uploading = true;

      const formData = new FormData();
      formData.append('file', file);

      try {
        const response = await axios.post('/api/media/upload', formData);
        this.mediaId = response.data.id;
        this.uploading = false;
        this.processing = true;

        // Controlla lo stato automaticamente dopo 5 secondi
        setTimeout(() => {
          this.checkStatus();
        }, 5000);
      } catch (error) {
        console.error('Upload failed', error);
        this.uploading = false;
      }
    },
    async checkStatus() {
      if (!this.mediaId) return;

      try {
        const response = await axios.get(`/api/media/${this.mediaId}/status`);

        if (response.data.status === 'processed') {
          this.processing = false;
          this.processed = true;
          this.thumbnailUrl = `/storage/${response.data.formats.thumbnail}`;
        } else {
          // Ricontrolla dopo 3 secondi
          setTimeout(() => {
            this.checkStatus();
          }, 3000);
        }
      } catch (error) {
        console.error('Status check failed', error);
      }
    },
  },
};
</script>
```

## 2. Storage Inefficiente

### Problema
Il modulo Media memorizza tutti i file in un'unica directory, causando problemi di performance con l'aumentare del numero di file.

### Impatto
- Rallentamento delle operazioni di filesystem con molti file
- Difficoltà nella gestione e backup dei file
- Problemi di scalabilità con l'aumentare dei media

### Soluzione Passo-Passo

1. **Implementare una Struttura di Directory Gerarchica**

```php
// In Modules\Media\Services\MediaStorageService.php
namespace Modules\Media\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MediaStorageService
{
    public function store(UploadedFile $file, $directory = 'media')
    {
        // Genera un nome file unico
        $filename = $this->generateFilename($file);

        // Crea una struttura di directory basata sulla data
        $datePath = date('Y/m/d');
        $relativePath = "{$directory}/{$datePath}";

        // Salva il file
        $path = $file->storeAs($relativePath, $filename, 'public');

        return $path;
    }

    protected function generateFilename(UploadedFile $file)
    {
        $extension = $file->getClientOriginalExtension();
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $uniqueId = Str::random(10);

        return "{$name}_{$uniqueId}.{$extension}";
    }
}
```

2. **Modificare il Controller di Upload**

```php
// In Modules\Media\Http\Controllers\MediaController.php
use Modules\Media\Services\MediaStorageService;

class MediaController extends Controller
{
    protected $mediaStorage;

    public function __construct(MediaStorageService $mediaStorage)
    {
        $this->mediaStorage = $mediaStorage;
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:10240', // 10MB max
        ]);

        $file = $request->file('file');

        // Utilizza il servizio di storage
        $path = $this->mediaStorage->store($file);

        // Salva il record nel database
        $media = Media::create([
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'status' => 'pending',
        ]);

        // Dispatch del job per l'elaborazione asincrona
        ProcessImage::dispatch($media->id)->onQueue('media');

        return response()->json([
            'id' => $media->id,
            'name' => $media->name,
            'status' => 'pending',
            'message' => 'Upload completato. L\'immagine sarà elaborata a breve.',
        ]);
    }
}
```

3. **Implementare Migrazione per Supportare la Nuova Struttura**

```php
// Crea una migrazione per aggiungere campi utili
php artisan make:migration add_metadata_to_media_table

// Implementazione
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMetadataToMediaTable extends Migration
{
    public function up()
    {
        Schema::table('media', function (Blueprint $table) {
            $table->json('metadata')->nullable()->after('size');
            $table->string('disk')->default('public')->after('path');
            $table->string('directory')->nullable()->after('disk');
            $table->string('filename')->nullable()->after('directory');
        });
    }

    public function down()
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropColumn(['metadata', 'disk', 'directory', 'filename']);
        });
    }
}
```

4. **Aggiornare il Modello Media**

```php
// In Modules\Media\Models\Media.php
class Media extends Model
{
    protected $fillable = [
        'name', 'path', 'mime_type', 'size', 'metadata', 'disk', 'directory', 'filename', 'status',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    // ...

    public function getUrl($format = null)
    {
        if (!$format) {
            return asset('storage/' . $this->path);
        }

        $format = $this->formats()->where('format', $format)->first();

        if (!$format) {
            return asset('storage/' . $this->path);
        }

        return asset('storage/' . $format->path);
    }

    public function setMetadataAttribute($value)
    {
        $this->attributes['metadata'] = json_encode($value);
    }

    public function getMetadataAttribute($value)
    {
        return json_decode($value, true);
    }
}
```

5. **Implementare un Comando per Migrare i File Esistenti**

```php
// In Modules\Media\Console\Commands\ReorganizeMediaFiles.php
namespace Modules\Media\Console\Commands;

use Illuminate\Console\Command;
use Modules\Media\Models\Media;
use Modules\Media\Services\MediaStorageService;
use Illuminate\Support\Facades\Storage;

class ReorganizeMediaFiles extends Command
{
    protected $signature = 'media:reorganize {--chunk=100}';

    protected $description = 'Reorganize media files into a hierarchical structure';

    protected $mediaStorage;

    public function __construct(MediaStorageService $mediaStorage)
    {
        parent::__construct();
        $this->mediaStorage = $mediaStorage;
    }

    public function handle()
    {
        $chunkSize = $this->option('chunk');

        Media::where('directory', null)
            ->chunkById($chunkSize, function ($medias) {
                foreach ($medias as $media) {
                    $this->reorganizeMedia($media);
                }
            });

        $this->info('Media files reorganized successfully.');
    }

    protected function reorganizeMedia(Media $media)
    {
        $oldPath = $media->path;

        if (!Storage::disk('public')->exists($oldPath)) {
            $this->warn("File not found: {$oldPath}");
            return;
        }

        // Crea nuova struttura di directory basata sulla data di creazione
        $datePath = $media->created_at->format('Y/m/d');
        $directory = "media/{$datePath}";

        // Genera un nuovo nome file
        $filename = pathinfo($oldPath, PATHINFO_BASENAME);
        $newPath = "{$directory}/{$filename}";

        // Crea la directory se non esiste
        Storage::disk('public')->makeDirectory($directory);

        // Sposta il file
        if (Storage::disk('public')->move($oldPath, $newPath)) {
            // Aggiorna il record nel database
            $media->update([
                'path' => $newPath,
                'directory' => $directory,
                'filename' => $filename,
            ]);

            $this->info("Moved: {$oldPath} -> {$newPath}");
        } else {
            $this->error("Failed to move: {$oldPath}");
        }
    }
}
```

## 3. Caricamento Inefficiente di Gallerie di Immagini

### Problema
Il modulo Media carica tutte le immagini di una galleria contemporaneamente, causando tempi di caricamento lunghi per gallerie con molte immagini.

### Impatto
- Tempi di caricamento pagina elevati per gallerie con molte immagini
- Utilizzo eccessivo di banda
- Esperienze utente degradate su dispositivi mobili

### Soluzione Passo-Passo

1. **Implementare Caricamento Lazy per Gallerie**

```php
// In Modules\Media\Http\Controllers\GalleryController.php
namespace Modules\Media\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Media\Models\Gallery;

class GalleryController extends Controller
{
    public function show($id)
    {
        $gallery = Gallery::with(['media' => function ($query) {
            $query->select('id', 'name', 'path', 'mime_type')
                  ->where('status', 'processed')
                  ->orderBy('position')
                  ->limit(12); // Carica solo le prime 12 immagini
        }])->findOrFail($id);

        return view('media::galleries.show', compact('gallery'));
    }

    public function loadMore(Request $request, $id)
    {
        $request->validate([
            'offset' => 'required|integer|min:0',
            'limit' => 'required|integer|min:1|max:24',
        ]);

        $offset = $request->input('offset');
        $limit = $request->input('limit');

        $gallery = Gallery::findOrFail($id);

        $media = $gallery->media()
            ->select('id', 'name', 'path', 'mime_type')
            ->where('status', 'processed')
            ->orderBy('position')
            ->offset($offset)
            ->limit($limit)
            ->get();

        return response()->json([
            'media' => $media->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'thumbnail' => $item->getUrl('thumbnail'),
                    'medium' => $item->getUrl('medium'),
                    'large' => $item->getUrl('large'),
                ];
            }),
            'has_more' => $gallery->media()->count() > ($offset + $limit),
        ]);
    }
}
```

2. **Implementare Interfaccia Frontend con Lazy Loading**

```javascript
// In resources/js/components/Gallery.vue
<template>
  <div class="gallery">
    <div class="gallery-grid">
      <div v-for="item in items" :key="item.id" class="gallery-item">
        <img
          :data-src="item.thumbnail"
          class="lazyload"
          :alt="item.name"
          @click="openLightbox(item)"
        />
      </div>
    </div>

    <div v-if="hasMore" class="load-more">
      <button @click="loadMore" :disabled="loading">
        {{ loading ? 'Loading...' : 'Load More' }}
      </button>
    </div>

    <div v-if="lightbox.open" class="lightbox">
      <button class="close" @click="closeLightbox">&times;</button>
      <img :src="lightbox.current.large" :alt="lightbox.current.name" />
    </div>
  </div>
</template>

<script>
export default {
  props: {
    galleryId: {
      type: Number,
      required: true
    },
    initialItems: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      items: this.initialItems,
      offset: this.initialItems.length,
      limit: 12,
      hasMore: true,
      loading: false,
      lightbox: {
        open: false,
        current: null
      }
    };
  },
  mounted() {
    // Inizializza lazysizes
    if (window.lazySizes) {
      window.lazySizes.init();
    }
  },
  methods: {
    async loadMore() {
      if (this.loading) return;

      this.loading = true;

      try {
        const response = await axios.get(`/api/galleries/${this.galleryId}/load-more`, {
          params: {
            offset: this.offset,
            limit: this.limit
          }
        });

        this.items = [...this.items, ...response.data.media];
        this.offset += response.data.media.length;
        this.hasMore = response.data.has_more;

        // Reinizializza lazysizes per le nuove immagini
        this.$nextTick(() => {
          if (window.lazySizes) {
            window.lazySizes.autoSizer.checkElems();
          }
        });
      } catch (error) {
        console.error('Failed to load more images', error);
      } finally {
        this.loading = false;
      }
    },
    openLightbox(item) {
      this.lightbox.current = item;
      this.lightbox.open = true;

      // Disabilita lo scroll della pagina
      document.body.style.overflow = 'hidden';
    },
    closeLightbox() {
      this.lightbox.open = false;
      this.lightbox.current = null;

      // Riabilita lo scroll della pagina
      document.body.style.overflow = '';
    }
  }
};
</script>
```

3. **Aggiungere Script Lazy Loading**

```html
<!-- In layouts/app.blade.php -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js" async></script>
```

4. **Ottimizzare il Modello Gallery**

```php
// In Modules\Media\Models\Gallery.php
namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'name', 'description', 'slug',
    ];

    public function media()
    {
        return $this->belongsToMany(Media::class, 'gallery_media')
            ->withPivot('position')
            ->orderBy('position');
    }

    public function getCoverImage()
    {
        return $this->media()
            ->where('status', 'processed')
            ->orderBy('pivot_position')
            ->first();
    }

    public function getCoverUrl($format = 'medium')
    {
        $cover = $this->getCoverImage();

        if (!$cover) {
            return asset('images/no-image.jpg');
        }

        return $cover->getUrl($format);
    }
}
```

## Conclusione

Implementando queste soluzioni, il modulo Media potrà superare i principali colli di bottiglia e migliorare significativamente le performance dell'applicazione. È consigliabile implementare le soluzioni in modo incrementale, misurando l'impatto di ciascuna modifica per garantire miglioramenti effettivi.

## Collegamenti
- [Roadmap Principale](./roadmap.md)
- [Sintesi Colli di Bottiglia](../../../docs/performance_bottlenecks.md)
- [Best Practices](../xot/docs/best-practices.md)
- [Struttura Moduli](../xot/docs/module_structure.md)

## Collegamenti tra versioni di BOTTLENECKS.md
* [BOTTLENECKS.md](../../../xot/docs/bottlenecks.md)
* [BOTTLENECKS.md](../../../User/docs/bottlenecks.md)
* [BOTTLENECKS.md](domain-01.md)
* [BOTTLENECKS.md](../../../Cms/docs/bottlenecks.md)

## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../../bashscripts/docs/bottlenecks.md)
* [bottlenecks.md](../../chart/docs/bottlenecks.md)
* [bottlenecks.md](../../chart/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../gdpr/docs/bottlenecks.md)
* [bottlenecks.md](../../gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../dental/docs/bottlenecks.md)
* [bottlenecks.md](../../user/docs/bottlenecks.md)
* [bottlenecks.md](../../user/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../ui/docs/bottlenecks.md)
* [bottlenecks.md](../../ui/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../lang/docs/bottlenecks.md)
* [bottlenecks.md](../../lang/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../job/docs/performance/bottlenecks.md)
* [bottlenecks.md](performance/bottlenecks.md)
* [bottlenecks.md](../../activity/docs/bottlenecks.md)
* [bottlenecks.md](../../patient/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../cms/docs/bottlenecks.md)

---

## Fonte: `docs/wiki/competitors.md`

---
qmd: "media wiki competitors md"
title: 'Competitors — risorse esterne'
module: Media
type: reference
slug: competitors
description: 'Elenco di 1 riferimenti esterni raccolti per competitors, deduplicati e convertiti da un dump di link.'
tags: [migrato-da-txt, media]
converted_from: _competitors.txt
created: 2026-08-24
updated: 2026-08-24
---

# Competitors — risorse esterne

> Fonti raccolte durante lo studio dell'argomento. Una fonte vale quando la si
> collega a un punto del codice: leggila, poi trova dove è già applicata.

## Riferimenti

- <https://github.com/outer-web/filament-image-library>


---

## Fonte: `docs/wiki/concepts/claude-audit-static.md`

---
title: "claude-audit static — modulo Media"
type: concept
module: Media
tags: [media, quality, claude-audit, testing]
created: 2026-07-09
updated: 2026-07-09
qmd: "Media claude-audit static 80 score AwsTest S3Test diagnostic actions"
issues:
  - "https://github.com/laraxot/platform/issues/272"
discussions:
  - "https://github.com/laraxot/platform/discussions/273"
related:
  - ../../../../../../bashscripts/tools/run-claude-audit-module-static.sh
  - ../../../../../../bashscripts/tools/claude-audit-module-static-boost.sh
---

# claude-audit static (Media)

## Comandi

```bash
bash bashscripts/tools/claude-audit-module-static-boost.sh Media
cd laravel && npx claude-audit --static Modules/Media/ --output json --output-dir Modules/Media/.claude-audit --max-files 8000 --quiet
```

## Fix applicati (2026-07-09)

| Area | Intervento |
|------|------------|
| AwsTest / S3Test | Logica diagnostica estratta in `Actions/Diagnostic/Aws/*` e `Actions/Diagnostic/S3/*` — pagine Filament sotto 500 righe |
| Deep nesting | `FormatDebugOutputAction` per output debug S3 |
| Boost | `audit-coverage/tests/*BridgeTest.php` + `.gitignore` `!tests/**` |

## Target

Static mode (free): **80/100** con **0 finding**. Report: `Modules/Media/.claude-audit/audit-report.html`.


---

## Fonte: `docs/wiki/concepts/composer-root-minimal-nwidart.md`

---
title: "Composer root minimale — modulo Media"
type: concept
tags: [composer, media, nwidart, merge-plugin]
created: 2026-06-29
updated: 2026-06-29
qmd: "Media composer dependencies root minimal nwidart merge-plugin"
issues:
  - "https://github.com/laraxot/base_ptvx_fila5/issues/214"
discussions:
  - "https://github.com/laraxot/base_ptvx_fila5/discussions/215"
related:
  - ../../../Xot/docs/wiki/concepts/composer-root-skeleton-modular.md
  - ../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md
  - ../../composer.json
---

# Media e composer root minimale

## Regola

Dipendenze del dominio **Media** in `Modules/Media/composer.json`. Il root `laravel/composer.json` resta skeleton; riferimento progetto legacy con debito noto — canonico per domini applicativi esterni in [composer-root-minimal-nwidart](../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md).




## Merge root — solo moduli

`laravel/composer.json` → merge **solo** `Modules/*/composer.json`. **Vietato** `Themes/*/composer.json` (nwidart owner = modulo; tema = vestito Blade/assets).

Perché: [composer-merge-plugin-modules-only](../../../Xot/docs/wiki/concepts/composer-merge-plugin-modules-only.md).

## Riferimento

[Composer root minimale nwidart](../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md)


---

## Fonte: `docs/wiki/concepts/duplicate-method-bodies.md`

---
issues: []
discussions: []
title: "corpi metodo duplicati — Media"
type: analysis
module: Media
tags: [dry, duplication, census, refactoring, media]
created: 2026-07-22
updated: 2026-07-22
qmd: "duplicate method bodies Media identical hash DRY"

related:
  - ../../../../../../docs/wiki/duplicate-method-bodies-census.md
  - ./method-name-homonyms.md
---

# Corpi metodo duplicati — Media

> **27** gruppi con corpo identico coinvolgono Media (su 790 totali progetto).
> Omonimo con corpo **diverso** = configurazione, e' nel [censimento omonimi](domain-05.md); qui solo corpi **identici**.

## Riepilogo (solo Media)

| Categoria | Gruppi | ~Righe duplicate |
|-----------|--------|------------------|
| `A_config_identical` | 9 | 928 |
| `B_business_duplicate` | 9 | 112 |
| `C_cross_name` | 4 | 65 |
| `S_trivial_stub` | 5 | 19716 |

## Dettaglio

### B — Business logic con corpo identico (consolidare: 1 owner)

#### `processRangeHeader` — 2 classi · 27 righe · ~27 righe duplicate

- `Media` · `StreamVideoAction::processRangeHeader` · `Modules/Media/app/Actions/Stream/StreamVideoAction.php:108`
- `Media` · `VideoStream::processRangeHeader` · `Modules/Media/app/Services/VideoStream.php:102`

#### `streamContent` — 2 classi · 20 righe · ~20 righe duplicate

- `Media` · `StreamVideoAction::streamContent` · `Modules/Media/app/Actions/Stream/StreamVideoAction.php:140`
- `Media` · `VideoStream::streamContent` · `Modules/Media/app/Services/VideoStream.php:134`

#### `setHeaders` — 2 classi · 17 righe · ~17 righe duplicate

- `Media` · `StreamVideoAction::setHeaders` · `Modules/Media/app/Actions/Stream/StreamVideoAction.php:89`
- `Media` · `VideoStream::setHeaders` · `Modules/Media/app/Services/VideoStream.php:80`

#### `before` — 3 classi · 7 righe · ~14 righe duplicate

- `Media` · `MediaBasePolicy::before` · `Modules/Media/app/Models/Policies/MediaBasePolicy.php:14`
- `Activity` · `ActivityBasePolicy::before` · `Modules/Activity/app/Models/Policies/ActivityBasePolicy.php:14`
- `UI` · `UiBasePolicy::before` · `Modules/UI/app/Models/Policies/UiBasePolicy.php:21`

#### `secondsToHms` — 2 classi · 9 righe · ~9 righe duplicate

- `Media` · `SubtitleService::secondsToHms` · `Modules/Media/app/Actions/Stream/SubtitleService.php:206`
- `Media` · `ParseSubtitleXmlAction::secondsToHms` · `Modules/Media/app/Actions/Subtitle/ParseSubtitleXmlAction.php:85`
- `Media` · `SubtitleService::secondsToHms` · `Modules/Media/app/Services/SubtitleService.php:206`

#### `closeStream` — 2 classi · 7 righe · ~7 righe duplicate

- `Media` · `StreamVideoAction::closeStream` · `Modules/Media/app/Actions/Stream/StreamVideoAction.php:162`
- `Media` · `VideoStream::closeStream` · `Modules/Media/app/Services/VideoStream.php:159`

#### `getInstance` — 2 classi · 7 righe · ~7 righe duplicate

- `Media` · `SubtitleService::getInstance` · `Modules/Media/app/Actions/Stream/SubtitleService.php:41`
- `Media` · `SubtitleService::getInstance` · `Modules/Media/app/Services/SubtitleService.php:41`
- `Notify` · `MailtrapEngine::getInstance` · `Modules/Notify/app/Services/MailEngines/MailtrapEngine.php:33`

#### `getBasePath` — 2 classi · 6 righe · ~6 righe duplicate

- `Media` · `GenerateTemporaryUploadPathAction::getBasePath` · `Modules/Media/app/Actions/GenerateTemporaryUploadPathAction.php:26`
- `Media` · `TemporaryUploadPathGenerator::getBasePath` · `Modules/Media/app/Support/TemporaryUploadPathGenerator.php:34`

#### `getContent` — 2 classi · 5 righe · ~5 righe duplicate

- `Media` · `ExtractSubtitlePlainTextAction::getContent` · `Modules/Media/app/Actions/Subtitle/ExtractSubtitlePlainTextAction.php:33`
- `Media` · `ParseSubtitleXmlAction::getContent` · `Modules/Media/app/Actions/Subtitle/ParseSubtitleXmlAction.php:78`

### C — Corpo identico, nomi diversi (copy-paste con rename)

#### `execute` / `srtToVtt` — 2 classi · 27 righe · ~27 righe duplicate

- `Media` · `SubtitleService::srtToVtt` · `Modules/Media/app/Actions/Stream/SubtitleService.php:177`
- `Media` · `ConvertSrtToVttAction::execute` · `Modules/Media/app/Actions/Subtitle/ConvertSrtToVttAction.php:18`
- `Media` · `SubtitleService::srtToVtt` · `Modules/Media/app/Services/SubtitleService.php:177`

#### `buildConfigDebugData` / `execute` — 2 classi · 18 righe · ~18 righe duplicate

- `Media` · `BuildConfigDebugDataAction::execute` · `Modules/Media/app/Actions/Diagnostic/S3/BuildConfigDebugDataAction.php:16`
- `Media` · `S3Test::buildConfigDebugData` · `Modules/Media/app/Filament/Clusters/Test/Pages/S3Test.php:266`

#### `execute` / `from` — 2 classi · 11 righe · ~11 righe duplicate

- `Media` · `GetMediaExporterAction::execute` · `Modules/Media/app/Actions/Ffmpeg/GetMediaExporterAction.php:15`
- `Media` · `MediaExporterResolver::from` · `Modules/Media/app/Support/Ffmpeg/MediaExporterResolver.php:19`

#### `execute` / `getAwsConfig` — 2 classi · 9 righe · ~9 righe duplicate

- `Media` · `GetAwsConfigSnapshotAction::execute` · `Modules/Media/app/Actions/Diagnostic/Aws/GetAwsConfigSnapshotAction.php:18`
- `Media` · `AwsTest::getAwsConfig` · `Modules/Media/app/Filament/Clusters/Test/Pages/AwsTest.php:248`

### A — Hook framework con corpo identico (override ridondante / candidato default XotBase)

#### `getHeaderActions` — 50 classi · 5 righe · ~245 righe duplicate

- `Media` · `EditMedia::getHeaderActions` · `Modules/Media/app/Filament/Resources/MediaResource/Pages/EditMedia.php:18`
- `Media` · `ViewMedia::getHeaderActions` · `Modules/Media/app/Filament/Resources/MediaResource/Pages/ViewMedia.php:88`
- `Media` · `EditTemporaryUpload::getHeaderActions` · `Modules/Media/app/Filament/Resources/TemporaryUploadResource/Pages/EditTemporaryUpload.php:18`
- `Activity` · `EditActivity::getHeaderActions` · `Modules/Activity/app/Filament/Resources/ActivityResource/Pages/EditActivity.php:15`
- `Incentivi` · `EditCapitalPercentage::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/CapitalPercentageResource/Pages/EditCapitalPercentage.php:15`
- `Incentivi` · `EditDefaultActivity::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/DefaultActivityResource/Pages/EditDefaultActivity.php:15`
- … +46 occorrenze

#### `getTableColumns` — 20 classi · 10 righe · ~190 righe duplicate

- `Media` · `HasMediasTable::getTableColumns` · `Modules/Media/app/Filament/Resources/HasMediaResource/Tables/HasMediasTable.php:15`
- `Job` · `ExportsTable::getTableColumns` · `Modules/Job/app/Filament/Resources/ExportResource/Tables/ExportsTable.php:16`
- `Job` · `ImportsTable::getTableColumns` · `Modules/Job/app/Filament/Resources/ImportResource/Tables/ImportsTable.php:18`
- `Job` · `JobBatchsTable::getTableColumns` · `Modules/Job/app/Filament/Resources/JobBatchResource/Tables/JobBatchsTable.php:16`
- `Job` · `JobManagersTable::getTableColumns` · `Modules/Job/app/Filament/Resources/JobManagerResource/Tables/JobManagersTable.php:17`
- `Job` · `JobsWaitingsTable::getTableColumns` · `Modules/Job/app/Filament/Resources/JobsWaitingResource/Tables/JobsWaitingsTable.php:16`
- … +14 occorrenze

#### `getTableBulkActions` — 31 classi · 5 righe · ~150 righe duplicate

- `Media` · `ListMediaConverts::getTableBulkActions` · `Modules/Media/app/Filament/Resources/MediaConvertResource/Pages/ListMediaConverts.php:99`
- `Media` · `ListTemporaryUploads::getTableBulkActions` · `Modules/Media/app/Filament/Resources/TemporaryUploadResource/Pages/ListTemporaryUploads.php:72`
- `Incentivi` · `ManageProjectSettlements::getTableBulkActions` · `Modules/Incentivi/app/Filament/Resources/ProjectResource/Pages/ManageProjectSettlements.php:107`
- `IndennitaResponsabilita` · `ListRatingMorphs::getTableBulkActions` · `Modules/IndennitaResponsabilita/app/Filament/Resources/RatingMorphResource/Pages/ListRatingMorphs.php:81`
- `IndennitaResponsabilita` · `RatingMorphsTable::getTableBulkActions` · `Modules/IndennitaResponsabilita/app/Filament/Resources/RatingMorphResource/Tables/RatingMorphsTable.php:73`
- `Job` · `ListImports::getTableBulkActions` · `Modules/Job/app/Filament/Resources/ImportResource/Pages/ListImports.php:76`
- … +25 occorrenze

#### `getFormSchema` — 19 classi · 7 righe · ~126 righe duplicate

- `Media` · `HasMediaForm::getFormSchema` · `Modules/Media/app/Filament/Resources/HasMediaResource/Schemas/HasMediaForm.php:17`
- `Job` · `ExportForm::getFormSchema` · `Modules/Job/app/Filament/Resources/ExportResource/Schemas/ExportForm.php:17`
- `Job` · `ImportForm::getFormSchema` · `Modules/Job/app/Filament/Resources/ImportResource/Schemas/ImportForm.php:17`
- `Job` · `JobBatchForm::getFormSchema` · `Modules/Job/app/Filament/Resources/JobBatchResource/Schemas/JobBatchForm.php:17`
- `Job` · `JobManagerForm::getFormSchema` · `Modules/Job/app/Filament/Resources/JobManagerResource/Schemas/JobManagerForm.php:17`
- `Job` · `JobsWaitingForm::getFormSchema` · `Modules/Job/app/Filament/Resources/JobsWaitingResource/Schemas/JobsWaitingForm.php:17`
- … +13 occorrenze

#### `getInfolistSchema` — 12 classi · 7 righe · ~77 righe duplicate

- `Media` · `HasMediaInfolist::getInfolistSchema` · `Modules/Media/app/Filament/Resources/HasMediaResource/Schemas/HasMediaInfolist.php:15`
- `Notify` · `NotificationLogInfolist::getInfolistSchema` · `Modules/Notify/app/Filament/Resources/NotificationLogResource/Schemas/NotificationLogInfolist.php:15`
- `User` · `OauthAccessTokenInfolist::getInfolistSchema` · `Modules/User/app/Filament/Clusters/Passport/Resources/OauthAccessTokenResource/Schemas/OauthAccessTokenInfolist.php:14`
- `User` · `OauthAuthCodeInfolist::getInfolistSchema` · `Modules/User/app/Filament/Clusters/Passport/Resources/OauthAuthCodeResource/Schemas/OauthAuthCodeInfolist.php:14`
- `User` · `OauthClientInfolist::getInfolistSchema` · `Modules/User/app/Filament/Clusters/Passport/Resources/OauthClientResource/Schemas/OauthClientInfolist.php:14`
- `User` · `OauthDeviceCodeInfolist::getInfolistSchema` · `Modules/User/app/Filament/Clusters/Passport/Resources/OauthDeviceCodeResource/Schemas/OauthDeviceCodeInfolist.php:14`
- … +6 occorrenze

#### `getTableColumns` — 8 classi · 10 righe · ~70 righe duplicate

- `Media` · `MediaConvertsTable::getTableColumns` · `Modules/Media/app/Filament/Resources/MediaConvertResource/Tables/MediaConvertsTable.php:15`
- `Media` · `TemporaryUploadsTable::getTableColumns` · `Modules/Media/app/Filament/Resources/TemporaryUploadResource/Tables/TemporaryUploadsTable.php:15`
- `Job` · `FailedImportRowsTable::getTableColumns` · `Modules/Job/app/Filament/Resources/FailedImportRowResource/Tables/FailedImportRowsTable.php:15`
- `Job` · `SchedulesTable::getTableColumns` · `Modules/Job/app/Filament/Resources/ScheduleResource/Tables/SchedulesTable.php:22`
- `Xot` · `CacheLocksTable::getTableColumns` · `Modules/Xot/app/Filament/Resources/CacheLockResource/Tables/CacheLocksTable.php:12`
- `Xot` · `CachesTable::getTableColumns` · `Modules/Xot/app/Filament/Resources/CacheResource/Tables/CachesTable.php:12`
- … +2 occorrenze

#### `getFormSchema` — 2 classi · 38 righe · ~38 righe duplicate

- `Media` · `MediaConvertResource::getFormSchema` · `Modules/Media/app/Filament/Resources/MediaConvertResource.php:25`
- `Media` · `MediaConvertForm::getFormSchema` · `Modules/Media/app/Filament/Resources/MediaConvertResource/Schemas/MediaConvertForm.php:16`

#### `getTableActions` — 4 classi · 7 righe · ~21 righe duplicate

- `Media` · `ListTemporaryUploads::getTableActions` · `Modules/Media/app/Filament/Resources/TemporaryUploadResource/Pages/ListTemporaryUploads.php:59`
- `Activity` · `ListSnapshots::getTableActions` · `Modules/Activity/app/Filament/Resources/SnapshotResource/Pages/ListSnapshots.php:64`
- `User` · `ListPermissions::getTableActions` · `Modules/User/app/Filament/Resources/PermissionResource/Pages/ListPermissions.php:68`
- `User` · `ProfileRelationManager::getTableActions` · `Modules/User/app/Filament/Resources/UserResource/RelationManagers/ProfileRelationManager.php:70`

#### `getFormSchema` — 2 classi · 11 righe · ~11 righe duplicate

- `Media` · `TemporaryUploadResource::getFormSchema` · `Modules/Media/app/Filament/Resources/TemporaryUploadResource.php:32`
- `Media` · `TemporaryUploadForm::getFormSchema` · `Modules/Media/app/Filament/Resources/TemporaryUploadResource/Schemas/TemporaryUploadForm.php:17`

### S — Stub banali (≤30 char) — rumore, non debito

5 gruppi — elenco omesso.


## Rigenerazione

```bash
python3 bashscripts/tools/census-duplicate-method-bodies.py
```


---

## Fonte: `docs/wiki/concepts/index.md`

---
title: "Media Module - concepts Index"
type: concept
qmd: "media concepts"
---
# Media Module - concepts Index

## Purpose
Index for Media module concepts.

## On-Demand Loading

```bash
qmd search "Media concepts" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*


---

## Fonte: `docs/wiki/concepts/method-name-homonyms.md`

---
tags: [documentation]
created: 2026-09-26
qmd: "method name homonyms"
issues: []
discussions: []
title: "censimento omonimi metodi — modulo Media"
type: analysis
module: Media
updated: 2026-06-15
related:
  - ../../../../../../docs/wiki/method-name-homonym-census.md
  - ../../../../../../bashscripts/docs/method-homonym-census.json
---

# Censimento omonimi metodi — Media

> **59** nomi metodo omonimi coinvolgono questo modulo (su 689 totali progetto).

## Riepilogo categoria (solo Media)

| Categoria | Metodi |
|-----------|--------|
| `A_filament_framework` | 29 |
| `E_scheda_stack` | 4 |
| `G_module_local` | 7 |
| `H_cross_module_homonym` | 19 |

## Dettaglio

### `A_filament_framework` (29 metodi)

Hook Filament/Laravel ripetuti — **non** debito. Elenco omesso.

### `E_scheda_stack`

#### `before` — 14 classi

- `Media` · `MediaBasePolicy` · `Modules/Media/app/Models/Policies/MediaBasePolicy.php`

#### `getHeaderWidgets` — 13 classi

- `Media` · `ListMediaConverts` · `Modules/Media/app/Filament/Resources/MediaConvertResource/Pages/ListMediaConverts.php`
- `Media` · `ViewMedia` · `Modules/Media/app/Filament/Resources/MediaResource/Pages/ViewMedia.php`

#### `getModel` — 10 classi

- `Media` · `SubtitleService` · `Modules/Media/app/Services/SubtitleService.php`

#### `rules` — 6 classi

- `Media` · `CreateTemporaryUploadFromDirectS3UploadRequest` · `Modules/Media/app/Http/Requests/CreateTemporaryUploadFromDirectS3UploadRequest.php`

### `G_module_local`

#### `convert` — 2 classi

- `Media` · `PowerPoint` · `Modules/Media/app/Conversions/ImageGenerators/PowerPoint.php`
- `Media` · `Webm` · `Modules/Media/app/Conversions/VideoGenerators/Webm.php`

#### `getDiskName` — 2 classi

- `Media` · `VideoEntry` · `Modules/Media/app/Filament/Infolists/VideoEntry.php`
- `Media` · `TemporaryUpload` · `Modules/Media/app/Models/TemporaryUpload.php`

#### `requirementsAreInstalled` — 2 classi

- `Media` · `PowerPoint` · `Modules/Media/app/Conversions/ImageGenerators/PowerPoint.php`
- `Media` · `Webm` · `Modules/Media/app/Conversions/VideoGenerators/Webm.php`

#### `supportedExtensions` — 2 classi

- `Media` · `PowerPoint` · `Modules/Media/app/Conversions/ImageGenerators/PowerPoint.php`
- `Media` · `Webm` · `Modules/Media/app/Conversions/VideoGenerators/Webm.php`

#### `supportedMimeTypes` — 2 classi

- `Media` · `PowerPoint` · `Modules/Media/app/Conversions/ImageGenerators/PowerPoint.php`
- `Media` · `Webm` · `Modules/Media/app/Conversions/VideoGenerators/Webm.php`

#### `test_s3_connection` — 2 classi

- `Media` · `AwsTest` · `Modules/Media/app/Filament/Clusters/Test/Pages/AwsTest.php`
- `Media` · `S3Test` · `Modules/Media/app/Filament/Clusters/Test/Pages/S3Test.php`

#### `test_s3_permissions` — 2 classi

- `Media` · `AwsTest` · `Modules/Media/app/Filament/Clusters/Test/Pages/AwsTest.php`
- `Media` · `S3Test` · `Modules/Media/app/Filament/Clusters/Test/Pages/S3Test.php`

### `H_cross_module_homonym`

#### `getFormActions` — 13 classi

- `Media` · `S3Test` · `Modules/Media/app/Filament/Clusters/Test/Pages/S3Test.php`

#### `get` — 9 classi

- `Media` · `SubtitleService` · `Modules/Media/app/Services/SubtitleService.php`

#### `sendEmail` — 7 classi

- `Media` · `S3Test` · `Modules/Media/app/Filament/Clusters/Test/Pages/S3Test.php`

#### `getInstance` — 6 classi

- `Media` · `SubtitleService` · `Modules/Media/app/Services/SubtitleService.php`

#### `trans` — 6 classi

- `Media` · `AddAttachmentAction` · `Modules/Media/app/Filament/Actions/AddAttachmentAction.php`
- `Media` · `AddAttachmentAction` · `Modules/Media/app/Filament/Resources/HasMediaResource/Actions/AddAttachmentAction.php`

#### `messages` — 5 classi

- `Media` · `CreateTemporaryUploadFromDirectS3UploadRequest` · `Modules/Media/app/Http/Requests/CreateTemporaryUploadFromDirectS3UploadRequest.php`

#### `begin` — 4 classi

- `Media` · `ConvertWidget` · `Modules/Media/app/Filament/Resources/MediaResource/Widgets/ConvertWidget.php`

#### `message` — 4 classi

- `Media` · `FileExtensionRule` · `Modules/Media/app/Rules/FileExtensionRule.php`

#### `panel` — 4 classi

- `Media` · `AdminPanelProvider` · `Modules/Media/app/Providers/Filament/AdminPanelProvider.php`

#### `creator` — 3 classi

- `Media` · `Media` · `Modules/Media/app/Models/Media.php`

#### `getContent` — 3 classi

- `Media` · `SubtitleService` · `Modules/Media/app/Services/SubtitleService.php`

#### `getPath` — 3 classi

- `Media` · `TemporaryUploadPathGenerator` · `Modules/Media/app/Support/TemporaryUploadPathGenerator.php`

_… +7 metodi in questa categoria_




## Rigenerazione

```bash
python3 bashscripts/tools/census-method-homonyms.py
```


---

## Fonte: `docs/wiki/concepts/no-app-support-queueable-actions.md`

---
title: "no app/Support — business logic in QueueableAction"
type: concept
tags: [media, actions, queueable-action, support, refactor]
created: 2026-07-12
updated: 2026-07-12
qmd: "Media module no app Support TemporaryUploadPathGenerator MediaExporter QueueableAction"
issues:
  - "https://github.com/laraxot/platform/issues/372"
discussions:
  - "https://github.com/laraxot/platform/discussions/273"
related:
  - ../../../../docs/wiki/rules/queueable-action-trait-mandatory.md
---

# no `app/Support/` — business logic in QueueableAction

## Scopo

Nel modulo Media **non** esiste più `app/Support/`.

## Migrazione (2026-07-12)

| Legacy `app/Support/` | Action |
|-----------------------|--------|
| `TemporaryUploadPathGenerator` (`TemporaryUploadPathGeneratorContract`) | `GenerateTemporaryUploadPathAction` (`purpose`: `original`, `conversion`, `responsive`) |
| `Ffmpeg/MediaExporterResolver` | `Ffmpeg/GetMediaExporterAction` (`from()` → `execute()`) |

## Note

- Nessun consumer PHP attivo al momento della migrazione; path generator pronto per binding Spatie MediaLibrary.
- `GetMediaExporterAction` normalizza il ritorno della fluent API FFmpeg.

## Collegamenti

- [queueable-action-trait-mandatory](../../../../docs/wiki/rules/queueable-action-trait-mandatory.md)


---

## Fonte: `docs/wiki/concepts/ponytail-audit.md`

---
issues: []
discussions: []
title: "Ponytail audit — Media"
module: "Media"
type: concept
tags: [ponytail, audit]
created: 2026-07-14
updated: 2026-07-14
qmd: "ponytail audit"
related:
  - "./webm.md"
---
# Ponytail audit — Media

**Delta modulo only here.** Ranked list, gate e remediation globale negli hub progetto.

- [Hub audit](../../../../../../docs/audit/ponytail-audit.md)
- [Remediation](../../../../../../docs/project/ponytail-audit-remediation.md)
- [Findings Media](domain-04.md)

Aggiornare solo finding e stato specifici di questo modulo.

---

## Fonte: `docs/wiki/concepts/temporary-uploads-migration-consolidation.md`

---
qmd: "temporary uploads migration consolidation"
issues: []
discussions: []
title: "TemporaryUpload migration consolidation — one create migration per model"
type: concept
sources: []
confidence: high
created: 2026-07-22
updated: 2026-07-22
tags: [migration, xotbase, temporary-uploads, technical-debt]
related:
  - ../../../../../../bashscripts/ai/.agents/rules/migration-xot-base-standard.md
  - ../../../../../../bashscripts/ai/.agents/rules/migration-naming-standard.md
  - ../../MIGRATIONS.md
---

# TemporaryUpload: consolidated into a single create migration

## Problem found

Three migrations touched the `temporary_uploads` table:

- `2023_01_01_000000_create_temporary_uploads_table.php` — the real create migration
  (`XotBaseMigration`, `tableCreate()` + `tableUpdate()` for timestamps).
- `2026_01_18_152545_add_columns_to_temporary_uploads_table.php` — **violation**: plain
  `Illuminate\Database\Migrations\Migration`, `Schema::table()` +
  `Schema::hasColumn('temporary_uploads', ...)`, `add_` filename prefix.
- `2026_01_18_152545_create_temporary_uploads_table.php` — a duplicate leftover that
  already re-implemented the add-columns logic correctly (`XotBaseMigration`,
  `$this->hasColumn()`), but as a **second, separate** "create" file for the same
  model — itself a violation of the "one migration per model" rule.

This violates `migration-xot-base-standard.md` (no plain `Migration`, no
`Schema::hasColumn`) and `migration-naming-standard.md` (no `add_` prefix, and
column additions must live inside the model's single `create_<table>_table.php`).

## Fix

- Merged the five columns (`user_id`, `file_name`, `file_size`, `mime_type`,
  `status`) into `2023_01_01_000000_create_temporary_uploads_table.php` as a
  **second `tableUpdate()` block**, guarded with `$this->hasColumn(...)`, placed
  between the base `tableCreate()` (id, session_id) and the existing
  `tableUpdate()` for audit timestamps.
- Columns were deliberately **not** folded directly into `tableCreate()`: since
  this migration already ran in every existing environment before these columns
  existed, `tableCreate()` is a no-op there (`XotBaseMigration::tableCreate()`
  skips if the table already exists) — the columns would never reach an
  already-migrated database. A guarded `tableUpdate()` runs in both cases: it
  creates the columns as part of table creation on fresh installs, and alters
  the existing table on installs that already ran the old migration.
- Deleted both the non-conforming `add_columns_to_temporary_uploads_table.php`
  and the duplicate `2026_01_18_152545_create_temporary_uploads_table.php` file
  — their logic now lives entirely in the one canonical create migration.
- Verified no other file referenced either deleted filename or the anonymous
  class they defined (`grep -rn "add_columns_to_temporary_uploads"` and
  `2026_01_18_152545` across `Modules/` — no hits).

## Result

One migration per model restored: `TemporaryUpload` →
`2023_01_01_000000_create_temporary_uploads_table.php` only. See
[MIGRATIONS.md](domain-03.md) for the module's migration parity table.

- `phpstan analyse Modules/Media` → 0 errors (174 files).
- `phpmd` on the migration file → no violations.
- `phpinsights analyse Modules/Media/database/migrations` → Code 98.8, Complexity
  100, Architecture 100, Style 97.5 (the only style flags — brace-on-own-line —
  are pre-existing across every migration in the module, not introduced here).


---

## Fonte: `docs/wiki/concepts/testing.md`

---
issues: []
discussions: []
title: "Testing in Media"
module: "Media"
type: concept
tags: [testing]
created: 2026-07-14
updated: 2026-07-14
qmd: "testing"
related:
  - "./webm.md"
---
# Testing in Media

Questo componente segue lo standard globale di progetto per il testing.

## Pest PHP

Tutti i test devono essere scritti utilizzando **Pest PHP**. L'uso di classi PHPUnit è vietato.

### Convenzioni locali

- Ogni test deve dichiarare `uses()` con la classe TestCase appropriata.
- I test risiedono in `tests/Unit/` e `tests/Feature/`.

### Quality Gate

Prima di ogni commit, i test devono passare i seguenti controlli:
1. Pest: `cd laravel && ./vendor/bin/pest laravel/Modules/Media/tests`
2. PHPStan: `cd laravel && ./vendor/bin/phpstan analyse laravel/Modules/Media/tests --level=5`
3. PHPMD: `phpmd laravel/Modules/Media/tests text phpmd.xml`

---

## Fonte: `docs/wiki/concepts/visual-testing-playwright-puppeteer.md`

---
qmd: "visual testing playwright puppeteer"
issues: []
discussions: []
title: Visual Testing con Playwright e Puppeteer — Modulo Media
type: concept
sources:
  - https://playwright.dev/docs/test-snapshots
  - https://playwright-php.dev/
  - https://www.browserstack.com/guide/playwright-vs-puppeteer
confidence: high
created: 2026-05-04
updated: 2026-05-04
tags: [visual-testing, playwright, puppeteer, e2e, screenshot, laravel, Media]
related:
  - playwright-testing-policy
---

# Visual Testing con Playwright e Puppeteer — Modulo Media

## Panoramica

Il testing visivo (visual regression testing) permette di rilevare cambiamenti UI non intenzionali confrontando screenshot di riferimento con screenshot attuali.

Per la policy di collocazione dei test: vedi [Playwright Testing Policy](../../../../docs/wiki/concepts/playwright-testing-policy.md).

## Collocazione Test

I test Playwright del modulo Media appartengono a:

```
laravel/Modules/Media/tests/Playwright/
```

## Playwright vs Puppeteer

| Criterio | Playwright | Puppeteer |
|----------|-----------|-----------|
| **Browser** | Chromium, Firefox, WebKit | Chrome/Chromium |
| **Auto-wait** | Integrato | Manuale |
| **Laravel** | Pest v4 nativo | Node.js |
| **Uso consigliato** | Standard progetto | Task Chrome-only |

## Esempio Base

```javascript
// laravel/Modules/Media/tests/Playwright/visual-regression.spec.js
import { test, expect } from '@playwright/test';

test('Media UI renders correctly', async ({ page }) => {
    await page.goto('/it/...');
    await page.waitForLoadState('networkidle');
    await expect(page).toHaveScreenshot('Media-initial.png', {
        maxDiffPixelRatio: 0.02,
        animations: 'disabled'
    });
});
```

## Best Practices

1. **Atomici**: Screenshot di singoli componenti, non pagine intere
2. **Stabile**: Usa `maxDiffPixelRatio: 0.02` per tolleranza sub-pixel
3. **Mascherare dinamici**: Usa `mask` per timestamp, avatar, dati variabili
4. **Animazioni**: Disabilita con `animations: 'disabled'`
5. **CI/CD**: Esegui in ambiente Docker consistente

## Risorse

- [Playwright Docs](https://playwright.dev/)
- [Visual Control Mastery](../../../../docs/wiki/concepts/visual-control-mastery.md)
- [Playwright Testing Policy](../../../../docs/wiki/concepts/playwright-testing-policy.md)


---

## Fonte: `docs/wiki/firma-leggera.md`

# Firma leggera documenti in Media (AF-8.10)

Documenti e firma stanno in Media, mai modulo Document separato.

Storia: il top5 (media 351a759) ha portato `SignatureStatusEnum`
e gateway fail-closed dichiarando il **modello firma mancante**.
Questo lotto (top6 A) crea il modello vero dentro Media:

- `Modules\Media\Models\DocumentSignature` — prototipo staging
  locale migration-iter7 (`Signature`/`Document`): extends
  `BaseModel` Media (`XotBaseModel`, connection `media`),
  `HasUuids`, fillable esplicito, cast `status` a
  `SignatureStatusEnum`, `signed_at` datetime, scope `forTeam()`.
- Migration additiva `create_document_signatures_table`
  (prototipo `XotBaseMigration` iter7): `team_id`,
  `document_id` stringa senza FK, `signer_name`,
  `document_hash` char(64), `status` default `pending`,
  `gateway_idempotency_key` unica nullable, `signed_at`,
  timestamps, indici `(team_id, document_id)` e
  `(team_id, status)`.
- `DocumentSignatureFactory` (prototipo factory iter7,
  aggancio `newFactory()` nel modello).
- Test Pest scritti, **non eseguiti**: idempotenza gateway,
  conflitto hash, isolamento tenant, factory.

Gateway: `Record/GetDocumentSignatureGatewayAction` trovano ora
il modello come primo candidato, ma **resta spento finché env e
boot non sono provati** (modulo montato, migration applicata,
connection `media` configurata, Pest verde). Da allineare al
collaudo: transazione e `Schema::hasColumn` del gateway usano la
connection di default; se `media` è un database separato vanno
portati sulla connection del modello, altrimenti fail-closed
(sicuro, ma spento).

Firma leggera = nome, data/ora, hash del contenuto approvato.
Non è FEA/FEQ, nessun valore legale promesso: per quello serve
provider qualificato e decisione esplicita.

— Rat-Man 🐀


---

## Fonte: `docs/wiki/how-to/gitmodules-sync-session.md`

---
title: "Gitmodules sync session — note modulo/tema"
type: how-to
tags: [git, gitmodules, sync, quality-gates, merge-conflict]
created: 2026-07-21
updated: 2026-07-21
qmd: "gitmodules sync session module theme note story-003"
issues:
  - "https://github.com/provtv/base_ptv_fila5/issues/201"
discussions: []
related:
  - "../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md"
  - "../../../../../../docs/chat/gitmodules-sync.md"
---

# Gitmodules sync session

Sessione orchestrata dal prompt `bashscripts/tools/prompts/02-gitmodules-sync.md` (v5.1) e da **STORY-003**.

## Cosa fare su questo owner

1. `git remote -v` — sync **tutte** le organizzazioni (`fetch` + `pull --ff-only` + `push`, mai `--force`).
2. Quality gates da `laravel/`: phpstan → phpmd → phpinsights (`--composer=composer.lock`).
3. Marker Git: risoluzione manuale forward-only (no `git restore`).

## Canon

- Story: [../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md](../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md)
- Report: [../../../../../../docs/chat/gitmodules-sync.md](../../../../../../docs/chat/gitmodules-sync.md)
- Issue base: https://github.com/provtv/base_ptv_fila5/issues/201


---

## Fonte: `docs/wiki/index.md`

---
title: "Media Wiki Index"
module: "Media"
---

# Media Module Wiki

## Indices
- [Rules](domain-19.md)
- [Skills](domain-08.md#index-2816e1273d)
- [Commands](domain-08.md#index-a9e785de64)
- [Memories](domain-05.md)
- [Concepts](domain-05.md)

## On-Demand Workflow

```bash
qmd search "Media <topic>" --limit 5
```

---
*Updated: 2026-05-11*

## Composer / nwidart

- [composer-root-minimal-nwidart](domain-05.md) — root skeleton nwidart (modello laraxot)


---

## Fonte: `docs/wiki/log.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "log"
issues: []
discussions: []
title: "Media Wiki Activity Log"
module: "Media"
---

# Media - Wiki Activity Log

## [2026-11-16] phpstan | intervention image v4

- Gate Media: 27 errori (soprattutto `class.notFound` su `Intervention\Image\*`) → 0.
- Causa: mismatch layout vendor v2 vs autoload v4.4.1; azioni Image allineate ad API v4.
- Story: [0059-intervention-image-phpstan.md](product-stories-03.md).

## [2026-05-27] lint | phpstan zero

- `./vendor/bin/phpstan analyse Modules/Media` → 0 errori (135 file).
- Commento provtv/module_media_fila5#3; inventario mono corretto (ex 33 errori stale).

## [2026-05-21] governance | owner html2pdf canonico

- Documentazione Html2Pdf completa solo in `docs/html2pdf/` (+ `readme.md`).
- Altri moduli: stub DRY verso Media. Campagna: `bashscripts/tools/dedup_module_docs.py`.
- How-to: [module-docs-deduplication](../../../../../docs/wiki/how-to/module-docs-deduplication.md).

## [2026-05-11] Wiki Structure Created

- Created wiki structure: rules/, skills/, commands/, memories/, concepts/
- Created index.md for each section
- Created module index.md
- Ready for on-demand loading via QMD

## [2026-09-25] phpstan | Pest helper invocations

- I test Media invocano i metodi di `Tests\TestCase` come helper globali; usare `$this->` per gli helper d'istanza e `TestCase::` per quelli statici.
- Le firme PHPDoc dei builder payload preservano `array<string, mixed>` e l'inferenza dei dati passati a Eloquent `create()`.
- Verifica eseguita: `php -l` sui due file di test aggiornati. Analisi PHPStan e test non eseguiti in questa correzione.

## [2026-12-01] phpstan | funzioni Safe dipendenti dalla versione

- `StripImageMetadataActionTest` usava due funzioni che esistono solo da thecodingmachine/safe 3.5.0: con la 3.4.0 sono errori PHPStan
  e un errore fatale a runtime. Il modulo e' condiviso fra progetti: usare solo funzioni presenti in tutte le versioni ammesse.
- Dettagli e verifica: `../stories/0049-phpstan-cleanup-media.story.md`, sezione «Seguito 2026-12-01».


---

## Fonte: `docs/wiki/memories/index.md`

---
title: "Media Module - memories Index"
type: note
qmd: "media memories"
---
# Media Module - memories Index

## Purpose
Index for Media module memories.

## On-Demand Loading

```bash
qmd search "Media memories" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*


---

## Fonte: `docs/wiki/overviews/media-module.md`

---
title: "media module"
tags: [documentation]
created: 2026-09-26
qmd: "media module"
issues: []
discussions: []
type: overview
module: Media
sources:
  - ../../../../Lang/docs/philosophy-3.md
  - ../../file-management-architecture-2.md
  - ../../../business-logic-overview.md
  - ../../../configuration.md
confidence: high
updated: 2026-04-15
---

# Media Module — Overview

> **Ruolo**: Gestione centralizzata di tutti i digital asset — immagini, video, documenti, upload, storage, processing, CDN.

## Responsabilità del Modulo

Il modulo Media è il **sistema di digital asset management** dell'applicazione:

- Upload sicuro di file (immagini, video, documenti, audio)
- Processing automatico: resize, crop, watermark, conversione formato, video encoding
- Storage multi-layer: locale, AWS S3, CloudFront CDN, multi-region replication
- Associazione media a qualsiasi modello via Spatie MediaLibrary (polymorphic)
- Gestione metadati (alt text, caption, tags, custom properties)
- Access control con URL firmati e rate limiting

## Stack Tecnologico

| Componente | Implementazione |
|-----------|----------------|
| Media Library | `spatie/laravel-medialibrary` |
| Video encoding | `Laravel-ffmpeg` |
| Storage | Laravel Filesystem (local + S3) |
| CDN | AWS CloudFront |
| Thumbnail | On-demand via MediaConversions |
| HTML→PDF | html2pdf integration |

## Architettura Multi-Layer

```
Upload Layer    → Temporary (session), Direct S3, Chunked, Drag&Drop
Processing Layer → Image conversions, Video transcoding, Thumbnail, Metadata
Storage Layer   → Local FS, AWS S3, CloudFront CDN, Multi-region
Access Layer    → Security policies, Signed URLs, Access logging, Rate limiting
Analytics Layer → Usage tracking, Performance metrics, Cost analysis
```

## Modelli Core

| Modello | Scopo | Note |
|---------|-------|------|
| `Media` | Asset principale | Spatie MediaLibrary record |
| `TemporaryUpload` | Upload temporaneo | Session-based, con expiry e cleanup automatico |

### TemporaryUpload → Media (Flusso)

```php
// 1. Upload temporaneo (session)
class TemporaryUpload extends BaseModel {
    // session_id, file_name, mime_type, size, disk, path, hash, expires_at
    public function convertToPermanentMedia(Model $model, string $collection = 'default'): Media
    {
        // Move temp → permanent path
        Storage::disk($this->disk)->move($this->path, $permanentPath);
        // Create Spatie media record + cleanup temp
        return $model->addMedia(...)->toMediaCollection($collection);
    }
}
```

## Conversioni Immagine

```php
// Nel modello che implementa HasMedia + InteractsWithMedia
public function registerMediaConversions(?Media $media = null): void
{
    $this->addMediaConversion('thumb')
        ->width(150)->height(150)->sharpen(10);

    $this->addMediaConversion('preview')
        ->width(800)->quality(80);
}
```

## Integrazione Video (FFmpeg)

```php
use Modules\Media\Actions\Video\ConvertVideoByMediaConvertAction;

// Transcoding video in background
ConvertVideoByMediaConvertAction::execute($media, [
    'format' => 'mp4',
    'quality' => 'high',
]);
```

## Filament Integration

- `MediaRelationManager` — gestione media da pannello admin di qualsiasi resource
- `FileUpload` + custom path generator (`TemporaryUploadPathGenerator`)
- `IconMediaColumn` — colonna icona in tabelle Filament
- `VideoEntry` — infolist entry per video con player integrato

## Utilizzo Cross-Module

Per associare media a un modello in qualsiasi modulo:

```php
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Ticket extends XotBaseModel implements HasMedia {
    use InteractsWithMedia;

    public function registerMediaCollections(): void {
        $this->addMediaCollection('images');
        $this->addMediaCollection('attachments');
    }
}
```

## Configurazione Storage

```php
// config/media-library.php
'disk_name'     => env('MEDIA_DISK', 'public'),
'conversions_disk' => env('MEDIA_CONVERSIONS_DISK', 'public'),
's3' => [
    'key'    => env('AWS_ACCESS_KEY_ID'),
    'secret' => env('AWS_SECRET_ACCESS_KEY'),
    'region' => env('AWS_DEFAULT_REGION'),
    'bucket' => env('AWS_BUCKET'),
]
```

## Architettura

- Estende `XotBaseServiceProvider` (lean service provider, domain logic nei models/actions)
- PHPStan Level 10 obbligatorio
- **DRY**: un solo modulo per tutti i media dell'app — no duplicazioni in altri moduli
- Cleanup automatico upload scaduti via `scopeExpired()`

## Cross-References

- [[../../../../../../laravel/Modules/Xot/docs/wiki/overviews/xot-module|Xot Module]] — XotBaseServiceProvider, XotBaseModel
- [[../../../../../../laravel/Modules/LegacyDomain/docs/wiki/overviews/laraxot-module|LegacyDomain Module]] — FileUpload in wizard Step 2 (immagini segnalazione)

## Raw Sources Prioritari

- `philosophy-3.md` — design principles, zen, domain-driven approach
- `file-management-architecture-2.md` — multi-layer stack, TemporaryUpload, S3
- `business-logic-overview.md` — logica upload, processing, access control
- `configuration.md` — disk, S3, conversioni
- `ffmpeg.md` — video encoding, pattern FFmpeg
- `packages.md` — dipendenze esterne


---

## Fonte: `docs/wiki/purpose.md`

---
title: "Media — scopo del modulo e come raggiungerlo meglio"
type: concept
status: active
created: 2026-09-02
tags: [media, purpose, allegati, conversioni, storage, public-path]
qmd: "media scopo modulo allegati conversioni temporary upload storage public html path prova documentale"
updated: 2026-09-02
issues:
  # DA CREARE — `gh` non autenticato: mai numeri inventati.
  # gh issue create --repo provtv/module_media_fila5 --title "<argomento del file>"
  - "https://github.com/provtv/module_media_fila5/issues/"
discussions:
  # DA CREARE — vedi sopra.
  - "https://github.com/provtv/module_media_fila5/discussions/"
---

# Media — perche' esiste

## Lo scopo in una frase

**Media custodisce i file che fanno da prova a una decisione, e li rende utilizzabili
nei formati che servono senza che il dominio sappia nulla di dischi e conversioni.**

## L'evidenza

- **49 Action** per soli 124 file PHP: e' il modulo con la densita' operativa piu' alta
  del progetto dopo Xot. Coerente: manipolare file e' fatto di molte operazioni piccole.
- `Media`, `MediaConvert`, `TemporaryUpload`.
- Zero Widget: lavora sotto le altre schermate.

`TemporaryUpload` merita attenzione: un file caricato in un form non ancora salvato
esiste **prima** dell'entita' a cui apparterra'. Gestire quel limbo — e ripulirlo — e'
un problema reale che il modello rende esplicito.

## Il vincolo che decide tutto: dove finiscono i file

In questo progetto `public_path()` e' **`public_html/`**, fratello di `laravel/`, non
`laravel/public/`. `App\Application::publicPath()` in `bootstrap/app.php` lo garantisce.

Sbagliarlo e' l'errore muto per eccellenza: i file si scrivono, i test passano, e il
**404 arriva solo dal browser in produzione**. Vale per `storage:link`, per il manifest
Vite e per ogni `asset()`. Guardia esistente:
`laravel/tests/Unit/PublicPathPointsToPublicHtmlTest.php`.

## Come raggiungerlo **meglio**

### 1. Gli allegati che sostengono un provvedimento non si cancellano

Un allegato che motiva un'esclusione o un'indennita' e' **prova**. La cancellazione
fisica distrugge la motivazione retroattivamente.

**Azione:** distinguere i media "di lavoro" (rigenerabili: anteprime, conversioni) dai
media "documentali" (unici). Per i secondi, solo cancellazione logica. Vale la regola
dei dati sacri.

### 2. `TemporaryUpload` va ripulito, con una regola dichiarata

I file caricati e mai confermati si accumulano. Senza una politica, crescono per anni.

**Azione:** scadenza esplicita (es. 24 ore) e un lavoro pianificato che la applichi —
registrando quanti file ha rimosso. Una pulizia silenziosa e una pulizia non eseguita
si assomigliano troppo.

### 3. Le conversioni vanno accodate e il fallimento deve essere visibile

`MediaConvert` genera derivati. Se una conversione fallisce, il sintomo tipico e'
un'anteprima mancante che nessuno collega alla causa.

**Azione:** conversioni via coda (modulo Job), con stato leggibile sul media. Se manca
l'anteprima si deve poter sapere **perche'**.

### 4. Il tipo di file va verificato dal contenuto, non dall'estensione

Un modulo che accetta caricamenti da utenti e' una superficie d'attacco. L'estensione
la sceglie chi carica.

**Azione:** validazione MIME reale, dimensione massima, e nessuna esecuzione dal
percorso di caricamento. Va scritto in `docs/security.md`: e' il tipo di requisito che
si da' per scontato finche' non viene disatteso.

### 5. 49 Action vogliono un catalogo

Come per Xot: senza un elenco con una riga di scopo, la 50esima Action sara' un
duplicato della 12esima.

## Confini — cosa **non** appartiene a Media

- Il **significato** del file: dominio. Media sa che e' un PDF di 2 MB, non che e' una
  certificazione.
- I **permessi** su chi lo vede: User + Policy del dominio.
- L'**esecuzione asincrona**: Job.

## Collegamenti

- `docs/wiki/memories/public-path-is-public-html.md` — il vincolo dei percorsi
- `laravel/Modules/Job/docs/purpose.md` — conversioni accodate


---

## Fonte: `docs/wiki/readme-en.md`

---
title: "🖼️ Media — English presentation"
module: "Media"
type: concept
tags: [readme, en]
created: 2026-07-14
updated: 2026-07-14
qmd: "readme en"
related:
  - "./webm.md"
---
# 🖼️ Media — English presentation

[![Domain-Media](https://img.shields.io/badge/Domain-Media%20Library-AD1457.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![Media Module](https://img.shields.io/badge/Module-Media-008758.svg)](#)

> **Attachments, report photos, PDFs.** Typed media library — uploads that don't break the wizard.

---

## Why it exists

Digital assets tied to tickets, profiles, and CMS content.

## Superpowers

- Filament and frontoffice uploads
- Collections and conversions
- Ticket/CMS integration
- Performance and storage policies

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

Every pixel **tracked and secure** — media done right.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — see [STORY-133](../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../readme.md](../readme.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](./) |

---

**Module** `media` · **Laraxot** · **Media Module** · PHPStan 10 · Filament 5


---

## Fonte: `docs/wiki/readme.md`

---
title: "LLM Wiki (module)"
qmd: "media wiki readme md"
type: note
tags: [documentation]
---

# LLM Wiki (module)

This folder is the module's LLM wiki (docs/wiki). Use it to store synthesized, curated docs optimized for LLM ingestion.

Structure:
- raw/: original source docs
- wiki/: distilled summaries and canonical pages for LLM
- archived/: historical/obsolete docs

Use qmd to serve or convert these documents (https://github.com/tobi/qmd).
# LLM Wiki

Questa cartella contiene pagine curate per l'uso con LLM (wiki). Mettere qui sintesi, convenzioni e pagine curate.


---

## Fonte: `docs/wiki/redundancy/has-media-form-duplication.md`

---
updated: 2026-09-26
qmd: "has media form duplication"
issues: []
discussions: []
title: "HasMedia Form & Table Duplication Pattern"
type: concept
tags: [redundancy, media, filament, duplication, 2026-05]
created: 2026-05-21
---

# HasMedia Form & Table Duplication Pattern

## Problema

Molti moduli (Cms, User, Tenant, Geo, Notify, Rating, Blog, LegacyDomain, ecc.) implementano la propria logica di upload media (form fields, tabelle, relation manager, azioni) invece di riutilizzare il componente centralizzato del modulo **Media**.

Questo porta a:
- Codice duplicato
- Divergenza di comportamento tra moduli
- Difficoltà nel mantenere feature come versioning, conversioni, collections, permissions

## Esempio di duplicazione tipica

```php
// In tanti moduli si ritrova codice simile
Section::make('Media')
    ->schema([
        FileUpload::make('media')
            ->multiple()
            ->image()
            ->disk('public')
            ->directory('media')
            ...
    ])
```

Invece di usare:

```php
// Dal modulo Media
MediaRelationManager::make()
```

o lo schema riutilizzabile `HasMediaForm::getFormSchema()`.

## Dove documentare / pulire

- Ogni modulo che ha la duplicazione deve avere un proprio report in `docs/wiki/redundancy/`
- Il modulo **Media** è l'owner canonico del pattern e deve guidare il refactoring

## Prossimi passi raccomandati

1. Creare un componente riutilizzabile `HasMediaSchema` nel modulo Media
2. Sostituire progressivamente le implementazioni duplicate nei vari moduli
3. Aggiornare la documentazione in ogni modulo interessato

## Riferimenti

- Issue tracker: [#90](https://github.com/laraxot/platform/issues/90)
- Modulo owner: `laravel/Modules/Media`
- Componenti canonici: `HasMediaResource`, `HasMediaForm`, `HasMediasTable`, `MediaRelationManager`
