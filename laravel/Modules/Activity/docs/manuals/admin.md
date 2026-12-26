# Activity — audit trail e log attività — manuale admin

## Scopo

Registrare chi ha fatto cosa: azioni utente, cambiamenti ai modelli,
eventi memorizzati e snapshot, per audit e diagnosi.

## Accesso

Pannello admin Filament, con i permessi assegnati al tuo ruolo.
Superfici: Attività (`ActivityResource`), Snapshot
(`SnapshotResource`), Eventi memorizzati (`StoredEventResource`);
pagine Dashboard, `ListLogActivities`, `LogViewer`, `SettingPage`;
gruppo di navigazione «Monitoraggio». Se una superficie non compare,
il tuo ruolo non ha il permesso: chiedi al superadmin, non cercare
scorciatoie.

## Operazioni

1. Accedi al pannello admin e apri il gruppo «Monitoraggio».
2. In «Attività» cerca per Nome Log, Descrizione, Tipo Soggetto o
   Tipo Causatore per ricostruire chi ha fatto cosa.
3. Apri il dettaglio di un'attività per vedere soggetto, causatore e
   cambiamenti prima/dopo.
4. Usa `LogViewer` e `ListLogActivities` per i log applicativi —
   attenzione: sono log tecnici, diversi dall'audit di dominio di
   «Attività».
5. Consulta Snapshot ed Eventi memorizzati per lo stato salvato e gli
   eventi di dominio.

## Stato reale e limiti

- La registrazione è automatica (login/logout e cambiamenti ai
  modelli tramite le Action del modulo): non si inseriscono attività
  a mano per «sistemare» la storia.
- Non modificare o cancellare attività: l'audit deve restare fedele.
- Oscuramento attributi sensibili (`RedactModelAttributesAction`) e
  ripristino (`RestoreActivityAction`) sono azioni delicate: solo con
  motivo documentato e permesso esplicito. Chi può eseguirle va
  verificato in policy prima del go-live.
- Copertura event sourcing oltre `StoredEvent`/`Snapshot`: da
  verificare, non prometterla a chi chiede.

## Errori frequenti

- Confondere `LogViewer` (log tecnico) con «Attività» (audit di
  dominio).
- Cercare qui documenti o file: stanno in **Media**; qui c'è solo la
  registrazione dell'azione.
- Cercare qui utenti e permessi: stanno in **User**.

## Screenshot

Screenshot reali già presenti in repo (catturati dall'app, vedi
`docs/manuals/screenshots.json`):

- `docs/manuals/assets/activity-admin-login.webp`
- `docs/manuals/assets/activity-admin-dashboard.webp`
- `docs/manuals/assets/activity-admin-activities.webp`
- `docs/manuals/assets/activity-admin-activities-create.webp`
- `docs/manuals/assets/activity-admin-log-viewer.webp`
- `docs/manuals/assets/activity-admin-setting.webp`
- `docs/manuals/assets/activity-admin-snapshots.webp`
- `docs/manuals/assets/activity-admin-snapshots-create.webp`
- `docs/manuals/assets/activity-admin-stored-events.webp`
- `docs/manuals/assets/activity-admin-stored-events-create.webp`
- `docs/screenshots/event-detail-page.png`

### Screenshot da catturare

Da catturare quando l'app gira con dati di esempio, nessun mockup:

- [ ] `activity-admin-activity-detail.webp` — dettaglio attività di
  modifica modello con cambiamenti prima/dopo (admin, gruppo
  «Monitoraggio» → Attività → dettaglio, dati demo)
- [ ] `activity-admin-log-viewer-filter.webp` — `LogViewer` con
  filtro per livello applicato (admin)
