<?php

declare(strict_types=1);

/*
 * Moduli presenti in Modules/ ma spenti in modules_statuses.json (Blog, Rating, Seo...): l'app non li carica
 * e composer-merge-plugin non ne registra l'autoload, quindi PHPStan non trova le loro classi e Larastan si
 * ferma con un errore interno (Blog: ModelCastHelper su Modules\Blog\Models\Banner). Si analizzano solo i
 * moduli attivi; ogni modulo spento resta verificato nel proprio repo con il proprio phpstan.neon.
 * La lista si ricava da modules_statuses.json: accendere un modulo lo rimette in analisi senza toccare qui.
 */

$statuses = json_decode((string) file_get_contents(__DIR__.'/modules_statuses.json'), true, 512, JSON_THROW_ON_ERROR);
$active = array_keys(array_filter(is_array($statuses) ? $statuses : [], static fn (mixed $on): bool => $on === true));

$excluded = [];
foreach (glob(__DIR__.'/Modules/*', GLOB_ONLYDIR) ?: [] as $dir) {
    if (! in_array(basename($dir), $active, true)) {
        $excluded[] = $dir.'/*';
    }
}

return ['parameters' => ['excludePaths' => ['analyseAndScan' => $excluded]]];
