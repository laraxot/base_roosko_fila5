---
title: "Index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "index"
issues: []
discussions: []
---

# Media Module Documentation

**Last Update**: Feb 2026
**Status**: Active Development

## Quick Start

- [Glossario](./glossary.md) - termini e classi del modulo

## Core Features

- **Multi-format Files**: Immagini, video, documenti, audio
- **Upload**: Drag-and-drop, multi-upload
- **Media Library**: Gestione file (spatie/laravel-medialibrary)
- **Image Processing**: Ottimizzazione immagini (intervention/image)
- **Video Conversion**: Conversione video (FFmpeg)
- **CDN Integration**: Integrazione CDN

## Standards

Vedi anche: [bashscripts/ai/.agents/docs/architecture-rules.md#critical-rules](../../../.agents/docs/critical-rules.md)

## Collegamenti Correlati
- [Documentazione Generale <nome progetto>](../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../docs/collegamenti-documentazione.md)
- [Standard di Documentazione](../../../../../docs/documentation-standards-2.md)
- [Modulo Xot](../../Xot/docs/README.md)
- [Modulo Lang](../../Lang/docs/README.md)
- [Modulo UI](../../UI/docs/README.md)

## Categorie Principali

### Architettura e Struttura
- [README](./README.md) - Panoramica generale del modulo
- [Architettura](./architecture/README.md) - Architettura generale del modulo
- [Struttura](./structure.md) - Struttura delle directory e dei componenti
- [Modelli](wiki/reference/raccolta-architettura.md#data-models-597474d653) - Documentazione dei modelli Eloquent
- [Eventi](./events.md) - Eventi e listeners

### Gestione Media
- [Funzionalità Core](wiki/reference/raccolta-funzionalita.md#core-functionality-8818d7d702) - Funzionalità principali del modulo
- [Upload File](./file-upload.md) - Sistema di upload file
- [Ottimizzazione](./optimization.md) - Tecniche di ottimizzazione media
- [Conversione Video](./video-conversion.md) - Sistema di conversione video
- [Streaming Video](./video-streaming.md) - Funzionalità di streaming
- [Gestione Sottotitoli](./subtitle-management.md) - Elaborazione sottotitoli

### Filament UI
- [Risorse Filament](../../Activity/docs/filament-resources-3.md) - Componenti Filament Resources
- [Pagine Filament](../../Notify/docs/filament-pages-2.md) - Componenti Filament Pages
- [Azioni Filament](./filament-actions.md) - Azioni personalizzate
- [Convenzioni Filament](../../Notify/docs/filament-extension-pattern-2.md) - Pattern di estensione per Filament

### API e Integrazione
- [API RESTful](../../User/docs/api-2.md) - API per la gestione media
- [Integrazione CDN](./cdn-integration.md) - Integrazione con Content Delivery Network
- [Servizi Esterni](./external-services.md) - Integrazione con servizi esterni

### Configurazione
- [Struttura Config](../../Notify/docs/config-structure-2.md) - Struttura dei file di configurazione
- [Configurazione Upload](./upload-config.md) - Configurazione sistema upload
- [Principi di Configurazione](../../Notify/docs/configurations-usage-principles-2.md) - Principi per l'utilizzo delle configurazioni

### Pattern e Architettura
- [Pattern Factory](../../Notify/docs/factory-pattern-analysis-2.md) - Analisi del pattern Factory
- [Risoluzione Dinamica delle Classi](../../Notify/docs/dynamic-class-resolution-2.md) - Pattern di risoluzione dinamica delle classi
- [Queueable Actions](../../Notify/docs/queueable-action-2.md) - Utilizzo di Spatie Queueable Actions

### Standard e Traduzioni
- [Convenzioni di Naming](./naming-conventions.md) - Standard per i nomi di file e classi
- [Traduzioni](./translations.md) - Sistema di traduzioni
- [Standard Traduzioni](../../Lang/docs/translation-standards-3.md) - Standard per le chiavi di traduzione

### Testing e Qualità
- [PHPStan Level 10](wiki/reference/raccolta-verifiche.md#phpstan-level10-fixes-c1ed0cd6f2) - Correzioni per PHPStan Level 10
- [Testing](./testing.md) - Strategie e approcci per il testing

## Linee Guida per l'Implementazione

### 1. Struttura del Modulo
Il modulo Media segue una struttura standard con directory per modelli, servizi, provider e componenti Filament per garantire chiarezza e manutenibilità.

### 2. Tipi di Media Supportati
Supporta diversi tipi di media con gestione specifica per ogni formato:
```php
// Esempio Configurazione Media
return [
    'image' => [
        'allowed_formats' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'max_size' => 10240, // KB
        'optimize' => true,
    ],
    'video' => [
        'allowed_formats' => ['mp4', 'avi', 'mov', 'wmv'],
        'max_size' => 102400, // KB
        'convert_to' => 'mp4',
    ],
];
```

### 3. Servizi Disponibili
- **SubtitleService**: Gestione e elaborazione sottotitoli
- **VideoStream**: Streaming video ottimizzato
- **MediaService**: Servizio principale per la gestione media

### 4. Gestione Errori
Implementare una gestione robusta degli errori per gestire i fallimenti nell'upload o elaborazione dei media.

## Problemi Comuni e Soluzioni
- **Errori di Upload**: Assicurarsi della corretta configurazione dei limiti di dimensione file
- **Errori di Conversione**: Verificare la configurazione dei servizi di conversione video
- **Problemi di Ottimizzazione**: Controllare le impostazioni di ottimizzazione per ogni tipo di media
- **Colli di Bottiglia Performance**: Utilizzare il queueing per operazioni pesanti come conversione video

## Documentazione e Aggiornamenti
- Documentare qualsiasi implementazione personalizzata o nuovi tipi di media nella cartella di documentazione pertinente
- Aggiornare questo indice se vengono introdotte nuove funzionalità o modifiche significative al modulo Media

## Sottocartelle

### Actions
- [Index](./actions/index.md) - Indice della documentazione sulle azioni

### Architettura
- [Index](./architecture/index.md) - Indice della documentazione sull'architettura

### Conversions
- [Index](./conversions/index.md) - Indice della documentazione sulle conversioni

### Filament
- [Index](./filament/index.md) - Indice della documentazione sui componenti Filament

### Performance
- [Index](./performance/index.md) - Indice della documentazione sulle ottimizzazioni

### PHPStan
- [Index](./phpstan/index.md) - Indice della documentazione PHPStan

### Support
- [Index](./support/index.md) - Indice della documentazione sui componenti di supporto

## Collegamenti alla Documentazione Correlata
- [Panoramica Architettura](./architecture.md)
- [Funzionalità Core](wiki/reference/raccolta-funzionalita.md#core-functionality-8818d7d702)
- [Gestione File](wiki/reference/raccolta-funzionalita-parte-b.md#file-management-0d0dceda50)
- [Ottimizzazione](wiki/reference/raccolta-funzionalita-parte-b.md#optimization-analysis-ef2845b0e8)
- [Troubleshooting](./troubleshooting.md)

## Note sulla Manutenzione
Questa documentazione viene aggiornata regolarmente. Prima di apportare modifiche al codice, consultare la documentazione pertinente e aggiornare i documenti correlati.

## Risoluzione Conflitti e Standard
- **Gennaio 2025**: Risoluzione sistematica di tutti i conflitti Git nei file di documentazione
- Il file `lang/it/media_theme.php` è stato risolto manualmente mantenendo PSR-12, strict_types, array short syntax e solo chiavi effettive, come richiesto dagli standard PHPStan livello 10
- **Filosofia di risoluzione**: Approccio olistico con analisi manuale approfondita, mantenimento integrità architetturale, documentazione bidirezionale aggiornata
- Vedi anche: [../../../../../docs/README.md](../../../../../docs/README.md)
- Per dettagli sulle scelte architetturali e funzionali, consultare la doc globale e la sezione "Standard e Traduzioni".

---

### Architettura e Struttura
- [README](README.md) - Panoramica generale del modulo
- [Architettura](./architecture/README.md) - Architettura generale del modulo
- [Struttura](./structure.md) - Struttura delle directory e dei componenti
- [Modelli](wiki/reference/raccolta-architettura.md#data-models-597474d653) - Documentazione dei modelli Eloquent
- [Eventi](./events.md) - Eventi e listeners

### Gestione Media
- [Funzionalità Core](wiki/reference/raccolta-funzionalita.md#core-functionality-8818d7d702) - Funzionalità principali del modulo
- [Upload File](./file-upload.md) - Sistema di upload file
- [Ottimizzazione](./optimization.md) - Tecniche di ottimizzazione media
- [Conversione Video](./video-conversion.md) - Sistema di conversione video
- [Streaming Video](./video-streaming.md) - Funzionalità di streaming
- [Gestione Sottotitoli](./subtitle-management.md) - Elaborazione sottotitoli

### Filament UI
- [Risorse Filament](./filament-resources.md) - Componenti Filament Resources
- [Pagine Filament](./filament-pages.md) - Componenti Filament Pages
- [Azioni Filament](./filament-actions.md) - Azioni personalizzate
- [Convenzioni Filament](./filament_extension_pattern.md) - Pattern di estensione per Filament

### API e Integrazione
- [API RESTful](./api.md) - API per la gestione media
- [Integrazione CDN](./cdn-integration.md) - Integrazione con Content Delivery Network
- [Servizi Esterni](./external-services.md) - Integrazione con servizi esterni

### Configurazione
- [Struttura Config](./config_structure.md) - Struttura dei file di configurazione
- [Configurazione Upload](./upload-config.md) - Configurazione sistema upload
- [Principi di Configurazione](./configurations_usage_principles.md) - Principi per l'utilizzo delle configurazioni

### Pattern e Architettura
- [Pattern Factory](./factory_pattern_analysis.md) - Analisi del pattern Factory
- [Risoluzione Dinamica delle Classi](./dynamic_class_resolution.md) - Pattern di risoluzione dinamica delle classi
- [Queueable Actions](./queueable-action.md) - Utilizzo di Spatie Queueable Actions

### Standard e Traduzioni
- [Convenzioni di Naming](./naming-conventions.md) - Standard per i nomi di file e classi
- [Traduzioni](./translations.md) - Sistema di traduzioni
- [Standard Traduzioni](./translation_standards.md) - Standard per le chiavi di traduzione

### Testing e Qualità
- [PHPStan Level 10](wiki/reference/raccolta-verifiche.md#phpstan-level10-fixes-c1ed0cd6f2) - Correzioni per PHPStan Level 10
- [Testing](./testing.md) - Strategie e approcci per il testing

## Linee Guida per l'Implementazione

### 1. Struttura del Modulo
Il modulo Media segue una struttura standard con directory per modelli, servizi, provider e componenti Filament per garantire chiarezza e manutenibilità.

<!-- Merged from index.md, which collided with this file on case-insensitive filesystems. -->

# Documentation Index

Modulo: Media

## File disponibili

<!-- auto-generato: elencare i file .md presenti -->
---
Doc verificati e presenti in `docs/` utili per approfondimenti puntuali (non un indice esaustivo):
- [structure.md](./structure.md)
- [data-models.md](wiki/reference/raccolta-architettura.md#data-models-597474d653)
- [core-functionality.md](wiki/reference/raccolta-funzionalita.md#core-functionality-8818d7d702)
- [file-management-architecture.md](wiki/reference/raccolta-architettura.md#file-management-architecture-250fc52b31)
- [phpstan_level10_fixes.md](wiki/reference/raccolta-verifiche.md#phpstan-level10-fixes-c1ed0cd6f2) / [phpstan-report.md](wiki/reference/raccolta-verifiche.md#phpstan-report-bf58385cb2)
- [testing.md](./testing.md)
- [troubleshooting.md](./troubleshooting.md)
- [wiki/index.md](./wiki/index.md)

## Altre voci

- [Purpose](./purpose.md)
- [BMAD](./bmad/00-index.md)
- [ECC](./ecc/00-index.md)
- [Audit](./bmad/audit.md)
- [Piano di miglioramento](./bmad/piano-miglioramento.md)
