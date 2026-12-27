<?php

declare(strict_types=1);

/*
 * Shared texts of XotBase tables (HasXotTable). A table gives its domain explanation in its own language file:
 * `<module>::<table>.table.empty_state.heading` and `.description`.
 */
return [
    'empty_state' => [
        'heading' => 'Nothing in “:label” yet',
        'description' => 'Items appear here as soon as they are recorded.',
        'filtered' => [
            'heading' => 'No results for these filters',
            'description' => 'Change the search or clear the filters to see all items.',
            'action' => 'Clear filters and search',
        ],
    ],
];
