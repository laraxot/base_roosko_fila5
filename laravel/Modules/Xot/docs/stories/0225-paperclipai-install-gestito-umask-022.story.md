---
document_type: story
updated: 2026-12-16
title: "paperclipai install falliva con umask 002: installazione gestita riuscita con umask 022 solo per il comando"
status: done
date: 2026-12-11
module: Xot
decision-makers:
  - utente
related:
  - https://docs.paperclip.ing/reference/cli/installation/
qmd: "bmad story MADR paperclipai install managed umask 022 copilot unsafe permissions"
---

# paperclipai install falliva con umask 002: installazione gestita riuscita con umask 022 solo per il comando

## Context and Problem Statement

L'11 dicembre 2026 `paperclipai install` (installazione gestita della CLI Paperclip, descritta in
<https://docs.paperclip.ing/reference/cli/installation/>) usciva con exit 1 su questa macchina. Lo script
post-installazione di `@paperclipai/server` (`dist/materialize-copilot-binary.mjs:118`) rifiuta il binario di
Copilot con «Copilot executable has unsafe permissions» quando il file e' scrivibile dal gruppo o da altri
(`mode & 0o022`). In questa shell la `umask` e' `002`, quindi npm estrae i file `775`. L'installazione globale in
`/usr/local` (fatta da root, `umask 022`) ha tutti i file `755` e passava. Come si ottiene l'installazione gestita
senza indebolire il controllo del pacchetto e senza cambiare la `umask` della macchina?

## Decision Drivers

- Il controllo e' una difesa voluta del pacchetto: non si patcha, non si aggira, non si disattiva.
- La `umask 002` e' la scelta del sistema (gruppo privato per utente): git, PHP e i worktree delle corsie
  dipendono da file scrivibili dal gruppo.
- L'installazione gestita non usa `sudo` e sta in `~/.paperclip/cli` e `~/.local/bin`.
- `~/.profile` e `~/.zshrc` contengono gia' variabili d'ambiente della macchina: non si toccano per un tool.

## Considered Options

- `chmod` dei file del payload dopo l'estrazione.
- `umask 022` globale nel profilo della shell.
- `( umask 022; paperclipai install )`, solo per quel comando.
- Tenere solo l'installazione globale in `/usr/local`.

## Decision Outcome

Chosen option: "`umask 022` in una subshell, solo per il comando di installazione", because lascia intatto il
controllo del pacchetto, non cambia la `umask` ne' i file di configurazione della shell, e si ripete identico a
ogni nuova estrazione di un payload.

### Consequences

- Good, because l'installazione gestita e' presente e verificata (versione `2026.1207.0`), con aggiornamento e
  rollback del suo store; lo shim in `~/.local/bin` precede `/usr/local/bin` nel `PATH`.
- Bad, because ogni installazione o aggiornamento che estrae un nuovo payload ha lo stesso problema e va lanciato
  con la stessa subshell. Per `paperclipai update` e' una previsione, non provata.
- Neutral, because restano due copie della stessa versione (la globale di root e la gestita); la globale non e'
  stata toccata.

### Confirmation

Eseguito, con esito:

- primo tentativo, exit 1: `npm error Error: Copilot executable has unsafe permissions`;
- `umask` in questa shell = `002`; il sorgente (righe 108-122 di `materialize-copilot-binary.mjs`) controlla
  `(mode & 0o111) === 0` o `(mode & 0o022) !== 0`; i file `copilot` dell'installazione globale sono `755`;
- secondo tentativo con `( umask 022; paperclipai install )`: exit 0, «Installed paperclipai 2026.1207.0 (latest)»;
- `~/.local/bin/paperclipai --version` -> `2026.1207.0 (managed npm latest; payload ...)`, exit 0;
  `install.json` con `schemaVersion 1` e `previous: []`; i file `copilot` del payload gestito sono `755`;
- nessun riferimento a Paperclip in `~/.bashrc`, `~/.zshrc`, `~/.profile`.

Non eseguito: `paperclipai onboard`, `run`, `update`, `doctor`; nessun server avviato, nessun dato in
`~/.paperclip` oltre allo store della CLI. Un tentativo precedente (09:43, autore non identificato) aveva lasciato
`.managed-install` e una cartella `installs/npm` vuota: stessa causa probabile, non verificata.

## Acceptance Criteria

- [x] `paperclipai install` esce con 0.
- [x] `~/.local/bin/paperclipai --version` riporta la versione gestita.
- [x] Lo shim gestito precede il binario globale nel `PATH`.
- [x] Nessun file di configurazione della shell e' stato modificato.
- [ ] `paperclipai update` provato con la stessa subshell (rinviato: nessuna versione piu' nuova da installare).

## Esito

Installazione gestita `paperclipai 2026.1207.0` funzionante. Pest: non applicabile (nessun codice del repository).
PHPStan: non applicabile (solo documentazione). Sprint: nessuna voce, il lavoro non appartiene a un modulo.
