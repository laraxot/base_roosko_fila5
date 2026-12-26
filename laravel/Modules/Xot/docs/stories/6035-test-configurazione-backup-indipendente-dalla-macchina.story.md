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
