<?php

declare(strict_types=1);

/*
 * MIT License
 *
 * Copyright (c) 2024 laraxot
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in all
 * copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 * SOFTWARE.
 */

namespace Modules\Xot\Actions\Log;

use Spatie\QueueableAction\QueueableAction;
use Throwable;

use function Safe\preg_replace;

/**
 * Maschera i dati personali e i segreti nel testo di un log prima che esca
 * dal server: email (anche URL-encoded), telefoni, codice fiscale, IBAN,
 * carte, IP (v4 e v6), JWT, chiavi private PEM, credenziali in URL e valori
 * di password/token/secret/api-key anche con chiavi composte
 * (`access_token`, `client_secret`, `x-api-key`, camelCase).
 *
 * Sta in Xot perche' le superfici che mostrano log sono due: la pagina
 * canonica Activity\Filament\Pages\LogViewer e la risorsa condivisa
 * Xot\LogResource (ADR Xot 0073). Se il mascheramento vivesse solo in
 * Activity, la seconda pagina resterebbe la scorciatoia col grezzo
 * (module_quaeris_fila5#49, terzo giro). Activity\Actions\Log\MaskLogPiiAction
 * estende questa classe e aggiunge il mascheramento delle voci parse-ate.
 *
 * Fail-closed e configurabile: `activity.log_viewer.mask_pii` (env
 * `ACTIVITY_LOG_MASK_PII`), con ripiego su `xot.log_viewer.mask_pii` per gli
 * host senza Activity. Solo un valore esplicitamente falso (`false`, `0`,
 * `'false'`, `'no'`, `'off'`) disattiva: un refuso in `.env` o un tipo
 * inatteso in config non scopre i log. Se una regex fallisce, l'intero testo
 * diventa il segnaposto: mai il grezzo.
 *
 * Limite dichiarato: e' un filtro su pattern, non una garanzia di
 * anonimizzazione. Nomi propri, indirizzi postali e formati esotici possono
 * restare; per questo l'accesso resta limitato. Il rovescio fail-closed:
 * id numerici simili a telefoni/carte vengono mascherati.
 */
class MaskLogPiiAction
{
    use QueueableAction;

    public const string PLACEHOLDER = '[masked]';

