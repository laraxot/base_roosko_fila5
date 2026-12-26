---
title: "I gemelli Resolve tornati accanto ai Get: un solo nome per classe"
type: story
status: review
date: 2026-12-22
module: Xot
epic: ai-semantics-code-quality
related:
  - ../adr/0016-action-names-get-not-resolve.md
  - ./0226-resolve-action-tornate-copia-non-spostamento.story.md
  - ./6033-semantica-ai-e-qualita-del-codice.story.md
  - ../../../../Activity/docs/stories/0070-gemelli-resolve-log.story.md
  - ../../../../Lang/docs/stories/0124-gemelli-resolve-locale.story.md
  - ../../../../Media/docs/stories/0099-gemelli-resolve-azioni.story.md
  - ../../../../Tenant/docs/stories/0030-alias-resolve-tenant-config.story.md
  - ../../../../UI/docs/stories/0068-gemello-resolve-blocco.story.md
  - ../../../../Ptv/docs/stories/0145-trait-getsiblingmodel.story.md
  - ../../../../User/docs/stories/0522-contratti-resolve-duplicati.story.md
  - ../../../../../../docs/wiki/concepts/ai-semantics-code-quality.md
qmd: "bmad story 4105 Resolve Get gemelli NoResolveActionNamingTest semantica ai un nome per concetto glossario contratti duplicati"
---

# I gemelli Resolve tornati accanto ai Get: un solo nome per classe

## Context and Problem Statement

La ricerca 2026 sulla leggibilità per agenti concorda su un punto operativo: un concetto, un nome, ripetuto in file, classi, test e contratti. L'ADR Xot 0016 vieta `Resolve*Action` e i trait `Resolves*`. La story 0226 li aveva tolti. Il 2026-12-22 `NoResolveActionNamingTest` è di nuovo rosso: 8 file `Resolve*Action` convivono con il gemello `Get*`, e il trait `ResolvesSiblingModel` è tornato. I chiamanti di produzione usano già `Get*`. Restano copie, un alias Tenant e contratti `resolve-*.md` accanto ai `get-*.md`. Come si ridà un solo nome senza cambiare il comportamento di produzione?

## Decision Drivers

- Un agente cerca per stringa: due nomi per la stessa operazione raddoppiano i falsi percorsi.
- Il corpo eseguibile dei gemelli, normalizzato il nome, coincide con il `Get*` (misurato oggi), tranne Tenant che è un alias.
- Nessun chiamante PHP di produzione usa le classi `Resolve*`.
- I test Pest che aprono il database sono rifiutati: `.env.testing` punta a `10.100.200.53`. Le guardie filesystem restano eseguibili.
- Le cartelle `app/Services` sono di nuovo presenti; `NoServicesTest` non parte per lo stesso rifiuto del database. Migrarle è un lavoro separato, con chiamanti reali (`RouteService` compare in decine di file).

## Considered Options

- Lasciare i gemelli e documentarli: la guardia resta rossa e i due nomi continuano a divergere.
- Trasformare ogni `Resolve*` in alias del `Get*`: resta un nome vietato con un secondo ingresso.
- Togliere copie, alias, test e contratti col nome vecchio; rinominare il trait in `GetSiblingModel`; un solo concetto canonico per la semantica AI.

## Decision Outcome

Chosen option: "togliere i nomi vietati e tenere il `Get*` già usato in produzione", because il comportamento resta nel gemello vivo e la ricerca diventa univoca.

### Consequences

- Good, because `NoResolveActionNamingTest` può tornare verde e ogni operazione ha un solo file.
- Good, because glossari e documenti di ingresso smettono di mostrare segnaposto o regole contraddittorie (baseline PHPStan, link morti).
- Bad, because `laravel/_ide_helper.php` è generato e può ancora citare `ResolveLogFilePathAction` finché non viene rigenerato.
- Bad, because le cartelle `Services`, `Support`, `Jobs` e `Data` restano debito misurato, non chiuso in questa story.

### Confirmation

- `cd laravel && ./vendor/bin/pest Modules/Xot/tests/Unit/Actions/NoResolveActionNamingTest.php`
- `find laravel/Modules -name 'Resolve*Action.php' -path '*/app/*'` vuoto
- Pest sui test `Get*` solo se il database di test è locale; altrimenti skip documentato

## Acceptance Criteria

- [x] Nessun `Resolve*Action.php` sotto `app/` dei moduli
- [x] Nessun trait `Resolves*` sotto `app/`
- [x] Contratti `resolve-*.md` duplicati dei `get-*.md` rimossi, riferimenti aggiornati
- [x] Glossari segnaposto di Xot, User, Activity, Media, Lang, UI compilati con termini verificati nel codice
- [x] Un solo concetto canonico di semantica AI, l'altro è un puntatore
- [x] Sprint key aggiornata in `docs/sprint-status.yaml`

## Esito

- Pest guardie filesystem: `NoResolveActionNamingTest` + `AiSemanticGuardsTest` → 9 passed (12 assertions), riconfermato alla ripresa della stessa sessione.
- `find` : nessun `Resolve*Action.php` e nessun `Resolves*.php` sotto `app/`.
- Pint sui trait Ptv e sul test semantico: passed. PHPStan sui file toccati: OK, 0 errori.
- PHPMD non eseguito: `laravel/tools/phpmd.phar` assente.
- Pest `GetLogFilePathActionTest`: 8 failed, bootstrap rifiutato perché `.env.testing` punta a `10.100.200.53`. Skip documentato, database remoto non toccato.
- Debito aperto: cartelle `app/Services`, `Support`, `Jobs`, `Data` ancora presenti. `NoServicesTest` non arriva alle asserzioni per lo stesso rifiuto del database.
- Sprint: chiavi aggiunte in `docs/sprint-status.yaml`.
