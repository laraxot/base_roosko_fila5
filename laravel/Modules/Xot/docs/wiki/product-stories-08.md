# product-stories-08

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/stories/6030-phpstan-modules-audit-e-conflitti-bashscripts.story.md`

---
updated: 2026-12-22
title: "Audit PHPStan Modules e correzione warning PHP e conflitti bashscripts"
type: story
status: in-progress
date: 2026-12-22
module: Xot
epic: 227
related:
  - ./phpstan-xot-azzeramento-la-causa-era-la-configurazione.story.md
  - ./phpstan-modules-zero-remediation.story.md
  - ../../../../../bashscripts/docs/stories/0057-risoluzione-marker-conflitto-merge-dev.story.md
qmd: "phpstan modules level max audit zero errori LogViewerPageTest warning use non-compound bashscripts conflitti git TestDatabaseGuard"
---

# Audit PHPStan Modules e correzione warning PHP e conflitti bashscripts

## Context and Problem Statement

La richiesta richiede di eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules` e risolvere tutte le segnalazioni alla causa originaria senza baseline o `ignoreErrors`, verificando inoltre lo stato reale dell'ecosistema (`Themes`, `app`, `config`, `routes`, `php -l`, `bashscripts/docs/prompts/`, test Pest). Come mantenere affidabili l'analisi statica, la sintassi e gli strumenti operativi preservando il lavoro già presente sul branch `dev`?

## Decision Drivers

- PHPStan (`laravel/phpstan.neon`) è a `level: max` con `bleedingEdge.neon` e senza baseline; `phpstan/extension-installer` registra automaticamente `larastan`, `carbon`, `phpstan-safe-rule`, `pest-plugin-phpstan`, `deprecation-rules`, `type-coverage`, `invade`, `composer/pcre`.
- Nessuna scorciatoia (`@phpstan-ignore`, baseline, `ignoreErrors`, abbassamento livello).
- Preservare integralmente il lavoro preesistente nel working tree (1288 file modificati) e su `bashscripts/` (`ai/.agents/opencode.json`, `git/fix.md`).
- Dati sacri: mai aggirare `TestDatabaseGuard` (`10.100.200.53` bloccato in test Laravel).

## Considered Options

- Dichiarare completato dopo il solo `phpstan analyse Modules` verde senza ispezionare file esclusi, warning PHP, `bashscripts/` e test.
- Eseguire un audit reale multi-livello: confermare `Modules` e `Themes` con PHPStan, verificare `php -l` sui file PHP modificati, risolvere il warning reale su `LogViewerPageTest.php`, riparare tutti i 31 file con marker di conflitto git nel repo `bashscripts/` tramite subagent paralleli su lane disgiunte, e tracciare puntualmente il debito residuo fuori perimetro (`app/Http/Middleware/VerifyCsrfToken.php`, `config/`, 9 test documentali rossi, 6 trait con `@phpstan-ignore trait.unused` duplicato).

## Decision Outcome

Chosen option: "Eseguire un audit reale multi-livello con interventi chirurgici verificabili", because trasforma il run in evidenza oggettiva e risolve i difetti concreti attivi (script shell rotti, prompt con conflitti, warning `php -l`) senza introdurre regressioni su codice di produzione non testabile contro il DB remoto.

### Consequences

- Good, because `bashscripts/` (prompt operativi, wiki e 11 script eseguibili tra cui `pest-scratch-db.sh` e `quality-gate-checklist.sh`) torna sintatticamente valido e privo di marker di conflitto.
- Good, because `LogViewerPageTest.php` elimina i 2 warning `php -l` (`use Mockery;`, `use Throwable;`).
- Neutral, because `app/Http/Middleware/VerifyCsrfToken.php` (deprecazione Laravel 13 `PreventRequestForgery`), gli errori in `config/` e i 9 test documentali preesistenti restano tracciati come debito verificato (non modificati alla cieca).

### Confirmation

- `cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules --no-progress --error-format=json` → exit 0, `{"errors":0,"file_errors":0}`.
- `cd laravel && ./vendor/bin/phpstan analyse Themes --no-progress --error-format=json` → exit 0, `{"errors":0,"file_errors":0}`.
- `php -l laravel/Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php` → 0 warning, 0 errori.
- `cd laravel && ./vendor/bin/pint --test Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php` → `passed`.
- `rg --no-ignore -l '^(<<<<<<< |>>>>>>> )' bashscripts/` → 0 file.
- `bash -n` sui 11 script `.sh` riparati → exit 0.

## Evidenze iniziali misurate

- `phpstan analyse Modules` (level max, senza baseline): **0 errori** (`exit 0`).
- `phpstan analyse Themes`: **0 errori** (`exit 0`).
- `phpstan analyse app`: **1 errore** (`app/Http/Middleware/VerifyCsrfToken.php:7` estende classe deprecata `Illuminate\Foundation\Http\Middleware\VerifyCsrfToken`; Laravel 13 usa `PreventRequestForgery`).
- `phpstan analyse app config routes`: **387 errori** (principalmente in `config/`, fuori da `phpstan.neon` `paths`).
- `php -l` sui 321 file PHP modificati nel working tree: **0 errori di sintassi**, **2 warning** in `laravel/Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php` (`use Mockery;` linea 9, `use Throwable;` linea 15).
- `@phpstan-ignore` in `laravel/Modules/`: 16 file PHP, tutti `trait.unused` (API di piattaforma); 6 file (`HasCustomModelLabel`, `HasTableFunctionsTrait`, `HasCsrfToken`, `HasDynamicFillable`, `HasYearsConfig`, `SushiToCsv`) hanno l'annotazione duplicata docblock + inline.
- `bashscripts/` (repo git separato, branch `dev`, HEAD `21877df`): **31 file con marker di conflitto git** (11 prompt in `docs/prompts/`, 11 script `.sh` tutti con `SYNTAX_FAIL` a `bash -n`, 9 file wiki/doc/story).
- `pest Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php`: bloccato da `TestDatabaseGuard` (host `10.100.200.53` non locale).
- `pest Modules/Xot/tests/Unit/Docs/{AdrFilenamesAreNumberedTest,StoryFilenamesAreNumberedTest,AdrsAreMadrFormatTest,BmadStoriesAreMadrFormatTest}.php`: 9 failed / 5 passed preesistenti (file story non numerati/non MADR).

## Acceptance Criteria

- [x] Misura PHPStan su `Modules` e `Themes` completata a `level: max` senza baseline (0 errori).
- [x] Audit reale su `app`, `config`, `routes`, `php -l` sui 321 file sporchi e `@phpstan-ignore` completato e documentato.
- [ ] Warning `php -l` in `LogViewerPageTest.php` rimossi e verificati con `php -l`, `pint`, `phpstan`.
- [ ] Tutti i 31 file con marker di conflitto in `bashscripts/` risolti semanticamente e verificati (`rg` = 0, `bash -n` = 0).
- [ ] Revisione critica indipendente superata.
- [ ] Sprint key `Xot/phpstan-modules-audit-e-conflitti-bashscripts` aggiornata in `docs/sprint-status.yaml`.

## Esito

In corso.


---

## Fonte: `docs/stories/6031-ai-semantics-code-quality-improvements.story.md`

---
updated: 2026-12-22
title: "Migliorare semantica AI e qualità del codice: PHPStan ignores documentati, config pulita e Second Brain"
type: story
status: done
module: Xot
epic: quality-gates-2026
decision-makers:
  - agente-corrente
consulted:
  - docs.bmad-method.org
  - phpstan.org/documentation
  - ecc.tools
informed:
  - team-laraxot
related:
  - laravel/phpstan.neon
  - laravel/Modules/Xot/docs/adr/0014-merge-misto-ultima-spiaggia.md
  - laravel/Modules/Xot/docs/adr/0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md
  - docs/wiki/concepts/ai-semantics-code-quality.md
  - docs/stories/0150-phpstan-sync-agenti.md
qmd: "AI semantics code quality PHPStan ignore comments reportIgnoresWithoutComments trait.unused shared API module fleet semantic documentation"
---

# Migliorare semantica AI e qualità del codice

## Context and Problem Statement

Il progetto ha raggiunto `phpstan analyse Modules` a zero errori (livello max), ma la
configurazione e gli artifact storici contengono segnali deboli per gli agenti AI:

- `laravel/phpstan_errors.json` e' un file tracciato con errori non piu' rilevanti
  (ignore unmatched di pattern rimossi), quindi mente al prossimo agente.
- `laravel/phpstan.neon` ha un commento legacy "MEMORY OPTIMIZATION: Most modules
  excluded..." che non corrisponde piu' alla realta' (nessun modulo e' escluso).
- Molte direttive `@phpstan-ignore trait.unused` su trait API condivisi non hanno
  una motivazione in linea: un agente non puo' distinguere tra "ignorato per
  pigrizia" e "API pubblica del fleet".
- Non esiste un contratto scritto che dica come il codice deve essere leggibile
  dagli agenti AI (AI semantics).

La domanda e': come rendiamo il codebase piu' auto-esplicativo per gli agenti senza
introdurre regressive e senza nascondere errori?

## Decision Drivers

- **Zero errori PHPStan va preservato.** Nessuna modifica puo' abbassare il livello
  o aggiungere baseline.
- **Ogni suppression deve essere giustificata.** `reportIgnoresWithoutComments: true`
  (disponibile in PHPStan 2.1.41+, noi siamo su 2.3.7) rende obbligatoria una
  motivazione per ogni `@phpstan-ignore`.
- **Documentazione per agenti, non per umani soltanto.** I commenti devono spiegare
  *perche'* la regola e' disattivata e *quando* si puo' rimuovere.
- **DRY sui trait condivisi.** Se un trait e' API del modulo e non ha consumer in
  questo repo, la motivazione deve essere identica per concetto, adattata al
  dominio specifico.
- **Second Brain come SSoT.** Le decisioni e i pattern vanno consolidati in
  `docs/wiki/` per essere recuperati dalle sessioni successive.

## Considered Options

1. **Solo pulizia artifact** (phpstan_errors.json + commento neon): risolve i
   sintomi ma non il problema della mancanza di semantica nei ignores.
2. **Aggiungere `reportIgnoresWithoutComments: true` e documentare tutti i
   `@phpstan-ignore` esistenti**: affronta la causa e stabilisce un contratto
   futuro. Richiede toccare ~17 direttive in 10 file.
3. **Rimuovere i trait non usati invece di ignorarli**: viola il principio di
   API condivisa del fleet; alcuni trait sono utilizzati in altri progetti
   Laraxot. Scartata.
4. **Creare una baseline PHPStan**: vietata esplicitamente dalle regole del
   progetto ("gli errori vanno corretti, non ignorati").

## Decision Outcome

Chosen option: "2 — documentare gli ignores + pulizia config + Second Brain",
because risolve la causa (mancanza di semantica), preserva lo zero errori e crea
un regola operativa automatica per il futuro.

### Consequences

- Good, because ogni `@phpstan-ignore` avra' una ragione leggibile dagli agenti.
- Good, because `reportIgnoresWithoutComments: true` blocca regressioni semantiche
  future.
- Good, because rimuoviamo artifact (`phpstan_errors.json`) e commenti fuorvianti.
- Neutral, because il lavoro e' meccanico ma ripetuto su piu' moduli; si applica
  il pattern standard invece di inventare motivazioni diverse.
- Bad, because toccare 10 file richiede coordinazione con eventuali lock di altri
  agenti; si verifica prima di editare.

### Confirmation

- `phpstan analyse Modules` resta a 0 errori con `reportIgnoresWithoutComments: true`.
- `phpstan analyse Modules` non riporta `reportIgnoresWithoutComments` violations.
- `pint --test` e' verde sui file toccati.
- Il Second Brain `docs/wiki/concepts/ai-semantics-code-quality.md` e' creato e
  indicizzato.

## Acceptance Criteria

- [x] Ricercare best practice internazionali (BMAD, PHPStan, ECC).
- [x] Rimuovere `laravel/phpstan_errors.json` (stale unmatched ignores).
- [x] Ripulire commento fuorviante in `laravel/phpstan.neon`.
- [x] Aggiungere `reportIgnoresWithoutComments: true` in `laravel/phpstan.neon`.
- [x] Documentare tutti i `@phpstan-ignore` senza commento (standardizzare formato).
- [x] Verificare `phpstan analyse Modules` = 0 errori.
- [x] Verificare `pint --test` verde sui file modificati.
- [x] Creare `docs/wiki/concepts/ai-semantics-code-quality.md`.
- [x] Aggiornare `docs/sprint-status.yaml`.

## Esito

- `phpstan analyse Modules --no-progress`: [OK] No errors (10.890 file analizzati).
- `pint --test` sui 15 file toccati: passed.
- File rimosso: `laravel/phpstan_errors.json` (stale unmatched ignores).
- File modificati:
  - `laravel/phpstan.neon`: rimosso commento fuorviante su moduli esclusi;
    aggiunto `reportIgnoresWithoutComments: true`.
  - 14 trait in Xot/User/Tenant/Rating/Activity/Ptv: `@phpstan-ignore trait.unused`
    ora documentato con motivazione (API condivisa o composizione interna).
- Second Brain: `docs/wiki/concepts/ai-semantics-code-quality.md`.
- Sprint: riga aggiunta in `docs/sprint-status.yaml`.
- Status story: done.


---

