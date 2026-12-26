<?php

declare(strict_types=1);

use Modules\Xot\Tests\TestCase;
use Webmozart\Assert\Assert;

use function Safe\file_get_contents;
use function Safe\json_decode;

uses(TestCase::class);

/*
 * Gli script di Filament (componenti Alpine caricati con `x-load-src`) stanno nella cartella pubblica
 * e vanno ripubblicati a ogni aggiornamento di Filament. Se restano quelli vecchi, il componente non
 * esiste, Alpine toglie l'attributo `type` legato a `isPasswordRevealed` e il campo password del
 * login (LoginWidget, tema Zero) mostra la password in chiaro mentre si scrive (#114).
 * E' la configurazione indicata da Filament: `filament:upgrade` in `post-autoload-dump`.
 */
it('republishes Filament assets after every composer install or update', function (): void {
    $composer = json_decode(file_get_contents(base_path('composer.json')), true);
    Assert::isArray($composer);
    Assert::isArray($composer['scripts'] ?? null);

    expect($composer['scripts']['post-autoload-dump'] ?? [])->toContain('@php artisan filament:upgrade');
});
