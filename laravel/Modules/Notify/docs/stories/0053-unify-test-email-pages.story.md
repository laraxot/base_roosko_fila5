---
title: "STORY — Cluster Test: email che non arriva senza errori → pagina email unica Spatie, invio sincrono, diagnostica"
type: story
status: done
date: 2026-12-11
module: Notify
decision-makers: Marco Sottana
qmd: "notify cluster test send spatie email page queue worker sincrono unificazione SendEmail SendEmailPage SendAwsEmailPage mail templates diagnostica"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/423"
related:
  - ../contracts/send-mail-template-now-action.md
  - ../adr/0003-notify-owns-delivery-contract.md
  - ../adr/0006-test-cluster-sends-synchronously-from-enums.md
---

# Cluster Test: un'unica pagina email Spatie che invia subito e mostra l'errore

## Context and Problem Statement

Da `/notify/admin/test/send-spatie-email-page` l'invio a un indirizzo reale mostrava «check your
email client» ma l'email non arrivava, senza alcun errore. Causa: `RecordNotification` e'
`ShouldQueue`, `QUEUE_CONNECTION=database` e **nessun queue worker** e' attivo (verificato
2026-12-11: 2 job `RecordNotification` in `jobs`, attempts=0, nessun processo `queue:work`).
In piu' il cluster aveva quattro pagine email sovrapposte (`SendEmail`, `SendEmailPage` — stesso
contratto, codice quasi identico —, `SendAwsEmailPage`, `SendSpatieEmailPage`), tre delle quali
senza gestione errori. Il cluster Test serve a provare i canali: come lo rendiamo onesto?

## Decision Drivers

- Reclamo utente: nessun errore visibile quando l'invio fallisce o non parte.
- Decisione di progetto: i contenuti email passano da spatie/laravel-database-mail-templates.
- Una pagina di prova deve esercitare lo stesso codice della produzione (`RecordNotification::toMail()`).
- Non rompere URL esistenti; niente cancellazione di file.

## Considered Options

- Status quo (pagine separate, invio in coda).
- Avviare un worker / `schedule:run` (infrastruttura di produzione: decisione dell'utente).
- **Action sincrona + pagina unica con selettore mailer e diagnostica; vecchie pagine → redirect.**

## Decision Outcome

Scelta: **Action sincrona + pagina unica**, perche' rende l'esito verificabile subito e unifica
i tre form senza perdere funzioni (il «AWS» diventa `?mailer=ses`).

- `SendMailTemplateNowAction` (contratto `NOTIFY-MAILNOW-INV-1..5`): costruisce il messaggio con
  `RecordNotification::toMail()` e lo spedisce con `Mail::mailer($mailer)->send()` senza coda.
- `SendSpatieEmailPage`: destinatario precompilato con l'email dell'utente, select **mailer**
  (chiavi di `config('mail.mailers')`), template, corpo opzionale come dato extra; callout
  «Configurazione email» con mailer di default, mittente, coda e avvisi (mailer di default non
  definito, notifiche ferme in coda); errore persistente `Classe: messaggio` + `report()`;
  successo con mailer e Message-ID.
- `SendEmail`, `SendEmailPage`, `SendAwsEmailPage`: estendono la pagina unica, fuori dalla
  navigazione, `mount()` reindirizza (AWS con `mailer=ses`).
- `TestSmtpPage`: stesso trattamento errori (prima eccezione grezza / falso successo).

### Consequences

- Buono: l'utente vede subito se il server ha accettato il messaggio o perche' no.
- Buono: una sola pagina email; l'avviso in coda rende visibile il problema di produzione.
- Cattivo: la pagina non prova il percorso *in coda*; quello dipende dal worker (vedi Aperti).

## Confirmation

- `tests/Feature/Actions/Mail/SendMailTemplateNowActionTest.php` (5 test) +
  `tests/Unit/Architecture/TestClusterAuthorizationTest.php` (33): 38 passed.
- PHPStan (livello progetto) sui file toccati: 0 errori. Render Livewire reale della pagina e
  redirect di `SendAwsEmailPage` verificati via tinker con la config di produzione.

## Aperti ([ATTESA-UMANO])

1. **Nessun queue worker in produzione**: tutte le `RecordNotification` (inviti, registrazioni…)
   restano in `jobs`. Serve un daemon `php artisan queue:work` (Ploi → Queue) o `schedule:run`
   in crontab. Decisione infrastrutturale.
2. **`.env` vs config cache**: `.env` ha `MAIL_MAILER="mailtrap"` (mailer non definito in
   `config/mail.php`) e `MAIL_FROM_ADDRESS=amministrazione@...`, mentre la cache attiva usa `smtp`
   e `marco@...`. Un `config:clear`/`config:cache` (anche `composer test`!) rompe l'invio di
   tutte le email. Correggere `.env` prima di rigenerare la cache.
3. I 2 job fermi in coda: eliminarli o elaborarli (`queue:work --once`) — partono email reali.

## Seguito

Estesa da [unify-test-cluster-channels](0055-unify-test-cluster-channels.story.md) (#424): la pagina canonica ora e' `SendEmail`, `SendSpatieEmailPage` e' un redirect.
