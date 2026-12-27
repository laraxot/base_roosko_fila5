<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\Filament;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Role;
use Modules\Xot\Filament\Pages\MainDashboard;
use Modules\Xot\Tests\TestCase;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

use function Pest\Laravel\actingAs;

uses(TestCase::class);

// Chi non ha ruoli riceve 403 dal pannello: senza moduli ci arriva il super-admin.
beforeEach(function (): void {
    $user = UserFactory::new()->createOne();
    // Il ruolo non c'e' su un database di test appena migrato: lo si crea, come fa il seeder dei ruoli.
    $user->assignRole(Role::query()->firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']));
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

    // Componente e non richiesta HTTP: con l'MFA obbligatoria del progetto il middleware porterebbe prima al set-up del codice.
    Livewire::test(MainDashboard::class)->assertRedirect('/'.app()->getLocale());
});
