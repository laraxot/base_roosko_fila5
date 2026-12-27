# product-stories-02

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/stories/0140-notify-services-to-actions.story.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "4.29.notify services to actions.story"
issues: []
discussions: []
title: "app/Services -> app/Actions (QueueableAction), modulo Notify"
epic: 4
story: 29
status: review
module: Notify
date: 2026-09-04
related:
  - "../wiki/rules/no-services-rule.md"
  - "../../Tenant/docs/concepts/tenant-service-to-actions-migration.md"
  - "./4.27.jobs-to-queueable-actions.story.md"
  - "./4.28.mixed-type-reduction.story.md"
---

# Story 4.29 — `app/Services` -> `app/Actions` (QueueableAction)

## Fase BMAD

Build + Measure. Regola non negoziabile del repo (`no-services-rule.md`,
status "RELIGION"): nessuna classe `app/Services/*Service` per business
logic, tutto sotto `app/Actions/` come `Spatie\QueueableAction\QueueableAction`
con un singolo entrypoint `execute(...)`.

## Contesto e collisione con sessione concorrente

All'avvio, `git status --short` su `Modules/Notify` mostrava ~1616 righe
sporche in tutto l'albero (`.github/`, `docs/`, `app/Actions/*`) — lavoro
concorrente non collegato a questa story, **non toccato** (stesso pattern
documentato in 4.27/4.28).

Più rilevante: durante l'esecuzione di questa story, un'**altra sessione
stava eseguendo lo stesso identico task in tempo reale** sugli stessi file.
Prova diretta: file nuovi non tracciati con mtime di pochi minuti prima/dopo
l'inizio di questa sessione, contenenti trasformazioni meccaniche rotte
(sintassi PHP invalida) dello stesso `app/Services/*` che questa story
migra:

- `app/Actions/SmsAction.php`, `app/Actions/Sms/SmsAction.php`,
  `app/Actions/SMS/SmsManagerAction.php` — tentativi di conversione di
  `SmsService`, con errori di sintassi (`{` duplicata dopo
  `use QueueableAction;`, `Log::warning([...]` con array non chiuso) e
  `use` mancanti (`Str`, `RuntimeException`, `ActionJob`).
- `app/Actions/PushNotificationAction.php` — copia 1:1 di
  `PushNotificationService` con `use QueueableAction;` inserito ma nessun
  `execute()` reale (stesso anti-pattern che la regola vieta).
- `app/Actions/NotificationManagerAction.php` — stesso pattern rotto per
  `NotificationManager`.

