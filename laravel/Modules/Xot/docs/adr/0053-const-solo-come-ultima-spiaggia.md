---
status: "accepted"
date: 2026-12-09
decision-makers: [team back office]
consulted: [ADR Xot 0015, ADR Xot 0049]
informed: [tutti i moduli Laraxot]
qmd: "0053 const ultima spiaggia enum config proprietario see docblock costante duplicata DAY_MS stati stringa backed enum strategia congelata soglie pre-registrate const globali Pest"
related:
  - ./0015-mixed-solo-come-ultima-spiaggia.md
  - ../../../Trade/docs/bmad/stories/0052-const-e-mixed-ultima-spiaggia.story.md
---

# const solo come ultima spiaggia: una scala di sostituzione, e un @see su cio' che resta

## Context and Problem Statement

Il progetto ha una regola scritta per `mixed` (ADR 0015) e una sola riga, in `php-coding` e in `coding-style`, per le
costanti: «no hardcoded values (use constants or config)». Quella riga risponde a «come evito il numero magico?» con
«crea una costante», e non chiede mai che cosa quel valore sia. Il risultato, misurato il 2026-12-09 nel modulo Trade
(il piu' ricco di `const`: 263 in `app`, piu' 58 `const` globali nei test Pest; il resto del repo ne ha circa 160):

- **Lo stesso valore dichiarato in piu' posti.** `DAY_MS = 86_400_000` in 7 file, `WARMUP_DAYS = 500` in 4,
  `FLAT_VOLATILITY = 1e-12` in 4. Se uno cambia, i calcoli «identici» divergono senza errori.
- **Stati travestiti da stringhe.** `RecordDataSourceOutcomeAction::OK|WARNING|ERROR`, `ClassifyAssetAction::CASH|CRYPTO|ETF`,
  i 22 token di `ChartPalette`: sono enum che non sanno di esserlo, quindi niente `match` esaustivo, niente etichette,
  nessun errore se una stringa e' sbagliata.
- **Valori che dipendono dall'ambiente in costanti.** Circa 20 URL di API esterne: un tenant o un test non possono
  sostituirli, e lo stesso servizio compare in piu' classi.
- **`const` globali nei test** (`const USER_A = ...;` in un file Pest): vivono nello spazio globale, due file con lo
  stesso nome vanno in conflitto o si leggono tra loro.
- **Costanti che invece sono giuste.** `SmaVoteStrategyAction::WINDOWS = [50, 100, 200]` e le soglie di
  `JudgeStrategyAction` sono parametri di una strategia congelata e criteri di giudizio pre-registrati: devono restare
  codice versionato, non configurazione, altrimenti diventano regolabili e quindi ottimizzabili a posteriori. Un divieto
  generico di `const` le sposterebbe in config e romperebbe la ragione per cui esistono.

Come per `mixed`, la questione non e' la parola ma il perche': una costante e' lecita quando dice un'invariante vera, ed e'
una scorciatoia quando sta li' per non decidere a chi appartiene il valore.

## Decision Drivers

* **Un valore ha un proprietario.** Lo stato appartiene a un enum, la regolazione alla config, l'URL al servizio, il
  parametro di un'istanza all'istanza. Una `const` copia il valore senza dire di chi e'.
* **Una sola definizione.** Il costo di un valore duplicato non e' il numero di righe, e' la divergenza silenziosa.
* **Immutabilita' dove e' lo scopo.** Strategie congelate e criteri pre-registrati non si toccano a posteriori.
* **Il motivo si scrive dove si legge.** Chi trova una `const` deve sapere subito perche' e' una costante.
* **Nessun dato rotto.** Una stringa persistita in una colonna deve avere lo stesso valore dopo il passaggio a enum.

## Considered Options

* Scala di sostituzione, `const` all'ultimo gradino
* Divieto assoluto di `const`
* Tutto in `config()`
* Tutto in enum
* Lasciare le `const` e aggiungere solo un commento
* Un test `arch()` con allowlist subito

## Decision Outcome

Chosen option: "Scala di sostituzione, `const` all'ultimo gradino", because una `const` e' lecita quando dice un'invariante vera, e le invarianti vere (finestre di una strategia congelata, soglie pre-registrate) sono proprio quelle che un divieto o la config renderebbero regolabili.

`const` e' l'ultimo gradino, non il primo. Si sale solo se il gradino precedente non esprime il valore:

1. **Per istanza**: proprieta' `readonly` o argomento del costruttore. Se cambia da un'istanza all'altra non e' una costante.
2. **Insieme finito di valori o stati**: backed enum (con `EnumTrait`, etichette dal file lang), anche per i sottoinsiemi
   (`BLOCKING` e' un metodo dell'enum, non un array a parte). I valori stringa degli enum persistiti restano identici.
3. **Valore regolabile da tenant, ambiente o test** (soglie operative, URL, limiti dell'interfaccia, finestre di
   default): `config('<modulo>.<chiave>')`, il default nel file di config, la lettura tipizzata con le `Safe*CastAction`.
4. **Valore che appartiene a qualcun altro**: lo si chiede al proprietario, non lo si copia. Un metodo dell'enum
   (`ExchangeProvider::baseUrl()`), una costante della libreria (Carbon per i secondi di un giorno), un'altra classe del
   dominio.
