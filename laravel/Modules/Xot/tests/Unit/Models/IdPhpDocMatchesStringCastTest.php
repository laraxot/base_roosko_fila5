<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;

use function Safe\glob;
use function Safe\preg_match;

/*
 * XotBaseModel converte `id` in stringa. Un modello che dichiara `@property int $id` fa accettare
 * a PHPStan `$model->id` dove serve un int, e con strict_types il codice si ferma a runtime.
 */
test('un modello con id convertito in stringa non dichiara un id intero', function (): void {
    $checked = 0;
    $wrong = [];

    foreach (glob(dirname(__DIR__, 4).'/*/app/Models/*.php') as $file) {
        $class = 'Modules\\'.basename(dirname($file, 3)).'\\Models\\'.basename($file, '.php');
        if (! class_exists($class) || ! is_subclass_of($class, Model::class)) {
            continue;
        }
        $reflection = new ReflectionClass($class);
        if ($reflection->isAbstract()) {
            continue;
        }
        // Senza costruttore: basta leggere i cast dichiarati, l'applicazione non serve.
        $model = $reflection->newInstanceWithoutConstructor();
        $casts = (new ReflectionMethod($class, 'casts'))->invoke($model);
        if (! is_array($casts) || ($casts['id'] ?? null) !== 'string') {
            continue;
        }

        $checked++;
        if (preg_match('/@property(?:-read)?\s+\??int(?:\|null)?\s+\$id\b/', (string) $reflection->getDocComment()) === 1) {
            $wrong[] = $class;
        }
    }

    expect($wrong)->toBe([])
        // Mai verde per non aver guardato niente.
        ->and($checked)->toBeGreaterThan(30);
});
