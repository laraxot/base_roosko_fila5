---
updated: 2026-12-16
type: story
module: Xot
title: "Chi estende XotBase* non dichiara $view ne' $navigationIcon (regressione da merge + estensione a navigationIcon)"
status: in-progress
date: 2026-12-10
decision: chi estende una classe che inizia per XotBase non dichiara `protected string $view` ne' `protected static string|\BackedEnum|null $navigationIcon`; la base li ricava per convenzione (vista dal nome della classe, icona dalle traduzioni via NavigationLabelTrait)
references:
  - ../adr/0050-view-per-convenzione-mai-dichiarata.md
  - ../../../Notify/docs/bmad/stories/0114-contract-suffix-not-interface-fix.story.md
  - ../../../Notify/docs/prompts/01.md
qmd: "XotBase sottoclasse protected string view navigationIcon vietata convenzione HasConventionalView GetViewByClassAction NavigationLabelTrait transFunc regressione merge blade convenzionale"
scope:
  - "Modules/*/app: sottoclassi di classi XotBase* che dichiarano $view (con o senza valore) o $navigationIcon"
  - "Modules/Notify/app/Filament (20 file con marker di conflitto che bloccano il boot)"
  - "Modules/Notify/resources/views/filament/pages/setting.blade.php (stub vuoto da eliminare)"
  - "Modules/Xot/app/Filament/Widgets/XotBaseWidget.php (docblock rigo 57 contraddittorio)"
  - "Modules/Xot/tests/Unit/Filament (nuova guardia $navigationIcon)"
  - "Modules/Xot/docs/adr/0050-view-per-convenzione-mai-dichiarata.md (addendum navigationIcon)"
must_not_change:
  - "Le due basi legittime: XotBasePage::$view = '' e XotBaseWidget::$view (tipizzata in Filament, senza default va in errore)"
  - "Proprieta' sorelle di $view/$navigationIcon ($cluster, $slug, $title, $riskData...): la rimozione taglia SOLO la riga della property (ADR 0050, errore Trade)"
  - "Classi che estendono Filament direttamente senza base XotBase: il fix e' cambiare base, story separata del modulo owner"
  - "Icone di navigazione dei Cluster/Resource/Pagine-resource dove NavigationLabelTrait e' gia' nella catena: la property e' morta, si toglie e basta"
evidence:
  - "cd laravel && php artisan package:discover (boot: oggi fallisce su PreviewMailTemplate)"
  - "cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Filament/ViewIsResolvedByClassGuardTest.php"
  - "cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Filament/XotBaseSubclassesDoNotDeclareViewTest.php"
  - "snapshot getView()/getNavigationIcon() prima/dopo su istanza per ogni classe toccata"
approval_required: false
---

# Obiettivo

Ordine utente (prompt Notify `docs/prompts/01.md`, righe 3-6): «chi estende una classe che inizia per XotBase non deve avere `protected string $view` / `protected static string|\BackedEnum|null $navigationIcon`».

# Perché (logica)

