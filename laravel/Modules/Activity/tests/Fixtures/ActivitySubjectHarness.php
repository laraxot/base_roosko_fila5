<?php

declare(strict_types=1);

namespace Modules\Activity\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Activity\Models\Activity;

/**
 * Subject con relazione activities() per ListLogActivities / query actions.
 */
class ActivitySubjectHarness extends Model
{
    /**
     * Tabella esistente nel DB di test: le query action caricano la relazione `subject` (with('subject')) e una
     * tabella inesistente faceva fallire la query. Nessuna riga ha questi id stringa: la relazione resta vuota.
     * Niente DDL nei test (sarebbe un commit implicito dentro DatabaseTransactions).
     */
    protected $table = 'activity_log';

    public $timestamps = false;

    public $incrementing = false;

    protected $keyType = 'string';

    /** @var list<string> */
    protected $fillable = ['id', 'name'];

    /**
     * @return MorphMany<Activity, $this>
     */
    public function activities(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject');
    }
}
