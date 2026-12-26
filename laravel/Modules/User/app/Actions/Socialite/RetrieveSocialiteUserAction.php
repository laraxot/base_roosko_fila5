<?php

declare(strict_types=1);
/**
 * @see https://github.com/DutchCodingCompany/filament-socialite
 */

namespace Modules\User\Actions\Socialite;

use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Modules\User\Models\SocialiteUser;
use Modules\User\Models\SsoProvider;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_replace;

/**
 * @see docs/contracts/retrieve-socialite-user-action.md
 *
 * @contract docs/contracts/retrieve-socialite-user-action.md
 */
class RetrieveSocialiteUserAction
{
    use QueueableAction;

    /**
     * Execute the action.
     */
    public function execute(string $provider, SocialiteUserContract $user): ?SocialiteUser
    {
        if (empty($provider)) {
            throw new \InvalidArgumentException('Il provider non può essere vuoto');
        }

        $providerId = $user->getId();
        if (! is_string($providerId) && ! is_int($providerId)) {
            throw new \RuntimeException('L\'ID del provider deve essere una stringa o un intero');
        }
        if (SsoProvider::trimUnicodeBorders((string) $providerId) === '') {
            // Id vuoto: nessun collegamento da cercare, mai il primo con
            // provider_id vuoto in tabella (#122, quarto giro).
            return null;
        }

        // Id con spazi ai bordi e' lo stesso collegamento gia' salvato
        // pulito: cercarlo tale e quale lo perdeva, e a registrazione
        // chiusa l'utente collegato restava fuori (#122, undicesimo giro).
        // Non e' aggancio per email: e' la stessa identita' provider.
        // Anche il nome provider legacy (` Google `, maiuscole, fullwidth)
        // e' lo stesso provider del callback: confronto canonico in PHP
        // sui candidati per provider_id, senza dipendere da collation.
        // Piu' righe canoniche dello stesso id con proprietari diversi
        // sono ambigue: nessun login come uno dei due (#122, tredicesimo
        // giro), come il provider ambiguo in sso_providers.
        $wantedProvider = SsoProvider::normalizeProviderName($provider);
        $wantedId = SsoProvider::trimUnicodeBorders((string) $providerId);
        // Quindicesimo giro #122: anche il lato tabella si legge a meno
        // dei bordi di formato/spazi Unicode. Una riga legacy con
        // NBSP/BOM ai bordi di provider_id non era candidata per l'id
        // pulito (dipendeva dalla collation): da sola restava fuori a
        // registrazione chiusa, e accanto alla riga pulita di un altro
        // proprietario l'ambiguita' non si vedeva e il login agganciava
        // il primo. La SQL allarga i candidati rimuovendo gli invisibili,
        // il filtro PHP decide sull'identita' a meno dei soli bordi:
        // un carattere di formato interno resta parte dell'id.
        $idExpression = 'provider_id';
        $bindings = [];
        foreach (["\t", "\n", "\r", "\u{00A0}", "\u{1680}", "\u{2000}", "\u{2001}", "\u{2002}", "\u{2003}", "\u{2004}", "\u{2005}", "\u{2006}", "\u{2007}", "\u{2008}", "\u{2009}", "\u{200A}", "\u{202F}", "\u{205F}", "\u{3000}", "\u{00AD}", "\u{061C}", "\u{200B}", "\u{200C}", "\u{200D}", "\u{200E}", "\u{200F}", "\u{202A}", "\u{202B}", "\u{202C}", "\u{202D}", "\u{202E}", "\u{2060}", "\u{2061}", "\u{2062}", "\u{2063}", "\u{2064}", "\u{2066}", "\u{2067}", "\u{2068}", "\u{2069}", "\u{206A}", "\u{206B}", "\u{206C}", "\u{206D}", "\u{206E}", "\u{206F}", "\u{FEFF}"] as $invisible) {
            $idExpression = "REPLACE({$idExpression}, ?, '')";
            $bindings[] = $invisible;
        }
        $retrievalId = preg_replace('/[\p{Cf}\p{Z}\t\n\r]+/u', '', $wantedId);
        $candidates = SocialiteUser::query()
            ->with(['user'])
            ->whereRaw("TRIM({$idExpression}) = ?", [...$bindings, $retrievalId])
            ->get()
            ->filter(static fn (SocialiteUser $row): bool => $wantedProvider !== ''
                && SsoProvider::normalizeProviderName((string) $row->provider) === $wantedProvider
                && SsoProvider::trimUnicodeBorders((string) $row->provider_id) === $wantedId)
            ->values();
        if ($candidates->pluck('user_id')->unique()->count() > 1) {
            return null;
        }
        $res = $candidates->first();

        if ($res === null) {
            return null;
        }

        // Accesso sicuro alla proprietà token in modo type-safe
        $token = '';

        // Utilizzo ReflectionClass per accedere in modo sicuro alle proprietà/metodi
        try {
            $reflection = new \ReflectionClass($user);

            // Prova prima i metodi standard
            if ($reflection->hasMethod('getToken')) {
                $method = $reflection->getMethod('getToken');
                $method->setAccessible(true);
                $tokenValue = $method->invoke($user);
                if (is_string($tokenValue)) {
                    $token = $tokenValue;
                }
            } elseif ($reflection->hasMethod('token')) {
                $method = $reflection->getMethod('token');
                $method->setAccessible(true);
                $tokenValue = $method->invoke($user);
                if (is_string($tokenValue)) {
                    $token = $tokenValue;
                }
            } elseif ($reflection->hasProperty('token')) { // Prova poi ad accedere alla proprietà
                $property = $reflection->getProperty('token');
                $property->setAccessible(true);
                $tokenValue = $property->getValue($user);
                if (is_string($tokenValue)) {
                    $token = $tokenValue;
                }
            } elseif (isset($user->token) && is_string($user->token)) { // Fallback su accesso diretto con var_export
                $token = $user->token;
            }
        } catch (\ReflectionException $e) {
            // Fallback silenzioso
        }

        if (empty($token)) {
            // Se non riusciamo a ottenere un token valido, utilizziamo un valore predefinito
            $token = 'no_token_'.time();
        }

        $res->update([
            'token' => $token,
        ]);

        return $res;
    }
}
