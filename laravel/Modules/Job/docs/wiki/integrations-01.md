# integrations-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/integrations/integration.md`

---
issues: []
discussions: []
title: "Integrazione Documentazione"
module: "Job"
type: concept
tags: [integration]
created: 2026-07-14
updated: 2026-07-14
qmd: "integration"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
---
# Integrazione Documentazione

## Documentazione Collegata

### Filament
- [Risorse Filament](../../docs/filament-risorse.md)
- [Personalizzazioni Avanzate](../../../../Cms/docs/filament-personalizzazioni-avanzate-2.md)
- [Gestione Contenuti](../../docs/gestione-contenuti-json.md)

### Struttura e Convenzioni
- [Namespace Convention](../../docs/namespace-convention.md)
- [Namespace Structure](../../docs/namespace-structure.md)
- Namespace Rules

### Implementazione
- [Standard Codice](../../docs/standard-codice.md)
- [Traduzioni](../../docs/traduzioni.md)
- [Componenti e Blocchi](../../../../Cms/docs/componenti-blocchi-contenuto-2.md)

## Best Practices

### Sviluppo
- Seguire le convenzioni di namespace
- Implementare correttamente le risorse
- Gestire le traduzioni
- Documentare il codice

### Performance
- Ottimizzare le query
- Implementare cache
- Monitorare le performance
- Gestire i job in coda

### Manutenzione
- Aggiornare le dipendenze
- Verificare la compatibilità
- Testare le modifiche
- Documentare i cambiamenti

## Configurazione

### Ambiente
- Configurare le code
- Impostare i permessi
- Configurare le notifiche
- Impostare le traduzioni

### Filament
- Personalizzare le risorse
- Implementare i filtri
- Gestire i permessi
- Configurare le traduzioni

## Manutenzione

### Monitoraggio
- Monitorare le code
- Verificare i job
- Controllare i log
- Aggiornare le policy

### Aggiornamenti
- Aggiornare le dipendenze
- Verificare la compatibilità
- Testare le modifiche
- Documentare i cambiamenti

## Collegamenti tra versioni di integration.md
* [integration.md](../../../gdpr/docs/integration.md)
* [integration.md](../../../xot/docs/integration.md)
* [integration.md](../../../job/docs/integration.md)

---


---

## Fonte: `docs/wiki/integrations/laravel-13-upgrade.md`

---
issues: []
discussions: []
title: "Upgrade Laravel 13 - Job 🐄✨"
module: "Job"
type: concept
tags: [laravel, 13, upgrade]
created: 2026-07-14
updated: 2026-07-14
qmd: "laravel 13 upgrade"
related:
  - "./phpstan-fixes-archive-gennaio.md"
---
# Upgrade Laravel 13 - Job 🐄✨

## 🎯 Visione Architetturale
L'upgrade a Laravel 13 per il modulo **Job** non è un mero aggiornamento tecnico, ma un atto di purificazione zen. Seguendo i dettami della **Super Mucca**, ogni riga di codice è stata meditata per raggiungere la massima indipendenza.

## 🧘 Principi Applicati
1.  **Isolamento (SOLID)**: Il modulo dichiara ora esplicitamente le proprie dipendenze, riducendo l'accoppiamento con il core.
2.  **Semplicità (KISS)**: Rimossi i wrapper obsoleti e le dipendenze ridondanti.
3.  **Memoria (Documentation)**: Questo documento funge da memoria persistente dell'evoluzione del modulo.

## 🛠️ Modifiche Eseguite
- [x] **PHP ^8.4**: Allineamento ai requisiti di Laravel 13.
- [x] **composer.json**: Aggiornato con `laravel/framework: ^13.0` e `nwidart/laravel-modules: ^13.0`.
- [x] **Namespacing**: Verificata la conformità PSR-4.
- [x] **Configurazione**: Sincronizzate le nuove opzioni di Laravel 13.

## 🚀 Quality Gates (Target)
- **PHPStan**: Level 10 (Zero tolleranza errori).
- **Complexity**: Inferiore a 10 (PHPMD).
- **Pest**: Coverage > 80% (In progress).

## 📝 Note Operative
L'aggiornamento richiede l'esecuzione di `composer go` dalla root per consolidare le dipendenze merged.

---
**Status**: Purificato e Pronto per il Futuro.
