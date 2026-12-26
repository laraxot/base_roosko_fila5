<?php

declare(strict_types=1);

namespace Modules\User\Models\Policies;

use Modules\User\Actions\Activity\ScopeAuthenticationLogsToViewerAction;
use Modules\User\Models\AuthenticationLog;
use Modules\Xot\Contracts\UserContract;

use function Safe\preg_match;
use function Safe\preg_replace;
use function Safe\preg_replace_callback;

/**
 * Il registro degli accessi si consulta, non si modifica (REQ-27 della gara Viveracqua).
 *
 * Il pacchetto lo scrive con l'Eloquent diretto, senza passare dal Gate: negare qui le
 * abilità di scrittura ferma l'interfaccia, non la registrazione degli accessi.
 *
 * `XotBasePolicy::before()` darebbe `true` a super-admin e `user::admin` su qualsiasi
 * abilità, quindi per il registro lo si sovrascrive. I cinque metodi restano dichiarati
 * (e restituiscono `false`) perché Filament, se la policy non ha il metodo, considera
 * l'abilità consentita senza interrogare `before()`.
 *
 * @see docs/stories/0236-gara-registro-accessi-append-only-e-matrice-permessi.story.md
 */
class AuthenticationLogPolicy extends UserBasePolicy
{
    /**
     * Abilita' di sola lettura in forma canonica (D74, #165): le sole che
     * `before()` puo' concedere al bypass super-admin/user::admin. Tutto il
     * resto - mutazioni, abilita' di relazione (attach/detach/...), abilita'
     * ignote - e' negato a tutti: il registro e' append-only e un'abilita'
     * nuova non nasce concessa perche' nessuno l'ha dichiarata.
     *
     * @var list<string>
     */
    private const array READ_ABILITIES = ['view', 'viewany', 'xlsexport', 'graduatoriapdf'];

    public function before(UserContract $user, string $ability): ?bool
    {
        // D74 (#165): la forma equivalente non scavalca. PHP risolve i
        // metodi policy senza distinguere le maiuscole, quindi `View` e
        // `Delete` arrivano qui: col confronto esatto di D57 il bypass
        // concedeva la lettura a minimo privilegio e persino la mutazione.
        // Anche `view_any`/`view-any` e le abilita' di relazione/export
        // passavano dal bypass. Si confronta la forma canonica.
        $canonical = self::canonicalAbility($ability);
        if (! \in_array($canonical, self::READ_ABILITIES, true)) {
            return false;
        }

        // D57 (#165): a minimo privilegio dichiarato
        // (`user.retention.super_admin_sees_all_logs` non true) il bypass
        // di XotBasePolicy non concede view/viewAny a super-admin e
        // user::admin: lo scope restringeva le liste, ma il record
        // singolo restava leggibile per URL diretto. Si ricade sui
        // metodi view/viewAny (permesso + scope per gestore); l'export
        // ricade sul suo metodo, che nega. Col difetto nominativo (true)
        // il comportamento non cambia.
        if (! self::superAdminSeesAllLogs()
            && ($user->hasRole('super-admin') || $user->hasRole('user::admin'))) {
            return null;
        }

        return parent::before($user, $ability);
    }

    /** Forma canonica di un'abilita': minuscole, senza separatori/invisibili, fullwidth ricondotto (NFKC). */
    private static function canonicalAbility(string $ability): string
    {
        if (! mb_check_encoding($ability, 'UTF-8')) {
            return strtolower(trim($ability));
        }
        $canonical = $ability;
        if (class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($canonical, \Normalizer::FORM_KC);
            $canonical = \is_string($normalized) ? $normalized : $canonical;
        }
        // D127 (#165): abilita' di lettura in forma equivalente
        // (viеw omoglifo, view:any, ᴠiew small-caps, xls:export) era
        // negata anche col difetto nominativo mentre `view` passava;
        // la mutazione equivalente (delеte) resta negata: si piegano
        // solo le scritture, l'elenco chiuso decide.
        $canonical = strtr($canonical, [
            "\u{0430}" => 'a', "\u{0435}" => 'e', "\u{043E}" => 'o', "\u{0440}" => 'p',
            "\u{0441}" => 'c', "\u{0445}" => 'x', "\u{0443}" => 'y', "\u{043A}" => 'k',
            "\u{0455}" => 's', "\u{0456}" => 'i', "\u{04BB}" => 'h', "\u{0458}" => 'j',
            "\u{0410}" => 'A', "\u{0412}" => 'B', "\u{0415}" => 'E', "\u{041A}" => 'K',
            "\u{041C}" => 'M', "\u{041D}" => 'H', "\u{041E}" => 'O', "\u{0420}" => 'P',
            "\u{0421}" => 'C', "\u{0422}" => 'T', "\u{0425}" => 'X', "\u{0406}" => 'I',
            "\u{0405}" => 'S', "\u{03B1}" => 'a', "\u{03B5}" => 'e', "\u{03BF}" => 'o',
            "\u{03C1}" => 'p', "\u{03C4}" => 't', "\u{03C5}" => 'u', "\u{03C7}" => 'x',
            "\u{03BA}" => 'k', "\u{03BD}" => 'v', "\u{03B9}" => 'i', "\u{03C2}" => 's',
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
        ]);
        // D175 (#165): abilita' con parentesi (`(view)`) idem.
        $canonical = preg_replace('/[\p{Cf}\p{Z}\s._\/:;,|+\x{2010}-\x{2015}\x{2212}\x{2022}\x{00B7}~*()\[\]{}<>-]+/u', '', $canonical);

        return strtolower((string) $canonical);
    }

