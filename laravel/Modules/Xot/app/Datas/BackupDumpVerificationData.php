<?php

declare(strict_types=1);

namespace Modules\Xot\Datas;

use Spatie\LaravelData\Data;

/**
 * Esito della verifica di integrita' di un dump estratto (module_quaeris_fila5#169).
 *
 * Per un dump gzip la verifica confronta byte decompressi e CRC32 con la firma negli ultimi
 * otto byte del file. Per un dump in chiaro non c'e' niente da confrontare: il campo note lo
 * dice invece di fingere un controllo.
 *
 * @phpstan-consistent-constructor
 */
final class BackupDumpVerificationData extends Data
{
    /**
     * @phpstan-consistent-constructor
     */
    public function __construct(
        public readonly bool $verified,
        public readonly int $decompressedBytes,
        public readonly string $note,
    ) {}
}
