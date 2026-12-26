<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Spatie\QueueableAction\QueueableAction;

/**
 * Conformita' enrollment MFA degli utenti piattaforma
 * (quaeris-tv/base_quaeris_fila5#329, M25 T01, NT artt. 6 e 8.1).
 *
 * L'impianto MFA esiste (Filament AppAuthentication: enrollment, reset,
 * pannello con MFA obbligatoria in produzione, guardia CanonicalMfaSystem).
 * Qui sta l'audit ripetibile: data la policy dichiarata (ruoli per cui il
 * secondo fattore e' obbligatorio; null/vuota = non dichiarata = blocked,
 * nessun ruolo inventato) e lo stato dichiarato degli account (id opaco,
 * ruoli, attivo, secondo fattore attivo), elenca chi e' obbligato e non
 * ancora arruolato. Nessun segreto, codice di recupero o dato personale
 * entra o esce da questa Action: solo id e conteggi. Utenti inattivi o
 * senza ruoli obbligati non sono violazioni; stato non dichiarato
 * (mfa_enabled assente) conta come non arruolato, fail-closed.
 */
final class AssessMfaEnrollmentComplianceAction
{
    use QueueableAction;

    /**
     * @param  list<array<string, mixed>>  $accounts  {id, roles: list<string>, active: bool, mfa_enabled: bool}
     * @param  list<string>|null  $requiredRoles  ruoli con MFA obbligatoria, dichiarati da chi governa
     * @return array{status: string, blockers: list<string>, required_count: int, compliant_count: int, non_compliant_ids: list<int|string>}
     */
    public function execute(array $accounts, ?array $requiredRoles): array
    {
        $required = [];
        foreach (($requiredRoles ?? []) as $role) {
            // #329 swarm11-a: ruolo segnaposto non e' policy; confronto
            // ruoli case-insensitive (Admin != esenzione da admin).
            if (is_string($role) && trim($role) !== '' && ! self::isPlaceholder($role)) {
                $required[mb_strtolower(trim($role))] = true;
            }
        }
        if ($required === []) {
            return [
                'status' => 'blocked',
                'blockers' => ['mfa_required_roles_not_declared'],
                'required_count' => 0,
                'compliant_count' => 0,
                'non_compliant_ids' => [],
            ];
        }
        $blockers = [];
        // #329 round5: un censimento vuoto non e evidenza di conformita.
        if ($accounts === []) {
            $blockers[] = 'mfa_accounts_not_declared';
        }
        $requiredCount = 0;
        $compliantCount = 0;
        $nonCompliant = [];
        $seenIds = [];
        foreach ($accounts as $index => $account) {
            $id = $account['id'] ?? null;
            if (! is_int($id) && ! (is_string($id) && trim($id) !== '' && ! self::isPlaceholder($id))) {
                $blockers[] = 'mfa_account_id_missing:'.$index;

                continue;
            }
            if (isset($seenIds[(string) $id])) {
                $blockers[] = 'mfa_account_duplicated:'.$index;

                continue;
            }
            $seenIds[(string) $id] = true;
            // #329 round5: materiale segreto nelle righe rifiutato, mai
            // trasportato dall'audit (solo id opachi e flag).
            foreach (array_keys($account) as $key) {
                $name = is_string($key) ? strtolower($key) : '';
                if (str_contains($name, 'secret') || str_contains($name, 'password')
                    || str_contains($name, 'recovery') || str_contains($name, 'otp')
                    || str_contains($name, 'token') || str_contains($name, 'totp')
                    || str_contains($name, 'passphrase') || str_contains($name, 'api_key')
                    || str_contains($name, 'private') || str_contains($name, 'backup_code')
                    || str_contains($name, 'seed')) {
                    $blockers[] = 'mfa_secret_material_not_accepted:'.$index;
                    break;
                }
            }
            if (! is_bool($account['active'] ?? null)) {
                // Stato attivo non dichiarato: non si assume inattivo (fail-open).
                $blockers[] = 'mfa_account_active_not_declared:'.$index;

                continue;
            }
            if ($account['active'] !== true) {
                continue;
            }
            if (! is_array($account['roles'] ?? null)) {
                // Ruoli illeggibili su account attivo: non si assume non obbligato.
                $blockers[] = 'mfa_account_roles_not_declared:'.$index;

                continue;
            }
            $roles = $account['roles'];
            $obliged = false;
            foreach ($roles as $role) {
                if (! is_string($role) || trim($role) === '') {
                    // #329 swarm11-a: voce ruolo illeggibile su attivo: non
                    // si assume non obbligato.
                    $blockers[] = 'mfa_account_roles_not_declared:'.$index;

                    continue;
                }
                if (isset($required[mb_strtolower(trim($role))])) {
                    $obliged = true;
                }
            }
            if (! $obliged) {
                continue;
            }
            $requiredCount++;
            if (($account['mfa_enabled'] ?? null) === true) {
                $compliantCount++;
            } else {
                $nonCompliant[] = $id;
            }
        }
        if ($nonCompliant !== []) {
            $blockers[] = 'mfa_enrollment_missing';
        }
        $blockers = array_values(array_unique($blockers));

        return [
            'status' => $blockers === [] ? 'compliant' : 'blocked',
            'blockers' => $blockers,
            'required_count' => $requiredCount,
            'compliant_count' => $compliantCount,
            'non_compliant_ids' => $nonCompliant,
        ];
    }

    private static function isPlaceholder(string $value): bool
    {
        $compact = str_replace([' ', '_', '.'], '-', mb_strtolower(trim($value)));

        return in_array($compact, ['todo', 'tbd', 'placeholder', 'segnaposto', 'xxx', 'n-a',
            'da-compilare', 'da-assegnare', 'da-definire', 'ready-for-approval'], true)
            || str_starts_with($compact, 'todo-') || str_ends_with($compact, '-todo');
    }
}
