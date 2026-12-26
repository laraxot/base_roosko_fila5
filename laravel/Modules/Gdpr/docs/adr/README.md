---
title: "ADR del modulo Gdpr"
type: index
tags: [adr, decisioni, gdpr]
created: 2026-11-18
updated: 2026-12-08
---

# ADR del modulo Gdpr

Il **perché** delle forme di codice del modulo Gdpr che un agente rischia di "semplificare": come si conserva la prova dei
consensi (GDPR art. 7), cosa fa la cancellazione dell'account (art. 17) e dove si attacca il banner dei cookie.

Quando leggerli: prima di toccare `consents`/`treatments`, le Action di `app/Actions/Consent` e `app/Actions/Account`, oppure
`GdprServiceProvider` e `InjectCookieBanner`. Formato e regole (sei sezioni in italiano: Contesto, Driver della decisione, Alternative scartate, Decisione, Conseguenze, Conferma;
nomi senza date): `Modules/Xot/docs/rules/action-behavioral-contract.md` e `Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`.

## Decisioni

- [La prova del consenso è una riga per scelta, mai sovrascritta](0002-consent-proof-is-append-only.md) — solo INSERT alla registrazione, revoca con `revoked_at`, nessun DELETE.
- [La cancellazione dell'account disattiva l'utente e conserva la prova](0001-account-deletion-deactivates-and-keeps-proof.md) — `deleted_at` + revoca consensi e token; anonimizzare è compito del progetto.
- [Il banner cookie è cablato dal provider del modulo](0003-cookie-banner-wired-by-the-module.md) — traduzioni, vista e middleware sopra statikbe, flag del tenant valutato a ogni richiesta.

## Stato di copertura (2026-11-26)

- 3 decisioni, tutte `accepted`, con le sei sezioni e `decision-makers`.
- Conferma: il banner cookie ha un test verde dedicato (`CookieConsentWiringTest`); la prova del consenso ha i group
  `GDPR-SAVE-INV-1`…`5`; la cancellazione dell'account non ha nessun test nel modulo (la prova sta in User e Fixcity) e la revoca ha
  un test rosso nell'ultimo esito noto. Dettaglio nel [README dei contratti](../contracts/README.md).
- Nessun ADR superato e nessun file non-decisione in questa cartella.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Gdpr** (repository Git `module_gdpr_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](../contracts/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [Architecture Decision Records — Gdpr](index.md) — active
