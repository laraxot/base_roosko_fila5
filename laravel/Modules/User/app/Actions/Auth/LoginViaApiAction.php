<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

/**
 * Ingresso della rotta `api.login` (POST /api/user/login): credenziali in cambio di un token personale.
 */
class LoginViaApiAction
{
    use QueueableAction;

    public function execute(Request $request): JsonResponse
    {
        // Input malformato (es. email come array) -> 422, non un 500 dalla query di Auth::attempt().
        /** @var array{email: string, password: string} $credentials */
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            // Credenziali errate o account cancellato (SEC-05, escluso dal provider utenti).
            return $this->respond(false, 'Unauthorised.', ['error' => 'Unauthorised'], 401);
        }

        $user = Auth::user();
        Assert::isInstanceOf($user, UserContract::class);

        // MFA obbligatoria (art. 6/8.1 Norme Tecniche, laraxot/module_quaeris_fila5#84):
        // la sola password non emette token. Chi ha un fattore attivo, o sta in un dominio
        // dove la MFA e' richiesta e non l'ha ancora configurata, passa dalla challenge
        // del pannello: un token personale qui salterebbe il secondo fattore e aprirebbe
        // le rotte auth:api. Fail-closed finche' non esiste una challenge MFA via API.
        $mfaEnrolled = $user instanceof HasAppAuthentication
            && filled($user->getAppAuthenticationSecret());
        // Account privilegiati (#331): con MFA attiva nel dominio (anche `optional`)
        // la sola password non basta mai, che il fattore ci sia o no.
        $mode = XotData::make()->multi_factor_authentication;
        if ($mfaEnrolled || $mode->isRequired()
            || ($mode->isEnabled() && app(IsPrivilegedAccountAction::class)->execute($user))) {
            Auth::logout();

            return $this->respond(false, 'Multi-factor authentication required.', ['error' => 'mfa_required'], 403);
        }

        return $this->respond(true, 'User login successfully.', [
            'token' => $user->createToken('MyApp')->accessToken,
            'name' => $user->name,
        ], 200);
    }

    /**
     * Forma della risposta concordata coi client API: non aggiungere chiavi.
     *
     * @param  array<string, mixed>  $data
     */
    private function respond(bool $success, string $message, array $data, int $status): JsonResponse
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'data' => $data,
        ], $status);
    }
}
