<?php

declare(strict_types=1);

namespace Modules\Xot\Datas;

/**
 * L'esito della lettura integrale di un dump estratto, prima che una riga arrivi al database.
 *
 * REQ-34 della gara Viveracqua (module_quaeris_fila5#169). `bytes` sono i byte di SQL leggibili:
 * per un dump gzip sono quelli decompressi, ed e' il numero che si confronta con la dimensione
 * dichiarata dall'archivio.
 */
final readonly class BackupDumpCheckData
{
    public function __construct(
        public int $bytes,
        public ?string $problem = null,
    ) {}

    public function isValid(): bool
    {
        return $this->problem === null && $this->bytes > 0;
    }
}
