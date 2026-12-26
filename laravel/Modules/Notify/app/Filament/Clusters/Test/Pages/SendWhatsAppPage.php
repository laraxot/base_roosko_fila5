<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Modules\Notify\Filament\Clusters\Test\Concerns\RedirectsToCanonicalPage;

/**
 * Unificata in SendWhatsApp (driver da WhatsAppDriverEnum): il vecchio URL resta valido e reindirizza.
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
class SendWhatsAppPage extends SendWhatsApp
{
    use RedirectsToCanonicalPage;

    public static function canonicalUrl(): string
    {
        return SendWhatsApp::getUrl([]);
    }
}
