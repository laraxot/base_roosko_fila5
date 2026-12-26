<?php

declare(strict_types=1);

return [
    'charset' => 'UTF-8',
    'description' => 'Gestione dei rifiuti in impianto: conferimenti, stoccaggio mappato, lavorazioni, uscite e RENTRI',
    'sitename' => 'Roosko',
    'site_title' => 'Roosko',
    'subtitle' => 'Gestione rifiuti in impianto',
    'title' => 'Roosko',
    // file in public_html/images: AssetAction li restituisce cosi' come sono
    'logo_header' => 'images/roosko-logo-light.svg',
    'logo_header_dark' => 'images/roosko-logo-dark.svg',
    'logo_height' => '2.25rem',
    // Colore primario dei pannelli = verde petrolio del logo (#0f766e) sullo shade 600, quello dei pulsanti:
    // testo bianco a contrasto AA (5,5:1; hover sul 500 4,9:1). Scala teal di Tailwind attorno al marchio.
    // Palette completa e non '#0f766e': un esadecimale genera una scala a luminosita' fissa e Filament ripiega
    // su un pulsante chiaro con testo scuro (MetatagData::getFilamentColors()).
    'filament_primary' => [
        50 => '#f0fdfa',
        100 => '#ccfbf1',
        200 => '#99f6e4',
        300 => '#5eead4',
        400 => '#2dd4bf',
        500 => '#0e7f76',
        600 => '#0f766e',
        700 => '#115e59',
        800 => '#134e4a',
        900 => '#0f3f3c',
        950 => '#042f2e',
    ],
];
