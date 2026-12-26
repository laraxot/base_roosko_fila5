<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use Mockery;
use Modules\Tenant\Actions\GetTenantNameAction;
use Modules\Xot\Actions\Health\BackupConfigurationCheck;
use Modules\Xot\Actions\Health\GetHealthChecksAction;
use Modules\Xot\Tests\TestCase;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;
use Spatie\Health\Enums\Status;
use Webmozart\Assert\Assert;

use function Safe\file_put_contents;
use function Safe\getmypid;
use function Safe\mkdir;
use function Safe\rmdir;
use function Safe\symlink;
use function Safe\unlink;

uses(TestCase::class);

// Nomi come stringa: spatie/laravel-backup e' opzionale, il controllo legge solo la configurazione.
const BACKUP_MAXIMUM_AGE_CHECK = 'Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\MaximumAgeInDays';
const BACKUP_MAXIMUM_STORAGE_CHECK = 'Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\MaximumStorageInMegabytes';

/*
 * module_quaeris_fila5#73 (REQ-31/32): il backup puo' riuscire ed essere configurato male (stesso
 * server, archivio in chiaro, allarmi a un indirizzo segnaposto). Il controllo legge solo la
 * configurazione: nessun disco, nessun database.
 */

/**
 * Una configurazione di produzione corretta, da cui ogni test toglie una cosa.
 */
