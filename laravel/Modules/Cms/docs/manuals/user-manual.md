---
title: "Manuale utente Cms"
type: user-manual
status: active
module: Cms
updated: 2026-11-30
---

# Manuale utente Cms

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel [manuale actor-oriented](../wiki/reference/raccolta-funzionalita-parte-d.md#manuale-uso-attori-6680cd78d3).
Cms risolve slug, contenuti, blocchi e middleware delle pagine.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite/utente | Consulta pagine e blocchi pubblicati, se i middleware della pagina lo consentono. |
| Gruppo/editor | Cura contenuti con i permessi `page.*`, `page_content.*`, `section.*`, `menu.*`, `module.*`. |
| `cms::admin` | Supera le policy Cms. |
| Super-admin | Supera le policy Cms e gestisce la configurazione. |

Il tema non deve duplicare una pagina CMS con un alias Folio.

## Evidenza visuale

![Front office condiviso che consuma contenuti CMS](assets/front-office-home.png)

Front office condiviso che consuma contenuti CMS.
