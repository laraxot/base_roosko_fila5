<?php

declare(strict_types=1);

namespace Modules\Xot\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Safe\Exceptions\JsonException;
use Safe\Exceptions\UrlException;
use Symfony\Component\HttpFoundation\Response;
use Webmozart\Assert\Assert;

use function Safe\mb_convert_encoding;
use function Safe\parse_url;
use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * Middleware di sicurezza avanzato.
 *
 * Implementa multiple layer di sicurezza per proteggere
 * l'applicazione da attacchi comuni e migliorare la sicurezza.
 */
class SecurityMiddleware
{
    /** Richieste al minuto per IP (pagine, Livewire, API). */
    private const int DEFAULT_LIMIT = 300;

    /** Invii al minuto per IP verso indirizzi sensibili. */
    private const array STRICT_LIMITS = [
        'api/tickets/create' => 20,
        'api/tickets/search' => 50,
        'api/tickets' => 100,
        'auth/login' => 10,
        'auth/register' => 5,
        'password/reset' => 5,
        // Rotte Volt reali (dodicesimo giro #76): senza bucket stretto
        // gli invii a forgot/reset-password cadevano nel limite generico.
        'forgot-password' => 5,
        'reset-password' => 5,
        // D144 (#76): sinonimi e forma nuda dello stesso invio
        // sensibile (`/signin`, `/signup`, `/login`, `/register`)
        // cadevano nel limite generico. Dopo le forme auth/*, cosi'
        // il bucket delle rotte Volt resta quello dichiarato.
        'signin' => 10,
        'signup' => 5,
        'login' => 10,
        'register' => 5,
        // D160 (#76): sinonimi dello stesso invio sensibile
        // (`sign-on`, `logon`, `accedi`, `registrati`, `iscrizione`,
        // `password/forgot`) cadevano nel limite generico.
        'password/forgot' => 5,
        'signon' => 10,
        'logon' => 10,
        'accedi' => 10,
        'registrati' => 5,
        'iscrizione' => 5,
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, \Closure $next): Response
    {
        // 1. Rate Limiting avanzato
        $this->applyAdvancedRateLimiting($request);

        // 2. Validazione input e CSRF PRIMA di eseguire la richiesta.
        // Eseguiti dopo $next() erano inutili come protezione (l'azione era già avvenuta)
        // e rompevano il login: Filament rigenera sessione e token CSRF all'accesso,
        // quindi il confronto a posteriori falliva sempre con 419 "Page Expired".
        // NON spostarli dopo $next(): vedi Modules/Xot/docs/wiki/decisions/security-middleware-csrf-order.md
        $this->validateInputs($request);
        $this->enhanceCSRFProtection($request);

        // 3. Headers di sicurezza
        $response = $next($request);
        Assert::isInstanceOf($response, Response::class);
        $this->addSecurityHeaders($response, $request);

        // 4. Logging sicurezza
        $this->logSecurityEvents($request, $response);

        return $response;
    }

    /**
     * Rate limiting per IP e per gruppo di indirizzi (finestra fissa di 60 secondi).
     *
     * Prima c'erano tre contatori che bloccavano il sito intero (ADR security-middleware-rate-limit):
     * - per IP su tutte le pagine, ma con il limite dell'indirizzo richiesto: dopo 5 pagine
     *   qualsiasi, la pagina di accesso (limite 5) rispondeva 429;
     * - per User-Agent e per indirizzo, condivisi tra tutti i visitatori: 5 accessi al minuto
     *   in tutto il mondo bastavano a bloccare il login per chiunque;
     * - `cache()->put(+1, 60)` rinnovava la scadenza a ogni richiesta: il blocco non finiva mai.
     */
    private function applyAdvancedRateLimiting(Request $request): void
    {
        $this->checkIPRateLimit($request->ip() ?? 'unknown', $request->path(), $request->isMethodSafe());
    }

