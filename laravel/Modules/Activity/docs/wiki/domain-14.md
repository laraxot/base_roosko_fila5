# domain-14

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-funzionalita-parte-c.md`

---
title: "Activity · Funzionalita parte c"
type: reference
qmd: "Activity Funzionalita parte c indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Activity · Funzionalita parte c

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Linee Guida API Bank (Event Sourcing)](#api-f570afae77) · `use_cases/bank/api.md`
- [Approfondimento: Larabank-Eventsauce](#approfondimento-eventsauce-5b1fd34398) · `use_cases/bank/approfondimento-eventsauce.md`
- [Confronto tra le Implementazioni di Larabank](#comparison-f64d3920ab) · `use_cases/bank/comparison.md`
- [Confronto tra Approcci: Traditional, Projectors, Aggregates, Eventsauce](#confronto-approcci-12c45bf136) · `use_cases/bank/confronto-approcci.md`
- [Console Commands per Use Case Bancario](#console-commands-01c19e7b48) · `use_cases/bank/console-commands.md`
- [Eventi in Larabank](#events-94e4e9a28a) · `use_cases/bank/events.md`
- [Esempi Pratici - Use Case Bancario](#examples-716ba36a7d) · `use_cases/bank/examples.md`
- [Flussi Principali - Use Case Bancario](#flow-844a4f90a3) · `use_cases/bank/flow.md`
- [flusso utente](#flusso-utente-6df20dcf12) · `use_cases/bank/flusso-utente.md`
- [Implementazione di un Sistema Bancario con Event Sourcing](#implementation-4da6175aa0) · `use_cases/bank/implementation.md`
- [Larabank: Caso d'Uso Bancario con Event Sourcing](#index-584e71d7e8) · `use_cases/bank/index.md`
- [Introduzione al Use Case Bank (Event Sourcing)](#introduzione-26df7f17fc) · `use_cases/bank/introduzione.md`
- [Proiettori in Larabank](#projectors-bb060575c1) · `use_cases/bank/projectors.md`
- [Consigli e Best Practice - Use Case Bancario](#tips-b2cdf3386b) · `use_cases/bank/tips.md`
- [Introduzione al  nome progetto ion Market](#01-introduzione-6a0ebde54e) · `use_cases/prediction_market/01-introduzione.md`
- [Flusso Utente  nome progetto ion Market](#03-flusso-utente-d0e056a2b9) · `use_cases/prediction_market/03-flusso-utente.md`
- [Analisi dei Principali  nome progetto ion Market (2024-2025)](#05-analisi-siti-esistenti-ec6bad1401) · `use_cases/prediction_market/05-analisi-siti-esistenti.md`
- [05 analysis siti esistenti](#05-analysis-siti-esistenti-05d67b7bc7) · `use_cases/prediction_market/05-analysis-siti-esistenti.md`
- [Linee Guida API  nome progetto ion Market](#06-api-77c337c6b4) · `use_cases/prediction_market/06-api.md`
- [Console Commands per  nome progetto ion Market](#12-console-commands-f9fe0bd9c4) · `use_cases/prediction_market/12-console-commands.md`
- [Use Case  nome progetto ion Market – Event Sourcing e Console Commands](#readme-aefc7e9958) · `use_cases/prediction_market/README.md`
- [Radice Aggregate per  nome progetto ion Market](#aggregate-root-72045acb9b) · `use_cases/prediction_market/aggregate-root.md`
- [Analisi dei Principali  nome progetto ion Market (2024-2025)](#analisi-siti-esistenti-f2cf57ab62) · `use_cases/prediction_market/analisi-siti-esistenti.md`
- [analysis siti esistenti](#analysis-siti-esistenti-7a6ac7105d) · `use_cases/prediction_market/analysis-siti-esistenti.md`
- [Linee Guida API  nome progetto ion Market](#api-98499be9e7) · `use_cases/prediction_market/api.md`
- [Sfide e Soluzioni per il  nome progetto ion Market](#challenges-0b33b84b97) · `use_cases/prediction_market/challenges.md`
- [Comandi da Console per il Caso d'Uso  nome progetto ion Market](#console-commands-37fa9068ff) · `use_cases/prediction_market/console-commands.md`
- [Guida allo Sviluppo del Modulo  nome progetto ion Market](#development-14348f1a40) · `use_cases/prediction_market/development.md`
- [Eventi del  nome progetto ion Market](#events-704f25b96e) · `use_cases/prediction_market/events.md`
- [Esempi Reali di  nome progetto ion Market Platforms](#examples-03b9a9b1ba) · `use_cases/prediction_market/examples.md`
- [Flusso degli Eventi -  nome progetto ion Market](#flow-7aac3284f8) · `use_cases/prediction_market/flow.md`
- [Flusso Utente  nome progetto ion Market](#flusso-utente-8f63c65d0b) · `use_cases/prediction_market/flusso-utente.md`
- [Implementazione del  nome progetto ion Market](#implementation-2ab35bd6af) · `use_cases/prediction_market/implementation.md`
- [nome progetto ion Market Use Case](#index-c41223de82) · `use_cases/prediction_market/index.md`
- [Integrazione con Laravel e Event Sourcing](#integration-6285a45a2d) · `use_cases/prediction_market/integration.md`
- [Introduzione al  nome progetto ion Market](#introduction-220b75e4f2) · `use_cases/prediction_market/introduction.md`
- [Introduzione al  nome progetto ion Market](#introduzione-5035c6add9) · `use_cases/prediction_market/introduzione.md`
- [LMSR – Logarithmic Market Scoring Rule nei  nome progetto ion Market](#lmsr-63a013e686) · `use_cases/prediction_market/lmsr.md`
- [Proiettori per  nome progetto ion Market](#projectors-fbe1d555fa) · `use_cases/prediction_market/projectors.md`
- [Consigli e Best Practice -  nome progetto ion Market](#tips-0f34c416ea) · `use_cases/prediction_market/tips.md`
- [Casi d'Uso del  nome progetto ion Market](#use-cases-1678b39747) · `use_cases/prediction_market/use-cases.md`
- [Introduzione: Lo Shop Event Sourced Definitivo](#01-introduzione-582f98cee9) · `use_cases/shop/01-introduzione.md`
- [Flusso Utente Shop Event Sourced](#03-flusso-utente-1b7c664edf) · `use_cases/shop/03-flusso-utente.md`
- [Analisi Approfondita: laravel-shop-main](#05-analisi-laravel-shop-main-7361186e26) · `use_cases/shop/05-analisi-laravel-shop-main.md`
- [05 analysis laravel shop main](#05-analysis-laravel-shop-main-64c0e3568a) · `use_cases/shop/05-analysis-laravel-shop-main.md`
- [Analisi Approfondita: laravel-shop-command-bus](#06-analisi-laravel-shop-command-bus-8c42484ecf) · `use_cases/shop/06-analisi-laravel-shop-command-bus.md`
- [06 analysis laravel shop command bus](#06-analysis-laravel-shop-command-bus-2ffdd1ea1d) · `use_cases/shop/06-analysis-laravel-shop-command-bus.md`
- [Confronto Approfondito: laravel-shop-main vs laravel-shop-command-bus](#07-confronto-approcci-5caf781b44) · `use_cases/shop/07-confronto-approcci.md`
- [Linee Guida API per uno Shop Event Sourced](#08-api-7a9c95aaa7) · `use_cases/shop/08-api.md`
- [Console Commands per Shop Event Sourced](#11-console-commands-64d51269b5) · `use_cases/shop/11-console-commands.md`
- [Use Case Shop – Event Sourcing e Console Commands](#readme-3e3fefbc52) · `use_cases/shop/README.md`
- [Analisi Approfondita: laravel-shop-command-bus](#analisi-laravel-shop-command-bus-3a6cda2b0d) · `use_cases/shop/analisi-laravel-shop-command-bus.md`
- [Analisi Approfondita: laravel-shop-main](#analisi-laravel-shop-main-bebc293837) · `use_cases/shop/analisi-laravel-shop-main.md`
- [analysis laravel shop command bus](#analysis-laravel-shop-command-bus-e4989790ce) · `use_cases/shop/analysis-laravel-shop-command-bus.md`
- [analysis laravel shop main](#analysis-laravel-shop-main-d15d8c7d42) · `use_cases/shop/analysis-laravel-shop-main.md`
- [Linee Guida API per uno Shop Event Sourced](#api-45d549406f) · `use_cases/shop/api.md`
- [console commands](#console-commands-9812302c9d) · `use_cases/shop/archive/console-commands.md`
- [console_commands](#console-commands-9812302c9d) · `use_cases/shop/archive/console_commands.md`
- [Creazione di un Carrello della Spesa da Zero con Event Sourcing](#build-from-scratch-d3a466ce1d) · `use_cases/shop/build-from-scratch.md`
- [Confronto tra Implementazioni del Carrello della Spesa](#comparison-7784ad586a) · `use_cases/shop/comparison.md`
- [Confronto Approfondito: laravel-shop-main vs laravel-shop-command-bus](#confronto-approcci-347050496d) · `use_cases/shop/confronto-approcci.md`
- [Guida Completa ai Console Commands per il Modulo Shop](#console-commands-55cbe6e532) · `use_cases/shop/console-commands.md`
- [console commands](#console-commands-a6167565b2) · `use_cases/shop/console_commands.md`
- [Confronto tra Struttura a Domain e Struttura a Moduli](#domain-vs-modules-04832490fd) · `use_cases/shop/domain-vs-modules.md`
- [Event Sourcing con Laravel: Analisi del Repository di cnastasi](#event-sourcing-cnastasi-3f85a1a72b) · `use_cases/shop/event-sourcing-cnastasi.md`
- [Eventi del Carrello della Spesa](#events-8cb490ef50) · `use_cases/shop/events.md`
- [Flusso Utente Shop Event Sourced](#flusso-utente-f537e352ee) · `use_cases/shop/flusso-utente.md`
- [Implementazione di un Carrello della Spesa](#implementation-639f39b09f) · `use_cases/shop/implementation.md`
- [Carrello della Spesa con Event Sourcing](#index-80d6835213) · `use_cases/shop/index.md`
- [Introduzione: Lo Shop Event Sourced Definitivo](#introduzione-58688fde49) · `use_cases/shop/introduzione.md`
- [Activity Module - User Research](#user-research-5e269cacf7) · `user-research.md`
- [Activity Module - User Research](#user-research-48c8d57f4a) · `user_research.md`
- [Validation](#validation-28249010c9) · `validation.md`
- [Workflows](#workflows-56644bf197) · `workflows.md`

<a id="api-f570afae77"></a>

## Linee Guida API Bank (Event Sourcing)

Fonte `use_cases/bank/api.md`

# Linee Guida API Bank (Event Sourcing)

## Endpoints Principali
- POST /accounts: apertura nuovo conto
- POST /accounts/{id}/deposit: deposito fondi
- POST /accounts/{id}/withdraw: prelievo fondi
- GET /accounts/{id}: dettaglio conto (saldo, storico)
- GET /accounts/{id}/history: storico movimenti

## Best Practice API
- Autenticazione JWT o OAuth2
- Rate limiting e logging
- Webhook per notifiche (es. proposta prestito)
- API pubblica per dati di conto (solo lettura, audit)
- Versionamento API


<a id="approfondimento-eventsauce-5b1fd34398"></a>

## Approfondimento: Larabank-Eventsauce

Fonte `use_cases/bank/approfondimento-eventsauce.md`

# Approfondimento: Larabank-Eventsauce

## Cos'è Eventsauce
[Eventsauce](https://eventsauce.io/) è una libreria PHP framework-agnostic per l'event sourcing, che fornisce pattern e astrazioni standard per command, eventi, aggregate root e proiezioni.

## Caratteristiche Principali
- Separazione netta tra Command, Event, Aggregate, Projector
- Nessun legame con Laravel: può essere usato in qualsiasi progetto PHP
- Serializzazione eventi, replay, testabilità avanzata
- Supporto per snapshot, upcasting eventi, message dispatching

## Differenze rispetto a spatie/laravel-event-sourcing
- **Integrazione**: Eventsauce è framework-agnostic, spatie/laravel-event-sourcing è pensato per Laravel
- **Pattern**: Eventsauce impone una struttura più rigorosa (command handler, aggregate, event, projector)
- **Estendibilità**: Eventsauce è più adatto a progetti che richiedono standardizzazione e interoperabilità
- **API**: Più verbosa e dettagliata, meno "magica" rispetto a Spatie

## Vantaggi
- Standardizzazione, portabilità tra progetti
- Testabilità e controllo su ogni fase del ciclo di vita degli eventi
- Adatto a team grandi e architetture complesse

## Svantaggi
- Maggiore complessità e curva di apprendimento
- Meno integrazione out-of-the-box con Laravel

## Esempio di Flusso (semplificato)
1. Un comando (es. `WithdrawMoney`) viene inviato a un command handler
2. Il command handler recupera l'aggregate root tramite repository
3. L'aggregate verifica le regole di business e registra uno o più eventi (`MoneyWithdrawn`, `AccountLimitHit`)
4. Gli eventi vengono persistiti e passati ai projector per aggiornare le proiezioni
5. I projector aggiornano le tabelle di lettura (es. saldo, storico)

## Quando preferire Eventsauce
- Progetti PHP non-Laravel
- Necessità di standardizzazione ES tra più team/progetti
- Integrazione con sistemi legacy o microservizi eterogenei

## Risorse
- [Sito ufficiale Eventsauce](https://eventsauce.io/)
- [Repo larabank-eventsauce](https://github.com/spatie/larabank-eventsauce)


<a id="comparison-f64d3920ab"></a>

## Confronto tra le Implementazioni di Larabank

Fonte `use_cases/bank/comparison.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Confronto tra le Implementazioni di Larabank"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "confronto tra le implementazioni di larabank activity"
~~~

</details>

# Confronto tra le Implementazioni di Larabank

## Introduzione

Spatie ha creato diverse varianti di Larabank per dimostrare approcci differenti alla costruzione di un'applicazione bancaria. Questo documento confronta queste varianti per evidenziarne i punti di forza, le debolezze e la loro rilevanza per il modulo `Activity`.

## Varianti di Larabank

### 1. Larabank Traditional ([GitHub](https://github.com/spatie/larabank-traditional))

- **Approccio**: Implementazione tradizionale senza Event Sourcing.
- **Caratteristiche**:
  - Utilizza modelli Eloquent standard e transazioni di database.
  - La logica di business è incorporata nei controller o nei modelli.
  - Non c'è separazione tra logica di comando e query.
- **Vantaggi**:
  - Semplicità per sviluppatori abituati al flusso di lavoro Laravel standard.
  - Minore complessità iniziale e curva di apprendimento.
- **Svantaggi**:
  - Difficoltà nel tracciare la storia delle modifiche allo stato.
  - La logica di business può diventare disordinata e difficile da mantenere.
- **Rilevanza per Activity**: Utile come baseline per confrontare i benefici dell'Event Sourcing, ma non ideale per applicazioni che richiedono tracciabilità completa.

### 2. Larabank Aggregates ([GitHub](https://github.com/spatie/larabank-aggregates))

- **Approccio**: Event Sourcing con aggregate.
- **Caratteristiche**:
  - La radice aggregate incapsula la logica di business e gestisce lo stato tramite eventi.
  - Regole come il limite di saldo (-5000) sono applicate nell'aggregate.
- **Vantaggi**:
  - Tracciabilità completa di ogni cambiamento di stato.
  - Separazione chiara della logica di business.
- **Svantaggi**:
  - Complessità maggiore rispetto all'approccio tradizionale.
  - Necessità di rigiocare eventi per ricostruire lo stato, che può influire sulle performance.
- **Rilevanza per Activity**: Ideale per tracciare attività finanziarie o budget con regole di business complesse.

### 3. Larabank Projectors ([GitHub](https://github.com/spatie/larabank-projectors))

- **Approccio**: Event Sourcing con focus sui proiettori.
- **Caratteristiche**:
  - I proiettori creano viste di lettura ottimizzate per query (es. saldo corrente).
  - Separazione tra logica di comando (aggregate) e query (proiettori).
- **Vantaggi**:
  - Performance migliorate per operazioni di lettura.
  - Flessibilità nel creare viste multiple dello stesso dato.
- **Svantaggi**:
  - Complessità aggiuntiva nel gestire la coerenza tra aggregate e proiettori.
  - Possibili discrepanze se i proiettori non sono idempotenti.
- **Rilevanza per Activity**: Utile per creare report e dashboard finanziari nel modulo.

### 4. Larabank EventSauce ([GitHub](https://github.com/spatie/larabank-eventsauce))

- **Approccio**: Event Sourcing utilizzando la libreria EventSauce.
- **Caratteristiche**:
  - Implementa Event Sourcing con un framework alternativo a quello di Spatie.
  - Simile a Larabank Aggregates ma con strumenti diversi.
- **Vantaggi**:
  - Mostra la flessibilità di Event Sourcing con librerie diverse.
  - Potenzialmente più adatto a progetti che preferiscono EventSauce.
- **Svantaggi**:
  - Dipendenza da una libreria esterna con una comunità diversa.
  - Curva di apprendimento per chi è abituato al pacchetto di Spatie.
- **Rilevanza per Activity**: Interessante per valutare alternative, ma probabilmente non necessario se già usiamo il pacchetto di Spatie.

## Confronto Diretto

| Variante            | Event Sourcing | Separazione Comando/Query | Tracciabilità | Complessità | Performance Lettura |
|---------------------|----------------|---------------------------|---------------|-------------|---------------------|
| Traditional         | No             | No                        | Bassa         | Bassa       | Media              |
| Aggregates          | Sì            | Parziale                  | Alta          | Media       | Bassa/Media        |
| Projectors          | Sì            | Sì                        | Alta          | Alta        | Alta               |
| EventSauce          | Sì            | Parziale                  | Alta          | Media/Alta  | Bassa/Media        |

## Considerazioni per il Modulo Activity

- **Tracciabilità**: Event Sourcing (Aggregates, Projectors, EventSauce) è preferibile per garantire un audit trail completo, utile per dati finanziari o budget nel settore sanitario.
- **Performance**: Larabank Projectors offre il miglior compromesso per applicazioni che richiedono report frequenti e dashboard.
- **Semplicità**: Larabank Traditional potrebbe essere considerato per prototipi rapidi, ma perde i vantaggi di tracciabilità.
- **Flessibilità**: EventSauce dimostra che possiamo scegliere tra diverse librerie di Event Sourcing, ma Aggregates e Projectors sono più integrati con l'ecosistema Laravel di Spatie.

## Conclusione

Per il modulo `Activity`, l'approccio basato su **Larabank Aggregates** e **Larabank Projectors** è il più adatto. Offre tracciabilità, separazione delle responsabilità e performance ottimizzate per query, che sono cruciali per gestire budget, spese o transazioni finanziarie. Larabank Traditional può essere utile come riferimento per comprendere i limiti degli approcci non-Event Sourcing, mentre EventSauce è un'opzione alternativa per progetti che preferiscono quella libreria.


<a id="confronto-approcci-12c45bf136"></a>

## Confronto tra Approcci: Traditional, Projectors, Aggregates, Eventsauce

Fonte `use_cases/bank/confronto-approcci.md`

# Confronto tra Approcci: Traditional, Projectors, Aggregates, Eventsauce

## 1. Larabank-Traditional
- **Architettura**: CRUD classico, stato salvato direttamente nel database, ogni update sovrascrive il valore precedente.
- **Vantaggi**: Semplicità, immediatezza, adatto a casi d'uso semplici.
- **Svantaggi**: Nessuna tracciabilità storica, difficile audit, nessuna possibilità di ricostruire lo stato passato.
- **Pattern**: Eloquent Model, Controller, DB.
- **Quando usarlo**: Applicazioni semplici senza requisiti di audit o reporting avanzato.

## 2. Larabank-Projectors
- **Architettura**: Event sourcing parziale. Gli eventi vengono registrati e proiettati su tabelle di lettura tramite projectors.
- **Vantaggi**: Tracciabilità degli eventi, possibilità di creare nuove proiezioni anche a posteriori, reporting avanzato.
- **Svantaggi**: La logica di business resta fuori dagli aggregate, rischio di duplicazione logica.
- **Pattern**: Eventi, Projectors, Proiezioni.
- **Quando usarlo**: Quando serve audit, reporting, o si vogliono aggiungere nuove viste senza cambiare la logica di scrittura.

## 3. Larabank-Aggregates
- **Architettura**: Event sourcing completo. Tutta la logica di business è negli aggregate, che decidono se un evento può essere registrato.
- **Vantaggi**: Coerenza, regole di business centralizzate, audit completo, possibilità di replay eventi.
- **Svantaggi**: Maggiore complessità, curva di apprendimento.
- **Pattern**: Aggregate Root, Eventi, Projectors, Reactors.
- **Quando usarlo**: Sistemi critici, banking, workflow complessi, necessità di audit e rollback.

## 4. Larabank-Eventsauce
- **Architettura**: Event sourcing con la libreria Eventsauce, simile a aggregates ma con API e pattern diversi.
- **Vantaggi**: Separazione netta tra comando, evento, proiezione. Standardizzazione, testabilità.
- **Svantaggi**: Complessità, learning curve, meno integrato con Laravel rispetto a spatie/laravel-event-sourcing.
- **Pattern**: Command, Event, Aggregate, Projector.
- **Quando usarlo**: Progetti che richiedono standardizzazione, compatibilità con altri ecosistemi Event Sourcing.

## Tabella di Sintesi
| Approccio         | Tracciabilità | Audit | Complessità | Estendibilità | Performance | Use case ideale |
|-------------------|---------------|-------|-------------|---------------|-------------|-----------------|
| Traditional       | ❌            | ❌    | Bassa       | Bassa         | Alta        | CRUD semplice   |
| Projectors        | ✅            | Parziale| Media      | Alta          | Media       | Reporting, audit|
| Aggregates        | ✅            | ✅    | Alta        | Alta          | Media       | Banking, workflow|
| Eventsauce        | ✅            | ✅    | Alta        | Alta          | Media       | Standard ES     |

## Conclusioni
- **Traditional**: per casi semplici e prototipi.
- **Projectors**: per aggiungere audit/reporting senza cambiare la logica di business.
- **Aggregates**: per sistemi mission critical, banking, compliance.
- **Eventsauce**: per chi vuole uno standard ES puro e interoperabilità.


<a id="console-commands-01c19e7b48"></a>

## Console Commands per Use Case Bancario

Fonte `use_cases/bank/console-commands.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Console Commands per Use Case Bancario"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "console commands per use case bancario activity"
~~~

</details>

# Console Commands per Use Case Bancario

## Introduzione
I console commands permettono di gestire operazioni bancarie (apertura conto, deposito, prelievo, trasferimento) da terminale, utili per amministratori, test e automazione.

## Best Practice
- **Naming**: nomi chiari e coerenti (es. `account:open`, `account:deposit`, `account:withdraw`, `account:transfer`)
- **Parametri**: validare input, fornire default, gestire importi e UUID
- **Output**: messaggi chiari, dettagliati, colorati
- **Error Handling**: gestire errori di saldo, account non trovati, ecc.
- **Logging**: tracciare operazioni critiche

## Esempi di Comandi

### 1. Apertura Conto
```php
php artisan account:open --user=UUID --initial=1000
```
**Implementazione**:
```php
class OpenAccount extends Command {
    protected $signature = 'account:open {--user=} {--initial=0}';
    public function handle() {
        // Validazione e apertura conto
        $this->info('Conto aperto con successo!');
    }
}
```

### 2. Deposito
```php
php artisan account:deposit --account=UUID --amount=500
```

### 3. Prelievo
```php
php artisan account:withdraw --account=UUID --amount=200
```

### 4. Trasferimento
```php
php artisan account:transfer --from=UUID --to=UUID --amount=100
```

## Casi d'Uso
- Apertura massiva di conti per test
- Script di bonifici multipli
- Audit e reportistica batch

## Suggerimenti
- Usare output tabellare per riepiloghi
- Prevedere opzioni di simulazione (`--dry-run`)
- Documentare ogni comando con `php artisan help`


<a id="events-94e4e9a28a"></a>

## Eventi in Larabank

Fonte `use_cases/bank/events.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Eventi in Larabank"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "eventi in larabank activity"
~~~

</details>

# Eventi in Larabank

## Introduzione

Gli eventi sono il nucleo dell'approccio Event Sourcing in Larabank. Ogni azione significativa che modifica lo stato di un conto bancario viene registrata come un evento. Questi eventi sono poi utilizzati per ricostruire lo stato del conto e per innescare azioni automatizzate.

## Eventi Principali in Larabank

Basandoci sul repository `larabank-aggregates` di Spatie, possiamo dedurre i seguenti eventi principali utilizzati per gestire i conti bancari:

