<?php

declare(strict_types=1);

namespace Modules\Notify\Factories;

use Exception;
use Modules\Notify\Contracts\TelegramProviderActionContract;
use Modules\Notify\Enums\TelegramDriverEnum;
use Webmozart\Assert\Assert;

/**
 * Risolve l'Action del driver Telegram da `TelegramDriverEnum::actionClass()` (unica mappa).
 *
 * Prima il nome classe era costruito per convenzione da `config('telegram.default')`: chiave
 * sbagliata (il default sta in `notify.telegram.default`) e driver dell'enum senza Action.
 *
 * @see ../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 * @see Modules/Xot/docs/adr/0046-contracts-suffix-contract-not-interface.md
 */
final class TelegramActionFactory
{
    /**
     * @throws Exception driver fuori da TelegramDriverEnum
     */
    public function create(TelegramDriverEnum|string|null $driver = null): TelegramProviderActionContract
    {
        $enum = match (true) {
            $driver instanceof TelegramDriverEnum => $driver,
            $driver === null => TelegramDriverEnum::getDefault(),
            default => TelegramDriverEnum::tryFrom(strtolower($driver)),
        };

        if ($enum === null) {
            throw new Exception(sprintf(
                'Unsupported Telegram driver [%s]. Driver disponibili: %s.',
                is_string($driver) ? $driver : '?',
                implode(', ', array_column(TelegramDriverEnum::cases(), 'value')),
            ));
        }

        $instance = app($enum->actionClass());
        Assert::isInstanceOf($instance, TelegramProviderActionContract::class);

        return $instance;
    }
}
