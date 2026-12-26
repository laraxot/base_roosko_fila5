<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('guest_access_links')) {
            return;
        }

        Schema::create('guest_access_links', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->unsignedBigInteger('customer_id')->index();
            $table->string('purpose', 64)->index();
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable()->index();
            $table->string('token_hash', 64)->unique();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_access_links');
    }
};
