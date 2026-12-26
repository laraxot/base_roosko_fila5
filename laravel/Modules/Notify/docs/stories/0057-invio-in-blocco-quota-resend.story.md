---
title: "Invio in blocco: email non partite oltre la quota di Resend e job falliti persi"
type: story
module: Notify
status: in-progress
updated: 2026-12-14
issue: 439
related:
  - 0056-mailer-env-names-official.story.md
---

# Invio in blocco: perché dal record 594 della lista non è partito nulla

## Segnalazione (Marco, 14/12/2026)

Selezionati in `/techplanner/admin/clients` tutti i clienti non chiusi con email, inviato il template `buon-2026`: dal
record 594 della lista (nell'ordine della tabella, non per id) le email non sono arrivate.

## Causa (dal log, 15:19–15:21)

1. **Quota giornaliera di Resend esaurita**: «You have reached your daily email sending quota» su 321 clienti. Il limite è
   del piano Resend, non dell'applicazione: dopo circa 167 invii il provider ha rifiutato tutti gli altri.
2. **Limite di velocità**: 3 worker in parallelo superano le 10 richieste al secondo di Resend; il nuovo tentativo partiva
   subito e veniva respinto di nuovo: 6 clienti persi così.
3. **I falliti si sono persi**: `failed_jobs` in produzione aveva una colonna chiamata letteralmente `char(36)` invece di
   `uuid` (vecchia migrazione). L'insert del job fallito andava in errore, quindi niente `queue:retry`: coda e falliti vuoti.

## Fatto

- Migrazione Job `2026_12_14_000001_fix_failed_jobs_uuid_column` (rinomina solo se la colonna è rotta), applicata in
  produzione; test `FailedJobsUuidColumnTest`. Da ora un'email rifiutata resta tra i falliti e si rimanda con `queue:retry`.
- `RecordNotification::backoff()` = 10, 60, 300 secondi fra i tentativi; test `RecordNotificationBackoffTest`; `queue:restart`.
- Elenco dei 327 clienti non raggiunti (solo id e motivo) in `laravel/storage/xlsx/email-non-inviate-2026-12-14.json`
  (fuori da git).

## Da fare

- [ ] Rimandare `buon-2026` ai 327 clienti dopo il rinnovo della quota (o con un piano Resend più alto): con la quota
      giornaliera attuale vanno divisi su più giorni.
- [ ] [ATTESA-UMANO]: piano Resend: tenere la quota attuale e spezzare gli invii, o passare a un piano senza limite giornaliero?
