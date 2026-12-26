<?php

declare(strict_types=1);

namespace Modules\User\Console\Commands;

use Illuminate\Console\Command;
use Modules\User\Actions\Auth\AssessMfaEnrollmentComplianceAction;

use function Safe\file_get_contents;
use function Safe\json_decode;
use function Safe\json_encode;

/**
 * Caller runtime audit enrollment MFA
 * (quaeris-tv/base_quaeris_fila5#329, swarm11-a): l'Action era orfana.
 * JSON {accounts, required_roles} dichiarato (solo id opachi e flag,
 * mai segreti); policy ed enrollment reali restano esterni
 * ready_for_approval. Uscite: 0 compliant, 2 blocked, 1 input.
 */
final class MfaEnrollmentComplianceCheckCommand extends Command
{
    public const int BLOCKED = 2;

    protected $signature = 'user:mfa-enrollment-check {file : JSON {accounts, required_roles} dichiarato}';

    protected $description = 'Audit conformita enrollment MFA su censimento dichiarato, senza segreti (#329)';

    public function handle(AssessMfaEnrollmentComplianceAction $action): int
    {
        $path = $this->argument('file');
        if (! is_string($path) || ! is_file($path) || ! is_readable($path)) {
            $this->error('file_illeggibile');

            return Command::FAILURE;
        }
        try {
            $input = json_decode(file_get_contents($path), true);
        } catch (\Throwable) {
            $input = null;
        }
        if (! is_array($input)) {
            $this->error('json_non_valido');

            return Command::FAILURE;
        }
        $accounts = [];
        foreach (is_array($input['accounts'] ?? null) ? $input['accounts'] : [] as $row) {
            if (is_array($row)) {
                $typed = [];
                foreach ($row as $k => $v) {
                    $typed[(string) $k] = $v;
                }
                $accounts[] = $typed;
            }
        }
        $roles = null;
        if (is_array($input['required_roles'] ?? null)) {
            $roles = [];
            foreach ($input['required_roles'] as $role) {
                if (! is_string($role)) {
                    $roles = null;
                    break;
                }
                $roles[] = $role;
            }
        }
        $result = $action->execute($accounts, $roles);
        $this->line((string) json_encode($result, JSON_UNESCAPED_SLASHES));

        return $result['status'] === 'compliant' ? Command::SUCCESS : self::BLOCKED;
    }
}
