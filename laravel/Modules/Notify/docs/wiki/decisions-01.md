# decisions-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/adr/0000-template.md`

---
status: proposed            # proposed | accepted | rejected | deprecated | superseded by NNNN
date: YYYY-MM-DD
decision-makers:
created: 2026-11-23
updated: 2026-11-23
qmd: "0000 template adr MADR harness NNNN-slug"
---

<!-- File: docs/adr/NNNN-titolo-con-trattini.md · formato MADR breve (harness).
     Il basename DEVE iniziare con NNNN- (es. 0001-...). Eccezioni: README.md, INDEX.md, 0000-template.md.
     Scrivi un ADR solo se la decisione è difficile da invertire, sorprendente e frutto di un trade-off reale. -->

# <!-- Titolo: il problema risolto e la soluzione scelta -->

## Context and Problem Statement

<!-- 2-3 frasi. Chiudi con la domanda a cui la decisione risponde. -->

## Decision Drivers

- <!-- forza o vincolo che pesa sulla scelta -->

## Considered Options

- <!-- opzione 1 -->
- <!-- opzione 2 -->

## Decision Outcome

Scelta: **<!-- opzione -->**, perché <!-- driver che la giustifica -->.

### Consequences

- Buono, perché <!-- … -->
- Cattivo, perché <!-- … -->

### Confirmation

<!-- Come si controlla che il codice rispetti la decisione: un test, un controllo automatico, una voce di revisione. -->
<!-- Come si controlla che il codice rispetti la decisione: un test, un controllo automatico, una voce di revisione. -->


---

## Fonte: `docs/adr/0001-mail-delivery-outcomes-are-events.md`

---
title: "ADR — Gli esiti delle email sono un evento Laravel, non una scrittura nel modulo"
type: decision
status: accepted
module: Notify
tags: [adr, notify, mailjet, eventi, agnostico]
created: 2026-11-24
updated: 2026-11-26
related:
  - ../contracts/handle-mailjet-events-action.md
  - ../email/mailjet.md
qmd: "mail delivery outcomes are events esiti"
decision-makers: [team back office]
---

# ADR: gli esiti delle email sono un evento, non una scrittura nel modulo

## Contesto

- Un esito (consegnata, rimbalzata, spam, disiscrizione) ha senso solo nel dominio del progetto: un cliente con email non valida, una
  prenotazione la cui conferma non è arrivata.
- Notify è condiviso tra progetti e non conosce quei modelli. `X-MJ-CustomID` e `X-MJ-EventPayload`, impostati dal Mailable, tornano
  uguali nel webhook (`docs/email/mailjet.md`).
- Domanda: dove finisce un esito ricevuto dal fornitore?

## Driver della decisione

- Notify non conosce i modelli di dominio dei progetti che lo usano: una tabella di esiti
  dentro il modulo sarebbe un dato orfano.
- Il webhook deve restare leggero e non bloccare il fornitore: nessuna scrittura DB.

## Alternative scartate

- Tabella degli esiti nel modulo: dati personali conservati senza che il modulo sappia per quanto e perché; e il progetto dovrebbe
  comunque ricollegarli al suo dominio.
- Aggiornare direttamente i modelli del progetto: Notify dipenderebbe dai moduli di dominio.

- Notify non conosce i modelli di dominio dei progetti che lo usano: una tabella di esiti dentro il modulo sarebbe un dato orfano.
- Il webhook deve restare leggero e non bloccare il fornitore: nessuna scrittura DB.

## Decisione

- `HandleMailjetEventsAction` traduce ogni evento in `Datas\MailDeliveryEventData` (`provider`, `type`, `email`, `at`, `messageId`,
  `customId`, `payload`, `reason`, `permanent`, `raw`) e lancia `Events\MailDeliveryEventReceived`.
- Il modulo non scrive nulla: il progetto ascolta l'evento e decide. Gli esiti definitivi finiscono anche in `Log::warning`.
- Il formato è indipendente dal fornitore (`provider`): un altro fornitore aggiunge un'Action che produce lo stesso Data.

## Alternative scartate

- Tabella degli esiti nel modulo: dati personali conservati senza che il modulo sappia per quanto e perché; e il progetto dovrebbe
  comunque ricollegarli al suo dominio.
- Aggiornare direttamente i modelli del progetto: Notify dipenderebbe dai moduli di dominio.

## Conseguenze

- Pro: modulo agnostico; il progetto usa `customId`/`payload` per ritrovare il suo record.
- Contro: senza un listener gli esiti si perdono (resta solo il log dei definitivi); nessuna deduplica degli eventi ritrasmessi.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Notify/tests --group=NOTIFY-MAILJET-INV-2` (`tests/Feature/MailjetEventsWebhookTest.php`, `Event::fake`): fallisce se gli eventi validi non diventano `MailDeliveryEventReceived` con i campi attesi; `--group=NOTIFY-MAILJET-INV-3` fallisce se `permanent` è sbagliato.
- Review: `cd laravel && rg -n '(::create\(|->save\(|->update\(|DB::)' Modules/Notify/app/Actions/Mail/Mailjet/HandleMailjetEventsAction.php` non deve trovare nulla (verificato il 2026-11-26: nessuna scrittura in `HandleMailjetEventsAction.php`).
- Nessuna conferma automatica che gli eventi ritrasmessi non vengano deduplicati; è il contro dichiarato in Conseguenze.

## Verifica

- `vendor/bin/pest Modules/Notify/tests --group=NOTIFY-MAILJET-INV-2` (`tests/Feature/MailjetEventsWebhookTest.php`, `Event::fake`): fallisce se gli eventi validi non diventano `MailDeliveryEventReceived` con i campi attesi. Solo revisione: nessun `Model::create`/`save` in `app/Actions/Mail/Mailjet/HandleMailjetEventsAction.php`.

## Stato attuale

Il codice segue la decisione dal 2026-11-26; la verifica Pest è in corso di completamento.


---

## Fonte: `docs/adr/0002-notify-config-is-centralized.md`

---
title: "ADR — Configurazione Notify centralizzata"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
issues: []
module: Notify
qmd: "notify adr configurazione centralizzata contesto driver decisione alternative scartate conseguenze conferma"
decision-makers: [team back office]
---

# ADR — Configurazione Notify centralizzata

## Contesto

Notify ha tre origini di configurazione (lette nel codice il 2026-11-26):

- il file del modulo `Modules/Notify/config/notify.php`, montato come `notify.notify.<chiave>` (per esempio `notify.notify.inbound_token`, `notify.notify.mailjet_webhook_token`, `notify.notify.mail_dns`; `notify.inbound_token` non esiste), con `Env::get` al posto di `env()`;
- `laravel/config/notify-env.php`, dove `env()` è ammesso, che `NotifyServiceProvider::register()` (riga 30, trait `MergesNotifyConfigFromEnv`) fonde in `notify.notify.company|email|paths`, `notify.config.*` (layout mail) e `notify.sms|whatsapp|telegram.*`;
- le impostazioni per installazione: `Datas/NotifyConfigData` legge il file tenant `notify` (`NotifyConfigData::tenantConfigName()`), cioè `laravel/config/local/fixcity/notify.php`, che in FixCity **non esiste**: valgono i default (pulizia dei log disattiva, 30 giorni, lotti da 1000, si tengono i falliti, `fcm_url` di Google).

Le credenziali dei fornitori sono lette dalle Action con `config()` da `services.*` (telegram, twilio, vonage, facebook, 360dialog, netfun), `esendex.*` e `sms.drivers.*`; `laravel/config/local/fixcity/services.php` (tenant) sovrascrive `services`.

Domanda: da dove legge un segreto o un parametro un'Action di Notify, e dove si può chiamare `env()`?

## Driver della decisione

- `env()` fuori da `config/` non funziona con `config:cache`; la regola Larastan `noEnvCallsOutsideOfConfig` lo vieta (commento in `Modules/Notify/config/notify.php`).
- Un modulo condiviso non porta i default di un progetto preciso (`default_from_address`: `noreply@localhost`, commento alla riga 51 di `Modules/Notify/config/notify.php`).
- Alcune impostazioni cambiano per installazione e si modificano dal pannello (`SettingPage`) senza toccare `.env`.
- I segreti dei fornitori non devono diventare un campo modificabile o salvabile.

## Alternative scartate

- `env()` dentro le Action, i provider o le view: smette di funzionare con la configurazione in cache e sparge i segreti in file diversi.
- Un solo file di configurazione del modulo con `env()`: la regola Larastan ammette `env()` solo in `laravel/config` (commento in `Modules/Notify/config/notify.php`), per questo esiste `notify-env.php`.
- I segreti dentro `NotifyConfigData` (impostazioni modificabili dal pannello): resterebbero visibili e salvati; il test «the secret fcm server key is never a property» lo impedisce.

## Decisione

`env()` vive solo nei file di `laravel/config` (`notify-env.php`) e il config del modulo usa `Env::get`; `NotifyServiceProvider` fonde `notify-env` nelle chiavi `notify.*` (`mergeNotifyModuleConfigFromEnv`). Le impostazioni per installazione passano da `NotifyConfigData` (tenant), i segreti no. Le Action e i canali leggono con `config()`.

## Conseguenze

- La configurazione è cacheabile e `env()` non compare fuori da `config/`.
- Il prefisso doppio `notify.notify.` è facile da sbagliare: la chiave sbagliata dà `null` e il webhook risponde 401 per tutti (fail-closed, ADR 0004).
- Debito: provider e Action leggono da più chiavi (`services.*`, `esendex.*`, `sms.drivers.*`, `notify.*`); l'adapter `NotifyConfigData` copre solo pulizia dei log e `fcm_url`.
Notify carica la configurazione tramite il suo adapter centralizzato e lascia ai provider solo il comportamento di consegna. Le configurazioni sensibili e variabili per ambiente devono essere gestite centralmente per evitare `env()` sparsi e configurazioni divergenti.

## Driver della decisione

- Evitare `env()` sparsi e configurazioni divergenti.
- Le tre origini di configurazione sono: il file del modulo `Modules/Notify/config/notify.php` (es. `notify.notify.inbound_token`, `notify.notify.mailjet_webhook_token`), il file `laravel/config/notify-env.php` (con `env()`), e le impostazioni per installazione lette da `Datas/NotifyConfigData` (file tenant `notify` in `laravel/config/local/fixcity/notify.php`).
- Le credenziali dei fornitori sono lette dalle Action con `config()` da `services.*` (telegram, twilio, vonage, facebook, 360dialog, netfun), `esendex.*` e `sms.drivers.*`, e da `notify.*` per i valori specifici del modulo.

## Decisione

Notify carica la configurazione tramite il suo adapter centralizzato e lascia ai provider solo il comportamento di consegna. La configurazione è cacheabile e verificabile; ogni nuovo canale deve passare dal contratto Notify.

## Alternative scartate

- Leggere segreti direttamente da provider o view.
- Configurare singolarmente ogni provider con `env()` sparsi nel codice.

## Conseguenze

La configurazione è cacheabile e verificabile; ogni nuovo canale deve passare dal contratto Notify. Il codice segue la decisione dal 2026-11-26.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Notify/tests/Unit/Datas/NotifyConfigDataTest.php`: fallisce se i default di `NotifyConfigData` cambiano, se il file tenant `notify` non li sovrascrive o se un segreto diventa una proprietà.
- Review ripetibile: `cd laravel && rg -n 'env\(' Modules/Notify/app Modules/Notify/config --glob '*.php'` deve trovare solo commenti (il 2026-11-26: `config/notify.php:10` e `Providers/Concerns/MergesNotifyConfigFromEnv.php:12`).

