<?php

declare(strict_types=1);

namespace Modules\Lang\Actions;

use Illuminate\Support\Facades\File;
use Spatie\QueueableAction\QueueableAction;

/**
 * @see docs/contracts/sync-translations-action.md
 *
 * @contract docs/contracts/sync-translations-action.md
 */
class SyncTranslationsAction
{
    use QueueableAction;

    /**
     * Sincronizza le traduzioni da una lingua sorgente a lingue target.
     *
     * @param  string  $sourceLang  Lingua sorgente (default: 'it')
     * @param  array<string>  $targetLangs  Lingue target (default: ['en', 'de'])
     * @param  string|null  $specificModule  Modulo specifico (opzionale)
     * @return array<string, mixed> Risultato della sincronizzazione
     */
    public function execute(
        string $sourceLang = 'it',
        array $targetLangs = ['en', 'de'],
        ?string $specificModule = null,
    ): array {
        $modulesPath = base_path('Modules');
        $modules = $specificModule ? [$specificModule] : $this->getModules($modulesPath);

        $results = [
            'total_modules' => 0,
            'total_files' => 0,
            'total_translations' => 0,
            'modules' => [],
        ];

        foreach ($modules as $module) {
            $moduleResults = $this->syncModule($module, $sourceLang, $targetLangs);
            $results['modules'][$module] = $moduleResults;
            $results['total_files'] += is_numeric($moduleResults['files_processed'] ?? null)
                ? ((int) $moduleResults['files_processed'])
                : 0;
            $results['total_translations'] += is_numeric($moduleResults['translations_added'] ?? null)
                ? ((int) $moduleResults['translations_added'])
                : 0;
            $results['total_modules']++;
        }

        return $results;
    }

    /**
     * Sincronizza le traduzioni per un modulo specifico.
     *
     * @param  string  $module  Nome del modulo
     * @param  string  $sourceLang  Lingua sorgente
     * @param  array<string>  $targetLangs  Lingue target
     * @return array<string, mixed> Risultato per il modulo
     */
    private function syncModule(string $module, string $sourceLang, array $targetLangs): array
    {
        $moduleLangPath = base_path("Modules/{$module}/lang");

        if (! File::exists($moduleLangPath)) {
            return [
                'status' => 'skipped',
                'reason' => 'No lang directory',
                'files_processed' => 0,
                'translations_added' => 0,
            ];
        }

        $sourcePath = "{$moduleLangPath}/{$sourceLang}";
        if (! File::exists($sourcePath)) {
            return [
                'status' => 'skipped',
                'reason' => "Source language {$sourceLang} not found",
                'files_processed' => 0,
                'translations_added' => 0,
            ];
        }

        $sourceFiles = File::glob("{$sourcePath}/*.php");
        $filesProcessed = 0;
        $translationsAdded = 0;

        foreach ($sourceFiles as $sourceFile) {
            if (! is_string($sourceFile)) {
                continue;
            }
            $fileName = basename($sourceFile);
            $sourceTranslations = $this->loadTranslations($sourceFile);

            if ($sourceTranslations === []) {
                continue;
            }

            $filesProcessed++;

            foreach ($targetLangs as $targetLang) {
                $targetPath = "{$moduleLangPath}/{$targetLang}";
                $targetFile = "{$targetPath}/{$fileName}";

                // Create target directory if it doesn't exist
                if (! File::exists($targetPath)) {
                    File::makeDirectory($targetPath, 0o755, true);
                }

                // Load existing target translations
                $targetTranslations = File::exists($targetFile) ? $this->loadTranslations($targetFile) : [];

                // Merge translations
                $mergedTranslations = $this->mergeTranslations($sourceTranslations, $targetTranslations);

                // Riscrivere un file gia' allineato non aggiunge nulla e ne cambia la forma
                // (formattazione, commenti persi): si scrive solo quando manca qualche chiave.
                if (! File::exists($targetFile) || $mergedTranslations !== $targetTranslations) {
                    $this->saveTranslations($targetFile, $mergedTranslations);
                }

                $newKeys = count($mergedTranslations) - count($targetTranslations);
                $translationsAdded += (int) $newKeys;
            }
        }

        return [
            'status' => 'completed',
            'files_processed' => $filesProcessed,
            'translations_added' => $translationsAdded,
        ];
    }

    /**
     * Ottiene la lista dei moduli con cartella lang.
     *
     * @param  string  $modulesPath  Percorso dei moduli
     * @return array<string> Lista dei moduli
     */
    private function getModules(string $modulesPath): array
    {
        $modules = [];
        $directories = File::directories($modulesPath);

        foreach ($directories as $directory) {
            $directoryStr = is_string($directory) ? $directory : '';
            $moduleName = basename($directoryStr);
            if (File::exists("{$directoryStr}/lang")) {
                $modules[] = $moduleName;
            }
        }

        return $modules;
    }

    /**
     * Carica le traduzioni da un file.
     *
     * Le chiavi intere restano: un ramo `ratings.1.pivot...` e' una traduzione vera,
     * e scartarlo qui significava cancellarlo dal file di destinazione al primo sync.
     *
     * @param  string  $filePath  Percorso del file
     * @return array<array-key, mixed> Traduzioni caricate
     */
    private function loadTranslations(string $filePath): array
    {
        if (! File::exists($filePath)) {
            return [];
        }

        try {
            $translations = require $filePath;
        } catch (\Throwable) {
            return [];
        }

        return is_array($translations) ? $translations : [];
    }

    /**
     * Unisce le traduzioni sorgente con quelle target: aggiunge solo le chiavi mancanti,
     * non sovrascrive mai un testo gia' tradotto.
     *
     * @param  array<array-key, mixed>  $source  Traduzioni sorgente
     * @param  array<array-key, mixed>  $target  Traduzioni target
     * @return array<array-key, mixed> Traduzioni unite
     */
    private function mergeTranslations(array $source, array $target): array
    {
        $merged = $target;

        foreach ($source as $key => $value) {
            if (is_array($value)) {
                $subTarget = isset($target[$key]) && is_array($target[$key]) ? $target[$key] : [];
                $merged[$key] = $this->mergeTranslations($value, $subTarget);

                continue;
            }

            if (! isset($merged[$key])) {
                $merged[$key] = $value;
            }
        }

        return $merged;
    }

    /**
     * Salva le traduzioni in un file con lo stesso formato del pannello Lang.
     *
     * @param  string  $filePath  Percorso del file
     * @param  array<array-key, mixed>  $translations  Traduzioni da salvare
     */
    private function saveTranslations(string $filePath, array $translations): void
    {
        File::put($filePath, app(ReadTranslationFileAction::class)->toPhp($translations));
    }
}