    /**
     * Controlla rate limit per IP sul gruppo dell'indirizzo (login, registrazione, … o "default").
     * I limiti stretti valgono solo per gli invii (POST, PUT, …): aprire la pagina non conta.
     */
    private function checkIPRateLimit(string $ip, string $endpoint, bool $safeMethod = true): void
    {
        [$bucket, $limit] = $this->getRateLimitBucket($endpoint, $safeMethod);
        $key = "security:rate_limit:{$bucket}:{$ip}";

        if (RateLimiter::tooManyAttempts($key, $limit)) {
            Log::warning('Rate limit exceeded for IP', [
                'ip' => $ip,
                'endpoint' => self::safePath($endpoint),
                'bucket' => $bucket,
                'limit' => $limit,
            ]);

            abort(429, 'Too Many Requests');
        }

        RateLimiter::increment($key, 60);
    }

    /**
     * @return array{0: string, 1: int} gruppo e limite al minuto
     */
    private function getRateLimitBucket(string $endpoint, bool $safeMethod): array
    {
        if (! $safeMethod) {
            // Forma canonica del percorso (dodicesimo giro #76):
            // `AUTH/LOGIN`, `auth//login` e `auth/./login` sono lo
            // stesso invio sensibile e aggiravano il bucket stretto.
            // D75 (#76): forma canonica anche per backslash/slash
            // codificati, doppia codifica, slash fullwidth e
            // zero-width interni: stesso invio sensibile, stesso bucket.
            $normalized = strtolower(self::canonicalPathText($endpoint));
            $normalized = preg_replace('#/+#', '/', $normalized) ?? $normalized;
            $normalized = preg_replace('#(?:^|/)\./#', '/', $normalized) ?? $normalized;
            // D89 (#76): separatore equivalente fra le parti sensibili
            // (`auth-login`, `auth_login`, `auth.login`) e' lo stesso
            // invio: confronto anche sulla forma compatta senza
            // punteggiatura, come gia' per i marcatori di redazione.
            // D128 (#76): forma simbolo-leet dell'invio sensibile
            // (`log!n`, `forgot-p@ssword`) e' lo stesso invio: i
            // simboli che valgono una lettera si ripiegano prima di
            // compattare, l'! e la | valgono 1 (i/l in leetVariants).
            $compact = preg_replace('/[^a-z0-9]+/', '', strtr($normalized, ['@' => 'a', '$' => 's', '!' => '1', '|' => '1', '+' => 't'])) ?? $normalized;
            // D112 (#76): forma leet dell'invio sensibile (`l0gin`,
            // `log1n`, `1ogin`, `passw0rd`, `reg1ster`) e' lo stesso
            // invio: le cifre inequivocabili si ripiegano in
            // canonicalPathText(), l'1 vale sia i sia l e si provano
            // entrambe le varianti compatte.
            $compactVariants = self::leetVariants($compact);
            foreach (self::STRICT_LIMITS as $pattern => $limit) {
                $compactPattern = preg_replace('/[^a-z0-9]+/', '', $pattern) ?? $pattern;
                $inVariant = false;
                foreach ($compactVariants as $variant) {
                    if (str_contains($variant, $compactPattern)) {
                        $inVariant = true;
                        break;
                    }
                }
                if (str_contains($normalized, $pattern) || $inVariant) {
                    return [$pattern, $limit];
                }
            }
        }

        return ['default', self::DEFAULT_LIMIT];
    }

    /**
     * Header di sicurezza: stanno in `SecurityHeadersMiddleware`, che li applica anche ai
     * pannelli e alle API dove questo middleware non puo' stare (module_quaeris_fila5#76).
     */
    private function addSecurityHeaders(Response $response, Request $request): void
    {
        SecurityHeadersMiddleware::apply($response, $request);
    }

