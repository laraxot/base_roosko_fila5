<?php

declare(strict_types=1);

namespace Modules\UI\Datas;

use Spatie\LaravelData\Data;

class UserData extends Data
{
    /**
     * @param  int|string  $id  chiave dell'utente cosi' com'e': uuid (stringa) nei progetti fila5, intero altrove
     * @param  array<int, string>  $permissions
     * @param  array<string, mixed>  $settings
     */
    public function __construct(
        public int|string $id,
        public string $name,
        public string $email,
        public ?string $avatar,
        public ?string $role,
        public array $permissions,
        public array $settings,
    ) {
    }
}
