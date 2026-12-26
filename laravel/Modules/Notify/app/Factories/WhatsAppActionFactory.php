<?php

declare(strict_types=1);

namespace Modules\Notify\Factories;

use Exception;
use Modules\Notify\Contracts\WhatsAppProviderActionContract;
use Modules\Notify\Enums\WhatsAppDriverEnum;
use Webmozart\Assert\Assert;

/**
 * Risolve l'Action del driver WhatsApp da `WhatsAppDriverEnum::actionClass()` (unica mappa).
 *
 * Prima il nome classe era costruito per convenzione da `config('whatsapp.default')`: chiave
 * sbagliata (il default sta in `notify.whatsapp.default`) e driver dell'enum senza Action.
 *
 * @see ../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 * @see Modules/Xot/docs/adr/0046-contracts-suffix-contract-not-interface.md
 */
final class WhatsAppActionFactory
{
    /**
     * @throws Exception driver fuori da WhatsAppDriverEnum
     */
    public function create(WhatsAppDriverEnum|string|null $driver = null): WhatsAppProviderActionContract
    {
        $enum = match (true) {
            $driver instanceof WhatsAppDriverEnum => $driver,
            $driver === null => WhatsAppDriverEnum::getDefault(),
            default => WhatsAppDriverEnum::tryFrom(strtolower($driver)),
        };

        if ($enum === null) {
            throw new Exception(sprintf(
                'Unsupported WhatsApp driver [%s]. Driver disponibili: %s.',
                is_string($driver) ? $driver : '?',
                implode(', ', array_column(WhatsAppDriverEnum::cases(), 'value')),
            ));
        }

        $instance = app($enum->actionClass());
        Assert::isInstanceOf($instance, WhatsAppProviderActionContract::class);

        return $instance;
    }
}
