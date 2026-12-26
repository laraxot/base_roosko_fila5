<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Forms\Components;

use Filament\Forms\Components\TextInput;
use Modules\Notify\Enums\ContactTypeEnum;
use Modules\Xot\Filament\Schemas\Components\XotBaseSection;

// use Squire\Models\Country;

/**
 * Reusable contact form section backed by Notify contact types.
 *
 * @see docs/wiki/reference/raccolta-funzionalita.md#notification-channels-implementation-b940b0b8cc
 */
class ContactSection extends XotBaseSection
{
    protected bool $disableLiveUpdates = false;

    protected function setUp(): void
    {
        parent::setUp();
        $this->schema(fn (): array => $this->getFormSchema());
        $this->columns(2);
    }

    /**
     * @return array<int|string, TextInput>
     */
    protected function getFormSchema(): array
    {
        return ContactTypeEnum::PHONE->getFormSchema();
    }

    /*
     * public function saveRelationships(): void
     * {
     *
     * $state = $this->getState();
     * $record = $this->getRecord();
     * $relationship = $record->{$this->getRelationship()}();
     *
     * if (null === $relationship) {
     * return;
     * }
     * if ($address = $relationship->first()) {
     * $address->update($state);
     * } else {
     * $relationship->updateOrCreate($state);
     * }
     *
     * $record->touch();
     * }
     */
}
