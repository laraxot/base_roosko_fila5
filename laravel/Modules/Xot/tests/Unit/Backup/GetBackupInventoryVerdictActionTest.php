<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Backup;

use DateTimeImmutable;
use DateTimeZone;
use Modules\Xot\Actions\Backup\GetBackupInventoryVerdictAction;
use Safe\DateTimeImmutable as SafeDateTimeImmutable;

/*
 * quaeris-tv/base_quaeris_fila5#1189: backup giornaliero conservato 24 mesi,
 * cifrato in UE, immutabile, inventario completo. Azione pura su inventario
 * dichiarato, date e regioni inventate.
 */

function sla1189At(string $when): DateTimeImmutable
{
    return new SafeDateTimeImmutable($when, new DateTimeZone('Europe/Rome'));
}

/**
 * Un backup al giorno alle 01:45, estremi inclusi.
 *
 * @return list<array{id: string, created_at: ?DateTimeImmutable, region: ?string, encrypted: ?bool, immutable: ?bool, checksum: ?string, size_bytes: ?int, storage_domain: ?string}>
 */
function sla1189Daily(string $from, string $until): array
{
    $entries = [];
    $cursor = sla1189At($from.' 01:45');
    $last = sla1189At($until.' 01:45');
    while ($cursor->getTimestamp() <= $last->getTimestamp()) {
        $entries[] = [
            'id' => 'backup-'.$cursor->format('Y-m-d'),
            'created_at' => $cursor,
            'region' => 'eu-test-1',
            'encrypted' => true,
            'immutable' => true,
            'checksum' => 'checksum-'.$cursor->format('Y-m-d'),
            'size_bytes' => 1024,
            'storage_domain' => 'dominio-a',
        ];
        $cursor = $cursor->modify('+1 day');
    }

    return $entries;
}

test('24 mesi completi: conservazione provata, niente cancellabile', function (): void {
    $result = (new GetBackupInventoryVerdictAction)->execute(
        sla1189At('2027-06-15 10:00'),
        'Europe/Rome',
        sla1189At('2025-01-01 00:00'),
        sla1189Daily('2025-06-15', '2027-06-15'),
        ['eu-test-1'],
        1,
    );

    expect($result['ok'])->toBeTrue()
        ->and($result['retention_24_months_proven'])->toBeTrue()
        ->and($result['missing_days'])->toBe([])
        ->and($result['deletion_eligible_ids'])->toBe([])
        ->and($result['retention_cutoff']?->format('Y-m-d'))->toBe('2025-06-15');
});

test('un giorno mancante rompe cadenza e conservazione', function (): void {
    $entries = array_values(array_filter(
        sla1189Daily('2027-06-01', '2027-06-15'),
        static fn (array $entry): bool => $entry['id'] !== 'backup-2027-06-10',
    ));

    $result = (new GetBackupInventoryVerdictAction)->execute(
        sla1189At('2027-06-15 10:00'),
        'Europe/Rome',
        sla1189At('2027-06-01 00:00'),
        $entries,
        ['eu-test-1'],
        1,
    );

    expect($result['ok'])->toBeFalse()
        ->and($result['missing_days'])->toBe(['2027-06-10'])
        ->and($result['retention_24_months_proven'])->toBeFalse();
});

test('servizio giovane completo: ok ma 24 mesi non ancora provati', function (): void {
    $result = (new GetBackupInventoryVerdictAction)->execute(
        sla1189At('2027-06-15 10:00'),
        'Europe/Rome',
        sla1189At('2027-06-01 00:00'),
        sla1189Daily('2027-06-01', '2027-06-15'),
        ['eu-test-1'],
        1,
    );

    expect($result['ok'])->toBeTrue()
        ->and($result['retention_24_months_proven'])->toBeFalse();
});

test('backup non cifrato, non immutabile o fuori regione UE approvata', function (): void {
    /** @var list<array{id: string, created_at: ?DateTimeImmutable, region: ?string, encrypted: ?bool, immutable: ?bool, checksum: ?string, size_bytes: ?int, storage_domain: ?string}> $entries */
    $entries = sla1189Daily('2027-06-01', '2027-06-15');
    $entries[14] = [...$entries[14], 'encrypted' => false];
    $entries[13] = [...$entries[13], 'immutable' => null];
    $entries[12] = [...$entries[12], 'region' => 'fuori-ue-1'];

    $result = (new GetBackupInventoryVerdictAction)->execute(
        sla1189At('2027-06-15 10:00'),
        'Europe/Rome',
        sla1189At('2027-06-01 00:00'),
        $entries,
        ['eu-test-1'],
        1,
    );

    expect($result['ok'])->toBeFalse()
        ->and($result['problems'])->toHaveCount(3);
});

