---
title: "Lang ADR index"
module: Lang
qmd: "lang adr decisions authoring"
---

# Lang ADR index

This is the machine-readable inventory of architecture decisions owned by the **Lang** module.

An ADR records a difficult-to-reverse or surprising choice with a real trade-off. It states context, decision drivers, considered options, consequences, and a repeatable confirmation. A new decision supersedes an old one; it does not silently rewrite history.

## Decisions

- [0001-cambio-lingua-con-url-localizzato](0001-cambio-lingua-con-url-localizzato.md)
- [0002-translation-key-shape](0002-translation-key-shape.md)
- [0003-filament-labels-are-autoconfigured-by-lang-provider](0003-filament-labels-are-autoconfigured-by-lang-provider.md)
- [0004-filament-labels-from-module-translation-files](0004-filament-labels-from-module-translation-files.md)
- [0005-lang-owns-localization-data](0005-lang-owns-localization-data.md)
- [0006-language-switcher-standalone-view](0006-language-switcher-standalone-view.md)
- [0007-missing-translations-written-only-in-local](0007-missing-translations-written-only-in-local.md)
- [0008-voci-di-traduzione-non-si-cancellano](0008-voci-di-traduzione-non-si-cancellano.md)
- [0010-chiavi-mancanti-mai-scritte-da-una-visita](0010-chiavi-mancanti-mai-scritte-da-una-visita.md)

Stub superseded (puntano al canonico numerato): [lang-owns-localization-data](0005-lang-owns-localization-data.md),
[language-switcher-standalone-view](0006-language-switcher-standalone-view.md).

## Authoring

Use the shared template and rules in [Xot ADR standards](../../../Xot/docs/adr/README.md). Do not create an ADR for a local implementation detail or an unverified hypothesis.
