<?php

declare(strict_types=1);

namespace Modules\Lang\Actions;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Spatie\QueueableAction\QueueableAction;

/**
 * Elenca i file di traduzione di tutti i moduli (`Modules/<Modulo>/lang/<locale>/*.php`) per la lingua corrente,
 * ciascuno con chiave `modulo::file`.
 *
 * @see docs/wiki/topics/translation-files.md
 * @see docs/contracts/get-all-translation-action.md
 *
 * @contract docs/contracts/get-all-translation-action.md
 */
class GetAllTranslationAction
{
    use QueueableAction;

    /**
     * Restituisce chiave e percorso di ciascun file di traduzione.
     *
     * @return list<array{key: string, path: string}>
     */
    public function execute(): array
    {
        $lang = session()->get('locale');
        if (is_string($lang) && in_array($lang, ['it', 'en'], strict: true)) {
            app()->setLocale($lang);
        }

        $lang = app()->getLocale();
        $path = base_path('Modules/*/lang/'.$lang.'/*.php');
        $files = File::glob($path);

        $result = [];
        foreach ($files as $file) {
            if (! is_string($file)) {
                continue;
            }

            $moduleLower = Str::of($file)
                ->between('Modules/', '/lang/')
                ->lower()
                ->toString();

            $result[] = [
                'key' => $moduleLower.'::'.basename($file, '.php'),
                'path' => $file,
            ];
        }

        return $result;
    }
}
