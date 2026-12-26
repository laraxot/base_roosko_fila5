---
title: "File parcheggiati — UI"
type: index
module: UI
status: active
created: 2026-12-18
updated: 2026-12-18
---

# File parcheggiati

File con estensione finta (`.no`, `.disabled`, `.disabled2`, `.fila3`) tenuti qui al posto di `app/`,
conservando il percorso d'origine sotto `app/`. In `app/` sta solo codice che gira; il guard
(`.github/workflows/guard.yml`, passo «Nessun file di backup sotto Modules/*/app») rifiuta le
estensioni finte.

| File | Cos'e' |
|---|---|
| `app/Http/Kernel.php.no` | Classe `Modules\UI\Http\Kernel` con estensione `.no`: non caricata. |
| `app/Filament/Widgets/UserCalendarWidget.php` in tre versioni (`.fila3`, `.disabled`, `.disabled2`) | Widget calendario basato su `FullCalendarWidget`: nessuna delle versioni e' caricata. |
| `app/Actions/Panel/ApplyCalendarToPanelAction.php.disabled` | Action che applica il plugin FullCalendar a un pannello Filament, con estensione `.disabled`: non caricata. |

I due `.disabled` sono arrivati dalla sincronizzazione del 2026-12-16 (commit `9d3cc58658`) e spostati qui
il 2026-12-18 (corsia A, story 1810, voce 1206): nessuno sa dire se vadano ripresi o buttati, e cancellarli
renderebbe la domanda irrecuperabile. Chi li riconosce li riporta in `app/` come codice vero oppure li
cancella scrivendolo qui.
