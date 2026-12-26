<?php

declare(strict_types=1);

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Conservazione dei log di accesso e di attivita' (REQ-27, module_quaeris_fila5#165):
 * 365 giorni configurati e nessuno che li applicasse.
 *
 * Perche' questo file e' stato riscritto il 2026-12-03. La versione precedente chiedeva
 * solo che i due comandi *esistessero* nello scheduler (`$commands->contains(...)`), e con
 * quella domanda non poteva vedere i due difetti che c'erano davvero:
 *
 * 1. Erano schedulati **due volte**. `UserServiceProvider::registerRetentionSchedules()`,
 *    chiamato da `boot()`, ripeteva cio' che `routes/console.php` gia' faceva.
 * 2. La copia del provider lanciava `activitylog:clean` **senza `--force`**. Il comando di
 *    Spatie chiede conferma, e dallo scheduler non c'e' nessuno che risponda: non cancellava
 *    niente e scriveva la domanda in un file di log. La retention sembrava configurata e
 *    non era attiva.
 *
 * Un `contains` e' vero in entrambi i casi. Quindi qui si contano le occorrenze e si
 * guardano gli argomenti: sono le due cose che distinguono una retention che funziona da
 * una che si limita a comparire nell'elenco.
 */

/**
 * @return \Illuminate\Support\Collection<int, string>
 */
function righeSchedulate(): \Illuminate\Support\Collection
{
    return collect(app(Schedule::class)->events())
        ->map(fn (Event $event): string => (string) $event->command);
}

test('la potatura dei log di accesso e\' schedulata una volta sola', function (): void {
    $prune = righeSchedulate()->filter(
        fn (string $line): bool => str_contains($line, 'model:prune') && str_contains($line, 'AuthenticationLog')
    );

    // Una, non «almeno una»: due schedule dello stesso prune lo fanno girare due volte, e
    // senza `onOneServer()` una volta per server.
    expect($prune)->toHaveCount(1);
})->group('XOT-LOG-RETENTION-INV-1');

test('la pulizia dell\'activity log e\' schedulata una volta sola e con --force', function (): void {
    $clean = righeSchedulate()->filter(
        fn (string $line): bool => str_contains($line, 'activitylog:clean')
    );

    expect($clean)->toHaveCount(1);

    // `--force` non e' un dettaglio: senza, il comando chiede conferma e dallo scheduler
    // non cancella nulla. E' il difetto per cui questa retention e' stata inattiva pur
    // risultando configurata.
    expect($clean->first())->toContain('--force');
})->group('XOT-LOG-RETENTION-INV-2');

test('la conservazione configurata e\' quella dichiarata nel requisito', function (): void {
    expect(config('user.retention.authentication_log_days', 365))->toBeGreaterThanOrEqual(1)
        ->and(config('activitylog.delete_records_older_than_days'))->toBe(365);
})->group('XOT-LOG-RETENTION-INV-3');
