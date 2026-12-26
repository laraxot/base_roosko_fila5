---
title: "Contratti — Cms"
type: index
module: Cms
status: active
tags: [contracts, actions, interfaces, cms]
created: 2026-11-18
updated: 2026-12-08
---

# Contratti del modulo Cms

Cosa promette la superficie pubblica di questo pacchetto: le Action che scrivono dati, chiamano servizi esterni o hanno effetti collaterali, e le interfacce (`app/Contracts`). In concreto: le Action di Cms che decidono cosa un URL pubblico puo' mostrare e che riscrivono la config dell'aspetto del tenant. Le Action `Head/*`, `Get*` e i resolver di blocchi calcolano valori per le viste e non hanno contratto.

Leggili prima di toccare la risoluzione delle pagine `[container0]/[slug0]`, i middleware dei JSON di pagina o il salvataggio di testata e piede dal pannello.

## Contratto di comportamento di un'Action

Un contratto descrive una singola operazione pubblica e il suo comportamento osservabile (input, output, invarianti, effetti, errori, non-goals), senza trasformare ogni metodo interno in un contratto; resta aderente al codice e ai test del modulo. Un file per Action, nome in kebab-case della classe (`create-ticket-action.md`), frontmatter `type: contract` e `action: <FQCN>`, e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

- Ogni invariante ha un ID stabile (`CMS-INV-N` o per operazione); il test Pest corrispondente usa lo stesso ID come group: `vendor/bin/pest Modules/Cms/tests/<file> --group=<ID>`.
- Gli invarianti importanti sono verificabili con Pest o con un controllo source-level ripetibile.
- Il docblock dell'Action contiene il riferimento `@see` e il marker `@contract docs/contracts/<file>.md`; la riga legacy `Contratto di comportamento: docs/contracts/<file>.md` può restare.
- Contratto, codice e test cambiano nello stesso commit.
- Le integrazioni applicative restano configurabili dall'host.

Regole: [regola canonica](../../../Xot/docs/rules/action-behavioral-contract.md).

## Contratti

- [GetPageAction](get-page-action.md) — modello solo da elenco e con policy `view`, poi pagina CMS esatta o generica (versione con tabella invarianti e ADR dell'allowlist).
- [GetPageAction, contratto di risoluzione Folio](page-resolution-action.md) — la stessa Action vista dalle rotte `[container0]/[slug0]`: `renderMode`, `item`, `pageSlug`; un contenitore fuori allowlist non carica modelli dall'URL.
- [GetPageMetaAction](page-meta-resolution-action.md) — titolo e descrizione della pagina in rendering: priorità modello poi blocchi, descrizioni da 160 caratteri al massimo, valore già registrato non sovrascritto.
- [ValidatePageMiddlewareAction](validate-page-middleware-action.md) — allowlist dei middleware dichiarati nel JSON di pagina.
- [Contratto `PageSlugMiddleware`](page-slug-middleware.md) — esegue i middleware dichiarati dal contenuto CMS e risponde 404 alle route legacy di profilo non risolvibili, 503 fail-closed se lo slug non è determinabile.
- [SaveHeadernavConfigAction](save-headernav-config-action.md) — salva la testata nella chiave `headernav` di `appearance.php` del tenant.
- [SaveFooterConfigAction](save-footer-config-action.md) — salva il piede nella chiave `footer` di `appearance.php` del tenant.
- [ADR ownership della risoluzione](../adr/0001-cms-owns-page-resolution.md) — la risoluzione delle pagine è del Cms, non dei moduli applicativi.

## Indici e template

- [index.md](index.md) — inventario machine-readable dei contratti Cms.
- [_template.md](_template.md) — template minimo `type: contract` con `action: <FQCN>` e le sei sezioni.

## Verifica

Da `laravel/`: `vendor/bin/pest Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Cms** (repository Git `module_cms_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](../adr/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.
