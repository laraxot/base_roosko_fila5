<?php

declare(strict_types=1);

use Modules\Xot\Actions\Backup\CheckBackupDumpStatementsAction;
use Modules\Xot\Actions\Backup\GetBackupDumpTableNamesAction;

/*
 * module_quaeris_fila5#169/#170, quinto giro QA avversaria: il dump entra nel
 * client mysql, quindi anche i comandi del client (shell, source, connect)
 * sono istruzioni eseguibili; una funzione qualificata con un altro schema
 * gira con i diritti del suo definer; LOAD_FILE e le UDF via SONAME leggono
 * il filesystem del server. Le tabelle attese devono essere le CREATE TABLE
 * vere del guardiano, non quelle citate da regex in commenti o stringhe.
 * Nessun ripristino reale, nessun processo mysql.
 */

it('rifiuta comandi client, funzioni qualificate e letture filesystem (quinto giro #169)', function (string $sql): void {
    (new CheckBackupDumpStatementsAction)->execute([$sql]);
})->with([
    'shell del client mysql' => ["CREATE TABLE t (id int);\n\\! id\n"],
    'source del client mysql' => ["source /tmp/altro.sql\nCREATE TABLE t (id int);\n"],
    'system del client mysql' => ["system id\nCREATE TABLE t (id int);\n"],
    'connect del client mysql' => ["connect altro_db\nCREATE TABLE t (id int);\n"],
    'funzione di altro schema' => ['CREATE TABLE t (id int); INSERT INTO t VALUES (altro_db.f());'],
    'funzione di altro schema in SET' => ['SET @x = altro_db.f(); CREATE TABLE t (id int);'],
    'nome in tre parti' => ['CREATE TABLE t (id int); INSERT INTO t SELECT altro_db.u.id FROM u;'],
    'LOAD_FILE' => ["CREATE TABLE t (x blob); INSERT INTO t VALUES (LOAD_FILE('/etc/passwd'));"],
    'UDF via SONAME' => ["CREATE FUNCTION f RETURNS INTEGER SONAME 'lib.so'; CREATE TABLE t (id int);"],
    'SET GLOBAL corpo evento singolo' => ['CREATE EVENT e ON SCHEDULE EVERY 1 DAY DO SET GLOBAL max_connections = 1;'],
    'FLUSH dopo THEN' => ['CREATE PROCEDURE p() BEGIN IF 1 THEN FLUSH TABLES; END IF; END;'],
    'LOAD DATA dopo THEN' => ["CREATE PROCEDURE p() BEGIN IF 1 THEN LOAD DATA INFILE '/tmp/x' INTO TABLE t; END IF; END;"],
    'XA COMMIT' => ["XA COMMIT 'x'; CREATE TABLE t (id int);"],
    'IMPORT TABLESPACE' => ['CREATE TABLE t (id int); ALTER TABLE t IMPORT TABLESPACE;'],
])->throws(RuntimeException::class, 'escono dal database');

it('non rompe alias, decimali e colonne omonime legittime (quinto giro #169)', function (): void {
    $sql = "CREATE TABLE t (id int, `load_file` varchar(10), note varchar(80));\n"
        ."INSERT INTO t (id, `load_file`, note) VALUES (1, 'x', 'a\\\\!b source system');\n"
        ."SELECT a.id, NEW.x FROM t a;\n"
        ."INSERT INTO t VALUES (2, 'y', 'z') ON DUPLICATE KEY UPDATE note = VALUES(note);\n"
        ."SET @x = 1.5;\n";

    expect(fn () => (new CheckBackupDumpStatementsAction)->execute([$sql]))
        ->not->toThrow(RuntimeException::class);
});

