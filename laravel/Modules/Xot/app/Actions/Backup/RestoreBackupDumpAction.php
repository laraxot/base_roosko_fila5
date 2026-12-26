<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use Illuminate\Support\Facades\Process;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * Manda un dump gia' verificato al client `mysql`, dentro un database di prova (module_quaeris_fila5#169).
 *
 * La password del server passa nell'ambiente del processo (`MYSQL_PWD`), mai negli argomenti, dove
 * la vedrebbe chiunque faccia `ps`. Il dump arriva dal generatore di GetBackupDumpChunksAction:
 * decompresso al volo, senza file in chiaro su disco. Il chiamante deve avere gia' passato
 * CheckRestoreTargetAction: qui non si controlla il bersaglio.
 *
 * Quinto giro QA avversaria (#170): server e credenziali vengono dal resolver
 * condiviso (GetMysqlConnectionSettingsAction), quindi DB_URL e la sua query,
 * socket Unix e SSL sono quelli che Laravel aprirebbe. Prima si leggevano
 * solo host/porta/utente dei campi singoli: con DB_URL o socket la prova
 * andava in TCP sul server sbagliato, o senza la verifica SSL dichiarata.
 */
final class RestoreBackupDumpAction
{
    use QueueableAction;

    /**
     * @param  \Generator<int, string>  $chunks
     *
     * @throws \RuntimeException se `mysql` esce con errore
     */
    public function execute(string $connection, string $targetDatabase, \Generator $chunks): void
    {
        // Bersaglio esplicito e validato: --no-defaults (prima opzione)
        // chiude i file di opzioni ambientali, dove un init-command puo'
        // cambiare database prima del dump (quarto giro #170).
        if (preg_match('/^[A-Za-z0-9_]{1,50}_restore_test$/', $targetDatabase) !== 1) {
            throw new \RuntimeException("Il bersaglio «{$targetDatabase}» non e' un database di prova _restore_test.");
        }

        $resolved = (new GetMysqlConnectionSettingsAction)->execute($connection);
        $settings = $resolved['settings'];
        if ($settings === null) {
            throw new \RuntimeException($resolved['error'] ?? "La connessione «{$connection}» non e' ripristinabile.");
        }

        $command = [
            'mysql',
            '--no-defaults',
            '--default-character-set='.$settings['charset'],
        ];
        if ($settings['socket'] !== '') {
            $command[] = '--protocol=socket';
            $command[] = '--socket='.$settings['socket'];
        } else {
            $command[] = '--protocol=tcp';
            $command[] = '--host='.$settings['host'];
            $command[] = '--port='.$settings['port'];
        }
        $command[] = '--user='.$settings['username'];
        if ($settings['ssl_ca'] !== '') {
            $command[] = '--ssl-ca='.$settings['ssl_ca'];
        }
        if ($settings['ssl_cert'] !== '') {
            $command[] = '--ssl-cert='.$settings['ssl_cert'];
        }
        if ($settings['ssl_key'] !== '') {
            $command[] = '--ssl-key='.$settings['ssl_key'];
        }
        $sslMode = $settings['ssl_mode'] !== ''
            ? $settings['ssl_mode']
            : ($settings['ssl_ca'] !== '' ? 'VERIFY_CA' : '');
        if ($sslMode !== '') {
            $command[] = '--ssl-mode='.$sslMode;
        }
        $command[] = $targetDatabase;

        $result = Process::env(['MYSQL_PWD' => $settings['password']])
            ->input($chunks)
            ->forever()
            ->run($command);

        if ($result->failed()) {
            throw new \RuntimeException('mysql e\' uscito con errore '.($result->exitCode() ?? -1).': '.mb_substr(trim($result->errorOutput()), 0, 500));
        }
    }
}
