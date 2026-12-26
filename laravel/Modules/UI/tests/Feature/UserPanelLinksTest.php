<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Feature;

use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Auth\GenericUser;
use Illuminate\Support\Facades\Blade;
use Modules\UI\Actions\Panel\ListUserPanelLinksAction;
use Modules\UI\Datas\PanelLinkData;
use Modules\UI\Tests\TestCase;

use function Safe\parse_url;

uses(TestCase::class)->group('no-ui-db');

/** Utente di prova: entra solo nei pannelli indicati, senza toccare il database. */
function panelUser(string ...$allowedPanelIds): GenericUser
{
    return new class(array_values($allowedPanelIds)) extends GenericUser implements FilamentUser
    {
        /** @param  list<string>  $allowed */
        public function __construct(private readonly array $allowed)
        {
            parent::__construct(['id' => 1]);
        }

        public function canAccessPanel(Panel $panel): bool
        {
            return in_array($panel->getId(), $this->allowed, true);
        }
    };
}

/** @return array<string, string> percorso di ogni pannello registrato, per id */
function panelPaths(): array
{
    return array_map(static fn (Panel $panel): string => $panel->getPath(), Filament::getPanels());
}

/** @return array<int, string> */
function linkIds(?GenericUser $user): array
{
    return array_map(
        static fn (PanelLinkData $link): string => $link->id,
        app(ListUserPanelLinksAction::class)->execute($user),
    );
}

it('returns no panel links for a guest', function (): void {
    expect(app(ListUserPanelLinksAction::class)->execute(null))->toBe([]);
});

it('lists only the panels the user can access with the main admin panel first', function (): void {
    $registered = array_keys(Filament::getPanels());
    $allowed = array_values(array_intersect($registered, ['trade::admin', 'job::admin', 'admin']));

    expect($allowed)->not->toBe([]);

    $ids = linkIds(panelUser(...$allowed));

    expect($ids)->toHaveCount(count($allowed));
    expect(array_diff($ids, $allowed))->toBe([]);
    expect($ids[0])->toBe(in_array('admin', $allowed, true) ? 'admin' : $ids[0]);
});

it('never offers a panel the user cannot enter', function (): void {
    expect(linkIds(panelUser()))->toBe([]);
    expect(linkIds(panelUser('panel-that-does-not-exist')))->toBe([]);
});

it('builds urls from the request path and not from a fixed host', function (): void {
    $allowed = array_values(array_intersect(array_keys(Filament::getPanels()), ['trade::admin', 'admin']));
    $links = app(ListUserPanelLinksAction::class)->execute(panelUser(...$allowed));

    $paths = panelPaths();

    expect($links)->not->toBe([]);

    foreach ($links as $link) {
        expect(parse_url($link->url, PHP_URL_PATH))->toBe('/'.$paths[$link->id]);
    }
});

it('does not trust a user that is not a FilamentUser outside the local environment', function (): void {
    $plainUser = new GenericUser(['id' => 2]);

    expect(app()->environment('local'))->toBeFalse();
    expect(app(ListUserPanelLinksAction::class)->execute($plainUser))->toBe([]);
});

it('renders the panel links in the user menu component', function (): void {
    $allowed = array_values(array_intersect(array_keys(Filament::getPanels()), ['trade::admin', 'admin']));
    $this->actingAs(panelUser(...$allowed));

    $html = Blade::render('<x-ui.user-panel-links />');

    expect($html)->toContain(__('ui::auth.user_dropdown.panels'));

    $paths = panelPaths();

    foreach ($allowed as $id) {
        expect($html)->toContain('href="'.url($paths[$id]).'"');
    }
});

it('renders nothing for a guest in the user menu component', function (): void {
    expect(trim(Blade::render('<x-ui.user-panel-links />')))->toBe('');
});
