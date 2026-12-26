---
title: "Use Case Shop – Event Sourcing e Console Commands"
qmd: "activity use cases shop readme md"
type: note
tags: [documentation]
---

# Use Case Shop – Event Sourcing e Console Commands

## Introduzione
Questo modulo implementa la gestione di uno shop tramite event sourcing, aggregate root e proiezioni, ispirandosi alle best practice di progetti open source come [event-sourcing-with-laravel](https://github.com/cnastasi/event-sourcing-with-laravel).

## Obiettivi
- Tracciabilità completa delle modifiche a carrelli, ordini e pagamenti
- Separazione della logica di business tramite eventi e aggregate
- Audit trail e rollback garantiti
- Performance e scalabilità tramite proiezioni ottimizzate

## Console Commands Principali
- `activity:shop:create-cart {userId}` – Crea un nuovo carrello
- `activity:shop:add-item {cartUuid} {itemId} {quantity} {price}` – Aggiunge un articolo
- `activity:shop:checkout {cartUuid}` – Completa un ordine
- Altri: gestione prodotti, replenishment, reportistica (vedi esempi nei file dedicati)

## Esempi di Utilizzo
```bash
php artisan activity:shop:create-cart 12345
php artisan activity:shop:add-item cart_12345_xxx item_001 2 19.99
php artisan activity:shop:checkout cart_12345_xxx
```

## Aggregate Root e Eventi
- **CartAggregate**: gestisce aggiunta/rimozione articoli, checkout
- **OrderAggregate**: gestisce creazione ordine, pagamento, spedizione
- **Eventi**: `CartItemAdded`, `CartItemRemoved`, `CartCheckedOut`, `OrderPlaced`, `OrderPaid`, `OrderShipped`, `PaymentReceived`, `PaymentFailed`

## Proiezioni
- **CartProjection**: stato attuale del carrello
- **OrderHistoryProjection**: storico ordini per utente
- **ProductInventoryProjection**: stock prodotti

## Flusso Operativo
1. Comando CLI → 2. Aggregate → 3. Evento → 4. Proiettore → 5. Modello di lettura → 6. UI/API

## Best Practice
- Eventi immutabili e atomici
- Aggregate root come unico punto di logica di dominio
- Proiezioni solo per lettura, aggiornate da projectors
- Separazione tra comandi (write) e query (read)
- Reactors per effetti collaterali (notifiche, email)
- DTO per passaggio dati tra livelli
- Test end-to-end tramite replay eventi

## Checklist di Implementazione
- [ ] Definire eventi e aggregate principali
- [ ] Implementare proiezioni e projectors
- [ ] Scrivere test per ogni comando/evento/proiezione
- [ ] Documentare i flussi principali e i comandi
- [ ] Prevedere rollback e replay

## FAQ
- Come aggiungere un nuovo comando?
- Come testare un aggregate?
- Come gestire rollback e replay eventi?
- Come integrare nuovi metodi di pagamento?
- Come estendere le proiezioni?

## Collegamenti correlati
- [Console Commands Shop](console-commands-3.md)
- [Best Practice Shop](../../wiki/reference/raccolta-conoscenza.md#04-best-practice-a9572b9641)
- [Architettura Shop](./architettura.md)
- [Eventi Shop](../../wiki/reference/raccolta-funzionalita-parte-c.md#events-8cb490ef50)
- [Implementazione Shop](../../wiki/reference/raccolta-funzionalita-parte-c.md#implementation-639f39b09f)
- [Test Shop](./test.md)
- [Glossario Shop](../../wiki/reference/raccolta-conoscenza.md#glossario-16a3bc9abe)
- [Confronto Approcci](../../wiki/reference/raccolta-funzionalita-parte-c.md#confronto-approcci-347050496d)
- [Build from Scratch](../../wiki/reference/raccolta-funzionalita-parte-c.md#build-from-scratch-d3a466ce1d)
- [README Prediction Market](../prediction_market/README.md)
- [README Bank](../bank/README.md)

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](../../readme-en.md) |
| 📚 Wiki tecnica | [./docs/wiki/](../..) |

---
**Questa documentazione è neutra e riutilizzabile, senza riferimenti a progetti specifici, e segue le regole di neutralità e modularità.**