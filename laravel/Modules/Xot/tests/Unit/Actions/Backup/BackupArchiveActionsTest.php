<?php

declare(strict_types=1);

use Modules\Xot\Actions\Backup\CheckRestoreTargetAction;
use Modules\Xot\Actions\Backup\GetBackupDumpChunksAction;
use Modules\Xot\Actions\Backup\GetBackupDumpsAction;
use Modules\Xot\Tests\Support\BackupArchiveFixture as Fixture;

use function Safe\file_get_contents;
use function Safe\file_put_contents;
use function Safe\gzencode;

/*
 * module_quaeris_fila5#169: il ripristino legge un archivio di spatie/laravel-backup (zip cifrato AES con
 * `db-dumps/<driver>-<database>.sql.gz`). Le Action che lo leggono e controllano il bersaglio si provano
 * senza applicazione e senza database: archivi veri, costruiti con ZipArchive (BackupArchiveFixture).
 */

/**
 * Consuma il generatore fino in fondo e restituisce i byte decompressi.
 */
function backupTestDrain(string $archive, ?string $password = Fixture::PASSWORD): string
{
    $out = '';
    foreach ((new GetBackupDumpChunksAction)->execute($archive, Fixture::ENTRY, $password) as $chunk) {
        $out .= $chunk;
    }

    return $out;
}

/**
 * Intero little endian di `$length` byte (le intestazioni dello zip).
 */
function backupTestLittleEndian(string $raw, int $offset, int $length): int
{
    $value = 0;
    for ($i = 0; $i < $length; $i++) {
        $value |= ord($raw[$offset + $i]) << (8 * $i);
    }

    return $value;
}

afterEach(function (): void {
    Fixture::cleanup();
});

it('elenca i dump con il database di origine, senza bisogno della password', function (): void {
    $archive = Fixture::make([
        Fixture::ENTRY => gzencode('SELECT 1;'),
        'db-dumps/mysql-esempio_utenti.sql.gz' => gzencode('SELECT 2;'),
    ]);

    expect((new GetBackupDumpsAction)->execute($archive))->toBe([
        Fixture::ENTRY => 'esempio_dati',
        'db-dumps/mysql-esempio_utenti.sql.gz' => 'esempio_utenti',
    ]);
});

it('rifiuta un file che non e\' uno zip', function (): void {
    $path = Fixture::directory().'/backup-restore-nozip.zip';
    file_put_contents($path, 'non sono uno zip');

    (new GetBackupDumpsAction)->execute($path);
})->throws(RuntimeException::class, 'Impossibile aprire');

it('rifiuta un archivio senza dump di database', function (): void {
    (new GetBackupDumpsAction)->execute(Fixture::make([]));
})->throws(RuntimeException::class, 'nessun dump');

it('rifiuta un dump in un formato che non sa verificare', function (): void {
    (new GetBackupDumpsAction)->execute(Fixture::make(['db-dumps/mysql-esempio_dati.sql' => 'SELECT 1;']));
})->throws(RuntimeException::class, 'formato atteso');

it('restituisce il dump decompresso, identico all\'originale', function (): void {
    $sql = "CREATE TABLE `t` (`id` int);\n".str_repeat("INSERT INTO `t` VALUES (1);\n", 20_000);
    $archive = Fixture::make([Fixture::ENTRY => gzencode($sql)]);

    expect(backupTestDrain($archive))->toBe($sql);
});

it('legge anche un archivio non cifrato (backup senza password)', function (): void {
    $archive = Fixture::make([Fixture::ENTRY => gzencode('SELECT 1;')], password: null);

    expect(backupTestDrain($archive, password: null))->toBe('SELECT 1;');
});

it('con la password sbagliata o assente non restituisce nulla', function (?string $password): void {
    $archive = Fixture::make([Fixture::ENTRY => gzencode('SELECT 1;')]);

    backupTestDrain($archive, $password);
})->with([
    'sbagliata' => ['un-altra-password'],
    'assente' => [null],
])->throws(RuntimeException::class);

it('un gzip troncato dentro uno zip valido e\' un errore, non un dump a meta\'', function (): void {
    $gz = gzencode(str_repeat("INSERT INTO `t` VALUES (1);\n", 5_000));
    $archive = Fixture::make([Fixture::ENTRY => substr($gz, 0, intdiv(strlen($gz), 2))]);

    backupTestDrain($archive);
})->throws(RuntimeException::class, 'troncato');

