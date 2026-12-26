<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Support;

use function Safe\glob;
use function Safe\mkdir;
use function Safe\unlink;

/**
 * Archivi nel formato di spatie/laravel-backup per i test del ripristino (module_quaeris_fila5#169):
 * uno zip, cifrato AES-256 se c'e' una password, con `db-dumps/<driver>-<database>.sql.gz` e un file
 * di storage. Stanno in `storage/framework/testing`, mai in /tmp, e `cleanup()` li toglie.
 */
final class BackupArchiveFixture
{
    public const string PASSWORD = 'password-di-prova';

    public const string ENTRY = 'db-dumps/mysql-esempio_dati.sql.gz';

    public static function directory(): string
    {
        $dir = dirname(__DIR__, 4).'/storage/framework/testing';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        return $dir;
    }

    /**
     * @param  array<string, string>  $entries  nome nello zip => contenuto
     */
    public static function make(array $entries, ?string $password = self::PASSWORD): string
    {
        $path = self::directory().'/backup-restore-'.uniqid('', true).'.zip';
        $zip = new \ZipArchive;
        $zip->open($path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        if ($password !== null) {
            $zip->setPassword($password);
        }
        foreach ($entries as $name => $content) {
            $zip->addFromString($name, $content);
            if ($password !== null) {
                $zip->setEncryptionName($name, \ZipArchive::EM_AES_256);
            }
        }
        $zip->addFromString('storage/app/file.txt', 'x');
        $zip->close();

        return $path;
    }

    public static function cleanup(): void
    {
        foreach (array_filter(glob(self::directory().'/backup-restore-*.zip'), 'is_string') as $file) {
            unlink($file);
        }
    }
}
