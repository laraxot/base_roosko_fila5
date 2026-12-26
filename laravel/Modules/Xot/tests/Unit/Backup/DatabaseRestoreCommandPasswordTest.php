<?php

declare(strict_types=1);

use Illuminate\Testing\PendingCommand;
use Modules\Xot\Console\Commands\DatabaseRestoreCommand;
use Modules\Xot\Tests\TestCase;
use Webmozart\Assert\Assert;

uses(TestCase::class);

/*
 * La password dell'archivio non sta negli argomenti (REQ-34,
 * module_quaeris_fila5#169): `ps` legge argv di chiunque. --password e' un
 * interruttore che la chiede in modo segreto; il valore in argv deve essere
 * rifiutato dalla definizione stessa del comando, non da una convenzione.
 */
test('database:restore non accetta la password come valore di opzione', function (): void {
    $option = (new DatabaseRestoreCommand)->getDefinition()->getOption('password');

    expect($option->acceptValue())->toBeFalse()
        ->and($option->isValueRequired())->toBeFalse();
});

test('database:restore --password senza terminale rifiuta senza scrivere', function (): void {
    $pending = $this->artisan('database:restore', ['archive' => '/nonexistent/archivio.zip', '--password' => true, '--no-interaction' => true]);
    Assert::isInstanceOf($pending, PendingCommand::class);
    $pending->expectsOutputToContain('--password richiede un terminale interattivo')
        ->assertFailed();
});
