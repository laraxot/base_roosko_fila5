<?php

declare(strict_types=1);

namespace Modules\User\Tests\Feature\Passport;

use Laravel\Passport\Client;
use Laravel\Passport\ClientRepository;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\openssl_pkey_export;
use function Safe\openssl_pkey_get_details;
use function Safe\openssl_pkey_new;

uses(TestCase::class);

/*
 * Chiavi RSA usa e getta in memoria: il test non dipende da `passport:keys` né scrive in storage/
 * (in un'installazione senza chiavi il token endpoint rispondeva 500 "Invalid key supplied").
 */
beforeEach(function (): void {
    // Safe\openssl_*: un errore di openssl lancia un'eccezione invece di restituire false
    $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
    openssl_pkey_export($key, $private);
    $details = openssl_pkey_get_details($key);
    config([
        'passport.private_key' => $private,
        'passport.public_key' => $details['key'],
    ]);
});

/**
 * @return array{client: Client, secret: string}
 */
function createPassportClient(): array
{
    $repository = app(ClientRepository::class);

    $client = $repository->createClientCredentialsGrantClient('Flow Test Client');

    $secret = $client->plainSecret ?? $client->getAttribute('secret');
    if (! is_string($secret)) {
        Assert::fail('Passport client secret is not a string.');
    }

    return [
        'client' => $client,
        'secret' => $secret,
    ];
}

test('client credentials grant returns token', function (): void {
    /* @var TestCase $this */
    ['client' => $client, 'secret' => $secret] = createPassportClient();

    $response = $this->post('/oauth/token', [
        'grant_type' => 'client_credentials',
        'client_id' => $client->id,
        'client_secret' => $secret,
        'scope' => '',
    ]);

    $response->assertOk()
        ->assertJsonStructure(['token_type', 'expires_in', 'access_token'])
        ->assertJsonPath('token_type', 'Bearer');
});

test('client credentials can be associated to a specific user', function (): void {
    /* @var TestCase $this */
    ['client' => $client] = createPassportClient();
    $user = UserFactory::new()->createOne();

    $ownerId = $user->getKey();
    if (! is_int($ownerId) && ! is_string($ownerId)) {
        Assert::fail('User key is neither int nor string.');
    }

    $client->owner()->associate($user);
    $client->forceFill([
        'user_id' => $ownerId,
        'owner_id' => (string) $ownerId,
        'owner_type' => User::class,
    ]);
    $client->save();
    $client->refresh();

    Assert::assertNotNull($client->owner);
    Assert::assertTrue($client->owner->is($user));
    Assert::assertSame($user->getKey(), $client->getAttribute('user_id'));
});
