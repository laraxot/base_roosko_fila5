# integrations-03

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/integrations/conflict-consolidated.md`

---
qmd: "conflict consolidated"
issues: []
discussions: []
title: "conflict — Consolidated Documentation"
module: lang
type: integration
tags: [integrations, modules, lang]
created: 2026-08-24
updated: 2026-08-24
---

# conflict — Consolidated Documentation

Consolidated from **17** individual files.

## Table of Contents

- [---](#conflict-resolution-autolabelaction)
- [---](#conflict-resolution-edit-translation-file)
- [---](#conflict-resolution-edittranslationfile-class)
- [---](#conflict-resolution-langserviceprovider)
- [---](#conflict-resolution-readtranslationfileaction)
- [---](#conflict-resolution-translation-file-syntax)
- [---](#conflict-resolution-writetranslationfileaction)
- [---](#conflict-resolution)
- [---](#conflict_resolution_autolabelaction)
- [---](#conflict_resolution_edit_translation_file)
- [---](#conflict_resolution_edittranslationfile_class)
- [---](#conflict_resolution_langserviceprovider)
- [---](#conflict_resolution_readtranslationfileaction)
- [---](#conflict_resolution_translation_file_syntax)
- [---](#conflict_resolution_writetranslationfileaction)
- [---](#conflicts-analysis)
- [---](#conflicts)

---

## conflict-resolution-autolabelaction

*Consolidated from: `conflict-resolution-autolabelaction.md`*

title: "Risoluzione Conflitto AutoLabelAction"
module: "Lang"
type: concept
tags: [links]
created: 2026-07-14
updated: 2026-07-14
qmd: "links"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto AutoLabelAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/Filament/AutoLabelAction.php` presenta conflitti Git complessi relativi a:

1. **Linea 25**: Documentazione PHPDoc completa vs incompleta
2. **Linea 49**: Logica di debug vs logica semplificata
3. **Linea 108**: Concatenazione stringhe con spazi vs senza spazi
4. **Linea 185**: Concatenazione stringhe con spazi vs senza spazi

## Analisi del Conflitto

### Conflitto 1 (Linea 25) - Documentazione PHPDoc
```php
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
     * Undocumented function.
     * return number of input added.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     *
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     */
    public function execute($component,string $type = 'label')
```

### Conflitto 2 (Linea 49) - Logica di Debug
```php
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;

           if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component){
              return true;
            }

            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\')){
                $reflection_class = new ReflectionClass($item['class']);
                if (!$reflection_class->isAbstract()) {
                    return true;
                }

            }
            return false;
```

### Conflitto 3 (Linea 108) - Concatenazione Stringhe
```php
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
            $label_tkey = $trans_key.'.steps.'.$val.'';
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key.'.fields.'.$val.'';
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key.'.actions.'.$val.'';
        }
```

## Soluzione Implementata ✅

### Criteri di Risoluzione

1. **Documentazione completa**: Preferire la documentazione dettagliata
2. **Leggibilità del codice**: Mantenere spazi nella concatenazione per leggibilità
3. **Funzionalità**: Preservare la logica di debug se utile
4. **Consistenza**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### ✅ DECISIONE FINALE: Versione HEAD (Documentazione completa + Spazi + Logica debug)

**Motivazione**:
- La documentazione completa è essenziale per la manutenibilità del codice
- Gli spazi nella concatenazione migliorano significativamente la leggibilità
- La logica di debug con controllo `execute` è utile per il troubleshooting
- Mantiene la coerenza con gli standard del progetto Laraxot PTVX
- Rispetta le regole di tipizzazione e documentazione PHPDoc

#### Strategia di Risoluzione per tutti i conflitti:
1. **Conflitto PHPDoc**: Mantenere documentazione completa HEAD
2. **Conflitto logica debug**: Mantenere versione HEAD con controllo `execute`
3. **Conflitto concatenazione**: Mantenere spazi per leggibilità (HEAD)
4. **Conflitto formattazione**: Uniformare indentazione e spazi

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto 1)
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
     * Undocumented function.
     * return number of input added.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     *
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     */
    public function execute($component,string $type = 'label')

// DOPO (risolto)
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
```

```php
// PRIMA (conflitto 2)
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;

           if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component){
              return true;
            }

            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\')){
                $reflection_class = new ReflectionClass($item['class']);
                if (!$reflection_class->isAbstract()) {
                    return true;
                }

            }
            return false;

// DOPO (risolto)
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;
```

```php
// PRIMA (conflitto 3)
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
            $label_tkey = $trans_key.'.steps.'.$val.'';
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key.'.fields.'.$val.'';
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key.'.actions.'.$val.'';
        }

// DOPO (risolto)
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
```

## Giustificazione Tecnica

### Perché la versione HEAD?

1. **Documentazione Completa**: Essenziale per la manutenibilità del codice
2. **Leggibilità**: Gli spazi nella concatenazione rendono il codice più leggibile
3. **Debug Utile**: La logica di debug può essere utile per troubleshooting
4. **Consistenza**: Mantiene gli standard del progetto

### Impatto

- ✅ Miglioramento della documentazione
- ✅ Aumento della leggibilità del codice
- ✅ Mantenimento della funzionalità di debug
- ✅ Consistenza con gli standard del progetto

## Collegamenti Correlati

- [Filament Translations](domain-25.md#filament-translations-75ae805fd0)
- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)

## Note per Sviluppatori Futuri

1. **Documentazione**: Mantenere sempre documentazione completa e dettagliata
2. **Leggibilità**: Utilizzare spazi nella concatenazione per migliorare la leggibilità
3. **Debug**: Preservare la logica di debug quando utile
4. **Consistenza**: Seguire sempre gli standard del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/Filament/AutoLabelAction.php`
- **Tipo Conflitto**: Documentazione e formattazione codice
- **Scelta**: Versione HEAD (documentazione completa + spazi)
# Risoluzione Conflitto AutoLabelAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/Filament/AutoLabelAction.php` presenta conflitti Git complessi relativi a:

1. **Linea 25**: Documentazione PHPDoc completa vs incompleta
2. **Linea 49**: Logica di debug vs logica semplificata
3. **Linea 108**: Concatenazione stringhe con spazi vs senza spazi
4. **Linea 185**: Concatenazione stringhe con spazi vs senza spazi

## Analisi del Conflitto

### Conflitto 1 (Linea 25) - Documentazione PHPDoc
```php
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
     * Undocumented function.
     * return number of input added.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     *
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     */
    public function execute($component,string $type = 'label')
```

### Conflitto 2 (Linea 49) - Logica di Debug
```php
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;

           if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component){
              return true;
            }

            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\')){
                $reflection_class = new ReflectionClass($item['class']);
                if (!$reflection_class->isAbstract()) {
                    return true;
                }

            }
            return false;
```

### Conflitto 3 (Linea 108) - Concatenazione Stringhe
```php
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
            $label_tkey = $trans_key.'.steps.'.$val.'';
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key.'.fields.'.$val.'';
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key.'.actions.'.$val.'';
        }
```

## Soluzione Implementata ✅

### Criteri di Risoluzione

1. **Documentazione completa**: Preferire la documentazione dettagliata
2. **Leggibilità del codice**: Mantenere spazi nella concatenazione per leggibilità
3. **Funzionalità**: Preservare la logica di debug se utile
4. **Consistenza**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### ✅ DECISIONE FINALE: Versione HEAD (Documentazione completa + Spazi + Logica debug)

**Motivazione**:
- La documentazione completa è essenziale per la manutenibilità del codice
- Gli spazi nella concatenazione migliorano significativamente la leggibilità
- La logica di debug con controllo `execute` è utile per il troubleshooting
- Mantiene la coerenza con gli standard del progetto Laraxot PTVX
- Rispetta le regole di tipizzazione e documentazione PHPDoc

#### Strategia di Risoluzione per tutti i conflitti:
1. **Conflitto PHPDoc**: Mantenere documentazione completa HEAD
2. **Conflitto logica debug**: Mantenere versione HEAD con controllo `execute`
3. **Conflitto concatenazione**: Mantenere spazi per leggibilità (HEAD)
4. **Conflitto formattazione**: Uniformare indentazione e spazi

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto 1)
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
     * Undocumented function.
     * return number of input added.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     *
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     */
    public function execute($component,string $type = 'label')

// DOPO (risolto)
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
```

```php
// PRIMA (conflitto 2)
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;

           if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component){
              return true;
            }

            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\')){
                $reflection_class = new ReflectionClass($item['class']);
                if (!$reflection_class->isAbstract()) {
                    return true;
                }

            }
            return false;

// DOPO (risolto)
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;
```

```php
// PRIMA (conflitto 3)
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
            $label_tkey = $trans_key.'.steps.'.$val.'';
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key.'.fields.'.$val.'';
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key.'.actions.'.$val.'';
        }

// DOPO (risolto)
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
```

## Giustificazione Tecnica

### Perché la versione HEAD?

1. **Documentazione Completa**: Essenziale per la manutenibilità del codice
2. **Leggibilità**: Gli spazi nella concatenazione rendono il codice più leggibile
3. **Debug Utile**: La logica di debug può essere utile per troubleshooting
4. **Consistenza**: Mantiene gli standard del progetto

### Impatto

- ✅ Miglioramento della documentazione
- ✅ Aumento della leggibilità del codice
- ✅ Mantenimento della funzionalità di debug
- ✅ Consistenza con gli standard del progetto

## Collegamenti Correlati

- [Filament Translations](domain-25.md#filament-translations-75ae805fd0)
- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)

## Note per Sviluppatori Futuri

1. **Documentazione**: Mantenere sempre documentazione completa e dettagliata
2. **Leggibilità**: Utilizzare spazi nella concatenazione per migliorare la leggibilità
3. **Debug**: Preservare la logica di debug quando utile
4. **Consistenza**: Seguire sempre gli standard del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/Filament/AutoLabelAction.php`
- **Tipo Conflitto**: Documentazione e formattazione codice
- **Scelta**: Versione HEAD (documentazione completa + spazi)

---

## conflict-resolution-edit-translation-file

*Consolidated from: `conflict-resolution-edit-translation-file.md`*

title: "Risoluzione Conflitto edit_translation_file.php"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto edit_translation_file.php

## Problema Identificato

Il file `Modules/Lang/lang/it/edit_translation_file.php` presenta un conflitto Git semplice:

**Linea 2**: Dichiarazione `declare(strict_types=1);` vs nessuna dichiarazione

## Analisi del Conflitto

### Conflitto (Linea 2) - Dichiarazione Strict Types
```php
declare(strict_types=1);

return [
return [
```

**Problema**: Differenza nella presenza della dichiarazione `declare(strict_types=1);`

## Soluzione Implementata

### Criteri di Risoluzione

1. **Standard PHP**: Utilizzare `declare(strict_types=1);` per type safety
2. **Consistenza**: Mantenere coerenza con altri file PHP del progetto
3. **Best Practices**: Seguire le convenzioni moderne di PHP
4. **Manutenibilità**: Migliorare la robustezza del codice

### Risoluzione Applicata

#### Scelta: Versione HEAD (con declare strict_types)

**Motivazione**:
- `declare(strict_types=1);` è una best practice moderna di PHP
- Migliora la type safety del codice
- È coerente con gli standard del progetto
- Previene errori di tipo a runtime

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
declare(strict_types=1);

