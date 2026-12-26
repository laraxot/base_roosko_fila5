---
created: 2026-12-14
document_type: story
updated: 2026-12-16
title: "composer dumpautoload: 11 classi non PSR-4 nei test, 3 helper estratti e 3 file probe duplicati da decidere"
status: in-progress
date: 2026-12-11
module: Xot
epic: quality
decision-makers: [owner]
consulted: []
informed: []
related:
  - ../../../Geo/docs/wiki/reference/raccolta-verifiche.md#no-phpstan-probe-policy-27ab24eef6
  - ../../tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php
  - 0226-resolve-action-tornate-copia-non-spostamento.story.md
qmd: "bmad story MADR composer dumpautoload psr-4 does not comply fixture probe PhpstanTraitProbes duplicati helper test issue 36 strict-psr deploy_master view:cache"
---

# composer dumpautoload: 11 classi non PSR-4 nei test, 3 helper estratti e 3 file probe duplicati da decidere

## Context and Problem Statement

`cd laravel && composer dumpautoload` (autoload ottimizzato) stampa 11 righe «does not comply with
psr-4 autoloading standard … Skipping»: la classe non e' nel file che il suo nome richiede, quindi
Composer la salta e solo un `require` esplicito la carica. Il resto dell'output (pacchetti,
`filament:upgrade`, «28144 classes») e' senza errori. Le 11 classi stanno in due famiglie con cause
diverse. Quale correzione vale per ciascuna, senza zittire l'avviso e senza cancellare file?

| Famiglia | Classi | File che le contiene | Causa |
|---|---|---|---|
| A. helper dentro un file di test | `IndexNowProbeSource` (Seo), `ConfirmTestHandler`, `TestXotAgent` (AI) | `IndexNowTest.php`, `ConfirmAiActionProposalActionTest.php`, `StreamAgentRunActionTest.php` | la classe doppio e' dichiarata in fondo al file Pest |
| B. probe PHPStan multi-classe | 1 in User, 1 in UI, 6 in Geo | `UserPhpstanTraitProbes.php`, `UiPhpstanTraitProbes.php`, `GeoPhpstanTraitProbes.php` | piu' classi in un file; **le stesse classi esistono gia' in file a classe singola e tracciati** |

Prove sulla famiglia B (misurate 2026-12-11):

- UI e Geo: le classi del file multi-classe sono **identiche** a quelle dei gemelli
  (`EnsuresUiDatabaseSchemaProbe.php`, `Geo/tests/Fixtures/Traits/{GeoPhpstanProbeModel,GeoTraitPhpstanProbe,
  GeographicalScopesPhpstanProbe,HasPlaceTraitPhpstanProbe,HasAddressesPhpstanProbe,SushiToJsonsPhpstanProbe}.php`).
- User: la copia multi-classe ha `private shouldAvoidNamePersistenceDuringTests()` e PHPStan dice
  `method.unused` (`UserPhpstanTraitProbes.php:35`); il gemello `UserUniqueNameAttributeProbe.php` ha
  `protected` ed e' pulito. La copia multi-classe e' la versione vecchia.
- Storia di `UserPhpstanTraitProbes.php`: aggiunto 2026-11-17, **rimosso** nel commit `fd2cb95736`
  (2026-12-10), **riaggiunto** nel commit `1b1d6ba21b` (2026-12-11, sync di 6502 file). I file
  multi-classe sono copie vecchie tornate con un sync di massa, lo schema gia' descritto in
  `Geo/docs/chat/case-duplicate-fixtures-traits-verification-phpstan-clean.md`.
- I gemelli a classe singola sono a loro volta probe: la issue #36 «[PHPStan] Modules zero without
  Phpstan probes» e `Geo/docs/no-phpstan-probe-policy.md` vietano i file `*PhpstanTraitProbe.php`,
  mentre dal 2026-10-30 (rimozione dei `@phpstan-ignore`) i probe sono tornati come host dei trait
  inutilizzati. La guardia citata dalla policy (`bashscripts/tools/guard-no-phpstan-probes.sh`) e il
  wiki Xot `phpstan-trait-probes.md` non esistono piu'.

## Decision Drivers

