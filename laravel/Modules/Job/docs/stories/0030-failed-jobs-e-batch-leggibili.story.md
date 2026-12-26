---
title: "Failed jobs e job batches leggibili: che job, per chi, che errore, dove, cosa fare"
type: story
module: Job
status: done
updated: 2026-12-14
issue: 437
---

# Failed jobs e job batches leggibili

## Richiesta (Marco, 14/12/2026)

«Controlla e migliora /job/admin/failed-jobs per capire meglio l'errore; capisci che errore fosse e come correggerlo.»
Poi: «migliora anche /job/admin/job-batches».

## L'errore (unico failed job, #194)

- Job: `Filament\Notifications\DatabaseNotification` «Importazione completata — 691 rows imported», destinata all'utente
  che aveva lanciato l'**import clienti** (batch `9ddf78aa…`, 7 job, 0 falliti: l'import era riuscito, si è persa solo la
  notifica nella campanella). Server di allora: vecchio hosting.
- Causa: `SQLSTATE 1265 Data truncated for column 'notifiable_id'`: gli utenti hanno ID UUID, la colonna allora non lo era.
- Oggi: `user.notifications.notifiable_id` è `char(36)` (migrazione User `2026_06_10_134000_create_notifications_table`).
  Verificato con un invio vero in transazione annullata: la riga si salva con l'UUID. **Già corretto alla fonte.**
- Riprovarlo non serve: l'utente destinatario non esiste più e il payload ha la chiave `uuid` rinominata `char(36)`
  (un vecchio cerca-sostituisci sui dati), per cui il record non ha UUID e `queue:retry` non lo trova. Va eliminato (scelta di Marco).
- Coda: due `queue:work database` attivi (verificato), quindi le notifiche in coda oggi partono.

## Prima

Lista con chiavi al posto delle etichette (`failed_at`, `retry_all`), payload (array) e eccezione grezzi troncati con il percorso
del server, nessun nome del job, nessun destinatario, nessun dettaglio; batch Filament senza nome (riga vuota), opzioni
serializzate illeggibili, nessuno stato.

## Decisione

- `DescribeFailedJobAction`: job, oggetto (titolo della notifica), destinatario (classe + ID dal ModelIdentifier), tipo di
  eccezione, messaggio senza percorso, punto (percorso dalla radice dell'app), righe del codice dell'app nello stack (senza vendor
  e entry point), **suggerimento** per errori noti (1265, 1062, 1054, 1146, 2002, ModelNotFound, timeout). Non deserializza:
  le classi del payload possono non esistere più.
- Lista failed jobs: «Fallito» relativo con data in tooltip; «Job → per chi»; «Errore e cosa fare»; tipo in badge; cerca nel
  payload e nell'eccezione; «Riprova» per riga (solo se c'è l'UUID), «Riprova tutti» / «Elimina tutti» con conferma che spiega.
- Scheda: «Cosa è successo» (diagnosi) e «Dettagli tecnici» chiusi (eccezione completa e payload formattati).
- `DescribeJobBatchAction` + lista batch: nome ricavato («Importazione #1»), stato in badge, avanzamento `fatti / totali (%)`,
  falliti in rosso, durata; scheda senza le opzioni serializzate.
- Comandi Artisan: fissi (`queue:retry`, `queue:prune-batches`), argomento letto dal record lato server: coerente con ADR 0001.

## Segnalato, non toccato

- Connessione `mariadb` in config: non si apre su MySQL 8.4 (`Unknown collation utf8mb4_uca1400_ai_ci`); non usata (import su `mysql`).
- `JobBatchResource/Tables/JobBatchsTable.php`: codice morto (la risorsa risolve `JobBatchesTable`).
- File lang `it` riscritti in automatico dal LangServiceProvider con chiavi-etichetta (`submit`, `logout`…): non committati.

## Verifica

- `tests/Unit/Actions/DescribeFailedJobActionTest.php`, `DescribeJobBatchActionTest.php` + test Filament del modulo: 64 verdi.
- PHPStan 0 sui file toccati.
- Smoke Livewire in sola lettura: lista failed jobs con etichette, job, oggetto, errore e suggerimento; scheda #194 completa;
  batch «Importazione #1 · Completato · 7 / 7 (100%)»; nessuna chiave grezza nel testo visibile.
