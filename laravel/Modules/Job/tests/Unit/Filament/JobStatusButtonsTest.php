<?php

declare(strict_types=1);

use Modules\Job\Filament\Pages\JobStatus;
use Modules\Job\Tests\TestCase;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * Pulsanti della pagina Stato job (story Job 0031): verificati sul server. `queue:retry` senza ID non fa nulla
 * («No retryable jobs found»), quindi il pulsante è «queue:retry all»; i comandi che cancellano chiedono conferma;
 * l'etichetta è la descrizione in italiano, non il nome del comando; niente pulsante di prova «zibibbo».
 */
it('offers only buttons that do something, described in italian, and marks the destructive ones', function (): void {
    $acts = (new JobStatus)->getActs();
    $byName = [];
    foreach ($acts as $act) {
        $byName[$act->name] = $act;
    }

    expect(array_keys($byName))->toContain('queue:retry all')->not->toContain('queue:retry')
        ->and($byName['queue:clear']->danger)->toBeTrue()
        ->and($byName['queue:flush']->danger)->toBeTrue()
        ->and($byName['queue:restart']->danger)->toBeFalse();
    foreach ($acts as $act) {
        expect($act->label)->not->toStartWith('job::');
    }
    expect(file_get_contents(dirname(__DIR__, 3).'/resources/views/filament/pages/job-status.blade.php'))->not->toContain('zibibbo');
});
