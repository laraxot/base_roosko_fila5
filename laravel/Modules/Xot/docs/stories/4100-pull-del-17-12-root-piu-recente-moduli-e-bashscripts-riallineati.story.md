---
document_type: story
updated: 2026-12-17
title: "Pull del 17/12: la root ha la versione piu' recente, moduli e bashscripts riallineati senza merge"
status: review
date: 2026-12-17
module: Xot
related:
  - ./0268-pull-del-15-12-remoti-riscritti-riallineati-file-per-file.story.md
  - ./0269-laravel-13-47-0-in-conflict-per-mcamara-localization.story.md
  - ../adr/0057-mode-change-mai-versionati.md
  - ../adr/0059-story-solo-in-docs-stories.md
qmd: "pull sync moduli root 17-12 first reset user xot bashscripts resuscitati graphify fast-forward update-ref read-tree"
---

# Pull del 17/12: la root ha la versione piu' recente, moduli e bashscripts riallineati senza merge

## Context and Problem Statement

Il 17/12 mattina la root era 0 commit avanti e 1292 indietro rispetto a `origin/dev`, con commit dal 15/12 17:47 al
17/12 09:46: Rat-Man 687, marco 355, Marco Xot 87, Claude 85, dependabot 70. Durante il lavoro ne sono arrivati altri.
Lo stato dei remoti era questo:

- 16 moduli piu' il tema Zero erano solo indietro, con i commit `.` del 16/12 di Marco Xot e marco76tv, merge con
  storie `first` e commit di `github-actions[bot]` "risolti marcatori";
