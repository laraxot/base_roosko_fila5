---
title: "convenzioni namespace filament"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "convenzioni namespace filament"
issues: []
discussions: []
status: draft
---

# Convenzioni Namespace per Filament

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

> **Regola fondamentale:** Il namespace dei componenti Filament è sempre `Modules\<NomeModulo>\Filament`, anche se i file si trovano fisicamente in `app/Filament`. **Non va mai aggiunto `App` nel namespace.**

## Struttura Corretta dei File

### Posizionamento

I componenti Filament **DEVONO** essere posizionati nelle seguenti directory:

```
Modules/NomeModulo/app/Filament/Resources/  # Risorse Filament
Modules/NomeModulo/app/Filament/Pages/      # Pagine Filament
Modules/NomeModulo/app/Filament/Widgets/    # Widget Filament
```

### Namespace

Il namespace corretto è `Modules\NomeModulo\Filament\[Resources|Pages|Widgets]` (senza il segmento `app`):

```php
// ✅ CORRETTO
namespace Modules\User\Filament\Widgets;

// ❌ ERRATO
namespace Modules\User\App\Filament\Widgets;
```

## Traduzioni nei Blocks Filament

- **Non usare mai `->label()` nei componenti Filament**
  - Le etichette sono gestite automaticamente dal LangServiceProvider
  - Utilizzare la struttura espansa per i campi nei file di traduzione
  - Seguire la convenzione di naming per le chiavi di traduzione: `modulo::risorsa.fields.campo.label`

- **Struttura Corretta per getFormSchema()**
  ```php
  public function getFormSchema(): array
  {
      return [
          'title' => Forms\Components\TextInput::make('title'),
          'content' => Forms\Components\RichEditor::make('content'),
      ];
  }
  ```

- Per le regole generali e best practice consulta la [documentazione del modulo Xot](../../Xot/docs/README.md).

## Regole Tailwind CSS con Filament
- **IMPORTANTE:** Con Filament 3.x, usare solo `tailwindcss@3.x` (NO 4.x). Riferimento: [Filament Docs](https://filamentphp.com/project_docs/3.x/notifications/installation#installing-tailwind-css).
- Tutti i temi custom devono rispettare questa versione.

## Regole build/publish temi custom
- Per temi custom (es. Themes/One) la build e pubblicazione asset si fa SOLO dalla cartella del tema:
  ```sh
  npm run build
  # public_html/themes/<Tema> è un symlink a laravel/Themes/<Tema>/public: niente copia (Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md)
  ```
- Non usare mai `vendor:publish` per asset dei temi custom.
- Vedi anche il [README del tema Two](../../../Themes/Two/docs/README.md)

## Preview custom in Filament
- **Per anteprime custom nelle pagine Filament usare sempre `ViewEntry`** (mai `CustomEntry`).
- `CustomEntry` **non esiste** in Filament 3.x.
- La preview va sempre fatta tramite Blade custom e `ViewEntry`:

```php
Section::make('Anteprima')
    ->schema([
        ViewEntry::make('preview')
            ->view('cms::sections.preview', [
                'blocks' => $this->record->content_blocks,
                'section' => $this->record,
            ]),
    ]),
```

- [Doc ufficiale Filament ViewEntry](https://filamentphp.com/project_docs/3.x/infolists/entries/custom)

## Collegamenti Bidirezionali

### Modulo Xot (Core)
- [README.md](../../Xot/docs/README.md) - Indice principale della documentazione
- [Struttura dei Moduli](../../Xot/docs/wiki/reference/raccolta-funzionalita.md#module-structure-4b732588ac) - Struttura standard dei moduli
- [Case Sensitivity delle Directory](../../Xot/docs/wiki/reference/raccolta-funzionalita.md#directory-case-sensitivity-16e9a82dff) - Regole per la case sensitivity
- [Regole per le directory](../../Xot/docs/wiki/rules/laravel-folders-lowercase.mdc) - Convenzioni di naming e case sensitivity
- [Regole per i Namespace](wiki/reference/raccolta-conoscenza.md#namespace-conventions-fd9226d9d2) - Convenzioni per i namespace

### Filament
- [Componenti Filament](wiki/reference/raccolta-interfaccia.md#filament-components-9b2116869f) - Struttura e convenzioni dei componenti
- [Widget Filament](../../xot/project_docs/filament/widgets/xot-base-widget.md) - Documentazione su XotBaseWidget
- [Polling nei Widget](../../xot/project_docs/filament/widgets/filament_widgets_polling.md) - Implementazione del polling
- [Risorse Filament](../../xot/project_docs/filament-resources.md) - Struttura delle risorse Filament

### Moduli Correlati
- [Lang - Filament Translations](../../Lang/docs/wiki/reference/raccolta-interfaccia.md#filament-translations-75ae805fd0) - Traduzioni in Filament
- [UI - Form Filament Widgets](../../ui/project_docs/form_filament_widgets.md) - Widget per form Filament
- [User - Filament Best Practices](../../user/project_docs/filament_best_practices.md) - Best practices per Filament

### Documentazione Interna
- [README del modulo Cms](./README.md) - Indice principale del modulo Cms
- [Filament Widget Registrazione](wiki/reference/raccolta-interfaccia-parte-b.md#filament-widget-registrazione-fe651c62fb) - Widget di registrazione
- [Filament Widgets in Blade](wiki/reference/raccolta-interfaccia-parte-b.md#filament-widgets-in-blade-a5311f3e6e) - Uso dei widget in Blade

---

> **Nota**: Questo documento è linkato anche dal README di Xot per garantire coerenza tra i moduli.
