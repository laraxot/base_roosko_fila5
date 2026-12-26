<?php

declare(strict_types=1);

use Modules\Activity\Actions\Audit\GetAuditChainHeadByRowsAction;

/*
 * quaeris-tv/base_quaeris_fila5#327 (art. 8.1 lettera d): la catena rende evidente l'alterazione di un registro.
 * Funzione pura: nessuna applicazione e nessun database, righe sintetiche senza dati personali.
 */

const AUDIT_CHAIN_TEST_KEY = 'chiave-di-prova-sintetica-0123456789ab';

/**
 * @return list<array<string, mixed>>
 */
function auditChainSyntheticRows(int $exportedRows = 120): array
{
    return [
        ['id' => 1, 'log_name' => 'default', 'event' => 'login', 'causer_id' => 7, 'properties' => ['ip_scope' => 'a', 'outcome' => 'ok']],
        ['id' => 2, 'log_name' => 'default', 'event' => 'export', 'causer_id' => 7, 'properties' => ['resource' => 'contacts', 'rows' => $exportedRows]],
        ['id' => 3, 'log_name' => 'default', 'event' => 'admin', 'causer_id' => 9, 'properties' => ['action' => 'role_change']],
    ];
}

test('returns the row count and a deterministic head for ordered rows', function (): void {
    $action = new GetAuditChainHeadByRowsAction;

    $first = $action->execute(auditChainSyntheticRows(), AUDIT_CHAIN_TEST_KEY);
    $second = $action->execute(auditChainSyntheticRows(), AUDIT_CHAIN_TEST_KEY);

    expect($first['ready'])->toBeTrue()
        ->and($first['count'])->toBe(3)
        ->and($first['blockers'])->toBe([])
        ->and($first['intact'])->toBeNull()
        ->and($first['head'])->toBeString()->toHaveLength(64)
        ->and($second['head'])->toBe($first['head']);
});

test('reports an altered row inside the anchored stretch as not intact', function (): void {
    $action = new GetAuditChainHeadByRowsAction;
    $anchorSource = $action->execute(auditChainSyntheticRows(), AUDIT_CHAIN_TEST_KEY);
    $anchor = ['count' => $anchorSource['count'], 'head' => (string) $anchorSource['head']];

    $result = $action->execute(auditChainSyntheticRows(1), AUDIT_CHAIN_TEST_KEY, $anchor);

    expect($result['ready'])->toBeTrue()
        ->and($result['intact'])->toBeFalse();
});

test('reports a deleted row as not intact because fewer rows than anchored remain', function (): void {
    $action = new GetAuditChainHeadByRowsAction;
    $anchorSource = $action->execute(auditChainSyntheticRows(), AUDIT_CHAIN_TEST_KEY);
    $anchor = ['count' => $anchorSource['count'], 'head' => (string) $anchorSource['head']];
    $rows = auditChainSyntheticRows();
    unset($rows[2]);

    $result = $action->execute(array_values($rows), AUDIT_CHAIN_TEST_KEY, $anchor);

    expect($result['intact'])->toBeFalse();
});

test('reports a deleted row in the middle as not intact even when the count is restored by an insert', function (): void {
    $action = new GetAuditChainHeadByRowsAction;
    $anchorSource = $action->execute(auditChainSyntheticRows(), AUDIT_CHAIN_TEST_KEY);
    $anchor = ['count' => $anchorSource['count'], 'head' => (string) $anchorSource['head']];
    $rows = auditChainSyntheticRows();
    unset($rows[1]);
    $rows[] = ['id' => 4, 'log_name' => 'default', 'event' => 'login', 'causer_id' => 7, 'properties' => []];

    $result = $action->execute(array_values($rows), AUDIT_CHAIN_TEST_KEY, $anchor);

    expect($result['intact'])->toBeFalse();
});

