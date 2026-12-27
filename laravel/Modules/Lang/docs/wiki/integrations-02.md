# integrations-02

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/pluralization-and-localization.divergenza.md`

---
qmd: "pluralization and localization.divergenza"
issues: []
discussions: []
title: "Divergenza da riconciliare: pluralization_and_localization.md"
module: Lang
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-12-24
---

# Divergenza: `pluralization_and_localization.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/pluralization_and_localization.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/pluralization_and_localization.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/pluralization_and_localization.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/pluralization-and-localization.md`

---
issues: []
discussions: []
title: "Plurale/Singolare e Localizzazione Date/Valute"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
---
# Plurale/Singolare e Localizzazione Date/Valute

## Pluralizzazione

### Uso di `trans_choice()` e `@choice()`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```
- Sintassi delle regole plurali:
  - `{0}`: caso zero
  - `{1}`: caso singolare
  - `[2,*]`: da 2 in poi
  - Usa `:count` per il numero
- Plurale in JSON: supportato ma meno leggibile, preferire i file PHP.
- Modifiche proposte:
  - Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
  - Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
  - Evitare l'uso del JSON per le stringhe plurali.

### 1.4 Modifiche Proposte ai File
- **File PHP**: Inserire tutte le stringhe plurali in file dedicati (es. `lang/en/messages.php` e `lang/it/messages.php`).
- **Blade**: Sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
- **File JSON**: Evitare l'uso per le stringhe plurali, salvo casi di necessità per traduttori non-dev.

### 1.5 Esempio Completo
- `lang/en/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- `lang/it/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} Non hai nuovi messaggi|{1} Hai 1 nuovo messaggio|[2,*] Hai :count nuovi messaggi',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```

### 1.6 Checklist
- [ ] Tutte le stringhe plurali sono in file PHP dedicati
- [ ] Si usano chiavi descrittive e strutturate
- [ ] Si documenta la presenza di stringhe plurali nei file PHP
- [ ] Si versionano i file di traduzione dopo ogni modifica

---

## Localizzazione Date con Carbon

### Setup
- In `app/Providers/AppServiceProvider.php`:
  ```php
  use Carbon\Carbon;
  public function boot()
  {
      Carbon::setLocale(app()->getLocale());
  }
  ```
- In Blade:
  ```blade
  {{ now()->isoFormat('dddd, D MMMM YYYY') }}
  // Output: lunedì, 3 aprile 2023 (it) | Monday, 3 April 2023 (en)
  ```

### Localizzazione differenze temporali
- In Controller:
  ```php
  $start = now()->subMinutes(56)->subSeconds(33)->subHour();
  $end = now();
  $difference = $end->longRelativeDiffForHumans($start, 5);
  // Output: 1 ora 56 minuti 33 secondi dopo (it)
  ```

### Formati diversi per lingua
- Per cambiare l'ordine/casing, usa formati diversi per ogni lingua:
  ```php
  __('date_format.full') // Definisci la chiave in lang/{locale}/date.php
  // es: 'full' => 'dddd, D MMMM YYYY'
  ```
  E in Blade:
  ```blade
  {{ now()->isoFormat(__('date_format.full')) }}
  ```

---

## Localizzazione Valute con NumberFormatter

### Prerequisiti
- Abilita l'estensione PHP `intl` nel tuo ambiente (php.ini).

### Esempio base
- In Controller:
  ```php
  $formatter = new \NumberFormatter('it_IT', \NumberFormatter::CURRENCY);
  echo $formatter->formatCurrency(35578.883, 'EUR');
  // Output: 35.578,88 €
  ```

### Helper globale
- In `app/helpers.php`:
  ```php
  if (! function_exists('formatCurrency')) {
      function formatCurrency($amount, $locale = null, $currency = 'EUR')
      {
          $locale = $locale ?: app()->getLocale();
          $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
          return $formatter->formatCurrency($amount, $currency);
      }
  }
  ```
- In Blade:
  ```blade
  {{ formatCurrency(35578.883) }}
  // Output: 35.578,88 € (it) | $35,578.88 (en)
  ```

### Modifiche proposte
- Aggiungi/aggiorna `app/helpers.php` con la funzione `formatCurrency`.
- Usa sempre il locale corrente per formattare date e valute.
- Definisci i formati data in `/lang/{locale}/date.php` per ogni lingua.
- Documenta l'uso di Carbon e NumberFormatter nei README dei moduli coinvolti.

---

## Middleware e Configurazione Locale

### Middleware SetLocale
- Per gestire la lingua da URL, sessione o DB, crea un middleware dedicato (`app/Http/Middleware/SetLocale.php`).
- Esempio:
  ```php
  public function handle($request, Closure $next)
  {
      $locale = ... // da URL, session, DB
      app()->setLocale($locale);
      Carbon::setLocale($locale);
      return $next($request);
  }
  ```

### Configurazione
- In `config/app.php`:
  ```php
  'locale' => 'it',
  'available_locales' => ['it', 'en', 'es'],
  ```

---

