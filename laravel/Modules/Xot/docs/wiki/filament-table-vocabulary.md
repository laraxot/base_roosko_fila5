---
title: "Tabelle XotBase: filtri, azioni di riga, barra e stato vuoto"
type: reference
module: Xot
created: 2026-12-26
updated: 2026-12-26
qmd: "HasXotTable filtri dropdown reimposta grigio azioni di riga ActionGroup icona primaria tooltip selettore lista griglia toolbar stato vuoto empty state traduzioni"
related:
  - ../../app/Filament/Traits/HasXotTable.php
  - ../../app/Datas/FilamentFeaturesData.php
  - ../../tests/Unit/Filament/XotTableVocabularyTest.php
  - ./filament-panel-features.md
issues:
  - "https://github.com/laraxot/base_roosko_fila5/issues/35"
---

# Tabelle XotBase: filtri, azioni di riga, barra e stato vuoto

Regole di `HasXotTable` per tutte le tabelle XotBase (pagine elenco, `*Table` delle risorse, relation manager, widget).
Nascono dall'audit UI/UX di Roosko (P1 «filtri sempre aperti», «stesse azioni disegnate in tre modi»), ma valgono per
ogni progetto: sono i default di Filament riallineati, non scelte di Roosko.

## Filtri

- **Disposizione:** menu a tendina nativo di Filament (`FiltersLayout::Dropdown`): imbuto accanto a ricerca e colonne,
  con il numero dei filtri attivi; i filtri applicati restano visibili come etichette sopra la tabella. Prima i filtri
  stavano sempre aperti sopra ogni lista e sul telefono riempivano la prima schermata.
- **Perché non `AboveContentCollapsible`:** chiuso, Filament lascia una riga intera con il solo imbuto sopra la barra
  (un'altra fascia quasi vuota); aperto spinge giù la lista. Il dropdown non costa righe, sul telefono si apre a tutta
  larghezza sopra la lista e si chiude con «Applica filtri».
- **Colonne del form:** nel dropdown al massimo 3 (Filament sceglie la larghezza dal numero di colonne: 2 = 2XL,
  3 = 4XL, oltre ricade sulla piu' stretta). Sopra la tabella resta «filtri + 1», massimo 6.
- **Un progetto** sceglie un'altra disposizione in `xra.php`: `'filament' => ['table_filters_layout' => 'above_content']`
  (valori di `FiltersLayout`). **Una tabella** sovrascrive `getTableFiltersLayout()`.
- **`deferFilters`:** invariato (`shouldDeferTableFilters()`, default `true`): «Applica filtri» nel piede del menu,
  «Reimposta» nell'intestazione.
- **«Reimposta» non distruttivo:** Filament lo disegna come link `danger`. Il pulsante rosso pieno visto nell'audit
  veniva dal `configureUsing` di Lang che forzava `->button()` su ogni azione (vedi Lang
  `docs/contracts/auto-label-action.md`, INV-7); tolto quello resta il link, e qui diventa grigio
  (`filtersResetAction()`). Il badge del trigger e' grigio a riposo e primario solo con filtri attivi.

## Azioni di riga

`normalizeTableRecordActions()` applica un solo vocabolario a quello che restituisce `getTableActions()`, anche quando
una tabella lo ridefinisce con `EditAction::make()` / `DeleteAction::make()`:

| Azione | Come appare |
|---|---|
| primaria: la prima `ViewAction`, altrimenti la prima `EditAction` | icona con tooltip (`iconButton()`) |
| altre CRUD: modifica, elimina, elimina definitivamente, ripristina, duplica, scollega, dissocia | voci del menu «Azioni» (`ActionGroup` grigio, icona a tre punti) |
| azioni di dominio (`Action::make()`, `*TableAction`) | come le scrive la tabella, tra l'icona e il menu |

- L'eliminazione non e' mai un pulsante rosso pieno su ogni riga; la conferma resta quella di `DeleteAction`.
- L'eliminazione di gruppo resta tra le azioni di massa (`getTableBulkActions()`).
- Azioni allineate a sinistra (`getTableRecordActionsAlignment()`): l'icona primaria non si sposta nelle righe senza menu.
- **Opt-out:** `shouldNormalizeTableRecordActions(): bool` → `false` per una tabella che disegna da se' le azioni.

## Barra della tabella

Il selettore lista/griglia (`TableLayoutToggleTableAction`) e' in `getTableToolbarActions()`, cioe' nella barra con
ricerca, filtri e colonne. Tra le azioni d'intestazione era quasi sempre l'unica (il «Nuovo» sta nell'intestazione della
pagina) e Filament disegnava una card vuota sopra la lista. Sotto 640 px la barra resta su una riga
(`resources/css/panel-shell.css`).

## Stato vuoto

| Situazione | Titolo | Descrizione | Azione |
|---|---|---|---|
| lista vuota | `<tabella>.table.empty_state.heading`, altrimenti `xot::table.empty_state.heading` («Nessun elemento in «Etichetta»») | `<tabella>.table.empty_state.description`, altrimenti `xot::table.empty_state.description` | «Nuovo …» della risorsa (`XotBaseResource::createActionLabel()`), se c'e' la pagina `create` e `canCreate()` |
| ricerca o filtri attivi | `xot::table.empty_state.filtered.heading` | `xot::table.empty_state.filtered.description` | «Azzera filtri e ricerca» |

La spiegazione di dominio si scrive solo nel file di lingua della tabella, senza codice. Esempio (Waste, `lang/it/fir.php`):

```php
'table' => [
    'empty_state' => [
        'heading' => 'Nessun formulario registrato',
        'description' => 'Ogni trasporto di rifiuti viaggia con un formulario: registralo qui prima di accettare il carico in arrivo o di spedirlo.',
    ],
],
```

Hook per i casi che servono codice: `getTableEmptyStateHeading()`, `getTableEmptyStateDescription()`,
`getTableEmptyStateIcon()`, `getTableEmptyStateActions()`.
