---
title: "Invia notifiche: l'esito in una notifica Filament (messe in coda, saltati per canale, errori)"
type: story
module: Notify
status: done
updated: 2026-12-14
issue: 440
related:
  - 0057-invio-in-blocco-quota-resend.story.md
---

# Invia notifiche: dopo l'invio l'utente vede cosa è successo

## Segnalazione (Marco, 14/12/2026)

«Quando faccio invia notifiche deve apparire il solito Filament notification che ti mostra quante notifiche sono state
mandate, forse anche altri strumenti che potresti suggerire.»

## Causa

- `SendRecordsNotificationBulkAction` chiamava l'Action e scartava il risultato: nessuna notifica Filament.
- Il risultato stesso mentiva: `SendRecordNotificationAction` era `void` e saltava in silenzio i record senza recapito,
  quindi `successCount` contava `count($channels)` per ogni record, anche per chi non aveva email o cellulare.
- Le traduzioni `notify::actions.send_notification_bulk.notifications.*` esistevano ma nessun codice le usava.
- In HEAD l'Action singola conteneva un `dddx($to)` di debug (già tolto nella copia di lavoro in produzione).

## Fatto

- `SendRecordNotificationAction` ritorna i canali messi davvero in coda (contratto aggiornato).
- `SendRecordsNotificationAction` converte i canali in `ChannelEnum`, conta `successCount` sui canali in coda,
  `skippedByChannel` e `recordsReached` (`SendNotificationBulkResultData`, campi con default: compatibile).
- `SendRecordsNotificationBulkAction::resultNotification()`: notifica persistente; titolo «N notifiche messe in coda per
  l'invio», righe «Destinatari raggiunti», «Canale: N saltati perché senza recapito», errori col primo messaggio, rimando a
  Job › Jobs Falliti. Verde se tutto è partito, giallo se qualcuno è saltato o fallito, rosso se nulla è partito.
- «Messe in coda», non «inviate»: `RecordNotification` è `ShouldQueue`; il rifiuto del provider (quota Resend, story 0057)
  arriva dopo, nel worker.

## Verifica

- Test: `SendRecordsNotificationActionTest` (saltati per canale), `SendRecordsNotificationBulkActionTest` (titolo, righe,
  colori). PHPStan 0 sui file toccati.
- Flusso reale su clienti veri (`Notification::fake()`, transazione annullata, nulla inviato): azione montata su
  `ListClients`, 8 clienti, Email+SMS → notifica gialla «15 notifiche messe in coda per l'invio», «Destinatari raggiunti:
  8 su 8», «Mail: 1 saltato»; le notifiche finte registrate erano 15.

## Proposte (non fatte, da decidere)

- Anteprima nel modal prima di inviare: «Stai per inviare a N destinatari: X hanno email, Y no» (+ quota giornaliera
  del provider, vedi 0057).
- Storico degli invii in blocco (chi, quando, template, numeri) per poter rimandare ai soli saltati o falliti.
- Azione «Rimanda ai falliti» che rimette in coda i job falliti di quel template.
