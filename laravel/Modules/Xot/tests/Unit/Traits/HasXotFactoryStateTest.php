<?php

declare(strict_types=1);

use Modules\Xot\Models\Module;
use Modules\Xot\Tests\XotBaseTestCase;
use PHPUnit\Framework\Assert;

uses(XotBaseTestCase::class);

/*
 * HasXotFactory::factory($count, $state): il primo argomento puo' essere il numero di record, lo stato
 * (array a chiavi stringa) o una callable di stato, come in HasFactory di Laravel. Dal 10/12 l'array si
 * controlla prima della callable (Xot story 0192): questi casi provano che gli usi validi non cambiano
 * e che un array a chiavi intere, compreso un array callable, viene rifiutato in modo esplicito.
 * Module e' un modello Sushi e raw() non scrive niente: il test non tocca il database.
 */

test('a number as first argument sets how many records the factory makes', function (): void {
    $rows = Module::factory(3)->raw();

    Assert::assertCount(3, $rows);
});

test('a string-keyed array as first argument is the state', function (): void {
    $row = Module::factory(['name' => 'probe-state'])->raw();

    Assert::assertSame('probe-state', $row['name']);
});

test('a closure as first argument is a state callable', function (): void {
    $row = Module::factory(fn (): array => ['name' => 'probe-closure'])->raw();

    Assert::assertSame('probe-closure', $row['name']);
});

test('the second argument is the state when the first is a number', function (): void {
    $rows = Module::factory(2, ['name' => 'probe-second'])->raw();

    Assert::assertCount(2, $rows);
    Assert::assertSame(['probe-second', 'probe-second'], array_column($rows, 'name'));
});

test('an array with integer keys is rejected, a callable array included', function (string $case): void {
    $state = $case === 'list' ? ['probe-list'] : [new ArrayObject, 'count'];

    // Input volutamente fuori dal contratto di factory(): una chiamata diretta non passerebbe
    // PHPStan, ReflectionMethod lo consegna com'e'.
    (new ReflectionMethod(Module::class, 'factory'))->invoke(null, $state);
})->with(['list', 'callable array'])->throws(InvalidArgumentException::class, 'Factory state keys must be strings.');
