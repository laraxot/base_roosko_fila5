---
title: "Cms — Indice Blocchi (legacy)"
type: index
tags: [module, cms, blocks, index, legacy]
created: 2026-07-20
updated: 2026-07-20
qmd: "cms blocchi indice legacy variante precedente header footer hero text"
issues:
  - "https://github.com/laraxot/module_cms_fila5/issues/44"
discussions:
  - "https://github.com/laraxot/module_cms_fila5/discussions/45"
related:
  - ./index.md
  - ./index-legacy-2.md
  - ../sections/index.md
  - ../README.md
  - ../index.md
  - ../roadmap/README.md
---
<!-- ponytail: variante legacy con contenuto duplicato/divergente dal canonico index.md, conservata per non perdere link storici. Consolidare manualmente e poi rimuovere. -->

# Indice della Documentazione - Blocchi CMS

## Collegamenti Correlati
- [Indice CMS](../index.md)
- [README CMS](../README.md)
- [Blocchi](../blocks.md)
- [Componenti Blocchi Contenuto](../wiki/reference/raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c)
- [Namespace Componenti Blocchi](../wiki/reference/raccolta-interfaccia-parte-c.md#namespace-componenti-blocchi-8ec82bf836)
- [Documentazione Generale](../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../docs/collegamenti-documentazione.md)

## Panoramica
I blocchi sono componenti riutilizzabili che compongono le sezioni del sito. Ogni blocco ha uno scopo specifico e può essere inserito in diverse sezioni tramite i file JSON di configurazione.

## Blocchi Disponibili

### Navigazione e Layout
- [Header](./header.md) - Blocco header con logo, navigazione e dropdown utente
- [Footer](../wiki/reference/raccolta-funzionalita.md#footer-1c262f5ef2) - Blocco footer con copyright, link e contatti
- [Navigation](../wiki/reference/raccolta-funzionalita-parte-a.md#navigation-7de0798b0d) - Blocco di navigazione personalizzabile
- [Container](./container.md) - Blocco container per strutturare il layout

### Contenuti
- [Hero](../wiki/reference/raccolta-funzionalita.md#hero-8989d2e759) - Blocco hero per sezioni in evidenza
- [Text](./text.md) - Blocco testo per contenuti testuali
- [CTA](../wiki/reference/raccolta-funzionalita.md#cta-e5e44504f0) - Blocco call-to-action per conversioni
- [Features](./features.md) - Blocco per elencare caratteristiche/servizi
- [Testimonials](./testimonials.md) - Blocco per testimonianze
- [Team](./team.md) - Blocco per presentare il team
- [FAQ](./faq.md) - Blocco per domande frequenti
- [Pricing](./pricing.md) - Blocco per piani tariffari

### Media
- [Image](./image.md) - Blocco per immagini singole
- [Gallery](./gallery.md) - Blocco per gallerie di immagini
- [Video](./video.md) - Blocco per contenuti video
- [Slider](./slider.md) - Blocco per carousel/slider

### Interattivi
- [Form](./form.md) - Blocco per form di contatto
- [Map](./map.md) - Blocco per mappe
- [Social](../wiki/reference/raccolta-funzionalita-parte-a.md#social-20c0f6f204) - Blocco per link social
- [Search](./search.md) - Blocco per ricerca

## Struttura dei Blocchi

Ogni blocco segue una struttura standardizzata:

1. **View Blade**: `Modules/Cms/resources/views/blocks/[nome-blocco].blade.php`
2. **Configurazione JSON**: Definita nei file `config/local/<directory progetto>/database/content/sections/[id].json`
3. **Stili CSS**: Definiti in `Themes/One/resources/css/blocks/[nome-blocco].css`

## Implementazione

L'implementazione di un blocco richiede:

1. Creazione della view Blade
2. Definizione della struttura JSON
3. Creazione degli stili CSS
4. Documentazione del blocco

## Best Practices

1. Mantenere i blocchi modulari e riutilizzabili
2. Evitare dipendenze tra blocchi
3. Supportare la responsività
4. Garantire l'accessibilità
5. Ottimizzare le performance
6. Documentare ogni blocco con esempi

## Note Importanti

- Ogni blocco deve essere autocontenuto e non dipendere da altri blocchi
- I blocchi devono supportare la localizzazione tramite le chiavi del file JSON
- L'implementazione deve seguire le convenzioni di naming del progetto


