<?php

declare(strict_types=1);

/*
 * Documenti, firma leggera e schizzi dentro Media.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot. Nessun segreto:
 * disk e directory sono configurazione dell'ospite
 * (media.documents.*), credenziali storage fuori dal modulo.
 */
return [
    'disk' => 'public',
    'signatures_directory' => 'media/signatures',
    'sketches_directory' => 'media/sketches',
    'photos_directory' => 'media/photos',

    // Limiti immagine canvas firma/schizzo (byte).
    'max_signature_bytes' => 2097152,
    'max_sketch_bytes' => 4194304,
];