return [
return [

// DOPO (risolto)
declare(strict_types=1);

return [
```

## Giustificazione Tecnica

### Perché `declare(strict_types=1);`?

1. **Type Safety**: Previene conversioni automatiche di tipo che potrebbero causare bug
2. **Standard Moderno**: È una best practice raccomandata per PHP 7+
3. **Consistenza**: Mantiene coerenza con altri file del progetto
4. **Debugging**: Aiuta a identificare errori di tipo più rapidamente

### Impatto

- ✅ Miglioramento della type safety
- ✅ Conformità agli standard PHP moderni
- ✅ Consistenza con il resto del progetto
- ✅ Prevenzione di errori di tipo

## Collegamenti Correlati

- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [PHP Strict Types](../php-strict-types.md)
- [Translation File Management](domain-21.md#translation-file-management-46c01bb943)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)

## Note per Sviluppatori Futuri

1. **Strict Types**: Utilizzare sempre `declare(strict_types=1);` nei file PHP
2. **Consistenza**: Mantenere coerenza con gli standard del progetto
3. **Type Safety**: Preferire sempre la type safety quando possibile
4. **Best Practices**: Seguire le convenzioni moderne di PHP

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `lang/it/edit_translation_file.php`
- **Tipo Conflitto**: Dichiarazione PHP
- **Scelta**: Versione HEAD (con declare strict_types)
# Risoluzione Conflitto edit_translation_file.php

## Problema Identificato

Il file `Modules/Lang/lang/it/edit_translation_file.php` presenta un conflitto Git semplice:

**Linea 2**: Dichiarazione `declare(strict_types=1);` vs nessuna dichiarazione

## Analisi del Conflitto

### Conflitto (Linea 2) - Dichiarazione Strict Types
```php
declare(strict_types=1);

return [
return [
```

**Problema**: Differenza nella presenza della dichiarazione `declare(strict_types=1);`

## Soluzione Implementata

### Criteri di Risoluzione

1. **Standard PHP**: Utilizzare `declare(strict_types=1);` per type safety
2. **Consistenza**: Mantenere coerenza con altri file PHP del progetto
3. **Best Practices**: Seguire le convenzioni moderne di PHP
4. **Manutenibilità**: Migliorare la robustezza del codice

### Risoluzione Applicata

#### Scelta: Versione HEAD (con declare strict_types)

**Motivazione**:
- `declare(strict_types=1);` è una best practice moderna di PHP
- Migliora la type safety del codice
- È coerente con gli standard del progetto
- Previene errori di tipo a runtime

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
declare(strict_types=1);

return [
return [

// DOPO (risolto)
declare(strict_types=1);

return [
```

## Giustificazione Tecnica

### Perché `declare(strict_types=1);`?

1. **Type Safety**: Previene conversioni automatiche di tipo che potrebbero causare bug
2. **Standard Moderno**: È una best practice raccomandata per PHP 7+
3. **Consistenza**: Mantiene coerenza con altri file del progetto
4. **Debugging**: Aiuta a identificare errori di tipo più rapidamente

### Impatto

- ✅ Miglioramento della type safety
- ✅ Conformità agli standard PHP moderni
- ✅ Consistenza con il resto del progetto
- ✅ Prevenzione di errori di tipo

## Collegamenti Correlati

- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [PHP Strict Types](../php-strict-types.md)
- [Translation File Management](domain-21.md#translation-file-management-46c01bb943)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)

## Note per Sviluppatori Futuri

1. **Strict Types**: Utilizzare sempre `declare(strict_types=1);` nei file PHP
2. **Consistenza**: Mantenere coerenza con gli standard del progetto
3. **Type Safety**: Preferire sempre la type safety quando possibile
4. **Best Practices**: Seguire le convenzioni moderne di PHP

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `lang/it/edit_translation_file.php`
- **Tipo Conflitto**: Dichiarazione PHP
- **Scelta**: Versione HEAD (con declare strict_types)

---

## conflict-resolution-edittranslationfile-class

*Consolidated from: `conflict-resolution-edittranslationfile-class.md`*

title: "Risoluzione Conflitto EditTranslationFile.php (Classe)"
module: "Lang"
type: concept
tags: [links01]
created: 2026-07-14
updated: 2026-07-14
qmd: "links01"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto EditTranslationFile.php (Classe)

## Problema Identificato

Il file `Modules/Lang/app/Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php` presenta conflitti Git relativi a:

1. **Linea 38-39**: Logica di salvataggio semplificata vs logica con gestione errori
2. **Linea 71**: Metodo afterSave con logica diversa

## Analisi del Conflitto

### Conflitto 1 (Linea 38-39) - Logica di Salvataggio

```php
        /** @phpstan-ignore argument.type, property.nonObject */
        app(SaveTransAction::class)->execute($this->record->key,$data['content']);
        /*
        // Salva le traduzioni nel file
        try {
            $this->record->saveTranslations($data['content']);

            Notification::make()
                ->title('Traduzioni salvate con successo')
                ->success()
                ->send();

        } catch (\Exception $e) {
            Notification::make()
                ->title('Errore durante il salvataggio')
                ->body($e->getMessage())
                ->danger()
                ->send();

            // Previeni il salvataggio se c'è un errore
            $this->halt();
        }
        */
        /** @phpstan-ignore-next-line */
        app(SaveTransAction::class)->execute($this->record->key,$data['content']);
        //dddx(['record'=>$this->record,'data'=>$data]);
```

## Soluzione Implementata ✅

### Criteri di Risoluzione

1. **Semplicità**: Preferire logica semplice e funzionante
2. **Consistenza**: Mantenere coerenza con il pattern SaveTransAction
3. **PHPStan Compliance**: Mantenere annotazioni per analisi statica
4. **Funzionalità**: Preservare la logica che funziona attualmente

### Risoluzione Applicata

#### ✅ DECISIONE FINALE: Versione HEAD (Logica semplificata con SaveTransAction)

**Motivazione**:
- La logica HEAD è più semplice e diretta
- Utilizza il pattern consolidato SaveTransAction
- Ha annotazioni PHPStan corrette per type safety
- Evita duplicazione di logica (le notifiche sono gestite altrove)
- È coerente con il resto del sistema di traduzioni

#### Strategia di Risoluzione:
1. **Conflitto mutateFormDataBeforeSave**: Mantenere versione HEAD semplificata
2. **Conflitto afterSave**: Mantenere versione HEAD se presente
3. **Annotazioni PHPStan**: Mantenere per compliance statica
4. **Codice commentato**: Rimuovere per pulizia

## Giustificazione Tecnica

### Perché la versione HEAD?

1. **Pattern Consistency**: Usa SaveTransAction come resto del sistema
2. **Separation of Concerns**: Le notifiche sono gestite dal SaveTransAction
3. **PHPStan Compliance**: Mantiene annotazioni necessarie
4. **Maintainability**: Codice più semplice e manutenibile
5. **Error Handling**: Delegato al SaveTransAction che lo gestisce meglio

### Impatto

- ✅ Mantiene funzionalità esistente
- ✅ Migliora consistenza del codice
- ✅ Riduce complessità
- ✅ Mantiene compliance PHPStan

## Collegamenti

- [conflict-resolution-autolabelaction.md](domain-08.md#conflict-resolution-autolabelaction-baa1f111d3)
- [conflict-resolution-edit-translation-file.md](domain-16.md#conflict-resolution-edit-translation-file-d051e2dad8)
*Ultimo aggiornamento: 29 luglio 2025*
- [Modules/Lang/docs/](../../docs/)
- [Modules/Lang/docs/](../docs/)
- [Modules/Lang/docs/](../docs/)
- [Modules/Lang/docs/](../docs/)
- [Modules/Lang/docs/](../docs/)
*Ultimo aggiornamento: 29 luglio 2025*
- [Modules/Lang/docs/](../../docs/)

*Ultimo aggiornamento: 29 luglio 2025*
# Risoluzione Conflitto EditTranslationFile.php (Classe)

## Problema Identificato

Il file `Modules/Lang/app/Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php` presenta conflitti Git relativi a:

1. **Linea 38-39**: Logica di salvataggio semplificata vs logica con gestione errori
2. **Linea 71**: Metodo afterSave con logica diversa

## Analisi del Conflitto

### Conflitto 1 (Linea 38-39) - Logica di Salvataggio

```php
        /** @phpstan-ignore argument.type, property.nonObject */
        app(SaveTransAction::class)->execute($this->record->key,$data['content']);
        /*
        // Salva le traduzioni nel file
        try {
            $this->record->saveTranslations($data['content']);

            Notification::make()
                ->title('Traduzioni salvate con successo')
                ->success()
                ->send();

        } catch (\Exception $e) {
            Notification::make()
                ->title('Errore durante il salvataggio')
                ->body($e->getMessage())
                ->danger()
                ->send();

            // Previeni il salvataggio se c'è un errore
            $this->halt();
        }
        */
        /** @phpstan-ignore-next-line */
        app(SaveTransAction::class)->execute($this->record->key,$data['content']);
        //dddx(['record'=>$this->record,'data'=>$data]);
```

## Soluzione Implementata ✅

### Criteri di Risoluzione

1. **Semplicità**: Preferire logica semplice e funzionante
2. **Consistenza**: Mantenere coerenza con il pattern SaveTransAction
3. **PHPStan Compliance**: Mantenere annotazioni per analisi statica
4. **Funzionalità**: Preservare la logica che funziona attualmente

### Risoluzione Applicata

#### ✅ DECISIONE FINALE: Versione HEAD (Logica semplificata con SaveTransAction)

**Motivazione**:
- La logica HEAD è più semplice e diretta
- Utilizza il pattern consolidato SaveTransAction
- Ha annotazioni PHPStan corrette per type safety
- Evita duplicazione di logica (le notifiche sono gestite altrove)
- È coerente con il resto del sistema di traduzioni

#### Strategia di Risoluzione:
1. **Conflitto mutateFormDataBeforeSave**: Mantenere versione HEAD semplificata
2. **Conflitto afterSave**: Mantenere versione HEAD se presente
3. **Annotazioni PHPStan**: Mantenere per compliance statica
4. **Codice commentato**: Rimuovere per pulizia

## Giustificazione Tecnica

### Perché la versione HEAD?

1. **Pattern Consistency**: Usa SaveTransAction come resto del sistema
2. **Separation of Concerns**: Le notifiche sono gestite dal SaveTransAction
3. **PHPStan Compliance**: Mantiene annotazioni necessarie
4. **Maintainability**: Codice più semplice e manutenibile
5. **Error Handling**: Delegato al SaveTransAction che lo gestisce meglio

### Impatto

- ✅ Mantiene funzionalità esistente
- ✅ Migliora consistenza del codice
- ✅ Riduce complessità
- ✅ Mantiene compliance PHPStan

## Collegamenti

- [conflict-resolution-autolabelaction.md](domain-08.md#conflict-resolution-autolabelaction-baa1f111d3)
- [conflict-resolution-edit-translation-file.md](domain-16.md#conflict-resolution-edit-translation-file-d051e2dad8)
*Ultimo aggiornamento: 29 luglio 2025*
- [Modules/Lang/docs/](../../docs/)

*Ultimo aggiornamento: 29 luglio 2025*
- [Modules/Lang/docs/](../docs/)
*Ultimo aggiornamento: 29 luglio 2025*
- [Modules/Lang/docs/](../docs/)

*Ultimo aggiornamento: 29 luglio 2025*
- [Modules/Lang/docs/](../docs/)

*Ultimo aggiornamento: 29 luglio 2025*
- [Modules/Lang/docs/](../../docs/)

*Ultimo aggiornamento: 29 luglio 2025*

---

## conflict-resolution-langserviceprovider

*Consolidated from: `conflict-resolution-langserviceprovider.md`*

title: "Risoluzione Conflitto LangServiceProvider"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto LangServiceProvider

## Problema Identificato

Il file `Modules/Lang/app/Providers/LangServiceProvider.php` presenta conflitti Git nelle seguenti sezioni:

1. **Linea 44**: Conflitto nella configurazione del metodo `registerFilamentLabel()`
2. **Linea 121**: Conflitto nella configurazione del componente `Step`

## Analisi del Conflitto

### Conflitto 1 (Linea 44)
```php
        $this->registerFilamentLabel();

        $this->registerFilamentLabel();
```

**Problema**: Differenza di spazi vuoti dopo la chiamata al metodo.

### Conflitto 2 (Linea 121)
```php
        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);

        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);

```

**Problema**: Differenza di spazi vuoti e formattazione del codice.

## Soluzione Implementata

### Criteri di Risoluzione

1. **Mantenere la funzionalità**: Nessuna modifica alla logica di business
2. **Standardizzazione formattazione**: Seguire le convenzioni PSR-12
3. **Rimozione spazi inutili**: Eliminare righe vuote non necessarie
4. **Consistenza**: Mantenere lo stile coerente con il resto del file

### Risoluzione Applicata

#### Conflitto 1
```php
// PRIMA (conflitto)
        $this->registerFilamentLabel();

        $this->registerFilamentLabel();

// DOPO (risolto)
        $this->registerFilamentLabel();
```

#### Conflitto 2
```php
// PRIMA (conflitto)
        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);

        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);

// DOPO (risolto)
        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);

            // ->translateLabel()
            return $component;
        });
```

## Giustificazione Tecnica

### Perché questa soluzione?

1. **PSR-12 Compliance**: La formattazione rispetta gli standard PSR-12
2. **Leggibilità**: Mantiene una spaziatura appropriata per la leggibilità
3. **Consistenza**: Coerente con il resto del file
4. **Funzionalità**: Non altera la logica di business

### Impatto

- ✅ Nessun impatto sulla funzionalità
- ✅ Miglioramento della formattazione del codice
- ✅ Conformità agli standard PSR-12
- ✅ Mantenimento della coerenza del codice

## Collegamenti Correlati

- [Lang Service Provider](domain-17.md#lang-service-provider-f93d9299c5)
- [Filament Translations](domain-25.md#filament-translations-75ae805fd0)
- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)

## Note per Sviluppatori Futuri

1. **Formattazione**: Seguire sempre gli standard PSR-12
2. **Spazi vuoti**: Evitare righe vuote non necessarie
3. **Consistenza**: Mantenere lo stile coerente in tutto il file
4. **Testing**: Verificare che la funzionalità rimanga intatta dopo la risoluzione

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Providers/LangServiceProvider.php`
- **Tipo Conflitto**: Formattazione codice
# Risoluzione Conflitto LangServiceProvider

## Problema Identificato

Il file `Modules/Lang/app/Providers/LangServiceProvider.php` presenta conflitti Git nelle seguenti sezioni:

1. **Linea 44**: Conflitto nella configurazione del metodo `registerFilamentLabel()`
2. **Linea 121**: Conflitto nella configurazione del componente `Step`

## Analisi del Conflitto

### Conflitto 1 (Linea 44)
```php
        $this->registerFilamentLabel();

        $this->registerFilamentLabel();
```

**Problema**: Differenza di spazi vuoti dopo la chiamata al metodo.

### Conflitto 2 (Linea 121)
```php
        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);

        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);

```

**Problema**: Differenza di spazi vuoti e formattazione del codice.

## Soluzione Implementata

### Criteri di Risoluzione

1. **Mantenere la funzionalità**: Nessuna modifica alla logica di business
2. **Standardizzazione formattazione**: Seguire le convenzioni PSR-12
3. **Rimozione spazi inutili**: Eliminare righe vuote non necessarie
4. **Consistenza**: Mantenere lo stile coerente con il resto del file

### Risoluzione Applicata

#### Conflitto 1
```php
// PRIMA (conflitto)
        $this->registerFilamentLabel();

        $this->registerFilamentLabel();

// DOPO (risolto)
        $this->registerFilamentLabel();
```

#### Conflitto 2
```php
// PRIMA (conflitto)
        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);

        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);

// DOPO (risolto)
        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);

            // ->translateLabel()
            return $component;
        });
```

## Giustificazione Tecnica

### Perché questa soluzione?

1. **PSR-12 Compliance**: La formattazione rispetta gli standard PSR-12
2. **Leggibilità**: Mantiene una spaziatura appropriata per la leggibilità
3. **Consistenza**: Coerente con il resto del file
4. **Funzionalità**: Non altera la logica di business

### Impatto

- ✅ Nessun impatto sulla funzionalità
- ✅ Miglioramento della formattazione del codice
- ✅ Conformità agli standard PSR-12
- ✅ Mantenimento della coerenza del codice

## Collegamenti Correlati

- [Lang Service Provider](domain-17.md#lang-service-provider-f93d9299c5)
- [Filament Translations](domain-25.md#filament-translations-75ae805fd0)
- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)

## Note per Sviluppatori Futuri

1. **Formattazione**: Seguire sempre gli standard PSR-12
2. **Spazi vuoti**: Evitare righe vuote non necessarie
3. **Consistenza**: Mantenere lo stile coerente in tutto il file
4. **Testing**: Verificare che la funzionalità rimanga intatta dopo la risoluzione

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Providers/LangServiceProvider.php`
- **Tipo Conflitto**: Formattazione codice

---

## conflict-resolution-readtranslationfileaction

*Consolidated from: `conflict-resolution-readtranslationfileaction.md`*

title: "Risoluzione Conflitto ReadTranslationFileAction"
module: "Lang"
type: concept
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto ReadTranslationFileAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/ReadTranslationFileAction.php` presenta conflitti Git relativi alla localizzazione dei messaggi di errore e commenti. I conflitti riguardano:

1. **Linea 14**: Documentazione PHPDoc in inglese vs italiano
2. **Linea 31**: Messaggi di errore in inglese vs italiano
3. **Linea 66**: Documentazione PHPDoc in inglese vs italiano
4. **Linea 88**: Documentazione PHPDoc in inglese vs italiano
5. **Linea 111**: Commenti PHPStan in inglese vs italiano

## Analisi del Conflitto

### Conflitto 1 (Linea 14) - Documentazione PHPDoc
```php
     * Read the content of a translation file.
     *
     * @param string $filePath Path to the translation file
     * @return array<string, mixed> Content of the translation file
     * @throws \Exception If the file does not exist or is not readable
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile
```

### Conflitto 2 (Linea 31) - Messaggi di Errore
```php
            throw new \Exception("Translation file not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("Translation file not readable: {$filePath}");
        }

        // Load the translation file
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("Invalid translation file: {$filePath}");
        }
        // @phpstan-ignore return.type
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */
```

## Soluzione Implementata

### Criteri di Risoluzione

1. **Consistenza con il progetto**: Il progetto utilizza italiano per la documentazione utente
2. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
3. **Leggibilità**: Mantenere commenti chiari e descrittivi
4. **Manutenibilità**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Italiana (Branch 7f8122e)

**Motivazione**:
- Il progetto PTVX utilizza italiano come lingua principale
- I messaggi di errore devono essere comprensibili agli utenti finali
- La documentazione PHPDoc in italiano è più coerente con il resto del progetto
- La sintassi PHPStan moderna è preferibile

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
     * Read the content of a translation file.
     *
     * @param string $filePath Path to the translation file
     * @return array<string, mixed> Content of the translation file
     * @throws \Exception If the file does not exist or is not readable
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile

// DOPO (risolto)
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile
```

```php
// PRIMA (conflitto)
            throw new \Exception("Translation file not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("Translation file not readable: {$filePath}");
        }

        // Load the translation file
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("Invalid translation file: {$filePath}");
        }
        // @phpstan-ignore return.type
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */

// DOPO (risolto)
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché la versione italiana?

1. **Coerenza del Progetto**: PTVX è un sistema italiano per il settore pubblico
2. **Utenti Finali**: I messaggi di errore devono essere in italiano
3. **Documentazione**: La documentazione PHPDoc in italiano è più accessibile
4. **Standard PHPStan**: Utilizzo della sintassi moderna `/** @phpstan-ignore-next-line */`

### Impatto

- ✅ Miglioramento della coerenza linguistica
- ✅ Messaggi di errore più comprensibili
- ✅ Documentazione più accessibile
- ✅ Conformità agli standard PHPStan moderni

## Collegamenti Correlati

- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)
- [Translation File Management](domain-21.md#translation-file-management-46c01bb943)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)

## Note per Sviluppatori Futuri

1. **Lingua**: Utilizzare sempre italiano per messaggi utente e documentazione
2. **PHPStan**: Preferire la sintassi `/** @phpstan-ignore-next-line */`
3. **Commenti**: Mantenere commenti chiari e descrittivi
4. **Coerenza**: Seguire le convenzioni linguistiche del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/ReadTranslationFileAction.php`
- **Tipo Conflitto**: Localizzazione e documentazione
- **Scelta**: Versione italiana (Branch 7f8122e)
# Risoluzione Conflitto ReadTranslationFileAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/ReadTranslationFileAction.php` presenta conflitti Git relativi alla localizzazione dei messaggi di errore e commenti. I conflitti riguardano:

1. **Linea 14**: Documentazione PHPDoc in inglese vs italiano
2. **Linea 31**: Messaggi di errore in inglese vs italiano
3. **Linea 66**: Documentazione PHPDoc in inglese vs italiano
4. **Linea 88**: Documentazione PHPDoc in inglese vs italiano
5. **Linea 111**: Commenti PHPStan in inglese vs italiano

## Analisi del Conflitto

### Conflitto 1 (Linea 14) - Documentazione PHPDoc
```php
     * Read the content of a translation file.
     *
     * @param string $filePath Path to the translation file
     * @return array<string, mixed> Content of the translation file
     * @throws \Exception If the file does not exist or is not readable
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile
```

### Conflitto 2 (Linea 31) - Messaggi di Errore
```php
            throw new \Exception("Translation file not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("Translation file not readable: {$filePath}");
        }

        // Load the translation file
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("Invalid translation file: {$filePath}");
        }
        // @phpstan-ignore return.type
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */
```

## Soluzione Implementata

### Criteri di Risoluzione

1. **Consistenza con il progetto**: Il progetto utilizza italiano per la documentazione utente
2. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
3. **Leggibilità**: Mantenere commenti chiari e descrittivi
4. **Manutenibilità**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Italiana (Branch 7f8122e)

**Motivazione**:
- Il progetto PTVX utilizza italiano come lingua principale
- I messaggi di errore devono essere comprensibili agli utenti finali
- La documentazione PHPDoc in italiano è più coerente con il resto del progetto
- La sintassi PHPStan moderna è preferibile

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
     * Read the content of a translation file.
     *
     * @param string $filePath Path to the translation file
     * @return array<string, mixed> Content of the translation file
     * @throws \Exception If the file does not exist or is not readable
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile

// DOPO (risolto)
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile
```

```php
// PRIMA (conflitto)
            throw new \Exception("Translation file not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("Translation file not readable: {$filePath}");
        }

        // Load the translation file
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("Invalid translation file: {$filePath}");
        }
        // @phpstan-ignore return.type
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */

// DOPO (risolto)
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché la versione italiana?

1. **Coerenza del Progetto**: PTVX è un sistema italiano per il settore pubblico
2. **Utenti Finali**: I messaggi di errore devono essere in italiano
3. **Documentazione**: La documentazione PHPDoc in italiano è più accessibile
4. **Standard PHPStan**: Utilizzo della sintassi moderna `/** @phpstan-ignore-next-line */`

### Impatto

- ✅ Miglioramento della coerenza linguistica
- ✅ Messaggi di errore più comprensibili
- ✅ Documentazione più accessibile
- ✅ Conformità agli standard PHPStan moderni

## Collegamenti Correlati

- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)
- [Translation File Management](domain-21.md#translation-file-management-46c01bb943)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)

## Note per Sviluppatori Futuri

1. **Lingua**: Utilizzare sempre italiano per messaggi utente e documentazione
2. **PHPStan**: Preferire la sintassi `/** @phpstan-ignore-next-line */`
3. **Commenti**: Mantenere commenti chiari e descrittivi
4. **Coerenza**: Seguire le convenzioni linguistiche del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/ReadTranslationFileAction.php`
- **Tipo Conflitto**: Localizzazione e documentazione
- **Scelta**: Versione italiana (Branch 7f8122e)

---

## conflict-resolution-translation-file-syntax

*Consolidated from: `conflict-resolution-translation-file-syntax.md`*

title: "Risoluzione Conflitto translation-file-syntax.md"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto translation-file-syntax.md

## Problema Identificato

Il file `Modules/Lang/docs/translation-file-syntax.md` presenta un conflitto Git nella sezione finale:

**Linea 49**: Sezione "Novità 2025: Best practice obbligatorie" vs rimozione completa

## Analisi del Conflitto

### Conflitto (Linea 49) - Sezione Best Practice 2025
```markdown

## Novità 2025: Best practice obbligatorie

- Ogni file di traduzione deve avere la sezione `validation` con messaggi specifici per i campi principali.
- Ogni azione (`actions`) deve avere almeno `label`, `success`, `error`, `tooltip` dove serve.
- Tutti i campi in `fields` devono avere almeno `label`, `placeholder`, `help` o `tooltip`.
- Non rimuovere mai chiavi esistenti: solo aggiunte o miglioramenti.
- Uniformare la struttura tra i file (navigation, fields, actions, messages, validation, statuses, priorities, types, ecc.).

## Esempio aggiornato

```php
<?php

declare(strict_types=1);

return [
    'fields' => [
        'job_id' => [
            'label' => 'Job ID',
            'placeholder' => 'Enter job ID',
            'help' => 'Unique identifier for the job',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'Import',
            'success' => 'Import completed successfully',
            'error' => 'Import failed',
            'tooltip' => 'Import jobs from file',
        ],
    ],
    'validation' => [
        'job_id_required' => 'Job ID is required.',
    ],
];
```

## ⚠️ Regola fondamentale: Non rimuovere mai chiavi dalle traduzioni

Quando si lavora sui file di traduzione, non è mai consentito rimuovere chiavi esistenti, ma solo aggiungere nuove chiavi o migliorare i valori e la struttura. Questa regola è prioritaria e va sempre rispettata in ogni intervento di refactoring o miglioramento delle traduzioni.

### Best Practice

- Non rimuovere mai chiavi esistenti: aggiungi solo nuove chiavi o migliora i valori.
```

**Problema**: Differenza tra mantenere le best practice 2025 vs rimuoverle completamente

## Soluzione Implementata

### Criteri di Risoluzione

1. **Valore della Documentazione**: Le best practice 2025 sono utili e aggiornate
2. **Completezza**: La sezione fornisce esempi pratici e regole chiare
3. **Manutenibilità**: Le regole sono importanti per la coerenza del progetto
4. **Struttura**: Mantiene la documentazione completa e aggiornata

### Risoluzione Applicata

#### Scelta: Versione HEAD (Mantenere Best Practice 2025)

**Motivazione**:
- Le best practice 2025 sono regole importanti per la coerenza del progetto
- L'esempio pratico è utile per gli sviluppatori
- La regola fondamentale sulla non rimozione delle chiavi è critica
- Mantiene la documentazione completa e aggiornata

#### Risoluzione Dettagliata

```markdown
// PRIMA (conflitto)

## Novità 2025: Best practice obbligatorie

- Ogni file di traduzione deve avere la sezione `validation` con messaggi specifici per i campi principali.
- Ogni azione (`actions`) deve avere almeno `label`, `success`, `error`, `tooltip` dove serve.
- Tutti i campi in `fields` devono avere almeno `label`, `placeholder`, `help` o `tooltip`.
- Non rimuovere mai chiavi esistenti: solo aggiunte o miglioramenti.
- Uniformare la struttura tra i file (navigation, fields, actions, messages, validation, statuses, priorities, types, ecc.).

## Esempio aggiornato

```php
<?php

declare(strict_types=1);

return [
    'fields' => [
        'job_id' => [
            'label' => 'Job ID',
            'placeholder' => 'Enter job ID',
            'help' => 'Unique identifier for the job',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'Import',
            'success' => 'Import completed successfully',
            'error' => 'Import failed',
            'tooltip' => 'Import jobs from file',
        ],
    ],
    'validation' => [
        'job_id_required' => 'Job ID is required.',
    ],
];
```

## ⚠️ Regola fondamentale: Non rimuovere mai chiavi dalle traduzioni

Quando si lavora sui file di traduzione, non è mai consentito rimuovere chiavi esistenti, ma solo aggiungere nuove chiavi o migliorare i valori e la struttura. Questa regola è prioritaria e va sempre rispettata in ogni intervento di refactoring o miglioramento delle traduzioni.

### Best Practice

- Non rimuovere mai chiavi esistenti: aggiungi solo nuove chiavi o migliora i valori.

// DOPO (risolto)
## Novità 2025: Best practice obbligatorie

- Ogni file di traduzione deve avere la sezione `validation` con messaggi specifici per i campi principali.
- Ogni azione (`actions`) deve avere almeno `label`, `success`, `error`, `tooltip` dove serve.
- Tutti i campi in `fields` devono avere almeno `label`, `placeholder`, `help` o `tooltip`.
- Non rimuovere mai chiavi esistenti: solo aggiunte o miglioramenti.
- Uniformare la struttura tra i file (navigation, fields, actions, messages, validation, statuses, priorities, types, ecc.).

## Esempio aggiornato

```php
<?php

declare(strict_types=1);

return [
    'fields' => [
        'job_id' => [
            'label' => 'Job ID',
            'placeholder' => 'Enter job ID',
            'help' => 'Unique identifier for the job',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'Import',
            'success' => 'Import completed successfully',
            'error' => 'Import failed',
            'tooltip' => 'Import jobs from file',
        ],
    ],
    'validation' => [
        'job_id_required' => 'Job ID is required.',
    ],
];
```

## ⚠️ Regola fondamentale: Non rimuovere mai chiavi dalle traduzioni

Quando si lavora sui file di traduzione, non è mai consentito rimuovere chiavi esistenti, ma solo aggiungere nuove chiavi o migliorare i valori e la struttura. Questa regola è prioritaria e va sempre rispettata in ogni intervento di refactoring o miglioramento delle traduzioni.

### Best Practice

- Non rimuovere mai chiavi esistenti: aggiungi solo nuove chiavi o migliora i valori.
```

## Giustificazione Tecnica

### Perché mantenere le best practice 2025?

1. **Completezza**: Forniscono regole chiare e aggiornate per il progetto
2. **Esempi Pratici**: L'esempio di codice è utile per gli sviluppatori
3. **Regole Critiche**: La regola sulla non rimozione delle chiavi è fondamentale
4. **Aggiornamento**: Mantiene la documentazione al passo con gli standard 2025

### Impatto

- ✅ Mantenimento delle best practice aggiornate
- ✅ Documentazione completa e utile
- ✅ Regole chiare per gli sviluppatori
- ✅ Esempi pratici per l'implementazione

## Collegamenti Correlati

- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Translation File Management](domain-21.md#translation-file-management-46c01bb943)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
- [PHP Array Configuration Best Practices](../../Xot/docs/php_array_configuration_best_practices.md)
- [PHP Array Configuration Best Practices](../../Xot/docs/php_array_configuration_best_practices.md)
- [PHP Array Configuration Best Practices](../../Xot/docs/php_array_configuration_best_practices.md)

## Note per Sviluppatori Futuri

1. **Best Practice**: Seguire sempre le regole 2025 per i file di traduzione
2. **Non Rimozione**: Mai rimuovere chiavi esistenti dalle traduzioni
3. **Struttura**: Uniformare sempre la struttura tra i file
4. **Validazione**: Includere sempre sezioni di validazione appropriate

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `docs/translation-file-syntax.md`
- **Tipo Conflitto**: Documentazione best practice
- **Scelta**: Versione HEAD (mantenere best practice 2025)
# Risoluzione Conflitto translation-file-syntax.md

## Problema Identificato

Il file `Modules/Lang/docs/translation-file-syntax.md` presenta un conflitto Git nella sezione finale:

**Linea 49**: Sezione "Novità 2025: Best practice obbligatorie" vs rimozione completa

## Analisi del Conflitto

### Conflitto (Linea 49) - Sezione Best Practice 2025
```markdown

## Novità 2025: Best practice obbligatorie

- Ogni file di traduzione deve avere la sezione `validation` con messaggi specifici per i campi principali.
- Ogni azione (`actions`) deve avere almeno `label`, `success`, `error`, `tooltip` dove serve.
- Tutti i campi in `fields` devono avere almeno `label`, `placeholder`, `help` o `tooltip`.
- Non rimuovere mai chiavi esistenti: solo aggiunte o miglioramenti.
- Uniformare la struttura tra i file (navigation, fields, actions, messages, validation, statuses, priorities, types, ecc.).

## Esempio aggiornato

```php
<?php

declare(strict_types=1);

return [
    'fields' => [
        'job_id' => [
            'label' => 'Job ID',
            'placeholder' => 'Enter job ID',
            'help' => 'Unique identifier for the job',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'Import',
            'success' => 'Import completed successfully',
            'error' => 'Import failed',
            'tooltip' => 'Import jobs from file',
        ],
    ],
    'validation' => [
        'job_id_required' => 'Job ID is required.',
    ],
];
```

## ⚠️ Regola fondamentale: Non rimuovere mai chiavi dalle traduzioni

Quando si lavora sui file di traduzione, non è mai consentito rimuovere chiavi esistenti, ma solo aggiungere nuove chiavi o migliorare i valori e la struttura. Questa regola è prioritaria e va sempre rispettata in ogni intervento di refactoring o miglioramento delle traduzioni.

### Best Practice

- Non rimuovere mai chiavi esistenti: aggiungi solo nuove chiavi o migliora i valori.
```

**Problema**: Differenza tra mantenere le best practice 2025 vs rimuoverle completamente

## Soluzione Implementata

### Criteri di Risoluzione

1. **Valore della Documentazione**: Le best practice 2025 sono utili e aggiornate
2. **Completezza**: La sezione fornisce esempi pratici e regole chiare
3. **Manutenibilità**: Le regole sono importanti per la coerenza del progetto
4. **Struttura**: Mantiene la documentazione completa e aggiornata

### Risoluzione Applicata

#### Scelta: Versione HEAD (Mantenere Best Practice 2025)

**Motivazione**:
- Le best practice 2025 sono regole importanti per la coerenza del progetto
- L'esempio pratico è utile per gli sviluppatori
- La regola fondamentale sulla non rimozione delle chiavi è critica
- Mantiene la documentazione completa e aggiornata

#### Risoluzione Dettagliata

```markdown
// PRIMA (conflitto)

## Novità 2025: Best practice obbligatorie

- Ogni file di traduzione deve avere la sezione `validation` con messaggi specifici per i campi principali.
- Ogni azione (`actions`) deve avere almeno `label`, `success`, `error`, `tooltip` dove serve.
- Tutti i campi in `fields` devono avere almeno `label`, `placeholder`, `help` o `tooltip`.
- Non rimuovere mai chiavi esistenti: solo aggiunte o miglioramenti.
- Uniformare la struttura tra i file (navigation, fields, actions, messages, validation, statuses, priorities, types, ecc.).

## Esempio aggiornato

```php
<?php

declare(strict_types=1);

return [
    'fields' => [
        'job_id' => [
            'label' => 'Job ID',
            'placeholder' => 'Enter job ID',
            'help' => 'Unique identifier for the job',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'Import',
            'success' => 'Import completed successfully',
            'error' => 'Import failed',
            'tooltip' => 'Import jobs from file',
        ],
    ],
    'validation' => [
        'job_id_required' => 'Job ID is required.',
    ],
];
```

## ⚠️ Regola fondamentale: Non rimuovere mai chiavi dalle traduzioni

Quando si lavora sui file di traduzione, non è mai consentito rimuovere chiavi esistenti, ma solo aggiungere nuove chiavi o migliorare i valori e la struttura. Questa regola è prioritaria e va sempre rispettata in ogni intervento di refactoring o miglioramento delle traduzioni.

### Best Practice

- Non rimuovere mai chiavi esistenti: aggiungi solo nuove chiavi o migliora i valori.

// DOPO (risolto)
## Novità 2025: Best practice obbligatorie

- Ogni file di traduzione deve avere la sezione `validation` con messaggi specifici per i campi principali.
- Ogni azione (`actions`) deve avere almeno `label`, `success`, `error`, `tooltip` dove serve.
- Tutti i campi in `fields` devono avere almeno `label`, `placeholder`, `help` o `tooltip`.
- Non rimuovere mai chiavi esistenti: solo aggiunte o miglioramenti.
- Uniformare la struttura tra i file (navigation, fields, actions, messages, validation, statuses, priorities, types, ecc.).

## Esempio aggiornato

```php
<?php

declare(strict_types=1);

return [
    'fields' => [
        'job_id' => [
            'label' => 'Job ID',
            'placeholder' => 'Enter job ID',
            'help' => 'Unique identifier for the job',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'Import',
            'success' => 'Import completed successfully',
            'error' => 'Import failed',
            'tooltip' => 'Import jobs from file',
        ],
    ],
    'validation' => [
        'job_id_required' => 'Job ID is required.',
    ],
];
```

## ⚠️ Regola fondamentale: Non rimuovere mai chiavi dalle traduzioni

Quando si lavora sui file di traduzione, non è mai consentito rimuovere chiavi esistenti, ma solo aggiungere nuove chiavi o migliorare i valori e la struttura. Questa regola è prioritaria e va sempre rispettata in ogni intervento di refactoring o miglioramento delle traduzioni.

### Best Practice

- Non rimuovere mai chiavi esistenti: aggiungi solo nuove chiavi o migliora i valori.
```

## Giustificazione Tecnica

### Perché mantenere le best practice 2025?

1. **Completezza**: Forniscono regole chiare e aggiornate per il progetto
2. **Esempi Pratici**: L'esempio di codice è utile per gli sviluppatori
3. **Regole Critiche**: La regola sulla non rimozione delle chiavi è fondamentale
4. **Aggiornamento**: Mantiene la documentazione al passo con gli standard 2025

### Impatto

- ✅ Mantenimento delle best practice aggiornate
- ✅ Documentazione completa e utile
- ✅ Regole chiare per gli sviluppatori
- ✅ Esempi pratici per l'implementazione

## Collegamenti Correlati

- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Translation File Management](domain-21.md#translation-file-management-46c01bb943)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
- [PHP Array Configuration Best Practices](../../Xot/docs/php_array_configuration_best_practices.md)
- [PHP Array Configuration Best Practices](../../Xot/docs/php_array_configuration_best_practices.md)
- [PHP Array Configuration Best Practices](../../Xot/docs/php_array_configuration_best_practices.md)

## Note per Sviluppatori Futuri

1. **Best Practice**: Seguire sempre le regole 2025 per i file di traduzione
2. **Non Rimozione**: Mai rimuovere chiavi esistenti dalle traduzioni
3. **Struttura**: Uniformare sempre la struttura tra i file
4. **Validazione**: Includere sempre sezioni di validazione appropriate

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `docs/translation-file-syntax.md`
- **Tipo Conflitto**: Documentazione best practice
- **Tipo Conflitto**: Documentazione best practice
- **Tipo Conflitto**: Documentazione best practice
- **Tipo Conflitto**: Documentazione best practice
- **Tipo Conflitto**: Documentazione best practice

---

## conflict-resolution-writetranslationfileaction

*Consolidated from: `conflict-resolution-writetranslationfileaction.md`*

title: "Risoluzione Conflitto WriteTranslationFileAction"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto WriteTranslationFileAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/WriteTranslationFileAction.php` presenta conflitti Git relativi a:

1. **Linea 44**: Commento in italiano vs italiano (differenza di coniugazione)
2. **Linea 119**: Commento PHPStan in formato vecchio vs nuovo

## Analisi del Conflitto

### Conflitto 1 (Linea 44) - Commento Cache
```php
        // Pulisce la cache delle traduzioni
        // Pulisci la cache delle traduzioni
```

**Problema**: Differenza di coniugazione del verbo "pulire" (pulisce vs pulisci)

### Conflitto 2 (Linea 119) - Commento PHPStan
```php
            /** @phpstan-ignore method.notFound */
            /** @phpstan-ignore-next-line */
```

**Problema**: Differenza nella sintassi del commento PHPStan

## Soluzione Implementata

### Criteri di Risoluzione

1. **Coerenza linguistica**: Mantenere la coniugazione corretta in italiano
2. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
3. **Leggibilità**: Mantenere commenti chiari e descrittivi
4. **Manutenibilità**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Branch 7f8122e

**Motivazione**:
- "Pulisci" è la forma imperativa corretta per un commento che descrive un'azione
- La sintassi PHPStan moderna è preferibile
- Mantiene coerenza con il resto del progetto

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto 1)
        // Pulisce la cache delle traduzioni
        // Pulisci la cache delle traduzioni

// DOPO (risolto)
        // Pulisci la cache delle traduzioni
```

```php
// PRIMA (conflitto 2)
            /** @phpstan-ignore method.notFound */
            /** @phpstan-ignore-next-line */

// DOPO (risolto)
            /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché "Pulisci" invece di "Pulisce"?

1. **Imperativo vs Indicativo**: Il commento descrive un'azione da eseguire, quindi l'imperativo è più appropriato
2. **Chiarezza**: "Pulisci" è più diretto e chiaro per uno sviluppatore
3. **Coerenza**: Mantiene lo stile imperativo usato in altri commenti del progetto

### Perché la sintassi PHPStan moderna?

1. **Standard Attuale**: `/** @phpstan-ignore-next-line */` è la sintassi raccomandata
2. **Precisione**: Indica esattamente quale linea ignorare
3. **Manutenibilità**: Più facile da gestire e comprendere

### Impatto

- ✅ Miglioramento della chiarezza dei commenti
- ✅ Conformità agli standard PHPStan moderni
- ✅ Coerenza linguistica del progetto
- ✅ Mantenimento della funzionalità

## Collegamenti Correlati

- [Translation File Management](domain-21.md#translation-file-management-46c01bb943)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)
- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)

## Note per Sviluppatori Futuri

1. **Commenti**: Utilizzare l'imperativo per commenti che descrivono azioni
2. **PHPStan**: Preferire sempre `/** @phpstan-ignore-next-line */`
3. **Coerenza**: Mantenere lo stile linguistico del progetto
4. **Chiarezza**: Scrivere commenti diretti e comprensibili

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/WriteTranslationFileAction.php`
- **Tipo Conflitto**: Commenti e sintassi PHPStan
- **Scelta**: Versione Branch 7f8122e (imperativo + sintassi moderna)
# Risoluzione Conflitto WriteTranslationFileAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/WriteTranslationFileAction.php` presenta conflitti Git relativi a:

1. **Linea 44**: Commento in italiano vs italiano (differenza di coniugazione)
2. **Linea 119**: Commento PHPStan in formato vecchio vs nuovo

## Analisi del Conflitto

### Conflitto 1 (Linea 44) - Commento Cache
```php
        // Pulisce la cache delle traduzioni
        // Pulisci la cache delle traduzioni
```

**Problema**: Differenza di coniugazione del verbo "pulire" (pulisce vs pulisci)

### Conflitto 2 (Linea 119) - Commento PHPStan
```php
            /** @phpstan-ignore method.notFound */
            /** @phpstan-ignore-next-line */
```

**Problema**: Differenza nella sintassi del commento PHPStan

## Soluzione Implementata

### Criteri di Risoluzione

1. **Coerenza linguistica**: Mantenere la coniugazione corretta in italiano
2. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
3. **Leggibilità**: Mantenere commenti chiari e descrittivi
4. **Manutenibilità**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Branch 7f8122e

**Motivazione**:
- "Pulisci" è la forma imperativa corretta per un commento che descrive un'azione
- La sintassi PHPStan moderna è preferibile
- Mantiene coerenza con il resto del progetto

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto 1)
        // Pulisce la cache delle traduzioni
        // Pulisci la cache delle traduzioni

