---
title: "UI · Interfaccia parte d"
type: reference
qmd: "UI Interfaccia parte d indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Interfaccia parte d

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [filament error fileupload buttonlabel](#filament-error-fileupload-buttonlabel-773cb7e5be) · `filament-error-fileupload-buttonlabel.md`
- [filament error fileupload icon](#filament-error-fileupload-icon-cde812b9bf) · `filament-error-fileupload-icon.md`
- [filament error fileupload prefixicon](#filament-error-fileupload-prefixicon-973cbb545b) · `filament-error-fileupload-prefixicon.md`
- [filament extension fixes](#filament-extension-fixes-2ab1b750ff) · `filament-extension-fixes.md`
- [filament fileupload components](#filament-fileupload-components-aef6329789) · `filament-fileupload-components.md`
- [filament fileupload](#filament-fileupload-8cdfe2de04) · `filament-fileupload.md`
- [filament pages refactoring](#filament-pages-refactoring-e925db3a01) · `filament-pages-refactoring.md`
- [filament pages structure](#filament-pages-structure-071ab69dce) · `filament-pages-structure.md`
- [filament resources structure](#filament-resources-structure-08e9c0b3ee) · `filament-resources-structure.md`
- [filament vscode](#filament-vscode-58d47727a3) · `filament-vscode.md`
- [filament widgets frontend](#filament-widgets-frontend-54e231c9fe) · `filament-widgets-frontend.md`
- [Utilizzo dei Componenti Blade di Filament](#filament-blade-components-usage-490b003c2a) · `filament_blade_components_usage.md`
- [filament components](#filament-components-c2e39ba9e5) · `filament_components.md`
- [filament components errors](#filament-components-errors-0ee1d8f9ba) · `filament_components_errors.md`
- [filament components location studio](#filament-components-location-studio-0055942e9e) · `filament_components_location_studio.md`
- [Utilizzo dei Componenti Filament](#filament-components-usage-d622d21e24) · `filament_components_usage.md`
- [Componenti Dropdown, Avatar e Loading Indicator di Filament](#filament-dropdown-avatar-components-3505ce7576) · `filament_dropdown_avatar_components.md`
- [Utilizzo dei Componenti Filament Dropdown e Avatar](#filament-dropdown-avatar-usage-327958c831) · `filament_dropdown_avatar_usage.md`
- [filament error fileupload buttonlabel](#filament-error-fileupload-buttonlabel-8ee2a17d4f) · `filament_error_fileupload_buttonlabel.md`
- [filament error fileupload icon](#filament-error-fileupload-icon-ee53a30fc1) · `filament_error_fileupload_icon.md`
- [filament error fileupload prefixicon](#filament-error-fileupload-prefixicon-b7fafe651d) · `filament_error_fileupload_prefixicon.md`
- [filament fileupload](#filament-fileupload-af549035e6) · `filament_fileupload.md`
- [filament fileupload components](#filament-fileupload-components-fa714b0de7) · `filament_fileupload_components.md`
- [Filament Pages Refactoring - UI Module](#filament-pages-refactoring-d92f9c192d) · `filament_pages_refactoring.md`
- [filament resources structure](#filament-resources-structure-55de60c8a2) · `filament_resources_structure.md`
- [filament vscode](#filament-vscode-5e0b7ccc07) · `filament_vscode.md`
- [flags components](#flags-components-4e5c60b267) · `flags-components.md`

<a id="filament-error-fileupload-buttonlabel-773cb7e5be"></a>

## filament error fileupload buttonlabel

Fonte `filament-error-fileupload-buttonlabel.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament error fileupload buttonlabel"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament error fileupload buttonlabel"
issues: []
discussions: []
status: draft
~~~

</details>

# Errore: Metodo `buttonLabel()` su FileUpload di Filament

## Descrizione
Il metodo `buttonLabel()` **NON esiste** sul componente `Filament\Forms\Components\FileUpload`. L'uso di questo metodo genera un errore fatale.

## Componenti coinvolti
- `FileUpload` **(non supporta)**
- Consultare la documentazione ufficiale Filament per i metodi supportati.

## Soluzione
- **Non usare mai** `->buttonLabel()` su FileUpload.
- Per personalizzare il testo del bottone, usare le opzioni di traduzione dedicate nei file di lingua oppure override via slot Blade se disponibile.

## Best Practice
- Consultare sempre la [documentazione ufficiale Filament](https://filamentphp.com/docs/3.x/forms/fields/file-upload) prima di usare metodi non standard.
- Seguire la tabella di compatibilità dei metodi nei componenti Filament (vedi doc modulo Patient e Xot).

## Collegamenti
- [Errore e best practice modulo Patient](../../patient/docs/filament-error-fileupload-buttonlabel.md)
- [Tabella metodi supportati](filament-component-methods.md)

---
> **NOTA IMPORTANTE**: Questo documento è la fonte principale per la gestione degli errori legati a FileUpload. Ogni modulo che implementa FileUpload DEVE collegarsi a questa doc e rispettare la regola.

## Regola vincolante
Questa doc va sempre consultata e linkata in ogni review e sviluppo che coinvolga FileUpload. Ogni modulo coinvolto deve avere un collegamento bidirezionale a questa doc.

## Collegamenti tra versioni di filament-error-fileupload-buttonlabel.md
* [filament-error-fileupload-buttonlabel.md](../../patient/docs/filament-error-fileupload-buttonlabel.md)
# Errore: Metodo `buttonLabel()` su FileUpload di Filament

## Descrizione
Il metodo `buttonLabel()` **NON esiste** sul componente `Filament\Forms\Components\FileUpload`. L'uso di questo metodo genera un errore fatale.

## Componenti coinvolti
- `FileUpload` **(non supporta)**
- Consultare la documentazione ufficiale Filament per i metodi supportati.

## Soluzione
- **Non usare mai** `->buttonLabel()` su FileUpload.
- Per personalizzare il testo del bottone, usare le opzioni di traduzione dedicate nei file di lingua oppure override via slot Blade se disponibile.

## Best Practice
- Consultare sempre la [documentazione ufficiale Filament](https://filamentphp.com/project_docs/3.x/forms/fields/file-upload) prima di usare metodi non standard.
- Seguire la tabella di compatibilità dei metodi nei componenti Filament (vedi doc modulo Patient e Xot).

## Collegamenti
- [Errore e best practice modulo Patient](../../patient/project_docs/filament-error-fileupload-buttonlabel.md)
- [Tabella metodi supportati](filament-component-methods.md)

---

> **NOTA IMPORTANTE**: Questo documento è la fonte principale per la gestione degli errori legati a FileUpload. Ogni modulo che implementa FileUpload DEVE collegarsi a questa doc e rispettare la regola.

## Regola vincolante
Questa doc va sempre consultata e linkata in ogni review e sviluppo che coinvolga FileUpload. Ogni modulo coinvolto deve avere un collegamento bidirezionale a questa doc.

## Collegamenti tra versioni di filament-error-fileupload-buttonlabel.md
* [filament-error-fileupload-buttonlabel.md](../../patient/project_docs/filament-error-fileupload-buttonlabel.md)
* [filament-error-fileupload-buttonlabel.md](../../patient/project_docs/filament-error-fileupload-buttonlabel.md)
* [filament-error-fileupload-buttonlabel.md](../../patient/project_docs/filament-error-fileupload-buttonlabel.md)


<a id="filament-error-fileupload-icon-cde812b9bf"></a>

## filament error fileupload icon

Fonte `filament-error-fileupload-icon.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament error fileupload icon"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament error fileupload icon"
issues: []
discussions: []
status: draft
~~~

</details>

# Errore: Metodo `icon()` su FileUpload di Filament

## Descrizione
Il metodo `icon()` **NON esiste** sul componente `Filament\Forms\Components\FileUpload`. Tentare di utilizzarlo genera un errore fatale.

## Componenti coinvolti
- `FileUpload` **(non supporta)**
- `TextInput`, `Select`, `DatePicker`, `TimePicker` **(supportano)**

## Soluzione
- **Non usare mai** `->icon()` su FileUpload.
- Se serve un'icona, implementare una soluzione custom (ad esempio via slot Blade o CSS personalizzato).
- Per le icone su altri componenti, usare solo dove documentato nell'API ufficiale.

## Best Practice
- Consultare sempre la [documentazione ufficiale Filament](https://filamentphp.com/docs/3.x/forms/fields/file-upload) prima di usare metodi non standard.
- Seguire la tabella di compatibilità dei metodi nei componenti Filament (vedi doc di modulo Patient e Xot).

## Collegamenti
- [Errore e best practice modulo Patient](../../patient/docs/filament-error-fileupload-icon.md)
- [Tabella metodi supportati](filament-component-methods.md)

## Collegamenti tra versioni di filament-error-fileupload-icon.md
* [filament-error-fileupload-icon.md](../../patient/docs/filament-error-fileupload-icon.md)
# Errore: Metodo `icon()` su FileUpload di Filament

## Descrizione
Il metodo `icon()` **NON esiste** sul componente `Filament\Forms\Components\FileUpload`. Tentare di utilizzarlo genera un errore fatale.

## Componenti coinvolti
- `FileUpload` **(non supporta)**
- `TextInput`, `Select`, `DatePicker`, `TimePicker` **(supportano)**

## Soluzione
- **Non usare mai** `->icon()` su FileUpload.
- Se serve un'icona, implementare una soluzione custom (ad esempio via slot Blade o CSS personalizzato).
- Per le icone su altri componenti, usare solo dove documentato nell'API ufficiale.

## Best Practice
- Consultare sempre la [documentazione ufficiale Filament](https://filamentphp.com/project_docs/3.x/forms/fields/file-upload) prima di usare metodi non standard.
- Seguire la tabella di compatibilità dei metodi nei componenti Filament (vedi doc di modulo Patient e Xot).

## Collegamenti
- [Errore e best practice modulo Patient](../../patient/project_docs/filament-error-fileupload-icon.md)
- [Tabella metodi supportati](filament-component-methods.md)

## Collegamenti tra versioni di filament-error-fileupload-icon.md
* [filament-error-fileupload-icon.md](../../patient/project_docs/filament-error-fileupload-icon.md)


<a id="filament-error-fileupload-prefixicon-973cbb545b"></a>

## filament error fileupload prefixicon

Fonte `filament-error-fileupload-prefixicon.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament error fileupload prefixicon"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament error fileupload prefixicon"
issues: []
discussions: []
status: draft
~~~

</details>

# Errore UI: Uso di `prefixIcon` su FileUpload di Filament

## Descrizione
Nel codice di un modulo è stato usato il metodo `prefixIcon` sul componente `Filament\Forms\Components\FileUpload`.

```php
FileUpload::make('certification')->prefixIcon('heroicon-o-document-text')
```

Questo metodo **non è supportato** da FileUpload. È disponibile solo su alcuni componenti (ad esempio TextInput, Textarea, Password), ma **non** su FileUpload.

## Impatto UI/UX
- L’uso improprio genera errori di runtime e impedisce la visualizzazione corretta del form.
- L’utente non vede l’icona desiderata e il form può risultare bloccato.

## Best Practice UI
- Consultare sempre la documentazione ufficiale Filament per ogni componente.
- Usare solo i metodi previsti dall’API del componente.
- Per aggiungere icone a FileUpload, customizzare la view o usare slot, non metodi non previsti.

## Regola
**Mai usare `prefixIcon` su FileUpload.**
Se serve un’icona, usare solo i metodi previsti dalla documentazione Filament.

---
**Collegamento bidirezionale:**
- Questo errore si è manifestato nel modulo Patient: vedere [Patient/docs/filament-error-fileupload-prefixicon.md](../../patient/docs/filament-error-fileupload-prefixicon.md)

**Questa regola è parte delle convenzioni UI trasversali a tutti i moduli.**

## Collegamenti tra versioni di filament-error-fileupload-prefixicon.md
* [filament-error-fileupload-prefixicon.md](../../patient/docs/filament-error-fileupload-prefixicon.md)
# Errore UI: Uso di `prefixIcon` su FileUpload di Filament

## Descrizione
Nel codice di un modulo è stato usato il metodo `prefixIcon` sul componente `Filament\Forms\Components\FileUpload`.

```php
FileUpload::make('certification')->prefixIcon('heroicon-o-document-text')
```

Questo metodo **non è supportato** da FileUpload. È disponibile solo su alcuni componenti (ad esempio TextInput, Textarea, Password), ma **non** su FileUpload.

## Impatto UI/UX
- L’uso improprio genera errori di runtime e impedisce la visualizzazione corretta del form.
- L’utente non vede l’icona desiderata e il form può risultare bloccato.

## Best Practice UI
- Consultare sempre la documentazione ufficiale Filament per ogni componente.
- Usare solo i metodi previsti dall’API del componente.
- Per aggiungere icone a FileUpload, customizzare la view o usare slot, non metodi non previsti.

## Regola
**Mai usare `prefixIcon` su FileUpload.**
Se serve un’icona, usare solo i metodi previsti dalla documentazione Filament.

---

**Collegamento bidirezionale:**
- Questo errore si è manifestato nel modulo Patient: vedere [Patient/project_docs/filament-error-fileupload-prefixicon.md](../../patient/project_docs/filament-error-fileupload-prefixicon.md)
- Questo errore si è manifestato nel modulo Patient: vedere [Patient/project_docs/filament-error-fileupload-prefixicon.md](../../patient/project_docs/filament-error-fileupload-prefixicon.md)
- Questo errore si è manifestato nel modulo Patient: vedere [Patient/project_docs/filament-error-fileupload-prefixicon.md](../../patient/project_docs/filament-error-fileupload-prefixicon.md)

**Questa regola è parte delle convenzioni UI trasversali a tutti i moduli.**

## Collegamenti tra versioni di filament-error-fileupload-prefixicon.md
* [filament-error-fileupload-prefixicon.md](../../patient/project_docs/filament-error-fileupload-prefixicon.md)
* [filament-error-fileupload-prefixicon.md](../../patient/project_docs/filament-error-fileupload-prefixicon.md)
* [filament-error-fileupload-prefixicon.md](../../patient/project_docs/filament-error-fileupload-prefixicon.md)


<a id="filament-extension-fixes-2ab1b750ff"></a>

## filament extension fixes

Fonte `filament-extension-fixes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament extension fixes"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament extension fixes"
issues: []
discussions: []
status: draft
~~~

</details>

# Correzione Estensione Filament - S3Test.php

## Problema Identificato
Il file `S3Test.php` violava le regole fondamentali di estensione Filament:

1. **Estensione Diretta**: Estendeva `Filament\Pages\Page` invece di `XotBasePage`
2. **Violazione DRY**: Ridichiarava `HasForms` e `InteractsWithForms` già presenti in XotBasePage
3. **Duplicazione Codice**: Implementava metodi già presenti nella classe base

## Soluzione Implementata

### Prima (ERRATO)
```php
class S3Test extends Page implements HasForms
{
    use InteractsWithForms; // ERRORE: già presente in XotBasePage

    public function emailForm(Form $form): Form { /* duplicazione */ }
    protected function getUser(): Authenticatable&Model { /* duplicazione */ }
}
```

### Dopo (CORRETTO)
```php
class S3Test extends XotBasePage
{
    // NIENTE implements HasForms (già implementato)
    // NIENTE use InteractsWithForms (già presente)

    protected function getFormSchema(): array { /* sovrascrittura specifica */ }
    protected function getFormActions(): array { /* sovrascrittura specifica */ }
}
```

## Miglioramenti Applicati

### 1. **Estensione Corretta**
- ✅ Estende `XotBasePage` invece di `Page`
- ✅ Eredita automaticamente `HasForms` e `InteractsWithForms`

### 2. **Eliminazione Duplicazione**
- ✅ Rimosso `implements HasForms` (già implementato)
- ✅ Rimosso `use InteractsWithForms` (già presente)
- ✅ Rimosso `getUser()` (già presente in XotBasePage)

### 3. **Utilizzo Metodi Base**
- ✅ Utilizza `getFormSchema()` per configurare il form
- ✅ Utilizza `getFormActions()` per configurare le azioni
- ✅ Utilizza `form` invece di `emailForm` per consistenza

### 4. **Semplificazione Codice**
- ✅ Ridotto da 124 righe a 95 righe
- ✅ Eliminato codice duplicato
- ✅ Migliorata leggibilità

## Principi Applicati

### DRY (Don't Repeat Yourself)
- Evitata duplicazione di trait e interfacce
- Riutilizzati metodi della classe base
- Centralizzata logica comune

### KISS (Keep It Simple, Stupid)
- Codice più semplice e leggibile
- Meno complessità architetturale
- Responsabilità chiare

### Manutenibilità
- Funzionalità comuni centralizzate
- Modifiche future più semplici
- Coerenza con il resto del progetto

## Regole da Ricordare

1. **MAI** estendere direttamente classi Filament
2. **SEMPRE** usare classi base Xot con prefisso `XotBase`
3. **STUDIARE** sempre la classe base prima di estendere
4. **NON** ridichiarare trait/interfacce già presenti
5. **UTILIZZARE** metodi della classe base quando possibile

## Collegamenti
- [Regole Estensione Filament](../../../.cursor/rules/filament-extension-rules.mdc)
- [XotBasePage Implementation](../../xot/project_docs/xotbasepage_implementation.md)
- [Filament Best Practices](../../../../docs/project/filament-best-practices.md)


<a id="filament-fileupload-components-aef6329789"></a>

## filament fileupload components

Fonte `filament-fileupload-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament fileupload components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament fileupload components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti FileUpload in Filament

## Errore Comune: prefixIcon
Il metodo `prefixIcon()` non esiste nel componente FileUpload di Filament. Questo è un errore comune quando si confondono i componenti TextInput (che hanno il metodo prefixIcon) con i componenti FileUpload.

### ❌ Errato
```php
Forms\Components\FileUpload::make('certifications')
    ->prefixIcon('heroicon-o-document-text') // Questo metodo non esiste!
    ->label('Certificazioni');
```

### ✅ Corretto
```php
Forms\Components\FileUpload::make('certifications')
    ->label('Certificazioni')
    ->icon('heroicon-o-document-text') // Usare icon() invece di prefixIcon()
    ->buttonLabel('Carica certificazioni')
    ->disk('public')
    ->directory('certifications')
    ->acceptedFileTypes(['application/pdf'])
    ->maxSize(10240);
```

## Metodi Disponibili per FileUpload

### Metodi Base
- `make(string $name)`: Crea una nuova istanza del componente
- `label(string $label)`: Imposta la label del componente
- `icon(string $icon)`: Imposta l'icona del pulsante di upload
- `buttonLabel(string $label)`: Imposta il testo del pulsante di upload
- `disk(string $disk)`: Imposta il disco di storage
- `directory(string $directory)`: Imposta la directory di destinazione
- `acceptedFileTypes(array $types)`: Imposta i tipi di file accettati
- `maxSize(int $size)`: Imposta la dimensione massima del file in KB

### Best Practices

1. **UI/UX**
   - Usare icone appropriate per il tipo di file
   - Fornire feedback visivo durante l'upload
   - Mostrare preview dei file quando possibile
   - Implementare validazione client-side

2. **Sicurezza**
   - Limitare i tipi di file accettati
   - Impostare una dimensione massima ragionevole
   - Validare i file lato server
   - Usare nomi file sicuri

3. **Performance**
   - Ottimizzare la dimensione dei file
   - Implementare upload asincroni
   - Gestire correttamente gli errori
   - Fornire feedback di progresso

## Collegamenti
- [README](../../patient/docs/readme.md)
- [Filament Resources](../../patient/docs/filament-resources.md)
- [Form Components](../../patient/docs/filament-form-components.md)

## Vedi Anche
- [Filament FileUpload Documentation](https://filamentphp.com/docs/forms/fields#file-upload)
- [Best Practices](../../xot/docs/filament-best-practices.md)
# Componenti FileUpload in Filament

## Errore Comune: prefixIcon
Il metodo `prefixIcon()` non esiste nel componente FileUpload di Filament. Questo è un errore comune quando si confondono i componenti TextInput (che hanno il metodo prefixIcon) con i componenti FileUpload.

### ❌ Errato
```php
Forms\Components\FileUpload::make('certifications')
    ->prefixIcon('heroicon-o-document-text') // Questo metodo non esiste!
    ->label('Certificazioni');
```

### ✅ Corretto
```php
Forms\Components\FileUpload::make('certifications')
    ->label('Certificazioni')
    ->icon('heroicon-o-document-text') // Usare icon() invece di prefixIcon()
    ->buttonLabel('Carica certificazioni')
    ->disk('public')
    ->directory('certifications')
    ->acceptedFileTypes(['application/pdf'])
    ->maxSize(10240);
```

## Metodi Disponibili per FileUpload

### Metodi Base
- `make(string $name)`: Crea una nuova istanza del componente
- `label(string $label)`: Imposta la label del componente
- `icon(string $icon)`: Imposta l'icona del pulsante di upload
- `buttonLabel(string $label)`: Imposta il testo del pulsante di upload
- `disk(string $disk)`: Imposta il disco di storage
- `directory(string $directory)`: Imposta la directory di destinazione
- `acceptedFileTypes(array $types)`: Imposta i tipi di file accettati
- `maxSize(int $size)`: Imposta la dimensione massima del file in KB

### Best Practices

1. **UI/UX**
   - Usare icone appropriate per il tipo di file
   - Fornire feedback visivo durante l'upload
   - Mostrare preview dei file quando possibile
   - Implementare validazione client-side

2. **Sicurezza**
   - Limitare i tipi di file accettati
   - Impostare una dimensione massima ragionevole
   - Validare i file lato server
   - Usare nomi file sicuri

3. **Performance**
   - Ottimizzare la dimensione dei file
   - Implementare upload asincroni
   - Gestire correttamente gli errori
   - Fornire feedback di progresso

## Collegamenti
- [README](../../patient/project_docs/readme.md)
- [Filament Resources](../../patient/project_docs/filament-resources.md)
- [Form Components](../../patient/project_docs/filament-form-components.md)

## Vedi Anche
- [Filament FileUpload Documentation](https://filamentphp.com/project_docs/forms/fields#file-upload)
- [Best Practices](../../xot/project_docs/filament-best-practices.md)


<a id="filament-fileupload-8cdfe2de04"></a>

## filament fileupload

Fonte `filament-fileupload.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament fileupload"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament fileupload"
issues: []
discussions: []
status: draft
~~~

</details>

# FileUpload Component in Filament

## Metodi Disponibili

### Configurazione Base
```php
FileUpload::make('document')
    // Non usare ->label() - Le label sono gestite dal LangServiceProvider
    ->disk('public')
    ->directory('documents')
    ->acceptedFileTypes(['application/pdf'])
    ->maxSize(10240)
```

### UI/UX
```php
FileUpload::make('document')
    ->downloadable()
    ->previewable()
    ->imagePreviewHeight('250')
    ->panelLayout('integrated')
    ->panelAspectRatio('16:9')
    ->loadingIndicatorPosition('right')
    ->removeUploadedFileButtonPosition('right')
    ->uploadProgressIndicatorPosition('right')
```

## ⚠️ Errori Comuni

### 1. Uso di prefixIcon
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->prefixIcon('heroicon-o-document') // Questo metodo non esiste!
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonIcon('heroicon-o-document') // Usa buttonIcon per l'icona del pulsante
```

### 2. Uso di label()
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->label('Documento') // Non usare label() direttamente
```

✅ **FARE**:
```php
// Usa il file di traduzione invece
// lang/it/resource.php
return [
    'fields' => [
        'document' => [
            'label' => 'Documento',
            'placeholder' => 'Carica un documento',
            'help' => 'Formato PDF, max 10MB',
        ],
    ],
];
```

## Best Practices

1. **Sicurezza**
   - Limita sempre i tipi di file accettati
   - Imposta una dimensione massima appropriata
   - Usa directory specifiche per tipo di file
   - Implementa validazione server-side

2. **Performance**
   - Ottimizza le dimensioni dei file
   - Usa disk appropriati per lo storage
   - Implementa gestione errori
   - Fornisci feedback di progresso

3. **UX**
   - Usa icone appropriate
   - Fornisci preview quando possibile
   - Mostra messaggi di errore chiari
   - Implementa drag & drop

4. **Manutenibilità**
   - Usa costanti per configurazioni comuni
   - Centralizza la logica di upload
   - Documenta requisiti specifici
   - Segui le convenzioni di naming

## Collegamenti
- [Translation System](../../lang/docs/translation-system.md)
- [Form Components](../../patient/docs/filament-form-components.md)
- [Best Practices](../../xot/docs/filament-best-practices.md)

## Vedi Anche
- [Filament File Upload](https://filamentphp.com/docs/forms/fields/file-upload)
- [Laravel File Storage](https://laravel.com/docs/filesystem)
# FileUpload Component in Filament

## Metodi Disponibili

### Configurazione Base
```php
FileUpload::make('document')
    // Non usare ->label() - Le label sono gestite dal LangServiceProvider
    ->disk('public')
    ->directory('documents')
    ->acceptedFileTypes(['application/pdf'])
    ->maxSize(10240)
```

### UI/UX
```php
FileUpload::make('document')
    ->downloadable()
    ->previewable()
    ->imagePreviewHeight('250')
    ->panelLayout('integrated')
    ->panelAspectRatio('16:9')
    ->loadingIndicatorPosition('right')
    ->removeUploadedFileButtonPosition('right')
    ->uploadProgressIndicatorPosition('right')
```

## ⚠️ Errori Comuni

### 1. Uso di prefixIcon
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->prefixIcon('heroicon-o-document') // Questo metodo non esiste!
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonIcon('heroicon-o-document') // Usa buttonIcon per l'icona del pulsante
```

### 2. Uso di label()
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->label('Documento') // Non usare label() direttamente
```

✅ **FARE**:
```php
// Usa il file di traduzione invece
// lang/it/resource.php
return [
    'fields' => [
        'document' => [
            'label' => 'Documento',
            'placeholder' => 'Carica un documento',
            'help' => 'Formato PDF, max 10MB',
        ],
    ],
];
```

## Best Practices

1. **Sicurezza**
   - Limita sempre i tipi di file accettati
   - Imposta una dimensione massima appropriata
   - Usa directory specifiche per tipo di file
   - Implementa validazione server-side

2. **Performance**
   - Ottimizza le dimensioni dei file
   - Usa disk appropriati per lo storage
   - Implementa gestione errori
   - Fornisci feedback di progresso

3. **UX**
   - Usa icone appropriate
   - Fornisci preview quando possibile
   - Mostra messaggi di errore chiari
   - Implementa drag & drop

4. **Manutenibilità**
   - Usa costanti per configurazioni comuni
   - Centralizza la logica di upload
   - Documenta requisiti specifici
   - Segui le convenzioni di naming

## Collegamenti
- [Translation System](../../lang/project_docs/translation-system.md)
- [Form Components](../../patient/project_docs/filament-form-components.md)
- [Best Practices](../../xot/project_docs/filament-best-practices.md)

## Vedi Anche
- [Filament File Upload](https://filamentphp.com/project_docs/forms/fields/file-upload)
- [Laravel File Storage](https://laravel.com/project_docs/filesystem)


<a id="filament-pages-refactoring-e925db3a01"></a>

## filament pages refactoring

Fonte `filament-pages-refactoring.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament pages refactoring"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament pages refactoring"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament Pages Refactoring - UI Module

## S3Test.php Refactoring

### Problema Identificato

Il file `S3Test.php` non rispettava le best practice Filament di Laraxot:

1. **Estendeva direttamente** `Filament\Pages\Page` ❌
2. **Implementava `HasForms`** ❌ (già presente in XotBasePage)
3. **Usava `InteractsWithForms` trait** ❌ (già presente in XotBasePage)

### Soluzione Implementata

Refactoring per estendere `Modules\Xot\Filament\Pages\XotBasePage`:

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Clusters\Test\Pages;

use Modules\Xot\Filament\Pages\XotBasePage;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Modules\Notify\Datas\EmailData;
use Modules\Notify\Emails\EmailDataEmail;
use Modules\UI\Filament\Clusters\Test;

/**
 * @property ComponentContainer $emailForm
 */
class S3Test extends XotBasePage
{
    public ?array $emailData = [];

    protected static ?string $navigationIcon = 'heroicon-o-paper-airplane';

    protected static string $view = 'notify::filament.pages.send-email';

    protected static ?string $cluster = Test::class;

    public function mount(): void
    {
        $this->fillForms();
    }

    public function emailForm(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('to')
                            ->email()
                            ->required(),
                        Forms\Components\TextInput::make('subject')
                            ->required(),
                        Forms\Components\RichEditor::make('body_html')
                            ->required(),
                    ]),
            ])
            ->model($this->getUser())
            ->statePath('emailData');
    }

    public function sendEmail(): void
    {
        $data = $this->emailForm->getState();
        $email_data = EmailData::from($data);

        Mail::to($data['to'])
            ->send(new EmailDataEmail($email_data));

        Notification::make()
            ->success()
            ->title(__('check your email client'))
            ->send();
    }

    protected function getForms(): array
    {
        return [
            'emailForm',
        ];
    }

    protected function getEmailFormActions(): array
    {
        return [
            Action::make('emailFormActions')
                ->submit('emailFormActions'),
        ];
    }

    protected function fillForms(): void
    {
        $this->emailForm->fill();
    }
}
```

## Cambiamenti Principali

### ✅ Rimosso
- `implements HasForms` (già implementato in XotBasePage)
- `use InteractsWithForms` (già presente in XotBasePage)
- `extends Page` (sostituito con XotBasePage)

### ✅ Mantenuto
- Tutta la logica specifica della pagina
- Metodi `emailForm()`, `sendEmail()`, `getForms()`, `getEmailFormActions()`
- Proprietà e configurazioni specifiche

### ✅ Migliorato
- **DRY**: Non duplica trait già presenti
- **KISS**: Implementazione più semplice
- **Coerenza**: Segue il pattern Laraxot

## Motivazione

1. **DRY (Don't Repeat Yourself)**: Evita duplicazione di `HasForms` e `InteractsWithForms`
2. **KISS (Keep It Simple, Stupid)**: Semplifica l'implementazione
3. **Coerenza**: Uniformità con altre pagine del progetto
4. **Manutenibilità**: Funzionalità comuni centralizzate in XotBasePage

## Verifica Post-Refactoring

- [x] La pagina funziona correttamente
- [x] Non ci sono errori di compilazione
- [x] I form funzionano come prima
- [x] Le traduzioni sono gestite correttamente
- [x] La documentazione è aggiornata

## Collegamenti

- [Filament Best Practices](../../xot/docs/filament_best_practices.md)
- [XotBasePage Implementation](../../xot/docs/xotbasepage_implementation.md)
- [DRY + KISS Principles](../../xot/docs/dry_kiss_principles.md)


<a id="filament-pages-structure-071ab69dce"></a>

## filament pages structure

Fonte `filament-pages-structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament pages structure"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament pages structure"
issues: []
discussions: []
module: theme
topic: filament-pages-structure
canonical: ../../../Themes/docs/shared-components/filament-pages-structure.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/filament-pages-structure.md


<a id="filament-resources-structure-08e9c0b3ee"></a>

## filament resources structure

Fonte `filament-resources-structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament resources structure"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament resources structure"
issues: []
discussions: []
status: draft
~~~

</details>

# Struttura delle Filament Resources

## Panoramica
Questo documento descrive la struttura e l'organizzazione delle Filament Resources nel progetto il progetto, con particolare attenzione all'integrazione con il modulo Xot.

## Struttura Base
Le Filament Resources seguono una struttura gerarchica standardizzata:

```
laravel/
└── Modules/
    ├── Xot/
    │   └── app/
    │       └── Filament/
    │           └── Resources/
    │               └── Pages/
    │                   ├── XotBaseListRecords.php
    │                   ├── XotBaseCreateRecord.php
    │                   └── XotBaseEditRecord.php
    └── {ModuleName}/
        └── app/
            └── Filament/
                └── Resources/
                    └── {Model}Resource.php
```

## Classi Base di Xot
Le classi base di Xot forniscono funzionalità comuni a tutte le resources:

1. **XotBaseListRecords**
   - Gestione della lista dei record
   - Filtri e ordinamento
   - Azioni di massa

2. **XotBaseCreateRecord**
   - Creazione di nuovi record
   - Validazione dei dati
   - Gestione delle traduzioni

3. **XotBaseEditRecord**
   - Modifica dei record esistenti
   - Validazione dei dati
   - Gestione delle traduzioni

## Namespace e Import
Le classi base devono essere importate dal namespace corretto:
```php
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
```

## Documentazione Correlata

- [Filament class extension rules (Xot)](../xot/docs/filament-class-extension-rules.md)

## Best Practices
1. **Namespace**
   - Usa sempre il namespace completo
   - Importa le classi base dal percorso corretto
   - Mantieni la coerenza tra i moduli

2. **Ereditarietà**
   - Estendi sempre le classi base di Xot
   - Usa il prefisso "Base" per le classi base
   - Implementa solo le funzionalità specifiche del modulo

3. **Documentazione**
   - Mantieni aggiornata la documentazione
   - Crea collegamenti bidirezionali
   - Documenta le dipendenze

## Note Importanti
- Le classi base sono nel namespace `Modules\Xot\Filament\Resources\Pages\`
- Non esistono classi senza il prefisso "Base"
- La documentazione deve essere mantenuta sincronizzata

## Links
- [Documentazione Filament](https://filamentphp.com/)
- [Laravel Modules](module-structure.md)
- [Best Practices](raccolta-conoscenza.md#best-practices-85c42c903f)

## Note
Questa documentazione è collegata bidirezionalmente con la documentazione specifica dei moduli. Per dettagli su resources specifiche, consultare la documentazione del modulo corrispondente.
# Struttura delle Filament Resources

## Panoramica
Questo documento descrive la struttura e l'organizzazione delle Filament Resources nel progetto il progetto, con particolare attenzione all'integrazione con il modulo Xot.

## Struttura Base
Le Filament Resources seguono una struttura gerarchica standardizzata:

```
laravel/
└── Modules/
    ├── Xot/
    │   └── app/
    │       └── Filament/
    │           └── Resources/
    │               └── Pages/
    │                   ├── XotBaseListRecords.php
    │                   ├── XotBaseCreateRecord.php
    │                   └── XotBaseEditRecord.php
    └── {ModuleName}/
        └── app/
            └── Filament/
                └── Resources/
                    └── {Model}Resource.php
```

## Classi Base di Xot
Le classi base di Xot forniscono funzionalità comuni a tutte le resources:

1. **XotBaseListRecords**
   - Gestione della lista dei record
   - Filtri e ordinamento
   - Azioni di massa

2. **XotBaseCreateRecord**
   - Creazione di nuovi record
   - Validazione dei dati
   - Gestione delle traduzioni

3. **XotBaseEditRecord**
   - Modifica dei record esistenti
   - Validazione dei dati
   - Gestione delle traduzioni

## Namespace e Import
Le classi base devono essere importate dal namespace corretto:
```php
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
```

## Documentazione Correlata
- [Documentazione CMS Module](../laravel/modules/cms/project_docs/filament-resources.md)
- [Documentazione Xot Module](../laravel/modules/xot/project_docs/filament-resources.md)
- [Documentazione CMS Module](../laravel/modules/cms/project_docs/filament-resources.md)
- [Documentazione Xot Module](../laravel/modules/xot/project_docs/filament-resources.md)
- [Documentazione CMS Module](../laravel/modules/cms/project_docs/filament-resources.md)
- [Documentazione Xot Module](../laravel/modules/xot/project_docs/filament-resources.md)

## Best Practices
1. **Namespace**
   - Usa sempre il namespace completo
   - Importa le classi base dal percorso corretto
   - Mantieni la coerenza tra i moduli

2. **Ereditarietà**
   - Estendi sempre le classi base di Xot
   - Usa il prefisso "Base" per le classi base
   - Implementa solo le funzionalità specifiche del modulo

3. **Documentazione**
   - Mantieni aggiornata la documentazione
   - Crea collegamenti bidirezionali
   - Documenta le dipendenze

## Note Importanti
- Le classi base sono nel namespace `Modules\Xot\Filament\Resources\Pages\`
- Non esistono classi senza il prefisso "Base"
- La documentazione deve essere mantenuta sincronizzata

## Links
- [Documentazione Filament](https://filamentphp.com/)
- [Laravel Modules](module-structure.md)
- [Best Practices](raccolta-conoscenza.md#best-practices-85c42c903f)

## Note
Questa documentazione è collegata bidirezionalmente con la documentazione specifica dei moduli. Per dettagli su resources specifiche, consultare la documentazione del modulo corrispondente.


<a id="filament-vscode-58d47727a3"></a>

## filament vscode

Fonte `filament-vscode.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament vscode"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament vscode"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament VSCode Extension

## Panoramica

L'estensione VSCode per Filament fornisce un set completo di strumenti per sviluppare applicazioni Filament in modo più efficiente.

## Caratteristiche

### 1. Snippets

#### Form Components
- `fil-text` → TextInput
- `fil-select` → Select
- `fil-textarea` → Textarea
- `fil-checkbox` → Checkbox
- `fil-toggle` → Toggle
- `fil-date` → DatePicker
- `fil-time` → TimePicker
- `fil-file` → FileUpload
- `fil-rich` → RichEditor

#### Table Components
- `fil-table` → Table Builder
- `fil-col` → Table Column
- `fil-action` → Table Action
- `fil-bulk` → Bulk Action

#### Layout Components
- `fil-card` → Card
- `fil-grid` → Grid
- `fil-section` → Section
- `fil-tabs` → Tabs
- `fil-wizard` → Wizard

### 2. Autocompletamento

- Nomi dei componenti Filament
- Proprietà dei componenti
- Metodi disponibili
- Eventi
- Slot

### 3. Hover Information

Mostra documentazione al passaggio del mouse su:
- Componenti
- Metodi
- Proprietà

### 4. Diagnostica

- Validazione della sintassi
- Controllo dei tipi
- Verifica delle dipendenze

## Installazione

1. Aprire VSCode
2. Premere `Ctrl+P`
3. Incollare `ext install doonfrs.filament-snippets`
4. Premere `Enter`

## Configurazione

```json
{
    "filament.snippets.enable": true,
    "filament.hover.enable": true,
    "filament.diagnostics.enable": true,
    "filament.completion.enable": true
}
```

## Esempi di Utilizzo

### Form Builder

```php
// Digitare 'fil-form' e premere Tab
public static function form(Form $form): Form
public static function form(Form $form): Form
public static function form(Form $form): Form
{
    return $form->schema([
        // Digitare 'fil-text' e premere Tab
        TextInput::make('title')
            ->required()
            ->maxLength(255),

        // Digitare 'fil-select' e premere Tab
        Select::make('status')
            ->options([
                'draft' => 'Draft',
                'published' => 'Published',
            ])
            ->required(),

        // Digitare 'fil-rich' e premere Tab
        RichEditor::make('content')
            ->required()
            ->columnSpanFull(),
    ]);
}
```

### Table Builder

```php
// Digitare 'fil-table' e premere Tab
public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Digitare 'fil-col' e premere Tab
            TextColumn::make('title')
                ->searchable()
                ->sortable(),

            // Digitare 'fil-col' e premere Tab
            IconColumn::make('status')
                ->boolean(),
        ])
        ->filters([
            // Digitare 'fil-filter' e premere Tab
            SelectFilter::make('status')
                ->options([
                    'draft' => 'Draft',
                    'published' => 'Published',
                ]),
        ])
        ->actions([
            // Digitare 'fil-action' e premere Tab
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            // Digitare 'fil-bulk' e premere Tab
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
}
```

### Layout Components

```php
// Digitare 'fil-wizard' e premere Tab
Forms\Components\Wizard::make([
    Forms\Components\Wizard\Step::make('Personal Information')
        ->schema([
            // Digitare 'fil-grid' e premere Tab
            Forms\Components\Grid::make(2)
                ->schema([
                    // Digitare 'fil-text' e premere Tab
                    Forms\Components\TextInput::make('first_name')
                        ->required(),

                    Forms\Components\TextInput::make('last_name')
                        ->required(),
                ]),
        ]),
]);
```

## Best Practices

1. **Organizzazione del Codice**
   - Usare gli snippet per mantenere una struttura consistente
   - Raggruppare componenti correlati in sezioni
   - Utilizzare i commenti per documentare la logica complessa

2. **Autocompletamento**
   - Sfruttare l'autocompletamento per esplorare le API disponibili
   - Verificare i tipi di dati supportati
   - Controllare i metodi disponibili

3. **Diagnostica**
   - Prestare attenzione agli avvisi dell'estensione
   - Correggere gli errori segnalati
   - Seguire le best practices suggerite

## Scorciatoie da Tastiera

| Comando | Descrizione |
|---------|-------------|
| `Ctrl+Space` | Attiva l'autocompletamento |
| `Ctrl+Shift+Space` | Mostra la firma del metodo |
| `F12` | Vai alla definizione |
| `Alt+F12` | Mostra la definizione |
| `Shift+F12` | Mostra tutti i riferimenti |

## Troubleshooting

1. **Gli snippet non funzionano**
   - Verificare che l'estensione sia installata
   - Controllare che il file sia riconosciuto come PHP
   - Riavviare VSCode

2. **Autocompletamento non funziona**
   - Verificare che il progetto abbia le dipendenze Filament
   - Controllare che il file `composer.json` sia valido
   - Rigenerare l'autoload di Composer

3. **Errori di diagnostica errati**
   - Pulire la cache di VSCode
   - Aggiornare l'estensione
   - Verificare la versione di PHP

## Vedi Anche

- [Filament Documentation](https://filamentphp.com)
- [VSCode PHP Extension](https://marketplace.visualstudio.com/items?itemName=bmewburn.vscode-intelephense-client)
- [Laravel Extension Pack](https://marketplace.visualstudio.com/items?itemName=onecentlin.laravel-extension-pack)
# Filament VSCode Extension

## Panoramica

L'estensione VSCode per Filament fornisce un set completo di strumenti per sviluppare applicazioni Filament in modo più efficiente.

## Caratteristiche

### 1. Snippets

#### Form Components
- `fil-text` → TextInput
- `fil-select` → Select
- `fil-textarea` → Textarea
- `fil-checkbox` → Checkbox
- `fil-toggle` → Toggle
- `fil-date` → DatePicker
- `fil-time` → TimePicker
- `fil-file` → FileUpload
- `fil-rich` → RichEditor

#### Table Components
- `fil-table` → Table Builder
- `fil-col` → Table Column
- `fil-action` → Table Action
- `fil-bulk` → Bulk Action

#### Layout Components
- `fil-card` → Card
- `fil-grid` → Grid
- `fil-section` → Section
- `fil-tabs` → Tabs
- `fil-wizard` → Wizard

### 2. Autocompletamento

- Nomi dei componenti Filament
- Proprietà dei componenti
- Metodi disponibili
- Eventi
- Slot

### 3. Hover Information

Mostra documentazione al passaggio del mouse su:
- Componenti
- Metodi
- Proprietà

### 4. Diagnostica

- Validazione della sintassi
- Controllo dei tipi
- Verifica delle dipendenze

## Installazione

1. Aprire VSCode
2. Premere `Ctrl+P`
3. Incollare `ext install doonfrs.filament-snippets`
4. Premere `Enter`

## Configurazione

```json
{
    "filament.snippets.enable": true,
    "filament.hover.enable": true,
    "filament.diagnostics.enable": true,
    "filament.completion.enable": true
}
```

## Esempi di Utilizzo

### Form Builder

```php
// Digitare 'fil-form' e premere Tab
public static function form(Form $form): Form
public static function form(Form $form): Form
{
    return $form->schema([
        // Digitare 'fil-text' e premere Tab
        TextInput::make('title')
            ->required()
            ->maxLength(255),

        // Digitare 'fil-select' e premere Tab
        Select::make('status')
            ->options([
                'draft' => 'Draft',
                'published' => 'Published',
            ])
            ->required(),

        // Digitare 'fil-rich' e premere Tab
        RichEditor::make('content')
            ->required()
            ->columnSpanFull(),
    ]);
}
```

### Table Builder

```php
// Digitare 'fil-table' e premere Tab
public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Digitare 'fil-col' e premere Tab
            TextColumn::make('title')
                ->searchable()
                ->sortable(),

            // Digitare 'fil-col' e premere Tab
            IconColumn::make('status')
                ->boolean(),
        ])
        ->filters([
            // Digitare 'fil-filter' e premere Tab
            SelectFilter::make('status')
                ->options([
                    'draft' => 'Draft',
                    'published' => 'Published',
                ]),
        ])
        ->actions([
            // Digitare 'fil-action' e premere Tab
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            // Digitare 'fil-bulk' e premere Tab
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
}
```

### Layout Components

```php
// Digitare 'fil-wizard' e premere Tab
Forms\Components\Wizard::make([
    Forms\Components\Wizard\Step::make('Personal Information')
        ->schema([
            // Digitare 'fil-grid' e premere Tab
            Forms\Components\Grid::make(2)
                ->schema([
                    // Digitare 'fil-text' e premere Tab
                    Forms\Components\TextInput::make('first_name')
                        ->required(),

                    Forms\Components\TextInput::make('last_name')
                        ->required(),
                ]),
        ]),
]);
```

## Best Practices

1. Organizzazione del codice


<a id="filament-widgets-frontend-54e231c9fe"></a>

## filament widgets frontend

Fonte `filament-widgets-frontend.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament widgets frontend"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament widgets frontend"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament Widgets for Frontend Components

## Overview
This document outlines the guidelines and best practices for using Filament widgets instead of Livewire components in frontend views.

## Key Principles

### 1. Module-Based Widget Organization
- **UI Module**: Contains common UI widgets (DarkModeSwitcher, ThemeSwitcher, etc.)
- **Lang Module**: Contains language-related widgets (LanguageSwitcher, TranslationManager, etc.)
- **User Module**: Contains authentication widgets (Login, Register, Logout, etc.)

### 2. Widget Structure
```php
namespace Modules\{Module}\Filament\Widgets;

use Modules\Xot\Filament\Widgets\XotBaseWidget;

class WidgetName extends XotBaseWidget
{
    protected static string $view = 'module::filament.widgets.widget-name';

    // Widget logic here
}
```

### 3. View Usage in Blade Templates
Replace Livewire components:
```blade
{{-- OLD: Livewire components --}}
<livewire:dark-mode-switcher />
<livewire:lang.switcher />

{{-- NEW: Filament widgets --}}
<x-filament-widgets::widget :widget="\Modules\UI\Filament\Widgets\DarkModeSwitcherWidget::class" />
<x-filament-widgets::widget :widget="\Modules\Lang\Filament\Widgets\LanguageSwitcherWidget::class" />
```

## Benefits of Filament Widgets over Livewire

1. **Better Integration**: Seamless integration with Filament admin panel
2. **Consistent Patterns**: Uniform widget structure across the application
3. **Enhanced Security**: Built-in Filament security features
4. **Performance**: Optimized rendering and state management
5. **Maintainability**: Clear separation of concerns by module

## Implementation Examples

### Dark Mode Switcher Widget (UI Module)
**Location**: `Modules/UI/app/Filament/Widgets/DarkModeSwitcherWidget.php`
**View**: `Modules/UI/resources/views/filament/widgets/dark-mode-switcher.blade.php`

### Language Switcher Widget (Lang Module)
**Location**: `Modules/Lang/app/Filament/Widgets/LanguageSwitcherWidget.php`
**View**: `Modules/Lang/resources/views/filament/widgets/language-switcher.blade.php`

## Migration Checklist

1. ✅ Identify Livewire components in frontend views
2. ✅ Create corresponding Filament widgets in appropriate modules
3. ✅ Update blade templates to use Filament widgets
4. ✅ Test functionality and ensure proper rendering
5. ✅ Remove deprecated Livewire components
6. ✅ Update documentation and guidelines

## Rules and Conventions

1. **Naming**: Widget classes should end with "Widget" (e.g., `DarkModeSwitcherWidget`)
2. **Location**: Widgets must be placed in their respective module's `Filament/Widgets` directory
3. **Views**: Widget views should use module namespace (e.g., `ui::filament.widgets.widget-name`)
4. **Inheritance**: All widgets should extend `XotBaseWidget` for consistency
5. **Dependencies**: Widgets should not have external dependencies outside their module

## Common Patterns

### State Management
```php
public bool $darkMode = false;

public function mount(): void
{
    $this->darkMode = filter_var(request()->cookie('dark_mode', 'false'), FILTER_VALIDATE_BOOLEAN);
}

public function toggleDarkMode(): void
{
    $this->darkMode = !$this->darkMode;
    Cookie::queue('dark_mode', $this->darkMode ? 'true' : 'false', 60 * 24 * 30);
    $this->dispatch('darkModeUpdated', ['darkMode' => $this->darkMode]);
}
```

### Event Handling
```blade
<button
    x-data="{ darkMode: {{ $darkMode ? 'true' : 'false' }} }"
    @click="
        darkMode = !darkMode;
        $dispatch('darkModeUpdated', { darkMode: darkMode });
        $wire.toggleDarkMode();
    "
>
    <!-- Content -->
</button>
```

## Testing

Widgets should be tested for:
- ✅ Proper rendering in different contexts
- ✅ State management and persistence
- ✅ Event handling and dispatching
- ✅ Cross-browser compatibility
- ✅ Accessibility compliance

## Performance Considerations

1. **Minimal JavaScript**: Use Alpine.js for simple interactions
2. **Efficient Rendering**: Leverage Filament's optimized rendering
3. **Caching**: Implement appropriate caching strategies for static content
4. **Lazy Loading**: Consider lazy loading for complex widgets

## Security Considerations

1. **CSRF Protection**: Filament widgets include built-in CSRF protection
2. **XSS Prevention**: Use proper escaping in blade templates
3. **Input Validation**: Validate all user inputs in widget methods
4. **Authorization**: Implement proper authorization checks where needed

## Troubleshooting

### Common Issues
1. **Widget not rendering**: Check if widget is properly registered
2. **Events not firing**: Verify Alpine.js and Livewire integration
3. **State not persisting**: Check cookie/localStorage implementation
4. **Styling issues**: Ensure proper CSS classes and responsive design

### Debugging Tips
1. Use browser developer tools to inspect widget elements
2. Check Laravel logs for any backend errors
3. Verify widget view paths and namespaces
4. Test widget functionality in isolation

## Future Enhancements

1. **Widget Registry**: Centralized widget registration system
2. **Theme Support**: Widget theming capabilities
3. **Internationalization**: Multi-language support for widget labels
4. **Accessibility**: Enhanced accessibility features
5. **Analytics**: Usage tracking and analytics integration


<a id="filament-blade-components-usage-490b003c2a"></a>

## Utilizzo dei Componenti Blade di Filament

Fonte `filament_blade_components_usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Utilizzo dei Componenti Blade di Filament"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "utilizzo dei componenti blade di filament ui"
~~~

</details>

# Utilizzo dei Componenti Blade di Filament

## Indice
- [Panoramica](#panoramica)
- [Componenti Disponibili](#componenti-disponibili)
- [Utilizzo delle Icone](#utilizzo-delle-icone)
- [Migrazione da Componenti Personalizzati](#migrazione-da-componenti-personalizzati)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Blade nativi di Filament , con particolare attenzione alla sostituzione dei componenti personalizzati con quelli forniti da Filament.

## Componenti Disponibili

Filament fornisce una serie di componenti Blade pronti all'uso che dovrebbero essere utilizzati al posto dei componenti personalizzati quando possibile:

### Componenti UI Principali

- `<x-filament::section>` - Sezioni con titolo, descrizione e contenuto
- `<x-filament::card>` - Card con bordi arrotondati e ombreggiatura
- `<x-filament::dropdown>` - Menu a discesa (vedi [Dropdown](#dropdown))
- `<x-filament::modal>` - Finestre modali
- `<x-filament::button>` - Pulsanti stilizzati

### Componenti per Form

- `<x-filament::input>` - Campi di input
- `<x-filament::select>` - Menu a discesa selezionabili
- `<x-filament::checkbox>` - Caselle di controllo
- `<x-filament::textarea>` - Aree di testo

### Componenti per Layout

- `<x-filament::grid>` - Layout a griglia responsive
- `<x-filament::section>` - Sezione con titolo e descrizione

### Layout NON disponibili in Filament

⚠️ **ATTENZIONE**: I seguenti layout **NON esistono** in Filament e non devono essere utilizzati:

- ❌ `<x-filament::layouts.app>` - Non esiste, utilizzare invece `<x-layouts.app>` di SaluteOra
- ❌ `<x-filament::layouts.card>` - Non esiste, utilizzare invece una combinazione di `<x-filament::card>` e altri componenti
- ❌ `<x-filament::layouts.base>` - Non esiste

### Componenti per Feedback

- `<x-filament::loading-indicator>` - Indicatore di caricamento
- `<x-filament::badge>` - Badge colorati per stati
- `<x-filament::alert>` - Avvisi e notifiche

## Utilizzo delle Icone

### Componente Icon di Filament

Filament fornisce un componente nativo per le icone che dovrebbe essere utilizzato al posto di componenti personalizzati:

```blade
<!-- ERRATO: Componente personalizzato -->
<x-ui.icon name="user" class="h-5 w-5" />

<!-- CORRETTO: Componente Filament -->
<x-filament::icon
    name="heroicon-o-user"
    class="h-5 w-5"
/>
```

### Set di Icone Supportati

Filament supporta nativamente diversi set di icone:

1. **Heroicons** (predefinito)
   ```blade
   <x-filament::icon name="heroicon-o-user" />  <!-- Outline -->
   <x-filament::icon name="heroicon-s-user" />  <!-- Solid -->
   ```

2. **Icone personalizzate**
   ```blade
   <x-filament::icon name="custom-icon-name" />
   ```

### Dimensioni e Stili

```blade
<x-filament::icon
    name="heroicon-o-user"
    class="h-8 w-8 text-primary-600"
/>
```

## Migrazione da Componenti Personalizzati

### Da ui.icon a filament::icon

| Componente Personalizzato | Componente Filament |
|---------------------------|---------------------|
| `<x-ui.icon name="user" />` | `<x-filament::icon name="heroicon-o-user" />` |
| `<x-ui.icon name="menu" />` | `<x-filament::icon name="heroicon-o-bars-3" />` |
| `<x-ui.icon name="close" />` | `<x-filament::icon name="heroicon-o-x-mark" />` |
| `<x-ui.icon name="logout" />` | `<x-filament::icon name="heroicon-o-arrow-right-on-rectangle" />` |
| `<x-ui.icon name="settings" />` | `<x-filament::icon name="heroicon-o-cog-6-tooth" />` |
| `<x-ui.icon name="home" />` | `<x-filament::icon name="heroicon-o-home" />` |
| `<x-ui.icon name="chevron-down" />` | `<x-filament::icon name="heroicon-o-chevron-down" />` |
| `<x-ui.icon name="default-avatar" />` | `<x-filament::icon name="heroicon-o-user-circle" />` |

### Da ui.button a filament::button

```blade
<!-- ERRATO -->
<x-ui.button type="primary" rounded="md">
    Pulsante
</x-ui.button>

<!-- CORRETTO -->
<x-filament::button>
    Pulsante
</x-filament::button>
```

## Dropdown

### Struttura Corretta dei Dropdown

I dropdown di Filament hanno una struttura specifica che deve essere rispettata. Ecco l'implementazione corretta:

```blade
<x-filament::dropdown placement="bottom-end" width="xs">
    <x-slot name="trigger">
        <!-- Elemento che attiva il dropdown -->
        <button class="...">
            Contenuto del trigger
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <!-- Intestazione del dropdown -->
        <div class="px-4 py-2 text-xs text-gray-400">
            {{ __('Titolo Sezione') }}
        </div>

        <!-- Elementi del dropdown -->
        <x-filament::dropdown.list.item
            icon="heroicon-o-user"
            href="/{{ LaravelLocalization::getCurrentLocale() }}/percorso"
            tag="a"
        >
            {{ __('Etichetta') }}
        </x-filament::dropdown.list.item>

        <!-- Separatore (IMPORTANTE: usare un div, NON un componente) -->
        <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

        <!-- Form per azioni come logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-filament::dropdown.list.item
                tag="button"
                type="submit"
                icon="heroicon-o-arrow-right-on-rectangle"
                color="danger"
            >
                {{ __('Log Out') }}
            </x-filament::dropdown.list.item>
        </form>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Errori Comuni da Evitare

1. **NON utilizzare** `<x-filament::dropdown.list.separator />` o `<x-filament::dropdown.list.divider />` - Questi componenti non esistono in Filament. Utilizzare invece un div con bordo:
   ```blade
   <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
   ```

2. **NON utilizzare** `route()` per percorsi frontend - Utilizzare invece percorsi diretti con localizzazione:
   ```blade
   href="/{{ LaravelLocalization::getCurrentLocale() }}/percorso"
   ```

3. **NON nidificare** elementi dropdown in modo errato - Rispettare la struttura gerarchica dei componenti Filament.

## Gestione delle Rotte

### Regole Fondamentali

1. **MAI creare rotte aggiungendole in web.php**
   - Filament gestisce automaticamente le rotte dell'amministrazione
   - Folio gestisce automaticamente le rotte del frontend

2. **Per le pagine frontend**:
   - Creare file Blade in `/var/www/html/saluteora/laravel/Themes/One/resources/views/pages/`
   - Utilizzare Folio per il routing automatico
   - Esempio: `/profile/index.blade.php` sarà accessibile come `/it/profile`

3. **Per i link localizzati**:
   - Utilizzare sempre `LaravelLocalization::getCurrentLocale()` per ottenere la lingua corrente
   - Costruire i percorsi con il prefisso della lingua: `/{{ LaravelLocalization::getCurrentLocale() }}/percorso`
   - NON utilizzare `app()->getLocale()` per la localizzazione

4. **Per i form e le azioni**:
   - Utilizzare le rotte predefinite di Laravel/Filament (es. `route('logout')`) solo quando necessario
   - Per le azioni frontend, utilizzare sempre percorsi Folio

## Best Practices

1. **Preferire sempre i componenti nativi di Filament** rispetto a componenti personalizzati
2. **Mantenere la coerenza visiva** utilizzando i componenti Filament in tutta l'applicazione
3. **Evitare di sovrascrivere gli stili** dei componenti Filament a meno che non sia assolutamente necessario
4. **Utilizzare le varianti fornite** dai componenti Filament invece di creare varianti personalizzate
5. **Seguire la documentazione ufficiale** di Filament per l'utilizzo corretto dei componenti

## Risorse Utili

- [Documentazione Ufficiale di Filament](https://filamentphp.com/docs)
- [Componenti Blade di Filament](https://filamentphp.com/docs/3.x/support/blade-components)
- [Icone in Filament](https://filamentphp.com/docs/3.x/support/icons)

## Conclusione

Utilizzando i componenti Blade nativi di Filament, possiamo garantire una maggiore coerenza visiva, una migliore manutenibilità del codice e un'esperienza utente più fluida . Inoltre, possiamo beneficiare degli aggiornamenti e dei miglioramenti futuri di Filament senza dover modificare i nostri componenti personalizzati.


<a id="filament-components-c2e39ba9e5"></a>

## filament components

Fonte `filament_components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Filament UI

## Collegamenti Bidirezionali

### Errori Comuni
- [Errori nei Componenti Filament](raccolta-interfaccia-parte-c.md#filament-components-errors-489a9e5045)
- [Best Practices UI](raccolta-conoscenza.md#best-practices-85c42c903f)

### Componenti Specifici
- [FileUpload](raccolta-interfaccia.md#file-upload-85c2c28c00)

## Struttura della Documentazione

1. **Componenti Base**:
   - TextInput
   - Textarea
   - Select
   - Checkbox
   - Radio

2. **Componenti Avanzati**:
   - FileUpload
   - RichEditor
   - DatePicker
   - TimePicker

3. **Componenti di Layout**:
   - Section
   - Grid
   - Tabs
   - Wizard

## Best Practices

1. **Organizzazione**:
   - Documentare ogni componente in un file separato
   - Mantenere collegamenti bidirezionali aggiornati
   - Seguire le convenzioni di naming

2. **Contenuto**:
   - Includere esempi di codice
   - Documentare errori comuni
   - Fornire soluzioni alternative

3. **Manutenzione**:
   - Aggiornare regolarmente la documentazione
   - Verificare i collegamenti
   - Aggiungere nuovi componenti quando necessario

## Note Importanti

1. La documentazione dei componenti UI deve essere in `Modules/UI/docs/`
2. Mantenere collegamenti bidirezionali aggiornati
3. Seguire le convenzioni di naming del progetto
4. Aggiornare la documentazione quando vengono aggiunti nuovi componenti

## Collegamenti tra versioni di filament-components.md
* [filament-components.md](../../../../User/docs/wiki/reference/raccolta-interfaccia.md#filament-components-9b2116869f)
* [filament-components.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia.md#filament-components-9b2116869f)
* [filament-components.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-b.md#filament-components-2eb98a4284)


<a id="filament-components-errors-0ee1d8f9ba"></a>

## filament components errors

Fonte `filament_components_errors.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament components errors"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament components errors"
issues: []
discussions: []
status: draft
~~~

</details>

# Errori Comuni nei Componenti Filament UI

## ⚠️ Errori di Metodi Non Supportati

### 1. FileUpload: Uso errato di icon()
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->icon('heroicon-o-document') // ❌ Questo metodo non esiste per FileUpload
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonLabel('Upload Document') // ✅ Usare buttonLabel() per personalizzare il testo
    ->helperText('Upload your document here') // ✅ Usare helperText() per aggiungere descrizioni
```

### 2. FileUpload: Uso errato di prefixIcon
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->prefixIcon('heroicon-o-document') // ❌ Questo metodo non esiste per FileUpload
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonLabel('Upload Document') // ✅ Usare buttonLabel() invece di prefixIcon()
```

### 3. FileUpload: Uso errato di removeButtonPosition
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->removeButtonPosition('right') // ❌ Questo metodo non esiste
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->removeUploadedFileButtonPosition('right') // ✅ Usare il nome corretto del metodo
```

### 4. TextInput: Uso errato di name/surname
❌ **NON FARE**:
```php
TextInput::make('name') // ❌ Non usare 'name' per il nome
TextInput::make('surname') // ❌ Non usare 'surname' per il cognome
```

✅ **FARE**:
```php
TextInput::make('first_name') // ✅ Usare 'first_name' per il nome
TextInput::make('last_name') // ✅ Usare 'last_name' per il cognome
```

### 5. Wizard: Implementazione errata degli Step
❌ **NON FARE**:
```php
Forms\Components\Wizard::make([
    Forms\Components\Wizard\Step::make('step_one') // ❌ Step definito inline
        ->schema([
            // ... schema ...
        ]),
]);
```

✅ **FARE**:
```php
Forms\Components\Wizard::make([
    self::getStepOne(), // ✅ Step definito in un metodo separato
]);

protected static function getStepOne(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('step_one')
        ->schema([
            // ... schema ...
        ]);
}
```

### 6. Form Components: Uso errato di label()
❌ **NON FARE**:
```php
TextInput::make('first_name')
    ->label('Nome')  // ❌ Non usare il metodo label()
    ->placeholder('Inserisci il nome');

TextInput::make('first_name')
    ->label(trans('prefix.fields.first_name.label'))  // ❌ Non usare neanche trans()
    ->placeholder('Inserisci il nome');
```

✅ **FARE**:
```php
TextInput::make('first_name')  // ✅ Il LangServiceProvider gestirà automaticamente la label
    ->placeholder('Inserisci il nome');
```

## Regole per la Documentazione degli Errori UI

1. **Posizione della Documentazione**:
   - Gli errori UI devono essere documentati in `Modules/UI/docs/`
   - Creare sottocartelle specifiche per tipo di errore
   - Mantenere una struttura coerente

2. **Struttura del Documento**:
   - Titolo chiaro e descrittivo
   - Esempio dell'errore (❌)
   - Esempio della correzione (✅)
   - Spiegazione del perché
   - Collegamenti bidirezionali

3. **Collegamenti Bidirezionali**:
   - Collegare alla documentazione del componente
   - Collegare alla documentazione delle best practices
   - Collegare a esempi di implementazione corretta

## Best Practices per la Documentazione

1. **Organizzazione**:
   - Raggruppare errori per tipo di componente
   - Mantenere una struttura gerarchica
   - Usare markdown per la formattazione

2. **Contenuto**:
   - Includere sempre esempi di codice
   - Spiegare il perché dell'errore
   - Fornire soluzioni alternative

3. **Manutenzione**:
   - Aggiornare regolarmente la documentazione
   - Verificare i collegamenti
   - Aggiungere nuovi errori quando scoperti

## Collegamenti Bidirezionali

- [Documentazione Componenti Filament](../../../../docs/filament/components.md)
- [Best Practices UI](raccolta-conoscenza.md#best-practices-85c42c903f)
- [Errori Comuni UI](../../common-errors.md)
- [Implementazione Corretta](../../examples/correct-implementation.md)
- [Convenzioni di Naming dei Campi](raccolta-funzionalita.md#convenzioni-naming-campi-d3fb5dad2d)
- [Gestione degli Step nei Wizard](raccolta-funzionalita.md#wizard-steps-fcb12f0194)
- [Gestione delle Traduzioni](raccolta-funzionalita-parte-c.md#lang-service-provider-261879e766)
- [Componente FileUpload](raccolta-interfaccia-parte-c.md#file-upload-602b53910d)

## Processo di Documentazione

1. **Identificazione**:
   - Riconoscere l'errore come problema UI
   - Categorizzare l'errore
   - Determinare la posizione corretta della documentazione

2. **Documentazione**:
   - Creare/aggiornare il file nella cartella corretta
   - Includere esempi e spiegazioni
   - Aggiungere collegamenti bidirezionali

3. **Verifica**:
   - Controllare la struttura della documentazione
   - Verificare i collegamenti
   - Assicurarsi che sia facilmente trovabile

## Note Importanti

1. La documentazione degli errori UI deve essere sempre in `Modules/UI/docs/`
2. Mantenere collegamenti bidirezionali aggiornati
3. Seguire le convenzioni di naming del progetto
1. La documentazione degli errori UI deve essere sempre in `Modules/UI/project_docs/`
2. Mantenere collegamenti bidirezionali aggiornati
3. Seguire le convenzioni di naming del progetto
4. Aggiornare la documentazione quando vengono scoperti nuovi errori


<a id="filament-components-location-studio-0055942e9e"></a>

## filament components location studio

Fonte `filament_components_location_studio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament components location studio"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament components location studio"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Filament per Location e Studio Selection

## Overview

Questi componenti Filament sono stati creati per supportare la selezione geografica e la gestione degli studi odontoiatrici nel widget `FindDoctorAndAppointmentWidget` del modulo SaluteOra.

## Componenti Implementati

### 1. LocationSelector Component

**Percorso**: `Modules/Geo/app/Filament/Forms/Components/LocationSelector.php` (modulo Geo, non UI)

#### Descrizione
Componente Filament per la selezione gerarchica di Regione → Provincia → CAP con aggiornamenti live e integrazione con il modulo Geo.

#### Caratteristiche
- ✅ **Selezione Gerarchica**: Regione → Provincia → CAP
- ✅ **Live Updates**: I campi si aggiornano automaticamente
- ✅ **Integrazione Geo**: Utilizza i modelli del modulo Geo
- ✅ **Validazione Cascata**: I campi dipendenti si validano automaticamente
- ✅ **Personalizzazione**: Campi field names configurabili

#### Utilizzo Base

```php
use Modules\Geo\Filament\Forms\Components\LocationSelector;

// Utilizzo semplice
LocationSelector::make()
    ->required()

// Utilizzo con field names personalizzati
LocationSelector::make()
    ->regionField('region_code')
    ->provinceField('province_code')
    ->capField('postal_code')
    ->required()
```

### 2. StudioSelector Component (Semplificato)

**Percorso**: `laravel/Modules/UI/resources/views/components/ui/studio-selector.blade.php`

#### Descrizione
Componente Blade per la selezione di studi odontoiatrici tramite pulsanti radio-style che popolano un TextInput.

#### Caratteristiche
- ✅ **Pulsanti Radio-Style**: Selezione singola con visual feedback
- ✅ **Informazioni Compatte**: Nome, indirizzo, contatti essenziali
- ✅ **Empty States**: Gestione caso nessuno studio trovato
- ✅ **Integrazione Livewire**: wire:click automatico
- ✅ **Layout Responsive**: Ottimizzato mobile/desktop

#### Utilizzo Base

```blade
<x-ui::ui.studio-selector
    :studios="$studios"
    :selected-studio="$selectedStudioId"
    target-field="selected_studio"
/>
```

## Integrazione nel FindDoctorAndAppointmentWidget

### Step 1: Search Step (Aggiornato)

```php
protected function getSearchStepSchema(): array
{
    return [
        LocationSelector::make()
            ->regionField('region')
            ->provinceField('province')
            ->capField('cap')
            ->required()
            ->searchable()
    ];
}
```

### Step 2: Studio Step (Semplificato)

```php
protected function getStudioStepSchema(): array
{
    return [
        // Titolo step
        View::make('saluteora::filament.widgets.studio-step-header')
            ->viewData([
                'studiosCount' => $this->getStudiosCount(),
                'geographicArea' => $this->getGeographicAreaName(),
            ])
            ->visible(fn (): bool => $this->hasValidGeographicSelection()),

        // Pulsanti selezione studio
        View::make('saluteora::filament.widgets.studio-selector')
            ->viewData([
                'studios' => $this->getStudiosForSelectedArea(),
                'selectedStudio' => $this->data['selected_studio'] ?? null,
            ])
            ->visible(fn (): bool => $this->hasValidGeographicSelection()),

        // TextInput per mostrare studio selezionato
        TextInput::make('selected_studio_name')
            ->label(__('saluteora::widgets.find_doctor.fields.selected_studio.label'))
            ->placeholder(__('saluteora::widgets.find_doctor.fields.selected_studio.placeholder'))
            ->readonly()
            ->visible(fn (): bool => !empty($this->data['selected_studio']))
            ->suffixIcon('heroicon-o-check-circle')
            ->suffixIconColor('success'),

        // Hidden field per memorizzare ID studio
        Hidden::make('selected_studio'),
    ];
}
```

### Azione Livewire Semplificata

```php
/**
 * Azione Livewire per selezione studio (popola TextInput)
 */
public function selectStudio(int $studioId): void
{
    $studio = Studio::find($studioId);

    if (!$studio || !$studio->active) {
        $this->addError('selected_studio', 'Studio non disponibile');
        return;
    }

    // Aggiorna i dati del form
    $this->data['selected_studio'] = $studioId;
    $this->data['selected_studio_name'] = $studio->name;

    // Notifica il cambio di stato
    $this->dispatch('studio-selected', studioId: $studioId, studioName: $studio->name);
}
```

## Flusso UX Semplificato

### 1. **Step Selezione Area**
- Utente seleziona Regione → Provincia → CAP
- Live updates automatici tra i campi
- Validazione cascata

### 2. **Step Selezione Studio**
- Visualizzazione pulsanti per ogni studio nell'area
- Click su pulsante = selezione studio
- Visual feedback immediato (radio indicator + colori)
- TextInput readonly mostra studio selezionato

### 3. **Vantaggi Approccio Semplificato**
- ✅ **UX Intuitiva**: Pattern radio button familiare
- ✅ **Performance**: Meno componenti complessi
- ✅ **Manutenibilità**: Logica più semplice
- ✅ **Accessibilità**: Supporto keyboard navigation
- ✅ **Mobile Friendly**: Touch target ottimizzati

## Performance e Ottimizzazioni

### Caching Strategy
```php
// Cache risultati studio per area
protected function getStudiosForSelectedArea(): Collection
{
    $cacheKey = "studios_area_{$this->data['region']}_{$this->data['province']}_{$this->data['cap']}";

    return cache()->remember($cacheKey, 300, function () {
        return Studio::query()
            ->active()
            ->with(['addresses'])
            ->whereHas('addresses', function ($query) {
                $query->where('region_code', $this->data['region'])
                      ->where('province_code', $this->data['province'])
                      ->where('postal_code', $this->data['cap']);
            })
            ->limit(10)
            ->get();
    });
}
```

## Testing

### Test Funzionale Semplificato
```php
class FindDoctorWidgetStep2Test extends TestCase
{
    /** @test */
    public function clicking_studio_button_populates_textinput()
    {
        $studio = Studio::factory()->create(['name' => 'Studio Test']);

        $widget = Livewire::test(FindDoctorAndAppointmentWidget::class)
            ->set('data.region', '12')
            ->set('data.province', 'RM')
            ->set('data.cap', '00042')
            ->call('selectStudio', $studio->id);

        $widget->assertSet('data.selected_studio', $studio->id)
               ->assertSet('data.selected_studio_name', 'Studio Test');
    }
}
```

## Migration da Approccio Complesso

### Prima (Complesso)
- StudioCard con molte informazioni
- Azioni multiple (Prenota, Dettagli, Contatti)
- Layout complesso responsive

### Dopo (Semplificato)
- Pulsanti radio-style semplici
- Informazioni essenziali (nome, indirizzo)
- Un'azione sola: selezione studio
- TextInput readonly per conferma

## Best Practices

### 1. **Semplicità Prima di Tutto**
- Componenti focalizzati su un singolo scopo
- UX patterns familiari (radio buttons)
- Meno stato da gestire

### 2. **Performance**
- Componenti Blade leggeri
- Cache appropriato per query
- Lazy loading quando possibile

### 3. **Accessibilità**
- Supporto keyboard navigation
- ARIA labels appropriati
- Contrasti colori sufficienti
- Touch targets ottimizzati

---
**Creato**: 26 Giugno 2025
**Versione**: 2.0 - Semplificato
**Stato**: Implementation Ready
**Approccio**: Pulsanti + TextInput (semplice e diretto)


<a id="filament-components-usage-d622d21e24"></a>

## Utilizzo dei Componenti Filament

Fonte `filament_components_usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Utilizzo dei Componenti Filament"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "utilizzo dei componenti filament ui"
~~~

</details>

# Utilizzo dei Componenti Filament

## Collegamenti correlati
- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Percorsi e Asset](/laravel/Modules/UI/docs/PATHS_AND_ASSETS.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Filament , con particolare attenzione alle icone, avatar e altri elementi UI comuni.

## Struttura dei Componenti Filament

Filament fornisce un ricco set di componenti Blade che possono essere utilizzati in tutta l'applicazione. Questi componenti sono accessibili tramite il prefisso `x-filament::`.

### Componenti Principali

| Componente | Descrizione | Esempio di Utilizzo |
|------------|-------------|---------------------|
| `x-filament::avatar` | Avatar utente | `<x-filament::avatar :src="$user->profile_photo_url" :alt="$user->name" size="md" />` |
| `x-filament::icon` | Icone Heroicon | `<x-filament::icon name="heroicon-o-user" class="h-6 w-6" />` |
| `x-filament::button` | Pulsanti | `<x-filament::button>Clicca qui</x-filament::button>` |
| `x-filament::dropdown` | Menu a discesa | `<x-filament::dropdown>...</x-filament::dropdown>` |
| `x-filament::card` | Card contenitore | `<x-filament::card>Contenuto</x-filament::card>` |

## Utilizzo delle Icone

Filament utilizza le icone [Heroicons](https://heroicons.com/) che sono accessibili tramite il componente `x-filament::icon`. Le icone sono disponibili in stile outline (`heroicon-o-*`) e solid (`heroicon-s-*`).

### Esempi di Utilizzo delle Icone

```blade
<x-filament::icon
    name="heroicon-o-user"
    class="h-6 w-6 text-gray-500"
/>

<x-filament::icon
    name="heroicon-o-home"
    class="h-5 w-5 text-primary-600"
/>

<x-filament::icon
    name="heroicon-s-check"
    class="h-4 w-4 text-success-500"
/>
```

### Icone Comuni

| Nome | Descrizione |
|------|-------------|
| `heroicon-o-user` | Utente (outline) |
| `heroicon-o-user-circle` | Utente circolare (outline) |
| `heroicon-o-home` | Casa (outline) |
| `heroicon-o-cog` | Impostazioni (outline) |
| `heroicon-o-logout` | Logout (outline) |
| `heroicon-o-x-mark` | X/Chiudi (outline) |
| `heroicon-o-bars-3` | Menu hamburger (outline) |
| `heroicon-o-bell` | Notifica (outline) |
| `heroicon-o-envelope` | Email (outline) |
| `heroicon-o-globe-alt` | Globo/Lingua (outline) |

## Utilizzo degli Avatar

Filament fornisce un componente `x-filament::avatar` che può essere utilizzato per visualizzare gli avatar degli utenti.

### Esempio di Utilizzo degli Avatar

```blade
<x-filament::avatar
    :src="$user->profile_photo_url"
    :alt="$user->name"
    size="md"
    class="bg-gray-200 dark:bg-gray-700"
/>
```

### Dimensioni degli Avatar

| Dimensione | Valore |
|------------|--------|
| Extra Small | `xs` |
| Small | `sm` |
| Medium | `md` |
| Large | `lg` |
| Extra Large | `xl` |

## Utilizzo dei Pulsanti

Filament fornisce un componente `x-filament::button` che può essere utilizzato per creare pulsanti con stili coerenti.

### Esempio di Utilizzo dei Pulsanti

```blade
<x-filament::button>
    Pulsante Primario
</x-filament::button>

<x-filament::button color="secondary">
    Pulsante Secondario
</x-filament::button>

<x-filament::button color="danger" size="sm">
    Pulsante Piccolo Pericoloso
</x-filament::button>
```

### Colori dei Pulsanti

| Colore | Descrizione |
|--------|-------------|
| `primary` | Colore primario (default) |
| `secondary` | Colore secondario |
| `success` | Verde/Successo |
| `warning` | Giallo/Avviso |
| `danger` | Rosso/Pericolo |
| `gray` | Grigio/Neutro |

## Utilizzo dei Dropdown

Filament fornisce un componente `x-filament::dropdown` che può essere utilizzato per creare menu a discesa.

### Esempio di Utilizzo dei Dropdown

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::button>
            Apri Menu
        </x-filament::button>
    </x-slot>

    <x-filament::dropdown.item wire:click="action">
        Azione 1
    </x-filament::dropdown.item>

    <x-filament::dropdown.item href="#">
        Azione 2
    </x-filament::dropdown.item>
</x-filament::dropdown>
```

## Best Practices

1. **SEMPRE utilizzare i componenti Filament** quando disponibili invece di creare componenti personalizzati
2. **SEMPRE utilizzare il prefisso corretto** `x-filament::` per accedere ai componenti Filament
3. **MAI modificare direttamente i componenti Filament**, ma estenderli se necessario
4. **SEMPRE consultare la documentazione ufficiale** di Filament per le ultime funzionalità e best practices
5. **SEMPRE utilizzare le classi Tailwind** fornite da Filament per mantenere la coerenza visiva
6. **SEMPRE verificare il percorso corretto** dei componenti e degli asset

## Errori Comuni

1. **Utilizzo del prefisso errato**: Utilizzare `x-ui-icon` invece di `x-filament::icon`
2. **Percorso errato del provider**: Utilizzare `/var/www/html/saluteora/laravel/Modules/UI/Providers/UIServiceProvider.php` invece di `/var/www/html/saluteora/laravel/Modules/UI/app/Providers/UIServiceProvider.php`
3. **Creazione di componenti duplicati**: Creare componenti personalizzati che duplicano funzionalità già fornite da Filament
4. **Mancata verifica dei componenti esistenti**: Non controllare se un componente è già disponibile in Filament prima di crearne uno personalizzato

## Riferimenti

- [Documentazione Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)
- [Heroicons](https://heroicons.com/)
- [Tailwind CSS](https://tailwindcss.com/)
- [Laravel Blade](https://laravel.com/docs/10.x/blade)


<a id="filament-dropdown-avatar-components-3505ce7576"></a>

## Componenti Dropdown, Avatar e Loading Indicator di Filament

Fonte `filament_dropdown_avatar_components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Componenti Dropdown, Avatar e Loading Indicator di Filament"
type: note
status: draft
created: 2026-01-27
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "componenti dropdown, avatar e loading indicator di filament ui"
~~~

</details>

# Componenti Dropdown, Avatar e Loading Indicator di Filament

## Indice
- [Panoramica](#panoramica)
- [Componente Dropdown](#componente-dropdown)
- [Componente Avatar](#componente-avatar)
- [Componente Loading Indicator](#componente-loading-indicator)
- [Implementazione nel Dropdown Utente](#implementazione-nel-dropdown-utente)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Blade nativi di Filament per dropdown, avatar e indicatori di caricamento . Questi componenti offrono un'interfaccia utente coerente e professionale, seguendo le convenzioni di design di Filament.

## Componente Dropdown

### Struttura Base

Il componente Dropdown di Filament è composto da tre parti principali:

1. **Trigger** - L'elemento che attiva l'apertura del dropdown
2. **List** - Il contenitore degli elementi del dropdown
3. **Item** - Gli elementi individuali all'interno del dropdown

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <!-- Contenuto del trigger -->
    </x-slot>

    <!-- Elementi del dropdown -->
    <x-filament::dropdown.list>
        <x-filament::dropdown.item href="#" icon="heroicon-o-user">
            Profilo
        </x-filament::dropdown.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Posizionamento

È possibile controllare il posizionamento del dropdown rispetto al trigger:

```blade
<x-filament::dropdown placement="bottom-start">
    <!-- Contenuto -->
</x-filament::dropdown>
```

Opzioni di posizionamento:
- `top`
- `top-start`
- `top-end`
- `right`
- `right-start`
- `right-end`
- `bottom` (predefinito)
- `bottom-start`
- `bottom-end`
- `left`
- `left-start`
- `left-end`

### Larghezza

È possibile controllare la larghezza del dropdown:

```blade
<x-filament::dropdown width="xs">
    <!-- Contenuto -->
</x-filament::dropdown>
```

Opzioni di larghezza:
- `xs` - 20rem
- `sm` - 24rem
- `md` - 28rem
- `lg` - 32rem
- `xl` - 36rem
- `2xl` - 42rem
- `3xl` - 48rem
- `4xl` - 56rem
- `5xl` - 64rem
- `6xl` - 72rem
- `7xl` - 80rem
- `screen-sm` - 640px
- `screen-md` - 768px
- `screen-lg` - 1024px
- `screen-xl` - 1280px
- `screen-2xl` - 1536px

### Elementi con Icone

```blade
<x-filament::dropdown.item icon="heroicon-o-user">
    Profilo
</x-filament::dropdown.item>
```

### Elementi con Badge

```blade
<x-filament::dropdown.item>
    Notifiche

    <x-slot name="badge">
        3
    </x-slot>
</x-filament::dropdown.item>
```

### Elementi con Colore

```blade
<x-filament::dropdown.item icon="heroicon-o-trash" color="danger">
    Elimina
</x-filament::dropdown.item>
```

## Componente Avatar

### Utilizzo Base

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
/>
```

### Dimensioni

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
    size="md"
/>
```

Opzioni di dimensione:
- `xs` - 1.5rem (24px)
- `sm` - 2rem (32px)
- `md` (predefinito) - 2.5rem (40px)
- `lg` - 3rem (48px)
- `xl` - 4rem (64px)

### Arrotondamento

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
    circular
/>
```

### Avatar Generati Automaticamente

Se non viene fornito un URL dell'immagine, Filament genererà automaticamente un avatar basato sulle iniziali dell'utente:

```blade
<x-filament::avatar
    alt="John Doe"
/>
```

## Componente Loading Indicator

### Utilizzo Base

```blade
<x-filament::loading-indicator class="h-5 w-5" />
```

### Dimensioni

```blade
<x-filament::loading-indicator class="h-10 w-10" />
```

### Colori

```blade
<x-filament::loading-indicator class="h-5 w-5 text-primary-500" />
```

## Implementazione nel Dropdown Utente

Ecco un esempio completo di implementazione del dropdown utente utilizzando i componenti nativi di Filament:

```blade
<x-filament::dropdown placement="bottom-end" width="xs">
    <x-slot name="trigger">
        <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 focus:outline-none transition duration-150 ease-in-out">
            <x-filament::avatar
                :src="$user?->profile_photo_url"
                :alt="$user?->name"
                size="md"
                class="ring-2 ring-white ring-opacity-50 shadow-sm"
            />

            <div class="ml-1">
                <x-filament::icon
                    name="heroicon-o-chevron-down"
                    class="h-4 w-4"
                />
            </div>
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <div class="px-4 py-2 text-xs text-gray-400">
            {{ __('Manage Account') }}
        </div>

        <x-filament::dropdown.item href="{{ route('profile.show') }}" icon="heroicon-o-user">
            {{ __('Profile') }}
        </x-filament::dropdown.item>

        <x-filament::dropdown.item href="{{ route('profile.show') }}" icon="heroicon-o-cog-6-tooth">
            {{ __('Settings') }}
        </x-filament::dropdown.item>

        <x-filament::dropdown.separator />

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-filament::dropdown.item
                href="{{ route('logout') }}"
                icon="heroicon-o-arrow-right-on-rectangle"
                tag="button"
                type="submit"
            >
                {{ __('Log Out') }}
            </x-filament::dropdown.item>
        </form>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

## Best Practices

1. **Utilizzare sempre i componenti nativi di Filament** per mantenere la coerenza visiva
2. **Evitare di personalizzare eccessivamente i componenti** per mantenere l'esperienza utente coerente
3. **Utilizzare le proprietà fornite dai componenti** invece di aggiungere classi CSS personalizzate
4. **Seguire le convenzioni di Filament** per i nomi delle icone e i colori
5. **Utilizzare i componenti in modo semantico** (ad esempio, utilizzare il colore `danger` per le azioni distruttive)

## Risorse Utili

- [Documentazione Dropdown di Filament](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Avatar di Filament](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Loading Indicator di Filament](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)
- [Documentazione Icone di Filament](https://filamentphp.com/docs/3.x/support/icons)


<a id="filament-dropdown-avatar-usage-327958c831"></a>

## Utilizzo dei Componenti Filament Dropdown e Avatar

Fonte `filament_dropdown_avatar_usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Utilizzo dei Componenti Filament Dropdown e Avatar"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "utilizzo dei componenti filament dropdown e avatar ui"
~~~

</details>

# Utilizzo dei Componenti Filament Dropdown e Avatar

## Collegamenti correlati
- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Utilizzo Componenti Filament](/laravel/Modules/UI/docs/FILAMENT_COMPONENTS_USAGE.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione e l'utilizzo dei componenti dropdown e avatar di Filament , con particolare attenzione alla gestione degli utenti e alle azioni correlate.

## Componente Avatar

Il componente `x-filament::avatar` è utilizzato per visualizzare l'immagine del profilo dell'utente. Questo componente accetta diverse proprietà per personalizzare l'aspetto dell'avatar.

### Esempio di Utilizzo dell'Avatar

```blade
<x-filament::avatar
    :src="$user?->profile_photo_url"
    :alt="$user?->name"
    size="md"
    class="ring-2 ring-white ring-opacity-50 shadow-sm"
/>
```

### Proprietà dell'Avatar

| Proprietà | Descrizione | Valori possibili |
|-----------|-------------|------------------|
| `src` | URL dell'immagine | Stringa URL |
| `alt` | Testo alternativo | Stringa |
| `size` | Dimensione dell'avatar | `xs`, `sm`, `md`, `lg`, `xl` |
| `class` | Classi CSS aggiuntive | Stringa di classi CSS |

## Dropdown Utente con Alpine.js

, il dropdown utente è implementato utilizzando Alpine.js per la gestione degli stati e delle transizioni. Questo approccio è preferito rispetto all'utilizzo diretto di `x-filament::dropdown` quando si necessita di maggiore controllo sull'interattività e sull'aspetto del dropdown.

### Gestione degli Utenti Autenticati e Non Autenticati

Il componente user-dropdown gestisce sia gli utenti autenticati che quelli non autenticati:

- Per gli utenti autenticati, mostra un dropdown con avatar e opzioni come profilo, impostazioni e logout
- Per gli utenti non autenticati, mostra i link di login e registrazione

Questo comportamento è implementato utilizzando la condizione `@if(auth()->check())` che verifica se l'utente è autenticato.

### Esempio di Implementazione del Dropdown Utente

```blade
@props([
    'user' => null,
])
{{ ... }}
@props([
    'user' => null,
])

@php
    $user = $user ?? auth()->user();
    $locale = LaravelLocalization::getCurrentLocale();
    $isLoggedIn = auth()->check();
@endphp

@if($isLoggedIn)
    {{-- Dropdown per utente loggato --}}
    <div class="relative" x-data="{ open: false }" @click.away="open = false">
        <button
            @click="open = ! open"
            class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 focus:outline-none transition duration-150 ease-in-out"
        >
            <div>
                <x-filament::avatar
                    :src="$user?->profile_photo_url"
                    :alt="$user?->name"
                    size="md"
{{ ... }}
                    name="heroicon-o-chevron-down"
                    class="h-4 w-4"
                />
            </div>
        </button>

        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="transform opacity-100 scale-100"
            x-transition:leave-end="transform opacity-0 scale-95"
            class="absolute z-50 mt-2 w-48 rounded-md shadow-lg origin-top-right right-0"
            style="display: none;"
        >
            <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white dark:bg-gray-800">
                <!-- Account Management -->
                <div class="block px-4 py-2 text-xs text-gray-400">
                    {{ __('auth.user_dropdown.manage_account') }}
                </div>

                <a href="/{{ $locale }}/profile" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-700 transition duration-150 ease-in-out">
                    <div class="flex items-center">
                        <x-filament::icon
                            name="heroicon-o-user"
                            class="mr-3 h-5 w-5 text-gray-400 dark:text-gray-500"
                        />
                        <span>{{ __('auth.user_dropdown.profile') }}</span>
                    </div>
                </a>

                <a href="/{{ $locale }}/settings" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-700 transition duration-150 ease-in-out">
                    <div class="flex items-center">
                        <x-filament::icon
                            name="heroicon-o-cog-6-tooth"
                            class="mr-3 h-5 w-5 text-gray-400 dark:text-gray-500"
                        />
                        <span>{{ __('auth.user_dropdown.settings') }}</span>
                    </div>
                </a>

                <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

                <!-- Authentication -->
                <form method="POST" action="/{{ $locale }}/auth/logout">
                    @csrf
                    <button type="submit" class="w-full text-left block px-4 py-2 text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-700 transition duration-150 ease-in-out">
                        <div class="flex items-center">
                            <x-filament::icon
                                name="heroicon-o-arrow-right-on-rectangle"
                                class="mr-3 h-5 w-5 text-red-500 dark:text-red-400"
                            />
                            <span>{{ __('auth.user_dropdown.logout') }}</span>
                        </div>
                    </button>
                </form>
            </div>
        </div>
    </div>
@else
    {{-- Link di login/register per utente non loggato --}}
    <div class="flex items-center space-x-4">
        <a href="/{{ $locale }}/auth/login" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 transition duration-150 ease-in-out">
            {{ __('auth.login.title') }}
        </a>
        <a href="/{{ $locale }}/auth/register" class="text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-500 dark:hover:text-primary-400 transition duration-150 ease-in-out">
            {{ __('auth.register.title') }}
        </a>
    </div>
@endif
```

## Pagine Volt e Folio

Quando si utilizzano Volt e Folio insieme, è importante seguire alcune regole specifiche per evitare errori.

### Struttura Corretta di una Pagina Volt in Folio

```blade
@php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

middleware(['auth']);
name('page-name');
@endphp

@volt
<?php
use Illuminate\Support\Facades\Auth;

$this->layout('layouts.main', [
    'title' => __('page.title')
]);

$this->mount(function () {
    // Logica di inizializzazione
});

// Altre funzioni Volt
?>

<!-- Contenuto HTML della pagina -->
<div class="container">
    <!-- Contenuto della pagina -->
</div>
@endvolt
```

### Regole Importanti per Volt e Folio

1. **Direttiva @volt obbligatoria**: Quando si utilizzano componenti Volt anonimi in pagine Folio, la direttiva `@volt` è obbligatoria
2. **Layout tramite $this->layout()**: Utilizzare `$this->layout()` invece di wrappare il contenuto in un componente layout
3. **Mount tramite $this->mount()**: Utilizzare `$this->mount()` per la logica di inizializzazione
4. **Separazione delle direttive PHP**: Utilizzare `@php` per le direttive Folio e `<?php` all'interno di `@volt` per la logica Volt

## Gestione delle Traduzioni

Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di SaluteOra per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.

### Struttura delle Traduzioni

```php
// /laravel/Modules/Lang/lang/it/auth.php

// Traduzioni per il dropdown utente
'user_dropdown' => [
    'manage_account' => 'Gestisci Account',
    'profile' => 'Profilo',
    'settings' => 'Impostazioni',
    'logout' => 'Disconnetti',
],

// Traduzioni per login/register utilizzate anche nel dropdown
'login' => [
    'title' => 'Accedi al tuo account',
    // ...
    'link' => 'Accedi',  // Utilizzato nel dropdown utente
],

'register' => [
    'title' => 'Crea un nuovo account',
    // ...
    'link' => 'Registrati',  // Utilizzato nel dropdown utente
],
```

### Utilizzo delle Traduzioni nel Componente

```blade
<!-- Per utenti autenticati -->
<span>{{ __('auth.user_dropdown.profile') }}</span>

<!-- Per utenti non autenticati -->
<a href="/{{ $locale }}/auth/login">
    {{ __('auth.login.link') }}
</a>
```

### Convenzioni di Naming

Seguire queste convenzioni per le chiavi di traduzione:

1. Utilizzare il namespace appropriato (`auth.user_dropdown` per il dropdown utente)
2. Utilizzare nomi descrittivi e coerenti per le chiavi
3. Utilizzare snake_case per le chiavi di traduzione
4. Mantenere la coerenza tra le diverse lingue

## Best Practices

1. **Utilizzare sempre la localizzazione per i testi**: Utilizzare `{{ __('auth.user_dropdown.profile') }}` invece di `{{ __('Profile') }}`
2. **Gestire sia gli utenti loggati che non loggati**: Utilizzare `@if(auth()->check())` per mostrare contenuti diversi in base allo stato di autenticazione
3. **Utilizzare Alpine.js per l'interattività**: Utilizzare `x-data`, `x-show`, `@click` e altre direttive Alpine per gestire l'interattività del dropdown
4. **Includere la localizzazione negli URL**: Utilizzare `LaravelLocalization::getCurrentLocale()` per includere la lingua corrente negli URL
5. **Utilizzare gli attributi nullable**: Utilizzare `$user?->profile_photo_url` invece di `$user->profile_photo_url` per evitare errori se l'utente è null
6. **Evitare componenti non disponibili**: Non utilizzare componenti che non sono disponibili in Filament come `x-filament::dropdown.list.separator` o `filament::layouts.card`
7. **Utilizzare percorsi assoluti con localizzazione**: Utilizzare `/{{ $locale }}/profile` invece di route named come `{{ route('profile.show') }}` a meno che non siano esplicitamente definite

## Errori Comuni da Evitare

1. **Utilizzo di componenti non esistenti**: `x-filament::dropdown.list.separator` non esiste, utilizzare `<div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>` invece
2. **Riferimento a route non definite**: Utilizzare percorsi assoluti con la lingua corrente, ad esempio `/{{ $locale }}/profile` invece di `{{ route('profile.show') }}`
3. **Utilizzo di componenti layout non disponibili**: `filament::layouts.card` non esiste, utilizzare componenti disponibili o creare un componente personalizzato
4. **Mancata gestione degli utenti non autenticati**: Non mostrare il dropdown utente se l'utente non è autenticato
5. **Mancata inclusione della localizzazione negli URL**: Includere sempre la lingua corrente negli URL per supportare il multilinguismo
6. **Mancanza della direttiva @volt**: Quando si utilizzano componenti Volt anonimi in pagine Folio, la direttiva `@volt` è obbligatoria
7. **Utilizzo di layout nidificati**: Non utilizzare `<x-layouts.main>` all'interno di una pagina Volt, utilizzare invece `$this->layout('layouts.main')`

## Riferimenti

- [Documentazione Filament - Avatar](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Filament - Dropdown](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Filament - Loading Indicator](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)
- [Heroicons](https://heroicons.com/)
- [Tailwind CSS](https://tailwindcss.com/)


<a id="filament-error-fileupload-buttonlabel-8ee2a17d4f"></a>

## filament error fileupload buttonlabel

Fonte `filament_error_fileupload_buttonlabel.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament error fileupload buttonlabel"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament error fileupload buttonlabel"
issues: []
discussions: []
status: draft
~~~

</details>

# Errore: Metodo `buttonLabel()` su FileUpload di Filament

## Descrizione
Il metodo `buttonLabel()` **NON esiste** sul componente `Filament\Forms\Components\FileUpload`. L'uso di questo metodo genera un errore fatale.

## Componenti coinvolti
- `FileUpload` **(non supporta)**
- Consultare la documentazione ufficiale Filament per i metodi supportati.

## Soluzione
- **Non usare mai** `->buttonLabel()` su FileUpload.
- Per personalizzare il testo del bottone, usare le opzioni di traduzione dedicate nei file di lingua oppure override via slot Blade se disponibile.

## Best Practice
- Consultare sempre la [documentazione ufficiale Filament](https://filamentphp.com/docs/3.x/forms/fields/file-upload) prima di usare metodi non standard.
- Seguire la tabella di compatibilità dei metodi nei componenti Filament (vedi doc modulo Patient e Xot).

## Collegamenti
- [Errore e best practice modulo Patient](../../Patient/docs/filament-error-fileupload-buttonlabel.md)
- Consultare sempre la [documentazione ufficiale Filament](https://filamentphp.com/project_docs/3.x/forms/fields/file-upload) prima di usare metodi non standard.
- Seguire la tabella di compatibilità dei metodi nei componenti Filament (vedi doc modulo Patient e Xot).

## Collegamenti
- [Errore e best practice modulo Patient](../../Patient/project_docs/filament-error-fileupload-buttonlabel.md)
- [Tabella metodi supportati](filament-component-methods.md)

---
> **NOTA IMPORTANTE**: Questo documento è la fonte principale per la gestione degli errori legati a FileUpload. Ogni modulo che implementa FileUpload DEVE collegarsi a questa doc e rispettare la regola.

## Regola vincolante
Questa doc va sempre consultata e linkata in ogni review e sviluppo che coinvolga FileUpload. Ogni modulo coinvolto deve avere un collegamento bidirezionale a questa doc.

## Collegamenti tra versioni di filament-error-fileupload-buttonlabel.md
* [filament-error-fileupload-buttonlabel.md](../../Patient/docs/filament-error-fileupload-buttonlabel.md)


<a id="filament-error-fileupload-icon-ee53a30fc1"></a>

## filament error fileupload icon

Fonte `filament_error_fileupload_icon.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament error fileupload icon"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament error fileupload icon"
issues: []
discussions: []
module: theme
topic: filament_error_fileupload_icon
canonical: ../../../Themes/docs/shared-components/filament-error-fileupload-icon_1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/filament-error-fileupload-icon_1.md


<a id="filament-error-fileupload-prefixicon-b7fafe651d"></a>

## filament error fileupload prefixicon

Fonte `filament_error_fileupload_prefixicon.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament error fileupload prefixicon"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament error fileupload prefixicon"
issues: []
discussions: []
module: theme
topic: filament_error_fileupload_prefixicon
canonical: ../../../Themes/docs/shared-components/filament-error-fileupload-prefixicon_1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/filament-error-fileupload-prefixicon_1.md


<a id="filament-fileupload-af549035e6"></a>

## filament fileupload

Fonte `filament_fileupload.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament fileupload"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament fileupload"
issues: []
discussions: []
status: draft
~~~

</details>

# FileUpload Component in Filament

## Metodi Disponibili

### Configurazione Base
```php
FileUpload::make('document')
    // Non usare ->label() - Le label sono gestite dal LangServiceProvider
    ->disk('public')
    ->directory('documents')
    ->acceptedFileTypes(['application/pdf'])
    ->maxSize(10240)
```

### UI/UX
```php
FileUpload::make('document')
    ->downloadable()
    ->previewable()
    ->imagePreviewHeight('250')
    ->panelLayout('integrated')
    ->panelAspectRatio('16:9')
    ->loadingIndicatorPosition('right')
    ->removeUploadedFileButtonPosition('right')
    ->uploadProgressIndicatorPosition('right')
```

## ⚠️ Errori Comuni

### 1. Uso di prefixIcon
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->prefixIcon('heroicon-o-document') // Questo metodo non esiste!
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonIcon('heroicon-o-document') // Usa buttonIcon per l'icona del pulsante
```

### 2. Uso di label()
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->label('Documento') // Non usare label() direttamente
```

✅ **FARE**:
```php
// Usa il file di traduzione invece
// lang/it/resource.php
return [
    'fields' => [
        'document' => [
            'label' => 'Documento',
            'placeholder' => 'Carica un documento',
            'help' => 'Formato PDF, max 10MB',
        ],
    ],
];
```

## Best Practices

1. **Sicurezza**
   - Limita sempre i tipi di file accettati
   - Imposta una dimensione massima appropriata
   - Usa directory specifiche per tipo di file
   - Implementa validazione server-side

2. **Performance**
   - Ottimizza le dimensioni dei file
   - Usa disk appropriati per lo storage
   - Implementa gestione errori
   - Fornisci feedback di progresso

3. **UX**
   - Usa icone appropriate
   - Fornisci preview quando possibile
   - Mostra messaggi di errore chiari
   - Implementa drag & drop

4. **Manutenibilità**
   - Usa costanti per configurazioni comuni
   - Centralizza la logica di upload
   - Documenta requisiti specifici
   - Segui le convenzioni di naming

## Collegamenti
- [Translation System](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-f.md#translation-system-6bb113d2e4)
- [Form Components](../../Patient/docs/filament-form-components.md)
- [Best Practices](../../../../Xot/docs/wiki/reference/raccolta-interfaccia.md#filament-best-practices-390db8a19d)

## Vedi Anche
- [Filament File Upload](https://filamentphp.com/docs/forms/fields/file-upload)
- [Laravel File Storage](https://laravel.com/docs/filesystem)
- [Translation System](../../Lang/project_docs/translation-system.md)
- [Form Components](../../Patient/project_docs/filament-form-components.md)
- [Best Practices](../../Xot/project_docs/filament-best-practices.md)

## Vedi Anche
- [Filament File Upload](https://filamentphp.com/project_docs/forms/fields/file-upload)
- [Laravel File Storage](https://laravel.com/project_docs/filesystem)


<a id="filament-fileupload-components-fa714b0de7"></a>

## filament fileupload components

Fonte `filament_fileupload_components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament fileupload components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament fileupload components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti FileUpload in Filament

## Errore Comune: prefixIcon
Il metodo `prefixIcon()` non esiste nel componente FileUpload di Filament. Questo è un errore comune quando si confondono i componenti TextInput (che hanno il metodo prefixIcon) con i componenti FileUpload.

### ❌ Errato
```php
Forms\Components\FileUpload::make('certifications')
    ->prefixIcon('heroicon-o-document-text') // Questo metodo non esiste!
    ->label('Certificazioni');
```

### ✅ Corretto
```php
Forms\Components\FileUpload::make('certifications')
    ->label('Certificazioni')
    ->icon('heroicon-o-document-text') // Usare icon() invece di prefixIcon()
    ->buttonLabel('Carica certificazioni')
    ->disk('public')
    ->directory('certifications')
    ->acceptedFileTypes(['application/pdf'])
    ->maxSize(10240);
```

## Metodi Disponibili per FileUpload

### Metodi Base
- `make(string $name)`: Crea una nuova istanza del componente
- `label(string $label)`: Imposta la label del componente
- `icon(string $icon)`: Imposta l'icona del pulsante di upload
- `buttonLabel(string $label)`: Imposta il testo del pulsante di upload
- `disk(string $disk)`: Imposta il disco di storage
- `directory(string $directory)`: Imposta la directory di destinazione
- `acceptedFileTypes(array $types)`: Imposta i tipi di file accettati
- `maxSize(int $size)`: Imposta la dimensione massima del file in KB

### Best Practices

1. **UI/UX**
   - Usare icone appropriate per il tipo di file
   - Fornire feedback visivo durante l'upload
   - Mostrare preview dei file quando possibile
   - Implementare validazione client-side

2. **Sicurezza**
   - Limitare i tipi di file accettati
   - Impostare una dimensione massima ragionevole
   - Validare i file lato server
   - Usare nomi file sicuri

3. **Performance**
   - Ottimizzare la dimensione dei file
   - Implementare upload asincroni
   - Gestire correttamente gli errori
   - Fornire feedback di progresso

## Collegamenti
- [README](../../Patient/docs/README.md)
- [Filament Resources](../../Patient/docs/filament-resources.md)
- [Form Components](../../Patient/docs/filament-form-components.md)

## Vedi Anche
- [Filament FileUpload Documentation](https://filamentphp.com/docs/forms/fields#file-upload)
- [Best Practices](../../../../Xot/docs/wiki/reference/raccolta-interfaccia.md#filament-best-practices-390db8a19d)
- [README](../../Patient/project_docs/README.md)
- [Filament Resources](../../Patient/project_docs/filament-resources.md)
- [Form Components](../../Patient/project_docs/filament-form-components.md)

## Vedi Anche
- [Filament FileUpload Documentation](https://filamentphp.com/project_docs/forms/fields#file-upload)
- [Best Practices](../../Xot/project_docs/filament-best-practices.md)


<a id="filament-pages-refactoring-d92f9c192d"></a>

## Filament Pages Refactoring - UI Module

Fonte `filament_pages_refactoring.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Filament Pages Refactoring - UI Module"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "filament pages refactoring - ui module ui"
~~~

</details>

# Filament Pages Refactoring - UI Module

## S3Test.php Refactoring

### Problema Identificato

Il file `S3Test.php` non rispettava le best practice Filament di Laraxot:

1. **Estendeva direttamente** `Filament\Pages\Page` ❌
2. **Implementava `HasForms`** ❌ (già presente in XotBasePage)
3. **Usava `InteractsWithForms` trait** ❌ (già presente in XotBasePage)

### Soluzione Implementata

Refactoring per estendere `Modules\Xot\Filament\Pages\XotBasePage`:

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Clusters\Test\Pages;

use Modules\Xot\Filament\Pages\XotBasePage;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Modules\Notify\Datas\EmailData;
use Modules\Notify\Emails\EmailDataEmail;
use Modules\UI\Filament\Clusters\Test;

/**
 * @property ComponentContainer $emailForm
 */
class S3Test extends XotBasePage
{
    public ?array $emailData = [];

    protected static ?string $navigationIcon = 'heroicon-o-paper-airplane';

    protected static string $view = 'notify::filament.pages.send-email';

    protected static ?string $cluster = Test::class;

    public function mount(): void
    {
        $this->fillForms();
    }

    public function emailForm(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('to')
                            ->email()
                            ->required(),
                        Forms\Components\TextInput::make('subject')
                            ->required(),
                        Forms\Components\RichEditor::make('body_html')
                            ->required(),
                    ]),
            ])
            ->model($this->getUser())
            ->statePath('emailData');
    }

    public function sendEmail(): void
    {
        $data = $this->emailForm->getState();
        $email_data = EmailData::from($data);

        Mail::to($data['to'])
            ->send(new EmailDataEmail($email_data));

        Notification::make()
            ->success()
            ->title(__('check your email client'))
            ->send();
    }

    protected function getForms(): array
    {
        return [
            'emailForm',
        ];
    }

    protected function getEmailFormActions(): array
    {
        return [
            Action::make('emailFormActions')
                ->submit('emailFormActions'),
        ];
    }

    protected function fillForms(): void
    {
        $this->emailForm->fill();
    }
}
```

## Cambiamenti Principali

### ✅ Rimosso
- `implements HasForms` (già implementato in XotBasePage)
- `use InteractsWithForms` (già presente in XotBasePage)
- `extends Page` (sostituito con XotBasePage)

### ✅ Mantenuto
- Tutta la logica specifica della pagina
- Metodi `emailForm()`, `sendEmail()`, `getForms()`, `getEmailFormActions()`
- Proprietà e configurazioni specifiche

### ✅ Migliorato
- **DRY**: Non duplica trait già presenti
- **KISS**: Implementazione più semplice
- **Coerenza**: Segue il pattern Laraxot

## Motivazione

1. **DRY (Don't Repeat Yourself)**: Evita duplicazione di `HasForms` e `InteractsWithForms`
2. **KISS (Keep It Simple, Stupid)**: Semplifica l'implementazione
3. **Coerenza**: Uniformità con altre pagine del progetto
4. **Manutenibilità**: Funzionalità comuni centralizzate in XotBasePage

## Verifica Post-Refactoring

- [x] La pagina funziona correttamente
- [x] Non ci sono errori di compilazione
- [x] I form funzionano come prima
- [x] Le traduzioni sono gestite correttamente
- [x] La documentazione è aggiornata

## Collegamenti

- [Filament Best Practices](../../../../Xot/docs/wiki/reference/raccolta-interfaccia.md#filament-best-practices-47b80cb004)
- [XotBasePage Implementation](../../Xot/docs/xotbasepage_implementation.md)
- [DRY + KISS Principles](../../Xot/docs/dry_kiss_principles.md)

*Ultimo aggiornamento: giugno 2025*


<a id="filament-resources-structure-55de60c8a2"></a>

## filament resources structure

Fonte `filament_resources_structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament resources structure"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament resources structure"
issues: []
discussions: []
module: theme
topic: filament_resources_structure
canonical: ../../../Themes/docs/shared-components/filament-resources-structure_1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/filament-resources-structure_1.md


<a id="filament-vscode-5e0b7ccc07"></a>

## filament vscode

Fonte `filament_vscode.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament vscode"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament vscode"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament VSCode Extension

## Panoramica

L'estensione VSCode per Filament fornisce un set completo di strumenti per sviluppare applicazioni Filament in modo più efficiente.

## Caratteristiche

### 1. Snippets

#### Form Components
- `fil-text` → TextInput
- `fil-select` → Select
- `fil-textarea` → Textarea
- `fil-checkbox` → Checkbox
- `fil-toggle` → Toggle
- `fil-date` → DatePicker
- `fil-time` → TimePicker
- `fil-file` → FileUpload
- `fil-rich` → RichEditor

#### Table Components
- `fil-table` → Table Builder
- `fil-col` → Table Column
- `fil-action` → Table Action
- `fil-bulk` → Bulk Action

#### Layout Components
- `fil-card` → Card
- `fil-grid` → Grid
- `fil-section` → Section
- `fil-tabs` → Tabs
- `fil-wizard` → Wizard

### 2. Autocompletamento

- Nomi dei componenti Filament
- Proprietà dei componenti
- Metodi disponibili
- Eventi
- Slot

### 3. Hover Information

Mostra documentazione al passaggio del mouse su:
- Componenti
- Metodi
- Proprietà

### 4. Diagnostica

- Validazione della sintassi
- Controllo dei tipi
- Verifica delle dipendenze

## Installazione

1. Aprire VSCode
2. Premere `Ctrl+P`
3. Incollare `ext install doonfrs.filament-snippets`
4. Premere `Enter`

## Configurazione

```json
{
    "filament.snippets.enable": true,
    "filament.hover.enable": true,
    "filament.diagnostics.enable": true,
    "filament.completion.enable": true
}
```

## Esempi di Utilizzo

### Form Builder

```php
// Digitare 'fil-form' e premere Tab
public static function form(\Filament\Schemas\Schema $form): \Filament\Schemas\Schema
{
    return $form->schema([
        // Digitare 'fil-text' e premere Tab
        TextInput::make('title')
            ->required()
            ->maxLength(255),

        // Digitare 'fil-select' e premere Tab
        Select::make('status')
            ->options([
                'draft' => 'Draft',
                'published' => 'Published',
            ])
            ->required(),

        // Digitare 'fil-rich' e premere Tab
        RichEditor::make('content')
            ->required()
            ->columnSpanFull(),
    ]);
}
```

### Table Builder

```php
// Digitare 'fil-table' e premere Tab
public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Digitare 'fil-col' e premere Tab
            TextColumn::make('title')
                ->searchable()
                ->sortable(),

            // Digitare 'fil-col' e premere Tab
            IconColumn::make('status')
                ->boolean(),
        ])
        ->filters([
            // Digitare 'fil-filter' e premere Tab
            SelectFilter::make('status')
                ->options([
                    'draft' => 'Draft',
                    'published' => 'Published',
                ]),
        ])
        ->actions([
            // Digitare 'fil-action' e premere Tab
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            // Digitare 'fil-bulk' e premere Tab
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
}
```

### Layout Components

```php
// Digitare 'fil-wizard' e premere Tab
Forms\Components\Wizard::make([
    Forms\Components\Wizard\Step::make('Personal Information')
        ->schema([
            // Digitare 'fil-grid' e premere Tab
            Forms\Components\Grid::make(2)
                ->schema([
                    // Digitare 'fil-text' e premere Tab
                    Forms\Components\TextInput::make('first_name')
                        ->required(),

                    Forms\Components\TextInput::make('last_name')
                        ->required(),
                ]),
        ]),
]);
```

## Best Practices

1. **Organizzazione del Codice**
   - Usare gli snippet per mantenere una struttura consistente
   - Raggruppare componenti correlati in sezioni
   - Utilizzare i commenti per documentare la logica complessa

2. **Autocompletamento**
   - Sfruttare l'autocompletamento per esplorare le API disponibili
   - Verificare i tipi di dati supportati
   - Controllare i metodi disponibili

3. **Diagnostica**
   - Prestare attenzione agli avvisi dell'estensione
   - Correggere gli errori segnalati
   - Seguire le best practices suggerite

## Scorciatoie da Tastiera

| Comando | Descrizione |
|---------|-------------|
| `Ctrl+Space` | Attiva l'autocompletamento |
| `Ctrl+Shift+Space` | Mostra la firma del metodo |
| `F12` | Vai alla definizione |
| `Alt+F12` | Mostra la definizione |
| `Shift+F12` | Mostra tutti i riferimenti |

## Troubleshooting

1. **Gli snippet non funzionano**
   - Verificare che l'estensione sia installata
   - Controllare che il file sia riconosciuto come PHP
   - Riavviare VSCode

2. **Autocompletamento non funziona**
   - Verificare che il progetto abbia le dipendenze Filament
   - Controllare che il file `composer.json` sia valido
   - Rigenerare l'autoload di Composer

3. **Errori di diagnostica errati**
   - Pulire la cache di VSCode
   - Aggiornare l'estensione
   - Verificare la versione di PHP

## Vedi Anche

- [Filament Documentation](https://filamentphp.com)
- [VSCode PHP Extension](https://marketplace.visualstudio.com/items?itemName=bmewburn.vscode-intelephense-client)
- [Laravel Extension Pack](https://marketplace.visualstudio.com/items?itemName=onecentlin.laravel-extension-pack)


<a id="flags-components-4e5c60b267"></a>

## flags components

Fonte `flags-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "flags components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "flags components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti SVG Bandiere nel Modulo UI

## Collegamenti correlati
- [Documentazione centrale](/docs/readme.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Documentazione UI](/laravel/modules/ui/docs/readme.md)
- [Documentazione sezioni](/docs/sections.md)
- [Header: Lingua e Utente](/laravel/themes/one/docs/sections/header_language_user_dropdown.md)
- [Implementazione CMS](/laravel/modules/cms/docs/sections/header_language_user_dropdown.md)

## Panoramica

Il modulo UI di Quaeris include una vasta collezione di SVG di bandiere nazionali che possono essere utilizzati come componenti Blade. Questi componenti sono autoregistrati e possono essere facilmente integrati in qualsiasi parte dell'applicazione, incluso il selettore di lingue nell'header.

## Struttura dei Componenti Bandiera

I file SVG delle bandiere sono archiviati in:
```
/var/www/html/Quaeris/laravel/Modules/UI/resources/svg/flags/
```

Ogni bandiera è rappresentata da un file SVG con il codice ISO del paese come nome file (ad esempio, `it.svg` per l'Italia, `gb.svg` per il Regno Unito).

## Registrazione Automatica

I componenti SVG sono autoregistrati tramite il metodo `registerBladeIcons()` nel `XotBaseServiceProvider`. Questo metodo configura i set di icone Blade con il prefisso del modulo, consentendo di utilizzare i componenti SVG delle bandiere in qualsiasi vista Blade.

```php
public function registerBladeIcons(): void
{
    // ...
    $svgPath = module_path($this->name, $relativePath.'/../svg');
    // ...
    Config::set('blade-icons.sets.'.$this->nameLower.'.path', $svgPath);
    Config::set('blade-icons.sets.'.$this->nameLower.'.prefix', $this->nameLower);
}
```

## Utilizzo dei Componenti Bandiera

### Sintassi Base

I componenti SVG delle bandiere possono essere utilizzati con la seguente sintassi:

```blade
<x-ui-flags.it class="h-5 w-5" />
<x-ui-flags.gb class="h-5 w-5" />
<x-ui-flags.fr class="h-5 w-5" />
```

Dove:
- `ui` è il prefisso del modulo (in minuscolo)
- `flags` è la sottodirectory all'interno della cartella `svg`
- `it`, `gb`, `fr` sono i codici ISO dei paesi

### Attributi Supportati

I componenti SVG supportano tutti gli attributi HTML standard, inclusi:

- `class`: Per applicare classi CSS
- `style`: Per applicare stili inline
- `width` e `height`: Per dimensionare l'SVG
- `title`: Per aggiungere un titolo accessibile
- `aria-*`: Per migliorare l'accessibilità

### Esempio con Attributi

```blade
<x-ui-flags.it
    class="h-6 w-6 rounded-full shadow-sm"
    title="Italiano"
    aria-label="Seleziona lingua italiana"
/>
```

## Utilizzo dei Componenti Bandiera con Filament

### Sintassi Corretta
Le bandiere devono essere utilizzate come icone Filament:

```blade
{{-- Per icone semplici --}}
<x-filament::icon
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5 text-gray-500 dark:text-gray-400"
    :label="$flagCode"
    aria-hidden="true"
/>

{{-- Per pulsanti con icone --}}
<x-filament::icon-button
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5"
    :label="$flagCode"
    aria-hidden="true"
/>
```

### Vantaggi dell'Uso dei Componenti Filament
1. **Coerenza**: Mantiene lo stile del design system
2. **Tema Scuro**: Gestione automatica del tema scuro
3. **Accessibilità**: Componenti già ottimizzati per l'accessibilità
4. **Manutenibilità**: Codice più pulito e standardizzato

### Implementazione nel Selettore di Lingue
```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::icon-button
            :icon="'ui-flags.' . $flagCode"
            class="h-5 w-5"
            :label="$flagCode"
            aria-hidden="true"
        />
    </x-slot>

    <x-filament::dropdown.list>
        @foreach($languages as $code => $language)
            <x-filament::dropdown.list.item>
                <x-filament::icon
                    :icon="'ui-flags.' . $code"
                    class="h-5 w-5 text-gray-500 dark:text-gray-400"
                    :label="$code"
                />
                <span>{{ $language['name'] }}</span>
            </x-filament::dropdown.list.item>
        @endforeach
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

## Vantaggi dell'Utilizzo dei Componenti SVG

1. **Qualità Visiva**: Gli SVG sono vettoriali e mantengono la qualità a qualsiasi dimensione
2. **Personalizzazione**: Facile da personalizzare con classi CSS
3. **Prestazioni**: Gli SVG sono leggeri e non richiedono richieste HTTP aggiuntive
4. **Accessibilità**: Possibilità di aggiungere attributi di accessibilità
5. **Coerenza**: Utilizzo di componenti nativi di Quaeris

## Bandiere Disponibili

Il modulo UI include bandiere per tutti i paesi ISO, tra cui:

- `it.svg`: Italia
- `gb.svg`: Regno Unito
- `fr.svg`: Francia
- `de.svg`: Germania
- `es.svg`: Spagna
- `us.svg`: Stati Uniti
- ... e molti altri

## Gestione delle Proporzioni delle Bandiere

### Proporzioni Originali
Le bandiere SVG hanno proporzioni specifiche che devono essere rispettate:
- Bandiere standard: rapporto 3:2 (es. Italia, Francia)
- Bandiere speciali: rapporto 2:1 (es. Regno Unito)

### Implementazione Corretta
Per visualizzare correttamente le bandiere, è necessario:

1. **Contenitore**:
   ```blade
   <div class="relative w-6 h-6 overflow-hidden rounded-full">
   ```

2. **Bandiera**:
   ```blade
   <x-dynamic-component
       :component="'ui-flags.' . $flagCode"
       class="w-6 h-4 absolute inset-0 object-contain"
       aria-hidden="true"
   />
   ```

### Note Importanti
- Usare `object-contain` invece di `object-cover` per mantenere le proporzioni
- Impostare l'altezza della bandiera a 2/3 della larghezza per il rapporto 3:2
- Per bandiere con rapporto 2:1, usare altezza = larghezza/2

### Esempio di Implementazione
```blade
<div class="relative w-6 h-6 overflow-hidden rounded-full ring-1 ring-gray-200">
    <x-dynamic-component
        :component="'ui-flags.' . $flagCode"
        class="w-6 h-4 absolute inset-0 object-contain"
        aria-hidden="true"
    />
</div>
```

## Conclusione

L'utilizzo dei componenti SVG delle bandiere del modulo UI è il modo più efficace per rendere il selettore di lingue nell'header più accattivante e visibile. Questi componenti sono già integrati  e possono essere facilmente utilizzati in qualsiasi parte dell'applicazione.