it('nomi attesi solo da CREATE TABLE vere persistenti (quinto giro #170)', function (): void {
    $sql = "-- CREATE TABLE finta (id int);\n"
        ."INSERT INTO t VALUES ('CREATE TABLE finta2 (id int)');\n"
        ."CREATE TEMPORARY TABLE temporanea (id int);\n"
        ."CREATE /* commento */ TABLE IF NOT EXISTS `vera``x` (id int);\n"
        ."CREATE TABLE copia AS SELECT * FROM t;\n"
        ."CREATE PROCEDURE p() BEGIN CREATE TABLE dentro (id int); END;\n";

    $result = (new GetBackupDumpTableNamesAction)->execute(str_split($sql, 13));

    expect($result['tables'])->toBe(['vera`x', 'copia'])
        ->and($result['bytes'])->toBe(strlen($sql));
});

it('il guardiano espone i nomi delle CREATE TABLE vere (quinto giro #170)', function (): void {
    $guard = new CheckBackupDumpStatementsAction;
    $guard->feed("CREATE TABLE a (id int);\nCREATE TEMPORARY TABLE b (id int);\nCREATE TABLE c LIKE a;\n");
    $guard->finish();

    expect($guard->createTableCount())->toBe(2)
        ->and($guard->tableNames())->toBe(['a', 'c']);
});

/* Cluster AO QA avversaria (#169): sql_mode che cambia la lettura delle
   stringhe assegnato prima a una variabile utente e poi applicato da li'
   aggirava il controllo sul letterale: con NO_BACKSLASH_ESCAPES il server
   chiude la stringa dove la guardia la vede ancora aperta, e l'istruzione
   nascosta dopo esce dal database scelto. */
it('rifiuta sql_mode pericoloso applicato da variabile utente (cluster AO #169)', function (string $sql): void {
    (new CheckBackupDumpStatementsAction)->execute([$sql]);
})->with([
    'variabile assegnata da letterale' => ["SET @x = 'NO_BACKSLASH_ESCAPES'; SET sql_mode = @x; CREATE TABLE t (id int);"],
    'OLD_SQL_MODE riassegnato da letterale' => ["SET @OLD_SQL_MODE = 'ANSI_QUOTES'; SET SQL_MODE = @OLD_SQL_MODE; CREATE TABLE t (id int);"],
    'variabile mai assegnata nel dump' => ['SET sql_mode = @mai_vista; CREATE TABLE t (id int);'],
    'variabile da SELECT INTO' => ['SELECT modo INTO @x FROM t; SET sql_mode = @x; CREATE TABLE t (id int);'],
])->throws(RuntimeException::class, 'escono dal database');

it('non rompe il ripristino sql_mode di mysqldump da OLD_SQL_MODE (cluster AO #169)', function (): void {
    $sql = "/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;\n"
        ."CREATE TABLE t (id int);\n"
        ."/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;\n";

    expect(fn () => (new CheckBackupDumpStatementsAction)->execute([$sql]))
        ->not->toThrow(RuntimeException::class);
});

/* Cluster BE QA avversaria (#169): sql_mode tra backtick, variabile utente
   quotata (@`x`, @'x') e letterale esadecimale aggiravano il controllo sul
   letterale; STRAIGHT_JOIN qualificato usciva dal database; PREPARE dopo
   REPEAT e il comando client print non erano visti. */
