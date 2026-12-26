---
created: 2026-12-22
updated: 2026-12-22
title: "Marker del merge senza antenato in Notify, scoping su tabella assente e PHPStan Modules a zero"
type: story
status: review
date: 2026-12-22
module: Notify
epic: quality-gates
related:
  - ../../../Xot/docs/stories/0415-phpstan-zero-dopo-sync-duplicati-e-test-safe.story.md
  - ../../../Xot/docs/stories/0413-migrazioni-solo-create-owner-gate.story.md
  - ../../../Xot/docs/adr/0075-niente-migrazioni-add-update-fix-solo-create-owner.md
qmd: "marker merge senza antenato comune 444326d survey_pdfs tabella assente ScopeRecordsToViewerAction policy abilita mancanti Filament allow migrazioni resuscitate MySQL usa e getta"
---

# Marker del merge senza antenato in Notify, scoping su tabella assente e PHPStan Modules a zero

## Context and Problem Statement

`phpstan analyse Modules` si fermava al bootstrap: il merge `444326d` di Notify (`f6e4830` + `94846f4`, senza
antenato comune) aveva committato i marker in 210 file, 82 PHP. Tolti i marker sono emersi 91 errori in 11 file di
Xot, User e Job, tutti arrivati con il sync. Come si integra il lavoro dei due lati senza scegliere un lato in blocco
e senza nascondere errori?

## Decision Drivers

- Nessun lavoro perso: il lato remoto porta policy deny esplicite, scoping per gestore, redazione dei log, `mergeData()`.
- Lo stile dei corpi vuoti e' quello locale (ADR Xot 0074).
- Niente baseline, ignore o cast per far tacere PHPStan.
- Dati sacri: nessun contatto con i database remoti.

## Considered Options

- Tenere un lato in blocco: perde funzioni o stile.
- Risolvere per classe di file, leggendo tutte le differenze PHP: scelta.

## Decision Outcome

Chosen option: "risolvere per classe di file", because i diff fra i lati erano piccoli e omogenei.

- PHP: logica del lato remoto, normalizzata con il `pint.json` locale. Migrazione `notifications`, lingua, `pint.json`,
  `.gitignore`, ADR 0003 e indici ADR/contratti: lato locale. `composer.json`/`package.json`: lato remoto.
- Documenti: fra due link si tiene quello che esiste; a parita', il lato remoto.
- `ScopeRecordsToViewerAction` e `MailTemplateResource` interrogavano `survey_pdfs`, che esiste solo con Quaeris: qui
  un admin di modulo con un gestore avrebbe avuto un errore SQL. Senza la tabella: nessuna riga (fail-closed).
- `BackupConfigurationCheck`: 41 regex di cui 29 distinte, in due copie gia' divergenti (alla copia delle credenziali
  annidate mancavano 4 pattern). Ora un solo elenco e un solo metodo.
- I test non dipendono piu' da classi di moduli o pacchetti non installati (Quaeris, Geo, AI, Cms, spatie/laravel-backup).

### Consequences

- Good, because PHPStan misura di nuovo il codice ed e' a 0.
- Bad, because in PTVX template mail, temi e contatti sono visibili solo al super-admin: manca il dato del
  proprietario. Va deciso se e' il comportamento voluto.

### Confirmation

- `phpstan analyse Modules` (cache nuova, config completa): exit 0, 0 errori.
- Pest su MySQL locale temporaneo (migrate da zero: 289 passi, exit 0):
  - `ScopeRecordsToViewerActionTest`: 3 passed; senza la guardia 1 failed (`no such table`).
  - `DescribeImportExportRunActionTest`: 7 passed.
  - `BackupConfigurationCheckTest`: 52 passed, 7 failed, identici con il file precedente.
  - Insieme delle regex confrontato prima/dopo: identico, tutte compilano.
- Notify (Policies, Enums, Contracts, Channels, Notifications, Feature Actions/Mail): 149 passed, 29 failed. Cause
  viste: rotta `login` assente, mailer non dichiarati in `config/mail.php`, layout natalizi assenti nel tema.
- Suite completa dei moduli, phpmd e phpinsights: non eseguiti.

## Aperto

- **Migrazioni resuscitate dal sync**: 33 file tolti il 2026-12-16 (ADR Xot 0075) sono tornati in Activity, Job, Lang,
  Notify, User; `MigrationsOnlyCreateOwnerTest` e' rosso. Rimozione da approvare, non eseguita.
- **Policy incomplete**: 70 policy concrete su 190 non dichiarano abilita' che Filament interroga (Performance 28,
  Progressioni 25, Incentivi 12, Sigma 4, IndennitaResponsabilita 1). `get_authorization_response()` risponde
  `allow()` se il metodo manca. Servono le regole di dominio: chi puo' vedere, modificare, eliminare.
- `Ptv\...\MessageResource` non ha un modello statico: la guardia sulle risorse la segnala.
- Numeri ADR doppi in Xot (0043, 0045, 0057) e ADR Rating `rating-morph-model-type-dual-form-permanent` senza numero.
- File presenti in un solo lato del merge (352 locali, 227 remoti): tenuti tutti, possibili documenti doppi.

## Lezione

- Un merge fra storie scollegate rende conflitto ogni differenza e riporta i file cancellati: dopo i marker si
  controllano le migrazioni con `git log --diff-filter=D`.
- Pest senza MySQL di sistema: `mysqld --no-defaults` con datadir temporaneo su 127.0.0.1 e variabili `DB_*`
  d'ambiente; `TestDatabaseGuard` resta attiva.
