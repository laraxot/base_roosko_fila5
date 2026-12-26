<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Socialite\Resources\SsoProviderResource\Schemas;

use Filament\Forms\Components\Field;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class SsoProviderForm extends XotBaseResourceForm
{
    /**
     * @return array<string, Field>
     */
    #[\Override]
    public function getFormSchema(): array
    {
        return [
            'name' => TextInput::make('name')
                ->required()
                ->maxLength(255)
                // `name` e' unico globale in tabella (nessun tenant_id): due
                // gestori sullo stesso provider Socialite condividono una riga,
                // whitelist e mappa devono coprirli entrambi. Errore di
                // validazione qui, non eccezione DB al salvataggio (#121).
                ->unique(ignoreRecord: true)
                // Il flusso di accesso aggancia il provider per questo nome (#121): deve
                // essere la chiave del provider Socialite (es. google, microsoft), non
                // un'etichetta libera, altrimenti whitelist e role_mapping non si applicano.
                ->helperText('Chiave del provider Socialite (es. google, microsoft): whitelist e mappa ruoli si applicano solo se coincide.'),
            'display_name' => TextInput::make('display_name')
                ->required()
                ->maxLength(255),
            'type' => Select::make('type')
                ->options([
                    'saml' => 'SAML',
                    'oidc' => 'OIDC',
                    'oauth' => 'OAuth',
                ])
                ->required(),
            'entity_id' => TextInput::make('entity_id')->maxLength(255),
            'client_id' => TextInput::make('client_id')->maxLength(255),
            'client_secret' => TextInput::make('client_secret')
                ->password()
                // Il modello cifra (cast encrypted): il valore salvato e' molto
                // piu' lungo del segreto in chiaro, 255 lo tagliava/rifiutava.
                // Colonna text dalla migrazione di armonizzazione #121.
                ->maxLength(4096),
            'redirect_url' => TextInput::make('redirect_url')
                ->url()
                ->maxLength(255),
            'metadata_url' => TextInput::make('metadata_url')
                ->url()
                ->maxLength(255),
            'scopes' => Textarea::make('scopes')->rows(2),
            'settings' => KeyValue::make('settings'),
            'domain_whitelist' => KeyValue::make('domain_whitelist'),
            'role_mapping' => KeyValue::make('role_mapping'),
            'is_active' => Toggle::make('is_active'),
        ];
    }
}
