<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\SMS;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use Modules\Notify\Datas\SmsData;
use Modules\Notify\Emails\SpatieEmail;
use Modules\Notify\Enums\SmsDriverEnum;
use Modules\Notify\Factories\SmsActionFactory;
use Spatie\QueueableAction\QueueableAction;

/**
 * Invia subito (senza coda) un SMS con il driver scelto: testo libero oppure `sms_template` di un
 * MailTemplate (spatie/laravel-database-mail-templates), come fa `RecordNotification::toSms()`.
 *
 * @contract docs/contracts/send-sms-now-action.md
 */
class SendSmsNowAction
{
    use QueueableAction;

    public function __construct(private readonly SmsActionFactory $factory)
    {
    }

    /**
     * @param  array<string, mixed>  $data  dati extra per i placeholder del template
     * @return array{driver: string, recipient: string, body: string, response: array<string, mixed>}
     *
     * @throws InvalidArgumentException destinatario vuoto, corpo vuoto, template senza record
     */
    public function execute(
        string $recipient,
        ?SmsDriverEnum $driver = null,
        string $body = '',
        ?string $from = null,
        ?Model $record = null,
        ?string $templateSlug = null,
        array $data = [],
    ): array {
        if (trim($recipient) === '') {
            throw new InvalidArgumentException('Destinatario mancante.');
        }

        if ($templateSlug !== null && $templateSlug !== '') {
            if ($record === null) {
                throw new InvalidArgumentException('Un template SMS richiede il record per i placeholder.');
            }
            $email = (new SpatieEmail($record, $templateSlug))->mergeData($data);
            $body = $email->buildSms();
            $from = ($from !== null && $from !== '') ? $from : $email->buildSmsFrom();
        }

        if (trim($body) === '') {
            throw new InvalidArgumentException(
                $templateSlug ? sprintf('Il template [%s] non ha un sms_template.', $templateSlug) : 'Testo SMS mancante.',
            );
        }

        $driver ??= SmsDriverEnum::getDefault();
        $smsData = SmsData::from(array_filter([
            'recipient' => $recipient,
            'body' => $body,
            'from' => $from,
        ], static fn (?string $value): bool => $value !== null && $value !== ''));

        return [
            'driver' => $driver->value,
            'recipient' => $recipient,
            'body' => $body,
            'response' => $this->factory->create($driver->value)->execute($smsData),
        ];
    }
}