## Verifica

- `vendor/bin/pest Modules/Notify/tests/Unit/Datas/NotifyConfigDataTest.php`: fallisce se i valori di `NotifyConfigData` non arrivano dal file di configurazione del tenant o se i default cambiano.
- `cd laravel && rg -n 'env\(' Modules/Notify/app Modules/Notify/config --glob '*.php'` deve trovare solo commenti (il 2026-11-26: `config/notify.php:10` e `Providers/Concerns/MergesNotifyConfigFromEnv.php:12`).

## Stato attuale

Il codice segue la decisione solo in parte (lettura del 2026-11-26, Pest non eseguito):

- Telegram ha il token definito due volte: `laravel/config/notify-env.php:143` (`notify.telegram.drivers.official.token`, fuso in `notify.telegram.*`) e `laravel/config/local/fixcity/services.php:33` (`services.telegram.token`); le tre Action Telegram leggono solo `services.telegram.token` (`Actions/Telegram/Send*TelegramAction.php:48`).
- Il default dell'indirizzo mittente è contraddetto: `Modules/Notify/config/notify.php:52` ha `noreply@localhost` (il commento dice che il vecchio `noreply@fixcity.eu` è stato tolto), ma `laravel/config/notify-env.php:18` lo ripropone e `mergeNotifyCompanyConfig` lo scrive sempre su `notify.notify.email.default_from_address`: in pratica vince `noreply@fixcity.eu`.
- La regola `larastan.noEnvCallsOutsideOfConfig` è commentata in `laravel/phpstan.neon:27` e non compare in `laravel/phpstan-strict.neon`: la versione precedente di questo ADR la dava per attiva.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Notify/tests/Unit/Datas/NotifyConfigDataTest.php`: fallisce se i default di `NotifyConfigData` cambiano, se il file tenant `notify` non li sovrascrive o se un segreto diventa una proprietà.
- Review ripetibile: `cd laravel && rg -n 'env\(' Modules/Notify/app Modules/Notify/config --glob '*.php'` deve trovare solo commenti (il 2026-11-26: `config/notify.php:10` e `Providers/Concerns/MergesNotifyConfigFromEnv.php:12`).
- Nessuna conferma automatica che le Action leggano dalle stesse chiavi di configurazione; proposta: riattivare `larastan.noEnvCallsOutsideOfConfig` in `laravel/phpstan.neon` e un test che scandisce i `config('…')` di `app/Actions`.
## Conclusione

La configurazione centralizzata è la base solida per la scalabilità del modulo Notify. Il debito residuo (letture multiple di chiavi di configurazione) deve essere risolto con refactoring mirato nei prossimi sprint.


---

## Fonte: `docs/adr/0003-notify-owns-delivery-contract.md`

---
title: "ADR — Notify possiede il contratto di delivery"
type: decision
status: accepted
date: 2026-11-23
decision-makers: [Notify module owner]
created: 2026-11-23
updated: 2026-11-26
module: Notify
qmd: "notify adr owns delivery contract contratto consegna orchestrazione eventi stati notification provider driver alternative scartate conseguenze conferma"
---

# Notify centralizza template e consegna delle notifiche

## Contesto

L'invio richiede ricerca del template attivo, compilazione dei dati, selezione dei
canali e gestione degli esiti. `SendNotificationAction` concentra l'orchestrazione
e implementa i canali `mail`, `database` e `sms`; `SendNotificationToRecipientAction`
offre un invio diretto con validazione dell'indirizzo. Il modulo non espone una UI
web nelle proprie route: l'API contiene endpoint tecnici per inbound e provider.

Gli altri moduli usano i contratti Notify senza riimplementare la consegna.

## Driver della decisione

- un solo punto per template, dati, canali ed error handling;
- supporto a più canali senza duplicare l'orchestrazione nei consumer;
- esecuzione in coda tramite `QueueableAction`;
- separazione tra pannello Filament ed endpoint tecnici dei provider.

## Alternative scartate

- Far possedere la consegna all'app ospite o ai singoli provider.
- Duplicare la logica di consegna in ogni modulo.
- Chiamare SDK dei provider direttamente nei moduli di dominio: duplicherrebbe
  template, validazione e gestione degli errori.
- Mettere l'invio nelle view o in controller web generici: legherebbe la consegna
  alla presentazione.
- Modellare ogni canale come flusso autonomo senza Action centrale: impedirebbe di
  riusare selezione del template e dei canali.

## Decisione

Notify **possiede l'orchestrazione della consegna**: le Actions caricano e compilano
il template, scelgono i canali supportati e delegano l'invio al meccanismo appropriato.
`routes/web.php` non aggiunge UI; `routes/api.php` espone solo endpoint tecnici per
eventi inbound e callback dei provider.

## Conseguenze

- Buono, perché i consumer invocano un contratto operativo comune.
- Buono, perché un fallimento di un canale viene registrato (`Log::error`) senza interrompere gli altri canali selezionati (`SendNotificationAction::handle`, `try/catch` per canale).
- Cattivo, perché un nuovo canale richiede modifica all'Action e verifica del provider.
- Cattivo, perché gli endpoint inbound devono restare protetti da token e controlli (ADR 0004).
- Debito: l'isolamento dei canali non ha un test (NOTIFY-SEND-INV-3); i vecchi contratti duplicati vanno migrati.

## Stato attuale

Il codice segue la decisione; due test citati dalla versione precedente non provano più nulla (lettura del 2026-11-26, Pest non eseguito):

- `tests/Unit/Actions/SendNotificationActionTest.php` («returns false when template should not send», riga 94; «dispatches database notification from template channels», riga 115) si aspetta `false`/`true`, ma `SendNotificationAction::handle()` ritorna `?Notification` (`null` se il template non va inviato, il modello salvato per il canale `database`): i due test sono obsoleti.
- `tests/Unit/Actions/SendNotificationFlowTest.php` prova quasi solo query sul modello e un mock di `handle`; l'unico controllo reale è il template assente.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Notify/tests --group=NOTIFY-SEND-INV-1` (`NotificationManagerTest.php`, «throws exception when template not found»): fallisce se un template assente non lancia `NotificationTemplateNotFoundException`.
- `cd laravel && vendor/bin/pest Modules/Notify/tests/Unit/NotifyHighestMissCoverageTest.php --filter 'SendNotificationAction handle works with sqlite notify schema'`: canale `mail` che ritorna `null` e invia una `GenericNotification`.
- `cd laravel && vendor/bin/pest Modules/Notify/tests --group=NOTIFY-RECIPIENT-INV-1` (e `-2`, `-3`): invio a destinatario con validazione dell'indirizzo (`SendNotificationToRecipientActionTest.php`).
- Confine HTTP, review ripetibile: `cd laravel && rg -n '^Route::' Modules/Notify/routes/web.php` non deve trovare nulla; `Modules/Notify/routes/api.php` ha solo `/inbound/{provider}/{token}` e `/notify/mailjet/events/{token}`.
- Nessuna conferma automatica per l'isolamento dei canali (NOTIFY-SEND-INV-3, non dimostrato); proposta: un test con tre canali di cui uno fallisce.


