<?php

declare(strict_types=1);

namespace Modules\Media\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Media\Enums\SignatureStatusEnum;
use Modules\Media\Models\DocumentSignature;

/**
 * Prototipo seguito (staging locale migration-iter7):
 * ComplianceDeadlineFactory / WorkOrderTaskFactory, namespace
 * Modules\<Modulo>\Database\Factories, aggancio via newFactory()
 * nel modello. Dati sintetici, nessun dato reale.
 *
 * @extends Factory<DocumentSignature>
 */
final class DocumentSignatureFactory extends Factory
{
    protected $model = DocumentSignature::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'team_id' => 1,
            'document_id' => 'documento-di-prova',
            'signer_name' => 'Cliente di Prova',
            'document_hash' => hash('sha256', 'documento-di-prova'),
            'status' => SignatureStatusEnum::Pending,
            'gateway_idempotency_key' => null,
            'signed_at' => null,
        ];
    }

    public function signed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => SignatureStatusEnum::Signed,
            'gateway_idempotency_key' => 'chiave-di-prova-'.uniqid(),
            'signed_at' => now(),
        ]);
    }
}
