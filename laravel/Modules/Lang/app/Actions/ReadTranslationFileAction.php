<?php

declare(strict_types=1);

namespace Modules\Lang\Actions;

use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

/**
 * @see docs/contracts/read-translation-file-action.md
 *
 * @contract docs/contracts/read-translation-file-action.md
 */
class ReadTranslationFileAction
{
    use QueueableAction;

    /**
     * Legge il contenuto di un file di traduzione.
     *
     * @param  string  $filePath  Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     *
     * @throws \Exception Se il file non esiste o non è leggibile
     */
    public function execute(string $filePath): array
    {
        if (! file_exists($filePath)) {
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (! is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (! is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }

        Assert::isArray($translations);

        foreach (array_keys($translations) as $translationKey) {
            Assert::string($translationKey);
        }

        /** @var array<string, mixed> $result */
        $result = $translations;

        return $result;
    }

    /**
     * Converte un array di traduzioni in un file PHP pronto da scrivere.
     *
     * Unico generatore dei file di lingua per il modulo (lo usano WriteTranslationFileAction
     * e SyncTranslationsAction): prima c'erano due copie e entrambe perdevano dati.
     * - `declare(strict_types=1)` e' la convenzione del repo: senza, ogni salvataggio dal
     *   pannello o ogni sync lasciava in `git status` file "modificati" a meta'.
     * - Le chiavi intere (`ratings.1.pivot...`) sono legittime: scartarle cancellava rami interi.
     * - I valori passano da var_export(): addslashes() dentro apici singoli lasciava
     *   un backslash davanti a ogni `"` e la traduzione salvata non era piu' quella digitata.
     *
     * @param  array<array-key, mixed>  $translations  Traduzioni da convertire
     * @return string Codice PHP del file di traduzione
     */
    public function toPhp(array $translations): string
    {
        return "<?php\n\ndeclare(strict_types=1);\n\nreturn [\n".$this->arrayToPhp($translations, 1)."];\n";
    }

    /**
     * Una chiave per riga, rientro di quattro spazi per livello.
     *
     * @param  array<array-key, mixed>  $array  Array da convertire
     * @param  int  $indent  Livello di indentazione
     * @return string Codice PHP dell'array
     */
    private function arrayToPhp(array $array, int $indent): string
    {
        $content = '';
        $indentStr = str_repeat('    ', $indent);

        foreach ($array as $key => $value) {
            $content .= $indentStr.var_export($key, true).' => ';

            if (is_array($value)) {
                $content .= "[\n".$this->arrayToPhp($value, $indent + 1).$indentStr."],\n";

                continue;
            }

            // I file di lingua contengono testi: numeri e booleani diventano stringhe come prima.
            $content .= var_export(SafeStringCastAction::cast($value), true).",\n";
        }

        return $content;
    }
}