## Fonte: `docs/stories/6032-docblock-azioni-scopo-reale-al-posto-dei-rimandi-morti.story.md`

---
updated: 2026-12-22
title: "Docblock delle Action: lo scopo reale al posto dei rimandi morti"
type: story
status: review
date: 2026-12-22
module: Xot
related:
  - ../adr/0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md
  - ../adr/0011-contract-docblock-reference.md
  - ./6031-ai-semantics-code-quality-improvements.story.md
  - ./6033-semantica-ai-e-qualita-del-codice.story.md
  - ../../tests/Unit/Docs/PhpDocReferencesExistTest.php
  - ../../tests/Unit/Architecture/ClassDocblockIsSingleTest.php
qmd: "bmad story 6032 docblock scopo @see @contract rimandi morti contratti cancellati semantica ai commenti fuorvianti guardia PhpDocReferencesExistTest istruzioni agenti doppie"
---

# Docblock delle Action: lo scopo reale al posto dei rimandi morti

## Context and Problem Statement

Il 2026-11-25 il commit `5eaff45af5` ha tolto dal repo i contratti per-Action (tetto dei 100 `.md`), ma i docblock hanno
continuato a citarli. Misurato il 2026-12-22 con `check-php-docs-refs.py`: **1083** `@see`/`@contract` verso file inesistenti in
18 moduli, e circa 230 docblock di classe che non dicevano altro. Un agente che apre una Action trova un indirizzo che non porta
da nessuna parte e deve ricostruire lo scopo da solo. Gli studi citati sotto indicano che un commento sbagliato o superato
danneggia un modello piu' di un commento assente. Come si ridà significato a quei docblock senza inventarlo?

Le story parallele 6031 (ignore PHPStan motivati) e 6033 (concept e guardia sui nomi) trattano altri pezzi della stessa richiesta.

## Decision Drivers

- Il testo deve essere vero: niente frasi generate dal nome della classe.
- Nessuna modifica al codice eseguibile.
- Il difetto non deve poter tornare in silenzio.
- Istruzioni sempre caricate: poche, vere, non contraddittorie.

## Considered Options

- Ripristinare i 774 contratti: torna il superamento del tetto `.md` che li aveva fatti togliere.
- Togliere soltanto i rimandi: i docblock restano vuoti.
- Recuperare lo scopo dai contratti in git e scriverlo nel docblock, solo dove il codice e' ancora quello descritto.

## Decision Outcome

Chosen option: "recuperare lo scopo dai contratti in git", because quel testo fu scritto leggendo il codice, e il confronto dei token
(commenti esclusi) fra il commit `69c5e4aaf0` e oggi dice dove vale ancora: 372 file identici. Gli altri sono stati riletti; per sei
Action lo scopo e' scritto a mano.

### Consequences

- Good, because 223 docblock dicono ora che cosa fa la classe, compresi gli stub («non implementato, lancia `LogicException`»).
- Good, because `PhpDocReferencesExistTest` diventa rosso al primo rimando verso un documento inesistente.
- Good, because `ClassDocblockIsSingleTest` ora funziona anche sui docblock lunghi: prima falliva con `PREG_JIT_STACKLIMIT_ERROR`
  proprio su `IndividualeAdm` e `Organizzativa`, i due modelli col docblock doppio.
- Bad, because invarianti ed errori dei contratti restano solo nella storia git (`git show 69c5e4aaf0:laravel/Modules/<M>/docs/contracts/<file>.md`).
- Bad, because i rimandi senza alcun bersaglio sono stati tolti: chi cercava quei documenti ha solo il nome in git.

### Confirmation

- `python3 bashscripts/tools/docs/check-php-docs-refs.py --max 0`
- `cd laravel && ./vendor/bin/pest Modules/Xot/tests/Unit/Docs/PhpDocReferencesExistTest.php Modules/Xot/tests/Unit/Architecture/ClassDocblockIsSingleTest.php`
- `./vendor/bin/phpstan analyse Modules`

## Acceptance Criteria

- [x] Rimandi rotti da 1083 a 0
- [x] Codice eseguibile dei file toccati identico (confronto token)
- [x] Guardia provata anche in rosso, con un file finto
- [x] Docblock doppi uniti in `IndividualeAdm`, `Organizzativa`, `EditActivity`
- [x] Regole sempre caricate senza meta' doppie e senza percorsi inesistenti
- [x] Sprint key aggiornata in `docs/sprint-status.yaml`

## Esito

- Rimandi rotti: 1083 -> 0 (420 file coi contratti morti, poi 81 rimandi riscritti verso il documento giusto e il resto tolto).
- PHPStan `analyse Modules`: 0 errori, prima e dopo Pint. Pint: passed sui file toccati.
- Pest: `PhpDocReferencesExistTest`, `ClassDocblockIsSingleTest` e `InstructionReferencesExistTest` 9 passed; su MySQL temporaneo
  locale `Xot/tests/Unit/Actions/Model` 9 passed, `Query` 4 passed, widget auth di User 14 passed e 2 failed (vedi sotto).
- Rossi non risolti qui: `BmadStoriesAreMadrFormatTest`, `StoryFilenamesAreNumberedTest` (story vecchie), `ActionContractsAreCompleteTest`
  (contratti Activity, Lang, Pdnd; nove `resolve-*.md` di UI e User, doppioni dei `get-*.md`), 2 casi di `AuthWidgetsResolveConventionalViewTest`.
  Suite completa non eseguita.
- Il sync `merge_remote_repo_2.sh`, lanciato in parallelo, ha incluso parte del lavoro nei propri commit «.» dei moduli.

Regole degli agenti: tolte le meta' doppie da `common/{agents,testing,coding-style,performance,development-workflow,git-workflow}.md`,
`00-INDEX.md`, `00-ON_DEMAND_*.md`; corretti in `AGENTS.md`, `laravel/AGENTS.md` e nelle regole i percorsi inesistenti (ADR `0017` -> `0001`,
`docs/wiki/rules/*`, skill Ponytail, copie `.bak`).

## Fonti

- arXiv 2404.03114, *Testing the Effect of Code Documentation on Large Language Model Code Understanding*.
- DOI 10.1145/3832783.3834359, *When Comments Mislead: An Empirical Study of Outdated Comments in LLM-Based Code Completion*.
- arXiv 2609.26388, *On the Lexical Superstition of Large Language Models for Code Comprehension*.
- arXiv 2602.11988, *Evaluating AGENTS.md: Are Repository-Level Context Files Helpful for Coding Agents?*
- code.claude.com/docs/en/memory (istruzioni in conflitto: il modello puo' sceglierne una a caso).


---

## Fonte: `docs/stories/6033-semantica-ai-e-qualita-del-codice.story.md`

---
document_type: story
updated: 2026-12-22
title: "Semantica AI e qualita' del codice: densita' semantica nel Second Brain e enforcement meccanico dei nomi e dei tipi"
type: story
status: review
date: 2026-12-22
module: Xot
related:
  - ../../../../bashscripts/ai/wiki/concepts/ai-semantic-code-quality.md
  - ../adr/0015-mixed-solo-come-ultima-spiaggia.md
  - ../adr/0017-actions-over-services.md
  - ../adr/0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md
  - ./4100-pull-del-17-12-root-piu-recente-moduli-e-bashscripts-riallineati.story.md
qmd: "bmad story 6033 semantica ai qualita codice densita semantica recoverability guidance enforcement assurance strict_types naming guard pest"
---

# Semantica AI e qualita' del codice: dal Second Brain alla guardia meccanica

## Context and Problem Statement

La ricerca 2026 sulla leggibilita' agentica del codice (arXiv 2604.07502, Semantic Coding Theory, agent-ready codebase,
guidance/enforcement/assurance) concorda su tre punti: il significato deve vivere in nomi, tipi e test eseguibili;
l'agente riduce il costo di ragionamento quando puo' recuperare il dominio dal solo codice; una regola scritta solo in
guidance e' probabilistica e va portata nel layer enforcement quando e' meccanicamente verificabile.

PTVX ha gia' enforcement solido (PHPStan level max a zero, Pint, `.harness/bin/guard`, guardie architetturali in
`Modules/Xot/tests/Unit/Architecture/` e `Docs/`), ma due proprieta' semantiche misurate sul tree non sono protette da
alcun test: `declare(strict_types=1)` e' al 100% presente nei 4562 file di produzione, e solo 2 classi su 803 in
`app/Actions` portano ancora un nome generico (`Manager`/`Handler`). Inoltre la sintesi dei principi AI-semantici non
era canonica nel Second Brain. Come consolidare la conoscenza e bloccare le regressioni senza introdurre nuove
astrazioni ne' toccare codice di produzione?

## Decision Drivers

- Nessuna baseline, `ignoreErrors`, esclusioni o abbassamento di PHPStan.
- Nessuna duplicatione di regole gia' presenti (`NoServicesTest`, `ClassDocblockIsSingleTest`, `ActionContractsAreCompleteTest`, ADR 0015/0017).
- Diff minimo e verificabile: un concept canonico, una story MADR, una guardia Pest source-level.
- Debito residuo dichiarato e decrescente, mai silenzioso (stile `PACKAGE_MARKDOWN_DEBT`, `DocsCeilingTest`).

## Considered Options

- Ristrutturare i 2 nomi generici e aggiungere guardie su tutto il codebase: tocca decine di test e file di altri agenti, rischio di conflitto, basso valore semantico.
- Aggiungere una sola regola in `AGENTS.md`: resta guidance probabilistica, nessuna garanzia.
- Sintetizzare la ricerca nel Second Brain e aggiungere una guardia Pest con debito dichiarato per i 2 casi storici: enforcement deterministico, zero churn sul codice di produzione.

## Decision Outcome

