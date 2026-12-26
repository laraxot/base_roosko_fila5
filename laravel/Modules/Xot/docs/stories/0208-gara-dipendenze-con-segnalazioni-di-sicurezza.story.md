---
created: 2026-12-04
document_type: story
updated: 2026-12-16
title: "Dipendenze con segnalazioni di sicurezza: aggiornate di patch"
status: done
date: 2026-12-02
module: Xot
related:
  - ../../../CloudStorage/docs/stories/0001-boot-classmap-google-apiclient.story.md
qmd: "composer audit filament symfony vulnerabilita lock patch dependabot issue 68 REQ-33"
---

# Dipendenze con segnalazioni di sicurezza: aggiornate di patch

## Context and Problem Statement

`composer audit --locked` segnalava 25 avvisi di sicurezza su 13 pacchetti `filament/*` e
`symfony/*`, e Dependabot e' spento sui due repo principali (laraxot/module_quaeris_fila5#68).
Come si porta il lock fuori dagli avvisi senza trascinare cambi di versione non richiesti?

## Decision Drivers

- il lock tracciato e' quello che va in produzione
- solo patch: nessun cambio di comportamento atteso
- il lock dipende dal merge-plugin: un aggiornamento fatto male toglie i `require-dev` dei moduli

## Considered Options

- `composer update` dei soli pacchetti segnalati, vincolati alla patch, con `--minimal-changes`
- `composer update` di `filament/*` e `symfony/*` senza vincoli
- aspettare Dependabot

## Decision Outcome

Chosen: **aggiornamento mirato e vincolato**, because senza vincoli `symfony/http-foundation`
saliva a 8.2.0 (minor).

### Consequences

- Good, because `composer audit --locked` non riporta piu' avvisi di sicurezza.
- Good, because cambiano 19 pacchetti, tutti di patch: Filament 5.12.0 -> 5.12.4, Symfony
  8.1.10/11 -> 8.1.12/13. Stessi 381 pacchetti, stesso `content-hash`.
- Bad, because senza Dependabot il prossimo avviso si scopre solo lanciando l'audit a mano.
- Neutral, because resta il pacchetto abbandonato `symplify/rule-doc-generator-contracts`,
  per il quale `composer audit` esce ancora con codice 1.

### Confirmation

`composer audit --locked`, confronto del lock con `HEAD` pacchetto per pacchetto e
`composer validate`, il 2026-12-02. PHPStan e test: quelli di CI sulla PR; il job Pest di CI
resta verde anche con test falliti, quindi non fa da prova.

Due trappole, se si rifa': `composer update --dry-run` mostra 93 rimozioni che non esistono (il
merge-plugin non unisce i `require-dev`), e in un worktree `coolsam/panel-modules` prende come
versione il nome del ramo se manca `COMPOSER_ROOT_VERSION=dev-dev`.

## Acceptance Criteria

- [x] Nessun avviso di sicurezza da `composer audit --locked`
- [ ] Dependabot alerts accesi su `base_quaeris_fila5` e `module_quaeris_fila5` (proprietario)
- [ ] Verificati i tre avvisi `vite` su `module_xot_fila5` (proprietario)
- [ ] Decisione su `.github/dependabot.yml` per gli aggiornamenti di versione

## Esito

Lock aggiornato. La issue resta aperta: i riquadri rimasti richiedono i permessi di
proprietario del repository.
