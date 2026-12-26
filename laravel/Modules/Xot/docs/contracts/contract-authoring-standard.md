---
title: "Standard di authoring dei contratti"
type: standard
module: Xot
owner: Xot
status: accepted
created: 2026-11-26
updated: 2026-11-26
qmd: "behavioral contract authoring standard invariants Pest harness receipt contratti azioni"
---

# Standard di authoring dei contratti

Questo documento è il riferimento comune per `docs/contracts/` di tutti i moduli e
temi. Il contratto appartiene al package che possiede l'Action o l'interfaccia; non
si crea un catalogo duplicato nel root. `docs/contracts/` descrive ciò che il codice
promette; `docs/adr/` spiega perché è stata scelta quella forma. Non si documentano
comportamenti ipotetici come se fossero già implementati.

Fonte metodologica: [laravelday-harness-workshop](https://github.com/robertogallea/laravelday-harness-workshop),
in particolare l'indice dei contract e il collegamento tra invarianti e gruppi
Pest. Il progetto adotta la filosofia e i pattern di separazione fra promessa,
prova e receipt, senza copiare l'harness né il suo dominio.

## Quando serve

Scrivere un contratto quando una superficie pubblica persiste dati, modifica stato,
chiama un servizio esterno, invia notifiche, tratta dati personali o garantisce
un'invariante di dominio. Una funzione interna di sola composizione non richiede un
contratto autonomo.

Un'Action che scrive dati, chiama servizi esterni o produce effetti collaterali
ha un file `kebab-case` con:

```yaml
type: `contract`
action: `Modules\\<Module>\\Actions\\<Action>`
```

e, nell'ordine, `Input`, `Output`, `Invarianti`, `Effetti collaterali`,
`Errori`, `Non fa`.

## Formato minimo

Il file usa frontmatter con `type: contract`, `action: <FQCN>` (oppure
`interface: <FQCN>`) e contiene queste sezioni, nello stesso ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Il nome è kebab-case, senza date o timestamp. Gli ID delle invarianti sono stabili,
specifici dell'owner e compaiono anche nel gruppo Pest omonimo, quando esiste una
prova automatica.

## Contratti non-Action

Middleware, componenti, interfacce e shell di tema usano un `type` distinto
(`middleware-contract`, `interface-contract`, `presentation-contract`). Devono
indicare `contract: <FQCN>` e collegarsi alla classe con `@see`, ma non devono
essere forzati nel formato delle sei sezioni delle Action.

## Collegamento al codice e alla prova

La classe implementatrice contiene `@see` verso il documento owner e il marker
machine-readable `@contract docs/contracts/<file>.md`. Il test che dimostra
l'invariante usa `->group('<ID>')`; il comando ripetibile va indicato nell'indice
locale del package. Contratto, codice e test cambiano insieme.

`@see` è il riferimento PHPDoc leggibile dagli IDE; `@contract` non è un tag
PHPDoc standard né un attributo eseguibile: è il marker per harness, review e
agenti. Il percorso è relativo alla cartella
owner (`Modules/<M>` o `Themes/<T>`), così il contratto resta portabile nel
repository del modulo. Il marker deve puntare al comportamento realmente
implementato; non sostituisce i test e non autorizza requisiti inventati.

Un contratto può dichiarare `—` per una prova ancora mancante, ma deve descrivere il
debito e il prossimo controllo. Non usare `mixed`, cast o `@phpstan-ignore` per
nascondere una violazione del contratto.

Gli effetti collaterali descrivono anche l'ordine: transazione, commit, eventi,
notifiche, queue, storage e servizi esterni.

## Indici e verifica

Il `README.md` di ogni modulo o tema è l'indice owner-specifico e deve elencare
i file presenti, senza inventare contratti per codice non esistente. La verifica
minima è:

```bash
cd laravel
vendor/bin/pest Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php
vendor/bin/pest Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php
```

Un contratto legacy descrive il comportamento corrente e dichiara i difetti;
non è un modello per il codice nuovo. Le responsabilità di un altro modulo
restano fuori dal contratto dell'owner corrente.

## Verifica con l'harness

La prova minima è source-level e resta eseguibile anche se Laravel non fa bootstrap:
i test elencati in «Indici e verifica». L'harness condiviso (`guard`, `.harness/`)
è documentato in [agent-harness](../adr/0018-agent-harness.md); `verify-facts` del
workshop non è adottato in questo repository (vedi
[ADR 0018](../adr/0018-agent-harness.md)).

La story BMAD del modulo owner conserva il perimetro e le decisioni di lavoro; un
ADR registra solo scelte architetturali difficili da invertire. Il receipt completo
del workshop resta opzionale finché non esiste un test owner-local che lo renda
utile.
