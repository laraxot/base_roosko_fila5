<?php

declare(strict_types=1);

namespace Modules\User\Actions\Socialite;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\User\Events\RegistrationNotEnabled;
use Modules\User\Events\UserNotAllowed;
use Modules\User\Models\SsoProvider;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * @see docs/contracts/process-callback-action.md
 *
 * @contract docs/contracts/process-callback-action.md
 */
final class ProcessCallbackAction
{
    use QueueableAction;

    public function execute(string $lang, string $provider): RedirectResponse
    {
        $entryLang = session()->pull(ProcessCallbackSession::KEY);
        $supported = LaravelLocalization::getSupportedLanguagesKeys();
        app()->setLocale(is_string($entryLang) && in_array($entryLang, $supported, true) ? $entryLang : $lang);

        app(ValidateProviderAction::class)->execute($provider);
        $oauthUser = app(RetrieveOauthUserAction::class)->execute($provider);
        if ($oauthUser === null || ! $this->hasUsableProviderId($oauthUser) || ! $this->hasUsableEmail($oauthUser)) {
            // Nessun utente, nessuna email, o email che il provider dichiara
            // NON verificata: stesso esito generico, senza dire quale dei tre
            // (niente enumerazione, niente dati dell'IdP in pagina, #122).
            return app(RedirectToLoginAction::class)->execute('auth.login-failed');
        }
        if (! app(IsUserAllowedAction::class)->execute($oauthUser, $provider)) {
            UserNotAllowed::dispatch($oauthUser);

            return app(RedirectToLoginAction::class)->execute('auth.user-not-allowed');
        }

        $socialiteUser = app(RetrieveSocialiteUserAction::class)->execute($provider, $oauthUser);
        if ($socialiteUser) {
            return app(LoginUserAction::class)->execute(
                $socialiteUser,
                app(IsMfaSatisfiedByIdpAction::class)->execute($provider, $oauthUser),
            );
        }
        if (! app(IsRegistrationEnabledAction::class)->execute()) {
            // Decisione D1 #122: a registrazione chiusa resta l'aggancio
            // stretto per email verificata (claim vero, allowlist del
            // gestore, un solo account locale, audit + notifica). Se una
            // condizione manca, stesso rifiuto di sempre, nessun account
            // nuovo nasce da qui.
            $linked = app(LinkVerifiedEmailWhenRegistrationClosedAction::class)->execute($provider, $oauthUser);
            if ($linked !== null) {
                return app(LoginUserAction::class)->execute(
                    $linked,
                    app(IsMfaSatisfiedByIdpAction::class)->execute($provider, $oauthUser),
                );
            }
            RegistrationNotEnabled::dispatch($provider, $oauthUser);

            return app(RedirectToLoginAction::class)->execute('auth.registration-not-enabled');
        }

        $userClass = XotData::make()->getUserClass();
        // Stessa identita' a meno di maiuscole e spazi ai bordi: il cancello
        // li ripulisce gia', il lookup no, e ` Vittima@Example.COM ` creava
        // un secondo account invece di agganciare quello esistente (#122,
        // undicesimo giro). Solo qui, a registrazione abilitata: a
        // registrazione chiusa l'aggancio per email a registrazione chiusa segue la decisione D1 #122 sopra.
        $normalizedEmail = SsoProvider::normalizeEmail((string) $oauthUser->getEmail());
        // Quattordicesimo giro #122: anche il lato tabella va letto in
        // forma normalizzata. Un account locale legacy con NBSP/BOM ai
        // bordi dell'email non combaciava con LOWER(TRIM(email)) (TRIM
        // toglie solo spazi ASCII) e il ritorno SSO creava un secondo
        // account invece di agganciare quello esistente. E se due
        // account locali collidono nella forma normalizzata (pulito +
        // NBSP), first() agganciava il primo in silenzio: ambiguo =
        // stesso rifiuto generico, nessun aggancio e nessun terzo
        // account, come i provider duplicati dell'unione AH.
        $emailExpression = 'email';
        $bindings = [];
        foreach (["\t", "\n", "\r", "\u{00A0}", "\u{1680}", "\u{2000}", "\u{2001}", "\u{2002}", "\u{2003}", "\u{2004}", "\u{2005}", "\u{2006}", "\u{2007}", "\u{2008}", "\u{2009}", "\u{200A}", "\u{202F}", "\u{205F}", "\u{3000}", "\u{00AD}", "\u{061C}", "\u{200B}", "\u{200C}", "\u{200D}", "\u{200E}", "\u{200F}", "\u{202A}", "\u{202B}", "\u{202C}", "\u{202D}", "\u{202E}", "\u{2060}", "\u{2061}", "\u{2062}", "\u{2063}", "\u{2064}", "\u{2066}", "\u{2067}", "\u{2068}", "\u{2069}", "\u{206A}", "\u{206B}", "\u{206C}", "\u{206D}", "\u{206E}", "\u{206F}", "\u{FEFF}"] as $invisible) {
            $emailExpression = "REPLACE({$emailExpression}, ?, '')";
            $bindings[] = $invisible;
        }
        // Quindicesimo giro #122: anche il dominio salvato si legge in
        // forma canonica. Un account locale legacy con punto finale
        // FQDN (`utente@gestore.it.`) o dominio Unicode
        // (`utente@münchen.example`) non combaciava con l'email IdP
        // normalizzata e ne nasceva un secondo. I candidati si cercano
        // per parte locale (la SQL non sa rendere punycode) e decide il
        // confronto PHP su normalizeEmail() di entrambi i lati; la
        // collisione fra due account resta ambigua e rifiutata sopra.
        $localPart = substr($normalizedEmail, 0, (int) strpos($normalizedEmail, '@'));
        /** @var Collection<int, UserContract> $matches */
        $matches = $userClass::query()
            ->whereRaw(
                "SUBSTR(LOWER(TRIM({$emailExpression})), 1, ?) = ?",
                [...$bindings, mb_strlen($localPart) + 1, $localPart.'@'],
            )
            ->get()
            ->filter(static fn (UserContract $row): bool => SsoProvider::normalizeEmail(
                preg_replace('/[\p{Cf}\p{Z}\t\n\r]+/u', '', (string) $row->email),
            ) === $normalizedEmail)
            ->values();
        if ($matches->count() > 1) {
            return app(RedirectToLoginAction::class)->execute('auth.login-failed');
        }
        /** @var UserContract|null $user */
        $user = $matches->first();
        $socialiteUser = $user !== null
            ? app(RegisterSocialiteUserAction::class)->execute($provider, $oauthUser, $user)
            : app(RegisterOauthUserAction::class)->execute($provider, $oauthUser);
        $socialiteUserObj = $socialiteUser->user;
        if ($socialiteUserObj === null || ! $socialiteUserObj->canAccessSocialite()) {
            return app(RedirectToLoginAction::class)->execute('auth.user-not-allowed');
        }
        /** @var UserContract|null $authUser */
        $authUser = Auth::user();
        if ($authUser !== null && method_exists($authUser, 'canAccessSocialite') && ! $authUser->canAccessSocialite()) {
            return redirect()->route(Auth::check() ? 'filament.user.pages.dashboard' : 'filament.user.auth.login');
        }

        return app(LoginUserAction::class)->execute($socialiteUser);
    }