// DOPO (risolto)
        // Pulisci la cache delle traduzioni
```

```php
// PRIMA (conflitto 2)
            /** @phpstan-ignore method.notFound */
            /** @phpstan-ignore-next-line */

// DOPO (risolto)
            /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché "Pulisci" invece di "Pulisce"?

1. **Imperativo vs Indicativo**: Il commento descrive un'azione da eseguire, quindi l'imperativo è più appropriato
2. **Chiarezza**: "Pulisci" è più diretto e chiaro per uno sviluppatore
3. **Coerenza**: Mantiene lo stile imperativo usato in altri commenti del progetto

### Perché la sintassi PHPStan moderna?

1. **Standard Attuale**: `/** @phpstan-ignore-next-line */` è la sintassi raccomandata
2. **Precisione**: Indica esattamente quale linea ignorare
3. **Manutenibilità**: Più facile da gestire e comprendere

### Impatto

- ✅ Miglioramento della chiarezza dei commenti
- ✅ Conformità agli standard PHPStan moderni
- ✅ Coerenza linguistica del progetto
- ✅ Mantenimento della funzionalità

## Collegamenti Correlati

- [Translation File Management](domain-21.md#translation-file-management-46c01bb943)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)
- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)

## Note per Sviluppatori Futuri

1. **Commenti**: Utilizzare l'imperativo per commenti che descrivono azioni
2. **PHPStan**: Preferire sempre `/** @phpstan-ignore-next-line */`
3. **Coerenza**: Mantenere lo stile linguistico del progetto
4. **Chiarezza**: Scrivere commenti diretti e comprensibili

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/WriteTranslationFileAction.php`
- **Tipo Conflitto**: Commenti e sintassi PHPStan
- **Scelta**: Versione Branch 7f8122e (imperativo + sintassi moderna)

---

## conflict-resolution

*Consolidated from: `conflict-resolution.md`*

title: "Conflict Resolution — Module Lang"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
---
# Conflict Resolution — Module Lang

## Summary
- **Files resolved**: 14
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## PHP Files
- database/Migrations_old/2024_03_20_000001_create_language_lines_table.php

## Documentation Files
- docs/documentation_link_conventions.md
- docs/english_translation_audit.md
- docs/integration_mc_laravel_localization.md
- docs/laravel_localization_implementation.md
- docs/laravel_localization_usage.md
- docs/nestedset-migration-best-practices.md
- docs/translation-refactor-complete-summary.md
- docs/translation_audit_completion.md
- docs/translation_completeness_audit.md
- docs/translation_errors_correction.md
- docs/translation-keys-best-practices.md
- docs/translation_keys_rules.md
- docs/translation_notify_conversion.md

## Backlinks
- [Root conflict resolution report](../../../../docs/conflict-resolution-report.md)

---

## conflict_resolution_autolabelaction

*Consolidated from: `conflict_resolution_autolabelaction.md`*

title: "Risoluzione Conflitto AutoLabelAction"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto AutoLabelAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/Filament/AutoLabelAction.php` presenta conflitti Git complessi relativi a:

