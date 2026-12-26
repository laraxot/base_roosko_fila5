<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\Filament;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Modules\User\Database\Factories\UserFactory;
use Modules\Xot\Filament\Pages\MainDashboard;
use Modules\Xot\Tests\TestCase;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

uses(TestCase::class);

// Chi non ha ruoli riceve 403 dal pannello: senza moduli ci arriva il super-admin.
beforeEach(function (): void {
    $user = UserFactory::new()->createOne();
    $user->assignRole('super-admin');
    actingAs($user);
});

test('senza moduli e senza home pubblica si resta sulla dashboard con una spiegazione', function (): void {
    try {
        Route::getRoutes()->match(Request::create('/'.app()->getLocale()));
        $this->markTestSkipped('Il progetto espone la home pubblica /{lingua}.');
    } catch (NotFoundHttpException) {
        // Nessuna home pubblica: e' il caso da provare.
    }

    $page = Livewire::test(MainDashboard::class);
    $page->assertOk();
    $page->assertSee(__('xot::main_dashboard.sections.no_modules.description'));
});

test('senza moduli si va alla home pubblica quando il progetto la espone', function (): void {
    Route::get('/{lang}', static fn (): string => 'home');

    get(route('filament.admin.pages.dashboard'))->assertRedirect('/'.app()->getLocale());
});
