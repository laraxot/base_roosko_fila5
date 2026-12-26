<?php

declare(strict_types=1);

namespace Modules\Notify\Models;

use Modules\Notify\Models\Traits\HasContact;
use Modules\Xot\Models\XotBaseModel;

/**
 * Base model for host-domain records that expose Notify contact attributes.
 *
 * Notify cannot apply {@see HasContact} to its own Contact model: that model
 * stores one polymorphic contact row, while this trait targets models with
 * phone, email, and related columns.  Consumers may extend this class when a
 * concrete host model owns those columns.
 *
 * @see Modules\Notify\Models\Traits\HasContact
 * @see Modules\Notify\Enums\ContactTypeEnum
 */
abstract class ContactableModel extends XotBaseModel
{
    use HasContact;
}