---

## Fonte: `docs/adr/0004-webhooks-authenticate-with-a-token-in-the-path.md`

---
title: "ADR — I webhook in ingresso si autenticano con un token segreto nel percorso"
type: decision
status: accepted
module: Notify
tags: [adr, notify, webhook, mailjet, inbound, sicurezza]
created: 2026-11-24
updated: 2026-11-26
module: Notify
qmd: "webhooks authenticate with token path webhook"
decision-makers: [team back office]
related:
  - ../contracts/handle-mailjet-events-action.md
  - ../contracts/process-inbound-mail-action.md
  - ../email/mailjet.md
qmd: "webhooks authenticate with token path webhook"
decision-makers: [team back office]
---

# ADR: i webhook in ingresso si autenticano con un token segreto nel percorso

## Contesto

- Notify riceve chiamate da fornitori email: esiti Mailjet (`POST /api/notify/mailjet/events/{token}`) e posta in arrivo da Postmark,
  Mailgun o MIME grezzo (`POST /api/inbound/{provider}/{token}`), rotte in `routes/api.php`, senza sessione né utente.
- I fornitori si configurano con un solo URL nel loro pannello; il modulo gira in più progetti e non può dipendere dal meccanismo di
  firma di ciascun fornitore.
- Mailjet riprova ogni 30 secondi per 24 ore una risposta non 200 e poi sospende l'URL (`docs/email/mailjet.md`).
- Domanda: come si rifiutano le chiamate false senza perdere quelle vere?

## Driver della decisione

- Un solo URL da configurare nel pannello del fornitore: niente header o firma aggiuntivi.
- L'installazione deve poter vivere senza segreto configurato senza accettare tutto: fail-closed.
- Un errore 4xx non deve far sospendere l'URL Mailjet dopo 24 ore di retry.

## Alternative scartate

- Verifica della firma di ogni fornitore: un'implementazione per fornitore, e non tutti la offrono nello stesso modo.
- Basic Auth o header personalizzato: non tutti i pannelli permettono di impostarli; il percorso sì.
- Lista di IP del fornitore: cambiano senza preavviso e non distinguono due account dello stesso fornitore.
- Rispondere 4xx agli eventi sconosciuti: con Mailjet porta alla sospensione dell'URL.

## Decisione

- Il segreto sta nel percorso: `notify.notify.mailjet_webhook_token` (`MAILJET_WEBHOOK_TOKEN`) e `notify.notify.inbound_token`
  (`MAIL_INBOUND_TOKEN`), `config/notify.php`.
