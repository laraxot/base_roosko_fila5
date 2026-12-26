<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Fixtures;

use Modules\Notify\Datas\SmsData;
use Modules\Notify\Factories\SmsActionFactory;
use Modules\Notify\Models\Contracts\SmsActionContract;

/**
 * SMS del cluster Test (#424): invio sincrono col driver scelto, nessun gateway reale (factory finta).
 */
final class SendSmsNowFakeFactory extends SmsActionFactory
{
    /** @var list<array{driver: string|null, sms: SmsData}> */
    public array $sent = [];

    public function create(?string $driver = null): SmsActionContract
    {
        $factory = $this;

        return new class($factory, $driver) implements SmsActionContract
        {
            public function __construct(private SendSmsNowFakeFactory $factory, private ?string $driver) {}

            public function execute(SmsData $smsData): array
            {
                $this->factory->sent[] = ['driver' => $this->driver, 'sms' => $smsData];

                return ['status_code' => 200, 'status_txt' => 'OK'];
            }
        };
    }
}
