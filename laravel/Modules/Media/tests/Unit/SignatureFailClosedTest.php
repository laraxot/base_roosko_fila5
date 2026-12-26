<?php

declare(strict_types=1);

use Modules\Media\Actions\Signatures\GetDocumentSignatureStatusGatewayAction;
use Modules\Media\Actions\Signatures\RecordDocumentSignatureGatewayAction;
use Modules\Media\Enums\SignatureStatusEnum;

test('firma: transizioni guardate, firmato non torna in attesa', function (): void {
    expect(SignatureStatusEnum::Pending->canTransitionTo(SignatureStatusEnum::Signed))->toBeTrue()
        ->and(SignatureStatusEnum::Signed->canTransitionTo(SignatureStatusEnum::Pending))->toBeFalse()
        ->and(SignatureStatusEnum::Expired->canTransitionTo(SignatureStatusEnum::Signed))->toBeFalse();
});

test('firma fail-closed: hash malformato o payload vuoto nega', function (): void {
    $record = new RecordDocumentSignatureGatewayAction;
    expect($record->execute([]))->toBeFalse()
        ->and($record->execute([
            'team_id' => 1, 'document_id' => '2', 'signer_name' => 'Mario',
            'document_hash' => 'non-un-hash', 'idempotency_key' => 'k1',
        ]))->toBeFalse()
        ->and((new GetDocumentSignatureStatusGatewayAction)->execute([]))->toBe([]);
    // Senza modello firma montato anche il payload valido nega:
    // e il comportamento dichiarato finche Media non lo censisce.
    if (! class_exists('Modules\\Media\\Models\\DocumentSignature')
        && ! class_exists('Modules\\Media\\Models\\Signature')) {
        expect($record->execute([
            'team_id' => 1, 'document_id' => '2', 'signer_name' => 'Mario',
            'document_hash' => str_repeat('a', 64), 'idempotency_key' => 'k1',
        ]))->toBeFalse();
    }
});
