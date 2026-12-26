<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\WhatsApp;

use InvalidArgumentException;
use Modules\Notify\Datas\WhatsAppData;
use Modules\Notify\Enums\WhatsAppDriverEnum;
use Modules\Notify\Factories\WhatsAppActionFactory;
use Spatie\QueueableAction\QueueableAction;

/**
 * Invia subito (senza coda) un messaggio WhatsApp con il driver scelto e ritorna la risposta del provider.
 *
 * @contract docs/contracts/send-whats-app-now-action.md
 */
class SendWhatsAppNowAction
{
    use QueueableAction;

    public function __construct(private readonly WhatsAppActionFactory $factory)
    {
    }

    /**
     * @return array{driver: string, recipient: string, response: array<string, mixed>}
     *
     * @throws InvalidArgumentException destinatario o testo vuoti
     */
    public function execute(string $recipient, string $body, ?WhatsAppDriverEnum $driver = null, ?string $from = null): array
    {
        if (trim($recipient) === '') {
            throw new InvalidArgumentException('Destinatario mancante.');
        }
        if (trim($body) === '') {
            throw new InvalidArgumentException('Testo mancante.');
        }

        $driver ??= WhatsAppDriverEnum::getDefault();

        return [
            'driver' => $driver->value,
            'recipient' => $recipient,
            'response' => $this->factory->create($driver)->execute(new WhatsAppData(
                recipient: $recipient,
                body: $body,
                from: $from !== '' ? $from : null,
            )),
        ];
    }
}
