---
title: "Al massimo 100 file .md in docs/ e in .github/ di ogni modulo e tema, con un test che lo fa rispettare"
type: decision
status: accepted
created: 2026-11-30
updated: 2026-11-30
module: Xot
decision-makers: [utente]
qmd: "ADR 0045 docs ceiling 100 md ricorsivo modulo tema test ratchet merge unrelated histories ricrescita contratti indici orfani"
related:
  - ./0041-no-docs-archive-folders.md
  - ../../tests/Unit/Docs/DocsCeilingTest.php
---

# Al massimo 100 file `.md` in `docs/` e in `.github/` di ogni pacchetto

## Contesto

L'ordine dell'utente è: ogni cartella `docs/` di modulo e tema contiene al massimo 100 file `.md`, sottocartelle comprese.
Il tetto fu raggiunto il 2026-11-25 (story 0174) e in cinque giorni 13 moduli su 14 lo hanno superato, con Notify a 2775 file.
Nessun test lo faceva rispettare: esisteva solo lo script `bashscripts/tools/docs/docs-ceiling-guard.sh`, che non gira in nessun CI.

Misurato il 2026-11-30 prima di questa decisione (`find docs -name '*.md' | wc -l`): Activity 122, AI 127, Cms 118, Gdpr 311,
Job 119, Lang 183, Media 117, Notify 2775, Tenant 115, Trade 126, UI 155, User 422, Xot 130 (Seo 37, Four 20).

**Perché ricrescono.** Lo script di sync (`merge_remote_repo_2.sh`) unisce `laraxot/dev` con `--allow-unrelated-histories`.
Provato in due repository di prova: un file cancellato in locale e presente sul remote **torna** dopo il merge, perché senza
antenato comune non c'è nessuna cancellazione da propagare. Finché le storie restano non correlate, qualunque taglio dei docs
viene annullato dal sync successivo.

## Driver della decisione

- Ordine esplicito dell'utente, valido per `docs/` ricorsivamente.
- Un limite che nessun test controlla si perde in pochi giorni: è già successo.
- I contratti delle Action (`docs/contracts/`, uno per Action, citati dai docblock `@contract`) e gli ADR sono la memoria
  verificabile del pacchetto: non si cancellano per fare numero.
- Niente cancellazioni senza prova di non perdere informazione; la storia git resta il rollback.

## Alternative scartate

- Solo lo script `docs-ceiling-guard.sh`: non è un test e nessuno lo lancia.
- Esentare i contratti dal conteggio: contraddice l'ordine («comprese le sottocartelle»).
- Tagliare in automatico fino a 100 anche togliendo contratti e story attive: rompe i `@contract` nei docblock e perde lavoro aperto.
- Un test che fallisce per sempre su Notify e User: nasconde i nuovi superamenti dietro un rosso già noto.

## Decisione

1. `DocsCeilingTest` (`Modules/Xot/tests/Unit/Docs/DocsCeilingTest.php`) conta i `.md` ricorsivamente in `docs/` e in `.github/`
   di ogni modulo e tema con repo proprio e fallisce oltre 100.
2. **Ratchet per il debito dichiarato:** i pacchetti che non sono ancora rientrati stanno in un elenco con il loro valore
   attuale (Notify 116, User 117 al 2026-11-30). Per loro il test impone di non salire e di scendere fino a 100, e l'elenco
   si accorcia, mai si allunga.
3. Il taglio si fa con `bashscripts/tools/docs/docs-ceiling-100.py` (mai oltre ciò che la storia git può ripristinare) più la
   rimozione degli **indici orfani**: un `README`, `INDEX`, `index` o `00-index` di sottocartella il cui intero sottoalbero non
   contiene altri `.md` indicizza il nulla (84 in Notify, 4 in User). In `.github/` di Notify (86 file, contro 1–7 degli altri) sono
   state tolte le 60 bozze `ISSUE_CONTENT/` e `DISCUSSION_CONTENT/` (mai pubblicate: `issues: []`, ferme al 2026-09-26,
   citate solo da manifest generati): ora 26. Non sono cartelle che GitHub legge.