- Confronto con `hash_equals`; token non configurato o vuoto = **401 per tutti** (un'installazione senza segreto non accetta nulla).
- Superato il token, il webhook Mailjet risponde 200 anche a eventi sconosciuti o malformati (li salta): un errore non deve far sospendere
  l'URL. Il webhook inbound risponde 422 solo a un payload che non sa leggere.

## Alternative scartate

- Verifica della firma di ogni fornitore: un'implementazione per fornitore, e non tutti la offrono nello stesso modo.
- Basic Auth o header personalizzato: non tutti i pannelli permettono di impostarli; il percorso sì.
- Lista di IP del fornitore: cambiano senza preavviso e non distinguono due account dello stesso fornitore.
- Rispondere 4xx agli eventi sconosciuti: con Mailjet porta alla sospensione dell'URL.

## Conseguenze

- Pro: un solo meccanismo, configurabile per installazione, senza dipendenze.
- Contro: il token finisce nei log di accesso del server e del fornitore; ruotarlo vuol dire cambiare l'URL nel pannello.
- Debito: nessun limite di frequenza sulle due rotte.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Notify/tests --group=NOTIFY-MAILJET-INV-1` e `--group=NOTIFY-INBOUND-INV-1`: falliscono se un token errato, mancante o non configurato passa (`MailjetEventsWebhookTest.php`, `InboundMailWebhookTest.php`).
- `--group=NOTIFY-MAILJET-INV-4`: fallisce se un evento sconosciuto non riceve 200.
- Nessuna conferma automatica per il 422 dell'inbound (NOTIFY-INBOUND-INV-4, non dimostrato) né per l'assenza di un limite di frequenza; review ripetibile: `cd laravel && rg -n 'throttle' Modules/Notify/routes Modules/Notify/app/Providers bootstrap/app.php` non trova nulla (2026-11-26).
- Review ripetibile: `cd laravel && rg -n 'throttle' Modules/Notify/routes Modules/Notify/app/Providers bootstrap/app.php` non trova nulla (2026-11-26).
- Verifica aggiuntiva: `vendor/bin/pest Modules/Notify/tests --group=NOTIFY-MAILJET-INV-1` e `--group=NOTIFY-INBOUND-INV-1` falliscono se un token errato o mancante passa.

## Stato attuale

Il codice segue la decisione dal 2026-11-26; Nessuna conferma automatica per il 422 dell'inbound (NOTIFY-INBOUND-INV-4, non dimostrato) né per l'assenza di un limite di frequenza.


---

## Fonte: `docs/adr/0005-contracts-use-contract-suffix-not-interface.md`

---
title: "ADR — I contratti Notify finiscono in Contract, mai in Interface"
type: decision
status: accepted
date: 2026-12-10
decision-makers: [Notify module owner]
created: 2026-12-10
updated: 2026-12-10
qmd: "notify contratti Contract mai Interface TelegramProviderActionContract WhatsAppProviderActionContract NotificationDispatcherContract suffisso naming psr"
module: Notify
---

# I contratti Notify finiscono in `Contract`, mai in `Interface`

## Context and Problem Statement

Il prompt `docs/prompts/01.md` segnala l'errore: `Modules\Notify\Contracts\TelegramProviderActionInterface` è sbagliato, `TelegramProviderActionContract` è corretto. In `app/Contracts/` coesistevano tre coppie di interfacce gemelle con la stessa firma: `TelegramProviderAction{Interface,Contract}`, `WhatsAppProviderAction{Interface,Contract}`, `NotificationDispatcher{Interface,Contract}`. Le Factory e le Action Telegram/WhatsApp avevano marker di conflitto aperti (`HEAD` = `*Interface`, `laraxot/dev` = `*Contract`).

## Decision Drivers

- La regola è già decisa dall'[ADR Xot 0046](../../../Xot/docs/adr/0046-contracts-suffix-contract-not-interface.md): un patto di dominio si chiama `<Nome>Contract` e vive in `app/Contracts/`; mai `<Nome>Interface`, mai `app/Interfaces/`.
- PSR-1/PSR-12 non impongono alcun suffisso per le interfacce: `Interface` è una convenzione (stile Symfony), non una regola PSR. La parola chiave `interface` è già nel codice: il nome deve descrivere il **patto** (chi implementa promette `execute(TelegramData): array`), non il costrutto del linguaggio.
- Due interfacce con la stessa firma e nomi diversi **non sono intercambiabili in PHP**: una classe che implementa l'una non soddisfa un type-hint sull'altra. Tenere entrambi i duplicati rompe `TelegramActionFactory`/`WhatsAppActionFactory` e i type-hint delle Action.
- Coerenza con tutto il codebase Laraxot: `UserContract`, `ModelContract`, `SchedaContract`, `SmsActionContract`.

## Considered Options

- **Tenere entrambi i nomi** (`*Interface` come alias): in PHP sono due tipi distinti, non un alias; rompe type-hint e factory (stato prima del fix).
- **Suffisso `Interface` ovunque**: contrario all'ADR Xot 0046 e alla convenzione consolidata del codebase.
- **Rinominare in `*Contract` anche le interfacce di librerie esterne** (`Psr\Log\LoggerInterface`, Symfony `TransportInterface`, Spatie `MailTemplateInterface`): sono contratti di terzi, non patti del modulo; restano invariate.
- **Un solo nome `*Contract` per patto, i gemelli `*Interface` eliminati.**

## Decision Outcome

Chosen option: "un solo nome `*Contract` per patto, i gemelli `*Interface` eliminati", because è l'unica che rende factory e Action concordi sullo stesso tipo PHP ed è la regola già fissata dall'ADR Xot 0046 per tutto il codebase.

- `Modules\Notify\Contracts\TelegramProviderActionContract`, `WhatsAppProviderActionContract`, `NotificationDispatcherContract` sono gli unici contratti provider/dispatcher di Notify; i gemelli `*Interface` sono eliminati (lo storico è git).
- Factory (`TelegramActionFactory`, `WhatsAppActionFactory`) e Action (`Send*TelegramAction`, `Send*WhatsAppAction`) usano solo i nomi `*Contract` in `use`, `implements`, type-hint e docblock, con `@see` all'ADR Xot 0046.
- Eccezione confermata: le interfacce di **capacità** senza suffisso in `app/Contracts/` (`CanReceivePushNotifications`, `MobilePushNotification`) restano nell'allowlist chiusa della guardia Pest in attesa del rename #987; ogni nuova interfaccia senza `Contract` fa fallire il test.

### Consequences

- Good, because un patto = un nome = un file: factory e Action concordano, i type-hint non si spaccano più.
- Good, because la guardia `ContractsUseContractSuffixTest` (gruppo `NOTIFY-CONTRACT-NAMING-INV-1`) rende la regola verificabile ai merge successivi.
- Bad, because chi aveva importato `*Interface` in codice esterno non versionato deve migrare (nessuno nel monorepo, verificato con `rg`).
- Neutral, because il debito residuo fuori da Notify (ADR Xot 0046) — `Pdnd` (`AnprRequestInterface`, `AnprServiceInterface`), `Activity` (`ActivityRecorderInterface`), `Job` (`TaskInterface`) — si migra nelle story dei moduli owner.

### Confirmation

- `rg -n '^\s*interface\s+\w+Interface\b' laravel/Modules/Notify/app --glob '*.php'` → atteso vuoto.
- `cd laravel && vendor/bin/pest Modules/Notify/tests/Unit/Contracts/ContractsUseContractSuffixTest.php --group=NOTIFY-CONTRACT-NAMING-INV-1` → fallisce se un `*Interface` ricompare o se un duplicato viene reintrodotto.
- `cd laravel && vendor/bin/phpstan analyse Modules/Notify` → 0 errori sui file toccati.
- Story BMAD: [0114](../bmad/stories/0114-contract-suffix-not-interface-fix.story.md).


---

## Fonte: `docs/adr/0006-test-cluster-sends-synchronously-from-enums.md`

---
title: "ADR — Il cluster Test ha una pagina per canale, invia in modo sincrono e sceglie mailer/driver da enum"
type: decision
status: "accepted"
date: 2026-12-11
created: 2026-12-11
updated: 2026-12-11
decision-makers: [Marco Sottana]
module: Notify
qmd: "adr notify cluster test sincrono MailerEnum SmsDriverEnum send email send sms mailtrap redirect pagine legacy"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/423"
  - "https://github.com/laraxot/base_techplanner_fila5/issues/424"
  - "https://github.com/laraxot/base_techplanner_fila5/issues/425"
---

# Il cluster Test: una pagina per canale, invio sincrono, mailer e driver da enum

## Context and Problem Statement

Il cluster `Test` di Notify serve a **provare e migliorare** i canali di consegna. Aveva sei
pagine email/SMS sovrapposte (`SendEmail`, `SendEmailPage`, `SendAwsEmailPage`,
`SendSpatieEmailPage`, `TestSmtpPage`, `SendSmsPage`, `SendNetfunSmsPage`), ognuna con un
proprio form e una propria lista di provider scritta a mano. Le pagine passavano da
notifiche `ShouldQueue`: senza queue worker l'invio restava in `jobs` e la pagina mostrava
comunque «successo» (#423). Il mailer `mailtrap` scelto in `.env` non esisteva in
`config/mail.php`. Come deve essere fatta una pagina di prova perche' dica la verita'?

## Decision Drivers

- Una prova deve mostrare l'esito reale (accettato dal server, o l'errore del trasporto).
- Una sola lista di mailer / driver SMS, tipizzata, condivisa da UI e codice di consegna.
- I contenuti passano da spatie/laravel-database-mail-templates (decisione di progetto).
- Gli URL esistenti (segnalibri, documentazione) non devono rompersi; nessun file cancellato.

## Considered Options

- Status quo: pagine separate, invio in coda, liste provider nei form.
- Avviare un worker e lasciare le pagine in coda: l'esito arriverebbe solo nei log.
- **Una pagina per canale (`SendEmail`, `SendSms`) con Action sincrone, `MailerEnum` e
  `SmsDriverEnum` come unica fonte, vecchie pagine ridotte a redirect.**

## La regola

**Un canale = una pagina `Send{Canale}` nel menu** (`SendEmail`, `SendSms`, `SendTelegram`,
`SendWhatsApp`, `SendSlack`, `SendPushNotification`). La pagina:

1. invia tramite un'Action sincrona (`Send*NowAction`), mai `->notify()` / `Notification::route()`;
2. sceglie provider/driver da un enum che e' anche la mappa delle Action (`actionClass()`);
3. mostra l'esito vero: risposta del provider o `Classe: messaggio` (trait `ReportsSendOutcome`);
4. ha un'icona di navigazione reale e diversa dagli altri canali.

Ogni altra classe nel cluster e' un redirect (`RedirectsToCanonicalPage`) alla pagina del suo canale.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Scelta: **pagina per canale + Action sincrone + enum**, perche' e' l'unica opzione in cui
la pagina riporta l'esito del provider e in cui aggiungere un mailer/driver e' un solo case.

- `MailerEnum` (`smtp`, `mailtrap`, `mailjet`, `mailgun`, `ses`, `postmark`, `resend`, `sendmail`,
  `log`, `custom-smtp`): `missingConfiguration()` elenca le variabili `.env` mancanti con il nome
  ufficiale del provider, mai i valori (ADR [0007](decisions-01.md));
  la select le segnala con «non configurato». `custom-smtp` sostituisce `TestSmtpPage`.
- `SmsDriverEnum` con tutti i driver e `actionClass()`: `SmsActionFactory` non ha piu' una
  mappa propria.
- `SendMailTemplateNowAction` / `SendSmsNowAction`: costruiscono il messaggio come la
  produzione (`RecordNotification::toMail()`, `SpatieEmail::buildSms()`) e lo inviano
  senza coda; le pagine mostrano `Classe: messaggio` in una notifica persistente.
- Le pagine legacy usano il trait `RedirectsToCanonicalPage`: fuori menu, slug invariato,
  redirect con il parametro preselezionato (`?mailer=ses`, `?mailer=custom-smtp`, `?driver=netfun`).
- Callout di diagnostica: mailer/driver di default, coda, job fermi, `.env` piu' recente
  della config in cache.
- Telegram e WhatsApp: `TelegramDriverEnum` (official, nutgram, botman) e `WhatsAppDriverEnum`
  (twilio, vonage, facebook, 360dialog) corrispondono alle Action esistenti; le factory
  risolvono da `actionClass()` e il default sta in `notify.<canale>.default`.
- Slack: `SendSlackNowAction` (Incoming Webhook o `chat.postMessage` con il bot token).
- Push: `SendFirebasePushNowAction` (FCM v1 via kreait), non la catena FCM legacy.
- `notify.sms.*` / `notify.whatsapp.*` sono esposti anche come `sms.*` / `whatsapp.*`
  (`MergesNotifyConfigFromEnv::mirrorChannelConfigToRoot`), le chiavi che le Action leggono.

### Consequences

- Buono, perche' l'utente vede subito se il messaggio e' partito e perche' no.
- Buono, perche' un nuovo provider si aggiunge in un case (config + label) e compare ovunque.
- Cattivo, perche' le pagine non provano il percorso *in coda*: quello dipende dal worker.
- Cattivo, perche' le classi legacy restano come stub (scelta: non cancellare file).

### Perche' la regola e' un test

Le copie (`SendTelegram`/`SendTelegramPage`, `SlackNotification`/`SlackNotificationPage`,
`SendPushNotification`/`...Page`, `SendFirebasePushNotificationPage`) sono sopravvissute perche'
nulla le vietava: una pagina vuota, una che diceva "inviata" senza inviare, enum con driver
senza Action e un test enum che non girava. Una regola solo scritta si dimentica: il test
`TestClusterCanonicalPagesTest` fallisce se una pagina nuova non e' ne' canonica ne' redirect.

### Confirmation

- `tests/Unit/Enums/MailerEnumTest.php` (ogni case esiste in `config/mail.php`, `mailtrap`
  usa `mailtrap-sdk`), `tests/Unit/Enums/SmsDriverEnumTest.php` (ogni driver → `SmsActionContract`).
- `tests/Feature/Actions/Mail/SendMailTemplateNowActionTest.php`,
  `tests/Feature/Actions/SMS/SendSmsNowActionTest.php` (sincrono, errori che risalgono).
- `tests/Unit/Architecture/TestClusterCanonicalPagesTest.php`: ogni pagina e' canonica o
  redirect fuori menu; le canoniche non accodano, mostrano l'errore, hanno icone reali e distinte.
- `tests/Unit/Enums/ChannelDriverEnumsMatchActionsTest.php`: enum ↔ Action in entrambe le
  direzioni per SMS, Telegram, WhatsApp; config `sms.*` letta dal modulo.
- `TestClusterAuthorizationTest.php` (solo super-admin).


---

## Fonte: `docs/adr/0007-mailer-env-names-from-official-docs.md`

---
title: "ADR — I nomi .env dei provider email vengono dalla documentazione ufficiale"
type: decision
status: "accepted"
date: 2026-12-11
created: 2026-12-11
updated: 2026-12-11
decision-makers: [Marco Sottana]
module: Notify
qmd: "adr notify RESEND_API_KEY RESEND_KEY POSTMARK_API_KEY MJ_APIKEY_PUBLIC MAILGUN_SECRET MAILTRAP_API_KEY nomi env ufficiali provider email MailerEnum requirements"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/426"
related:
  - ./0006-test-cluster-sends-synchronously-from-enums.md
  - ../manuals/configurazione-provider-email.md
---

# I nomi `.env` dei provider email vengono dalla documentazione ufficiale

## Context and Problem Statement

L'agente ha detto all'utente che in produzione «manca `RESEND_KEY`». Era falso: il nome ufficiale è
`RESEND_API_KEY` ([Resend – Laravel](https://resend.com/docs/send-with-laravel),
[Laravel 12 Mail](https://laravel.com/docs/12.x/mail#resend-driver)), e nel `.env` c'era già.
L'errore è grave: porta a cambiare segreti e configurazione di produzione per un problema che non esiste.

Il nome era stato dedotto da `config/services.php`, rimasto allo scheletro di Laravel 11, e non
dalla documentazione del provider. Controllando gli altri provider sono emersi difetti dello stesso tipo:

- `services.php` leggeva `RESEND_KEY` e `POSTMARK_TOKEN`; non aveva `mailgun` né `mailjet`, quindi Mailjet non poteva inviare;
- il progetto aveva inventato `MAILJET_APIKEY_*`, mentre l'SDK ufficiale usa `MJ_APIKEY_PUBLIC` e `MJ_APIKEY_PRIVATE`;
- `MailerEnum` richiedeva `services.postmark.token`, mentre il transport Laravel accetta `token ?? key`: Postmark configurato risultava «non configurato»;
- la diagnostica nominava chiavi di config (`services.resend.key`), che non sono ciò che si scrive nel `.env`;
- il mailer `mailgun` mancava in `config/mail.php` e nell'enum, pur essendo pacchetto e credenziali presenti.

Come si evita che un nome sbagliato arrivi di nuovo all'utente?

## Decision Drivers

- Il nome giusto è quello che l'utente legge nel pannello del provider e nella sua documentazione.
- Una sola fonte nel codice per «cosa serve a questo mailer».
- Errore e diagnostica devono dire cosa scrivere nel `.env`, non come è fatta la config.
- Non rompere i `.env` esistenti che usano i nomi vecchi.

## Considered Options

1. Correggere solo `RESEND_KEY`.
2. **Nomi ufficiali in `MailerEnum::requirements()`, config allineata con fallback legacy, test che li lega.**
3. Accettare qualunque nome con alias multipli nell'enum.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Scelta l'opzione 2.

- `MailerEnum::requirements()`: variabile `.env` con nome ufficiale ⇒ chiavi di config che la leggono (ne basta una valorizzata).
  `missingConfiguration()` restituisce i nomi delle variabili, mai i valori.
- `config/services.php`: `env('RESEND_API_KEY', env('RESEND_KEY'))`, `env('POSTMARK_API_KEY', env('POSTMARK_TOKEN'))`,
  `env('MJ_APIKEY_PUBLIC', env('MAILJET_APIKEY_PUBLIC'))` e simili; aggiunti `mailgun` e `mailjet`.
- `config/mail.php` e `MailerEnum`: aggiunto `mailgun`.
- Messaggio di errore: `Mailer [x] non configurato: manca nel .env RESEND_API_KEY`.
- Manuale [configurazione-provider-email](../manuals/configurazione-provider-email.md): per ogni provider, il nome ufficiale con il link alla fonte e uno screenshot della pagina ufficiale.

### Regola per chi lavora sul modulo

Prima di scrivere o dire il nome di una variabile `.env`:

1. leggilo nella documentazione ufficiale del provider;
2. verifica che un file di config la legga con `env()`;
3. guarda nel `.env` (solo i nomi, mai i valori) se è già presente.

Se manca uno di questi tre passi, il nome non si comunica all'utente.

### Consequences

- Buono: la diagnostica dice esattamente cosa scrivere nel `.env`; Mailgun e Mailjet diventano usabili; i nomi vecchi continuano a funzionare.
- Cattivo: per un periodo coesistono nome ufficiale e nome legacy. Il manuale indica solo quello ufficiale.
- In produzione la config è in cache: le modifiche a `services.php` valgono dopo `php artisan config:cache`.

### Confirmation

- `tests/Unit/Config/ConfigReadsOfficialMailerEnvTest.php`:
  - ogni variabile di `requirements()` è letta da `env()` in `config/mail.php`, `config/services.php` o nella config del bridge Mailtrap;
  - i nomi ufficiali sono fissati per provider, con la fonte nel nome del dataset;
  - i fallback legacy restano.
- `tests/Unit/Enums/MailerEnumTest.php`:
  - Resend chiede `RESEND_API_KEY`;
  - Postmark è configurato con `key` oppure `token`;
  - nessun valore compare nei messaggi.


---

## Fonte: `docs/adr/0008-seasonal-mail-layouts-are-email-safe.md`

---
title: "ADR — I layout email stagionali sono email-safe: tabelle, PNG/GIF generati da SVG, solo la variabile body"
type: decision
status: "accepted"
date: 2026-12-11
created: 2026-12-11
updated: 2026-12-11
decision-makers: [Marco Sottana]
module: Notify
qmd: "adr notify layout email natale email-safe svg gif gmail outlook mustache body mascotte elefante emoji html_layout_path"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/427"
related:
  - ../../../../Themes/Two/docs/stories/0015-mail-layouts-natale-2026.story.md
  - ../../../../Themes/Two/docs/mail-layouts-natale-2026/README.md
---

# I layout email stagionali sono email-safe

## Context and Problem Statement

Un MailTemplate sceglie il proprio layout HTML (`html_layout_path`) tra i file `.html` di
`Themes/<tema attivo>/resources/mail-layouts`, e spatie/laravel-database-mail-templates lo rende con
Mustache. Per Natale 2026 servivano layout belli, con la mascotte (l'elefante con il cappello da
Babbo Natale), SVG leggermente animati e nessuna emoji.

C'erano già 16 layout natalizi nel tema Sixteen, ma il tema attivo è Two e ne vede uno solo, tramite
symlink. Avevano tre difetti strutturali:

- **Effetti che i client non rendono:** glassmorphism (`backdrop-filter`), SVG inline, animazioni CSS ed
  emoji. Gmail scarta gli `<svg>` e non mostra immagini `.svg`, Outlook desktop non rende SVG, e nessun
  client supporta `backdrop-filter`. Il destinatario vedeva un layout spoglio o rotto.
- **Variabili mai valorizzate:** `{{ company_name }}`, `{{ year }}`, `{{ unsubscribe_url }}` non sono
  passate da `SpatieEmail`, quindi il footer arrivava con campi vuoti.
- **Nessun test.**

## Decision Drivers

- La mail arriva a clienti (studi dentistici e veterinari): conta ciò che vedono in Gmail, Outlook e Apple Mail, non nel browser.
- L'informazione chiave (chiusura 24/12/2026 – 07/01/2027, riapertura 08/01/2027) deve stare nella prima schermata e funzionare anche senza immagini.
- La grafica resta modificabile in un solo punto.

## Considered Options

1. Riusare i layout del tema Sixteen.
2. SVG inline animati nel layout.
3. **Sorgenti SVG versionate, esportate in GIF animata o PNG; layout a tabelle generati da un solo script.**

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Opzione 3.

- **Mascotte:** l'elefante è un SVG animato con CSS, un loop da 2,4 s in cui tutte le durate dividono
  il loop. Chrome headless ne rende 16 fotogrammi, codificati in una GIF da 300 KB a 1200×640 (2×).
  - Gmail, Apple Mail e Outlook.com mostrano l'animazione; Outlook desktop mostra il primo
    fotogramma, che è una posa completa.
  - Un SVG inline è ammesso solo come decorazione, dentro `<!--[if !mso]>` e con `aria-hidden`.
- **Icone:** SVG a tratto su griglia 48 (calendario, busta, telefono, fiocco, orologio, spunta, stella)
  più tre illustrazioni (corona, agrifoglio, pallina), esportate in PNG 2× trasparenti. Niente emoji.
- **Layout:** tabelle, stili inline, condizionali Outlook (VML per i bottoni), `color-scheme` con
  regole dark mode, preheader, `alt` su ogni immagine, contrasto del testo almeno 4,5:1, nessuno
  scorrimento orizzontale da 320 a 640 px.
- **Variabili:** l'unica variabile Mustache è `{{{ body }}}` (il testo del MailTemplate). I dati del
  brand (indirizzo, P.IVA, telefono) sono fissi nel layout, come l'URL assoluto `https://sottana.com`:
  in CLI `url()` darebbe `APP_URL`.
- **Cinque archetipi**, ricavati dalle email natalizie di riferimento (Really Good Emails, rapidmail,
  Mailbakery, Stripo):
  - mascotte, hero illustrato animato;
  - biglietto, corona in verde e oro;
  - lettera personale;
  - calendario, avviso orari con i due mesi;
  - essenziale, minimal con icone a tratto.

### Consequences

- Buono: la mail si legge uguale nei client principali; le date si leggono anche con le immagini bloccate; i test impediscono emoji, SVG nel contenuto e variabili mancanti.
- Cattivo: GIF e PNG vanno rigenerati quando cambia la sorgente (procedura nel README del tema).
- Le date sono scritte nel layout: per Natale 2027 si rigenera da `gen_layouts.py`.

### Confirmation

- `Themes/Two/tests/Unit/ChristmasMailLayouts2026Test.php`:
  - un solo `body` e nessun'altra variabile;
  - il render Mustache non lascia tag;
  - nessuna emoji;
  - immagini assolute esistenti con alt e dimensioni;
  - niente `backdrop-filter` né SVG nel contenuto;
  - date presenti, GIF animata e sotto 400 KB, calendario con i 15 giorni di chiusura e la riapertura.
- `Modules/Notify/tests/Feature/Mail/ChristmasLayoutsThroughSpatieEmailTest.php`: i 7 layout sono nella select `HtmlLayoutPathSelect` e passano per il vero `SpatieEmail`.

## Aggiornamento 2026-12-11: versioni 6 e 7

Due nuove versioni della mascotte, fatte secondo l'[ADR 0009](decisions-01.md):

- `natale-2026-6-mascotte-chiusura`: l'elefante chiude lo studio, con la checklist di radioprotezione prima delle ferie;
- `natale-2026-7-mascotte-raggi-x`: l'elefante ai raggi X, con il quiz delle feste.

Le regole di questo ADR valgono anche per loro. Il file `.ics` per il calendario è servito come
`application/octet-stream`: si scarica e si apre, ma iOS Mail potrebbe non proporre «Aggiungi a
Calendario» finché nginx non lo serve come `text/calendar`.


---

## Fonte: `docs/adr/0009-new-mail-layout-versions-improve-not-reuse.md`

---
title: "ADR — Una nuova versione di un layout email migliora, non riusa"
type: decision
status: "accepted"
date: 2026-12-11
created: 2026-12-11
updated: 2026-12-11
decision-makers: [Marco Sottana]
module: Notify
qmd: "adr notify layout email nuova versione migliorare non riusare mascotte elefante engagement ux checklist quiz calendario"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/427"
related:
  - 0008-seasonal-mail-layouts-are-email-safe.md
  - ../../../../Themes/Two/docs/stories/0015-mail-layouts-natale-2026.story.md
---

# Una nuova versione di un layout email migliora, non riusa

## Context and Problem Statement

Decisioni tecniche registrate il 2026-12-11 per le issue #427: il testo originale e' conservato sotto Decision Outcome.

Quali scelte si fissano per le issue #427?

## Decision Drivers

Non dichiarati in forma separata nel testo originale (ADR portato al template MADR il 2026-12-18 senza riscriverne il contenuto).

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo sotto Decision Outcome riporta la decisione adottata.

## Decision Outcome

Chosen option: "le decisioni elencate di seguito", because ogni voce dichiara la scelta adottata e il testo originale e' conservato senza modifiche.



### Context and Problem Statement

Marco ha scelto il layout `natale-2026-1-mascotte` e ha chiesto altre due versioni migliori, più
coinvolgenti e più legate al lavoro di Sottana Service. La prima bozza riusava l'elefante del v1 e
aggiungeva solo un oggetto accanto. Marco l'ha fermata: «non devi riusare ma sempre migliorare».

### Decision

Una nuova versione di un layout email esistente si accetta solo se è un passo avanti misurabile.
Copiare la versione precedente cambiando un dettaglio non basta. Deve soddisfare tutti e quattro i
criteri:

1. **Illustrazione ridisegnata**, non ricomposta.
   - La mascotte ha una nuova posa e una nuova scena che racconta il messaggio. Esempi: gira la chiave
     nella porta dello studio, oppure controlla i regali ai raggi X.
   - Le animazioni usano `transform-box: fill-box`, così la figura si sposta senza rompersi.
2. **Almeno un elemento di UX nuovo** che toglie lavoro al cliente. Esempi:
   - timeline della chiusura;
   - link per salvare le date in Google, Outlook o Apple;
   - `mailto` con oggetto e testo già scritti.
3. **Contenuto legato al lavoro dello studio**: il cliente ricava qualcosa di utile o di divertente
   sul proprio mestiere, non solo gli auguri. Esempi: la checklist di radioprotezione prima delle ferie,
   un quiz sui raggi X.
4. **Verifiche ripetute e non peggiorate**: le regole dell'ADR 0008, contrasto almeno 4,5:1, nessuno
   scorrimento orizzontale da 320 a 640 px, GIF sotto 400 KB, test dedicati.

I fatti citati nel contenuto (date storiche, dosi, consigli operativi) si annotano nella story con la
loro fonte e restano «da confermare» finché Marco non li approva: la mail porta la sua firma.

### Consequences

- Buono: ogni versione aggiunge valore per il cliente; il generatore cresce con componenti
  riutilizzabili (timeline, link calendario, mailto), mentre illustrazioni e contenuti restano nuovi.
- Cattivo: una versione costa di più, perché servono una scena nuova e verifiche nuove.

### Confirmation

- `natale-2026-6-mascotte-chiusura` e `natale-2026-7-mascotte-raggi-x`: scene SVG ridisegnate in
  `Themes/Two/docs/mail-layouts-natale-2026/gen_scenes.py`.
- `ChristmasMailLayouts2026Test` verifica:
  - link calendario e `.ics` con le date giuste;
  - `mailto` precompilati;
  - soluzioni del quiz;
  - le tre GIF animate sotto 400 KB.

### Consequences

- Buono: ogni versione aggiunge valore per il cliente; il generatore cresce con componenti
  riutilizzabili (timeline, link calendario, mailto), mentre illustrazioni e contenuti restano nuovi.
- Cattivo: una versione costa di più, perché servono una scena nuova e verifiche nuove.

### Confirmation

- `natale-2026-6-mascotte-chiusura` e `natale-2026-7-mascotte-raggi-x`: scene SVG ridisegnate in
  `Themes/Two/docs/mail-layouts-natale-2026/gen_scenes.py`.
- `ChristmasMailLayouts2026Test` verifica:
  - link calendario e `.ics` con le date giuste;
  - `mailto` precompilati;
  - soluzioni del quiz;
  - le tre GIF animate sotto 400 KB.


---

## Fonte: `docs/adr/README.md`

---
title: "ADR del modulo Notify"
type: index
module: Notify
status: active
tags: [adr, decisioni, notify]
created: 2026-11-18
updated: 2026-12-11
qmd: "Notify adr architecture decision records madr formato"
decision-makers: [team back office]
---

# ADR del modulo Notify

Il **perche'** delle scelte di Notify: una decisione per file, con le alternative scartate. Il nome del file e' `NNNN-argomento` in
kebab-case (prefisso numerico del formato harness MADR), senza date (la data sta nella frontmatter). Formato e regole:
[ADR 0012 di Xot](../../../Xot/docs/adr/0012-behavioral-contract-governance.md) e
[ADR di Xot](../../../Xot/docs/adr/README.md). Elenco con stato: index.md.

Quando leggerli: prima di aggiungere un webhook o un fornitore (email, SMS), di far scrivere al modulo dati che appartengono al
progetto, di leggere configurazione con `env()` o di far inviare notifiche fuori dalle Action di consegna.

## Metodo

Scrivere un ADR solo per una scelta difficile da invertire, sorprendente o fondata su un trade-off reale. Un ADR rende leggibili
contesto, alternative, decisione, conseguenze e una verifica ripetibile; non e' un diario ne' una spiegazione retroattiva inventata:
se la decisione non e' dimostrabile dal codice o da una story/doc del repo, non si scrive.

Le decisioni si verificano contro codice e test correnti. Una modifica sostanziale crea un nuovo ADR e segna il precedente
`superseded` o `deprecated`, collegandolo al nuovo (`superseded by <file>`).

## Formato

Frontmatter: `title`, `type: decision`, `status` (`proposed` | `accepted` | `superseded` | `deprecated`), `created`, `updated`,
`decision-makers` (facoltativo), `module`, `qmd`, `issues`. Template: [0000-template.md](decisions-01.md) (copia locale di
`Modules/Xot/docs/adr/0000-template.md`); guard: `Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`.

```markdown
---
title: "ADR — <decisione in una riga>"
type: decision
status: proposed | accepted | superseded | deprecated
module: Notify
created: AAAA-MM-GG
updated: AAAA-MM-GG
decision-makers: [team back office]
issues: []
---

# ADR: <decisione>

## Contesto
Fatti e vincoli che hanno reso necessaria la scelta (misure, norme, policy, incidenti).

## Driver della decisione
Le forze che pesano sulla scelta, in elenco; ogni voce verificabile nel codice o in un documento del repo.

## Alternative scartate
Ogni alternativa seria, con il motivo per cui non è stata scelta.

## Decisione
Cosa si fa, in concreto, e dove sta nel codice.

## Conseguenze
Pro, contro, debito che resta, cosa misurare. Chi cambia la decisione scrive un nuovo ADR e segna questo `superseded`.

## Conferma
Test (percorso e, se c'è, `--group`), comando eseguibile da `laravel/` o regola di review che falliscono se la decisione viene violata. Se non esiste una conferma automatica: «Nessuna conferma automatica oggi; proposta: …». Se il codice contraddice la decisione, prima di Conferma c'è `## Stato attuale`.
```

Ogni ADR ha i sei titoli sopra, in quest'ordine.

## Decisioni

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-mail-delivery-outcomes-are-events](decisions-01.md) | accepted | Gli esiti delle email sono un evento Laravel (`MailDeliveryEventReceived`): il modulo non scrive nulla. | Sì: `--group=NOTIFY-MAILJET-INV-2`, `-3` |
| [0002-notify-config-is-centralized](decisions-01.md) | accepted | `env()` solo in `laravel/config`; il config del modulo è `notify.notify.<chiave>`; impostazioni per tenant in `NotifyConfigData`. | Sì: `NotifyConfigDataTest.php` e review con `rg`; Stato attuale con 3 scarti |
| [0003-notify-owns-delivery-contract](decisions-01.md) | proposed | Notify possiede l'orchestrazione della consegna (template, canali, errori); le rotte web non hanno UI. | Parziale: `--group=NOTIFY-SEND-INV-1`, `NOTIFY-RECIPIENT-INV-1..3`; due test obsoleti (Stato attuale) |
| [0004-webhooks-authenticate-with-a-token-in-the-path](decisions-01.md) | accepted | I webhook in ingresso si autenticano con un token segreto nel percorso (fail-closed). | Sì: `--group=NOTIFY-MAILJET-INV-1`, `-4`, `NOTIFY-INBOUND-INV-1` |
| [0005-contracts-use-contract-suffix-not-interface](decisions-01.md) | accepted | I contratti Notify finiscono in `Contract`, mai in `Interface` (ADR Xot 0046): un patto = un nome = un file, niente duplicati che rompono i type-hint. | Sì: `--group=NOTIFY-CONTRACT-NAMING-INV-1` |
| [0006-test-cluster-sends-synchronously-from-enums](decisions-01.md) | accepted | Il cluster Test ha una pagina `Send{Canale}` per canale (email, SMS, Telegram, WhatsApp, Slack, push), invia senza coda e sceglie il provider da un enum che è anche la mappa delle Action; tutto il resto è redirect. | Sì: `TestClusterCanonicalPagesTest`, `ChannelDriverEnumsMatchActionsTest`, `MailerEnumTest`, test delle Action |
| [0007-mailer-env-names-from-official-docs](decisions-01.md) | accepted | I nomi `.env` dei provider email vengono dalla documentazione ufficiale (`RESEND_API_KEY`, `POSTMARK_API_KEY`, `MJ_APIKEY_*`, `MAILGUN_*`); `MailerEnum::requirements()` li elenca e la diagnostica nomina la variabile, mai la chiave di config. | Sì: `ConfigReadsOfficialMailerEnvTest`, `MailerEnumTest` |
| [0008-seasonal-mail-layouts-are-email-safe](decisions-01.md) | accepted | I layout stagionali sono email-safe: tabelle e stili inline, mascotte e icone come PNG/GIF generati da SVG versionati (niente emoji né SVG nel contenuto), unica variabile `{{{ body }}}`. | Sì: `ChristmasMailLayouts2026Test` (tema Two), `ChristmasLayoutsThroughSpatieEmailTest` |
| [0009-new-mail-layout-versions-improve-not-reuse](decisions-01.md) | accepted | Una nuova versione di un layout email migliora, non riusa: illustrazione ridisegnata, almeno un elemento di UX nuovo, contenuto legato al lavoro dello studio, verifiche non peggiorate. | Sì: `ChristmasMailLayouts2026Test` (calendario, mailto, quiz, GIF) |

Elenco con stato: index.md.

## Stato di copertura

ADR: 5. Con conferma automatica (test o comando eseguibile da `laravel/`): 4. ADR 0002 e 0003 hanno una sezione «Stato attuale» (scarti tra decisione, codice e test). ADR 0003 è ancora `proposed`: serve una decisione del proprietario per portarlo ad `accepted`.

## Backlog

- Riattivare `larastan.noEnvCallsOutsideOfConfig` in `laravel/phpstan.neon` (riga 27, commentata) e allineare Telegram a una sola chiave (`services.telegram.token` o `notify.telegram.*`) (ADR 0002).
- `laravel/config/notify-env.php:18` riporta `noreply@fixcity.eu` come default del mittente e sovrascrive il default neutro del modulo (ADR 0002).
- Riscrivere i due test obsoleti di `SendNotificationActionTest.php` (righe 94 e 115) e aggiungere un test sull'isolamento dei canali (ADR 0003).
- Un limite di frequenza sulle due rotte dei webhook (ADR 0004, debito dichiarato).
- Le copie senza numero (`mail-delivery-outcomes-are-events.md`, `notify-config-is-centralized.md`, `notify-owns-delivery-contract.md`, `webhooks-authenticate-with-a-token-in-the-path.md`) erano duplicate dei canonici numerati e sono state eliminate (non risultano in cartella il 2026-12-08); il file `NNNN-` è l'unico ADR per decisione.
- `0000-template.md` è il modello, non una decisione.

## Decisioni precedenti (formato libero, non ancora ADR)

- [Consolidamento migrazioni notification_logs](domain-08.md#notification-logs-migration-consolidation-ce2139ecd5) — lo schema del modello `NotificationLog` vince sulle due migrazioni duplicate.
- Consolidamento delle Action SMS — nota deprecata (ne esisteva anche una copia con trattino finale).

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Notify** (repository Git `module_notify_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](contracts-01.md) · [ownership root](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/adr/0001-harness-minimo-e-ownership.md) · [runbook harness](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/harness/README.md) · [rollout #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.


---

## Fonte: `docs/adr/index.md`

---
title: "Indice degli ADR — Notify"
type: index
module: Notify
status: active
updated: 2026-12-11
qmd: "Notify adr index stato decisioni"
---

# Indice degli ADR — Notify

Stato letto dalla frontmatter di ciascun file. Formato e regole: [README.md](decisions-01.md).

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-mail-delivery-outcomes-are-events](decisions-01.md) | accepted | Gli esiti delle email sono un evento Laravel (`MailDeliveryEventReceived`): il modulo non scrive nulla. | Sì: `--group=NOTIFY-MAILJET-INV-2`, `-3` |
| [0002-notify-config-is-centralized](decisions-01.md) | accepted | `env()` solo in `laravel/config`; il config del modulo è `notify.notify.<chiave>`; impostazioni per tenant in `NotifyConfigData`. | Sì: `NotifyConfigDataTest.php` e review con `rg`; Stato attuale con 3 scarti |
| [0003-notify-owns-delivery-contract](decisions-01.md) | accepted | Notify possiede l'orchestrazione della consegna (template, canali, errori); le rotte web non hanno UI. | Parziale: `--group=NOTIFY-SEND-INV-1`, `NOTIFY-RECIPIENT-INV-1..3`; due test obsoleti (Stato attuale) |
| [0004-webhooks-authenticate-with-a-token-in-the-path](decisions-01.md) | accepted | I webhook in ingresso si autenticano con un token segreto nel percorso (fail-closed). | Sì: `--group=NOTIFY-MAILJET-INV-1`, `-4`, `NOTIFY-INBOUND-INV-1` |
| [0005-contracts-use-contract-suffix-not-interface](decisions-01.md) | accepted | I contratti Notify finiscono in `Contract`, mai in `Interface` (ADR Xot 0046): un patto = un nome = un file, niente duplicati che rompono i type-hint. | Sì: `--group=NOTIFY-CONTRACT-NAMING-INV-1` |
| [0006-test-cluster-sends-synchronously-from-enums](decisions-01.md) | accepted | Il cluster Test ha una pagina `Send{Canale}` per canale (email, SMS, Telegram, WhatsApp, Slack, push), invia senza coda e sceglie il provider da un enum che è anche la mappa delle Action; tutto il resto è redirect. | Sì: `TestClusterCanonicalPagesTest`, `ChannelDriverEnumsMatchActionsTest`, `MailerEnumTest`, test delle Action |
| [0007-mailer-env-names-from-official-docs](decisions-01.md) | accepted | I nomi `.env` dei provider email vengono dalla documentazione ufficiale (`RESEND_API_KEY`, `POSTMARK_API_KEY`, `MJ_APIKEY_*`, `MAILGUN_*`); `MailerEnum::requirements()` li elenca e la diagnostica nomina la variabile, mai la chiave di config. | Sì: `ConfigReadsOfficialMailerEnvTest`, `MailerEnumTest` |
| [0008-seasonal-mail-layouts-are-email-safe](decisions-01.md) | accepted | I layout stagionali sono email-safe: tabelle e stili inline, mascotte e icone come PNG/GIF generati da SVG versionati (niente emoji né SVG nel contenuto), unica variabile `{{{ body }}}`. | Sì: `ChristmasMailLayouts2026Test` (tema Two), `ChristmasLayoutsThroughSpatieEmailTest` |
| [0009-new-mail-layout-versions-improve-not-reuse](decisions-01.md) | accepted | Una nuova versione di un layout email migliora, non riusa: illustrazione ridisegnata, almeno un elemento di UX nuovo, contenuto legato al lavoro dello studio, verifiche non peggiorate. | Sì: `ChristmasMailLayouts2026Test` (calendario, mailto, quiz, GIF) |