1. **Linea 25**: Documentazione PHPDoc completa vs incompleta
2. **Linea 49**: Logica di debug vs logica semplificata
3. **Linea 108**: Concatenazione stringhe con spazi vs senza spazi
4. **Linea 185**: Concatenazione stringhe con spazi vs senza spazi

## Analisi del Conflitto

### Conflitto 1 (Linea 25) - Documentazione PHPDoc
```php
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
     * Undocumented function.
     * return number of input added.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     *
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     */
    public function execute($component,string $type = 'label')
```

### Conflitto 2 (Linea 49) - Logica di Debug
```php
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;
            
           if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component){
              return true;
            }

            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\')){
                $reflection_class = new ReflectionClass($item['class']);
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
                
            }
            return false;
```

### Conflitto 3 (Linea 108) - Concatenazione Stringhe
```php
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
            $label_tkey = $trans_key.'.steps.'.$val.'';
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key.'.fields.'.$val.'';
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key.'.actions.'.$val.'';
        }
```

## Soluzione Implementata ✅

### Criteri di Risoluzione

1. **Documentazione completa**: Preferire la documentazione dettagliata
2. **Leggibilità del codice**: Mantenere spazi nella concatenazione per leggibilità
3. **Funzionalità**: Preservare la logica di debug se utile
4. **Consistenza**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### ✅ DECISIONE FINALE: Versione HEAD (Documentazione completa + Spazi + Logica debug)

**Motivazione**:
- La documentazione completa è essenziale per la manutenibilità del codice
- Gli spazi nella concatenazione migliorano significativamente la leggibilità
- La logica di debug con controllo `execute` è utile per il troubleshooting
- Mantiene la coerenza con gli standard del progetto Laraxot PTVX
- Rispetta le regole di tipizzazione e documentazione PHPDoc

#### Strategia di Risoluzione per tutti i conflitti:
1. **Conflitto PHPDoc**: Mantenere documentazione completa HEAD
2. **Conflitto logica debug**: Mantenere versione HEAD con controllo `execute`
3. **Conflitto concatenazione**: Mantenere spazi per leggibilità (HEAD)
4. **Conflitto formattazione**: Uniformare indentazione e spazi

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto 1)
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
     * Undocumented function.
     * return number of input added.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     *
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     */
    public function execute($component,string $type = 'label')

// DOPO (risolto)
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
```

```php
// PRIMA (conflitto 2)
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;
            
           if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component){
              return true;
            }

            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\')){
                $reflection_class = new ReflectionClass($item['class']);
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
                
            }
            return false;

// DOPO (risolto)
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;
```

```php
// PRIMA (conflitto 3)
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
            $label_tkey = $trans_key.'.steps.'.$val.'';
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key.'.fields.'.$val.'';
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key.'.actions.'.$val.'';
        }

// DOPO (risolto)
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
```

## Giustificazione Tecnica

### Perché la versione HEAD?

1. **Documentazione Completa**: Essenziale per la manutenibilità del codice
2. **Leggibilità**: Gli spazi nella concatenazione rendono il codice più leggibile
3. **Debug Utile**: La logica di debug può essere utile per troubleshooting
4. **Consistenza**: Mantiene gli standard del progetto

### Impatto

- ✅ Miglioramento della documentazione
- ✅ Aumento della leggibilità del codice
- ✅ Mantenimento della funzionalità di debug
- ✅ Consistenza con gli standard del progetto

## Collegamenti Correlati

- [Filament Translations](domain-25.md#filament-translations-75ae805fd0)
- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)

## Note per Sviluppatori Futuri

1. **Documentazione**: Mantenere sempre documentazione completa e dettagliata
2. **Leggibilità**: Utilizzare spazi nella concatenazione per migliorare la leggibilità
3. **Debug**: Preservare la logica di debug quando utile
4. **Consistenza**: Seguire sempre gli standard del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/Filament/AutoLabelAction.php`
- **Tipo Conflitto**: Documentazione e formattazione codice
- **Scelta**: Versione HEAD (documentazione completa + spazi) 

---

## conflict_resolution_edit_translation_file

*Consolidated from: `conflict_resolution_edit_translation_file.md`*

title: "Risoluzione Conflitto edit_translation_file.php"
module: "Lang"
type: concept
tags: [guida, migrazione, step, by]
created: 2026-07-14
updated: 2026-07-14
qmd: "guida migrazione step by step"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto edit_translation_file.php

## Problema Identificato

Il file `Modules/Lang/lang/it/edit_translation_file.php` presenta un conflitto Git semplice:

**Linea 2**: Dichiarazione `declare(strict_types=1);` vs nessuna dichiarazione

## Analisi del Conflitto

### Conflitto (Linea 2) - Dichiarazione Strict Types
```php
declare(strict_types=1);

return [
return [
```

**Problema**: Differenza nella presenza della dichiarazione `declare(strict_types=1);`

## Soluzione Implementata

### Criteri di Risoluzione

1. **Standard PHP**: Utilizzare `declare(strict_types=1);` per type safety
2. **Consistenza**: Mantenere coerenza con altri file PHP del progetto
3. **Best Practices**: Seguire le convenzioni moderne di PHP
4. **Manutenibilità**: Migliorare la robustezza del codice

### Risoluzione Applicata

#### Scelta: Versione HEAD (con declare strict_types)

**Motivazione**:
- `declare(strict_types=1);` è una best practice moderna di PHP
- Migliora la type safety del codice
- È coerente con gli standard del progetto
- Previene errori di tipo a runtime

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
declare(strict_types=1);

