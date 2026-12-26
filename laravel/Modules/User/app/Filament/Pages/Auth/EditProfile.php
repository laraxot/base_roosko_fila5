<?php

declare(strict_types=1);

namespace Modules\User\Filament\Pages\Auth;

use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\Width;
use Illuminate\Auth\Events\PasswordReset;
use Modules\User\Datas\PasswordData;
use Modules\Xot\Filament\Pages\Auth\XotBaseEditProfile;

/**
 * Pagina profilo di tutti i pannelli (`XotBasePanelProvider::panel()`, `->profile(...)`).
 *
 * E' il posto dove l'utente gestisce il secondo fattore: Filament ci aggiunge da se' la sezione
 * MFA (attivare l'app di autenticazione, rigenerare i codici di recupero, cambiare telefono).
 * Senza questa pagina l'MFA obbligatoria non aveva una superficie di gestione
 * (module_quaeris_fila5#118, REQ-02 della gara Viveracqua).
 *
 * Prima la classe sovrascriveva `getFormSchema()`, che in Filament 5 nessuno chiama: la regola
 * delle password del progetto non si applicava. Ora passa da `getPasswordFormComponent()`, che
 * `form()` usa davvero.
 */
class EditProfile extends XotBaseEditProfile
{
    /** La password cambia in questo salvataggio: a salvataggio riuscito si emette `PasswordReset`. */
    private bool $passwordChangedInSave = false;

    /**
     * Una scheda "Account" con titolo a fianco: Filament lascia i campi sciolti, larghi tutto lo
     * schermo. La password attuale resta nella stessa scheda perche' compare anche cambiando email.
     */
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make((string) __('user::edit_profile.account.heading'))
                ->description((string) __('user::edit_profile.account.description'))
                ->aside()
                ->schema([
                    $this->getNameFormComponent(),
                    $this->getEmailFormComponent(),
                    $this->getPasswordFormComponent(),
                    $this->getPasswordConfirmationFormComponent(),
                    $this->getCurrentPasswordFormComponent(),
                ]),
        ]);
    }

    public function defaultForm(Schema $schema): Schema
    {
        // Filament mette le etichette a sinistra: dentro una scheda restano lontane dal campo.
        return parent::defaultForm($schema)->inlineLabel(false);
    }

    /**
     * La sezione MFA di Filament (solo se il dominio non e' `disabled`, ADR Xot 0047) presentata
     * come la scheda Account, dicendo se e' facoltativa o obbligatoria e lo stato corrente
     * (abilitata/disabilitata) per utente, cosi' l'utente capisce subito cosa fare.
     */
    public function getMultiFactorAuthenticationContentComponent(): ?Component
    {
        $component = parent::getMultiFactorAuthenticationContentComponent();

        if ($component instanceof Section) {
            $panel = Filament::getCurrentPanel();
            $isRequired = $panel !== null && $panel->isMultiFactorAuthenticationRequired();
            $user = Filament::auth()->user();
            $isEnabled = false;
            if ($panel !== null && $user !== null) {
                foreach ($panel->getMultiFactorAuthenticationProviders() as $provider) {
                    if ($provider->isEnabled($user)) {
                        $isEnabled = true;
                        break;
                    }
                }
            }
            $descriptionKey = match (true) {
                $isRequired => 'user::edit_profile.two_factor.description_required',
                $isEnabled => 'user::edit_profile.two_factor.description_enabled',
                default => 'user::edit_profile.two_factor.description_optional',
            };

            $component
                ->label(null)
                ->heading('🛡️ '.(string) __('user::edit_profile.two_factor.heading'))
                ->description((string) __($descriptionKey))
                ->icon('heroicon-o-shield-check')
                ->compact(false)
                ->secondary(false)
                ->aside();
        }

        return $component;
    }

    public function getMaxContentWidth(): Width
    {
        return Width::FiveExtraLarge;
    }

    public function getFormActionsAlignment(): Alignment
    {
        return Alignment::End;
    }

    protected function getPasswordFormComponent(): Component
    {
        $component = parent::getPasswordFormComponent();

        if ($component instanceof TextInput) {
            $passwordData = PasswordData::make();
            $component
                ->rule($passwordData->getPasswordRule())
                ->helperText($passwordData->getHelperText());
        }

        return $component;
    }

    /**
     * Una password scelta qui e' una credenziale nuova: chiude anche l'OTP, altrimenti
     * `PasswordExpiryMiddleware` continuerebbe a chiederne il cambio (module_quaeris_fila5#119).
     * La nuova scadenza la calcola `HasPasswordExpiry` sul modello.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(#[\SensitiveParameter] array $data): array
    {
        $data = parent::mutateFormDataBeforeSave($data);

        if (filled($data['password'] ?? null)) {
            $data['is_otp'] = false;
            $data['otp_expires_at'] = null;
            $this->passwordChangedInSave = true;
        }

        return $data;
    }

    /**
     * Cambio password dal profilo = recovery (sesto giro #84/#76): come
     * gli altri flussi di reset emette `PasswordReset`, cosi' il listener
     * revoca token Passport e sessioni degli altri dispositivi. Senza,
     * questa superficie cambiava la credenziale lasciando vivi gli
     * accessi gia' concessi. La sessione corrente resta.
     */
    protected function afterSave(): void
    {
        if (! $this->passwordChangedInSave) {
            return;
        }
        $this->passwordChangedInSave = false;

        $user = Filament::auth()->user();
        if ($user !== null) {
            event(new PasswordReset($user));
        }
    }
}
