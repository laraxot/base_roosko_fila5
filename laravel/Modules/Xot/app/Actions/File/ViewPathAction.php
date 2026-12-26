<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\File;

use Illuminate\Support\Str;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

/**
 * Converte un nome di vista `ns::a.b` nel percorso del file `.blade.php` usando la cartella del namespace
 * risolta da `File\GetViewNameSpacePathAction`.
 */
class ViewPathAction
{
    use QueueableAction;

    public function execute(string $key): string
    {
        $ns_name = Str::before($key, '::');
        $stringable = Str::of($key)->after('::')->toString();
        $ns_dir = app(GetViewNameSpacePathAction::class)->execute($ns_name);
        Assert::string(
            $group_dir = Str::replace('.', '/', $stringable),
            '['.__LINE__.']['.class_basename(static::class).']',
        );
        $res = $ns_dir.'/'.$group_dir.'.blade.php';

        return app(FixPathAction::class)->execute($res);
    }
}