Formato e regole: [README](decisions-01.md).


---

## Fonte: `docs/wiki/decisions/notification-logs-migration-consolidation.md`

---
title: "Consolidamento migrazioni notification_logs (2 file duplicati → 1 XotBaseMigration)"
type: decision
tags: [notify, migration, notification_logs, xotbasemigration, schema]
created: 2026-07-22
updated: 2026-11-23
qmd: "NotificationLog notification_logs migration consolidation XotBaseMigration duplicate"
issues: []
discussions: []
related:
  - ../migrations/notifications-table-2.md
---

# Consolidamento migrazioni `notification_logs`

## Problema

Esistevano **due migrazioni distinte** che creavano la stessa tabella `notification_logs`,
entrambe ancora su `Illuminate\Database\Migrations\Migration` (violazione dello standard
`XotBaseMigration` del modulo) e con **schemi tra loro incompatibili**:

1. `2025_03_31_000001_create_notification_logs_table.php` — schema "vecchio":
   `title`, `content`, `channels` (json), `data` (json nullable), `sent_at`, `status`, `error`.
2. `2025_07_01_000000_create_notification_logs_table.php` — schema "intermedio":
   `type`, `channel`, `recipient`, `subject`, `message`, `status`, `sent_at`, `read_at`,
   `error_message`, `metadata` (json). Guardava con `if (! Schema::hasTable(...))`, quindi se
   la migrazione #1 girava per prima, le colonne di questo file **non venivano mai create**
   (bug silenzioso, non solo un problema di stile).