    /** Solo il true booleano concede la lettura globale, come nello scope. */
    private static function superAdminSeesAllLogs(): bool
    {
        return config('user.retention.super_admin_sees_all_logs', true) === true;
    }

    public function viewAny(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate(
            'authentication-log.view.any'
        );
    }

    public function view(UserContract $user, AuthenticationLog $authenticationLog): bool
    {
        // «Proprio» solo con un identificativo utilizzabile, come nello
        // scope per gestore: id vuoto/zero non e' nessuno e le righe
        // orfane non sono di chiunque abbia id 0 (quarto giro,
        // module_quaeris_fila5#165). Il confronto e' sulla forma stringa:
        // gli id sono UUID, ma un intero letto come stringa dal driver
        // non deve negare il proprio registro al proprietario.
        $userIdentifier = self::usableIdentifier($user->getAuthIdentifier());
        $logIdentifier = self::usableIdentifier($authenticationLog->getAttribute('authenticatable_id'));
        // D88 (#165): tipo in forma equivalente (maiuscole, bordi
        // tab/NBSP, invisibili interni, fullwidth, FQCN minuscola o con
        // doppio backslash da import) e' lo stesso autenticabile: col
        // confronto esatto il proprio registro era invisibile al
        // proprietario e lo vedeva solo il super-admin, come le righe
        // legacy #69 prima di D74. Un tipo alieno resta fuori: si
        // confronta solo la forma canonica delle forme dichiarate.
        $isOwnLog = \in_array(
            self::canonicalType($authenticationLog->authenticatable_type),
            array_map(self::canonicalType(...), ScopeAuthenticationLogsToViewerAction::authenticatableTypes($user)),
            true,
        )
            && $userIdentifier !== null
            && $userIdentifier === $logIdentifier;

        if (($user->hasRole('super-admin') && self::superAdminSeesAllLogs()) || $isOwnLog) {
            return true;
        }

        return $user->hasPermissionToOrCreate('authentication-log.view')
            && app(ScopeAuthenticationLogsToViewerAction::class)
                ->execute($user)
                ->whereKey($authenticationLog)
                ->exists();
    }

    /** Forma canonica di un tipo morph: NFKC, invisibili/separatori rimossi, backslash ricondotti, minuscole. */
    private static function canonicalType(mixed $type): string
    {
        if (! is_string($type) || ! mb_check_encoding($type, 'UTF-8')) {
            return '';
        }
        $canonical = $type;
        if (class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($canonical, \Normalizer::FORM_KC);
            $canonical = \is_string($normalized) ? $normalized : $canonical;
        }
        // D111 (#165): FQCN con slash da import JSON e omoglifo
        // (`usеr`, `uѕer`) sono lo stesso autenticabile: col confronto
        // precedente il proprio registro era invisibile al proprietario.
        $canonical = strtr($canonical, [
            "\u{0430}" => 'a', "\u{0435}" => 'e', "\u{043E}" => 'o', "\u{0440}" => 'p',
            "\u{0441}" => 'c', "\u{0445}" => 'x', "\u{0443}" => 'y', "\u{043A}" => 'k',
            "\u{0455}" => 's', "\u{0456}" => 'i', "\u{04BB}" => 'h', "\u{0458}" => 'j',
            "\u{0410}" => 'A', "\u{0412}" => 'B', "\u{0415}" => 'E', "\u{041A}" => 'K',
            "\u{041C}" => 'M', "\u{041D}" => 'H', "\u{041E}" => 'O', "\u{0420}" => 'P',
            "\u{0421}" => 'C', "\u{0422}" => 'T', "\u{0425}" => 'X', "\u{0406}" => 'I',
            "\u{0405}" => 'S', "\u{03B1}" => 'a', "\u{03B5}" => 'e', "\u{03BF}" => 'o',
            "\u{03C1}" => 'p', "\u{03C4}" => 't', "\u{03C5}" => 'u', "\u{03C7}" => 'x',
            "\u{03BA}" => 'k', "\u{03BD}" => 'v', "\u{03B9}" => 'i', "\u{03C2}" => 's',
            // D127 (#165): tipo small-caps/armeno (ᴜser, uսer) invisibile.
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
        ]);
        $canonical = str_replace('/', '\\', $canonical);
        // D127 (#165): separatore composto ai bordi/dentro (`user:`,
        // `user–`) come nello scope, che li rimuoveva gia'.
        // D175 (#165): tipo con parentesi (`[user]`) idem, come lo scope.
        $canonical = preg_replace('/[\p{Cf}\p{Z}\s._\/:;,|+\x{2010}-\x{2015}\x{2212}\x{2022}\x{00B7}"\'«»\x{201C}\x{201D}\x{2018}\x{2019}~*#()\[\]{}<>-]+/u', '', $canonical);

        return strtolower(str_replace('\\\\', '\\', trim((string) $canonical, '\\')));
    }