- Correggere la causa (classe nel file sbagliato), non nascondere l'avviso: niente `exclude-from-classmap`.
- «Mai cancellare file» (AGENTS.md, Condotta 3; regola ripetuta dall'utente): la rimozione di file
  tracciati la decide l'utente.
- `phpstan.neon` e baseline li tocca solo l'utente; niente `@phpstan-ignore`.
- Una classe per file con nome uguale al file e' anche cio' che permette ai test di risolverla via
  `app(Classe::class)` senza `require`.
- Due sessioni agenti attive sullo stesso task: nessuna riscrittura degli stessi file.

## Considered Options

- **A1.** Estrarre ogni helper nel suo file PSR-4, stessa cartella e stesso namespace del test.
- **A2.** Sostituire gli helper con classi anonime dentro il test.
- **B1.** Eliminare i tre file multi-classe, tenere i gemelli.
- **B2.** Lasciare i file e aggiungerli a `exclude-from-classmap` in `composer.json`.
- **B3.** Applicare la policy #36 e togliere anche i gemelli, ripristinando `@phpstan-ignore trait.unused`.

## Decision Outcome

Chosen option: **A1** per la famiglia A, perche' sposta soltanto la dichiarazione, il nome completo della
classe resta lo stesso (`app()->instance(IndexNowProbeSource::class, …)` e `app(TestXotAgent::class)`
continuano a funzionare) e non cancella nulla. **Famiglia B: decisione in attesa dell'utente**, con
**B1** come raccomandazione: i file multi-classe sono ridondanti in qualunque scenario futuro (i gemelli
restano, oppure vanno via anch'essi con B3), e quello di User porta un errore PHPStan reale.
B2 e' scartata (zittisce l'avviso e lascia sia il duplicato sia `method.unused`). B3 e' una scelta di
policy (riapre i `@phpstan-ignore` appena eliminati) e non spetta a un agente.

### Consequences

- Good, because la famiglia A porta da 11 a 8 gli avvisi senza toccare il comportamento dei test.
- Good, because B1 elimina l'errore `method.unused` di `UserPhpstanTraitProbes.php:35` e il rischio di
  «Cannot declare class» se i due file venissero mai caricati insieme.
- Bad, because finche' B resta in attesa `composer dumpautoload` stampa ancora 8 avvisi.
- Bad, because il rischio che un sync di massa riporti i file si ripresenta: servirebbe una guardia
  Pest che fallisca se un file sotto `Modules/*/tests` dichiara una classe con nome diverso dal file.
- Neutral, because i gemelli a classe singola restano probe: la contraddizione con #36 e' un tema a parte.

### Confirmation

- `cd laravel && composer dump-autoload -o --strict-psr` : esce con 0 solo a famiglia A e B chiuse
  (`--strict-psr` fa fallire il comando alla prima violazione).
- `./vendor/bin/phpstan analyse Modules/User/tests/Fixtures Modules/UI/tests/Fixtures Modules/Geo/tests/Fixtures --no-progress`
  : oggi 1 errore (`method.unused`), a B1 eseguita 0.
- Pest sui tre test toccati dalla famiglia A (Seo IndexNow, AI Confirm, AI StreamAgentRun).
- `composer harness:check` prima di dire «fatto».

## Fatto collegato: `deploy_master.sh` si ferma dopo «Ottimizzo applicazione...»

Segnalato dalla sessione parallela «PSR-4 warnings in test fixtures»; **fuori dalle 11 classi**, la
correzione e' sua e il file e' suo (`Modules/Blog`), qui solo il quadro.

- Verificato da me: `bashscripts/lib/deploy_master.sh` ha `set -e` (riga 4) e lancia
  `php artisan optimize --quiet` (riga 51); `Modules/Blog/resources/views/pages/events/[slug].blade.php:32`
  usa `<x-pub_theme::blocks.events.detail>`, e quel componente esiste solo in `Themes/Meetup` e
  `Themes/Sixteen`, non in `Themes/Two` (il tema attivo di techplanner).
- Riferito dalla sessione parallela, non rieseguito da me: `optimize` esce con 1 perche' `view:cache` non
  compila quella vista (l'unica su 2685 Blade), `set -e` ferma lo script e `--quiet` nasconde il messaggio.
- Da valutare a parte: togliere `--quiet` da `optimize` nello script, cosi' il prossimo errore si vede.

## Acceptance Criteria

- [ ] Famiglia A: tre file helper nuovi, nessuna classe dichiarata nei file `*Test.php`, Pest verde sui tre test.
- [ ] Famiglia B: l'utente ha scelto B1, B2 o B3 (`[ATTESA-UMANO]` sotto).
- [ ] `composer dump-autoload -o --strict-psr` senza avvisi.
- [ ] PHPStan sulle cartelle fixture a 0.
- [ ] Voce `Xot/composer-dumpautoload-psr4-20261211` in `docs/sprint-status.yaml`.

## Esito

In corso (2026-12-11). Famiglia A fatta dalla sessione parallela «PSR-4 warnings in test fixtures»
(file creati alle 14:11) e verificata da me:

- `composer dump-autoload -o --strict-psr --no-scripts`: avvisi 11 → 8 (restano solo i 3 file della
  famiglia B), classi nel classmap 28144 → 28147.
- `php artisan test` sui tre test: AI Confirm e AI StreamAgentRun verdi; Seo `IndexNowTest` 9 verdi e
  **1 rosso** (`SEO-SITEMAP-INV-4`, `assertSame(4, $before - $after)`). Il corpo di `IndexNowProbeSource`
  e' identico a `HEAD`; la copia del test a `HEAD` (classe ancora inline, file temporaneo poi rimosso)
  da' lo stesso 1 rosso e 9 verdi: **rosso preesistente**, non causato dall'estrazione e non toccato qui
  (non e' un avviso di `dumpautoload`; da aprire come difetto del modulo Seo).
- Trappola d'ambiente: `bootstrap/cache/config.php` con `APP_ENV=local` (creato da `artisan optimize`)
  fa rifiutare a `TestDatabaseGuard` ogni test; serve `php artisan config:clear` prima di Pest, come in
  `composer test`. `./vendor/bin/pest` diretto non basta.
- Il gate `BmadStoriesAreMadrFormatTest` e' rosso per oltre 100 story altrui (sezioni MADR mancanti o
  nome non conforme); questa story non e' tra i colpevoli.

Famiglia B ferma:

`[ATTESA-UMANO]`: elimino i tre file multi-classe `UserPhpstanTraitProbes.php`, `UiPhpstanTraitProbes.php`,
`GeoPhpstanTraitProbes.php` (duplicati dei gemelli, uno con errore PHPStan)? Raccomandato si (B1).

### Esito della sessione «fix» (famiglia A e deploy) — 2026-12-11

- **Famiglia A**: la sessione «fix» ha estratto i tre helper in file PSR-4 propri (`IndexNowProbeSource`,
  `ConfirmTestHandler`, `TestXotAgent`, stesso namespace del test, nessun import da cambiare) e tolto le classi
  inline dai tre test (con gli `use` diventati inutili). `class_exists` via PSR-4: OK per tutte e tre; `php -l` pulito.
- **Perche' `deploy_master.sh` non arriva alla fine (causa radice provata)**: `artisan optimize --quiet` esce con 1
  (passo `view:cache`), `set -e` chiude lo script e `--quiet` nasconde il messaggio; l'ultima riga stampata e'
  «Ottimizzo applicazione...». Errore reale: `Unable to locate a class or view for component
  [pub_theme::blocks.events.detail]` in `Modules/Blog/resources/views/pages/events/[slug].blade.php:32`. Il tag
  fisso `<x-pub_theme::...>` si risolve a compilazione e il blocco esiste solo in `Themes/Meetup` e `Themes/Sixteen`;
  il tema attivo di techplanner e' `Two`. Era l'unica Blade su 2685 a non compilare.
- **Correzione (Blog)**: `<x-dynamic-component component="pub_theme::blocks.events.detail" :event="$event" />`
  (si risolve a runtime, stesso componente) + `abort_unless(view()->exists('pub_theme::components.blocks.events.detail'), 404)`
  nel `render()` (nei temi senza il blocco la pagina risponde 404, non 500).
- **Prove**: compilazione di tutte le Blade 2687 OK / 0 falliti (prima 1); `artisan optimize` exit 0 con
  config, events, routes, views, blade-icons, filament, laravel-data, event-sourcing DONE; `route:clear`,
  `livewire:publish`, `livewire:publish --assets` exit 0 (i passi dopo `optimize` non fermano lo script);
  probe: `x-dynamic-component` con namespace rende il componente («OK:hello»). **Non** rieseguito
  `deploy_master.sh` per intero (fa commit, push e `composer update`): lo rilancia l'utente.
- **Test**: `Modules/Blog/tests/Feature/EventDetailPageCompilesWithoutThemeBlockTest.php` verde; rosso provato
  compilando la pagina di `HEAD` (stesso errore del deploy). Usa `XotBaseTestCase` e non il `TestCase` del Blog,
  che apre transazioni sulla connessione `fixcity`, non configurata qui (difetto d'infrastruttura gia' noto).
- **Errore mio, corretto**: avevo attribuito il rifiuto di Pest a `.env.testing`. Era il `config.php` in cache
  scritto dal mio `artisan optimize` diagnostico (lo ha trovato la sessione parallela). Regola: per diagnosticare
  il deploy non si lancia `optimize` (scrive config e route cache): si usa lo script di compilazione delle Blade,
  e se si e' lanciato si fa `php artisan config:clear` subito.
- **Aperto per l'utente** (non modificato, `bashscripts` e' condiviso tra progetti): `deploy_master.sh` nasconde
  l'errore. Proposta minima: togliere `--quiet` da `php artisan optimize`, oppure `trap 'echo "FALLITO riga $LINENO"' ERR`.
  Inoltre il deploy lascia la config in cache con `APP_ENV=local`: i test rifiutano finche' non si fa `config:clear`.
