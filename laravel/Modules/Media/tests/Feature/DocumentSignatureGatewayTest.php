<?php

declare(strict_types=1);

use Modules\Media\Tests\TestCase;
use Modules\Media\Actions\Signatures\GetDocumentSignatureStatusGatewayAction;
use Modules\Media\Actions\Signatures\RecordDocumentSignatureGatewayAction;
use Modules\Media\Enums\SignatureStatusEnum;
use Modules\Media\Models\DocumentSignature;

/*
 * Test SCRITTI, NON ESEGUITI in questo lotto locale: richiedono
 * modulo Media montato, migration document_signatures applicata e
 * connection 'media' configurata (BaseModel). Da eseguire al
 * collaudo boot/Pest; finche non girano, Verificato resta basso.
 *
 * Nota per il collaudo: RecordDocumentSignatureGatewayAction usa
 * DB::transaction sulla connection di default e MapsGatewaySchema
 * Schema::hasColumn idem; se 'media' e un database separato vanno
 * allineati alla connection del modello, altrimenti il gateway
 * resta fail-closed (sicuro, ma spento).
 */

uses(TestCase::class);

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function documentSignaturePayload(array $overrides = []): array
{
    return array_merge([
        'team_id' => 1,
        'document_id' => 'preventivo-42',
        'signer_name' => 'Cliente di Prova',
        'document_hash' => hash('sha256', 'preventivo-42-v1'),
        'idempotency_key' => 'chiave-firma-42',
    ], $overrides);
}

test('firma gateway: registra una volta, stessa chiave e hash idempotente', function (): void {
    $record = new RecordDocumentSignatureGatewayAction;

    expect($record->execute(documentSignaturePayload()))->toBeTrue()
        ->and($record->execute(documentSignaturePayload()))->toBeTrue()
        ->and(DocumentSignature::query()->count())->toBe(1);

    $signature = DocumentSignature::query()->firstOrFail();
    expect($signature->status)->toBe(SignatureStatusEnum::Signed)
        ->and($signature->isSigned())->toBeTrue()
        ->and($signature->team_id)->toBe(1);
});

test('firma gateway: stessa chiave con hash diverso nega senza sovrascrivere', function (): void {
    $record = new RecordDocumentSignatureGatewayAction;

    expect($record->execute(documentSignaturePayload()))->toBeTrue()
        ->and($record->execute(documentSignaturePayload([
            'document_hash' => hash('sha256', 'preventivo-42-v2'),
        ])))->toBeFalse()
        ->and(DocumentSignature::query()->count())->toBe(1)
        ->and(DocumentSignature::query()->firstOrFail()->document_hash)
        ->toBe(hash('sha256', 'preventivo-42-v1'));
});

test('firma gateway: stato visibile solo alla ditta proprietaria', function (): void {
    (new RecordDocumentSignatureGatewayAction)->execute(documentSignaturePayload());

    $get = new GetDocumentSignatureStatusGatewayAction;
    $own = $get->execute(['team_id' => 1, 'document_id' => 'preventivo-42']);
    $other = $get->execute(['team_id' => 2, 'document_id' => 'preventivo-42']);

    expect($own['status'] ?? null)->toBe(SignatureStatusEnum::Signed->value)
        ->and($own['signer_name'] ?? null)->toBe('Cliente di Prova')
        ->and($other)->toBe([])
        ->and(DocumentSignature::query()->forTeam(2)->count())->toBe(0);
});

test('firma: factory pending di default, signed coerente', function (): void {
    $pending = DocumentSignature::factory()->create();
    $signed = DocumentSignature::factory()->signed()->create();

    expect($pending->status)->toBe(SignatureStatusEnum::Pending)
        ->and($pending->isSigned())->toBeFalse()
        ->and($signed->status)->toBe(SignatureStatusEnum::Signed)
        ->and($signed->isSigned())->toBeTrue();
});
