---
title: "Manuale Mailtrap — come impostarlo in Notify"
type: manual
status: active
module: Notify
updated: 2026-12-11
related:
  - ../contracts/check-mail-dns-action.md
  - ../contracts/send-mailtrap-mail-action.md
qmd: "manuale mailtrap notify sandbox live sending dominio dns cname dmarc token api notify:test-mail notify:check-dns services.mailtrap"
---

# Manuale Mailtrap — come impostarlo in Notify

Mailtrap ha due prodotti distinti, e Notify li usa per scopi diversi. Confonderli e' l'errore piu' costoso:
con le credenziali di produzione in sviluppo si scrive a indirizzi veri e si generano rimbalzi veri
(raccomandazione della [documentazione](https://docs.mailtrap.io/getting-started/before-you-start-sending)).

| Prodotto | A cosa serve | Dove usarlo |
|---|---|---|
| **Email Sandbox** | Cattura le mail senza consegnarle: si ispezionano HTML, link e intestazioni | sviluppo, staging, CI |
| **Live Sending** | Consegna reale da un dominio verificato | produzione |

## Cosa fa il codice (verificato)

| Pezzo | Dove | Note |
|---|---|---|
| Mailer SMTP di Laravel | `config/mail.php`, variabili `MAIL_*` | `.env.example` parte da `MAIL_MAILER=log`, porta `2525` (porta SMTP della Sandbox) |
| Invio via API (SDK) | `railsware/mailtrap-php ^3.18`, comandi `notify:test-mail` e `notify:test-mailtrap` | usa `MailtrapClient::initSendingEmails(isBulk: false)`, cioe' lo stream transazionale |
| Credenziali dei comandi | `config('services.mailtrap.api_key')` e `.test_recipient` | da `MAILTRAP_API_KEY` e `MAILTRAP_TEST_RECIPIENT`; la voce in `config/services.php` e' stata aggiunta il 2026-12-11, prima era `NULL` e i comandi uscivano sempre con «not configured» |
| Controllo DNS | `php artisan notify:check-dns [dominio]` | sola lettura; richiede `MAIL_DNS_DOMAIN` o l'argomento; confronta i 4 CNAME di `config/notify.php` (`mail_dns`) **e** il TXT DMARC |
| Invio raw | `SendMailtrapMailAction` | `Mail::raw` sul mailer configurato, vedi il [contratto](../contracts/send-mailtrap-mail-action.md) |

## Impostazione consigliata

| Ambiente | Prodotto | Credenziali | Mittente |
|---|---|---|---|
| Sviluppo / CI | Sandbox, **una sandbox per ambiente** | SMTP della sandbox (host `sandbox.smtp.mailtrap.io`, porta 2525) | qualsiasi |
| Staging | Sandbox dedicata | idem, credenziali diverse | qualsiasi |
| Produzione | Live Sending, stream **Transactional** | SMTP o token del dominio verificato | un sottodominio dedicato, per esempio `notifiche.example.com` |

Regole:

- **Mai** le credenziali di produzione fuori dalla produzione, e mai lo stesso token in due ambienti.
- Per le notifiche (reimposta password, conferme) usare lo stream **Transactional**; **Bulk** e' per le campagne.
- Un sottodominio dedicato separa la reputazione delle notifiche da quella del dominio principale.
- Ogni dominio ha le sue credenziali SMTP e i suoi token. Se l'account e' nella regione **EU** gli host sono quelli EU
  (per esempio `sandbox.smtp.eu.mailtrap.io`): controllare la regione dell'account prima di copiare un host.
- L'indirizzo e-mail del proprietario dell'account Mailtrap deve essere una casella monitorata (indicazione della documentazione).

## Passo 1 — Sandbox per sviluppo

Creare la sandbox (Email Sandbox → Create New Sandbox → nome «Development», «Staging», «QA»), copiare host, porta,
username e password dell'integrazione SMTP e metterli nel `.env` locale come `MAIL_MAILER=smtp`, `MAIL_HOST`,
`MAIL_PORT=2525`, `MAIL_USERNAME`, `MAIL_PASSWORD`. Con l'SMTP **non serve** un token API.

![Mailtrap: Setup & Configuration della Email Sandbox](assets/mailtrap-docs-sandbox-setup.png)

*Figura 1. Pagina «Setup & Configuration» della Sandbox: opzioni di integrazione e avvio rapido. Fonte: <https://docs.mailtrap.io/email-sandbox/setup>, catturata il 2026-12-11.*

## Passo 2 — Dominio di invio e DNS (produzione)

In Mailtrap si aggiunge il dominio di invio; la pagina elenca **4 CNAME** (verifica del dominio, due DKIM, tracciamento) e
**1 TXT** (DMARC). Si pubblicano nella zona DNS e si preme «Verify DNS Records». La propagazione puo' richiedere da 15 minuti a
24 ore. Se nelle e-mail compaiono link ad altri domini dell'azienda, vanno aggiunti e verificati anche quelli.

![Mailtrap: pagina Domains](assets/mailtrap-docs-sending-domain.png)

*Figura 2. Pagina «Domains»: guide passo passo per AWS Route 53, Cloudflare, DigitalOcean, GoDaddy, Google Cloud DNS, Namecheap, Squarespace. Fonte: <https://docs.mailtrap.io/general/sending-domain>, catturata il 2026-12-11.*

### Controllare i record da Notify

```bash
cd laravel
php artisan notify:check-dns notifiche.example.com
```

Il comando e' di sola lettura e stampa una riga per record. Lo stato puo' essere `ok`, `missing` (record assente),
`wrong-target` (punta altrove) oppure `missing-trailing-dot`.

**Trappola piu' frequente:** l'editor DNS completa il CNAME senza il punto finale e pubblica
`smtp.mailtrap.live.<zona>.` al posto di `smtp.mailtrap.live`. Mailtrap non verifica il dominio e la posta finisce in spam.
Il comando lo riconosce con `missing-trailing-dot`: in tal caso riscrivere il valore con il punto finale (`smtp.mailtrap.live.`).

## Passo 3 — Credenziali di invio dal dominio verificato

In **Live Sending → Sending Setup** si sceglie il dominio e lo stream (Transactional o Bulk), poi si passa da API a SMTP:
compaiono host, porta, username, password e TLS. Una volta verificato il dominio si puo' iniziare a inviare.

![Mailtrap: integrazione SMTP di Live Sending](assets/mailtrap-docs-live-sending-smtp.png)

*Figura 3. «SMTP integration» di Live Sending; nell'esempio della pagina si vede il pannello «Sending Setup» con dominio, stream e credenziali (dati dimostrativi). Fonte: <https://docs.mailtrap.io/email-live-sending/setup/smtp-integration>, catturata il 2026-12-11.*

## Passo 4 — Token API (per i comandi Notify)

I comandi `notify:test-mail` e `notify:test-mailtrap` usano l'API, quindi richiedono un token: Settings → API Tokens → Add Token,
nome libero, permessi minimi per il dominio.

![Mailtrap: pagina API Tokens](assets/mailtrap-docs-api-tokens.png)

*Figura 4. Pagina «API Tokens»: creazione, reset, scadenza ed eliminazione. Fonte: <https://docs.mailtrap.io/general/api-tokens>, catturata il 2026-12-11.*

Cose da sapere, tutte dalla documentazione:

- Un token nuovo **scade dopo 365 giorni** se non si imposta altro: mettere un promemoria o scegliere la scadenza di proposito.
- Dopo un reset il vecchio token vale ancora **12 ore**; i token scaduti vengono eliminati dopo 90 giorni.
- Se un token e' stato esposto, **eliminarlo** subito, non solo resettarlo.
- Aggiornare ogni posto che lo usa: `.env` locali, applicazioni, segreti della CI, worker.

Nel `.env` (valori veri solo in locale e sul server, mai nel repository):

```dotenv
MAILTRAP_API_KEY=
MAILTRAP_TEST_RECIPIENT=
MAIL_DNS_DOMAIN=notifiche.example.com
```

Dopo ogni modifica: `php artisan config:clear`.

## Passo 5 — Prova

```bash
cd laravel
php artisan notify:test-mail destinatario@example.com --subject="Prova Notify"
```

Esce con successo e stampa la risposta di Mailtrap; con la Sandbox la mail compare nella casella della sandbox, con il
dominio verificato negli Email Logs.

## Se qualcosa non va

| Messaggio o sintomo | Causa | Azione |
|---|---|---|
| `MAILTRAP_API_KEY is not configured (services.mailtrap.api_key)` | variabile assente nel `.env` oppure config in cache | impostare `MAILTRAP_API_KEY`, poi `php artisan config:clear` |
| `No recipient: pass the argument or set MAILTRAP_TEST_RECIPIENT.` | nessun destinatario | passare l'indirizzo come argomento o impostare `MAILTRAP_TEST_RECIPIENT` |
| `MAILTRAP_TEST_RECIPIENT is not configured` (solo `notify:test-mailtrap`, che non accetta argomenti) | destinatario non impostato | impostare `MAILTRAP_TEST_RECIPIENT` oppure usare `notify:test-mail <indirizzo>` |
| `Error sending test email. Check the application log for details.` | errore dell'API (token errato o scaduto, dominio non verificato) | leggere il log applicativo; verificare token, scadenza e dominio |
| `notify:check-dns`: `missing-trailing-dot` | CNAME senza punto finale | riscrivere il valore con il punto finale |
| `notify:check-dns`: `missing` su `_dmarc` | manca il TXT DMARC | aggiungere il TXT indicato da Mailtrap |
| Mail in spam in produzione | dominio non verificato o DNS non propagati | `notify:check-dns`, poi attendere la propagazione |
| Rimbalzi in sviluppo | credenziali di produzione usate in sviluppo | passare alla Sandbox |
| Test automatici tutti rossi con `APP_ENV is "local"` | configurazione in cache | `php artisan config:clear` prima dei test |

## Cosa non va mai in un'immagine o nel repository

Il repository e' **pubblico**. Uno screenshot della pagina di test SMTP e' gia' stato rimosso perche' mostrava la password
(laraxot/base_quaeris_fila5#284). Regole:

- niente token API, password SMTP, username, ID di sandbox o di account, indirizzi e-mail veri;
- niente `.env` e niente output di `config()` con valori;
- uno screenshot del dashboard si fa su **un account di prova**, con i valori coperti prima del salvataggio, e si controlla
  l'immagine a occhio prima del commit;
- se una credenziale e' finita in un'immagine, va **ruotata**, non basta togliere l'immagine.

## Limiti di questo manuale

Le immagini sono pagine **pubbliche** della documentazione Mailtrap. Il dashboard con l'account (`mailtrap.io/home`)
richiede l'accesso ed e' protetto da un controllo anti-bot: non e' stato aggirato e non ci sono schermate dell'account.
Per aggiungerle serve un account di prova e la procedura sopra.

## Fonti

- <https://docs.mailtrap.io/general/sending-domain>
- <https://docs.mailtrap.io/general/api-tokens>
- <https://docs.mailtrap.io/email-live-sending/setup/smtp-integration>
- <https://docs.mailtrap.io/email-sandbox/setup>
- <https://docs.mailtrap.io/getting-started/before-you-start-sending>
- <https://docs.mailtrap.io/integrations/sdk/php-integration>
- Codice: `Notify/app/Console/Commands/{SendTestMail,TestMailtrap,CheckMailDns}.php`, `Notify/app/Actions/Mail/CheckMailDnsAction.php`, `Notify/config/notify.php`
