<?php

declare(strict_types=1);

use Modules\Xot\Actions\Backup\CheckBackupDumpStatementsAction;

/*
 * module_quaeris_fila5#169, quarto giro QA avversaria: il dump deve restare
 * confinato nel database scelto anche quando l'istruzione che ne esce e'
 * nascosta dove il terzo giro non guardava — delimitatore personalizzato del
 * client mysql, corpo di trigger/procedure/eventi, SQL dinamico, commenti
 * eseguibili MariaDB, nomi con unicode o che cominciano per cifra.
 * Solo guardia sulle istruzioni: nessun ripristino, nessun processo mysql.
 */

it('rifiuta le istruzioni che escono dal database anche nascoste (quarto giro #169)', function (string $sql): void {
    (new CheckBackupDumpStatementsAction)->execute([$sql]);
})->with([
    'USE dopo DELIMITER $$' => ["DELIMITER \$\$\nUSE altro_db\$\$\nUPDATE t SET x = 1\$\$\n"],
    'USE dopo DELIMITER //' => ["DELIMITER //\nUSE altro_db//\n"],
    'INSERT INTO altro schema nel corpo di un trigger' => ['CREATE TRIGGER trg BEFORE INSERT ON t FOR EACH ROW BEGIN INSERT INTO altro_db.u VALUES (1); END;'],
    'UPDATE altro schema nel corpo di un trigger' => ['CREATE TRIGGER trg BEFORE INSERT ON t FOR EACH ROW BEGIN UPDATE altro_db.u SET x = 1; END;'],
    'CALL altro schema nel corpo di una procedura' => ['CREATE PROCEDURE p() BEGIN CALL altro_db.q(); END;'],
    'UPDATE altro schema nel corpo di un evento' => ['CREATE EVENT e ON SCHEDULE EVERY 1 DAY DO UPDATE altro_db.u SET x = 1;'],
    'INSERT INTO altro schema in un evento ALTER' => ['ALTER EVENT e DO INSERT INTO altro_db.u VALUES (1);'],
    'UPDATE altro schema dopo WITH' => ['WITH c AS (SELECT 1) UPDATE altro_db.u SET x = 1;'],
    'UPDATE altro schema dopo EXPLAIN' => ['EXPLAIN UPDATE altro_db.u SET x = 1;'],
    'tabella di altro schema dopo EXPLAIN' => ['EXPLAIN altro_db.u;'],
    'SQL dinamico PREPARE/EXECUTE' => ["PREPARE s FROM 'USE altro_db'; EXECUTE s;"],
    'FLUSH di server' => ['FLUSH TABLES;'],
    'RESET MASTER' => ['RESET MASTER;'],
    'BINLOG' => ["BINLOG 'abc';"],
    'SET PERSIST_ONLY' => ['SET PERSIST_ONLY max_connections = 1;'],
    'SET GLOBAL dopo altre assegnazioni' => ['SET a = 1, b = 2, c = 3, @@GLOBAL.max_connections = 1;'],
    'ALTER TABLE RENAME senza TO verso altro schema' => ['ALTER TABLE t RENAME altro_db.u;'],
    'RENAME USER' => ['RENAME USER a TO b;'],
    'DELETE con USING altro schema' => ['DELETE FROM t USING altro_db.u WHERE t.id = u.id;'],
    'USE in commento eseguibile MariaDB' => ['/*M!100100 USE altro_db */;'],
    'schema con unicode non quotato' => ["CREATE TABLE altro\xC3\xA9.t (id int);"],
    'schema che comincia per cifra' => ['CREATE TABLE 1altro.t (id int);'],
    'schema tra virgolette doppie qualificato' => ['CREATE TABLE "altro_db"."t" (id int);'],
    'HANDLER su altro schema' => ['HANDLER altro_db.u OPEN;'],
    'CREATE TABLESPACE' => ["CREATE TABLESPACE ts ADD DATAFILE 'x.ibd';"],
    'LOCK INSTANCE' => ['LOCK INSTANCE FOR BACKUP;'],
    'SHOW TABLES di altro schema' => ['SHOW TABLES FROM altro_db;'],
    'sql_mode che cambia la lettura delle stringhe' => ["SET sql_mode = 'NO_BACKSLASH_ESCAPES'; CREATE TABLE t (id int);"],
    'sql_mode costruito a runtime' => ["SET sql_mode = CONCAT('ANSI', '_QUOTES'); CREATE TABLE t (id int);"],
    'TRUNCATE nudo di altro schema in procedura' => ['CREATE PROCEDURE p() BEGIN TRUNCATE altro_db.u; END;'],
])->throws(RuntimeException::class, 'escono dal database');

it('non rompe il dump legittimo con trigger, delimiter e dati ostili (quarto giro #169)', function (): void {
    $sql = "/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;\n"
        ."DELIMITER ;;\n"
        .'CREATE TRIGGER trg BEFORE INSERT ON t FOR EACH ROW BEGIN INSERT INTO log VALUES (NEW.id); UPDATE t SET x = NEW.x; END ;;'."\n"
        ."DELIMITER ;\n"
        ."CREATE TABLE t (id int, note varchar(80) DEFAULT 'USE altro_db;');\n"
        ."INSERT INTO t VALUES (1, 'testo; USE altro_db; DROP DATABASE x') ON DUPLICATE KEY UPDATE id = VALUES(id);\n"
        ."SELECT TRUNCATE(1.234, 2);\n"
        ."LOCK TABLES t WRITE;\nUNLOCK TABLES;\n";

    expect(fn () => (new CheckBackupDumpStatementsAction)->execute([$sql]))
        ->not->toThrow(RuntimeException::class);
});

it('conta solo le CREATE TABLE vere, non quelle in commento, stringa o corpo di procedura (quarto giro #169)', function (): void {
    $guard = new CheckBackupDumpStatementsAction;
    $guard->feed("-- CREATE TABLE finta (id int);\n");
    $guard->feed("INSERT INTO t VALUES ('CREATE TABLE finta2 (id int)');\n");
    $guard->feed('CREATE PROCEDURE p() BEGIN CREATE TABLE dentro (id int); END;'."\n");
    $guard->finish();

    expect($guard->createTableCount())->toBe(0);

    $guard = new CheckBackupDumpStatementsAction;
    $guard->feed("CREATE TABLE a (id int);\nCREATE TEMPORARY TABLE b (id int);\n");
    $guard->finish();

    // Quinto giro: la temporanea sparisce a fine sessione e non prova un
    // ripristino, quindi non conta come CREATE TABLE attesa.
    expect($guard->createTableCount())->toBe(1);
});
