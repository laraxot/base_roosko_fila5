---
title: "Story BMAD e coordinamento tra agenti"
type: rule
created: 2026-12-26
updated: 2026-12-26
qmd: "bmad story coordinamento agenti handoff decisioni bmad-output docs moduli temi swarm subagent"
---

# Story BMAD e coordinamento

## Regole

- **Le story stanno nel modulo o nel tema che possiede il lavoro:** `laravel/Modules/<Modulo>/docs/stories/<NN>.<slug>.story.md`, `laravel/Themes/<Tema>/docs/stories/`. Il lavoro trasversale del prodotto va in `Modules/Roosko/docs/stories/`.
- **Mai documenti in `bmad-output/`.** Resta un archivio in sola lettura, come `docs/chat/`.
- **Una story contiene:** frontmatter (titolo, stato, date, `qmd`), obiettivo, contesto e vincoli, decisioni e risultati con riferimenti a issue e commit, dati o codice chiave, prossimo passo. È il riepilogo di passaggio da cui riparte chi arriva dopo.
- **Coordinamento, decisioni, discussioni tra agenti, checkpoint e handoff** vanno nella story owner, non in chat né in file sparsi nella radice.
- **Report, manuali e analisi** prodotti durante il lavoro vanno nel repo, nel `docs/` del modulo owner. Nessun report nella radice.
- **Lavoro in parallelo:** ambiti indipendenti per ogni agente, un solo scrittore per file. Chi coordina integra e verifica: riallinea il base e fa il commit.
- **Issue e discussioni GitHub** per ciò che si fa e si discute; la issue riporta la percentuale di avanzamento.
- **Lezioni durevoli** (un errore capito, una decisione con evidenza) si distillano in una memoria di questa wiki o del modulo owner, e si aggiornano `index.md` e `log.md`.

## Perché

Le sessioni degli agenti si interrompono: il contesto si comprime, l'ambiente viene sostituito, gli agenti si fermano. Solo ciò che è scritto nel repo sopravvive. A dicembre 2026 un ambiente sostituito ha fatto perdere ore di lavoro non committato, e la radice conteneva i report di un altro progetto, che fuorviavano chi li leggeva.
