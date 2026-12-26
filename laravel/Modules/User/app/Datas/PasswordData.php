<?php

declare(strict_types=1);
/**
 * Classe per la gestione delle configurazioni delle password.
 */

namespace Modules\User\Datas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TextInput as FormsTextInput;
use Illuminate\Validation\Rules\Password;
use Modules\Tenant\Actions\Config\GetTenantConfigArrayAction;
use Modules\User\Traits\PasswordValidationRules;
use Spatie\LaravelData\Data;

/**
 * Classe per la gestione dei dati relativi alle password.
 */
class PasswordData extends Data
{
    use PasswordValidationRules;

    public function __construct(
        public int $otp_expiration_minutes = 5,
        public int $otp_length = 6,
        public int $expires_in = 60,
        public int $min = 8,
        public bool $mixedCase = true,
        public bool $letters = true,
        public bool $numbers = true,
        public bool $symbols = true,
        public bool $uncompromised = true,
        public int $compromisedThreshold = 0,
        public ?string $failMessage = null,
        private ?string $field_name = null,
    ) {
        // Pavimento di policy (#76, tredicesimo giro): la config tenant
        // puo' alzare i requisiti, non abbassarli sotto quelli dichiarati
        // (minimo 8, OTP almeno 6 cifre e al massimo 30 minuti, scadenza
        // password positiva). Una config legacy debole non indebolisce
        // in silenzio password e OTP di tutto il gestore.
        // Quindicesimo giro DY (#76): tetti anche in alto, una config
        // con min=1000/otp_length=1000 e' una policy impossibile che
        // chiude fuori ogni utente (il campo password ha maxLength 255).
        $this->min = min(64, max(8, $this->min));
        $this->otp_length = min(10, max(6, $this->otp_length));
        $this->otp_expiration_minutes = min(30, max(1, $this->otp_expiration_minutes));
        // Tetti nelle direzioni che indeboliscono (#76, quattordicesimo
        // giro CM): scadenza a dieci anni e soglia compromesse a un
        // milione spengono in silenzio scadenza e controllo HIBP.
        $this->expires_in = min(180, max(1, $this->expires_in));
        $this->compromisedThreshold = min(10, max(0, $this->compromisedThreshold));
    }

    /**
     * Crea un'istanza della classe PasswordData.
     */
    public static function make(): self
    {
        // Nessun singleton (#76, tredicesimo giro): la config e' per
        // tenant e `setFieldName()` muta l'istanza; condividerla fra
        // chiamanti (e fra richieste in worker longevi) faceva ereditare
        // policy e campo password di un altro contesto.
        $data = app(GetTenantConfigArrayAction::class)->execute('password');

        return self::from($data);
    }

    /**
     * Get the password validation rule.
     */
    public function getPasswordRule(): Password
    {
        $pwd = Password::min($this->min);

        if ($this->mixedCase) {
            $pwd = $pwd->mixedCase();
        }
        if ($this->letters) {
            $pwd = $pwd->letters();
        }
        if ($this->numbers) {
            $pwd = $pwd->numbers();
        }
        if ($this->symbols) {
            $pwd = $pwd->symbols();
        }
        if ($this->uncompromised) {
            $pwd = $pwd->uncompromised($this->compromisedThreshold);
        }

        return $pwd;
    }

    /**
     * Get the validation messages.
     *
     * @return array<string, string>
     */
    public function getValidationMessages(): array
    {
        return [
            'required' => __('user::validation.required'),
            'same' => __('user::validation.same'),
        ];
    }

