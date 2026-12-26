---
document_type: story
updated: 2026-12-16
title: "Merge laraxot/dev in Xot: test di architettura, ADR 0001/0015, nuovo ADR 0046 Contract; residui ADR non numerati"
status: review
date: 2026-12-02
module: Xot
epic: quality/git-merge
related:
  - ../adr/0046-contracts-suffix-contract-not-interface.md
  - ../adr/0040-bmad-stories-numbered-filenames.md
  - ./0091-merge-conflict-markers-committed-bonifica.story.md
  - ../../../Notify/docs/stories/0133-merge-laraxot-dev-contract-not-interface.story.md
  - ../../../User/docs/stories/0314-merge-laraxot-dev-tenant-scope-policy.story.md
qmd: "merge laraxot dev xot NoDomainPrefixedTableColumnsTest adr 0001 conseguenze alternative 0015 link 0020 0028 rimosso adr non numerati resuscitati index INDEX superseded 0044 merge_file marker committati"
---

# Merge laraxot/dev in Xot: decisioni file per file e residui

## Context and Problem Statement

Il sync del 2026-12-02 ha lasciato aperto il merge `laraxot/dev` (7a3edc901) su `dev` (e49219214):
15 file in conflitto, piu' ~300 file fusi automaticamente. Cosa tenere, e cosa il merge
"pulito" introduce di sbagliato senza marker?

## Decision Drivers

- Codice prima dei doc; PHPStan livello max senza ignore.
- ADR 0040 (ADR/story numerati), regola "non cancellare story", link verificati sul filesystem.

## Considered Options

- Un lato in blocco (vietato).
- Unione semantica file per file (scelta).

## Decision Outcome

| File | Decisione | Motivo |
|---|---|---|
| `tests/Unit/Filament/NoDomainPrefixedTableColumnsTest.php` | upstream | `preg_match_all(...) === 0` invece di negare un `int`; filtro `.php` con `str_ends_with` tipato invece di `RegexIterator` senza generics |
| 5 story (`5.262-…`, `docs-100-fleet-merge-…`, `phpstan-fleet-remediation-…`, `phpstan-l10-job-media-notify-…`, `phpstan-ptv-incentivi-…`) | locale | l'upstream aggiungeva solo un `=======` orfano |
| `docs/bmad/stories/0091-…` | locale | cancellata upstream; le story non si cancellano (documenta la perdita del fix MFA di BaseUser) |
| `docs/adr/0001-actions-over-services.md` | unione | nota `Get*`/`Resolve*` (locale) + titolo `## Alternative scartate` (il locale aveva due `## Conseguenze`) + frontmatter unito |
| `docs/adr/0015-…` | unione | link a `0020-…` numerato; `code-quality`/`phpstan-zero` esistono (locale); 0028 rimosso upstream → riferimento allo storico git |
| `.gitignore` | locale | superset stretto |
| `docs/adr/0046-contracts-suffix-contract-not-interface.md` | nuovo | richiesta utente 2026-12-02: `*Contract`, mai `*Interface`, con guardia Pest in Notify |

### Residui trovati (non conflitti, da story dedicate)

- Il merge **aggiunge ~20 ADR non numerati** duplicati dei numerati (`agent-harness.md` ↔ `0018-agent-harness.md`,
  `pest-over-phpunit.md`, `one-model-one-migration.md`, ...): violano ADR 0040. Da decidere se eliminarli dal risultato del merge.
- `docs/adr/0044-getxlsfields-mixed-contract.md` contiene marker `.merge_file_` **committati in HEAD** (righe 76-91).
- `docs/adr/index.md`/`README.md`/`index.md`, `docs/digests/*`: in sospeso. Proposta: `INDEX.md` puntatore
  (upstream, 0 link rotti contro 11), `index.md` upstream + righe 0042-0046 mancanti.

### Consequences

- Good, because il test d'architettura e' piu' tipato e gli ADR 0001/0015 non hanno link rotti nuovi.
- Bad, because il risultato del merge resta da ripulire dagli ADR non numerati.

### Confirmation

PHPStan `Modules/Xot`; Pest `Modules/Xot/tests/Unit/Filament/NoDomainPrefixedTableColumnsTest.php`.

## Acceptance Criteria

- [x] 0 unmerged in Xot
- [x] ADR non numerati: decisione presa e applicata
- [ ] Sprint key `Xot/merge-laraxot-dev-adr-index-contract-naming` aggiornata in `docs/sprint-status.yaml`

## Esito

Fuori conflitto, corretti 4 errori PHPStan: `SaveArrayAction` (Safe\\preg_match), `HostApp/AppMiddlewareTest` e `FeatureFlagsTest` (`Arr::wrap`, portabile tra host). PHPStan 0 errori. `NoDomainPrefixedTableColumnsTest` 1 passed. Residui: 3 indici ADR + 2 digest in conflitto, ~20 ADR non numerati resuscitati, marker committati in `0044-getxlsfields-mixed-contract.md`.

### Seconda passata (2026-12-02, dopo la chiusura automatica del sync)

Il sync ha committato e pushato il merge con 6 file con marker → bonificati in `476bbe120` (Refs #156).
Analisi dei non numerati (subagente in sola lettura, poi verifica): **21 file**, 11 aggiunti dall'upstream e 9 nati dalla
rinomina di rimandi "superseded" locali (0017, 0019, 0024-0027, 0030, 0032, 0038) tornati `accepted` senza numero,
piu' `behavioral-contract-governance.md`. Ognuno duplicava un canonico numerato (due ADR "accepted" per la stessa decisione).

- Portata nel canonico la sola `## Verifica` (comandi e test esistenti; il test `PackagesHaveContractsAndAdrTest` controlla i path)
  in 0002, 0003, 0004, 0005, 0006, 0007, 0008, 0011, 0012, 0013, 0018, 0020, 0022, 0037.
  In 0005 corretta l'affermazione falsa "fallisce se un ADR ha numero nel nome" (il test ammette `NNNN-`).
- Non portati: `route-entrypoints-canonical-empty` (affermazioni false: `routes/empty.php` e il test esistono),
  `auth-register-*` (0021 piu' ricco), `architecture-rules-phparkitect` (rimando), Cms in 0010 (modulo assente; 0010 ha gia' il comando).
- Eliminati i 21 file; link ripuntati in 15 file Xot/Lang (solo link che risolvono a `Xot/docs/adr`); 0 link verso file eliminati.
- README: aggiunti 0042/0043/0044/0045; 0045 riscritto nelle sezioni del formato (Contesto, Driver, Alternative, Decisione, Conseguenze, Conferma, Verifica).
- Esito `PackagesHaveContractsAndAdrTest`: 0 problemi in `Xot/docs/adr` (restano errori di altri moduli, fuori scope).
  `ExportXlsSheetsByCollectionTest`: bloccato da TestDatabaseGuard (DB remoto in `.env.testing`).
- Link Notify verso i nomi non numerati (`docs/llm-wiki/index.md`, `docs/ai-agents/project-docs-index.md`): lasciati a opencode (handoff in Notify 0019).
