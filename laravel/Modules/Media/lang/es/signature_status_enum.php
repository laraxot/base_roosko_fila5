<?php

declare(strict_types=1);
/*
 * Chiavi lette da Modules\Xot\Traits\EnumTrait tramite TransTrait::transClass():
 * `<modulo>::<snake(NomeClasse)>.values.<valore>.<attributo>`. Stessi valori di lang/{it,en}.
 */

return [
    'values' => [
        'pending' => ['label' => 'Pendiente de firma', 'color' => 'warning', 'icon' => 'heroicon-o-pencil-square', 'description' => 'Documento enviado, la firma aún no ha llegado.'],
        'signed' => ['label' => 'Firmado', 'color' => 'success', 'icon' => 'heroicon-o-check-badge', 'description' => 'Nombre, fecha y hash registrados. Firma simple, no cualificada.'],
        'declined' => ['label' => 'Firma rechazada', 'color' => 'danger', 'icon' => 'heroicon-o-x-circle', 'description' => 'El cliente ha rechazado firmar.'],
        'expired' => ['label' => 'Enlace caducado', 'color' => 'gray', 'icon' => 'heroicon-o-clock', 'description' => 'Plazo para firmar terminado: reenviar el enlace.'],
        'revoked' => ['label' => 'Anulada', 'color' => 'danger', 'icon' => 'heroicon-o-no-symbol', 'description' => 'Firma anulada por la empresa con motivo registrado.'],
    ],
];
