# Activity — audit trail e log attività — manuale superadmin

## Scopo

Registrare chi ha fatto cosa: azioni utente, cambiamenti ai modelli,
eventi memorizzati e snapshot, per audit e diagnosi. Il superadmin
garantisce permessi, configurazione e confini del modulo.

## Operazioni

1. Verifica in `SettingPage` le impostazioni del modulo.
2. Controlla che login/logout e cambiamenti ai modelli vengano
   registrati dopo ogni rilascio (prova con un'azione nota e cercala
   in «Attività»).
3. Gestisci i permessi di accesso al pannello: il log contiene dati
   personali e va limitato a chi ne ha davvero bisogno.
4. Pianifica retention e archiviazione di attività, snapshot ed
   eventi (`ActivityMaintenanceAction`); la politica di retention va
   decisa e documentata, non è automatica per default dichiarato.
5. Verifica in policy chi può usare oscuramento attributi sensibili e
   ripristino: sono le due azioni che alterano il registro.

## Confini da difendere

- Notifiche in **Notify**, utenti/permessi in **User**, job in
  **Job**, file in **Media**: Activity registra azioni, non duplica
  quei mattoncini.
- Nessun modulo log/audit duplicato montato accanto ad Activity.
- `LogViewer` non deve diventare il sostituto dei log di sistema:
  chiarisci in pagina cosa mostra.

## Da verificare

- Copertura reale event sourcing (CQRS) oltre `StoredEvent`/`Snapshot`
  e stato dei test.
- Esistenza in repo degli screenshot referenziati in
  `docs/manuals/screenshots.json` e loro aggiornamento a ogni cambio
  UI.

## Limiti e responsabilità

Il superadmin può tutto: ogni azione va fatta con motivo e, dove
possibile, lasciando traccia in Activity. Non usare il superadmin per
il lavoro quotidiano.

## Errori frequenti

- Permessi troppo larghi «per comodità» su un registro con dati
  personali.
- Moduli doppioni montati invece di fondere le funzioni nel
  mattoncino canonico.

## Screenshot

Gli screenshot reali esistenti sono elencati nel
[manuale admin](admin.md).

### Screenshot da catturare

- [ ] `activity-superadmin-setting.webp` — `SettingPage` con le
  impostazioni del modulo (superadmin, dati demo)
