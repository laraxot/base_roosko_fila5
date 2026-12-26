---
title: "Risoluzione conflitti git - modulo User"
type: concept
module: User
tags: [git, conflicts, merge, lessons]
created: 2026-07-14
updated: 2026-12-02
qmd: "user git conflitti merge risoluzione marker lezioni passwordresetwidget traduzioni forward-only"
related:
  - "./stories/user-nested-conflict-marker-cleanup.story.md"
  - "./wiki/integrations/git-consolidated.md"
  - "../../../../bashscripts/ai/wiki/rules/git-conflicts-merge.md"
---

# Risoluzione conflitti git - modulo User

Pagina unica sui conflitti git del modulo User. La cronaca dei singoli merge
(chi, quando, quali file) non sta qui: è in git (`git log -p`, `git show <merge>`).
Le 13 copie storiche di questa pagina (suffissi `-`, `-27`, data, `-conflict*`,
`-local-swarm-backup`, `.deprecated`, `conflict*resolution*passwordresetwidget*`,
`conflict*resolution*report*`) sono state rimosse: vedi story
`stories/0237-docs-conflicts-consolidation.story.md`.

## Come si risolve un conflitto qui

1. Trovare i marker senza scriverli letterali: `rg -n '^(<{7}|={7}|>{7})( |$)' app resources lang docs`.
2. Confrontare le versioni: `git show :1:<file>` (base), `:2:` (nostra), `:3:` (loro);
   per un merge già committato confrontare i due genitori (`git diff <merge>^1 <merge>^2 -- <file>`).
3. Scegliere per architettura, non per data: classi base Xot (`XotBaseWidget`,
   `XotBaseResource`), namespace view `user::`, niente `->label()` hardcoded.
4. Verificare: `php -l`, PHPStan sul modulo, Pest sul test owner.
5. Forward-only: mai `reset --hard`, `checkout -- <dir>`, rebase o force; si corregge con un commit nuovo.

## Lezioni dai merge passati (2025)

- **PasswordResetWidget, `error_display`**: la versione HEAD aggiungeva un
  `Placeholder` che concatenava `Session::get('error')` in un `HtmlString` senza escape
  (XSS) e con `->label('')`. Il componente non esiste più nel codice attuale; se torna,
  escape con `e()` e niente label hardcoded.
- **Traduzioni `lang/it/auth.php`**: tenere sia chiavi piatte sia una copia `_structured`
  duplica le chiavi. Si sceglie la struttura espansa delle regole traduzioni, non entrambe.
- **`declare(strict_types=1);`**: subito dopo `<?php`, prima di qualsiasi docblock.
- **Copie di doc dopo un merge**: i file `nome-1.md`, `nome-.md`, `nome-<hash>.md`,
  `*-local-swarm-backup.md` sono residui del sync; si fondono nel canonico e si
  rimuovono (git è lo storico, niente cartelle archivio).
