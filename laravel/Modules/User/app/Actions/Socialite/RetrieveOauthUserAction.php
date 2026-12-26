<?php

declare(strict_types=1);
/**
 * @see https://github.com/DutchCodingCompany/filament-socialite
 */

namespace Modules\User\Actions\Socialite;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
// use DutchCodingCompany\FilamentSocialite\FilamentSocialite;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Modules\User\Events\InvalidState;
use Spatie\QueueableAction\QueueableAction;

/**
 * @see docs/contracts/retrieve-oauth-user-action.md
 *
 * @contract docs/contracts/retrieve-oauth-user-action.md
 */
class RetrieveOauthUserAction
{
    use QueueableAction;

    public function __construct(
        private readonly Dispatcher $eventDispatcher,
    ) {}

    /**
     * Scambio del `code` col provider (ritorno SSO, module_quaeris_fila5#122).
     *
     * Fail-safe: qualunque esito negativo del giro OAuth — consenso negato
     * (`error=access_denied`), `code` assente o scaduto, stato non valido, rete o
     * token endpoint che rifiuta — torna `null`, e il chiamante rimanda al login
     * con un messaggio generico. Mai un 500 sulla pagina di ritorno, mai il
     * dettaglio dell'IdP (`error_description`, corpo della risposta token) verso
     * il cittadino o nei log: si registra solo provider e classe dell'eccezione,
     * perche' il messaggio puo' contenere `code`, token o dati dell'utente.
     */
    public function execute(string $provider): ?SocialiteUserContract
    {
        try {
            return Socialite::driver($provider)->user();
        } catch (InvalidStateException $e) {
            $this->handleInvalidStateException($e);
        } catch (\Throwable $e) {
            Log::warning('SSO callback: scambio OAuth fallito', [
                'provider' => $provider,
                'exception' => $e::class,
            ]);
        }

        return null;
    }

    private function handleInvalidStateException(InvalidStateException $exception): void
    {
        $this->eventDispatcher->dispatch(new InvalidState($exception));
    }
}
