---
title: "Xot — documentazione"
qmd: "xot readme indice documentazione XotBase asset symlink bmad wiki"
type: index
status: active
module: Xot
created: 2026-10-08
updated: 2026-12-22
tags: [documentation, index, xot]
issues:
  - "https://github.com/laraxot/base_quaeris_fila5/issues/174"
discussions:
  - "https://github.com/laraxot/base_quaeris_fila5/discussions/175"
---

# Xot — documentazione

Xot è il modulo fondazionale Laraxot: tutti gli altri moduli estendono le sue classi
`XotBase*` (resource, pagine, tabelle, policy, service provider), leggono la
configurazione da `XotData` e risolvono gli asset con `AssetAction`. È la sede
canonica delle decisioni architetturali, delle regole e delle storie BMAD del
modulo, e l'**indice canonico** della cartella `docs/` (`00-index.md` rimanda qui).

## Da dove partire

- [Contratto delle classi XotBase](contracts/xotbase-classes.md) — cosa Xot garantisce a chi lo estende.
- [Glossario](glossary.md) — termini del modulo e dove stanno nel codice.
- [Architettura](architecture/) — XotBase, struttura dei moduli, regole Laraxot.
- [Standard](standards/) — naming, namespace, coding standard.
- [Indice](00-index.md) — mappa di questa cartella.
- [Harness per agenti](concepts/agent-harness-guide.md) — perché ogni modulo e tema ha `docs/adr/` e `docs/contracts/`, guard, lezioni.
- [ADR di Xot](adr/README.md) · [Contratti di Xot](contracts/README.md) · [Regola ADR e contratti](rules/action-behavioral-contract.md).

## Asset, symlink e temi

- [Asset pubblici via symlink](wiki/concepts/public-html-symlink-assets.md) — `public_html/assets/<modulo>`
  e `public_html/themes/<Tema>` sono symlink relativi; `AssetAction` restituisce solo l'URL, non copia.
- [Workflow asset dei temi](theme-assets-workflow.md) — `npm run build` scrive direttamente nella
  `public/` del tema; non esiste più `npm run copy`.
- [Comandi `xot:module-link` / `xot:theme-link`](wiki/reference/raccolta-funzionalita.md#xot-asset-links-5aa6fc089a) — creano o
  riparano i symlink.
- [Regola symlink dei temi](wiki/rules/theme-public-symlink.md).

## Filament

- [XotBasePage, form e vista generica](filament/xotbasepage-form-and-generic-view.md).

## Qualità, test, PHPStan

- [PHPStan](../../../../docs/wiki/concepts/phpstan-toolchain-integrity.md) — perimetro dei controlli e [checkpoint condiviso](../../../../docs/stories/phpstan-toolchain-verification.story.md).
- [Esecuzione dei test](../../../../docs/rules/eseguire-i-test-rule.md) — verificare prima che tutte le connessioni usino database `*_test` isolati con dati sintetici.
- [Analisi qualità](quality-analysis/).
- [Standard di qualità del codice](code-quality.md).
- [Migrazioni e protezione dei dati nei test](adr/0013-dati-sacri-migrazioni-e-test.md).

## BMAD, ECC e storie

- [Indice BMAD](bmad/index.md) — audit, piano di miglioramento, epiche, storie in `stories/` (ADR 0059).
- [Indice ECC](ecc/00-index.md) — gate di verifica.
- [Storie operative](stories/) — tra cui [audit qualità](stories/0182-audit-qualita.story.md).
- [Decision log](decision-log.md).

## Wiki (second brain)

- [Istruzioni per la wiki](wiki/AGENTS.md) e [concetti](wiki/concepts/).

## Fuori dal modulo

- [Indice generale del progetto](../../../../docs/index.md)

Le directory storiche o duplicate (`consolidated/`, `parcheggio/`, `-integration/`, …) vengono
classificate progressivamente; non sono fonte canonica e non vengono cancellate automaticamente.
