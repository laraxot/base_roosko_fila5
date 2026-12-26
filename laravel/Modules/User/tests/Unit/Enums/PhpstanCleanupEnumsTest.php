<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Modules\User\Enums\FetchUserApiTokenExitCode;
use Modules\User\Enums\NameSearchEnum;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('NameSearchEnum splits a full name at the first separator', function (): void {
    $fullName = Str::of('Mario Rossi');

    Assert::assertSame('Mario', NameSearchEnum::Name->applyTo($fullName, ' ')->toString());
    Assert::assertSame('Rossi', NameSearchEnum::Surname->applyTo($fullName, ' ')->toString());
});

test('NameSearchEnum keeps the legacy Stringable method names as backed values', function (NameSearchEnum $case, string $value): void {
    Assert::assertSame($value, $case->value);
    Assert::assertSame($case, NameSearchEnum::from($value));
    // Il valore e' il nome di un metodo di Stringable: deve esistere davvero.
    Assert::assertTrue(method_exists(Stringable::class, $case->value));
})->with([
    'Name' => [NameSearchEnum::Name, 'before'],
    'Surname' => [NameSearchEnum::Surname, 'after'],
]);

test('FetchUserApiTokenExitCode exposes distinct non-zero exit codes', function (): void {
    $codes = array_map(static fn (FetchUserApiTokenExitCode $case): int => $case->value, FetchUserApiTokenExitCode::cases());

    Assert::assertNotContains(0, $codes);
    Assert::assertSame(array_values(array_unique($codes)), $codes);
});

// Codici d'uscita letti da script e CI: valori stabili, verificati in andata e ritorno.
test('FetchUserApiTokenExitCode keeps its exit code values', function (FetchUserApiTokenExitCode $case, int $value): void {
    Assert::assertSame($value, $case->value);
    Assert::assertSame($case, FetchUserApiTokenExitCode::from($value));
})->with([
    'InvalidEnvironment' => [FetchUserApiTokenExitCode::InvalidEnvironment, 1],
    'UserNotFound' => [FetchUserApiTokenExitCode::UserNotFound, 2],
]);
