<?php

declare(strict_types=1);

use Modules\Xot\Actions\Export\MergeListTableFilterStateAction;

use function Safe\file_get_contents;

/*
 * Unit puro — ADR Xot 0042. Senza Livewire: identity.
 */

it('senza Livewire restituisce tableFilters invariati', function (): void {
    $filters = ['anno_valutatore' => ['anno' => 2026]];
    $out = app(MergeListTableFilterStateAction::class)->execute($filters, null);

    expect($out)->toBe($filters);
});

it('GetEffective compone Merge (entry point export)', function (): void {
    $effective = file_get_contents(
        dirname(__DIR__, 3).'/app/Actions/Export/GetEffectiveTableFiltersAction.php'
    );

    expect($effective)->toContain('MergeListTableFilterStateAction');
});

it('withQueryAnni senza query lascia i filtri invariati', function (): void {
    $filters = ['anno_valutatore' => ['anno' => 2026]];
    expect(MergeListTableFilterStateAction::withQueryAnni($filters, null))->toBe($filters);
});

it('anno riconosce i path noti incluso _export_anni', function (): void {
    expect(MergeListTableFilterStateAction::anno(['anno_valutatore' => ['anno' => '2026']]))->toBe('2026')
        ->and(MergeListTableFilterStateAction::anno([]))->toBeNull();
});
