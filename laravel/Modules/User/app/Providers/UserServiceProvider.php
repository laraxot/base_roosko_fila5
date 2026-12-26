<?php

declare(strict_types=1);
/**
 * ----.
 */

namespace Modules\User\Providers;

use Illuminate\Auth\AuthManager;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Modules\Notify\Emails\SpatieEmail;
use Modules\User\Actions\Auth\BuildActiveUserProviderAction;
use Modules\User\Actions\Auth\BuildApiLoginLimitAction;
use Modules\User\Actions\Auth\BuildPasswordResetUrlAction;
use Modules\User\Actions\Auth\EnsureResetPasswordMailTemplateAction;
use Modules\User\Actions\Auth\GetNotifiableEmailAction;
use Modules\User\Datas\PasswordData;
use Modules\User\Models\BaseUser;
use Modules\User\Models\Policies\UserPolicy;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Providers\XotBaseServiceProvider;
use Webmozart\Assert\Assert;

class UserServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'User';

    protected string $module_dir = __DIR__;

    protected string $module_ns = __NAMESPACE__;

    #[\Override]
    public function boot(): void
    {
        parent::boot();
        $this->registerLivewireAuthWidgets();
        $this->registerApiLoginRateLimiter();
        $this->registerPasswordRules();
        $this->registerPulse();
        $this->registerMailsNotification();
        $this->registerPolicies();
    }

    #[\Override]
    public function register(): void
    {
        parent::register();
        $this->registerSocialiteConfig();
        $this->registerActiveUserProvider();
        // $this->registerTeamModelBindings();
    }

    /*
     * Retention dei log di accesso e di attivita' (REQ-27, module_quaeris_fila5#165):
     * sta in `laravel/routes/console.php`, non qui.
     *
     * Qui c'era un `registerRetentionSchedules()` che schedulava gli stessi due comandi,
     * `model:prune` su `AuthenticationLog` e `activitylog:clean`, chiamato da `boot()`.
     * Erano quindi schedulati **due volte**, e la copia che stava qui era quella rotta:
     *
     * - `activitylog:clean` senza `['--force' => true]`. Il comando di Spatie chiede
     *   conferma, e dallo scheduler non c'e' nessuno che risponda: non cancellava niente
     *   e scriveva la domanda in `storage/logs/activitylog-clean.log`. La retention che
     *   la issue chiedeva non era attiva, pur sembrando configurata.
     * - senza `onOneServer()`: su piu' di un server lo stesso prune girava N volte.
     * - il commento accanto diceva «solo se il comando e' registrato nel progetto», ma
     *   nel codice non c'era alcuna condizione del genere.
     *
     * La versione in `routes/console.php` ha `--force`, `onOneServer()` e orari fissi
     * (04:00 e 04:15), e quella e' la sola che resta.
     *
     * Per un altro progetto che monti questo modulo: la retention va schedulata nel suo
     * `routes/console.php`. Non si rimette qui, perche' un modulo che schedula da se'
     * non si puo' disattivare dall'applicazione che lo usa, e qualunque host che abbia
     * gia' la propria riga si ritroverebbe di nuovo il doppione.
     */
    public function registerMailsNotification(): void
    {
        // Vendor contract: toMailUsing callback receives mixed $notifiable.
        ResetPassword::toMailUsing(function (mixed $notifiable, string $token): SpatieEmail {
            Assert::isInstanceOf($notifiable, Model::class);
            app(EnsureResetPasswordMailTemplateAction::class)->execute();
            $email = new SpatieEmail($notifiable, EnsureResetPasswordMailTemplateAction::SLUG);
            $emailAddress = app(GetNotifiableEmailAction::class)->execute($notifiable);
            $email->mergeData([
                'token' => $token,
                'reset_password_url' => app(BuildPasswordResetUrlAction::class)->execute($token, $emailAddress),
            ]);

            if ($emailAddress === null) {
                Log::error('SpatieEmail: Destinatario email non trovato', [
                    'notifiable_class' => $notifiable::class,
                    'notifiable_id' => $notifiable->id ?? 'unknown',
                ]);

                return $email;
            }

            $email->to($emailAddress);

            return $email;
        });

        VerifyEmail::toMailUsing(function (mixed $notifiable, string $url): SpatieEmail {
            Assert::isInstanceOf($notifiable, Model::class);
            $email = new SpatieEmail($notifiable, 'verify-email');
            $email->mergeData([
                'verification_url' => $url,
            ]);

            $emailAddress = app(GetNotifiableEmailAction::class)->execute($notifiable);

            if ($emailAddress !== null) {
                $email->to($emailAddress);
            }

            return $email;
        });
    }

    public function registerPulse(): void
    {
        $this->app->booted(static function (): void {
            Gate::define('viewPulse', static fn (?UserContract $user = null): bool => $user instanceof UserContract && $user->hasRole('super-admin'));
        });
    }

    public function registerPasswordRules(): void
    {
        Password::defaults(function (): Password {
            $pwd = PasswordData::make();

            return $pwd->getPasswordRule();
        });
    }

    /**
     * `config('socialite.*')` (allowlist domini, registrazione, ruolo minimo SSO) letto dalle Action Socialite.
     *
     * Sta qui e non in SocialiteServiceProvider: quello eredita DeferrableProvider da Laravel Socialite e
     * viene caricato solo quando si risolve la Factory, cioe' dopo che le Action hanno gia' letto il config
     * (risultato: `socialite.default_role` null e utente SSO senza ruoli). Xot carica lo stesso file anche
     * come `user.socialite.*`.
     */
    protected function registerSocialiteConfig(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../config/socialite.php', 'socialite');
    }

    protected function registerActiveUserProvider(): void
    {
        $install = static function (AuthManager $auth): void {
            $auth->provider('eloquent', static function (Application $app, array $config): EloquentUserProvider {
                $model = $config['model'] ?? null;
                Assert::stringNotEmpty($model, 'auth.providers.*.model must be a class name.');
                $hasher = $app->make('hash');
                Assert::isInstanceOf($hasher, Hasher::class);

                return app(BuildActiveUserProviderAction::class)->execute($hasher, $model);
            });
            $auth->forgetGuards();
        };

        if ($this->app->resolved('auth')) {
            $auth = $this->app->make('auth');
            Assert::isInstanceOf($auth, AuthManager::class);
            $install($auth);

            return;
        }

        $this->app->afterResolving('auth', static function (mixed $auth) use ($install): void {
            if ($auth instanceof AuthManager) {
                $install($auth);
            }
        });
    }

    protected function registerApiLoginRateLimiter(): void
    {
        RateLimiter::for('user-login', static fn (Request $request): Limit => app(BuildApiLoginLimitAction::class)->execute($request));
    }

    protected function registerLivewireAuthWidgets(): void
    {
        // Livewire v4 auto-discovers components
    }

    protected function registerPolicies(): void
    {
        Gate::policy(BaseUser::class, UserPolicy::class);
    }
}
