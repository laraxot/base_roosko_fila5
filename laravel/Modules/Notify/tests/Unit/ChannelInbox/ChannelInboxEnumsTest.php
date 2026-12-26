<?php

declare(strict_types=1);

use Modules\Notify\Enums\ChannelConversationStatusEnum;
use Modules\Notify\Enums\ChannelMessageDirectionEnum;
use Modules\Notify\Enums\ChannelMessageProcessingStatusEnum;
use Modules\Notify\Enums\ChannelProposalStatusEnum;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('channel inbox enum codes match the migrated iTER7 statuses', function (): void {
    Assert::assertSame(
        ['open', 'needs_review', 'processed', 'closed'],
        array_column(ChannelConversationStatusEnum::cases(), 'value'),
    );
    Assert::assertSame(
        ['inbound', 'outbound'],
        array_column(ChannelMessageDirectionEnum::cases(), 'value'),
    );
    Assert::assertSame(
        ['pending', 'processing', 'processed', 'needs_review', 'failed'],
        array_column(ChannelMessageProcessingStatusEnum::cases(), 'value'),
    );
    Assert::assertSame(
        ['pending', 'approved', 'rejected', 'executed', 'failed'],
        array_column(ChannelProposalStatusEnum::cases(), 'value'),
    );
});

test('channel inbox enum labels come from translations, never fix keys', function (): void {
    app()->setLocale('it');
    Assert::assertSame('Da controllare', ChannelConversationStatusEnum::NeedsReview->getLabel());
    Assert::assertSame('Da approvare', ChannelProposalStatusEnum::Pending->getLabel());
    Assert::assertSame('Ricevuto', ChannelMessageDirectionEnum::Inbound->getLabel());
    Assert::assertSame('warning', ChannelProposalStatusEnum::Pending->getColor());
    Assert::assertSame('heroicon-o-hand-raised', ChannelProposalStatusEnum::Pending->getIcon());

    app()->setLocale('en');
    Assert::assertSame('Pending approval', ChannelProposalStatusEnum::Pending->getLabel());

    foreach ([
        ChannelConversationStatusEnum::cases(),
        ChannelMessageDirectionEnum::cases(),
        ChannelMessageProcessingStatusEnum::cases(),
        ChannelProposalStatusEnum::cases(),
    ] as $cases) {
        foreach ($cases as $case) {
            Assert::assertStringStartsNotWith('fix:', (string) $case->getLabel());
            Assert::assertStringStartsNotWith('fix:', (string) $case->getColor());
            Assert::assertStringStartsNotWith('fix:', (string) $case->getIcon());
        }
    }
});
