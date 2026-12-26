<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures\Filament\Resources;

use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Filament\Traits\ReturnsToListRow;
use Override;

/**
 * Resource con l'URL dell'elenco fisso, per provare ReturnsToListRow senza un pannello registrato: il trait chiede
 * `getUrl('index')` alla resource della pagina.
 *
 * @see ReturnsToListRow
 */
final class ReturnToRowProbeResource extends ProbeResource
{
    /**
     * {@inheritDoc}
     *
     * Firma di Filament (CanGenerateUrls::getUrl): i parametri non servono, l'URL dell'elenco e' fisso.
     *
     * @param  array<mixed>  $parameters
     */
    #[Override]
    public static function getUrl(
        ?string $name = null,
        array $parameters = [],
        bool $isAbsolute = true,
        ?string $panel = null,
        ?Model $tenant = null,
        bool $shouldGuessMissingParameters = false,
        ?string $configuration = null,
    ): string {
        return '/admin/probes';
    }
}
