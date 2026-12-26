<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\Push;

use InvalidArgumentException;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Spatie\QueueableAction\QueueableAction;

use function Safe\json_encode;

/**
 * Invia subito una notifica push via Firebase Cloud Messaging v1 (kreait/laravel-firebase).
 *
 * Al contrario di `SendPushToPlatformAction` (FCM legacy, APNS/WebPush simulati) l'esito e'
 * quello reale di Firebase: token non valido, progetto non configurato ecc. risalgono.
 *
 * @contract docs/contracts/send-firebase-push-now-action.md
 */
class SendFirebasePushNowAction
{
    use QueueableAction;

    /**
     * @param  array<string, mixed>  $data  payload `data` (i valori diventano stringhe)
     * @return array{token: string, response: array<array-key, mixed>}
     *
     * @throws InvalidArgumentException token, titolo o testo vuoti
     */
    public function execute(
        string $token,
        string $title,
        string $body,
        array $data = [],
        ?string $imageUrl = null,
        bool $highPriority = true,
    ): array {
        if (trim($token) === '') {
            throw new InvalidArgumentException('Token del dispositivo mancante.');
        }
        if (trim($title) === '' || trim($body) === '') {
            throw new InvalidArgumentException('Titolo e testo sono obbligatori.');
        }

        /** @var array<non-empty-string, string> $payload */
        $payload = [];
        foreach ($data as $key => $value) {
            if ($key !== '') {
                $payload[$key] = is_scalar($value) ? (string) $value : json_encode($value);
            }
        }

        $message = CloudMessage::new()
            ->withToken($token)
            ->withNotification(Notification::create($title, $body, $imageUrl !== '' ? $imageUrl : null))
            ->withData($payload);
        if ($highPriority) {
            $message = $message->withHighestPossiblePriority();
        }

        $messaging = app(Messaging::class);

        return ['token' => $token, 'response' => $messaging->send($message)];
    }
}
