<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Unica migrazione del modello AuthenticationLog (connection `user`, dal modello).
 *
 * Sostituisce i due duplicati `2024_01_01_000001_create_authentication_log_table.php` e
 * `2024_01_01_000002_create_authentication_log_table.php` e assorbe gli indici che stavano in
 * `2026_11_04_220000_add_query_supporting_indexes.php` (regola: un modello = una migrazione,
 * filename dal modello, evoluzione dello schema dentro `tableUpdate()`).
 *
 * Il nome dell'indice morph resta `k_authenticatable`, quello presente nei DB reali: la versione
 * 000001 lo chiamava `k_auth_log_morph`, ma non e' mai stata quella che ha creato la tabella.
 *
 * Solo aggiunte idempotenti: su un DB esistente `tableCreate()` non fa nulla, `tableUpdate()`
 * aggiunge le colonne mancanti e `ensureIndexes()` salta gli indici gia' presenti (anche con altro
 * nome sulle stesse colonne). Niente down(): togliere indici in produzione decide l'utente.
 *
 * @see Modules/User/docs/wiki/reference/raccolta-storie-e-requisiti.md#0329-user-indici-nelle-migrazioni-owner-story-1157245cbe
 * Stesso lavoro fatto in parallelo su dev: story 0312-fold-query-indexes-into-owner-migrations.
 */
return new class extends XotBaseMigration
{
    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->id();
            $table->uuidMorphs('authenticatable', 'k_authenticatable');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('login_at')->nullable();
            $table->boolean('login_successful')->default(false);
            $table->timestamp('logout_at')->nullable();
            $table->boolean('cleared_by_user')->default(false);
            $table->json('location')->nullable();
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table);
        });

        $this->ensureIndexes([
            $this->getTable() => [
                // RecentLoginsWidget, UserOverview, UsersChartWidget: filtro/ordine su login_at e login_successful.
                'authentication_logs_login_at_successful_index' => [
                    'login_at',
                    'login_successful',
                ],
                // Il model:prune cancella per created_at (AuthenticationLog::prunable, 365 giorni).
                'authentication_logs_created_at_index' => [
                    'created_at',
                ],
            ],
        ]);
    }
};