    private static function usableIdentifier(mixed $identifier): ?string
    {
        if (is_int($identifier)) {
            return $identifier > 0 ? (string) $identifier : null;
        }

        // D111 (#165): float integrale da driver/JSON e' lo stesso id.
        if (is_float($identifier) && floor($identifier) === $identifier && $identifier > 0 && $identifier <= PHP_INT_MAX) {
            return (string) (int) $identifier;
        }

        if (! is_string($identifier) || ! mb_check_encoding($identifier, 'UTF-8')) {
            return null;
        }

        $identifier = trim($identifier);
        // D111 (#165): urn UUID e cifre fullwidth/apice sono lo stesso
        // proprietario, come UUID maiuscolo/con graffe di D88.
        if (preg_match('/^urn:uuid:(.+)$/i', $identifier, $urn) === 1) {
            $identifier = trim($urn[1] ?? '');
        }
        if (class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($identifier, \Normalizer::FORM_KC);
            $identifier = is_string($normalized) ? $normalized : $identifier;
        }
        $identifier = preg_replace_callback('/\p{Nd}/u', static function (array $match): string {
            $char = $match[0] ?? null;
            if (! is_string($char)) {
                return '';
            }
            $digit = class_exists(\IntlChar::class) ? \IntlChar::digit($char) : null;

            return $digit === null ? $char : (string) $digit;
        }, $identifier);
        // D88 (#165): id numerico in forma equivalente (`007`, `+7`,
        // `7.0` da un driver o import) e UUID maiuscolo/con graffe sono
        // lo stesso proprietario, non un altro utente.
        // D127 (#165): `7,0` con virgola decimale e' lo stesso id di
        // `7.0` gia' riconosciuto; `7,5` resta un altro valore.
        if (preg_match('/^\+?0*(\d+)(?:[.,]0+)?$/', $identifier, $m) === 1) {
            $numericId = $m[1] ?? '';

            return $numericId === '' || $numericId === '0' ? null : $numericId;
        }
        if (preg_match('/^\{?([0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12})\}?$/', $identifier, $m) === 1) {
            return strtolower($m[1] ?? '');
        }
        // D127 (#165): UUID con underscore al posto dei trattini
        // (export JSON/CSV) e' lo stesso proprietario.
        if (preg_match('/^[0-9a-fA-F]{8}_[0-9a-fA-F]{4}_[0-9a-fA-F]{4}_[0-9a-fA-F]{4}_[0-9a-fA-F]{12}$/', $identifier) === 1) {
            return strtolower(str_replace('_', '-', $identifier));
        }
        // D143 (#165): UUID con punti/due punti (export CSV/log) e'
        // lo stesso proprietario, come underscore di D127.
        if (preg_match('/^[0-9a-fA-F]{8}[.:][0-9a-fA-F]{4}[.:][0-9a-fA-F]{4}[.:][0-9a-fA-F]{4}[.:][0-9a-fA-F]{12}$/', $identifier) === 1) {
            return str_replace(['.', ':'], '-', strtolower($identifier));
        }
        // D159 (#165): UUID con slash/barra verticale (export
        // CSV/log) e' lo stesso proprietario, come punti di D143.
        // D175 (#165): anche trattino medio/lungo, backslash e
        // punto e virgola (export CSV/log), come lo scope.
        if (preg_match('/^[0-9a-fA-F]{8}(?:[\/|;\\\\]|\x{2013}|\x{2014})[0-9a-fA-F]{4}(?:[\/|;\\\\]|\x{2013}|\x{2014})[0-9a-fA-F]{4}(?:[\/|;\\\\]|\x{2013}|\x{2014})[0-9a-fA-F]{4}(?:[\/|;\\\\]|\x{2013}|\x{2014})[0-9a-fA-F]{12}$/u', $identifier) === 1) {
            return str_replace(['/', '|', ';', '\\', "\u{2013}", "\u{2014}"], '-', strtolower($identifier));
        }
        // D111 (#165): UUID senza trattini (forma binaria/JSON) idem.
        if (preg_match('/^[0-9a-fA-F]{32}$/', $identifier) === 1) {
            $hex = strtolower($identifier);

            return substr($hex, 0, 8).'-'.substr($hex, 8, 4).'-'.substr($hex, 12, 4).'-'.substr($hex, 16, 4).'-'.substr($hex, 20);
        }

        return $identifier === '' || $identifier === '0'
            || (is_numeric($identifier) && (int) $identifier <= 0)
            ? null
            : $identifier;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, AuthenticationLog $_authenticationLog): bool
    {
        return false;
    }

    public function delete(UserContract $_user, AuthenticationLog $_authenticationLog): bool
    {
        return false;
    }

    public function restore(UserContract $_user, AuthenticationLog $_authenticationLog): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, AuthenticationLog $_authenticationLog): bool
    {
        return false;
    }
}
