<?php

declare(strict_types=1);
/*
 * Claves leídas por Modules\Xot\Traits\EnumTrait vía TransTrait::transClass():
 * `<modulo>::<snake(NombreClase)>.values.<valor>.<atributo>`.
 * El sufijo `Enum` NO se elimina del nombre del archivo.
 * Migrado de dade1987/gestionale_commesse (iTER7) con permiso del autor.
 */

return [
    'values' => [
        'open' => [
            'label' => 'Abierta',
            'color' => 'info',
            'icon' => 'heroicon-o-chat-bubble-left-right',
            'description' => 'Conversación abierta'],
        'needs_review' => [
            'label' => 'Por revisar',
            'color' => 'warning',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Conversación por revisar'],
        'processed' => [
            'label' => 'Gestionada',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'Conversación gestionada'],
        'closed' => [
            'label' => 'Cerrada',
            'color' => 'gray',
            'icon' => 'heroicon-o-archive-box',
            'description' => 'Conversación cerrada']]];
