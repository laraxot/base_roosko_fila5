<?php

declare(strict_types=1);

use Modules\User\Actions\Auth\AssessMfaEnrollmentComplianceAction;

/* #329 (M25 T01): audit enrollment MFA, account sintetici, nessun segreto. */

it('segnala solo attivi obbligati non arruolati, senza dati personali', function (): void {
    $r = (new AssessMfaEnrollmentComplianceAction)->execute([
        ['id' => 1, 'roles' => ['admin'], 'active' => true, 'mfa_enabled' => true],
        ['id' => 2, 'roles' => ['admin'], 'active' => true, 'mfa_enabled' => false],
        ['id' => 3, 'roles' => ['admin'], 'active' => false, 'mfa_enabled' => false],
        ['id' => 4, 'roles' => ['viewer'], 'active' => true, 'mfa_enabled' => false],
        ['id' => 5, 'roles' => ['admin'], 'active' => true],
    ], ['admin']);

    expect($r['status'])->toBe('blocked')
        ->and($r['blockers'])->toContain('mfa_enrollment_missing')
        ->and($r['required_count'])->toBe(3)
        ->and($r['compliant_count'])->toBe(1)
        ->and($r['non_compliant_ids'])->toBe([2, 5]);
});

it('fail-closed senza policy dichiarata e conforme quando tutti arruolati', function (): void {
    $action = new AssessMfaEnrollmentComplianceAction;

    expect($action->execute([], null)['blockers'])->toContain('mfa_required_roles_not_declared');
    expect($action->execute([], [])['status'])->toBe('blocked');

    $ok = $action->execute([
        ['id' => 'u-1', 'roles' => ['admin'], 'active' => true, 'mfa_enabled' => true],
    ], ['admin']);
    expect($ok['status'])->toBe('compliant')->and($ok['non_compliant_ids'])->toBe([]);
});

it('fail-closed su ruoli/stato non dichiarati e account duplicati, mai conforme in silenzio (#329 round4)', function (): void {
    $action = new AssessMfaEnrollmentComplianceAction;
    $malformedRoles = $action->execute([
        ['id' => 1, 'roles' => 'admin', 'active' => true, 'mfa_enabled' => false],
    ], ['admin']);
    expect($malformedRoles['status'])->toBe('blocked')
        ->and($malformedRoles['blockers'])->toContain('mfa_account_roles_not_declared:0');

    $undeclaredActive = $action->execute([
        ['id' => 1, 'roles' => ['admin'], 'mfa_enabled' => false],
    ], ['admin']);
    expect($undeclaredActive['status'])->toBe('blocked')
        ->and($undeclaredActive['blockers'])->toContain('mfa_account_active_not_declared:0');

    $duplicated = $action->execute([
        ['id' => 1, 'roles' => ['admin'], 'active' => true, 'mfa_enabled' => true],
        ['id' => '1', 'roles' => ['admin'], 'active' => true, 'mfa_enabled' => true],
    ], ['admin']);
    expect($duplicated['status'])->toBe('blocked')
        ->and($duplicated['blockers'])->toContain('mfa_account_duplicated:1')
        ->and($duplicated['required_count'])->toBe(1);
});

it('censimento vuoto e segreti nelle righe non risultano conformi (#329 round5)', function (): void {
    $action = new AssessMfaEnrollmentComplianceAction;

    expect($action->execute([], ['admin'])['status'])->toBe('blocked')
        ->and($action->execute([], ['admin'])['blockers'])->toContain('mfa_accounts_not_declared');

    $secret = $action->execute([
        ['id' => 1, 'roles' => ['admin'], 'active' => true, 'mfa_enabled' => true, 'totp_secret' => 'x'],
    ], ['admin']);
    expect($secret['status'])->toBe('blocked')
        ->and($secret['blockers'])->toContain('mfa_secret_material_not_accepted:0');
});
