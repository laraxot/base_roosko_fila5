<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\OauthClient;
use Modules\User\Models\PasswordReset;
use Modules\User\Models\Profile;
use Modules\User\Models\SocialiteUser;
use Modules\User\Models\TeamUser;
use Modules\User\Models\TenantUser;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * QA avversaria #76: le policy User vuote ereditano viewAny=false, ma Filament considera
 * consentita un'abilita' il cui metodo manca sulla policy. Senza view/create/update/delete
 * dichiarati, un utente del pannello senza ruoli poteva aprire per URL diretto le pagine
 * view/edit/create di OauthClient, TenantUser, TeamUser, SocialiteUser, PasswordReset,
 * Profile (lista negata, singolo record consentito: escalation).
 * Qui si interroga Filament stesso (get_authorization_response), non solo Gate.
 */

beforeEach(function (): void {
    config(['activitylog.enabled' => false]);
});

test('empty user policies deny single-record abilities through filament authorization', function (string $modelClass): void {
    $user = UserFactory::new()->createOne(['email' => 'policy.'.uniqid().'@example.com']);
    $this->actingAs($user);

    /** @var Model $record */
    $record = new $modelClass;

    foreach (['view', 'create', 'update', 'delete', 'restore', 'forceDelete'] as $ability) {
        $response = Filament\get_authorization_response($ability, $record);
        Assert::assertTrue(
            $response->denied(),
            $modelClass.' ability '.$ability.' must be denied for a user without roles',
        );
        Assert::assertFalse(Gate::forUser($user)->allows($ability, $record));
    }
})->with([
    OauthClient::class,
    TenantUser::class,
    TeamUser::class,
    SocialiteUser::class,
    PasswordReset::class,
    Profile::class,
]);
