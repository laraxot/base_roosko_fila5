<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\File;

use Illuminate\Support\Facades\File;
use Spatie\QueueableAction\QueueableAction;

use function Safe\file_get_contents;
use function Safe\file_put_contents;
use function Safe\readlink;
use function Safe\realpath;
use function Safe\symlink;

/**
 * Collega nel document root (public_html) la cartella public/ di un modulo o di un tema.
 *
 *   public_html/assets/<modulo minuscolo> -> ../../laravel/Modules/<Modulo>/public
 *   public_html/themes/<Tema>             -> ../../laravel/Themes/<Tema>/public
 *
 * Perché così:
 * - i file pubblici stanno UNA volta sola, nel modulo/tema che li possiede e che li versiona
 *   (niente copie da tenere allineate, niente copie vecchie dimenticate nel docroot);
 * - il link è RELATIVO: public_html e laravel stanno sempre uno accanto all'altro nella repo,
 *   quindi vale su qualsiasi macchina, percorso di deploy, container o cartella rinominata;
 *   un link assoluto (/home/…/public) si rompe appena la repo sta altrove;
 * - il link è un prodotto dell'installazione (lo crea il comando), non un file del progetto:
 *   va nel .gitignore accanto ai link, che elenca un nome per riga. Git vede un symlink come un
 *   FILE, quindi `nome/` da solo non lo ignora: servono `nome/` (cartella reale, es. Windows
 *   senza symlink o copia di emergenza) e `/nome` (il link).
 */
final class LinkPublicFolderAction
{
    use QueueableAction;

    public const string LINKED = 'linked';

    public const string OK = 'ok';

    public const string SKIPPED = 'skipped';

    /**
     * @return array{0: string, 1: string} [esito, messaggio]
     */
    public function execute(string $link, string $source, bool $dryRun = false, bool $force = false): array
    {
        $name = basename($link);
        $target = $this->relativePath(dirname($link), $source);

        if (is_link($link)) {
            $current = readlink($link);
            if ($current === $target) {
                return [self::OK, "- {$name}: link gia' corretto ({$target})"];
            }
            $resolved = $this->real(str_starts_with($current, '/') ? $current : dirname($link).'/'.$current);
            // stesso posto ma assoluto (o scritto diversamente): si corregge sempre, è innocuo
            if (! $force && ($resolved === null || $resolved !== $this->real($source))) {
                return [self::SKIPPED, "- {$name}: il link punta a {$current}, usa --force per sostituirlo"];
            }
            if (! $dryRun) {
                File::delete($link);
            }
        } elseif (file_exists($link)) {
            if (! $force) {
                return [self::SKIPPED, "- {$name}: esiste una cartella reale, usa --force (verra' rinominata .bak)"];
            }
            if (! $dryRun) {
                // mai cancellare: si rinomina in <nome>.<data>.bak (ignorato da *.bak)
                File::moveDirectory($link, $link.'.'.date('YmdHis').'.bak');
            }
        }

        if (! $dryRun) {
            symlink($target, $link);
        }

        return [self::LINKED, ($dryRun ? '[dry-run] ' : '')."ln -s {$target} {$name}"];
    }

    /**
     * Aggiunge al .gitignore della cartella dei link le righe `nome/` e `/nome` mancanti.
     *
     * @param  list<string>  $names
     * @return list<string> righe aggiunte
     */
    public function ensureIgnored(string $dir, array $names, string $header, bool $dryRun = false): array
    {
        $file = $dir.DIRECTORY_SEPARATOR.'.gitignore';
        $content = file_exists($file) ? file_get_contents($file) : '# '.str_replace("\n", "\n# ", trim($header))."\n";
        $lines = array_map('trim', explode("\n", $content));

        $added = [];
        foreach ($names as $name) {
            foreach ([$name.'/', '/'.$name] as $entry) {
                if (! in_array($entry, $lines, true) && ! in_array($entry, $added, true)) {
                    $added[] = $entry;
                }
            }
        }

        if ($added !== [] && ! $dryRun) {
            file_put_contents($file, rtrim($content, "\n")."\n".implode("\n", $added)."\n");
        }

        return $added;
    }

    /** Percorso di $to visto dalla cartella $fromDir (es. ../../laravel/Modules/Geo/public). */
    public function relativePath(string $fromDir, string $to): string
    {
        $from = explode('/', trim($this->real($fromDir) ?? $fromDir, '/'));
        $dest = explode('/', trim($this->real($to) ?? $to, '/'));
        while ($from !== [] && $dest !== [] && $from[0] === $dest[0]) {
            array_shift($from);
            array_shift($dest);
        }

        return str_repeat('../', count($from)).implode('/', $dest);
    }

    private function real(string $path): ?string
    {
        try {
            return realpath($path);
        } catch (\Throwable) {
            return null; // percorso inesistente (es. link rotto)
        }
    }
}