- User e Xot erano stati riportati a un unico commit `first` (16/12 20:39), senza storia in comune con la locale;
- `bashscripts` era stato riscritto su una nuova radice, `e6541c1db3` (story 0055 di bashscripts: copie BMAD e pacchetti
  di terzi fuori dal tip, `.git` sotto 10 MB), seguita da `27ab111ca5` ("fuori dall'indice i file esclusi da
  .gitignore").

Prima del pull root e moduli coincidevano su ogni percorso condiviso. Come si allinea tutto agli ultimi commit senza
reintrodurre contenuti vecchi e senza cancellare file che servono in locale?

## Decision Drivers

- Per ogni file vince la versione piu' recente; una cancellazione successiva e' anch'essa una versione.
- Si rispettano le rimozioni dal tracciamento: il file esce dall'indice ma resta sul disco.
- La storia della root e' continua e affidabile; quella dei moduli User/Xot e di bashscripts e' una fotografia di un disco.
- Niente merge commit nei moduli (decisione del 15/12, story 0268), niente commit ne' push automatici.

## Considered Options

- Pull diretto: fast-forward dove possibile, merge con storie non correlate per User, Xot e bashscripts.
- Allinearsi ai remoti dei moduli, sovrascrivendo la root.
- Confrontare ogni percorso con la base comune (vecchia HEAD, identica in root e moduli) e decidere con la storia dei blob.

## Decision Outcome

Opzione scelta: "confrontare ogni percorso con la base comune". Le prime due reintroducevano contenuti vecchi: 652 file
di `UI/docs/graphify/`, 557 file di bashscripts e 41 di Notify, Job, Activity e Media.

Classificazione (base = vecchia HEAD, uguale nei due lati):

- 1439 percorsi cambiati solo dalla root, 750 solo dal modulo, 657 da entrambi; 1242 sono solo-modulo (ignorati
  dalla root) e quasi tutti invariati;
- con la storia dei blob (`git log --raw -m` sui due intervalli nuovi e sulle storie vecchie, rami di backup compresi):
  0 conflitti veri e 0 contenuti nuovi presenti solo nei moduli;
- la root e' piu' recente in 2080 percorsi: 1370 cambiati solo li', 710 in cui la root aveva gia' visto la versione
  del modulo;
- 696 file che i moduli rimettono con blob vecchi restano fuori: UI 652 (`docs/graphify/`), Notify 31, Job 9,
  Activity 2, Media 2;
- 69 casi "blob gia' visto" sono cancellazioni vere della root: `08c6864938` (`docs/bmad/stories` confluisce in
  `docs/stories`, ADR 0059) e `0a5941f294` (una sola copia di `agents.md` per ambito);
- tra i percorsi solo-modulo c'e' un contenuto nuovo, preso: `UI/docs/phpstan-fixes.md` (link a `architecture.md`).
  Due sono resuscitati e mantengono la versione locale: `Lang/docs/wiki/commands/index.md` e
  `Notify/docs/ai-agents/split/tasks/index.md`.

Applicazione:

- root: `git merge --ff-only origin/dev`, da `c9b6b33d93` a `28c10189e0`. Il fast-forward ha sovrascritto due file
  ignorati presenti sul disco. `laravel/package-lock.json` ora e' tracciato (D56, module_quaeris#76); la vecchia copia
  locale (10/11) e' salvata a parte. `Notify/docs/visual-analysis-report.md` torna nella root con una riga di
  frontmatter in piu';
- moduli: `update-ref refs/heads/dev laraxot/dev` e `read-tree laraxot/dev`, con il disco invariato perche' ha gia'
  il contenuto della root. Per User e Xot prima c'e' il ramo `backup/dev-prima-allineamento-2026-12-17`;
- bashscripts: stesso metodo, con un ramo di backup. Dal remoto sono stati scritti 141 file nuovi o aggiornati
  (41 aggiunti, 100 modificati). Restano fuori 557 file con blob vecchi, che il riallineamento del 15/12
  (`3f093e92d2`) aveva tolto. Restano locali 7 script con un blob remoto vecchio. I 3544 file tolti dall'indice sono
  tutti ignorati dal nuovo `.gitignore` e restano sul disco: skill, comandi e agenti di `.claude` funzionano;
- `core.fileMode=false` in Setting, l'unico repo che aveva `true` (ADR 0057).

### Consequences

- Good, because in ogni modulo un `git add -A` produce un albero identico a quello della root su tutti i percorsi che
  la root traccia: 0 differenze di contenuto e 0 file mancanti in tutti i 20 repository. Il commit dei moduli sara' un
  fast-forward su `laraxot/dev`.
- Good, because la storia locale sostituita da `first` resta nei rami di backup di User, Xot e bashscripts.
- Bad, because `git add -A` non toglie i file ignorati gia' presenti nell'indice. In UI, prima del commit, serve
  `git rm -r --cached docs/graphify` (652 file, ignorati da `UI/.gitignore:356`, gia' tolti il 15/12).
- Bad, because il vendor e' indietro rispetto al nuovo `composer.lock`: 58 pacchetti, fra cui `laravel/framework`
  13.46.0 -> 13.48.0, Symfony 8.2.2, browsershot e laravel-pdf da `dev-main` a tag stabili. Serve `composer install`.
- Bad, because la condizione della story 0269 si e' avverata: v13.48.0 contiene laravel/framework#62967. Dopo il
  `composer install` il `conflict` su 13.47.0 in `Xot/composer.json` si puo' togliere (lavoro separato).

### Confirmation

- Verifica per modulo su un indice temporaneo (`GIT_INDEX_FILE` copiato, `add -A`, `ls-files -s`): albero identico
  alla root, 0 percorsi solo-modulo non ignorati dalla root.
- Tutti i 20 repository dei moduli e bashscripts: `dev` = `laraxot/dev` (0/0), nessun `MERGE_HEAD`.
- App: avvio ok (`artisan --version`, 437 comandi, 64 `filament:`/`geo:`/`quaeris:`/`xot:`).
- PHPStan: vedi la sezione "Allineamento e push".
- Pest: non eseguito in locale (database di test mancanti, vedi story 0268).

## Verifica di allineamento (17/12, dopo il pull)

Rifatta con `fetch --all` su root, bashscripts, 19 moduli e Zero, confrontando quattro alberi per modulo: root `HEAD`,
root `origin/dev`, modulo `laraxot/dev` e disco (indice temporaneo, come sopra). La storia dei blob della root serve a
dire chi e' piu' recente.

- Disco = root `HEAD` in tutti i 20 repository: 0 differenze sui percorsi tracciati dalla root. Root pulita (solo
  questa story non tracciata).
- Moduli: `dev` = `laraxot/dev` in 19 su 20. Ogni differenza fra remoto del modulo e root e' la root piu' recente:
  blob del modulo gia' visto dalla root, file nuovi nella root, cancellazioni della root.
- Unica eccezione: Quaeris `laraxot/dev` e' 1 commit avanti, `0907f82` (marco, 17/12 11:21, "docs(roadmap): detail
  all 19 Viveracqua service lines"). Aggiunge 19 file in `roadmap/`, nella root del modulo, che la root non ha mai
  avuto. Il loro link `../roadmap.md` non esiste nel modulo: la pagina indice e' `docs/contracts/viveracqua/roadmap.md`
  nella root. In piu' la root del modulo ammette solo le cartelle dello scheletro, quindi la cartella va spostata in
  `docs/` (regola `module-root-hygiene`). Da decidere con chi l'ha scritto.
- Root: 0 avanti e 16 indietro su `origin/dev` (Rat-Man D78, D80-D84, Claude, merge #1067-#1069). Toccano Quaeris
  (102 percorsi), Geo 9, `.github` 5, Xot 3, `docs` 2, `bin` 1. Il fast-forward e' possibile.
- Il numero 0829 sembrava libero su `origin/dev` (l'ultima story Xot era la 0828), ma da 542 la sequenza e' globale:
  la 0829 c'era gia' in radice (`docs/stories/0829-residuo-bound-...`, 05:36 UTC). Questa story, aggiunta dopo
  (11:19 UTC, #1070), e' stata rinumerata 4100 il 17/12 (laraxot/module_quaeris_fila5#201).
- bashscripts: `dev` = `laraxot/dev`. Le 564 modifiche non staged sono quelle decise sopra: 557 file tolti e 7
  script locali piu' recenti. Il secondo remote `origin` (aurmich) e' fermo al 12/03 e non ha storia in comune. Nei
  moduli `origin` (aurmich) non esiste piu': `fetch` risponde "Repository not found".
- Ancora aperti: `UI/docs/graphify` (652 file) e' ancora nell'indice di UI. Il vendor ha 58 pacchetti diversi dal
  lock (`laravel/framework` 13.46.0, lock 13.48.0). Il `conflict` 13.47.0 resta in `Xot/composer.json:93`.

## Allineamento e push (17/12, pomeriggio)

L'utente ha chiesto di riallineare il progetto, risolvere i conflitti e pubblicare moduli e root. Il remote `origin`
(aurmich) dei moduli e di bashscripts si ignora. Issue [#1070](https://github.com/laraxot/base_quaeris_fila5/issues/1070).

- Root: fast-forward da `28cb883858` a `1bf208f2f9` (115 commit, quasi tutti Rat-Man e Claude su Quaeris e `docs`).
- Quaeris: marco ha pubblicato 5 commit sul repo del modulo, `0907f82`..`a7e2543` (11:21-11:26). Contengono la roadmap
  Viveracqua (`roadmap.md` e `roadmap/` con 39 schede), la story `roadmap-viveracqua-operativa.story.md`, un concept
  della wiki e i link in README, AGENTS e indici. `dev` e' passato a `laraxot/dev` con `update-ref` + `read-tree`:
  storia lineare, nessun rebase ne' merge. I 44 file toccati solo da marco sono presi cosi' come sono. Tre file erano
  cambiati da entrambi i lati, rispetto alla base `d87d74c`:
  - `AGENTS.md`: merge a tre vie senza conflitti, con le regole della root e la riga della roadmap di marco;
  - `docs/INDEX.md`, 2 conflitti: resta il testo di marco, piu' recente (11:26 contro 06:45), senza la frase
    "`bmad/stories/` resta". La cartella e' confluita in `docs/stories` (`08c6864938`, module_quaeris_fila5#179), ma
    nel repo del modulo la cancellazione non era ancora arrivata, e marco ne vedeva ancora 99 file;
  - `docs/wiki/index.md`, 1 conflitto: vince la rimozione del pie' di pagina datato, fatta da marco dopo la modifica
    della root (08:09).
- Media: `app/Actions/S3/BaseS3Action.php` non si analizzava piu' dal commit D19 `3b8b4171cd` (Rat-Man, 07:48). Il
  commento `// D19 #166 ...` stava prima della virgola dell'elemento `'region'`: ogni azione S3 dava errore fatale e
  PHPStan si fermava li'. Corretto spostando la virgola. Il nuovo test puro `Media/tests/Unit/MediaAppFilesParseTest.php`
  era rosso prima della correzione ed e' verde dopo. Il test D19 di Quaeris controlla solo che il file contenga
  `'eu-central-1'`, quindi passava anche col file rotto.
- UI: `docs/graphify` (652 file, ignorati da `.gitignore:356`) esce dall'indice.
- bashscripts: commit delle 557 rimozioni e dei 7 script locali decisi al mattino.
- Rilasciati con `unlock.sh` 5 lock del 15/12 (task `fix-5-difetti-15-12`) su story di `docs/bmad/stories` che non
  esistono piu'. Le cartelle vuote sono state tolte in Quaeris, Geo e Xot.
- `composer install`: il vendor segue il lock (58 pacchetti, Laravel 13.48.0) e l'app si avvia.

### Verifiche prima del push

- Ogni modulo: l'indice coincide con il contenuto della root su ogni percorso che la root traccia. Nessun cambio di
  mode, nessun binario, nessun symlink nuovo.
- Credenziali: nelle aggiunte ai 18 repo pubblici ci sono solo valori finti dei test. Gli indirizzi `@viveracqua.it`
  dei test erano gia' pubblici in Xot.
- PHPStan (Modules e Themes, `tmpDir` privato): 888 errori, tutti nel codice arrivato oggi dalla root. Per modulo:
  Quaeris 757, Xot 99, User 22, Geo 9, AI 1. Per posizione: 752 nei test (tipi union delle factory, accessi a `mixed`)
  e 128 in `app/` (funzioni non Safe, cast da `mixed`). Non ci sono classi o metodi inesistenti. L'utente ha deciso di
  pubblicare documentando gli errori qui e in #1070.
- Il wrapper `bashscripts/tools/phpstan-isolated.sh` non parte: esegue `heavy-slot.sh`, che e' 644 dal 12/11.
- Pest: ricostruito il database SQLite condiviso (`xot:build-test-sqlite`, 129 tabelle, tutti i moduli ok). Le
  suite di Media e Quaeris si appoggiano anche a MySQL `quaeris_data_test`, che non esiste. Crearlo e' la decisione
  TEST-01 di `docs/audit/STATO.md`: serve la conferma dell'utente che i database `*_test` siano usa-e-getta.
- Esito dei test: `MediaAppFilesParseTest` verde. I gate dei docs di Xot sono rossi per debito preesistente (story
  senza numero o senza sezioni MADR, compresa quella di marco); questa story li passa.
- `bin/test-tutti-i-moduli.sh` si ferma sul controllo delle fixture: `EditReturnToRowProbe::callMountReturnUrl` non
  esiste nel padre `XotBaseEditRecord`.
- Pest su Geo e Xot (forma della regola, `DB_HOST=127.0.0.1`). Geo: 466 verdi e 527 rossi, di cui 526 per
  `quaeris_data_test` mancante. Xot: 495 verdi e 1789 rossi, di cui 1701 per `quaeris_user_test` mancante. I due
  fallimenti legati a file sono anteriori al pull: PNG con la firma senza CR (`UI/resources/img/screenshots/
  event-detail-page.png` nel blob, `Job/docs/wiki/screenshots/event-detail-page.png` sul disco, ultimo tocco 29/10) e
  `public_html/assets/*` che in locale sono copie di novembre invece di symlink. Gli altri sono gate di docs,
  architettura e harness, da esaminare a parte.

### Ancora aperto

- Quaeris: `roadmap.md` e `roadmap/` stanno nella cartella principale del modulo. `module-root-hygiene` ammette li'
  solo README, CHANGELOG, LICENSE e AGENTS; il resto va in `docs/`.
- Quaeris: la story di marco non ha il numero `NNNN-`. Due suoi file citano ancora `docs/bmad/stories/` come archivio.
- `conflict` su `laravel/framework` 13.47.0 in `Xot/composer.json`: si puo' togliere, il vendor e' a 13.48.0.
- I tre database MySQL `*_test` (TEST-01), poi la suite completa. Fatti, vedi sotto.

## Secondo allineamento (17/12, sera)

Richiesto dall'utente: allineare la root al repository e, di conseguenza, i singoli moduli.

- Root: fast-forward da `cb2c22814c` a `915d8779a8` (59 commit di Rat-Man, Claude, Malebestia e xot-quaeris). Sono
  223 file: Quaeris 186, `docs/` 10, `.github/` 9, Xot 7, Geo 7, `bin/` 2, User 2. Nessun marker di conflitto, nessun
  binario, nessun `composer.json`; `php -l` pulito sui 153 PHP in arrivo. Upstream ha rinumerato questa story da 0829 a
  4100 e la story di marco in `4101-roadmap-viveracqua-operativa.story.md` (#201): il punto sul numero mancante e'
  chiuso.
- Remoti dei moduli: nessun commit nuovo su `laraxot/dev`. Activity resta 1 avanti in locale: il push e' ancora
  fermo per la protezione dei segreti di GitHub (token finti nei test), in attesa della scelta dell'utente.
- Confronto per file (`align.py`, indice temporaneo): in Geo (7), Quaeris (187: 83 modificati, 103 nuovi, 1
  rinominato), User (2) e Xot (8 con questa story) la versione piu' recente e' sempre quella della root. Nessun file
  dei remoti dei moduli e' piu' nuovo. I file solo-modulo ignorati dalla root restano dove sono.
- Database di test (TEST-01, ok dell'utente): `quaeris_data_test`, `quaeris_user_test` e `quaeris_survey_test` creati
  vuoti su 127.0.0.1 e migrati con `migrate --env=testing` (247 migrazioni). Nessuna tabella creata fuori da quei tre.
- Suite completa, modulo per modulo: 13.096 verdi e 2.966 rossi; la working tree e' rimasta pulita. I rossi sono quasi
  tutti d'ambiente: User 1.974 per la collation `utf8mb4_uca1400_ai_ci`, che esiste solo in MariaDB (qui c'e' MySQL
  8); Tenant 165 per `quaeris_data_test.tenants` assente. L'unico difetto di codice trovato e' su #111:
  `Issue111SegmentParityTest` e' rosso in 3 casi senza date, perche' il grafico aggiunge da solo gli ultimi 12 mesi e
  export e PDF no.
- Effetto collaterale della suite: `CaseCollisionsDoNotGrowTest` abbassa la soglia in
  `bashscripts/tools/audit/case-collisions-baseline.txt` quando le collisioni scendono (da 1179 a 326 alle 13:11).
  L'ho rimessa a 1179 e non l'ho committata: non fa parte dell'allineamento.

## Terzo allineamento (17/12, sera tardi)

Richiesto dall'utente: allineare il progetto con i repository. Qui la root aveva lavoro non committato (story Quaeris
4500-4504: 286 file modificati e 8 nuovi), quindi il fast-forward non era possibile.

- Remoti: moduli, tema Zero e bashscripts su `laraxot/dev` senza commit nuovi (0/0). La root era indietro di 71
  commit: da `52efd95c3e` a `f1aff23277`, Rat-Man D116-D166 e gli esempi OAuth di xot-quaeris. Sono 298 file:
  173 aggiunti, 123 modificati, 2 cancellati. Nessun `composer.*`, nessuna migrazione, nessun binario.
- Toccati da entrambe le parti: 32 file. Con la fusione a tre vie (base la vecchia HEAD) 28 si fondono da soli. Nei 4
  conflitti vince il blocco di upstream, perche' porta la regola nuova:
  - `GetSurveyIdsSharedByCustomersAction`: regex D128 con la mantissa senza parte intera;
  - `User/config/retention.php`: bordi markdown D143;
  - `ImportCatiOutcomesAction`: ritorno con `blockers` D118;
  - `InterviewValidationRunsTable`: le due parti avevano aggiunto la stessa chiamata `RefuseExportByRoleMatrixAction`
    e ne resta una.

  Nei primi tre si perdono correzioni di tipo locali, che PHPStan chiede di nuovo (sotto).
- Story numerata due volte: la `4102-parita-segmento-...` era diventata `4502` in locale e `4104` upstream
  (`bd009abe99`, cambia solo il titolo). Resta la 4104. La copia 4502, identica alla vecchia 4102, esce. Il commento
  di `Issue111SegmentParityTest.php:30` ora cita la 4104: upstream citava ancora la 4102.
- Metodo, senza checkout ne' merge:
  1. backup del disco, compresi i file non tracciati, nel ramo
     `backup/dev-lavoro-locale-prima-allineamento-17-12-sera` (`a7e97915fe`), con un indice temporaneo e
     `commit-tree`;
  2. contenuti di `origin/dev` scritti con `cat-file` e i permessi di `ls-tree`; i file fusi copiati dallo scratchpad;
  3. `update-ref refs/heads/dev` e `read-tree f1aff23277`.

  I 298 percorsi erano sotto lock durante la scrittura.
- Verifica, con un indice temporaneo del disco:
  - rispetto al backup cambiano solo i 298 percorsi upstream e la 4502;
  - i 266 percorsi solo-upstream sono identici a `origin/dev`;
  - 0 marker di conflitto, `php -l` pulito;
  - restano 292 differenze locali, cioe' il lavoro delle story 4500-4504.
- PHPStan sui 377 PHP in arrivo o modificati in locale (configurazione d'agente con `tmpDir` isolato): **419
  errori in 34 file**.
  - 363 sono nei test nuovi `DecisioniD116-D166` di Rat-Man: `theCodingMachineSafe` 195, `offsetAccess` su `mixed`
    99, `argument.type` 49.
  - Nel codice:
    - chiavi doppie negli omoglifi: `BuildReportTemplateAction:464` e `ReportTemplateData:176` (`ι`, `υ`),
      `ProcessCallbackAction:314-318` e `SecurityMiddleware:643-648` (small caps);
    - `DateTimeImmutable` senza Safe: `GetNis2ScopeByDeclarationAction` 9, `DisasterRecoveryReadinessCommand` 9;
    - `config/activitylog.php`: 7, regex senza Safe e un confronto con `*NEVER*`;
    - i due tipi locali da rimettere: `GetSurveyIdsSharedByCustomersAction` (offset su `array{}`) e
      `ImportCatiOutcomesAction` (`list<string>`);
    - `CheckRegulatoryRuleDefinitionsAction:212` e `CheckRegulatoryXsdAction:179`.
- Pest sui 63 test in arrivo: Xot 5 verdi; Quaeris 1.050 verdi e 1 rosso, `DecisioniD118Test:259`. Il caso D118 usa
  un'efficacia `2026-12-18T00:30:00+14:00` con il periodo che inizia il 18/12. La story Quaeris 4504 confronta efficacia
  e inizio del periodo nel giorno civile di Roma, dove quell'istante e' ancora il 17/12. La transizione e' rifiutata
  (`period_invalid`) e `gestore-a` manca dal registro. Le due regole si contraddicono: **da decidere**.
- Repository dei moduli: HEAD su `laraxot/dev`, sul disco il contenuto della root, piu' recente. Da committare:
  Quaeris 311 modificati, 189 nuovi e 2 cancellati; User 16; Xot 17; Geo 5; Gdpr 1.
- Secondo giro, prima del commit: `origin/dev` era avanti di altri 14 commit. Rat-Man ha portato D169-D174, un merge
  di `laraxot/dev` e un commit `.` (`bd0917a97f`): toglie da `phpstan.neon` le esclusioni dei modelli Limesurvey e
  aggiorna lo schema di `phpunit.xml`, nessun lavoro annullato. xot-quaeris ha portato l'hardening OAuth di `extras/`.
  - Sono 60 file: 15 aggiunti e 45 modificati.
  - Ripetuto lo stesso metodo da `f1aff23277` a `7ae6e78344`, con il backup nel ramo
    `backup/dev-lavoro-locale-prima-allineamento-17-12-sera-giro2` (`ef021c035e`).
  - Dei 5 file sovrapposti uno solo ha un conflitto, in `GetRegulatoryCensusPolicyByRegistryAction:473`: in locale
    `?: []` tolto (il file usa `Safe\preg_split`), upstream `self::foldedLower()`. Tenute tutte e due le modifiche.
  - Verifica: 0 percorsi fuori da quelli in arrivo, 0 differenze dai blob di upstream, 0 marker.
  - PHPStan sui 25 PHP del giro: 19 errori, tutti di upstream: `GetSurveyResultsAction` 9, `DecisioniD169Test` 8, piu'
    i 2 gia' noti. I file fusi non ne aggiungono.
  - Pest sui 5 test nuovi: 66 verdi.
- Commit e push di root e moduli su richiesta dell'utente (17/12, 18:50). Restano aperti nel codice arrivato i 419 +
  17 errori PHPStan elencati sopra, e il rosso `DecisioniD118Test:259` in attesa della scelta (story Quaeris 4504).

## Quarto e quinto allineamento (17/12, notte)

Su richiesta dell'utente, prima di correggere i rossi del codice arrivato, poi di nuovo prima del commit. Stesso
metodo dei giri precedenti, senza checkout:

1. backup del lavoro locale con un indice temporaneo;
2. fusione a tre vie dei file sovrapposti con `git merge-file`;
3. blob di upstream per gli altri file;
4. `update-ref` piu' `read-tree`;
5. verifica con un indice temporaneo.

| Giro | Da → a | Commit | File | Sovrapposti | Backup |
|---|---|---|---|---|---|
| quarto | `0e3228e3b0` → `bda5949255` | 7 di Rat-Man (D180-D186, D188) | 54: 21 nuovi, 33 modificati | 5, nessun conflitto | `backup/dev-lavoro-locale-prima-allineamento-17-12-giro4` (`461cd4aa38`) |
| quinto | `bda5949255` → `0700179840` | 5: `a9a85de60b` (Malebestia, #201) e 4 di Rat-Man (D183, D187, D189, D191) | 37: 12 nuovi, 25 modificati | 4, nessun conflitto | `backup/dev-lavoro-locale-prima-allineamento-17-12-giro5` (`217cd5e06b`) |

Verifica di ogni giro:

- 0/0 con `origin/dev`;
- stesso insieme di file locali prima e dopo;
- dal backup cambiano solo i file in arrivo;
- nei file sovrapposti restano le stesse righe locali.

Fusioni pulite e upstream compatibile: nei file corretti per PHPStan upstream aggiunge solo regex e commenti, e nessun
`\DateTimeImmutable` torna indietro.

Repository dei moduli:

- `laraxot/dev` di Xot, Quaeris, User e Gdpr: 0/0, niente di nuovo sui remote.
- Il contenuto nuovo arriva tutto dalla root e va nei moduli con il commit.
- Xot ha 39 file che solo il suo repository traccia: immagini, asset dei manuali, `.github/scripts`. La root li ignora
  (`assets/`, `commands/`, `scripts`); sono su disco, ed e' una differenza preesistente.
- Lo specchio dei workflow in `bashscripts/ai/.github/workflows/` (`test.yml`, `guard.yml`) era gia' diverso prima di
  questi commit: fuori da questo allineamento.

Rossi del codice arrivato e correzioni: story Quaeris 4505, sezione «Quarto e quinto allineamento».

