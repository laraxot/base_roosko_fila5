<?php

declare(strict_types=1);

use function Safe\file_get_contents;

/*
 * ADR Xot 0043 — entry point export riusabile; compone Merge.
 */

it('GetEffective e usato dai canali export ListRecords', function (): void {
    $base = dirname(__DIR__, 3).'/app';
    $xls = file_get_contents($base.'/Filament/Actions/Header/ExportXlsAction.php');
    $lazy = file_get_contents($base.'/Filament/Actions/Header/ExportXlsLazyAction.php');
    $native = file_get_contents($base.'/Filament/Actions/XotBaseExportAction.php');
    $exporter = file_get_contents($base.'/Exports/XotBaseExporter.php');
    $effective = file_get_contents($base.'/Actions/Export/GetEffectiveTableFiltersAction.php');

    expect($xls)->toContain('GetEffectiveTableFiltersAction')
        ->and($lazy)->toContain('GetEffectiveTableFiltersAction')
        ->and($native)->toContain('GetEffectiveTableFiltersAction')
        ->and($exporter)->toContain('GetEffectiveTableFiltersAction')
        ->and($effective)->toContain('MergeListTableFilterStateAction');
});
