<?php

declare(strict_types=1);
/*
 * Keys read by Modules\Xot\Traits\EnumTrait via TransTrait::transClass():
 * `<module>::<snake(ClassName)>.values.<value>.<attribute>`.
 * The `Enum` suffix is NOT stripped from the file name.
 * Migrated from dade1987/gestionale_commesse (iTER7) with author's permission.
 */

return [
    'values' => [
        'open' => [
            'label' => 'Open',
            'color' => 'info',
            'icon' => 'heroicon-o-chat-bubble-left-right',
            'description' => 'Open conversation'],
        'needs_review' => [
            'label' => 'Needs review',
            'color' => 'warning',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Conversation needs review'],
        'processed' => [
            'label' => 'Processed',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'Conversation processed'],
        'closed' => [
            'label' => 'Closed',
            'color' => 'gray',
            'icon' => 'heroicon-o-archive-box',
            'description' => 'Conversation closed']]];