    /**
     * Chiavi il cui valore e' un segreto, anche composte con prefisso o
     * suffisso separati da `_`/`-` (`access_token`, `token_expiry`,
     * `x-api-key`) o in camelCase (`accessToken`, `clientSecret`).
     * Senza il prefisso/suffisso, `\btoken\b` non matcha `access_token`:
     * `_` e' un carattere di parola, quindi non c'e' confine.
     */
    private const string SECRET_KEY = '(?:[\w]+[_-])*(?:password|passwd|passphrase|pass|pwd|secret|token|auth|api[_-]?key|private[_-]?key|session[_-]?id|session|authorization|credentials?|otp|totp|cvv|cvc|pin|signature|sig)s?(?:[_-][\w]+)*'
        // D106 #49: plurali (passwords/tokens/api_keys), composte a
        // spazio o punto (private key, session id, pass.word) sono
        // la stessa chiave segreta: prima il valore restava in chiaro.
        .'|(?:private|session)[ ._-](?:key|id)|pass\.(?:word|phrase)'
        // Chiavi *_key con prefisso noto (undicesimo giro #49): APP_KEY e
        // encryption_key/signing_key/master_key passavano in chiaro,
        // c'erano solo le forme camelCase. Prefissi elencati, non un
        // generico *_key: sort_key e cache_key restano leggibili.
        // Suffissi noti (quattordicesimo giro #49): access_key_id,
        // master_key_value, security_key_id passavano in chiaro, il
        // confine dopo key cadeva su _. Suffissi elencati, non un
        // generico _*: sort_key_id e api.key_count restano leggibili.
        .'|(?:app|access|encryption|signing|master|consumer|shared|client|server|cookie|jwt|ssh|gpg|license|activation|product|service|account|storage|security|hash|cipher)[_-]key(?:[_-](?:id|value|secret|token|hash))?'
        // Chiavi puntate delle proprieta' applicative (tredicesimo giro
        // #49): `api.key=`, `secret.key=`, `private.key=` passavano in
        // chiaro, `key` da solo non e' una chiave segreta e il prefisso
        // prima del punto non si leggeva.
        .'|(?:app|api|access|encryption|signing|master|consumer|shared|client|server|cookie|jwt|ssh|gpg|license|activation|product|service|account|storage|private|secret|security|hash|cipher)\\.key(?:[_-](?:id|value|secret|token|hash))?'
        .'|accessToken|refreshToken|idToken|authToken|clientSecret|apiKey|apiSecret|privateKey|sessionId|passwordConfirmation'
        .'|secretKey|masterPassword|dbPassword|userPassword|encryptionKey|signingKey|accessKey'
        .'|appKey|masterKey|consumerKey|sharedKey|clientKey|serverKey|authKey|sessionKey|licenseKey|serviceKey|accountKey|storageKey|cookieKey|jwtKey'
        // Codici monouso con nome composto (dodicesimo giro #49):
        // verification_code/recovery_code/reset_code passavano in
        // chiaro, c'erano solo otp/totp e auth_code via `auth`.
        .'|(?:verification|recovery|backup|reset|confirmation|security|login)[_-]code'
        // D122 #49: composte senza separatore (passcode, passkey,
        // secretanswer, recoverykey) restavano in chiaro: `pass`
        // chiedeva un confine o un separatore dopo di se'. Il
        // conteggio passcode_count resta leggibile: dopo passcode
        // c'e' `_`, carattere di parola, nessun confine.
        .'|pass(?:code|key)s?|secretanswer|securityanswer|recoverykey'
        // D138 #49: codici monouso camelCase (verificationCode,
        // resetCode), prefisso camelCase generico davanti alla parola
        // segreta (confirmPassword, csrfToken) e suffisso camelCase
        // dopo (passwordHash, apiKeyId) restavano in chiaro: le forme
        // elencate chiedevano un separatore o il nome esatto. I
        // conteggi restano leggibili: tokenCount e passwordLength non
        // finiscono con la parola segreta ne' col suffisso elencato.
        .'|(?:verification|recovery|backup|reset|confirmation|security|login)code'
        .'|(?:[a-z][a-z0-9]*)(?:token|secret|password|passphrase|apikey|privatekey|sessionid)(?:hash|value|id)?'
        .'|(?:password|passwd|passphrase|secret|token|apikey|privatekey|accesskey|secretkey|masterkey|sessionid)(?:hash|value|id)'
        .'|client[_-]?assertion'
        // D154 #49: composte a spazio dove nessuna parola da sola
        // e' la chiave segreta o la seconda si mette in mezzo
        // (api key, secret key, pass word, verification code,
        // client assertion): private key/session id erano gia'
        // coperti, queste restavano in chiaro. Frase seme,
        // mnemonic e code_verifier/device_code sono credenziali
        // con nome proprio, come client_assertion in D138.
        .'|(?:app|api|access|encryption|signing|master|consumer|shared|client|server|cookie|jwt|ssh|gpg|license|activation|product|service|account|storage|secret|security|hash|cipher)(?:[ \t.]|\xC2\xA0|\xE2\x80\xAF)+key'
        // D170 #49: il separatore dentro la composta in forma
        // equivalente (tab, NBSP, spazi doppi, punto: api<TAB>key,
        // verification.code, seed.phrase) e' lo stesso separatore
        // dello spazio di D154. Nomi composti residui dove nessuna
        // parola da sola chiude: frase segreta, codice monouso
        // (one-time/two-factor code) e link credenziale (magic/
        // reset link). Chiave pubblica e conteggi restano leggibili.
        .'|pass(?:[ \t.]|\xC2\xA0|\xE2\x80\xAF)+(?:word|phrase)|secret(?:[ \t.]|\xC2\xA0|\xE2\x80\xAF)+phrase'
        .'|(?:verification|recovery|backup|reset|confirmation|security|login)(?:[ \t.]|\xC2\xA0|\xE2\x80\xAF)+code'
        .'|(?:one[ \t._-]?time|two[ \t._-]?factor|2fa|mfa)(?:[ \t.]|\xC2\xA0|\xE2\x80\xAF)+code'
        .'|(?:magic|reset|login|verification|activation|invite|invitation)(?:[ \t.]|\xC2\xA0|\xE2\x80\xAF)+link'
        .'|client(?:[ \t.]|\xC2\xA0|\xE2\x80\xAF)+assertion'
        .'|(?:seed|recovery)(?:[_ .\-]|\xC2\xA0)?phrase|mnemonic(?:(?:[_ .\-]|\xC2\xA0)?phrase)?|code(?:[_ .\-]|\xC2\xA0)?verifier|device[_-]?code'
        .'|laravel_session|PHPSESSID|JSESSIONID';

