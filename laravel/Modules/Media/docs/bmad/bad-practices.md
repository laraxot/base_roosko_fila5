---
title: "Bad Practices — Modulo Media"
type: concept
tags: [media, docs, bad-practices, svg]
created: 2026-07-14
updated: 2026-12-03
module: Media
bmad_id: MEDIA-bad-practices
domain: media-module
status: active
version: 1.0.0
qmd: "media bad practices SVG asset location resources/svg DRY sanitizzazione inline"
issues: []
discussions: []
related:
  - ../wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f
  - ../../../Geo/docs/wiki/reference/raccolta-conoscenza.md#svg-asset-location-5ebe7f805d
---

# Bad Practices — modulo Media

Cosa **non** fare quando si gestiscono asset grafici nel modulo Media.

- ❌ Violare la regola sulla collocazione degli SVG (vedi
  [svg-asset-location.md](../../../Geo/docs/wiki/reference/raccolta-conoscenza.md#svg-asset-location-5ebe7f805d)) usando
  percorsi arbitrari.
- ❌ Usare `img/svg` invece della cartella corretta `resources/svg/` del
  modulo.
- ❌ Duplicare gli stessi file SVG fra più moduli (viola DRY).
- ❌ Omettere gli attributi di dimensione nel markup SVG.
- ❌ Inserire SVG inline senza sanitizzazione.

## Violazione critica

```php
// ❌ SBAGLIATO: SVG in una posizione non standard
<img src="public/images/markers/default.svg">

// ✅ CORRETTO: SVG nella posizione standard, risolto dal componente
@svg('map-marker.svg')
```

Il percorso standard esiste in tutti i moduli (`Modules/<Modulo>/resources/svg/`):
è quello che `@svg()` risolve, ed è il motivo per cui un `<img src="public/...">`
funziona in locale e si rompe appena il deploy cambia `public_path()` — in
questo progetto `public_path()` è `public_html/` ([purpose.md](./purpose.md)).
