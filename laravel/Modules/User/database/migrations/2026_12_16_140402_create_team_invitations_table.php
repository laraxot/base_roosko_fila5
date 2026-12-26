<?php

declare(strict_types=1);
use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Owner migration di TeamInvitation (`team_invitations`).
 * 2026-12-16 (story Xot 0413, ADR Xot 0075): rinominata da 2023_01_01_000002 perche' Laravel la riesegua una volta
 * (tableCreate no-op, tableUpdate idempotente). Ha assorbito 2026_11_10_000000_add_user_id_to_team_invitations_table:
 * `user_id` (chi ha invitato) e' fillable sul modello ma mancava, e ogni invito salvato falliva con "Unknown column".
 */
return new class extends XotBaseMigration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --

        $this->tableCreate(static function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid');
            $table->string('team_id', 36)->nullable()->index();
            $table->string('email');
            $table->string('role')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('declined_at')->nullable();
            $table->uuid('user_id')->nullable()->index();

            // $table->unique(['team_id', 'email']);
        });

        // -- UPDATE --
        $this->tableUpdate(function (Blueprint $table): void {
            //    $table->dropForeign('team_invitations_team_id_foreign');
            // }

            if (! $this->hasColumn('user_id')) {
                $table->uuid('user_id')->nullable()->index();
            }

            $this->updateTimestamps($table, true);
        });
    }
};