    /**
     * L'aggancio all'account locale avviene per email (INV-7 del contratto):
     * serve un'email presente e non dichiarata falsa dal provider. Il claim
     * `email_verified` assente non blocca (Entra ID di un tenant gestore puo'
     * non emetterlo: la fiducia e' nel tenant concordato, #84); un `false`
     * esplicito si', perche' altrimenti chi registra quell'email presso un
     * provider permissivo entra nell'account locale altrui.
     */
    /**
     * Un provider_id vuoto non e' un'identita': cercarlo aggancerebbe il
     * primo collegamento con id vuoto in tabella e farebbe login come
     * quell'utente (#122, quarto giro). `0` resta un id possibile.
     */
    private function hasUsableProviderId(SocialiteUserContract $oauthUser): bool
    {
        $id = $oauthUser->getId();

        // Solo NBSP/spazi Unicode: vuoto come l'id vuoto ASCII, non
        // un'identita' da cercare in tabella (#122, dodicesimo giro).
        return (is_string($id) || is_int($id)) && SsoProvider::trimUnicodeBorders((string) $id) !== '';
    }

    private function hasUsableEmail(SocialiteUserContract $oauthUser): bool
    {
        $email = $oauthUser->getEmail();
        if (! is_string($email) || SsoProvider::trimUnicodeBorders($email) === '') {
            return false;
        }

        if (method_exists($oauthUser, 'getRaw')) {
            $raw = $oauthUser->getRaw();
            if (is_array($raw)) {
                // `email_verified` OIDC e `xms_edov` Entra (dominio email
                // verificato dal tenant): un falso esplicito chiude in
                // qualunque serializzazione, anche stringa con maiuscole
                // o spazi (`FALSE`, ` False `) da un IdP che non emette
                // booleani JSON. Assente non blocca, come sopra.
                // Chiave nuda o con namespace (Auth0
                // `https://host/email_verified`), maiuscole incluse:
                // confronto sull'ultimo segmento, come i claim gruppi.
                // Valore falso anche in lista o `disabled` (quinto giro).
                if (self::rawDeclaresUnverifiedEmail($raw, 0)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Claim di verifica non verificata nel raw, anche annidato
     * (`claims`/`userinfo`/`id_token`) o con chiave a punto
     * (`email.verified`): D56 (#122) quelle forme non chiudevano e
     * l'aggancio per email all'account locale restava aperto.
     * Profondita' limitata: il raw viene dall'IdP, non e' fidato.
     *
     * @param  array<array-key, mixed>  $raw
     */
    private static function rawDeclaresUnverifiedEmail(array $raw, int $depth): bool
    {
        // D75 (#122): scansione iterativa con budget di nodi, non
        // profondita' 5: un claim falso annidato oltre il quinto
        // livello o dentro un oggetto (`claims` stdClass da un IdP)
        // non chiudeva e l'aggancio per email restava aperto. Il raw
        // non e' fidato: tetto a 10000 nodi e profondita' 32.
        // D89 (#122): oltre budget o profondita' la scansione smetteva
        // di guardare e dichiarava verificato (fail-open): un raw con
        // diecimila nodi di riempimento prima del claim falso, o
        // annidato oltre il tetto, riapriva l'aggancio. Ora l'eccesso
        // chiude con lo stesso rifiuto generico; tetti configurabili
        // (`socialite.raw_claim_scan_max_nodes` / `_max_depth`) e
        // reversibili per un tenant legittimo con raw piu' grande.
        $maxNodes = config('socialite.raw_claim_scan_max_nodes', 10000);
        $maxNodes = is_int($maxNodes) && $maxNodes > 0 ? $maxNodes : 10000;
        $maxDepth = config('socialite.raw_claim_scan_max_depth', 32);
        $maxDepth = is_int($maxDepth) && $maxDepth > 0 ? $maxDepth : 32;
        $stack = [[$raw, $depth]];
        $nodes = 0;
        while ($stack !== []) {
            [$current, $currentDepth] = array_pop($stack);
            if ($currentDepth > $maxDepth) {
                return true;
            }
            foreach ($current as $key => $verified) {
                if (++$nodes > $maxNodes) {
                    return true;
                }
                if (is_string($key)) {
                    // Chiave nuda o con namespace (Auth0
                    // `https://host/email_verified`), maiuscole incluse.
                    // D75: separatori punto/trattino/due-punti/spazio/
                    // pipe/slash sono lo stesso claim.
                    // D89 (#122): anche camelCase (`isEmailVerified`,
                    // `verifiedEmail`), omoglifi e accenti combinanti
                    // sono lo stesso claim: confronto compatto senza
                    // separatori sulla forma ripiegata, ultimo segmento
                    // o suffisso dell'intera chiave con namespace.
                    $canonicalKey = self::foldClaimText(SsoProvider::canonicalConfigText($key));
                    $last = (string) substr(strrchr('/'.trim($canonicalKey, '/'), '/') ?: '', 1);
                    // D128 (#122): chiave simbolo-leet (`em@il_ver!fied`)
                    // e' lo stesso claim: i simboli che valgono una
                    // lettera si ripiegano prima di compattare.
                    $compact = static fn (string $claim): string => preg_replace(
                        '/[^a-z0-9]+/', '', strtr(mb_strtolower($claim), ['@' => 'a', '$' => 's', '!' => '1', '|' => '1', '+' => 't'])
                    ) ?? '';
                    // D112 (#122): claim con suffisso flag/status/
                    // state/value/result (`email_verified_flag`,
                    // `emailVerifiedStatus`, `xms_edov_flag`), forma
                    // verified_email_address e chiave leet
                    // (`email_ver1fied`, `emai1_verified`) non
                    // chiudevano. `email_verified_at` resta fuori:
                    // il suo nullo e' legittimo, non una non-verifica.
                    // D128 (#122): sinonimi confirmed/validated/
                    // verification e suffissi bool/check/confirmation/
                    // indicator dichiarano la stessa verifica.
                    // D144 (#122): sinonimi verify/mail-confirmed dichiarano
                    // la stessa verifica.
                    // D160 (#122): sinonimi mail-is-verified/address e
                    // suffissi code/type/level/claim dichiarano la
                    // stessa verifica.
                    $claims = ['emailverified', 'verifiedemail', 'isemailverified', 'emailisverified', 'verifiedemailaddress', 'emailaddressverified', 'xmsedov', 'emailconfirmed', 'emailconfirmation', 'emailvalidated', 'emailvalidation', 'emailverification', 'isverifiedemail', 'mailverified', 'verifiedmail', 'emailverify', 'verifyemail', 'mailconfirmed', 'mailvalidated', 'emailaddressconfirmed', 'ismailverified', 'mailisverified', 'verifiedmailaddress', 'mailaddressverified', 'emailaddressisverified'];
                    $suffixes = ['', 'flag', 'status', 'state', 'value', 'result', 'bool', 'boolean', 'check', 'checked', 'confirmation', 'indicator', 'outcome', 'verdict', 'answer', 'response', 'decision', 'code', 'type', 'kind', 'mode', 'level', 'score', 'text', 'label', 'name', 'claim', 'assertion', 'attestation', 'proof', 'evidence', 'signal', 'marker', 'tag', 'field', 'property', 'attribute', 'info', 'data', 'detail', 'details', 'summary', 'report', 'record', 'entry', 'item', 'object', 'payload'];
                    $isClaim = false;
                    foreach (self::leetCompactVariants($compact($last)) as $variant) {
                        foreach ($claims as $claim) {
                            foreach ($suffixes as $suffix) {
                                if ($variant === $claim.$suffix) {
                                    $isClaim = true;
                                    break 3;
                                }
                            }
                        }
                    }
                    if (! $isClaim) {
                        foreach (self::leetCompactVariants($compact($canonicalKey)) as $variant) {
                            foreach ($claims as $claim) {
                                foreach ($suffixes as $suffix) {
                                    if (str_ends_with($variant, $claim.$suffix)) {
                                        $isClaim = true;
                                        break 3;
                                    }
                                }
                            }
                        }
                    }
                    if ($isClaim && self::claimDeclaresUnverified($verified)) {
                        return true;
                    }
                }
                if (is_array($verified)) {
                    $stack[] = [$verified, $currentDepth + 1];
                } elseif ($verified instanceof \Traversable) {
                    $stack[] = [iterator_to_array($verified), $currentDepth + 1];
                } elseif (is_object($verified)) {
                    $stack[] = [get_object_vars($verified), $currentDepth + 1];
                }
            }
        }

        return false;
    }

    /**
     * Testo claim in forma ripiegata (D89 #122): omoglifi
     * cirillici/greci, small caps e accenti combinanti sono la stessa
     * chiave per chi legge; NFKC non li ripiega.
     */
    private static function foldClaimText(string $value): string
    {
        $value = strtr($value, [
            "\u{0430}" => 'a', "\u{0435}" => 'e', "\u{043E}" => 'o', "\u{0440}" => 'p',
            "\u{0441}" => 'c', "\u{0443}" => 'y', "\u{0445}" => 'x', "\u{0456}" => 'i',
            "\u{03B1}" => 'a', "\u{03B5}" => 'e', "\u{03B9}" => 'i', "\u{03BA}" => 'k',
            "\u{03BF}" => 'o', "\u{03C1}" => 'p', "\u{03C4}" => 't', "\u{03C7}" => 'x',
            "\u{1D00}" => 'a', "\u{0299}" => 'b', "\u{1D04}" => 'c', "\u{1D05}" => 'd',
            "\u{1D07}" => 'e', "\u{0262}" => 'g', "\u{029C}" => 'h', "\u{026A}" => 'i',
            "\u{1D0A}" => 'j', "\u{1D0B}" => 'k', "\u{029F}" => 'l', "\u{1D0D}" => 'm',
            "\u{0274}" => 'n', "\u{1D0F}" => 'o', "\u{1D18}" => 'p', "\u{0280}" => 'r',
            "\u{1D1B}" => 't', "\u{1D1C}" => 'u', "\u{1D20}" => 'v', "\u{028F}" => 'y',
            "\u{1D22}" => 'z',
            // D128 (#122): omoglifi restanti della stessa parola.
            "\u{0455}" => 's', "\u{0458}" => 'j', "\u{04BB}" => 'h',
            "\u{03BD}" => 'v', "\u{03C5}" => 'u',
            // D144 (#122): omoglifi pieni georgiani/armeni/Cherokee/
            // copti, stessa mappa di CanonicalSurveyCodeAction:
            // chiave e valore (`f`+georgiano+`lse`) in quella forma
            // non chiudevano.
            "\u{13A0}" => 'd', "\u{13A1}" => 'r', "\u{13A2}" => 's', "\u{13A5}" => 'i',
            "\u{13A6}" => 'u', "\u{13A9}" => 'y', "\u{13AA}" => 'g', "\u{13AC}" => 'e',
            "\u{13AE}" => 'g', "\u{13B3}" => 'w', "\u{13B7}" => 'm', "\u{13BB}" => 'h',
            "\u{13BE}" => 'o', "\u{13C0}" => 'g', "\u{13C2}" => 'h', "\u{13C3}" => 'l',
            "\u{13C5}" => 's', "\u{13C6}" => 'd', "\u{13C7}" => 'z', "\u{13C9}" => 'v',
            "\u{13CA}" => 'j', "\u{13CB}" => 'r', "\u{13CC}" => 'b', "\u{13CE}" => 'l',
            "\u{13CF}" => 'l', "\u{13D2}" => 'r', "\u{13D4}" => 't', "\u{13D5}" => 'a',
            "\u{13D9}" => 'v', "\u{13DA}" => 's', "\u{13DC}" => 'l', "\u{13DE}" => 'l',
            "\u{13DF}" => 'c', "\u{13E0}" => 'g', "\u{13E6}" => 'k', "\u{13EB}" => 'l',
            "\u{13EC}" => 'e', "\u{13EE}" => 'g', "\u{13F3}" => 'w', "\u{13F4}" => 'y',
            "\u{AB70}" => 'd', "\u{AB71}" => 'r', "\u{AB72}" => 's', "\u{AB75}" => 'i',
            "\u{AB76}" => 'u', "\u{AB79}" => 'y', "\u{AB7A}" => 'g', "\u{AB7C}" => 'e',
            "\u{AB7E}" => 'g', "\u{AB83}" => 'w', "\u{AB87}" => 'm', "\u{AB8B}" => 'h',
            "\u{AB8E}" => 'o', "\u{AB90}" => 'g', "\u{AB92}" => 'h', "\u{AB93}" => 'l',
            "\u{AB95}" => 's', "\u{AB96}" => 'd', "\u{AB97}" => 'z', "\u{AB99}" => 'v',
            "\u{AB9A}" => 'j', "\u{AB9B}" => 'r', "\u{AB9C}" => 'b', "\u{AB9E}" => 'l',
            "\u{AB9F}" => 'l', "\u{ABA2}" => 'r', "\u{ABA4}" => 't', "\u{ABA5}" => 'a',
            "\u{ABA9}" => 'v', "\u{ABAA}" => 's', "\u{ABAC}" => 'l', "\u{ABAE}" => 'l',
            "\u{ABAF}" => 'c', "\u{ABB0}" => 'g', "\u{ABB6}" => 'k', "\u{ABBB}" => 'l',
            "\u{ABBC}" => 'e', "\u{ABBE}" => 'g', "\u{ABC3}" => 'w', "\u{ABC4}" => 'y',
            "\u{0561}" => 'a', "\u{0565}" => 'e', "\u{0566}" => 'z', "\u{0569}" => 't',
            "\u{056B}" => 'i', "\u{056C}" => 'l', "\u{056D}" => 'x', "\u{056E}" => 'c',
            "\u{056F}" => 'k', "\u{0570}" => 'h', "\u{0574}" => 'm', "\u{0576}" => 'n',
            "\u{0578}" => 'n', "\u{057A}" => 'p', "\u{057D}" => 's', "\u{057E}" => 'v',
            "\u{057F}" => 't', "\u{0580}" => 'r', "\u{0585}" => 'o', "\u{0586}" => 'f',
            "\u{10D0}" => 'a', "\u{10D1}" => 'b', "\u{10D2}" => 'g', "\u{10D3}" => 'd',
            "\u{10D4}" => 'e', "\u{10D5}" => 'v', "\u{10D6}" => 'z', "\u{10D7}" => 't',
            "\u{10D8}" => 'i', "\u{10D9}" => 'k', "\u{10DA}" => 'l', "\u{10DB}" => 'm',
            "\u{10DC}" => 'n', "\u{10DD}" => 'o', "\u{10DE}" => 'p', "\u{10E0}" => 'r',
            "\u{10E1}" => 's', "\u{10E2}" => 't', "\u{10E3}" => 'u', "\u{10E4}" => 'p',
            "\u{10E5}" => 'k', "\u{10E8}" => 'sh', "\u{10EA}" => 'c', "\u{10EC}" => 'ts',
            "\u{10EE}" => 'x', "\u{10EF}" => 'j', "\u{10F0}" => 'h', "\u{10A0}" => 'a',
            "\u{10A1}" => 'b', "\u{10A2}" => 'g', "\u{10A3}" => 'd', "\u{10A4}" => 'e',
            "\u{10A5}" => 'v', "\u{10A6}" => 'z', "\u{10A7}" => 't', "\u{10A8}" => 'i',
            "\u{10A9}" => 'k', "\u{10AA}" => 'l', "\u{10AB}" => 'm', "\u{10AC}" => 'n',
            "\u{10AD}" => 'o', "\u{10AE}" => 'p', "\u{10B0}" => 'r', "\u{10B1}" => 's',
            "\u{10B2}" => 't', "\u{10B3}" => 'u', "\u{10B4}" => 'p', "\u{10B5}" => 'k',
            "\u{10B8}" => 'sh', "\u{10BA}" => 'c', "\u{10BC}" => 'ts', "\u{10BE}" => 'x',
            "\u{10BF}" => 'j', "\u{10C0}" => 'h', "\u{1C90}" => 'a', "\u{1C91}" => 'b',
            "\u{1C92}" => 'g', "\u{1C93}" => 'd', "\u{1C94}" => 'e', "\u{1C95}" => 'v',
            "\u{1C96}" => 'z', "\u{1C97}" => 't', "\u{1C98}" => 'i', "\u{1C99}" => 'k',
            "\u{1C9A}" => 'l', "\u{1C9B}" => 'm', "\u{1C9C}" => 'n', "\u{1C9D}" => 'o',
            "\u{1C9E}" => 'p', "\u{1CA0}" => 'r', "\u{1CA1}" => 's', "\u{1CA2}" => 't',
            "\u{1CA3}" => 'u', "\u{1CA4}" => 'p', "\u{1CA5}" => 'k', "\u{1CA8}" => 'sh',
            "\u{1CAA}" => 'c', "\u{1CAC}" => 'ts', "\u{1CAE}" => 'x', "\u{1CAF}" => 'j',
            "\u{1CB0}" => 'h', "\u{2C81}" => 'a', "\u{2C83}" => 'b', "\u{2C89}" => 'e',
            "\u{2C8F}" => 'h', "\u{2C93}" => 'i', "\u{2C95}" => 'k', "\u{2C99}" => 'm',
            "\u{2C9B}" => 'n', "\u{2C9F}" => 'o', "\u{2CA3}" => 'p', "\u{2CA5}" => 'c',
            "\u{2CA7}" => 't', "\u{2CA9}" => 'u', "\u{2CAD}" => 'x', "\u{2CB1}" => 'w',
            "\u{0251}" => 'a',
            "\u{0531}" => 'a', "\u{0535}" => 'e', "\u{0536}" => 'z', "\u{0539}" => 't',
            "\u{053B}" => 'i', "\u{053C}" => 'l', "\u{053D}" => 'x', "\u{053E}" => 'c',
            "\u{053F}" => 'k', "\u{0540}" => 'h', "\u{0544}" => 'm', "\u{0546}" => 'n',
            "\u{0548}" => 'n', "\u{054A}" => 'p', "\u{054D}" => 's', "\u{054E}" => 'v',
            "\u{054F}" => 't', "\u{0550}" => 'r', "\u{0555}" => 'o', "\u{0556}" => 'f',
            "\u{2C80}" => 'a', "\u{2C82}" => 'b', "\u{2C88}" => 'e', "\u{2C8E}" => 'h',
            "\u{2C92}" => 'i', "\u{2C94}" => 'k', "\u{2C98}" => 'm', "\u{2C9A}" => 'n',
            "\u{2C9E}" => 'o', "\u{2CA2}" => 'p', "\u{2CA4}" => 'c', "\u{2CA6}" => 't',
            "\u{2CA8}" => 'u', "\u{2CAC}" => 'x', "\u{2CB0}" => 'w',
            // D160 (#122): omoglifi IPA e latini con tratto: chiave
            // (`email_v`+epsilon+`rified`) e valore (`fals`+epsilon,
            // `n`+omega) in quella forma non chiudevano.
            // I maiuscoletti U+026A, U+028F, U+0274, U+0280, U+0299, U+029C, U+029F stanno gia' nella mappa sopra.
            "\u{025B}" => 'e', "\u{0254}" => 'o', "\u{0259}" => 'e', "\u{0258}" => 'e', "\u{0275}" => 'o',
            "\u{028A}" => 'u', "\u{028C}" => 'v', "\u{0263}" => 'y',
            "\u{029D}" => 'j', "\u{0269}" => 'i', "\u{026B}" => 'l', "\u{0271}" => 'm', "\u{0273}" => 'n',
            "\u{0279}" => 'r', "\u{0282}" => 's', "\u{0283}" => 's', "\u{0288}" => 't', "\u{0289}" => 'u',
            "\u{028D}" => 'w', "\u{0292}" => 'z', "\u{0250}" => 'a', "\u{0252}" => 'a', "\u{0253}" => 'b',
            "\u{0255}" => 'c', "\u{0256}" => 'd', "\u{0257}" => 'd', "\u{025A}" => 'e', "\u{025C}" => 'e',
            "\u{025D}" => 'e', "\u{025E}" => 'e', "\u{025F}" => 'j', "\u{0260}" => 'g', "\u{0261}" => 'g',
            "\u{0264}" => 'o', "\u{0265}" => 'h', "\u{0266}" => 'h', "\u{0267}" => 'h', "\u{0268}" => 'i',
            "\u{026C}" => 'l', "\u{026D}" => 'l', "\u{026E}" => 'l', "\u{026F}" => 'u', "\u{0270}" => 'm',
            "\u{0272}" => 'n', "\u{0277}" => 'o', "\u{0278}" => 'p', "\u{027A}" => 'r',
            "\u{027B}" => 'r', "\u{027C}" => 'r', "\u{027D}" => 'r', "\u{027E}" => 'r', "\u{027F}" => 'r',
            "\u{0281}" => 'r', "\u{0284}" => 'j', "\u{0285}" => 'l', "\u{0286}" => 's',
            "\u{0287}" => 't', "\u{028B}" => 'v', "\u{028E}" => 'y', "\u{0290}" => 'z', "\u{0291}" => 'z',
            "\u{0293}" => 'z', "\u{0297}" => 'c', "\u{0298}" => 'o', "\u{029A}" => 'e',
            "\u{029B}" => 'g', "\u{029E}" => 'k', "\u{02A0}" => 'q',
            "\u{00F8}" => 'o', "\u{00D8}" => 'o', "\u{0142}" => 'l', "\u{0141}" => 'l', "\u{0111}" => 'd',
            "\u{0110}" => 'd', "\u{0127}" => 'h', "\u{0126}" => 'h', "\u{0167}" => 't', "\u{0166}" => 't',
            "\u{014B}" => 'n', "\u{014A}" => 'n', "\u{0192}" => 'f', "\u{00E6}" => 'ae', "\u{00C6}" => 'ae',
            "\u{0153}" => 'oe', "\u{0152}" => 'oe', "\u{00DF}" => 'ss', "\u{00F0}" => 'd', "\u{00D0}" => 'd',
            "\u{00FE}" => 'p', "\u{00DE}" => 'p', "\u{024D}" => 'r', "\u{0180}" => 'b', "\u{0188}" => 'c',
            "\u{018C}" => 'd', "\u{0197}" => 'i', "\u{019A}" => 'l', "\u{019E}" => 'n', "\u{019F}" => 'o',
            "\u{01A5}" => 'p', "\u{01A6}" => 'r', "\u{01A8}" => 's', "\u{01AB}" => 't', "\u{01AD}" => 't',
            "\u{01AE}" => 't', "\u{01B2}" => 'v', "\u{01B4}" => 'y', "\u{01B6}" => 'z', "\u{01B7}" => 'z',
            "\u{01B9}" => 'z', "\u{01BA}" => 'z', "\u{01BD}" => 's', "\u{01BE}" => 's', "\u{01BF}" => 'w',
            "\u{0240}" => 'z', "\u{0183}" => 'b', "\u{0184}" => 'u', "\u{0185}" => 'v', "\u{0186}" => 'e',
            "\u{0187}" => 'e', "\u{0189}" => 'j', "\u{018A}" => 'q', "\u{018B}" => 'q', "\u{024E}" => 'y',
            "\u{024F}" => 'y', "\u{00A2}" => 'c', "\u{20AC}" => 'e',
        ]);

        // NFKC compone l'accento sulla lettera: si decompone prima
        // di togliere i segni combinanti, o `e` accentata resta tale.
        if (class_exists(\Normalizer::class)) {
            $decomposed = \Normalizer::normalize($value, \Normalizer::FORM_D);
            $value = is_string($decomposed) ? $decomposed : $value;
        }

        return preg_replace('/\p{Mn}+/u', '', $value) ?? $value;
    }

    /**
     * Varianti leet di una chiave claim compatta (D112 #122): cifre
     * inequivocabili ripiegate a lettera, l'1 sia i sia l.
     *
     * @return list<string>
     */
    private static function leetCompactVariants(string $compact): array
    {
        $folded = strtr($compact, ['0' => 'o', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't', '8' => 'b']);
        if (! str_contains($folded, '1')) {
            return [$folded];
        }

        return [str_replace('1', 'i', $folded), str_replace('1', 'l', $folded)];
    }

    /** Un claim di verifica dichiara falso, in qualunque serializzazione. */
    private static function claimDeclaresUnverified(mixed $verified): bool
    {
        // D89 (#122): null esplicito non e' claim assente: il provider
        // ha dichiarato di non avere una verifica, e l'aggancio per
        // email resta chiuso finche' non la dichiara vera.
        if ($verified === null) {
            return true;
        }
        if ($verified instanceof \Traversable) {
            // D112 (#122): contenitore vuoto esplicito non e' claim
            // assente, come il null di D89: nessuna verifica dichiarata.
            $seen = false;
            foreach ($verified as $item) {
                $seen = true;
                if (self::claimDeclaresUnverified($item)) {
                    return true;
                }
            }

            return ! $seen;
        }
        if (is_array($verified) || is_object($verified)) {
            if ($verified instanceof \Stringable) {
                $verified = (string) $verified;
            } else {
                $items = is_object($verified) ? get_object_vars($verified) : $verified;
                if ($items === []) {
                    return true;
                }
                foreach ($items as $item) {
                    if (self::claimDeclaresUnverified($item)) {
                        return true;
                    }
                }

                return false;
            }
        }

        if ($verified === false || $verified === 0 || $verified === 0.0) {
            return true;
        }
        if (! is_string($verified)) {
            return false;
        }
        // D75 (#122): falso italiano, punteggiato (`false.`) o zero
        // con segno/esponente (`-0`, `0e0`) dichiara lo stesso falso.
        // D89 (#122): anche quotato o in parentesi (`"false"`,
        // `(false)`, `(0)`), zero con piu' o esponente non nullo
        // (`+0`, `0e5`) e separatori ripetuti (`non__verificata`).
        // D112 (#122): virgolette tipografiche e virgola finale
        // (`"false"` con virgolette curve, `false,`) e valore vuoto
        // o di soli spazi esplicito dichiarano la stessa non-verifica.
        // Trim Unicode, non a byte: trim() con virgolette curve in
        // charlist mangiava i byte condivisi di altri simboli (la
        // croce U+2717 diventava un byte solo e non si riconosceva).
        $lower = preg_replace(
            '/\A[\s.!;:,.\x22\x27()\[\]{}<>\x{00AB}\x{00BB}\x{201C}\x{201D}\x{2018}\x{2019}?*_`~|\/\\\\+=#$\x{2013}\x{2014}\x{2026}-]+|[\s.!;:,.\x22\x27()\[\]{}<>\x{00AB}\x{00BB}\x{201C}\x{201D}\x{2018}\x{2019}?*_`~|\/\\\\+=#$\x{2013}\x{2014}\x{2026}-]+\z/u',
            '',
            mb_strtolower(self::foldClaimText(SsoProvider::canonicalConfigText($verified))),
        ) ?? '';
        if ($lower === '') {
            return true;
        }
        if (preg_match('/\A[+-]?(?:0+(?:[.,]0*)?|[.,]0+)(?:e[+-]?\d+)?\s*%?\z/', $lower) === 1
            // D128 (#122): zero esadecimale/binario/ottale (`0x0`).
            || preg_match('/\A[+-]?0[xb o]0+\z/', str_replace(' ', '', $lower)) === 1) {
            return true;
        }
        if (in_array($lower, ["\u{2717}", "\u{2718}", "\u{274C}", "\u{26D4}", "\u{2715}", "\u{00D7}", "\u{2716}", "\u{1F6AB}", "\u{1F44E}", 'x'], true)) {
            return true;
        }
        // Forma leet del falso (`fals3`, `fa1se`, `n0` gia' zero/no).
        $lower = strtr($lower, ['0' => 'o', '1' => 'l', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't', '8' => 'b', '@' => 'a']);
        $normalized = preg_replace('/[-_\/\s]+/', '_', $lower) ?? $lower;
        if (in_array($normalized, [
            'false', 'falso', 'falsa', 'no', 'off', 'disabled', 'unverified',
            'not_verified', 'un_verified', 'non_verificata', 'non_verificato',
            'zero', 'null', 'none', 'nil', 'undefined', 'unknown', 'pending',
            'f', 'n',
            // D128 (#122): stessa non-verifica con altre parole o
            // segnaposto esplicito (`n/a`, `-` gia' vuoto sopra).
            'unconfirmed', 'not_confirmed', 'not_yet_verified',
            'pending_verification', 'awaiting_verification', 'invalid',
            'not_valid', 'rejected', 'denied', 'failed', 'missing',
            'absent', 'unavailable', 'not_available', 'never', 'na', 'n_a',
            // D144 (#122): stessa non-verifica in attesa di verifica.
            'da_verificare', 'to_be_verified', 'verification_pending',
            'confirmation_pending', 'awaiting_confirmation',
            'unvalidated', 'not_validated', 'in_attesa', 'nope',
            'negative', 'da_confermare', 'to_be_confirmed',
            // D160 (#122): stessa non-verifica in attesa/richiesta/
            // scaduta/incompleta, in italiano e inglese.
            'awaiting', 'waiting', 'waiting_verification',
            'verification_waiting', 'verification_required',
            'confirmation_required', 'in_verifica',
            'verifica_in_corso', 'verification_in_progress',
            'in_progress', 'expired', 'revoked', 'suspended',
            'blocked', 'locked', 'inactive', 'deactivated',
            'unactivated', 'not_activated', 'activation_pending',
            'incomplete', 'partial', 'partially_verified', 'nah',
        ], true)) {
            return true;
        }
        // D112 (#122): non verificata incollata senza separatore
        // (`notverified`, `nonverificata`) e' la stessa dichiarazione.
        $glued = preg_replace('/[^a-z0-9]+/', '', $normalized) ?? '';

        return in_array($glued, [
            'notverified', 'nonverificata', 'nonverificato',
            'unverifiedemail', 'emailunverified', 'isfalse', 'nottrue',
            'notyetverified', 'pendingverification',
            'awaitingverification', 'emailnotverified', 'notconfirmed',
            'daverificare', 'tobeverified', 'verificationpending',
            // D160 (#122): stessa attesa incollata senza separatore.
            'confirmationpending', 'awaitingconfirmation',
            'pendingconfirmation', 'verificationrequired',
            'confirmationrequired', 'inattesa', 'daconfermare',
            'tobeconfirmed', 'notvalidated',
        ], true);
    }
}
