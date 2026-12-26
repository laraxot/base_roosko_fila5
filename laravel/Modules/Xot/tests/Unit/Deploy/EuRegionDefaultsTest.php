<?php

declare(strict_types=1);

use Modules\Xot\Tests\TestCase;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * REQ-28 della gara Viveracqua (module_quaeris_fila5#166): i dati restano in ambito UE. Le
 * regioni AWS di difetto erano `us-east-1`, il valore del template Laravel: un ambiente che
 * dimentica AWS_DEFAULT_REGION finiva negli Stati Uniti senza che nessuno lo decidesse.
 */
test('nessuna configurazione AWS ricade su una regione fuori dall\'UE', function (string $file): void {
    // `Safe\file_get_contents` e non la nativa: la nativa puo' restituire `false`, la Safe lancia,
    // ed e' la convenzione del progetto. In un test e' il comportamento voluto: se il file di
    // configurazione non c'e', deve fallire dicendolo.
    $source = file_get_contents(config_path($file));

    expect($source)->not->toContain('us-east-1')
        ->and($source)->not->toMatch('/AWS_DEFAULT_REGION\'\s*,\s*\'(us|ap|sa|ca|me|af)-/');
})->with(['cache.php', 'queue.php', 'services.php', 'filesystems.php']);

test('anche il file di esempio dell\'ambiente propone una regione UE', function (): void {
    expect(file_get_contents(base_path('.env.example')))->toContain('AWS_DEFAULT_REGION=eu-');
});