    /**
     * Ordine conta: prima i blocchi e i segreti con chiave (il valore puo'
     * contenere un'email o un telefono), poi i pattern PII dal piu' specifico.
     *
     * @var list<array{string, string}>
     */
    private const array PATTERNS = [
        // Blocco chiave privata PEM (testo intero: pagina e coda Xot).
        // Senza END (log troncato, dodicesimo giro #49) il corpo resta
        // mascherato fino a fine testo: prima restava in chiaro.
        // Tredicesimo giro (#49): anche PEM minuscola o con spazi doppi
        // (`-----begin private key-----`): il pattern era case-sensitive
        // e il corpo restava in chiaro.
        ['/-----BEGIN\\s+(?:[A-Z]+\\s+)*PRIVATE\\s+KEY(?:\\s+BLOCK)?\\s*-----(?:.*?-----END\\s+(?:[A-Z]+\\s+)*PRIVATE\\s+KEY(?:\\s+BLOCK)?\\s*-----|.*\\z)/is', '[masked-private-key]'],
        // Riga di apertura PEM da sola (download riga per riga: il resto del
        // blocco lo maschera lo stato in DownloadLogFileAction).
        ['/-----BEGIN\\s+(?:[A-Z]+\\s+)*PRIVATE\\s+KEY(?:\\s+BLOCK)?\\s*-----/i', '[masked-private-key]'],
        // Elemento XML con CDATA: <password><![CDATA[valore]]></password>
        // (payload SOAP: il valore comincia per `<`, il pattern sotto non lo vede).
        ['#(?<key><(?:[\\w-]+:)?(?:'.self::SECRET_KEY.')(?:\\s[^>]*)?><!\\[CDATA\\[).*?(?<tail>\\]\\]>)#is', '$1'.self::PLACEHOLDER.'$2'],
        // Cookie in JSON: {"cookie": "session=..."} e nella forma escapata
        // del contesto serializzato: la chiave tra virgolette sfuggiva al
        // pattern header qui sotto e `session=` non era una chiave segreta.
        ['/(?<key>["\'](?:set-cookie|cookie)["\']\\s*[:=]\\s*)(?<quote>["\'])(?:\\\\.|(?!\\k<quote>).)*\\k<quote>/i', '$1$2'.self::PLACEHOLDER.'$2'],
        ['/(?<key>\\\\"(?:set-cookie|cookie)\\\\"\\s*:\\s*\\\\")(?:\\\\\\\\.|(?!\\\\").)*?(?<tail>\\\\")/i', '$1'.self::PLACEHOLDER.'$2'],
        // Elemento XML: <password>valore</password> (payload SOAP/log XML:
        // nessun [:=], il pattern generico sulle chiavi non lo vede).
        ['#(?<key><(?:[\\w-]+:)?(?:'.self::SECRET_KEY.')(?:\\s[^>]*)?>)[^<]+(?=</)#i', '$1'.self::PLACEHOLDER],
        // JSON escapato dentro una riga di log: {\"password\": \"valore\"}
        // (contesto serializzato): le virgolette hanno il backslash davanti
        // e il pattern generico sulle chiavi non matcha.
        ['/(?<key>\\\\"(?:'.self::SECRET_KEY.')\\\\"\\s*:\\s*\\\\")(?:\\\\\\\\.|(?!\\\\").)*?(?<tail>\\\\")/i', '$1'.self::PLACEHOLDER.'$2'],
        // Authorization: Basic <base64> / Bearer <token>: il valore dopo lo
        // schema non deve restare (mascherare solo "Basic" scopre la credenziale).
        ['/(?<key>\bauthorization\b["\']?\s*[:=]\s*["\']?(?:Basic|Bearer)\s+)(?<value>\[masked[^\s"\',}]*(?:\s+[^\s"\',}\]]+)?|[^\s"\',}\]]+)/i', '$1'.self::PLACEHOLDER],
        // Authorization: <schema> <valore> con schema diverso da Basic/Bearer
        // (Token, ApiKey, ...): il pattern generico sulle chiavi segrete
        // mascherebbe solo lo schema e lascerebbe il valore (#49, quarto giro).
        ['/(?<key>\bauthorization\b["\']?\s*[:=]\s*["\']?[A-Za-z][A-Za-z0-9_-]*\s+)(?<value>\[masked[^\s"\',}]*(?:\s+[^\s"\',}\]]+)?|[^\s"\',}\]]+)/i', '$1'.self::PLACEHOLDER],
        // Authorization: Digest ..., username="...", response="<hash>":
        // solo sulle righe Digest, cosi' un response="ok" generico resta.
        ['/(?=.*\bDigest\b)(?<key>\b(?:username|response)\s*=\s*")[^"]+(?<tail>")/im', '$1'.self::PLACEHOLDER.'$2'],
        // Cookie / Set-Cookie: tutto il resto della riga e' sessione.
        ['/(?<key>\b(?:set-cookie|cookie)\b\s*[:=]\s*)[^\r\n]+/i', '$1'.self::PLACEHOLDER],
        // Chiave JSON con escape unicode ({\"pass\\u0077ord\": \"...\"}, contesto
        // serializzato): la chiave non si riconosce, ma una chiave con
        // escape \\uXXXX in un log e' rara e il suo valore si maschera
        // fail-closed (undicesimo giro #49).
        ['/(?<key>["\'](?:[\w-]|\\\\u[0-9a-fA-F]{4})*\\\\u[0-9a-fA-F]{4}(?:[\w-]|\\\\u[0-9a-fA-F]{4})*["\']\s*[:=]\s*)(?<quote>["\'])(?:\\\\.|(?!\k<quote>).)*\k<quote>/i', '$1$2'.self::PLACEHOLDER.'$2'],
        // Block scalar YAML (password: | seguito da righe indentate, dump
        // di config nel log): il valore sta sulle righe dopo, il pattern
        // generico mascherebbe solo la barra. Le righe di contenuto
        // devono essere indentate oltre la chiave, cosi' la chiave
        // successiva allo stesso livello resta leggibile; le righe vuote
        // interne al blocco non lo interrompono.
        ['/(?<indent>^[ \t]*)(?<key>["\']?\b(?:'.self::SECRET_KEY.')\b["\']?[ \t]*:[ \t]*[|>](?:[+-]?\d?|\d[+-]?)?[ \t]*\r?\n)(?:\k<indent>[ \t]+[^\r\n]*(?:\r?\n|$)|[ \t]*\r?\n)+/im', '$1$2'.self::PLACEHOLDER."\n"],
        // Quindicesimo giro (#49): NBSP attorno a `=`/`:` (copia da
        // Word/foglio) spezzava il separatore e il valore restava in
        // chiaro; sequenze byte esplicite, niente modificatore u.
        // Segreto con valore tra virgolette, anche con spazi:
        // "password": "correct horse battery" maschera tutto il valore.
        // Separatore `=>` dei dump PHP (var_export/print_r/var_dump,
        // dodicesimo giro #49): `'password' => '...'`,
        // `[api_key] => ...`, `["client_secret"]=> string(14) "..."`
        // passavano in chiaro.
        ['/(?<key>["\']?\b(?:'.self::SECRET_KEY.')\b["\']?\]?(?:\s*=>\s*(?:string\(\d+\)\s*)?|(?:\s|\xC2\xA0|\xE2\x80\xAF)*[:=](?:\s|\xC2\xA0|\xE2\x80\xAF)*|&#0*61;|&#0*58;|&#x0*3[ad];|%3[ad]|：|＝|\s*(?:,|;|\||->)\s*|\t+))(?<quote>["\'`])(?:\\\\.|(?!\k<quote>).)*\k<quote>/i', '$1$2'.self::PLACEHOLDER.'$2'],
        // D106 #49: valore tra virgolette curve o caporali: il pattern
        // sopra mascherebbe solo la prima parola e la coda restava.
        ['/(?<key>["\']?\b(?:'.self::SECRET_KEY.')\b["\']?\]?(?:\s*[:=]\s*))(?:\x{201C}|\x{00AB})[^\x{201D}\x{00BB}]*(?:\x{201D}|\x{00BB})/iu', '$1'.self::PLACEHOLDER],
        // D122 #49: virgolette singole curve, basse e angolari
        // singole, e valore tra parentesi con spazi (D138: anche
        // tra angolari): il pattern
        // nudo mascherava la prima parola e la coda restava.
        ['/(?<key>["\']?\b(?:'.self::SECRET_KEY.')\b["\']?\]?(?:\s*[:=]\s*))(?:\x{2018}[^\x{2019}]*\x{2019}|\x{201A}[^\x{2018}]*\x{2018}|\x{201E}[^\x{201C}]*\x{201C}|\x{2039}[^\x{203A}]*\x{203A}|\([^)]*\)|\[[^\]]*\]|\{[^}]*\}|<[^>]*>)/iu', '$1'.self::PLACEHOLDER],
        // Segreto con valore nudo. D67 #49: niente lookahead sul
        // segnaposto: `[masked]segreto` lo usava da scudo e il
        // suffisso restava in chiaro; il segnaposto si ri-maschera
        // uguale, suffisso compreso.
        ['/(?<key>["\']?\b(?:'.self::SECRET_KEY.')\b["\']?\]?(?:\s*=>\s*|(?:\s|\xC2\xA0|\xE2\x80\xAF)*[:=](?:\s|\xC2\xA0|\xE2\x80\xAF)*|&#0*61;|&#0*58;|&#x0*3[ad];|%3[ad]|：|＝|\s*(?:,|;|\||->)\s*|\t+)["\']?)(?<value>\[masked[^\s"\',}&#]*|[^\s"\',}\];]+)/i', '$1'.self::PLACEHOLDER],
        // Query string con nomi generici (dodicesimo giro #49): `?code=`
        // e' il codice di autorizzazione OAuth nella callback, `?key=`
        // l'API key generica. Solo in query string: un `code=200` di
        // stato fuori da URL resta leggibile.
        ['/(?<key>[?&](?:code|key)=)(?<value>\[masked[^\s"\',}&#]*|[^\s\"\',}\]&#]+)/i', '$1'.self::PLACEHOLDER],
        // Bearer <token> fuori dall'header Authorization
        // D81 #49: anche qui il segnaposto non fa da scudo al suffisso
        // («Bearer [masked]segreto» restava in chiaro: la classe del
        // token non vede la parentesi quadra).
        ['/\bBearer(?:\s*[:=]\s*|\s+)(?:\[masked[^\s"\',}]*(?:\s+[A-Za-z0-9._~\-+\/=]+)?|[A-Za-z0-9._~\-+\/=]+)/i', 'Bearer '.self::PLACEHOLDER],
        // Basic <base64> fuori dall'header Authorization
        ['/\bBasic\s+(?:\[masked[^\s"\',}]*(?:\s+[A-Za-z0-9+\/=]+)?|[A-Za-z0-9+\/]{8,}={0,2}\b)/i', 'Basic '.self::PLACEHOLDER],
        // JWT nudo (header.payload.firma, header sempre eyJ...)
        ['/\beyJ[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+\b/', '[masked-jwt]'],
        // Chiavi note per prefisso: AWS, GitHub, Slack, Stripe, Google
        ['/\b(?:AKIA|ASIA)[0-9A-Z]{16}\b/', '[masked-key]'],
        ['/\b(?:ghp|gho|ghu|ghs|ghr)_[A-Za-z0-9]{20,}\b/', '[masked-key]'],
        ['/\bgithub_pat_[A-Za-z0-9_]{20,}\b/', '[masked-key]'],
        ['/\bxox[baprs]-[A-Za-z0-9-]{10,}\b/', '[masked-key]'],
        ['/\b[rs]k_(?:live|test)_[A-Za-z0-9]{16,}\b/', '[masked-key]'],
        ['/\bAIza[A-Za-z0-9_-]{30,}\b/', '[masked-key]'],
        ['/\bsk-(?:ant-)?[A-Za-z0-9_-]{16,}\b/', '[masked-key]'],
        ['/\bglpat-[A-Za-z0-9_-]{16,}\b/', '[masked-key]'],
        ['/\bhf_[A-Za-z0-9]{20,}\b/', '[masked-key]'],
        ['/\bnpm_[A-Za-z0-9]{20,}\b/', '[masked-key]'],
        // Token nudi senza nome di chiave accanto (tredicesimo giro
        // #49): bot Telegram (`<id>:AA...`), chiave privata age e
        // token Vault (`hvs.`/`hvb.`) restavano in chiaro.
        ['/\b\d{8,10}:AA[A-Za-z0-9_-]{30,}\b/', '[masked-key]'],
        ['/\bAGE-SECRET-KEY-1[0-9A-Z]{40,}\b/i', '[masked-key]'],
        ['/\bhv[sb]\.[A-Za-z0-9_-]{20,}/', '[masked-key]'],
        // Webhook Stripe e Groq (quattordicesimo giro #49): whsec_ e
        // gsk_ nudi restavano in chiaro.
        ['/\bwhsec_[A-Za-z0-9]{16,}\b/', '[masked-key]'],
        ['/\bgsk_[A-Za-z0-9]{20,}\b/', '[masked-key]'],
        // Resend, Linear, Replicate, xAI, Supabase (quindicesimo giro
        // #49): prefisso nudo senza nome di chiave accanto, come
        // whsec_/gsk_ del quattordicesimo giro. Soglie di lunghezza
        // cosi' re_corta e lin_api_corta restano leggibili.
        ['/\bre_[A-Za-z0-9_]{20,}\b/', '[masked-key]'],
        ['/\blin_api_[A-Za-z0-9]{20,}\b/', '[masked-key]'],
        ['/\br8_[A-Za-z0-9]{20,}\b/', '[masked-key]'],
        ['/\bxai-[A-Za-z0-9]{20,}\b/', '[masked-key]'],
        ['/\bsbp_[A-Za-z0-9]{20,}\b/', '[masked-key]'],
        // OAuth Google, SendGrid, Mailgun, Shopify, DigitalOcean, PyPI,
        // Slack config, Square (undicesimo giro #49): il prefisso e' la
        // credenziale, non serve il nome della chiave accanto.
        ['/\bya29\.[A-Za-z0-9_-]{10,}/', '[masked-key]'],
        ['/\bSG\.[A-Za-z0-9_-]{16,}\.[A-Za-z0-9_-]{16,}/', '[masked-key]'],
        ['/\bkey-[0-9a-f]{32}\b/', '[masked-key]'],
        ['/\bshp(?:at|ca|pa|ss)_[A-Za-z0-9]{16,}/', '[masked-key]'],
        ['/\bdop_v1_[0-9a-f]{32,}/', '[masked-key]'],
        ['/\bpypi-[A-Za-z0-9_-]{16,}/', '[masked-key]'],
        ['/\bxoxe(?:\.xox[bp])?-[A-Za-z0-9-]{10,}/', '[masked-key]'],
        ['/\bsq0(?:atp|csp)-[A-Za-z0-9_-]{16,}/', '[masked-key]'],
        // URL webhook Slack/Discord: il percorso dopo /services/ o
        // /webhooks/<id>/ e' la credenziale, non c'e' user:pass@ da vedere.
        ['#(?<key>https://hooks\\.slack\\.com/services/)[^\\s"\']+#i', '$1'.self::PLACEHOLDER],
        ['#(?<key>https://discord(?:app)?\\.com/api/webhooks/\\d+/)[^\\s"\'/]+#i', '$1'.self::PLACEHOLDER],
        // Credenziali in URL: https://utente:password@host
        ['#(?<key>://[^/\s:@]+:)[^/\s@]+@#', '$1'.self::PLACEHOLDER.'@'],
        ['#(?<key>://:)[^/\s@]+@#', '$1'.self::PLACEHOLDER.'@'],
        // Email, anche URL-encoded (mario%40example.com)
        // Quindicesimo giro (#49): @ fullwidth da copia-incolla.
        ['/\b[A-Za-z0-9._%+\-]+(?:@|%40|\xEF\xBC\xA0)[A-Za-z0-9.\-]+(?:\.|%2e|\xEF\xBC\x8E)[A-Za-z]{2,}\b/i', '[masked-email]'],
        // IBAN (con o senza spazi, anche minuscolo)
        ['/\b[A-Z]{2}\d{2}(?:(?:[ .-]|\xC2\xA0|\xE2\x80\xAF)?[A-Z0-9]{4}){3,7}(?:(?:[ .-]|\xC2\xA0|\xE2\x80\xAF)?[A-Z0-9]{1,3})?\b/i', '[masked-iban]'],
        // Codice fiscale italiano
        // Quindicesimo giro (#49): CF omocodico, cifre sostituite
        // dalle lettere L/M/N/P/Q/R/S/T/U/V nelle posizioni numeriche.
        ['/\b[A-Z]{6}[\s-]?[0-9LMNPQRSTUV]{2}[A-Z][\s-]?[0-9LMNPQRSTUV]{2}[\s-]?[A-Z][\s-]?[0-9LMNPQRSTUV]{3}[A-Z]\b/i', '[masked-cf]'],
        // Carta di pagamento: 4 gruppi da 4, Amex 4-6-5, continua 15-16 cifre
        ['/\b\d{4}(?:[\s.\-_]|\xC2\xA0|\xE2\x80\xAF)\d{4}(?:[\s.\-_]|\xC2\xA0|\xE2\x80\xAF)\d{4}(?:[\s.\-_]|\xC2\xA0|\xE2\x80\xAF)\d{4}\b/', '[masked-card]'],
        ['/\b\d{4}[\s\-]\d{6}[\s\-]\d{5}\b/', '[masked-card]'],
        ['/\b\d{15,16}\b/', '[masked-card]'],
        // Continue corte: Visa 13 cifre (inizia per 4) e Diners 14
        // (30x/36/38), undicesimo giro #49. Il prefisso evita di
        // mascherare ogni id o timestamp da 13 cifre.
        ['/\b4\d{12}\b/', '[masked-card]'],
        ['/\b3(?:0[0-5]|[68]\d)\d{11}\b/', '[masked-card]'],
        // Telefono internazionale continuo: +393331234567, 00393331234567
        ['/\+\d{11,13}\b/', '[masked-phone]'],
        ['/\b00\d{11,13}\b/', '[masked-phone]'],
        // Telefono internazionale: +39 333 1234567, 0039-333-1234567,
        // (+39) 333 1234567, +39/333/1234567 (lo slash e' ammesso anche
        // dalla regex di import contatti, quindi sta nei log dei contatti)
        ['/\(\+\d{1,3}\)[\s.\-\/]?\d{2,4}(?:[\s.\-\/]?\d{2,4}){1,3}\b/', '[masked-phone]'],
        ['/(?:\+|00)\d{1,3}[\s.\-\/]?\(?\d{2,4}\)?(?:[\s.\-\/]?\d{2,4}){2,3}\b/', '[masked-phone]'],
        // Cellulare italiano con separatori o parentesi: 333 123 4567, (333) 123 4567
        ['/\(3\d{2}\)[\s.\-]?\d{3}[\s.\-]?\d{4}\b/', '[masked-phone]'],
        ['/\b3\d{2}(?:[\s.\-]|\xC2\xA0|\xE2\x80\xAF)\d{3}(?:[\s.\-]|\xC2\xA0|\xE2\x80\xAF)\d{4}\b/', '[masked-phone]'],
        ['/\b3\d{2}\/\d{7}\b/', '[masked-phone]'],
        // Fisso italiano con separatore: 06 12345678, 0422 123456
        ['/\b0\d{1,3}[\s.\-]\d{5,8}\b/', '[masked-phone]'],
        // Cellulare e fisso italiani senza separatori (fail-closed: anche id simili)
        ['/\b3\d{9}\b/', '[masked-phone]'],
        ['/\b0\d{9}\b/', '[masked-phone]'],
        // IPv6 completo, compresso e mappato. Almeno 4 gruppi o `::`:
        // un orario 10:05:00 non deve diventare un IP.
        ['/\b(?:[0-9a-fA-F]{1,4}:){4,7}[0-9a-fA-F]{1,4}\b/', '[masked-ip]'],
        ['/\b[0-9a-fA-F]{1,4}(?::[0-9a-fA-F]{1,4})*::[0-9a-fA-F:]*/', '[masked-ip]'],
        ['/::(?:ffff:)?(?:\d{1,3}\.){3}\d{1,3}\b/i', '[masked-ip]'],
        // IPv4
        ['/\b(?:\d{1,3}\.){3}\d{1,3}\b/', '[masked-ip]'],
    ];