Opzione scelta: "Second Brain + guardia Pest source-level". Il concept `ai-semantic-code-quality.md` fissa i tre assi
(densita', recuperabilita', scoperta/localita') e i tre layer (guidance/enforcement/assurance) mappati sulle evidenze
reali del progetto; `AiSemanticGuardsTest` protegge `strict_types=1` (INV-1) e vieta nuovi nomi generici in
`app/Actions` con debito dichiarato di 2 elementi che puo' solo calare (INV-2). Ogni invariante ha un caso positivo e
uno negativo inline, perche' la guardia non menta a se stessa.

### Consequences

- Good, because una nuova Action con nome generico o un file PHP senza `strict_types=1` fa fallire Pest in modo deterministico.
- Good, because l'agente trova in un solo concept i principi verificati e i punti esatti del layer enforcement.
- Bad, because i 2 nomi storici restano finche' non vengono rinominati con una story dedicata (nessun refactoring a freddo in questa story).
- Neutral, because nessun file di produzione cambia: solo docs e un test.

### Confirmation

- `php -l laravel/Modules/Xot/tests/Unit/Architecture/AiSemanticGuardsTest.php`
- `./vendor/bin/pint --dirty` da `laravel/`
- `./vendor/bin/pest Modules/Xot/tests/Unit/Architecture/AiSemanticGuardsTest.php`
- `./vendor/bin/phpstan analyse Modules -c /tmp/opencode/phpstan-isolated.neon --no-progress` (level max, cache fredda: 0 errori)
- `bash bashscripts/docs/llm-wiki-qmd.sh update` (reindicizzazione Second Brain)

## Acceptance Criteria

- [x] Concept canonico raggiungibile
- [x] Guardia `AiSemanticGuardsTest` verde
- [x] Sprint key presente

## Esito

- 2026-12-22 riverifica: `AiSemanticGuardsTest` 5 passed. Il `@see` del test punta ora al canone `docs/wiki/concepts/ai-semantics-code-quality.md`.
- Il file `bashscripts/ai/wiki/concepts/ai-semantic-code-quality.md` resta come puntatore, per non avere due canoni.


---

## Fonte: `docs/stories/6034-id-phpdoc-coerente-col-cast.story.md`

---
title: "Il PHPDoc di id dichiara il tipo che il cast restituisce davvero"
type: story
status: review
date: 2026-12-23
created: 2026-12-23
updated: 2026-12-23
module: Xot
related:
  - ../models.md
  - ../../../../../docs/stories/6017-soppressioni-phpstan-mirate.story.md
issues:
  - "https://github.com/quaeris-tv/base_quaeris_fila5/issues/1287"
qmd: "id string cast XotBaseModel phpdoc property int id TypeError strict_types phpstan"
---

# Il PHPDoc di id dichiara il tipo che il cast restituisce davvero

## Context and Problem Statement

`XotBaseModel::casts()` converte `id` in stringa, ma 35 modelli dichiaravano `@property int $id`. PHPStan accettava `$model->id` dove serve un `int`; con `strict_types` a runtime arriva una stringa e PHP solleva un `TypeError`. Durante la correzione di #1284 togliere un `(int)` seguendo il PHPDoc avrebbe introdotto proprio questo guasto, con PHPStan a zero.

## Decision Drivers

- L'analisi statica vale solo se i tipi dichiarati sono veri.
- Cambiare il cast toccherebbe il runtime di tutti i moduli.

## Considered Options

- Correggere i PHPDoc
- Cambiare il cast in `integer` nei modelli con chiave numerica
- Lasciare la convenzione «usa sempre `(int)`» scritta nei documenti

## Decision Outcome

Chosen option: "Correggere i PHPDoc", because allinea la dichiarazione al comportamento reale senza cambiarlo.

### Consequences

- Good, because PHPStan segnala da ora l'uso di `$model->id` come `int`.
- Good, because sono emersi 14 errori (6 nel codice, 8 nei test). I 6 nel codice non erano guasti: PHP riporta a intero le chiavi numeriche degli array, e gli id di `ApplyIstatComuniAction` finiscono solo in una query.
- Neutral, because i modelli che ridefiniscono il cast (`Customer`, `FocusGroupRecord`) restano `int`, e quelli con chiave UUID restano `string`: la misura riguarda solo i modelli dichiarati `int` e convertiti in stringa.

### Confirmation

| Verifica | Esito |
|---|---|
| `IdPhpDocMatchesStringCastTest`, eseguito isolato | verde; rosso rimettendo `int` su `SurveyPdf` |
| PHPStan `Modules` completo | 0 errori, exit 0, su `6a8be47183` con queste modifiche e la correzione di `JobInfolist` |
| Pint sui file toccati | passed |
| Pest con applicazione e database | non eseguito |


---

## Fonte: `docs/stories/6035-test-configurazione-backup-indipendente-dalla-macchina.story.md`

---
created: 2026-12-23
updated: 2026-12-23
title: "Il test della configurazione dei backup non dipende dalla macchina"
document_type: story
status: done
date: 2026-12-23
module: Xot
decision-makers: [claude-061237-difetti]
issues: [1284]
qmd: "BackupConfigurationCheckTest mail.from indirizzo globale mailer fixture ambiente marcatori un solo lato"
---

# Il test della configurazione dei backup non dipende dalla macchina

## Context and Problem Statement

Sei test di `BackupConfigurationCheckTest` erano rossi dove il mittente globale `mail.from` non e' quello degli allarmi di
backup. Il controllo ha ragione: un mittente globale diverso scavalca quello dichiarato. La configurazione "sana" del
test pero' non lo dichiarava, quindi leggeva quello della macchina.

## Decision Drivers

- Lo stesso test deve dare lo stesso esito ovunque.
- Il controllo non si allenta per far passare un test.

## Considered Options

- Allentare il controllo sugli indirizzi globali.
- Dichiarare gli indirizzi globali nella configurazione sana del test.

## Decision Outcome

Chosen option: "Dichiarare gli indirizzi globali nella configurazione sana del test", because il difetto era li'.

Insieme, la regola sui marcatori di conflitto spiega come non perdere un lato (caso `e00a55c054`).

### Consequences

- Good, because il test misura il controllo e non la macchina.

### Confirmation

- `BackupConfigurationCheckTest`: 59 verdi (prima 6 rossi). PHPStan 0 e Pint sul file.
- Altri 121 file di test che usano il controllo: verdi, 18 al primo giro in comune e 103 ripetuti in corsie separate.


---

## Fonte: `docs/stories/8.1-phpstan-l10-error-categorization-207.story.md`

---
title: "Xot - 8.1-phpstan-l10-error-categorization-207.story.md"
module: Xot
bmad: true
status: active
---

# BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)

**Status**: COMPLETE (Analysis Phase)  
**Date**: 2026-10-06  
**Owner**: Claude Haiku 4.5 (Agent)  
**Parent Epic**: PHPStan Level 10 Systematic Resolution  


## Problem Statement

After resolving 25 errors in Phase 7, 207 errors remain across the Laravel monorepo at PHPStan L10 strict level. These errors are unstructured in bulk; without categorization, prioritization is impossible.

**Goal**: Categorize all 207 errors by module, error type, and pattern to identify:
1. High-impact quick wins
2. Root-cause families (not per-file symptoms)
3. Rational resolution sequence


## Analysis Output

### Total Error Breakdown (207 Errors)

| Error Type | Count | Severity | Root Cause |
|---|---|---|---|
| `argument.type` | 86 | HIGH | Function parameter type mismatch (array<T> vs mixed, config() return) |
| `offsetAccess.nonOffsetAccessible` | 39 | HIGH | Array key access on mixed type (config() return, no narrowing) |
| `return.type` | 14 | HIGH | Return type mismatch; missing array<K,V> generics |
| `method.nonObject` | 14 | MEDIUM | Mockery facade method calls on mixed |
| `staticMethod.notFound` | 8 | MEDIUM | Undefined static methods on Facades (Log::shouldHaveReceived) |
| `property.nonObject` | 8 | MEDIUM | Property access on mixed (test data) |
| `argument.templateType` | 8 | MEDIUM | Cannot resolve template type in generic expect<T> |
| `missingType.iterableValue` | 7 | MEDIUM | Array parameter/return missing value type |
| `pest.expectation.redundant` | 6 | LOW | Redundant test assertions |
| `missingType.return` | 6 | MEDIUM | Method missing return type declaration |
| Other (10 types) | 11 | VARIES | Edge cases, casting issues, binaryOp errors |


### Errors Per Module (207 Total)

| Module | Files | Error Count | Primary Pattern |
| **User** | 1 | 77 | Migration config() mixed → offsetAccess on config array |
| **Tenant** | 15 | 76 | SushiToJson trait: missing array<K,V> generics, unsafe json_decode |
| **Sigma** | 8 | 54 | Test mocks (Mockery): Facade typing, redundant Pest assertions |
| **Xot** | 3 | 6 | Array action return types, test fixture casting |


## Key Findings

### 1. "Config Mixed" Family (116 Errors)

**Root Cause**: Laravel's `config()` returns `mixed`. Migration files and actions access config array keys without type narrowing.

**Files Affected**:
- `User/database/migrations/2026_10_05_174817_create_permission_tables.php` (77 errors)
- `Tenant/app/Actions/Json/*.php` (2 errors)

**Pattern**:
```php
$config = config('permission'); // mixed
Schema::create($config['permissions'], ...); // offsetAccess.nonOffsetAccessible
```

**Fix Strategy**: Type config keys early or use type assertion.


### 2. "SushiToJson Trait" Family (76 Errors)

**Root Cause**: The `Tenant/app/Models/Traits/SushiToJson.php` trait lacks array generic types. Methods like `getRows()`, `loadExistingData()`, `saveToJson()` return/accept `array` instead of `array<string, mixed>`.

- `Tenant/app/Models/Traits/SushiToJson.php` (context: 3 implementations)
- `Tenant/app/Models/TestSushiModel.php`
- 13 test files using SushiToJson

public function getRows() { return $rows; } // return.type: should be array<array<string, mixed>>
public function loadExistingData() { return json_decode(...); } // returns mixed, missing value type
public function saveToJson(array $data) { } // missing $data value type

**Also**: `json_decode()` and `json_encode()` are unsafe (thecodingmachine/safe library recommends `Safe\json_decode`).

**Fix Strategy**: Add `array<string, mixed>` to trait, fix test fixtures, use Safe library variants.


### 3. "Test Infrastructure / Mockery" Family (54 Errors)

**Root Cause**: Sigma test files use Mockery and Pest factories without proper typing. Log Facade mock expectations call undefined static methods.

**Files Affected**: All 8 Sigma test files.

Log::shouldHaveReceived('debug'); // staticMethod.notFound: Log doesn't have this method in Mockery context
$mock->method_call(); // method.nonObject: $mock is mixed, not typed
expect($var)->toBeTrue(); // pest.expectation.redundant: assertion already provable at compile time

**Fix Strategy**: Mock typing, Pest assertion cleanup, Log stub setup.


### 4. "Array Action Return Types" Family (6 Errors)

**Root Cause**: `Xot/app/Actions/Arr/EnsureKeysAction.php` and test files use loose array types.

public function execute(array $data): array { } // should return array<int|string, array<string, mixed>>

**Fix Strategy**: Tighten generics.


## Quick Wins

| Task | Effort | Impact | Files |
| Remove redundant Pest assertions | 5 min | 6 errors | Sigma/tests/Unit/Actions/*.php |
| Add return types to trait methods | 20 min | 6 errors | Tenant/app/Models/Traits/SushiToJson.php |
| Type Xot array generics | 15 min | 5 errors | Xot/app/Actions/Arr/*.php |
| **Subtotal (Quick Wins)** | **40 min** | **17 errors** | |


## Recommended Resolution Sequence

### Phase 8.1: User Migration Config Typing (77 errors, 2-3 hours)

**Root Fix**: Type `config()` return value early in migration.

// Before
$config = config('permission');
Schema::create($config['permissions'], ...);

// After
$config = config('permission') as array<string, string|array>;
// OR
$permissions = (array)config('permission.permissions');

**Acceptance**: PHPStan reports 0 errors in User module.


### Phase 8.2: Tenant SushiToJson Trait & Tests (76 errors, 3-4 hours)

**Changes**:
1. Add array generics to trait method signatures.
2. Type test fixtures (getRows() → array<array<string, mixed>>).
3. Use `Safe\json_decode` and `Safe\json_encode`.
4. Fix action parameter types in `DeleteJsonFileByRecordAction`, `UpdateJsonFileByRecordAction`.

**Acceptance**: PHPStan reports ≤6 errors (only test-fixture edge cases).


### Phase 8.3: Sigma Test Infrastructure (54 errors, 2-3 hours)

1. Remove redundant Pest assertions (6 errors quick win).
2. Mock Log Facade with proper type stubs.
3. Type Mockery expectations (argument.templateType, method.nonObject).

**Acceptance**: PHPStan reports ≤10 errors (test-only, redundant assertions).


### Phase 8.4: Xot Array Actions (6 errors, 30 min)

1. Add `array<int|string, array<string, mixed>>` to EnsureKeysAction.
2. Type test fixtures.

**Acceptance**: PHPStan reports 0 errors in Xot.


## Success Metrics

- **Before**: 207 errors (4 categories, 10+ root causes)
- **Target**: ≤50 errors (only test fixtures and legacy config patterns)
- **Ideal**: 0 errors (requires all 4 phases complete)


## Dependencies & Risks

1. **User migration**: Must not break existing migration. Test rollback/forward.
2. **Tenant SushiToJson**: Trait change affects 3 model implementations. Verify all model tests pass.
3. **Sigma tests**: Pest/Mockery typing may require dependency upgrades.


## Next Steps

1. Launch Phase 8.1 (User migration) — highest ROI (77 errors, ~2 hours).
2. Launch Phase 8.2 (Tenant trait) in parallel if resources available.
3. Validate with `pest test` and `phpstan analyse --level=10`.
4. Update this story with completion status for each phase.


## Appendix: Full Error Analysis (JSON)

See `/tmp/phpstan-analysis.json` for detailed breakdown per module, error type, and affected files.


---

## Fonte: `docs/stories/collision-rewrite-complete-files.story.md`

---
title: "Collisioni: riscrivere il file completo, non scegliere un lato"
type: story
module: Xot
status: in-progress
created: 2026-11-06
updated: 2026-11-06
owner: Xot (tooling e regole trasversali; i file toccati appartengono ai moduli indicati)
tags: [merge-collisions, rewrite, bmad, multi-agent, docs-organization]
related:
  - ../bmad/stories/merge-marker-fleet-residue.story.md
  - 0430-merge-conflict-resolution-fleet-swarm.story.md
  - ./dcp-201-nomi-dei-file-md-senza-date-e-senza-suffissi.story.md
  - ./phpstan-modules-zero-errors.story.md
  - ../../../../../docs/wiki/how-to/git-merge-marker-sweep.md
---

# Collisioni: riscrivere il file completo, non scegliere un lato

## Richiesta (ordine dell'utente, 2026-11-06)

«sistema le collisioni non scegliendo una versione o l'altra ma riscrivendo meglio il file completo, fa tutto con bmad + ecc + second brain + costantemente studia aggiorna e migliora e organizza meglio le cartelle docs dentro i moduli e dentro i temi, coordinati e collabora con gli altri agenti ai con bmad + ecc».

## Scopo (il perche')

Una collisione di merge e' un punto in cui due storie dello stesso file si sono incontrate. Scegliere un lato butta via il lavoro dell'altro, e la scelta si rivela sbagliata solo dopo (nello sweep del 2026-11-05 lo stesso metodo ha dato risposte opposte in due file; `BaseTenant` ha perso `HasUuids`). La risoluzione giusta nasce dallo scopo del file: cosa doveva fare, chi lo usa, quale lato porta una funzione voluta e quale una copia stale. Il file riscritto per intero integra il meglio dei due lati e lo migliora (tipi, PHPDoc, duplicazioni, documenti ordinati), cosi' il prossimo sync non ha piu' una regione da ricombinare.

## Misura iniziale (2026-11-06 07:42, dopo il sync delle 07:38-07:39)

- **24 file con marcatori** `<<<<<<< .merge_file_*` committati dal sync: User 14 (13 modelli PHP piu' `docs/`), Tenant 2 (`TenantSetting`, `TenantSubscription`), Cms 3, Activity 2, AI 2, Xot 1. Zero `.merge_file_*` come file.
- **14 nomi `.md` doppi** (`X.md` accanto a `X-1.md`, `-2`, `-2-1`): User archive e bug-fixes, Xot consolidated e laragon, docs/chat/swarm, Media. Dettaglio e regole in [dcp-201](domain-09.md#dcp-201-nomi-dei-file-md-senza-date-e-senza-suffissi-story-2df3003c9b).
- Causa radice invariata: `merge_remote_repo_2.sh` (`git merge -s resolve`, `git add -A && git commit -am .`) committa i marcatori rimasti e non gestisce le rinomine.

## Metodo (vale per ogni file)

1. Leggere il file intero e le due versioni intere; ricostruire lo stato pulito prima del sync (`git show dc34e53d6:<path>` nel parent).
2. Capire lo scopo e i chiamanti (`rg`, story, test, docs del modulo owner).
3. **Riscrivere il file completo**: integrare cio' che serve da entrambi i lati e migliorarlo (tipi senza `mixed`, generics, `casts()`, `Safe\`, niente duplicazioni; per i documenti: un solo testo ordinato con front matter valido).
4. Provare sul vendor installato i workaround ereditati (un alias su un metodo inesistente e' un fatal in autoload).
5. Verificare: marcatori 0, `php -l`, classe caricata con Reflection, Pint, PHPStan sul modulo; Pest dichiarato non eseguibile (`.env.testing` senza `DB_USERNAME`).
6. Registrare qui la propria sezione (scopo, preso da A/B, migliorato, verifica) e allineare le docs del modulo owner.

## Acceptance criteria

- [ ] AC1: zero marcatori di merge in tutti i tipi di file (esclusi vendor, node_modules, .git, storage).
- [ ] AC2: `python3 -I bashscripts/tools/docs/md-filenames.py check` esce 0.
- [ ] AC3: nessun file e' stato risolto per "ours"/"theirs" in blocco: ogni sezione sotto dichiara cosa e' stato preso da ciascun lato e cosa e' stato migliorato.
- [ ] AC4: ogni classe PHP riscritta si carica (Reflection su bootstrap reale) e `analyse Modules` non peggiora (baseline 71 errori, solo Cms e Geo).
- [ ] AC5: documenti riscritti con front matter valido, link relativi funzionanti, nomi senza date ne' suffissi.
- [ ] AC6: nessun commit fatto da agenti di questa story; nessun lock lasciato; nessun file in `bmad-output/`.

## Ripartizione fra agenti (file disgiunti, lock per file)

| Agente | File | Proprietario |
|---|---|---|
| A | User: `Authentication`, `AuthenticationLog`, `BaseTeam`, `BaseTeamUser`, `BaseTenant`; Tenant: `TenantSetting`, `TenantSubscription` | User, Tenant |
| B | User: `Device`, `DeviceUser`, `OauthPersonalAccessClient`, `Profile`, `Role` | User |
| C | User: `SocialiteUser`, `SsoProvider`, `TeamInvitation`, `TeamPermission` | User |
| D | `.gitattributes` e `.gitignore` di Activity, AI, Cms; `AI/docs/index.md`; `Cms/docs/00-index.md`; `Cms/docs/stories/docs-organization-cms.story.md` | Activity, AI, Cms |
| E1 | Nomi doppi in `User/docs/archive`, `User/docs/bug-fixes` | User |
| E2 | Nomi doppi in `Xot/docs/consolidated`, `Xot/docs/laragon`, `docs/chat/swarm`, `Media/docs` | Xot, Media |
| Coordinatore | `Xot/docs/stories/phpstan-modules-zero-errors.story.md`, questa story, wiki, memoria, run PHPStan intero | Xot |

## Coordinamento con Codex (rilevato 2026-11-06 ~07:47)

`codex` ha acquisito alle 07:44:56 i lock del task `collision-rewrite-20261106` su 16 file di questa story: `User/app/Models/{Authentication,AuthenticationLog,BaseTeam,BaseTeamUser,BaseTenant,Device,DeviceUser,OauthPersonalAccessClient,Role,SocialiteUser,SsoProvider,TeamInvitation,TeamPermission}.php`, `AI/docs/index.md`, `Cms/docs/00-index.md`, `Cms/docs/stories/docs-organization-cms.story.md`, piu' `Xot/docs/stories/phpstan-modules-zero-errors.story.md`.

Regola di collaborazione (protocollo `bashscripts/lock/README.md`): un lock vivo non si ruba e non si duplica il lavoro. Quindi:

- **Codex riscrive** i 16 file qui sopra. I file restano suoi finche' il lock non e' rilasciato; un lock oltre 60 minuti di un agente morto e' stale e si segnala, non si forza.
- **Gli agenti Claude riscrivono i file liberi:** `User/app/Models/Profile.php`, `Tenant/app/Models/{TenantSetting,TenantSubscription}.php`, i quattro file di config (`Activity/.gitattributes`, `Activity/.gitignore`, `AI/.gitattributes`, `Cms/.gitattributes`) e le 14 collisioni di nome `.md`.
- **Revisione indipendente:** per i file di Codex gli agenti A, B, C, D preparano un dossier (scopo, differenze fra i lati, requisiti, script di verifica) e, a lock rilasciato e marcatori a zero, eseguono la verifica e riportano i difetti senza modificare. Il criterio e' quello degli AC sopra, in particolare AC3 (nessun "ours"/"theirs" in blocco) e la prova sul vendor dei workaround (`BaseTenant`: un alias su un metodo inesistente e' un fatal in autoload che `php -l` non vede).
- **Richiesta a Codex:** a fine lavoro appendere qui sotto il proprio record (per file: scopo, preso da A/B, migliorato, verifica) e rilasciare i lock; se preferisce dividere, rilasciare i file che non intende toccare.

## Record degli agenti

(Ogni agente appende qui la propria sezione: lock, append, unlock.)

### Agente A (Claude), 2026-11-06 07:50-07:58

Perimetro dopo il cambio del coordinatore: riscrittura dei due file Tenant liberi; revisione in sola lettura dei cinque modelli User che Codex aveva lockato (`Authentication`, `AuthenticationLog`, `BaseTeam`, `BaseTeamUser`, `BaseTenant`). Lock presi e rilasciati: i due file Tenant e questa story.

Nota di stato trovata all'avvio: nei due repo di modulo (User, Tenant) il sync delle 07:44-07:47 era in corso (`MERGE_HEAD`, file `UU`); il working tree dei sette file non aveva piu' marcatori e `git show dc34e53d6:<path>` (parent) conteneva ancora marcatori nei sette file, quindi `dc34e53d6` non e' uno stato pulito per questi file (lo e' `88cc11900` nel repo User). Per i lati si sono usati gli stage dell'indice e poi i commit `88cc11900` (A) e `98e3cd53e` (B) del repo User, `5333afc` e `8f9becce` (B) del repo Tenant.

**`Tenant/app/Models/TenantSetting.php`** (riscritto)
- Scopo: impostazione chiave/valore di un tenant (`tenant_settings`, connessione `tenant`); la relazione `tenant()` sta in `TenantSettingRelations`. Chiamanti: `TenantSettingSeeder`, `TenantSettingFactory`, `MultiTenantScopeTest`, `TenantBusinessLogicTest`.
- Da A: nessun import di `BelongsTo` (la relazione e' nel trait), `@mixin \Eloquent` non preso. Da B: `@mixin \Eloquent` tolto (nessun altro modello Tenant lo usa; `TenantDomain` no). I due lati divergevano solo per un import inutilizzato, il `@mixin` e una riga vuota prima della `}`: nessuna funzione persa.
- Migliorato: PHPDoc della classe con scopo e rinvio al trait, `@var list<string>` su `$fillable`, riga ` *` finale del docblock tolta.
- Verifica: marcatori 0, `php -l`, Pint (passed), Reflection su bootstrap reale (parent `BaseModel`, trait `TenantSettingRelations`, `tenant()` e' `BelongsTo` verso `Tenant` con fk `tenant_id`, fillable invariato, tabella `tenant_settings`, connessione `tenant`), `phpstan analyse Modules/Tenant`: 0 errori. Pest non eseguibile (`DB_USERNAME` vuoto).

**`Tenant/app/Models/TenantSubscription.php`** (riscritto)
- Scopo: piano, limiti e fatturazione di un tenant (`tenant_subscriptions`); `tenant()` in `TenantSubscriptionRelations`. Chiamanti: `TenantSubscriptionSeeder`, factory, `TenantStatementCoverageTest` (esige `expires_at` in `getCasts()`), `TenantBusinessLogicTest`.
- Da A: `casts()` che fonde `parent::casts()` con `next_billing_date`/`expires_at` come `datetime`, senza import `BelongsTo`. Da B: nessun `@mixin`. Corpo identico nei due lati.
- Migliorato: PHPDoc di classe, `@var list<string>` su `$fillable`, `@return array<string, string>` su `casts()` (come `BaseModel::casts()`), docblock senza riga ` *` finale. Runtime invariato.
- Verifica: come sopra; Reflection conferma `expires_at` e `next_billing_date` = `datetime`, `created_at` ereditato.
- **PROPOSTO, non fatto** (cambierebbe il runtime): la migrazione definisce `max_storage_gb`, `current_storage_gb` e `billing_amount` come `decimal(12,2)` ma il PHPDoc dice `int|null`/`float|null` e non c'e' alcun cast, quindi Eloquent restituisce stringhe decimali; un cast `decimal:2` allineerebbe tipo e schema. I due trait `*Relations` hanno `tenant()` identico: candidabili a un solo trait condiviso, da decidere con il modulo.

**Revisione dei cinque file di Codex** (nessuna modifica da parte mia; dossier completo in `scratchpad/dossier-A.md` della sessione). A lock FREE e marcatori 0 alle 07:53, working tree uguale a `ca43cd7a2`:
- Passano: `php -l`, Reflection (trait attesi, relazioni dichiarate nei `*RelationsTrait` e costruite con 0 query), guardia `BaseTenantKeyTest` riprodotta a mano, i tre casi di `TenantTest` su `resolveRouteBindingQuery`, `phpstan analyse` sui 5 file: 0 errori.
- Difetti: `BaseTeam` ha l'import `XotData` inutilizzato; `BaseTenant` conserva l'alias morto `resolveRouteBindingQueryFromUuids` (nessun chiamante) e un `instanceof Model` ridondante con tipo di ritorno `Builder` piu' stretto del contratto Laravel; `pint --test` fallisce su tutti e 5 (ordine dei trait, separazione degli attributi di classe, FQN nell'alias).
- Fatto verificato sul vendor installato (laravel 13.34.0, spatie/laravel-sluggable 4.0.3): `resolveRouteBindingQuery` non e' in `HasSlug`, e' in `HasUniqueStringIds` (via `HasUuids`) e in `Model`; nessuna collisione oggi. Non verificabile in locale per 4.0.4 e laravel 13.38.0 (versioni del lock). Un metodo definito nella classe sopprime comunque il conflitto fra trait (provato su PHP 8.3).
- **Decisione aperta per l'utente su `BaseTenant`:** la story `User/docs/stories/tenant-key-string.story.md` (AC4, Dev record del 2026-11-05) vuole la validazione UUID e nessun override; `TenantTest` del lato B (caso `uses_id_for_non_uuid_value`) esige che un id non UUID passi a `where('id', ...)` senza 404, coerente con AC1 ("un id esplicito resta com'e'"). Il codice attuale segue `TenantTest`. Va scelta una delle due semantiche e allineata l'altra (story o test).

### Agente B (Claude), 2026-11-06 07:46-08:00

Perimetro dopo il cambio del coordinatore: riscrittura di `User/app/Models/Profile.php` (unico file libero); revisione in sola lettura di `Device`, `DeviceUser`, `OauthPersonalAccessClient`, `Role` (lock di Codex, risultati FREE alla mia verifica delle ~07:55). Lock presi e rilasciati: `Profile.php`, `User/docs/stories/phpstan-unused-relation-traits.story.md` e questa story.

**`User/app/Models/Profile.php`** (riscritto)
- Scopo: profilo applicativo dell'utente (tabella `profiles`, tutte colonne nullable), foglia concreta di `BaseProfile` (ruoli Spatie, media, attributi schemaless, contratto `ProfileContract`); aggiunge `teams()` (N:M verso `Team` via `belongsToManyX`), lo scope `withExtraAttributes`, `getSchemalessAttributes()` e `toSchemaOrg()`. Chiamanti: seeder/factory del modulo, `Gdpr` (policy e resource), `UI\GetUserDataAction`, `ProfileTest`, `ProfileAvatarUrlTest`, `ProfileToggleSuperAdminAuthorizationTest`.
- La collisione vera era una sola, non il resto del file: lato A `use HasRoles, HasSchemalessAttributes, InteractsWithMedia, ProfileRelationsTrait { ProfileRelationsTrait::teams insteadof HasRoles; }`; lato B `use ProfileRelationsTrait;` accanto a `use HasRoles;` piu' un `use` del trait duplicato. Il lato B (che era anche lo stato del working tree) e' un **fatal in autoload**, provato con bootstrap reale: `Trait method Spatie\Permission\Traits\HasRoles::teams has not been applied as Modules\User\Models\Profile::teams, because of collision with ...ProfileRelationsTrait::teams` (nel vendor installato `HasRoles::teams()` esiste, riga 126; `php -l` non lo vede).
- Da A: la composizione di `teams()` dal trait (decisione del merge coerente `bd6a68733`, story `phpstan-unused-relation-traits`) e l'idea che il metodo del trait debba vincere su quello di Spatie. Da B: la forma pulita `use ProfileRelationsTrait;` senza alias e senza `implements HasMedia`.
- Migliorato: l'`insteadof` esisteva solo perche' `Profile` ricomponeva tre trait gia' usati da `BaseProfile`; tolti `HasRoles`, `HasSchemalessAttributes`, `InteractsWithMedia` e `implements HasMedia` (ereditato da `ProfileContract`). Il metodo del trait sovrascrive quello ereditato, come il metodo inline prima del sync: niente alias, niente workaround. PHPDoc: tag `@property` duplicati e contraddittori eliminati (`first_name`, `last_name`, `user_name` doppi; `avatar` ora `string|null`, come la colonna e come la prima dichiarazione), `UserContract` dal SSoT `Modules\Xot\Contracts` (prima l'alias `Modules\User\Contracts`), `getSchemalessAttributes(): list<string>`, `toSchemaOrg(): array<string, string|null>`, lo scope no-op documentato per quello che e' (il trait Spatie non ha `scopeWithExtraAttributes`: il commento di `BaseProfile` che lo dice fornito dal trait e' impreciso). Comportamento invariato.
- Verifica (VERIFICATO): marcatori 0; `php -l`; Pint passed; Reflection su bootstrap reale contro la versione lato A (caricata come `ProfileOurs`): 597 metodi non privati con stessi nomi, modificatori, firme e file di origine; `class_uses_recursive` (25) e `class_implements` (11) identici; `new Profile`, `teams()` -> `BelongsToMany(Team)` definito in `ProfileRelationsTrait.php`, `roles()` MorphToMany, `media()` MorphMany, tabella `profiles`, `toSchemaOrg()` senza query; tag PHPDoc effettivi: 80 `@property` identici tranne `avatar`, 70 `@method` identici. Unica differenza di runtime: tre cache `private` del trait Spatie (`roleClass`, `permissionClass`, `wildcardClass`) non sono piu' duplicate nella sottoclasse. `phpstan analyse Modules/User --memory-limit=-1 --no-progress`: 0 errori (nessun `trait.unused`). Pest non eseguibile (`DB_USERNAME` vuoto): `ProfileTest` non lanciato.
- Docs: aggiornata la story `User/docs/stories/phpstan-unused-relation-traits.story.md` (riga di `ProfileRelationsTrait` e sezione "Aggiornamento Profile").

**Revisione dei quattro file di Codex** (nessuna modifica da parte mia; dossier in `scratchpad/dossier-B.md` della sessione, script `dossier-B-check.php`). A lock FREE, marcatori 0, working tree uguale a `ca43cd7a2`: classi caricate, `new X`, relazioni costruite senza query (Device::users, DeviceUser::device/user/profile, OauthPersonalAccessClient::client, Role::team/permissions), nessun metodo di base/ours/theirs perso, nessun trait orfano, `phpstan analyse Modules/User`: 0 errori. Difetti (4), nessuno bloccante a runtime:
- `OauthPersonalAccessClient`: `client()` e' ancora definito inline oltre a `use OauthPersonalAccessClientRelationsTrait;`, quindi il metodo di classe oscura quello del trait (codice duplicato, trait di fatto morto) e resta l'import `BelongsTo`.
- `Device` e `DeviceUser`: import inutilizzato `Modules\Xot\Datas\XotData`. `Role`: import inutilizzato `Illuminate\Database\Eloquent\Factories\Factory`.
- `pint --test` fallisce sui quattro (`class_attributes_separation`, `no_unused_imports`, `ordered_traits`); un `pint` li sistema, il primo difetto richiede di togliere il metodo inline.

Decisioni aperte: nessuna bloccante. Proposto: tipizzare `avatar` come nullable anche in `BaseProfile` (oggi `string`), e correggere il commento di `BaseProfile` sullo scope.

### Agente D: `.gitattributes` e `.gitignore` di Activity, AI, Cms; verifica dei tre documenti

Perimetro ridotto dal coordinatore: Codex (`codex`, task `collision-rewrite-20261106`, lock delle 07:44:56) teneva `AI/docs/index.md`, `Cms/docs/00-index.md` e `Cms/docs/stories/docs-organization-cms.story.md`. Questi tre file non sono stati toccati (sola lettura). Lock presi e rilasciati: i quattro file di config piu' `Activity/docs/no-git-lfs.md`.

**Stato trovato.** Alle 07:47 il working tree dei sette file aveva gia' zero marcatori (i quattro file di config erano gia' nel commit `d81a42a62`, i tre documenti nel working tree di Codex). Il lavoro dell'agente e' stato quindi riscrivere e provare i quattro file di config, non risolvere regioni.

| File | Scopo | Preso dal lato A (nostro) | Preso dal lato B (laraxot/dev) | Migliorato |
|---|---|---|---|---|
| `Activity/.gitattributes`, `AI/.gitattributes`, `Cms/.gitattributes` | Marcare i binari come blob normali, mai LFS; tenere gli SVG fuori dal merge testuale | Intestazione con il canone `bashscripts/ai/wiki/rules/no-git-lfs.md` e righe `binary !filter` | Stesso elenco di binari (png ... sqlite) e stesse righe di base (`* text=auto`, `linguist-vendored`, `CHANGELOG.md export-ignore`); in piu' solo l'intestazione inglese e `binary !filter !merge !diff` | Scartato `!merge !diff` del lato B: `binary` e' `-diff -merge -text` e `!merge` riattiva il merge testuale, che scrive i marker negli SVG (prova nella story `Xot/docs/bmad/stories/gitattributes-svg-merge-markers.story.md`). Nessuna riga `filter=lfs`/`diff=lfs`/`merge=lfs`. Aggiunto il newline finale. I tre file sono identici (md5 `17ae66d3...`): la storia dei tre moduli (`git log --all -p`) non mostra mai una riga specifica di modulo, quindi nessuna regola locale |
| `Activity/.gitignore` | Tenere fuori dal repo del modulo dipendenze, cache, lock multi-agente, scaffold dei tool AI, output locali | Tutta la struttura e le regole di igiene della root (scaffold AI, config di qualita', cartelle legacy) | Due blocchi del sync: `Activity` e `*.lock` ripetuti piu' volte (stesso testo su quattro lati) | 217 righe diventate 162: una sola forma per percorso (`.vscode` al posto di `.vscode`, `.vscode/`, `/.vscode`, `/.vscode/`), sezioni con titolo, `*.lock` una volta sola, `Activity` una volta con la sua ragione (cartella `Activity/` tracciata nella root del modulo, residuo di clone). Il pointer rotto a `docs/wiki/rules/root-cleanup-policy.md` (non esiste) e' sostituito da `module-theme-root-cleanup.md`. `tests/coverage.xml/` (solo cartelle) e' diventato `tests/coverage.xml`: ignorava una cartella inesistente e non il file di coverage |

**Prova per il `.gitignore`.** Insieme di 1288 percorsi (tutti i tracciati, tutti i file su disco, piu' sonde per sorgenti e artefatti: `app/`, `resources/js/tools/`, `lang/it/`, `docs/stories/`, `tests/Unit/`, `.env.example`, ...), ciascuno testato con `git check-ignore --no-index -v` contro il vecchio e il nuovo file in un repo di prova: 117 ignorati prima, 118 dopo, l'unica differenza e' la sonda `tests/coverage.xml` (intenzionale). Nel repo del modulo: ignorati non tracciati, tracciati ma ignorati (60) e non tracciati visibili sono identici a prima; nel parent gli stessi 40 percorsi tracciati sono colpiti dalle regole di questo file (`docs/archive/` 30, `*.lock` 5, `Activity` 3, `tools` 1, `tests/activity_coverage.xml` 1). Nessun sorgente nuovo viene ignorato.

**Prova per i `.gitattributes`.** `git check-attr filter merge diff text` su svg, png, pdf, woff2, sqlite: `filter` non specificato, `merge`/`diff`/`text` unset (nel parent e in ciascun repo di modulo); `.php` e `CHANGELOG.md` mantengono `text=auto` e il driver di diff del repo padre. `bashscripts/tools/check-no-git-lfs.sh`: controlli 1-5 puliti. Il controllo 6 segnala solo il `.gitattributes` della root del monorepo (`probe.woff2`, `probe.sqlite` con `merge` non specificato): fuori dal perimetro, vedi Aperto.

**Documento allineato.** `Activity/docs/no-git-lfs.md` diceva che il `.gitattributes` e' copia di `bashscripts/templates/gitattributes.module` da rigenerare con `sync-gitattributes-modules.sh`: entrambi cancellati il 2026-10-23. La sezione e' ora «Il blocco canonico» con il blocco reale e la spiegazione di `!merge`; descritti i sei controlli reali di `check-no-git-lfs.sh`; front matter valido.

**Verifica dei tre documenti di Codex (sola lettura, un controllo dei lock alle 07:52).** Tutti e tre `FREE`, zero marcatori, front matter valido (`frontmatter-check` 0 invalidi).

- `Cms/docs/00-index.md`: 31 link relativi, 0 rotti, `related` tutto risolto. Elenca solo file esistenti.
- `Cms/docs/stories/docs-organization-cms.story.md`: storico e sezioni intatti (richiesta, analisi, modifiche, verifica, decisioni, coppie divergenti chiuse, aperto); nessuna riga di nessun lato e' andata persa tranne una, e li' la scelta e' sbagliata. Nel blocco «Rinomina con `md-filenames.py apply`» il lato A (nostro) diceva giusto «`coverage-pest-80.md` diventa `coverage-pest.md`»; il lato B (laraxot/dev) diceva «`coverage-pest.md` diventa `coverage-pest.md`», testo senza senso lasciato da una rinomina automatica che ha riscritto anche il nome di partenza. Il file di Codex (riga 30) ha il testo del lato B: va corretta con quello del lato A. Ha anche **un `related` rotto**: `../00-index.md` (il file e' `00-index.md`; il nome in maiuscolo non esiste su filesystem case-sensitive). Non ha una sezione AC esplicita in nessuno dei due lati.
- `AI/docs/index.md`: 194 link validi e **4 rotti**: il blocco iniziale «Contents» (lato B) punta a `gsd-workflow-guide.md` e `ollama-token-optimization.md`, che non esistono nel modulo (`ollama-token-optimization.md` esiste solo in `Notify/docs/ai-agents/`; il file reale e' `gsd-workflow.md`); piu' `./module-root-hygiene.md` (riga 152) e `./index.md` (riga 255). Inoltre le righe 131 e 138 annotano come «riferimento non presente nel repository» `phpstan-fixes-history.md` e `redundancy-audit.md`, che invece esistono in `AI/docs/`.

**Studio dell'organizzazione di `Cms/docs` e `AI/docs` (nessuno spostamento).**

- Cms: 989 file, 542 nella radice; AI: 286 file, 115 nella radice. `md-filenames.py check` non segnala nulla in Cms, AI, Activity (i 14 nomi doppi sono tutti in User, Xot, Media).
- Gemelli per trattino/underscore o maiuscole nella stessa cartella: Cms 106 gruppi, AI 36. In AI 35 su 36 sono gia' gestiti (gemello `superseded` o `stub`). Restano da decidere **15 gruppi in Cms** e **1 in AI**, tutti `draft` contro `draft`: Cms (radice) `business-logic-report`, `cleanup-log`, `content-blocks-system`, `filament-4x-compatibility`, `filament-5x-compatibility`, `filament-forms`, `folio-routing-system`, `git-conflicts-resolution-impact`, `product-strategy`, `roadmap-renamed`, `testing-registration-widget`, `volt-folio-esempio`, `volt-web-application`, `web-design-rules`, piu' `errors/pub-theme-view-not-found`; AI `product-strategy.md` contro `product_strategy.md`. Quelli con dimensioni quasi uguali sono copie; quelli con dimensioni diverse (`folio-routing-system` 6680 B contro 17196 B, AI `product-strategy` 1713 B contro 2829 B) hanno contenuti diversi e non si fondono (precedente: le coppie chiuse per concetto nella story Cms, `prd-corporate.md`, `product-strategy-corporate.md`). Il `product_strategy.md` di AI e' un testo con TAM/SAM/SOM e proiezioni finanziarie senza fonte: va deciso dall'utente.
- Perche' non spostare: la radice di `Cms/docs` non si sposta senza migration map (regola DOC-006, ripetuta in `00-index.md`), e qualunque spostamento rompe i link degli indici in lavorazione di Codex. Nessun file e' stato mosso o cancellato.

**Aperto, per decisione del coordinatore o dell'utente.**

- Correggere i 5 link rotti sopra nei due documenti di Codex (Cms story `related`, AI index quattro link piu' due annotazioni sbagliate).
- `.gitattributes` della root del monorepo: mancano `*.woff2` e `*.sqlite` (controllo 6 di `check-no-git-lfs.sh` esce 1).
- `Activity/Activity/` (cartella tracciata nella root del modulo, con `bashscripts/`, `.agents/`, ...) e `Activity/tools/convert-pest-to-assert.php`, tracciato ma colpito dalla regola `tools`: viola l'igiene di root, da pulire in una story dedicata.
- Pattern senza `/` iniziale (`tools`, `scripts`, `workbench`, `bashscripts`, `laravel`, `public_html`) ignorano a qualunque profondita'; oggi non coprono sorgenti (verificato sul modulo), ma `resources/js/tools/` verrebbe ignorata. Ancorarli con `/` e' una scelta che cambia il comportamento: non fatta.
- Non verificato: Pest non eseguibile (`.env.testing` senza `DB_USERNAME`); nessun codice PHP toccato, nessun commit.

### Agente E1 (Claude): nomi doppi in `User/docs/archive` e `User/docs/bug-fixes`, 2026-11-06

Perimetro: le sei violazioni di `md-filenames.py check` in `User/docs` (quattro serie), piu' lo studio di `archive/` e `bug-fixes/` per l'indice del modulo. Metodo: letti tutti i file di ogni serie e i loro fratelli, ricostruito lo scopo, riscritto un documento unico col nome senza numeri o date, front matter valido (data utile in `created`/`updated`, nessun `issues:`/`discussions:` verso l'altro repository `provtv/base_ptv_fila5`, nessun `related` verso file inesistenti), originali ritirati come `.md.old` nella stessa cartella (convenzione di `md-filenames.py apply`), lock per file presi e rilasciati. Nessun commit.

**`archive/quality-status.md`** (nuovo; ritirati `quality-status-11.md` e `quality-status.md`)
- Scopo: istantanea PHPStan del modulo di autenticazione a novembre 2025 (13 errori scesi a circa 5: `ChangeTypeCommand`, `EditUserWidget`).
- Da `-11`: tutto il corpo. Da `-2025-11`: nulla in piu' del corpo (identico riga per riga, verificato con `diff`); il suo front matter aveva `related` verso file mai esistiti (`00-index-1.md`, `actions-path-convention.md`, ...) e un issue di un altro repository, tolti. La data reale (15 novembre 2025, dal piede del documento) va in `created`.
- Migliorato: sezione "Stato verificato oggi" (`EditUserWidget` usa ancora `Assert::classExists`/`subclassOf` e `array_fill_keys` annotato; `ChangeTypeCommand` conserva `method_exists(..., 'getLabel')` a riga 66; User a zero errori nel run intero del 2026-11-06); i controlli segnati come eseguiti senza prova sono ora un elenco di controlli, non una prova; le metriche senza misura (+40%) dichiarate stime.
- Verifica: `frontmatter-check` 0 invalidi; tutti i link relativi risolti.

**`archive/historical/phpstan-fixes.md`** (riscritto; ritirati `phpstan-fixes-2.md` e `phpstan-fixes-3.md`)
- Scopo: registro dei quattro errori PHPStan di gennaio 2025 e del loro esito. Il nome pulito era occupato da un alias ("identico al canonico", `canonical: archive/phpstan-fixes.md`) che puntava a un altro documento, la sessione di ottobre 2025: l'alias era falso per questo testo.
- Da `-2`: il corpo. Da `-3`: stesso corpo, front matter con `related` morti, tolto. Dall'alias: il rinvio alla sessione di ottobre, ora una voce di "Altre cronache PHPStan".
- Migliorato: tabella con la colonna "Oggi" verificata sul codice (`BaseListUsers` non dichiara piu' `getTableActions()`; `PasswordResetConfirmWidget` estende `XotBaseSchemaWidget` e non ha piu' `$view`; `is_string` ancora in `RegisterWidget` e `ResetPasswordWidget`; il callback di `UserTypeRegistrationsChartWidget` accetta `mixed` e restringe con `instanceof TrendValue`); la raccomandazione `@phpstan-ignore-next-line` e' dichiarata **superata** dalla regola `docs/wiki/rules/phpstan-l10-compliance.md`; elencate le copie dello stesso testo (`phpstan-fixes-2025.md`, `phpstan-fixes-conflict.md`, `phpstan-fixes-conflict-2e.md`, `../phpstan_fixes_2025.md`).
- Verifica: `frontmatter-check` 0; link risolti.

**`archive/historical/actions-structure.md`** (riscritto; ritirato `actions-structure-1.md`)
- Scopo: dove stanno le Actions (`app/Actions/`), namespace senza `App`, come si scrive un'Action Spatie.
- Da `-1`: la struttura del testo e le regole. Dalla `actions-structure.md` precedente: lo stesso corpo, ma scritto due volte di seguito (artefatto di concatenazione), con due segnaposto diversi per il nome del progetto (`<main module>`, `<nome progetto>`) e una prima frase senza soggetto.
- Migliorato: esempio corretto `Auth/LoginAction.php` (non esiste) sostituito con `Auth/ResendEmailVerificationAction.php`, codice dell'Action preso dal file reale; tipizzazione sul contratto (`UserContract`, `MustVerifyEmail`) invece del modello concreto; regola no-services e no-proxy-delle-relazioni; `composer.json` con il mapping vero; link al `best-practices/queueable-actions.md` ora risolvibile (prima puntava a una cartella inesistente). Status `active` perche' verificato su `composer.json`, sulla cartella `app/Actions/` e su `DeleteAccountWidget`.
- Non toccata: la copia in radice `docs/actions-structure.md`, che ha lo stesso difetto (corpo doppio, segnaposto).

**`bug-fixes/legacy/parse-error-orphan-methods-2025-01-27.md`** (ritirata; riscritto `legacy/parse-error-orphan-methods.md`; **fuori lista:** riscritto `bug-fixes/parse-error-orphan-methods.md`)
- Scopo: il ParseError di `RegisterWidget` (metodo rimasto dopo la `}` della classe) comparso il 2025-01-27 durante la risoluzione di conflitti git, risolto il 2025-06-24. La data nel nome era il giorno del bug.
- I cinque file di `legacy/` non contenevano informazione: due rinvii a un `canonical` inesistente (`.gitkeep-Modules`), un modello "[Da completare]", un front matter vuoto, un `.md.old` vuoto. Il contenuto vero era in `bug-fixes/` in tre copie (`parse-error-orphan-methods.md` con in fondo un secondo blocco `module: theme`, `-.md` pulita, `parse-orphan-methods.md` con un link a `project_docs`). Per questo ho riscritto anche il documento di `bug-fixes/` (lock preso e rilasciato).
- Migliorato: un solo documento con causa, sintomi, fix, prevenzione e la sezione "Stato verificato oggi" (`RegisterWidget` 133 righe, `php -l` pulito, `}` ultima riga, `getUserTypeOptions()` non esiste piu'); aggiunto il legame con le fusioni di rami e il rinvio a `docs/wiki/how-to/git-merge-marker-sweep.md` ("senza marcatori" non vuol dire "valido": `php -l` sempre); link morti (`../git-conflicts-resolution-.md.md`, `bug-fixing-guidelines.md`) sostituiti con documenti reali; il registro `legacy/` dice che cosa era ciascuna variante.
- Restano, da ritirare quando si decide: gli stub `parse-error-orphan-methods-*` e `parse-orphan-methods.md` in `bug-fixes/`, e `-.md`/`-archive.md` in `legacy/`.

**Indice del modulo.** `User/docs/00-index.md`: nuova sezione "Cronache storiche riscritte in un documento unico" con i cinque documenti e il loro stato; "Debito noto" aggiornato (i 33 nomi con suffisso o data sono chiusi: `check` non ne segnala piu' in User; restano le copie con nomi diversi e `actions-structure.md` in radice); `updated`, `qmd` e `related` allineati. `User/docs/README.md` non toccato (rimanda gia' a `00-index.md`).

**Misure.** `md-filenames.py check`: nessuna riga in `User/docs` (prima 6). `md-filenames.py links`: 38572 prima, 38563 dopo (non peggiorato; il delta include il lavoro degli altri agenti). `frontmatter-check` su `bug-fixes/` e sui cinque file: 0 invalidi. Link relativi dei cinque documenti e del nuovo blocco dell'indice: tutti risolti. Lock presi e rilasciati: 13, nessuno residuo. Nessun codice PHP toccato, Pest non coinvolto.

**Aperto, per decisione dell'utente o del coordinatore.**
- Ritirare le copie con nomi diversi elencate sopra (`phpstan-fixes-2025.md`, `phpstan-fixes-conflict*.md`, `../phpstan_fixes_2025.md`, stub `parse-error-orphan-methods-*`) e allineare `docs/actions-structure.md` in radice (propongo: ritiro o `superseded_by` verso i documenti nuovi).
- `User/docs/quality-status.md` (radice) ha lo stesso corpo piu' un front matter `module: theme` incollato in fondo, con rinvio a `Themes/docs/shared-components/` inesistente: non toccato.
- I `issues:`/`discussions:` verso `provtv/base_ptv_fila5` compaiono in centinaia di documenti del modulo; non sono di questo repository (`festionali/base_restaurant_fila5`).
- `fixrefs`: nessun link `.md` ai sei nomi ritirati nel repo (cercati con `rg` su `laravel`, `docs`, `bashscripts`; l'unico accostamento, `UI/docs-archive/index.md`, riguarda file di un altro modulo); restano solo menzioni in testo libero in `dcp-201` e in log JSON di rinomina.


---

## Fonte: `docs/stories/harness-adr-e-contratti-in-ogni-pacchetto.story.md`

---
title: "Harness: ADR e contratti verificabili in ogni modulo e tema"
type: story
module: Xot
status: review
created: 2026-11-24
updated: 2026-11-24
tags: [harness, adr, contracts, guard, bmad, second-brain, ecc]
qmd: "story harness adr contracts ogni modulo tema guard lessons invarianti group pest laravelday workshop"
related:
  - ../adr/agent-harness.md
  - ../concepts/agent-harness-guide.md
  - ../rules/action-behavioral-contract.md
---

# Story — harness: ADR e contratti verificabili in ogni pacchetto

Come agente (o persona) che lavora su un modulo o tema, voglio trovare nel pacchetto il **perché** delle sue forme di codice
(`docs/adr/`) e **cosa promettono** le sue Action (`docs/contracts/`), con test che falliscono se queste guide sono vuote,
copiate o scollegate dal codice, così da non copiare i difetti del codice vicino.
Riferimento: workshop laravelday-harness (R. Gallea) + OpenAI / Böckeler / Anthropic sull'harness engineering
(sintesi in [agent-harness-guide](domain-01.md)).

## GitHub (tracciamento)

- Issue: DA CREARE (`gh` non autenticato in sessione) —
  `gh issue create --repo <repo del progetto ospite, da git remote -v> --title "Harness: ADR e contratti verificabili in ogni modulo e tema" --body-file laravel/Modules/Xot/docs/stories/harness-adr-e-contratti-in-ogni-pacchetto.story.md`

## Acceptance criteria

- [x] Canon aggiornato: ADR con `## Verifica`; contratti con invarianti in tabella a ID `<PREFISSO>-INV-<N>` + group Pest;
      docblock `@contract` ([regola](domain-04.md)).
- [x] Sensori: `PackagesHaveContractsAndAdrTest` (frontmatter, 5 sezioni, nessun numero/data nel nome, README indicizza
      ogni file) e `ActionContractsAreCompleteTest` (`@contract`, formato ID, ID unici, group dichiarato esistente nei test).
- [x] ADR Xot riparati: rimosso `0000-template.md`, `0001-actions-over-services.md` (testo del workshop, classi inesistenti)
      riscritto come `actions-over-services.md` con fatti del progetto, `agent-harness.md` riscritto al formato e allo stato reale.
- [x] Guard `.harness/bin/guard` creato (l'hook condiviso lo cercava già); `GuardTest` reso source-level (L-005) ed esteso.
- [x] `.harness/memory/lessons.md`: L-001…L-007, ogni lezione con pezzo e condizione di rimozione.
- [x] AGENTS.md e `00-TRIGGER_MAP.md` rimandano al canon e ai comandi di verifica.
- [x] Ogni modulo e tema (26) ha README di `adr/` e `contracts/` specifici, ADR reali con Verifica, contratti per le Action
      con effetti collaterali più importanti (lavoro in 6 lane parallele, vedi sotto).
- [x] Sensori verdi sull'intero checkout: `composer harness:check` → 42 passed (63 assertions).

## Lane (claim)

| Lane | Pacchetti | Stato |
|---|---|---|
| 1 | AI, Notify, Gdpr | fatto: 8 ADR, 9 contratti (group reali su Gdpr/AI/Notify Mailjet), 4 test nuovi |
| 2 | Geo, Seo, Lang, Activity | fatto: 11 ADR, 15 contratti (group reali: OSM, Nominatim, IndexNow, log viewer); `wiki/decisions` di Geo convertite in ADR |
| 3 | User, Tenant, Employee, TechPlanner | fatto: 13 ADR, 16 contratti; 3 test nuovi, `CheckAppointmentConflictActionTest` riparato |
| 4 | Media, Blog, Cms, Comment | fatto: 13 ADR (3 di Comment portati al formato), 13 contratti |
| 5 | Job, UI, Rating, Xot `docs/contracts` | fatto: 8 ADR, 14 contratti; fixture Rating riallineata (suite ripartita) |
| 6 | Themes Sixteen, Two, TwentyOne, Zero, Meetup, Barthelemy | fatto: 12 ADR, 4 contratti (Sixteen), 4 test source-level nuovi; Barthelemy stub |
| coordinatore | canon, test, Xot `docs/adr`, guard, lessons, AGENTS.md, story | fatto |

## Fuori scope / note

- Il `.git` annidato di Xot diverge dal working tree del repo radice (711 file): pre-esistente, non toccato.
- Il bootstrap Laravel fallisce (`Modules/Comment/packages/spatie/laravel-comments` mancante nell'autoload): pre-esistente;
  i sensori dell'harness sono source-level apposta.
- Non adottati dal workshop: stop hook con receipt e Task Contract `T-NNN` (la story BMAD fa da Task Contract) — motivi nell'ADR.

## Evidenza

- `vendor/bin/pest Modules/Xot/tests/Unit/Harness/GuardTest.php` → 33 passed (86 assertions), exit 0.
- `phpstan analyse` su GuardTest, PackagesHaveContractsAndAdrTest, ActionContractsAreCompleteTest → 0 errori.
- `AgentInstructionLinksResolveTest`, `InstructionReferencesExistTest` → 2 passed dopo le modifiche ad AGENTS.md e trigger map.
- Guard live: l'ADR lo dava per attivo ma `.claude/` qui è una cartella (gitignored), non il symlink alla config condivisa,
  quindi l'hook non era registrato (`git switch --help` passava). Registrato in `.claude/settings.json`; ora
  `git switch --help` → bloccato `[harness:git.rewind]`, riga in `.harness/runs/trace.jsonl` con session id.
- Due falsi positivi visti dal vivo e corretti con un caso in GuardTest (35 passed): `git switch` nel corpo di un heredoc
  (testo, non comando) e `RefreshDatabase` nominato in un commento (ora conta solo `RefreshDatabase::class` o l'import).
- Nuovo sensore: i path `Modules/...php`/`Themes/...php` citati in `## Verifica` di un ADR devono esistere (al primo giro
  ha trovato `Modules/Comment/app/Contracts/CanComment.php`, inesistente: il file è in `app/Models/Contracts/`).

## Scoperte (debito reale emerso scrivendo i contratti)

| Dove | Problema | Stato |
|---|---|---|
| `Themes/Sixteen/app/Actions/SpidAuthAction.php`, `CieAuthAction.php` | `Log::info` con tutti gli attributi utente (codice fiscale compreso) | **corretto**: solo `attribute_names`; invarianti `SIXTEEN-SPID-INV-6`, `SIXTEEN-CIE-INV-4` con test (21 passed) |
| `Themes/Meetup/app/Providers/ThemeServiceProvider.php` | `POST /events/{slug}/book` senza gruppo `web` (niente sessione/CSRF), con un Controller | da decidere: aggiungere `web` può dare 419 al form esistente |
| `Modules/Xot` `SendMailByRecordAction` | PDF sempre in `my_doc.pdf` sul disco `cache`: due invii paralleli possono allegare il PDF di un altro | da decidere |
| `Modules/Job/app/Filament/Widgets/ScheduleStatusWidget.php` | esegue comandi Artisan senza `SuperAdminOnlyTrait` né autorizzazione ripetuta | da decidere (ADR `artisan-commands-from-ui-exact-match-allowlist`) |
| `Modules/Job` `ClearScheduleCacheAction` | chiavi `job::cache.*` inesistenti: `ScheduleClearCacheCommand` fallisce | da decidere |
| `Themes/TwentyOne` `ResolveFeaturedMarketsGridDataAction` | `$this__(` ×11 invece di `$this->tx(`: fallisce a ogni esecuzione; dipende da un modulo assente | da decidere |
| `Themes/Two` blocco `company/data` | iframe Nominatim contro l'ADR `map-blocks-static-image-and-link` | da decidere |
| `Themes/Two/docs/README.md`, `Themes/Zero/docs/README.md` | marker di merge non risolti | **corretto** (scelta in base ai file esistenti; Two senza nomi di progetto; Zero: 13 coppie di nomi che collidono per maiuscola, ora dichiarate come debito) |
| DB sqlite di test condiviso | mancano `users.state`, colonne di `consents`, tabella `inbound_emails`: test Gdpr/Notify rossi, invarianti senza group | da decidere (migrazioni non applicate al DB di test) |
| `Modules/AI` `ConfirmAiActionProposalAction` | non controlla lo stato: una proposta già eseguita si riesegue | da decidere |
| `Modules/AI` fallback OpenAI | ignora `free_models_only` (può costare) | da decidere |
| `Modules/Gdpr` `DeleteAccountAction` | transazione sulla connessione `user`, ma consensi/activity stanno su altre connessioni (atomicità solo apparente) | da decidere |
| `Modules/Notify` inbound webhook | `message_id` nullo → sovrascrive sempre la stessa riga | da decidere |
| `Modules/Notify` `SendNotificationAction` | annulla le chiavi UUID; 2 test rossi | da decidere |
| `Modules/Cms/app/View/Components/Head.php`, `BuildHeadSchemaAction.php` + test, `Modules/Seo/.../BuildSitemapAction.php`, 5 modelli Blog, `Rating` | **marcatori di conflitto committati** (codice che non compila: `<head>` pubblico e sitemap) | **corretto** unendo le parti complementari; Cms Head 9 passed, PHPStan 0; sensore `NoConflictMarkersInCodeTest` + lezione L-007 |
| `Themes/Sixteen/{layouts,components}/*.blade.php` | 3 copie morte con conflitti (le viste si caricano da `resources/views`) | **rimosse** |
| `Modules/Employee` `AbsenceRequestsTable` | `(int) Auth::id()` tronca gli UUID: `decided_by_user_id` sbagliato | da decidere |
| `Modules/Employee` Approve/Reject | nessun controllo che la richiesta sia ancora in attesa | da decidere |
| `laravel/app/Providers/FolioServiceProvider.php` | esiste, contro l'ADR Cms `folio-volt-sole-owner` (test rosso) | da decidere |
| `composer.lock` | elenca ancora `spatiex/laravel-comments` (pacchetto rimosso): la cache dei pacchetti rigenerata rompe il boot | da decidere: rigenerare il lock |
| `Modules/Activity` `LogModel{Created,Updated,Deleted}Action` | **password, remember_token e segreti 2FA scritti nel log attività**; `RedactModelAttributesAction` esisteva ma nessuno la chiamava | **corretto**: redazione nelle tre Action; invariante `ACTIVITY-MODEL-LOG-INV-1`, test 3 passed, prova di sensibilità (senza fix: 1 failed) |
| `Modules/Geo/vite.config.js` | marcatori di conflitto (build rotta) | **corretto**: import con `refreshPaths`, `node_modules` del modulo (le dipendenze sono nel suo package.json), `buildDirectory: assets/geo`; build non eseguita (node_modules assenti); sensore esteso ai `vite.config.*` |
| `Modules/Geo` `GetAddressDataFromFullAddressAction` | costruisce una notifica e non chiama `send()`; `FilterCoordinatesInRadius.php` con condizione invertita ancora presente | da decidere |
| config activitylog vs modulo Activity | scrittura su connessione di default Spatie, lettura su `activity`: su DB separati divergono | da decidere |
| docs di Geo, Lang, Activity; `Modules/Geo/public/assets` | marcatori di conflitto residui in docs e asset compilati | da sistemare (fuori dal codice sorgente) |

## Evidenza finale

- `cd laravel && composer harness:check` → **42 passed** (Docs ADR/contratti + Harness guard + conflict markers), exit 0.
- Inventario: **69 ADR, 71 contratti** in 26 pacchetti (prima ~15 ADR, 6 contratti); **160 invarianti** con group Pest
  esistente (il sensore verifica che il group ci sia), **93** dichiarate `—` (debito visibile).
- PHPStan sui 147 PHP toccati: 0 errori nuovi (restano solo errori pre-esistenti in `SpidAuthAction`/`CieAuthAction`).
- Test nuovi o con group: Sixteen 21 passed, Activity redazione 3 passed (+ prova di sensibilità), Cms Head 9 passed,
  Rating 173 passed (prima crashava), Gdpr/AI/Notify/Job/UI/Geo/Lang/TechPlanner group verdi lanciati singolarmente.
- Ambiente (pre-esistente, non risolto qui): `composer.lock` disallineato (`cknow/laravel-money`, `laravel/mcp`, … mancanti;
  `spatiex/laravel-comments` ancora elencato), DB sqlite di test con schema vecchio, `core.symlinks=false`.
- Commit: il lavoro è entrato nel commit di sync `cd558c016a` (14:01, già su `laraxot/dev`), insieme a lavoro di altre
  sessioni (pulizia di archivi docs, −446k righe, non di questa story).

## Condotta dell'agente: linee guida Karpathy adattate (decisione, 2026-12-10)

Una sola fonte: il canon `bashscripts/ai/wiki/rules/karpathy-guidelines.md` (4 principi, cosa cambia qui, chi li fa già rispettare).
La story MADR dell'adozione sta nel modulo AI, perché Xot è al tetto dei 100 `.md`: qui non si duplica nulla.

Lato `AGENTS.md`, misurato con `wc -l`: il testo upstream incollato tale e quale (65 righe in inglese, sempre caricate) è stato
sostituito da 4 righe in italiano che portano le correzioni da avere sempre in mente: default reversibile al posto di «chiedi e
fermati», pulizie come blocchi dichiarati con la propria story, architettura imposta diversa da astrazione speculativa, Pint solo sui
file propri (la regola Boost `--dirty` riformatta i file degli altri agenti). Il file passa da 96 a 41 righe. Nessun test Pest legge
`AGENTS.md`: la verifica è documentale.

**Debito visto passando, non risolto.** La regola Harness di `AGENTS.md` cita `Modules/Xot/docs/concepts/agent-harness-guide.md`,
cancellata nel commit `fd2cb95736`: link morto anche in `docs/README.md` e `docs/rules/action-behavioral-contract.md` di Xot. Il
ripristino da git aggiungerebbe un `.md` a Xot, sopra il tetto (`DocsCeilingTest` rosso): decide l'utente. In coda ad `AGENTS.md`
resta `@laravel/CLAUDE.md`, che carica sempre le linee guida Boost: costo da valutare a parte.


---

## Fonte: `docs/stories/issue-167-health-history-and-uptime-evidence.story.md`

---
updated: 2026-12-15
title: "Issue #167 — Storico health e prova di disponibilità 99,5%"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/167
status: external-blocked
date: 2026-12-11
owner: Xot
type: story
bmad_phase: story
contract_ref: "REQ-29 — docs/contracts/001-requisiti-gara.md"
---

# Issue #167 — Storico health e prova di disponibilità 99,5%

## Contesto

REQ-29: disponibilità ≥ 99,5% annua escluse le manutenzioni programmate comunicate (43,8 ore
di fermo tollerate/anno). Stato verificato nel codice:

- I check si registrano all'avvio (`XotServiceProvider` + `GetHealthChecksAction`), non più
  solo dal pulsante del pannello.
- Scheduling presente in `laravel/routes/console.php`: `health:check` ogni 5 minuti,
  `ScheduleCheckHeartbeatCommand` ogni minuto, battito coda
  (`DispatchQueueCheckJobsCommand`) ogni minuto e `model:prune` giornaliero sulla storia.
- I controlli Redis/Horizon/Flare si registrano solo se l'applicazione li usa
  (`GetHealthChecksAction`): incondizionati tenevano `/health` a 503 per sempre.
- Endpoint per monitor esterno: `GET /health` (`SimpleHealthCheckController`, esito dei check
  salvati) accanto a `/up` (solo boot).
- Storico: `config/health.php` conserva 400 giorni di default
  (`keep_history_for_days => (int) env('HEALTH_HISTORY_DAYS', 400)`, riga 22 verificata),
  quindi oltre i 13 mesi richiesti. Test esistente `HealthChecksScheduleTest` congela il
  minimo di 395 giorni (story precedente 2026-12-10).
- Resta vero: `HEALTH_ALERT_EMAIL` default `ops@example.com` (`config/health.php:70`) e
  nessun monitor di uptime esterno configurato (la parola `uptime` non compare nei config).

## Decisione

La parte infrastrutturale non si implementa dal repo: si ottiene per iscritto.

1. **Monitor esterno**: osservatore fuori dal server su endpoint che tocchi il DB, con
   storico ≥ 13 mesi e report mensile. Da configurare sul deployment, non nel codice.
2. **SLA hosting**: chiedere per iscritto disponibilità garantita annua, finestre di
   manutenzione escluse, penali, metodo di misura del fornitore; allegare all'offerta.
3. **Metodo di calcolo**: definire sorgente, finestre escluse e arrotondamenti accanto al
   dato dichiarato (un numero senza metodo non si difende in verifica).
4. **Alert reali**: indirizzo operativo in `HEALTH_ALERT_EMAIL` in produzione e
   `HEALTH_HISTORY_DAYS` esplicito per ambiente.

Deliverable in repo: runbook con il metodo di calcolo e il template di richiesta formale al
fornitore (`Modules/Xot/docs/issue-167-uptime-runbook-and-provider-request.md`).

## Implementazione

Nessun codice applicativo in questa wave: registrazione check, scheduling, endpoint e
storico 400 giorni sono già nel codice verificato. Il `keep_history_for_days` (già ≥ 13 mesi)
e i default alert restano in `config/health.php` (file d'app, fuori dai file vietati ma non
toccato: il valore reale di `HEALTH_ALERT_EMAIL` è una decisione operativa). Deliverable:
runbook + template di richiesta formale in questo modulo.

## Verifica

Passi per l'integrazione centrale / sblocco:

1. Configurare il monitor esterno su `/health`, storico ≥ 13 mesi, report mensile; allegare
   la prima evidenza (finestra di misura con metodo dichiarato).
2. Inviare la richiesta formale al fornitore (template nel runbook), allegare risposta/SLA
   all'offerta; fissare `HEALTH_ALERT_EMAIL` reale in produzione.
3. Rilanciare `HealthChecksScheduleTest` con via libera e confermare che il calcolo
   disponibile coincide col metodo scritto nel runbook. Condition of completion: monitor
   esterno attivo + SLA scritto del fornitore + metodo di calcolo pubblicato.


---

## Fonte: `docs/stories/issue-73-backup-24-mesi.story.md`

---
title: "Issue #73 — Backup giornaliero con conservazione di 24 mesi (REQ-31/32)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/73
status: external-blocked
date: 2026-12-11
owner_module: Xot
classification: external-blocked
---

## Contesto

REQ-31/32: RPO <= 24h, backup almeno giornaliero con conservazione minima 24 mesi.
Codice gia' presente (spatie/laravel-backup, retention 730d/104w/24m, scheduling 01/02/03
con onOneServer). Residuo in reconciliation: external-blocked — storage UE, scheduler reale,
alert, cifratura e restore non dimostrati.

## Decisione

Nessuna nuova dipendenza ne' ricalibratura della retention (gia' conforme). Si chiude il
buco residuo in codice nel comando legacy `database:backup`, che ignorava l'esito di
mysqldump: ora exit != 0 o file vuoto/assente => `self::FAILURE` con messaggio, exit 0 =>
`self::SUCCESS`. Il resto e' hosting: runbook con le cinque azioni esterne ed evidenze
richieste.

## Implementazione

- `Modules/Xot/app/Console/Commands/DatabaseBackUpCommand.php` (modificato): handle(): int,
  controllo exit code + file non vuoto (con clearstatcache), messaggi error/info.
- `Modules/Xot/tests/Feature/Console/Issue73DatabaseBackupExitCodeTest.php` (nuovo, non
  eseguito): host mysql irraggiungibile => exit code 1.
- `Modules/Xot/docs/backup/runbook-73-backup-giornaliero.md` (nuovo): stato verificato +
  azioni hosting con evidenze.

## Verifica (integrazione centrale)

1. `php -l` sul comando e sul test (gia' fatto in sessione swarm).
2. `vendor/bin/pest --test-directory=Modules/Xot/tests Modules/Xot/tests/Feature/Console/Issue73DatabaseBackupExitCodeTest.php` (richiede mysqldump).
3. Hosting: impostare `BACKUP_DISK_DRIVER=s3` + bucket UE, `BACKUP_ALERT_EMAIL`, primo
   `backup:run` di produzione con output salvato come evidenza.


---

## Fonte: `docs/stories/issue-75-staging-check-fail-closed.story.md`

---
title: "Issue #75 — xot:staging:check fail-closed su placeholder e connessioni non verificabili (REQ-37/38)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/75
status: implemented-local
date: 2026-12-16
owner: Xot
---

# Story — Staging separato: il check non dichiara isolato cio' che non ha verificato

## BMAD

- **Analyst**: parte repo gia' presente (`.env.staging.example` solo placeholder,
  `config/staging.php`, `xot:staging:check`, checklist promozione). Buchi avversari
  chiudibili da codice: copiare l'esempio senza compilarlo usciva 0 (placeholder in
  elenco produzione/host non riconosciuti, database col suffisso giusto); config senza
  connessioni verificabili usciva 0; host di produzione con porta/punto finale non
  riconosciuto; host read/write in lista ridotti a null dal comando; suffisso vuoto
  lasciava passare ogni database.
- **PM**: nessun ambiente reale toccato, nessun host/DB provisionato, nessuna credenziale
  creata o ruotata. Confine con #172 (dati test/PII nei DB *_test): qui solo il guard di
  configurazione staging; i gap di #172 restano loro (es. in worktree fresco
  `TestDatabaseGuardTest` muore in boot per `database/test_data.sqlite` assente).
- **Architect (fail-closed)**: `GetStagingViolationsByEnvironmentAction` resta pura;
  placeholder `__...__`, APP_KEY assente/placeholder, suffisso vuoto e zero connessioni
  verificabili sono violazioni. Il comando appiattisce host stringa/lista/read/write e
  passa APP_KEY. La configurazione non puo' provare GRANT, separazione fisica o assenza
  di dati reali: dichiarato nel docblock, non simulato.
- **Dev**: nessuna modifica a `.env.staging.example`/`config/staging.php` (gia' allineati),
  nessuna nuova dipendenza.
- **QA avversaria**: test rossi prima (placeholder, nessuna connessione, host con
  porta/punto, host in lista, suffisso vuoto) poi verdi; staging corretto resta a zero
  violazioni, sqlite/memoria saltati ma con almeno una connessione verificabile.

## Residui non chiudibili da codice

Decisione/costo hosting staging, provisioning host/DB/account con GRANT separati,
rotazione credenziali gia' esposte, verifica DB *_test sulle altre macchine (#172),
CI verde (#62), una promozione collaudata end-to-end. Issue non chiudibile al 100%
senza staging reale dimostrato.


---

## Fonte: `docs/stories/issue-76-security-hardening.story.md`

---
document_type: story
updated: 2026-12-16
title: "Issue #76 — Security hardening e tracciabilità degli accessi"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/76"
status: "in-progress"
owner: "Xot/User/Activity"
---

# Story — Security hardening e tracciabilità degli accessi

## User story

Come gestore della piattaforma, voglio che accessi, cookie, header e limiti di richiesta
siano protetti e verificabili, così da rispettare REQ-27 e REQ-33 senza rompere Filament,
Livewire o i client API.

## Acceptance criteria

1. Gli header di sicurezza sono presenti su web, API e pagine dei pannelli Filament.
2. Le API non ricevono il controllo CSRF destinato alle pagine web.
3. I log di autenticazione sono leggibili dal solo gestore competente e non modificabili.
4. La policy password effettiva è forte e il login/recupero password hanno rate limit.
5. Il prune dei log è schedulato senza doppia esecuzione e senza prompt interattivo.
6. La configurazione di produzione documenta cookie Secure, HttpOnly, SameSite e durata.
7. Restano tracciate separatamente le evidenze che richiedono staging/hosting o aggiornamento
   delle dipendenze; nessuna di queste viene dichiarata completata senza prova.

## Evidence map

| AC | Evidenza |
|---|---|
| 1–2 | `bootstrap/app.php`, `SecurityHeadersMiddleware`; pannelli modulo in `XotBasePanelProvider`; panel `admin` in `XotBaseMainPanelProvider` (2026-12-15); test `Xot/tests/Unit/Http/SecurityHeadersTest.php` e `Xot/tests/Unit/Providers/MainPanelSecurityHeadersTest.php` |
| 3 | `User/AuthenticationLogPolicy`, `ScopeAuthenticationLogsToViewerAction`, test Quaeris dedicato |
| 4 | `User/PasswordData`, rate limit Filament e `LoginWidget` |
| 5 | `routes/console.php` con `onOneServer()` e `withoutOverlapping()` |
| 6 | `config/session.php` e variabili documentate in `.env.example` |
| 7 | Issue #76: staging/browser, hosting e audit dipendenze ancora aperti |

## Non-scope

Non si forza `SESSION_SECURE_COOKIE=true` nell'esempio HTTP locale e non si aggiornano
`composer.lock` o pacchetti npm senza una revisione separata degli advisory e una run CI.

## Verification

Audit locale eseguito il 2026-12-11 sul worktree condiviso:

- `php -l` è passato su middleware, bootstrap, provider Filament, `PasswordData`, policy,
  action di isolamento e scheduler.
- La verifica statica conferma la separazione header/CSRF: `SecurityMiddleware` è sul gruppo
  `web`, `SecurityHeadersMiddleware` su `api` e sui pannelli Filament.
- `vendor/bin/pest Modules/Xot/tests/Unit/Http/SecurityHeadersTest.php` non parte: il bootstrap
  Pest si interrompe perché `laravel/tests/` non esiste; non è quindi evidenza di test verdi.
- `composer audit --locked` non ha rilevato vulnerabilità, ma termina con exit 1 per il pacchetto
  abbandonato `symplify/rule-doc-generator-contracts`; la decisione di sostituzione/upgrade va
  trattata separatamente.
- `npm audit --omit=dev` non è eseguibile nel root Laravel perché manca un lockfile npm; non si
  inventa un risultato aggregato per i package dei moduli.

Restano gate operativi o decisionali:

- prova browser su staging/sito reale degli header, CSP, Filament e Livewire;
- conferma hosting HTTPS e valori effettivi di `SESSION_SECURE_COOKIE` e della durata sessione;
- scelta e gestione del pacchetto Composer abbandonato;
- lockfile/scope npm da definire prima di rendere ripetibile un audit npm.

Nessun gate esterno viene dichiarato completato senza la relativa evidenza. Nessuna issue viene
chiusa da questa story.

## Aggiornamento 2026-12-11 — batch B2

### Contesto

L'audit dipendenze è stato rieseguito il 2026-12-11 (`composer audit --locked` da
`laravel/`): **nessun advisory aperto**; resta 1 pacchetto abbandonato dev
(`symplify/rule-doc-generator-contracts`, nessun replacement suggerito). I 25 advisory del
2026-12-01 sono rientrati con l'aggiornamento del lockfile (filament v5.12.5,
livewire v4.4.12, laravel v13.46.0 da `composer.lock`).

### Decisione

L'AC 6 (cookie di sessione documentati) è coperta dal runbook operativo
[`../../../User/docs/security-hardening-runbook.md`](../../../User/docs/security-hardening-runbook.md):
valori attesi in produzione (`SESSION_SECURE_COOKIE=true`, `SESSION_ENCRYPT=true` solo su
HTTPS), comandi di verifica degli header su sito/API/pannelli e checklist staging.
Nessun valore è stato imposto nel repo: `.env.example` resta per lo sviluppo HTTP locale.

### Implementazione

- Runbook nuovo in `Modules/User/docs/security-hardening-runbook.md` (ambiente,
  verifica header, audit composer ripetibile, punti aperti npm/abbandonato).
- Nessun codice modificato: header, throttle, password e audit sono già implementati e
  coperti dai test esistenti (`Xot/tests/Unit/Http/SecurityHeadersTest.php`,
  `Modules/Quaeris/tests/Feature/Gara/AuthenticationLogVisibilityPerCustomerTest.php`).

### Verifica (integrazione centrale)

1. Su staging/produzione: eseguire la checklist del runbook (header con `curl`,
   giro browser completo Filament/Livewire, cookie di sessione effettivi su HTTPS).
2. Decidere la sorte del pacchetto abbandonato (rimozione/upgrade del tooling dev).
3. Definire lo scope npm (lockfile) prima di dichiarare un audit npm ripetibile.
4. Aggiornare la retention dei log di accesso solo con accordo Viveracqua (#165): oggi 365
   giorni di difetto, cancellazione automatica non reversibile.

## Aggiornamento 2026-12-15 — panel admin

### Contesto

I pannelli dei moduli mandano gli header di sicurezza perché
[`XotBasePanelProvider`](../../app/Providers/Filament/XotBasePanelProvider.php)
registra `SecurityHeadersMiddleware` dopo i middleware di Filament e prima di
`authMiddleware`. Il pannello `admin` non estende quel provider: lo costruisce
[`XotBaseMainPanelProvider`](../../app/Providers/Filament/XotBaseMainPanelProvider.php),
e il suo stack si fermava a `DispatchServingFilamentEvent`. Le pagine di `/admin`
restavano senza CSP, HSTS e X-Frame-Options (REQ-33, issue #76). L'audit del
2026-12-11 diceva «pannelli Filament» e copriva solo i pannelli modulo.

### Decisione

Stessa classe e stesso punto dello stack dei pannelli modulo. La policy degli header
non cambia. Restano fuori `SESSION_SECURE_COOKIE`, `bootstrap/app.php` e gli altri pannelli.

### Implementazione

- `XotBaseMainPanelProvider`: `SecurityHeadersMiddleware` nello stack `middleware`,
  dopo `DispatchServingFilamentEvent`, prima di `authMiddleware`.
- Test di lettura del sorgente, senza boot applicativo:
  [`MainPanelSecurityHeadersTest`](../../tests/Unit/Providers/MainPanelSecurityHeadersTest.php).

### Verifica

Eseguita il 2026-12-15 da `laravel/`, solo sui file PHP toccati:

- `vendor/bin/pint` su provider e test: passed.
- `vendor/bin/phpstan analyse --no-progress` sugli stessi file: nessun errore.
- `vendor/bin/pest --test-directory=Modules/Xot/tests` sul test nuovo esce 1 prima
  delle asserzioni: `phpunit.xml` chiede il coverage e Xdebug non è in modalità
  `coverage` (`XDEBUG_MODE=coverage ... has to be set`). Con `XDEBUG_MODE=off` e
  `--no-coverage` il test passa: 1 test, 3 asserzioni. L'asserzione non è stata
  indebolita. Il test non avvia l'applicazione.

Restano esterni, e non chiudono il controllo di gara: prova browser o staging di header,
CSP, Filament e Livewire; `composer audit`.

## Il pannello admin deve potersi caricare

Gli header erano già nello stack, ma la classe non passava il parse: tre marker di merge
nel menu profilo. Senza classe, `/admin` non registra `SecurityHeadersMiddleware` e il
gestore non arriva alla pagina da cui attiva il secondo fattore.

Risoluzione: restano i due riferimenti (ADR 0047 e la story MFA facoltativa). L'URL del
profilo si calcola al render del menu, non durante il boot del provider: a quel punto le
rotte non ci sono e `getUrl()` fallirebbe. Il link `#` del debug tenancy è stato scartato
perché toglieva quella pagina. Password policy e throttle non sono stati riaperti.