- **$view**: `XotBasePage::getView()`, `HasConventionalView::getView()` e `GetViewByClass` calcolano la vista dal nome della classe (`GetViewByClassAction::executeInHierarchy()`). La dichiarazione nella foglia è ridondante (stesso nome ricavato), morta (la convenzione vince) o scorretta (blade fuori percorso che la convenzione non troverebbe: va spostato il blade, ADR Xot 0050).
- **$navigationIcon**: `NavigationLabelTrait::getNavigationIcon()` ricava l'icona dalla chiave lang `navigation.icon` (fallback `heroicon-o-question-mark-circle`). Dove il trait è nella catena (`XotBaseResource`, `XotBaseResourcePage`, `XotBaseCluster`, `Resources\Pages\XotBasePage`), la property dichiarata nella foglia non viene mai letta: è codice morto fuorviante. Dove la catena non ha il trait (`XotBasePage` delle Pages usa `TransTrait`, senza `getNavigationIcon`), la property è viva e va migrata: chiave lang con lo stesso valore heroicon + trait/valore verificato con prova before/after, mai rimozione a vuoto.
- PSR non impone questi nomi: sono convenzioni del progetto (un'informazione in un posto solo: nome della classe + file blade/lang). Dichiarare la property duplica l'informazione e, nel caso widget, la rideclarazione nuda (`protected string $view;`) azzera il default tipizzato della base → «must not be accessed before initialization».

# Stato trovato (2026-12-10)

- 20 file in `Modules/Notify/app` con marker di conflitto committati (HEAD = property rideclarata, laraxot/dev = rimossa): il boot (`package:discover`, PHPStan, Pest) è rotto su `PreviewMailTemplate`.
- Censimento grezzo `rg 'protected string $view'` / `'$navigationIcon'` in `Modules/*/app`: decine di dichiarazioni (pagine Dashboard, widget, colonne, campi Geo, cluster Test Notify, Resources Blog/AI/User...). L'addendum sera dell'ADR 0050 (2026-12-09) dichiarava «solo le due basi»: la regressione da merge + i casi mai migrati (widget nudi, campi/colonne, navigationIcon mai coperto) smentiscono lo stato.
- Stub vuoto reintrodotto: `Notify/resources/views/filament/pages/setting.blade.php` (solo `<x-filament::page>`), che sostituirebbe il form di `BaseSettingPage` per `Notify\SettingPage`.

# Piano

1. **Sbloccare il boot**: risolvere i 20 file Notify prendendo il lato senza rideclarazioni (`$view` via; tipi `@return` precisi upstream per le pagine Test, come da story Notify 0019); eliminare lo stub `setting.blade.php`.
2. **Censimento autoritativo**: eseguire le guardie Xot esistenti (`ViewIsResolvedByClassGuardTest`, `XotBaseSubclassesDoNotDeclareViewTest`) e uno script reflection per `$navigationIcon` (sottoclassi di `XotBase*` con property dichiarata nella foglia).
3. **Fix $view** (procedura ADR 0050): solo foglie; blade eventualmente spostato nel percorso convenzionale (contenuto invariato) o blade sottile con `@include` per viste condivise; prova `getView()` prima/dopo su istanza; `git diff` delle righe `-` per escludere rimozioni collaterali.
4. **Fix $navigationIcon**: property morta (trait nella catena) → rimozione + prova `getNavigationIcon()` invariato. Property viva (catena `XotBasePage` senza trait) → chiave lang `navigation.icon` con lo stesso valore + trait verificato getter per getter (label/group/title invariati), oppure rimozione dopo prova che il default coincide.
5. **Guardia nuova** per `$navigationIcon` in `Modules/Xot/tests/Unit/Filament/` (stessa forma della guardia $view) + **addendum ADR 0050** + correzione docblock `XotBaseWidget` (rigo 57: «Deve essere sovrascritta» contraddice la regola).
6. **Verifica**: boot, guardie verdi, PHPStan sui moduli toccati, Pest dei moduli owner toccati.

# Acceptance Criteria

- [ ] 0 marker di conflitto in `Modules/Notify/app`
- [ ] `php artisan package:discover` verde
- [ ] `ViewIsResolvedByClassGuardTest`: verde (solo `XotBasePage.php` + `XotBaseWidget.php` dichiarano `$view` con valore; nessuna foglia ridondante; ogni `$view` dichiarata esiste)
- [ ] `XotBaseSubclassesDoNotDeclareViewTest`: conteggio legacy abbassato o azzerato, mai alzato
- [ ] Nuova guardia `$navigationIcon`: verde (nessuna sottoclasse foglia di `XotBase*` la dichiara)
- [ ] Snapshot `getView()`/`getNavigationIcon()` prima/dopo allegati in evidence per le classi toccate
- [ ] PHPStan: 0 errori nuovi sui moduli/file toccati

# Fuori scope (debito documentato)

- Classi che estendono Filament direttamente (cambio base = story del modulo owner).
- `XotBaseField`/`XotBaseViewColumn`: la base ignora `$view` — dichiarazioni tolte solo se la foglia non usa `render()` (verifica per classe, backlog ADR 0050).
- Basi astratte di modulo (`BaseSettingPage` e simili): la loro `$view` è il contratto dei figli; si toglie solo-vector se la gerarchia la ricava già (prova per classe).
