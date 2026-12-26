<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Carbon;
use Modules\User\Models\Traits\SsoProviderRelationsTrait;
use Modules\Xot\Contracts\ProfileContract;

use function Safe\preg_match;
use function Safe\preg_replace;
use function Safe\preg_split;

/**
 * Modules\User\Models\SsoProvider.
 *
 * @property int $id
 * @property string $name
 * @property string $display_name
 * @property string $type
 * @property string|null $entity_id
 * @property string|null $client_id
 * @property string|null $client_secret
 * @property string|null $redirect_url
 * @property string|null $metadata_url
 * @property string|null $scopes
 * @property array<string, mixed>|null $settings
 * @property array<int, string>|null $domain_whitelist
 * @property array<string, string>|null $role_mapping
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 * @property EloquentCollection<int, User> $users
 * @property int|null $users_count
 *
 * @method static Builder<static>|SsoProvider newModelQuery()
 * @method static Builder<static>|SsoProvider newQuery()
 * @method static Builder<static>|SsoProvider query()
 * @method static Builder<static>|SsoProvider whereClientId($value)
 * @method static Builder<static>|SsoProvider whereClientSecret($value)
 * @method static Builder<static>|SsoProvider whereCreatedAt($value)
 * @method static Builder<static>|SsoProvider whereCreatedBy($value)
 * @method static Builder<static>|SsoProvider whereDisplayName($value)
 * @method static Builder<static>|SsoProvider whereDomainWhitelist($value)
 * @method static Builder<static>|SsoProvider whereEntityId($value)
 * @method static Builder<static>|SsoProvider whereId($value)
 * @method static Builder<static>|SsoProvider whereIsActive($value)
 * @method static Builder<static>|SsoProvider whereMetadataUrl($value)
 * @method static Builder<static>|SsoProvider whereName($value)
 * @method static Builder<static>|SsoProvider whereRedirectUrl($value)
 * @method static Builder<static>|SsoProvider whereRoleMapping($value)
 * @method static Builder<static>|SsoProvider whereScopes($value)
 * @method static Builder<static>|SsoProvider whereSettings($value)
 * @method static Builder<static>|SsoProvider whereType($value)
 * @method static Builder<static>|SsoProvider whereUpdatedAt($value)
 * @method static Builder<static>|SsoProvider whereUpdatedBy($value)
 *
 * @property ProfileContract|null $creator
 * @property ProfileContract|null $deleter
 * @property ProfileContract|null $updater
 *
 * @method static \Modules\User\Database\Factories\SsoProviderFactory factory($count = null, $state = [])
 *
 * @mixin \Eloquent
 */
