<?php

declare(strict_types=1);

use function Safe\file_get_contents;

/*
 * ADR Xot 0044 — contratto misto documentato e stub allineato.
 */

it('ADR 0044 getxlsfields-mixed-contract esiste con sezioni MADR', function (): void {
    $path = dirname(__DIR__, 3).'/docs/adr/0044-getxlsfields-mixed-contract.md';
    $source = file_get_contents($path);

    expect($source)->toContain('## Context and Problem Statement')
        ->and($source)->toContain('## Decision Drivers')
        ->and($source)->toContain('## Considered Options')
        ->and($source)->toContain('## Decision Outcome')
        ->and($source)->toContain('array<int|string, string>')
        ->and($source)->toContain('ratings_by_id');
});

it('ResourceWithXlsFieldsStub usa formato misto int e string key', function (): void {
    $source = file_get_contents(dirname(__DIR__).'/Exports/ResourceWithXlsFieldsStub.php');

    expect($source)->toContain("'id'")
        ->and($source)->toContain('=>')
        ->and($source)->toContain('function getXlsFields');
});

it('CollectionExport distingue chiave stringa (label) e intera (path)', function (): void {
    $source = file_get_contents(dirname(__DIR__, 3).'/app/Exports/CollectionExport.php');

    expect($source)->toContain('is_string($key)')
        ->and($source)->toContain('data_get($row, $path)');
});
