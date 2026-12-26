---
title: "ADR del modulo Cms"
type: index
tags: [adr, decisioni, cms]
created: 2026-11-18
updated: 2026-12-08
---

# ADR del modulo Cms

Il **perche'** del routing delle pagine pubbliche: chi monta Folio, chi risolve lo slug, cosa puo' raggiungere un URL
`/{container0}/{slug0}`, quali protezioni puo' chiedere il JSON di una pagina. Sono decisioni di sicurezza (DCP-283) che
sembrano rigidita' inutili. Una decisione per file, con le alternative scartate; il nome del file e' `NNNN-argomento.md`,
senza date (la data sta nella frontmatter).

Leggili prima di: aggiungere un provider o un percorso Folio, esporre un modello da URL, aggiungere un middleware a una pagina.

## Metodo

Scrivere un ADR solo per una scelta difficile da invertire, sorprendente o fondata su un trade-off reale; non e' un diario ne'
una spiegazione retroattiva inventata. Le decisioni si verificano contro codice e test correnti. Una modifica sostanziale crea
un nuovo ADR e segna il precedente `superseded` o `deprecated`. Regole: [action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md)
e [ADR di Xot](../../../Xot/docs/adr/README.md).

## Formato

```markdown
---
title: "ADR - <decisione in una riga>"
type: decision
status: proposed | accepted | superseded | deprecated
created: AAAA-MM-GG
updated: AAAA-MM-GG
---

# ADR: <decisione>

## Contesto
Fatti e vincoli che hanno reso necessaria la scelta (misure, norme, policy, incidenti).

## Driver della decisione
Le forze che pesano sulla scelta.

## Alternative scartate
Ogni alternativa seria, con il motivo per cui non e' stata scelta.

## Decisione
Cosa si fa, in concreto, e dove sta nel codice.

## Conseguenze
Pro, contro, debito che resta, cosa misurare. Chi cambia la decisione scrive un nuovo ADR e segna questo `superseded`.

## Conferma
Comandi o test che esistono e falliscono se la decisione viene violata; solo cio' che si puo' ripetere.
```

Se il codice di oggi contraddice la decisione si aggiunge `## Stato attuale`. Gli ADR piu' vecchi chiudono con `## Verifica`.

## Decisioni

- [CMS e Folio risolvono le pagine tramite slug](0001-cms-owns-page-resolution.md) — il Cms possiede slug, contenuto e middleware di pagina; il tema e' una shell senza logica di dominio.
- [FolioVoltServiceProvider e' l'unico owner di Folio e Volt](0003-folio-volt-sole-owner.md) — niente `App\Providers\FolioServiceProvider`, niente `Folio::path` nei moduli.
- [Modelli da URL solo da un elenco esplicito e con la policy view](0002-container0-model-allowlist.md) — `cms.config.container0_models`, nessuna euristica, nessun oracolo di esistenza.
- [Middleware dei JSON di pagina da un'allowlist](0004-page-middleware-allowlist.md) — solo nomi in `cms.config.page_middleware_allowlist`; protezione incerta = 503.
- [Scope modulo Cms](0006-module-scope.md) — contenuti e route pubbliche; ordini via contract Restaurant e signed routes.
- [Le icone del sito sono configurazione del tenant](0005-tenant-site-icons.md) — favicon, SVG, icona iOS e manifest in `config/<tenant>/metatag.php`; tema e public root solo come ripiego.

Copie con path senza numero (`status: accepted`; il canonico resta il numerato):

- [cms-owns-page-resolution](cms-owns-page-resolution.md) — 0001.
- [container0-model-allowlist](container0-model-allowlist.md) — 0002.
- [folio-volt-sole-owner](folio-volt-sole-owner.md) — 0003.
- [page-middleware-allowlist](page-middleware-allowlist.md) — 0004.

L'indice machine-readable con stato e titoli e' in [index.md](index.md); il modello e' [0000-template.md](0000-template.md).

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Cms** (repository Git `module_cms_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](../contracts/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.
