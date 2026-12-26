<?php

declare(strict_types=1);

namespace Modules\Lang\Actions;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Spatie\QueueableAction\QueueableAction;
use Throwable;

use function Safe\date;
use function Safe\file_put_contents;
use function Safe\rename;
use function Safe\tempnam;
use function Safe\unlink;

/**
 * @see docs/wiki/topics/translation-files.md
 * @see docs/contracts/write-translation-file-action.md
 *
 * @contract docs/contracts/write-translation-file-action.md
 */
class WriteTranslationFileAction
{
    use QueueableAction;

    /**
     * Scrive il contenuto in un file di traduzione con backup automatico.
     *
     * @param  string  $filePath  Percorso del file di traduzione
     * @param  array<string, mixed>  $translations  Traduzioni da scrivere
     * @return bool True se il file è stato scritto con successo
     */
    public function execute(string $filePath, array $translations): bool
    {
        // Crea backup del file esistente
        $this->createBackup($filePath);

        // Converte le traduzioni in formato PHP
        $readAction = app(ReadTranslationFileAction::class);
        $phpContent = $readAction->toPhp($translations);

        // Verifica la sintassi PHP prima di scrivere
        $this->validatePhpSyntax($phpContent);

        if (! $this->putTranslationFile($filePath, $phpContent)) {
            throw new \Exception("Impossibile scrivere il file: {$filePath}");
        }

        // Pulisci la cache delle traduzioni
        $this->clearTranslationCache();

        return true;
    }

    /**
     * Scrive il file in modo atomico: prima un file temporaneo nella stessa cartella,
     * poi rename(). Un file di lingua scritto a meta' (disco pieno, processo interrotto)
     * e' PHP non valido e manda in 500 ogni pagina che lo carica; con il rename chi legge
     * vede o il file vecchio o quello nuovo, mai una via di mezzo.
     * La cartella della lingua viene creata se manca (prima traduzione di un nuovo locale).
     */
    protected function putTranslationFile(string $filePath, string $phpContent): bool
    {
        File::ensureDirectoryExists(\dirname($filePath));

        // Il suffisso non finisce in `.php`: il loader delle traduzioni non lo carica mai.
        $tempFile = $filePath.'.'.uniqid('tmp', true);
        if ($this->writeLangTempContents($tempFile, $phpContent) === false) {
            return false;
        }

        rename($tempFile, $filePath);

        return true;
    }

    /**
     * Scrive il contenuto nel file temporaneo; separato per poter simulare un disco che rifiuta la scrittura.
     */
    protected function writeLangTempContents(string $tempFile, string $phpContent): int|bool
    {
        return File::put($tempFile, $phpContent);
    }

    /**
     * Crea un backup del file di traduzione.
     *
     * @param  string  $filePath  Percorso del file
     */
    private function createBackup(string $filePath): void
    {
        if (! file_exists($filePath)) {
            return;
        }

        $backupDir = storage_path('app/backups/translations');
        $backupPath = $backupDir.'/'.date('Y-m-d_H-i-s').'_'.basename($filePath);

        // Crea la directory di backup se non esiste
        if (! File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0o755, true);
        }

        // Copia il file
        File::copy($filePath, $backupPath);
    }

    /**
     * Valida la sintassi PHP del contenuto.
     *
     * @param  string  $phpContent  Contenuto PHP da validare
     *
     * @throws \Exception Se la sintassi PHP non è valida
     */
    private function validatePhpSyntax(string $phpContent): void
    {
        // Crea un file temporaneo per la validazione
        $tempFile = tempnam(storage_path('framework/cache'), 'translation_');

        if ($this->writeLangTempContents($tempFile, $phpContent) === false) {
            unlink($tempFile);

            throw new \Exception("Impossibile scrivere il file temporaneo di validazione: {$tempFile}");
        }

        // Esegue php -l per validare la sintassi
        // stesso binario PHP che esegue l'app, argomenti in array (niente shell)
        $result = Process::run([PHP_BINARY, '-l', $tempFile]);
        $returnCode = $result->exitCode() ?? 1;
        $output = explode("\n", trim($result->output()."\n".$result->errorOutput()));

        unlink($tempFile);

        if ($returnCode !== 0) {
            $lines = $output;
            $error = implode("\n", $lines);
            throw new \Exception("Sintassi PHP non valida: {$error}");
        }
    }

    /**
     * Pulisce la cache delle traduzioni.
     */
    private function clearTranslationCache(): void
    {
        // Pulisce la cache di Laravel
        if (app()->bound('cache')) {
            /** @var object $cache */
            $cache = app('cache');
            if (method_exists($cache, 'flush')) {
                $cache->flush();
            }
        }

        // Pulisce la cache delle traduzioni
        if (app()->bound('translation.loader')) {
            /** @var object $loader */
            $loader = app('translation.loader');
            if (method_exists($loader, 'flush')) {
                $loader->flush();
            }
        }
    }
}