it('un byte alterato nella voce cifrata e\' un errore', function (): void {
    $archive = Fixture::make([Fixture::ENTRY => gzencode(str_repeat("INSERT INTO `t` VALUES (1);\n", 5_000))]);
    $raw = file_get_contents($archive);
    // Intestazione locale dello zip: dimensione compressa a +18, lunghezza nome a +26 e extra a +28.
    $header = (int) strpos($raw, "PK\x03\x04");
    $position = $header + 30 + backupTestLittleEndian($raw, $header + 26, 2) + backupTestLittleEndian($raw, $header + 28, 2)
        + intdiv(backupTestLittleEndian($raw, $header + 18, 4), 2);
    file_put_contents($archive, substr_replace($raw, chr(ord($raw[$position]) ^ 0xFF), $position, 1));

    // Fuori da Laravel un avviso di lettura non e' un'eccezione: lo si rende tale come fa l'applicazione.
    set_error_handler(static fn (int $level, string $message): never => throw new ErrorException($message, 0, $level));
    try {
        backupTestDrain($archive);
    } finally {
        restore_error_handler();
    }
})->throws(RuntimeException::class);

it('rifiuta un dump che esce dal database scelto', function (string $statement): void {
    $archive = Fixture::make([Fixture::ENTRY => gzencode("CREATE TABLE t (id int);\n{$statement}\nINSERT INTO t VALUES (1);\n")]);

    backupTestDrain($archive);
})->with([
    'USE' => ['USE `esempio_dati`;'],
    'CREATE DATABASE' => ['create database x;'],
    'DROP SCHEMA' => ['  DROP SCHEMA y;'],
])->throws(RuntimeException::class, 'escono dal database');

it('vede l\'istruzione che esce dal database anche se a cavallo di due pezzi', function (): void {
    $archive = Fixture::make([Fixture::ENTRY => gzencode('-- '.str_repeat('a', 65_536 - 10)."\nUSE `x`;\n")]);

    backupTestDrain($archive);
})->throws(RuntimeException::class, 'escono dal database');

it('rifiuta un dump che esce dal database anche senza inizio riga (terzo giro #169)', function (string $sql): void {
    $archive = Fixture::make([Fixture::ENTRY => gzencode($sql)]);

    backupTestDrain($archive);
})->with([
    'USE dopo punto e virgola sulla stessa riga' => ["CREATE TABLE t (id int); USE altro_db; DROP TABLE t;\n"],
    'CREATE TABLE qualificato con altro schema' => ["CREATE TABLE altro_db.t (id int);\n"],
    'DROP TABLE qualificato' => ["DROP TABLE IF EXISTS altro_db.t;\n"],
    'INSERT INTO qualificato' => ["INSERT INTO altro_db.t VALUES (1);\n"],
    'vista su altro schema' => ["CREATE VIEW v AS SELECT * FROM altro_db.t;\n"],
    'USE in commento eseguibile' => ["/*!50003 USE altro_db */;\n"],
    'GRANT su altro schema' => ["GRANT ALL ON altro_db.* TO 'u'@'%';\n"],
    'CREATE DATABASE dopo punto e virgola' => ["SELECT 1; CREATE DATABASE altro_db;\n"],
    'trigger su tabella di altro schema' => ["CREATE TRIGGER trg BEFORE INSERT ON altro_db.t FOR EACH ROW SET NEW.id = 1;\n"],
    'foreign key verso altro schema' => ["CREATE TABLE t (id int, FOREIGN KEY (id) REFERENCES altro_db.u (id));\n"],
])->throws(RuntimeException::class, 'escono dal database');

it('non scambia per istruzioni i dati e le definizioni legittime di mysqldump (terzo giro #169)', function (): void {
    $sql = "-- MySQL dump\n"
        ."/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;\n"
        ."CREATE TABLE `t` (`id` int, `testo` varchar(255));\n"
        ."INSERT INTO `t` VALUES (1,'testo; USE altro_db; DROP DATABASE x'),(2,'CREATE TABLE altro_db.t');\n"
        ."/*!50003 CREATE*/ /*!50017 DEFINER=`u`@`%`*/ /*!50003 TRIGGER `trg` BEFORE INSERT ON `t` FOR EACH ROW SET NEW.id = OLD.id */;;\n"
        ."CREATE VIEW `v` AS SELECT `a`.`id` FROM `t` `a` JOIN `t` `b` ON `a`.`id` = `b`.`id`;\n";
    $archive = Fixture::make([Fixture::ENTRY => gzencode($sql)]);

    expect(backupTestDrain($archive))->toBe($sql);
});

it('due dump dello stesso database di origine sono ambigui, anche con driver diverso (terzo giro #170)', function (): void {
    $archive = Fixture::make([
        'db-dumps/mysql-esempio_dati.sql.gz' => gzencode("CREATE TABLE a (id int);\n"),
        'db-dumps/mariadb-esempio_dati.sql.gz' => gzencode("CREATE TABLE b (id int);\n"),
    ]);

    (new GetBackupDumpsAction)->execute($archive);
})->throws(RuntimeException::class, 'ambig');

