<?php

declare(strict_types=1);

use Modules\Lang\Tests\TestCase;

uses(TestCase::class);

/*
 * Il titolo «Crea :label» della creazione dei file di traduzione usciva «Crea Translation File»:
 * l'etichetta del modello era «Missing Label» (#114).
 */
it('names the translation file model in both languages', function (): void {
    expect(trans('lang::translation_file.label', [], 'it'))->toBe('File di traduzione')
        ->and(trans('lang::translation_file.label', [], 'en'))->toBe('Translation file');
});
