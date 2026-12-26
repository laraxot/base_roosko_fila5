---
title: "ADR — Una visita non scrive mai i file di lingua: chiavi mancanti spente anche in locale"
type: decision
status: accepted
date: 2026-12-23
created: 2026-12-23
updated: 2026-12-23
module: Lang
decision-makers: [Lang module owner]
supersedes: 0007-missing-translations-written-only-in-local.md
tags: [adr, lang, translations, runtime-write, repository]
related:
  - ../../app/Actions/SaveTransAction.php
  - ../../app/Actions/Filament/AutoLabelAction.php
  - ../../../../config/lang.php
  - ../contracts/save-trans-action.md
  - ../../tests/Feature/SaveTransActionDefaultTest.php
  - ../../tests/Unit/NoAutoWrittenUserMenuKeysTest.php
qmd: "0010 chiavi mancanti mai scritte visita locale save_missing_translations LANG_SAVE_MISSING_TRANSLATIONS"
---

# ADR: una visita non scrive mai i file di lingua

Supera [ADR 0007](0007-missing-translations-written-only-in-local.md) («solo in ambiente locale»).

## Contesto

- Con l'ADR 0007 `SaveTransAction::execute()` scriveva le chiavi mancanti quando `APP_ENV=local`, cioè su ogni macchina
  di sviluppo.
- `AutoLabelAction` ricava la chiave dalla classe che chiama: le voci del menu utente (`profile`, `billing`, `register`,
  `logout`) sono cercate nel namespace della pagina aperta. Ogni pagina nuova visitata in locale aggiungeva quindi
  `actions.<voce>.label => '<voce>'` (spesso con `icon` e `tooltip` uguali) al file di lingua della pagina, riscriveva il
  file con `var_export` e ne toglieva i commenti.
- Misurato il 2026-12-23 su `dev`: **171 file** di lingua con queste voci (418 voci), tutte con il valore uguale al nome.
  Sono inerti: `AutoLabelAction` non applica un testo uguale al nome del componente, quindi l'etichetta resta quella di
  Filament. Servivano solo a sporcare i diff (#1284, «chiavi di traduzione spazzatura»).

Domanda: chi decide che un'etichetta mancante diventi una riga in un file del repository?

## Driver della decisione

- I file di lingua sono sorgenti: cambiano solo per una scelta di chi li modifica o del traduttore dal pannello.
- Chi sviluppa deve poter raccogliere le chiavi di una pagina nuova, se lo chiede.
- Nessun file di lingua rotto in produzione (motivo dell'ADR 0007, che resta).

## Alternative scartate

- Lasciare il default locale e correggere solo la chiave del menu utente in `AutoLabelAction`: le voci del menu
  sparirebbero, ma ogni altro componente senza etichetta continuerebbe a riscrivere i file a ogni visita. E cambiare il
  criterio del chiamante cambia le chiavi di tutte le etichette già tradotte (vedi `findCallerFrame()`).
- Scrivere le chiavi mancanti fuori dal repository (in `storage/`): i file non verrebbero letti da `trans()`, e chi
  sviluppa dovrebbe comunque copiarle a mano.

## Decisione

- `SaveTransAction::execute()` scrive solo se `Config::get('lang.save_missing_translations', false)` è `true`, in ogni
  ambiente.
- L'interruttore sta in `laravel/config/lang.php` e legge `LANG_SAVE_MISSING_TRANSLATIONS` (assente = spento). La chiave
  morta `save_missing_translations` di `Modules/Lang/config/lang.php` (montata come `lang.lang`, mai letta) è tolta.
- `persist()`, il salvataggio dal pannello di traduzione, resta senza interruttore.
- Le 418 voci già scritte sono state tolte con un controllo semantico: per ogni file, l'array caricato dopo la modifica è
  uguale a quello di prima meno le sole voci con valore uguale al nome, e `php -l` passa. Le voci tradotte davvero (per
  esempio `'logout' => ['label' => 'Esci']`) restano: sono lette e non è provato che non servano.

## Conseguenze

- Pro: aprire pagine in locale non modifica più il repository; `git status` dopo una sessione di prova resta pulito.
- Contro: un'etichetta mancante non compare più da sola nel file; chi vuole raccoglierle accende
  `LANG_SAVE_MISSING_TRANSLATIONS=true`, apre le pagine e rilegge il diff.
- Resta aperto: la chiave delle voci del menu utente continua a dipendere dalla pagina (`AutoLabelAction`). Con la
  scrittura spenta non produce file, ma una voce tradotta in un solo namespace vale solo su quella pagina.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/SaveTransActionDefaultTest.php --group=LANG-SAVETRANS-INV-2`:
  in `local` senza configurazione non si scrive, neanche passando da `AutoLabelAction`.
- `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/NoAutoWrittenUserMenuKeysTest.php`: nessun file di lingua del
  repository contiene voci del menu utente scritte in automatico (`LANG-SAVETRANS-INV-11`), e la configurazione
  distribuita ha l'interruttore spento.
- Non eseguiti il 2026-12-23: il `vendor` della macchina era incompleto (niente `vendor/bin/pest`, niente `autoload.php`).
