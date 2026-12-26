---
title: "Topic index"
type: digest
status: active
qmd: "digest ceiling 100 index"
---

# Topic index

Sintesi automatica di 12 documenti (chiave `index`).

## Media — indice BMAD

_Fonte: `bmad/index.md`_

# Media — indice BMAD

## Canonico

- [Entry point audit 2026-11-16](./00-index.md): [purpose](./purpose.md), [architecture](./architecture.md), [decision-log](./decision-log.md), [epics](./epics.md), [brainstorming](./brainstorming.md), [audit](./audit.md), [piano](../../bmad/piano-miglioramento.md), [story](./stories/0031-module-bmad-audit.story.md)
- [README BMAD](./readme.md)
- [Architettura](./architecture/)
- [Brainstorming](./brainstorming/)
- [Epiche](./epics/)
- [Stories](./stories/)
- [Wiki del modulo](../wiki/)

## Legacy da consultare, non da estendere

- [Integration](../_integration/)
- [Archivio wiki](../wiki/_archive/)
- [Superseded wiki](../wiki/superseded/)
- [Raw/import](../raw/)
- [Roadmap](../roadmap/)
- [Chat](../chat/)

La documentazione nuova va in `docs/bmad/`; i duplicati restano referenziati finché una story dedicata non ne decide la migrazione.

## Html2Pdf - Panoramica e Installazione

_Fonte: `html2pdf/index.md`_

# Html2Pdf - Panoramica e Installazione

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](./usage.md)
*   [Guida agli Stili](./styling.md)
*   [Funzionalità Avanzate](./advanced.md)
*   [Integrazione con Laravel e Best Practices](./laravel.md)
*   [Configurazione della Sicurezza](./security.md)

---

## 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su TCPDF, supporta PHP 7.2-8.4.

**Repository:** https://github.com/spipu/html2pdf
**Versione utilizzata:** ^5.2 → **Aggiornato a 5.3.3** (Giugno 2025)
**Licenza:** OSL-3.0

---

## 🆕 **Novità Versione 5.3.x (2025)**

### 🔒 **Security Service Avanzato**
Html2Pdf 5.3+ include un [servizio di sicurezza](./security.md) configurabile per proteggere da accessi non autorizzati.

### 📝 **Supporto Readonly Attributes**
Nuovo supporto per attributi `readonly` negli elementi input e textarea.

## Media Module Wiki Index

_Fonte: `llm-wiki/index.md`_

# Media Module Wiki Index

> **Module**: Media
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

## Media Module - Roadmap

_Fonte: `roadmap/index.md`_

# Media Module - Roadmap

> Sistema universale per gestione, trasformazione e ottimizzazione file multimediali.

## Indice

- [Visione](vision.md)
- [Fasi di sviluppo](phases.md)
- [Checklist qualità](quality.md)
- [Current State](01-current-state.md)
- [Goals](02-goals.md)
- [Workstreams](03-workstreams.md)
- [Milestones](04-milestones.md)
- [Risks](../reference/raccolta-storie-e-requisiti-parte-a.md#05-risks-a3c00940d0)

## Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Test coverage | Target > 85% |

## Collegamenti

- [00-index modulo](../00-index.md)

## Media Module Wiki

_Fonte: `wiki/INDEX.md`_

# Media Module Wiki

## Indices
- [Rules](rules/index.md)
- [Skills](skills/index.md)
- [Commands](commands/index.md)
- [Memories](memories/index.md)
- [Concepts](concepts/index.md)

## On-Demand Workflow

```bash
qmd search "Media <topic>" --limit 5
```

---
*Updated: 2026-05-11*

## Composer / nwidart

- [composer-root-minimal-nwidart](../concepts/composer-root-minimal-nwidart.md) — root skeleton nwidart (modello laraxot)

## Media Module - commands Index

_Fonte: `wiki/commands/INDEX.md`_

# Media Module - commands Index

## Purpose
Index for Media module commands.

## On-Demand Loading

```bash
qmd search "Media commands" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*

## Media Module - concepts Index

_Fonte: `wiki/concepts/INDEX.md`_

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

## Media Module Wiki

_Fonte: `wiki/index.md`_

# Media Module Wiki

## Indices
- [Rules](rules/index.md)
- [Skills](skills/index.md)
- [Commands](commands/index.md)
- [Memories](memories/index.md)
- [Concepts](concepts/index.md)

## On-Demand Workflow

```bash
qmd search "Media <topic>" --limit 5
```

---
*Updated: 2026-05-11*

## Composer / nwidart

- [composer-root-minimal-nwidart](../concepts/composer-root-minimal-nwidart.md) — root skeleton nwidart (modello ptv)

---

<!-- Merged from index.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Media Wiki Index"
module: "Media"

## Media Module - memories Index

_Fonte: `wiki/memories/INDEX.md`_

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

## Media Module - rules Index

_Fonte: `wiki/rules/INDEX.md`_

# Media Module - rules Index

## Purpose
Index for Media module rules.

## On-Demand Loading

```bash
qmd search "Media rules" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*

- [context-overflow-prevention](../../../../../docs/wiki/rules/context-overflow-prevention.md) — prevenzione 262K token overflow; file vietati; tool output compression

## Indice regole — Modulo Media

_Fonte: `wiki/rules/index.md`_

# Indice regole — Modulo Media

## Scopo

Raccoglie le regole operative specifiche del modulo `Media`.

## Ricerca rapida (on-demand)

```bash
qmd search "Media rules" --limit 5
```

## Regole

- [commit e push dopo modifiche al modulo](../reference/raccolta-conoscenza.md#module-commit-push-after-change-a7b5931953)

---

<!-- Merged from index.md, which collided with this file on case-insensitive filesystems. -->

# Media Module - rules Index

## Purpose
Index for Media module rules.

## On-Demand Loading

```bash
qmd search "Media rules" --limit 5
```

## Media Module - skills Index

_Fonte: `wiki/skills/INDEX.md`_

# Media Module - skills Index

## Purpose
Index for Media module skills.

## On-Demand Loading

```bash
qmd search "Media skills" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*