return [
return [

// DOPO (risolto)
declare(strict_types=1);

return [
```

## Giustificazione Tecnica

### Perché `declare(strict_types=1);`?

1. **Type Safety**: Previene conversioni automatiche di tipo che potrebbero causare bug
2. **Standard Moderno**: È una best practice raccomandata per PHP 7+
3. **Consistenza**: Mantiene coerenza con altri file del progetto
4. **Debugging**: Aiuta a identificare errori di tipo più rapidamente

### Impatto

- ✅ Miglioramento della type safety
- ✅ Conformità agli standard PHP moderni
- ✅ Consistenza con il resto del progetto
- ✅ Prevenzione di errori di tipo

## Collegamenti Correlati

- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [PHP Strict Types](../php-strict-types.md)
- [Translation File Management](domain-21.md#translation-file-management-46c01bb943)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)

## Note per Sviluppatori Futuri

1. **Strict Types**: Utilizzare sempre `declare(strict_types=1);` nei file PHP
2. **Consistenza**: Mantenere coerenza con gli standard del progetto
3. **Type Safety**: Preferire sempre la type safety quando possibile
4. **Best Practices**: Seguire le convenzioni moderne di PHP

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `lang/it/edit_translation_file.php`
- **Tipo Conflitto**: Dichiarazione PHP
- **Scelta**: Versione HEAD (con declare strict_types) 

---

## conflict_resolution_edittranslationfile_class

*Consolidated from: `conflict_resolution_edittranslationfile_class.md`*

title: "Risoluzione Conflitto EditTranslationFile.php (Classe)"
module: "Lang"
type: concept
tags: [guida, migrazione, step, by]
created: 2026-07-14
updated: 2026-07-14
qmd: "guida migrazione step by step"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto EditTranslationFile.php (Classe)

## Problema Identificato

Il file `Modules/Lang/app/Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php` presenta conflitti Git relativi a:

1. **Linea 38-39**: Logica di salvataggio semplificata vs logica con gestione errori
2. **Linea 71**: Metodo afterSave con logica diversa

## Analisi del Conflitto

### Conflitto 1 (Linea 38-39) - Logica di Salvataggio

```php
        /** @phpstan-ignore argument.type, property.nonObject */
        app(SaveTransAction::class)->execute($this->record->key,$data['content']);
        /*
        // Salva le traduzioni nel file
        try {
            $this->record->saveTranslations($data['content']);
            
            Notification::make()
                ->title('Traduzioni salvate con successo')
                ->success()
                ->send();
                
        } catch (\Exception $e) {
            Notification::make()
                ->title('Errore durante il salvataggio')
                ->body($e->getMessage())
                ->danger()
                ->send();
                
            // Previeni il salvataggio se c'è un errore
            $this->halt();
        }
        */
        /** @phpstan-ignore-next-line */
        app(SaveTransAction::class)->execute($this->record->key,$data['content']);
        //dddx(['record'=>$this->record,'data'=>$data]);
```

## Soluzione Implementata ✅

### Criteri di Risoluzione

1. **Semplicità**: Preferire logica semplice e funzionante
2. **Consistenza**: Mantenere coerenza con il pattern SaveTransAction
3. **PHPStan Compliance**: Mantenere annotazioni per analisi statica
4. **Funzionalità**: Preservare la logica che funziona attualmente

### Risoluzione Applicata

#### ✅ DECISIONE FINALE: Versione HEAD (Logica semplificata con SaveTransAction)

**Motivazione**:
- La logica HEAD è più semplice e diretta
- Utilizza il pattern consolidato SaveTransAction
- Ha annotazioni PHPStan corrette per type safety
- Evita duplicazione di logica (le notifiche sono gestite altrove)
- È coerente con il resto del sistema di traduzioni

#### Strategia di Risoluzione:
1. **Conflitto mutateFormDataBeforeSave**: Mantenere versione HEAD semplificata
2. **Conflitto afterSave**: Mantenere versione HEAD se presente
3. **Annotazioni PHPStan**: Mantenere per compliance statica
4. **Codice commentato**: Rimuovere per pulizia

## Giustificazione Tecnica

### Perché la versione HEAD?

1. **Pattern Consistency**: Usa SaveTransAction come resto del sistema
2. **Separation of Concerns**: Le notifiche sono gestite dal SaveTransAction
3. **PHPStan Compliance**: Mantiene annotazioni necessarie
4. **Maintainability**: Codice più semplice e manutenibile
5. **Error Handling**: Delegato al SaveTransAction che lo gestisce meglio

### Impatto

- ✅ Mantiene funzionalità esistente
- ✅ Migliora consistenza del codice
- ✅ Riduce complessità
- ✅ Mantiene compliance PHPStan

## Collegamenti

- [conflict-resolution-autolabelaction.md](domain-08.md#conflict-resolution-autolabelaction-baa1f111d3)
- [conflict-resolution-edit-translation-file.md](domain-16.md#conflict-resolution-edit-translation-file-d051e2dad8)
- [Modules/Lang/docs/](../docs/)

*Ultimo aggiornamento: 29 luglio 2025*

---

## conflict_resolution_langserviceprovider

*Consolidated from: `conflict_resolution_langserviceprovider.md`*

title: "Risoluzione Conflitto LangServiceProvider"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto LangServiceProvider

## Problema Identificato

Il file `Modules/Lang/app/Providers/LangServiceProvider.php` presenta conflitti Git nelle seguenti sezioni:

1. **Linea 44**: Conflitto nella configurazione del metodo `registerFilamentLabel()`
2. **Linea 121**: Conflitto nella configurazione del componente `Step`

## Analisi del Conflitto

### Conflitto 1 (Linea 44)
```php
        $this->registerFilamentLabel();
        
        $this->registerFilamentLabel();
```

**Problema**: Differenza di spazi vuoti dopo la chiamata al metodo.

### Conflitto 2 (Linea 121)
```php
        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);
            
        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);

```

**Problema**: Differenza di spazi vuoti e formattazione del codice.

## Soluzione Implementata

### Criteri di Risoluzione

1. **Mantenere la funzionalità**: Nessuna modifica alla logica di business
2. **Standardizzazione formattazione**: Seguire le convenzioni PSR-12
3. **Rimozione spazi inutili**: Eliminare righe vuote non necessarie
4. **Consistenza**: Mantenere lo stile coerente con il resto del file

### Risoluzione Applicata

#### Conflitto 1
```php
// PRIMA (conflitto)
        $this->registerFilamentLabel();
        
        $this->registerFilamentLabel();

// DOPO (risolto)
        $this->registerFilamentLabel();
```

#### Conflitto 2
```php
// PRIMA (conflitto)
        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);
            
        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);


// DOPO (risolto)
        Step::configureUsing(function (Step $component) {
            $component = app(AutoLabelAction::class)->execute($component);

            // ->translateLabel()
            return $component;
        });
```

## Giustificazione Tecnica

### Perché questa soluzione?

1. **PSR-12 Compliance**: La formattazione rispetta gli standard PSR-12
2. **Leggibilità**: Mantiene una spaziatura appropriata per la leggibilità
3. **Consistenza**: Coerente con il resto del file
4. **Funzionalità**: Non altera la logica di business

### Impatto

- ✅ Nessun impatto sulla funzionalità
- ✅ Miglioramento della formattazione del codice
- ✅ Conformità agli standard PSR-12
- ✅ Mantenimento della coerenza del codice

## Collegamenti Correlati

- [Lang Service Provider](domain-17.md#lang-service-provider-f93d9299c5)
- [Filament Translations](domain-25.md#filament-translations-75ae805fd0)
- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)

## Note per Sviluppatori Futuri

1. **Formattazione**: Seguire sempre gli standard PSR-12
2. **Spazi vuoti**: Evitare righe vuote non necessarie
3. **Consistenza**: Mantenere lo stile coerente in tutto il file
4. **Testing**: Verificare che la funzionalità rimanga intatta dopo la risoluzione

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Providers/LangServiceProvider.php`
- **Tipo Conflitto**: Formattazione codice 

---

## conflict_resolution_readtranslationfileaction

*Consolidated from: `conflict_resolution_readtranslationfileaction.md`*

title: "Risoluzione Conflitto ReadTranslationFileAction"
module: "Lang"
type: concept
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto ReadTranslationFileAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/ReadTranslationFileAction.php` presenta conflitti Git relativi alla localizzazione dei messaggi di errore e commenti. I conflitti riguardano:

1. **Linea 14**: Documentazione PHPDoc in inglese vs italiano
2. **Linea 31**: Messaggi di errore in inglese vs italiano  
3. **Linea 66**: Documentazione PHPDoc in inglese vs italiano
4. **Linea 88**: Documentazione PHPDoc in inglese vs italiano
5. **Linea 111**: Commenti PHPStan in inglese vs italiano

## Analisi del Conflitto

### Conflitto 1 (Linea 14) - Documentazione PHPDoc
```php
     * Read the content of a translation file.
     *
     * @param string $filePath Path to the translation file
     * @return array<string, mixed> Content of the translation file
     * @throws \Exception If the file does not exist or is not readable
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile
```

### Conflitto 2 (Linea 31) - Messaggi di Errore
```php
            throw new \Exception("Translation file not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("Translation file not readable: {$filePath}");
        }

        // Load the translation file
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("Invalid translation file: {$filePath}");
        }
        // @phpstan-ignore return.type
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */
```

## Soluzione Implementata

### Criteri di Risoluzione

1. **Consistenza con il progetto**: Il progetto utilizza italiano per la documentazione utente
2. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
3. **Leggibilità**: Mantenere commenti chiari e descrittivi
4. **Manutenibilità**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Italiana (Branch 7f8122e)

**Motivazione**:
- Il progetto PTVX utilizza italiano come lingua principale
- I messaggi di errore devono essere comprensibili agli utenti finali
- La documentazione PHPDoc in italiano è più coerente con il resto del progetto
- La sintassi PHPStan moderna è preferibile

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
     * Read the content of a translation file.
     *
     * @param string $filePath Path to the translation file
     * @return array<string, mixed> Content of the translation file
     * @throws \Exception If the file does not exist or is not readable
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile

// DOPO (risolto)
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile
```

```php
// PRIMA (conflitto)
            throw new \Exception("Translation file not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("Translation file not readable: {$filePath}");
        }

        // Load the translation file
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("Invalid translation file: {$filePath}");
        }
        // @phpstan-ignore return.type
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */

// DOPO (risolto)
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché la versione italiana?

1. **Coerenza del Progetto**: PTVX è un sistema italiano per il settore pubblico
2. **Utenti Finali**: I messaggi di errore devono essere in italiano
3. **Documentazione**: La documentazione PHPDoc in italiano è più accessibile
4. **Standard PHPStan**: Utilizzo della sintassi moderna `/** @phpstan-ignore-next-line */`

### Impatto

- ✅ Miglioramento della coerenza linguistica
- ✅ Messaggi di errore più comprensibili
- ✅ Documentazione più accessibile
- ✅ Conformità agli standard PHPStan moderni

## Collegamenti Correlati

- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)
- [Translation File Management](domain-21.md#translation-file-management-46c01bb943)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)

## Note per Sviluppatori Futuri

1. **Lingua**: Utilizzare sempre italiano per messaggi utente e documentazione
2. **PHPStan**: Preferire la sintassi `/** @phpstan-ignore-next-line */`
3. **Commenti**: Mantenere commenti chiari e descrittivi
4. **Coerenza**: Seguire le convenzioni linguistiche del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/ReadTranslationFileAction.php`
- **Tipo Conflitto**: Localizzazione e documentazione
- **Scelta**: Versione italiana (Branch 7f8122e) 

---

## conflict_resolution_translation_file_syntax

*Consolidated from: `conflict_resolution_translation_file_syntax.md`*

