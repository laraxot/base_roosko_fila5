<?php

declare(strict_types=1);
/**
 * @see https://github.com/DutchCodingCompany/filament-socialite
 */

namespace Modules\User\Actions\Socialite;

// use DutchCodingCompany\FilamentSocialite\FilamentSocialite;
use Filament\Notifications\Notification;
use Illuminate\Http\RedirectResponse;
use Modules\User\Actions\Auth\GetLoginUrlAction;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

/**
 * @see docs/contracts/redirect-to-login-action.md
 *
 * @contract docs/contracts/redirect-to-login-action.md
 */
class RedirectToLoginAction
{
    use QueueableAction;

    /**
     * @param  array<string, string>  $replace  segnaposto `:chiave` del testo tradotto
     */
    public function execute(string $message, array $replace = []): RedirectResponse
    {
        // Folio `login` se montato; altrimenti il login del pannello, che in PTVX è l'unica pagina servita.
        $loginUrl = app(GetLoginUrlAction::class)->execute();
        Assert::string($loginUrl);
        $translated = __('user::'.$message);
        if (is_array($translated)) {
            $translated = $translated['text'] ?? $message;
        }
        Assert::string($translated);
        $pairs = [];
        foreach ($replace as $key => $value) {
            $pairs[':'.$key] = $value;
        }
        $translated = trim(strtr($translated, $pairs));
        Notification::make()
            ->title($translated)
            ->danger()
            ->persistent()
            ->send();

        // Redirect back to the login page with an error message attached
        return redirect()
            ->to($loginUrl)
            ->withErrors([
                'email' => [$translated],
            ]);
    }
}
