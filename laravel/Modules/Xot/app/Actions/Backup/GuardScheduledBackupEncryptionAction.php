<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use Illuminate\Support\Facades\Log;
use Spatie\QueueableAction\QueueableAction;

/**
 * A08-05 sul percorso ordinario: il backup schedulato parte solo
 * con archivio cifrato. Prima `backup:run` era schedulato senza
 * condizioni e senza BACKUP_ARCHIVE_PASSWORD produceva un archivio
 * in chiaro, con il solo avviso del controllo di salute.
 *
 * Stesse regole minime di BackupConfigurationCheck per la password
 * (presente, non segnaposto, almeno 16 caratteri, non ripetuta) e
 * algoritmo di cifratura non disattivato. Il valore della password
 * non esce mai: i blocker nominano solo il motivo. Il rifiuto si
 * registra nel log, cosi' una notte senza backup non e' silenziosa.
 */
final class GuardScheduledBackupEncryptionAction
{
    use QueueableAction;

    /**
     * @return array{allowed: bool, blockers: list<string>}
     */
    public function execute(): array
    {
        $blockers = [];
        $password = config('backup.backup.password');
        if (! is_string($password) || trim($password) === '') {
            $blockers[] = 'backup_archive_password_missing';
        } elseif (self::isPlaceholder($password)) {
            $blockers[] = 'backup_archive_password_placeholder';
        } elseif (strlen(trim($password)) < 16) {
            $blockers[] = 'backup_archive_password_too_short';
        } elseif (count(array_unique(str_split(trim($password)))) <= 4) {
            $blockers[] = 'backup_archive_password_predictable';
        }

        $encryption = config('backup.backup.encryption');
        if ($encryption === 'none' || $encryption === false || $encryption === null || $encryption === '') {
            $blockers[] = 'backup_archive_encryption_disabled';
        }

        return ['allowed' => $blockers === [], 'blockers' => $blockers];
    }

    /**
     * Filtro dello scheduler (`when`): false = backup non parte,
     * con motivo registrato. Valutato solo alla scadenza.
     */
    public function scheduledRunAllowed(): bool
    {
        $gate = $this->execute();
        if (! $gate['allowed']) {
            Log::warning('[Backup] backup schedulato non avviato: archivio non cifrato (A08-05)', [
                'blockers' => $gate['blockers'],
            ]);
        }

        return $gate['allowed'];
    }

    private static function isPlaceholder(string $password): bool
    {
        $value = trim($password);

        return str_starts_with($value, '__') && str_ends_with($value, '__')
            || str_starts_with($value, '${') && str_ends_with($value, '}')
            || in_array(mb_strtolower($value), ['changeme', 'change-me', 'todo', 'placeholder', 'password'], true);
    }
}
