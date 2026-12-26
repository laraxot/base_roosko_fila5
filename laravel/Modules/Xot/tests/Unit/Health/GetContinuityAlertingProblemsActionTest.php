<?php

declare(strict_types=1);

use Modules\Xot\Actions\Health\GetContinuityAlertingProblemsAction;

/*
 * module_quaeris_fila5#167 (REQ-29) e #73 (REQ-31/32). I valori di difetto di `config/health.php` e
 * `config/backup.php` sono `ops@example.com`, e `BACKUP_DISK_DRIVER` e' `local`: in produzione sono
 * tre guasti silenziosi, perche' un avviso che non recapita non produce nessun sintomo, e un backup
 * sul disco del server si perde insieme al server.
 *
 * Azione pura: nessuna applicazione, nessun database.
 */

/** La configurazione corretta di produzione, da cui ogni caso cambia un valore solo. */
function continuitaBuona(): GetContinuityAlertingProblemsAction
{
    return new GetContinuityAlertingProblemsAction;
}

test('una configurazione di produzione corretta non ha problemi', function (): void {
    $problemi = continuitaBuona()->execute('continuita@gestore-reale.it', 'continuita@gestore-reale.it', 's3');

    expect($problemi)->toBe([]);
});

test('l indirizzo di esempio dei controlli di salute e un problema', function (): void {
    $problemi = continuitaBuona()->execute('ops@example.com', 'continuita@gestore-reale.it', 's3');

    expect($problemi)->toHaveCount(1);
    expect($problemi[0])->toContain('HEALTH_ALERT_EMAIL');
});

test('l indirizzo di esempio degli avvisi di backup e un problema', function (): void {
    $problemi = continuitaBuona()->execute('continuita@gestore-reale.it', 'ops@example.com', 's3');

    expect($problemi)->toHaveCount(1);
    expect($problemi[0])->toContain('BACKUP_ALERT_EMAIL');
});

test('il backup sul disco del server e un problema', function (): void {
    $problemi = continuitaBuona()->execute('continuita@gestore-reale.it', 'continuita@gestore-reale.it', 'local');

    expect($problemi)->toHaveCount(1);
    expect($problemi[0])->toContain('BACKUP_DISK_DRIVER');
});

test('un disco backup senza driver e un problema', function (): void {
    $problemi = continuitaBuona()->execute('continuita@gestore-reale.it', 'continuita@gestore-reale.it', null);

    expect($problemi)->toHaveCount(1);
    expect($problemi[0])->toContain('non ha un driver');
});

test('un indirizzo mancante e un problema distinto da quello di esempio', function (): void {
    $problemi = continuitaBuona()->execute('   ', 'continuita@gestore-reale.it', 's3');

    expect($problemi)->toHaveCount(1);
    expect($problemi[0])->toContain('non e\' impostata');
});

test('un indirizzo che non e un indirizzo e un problema', function (): void {
    $problemi = continuitaBuona()->execute('continuita@gestore-reale.it', 'ops', 's3');

    expect($problemi)->toHaveCount(1);
    expect($problemi[0])->toContain('non e\' un indirizzo valido');
});

test('i problemi si elencano tutti, non ci si ferma al primo', function (): void {
    $problemi = continuitaBuona()->execute('ops@example.com', 'ops@example.com', 'local');

    expect($problemi)->toHaveCount(3);
});

/*
 * I domini riservati non sono solo `example.com`: `.test`, `.invalid`, `.localhost` e `.example`
 * (RFC 2606 e 6761) non recapitano allo stesso modo, e un `admin@quaeris.test` sembra vero a colpo
 * d'occhio.
 */
test('riconosce tutti i domini riservati, non solo example.com', function (string $indirizzo): void {
    $problemi = continuitaBuona()->execute($indirizzo, 'continuita@gestore-reale.it', 's3');

    expect($problemi)->toHaveCount(1, $indirizzo.' dovrebbe essere riconosciuto come di esempio');
})->with([
    'ops@example.com',
    'ops@example.net',
    'ops@example.org',
    'ops@quaeris.test',
    'ops@quaeris.invalid',
    'ops@quaeris.localhost',
    'ops@sub.example.com',
]);

/*
 * Il contrario: un dominio vero che somiglia a uno riservato non deve far fallire il check. Se
 * `example-srl.it` fosse letto come riservato, un gestore con quel dominio non riceverebbe mai un
 * avviso e il check direbbe che va tutto bene.
 */
test('non scambia per riservato un dominio vero che gli somiglia', function (string $indirizzo): void {
    $problemi = continuitaBuona()->execute($indirizzo, 'continuita@gestore-reale.it', 's3');

    expect($problemi)->toBe([], $indirizzo.' e\' un dominio vero');
})->with([
    'ops@example-srl.it',
    'ops@testsrl.it',
    'ops@viveracqua.it',
    'ops@example.com.gestore.it',
]);

