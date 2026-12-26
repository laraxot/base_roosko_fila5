<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Support;

/**
 * Valore restituito da una classe `App\` dell'host, il cui tipo cambia da un host all'altro: tipizzato dove la classe
 * esiste (`TrustHosts::hosts(): array<int, string|null>`), sconosciuto a PHPStan dove la classe manca.
 *
 * Un metodo con parametro `mixed` va bene in entrambi i casi. `Arr::wrap()` non risolve il suo template TValue quando
 * la classe manca; una closure invocata subito viene specializzata sul valore passato e, dove la classe e' tipizzata,
 * il suo `is_array()` diventa un controllo ridondante. Il `mixed` qui e' il confine con l'host (ADR Xot 0015).
 *
 * @see Modules/Xot/tests/Unit/HostApp/AppMiddlewareTest.php
 * @see Modules/Xot/tests/Unit/HostApp/FeatureFlagsTest.php
 * @see Modules/Xot/docs/adr/0015-mixed-solo-come-ultima-spiaggia.md
 */
final class HostAppValue
{
    /**
     * @return array<array-key, mixed>
     */
    public static function toArray(mixed $value): array
    {
        return is_array($value) ? $value : [$value];
    }
}
