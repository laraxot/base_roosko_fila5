<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;

/**
 * Behaviour: ActivityServiceProvider must not call Folio::path (Cms owns mounts).
 * Existing: ActivityServiceProviderTest.php (name/extends only).
 * User: «aggiungere Folio::path in ActivityServiceProvider.php e' sbagliato».
 *
 * @see laravel/Modules/Activity/docs/stories/0030-folio-routing-centralization.story.md
 */
test('activity service provider source does not mount Folio paths', function (): void {
    $path = dirname(__DIR__, 3).'/app/Providers/ActivityServiceProvider.php';
    Assert::assertFileExists($path);

    $contents = (string) file_get_contents($path);

    Assert::assertStringNotContainsString('use Laravel\\Folio\\Folio', $contents);
    Assert::assertStringNotContainsString('Folio::path(', $contents);
});
