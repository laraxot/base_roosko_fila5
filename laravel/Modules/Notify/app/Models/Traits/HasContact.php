<?php

declare(strict_types=1);

namespace Modules\Notify\Models\Traits;

use Modules\Notify\Enums\ContactTypeEnum;

/**
 * Trait HasContact.
 *
 * Rende fillable, su un model che ha quelle colonne, i campi di contatto definiti da
 * ContactTypeEnum (phone, mobile, email, pec, whatsapp, fax). E' la meta' "model" della stessa
 * feature di cui ContactSection e' la meta' "form" e ContactColumn la meta' "tabella": il
 * consumatore e' un model del progetto che usa Notify, non un model di Notify (qui Contact tiene
 * i contatti su righe polimorfiche, non su colonne per tipo).
 *
 * Il docblock precedente parlava di una relazione polimorfica con un model Address e dichiarava
 * una property `$addresses` di tipo Collection<int, Address>: Address non esiste in questo modulo
 * e il trait non ha mai avuto alcuna relazione, quindi la dichiarazione e' stata rimossa invece di
 * essere documentata. Via anche la soppressione phpstan di trait.unused che stava qui: il trait e'
 * usato da tests/Fixtures/HasContactDummyModel ed e' coperto da
 * tests/Unit/Models/Traits/HasContactTest.
 *
 * @see Modules\Notify\Enums\ContactTypeEnum
 * @see Modules\Notify\tests\Unit\Models\Traits\HasContactTest.php
 */
trait HasContact
{
    /**
     * Initialize the trait
     */
    protected function initializeHasContact(): void
    {
        /** @var array<string> $fields */
        $fields = array_values(array_map(
            fn (ContactTypeEnum $item): string => $item->value,
            ContactTypeEnum::cases(),
        ));
        $this->mergeFillable($fields);
    }
}
