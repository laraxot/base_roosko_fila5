---
document_type: story
updated: 2026-12-16
title: "ADR e story adottano MADR 4.0.0, con template ripristinato e gate Pest"
status: done
date: 2026-12-09
module: Xot
epic: docs-governance
decision-makers: [utente, claude-opus-5.5]
consulted: [adr.github.io/madr]
informed: [tutti i moduli e temi]
related:
  - ../adr/0049-adopt-madr-4.md
  - ../adr/0039-bmad-stories-use-madr.md
  - ../adr/0000-template.md
  - ./0000-template.story.md
  - ../../tests/Unit/Docs/AdrsAreMadrFormatTest.php
qmd: "story 0187 MADR 4.0.0 adozione ADR template 0000 ripristinato gate AdrsAreMadrFormatTest status superseded by ADR-NNNN debito story legacy"
---

# ADR e story adottano MADR 4.0.0, con template ripristinato e gate Pest

## Context and Problem Statement

L'utente chiede (2026-12-09) di studiare <https://adr.github.io/madr/> e adottarlo sempre. Misura sul codice: 108 ADR numerati, 89 con intestazioni italiane (regola 2 di ADR 0039), 13 MADR inglese, 6 fuori formato; `Xot/docs/adr/0000-template.md`, citato da 38 file, cancellato dal sync `17d66330da`; nessun test sul corpo degli ADR. Come si rende MADR 4.0.0 lo standard unico e verificabile senza riscritture di massa?

## Decision Drivers

* Standard pubblico alla lettera (MADR 4.0.0, 2024-09-17).
* Stessa grammatica per ADR e story.
* Gate meccanico con ratchet, nessuna riscrittura di massa.

## Considered Options

* ADR 0049 + template MADR 4.0.0 + gate Pest con debito congelato
* Migrare subito tutti gli 89 ADR italiani
* Solo documentazione, senza gate

## Decision Outcome

Chosen option: "ADR 0049 + template MADR 4.0.0 + gate Pest con debito congelato", because fissa lo standard per tutto il nuovo, rende il debito misurabile e rispetta la regola boy-scout.

### Consequences

* Good, because ogni ADR nuovo è verificato da Pest (sezioni, `Chosen option`, status MADR).
* Good, because il gate ha già trovato uno status non MADR (Xot ADR 0034), corretto in `"superseded by ADR-0007"`.
* Bad, because 89 ADR italiani restano da migrare al tocco.
* Good, because i 6 ADR fuori formato sono stati convertiti in MADR 4.0.0 (secondo passo, stesso giorno) e la lista di debito del gate è stata eliminata.

### Confirmation

`cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/AdrsAreMadrFormatTest.php` → 6/6 verdi insieme a `AdrFilenamesAreNumberedTest` (sezioni, `Chosen option`, status MADR, frontmatter YAML chiuso, basename numerato).

## More Information

* Supera parzialmente ADR-0039 (regola 2: intestazioni italiane per gli ADR).
* Debito trovato e lasciato fuori perimetro: `BmadStoriesAreMadrFormatTest` fallisce con 241 story legacy non MADR (molte in `Activity`, modificate nel working tree da un altro agente); `AdrFilenamesAreNumberedTest` falliva per 26 ADR non numerati: sistemato (vedi sotto). Il sync `17d66330da` ha cancellato anche ADR Xot numerati (0014, 0023, 0028, 0031, 0033, 0035…): da verificare se intenzionale (cfr. `d7fbbd38b`).
* `Modules/Xot/docs` ha 191 `.md`, sopra il tetto 100 di ADR 0045 (debito preesistente; questo lavoro aggiunge 3 file).

## Acceptance Criteria

- [x] ADR Xot 0049 in formato MADR 4.0.0
- [x] `Xot/docs/adr/0000-template.md` ripristinato come template MADR 4.0.0 completo
- [x] Template story allineato (Chosen option, RACI, Pros and Cons / More Information)
- [x] Gate `AdrsAreMadrFormatTest.php` verde
- [x] Second brain aggiornato + `qmd update`
- [x] Sprint key `Xot/0187-adopt-madr-4` in `docs/sprint-status.yaml`

## Esito

Pest: `AdrsAreMadrFormatTest` 5 passed. PHPStan: vedi chiusura. Sprint: Xot/0187-adopt-madr-4 → done.

### Conversione dei 6 ADR fuori formato (2026-12-09)

* `laravel/Modules/Sigma/docs/adr/0001-action-names-get-not-resolve.md` e `laravel/Modules/Progressioni/docs/adr/0011-action-names-get-not-resolve.md`: MADR con contesto, opzioni ed esito; ognuno copre solo il proprio modulo e rimanda a Xot ADR 0016.
* `laravel/Modules/Ptv/docs/adr/0004-idcolumn-filament-tables.md`: tolta la rinomina `Resolves*` → `Get*`, che è un'altra decisione (Ptv ADR 0003); corretti i link `related`. Trovate 9 `TextColumn::make('id')` in Ptv, poi sostituite con `IDColumn` in 9 file: PHPStan `Modules/Ptv` OK; Pest `IDColumnAnchorTest` 3/3. `BaseSchedasTableTest` non è stato eseguito: lo blocca la guardia sul DB remoto (`10.100.200.53`).
* `laravel/Modules/Ptv/docs/adr/0007-getxlsfields-is-the-scheda-export-contract.md`: aggiunte Decision Drivers, Considered Options, `Chosen option`, Confirmation.
* `laravel/Modules/Rating/docs/adr/0005-xls-fields-grouped-by-type.md`: lo stub è stato sostituito dal contenuto originale recuperato da git (`85b64b60b7`), con status `"superseded by ADR-0003"`. Aveva lo stesso numero 0003 del successore: rinumerato `0005-xls-fields-grouped-by-type.md`. Anche `rating-morph-model-type-dual-form-permanent.md`, che non aveva numero, è diventato `0006-…`; i link sono aggiornati in 13 file.
* `laravel/Themes/Zero/docs/adr/0004-presentation-only.md`: MADR minimale; rimanda a Zero ADR 0002, che sviluppa la regola.

### ADR non numerati ricresciuti dal sync (2026-12-09)

* 23 ADR senza numero in Lang, User, Media, UI e Activity erano copie vecchie (aggiornate il 21-24/11) di ADR numerati più recenti (26/11). Li ha reintrodotti il merge `laraxot/dev` del 2026-12-02, dopo che `d7fbbd38b` li aveva già cancellati. Sono stati eliminati e i link ripuntati al gemello numerato in 18 file; i registri storici (`UI/docs/digests/aliases-removed.md`) sono rimasti invariati.
* Unico contenuto che c'era solo nella copia vecchia: la sezione Verifica di `activity-audit-is-append-oriented.md`, portata in `Activity/docs/adr/0001-activity-audit-is-append-oriented.md` sotto Conferma.
* Eliminati anche 2 stub rotti con frontmatter `---title:` non valido e numero già occupato: `Lang/docs/adr/0009-cambio-lingua-con-url-localizzato.md` e `Media/docs/adr/0006-upload-temporanei-con-percorso-scopato-e-policy.md`. Eliminato anche `Activity/docs/adr/index-2.md`, indice vecchio duplicato di `index.md`.
* Rating: `rating-morph-model-type-dual-form-permanent.md` → `0006-…`.
* Nuovo controllo nel gate: frontmatter YAML chiuso.
* **Causa radice ancora aperta:** finché i repository `laraxot/dev` dei moduli contengono le copie vecchie, il prossimo sync le riporterà. Il gate le segnalerà; la cancellazione va propagata a monte con il push dei moduli.
