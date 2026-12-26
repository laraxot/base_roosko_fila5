<?php

declare(strict_types=1);

namespace Modules\User\Actions\Passport;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\User\Models\OauthClient;
use Spatie\QueueableAction\QueueableAction;

/**
 * Decisione D1 #157 (Marco, 2026-12-17): revocare un issuer/client OAuth
 * e' SEMPRE totale e immediato: client, tutti gli access token e tutti i
 * refresh token collegati, in una transazione, con audit su log. Il
 * vecchio flag `$revokeTokens=false` lasciava token vivi di un client
 * revocato: resta nella firma per compatibilita' dei chiamanti ma viene
 * ignorato. Procedura: revocare il client, verificare nel log
 * `passport.issuer_revoked` i conteggi, riemettere un client nuovo con
 * segreto nuovo (mai riattivare il revocato). Idempotente: una seconda
 * revoca non fallisce e conteggia zero token nuovi.
 *
 * @see docs/contracts/oauth-client-e-token.md
 *
 * @contract docs/contracts/oauth-client-e-token.md
 */
class RevokeClientAction
{
    use QueueableAction;

    public function execute(OauthClient|string $client, bool $revokeTokens = true): bool
    {
        if (is_string($client)) {
            $client = OauthClient::query()->find($client);
        }
        if (! $client instanceof OauthClient) {
            return false;
        }

        $connection = $client->getConnectionName();
        [$accessRevoked, $refreshRevoked] = DB::connection($connection)->transaction(function () use ($client, $connection): array {
            $accessIds = DB::connection($connection)->table('oauth_access_tokens')
                ->where('client_id', $client->id)->where('revoked', false)->pluck('id');
            $access = DB::connection($connection)->table('oauth_access_tokens')
                ->where('client_id', $client->id)->where('revoked', false)
                ->update(['revoked' => true]);
            $refresh = 0;
            if ($accessIds->isNotEmpty()) {
                $refresh = DB::connection($connection)->table('oauth_refresh_tokens')
                    ->whereIn('access_token_id', $accessIds)->where('revoked', false)
                    ->update(['revoked' => true]);
            }
            // Refresh di access token gia' revocati in precedenza: anche
            // quelli devono morire con l'issuer.
            $allAccessIds = DB::connection($connection)->table('oauth_access_tokens')
                ->where('client_id', $client->id)->pluck('id');
            if ($allAccessIds->isNotEmpty()) {
                $refresh += DB::connection($connection)->table('oauth_refresh_tokens')
                    ->whereIn('access_token_id', $allAccessIds)->where('revoked', false)
                    ->update(['revoked' => true]);
            }
            $client->revoked = true;
            $client->save();

            return [$access, $refresh];
        });

        Log::warning('passport.issuer_revoked', [
            'client_id' => (string) $client->id,
            'access_tokens_revoked' => $accessRevoked,
            'refresh_tokens_revoked' => $refreshRevoked,
        ]);

        return true;
    }
}
