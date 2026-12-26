<?php

declare(strict_types=1);

namespace Modules\Xot\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Modules\Xot\Actions\File\LinkPublicFolderAction;

class ThemeLinkCommand extends Command
{
    protected $signature = 'xot:theme-link
                            {--theme= : Nome del tema specifico da linkare}
                            {--dry-run : Mostra le operazioni senza eseguirle}
                            {--force : Ricrea il link se la destinazione esiste gia\'}';

    protected $description = 'Crea i symlink public_html/themes/{Theme} verso Themes/{Theme}/public';

    public function handle(): int
    {
        $themesPath = base_path('Themes');
        $docroot = base_path('../public_html/themes');
        $filter = $this->option('theme');
        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');

        if (! File::isDirectory($themesPath)) {
            $this->error("Directory temi non trovata: {$themesPath}");

            return self::FAILURE;
        }

        File::ensureDirectoryExists($docroot);

        $created = 0;
        $skipped = 0;

        foreach (File::directories($themesPath) as $themeDir) {
            if (! is_string($themeDir)) {
                continue;
            }
            $theme = basename($themeDir);
            if (is_string($filter) && $filter !== '' && strcasecmp($theme, $filter) !== 0) {
                continue;
            }

            $source = $themeDir.DIRECTORY_SEPARATOR.'public';
            if (! File::isDirectory($source)) {
                $this->line("- {$theme}: nessuna cartella public/, saltato");
                $skipped++;

                continue;
            }

            $link = $docroot.DIRECTORY_SEPARATOR.$theme;
            [$result, $message] = app(LinkPublicFolderAction::class)->execute($link, $source, $dryRun, $force);
            $result === LinkPublicFolderAction::SKIPPED ? $this->warn($message) : $this->line($message);
            $result === LinkPublicFolderAction::LINKED ? $created++ : $skipped++;
        }

        $this->info(($dryRun ? '[dry-run] ' : '')."Completato: {$created} link creati, {$skipped} saltati.");

        return self::SUCCESS;
    }
}
