<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Notify\Actions\ChannelInbox\ReceiveEmailInboundWebhookAction;
use Modules\Notify\Actions\ChannelInbox\ReceiveMetaWhatsAppWebhookAction;
use Modules\Notify\Actions\ChannelInbox\ReceiveYCloudWhatsAppWebhookAction;
use Modules\Notify\Actions\ChannelInbox\VerifyWhatsAppWebhookAction;
use Modules\Notify\Actions\Mail\Mailjet\HandleMailjetEventsAction;
use Modules\Notify\Actions\Mail\ProcessInboundMailAction;

Route::post('/inbound/{provider}/{token}', [ProcessInboundMailAction::class, '__invoke'])
    ->name('notify.inbound');

// Esiti delle email da Mailjet (consegnata, rimbalzata, spam, ...). Docs: Modules/Notify/docs/email/mailjet.md
Route::post('/notify/mailjet/events/{token}', [HandleMailjetEventsAction::class, '__invoke'])
    ->name('notify.mailjet.events');

// Inbox unificata WhatsApp/Email (migrata da iTER7, canali dentro
// Notify): webhook firmati Meta Cloud, YCloud ed email AI.
// Ingressi macchina come Actions invocabili instradate direttamente, come ProcessInboundMailAction.
// Niente Http/Controllers in Laraxot (back office Filament, front office Folio+Volt).
// Firma fail-closed: senza secret in config ospite, 403.
Route::middleware(['throttle:120,1'])->prefix('webhooks')->group(function (): void {
    Route::get('/whatsapp/meta', [VerifyWhatsAppWebhookAction::class, '__invoke'])
        ->name('notify.webhooks.whatsapp.verify');
    Route::post('/whatsapp/meta', [ReceiveMetaWhatsAppWebhookAction::class, '__invoke'])
        ->name('notify.webhooks.whatsapp.meta');
    Route::post('/whatsapp/ycloud', [ReceiveYCloudWhatsAppWebhookAction::class, '__invoke'])
        ->name('notify.webhooks.whatsapp.ycloud');
    Route::post('/email-ai/inbound', [ReceiveEmailInboundWebhookAction::class, '__invoke'])
        ->name('notify.webhooks.email-ai.inbound');
});
