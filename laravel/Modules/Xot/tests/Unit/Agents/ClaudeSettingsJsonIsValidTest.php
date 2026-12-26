<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Agents;

use Webmozart\Assert\Assert;

use function Safe\file_get_contents;
use function Safe\json_decode;
use function Safe\preg_match;
use function Safe\preg_match_all;

/*
 * `.claude` (e gli altri `.<harness>`) e' un symlink a `bashscripts/ai/.agents`: un marker di
 * conflitto in settings.json fa scartare a Claude Code tutta la config ("Invalid or malformed
 * JSON") — caso reale 2026-12-16, story Xot 0243,
 * ADR bashscripts/docs/adr/committed-conflict-markers-sync-guard.md.
 */

$settingsPath = dirname(__DIR__, 6).'/.claude/settings.json';

test('.claude/settings.json non contiene marker di conflitto', function () use ($settingsPath): void {
    $raw = file_get_contents($settingsPath);

    expect(preg_match('/^(<{7,}|={7,}|>{7,})( |$)/m', $raw))->toBe(0);
});

test('.claude/settings.json e\' JSON valido con hooks come oggetto', function () use ($settingsPath): void {
    $settings = json_decode(file_get_contents($settingsPath), true);

    expect($settings)->toBeArray();
    Assert::isArray($settings);
    expect($settings)->toHaveKey('hooks')
        ->and($settings['hooks'])->toBeArray();
});

test('gli script hook sotto bashscripts/ citati in settings.json esistono', function () use ($settingsPath): void {
    $raw = file_get_contents($settingsPath);
    preg_match_all('#\$CLAUDE_PROJECT_DIR/(bashscripts/[A-Za-z0-9_./-]+)#', $raw, $matches);
    $root = dirname($settingsPath, 2);

    foreach ($matches[1] as $relative) {
        expect(is_file($root.'/'.$relative))->toBeTrue("hook mancante: {$relative}");
    }
});
