# domain-15

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/rules/INDEX.md`

---
title: "Rules Index"
type: index
created: 2026-05-11
updated: 2026-07-08
tags: [rules, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
---

# Rules Index

Le Rules progettuali vivono qui, nel wiki del Module **User**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

## Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Rules wiki pertinente

## Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Rules specifica | `Read ../rules/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

## Note

- La sorgente di verita' per le Rules e' sempre il wiki locale
- Non embeddare Rules nei prompt di avvio
- Per Rules globali, consulta il [wiki root](../../docs/wiki/rules/index.md)

- Per Rules globali, consulta il [wiki root](../../docs/wiki/rules/index.md)

## Rules ricorrenti

| Rule | Scopo |
|------|-------|
| [module-commit-push-after-change](domain-09.md#module-commit-push-after-change-a7b5931953) | Commit e push dal repo modulo dopo ogni modifica |

## Aggiungere una Nuova RULES

1. Crea `../rules/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Rules e' ricorrente
4. Committa: `docs: add rules <nome>`



---

## Fonte: `docs/wiki/rules/can-comment-retired-wrong-placement.md`

---
title: "CanComment ritirato — placement errato"
type: rule
module: User
tags: [can-comment, models-contracts, retired, boundary]
created: 2026-06-10
updated: 2026-06-18
qmd: "User CanComment Comment module dependency retired BaseUser no comment"
issues:
discussions:
related:
  - "./agent-confidence-protocol.md"
  - "./frontend-stack-canonical.md"
  - "./header-auth-flow.md"
  - "./header-design-colors.md"
  - "./module-commit-push-after-change.md"
  - "./navigation-properties.md"
  - "./no-filament-labels.md"
  - "./no-notifications-migration-in-user-module.md"
---

# CanComment — non più in User

`CanComment` era capability **solo Model** ma finì in `app/Contracts/` — viola [models-contracts-placement](../../../../../../docs/wiki/rules/models-contracts-placement.md).

- Ritirato: `app/Contracts/CanComment.php` → `app/Contracts/CanComment.php.old`
- Precedente archivio: `app/Models/Contracts/CanComment.php.old`
- Nessuna SSOT attiva in `User`: il modulo identity non espone contratti o trait di Comment.
- `BaseUser` non deve implementare `CanComment` né usare trait/comment relations di moduli opzionali.

## Verifica

- `grep -rn "Modules\\\\Comment" laravel/Modules/User/app/` → 0 risultati
- `grep -rn "CanComment" laravel/Modules/User/app/` → 0 risultati (solo `.old` archived)
- Test `NoCommentModuleDependencyTest.php` passa

Non reintrodurre alias attivi in User.
