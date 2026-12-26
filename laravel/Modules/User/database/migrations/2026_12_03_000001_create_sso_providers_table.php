<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\User\Models\SsoProvider;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Tabella dei provider SSO per gestore (module_quaeris_fila5#121, REQ-03 della gara Viveracqua).
 *
 * Il modello `SsoProvider`, le due `SsoProviderResource`, `GetDomainAllowListAction` e
 * `SetDefaultRolesBySocialiteUserAction` la leggono e la scrivono, ma nessun modulo la creava: il
 * pannello non poteva salvare un provider, e le letture finivano sempre nel `catch` che restituisce
 * una lista vuota. Colonne prese dal PHPDoc e da `$fillable` del modello.
 *
 * Additiva e idempotente: `tableCreate` non fa niente se la tabella c'e' gia' (ambienti dove
 * qualcuno l'ha creata a mano), e le colonne aggiunte dopo passano da `hasColumn`.
 * `client_secret` e' `text` perche' il modello lo cifra (cast `encrypted`).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = SsoProvider::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->string('display_name');
            $table->string('type', 32);
            $table->string('entity_id')->nullable();
            $table->string('client_id')->nullable();
            $table->text('client_secret')->nullable();
            $table->string('redirect_url')->nullable();
            $table->string('metadata_url')->nullable();
            $table->string('scopes')->nullable();
            $table->json('settings')->nullable();
            $table->json('domain_whitelist')->nullable();
            $table->json('role_mapping')->nullable();
            $table->boolean('is_active')->default(false);
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table);
        });
    }
};
