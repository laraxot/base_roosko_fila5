<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Mockery\MockInterface;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Filament\Resources\LogResource;
use Modules\Xot\Models\Log;
use Modules\Xot\Models\Policies\LogPolicy;
use Modules\Xot\Tests\XotBaseTestCase;
use Nwidart\Modules\Facades\Module;

use function Safe\getmypid;

// Nessun accesso al database: XotBaseTestCase basta e non apre transazioni.
uses(XotBaseTestCase::class)->group('no-db');

/*
 * ADR Xot 0073 (module_quaeris_fila5#49): la pagina canonica dei log e'
 * Activity\Filament\Pages\LogViewer; la risorsa Xot resta per gli host senza
 * Activity, ma in sola lettura e fuori dal menu dove Activity c'e'.
 */

test('la risorsa Log non ha pagine di scrittura', function (): void {
    expect(array_keys(LogResource::getPages()))->toBe(['index', 'view']);
});

test('la voce di menu Log e nascosta dove Activity e abilitata', function (): void {
    $activityEnabled = Module::find('Activity')?->isEnabled() === true
        && class_exists('Modules\\Activity\\Filament\\Pages\\LogViewer');

    expect(LogResource::shouldRegisterNavigation())->toBe(! $activityEnabled);
});

test('la policy Log nega le scritture anche a chi ha i permessi', function (): void {
    /** @var UserContract&MockInterface $user */
    $user = Mockery::mock(UserContract::class);
    $user->shouldReceive('hasRole')->with('super-admin')->andReturnFalse();
    $user->shouldReceive('hasPermissionTo')->andReturnTrue();
    // D58 #49: col default super_admin_only il solo permesso non basta
    // piu' sulla superficie duplicata; qui si prova il modo esplicito.
    config(['activity.log_viewer.access' => 'super_admin_or_permission']);

    $policy = new LogPolicy;
    $log = new Log;

    expect($policy->viewAny($user))->toBeTrue()
        ->and($policy->view($user, $log))->toBeTrue()
        ->and($policy->create($user))->toBeFalse()
        ->and($policy->update($user, $log))->toBeFalse()
        ->and($policy->delete($user, $log))->toBeFalse()
        ->and($policy->restore($user, $log))->toBeFalse()
        ->and($policy->forceDelete($user, $log))->toBeFalse();
});

test('il contenuto del log non esce da storage/logs', function (): void {
    $log = new Log;
    $log->id = '../../.env';

    expect($log->getFileContent())->toBe('');

    $log->id = 'file-che-non-esiste-49';
    expect($log->getFileContent())->toBe('');
});

test('il contenuto del log e la coda, mai il file intero', function (): void {
    File::ensureDirectoryExists(storage_path('logs'));
    $name = 'test-log-resource-49-'.getmypid();
    $path = storage_path('logs/'.$name.'.log');
    File::put($path, str_repeat("riga vecchia\n", 30000)."ULTIMA RIGA\n");

    try {
        $log = new Log;
        $log->id = $name;
        $content = $log->getFileContent();

        expect(strlen($content))->toBeLessThanOrEqual(262144)
            ->and($content)->toEndWith("ULTIMA RIGA\n");
    } finally {
        File::delete($path);
    }
});

test('il contenuto del log Xot e mascherato come nella pagina Activity, mai grezzo', function (): void {
    File::ensureDirectoryExists(storage_path('logs'));
    $name = 'test-log-resource-mask-49-'.getmypid();
    $path = storage_path('logs/'.$name.'.log');
    File::put($path, "contatto mario.rossi@example.com access_token=fake-xot-token tel 333 123 4567\n");

    try {
        $log = new Log;
        $log->id = $name;
        $content = $log->getFileContent();

        expect($content)->not->toContain('mario.rossi@example.com')
            ->not->toContain('fake-xot-token')
            ->not->toContain('333 123 4567')
            ->toContain('[masked-email]');
    } finally {
        File::delete($path);
    }
});
