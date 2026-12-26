# Job — manuale admin

Scopo: accorgersi subito se i lavori in background si fermano e
capire perché.

Accesso: pannello `job/admin` (ruoli e permessi li decide la base
con User; il modulo non definisce ruoli propri).

## Operazioni (risorse e pagine reali)

1. Dashboard e JobMonitor/JobStatus: stato worker e code
   (widget `JobStatusWidget`, `QueueOverviewWidget`,
   `QueueListenWidget`).
2. Job (`JobResource`) e JobsWaiting: cosa è in coda e da quanto.
3. Job falliti (`FailedJobResource`): apri il dettaglio, leggi
   l'errore prima di qualsiasi rilancio; rilancia solo se l'azione è
   esposta nella base e la causa è risolta.
4. Batch (`JobBatchResource`): avanzamento dei lavori a lotti.
5. Import/Export (`ImportResource`, `ExportResource`,
   `FailedImportRowResource`): esiti e righe scartate. Chi crea
   import/export è il modulo di dominio, qui si leggono gli esiti.
6. Pianificazioni (`ScheduleResource`, pagina Scheduler): task su
   database, storico esecuzioni; crea/modifica con cautela.
7. JobManager e `SettingPage`: gestori e impostazioni esposte.

## Cosa non puoi fare

Correggere il codice di un job dal pannello; un rilancio senza aver
capito l'errore ripete il fallimento. Worker e scheduler di sistema
non si avviano da qui: sono della base ospitante.

## Errori frequenti

Worker fermo scambiato per coda vuota; schedule duplicata dopo una
modifica.

## Screenshot

Reali (manifesto `screenshots.json`, 2026-12-01, liste vuote):
`assets/job-admin-dashboard.webp`, `job-admin-jobs.webp`,
`job-admin-failed-jobs.webp`, `job-admin-job-batches.webp`,
`job-admin-job-monitor.webp`, `job-admin-schedules.webp`,
`job-admin-schedules-create.webp`, `job-admin-setting.webp`.
Da catturare: dettaglio job fallito con errore e storico schedule
(tabella in [README.md](README.md)).