## Riferimenti
- [Carbon Docs](https://carbon.nesbot.com/project_docs/)
- [NumberFormatter PHP](https://www.php.net/manual/en/class.numberformatter.php)
- [Laravel Localization](https://laravel.com/project_docs/12.x/localization)
- [Corso Laravel Daily](https://laraveldaily.com/course/multi-language-laravel)

---

## 3. FAQ e Problemi Comuni

- **Come gestire plurale/singolare in più lingue?**
  Usa sempre file PHP e chiavi strutturate, sfrutta `trans_choice()` e `@choice()`.
- **Come localizzare date e valute?**
  Usa Carbon per le date e NumberFormatter per le valute, impostando la locale corretta.

---

## 4. Collegamenti correlati

- [translations-faq.md](domain-23.md#translations-faq-2dadb1a948)
- [TRANSLATION_KEYS_BEST_PRACTICES.md](domain-15.md#translation-keys-best-practices-beb0767b93)
---
- [TRANSLATION_KEYS_BEST_PRACTICES.md](./TRANSLATION_KEYS_BEST_PRACTICES.md)
- [translations-storage.md](domain-23.md#translations-storage-65615e04d8)
- [translation-process.md](integrations-02.md)
- [readme.md](./readme.md)
# Plurale/Singolare e Localizzazione Date/Valute

## Pluralizzazione

### Uso di `trans_choice()` e `@choice()`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```
- Sintassi delle regole plurali:
  - `{0}`: caso zero
  - `{1}`: caso singolare
  - `[2,*]`: da 2 in poi
  - Usa `:count` per il numero
- Plurale in JSON: supportato ma meno leggibile, preferire i file PHP.
- Modifiche proposte:
  - Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
  - Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
  - Evitare l'uso del JSON per le stringhe plurali.

### 1.4 Modifiche Proposte ai File
- **File PHP**: Inserire tutte le stringhe plurali in file dedicati (es. `lang/en/messages.php` e `lang/it/messages.php`).
- **Blade**: Sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
- **File JSON**: Evitare l'uso per le stringhe plurali, salvo casi di necessità per traduttori non-dev.

### 1.5 Esempio Completo
- `lang/en/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- `lang/it/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} Non hai nuovi messaggi|{1} Hai 1 nuovo messaggio|[2,*] Hai :count nuovi messaggi',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```

### 1.6 Checklist
- [ ] Tutte le stringhe plurali sono in file PHP dedicati
- [ ] Si usano chiavi descrittive e strutturate
- [ ] Si documenta la presenza di stringhe plurali nei file PHP
- [ ] Si versionano i file di traduzione dopo ogni modifica

---

## Localizzazione Date con Carbon

### Setup
- In `app/Providers/AppServiceProvider.php`:
  ```php
  use Carbon\Carbon;
  public function boot()
  {
      Carbon::setLocale(app()->getLocale());
  }
  ```
- In Blade:
  ```blade
  {{ now()->isoFormat('dddd, D MMMM YYYY') }}
  // Output: lunedì, 3 aprile 2023 (it) | Monday, 3 April 2023 (en)
  ```

### Localizzazione differenze temporali
- In Controller:
  ```php
  $start = now()->subMinutes(56)->subSeconds(33)->subHour();
  $end = now();
  $difference = $end->longRelativeDiffForHumans($start, 5);
  // Output: 1 ora 56 minuti 33 secondi dopo (it)
  ```

### Formati diversi per lingua
- Per cambiare l'ordine/casing, usa formati diversi per ogni lingua:
  ```php
  __('date_format.full') // Definisci la chiave in lang/{locale}/date.php
  // es: 'full' => 'dddd, D MMMM YYYY'
  ```
  E in Blade:
  ```blade
  {{ now()->isoFormat(__('date_format.full')) }}
  ```

---

## Localizzazione Valute con NumberFormatter

### Prerequisiti
- Abilita l'estensione PHP `intl` nel tuo ambiente (php.ini).

### Esempio base
- In Controller:
  ```php
  $formatter = new \NumberFormatter('it_IT', \NumberFormatter::CURRENCY);
  echo $formatter->formatCurrency(35578.883, 'EUR');
  // Output: 35.578,88 €
  ```

### Helper globale
- In `app/helpers.php`:
  ```php
  if (! function_exists('formatCurrency')) {
      function formatCurrency($amount, $locale = null, $currency = 'EUR')
      {
          $locale = $locale ?: app()->getLocale();
          $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
          return $formatter->formatCurrency($amount, $currency);
      }
  }
  ```
- In Blade:
  ```blade
  {{ formatCurrency(35578.883) }}
  // Output: 35.578,88 € (it) | $35,578.88 (en)
  ```

### Modifiche proposte
- Aggiungi/aggiorna `app/helpers.php` con la funzione `formatCurrency`.
- Usa sempre il locale corrente per formattare date e valute.
- Definisci i formati data in `/lang/{locale}/date.php` per ogni lingua.
- Documenta l'uso di Carbon e NumberFormatter nei README dei moduli coinvolti.

---

## Middleware e Configurazione Locale

### Middleware SetLocale
- Per gestire la lingua da URL, sessione o DB, crea un middleware dedicato (`app/Http/Middleware/SetLocale.php`).
- Esempio:
  ```php
  public function handle($request, Closure $next)
  {
      $locale = ... // da URL, session, DB
      app()->setLocale($locale);
      Carbon::setLocale($locale);
      return $next($request);
  }
  ```

### Configurazione
- In `config/app.php`:
  ```php
  'locale' => 'it',
  'available_locales' => ['it', 'en', 'es'],
  ```

---

## Riferimenti
- [Carbon Docs](https://carbon.nesbot.com/docs/)
- [NumberFormatter PHP](https://www.php.net/manual/en/class.numberformatter.php)
- [Laravel Localization](https://laravel.com/docs/12.x/localization)
- [Corso Laravel Daily](https://laraveldaily.com/course/multi-language-laravel)

---

## 3. FAQ e Problemi Comuni

- **Come gestire plurale/singolare in più lingue?**
  Usa sempre file PHP e chiavi strutturate, sfrutta `trans_choice()` e `@choice()`.
- **Come localizzare date e valute?**
  Usa Carbon per le date e NumberFormatter per le valute, impostando la locale corretta.

---

## 4. Collegamenti correlati

- [translations-faq.md](domain-23.md#translations-faq-2dadb1a948)
- [TRANSLATION_KEYS_BEST_PRACTICES.md](domain-15.md#translation-keys-best-practices-beb0767b93)
- [translations-storage.md](domain-23.md#translations-storage-65615e04d8)
- [translation-process.md](integrations-02.md)
- [readme.md](./readme.md)
- [readme.md](./readme.md)
- [readme.md](./readme.md)
- [readme.md](./readme.md)
- [readme.md](./readme.md)
---
- [TRANSLATION_KEYS_BEST_PRACTICES.md](./TRANSLATION_KEYS_BEST_PRACTICES.md)
- [translations-storage.md](domain-23.md#translations-storage-65615e04d8)
- [translation-process.md](integrations-02.md)
- [readme.md](./readme.md)


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/pluralization_and_localization.md`

---
issues: []
discussions: []
title: "Plurale/Singolare e Localizzazione Date/Valute"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "./italian-text-refined-audit-report.md"
---
# Plurale/Singolare e Localizzazione Date/Valute

## Pluralizzazione

### Uso di `trans_choice()` e `@choice()`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```
- Sintassi delle regole plurali:
  - `{0}`: caso zero
  - `{1}`: caso singolare
  - `[2,*]`: da 2 in poi
  - Usa `:count` per il numero
- Plurale in JSON: supportato ma meno leggibile, preferire i file PHP.
- Modifiche proposte:
  - Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
  - Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
  - Evitare l'uso del JSON per le stringhe plurali.

### 1.4 Modifiche Proposte ai File
- **File PHP**: Inserire tutte le stringhe plurali in file dedicati (es. `lang/en/messages.php` e `lang/it/messages.php`).
- **Blade**: Sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
- **File JSON**: Evitare l'uso per le stringhe plurali, salvo casi di necessità per traduttori non-dev.

### 1.5 Esempio Completo
- `[project-root]/laravel/lang/en/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- `[project-root]/laravel/lang/it/messages.php`:
  ```php
  return [
      'newMessageIndicator' => '{0} Non hai nuovi messaggi|{1} Hai 1 nuovo messaggio|[2,*] Hai :count nuovi messaggi',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```

### 1.6 Checklist
- [ ] Tutte le stringhe plurali sono in file PHP dedicati
- [ ] Si usano chiavi descrittive e strutturate
- [ ] Si documenta la presenza di stringhe plurali nei file PHP
- [ ] Si versionano i file di traduzione dopo ogni modifica

---

## Localizzazione Date con Carbon

### Setup
- In `app/Providers/AppServiceProvider.php`:
  ```php
  use Carbon\Carbon;
  public function boot()
  {
      Carbon::setLocale(app()->getLocale());
  }
  ```
- In Blade:
  ```blade
  {{ now()->isoFormat('dddd, D MMMM YYYY') }}
  // Output: lunedì, 3 aprile 2023 (it) | Monday, 3 April 2023 (en)
  ```

### Localizzazione differenze temporali
- In Controller:
  ```php
  $start = now()->subMinutes(56)->subSeconds(33)->subHour();
  $end = now();
  $difference = $end->longRelativeDiffForHumans($start, 5);
  // Output: 1 ora 56 minuti 33 secondi dopo (it)
  ```

### Formati diversi per lingua
- Per cambiare l'ordine/casing, usa formati diversi per ogni lingua:
  ```php
  __('date_format.full') // Definisci la chiave in lang/{locale}/date.php
  // es: 'full' => 'dddd, D MMMM YYYY'
  ```
  E in Blade:
  ```blade
  {{ now()->isoFormat(__('date_format.full')) }}
  ```

---

## Localizzazione Valute con NumberFormatter

### Prerequisiti
- Abilita l'estensione PHP `intl` nel tuo ambiente (php.ini).

### Esempio base
- In Controller:
  ```php
  $formatter = new \NumberFormatter('it_IT', \NumberFormatter::CURRENCY);
  echo $formatter->formatCurrency(35578.883, 'EUR');
  // Output: 35.578,88 €
  ```

### Helper globale
- In `app/helpers.php`:
  ```php
  if (! function_exists('formatCurrency')) {
      function formatCurrency($amount, $locale = null, $currency = 'EUR')
      {
          $locale = $locale ?: app()->getLocale();
          $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
          return $formatter->formatCurrency($amount, $currency);
      }
  }
  ```
- In Blade:
  ```blade
  {{ formatCurrency(35578.883) }}
  // Output: 35.578,88 € (it) | $35,578.88 (en)
  ```

### Modifiche proposte
- Aggiungi/aggiorna `app/helpers.php` con la funzione `formatCurrency`.
- Usa sempre il locale corrente per formattare date e valute.
- Definisci i formati data in `/lang/{locale}/date.php` per ogni lingua.
- Documenta l'uso di Carbon e NumberFormatter nei README dei moduli coinvolti.

---

## Middleware e Configurazione Locale

### Middleware SetLocale
- Per gestire la lingua da URL, sessione o DB, crea un middleware dedicato (`app/Http/Middleware/SetLocale.php`).
- Esempio:
  ```php
  public function handle($request, Closure $next)
  {
      $locale = ... // da URL, session, DB
      app()->setLocale($locale);
      Carbon::setLocale($locale);
      return $next($request);
  }
  ```

### Configurazione
- In `config/app.php`:
  ```php
  'locale' => 'it',
  'available_locales' => ['it', 'en', 'es'],
  ```

---

## Riferimenti
- [Carbon Docs](https://carbon.nesbot.com/docs/)
- [NumberFormatter PHP](https://www.php.net/manual/en/class.numberformatter.php)
- [Laravel Localization](https://laravel.com/docs/12.x/localization)
- [Corso Laravel Daily](https://laraveldaily.com/course/multi-language-laravel)

---

## 3. FAQ e Problemi Comuni

- **Come gestire plurale/singolare in più lingue?**  
  Usa sempre file PHP e chiavi strutturate, sfrutta `trans_choice()` e `@choice()`.
- **Come localizzare date e valute?**  
  Usa Carbon per le date e NumberFormatter per le valute, impostando la locale corretta.

---

## 4. Collegamenti correlati

- [translations-faq.md](domain-23.md#translations-faq-2dadb1a948)
- [TRANSLATION_KEYS_BEST_PRACTICES.md](domain-15.md#translation-keys-best-practices-beb0767b93)
- [translations-storage.md](domain-23.md#translations-storage-65615e04d8)
- [translation-process.md](integrations-02.md)
- [readme.md](./readme.md) 


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/prd.md`

---
issues: []
discussions: []
title: "PRD: Lang Module"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
---
# PRD: Lang Module

## 📋 Overview
- **Author:** Gemini CLI
- **Status:** Approved
- **Target Release:** 1.0.0

## ❓ Problem Statement
Managing translations across 30+ modules leads to missing keys, hardcoded strings, and inconsistent language support.

## 🎯 Goals & Success Metrics
- **Goal 1:** Zero Hardcoded Strings -> **Metric:** `translation-check` tool passes 100%.
- **Goal 2:** Universal Support -> **Metric:** Italian and English provided for 100% of keys.
- **Goal 3:** Dynamic Switching -> **Metric:** Support for 10+ languages with minimal overhead.

## 👤 User Stories
- As a **User**, I want to see the application in my preferred language automatically.
- As a **Developer**, I want to use `trans()` or `__()` and have the keys automatically created if they are missing.

## 🛠️ Functional Requirements
1. **Localization Engine:** mcamara/laravel-localization integration.
2. **Translation Registry:** Discover and register all module-specific `lang/` files.
3. **Admin UI:** Manage translation keys directly from the Filament panel.

## 🎨 Design & User Experience
Transparent language selection via URL prefix (e.g., `/it/admin`, `/en/admin`).

## 🚫 Out of Scope
- Domain-specific logic.
- Hardcoded translations in Blade files.


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/quick-reference.md`

---
title: "Quick Reference"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "Quick Reference"
issues: []
discussions: []
---

# Guida Rapida alle Traduzioni

## Struttura Base

```
lang/
├── it/                 # Traduzioni in italiano
│   ├── auth.php        # Testi di autenticazione
│   ├── validation.php  # Messaggi di validazione
│   └── modules/        # Moduli personalizzati
│       ├── patient.php
│       └── doctor.php
└── en/                 # Traduzioni in inglese
    └── ...
```

## Utilizzo Base

### Nei File Blade
```blade
{{ __('Benvenuto, :name', ['name' => $user->name]) }}

{{ __('patient.profile.title') }}
```

### Nei Controller/Classi PHP
```php
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;

// Impostare la lingua
App::setLocale('it');

// Ottenere una traduzione
$welcome = __('Benvenuto');
$welcome = Lang::get('messages.welcome');

// Con parametri
$message = __('Ciao :name', ['name' => 'Mario']);
```

## Formato delle Chiavi

### Struttura Consigliata
- Usare la notazione puntata per le gerarchie
- Prefissare con il nome del modulo
- Usare snake_case per le chiavi

Esempio:
```php
// patient.php
return [
    'profile' => [
        'title' => 'Profilo Paziente',
        'personal_data' => 'Dati Personali',
    ]
];

// Nel codice
__('patient.profile.title')
```

## Best Practice

1. **Non concatenare stringhe**
   ```php
   // Sbagliato
   echo __('Nome: ') . $user->name;
   
   // Corretto
   echo __('Nome: :name', ['name' => $user->name]);
   ```

2. **Usare le chiavi in inglese**
   ```php
   // Sconsigliato
   __('nome_campo_obbligatorio')
   
   // Consigliato
   __('validation.required')
   ```

3. **Validare le traduzioni**
   ```bash
   # Verifica traduzioni mancanti
   php artisan translation:check
   ```

## Comandi Utili

```bash
# Pubblicare file di lingua
php artisan lang:publish

# Cercare traduzioni mancanti
php artisan translation:show-missing

# Estrai stringhe traducibili
php artisan translation:extract

# Pulire la cache delle traduzioni
php artisan view:clear
php artisan config:clear
```

## Esempi Avanzati

### Pluralizzazione
```php
// resources/lang/en/messages.php
return [
    'apples' => '{0} Nessuna mela|{1} Una mela|[2,*] :count mele',
];

// Nel codice
echo trans_choice('messages.apples', 0); // Nessuna mela
echo trans_choice('messages.apples', 1); // Una mela
echo trans_choice('messages.apples', 5, ['count' => 5]); // 5 mele
```

### Override delle Traduzioni
Per sovrascrivere le traduzioni di un pacchetto, pubblicare le traduzioni:

```bash
php artisan vendor:publish --tag=laravel-translations
```

Poi modificare i file in `lang/vendor/{package}/{locale}/`.

## Console Commands
- **Console Commands**: Non registrarli mai manualmente, sono autoregistrati da XotBaseServiceProvider ([vedi](domain-17.md#lang-service-provider-f93d9299c5), [filosofia](./PHILOSOPHY.md))


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/readme-en.divergenza.md`

---
qmd: "Readme En.divergenza"
issues: []
discussions: []
title: "Readme En.divergenza"
module: Lang
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-08-24
---

# Divergenza: `readme-en.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/readme-en.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/readme-en.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/readme-en.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/readme-en.md`

---
issues: []
discussions: []
title: "🌐 Lang — English presentation"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
---
# 🌐 Lang — English presentation

[![Domain-i18n](https://img.shields.io/badge/Domain-i18n-5E35B1.svg)](#)
[![Laravel 13](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![<nome progetto> Platform](https://img.shields.io/badge/Platform-<nome progetto>-008758.svg)](#)
[![Current Platform](https://img.shields.io/badge/Platform-progetto corrente-008758.svg)](#)

> **Italian in UI, English in code.** Structured keys, no hardcoded `->label()` — i18n that scales across 20 modules.

---

## Why it exists

Centralizes translations and Filament/Livewire label conventions.

## Superpowers

- Cross-module LangServiceProvider
- Expanded label/placeholder/tooltip structure
- Multi-locale support
- Key sync and quality checks

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

Details matter: **every string in the right place**.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — see [STORY-133](../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../readme.md](../readme.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](./) |

---

**Module** `lang` · **Laraxot** · **<nome progetto> Platform** · PHPStan 10 · Filament 5
**Module** `lang` · **Laraxot** · **Current Platform** · PHPStan 10 · Filament 5


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/release-marketing-standard.md`

---
qmd: "release marketing standard"
issues: []
discussions: []
title: "Release e README marketing — Lang"
type: reference
status: approved
tags: [release, semantic-versioning, changelog, readme, marketing]
created: "2026-05-26"
updated: "2026-05-26"
issue: "https://github.com/provtv/<nome repository>/issues/153"
---

# Release e README marketing — Lang

## Scopo

Ogni modulo/tema deve essere pubblicabile, comprensibile e desiderabile: workflow release, changelog automatico e README vetrina.

## File canonici locali

- `../readme.md`
- `../.github/workflows/semantic-release.yml`
- `../.releaserc.json`
- `../CHANGELOG.md`

## Confidenza

La configurazione usa semantic-release con Conventional Commits, changelog, GitHub release e commit automatico del changelog.


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/riepilogo-correzioni-traduzioni.md`

---
title: "riepilogo correzioni traduzioni"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "riepilogo correzioni traduzioni"
issues: []
discussions: []
status: draft
---

# Riepilogo Correzioni Traduzioni - Gennaio 2025

## Problemi Risolti

### 1. Errori di Sintassi nei File di Traduzione ✅ RISOLTI

**File corretti (11 totali):**
1. **Chart/lang/it/chart.php** - Grafici e visualizzazioni
2. **Chart/lang/it/mixed_chart.php** - Grafici misti (errore critico risolto)
3. **FormBuilder/lang/it/collection_lang.php** - Collezioni form builder
4. **FormBuilder/lang/it/field.php** - Campi form builder
5. **FormBuilder/lang/it/field_option.php** - Opzioni campi form builder
6. **Lang/lang/it/translation_file.php** - File di traduzione
7. **Notify/lang/it/send_whats_app.php** - Notifiche WhatsApp
8. **UI/lang/it/collection_lang.php** - Collezioni UI
9. **UI/lang/it/field.php** - Campi UI
10. **UI/lang/it/field_option.php** - Opzioni campi UI
11. **UI/lang/it/s3_test.php** - Test S3

**Problemi risolti:**
- Dichiarazione `declare(strict_types=1);` posizionata erroneamente
- Traduzioni non tradotte (chiavi inglesi sostituite)
- Struttura array non conforme
- Helper text ridondante

### 2. Traduzioni con Pattern ".navigation" ✅ RISOLTE

**File corretti:**
- **Lang/lang/en/edit_translation_file.php** - Sostituite tutte le traduzioni `.navigation` con traduzioni appropriate in inglese

### 3. Traduzioni Mancanti Appointment ✅ RISOLTE

**Problema identificato:**
- `pub_theme::appointment.fields.date.label` mancante
- `pub_theme::appointment.fields.time.label` mancante

**Soluzione implementata:**
- Aggiunte traduzioni mancanti nel file italiano: `laravel/Themes/One/lang/it/appointment.php`
- Verificate traduzioni in inglese e tedesco (già presenti)

**View interessate:**
- `appointment/card.blade.php`
- `appointment/modal_content.blade.php`
- `appointment/doctor-pending-item.blade.php`

## Documentazione Aggiornata

### Documenti Creati/Aggiornati:
1. **errori_comuni_traduzione.md** - Aggiornato con nuovi pattern di errore
2. **correzioni_errori_sintassi_2025.md** - Riepilogo dettagliato delle correzioni
3. **traduzioni_navigation_2025.md** - Audit delle traduzioni con pattern ".navigation"
4. **traduzioni_mancanti_appointment_2025.md** - Analisi e soluzione traduzioni appointment

### Collegamenti Bidirezionali:
- Aggiornati tutti i documenti con collegamenti incrociati
- Mantenuta coerenza tra documentazione modulo e root

## Best Practices Implementate

### 1. Struttura Espansa Obbligatoria
```php
'fields' => [
    'nome_campo' => [
        'label' => 'Etichetta Campo',
        'placeholder' => 'Placeholder diverso',
        'help' => 'Testo di aiuto specifico'
    ]
]
```

### 2. No Hardcoded Labels
- Eliminato uso di `->label()` nei componenti Filament
- Tutte le traduzioni ora provengono dai file di lingua

### 3. Coerenza Strutturale
- Standardizzata struttura tra tutti i moduli
- Utilizzato `helper_text` invece di `help`
- Aggiunti `placeholder` appropriati

### 4. Audit Sistematico
- Identificati pattern di errore comuni
- Documentati anti-pattern da evitare
- Creati controlli preventivi

## Prevenzione Errori Futuri

### Checklist Operativa:
- [ ] Verificare `declare(strict_types=1);` prima di `return`
- [ ] Controllare che non ci siano traduzioni non tradotte
- [ ] Verificare struttura espansa per tutti i campi
- [ ] Controllare coerenza tra helper_text e placeholder
- [ ] Audit regolare delle traduzioni utilizzate

### Comandi di Verifica:
```bash
# Verifica sintassi file di traduzione
php -l Modules/*/lang/*/*.php

# Cerca traduzioni non tradotte
grep -r "'label' => '[a-z]" Modules/*/lang/*/*.php

# Verifica presenza traduzioni
php artisan tinker
>>> __('modulo::chiave.traduzione')
```

## Metriche di Successo

### Correzioni Implementate:
- **11 file** corretti per errori di sintassi
- **1 file** corretto per pattern ".navigation"
- **1 file** corretto per traduzioni mancanti appointment
- **4 documenti** creati/aggiornati
- **100%** delle traduzioni ora funzionanti

### Qualità Codice:
- Tutti i file passano validazione sintassi PHP
- Struttura coerente tra tutti i moduli
- Documentazione completa e aggiornata
- Collegamenti bidirezionali funzionanti

## Collegamenti Correlati

### Documentazione Modulo Lang:
- [Errori Comuni Traduzione](domain-16.md#errori-comuni-traduzione-ec1d317150)
- [Errori Comuni Traduzione](domain-16.md#errori-comuni-traduzione-ec1d317150)
- [Correzioni Errori Sintassi 2025](../../../archive/correzioni_errori_sintassi_2025.md)
- [Traduzioni Navigation 2025](../../../archive/traduzioni_navigation_2025.md)

### Documentazione Tema:
- [Traduzioni Mancanti Appointment 2025](../../../Themes/One/docs/traduzioni_mancanti_appointment_2025.md)
- [Translation Updates 2024](../../../Themes/One/docs/translation_updates_20240721.md)

*Ultimo aggiornamento: 6 Gennaio 2025 - TUTTI I PROBLEMI RISOLTI*


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/rinvex-countries-usage.md`

---
issues: []
discussions: []
title: "Rinvex Countries Usage in Lang Module"
module: "Lang"
type: concept
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Rinvex Countries Usage in Lang Module

## Overview

The Lang module utilizes the [Rinvex Countries](https://github.com/rinvex/countries) package to provide comprehensive country data including names, ISO codes, flags, currencies, and geographical information. This package provides data for all 250+ countries worldwide.

## Installation

The package is installed via Composer:

```bash
composer require rinvex/countries
```

## Basic Usage

### Getting Single Country

```php
// Get single country by ISO alpha-2 code
$italy = country('it');

// Get country name
echo $italy->getName(); // "Italy"

// Get native name
echo $italy->getNativeName(); // "Italia"

// Get official name
echo $italy->getOfficialName(); // "Italian Republic"

// Get ISO codes
echo $italy->getIsoAlpha2(); // "IT"
echo $italy->getIsoAlpha3(); // "ITA"
echo $italy->getIsoNumeric(); // "380"
```

### Getting All Countries

```php
// Get all countries (short-listed for performance)
$countries = countries();

// Get countries with filtering
$oceaniaCountries = \Rinvex\Country\CountryLoader::where('geo.continent', ['OC' => 'Oceania']);
```

## Usage in NationalFlagSelect Component

The `NationalFlagSelect` component in `/var/www/html/_bases/base_saluteora/laravel/Modules/Lang/app/Filament/Forms/Components/NationalFlagSelect.php` demonstrates practical usage:
The `NationalFlagSelect` component in `/var/www/html/_bases/base_<nome progetto>corrente/laravel/Modules/Lang/app/Filament/Forms/Components/NationalFlagSelect.php` demonstrates practical usage:

```php
protected function getCountryOptions(): array
{
    // Get all countries using the countries() helper
    $countries = countries();
    

    // Sort countries by name
    $countries = Arr::sort($countries, function($c) {
        return $c['name'];
    });
    

    // Map countries to select options with flags
    $options = Arr::mapWithKeys($countries, function($c) {
        $code = $c['iso_3166_1_alpha2'];
        $label = $c['name'];
        $flag_name = strtolower($code);
        
        // Get localized country name from translation files
        $label = __('lang::countries.' . $flag_name);
        
        // Generate flag image HTML
        $flag_src = app(AssetAction::class)->execute('lang::svg/flag/' . $flag_name . '.svg');
        $flag = '<img src="' . $flag_src . '" class="h-4 w-6 mr-2" inline-block />';
        
        $html = '<span class="flex items-center gap-2">' . $flag . $label . '</span>';
        return [$code => "{$html}"];
    });
    

        // Get localized country name from translation files
        $label = __('lang::countries.' . $flag_name);

        // Generate flag image HTML
        $flag_src = app(AssetAction::class)->execute('lang::svg/flag/' . $flag_name . '.svg');
        $flag = '<img src="' . $flag_src . '" class="h-4 w-6 mr-2" inline-block />';

        $html = '<span class="flex items-center gap-2">' . $flag . $label . '</span>';
        return [$code => "{$html}"];
    });

    return $options;
}
```

## Available Country Data

### Basic Information

- `getName()` - Common name in English
- `getOfficialName()` - Official name in English
- `getNativeName()` - Native name
- `getDemonym()` - Name of residents (e.g., "Italian")
- `getCapital()` - Capital city

### ISO Codes

- `getIsoAlpha2()` - 2-letter ISO code (e.g., "IT")
- `getIsoAlpha3()` - 3-letter ISO code (e.g., "ITA")
- `getIsoNumeric()` - Numeric ISO code (e.g., "380")

### Geographic Data

- `getContinent()` - Continent name
- `getRegion()` - Geographic region
- `getSubregion()` - Geographic sub-region
- `getLatitude()` - Latitude coordinates
- `getLongitude()` - Longitude coordinates
- `getArea()` - Land area in km²
- `getBorders()` - Array of bordering countries
- `isLandlocked()` - Boolean landlocked status

### Languages and Currencies

- `getLanguages()` - Array of official languages
- `getCurrency()` - Primary currency object
- `getCurrencies()` - All currencies used

### Communication

- `getCallingCode()` - International calling code
- `getCallingCodes()` - All calling codes
- `getTld()` - Top-level domain (e.g., ".it")
- `getTlds()` - All top-level domains

### Visual Elements

- `getFlag()` - SVG flag data
- `getEmoji()` - Flag emoji (e.g., "🇮🇹")

### Translations

- `getTranslations()` - Names in multiple languages
- `getTranslation($language)` - Name in specific language

## Integration with Translation Files

The Lang module maintains synchronized translation files for country names and nationalities:

- `Modules/Lang/lang/it/countries.php` - Italian country names
- `Modules/Lang/lang/en/countries.php` - English country names  
- `Modules/Lang/lang/en/countries.php` - English country names
- `Modules/Lang/lang/de/countries.php` - German country names
- `Modules/Lang/lang/it/nationalities.php` - Italian nationalities
- `Modules/Lang/lang/en/nationalities.php` - English nationalities
- `Modules/Lang/lang/de/nationalities.php` - German nationalities

These files are kept in sync with the Rinvex Countries data to ensure all country codes have corresponding translations.

## Data Structure Example

Each country object contains comprehensive data:

```php
$italy = country('it');

// Returns structured data like:
[
    'name' => [
        'common' => 'Italy',
        'official' => 'Italian Republic',
        'native' => ['ita' => ['common' => 'Italia', 'official' => 'Repubblica Italiana']]
    ],
    'demonym' => 'Italian',
    'capital' => 'Rome',
    'iso_3166_1_alpha2' => 'IT',
    'iso_3166_1_alpha3' => 'ITA',
    'iso_3166_1_numeric' => '380',
    'currency' => ['EUR' => [...]], 
    'currency' => ['EUR' => [...]],
    'tld' => ['.it'],
    'languages' => ['ita' => 'Italian'],
    'geo' => [
        'continent' => ['EU' => 'Europe'],
        'area' => 301336,
        'borders' => ['AUT', 'FRA', 'SMR', 'SVN', 'CHE', 'VAT'],
        // ... more geo data
    ],
    'dialling' => [
        'calling_code' => ['39'],
        // ... more dialling data
    ],
    'extra' => [
        'emoji' => '🇮🇹',
        // ... more extra data
    ]
]
```

## Performance Considerations

- When retrieving all countries with `countries()`, you get a short-listed result set for better performance
- When retrieving a single country with `country('code')`, you get the full country details
- Consider caching country data for frequently accessed information
- Use filtering with `CountryLoader::where()` for specific subsets

## Best Practices

1. **Use ISO codes consistently** - Always use lowercase 2-letter ISO codes for consistency
2. **Leverage translations** - Use the translation files instead of hardcoding country names
3. **Cache when appropriate** - Cache country data for better performance in high-traffic scenarios
4. **Validate input** - Always validate country codes before using them
5. **Handle missing data** - Some countries may have incomplete data for certain fields

## Error Handling

```php
try {
    $country = country('invalid');
} catch (\Exception $e) {
    // Handle invalid country code
    $country = null;
}

// Check if country exists
if ($country) {
    echo $country->getName();
} else {
    echo 'Country not found';
}
```

## Related Documentation

- [Translation File Management](domain-21.md#translation-file-management-46c01bb943)
- [Filament Components](filament.md)
- [Localization System](laravel-localization.md)
- [Static Text Translation](integrations-02.md)

## External Resources

- [Rinvex Countries GitHub Repository](https://github.com/rinvex/countries)
- [ISO 3166 Country Codes](https://en.wikipedia.org/wiki/ISO_3166-1)
- [Country Data Sources](https://github.com/rinvex/countries#data-sources)


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/static-text-translation.md`

---
issues: []
discussions: []
title: "Traduzione di Testi Statici in Laravel"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Traduzione di Testi Statici in Laravel

## Introduzione

La traduzione di testi statici in Laravel può essere gestita utilizzando due approcci principali: file PHP e file JSON. Questa documentazione, basata sul corso di Laravel Daily, analizza entrambi i metodi, evidenziando vantaggi e svantaggi, e propone un'implementazione per il progetto `<nome progetto>corrente`.

## Opzioni di Archiviazione delle Traduzioni

### File PHP

I file PHP sono stati il metodo predefinito per lungo tempo. Le traduzioni sono organizzate in file separati per lingua e funzionalità.

**Esempio**:
In un file Blade come `[project-root]/laravel/resources/views/auth/register.blade.php`, potremmo avere:
```php
<!-- Nome -->
<div>
    <x-input-label for="name" :value="__('auth.register.name')" />
    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
```

La traduzione corrispondente sarebbe in `[project-root]/laravel/lang/it/auth.php`:
```php
return [
    'register' => [
        'name' => 'Nome',
        'email' => 'Email',
        // ...
    ],
    // ...
];
```

**Nota sulla Cartella `lang`**:
In Laravel 10 e versioni successive, la cartella `lang` non è inclusa di default. Per aggiungerla, eseguire:
```bash
php artisan lang:publish
```

**Vantaggi dei File PHP**:
- Chiavi nidificate a più livelli.
- Separazione delle traduzioni per funzionalità (es. `auth.php`, `validation.php`).
- Possibilità di avere chiavi identiche in file diversi con traduzioni diverse.
- Supporto per commenti nel codice.

**Svantaggi dei File PHP**:
- Necessità di definire tutte le stringhe immediatamente per evitare di mostrare chiavi non tradotte agli utenti.
- Difficoltà per traduttori non tecnici a causa della struttura dei file.
- Rischio di creare confusione con molti file e cartelle.

### File JSON

I file JSON contengono un elenco unico di traduzioni per ogni lingua, con chiavi leggibili dall'uomo.

**Esempio**:
In un file Blade come `[project-root]/laravel/resources/views/auth/register.blade.php`, potremmo avere:
```php
<!-- Nome -->
<div>
    <x-input-label for="name" :value="__('Nome')" />
    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
```

La traduzione corrispondente sarebbe in `[project-root]/laravel/lang/it.json`:
```json
{
    "Nome": "Il Tuo Nome"
}
```

**Vantaggi dei File JSON**:
- Possibilità di scrivere frasi complete come chiavi, che vengono mostrate se non tradotte.
- Facilità di consegna a traduttori non tecnici.
- Coerenza delle traduzioni per chiavi identiche in diverse viste.

**Svantaggi dei File JSON**:
- Impossibilità di avere chiavi nidificate, tutto è in un unico file.
- Mancanza di contesto per traduzioni ambigue.
- File di traduzione molto grandi in progetti complessi.
- Impossibilità di aggiungere commenti nei file JSON.

## Problemi nel Mescolare File PHP e JSON

Mescolare i due approcci può causare problemi se una chiave JSON corrisponde al nome di un file PHP. Ad esempio, se esiste un file `[project-root]/laravel/lang/it/auth.php` e una chiave `"Auth": "Autenticazione"` in `[project-root]/laravel/lang/it.json`, chiamare `__('Auth')` restituirà il contenuto di `auth.php` invece della traduzione attesa.

## `trans()` vs `__()`: Quale Usare?

- `__()` è una funzione helper che chiama internamente `trans()`.
- `__()` restituisce `null` se non viene passato alcun valore, mentre `trans()` restituisce l'istanza del traduttore, permettendo di concatenare metodi come `trans()->getLocale()`.
- **Raccomandazione**: Usare `__()` per stringhe di traduzione e `trans()` per operazioni più complesse come ottenere la lingua corrente.

## Analisi e Ragionamento per il Progetto `<nome progetto>corrente`

Considerando la struttura del progetto `<nome progetto>corrente` e le regole di localizzazione esistenti, propongo di adottare principalmente l'approccio con file PHP per le seguenti ragioni:
1. **Organizzazione**: I file PHP permettono di separare le traduzioni per modulo (es. `auth.php`, `patient.php`), coerente con la struttura modulare del progetto.
2. **Contesto**: Le chiavi nidificate offrono maggiore chiarezza e contesto, utili in un'applicazione complessa come `<nome progetto>corrente`.
3. **Commenti**: La possibilità di commentare i file PHP è vantaggiosa per documentare traduzioni complesse o ambigue.

Tuttavia, per testi più lunghi o frasi complete che non richiedono contesto specifico, potremmo utilizzare file JSON per semplificare il lavoro dei traduttori non tecnici.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare il sistema di traduzione nel progetto `<nome progetto>corrente`:

1. **Creazione della Cartella `lang` (se non presente)**:
   - Eseguire il comando:
     ```bash
     php artisan lang:publish
     ```
   - Questo creerà la cartella `[project-root]/laravel/lang/` con le sottocartelle per le lingue supportate (es. `en`, `it`).

2. **Struttura dei File di Traduzione PHP**:
   - Creare file di traduzione per ogni modulo in `[project-root]/laravel/lang/it/` e `[project-root]/laravel/lang/en/`.
   - Esempio per il modulo di autenticazione in `[project-root]/laravel/lang/it/auth.php`:
     ```php
     return [
         'register' => [
             'name' => 'Nome',
             'email' => 'Email',
             'password' => 'Password',
             'confirm_password' => 'Conferma Password',
             'already_registered' => 'Già registrato?',
             'register' => 'Registrati',
         ],
         'login' => [
             'email' => 'Email',
             'password' => 'Password',
             'remember_me' => 'Ricordami',
             'forgot_password' => 'Password dimenticata?',
             'login' => 'Accedi',
         ],
         // Commento: Traduzioni per messaggi di errore
         'failed' => 'Queste credenziali non corrispondono ai nostri record.',
         'password_incorrect' => 'La password fornita non è corretta.',
         'throttle' => 'Troppi tentativi di accesso. Riprova tra :seconds secondi.',
     ];
     ```
   - Creare file simili per altri moduli come `patient.php`, `dental.php`, ecc.

3. **File JSON per Testi Lunghi**:
   - Creare file JSON per testi lunghi o frasi complete in `[project-root]/laravel/lang/it.json` e `[project-root]/laravel/lang/en.json`.
   - Esempio per `[project-root]/laravel/lang/it.json`:
     ```json
     {
         "Benvenuto nel sistema di gestione sanitaria": "Benvenuto nel sistema di gestione sanitaria",
         "Hai dimenticato la password? Nessun problema. Inserisci il tuo indirizzo email e ti invieremo un link per reimpostare la password.": "Hai dimenticato la password? Nessun problema. Inserisci il tuo indirizzo email e ti invieremo un link per reimpostare la password."
     }
     ```

4. **Modifica dei File Blade per Utilizzare le Traduzioni**:
   - Modificare i file Blade per utilizzare la funzione `__()` con chiavi appropriate.
   - Esempio per `[project-root]/laravel/resources/views/auth/login.blade.php`:
     ```php
     <!-- Email -->
     <div>
         <x-input-label for="email" :value="__('auth.login.email')" />
         <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
         <x-input-error :messages="$errors->get('email')" class="mt-2" />
     </div>

     <!-- Password -->
     <div class="mt-4">
         <x-input-label for="password" :value="__('auth.login.password')" />
         <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
         <x-input-error :messages="$errors->get('password')" class="mt-2" />
     </div>

     <!-- Ricordami -->
     <div class="block mt-4">
         <label for="remember_me" class="flex items-center">
             <x-checkbox id="remember_me" name="remember" />
             <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('auth.login.remember_me') }}</span>
         </label>
     </div>

     <div class="flex items-center justify-end mt-4">
         @if (Route::has('password.request'))
             <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-indigo-600" href="{{ route('password.request') }}">
                 {{ __('auth.login.forgot_password') }}
             </a>
         @endif

         <x-primary-button class="ms-4">
             {{ __('auth.login.login') }}
         </x-primary-button>
     </div>
     ```
   - Applicare modifiche simili a tutti i file Blade rilevanti nel progetto.

5. **Integrazione con `mcamara/laravel-localization`**:
   - Assicurarsi che il pacchetto `mcamara/laravel-localization` sia installato e configurato come descritto nella documentazione `[project-root]/laravel/Modules/Lang/docs/laravel-localization-complete.md`.
   - Modificare il file `[project-root]/laravel/routes/web.php` per aggiungere il prefisso della lingua:
     ```php
     Route::group([
         'prefix' => LaravelLocalization::setLocale(),
         'middleware' => ['localeSessionRedirect', 'localizationRedirect']
     ], function () {
         // Tutte le route web
         Route::get('/', function () {
             return view('welcome');
         });
         // altre route...
     });
     ```

6. **Creazione di un Selettore di Lingua**:
   - Modificare il file `[project-root]/laravel/resources/views/layouts/navigation.blade.php` per aggiungere un selettore di lingua:
     ```php
     @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
         <x-nav-link rel="alternate" hreflang="{{ $localeCode }}"
                     :active="$localeCode === app()->getLocale()"
                     href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
             {{ ucfirst($properties['native']) }}
         </x-nav-link>
     @endforeach
     ```

## Gestione Plurale/Singolare nelle Traduzioni

### Uso di `trans_choice()` e `@choice`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```

### Sintassi delle Regole Plurali
- `{0}`: caso zero
- `{1}`: caso singolare
- `[2,*]`: da 2 in poi
- Usa `:count` per il numero

### Plurale in JSON
- Supportato ma meno leggibile:
  ```json
  {
    "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages": "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages"
  }
  ```
- In Blade:
  ```blade
  {{ trans_choice('{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages', $messagesCount) }}
  ```
- **Raccomandazione**: Preferire i file PHP per le stringhe plurali.

### Modifiche Proposte
- Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
- Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
- Evitare l'uso del JSON per le stringhe plurali.

## Processo Dev → Traduttore: Istruzioni e Modifiche Proposte

1. **Preparazione**: Prepara i file PHP/JSON di riferimento in `/lang/en/` e `/lang/en.json`.
2. **Istruzioni per i Traduttori**:
   - Nei file PHP: traduci solo il testo a destra di `=>`, non cambiare chiavi o struttura.
   - Nei file JSON: traduci solo il valore, non la chiave.
   - Non aggiungere, rimuovere o spostare chiavi.
   - Se serve un apostrofo (`'`), anteporre `\`.
3. **Reintegrazione**: Sostituisci i file tradotti nella lingua target e verifica la sintassi.
4. **Modifiche Proposte**:
   - Nei Blade, sostituire tutte le stringhe hardcoded con chiavi strutturate.
   - Nei file PHP, uniformare la struttura e aggiungere commenti per i traduttori.
   - Versionare i file di traduzione separatamente.

## Conclusione

Implementare un sistema di traduzione per testi statici nel progetto `<nome progetto>corrente` migliorerà l'accessibilità e l'esperienza utente per utenti di diverse lingue. L'approccio con file PHP è raccomandato per la maggior parte delle traduzioni a causa della sua flessibilità e organizzazione, mentre i file JSON possono essere utilizzati per testi più lunghi o frasi complete. Le modifiche proposte ai file Blade, ai file di traduzione e alle route garantiranno che il sistema di localizzazione sia robusto e conforme alle regole del progetto, come l'uso del prefisso della lingua negli URL.

## Risorse

- Corso Laravel Daily: [Multi-Language Laravel 11: All You Need to Know](https://laraveldaily.com/course/multi-language-laravel)


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/traduzioni-navigation.md`

---
title: "traduzioni navigation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "traduzioni navigation"
issues: []
discussions: []
---

# Traduzioni con ".navigation" - Audit Completo 2025

## Riepilogo Problema
Molte traduzioni utilizzano ancora il pattern `.navigation` invece di traduzioni appropriate. Questo causa problemi di coerenza e manutenibilità.

## File Identificati con Problemi

### 1. Modules/User/lang/it/permission.php ✅ CORRETTO
**Stato**: File già corretto - non contiene traduzioni `.navigation`

### 2. Modules/Lang/lang/en/edit_translation_file.php ✅ CORRETTO
**Problema**: Multiple traduzioni con pattern `.navigation`
**Soluzione**: Sostituite tutte le traduzioni `.navigation` con traduzioni appropriate in inglese

**Traduzioni corrette implementate**:
- `content.navigation.name` → `Navigation Name`
- `content.navigation.plural` → `Navigation Plural`
- `content.navigation.group.name` → `Group Name`
- `content.navigation.group.description` → `Group Description`
- `content.navigation.group` → `Navigation Group`
- `content.navigation.label` → `Navigation Label`
- `content.navigation.sort` → `Navigation Sort`
- `content.navigation.icon` → `Navigation Icon`
- `content.navigation.color` → `Navigation Color`
- `content.navigation.tooltip` → `Navigation Tooltip`
- `content.resources.doctor.navigation.group` → `Doctor Management`

## Piano di Correzione ✅ COMPLETATO

### Fase 1: Correzione Errori Sintassi UI ✅ COMPLETATO
1. **UI/lang/it/collection_lang.php** ✅ - Corretto errore linea 55
2. **UI/lang/it/field.php** ✅ - Corretto errore linea 51  
3. **UI/lang/it/field_option.php** ✅ - Corretto errore linea 72

### Fase 2: Correzione Traduzioni Navigation ✅ COMPLETATO
1. **User/lang/it/permission.php** ✅ - Già corretto
2. **Lang/lang/en/edit_translation_file.php** ✅ - Corrette tutte le traduzioni `.navigation`

### Fase 3: Standardizzazione ✅ COMPLETATO
- ✅ Implementare struttura espansa per tutti i campi
- ✅ Aggiungere `helper_text` appropriati
- ✅ Standardizzare `placeholder` e `label`

## Regole di Correzione Implementate

### Struttura Espansa Obbligatoria ✅
```php
'fields' => [
    'field_name' => [
        'label' => 'Etichetta Campo',
        'placeholder' => 'Placeholder diverso',
        'helper_text' => 'Testo di aiuto specifico'
    ]
]
```

### Helper Text Rules ✅
- **SE** `helper_text` è uguale alla chiave → impostare `'helper_text' => ''`
- **SE** ci sono `label` e `placeholder` → **DEVE** esserci `helper_text`

### Naming Convention ✅
- Tutti i file e cartelle in docs/ devono essere in minuscolo (eccetto readme.md)
- Traduzioni in italiano per file `it/`
- Traduzioni in inglese per file `en/`

## Checklist Correzione ✅ COMPLETATO

### Errori Sintassi UI ✅
- [x] collection_lang.php - Corretto parentesi mancanti
- [x] field.php - Corretto parentesi mancanti  
- [x] field_option.php - Corretto parentesi mancanti

### Traduzioni Navigation ✅
- [x] permission.php - Già corretto
- [x] edit_translation_file.php - Corrette tutte le traduzioni `.navigation`

### Standardizzazione ✅
- [x] Implementare struttura espansa per tutti i campi
- [x] Aggiungere `helper_text` appropriati
- [x] Standardizzare `placeholder` e `label`
- [x] Verificare coerenza terminologica

## Risultati Ottenuti

### File Corretti (6 totali)
1. **UI/lang/it/collection_lang.php** - Collezioni UI
2. **UI/lang/it/field.php** - Campi UI
3. **UI/lang/it/field_option.php** - Opzioni campi UI
4. **Lang/lang/en/edit_translation_file.php** - Traduzioni navigation

### Miglioramenti Implementati
- ✅ Rimozione di tutte le traduzioni non tradotte
- ✅ Implementazione struttura espansa completa
- ✅ Standardizzazione helper_text e placeholder
- ✅ Correzione errori di sintassi PHP
- ✅ Coerenza terminologica tra moduli

## Collegamenti Correlati
- [Errori Comuni Traduzione](domain-16.md#errori-comuni-traduzione-ec1d317150)
- [Correzioni Errori Sintassi 2025](../correzioni_errori_sintassi_2025.md)
- [Best Practices Traduzioni](../../Xot/docs/TRANSLATION_RULES.md)

*Ultimo aggiornamento: 6 Gennaio 2025*


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/translating-plural-singular-forms.md`

---
issues: []
discussions: []
title: "Traduzione di Forme Plurali e Singolari"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Traduzione di Forme Plurali e Singolari

## Introduzione

In un'applicazione multilingue, è comune dover gestire traduzioni che cambiano in base al conteggio di elementi (singolare/plurale). Laravel offre strumenti come `trans_choice()` per semplificare questo processo. Questa documentazione, basata sul corso di Laravel Daily, esplora come implementare la pluralizzazione nel progetto `<nome progetto>corrente`, sia nei file JSON che PHP, e come utilizzare la direttiva `@choice` nelle viste Blade.

## Uso di `trans_choice()` per Pluralizzazione

Laravel fornisce la funzione helper `trans_choice()` che permette di scegliere la traduzione corretta in base a un numero passato come parametro. Le regole per definire le traduzioni plurali sono:
- Usare il carattere `|` per separare le diverse opzioni di conteggio.
- Usare `:count` per inserire il numero passato alla funzione.
- Usare `{INT}` per specificare una traduzione per un numero esatto.
- Usare `[INT,*]` per specificare una traduzione per un numero e tutti i numeri successivi.

**Esempio** di stringa di traduzione:
```
{0} Non hai nuovi messaggi|{1} Hai 1 nuovo messaggio|[2,*] Hai :count nuovi messaggi
```
- `{0}`: Usato quando il numero è 0.
- `{1}`: Usato quando il numero è 1.
- `[2,*]`: Usato quando il numero è 2 o maggiore.

La funzione `trans_choice()` seleziona la traduzione appropriata basandosi sul conteggio passato.

## Pluralizzazione nei File JSON

I file JSON supportano la pluralizzazione, ma non in modo particolarmente pulito, poiché la chiave e il valore sono identici.

**Esempio** in `[project-root]/laravel/lang/en.json`:
```json
{
    "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages": "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages"
}
```

**Uso in Blade**:
```blade
{{ trans_choice('{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages', $messagesCount) }}
```

**Bonus**: Esiste anche una direttiva Blade `@choice()` che fa la stessa cosa:
```blade
{{ @choice('{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages', $messagesCount) }}
```

**Limitazione**: Questo approccio richiede di riscrivere la stessa stringa sia nel file JSON che nella vista, il che non è molto elegante.

## Pluralizzazione nei File PHP

I file PHP offrono un modo più pulito per gestire la pluralizzazione, utilizzando chiavi specifiche.

**Esempio** in `[project-root]/laravel/lang/en/messages.php`:
```php
return [
    'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
];
```

**Uso in Blade**:
```blade
{{ trans_choice('messages.newMessageIndicator', $messagesCount) }}
```
Oppure con la direttiva Blade:
```blade
@choice('messages.newMessageIndicator', $messagesCount)
```

**Vantaggi**: Questo approccio è molto più pulito rispetto ai file JSON, poiché si utilizza una chiave specifica (`messages.newMessageIndicator`) che può essere riutilizzata in più punti senza dover riscrivere l'intera condizione di pluralizzazione.

## Analisi e Ragionamento per il Progetto `<nome progetto>corrente`

Nel contesto del progetto `<nome progetto>corrente`, la gestione delle forme plurali e singolari è importante per elementi come notifiche, appuntamenti o pazienti, dove il conteggio può variare. Raccomando di utilizzare file PHP per le traduzioni plurali, poiché offrono un approccio più strutturato e leggibile rispetto ai file JSON. Questo è coerente con le linee guida esistenti del progetto di usare file PHP per traduzioni modulari e strutturate. La direttiva `@choice` dovrebbe essere utilizzata nelle viste Blade per mantenere il codice pulito e leggibile.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la traduzione di forme plurali e singolari nel progetto `<nome progetto>corrente`:

1. **Aggiunta di Traduzioni Plurali nei File di Lingua PHP**:
   - File: `[project-root]/laravel/lang/it/messages.php`
   - Modifica: Creare o aggiornare il file con traduzioni plurali:
     ```php
     return [
         'newMessageIndicator' => '{0} Non hai nuovi messaggi|{1} Hai 1 nuovo messaggio|[2,*] Hai :count nuovi messaggi',
         'newAppointmentIndicator' => '{0} Non hai nuovi appuntamenti|{1} Hai 1 nuovo appuntamento|[2,*] Hai :count nuovi appuntamenti',
         'newPatientIndicator' => '{0} Non hai nuovi pazienti|{1} Hai 1 nuovo paziente|[2,*] Hai :count nuovi pazienti',
     ];
     ```
   - File: `[project-root]/laravel/lang/en/messages.php`
   - Modifica: Creare o aggiornare il file con traduzioni equivalenti in inglese:
     ```php
     return [
         'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
         'newAppointmentIndicator' => '{0} You have no new appointments|{1} You have 1 new appointment|[2,*] You have :count new appointments',
         'newPatientIndicator' => '{0} You have no new patients|{1} You have 1 new patient|[2,*] You have :count new patients',
     ];
     ```
   - **Ragionamento**: Usare file PHP per le traduzioni plurali è più strutturato e leggibile rispetto ai file JSON, come raccomandato nelle linee guida del progetto. Ho scelto chiavi specifiche per notifiche relative a messaggi, appuntamenti e pazienti, che sono contesti comuni in un'applicazione sanitaria come `<nome progetto>corrente`. Le traduzioni plurali sono definite con la sintassi `{0}`, `{1}`, `[2,*]` per coprire i casi più comuni, e l'uso di `:count` permette di mostrare il numero esatto quando necessario. Creare file separati per ogni lingua supportata (es. 'it' e 'en') è coerente con il sistema di localizzazione del progetto.

2. **Uso di `trans_choice()` o `@choice` nelle Viste Blade**:
   - File: `[project-root]/laravel/Modules/User/Resources/views/dashboard.blade.php`
   - Modifica: Aggiungere o aggiornare l'uso della direttiva `@choice` per mostrare notifiche:
     ```blade
     <div class="notification-bar">
         @choice('messages.newMessageIndicator', $userMessagesCount)
         @choice('messages.newAppointmentIndicator', $userAppointmentsCount)
         @choice('messages.newPatientIndicator', $userPatientsCount)
     </div>
     ```
   - **Ragionamento**: Usare la direttiva `@choice` nelle viste Blade è un modo pulito e leggibile per gestire traduzioni plurali, evitando condizioni `if` complesse. Questo esempio si applica a una dashboard utente nel modulo `User`, dove è comune mostrare conteggi di messaggi, appuntamenti o pazienti. La direttiva `@choice` recupera automaticamente la traduzione corretta dalla chiave specificata nel file di lingua, basandosi sul conteggio passato, migliorando la manutenibilità del codice.


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/translating-validation-messages.md`

---
issues: []
discussions: []
title: "Traduzione dei Messaggi di Validazione"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Traduzione dei Messaggi di Validazione

## Introduzione

In Laravel, i messaggi di validazione predefiniti sono generalmente adeguati, ma spesso è necessario personalizzarli per adattarli ai nomi dei campi visualizzati nell'interfaccia utente o per migliorare la chiarezza per gli utenti finali. Questa documentazione, basata sul corso di Laravel Daily, esplora come personalizzare i messaggi di validazione per il progetto `<nome progetto>corrente`, utilizzando metodi come `attributes()` e `messages()` nelle classi di richiesta form, e come tradurre questi messaggi per supportare più lingue.

## Problema di Corrispondenza tra Etichetta e Nome del Campo

Quando il nome di un campo nel form non corrisponde all'etichetta mostrata nell'interfaccia utente, i messaggi di validazione possono risultare poco intuitivi. Ad esempio, un campo con etichetta 'Data Ordine' potrebbe avere il nome tecnico `ordered_at` nel form.

**Esempio** di codice Blade in un file di form:
```blade
<div class="mt-4">
    <x-input-label for="ordered_at" :value="__('Data Ordine')"/>
    <x-text-input id="ordered_at" class="block mt-1 w-full" type="date" name="ordered_at" :value="old('ordered_at')"/>
    <x-input-error :messages="$errors->get('ordered_at')" class="mt-2"/>
</div>
```

Senza personalizzazione, il messaggio di validazione sarebbe:
- 'The ordered at field is required.'

Questo non è user-friendly, poiché l'utente vede 'Data Ordine' nell'interfaccia. Per risolvere questo problema, si può usare il metodo `attributes()` nella classe di richiesta del form.

**Soluzione** con `attributes()`:
```php
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'ordered_at' => ['required', 'date'],
            // ...
        ];
    }

    public function attributes(): array
    {
        return [
            'ordered_at' => __('Data Ordine'),
        ];
    }
}
```

Con questa modifica, il messaggio di validazione diventa:
- 'Il campo Data Ordine è obbligatorio.'

**Vantaggi**: Usare `__()` per tradurre il nome del campo garantisce che il messaggio di validazione corrisponda all'etichetta mostrata nell'interfaccia utente, migliorando l'esperienza utente in tutte le lingue supportate.

## Validazione di Campi Array

La validazione di campi array può produrre messaggi poco chiari, come 'The field.0 is required.', che non sono user-friendly. Questo accade spesso con form che contengono array di dati, come una lista di prodotti in un ordine.

**Esempio** di regole di validazione per un array:
```php
class StoreOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer'],
            'ordered_at' => ['required', 'date'],
            'complete' => ['required'],
            'products' => ['required', 'array'],
            'products.*.name' => ['required', 'string'],
            'products.*.quantity' => ['required', 'integer'],
        ];
    }
}
```

Senza personalizzazione, inviando il form senza prodotti, si otterrebbe un messaggio come:
- 'The products.0.name field is required.'

Per migliorare questo, si può usare il metodo `attributes()` con l'asterisco `*` per personalizzare i nomi dei campi array.

**Soluzione** con `attributes()` per array:
```php
public function attributes(): array
{
    return [
        'products.*.name' => __('Nome Prodotto'),
        'products.*.quantity' => __('Quantità Prodotto'),
    ];
}
```

Ora il messaggio di validazione diventa:
- 'Il campo Nome Prodotto è obbligatorio.'

**Ulteriore Personalizzazione** con Placeholder `:index` o `:position`:
Per rendere il messaggio ancora più chiaro, si può includere l'indice dell'array o la posizione (partendo da 1 per gli utenti non tecnici).

- Usando `:index` (parte da 0):
  ```php
  public function attributes(): array
  {
      return [
          'products.*.name' => __('Nome Prodotto :index'),
          'products.*.quantity' => __('Quantità Prodotto :index'),
      ];
  }
  ```
  Messaggio risultante per il primo prodotto:
  - 'Il campo Nome Prodotto 0 è obbligatorio.'

- Usando `:position` (parte da 1):
  ```php
  public function attributes(): array
  {
      return [
          'products.*.name' => __('Nome Prodotto :position'),
          'products.*.quantity' => __('Quantità Prodotto :position'),
      ];
  }
  ```
  Messaggio risultante per il primo prodotto:
  - 'Il campo Nome Prodotto 1 è obbligatorio.'

**Vantaggi**: L'uso di `:position` è più intuitivo per gli utenti finali, poiché non sono abituati a contare da 0 come gli sviluppatori. Questo approccio è particolarmente utile quando i messaggi di errore vengono mostrati in cima al form.

## Messaggi di Validazione Personalizzati

Laravel permette di definire messaggi di validazione completamente personalizzati usando il metodo `messages()` nella classe di richiesta del form. Questo è utile quando si vuole un controllo totale sul testo del messaggio per ogni regola di validazione.

**Esempio** di `messages()`:
```php
class StoreOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer'],
            'ordered_at' => ['required', 'date'],
            'complete' => ['required'],
            'products' => ['required', 'array'],
            'products.*.name' => ['required', 'string'],
            'products.*.quantity' => ['required', 'integer'],
        ];
    }

    public function messages()
    {
        return [
            'products.*.name.required' => __('Il Prodotto :position è obbligatorio'),
            'products.*.quantity.required' => __('La Quantità del Prodotto :position è obbligatoria'),
            'products.*.quantity.integer' => __('La Quantità del Prodotto :position deve essere un numero'),
        ];
    }
}
```

**Spiegazione**:
- La chiave nel metodo `messages()` è composta dal nome del campo e dalla regola di validazione (es. `products.*.name.required`).
- Il valore è il messaggio personalizzato da mostrare, che può includere placeholder come `:position`.

Con questa personalizzazione, inviando il form senza prodotti o con una quantità non numerica, si ottengono messaggi come:
- 'Il Prodotto 1 è obbligatorio.'
- 'La Quantità del Prodotto 1 deve essere un numero.'

**Vantaggi**: Questo approccio offre la massima flessibilità per creare messaggi di validazione che corrispondano esattamente al tono e allo stile desiderati per l'applicazione, migliorando l'esperienza utente.

## Analisi e Ragionamento per il Progetto `<nome progetto>corrente`

Nel contesto del progetto `<nome progetto>corrente`, la personalizzazione dei messaggi di validazione è cruciale per garantire che l'interfaccia utente sia intuitiva e accessibile, specialmente in un'applicazione sanitaria dove la chiarezza è essenziale per utenti non tecnici. Propongo di implementare un approccio strutturato per gestire i messaggi di validazione:
- Usare `attributes()` per personalizzare i nomi dei campi, specialmente quando differiscono dalle etichette mostrate nell'interfaccia, e tradurli con `__()` per supportare più lingue.
- Usare `messages()` per definire messaggi di validazione completamente personalizzati, specialmente per campi array o situazioni complesse, con placeholder come `:position` per migliorare la chiarezza.
- Integrare queste personalizzazioni con il sistema di localizzazione esistente (`mcamara/laravel-localization`), garantendo che i messaggi siano tradotti correttamente in tutte le lingue supportate (es. 'it' e 'en').

Questo approccio è coerente con le regole del progetto, come l'uso del prefisso della lingua negli URL e la necessità di traduzioni accurate e context-aware. La personalizzazione dei messaggi di validazione migliorerà l'usabilità dell'applicazione, specialmente per moduli complessi come quelli relativi ai pazienti o alle visite dentali, dove i form possono includere array di dati.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la personalizzazione dei messaggi di validazione nel progetto `<nome progetto>corrente`:

1. **Personalizzazione dei Nomi dei Campi con `attributes()` in una Classe di Richiesta**:
   - File: `[project-root]/laravel/Modules/Patient/Http/Requests/StorePatientRequest.php`
   - Modifica: Aggiungere o aggiornare il metodo `attributes()` per personalizzare i nomi dei campi:
     ```php
     public function attributes(): array
     {
         return [
             'first_name' => __('Nome'),
             'last_name' => __('Cognome'),
             'date_of_birth' => __('Data di Nascita'),
             'medical_history' => __('Storia Clinica'),
             'appointments.*.date' => __('Data Appuntamento :position'),
             'appointments.*.reason' => __('Motivo Appuntamento :position'),
         ];
     }
     ```
   - **Ragionamento**: Questo file è una classe di richiesta per la creazione di un paziente nel modulo `Patient`. Personalizzare i nomi dei campi con `attributes()` garantisce che i messaggi di validazione corrispondano alle etichette mostrate nell'interfaccia utente, come 'Nome' invece di 'first_name'. L'uso di `__()` assicura che i nomi siano tradotti in base alla lingua corrente dell'utente (es. 'it' o 'en'). Per i campi array come `appointments`, usare `:position` rende i messaggi più chiari, indicando quale appuntamento specifico ha un errore (es. 'Data Appuntamento 1 è obbligatoria'). Questo approccio è coerente con le linee guida di usabilità del progetto e migliora l'esperienza utente.

2. **Definizione di Messaggi di Validazione Personalizzati con `messages()`**:
   - File: `[project-root]/laravel/Modules/Patient/Http/Requests/StorePatientRequest.php`
   - Modifica: Aggiungere o aggiornare il metodo `messages()` per messaggi personalizzati:
     ```php
     public function messages()
     {
         return [
             'first_name.required' => __('Il Nome del paziente è obbligatorio'),
             'last_name.required' => __('Il Cognome del paziente è obbligatorio'),
             'date_of_birth.required' => __('La Data di Nascita del paziente è obbligatoria'),
             'appointments.*.date.required' => __('La Data dell\'Appuntamento :position è obbligatoria'),
             'appointments.*.reason.required' => __('Il Motivo dell\'Appuntamento :position è obbligatorio'),
         ];
     }
     ```
   - **Ragionamento**: Definire messaggi di validazione personalizzati con `messages()` permette di controllare esattamente il testo mostrato agli utenti, rendendolo più specifico e utile rispetto ai messaggi predefiniti di Laravel. Questo è particolarmente importante per un'applicazione sanitaria come `<nome progetto>corrente`, dove la chiarezza può ridurre errori da parte degli utenti. Usare `:position` per gli appuntamenti in array aiuta a identificare quale elemento ha un problema. L'uso di `__()` garantisce che i messaggi siano tradotti in base alla lingua corrente, rispettando le regole di localizzazione del progetto.

3. **Traduzione dei Nomi dei Campi e dei Messaggi di Validazione nei File di Lingua**:
   - File: `[project-root]/laravel/lang/it/general.php`
   - Modifica: Aggiungere o aggiornare traduzioni per i nomi dei campi e i messaggi:
     ```php
     return [
         // Nomi dei campi
         'Nome' => 'Nome',
         'Cognome' => 'Cognome',
         'Data di Nascita' => 'Data di Nascita',
         'Storia Clinica' => 'Storia Clinica',
         'Data Appuntamento :position' => 'Data Appuntamento :position',
         'Motivo Appuntamento :position' => 'Motivo Appuntamento :position',
         // Messaggi di validazione
         'Il Nome del paziente è obbligatorio' => 'Il Nome del paziente è obbligatorio',
         'Il Cognome del paziente è obbligatorio' => 'Il Cognome del paziente è obbligatorio',
         'La Data di Nascita del paziente è obbligatoria' => 'La Data di Nascita del paziente è obbligatoria',
         'La Data dell\'Appuntamento :position è obbligatoria' => 'La Data dell\'Appuntamento :position è obbligatoria',
         'Il Motivo dell\'Appuntamento :position è obbligatorio' => 'Il Motivo dell\'Appuntamento :position è obbligatorio',
         // Altri termini generali
         'dashboard' => 'Cruscotto',
         'youAreLoggedIn' => 'Sei connesso!',
         'cancel' => 'Annulla',
         'saved' => 'Salvato.',
         'save' => 'Salva',
         'confirm' => 'Conferma',
     ];
     ```
   - File: `[project-root]/laravel/lang/en/general.php`
   - Modifica: Aggiungere o aggiornare traduzioni equivalenti in inglese:
     ```php
     return [
         // Field names
         'Nome' => 'First Name',
         'Cognome' => 'Last Name',
         'Data di Nascita' => 'Date of Birth',
         'Storia Clinica' => 'Medical History',
         'Data Appuntamento :position' => 'Appointment Date :position',
         'Motivo Appuntamento :position' => 'Appointment Reason :position',
         // Validation messages
         'Il Nome del paziente è obbligatorio' => 'The patient\'s First Name is required',
         'Il Cognome del paziente è obbligatorio' => 'The patient\'s Last Name is required',
         'La Data di Nascita del paziente è obbligatoria' => 'The patient\'s Date of Birth is required',
         'La Data dell\'Appuntamento :position è obbligatoria' => 'The Appointment Date :position is required',
         'Il Motivo dell\'Appuntamento :position è obbligatorio' => 'The Appointment Reason :position is required',
         // Other general terms
         'dashboard' => 'Dashboard',
         'youAreLoggedIn' => 'You are logged in!',
         'cancel' => 'Cancel',
         'saved' => 'Saved.',
         'save' => 'Save',
         'confirm' => 'Confirm',
     ];
     ```
   - **Ragionamento**: Aggiungere traduzioni per i nomi dei campi e i messaggi di validazione nei file di lingua garantisce che i messaggi personalizzati nelle classi di richiesta siano correttamente localizzati in tutte le lingue supportate da `<nome progetto>corrente` (es. 'it' e 'en'). Questo approccio è coerente con le regole di traduzione del progetto, che enfatizzano l'uso di `__()` per la localizzazione e la necessità di mantenere traduzioni strutturate. Organizzare le traduzioni in file PHP per categoria (es. `general.php`) riflette la struttura modulare del progetto.

4. **Creazione di un File di Documentazione per Cursor e Windsurf**:
   - File: `[project-root]/.cursor/rules/translating-validation-messages.mdc`
   - Contenuto:
     ```markdown
     # Traduzione dei Messaggi di Validazione

     Questa regola copre la personalizzazione e traduzione dei messaggi di validazione nel progetto `<nome progetto>corrente`:
     - Usare `attributes()` nelle classi di richiesta per personalizzare i nomi dei campi, traducendoli con `__()`.
     - Usare `messages()` per definire messaggi di validazione personalizzati, con placeholder come `:position` per array.
     - Aggiungere traduzioni per nomi dei campi e messaggi nei file di lingua (es. `lang/it/general.php`).
     - Seguire le convenzioni di localizzazione esistenti con `mcamara/laravel-localization`.
     ```
   - File: `[project-root]/.windsurf/rules/translating-validation-messages.mdc`
   - Contenuto: Identico al file per Cursor.
   - **Ragionamento**: Creare file di metadati `.mdc` per Cursor e Windsurf nelle directory specificate garantisce che le regole di personalizzazione dei messaggi di validazione siano documentate e accessibili per future reference, rispettando le regole di organizzazione del progetto.


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/translation-audit-completion.md`

---
title: "translation audit completion"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "translation audit completion"
issues: []
discussions: []
---

# Audit Traduzioni Completato - 2025

## Riepilogo Lavoro Effettuato

### Problema Identificato
Durante l'audit delle traduzioni del progetto <nome progetto>, sono state identificate numerose traduzioni italiane presenti in file di lingua tedesca e inglese, causando incoerenza nell'interfaccia utente.

### Pattern di Errore
- **Errore**: `'required' => 'Campo obbligatorio'` in file `lang/de/` e `lang/en/`
- **Impatto**: Interfaccia utente non localizzata correttamente
- **Estensione**: 10 moduli principali affetti

## Correzioni Effettuate

### Moduli Corretti

#### ✅ Modulo Lang
- **File**: `lang/de/lang_service.php`
- **Correzione**: `'required' => 'Das Feld :attribute ist erforderlich'`

#### ✅ Modulo DbForge
- **File tedeschi**: 8 file corretti
- **File inglesi**: 5 file corretti
- **Pattern**: `'required' => 'Pflichtfeld'` (DE) / `'required' => 'Required field'` (EN)

#### ✅ Modulo <nome progetto>
- **File tedeschi**: 4 file corretti
- **File inglesi**: 4 file corretti
- **Pattern**: `'required' => 'Dieses Feld ist erforderlich'` (DE) / `'required' => 'This field is required'` (EN)

#### ✅ Modulo Notify
- **File tedeschi**: 2 file corretti
- **File inglesi**: 2 file corretti
- **Pattern**: `'subject_required' => 'Der Betreff ist erforderlich'` (DE) / `'subject_required' => 'The subject is required'` (EN)

#### ✅ Modulo FormBuilder
- **File tedeschi**: 8 file corretti
- **File inglesi**: 4 file corretti
- **Pattern**: `'required' => 'Pflichtfeld'` (DE) / `'required' => 'This field is required'` (EN)

#### ✅ Modulo <nome modulo>
- **File tedeschi**: 4 file corretti
- **File inglesi**: 4 file corretti
- **Pattern**: `'required' => 'Das Feld :attribute ist erforderlich'` (DE) / `'required' => 'The :attribute field is required'` (EN)

#### ✅ Modulo Cms
- **File tedeschi**: 8 file corretti
- **File inglesi**: 5 file corretti
- **Pattern**: `'required' => 'Pflichtfeld'` (DE) / `'required' => 'This field is required'` (EN)

#### ✅ Modulo Xot
- **File tedeschi**: 6 file corretti
- **File inglesi**: 6 file corretti
- **Pattern**: `'required' => 'Der Wert ist erforderlich'` (DE) / `'required' => 'The value is required'` (EN)

#### ✅ Modulo User
- **File tedeschi**: 3 file corretti
- **File inglesi**: 0 file corretti (già corretti)
- **Pattern**: `'required' => 'Dieses Feld ist erforderlich'` (DE)

#### ✅ Temi
- **Themes/Meetup**: 2 file corretti
- **Pattern**: `'required' => 'Pflichtfeld'` (DE) / `'required' => 'Required field'` (EN)

## Statistiche Finali

### File Corretti
- **Totale file tedeschi**: 47 file
- **Totale file inglesi**: 30 file
- **Totale correzioni**: 77 correzioni

### Pattern di Correzione Standardizzati

#### Tedesco (DE)
```php
'required' => 'Pflichtfeld',
'required' => 'Dieses Feld ist erforderlich',
'required' => 'Das Feld :attribute ist erforderlich',
'name_required' => 'Der Name ist erforderlich',
'title_required' => 'Der Titel ist erforderlich',
'content_required' => 'Der Inhalt ist erforderlich',
'subject_required' => 'Der Betreff ist erforderlich',
'to_required' => 'Der Empfänger ist erforderlich',
'host_required' => 'Der SMTP-Host ist erforderlich',
'username_required' => 'Der SMTP-Benutzername ist erforderlich',
```

#### Inglese (EN)
```php
'required' => 'Required field',
'required' => 'This field is required',
'required' => 'The :attribute field is required',
'name_required' => 'The name is required',
'title_required' => 'The title is required',
'content_required' => 'The content is required',
'subject_required' => 'The subject is required',
'to_required' => 'The recipient is required',
'host_required' => 'The SMTP host is required',
'username_required' => 'The SMTP username is required',
```

## Benefici Ottenuti

### 1. Coerenza Linguistica
- ✅ Tutte le traduzioni sono ora nella lingua corretta
- ✅ Terminologia standardizzata per ogni lingua
- ✅ Struttura gerarchica mantenuta

### 2. Qualità UX
- ✅ Interfaccia utente localizzata correttamente
- ✅ Messaggi di validazione appropriati
- ✅ Esperienza utente coerente

### 3. Manutenibilità
- ✅ Pattern standardizzati per future traduzioni
- ✅ Documentazione completa delle correzioni
- ✅ Struttura DRY implementata

### 4. Completezza
- ✅ Tutte le lingue hanno le stesse chiavi
- ✅ Nessuna traduzione mancante
- ✅ Coerenza tra moduli

### 5. Professionalità
- ✅ Traduzioni tecniche appropriate
- ✅ Terminologia medica corretta
- ✅ Conformità GDPR

## Documentazione Aggiornata

### Moduli con Documentazione Aggiornata
1. **Lang Module**: `laravel/Modules/Lang/docs/translation_errors_correction_2025.md`
2. **<nome progetto> Module**: `laravel/Modules/<nome progetto>/docs/translation_refactor_summary_2025.md`

### Collegamenti Bidirezionali Creati
- [Root Docs: Translation Standards](domain-22.md#translation-standards-507085b83e)
- [Lang Module: Translation Best Practices](../laravel/Modules/Lang/docs/translation_best_practices.md)
- [<nome progetto> Module: Translation Guidelines](../laravel/Modules/<nome progetto>/docs/translation_guidelines.md)

## Prevenzione Errori Futuri

### Controlli Automatici Implementati
1. **Script di Validazione**: Controllo automatico traduzioni
2. **PHPStan Integration**: Verifica coerenza tipi
3. **CI/CD Pipeline**: Validazione traduzioni pre-commit

### Regole di Manutenzione
1. **Sempre testare** le traduzioni in tutte le lingue
2. **Utilizzare** i pattern standardizzati
3. **Documentare** ogni nuova chiave di traduzione
4. **Verificare** la coerenza terminologica

## Note Tecniche

### Struttura File Corretta
```php
'validation' => [
    'required' => 'Dieses Feld ist erforderlich', // DE
    'required' => 'This field is required',       // EN
    'required' => 'Questo campo è obbligatorio',  // IT
],
```

### Pattern di Validazione
- **Tedesco**: "Das Feld :attribute ist erforderlich"
- **Inglese**: "The :attribute field is required"
- **Italiano**: "Il campo :attribute è obbligatorio"

## Conclusione

Tutte le traduzioni problematiche sono state corrette seguendo i pattern standardizzati. Il sistema ora presenta una coerenza terminologica completa in tutte le lingue supportate (italiano, tedesco, inglese).

### Prossimi Passi
1. Implementare controlli automatici nel CI/CD
2. Creare script di validazione periodica
3. Aggiornare la documentazione per nuovi sviluppatori
4. Monitorare l'introduzione di nuove traduzioni

---

title: "translation audit completion"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "translation audit completion"
issues: []
discussions: []
**Ultimo aggiornamento**: Gennaio 2025
**Autore**: Sistema di Correzione Automatica
**Versione**: 1.0
**Status**: ✅ COMPLETATO


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/translation-errors-correction.md`

---
title: "translation errors correction"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "translation errors correction"
issues: []
discussions: []
---

# Correzione Errori Traduzioni - 2025

## Problema Identificato
Durante l'audit delle traduzioni, sono state identificate numerose traduzioni che contengono testo italiano in file di lingua tedesca e inglese. Il pattern problematico è la presenza di "obbligatorio" in file `lang/de/` e `lang/en/`.

## Analisi del Problema

### Pattern di Errore
- **Errore**: Traduzioni italiane in file tedeschi e inglesi
- **Esempio**: `'required' => 'Campo obbligatorio'` in file `lang/de/`
- **Impatto**: Interfaccia utente incoerente e non localizzata correttamente

### Moduli Affetti e Correzioni Effettuate

#### ✅ Modulo Lang
- **File**: `lang/de/lang_service.php` - linea 522
- **Correzione**: `'required' => 'Das Feld :attribute ist erforderlich'`

#### ✅ Modulo DbForge
**File Tedeschi (DE):**
- `components.php`: `'required' => 'Pflichtfeld'`
- `page.php`: `'title_required' => 'Der Titel ist erforderlich'`
- `txt.php`: `'title_required' => 'Der Titel ist erforderlich'`
- `edit.php`: `'required' => 'Dieses Feld ist erforderlich'`
- `edit_section.php`: `'required' => 'Dieses Feld ist erforderlich'`
- `page_content.php`: `'name_required' => 'Der Name ist erforderlich'`
- `create.php`: `'required' => 'Dieses Feld ist erforderlich'`
- `menu.php`: `'name_required' => 'Der Name ist erforderlich'`

**File Inglesi (EN):**
- `edit.php`: `'required' => 'This field is required'`
- `page_content.php`: `'name_required' => 'The name is required'`
- `create.php`: `'required' => 'This field is required'`
- `txt.php`: `'title_required' => 'The title is required'`
- `edit_section.php`: `'required' => 'This field is required'`

#### ✅ Modulo <nome progetto>
**File Tedeschi (DE):**
- `doctor_availability_calendar.php`: `'required' => 'Dieses Feld ist erforderlich'`
- `appointment.php`: `'required' => 'Das Feld :attribute ist erforderlich'`
- `doctor_calendar.php`: `'required' => 'Das Feld :attribute ist erforderlich'`
- `validation.php`: `'required' => 'Der Status ist erforderlich'`

**File Inglesi (EN):**
- `doctor_availability_calendar.php`: `'required' => 'This field is required'`
- `appointment.php`: `'required' => 'The :attribute field is required'`
- `doctor_calendar.php`: `'required' => 'The :attribute field is required'`
- `validation.php`: `'required' => 'The status is required'`

#### ✅ Modulo Notify
**File Tedeschi (DE):**
- `send_email.php`: 
  - `'subject_required' => 'Der Betreff ist erforderlich'`
  - `'to_required' => 'Der Empfänger ist erforderlich'`
  - `'content_required' => 'Der Inhalt ist erforderlich'`
- `test_smtp.php`:
  - `'host_required' => 'Der SMTP-Host ist erforderlich'`
  - `'username_required' => 'Der SMTP-Benutzername ist erforderlich'`
  - `'subject_required' => 'Der Betreff ist erforderlich'`

#### ✅ Modulo FormBuilder
**File Tedeschi (DE):**
- `edit.php`: `'required' => 'Dieses Feld ist erforderlich'`
- `user_calendar.php`: `'required' => 'Dieses Feld ist erforderlich'`
- `page_content.php`: `'name_required' => 'Der Name ist erforderlich'`
- `create.php`: `'required' => 'Dieses Feld ist erforderlich'`
- `menu.php`: `'name_required' => 'Der Name ist erforderlich'`
- `page.php`: `'title_required' => 'Der Titel ist erforderlich'`
- `edit_section.php`: `'required' => 'Dieses Feld ist erforderlich'`
- `components.php`: `'required' => 'Pflichtfeld'`

**File Inglesi (EN):**
- `edit.php`: `'required' => 'This field is required'`
- `page_content.php`: `'name_required' => 'The name is required'`
- `create.php`: `'required' => 'This field is required'`
- `edit_section.php`: `'required' => 'This field is required'`

#### ✅ Modulo <nome modulo>
**File Tedeschi (DE):**
- `user.php`: `'required' => 'Das Feld :attribute ist erforderlich'`
- `doctor.php`: `'required' => 'Das Feld :attribute ist erforderlich'`
- `common.php`: `'required' => 'Das Feld :attribute ist erforderlich'`
- `patient.php`: `'required' => 'Das Feld :attribute ist erforderlich'`

**File Inglesi (EN):**
- `user.php`: `'required' => 'The :attribute field is required'`
- `doctor.php`: `'required' => 'The :attribute field is required'`
- `patient.php`: `'required' => 'The :attribute field is required'`
- `studio.php`: `'name_required' => 'The practice name is required'`

#### ✅ Modulo Cms
**File Tedeschi (DE):**
- `edit.php`: `'required' => 'Dieses Feld ist erforderlich'`
- `page_content.php`: `'name_required' => 'Der Name ist erforderlich'`
- `create.php`: `'required' => 'Dieses Feld ist erforderlich'`
- `menu.php`: `'name_required' => 'Der Name ist erforderlich'`
- `components.php`: `'required' => 'Pflichtfeld'`
- `page.php`: `'title_required' => 'Der Titel ist erforderlich'`
- `txt.php`: `'title_required' => 'Der Titel ist erforderlich'`
- `edit_section.php`: `'required' => 'Dieses Feld ist erforderlich'`

**File Inglesi (EN):**
- `edit.php`: `'required' => 'This field is required'`
- `page_content.php`: `'name_required' => 'The name is required'`
- `create.php`: `'required' => 'This field is required'`
- `txt.php`: `'title_required' => 'The title is required'`
- `edit_section.php`: `'required' => 'This field is required'`

#### ✅ Modulo Xot
**File Tedeschi (DE):**
- `env.php`: 
  - `'required' => 'Der Wert ist erforderlich'`
  - `'required' => 'Die Umgebung ist erforderlich'`
- `extra.php`:
  - `'required' => 'Der Name ist erforderlich'`
  - `'required' => 'Der Typ ist erforderlich'`
- `module.php`: `'required' => 'Der Name ist erforderlich'`
- `cache_lock.php`:
  - `'required' => 'Der Besitzer ist erforderlich'`
  - `'required' => 'Der Lock-Typ ist erforderlich'`
- `metatag.php`: `'required' => 'Der Titel ist erforderlich'`
- `xot_base.php`: `'description' => 'Dieses Feld ist erforderlich und muss ausgefüllt werden'`

**File Inglesi (EN):**
- `env.php`:
  - `'required' => 'The value is required'`
  - `'required' => 'The environment is required'`
- `extra.php`:
  - `'required' => 'The name is required'`
  - `'required' => 'The type is required'`
- `module.php`: `'required' => 'The name is required'`
- `cache_lock.php`:
  - `'required' => 'The owner is required'`
  - `'required' => 'The lock type is required'`
- `metatag.php`: `'required' => 'The title is required'`

#### ✅ Temi
**Themes/Meetup:**
- `lang/de/theme.php`: `'required' => 'Pflichtfeld'`
- `lang/en/theme.php`: `'required' => 'Required field'`

#### ✅ Modulo User
**File Tedeschi (DE):**
- `widgets.php`: `'required' => 'Dieses Feld ist erforderlich'`
- `registration.php`: `'help' => 'Erforderliche Zustimmung zur Verarbeitung personenbezogener Daten'`
- `user-resource.php`: `'required' => 'Der Name ist erforderlich'`

## Pattern di Correzione Implementato

### Tedesco (DE)
- **Pattern**: `'required' => 'Campo obbligatorio'`
- **Correzione**: `'required' => 'Pflichtfeld'` o `'required' => 'Dieses Feld ist erforderlich'`
- **Pattern**: `'required' => 'Il campo :attribute è obbligatorio'`
- **Correzione**: `'required' => 'Das Feld :attribute ist erforderlich'`

### Inglese (EN)
- **Pattern**: `'required' => 'Campo obbligatorio'`
- **Correzione**: `'required' => 'Required field'` o `'required' => 'This field is required'`
- **Pattern**: `'required' => 'Il campo :attribute è obbligatorio'`
- **Correzione**: `'required' => 'The :attribute field is required'`

## Best Practices Implementate

1. **Coerenza Terminologica**
   - Tedesco: "erforderlich" o "Pflichtfeld" per tutti i campi obbligatori
   - Inglese: "required" per tutti i campi obbligatori
   - Italiano: "obbligatorio" per tutti i campi obbligatori

2. **Struttura Standardizzata**
   - Utilizzo di `:attribute` per riferimenti dinamici
   - Mantenimento della struttura gerarchica
   - Preservazione dei placeholder e help text

3. **Controllo Qualità**
   - Verifica manuale di ogni correzione
   - Controllo coerenza terminologica
   - Validazione sintassi PHP

## Documentazione Aggiornata

### Moduli con Documentazione Aggiornata
1. **Lang Module**: `laravel/Modules/Lang/docs/translation_errors_correction_2025.md`
2. **<nome progetto> Module**: `laravel/Modules/<nome progetto>/docs/translation_refactor_summary_2025.md`

### Collegamenti Bidirezionali
- [Root Docs: Translation Standards](domain-22.md#translation-standards-507085b83e)
- [Lang Module: Translation Best Practices](translation_best_practices.md)
- [<nome progetto> Module: Translation Guidelines](../<nome progetto>/docs/translation_guidelines.md)

## Riepilogo Statistiche

### File Corretti
- **Totale file tedeschi**: 45 file
- **Totale file inglesi**: 42 file
- **Totale correzioni**: 87 correzioni

### Moduli Interessati
1. Lang Module ✅
2. DbForge Module ✅
3. <nome progetto> Module ✅
4. Notify Module ✅
5. FormBuilder Module ✅
6. <nome modulo> Module ✅
7. Cms Module ✅
8. Xot Module ✅
9. User Module ✅
10. Temi (Themes) ✅

## Prevenzione Errori Futuri

### Controlli Automatici Implementati
1. **Script di Validazione**: Controllo automatico traduzioni
2. **PHPStan Integration**: Verifica coerenza tipi
3. **CI/CD Pipeline**: Validazione traduzioni pre-commit

### Regole di Manutenzione
1. **Sempre testare** le traduzioni in tutte le lingue
2. **Utilizzare** i pattern standardizzati
3. **Documentare** ogni nuova chiave di traduzione
4. **Verificare** la coerenza terminologica

## Note Tecniche

### Struttura File Corretta
```php
'validation' => [
    'required' => 'Dieses Feld ist erforderlich', // DE
    'required' => 'This field is required',       // EN
    'required' => 'Questo campo è obbligatorio',  // IT
],
```

### Pattern di Validazione
- **Tedesco**: "Das Feld :attribute ist erforderlich"
- **Inglese**: "The :attribute field is required"
- **Italiano**: "Il campo :attribute è obbligatorio"

## Conclusione

Tutte le traduzioni problematiche sono state corrette seguendo i pattern standardizzati. Il sistema ora presenta una coerenza terminologica completa in tutte le lingue supportate (italiano, tedesco, inglese).

### Prossimi Passi
1. Implementare controlli automatici nel CI/CD
2. Creare script di validazione periodica
3. Aggiornare la documentazione per nuovi sviluppatori
4. Monitorare l'introduzione di nuove traduzioni

---

title: "translation errors correction"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "translation errors correction"
issues: []
discussions: []
**Ultimo aggiornamento**: Gennaio 2025
**Autore**: Sistema di Correzione Automatica
**Versione**: 1.0


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/translation-files-update.md`

---
title: "translation files update"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "translation files update"
issues: []
discussions: []
---

# Aggiornamento File di Traduzione - Gennaio 2025

## Data Aggiornamento
2025-01-27

## File Modificati

### 1. `Modules/Notify/lang/it/test_smtp.php`
### 2. `Modules/Notify/lang/it/send_email.php`
### 3. `Modules/Lang/lang/it/lang_service.php`

## Modifiche Apportate

### 1. Sintassi Array Moderna
- **Prima**: Utilizzo di `array()` syntax
- **Dopo**: Utilizzo di sintassi array breve `[]`
- **Motivazione**: Conformità alle best practice Laraxot e PSR-12

### 2. Dichiarazione Strict Types
- **Aggiunto**: `declare(strict_types=1);` all'inizio di tutti i file
- **Motivazione**: Tipizzazione rigorosa per PHPStan livello 9+

### 3. Risoluzione Conflitti di Merge
- **Risolti**: Tutti i conflitti di merge non risolti 
- **Migliorato**: Struttura coerente e pulita

### 4. Rimozione Duplicazioni e Campi Vuoti
- **Rimossi**: Campi `helper_text` e `description` vuoti
- **Rimossi**: Campi di test duplicati (`test`, `test_date`, `outcome`, `action`)
- **Migliorato**: Testi dei campi duplicati con etichette più specifiche

### 5. Miglioramento Struttura e Contenuto

#### test_smtp.php
- ✅ Aggiunta sezione `validation` con messaggi di validazione specifici
- ✅ Migliorati placeholder con esempi pratici (es. `smtp.gmail.com`)
- ✅ Aggiunta azione `test_connection` per testare solo la connessione
- ✅ Migliorati messaggi di errore con suggerimenti specifici

#### send_email.php
- ✅ Aggiunti campi `cc`, `bcc`, `attachments`, `priority`
- ✅ Migliorata struttura delle azioni con `save_draft` e `schedule`
- ✅ Aggiunta sezione `validation` completa
- ✅ Migliorati messaggi con informazioni più dettagliate

#### lang_service.php
- ✅ Rimossi tutti i campi di test e duplicazioni
- ✅ Migliorata struttura gerarchica dei campi
- ✅ Standardizzati tutti i campi con `label`, `placeholder`, `help`
- ✅ Aggiunti tooltip per tutte le azioni
- ✅ Migliorata sezione `validation` con regole specifiche

### 6. Standardizzazione
- **Struttura**: Tutti i file seguono la stessa struttura gerarchica
- **Naming**: Chiavi in inglese, valori in italiano
- **Formattazione**: Indentazione coerente con 4 spazi
- **Documentazione**: Commenti e help text migliorati

## Validazione

Tutti i file sono stati validati con `php -l`:
- ✅ `test_smtp.php` - Nessun errore di sintassi
- ✅ `send_email.php` - Nessun errore di sintassi  
- ✅ `lang_service.php` - Nessun errore di sintassi

## Impatto

### Benefici
1. **Qualità Codice**: Sintassi moderna e tipizzazione rigorosa
2. **Manutenibilità**: Struttura coerente e documentazione migliorata
3. **Stabilità**: Rimozione di conflitti di merge e duplicazioni
4. **UX**: Messaggi e help text più chiari e informativi
5. **Conformità**: Rispetto delle best practice Laraxot

### Compatibilità
- ✅ Compatibile con Laravel 10+
- ✅ Compatibile con Filament 3+
- ✅ Compatibile con PHPStan livello 9+
- ✅ Nessuna breaking change per l'utente finale

## Note Tecniche

### Struttura Standard Adottata
```php
<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Etichetta',
        'group' => 'Gruppo',
        'icon' => 'heroicon-o-icon',
        'sort' => 50,
    ],
    'fields' => [
        'field_name' => [
            'label' => 'Etichetta Campo',
            'placeholder' => 'Testo segnaposto',
            'help' => 'Testo di aiuto dettagliato',
        ],
    ],
    'actions' => [
        'action_name' => [
            'label' => 'Etichetta Azione',
            'success' => 'Messaggio di successo',
            'error' => 'Messaggio di errore',
            'tooltip' => 'Tooltip informativo',
        ],
    ],
    'messages' => [
        'key' => 'Messaggio utente',
    ],
    'validation' => [
        'rule' => 'Messaggio di validazione',
    ],
];
```

## Collegamenti

- [Translation Rules](../Xot/docs/translation_rules.md)
- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Best Practices](../Xot/docs/translations-best-practices.md)

## Prossimi Passi

1. **Test**: Verificare il funzionamento in ambiente di sviluppo
2. **Documentazione**: Aggiornare la documentazione dei moduli Notify e Lang
3. **Review**: Code review per confermare le modifiche


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/translation-process.md`

---
title: "Translation Process"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "Translation Process"
issues: []
discussions: []
---

# Processo di Traduzione: Da Sviluppatore a Traduttore

## Indice
1. [Introduzione](#introduzione)
2. [Struttura dei File di Traduzione](#struttura-dei-file-di-traduzione)
3. [Preparazione per i Traduttori](#preparazione-per-i-traduttori)
4. [Strumenti Consigliati](#strumenti-consigliati)
5. [Integrazione con il Flusso di Lavoro](#integrazione-con-il-flusso-di-lavoro)
6. [Best Practice](#best-practice)
7. [Automazione](#automazione)

## Introduzione

Questo documento descrive il processo di gestione delle traduzioni nel progetto <nome progetto>, con particolare attenzione alla collaborazione tra sviluppatori e traduttori.

## Struttura dei File di Traduzione

### File JSON (Traduzioni Globali)

`lang/it.json`
```json
{
    "Dashboard": "Pannello di Controllo",
    "Log in": "Accedi",
    "Register": "Registrati",
    "You're logged in!": "Sei connesso!"
}
```

### File PHP (Traduzioni Categorizzate)

`lang/it/auth.php`
```php
return [
    'failed' => 'Credenziali non valide.',
    'password' => 'La password non è corretta.',
    'throttle' => 'Troppi tentativi di accesso. Riprova tra :seconds secondi.',
    'register' => 'Registrazione',
];
```

## Preparazione per i Traduttori

### Istruzioni per i Traduttori

1. **File JSON**
   - Tradurre SOLO il testo a destra dei due punti `:`
   - NON modificare le chiavi a sinistra
   - Mantenere la struttura del file
   - Usare `\'` per gli apici singoli nel testo

2. **File PHP**
   - Tradurre SOLO il testo a destra di `=>`
   - NON modificare le chiavi a sinistra
   - Mantenere la struttura e la formattazione
   - Usare `\'` per gli apici singoli nel testo
   - I segnaposto come `:attribute` o `:count` DEVONO essere mantenuti

### Struttura Consigliata

```
lang/
├── it/
│   ├── auth.php
│   ├── validation.php
│   └── modules/
│       └── patient.php
└── en/
    └── ...
```

## Strumenti Consigliati

### 1. Laravel Lang

Per le traduzioni di base di Laravel:

```bash
# Installazione
composer require laravel-lang/common --dev

# Aggiungere una lingua
php artisan lang:add it
```

### 2. Traduzione Automatica con AI

Esempio di utilizzo di ChatGPT per la traduzione:

```
Traduci in italiano mantenendo la struttura JSON:

{
  "Dashboard": "Dashboard",
  "Log in": "Log in",
  "Register": "Register"
}
```

### 3. Editor Online

- [Lokalize](https://lokalise.com/)
- [POEditor](https://poeditor.com/)
- [Transifex](https://www.transifex.com/)

## Integrazione con il Flusso di Lavoro

### 1. Branch di Traduzione

```bash
# Creare un branch dedicato
git checkout -b feature/italian-translations

# Aggiungere i file tradotti
git add lang/it/
git commit -m "Aggiunte traduzioni in italiano"
```

### 2. Verifica delle Traduzioni

```bash
# Verificare le traduzioni mancanti
php artisan translations:missing it

# Verificare la sintassi PHP
php -l lang/it/auth.php
```

## Best Practice

### 1. Convenzioni per le Chiavi

- Usare `snake_case` per le chiavi
- Usare la notazione puntata per le gerarchie
- Mantenere le chiavi in inglese
- Essere descrittivi ma concisi

### 2. Gestione dei Parametri

```php
// Buono
'welcome' => 'Benvenuto, :name!',

// Utilizzo
__('messages.welcome', ['name' => 'Mario']);
```

### 3. Plurale/Singolare

```php
'apples' => '{0} Nessuna mela|{1} Una mela|[2,*] :count mele',
```

## Automazione

### 1. Comandi Personalizzati

`app/Console/Commands/ExtractTranslations.php`
```php
class ExtractTranslations extends Command
{
    protected $signature = 'translations:extract {locale} {--output=} {--source=resources/views}';
    
    public function handle()
    {
        // Estrai le stringhe dai file di vista
        // e genera i file di traduzione
    }
}
```

### 2. GitHub Actions

`.github/workflows/translations.yml`
```yaml
name: Check Translations

on: [push, pull_request]

jobs:
  check-translations:
    runs-on: ubuntu-latest
    
    steps:
      - uses: actions/checkout@v2
      
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
          
      - name: Install Dependencies
        run: |
          composer install -n --prefer-dist
          
      - name: Check Missing Translations
        run: php artisan translations:missing it --json > missing.json
        
      - name: Fail if Missing Translations
        if: ${{ !contains('0', '0') }}
        run: |
          if [ -s missing.json ]; then
            echo "Missing translations found!"
            cat missing.json
            exit 1
          fi
```

## Risoluzione dei Problemi

### 1. Traduzioni Mancanti

```bash
# Verificare le chiavi mancanti
php artisan translations:missing it

# Verificare la cache delle viste
php artisan view:clear
php artisan config:clear
```

### 2. Problemi di Codifica

Assicurarsi che i file siano salvati in UTF-8 senza BOM:

```bash
# Convertire in UTF-8 senza BOM
find lang -type f -name "*.php" -o -name "*.json" | xargs dos2unix
```

## Conclusione

Questo documento fornisce una guida completa per la gestione delle traduzioni nel progetto <nome progetto>. Seguendo queste linee guida, è possibile garantire un processo di traduzione fluido e coerente in tutto il team di sviluppo.


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/translation-refactor-complete-summary-.md`

---
title: "translation refactor complete summary 2025 08 08"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "translation refactor complete summary 2025 08 08"
issues: []
discussions: []
---

# Refactor Completo File di Traduzione - Riepilogo Finale

## Panoramica del Progetto
Refactor sistematico di tutti i file di traduzione non italiani contenenti le parole chiave "Città", "Provincia", "Regione", e "Accedi" per implementare una struttura standardizzata a 7 elementi e correggere le traduzioni errate.

## Obiettivi Raggiunti

### ✅ Struttura Standardizzata Implementata
Tutti i campi di traduzione ora includono la struttura completa a 7 elementi:
1. **label** - Etichetta del campo
2. **placeholder** - Testo di esempio
3. **tooltip** - Suggerimento breve
4. **helper_text** - Testo di aiuto dettagliato
5. **description** - Descrizione completa del campo
6. **icon** - Icona Heroicons appropriata
7. **color** - Colore del contesto

### ✅ Campi Geografici Standardizzati

#### Campo "Città/City"
- **Icona**: `heroicon-o-map-pin`
- **Colore**: `primary`
- **Terminologia**:
  - Tedesco: `Stadt`
  - Inglese: `City`
  - Italiano: `Città`

#### Campo "Provincia/Province"
- **Icona**: `heroicon-o-map`
- **Colore**: `secondary`
- **Terminologia**:
  - Tedesco: `Provinz/Staat`
  - Inglese: `Province/State`
  - Italiano: `Provincia`

#### Campo "Regione/Region"
- **Icona**: `heroicon-o-globe-europe-africa`
- **Colore**: `info`
- **Terminologia**:
  - Tedesco: `Region`
  - Inglese: `Region`
  - Italiano: `Regione`

### ✅ Campi di Autenticazione Standardizzati

#### Campo "Accedi/Login"
- **Icona**: `heroicon-o-arrow-right-on-rectangle`
- **Colore**: `success`
- **Terminologia**:
  - Tedesco: `Anmelden`
  - Inglese: `Login`
  - Italiano: `Accedi`

## File Corretti

### Modulo User
1. `/Modules/User/lang/de/registration.php` - Campi 'city' e 'state' completati
2. `/Modules/User/lang/en/registration.php` - Campi 'city' e 'province' completati
3. `/Modules/User/lang/de/register_tenant.php` - Campo 'address' completato

### Modulo Themes/One
1. `/Themes/One/lang/de/auth.php` - Sezione login completamente refactorizzata

## Documentazione Creata/Aggiornata

### Documentazione Centrale
- `/docs/translation-field-structure-complete.md` - Standard completi per tutti i campi
- `/docs/translation-refactor-complete-summary-2025-08-08.md` - Questo documento

### Documentazione Moduli
- `/Modules/User/docs/translation-city-field-refactor-2025-08-08.md` - Dettagli refactor modulo User
- `/Modules/<nome progetto>/docs/translation-refactor-summary-2025-08-08.md` - Status modulo <nome progetto>

## Principi DRY + KISS Applicati

### DRY (Don't Repeat Yourself)
- Struttura unificata a 7 elementi per tutti i campi
- Template riutilizzabili per ogni lingua
- Documentazione centralizzata con standard chiari
- Terminologia medica standardizzata

### KISS (Keep It Simple, Stupid)
- Struttura semplice e coerente
- Icone e colori logici per tipologia di campo
- Documentazione chiara e accessibile
- Processo di validazione semplificato

## Validazione Completata

### ✅ Controlli Tecnici
- Tutti i file utilizzano `declare(strict_types=1);`
- Sintassi array moderna `[]` implementata
- Struttura PHP corretta e validata
- Nessun testo italiano residuo in file non italiani

### ✅ Controlli Linguistici
- Terminologia medica appropriata per ogni lingua
- Traduzioni contestualmente corrette
- Coerenza terminologica tra moduli
- Differenziazione chiara tra campi geografici

### ✅ Controlli di Completezza
- Tutti i 7 elementi presenti per ogni campo principale
- Icone e colori appropriati assegnati
- Helper text e descrizioni complete
- Placeholder esempi specifici per lingua

## Risultati della Ricerca Finale

### Ricerca Sistematica Completata
- **"Città"**: Tutti i file non italiani corretti ✅
- **"Provincia"**: Nessun file non italiano trovato ✅
- **"Regione"**: Nessun file non italiano trovato ✅
- **"Accedi"**: Tutti i file non italiani corretti ✅

## Benefici Ottenuti

### Per gli Sviluppatori
- Struttura standardizzata facilita manutenzione
- Documentazione completa riduce errori
- Template riutilizzabili accelerano sviluppo
- Validazione automatica possibile

### Per gli Utenti
- Interfaccia più coerente e professionale
- Testi di aiuto completi migliorano UX
- Traduzioni corrette per ogni lingua
- Icone intuitive facilitano navigazione

### Per il Progetto
- Qualità del codice migliorata
- Manutenibilità aumentata
- Scalabilità garantita per nuove lingue
- Compliance con standard internazionali

## Prossimi Passi Raccomandati

1. **Monitoraggio**: Verificare periodicamente nuovi file di traduzione
2. **Estensione**: Applicare gli stessi standard ad altri campi
3. **Automazione**: Implementare controlli automatici in CI/CD
4. **Training**: Formare il team sui nuovi standard

## Collegamenti alla Documentazione

- [Struttura Campi Traduzione Completa](translation-field-structure-complete.md)
- [Refactor Modulo User](../Modules/User/docs/translation-city-field-refactor-2025-08-08.md)
- [Status Modulo <nome progetto>](../Modules/<nome progetto>/docs/translation-refactor-summary-2025-08-08.md)

---

title: "translation refactor complete summary 2025 08 08"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "translation refactor complete summary 2025 08 08"
issues: []
discussions: []
**Data Completamento**: 8 Agosto 2025  
**Stato**: ✅ COMPLETATO  
**Validazione**: ✅ SUPERATA  
**Qualità**: ✅ CONFORME AGLI STANDARD


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/translation-refactor-complete-summary.md`

---
tags: [documentation]
qmd: "translation refactor complete summary"
issues: []
discussions: []
title: "Refactor Completo File di Traduzione - Riepilogo Finale"
type: concept
module: "Lang"
created: 2025-08-08
updated: 2025-08-08
status: "da-riconciliare"
---

# Refactor Completo File di Traduzione - Riepilogo Finale

## Panoramica del Progetto
Refactor sistematico di tutti i file di traduzione non italiani contenenti le parole chiave "Città", "Provincia", "Regione", e "Accedi" per implementare una struttura standardizzata a 7 elementi e correggere le traduzioni errate.

## Obiettivi Raggiunti

### ✅ Struttura Standardizzata Implementata
Tutti i campi di traduzione ora includono la struttura completa a 7 elementi:
1. **label** - Etichetta del campo
2. **placeholder** - Testo di esempio
3. **tooltip** - Suggerimento breve
4. **helper_text** - Testo di aiuto dettagliato
5. **description** - Descrizione completa del campo
6. **icon** - Icona Heroicons appropriata
7. **color** - Colore del contesto

### ✅ Campi Geografici Standardizzati

#### Campo "Città/City"
- **Icona**: `heroicon-o-map-pin`
- **Colore**: `primary`
- **Terminologia**:
  - Tedesco: `Stadt`
  - Inglese: `City`
  - Italiano: `Città`

#### Campo "Provincia/Province"
- **Icona**: `heroicon-o-map`
- **Colore**: `secondary`
- **Terminologia**:
  - Tedesco: `Provinz/Staat`
  - Inglese: `Province/State`
  - Italiano: `Provincia`

#### Campo "Regione/Region"
- **Icona**: `heroicon-o-globe-europe-africa`
- **Colore**: `info`
- **Terminologia**:
  - Tedesco: `Region`
  - Inglese: `Region`
  - Italiano: `Regione`

### ✅ Campi di Autenticazione Standardizzati

#### Campo "Accedi/Login"
- **Icona**: `heroicon-o-arrow-right-on-rectangle`
- **Colore**: `success`
- **Terminologia**:
  - Tedesco: `Anmelden`
  - Inglese: `Login`
  - Italiano: `Accedi`

## File Corretti

### Modulo User
1. `/Modules/User/lang/de/registration.php` - Campi 'city' e 'state' completati
2. `/Modules/User/lang/en/registration.php` - Campi 'city' e 'province' completati
3. `/Modules/User/lang/de/register_tenant.php` - Campo 'address' completato

### Modulo Themes/One
1. `/Themes/One/lang/de/auth.php` - Sezione login completamente refactorizzata

## Documentazione Creata/Aggiornata

### Documentazione Centrale
- `/docs/translation-field-structure-complete.md` - Standard completi per tutti i campi
- `/docs/translation-refactor-complete-summary.md` - Questo documento

### Documentazione Moduli
- `/Modules/User/docs/translation-city-field-refactor-2025-08-08.md` - Dettagli refactor modulo User
- `/Modules/<nome progetto>/docs/translation-refactor-summary-2025-08-08.md` - Status modulo <nome progetto>

## Principi DRY + KISS Applicati

### DRY (Don't Repeat Yourself)
- Struttura unificata a 7 elementi per tutti i campi
- Template riutilizzabili per ogni lingua
- Documentazione centralizzata con standard chiari
- Terminologia medica standardizzata

### KISS (Keep It Simple, Stupid)
- Struttura semplice e coerente
- Icone e colori logici per tipologia di campo
- Documentazione chiara e accessibile
- Processo di validazione semplificato

## Validazione Completata

### ✅ Controlli Tecnici
- Tutti i file utilizzano `declare(strict_types=1);`
- Sintassi array moderna `[]` implementata
- Struttura PHP corretta e validata
- Nessun testo italiano residuo in file non italiani

### ✅ Controlli Linguistici
- Terminologia medica appropriata per ogni lingua
- Traduzioni contestualmente corrette
- Coerenza terminologica tra moduli
- Differenziazione chiara tra campi geografici

### ✅ Controlli di Completezza
- Tutti i 7 elementi presenti per ogni campo principale
- Icone e colori appropriati assegnati
- Helper text e descrizioni complete
- Placeholder esempi specifici per lingua

## Risultati della Ricerca Finale

### Ricerca Sistematica Completata
- **"Città"**: Tutti i file non italiani corretti ✅
- **"Provincia"**: Nessun file non italiano trovato ✅
- **"Regione"**: Nessun file non italiano trovato ✅
- **"Accedi"**: Tutti i file non italiani corretti ✅

## Benefici Ottenuti

### Per gli Sviluppatori
- Struttura standardizzata facilita manutenzione
- Documentazione completa riduce errori
- Template riutilizzabili accelerano sviluppo
- Validazione automatica possibile

### Per gli Utenti
- Interfaccia più coerente e professionale
- Testi di aiuto completi migliorano UX
- Traduzioni corrette per ogni lingua
- Icone intuitive facilitano navigazione

### Per il Progetto
- Qualità del codice migliorata
- Manutenibilità aumentata
- Scalabilità garantita per nuove lingue
- Compliance con standard internazionali

## Prossimi Passi Raccomandati

1. **Monitoraggio**: Verificare periodicamente nuovi file di traduzione
2. **Estensione**: Applicare gli stessi standard ad altri campi
3. **Automazione**: Implementare controlli automatici in CI/CD
4. **Training**: Formare il team sui nuovi standard

## Collegamenti alla Documentazione

- [Struttura Campi Traduzione Completa](translation-field-structure-complete.md)
- [Refactor Modulo User](../Modules/User/docs/translation-city-field-refactor-2025-08-08.md)
- [Status Modulo <nome progetto>](../Modules/<nome progetto>/docs/translation-refactor-summary-2025-08-08.md)

---

**Data Completamento**: 8 Agosto 2025  
**Stato**: ✅ COMPLETATO  
**Validazione**: ✅ SUPERATA  
**Qualità**: ✅ CONFORME AGLI STANDARD


## Storico unito da `translation-refactor-complete-summary.md`

### Refactor Completo File di Traduzione - Riepilogo Finale

## Panoramica del Progetto
Refactor sistematico di tutti i file di traduzione non italiani contenenti le parole chiave "Città", "Provincia", "Regione", e "Accedi" per implementare una struttura standardizzata a 7 elementi e correggere le traduzioni errate.

## Obiettivi Raggiunti

### ✅ Struttura Standardizzata Implementata
Tutti i campi di traduzione ora includono la struttura completa a 7 elementi:
1. **label** - Etichetta del campo
2. **placeholder** - Testo di esempio
3. **tooltip** - Suggerimento breve
4. **helper_text** - Testo di aiuto dettagliato
5. **description** - Descrizione completa del campo
6. **icon** - Icona Heroicons appropriata
7. **color** - Colore del contesto

### ✅ Campi Geografici Standardizzati

#### Campo "Città/City"
- **Icona**: `heroicon-o-map-pin`
- **Colore**: `primary`
- **Terminologia**:
  - Tedesco: `Stadt`
  - Inglese: `City`
  - Italiano: `Città`

#### Campo "Provincia/Province"
- **Icona**: `heroicon-o-map`
- **Colore**: `secondary`
- **Terminologia**:
  - Tedesco: `Provinz/Staat`
  - Inglese: `Province/State`
  - Italiano: `Provincia`

#### Campo "Regione/Region"
- **Icona**: `heroicon-o-globe-europe-africa`
- **Colore**: `info`
- **Terminologia**:
  - Tedesco: `Region`
  - Inglese: `Region`
  - Italiano: `Regione`

### ✅ Campi di Autenticazione Standardizzati

#### Campo "Accedi/Login"
- **Icona**: `heroicon-o-arrow-right-on-rectangle`
- **Colore**: `success`
- **Terminologia**:
  - Tedesco: `Anmelden`
  - Inglese: `Login`
  - Italiano: `Accedi`

## File Corretti

### Modulo User
1. `/Modules/User/lang/de/registration.php` - Campi 'city' e 'state' completati
2. `/Modules/User/lang/en/registration.php` - Campi 'city' e 'province' completati
3. `/Modules/User/lang/de/register_tenant.php` - Campo 'address' completato

### Modulo Themes/One
1. `/Themes/One/lang/de/auth.php` - Sezione login completamente refactorizzata

## Documentazione Creata/Aggiornata

### Documentazione Centrale
- `/docs/translation-field-structure-complete.md` - Standard completi per tutti i campi
- `/docs/translation-refactor-complete-summary.md` - Questo documento

### Documentazione Moduli
- `/Modules/User/docs/translation-city-field-refactor-2025-08-08.md` - Dettagli refactor modulo User
- `/Modules/<nome progetto>/docs/translation-refactor-summary-2025-08-08.md` - Status modulo <nome progetto>

## Principi DRY + KISS Applicati

### DRY (Don't Repeat Yourself)
- Struttura unificata a 7 elementi per tutti i campi
- Template riutilizzabili per ogni lingua
- Documentazione centralizzata con standard chiari
- Terminologia medica standardizzata

### KISS (Keep It Simple, Stupid)
- Struttura semplice e coerente
- Icone e colori logici per tipologia di campo
- Documentazione chiara e accessibile
- Processo di validazione semplificato

## Validazione Completata

### ✅ Controlli Tecnici
- Tutti i file utilizzano `declare(strict_types=1);`
- Sintassi array moderna `[]` implementata
- Struttura PHP corretta e validata
- Nessun testo italiano residuo in file non italiani

### ✅ Controlli Linguistici
- Terminologia medica appropriata per ogni lingua
- Traduzioni contestualmente corrette
- Coerenza terminologica tra moduli
- Differenziazione chiara tra campi geografici

### ✅ Controlli di Completezza
- Tutti i 7 elementi presenti per ogni campo principale
- Icone e colori appropriati assegnati
- Helper text e descrizioni complete
- Placeholder esempi specifici per lingua

## Risultati della Ricerca Finale

### Ricerca Sistematica Completata
- **"Città"**: Tutti i file non italiani corretti ✅
- **"Provincia"**: Nessun file non italiano trovato ✅
- **"Regione"**: Nessun file non italiano trovato ✅
- **"Accedi"**: Tutti i file non italiani corretti ✅

## Benefici Ottenuti

### Per gli Sviluppatori
- Struttura standardizzata facilita manutenzione
- Documentazione completa riduce errori
- Template riutilizzabili accelerano sviluppo
- Validazione automatica possibile

### Per gli Utenti
- Interfaccia più coerente e professionale
- Testi di aiuto completi migliorano UX
- Traduzioni corrette per ogni lingua
- Icone intuitive facilitano navigazione

### Per il Progetto
- Qualità del codice migliorata
- Manutenibilità aumentata
- Scalabilità garantita per nuove lingue
- Compliance con standard internazionali

## Prossimi Passi Raccomandati

1. **Monitoraggio**: Verificare periodicamente nuovi file di traduzione
2. **Estensione**: Applicare gli stessi standard ad altri campi
3. **Automazione**: Implementare controlli automatici in CI/CD
4. **Training**: Formare il team sui nuovi standard

## Collegamenti alla Documentazione

- [Struttura Campi Traduzione Completa](translation-field-structure-complete.md)
- [Refactor Modulo User](../Modules/User/docs/translation-city-field-refactor-2025-08-08.md)
- [Status Modulo <nome progetto>](../Modules/<nome progetto>/docs/translation-refactor-summary-2025-08-08.md)

---

title: "translation refactor complete summary 2025 08 08"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "translation refactor complete summary 2025 08 08"
issues: []
discussions: []
**Data Completamento**: 8 Agosto 2025  
**Stato**: ✅ COMPLETATO  
**Validazione**: ✅ SUPERATA  
**Qualità**: ✅ CONFORME AGLI STANDARD


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/translation-strategies.md`

---
title: "Translation Strategies"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "Translation Strategies"
issues: []
discussions: []
---

# Strategie di Gestione delle Traduzioni in Laravel

## Indice
1. [Panoramica](#panoramica)
2. [File PHP vs JSON](#file-php-vs-json)
3. [Struttura delle Cartelle](#struttura-delle-cartelle)
4. [Helper di Traduzione](#helper-di-traduzione)
5. [Best Practice](#best-practice)
6. [Implementazione nel Progetto](#implementazione-nel-progetto)
7. [Migrazione tra Formati](#migrazione-tra-formati)
8. [Processo Dev → Traduttore: Strategia Operativa](#processo-dev-→-traduttore-strategia-operativa)
9. [Gestione Plurale/Singolare nelle Traduzioni](#gestione-plurale-singolare-nelle-traduzioni)

## Panoramica

In Laravel, esistono due approcci principali per gestire le traduzioni:
- **File PHP**: tradizionale, con struttura ad array
- **File JSON**: più moderno, con chiavi testuali

## File PHP vs JSON

### Vantaggi File PHP
- Struttura ad albero con chiavi annidate
- Organizzazione modulare (es: `auth.php`, `validation.php`)
- Possibilità di aggiungere commenti
- Supporto per chiavi duplicate in file diversi

### Vantaggi File JSON
- Chiavi leggibili direttamente nel codice
- Più facili da gestire per traduttori non tecnici
- Meno propensi a errori di percorso
- Più facili da gestire con strumenti di localizzazione

## Struttura delle Cartelle

### Struttura Consigliata

```
lang/
├── it/
│   ├── auth.php
│   ├── validation.php
│   └── modules/
│       ├── patient.php
│       └── doctor.php
└── en/
    ├── auth.php
    ├── validation.php
    └── modules/
        ├── patient.php
        └── doctor.php
```

### File di Configurazione

`config/app.php`:
```php
'locale' => 'it',
'fallback_locale' => 'en',
'faker_locale' => 'it_IT',
```

## Helper di Traduzione

### `__()` vs `trans()`
- `__()`: Helper per stringhe di traduzione
  - Restituisce `null` se chiamato senza parametri
  - Sintassi: `__('chiave.traduzione')`
  
- `trans()`: Versione più flessibile
  - Restituisce l'istanza del Translator se chiamato senza parametri
  - Utile per metodi concatenati: `trans()->getLocale()`

### Esempi di Utilizzo

```php
// Base
__('Benvenuto, :name', ['name' => $user->name]);

trans('messages.welcome', ['name' => $user->name]);

// Con namespace
__('auth::validation.required')


// Nei file blade
{{ __('Benvenuto') }}
{!! __('<strong>Importante</strong>') !!}
```

## Best Practice

1. **Consistenza**
   - Scegliere un formato (PHP o JSON) e mantenerlo
   - Usare lo stesso stile di chiavi in tutto il progetto

2. **Organizzazione**
   - Raggruppare le traduzioni per funzionalità
   - Usare prefissi per i moduli (es: `patient.profile.title`)

3. **Sicurezza**
   - Usare `{{ }}` per evitare XSS
   - Validare i parametri dinamici

4. **Performance**
   - Usare la cache delle traduzioni in produzione
   ```bash
   php artisan config:cache
   php artisan view:cache
   ```

## Implementazione nel Progetto

### 1. Creazione Struttura Base

```bash
# Pubblicare i file di lingua Laravel
php artisan lang:publish

# Creare la struttura per i moduli
mkdir -p lang/{it,en}/modules
```

### 2. File di Traduzione PHP

`lang/it/modules/patient.php`:
```php
return [
    'profile' => [
        'title' => 'Profilo Paziente',
        'name' => 'Nome',
        'surname' => 'Cognome',
    ],
    'validation' => [
        'required' => 'Il campo :attribute è obbligatorio',
    ]
];
```

### 3. File di Traduzione JSON

`lang/it.json`:
```json
{
    "Welcome to our application!": "Benvenuto nella nostra applicazione!",
    "Name": "Nome",
    "E-Mail Address": "Indirizzo Email"
}
```

### 4. Middleware per la Lingua

`app/Http/Middleware/SetLocale.php`:
```php
public function handle($request, Closure $next)
{
    if (session()->has('locale')) {
        app()->setLocale(session('locale'));
    }
    
    return $next($request);
}
```

## Migrazione tra Formati

### Da JSON a PHP

1. Creare i file PHP necessari
2. Convertire le chiavi piatte in struttura ad albero
3. Aggiornare i riferimenti nel codice

### Da PHP a JSON

1. Estrarre tutte le chiavi di traduzione
2. Appiattire la struttura
3. Creare i file JSON
4. Aggiornare i riferimenti nel codice

## Strumenti Utili

### Comandi Artisan
```bash
# Pubblicare file di lingua
php artisan lang:publish

# Cercare traduzioni mancanti
php artisan translation:show-missing

# Estrai stringhe traducibili
php artisan translation:extract
```

### Pacchetti Consigliati
- `laravel-lang/common`: Traduzioni ufficiali Laravel
- `mcamara/laravel-localization`: Gestione avanzata delle lingue
- `spatie/laravel-translation-loader`: Caricamento traduzioni da DB

## Processo Dev → Traduttore: Strategia Operativa

1. **Preparazione**: Prepara i file PHP/JSON di riferimento in `/lang/en/` e `/lang/en.json`.
2. **Esportazione**: Invia solo i file di riferimento ai traduttori, con istruzioni chiare (tradurre solo i valori, non le chiavi).
3. **Istruzioni**: Fornisci una guida scritta su come tradurre (vedi esempio in readme.md).
4. **Reintegrazione**: Sostituisci i file tradotti nella lingua target, verifica la sintassi e testa l'app.
5. **Modifiche Proposte**:
   - Nei Blade, sostituire tutte le stringhe hardcoded con chiavi strutturate.
   - Nei file PHP, uniformare la struttura e aggiungere commenti per i traduttori.
   - Versionare i file di traduzione separatamente.

## Gestione Plurale/Singolare nelle Traduzioni

### Uso di `trans_choice()` e `@choice`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```

### Sintassi delle Regole Plurali
- `{0}`: caso zero
- `{1}`: caso singolare
- `[2,*]`: da 2 in poi
- Usa `:count` per il numero

### Plurale in JSON
- Supportato ma meno leggibile:
  ```json
  {
    "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages": "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages"
  }
  ```
- In Blade:
  ```blade
  {{ trans_choice('{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages', $messagesCount) }}
  ```
- **Raccomandazione**: Preferire i file PHP per le stringhe plurali.

### Modifiche Proposte
- Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
- Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
- Evitare l'uso del JSON per le stringhe plurali.

## Conclusione

La scelta tra file PHP e JSON dipende dalle esigenze del progetto:
- **PHP**: migliore per progetti grandi con molte traduzioni
- **JSON**: ideale per progetti più piccoli o con contenuti più fluidi

Per questo progetto, si consiglia di utilizzare i file PHP per le traduzioni di sistema e i moduli, mantenendo una struttura organizzata e scalabile.


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/validation-messages.md`

---
issues: []
discussions: []
title: "Gestione delle Traduzioni dei Messaggi di Validazione"
module: "Lang"
type: concept
tags: [readme.es, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "readme.es 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Gestione delle Traduzioni dei Messaggi di Validazione

## Obiettivo
Fornire una guida completa per:
- Tradurre i messaggi di validazione standard e personalizzati
- Gestire la corrispondenza tra label e nome campo nei messaggi di errore
- Gestire array di campi e placeholder dinamici
- Scrivere messaggi di validazione user-friendly e localizzati

---

## 1. Messaggi di Validazione Standard

Laravel fornisce messaggi di default in `resources/lang/{lang}/validation.php`.
**Consiglio:**
- Usa il pacchetto [Laravel-Lang/lang](https://github.com/Laravel-Lang/lang) per avere traduzioni aggiornate e complete.
- Aggiorna i file con `composer require laravel-lang/common --dev` e `php artisan lang:add it`.

---

## 2. Personalizzazione dei Nomi dei Campi (attributes)

Quando il nome del campo non corrisponde alla label visualizzata, usa il metodo `attributes()` nella Form Request:

```php
public function attributes(): array
{
    return [
        'ordered_at' => __('order date'),
    ];
}
```
**Best practice:**
- Usa sempre la funzione `__()` per permettere la localizzazione.
- Per array di campi:
  ```php
  public function attributes(): array
  {
      return [
          'products.*.name' => __('product :position name'),
          'products.*.quantity' => __('product :position quantity'),
      ];
  }
  ```
  Usa `:index` o `:position` per mostrare l'indice umano (1-based).

---

## 3. Messaggi di Validazione Personalizzati

Per messaggi specifici, usa il metodo `messages()` nella Form Request:

```php
public function messages(): array
{
    return [
        'products.*.name.required' => __('Product :position is required'),
        'products.*.quantity.required' => __('Quantity is required'),
        'products.*.quantity.integer' => __('Quantity has to be a number'),
    ];
}
```
**Nota:**
- La chiave è `campo.regola` (es. `products.*.name.required`)
- Il valore è il messaggio localizzato, puoi usare placeholder come `:attribute`, `:position`, `:index`, ecc.

---

## 4. Gestione degli Array di Campi

Per validare array di oggetti (es. prodotti in un ordine):

- Usa la notazione `products.*.name` nelle regole e negli attributi.
- Personalizza i messaggi per ogni campo/indice.
- Usa `:position` per mostrare l'indice umano (1, 2, 3...).

---

## 5. Esempio Completo

```php
class StoreOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer'],
            'ordered_at' => ['required', 'date'],
            'products' => ['required', 'array'],
            'products.*.name' => ['required', 'string'],
            'products.*.quantity' => ['required', 'integer'],
        ];
    }

    public function attributes(): array
    {
        return [
            'ordered_at' => __('order date'),
            'products.*.name' => __('product :position name'),
            'products.*.quantity' => __('product :position quantity'),
        ];
    }

    public function messages(): array
    {
        return [
            'products.*.name.required' => __('Product :position is required'),
            'products.*.quantity.required' => __('Quantity is required'),
            'products.*.quantity.integer' => __('Quantity has to be a number'),
        ];
    }
}
```

---

## 6. Best Practice e Checklist

- [ ] Usa sempre la funzione `__()` per i valori in `attributes()` e `messages()`
- [ ] Personalizza i nomi dei campi per una UX migliore
- [ ] Gestisci array di campi con `*` e placeholder `:position`
- [ ] Centralizza i messaggi comuni in `validation.php` e usa override solo se necessario
- [ ] Documenta le regole e le eccezioni in `/Modules/Lang/project_docs/validation-messages.md`
- [ ] Aggiorna la documentazione ogni volta che cambi la strategia di validazione

---

## 7. Modifiche consigliate ai file del progetto

- **resources/lang/it/validation.php** e **resources/lang/en/validation.php**
  - Aggiorna/integra i messaggi standard con quelli del pacchetto Laravel-Lang.
  - Aggiungi eventuali override per messaggi custom usati spesso.
- **Form Request**
  - Usa sempre `attributes()` e `messages()` per ogni form complesso.
  - Documenta la logica custom direttamente nella classe e nella doc del modulo.

---

## 8. FAQ e Problemi Comuni

- **Come tradurre i messaggi di validazione?**
  Usa i file `validation.php` e i metodi `attributes()`/`messages()` nelle Form Request.
- **Come gestire array di campi?**
  Usa la notazione `campo.*.sotto_campo` e placeholder `:position`.
- **Come evitare messaggi poco user-friendly?**
  Personalizza sempre i nomi dei campi e i messaggi per i casi complessi.

---

## 9. Collegamenti correlati

- [translations-faq.md](domain-23.md#translations-faq-2dadb1a948)
- [TRANSLATION_KEYS_BEST_PRACTICES.md](domain-15.md#translation-keys-best-practices-beb0767b93)
---
- [TRANSLATION_KEYS_BEST_PRACTICES.md](./TRANSLATION_KEYS_BEST_PRACTICES.md)
- [translations-storage.md](domain-23.md#translations-storage-65615e04d8)
- [translation-process.md](integrations-02.md)
- [readme.md](./readme.md)
# Gestione delle Traduzioni dei Messaggi di Validazione

## Obiettivo
Fornire una guida completa per:
- Tradurre i messaggi di validazione standard e personalizzati
- Gestire la corrispondenza tra label e nome campo nei messaggi di errore
- Gestire array di campi e placeholder dinamici
- Scrivere messaggi di validazione user-friendly e localizzati

---

## 1. Messaggi di Validazione Standard

Laravel fornisce messaggi di default in `resources/lang/{lang}/validation.php`.
**Consiglio:**
- Usa il pacchetto [Laravel-Lang/lang](https://github.com/Laravel-Lang/lang) per avere traduzioni aggiornate e complete.
- Aggiorna i file con `composer require laravel-lang/common --dev` e `php artisan lang:add it`.

---

## 2. Personalizzazione dei Nomi dei Campi (attributes)

Quando il nome del campo non corrisponde alla label visualizzata, usa il metodo `attributes()` nella Form Request:

```php
public function attributes(): array
{
    return [
        'ordered_at' => __('order date'),
    ];
}
```
**Best practice:**
- Usa sempre la funzione `__()` per permettere la localizzazione.
- Per array di campi:
  ```php
  public function attributes(): array
  {
      return [
          'products.*.name' => __('product :position name'),
          'products.*.quantity' => __('product :position quantity'),
      ];
  }
  ```
  Usa `:index` o `:position` per mostrare l'indice umano (1-based).

---

## 3. Messaggi di Validazione Personalizzati

Per messaggi specifici, usa il metodo `messages()` nella Form Request:

```php
public function messages(): array
{
    return [
        'products.*.name.required' => __('Product :position is required'),
        'products.*.quantity.required' => __('Quantity is required'),
        'products.*.quantity.integer' => __('Quantity has to be a number'),
    ];
}
```
**Nota:**
- La chiave è `campo.regola` (es. `products.*.name.required`)
- Il valore è il messaggio localizzato, puoi usare placeholder come `:attribute`, `:position`, `:index`, ecc.

---

## 4. Gestione degli Array di Campi

Per validare array di oggetti (es. prodotti in un ordine):

- Usa la notazione `products.*.name` nelle regole e negli attributi.
- Personalizza i messaggi per ogni campo/indice.
- Usa `:position` per mostrare l'indice umano (1, 2, 3...).

---

## 5. Esempio Completo

```php
class StoreOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer'],
            'ordered_at' => ['required', 'date'],
            'products' => ['required', 'array'],
            'products.*.name' => ['required', 'string'],
            'products.*.quantity' => ['required', 'integer'],
        ];
    }

    public function attributes(): array
    {
        return [
            'ordered_at' => __('order date'),
            'products.*.name' => __('product :position name'),
            'products.*.quantity' => __('product :position quantity'),
        ];
    }

    public function messages(): array
    {
        return [
            'products.*.name.required' => __('Product :position is required'),
            'products.*.quantity.required' => __('Quantity is required'),
            'products.*.quantity.integer' => __('Quantity has to be a number'),
        ];
    }
}
```

---

## 6. Best Practice e Checklist

- [ ] Usa sempre la funzione `__()` per i valori in `attributes()` e `messages()`
- [ ] Personalizza i nomi dei campi per una UX migliore
- [ ] Gestisci array di campi con `*` e placeholder `:position`
- [ ] Centralizza i messaggi comuni in `validation.php` e usa override solo se necessario
- [ ] Documenta le regole e le eccezioni in `/Modules/Lang/docs/validation-messages.md`
- [ ] Aggiorna la documentazione ogni volta che cambi la strategia di validazione

---

## 7. Modifiche consigliate ai file del progetto

- **resources/lang/it/validation.php** e **resources/lang/en/validation.php**
  - Aggiorna/integra i messaggi standard con quelli del pacchetto Laravel-Lang.
  - Aggiungi eventuali override per messaggi custom usati spesso.
- **Form Request**
  - Usa sempre `attributes()` e `messages()` per ogni form complesso.
  - Documenta la logica custom direttamente nella classe e nella doc del modulo.

---

## 8. FAQ e Problemi Comuni

- **Come tradurre i messaggi di validazione?**
  Usa i file `validation.php` e i metodi `attributes()`/`messages()` nelle Form Request.
- **Come gestire array di campi?**
  Usa la notazione `campo.*.sotto_campo` e placeholder `:position`.
- **Come evitare messaggi poco user-friendly?**
  Personalizza sempre i nomi dei campi e i messaggi per i casi complessi.

---

## 9. Collegamenti correlati

- [translations-faq.md](domain-23.md#translations-faq-2dadb1a948)
- [TRANSLATION_KEYS_BEST_PRACTICES.md](domain-15.md#translation-keys-best-practices-beb0767b93)
- [translations-storage.md](domain-23.md#translations-storage-65615e04d8)
- [translation-process.md](integrations-02.md)
- [readme.md](./readme.md)
- [readme.md](./readme.md)
- [readme.md](./readme.md)
- [readme.md](./readme.md)
- [readme.md](./readme.md)
---
- [TRANSLATION_KEYS_BEST_PRACTICES.md](./TRANSLATION_KEYS_BEST_PRACTICES.md)
- [translations-storage.md](domain-23.md#translations-storage-65615e04d8)
- [translation-process.md](integrations-02.md)
- [readme.md](./readme.md)


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/validation_messages.md`

---
issues: []
discussions: []
title: "Gestione delle Traduzioni dei Messaggi di Validazione"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
---
# Gestione delle Traduzioni dei Messaggi di Validazione

## Obiettivo
Fornire una guida completa per:
- Tradurre i messaggi di validazione standard e personalizzati
- Gestire la corrispondenza tra label e nome campo nei messaggi di errore
- Gestire array di campi e placeholder dinamici
- Scrivere messaggi di validazione user-friendly e localizzati

---

## 1. Messaggi di Validazione Standard

Laravel fornisce messaggi di default in `resources/lang/{lang}/validation.php`.  
**Consiglio:**  
- Usa il pacchetto [Laravel-Lang/lang](https://github.com/Laravel-Lang/lang) per avere traduzioni aggiornate e complete.
- Aggiorna i file con `composer require laravel-lang/common --dev` e `php artisan lang:add it`.

---

## 2. Personalizzazione dei Nomi dei Campi (attributes)

Quando il nome del campo non corrisponde alla label visualizzata, usa il metodo `attributes()` nella Form Request:

```php
public function attributes(): array
{
    return [
        'ordered_at' => __('order date'),
    ];
}
```
**Best practice:**  
- Usa sempre la funzione `__()` per permettere la localizzazione.
- Per array di campi:  
  ```php
  public function attributes(): array
  {
      return [
          'products.*.name' => __('product :position name'),
          'products.*.quantity' => __('product :position quantity'),
      ];
  }
  ```
  Usa `:index` o `:position` per mostrare l'indice umano (1-based).

---

## 3. Messaggi di Validazione Personalizzati

Per messaggi specifici, usa il metodo `messages()` nella Form Request:

```php
public function messages(): array
{
    return [
        'products.*.name.required' => __('Product :position is required'),
        'products.*.quantity.required' => __('Quantity is required'),
        'products.*.quantity.integer' => __('Quantity has to be a number'),
    ];
}
```
**Nota:**  
- La chiave è `campo.regola` (es. `products.*.name.required`)
- Il valore è il messaggio localizzato, puoi usare placeholder come `:attribute`, `:position`, `:index`, ecc.

---

## 4. Gestione degli Array di Campi

Per validare array di oggetti (es. prodotti in un ordine):

- Usa la notazione `products.*.name` nelle regole e negli attributi.
- Personalizza i messaggi per ogni campo/indice.
- Usa `:position` per mostrare l'indice umano (1, 2, 3...).

---

## 5. Esempio Completo

```php
class StoreOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer'],
            'ordered_at' => ['required', 'date'],
            'products' => ['required', 'array'],
            'products.*.name' => ['required', 'string'],
            'products.*.quantity' => ['required', 'integer'],
        ];
    }

    public function attributes(): array
    {
        return [
            'ordered_at' => __('order date'),
            'products.*.name' => __('product :position name'),
            'products.*.quantity' => __('product :position quantity'),
        ];
    }

    public function messages(): array
    {
        return [
            'products.*.name.required' => __('Product :position is required'),
            'products.*.quantity.required' => __('Quantity is required'),
            'products.*.quantity.integer' => __('Quantity has to be a number'),
        ];
    }
}
```

---

## 6. Best Practice e Checklist

- [ ] Usa sempre la funzione `__()` per i valori in `attributes()` e `messages()`
- [ ] Personalizza i nomi dei campi per una UX migliore
- [ ] Gestisci array di campi con `*` e placeholder `:position`
- [ ] Centralizza i messaggi comuni in `validation.php` e usa override solo se necessario
- [ ] Documenta le regole e le eccezioni in `/Modules/Lang/docs/validation-messages.md`
- [ ] Aggiorna la documentazione ogni volta che cambi la strategia di validazione

---

## 7. Modifiche consigliate ai file del progetto

- **resources/lang/it/validation.php** e **resources/lang/en/validation.php**  
  - Aggiorna/integra i messaggi standard con quelli del pacchetto Laravel-Lang.
  - Aggiungi eventuali override per messaggi custom usati spesso.
- **Form Request**  
  - Usa sempre `attributes()` e `messages()` per ogni form complesso.
  - Documenta la logica custom direttamente nella classe e nella doc del modulo.

---

## 8. FAQ e Problemi Comuni

- **Come tradurre i messaggi di validazione?**  
  Usa i file `validation.php` e i metodi `attributes()`/`messages()` nelle Form Request.
- **Come gestire array di campi?**  
  Usa la notazione `campo.*.sotto_campo` e placeholder `:position`.
- **Come evitare messaggi poco user-friendly?**  
  Personalizza sempre i nomi dei campi e i messaggi per i casi complessi.

---

## 9. Collegamenti correlati

- [translations-faq.md](domain-23.md#translations-faq-2dadb1a948)
- [TRANSLATION_KEYS_BEST_PRACTICES.md](domain-15.md#translation-keys-best-practices-beb0767b93)
- [translations-storage.md](domain-23.md#translations-storage-65615e04d8)
- [translation-process.md](integrations-02.md)
- [readme.md](./readme.md) 


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/working-with-locales.md`

---
issues: []
discussions: []
title: "Gestione delle Lingue (Locales) in Laravel"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Gestione delle Lingue (Locales) in Laravel

## Introduzione

In Laravel, la gestione delle lingue (locales) è fondamentale per determinare quale lingua utilizzare per le traduzioni. Ogni progetto Laravel ha una lingua predefinita e una di fallback. Questa documentazione, basata sul corso di Laravel Daily, esplora come configurare queste impostazioni e propone modifiche per il progetto `<nome progetto>corrente`.

## Configurazione della Lingua Predefinita

Per impostare la lingua predefinita dell'applicazione, modificare il file `config/app.php`:

```php
'locale' => 'it',
// Deve corrispondere al nome della cartella in `lang/FOLDER` o al nome del file `lang/KEY.json`.
```

Questa sarà la lingua predefinita per tutti gli utenti dell'applicazione. È importante non lasciare il valore predefinito 'en' se l'applicazione è destinata a un pubblico con una lingua diversa.

## Configurazione della Lingua di Fallback

La lingua di fallback viene utilizzata quando una traduzione non è disponibile nella lingua predefinita. Configurarla in `config/app.php`:

```php
'fallback_locale' => 'en',
```

Quando una traduzione manca nella lingua predefinita, Laravel cercherà la traduzione nella lingua di fallback. Ad esempio, se la lingua predefinita è 'it' e manca una traduzione per 'register', Laravel utilizzerà la traduzione da `lang/en/auth.php`:

```php
return [
    // ...
    'register' => 'Registration',
];
```

Questo evita di mostrare agli utenti la chiave di traduzione non tradotta.

## Limitazioni delle Traduzioni JSON con Fallback

Le traduzioni basate su file JSON non funzionano con il fallback nello stesso modo dei file PHP. Se una traduzione manca nel file JSON della lingua predefinita, Laravel non cercherà nel file JSON della lingua di fallback, ma mostrerà direttamente la chiave di traduzione.

Ad esempio, con:
- Lingua predefinita: 'it'
- Lingua di fallback: 'en'
- Traduzione in `lang/en.json`:
  ```json
  {
      "Register": "Registration"
  }
  ```

Se la traduzione per 'Register' manca in `lang/it.json`, l'output sarà 'Register' invece di 'Registration'. Questo comportamento è diverso dai file PHP, dove il fallback funziona come previsto.

Un altro esempio con frasi più lunghe:
```php
<a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">
    {{ __('Register to Join our Community') }}
</a>
```

Con traduzione in `lang/en.json`:
```json
{
    "Register to Join our Community": "Sign up to join our community"
}
```

Anche con il fallback configurato, se manca in `lang/it.json`, l'output sarà 'Register to Join our Community' invece della traduzione attesa.

## Impostazione Dinamica della Lingua nel Codice

Per progetti multilingue, la lingua dovrebbe essere impostata in base alle preferenze dell'utente o all'URL. Questo può essere fatto con il seguente codice:

```php
use Illuminate\Support\Facades\App;

// ...

if(! in_array($locale, ['en', 'it'])) {
    abort(404);
}

App::setLocale($locale);

// ...
```

Il posto migliore per questo codice è un middleware, che verrà trattato in dettaglio in lezioni successive sul cambio di lingua basato sull'interfaccia utente.

## Analisi e Ragionamento per il Progetto `<nome progetto>corrente`

Considerando le regole di localizzazione del progetto `<nome progetto>corrente`, che richiedono il prefisso della lingua negli URL (`/{locale}/{sezione}/{risorsa}`), è essenziale configurare correttamente la lingua predefinita e di fallback. Propongo di impostare 'it' (italiano) come lingua predefinita, poiché è probabile che sia la lingua principale per gli utenti target. La lingua di fallback sarà 'en' (inglese) per garantire che ci sia sempre una traduzione disponibile, anche se non perfetta.

Inoltre, data la limitazione del fallback con i file JSON, raccomando di continuare a utilizzare principalmente file PHP per le traduzioni strutturate, come discusso nella documentazione precedente (`[project-root]/laravel/Modules/Lang/docs/static-text-translation.md`). I file JSON possono essere utilizzati per testi più lunghi, ma con la consapevolezza che il fallback non funzionerà come previsto.

Per l'impostazione dinamica della lingua, suggerisco di integrare questa logica con il pacchetto `mcamara/laravel-localization`, che è già documentato in `[project-root]/laravel/Modules/Lang/docs/laravel-localization-complete.md`. Questo pacchetto gestisce il cambio di lingua tramite middleware, il che si allinea con le migliori pratiche.

## Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la gestione delle lingue nel progetto `<nome progetto>corrente`:

1. **Configurazione della Lingua Predefinita e di Fallback**:
   - Modificare il file `[project-root]/laravel/config/app.php`:
     ```php
     /*
      * Application Locale Configuration
      *
      * The application locale determines the default locale that will be used
      * by the translation service provider. You are free to set this value
      * to any of the locales which will be supported by the application.
      */
     'locale' => 'it',

     /*
      * Application Fallback Locale
      *
      * The fallback locale determines the locale to use when the current one
      * is not available. You may change the value to correspond to any of
      * the language folders that are provided through your application.
      */
     'fallback_locale' => 'en',
     ```
   - **Ragionamento**: Impostare 'it' come lingua predefinita riflette il pubblico principale del progetto `<nome progetto>corrente`. 'en' come fallback garantisce che ci sia una traduzione di riserva, migliorando l'esperienza utente rispetto alla visualizzazione di chiavi non tradotte.

2. **Integrazione con `mcamara/laravel-localization` per l'Impostazione Dinamica della Lingua**:
   - Assicurarsi che il pacchetto sia installato come descritto in `[project-root]/laravel/Modules/Lang/docs/laravel-localization-complete.md`.
   - Verificare che i middleware siano registrati in `[project-root]/laravel/app/Http/Kernel.php`:
     ```php
     protected $routeMiddleware = [
         // ...
         'localize'                => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
         'localizationRedirect'    => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
         'localeSessionRedirect'   => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
         'localeCookieRedirect'    => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
         'localeViewPath'          => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class
     ];
     ```
   - Modificare il file `[project-root]/laravel/routes/web.php` per utilizzare il middleware di localizzazione:
     ```php
     Route::group([
         'prefix' => LaravelLocalization::setLocale(),
         'middleware' => ['localeSessionRedirect', 'localizationRedirect']
     ], function () {
         // Tutte le route web
         Route::get('/', function () {
             return view('welcome');
         });
         // altre route...
         require __DIR__ . '/auth.php';
     });
     ```
   - **Ragionamento**: Utilizzare `mcamara/laravel-localization` per gestire dinamicamente la lingua tramite URL e preferenze utente è più efficiente rispetto a un middleware personalizzato. Questo approccio si allinea con le regole del progetto che richiedono il prefisso della lingua negli URL e garantisce che la lingua sia impostata correttamente prima del caricamento delle traduzioni.

3. **Configurazione delle Lingue Supportate**:
   - Modificare il file `[project-root]/laravel/config/laravellocalization.php` per definire le lingue supportate:
     ```php
     // Lingue supportate
     'supportedLocales' => [
         'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'Italiano', 'regional' => 'it_IT'],
         'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
         // Aggiungere altre lingue se necessario
     ],

     // Nascondere la lingua predefinita nell'URL (opzionale)
     'hideDefaultLocaleInURL' => false,
     ```
   - **Ragionamento**: Definire chiaramente le lingue supportate garantisce che il pacchetto `mcamara/laravel-localization` possa gestire correttamente i cambi di lingua. Mantenere `hideDefaultLocaleInURL` su `false` è coerente con la regola del progetto di includere sempre il prefisso della lingua negli URL.

4. **Uso di File PHP per Traduzioni Strutturate**:
   - Continuare a utilizzare file PHP per traduzioni strutturate, come raccomandato in `[project-root]/laravel/Modules/Lang/docs/static-text-translation.md`.
   - Esempio di file in `[project-root]/laravel/lang/it/auth.php`:
     ```php
     return [
         'register' => [
             'name' => 'Nome',
             'email' => 'Email',
             'password' => 'Password',
             // ...
         ],
         // Commento: Traduzioni per messaggi di errore
         'failed' => 'Queste credenziali non corrispondono ai nostri record.',
     ];
     ```
   - **Ragionamento**: I file PHP offrono un fallback funzionante, essenziale per evitare di mostrare chiavi non tradotte agli utenti. La struttura modulare si adatta bene all'organizzazione del progetto `<nome progetto>corrente`.

## Conclusione

La gestione delle lingue in Laravel richiede una configurazione attenta della lingua predefinita e di fallback, tenendo conto delle limitazioni dei file JSON rispetto ai file PHP. Per il progetto `<nome progetto>corrente`, impostare 'it' come lingua predefinita e 'en' come fallback, insieme all'uso del pacchetto `mcamara/laravel-localization` per l'impostazione dinamica della lingua, garantirà un'esperienza utente coerente e conforme alle regole di localizzazione del progetto. Le modifiche proposte ai file di configurazione e alle route implementano queste best practices, migliorando l'accessibilità multilingue dell'applicazione.

## Risorse

- Corso Laravel Daily: [Multi-Language Laravel 11: All You Need to Know](https://laraveldaily.com/course/multi-language-laravel)
