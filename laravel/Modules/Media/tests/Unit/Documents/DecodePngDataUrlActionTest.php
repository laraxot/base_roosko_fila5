<?php

declare(strict_types=1);

use Modules\Media\Actions\Documents\DecodePngDataUrlAction;
use Modules\Media\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\base64_decode;

uses(TestCase::class);

/*
 * Canvas firma/schizzo migrato da iTER7: validazione PNG stretta.
 */

test('valid png data url decodes to binary', function (): void {
    // PNG 1x1 trasparente.
    $png = base64_decode(
        'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII=',
        true,
    );

    $decoded = (new DecodePngDataUrlAction)->execute(
        'data:image/png;base64,'.base64_encode($png),
    );

    Assert::assertSame($png, $decoded);
});

test('non png, bad base64 and oversize are rejected', function (): void {
    $action = new DecodePngDataUrlAction;

    foreach ([
        'data:image/jpeg;base64,'.base64_encode('x'),
        'data:image/png;base64,!!!non-base64!!!',
        'data:image/png;base64,'.base64_encode('non un png'),
    ] as $invalid) {
        try {
            $action->execute($invalid);
            Assert::fail('Data URL non valido accettato: '.$invalid);
        } catch (InvalidArgumentException $exception) {
            Assert::assertNotSame('', $exception->getMessage());
        }
    }

    $png = "\x89PNG\r\n\x1a\n".str_repeat('a', 100);
    try {
        $action->execute('data:image/png;base64,'.base64_encode($png), maxBytes: 16);
        Assert::fail('PNG troppo grande accettato.');
    } catch (InvalidArgumentException $exception) {
        Assert::assertNotSame('', $exception->getMessage());
    }
});
