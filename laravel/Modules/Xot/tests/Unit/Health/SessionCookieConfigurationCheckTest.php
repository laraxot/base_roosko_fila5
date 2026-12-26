<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use Modules\Xot\Actions\Health\GetHealthChecksAction;
use Modules\Xot\Actions\Health\SessionCookieConfigurationCheck;
use Modules\Xot\Tests\TestCase;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;
use Spatie\Health\Enums\Status;

uses(TestCase::class);

/*
 * module_quaeris_fila5#76 (REQ-27/33): in produzione il cookie di sessione deve essere Secure e HttpOnly.
 * `config/session.php` non ha un difetto sicuro per `secure` (`null`), quindi se nessuno imposta
 * SESSION_SECURE_COOKIE il cookie puo' partire su HTTP e niente lo dice.
 */

function sessionCookieResult(): Result
{
    return SessionCookieConfigurationCheck::new()->run();
}

test('fuori dalla produzione e\' sempre ok: in sviluppo si lavora su http://localhost', function (): void {
    app()->detectEnvironment(static fn (): string => 'local');
    config(['session.secure' => null, 'session.http_only' => false]);

    expect(sessionCookieResult()->status->equals(Status::ok()))->toBeTrue();
});

test('in produzione Secure e HttpOnly sono ok', function (): void {
    app()->detectEnvironment(static fn (): string => 'production');
    config(['session.secure' => true, 'session.http_only' => true]);

    expect(sessionCookieResult()->status->equals(Status::ok()))->toBeTrue();
});

test('in produzione un cookie senza Secure e\' un errore, anche col difetto null', function (mixed $secure): void {
    app()->detectEnvironment(static fn (): string => 'production');
    config(['session.secure' => $secure, 'session.http_only' => true]);

    $result = sessionCookieResult();

    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('SESSION_SECURE_COOKIE');
})->with([null, false]);

test('in produzione un cookie leggibile da JavaScript e\' un errore, e i problemi si sommano', function (): void {
    app()->detectEnvironment(static fn (): string => 'production');
    config(['session.secure' => false, 'session.http_only' => false]);

    $result = sessionCookieResult();

    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getShortSummary())->toBe('2 problemi')
        ->and($result->getNotificationMessage())->toContain('SESSION_SECURE_COOKIE')
        ->and($result->getNotificationMessage())->toContain('SESSION_HTTP_ONLY');
});

test('registrato da GetHealthChecksAction', function (): void {
    $registered = collect(app(GetHealthChecksAction::class)->execute())
        ->contains(static fn (Check $check): bool => $check instanceof SessionCookieConfigurationCheck);

    expect($registered)->toBeTrue();
});
