---
title: "Cms — Indice Sezioni (legacy)"
type: index
tags: [module, cms, sections, index, legacy]
created: 2026-07-20
updated: 2026-07-20
qmd: "cms sezioni indice legacy variante precedente header footer"
issues:
  - "https://github.com/laraxot/module_cms_fila5/issues/44"
discussions:
  - "https://github.com/laraxot/module_cms_fila5/discussions/45"
related:
  - ./index.md
  - ./index-legacy-2.md
  - ../blocks/index.md
  - ../README.md
  - ../index.md
  - ../roadmap/README.md
---
<!-- ponytail: variante legacy con contenuto duplicato/divergente dal canonico index.md, conservata per non perdere link storici. Consolidare manualmente e poi rimuovere. -->

# Indice della Documentazione - Sezioni CMS

## Collegamenti Correlati
- [Indice CMS](../index.md)
- [README CMS](../README.md)
- [Sezioni](../wiki/reference/raccolta-funzionalita-parte-f.md#sections-2212cf9680)
- [Gestione Sezioni](../wiki/reference/raccolta-funzionalita-parte-f.md#section-management-4eb0750391)
- [Documentazione Generale](../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../docs/collegamenti-documentazione.md)
- [Implementazione nell'UI](../../../ui/docs/sections/index.md)
- [Implementazione nel Tema One](../../../../themes/one/docs/sections/index.md)

## Panoramica
Le sezioni sono componenti strutturali che compongono le pagine del sito. Ogni sezione può contenere diversi blocchi e viene definita tramite file JSON di configurazione.

## Sezioni Principali

### Header
- [Header](../wiki/reference/raccolta-funzionalita-parte-f.md#header-e64e0f0caa) - Documentazione generale dell'header
- [Header Section](../wiki/reference/raccolta-funzionalita-parte-f.md#header-section-9a6deec4be) - Struttura e implementazione della sezione header
- [Header con Lingua e Dropdown Utente](../wiki/reference/raccolta-funzionalita-parte-f.md#header-language-user-dropdown-188a4e413d) - Implementazione completa del dropdown utente e selettore lingua
- [Header con Lingua e Avatar](../wiki/reference/raccolta-funzionalita-parte-f.md#header-language-avatar-implementation-4006c5ac62) - Implementazione dell'avatar utente e selettore lingua
- [Selettore Lingua con Bandiere](../wiki/reference/raccolta-funzionalita-parte-f.md#header-language-selector-with-flags-544351e321) - Implementazione del selettore lingua con bandiere

### Footer
- [Footer Section](../wiki/reference/raccolta-funzionalita-parte-f.md#footer-section-76dc63648b) - Struttura e implementazione della sezione footer

## Struttura delle Sezioni

Ogni sezione segue una struttura standardizzata:

1. **File di Configurazione**: `config/local/<directory progetto>/database/content/sections/[id].json`
2. **Blocchi**: Componenti riutilizzabili che compongono la sezione
3. **Stili**: Definiti nei file CSS del tema

## Implementazione JSON

La struttura JSON tipica di una sezione include:

```json
{
  "id": 1,
  "name": {
    "it": "Nome Sezione",
    "en": "Section Name"
  },
  "slug": "nome-sezione",
  "blocks": [
    {
      "name": "Blocco 1",
      "type": "blocco1",
      "view": "cms::blocks.blocco1",
      "data": {
        "it": {
          // Contenuti in italiano
        },
        "en": {
          // Contenuti in inglese
        }
      }
    }
  ],
  "attributes": {
    "class": "classe-css",
    "id": "id-html"
  }
}
```

## Best Practices

1. **Localizzazione**: Raggruppare i contenuti per lingua usando le chiavi di lingua (it, en)
2. **Struttura Coerente**: Mantenere una struttura coerente tra le sezioni
3. **Blocchi Riutilizzabili**: Utilizzare blocchi riutilizzabili per massimizzare l'efficienza
4. **Validazione**: Validare i file JSON prima dell'utilizzo
5. **Performance**: Ottimizzare le prestazioni limitando la complessità delle sezioni

## Note Importanti

- Le sezioni vengono caricate dinamicamente in base alla richiesta
- La lingua corrente viene utilizzata per filtrare i contenuti visibili
- I blocchi devono esistere come view Blade nella directory `Modules/Cms/resources/views/blocks`
- Tutte le modifiche alle strutture JSON devono essere documentate

## Regole di Implementazione

- **MAI utilizzare percorsi assoluti** nei file JSON
- Utilizzare sempre percorsi relativi per i collegamenti
- I riferimenti ai blocchi devono sempre utilizzare la notazione `cms::blocks.nome-blocco`
- I valori tradotti devono essere organizzati per lingua come nell'esempio sopra


