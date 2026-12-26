---
document_type: story
updated: 2026-12-16
title: "Marcatori di conflitto del merge 'first' su laraxot/dev: ripristino dal lato remoto"
status: done
date: 2026-12-03
module: Notify
related:
  - 0110-resolve-contract-interface-conflict.story.md
  - 0123-resolve-contract-interface-conflict.story.md
qmd: "notify merge first conflict markers unrelated histories NotifyServiceProvider syntax error Interface Contract"
---

# Marcatori di conflitto del merge "first": ripristino dal lato laraxot/dev

## Context and Problem Statement

Il commit `26bcfb5c3` ("first", 3/12 15:36) unisce due storie senza antenato comune (`4f8547c6b` e `cfc996388`) e ha
committato i marcatori di conflitto in 52 file, gia' su `laraxot/dev`. L'applicazione non partiva (errore di sintassi in
`NotifyServiceProvider.php`). Da quale lato si ripristina senza perdere lavoro?

## Decision Drivers

- Solo in avanti: niente reset ne' riscrittura della storia.
- Il lato remoto e' piu' recente e toglie la precompilazione della password SMTP (laraxot/base_quaeris_fila5#284).
- Nessuna regola di `.gitignore` e nessun comportamento presente solo nel lato locale deve sparire.

## Considered Options

- Riprendere ogni file in conflitto da `cfc996388` (lato remoto).
- Riprenderli da `4f8547c6b` (lato locale, quello che la root conteneva prima del sync).
- Risolvere a mano i 93 blocchi.

## Decision Outcome

Chosen: **lato remoto (`cfc996388`), file intero**, because le differenze sono rinomine `*Interface` -> `*Contract`
(ADR Xot 0046), correzioni di lang e la correzione di sicurezza; le regole `.gitignore` locali sono un sottoinsieme.

Rimosse le tre interfacce `*Interface` rimaste per l'unione delle due storie (stesso codice dei `*Contract`, vietate da
`ContractsUseContractSuffixTest`). Nel test del provider il mock di `Mail` ora accetta `extend()`: il provider registra il
transport `mailjet` quando `symfony/mailjet-mailer` e' installato.

### Consequences

- Good, because l'app torna ad avviarsi e il remoto condiviso torna sintatticamente valido.
- Bad, because `docs/00-index.md` resta con i marcatori: ha un lock di Codex (merge-collision-cleanup) non rilasciato.

### Confirmation

`php artisan --version` risponde; PHPStan (level max) sui PHP ripristinati: 0 errori; Pest `Unit/Contracts`,
`Unit/Providers`, `Unit/Actions/Telegram`, `Unit/Actions/WhatsApp` verdi.

## Acceptance Criteria

- [x] Nessun marcatore di conflitto nei file non bloccati.
- [x] L'applicazione si avvia.
- [ ] `docs/00-index.md` ripristinato da chi detiene il lock.
