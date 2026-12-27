# Manuali — Modulo UI (laraxot/module_ui_fila5)

## Indice
- [Utente normale](user.md)
- [Admin](admin.md)
- [Superadmin](superadmin.md)

## Che cos'è
UI è una **libreria di componenti e design system** Laraxot (Blade,
Livewire, Filament 5): componenti, blocchi, form, tabelle, widget,
icone, localizzazione. Non contiene logica di business né anagrafiche
di dominio (clienti, commesse, magazzino, personale stanno nei moduli
di dominio). Branding/layout finali restano alla base ospite.

## Tipi di utente che interagiscono davvero — e perché
Verifica sul codice (branch predefinito `develop`): `app/Filament/`
contiene `Actions, Blocks, Clusters, Components, Forms, Pages,
Resources, Tables, Widgets`; **non esiste `app/Policies`** (nessuna
policy/permesso proprio del modulo); `lang/it/` contiene traduzioni
di interfaccia (es. `actions.php, auth.php, blocks.php,
calendar.php, collection.php`).

| Tipo | Interagisce? | Perché |
|---|---|---|
| Utente normale (finale) | **No, non direttamente** | Nessun pannello, risorsa o permesso dedicato a lui in UI: vede i componenti UI *dentro* le schermate dei moduli di dominio della base ospite. |
| Admin (della base ospite) | **Indirettamente** | Usa form/tabelle/widget UI nelle risorse Filament degli altri moduli; non amministra UI come prodotto a sé. |
| Superadmin / sviluppatore Laraxot | **Sì, è il vero utilizzatore** | Monta il modulo come submodule `laravel/Modules/UI`, lo attiva in `modules_statuses.json`, compone componenti nelle basi, mantiene icone/localizzazione. |

Perciò i manuali user/admin dicono esplicitamente i limiti, senza
inventare funzioni; il manuale operativo è quello superadmin.

## Errori noti verificati (da correggere, non corretti qui)
1. **`composer.json`: nome `laraxot/module_ui_fila3` e homepage fila3**
   in repo `module_ui_fila5`. Evidenza: README preparato/verificato.
   Correzione esatta: `"name": "laraxot/module_ui_fila5"` e homepage
   `https://github.com/laraxot/module_ui_fila5`; poi riverificare
   versioni PHP/Laravel dichiarate.
2. **Branch predefinito `develop`** invece di `dev` come gli altri
   moduli. Evidenza: task + README verificato. Correzione: rinominare/
   impostare `dev` come default e aggiornare i submodule delle basi
   ospiti che puntano a `develop`.
3. **`docs/` duplicati**: molti file con nomi simili con/senza
   trattini (es. indice `docs/00-index.md`, `docs/components.md`,
   `docs/blade-components.md`, `docs/filament-components.md`,
   `docs/filosofia-modulo-ui.md`, `docs/icon-system.md`).
   Correzione: consolidare nel second brain `docs/wiki/` con nomi
   semantici unici, un solo file per argomento, redirect/indice unico.
4. **Accessibilità e temi chiaro/scuro dichiarati ma da verificare**
   componente per componente prima di prometterli (README verificato).
5. `lang/it/.php` (file senza nome, 466 byte) e file di test in
   produzione (`lang/it/aws_test.php`, `lang/it/awstest.php`):
   da rimuovere/ricollocare dopo verifica contenuto.

> Nota verifica: durante la stesura GitHub MCP ha risposto HTTP 429
> dopo le prime letture (struttura `app/Filament`, assenza
> `app/Policies`, elenco parziale `lang/it`); `routes/`, `config/`,
> `docs/`, `module.json`, `composer.json` e screenshot in repo
> restano da riverificare alla prossima finestra, senza ritentare
> ora (stop su 429).

## Screenshot
Nessuno screenshot referenziato: non verificata la presenza in repo
(429). Vedi sezione «Screenshot da catturare» in ciascun manuale.

## Guest e cap documentazione (regola 26 dicembre 2026)
- Manuale per ogni utente reale **e guest**: [guest.md](guest.md)
  si aggiunge a user/admin/superadmin; chi non interagisce è
  dichiarato nel suo manuale, senza funzioni inventate.
- `docs/` deve stare entro **100 file .md ricorsivi** e **10
  sottocartelle ricorsive**: verifica con
  `python3 scripts/check-docs-cap.py docs` (guard in `scripts/`).
  Layout canonico proposto: `docs/manuals/` (+`assets/`),
  `docs/wiki/`, `docs/adr/`, `docs/contracts/`, `docs/bmad/`;
  tutto il resto si consolida in `docs/wiki/` con nomi semantici,
  un file per argomento, link inbound aggiornati.
