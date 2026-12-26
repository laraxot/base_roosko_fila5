<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Actions\Backup;

use Modules\Xot\Actions\Backup\GetBackupDumpTableNamesAction;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * module_quaeris_fila5#170: le tabelle attese da un dump sono la base della
 * verifica post-ripristino. Un dump senza CREATE TABLE attende zero tabelle
 * (e il comando lo rifiuta); un CREATE TABLE in un commento non conta.
 */

test('estrae i nomi, anche qualificati e a cavallo dei pezzi, senza duplicati', function (): void {
    $sql = "CREATE TABLE `utenti` (id int);\n"
        ."CREATE TABLE IF NOT EXISTS `esempio_dati`.`risposte` (id int);\n"
        ."CREATE TABLE utenti (id int);\n";
    $chunks = str_split($sql, 17);

    $result = (new GetBackupDumpTableNamesAction)->execute($chunks);

    expect($result['tables'])->toBe(['utenti', 'risposte'])
        ->and($result['bytes'])->toBe(strlen($sql));
});

test('commenti e insert non creano tabelle attese', function (): void {
    $sql = "-- CREATE TABLE finta (id int);\nINSERT INTO t VALUES ('CREATE TABLE altra');\n";

    $result = (new GetBackupDumpTableNamesAction)->execute([$sql]);

    expect($result['tables'])->toBe([]);
});

test('tabelle attese anche da CTAS, LIKE e stessa riga dopo punto e virgola (quarto giro #170)', function (): void {
    $sql = "CREATE TABLE copia AS SELECT * FROM t;\n"
        ."CREATE TABLE simile LIKE t;\n"
        ."CREATE TABLE t (id int); CREATE TABLE altra (id int);\n";

    $result = (new GetBackupDumpTableNamesAction)->execute([$sql]);

    expect($result['tables'])->toBe(['copia', 'simile', 't', 'altra']);
});
