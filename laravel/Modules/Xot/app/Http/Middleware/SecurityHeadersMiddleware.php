<?php

declare(strict_types=1);

namespace Modules\Xot\Http\Middleware;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header di sicurezza (CSP, HSTS, X-Frame-Options, ...) su ogni risposta, e nient'altro.
 *
 * Separati da `SecurityMiddleware` perche' servono anche dove quella non puo' stare
 * (REQ-33 della gara Viveracqua, module_quaeris_fila5#76):
 * - i **pannelli Filament** dichiarano la propria lista di middleware, senza il gruppo `web`,
 *   quindi `SecurityMiddleware` registrata su `web` non arrivava alle loro pagine;
 * - le **rotte API**, dove `SecurityMiddleware` romperebbe tutto: impone il token CSRF sulle
 *   POST, che un client con `client_credentials` non ha.
 *
 * Niente `Cross-Origin-Embedder-Policy: require-corp`: blocca ogni immagine o font di un'altra
 * origine che non mandi `Cross-Origin-Resource-Policy`, cioe' proprio quello che la CSP ammette
 * (`img-src https:`), e serve solo a chi usa `SharedArrayBuffer`. Era il rischio segnalato in #76.
 */
class SecurityHeadersMiddleware
{
    /**
     * @param  \Closure(Request): Response  $next
     */
    public function handle(Request $request, \Closure $next): Response
    {
        $response = $next($request);
        self::apply($response, $request);

        return $response;
    }

    public static function apply(Response $response, Request $request): void
    {
        $secure = $request->secure();

        $response->headers->set('Content-Security-Policy', self::contentSecurityPolicy($secure));

        // Solo su HTTPS: su HTTP il browser lo ignora, e dietro proxy aggressivi forzerebbe
        // comunque l'upgrade delle richieste.
        if ($secure) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        // La firma nell'URL di rinuncia non deve raggiungere neppure risorse della stessa origine.
        $optOut = $request->is('quaeris/opt-out/*');
        $response->headers->set('Referrer-Policy', $optOut ? 'no-referrer' : 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', self::permissionsPolicy());
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');

        // Risposte API autenticate (aggregati/avanzamento di un gestore,
        // #159/#76 sesto giro): mai in cache, ne' condivisa ne' del
        // browser. Il default `no-cache, private` lascia la copia su
        // disco del client e la rivalida. `no-store` la vieta.
        // CASI in sede (quaeris-tv/base_quaeris_fila5#121): tablet e totem
        // sono condivisi fra rispondenti, quindi landing, token di apertura
        // e consumo (questionario e sessione) non restano nella cache del
        // dispositivo per chi viene dopo.
        if ($optOut || $request->is('api/*', 'quaeris/casi/*')) {
            $response->headers->set('Cache-Control', 'no-store, private');
        }
    }

    public static function contentSecurityPolicy(bool $secure = false): string
    {
        $csp = [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://unpkg.com",
            // unpkg anche in style-src: la mappa UI carica leaflet.css da li' e la CSP la
            // bloccava, mentre script-src gia' ammetteva unpkg (html5-qrcode) (#76).
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://unpkg.com",
            "font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net",
            "img-src 'self' data: https: blob:",
            "media-src 'self' blob:",
            "connect-src 'self' https: wss:",
            "frame-src 'none'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
            "worker-src 'self' blob:",
            "manifest-src 'self'",
        ];

        // Solo in HTTPS: altrimenti il browser aggiornerebbe le sotto-risorse a https:// e il
        // server HTTP locale risponderebbe con connessione chiusa (ERR_CONNECTION_CLOSED).
        if ($secure) {
            $csp[] = 'upgrade-insecure-requests';
            $csp[] = 'block-all-mixed-content';
        }

        return implode('; ', $csp);
    }

    public static function permissionsPolicy(): string
    {
        return implode(', ', [
            'camera=()',
            'microphone=()',
            'geolocation=(self)',
            'payment=()',
            'usb=()',
            'magnetometer=()',
            'gyroscope=()',
            'accelerometer=()',
            'autoplay=()',
            'display-capture=()',
            'fullscreen=(self)',
            'gamepad=()',
            'midi=()',
            'screen-wake-lock=()',
            'xr-spatial-tracking=()',
        ]);
    }
}
