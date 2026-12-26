<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\User\Models\SsoProvider;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Armonizza `sso_providers` qualunque delle due migrazioni create l'abbia
 * creata (module_quaeris_fila5#121, secondo giro).
 *
 * Le due create divergono: 2025_10_15 ha `client_secret` string(255),
 * `entity_id` unique, `is_active` default true, `metadata_url`/`scopes`
 * text; 2026_12_03 ha `client_secret` text, niente unique su `entity_id`,
 * `is_active` default false, `metadata_url`/`scopes` string. Quale sia
 * migrata in un ambiente non si sa dal repo, e cancellarne una senza
 * quella verita' romperebbe gli ambienti che l'hanno eseguita.
 *
 * Questa migrazione e' solo additiva/allargante, idempotente, e rende le
 * due forme equivalenti dove conta:
 * - `client_secret` a text: il modello lo cifra (cast `encrypted`), il
 *   payload supera 255 caratteri e in string veniva tagliato/rifiutato;
 * - `metadata_url`/`scopes` a text (URL di metadata SAML lunghi);
 * - colonne mancanti aggiunte se la tabella e' stata creata a mano parziale.
 *
 * Non tocca: unique su `name` (gia' in entrambe, e' la chiave globale del
 * provider), unique su `entity_id` (aggiungerlo puo' fallire su duplicati
 * esistenti: decisione con conteggio in ambiente), default di `is_active`
 * (il form lo imposta sempre), nessun `tenant_id` (il callback non ha un
 * contesto tenant da cui scopare il lookup: vedi story #121).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = SsoProvider::class;

    public function up(): void
    {
        if (! $this->tableExists()) {
            return;
        }

        $widen = [];
        foreach (['client_secret', 'metadata_url', 'scopes'] as $column) {
            if ($this->hasColumn($column)
                && in_array(mb_strtolower($this->getColumnType($column)), ['varchar', 'string', 'char'], true)) {
                $widen[] = $column;
            }
        }

        $this->tableUpdate(function (Blueprint $table) use ($widen): void {
            foreach ($widen as $column) {
                $table->text($column)->nullable()->change();
            }

            if (! $this->hasColumn('entity_id')) {
                $table->string('entity_id')->nullable();
            }
            if (! $this->hasColumn('client_id')) {
                $table->string('client_id')->nullable();
            }
            if (! $this->hasColumn('client_secret')) {
                $table->text('client_secret')->nullable();
            }
            if (! $this->hasColumn('redirect_url')) {
                $table->string('redirect_url')->nullable();
            }
            if (! $this->hasColumn('metadata_url')) {
                $table->text('metadata_url')->nullable();
            }
            if (! $this->hasColumn('scopes')) {
                $table->text('scopes')->nullable();
            }
            if (! $this->hasColumn('settings')) {
                $table->json('settings')->nullable();
            }
            if (! $this->hasColumn('domain_whitelist')) {
                $table->json('domain_whitelist')->nullable();
            }
            if (! $this->hasColumn('role_mapping')) {
                $table->json('role_mapping')->nullable();
            }
            if (! $this->hasColumn('is_active')) {
                $table->boolean('is_active')->default(false);
            }
        });
    }
};
