<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\File;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\Xot\Datas\ComponentFileData;
use Spatie\LaravelData\DataCollection;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

use function Safe\json_decode;
use function Safe\json_encode;

/**
 * Scansiona una cartella di classi componente, ne ricava nome, classe e namespace, e li salva in
 * `_components.json` come cache.
 */
class GetComponentsAction
{
    use QueueableAction;

    /**
     * Undocumented function.
     *
     * @return DataCollection<int, ComponentFileData>
     */
    public function execute(
        string $path,
        string $namespace,
        string $prefix,
        bool $force_recreate = false,
    ): DataCollection {
        Assert::string(
            $namespace = Str::replace('/', '\\', $namespace),
            '['.__LINE__.']['.class_basename(static::class).']',
        );
        $components_json = $path.'/_components.json';
        $components_json = app(FixPathAction::class)->execute($components_json);

        $path = app(FixPathAction::class)->execute($path);

        if (! File::exists($path)) {
            if (Str::startsWith($path, base_path('Modules'))) {
                File::makeDirectory($path, 0o755, true, true);
            }
        }

        $exists = File::exists($components_json);

        // La cache va rifatta se nella cartella c'e' un file piu' recente: prima un comando o un componente nuovo
        // restava invisibile finche' qualcuno non cancellava a mano _components.json (es. predict:ai-* non
        // registrati e quindi mai eseguiti dallo scheduler; audit di rilascio 17/11/2026).
        if ($exists && $this->isStale($path, $components_json)) {
            $force_recreate = true;
        }

        if ($exists && ! $force_recreate) {
            Assert::string(
                $content = File::get($components_json),
                '['.__LINE__.']['.class_basename(static::class).']',
            );
            $decoded = json_decode($content, true);
            /** @var array<int, array<string, mixed>> $comps */
            $comps = is_array($decoded) ? array_values($decoded) : [];

            if ($this->hasCurrentSchema($comps)) {
                return ComponentFileData::collection($comps);
            }

            // Cache scritta da uno schema precedente (name/class/ns rinominati o
            // mancanti): rigenerare invece di far fallire il boot dell'app con
            // "Typed property ...::$name must not be accessed before
            // initialization" alla prima lettura di un DTO incompleto.
        }

        $files = File::allFiles($path);
        $comps = [];

        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $class_name = $file->getFilenameWithoutExtension();
            $relative_path = $file->getRelativePath();
            Assert::string(
                $relative_path = Str::replace('/', '\\', $relative_path),
                '['.__LINE__.']['.class_basename(static::class).']',
            );

            $comp_name = Str::slug(Str::snake(Str::replace('\\', ' ', $class_name)));
            $comp_name = $prefix.$comp_name;
            $comp_ns = $namespace.'\\'.$class_name;

            if ($relative_path !== '') {
                $piece = collect(explode('\\', $relative_path))
                    ->map(fn (string $item) => Str::slug(Str::snake($item)))
                    ->implode('.');

                $comp_name = $prefix.$piece.'.'.Str::slug(Str::snake(Str::replace('\\', ' ', $class_name)));
                $comp_ns = $namespace.'\\'.$relative_path.'\\'.$class_name;
                $class_name = $relative_path.'\\'.$class_name;
            }

            // Un file che non dichiara la classe attesa (copia, prova, namespace sbagliato) si salta con un avviso:
            // prima l'eccezione fermava l'avvio di tutta l'applicazione (sito e artisan in 500).
            if (! class_exists($comp_ns)) {
                Log::warning('GetComponentsAction: classe non trovata, file ignorato', ['class' => $comp_ns, 'file' => $file->getPathname()]);

                continue;
            }

            /** @var class-string<object> $comp_ns */
            $reflection = new \ReflectionClass($comp_ns);
            if ($reflection->isAbstract()) {
                continue;
            }

            $comps[] = ComponentFileData::from([
                'name' => $comp_name,
                'class' => $class_name,
                'ns' => $comp_ns,
            ])->toArray();
        }

        $content = json_encode($comps, JSON_THROW_ON_ERROR);
        $old_content = File::exists($components_json) ? File::get($components_json) : '';

        if ($old_content !== $content) {
            File::put($components_json, $content);
        }

        return ComponentFileData::collection($comps);
    }

    /**
     * @param  array<int, array<string, mixed>>  $comps
     */
    private function hasCurrentSchema(array $comps): bool
    {
        foreach ($comps as $comp) {
            if (
                ! isset($comp['name'], $comp['class'], $comp['ns'])
                || ! is_string($comp['name']) || $comp['name'] === ''
                || ! is_string($comp['class']) || $comp['class'] === ''
                || ! is_string($comp['ns']) || $comp['ns'] === ''
            ) {
                return false;
            }
        }

        return true;
    }

    /**
     * Cache vecchia se la cartella (o una sua sottocartella diretta) e' cambiata dopo: aggiungere, togliere o
     * rinominare un file cambia la data della cartella. Poche chiamate stat a ogni avvio, nessuna lettura di file.
     */
    private function isStale(string $path, string $componentsJson): bool
    {
        $cacheTime = File::lastModified($componentsJson);
        foreach ([$path, ...File::directories($path)] as $dir) {
            if (! \is_string($dir)) {
                continue;
            }
            if (File::lastModified($dir) > $cacheTime) {
                return true;
            }
        }

        return false;
    }
}
