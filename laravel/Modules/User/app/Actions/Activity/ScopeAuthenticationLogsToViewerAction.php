<?php

declare(strict_types=1);

namespace Modules\User\Actions\Activity;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Auth;
use Modules\User\Models\AuthenticationLog;
use Modules\User\Models\BaseUser;
use Modules\User\Models\User;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Spatie\QueueableAction\QueueableAction;

use function Safe\mb_chr;
use function Safe\preg_match;

/**
 * Restringe il registro degli accessi a chi lo guarda: i propri accessi e quelli dei colleghi
 * dei suoi gestori. Il super-admin continua a vedere tutto (REQ-27, module_quaeris_fila5#165).
 *
 * I due ingressi pubblici esistono perche' i chiamanti partono da due punti diversi: un widget o
 * una statistica vogliono una query nuova sul registro (`execute`), una risorsa Filament ne
 * riceve gia' una dal framework e puo' solo restringerla (`executeForResource`). La **regola**
 * su chi vede chi e' una sola e sta in `GetUserIdsVisibleToViewerAction`, condivisa col
 * pannello Gdpr e coi widget Trend: due copie di un filtro di sicurezza sono il punto esatto
 * in cui una restrizione aggiunta a una sola delle due diventa una fuga.
 */
final class ScopeAuthenticationLogsToViewerAction
{
    use QueueableAction;

    /**
     * Una query nuova sul registro, gia' ristretta a chi guarda.
     *
     * @phpstan-return Builder<AuthenticationLog>
     */
    public function execute(?UserContract $viewer = null): Builder
    {
        return $this->restrict(AuthenticationLog::query(), $viewer);
    }

    /**
     * Restringe una query che arriva da fuori.
     *
     * Il tipo del modello resta volutamente largo: e' la firma che il contratto della risorsa
     * base di Filament impone a `getEloquentQuery()`.
     *
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    public function executeForResource(?UserContract $viewer, Builder $query): Builder
    {
        return $this->restrict($query, $viewer);
    }

    /**
     * Le forme con cui lo stesso autenticabile puo' stare nel registro
     * (dodicesimo giro, module_quaeris_fila5#165): alias morph corrente,
     * FQCN della classe e degli alias che la puntano. Per un utente le
     * forme sono di piu': la mappa morph dell'host lega `user` a una
     * sottoclasse di `BaseUser` di un altro modulo, mentre il modello di
     * autenticazione ne e' un'altra, e le righe scritte sotto una forma
     * erano invisibili a proprietario e colleghi che guardavano con
     * l'altra (solo il super-admin le vedeva). Un tipo alieno con lo
     * stesso id resta fuori: entrano solo alias il cui bersaglio e'
     * parente della classe, o un altro utente sulla stessa tabella.
     *
     * @return list<string>
     */
    public static function authenticatableTypes(Model|UserContract $model): array
    {
        // Anche la FQCN con backslash iniziale (quattordicesimo giro
        // #165): forma scritta a mano o da un import, come per le
        // schede legacy #69. Senza, quelle righe erano invisibili a
        // proprietario e colleghi e le vedeva solo il super-admin.
        $types = [$model->getMorphClass(), $model::class, '\\'.$model::class];

        foreach (Relation::morphMap() ?? [] as $alias => $target) {
            if (! \is_string($target)) {
                continue;
            }
            if ($target === $model::class
                || is_subclass_of($target, $model::class)
                || is_subclass_of($model::class, $target)
                || ($model instanceof BaseUser && is_subclass_of($target, BaseUser::class))) {
                $types[] = $alias;
                $types[] = $target;
                $types[] = '\\'.$target;
            }
        }

        if ($model instanceof BaseUser) {
            $types[] = 'user';
            $types[] = User::class;
            $types[] = '\\'.User::class;
            $types[] = BaseUser::class;
            $types[] = '\\'.BaseUser::class;

            // L'utente del modulo principale (qui Quaeris) e' la classe
            // sorella anche quando la mappa morph non lo nomina: `user`
            // punta sempre al modello di auth
            // (`TenantServiceProvider::buildMorphMap`), che nel tenant
            // localhost e' `Modules\User\Models\User`. Senza, le righe
            // col FQCN di Quaeris restavano invisibili al proprietario.
            $mainUser = 'Modules\\'.XotData::make()->main_module.'\\Models\\User';
            if (is_subclass_of($mainUser, BaseUser::class)) {
                $types[] = $mainUser;
                $types[] = '\\'.$mainUser;
            }
        }

        return array_values(array_unique($types));
    }