    /**
     * Regole della password in una frase, nella lingua corrente (`user::password-data.requirements`).
     * Con `mixedCase` la richiesta di "una lettera" e' gia' detta e non si ripete.
     */
    public function getHelperText(): string
    {
        $characters = array_keys(array_filter([
            'mixed_case' => $this->mixedCase,
            'letters' => $this->letters && ! $this->mixedCase,
            'numbers' => $this->numbers,
            'symbols' => $this->symbols,
        ]));

        $text = (string) __('user::password-data.requirements.min', ['min' => $this->min]);

        if ($characters !== []) {
            $list = array_map(
                static fn (string $key): string => (string) __('user::password-data.requirements.'.$key),
                $characters,
            );
            $text .= (string) __('user::password-data.requirements.with', ['list' => implode(', ', $list)]);
        }

        $text .= '.';

        if ($this->uncompromised) {
            $text .= ' '.__('user::password-data.requirements.uncompromised');
        }

        return $text;
    }

    /**
     * Set the field name.
     */
    public function setFieldName(string $field_name): self
    {
        // Campo vuoto/spazi (#76, quattordicesimo giro CM): la conferma
        // si legherebbe a un campo fantasma e non confronterebbe niente.
        $field_name = trim($field_name);
        if ($field_name === '') {
            throw new \InvalidArgumentException('Il nome del campo password non può essere vuoto');
        }
        // Quindicesimo giro DY (#76): se il campo si chiama come la
        // conferma, `same` confronta il campo con se stesso e la
        // conferma non conferma niente.
        if ($field_name === 'password_confirmation') {
            throw new \InvalidArgumentException('Il campo password non può chiamarsi password_confirmation');
        }
        $this->field_name = $field_name;

        return $this;
    }

    /**
     * Get the password form component.
     */
    public function getPasswordFormComponent(string $field_name): FormsTextInput
    {
        // La regola sta sul componente, non solo nell'helper text: prima la aggiungeva a mano
        // solo EditProfile, e le azioni di cambio password che usano questo componente
        // accettavano qualunque password, policy dichiarata compresa (#76).
        if (trim($field_name) === '') {
            throw new \InvalidArgumentException('Il nome del campo password non può essere vuoto');
        }

        return FormsTextInput::make(trim($field_name))
            ->password()
            ->required()
            // Tetto di lunghezza come nello schema (#76, quattordicesimo
            // giro CM): senza, una password enorme arriva all'hashing.
            ->maxLength(255)
            ->rule($this->getPasswordRule())
            ->validationMessages($this->getValidationMessages())
            ->helperText($this->getHelperText());
    }

    /**
     * Get the password confirmation form component.
     */
    public function getPasswordConfirmationFormComponent(): FormsTextInput
    {
        if ($this->field_name === null) {
            throw new \RuntimeException('Il nome del campo password non è stato impostato. Utilizzare setFieldName() prima di chiamare questo metodo.');
        }

        return FormsTextInput::make('password_confirmation')
            ->password()
            ->required()
            ->maxLength(255)
            ->same($this->field_name)
            ->validationMessages($this->getValidationMessages());
    }

    /**
     * Get both password form components.
     *
     * @return array<TextInput>
     */
    public function getPasswordFormComponents(string $field_name): array
    {
        // Quindicesimo giro DY (#76): `empty('0')` e' true in PHP, ma
        // '0' e' un nome di campo valido come negli altri metodi.
        if (trim($field_name) === '') {
            throw new \InvalidArgumentException('Il nome del campo password non può essere vuoto');
        }

        $this->setFieldName($field_name);

        return [
            $this->getPasswordFormComponent($field_name),
            $this->getPasswordConfirmationFormComponent(),
        ];
    }

    /**
     * @return array<string, FormsTextInput>
     */
    public function getFormSchema(): array
    {
        return [
            'password' => FormsTextInput::make('password')
                ->password()
                ->required()
                ->rule($this->getPasswordRule())
                ->minLength($this->min)
                ->maxLength(255),
            'password_confirmation' => FormsTextInput::make('password_confirmation')
                ->password()
                ->required()
                // Senza same (#76, quattordicesimo giro CM) la conferma
                // accettava una password diversa da quella dichiarata.
                ->same('password')
                ->minLength($this->min)
                ->maxLength(255),
        ];
    }
}
