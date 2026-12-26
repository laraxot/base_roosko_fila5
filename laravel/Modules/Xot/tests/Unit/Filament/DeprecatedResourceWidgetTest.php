<?php

declare(strict_types=1);

use Livewire\Attributes\Locked;
use Modules\Xot\Filament\Widgets\DeprecatedResourceWidget;

/*
 * Avviso "deprecato, utilizzare …": destinazione bloccata (il client non la cambia) e nessun pulsante se la
 * risorsa indicata non e' una Resource. Test puro.
 *
 * @see Modules/Xot/docs/widgets/deprecated-resource-widget.md
 */

it('la risorsa di destinazione e bloccata', function (): void {
    $attributes = (new ReflectionProperty(DeprecatedResourceWidget::class, 'replacementResource'))->getAttributes(Locked::class);

    expect($attributes)->toHaveCount(1);
});

it('senza una Resource valida non mostra il pulsante', function (): void {
    expect(DeprecatedResourceWidget::urlFor('https://esempio.invalid'))->toBeNull()
        ->and(DeprecatedResourceWidget::labelFor(stdClass::class))->toBe('');
});