it('non scambia per un\'istruzione un USE dentro una riga di dati', function (): void {
    $sql = "INSERT INTO t VALUES ('please USE this; and DROP DATABASE x');\n";
    $archive = Fixture::make([Fixture::ENTRY => gzencode($sql)]);

    expect(backupTestDrain($archive))->toBe($sql);
});

it('un bersaglio senza il suffisso _restore_test non e\' ammesso, qualunque sia il nome', function (string $target): void {
    (new CheckRestoreTargetAction)->execute('mysql', 'esempio_dati', $target);
})->with([
    'database vivo' => ['esempio_dati'],
    'solo _test' => ['esempio_dati_test'],
    'suffisso in mezzo' => ['esempio_restore_test_dati'],
    'solo il suffisso' => ['_restore_test'],
    'con un apice' => ["x'; DROP DATABASE y; --_restore_test"],
    'con un punto' => ['altro.esempio_restore_test'],
    'con un trattino' => ['esempio-dati_restore_test'],
    'troppo lungo' => [str_repeat('a', 51).'_restore_test'],
])->throws(InvalidArgumentException::class, 'non e\' un bersaglio ammesso');

it('il bersaglio non puo\' essere il database del dump', function (): void {
    (new CheckRestoreTargetAction)->execute('mysql', 'esempio_restore_test', 'esempio_restore_test');
})->throws(InvalidArgumentException::class, 'stesso database del dump');

it('rifiuta dump che escono dal database via DELIMITER, SQL dinamico o routine (quarto giro #170)', function (string $sql): void {
    $archive = Fixture::make([Fixture::ENTRY => gzencode($sql)]);

    backupTestDrain($archive);
})->with([
    'DELIMITER dollaro poi USE' => ["DELIMITER \$\$\nUSE altro_db \$\$\nDROP TABLE vittime \$\$\nDELIMITER ;\n"],
    'DELIMITER barra poi USE' => ["DELIMITER //\nCREATE TABLE t (id int) //\nUSE altro_db //\nDELIMITER ;\n"],
    'PREPARE da stringa' => ["CREATE TABLE t (id int);\nSET @s = 'USE altro_db';\nPREPARE stmt FROM @s;\nEXECUTE stmt;\n"],
    'EXECUTE IMMEDIATE' => ["CREATE TABLE t (id int);\nEXECUTE IMMEDIATE 'USE altro_db';\n"],
    'UPDATE altro schema in procedura' => ["CREATE PROCEDURE p() BEGIN UPDATE altro_db.t SET id = 1; END;\n"],
    'CALL altro schema in procedura' => ["CREATE PROCEDURE p() BEGIN CALL altro_db.p(); END;\n"],
    'UPDATE altro schema in trigger senza BEGIN' => ["CREATE TRIGGER trg BEFORE UPDATE ON t FOR EACH ROW UPDATE altro_db.u SET id = NEW.id;\n"],
    'UPDATE altro schema dopo WITH' => ["WITH c AS (SELECT 1 AS id) UPDATE altro_db.t SET id = 1;\n"],
    'RENAME senza TO verso altro schema' => ["ALTER TABLE t RENAME altro_db.t;\n"],
    'SET PERSIST_ONLY' => ["SET PERSIST_ONLY max_connections = 1;\nCREATE TABLE t (id int);\n"],
    'SET @@persist' => ["SET @@persist.max_connections = 1;\nCREATE TABLE t (id int);\n"],
    'BINLOG' => ["BINLOG 'AAAA';\nCREATE TABLE t (id int);\n"],
    'FLUSH PRIVILEGES' => ["FLUSH PRIVILEGES;\nCREATE TABLE t (id int);\n"],
    'HANDLER altro schema' => ["HANDLER altro_db.t OPEN;\n"],
    'tabella FEDERATED verso fuori' => ["CREATE TABLE t (id int) ENGINE=FEDERATED CONNECTION='mysql://u@host/altro_db/t';\n"],
    'DATA DIRECTORY fuori dal database' => ["CREATE TABLE t (id int) DATA DIRECTORY = '/tmp/altro';\n"],
])->throws(RuntimeException::class, 'escono dal database');

it('DELIMITER punto e virgola doppio di mysqldump e routine locali restano legittimi (quarto giro #170)', function (): void {
    $sql = "CREATE TABLE `t` (`id` int, `update` varchar(10));\n"
        ."DELIMITER ;;\n"
        ."CREATE TRIGGER `trg` BEFORE UPDATE ON `t` FOR EACH ROW BEGIN UPDATE `t` SET `id` = NEW.id; END;;\n"
        ."DELIMITER ;\n"
        ."INSERT INTO `t` VALUES (1, 'DELIMITER \$\$ USE altro_db');\n";
    $archive = Fixture::make([Fixture::ENTRY => gzencode($sql)]);

    expect(backupTestDrain($archive))->toBe($sql);
});