4. Non si cancellano: `docs/contracts/` e `docs/manuals/`, gli ADR non superseded, le story `in-progress` o `review`, e le
   pagine citate da docblock `@see`/`@contract` o da `CLAUDE.md`.
5. **Rimedio durevole (da fare, non fatto qui):** unire le storie con un commit il cui albero è quello locale e il cui
   genitore è `laraxot/dev` (la tecnica già usata per Job il 2026-11-04). Senza, ogni sync riporta i file tagliati.

## Conseguenze

- Buono: il tetto diventa un controllo automatico e una nuova ricrescita si vede subito.
- Buono: gli indici orfani non occupano più slot; 15 ADR superseded, 2 stub per modulo, non perdono decisioni (esiste il canone).
- Cattivo: Notify e User restano sopra il tetto. Notify (116): 59 contratti, 7 ADR, 13 story, 5 digest e indici con contenuto.
  User (117): 84 contratti citati da docblock, 8 ADR, 6 manuali, 9 story attive. Per scendere serve unire contratti per dominio
  (e aggiornare i docblock) oppure chiudere story: decisioni editoriali, non meccaniche.
- Cattivo: molti moduli stanno a 99 o 100: la prima pagina nuova supera il tetto e obbliga a unire o rimuovere.
- Cattivo: finché non si uniscono le storie, il sync può riportare i file tagliati e il test tornerà rosso.

## Conferma

### Rientro del 2026-12-23

22 cartelle erano di nuovo oltre 100 (Notify 1273, Lang 993, Activity 845): quasi tutti file risorti col sync. Rientrate con
`bashscripts/tools/docs/docs-baseline-cap.py`, che parte dalla baseline curata del 2026-11-25 invece di riassumere di nuovo.
Notify e User sono a 100: l'elenco del debito e' stato tolto da `DocsCeilingTest`. In User 35 contratti sono fusi per dominio in
quattro file a testo integrale (`type: contract-group`). Story: `docs/stories/0155-git-sotto-10mb-e-docs-sotto-100-md.story.md`.

### Consolidation record — 2026-12-10

Notify, User, and Xot were brought to the ceiling by consolidating only
duplicate, superseded, or completed stories and redundant nested indexes/manual
entrypoints. The module digests record the consolidation and the surviving
active stories. `docs/contracts/` and accepted ADRs were excluded from the
candidate set; no behavioral contract was changed.

- `DocsCeilingTest` (source-level, nessuna app). Riprodotto in rosso il 2026-11-30 con 13 moduli sopra il tetto.
- Misura dopo il taglio: `find laravel/Modules/<Mod>/docs -name '*.md' | wc -l` dà ≤100 per 12 moduli su 14 e per `Themes/Four`;
  Notify 116 e User 117 sono nell'elenco del ratchet.
- Verifica indipendente del tetto: `bash bashscripts/tools/docs/docs-ceiling-guard.sh` (esce con 1 se qualcuno supera 100).
- Non coperto: link relativi rotti dentro i docs (già migliaia prima di questa decisione: `docs-cap-qa.py`).

### Consolidamento del 2026-12-23: cosa abbiamo imparato

In un altro progetto del workspace (`base_predict_fila5`) 17.695 `.md` in 24 pacchetti sono scesi a 2.283, tutti a 100 o meno.

- **Confrontare sempre con un backup fatto prima.** Il confronto riga per riga (senza link né livello dei titoli) ha
  trovato 303 righe distinte mancanti su 1.683.227 e un file perso per oltre metà; `docs-cap-qa.py` ha contato i `@see`
  rotti passare da 18 a 21. Il conteggio dei file, da solo, non prova che il testo sia rimasto.
- **La storia git non basta come rollback:** i repo dei pacchetti sono shallow e il sync può riscriverli (commit unico).
  Il backup è un archivio fuori dal repo.
- **`docs-ceiling-100.py` riassume (20 righe per file):** non usarlo quando il testo va conservato. Preferire la fusione
  integrale per argomento.
- **Il sync non deve girare durante il taglio:** committa, pusha e può far risorgere i file.