    /**
     * Log eventi di sicurezza.
     */
    private function logSecurityEvents(Request $request, Response $response): void
    {
        // Mai session_id ne' URL completa nel log (quinto giro #76): chi
        // legge o esporta i log otterrebbe una sessione viva e i token
        // che viaggiano in query o nel percorso (reset password, link
        // firmati). Restano percorso ripulito, metodo, stato e IP.
        $securityData = [
            'ip' => $request->ip(),
            'user_agent' => self::safeUserAgent($request->userAgent()),
            'method' => $request->method(),
            'url' => self::safePath($request->path()),
            'route' => $request->route()?->getName(),
            'status_code' => $response->getStatusCode(),
            'timestamp' => now(),
            'user_id' => auth()->id(),
            'referer_host' => self::refererHost($request->header('referer')),
            // Settimo giro #76: header grezzi nel log sono forgiabili da
            // chiunque (attribuzione falsa, righe finte): restano solo
            // valori che sono davvero indirizzi IP.
            'x_forwarded_for' => self::safeIpList($request->header('x-forwarded-for')),
            'x_real_ip' => self::safeIpList($request->header('x-real-ip')),
        ];

        // Log solo eventi sospetti
        if ($this->isSuspiciousRequest($request)) {
            Log::warning('Suspicious request detected', $securityData);
        }

        // Log tentativi di accesso falliti
        if ($response->getStatusCode() === 401 || $response->getStatusCode() === 403) {
            Log::warning('Failed access attempt', $securityData);
        }

        // Log errori server
        if ($response->getStatusCode() >= 500) {
            Log::error('Server error', $securityData);
        }
    }

