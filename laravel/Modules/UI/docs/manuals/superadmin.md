# Manuale superadmin / sviluppatore — Modulo UI

## Scopo
Montare, comporre e mantenere la libreria UI nelle basi Laraxot:
componenti Blade (`app/View/Components/`), Livewire (`app/Livewire/`),
Filament (`app/Filament/{Actions,Blocks,Clusters,Components,Forms,
Pages,Resources,Tables,Widgets}`), asset in `resources/`, icone
(`docs/icon-system.md`, dipendenza `owenvoke/blade-fontawesome`),
localizzazione (`config/laravel-localization.php`, `lang/it/`),
regole (`app/Rules/`), modelli di presentazione (`Category`,
`Collection`, `FieldOption` — non anagrafiche di dominio).

## Accesso
Repository `laraxot/module_ui_fila5` — attenzione: esistono sia
`develop` (dove vivono questi manuali, root con residui legacy) sia
`dev` (metadati più completi, vecchi manuali); verificare sempre il
branch montato dalla base ospite — e base ospite: submodule in `laravel/Modules/UI`,
attivazione in `modules_statuses.json`, provider `UIServiceProvider`
e pannello Filament dichiarati in `module.json`.

## Operazioni passo passo
1. Montare il submodule in `laravel/Modules/UI` nella base ospite.
2. Attivare il modulo in `modules_statuses.json`; verificare provider
   e pannello in `module.json`.
3. Comporre i componenti UI nelle risorse/pagine dei moduli di
   dominio; non duplicare Blade/form nelle basi.
4. Aggiungere/aggiornare traduzioni in `lang/it/` (nomi reali:
   `actions.php`, `auth.php`, `blocks.php`, `calendar.php`,
   `collection.php`); rimuovere il file senza nome `lang/it/.php` e
   i file test `aws_test.php`/`awstest.php` dopo verifica.
5. Documentare in `docs/` consolidando i duplicati (vedi errori).

## Cosa non può fare (confini)
- Niente logica di business/anagrafiche di dominio in UI.
- Branding/layout finali restano alla base ospite.
- Non promettere accessibilità/temi chiaro-scuro senza verifica
  componente per componente.

## Errori noti e correzioni esatte
1. `composer.json`: nome/homepage già fila5 su entrambi i branch
   (verificato 2026-12-25); mancano vincoli `php`/Laravel/Filament
   in `require` e c'è la chiave non standard `require_comment`:
   dichiarare i vincoli reali, rimuovere la chiave.
2. Branch `dev`/`develop` divergenti (manuali solo su `develop`,
   `module.json` completo solo su `dev`): un branch canonico,
   manuali portati lì, submodule ospiti aggiornati.
3. `docs/` duplicati con/senza trattini → consolidare in `docs/wiki/`,
   nomi semantici unici, indice unico (`docs/00-index.md`).
4. `lang/it/.php`, `aws_test.php`, `awstest.php` → verificare e rimuovere.

## Errori frequenti
- Modulo non attivo: controllare `modules_statuses.json` e percorso
  submodule `laravel/Modules/UI`.
- Icone mancanti: dipendenza `owenvoke/blade-fontawesome` e
  `docs/icon-system.md`.
- Traduzioni mancanti: chiave assente in `lang/it/`.

## Screenshot da catturare
Su base ospite con ruolo superadmin e dati demo:
1. Catalogo componenti Blade/Livewire renderizzati.
2. Form/tabella/widget Filament UI in una risorsa demo.
3. Sistema icone (griglia icone usate) e tema chiaro/scuro se verificato.
