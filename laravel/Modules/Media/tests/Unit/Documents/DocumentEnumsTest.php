<?php

declare(strict_types=1);

use Modules\Media\Enums\DocumentKindEnum;
use Modules\Media\Enums\DocumentSyncStatusEnum;
use Modules\Media\Enums\SignatureStatusEnum;
use Modules\Media\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('document kind codes cover photo sketch document signature', function (): void {
    Assert::assertSame(
        ['photo', 'sketch', 'document', 'signature', 'receipt', 'report', 'other'],
        array_column(DocumentKindEnum::cases(), 'value'),
    );
    Assert::assertSame(['pending', 'signed', 'declined', 'expired', 'revoked'], array_column(SignatureStatusEnum::cases(), 'value'));
    Assert::assertSame(
        ['synced', 'pending_sync', 'sync_failed'],
        array_column(DocumentSyncStatusEnum::cases(), 'value'),
    );
});

test('document enum labels come from translations, never fix keys', function (): void {
    app()->setLocale('it');
    Assert::assertSame('Foto', DocumentKindEnum::Photo->getLabel());
    Assert::assertSame('Schizzo', DocumentKindEnum::Sketch->getLabel());
    Assert::assertSame('Da sincronizzare', DocumentSyncStatusEnum::PendingSync->getLabel());
    Assert::assertSame('Firmato', SignatureStatusEnum::Signed->getLabel());

    app()->setLocale('en');
    Assert::assertSame('Sketch', DocumentKindEnum::Sketch->getLabel());
    Assert::assertSame('Pending sync', DocumentSyncStatusEnum::PendingSync->getLabel());

    foreach ([DocumentKindEnum::cases(), DocumentSyncStatusEnum::cases(), SignatureStatusEnum::cases()] as $cases) {
        foreach ($cases as $case) {
            Assert::assertStringStartsNotWith('fix:', (string) $case->getLabel());
            Assert::assertStringStartsNotWith('fix:', (string) $case->getColor());
            Assert::assertStringStartsNotWith('fix:', (string) $case->getIcon());
        }
    }
});
