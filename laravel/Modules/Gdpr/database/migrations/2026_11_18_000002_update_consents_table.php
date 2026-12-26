<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Gdpr\Models\Consent;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Colonne di revoca e metadati del consenso.
 *
 * `RevokeGdprConsentsAction`, `HasGdpr::revokeConsent()`/`activeConsents()` e `DeleteAccountAction`
 * leggono e scrivono `revoked_at`, `revoked_ip_address` e `metadata`, ma nessuna migrazione li creava:
 * la revoca dei consensi e la cancellazione dell'account fallivano con "Unknown column 'revoked_at'".
 * Forward-only: aggiunge solo le colonne mancanti.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = Consent::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('metadata')) {
                $table->json('metadata')->nullable();
            }
            if (! $this->hasColumn('revoked_at')) {
                $table->timestamp('revoked_at')->nullable()->index();
            }
            if (! $this->hasColumn('revoked_ip_address')) {
                $table->string('revoked_ip_address', 45)->nullable();
            }
            $this->updateTimestamps(table: $table, hasSoftDeletes: true);
        });
    }
};