    /**
     * Verifica se la richiesta è sospetta.
     */
    private function isSuspiciousRequest(Request $request): bool
    {
        // Pattern sospetti negli URL
        $suspiciousPatterns = [
            '/\.\.\//',           // Directory traversal
            '/<script/i',         // XSS attempts
            '/union\s+select/i',  // SQL injection
            '/eval\s*\(/i',       // Code injection
            '/base64_decode/i',   // PHP code injection
            '/system\s*\(/i',     // Command injection
            '/exec\s*\(/i',       // Command injection
            '/shell_exec/i',      // Command injection
        ];

        $url = $request->fullUrl();
        $input = $request->all();

        // Settimo giro #76: Safe\json_encode su UTF-8 invalido lanciava
        // dopo la risposta e la trasformava in 500. Qui serve solo
        // cercare pattern: i byte invalidi si sostituiscono.
        try {
            $jsonInput = \Safe\json_encode($input, JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (JsonException) {
            $jsonInput = '';
        }
        foreach ($suspiciousPatterns as $pattern) {
            if (preg_match($pattern, $url) || preg_match($pattern, $jsonInput)) {
                return true;
            }
        }

        // User Agent sospetti
        $userAgent = $request->userAgent();
        $suspiciousUserAgents = [
            'sqlmap',
            'nikto',
            'nmap',
            'masscan',
            'zap',
            'burp',
            'w3af',
            'acunetix',
            'nessus',
            'openvas',
        ];

        foreach ($suspiciousUserAgents as $suspicious) {
            if ($userAgent !== null && stripos($userAgent, $suspicious) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Valida input avanzata.
     */
    private function validateInputs(Request $request): void
    {
        $inputs = $request->all();

        foreach ($inputs as $key => $value) {
            // D112 (#76): chiave numerica (corpo JSON lista) passata a
            // un parametro string con strict_types esplodeva in 500
            // invece di chiudere col tetto di lunghezza.
            $key = (string) $key;
            if ($value !== null && is_string($value)) {
                $this->validateStringInput($key, $value);
            } elseif (is_array($value)) {
                $this->validateArrayInput($key, $value);
            }
        }
    }

    /**
     * Valida input stringa.
     */
    private function validateStringInput(string $key, string $value): void
    {
        // Controlla lunghezza eccessiva
        if (strlen($value) > 10000) {
            Log::warning('Suspicious input length', [
                // D89 (#76): la chiave e' input attaccante, nel log va
                // ripulita come lo User-Agent (a-capo/invisibili/tetto).
                'key' => self::safeUserAgent($key),
                'length' => strlen($value),
            ]);
            abort(400, 'Input too long');
        }

        // Controlla caratteri sospetti
        $suspiciousChars = ['<', '>', '"', "'", '&', ';', '(', ')', '{', '}', '[', ']'];
        $suspiciousCount = 0;

        foreach ($suspiciousChars as $char) {
            $suspiciousCount += substr_count($value, $char);
        }

        if ($suspiciousCount > 10) {
            Log::warning('Suspicious input characters', [
                'key' => self::safeUserAgent($key),
                'suspicious_count' => $suspiciousCount,
            ]);
        }
    }

    /**
     * Valida input array.
     *
     * @param  array<array-key, mixed>  $value
     */
    private function validateArrayInput(string $key, array $value): void
    {
        // Controlla profondità array
        if ($this->getArrayDepth($value) > 10) {
            Log::warning('Suspicious array depth', [
                // D112 (#76): chiave grezza nel log come per le stringhe (D89).
                'key' => self::safeUserAgent($key),
                'depth' => $this->getArrayDepth($value),
            ]);
            abort(400, 'Array too deep');
        }

        // Controlla dimensione array
        if (count($value) > 1000) {
            Log::warning('Suspicious array size', [
                // D112 (#76): chiave grezza nel log come per le stringhe (D89).
                'key' => self::safeUserAgent($key),
                'size' => count($value),
            ]);
            abort(400, 'Array too large');
        }

        // Settimo giro #76: il tetto di lunghezza valeva solo per le
        // stringhe di primo livello; annidata in un array una stringa
        // enorme passava. La discesa e' limitata dalla profondita' sopra.
        foreach ($value as $nestedKey => $nested) {
            if (is_string($nested)) {
                $this->validateStringInput($key.'.'.$nestedKey, $nested);
            } elseif (is_array($nested)) {
                $this->validateArrayInput($key.'.'.$nestedKey, $nested);
            }
        }
    }

    /**
     * Ottieni profondità array.
     *
     * @param  array<array-key, mixed>  $array
     */
    private function getArrayDepth(array $array, int $depth = 1): int
    {
        // D128 (#76): la misura ricorreva senza tetto prima del
        // controllo di profondita': un array annidato migliaia di
        // livelli faceva ricorrare il middleware invece di chiudere
        // col tetto. Oltre il tetto non serve sapere quanto oltre.
        if ($depth > 10) {
            return $depth;
        }
        $maxDepth = $depth;

        foreach ($array as $value) {
            if (is_array($value)) {
                $childDepth = $this->getArrayDepth($value, $depth + 1);
                if ($childDepth > $maxDepth) {
                    $maxDepth = $childDepth;
                }
            }
        }

        return $maxDepth;
    }

    /**
     * Migliora protezione CSRF.
     */
    private function enhanceCSRFProtection(Request $request): void
    {
        if (! in_array($request->method(), ['POST', 'PUT', 'DELETE', 'PATCH'], true)) {
            return;
        }

        $token = $request->header('X-CSRF-TOKEN') ?: $request->input('_token');

        if (! $token || ! hash_equals(session()->token(), SafeStringCastAction::cast($token))) {
            Log::warning('CSRF token mismatch', [
                'ip' => $request->ip(),
                'method' => $request->method(),
                'url' => self::safePath($request->path()),
                'user_id' => auth()->id(),
            ]);

            abort(419, 'CSRF token mismatch');
        }

        $referer = $request->header('referer');
        $host = $request->getHost();

        // Confronto esatto su scheme/host/porta, non sul prefisso:
        // `https://host.evil.example/` e `https://host@evil.example/`
        // iniziavano come `https://host` e passavano (#76). Referer
        // assente resta ammesso: la protezione vera e' il token CSRF.
        if ($referer && ! $this->refererIsSameOrigin($request, $referer)) {
            Log::warning('Suspicious referer', [
                'ip' => $request->ip(),
                'referer_host' => self::refererHost($referer),
                'host' => $host,
            ]);

            abort(403, 'Invalid referer');
        }
    }

    /**
     * Percorso senza query e senza segmenti-segreto: il segmento dopo
     * reset/token/verify e qualunque segmento lungo da token diventano
     * `{redacted}`, cosi' il log resta utile senza diventare credenziale.
     */
    private static function safePath(string $path): string
    {
        $segments = explode('/', trim($path, '/'));
        // Settimo giro #76: le rotte vere sono reset-password/{token},
        // verify-email/{id}/{hash}, inbound/{provider}/{token}: il
        // marcatore puo' stare due segmenti prima del segreto, in
        // maiuscolo o percent-encoded. Da un segmento che nomina un
        // segreto in poi si redige tutto il resto del percorso.
        $secretFromHere = false;
        foreach ($segments as $index => $segment) {
            // D75 (#76): decodifica ripetuta (doppia codifica), NFKC
            // (fullwidth) e caratteri di formato via, prima di cercare
            // marcatori e forme chiave=valore.
            $decoded = strtolower(self::canonicalPathText($segment));
            // D128 (#76): marcatore in forma simbolo-leet (`c@llback`,
            // `$ecret`, `+oken`, `ver!fy`) e' lo stesso marcatore.
            $compact = preg_replace('/[^a-z0-9]+/', '', strtr($decoded, ['@' => 'a', '$' => 's', '!' => '1', '|' => '1', '+' => 't'])) ?? $decoded;
            // Dodicesimo giro #76: segreto nella stessa forma
            // chiave=valore (`token=...`, `api_key=...`, matrix
            // `;jsessionid=...`) ed email nel percorso finivano interi
            // nel log: resta la chiave, il valore e' redatto.
            if (preg_match('/^([^=:;]*?(?:token|password|secret|api[-_]?key|signature|session|auth|code|key|bearer|jwt|credential|cookie)[^=:;]*)[:=]/i', $decoded) === 1
                || preg_match('/;[^=;]*?(?:token|password|secret|session|auth|code|key|bearer|jwt|credential|cookie)[^=;]*=/i', $decoded) === 1) {
                // D75 (#76): anche `token:segreto` (due punti codificati
                // compresi) e' chiave=valore nello stesso segmento.
                $segments[$index] = str_contains($decoded, ';')
                    ? explode(';', $decoded, 2)[0].';{redacted}'
                    : substr($decoded, 0, strcspn($decoded, ':=')).'={redacted}';
                $secretFromHere = true;

                continue;
            }
            if (str_contains($decoded, '@')) {
                // D128 (#76): il segmento con @ si redigeva ma il
                // resto restava leggibile: dopo un'email o un
                // marcatore simbolo-leet (`c@llback`) il segmento
                // dopo e' hash/token, si redige anche quello.
                $segments[$index] = '{redacted}';
                $secretFromHere = true;

                continue;
            }
            // Undicesimo giro #76: un segmento lungo e' da token in
            // qualunque alfabeto (base64 con +/= sfuggiva al charset).
            // D112 (#76): marcatori che portano un segreto e mancavano
            // (`secret`, `credentials`, `bearer`, `session`, `cookie`,
            // `jwt`, `api-key`, `private-key`): il segmento dopo
            // finiva intero nel log. Forme lunghe prima delle corte,
            // o `invitation` lasciava il resto `ation`.
            // D144 (#76): marcatori che portano un segreto e mancavano
            // (`passkey`, `csrf`/`xsrf`, `nonce`, `mfa`,
            // `authorization`, `authcode`): il segmento dopo finiva
            // intero nel log come per passcode in D128.
            // D160 (#76): marcatori che portano un segreto e mancavano
            // (`webauthn`, `saml`, `oidc`, `oauth`, `recovery`,
            // `assertion`, `attestation`, `challenge`, `biometric`,
            // `devicecode`, `securitykey`) e la rotta sensibile stessa
            // (`login`, `signin`, `signup`, `register`, `auth`): il
            // segmento dopo finiva intero nel log.
            $markerPattern = '(?:verification|invitation|activation|credentials|credential|authorization|authentication|privatekey|accesskey|attestation|securitykey|devicecode|assertion|biometric|challenge|webauthn|callback|password|passcode|passkey|signature|unsubscribe|recovery|webhook|authcode|register|apikey|bearer|session|cookie|secret|confirm|inbound|activate|onetime|invite|verify|passwd|signin|signup|nonce|reset|token|magic|signed|download|share|oauth|login|csrf|xsrf|saml|oidc|jwt|otp|pwd|mfa|sso|auth)';
            $hasMarker = false;
            $markerRest = '';
            foreach (self::leetVariants($compact) as $variant) {
                if (preg_match('/'.$markerPattern.'/', $variant) === 1) {
                    $hasMarker = true;
                    $markerRest = preg_replace(
                        '/(?:'.$markerPattern.'|email|link|account|user|url|forgot|change|new|page|form|request|check|status|refresh)/',
                        '',
                        $variant,
                    ) ?? '';
                    break;
                }
            }
            // D89 (#76): segreto nello stesso segmento dopo qualunque
            // separatore equivalente (`callback-segreto`, `token_x`,
            // `webhook.segreto`, `sso+segreto`, parentesi, pipe): se
            // tolti marcatori e parole composte note resta altro
            // contenuto alfanumerico, quel resto e' il segreto e il
            // segmento intero si redige. `reset-password` e
            // `verify-email` restano leggibili: resto vuoto o noto.
            // D112 (#76): segreto incollato al marcatore senza
            // separatore (`callbacksegreto...`, `tokensegreto...`)
            // restava leggibile: il separatore non e' cio' che rende
            // il resto un segreto.
            if ($secretFromHere || strlen($segment) >= 32 || strlen($decoded) >= 32
                || ($hasMarker && $markerRest !== '')
                // D75 (#76): segreto nello stesso segmento del marcatore
                // dopo slash/backslash codificato (`callback%2Fsegreto`):
                // il segmento intero si redige, non solo il successivo.
                || ($hasMarker && preg_match('#[/\\\\:=;]#', $decoded) === 1)) {
                $segments[$index] = '{redacted}';
            }
            // Marcatori che portano un segreto nel segmento dopo:
            // password/activate/unsubscribe/invitation/magic-link/otp/
            // signed/download/share/email-verification lasciavano un
            // token corto intero nel log (undicesimo giro #76).
            // D56 (#76): anche callback (ritorno SSO), webhook e sso portano
            // un segreto nel segmento dopo; un codice corto finiva nel log.
            // D75 (#76): marcatore con separatori (`call-back`,
            // `web_hook`, `s.s.o`) e' lo stesso marcatore: confronto
            // sulla forma compatta senza punteggiatura.
            if ($hasMarker) {
                $secretFromHere = true;
            }
        }

        // Tetto al percorso nel log (dodicesimo giro #76): segmenti
        // corti senza limite gonfiavano ogni riga come gli IP prima.
        $path = '/'.implode('/', $segments);

        return strlen($path) > 512 ? substr($path, 0, 512) : $path;
    }

    /**
     * Percorso in forma canonica per confronti di sicurezza (D75 #76):
     * decodifica percentuale ripetuta con tetto (doppia codifica), NFKC
     * (fullwidth = stessi caratteri), caratteri di formato rimossi,
     * backslash come slash. Solo per decidere bucket e redazione: nel
     * log resta il segmento originale o `{redacted}`.
     */
    private static function canonicalPathText(string $value): string
    {
        for ($i = 0; $i < 3; $i++) {
            $decoded = rawurldecode($value);
            if ($decoded === $value) {
                break;
            }
            $value = $decoded;
        }
        if (mb_check_encoding($value, 'UTF-8') && class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($value, \Normalizer::FORM_KC);
            if (is_string($normalized)) {
                $value = $normalized;
            }
            $value = preg_replace('/\\p{Cf}+/u', '', $value) ?? $value;
            // D89 (#76): omoglifi cirillici/greci, small caps e accenti
            // combinanti sono lo stesso marcatore per chi legge: NFKC
            // non li ripiega e aggiravano redazione e bucket stretto.
            $value = strtr($value, self::equivalentLetters());
            // D112 (#76): cifre leet inequivocabili ripiegate a
            // lettera (`t0ken`, `callb4ck`, `passw0rd`, `s3cret`):
            // solo per decidere bucket e redazione, il segmento
            // originale nel log non cambia. L'1 ambiguo (i/l) lo
            // risolve leetVariants() sulla forma compatta.
            $value = strtr($value, ['0' => 'o', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't', '8' => 'b']);
            $decomposed = \Normalizer::normalize($value, \Normalizer::FORM_D);
            $value = is_string($decomposed) ? $decomposed : $value;
            $value = preg_replace('/\p{Mn}+/u', '', $value) ?? $value;
        }

        return str_replace('\\', '/', $value);
    }

    /**
     * Varianti leet della forma compatta (D112 #76): l'1 vale sia i
     * (`log1n`, `ver1fy`) sia l (`1ogin`, `emai1`), quindi si provano
     * entrambe; le altre cifre le ha gia' ripiegate canonicalPathText().
     *
     * @return list<string>
     */
    private static function leetVariants(string $compact): array
    {
        if (! str_contains($compact, '1')) {
            return [$compact];
        }

        return [str_replace('1', 'i', $compact), str_replace('1', 'l', $compact)];
    }

    /**
     * Lettere equivalenti per confronti di sicurezza (D89 #76):
     * omoglifi cirillici/greci e small caps ripiegati ad ASCII.
     * Solo per decidere bucket e redazione, mai per riscrivere dati.
     *
     * @return array<string, string>
     */
    private static function equivalentLetters(): array
    {
        return [
            "\u{0410}" => 'A', "\u{0412}" => 'B', "\u{0415}" => 'E', "\u{041A}" => 'K',
            "\u{041C}" => 'M', "\u{041D}" => 'H', "\u{041E}" => 'O', "\u{0420}" => 'P',
            "\u{0421}" => 'C', "\u{0422}" => 'T', "\u{0425}" => 'X',
            "\u{0430}" => 'a', "\u{0435}" => 'e', "\u{043E}" => 'o', "\u{0440}" => 'p',
            "\u{0441}" => 'c', "\u{0443}" => 'y', "\u{0445}" => 'x', "\u{0456}" => 'i',
            "\u{0458}" => 'j', "\u{0455}" => 's', "\u{04BB}" => 'h',
            "\u{0391}" => 'A', "\u{0392}" => 'B', "\u{0395}" => 'E', "\u{0397}" => 'H',
            "\u{0399}" => 'I', "\u{039A}" => 'K', "\u{039C}" => 'M', "\u{039D}" => 'N',
            "\u{039F}" => 'O', "\u{03A1}" => 'P', "\u{03A4}" => 'T', "\u{03A7}" => 'X',
            "\u{03B1}" => 'a', "\u{03B5}" => 'e', "\u{03B9}" => 'i', "\u{03BA}" => 'k',
            "\u{03BC}" => 'u', "\u{03BD}" => 'v', "\u{03BF}" => 'o', "\u{03C1}" => 'p',
            "\u{03C4}" => 't', "\u{03C7}" => 'x',
            "\u{1D00}" => 'a', "\u{0299}" => 'b', "\u{1D04}" => 'c', "\u{1D05}" => 'd',
            "\u{1D07}" => 'e', "\u{A730}" => 'f', "\u{0262}" => 'g', "\u{029C}" => 'h',
            "\u{026A}" => 'i', "\u{1D0A}" => 'j', "\u{1D0B}" => 'k', "\u{029F}" => 'l',
            "\u{1D0D}" => 'm', "\u{0274}" => 'n', "\u{1D0F}" => 'o', "\u{1D18}" => 'p',
            "\u{0280}" => 'r', "\u{A731}" => 's', "\u{1D1B}" => 't', "\u{1D1C}" => 'u',
            "\u{1D20}" => 'v', "\u{1D21}" => 'w', "\u{028F}" => 'y', "\u{1D22}" => 'z',
            // D144 (#76): omoglifi pieni georgiani/armeni/Cherokee/
            // copti, stessa mappa di CanonicalSurveyCodeAction
            // (D126/D142): `c`+georgiano+`llback` e `l`+georgiano+`gin`
            // aggiravano redazione e bucket stretto.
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
            // D160 (#76): omoglifi IPA e latini con tratto (epsilon/
            // omega IPA, o/l barrate, eszett, eth, fiorino, centesimo,
            // euro): NFKC non li ripiega e `s`+epsilon+`cret`,
            // `t`+omega+`ken`, `ca`+l-barrata+`back`, `l`+omega+`gin`
            // aggiravano redazione e bucket stretto.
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
        ];
    }

    /** User-Agent senza controlli ne' a-capo, tagliato: non forgia righe di log. */
    private static function safeUserAgent(?string $userAgent): ?string
    {
        if ($userAgent === null) {
            return null;
        }
        // Byte invalidi sostituiti prima dei pattern Unicode: con
        // Safe\\preg_replace un pattern /u su UTF-8 invalido lancerebbe
        // dopo la risposta (dodicesimo giro #76).
        $converted = mb_convert_encoding($userAgent, 'UTF-8', 'UTF-8');
        $clean = is_string($converted) ? $converted : '';
        // Anche C1, separatori di riga Unicode e override bidi
        // forgiavano la lettura della riga di log.
        $clean = preg_replace('/[\x00-\x1F\x7F\x{0080}-\x{009F}\x{2028}\x{2029}\x{202A}-\x{202E}\x{2066}-\x{2069}]+/u', ' ', $clean);
        // D89 (#76): zero-width, tag Unicode, selettori di variazione e
        // CGJ restavano invisibili nella riga di log e la forgiavano
        // alla lettura: via come i caratteri di formato.
        // D112 (#76): anche i glifi bianchi (braille blank, hangul
        // filler) forgiavano la riga alla lettura come gli zero-width.
        $clean = preg_replace('/[\p{Cf}\x{034F}\x{FE00}-\x{FE0F}\x{E0100}-\x{E01EF}\x{115F}\x{1160}\x{2800}\x{3164}\x{FFA0}\x{180E}\x{17B4}\x{17B5}\x{FFFC}]+/u', '', $clean) ?? $clean;
        // Taglio a caratteri, non a byte: substr spezzava un carattere
        // multibyte al confine e il contesto del log diventava UTF-8
        // invalido (undicesimo giro #76).

        $clean = mb_substr(trim($clean), 0, 255);

        return $clean === '' ? null : $clean;
    }

    /** Solo indirizzi IP veri separati da virgola; il resto non entra nel log. */
    private static function safeIpList(mixed $value): ?string
    {
        if (! is_string($value) || $value === '') {
            return null;
        }
        $ips = array_filter(
            array_map(trim(...), explode(',', $value)),
            static fn (string $ip): bool => filter_var($ip, FILTER_VALIDATE_IP) !== false,
        );
        // Tetto alla lista: un header con migliaia di IP veri gonfiava
        // ogni riga di log (undicesimo giro #76).
        $ips = array_slice(array_values($ips), 0, 10);

        return $ips === [] ? null : implode(', ', $ips);
    }

    private static function refererHost(?string $referer): ?string
    {
        if ($referer === null || $referer === '') {
            return null;
        }
        try {
            $host = parse_url($referer)['host'] ?? null;
        } catch (UrlException) {
            return null;
        }

        if (! \is_string($host)) {
            return null;
        }
        // Host in forma canonica e con tetto (dodicesimo giro #76):
        // maiuscole e punto finale sono lo stesso host nei log.
        $host = rtrim(strtolower(trim($host)), '.');

        return $host !== '' && strlen($host) <= 253
            && preg_match('/^[a-z0-9._\[\]:-]+$/', $host) === 1 ? $host : null;
    }

    private function refererIsSameOrigin(Request $request, string $referer): bool
    {
        try {
            $parts = parse_url($referer);
        } catch (UrlException) {
            return false;
        }
        if (isset($parts['user']) || isset($parts['pass'])) {
            return false;
        }

        $scheme = $parts['scheme'] ?? null;
        $refererHost = $parts['host'] ?? null;
        if (! \is_string($scheme) || ! \is_string($refererHost)) {
            return false;
        }

        $defaultPort = $scheme === 'https' ? 443 : 80;
        $refererPort = $parts['port'] ?? $defaultPort;

        return $scheme === $request->getScheme()
            && strcasecmp($refererHost, $request->getHost()) === 0
            && $refererPort === $request->getPort();
    }
}
