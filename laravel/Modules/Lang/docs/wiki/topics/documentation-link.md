---
title: "Topic documentation-link"
type: digest
status: active
qmd: "digest ceiling 100 documentation-link"
---

# Topic documentation-link

Sintesi automatica di 3 documenti (chiave `documentation-link`).

## Convenzioni per i Link nella Documentazione

_Fonte: `best-practices/documentation-link-conventions.md`_

# Convenzioni per i Link nella Documentazione

## Regole Fondamentali per i Link Markdown

### 1. Utilizzare Sempre Percorsi Relativi

I collegamenti nei file di documentazione devono **sempre** utilizzare percorsi relativi, mai percorsi assoluti.

✅ **CORRETTO**:
```markdown
[Regole Generali](../../Xot/docs/translations.md)
[Best Practices](../reference/raccolta-conoscenza.md#translation-keys-best-practices-beb0767b93)
[Regole Generali](../../xot/docs/translations.md)
[Best Practices](../reference/raccolta-conoscenza.md#translation-keys-best-practices-beb0767b93)
```

❌ **ERRATO**:
```markdown
[Regole Generali](Modules/Xot/docs/translations.md)
[Best Practices](Modules/Lang/docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](modules/xot/docs/translations.md)
[Best Practices](../reference/raccolta-conoscenza.md#translation-keys-best-practices-beb0767b93)
```

### 2. Navigazione Tra Cartelle

Per navigare nella struttura delle cartelle, utilizzare:
- `../` per salire di un livello
- `../../` per salire di due livelli
- E così via...

## Convenzioni per i Link nella Documentazione

_Fonte: `documentation-link-conventions.md`_

# Convenzioni per i Link nella Documentazione

## Collegamenti correlati
- [Composer merge plugin](composer-merge-plugin.md)

## Regole Fondamentali per i Link Markdown

### 1. Utilizzare Sempre Percorsi Relativi

I collegamenti nei file di documentazione devono **sempre** utilizzare percorsi relativi, mai percorsi assoluti.

✅ **CORRETTO**:
```markdown
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
```

❌ **ERRATO**:
```markdown
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
```

## Convenzioni per i Link nella Documentazione

_Fonte: `wiki/integrations/_da-riconciliare/documentation-link-conventions.md`_

# Convenzioni per i Link nella Documentazione

## Collegamenti correlati
- [Composer merge plugin](composer-merge-plugin.md)

## Regole Fondamentali per i Link Markdown

### 1. Utilizzare Sempre Percorsi Relativi

I collegamenti nei file di documentazione devono **sempre** utilizzare percorsi relativi, mai percorsi assoluti.

✅ **CORRETTO**:
```markdown
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
---
```

❌ **ERRATO**:
```markdown
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
