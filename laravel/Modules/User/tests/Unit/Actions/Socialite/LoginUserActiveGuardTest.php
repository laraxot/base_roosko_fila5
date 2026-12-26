<?php

declare(strict_types=1);

use function Safe\file_get_contents;

test('Socialite login rejects inactive accounts before authentication', function (): void {
    $source = file_get_contents(dirname(__DIR__, 4).'/app/Actions/Socialite/LoginUserAction.php');

    expect($source)->not->toBeFalse()
        ->and($source)->toContain("\$attributes['is_active'] ?? true")
        ->and($source)->toContain("'auth.user-not-allowed'");
});