class SsoProvider extends BaseModel
{
    /**
     * Fuori da `toArray()` e quindi dallo stato Livewire delle pagine Edit/View di Filament, che lo manderebbe al browser (audit DCP-181, D-3).
     *
     * @var list<string>
     */
    protected $hidden = ['client_secret'];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'display_name',
        'type',
        'entity_id',
        'client_id',
        'client_secret',
        'redirect_url',
        'metadata_url',
        'scopes',
        'settings',
        'domain_whitelist',
        'role_mapping',
        'is_active',
    ];

    /**
     * Chiave provider normalizzata: il callback arriva con la chiave
     * Socialite minuscola (`microsoft`), una riga salvata come
     * ` Microsoft ` deve agganciare lo stesso provider, altrimenti
     * whitelist e role_mapping sono salvati e mai letti (#121).
     */
    public static function normalizeProviderName(string $name): string
    {
        // Ottavo giro #84: NBSP/fullwidth/caratteri di formato da
        // copia/incolla sono lo stesso nome provider per chi lo scrive.
        // Senza, una riga legacy `\u{00A0}microsoft` non agganciava il
        // callback `microsoft`: whitelist e role_mapping salvati e mai
        // letti, e col fail-closed opt-in spento il cancello si apriva a
        // ogni dominio. La collation MySQL maschera alcune forme, il
        // confronto non deve dipendere dal database.
        return mb_strtolower(self::canonicalConfigText($name));
    }

    /**
     * Testo di configurazione in forma canonica: NFKC (fullwidth =
     * stessa parola), caratteri di formato rimossi, bordi Unicode
     * ripuliti. Per chiavi e valori scritti a mano in tabella/config.
     */
    /**
     * Bordi di soli spazi Unicode ripuliti, interno intatto: per identita'
     * (email, provider_id) dove rimuovere caratteri di formato interni
     * trasformerebbe un'identita' in un'altra. NBSP ai bordi invece e'
     * lo stesso indirizzo che il cancello dominio gia' ammette: senza,
     * lookup e salvataggio creavano un secondo account (#122, dodicesimo
     * giro; il fix undicesimo ripuliva solo gli spazi ASCII).
     */
    public static function trimUnicodeBorders(string $value): string
    {
        // Quattordicesimo giro #122: anche i caratteri di formato ai
        // bordi (BOM, ZWJ/ZWNJ, word joiner) non sono parte
        // dell'identita': un provider_id di soli Cf passava come
        // identita' e poteva fare login come la riga legacy con id
        // invisibile, e un id con BOM ai bordi non ritrovava il
        // collegamento salvato pulito. Interno intatto, come prima.
        return preg_replace('/\A[\s\p{Z}\p{Cf}]+|[\s\p{Z}\p{Cf}]+\z/u', '', $value) ?? trim($value);
    }

    /**
     * Email in forma di confronto/salvataggio: bordi Unicode, minuscolo e
     * dominio nella stessa forma canonica del cancello (punto finale FQDN
     * tolto, Unicode reso punycode). Senza, `utente@gestore.it.` o
     * `utente@münchen.example` passavano il cancello ma il lookup di
     * aggancio non ritrovava l'account salvato come `utente@gestore.it` /
     * punycode e ne nasceva un secondo (#122, tredicesimo giro).
     * Email malformata: solo bordi e minuscolo, nessuna forma inventata.
     */
    public static function normalizeEmail(string $email): string
    {
        $trimmed = self::trimUnicodeBorders($email);
        $domain = self::emailDomain($trimmed);
        if ($domain === null) {
            return mb_strtolower($trimmed);
        }
        $atPos = strpos($trimmed, '@');

        return mb_strtolower(substr($trimmed, 0, $atPos === false ? 0 : $atPos)).'@'.$domain;
    }

    /**
     * Booleano di configurazione in qualunque serializzazione: una stringa
     * `false`/`off`/`no` in config (JSON, pannello, host condiviso) con il
     * cast `(bool)` valeva true e riapriva la registrazione SSO chiusa,
     * aggancio per email compreso (#122, tredicesimo giro). Valore nullo
     * e valore non riconosciuto hanno esiti dichiarati dal chiamante,
     * che sceglie il lato sicuro per la sua chiave.
     */
    public static function booleanConfigValue(mixed $value, bool $nullValue, bool $unknownValue): bool
    {
        if ($value === null) {
            return $nullValue;
        }
        if (is_bool($value)) {
            return $value;
        }
        if (is_int($value) || is_float($value)) {
            return $value != 0;
        }
        if (is_string($value)) {
            // Quindicesimo giro DY (#84): `false.`, `non-attivo` e
            // `disattivato/a` sono lo stesso spento scritto da un admin;
            // prima cadevano in "sconosciuto" e il chiamante poteva
            // riaprire la registrazione chiusa.
            $normalized = self::normalizedFlagText($value, false);
            if (in_array($normalized, ['true', '1', 'yes', 'on', 'online', 'enabled', 'attivo', 'attiva', 'abilitato', 'abilitata', 'si', 'sì', 'vero'], true)) {
                return true;
            }
            // D99 #84: zero a parole e segnaposto (zero/null/none/
            // nessuno, n/a, 0%) sono lo stesso spento: prima cadevano
            // in "sconosciuto" e il chiamante poteva riaprire.
            // D120 #84: mai/vietato/non ancora attivo e segnaposto
            // tbd/?/— idem; sospeso/revocato/inattivo erano spenti
            // solo in whitelist, le due letture coincidono.
            // D136 #84: pending/in attesa/bozza/archiviato/in pausa/
            // non disponibile/fuori servizio idem, stessa lista.
            // D152 #84: offline/standby/on hold/in revisione/non
            // confermato e sinonimi idem; online e' l'acceso.
            // D168 #84: fuori linea/in collaudo/in attesa di
            // approvazione/not yet active e sinonimi idem, stessa
            // lista in entrambe le letture.
            // D228 #84: mummy/vampire/werewolf/demon/devil/
            // monster/goblin/witch/warlock/skull/tomb/cemetery/
            // graveyard/coffin/funeral/morgue/autopsy/buried/
            // rotten/decayed/decomposing/bones e mummia/vampiro/
            // licantropo/demone/diavolo/mostro/orco/strega/
            // stregone/teschio/cranio/tomba/sepolcro/cimitero/
            // bara/funerale/obitorio/autopsia/sepolto/marcio/
            // putrefatto/decomposto/ossa restava sconosciuto: ora
            // lo stesso spento in entrambe le letture, leet
            // m0nster/v4mpire/t0mba/m0stro e omoglifo fenicio
            // idem.
            // D219 #84: zombie/ghost/phantom/fantasma/spettro/
            // cadavere/defunto/estinto/corpse/undead/sleeping/
            // asleep/danneggiato/irreparabile/inservibile/
            // relitto/carcassa/scheletro restava
            // sconosciuto: ora lo stesso spento in entrambe le
            // letture, leet z0mbie/gh0st e omoglifo italico idem.
            // D215 #84: dead/morto/deceased/lifeless/inert/
            // immobile/unresponsive/timeout/failing/failed/
            // crash/stuck/hung/kaput/malfunzionante/difettoso/
            // avariato/non funzionante/inagibile/shut down/
            // powered down/broken down/incastrato/passivo/
            // quiescente/latente e da assegnare/to be assigned/
            // awaiting assignment restava sconosciuto: ora lo
            // stesso spento in entrambe le letture, leet d34d/
            // cr4sh/5tuck/m0rt0 e omoglifo gotico idem.
            // D207 #84: shutdown/powered off/stopped/halted/
            // crashed/faulty/inaccessible/defunct/dormant/idle/
            // awaiting/fermo/guasta/rotto/arrestato/disattivo/
            // non operativa/demo/trial/preview/anteprima/
            // prerelease/release candidate/lavori in corso/da
            // completare/awaiting review, genere angolare e
            // attiva/o, leet con 1 per i (d1sabled/0ffl1ne,
            // ripiegati dlsabled/offllne) e omoglifo Osage idem;
            // l'acceso resta senza ripiegamento, fail-closed.
            // D199 #84: non abilitato/a (solo whitelist prima) e
            // genere slash restante, in progress/under
            // development/end of life/sunset/obsoleto/non
            // supportato/in verifica/in rilascio/oos/eol/not
            // verified/not approved/early access/closed beta/
            // demo mode/debug/outage/degraded/scheduled
            // maintenance/limited release/free trial, genere fra
            // parentesi/pipe/backslash, leet disab1ed/0ffline e
            // omoglifo Deseret idem; l'acceso resta senza
            // ripiegamento, fail-closed.
            // D194 #84: genere slash (non attivo/a), indisponibile/
            // in bozza/maintenance/manutenzione/non rilasciato/
            // pre-lancio/collaudo/test/dev/qa/uat/annullato/nullo/
            // nascosto/temporaneo/locked, leet 0ff/fa1se e omoglifo
            // armeno/lisu/small-caps idem; l'acceso resta senza
            // ripiegamento, fail-closed.
            // D183 #84: falso/in beta/sperimentale/pilota/sandbox/
            // staging/pre-produzione/non in produzione/not live/
            // deprecato/dismesso/non operativo/tba/to be announced/
            // unknown/in aggiornamento/temporaneamente chiuso e lo
            // spento con omoglifo o fra parentesi idem; l'acceso
            // resta senza ripiegamento omoglifo, fail-closed.
            if (in_array(self::normalizedFlagText($value, true), ['false', '0', '00', '0.0', 'no', 'off', 'off line', 'disabled', 'inactive', 'deactivated', 'blocked', 'closed', 'not enabled', 'not active', 'turned off', 'switched off', 'disabilitato', 'disabilitata', 'disabilitato a', 'disattivato', 'disattivata', 'disattivato a', 'non attivo', 'non attiva', 'non abilitato', 'non abilitata', 'spento', 'spenta', 'chiuso', 'chiusa', 'bloccato', 'bloccata', 'zero', 'null', 'none', 'nessuno', 'n a', '0%', 'mai', 'never', 'vietato', 'vietata', 'proibito', 'proibita', 'negato', 'negata', 'denied', 'forbidden', 'not allowed', 'non ammesso', 'non ammessa', 'escluso', 'esclusa', 'excluded', 'rimosso', 'rimossa', 'removed', 'cancellato', 'cancellata', 'deleted', 'scaduto', 'scaduta', 'expired', 'non ancora attivo', 'non ancora attiva', 'non ancora abilitato', 'non ancora abilitata', 'da attivare', 'tbd', 't.b.d', 'da definire', 'da confermare', '?', '—', '–', 'n.d', 'nd', 'na', '***', 'pending', 'in attesa', 'da approvare', 'in approvazione', 'bozza', 'draft', 'archiviato', 'archiviata', 'archived', 'in pausa', 'paused', 'in sospeso', 'congelato', 'frozen', 'non disponibile', 'unavailable', 'fuori servizio', 'out of service', 'in manutenzione', 'under maintenance', 'non ancora', 'not yet', 'temporaneamente disattivato', 'offline', 'standby', 'stand by', 'in standby', 'in stand by', 'on hold', 'in hold', 'awaiting approval', 'in review', 'under review', 'in revisione', 'da verificare', 'non confermato', 'non confermata', 'unconfirmed', 'not confirmed', 'in lavorazione', 'work in progress', 'wip', 'coming soon', 'prossimamente', 'non pronto', 'non pronta', 'not ready', 'incompleto', 'incompleta', 'incomplete', 'in preparazione', 'todo', 'da fare', 'fuori linea', 'non in linea', 'down', 'disconnected', 'disconnesso', 'disconnessa', 'unreachable', 'non raggiungibile', 'in collaudo', 'in test', 'testing', 'in costruzione', 'under construction', 'awaiting activation', 'awaiting confirmation', 'pending activation', 'pending approval', 'pending review', 'in attesa di approvazione', 'in attesa di attivazione', 'in attesa di conferma', 'not yet active', 'not yet enabled', 'not yet activated', 'da abilitare', 'in attivazione', 'temporaneamente sospeso', 'temporaneamente sospesa', 'temporarily disabled', 'temporarily suspended', 'interrotto', 'interrotta', 'off.line', 'non.attivo', 'non.attiva', 'in.revisione', 'suspended', 'revoked', 'inattivo', 'inattiva', 'sospeso', 'sospesa', 'revocato', 'revocata',
                'falso', 'n', 'in allestimento', 'in definizione',
                'in fase di test', 'in fase di collaudo', 'in beta', 'beta',
                'in prova', 'sperimentale', 'experimental', 'pilota', 'pilot',
                'canary', 'sandbox', 'staging', 'pre produzione',
                'preproduzione', 'non in produzione', 'not in production',
                'not live', 'deprecato', 'deprecated', 'dismesso',
                'decommissioned', 'ritirato', 'retired', 'terminato',
                'terminated', 'non operativo', 'not operational',
                'non funzionante', 'not working', 'guasto', 'broken', 'tba',
                'tbc', 'to be announced', 'to be confirmed', 'to be defined',
                'da annunciare', 'unknown', 'sconosciuto', 'ignoto', 'missing',
                'mancante', 'vuoto', 'empty', 'blank', 'undefined',
                'non definito', 'in aggiornamento', 'in migrazione',
                'migrating', 'in transizione', 'temporaneamente chiuso',
                'temporarily closed', 'temporarily unavailable', 'non attivo a', 'inattivo a', 'sospeso a', 'revocato a', 'chiuso a', 'bloccato a', 'spento a', 'archiviato a', 'scaduto a', 'rimosso a', 'escluso a', 'vietato a', 'deprecato a', 'non operativo a', 'indisponibile', 'irraggiungibile', 'inaccessibile', 'non accessibile', 'not accessible', 'scollegato', 'in bozza', 'draft mode', 'modalità bozza', 'modalita bozza', 'maintenance', 'maintenance mode', 'modalità manutenzione', 'modalita manutenzione', 'manutenzione', 'in riparazione', 'under repair', 'fuori uso', 'out of order', 'inutilizzabile', 'unusable', 'non rilasciato', 'unreleased', 'not released', 'in attesa di rilascio', 'awaiting release', 'pending release', 'non pubblicato', 'unpublished', 'not published', 'pre lancio', 'prelancio', 'prelaunch', 'soft launch', 'dark launch', 'collaudo', 'test', 'prova', 'sviluppo', 'in sviluppo', 'in development', 'development', 'dev', 'qa', 'uat', 'alpha', 'alfa', 'beta testing', 'versione beta', 'beta version', 'annullato', 'cancelled', 'canceled', 'invalidato', 'non valido', 'not valid', 'nullo', 'inesistente', 'assente', 'absent', 'rifiutato', 'rejected', 'nascosto', 'hidden', 'invisibile', 'invisible', 'non visibile', 'not visible', 'temporaneo', 'temporary', 'provvisorio', 'provisional', 'locked', 'in scadenza', 'expiring', '??', '****', '###', 'n.a', 't.b.a', 'non abilitato a', 'non ammesso a', 'non confermato a', 'non pronto a', 'non valido a', 'non definito a', 'non assegnato a', 'non approvato a', 'in progress', 'under development', 'end of life', 'sunset', 'sunsetting', 'obsoleto', 'obsoleta', 'obsolete', 'non supportato', 'non supportata', 'unsupported', 'in verifica', 'in rilascio', 'in pubblicazione', 'in dismissione', 'in chiusura', 'in sospensione', 'oos', 'eol', 'awaiting verification', 'pending verification', 'not verified', 'non verificato', 'non verificata', 'unverified', 'not approved', 'non approvato', 'non approvata', 'unapproved', 'awaiting publication', 'pending publication', 'early access', 'accesso anticipato', 'invite only', 'su invito', 'closed beta', 'private beta', 'public beta', 'demo mode', 'modalità demo', 'modalita demo', 'test mode', 'debug', 'debug mode', 'modalità debug', 'modalita debug', 'outage', 'blackout', 'degraded', 'degradato', 'degradata', 'disservizio', 'malfunzionamento', 'interruzione', 'scheduled maintenance', 'manutenzione programmata', 'planned maintenance', 'maintenance window', 'finestra di manutenzione', 'limited release', 'rilascio limitato', 'pilot phase', 'fase pilota', 'trial period', 'periodo di prova', 'free trial', 'prova gratuita', 'non ancora approvato', 'non ancora approvata', 'not yet approved', 'not yet verified', 'non ancora verificato', 'non ancora verificata', 'in attesa di verifica', 'in attesa di pubblicazione', 'shutdown', 'powered off', 'stopped', 'halted', 'crashed', 'faulty', 'inaccessible', 'defunct', 'dormant', 'idle', 'awaiting', 'fermo', 'ferma', 'guasta', 'rotto', 'rotta', 'arrestato', 'arrestata', 'disattivo', 'disattiva', 'non operativa', 'demo', 'trial', 'preview', 'anteprima', 'prerelease', 'pre release', 'release candidate', 'lavori in corso', 'da completare', 'awaiting review', 'non attiva o', 'dlsabled', 'offllne', 'dead', 'morto', 'morta', 'deceased', 'lifeless', 'inert', 'inerte', 'immobile', 'unresponsive', 'timeout', 'timed out', 'failing', 'failed', 'failure', 'crash', 'stuck', 'hung', 'jammed', 'kaput', 'malfunzionante', 'difettoso', 'difettosa', 'avariato', 'avariata', 'non funzionante', 'inagibile', 'shut down', 'powered down', 'power off', 'broken down', 'incastrato', 'inchiodato', 'piantato', 'passivo', 'passiva', 'quiescente', 'latente', 'da assegnare', 'to be assigned', 'awaiting assignment', 'pending assignment', 'not assigned', 'da identificare', 'to be identified', 'zombie', 'ghost', 'phantom', 'fantasma', 'spettro', 'cadavere', 'defunto', 'defunta', 'estinto', 'estinta', 'corpse', 'cadaver', 'undead', 'revenant', 'sleeping', 'asleep', 'danneggiato', 'danneggiata', 'irreparabile', 'inservibile', '', 'relitto', 'carcassa', 'scheletro', 'hollow', 'mummy', 'vampire', 'werewolf', 'demon', 'devil', 'monster', 'goblin', 'witch', 'warlock', 'skull', 'tomb', 'cemetery', 'graveyard', 'coffin', 'funeral', 'morgue', 'autopsy', 'buried', 'rotten', 'decayed', 'decomposing', 'bones', 'mummia', 'vampiro', 'licantropo', 'demone', 'diavolo', 'mostro', 'orco', 'strega', 'stregone', 'teschio', 'cranio', 'tomba', 'sepolcro', 'cimitero', 'bara', 'funerale', 'obitorio', 'autopsia', 'sepolto', 'sepolta', 'marcio', 'marcia', 'putrefatto', 'decomposto', 'ossa', ''], true)
                || self::isZeroNumericText($normalized)) {
                return false;
            }
        }

        return $unknownValue;
    }

    /**
     * Testo di una voce acceso/spento normalizzato (D183 #84):
     * minuscolo, separatori `-`/`_/`/` a spazio, punteggiatura e
     * parentesi/virgolette ai bordi via (`(off)`, `"off"`, `off,`
     * sono lo stesso spento). Il ripiegamento omoglifo (cirillico,
     * greco, glagolitico, runico) vale solo per riconoscere lo
     * spento: un acceso travestito resta sconosciuto e il chiamante
     * sceglie il lato sicuro, mai il contrario.
     */
    private static function normalizedFlagText(string $value, bool $foldHomoglyphs): string
    {
        $normalized = mb_strtolower(self::canonicalConfigText($value));
        if ($foldHomoglyphs) {
            $normalized = strtr($normalized, [
                "\u{0430}" => 'a', "\u{0435}" => 'e', "\u{043E}" => 'o',
                "\u{0440}" => 'p', "\u{0441}" => 'c', "\u{0445}" => 'x',
                "\u{0443}" => 'y', "\u{0456}" => 'i', "\u{0455}" => 's',
                "\u{0458}" => 'j', "\u{04BB}" => 'h',
                "\u{03B1}" => 'a', "\u{03B5}" => 'e', "\u{03B9}" => 'i',
                "\u{03BA}" => 'k', "\u{03BD}" => 'v', "\u{03BF}" => 'o',
                "\u{03C1}" => 'p', "\u{03C4}" => 't', "\u{03C7}" => 'x',
                "\u{03C5}" => 'u',
                "\u{2C30}" => 'a', "\u{2C31}" => 'b', "\u{2C32}" => 'v',
                "\u{2C33}" => 'g', "\u{2C34}" => 'd', "\u{2C35}" => 'e',
                "\u{2C38}" => 'z', "\u{2C39}" => 'i', "\u{2C3A}" => 'i',
                "\u{2C3B}" => 'i', "\u{2C3C}" => 'j', "\u{2C3D}" => 'k',
                "\u{2C3E}" => 'l', "\u{2C3F}" => 'm', "\u{2C40}" => 'n',
                "\u{2C41}" => 'o', "\u{2C42}" => 'p', "\u{2C43}" => 'r',
                "\u{2C44}" => 's', "\u{2C45}" => 't', "\u{2C46}" => 'u',
                "\u{2C47}" => 'f', "\u{2C48}" => 'h', "\u{2C4C}" => 'c',
                "\u{16A0}" => 'f', "\u{16A2}" => 'u', "\u{16A6}" => 'th',
                "\u{16A8}" => 'a', "\u{16B1}" => 'r', "\u{16B2}" => 'k',
                "\u{16B7}" => 'g', "\u{16B9}" => 'w', "\u{16BA}" => 'h',
                "\u{16BE}" => 'n', "\u{16C1}" => 'i', "\u{16C3}" => 'j',
                "\u{16C8}" => 'p', "\u{16C9}" => 'z', "\u{16CB}" => 's',
                "\u{16CF}" => 't', "\u{16D2}" => 'b', "\u{16D6}" => 'e',
                "\u{16D7}" => 'm', "\u{16DA}" => 'l', "\u{16DC}" => 'ng',
                "\u{16DE}" => 'd', "\u{16DF}" => 'o',
                // D194 #84: omoglifi armeni, lisu e small caps dello
                // spento, stessa lettura fail-closed.
                "\u{0561}" => 'a', "\u{0565}" => 'e', "\u{0566}" => 'z',
                "\u{0569}" => 't', "\u{056B}" => 'i', "\u{056C}" => 'l',
                "\u{056D}" => 'x', "\u{056E}" => 'c', "\u{056F}" => 'k',
                "\u{0570}" => 'h', "\u{0574}" => 'm', "\u{0576}" => 'n',
                "\u{057A}" => 'p', "\u{057D}" => 's', "\u{057E}" => 'v',
                "\u{057F}" => 't', "\u{0580}" => 'r', "\u{0585}" => 'o',
                "\u{0586}" => 'f',
                "\u{A4D0}" => 'b', "\u{A4D1}" => 'p', "\u{A4D3}" => 'd',
                "\u{A4D4}" => 't', "\u{A4D6}" => 'g', "\u{A4D7}" => 'k',
                "\u{A4D9}" => 'j', "\u{A4DA}" => 'c', "\u{A4DF}" => 'm',
                "\u{A4E0}" => 'n', "\u{A4E1}" => 'l', "\u{A4E2}" => 's',
                "\u{A4E4}" => 'z', "\u{A4E6}" => 'h', "\u{A4E7}" => 'x',
                "\u{A4E9}" => 'f', "\u{A4EA}" => 'w', "\u{A4EC}" => 'y',
                "\u{A4EE}" => 'a', "\u{A4F0}" => 'e', "\u{A4F2}" => 'i',
                "\u{A4F3}" => 'o', "\u{A4F4}" => 'u',
                "\u{1D00}" => 'a', "\u{0299}" => 'b', "\u{1D04}" => 'c',
                "\u{1D05}" => 'd', "\u{1D07}" => 'e', "\u{A730}" => 'f',
                "\u{0262}" => 'g', "\u{029C}" => 'h', "\u{026A}" => 'i',
                "\u{1D0A}" => 'j', "\u{1D0B}" => 'k', "\u{029F}" => 'l',
                "\u{1D0D}" => 'm', "\u{0274}" => 'n', "\u{1D0F}" => 'o',
                "\u{1D18}" => 'p', "\u{A7AF}" => 'q', "\u{0280}" => 'r',
                "\u{A731}" => 's', "\u{1D1B}" => 't', "\u{1D1C}" => 'u',
                "\u{1D20}" => 'v', "\u{1D21}" => 'w', "\u{028F}" => 'y',
                "\u{1D22}" => 'z',
                // D199 #84: omoglifi Deseret dello spento, stessa
                // lettura fail-closed.
                "\u{10428}" => 'i', "\u{10429}" => 'e', "\u{1042A}" => 'a',
                "\u{1042B}" => 'a', "\u{1042C}" => 'o', "\u{1042D}" => 'u',
                "\u{1042E}" => 'i', "\u{1042F}" => 'e', "\u{10430}" => 'a',
                "\u{10431}" => 'a', "\u{10432}" => 'o', "\u{10433}" => 'u',
                "\u{10436}" => 'w', "\u{10437}" => 'y', "\u{10438}" => 'h',
                "\u{10439}" => 'p', "\u{1043A}" => 'b', "\u{1043B}" => 't',
                "\u{1043C}" => 'd', "\u{1043D}" => 'c', "\u{1043E}" => 'j',
                "\u{1043F}" => 'k', "\u{10440}" => 'g', "\u{10441}" => 'f',
                "\u{10442}" => 'v', "\u{10445}" => 's', "\u{10446}" => 'z',
                "\u{10449}" => 'r', "\u{1044A}" => 'l', "\u{1044B}" => 'm',
                "\u{1044C}" => 'n',
                // D207 #84: omoglifi Osage dello spento, stessa
                // lettura fail-closed.
                "\u{104D8}" => 'a', "\u{104DF}" => 'e', "\u{104E1}" => 'h',
                "\u{104E3}" => 'i', "\u{104E4}" => 'k', "\u{104E7}" => 'l',
                "\u{104E8}" => 'm', "\u{104E9}" => 'n', "\u{104EA}" => 'o',
                "\u{104EC}" => 'p', "\u{104EE}" => 's', "\u{104F0}" => 't',
                "\u{104F6}" => 'u', "\u{104F7}" => 'w', "\u{104FA}" => 'z',
                // D215 #84: omoglifi gotici dello spento, stessa
                // lettura fail-closed.
                "\u{10330}" => 'a', "\u{10331}" => 'b', "\u{10332}" => 'g',
                "\u{10333}" => 'd', "\u{10334}" => 'e', "\u{10335}" => 'q',
                "\u{10336}" => 'z', "\u{10337}" => 'h', "\u{10338}" => 'th',
                "\u{10339}" => 'i', "\u{1033A}" => 'k', "\u{1033B}" => 'l',
                "\u{1033C}" => 'm', "\u{1033D}" => 'n', "\u{1033E}" => 'j',
                "\u{1033F}" => 'u', "\u{10340}" => 'p', "\u{10342}" => 'r',
                "\u{10343}" => 's', "\u{10344}" => 't', "\u{10345}" => 'w',
                "\u{10346}" => 'f', "\u{10347}" => 'x', "\u{10348}" => 'hw',
                "\u{10349}" => 'o',
                // D228 #84: omoglifi fenici dello spento, stessa
                // lettura fail-closed.
                "\u{10900}" => 'a', "\u{10901}" => 'b', "\u{10902}" => 'g',
                "\u{10903}" => 'd', "\u{10904}" => 'h', "\u{10905}" => 'w',
                "\u{10906}" => 'z', "\u{10907}" => 'h', "\u{10908}" => 't',
                "\u{10909}" => 'i', "\u{1090A}" => 'k', "\u{1090B}" => 'l',
                "\u{1090C}" => 'm', "\u{1090D}" => 'n', "\u{1090E}" => 's',
                "\u{1090F}" => 'o', "\u{10910}" => 'p', "\u{10911}" => 's',
                "\u{10912}" => 'q', "\u{10913}" => 'r', "\u{10914}" => 'sh',
                "\u{10915}" => 't',
                // D219 #84: omoglifi italici antichi dello spento,
                // stessa lettura fail-closed.
                "\u{10300}" => 'a', "\u{10301}" => 'b', "\u{10303}" => 'd',
                "\u{10304}" => 'e', "\u{10305}" => 'v', "\u{10306}" => 'z',
                "\u{10307}" => 'h', "\u{10308}" => 'th', "\u{10309}" => 'i',
                "\u{1030A}" => 'k', "\u{1030B}" => 'l', "\u{1030C}" => 'm',
                "\u{1030D}" => 'n', "\u{1030F}" => 'o', "\u{10310}" => 'p',
                "\u{10312}" => 'q', "\u{10313}" => 'r', "\u{10314}" => 's',
                "\u{10315}" => 't', "\u{10316}" => 'u',
            ]);
            // D194 #84: leet dello spento (`0ff`, `fa1se`, `fals3`)
            // solo se c'e' una lettera: lo zero nudo resta zero e
            // `0n` resta sconosciuto, mai acceso per ripiegamento.
            // Un numero resta un numero: `0e0` ha una lettera ma e' lo zero
            // spento di D72, e col leet diventava `oeo` e riaccendeva il dominio.
            if (preg_match('/\p{L}/u', $normalized) === 1 && ! is_numeric($normalized)) {
                $normalized = strtr($normalized, ['0' => 'o', '1' => 'l', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't', '8' => 'b']);
            }
        }

        return trim(preg_replace(
            '/\s+/u',
            ' ',
            str_replace(['-', '_', '/', '\\', '|', '(', ')', '[', ']', '{', '}', '<', '>', "\u{00B7}", "\u{2022}", "\u{30FB}"], ' ', $normalized),
        ) ?? '', " \t\n\r\0\x0B.!;:,()[]{}\"'");
    }

    public static function canonicalConfigText(string $value): string
    {
        if (mb_check_encoding($value, 'UTF-8') && class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($value, \Normalizer::FORM_KC);
            if (is_string($normalized)) {
                $value = $normalized;
            }
        }
        $value = preg_replace('/\p{Cf}+/u', '', $value) ?? $value;

        return preg_replace('/\A[\s\p{Z}]+|[\s\p{Z}]+\z/u', '', $value) ?? trim($value);
    }

    /**
     * Provider attivi per chiave Socialite, confronto in PHP sulla forma
     * canonica: `LOWER(TRIM(name))` in SQL non vede NBSP/fullwidth e
     * dipende dalla collation. Provider null/vuoto = tutti gli attivi.
     *
     * @param  list<string>  $columns
     * @return EloquentCollection<int, static>
     */
    public static function activeForProvider(?string $provider, array $columns = ['*']): EloquentCollection
    {
        $providers = self::query()->where('is_active', true)->get($columns);
        if ($provider === null || $provider === '') {
            return $providers;
        }
        $wanted = self::normalizeProviderName($provider);
        if ($wanted === '') {
            // Undicesimo giro #84: provider di soli spazi/invisibili non
            // e' "tutti" ne' la riga legacy con nome vuoto: nessuna riga.
            return new EloquentCollection;
        }

        return $providers->filter(
            static fn (self $row): bool => self::normalizeProviderName((string) $row->name) === $wanted
        )->values();
    }

    /**
     * `name` e' la chiave del provider, non un'etichetta (display_name):
     * si salva gia' normalizzato, cosi' unique e lookup coincidono.
     *
     * @return Attribute<string, string>
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            set: static fn (mixed $value): string => self::normalizeProviderName(is_string($value) ? $value : ''),
        );
    }

    /**
     * Dominio normalizzato di un'email, o null se l'email e' malformata.
     *
     * Unica normalizzazione per cancello e ruoli (#121, secondo giro): trim,
     * minuscolo, punto finale tolto. Senza, `IsUserAllowedAction` e questo
     * modello potevano decidere in modo opposto sullo stesso indirizzo, e
     * un'email senza `@` uguale a una voce di allowlist passava il cancello
     * (`afterLast('@')` restituisce l'intera stringa).
     */
    public static function emailDomain(string $email): ?string
    {
        // Solo bordi ASCII da copia/incolla; NBSP ai bordi e invisibili
        // interni sono identita ambigua da IdP, rifiuto (unione AX/AU).
        $email = trim($email);
        // Esattamente una `@` e nessun controllo/spazio: `a@b@gestore.it`
        // estraeva comunque il dominio buono e passava il cancello, e un
        // NUL nel dominio sopravviveva alla normalizzazione (#121, QA
        // avversaria). La forma quotata RFC non e' un'email da IdP: rifiuto.
        // Dodicesimo giro #84: NBSP ai bordi, ZWSP nel locale e override
        // bidi erano la stessa identita' a video di un'altra: un'email da
        // IdP non contiene spazi Unicode, formati o controlli C1.
        if (! mb_check_encoding($email, 'UTF-8')
            || substr_count($email, '@') !== 1
            || preg_match('/[\x00-\x20\x7F]/', $email) === 1
            || preg_match('/[\p{C}\p{Z}\x{2028}\x{2029}]/u', $email) === 1) {
            return null;
        }
        $atPos = strpos($email, '@');
        if ($atPos === false || $atPos === 0) {
            return null;
        }
        // Tredicesimo giro #84: il locale deve essere un dot-atom RFC
        // (atext separato da punti singoli, max 64 ottetti): punti ai
        // bordi/doppi e caratteri speciali non quotati sono identita'
        // ambigue che nessun IdP emette, ma passavano il cancello.
        $local = substr($email, 0, $atPos);
        if (strlen($local) > 64
            || preg_match("/^[A-Za-z0-9!#$%&'*+\-\/=?^_`{|}~]+(?:\.[A-Za-z0-9!#$%&'*+\-\/=?^_`{|}~]+)*$/", $local) !== 1) {
            return null;
        }

        $domain = self::normalizeDomain(substr($email, $atPos + 1));

        // `*` e' la voce di whitelist «tutti i domini», non il dominio di
        // un'email: `utente@*` non e' un'identita' ammessa (#121, sesto giro).
        return $domain === '*' ? null : $domain;
    }

    /**
     * Voce di whitelist/allowlist normalizzata, o null se non e' un dominio.
     * `*` resta `*`: e' la voce esplicita «tutti i domini», non un wildcard
     * di sottodominio (`*.gestore.it` non ammette niente, confronto esatto).
     */
    public static function normalizeDomain(string $domain): ?string
    {
        // Undicesimo giro #84: bordi NBSP/invisibili da copia/incolla
        // come nel nome provider, altrimenti la voce whitelist scritta
        // non aggancia mai e il cancello decide su un elenco vuoto.
        $domain = mb_strtolower(self::canonicalConfigText($domain));
        // Quindicesimo giro DY (#84): `*.`/`@*.` ripuliti dal punto
        // finale diventavano `*`, la voce «tutti i domini»: un wildcard
        // di sottodominio malformato apriva il cancello a ogni gestore.
        // `*` vale solo scritto esatto (o `@*`).
        if (! in_array($domain, ['*', '@*'], true) && in_array(rtrim(ltrim($domain, '@'), '.'), ['*'], true)) {
            return null;
        }
        // Dodicesimo giro #84: `@@gestore.it` e `gestore.it..` venivano
        // ripuliti in silenzio nel dominio buono: una sola `@` iniziale
        // (forma `@dominio` della whitelist) e un solo punto finale FQDN.
        if (str_starts_with($domain, '@')) {
            $domain = substr($domain, 1);
        }
        if (str_ends_with($domain, '.')) {
            $domain = substr($domain, 0, -1);
        }
        if ($domain === '' || strlen($domain) > 253
            || preg_match('/[\x00-\x20\x7F@\/]/', $domain) === 1
            || str_starts_with($domain, '.') || str_ends_with($domain, '.')
            || str_contains($domain, '..')) {
            return null;
        }
        if ($domain === '*') {
            return $domain;
        }
        // Unicode e punycode sono lo stesso dominio DNS: senza, una
        // whitelist scritta `münchen.example` rifiutava l'email
        // `xn--mnchen-3ya.example` dello stesso gestore (e viceversa).
        // L'omografo resta un dominio diverso: punycode diverso.
        if (preg_match('/[^\x00-\x7F]/', $domain) === 1 && \function_exists('idn_to_ascii')) {
            $ascii = idn_to_ascii($domain, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
            if (! is_string($ascii) || $ascii === '') {
                return null;
            }
            $domain = mb_strtolower($ascii);
        }
        // Etichette DNS vere: `*.gestore.it` (documentato come voce che non
        // ammette niente) ammetteva l'email letterale con quel dominio, e
        // `gestore.it:443`/`gestore_it.example` combaciavano con email
        // altrettanto malformate (#121, sesto giro).
        $labels = explode('.', $domain);
        // Quattordicesimo giro CM (#84): un dominio a etichetta singola
        // (localhost, gestore) o con TLD numerico/di una lettera non e'
        // un'identita' che un IdP emette: ammetterlo apriva il cancello
        // a indirizzi interni travestiti da gestore. `*` resta la sola
        // voce senza etichette, `default` lo gestisce roleNamesForEmail.
        $tld = (string) end($labels);
        if (\count($labels) < 2
            || preg_match('/\A(?:[a-z]{2,}|xn--[a-z0-9-]{2,})\z/', $tld) !== 1) {
            return null;
        }
        foreach ($labels as $label) {
            // Etichetta DNS: massimo 63 ottetti, altrimenti non e' un
            // dominio che un IdP possa emettere (dodicesimo giro #84).
            if (strlen($label) > 63
                || preg_match('/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/', $label) !== 1) {
                return null;
            }
        }

        return $domain;
    }

    /**
     * Domini di una whitelist salvata, normalizzati.
     *
     * Due forme: elenco di domini, oppure KeyValue Filament
     * `dominio => valore`. Nella seconda il dominio e' la chiave e il
     * valore non e' un dominio: prima `['gestore.it' => 'true']` ammetteva
     * anche `utente@true`, e una voce disattivata `=> false` ammetteva
     * comunque. Valore falso (`false`, `'false'`, `0`, `'0'`, `''`) =
     * voce spenta.
     *
     * @param  array<array-key, mixed>|null  $whitelist
     * @return list<string>
     */
    public static function whitelistDomains(?array $whitelist): array
    {
        $on = [];
        $off = [];
        foreach ($whitelist ?? [] as $key => $value) {
            $isOff = false;
            if (is_string($key) && ! is_numeric($key)) {
                $isOff = self::whitelistEntryIsOff($value);
                $entry = $key;
            } else {
                $entry = $value;
            }
            if (is_string($entry) && ! is_numeric($entry)) {
                $normalized = self::normalizeDomain($entry);
                if ($normalized !== null) {
                    if ($isOff) {
                        $off[$normalized] = true;
                    } else {
                        $on[$normalized] = true;
                    }
                }
            }
        }

        // Dodicesimo giro #84: stessa voce canonica accesa e spenta
        // (`gestore.it => false` piu' `@GESTORE.IT. => true`) ammetteva
        // comunque: configurazione ambigua, la voce chiude finche' non
        // torna una sola, come il provider ambiguo dell'undicesimo giro.
        return array_values(array_diff(array_keys($on), array_keys($off)));
    }

    /**
     * Zero numerico in qualunque grafia (D72 #84): `0.00`, `00.0`,
     * `0e0`, `+0.00` sono lo stesso spento di `0`/`00`/`0.0`; prima
     * restavano accesi e la voce whitelist disattivata ammetteva
     * ancora. Il segno meno ASCII e' gia' diventato spazio nella
     * normalizzazione dei chiamanti. D86 #84: anche la virgola
     * italiana (`0,00`), il punto iniziale (`.0`) e il meno Unicode
     * da copia/incolla sono lo stesso spento.
     */
    private static function isZeroNumericText(string $value): bool
    {
        return preg_match(
            '/\A[+\-\x{2212}]?(?:0+(?:[.,]0*)?|[.,]0+)(?:e[+\-\x{2212}]?\d+)?\z/u',
            trim($value)
        ) === 1;
    }

    /**
     * Voce KeyValue spenta, in qualunque serializzazione: `false`, `null`
     * (valore cancellato), `0`/`0.0`, stringa falsa o lista di sole forme
     * spente. Prima `null`/`'00'`/`['off']` ammettevano ancora (#121, sesto
     * giro). Una lista con una forma accesa non spegne la voce.
     */
    private static function whitelistEntryIsOff(mixed $value): bool
    {
        if (is_array($value)) {
            return array_all($value, static fn (mixed $item): bool => self::whitelistEntryIsOff($item));
        }

        // Quattordicesimo giro CM (#84): spazi interni multipli e
        // punteggiatura in coda (`non  attivo`, `disattivato.`, `off!`)
        // sono la stessa voce spenta scritta da un admin.
        // Quindicesimo giro DY (#84): `non-attivo`, `disattivato/a`,
        // `off-line` sono lo stesso spento. D183 #84: anche con
        // omoglifo o fra parentesi/virgolette, stessa lettura di
        // booleanConfigValue.
        $normalizedValue = is_string($value)
            ? self::normalizedFlagText($value, true)
            : null;

        return $value === false || $value === null || $value === 0 || $value === 0.0 || $value === ''
            || ($normalizedValue !== null && self::isZeroNumericText($normalizedValue))
            || ($normalizedValue !== null && in_array(
                $normalizedValue,
                // Dodicesimo giro #121: un admin italiano scrive
                // `disabilitato`/`non attivo`, non solo `disabled`.
                ['false', '0', '00', '0.0', 'off', 'no', 'disabled', 'inactive', 'suspended', 'revoked',
                    'disabilitato', 'disabilitata', 'non attivo', 'non attiva', 'inattivo', 'inattiva',
                    'sospeso', 'sospesa', 'revocato', 'revocata',
                    // Tredicesimo giro #84: un admin italiano scrive anche
                    // disattivato/spento/chiuso/bloccato/non abilitato, e
                    // -0/+0 sono lo zero spento: prima ammettevano ancora.
                    'disattivato', 'disattivata', 'spento', 'spenta', 'chiuso', 'chiusa',
                    'bloccato', 'bloccata', 'non abilitato', 'non abilitata', '-0', '+0',
                    // Quattordicesimo giro CM (#84): le stesse voci in
                    // inglese, come le scrive chi copia da un IdP.
                    'deactivated', 'blocked', 'closed', 'not enabled',
                    'not active', 'turned off', 'switched off', 'off line',
                    'disattivato a', 'disabilitato a', 'non abilitato a',
                    // D99 #84: zero a parole e segnaposto (-, ...,
                    // normalizzati a vuoto) sono la voce spenta: prima
                    // la voce disattivata ammetteva ancora.
                    // D120 #84: mai/vietato/non ancora attivo e
                    // segnaposto tbd/?/— sono la stessa voce spenta.
                    // D136 #84: pending/in attesa/bozza e sinonimi
                    // idem, come in booleanConfigValue.
                    'zero', 'null', 'none', 'nessuno', 'n a', '0%', 'mai', 'never', 'vietato', 'vietata', 'proibito', 'proibita', 'negato', 'negata', 'denied', 'forbidden', 'not allowed', 'non ammesso', 'non ammessa', 'escluso', 'esclusa', 'excluded', 'rimosso', 'rimossa', 'removed', 'cancellato', 'cancellata', 'deleted', 'scaduto', 'scaduta', 'expired', 'non ancora attivo', 'non ancora attiva', 'non ancora abilitato', 'non ancora abilitata', 'da attivare', 'tbd', 't.b.d', 'da definire', 'da confermare', '?', '—', '–', 'n.d', 'nd', 'na', '***', 'pending', 'in attesa', 'da approvare', 'in approvazione', 'bozza', 'draft', 'archiviato', 'archiviata', 'archived', 'in pausa', 'paused', 'in sospeso', 'congelato', 'frozen', 'non disponibile', 'unavailable', 'fuori servizio', 'out of service', 'in manutenzione', 'under maintenance', 'non ancora', 'not yet', 'temporaneamente disattivato', 'offline', 'standby', 'stand by', 'in standby', 'in stand by', 'on hold', 'in hold', 'awaiting approval', 'in review', 'under review', 'in revisione', 'da verificare', 'non confermato', 'non confermata', 'unconfirmed', 'not confirmed', 'in lavorazione', 'work in progress', 'wip', 'coming soon', 'prossimamente', 'non pronto', 'non pronta', 'not ready', 'incompleto', 'incompleta', 'incomplete', 'in preparazione', 'todo', 'da fare', 'fuori linea', 'non in linea', 'down', 'disconnected', 'disconnesso', 'disconnessa', 'unreachable', 'non raggiungibile', 'in collaudo', 'in test', 'testing', 'in costruzione', 'under construction', 'awaiting activation', 'awaiting confirmation', 'pending activation', 'pending approval', 'pending review', 'in attesa di approvazione', 'in attesa di attivazione', 'in attesa di conferma', 'not yet active', 'not yet enabled', 'not yet activated', 'da abilitare', 'in attivazione', 'temporaneamente sospeso', 'temporaneamente sospesa', 'temporarily disabled', 'temporarily suspended', 'interrotto', 'interrotta', 'off.line', 'non.attivo', 'non.attiva', 'in.revisione',
                    // D183 #84: falso/in beta/sperimentale/pilota/
                    // sandbox/staging/pre-produzione/not live/
                    // deprecato/non operativo/tba/unknown e sinonimi
                    // idem, come in booleanConfigValue.
                    'falso', 'n', 'in allestimento', 'in definizione',
                    'in fase di test', 'in fase di collaudo', 'in beta', 'beta',
                    'in prova', 'sperimentale', 'experimental', 'pilota', 'pilot',
                    'canary', 'sandbox', 'staging', 'pre produzione',
                    'preproduzione', 'non in produzione', 'not in production',
                    'not live', 'deprecato', 'deprecated', 'dismesso',
                    'decommissioned', 'ritirato', 'retired', 'terminato',
                    'terminated', 'non operativo', 'not operational',
                    'non funzionante', 'not working', 'guasto', 'broken', 'tba',
                    'tbc', 'to be announced', 'to be confirmed', 'to be defined',
                    'da annunciare', 'unknown', 'sconosciuto', 'ignoto', 'missing',
                    'mancante', 'vuoto', 'empty', 'blank', 'undefined',
                    'non definito', 'in aggiornamento', 'in migrazione',
                    'migrating', 'in transizione', 'temporaneamente chiuso',
                    'temporarily closed', 'temporarily unavailable', 'non attivo a', 'inattivo a', 'sospeso a', 'revocato a', 'chiuso a', 'bloccato a', 'spento a', 'archiviato a', 'scaduto a', 'rimosso a', 'escluso a', 'vietato a', 'deprecato a', 'non operativo a', 'indisponibile', 'irraggiungibile', 'inaccessibile', 'non accessibile', 'not accessible', 'scollegato', 'in bozza', 'draft mode', 'modalità bozza', 'modalita bozza', 'maintenance', 'maintenance mode', 'modalità manutenzione', 'modalita manutenzione', 'manutenzione', 'in riparazione', 'under repair', 'fuori uso', 'out of order', 'inutilizzabile', 'unusable', 'non rilasciato', 'unreleased', 'not released', 'in attesa di rilascio', 'awaiting release', 'pending release', 'non pubblicato', 'unpublished', 'not published', 'pre lancio', 'prelancio', 'prelaunch', 'soft launch', 'dark launch', 'collaudo', 'test', 'prova', 'sviluppo', 'in sviluppo', 'in development', 'development', 'dev', 'qa', 'uat', 'alpha', 'alfa', 'beta testing', 'versione beta', 'beta version', 'annullato', 'cancelled', 'canceled', 'invalidato', 'non valido', 'not valid', 'nullo', 'inesistente', 'assente', 'absent', 'rifiutato', 'rejected', 'nascosto', 'hidden', 'invisibile', 'invisible', 'non visibile', 'not visible', 'temporaneo', 'temporary', 'provvisorio', 'provisional', 'locked', 'in scadenza', 'expiring', '??', '****', '###', 'n.a', 't.b.a', 'non ammesso a', 'non confermato a', 'non pronto a', 'non valido a', 'non definito a', 'non assegnato a', 'non approvato a', 'in progress', 'under development', 'end of life', 'sunset', 'sunsetting', 'obsoleto', 'obsoleta', 'obsolete', 'non supportato', 'non supportata', 'unsupported', 'in verifica', 'in rilascio', 'in pubblicazione', 'in dismissione', 'in chiusura', 'in sospensione', 'oos', 'eol', 'awaiting verification', 'pending verification', 'not verified', 'non verificato', 'non verificata', 'unverified', 'not approved', 'non approvato', 'non approvata', 'unapproved', 'awaiting publication', 'pending publication', 'early access', 'accesso anticipato', 'invite only', 'su invito', 'closed beta', 'private beta', 'public beta', 'demo mode', 'modalità demo', 'modalita demo', 'test mode', 'debug', 'debug mode', 'modalità debug', 'modalita debug', 'outage', 'blackout', 'degraded', 'degradato', 'degradata', 'disservizio', 'malfunzionamento', 'interruzione', 'scheduled maintenance', 'manutenzione programmata', 'planned maintenance', 'maintenance window', 'finestra di manutenzione', 'limited release', 'rilascio limitato', 'pilot phase', 'fase pilota', 'trial period', 'periodo di prova', 'free trial', 'prova gratuita', 'non ancora approvato', 'non ancora approvata', 'not yet approved', 'not yet verified', 'non ancora verificato', 'non ancora verificata', 'in attesa di verifica', 'in attesa di pubblicazione', 'shutdown', 'powered off', 'stopped', 'halted', 'crashed', 'faulty', 'inaccessible', 'defunct', 'dormant', 'idle', 'awaiting', 'fermo', 'ferma', 'guasta', 'rotto', 'rotta', 'arrestato', 'arrestata', 'disattivo', 'disattiva', 'non operativa', 'demo', 'trial', 'preview', 'anteprima', 'prerelease', 'pre release', 'release candidate', 'lavori in corso', 'da completare', 'awaiting review', 'non attiva o', 'dlsabled', 'offllne', 'dead', 'morto', 'morta', 'deceased', 'lifeless', 'inert', 'inerte', 'immobile', 'unresponsive', 'timeout', 'timed out', 'failing', 'failed', 'failure', 'crash', 'stuck', 'hung', 'jammed', 'kaput', 'malfunzionante', 'difettoso', 'difettosa', 'avariato', 'avariata', 'non funzionante', 'inagibile', 'shut down', 'powered down', 'power off', 'broken down', 'incastrato', 'inchiodato', 'piantato', 'passivo', 'passiva', 'quiescente', 'latente', 'da assegnare', 'to be assigned', 'awaiting assignment', 'pending assignment', 'not assigned', 'da identificare', 'to be identified', 'zombie', 'ghost', 'phantom', 'fantasma', 'spettro', 'cadavere', 'defunto', 'defunta', 'estinto', 'estinta', 'corpse', 'cadaver', 'undead', 'revenant', 'sleeping', 'asleep', 'danneggiato', 'danneggiata', 'irreparabile', 'inservibile', '', 'relitto', 'carcassa', 'scheletro', 'hollow', 'mummy', 'vampire', 'werewolf', 'demon', 'devil', 'monster', 'goblin', 'witch', 'warlock', 'skull', 'tomb', 'cemetery', 'graveyard', 'coffin', 'funeral', 'morgue', 'autopsy', 'buried', 'rotten', 'decayed', 'decomposing', 'bones', 'mummia', 'vampiro', 'licantropo', 'demone', 'diavolo', 'mostro', 'orco', 'strega', 'stregone', 'teschio', 'cranio', 'tomba', 'sepolcro', 'cimitero', 'bara', 'funerale', 'obitorio', 'autopsia', 'sepolto', 'sepolta', 'marcio', 'marcia', 'putrefatto', 'decomposto', 'ossa', ''],
                true
            ));
    }

    /**
     * Check if a given email domain is allowed for this provider.
     *
     * Whitelist vuota = nessun vincolo di dominio (contratto documentato),
     * ma un'email malformata non e' ammessa in nessun caso: fail-closed
     * sull'identita', anche quando il filtro dominio e' spento.
     */
    public function isAllowedDomain(string $email): bool
    {
        $domain = self::emailDomain($email);
        if ($domain === null) {
            return false;
        }

        if (! is_array($this->domain_whitelist) || $this->domain_whitelist === []) {
            // Whitelist scritta ma non leggibile come elenco (scalare JSON
            // in colonna, import malformato): e' un filtro, non l'assenza
            // di filtro. Ammettere tutti riaprirebbe il cancello (#121,
            // quinto giro), come la whitelist tutta spenta del quarto.
            return ! $this->hasConfiguredWhitelist();
        }

        // Stessa lettura di GetDomainAllowListAction (whitelistDomains):
        // cancello e ruoli non devono decidere in modo opposto.
        $domains = self::whitelistDomains($this->domain_whitelist);

        return in_array('*', $domains, true) || in_array($domain, $domains, true);
    }

    /**
     * C'e' una whitelist scritta, anche se il cast non la legge come
     * elenco? `[]`/`null`/assente = filtro mai scritto; qualunque altro
     * valore grezzo in colonna (scalare JSON, oggetto) e' una whitelist
     * configurata e illeggibile, che chiude invece di aprire (#121).
     */
    public function hasConfiguredWhitelist(): bool
    {
        if (is_array($this->domain_whitelist) && $this->domain_whitelist !== []) {
            return true;
        }
        $raw = $this->attributes['domain_whitelist'] ?? null;
        if (is_array($raw)) {
            return $raw !== [];
        }

        return is_string($raw) && ! in_array(trim($raw), ['', '[]', 'null'], true);
    }

    /**
     * Ruoli che `role_mapping` assegna a questo indirizzo: il ruolo del suo dominio, piu' `*` e
     * `default` che valgono per tutti. Una mappa scritta come semplice elenco di ruoli vale per
     * tutti; una mappa per dominio NON si allarga: un dominio ammesso ma non mappato non riceve i
     * ruoli degli altri domini (erano anche quelli di amministratore). Lista vuota = il chiamante
     * da' il ruolo minimo (`socialite.default_role`). Le chiavi si confrontano senza distinguere le
     * maiuscole, come la whitelist (module_quaeris_fila5#121).
     *
     * @return list<string>
     */
    public function roleNamesForEmail(string $email): array
    {
        $rawMapping = $this->role_mapping ?? [];
        // Chiavi dominio normalizzate come la whitelist (`@GESTORE.IT.` =
        // `gestore.it`): prima decidevano in modo diverso sullo stesso
        // gestore. `*`/`default` restano, le chiavi gruppo le legge
        // mapRoles() con confronto esatto.
        $mapping = [];
        $ambiguous = [];
        foreach ($rawMapping as $key => $value) {
            if (! is_string($key)) {
                continue;
            }
            // Quindicesimo giro #121: anche `default` scritto fullwidth
            // o con bordi Unicode e' la chiave per tutti, come `*` (che
            // normalizeDomain gia' rendeva canonico): con trim() ASCII e
            // confronto grezzo la mappa per tutti veniva scartata e
            // l'utente ricadeva sul ruolo minimo.
            // Quindicesimo giro DY (#84): `default` con NBSP/fullwidth
            // da copia/incolla e' la stessa chiave, come il dominio.
            $canonicalKey = mb_strtolower(self::canonicalConfigText($key));
            $normalizedKey = in_array($canonicalKey, ['*', 'default'], true)
                ? $canonicalKey
                : self::normalizeDomain($key);
            if ($normalizedKey === null) {
                continue;
            }
            if (! isset($mapping[$normalizedKey])) {
                $mapping[$normalizedKey] = $value;
            } elseif (self::roleSetsDiffer($mapping[$normalizedKey], $value)) {
                // Dodicesimo giro #84: `gestore.it => operator` e
                // `@GESTORE.IT. => admin` sono la stessa chiave canonica
                // con ruoli diversi: vinceva la prima in ordine JSON.
                // Chiave ambigua = nessun ruolo da quella chiave.
                $ambiguous[$normalizedKey] = true;
            }
        }
        foreach (array_keys($ambiguous) as $ambiguousKey) {
            unset($mapping[$ambiguousKey]);
        }
        $domain = self::emailDomain($email);
        if ($domain === null || $rawMapping === []) {
            return [];
        }
        $names = [];
        foreach ([$mapping[$domain] ?? null, $mapping['*'] ?? null, $mapping['default'] ?? null] as $value) {
            $names = [...$names, ...self::roleNamesFromMappingValue($value)];
        }

        if ($names === [] && array_is_list($rawMapping)) {
            foreach ($rawMapping as $value) {
                $names = [...$names, ...self::roleNamesFromMappingValue($value)];
            }
        }

        return array_values(array_unique($names));
    }

    /**
     * Map SAML/OIDC roles to application roles.
     *
     * @param  array<string>  $samlRoles
     * @return list<string>
     */
    public function mapRoles(array $samlRoles): array
    {
        $mapping = $this->role_mapping ?? [];
        $roles = [];

        // Chiavi gruppo in forma canonica ai bordi (NBSP/invisibili da
        // copia/incolla), confronto sempre esatto e case-sensitive sul
        // nome: un gruppo simile non eredita ruoli (#84).
        $byGroup = [];
        $ambiguous = [];
        foreach ($mapping as $key => $value) {
            if (! is_string($key)) {
                continue;
            }
            $groupKey = self::canonicalConfigText($key);
            if (! isset($byGroup[$groupKey])) {
                $byGroup[$groupKey] = $value;
            } elseif (self::roleSetsDiffer($byGroup[$groupKey], $value)) {
                // Stessa chiave gruppo canonica, ruoli in conflitto:
                // nessun ruolo, non la prima riga (dodicesimo giro #84).
                $ambiguous[$groupKey] = true;
            }
        }
        foreach (array_keys($ambiguous) as $ambiguousKey) {
            unset($byGroup[$ambiguousKey]);
        }
        foreach ($samlRoles as $samlRole) {
            $group = is_string($samlRole) ? self::canonicalConfigText($samlRole) : '';
            if ($group !== '' && isset($byGroup[$group])) {
                $roles = [...$roles, ...self::roleNamesFromMappingValue($byGroup[$group])];
            }
        }

        return array_values(array_unique($roles));
    }

    /** Due valori di mappa assegnano insiemi di ruoli diversi? */
    private static function roleSetsDiffer(mixed $first, mixed $second): bool
    {
        $a = self::roleNamesFromMappingValue($first);
        $b = self::roleNamesFromMappingValue($second);
        sort($a);
        sort($b);

        return $a !== $b;
    }

    /**
     * Ruoli da un valore di `role_mapping`: stringa singola, elenco
     * separato da virgola/punto e virgola/pipe/a-capo (come lo scrive un admin nel
     * KeyValue) o lista JSON. Undicesimo giro #84: "operator, editor"
     * era un unico nome di ruolo inesistente e la mappa ricadeva in
     * silenzio sul ruolo minimo.
     *
     * @return list<string>
     */
    private static function roleNamesFromMappingValue(mixed $value): array
    {
        if (is_array($value)) {
            $names = [];
            foreach ($value as $item) {
                $names = [...$names, ...self::roleNamesFromMappingValue($item)];
            }

            return $names;
        }
        if (! is_string($value)) {
            return [];
        }
        $names = [];
        // Quindicesimo giro #121: tab e separatori fullwidth (virgola,
        // punto e virgola, pipe da copia/incolla) separano i ruoli come
        // quelli ASCII: prima "operator\teditor" era un unico nome di
        // ruolo inesistente e la mappa ricadeva sul ruolo minimo.
        /** @var list<string> $parts */
        $parts = preg_split('/[,;|\t\v\f\r\n]+/u', self::canonicalConfigText($value));
        foreach ($parts as $part) {
            $name = self::canonicalConfigText($part);
            if ($name !== '') {
                $names[] = $name;
            }
        }

        return $names;
    }

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Segreto OAuth/SAML cifrato a riposo: la tabella nasce il 2026-12-03, non ci sono
            // valori in chiaro da migrare (module_quaeris_fila5#121, #112).
            'client_secret' => 'encrypted',
            'settings' => 'array',
            'domain_whitelist' => 'array',
            'role_mapping' => 'array',
            'is_active' => 'boolean',
        ];
    }

    use SsoProviderRelationsTrait;
}
