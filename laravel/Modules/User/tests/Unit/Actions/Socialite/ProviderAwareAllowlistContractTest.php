<?php

declare(strict_types=1);

use function Safe\file_get_contents;

test('Socialite callback passes the provider into the allowlist decision', function (): void {
    $source = file_get_contents(dirname(__DIR__, 4).'/app/Actions/Socialite/ProcessCallbackAction.php');

    expect($source)->not->toBeFalse()
        ->and($source)->toContain('execute($oauthUser, $provider)');
});

test('allowlist and user decision actions accept an optional provider', function (): void {
    $allowlist = file_get_contents(dirname(__DIR__, 4).'/app/Actions/Socialite/GetDomainAllowListAction.php');
    $decision = file_get_contents(dirname(__DIR__, 4).'/app/Actions/Socialite/IsUserAllowedAction.php');

    expect($allowlist)->not->toBeFalse()
        ->and($allowlist)->toContain('execute(?string $provider = null)')
        ->and($decision)->not->toBeFalse()
        ->and($decision)->toContain('execute(SocialiteUserContract $user, ?string $provider = null)');
});