function backupHealthyProduction(): void
{
    // Valori `*-di-esercizio`, non `*-di-prova`: dal D180 `prova` e' un segnaposto come `test` e `collaudo`, e la
    // configurazione sana del test risultava tutta da sostituire (password DB, bucket, chiavi, archivio).
    // Cluster BD: una sorgente inesistente e' un problema, quindi la
    // fixture crea public/uploads (in produzione la crea l'applicazione).
    if (! is_dir(public_path('uploads'))) {
        mkdir(public_path('uploads'), 0777, true);
    }
    backupResolveTenant('it/quaeris');
    app()->detectEnvironment(static fn (): string => 'production');
    config([
        // Reset completo: i sabotaggi dei giri precedenti non devono inquinare
        // la configurazione sana dei test successivi (ordine-indipendente).
        'backup.backup.name' => 'quaeris',
        'backup.backup.source.files.include' => [storage_path('app'), public_path('uploads')],
        'backup.backup.source.files.exclude' => [storage_path('app/backup-temp')],
        'backup.backup.source.files.follow_links' => false,
        'backup.backup.source.files.ignore_unreadable_directories' => false,
        'backup.backup.temporary_directory' => storage_path('app/backup-temp'),
        'backup.backup.encryption' => 'default',
        'backup.backup.verify_backup' => true,
        'backup.backup.destination.continue_on_failure' => false,
        'backup.cleanup.strategy' => 'Spatie\\Backup\\Tasks\\Cleanup\\Strategies\\DefaultStrategy',
        'backup.cleanup.default_strategy' => [
            'keep_all_backups_for_days' => 7,
            'keep_daily_backups_for_days' => 730,
            'keep_weekly_backups_for_weeks' => 104,
            'keep_monthly_backups_for_months' => 24,
            'keep_yearly_backups_for_years' => 2,
            'delete_oldest_backups_when_using_more_megabytes_than' => null,
        ],
        'backup.monitor_backups' => [['name' => 'quaeris', 'disks' => ['backup'], 'health_checks' => [BACKUP_MAXIMUM_AGE_CHECK => 1, BACKUP_MAXIMUM_STORAGE_CHECK => 500000]]],
        'backup.notifications.notifiable' => 'Spatie\\Backup\\Notifications\\Notifiable',
        'backup.notifications.notifications' => [
            'Spatie\\Backup\\Notifications\\Notifications\\BackupHasFailedNotification' => ['mail'],
            'Spatie\\Backup\\Notifications\\Notifications\\UnhealthyBackupWasFoundNotification' => ['mail'],
            'Spatie\\Backup\\Notifications\\Notifications\\CleanupHasFailedNotification' => ['mail'],
        ],
        'mail.mailers.smtp' => ['transport' => 'smtp', 'host' => 'smtp.ente.it'],
        'backup.allow_local_disk' => false,
        'backup.backup.source.databases' => ['mysql', 'user', 'limesurvey'],
        'backup.backup.destination.disks' => ['backup'],
        'backup.backup.password' => 'una-password-di-esercizio',
        // Non `...@enteprova.invalid`, come stava qui prima: `.invalid` e' riservato (RFC 2606) e un
        // avviso spedito li' non arriva. La regola e' una sola, quella di
        // GetContinuityAlertingProblemsAction, e la condivide ContinuityAlertingCheck.
        'backup.notifications.mail.to' => 'sistemi@viveracqua.it',
        'database.connections.mysql' => ['driver' => 'mysql', 'host' => 'db-produzione', 'database' => 'quaeris_data', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio'],
        'database.connections.user' => ['driver' => 'mysql', 'host' => 'db-produzione', 'database' => 'quaeris_user', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio'],
        'database.connections.limesurvey' => ['driver' => 'mysql', 'host' => 'db-produzione', 'database' => 'quaeris_survey', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio'],
        'mail.default' => 'smtp',
        'backup.notifications.mail.from.address' => 'backup@viveracqua.it',
        // Indirizzi globali del mailer: senza, il test leggeva quelli della macchina su cui gira.
        'mail.from' => ['address' => 'backup@viveracqua.it', 'name' => 'Quaeris'],
        'mail.to' => null,
        'mail.reply_to' => null,
        'filesystems.disks.backup' => [
            'driver' => 's3',
            'key' => 'chiave-di-esercizio',
            'secret' => 'segreto-di-esercizio',
            'region' => 'eu-central-1',
            'bucket' => 'bucket-di-esercizio',
            'endpoint' => null,
            'visibility' => 'private',
            'throw' => true,
        ],
    ]);
}

/**
 * Il tenant che lo scheduler risolve da APP_URL: finto, il test non legge le cartelle di config.
 */
function backupResolveTenant(string $tenant): void
{
    $action = Mockery::mock(GetTenantNameAction::class);
    $action->shouldReceive('execute')->andReturn($tenant);
    app()->instance(GetTenantNameAction::class, $action);
}

function backupCheckResult(): Result
{
    return BackupConfigurationCheck::new()->run();
}

/**
 * Un periodo di conservazione della strategia di pulizia, in giorni: 0 se non e' un numero.
 */
function backupConfiguredDays(string $key): int
{
    $value = config('backup.cleanup.default_strategy.'.$key);

    return is_numeric($value) ? (int) $value : 0;
}

test('fuori dalla produzione e\' sempre ok: in sviluppo il disco locale e\' la scelta giusta', function (): void {
    app()->detectEnvironment(static fn (): string => 'local');
    config(['backup.backup.password' => null, 'backup.backup.destination.disks' => ['backup'], 'filesystems.disks.backup' => ['driver' => 'local']]);

    expect(backupCheckResult()->status->equals(Status::ok()))->toBeTrue();
});

test('in produzione una configurazione corretta e\' ok', function (): void {
    backupHealthyProduction();

    expect(backupCheckResult()->status->equals(Status::ok()))->toBeTrue();
});

test('in produzione il disco locale e\' un errore, e BACKUP_ALLOW_LOCAL_DISK lo ammette', function (): void {
    backupHealthyProduction();
    config(['filesystems.disks.backup' => ['driver' => 'local', 'root' => storage_path('backups'), 'visibility' => 'private', 'throw' => true]]);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('locale');

    config(['backup.allow_local_disk' => true]);
    expect(backupCheckResult()->status->equals(Status::ok()))->toBeTrue();
});

test('in produzione un disco di destinazione non definito e\' un errore', function (): void {
    backupHealthyProduction();
    config(['backup.backup.destination.disks' => ['inesistente']]);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('inesistente');
});

test('in produzione l\'archivio senza password e\' un errore', function (): void {
    backupHealthyProduction();

    foreach ([null, ''] as $empty) {
        config(['backup.backup.password' => $empty]);
        $result = backupCheckResult();

        expect($result->status->equals(Status::failed()))->toBeTrue()
            ->and($result->getNotificationMessage())->toContain('BACKUP_ARCHIVE_PASSWORD');
    }
});

test('in produzione l\'indirizzo segnaposto per gli allarmi e\' un errore', function (): void {
    backupHealthyProduction();

    foreach (['ops@example.com', ['ops@example.org'], ['sistemi@viveracqua.it', 'ops@EXAMPLE.net']] as $address) {
        config(['backup.notifications.mail.to' => $address]);

        expect(backupCheckResult()->status->equals(Status::failed()))->toBeTrue();
    }

    config(['backup.notifications.mail.to' => null]);
    expect(backupCheckResult()->status->equals(Status::failed()))->toBeTrue();
});

/*
 * Qui c'erano due regole diverse sullo stesso `backup.notifications.mail.to`: questo check guardava
 * `/@example\.(com|org|net)$/` e diceva «ok» su `root@localhost`, su `ops@x.invalid` e su
 * `ops@sub.example.com`, mentre ContinuityAlertingCheck li rifiutava. Chi legge l'avviso del backup
 * si fida del piu' indulgente, quindi il verdetto ora e' uno solo.
 */
test('gli indirizzi che l\'altro check rifiuta li rifiuta anche questo: una regola sola', function (): void {
    foreach (['root@localhost', 'ops@ente.invalid', 'ops@sub.example.com', 'ops@ente.test', 'non-un-indirizzo'] as $address) {
        backupHealthyProduction();
        config(['backup.notifications.mail.to' => $address]);

        expect(backupCheckResult()->status->equals(Status::failed()))->toBeTrue()
            ->and(backupCheckResult()->getNotificationMessage())->toContain('BACKUP_ALERT_EMAIL');
    }
});

/*
 * REQ-32: backup almeno giornaliero con conservazione minima di 24 mesi. Prima la conservazione era
 * solo un commento in config/backup.php: abbassarla non aveva sintomo.
 */
test('in produzione una conservazione dei giornalieri sotto i 24 mesi e\' un errore', function (): void {
    backupHealthyProduction();
    config([
        'backup.cleanup.default_strategy.keep_all_backups_for_days' => 7,
        'backup.cleanup.default_strategy.keep_daily_backups_for_days' => 30,
    ]);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('37 giorni')
        ->and($result->getNotificationMessage())->toContain('730');
});

test('la configurazione del repository copre i 24 mesi di giornalieri', function (): void {
    backupHealthyProduction();

    $days = backupConfiguredDays('keep_all_backups_for_days') + backupConfiguredDays('keep_daily_backups_for_days');

    expect($days)->toBeGreaterThanOrEqual(730)
        ->and(backupCheckResult()->status->equals(Status::ok()))->toBeTrue();
});

/*
 * Il tetto di spazio cancella i backup piu' vecchi appena si riempie, cioe' prima dei 24 mesi; con 0
 * `DefaultStrategy::shouldRemoveOldestBackup()` e' sempre vero e resta solo il backup piu' recente.
 */
test('in produzione un tetto di spazio sui backup e\' un errore, anche a zero', function (): void {
    backupHealthyProduction();
    config(['backup.cleanup.default_strategy.delete_oldest_backups_when_using_more_megabytes_than' => 5000]);

    expect(backupCheckResult()->getNotificationMessage())->toContain('5000 MB');

    config(['backup.cleanup.default_strategy.delete_oldest_backups_when_using_more_megabytes_than' => 0]);

    expect(backupCheckResult()->getNotificationMessage())->toContain('0 MB');
});

test('in produzione senza strategia di pulizia non si sa per quanto si conserva', function (): void {
    backupHealthyProduction();
    config(['backup.cleanup.default_strategy' => null]);

    expect(backupCheckResult()->getNotificationMessage())->toContain('24 mesi');
});

/*
 * REQ-31, RPO <= 24 ore: un backup che smette di girare lo vede solo `backup:monitor`, e solo se
 * MaximumAgeInDays e' 1. A 7 il monitor dice «sano» per una settimana di backup mancati.
 */
test('in produzione un monitoraggio che accetta backup piu\' vecchi di un giorno e\' un errore', function (): void {
    backupHealthyProduction();
    config(['backup.monitor_backups' => [['name' => config('backup.backup.name'), 'disks' => ['backup'], 'health_checks' => [BACKUP_MAXIMUM_AGE_CHECK => 7]]]]);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('7 giorni');

    config(['backup.monitor_backups' => [['name' => config('backup.backup.name'), 'disks' => ['backup'], 'health_checks' => []]]]);
    expect(backupCheckResult()->getNotificationMessage())->toContain('MaximumAgeInDays');

    config(['backup.monitor_backups' => []]);
    expect(backupCheckResult()->getNotificationMessage())->toContain('monitor_backups');
});

test('in produzione una connessione che il backup non trova e\' un errore con il nome della connessione', function (): void {
    backupHealthyProduction();
    config(['backup.backup.source.databases' => ['mysql', 'limesurvey']]);
    config(['database.connections.limesurvey' => null]);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('limesurvey')
        ->and($result->getNotificationMessage())->not->toContain('«mysql»');
});

test('in produzione il tenant di fallback localhost e\' un errore: APP_URL non corrisponde a nessun tenant', function (): void {
    backupHealthyProduction();
    backupResolveTenant('localhost');

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('APP_URL');
});

test('i problemi si sommano nello stesso messaggio', function (): void {
    backupHealthyProduction();
    config([
        'backup.backup.password' => '',
        'backup.notifications.mail.to' => 'ops@example.com',
        'filesystems.disks.backup' => ['driver' => 'local', 'root' => storage_path('backups'), 'visibility' => 'private', 'throw' => true],
    ]);

    $result = backupCheckResult();
    expect($result->getShortSummary())->toBe('3 problemi')
        ->and($result->getNotificationMessage())->toContain('BACKUP_ARCHIVE_PASSWORD')
        ->and($result->getNotificationMessage())->toContain('BACKUP_ALERT_EMAIL')
        ->and($result->getNotificationMessage())->toContain('locale');
});

test('registrato da GetHealthChecksAction solo dove il backup e\' configurato', function (): void {
    $hasBackupCheck = static fn (): bool => collect(app(GetHealthChecksAction::class)->execute())
        ->contains(static fn (Check $check): bool => $check instanceof BackupConfigurationCheck);

    expect($hasBackupCheck())->toBeTrue();

    config(['backup.backup' => null]);

    expect($hasBackupCheck())->toBeFalse();
});

/*
 * Secondo giro #73 — QA avversaria: un backup che sembra vero ma non ripristina o non
 * conserva. Ogni sabotaggio di configurazione in produzione deve far fallire il controllo
 * con un motivo nominato; prima del secondo giro passavano tutti in silenzio.
 */

/**
 * @param  array<string, mixed>  $overrides
 */
function backupSabotage(array $overrides, string $keyword): void
{
    backupHealthyProduction();
    config($overrides);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain($keyword);
}

test('retention accorciata o tetto di spazio: il controllo fallisce (24 mesi)', function (): void {
    backupSabotage(['backup.cleanup.default_strategy.keep_daily_backups_for_days' => 30], '730');
    backupSabotage(['backup.cleanup.default_strategy.keep_monthly_backups_for_months' => 12], '24 mesi');
    backupSabotage(['backup.cleanup.default_strategy.delete_oldest_backups_when_using_more_megabytes_than' => 50000], 'tetto');
    backupSabotage(['backup.cleanup.default_strategy.delete_oldest_backups_when_using_more_megabytes_than' => 0], 'tetto');
    backupSabotage(['backup.cleanup.strategy' => 'Strategia\\Ignota'], 'strategia');
});

test('monitor assente, di altro nome o con eta massima oltre RPO: fallisce', function (): void {
    backupSabotage(['backup.monitor_backups' => []], 'monitor');
    backupSabotage(['backup.monitor_backups' => [[
        'name' => 'altro-backup',
        'disks' => ['backup'],
        'health_checks' => ['Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\MaximumAgeInDays' => 1],
    ]]], 'monitor');
    backupSabotage(['backup.monitor_backups' => [[
        'name' => config('backup.backup.name'),
        'disks' => ['backup'],
        'health_checks' => ['Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\MaximumAgeInDays' => 7],
    ]]], 'RPO');
    backupSabotage(['backup.monitor_backups' => [[
        'name' => config('backup.backup.name'),
        'disks' => ['altro-disco'],
        'health_checks' => ['Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\MaximumAgeInDays' => 1],
    ]]], 'monitor');
});

test('destinazione, database o file vuoti: un backup di niente non e sano', function (): void {
    backupSabotage(['backup.backup.destination.disks' => []], 'destinazione');
    backupSabotage(['backup.backup.source.databases' => []], 'database');
    backupSabotage(['backup.backup.source.databases' => ['mysql', 'user']], 'limesurvey');
    backupSabotage(['backup.backup.source.files.include' => []], 'file');
});

test('archivio non verificato, non cifrato o parziale tollerato: fallisce', function (): void {
    backupSabotage(['backup.backup.verify_backup' => false], 'verify_backup');
    backupSabotage(['backup.backup.encryption' => 'none'], 'cifrat');
    backupSabotage(['backup.backup.password' => '   '], 'BACKUP_ARCHIVE_PASSWORD');
    backupSabotage(['backup.backup.destination.continue_on_failure' => true], 'continue_on_failure');
});

test('disco S3 fuori UE, senza bucket o credenziali, endpoint in chiaro o pubblico: fallisce', function (): void {
    $s3 = static fn (array $overrides): array => ['filesystems.disks.backup' => array_merge([
        'driver' => 's3',
        'key' => 'chiave-di-esercizio',
        'secret' => 'segreto-di-esercizio',
        'region' => 'eu-central-1',
        'bucket' => 'bucket-di-esercizio',
        'endpoint' => null,
        'visibility' => 'private',
        'throw' => true,
    ], $overrides)];

    backupSabotage($s3(['region' => 'us-east-1']), 'UE');
    backupSabotage($s3(['region' => '']), 'UE');
    backupSabotage($s3(['bucket' => '']), 'bucket');
    backupSabotage($s3(['key' => '']), 'credenziali');
    backupSabotage($s3(['secret' => null]), 'credenziali');
    backupSabotage($s3(['endpoint' => 'http://storage.example.invalid']), 'https');
    backupSabotage($s3(['visibility' => 'public']), 'pubblico');
});

test('allarmi che non recapita nessuno: indirizzo invalido, sottodominio esempio, canale mail tolto', function (): void {
    backupSabotage(['backup.notifications.mail.to' => 'non-un-indirizzo'], 'BACKUP_ALERT_EMAIL');
    backupSabotage(['backup.notifications.mail.to' => 'ops@mail.example.com'], 'BACKUP_ALERT_EMAIL');
    backupSabotage(['backup.notifications.mail.to' => ['']], 'BACKUP_ALERT_EMAIL');
    backupSabotage(['backup.notifications.notifications' => [
        'Spatie\\Backup\\Notifications\\Notifications\\BackupHasFailedNotification' => [],
        'Spatie\\Backup\\Notifications\\Notifications\\UnhealthyBackupWasFoundNotification' => ['mail'],
        'Spatie\\Backup\\Notifications\\Notifications\\CleanupHasFailedNotification' => ['mail'],
    ]], 'notifiche');
});

/*
 * Terzo giro #73 — QA avversaria: configurazioni che sembrano sane e non proteggono.
 * Ogni sabotaggio deve fallire nominato; prima passava in silenzio.
 */
test('terzo giro: cifratura ignota o debole non e cifratura', function (): void {
    backupSabotage(['backup.backup.encryption' => 'banana'], 'encryption');
    backupSabotage(['backup.backup.encryption' => 'aes128'], 'AES-256');
    backupSabotage(['backup.backup.password' => '__BACKUP_ARCHIVE_PASSWORD__'], 'placeholder');
    backupSabotage(['backup.backup.password' => 'changeme'], 'placeholder');
});

test('terzo giro: endpoint fuori UE o di esempio contraddice la regione dichiarata', function (): void {
    $s3 = static fn (array $overrides): array => ['filesystems.disks.backup' => array_merge([
        'driver' => 's3',
        'key' => 'chiave-di-esercizio',
        'secret' => 'segreto-di-esercizio',
        'region' => 'eu-central-1',
        'bucket' => 'bucket-di-esercizio',
        'endpoint' => null,
        'visibility' => 'private',
        'throw' => true,
    ], $overrides)];

    backupSabotage($s3(['endpoint' => 'https://s3.us-east-1.amazonaws.com']), 'UE');
    backupSabotage($s3(['endpoint' => 'https://storage.example.invalid']), 'endpoint');
    backupSabotage($s3(['bucket' => '__BACKUP_S3_BUCKET__']), 'placeholder');
    backupSabotage($s3(['key' => 'changeme']), 'placeholder');
    backupSabotage($s3(['region' => 'eu-fake-1']), 'UE');
});

test('terzo giro: sorgenti escluse o illeggibili in silenzio sono un backup parziale', function (): void {
    backupHealthyProduction();
    $include = config('backup.backup.source.files.include');
    backupSabotage(['backup.backup.source.files.exclude' => $include], 'esclus');
    backupSabotage(['backup.backup.source.files.ignore_unreadable_directories' => true], 'ignore_unreadable_directories');
});

test('terzo giro: tre connessioni sullo stesso database non sono tre database', function (): void {
    backupSabotage(['database.connections.user' => ['driver' => 'mysql', 'host' => 'db-produzione', 'database' => 'quaeris_data', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio']], 'stesso database');
    backupSabotage(['database.connections.limesurvey' => ['driver' => 'mysql', 'host' => '', 'database' => 'quaeris_survey', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio']], 'host');
    backupSabotage(['database.connections.user' => ['driver' => 'sqlite', 'database' => '/tmp/x.sqlite']], 'driver');
    // DB_URL scavalca host/database dichiarati: conta quello che dice l URL.
    backupSabotage(['database.connections.user' => ['driver' => 'mysql', 'host' => 'db-produzione', 'database' => 'quaeris_user', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio', 'url' => 'mysql://utente@db-produzione/quaeris_data']], 'stesso database');
});

test('terzo giro: allarmi su mailer log o mittente di esempio non arrivano', function (): void {
    backupSabotage(['mail.default' => 'log'], 'mailer');
    backupSabotage(['mail.default' => 'array'], 'mailer');
    backupSabotage(['backup.notifications.mail.from.address' => 'hello@example.com'], 'MAIL_FROM_ADDRESS');
});

test('terzo giro: conservazione misurata sul totale, valori negativi rifiutati', function (): void {
    // I periodi DefaultStrategy sono consecutivi: 7 giorni di tutto + 723 di giornalieri = 730.
    backupHealthyProduction();
    config([
        'backup.cleanup.default_strategy.keep_all_backups_for_days' => 7,
        'backup.cleanup.default_strategy.keep_daily_backups_for_days' => 723,
    ]);
    expect(backupCheckResult()->status->equals(Status::ok()))->toBeTrue();

    backupSabotage(['backup.cleanup.default_strategy.keep_all_backups_for_days' => -5], 'keep_all');
    backupSabotage(['backup.cleanup.default_strategy.keep_weekly_backups_for_weeks' => -1], 'keep_weekly');
    backupSabotage(['backup.cleanup.default_strategy.keep_yearly_backups_for_years' => 'due'], 'keep_yearly');
});

test('terzo giro: un secondo monitor con eta larga non si nasconde dietro il primo', function (): void {
    backupHealthyProduction();
    $name = config('backup.backup.name');
    backupSabotage(['backup.monitor_backups' => [
        ['name' => $name, 'disks' => ['backup'], 'health_checks' => [BACKUP_MAXIMUM_AGE_CHECK => 1]],
        ['name' => $name, 'disks' => ['backup'], 'health_checks' => [BACKUP_MAXIMUM_AGE_CHECK => 7]],
    ]], '7 giorni');
});

/*
 * Quarto giro #73 — QA avversaria: il backup sembra vero (endpoint UE dichiarato,
 * archivio cifrato, allarmi su smtp, tre database, sorgenti incluse) e non protegge.
 */
test('quarto giro: endpoint locale, privato, IP o globale AWS non e un bucket UE fuori dal server', function (): void {
    $s3 = static fn (array $overrides): array => ['filesystems.disks.backup' => array_merge([
        'driver' => 's3', 'key' => 'chiave-di-esercizio', 'secret' => 'segreto-di-esercizio',
        'region' => 'eu-central-1', 'bucket' => 'bucket-di-esercizio', 'endpoint' => null, 'visibility' => 'private', 'throw' => true,
    ], $overrides)];

    foreach (['https://127.0.0.1:9000', 'https://10.0.0.5', 'https://localhost', 'https://[::1]', 'https://s3.amazonaws.com', 'https://203.0.113.10'] as $endpoint) {
        backupSabotage($s3(['endpoint' => $endpoint]), 'endpoint');
    }
    backupSabotage($s3(['visibility' => ' Public ']), 'pubblico');
    backupSabotage($s3(['throw' => false]), 'throw');
});

test('quarto giro: password corta, placeholder con graffe o uguale al segreto S3 non cifra davvero', function (): void {
    backupSabotage(['backup.backup.password' => 'corta123'], 'corta');
    backupSabotage(['backup.backup.password' => '${BACKUP_ARCHIVE_PASSWORD}'], 'placeholder');
    backupSabotage(['backup.backup.password' => '<inserisci-la-password>'], 'placeholder');
    backupSabotage(['backup.backup.password' => 'example-password-lunga'], 'placeholder');

    backupHealthyProduction();
    config(['filesystems.disks.backup.secret' => 'una-password-di-esercizio']);
    $message = backupCheckResult()->getNotificationMessage();
    expect(backupCheckResult()->status->equals(Status::failed()))->toBeTrue()
        ->and($message)->toContain('fuori dal bucket')
        ->and($message)->not->toContain('una-password-di-esercizio');
});

test('quarto giro: mailer ignoto, transport log travestito o host di esempio non recapita allarmi', function (): void {
    backupSabotage(['mail.default' => 'smpt'], 'mailer');
    backupSabotage(['mail.mailers.smtp.transport' => 'log'], 'mailer');
    backupSabotage(['mail.mailers.smtp.transport' => 'banana'], 'mailer');
    backupSabotage(['mail.mailers.smtp.host' => 'smtp.example.com'], 'mailer');
    backupSabotage(['mail.mailers.smtp.host' => ''], 'mailer');
    // failover che ripiega su log: se smtp cade, l'allarme finisce nel log in silenzio.
    backupSabotage(['mail.default' => 'failover'], 'mailer');
});

test('quarto giro: alias dello stesso host, username vuoto, database placeholder, DB_URL con query', function (): void {
    backupHealthyProduction();
    config([
        'database.connections.mysql' => ['driver' => 'mysql', 'host' => 'localhost', 'database' => 'quaeris_data', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio'],
        'database.connections.user' => ['driver' => 'mysql', 'host' => '127.0.0.1', 'database' => 'quaeris_data', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio'],
    ]);
    expect(backupCheckResult()->getNotificationMessage())->toContain('stesso database');

    backupSabotage(['database.connections.user' => ['driver' => 'mysql', 'host' => 'db-produzione.', 'database' => 'quaeris_data', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio']], 'stesso database');
    backupSabotage(['database.connections.user' => ['driver' => 'mysql', 'host' => 'db-produzione', 'database' => 'quaeris_user', 'username' => '', 'password' => 'password-db-di-esercizio']], 'username');
    backupSabotage(['database.connections.user' => ['driver' => 'mysql', 'host' => 'db-produzione', 'database' => '__DB_USER__', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio']], 'placeholder');
    backupSabotage(['database.connections.user' => ['driver' => 'mysql', 'host' => 'db.example.com', 'database' => 'quaeris_user', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio']], 'host');
    backupSabotage(['database.connections.user' => ['driver' => 'mysql', 'host' => 'db-produzione', 'database' => 'quaeris_user', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio', 'url' => 'mysql://utente@db-produzione/quaeris_user?database=quaeris_data']], 'DB_URL');
});

test('quarto giro: exclude dentro le sorgenti, .env incluso, follow_links, temp non esclusa', function (): void {
    backupHealthyProduction();
    $include = config('backup.backup.source.files.include');
    Assert::isList($include);
    $firstSource = $include[0] ?? null;
    Assert::string($firstSource);
    backupSabotage(['backup.backup.source.files.exclude' => [$firstSource.'/private']], 'esclus');
    backupSabotage(['backup.backup.source.files.include' => [...$include, base_path('.env')]], '.env');
    backupSabotage(['backup.backup.source.files.follow_links' => true], 'follow_links');
    backupSabotage(['backup.backup.source.files.exclude' => []], 'temporary_directory');
});

test('quarto giro: destinazione duplicata o stesso bucket due volte e una copia sola', function (): void {
    backupSabotage(['backup.backup.destination.disks' => ['backup', 'backup']], 'duplicat');

    backupHealthyProduction();
    config([
        'backup.backup.destination.disks' => ['backup', 'backup2'],
        'filesystems.disks.backup2' => config('filesystems.disks.backup'),
        'backup.monitor_backups' => [['name' => config('backup.backup.name'), 'disks' => ['backup', 'backup2'], 'health_checks' => [BACKUP_MAXIMUM_AGE_CHECK => 1]]],
    ]);
    expect(backupCheckResult()->getNotificationMessage())->toContain('stesso bucket');
});

test('quarto giro: tenant fallback con maiuscole, nome backup placeholder, APP_ENV prod', function (): void {
    backupHealthyProduction();
    backupResolveTenant('LOCALHOST');
    expect(backupCheckResult()->getNotificationMessage())->toContain('APP_URL');

    backupHealthyProduction();
    config([
        'backup.backup.name' => '__APP_NAME__',
        'backup.monitor_backups' => [['name' => '__APP_NAME__', 'disks' => ['backup'], 'health_checks' => [BACKUP_MAXIMUM_AGE_CHECK => 1]]],
    ]);
    expect(backupCheckResult()->getNotificationMessage())->toContain('placeholder');

    // APP_ENV=prod non e' production per Laravel: il check diceva ok senza controllare niente.
    backupHealthyProduction();
    app()->detectEnvironment(static fn (): string => 'prod');
    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('APP_ENV');
});

/*
 * Quinto giro #73 — QA avversaria: backup apparentemente vero forgiato con alias
 * di ambiente/tenant, sorgenti root/public/symlink, destinazione locale ammessa
 * ma pubblica, endpoint loopback travestito, credenziali assenti o deboli,
 * socket/read-write che scavalcano la configurazione dichiarata.
 */
test('quinto giro: APP_ENV che sembra produzione con alias non dice ok senza guardare', function (): void {
    foreach (['Production', 'prod-eu', 'live', 'prd'] as $env) {
        backupHealthyProduction();
        app()->detectEnvironment(static fn (): string => $env);
        $result = backupCheckResult();
        expect($result->status->equals(Status::failed()))->toBeTrue()
            ->and($result->getNotificationMessage())->toContain('APP_ENV');
    }
});

test('quinto giro: tenant fallback con alias loopback non salva i database giusti', function (): void {
    foreach (['127.0.0.2', 'localhost.', 'ip6-localhost', '[::1]:8000'] as $tenant) {
        backupHealthyProduction();
        backupResolveTenant($tenant);
        expect(backupCheckResult()->getNotificationMessage())->toContain('APP_URL');
    }
});

test('quinto giro: sorgenti root, base, public, traversal o symlink a public includono segreti', function (): void {
    backupSabotage(['backup.backup.source.files.include' => ['/']], 'sorgente');
    backupSabotage(['backup.backup.source.files.include' => [base_path()]], 'sorgente');
    backupSabotage(['backup.backup.source.files.include' => [public_path()]], 'sorgente');
    backupSabotage(['backup.backup.source.files.include' => [storage_path('app/../..')]], 'sorgente');
    backupSabotage(['backup.backup.source.files.include' => [storage_path('app'), storage_path('app/.')]], 'duplicat');
    backupSabotage(['backup.backup.temporary_directory' => public_path('backup-temp')], 'temporary_directory');

    $link = sys_get_temp_dir().'/quaeris-backup-source-'.getmypid();
    if (is_link($link) || file_exists($link)) {
        unlink($link);
    }
    symlink(public_path(), $link);
    try {
        backupSabotage(['backup.backup.source.files.include' => [$link]], 'sorgente');
    } finally {
        unlink($link);
    }
});

test('quinto giro: disco locale ammesso ma root pubblica, root o dentro le sorgenti non e fuori dal server', function (): void {
    $local = static fn (array $overrides): array => [
        'backup.allow_local_disk' => true,
        'filesystems.disks.backup' => array_merge([
            'driver' => 'local', 'root' => storage_path('backups'), 'visibility' => 'private', 'throw' => true,
        ], $overrides),
    ];

    backupSabotage($local(['root' => public_path('backups')]), 'root');
    backupSabotage($local(['root' => '/']), 'root');
    backupSabotage($local(['root' => storage_path('app/backups')]), 'root');
    backupSabotage($local(['root' => '']), 'root');
    backupSabotage($local(['visibility' => 'public']), 'pubblico');
    backupSabotage($local(['throw' => false]), 'throw');

    $link = sys_get_temp_dir().'/quaeris-backup-root-'.getmypid();
    if (is_link($link) || file_exists($link)) {
        unlink($link);
    }
    symlink(public_path(), $link);
    try {
        backupSabotage($local(['root' => $link.'/backups']), 'root');
    } finally {
        unlink($link);
    }
});

test('quinto giro: endpoint loopback travestito, query con token, visibility ignota, ACL pubblica, throw assente', function (): void {
    $s3 = static fn (array $overrides): array => ['filesystems.disks.backup' => array_merge([
        'driver' => 's3', 'key' => 'chiave-di-esercizio', 'secret' => 'segreto-di-esercizio',
        'region' => 'eu-central-1', 'bucket' => 'bucket-di-esercizio', 'endpoint' => null,
        'visibility' => 'private', 'throw' => true,
    ], $overrides)];

    foreach (['https://localhost.', 'https://0177.0.0.1', 'https://2130706433', 'https://0x7f000001', 'https://storage.ente.it?token=segreto'] as $endpoint) {
        backupSabotage($s3(['endpoint' => $endpoint]), 'endpoint');
    }
    backupSabotage($s3(['visibility' => 'banana']), 'visibility');
    backupSabotage($s3(['options' => ['ACL' => 'public-read']]), 'pubblico');
    backupSabotage($s3(['throw' => null]), 'throw');
    backupSabotage($s3(['throw' => 'false']), 'throw');
    backupSabotage($s3(['key' => 'stessa-chiave-di-esercizio', 'secret' => 'stessa-chiave-di-esercizio']), 'credenziali');
});

test('quinto giro: password archivio ripetuta o uguale a password DB e nome backup non e custodita fuori', function (): void {
    backupSabotage(['backup.backup.password' => str_repeat('a', 32)], 'password');
    backupSabotage(['backup.backup.password' => 'password-db-di-esercizio'], 'password');

    backupHealthyProduction();
    config([
        'backup.backup.name' => 'nome-backup-lungo-di-esercizio',
        'backup.backup.password' => 'nome-backup-lungo-di-esercizio',
        'backup.monitor_backups' => [['name' => 'nome-backup-lungo-di-esercizio', 'disks' => ['backup'], 'health_checks' => [BACKUP_MAXIMUM_AGE_CHECK => 1]]],
    ]);
    expect(backupCheckResult()->getNotificationMessage())->toContain('password');
});

test('quinto giro: credenziali DB assenti, socket, read/write e host in lista scavalcano la dichiarazione', function (): void {
    $base = ['driver' => 'mysql', 'host' => 'db-produzione', 'database' => 'quaeris_user', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio'];

    $withoutUser = $base;
    unset($withoutUser['username']);
    backupSabotage(['database.connections.user' => $withoutUser], 'username');

    $withoutPassword = $base;
    unset($withoutPassword['password']);
    backupSabotage(['database.connections.user' => $withoutPassword], 'password');
    backupSabotage(['database.connections.user' => array_merge($base, ['password' => '__DB_PASSWORD__'])], 'password');
    backupSabotage(['database.connections.user' => array_merge($base, ['unix_socket' => '/var/run/mysqld/mysqld.sock'])], 'unix_socket');
    backupSabotage(['database.connections.user' => array_merge($base, ['host' => ['db-produzione', 'db.example.com']])], 'host');
    backupSabotage(['database.connections.user' => array_merge($base, ['write' => ['host' => 'db-produzione', 'database' => 'quaeris_data']])], 'stesso database');
    backupSabotage(['database.connections.user' => array_merge($base, ['read' => ['username' => '']])], 'username');
    backupSabotage(['database.connections.user' => array_merge($base, ['port' => 99999])], 'porta');
    backupSabotage(['database.connections.user' => array_merge($base, ['port' => '3306abc'])], 'porta');
});

test('quinto giro: DB_URL senza porta e lo stesso database, query socket o SSL spento scavalca', function (): void {
    $base = ['driver' => 'mysql', 'host' => 'db-produzione', 'database' => 'quaeris_user', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio', 'port' => 3307];

    backupSabotage(['database.connections.user' => array_merge($base, ['url' => 'mysql://utente@db-produzione/quaeris_data'])], 'stesso database');
    backupSabotage(['database.connections.user' => array_merge($base, ['url' => 'mysql://utente@db-produzione/quaeris_user?unix_socket=/var/run/mysqld.sock'])], 'DB_URL');
    backupSabotage(['database.connections.user' => array_merge($base, ['url' => 'mysql://utente@db-produzione/quaeris_user?ssl-mode=DISABLED'])], 'DB_URL');
    backupSabotage(['database.connections.user' => array_merge($base, ['url' => 'mysql://utente@db-produzione/quaeris_user?host%3ddb-altro'])], 'DB_URL');
});

test('quinto giro: monitor con eta NAN e notifiche senza notifiable non sorvegliano niente', function (): void {
    backupHealthyProduction();
    config(['backup.monitor_backups' => [['name' => config('backup.backup.name'), 'disks' => ['backup'], 'health_checks' => [BACKUP_MAXIMUM_AGE_CHECK => NAN]]]]);
    expect(backupCheckResult()->getNotificationMessage())->toContain('MaximumAgeInDays');

    backupSabotage(['backup.notifications.notifiable' => ''], 'notifiche');
    backupSabotage(['backup.notifications.notifiable' => 'Classe\\Inesistente\\Notifiable'], 'notifiche');

    // La strategia con slash iniziale e la stessa classe: non un falso rosso.
    backupHealthyProduction();
    $strategy = config('backup.cleanup.strategy');
    Assert::string($strategy);
    config(['backup.cleanup.strategy' => '\\'.$strategy]);
    expect(backupCheckResult()->status->equals(Status::ok()))->toBeTrue();
});

/* Sesto giro QA avversaria (#73): backup apparentemente vero che non contiene
   i file, non si autentica o non e' una seconda copia. */
test('temporary_directory che copre una sorgente ed e esclusa svuota il backup in silenzio', function (): void {
    backupHealthyProduction();
    config([
        'backup.backup.temporary_directory' => storage_path('app'),
        'backup.backup.source.files.exclude' => [storage_path('app')],
    ]);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('temporary_directory');
});

test('una sorgente relativa non dichiara dove sta: punto e traversal sono la base travestita', function (): void {
    foreach (['.', '..', 'storage/app'] as $relative) {
        backupHealthyProduction();
        config(['backup.backup.source.files.include' => [$relative, public_path('uploads')]]);

        expect(backupCheckResult()->status->equals(Status::failed()))->toBeTrue();
    }
});

test('DB_URL senza credenziali o con schema di un altro driver scavalca la dichiarazione valida', function (): void {
    foreach ([
        'mysql://db-produzione/quaeris_data',
        'mysql://backup_user@db-produzione/quaeris_data',
        'pgsql://backup_user:password-db-di-esercizio@db-produzione/quaeris_data',
    ] as $url) {
        backupHealthyProduction();
        config(['database.connections.mysql.url' => $url]);

        expect(backupCheckResult()->status->equals(Status::failed()))->toBeTrue();
    }
});

test('password archivio uguale alla password della variante write del database', function (): void {
    backupHealthyProduction();
    config([
        'backup.backup.password' => 'password-write-di-esercizio-lunga',
        'database.connections.mysql.write' => ['password' => 'password-write-di-esercizio-lunga'],
    ]);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('credenziale del database');
});

test('regione UE inventata e endpoint su dominio locale non provano un bucket in UE', function (): void {
    backupHealthyProduction();
    config(['filesystems.disks.backup.region' => 'eu-west-99']);
    expect(backupCheckResult()->status->equals(Status::failed()))->toBeTrue();

    backupHealthyProduction();
    config(['filesystems.disks.backup.endpoint' => 'https://bucket.ente.local']);
    expect(backupCheckResult()->status->equals(Status::failed()))->toBeTrue();
});

test('stesso bucket con regione dichiarata diversa resta una copia sola', function (): void {
    backupHealthyProduction();
    config([
        'backup.backup.destination.disks' => ['backup', 'backup2'],
        'backup.monitor_backups' => [['name' => 'quaeris', 'disks' => ['backup', 'backup2'], 'health_checks' => [BACKUP_MAXIMUM_AGE_CHECK => 1]]],
        'filesystems.disks.backup2' => [
            'driver' => 's3', 'key' => 'altra-chiave-di-esercizio', 'secret' => 'altro-segreto-di-esercizio',
            'region' => 'eu-west-1', 'bucket' => 'bucket-di-esercizio', 'endpoint' => null,
            'visibility' => 'private', 'throw' => true,
        ],
    ]);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('stesso bucket');
});

/* Cluster AN (#73): read/write a lista (Laravel ne sceglie una a caso),
   password archivio uguale a credenziale DB_URL, APP_ENV prod con cifre. */
test('cluster AN: read/write a lista con database duplicato e un errore', function (): void {
    backupHealthyProduction();
    config(['database.connections.user' => [
        'driver' => 'mysql', 'host' => 'db-produzione', 'database' => 'quaeris_user',
        'username' => 'backup_user', 'password' => 'password-db-di-esercizio',
        'read' => [
            ['host' => 'db-produzione', 'database' => 'quaeris_user'],
            // Stesso database fisico di mysql: limesurvey/user resterebbe fuori.
            ['host' => 'db-produzione', 'database' => 'quaeris_data'],
        ],
    ]]);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('stesso database fisico');
});

test('cluster AN: password archivio uguale alla password in DB_URL e un errore', function (): void {
    backupHealthyProduction();
    config([
        'backup.backup.password' => 'segreto-url-di-esercizio-lungo',
        'database.connections.mysql' => [
            'driver' => 'mysql', 'host' => 'db-produzione', 'database' => 'quaeris_data',
            'username' => 'backup_user', 'password' => 'password-db-di-esercizio',
            'url' => 'mysql://backup_user:segreto-url-di-esercizio-lungo@db-produzione/quaeris_data',
        ],
    ]);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('credenziale del database')
        ->and($result->getNotificationMessage())->not->toContain('segreto-url-di-esercizio-lungo');
});

test('cluster AN: APP_ENV prod con cifre non dice ok senza controllare', function (): void {
    foreach (['prod2026', 'production2', 'live1'] as $env) {
        app()->detectEnvironment(static fn (): string => $env);
        config(['backup.backup.password' => null]);

        expect(backupCheckResult()->status->equals(Status::failed()))->toBeTrue($env);
    }
});

test('cluster AN: host loopback travestito e lo stesso database fisico', function (): void {
    backupHealthyProduction();
    config([
        'database.connections.mysql' => ['driver' => 'mysql', 'host' => 'localhost', 'database' => 'quaeris_data', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio'],
        'database.connections.user' => ['driver' => 'mysql', 'host' => '127.1', 'database' => 'quaeris_data', 'username' => 'backup_user', 'password' => 'password-db-di-esercizio'],
    ]);

    expect(backupCheckResult()->getNotificationMessage())->toContain('stesso database fisico');
});

/* Cluster BD (#73): regione eu-west-2/eu-central-2 non e' UE, sorgente
   inesistente o file env rovesciato, host vuoto in lista, porta DB_URL 0. */
test('cluster BD: backup fuori UE o con sorgenti e host non verificabili fallisce', function (): void {
    backupHealthyProduction();
    config(['filesystems.disks.backup.region' => 'eu-west-2']);
    expect(backupCheckResult()->getNotificationMessage())->toContain('regione UE');

    backupHealthyProduction();
    config(['filesystems.disks.backup.region' => 'eu-central-2']);
    expect(backupCheckResult()->getNotificationMessage())->toContain('regione UE');

    backupHealthyProduction();
    config(['filesystems.disks.backup.endpoint' => 'https://s3.eu-west-2.amazonaws.com']);
    expect(backupCheckResult()->getNotificationMessage())->toContain('fuori UE');

    backupHealthyProduction();
    config(['backup.backup.source.files.include' => ['/percorso/inesistente-bd']]);
    expect(backupCheckResult()->getNotificationMessage())->toContain('inesistente');

    backupHealthyProduction();
    config(['backup.backup.source.files.include' => [storage_path('app'), '/tmp/production.env']]);
    expect(backupCheckResult()->getNotificationMessage())->toContain('.env');

    backupHealthyProduction();
    config(['database.connections.mysql.host' => ['db-produzione', '']]);
    expect(backupCheckResult()->getNotificationMessage())->toContain('host');

    backupHealthyProduction();
    config(['database.connections.mysql' => [
        'driver' => 'mysql', 'host' => 'db-produzione', 'database' => 'quaeris_data',
        'username' => 'backup_user', 'password' => 'password-db-di-esercizio',
        'url' => 'mysql://backup_user:password-db-di-esercizio@db-produzione:0/quaeris_data',
    ]]);
    expect(backupCheckResult()->getNotificationMessage())->toContain('porta');
});

test('quattordicesimo giro cluster DI: ACL non privata, Grant S3 ed endpoint cn non sono un bucket UE privato', function (): void {
    // QA avversaria #73: solo ACL public-* era rifiutata. Come nel
    // canale outbound #161, authenticated-read/aws-exec-read/
    // log-delivery-write aprono a terzi e un Grant nelle options
    // finisce nel PutObject anche con visibility private dichiarata.
    // E s3.cn-north-1 dichiara una regione fuori UE che la regex
    // delle regioni non elencava (cn mancava).
    foreach ([
        ['options' => ['ACL' => 'authenticated-read']],
        ['options' => ['ACL' => 'aws-exec-read']],
        ['options' => ['ACL' => 'log-delivery-write']],
        ['options' => ['GrantRead' => 'uri=http://acs.amazonaws.com/groups/global/AllUsers']],
        ['options' => ['GrantFullControl' => 'uri=http://acs.amazonaws.com/groups/global/AuthenticatedUsers']],
        ['options' => ['visibility' => 'public']],
        ['acl' => 'public-read'],
    ] as $sabotaggio) {
        backupHealthyProduction();
        $disk = config('filesystems.disks.backup');
        config(['filesystems.disks.backup' => array_merge(is_array($disk) ? $disk : [], $sabotaggio)]);

        $result = backupCheckResult();
        expect($result->status->equals(Status::failed()))->toBeTrue()
            ->and($result->getNotificationMessage())->toContain('ACL');
    }

    backupHealthyProduction();
    config(['filesystems.disks.backup.endpoint' => 'https://s3.cn-north-1.amazonaws.com.cn']);
    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('fuori UE');
});

test('quindicesimo giro cluster EB: endpoint iso, temporary relativa e .env annidato non sono backup sano', function (): void {
    // QA avversaria #73: le regioni delle partizioni iso/isob/isof
    // (us-iso-east-1 e sorelle) dichiarano fuori UE come cn, ma la
    // regex non le elencava; una temporary_directory relativa
    // ("public/backup-temp") dipende dalla cwd dello scheduler e puo'
    // servire i dump dal web; un .env in una sottocartella della
    // sorgente entra nell'archivio come quello in radice, ma la
    // scansione guardava solo il primo livello.
    foreach (['https://s3.us-iso-east-1.amazonaws.com', 'https://s3.us-isob-east-1.amazonaws.com', 'https://s3.us-isof-south-1.amazonaws.com'] as $endpoint) {
        backupHealthyProduction();
        config(['filesystems.disks.backup.endpoint' => $endpoint]);
        $result = backupCheckResult();
        expect($result->status->equals(Status::failed()))->toBeTrue()
            ->and($result->getNotificationMessage())->toContain('fuori UE');
    }

    backupHealthyProduction();
    config(['backup.backup.temporary_directory' => 'public/backup-temp']);
    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('temporary_directory');

    $source = sys_get_temp_dir().'/quaeris-eb73-'.getmypid();
    mkdir($source.'/sottocartella', 0777, true);
    file_put_contents($source.'/sottocartella/.env', "PROVA=1\n");
    try {
        backupHealthyProduction();
        config(['backup.backup.source.files.include' => [$source]]);
        $result = backupCheckResult();
        expect($result->status->equals(Status::failed()))->toBeTrue()
            ->and($result->getNotificationMessage())->toContain('.env');
    } finally {
        unlink($source.'/sottocartella/.env');
        rmdir($source.'/sottocartella');
        rmdir($source);
    }
});

test('D41 #73: retention reale sotto i pavimenti decisi, nome traversal e monitor senza tetto spazio osservato falliscono', function (): void {
    // Il dichiarato (continuity) promette keep_all 7, settimanali 104,
    // annuali 2: la retention REALE sotto quei pavimenti non deve passare
    // solo perche' giornalieri+mensili bastano sulla carta.
    backupSabotage(['backup.cleanup.default_strategy.keep_all_backups_for_days' => 0,
        'backup.cleanup.default_strategy.keep_daily_backups_for_days' => 730], 'keep_all');
    backupSabotage(['backup.cleanup.default_strategy.keep_weekly_backups_for_weeks' => 1], 'keep_weekly');
    backupSabotage(['backup.cleanup.default_strategy.keep_yearly_backups_for_years' => 0], 'keep_yearly');

    // Il nome e' la cartella sul disco di destinazione: traversal o
    // controlli non sono un nome, anche se il monitor li ripete uguali.
    foreach (['../fuori', 'a/b', 'a\\b', '..', "quaeris\nfalso"] as $name) {
        backupHealthyProduction();
        config([
            'backup.backup.name' => $name,
            'backup.monitor_backups' => [['name' => $name, 'disks' => ['backup'], 'health_checks' => [
                BACKUP_MAXIMUM_AGE_CHECK => 1,
                BACKUP_MAXIMUM_STORAGE_CHECK => 500000,
            ]]],
        ]);
        $result = backupCheckResult();
        expect($result->status->equals(Status::failed()))->toBeTrue()
            ->and($result->getNotificationMessage())->toContain('nome del backup');
    }

    // Senza MaximumStorageInMegabytes il disco si riempie in silenzio
    // finche' il backup fallisce: il monitor deve osservare anche lo spazio.
    backupSabotage(['backup.monitor_backups' => [['name' => 'quaeris', 'disks' => ['backup'],
        'health_checks' => [BACKUP_MAXIMUM_AGE_CHECK => 1]]]], 'MaximumStorageInMegabytes');
    backupSabotage(['backup.monitor_backups' => [['name' => 'quaeris', 'disks' => ['backup'],
        'health_checks' => [BACKUP_MAXIMUM_AGE_CHECK => 1,
            BACKUP_MAXIMUM_STORAGE_CHECK => 0]]]], 'MaximumStorageInMegabytes');
});
