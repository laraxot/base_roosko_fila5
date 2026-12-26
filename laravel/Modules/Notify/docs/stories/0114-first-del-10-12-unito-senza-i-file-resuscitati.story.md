---
created: 2026-12-10
document_type: story
updated: 2026-12-16
title: "Il 'first' del 10/12 unito alla storia locale senza i 33 file che l'unione aveva resuscitato"
status: review
date: 2026-12-10
module: Notify
related:
  - 0113-marcatori-del-merge-first-su-laraxot-dev.story.md
  - ../../../Xot/docs/adr/0050-view-per-convenzione-mai-dichiarata.md
qmd: "notify first force push unrelated histories merge resuscitati test-smtp-page-form screenshot 284 pull 2026-12-10"
---

# Il "first" del 10/12 unito alla storia locale, senza i file resuscitati

## Context and Problem Statement

Il 10/12 alle 11:01 `laraxot/dev` di Notify e' di nuovo un solo commit `first` (`138a9a0b29`), senza antenati comuni con
la storia locale (`cfc9963883`, 2422 commit). L'albero differisce in 88 percorsi: 53 sono contenuto nuovo (soprattutto la
rimozione di `$view` dell'ADR Xot 0050, story 0112, lang, `TemplateLabelsTest`), 35 sono versioni che la storia locale
aveva gia' e poi cancellato (`.up`, `.test`, copie minuscole, `resources/lang/*`, `.php-cs-fixer.dist.php` e le due
schermate `test-smtp-page-form.jpg` tolte per laraxot/base_quaeris_fila5#284). Come si riceve il remoto senza riscrivere
la storia e senza riportare indietro quei file?

## Decision Drivers

- Solo in avanti: niente reset, niente push forzato.
- Vince la versione piu' recente; una cancellazione e' una versione.
- Le schermate SMTP non devono tornare in un repository pubblico (#284).
- Le 47 correzioni che la root ha fatto su Notify il 3-4/12 (non presenti nel modulo) non si perdono.

## Considered Options

- Merge `--allow-unrelated-histories`: tutto il contenuto nuovo del `first`, i 35 file resuscitati restano cancellati.
- Prendere il `first` per intero.
- Lasciare il modulo sulla storia locale.

## Decision Outcome

Chosen option: "merge con i file resuscitati esclusi", because ogni blob di quei 35 file compare nella storia locale
prima della sua cancellazione: sono residui dell'unione delle due storie (story 0112), non lavoro nuovo.

Eccezione: le due anteprime `resources/views/filament/pages/preview-{mail,notification}-template.blade.php` seguono il
remoto insieme alla cancellazione delle copie in `filament/resources/...` (stesso contenuto, R100): da sole lascerebbero
le pagine senza vista. Restano quindi esclusi 33 file.

`SendSmsPage.php` e `SendSpatieEmailPage.php` sono cambiati sia nella root (`MailTemplateSelect` al posto di
`MailTemplate::all()`) sia nel `first` (via `$view`): `git merge-file` con base `cfc9963883`, nessun conflitto, sul disco
c'e' l'unione delle due modifiche.

### Consequences

- Good, because il modulo riceve tutto il lavoro di Marco del 9-10/12 e un push successivo non ha bisogno di forzare.
- Good, because il push del merge toglie di nuovo da `laraxot/dev` le due schermate SMTP.
- Bad, because le schermate restano nella storia del commit `first` sul remoto: la password Mailtrap va comunque ruotata.
- Neutral, because il `.gitignore` del `first` copre solo `**/test-smtp-page.jpg`, non le varianti `-form.jpg`.

### Confirmation

- `git diff --cached --name-status laraxot/dev` nel modulo: esattamente 33 `D`, la lista dei file resuscitati.
- Working tree non in stage del modulo == le 47 modifiche della root (`origin/dev` `404f18d8ab`).
- `php artisan --version` risponde; tutte le 403 pagine Filament dei moduli risolvono una vista esistente
  (`getView()` + `view()->exists()`).
- Pest non eseguito: errore 1045 sull'utente del database di test (stesso blocco del 1/12).

## Esito

Merge preparato con `--no-commit`: resta da concludere con `git commit` (lo fa l'utente).
