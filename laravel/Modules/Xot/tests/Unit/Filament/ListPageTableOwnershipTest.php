<?php

declare(strict_types=1);

use Modules\Xot\Tests\TestCase;

uses(TestCase::class)->group('no-db');

test('reconciled list pages do not declare table configuration hooks', function (): void {
    $paths = [
        'Gdpr/Consent/Consents',
        'Gdpr/Event/Events',
        'Gdpr/Profile/Profiles',
        'Gdpr/Treatment/Treatments',
        'Job/JobsWaiting/JobsWaiting',
        'Quaeris/QuestionChart/QuestionCharts',
    ];

    foreach ($paths as $path) {
        [$module, $resource, $plural] = explode('/', $path);
        $file = base_path("Modules/{$module}/app/Filament/Resources/{$resource}Resource/Pages/List{$plural}.php");
        $source = \Safe\file_get_contents($file);
        expect($source)->not->toMatch('/function\s+get(?:Grid)?Table(?:Columns|Filters|Actions|BulkActions|HeaderActions)\s*\(/');
    }
});
