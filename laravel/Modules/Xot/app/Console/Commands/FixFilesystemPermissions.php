<?php

declare(strict_types=1);

namespace Modules\Xot\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class FixFilesystemPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'filesystem:fix-permissions
                            {--disk=public : Disk da verificare}
                            {--recursive : Applica ricorsivamente ai sottodirectory}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica e correggi i permessi del filesystem';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $diskName = $this->option('disk');
        $recursive = $this->option('recursive');

        $this->info("🔧 Verifica permessi per il disk: {$diskName}");

        try {
            $disk = Storage::disk($diskName);
            $diskConfig = config("filesystems.disks.{$diskName}");

            if (! is_array($diskConfig)) {
                $this->error("❌ Configurazione disk '{$diskName}' non trovata");

                return self::FAILURE;
            }

            $driver = is_string($diskConfig['driver'] ?? null) ? $diskConfig['driver'] : '';
            $rootPath = is_string($diskConfig['root'] ?? null) ? $diskConfig['root'] : '';

            $this->info('📁 Configurazione disk:');
            $this->line("  • Driver: {$driver}");
            $this->line("  • Root: {$rootPath}");

            // Verifica se il disco è locale
            if ($driver !== 'local') {
                $this->warn("⚠️  Il disk '{$diskName}' non è locale. I permessi potrebbero non essere applicabili.");

                return self::SUCCESS;
            }

            // Verifica se la directory esiste
            if ($rootPath === '' || ! is_dir($rootPath)) {
                $this->error("❌ Directory root non trovata: {$rootPath}");

                return self::FAILURE;
            }

            // Verifica permessi attuali
            $this->info('🔍 Verifica permessi attuali...');
            $currentPerms = substr(sprintf('%o', \Safe\fileperms($rootPath)), -4);
            $this->line("  • Permessi attuali: {$currentPerms}");

            // Verifica se è scrivibile
            if (! is_writable($rootPath)) {
                $this->warn('⚠️  Directory non scrivibile. Tentativo di correzione...');

                if ($this->confirm('Procedere con la correzione dei permessi?')) {
                    $this->fixDirectoryPermissions($rootPath, $recursive);
                }
            } else {
                $this->info('✅ Directory scrivibile');
            }

            // Verifica sottodirectory comuni
            $commonDirs = ['media', 'uploads', 'images', 'files'];
            foreach ($commonDirs as $dir) {
                $dirPath = $rootPath.'/'.$dir;
                if (is_dir($dirPath)) {
                    $this->line("  • Verifica {$dir}/...");
                    if (! is_writable($dirPath)) {
                        $this->warn("    ⚠️  {$dir}/ non scrivibile");
                        if ($recursive) {
                            $this->fixDirectoryPermissions($dirPath, true);
                        }
                    } else {
                        $this->line("    ✅ {$dir}/ scrivibile");
                    }
                }
            }

            // Test di scrittura
            $this->info('🧪 Test di scrittura...');
            try {
                $testFile = 'test_permissions_'.time().'.txt';
                $disk->put($testFile, 'Test file for permissions');

                if ($disk->exists($testFile)) {
                    $this->info('✅ Test di scrittura riuscito');
                    $disk->delete($testFile);
                    $this->line('  • File di test rimosso');
                } else {
                    $this->error('❌ Test di scrittura fallito');
                }
            } catch (Exception $e) {
                $this->error('❌ Errore nel test di scrittura: '.$e->getMessage());
            }

            $this->info('🎉 Verifica completata!');

        } catch (Exception $e) {
            $this->error('❌ Errore durante la verifica: '.$e->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    /**
     * Corregge i permessi di una directory
     */
    private function fixDirectoryPermissions(string $path, bool $recursive = false): void
    {
        try {
            // Imposta permessi 755 per le directory
            \Safe\chmod($path, 0755);
            $this->line("  ✅ Permessi corretti per: {$path}");

            if ($recursive) {
                $this->fixRecursivePermissions($path);
            }
        } catch (Exception $e) {
            $this->error("  ❌ Errore nella correzione permessi per {$path}: ".$e->getMessage());
        }
    }

    /**
     * Corregge ricorsivamente i permessi
     */
    private function fixRecursivePermissions(string $path): void
    {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            if (! $item instanceof \SplFileInfo) {
                continue;
            }
            $itemPath = $item->getPathname();

            try {
                \Safe\chmod($itemPath, $item->isDir() ? 0755 : 0644);
            } catch (Exception $e) {
                $this->warn("  ⚠️  Impossibile correggere permessi per: {$itemPath}");
            }
        }

        $this->line("  ✅ Permessi ricorsivi corretti per: {$path}");
    }
}