/*
 * Quinto giro QA avversaria (#167): alias del driver locale, dominio letterale
 * IP, voci non stringa in elenco scartate in silenzio e forma address/name
 * che Laravel accetta per i destinatari.
 */

test('il driver locale travestito da maiuscole o spazi resta locale', function (string $driver): void {
    $problemi = continuitaBuona()->execute('continuita@gestore-reale.it', 'continuita@gestore-reale.it', $driver);

    expect($problemi)->toHaveCount(1)
        ->and($problemi[0])->toContain('BACKUP_DISK_DRIVER');
})->with(['LOCAL', 'Local', ' local', 'local ', "\u{00A0}local\u{00A0}"]);

test('un destinatario con dominio letterale IP non e un recapito di avviso', function (): void {
    $problemi = continuitaBuona()->execute('ops@[127.0.0.1]', 'continuita@gestore-reale.it', 's3');

    expect($problemi)->toHaveCount(1)
        ->and($problemi[0])->toContain('HEALTH_ALERT_EMAIL');
});

test('voci non valide in elenco destinatari non si scartano in silenzio', function (): void {
    $problemi = continuitaBuona()->problemiIndirizzi(
        ['continuita@gestore-reale.it', 123, null],
        'HEALTH_ALERT_EMAIL',
        'gli avvisi',
    );

    expect($problemi)->not->toBe([]);
});

test('la forma address/name dei destinatari si legge per l indirizzo', function (): void {
    expect(continuitaBuona()->execute(
        ['address' => 'continuita@gestore-reale.it', 'name' => 'Continuita'],
        [['address' => 'continuita@gestore-reale.it', 'name' => 'Continuita']],
        's3',
    ))->toBe([]);

    $problemi = continuitaBuona()->execute(
        ['address' => 'ops@example.com', 'name' => 'Ops'],
        'continuita@gestore-reale.it',
        's3',
    );
    expect($problemi)->toHaveCount(1)
        ->and($problemi[0])->toContain('segnaposto');
});

test('quinto giro: driver backup locale con alias o ignoto non e fuori dal server', function (): void {
    foreach (['LOCAL', ' local ', 'banana'] as $driver) {
        expect(continuitaBuona()->execute('continuita@gestore-reale.it', 'continuita@gestore-reale.it', $driver))->not->toBe([]);
    }
    expect(continuitaBuona()->execute('continuita@gestore-reale.it', 'continuita@gestore-reale.it', 's3'))->toBe([]);
});

/* Sesto giro QA avversaria (#167/#73): domini locali/privati non recapitan
   fuori dal server anche se la forma dell'indirizzo e' valida. */
test('destinatari su domini locali o privati non sono recapiti veri', function (): void {
    foreach (['ops@ente.local', 'ops@ente.lan', 'ops@ente.internal', 'ops@ente.home'] as $address) {
        $problemi = continuitaBuona()->execute($address, 'continuita@gestore-reale.it', 's3');
        expect($problemi)->toHaveCount(1);
    }
});

/* Cluster AN (#167/#73): forma address con altri destinatari a fianco
   scartati in silenzio, TLD speciali/locali e TLD di una lettera. */
test('cluster AN: destinatari a fianco della forma address non si scartano', function (): void {
    expect(continuitaBuona()->problemiIndirizzi(
        ['address' => 'continuita@gestore-reale.it', 'ops@example.com'],
        'HEALTH_ALERT_EMAIL',
        'gli avvisi',
    ))->not->toBe([]);
    expect(continuitaBuona()->problemiIndirizzi(
        [['address' => 'continuita@gestore-reale.it', 'name' => 'Ops', 'ops@example.com']],
        'HEALTH_ALERT_EMAIL',
        'gli avvisi',
    ))->not->toBe([]);
});

test('cluster AN: TLD speciali, locali o di una lettera non recapitano', function (): void {
    foreach (['ops@ente.arpa', 'ops@ente.alt', 'ops@ente.localdomain', 'ops@home.arpa', 'ops@ente.i'] as $address) {
        $problemi = continuitaBuona()->execute($address, 'continuita@gestore-reale.it', 's3');
        expect($problemi)->toHaveCount(1, $address);
    }
});

/* Cluster BD (#167/#73): example con qualunque TLD e TLD non DNS
   (i2p/bit/exit) non recapitano fuori. */
test('cluster BD: example con altro TLD e TLD non DNS non recapitano', function (): void {
    foreach (['ops@example.it', 'ops@sub.example.eu', 'ops@ente.i2p', 'ops@ente.bit', 'ops@ente.exit'] as $address) {
        $problemi = continuitaBuona()->execute($address, 'continuita@gestore-reale.it', 's3');
        expect($problemi)->toHaveCount(1, $address);
    }
    expect(continuitaBuona()->execute('ops@example-srl.it', 'continuita@gestore-reale.it', 's3'))->toBe([]);
});