Questi file **non sono stati toccati, corretti né cancellati** da questa
sessione (regola second-brain `multi-agent-same-repo-race`: non si tocca il
WIP live di un'altra sessione). Conseguenza diretta: `phpstan analyse
Modules/Notify` a modulo intero è rimasto **bloccato con errori fatali di
parsing** sia al baseline sia alla fine di questa story (vedi sezione
PHPStan). La verifica di questa story si basa quindi su run **scoped** ai
soli file toccati qui, oltre al tentativo (fallito per causa esterna) di run
a modulo intero.

## Censimento e classificazione

`find Modules/Notify/app/Services -name "*.php"` -> 4 file `.php` reali (più
2 `.test` e 1 `.to_action`, artefatti non autoloadabili già di fatto
disattivati dall'estensione del nome file).

| File `app/Services/` | Kind | Destinazione | Motivazione |
|---|---|---|---|
| `SmsService.php` | A (god-facade, singleton fluente `make()->setLocalVars()->mergeVars()->send()`) | **Nuovo** `Actions/SMS/SendSmsAction.php` (`execute(array $vars, string $driver='netfun'): array`) | Nessun equivalente esistente copriva la responsabilità "dispatch dinamico per riflessione verso un engine per-driver". Le Actions esistenti in `Actions/SMS/` (`SendNetfunSMSAction`, `SendPlivoSMSAction`, ecc.) sono i motori reali usati in produzione (via `SmsActionContract` + `SmsData`, chiamati da `Channels/SmsChannel.php` e `Channels/NetfunChannel.php`), **non** hanno mai avuto un chiamante da `SmsService` — `SmsService` puntava a un namespace `Services\SmsEngines\*` mai popolato (0 classi), quindi `send()` era già non funzionante by design (lancia sempre `RuntimeException`, verificato dal test esistente `SmsService validates missing engine...`). La migrazione **preserva esattamente questo comportamento** (stesso namespace di dispatch, solo `Services` -> `Actions`): non è stato introdotto né rimosso un bug, il fix del motore SMS legacy è fuori scope. |
| `PushNotificationService.php` | A, **già fatto** | *(nessuna nuova classe)* — callers -> `Actions/Push/{SendPushToDeviceAction,SendPushToDevicesAction,SendPushToTopicAction,SendPushToAllUsersAction,SendPushWithTemplateAction,SendPushWithTargetingAction,SchedulePushNotificationAction}` | Ogni metodo pubblico del Service ha già un'Action 1:1 esistente e testata in `Actions/Push/` (documentato anche in `docs/wiki/concepts/services-to-actions-migration.md`, con storia di due tentativi intermedi già rimossi). Il lavoro pesante era già fatto: bastava cancellare il Service e ripuntare i chiamanti (solo test, nessun caller applicativo). |
| `NotificationManager.php` | A, **già fatto** (con debito residuo) | *(nessuna nuova classe)* — callers -> `Actions\NotificationManager` (già esistente) | `app/Actions/NotificationManager.php` esiste già ed è **byte-per-byte quasi identico** al Service (stessa logica, stessi metodi). Cancellato il Service, i chiamanti (solo test) ripuntano alla classe Actions già esistente. **Debito noto non risolto qui**: `Actions\NotificationManager` è a sua volta multi-metodo pubblico senza un singolo `execute()` — viola la stessa regola che l'ha generata, ma è un file preesistente **fuori da `app/Services/`**, con una propria suite di test già wired (`tests/Unit/Actions/NotificationManagerTest.php`, 7 casi). Splittarlo in Action per-metodo (`Actions/Notification/SendAction`, `SendMultipleAction`, `GetTemplateAction`, ecc., sul modello di `Actions/Push/*`) è un lavoro separato e più rischioso (tocca la fixture condivisa `tests/TestCase.php`) — segnalato qui come follow-up esplicito, non eseguito per rispettare lo scope ("solo `app/Services/`") e il principio "smaller, safer, meglio documentato" quando in dubbio. |
| `MailEngines/MailtrapEngine.php` | A, **morto, già fatto** | *(cancellato, nessun caller)* | Zero call site in tutto il repo (nemmeno nei test). `send()` era già uno stub (`throw new RuntimeException('Removed debug dddx')`); la vera logica di invio (`Mail::raw` via Mailtrap/SMTP) esiste già, funzionante, in `Actions/Mail/SendMailtrapMailAction.php`. Nessun caller da aggiornare. |
| `MailEngines/DuocircleEngine.test`, `MailEngines/duocircleengine.test` | N/A (non PHP) | *(cancellati)* | Estensione `.test`, non autoloadabile, zero riferimenti PHP: archivio morto già disattivato dal nome file stesso. |
| `MailService.to_action` | N/A (non PHP) | *(cancellato)* | Estensione `.to_action`, non autoloadabile, zero riferimenti PHP. Logica equivalente già in `Actions/Mail/SendMailAction.php` + `Actions/Mail/TryMailAction.php` (dispatch per driver verso `Actions/Mail/Engines/{Driver}/...`). |
| `app/Services/.gitkeep` | N/A | invariato | Preserva la directory (convenzione già in uso nel modulo, vedi `docs/wiki/concepts/notify-services-support-to-actions.md`). |

Nessun file "Kind B" (Strategy/Handler/Adapter dietro interfaccia) trovato
sotto `app/Services/` in questo modulo: tutti i 4 file `.php` erano
god-facade (Kind A), due dei quali già completamente sostituiti da Actions
esistenti.

## Call site aggiornati

Nessun caller applicativo (Controller/Provider/Filament/Channel) referenziava
`Modules\Notify\Services\*` — confermato con grep repo-wide
(`Modules/`, `app/`) prima e dopo. Solo test:

- `tests/Unit/NotifyGapAttackCoverageTest.php` — rimossi import
  `Services\PushNotificationService`/`Services\SmsService`; test
  `'PushNotificationService SmsService e FCM channel'` rinominato e riscritto
  per chiamare direttamente le Actions `Push/*` e la nuova `SendSmsAction`.
- `tests/Unit/NotifyHighestMissCoverageTest.php` — rimossi gli stessi due
  import; due test con asserzioni reali riscritti 1:1:
  `'PushNotificationService sends fakes...'` -> `'Push actions send
  fakes...'` (ogni chiamata `$service->method()` diventa
  `app(XxxAction::class)->execute()`, con `PushNotificationData::from()` /
  `PushCriteriaData::from()` al posto degli array grezzi, per matchare le
  firme tipizzate delle Action esistenti); `'SmsService validates missing
  engine...'` -> `'SendSmsAction validates missing engine...'` (stesse due
  asserzioni: vars impostate correttamente, poi `RuntimeException`).
- `tests/Unit/NotifyCoverage100RemainingTest.php` — import
  `Services\NotificationManager` -> `Actions\NotificationManager` (nessun
  altro cambio: stessa API).
- `tests/Unit/Services/NotificationManagerTest.php` — **cancellato**, non
  riscritto: copertura 100% ridondante con `tests/Unit/Actions/
  NotificationManagerTest.php` già esistente (stessi 3-7 casi: template non
  trovato -> eccezione, `getTemplate()` -> null, `getTemplatesByCategory()`
  -> collezione vuota), verificato riga per riga prima di cancellare.

Nessun caller cross-modulo trovato (`grep -rn "Notify\\\\Services" Modules/
app/` su tutto il monorepo, prima e dopo: zero risultati in codice PHP, solo
menzioni storiche in `docs/*.md`).

## PHPStan

Baseline (`clear-result-cache` + `analyse Modules/Notify`) **non ottenibile
in forma pulita**: bloccato da 3 errori fatali di parsing/simbolo in file
non tracciati e non creati da questa sessione (vedi "Contesto e collisione"
sopra). Stesso risultato a fine story (5 errori, la sessione concorrente ha
aggiunto altri file rotti nel frattempo) — nessuno di questi file è stato
toccato da questa story.

Verifica sostitutiva, scoped ai soli file di questa story:

```
php -d memory_limit=2048M ./vendor/bin/phpstan analyse \
  Modules/Notify/app/Actions/SMS/SendSmsAction.php \
  Modules/Notify/tests/Unit/NotifyGapAttackCoverageTest.php \
  Modules/Notify/tests/Unit/NotifyHighestMissCoverageTest.php \
  Modules/Notify/tests/Unit/NotifyCoverage100RemainingTest.php \
  --no-progress --error-format=table
# [OK] No errors
```

`php -l` pulito su tutti i file creati/modificati.

## PHPMD (informativo)

```
./tools/phpmd.sh Modules/Notify/app/Actions/SMS/SendSmsAction.php text ../docs/phpmd.ruleset.xml
```

1 finding: `CyclomaticComplexity` (10, al limite della soglia configurata)
su `execute()` — stessa complessità del metodo `send()` originale in
`SmsService` (validazioni a cascata su class_exists/method_exists/reflection
invariate dalla migrazione, non introdotte da essa). Non affrontato:
debito preesistente, fuori scope per una migrazione "sposta la logica,
non riscriverla".

## Pest

Tentativo unico, come da istruzioni. Stesso pattern preesistente documentato
in `env-sqlite-manca-suite-non-eseguibile` e nelle story 4.27/4.28: la
maggioranza dei test del modulo fallisce con `RuntimeException: A facade
root has not been set.` / `BindingResolutionException: Target class
[config] does not exist.`, **anche su file mai toccati in questa sessione**
(verificato isolando `tests/Unit/NotifyZeroActionsCoverageTest.php`, mai
modificato: stesso identico fallimento `Target class [config] does not
exist.`). Non è imputabile a questo diff.

## Collisione con sessione concorrente (riepilogo)

Un'altra sessione stava eseguendo, in parallelo e in tempo reale, la stessa
migrazione Services -> Actions su questo stesso modulo, producendo file non
tracciati con sintassi PHP non valida in `app/Actions/{Sms,SMS,}/*`. Non
toccati per rispetto del WIP altrui. Effetto collaterale: impossibile
ottenere un baseline/finale PHPStan pulito a modulo intero in questa
sessione — solo verifica scoped disponibile (vedi sopra). Segnalato al
coordinatore.


---

## Fonte: `docs/stories/0141-audit-qualita.story.md`

---
title: "Audit qualità modulo Notify — nomi docs, duplicati, codice morto"
type: story
module: Notify
status: review
created: 2026-11-19
updated: 2026-11-19
issues: ["https://github.com/laraxot/base_techplanner_fila5/issues/64"]
discussions: []
tags: [audit, qualita, docs, phpstan, bmad]
---

# Story: audit qualità modulo Notify

## Contesto

Audit parallelo dei moduli (issue #64). Ambito: `laravel/Modules/Notify`.
Ingresso documentazione: [../index.md](domain-04.md).

## Baseline e risultato

| Controllo | Prima | Dopo |
|-----------|-------|------|
| PHPStan `Modules/Notify` (livello max) | 0 errori | 0 errori |
| Pest `Modules/Notify/tests` | 818 passati, 69 falliti, 2 skipped | 818 passati, 69 falliti, 2 skipped (invariato) |
| `mixed` in `app/` | 348 | 336 |
| File `.md` nel modulo | ~4386 | ~3010 |

## Cosa è stato fatto

### Documentazione

- **Date nei nomi**: nessun file o cartella con date. I 23 file con data (`*-2025-10.md`, `*-2026-03.md`,
  `dry-kiss-analysis-2025-10-15.md`, `phpstan-fixes-2026-05-06.md`, `roadmap-2025.md`, `phpstan-fixes-gennaio-2025.md`, …)
  e i residui di rinomine precedenti (`*-.md`, `*.md.md`, `*-01.md`, `*-15.md`, `*-21.md`, `continuation-11.story.md`)
  sono stati ricondotti al nome pulito. Dove esisteva uno "stub di rinomina" che puntava a sé stesso,
  lo stub è stato sostituito dal contenuto reale; varianti con contenuto diverso sono state unite
  (sezione "Contenuto unito da …"). Data spostata in `created:`.
- **Duplicati esatti** (stesso corpo a meno del frontmatter, nome normalizzato uguale): ~1190 file rimossi —
  coppie `snake_case`/`kebab-case`, copie in `archive/`, `archive/historical/`, `raw/root-import/`, `root-md-files/`,
  `wiki/_integration/` e `-integration/` (cartella con nome errato, ora vuota e rimossa), varianti `-1.md`,
  `INDEX.md`/`index.md` nella stessa cartella. Tenuta la copia con nome migliore e più linkata.
- **Link**: ~430 riferimenti in 160 file riscritti verso il file tenuto (link markdown, `related:` nel frontmatter).
  Corretti i link alle docs Xot rinominate (`redundancy-audit`, `README.md`) e a `bmad/stories/module-bmad-audit.story.md`.
- **Indice**: `docs/index.md` riscritto come mappa delle aree. Il precedente puntava a ~50 file inesistenti.

### Codice

- Rimossi (grep di sola lettura su tutto `laravel/`: nessun riferimento in codice/config):
  - `app/Services/NotificationManager.php` — copia legacy dichiarata di `Actions/NotificationManager`;
    il suo test è stato **spostato**, non cancellato: `tests/Unit/Actions/NotificationManagerLookupTest.php`.
  - `app/Services/SmsService.php` — sostituito da `Actions/SMS/SendSmsAction` (vedi docblock dell'action).
  - `app/Services/MailEngines/MailtrapEngine.php` — mai usato (docblock copiato da `SmsService`).
  - 24 file `*.php.up` / `*.test` in `app/` (backup di vecchie versioni, mai caricati dall'autoload).

## Cosa resta

- `Services/PushNotificationService` + `Jobs/SendScheduledPushNotification`: coppia legacy già sostituita da
  `Actions/Push/SchedulePushNotificationAction` + `SendScheduledPushNotificationAction`. In produzione nessuno la usa,
  ma è coperta da test di copertura (`NotifyCoverage100ExtendedTest`, `NotifyGapAttackCoverageTest`, …): eliminarla
  richiede di rimuovere quei test, quindi serve un ok esplicito.
- `Helpers/ConfigHelper`: usato solo da `NotifyHighestMissCoverageTest`. Stessa situazione.
- I `mixed` rimasti sono quasi tutti mappe dati di template e payload di provider (`array<string, mixed>`): sono
  davvero eterogenei. Per ridurli servono Data object (Spatie Data) per i payload push/SMS/WhatsApp.
- `?mixed` nei `@method` generati di `NotificationTemplate` (PHPDoc non valido, generato da ide-helper).
- Restano ~3000 `.md`, molti sono report storici "completion/ultimate/final" che si contraddicono tra loro e con
  il codice. Vanno archiviati in blocco e la scelta è da concordare. Restano anche coppie `snake_case`/`kebab-case`
  con contenuto diverso.
- Link da fuori del modulo verso file rimossi non sono stati toccati (fuori ambito).


---

## Fonte: `docs/stories/0142-mail-server-send-receive.story.md`

---
title: "Mail server di produzione: invio e ricezione su fixcity.eu senza finire in spam"
type: story
bmad: true
status: in-progress
created: 2026-11-12
updated: 2026-11-12
owner: module:Notify
module: Notify
related:
  - ../bmad/email-infrastructure-audit-and-runbook.md
  - ../email-infrastructure.md
  - ../email/email-setup.md
  - mailtrap-sdk-bridge-study.story.md
  - send-test-mail-wrong-location.story.md
  - ../../../../../bashscripts/docs/mail/mail-server.md
tags: [mail, postfix, dovecot, opendkim, dns, deliverability, spam, production]
---

# Mail server di produzione: invio e ricezione su fixcity.eu

## Story

**Come** gestore di FixCity **voglio** che il server di produzione invii e riceva posta su `@fixcity.eu`
**cosi' che** verifica email, reset password e notifiche arrivino in inbox (mai in spam) e le risposte abbiano
una casella vera.

Decisioni dell'utente (2026-11-12): **mail server completo su questo host** (non inoltro via provider);
modifiche di sistema tramite **script in `bashscripts/tools/mail/`**, documentato in `bashscripts/docs/mail/`;
"fare tutto il possibile per non finire mai in spam".

## Fasi BMAD

| Fase | Esito |
|---|---|
| Analyst (recon) | Host e DNS misurati, vedi "Evidenze" |
| Architect | Postfix + Dovecot (virtuali, LMTP, SASL) + OpenDKIM, hostname `fixcity.eu`, IPv4 |
| Dev | 3 script, `TestSendmail` corretto + test, config deduplicata |
| ECC review | review indipendente degli script: 6 difetti, tutti corretti (sotto) |
| QA | `bash -n`, Pint, PHPStan; Pest non eseguibile su questo host (sotto) |
| Ops (utente, sudo + DNS) | **da fare**: vedi "Azioni rimaste" |

## Evidenze (2026-11-12, host 46.225.90.178 = record A di fixcity.eu)

- Gia' installati: Postfix 3.8.6 (attivo, `myhostname = sottana-com`, porta 25 aperta), OpenDKIM (senza chiavi),
  `postfix-mta-sts-resolver`, swaks, certbot, ufw. **Mancava Dovecot.** sudo richiede password.
- `MAIL_MAILER=resend` -> `The fixcity.eu domain is not verified`.
- Postfix diretto -> Gmail `550-5.7.26 ... Gmail requires all senders to authenticate with either SPF or DKIM` (bounce in `/var/mail/ploi`).
- DNS (Hetzner): nessun MX, nessun SPF, DMARC `p=none` verso Mailtrap, CNAME DKIM Mailtrap rotti
  (`rwmt1.dkim.smtp.mailtrap.live.fixcity.eu.`: manca il punto finale), PTR generico Hetzner.
- Blacklist: **Barracuda LISTED** (`127.0.0.2`), Spamhaus pulito (verificato sul NS autoritativo), SpamCop/PSBL/Mailspike puliti.
- `docs/email/email-setup.md` dichiarava "✅ CONFIGURATO E OPERATIVO": non era vero, corretto.

## Lavoro parallelo: riconciliazione

Il commit `15f491884a` (altro agente, stesso giorno) ha aggiunto ingestione inbound via webhook
(`ProcessInboundMailAction`, `POST /api/inbound/{provider}/{token}`, tabella `inbound_emails`), il bridge
`mailtrap-sdk`, `notify:test-mail` e il runbook `bmad/email-infrastructure-audit-and-runbook.md`.
Quel runbook descrive **un altro host** (workstation `192.168.1.40`, Postfix `loopback-only`, `fixcity.local`) e
chiude con 5 "decisioni richieste". Questa story le prende per l'host pubblico:

| Decisione del runbook | Scelta |
|---|---|
| 1. hostname posta (`mail.fixcity.eu`?) | `fixcity.eu`: ha gia' A, PTR impostabile e certificato Ploi valido; `mail.` richiederebbe A + certificato nuovo senza benefici per un solo dominio |
| 2. porte 25/587/993 | esposte direttamente (IP pubblico, no NAT); 465 aggiunta; 143 spenta |
| 3. caselle | utenti virtuali Dovecot (`passwd-file`), nessun utente di sistema |
| 4. invio | Postfix diretto firmato DKIM (decisione utente); provider (`mailtrap-sdk`, `resend`) restano mailer alternativi |
| 5. root/DNS | script da lanciare con sudo; record DNS stampati dallo script |

Le due vie di ricezione convivono: le **persone** leggono via IMAP; un indirizzo destinato all'**applicazione**
puo' in futuro essere consegnato da Postfix al raw-MIME endpoint di `ProcessInboundMailAction` (transport `pipe`),
senza provider. Non attivato ora: serve una decisione su quale indirizzo.

Comandi di test, ruoli distinti: `notify:test-mail` = API Mailtrap; `notify:test-sendmail {to} --mailer=` = un
mailer qualsiasi di `config/mail.php` (default `sendmail`, cioe' il Postfix locale).

## Conflitti git risolti (stesso giorno, checkout condiviso col sync automatico)

Il sync ha committato marker in 6 file; `config/services.php` rompeva il bootstrap: **sito in 500**. Ogni file
studiato per intero con la storia (`git log`/`git show` dei due lati):

| File | Risoluzione e motivo |
|---|---|
| `config/services.php` | unione: i lati aggiungevano chiavi diverse (`mailgun/postmark/resend/ses` e `mailtrap-sdk`). Poi rimosse le **prime** definizioni duplicate di `postmark` (`POSTMARK_TOKEN`), `ses`, `resend` (`RESEND_KEY`): PHP tiene l'ultima, quindi erano codice morto; i valori effettivi (`POSTMARK_API_KEY`, `RESEND_API_KEY`) sono quelli in `.env` |
| `config/mail.php`, `config/local/fixcity/mail.php` | rimossi `mailtrap-sdk` e `postmark` duplicati, tenuta la definizione che vinceva (con `message_stream_id`) |
| `Modules/Notify/composer.json` | lato a 4 spazi (formato del resto del file) + `resend/resend-php` e `symfony/mailgun-mailer` dell'altro lato (gia' nel `composer.lock`); `zbateson/mail-mime-parser` del lavoro inbound conservato |
| `Themes/Sixteen/.../pages/auth/verify.blade.php` | tenuta la versione con `auth-link-button__loading`, `role="status"`, `aria-live`: il suo CSS e' in `components/auth/assets.blade.php` (anche *reduce-motion*). Prima scelta sbagliata (cercato il CSS solo in `resources/css`), corretta in avanti |
| `Modules/User/.../livewire/auth/verify.blade.php`, `Themes/TwentyOne/.../verify.blade.php` | tenuta la versione con `wire:target="resend"` e testo "sending" tradotto: lo spinner reagisce solo al resend |
| `Themes/Sixteen/docs/prompts/04.md` | documento: tenute entrambe le parti |

## Implementazione

- `bashscripts/tools/mail/setup-mail-server.sh` — installazione idempotente, backup in `/root/mail-setup-backup/`.
- `bashscripts/tools/mail/mailbox-add.sh` — caselle virtuali, password interattiva.
- `bashscripts/tools/mail/check-mail-dns.sh` — verifica senza sudo (DNS, PTR, blacklist, porte, servizi).
- `Modules/Notify/app/Console/Commands/TestSendmail.php` — argomento `to` (prima: indirizzo personale cablato
  nel codice), `--mailer` (prima: dichiarava sendmail ma usava il default), exit `FAILURE` se il trasporto
  lancia (prima: "sent successfully" sempre).
- `Modules/Notify/tests/Unit/Console/Commands/TestSendmailTest.php`.

### Difetti trovati dalla review ECC degli script (tutti corretti)

1. Utente autenticato poteva spedire come chiunque `@fixcity.eu` -> `smtpd_sender_login_maps` + `reject_sender_login_mismatch`.
2. `permit_mynetworks` sulla 25: ogni sito PHP del server poteva fare relay firmato DKIM -> rimosso (Laravel usa `sendmail`).
3. Record DKIM stampato come stringa unica > 255 caratteri -> spezzato a 250.
4. `mailbox-add.sh` cancellava righe via regex (`a.b@` colpiva `axb@`) -> confronto esatto con `awk`.
5. Link al certificato fissi: un certificato riemesso da Ploi avrebbe fermato Dovecot -> l'hook di rinnovo riallinea i link.
6. Servizio non attivo ma exit 0 -> lo script fallisce.

## Criteri di accettazione

- [x] Inventario di cio' che e' gia' installato (nessuna reinstallazione inutile).
- [x] Script idempotenti, `bash -n` ok, documentati in `bashscripts/docs/mail/mail-server.md`.
- [x] Nessun open relay, submission solo autenticata, mittente legato al login.
- [x] `TestSendmail` senza dati personali, onesto sull'esito; PHPStan ok sui file toccati.
- [ ] Script lanciato con sudo, `check-mail-dns.sh` tutto OK.
- [ ] MX, SPF, DKIM, DMARC, TLS-RPT pubblicati; PTR `fixcity.eu`; CNAME Mailtrap corretti o rimossi.
- [ ] Delisting Barracuda richiesto dopo PTR/SPF/DKIM.
- [ ] Gmail "Mostra originale": SPF, DKIM, DMARC = PASS; mail-tester.com 10/10.
- [ ] `MAIL_MAILER=sendmail` in `.env` di produzione + `config:cache`.

## Azioni rimaste (utente: sudo e pannelli esterni)

Vedi la procedura in `bashscripts/docs/mail/mail-server.md`: sudo script -> casella `hello@` -> DNS Hetzner + PTR
-> `check-mail-dns.sh` -> delisting Barracuda -> `.env` -> `notify:test-sendmail` -> Google Postmaster Tools.

## Verifica eseguita

- `bash -n` sui 3 script: ok. `check-mail-dns.sh` eseguito: 8 FAIL attesi prima dell'installazione (output nel doc).
- `vendor/bin/pint` sui file PHP toccati: passed. PHPStan sui file toccati: prima bloccato dal bootstrap rotto
  dai marker (vedi conflitti), dopo la risoluzione **0 errori**.
- Pest: **non eseguibile su questo host** (produzione): `SQLSTATE[HY000] [1045] Access denied for user 'marco'`
  dal `.env.testing`; anche il preesistente `SendMailCommandTest` fallisce 4/4 allo stesso modo. Da lanciare in sviluppo.
- Sito: 500 durante il conflitto, 200 dopo la risoluzione (`curl -L https://fixcity.eu/`).

## Filament Blueprint: pagina "Stato posta" (proposta, non implementata)

Per non dover aprire una shell per sapere se la posta funziona. Owner: Notify.

| Elemento | Specifica |
|---|---|
| Classe | `Modules\Notify\Filament\Pages\MailServerStatus extends XotBasePage` (mai `Filament\Pages\Page` diretto) |
| Navigazione | gruppo Notify, icona da `config` del modulo, etichette da `lang/{it,en}/mail_server_status.php` (niente `->label()`) |
| Widget | `MailDnsStatusWidget` (MX, SPF, DKIM, DMARC, TLS-RPT, PTR: OK/FAIL), `MailBlacklistWidget`, `MailQueueWidget` (`postqueue -j`, conteggio e messaggi piu' vecchi) |
| Logica | Spatie QueueableAction `Modules\Notify\Actions\Mail\CheckMailDeliverabilityAction::execute(string $domain): MailDeliverabilityData` (stessi controlli di `check-mail-dns.sh`, `dns_get_record`), risultato in cache 15 min |
| Azioni | "Invia mail di prova" (destinatario + mailer, riusa la logica di `notify:test-sendmail`), solo ruolo super-admin |
| Test | Pest: Action con resolver DNS finto; pagina accessibile solo al ruolo previsto |


---

## Fonte: `docs/stories/0143-marker-merge-senza-antenato-e-scoping-tenant.story.md`

---
created: 2026-12-22
updated: 2026-12-22
title: "Marker del merge senza antenato in Notify, scoping su tabella assente e PHPStan Modules a zero"
type: story
status: review
date: 2026-12-22
module: Notify
epic: quality-gates
related:
  - ../../../Xot/docs/stories/0415-phpstan-zero-dopo-sync-duplicati-e-test-safe.story.md
  - ../../../Xot/docs/stories/0413-migrazioni-solo-create-owner-gate.story.md
  - ../../../Xot/docs/adr/0075-niente-migrazioni-add-update-fix-solo-create-owner.md
qmd: "marker merge senza antenato comune 444326d survey_pdfs tabella assente ScopeRecordsToViewerAction policy abilita mancanti Filament allow migrazioni resuscitate MySQL usa e getta"
---

# Marker del merge senza antenato in Notify, scoping su tabella assente e PHPStan Modules a zero

## Context and Problem Statement

`phpstan analyse Modules` si fermava al bootstrap: il merge `444326d` di Notify (`f6e4830` + `94846f4`, senza
antenato comune) aveva committato i marker in 210 file, 82 PHP. Tolti i marker sono emersi 91 errori in 11 file di
Xot, User e Job, tutti arrivati con il sync. Come si integra il lavoro dei due lati senza scegliere un lato in blocco
e senza nascondere errori?

## Decision Drivers

- Nessun lavoro perso: il lato remoto porta policy deny esplicite, scoping per gestore, redazione dei log, `mergeData()`.
- Lo stile dei corpi vuoti e' quello locale (ADR Xot 0074).
- Niente baseline, ignore o cast per far tacere PHPStan.
- Dati sacri: nessun contatto con i database remoti.

## Considered Options

- Tenere un lato in blocco: perde funzioni o stile.
- Risolvere per classe di file, leggendo tutte le differenze PHP: scelta.

## Decision Outcome

Chosen option: "risolvere per classe di file", because i diff fra i lati erano piccoli e omogenei.

- PHP: logica del lato remoto, normalizzata con il `pint.json` locale. Migrazione `notifications`, lingua, `pint.json`,
  `.gitignore`, ADR 0003 e indici ADR/contratti: lato locale. `composer.json`/`package.json`: lato remoto.
- Documenti: fra due link si tiene quello che esiste; a parita', il lato remoto.
- `ScopeRecordsToViewerAction` e `MailTemplateResource` interrogavano `survey_pdfs`, che esiste solo con Quaeris: qui
  un admin di modulo con un gestore avrebbe avuto un errore SQL. Senza la tabella: nessuna riga (fail-closed).
- `BackupConfigurationCheck`: 41 regex di cui 29 distinte, in due copie gia' divergenti (alla copia delle credenziali
  annidate mancavano 4 pattern). Ora un solo elenco e un solo metodo.
- I test non dipendono piu' da classi di moduli o pacchetti non installati (Quaeris, Geo, AI, Cms, spatie/laravel-backup).

### Consequences

- Good, because PHPStan misura di nuovo il codice ed e' a 0.
- Bad, because in PTVX template mail, temi e contatti sono visibili solo al super-admin: manca il dato del
  proprietario. Va deciso se e' il comportamento voluto.

### Confirmation

- `phpstan analyse Modules` (cache nuova, config completa): exit 0, 0 errori.
- Pest su MySQL locale temporaneo (migrate da zero: 289 passi, exit 0):
  - `ScopeRecordsToViewerActionTest`: 3 passed; senza la guardia 1 failed (`no such table`).
  - `DescribeImportExportRunActionTest`: 7 passed.
  - `BackupConfigurationCheckTest`: 52 passed, 7 failed, identici con il file precedente.
  - Insieme delle regex confrontato prima/dopo: identico, tutte compilano.
- Notify (Policies, Enums, Contracts, Channels, Notifications, Feature Actions/Mail): 149 passed, 29 failed. Cause
  viste: rotta `login` assente, mailer non dichiarati in `config/mail.php`, layout natalizi assenti nel tema.
- Suite completa dei moduli, phpmd e phpinsights: non eseguiti.

## Aperto

- **Migrazioni resuscitate dal sync**: 33 file tolti il 2026-12-16 (ADR Xot 0075) sono tornati in Activity, Job, Lang,
  Notify, User; `MigrationsOnlyCreateOwnerTest` e' rosso. Rimozione da approvare, non eseguita.
- **Policy incomplete**: 70 policy concrete su 190 non dichiarano abilita' che Filament interroga (Performance 28,
  Progressioni 25, Incentivi 12, Sigma 4, IndennitaResponsabilita 1). `get_authorization_response()` risponde
  `allow()` se il metodo manca. Servono le regole di dominio: chi puo' vedere, modificare, eliminare.
- `Ptv\...\MessageResource` non ha un modello statico: la guardia sulle risorse la segnala.
- Numeri ADR doppi in Xot (0043, 0045, 0057) e ADR Rating `rating-morph-model-type-dual-form-permanent` senza numero.
- File presenti in un solo lato del merge (352 locali, 227 remoti): tenuti tutti, possibili documenti doppi.

## Lezione

- Un merge fra storie scollegate rende conflitto ogni differenza e riporta i file cancellati: dopo i marker si
  controllano le migrazioni con `git log --diff-filter=D`.
- Pest senza MySQL di sistema: `mysqld --no-defaults` con datadir temporaneo su 127.0.0.1 e variabili `DB_*`
  d'ambiente; `TestDatabaseGuard` resta attiva.
