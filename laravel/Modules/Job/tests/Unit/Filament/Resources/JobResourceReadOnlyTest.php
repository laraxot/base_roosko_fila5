<?php

declare(strict_types=1);

use Modules\Job\Filament\Resources\JobResource;
use Modules\Job\Tests\TestCase;

uses(TestCase::class);

/*
 * ADR docs/adr/0002-jobs-table-read-only-in-admin.md: la tabella jobs la scrive la coda, non una persona.
 * Una pagina create/edit registrata nella risorsa riaprirebbe la scrittura a mano del payload.
 */
it('registers only the list page on JobResource, never create, edit or board', function (): void {
    // L'ADR elenca ancora `board`, ma BoardJobs non esiste piu' e getPages()
    // registra solo `index`: l'attesa corretta e' ['index'] (vedi "Stato attuale"
    // di docs/adr/0002-jobs-table-read-only-in-admin.md).
    expect(array_keys(JobResource::getPages()))->toEqualCanonicalizing(['index']);
});
