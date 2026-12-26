<?php

declare(strict_types=1);

namespace Modules\Xot\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Modules\Xot\Actions\File\LinkPublicFolderAction;

class ModuleLinkCommand extends Command
{
    protected $signature = 'xot:module-link
                            {--module= : Nome del modulo specifico da linkare}
                            {--dry-run : Mostra le operazioni senza eseguirle}
                            {--force : Ricrea il link se la destinazione esiste gia\'}';

    protected $description = 'Crea i symlink public_html/assets/{modulo} verso Modules/{Modulo}/public';

    public function handle(): int
    {
        $modulesPath = base_path('Modules');
        $docroot = base_path('../public_html/assets');
        $filter = $this->option('module');
        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');

        if (! File::isDirectory($modulesPath)) {
            $this->error("Directory moduli non trovata: {$modulesPath}");

            return self::FAILURE;
        }

        File::ensureDirectoryExists($docroot);

        $created = 0;
        $skipped = 0;

        foreach (File::directories($modulesPath) as $moduleDir) {
            if (! is_string($moduleDir)) {
                continue;
            }
            $module = basename($moduleDir);
            if (is_string($filter) && $filter !== '' && strcasecmp($module, $filter) !== 0) {
                continue;
            }

            $source = $moduleDir.DIRECTORY_SEPARATOR.'public';
            if (! File::isDirectory($source)) {
                $this->line("- {$module}: nessuna cartella public/, saltato");
                $skipped++;

                continue;
            }

            $link = $docroot.DIRECTORY_SEPARATOR.Str::lower($module);
            [$result, $message] = app(LinkPublicFolderAction::class)->execute($link, $source, $dryRun, $force);
            $result === LinkPublicFolderAction::SKIPPED ? $this->warn($message) : $this->line($message);
            $result === LinkPublicFolderAction::LINKED ? $created++ : $skipped++;
        }

        $this->info(($dryRun ? '[dry-run] ' : '')."Completato: {$created} link creati, {$skipped} saltati.");

        return self::SUCCESS;
    }
}