test('regioni approvate non configurate e ultimo backup vecchio: fail-closed', function (): void {
    $noRegions = (new GetBackupInventoryVerdictAction)->execute(
        sla1189At('2027-06-15 10:00'),
        'Europe/Rome',
        sla1189At('2027-06-01 00:00'),
        sla1189Daily('2027-06-01', '2027-06-15'),
        null,
        1,
    );
    $stale = (new GetBackupInventoryVerdictAction)->execute(
        sla1189At('2027-06-15 10:00'),
        'Europe/Rome',
        sla1189At('2027-06-01 00:00'),
        sla1189Daily('2027-06-01', '2027-06-13'),
        ['eu-test-1'],
        1,
    );

    expect($noRegions['ok'])->toBeFalse()
        ->and($stale['ok'])->toBeFalse()
        ->and($stale['missing_days'])->toBe(['2027-06-14']);
});

test('oltre 24 mesi: elencato cancellabile, non copertura', function (): void {
    $entries = sla1189Daily('2025-06-15', '2027-06-15');
    $entries[] = [
        'id' => 'backup-2025-06-14',
        'created_at' => sla1189At('2025-06-14 01:45'),
        'region' => 'eu-test-1',
        'encrypted' => true,
        'immutable' => true,
        'checksum' => 'checksum-2025-06-14',
        'size_bytes' => 1024,
        'storage_domain' => 'dominio-a',
    ];

    $result = (new GetBackupInventoryVerdictAction)->execute(
        sla1189At('2027-06-15 10:00'),
        'Europe/Rome',
        sla1189At('2025-01-01 00:00'),
        $entries,
        ['eu-test-1'],
        1,
    );

    expect($result['ok'])->toBeTrue()
        ->and($result['deletion_eligible_ids'])->toBe(['backup-2025-06-14']);
});

test('inventario incompleto: checksum, dimensione, dominio, duplicati e copie non dichiarate bloccano', function (): void {
    /** @var list<array{id: string, created_at: ?DateTimeImmutable, region: ?string, encrypted: ?bool, immutable: ?bool, checksum: ?string, size_bytes: ?int, storage_domain: ?string}> $entries */
    $entries = sla1189Daily('2027-06-01', '2027-06-15');
    $entries[14] = [...$entries[14], 'checksum' => null];
    $entries[13] = [...$entries[13], 'size_bytes' => 0];
    $entries[12] = [...$entries[12], 'storage_domain' => null];
    $entries[] = $entries[11];

    $result = (new GetBackupInventoryVerdictAction)->execute(
        sla1189At('2027-06-15 10:00'),
        'Europe/Rome',
        sla1189At('2027-06-01 00:00'),
        $entries,
        ['eu-test-1'],
        null,
    );

    expect($result['ok'])->toBeFalse()
        ->and(implode(' ', $result['problems']))->toContain('senza checksum')
        ->and(implode(' ', $result['problems']))->toContain('senza dimensione positiva')
        ->and(implode(' ', $result['problems']))->toContain('senza dominio di guasto')
        ->and(implode(' ', $result['problems']))->toContain('duplicato')
        ->and(implode(' ', $result['problems']))->toContain('copie in domini di guasto distinti');
});

test('checksum ridatato in altro giorno non prova il backup giornaliero (#1189 onda G2)', function (): void {
    $entries = sla1189Daily('2027-06-01', '2027-06-15');
    $entries[14] = [...$entries[14], 'checksum' => $entries[13]['checksum']];
    $result = (new GetBackupInventoryVerdictAction)->execute(
        sla1189At('2027-06-15 10:00'), 'Europe/Rome', sla1189At('2027-06-01 00:00'),
        $entries, ['eu-test-1'], 1,
    );
    expect($result['ok'])->toBeFalse()
        ->and(implode(' ', $result['problems']))->toContain('copia ridatata');
});