    /**
     * La regola su chi vede chi sta in `GetUserIdsVisibleToViewerAction`, condivisa
     * col pannello Gdpr e coi widget Trend (module_quaeris_fila5#163, #72): qui si
     * traduce solo sulle colonne del registro. Tre esiti: `[]` nessuna riga
     * (`1 = 0`, non una lista vuota: una `whereIn([])` su alcuni driver e' vera),
     * `null` super-admin senza filtro, altrimenti i propri accessi e quelli dei
     * colleghi di gestore.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    private function restrict(Builder $query, ?UserContract $viewer): Builder
    {
        if (! $viewer instanceof UserContract) {
            $current = Auth::user();
            $viewer = $current instanceof UserContract ? $current : null;
        }

        // D17 (#165): super-admin nominativo vede tutto di default
        // (`user.retention.super_admin_sees_all_logs`, env
        // LOG_SUPER_ADMIN_SEES_ALL_LOGS); solo il true booleano lo concede,
        // un valore malformato vale minimo privilegio.
        $superAdminSeesAll = config('user.retention.super_admin_sees_all_logs', true) === true;
        $userIds = app(GetUserIdsVisibleToViewerAction::class)->execute($viewer, $superAdminSeesAll);

        if ($userIds === null) {
            return $query;
        }

        if ($userIds === [] || ! $viewer instanceof UserContract) {
            return $query->whereRaw('1 = 0');
        }

        // D88 (#165): stessa forma equivalente della policy e delle
        // schede legacy #69. `whereIn` esatto rendeva invisibili a
        // proprietario e colleghi le righe con tipo maiuscolo, bordi
        // tab/NBSP, invisibili interni, FQCN minuscola o doppio
        // backslash: le vedeva solo il super-admin. Forma canonica con
        // REPLACE legati a parametri (portabile MySQL/SQLite),
        // confrontata solo con le forme dichiarate: un tipo alieno con
        // lo stesso id resta fuori.
        // D111 (#165): stessa coppia di sostituzioni delle schede
        // legacy #69: FQCN slash, omoglifo e fullwidth in scope erano
        // invisibili a proprietario e colleghi (la policy D88 li
        // riconosceva gia' in parte: scope e policy divergevano).
        $replace = [];
        // D175 (#165): tipo con parentesi (`[user]`), come la policy.
        foreach (["\t", "\n", "\r", "\u{00A0}", "\u{200B}", "\u{200C}", "\u{200D}", "\u{FEFF}", '_', '-', '.', ' ', ':', ';', ',', '|', '+', '«', '»', '"', "'", "\u{FF3F}", "\u{FF0D}", "\u{2010}", "\u{2011}", "\u{2012}", "\u{2013}", "\u{2014}", "\u{2015}", "\u{2212}", "\u{2022}", "\u{00B7}", "\u{30FB}", "\u{201C}", "\u{201D}", "\u{2018}", "\u{2019}", '*', '~', '#', '(', ')', '[', ']', '{', '}', '<', '>'] as $char) {
            $replace[$char] = '';
        }
        $replace['/'] = '\\';
        // D127 (#165): slash/backslash fullwidth: la policy li
        // riconosce via NFKC, lo scope no, e la riga spariva in lista.
        $replace["\u{FF0F}"] = '\\';
        $replace["\u{FF3C}"] = '\\';
        foreach ([
            "\u{0430}" => 'a', "\u{0435}" => 'e', "\u{043E}" => 'o', "\u{0440}" => 'p',
            "\u{0441}" => 'c', "\u{0445}" => 'x', "\u{0443}" => 'y', "\u{043A}" => 'k',
            "\u{0455}" => 's', "\u{0456}" => 'i', "\u{04BB}" => 'h', "\u{0458}" => 'j',
            "\u{0410}" => 'A', "\u{0412}" => 'B', "\u{0415}" => 'E', "\u{041A}" => 'K',
            "\u{041C}" => 'M', "\u{041D}" => 'H', "\u{041E}" => 'O', "\u{0420}" => 'P',
            "\u{0421}" => 'C', "\u{0422}" => 'T', "\u{0425}" => 'X', "\u{0406}" => 'I',
            "\u{0405}" => 'S', "\u{03B1}" => 'a', "\u{03B5}" => 'e', "\u{03BF}" => 'o',
            "\u{03C1}" => 'p', "\u{03C4}" => 't', "\u{03C5}" => 'u', "\u{03C7}" => 'x',
            "\u{03BA}" => 'k', "\u{03BD}" => 'v', "\u{03B9}" => 'i', "\u{03C2}" => 's',
            // D127 (#165): armeno e small-caps come la policy.
            "\u{0585}" => 'o', "\u{0578}" => 'n', "\u{057D}" => 'u',
            "\u{1D00}" => 'a', "\u{0299}" => 'b', "\u{1D04}" => 'c', "\u{1D05}" => 'd',
            "\u{1D07}" => 'e', "\u{A730}" => 'f', "\u{0262}" => 'g', "\u{029C}" => 'h',
            "\u{026A}" => 'i', "\u{1D0A}" => 'j', "\u{1D0B}" => 'k', "\u{029F}" => 'l',
            "\u{1D0D}" => 'm', "\u{0274}" => 'n', "\u{1D0F}" => 'o', "\u{1D18}" => 'p',
            "\u{0280}" => 'r', "\u{A731}" => 's', "\u{1D1B}" => 't', "\u{1D1C}" => 'u',
            "\u{1D20}" => 'v', "\u{1D21}" => 'w', "\u{028F}" => 'y', "\u{1D22}" => 'z',
            // D143: armeno pieno, georgiano e Cherokee come il
            // booleano config D126: la stessa scrittura valeva li' e
            // qui era ignota/invisibile.
            "\u{0561}" => 'a', "\u{0565}" => 'e', "\u{057F}" => 't', "\u{0580}" => 'r', "\u{0575}" => 'y',
            "\u{10D0}" => 'a', "\u{10D4}" => 'e', "\u{10D7}" => 't', "\u{10E0}" => 'r', "\u{10E3}" => 'u',
            "\u{10E1}" => 's', "\u{10DD}" => 'o', "\u{10DC}" => 'n', "\u{10EF}" => 'y',
            "\u{13D4}" => 't', "\u{13A1}" => 'r', "\u{13A6}" => 'u', "\u{13AC}" => 'e',
            "\u{13A9}" => 'y', "\u{13A2}" => 's', "\u{13BE}" => 'o',
            // D159: copto e georgiano maiuscolo (Asomtavruli/
            // Mtavruli) come il booleano config D142: la stessa
            // scrittura valeva li' e qui era ignota/invisibile.
            "\u{2C81}" => 'a', "\u{2C89}" => 'e', "\u{2C9B}" => 'n',
            "\u{2C9F}" => 'o', "\u{2CA5}" => 'c', "\u{2CA7}" => 't',
            "\u{2CA9}" => 'u', "\u{10A0}" => 'a', "\u{10A4}" => 'e',
            "\u{10A7}" => 't', "\u{10AC}" => 'n', "\u{10AD}" => 'o',
            "\u{1C90}" => 'a', "\u{1C94}" => 'e', "\u{1C97}" => 't',
            "\u{1C9C}" => 'n', "\u{1C9D}" => 'o', "\u{1CA0}" => 'r',
            "\u{1CA1}" => 's', "\u{1C98}" => 'i',
            // D175: Cherokee minuscolo, copto/armeno maiuscolo,
            // georgiano Nuskhuri, greco eta/mu/sigma/omega/psi,
            // cirillico esteso e IPA/latino esteso: la stessa
            // scrittura era ignota/invisibile qui.
            "\u{AB70}" => 'a', "\u{AB71}" => 'e', "\u{AB72}" => 'i',
            "\u{AB73}" => 'o', "\u{AB74}" => 'u', "\u{AB75}" => 'v',
            "\u{2C80}" => 'a', "\u{2C82}" => 'b', "\u{2C88}" => 'e',
            "\u{2C8E}" => 'h', "\u{2C92}" => 'i', "\u{2C94}" => 'k',
            "\u{2C98}" => 'm', "\u{2C9A}" => 'n', "\u{2C9E}" => 'o',
            "\u{2CA2}" => 'p', "\u{2CA4}" => 'c', "\u{2CA6}" => 't',
            "\u{2CA8}" => 'u', "\u{2CAC}" => 'x',
            "\u{0531}" => 'a', "\u{0535}" => 'e', "\u{0545}" => 'y',
            "\u{0548}" => 'n', "\u{054D}" => 'u', "\u{054F}" => 't',
            "\u{0550}" => 'r', "\u{0555}" => 'o',
            "\u{2D00}" => 'a', "\u{2D04}" => 'e', "\u{2D07}" => 't',
            "\u{2D08}" => 'i', "\u{2D0C}" => 'n', "\u{2D0D}" => 'o',
            "\u{2D10}" => 'r', "\u{2D11}" => 's', "\u{2D13}" => 'u',
            "\u{03B7}" => 'n', "\u{03BC}" => 'u', "\u{03C3}" => 's',
            "\u{03C9}" => 'w', "\u{03C8}" => 'y',
            "\u{0454}" => 'e', "\u{0404}" => 'E', "\u{04AF}" => 'y',
            "\u{04AE}" => 'Y', "\u{04B3}" => 'x', "\u{04B2}" => 'X',
            "\u{04E9}" => 'o', "\u{04E8}" => 'O', "\u{04D9}" => 'e',
            "\u{04D8}" => 'E', "\u{04CF}" => 'i', "\u{04C0}" => 'I',
            "\u{0251}" => 'a', "\u{0261}" => 'g', "\u{028B}" => 'v',
            "\u{0282}" => 's', "\u{0275}" => 'o', "\u{0259}" => 'e',
            "\u{0254}" => 'c', "\u{0257}" => 'd', "\u{0266}" => 'h',
            "\u{0268}" => 'i', "\u{026B}" => 'l', "\u{0271}" => 'm',
            "\u{0272}" => 'n', "\u{0288}" => 't', "\u{028A}" => 'u',
            "\u{028C}" => 'v', "\u{0292}" => 'z', "\u{0279}" => 'r',
            "\u{028E}" => 'y', "\u{0287}" => 't', "\u{01DD}" => 'e',
            "\u{0250}" => 'a', "\u{0131}" => 'i', "\u{014B}" => 'n',
            "\u{0142}" => 'l', "\u{0111}" => 'd', "\u{0127}" => 'h',
            "\u{0167}" => 't', "\u{0192}" => 'f', "\u{00F8}" => 'o',
            "\u{1D09}" => 'i', "\u{1D0C}" => 'l', "\u{1D0E}" => 'n',
            "\u{1D10}" => 'o', "\u{1D19}" => 'r', "\u{1D1A}" => 'r',
        ] as $from => $to) {
            $replace[$from] = $to;
        }
        for ($i = 0; $i < 26; $i++) {
            $replace[mb_chr(0xFF41 + $i)] = chr(97 + $i);
            $replace[mb_chr(0xFF21 + $i)] = chr(65 + $i);
        }
        $canonicalType = static function (string $type) use ($replace): string {
            return strtolower(str_replace('\\\\', '\\', strtr($type, $replace)));
        };
        $types = array_values(array_unique(array_map($canonicalType, self::authenticatableTypes($viewer))));
        $expression = 'authenticatable_type';
        $bindings = [];
        foreach ($replace as $from => $to) {
            $expression = "REPLACE({$expression}, ?, ?)";
            $bindings[] = $from;
            $bindings[] = $to;
        }
        $expression = "LOWER(TRIM(REPLACE({$expression}, ?, ?)))";
        $bindings[] = '\\\\';
        $bindings[] = '\\';
        $placeholders = implode(',', array_fill(0, count($types), '?'));

        // D111 (#165): id in forma equivalente nella colonna UUID
        // (maiuscolo, graffe, urn, senza trattini) o numerica (`007`,
        // `+7`, `7.0`) e' lo stesso proprietario/collega: whereIn
        // esatto lo rendeva invisibile in lista mentre la policy lo
        // riconosceva sul record singolo. Solo forme equivalenti
        // degli id gia' visibili: un estraneo resta fuori.
        $expandedIds = [];
        foreach ($userIds as $userId) {
            $id = (string) $userId;
            $expandedIds[] = $id;
            if (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $id) === 1) {
                $expandedIds[] = strtoupper($id);
                $expandedIds[] = '{'.$id.'}';
                $expandedIds[] = '{'.strtoupper($id).'}';
                $expandedIds[] = 'urn:uuid:'.$id;
                $expandedIds[] = 'urn:uuid:'.strtoupper($id);
                $expandedIds[] = str_replace('-', '', $id);
                $expandedIds[] = strtoupper(str_replace('-', '', $id));
                // D127 (#165): urn con graffe, urn maiuscolo e UUID con
                // underscore, forme che la policy riconosce sul singolo.
                $expandedIds[] = 'urn:uuid:{'.$id.'}';
                $expandedIds[] = 'urn:uuid:{'.strtoupper($id).'}';
                $expandedIds[] = 'URN:UUID:'.$id;
                $expandedIds[] = 'URN:UUID:'.strtoupper($id);
                $expandedIds[] = str_replace('-', '_', $id);
                $expandedIds[] = strtoupper(str_replace('-', '_', $id));
                // D143 (#165): UUID con punti/due punti, come la policy.
                $expandedIds[] = str_replace('-', '.', $id);
                $expandedIds[] = strtoupper(str_replace('-', '.', $id));
                $expandedIds[] = str_replace('-', ':', $id);
                $expandedIds[] = strtoupper(str_replace('-', ':', $id));
                // D159 (#165): UUID con slash/barra verticale, come la policy.
                $expandedIds[] = str_replace('-', '/', $id);
                $expandedIds[] = strtoupper(str_replace('-', '/', $id));
                $expandedIds[] = str_replace('-', '|', $id);
                $expandedIds[] = strtoupper(str_replace('-', '|', $id));
                // D175 (#165): UUID trattino medio/lungo, backslash e
                // punto e virgola, come la policy.
                $expandedIds[] = str_replace('-', "\u{2013}", $id);
                $expandedIds[] = strtoupper(str_replace('-', "\u{2013}", $id));
                $expandedIds[] = str_replace('-', "\u{2014}", $id);
                $expandedIds[] = strtoupper(str_replace('-', "\u{2014}", $id));
                $expandedIds[] = str_replace('-', '\\', $id);
                $expandedIds[] = strtoupper(str_replace('-', '\\', $id));
                $expandedIds[] = str_replace('-', ';', $id);
                $expandedIds[] = strtoupper(str_replace('-', ';', $id));
            } elseif (ctype_digit($id)) {
                $expandedIds[] = '0'.$id;
                $expandedIds[] = '00'.$id;
                $expandedIds[] = '000'.$id;
                $expandedIds[] = '+'.$id;
                $expandedIds[] = '+0'.$id;
                $expandedIds[] = '+00'.$id;
                $expandedIds[] = $id.'.0';
                $expandedIds[] = $id.'.00';
                $expandedIds[] = $id.'.000';
                // D127 (#165): virgola decimale e cifra fullwidth, come
                // la policy (`7,0`, `７`): invisibili in lista.
                $expandedIds[] = $id.',0';
                $expandedIds[] = $id.',00';
                $expandedIds[] = strtr($id, ['0' => "\u{FF10}", '1' => "\u{FF11}", '2' => "\u{FF12}", '3' => "\u{FF13}", '4' => "\u{FF14}", '5' => "\u{FF15}", '6' => "\u{FF16}", '7' => "\u{FF17}", '8' => "\u{FF18}", '9' => "\u{FF19}"]);
                $expandedIds[] = ' '.$id.' ';
            }
        }

        return $query
            ->whereRaw("{$expression} IN ({$placeholders})", [...$bindings, ...$types])
            ->whereIn('authenticatable_id', array_values(array_unique($expandedIds)));
    }
}
