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
