<?php

declare(strict_types=1);

use Modules\User\Actions\Auth\BuildPasswordResetUrlAction;
use Modules\User\Tests\TestCase;

/*
 * Link dell'email "Reimposta la tua password": radice da app.url (SEC-007) e, se c'e', l'email
 * del destinatario, cosi' la pagina della nuova password la trova gia' compilata.
 */
uses(TestCase::class);

it('builds the reset link from app.url with the recipient email', function (): void {
    config(['app.url' => 'https://predict.example']);

    $url = app(BuildPasswordResetUrlAction::class)->execute('abc123', 'anna+test@example.com');

    expect($url)->toStartWith('https://predict.example/')
        ->toContain('abc123')
        ->toEndWith('?email=anna%2Btest%40example.com');
});

it('builds the reset link without email when the recipient is unknown', function (): void {
    config(['app.url' => 'https://predict.example/']);

    expect(app(BuildPasswordResetUrlAction::class)->execute('abc123'))
        ->toStartWith('https://predict.example/')
        ->not->toContain('?email=');
});
