# Manuale admin — Modulo UI

## Scopo
L'admin della base ospite **usa** UI indirettamente: le risorse
Filament dei moduli di dominio compongono `app/Filament/Forms`,
`Tables`, `Widgets`, `Blocks`, `Actions`, `Components` di UI.
UI non ha policy proprie (`app/Policies` assente): permessi e ruoli
sono quelli della base/moduli di dominio.

## Accesso
Pannello Filament della base ospite, con ruolo admin di quella base.
Nessun pannello UI separato da raggiungere.

## Operazioni passo passo
1. Entrare nel pannello Filament della base ospite.
2. Aprire una risorsa di dominio: form/tabella/widget mostrati sono
   componenti UI; compilare, filtrare, usare le azioni come da
   manuale del modulo di dominio.
3. Verificare le etichette italiane (`lang/it/actions.php`,
   `blocks.php`, `collection.php`): se manca una traduzione,
   segnalarla al superadmin con schermata e chiave visibile.

## Cosa non può fare
- Non modifica componenti, icone (`docs/icon-system.md`),
  localizzazione (`config/laravel-localization.php`) o regole
  (`app/Rules/`): è lavoro da superadmin/sviluppatore.
- Non gestisce utenti/permessi tramite UI.

## Errori frequenti
- **Cercare una voce di menu «UI»**: non esiste un'area di
  amministrazione UI; i componenti vivono nelle risorse di dominio.
- **Tema/accessibilità non uniformi**: dichiarati ma da verificare
  componente per componente; segnalare il componente preciso.

## Screenshot da catturare
Con ruolo admin su base ospite e dati demo:
1. Risorsa Filament con form+tabella UI affiancati.
2. Blocchi (`app/Filament/Blocks`) in una pagina (`Pages`/`Clusters`).
3. Dashboard con widget UI.