5. **`const` tipizzata** (`public const int NOME`), solo per invarianti vere: costanti matematiche o di protocollo,
   tolleranze numeriche, parametri di una strategia congelata, criteri di giudizio pre-registrati, il nome di un numero
   interno a un solo algoritmo.

Regole che valgono sempre:

* **`@see` su ogni `const` che resta.** Una riga di docblock `/** ... @see <riferimento> */` che dice perche' resta
  costante: l'ADR, la story, il contratto del vendor, la documentazione dell'API, la pre-registrazione. Vale anche per
  ogni `mixed` che resta (vedi ADR 0015): il `@see` e' il punto dove il riferimento si trova.
* **`@see` semantico sulle classi di dominio e sulle eccezioni.** Una classe aggiunta o
  modificata durante una correzione deve collegarsi, nel docblock della classe, alla base,
  al contratto, al test o all'ADR che ne spiega il ruolo. Il riferimento deve aumentare la
  comprensione dell'agente e del manutentore; non è un'etichetta generica né un link alla
  classe stessa.
* **Una sola definizione.** Se lo stesso nome con lo stesso valore compare in due file, uno e' il proprietario e gli
  altri lo leggono; se non c'e' un proprietario naturale lo si crea (un enum, una classe di supporto).
* **Mai `const` globali**, nemmeno nei file Pest. Nei test: dataset, closure, helper o una classe di fixture.
* **Un parametro congelato non va mai in config.** Se la sua ragione di esistere e' non poter essere regolato, la `const`
  e' la scelta corretta e il `@see` rimanda alla pre-registrazione.
* **Si cambia nella stessa modifica.** Se un valore trova il suo proprietario (nasce l'enum, esiste la chiave di config),
  le `const` duplicate si tolgono subito, non «poi».

### Consequences

* Good, because gli stati diventano tipi e un valore sbagliato e' un errore, non una stringa che passa.
* Good, because un valore ripetuto ha un solo posto in cui cambiare.
* Good, because le invarianti vere restano costanti e dicono perche'.
* Bad, because un backed enum al posto di una stringa obbliga a rivedere ogni confronto e ogni colonna che lo
  salva, e una chiave di config in piu' e' un'altra cosa da documentare.
* Bad, because le circa 480 `const` del repo non sono classificate fuori da Trade; la prima ondata e' sul modulo
  Trade (story 0052), poi gli altri moduli, uno alla volta, con la loro chiusura.
* Neutral, because il conteggio per modulo deve scendere, le `const` duplicate tra file devono diventare zero tranne i
  parametri congelati con `@see`, e nessun diff nuovo aggiunge una `const` fuori dai casi dell'ultimo gradino.

### Confirmation

Misura (da `laravel/`, le virgolette sono obbligatorie in zsh):

  ```bash
  grep -rnE '^\s*(public |protected |private )?(final )?const ' Modules/*/app --include='*.php' | awk -F/ '{print $2}' | sort | uniq -c | sort -rn
  grep -rnE '^const [A-Z_]+ *=' Modules/*/tests --include='*.php' | awk -F/ '{print $2}' | sort | uniq -c | sort -rn
  ```

* In review: `git diff -U0 | grep -E '^\+.*\bconst\b'`. Ogni riga aggiunta sta all'ultimo gradino con un `@see`, altrimenti
  si respinge con un rimando a questo ADR.
* Per ogni backed enum nato da una `const`: un test che fissa i valori stringa persistiti e una ricerca che non lasci
  usi della vecchia costante.
* Onesta': oggi non esiste un test automatico dedicato; la presenza di questo ADR non prova l'implementazione.

## Pros and Cons of the Options

### Scala di sostituzione, `const` all'ultimo gradino

* Good, because ogni valore trova il suo proprietario e le invarianti vere restano costanti con il loro motivo
* Bad, because costringe a classificare ogni `const` e a toccare i confronti degli stati diventati enum

### Divieto assoluto di `const`

* Bad, because sposta in config le invarianti vere (finestre di una strategia congelata, soglie

### Tutto in `config()`

* Bad, because stesso difetto, piu' un valore che nel codice si legge senza sapere da quale chiave arriva.

### Tutto in enum

* Bad, because un enum per un numero solo e' un'astrazione senza un insieme finito dietro.

### Lasciare le `const` e aggiungere solo un commento

* Bad, because un commento non impedisce il valore duplicato ne' lo stato come

### Un test `arch()` con allowlist subito

* Bad, because come per `mixed`: senza classificare, l'allowlist e' un baseline mascherato.

## More Information

* [0015-mixed-solo-come-ultima-spiaggia](0015-mixed-solo-come-ultima-spiaggia.md): la stessa scala per `mixed`, con la
  convenzione `@see` estesa a entrambi.
* Story Trade [0052-const-e-mixed-ultima-spiaggia](../../../Trade/docs/bmad/stories/0052-const-e-mixed-ultima-spiaggia.story.md):
  la misura, la classificazione e il piano a ondate.
* Second brain: `bashscripts/ai/wiki/rules/phpstan-types.md` (confini del `mixed`) e `enums-states.md` (enum per gli stati).