Nessuna delle due corrispondeva al `$fillable`/cast reale del model
`Modules\Notify\Models\NotificationLog`.

## Schema vincente e perché

Ho verificato le tre fonti indipendenti nel modulo che usano davvero le colonne:

- **Model** `NotificationLog` (`$table = 'notification_logs'`, `$fillable`): `template_id`,
  `notifiable_type`, `notifiable_id`, `channel`, `status`, `status_message`, `data`,
  `metadata`, `sent_at`, `delivered_at`, `failed_at`, `opened_at`, `clicked_at`, `tenant_id`.
- **`NotificationLogStatusEnum`**: `pending|sent|delivered|failed|opened|clicked` — coerente
  coi metodi `markAsOpened()`/`markAsClicked()` e le costanti `STATUS_*` del model.
- **`app/Traits/HasTenantNotifications.php`**: usa `tenant_id` e la relazione `template()`.
- **`app/Actions/NotificationManager.php`** (ex `app/Services/NotificationManager.php`):
  riferimenti a `STATUS_SENT/DELIVERED/FAILED/OPENED/CLICKED` — schema nuovo.

Contro-evidenza nota: `database/factories/NotificationLogFactory.php` usa ancora lo schema
**vecchio** (`title`, `content`, `channels`, `error`) — è l'unico file del modulo rimasto
disallineato. Non è stato modificato in questo intervento (fuori scope: qui si consolidano
le migrazioni, non si riscrivono le factory), ma è una **discrepanza nota da correggere** in
un prossimo intervento, altrimenti `NotificationLogFactory::new()->create()` fallirebbe
contro lo schema reale.

