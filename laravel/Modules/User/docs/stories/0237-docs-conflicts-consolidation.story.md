---
document_type: story
updated: 2026-12-16
title: "Docs User: 14 doc storici sui conflitti git ridotti a una pagina canonica"
status: done
date: 2026-12-02
module: User
epic: documentation
related:
  - ./0252-docs-md-filename-date-debt.story.md
  - ../git-conflicts-resolution.md
  - ../wiki/integrations/git-consolidated.md
  - user-nested-conflict-marker-cleanup.story.md
qmd: "bmad story user docs conflitti git consolidamento duplicati merge residui git-conflicts-resolution passwordresetwidget index archive link rotti"
---

# Docs User: 14 doc storici sui conflitti git ridotti a una pagina canonica

## Context and Problem Statement

`laravel/Modules/User/docs/` conteneva 14 file sui conflitti git (3951 righe): 8 varianti di
`git-conflicts-resolution*` (suffissi `-`, `-27`, data `-2025-01-27`, `-conflict`, `-conflict-06cb77`,
`-local-swarm-backup`, `.deprecated`), 4 varianti `conflict*resolution*passwordresetwidget*`, 2 report
`conflict*resolution*report*`. Somiglianza difflib ~0.94-1.00: residui di merge/sync, cronaca dei merge
del 2025 ripetuta fino a 4 volte nello stesso file. `wiki/integrations/git-consolidated.md` ne conteneva
altre 12 copie, `INDEX.md`/`index.md` linkavano `./archive/` e `./legacy/` inesistenti (6979/7577 e
5753/6266 link rotti). Quale forma minima conserva il valore operativo?

## Decision Drivers

- Regola utente: git è lo storico; vietate cartelle archivio/backup in docs; nomi kebab senza date.
- Ogni `.md` con frontmatter YAML e chiave `qmd`.
- Nessun link rotto verso i file rimossi; nessuna story cancellata o rinumerata.
- Il codice descritto (es. `error_display` in `PasswordResetWidget`) non esiste più.

## Considered Options

- A: marcare i doppioni `status: superseded` + `superseded_by` (linea di `docs-md-filename-date-debt`).
- B: `git rm` dei doppioni, canonico unico ridotto a lezioni + procedura, link riallineati.
- C: spostarli in `archive/`.

## Decision Outcome

Chosen: **B**, because i doppioni non contengono informazione unica (cronaca già in `git log`), gli
alias `superseded` restano rumore indicizzato da QMD e C viola la regola "niente archivi".
La story `docs-md-filename-date-debt` diceva "nessun delete": per i file `.md` di cronaca la regola
utente "git è lo storico" prevale; il vincolo resta valido per le `.story.md` (nessuna toccata).

### Consequences

- Good, because una sola pagina (`git-conflicts-resolution.md`, 45 righe) con procedura e 4 lezioni reali,
  inclusa la XSS del vecchio `error_display` (HtmlString senza escape).
- Good, because `INDEX.md`/`index.md` ora elencano solo file esistenti (0 link `./archive/`).
- Bad, because la cronaca dettagliata va cercata con `git log -- docs/git-conflicts-resolution*`.
- Bad, because gli indici generati fuori modulo (`bashscripts/ai/.agents/docs/project-docs-index.md`,
  `Notify/docs/ai-agents/project-docs-index.md`) citano ancora i path vecchi finché non vengono rigenerati.

### Confirmation

- `rg` dei 13 nomi rimossi in `User/docs`: nessun link markdown residuo (solo prosa storica in story e digest).
- Script python: link relativi rotti in `INDEX.md`/`index.md` = 0.
- Pest `Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php`: questa story non fra i fallimenti.

## Acceptance Criteria

- [x] Un solo canonico per gruppo, nome kebab senza date, frontmatter con `title` e `qmd`.
- [x] 13 doppioni rimossi con `git rm`, nessuna cartella archivio creata.
- [x] Link aggiornati; voci `./archive/` di `INDEX.md` rimosse (la cartella non esiste).
- [x] Story `docs-md-filename-date-debt` collegata con nota.

## Esito

| Metrica | Prima | Dopo |
|---|---|---|
| File conflitti in `docs/` root | 14 (3951 righe) | 1 (45 righe) |
| `.md` totali in `User/docs` | 563 | 551 (550 + questa story) |
| `wiki/integrations/git-consolidated.md` | 5309 righe, 21 sezioni | 1237 righe, 10 sezioni |
| `INDEX.md` | 8227 righe, 6979 link rotti, 1946 `archive/` | 364 righe, 0 rotti, 0 `archive/` |
| `index.md` | 6916 righe, 5753 link rotti | 338 righe, 0 rotti |
| `_da-riconciliare/{index,INDEX}.md` | 7+7 voci verso file rimossi | 0 |

Diff complessivo del commit: circa 22.900 righe rimosse. Il gruppo `passwordresetwidget` e i 2 report
sono stati fusi nella sezione "Lezioni" del canonico (non è rimasto un file separato: il codice descritto
non esiste più). Non toccati: `gits-resolution*.md`, `git-push-lfs-issue*.md` (fuori perimetro).
