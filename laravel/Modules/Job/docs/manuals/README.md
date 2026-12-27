# Manuali Job — indice

Scopo: monitorare code Laravel, job falliti e batch, import/export
e scheduler di task su database. Pannello `job/admin` (provider
`Modules\Job\Providers\Filament\AdminPanelProvider` in `module.json`).

## Stato reale e pianificato

Reale nel codice censito: modelli `Job`, `FailedJob`, `JobBatch`,
`JobsWaiting`, `Task`, `Schedule`, `ScheduleHistory`, `Frequency`,
`Import`, `Export`, `FailedImportRow`; Actions per eseguire task,
descrivere job in coda/falliti/batch, costruire il comando worker e
gestire lo scheduler; UI Filament di monitoraggio.

Non promesso dal modulo da solo: worker e scheduler di sistema
attivi (li fornisce la base ospitante), correzione del codice di un
job dal pannello, esito delle notifiche (sta in Notify).

## Ruoli veri

Il modulo non definisce ruoli propri nel codice censito (nessuna
cartella `app/Policies`, nessun riferimento a superadmin): chi entra
nel pannello `admin` lo decide la base ospitante con il modulo User.

| Ruolo | Interagisce? | Dove |
|---|---|---|
| Utente normale | No | Vede solo effetti nella base: [user.md](user.md) |
| Admin della base | Sì | Pannello `job/admin`: [admin.md](admin.md) |
| Superadmin della base | Come admin, nessuna funzione in più | [superadmin.md](superadmin.md) |
| Moduli di dominio | Non sono ruoli umani | Definiscono i job; Job li osserva e governa |

## Confini

Non sostituisce il sistema di code di Laravel né il worker di
sistema: lo osserva e lo governa. La logica dei singoli job resta
nei moduli che li definiscono; documenti e firma stanno in Media.

## Screenshot

Reali secondo il manifesto `docs/manuals/screenshots.json`
(catturati il 2026-12-01 su istanza di prova con liste vuote: lo
stato «Nessun risultato» è reale): `assets/job-admin-*.webp` (login,
dashboard, jobs, failed-jobs, job-batches, job-managers,
job-monitor, schedules, schedules-create, setting).

Da catturare, esattamente:

| File da produrre | Ruolo | Schermata | Dati | Deve vedersi |
|---|---|---|---|---|
| `assets/job-admin-failed-job-detail.webp` | Admin della base | Dettaglio job fallito | 1 job sintetico fallito | Messaggio di errore leggibile |
| `assets/job-admin-schedule-history.webp` | Admin della base | Storico di una pianificazione | 1 esecuzione riuscita, 1 fallita | Esiti e orari distinti |

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/check-docs-cap.mjs` da eseguire prima di ogni push che tocca `docs/`.
