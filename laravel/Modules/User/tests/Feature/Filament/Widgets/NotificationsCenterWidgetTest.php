<?php

declare(strict_types=1);
use Modules\User\Filament\Widgets\Auth\NotificationsCenterWidget;
use Modules\User\Tests\TestCase;
use Modules\Xot\Actions\View\GetViewByClassAction;
use PHPUnit\Framework\Assert;

use function Pest\Laravel\get;

uses(TestCase::class);

it('redirects guests from notifiche page', function (): void {
    skipUnlessFrontOfficePage('area-personale');
    // Pagina CMS `area-personale/notifiche` (config/local/<progetto>/database/content/pages), middleware `auth`.
    $response = get('/it/area-personale/notifiche');

    $response->assertRedirect();
});

it('derives the notifications center widget view from its class', function (): void {
    // Nessuna `$view` dichiarata: la vista e' quella della convenzione (ADR Xot 0050).
    $view = app(GetViewByClassAction::class)->execute(NotificationsCenterWidget::class);

    Assert::assertSame('user::filament.widgets.auth.notifications-center', $view);
});
