# Manuali Activity — audit trail e log attività

Scopo del modulo: registrare chi ha fatto cosa — azioni utente,
cambiamenti ai modelli, eventi memorizzati e snapshot — per audit e
diagnosi. È un mattoncino piattaforma: gli altri moduli non reinventano
log e cronologie propri.

## Stato reale (verificato nel codice)

- Modelli `Activity`, `StoredEvent`, `Snapshot`.
- Action di registrazione: `LogActivityAction`,
  `RecordSubjectActivityAction`, `LogModelCreatedAction`,
  `LogModelUpdatedAction`, `LogModelDeletedAction`,
  `LogUserLoginAction`, `LogUserLogoutAction`.
- `RedactModelAttributesAction` (oscuramento attributi sensibili prima
  della registrazione), `RestoreActivityAction`,
  `ActivityMaintenanceAction`.
- Superfici Filament: Attività (`ActivityResource`), Snapshot
  (`SnapshotResource`), Eventi memorizzati (`StoredEventResource`);
  pagine Dashboard, `ListLogActivities`, `LogViewer`, `SettingPage`;
  gruppo di navigazione «Monitoraggio».

## Pianificato / da verificare

- Copertura reale dell'event sourcing (CQRS) oltre ai modelli
  `StoredEvent`/`Snapshot`: da verificare, non promettere.
- Stato dei test in `tests/`: da verificare.
- `LogViewer`/`ListLogActivities` mostrano log applicativi: il confine
  con il log di sistema Laravel va chiarito in pagina, perché Activity
  registra azioni di dominio, non errori tecnici.

## Confini canonici

- Non è il log applicativo di Laravel e non sostituisce i log di
  sistema.
- Non invia notifiche: email, WhatsApp e push stanno in **Notify**
  (canali interni a Notify).
- Non gestisce utenti e permessi: stanno in **User**.
- Non è una coda di lavoro: i job stanno in **Job**.
- Documenti e file stanno in **Media**; Activity registra l'azione,
  non conserva il file.

## Tipi di utente che interagiscono davvero

| Tipo | Interagisce? | Perché |
|---|---|---|
| Utente normale | No, mai direttamente | Non ha un pannello Activity: le sue azioni vengono registrate automaticamente (login, logout, creazione/modifica/cancellazione modelli). Non vede il log e non deve fare nulla. Se gli serve una prova di un'azione, la chiede a un admin. |
| Cliente finale | No | Non ha account nel pannello e non vede il registro. |
| Admin | Sì, pannello Filament | Consulta attività, snapshot ed eventi con i permessi assegnati al ruolo. |
| Superadmin | Sì | Permessi, configurazione (`SettingPage`), retention, decisioni riservate e verifiche di confine. |

## Manuali

- [Utente normale](user.md)
- [Admin](admin.md)
- [Superadmin](superadmin.md)

Gli screenshot sono solo reali: quelli esistenti sono referenziati,
gli altri sono elencati come da catturare in ogni manuale. Nessun
mockup.

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/check-docs-cap.php` da eseguire prima di ogni push che tocca `docs/`.
