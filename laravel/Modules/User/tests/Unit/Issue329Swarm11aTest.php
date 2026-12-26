<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Modules\User\Actions\Auth\AssessMfaEnrollmentComplianceAction;
use Modules\User\Tests\TestCase;

use function Safe\file_put_contents;
use function Safe\json_encode;
use function Safe\tempnam;
use function Safe\unlink;

uses(TestCase::class);

/* #329 swarm11-a: ruoli case-insensitive, segnaposto, segreti, caller. */

test('ruolo Admin non esenta da policy admin e segnaposto non e policy (#329 swarm11-a)', function (): void {
    $action = new AssessMfaEnrollmentComplianceAction;
    $result = $action->execute([
        ['id' => 1, 'roles' => ['Admin'], 'active' => true, 'mfa_enabled' => false],
    ], ['admin']);
    expect($result['status'])->toBe('blocked')
        ->and($result['non_compliant_ids'])->toBe([1]);
    expect($action->execute([], ['TODO'])['blockers'])->toContain('mfa_required_roles_not_declared');
    $secret = $action->execute([
        ['id' => 2, 'roles' => ['viewer'], 'active' => true, 'mfa_enabled' => true, 'totp_seed' => 'x'],
    ], ['admin']);
    expect($secret['blockers'])->toContain('mfa_secret_material_not_accepted:0');
    $badRole = $action->execute([
        ['id' => 3, 'roles' => [42], 'active' => true, 'mfa_enabled' => true],
    ], ['admin']);
    expect($badRole['blockers'])->toContain('mfa_account_roles_not_declared:0');
});

test('comando MFA enrollment runtime exit 0/2 (#329 swarm11-a)', function (): void {
    $path = tempnam(sys_get_temp_dir(), 'swarm11a-329-');
    file_put_contents($path, (string) json_encode([
        'accounts' => [['id' => 'u-1', 'roles' => ['admin'], 'active' => true, 'mfa_enabled' => true]],
        'required_roles' => ['admin'],
    ]));
    try {
        expect(Artisan::call('user:mfa-enrollment-check', ['file' => $path]))->toBe(0)
            ->and(Artisan::output())->toContain('"status":"compliant"');
        expect(Artisan::call('user:mfa-enrollment-check', ['file' => '/nonexistent/329.json']))->toBe(1);
    } finally {
        unlink($path);
    }
});