1. **AccountOpened**:
   - **Descrizione**: Registra l'apertura di un nuovo conto bancario.
   - **Dati**: `uuid` (identificativo unico del conto), `userId` (identificativo dell'utente).
   - **Esempio**: Un nuovo utente apre un conto con ID univoco.

2. **DepositMade**:
   - **Descrizione**: Registra un deposito sul conto.
   - **Dati**: `uuid`, `amount` (importo depositato).
   - **Esempio**: Un utente deposita 1000 sul proprio conto.

3. **WithdrawalMade**:
   - **Descrizione**: Registra un prelievo dal conto.
   - **Dati**: `uuid`, `amount` (importo prelevato).
   - **Esempio**: Un utente preleva 500 dal proprio conto.

4. **LimitHit**:
   - **Descrizione**: Registra un tentativo di superare il limite di saldo negativo (-5000).
   - **Dati**: `uuid`, `attemptedBalance` (saldo tentato).
   - **Esempio**: Un prelievo porterebbe il saldo a -6000, quindi viene registrato un `LimitHit`.

5. **LoanProposalNeeded**:
   - **Descrizione**: Registra la necessità di inviare una proposta di prestito dopo tre tentativi consecutivi di superare il limite.
   - **Dati**: `uuid`.
   - **Esempio**: Dopo il terzo `LimitHit`, viene generato questo evento per innescare un'email.

## Implementazione degli Eventi

Gli eventi in Larabank sono probabilmente implementati come classi PHP che estendono una classe base fornita dal pacchetto `laravel-event-sourcing` di Spatie. Un esempio concettuale di un evento potrebbe essere:

```php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class DepositMade extends ShouldBeStored
{
    public function __construct(
        public string $uuid,
        public float $amount
    ) {}
}
```

## Flusso degli Eventi

1. Un'azione viene richiesta (es. prelievo).
2. L'aggregate verifica se l'azione è valida secondo le regole di business.
3. Se valida, viene generato un evento (es. `WithdrawalMade`) e applicato allo stato dell'aggregate.
4. Se non valida (es. saldo sotto il limite), viene generato un evento alternativo (es. `LimitHit`) e si accumula il conteggio dei tentativi.
5. Quando il conteggio raggiunge una soglia (tre `LimitHit`), viene generato un evento di follow-up (es. `LoanProposalNeeded`).

## Applicazione al Modulo Activity

Nel modulo `Activity`, eventi simili potrebbero essere utilizzati per tracciare attività finanziarie o di budget:
- **BudgetAllocated**: Registra l'assegnazione di un budget a un progetto o attività.
- **ExpenseRecorded**: Registra una spesa effettuata.
- **BudgetLimitHit**: Registra un tentativo di superare il budget assegnato.
- **BudgetWarningSent**: Innesca un avviso agli stakeholder dopo ripetuti tentativi di superare il limite.

Questo approccio garantisce una tracciabilità completa delle operazioni e permette di automatizzare notifiche o azioni correttive basate su eventi.


<a id="examples-716ba36a7d"></a>

## Esempi Pratici - Use Case Bancario

Fonte `use_cases/bank/examples.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Esempi Pratici - Use Case Bancario"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "esempi pratici - use case bancario activity"
~~~

</details>

# Esempi Pratici - Use Case Bancario

## Approccio Tradizionale (CRUD)
### Deposito
```php
$account = Account::find($accountId);
$account->balance += 100;
$account->save();
```

## Event Sourcing con Projectors/Eventsauce
### Comando: DepositMoney
```php
$command = new DepositMoney(
    accountUuid: $account->uuid,
    amount: 100.0
);
```

### Evento: MoneyDeposited
```php
$event = new MoneyDeposited(
    accountUuid: $account->uuid,
    amount: 100.0
);
```

### Query: Proiezione saldo
```php
$balance = AccountBalanceProjection::forAccount($account->uuid);
```

### Fallback su activitylog
```php
activity()
    ->causedBy($user)
    ->performedOn($account)
    ->withProperties(['amount' => 100])
    ->log('MoneyDeposited fallback');
```

### Rollback (Event Sourcing)
- Riprodurre tutti gli eventi fino al punto desiderato
- Applicare snapshot periodici per velocizzare il replay


<a id="flow-844a4f90a3"></a>

## Flussi Principali - Use Case Bancario

Fonte `use_cases/bank/flow.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Flussi Principali - Use Case Bancario"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "flussi principali - use case bancario activity"
~~~

</details>

# Flussi Principali - Use Case Bancario

## 1. Apertura Conto
```mermaid
sequenceDiagram
    participant User
    participant System
    User->>System: Richiesta apertura conto
    System->>System: (Tradizionale) Crea record Account
    System->>System: (Event Sourcing) Genera evento AccountOpened
    System->>User: Conferma apertura conto
```

## 2. Deposito
```mermaid
sequenceDiagram
    participant User
    participant System
    User->>System: Richiesta deposito
    System->>System: (Tradizionale) Aggiorna saldo
    System->>System: (Event Sourcing) Genera evento MoneyDeposited
    System->>User: Conferma deposito
```

## 3. Prelievo
```mermaid
sequenceDiagram
    participant User
    participant System
    User->>System: Richiesta prelievo
    System->>System: (Tradizionale) Aggiorna saldo
    System->>System: (Event Sourcing) Genera evento MoneyWithdrawn
    System->>User: Conferma prelievo
```

## 4. Trasferimento
```mermaid
sequenceDiagram
    participant User
    participant System
    User->>System: Richiesta trasferimento
    System->>System: (Tradizionale) Aggiorna saldo mittente/destinatario
    System->>System: (Event Sourcing) Genera evento MoneyTransferred
    System->>User: Conferma trasferimento
```

## 5. Audit e Rollback
- (Tradizionale) Audit limitato, rollback manuale
- (Event Sourcing) Audit completo, rollback tramite replay eventi o snapshot


<a id="flusso-utente-6df20dcf12"></a>

## flusso utente

Fonte `use_cases/bank/flusso-utente.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: 03-flusso-utente
canonical: ../../../../../Themes/docs/shared-components/.gitkeep
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/.gitkeep


<a id="implementation-4da6175aa0"></a>

## Implementazione di un Sistema Bancario con Event Sourcing

Fonte `use_cases/bank/implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione di un Sistema Bancario con Event Sourcing"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "implementazione di un sistema bancario con event sourcing activity"
~~~

</details>

# Implementazione di un Sistema Bancario con Event Sourcing

## Introduzione

Questo documento fornisce una guida pratica per implementare un sistema bancario ispirato a Larabank nel modulo `Activity`, utilizzando l'Event Sourcing. L'obiettivo è tracciare operazioni finanziarie o di budget con tracciabilità completa e regole di business automatizzate.

## Prerequisiti

- Laravel 11.x o 12.x
- Pacchetto `spatie/laravel-event-sourcing` per gestire aggregate, eventi e proiettori.
- Conoscenza di base di Event Sourcing e CQRS.

## Passo 1: Configurazione dell'Ambiente

Seguendo le istruzioni di Larabank, configuriamo l'ambiente di sviluppo:

1. Clona il repository o crea una nuova struttura di progetto.
2. Copia `.env.example` in `.env` e imposta le variabili di ambiente relative al database (`DB_*`).
3. Crea un database con il nome specificato in `DB_DATABASE`.
4. Esegui `composer install` per installare le dipendenze.
5. Esegui `yarn` e `yarn run dev` (o equivalenti npm) per compilare gli asset frontend.
6. Esegui `php artisan migrate:fresh --seed` per migrare e popolare il database.
7. Puoi ora accedere con l'utente di esempio (es. `user@larabank.com`, password `secret`).

## Passo 2: Definizione degli Eventi

Definisci gli eventi che rappresentano le azioni nel sistema bancario:

- `AccountOpened`: Per la creazione di un nuovo conto.
- `DepositMade`: Per registrare un deposito.
- `WithdrawalMade`: Per registrare un prelievo.
- `LimitHit`: Per registrare quando il saldo raggiunge il limite.
- `LoanProposalNeeded`: Per innescare una proposta di prestito.

Esempio di evento:

```php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class DepositMade extends ShouldBeStored
{
    public function __construct(
        public string $uuid,
        public float $amount
    ) {}
}
```

## Passo 3: Creazione della Radice Aggregate

Crea una radice aggregate per gestire la logica di business del conto:

```php
namespace App\Aggregates;

use Spatie\EventSourcing\AggregateRoots\AggregateRoot;

class AccountAggregateRoot extends AggregateRoot
{
    private $balance = 0;
    private $limitHits = 0;
    private $limit = -5000;

    public static function openAccount(string $uuid, string $userId): self
    {
        $aggregate = new self();
        $aggregate->recordThat(new AccountOpened($uuid, $userId));
        return $aggregate;
    }

    public function deposit(float $amount)
    {
        if ($amount <= 0) {
            throw new \Exception('Deposit amount must be positive');
        }
        $this->recordThat(new DepositMade($this->uuid, $amount));
    }

    public function withdraw(float $amount)
    {
        if ($amount <= 0) {
            throw new \Exception('Withdrawal amount must be positive');
        }
        $newBalance = $this->balance - $amount;
        if ($newBalance < $this->limit) {
            $this->recordThat(new LimitHit($this->uuid, $newBalance));
            throw new \Exception('Withdrawal would exceed limit of ' . $this->limit);
        }
        $this->recordThat(new WithdrawalMade($this->uuid, $amount));
    }

    protected function applyAccountOpened(AccountOpened $event)
    {
        $this->uuid = $event->uuid;
    }

    protected function applyDepositMade(DepositMade $event)
    {
        $this->balance += $event->amount;
        $this->limitHits = 0; // Reset limit hits on successful deposit
    }

    protected function applyWithdrawalMade(WithdrawalMade $event)
    {
        $this->balance -= $event->amount;
        $this->limitHits = 0; // Reset limit hits
    }

    protected function applyLimitHit(LimitHit $event)
    {
        $this->limitHits++;
        if ($this->limitHits >= 3) {
            $this->recordThat(new LoanProposalNeeded($this->uuid));
            $this->limitHits = 0; // Reset after triggering proposal
        }
    }
}
```

## Passo 4: Implementazione dei Proiettori

Crea proiettori per aggiornare i modelli di lettura basati sugli eventi:

```php
namespace App\Projectors;

use App\Events\DepositMade;
use App\Events\WithdrawalMade;
use App\Models\AccountBalance;
use Spatie\EventSourcing\Projectionist\ShouldBeCalled;

class AccountBalanceProjector implements ShouldBeCalled
{
    public function onAccountOpened(AccountOpened $event, string $uuid)
    {
        $balance = new AccountBalance();
        $balance->uuid = $uuid;
        $balance->user_id = $event->userId;
        $balance->balance = 0;
        $balance->save();
    }

    public function onDepositMade(DepositMade $event, string $uuid)
    {
        $balance = AccountBalance::where('uuid', $uuid)->firstOrFail();
        $balance->balance += $event->amount;
        $balance->save();
    }

    public function onWithdrawalMade(WithdrawalMade $event, string $uuid)
    {
        $balance = AccountBalance::where('uuid', $uuid)->firstOrFail();
        $balance->balance -= $event->amount;
        $balance->save();
    }
}
```

## Passo 5: Integrazione con l'Interfaccia Utente

Crea un controller per gestire le richieste dell'utente:

```php
namespace App\Http\Controllers;

use App\Aggregates\AccountAggregateRoot;

class AccountController extends Controller
{
    public function deposit(Request $request, string $uuid)
    {
        $amount = $request->input('amount');
        AccountAggregateRoot::retrieve($uuid)->deposit($amount)->persist();
        return response()->json(['success' => true, 'message' => 'Deposit successful']);
    }

    public function withdraw(Request $request, string $uuid)
    {
        $amount = $request->input('amount');
        try {
            AccountAggregateRoot::retrieve($uuid)->withdraw($amount)->persist();
            return response()->json(['success' => true, 'message' => 'Withdrawal successful']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }
}
```

## Passo 6: Test

Scrivi test per verificare il comportamento del sistema:

- Test per la radice aggregate per garantire che i depositi e i prelievi funzionino correttamente e che il limite di saldo venga rispettato.
- Test per i proiettori per verificare che il saldo venga aggiornato correttamente nei modelli di lettura.

## Considerazioni sulle Performance

- **Snapshot**: Implementa snapshot per salvare lo stato della radice aggregate periodicamente, riducendo il numero di eventi da rigiocare per conti con molte transazioni.
- **Code**: Usa code Laravel per processare proiezioni in background, migliorando la reattività dell'applicazione.

## Applicazione al Modulo Activity

Adatta questo approccio per tracciare budget o spese nel modulo `Activity`:

- **Budget Management**: Usa una radice aggregate per gestire l'allocazione e l'uso del budget per progetti o attività.
- **Expense Tracking**: Registra le spese come eventi e usa proiettori per creare report di spesa.
- **Alerts**: Implementa notifiche automatiche quando un budget sta per essere esaurito, simile alla proposta di prestito in Larabank.

Seguendo questi passaggi, puoi implementare un sistema robusto e tracciabile per operazioni finanziarie nel modulo `Activity`, sfruttando i principi di Event Sourcing dimostrati in Larabank.


<a id="index-584e71d7e8"></a>

## Larabank: Caso d'Uso Bancario con Event Sourcing

Fonte `use_cases/bank/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Larabank: Caso d'Uso Bancario con Event Sourcing"
type: index
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "larabank: caso d'uso bancario con event sourcing activity"
~~~

</details>

# Larabank: Caso d'Uso Bancario con Event Sourcing

## Introduzione

Larabank è un'applicazione di esempio sviluppata da Spatie per dimostrare l'uso dell'Event Sourcing in Laravel, utilizzando aggregate e proiettori. Questo caso d'uso è stato analizzato e documentato per il modulo `Activity` per mostrare come i concetti di Event Sourcing possono essere applicati a un sistema bancario, con regole specifiche come limiti di saldo e notifiche automatiche.

Il repository di riferimento è [larabank-aggregates](https://github.com/spatie/larabank-aggregates), parte della documentazione di [laravel-event-sourcing](https://spatie.be/docs/laravel-event-sourcing).

## Obiettivi

- Mostrare come l'Event Sourcing può gestire transazioni bancarie complesse.
- Implementare regole di business come limiti di saldo e notifiche automatiche.
- Fornire un esempio pratico di aggregate e proiettori in un contesto finanziario.

## Regole Implementate in Larabank

- **Limite di Saldo**: Un utente non può scendere sotto -5000 su un conto.
- **Notifica di Prestito**: Quando il limite viene raggiunto tre volte consecutivamente, deve essere inviata un'email con una proposta di prestito.

## Rilevanza per il Modulo Activity

Questo caso d'uso bancario può essere adattato per monitorare attività finanziarie o transazioni correlate a pazienti, fornitori o progetti nel contesto sanitario. Ad esempio, si potrebbe tracciare il budget di una campagna sanitaria o gestire pagamenti per servizi, applicando regole simili per limiti di spesa o notifiche automatiche.

## Confronto tra Approcci di Implementazione

Spatie ha sviluppato diverse varianti di Larabank per dimostrare approcci differenti alla gestione di un'applicazione bancaria:

- **Larabank Aggregates** ([GitHub](https://github.com/spatie/larabank-aggregates)): Utilizza aggregate per gestire lo stato tramite Event Sourcing.
- **Larabank Projectors** ([GitHub](https://github.com/spatie/larabank-projectors)): Si concentra sull'uso di proiettori per creare viste di lettura ottimizzate.
- **Larabank EventSauce** ([GitHub](https://github.com/spatie/larabank-eventsauce)): Implementa Event Sourcing utilizzando la libreria EventSauce.
- **Larabank Traditional** ([GitHub](https://github.com/spatie/larabank-traditional)): Segue un approccio tradizionale senza Event Sourcing, per confronto.

Ogni variante evidenzia un aspetto diverso dell'architettura e permette di confrontare i vantaggi di Event Sourcing rispetto a metodi tradizionali. La documentazione seguente esplorerà queste differenze e il loro impatto sull'implementazione.

## Struttura della Documentazione

- **Architettura**: Spiega come sono strutturati gli aggregate e i proiettori in Larabank.
- **Eventi**: Dettaglia gli eventi principali utilizzati per gestire le transazioni.
- **Aggregate Root**: Descrive la logica di business incapsulata nell'aggregate root.
- **Proiettori**: Mostra come i proiettori creano viste di lettura per report finanziari.
- **Implementazione**: Guida pratica per adattare questo caso d'uso al modulo `Activity`.

Se hai bisogno di approfondire un aspetto specifico di Larabank o della sua applicazione al nostro contesto, fammi sapere!


<a id="introduzione-26df7f17fc"></a>

## Introduzione al Use Case Bank (Event Sourcing)

Fonte `use_cases/bank/introduzione.md`

# Introduzione al Use Case Bank (Event Sourcing)

Questo use case documenta la realizzazione di un sistema bancario ispirato a [larabank-aggregates](https://github.com/spatie/larabank-aggregates) di Spatie, che utilizza i pattern di event sourcing, aggregate root e proiettori per la gestione di conti correnti, transazioni e regole di business bancarie.

## Contesto
L'obiettivo è mostrare come implementare logiche bancarie robuste (limiti di saldo, notifiche, proposte di prestito) tramite eventi immutabili e aggregate che prendono decisioni in base allo storico degli eventi.

## Vantaggi
- Tracciabilità completa delle operazioni
- Facilità di audit e rollback
- Separazione tra logica di business (aggregate) e viste di lettura (proiezioni)
- Estendibilità tramite nuovi eventi e reattori

## Regole di Business Principali
- Un conto non può andare sotto -5000
- Se il limite viene raggiunto 3 volte di seguito, viene proposta un'offerta di prestito

La documentazione seguente dettaglia architettura, flussi, best practice e test per questo scenario.


<a id="projectors-bb060575c1"></a>

## Proiettori in Larabank

Fonte `use_cases/bank/projectors.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Proiettori in Larabank"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "proiettori in larabank activity"
~~~

</details>

# Proiettori in Larabank

## Introduzione

I proiettori in Larabank sono utilizzati per trasformare gli eventi registrati dall'aggregate in viste di lettura ottimizzate per query e report. Questo approccio è tipico dell'Event Sourcing e del pattern CQRS (Command Query Responsibility Segregation), dove la logica di scrittura (comandi) è separata dalla logica di lettura (query).

## Funzione dei Proiettori

I proiettori ascoltano gli eventi generati dall'aggregate (es. `DepositMade`, `WithdrawalMade`) e aggiornano tabelle o modelli di lettura nel database. Queste viste di lettura sono progettate per essere efficienti per operazioni di lettura, come mostrare il saldo corrente o generare report.

## Esempi di Proiettori in Larabank

Basandoci sul repository `larabank-aggregates` di Spatie, possiamo dedurre i seguenti proiettori probabili:

1. **AccountBalanceProjector**:
   - **Eventi gestiti**: `AccountOpened`, `DepositMade`, `WithdrawalMade`.
   - **Descrizione**: Aggiorna il saldo corrente di un conto in una tabella di lettura.
   - **Tabella di destinazione**: `account_balances` (ipotetica).
   - **Esempio**: Quando un `DepositMade` viene registrato, il proiettore aumenta il saldo del conto corrispondente.

2. **LimitHitTrackerProjector**:
   - **Eventi gestiti**: `LimitHit`, `LoanProposalNeeded`.
   - **Descrizione**: Tiene traccia dei tentativi di superare il limite di saldo negativo e registra quando una proposta di prestito è necessaria.
   - **Tabella di destinazione**: `limit_hits` (ipotetica).
   - **Esempio**: Incrementa un contatore per ogni `LimitHit` e resetta il contatore quando viene generato un `LoanProposalNeeded`.

3. **EmailNotificationProjector**:
   - **Eventi gestiti**: `LoanProposalNeeded`.
   - **Descrizione**: Innesca l'invio di un'email di proposta di prestito quando il limite è stato raggiunto tre volte consecutive.
   - **Azione**: Non aggiorna una tabella, ma invia una notifica (es. tramite una coda di lavoro).
   - **Esempio**: Quando riceve un `LoanProposalNeeded`, invia un'email all'utente associato al conto.

## Esempio Concettuale di Proiettore

```php
namespace App\Projectors;

use App\Events\DepositMade;
use App\Events\WithdrawalMade;
use App\Models\AccountBalance;
use Spatie\EventSourcing\Projectionist\ShouldBeCalled;

class AccountBalanceProjector implements ShouldBeCalled
{
    public function onAccountOpened(AccountOpened $event, string $uuid)
    {
        $balance = new AccountBalance();
        $balance->uuid = $uuid;
        $balance->user_id = $event->userId;
        $balance->balance = 0;
        $balance->save();
    }

    public function onDepositMade(DepositMade $event, string $uuid)
    {
        $balance = AccountBalance::where('uuid', $uuid)->firstOrFail();
        $balance->balance += $event->amount;
        $balance->save();
    }

    public function onWithdrawalMade(WithdrawalMade $event, string $uuid)
    {
        $balance = AccountBalance::where('uuid', $uuid)->firstOrFail();
        $balance->balance -= $event->amount;
        $balance->save();
    }
}
```

## Idempotenza dei Proiettori

Un aspetto cruciale dei proiettori in Larabank è che devono essere idempotenti. Questo significa che rigiocare gli stessi eventi più volte non deve portare a risultati incoerenti (es. duplicare il saldo). Per questo, i proiettori usano metodi come `firstOrFail()` o meccanismi di aggiornamento incrementale.

## Applicazione al Modulo Activity

Nel modulo `Activity`, proiettori simili potrebbero essere utilizzati per creare viste di lettura utili:
- **BudgetSummaryProjector**: Aggiorna una tabella con il budget corrente per progetto o attività, basata su eventi come `BudgetAllocated` e `ExpenseRecorded`.
- **AlertTriggerProjector**: Innesca notifiche quando vengono registrati eventi come `BudgetLimitHit`, simile a `EmailNotificationProjector`.
- **ActivityReportProjector**: Crea report aggregati per mostrare trend di spesa o utilizzo risorse, utili per dashboard.

Questo approccio separa la logica di scrittura (gestita dall'aggregate) dalla logica di lettura (gestita dai proiettori), migliorando le performance e la scalabilità del sistema.


<a id="tips-b2cdf3386b"></a>

## Consigli e Best Practice - Use Case Bancario

Fonte `use_cases/bank/tips.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Consigli e Best Practice - Use Case Bancario"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "consigli e best practice - use case bancario activity"
~~~

</details>

# Consigli e Best Practice - Use Case Bancario

## Refactoring e Miglioramenti
- Separare comandi e query (CQRS)
- Usare aggregate per la logica di dominio
- Validare input sia lato comando che evento
- Implementare proiezioni per query efficienti
- Usare snapshot per velocizzare il replay
- Integrare fallback su activitylog per audit trail
- Gestire la concorrenza sugli aggregate

## Checklist di Implementazione
- [ ] Definire eventi e comandi principali
- [ ] Implementare aggregate Account, Transaction
- [ ] Gestire proiezioni e query
- [ ] Scrivere test per ogni evento/aggregate
- [ ] Documentare i flussi principali
- [ ] Prevedere rollback e replay

## Errori Comuni
- Non validare input lato comando
- Non gestire la concorrenza sugli aggregate
- Dimenticare il rollback in caso di errore
- Non tracciare tutte le operazioni per audit

## Risorse di Approfondimento
- [Larabank Eventsauce (Spatie)](https://github.com/spatie/larabank-eventsauce)
- [Larabank Projectors (Spatie)](https://github.com/spatie/larabank-projectors)
- [Larabank Traditional (Spatie)](https://github.com/spatie/larabank-traditional)


<a id="01-introduzione-6a0ebde54e"></a>

## Introduzione al  nome progetto ion Market

Fonte `use_cases/prediction_market/01-introduzione.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Introduzione al <nome progetto>ion Market"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "introduzione al <nome progetto>ion market activity"
status: superseded
superseded_by: introduzione.md
~~~

</details>

# Introduzione al <nome progetto>ion Market

Un **<nome progetto>ion market** è una piattaforma dove gli utenti possono scommettere sull'esito di eventi futuri (politica, sport, economia, ecc.), aggregando la "saggezza della folla" per produrre previsioni statisticamente rilevanti. I <nome progetto>ion market moderni sono spesso decentralizzati (Web3), basati su blockchain e smart contract.

## Vantaggi
- Aggregazione della conoscenza collettiva
- Trasparenza e auditabilità
- Incentivi economici per la veridicità delle previsioni
- Applicazioni in politica, sport, economia, scienza

## Contesto
Questa documentazione descrive come progettare e realizzare un <nome progetto>ion market moderno, ispirato alle migliori piattaforme internazionali, utilizzando Laravel e i pattern di event sourcing.

## Novità: LMSR (Logarithmic Market Scoring Rule)
Il modulo integra ora la regola LMSR per garantire liquidità automatica e prezzi dinamici nei mercati predittivi. Per dettagli matematici e implementativi vedi il file `lmsr.md`.


<a id="03-flusso-utente-d0e056a2b9"></a>

## Flusso Utente  nome progetto ion Market

Fonte `use_cases/prediction_market/03-flusso-utente.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Flusso Utente <nome progetto>ion Market"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "flusso utente <nome progetto>ion market activity"
status: superseded
superseded_by: flusso-utente.md
~~~

</details>

# Flusso Utente <nome progetto>ion Market

1. **Creazione Mercato**: un utente crea un mercato (es. “Vincerà il candidato X?”).
   - Comando console: `market:create "Vincerà il candidato X?"`
2. **Partecipazione**: altri utenti acquistano quote (“sì” o “no”) tramite smart contract.
   - Comando console: `market:bet {marketId} {userId} {outcome} {amount}`
3. **Chiusura Mercato**: alla scadenza, un oracolo fornisce il risultato.
   - Comando console: `market:close {marketId} {outcome}`
4. **Settlement**: i vincitori ricevono automaticamente il payout.
   - Comando console: `market:settle {marketId}`

## Esempio di Flusso
- Registrazione utente (`user:register {name}`)
- Deposito fondi (wallet) (`user:deposit {userId} {amount}`)
- Scelta del mercato e acquisto quote (`market:bet ...`)
- Attesa esito evento (`market:close ...`)
- Ricezione payout automatico (`market:settle ...`)
- Storico personale e leaderboard (`user:history {userId}`)

## Pattern Context
- Ogni step può essere gestito da un context dedicato (MarketContext, UserContext, WalletContext).
- Ogni context espone i propri comandi console per interagire con il dominio.

## Zen
- "Ogni comando console è un test vivente del dominio."
- "La semplicità favorisce la testabilità e la comprensione."


<a id="05-analisi-siti-esistenti-ec6bad1401"></a>

## Analisi dei Principali  nome progetto ion Market (2024-2025)

Fonte `use_cases/prediction_market/05-analisi-siti-esistenti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Analisi dei Principali <nome progetto>ion Market (2024-2025)"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "analisi dei principali <nome progetto>ion market (2024-2025) activity"
status: superseded
superseded_by: analisi-siti-esistenti.md
~~~

</details>

# Analisi dei Principali <nome progetto>ion Market (2024-2025)

## Polymarket
- Blockchain: Ethereum/Polygon
- Mercati su politica, sport, economia; liquidità elevata; settlement automatico via smart contract
- Punti di forza: trasparenza, commissioni basse, dati in tempo reale

## Kalshi
- Regolamentazione: CFTC (USA)
- Mercati: sport, politica, clima, eventi pop
- Funzionalità: trading di contratti "Yes/No", payout automatico, bonus di benvenuto
- User Experience: interfaccia intuitiva, storico prezzi, API pubblica

## Manifold Markets
- <nome progetto>ion market social, gamificato
- Mercati: ampia varietà, anche "fun" e cultura pop
- Tecnologie: web app, token interni, reputazione utenti

## Altri (PlotX, DexWin, Hedgehog, Projection Finance)
- AMM, DeFi integration, "no-loss markets", governance decentralizzata
- Focus: crypto, sport, eventi globali

## Caratteristiche Comuni
- Smart contract per gestione trustless
- Oracoli per dati esterni
- Tokenizzazione delle quote
- Commissioni: 1-2% sulle vincite
- Trasparenza: tutte le transazioni sono pubbliche su blockchain
- Inclusività: accesso globale, pochi limiti geografici


<a id="05-analysis-siti-esistenti-05d67b7bc7"></a>

## 05 analysis siti esistenti

Fonte `use_cases/prediction_market/05-analysis-siti-esistenti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: 05-analysis-siti-esistenti
canonical: ../../../../../Themes/docs/shared-components/05-analisi-siti-esistenti.md
title: "05 analysis siti esistenti"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "05 analysis siti esistenti activity"
status: superseded
superseded_by: analysis-siti-esistenti.md
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/05-analisi-siti-esistenti.md


<a id="06-api-77c337c6b4"></a>

## Linee Guida API  nome progetto ion Market

Fonte `use_cases/prediction_market/06-api.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Linee Guida API <nome progetto>ion Market"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "linee guida api <nome progetto>ion market activity"
status: superseded
superseded_by: api.md
~~~

</details>

# Linee Guida API <nome progetto>ion Market

## Endpoints Principali
- GET /markets: lista mercati attivi
- GET /markets/{id}: dettaglio mercato
- POST /markets: creazione nuovo mercato
- POST /markets/{id}/bet: acquisto quote
- GET /user/history: storico personale
- POST /user/withdraw: richiesta payout

## Best Practice API
- Autenticazione JWT o OAuth2
- Rate limiting e logging
- Webhook per notifiche di payout
- API pubblica per dati di mercato (come Polymarket, Kalshi)
- Versionamento API


<a id="12-console-commands-f9fe0bd9c4"></a>

## Console Commands per  nome progetto ion Market

Fonte `use_cases/prediction_market/12-console-commands.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Console Commands per <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "console commands per <nome progetto>ion market activity"
~~~

</details>

# Console Commands per <nome progetto>ion Market

## Introduzione
I console commands permettono di gestire operazioni batch, manutenzione, import/export, simulazioni e automazioni nel <nome progetto>ion market.

## Struttura Consigliata
- Tutti i comandi vanno in `app/Console/Commands` del modulo <nome progetto>ionMarket.
- Naming: usare nomi descrittivi, es: `CloseExpiredMarkets`, `ImportMarketData`, `SimulateMarketOutcome`.
- Ogni comando deve:
  - Usare dependency injection per servizi e repository
  - Gestire errori e logging
  - Restituire output chiaro e codici di exit

## Esempio di Comando
```php
namespace Modules\<nome progetto>ionMarket\Console\Commands;

use Illuminate\Console\Command;
use Modules\<nome progetto>ionMarket\Services\MarketService;

class CloseExpiredMarkets extends Command
{
    protected $signature = '<nome progetto>ion:close-expired';
    protected $description = 'Chiude tutti i mercati scaduti e distribuisce i payout';

    public function __construct(private MarketService $marketService) {
        parent::__construct();
    }

    public function handle(): int
    {
        $count = $this->marketService->closeExpiredMarkets();
        $this->info("Mercati chiusi: $count");
        return self::SUCCESS;
    }
}
```

## Best Practice
- Usare signature descrittive (`<nome progetto>ion:close-expired`)
- Gestire eccezioni e loggare errori
- Scrivere test per ogni comando (feature test)
- Documentare ogni comando in README del modulo

## Errori da evitare
- Logica di business nei comandi (deve stare nei servizi)
- Output non chiaro o non standard
- Mancanza di test

## Collegamenti correlati
- [Architettura <nome progetto>ion_market](./02_architettura.md)
- [Best practice <nome progetto>ion_market](./04_best_practice.md)
- [Testing <nome progetto>ion_market](./07_test.md)
- [API <nome progetto>ion_market](./06_api.md)
- [Glossario <nome progetto>ion_market](./08_glossario.md)


<a id="readme-aefc7e9958"></a>

## Use Case  nome progetto ion Market – Event Sourcing e Console Commands

Fonte `use_cases/prediction_market/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Use Case <nome progetto>ion Market – Event Sourcing e Console Commands"
qmd: "activity use cases prediction market readme md"
type: note
tags: [documentation]
~~~

</details>

# Use Case <nome progetto>ion Market – Event Sourcing e Console Commands

## Introduzione
Questo modulo implementa un <nome progetto>ion market tramite event sourcing, aggregate root e proiezioni, ispirandosi alle best practice di progetti open source come [event-sourcing-with-laravel](https://github.com/cnastasi/event-sourcing-with-laravel).

## Obiettivi
- Tracciabilità completa delle modifiche a mercati, scommesse e payout
- Separazione della logica di business tramite eventi e aggregate
- Audit trail e rollback garantiti
- Performance e scalabilità tramite proiezioni ottimizzate

## Console Commands Principali
- `activity:market:create {title} {description} {endDate}` – Crea un nuovo mercato
- `activity:market:place-bet {marketUuid} {userId} {<nome progetto>ion} {amount}` – Piazza una scommessa
- `activity:market:resolve {marketUuid} {outcome}` – Risolve un mercato
- Altri: gestione payout, reportistica, audit (vedi esempi nei file dedicati)

## Esempi di Utilizzo
```bash
php artisan activity:market:create "Elezioni 2024" "Prevedi il vincitore" "2024-11-30"
php artisan activity:market:place-bet market_xxx 12345 "Candidato A" 100
php artisan activity:market:resolve market_xxx "Candidato A"

# 🎯 <nome progetto>ion Market Module

## 📚 Introduzione
Il modulo <nome progetto>ion Market implementa un sistema completo di mercati predittivi utilizzando l'Event Sourcing in Laravel. Permette agli utenti di scommettere sull'esito di eventi futuri, con funzionalità avanzate di gestione dei mercati, calcolo delle quote e distribuzione dei pagamenti.

## 🎯 Funzionalità Principali

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | docs/readme-en.md |
| 📚 Wiki tecnica | [./docs/wiki/](../..) |

---
**Questa documentazione è neutra e riutilizzabile, senza riferimenti a progetti specifici, e segue le regole di neutralità e modularità.**
```


<a id="aggregate-root-72045acb9b"></a>

## Radice Aggregate per  nome progetto ion Market

Fonte `use_cases/prediction_market/aggregate-root.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Radice Aggregate per <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "radice aggregate per <nome progetto>ion market activity"
~~~

</details>

# Radice Aggregate per <nome progetto>ion Market

La radice aggregate `<nome progetto>ionMarketAggregateRoot` è responsabile della gestione della logica di business per un mercato di previsione. Incapsula gli eventi e garantisce che lo stato del mercato rimanga coerente.

## Funzionalità Principali

- Creazione di un nuovo mercato di previsione.
- Registrazione delle scommesse degli utenti.
- Aggiornamento delle probabilità del mercato.
- Risoluzione del mercato e distribuzione dei pagamenti.

## Esempio di Implementazione

```php
namespace Modules\Activity\Aggregates;

use Modules\Activity\Events\<nome progetto>ionMarket\MarketCreated;
use Modules\Activity\Events\<nome progetto>ionMarket\BetPlaced;
use Modules\Activity\Events\<nome progetto>ionMarket\MarketUpdated;
use Modules\Activity\Events\<nome progetto>ionMarket\MarketResolved;
use Modules\Activity\Events\<nome progetto>ionMarket\PayoutDistributed;

class <nome progetto>ionMarketAggregateRoot
{
    private $marketId;
    private $bets = [];
    private $probabilities = [];
    private $status = 'open';
    private $winningOption = null;

    public static function createMarket(
        string $marketId,
        string $title,
        string $description,
        string $endDate,
        string $creatorId
    ): self {
        $aggregate = new self();
        $aggregate->recordThat(new MarketCreated($marketId, $title, $description, $endDate, $creatorId));
        return $aggregate;
    }

    public function placeBet(string $userId, string $optionId, float $amount, string $timestamp)
    {
        if ($this->status !== 'open') {
            throw new \Exception('Cannot place bet on a closed market');
        }
        $this->recordThat(new BetPlaced($this->marketId, $userId, $optionId, $amount, $timestamp));
    }

    public function updateProbabilities(array $newProbabilities, string $timestamp)
    {
        if ($this->status !== 'open') {
            throw new \Exception('Cannot update probabilities on a closed market');
        }
        $this->recordThat(new MarketUpdated($this->marketId, $newProbabilities, $timestamp));
    }

    public function resolveMarket(string $winningOptionId, string $timestamp)
    {
        if ($this->status !== 'open') {
            throw new \Exception('Market already resolved');
        }
        $this->recordThat(new MarketResolved($this->marketId, $winningOptionId, $timestamp));
    }

    public function distributePayout(string $userId, float $amount, string $timestamp)
    {
        if ($this->status !== 'resolved') {
            throw new \Exception('Market not yet resolved');
        }
        $this->recordThat(new PayoutDistributed($this->marketId, $userId, $amount, $timestamp));
    }

    protected function applyMarketCreated(MarketCreated $event)
    {
        $this->marketId = $event->marketId;
    }

    protected function applyBetPlaced(BetPlaced $event)
    {
        $this->bets[] = [
            'userId' => $event->userId,
            'optionId' => $event->optionId,
            'amount' => $event->amount
        ];
    }

    protected function applyMarketUpdated(MarketUpdated $event)
    {
        $this->probabilities = $event->newProbabilities;
    }

    protected function applyMarketResolved(MarketResolved $event)
    {
        $this->status = 'resolved';
        $this->winningOption = $event->winningOptionId;
    }

    private function recordThat($event)
    {
        // Logica per registrare l'evento
    }
}
```

## Considerazioni

- La radice aggregate impedisce operazioni non valide, come piazzare scommesse su un mercato chiuso.
- Gli eventi vengono applicati per aggiornare lo stato interno, garantendo che la logica di business sia centralizzata.


<a id="analisi-siti-esistenti-f2cf57ab62"></a>

## Analisi dei Principali  nome progetto ion Market (2024-2025)

Fonte `use_cases/prediction_market/analisi-siti-esistenti.md`

# Analisi dei Principali <nome progetto>ion Market (2024-2025)

## Polymarket
- Blockchain: Ethereum/Polygon
- Mercati su politica, sport, economia; liquidità elevata; settlement automatico via smart contract
- Punti di forza: trasparenza, commissioni basse, dati in tempo reale

## Kalshi
- Regolamentazione: CFTC (USA)
- Mercati: sport, politica, clima, eventi pop
- Funzionalità: trading di contratti "Yes/No", payout automatico, bonus di benvenuto
- User Experience: interfaccia intuitiva, storico prezzi, API pubblica

## Manifold Markets
- <nome progetto>ion market social, gamificato
- Mercati: ampia varietà, anche "fun" e cultura pop
- Tecnologie: web app, token interni, reputazione utenti

## Altri (PlotX, DexWin, Hedgehog, Projection Finance)
- AMM, DeFi integration, "no-loss markets", governance decentralizzata
- Focus: crypto, sport, eventi globali

## Caratteristiche Comuni
- Smart contract per gestione trustless
- Oracoli per dati esterni
- Tokenizzazione delle quote
- Commissioni: 1-2% sulle vincite
- Trasparenza: tutte le transazioni sono pubbliche su blockchain
- Inclusività: accesso globale, pochi limiti geografici


<a id="analysis-siti-esistenti-7a6ac7105d"></a>

## analysis siti esistenti

Fonte `use_cases/prediction_market/analysis-siti-esistenti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: 05-analysis-siti-esistenti
canonical: ../../../../../Themes/docs/shared-components/05-analisi-siti-esistenti.md
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/05-analisi-siti-esistenti.md


<a id="api-98499be9e7"></a>

## Linee Guida API  nome progetto ion Market

Fonte `use_cases/prediction_market/api.md`

# Linee Guida API <nome progetto>ion Market

## Endpoints Principali
- GET /markets: lista mercati attivi
- GET /markets/{id}: dettaglio mercato
- POST /markets: creazione nuovo mercato
- POST /markets/{id}/bet: acquisto quote
- GET /user/history: storico personale
- POST /user/withdraw: richiesta payout

## Best Practice API
- Autenticazione JWT o OAuth2
- Rate limiting e logging
- Webhook per notifiche di payout
- API pubblica per dati di mercato (come Polymarket, Kalshi)
- Versionamento API


<a id="challenges-0b33b84b97"></a>

## Sfide e Soluzioni per il  nome progetto ion Market

Fonte `use_cases/prediction_market/challenges.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sfide e Soluzioni per il <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "sfide e soluzioni per il <nome progetto>ion market activity"
~~~

</details>

# Sfide e Soluzioni per il <nome progetto>ion Market

L'implementazione di un <nome progetto>ion market con Event Sourcing presenta diverse sfide. Di seguito sono elencate le principali, insieme alle soluzioni proposte.

## 1. Gestione di un Alto Volume di Eventi

- **Sfida**: Un mercato popolare può generare migliaia di scommesse, rallentando la rigiocata degli eventi.
- **Soluzione**: Implementare snapshot per salvare lo stato corrente del mercato periodicamente (es. ogni 100 eventi). Questo riduce il numero di eventi da rigiocare.

## 2. Calcolo delle Probabilità in Tempo Reale

- **Sfida**: Aggiornare le probabilità del mercato in tempo reale richiede calcoli complessi basati su tutte le scommesse.
- **Soluzione**: Utilizzare un proiettore dedicato (`MarketProbabilityProjector`) per calcolare le probabilità in modo incrementale. Eseguire calcoli pesanti in background tramite code.

## 3. Versionamento degli Eventi

- **Sfida**: Con l'evoluzione del sistema, la struttura degli eventi potrebbe cambiare (es. nuovi campi in `BetPlaced`).
- **Soluzione**: Implementare convertitori di eventi per trasformare eventi vecchi in nuovi formati durante la rigiocata. Ad esempio, un `BetPlacedV1ToV2Converter` può aggiungere campi mancanti con valori predefiniti.

## 4. Coerenza dei Dati tra Proiezioni

- **Sfida**: Errori nei proiettori possono portare a discrepanze tra diverse viste di lettura.
- **Soluzione**: Garantire che i proiettori siano idempotenti e testati accuratamente. Implementare script di verifica per confrontare i dati tra proiezioni e correggere discrepanze.

## 5. Engagement degli Utenti e Qualità delle Previsioni

- **Sfida**: Un <nome progetto>ion market è efficace solo se un numero sufficiente di utenti partecipa attivamente.
- **Soluzione**: Introdurre meccanismi di gamification (es. classifiche, premi) per incentivare la partecipazione. Fornire feedback in tempo reale sulle performance delle scommesse.

## 6. Sicurezza e Frodi

- **Sfida**: Prevenire manipolazioni del mercato o scommesse fraudolente.
- **Soluzione**: Implementare controlli di integrità (es. limiti sulle scommesse per utente) e monitorare pattern sospetti tramite eventi come `SuspiciousActivityDetected`. Utilizzare autenticazione forte per gli utenti.

## 7. Conformità Regolamentare

- **Sfida**: Operare un <nome progetto>ion market può incontrare ostacoli legali e regolamentari, come visto con piattaforme come <nome progetto>It e Kalshi, che hanno dovuto affrontare limitazioni in alcune giurisdizioni.
- **Soluzione**: Collaborare con esperti legali per garantire la conformità alle normative locali e internazionali. Considerare di limitare l'accesso a determinati mercati in base alla posizione geografica dell'utente, come fa Polymarket con restrizioni in alcuni paesi.

## 8. Costi Operativi e Scalabilità

- **Sfida**: Piattaforme come Augur e Polymarket affrontano costi elevati legati alle transazioni blockchain (gas fees su Ethereum), che possono scoraggiare gli utenti.
- **Soluzione**: Esplorare blockchain con costi di transazione più bassi, come Solana (utilizzata da Hedgehog Markets), o implementare soluzioni layer-2 per ridurre i costi. Inoltre, ottimizzare gli smart contracts o i meccanismi di registrazione eventi per minimizzare le spese operative.

## 9. Liquidità del Mercato

- **Sfida**: Senza una liquidità adeguata, i mercati possono avere prezzi non rappresentativi, come osservato in piattaforme emergenti come Manifold Markets.
- **Soluzione**: Implementare meccanismi come gli Automated Market Makers (AMM) utilizzati da Ruckus Market per garantire liquidità continua. Incentivare i fornitori di liquidità con ricompense o token, simile a Projection Finance.

## 10. Educazione e Adozione da Parte degli Utenti

- **Sfida**: Molti utenti potrebbero non comprendere il funzionamento dei <nome progetto>ion markets o dell'Event Sourcing, come evidenziato dalla complessità iniziale di piattaforme come Augur.
- **Soluzione**: Creare tutorial interattivi e documentazione chiara per educare gli utenti, seguendo l'esempio di Metaculus con il suo approccio comunitario. Offrire mercati di prova con token virtuali, come fa Manifold Markets, per ridurre la barriera d'ingresso.


<a id="console-commands-37fa9068ff"></a>

## Comandi da Console per il Caso d'Uso  nome progetto ion Market

Fonte `use_cases/prediction_market/console-commands.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Comandi da Console per il Caso d'Uso <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "comandi da console per il caso d'uso <nome progetto>ion market activity"
~~~

</details>

# Comandi da Console per il Caso d'Uso <nome progetto>ion Market

## Introduzione

Questo documento descrive in dettaglio come creare e utilizzare comandi da console personalizzati per il caso d'uso `<nome progetto>ion Market` nel modulo `Activity`. I comandi da console in Laravel consentono di eseguire operazioni amministrative, di manutenzione o di debug direttamente dalla riga di comando. Qui spiegheremo come crearli, registrarli e utilizzarli per gestire mercati delle previsioni, scommesse e risoluzioni.

## Creazione di un Comando da Console

### 1. Generazione del Comando

Laravel fornisce un comando Artisan per generare la struttura base di un comando da console. Per creare un comando per il caso d'uso `<nome progetto>ion Market`, esegui:

```bash
php artisan make:command MarketCreateCommand
```

Questo creerà un file in `app/Console/Commands/MarketCreateCommand.php`. Spostiamo questo file in una directory più appropriata per il nostro modulo, ad esempio `Modules/Activity/app/Console/Commands/`.

**Motivazione**: Organizzare i comandi nel modulo `Activity` mantiene la struttura coerente e isolata.

### 2. Struttura del Comando

Modifichiamo il file `MarketCreateCommand.php` per adattarlo al nostro caso d'uso:

```php
namespace Modules\Activity\App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Activity\App\Domain\<nome progetto>ionMarket\MarketAggregate;

class MarketCreateCommand extends Command
{
    protected $signature = 'activity:market:create {title} {description} {endDate}';

    protected $description = 'Crea un nuovo mercato delle previsioni nel modulo Activity';

    public function handle()
    {
        $title = $this->argument('title');
        $description = $this->argument('description');
        $endDate = $this->argument('endDate');

        $marketUuid = uniqid('market_');
        $market = MarketAggregate::retrieve($marketUuid);

        $market->createMarket($title, $description, $endDate);
        $market->persist();

        $this->info("Mercato delle previsioni creato con UUID: {$marketUuid}, Titolo: {$title}, Data di fine: {$endDate}");
    }
}
```

**Dettagli**:
- **Namespace**: Usiamo `Modules\Activity\App\Console\Commands` per mantenere l'organizzazione modulare.
- **Signature**: Definisce il comando come `activity:market:create` con tre parametri obbligatori: `title`, `description` e `endDate`.
- **Description**: Una breve descrizione del comando, visibile con `php artisan list`.
- **Handle**: Contiene la logica per creare un mercato delle previsioni utilizzando un aggregate root `MarketAggregate` (ipotetico, basato su Event Sourcing).

### 3. Registrazione del Comando

I comandi da console in Laravel vengono automaticamente registrati se si trovano nella directory `app/Console/Commands`. Tuttavia, poiché abbiamo spostato il comando nel modulo `Activity`, dobbiamo registrarlo manualmente nel `Kernel.php` o nel service provider del modulo.

Aggiungiamo il comando in `Modules/Activity/app/Providers/ActivityServiceProvider.php`:

```php
namespace Modules\Activity\App\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Activity\App\Console\Commands\MarketCreateCommand;

class ActivityServiceProvider extends ServiceProvider
{
    protected $commands = [
        MarketCreateCommand::class,
    ];

    public function boot()
    {
        $this->commands($this->commands);
    }
}
```

**Motivazione**: Questo approccio mantiene i comandi specifici del modulo isolati e gestiti dal modulo stesso.

### 4. Utilizzo del Comando

Ora possiamo eseguire il comando da console:

```bash
php artisan activity:market:create "Chi vincerà le elezioni?" "Prevedi il vincitore delle elezioni del 2024" "2024-11-30"
```

**Output Atteso**:
```
Mercato delle previsioni creato con UUID: market_xxxxxxxxxx, Titolo: Chi vincerà le elezioni?, Data di fine: 2024-11-30
```

## Altri Comandi Utili per il Caso d'Uso <nome progetto>ion Market

### Comando per Piazzare una Scommessa

Creiamo un comando per permettere agli utenti di piazzare scommesse su un mercato:

```bash
php artisan make:command MarketPlaceBetCommand
```

Modifichiamo il file `MarketPlaceBetCommand.php`:

```php
namespace Modules\Activity\App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Activity\App\Domain\<nome progetto>ionMarket\MarketAggregate;

class MarketPlaceBetCommand extends Command
{
    protected $signature = 'activity:market:place-bet {marketUuid} {userId} {<nome progetto>ion} {amount}';

    protected $description = 'Piazza una scommessa su un mercato delle previsioni nel modulo Activity';

    public function handle()
    {
        $marketUuid = $this->argument('marketUuid');
        $userId = $this->argument('userId');
        $<nome progetto>ion = $this->argument('<nome progetto>ion');
        $amount = (float) $this->argument('amount');

        $market = MarketAggregate::retrieve($marketUuid);

        $market->placeBet($userId, $<nome progetto>ion, $amount);
        $market->persist();

        $this->info("Scommessa piazzata sul mercato {$marketUuid} dall'utente {$userId}: {$amount} su {$<nome progetto>ion}");
    }
}
```

**Utilizzo**:

```bash
php artisan activity:market:place-bet market_xxxxxxxxxx 12345 "Candidato A" 100
```

**Motivazione**: Questo comando è utile per testare il sistema o per piazzare scommesse manualmente in caso di necessità amministrativa.

### Comando per Risolvere un Mercato

Creiamo un comando per risolvere un mercato delle previsioni, determinando il risultato finale:

```bash
php artisan make:command MarketResolveCommand
```

Modifichiamo il file `MarketResolveCommand.php`:

```php
namespace Modules\Activity\App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Activity\App\Domain\<nome progetto>ionMarket\MarketAggregate;

class MarketResolveCommand extends Command
{
    protected $signature = 'activity:market:resolve {marketUuid} {outcome}';

    protected $description = 'Risolve un mercato delle previsioni con un risultato nel modulo Activity';

    public function handle()
    {
        $marketUuid = $this->argument('marketUuid');
        $outcome = $this->argument('outcome');

        $market = MarketAggregate::retrieve($marketUuid);

        $market->resolveMarket($outcome);
        $market->persist();

        $this->info("Mercato {$marketUuid} risolto con risultato: {$outcome}");
    }
}
```

**Utilizzo**:

```bash
php artisan activity:market:resolve market_xxxxxxxxxx "Candidato A"
```

**Motivazione**: Questo comando permette di chiudere un mercato e determinare i vincitori, utile per amministratori o per test.

## Comandi Aggiuntivi Ispirati a Event Sourcing con Laravel (cnastasi)

Prendendo spunto dal repository [event-sourcing-with-laravel](https://github.com/cnastasi/event-sourcing-with-laravel) di cnastasi, possiamo estendere i comandi da console per il caso d'uso `<nome progetto>ion Market` con un approccio minimalista e didattico. Questi comandi aggiuntivi sono progettati per gestire operazioni di mercato delle previsioni in modo semplice, generando eventi che possono essere tracciati per ricostruire lo stato del sistema.

### Comando per Simulare una Scommessa Massiva

Creiamo un comando per simulare scommesse massive su un mercato, utile per test di stress o demo:

```bash
php artisan make:command MarketMassBetCommand
```

Modifichiamo il file `MarketMassBetCommand.php`:

```php
namespace Modules\Activity\App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Activity\App\Domain\<nome progetto>ionMarket\MarketAggregate;

class MarketMassBetCommand extends Command
{
    protected $signature = 'activity:market:mass-bet {marketUuid} {numberOfBets} {minAmount=10} {maxAmount=100}';

    protected $description = 'Simula scommesse massive su un mercato di previsione nel modulo Activity';

    public function handle()
    {
        $marketUuid = $this->argument('marketUuid');
        $numberOfBets = (int) $this->argument('numberOfBets');
        $minAmount = (float) $this->argument('minAmount');
        $maxAmount = (float) $this->argument('maxAmount');

        $market = MarketAggregate::retrieve($marketUuid);

        for ($i = 0; $i < $numberOfBets; $i++) {
            $userId = 'user_' . uniqid();
            $<nome progetto>ion = rand(0, 1) ? 'yes' : 'no';
            $amount = rand($minAmount * 100, $maxAmount * 100) / 100;
            $market->placeBet($userId, $<nome progetto>ion, $amount);
            $this->info("Scommessa #$i: Utente {$userId} ha scommesso {$amount} su {$<nome progetto>ion}");
        }

        $market->persist();

        $this->info("Simulazione completata: {$numberOfBets} scommesse piazzate sul mercato {$marketUuid}");
    }
}
```

**Utilizzo**:

```bash
php artisan activity:market:mass-bet market_12345_xxxxxxxxxx 50 10 100
```

**Motivazione**: Questo comando, ispirato ai comandi semplici di cnastasi come `product:purchase`, permette di simulare attività su larga scala per testare la robustezza del sistema di mercato delle previsioni. Genera eventi `BetPlaced` multipli, che possono essere usati per ricostruire lo stato del mercato.

### Comando per Elencare Tutti i Mercati Attivi

Creiamo un comando per elencare tutti i mercati attivi, simile a `product:list` di cnastasi:

```bash
php artisan make:command MarketListActiveCommand
```

Modifichiamo il file `MarketListActiveCommand.php`:

```php
namespace Modules\Activity\App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Activity\App\Domain\<nome progetto>ionMarket\MarketRepository;

class MarketListActiveCommand extends Command
{
    protected $signature = 'activity:market:list-active';

    protected $description = 'Elenca tutti i mercati di previsione attivi nel modulo Activity';

    public function handle()
    {
        $repository = new MarketRepository();
        $markets = $repository->getActiveMarkets();

        if ($markets->isEmpty()) {
            $this->info('Nessun mercato attivo trovato.');
            return;
        }

        $this->table(
            ['UUID', 'Titolo', 'Data di Fine', 'Scommesse Totali'],
            $markets->map(function ($market) {
                return [
                    $market->uuid,
                    $market->title,
                    $market->endDate->format('Y-m-d H:i:s'),
                    $market->totalBets,
                ];
            })
        );
    }
}
```

**Utilizzo**:

```bash
php artisan activity:market:list-active
```

**Motivazione**: Ispirato a `product:list` di cnastasi, questo comando fornisce una panoramica rapida dei mercati attivi, utile per amministratori o per demo. Probabilmente si basa su una proiezione o modello di lettura generato dagli eventi, un concetto chiave di Event Sourcing.

### Comando per Registrare un Nuovo Mercato con Parametri Minimi

Creiamo un comando per registrare un nuovo mercato con parametri minimi, simile a `product:register` di cnastasi:

```bash
php artisan make:command MarketQuickCreateCommand
```

Modifichiamo il file `MarketQuickCreateCommand.php`:

```php
namespace Modules\Activity\App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Activity\App\Domain\<nome progetto>ionMarket\MarketAggregate;

class MarketQuickCreateCommand extends Command
{
    protected $signature = 'activity:market:quick-create {title} {daysFromNow=7}';

    protected $description = 'Crea rapidamente un mercato di previsione con parametri minimi nel modulo Activity';

    public function handle()
    {
        $title = $this->argument('title');
        $daysFromNow = (int) $this->argument('daysFromNow');

        $marketUuid = uniqid('market_');
        $endDate = now()->addDays($daysFromNow);
        $description = "Mercato rapido: {$title}";

        $market = MarketAggregate::retrieve($marketUuid);
        $market->createMarket($title, $description, $endDate);
        $market->persist();

        $this->info("Mercato rapido creato con UUID: {$marketUuid}, Titolo: {$title}, Fine: {$endDate}");
    }
}
```

**Utilizzo**:

```bash
php artisan activity:market:quick-create "Prossimo Campionato" 14
```

**Motivazione**: Ispirato a `product:register` di cnastasi, questo comando semplifica la creazione di un mercato per demo o test rapidi, generando un evento `MarketCreated`. Riduce la complessità rispetto al comando `activity:market:create`, concentrandosi su parametri essenziali.

## Best Practices per i Comandi da Console

- **Namespace Coerente**: Usa un namespace che rifletta la posizione del modulo (`Modules\Activity\App\Console\Commands`) per mantenere l'organizzazione.
- **Nomi Descrittivi**: Usa nomi di comandi chiari e specifici (es. `activity:market:create`) per evitare ambiguità.
- **Parametri e Opzioni**: Definisci parametri obbligatori e opzioni facoltative per rendere i comandi flessibili.
- **Feedback Utente**: Usa `$this->info()`, `$this->error()`, ecc., per fornire feedback chiaro durante l'esecuzione.
- **Gestione Errori**: Implementa controlli per prevenire errori e fornire messaggi utili.
- **Registrazione**: Registra i comandi nel service provider del modulo per mantenere l'isolamento.

## Best Practices Ispirate a cnastasi

- **Semplicità nei Comandi**: Come cnastasi, mantenere i comandi da console focalizzati su singole operazioni di business (es. creare, scommettere, elencare) per facilitare l'uso e la comprensione.
- **Output Chiaro**: Fornire feedback dettagliato (es. tabelle per elenchi, messaggi di conferma per azioni) per migliorare l'esperienza utente, come visto in `product:list`.
- **Approccio Didattico**: Creare comandi che non solo svolgono funzioni amministrative, ma servono anche a dimostrare i principi di Event Sourcing, come la generazione di eventi per ogni azione.

## Conclusione

I comandi da console sono strumenti essenziali per gestire operazioni nel caso d'uso `<nome progetto>ion Market` del modulo `Activity`. Seguendo i passaggi descritti, puoi creare comandi personalizzati per creare mercati, piazzare scommesse e risolvere mercati, migliorando la gestione e il debug del sistema. Questi comandi possono essere ulteriormente estesi per coprire altre funzionalità specifiche come report di mercato, simulazioni di scommesse o gestione degli utenti.

Integrando l'approccio minimalista e didattico del repository di cnastasi, abbiamo esteso i comandi da console per il caso d'uso `<nome progetto>ion Market` con strumenti pratici come `activity:market:mass-bet`, `activity:market:list-active` e `activity:market:quick-create`. Questi comandi, ispirati a quelli di cnastasi per la gestione del magazzino, migliorano la capacità di testare, dimostrare e amministrare i mercati di previsioni, mantenendo un focus sugli eventi come fonte di verità. Questo approccio ci permette di bilanciare semplicità e potenza, rendendo il sistema accessibile a sviluppatori di diversi livelli di esperienza.


<a id="development-14348f1a40"></a>

## Guida allo Sviluppo del Modulo  nome progetto ion Market

Fonte `use_cases/prediction_market/development.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Guida allo Sviluppo del Modulo <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "guida allo sviluppo del modulo <nome progetto>ion market activity"
~~~

</details>

# 🛠️ Guida allo Sviluppo del Modulo <nome progetto>ion Market

## 📋 Prerequisiti

- PHP 8.2+
- Composer 2.0+
- Laravel 10.x
- Redis 6.0+
- MySQL 8.0+ o PostgreSQL 13+
- Node.js 16+ (per gli asset frontend)

## 🚀 Configurazione Iniziale

### 1. Installazione delle Dipendenze

```bash

# Installare le dipendenze PHP
composer require spatie/laravel-event-sourcing laravel/sanctum

# Installare le dipendenze frontend
npm install && npm run dev
```

### 2. Configurazione Ambiente

Copia il file di ambiente di esempio e genera la chiave dell'applicazione:

```bash
cp .env.example .env
php artisan key:generate
```

Configura le variabili d'ambiente nel file `.env`:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<nome progetto>ion_market
DB_USERNAME=root
DB_PASSWORD=

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

EVENT_SOURCING_CACHE_DRIVER=redis
```

### 3. Esecuzione delle Migrazioni

```bash
php artisan migrate
```

### 4. Avvio dei Worker

Avvia i worker per elaborare le code:

```bash
php artisan queue:work --tries=3 --timeout=300
```

## 🏗️ Struttura del Progetto

```
app/
  Console/
    Commands/
      Market/           # Comandi Artisan per la gestione dei mercati
      Bet/              # Comandi Artisan per la gestione delle scommesse

  Domain/
    <nome progetto>ionMarket/
      Models/          # Modelli Eloquent
      Events/           # Eventi di dominio
      Commands/         # Comandi CQRS
      Queries/          # Query CQRS
      Projectors/       # Proiettori per gli eventi
      Listeners/        # Listener per gli eventi
      Jobs/             # Job in coda

  Http/
    Controllers/
      Api/
        V1/            # API Controllers
    Requests/           # Form requests
    Resources/          # API Resources

config/
  <nome progetto>ion-market.php  # Configurazione del modulo

database/
  migrations/          # Migrazioni del database
  seeders/             # Seeder per i dati di test

resources/
  js/
    Pages/
      Markets/       # Componenti Livewire/Vue per i mercati
      Bets/           # Componenti Livewire/Vue per le scommesse
  lang/               # Traduzioni

tests/
  Feature/
    Api/
      V1/            # Test delle API
    Console/         # Test dei comandi
  Unit/
    Domain/        # Test di unità del dominio
```

## 🧪 Test

### Esecuzione dei Test

```bash

# Esegui tutti i test
php artisan test

# Esegui i test di unità
php artisan test --testsuite=Unit

# Esegui i test di feature
php artisan test --testsuite=Feature

# Esegui un singolo test
php artisan test --filter=test_can_create_market
```

### Test di Integrazione

I test di integrazione verificano l'interazione tra i vari componenti del sistema:

```php
// tests/Feature/Api/V1/MarketTest.php

public function test_can_create_market()
{
    $user = User::factory()->create();

    $response = $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/markets', [
            'title' => 'Test Market',
            'description' => 'Test Description',
            'outcomes' => ['Yes', 'No'],
            'closes_at' => now()->addDays(7)->toDateTimeString(),
        ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'data' => [
                'id',
                'title',
                'status',
                'created_at',
            ]
        ]);
}
```

## 🔄 Sviluppo di Nuove Funzionalità

### 1. Aggiungere un Nuovo Comando

1. Crea un nuovo comando Artisan:

```bash
php artisan make:command Market/CloseExpiredMarketsCommand
```

2. Implementa la logica del comando:

```php
// app/Console/Commands/Market/CloseExpiredMarketsCommand.php

protected $signature = 'market:close-expired';
protected $description = 'Close markets that have passed their closing time';

public function handle()
{
    $count = Market::query()
        ->where('status', MarketStatus::OPEN)
        ->where('closes_at', '<=', now())
        ->each(function (Market $market) {
            $market->close();
        })
        ->count();

    $this->info("Closed {$count} expired markets.");

    return Command::SUCCESS;
}
```

### 2. Aggiungere un Nuovo Endpoint API

1. Crea una nuova route in `routes/api.php`:

```php
// routes/api.php

use App\Http\Controllers\Api\V1\MarketController;

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('markets', MarketController::class);

    // Altri endpoint...
});
```

2. Crea un nuovo controller:

```php
// app/Http/Controllers/Api/V1/MarketController.php

class MarketController extends Controller
{
    public function index(MarketRepository $repository)
    {
        $markets = $repository->getActiveMarkets();

        return MarketResource::collection($markets);
    }

    public function store(StoreMarketRequest $request, CreateMarketHandler $handler)
    {
        $market = $handler->handle($request->validated());

        return new MarketResource($market);
    }

    // Altri metodi...
}
```

## 🐛 Debugging

### Logging

Il modulo utilizza il sistema di logging di Laravel. Puoi accedere ai log in `storage/logs/laravel.log`.

### Tinker

Usa Tinker per interagire con il codice in modalità REPL:

```bash
php artisan tinker

// Esempio: Creare un mercato di test
$market = \App\Models\Market::create([
    'title' => 'Test Market',
    'description' => 'Test Description',
    'status' => 'open',
    'closes_at' => now()->addDays(7),
]);
```

### Telescope

Per il debug in fase di sviluppo, installa e configura Laravel Telescope:

```bash
composer require laravel/telescope --dev
php artisan telescope:install
php artisan migrate
```

## 🔄 Deployment

### Ambiente di Produzione

1. **Ottimizzazione**

```bash

# Ottimizza il caricamento delle classi
composer install --optimize-autoloader --no-dev

# Cache delle configurazioni
php artisan config:cache

# Cache delle rotte
php artisan route:cache

# Cache delle viste
php artisan view:cache
```

2. **Code di Lavoro**

Configura un gestore di processi come Supervisor per gestire i worker:

```ini
[program:<nome progetto>ion-market-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/<nome progetto>ion-market/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=8
directory=/var/www/<nome progetto>ion-market
redirect_stderr=true
stdout_logfile=/var/log/supervisor/<nome progetto>ion-market-worker.log
stopwaitsecs=3600
```

### Monitoraggio

Configura strumenti di monitoraggio come:

- **Laravel Horizon** per il monitoraggio delle code
- **Sentry** per il tracciamento degli errori
- **Prometheus** + **Grafana** per le metriche

## 🤝 Contributi

1. Forka il repository
2. Crea un branch per la tua feature (`git checkout -b feature/amazing-feature`)
3. Fai commit delle tue modifiche (`git commit -m 'Add some amazing feature'`)
4. Pusha il branch (`git push origin feature/amazing-feature`)
5. Apri una Pull Request

### Convenzioni di Codice

- Segui lo [PSR-12](https://www.php-fig.org/psr/psr-12/)
- Scrivi test per il nuovo codice
- Documenta le nuove funzionalità
- Aggiorna il CHANGELOG.md

## 📚 Risorse Aggiuntive

- [Documentazione Ufficiale Laravel](https://laravel.com/docs)
- [Event Sourcing in Laravel](https://spatie.be/docs/laravel-event-sourcing/v5/introduction)
- [Domain-Driven Design](https://domainlanguage.com/ddd/)
- [CQRS Pattern](https://martinfowler.com/bliki/CQRS.html)

## 📄 Licenza

Questo progetto è open-source con licenza [MIT](LICENSE).


<a id="events-704f25b96e"></a>

## Eventi del  nome progetto ion Market

Fonte `use_cases/prediction_market/events.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Eventi del <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "eventi del <nome progetto>ion market activity"
~~~

</details>

# Eventi del <nome progetto>ion Market

Gli eventi sono il cuore del sistema di Event Sourcing per un <nome progetto>ion market. Di seguito sono elencati gli eventi principali che dovrebbero essere implementati nel modulo `Activity`.

## Eventi Principali

1. **MarketCreated**
   - **Descrizione**: Registra la creazione di un nuovo mercato di previsione.
   - **Dati**: `marketId`, `title`, `description`, `endDate`, `creatorId`.
   - **Esempio**: Un mercato viene creato per prevedere l'esito di una campagna sanitaria.

2. **BetPlaced**
   - **Descrizione**: Registra una scommessa effettuata da un utente su un'opzione del mercato.
   - **Dati**: `marketId`, `userId`, `optionId`, `amount`, `timestamp`.
   - **Esempio**: Un utente scommette 100 token sull'opzione "successo" di una campagna.

3. **MarketUpdated**
   - **Descrizione**: Registra un aggiornamento delle probabilità o dello stato del mercato.
   - **Dati**: `marketId`, `newProbabilities`, `timestamp`.
   - **Esempio**: Le probabilità di un'opzione cambiano in base alle scommesse ricevute.

4. **MarketResolved**
   - **Descrizione**: Registra la risoluzione del mercato con il risultato finale.
   - **Dati**: `marketId`, `winningOptionId`, `timestamp`.
   - **Esempio**: Il mercato si chiude e l'opzione "successo" è dichiarata vincitrice.

5. **PayoutDistributed**
   - **Descrizione**: Registra la distribuzione dei pagamenti agli utenti vincitori.
   - **Dati**: `marketId`, `userId`, `amount`, `timestamp`.
   - **Esempio**: Un utente riceve 150 token per aver scommesso sull'opzione corretta.

## Implementazione degli Eventi

**Esempio di Evento `BetPlaced` in Laravel**:
```php
namespace Modules\Activity\Events\<nome progetto>ionMarket;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class BetPlaced extends ShouldBeStored
{
    public function __construct(
        public string $marketId,
        public string $userId,
        public string $optionId,
        public float $amount,
        public string $timestamp
    ) {}
}
```

Questi eventi devono essere registrati da una radice aggregate come `<nome progetto>ionMarketAggregateRoot` per garantire la coerenza dello stato.


<a id="examples-03b9a9b1ba"></a>

## Esempi Reali di  nome progetto ion Market Platforms

Fonte `use_cases/prediction_market/examples.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Esempi Reali di <nome progetto>ion Market Platforms"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "esempi reali di <nome progetto>ion market platforms activity"
~~~

</details>

# Esempi Reali di <nome progetto>ion Market Platforms

Questa sezione fornisce una panoramica di alcune delle principali piattaforme di <nome progetto>ion market esistenti, evidenziando le loro caratteristiche, approcci tecnologici e lezioni che possiamo applicare al nostro sistema nel modulo `Activity`.

## 1. Polymarket

- **Descrizione**: Polymarket è una piattaforma decentralizzata di <nome progetto>ion market costruita su Ethereum e Polygon. Lanciata nel 2020, permette agli utenti di scommettere su eventi reali utilizzando la stablecoin USDC.
- **Caratteristiche Principali**:
  - Trasparenza attraverso blockchain, con tutte le transazioni registrate su un ledger pubblico.
  - Utilizzo di liquidity pools per garantire prezzi equi e valutazioni in tempo reale.
  - Smart contracts per l'automazione dei pagamenti, riducendo errori umani.
  - Ampia gamma di mercati, inclusi politica, sport ed eventi attuali.
- **Successi**: Durante le elezioni presidenziali USA del 2024, Polymarket ha registrato un volume di trading di $380 milioni in un solo mese, dimostrando la sua accuratezza predittiva rispetto ai sondaggi tradizionali.
- **Lezioni per il nostro sistema**:
  - Implementare meccanismi di liquidità per garantire che i mercati siano sempre attivi.
  - Considerare l'uso di stablecoin o token interni per ridurre la volatilità.
  - Focalizzarsi su eventi di grande interesse per attirare un pubblico ampio.

## 2. Kalshi

- **Descrizione**: Kalshi è la prima piattaforma di <nome progetto>ion market completamente regolamentata negli Stati Uniti, lanciata per offrire trading su eventi quotidiani.
- **Caratteristiche Principali**:
  - Conformità regolamentare che garantisce legittimità e attrae trader istituzionali e casual.
  - Mercati su temi vari come meteo, economia e intrattenimento.
  - Interfaccia utente semplificata per trader esperti e novizi.
- **Lezioni per il nostro sistema**:
  - Considerare aspetti regolamentari per mercati specifici, specialmente in contesti sanitari.
  - Offrire un'interfaccia intuitiva per ridurre la barriera d'ingresso per nuovi utenti.

## 3. Augur

- **Descrizione**: Augur è una piattaforma decentralizzata su Ethereum che permette agli utenti di creare mercati personalizzati su qualsiasi argomento.
- **Caratteristiche Principali**:
  - Mercati personalizzabili, dando flessibilità agli utenti.
  - Utilizzo del token REPv2 per incentivare report accurati e garantire l'integrità dei risultati.
  - Natura open-source che promuove l'innovazione attraverso contributi della community.
- **Lezioni per il nostro sistema**:
  - Consentire la creazione di mercati personalizzati per eventi specifici del settore sanitario.
  - Implementare meccanismi di incentivazione per garantire previsioni accurate.

## 4. Metaculus

- **Descrizione**: Metaculus si concentra su previsioni collaborative, specialmente in scienza e tecnologia, aggregando previsioni per consensus.
- **Caratteristiche Principali**:
  - Modello comunitario che incoraggia analisi approfondite.
  - Focus su argomenti di interesse pubblico come AI e cambiamento climatico.
  - Approccio accademico piuttosto che commerciale.
- **Lezioni per il nostro sistema**:
  - Promuovere la collaborazione tra utenti per migliorare la qualità delle previsioni.
  - Concentrarsi su temi rilevanti per l'organizzazione, come trend sanitari o tecnologici.

## 5. <nome progetto>It

- **Descrizione**: <nome progetto>It è specializzato in previsioni politiche, operando come progetto di ricerca per studi accademici.
- **Caratteristiche Principali**:
  - Focus su elezioni e eventi governativi.
  - Interfaccia semplice per utenti di tutti i livelli.
  - Supporto a ricerche accademiche con dati preziosi.
- **Lezioni per il nostro sistema**:
  - Identificare nicchie specifiche (es. politiche sanitarie) per mercati mirati.
  - Utilizzare i dati raccolti per analisi e report interni.

## 6. Manifold Markets

- **Descrizione**: Manifold Markets combina trading con denaro virtuale e un approccio comunitario, ideale per principianti.
- **Caratteristiche Principali**:
  - Sistema di denaro virtuale elimina rischi finanziari.
  - Design gamificato per incoraggiare la partecipazione.
  - Mercati personalizzati creati dagli utenti.
- **Lezioni per il nostro sistema**:
  - Implementare un sistema di token virtuali per test o per utenti non pronti a rischi finanziari.
  - Introdurre elementi di gamification per aumentare l'engagement.

## 7. Hedgehog Markets

- **Descrizione**: Hedgehog Markets, su Solana, offre un'esperienza utente fluida con transazioni veloci e costi bassi.
- **Caratteristiche Principali**:
  - Mercati "no-loss" che combinano <nome progetto>ion markets con DeFi, permettendo agli utenti di generare rendimenti senza perdere il capitale iniziale.
  - Smart contracts per esecuzioni istantanee e trasparenti.
- **Lezioni per il nostro sistema**:
  - Esplorare integrazioni con meccanismi di finanza decentralizzata per offrire opzioni a basso rischio.
  - Garantire transazioni rapide per migliorare l'esperienza utente.

## Considerazioni Finali

Analizzando queste piattaforme, possiamo trarre diverse best practices per il nostro <nome progetto>ion market nel modulo `Activity`:
- **Trasparenza e Fiducia**: Utilizzare tecnologie come blockchain o registri immutabili per garantire trasparenza, come fa Polymarket.
- **Accessibilità**: Offrire interfacce semplici e opzioni senza rischi finanziari, come Manifold Markets.
- **Incentivazione**: Implementare sistemi di ricompensa per previsioni accurate, come Augur con REPv2.
- **Flessibilità**: Consentire mercati personalizzati per rispondere a bisogni specifici dell'organizzazione.
- **Gamification**: Aumentare l'engagement con elementi di gioco e classifiche.

Incorporare queste lezioni nel nostro sistema migliorerà l'efficacia e l'adozione del <nome progetto>ion market, rendendolo uno strumento prezioso per decisioni strategiche.

# Esempi Pratici - <nome progetto>ion Market

## Calcolo quote con LMSR
```php
$lmsr = new LmsrQuoteCalculator(b: 100);
$quantities = ['A' => 10, 'B' => 5, 'C' => 0];
$prices = $lmsr->getPrices($quantities);
// $prices['A'], $prices['B'], $prices['C']
```

## Comando: Creazione Mercato
```php
$command = new CreateMarket(
    name: 'Elezioni 2024',
    outcomes: ['A', 'B', 'C'],
    closingDate: '2024-12-31 23:59:59'
);
```

## Evento: Piazzamento Scommessa
```php
$event = new BetPlaced(
    marketUuid: $market->uuid,
    userUuid: $user->uuid,
    amount: 100.0,
    outcome: 'A'
);
```

## Query: Proiezione saldo utente
```php
$balance = UserBalanceProjection::forUser($user->uuid);
```

## Fallback su activitylog
Se l'evento non viene processato correttamente:
```php
activity()
    ->causedBy($user)
    ->performedOn($market)
    ->withProperties(['amount' => 100, 'outcome' => 'A'])
    ->log('BetPlaced fallback');
```


<a id="flow-7aac3284f8"></a>

## Flusso degli Eventi -  nome progetto ion Market

Fonte `use_cases/prediction_market/flow.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Flusso degli Eventi - <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "flusso degli eventi - <nome progetto>ion market activity"
~~~

</details>

# Flusso degli Eventi - <nome progetto>ion Market

## 1. Creazione Mercato
```mermaid
sequenceDiagram
    participant Admin
    participant MarketMaker
    participant System
    Admin->>MarketMaker: Abilita creazione mercato
    MarketMaker->>System: Crea nuovo mercato
    System->>System: Genera evento MarketCreated
```

## 2. Piazzamento Scommessa
```mermaid
sequenceDiagram
    participant User
    participant System
    User->>System: PlaceBet
    System->>System: Genera evento BetPlaced
    System->>User: Conferma scommessa
```

## 3. Chiusura Mercato e Payout
```mermaid
sequenceDiagram
    participant Oracolo
    participant System
    participant User
    Oracolo->>System: Fornisce esito
    System->>System: Genera evento MarketClosed
    System->>System: Genera evento PayoutProcessed
    System->>User: Aggiorna saldo vincitori
```

## 4. Audit Trail e Rollback
- Tutti gli eventi sono persistiti e possono essere rigiocati per ricostruire lo stato
- Possibilità di rollback tramite snapshot e replay


<a id="flusso-utente-8f63c65d0b"></a>

## Flusso Utente  nome progetto ion Market

Fonte `use_cases/prediction_market/flusso-utente.md`

# Flusso Utente <nome progetto>ion Market

1. **Creazione Mercato**: un utente crea un mercato (es. “Vincerà il candidato X?”).
   - Comando console: `market:create "Vincerà il candidato X?"`
2. **Partecipazione**: altri utenti acquistano quote (“sì” o “no”) tramite smart contract.
   - Comando console: `market:bet {marketId} {userId} {outcome} {amount}`
3. **Chiusura Mercato**: alla scadenza, un oracolo fornisce il risultato.
   - Comando console: `market:close {marketId} {outcome}`
4. **Settlement**: i vincitori ricevono automaticamente il payout.
   - Comando console: `market:settle {marketId}`

## Esempio di Flusso
- Registrazione utente (`user:register {name}`)
- Deposito fondi (wallet) (`user:deposit {userId} {amount}`)
- Scelta del mercato e acquisto quote (`market:bet ...`)
- Attesa esito evento (`market:close ...`)
- Ricezione payout automatico (`market:settle ...`)
- Storico personale e leaderboard (`user:history {userId}`)

## Pattern Context
- Ogni step può essere gestito da un context dedicato (MarketContext, UserContext, WalletContext).
- Ogni context espone i propri comandi console per interagire con il dominio.

## Zen
- "Ogni comando console è un test vivente del dominio."
- "La semplicità favorisce la testabilità e la comprensione."


<a id="implementation-2ab35bd6af"></a>

## Implementazione del  nome progetto ion Market

Fonte `use_cases/prediction_market/implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione del <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity, use_cases]
qmd: "implementazione del <nome progetto>ion market activity"
~~~

</details>

# Implementazione del <nome progetto>ion Market

Questa guida fornisce i passaggi per implementare un <nome progetto>ion market nel modulo `Activity` utilizzando l'Event Sourcing.

## Passaggi Principali

1. **Definizione dei Modelli e delle Tabelle di Proiezione**
   - Creare modelli per le proiezioni come `MarketSummary`, `UserBet` e `PayoutReport`.
   - Definire migration per le tabelle corrispondenti (`market_summaries`, `user_bets`, `payout_reports`).

2. **Creazione degli Eventi**
   - Definire classi per ogni evento (`MarketCreated`, `BetPlaced`, `MarketUpdated`, `MarketResolved`, `PayoutDistributed`).
   - Assicurarsi che ogni evento contenga i dati necessari per aggiornare lo stato.

3. **Implementazione della Radice Aggregate**
   - Creare `<nome progetto>ionMarketAggregateRoot` per gestire la logica di business.
   - Garantire che la radice aggregate impedisca operazioni non valide (es. scommesse su mercati chiusi).

4. **Sviluppo dei Proiettori**
   - Implementare proiettori per aggiornare le viste di lettura (`MarketSummaryProjector`, `UserBetProjector`, `PayoutReportProjector`).
   - Testare i proiettori per garantire che gestiscano correttamente gli eventi.

5. **Integrazione con l'Interfaccia Utente**
   - Creare controller per gestire le richieste degli utenti (es. creazione mercato, piazzamento scommesse).
   - Utilizzare la radice aggregate per registrare eventi in risposta alle azioni degli utenti.
   - Mostrare dati in tempo reale utilizzando le proiezioni.

6. **Testing**
   - Scrivere test per la radice aggregate, verificando che gli eventi siano registrati correttamente.
   - Testare i proiettori per garantire che le viste di lettura siano aggiornate come previsto.

## Best Practices dalle Piattaforme Esistenti

Analizzando piattaforme di successo, possiamo integrare diverse best practices nella nostra implementazione:

- **Trasparenza**: Seguire l'esempio di Polymarket e Augur, utilizzando tecnologie blockchain o registri immutabili per garantire che tutte le transazioni e i risultati siano verificabili.
- **User Experience**: Offrire un'interfaccia semplice e intuitiva come quella di Kalshi, con tutorial o mercati di prova (ispirati a Manifold Markets) per educare gli utenti.
- **Liquidità**: Implementare meccanismi come gli Automated Market Makers (AMM) di Ruckus Market per garantire che i mercati siano sempre attivi e i prezzi rappresentativi.
- **Gamification**: Aumentare l'engagement con elementi di gioco come classifiche o premi, seguendo l'approccio di Hedgehog Markets e Manifold Markets.
- **Conformità**: Considerare aspetti regolamentari, come fa Kalshi, specialmente per mercati legati a dati sensibili o decisioni sanitarie.

## Passaggi Aggiuntivi per l'Implementazione

7. **Ottimizzazione delle Performance**:
   - Implementare snapshot per ridurre il numero di eventi da rigiocare, come soluzione a mercati con alto volume (es. Polymarket durante le elezioni).
   - Utilizzare blockchain a basso costo o soluzioni layer-2 per minimizzare le spese operative, seguendo l'esempio di Hedgehog Markets su Solana.

8. **Sicurezza e Monitoraggio**:
   - Implementare controlli anti-frode, come limiti sulle scommesse per utente, e monitorare attività sospette con eventi dedicati (`SuspiciousActivityDetected`).
   - Garantire autenticazione forte per proteggere i dati degli utenti, specialmente in un contesto sanitario.

9. **Incentivazione e Community**:
   - Offrire ricompense per previsioni accurate, simile al sistema REPv2 di Augur, per migliorare la qualità dei dati raccolti.
   - Promuovere una community collaborativa, ispirandosi a Metaculus, per discutere trend sanitari o tecnologici.

## Esempio di Controller

```php
namespace Modules\Activity\Http\Controllers;

use Modules\Activity\Aggregates\<nome progetto>ionMarketAggregateRoot;
use Illuminate\Http\Request;

class <nome progetto>ionMarketController
{
    public function createMarket(Request $request)
    {
        $marketId = uniqid();
        $aggregate = <nome progetto>ionMarketAggregateRoot::createMarket(
            $marketId,
            $request->input('title'),
            $request->input('description'),
            $request->input('end_date'),
            auth()->user()->uuid
        );
        return response()->json(['market_id' => $marketId]);
    }

    public function placeBet(Request $request, $marketId)
    {
        $aggregate = <nome progetto>ionMarketAggregateRoot::retrieve($marketId);
        $aggregate->placeBet(
            auth()->user()->uuid,
            $request->input('option_id'),
            $request->input('amount'),
            now()->toString()
        );
        return response()->json(['success' => true]);
    }
}

## Considerazioni sulle Performance

- Implementare snapshot per la radice aggregate se i mercati hanno molti eventi.
- Utilizzare code per elaborare eventi in background, specialmente per l'aggiornamento delle probabilità.
```


<a id="index-c41223de82"></a>

## nome progetto ion Market Use Case

Fonte `use_cases/prediction_market/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "<nome progetto>ion Market Use Case"
type: index
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "<nome progetto>ion market use case activity"
~~~

</details>

# <nome progetto>ion Market Use Case

## Introduzione

Un **<nome progetto>ion Market** è un mercato in cui i partecipanti possono scommettere sul risultato di eventi futuri, come elezioni, risultati sportivi o trend di mercato. Questo use case descrive come il modulo `Activity` può essere utilizzato per implementare un sistema di <nome progetto>ion market utilizzando l'approccio di Event Sourcing in Laravel.

## Meccanismo di Pricing: Logarithmic Market Scoring Rule (LMSR)

Il sistema utilizza il **Logarithmic Market Scoring Rule (LMSR)** come meccanismo di pricing automatizzato. Questo approccio offre diversi vantaggi:

1. **Liquidità Continua**: Il LMSR garantisce che ci sia sempre un prezzo disponibile per ogni outcome, eliminando la necessità di ordini di acquisto/vendita.
2. **Pricing Automatico**: I prezzi vengono calcolati automaticamente in base alla formula:
   ```
   p_i = e^q_i / Σ(e^q_j)
   ```
   dove:
   - p_i è il prezzo dell'outcome i
   - q_i è la quantità di quote dell'outcome i
   - e è la base del logaritmo naturale

3. **Gestione del Rischio**: Il parametro b (liquidity parameter) controlla la profondità del mercato e la volatilità dei prezzi.

### Implementazione LMSR

```php
namespace Modules\Activity\Services;

class LMSRMarketMaker
{
    private float $b; // liquidity parameter
    private array $quantities;

    public function __construct(float $b, array $initialQuantities)
    {
        $this->b = $b;
        $this->quantities = $initialQuantities;
    }

    public function calculatePrice(int $outcomeIndex): float
    {
        $sum = 0;
        foreach ($this->quantities as $q) {
            $sum += exp($q / $this->b);
        }
        return exp($this->quantities[$outcomeIndex] / $this->b) / $sum;
    }

    public function calculateCost(array $quantities): float
    {
        $sum = 0;
        foreach ($quantities as $q) {
            $sum += exp($q / $this->b);
        }
        return $this->b * log($sum);
    }

    public function updateQuantities(array $newQuantities): void
    {
        $this->quantities = $newQuantities;
    }
}
```

### Eventi LMSR

1. **MarketMakerInitialized**: Registra l'inizializzazione del market maker con il parametro b e le quantità iniziali.
2. **PriceUpdated**: Registra l'aggiornamento dei prezzi dopo ogni trade.
3. **LiquidityParameterChanged**: Registra modifiche al parametro b per regolare la liquidità del mercato.

## Obiettivi

- Permettere agli utenti di creare mercati di previsione per eventi specifici.
- Consentire agli utenti di piazzare scommesse su possibili risultati.
- Tracciare tutte le attività relative ai mercati e alle scommesse come eventi.
- Fornire report e proiezioni in tempo reale basati sugli eventi registrati.

## Eventi Principali

1. **MarketCreated**: Registra la creazione di un nuovo mercato di previsione con dettagli come nome, descrizione, data di scadenza e possibili risultati.
2. **MarketMakerInitialized**: Registra l'inizializzazione del market maker LMSR con il parametro b e le quantità iniziali per ogni outcome.
3. **BetPlaced**: Registra una scommessa piazzata da un utente su un risultato specifico di un mercato, includendo il prezzo calcolato dal LMSR.
4. **PriceUpdated**: Registra l'aggiornamento dei prezzi dopo ogni trade, mantenendo la tracciabilità delle variazioni di prezzo.
5. **LiquidityParameterChanged**: Registra modifiche al parametro b per regolare la liquidità del mercato.
6. **MarketResolved**: Registra la risoluzione di un mercato, indicando il risultato vincitore e distribuendo i premi agli utenti che hanno scommesso correttamente.
7. **UserBalanceUpdated**: Registra l'aggiornamento del saldo di un utente dopo la risoluzione di un mercato.

## Radice Aggregate

**<nome progetto>ionMarketAggregateRoot**: Gestisce la logica di business per un mercato di previsione.

```php
namespace Modules\Activity\Aggregates;

use Modules\Activity\Services\LMSRMarketMaker;

class <nome progetto>ionMarketAggregateRoot
{
    private $uuid;
    private $bets = [];
    private $status = 'open';
    private $marketMaker;

    public static function create(string $uuid, string $name, string $description, array $outcomes, string $expiryDate, float $b): self
    {
        $aggregate = new self();
        $aggregate->recordThat(new MarketCreated($uuid, $name, $description, $outcomes, $expiryDate));

        // Inizializza il market maker con quantità iniziali uguali per tutti gli outcomes
        $initialQuantities = array_fill(0, count($outcomes), 0);
        $aggregate->marketMaker = new LMSRMarketMaker($b, $initialQuantities);
        $aggregate->recordThat(new MarketMakerInitialized($uuid, $b, $initialQuantities));

        return $aggregate;
    }

    public function placeBet(string $userId, string $outcome, float $amount)
    {
        if ($this->status !== 'open') {
            throw new \Exception('Cannot place bet on a closed market');
        }

        // Calcola il prezzo usando LMSR
        $outcomeIndex = array_search($outcome, $this->outcomes);
        $price = $this->marketMaker->calculatePrice($outcomeIndex);

        // Aggiorna le quantità e registra l'evento
        $newQuantities = $this->marketMaker->getQuantities();
        $newQuantities[$outcomeIndex] += $amount;
        $this->marketMaker->updateQuantities($newQuantities);

        $this->recordThat(new BetPlaced($this->uuid, $userId, $outcome, $amount, $price));
        $this->recordThat(new PriceUpdated($this->uuid, $this->marketMaker->getCurrentPrices()));
    }

    public function updateLiquidityParameter(float $newB)
    {
        $this->marketMaker->setB($newB);
        $this->recordThat(new LiquidityParameterChanged($this->uuid, $newB));
        $this->recordThat(new PriceUpdated($this->uuid, $this->marketMaker->getCurrentPrices()));
    }

    public function resolve(string $winningOutcome)
    {
        $this->status = 'resolved';
        $this->recordThat(new MarketResolved($this->uuid, $winningOutcome));

        // Calcola i premi usando i prezzi finali del LMSR
        $finalPrices = $this->marketMaker->getCurrentPrices();
        foreach ($this->bets as $bet) {
            if ($bet['outcome'] === $winningOutcome) {
                $outcomeIndex = array_search($bet['outcome'], $this->outcomes);
                $prize = $bet['amount'] * (1 / $finalPrices[$outcomeIndex]);
                $this->recordThat(new UserBalanceUpdated($bet['userId'], $prize));
            }
        }
    }

    protected function applyMarketCreated(MarketCreated $event)
    {
        $this->uuid = $event->uuid;
        $this->outcomes = $event->outcomes;
    }

    protected function applyBetPlaced(BetPlaced $event)
    {
        $this->bets[] = [
            'userId' => $event->userId,
            'outcome' => $event->outcome,
            'amount' => $event->amount,
            'price' => $event->price
        ];
    }

    private function recordThat($event)
    {
        // Logica per registrare l'evento
    }
}
```

## Proiettori

1. **MarketSummaryProjector**: Aggiorna una vista di lettura con il riassunto di ogni mercato, inclusi il numero di scommesse e l'importo totale scommesso.
2. **UserBetHistoryProjector**: Registra la cronologia delle scommesse di ogni utente per report personalizzati.
3. **MarketOutcomeProjector**: Aggiorna i risultati finali dei mercati risolti.

**Esempio di Proiettore**:
```php
namespace Modules\Activity\Projectors;

class MarketSummaryProjector
{
    public function onMarketCreated(MarketCreated $event, string $uuid)
    {
        $summary = MarketSummary::findOrCreate($uuid);
        $summary->name = $event->name;
        $summary->description = $event->description;
        $summary->outcomes = $event->outcomes;
        $summary->expiry_date = $event->expiryDate;
        $summary->total_bets = 0;
        $summary->total_amount = 0;
        $summary->save();
    }

    public function onBetPlaced(BetPlaced $event, string $uuid)
    {
        $summary = MarketSummary::findOrCreate($uuid);
        $summary->increment('total_bets');
        $summary->total_amount += $event->amount;
        $summary->save();
    }

    public function onMarketResolved(MarketResolved $event, string $uuid)
    {
        $summary = MarketSummary::findOrCreate($uuid);
        $summary->winning_outcome = $event->winningOutcome;
        $summary->status = 'resolved';
        $summary->save();
    }
}
```

## Flusso Operativo

1. **Creazione del Mercato**: Un amministratore crea un mercato di previsione specificando i dettagli e i possibili risultati.
   - Evento generato: `MarketCreated`
2. **Piazzamento Scommesse**: Gli utenti piazzano scommesse sui risultati che ritengono più probabili.
   - Evento generato: `BetPlaced`
3. **Risoluzione del Mercato**: Una volta che l'evento reale si verifica, il mercato viene risolto e i premi vengono distribuiti.
   - Eventi generati: `MarketResolved`, `UserBalanceUpdated`
4. **Report e Analisi**: I proiettori aggiornano viste di lettura per mostrare lo stato attuale dei mercati, la cronologia delle scommesse degli utenti e i risultati finali.

## Benefici dell'Event Sourcing

- **Tracciabilità**: Ogni azione (creazione mercato, scommessa, risoluzione) è registrata come evento, fornendo un audit trail completo.
- **Flessibilità**: Nuove funzionalità, come analisi predittive o report avanzati, possono essere aggiunte rigiocando gli eventi su nuovi proiettori.
- **Coerenza**: La radice aggregate garantisce che le scommesse non siano piazzate su mercati chiusi o scaduti.

## Consigli per l'Implementazione

1. **Validazione**: Assicurarsi che le scommesse siano validate (es. saldo utente sufficiente) prima di registrare l'evento `BetPlaced`.
2. **Snapshotting**: Implementare snapshot per i mercati con molte scommesse per migliorare le performance.
3. **Versionamento**: Preparare un sistema di migrazione per eventi come `BetPlaced` in caso di cambiamenti nei dati richiesti.
4. **Testing**: Creare factory di test per eventi e testare ogni proiettore separatamente per garantire idempotenza.

## Conclusione

Implementare un <nome progetto>ion market nel modulo `Activity` utilizzando l'Event Sourcing permette di gestire in modo efficace la complessità di mercati e scommesse, garantendo tracciabilità e flessibilità per future espansioni. Seguendo i pattern descritti, è possibile creare un sistema robusto e scalabile per mercati di previsione.


<a id="integration-6285a45a2d"></a>

## Integrazione con Laravel e Event Sourcing

Fonte `use_cases/prediction_market/integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Integrazione con Laravel e Event Sourcing"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "integrazione con laravel e event sourcing activity"
~~~

</details>

# Integrazione con Laravel e Event Sourcing

## 1. Configurazione Iniziale

### 1.1 Installazione dei Pacchetti
```bash
composer require spatie/laravel-event-sourcing
composer require spatie/laravel-event-sourcing-projections
```

### 1.2 Pubblicazione delle Configurazioni
```bash
php artisan vendor:publish --provider="Spatie\EventSourcing\EventSourcingServiceProvider" --tag="event-sourcing-config"
php artisan vendor:publish --provider="Spatie\EventSourcing\ProjectionistServiceProvider" --tag="event-sourcing-projections-config"
```

## 2. Modellazione degli Eventi

### 2.1 Struttura Base degli Eventi
```php
namespace App\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class MarketCreated extends ShouldBeStored
{
    public function __construct(
        public string $marketUuid,
        public string $title,
        public string $description,
        public string $outcomeType,
        public array $outcomes,
        public string $resolvesAt,
        public int $creatorId
    ) {}
}
```

### 2.2 Esempio di Evento di Trading
```php
class TradeExecuted extends ShouldBeStored
{
    public function __construct(
        public string $tradeUuid,
        public string $marketUuid,
        public string $contractId,
        public int $userId,
        public string $type, // 'buy' or 'sell'
        public float $price,
        public int $quantity,
        public float $totalAmount
    ) {}
}
```

## 3. Aggregati

### 3.1 Market Aggregate
```php
namespace App\Aggregates;

use Spatie\EventSourcing\AggregateRoots\AggregateRoot;
use App\Events\MarketCreated;
use App\Events\MarketResolved;

class MarketAggregate extends AggregateRoot
{
    private bool $isResolved = false;
    private array $outcomes = [];
    private string $resolvedOutcome = '';

    public function createMarket(array $marketData)
    {
        $this->recordThat(new MarketCreated(
            marketUuid: $this->uuid(),
            title: $marketData['title'],
            description: $marketData['description'],
            outcomeType: $marketData['outcome_type'],
            outcomes: $marketData['outcomes'],
            resolvesAt: $marketData['resolves_at'],
            creatorId: auth()->id()
        ));

        return $this;
    }

    public function resolveMarket(string $outcome)
    {
        if ($this->isResolved) {
            throw new \Exception('Market already resolved');
        }

        $this->recordThat(new MarketResolved(
            marketUuid: $this->uuid(),
            outcome: $outcome,
            resolvedAt: now()
        ));

        return $this;
    }

    protected function applyMarketCreated(MarketCreated $event)
    {
        $this->outcomes = $event->outcomes;
    }

    protected function applyMarketResolved(MarketResolved $event)
    {
        $this->isResolved = true;
        $this->resolvedOutcome = $event->outcome;
    }
}
```

## 4. Proiettori

### 4.1 MarketProjector
```php
namespace App\Projectors;

use App\Events\MarketCreated;
use App\Events\MarketResolved;
use App\Models\Market;
use Spatie\EventSourcing\EventHandlers\Projectors\Projector;

class MarketProjector extends Projector
{
    public function onMarketCreated(MarketCreated $event)
    {
        Market::create([
            'uuid' => $event->marketUuid,
            'title' => $event->title,
            'description' => $event->description,
            'outcome_type' => $event->outcomeType,
            'outcomes' => $event->outcomes,
            'resolves_at' => $event->resolvesAt,
            'creator_id' => $event->creatorId,
            'is_resolved' => false,
        ]);
    }

    public function onMarketResolved(MarketResolved $event)
    {
        $market = Market::where('uuid', $event->marketUuid)->firstOrFail();
        $market->update([
            'is_resolved' => true,
            'resolved_outcome' => $event->outcome,
            'resolved_at' => $event->resolvedAt,
        ]);
    }
}
```

## 5. Comandi Artisan

### 5.1 Creazione di un Nuovo Mercato
```php
namespace App\Console\Commands;

use App\Aggregates\MarketAggregate;
use Illuminate\Console\Command;

class CreateMarket extends Command
{
    protected $signature = 'market:create';
    protected $description = 'Create a new <nome progetto>ion market';

    public function handle()
    {
        $data = [
            'title' => $this->ask('Market title'),
            'description' => $this->ask('Market description'),
            'outcome_type' => $this->choice('Outcome type', ['binary', 'categorical', 'scalar'], 0),
            'outcomes' => $this->getOutcomes(),
            'resolves_at' => $this->ask('Resolution date (Y-m-d H:i:s)'),
        ];

        $aggregate = MarketAggregate::retrieve($uuid = (string) \Illuminate\Support\Str::uuid())
            ->createMarket($data);

        $this->info("Market created with UUID: {$uuid}");
        return 0;
    }

    private function getOutcomes(): array
    {
        $outcomes = [];
        while (true) {
            $outcome = $this->ask('Add an outcome (leave empty to finish)');
            if (empty($outcome)) {
                break;
            }
            $outcomes[] = $outcome;
        }
        return $outcomes;
    }
}
```

## 6. Test

### 6.1 Test di Unità per MarketAggregate
```php
namespace Tests\Unit;

use App\Aggregates\MarketAggregate;
use App\Events\MarketCreated;
use App\Events\MarketResolved;
use Tests\TestCase;

class MarketAggregateTest extends TestCase
{
    private string $marketUuid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->marketUuid = (string) \Illuminate\Support\Str::uuid();
    }

    /** @test */
    public function it_creates_a_market()
    {
        $aggregate = MarketAggregate::retrieve($this->marketUuid);

        $aggregate->createMarket([
            'title' => 'Test Market',
            'description' => 'Test Description',
            'outcome_type' => 'binary',
            'outcomes' => ['Yes', 'No'],
            'resolves_at' => now()->addDays(7),
        ]);

        $this->assertCount(1, $aggregate->getRecordedEvents());
        $this->assertInstanceOf(MarketCreated::class, $aggregate->getRecordedEvents()[0]);
    }

    /** @test */
    public function it_resolves_a_market()
    {
        $aggregate = MarketAggregate::retrieve($this->marketUuid);

        $aggregate->createMarket([
            'title' => 'Test Market',
            'description' => 'Test Description',
            'outcome_type' => 'binary',
            'outcomes' => ['Yes', 'No'],
            'resolves_at' => now()->addDays(7),
        ]);

        $aggregate->resolveMarket('Yes');

        $events = $aggregate->getRecordedEvents();
        $this->assertCount(2, $events);
        $this->assertInstanceOf(MarketResolved::class, $events[1]);
        $this->assertEquals('Yes', $events[1]->outcome);
    }
}
```

## 7. API Endpoints

### 7.1 Creazione di un Mercato
```php
// routes/api.php

use App\Aggregates\MarketAggregate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

Route::middleware('auth:api')->group(function () {
    Route::post('/markets', function (Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'outcome_type' => 'required|in:binary,categorical,scalar',
            'outcomes' => 'required|array|min:1',
            'outcomes.*' => 'required|string|distinct',
            'resolves_at' => 'required|date|after:now',
        ]);

        $uuid = (string) Str::uuid();

        MarketAggregate::retrieve($uuid)
            ->createMarket(array_merge($validated, [
                'creator_id' => auth()->id(),
            ]));

        return response()->json([
            'message' => 'Market created successfully',
            'market_uuid' => $uuid,
        ], 201);
    });
});
```

## 8. Monitoraggio e Manutenzione

### 8.1 Comandi per il Monitoraggio
```bash

# Visualizza lo stato dei proiettori
php artisan event-sourcing:list-projectors

# Rigioca gli eventi per un proiettore specifico
php artisan event-sourcing:replay App\\Projectors\\MarketProjector

# Monitora gli eventi in tempo reale
php artisan event-sourcing:monitor
```

### 8.2 Pianificazione delle Attività
```php
// app/Console/Kernel.php

protected function schedule(Schedule $schedule)
{
    // Controlla e risolve i mercati scaduti ogni ora
    $schedule->command('markets:resolve-expired')
             ->hourly();

    // Esegui il backup degli eventi ogni giorno
    $schedule->command('event-sourcing:backup')
             ->dailyAt('02:00');
}
```

## 9. Considerazioni sulle Prestazioni

### 9.1 Snapshot
Per migliorare le prestazioni con un gran numero di eventi, implementa lo snapshot:

```php
// config/event-sourcing.php

'stored_event_model' => \App\Models\StoredEvent::class,

'snapshot_repository' => \Spatie\EventSourcing\Snapshots\EloquentSnapshotRepository::class,

'snapshot' => [
    'interval' => 500, // Crea uno snapshot ogni 500 eventi
],
```

### 9.2 Indicizzazione del Database
Assicurati di avere indici appropriati sulle tabelle degli eventi:

```php
// migration per la tabella degli eventi

Schema::create('stored_events', function (Blueprint $table) {
    $table->id();
    $table->uuid('aggregate_uuid')->nullable();
    $table->unsignedBigInteger('aggregate_version')->nullable();
    $table->string('event_class');
    $table->json('event_properties');
    $table->json('meta_data');
    $table->timestamp('created_at');
    $table->index('aggregate_uuid');
    $table->index('event_class');
    $table->index('created_at');
});
```

## 10. Sicurezza

### 10.1 Autorizzazioni
Implementa le policy di Laravel per gestire le autorizzazioni:

```php
// app/Policies/MarketPolicy.php

public function create(User $user)
{
    return $user->hasVerifiedEmail();
}

public function resolve(User $user, Market $market)
{
    return $user->id === $market->creator_id || $user->isAdmin();
}
```

### 10.2 Validazione degli Input
```php
// app/Http/Requests/ResolveMarketRequest.php

public function rules()
{
    return [
        'outcome' => [
            'required',
            'string',
            Rule::in($this->market->outcomes),
        ],
    ];
}
```

## Conclusione

Questa documentazione fornisce una solida base per implementare un <nome progetto>ion market utilizzando Laravel e l'event sourcing. Con questa architettura, il sistema è scalabile, mantenibile e in grado di gestire un elevato volume di transazioni in modo affidabile.


<a id="introduction-220b75e4f2"></a>

## Introduzione al  nome progetto ion Market

Fonte `use_cases/prediction_market/introduction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Introduzione al <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "introduzione al <nome progetto>ion market activity"
~~~

</details>

# Introduzione al <nome progetto>ion Market

Un **<nome progetto>ion Market** è un mercato in cui i partecipanti possono scommettere su eventi futuri, come risultati elettorali, eventi sportivi o trend di mercato. Questi mercati utilizzano la "saggezza della folla" per prevedere risultati con una precisione spesso superiore ai metodi tradizionali.

## Obiettivo

Nel contesto del modulo `Activity`, un <nome progetto>ion market può essere utilizzato per monitorare e prevedere eventi rilevanti per l'organizzazione, come l'adozione di nuove tecnologie sanitarie o l'esito di campagne di sensibilizzazione.

## Benefici

- **Previsioni Accurate**: Aggregando le opinioni di molti partecipanti, si ottengono previsioni più affidabili.
- **Engagement**: Coinvolge utenti interni ed esterni in attività predittive.
- **Dati per Decisioni**: Fornisce dati utili per la pianificazione strategica.

## Importanza dei <nome progetto>ion Markets

I <nome progetto>ion markets hanno dimostrato di essere strumenti potenti per anticipare eventi futuri con una precisione spesso superiore ai sondaggi tradizionali. Piattaforme come Polymarket hanno previsto con successo l'esito di elezioni e altri eventi significativi, grazie alla 'saggezza della folla'. Nel contesto sanitario, un <nome progetto>ion market potrebbe aiutare a prevedere l'adozione di nuove tecnologie mediche, l'efficacia di campagne di prevenzione o l'evoluzione di trend epidemiologici.

## Applicazioni nel Settore Sanitario

- **Previsioni Epidemiologiche**: Creare mercati per prevedere la diffusione di malattie o l'efficacia di misure di contenimento.
- **Innovazione Tecnologica**: Valutare l'impatto futuro di dispositivi medici o software gestionali, simile a come Metaculus si concentra su trend tecnologici.
- **Politiche Sanitarie**: Anticipare l'esito di riforme o regolamentazioni, come fa <nome progetto>It con eventi politici.

Adottare un approccio ispirato a piattaforme come Kalshi, che opera in un quadro regolamentato, può garantire legittimità e attrarre stakeholder istituzionali nel settore sanitario.

## Event Sourcing nel <nome progetto>ion Market

L'Event Sourcing è ideale per un <nome progetto>ion market poiché ogni scommessa, aggiornamento di probabilità e risultato finale può essere registrato come evento, garantendo tracciabilità e la possibilità di analizzare pattern storici.


<a id="introduzione-5035c6add9"></a>

## Introduzione al  nome progetto ion Market

Fonte `use_cases/prediction_market/introduzione.md`

# Introduzione al <nome progetto>ion Market

Un **<nome progetto>ion market** è una piattaforma dove gli utenti possono scommettere sull'esito di eventi futuri (politica, sport, economia, ecc.), aggregando la "saggezza della folla" per produrre previsioni statisticamente rilevanti. I <nome progetto>ion market moderni sono spesso decentralizzati (Web3), basati su blockchain e smart contract.

## Vantaggi
- Aggregazione della conoscenza collettiva
- Trasparenza e auditabilità
- Incentivi economici per la veridicità delle previsioni
- Applicazioni in politica, sport, economia, scienza

## Contesto
Questa documentazione descrive come progettare e realizzare un <nome progetto>ion market moderno, ispirato alle migliori piattaforme internazionali, utilizzando Laravel e i pattern di event sourcing.

## Novità: LMSR (Logarithmic Market Scoring Rule)
Il modulo integra ora la regola LMSR per garantire liquidità automatica e prezzi dinamici nei mercati predittivi. Per dettagli matematici e implementativi vedi il file `lmsr.md`.


<a id="lmsr-63a013e686"></a>

## LMSR – Logarithmic Market Scoring Rule nei  nome progetto ion Market

Fonte `use_cases/prediction_market/lmsr.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "LMSR – Logarithmic Market Scoring Rule nei <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "lmsr   logarithmic market scoring rule nei <nome progetto>ion market activity"
~~~

</details>

# LMSR – Logarithmic Market Scoring Rule nei <nome progetto>ion Market

## Cos'è LMSR?
LMSR (Logarithmic Market Scoring Rule) è un algoritmo di market making ideato da Robin Hanson per <nome progetto>ion market. Permette di fornire liquidità automatica e prezzi sempre aggiornati per ogni possibile esito, senza necessità di una controparte umana.

### Formula e Funzionamento
- **Funzione di costo**: `C(q) = b * ln(∑_i exp(q_i / b))`
  - `q_i`: quantità totale di azioni/outcome i acquistate
  - `b`: parametro di liquidità
- **Prezzo di ciascun outcome**: `p_i = exp(q_i / b) / ∑_j exp(q_j / b)`

### Proprietà e Vantaggi
- Prezzi dinamici e sempre disponibili
- Liquidità garantita anche con pochi utenti
- Perdita massima limitata per il market maker
- Incentiva la partecipazione e la scoperta del prezzo

## Integrazione LMSR nel modulo <nome progetto>ion Market

### Dove si inserisce LMSR
- **Calcolo quote**: sostituisce il calcolo statico delle quote con uno dinamico e reattivo.
- **Eventi coinvolti**: `BetPlaced`, `MarketCreated` aggiornano lo stato delle quantità `q_i`.
- **Proiezioni**: le proiezioni di mercato e quote devono usare la formula LMSR per mostrare prezzi aggiornati.

### Flusso Utente con LMSR
1. L'utente visualizza le quote attuali (calcolate LMSR)
2. Piazza una scommessa → aggiorna `q_i` dell’outcome scelto
3. Il sistema aggiorna i prezzi/quote in tempo reale

### Best Practice di Implementazione
- Incapsulare la logica LMSR in una classe dedicata (es: `LmsrQuoteCalculator`)
- Separare la logica di market making da quella di business (aggregate root)
- Fornire test unitari e documentazione d’uso
- Documentare il parametro `b` e le sue implicazioni

## Esempio pratico (PHP pseudocode)
```php
$lmsr = new LmsrQuoteCalculator(b: 100);
// Stato attuale del mercato: outcome A: 10, B: 5, C: 0
$quantities = ['A' => 10, 'B' => 5, 'C' => 0];
$prices = $lmsr->getPrices($quantities);
// $prices['A'], $prices['B'], $prices['C']
```

## Glossario Aggiornato
- **LMSR**: Algoritmo per market making che garantisce liquidità automatica e prezzi dinamici.
- **Parametro b**: Controlla la liquidità e la sensibilità dei prezzi.
- **Funzione di costo**: Formula matematica che determina il costo totale delle scommesse nel mercato.

---

> **Nota:** L’integrazione di LMSR rende il modulo <nome progetto>ion Market più robusto, liquido e trasparente, allineandolo alle migliori piattaforme internazionali. Per dettagli matematici e implementativi, consultare la sezione "Best Practice" e gli esempi pratici.


<a id="projectors-fbe1d555fa"></a>

## Proiettori per  nome progetto ion Market

Fonte `use_cases/prediction_market/projectors.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Proiettori per <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "proiettori per <nome progetto>ion market activity"
~~~

</details>

# Proiettori per <nome progetto>ion Market

I proiettori sono utilizzati per creare viste di lettura basate sugli eventi del <nome progetto>ion market. Queste viste possono essere utilizzate per report, dashboard o per fornire dati in tempo reale agli utenti.

## Proiettori Principali

1. **MarketSummaryProjector**
   - **Evento gestito**: `MarketCreated`, `MarketUpdated`, `MarketResolved`
   - **Descrizione**: Aggiorna una tabella di riepilogo dei mercati con informazioni come stato, probabilità correnti e risultato finale.
   - **Tabella di destinazione**: `market_summaries`

2. **UserBetProjector**
   - **Evento gestito**: `BetPlaced`
   - **Descrizione**: Registra tutte le scommesse degli utenti per permettere di visualizzare lo storico delle scommesse.
   - **Tabella di destinazione**: `user_bets`

3. **PayoutReportProjector**
   - **Evento gestito**: `PayoutDistributed`
   - **Descrizione**: Crea un report dei pagamenti distribuiti agli utenti vincitori.
   - **Tabella di destinazione**: `payout_reports`

## Esempio di Proiettore

**MarketSummaryProjector**:
```php
namespace Modules\Activity\Projectors\<nome progetto>ionMarket;

use Modules\Activity\Events\<nome progetto>ionMarket\MarketCreated;
use Modules\Activity\Events\<nome progetto>ionMarket\MarketUpdated;
use Modules\Activity\Events\<nome progetto>ionMarket\MarketResolved;
use Modules\Activity\Models\MarketSummary;

class MarketSummaryProjector
{
    public function onMarketCreated(MarketCreated $event, string $marketId)
    {
        $summary = MarketSummary::findOrCreate($marketId);
        $summary->title = $event->title;
        $summary->description = $event->description;
        $summary->end_date = $event->endDate;
        $summary->creator_id = $event->creatorId;
        $summary->status = 'open';
        $summary->save();
    }

    public function onMarketUpdated(MarketUpdated $event, string $marketId)
    {
        $summary = MarketSummary::findOrFail($marketId);
        $summary->probabilities = $event->newProbabilities;
        $summary->save();
    }

    public function onMarketResolved(MarketResolved $event, string $marketId)
    {
        $summary = MarketSummary::findOrFail($marketId);
        $summary->status = 'resolved';
        $summary->winning_option_id = $event->winningOptionId;
        $summary->save();
    }
}
```

## Considerazioni

- I proiettori devono essere idempotenti per evitare problemi in caso di rigiocata degli eventi.
- Le tabelle di proiezione devono essere ottimizzate per le query più comuni (es. indici su `marketId` e `userId`).


<a id="tips-0f34c416ea"></a>

## Consigli e Best Practice -  nome progetto ion Market

Fonte `use_cases/prediction_market/tips.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Consigli e Best Practice - <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "consigli e best practice - <nome progetto>ion market activity"
~~~

</details>

# Consigli e Best Practice - <nome progetto>ion Market

## Refactoring e Miglioramenti
- Separare sempre comandi (write) e query (read) secondo CQRS
- Usare aggregate per incapsulare la logica di dominio
- Gestire la validazione lato comando e lato evento
- Implementare proiezioni per query performanti
- Usare snapshot periodici per mercati molto attivi
- Integrare fallback su activitylog per audit trail

## Checklist di Implementazione
- [ ] Definire eventi e comandi principali
- [ ] Implementare aggregate Market, Bet, Outcome
- [ ] Gestire proiezioni e query
- [ ] Scrivere test per ogni evento/aggregate
- [ ] Documentare i flussi principali
- [ ] Prevedere rollback e replay

## Errori Comuni
- Non validare input lato comando
- Non gestire la concorrenza sugli aggregate
- Dimenticare il rollback in caso di errore


<a id="use-cases-1678b39747"></a>

## Casi d'Uso del  nome progetto ion Market

Fonte `use_cases/prediction_market/use-cases.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Casi d'Uso del <nome progetto>ion Market"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "casi d'uso del <nome progetto>ion market activity"
~~~

</details>

# Casi d'Uso del <nome progetto>ion Market

## 1. Previsioni Economiche

### 1.1 Previsioni sui Tassi di Interesse
- **Descrizione**: Permettere agli investitori di scommettere sulle variazioni dei tassi di interesse.
- **Flusso Utente**:
  1. Creazione di un mercato per un determinato tasso di interesse
  2. Gli utenti acquistano/vendono contratti basati sulle loro previsioni
  3. Alla scadenza, il mercato si risolve in base al tasso effettivo

### 1.2 Previsioni sul PIL
- **Descrizione**: Creare mercati per la crescita del PIL trimestrale o annuale.
- **Metriche Chiave**:
  - Accuratezza delle previsioni
  - Volume degli scambi
  - Numero di partecipanti

## 2. Mercati Politici

### 2.1 Risultati Elettorali
- **Descrizione**: Creare mercati per elezioni politiche e referendum.
- **Considerazioni**:
  - Verifica delle fonti per la risoluzione
  - Gestione di eventi imprevisti
  - Conformità normativa

### 2.2 Policy Making
- **Descrizione**: Utilizzare i <nome progetto>ion market per valutare l'impatto di nuove politiche.
- **Vantaggi**:
  - Crowdsourcing di conoscenze
  - Previsioni più accurate dei sondaggi tradizionali

## 3. Mercati Aziendali

### 3.1 Previsioni di Vendita
- **Descrizione**: Le aziende possono utilizzare i <nome progetto>ion market internamente per prevedere le vendite.
- **Implementazione**:
  - Accesso riservato ai dipendenti
  - Incentivi per previsioni accurate

### 3.2 Gestione del Rischio
- **Descrizione**: Copertura contro rischi specifici del settore.
- **Esempi**:
  - Fluttuazioni dei prezzi delle materie prime
  - Rischi valutari
  - Interruzioni della catena di approvvigionamento

## 4. Mercati Tecnologici

### 4.1 Previsioni sul Lancio di Prodotti
- **Descrizione**: Scommettere sulle date di lancio di nuovi prodotti tecnologici.
- **Metriche**:
  - Accuratezza delle previsioni
  - Volumi di scambio

### 4.2 Previsioni su Tecnologie Emergenti
- **Descrizione**: Valutare l'adozione di nuove tecnologie.
- **Esempi**:
  - Adozione di veicoli elettrici
  - Sviluppo dell'IA
  - Standard tecnologici emergenti

## 5. Implementazione Tecnica

### 5.1 Architettura del Sistema
```mermaid
graph TD
    A[Frontend] -->|API| B[Backend Laravel]
    B --> C[Database]
    B --> D[Servizio di Pagamento]
    B --> E[Servizio di Notifica]
    F[Servizio di Analisi] --> B
```

### 5.2 Modello dei Detti
```php
// Modello per un mercato di previsione
class Market extends Model
{
    protected $fillable = [
        'title',
        'description',
        'market_type',
        'outcome_type', // binary, scalar, categorical
        'resolved_at',
        'resolved_outcome',
        'min_price',
        'max_price',
        'creator_id',
        'is_resolved',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }
}
```

## 6. Considerazioni sulla Sicurezza

1. **Protezione dal Manipolazione**:
   - Limitare le dimensioni delle posizioni
   - Monitorare le attività sospette

2. **Conformità**:
   - Rispettare le normative sul gioco d'azzardo
   - Implementare verifiche KYC/AML

3. **Integrità dei Dati**:
   - Transazioni atomiche
   - Backup regolari
   - Tracciamento delle modifiche

## 7. Metriche di Successo

- **Partecipazione**:
  - Numero di utenti attivi
  - Frequenza delle operazioni
  - Volume degli scambi

- **Qualità**:
  - Accuratezza delle previsioni
  - Liquidità del mercato
  - Spread denaro/lettera

- **Performance**:
  - Tempo di risposta dell'API
  - Tempo di risoluzione dei mercati
  - Tasso di soddisfazione degli utenti


<a id="01-introduzione-582f98cee9"></a>

## Introduzione: Lo Shop Event Sourced Definitivo

Fonte `use_cases/shop/01-introduzione.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Introduzione: Lo Shop Event Sourced Definitivo"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "introduzione: lo shop event sourced definitivo activity"
status: superseded
superseded_by: introduzione.md
~~~

</details>

# Introduzione: Lo Shop Event Sourced Definitivo

## Visione e Filosofia

Costruire uno shop moderno non significa solo gestire prodotti e ordini, ma progettare un sistema che sia:
- **Auditabile**: ogni azione è tracciata, ogni stato è ricostruibile.
- **Estendibile**: ogni dominio (carrello, ordine, pagamento, inventario) è modulare e isolato.
- **Zen**: il codice è semplice, leggibile, ogni modulo fa una cosa sola e bene.
- **Politica della Trasparenza**: nessun dato viene perso, ogni cambiamento è un evento.
- **Religione della Separazione**: scrittura e lettura sono mondi separati (CQRS), la logica di business è nel dominio, la persistenza è un dettaglio.

## Perché Event Sourcing?
- **Storia completa**: puoi rispondere a "perché questo ordine è stato cancellato?".
- **Rollback e replay**: puoi correggere bug senza perdere dati.
- **Nuove proiezioni**: puoi aggiungere report, dashboard, viste senza cambiare la logica di business.

## Perché CQRS?
- **Performance**: letture ottimizzate, scritture atomiche.
- **Scalabilità**: puoi scalare lettura e scrittura separatamente.
- **Chiarezza**: ogni comando è un'intenzione esplicita, ogni query è una domanda chiara.

## Perché DDD?
- **Ubiquitous Language**: il codice parla il linguaggio del business.
- **Bounded Context**: ogni sottodominio (Order, Cart, Product, Payment) è autonomo.
- **Testabilità**: ogni regola è isolata e testabile.

## Obiettivo di questa documentazione
Questa guida non si limita a confrontare due progetti, ma spiega come **progettare da zero** uno shop event sourced, illustrando ogni scelta, pattern, tecnologia, con esempi e motivazioni profonde. Non solo codice, ma anche filosofia, zen, e "religione" architetturale.


<a id="03-flusso-utente-1b7c664edf"></a>

## Flusso Utente Shop Event Sourced

Fonte `use_cases/shop/03-flusso-utente.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Flusso Utente Shop Event Sourced"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "flusso utente shop event sourced activity"
status: superseded
superseded_by: flusso-utente.md
~~~

</details>

# Flusso Utente Shop Event Sourced

## 1. Navigazione e Scoperta Prodotti
- L'utente esplora il catalogo (proiezione ottimizzata per la lettura).
- **Motivazione**: separazione tra dati di dominio e viste di lettura per performance.

## 2. Aggiunta al Carrello
- Comando: `AddProductToCart`
- Evento: `ProductAddedToCart`
- **Motivazione**: ogni azione è tracciata, il carrello è uno stream di eventi.
- **Esempio**:
```php
$cartAggregate->addProduct($productId, $qty);
```

## 3. Checkout
- Comando: `CheckoutCart`
- Evento: `OrderCreated`
- **Motivazione**: la creazione ordine è atomica, il carrello viene "consumato" e nasce un ordine.

## 4. Pagamento
- Comando: `PayOrder`
- Evento: `OrderPaid`
- **Motivazione**: separazione tra creazione ordine e pagamento, per gestire pagamenti asincroni o falliti.

## 5. Gestione Stato Ordine
- Eventi: `OrderCompleted`, `OrderCancelled`
- **Motivazione**: ogni stato è esplicito, ogni transizione è tracciata.

## 6. Notifiche e Reactors
- Reactor: invio email, aggiornamento inventario, notifiche push.
- **Motivazione**: separazione tra dominio e effetti collaterali.

## 7. Consultazione Storico
- Query: `GetOrderHistory`
- **Motivazione**: proiezioni ottimizzate per la UX, ricostruite dagli eventi.

## 8. Esempio di Flusso Completo
1. L'utente aggiunge 2 prodotti al carrello (2 eventi `ProductAddedToCart`)
2. Effettua il checkout (`OrderCreated`)
3. Paga l'ordine (`OrderPaid`)
4. L'ordine viene completato (`OrderCompleted`)
5. Riceve email di conferma (reactor)

## Alternative
- In un CRUD tradizionale, molte di queste azioni sarebbero update diretti su tabelle, senza storia né audit.
- Con event sourcing, ogni passaggio è tracciato e ricostruibile.


<a id="05-analisi-laravel-shop-main-7361186e26"></a>

## Analisi Approfondita: laravel-shop-main

Fonte `use_cases/shop/05-analisi-laravel-shop-main.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Analisi Approfondita: laravel-shop-main"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "analisi approfondita: laravel-shop-main activity"
status: superseded
superseded_by: analisi-laravel-shop-main.md
~~~

</details>

# Analisi Approfondita: laravel-shop-main

## 1. Struttura delle Cartelle e Naming
- `app/Domain/Order/`: dominio ordine, separato dal resto dell'applicazione.
- Sottocartelle: `Events`, `Projectors`, `Actions`, `DTO`, `State`, `Exceptions`.
- **Motivazione**: DDD, separazione dei bounded context, modularità.
- **Approccio minimalista** (come in cnastasi/event-sourcing-with-laravel): anche una struttura più semplice, con pochi context e comandi console, può essere efficace per demo e PoC.

## 2. Event Sourcing
- Ogni cambiamento di stato è un evento (`OrderCreated`, `OrderCompleted`, `OrderCancelled`).
- Gli eventi sono classi dedicate, immutabili, serializzabili.
- **Esempio**:
```php
class OrderCreated extends ShouldBeStored { ... }
```
- **Motivazione**: audit, rollback, debugging, proiezioni flessibili.

## 3. Aggregate Root
- `OrderAggregateRoot` incapsula la logica di business.
- Metodi: `create`, `complete`, `cancel`.
- **Motivazione**: single source of truth per le regole di dominio.

## 4. Projectors
- `OrderProjector` aggiorna le proiezioni (tabelle di lettura) in risposta agli eventi.
- **Motivazione**: performance, UX, reporting.
- **Esempio**:
```php
class ProductProjector extends Projector {
    public function onProductPurchased(ProductPurchased $event) {
        // aggiorna la quantità disponibile
    }
}
```

## 5. CQRS
- Comandi separati dalle query.
- **Motivazione**: chiarezza, performance, testabilità.

## 6. DTO e State
- Oggetti dedicati per passare dati e rappresentare lo stato.
- **Motivazione**: type safety, chiarezza, refactoring sicuro.

## 7. Eccezioni di Dominio
- Ogni violazione di regola lancia un'eccezione specifica.
- **Motivazione**: robustezza, chiarezza.

## 8. Testabilità
- Ogni aggregate, evento, proiezione è testabile in isolamento.
- Test end-to-end tramite replay degli eventi.

## 9. Filosofia e Zen
- "Ogni cambiamento è una storia".
- "Il dominio non conosce la persistenza".
- "Fai una cosa sola e falla bene".
- "Sii pragmatico: la semplicità vince nelle demo e nei PoC".

## 10. Console Commands come entrypoint
- I comandi console sono spesso il modo più semplice e pragmatico per interagire con il dominio in demo, PoC o sistemi semplici.
- Esempi: `product:list`, `product:purchase`, `product:register`, `product:replenish`.
- **Motivazione**: semplicità, testabilità, automazione.

## 11. Pattern Context (Phoenix Context)
- Separare la logica di dominio in "contesti" (es. ProductContext, OrderContext) per isolare responsabilità e facilitare la manutenzione.
- Ogni context gestisce la propria logica, eventi, proiezioni e reactors.
- **Esempio**: `ProductContext` gestisce registrazione, acquisto, replenishment prodotti.

## 12. Reactor
- Gestiscono effetti collaterali (es. invio email, notifiche, automazioni).
- **Esempio**:
```php
class SecondCompletedOrderReactor implements Reactor {
    public function onOrderCompleted(OrderCompleted $event) {
        // invia email di congratulazioni se è il secondo ordine completato
    }
}
```

## 13. Come ricreare da zero
1. Definisci i context principali (Product, Order, ecc.).
2. Crea le cartelle per ogni context.
3. Definisci gli eventi come classi immutabili.
4. Implementa l'aggregate root con la logica di business.
5. Crea i projectors per aggiornare le proiezioni.
6. Usa DTO per passare dati tra livelli.
7. Gestisci le eccezioni di dominio.
8. Scrivi test per ogni componente.
9. Implementa comandi console per tutte le operazioni principali.

## 14. Alternative
- CRUD tradizionale: più semplice, meno auditabile.
- Event sourcing: più complesso, ma audit, rollback, proiezioni flessibili.
- Approccio minimalista: per demo o PoC, una struttura semplice con pochi comandi console e proiezioni può essere sufficiente.


<a id="05-analysis-laravel-shop-main-64c0e3568a"></a>

## 05 analysis laravel shop main

Fonte `use_cases/shop/05-analysis-laravel-shop-main.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: 05-analysis-laravel-shop-main
canonical: ../../../../../Themes/docs/shared-components/05-analisi-laravel-shop-main.md
title: "05 analysis laravel shop main"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "05 analysis laravel shop main activity"
status: superseded
superseded_by: analysis-laravel-shop-main.md
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/05-analisi-laravel-shop-main.md


<a id="06-analisi-laravel-shop-command-bus-8c42484ecf"></a>

## Analisi Approfondita: laravel-shop-command-bus

Fonte `use_cases/shop/06-analisi-laravel-shop-command-bus.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Analisi Approfondita: laravel-shop-command-bus"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "analisi approfondita: laravel-shop-command-bus activity"
status: superseded
superseded_by: analisi-laravel-shop-command-bus.md
~~~

</details>

# Analisi Approfondita: laravel-shop-command-bus

## 1. Struttura delle Cartelle e Naming
- `src/Order/`: dominio ordine, separato dal resto della libreria.
- Sottocartelle: `Events`, `Projectors`, `Actions`, `DTO`, `State`, `Exceptions`.
- **Motivazione**: DDD, modularità, riusabilità come package.

## 2. Event Sourcing
- Ogni cambiamento di stato è un evento (`OrderCreated`, `OrderCompleted`, `OrderCanceled`).
- Gli eventi sono classi dedicate, immutabili, serializzabili.
- **Esempio**:
```php
class OrderCreated extends ShouldBeStored { ... }
```
- **Motivazione**: audit, rollback, debugging, proiezioni flessibili.

## 3. Aggregate Root
- `OrderAggregateRoot` incapsula la logica di business.
- Metodi: `create`, `complete`, `cancel`.
- **Motivazione**: single source of truth per le regole di dominio.

## 4. Projectors
- `OrderProjector` aggiorna le proiezioni (tabelle di lettura) in risposta agli eventi.
- **Motivazione**: performance, UX, reporting.

## 5. Command Bus
- Tutte le azioni che mutano lo stato passano attraverso un command bus.
- **Motivazione**: disaccoppiamento tra chi invia il comando e chi lo gestisce, testabilità, logging, middleware.
- **Esempio**:
```php
$commandBus->dispatch(new CreateOrderCommand($cartId));
```

## 6. DTO e State
- Oggetti dedicati per passare dati e rappresentare lo stato.
- **Motivazione**: type safety, chiarezza, refactoring sicuro.

## 7. Eccezioni di Dominio
- Ogni violazione di regola lancia un'eccezione specifica.
- **Motivazione**: robustezza, chiarezza.

## 8. Testabilità
- Ogni aggregate, evento, proiezione è testabile in isolamento.
- Test end-to-end tramite replay degli eventi.
- Command bus testabile con mock e middleware.

## 9. Filosofia e Zen
- "Ogni comando è un'intenzione esplicita".
- "Il dominio non conosce la persistenza né il trasporto".
- "Fai una cosa sola e falla bene".

## 10. Come ricreare da zero
1. Definisci i bounded context (Order, Cart, Product, ecc.).
2. Crea le cartelle per ogni dominio.
3. Definisci gli eventi come classi immutabili.
4. Implementa l'aggregate root con la logica di business.
5. Crea i projectors per aggiornare le proiezioni.
6. Usa DTO per passare dati tra livelli.
7. Gestisci le eccezioni di dominio.
8. Implementa un command bus per gestire i comandi.
9. Scrivi test per ogni componente.

## 11. Alternative
- CRUD tradizionale: più semplice, meno auditabile.
- Event sourcing: più complesso, ma audit, rollback, proiezioni flessibili.
- Command bus: aggiunge disaccoppiamento e testabilità, ma aumenta la complessità.


<a id="06-analysis-laravel-shop-command-bus-2ffdd1ea1d"></a>

## 06 analysis laravel shop command bus

Fonte `use_cases/shop/06-analysis-laravel-shop-command-bus.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: 06-analysis-laravel-shop-command-bus
canonical: ../../../../../Themes/docs/shared-components/06-analisi-laravel-shop-command-bus.md
title: "06 analysis laravel shop command bus"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "06 analysis laravel shop command bus activity"
status: superseded
superseded_by: analysis-laravel-shop-command-bus.md
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/06-analisi-laravel-shop-command-bus.md


<a id="07-confronto-approcci-5caf781b44"></a>

## Confronto Approfondito: laravel-shop-main vs laravel-shop-command-bus

Fonte `use_cases/shop/07-confronto-approcci.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Confronto Approfondito: laravel-shop-main vs laravel-shop-command-bus"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "confronto approfondito: laravel-shop-main vs laravel-shop-command-bus activity"
status: superseded
superseded_by: confronto-approcci.md
~~~

</details>

# Confronto Approfondito: laravel-shop-main vs laravel-shop-command-bus

## 1. Architettura
- **laravel-shop-main**: struttura classica DDD, event sourcing puro, projectors, aggregate root, CQRS.
- **laravel-shop-command-bus**: aggiunge un command bus per disaccoppiare la gestione dei comandi, pensato come package riusabile.

## 2. Filosofia
- **laravel-shop-main**: semplicità, chiarezza, focus sul dominio.
- **laravel-shop-command-bus**: disaccoppiamento, estendibilità, middleware, logging avanzato.

## 3. Pattern e Tecnologie
- Entrambi usano event sourcing, aggregate, projectors, DTO, state, eccezioni di dominio.
- Solo command-bus usa un bus esplicito per i comandi.

## 4. Pro e Contro
### laravel-shop-main
- **Pro**: più semplice, meno boilerplate, più diretto.
- **Contro**: meno flessibile per logging, middleware, cross-cutting concerns.

### laravel-shop-command-bus
- **Pro**: disaccoppiamento, testabilità, logging, middleware, adatto a sistemi complessi o come package.
- **Contro**: più complesso, più codice, curva di apprendimento maggiore.

## 5. Quando scegliere uno o l'altro?
- **Progetto semplice, team piccolo, focus su dominio**: laravel-shop-main.
- **Progetto enterprise, necessità di logging, auditing, middleware, package riusabile**: laravel-shop-command-bus.

## 6. Esempi di Scelte
- Se vuoi aggiungere logging su tutti i comandi senza toccare la logica: command bus.
- Se vuoi un sistema minimale e leggibile: main.

## 7. Alternative
- CRUD tradizionale: solo per casi senza audit o rollback.
- Event sourcing + CQRS: per audit, rollback, proiezioni avanzate.
- Command bus: per disaccoppiamento e cross-cutting concerns.


<a id="08-api-7a9c95aaa7"></a>

## Linee Guida API per uno Shop Event Sourced

Fonte `use_cases/shop/08-api.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Linee Guida API per uno Shop Event Sourced"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "linee guida api per uno shop event sourced activity"
status: superseded
superseded_by: api.md
~~~

</details>

# Linee Guida API per uno Shop Event Sourced

## 1. Endpoints Principali
- `GET /products`: elenco prodotti (proiezione ottimizzata)
- `POST /cart/add`: aggiunta prodotto al carrello (comando)
- `POST /cart/checkout`: checkout carrello (comando)
- `POST /order/pay`: pagamento ordine (comando)
- `GET /orders/{id}`: dettaglio ordine (proiezione)
- `GET /orders/history`: storico ordini (proiezione)

## 2. Payload e DTO
- Usare DTO per validare e tipizzare i payload.
- **Esempio**:
```json
{
  "product_id": "abc123",
  "quantity": 2
}
```

## 3. Sicurezza
- Autenticazione JWT o OAuth2.
- Rate limiting su endpoint di scrittura.
- Logging e audit trail su tutti i comandi.

## 4. Versionamento
- Versionare le API (`/api/v1/`), soprattutto se cambiano le proiezioni.

## 5. Best Practice
- Separare endpoint di comando (POST) da quelli di query (GET).
- Non esporre direttamente gli eventi, ma solo le proiezioni.
- Usare webhook o websocket per notifiche in tempo reale (es. stato ordine).

## 6. Integrazione con Event Sourcing
- Gli endpoint di comando generano eventi tramite aggregate root.
- Le risposte delle query leggono dalle proiezioni aggiornate dai projectors.

## 7. Differenze con CRUD
- In CRUD: ogni endpoint aggiorna direttamente il database.
- In event sourced: ogni comando genera un evento, lo stato è ricostruito dagli eventi.
- **Motivazione**: audit, rollback, proiezioni flessibili, performance sulle letture.


<a id="11-console-commands-64d51269b5"></a>

## Console Commands per Shop Event Sourced

Fonte `use_cases/shop/11-console-commands.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Console Commands per Shop Event Sourced"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "console commands per shop event sourced activity"
~~~

</details>

# Console Commands per Shop Event Sourced

## Introduzione
I console commands permettono di gestire operazioni batch, manutenzione, import/export, simulazioni e automazioni nello shop event sourced.

## Struttura Consigliata
- Tutti i comandi vanno in `app/Console/Commands` del modulo Shop.
- Naming: usare nomi descrittivi, es: `shop:close-expired-orders`, `shop:import-products`, `shop:simulate-orders`.
- Ogni comando deve:
  - Usare dependency injection per servizi e repository
  - Gestire errori e logging
  - Restituire output chiaro e codici di exit

## Esempio di Comando
```php
namespace Modules\Shop\Console\Commands;

use Illuminate\Console\Command;
use Modules\Shop\Services\OrderService;

class CloseExpiredOrders extends Command
{
    protected $signature = 'shop:close-expired-orders';
    protected $description = 'Chiude tutti gli ordini scaduti e aggiorna lo stato';

    public function __construct(private OrderService $orderService) {
        parent::__construct();
    }

    public function handle(): int
    {
        $count = $this->orderService->closeExpiredOrders();
        $this->info("Ordini chiusi: $count");
        return self::SUCCESS;
    }
}
```

## Best Practice
- Usare signature descrittive (`shop:close-expired-orders`)
- Gestire eccezioni e loggare errori
- Scrivere test per ogni comando (feature test)
- Documentare ogni comando in README del modulo

## Errori da evitare
- Logica di business nei comandi (deve stare nei servizi)
- Output non chiaro o non standard
- Mancanza di test

## Collegamenti correlati
- [Architettura shop](./02_architettura.md)
- [Best practice shop](./04_best_practice.md)
- [Testing shop](domain-26.md#09-test-b1fccf371b)
- [API shop](domain-14.md#08-api-7a9c95aaa7)
- [Glossario shop](domain-10.md#10-glossario-0fb5e0bfe9)


<a id="readme-3e3fefbc52"></a>

## Use Case Shop – Event Sourcing e Console Commands

Fonte `use_cases/shop/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Use Case Shop – Event Sourcing e Console Commands"
type: index
status: draft
updated: 2026-10-23
tags: [docs, activity, use_cases]
qmd: "use case shop   event sourcing e console commands activity"
~~~

</details>

# Use Case Shop – Event Sourcing e Console Commands

[![Module](https://img.shields.io/badge/Module-Use Case Shop – Event Sourcing e Console Commands-8B0000.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-13-red?style=for-the-badge)](https://laravel.com/)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-ffab00?style=for-the-badge)](https://filamentphp.com/)](https://filamentphp.com/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://php.net/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue?style=for-the-badge)](https://www.php-fig.org/psr/psr-12/)](https://www.php-fig.org/psr/psr-12/)
[![Architecture](https://img.shields.io/badge/Architecture-Modular-purple?style=for-the-badge)](https://martinfowler.com/articles/paradigm-shifts.html)]()
]()

> **Core module for the FixCity Platform.**

## Perché esiste

Core module for the FixCity Platform.

## Superpoteri

- Modular component with XotBase patterns
- Professional-grade implementation
- Integrated with FixCity Platform

## Documentazione

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](domain-13.md#readme-en-38825943c4) |
| 📚 Wiki tecnica | [./docs/wiki/](../..) |

---

**Modulo** `Activity` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


<a id="analisi-laravel-shop-command-bus-3a6cda2b0d"></a>

## Analisi Approfondita: laravel-shop-command-bus

Fonte `use_cases/shop/analisi-laravel-shop-command-bus.md`

# Analisi Approfondita: laravel-shop-command-bus

## 1. Struttura delle Cartelle e Naming
- `src/Order/`: dominio ordine, separato dal resto della libreria.
- Sottocartelle: `Events`, `Projectors`, `Actions`, `DTO`, `State`, `Exceptions`.
- **Motivazione**: DDD, modularità, riusabilità come package.

## 2. Event Sourcing
- Ogni cambiamento di stato è un evento (`OrderCreated`, `OrderCompleted`, `OrderCanceled`).
- Gli eventi sono classi dedicate, immutabili, serializzabili.
- **Esempio**:
```php
class OrderCreated extends ShouldBeStored { ... }
```
- **Motivazione**: audit, rollback, debugging, proiezioni flessibili.

## 3. Aggregate Root
- `OrderAggregateRoot` incapsula la logica di business.
- Metodi: `create`, `complete`, `cancel`.
- **Motivazione**: single source of truth per le regole di dominio.

## 4. Projectors
- `OrderProjector` aggiorna le proiezioni (tabelle di lettura) in risposta agli eventi.
- **Motivazione**: performance, UX, reporting.

## 5. Command Bus
- Tutte le azioni che mutano lo stato passano attraverso un command bus.
- **Motivazione**: disaccoppiamento tra chi invia il comando e chi lo gestisce, testabilità, logging, middleware.
- **Esempio**:
```php
$commandBus->dispatch(new CreateOrderCommand($cartId));
```

## 6. DTO e State
- Oggetti dedicati per passare dati e rappresentare lo stato.
- **Motivazione**: type safety, chiarezza, refactoring sicuro.

## 7. Eccezioni di Dominio
- Ogni violazione di regola lancia un'eccezione specifica.
- **Motivazione**: robustezza, chiarezza.

## 8. Testabilità
- Ogni aggregate, evento, proiezione è testabile in isolamento.
- Test end-to-end tramite replay degli eventi.
- Command bus testabile con mock e middleware.

## 9. Filosofia e Zen
- "Ogni comando è un'intenzione esplicita".
- "Il dominio non conosce la persistenza né il trasporto".
- "Fai una cosa sola e falla bene".

## 10. Come ricreare da zero
1. Definisci i bounded context (Order, Cart, Product, ecc.).
2. Crea le cartelle per ogni dominio.
3. Definisci gli eventi come classi immutabili.
4. Implementa l'aggregate root con la logica di business.
5. Crea i projectors per aggiornare le proiezioni.
6. Usa DTO per passare dati tra livelli.
7. Gestisci le eccezioni di dominio.
8. Implementa un command bus per gestire i comandi.
9. Scrivi test per ogni componente.

## 11. Alternative
- CRUD tradizionale: più semplice, meno auditabile.
- Event sourcing: più complesso, ma audit, rollback, proiezioni flessibili.
- Command bus: aggiunge disaccoppiamento e testabilità, ma aumenta la complessità.


<a id="analisi-laravel-shop-main-bebc293837"></a>

## Analisi Approfondita: laravel-shop-main

Fonte `use_cases/shop/analisi-laravel-shop-main.md`

# Analisi Approfondita: laravel-shop-main

## 1. Struttura delle Cartelle e Naming
- `app/Domain/Order/`: dominio ordine, separato dal resto dell'applicazione.
- Sottocartelle: `Events`, `Projectors`, `Actions`, `DTO`, `State`, `Exceptions`.
- **Motivazione**: DDD, separazione dei bounded context, modularità.
- **Approccio minimalista** (come in cnastasi/event-sourcing-with-laravel): anche una struttura più semplice, con pochi context e comandi console, può essere efficace per demo e PoC.

## 2. Event Sourcing
- Ogni cambiamento di stato è un evento (`OrderCreated`, `OrderCompleted`, `OrderCancelled`).
- Gli eventi sono classi dedicate, immutabili, serializzabili.
- **Esempio**:
```php
class OrderCreated extends ShouldBeStored { ... }
```
- **Motivazione**: audit, rollback, debugging, proiezioni flessibili.

## 3. Aggregate Root
- `OrderAggregateRoot` incapsula la logica di business.
- Metodi: `create`, `complete`, `cancel`.
- **Motivazione**: single source of truth per le regole di dominio.

## 4. Projectors
- `OrderProjector` aggiorna le proiezioni (tabelle di lettura) in risposta agli eventi.
- **Motivazione**: performance, UX, reporting.
- **Esempio**:
```php
class ProductProjector extends Projector {
    public function onProductPurchased(ProductPurchased $event) {
        // aggiorna la quantità disponibile
    }
}
```

## 5. CQRS
- Comandi separati dalle query.
- **Motivazione**: chiarezza, performance, testabilità.

## 6. DTO e State
- Oggetti dedicati per passare dati e rappresentare lo stato.
- **Motivazione**: type safety, chiarezza, refactoring sicuro.

## 7. Eccezioni di Dominio
- Ogni violazione di regola lancia un'eccezione specifica.
- **Motivazione**: robustezza, chiarezza.

## 8. Testabilità
- Ogni aggregate, evento, proiezione è testabile in isolamento.
- Test end-to-end tramite replay degli eventi.

## 9. Filosofia e Zen
- "Ogni cambiamento è una storia".
- "Il dominio non conosce la persistenza".
- "Fai una cosa sola e falla bene".
- "Sii pragmatico: la semplicità vince nelle demo e nei PoC".

## 10. Console Commands come entrypoint
- I comandi console sono spesso il modo più semplice e pragmatico per interagire con il dominio in demo, PoC o sistemi semplici.
- Esempi: `product:list`, `product:purchase`, `product:register`, `product:replenish`.
- **Motivazione**: semplicità, testabilità, automazione.

## 11. Pattern Context (Phoenix Context)
- Separare la logica di dominio in "contesti" (es. ProductContext, OrderContext) per isolare responsabilità e facilitare la manutenzione.
- Ogni context gestisce la propria logica, eventi, proiezioni e reactors.
- **Esempio**: `ProductContext` gestisce registrazione, acquisto, replenishment prodotti.

## 12. Reactor
- Gestiscono effetti collaterali (es. invio email, notifiche, automazioni).
- **Esempio**:
```php
class SecondCompletedOrderReactor implements Reactor {
    public function onOrderCompleted(OrderCompleted $event) {
        // invia email di congratulazioni se è il secondo ordine completato
    }
}
```

## 13. Come ricreare da zero
1. Definisci i context principali (Product, Order, ecc.).
2. Crea le cartelle per ogni context.
3. Definisci gli eventi come classi immutabili.
4. Implementa l'aggregate root con la logica di business.
5. Crea i projectors per aggiornare le proiezioni.
6. Usa DTO per passare dati tra livelli.
7. Gestisci le eccezioni di dominio.
8. Scrivi test per ogni componente.
9. Implementa comandi console per tutte le operazioni principali.

## 14. Alternative
- CRUD tradizionale: più semplice, meno auditabile.
- Event sourcing: più complesso, ma audit, rollback, proiezioni flessibili.
- Approccio minimalista: per demo o PoC, una struttura semplice con pochi comandi console e proiezioni può essere sufficiente.


<a id="analysis-laravel-shop-command-bus-e4989790ce"></a>

## analysis laravel shop command bus

Fonte `use_cases/shop/analysis-laravel-shop-command-bus.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: 06-analysis-laravel-shop-command-bus
canonical: ../../../../../Themes/docs/shared-components/06-analisi-laravel-shop-command-bus.md
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/06-analisi-laravel-shop-command-bus.md


<a id="analysis-laravel-shop-main-d15d8c7d42"></a>

## analysis laravel shop main

Fonte `use_cases/shop/analysis-laravel-shop-main.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: 05-analysis-laravel-shop-main
canonical: ../../../../../Themes/docs/shared-components/05-analisi-laravel-shop-main.md
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/05-analisi-laravel-shop-main.md


<a id="api-45d549406f"></a>

## Linee Guida API per uno Shop Event Sourced

Fonte `use_cases/shop/api.md`

# Linee Guida API per uno Shop Event Sourced

## 1. Endpoints Principali
- `GET /products`: elenco prodotti (proiezione ottimizzata)
- `POST /cart/add`: aggiunta prodotto al carrello (comando)
- `POST /cart/checkout`: checkout carrello (comando)
- `POST /order/pay`: pagamento ordine (comando)
- `GET /orders/{id}`: dettaglio ordine (proiezione)
- `GET /orders/history`: storico ordini (proiezione)

## 2. Payload e DTO
- Usare DTO per validare e tipizzare i payload.
- **Esempio**:
```json
{
  "product_id": "abc123",
  "quantity": 2
}
```

## 3. Sicurezza
- Autenticazione JWT o OAuth2.
- Rate limiting su endpoint di scrittura.
- Logging e audit trail su tutti i comandi.

## 4. Versionamento
- Versionare le API (`/api/v1/`), soprattutto se cambiano le proiezioni.

## 5. Best Practice
- Separare endpoint di comando (POST) da quelli di query (GET).
- Non esporre direttamente gli eventi, ma solo le proiezioni.
- Usare webhook o websocket per notifiche in tempo reale (es. stato ordine).

## 6. Integrazione con Event Sourcing
- Gli endpoint di comando generano eventi tramite aggregate root.
- Le risposte delle query leggono dalle proiezioni aggiornate dai projectors.

## 7. Differenze con CRUD
- In CRUD: ogni endpoint aggiorna direttamente il database.
- In event sourced: ogni comando genera un evento, lo stato è ricostruito dagli eventi.
- **Motivazione**: audit, rollback, proiezioni flessibili, performance sulle letture.


<a id="console-commands-9812302c9d"></a>

## console commands

Fonte `use_cases/shop/archive/console-commands.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: console_commands
canonical: ../../../../../../Themes/docs/shared-components/.gitkeep-Modules
~~~

</details>

See canonical documentation: ../../../../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="build-from-scratch-d3a466ce1d"></a>

## Creazione di un Carrello della Spesa da Zero con Event Sourcing

Fonte `use_cases/shop/build-from-scratch.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Creazione di un Carrello della Spesa da Zero con Event Sourcing"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "creazione di un carrello della spesa da zero con event sourcing activity"
~~~

</details>

# Creazione di un Carrello della Spesa da Zero con Event Sourcing

## Introduzione

Questo documento fornisce una guida dettagliata per creare da zero un carrello della spesa basato su Event Sourcing in Laravel, ispirandosi ai principi e alle scelte dei progetti di Spatie `laravel-shop-main` e `laravel-shop-command-bus`. Spiegheremo ogni scelta tecnologica, filosofica e architetturale, con esempi pratici, come se questi progetti non esistessero. L'obiettivo è costruire un sistema tracciabile, scalabile e adatto al modulo `Activity`.

## Filosofia e Motivazioni

### Perché Event Sourcing?

L'Event Sourcing è una filosofia di design che considera gli eventi come la fonte primaria di verità, piuttosto che lo stato corrente. Le motivazioni per adottarlo sono:
- **Tracciabilità**: Ogni modifica (aggiunta di un articolo, checkout) è un evento salvato, permettendo un audit trail completo. Questo è cruciale per applicazioni finanziarie o sanitarie dove la storia è importante.
- **Flessibilità**: Gli eventi consentono di ricostruire lo stato in modi diversi per diverse viste o report.
- **Immutabilità**: Gli eventi non possono essere modificati, garantendo integrità dei dati.

Questa scelta riflette uno 'zen' del software: accettare il flusso di cambiamenti come la realtà ultima, piuttosto che uno stato statico. È una 'religione' di trasparenza e responsabilità.

### Separazione delle Responsabilità (CQRS)

Adottiamo il pattern Command Query Responsibility Segregation (CQRS) per separare la logica di scrittura (comandi che generano eventi) dalla logica di lettura (query che leggono lo stato). Questo migliora scalabilità e manutenzione, incarnando una politica di chiarezza architetturale.

## Scelte Tecnologiche

### Laravel come Framework

Scelgo Laravel per la sua semplicità, la vasta comunità e l'ecosistema di pacchetti. Useremo Laravel 8.x o superiore per sfruttare funzionalità moderne come il routing API e le migrazioni migliorate.
- **Motivazione**: Familiarità per molti sviluppatori, supporto per autenticazione e database out-of-the-box.
- **Alternativa**: Symfony potrebbe essere un'opzione, ma Laravel offre una curva di apprendimento più dolce.

### PHP 8.0+

Utilizziamo PHP 8.0 o superiore per sfruttare constructor property promotion, union types e performance migliorate.
- **Motivazione**: Modernità e type safety per ridurre errori.

### Pacchetti di Supporto

- **Spatie Laravel Event Sourcing**: Anche se stiamo creando da zero, useremo questo pacchetto per gestire eventi e aggregate, poiché reinventare questa logica sarebbe inefficiente.
- **Spatie Laravel Model States**: Per gestire stati in modo tipizzato (es. carrello 'attivo' o 'completato').

Questa scelta riflette una politica di riutilizzo di strumenti collaudati, evitando di 'reinventare la ruota'.

## Architettura del Sistema

### Struttura del Progetto

Creeremo due varianti ispirate ai progetti di Spatie:
1. **Shop Example App**: Un'applicazione completa per apprendimento e prototipazione.
2. **Shop Package**: Un pacchetto modulare installabile tramite Composer per integrazione in progetti esistenti.

### Struttura delle Directory (Shop Example App)

- `app/Domain/Cart`: Contiene aggregate, eventi e azioni per il carrello.
- `app/Domain/Order`: Gestisce gli ordini derivati dal carrello.
- `app/Domain/Payment`: Traccia i pagamenti.
- `app/Http/Controllers`: Punti di ingresso per comandi utente.
- `database/migrations`: Tabelle per salvare eventi e viste.

### Struttura delle Directory (Shop Package)

- `src/Cart`: Modulo per il carrello con eventi, aggregate e proiettori.
- `src/Order`, `src/Payment`, ecc.: Moduli separati per entità correlate.
- `src/ShopServiceProvider.php`: Configura il pacchetto per Laravel.
- `config/shop.php`: File di configurazione pubblicabile.

Questa struttura riflette una filosofia di modularità e una politica di separazione delle responsabilità.

## Passaggi per Creare Shop Example App da Zero

### 1. Configurazione Iniziale

Creiamo un nuovo progetto Laravel:

```bash
composer create-project laravel/laravel shop-example-app
cd shop-example-app
```

Aggiungiamo il pacchetto Event Sourcing:

```bash
composer require spatie/laravel-event-sourcing
php artisan vendor:publish --provider="Spatie\EventSourcing\EventSourcingServiceProvider" --tag="migrations"
php artisan migrate
```

**Scelta**: Usiamo Laravel per la semplicità e il pacchetto Spatie per accelerare lo sviluppo. Senza il pacchetto, dovremmo scrivere un sistema di gestione eventi manuale, che richiederebbe settimane.

### 2. Definizione degli Eventi per il Carrello

Creiamo eventi per tracciare modifiche al carrello in `app/Domain/Cart/Events`:

```php
// app/Domain/Cart/Events/CartItemAdded.php
namespace App\Domain\Cart\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class CartItemAdded extends ShouldBeStored
{
    public function __construct(
        public string $cartUuid,
        public string $itemId,
        public int $quantity,
        public float $price
    ) {}
}
```

Creiamo altri eventi come `CartItemRemoved` e `CartCheckedOut`.

**Scelta**: Ogni evento è specifico e immutabile, riflettendo una filosofia di granularità. Usiamo proprietà pubbliche per semplicità (feature di PHP 8.0), una scelta di modernità.

### 3. Creazione dell'Aggregate Root per il Carrello

Definiamo un aggregate in `app/Domain/Cart/CartAggregate.php`:

```php
namespace App\Domain\Cart;

use Spatie\EventSourcing\AggregateRoots\AggregateRoot;
use App\Domain\Cart\Events\CartItemAdded;

class CartAggregate extends AggregateRoot
{
    protected array $items = [];

    public function addItem(string $itemId, int $quantity, float $price): self
    {
        $this->recordThat(new CartItemAdded(
            cartUuid: $this->uuid(),
            itemId: $itemId,
            quantity: $quantity,
            price: $price
        ));
        return $this;
    }

    protected function applyCartItemAdded(CartItemAdded $event): void
    {
        $this->items[$event->itemId] = [
            'quantity' => $event->quantity,
            'price' => $event->price,
        ];
    }
}
```

**Scelta**: L'aggregate incapsula la logica di business, decidendo quali eventi generare. Questo riflette una 'religione' di centralizzazione della logica. Usiamo `apply` per ricostruire lo stato dagli eventi, una politica di coerenza.

### 4. Controller per i Comandi

Creiamo un controller per gestire i comandi in `app/Http/Controllers/CartController.php`:

```php
namespace App\Http\Controllers;

use App\Domain\Cart\CartAggregate;
use Illuminate\Http\Request;

class CartController
{
    public function addItem(Request $request)
    {
        $user = $request->user();
        $cartUuid = $user->activeCartUuid ?? $this->generateCartUuid($user);
        $cart = CartAggregate::retrieve($cartUuid);
        $cart->addItem(
            $request->input('item_id'),
            $request->input('quantity', 1),
            $request->input('price')
        );
        $cart->persist();
        return redirect()->back()->with('message', 'Item added to cart');
    }

    protected function generateCartUuid($user): string
    {
        $uuid = uniqid('cart_' . $user->id . '_');
        $user->activeCartUuid = $uuid;
        $user->save();
        return $uuid;
    }
}
```

**Scelta**: Usiamo controller come punto di ingresso per i comandi, una politica di semplicità. Generiamo un UUID per il carrello per ogni utente, riflettendo una filosofia di personalizzazione.

### 5. Proiettori per le Query

Creiamo un proiettore per aggiornare una vista del carrello in `app/Domain/Cart/Projectors/CartItemProjector.php`:

```php
namespace App\Domain\Cart\Projectors;

use Spatie\EventSourcing\Projectionist\Projector;
use App\Domain\Cart\Events\CartItemAdded;
use App\Models\CartItem;

class CartItemProjector implements Projector
{
    public function onCartItemAdded(CartItemAdded $event, string $aggregateUuid)
    {
        CartItem::updateOrCreate(
            ['cart_uuid' => $event->cartUuid, 'item_id' => $event->itemId],
            ['quantity' => $event->quantity, 'price' => $event->price]
        );
    }
}
```

**Scelta**: I proiettori aggiornano tabelle ottimizzate per le query, una politica di performance. Usiamo `updateOrCreate` per idempotenza, riflettendo uno 'zen' di resilienza agli errori.

### 6. Configurazione del Projectionist

Configuriamo i proiettori in `app/Providers/EventSourcingServiceProvider.php`:

```php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Spatie\EventSourcing\Projectionist;
use App\Domain\Cart\Projectors\CartItemProjector;

class EventSourcingServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $projectionist = app(Projectionist::class);
        $projectionist->addProjectors([
            CartItemProjector::class,
            // Altri proiettori
        ]);
    }
}
```

**Scelta**: Centralizziamo la configurazione dei proiettori, una politica di ordine.

## Passaggi per Creare Shop Package da Zero

### 1. Inizializzazione del Pacchetto

Creiamo un pacchetto Composer:

```bash
mkdir laravel-shop-package
cd laravel-shop-package
composer init --name="myvendor/laravel-shop" --type="library" --autoload="psr-4:MyVendor\\Shop\\:src/"
```

**Scelta**: Un pacchetto consente riutilizzabilità, riflettendo una filosofia di modularità.

### 2. Struttura del Pacchetto

Creiamo una struttura simile a `laravel-shop-command-bus`:

```bash
mkdir -p src/Cart/Events src/Cart/Projectors src/Order config
```

Trasferiamo la logica degli eventi, aggregate e proiettori da `Shop Example App` a `src/Cart`, ecc.

### 3. Service Provider

Creiamo `src/ShopServiceProvider.php`:

```php
namespace MyVendor\Shop;

use Illuminate\Support\ServiceProvider;
use Spatie\EventSourcing\Projectionist;
use MyVendor\Shop\Cart\Projectors\CartItemProjector;

class ShopServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->publishes([__DIR__ . '/../config/shop.php' => config_path('shop.php')], 'config');
        $projectionist = app(Projectionist::class);
        $projectionist->addProjectors([CartItemProjector::class]);
    }

    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/shop.php', 'shop');
    }
}
```

**Scelta**: Il provider configura il pacchetto per Laravel, una politica di integrazione.

### 4. Pubblicazione su Composer

Aggiungiamo il pacchetto a un repository e lo pubblichiamo:

```json
// composer.json
"repositories": [{"type": "path", "url": "path/to/laravel-shop-package"}]
```

**Scelta**: Pubblicare il pacchetto consente riutilizzo, una filosofia di condivisione.

## Considerazioni Finali per il Modulo Activity

- **Filosofia**: Adottare Event Sourcing per tracciabilità e trasparenza, una 'religione' di responsabilità.
- **Tecnologia**: Usare Laravel e pacchetti Spatie per velocità di sviluppo.
- **Politica**: Creare prima un'applicazione esempio per apprendimento, poi un pacchetto per integrazione.
- **Zen**: Accettare la complessità dell'Event Sourcing come un percorso verso un sistema più robusto.

Questa guida passo-passo ti permette di costruire un carrello della spesa da zero, con scelte motivate e esempi pratici, pronto per essere adattato al modulo `Activity` per gestire ordini o acquisti.


<a id="comparison-7784ad586a"></a>

## Confronto tra Implementazioni del Carrello della Spesa

Fonte `use_cases/shop/comparison.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Confronto tra Implementazioni del Carrello della Spesa"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "confronto tra implementazioni del carrello della spesa activity"
~~~

</details>

# Confronto tra Implementazioni del Carrello della Spesa

## Introduzione

Spatie ha sviluppato due progetti principali per dimostrare l'uso dell'Event Sourcing in un carrello della spesa. Questo documento confronta i due approcci per evidenziarne i punti di forza e la loro applicabilità al modulo `Activity`.

## Varianti del Carrello della Spesa

### 1. Laravel Shop Main (``)

- **Approccio**: Applicazione di riferimento completa.
- **Caratteristiche**:
  - Include un'installazione pulita di Laravel con codice Event Sourcing per un carrello di base.
  - La logica di business è organizzata in `Domain` con aggregate, eventi e azioni.
  - Fornisce controller per interazioni come aggiungere articoli o checkout.
- **Vantaggi**:
  - Facile da usare come punto di partenza per un progetto personalizzato.
  - Include un diagramma temporale (`/docs/timeline.png`) per comprendere il flusso degli eventi.
- **Svantaggi**:
  - Meno strutturato come pacchetto riutilizzabile, più adatto come esempio.
  - Richiede adattamenti significativi per progetti complessi.
- **Rilevanza per Activity**: Utile per apprendere i concetti di base dell'Event Sourcing e prototipare rapidamente.

### 2. Laravel Shop Command Bus (``)

- **Approccio**: Pacchetto strutturato con command bus.
- **Caratteristiche**:
  - Implementa un carrello della spesa come pacchetto installabile tramite Composer.
  - Organizza la logica in moduli separati (`Cart`, `Order`, `Payment`, ecc.).
  - Usa un command bus per gestire comandi ed eventi in modo strutturato.
- **Vantaggi**:
  - Più modulare e riutilizzabile in progetti esistenti.
  - Separazione chiara delle entità di business.
- **Svantaggi**:
  - Curva di apprendimento più ripida a causa della struttura complessa.
  - Meno documentazione visiva rispetto a `laravel-shop-main`.
- **Rilevanza per Activity**: Ideale per integrare un carrello della spesa in un'applicazione esistente come il modulo `Activity`.

## Confronto Diretto

| Variante                 | Tipo Progetto         | Strutturazione       | Facilità d'Uso | Riutilizzabilità | Documentazione Visiva |
|--------------------------|-----------------------|----------------------|----------------|------------------|-----------------------|
| Laravel Shop Main        | Applicazione Esempio  | Media                | Alta           | Bassa            | Alta                  |
| Laravel Shop Command Bus | Pacchetto Composer    | Alta                 | Media          | Alta             | Bassa                 |

## Considerazioni per il Modulo Activity

- **Prototipazione**: Usa `Laravel Shop Main` per apprendere i concetti e creare prototipi rapidi di un sistema di ordini.
- **Integrazione**: Scegli `Laravel Shop Command Bus` per integrare un carrello della spesa in un'applicazione esistente, grazie alla sua natura modulare.
- **Personalizzazione**: Entrambi i progetti richiedono personalizzazioni per adattarsi a use case specifici come la gestione di forniture mediche.

## Conclusione

Per il modulo `Activity`, **Laravel Shop Command Bus** è l'approccio più adatto per un'implementazione a lungo termine, grazie alla sua modularità e riutilizzabilità. Tuttavia, **Laravel Shop Main** è prezioso per comprendere i concetti di base dell'Event Sourcing e per prototipi iniziali. Si consiglia di iniziare con l'esempio per l'apprendimento, quindi passare al pacchetto per l'integrazione effettiva.


<a id="confronto-approcci-347050496d"></a>

## Confronto Approfondito: laravel-shop-main vs laravel-shop-command-bus

Fonte `use_cases/shop/confronto-approcci.md`

# Confronto Approfondito: laravel-shop-main vs laravel-shop-command-bus

## 1. Architettura
- **laravel-shop-main**: struttura classica DDD, event sourcing puro, projectors, aggregate root, CQRS.
- **laravel-shop-command-bus**: aggiunge un command bus per disaccoppiare la gestione dei comandi, pensato come package riusabile.

## 2. Filosofia
- **laravel-shop-main**: semplicità, chiarezza, focus sul dominio.
- **laravel-shop-command-bus**: disaccoppiamento, estendibilità, middleware, logging avanzato.

## 3. Pattern e Tecnologie
- Entrambi usano event sourcing, aggregate, projectors, DTO, state, eccezioni di dominio.
- Solo command-bus usa un bus esplicito per i comandi.

## 4. Pro e Contro
### laravel-shop-main
- **Pro**: più semplice, meno boilerplate, più diretto.
- **Contro**: meno flessibile per logging, middleware, cross-cutting concerns.

### laravel-shop-command-bus
- **Pro**: disaccoppiamento, testabilità, logging, middleware, adatto a sistemi complessi o come package.
- **Contro**: più complesso, più codice, curva di apprendimento maggiore.

## 5. Quando scegliere uno o l'altro?
- **Progetto semplice, team piccolo, focus su dominio**: laravel-shop-main.
- **Progetto enterprise, necessità di logging, auditing, middleware, package riusabile**: laravel-shop-command-bus.

## 6. Esempi di Scelte
- Se vuoi aggiungere logging su tutti i comandi senza toccare la logica: command bus.
- Se vuoi un sistema minimale e leggibile: main.

## 7. Alternative
- CRUD tradizionale: solo per casi senza audit o rollback.
- Event sourcing + CQRS: per audit, rollback, proiezioni avanzate.
- Command bus: per disaccoppiamento e cross-cutting concerns.


<a id="console-commands-55cbe6e532"></a>

## Guida Completa ai Console Commands per il Modulo Shop

Fonte `use_cases/shop/console-commands.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Guida Completa ai Console Commands per il Modulo Shop"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "guida completa ai console commands per il modulo shop activity"
~~~

</details>

# Guida Completa ai Console Commands per il Modulo Shop

## Indice
1. [Introduzione](#1-introduzione)
2. [Best Practice](#2-best-practice)
3. [Comandi di Base](#3-comandi-di-base)
4. [Gestione Carrelli](#4-gestione-carrelli)
5. [Gestione Ordini](#5-gestione-ordini)
6. [Report e Manutenzione](#6-report-e-manutenzione)
7. [Suggerimenti Avanzati](#7-suggerimenti-avanzati)

## 1. Introduzione

I console commands nel modulo Shop forniscono un'interfaccia a riga di comando completa per gestire tutte le operazioni di e-commerce. Sono essenziali per:

- Automazione dei processi di acquisto
- Gestione degli ordini in batch
- Manutenzione del catalogo prodotti
- Generazione di report
- Operazioni di debug e risoluzione problemi

## 2. Best Practice

### 2.1 Convenzioni di Naming

```markdown

# Buono
shop:cart:create
shop:order:process
shop:product:import
shop:report:daily-sales

# Da evitare
createCart
processOrder
importProducts
```

### 2.2 Struttura dei Comandi

Ogni comando dovrebbe seguire questa struttura base:

```php
namespace Modules\Activity\App\Console\Commands\Shop;

use Illuminate\Console\Command;
use Modules\Activity\Domain\Shop\Cart\CartAggregate;

class CreateCartCommand extends Command
{
    protected $signature = 'shop:cart:create
                            {user_id : ID dell\'utente}
                            {--products=* : Lista prodotti ID:QUANTITÀ}
                            {--coupon= : Codice coupon da applicare}';

    protected $description = 'Crea un nuovo carrello per un utente';

    public function handle()
    {
        // Implementazione
    }
}
```

### 2.3 Gestione degli Errori

```php
try {
    // Operazione sul carrello
} catch (ProductNotFoundException $e) {
    $this->error("Prodotto non trovato: " . $e->getProductId());
    return Command::FAILURE;
} catch (InsufficientStockException $e) {
    $this->warn("Scorte insufficienti per il prodotto: " . $e->getProductId());
    return Command::FAILURE;
}
```

## 3. Comandi di Base

### 3.1 Creazione Carrello

**Sintassi:**
```bash
php artisan shop:cart:create {user_id} {--products=*}
```

**Esempio:**
```bash
php artisan shop:cart:create 123 --products=ABC123:2 --products=XYZ789:1
```

**Implementazione:**
```php
public function handle(CartService $cartService)
{
    $userId = $this->argument('user_id');
    $products = $this->parseProducts($this->option('products'));

    $cart = $cartService->createCart($userId);

    foreach ($products as $productId => $quantity) {
        $cart->addItem($productId, $quantity);
    }

    $this->info("Carrello creato con ID: " . $cart->getId());
    $this->table(
        ['Prodotto', 'Quantità', 'Prezzo'],
        $cart->getItems()->map(fn($item) => [
            $item->getProductName(),
            $item->getQuantity(),
            $item->getPrice()->format()
        ])
    );
}
```

## 4. Gestione Carrelli

### 4.1 Aggiunta Prodotto

```bash
php artisan shop:cart:add-item {cart_id} {product_id} {quantity=1}
```

### 4.2 Rimozione Prodotto

```bash
php artisan shop:cart:remove-item {cart_id} {product_id} {quantity=1}
```

### 4.3 Svuotamento Carrello

```bash
php artisan shop:cart:clear {cart_id}
```

## 5. Gestione Ordini

### 5.1 Checkout

```bash
php artisan shop:order:checkout {cart_id} {--payment-method=credit_card}
```

### 5.2 Aggiornamento Stato Ordine

```bash
php artisan shop:order:update-status {order_id} {status}
```

## 6. Report e Manutenzione

### 6.1 Report Vendite Giornaliere

```bash
php artisan shop:report:daily-sales {date=today}
```

### 6.2 Pulizia Carrelli Abbandonati

```bash
php artisan shop:maintenance:cleanup-abandoned-carts {--days=30}
```

## 7. Suggerimenti Avanzati

### 7.1 Output Tabellare

```php
$this->table(
    ['ID', 'Cliente', 'Totale', 'Stato'],
    $orders->map(fn($order) => [
        $order->id,
        $order->customer->name,
        $order->total->format(),
        $order->status
    ])
);
```

### 7.2 Barra di Avanzamento

```php
$bar = $this->output->createProgressBar(count($products));

foreach ($products as $product) {
    // Elabora prodotto
    $bar->advance();
}

$bar->finish();
```

### 7.3 Input Interattivo

```php
$productId = $this->choice(
    'Seleziona un prodotto:',
    $availableProducts->pluck('name', 'id')->toArray()
);

$quantity = $this->ask('Quantità:', 1);
```

**Dettagli**:
- **Namespace**: Usiamo `Modules\Activity\App\Console\Commands` per mantenere l'organizzazione modulare.
- **Signature**: Definisce il comando come `activity:shop:create-cart` con un parametro obbligatorio: `userId`.
- **Description**: Una breve descrizione del comando, visibile con `php artisan list`.
- **Handle**: Contiene la logica per creare un carrello della spesa utilizzando un aggregate root `CartAggregate` (ipotetico, basato su Event Sourcing).

### 3. Registrazione del Comando

I comandi da console in Laravel vengono automaticamente registrati se si trovano nella directory `app/Console/Commands`. Tuttavia, poiché abbiamo spostato il comando nel modulo `Activity`, dobbiamo registrarlo manualmente nel `Kernel.php` o nel service provider del modulo.

Aggiungiamo il comando in `Modules/Activity/app/Providers/ActivityServiceProvider.php`:

```php
namespace Modules\Activity\App\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Activity\App\Console\Commands\CartCreateCommand;

class ActivityServiceProvider extends ServiceProvider
{
    protected $commands = [
        CartCreateCommand::class,
    ];

    public function boot()
    {
        $this->commands($this->commands);
    }
}
```

**Motivazione**: Questo approccio mantiene i comandi specifici del modulo isolati e gestiti dal modulo stesso.

### 4. Utilizzo del Comando

Ora possiamo eseguire il comando da console:

```bash
php artisan activity:shop:create-cart 12345
```

**Output Atteso**:
```
Carrello della spesa creato con UUID: cart_12345_xxxxxxxxxx per l'utente 12345
```

## Altri Comandi Utili per il Caso d'Uso Shop

### Comando per Aggiungere un Articolo al Carrello

Creiamo un comando per aggiungere articoli a un carrello esistente:

```bash
php artisan make:command CartAddItemCommand
```

Modifichiamo il file `CartAddItemCommand.php`:

```php
namespace Modules\Activity\App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Activity\App\Domain\Shop\CartAggregate;

class CartAddItemCommand extends Command
{
    protected $signature = 'activity:shop:add-item {cartUuid} {itemId} {quantity=1} {price}';

    protected $description = 'Aggiunge un articolo al carrello della spesa nel modulo Activity';

    public function handle()
    {
        $cartUuid = $this->argument('cartUuid');
        $itemId = $this->argument('itemId');
        $quantity = (int) $this->argument('quantity');
        $price = (float) $this->argument('price');

        $cart = CartAggregate::retrieve($cartUuid);

        $cart->addItem($itemId, $quantity, $price);
        $cart->persist();

        $this->info("Articolo {$itemId} aggiunto al carrello {$cartUuid}: Quantità {$quantity}, Prezzo {$price}");
    }
}
```

**Utilizzo**:

```bash
php artisan activity:shop:add-item cart_12345_xxxxxxxxxx item_001 2 19.99
```

**Motivazione**: Questo comando permette di aggiungere articoli al carrello in modo controllato, utile per test o correzioni manuali.

### Comando per Completare un Ordine

Creiamo un comando per completare un ordine dal carrello:

```bash
php artisan make:command CartCheckoutCommand
```

Modifichiamo il file `CartCheckoutCommand.php`:

```php
namespace Modules\Activity\App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Activity\App\Domain\Shop\CartAggregate;

class CartCheckoutCommand extends Command
{
    protected $signature = 'activity:shop:checkout {cartUuid}';

    protected $description = 'Completa un ordine dal carrello della spesa nel modulo Activity';

    public function handle()
    {
        $cartUuid = $this->argument('cartUuid');

        $cart = CartAggregate::retrieve($cartUuid);

        $orderUuid = uniqid('order_');
        $cart->checkout($orderUuid);
        $cart->persist();

        $this->info("Ordine completato con UUID: {$orderUuid} dal carrello {$cartUuid}");
    }
}
```

**Utilizzo**:

```bash
php artisan activity:shop:checkout cart_12345_xxxxxxxxxx
```

**Motivazione**: Questo comando è utile per finalizzare un ordine, simulando il processo di checkout per test o gestione manuale.

## Best Practices per i Comandi da Console

- **Namespace Coerente**: Usa un namespace che rifletta la posizione del modulo (`Modules\Activity\App\Console\Commands`) per mantenere l'organizzazione.
- **Nomi Descrittivi**: Usa nomi di comandi chiari e specifici (es. `activity:shop:create-cart`) per evitare ambiguità.
- **Parametri e Opzioni**: Definisci parametri obbligatori e opzioni facoltative per rendere i comandi flessibili (es. `quantity=1` come default).
- **Feedback Utente**: Usa `$this->info()`, `$this->error()`, ecc., per fornire feedback chiaro durante l'esecuzione.
- **Gestione Errori**: Implementa controlli per prevenire errori e fornire messaggi utili.
- **Registrazione**: Registra i comandi nel service provider del modulo per mantenere l'isolamento.

## Conclusione

I comandi da console sono strumenti essenziali per gestire operazioni nel caso d'uso `Shop` del modulo `Activity`. Seguendo i passaggi descritti, puoi creare comandi personalizzati per creare carrelli, aggiungere articoli e completare ordini, migliorando la gestione e il debug del sistema. Questi comandi possono essere ulteriormente estesi per coprire altre funzionalità specifiche come gestione degli sconti, report di vendita o simulazioni di acquisti.
# Guida Completa ai Console Commands per il Modulo Shop

## Indice
1. [Introduzione](#1-introduzione)
2. [Best Practice](#2-best-practice)
3. [Comandi di Base](#3-comandi-di-base)
4. [Gestione Carrelli](#4-gestione-carrelli)
5. [Gestione Ordini](#5-gestione-ordini)
6. [Report e Manutenzione](#6-report-e-manutenzione)
7. [Suggerimenti Avanzati](#7-suggerimenti-avanzati)

## 1. Introduzione

I console commands nel modulo Shop forniscono un'interfaccia a riga di comando completa per gestire tutte le operazioni di e-commerce. Sono essenziali per:

- Automazione dei processi di acquisto
- Gestione degli ordini in batch
- Manutenzione del catalogo prodotti
- Generazione di report
- Operazioni di debug e risoluzione problemi

## 2. Best Practice

### 2.1 Convenzioni di Naming

```markdown

# Buono
shop:cart:create
shop:order:process
shop:product:import
shop:report:daily-sales

# Da evitare
createCart
processOrder
importProducts
```

### 2.2 Struttura dei Comandi

Ogni comando dovrebbe seguire questa struttura base:

```php
namespace Modules\Activity\App\Console\Commands\Shop;

use Illuminate\Console\Command;
use Modules\Activity\Domain\Shop\Cart\CartAggregate;

class CreateCartCommand extends Command
{
    protected $signature = 'shop:cart:create
                            {user_id : ID dell\'utente}
                            {--products=* : Lista prodotti ID:QUANTITÀ}
                            {--coupon= : Codice coupon da applicare}';

    protected $description = 'Crea un nuovo carrello per un utente';

    public function handle()
    {
        // Implementazione
    }
}
```

### 2.3 Gestione degli Errori

```php
try {
    // Operazione sul carrello
} catch (ProductNotFoundException $e) {
    $this->error("Prodotto non trovato: " . $e->getProductId());
    return Command::FAILURE;
} catch (InsufficientStockException $e) {
    $this->warn("Scorte insufficienti per il prodotto: " . $e->getProductId());
    return Command::FAILURE;
}
```

## 3. Comandi di Base

### 3.1 Creazione Carrello

**Sintassi:**
```bash
php artisan shop:cart:create {user_id} {--products=*}
```

**Esempio:**
```bash
php artisan shop:cart:create 123 --products=ABC123:2 --products=XYZ789:1
```

**Implementazione:**
```php
public function handle(CartService $cartService)
{
    $userId = $this->argument('user_id');
    $products = $this->parseProducts($this->option('products'));

    $cart = $cartService->createCart($userId);

    foreach ($products as $productId => $quantity) {
        $cart->addItem($productId, $quantity);
    }

    $this->info("Carrello creato con ID: " . $cart->getId());
    $this->table(
        ['Prodotto', 'Quantità', 'Prezzo'],
        $cart->getItems()->map(fn($item) => [
            $item->getProductName(),
            $item->getQuantity(),
            $item->getPrice()->format()
        ])
    );
}
```

## 4. Gestione Carrelli

### 4.1 Aggiunta Prodotto

```bash
php artisan shop:cart:add-item {cart_id} {product_id} {quantity=1}
```

### 4.2 Rimozione Prodotto

```bash
php artisan shop:cart:remove-item {cart_id} {product_id} {quantity=1}
```

### 4.3 Svuotamento Carrello

```bash
php artisan shop:cart:clear {cart_id}
```

## 5. Gestione Ordini

### 5.1 Checkout

```bash
php artisan shop:order:checkout {cart_id} {--payment-method=credit_card}
```

### 5.2 Aggiornamento Stato Ordine

```bash
php artisan shop:order:update-status {order_id} {status}
```

## 6. Report e Manutenzione

### 6.1 Report Vendite Giornaliere

```bash
php artisan shop:report:daily-sales {date=today}
```

### 6.2 Pulizia Carrelli Abbandonati

```bash
php artisan shop:maintenance:cleanup-abandoned-carts {--days=30}
```

## 7. Suggerimenti Avanzati

### 7.1 Output Tabellare

```php
$this->table(
    ['ID', 'Cliente', 'Totale', 'Stato'],
    $orders->map(fn($order) => [
        $order->id,
        $order->customer->name,
        $order->total->format(),
        $order->status
    ])
);
```

### 7.2 Barra di Avanzamento

```php
$bar = $this->output->createProgressBar(count($products));

foreach ($products as $product) {
    // Elabora prodotto
    $bar->advance();
}

$bar->finish();
```

### 7.3 Input Interattivo

```php
$productId = $this->choice(
    'Seleziona un prodotto:',
    $availableProducts->pluck('name', 'id')->toArray()
);

$quantity = $this->ask('Quantità:', 1);
```

**Dettagli**:
- **Namespace**: Usiamo `Modules\Activity\App\Console\Commands` per mantenere l'organizzazione modulare.
- **Signature**: Definisce il comando come `activity:shop:create-cart` con un parametro obbligatorio: `userId`.
- **Description**: Una breve descrizione del comando, visibile con `php artisan list`.
- **Handle**: Contiene la logica per creare un carrello della spesa utilizzando un aggregate root `CartAggregate` (ipotetico, basato su Event Sourcing).

### 3. Registrazione del Comando

I comandi da console in Laravel vengono automaticamente registrati se si trovano nella directory `app/Console/Commands`. Tuttavia, poiché abbiamo spostato il comando nel modulo `Activity`, dobbiamo registrarlo manualmente nel `Kernel.php` o nel service provider del modulo.

Aggiungiamo il comando in `Modules/Activity/app/Providers/ActivityServiceProvider.php`:

```php
namespace Modules\Activity\App\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Activity\App\Console\Commands\CartCreateCommand;

class ActivityServiceProvider extends ServiceProvider
{
    protected $commands = [
        CartCreateCommand::class,
    ];

    public function boot()
    {
        $this->commands($this->commands);
    }
}
```

**Motivazione**: Questo approccio mantiene i comandi specifici del modulo isolati e gestiti dal modulo stesso.

### 4. Utilizzo del Comando

Ora possiamo eseguire il comando da console:

```bash
php artisan activity:shop:create-cart 12345
```

**Output Atteso**:
```
Carrello della spesa creato con UUID: cart_12345_xxxxxxxxxx per l'utente 12345
```

## Altri Comandi Utili per il Caso d'Uso Shop

### Comando per Aggiungere un Articolo al Carrello

Creiamo un comando per aggiungere articoli a un carrello esistente:

```bash
php artisan make:command CartAddItemCommand
```

Modifichiamo il file `CartAddItemCommand.php`:

```php
namespace Modules\Activity\App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Activity\App\Domain\Shop\CartAggregate;

class CartAddItemCommand extends Command
{
    protected $signature = 'activity:shop:add-item {cartUuid} {itemId} {quantity=1} {price}';

    protected $description = 'Aggiunge un articolo al carrello della spesa nel modulo Activity';

    public function handle()
    {
        $cartUuid = $this->argument('cartUuid');
        $itemId = $this->argument('itemId');
        $quantity = (int) $this->argument('quantity');
        $price = (float) $this->argument('price');

        $cart = CartAggregate::retrieve($cartUuid);

        $cart->addItem($itemId, $quantity, $price);
        $cart->persist();

        $this->info("Articolo {$itemId} aggiunto al carrello {$cartUuid}: Quantità {$quantity}, Prezzo {$price}");
    }
}
```

**Utilizzo**:

```bash
php artisan activity:shop:add-item cart_12345_xxxxxxxxxx item_001 2 19.99
```

**Motivazione**: Questo comando permette di aggiungere articoli al carrello in modo controllato, utile per test o correzioni manuali.

### Comando per Completare un Ordine

Creiamo un comando per completare un ordine dal carrello:

```bash
php artisan make:command CartCheckoutCommand
```

Modifichiamo il file `CartCheckoutCommand.php`:

```php
namespace Modules\Activity\App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Activity\App\Domain\Shop\CartAggregate;

class CartCheckoutCommand extends Command
{
    protected $signature = 'activity:shop:checkout {cartUuid}';

    protected $description = 'Completa un ordine dal carrello della spesa nel modulo Activity';

    public function handle()
    {
        $cartUuid = $this->argument('cartUuid');

        $cart = CartAggregate::retrieve($cartUuid);

        $orderUuid = uniqid('order_');
        $cart->checkout($orderUuid);
        $cart->persist();

        $this->info("Ordine completato con UUID: {$orderUuid} dal carrello {$cartUuid}");
    }
}
```

**Utilizzo**:

```bash
php artisan activity:shop:checkout cart_12345_xxxxxxxxxx
```

**Motivazione**: Questo comando è utile per finalizzare un ordine, simulando il processo di checkout per test o gestione manuale.

## Best Practices per i Comandi da Console

- **Namespace Coerente**: Usa un namespace che rifletta la posizione del modulo (`Modules\Activity\App\Console\Commands`) per mantenere l'organizzazione.
- **Nomi Descrittivi**: Usa nomi di comandi chiari e specifici (es. `activity:shop:create-cart`) per evitare ambiguità.
- **Parametri e Opzioni**: Definisci parametri obbligatori e opzioni facoltative per rendere i comandi flessibili (es. `quantity=1` come default).
- **Feedback Utente**: Usa `$this->info()`, `$this->error()`, ecc., per fornire feedback chiaro durante l'esecuzione.
- **Gestione Errori**: Implementa controlli per prevenire errori e fornire messaggi utili.
- **Registrazione**: Registra i comandi nel service provider del modulo per mantenere l'isolamento.

## Conclusione

I comandi da console sono strumenti essenziali per gestire operazioni nel caso d'uso `Shop` del modulo `Activity`. Seguendo i passaggi descritti, puoi creare comandi personalizzati per creare carrelli, aggiungere articoli e completare ordini, migliorando la gestione e il debug del sistema. Questi comandi possono essere ulteriormente estesi per coprire altre funzionalità specifiche come gestione degli sconti, report di vendita o simulazioni di acquisti.


<a id="console-commands-a6167565b2"></a>

## console commands

Fonte `use_cases/shop/console_commands.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: console_commands
canonical: ../../../../../Themes/docs/shared-components/.gitkeep-Modules
title: "console commands"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "console commands activity"
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="domain-vs-modules-04832490fd"></a>

## Confronto tra Struttura a Domain e Struttura a Moduli

Fonte `use_cases/shop/domain-vs-modules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Confronto tra Struttura a Domain e Struttura a Moduli"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "confronto tra struttura a domain e struttura a moduli activity"
~~~

</details>

# Confronto tra Struttura a Domain e Struttura a Moduli

## Introduzione

Questo documento confronta la struttura a `Domain` utilizzata nei progetti di Spatie come `laravel-shop-main` con la struttura a moduli adottata nel nostro progetto, basata sul pacchetto Laravel Modules. L'obiettivo è comprendere le differenze architetturali, i vantaggi e gli svantaggi di ciascun approccio, e come possono essere applicati o integrati nel modulo `Activity`.

## Struttura a Domain (Spatie)

### Descrizione

Nei progetti di Spatie come `laravel-shop-main`, la logica di business è organizzata in una directory `app/Domain`. Questa struttura riflette un approccio Domain-Driven Design (DDD), dove il dominio è il cuore del sistema.

### Struttura Tipica

- `app/Domain/Cart`: Contiene tutto ciò che riguarda il carrello della spesa, inclusi aggregate, eventi, azioni e proiettori.
- `app/Domain/Order`: Gestisce gli ordini, con eventi come `OrderPlaced` e `OrderPaid`.
- `app/Domain/Payment`, `app/Domain/Inventory`, ecc.: Ogni entità di business ha una propria sottodirectory.

### Vantaggi

- **Centralizzazione della Logica di Business**: Tutto ciò che riguarda un'entità (es. carrello) è in un unico posto, facilitando la manutenzione.
- **Allineamento con DDD**: Riflette i principi di Domain-Driven Design, con un focus sul linguaggio ubiquo e sui bounded context.
- **Chiarezza Concettuale**: La struttura rispecchia il dominio reale, rendendo il codice più intuitivo per chi conosce il business.

### Svantaggi

- **Monoliticità**: In un progetto grande, `app/Domain` può diventare molto complessa e difficile da navigare.
- **Mancanza di Isolamento**: Non c'è una separazione fisica tra moduli, il che può portare a dipendenze indesiderate.
- **Scalabilità Limitata**: Non è ideale per progetti con molti team o per funzionalità riutilizzabili tra applicazioni.

## Struttura a Moduli (Laravel Modules)

### Descrizione

Il pacchetto Laravel Modules (documentazione: [https://laravelmodules.com/docs/12/getting-started/introduction](https://laravelmodules.com/docs/12/getting-started/introduction)) consente di organizzare un'applicazione Laravel in moduli separati, ognuno con la propria struttura di directory simile a un'applicazione Laravel completa. Nel nostro progetto, il modulo `Activity` si trova in `Modules/Activity`.
Il pacchetto Laravel Modules (documentazione: [https://laravelmodules.com/docs/12/getting-started/introduction](https://laravelmodules.com/docs/12/getting-started/introduction)) consente di organizzare un'applicazione Laravel in moduli separati, ognuno con la propria struttura di directory simile a un'applicazione Laravel completa. Nel nostro progetto, il modulo `Activity` si trova in `Modules/Activity`.

### Struttura Tipica

- `Modules/Activity/app`: Contiene modelli, controller e altra logica di business.
- `Modules/Activity/config`: File di configurazione specifici del modulo.
- `Modules/Activity/database`: Migrazioni e seeders.
- `Modules/Activity/resources`: Viste, asset, ecc.
- `Modules/Activity/routes`: Route definite per il modulo.
- `Modules/Activity/tests`: Test specifici del modulo.

### Vantaggi

- **Isolamento**: Ogni modulo è una mini-applicazione, con dipendenze chiare e separazione fisica dal resto del progetto.
- **Riutilizzabilità**: Un modulo può essere facilmente condiviso o riutilizzato in altri progetti.
- **Scalabilità**: Ideale per progetti grandi o con team multipli, poiché i moduli possono essere sviluppati indipendentemente.
- **Manutenzione**: Facilita l'aggiornamento o la sostituzione di funzionalità senza toccare il core dell'applicazione.

### Svantaggi

- **Complessità Iniziale**: Configurare e comprendere i moduli richiede tempo, specialmente per chi è abituato alla struttura standard di Laravel.
- **Overhead**: Per progetti piccoli, la struttura a moduli può sembrare eccessiva e aggiungere complessità non necessaria.
- **Possibile Frammentazione**: Se non gestiti bene, i moduli possono portare a duplicazione di codice o incoerenze.

## Confronto Diretto

| Caratteristica            | Struttura a Domain (Spatie)          | Struttura a Moduli (Laravel Modules) |
|---------------------------|--------------------------------------|--------------------------------------|
| **Organizzazione**        | Centralizzata in `app/Domain`        | Decentralizzata in `Modules/`        |
| **Focus**                 | Logica di business (DDD)             | Isolamento e riutilizzabilità        |
| **Isolamento**            | Basso, rischio di dipendenze         | Alto, moduli separati                |
| **Scalabilità**           | Limitata per progetti grandi         | Elevata, adatta a team multipli      |
| **Riutilizzabilità**      | Difficile, legata al progetto        | Alta, moduli condivisibili           |
| **Complessità**           | Media, intuitiva per DDD             | Alta, richiede apprendimento         |

## Applicazione al Modulo Activity

### Contesto Attuale

Il modulo `Activity` segue la struttura a moduli, il che ci consente di sviluppare funzionalità come il carrello della spesa in isolamento, con la possibilità di riutilizzarle in altri contesti o progetti. La directory `Modules/Activity` contiene già una struttura completa con `app`, `config`, `database`, ecc.

### Integrazione della Struttura a Domain

Possiamo adottare i principi della struttura a `Domain` all'interno del nostro modulo `Activity`, creando una sottodirectory `app/Domain` per organizzare la logica di business:

- `Modules/Activity/app/Domain/Cart`: Per aggregate, eventi e proiettori del carrello.
- `Modules/Activity/app/Domain/Order`: Per la gestione degli ordini.

Questo approccio combinato ci permette di sfruttare i vantaggi di entrambi i mondi:
- **Isolamento del Modulo**: Manteniamo il modulo `Activity` separato dal resto dell'applicazione.
- **Organizzazione DDD**: Usiamo una struttura a `Domain` interna per chiarezza concettuale.

### Esempio Pratico

Se volessimo implementare il carrello della spesa nel modulo `Activity`, potremmo strutturarlo così:

- `Modules/Activity/app/Domain/Cart/CartAggregate.php`: Aggregate per gestire eventi come `CartItemAdded`.
- `Modules/Activity/app/Domain/Cart/Events/CartItemAdded.php`: Evento per l'aggiunta di un articolo.
- `Modules/Activity/app/Domain/Cart/Projectors/CartItemProjector.php`: Proiettore per aggiornare una vista del carrello.

Questo mantiene la logica di business centralizzata e intuitiva, pur beneficiando dell'isolamento del modulo.

## Considerazioni Filosofiche e Pratiche

- **Filosofia DDD (Domain)**: La struttura a `Domain` riflette una 'religione' di allineamento con il business, dove il codice parla il linguaggio del dominio. È ideale per team che vogliono immergersi nel problema reale.
- **Filosofia Modulare**: La struttura a moduli incarna uno 'zen' di separazione e ordine, dove ogni parte del sistema ha il suo spazio definito. È perfetta per progetti complessi o distribuiti.
- **Politica di Sviluppo**: Adottare un approccio combinato (moduli con sottostruttura a domain) è una politica di compromesso, che bilancia scalabilità e chiarezza.

## Conclusione

Per il modulo `Activity`, la struttura a moduli di Laravel Modules è la base ideale per garantire isolamento e riutilizzabilità. Tuttavia, integrare una struttura a `Domain` interna ci permette di organizzare la logica di business in modo più intuitivo e allineato ai principi di Domain-Driven Design. Questo approccio combinato massimizza i vantaggi di entrambi i paradigmi, rendendo il nostro codice scalabile, manutenibile e concettualmente chiaro.


<a id="event-sourcing-cnastasi-3f85a1a72b"></a>

## Event Sourcing con Laravel: Analisi del Repository di cnastasi

Fonte `use_cases/shop/event-sourcing-cnastasi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Event Sourcing con Laravel: Analisi del Repository di cnastasi"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "event sourcing con laravel: analisi del repository di cnastasi activity"
~~~

</details>

# Event Sourcing con Laravel: Analisi del Repository di cnastasi

## Introduzione

Questo documento analizza il repository [https://github.com/cnastasi/event-sourcing-with-laravel](https://github.com/cnastasi/event-sourcing-with-laravel) creato da cnastasi, che presenta una demo live sull'implementazione di Event Sourcing con Laravel, come illustrato nel talk al Laravel Day 2023. L'obiettivo è integrare le lezioni apprese da questo repository nella nostra documentazione per il caso d'uso `Shop` nel modulo `Activity`, arricchendo la nostra comprensione dell'Event Sourcing applicato a un sistema di gestione del magazzino e degli ordini.

## Panoramica del Repository

Il repository `event-sourcing-with-laravel` offre un esempio pratico di come implementare Event Sourcing in un'applicazione Laravel per gestire un magazzino di prodotti e gli ordini. Si concentra su un approccio minimalista e didattico, mostrando come tracciare eventi per operazioni come la registrazione di prodotti, l'acquisto e il rifornimento del magazzino.

### Struttura del Progetto

Il repository segue la struttura standard di un progetto Laravel, con directory chiave come:
- `app`: Contiene la logica di business, probabilmente con aggregate, eventi e proiettori.
- `database`: Per le migrazioni che configurano le tabelle degli eventi.
- `routes`: Per eventuali endpoint API o web.

Questa struttura è simile a quella vista nei progetti Spatie (`laravel-shop-main` e `laravel-shop-command-bus`), ma è più semplificata, essendo una demo educativa.

## Configurazione e Installazione

Il repository fornisce istruzioni chiare per configurare il progetto:

1. **Clonazione del Repository**:
   ```bash
   git clone https://github.com/cnastasi/event-sourcing-with-laravel.git
   ```

2. **Installazione delle Dipendenze**:
   ```bash
   composer install
   ```

3. **Configurazione del Database**:
   - Si consiglia l'uso di SQLite per semplicità in ambiente locale:
     ```bash
     touch storage/database.sqlite
     ```
   - Configurazione del file `.env`:
     ```
     DB_CONNECTION=sqlite
     DB_DATABASE=/path/assoluto/del/database/database.sqlite
     ```
   - Esecuzione delle migrazioni:
     ```bash
     php artisan migrate
     ```

**Lezione Appresa**: L'uso di SQLite per demo o test è una scelta pratica che riduce la complessità di configurazione, utile per prototipi o apprendimento nel contesto del nostro modulo `Activity`.

## Comandi Disponibili

Il repository include comandi da console personalizzati per interagire con il sistema di Event Sourcing. Questi comandi sono progettati per gestire operazioni di magazzino e ordini:

- **`product:list`**: Elenca i prodotti disponibili nel magazzino.
- **`product:orders`**: Elenca gli ordini effettuati.
- **`product:purchase <productId> <quantity>`**: Compra un prodotto specificando ID e quantità.
- **`product:register <name> <quantity> <price>`**: Registra una nuova tipologia di prodotto nel magazzino.
- **`product:replenish <productId> <quantity>`**: Aggiunge nuovi prodotti al magazzino.

**Lezione Appresa**: Questi comandi dimostrano come l'Event Sourcing possa essere integrato con l'interfaccia a riga di comando di Laravel per eseguire operazioni di business. Nel nostro caso d'uso `Shop`, possiamo creare comandi simili per gestire carrelli (`cart:add-item`, `cart:checkout`) e ordini, come già documentato in `console_commands.md`.

## Principi di Event Sourcing Applicati

Anche se il codice specifico non è stato visualizzato nei chunk, il repository si basa su concetti fondamentali di Event Sourcing:

- **Eventi come Fonte di Verità**: Ogni operazione (es. acquisto, registrazione prodotto) genera un evento che viene salvato. Questo permette di ricostruire lo stato del magazzino in qualsiasi momento, un principio chiave anche per il nostro carrello della spesa.
- **Aggregate per la Logica di Business**: È probabile che il progetto utilizzi aggregate per gestire la logica di business, decidendo quali eventi generare in risposta a comandi come `product:purchase`.
- **Proiezioni per Query**: Gli elenchi generati da comandi come `product:list` suggeriscono l'uso di proiezioni o modelli di lettura ottimizzati, creati a partire dagli eventi.

**Lezione Appresa**: Questo approccio minimalista ci insegna che anche un sistema semplice può trarre vantaggio dall'Event Sourcing per tracciabilità e flessibilità. Possiamo applicare lo stesso principio al nostro caso d'uso `Shop`, concentrandoci su eventi chiave come `CartItemAdded`, `CartCheckedOut` e creando comandi da console per testare queste operazioni.

## Confronto con i Progetti Spatie

Rispetto ai progetti Spatie (`laravel-shop-main` e `laravel-shop-command-bus`) già analizzati, il repository di cnastasi è più didattico e meno complesso:

- **Semplicità**: Si concentra su un dominio ristretto (magazzino e ordini) con comandi base, mentre Spatie offre un sistema più completo per un carrello della spesa.
- **Obiettivo Educativo**: Il focus di cnastasi è insegnare i concetti di Event Sourcing, come dimostrato dal talk al Laravel Day 2023, mentre Spatie mira a fornire soluzioni pronte per l'uso.
- **Struttura**: Entrambi seguono i principi di Event Sourcing (eventi, aggregate, proiezioni), ma Spatie utilizza una struttura a `Domain` più organizzata.

**Lezione Appresa**: Per il nostro modulo `Activity`, possiamo adottare l'approccio educativo di cnastasi per creare prototipi o demo di Event Sourcing prima di scalare a una soluzione più strutturata come quella di Spatie.

## Applicazione al Caso d'Uso Shop

Integrando le lezioni dal repository di cnastasi, possiamo migliorare il nostro approccio al caso d'uso `Shop`:

- **Prototipazione Veloce**: Usare SQLite e configurazioni semplici per testare rapidamente nuove funzionalità del carrello della spesa basate su Event Sourcing.
- **Comandi Didattici**: Creare comandi da console non solo per operazioni amministrative, ma anche per scopi di apprendimento o dimostrazione, come `shop:demo-cart` per simulare un flusso completo di acquisto.
- **Focus su Eventi Chiave**: Identificare un set minimo di eventi per il carrello (es. `ItemAdded`, `ItemRemoved`, `CheckoutCompleted`) e costruire su questi, evitando complessità inutili nelle fasi iniziali.

## Conclusione

Il repository di cnastasi fornisce un'introduzione pratica e accessibile all'Event Sourcing con Laravel, dimostrando come applicare questi principi a un sistema di gestione del magazzino. Le sue lezioni sulla semplicità, i comandi da console e la configurazione rapida sono direttamente applicabili al nostro caso d'uso `Shop` nel modulo `Activity`. Integrando questi concetti con le strutture più avanzate dei progetti Spatie, possiamo sviluppare un sistema di carrello della spesa che sia allo stesso tempo educativo, scalabile e robusto.


<a id="events-8cb490ef50"></a>

## Eventi del Carrello della Spesa

Fonte `use_cases/shop/events.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Eventi del Carrello della Spesa"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "eventi del carrello della spesa activity"
~~~

</details>

# Eventi del Carrello della Spesa

## Introduzione

Gli eventi sono il cuore dell'Event Sourcing, rappresentando ogni modifica significativa allo stato del carrello della spesa. Questa sezione descrive gli eventi principali utilizzati nei progetti di Spatie.

## Eventi Principali

### Carrello

- **CartItemAdded**: Generato quando un articolo viene aggiunto al carrello. Contiene dettagli come ID articolo, quantità e prezzo.
- **CartItemRemoved**: Registra la rimozione di un articolo dal carrello.
- **CartCheckedOut**: Indica che il carrello è stato completato e pronto per diventare un ordine.

### Ordine

- **OrderPlaced**: Generato quando un carrello completato diventa un ordine.
- **OrderPaid**: Registra il pagamento di un ordine.
- **OrderShipped**: Indica che l'ordine è stato spedito.

### Pagamento

- **PaymentReceived**: Registra un pagamento ricevuto per un ordine.
- **PaymentFailed**: Indica il fallimento di un tentativo di pagamento.

## Ruolo degli Eventi

Gli eventi non solo tracciano le modifiche, ma guidano anche la logica di business. Ad esempio, un evento `CartCheckedOut` può triggerare la creazione di un ordine e la verifica dell'inventario. Questo approccio consente di mantenere un registro storico completo e di reagire a specifici cambiamenti di stato.


<a id="flusso-utente-f537e352ee"></a>

## Flusso Utente Shop Event Sourced

Fonte `use_cases/shop/flusso-utente.md`

# Flusso Utente Shop Event Sourced

## 1. Navigazione e Scoperta Prodotti
- L'utente esplora il catalogo (proiezione ottimizzata per la lettura).
- **Motivazione**: separazione tra dati di dominio e viste di lettura per performance.

## 2. Aggiunta al Carrello
- Comando: `AddProductToCart`
- Evento: `ProductAddedToCart`
- **Motivazione**: ogni azione è tracciata, il carrello è uno stream di eventi.
- **Esempio**:
```php
$cartAggregate->addProduct($productId, $qty);
```

## 3. Checkout
- Comando: `CheckoutCart`
- Evento: `OrderCreated`
- **Motivazione**: la creazione ordine è atomica, il carrello viene "consumato" e nasce un ordine.

## 4. Pagamento
- Comando: `PayOrder`
- Evento: `OrderPaid`
- **Motivazione**: separazione tra creazione ordine e pagamento, per gestire pagamenti asincroni o falliti.

## 5. Gestione Stato Ordine
- Eventi: `OrderCompleted`, `OrderCancelled`
- **Motivazione**: ogni stato è esplicito, ogni transizione è tracciata.

## 6. Notifiche e Reactors
- Reactor: invio email, aggiornamento inventario, notifiche push.
- **Motivazione**: separazione tra dominio e effetti collaterali.

## 7. Consultazione Storico
- Query: `GetOrderHistory`
- **Motivazione**: proiezioni ottimizzate per la UX, ricostruite dagli eventi.

## 8. Esempio di Flusso Completo
1. L'utente aggiunge 2 prodotti al carrello (2 eventi `ProductAddedToCart`)
2. Effettua il checkout (`OrderCreated`)
3. Paga l'ordine (`OrderPaid`)
4. L'ordine viene completato (`OrderCompleted`)
5. Riceve email di conferma (reactor)

## Alternative
- In un CRUD tradizionale, molte di queste azioni sarebbero update diretti su tabelle, senza storia né audit.
- Con event sourcing, ogni passaggio è tracciato e ricostruibile.


<a id="implementation-639f39b09f"></a>

## Implementazione di un Carrello della Spesa

Fonte `use_cases/shop/implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione di un Carrello della Spesa"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "implementazione di un carrello della spesa activity"
~~~

</details>

# Implementazione di un Carrello della Spesa

## Introduzione

Questa guida fornisce i passaggi per implementare un carrello della spesa basato su Event Sourcing, ispirandosi ai progetti di Spatie. L'obiettivo è creare un sistema tracciabile e scalabile per gestire ordini nel modulo `Activity`.

## Passaggi per l'Implementazione

### 1. Configurazione dell'Ambiente

- Installa il pacchetto `spatie/laravel-event-sourcing` nel tuo progetto Laravel.
- Configura il database per salvare gli eventi.

```bash
composer require spatie/laravel-event-sourcing
php artisan vendor:publish --provider="Spatie\EventSourcing\EventSourcingServiceProvider" --tag="migrations"
php artisan migrate
```

### 2. Definizione degli Eventi

Crea classi per ogni evento rilevante, come `CartItemAdded`, `CartItemRemoved`, `CartCheckedOut`. Questi eventi devono implementare `ShouldBeStored`.

```php
namespace App\Domain\Cart\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class CartItemAdded extends ShouldBeStored
{
    public function __construct(public string $cartUuid, public string $itemId, public int $quantity, public float $price)
    {
    }
}
```

### 3. Creazione dell'Aggregate Root

Definisci un aggregate per il carrello che gestisca i comandi e generi eventi.

```php
namespace App\Domain\Cart;

use Spatie\EventSourcing\AggregateRoots\AggregateRoot;
use App\Domain\Cart\Events\CartItemAdded;

class CartAggregate extends AggregateRoot
{
    public function addItem(string $itemId, int $quantity, float $price): self
    {
        $this->recordThat(new CartItemAdded($this->uuid(), $itemId, $quantity, $price));
        return $this;
    }
}
```

### 4. Gestione dei Comandi

Crea azioni o controller per gestire i comandi degli utenti, come aggiungere articoli al carrello.

```php
namespace App\Http\Controllers;

use App\Domain\Cart\CartAggregate;

class CartController
{
    public function addItem(Request $request)
    {
        $cart = CartAggregate::retrieve($request->user()->activeCartUuid);
        $cart->addItem($request->itemId, $request->quantity, $request->price);
        $cart->persist();
        return redirect()->back();
    }
}
```

### 5. Proiettori per le Query

Implementa proiettori per creare viste ottimizzate per le query, come il contenuto corrente del carrello.

```php
namespace App\Domain\Cart\Projectors;

use Spatie\EventSourcing\Projectors\Projector;
use App\Domain\Cart\Events\CartItemAdded;

class CartProjector implements Projector
{
    public function onCartItemAdded(CartItemAdded $event, string $aggregateUuid)
    {
        // Aggiorna il database o una vista per mostrare il carrello corrente
    }
}
```

### 6. Integrazione nel Modulo Activity

Adatta il carrello per tracciare ordini o acquisti specifici nel contesto sanitario, come forniture mediche.
- Modifica gli eventi per includere metadati rilevanti (es. categoria di fornitura).
- Usa i proiettori per creare report su ordini frequenti o budget spesi.

## Considerazioni

- **Performance**: Rigiocare molti eventi può rallentare il sistema; considera snapshot per aggregate complessi.
- **Scalabilità**: Usa code per gestire eventi asincroni come notifiche o aggiornamenti di inventario.
- **Tracciabilità**: Assicurati che ogni evento sia significativo per mantenere un audit trail chiaro.


<a id="index-80d6835213"></a>

## Carrello della Spesa con Event Sourcing

Fonte `use_cases/shop/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Carrello della Spesa con Event Sourcing"
type: index
status: draft
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "carrello della spesa con event sourcing activity"
~~~

</details>

# Carrello della Spesa con Event Sourcing

## Introduzione

Questo caso d'uso esplora l'implementazione di un carrello della spesa utilizzando Event Sourcing in Laravel, basandosi sui progetti di Spatie. L'obiettivo è analizzare come l'Event Sourcing può essere applicato per gestire lo stato di un carrello della spesa, tracciando ogni modifica attraverso eventi.

I progetti analizzati sono:
- **Laravel Shop Main** (``): Un'applicazione di riferimento per dimostrare il potere dell'Event Sourcing, con un carrello della spesa di base.
- **Laravel Shop Command Bus** (``): Un pacchetto che fornisce un'implementazione più strutturata del carrello con Event Sourcing.

## Obiettivo

L'obiettivo di questa documentazione è comprendere come l'Event Sourcing può essere utilizzato per gestire un carrello della spesa, con particolare attenzione a:
- Tracciabilità completa delle modifiche allo stato del carrello.
- Separazione della logica di business attraverso eventi e aggregate.
- Applicazione di questi concetti al modulo `Activity` per possibili use case come la gestione di ordini o acquisti.

## Struttura della Documentazione

- **Architettura**: Descrive la struttura di base dei progetti e come l'Event Sourcing è implementato.
- **Eventi**: Elenca gli eventi principali utilizzati per gestire il carrello.
- **Implementazione**: Guida pratica per implementare un carrello della spesa ispirato a questi progetti.
- **Confronto**: Analisi comparativa tra i due approcci di Spatie.

## Rilevanza per il Modulo Activity

Un carrello della spesa basato su Event Sourcing può essere adattato per gestire ordini o acquisti nel contesto del modulo `Activity`, ad esempio per tracciare forniture mediche o servizi acquistati da pazienti o strutture sanitarie.


<a id="introduzione-58688fde49"></a>

## Introduzione: Lo Shop Event Sourced Definitivo

Fonte `use_cases/shop/introduzione.md`

# Introduzione: Lo Shop Event Sourced Definitivo

## Visione e Filosofia

Costruire uno shop moderno non significa solo gestire prodotti e ordini, ma progettare un sistema che sia:
- **Auditabile**: ogni azione è tracciata, ogni stato è ricostruibile.
- **Estendibile**: ogni dominio (carrello, ordine, pagamento, inventario) è modulare e isolato.
- **Zen**: il codice è semplice, leggibile, ogni modulo fa una cosa sola e bene.
- **Politica della Trasparenza**: nessun dato viene perso, ogni cambiamento è un evento.
- **Religione della Separazione**: scrittura e lettura sono mondi separati (CQRS), la logica di business è nel dominio, la persistenza è un dettaglio.

## Perché Event Sourcing?
- **Storia completa**: puoi rispondere a "perché questo ordine è stato cancellato?".
- **Rollback e replay**: puoi correggere bug senza perdere dati.
- **Nuove proiezioni**: puoi aggiungere report, dashboard, viste senza cambiare la logica di business.

## Perché CQRS?
- **Performance**: letture ottimizzate, scritture atomiche.
- **Scalabilità**: puoi scalare lettura e scrittura separatamente.
- **Chiarezza**: ogni comando è un'intenzione esplicita, ogni query è una domanda chiara.

## Perché DDD?
- **Ubiquitous Language**: il codice parla il linguaggio del business.
- **Bounded Context**: ogni sottodominio (Order, Cart, Product, Payment) è autonomo.
- **Testabilità**: ogni regola è isolata e testabile.

## Obiettivo di questa documentazione
Questa guida non si limita a confrontare due progetti, ma spiega come **progettare da zero** uno shop event sourced, illustrando ogni scelta, pattern, tecnologia, con esempi e motivazioni profonde. Non solo codice, ma anche filosofia, zen, e "religione" architetturale.


<a id="user-research-5e269cacf7"></a>

## Activity Module - User Research

Fonte `user-research.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module - User Research"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "activity module - user research activity"
~~~

</details>

# Activity Module - User Research

**Module:** Activity
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---

## Research Goals

1. Understand admin needs for activity visibility
2. Identify compliance requirements
3. Validate dashboard UX
4. Determine alert preferences

---

## Research Questions

| ID | Question | Priority |
|----|----------|----------|
| RQ1 | What activities do admins need to monitor? | P0 |
| RQ2 | How do admins currently investigate issues? | P0 |
| RQ3 | What compliance reports are required? | P1 |
| RQ4 | What alerts would be valuable? | P1 |

---

## Methodology

### User Interviews
- **Participants:** 8-10 admins
- **Duration:** 45 minutes
- **Format:** Video calls

### Surveys
- **Target:** 100+ admin users
- **Topics:** Activity needs, dashboard preferences

### Usability Testing
- **Scenarios:** Search activities, export data, set alerts
- **Participants:** 5-8 per round

---

## Participant Profiles

### Admin User
- **Role:** System administrator
- **Needs:** Audit trails, issue investigation
- **Frequency:** Daily

### Compliance Officer
- **Role:** Regulatory compliance
- **Needs:** Reports, data exports
- **Frequency:** Weekly/Monthly

### Security Analyst
- **Role:** Security monitoring
- **Needs:** Real-time alerts, anomaly detection
- **Frequency:** Daily

---

## Key Findings

### Finding 1: Search is Critical
Admins need powerful search to find specific activities quickly.

### Finding 2: Export Requirements
Compliance teams need flexible export options (CSV, PDF, JSON).

### Finding 3: Real-Time Value
Security teams value real-time activity feeds for monitoring.

### Finding 4: Retention Concerns
Legal teams need configurable retention periods.

---

## Recommendations

### Immediate
- Implement robust search with filters
- Add multiple export formats
- Create role-based views

### Short-Term
- Build alerting system
- Add compliance report templates
- Implement data retention policies

### Long-Term
- ML-powered anomaly detection
- Automated compliance reporting
- Advanced correlation analysis

---

*Last Updated: March 12, 2026*# User Research: Activity Module

## 🔬 Research Goals
Identify user needs for Activity functionality.


<a id="user-research-48c8d57f4a"></a>

## Activity Module - User Research

Fonte `user_research.md`

# Activity Module - User Research

**Module:** Activity
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---

## Research Goals

1. Understand admin needs for activity visibility
2. Identify compliance requirements
3. Validate dashboard UX
4. Determine alert preferences

---

## Research Questions

| ID | Question | Priority |
|----|----------|----------|
| RQ1 | What activities do admins need to monitor? | P0 |
| RQ2 | How do admins currently investigate issues? | P0 |
| RQ3 | What compliance reports are required? | P1 |
| RQ4 | What alerts would be valuable? | P1 |

---

## Methodology

### User Interviews
- **Participants:** 8-10 admins
- **Duration:** 45 minutes
- **Format:** Video calls

### Surveys
- **Target:** 100+ admin users
- **Topics:** Activity needs, dashboard preferences

### Usability Testing
- **Scenarios:** Search activities, export data, set alerts
- **Participants:** 5-8 per round

---

## Participant Profiles

### Admin User
- **Role:** System administrator
- **Needs:** Audit trails, issue investigation
- **Frequency:** Daily

### Compliance Officer
- **Role:** Regulatory compliance
- **Needs:** Reports, data exports
- **Frequency:** Weekly/Monthly

### Security Analyst
- **Role:** Security monitoring
- **Needs:** Real-time alerts, anomaly detection
- **Frequency:** Daily

---

## Key Findings

### Finding 1: Search is Critical
Admins need powerful search to find specific activities quickly.

### Finding 2: Export Requirements
Compliance teams need flexible export options (CSV, PDF, JSON).

### Finding 3: Real-Time Value
Security teams value real-time activity feeds for monitoring.

### Finding 4: Retention Concerns
Legal teams need configurable retention periods.

---

## Recommendations

### Immediate
- Implement robust search with filters
- Add multiple export formats
- Create role-based views

### Short-Term
- Build alerting system
- Add compliance report templates
- Implement data retention policies

### Long-Term
- ML-powered anomaly detection
- Automated compliance reporting
- Advanced correlation analysis

---

*Last Updated: March 12, 2026*


<a id="validation-28249010c9"></a>

## Validation

Fonte `validation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Validation"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "validation activity"
~~~

</details>

# Validation


<a id="workflows-56644bf197"></a>

## Workflows

Fonte `workflows.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Workflows"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "workflows activity"
~~~

</details>

# Workflows