**Verdetto:** lo schema del model vince (3 fonti indipendenti coerenti contro 1 file, la
factory, chiaramente non aggiornata dopo l'ultima evoluzione del model).

## Cosa è stato fatto

- `2025_07_01_000000_create_notification_logs_table.php` → **eliminato** (nessun riferimento
  di codice al nome file/classe, solo menzioni in doc storiche `docs/*.md`, non toccate).
- `2025_03_31_000001_create_notification_logs_table.php` → riscritto per estendere
  `XotBaseMigration`, `tableCreate()` con lo schema del model, `tableUpdate()` +
  `updateTimestamps($table, false)` per gli audit column (`created_at/updated_at/created_by/
  updated_by`; niente soft delete, il model non usa `SoftDeletes`).
- Nessun cambio di nome file: `create_notification_logs_table` è già coerente con
  `getTable() === 'notification_logs'` e con la convenzione di derivazione automatica del
  model (`XotBaseMigration::getModelClass()`).

## Verifica

- `php -l` sul file consolidato: OK.
- `./vendor/bin/phpstan clear-result-cache && ./vendor/bin/phpstan analyse Modules/Notify`:
  **0 errori**.
- `tools/phpmd.sh Modules/Notify/database/migrations/2025_03_31_000001_create_notification_logs_table.php`:
  nessuna violazione (exit 0).

## Follow-up consigliato (fuori scope)

1. Allineare `NotificationLogFactory::definition()` al `$fillable` reale del model.
2. Verificare se `NotificationLogSeeder`/eventuali test usano la factory con lo schema vecchio.
