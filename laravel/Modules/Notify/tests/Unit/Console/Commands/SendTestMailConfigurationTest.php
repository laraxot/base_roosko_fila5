<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Console\Commands;

use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * `notify:test-mail` e `notify:test-mailtrap` leggono `services.mailtrap.api_key` e `.test_recipient`: senza la voce in
 * `config/services.php` la chiave MAILTRAP_API_KEY del file di ambiente non arriva mai al comando, che esce sempre con
 * «not configured». Qui si prova solo che la voce esiste (il valore viene dall'ambiente e puo' essere vuoto).
 */
it('exposes the Mailtrap credentials the Notify test commands read', function (): void {
    $mailtrap = config('services.mailtrap');

    Assert::assertIsArray($mailtrap);
    Assert::assertArrayHasKey('api_key', $mailtrap);
    Assert::assertArrayHasKey('test_recipient', $mailtrap);
});
