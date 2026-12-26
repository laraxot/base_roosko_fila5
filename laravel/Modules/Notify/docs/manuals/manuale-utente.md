---
title: "Manuale utente — Notify"
type: user-manual
status: active
screenshot: assets/front-office-home.png
---

> Screenshot del front office condiviso, acquisito il 23 novembre 2026. È una superficie comune a più moduli: il manuale non attribuisce al modulo una UI propria se non documentata dalle fonti.

![Screenshot reale del front office](assets/front-office-home.png)

# Modulo Notify

## Scopo

Notify centralizza notifiche, template, log e canali di consegna (mail, SMS,
push, Telegram, WhatsApp e altri provider presenti nelle Actions). Le notifiche
sono normalmente attivate da eventi o da chiamate applicative, non da una route
web pubblica.

## Matrice attori

| Attore | Accesso o responsabilità verificata |
|---|---|
| Ospite | N/A per la gestione del modulo e dei template. |
| Utente autenticato | Può essere destinatario delle notifiche; la ricezione non implica accesso alla gestione dei canali o dei template. |
| Gruppo/ruolo | Il ruolo `notify::admin` apre il pannello del modulo e supera tutte le policy Notify: `NotifyBasePolicy` estende `UserBasePolicy`, quindi `XotBasePolicy::before()` ricava il ruolo dal namespace. Il ruolo `notify::operator` entra nel pannello ma non ha bypass. |
| Admin | La gestione BO avviene nel pannello Notify tramite Resource per contatti, template, notifiche, log e temi. |
| Super-admin | Entra in ogni pannello di modulo e supera le policy tramite `XotBasePolicy::before()`. |
| Operatore | N/A come ruolo specifico del modulo. |

## Flussi reali

1. Un evento o un'Action applicativa invoca l'invio di una notifica.
2. Notify costruisce il messaggio e seleziona il canale/provider configurato.
3. I template e i temi vengono gestiti dal pannello `notify::admin`.
4. Le notifiche database sono mostrate nel menu utente del pannello quando non
   sono disabilitate dalla configurazione.
5. Le route API ricevono webhook di posta in ingresso e gli esiti Mailjet;
   autenticazione del destinatario e gestione BO restano separate dai webhook.

## Prerequisiti

- Moduli User e Xot caricati.
- Provider e credenziali del canale configurati dall'applicazione. Per le email:
  [Configurare i provider email](configurazione-provider-email.md) (Resend, Mailtrap, Mailgun,
  Postmark, SES, Mailjet, SMTP: nomi `.env` ufficiali, screenshot delle pagine dei provider, prova
  da **Notify → Test → Send Email**).
- Auguri di Natale 2026: [scegliere il layout e provarlo](natale-2026-layout-email.md) (5 layout, prova
  email e SMS dal cluster Test).
- Queue/worker quando il canale o il flusso applicativo li richiede.
- Ruolo `notify::admin` o autorizzazioni equivalenti per la gestione Filament.
- Token/provider validi per gli endpoint webhook.

## Limiti

- `routes/web.php` non espone pagine web Notify autonome: il pannello Filament
  gestisce l'interfaccia.
- I webhook API sono endpoint tecnici per provider, non un'interfaccia per
  ospiti o utenti.
- La disponibilità effettiva di ciascun canale dipende dalla sua configurazione
  e dal provider esterno.

## Link a codice/docs

- Architettura
- [Pannello Notify](../../app/Providers/Filament/AdminPanelProvider.php)
- [Policy base](../../app/Models/Policies/NotifyBasePolicy.php)
- [XotBasePolicy](../../../Xot/app/Models/Policies/XotBasePolicy.php)
- [Invio notifiche](../../app/Actions/SendNotificationAction.php)
- [Invio a destinatario](../../app/Actions/SendNotificationToRecipientAction.php)
- [Webhook API](../../routes/api.php)
- [Resource template mail](../../app/Filament/Resources/MailTemplateResource.php)