test('keeps the anchor valid when rows are appended after it', function (): void {
    $action = new GetAuditChainHeadByRowsAction;
    $anchorSource = $action->execute(auditChainSyntheticRows(), AUDIT_CHAIN_TEST_KEY);
    $anchor = ['count' => $anchorSource['count'], 'head' => (string) $anchorSource['head']];
    $grown = [...auditChainSyntheticRows(), ['id' => 4, 'log_name' => 'default', 'event' => 'export', 'causer_id' => 9, 'properties' => []]];

    $result = $action->execute($grown, AUDIT_CHAIN_TEST_KEY, $anchor);

    expect($result['intact'])->toBeTrue()
        ->and($result['count'])->toBe(4)
        ->and($result['head'])->not->toBe($anchor['head']);
});

test('gives another head under another key so the chain cannot be recomputed without the key', function (): void {
    $action = new GetAuditChainHeadByRowsAction;

    $one = $action->execute(auditChainSyntheticRows(), AUDIT_CHAIN_TEST_KEY);
    $other = $action->execute(auditChainSyntheticRows(), 'un-altra-chiave-sintetica-0123456789');

    expect($other['head'])->not->toBe($one['head']);
});

test('ignores the order of object keys but not the order of list items', function (): void {
    $action = new GetAuditChainHeadByRowsAction;
    $reordered = auditChainSyntheticRows();
    $reordered[0]['properties'] = ['outcome' => 'ok', 'ip_scope' => 'a'];
    $listA = [['id' => 1, 'properties' => ['steps' => ['x', 'y']]]];
    $listB = [['id' => 1, 'properties' => ['steps' => ['y', 'x']]]];

    expect($action->execute($reordered, AUDIT_CHAIN_TEST_KEY)['head'])
        ->toBe($action->execute(auditChainSyntheticRows(), AUDIT_CHAIN_TEST_KEY)['head'])
        ->and($action->execute($listA, AUDIT_CHAIN_TEST_KEY)['head'])
        ->not->toBe($action->execute($listB, AUDIT_CHAIN_TEST_KEY)['head']);
});

test('refuses to compute without a key of at least 32 characters', function (): void {
    $action = new GetAuditChainHeadByRowsAction;

    $result = $action->execute(auditChainSyntheticRows(), 'troppo-corta');

    expect($result)->toBe(['ready' => false, 'count' => 0, 'head' => null, 'intact' => null, 'blockers' => ['key_missing_or_short']]);
});

test('refuses a malformed anchor instead of reading it as intact', function (): void {
    $action = new GetAuditChainHeadByRowsAction;

    $result = $action->execute(auditChainSyntheticRows(), AUDIT_CHAIN_TEST_KEY, ['count' => 0, 'head' => '']);

    expect($result['ready'])->toBeFalse()
        ->and($result['blockers'])->toBe(['anchor_malformed']);
});

test('refuses rows that are out of order or without an integer id', function (): void {
    $action = new GetAuditChainHeadByRowsAction;
    $outOfOrder = [['id' => 2, 'event' => 'a'], ['id' => 1, 'event' => 'b']];
    $withoutId = [['event' => 'a']];

    expect($action->execute($outOfOrder, AUDIT_CHAIN_TEST_KEY)['blockers'])->toBe(['rows_not_in_increasing_id_order'])
        ->and($action->execute($withoutId, AUDIT_CHAIN_TEST_KEY)['blockers'])->toBe(['row_without_integer_id']);
});

test('an empty registry is ready with count zero and an anchor against it is not intact', function (): void {
    $action = new GetAuditChainHeadByRowsAction;

    $empty = $action->execute([], AUDIT_CHAIN_TEST_KEY);
    $anchored = $action->execute([], AUDIT_CHAIN_TEST_KEY, ['count' => 3, 'head' => str_repeat('a', 64)]);

    expect($empty['ready'])->toBeTrue()
        ->and($empty['count'])->toBe(0)
        ->and($anchored['intact'])->toBeFalse();
});