title: "Risoluzione Conflitto translation-file-syntax.md"
module: "Lang"
type: concept
tags: [migrazione, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto translation-file-syntax.md

## Problema Identificato

Il file `Modules/Lang/docs/translation-file-syntax.md` presenta un conflitto Git nella sezione finale:

**Linea 49**: Sezione "Novità 2025: Best practice obbligatorie" vs rimozione completa

## Analisi del Conflitto

### Conflitto (Linea 49) - Sezione Best Practice 2025
```markdown

## Novità 2025: Best practice obbligatorie

- Ogni file di traduzione deve avere la sezione `validation` con messaggi specifici per i campi principali.
- Ogni azione (`actions`) deve avere almeno `label`, `success`, `error`, `tooltip` dove serve.
- Tutti i campi in `fields` devono avere almeno `label`, `placeholder`, `help` o `tooltip`.
- Non rimuovere mai chiavi esistenti: solo aggiunte o miglioramenti.
- Uniformare la struttura tra i file (navigation, fields, actions, messages, validation, statuses, priorities, types, ecc.).

## Esempio aggiornato

```php
<?php

declare(strict_types=1);

return [
    'fields' => [
        'job_id' => [
            'label' => 'Job ID',
            'placeholder' => 'Enter job ID',
            'help' => 'Unique identifier for the job',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'Import',
            'success' => 'Import completed successfully',
            'error' => 'Import failed',
            'tooltip' => 'Import jobs from file',
        ],
    ],
    'validation' => [
        'job_id_required' => 'Job ID is required.',
    ],
];
```

## ⚠️ Regola fondamentale: Non rimuovere mai chiavi dalle traduzioni

Quando si lavora sui file di traduzione, non è mai consentito rimuovere chiavi esistenti, ma solo aggiungere nuove chiavi o migliorare i valori e la struttura. Questa regola è prioritaria e va sempre rispettata in ogni intervento di refactoring o miglioramento delle traduzioni.

### Best Practice

- Non rimuovere mai chiavi esistenti: aggiungi solo nuove chiavi o migliora i valori.
```

**Problema**: Differenza tra mantenere le best practice 2025 vs rimuoverle completamente

## Soluzione Implementata

### Criteri di Risoluzione

1. **Valore della Documentazione**: Le best practice 2025 sono utili e aggiornate
2. **Completezza**: La sezione fornisce esempi pratici e regole chiare
3. **Manutenibilità**: Le regole sono importanti per la coerenza del progetto
4. **Struttura**: Mantiene la documentazione completa e aggiornata

### Risoluzione Applicata

#### Scelta: Versione HEAD (Mantenere Best Practice 2025)

**Motivazione**:
- Le best practice 2025 sono regole importanti per la coerenza del progetto
- L'esempio pratico è utile per gli sviluppatori
- La regola fondamentale sulla non rimozione delle chiavi è critica
- Mantiene la documentazione completa e aggiornata

#### Risoluzione Dettagliata

```markdown
// PRIMA (conflitto)

## Novità 2025: Best practice obbligatorie

- Ogni file di traduzione deve avere la sezione `validation` con messaggi specifici per i campi principali.
- Ogni azione (`actions`) deve avere almeno `label`, `success`, `error`, `tooltip` dove serve.
- Tutti i campi in `fields` devono avere almeno `label`, `placeholder`, `help` o `tooltip`.
- Non rimuovere mai chiavi esistenti: solo aggiunte o miglioramenti.
- Uniformare la struttura tra i file (navigation, fields, actions, messages, validation, statuses, priorities, types, ecc.).

## Esempio aggiornato

```php
<?php

declare(strict_types=1);

return [
    'fields' => [
        'job_id' => [
            'label' => 'Job ID',
            'placeholder' => 'Enter job ID',
            'help' => 'Unique identifier for the job',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'Import',
            'success' => 'Import completed successfully',
            'error' => 'Import failed',
            'tooltip' => 'Import jobs from file',
        ],
    ],
    'validation' => [
        'job_id_required' => 'Job ID is required.',
    ],
];
```

## ⚠️ Regola fondamentale: Non rimuovere mai chiavi dalle traduzioni

Quando si lavora sui file di traduzione, non è mai consentito rimuovere chiavi esistenti, ma solo aggiungere nuove chiavi o migliorare i valori e la struttura. Questa regola è prioritaria e va sempre rispettata in ogni intervento di refactoring o miglioramento delle traduzioni.

### Best Practice

- Non rimuovere mai chiavi esistenti: aggiungi solo nuove chiavi o migliora i valori.

// DOPO (risolto)
## Novità 2025: Best practice obbligatorie

- Ogni file di traduzione deve avere la sezione `validation` con messaggi specifici per i campi principali.
- Ogni azione (`actions`) deve avere almeno `label`, `success`, `error`, `tooltip` dove serve.
- Tutti i campi in `fields` devono avere almeno `label`, `placeholder`, `help` o `tooltip`.
- Non rimuovere mai chiavi esistenti: solo aggiunte o miglioramenti.
- Uniformare la struttura tra i file (navigation, fields, actions, messages, validation, statuses, priorities, types, ecc.).

## Esempio aggiornato

```php
<?php

declare(strict_types=1);

return [
    'fields' => [
        'job_id' => [
            'label' => 'Job ID',
            'placeholder' => 'Enter job ID',
            'help' => 'Unique identifier for the job',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'Import',
            'success' => 'Import completed successfully',
            'error' => 'Import failed',
            'tooltip' => 'Import jobs from file',
        ],
    ],
    'validation' => [
        'job_id_required' => 'Job ID is required.',
    ],
];
```

## ⚠️ Regola fondamentale: Non rimuovere mai chiavi dalle traduzioni

Quando si lavora sui file di traduzione, non è mai consentito rimuovere chiavi esistenti, ma solo aggiungere nuove chiavi o migliorare i valori e la struttura. Questa regola è prioritaria e va sempre rispettata in ogni intervento di refactoring o miglioramento delle traduzioni.

### Best Practice

- Non rimuovere mai chiavi esistenti: aggiungi solo nuove chiavi o migliora i valori.
```

## Giustificazione Tecnica

### Perché mantenere le best practice 2025?

1. **Completezza**: Forniscono regole chiare e aggiornate per il progetto
2. **Esempi Pratici**: L'esempio di codice è utile per gli sviluppatori
3. **Regole Critiche**: La regola sulla non rimozione delle chiavi è fondamentale
4. **Aggiornamento**: Mantiene la documentazione al passo con gli standard 2025

### Impatto

- ✅ Mantenimento delle best practice aggiornate
- ✅ Documentazione completa e utile
- ✅ Regole chiare per gli sviluppatori
- ✅ Esempi pratici per l'implementazione

## Collegamenti Correlati

- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Translation File Management](domain-21.md#translation-file-management-46c01bb943)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
- [PHP Array Configuration Best Practices](../../Xot/docs/php_array_configuration_best_practices.md)

## Note per Sviluppatori Futuri

1. **Best Practice**: Seguire sempre le regole 2025 per i file di traduzione
2. **Non Rimozione**: Mai rimuovere chiavi esistenti dalle traduzioni
3. **Struttura**: Uniformare sempre la struttura tra i file
4. **Validazione**: Includere sempre sezioni di validazione appropriate

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `docs/translation-file-syntax.md`
- **Tipo Conflitto**: Documentazione best practice

---

## conflict_resolution_writetranslationfileaction

*Consolidated from: `conflict_resolution_writetranslationfileaction.md`*

title: "Risoluzione Conflitto WriteTranslationFileAction"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitto WriteTranslationFileAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/WriteTranslationFileAction.php` presenta conflitti Git relativi a:

1. **Linea 44**: Commento in italiano vs italiano (differenza di coniugazione)
2. **Linea 119**: Commento PHPStan in formato vecchio vs nuovo

## Analisi del Conflitto

### Conflitto 1 (Linea 44) - Commento Cache
```php
        // Pulisce la cache delle traduzioni
        // Pulisci la cache delle traduzioni
```

**Problema**: Differenza di coniugazione del verbo "pulire" (pulisce vs pulisci)

### Conflitto 2 (Linea 119) - Commento PHPStan
```php
            /** @phpstan-ignore method.notFound */
            /** @phpstan-ignore-next-line */
```

**Problema**: Differenza nella sintassi del commento PHPStan

## Soluzione Implementata

### Criteri di Risoluzione

1. **Coerenza linguistica**: Mantenere la coniugazione corretta in italiano
2. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
3. **Leggibilità**: Mantenere commenti chiari e descrittivi
4. **Manutenibilità**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Branch 7f8122e

**Motivazione**:
- "Pulisci" è la forma imperativa corretta per un commento che descrive un'azione
- La sintassi PHPStan moderna è preferibile
- Mantiene coerenza con il resto del progetto

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto 1)
        // Pulisce la cache delle traduzioni
        // Pulisci la cache delle traduzioni

// DOPO (risolto)
        // Pulisci la cache delle traduzioni
```

```php
// PRIMA (conflitto 2)
            /** @phpstan-ignore method.notFound */
            /** @phpstan-ignore-next-line */

// DOPO (risolto)
            /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché "Pulisci" invece di "Pulisce"?

1. **Imperativo vs Indicativo**: Il commento descrive un'azione da eseguire, quindi l'imperativo è più appropriato
2. **Chiarezza**: "Pulisci" è più diretto e chiaro per uno sviluppatore
3. **Coerenza**: Mantiene lo stile imperativo usato in altri commenti del progetto

### Perché la sintassi PHPStan moderna?

1. **Standard Attuale**: `/** @phpstan-ignore-next-line */` è la sintassi raccomandata
2. **Precisione**: Indica esattamente quale linea ignorare
3. **Manutenibilità**: Più facile da gestire e comprendere

### Impatto

- ✅ Miglioramento della chiarezza dei commenti
- ✅ Conformità agli standard PHPStan moderni
- ✅ Coerenza linguistica del progetto
- ✅ Mantenimento della funzionalità

## Collegamenti Correlati

- [Translation File Management](domain-21.md#translation-file-management-46c01bb943)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)
- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)

## Note per Sviluppatori Futuri

1. **Commenti**: Utilizzare l'imperativo per commenti che descrivono azioni
2. **PHPStan**: Preferire sempre `/** @phpstan-ignore-next-line */`
3. **Coerenza**: Mantenere lo stile linguistico del progetto
4. **Chiarezza**: Scrivere commenti diretti e comprensibili

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/WriteTranslationFileAction.php`
- **Tipo Conflitto**: Commenti e sintassi PHPStan
- **Scelta**: Versione Branch 7f8122e (imperativo + sintassi moderna) 

---

## conflicts-analysis

*Consolidated from: `conflicts-analysis.md`*

title: "Analisi Conflitti - readme.md"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "./italian-text-refined-audit-report.md"
---
# Analisi Conflitti - readme.md

## Obiettivi Funzionali

## Decisioni Architetturali

## Impatto

## Collegamenti correlati
- [[conflicts_overview]]

---

## conflicts

*Consolidated from: `conflicts.md`*

title: "Risoluzione Conflitti - Lang"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
---
# Risoluzione Conflitti - Lang

## File modificati

## Decisioni adottate

---

**Consolidated by:** Phase 2f intelligent merging
**Date:** 2026-08-04


---

## Fonte: `docs/wiki/integrations/fixes-consolidated.md`

---
qmd: "fixes consolidated"
issues: []
discussions: []
title: "fixes — Consolidated Documentation"
module: lang
type: integration
tags: [integrations, modules, lang]
created: 2026-08-24
updated: 2026-08-24
---

# fixes — Consolidated Documentation

Consolidated from **6** individual files.

## Table of Contents

- [---](#fixes-errori-sintassi)
- [---](#fixes-syntax-error-transarrayaction)
- [---](#fixes-syntax-errors)
- [---](#fixes-syntax-transarrayaction)
- [---](#fixes-syntaxs)
- [---](#fixesi-sintassi)

---

## fixes-errori-sintassi

*Consolidated from: `fixes-syntax-errors.md`*

title: "Correzioni Errori Sintassi File Traduzione - Gennaio 2025"
module: "Lang"
type: concept
tags: [links01]
created: 2026-07-14
updated: 2026-07-14
qmd: "links01"
related:
  - "./italian-text-refined-audit-report.md"
---
# Correzioni Errori Sintassi File Traduzione - Gennaio 2025

## Riepilogo Problemi Risolti

### Errori Critici Identificati

1. **Dichiarazione `declare(strict_types=1)` posizionata erroneamente**
   - **File**: `laravel/Modules/Chart/lang/it/mixed_chart.php`
   - **Problema**: `declare(strict_types=1);` posizionato dopo `return`
   - **Soluzione**: Spostato prima di `return`

2. **Traduzioni non tradotte (chiavi inglesi)**
   - **File**: Tutti i file corretti
   - **Problema**: Valori impostati a chiavi non tradotte (es. `'label' => 'id'`)
   - **Soluzione**: Sostituite con traduzioni appropriate in italiano

3. **Struttura array non conforme**
   - **Problema**: Indentazione inconsistente e struttura non standard
   - **Soluzione**: Standardizzata struttura con indentazione coerente

## File Corretti

### 1. Chart/lang/it/chart.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'id'` → `'label' => 'ID'`)
- ✅ Aggiunta struttura espansa completa per tutti i campi
- ✅ Migliorata indentazione e organizzazione
- ✅ Aggiunte traduzioni appropriate per contesto grafici

**Campi corretti**:
- `id`, `type`, `group_by`, `sort_by`, `width`, `height`
- `font_family`, `font_style`, `font_size`, `show_box`
- `list_color`, `transparency`

### 2. Chart/lang/it/mixed_chart.php
**Problemi risolti**:
- ✅ **CRITICO**: Corretto posizionamento `declare(strict_types=1);`
- ✅ Rimosso `declare` dopo `return`
- ✅ Aggiunta struttura completa con campi appropriati
- ✅ Migliorate traduzioni per contesto grafici misti

### 3. FormBuilder/lang/it/collection_lang.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'itemIsDefault'` → `'label' => 'Elemento Predefinito'`)
- ✅ Aggiunta struttura espansa per tutti i campi
- ✅ Impostato `helper_text` a stringa vuota quando appropriato
- ✅ Migliorate traduzioni per contesto collezioni

### 4. FormBuilder/lang/it/field.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per campi form
- ✅ Migliorate traduzioni per contesto FormBuilder
- ✅ Aggiunte traduzioni per validazione e tipi campo

### 5. FormBuilder/lang/it/field_option.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per opzioni campi
- ✅ Migliorate traduzioni per contesto opzioni
- ✅ Aggiunte traduzioni per ordinamento e predefiniti

### 6. Lang/lang/it/translation_file.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'create'` → `'label' => 'Crea'`)
- ✅ Aggiunta struttura espansa per azioni e campi
- ✅ Migliorate traduzioni per contesto gestione traduzioni
- ✅ Aggiunte traduzioni per filtri e azioni tabella

### 7. Notify/lang/it/send_whats_app.php
**Problemi risolti**:
- ✅ Aggiunta struttura completa per WhatsApp
- ✅ Migliorate traduzioni per contesto notifiche
- ✅ Aggiunte traduzioni per template e messaggi
- ✅ Aggiunta icona appropriata per WhatsApp

### 8. UI/lang/it/s3_test.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per test S3
- ✅ Migliorate traduzioni per contesto AWS/S3
- ✅ Aggiunte traduzioni per tutti i test disponibili

## Pattern di Correzione Implementati

### 1. Struttura File Standard
```php
<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Traduzione Appropriata',
        'group' => 'Modulo',
        'icon' => 'heroicon-o-icon',
        'sort' => 50,
    ],
    'fields' => [
        'field_name' => [
            'label' => 'Etichetta Tradotta',
            'placeholder' => 'Placeholder appropriato',
            'help' => 'Testo di aiuto specifico',
            'helper_text' => '', // Vuoto quando appropriato
        ],
    ],
];
```

### 2. Regole Applicate
- ✅ **SEMPRE** `declare(strict_types=1);` prima di `return`
- ✅ **SEMPRE** struttura espansa per campi
- ✅ **SEMPRE** traduzioni semantiche appropriate
- ✅ **SEMPRE** `helper_text` vuoto quando ridondante
- ✅ **SEMPRE** indentazione coerente

### 3. Contesti Specifici
- **Chart**: Contesto grafici e visualizzazioni
- **FormBuilder**: Contesto form e campi
- **Lang**: Contesto gestione traduzioni
- **Notify**: Contesto notifiche e messaggi
- **UI**: Contesto test e debug

## Validazione Post-Correzione

### Controlli Eseguiti
1. ✅ Sintassi PHP valida per tutti i file
2. ✅ `declare(strict_types=1);` posizionato correttamente
3. ✅ Nessuna traduzione non tradotta rimasta
4. ✅ Struttura espansa completa
5. ✅ Indentazione coerente

### Comandi di Verifica
```bash
# Verifica sintassi PHP
php -l laravel/Modules/Chart/lang/it/chart.php
php -l laravel/Modules/Chart/lang/it/mixed_chart.php
# ... per tutti i file corretti

# Verifica assenza array()
grep -r "array(" laravel/Modules/*/lang/ --include="*.php"
```

## Prevenzione Futura

### Regole da Seguire
1. **MAI** posizionare `declare(strict_types=1);` dopo `return`
2. **MAI** usare chiavi non tradotte come valori
3. **SEMPRE** struttura espansa per campi
4. **SEMPRE** `helper_text` vuoto quando ridondante
5. **SEMPRE** indentazione coerente

### Script di Controllo Automatico
```bash
#!/bin/bash
# Controllo posizione declare
find Modules/*/lang/ -name "*.php" -exec grep -L "declare(strict_types=1);" {} \;

# Controllo traduzioni non tradotte
grep -r "'label' => '[a-z_]\+'" Modules/*/lang/it/ --include="*.php"
```

## Collegamenti Documentazione

- [Errori comuni traduzione](domain-16.md#errori-comuni-traduzione-ec1d317150)
- [Regole sintassi array breve](/.cursor/rules/translation_files_array_syntax.mdc)
- [Best practices traduzioni](./translation_rules.md)

*Ultimo aggiornamento: 6 Gennaio 2025*
*Ultimo aggiornamento: 6 Gennaio 2025*
*Ultimo aggiornamento: 6 Gennaio 2025*

---

## fixes-syntax-error-transarrayaction

*Consolidated from: `fixes-syntax-error-transarrayaction.md`*

title: "Fix Errore Sintassi TransArrayAction"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
---
# Fix Errore Sintassi TransArrayAction

## Data: 2025-01-27
## Data: 2025-01-27
## Data: [DATE]

## Problema Identificato

Errore di sintassi PHP nel file `Modules/Lang/app/Actions/TransArrayAction.php`:

```
Syntax error, unexpected '<', expecting ';' or '{' on line 30
Syntax error, unexpected '}', expecting EOF on line 38
```

## Causa

Trailing comma non supportata nei parametri di funzione alla riga 29:

```php
public function execute(
    array $array,
    ?string $transKey,  // ← Virgola finale non supportata
): array {
```

## Soluzione Implementata

Rimossa la virgola finale dai parametri di funzione:

```php
public function execute(
    array $array,
    ?string $transKey  // ← Virgola rimossa
): array {
```

## Miglioramenti Aggiuntivi

1. **Tipizzazione PHPStan**: Aggiornata la documentazione PHPDoc per essere conforme a PHPStan livello 9:
   - `@param array<string, mixed> $array`
   - `@return array<string, string>`

2. **Conformità Standard**: Il file ora rispetta completamente gli standard PHPStan livello 9.

## Test di Verifica

```bash
./vendor/bin/phpstan analyse Modules/Lang/app/Actions/TransArrayAction.php --level=9
```

**Risultato**: ✅ Nessun errore

## Impatto

- ✅ Risolto errore di sintassi critico
- ✅ Migliorata tipizzazione per PHPStan livello 9
- ✅ Mantenuta funzionalità esistente
- ✅ Nessun breaking change

## Collegamenti

- [TransArrayAction.php](../../app/Actions/TransArrayAction.php)
- [PHPStan Fixes](./phpstan-fixes.md)
- [Translation Actions](./translation-actions.md)

## Note per il Futuro

- Evitare trailing comma nei parametri di funzione PHP
- Verificare sempre la sintassi prima del commit
- Utilizzare PHPStan per validazione continua
- Utilizzare PHPStan per validazione continua
- Utilizzare PHPStan per validazione continua
- Utilizzare PHPStan per validazione continua
- Utilizzare PHPStan per validazione continua

---

## fixes-syntax-errors

*Consolidated from: `fixes-syntax-errors.md`*

title: "Correzioni Errori Sintassi File Traduzione - Gennaio 2025"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Correzioni Errori Sintassi File Traduzione - Gennaio 2025

## Riepilogo Problemi Risolti

### Errori Critici Identificati

1. **Dichiarazione `declare(strict_types=1)` posizionata erroneamente**
   - **File**: `laravel/Modules/Chart/lang/it/mixed_chart.php`
   - **Problema**: `declare(strict_types=1);` posizionato dopo `return`
   - **Soluzione**: Spostato prima di `return`

2. **Traduzioni non tradotte (chiavi inglesi)**
   - **File**: Tutti i file corretti
   - **Problema**: Valori impostati a chiavi non tradotte (es. `'label' => 'id'`)
   - **Soluzione**: Sostituite con traduzioni appropriate in italiano

3. **Struttura array non conforme**
   - **Problema**: Indentazione inconsistente e struttura non standard
   - **Soluzione**: Standardizzata struttura con indentazione coerente

## File Corretti

### 1. Chart/lang/it/chart.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'id'` → `'label' => 'ID'`)
- ✅ Aggiunta struttura espansa completa per tutti i campi
- ✅ Migliorata indentazione e organizzazione
- ✅ Aggiunte traduzioni appropriate per contesto grafici

**Campi corretti**:
- `id`, `type`, `group_by`, `sort_by`, `width`, `height`
- `font_family`, `font_style`, `font_size`, `show_box`
- `list_color`, `transparency`

### 2. Chart/lang/it/mixed_chart.php
**Problemi risolti**:
- ✅ **CRITICO**: Corretto posizionamento `declare(strict_types=1);`
- ✅ Rimosso `declare` dopo `return`
- ✅ Aggiunta struttura completa con campi appropriati
- ✅ Migliorate traduzioni per contesto grafici misti

### 3. FormBuilder/lang/it/collection_lang.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'itemIsDefault'` → `'label' => 'Elemento Predefinito'`)
- ✅ Aggiunta struttura espansa per tutti i campi
- ✅ Impostato `helper_text` a stringa vuota quando appropriato
- ✅ Migliorate traduzioni per contesto collezioni

### 4. FormBuilder/lang/it/field.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per campi form
- ✅ Migliorate traduzioni per contesto FormBuilder
- ✅ Aggiunte traduzioni per validazione e tipi campo

### 5. FormBuilder/lang/it/field_option.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per opzioni campi
- ✅ Migliorate traduzioni per contesto opzioni
- ✅ Aggiunte traduzioni per ordinamento e predefiniti

### 6. Lang/lang/it/translation_file.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'create'` → `'label' => 'Crea'`)
- ✅ Aggiunta struttura espansa per azioni e campi
- ✅ Migliorate traduzioni per contesto gestione traduzioni
- ✅ Aggiunte traduzioni per filtri e azioni tabella

### 7. Notify/lang/it/send_whats_app.php
**Problemi risolti**:
- ✅ Aggiunta struttura completa per WhatsApp
- ✅ Migliorate traduzioni per contesto notifiche
- ✅ Aggiunte traduzioni per template e messaggi
- ✅ Aggiunta icona appropriata per WhatsApp

### 8. UI/lang/it/s3_test.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per test S3
- ✅ Migliorate traduzioni per contesto AWS/S3
- ✅ Aggiunte traduzioni per tutti i test disponibili

## Pattern di Correzione Implementati

### 1. Struttura File Standard
```php
<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Traduzione Appropriata',
        'group' => 'Modulo',
        'icon' => 'heroicon-o-icon',
        'sort' => 50,
    ],
    'fields' => [
        'field_name' => [
            'label' => 'Etichetta Tradotta',
            'placeholder' => 'Placeholder appropriato',
            'help' => 'Testo di aiuto specifico',
            'helper_text' => '', // Vuoto quando appropriato
        ],
    ],
];
```

### 2. Regole Applicate
- ✅ **SEMPRE** `declare(strict_types=1);` prima di `return`
- ✅ **SEMPRE** struttura espansa per campi
- ✅ **SEMPRE** traduzioni semantiche appropriate
- ✅ **SEMPRE** `helper_text` vuoto quando ridondante
- ✅ **SEMPRE** indentazione coerente

### 3. Contesti Specifici
- **Chart**: Contesto grafici e visualizzazioni
- **FormBuilder**: Contesto form e campi
- **Lang**: Contesto gestione traduzioni
- **Notify**: Contesto notifiche e messaggi
- **UI**: Contesto test e debug

## Validazione Post-Correzione

### Controlli Eseguiti
1. ✅ Sintassi PHP valida per tutti i file
2. ✅ `declare(strict_types=1);` posizionato correttamente
3. ✅ Nessuna traduzione non tradotta rimasta
4. ✅ Struttura espansa completa
5. ✅ Indentazione coerente

### Comandi di Verifica
```bash
# Verifica sintassi PHP
php -l laravel/Modules/Chart/lang/it/chart.php
php -l laravel/Modules/Chart/lang/it/mixed_chart.php
# ... per tutti i file corretti

# Verifica assenza array()
grep -r "array(" laravel/Modules/*/lang/ --include="*.php"
```

## Prevenzione Futura

### Regole da Seguire
1. **MAI** posizionare `declare(strict_types=1);` dopo `return`
2. **MAI** usare chiavi non tradotte come valori
3. **SEMPRE** struttura espansa per campi
4. **SEMPRE** `helper_text` vuoto quando ridondante
5. **SEMPRE** indentazione coerente

### Script di Controllo Automatico
```bash
#!/bin/bash
# Controllo posizione declare
find Modules/*/lang/ -name "*.php" -exec grep -L "declare(strict_types=1);" {} \;

# Controllo traduzioni non tradotte
grep -r "'label' => '[a-z_]\+'" Modules/*/lang/it/ --include="*.php"
```

## Collegamenti Documentazione

- [Errori comuni traduzione](domain-16.md#errori-comuni-traduzione-ec1d317150)
- [Regole sintassi array breve](/.cursor/rules/translation_files_array_syntax.mdc)
- [Best practices traduzioni](./translation_rules.md)

*Ultimo aggiornamento: 6 Gennaio 2025*
*Ultimo aggiornamento: 6 Gennaio 2025*
*Ultimo aggiornamento: 6 Gennaio 2025*

---

## fixes-syntax-transarrayaction

*Consolidated from: `fixes-syntax-transarrayaction.md`*

title: "Fix Errore Sintassi TransArrayAction"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Fix Errore Sintassi TransArrayAction

## Data: [DATE]

## Problema Identificato

Errore di sintassi PHP nel file `Modules/Lang/app/Actions/TransArrayAction.php`:

```
Syntax error, unexpected '<', expecting ';' or '{' on line 30
Syntax error, unexpected '}', expecting EOF on line 38
```

## Causa

Trailing comma non supportata nei parametri di funzione alla riga 29:

```php
public function execute(
    array $array,
    ?string $transKey,  // ← Virgola finale non supportata
): array {
```

## Soluzione Implementata

Rimossa la virgola finale dai parametri di funzione:

```php
public function execute(
    array $array,
    ?string $transKey  // ← Virgola rimossa
): array {
```

## Miglioramenti Aggiuntivi

1. **Tipizzazione PHPStan**: Aggiornata la documentazione PHPDoc per essere conforme a PHPStan livello 9:
   - `@param array<string, mixed> $array`
   - `@return array<string, string>`

2. **Conformità Standard**: Il file ora rispetta completamente gli standard PHPStan livello 9.

## Test di Verifica

```bash
./vendor/bin/phpstan analyse Modules/Lang/app/Actions/TransArrayAction.php --level=9
```

**Risultato**: ✅ Nessun errore

## Impatto

- ✅ Risolto errore di sintassi critico
- ✅ Migliorata tipizzazione per PHPStan livello 9
- ✅ Mantenuta funzionalità esistente
- ✅ Nessun breaking change

## Collegamenti

- [TransArrayAction.php](../../app/Actions/TransArrayAction.php)
- [PHPStan Fixes](./phpstan-fixes.md)
- [Translation Actions](./translation-actions.md)

## Note per il Futuro

- Evitare trailing comma nei parametri di funzione PHP
- Verificare sempre la sintassi prima del commit
- Utilizzare PHPStan per validazione continua

---

## fixes-syntaxs

*Consolidated from: `fixes-syntaxs.md`*

title: "Correzioni Errori Sintassi File Traduzione - Gennaio 2025"
module: "Lang"
type: concept
tags: [filament4, migration]
created: 2026-07-14
updated: 2026-07-14
qmd: "filament4 migration"
related:
  - "./italian-text-refined-audit-report.md"
---
# Correzioni Errori Sintassi File Traduzione - Gennaio 2025

## Riepilogo Problemi Risolti

### Errori Critici Identificati

1. **Dichiarazione `declare(strict_types=1)` posizionata erroneamente**
   - **File**: `laravel/Modules/Chart/lang/it/mixed_chart.php`
   - **Problema**: `declare(strict_types=1);` posizionato dopo `return`
   - **Soluzione**: Spostato prima di `return`

2. **Traduzioni non tradotte (chiavi inglesi)**
   - **File**: Tutti i file corretti
   - **Problema**: Valori impostati a chiavi non tradotte (es. `'label' => 'id'`)
   - **Soluzione**: Sostituite con traduzioni appropriate in italiano

3. **Struttura array non conforme**
   - **Problema**: Indentazione inconsistente e struttura non standard
   - **Soluzione**: Standardizzata struttura con indentazione coerente

## File Corretti

### 1. Chart/lang/it/chart.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'id'` → `'label' => 'ID'`)
- ✅ Aggiunta struttura espansa completa per tutti i campi
- ✅ Migliorata indentazione e organizzazione
- ✅ Aggiunte traduzioni appropriate per contesto grafici

**Campi corretti**:
- `id`, `type`, `group_by`, `sort_by`, `width`, `height`
- `font_family`, `font_style`, `font_size`, `show_box`
- `list_color`, `transparency`

### 2. Chart/lang/it/mixed_chart.php
**Problemi risolti**:
- ✅ **CRITICO**: Corretto posizionamento `declare(strict_types=1);`
- ✅ Rimosso `declare` dopo `return`
- ✅ Aggiunta struttura completa con campi appropriati
- ✅ Migliorate traduzioni per contesto grafici misti

### 3. FormBuilder/lang/it/collection_lang.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'itemIsDefault'` → `'label' => 'Elemento Predefinito'`)
- ✅ Aggiunta struttura espansa per tutti i campi
- ✅ Impostato `helper_text` a stringa vuota quando appropriato
- ✅ Migliorate traduzioni per contesto collezioni

### 4. FormBuilder/lang/it/field.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per campi form
- ✅ Migliorate traduzioni per contesto FormBuilder
- ✅ Aggiunte traduzioni per validazione e tipi campo

### 5. FormBuilder/lang/it/field_option.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per opzioni campi
- ✅ Migliorate traduzioni per contesto opzioni
- ✅ Aggiunte traduzioni per ordinamento e predefiniti

### 6. Lang/lang/it/translation_file.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'create'` → `'label' => 'Crea'`)
- ✅ Aggiunta struttura espansa per azioni e campi
- ✅ Migliorate traduzioni per contesto gestione traduzioni
- ✅ Aggiunte traduzioni per filtri e azioni tabella

### 7. Notify/lang/it/send_whats_app.php
**Problemi risolti**:
- ✅ Aggiunta struttura completa per WhatsApp
- ✅ Migliorate traduzioni per contesto notifiche
- ✅ Aggiunte traduzioni per template e messaggi
- ✅ Aggiunta icona appropriata per WhatsApp

### 8. UI/lang/it/s3_test.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per test S3
- ✅ Migliorate traduzioni per contesto AWS/S3
- ✅ Aggiunte traduzioni per tutti i test disponibili

## Pattern di Correzione Implementati

### 1. Struttura File Standard
```php
<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Traduzione Appropriata',
        'group' => 'Modulo',
        'icon' => 'heroicon-o-icon',
        'sort' => 50,
    ],
    'fields' => [
        'field_name' => [
            'label' => 'Etichetta Tradotta',
            'placeholder' => 'Placeholder appropriato',
            'help' => 'Testo di aiuto specifico',
            'helper_text' => '', // Vuoto quando appropriato
        ],
    ],
];
```

### 2. Regole Applicate
- ✅ **SEMPRE** `declare(strict_types=1);` prima di `return`
- ✅ **SEMPRE** struttura espansa per campi
- ✅ **SEMPRE** traduzioni semantiche appropriate
- ✅ **SEMPRE** `helper_text` vuoto quando ridondante
- ✅ **SEMPRE** indentazione coerente

### 3. Contesti Specifici
- **Chart**: Contesto grafici e visualizzazioni
- **FormBuilder**: Contesto form e campi
- **Lang**: Contesto gestione traduzioni
- **Notify**: Contesto notifiche e messaggi
- **UI**: Contesto test e debug

## Validazione Post-Correzione

### Controlli Eseguiti
1. ✅ Sintassi PHP valida per tutti i file
2. ✅ `declare(strict_types=1);` posizionato correttamente
3. ✅ Nessuna traduzione non tradotta rimasta
4. ✅ Struttura espansa completa
5. ✅ Indentazione coerente

### Comandi di Verifica
```bash
# Verifica sintassi PHP
php -l laravel/Modules/Chart/lang/it/chart.php
php -l laravel/Modules/Chart/lang/it/mixed_chart.php
# ... per tutti i file corretti

# Verifica assenza array()
grep -r "array(" laravel/Modules/*/lang/ --include="*.php"
```

## Prevenzione Futura

### Regole da Seguire
1. **MAI** posizionare `declare(strict_types=1);` dopo `return`
2. **MAI** usare chiavi non tradotte come valori
3. **SEMPRE** struttura espansa per campi
4. **SEMPRE** `helper_text` vuoto quando ridondante
5. **SEMPRE** indentazione coerente

### Script di Controllo Automatico
```bash
#!/bin/bash
# Controllo posizione declare
find Modules/*/lang/ -name "*.php" -exec grep -L "declare(strict_types=1);" {} \;

# Controllo traduzioni non tradotte
grep -r "'label' => '[a-z_]\+'" Modules/*/lang/it/ --include="*.php"
```

## Collegamenti Documentazione

- [Errori comuni traduzione](domain-16.md#errori-comuni-traduzione-ec1d317150)
- [Regole sintassi array breve](/.cursor/rules/translation_files_array_syntax.mdc)
- [Best practices traduzioni](./translation_rules.md)


---

## fixesi-sintassi

*Consolidated from: `fixes-syntaxs.md`*

title: "Correzioni Errori Sintassi File Traduzione - Gennaio 2025"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Correzioni Errori Sintassi File Traduzione - Gennaio 2025

## Riepilogo Problemi Risolti

### Errori Critici Identificati

1. **Dichiarazione `declare(strict_types=1)` posizionata erroneamente**
   - **File**: `laravel/Modules/Chart/lang/it/mixed_chart.php`
   - **Problema**: `declare(strict_types=1);` posizionato dopo `return`
   - **Soluzione**: Spostato prima di `return`

2. **Traduzioni non tradotte (chiavi inglesi)**
   - **File**: Tutti i file corretti
   - **Problema**: Valori impostati a chiavi non tradotte (es. `'label' => 'id'`)
   - **Soluzione**: Sostituite con traduzioni appropriate in italiano

3. **Struttura array non conforme**
   - **Problema**: Indentazione inconsistente e struttura non standard
   - **Soluzione**: Standardizzata struttura con indentazione coerente

## File Corretti

### 1. Chart/lang/it/chart.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'id'` → `'label' => 'ID'`)
- ✅ Aggiunta struttura espansa completa per tutti i campi
- ✅ Migliorata indentazione e organizzazione
- ✅ Aggiunte traduzioni appropriate per contesto grafici

**Campi corretti**:
- `id`, `type`, `group_by`, `sort_by`, `width`, `height`
- `font_family`, `font_style`, `font_size`, `show_box`
- `list_color`, `transparency`

### 2. Chart/lang/it/mixed_chart.php
**Problemi risolti**:
- ✅ **CRITICO**: Corretto posizionamento `declare(strict_types=1);`
- ✅ Rimosso `declare` dopo `return`
- ✅ Aggiunta struttura completa con campi appropriati
- ✅ Migliorate traduzioni per contesto grafici misti

### 3. FormBuilder/lang/it/collection_lang.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'itemIsDefault'` → `'label' => 'Elemento Predefinito'`)
- ✅ Aggiunta struttura espansa per tutti i campi
- ✅ Impostato `helper_text` a stringa vuota quando appropriato
- ✅ Migliorate traduzioni per contesto collezioni

### 4. FormBuilder/lang/it/field.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per campi form
- ✅ Migliorate traduzioni per contesto FormBuilder
- ✅ Aggiunte traduzioni per validazione e tipi campo

### 5. FormBuilder/lang/it/field_option.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per opzioni campi
- ✅ Migliorate traduzioni per contesto opzioni
- ✅ Aggiunte traduzioni per ordinamento e predefiniti

### 6. Lang/lang/it/translation_file.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'create'` → `'label' => 'Crea'`)
- ✅ Aggiunta struttura espansa per azioni e campi
- ✅ Migliorate traduzioni per contesto gestione traduzioni
- ✅ Aggiunte traduzioni per filtri e azioni tabella

### 7. Notify/lang/it/send_whats_app.php
**Problemi risolti**:
- ✅ Aggiunta struttura completa per WhatsApp
- ✅ Migliorate traduzioni per contesto notifiche
- ✅ Aggiunte traduzioni per template e messaggi
- ✅ Aggiunta icona appropriata per WhatsApp

### 8. UI/lang/it/s3_test.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per test S3
- ✅ Migliorate traduzioni per contesto AWS/S3
- ✅ Aggiunte traduzioni per tutti i test disponibili

## Pattern di Correzione Implementati

### 1. Struttura File Standard
```php
<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Traduzione Appropriata',
        'group' => 'Modulo',
        'icon' => 'heroicon-o-icon',
        'sort' => 50,
    ],
    'fields' => [
        'field_name' => [
            'label' => 'Etichetta Tradotta',
            'placeholder' => 'Placeholder appropriato',
            'help' => 'Testo di aiuto specifico',
            'helper_text' => '', // Vuoto quando appropriato
        ],
    ],
];
```

### 2. Regole Applicate
- ✅ **SEMPRE** `declare(strict_types=1);` prima di `return`
- ✅ **SEMPRE** struttura espansa per campi
- ✅ **SEMPRE** traduzioni semantiche appropriate
- ✅ **SEMPRE** `helper_text` vuoto quando ridondante
- ✅ **SEMPRE** indentazione coerente

### 3. Contesti Specifici
- **Chart**: Contesto grafici e visualizzazioni
- **FormBuilder**: Contesto form e campi
- **Lang**: Contesto gestione traduzioni
- **Notify**: Contesto notifiche e messaggi
- **UI**: Contesto test e debug

## Validazione Post-Correzione

### Controlli Eseguiti
1. ✅ Sintassi PHP valida per tutti i file
2. ✅ `declare(strict_types=1);` posizionato correttamente
3. ✅ Nessuna traduzione non tradotta rimasta
4. ✅ Struttura espansa completa
5. ✅ Indentazione coerente

### Comandi di Verifica
```bash
# Verifica sintassi PHP
php -l laravel/Modules/Chart/lang/it/chart.php
php -l laravel/Modules/Chart/lang/it/mixed_chart.php
# ... per tutti i file corretti

# Verifica assenza array()
grep -r "array(" laravel/Modules/*/lang/ --include="*.php"
```

## Prevenzione Futura

### Regole da Seguire
1. **MAI** posizionare `declare(strict_types=1);` dopo `return`
2. **MAI** usare chiavi non tradotte come valori
3. **SEMPRE** struttura espansa per campi
4. **SEMPRE** `helper_text` vuoto quando ridondante
5. **SEMPRE** indentazione coerente

### Script di Controllo Automatico
```bash
#!/bin/bash
# Controllo posizione declare
find Modules/*/lang/ -name "*.php" -exec grep -L "declare(strict_types=1);" {} \;

# Controllo traduzioni non tradotte
grep -r "'label' => '[a-z_]\+'" Modules/*/lang/it/ --include="*.php"
```

## Collegamenti Documentazione

- [Errori comuni traduzione](domain-16.md#errori-comuni-traduzione-ec1d317150)
- [Regole sintassi array breve](/.cursor/rules/translation_files_array_syntax.mdc)
- [Best practices traduzioni](./translation_rules.md)


---

**Consolidated by:** Phase 2f intelligent merging
**Date:** 2026-08-04


---

## Fonte: `docs/wiki/integrations/graphify-map.md`

---
qmd: "graphify map"
issues: []
discussions: []
title: "Lang Module — Mappa Graphify"
module: lang
type: integration
tags: [integrations, modules, lang]
created: 2026-08-24
updated: 2026-08-24
---

# Lang Module — Mappa Graphify

**Versione:** 1.0.0 | **Modulo:** Lang | **Data:** 2026-08-02

---

## 📌 Cosa fa il modulo Lang

Il modulo **Lang** gestisce:
- **Gestione traduzioni** — CRUD traduzioni per molteplici lingue (IT, EN, DE)
- **Sincronizzazione file translation** — lettura/scrittura file `.php` per lingue supportate
- **Fallback chain e locale switching** — cambio lingua dinamico con fallback chain
- **Integrazione Filament** — UI admin per gestire traduzioni e file di traduzione
- **Database-backed translations** — persistenza traduzioni su DB con `translations` e `language_lines`
- **Multi-module translation aggregation** — raccolta traduzioni da tutti i moduli

---

## 🏗️ Architettura Essenziale

### Entry Points

| Tipo | Classe | Path |
|------|--------|------|
| **Model** | `Translation` | `app/Models/Translation.php` |
| **Model** | `TranslationFile` | `app/Models/TranslationFile.php` |
| **Model** | `LanguageLine` | `app/Models/LanguageLine.php` |
| **Action** | `SaveTransAction` | `app/Actions/SaveTransAction.php` |
| **Action** | `GetAllTranslationAction` | `app/Actions/GetAllTranslationAction.php` |
| **Action** | `ReadTranslationFileAction` | `app/Actions/ReadTranslationFileAction.php` |
| **Action** | `WriteTranslationFileAction` | `app/Actions/WriteTranslationFileAction.php` |
| **Action** | `SyncTranslationsAction` | `app/Actions/SyncTranslationsAction.php` |
| **Action** | `TransArrayAction` | `app/Actions/TransArrayAction.php` |
| **Action** | `TransCollectionAction` | `app/Actions/TransCollectionAction.php` |
| **Action** | `TranslatorAction` | `app/Actions/TranslatorAction.php` |
| **Service** | `TranslatorService` | `app/Services/TranslatorService.php` |
| **Filament** | `TranslationFileResource` | `app/Filament/Resources/TranslationFileResource.php` |
| **Filament** | `LangBaseResource` | `app/Filament/Resources/LangBaseResource.php` |
| **Widget** | `LanguageSwitcherWidget` | `app/Filament/Widgets/LanguageSwitcherWidget.php` |
| **Test** | `SaveTransActionTest` | `tests/Unit/Actions/SaveTransActionTest.php` |

### Dependencies (Incoming)

```
Performance → Lang (SaveTransAction per generare etichette traduzioni)
UI → Lang (SaveTransAction per calendar widgets)
Xot → Lang (SaveTransAction per AutoLabelAction, TransCollectionAction per export)
IndennitaResponsabilita → Lang (LangBasePanelProvider per admin panel)
```

### Dependencies (Outgoing)

```
Lang → Laravel i18n (app()->getLocale(), trans() facade)
Lang → Xot (XotBaseResource, XotBaseMigration, ProfileContract)
Lang → Illuminate (File, Arr, Facades)
Lang → Spatie Media (QueueableAction per azioni async)
```

---

## 📊 Grafo Locale (Query Rapide)

### Scoprire Entità Core

```bash
graphify query "Lang module models actions translations file management"
```

### Tracciare Flusso Principale

```bash
graphify path --from "SaveTransAction" --to "TranslationFile"
```

### Trovare Dipendenze

```bash
graphify query "modules using Lang SaveTransAction"
```

### Estendere Traduzioni

```bash
graphify path --from "GetAllTranslationAction" --to "TranslationFile"
```

---

## 🔗 Relazioni Dati (Schema Logico)

### Tabelle Principali

```
translations (DB-backed)
  ├── id (PK)
  ├── lang (nullable, indexed) — codice lingua: 'it', 'en', 'de'
  ├── namespace (nullable, indexed) — es. 'modules.performance'
  ├── group (nullable, indexed) — es. 'widgets', 'messages'
  ├── item (nullable) — specifica chiave dentro il gruppo
  ├── key (nullable, indexed) — chiave completa: 'lang.group.item'
  ├── value (text, nullable) — testo tradotto
  ├── locale (nullable, indexed) — locale IETF: 'it-IT', 'en-US'
  ├── user_id (nullable, indexed, FK → users)
  └── timestamps (created_at, updated_at)

language_lines (Spatie multi-language)
  ├── id (PK)
  ├── group (indexed) — es. 'messages', 'auth'
  ├── key (indexed) — es. 'welcome', 'login'
  ├── text (JSON) — { "it": "...", "en": "...", "de": "..." }
  ├── locale (indexed) — locale corrente
  └── unique(group, key, locale)

posts (test model, può estendersi)
  ├── id (PK)
  ├── title
  ├── content
  └── timestamps
```

### Relazioni tra Modelli

```
Translation ──*:1──> User (creator/updater via ProfileContract)
LanguageLine ──1:N──> Translation (stesso key/locale)
TranslationFile ──1:N──> Translation (stesso file, via Sushi model)
```

---

## 🎯 Task Comuni + Graphify

### Task 1: Aggiungere una nuova traduzione per modulo

**Domanda Graphify:**
```bash
graphify query "SaveTransAction workflow save translation to file"
```

**Workflow:**
1. Invocare `SaveTransAction->execute(key: 'modulo.group.item', data: 'Testo italiano')`
2. Action legge il file di traduzione via `GetTransPathAction`
3. Merge con dati esistenti via `Arr::set()` (Illuminate)
4. Scrivi file PHP via `SaveArrayAction` (da Xot)
5. Optional: Sincronizza DB via `SyncTranslationsAction`

**Esempio di implementazione:**
```php
// In Service o Controller
app(SaveTransAction::class)->execute(
    key: 'performance.widgets.total_revenue',
    data: 'Ricavi Totali'
);
```

---

### Task 2: Passare da una lingua all'altra con fallback

**Domanda Graphify:**
```bash
graphify query "Lang locale switching fallback chain translation loading"
```

**Workflow:**
1. Widget o Filament action chiama `LocaleSwitcherRefresh` action
2. Session locale viene aggiornato: `session()->put('locale', 'en')`
3. `GetAllTranslationAction` legge i file della nuova lingua con `app()->getLocale()`
4. Se traduzioni non trovate, fallback a locale di default
5. Translations aggiunte a `translations` table via `SyncTranslationsAction`

**Punti chiave:**
- Fallback chain: EN → IT (default)
- Session persiste tra richieste via middleware
- File translations hanno precedenza su DB

---

### Task 3: Aggregare traduzioni da tutti i moduli

**Domanda Graphify:**
```bash
graphify query "GetAllTranslationAction glob pattern module translation files"
```

**Workflow:**
1. `GetAllTranslationAction` usa glob: `Modules/*/lang/{locale}/*.php`
2. Estrae module name da path (tra `Modules/` e `/lang/`)
3. Costruisce chiave: `modulo_lowercase::nomefile`
4. Ritorna array di traduzioni aggregato
5. Scrive risultati su DB via `TranslationFile` (Sushi model, in-memory)

**Esempio:**
```php
$translations = app(GetAllTranslationAction::class)->execute();
// Risultato:
// [
//   ['key' => 'performance::widgets', 'path' => '/Modules/Performance/lang/it/widgets.php'],
//   ['key' => 'ui::messages', 'path' => '/Modules/UI/lang/it/messages.php'],
// ]
```

---

### Task 4: Tradurre array/collection per export

**Domanda Graphify:**
```bash
graphify query "TransArrayAction TransCollectionAction translate array keys values"
```

**Workflow:**
1. Moduli come Xot (export) passano array/collection a Lang
2. `TransArrayAction->execute()` traduce ogni valore tramite `trans()`
3. `TransCollectionAction->execute()` applica a collection Illuminate
4. Ritorna struttura tradotta, pronta per esport (Excel, CSV)

**Esempio di uso in Xot:**
```php
// In CollectionExport (Xot)
$translated = app(TransArrayAction::class)->execute(
    array: $data->toArray(),
    locale: app()->getLocale()
);
```

---

### Task 5: Gestire fallback e missing translations

**Domanda Graphify:**
```bash
graphify query "RecordMissingTranslationAction translation not found fallback"
```

**Workflow:**
1. Quando chiave non trovata: `trans('modulo.nonexistent')`
2. Laravel fallback a default locale
3. Optional: `RecordMissingTranslationAction` registra su DB per audit
4. Admin può aggiungere traduzione via Filament UI
5. File PHP viene aggiornato via `WriteTranslationFileAction`

**Fallback chain:**
- Locale richiesto (es. `en`) → File lang/en/*.php
- Locale fallback (es. `it`) → File lang/it/*.php
- Key fallback → Chiave stessa (es. `modulo.missing`)

---

## 📋 Test Coverage Map

```bash
graphify query "Lang module test coverage actions models"
```

### Checklist Copertura

- [x] `app/Models/Translation.php` → `SaveTransActionTest`
- [x] `app/Models/TranslationFile.php` → `ReadTranslationFileActionTest`
- [x] `app/Models/LanguageLine.php` → `LangActionsCoverageTest`
- [x] `app/Actions/SaveTransAction.php` → `SaveTransActionTest`
- [x] `app/Actions/GetAllTranslationAction.php` → `GetAllTranslationActionTest`
- [x] `app/Actions/ReadTranslationFileAction.php` → `ReadTranslationFileActionTest`
- [x] `app/Actions/TransArrayAction.php` → `TransArrayActionTest`
- [x] `app/Actions/TransCollectionAction.php` → `TransCollectionActionTest`
- [x] `app/Actions/GetTransPathAction.php` → `GetTransPathActionTest`
- [ ] `app/Filament/Resources/TranslationFileResource.php` → coverage needed
- [ ] `app/Services/TranslatorService.php` → coverage needed

---

## 🚀 Comandi Rapidi

### Esplora architettura completa

```bash
# Modelli e azioni principali
graphify query "Lang module architecture models actions services"

# Flusso di salvataggio
graphify path --from "SaveTransAction" --to "Translation"

# Flusso di lettura aggregata
graphify path --from "GetAllTranslationAction" --to "TranslationFile"
```

### Scopri dipendenze

```bash
# Chi dipende da Lang?
graphify query "modules importing from Modules.Lang"

# Quali azioni di Lang sono usate?
graphify query "Lang SaveTransAction TransArrayAction usage"
```

### Analiza coverage test

```bash
graphify query "Lang module test coverage gaps"

graphify query "LangActionsCoverageTest implementation"
```

### Query per feature specifiche

```bash
# Locale switching e fallback
graphify query "Lang LocaleSwitcherRefresh locale switching workflow"

# Multi-language handling
graphify query "Lang LanguageLine text JSON locale storage"

# Filament UI
graphify query "Lang TranslationFileResource Filament pages forms"
```

---

## 📚 Riferimenti

- **Graphify Central:** `docs/graphify-integration.md`
- **Module Discipline:** `docs/wiki/rules/module-naming-discipline.md`
- **Lang Config:** `config/lang.php`
- **Laravel i18n Docs:** https://laravel.com/docs/localization
- **Language Lines (Spatie):** https://github.com/spatie/laravel-translatable

---

## 🔄 Flow Diagrams (Concettuale)

### Flusso di Salvataggio Traduzione

```
User Filament UI
    ↓
SaveTransAction::execute(key, data)
    ↓
GetTransPathAction::execute(key) → path
    ↓
ReadTranslationFileAction → array
    ↓
Arr::set(array, piece, data) → merge
    ↓
SaveArrayAction → write to file
    ↓
SyncTranslationsAction → update DB
    ↓
Translation model updated
```

### Flusso di Lettura Aggregata

```
Session::get('locale') → app()->setLocale()
    ↓
GetAllTranslationAction::execute()
    ↓
glob('Modules/*/lang/{locale}/*.php')
    ↓
Parse each file → [key, path]
    ↓
TranslationFile (Sushi model) in-memory
    ↓
Filament TranslationFileResource displays
```

---

**Responsabile:** @marco76tv | **Last updated:** 2026-08-02
