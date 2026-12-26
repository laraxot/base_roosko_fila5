<?php

declare(strict_types=1);

namespace Modules\Xot\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;

class ImportMdbToMySQL extends Command
{
    /**
     * Il nome e la firma del comando.
     *
     * @var string
     */
    protected $signature = 'xot:import-mdb-to-mysql';

    /**
     * La descrizione del comando.
     *
     * @var string
     */
    protected $description = 'Importa un file .mdb in MySQL';

    /**
     * Esegui il comando.
     */
    public function handle(): int
    {
        $mdbFile = $this->ask('Inserisci il percorso del file .mdb');
        if (! is_string($mdbFile)) {
            throw new \RuntimeException('Il percorso del file deve essere una stringa');
        }

        $mysqlDb = $this->ask('Inserisci il nome del database MySQL');
        if (! is_string($mysqlDb)) {
            throw new \RuntimeException('Il nome del database deve essere una stringa');
        }

        $this->info("File .mdb: {$mdbFile}");
        $this->info("Database MySQL: {$mysqlDb}");

        $this->info('Esportando tabelle dal file .mdb...');
        $tables = $this->exportTablesToSQL($mdbFile);
        if (empty($tables)) {
            $this->error('Nessuna tabella trovata nel file .mdb');

            return Command::FAILURE;
        }

        $this->info('Importando le tabelle in MySQL...');
        $this->importTablesIntoMySQL($tables, $mysqlDb);

        $this->info('Importazione completata con successo!');

        return Command::SUCCESS;
    }

    /**
     * Esporta tutte le tabelle dal file .mdb in formato SQL.
     *
     * Comandi con argomenti in array (Process), niente shell: prima nomi di file e tabelle finivano dentro una
     * stringa passata a shell_exec() e un nome con spazi o `;` rompeva (o iniettava) il comando.
     *
     * @return array<int, string>
     */
    private function exportTablesToSQL(string $mdbFile): array
    {
        $list = Process::run(['mdb-tables', '-1', $mdbFile]);
        if (! $list->successful()) {
            $this->error(trim($list->errorOutput()));

            return [];
        }

        $schema = Process::run(['mdb-schema', $mdbFile, 'mysql']);
        $tables = [];
        foreach (explode("\n", trim($list->output())) as $table) {
            $table = trim($table);
            if ($table === '') {
                continue;
            }

            $export = Process::run(['mdb-export', '-I', 'mysql', $mdbFile, $table]);
            if (! $export->successful()) {
                $this->warn("Tabella {$table} non esportata: ".trim($export->errorOutput()));

                continue;
            }
            $tables[] = $table;
            File::put($this->sqlFile($table), $schema->output().$export->output());
        }

        return $tables;
    }

    /**
     * Importa le tabelle in MySQL.
     *
     * @param  array<int, string>  $tables
     */
    private function importTablesIntoMySQL(array $tables, string $mysqlDb): void
    {
        foreach ($tables as $table) {
            $result = Process::input(File::get($this->sqlFile($table)))->run(['mysql', '-u', 'root', $mysqlDb]);
            if (! $result->successful()) {
                $this->warn("Tabella {$table} non importata: ".trim($result->errorOutput()));
            }
        }
    }

    private function sqlFile(string $table): string
    {
        return storage_path('app/'.Str::slug($table, '_').'.sql');
    }
}
