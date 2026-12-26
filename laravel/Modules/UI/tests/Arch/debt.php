<?php

declare(strict_types=1);

/*
 * Debito di architettura di Modules\UI: classi che oggi violano una regola di Modules/Xot/tests/Arch/ArchitectureTest.php.
 * Misurato il 2026-11-18. Solo in discesa: chi corregge una classe la toglie, chi aggiunge una voce lo spiega nella PR.
 * Ogni voce deve stare nel namespace di questo pacchetto (lo verifica ArchitectureTest).

 * ADR: Modules/Xot/docs/adr/0020-architecture-tests-pest-arch.md
 */

return [
    // classi in un namespace Services (regola No Services, DCP-270); NoServicesTest le vede come cartelle
    //
    // Canonici dal 2026-11-20 (base_quaeris_fila5#247): AssetAction, Adapters/Map/Null*ServiceAdapter.
    // I cinque stub SUPERSEDED sotto `app/Services/` (zero caller, zero binding) sono stati
    // cancellati il 2026-12-23 (#1286): la lista e' vuota.
    'services' => [],
];