    public function isEnabled(): bool
    {
        $value = config('activity.log_viewer.mask_pii');
        if ($value === null) {
            $value = config('xot.log_viewer.mask_pii', true);
        }

        if ($value === false || $value === 0) {
            return false;
        }

        if (is_string($value)) {
            return ! in_array(mb_strtolower(trim($value)), ['false', '0', 'no', 'off'], true);
        }

        // true, 1, null, array, refusi: mascherato (fail-closed).
        return true;
    }

    public function execute(string $text): string
    {
        if ($text === '' || ! $this->isEnabled()) {
            return $text;
        }

        try {
            // Invisibili e controlli bidi (dodicesimo giro #49): dentro il
            // nome di una chiave (`pass<ZWSP>word=`) spezzavano il
            // riconoscimento, e in pagina sono spoofing visivo del log.
            // Rimossi prima dei pattern, come nel CAP di Geo (#138).
            if (mb_check_encoding($text, 'UTF-8')) {
                // D67 #49: ASCII fullwidth da copia-incolla
                // (`ｐａｓｓｗｏｒｄ＝...`) e' la stessa chiave con lo
                // stesso separatore: si riporta in ASCII prima dei
                // pattern, come gli invisibili qui sotto.
                // D81 #49: non solo fullwidth, ogni forma NFKC
                // equivalente (matematico grassetto, cerchiato,
                // due-punti piccolo) e' la stessa chiave: una sola
                // normalizzazione NFKC prima dei pattern. Omoglifi
                // cirillici e accenti restano fuori: limite dichiarato
                // del filtro su pattern, l'accesso resta limitato.
                // D154 #49: segno combinante fra lettere ASCII dentro
                // il nome di una chiave (pass+acuto+word) si legge
                // password in pagina ma spezzava il riconoscimento:
                // rimosso solo fra lettere ASCII e prima di NFKC (che lo
                // comporrebbe nella lettera), resto del log intatto.
                $text = preg_replace('/(?<=[A-Za-z])\p{M}+(?=[A-Za-z])/u', '', $text);
                if (class_exists(\Normalizer::class)) {
                    $normalized = \Normalizer::normalize($text, \Normalizer::FORM_KC);
                    if (is_string($normalized)) {
                        $text = $normalized;
                    }
                }
                $text = preg_replace(
                    '/[\x{00AD}\x{034F}\x{061C}\x{180E}\x{200B}-\x{200F}\x{202A}-\x{202E}\x{2060}-\x{2064}\x{2066}-\x{206F}\x{FE00}-\x{FE0F}\x{FEFF}\x{17B4}\x{17B5}\x{1BCA0}-\x{1BCA3}\x{1D173}-\x{1D182}\x{E0001}\x{E0020}-\x{E007F}\x{E0100}-\x{E01EF}\x{115F}\x{1160}\x{2800}\x{3164}\x{FFA0}\x{FFFC}\x{FFF9}-\x{FFFB}\p{Co}\p{Cn}]/u',
                    '',
                    $text,
                );
            }
            foreach (self::PATTERNS as [$pattern, $replacement]) {
                $masked = preg_replace($pattern, $replacement, $text);
                if (! is_string($masked)) {
                    return self::PLACEHOLDER;
                }
                $text = $masked;
            }
        } catch (Throwable) {
            return self::PLACEHOLDER;
        }

        return $text;
    }
}