it('rifiuta sql_mode travestito, straight join qualificato e prepare dopo repeat (cluster BE #169)', function (string $sql): void {
    (new CheckBackupDumpStatementsAction)->execute([$sql]);
})->with([
    'sql_mode tra backtick' => ["SET `sql_mode` = 'ANSI_QUOTES'; CREATE TABLE t (id int);"],
    'sql_mode di sessione tra backtick' => ["SET @@session.`sql_mode` = 'NO_BACKSLASH_ESCAPES'; CREATE TABLE t (id int);"],
    'variabile quotata backtick' => ["SET @x = 'ANSI_QUOTES'; SET sql_mode = @`x`; CREATE TABLE t (id int);"],
    'variabile quotata apici' => ["SET @x = 'ANSI_QUOTES'; SET sql_mode = @'x'; CREATE TABLE t (id int);"],
    'sql_mode esadecimale' => ['SET sql_mode = 0x414e53495f51554f544553; CREATE TABLE t (id int);'],
    'straight join altro schema' => ['CREATE TABLE t (id int); SELECT * FROM t STRAIGHT_JOIN altro_db.u ON t.id = u.id;'],
    'prepare dopo repeat' => ["CREATE PROCEDURE p() BEGIN REPEAT PREPARE s FROM 'SELECT 1'; UNTIL 1 END REPEAT; END;"],
    'print del client mysql' => ["print\nCREATE TABLE t (id int);\n"],
])->throws(RuntimeException::class, 'escono dal database');

it('non rompe sql_mode sicuro tra backtick e variabile dimostrata quotata (cluster BE #169)', function (): void {
    $sql = "SET @OLD_SQL_MODE=@@SQL_MODE;\n"
        ."SET `sql_mode` = 'NO_AUTO_VALUE_ON_ZERO';\n"
        ."CREATE TABLE t (id int);\n"
        ."SELECT * FROM t STRAIGHT_JOIN u ON t.id = u.id;\n"
        ."SET sql_mode = @`OLD_SQL_MODE`;\n";

    expect(fn () => (new CheckBackupDumpStatementsAction)->execute([$sql]))
        ->not->toThrow(RuntimeException::class);
});

it('rifiuta sql_mode pericoloso nel corpo di routine ed evento (cluster BE #169)', function (string $sql): void {
    (new CheckBackupDumpStatementsAction)->execute([$sql]);
})->with([
    'sql_mode dopo THEN' => ["CREATE PROCEDURE p() BEGIN IF 1 THEN SET sql_mode = 'ANSI_QUOTES'; END IF; END;"],
    'sql_mode corpo evento singolo' => ["CREATE EVENT e ON SCHEDULE EVERY 1 DAY DO SET sql_mode = 'NO_BACKSLASH_ESCAPES';"],
])->throws(RuntimeException::class, 'escono dal database');

/* Cluster CC QA avversaria (#169): MySQL concatena i letterali stringa
   adiacenti, quindi 'ANSI_' 'QUOTES' e' lo stesso sql_mode pericoloso
   scritto in due pezzi: la guardia guardava solo il primo letterale e
   chiudeva il controllo, il server applicava la concatenazione. */
it('rifiuta sql_mode pericoloso da letterali adiacenti concatenati (cluster CC #169)', function (string $sql): void {
    (new CheckBackupDumpStatementsAction)->execute([$sql]);
})->with([
    'letterali adiacenti' => ["SET sql_mode = 'ANSI_' 'QUOTES'; CREATE TABLE t (id int);"],
    'commento tra i letterali' => ["SET sql_mode = 'NO_BACKSLASH_' /*x*/ 'ESCAPES'; CREATE TABLE t (id int);"],
    'introduttore charset sul secondo' => ["SET sql_mode = 'ANSI_' _utf8mb4'QUOTES'; CREATE TABLE t (id int);"],
    'tre letterali' => ["SET sql_mode = 'ANSI' '_' 'QUOTES'; CREATE TABLE t (id int);"],
])->throws(RuntimeException::class, 'escono dal database');

it('non rompe sql_mode sicuro adiacente e assegnazioni dopo virgola (cluster CC #169)', function (): void {
    $sql = "SET sql_mode = 'STRICT_TRANS_TABLES' ',NO_ENGINE_SUBSTITUTION', @x = 'ANSI_QUOTES';\n"
        ."CREATE TABLE t (id int);\n"
        ."INSERT INTO t VALUES ('ANSI_' 'QUOTES');\n";

    expect(fn () => (new CheckBackupDumpStatementsAction)->execute([$sql]))
        ->not->toThrow(RuntimeException::class);
});
