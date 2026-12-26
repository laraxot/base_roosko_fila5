<?php

declare(strict_types=1);

/*
 * Debito di architettura di Modules\Job: classi che oggi violano una regola di Modules/Xot/tests/Arch/ArchitectureTest.php.
 * Misurato il 2026-11-18. Solo in discesa: chi corregge una classe la toglie, chi aggiunge una voce lo spiega nella PR.
 * Ogni voce deve stare nel namespace di questo pacchetto (lo verifica ArchitectureTest).

 * ADR: Modules/Xot/docs/adr/0020-architecture-tests-pest-arch.md
 */

return [
    // classi in un namespace Services (regola No Services, DCP-270); NoServicesTest le vede come cartelle
    // Vuota dal 2026-12-23 (#1286): ScheduleService era una copia morta delle
    // Actions in app/Actions/Schedule/, rimossa con i duplicati flat deprecati.
    'services' => [],
];
