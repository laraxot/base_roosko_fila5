<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Panel;
use Modules\Notify\Enums\MailerEnum;
use Modules\Notify\Filament\Clusters\Test\Concerns\RedirectsToCanonicalPage;

/**
 * Unificata in SendEmail (mailer `ses` preselezionato): il vecchio URL resta valido e reindirizza.
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
class SendAwsEmailPage extends SendEmail
{
    use RedirectsToCanonicalPage;

    public static function getSlug(?Panel $panel = null): string
    {
        return 'send-aws-email-page';
    }

    public static function canonicalUrl(): string
    {
        return SendEmail::getUrl(['mailer' => MailerEnum::SES->value]);
    }
}
