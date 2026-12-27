---
title: "Hub del pannello principale /admin: una scheda per pannello di modulo"
type: reference
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
issue: "https://github.com/laraxot/base_roosko_fila5/issues/35"
qmd: "hub pannello principale admin MainDashboard schede pannelli moduli module.name module.description traduzioni GetModuleLabelAction GetAccessibleModulePanelsAction login area panels"
---

# Hub del pannello principale `/admin`

`Filament/Pages/MainDashboard` è la home del pannello principale (`XotBaseMainPanelProvider`). Mostra **una scheda per ogni
pannello di modulo che l'utente può aprire**, con il nome del lavoro e una riga di descrizione, e un pulsante «Apri».

| Pannelli accessibili | Cosa succede |
|---|---|
| nessuno | home pubblica `/{lingua}` se il progetto la espone, altrimenti la dashboard con la spiegazione `sections.no_modules` |
| uno | si va diretti al pannello |
| due o più | l'hub con le schede |

Titolo, voce di menu e sottotitolo sono tradotti (`xot::main_dashboard.title`, `.navigation.label`, `.subheading`); il gruppo del
menu laterale con i pannelli è `xot::main_dashboard.navigation.modules_group` («Aree di lavoro»). Le voci del menu usano gli
stessi nomi delle schede.

## Quali pannelli

`Actions/Filament/GetAccessibleModulePanelsAction`: i moduli del tenant (`GetModulesNavigationItems::getCachedModuleConfigs()`,
ordinati per `navigation_sort`) con un pannello `<modulo>::admin` registrato, per cui l'utente ha il ruolo `<modulo>::admin`
(la stessa regola della voce di menu) e `canAccessPanel()` dice di sì (utente attivo, non cancellato). Restituisce
`Datas/ModulePanelData`. La usano l'hub, il redirect di `mount()` e `Widgets/ModulesOverviewWidget` (che prima aveva descrizioni
scritte nel codice e moduli finti di ripiego).

Il super-admin senza ruoli `<modulo>::admin` resta com'era: nessuna scheda, redirect alla home pubblica.

## Convenzione delle traduzioni del modulo

Ogni modulo che compare nell'hub traduce sé stesso in `lang/{lingua}/module.php`:

```php
return [
    'name' => 'Magazzino',                                              // il nome del lavoro, non quello tecnico
    'description' => 'Aree, posizioni, unità di stoccaggio, movimenti e mappa.', // una riga: cosa ci si fa
    'panels' => [                                                       // facoltativo: nome dell'area sul login
        'admin' => 'Personale dell\'impianto',
        'customer' => 'Area clienti',
    ],
];
```

`Actions/Module/GetModuleLabelAction`:
- `execute($module)` / `execute($module, GetModuleLabelAction::DESCRIPTION)`: traduzione, altrimenti `name`/`description` di
  `config/config.php` del modulo, altrimenti il nome tecnico (o stringa vuota per la descrizione). I progetti senza `module.php`
  vedono quindi quello che vedevano prima;
- `translation($module, $key)`: solo la traduzione, o `null`.

## Login: in quale area si entra

`Pages/Auth/XotBaseLogin::getSubheading()` mostra sotto «Accedi» `<modulo>::module.panels.<tipo>` del pannello corrente
(`roosko::customer` => «Area clienti»), altrimenti `<modulo>::module.name`. Senza traduzioni nessun sottotitolo, come prima;
durante il codice MFA e con la registrazione attiva resta il sottotitolo di Filament.

## Conteggi

Le schede non mostrano conteggi: non esiste un contratto comune che dia «il numero che conta» di un modulo senza logica di
dominio in Xot. I badge di navigazione restano dentro ogni pannello.

## Test

- `tests/Feature/Filament/MainPanelHubTest.php`: traduzione e ripieghi, solo i pannelli con il ruolo, schede nell'hub, redirect
  con un solo pannello, etichetta del menu in it/en.
- `tests/Feature/Filament/MainDashboardWithoutModulesTest.php`: senza pannelli, spiegazione o home pubblica.
- `tests/Feature/Filament/PanelLoginAreaSubheadingTest.php`: sottotitolo del login.
