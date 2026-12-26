<?php

declare(strict_types=1);

namespace Modules\User\Console\Commands;

use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Illuminate\Console\Command;
use Modules\User\Actions\Auth\ResetAppAuthenticationAction;
use Modules\Xot\Datas\XotData;

use function Safe\preg_match;

/**
 * `user:reset-mfa --email=...`: azzera il secondo fattore di un utente che ha perso il telefono
 * e i codici di recupero. Va lanciato solo dopo aver verificato l'identita' con un canale
 * diverso dall'email dell'account (Modules/Quaeris/docs/gara/gestione-account.md, #118).
 *
 * `--ticket` e' obbligatorio (quaeris-tv/base_quaeris_fila5#371): il riferimento della
 * richiesta in cui e' registrata la verifica dell'identita'. Senza, nessun reset; con, il
 * reset finisce nel registro attivita' (`user.mfa.reset`) con canale `cli` e riferimento.
 */
class ResetMultiFactorCommand extends Command
{
    protected $signature = 'user:reset-mfa
        {--email= : Email dell\'utente}
        {--ticket= : Riferimento della richiesta con la verifica dell\'identita\' (obbligatorio, senza dati personali)}';

    protected $description = 'Azzera il secondo fattore (app e codici di recupero) di un utente';

    public function handle(): int
    {
        $ticketOption = $this->option('ticket');
        $ticket = is_string($ticketOption) ? trim($ticketOption) : '';
        if (preg_match('/\A[A-Za-z0-9][A-Za-z0-9._\/-]{2,63}\z/', $ticket) !== 1) {
            $this->error('Riferimento della richiesta mancante o non valido (--ticket): da 3 a 64 caratteri fra lettere, cifre, . _ - /, senza email ne\' spazi.');

            return self::FAILURE;
        }

        $emailOption = $this->option('email');
        if (! is_string($emailOption)) {
            $this->error('Email non valida.');

            return self::FAILURE;
        }

        $email = mb_strtolower(trim($emailOption));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email non valida: '.$email);

            return self::FAILURE;
        }

        $user = XotData::make()->findUserByEmail($email);
        if (! $user instanceof HasAppAuthentication || ! $user instanceof HasAppAuthenticationRecovery) {
            $this->error('Utente non trovato: '.$email);

            return self::FAILURE;
        }

        app(ResetAppAuthenticationAction::class)->execute($user, 'cli', $ticket);

        $this->info('Secondo fattore azzerato: al prossimo accesso l\'utente lo configura di nuovo.');

        return self::SUCCESS;
    }
}
