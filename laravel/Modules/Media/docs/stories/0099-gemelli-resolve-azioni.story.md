---
title: "Togliere i gemelli Resolve di diagnostica S3 e exporter"
type: story
status: review
date: 2026-12-22
module: Media
related:
  - ../../../../Xot/docs/stories/4105-gemelli-resolve-tornati-accanto-ai-get.story.md
  - ../glossary.md
qmd: "bmad story media ResolveAwsS3ErrorSolutionAction ResolveMediaExporterAction Get"
---

# Togliere i gemelli Resolve di diagnostica S3 e exporter

## Context and Problem Statement

La diagnostica S3 chiama `GetAwsS3ErrorSolutionAction`. La conversione video chiama `GetMediaExporterAction`. Le copie `Resolve*` ripetono lo stesso corpo e non hanno chiamanti di produzione. Quale nome resta?

## Decision Drivers

- ADR Xot 0016.
- Il corpo eseguibile, normalizzato il nome, coincide con il `Get*`.

## Considered Options

- Tenere le copie.
- Cancellare i due file `Resolve*`.

## Decision Outcome

Chosen option: "cancellare le copie", because produzione e test usano già `Get*`.

### Consequences

- Good, because un solo exporter e una sola soluzione errore S3 sono ricercabili.
- Neutral, because i test esistenti puntano già alle classi `Get*`.

### Confirmation

- `./vendor/bin/pest Modules/Xot/tests/Unit/Actions/NoResolveActionNamingTest.php`

## Acceptance Criteria

- [x] Assenti `ResolveAwsS3ErrorSolutionAction.php` e `ResolveMediaExporterAction.php`
- [x] Glossario Media compilato
- [x] Sprint key aggiornata

## Esito

- Rimossi `ResolveAwsS3ErrorSolutionAction` e `ResolveMediaExporterAction`.
- Glossario Media compilato. Guardia naming verde nella story Xot 4105.
