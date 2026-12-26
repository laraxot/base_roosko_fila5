<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Filament;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\QueueableAction\QueueableAction;
use Symfony\Component\Finder\SplFileInfo as File;
use Webmozart\Assert\Assert;

class GenerateFormByFileAction
{
    use QueueableAction;

    /**
     * Conta i campi fillable che corrispondono a metodi della risorsa.
     * La generazione dello schema è incompleta e il file resta invariato.
     */
    public function execute(File $file): int
    {
        if (! $file->isFile()) {
            return 0;
        }
        if (! \in_array($file->getExtension(), ['php'], true)) {
            return 0;
        }

        $class_name = Str::replace(base_path('Modules/'), 'Modules/', $file->getPathname());
        Assert::string(
            $class_name = Str::replace('/', '\\', $class_name),
            '['.__LINE__.']['.class_basename($this).']',
        );
        $class_name = Str::substr($class_name, 0, -4);

        // Verifichiamo che la classe esista e sia una risorsa Filament
        Assert::classExists($class_name);

        /** @var object $resourceInstance */
        $resourceInstance = app($class_name);

        // Verifichiamo che il metodo getModel esista
        if (! method_exists($resourceInstance, 'getModel')) {
            return 0;
        }

        /** @var string $modelClass */
        $modelClass = $resourceInstance->getModel();

        // Verifichiamo che la classe del modello esista
        Assert::classExists($modelClass);

        /** @var Model $modelInstance */
        $modelInstance = app($modelClass);

        // Verifichiamo che il metodo getFillable esista
        if (! method_exists($modelInstance, 'getFillable')) {
            return 0;
        }

        $fillable = $modelInstance->getFillable();

        $reflection_class = new \ReflectionClass($class_name);

        // Verifichiamo che il metodo form esista
        if (! $reflection_class->hasMethod('form')) {
            return 0;
        }

        // Otteniamo i metodi della classe risorsa
        $resourceMethods = get_class_methods($resourceInstance);

        $inputCount = 0;
        foreach ($fillable as $field) {
            if (in_array($field, $resourceMethods, true)) {
                $inputCount++;
            }
        }

        return $inputCount;
    }
}
