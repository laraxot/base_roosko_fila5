<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Modules\Xot\Models\Traits\HasUuid;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

it('assigns a secondary UUID on creation without changing an existing UUID or primary key', function (): void {
    $record = new class extends Model
    {
        use HasUuid;

        public function dispatchCreating(): void
        {
            $this->fireModelEvent('creating');
        }
    };

    $record->setAttribute('id', 42);
    $record->dispatchCreating();
    $uuid = $record->getAttribute('uuid');

    Assert::assertIsString($uuid);
    Assert::assertTrue(Str::isUuid($uuid));
    Assert::assertSame('string', $record->getCasts()['uuid']);
    Assert::assertSame(42, $record->getKey());

    $record->dispatchCreating();
    Assert::assertSame($uuid, $record->getAttribute('uuid'));
});
