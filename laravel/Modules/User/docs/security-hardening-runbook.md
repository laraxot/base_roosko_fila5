# Runbook — hardening di sicurezza in produzione (issue #76)

> Runbook operativo per REQ-27/REQ-33. L'implementazione è nel codice (middleware Xot,
> policy e password User, schedulazione in `laravel/routes/console.php`); questo documento
> copre ciò che **non** sta nel repo: ambiente di produzione, verifica degli header e
> audit delle dipendenze ripetibile.

## 1. Variabili di ambiente di produzione attese

| Variabile | Valore atteso | Note |
|---|---|---|
| `APP_ENV` | `production` | |
| `APP_DEBUG` | `false` | |
| `SESSION_SECURE_COOKIE` | `true` | Richiede HTTPS terminato correttamente; su HTTP locale rompe il login by design. In `.env.example` resta assente per lo sviluppo. |
| `SESSION_ENCRYPT` | `true` | Cifratura del payload di sessione a riposo. |
| `SESSION_LIFETIME` | coerente con l'uso (default 120 min) | Da concordare con l'uso reale (sessioni operatore vs consultazione occasionale). |
| `SESSION_HTTP_ONLY` / `SESSION_SAME_SITE` | `true` / `lax` | Default Laravel; verificare che nessun override li indebolisca. |

Il sito deve essere servito **sempre** in HTTPS (redirect forzato): senza, i cookie
Secure non funzionano e HSTS non ha effetto.

## 2. Verifica degli header (da eseguire sul sito reale, non in locale)

```bash
# Web (pannelli Filament inclusi: non passano dal gruppo `web`)
curl -sI https://<host>/admin/login | grep -iE 'content-security-policy|strict-transport|x-content-type|x-frame|referrer-policy'

# API (solo header, mai il controllo CSRF delle pagine web)
curl -sI https://<host>/api/... | grep -iE 'content-security-policy|strict-transport|x-content-type'

# Attesi: CSP compatibile con Filament/Livewire, X-Content-Type-Options: nosniff,
# frame-ancestors/X-Frame-Options anti-clickjacking, HSTS solo su HTTPS.
```

Attenzione nota (issue #76): `Cross-Origin-Embedder-Policy: require-corp` rompe font e
script di altre origini: prima di attivarla in produzione serve un giro browser completo
su staging (pannelli, grafici, export PDF). Test esistenti:
`Modules/Xot/tests/Unit/Http/SecurityHeadersTest.php` (header applicati dal middleware) e
`Modules/Quaeris/tests/Feature/Gara/AuthenticationLogVisibilityPerCustomerTest.php`
(log accessi visibili solo al gestore competente).

## 3. Audit delle dipendenze (ripetibile)

```bash
cd laravel && composer audit --locked
```

Misura del 2026-12-11: **nessun advisory aperto**; resta 1 pacchetto abbandonato lato
tooling dev, `symplify/rule-doc-generator-contracts` (nessun replacement suggerito):
decisione di rimozione/upgrade separata, non un blocco di esercizio. I bump di patch
sono l'unico lavoro ricorrente: vanno rivisti nel diff del `composer.lock` tracciato
(#68 per la sorveglianza continua). `npm audit` non ha oggi un lockfile alla radice
Laravel: non dichiarare risultati finché scope e lockfile non sono definiti.

## 4. Checklist staging pre-go-live

- [ ] Header verificati con i comandi al §2 su staging con TLS reale.
- [ ] Giro browser completo: login Filament, Livewire, grafici dashboard, export PDF,
      con la CSP di produzione attiva (nessun asset bloccato in console).
- [ ] Cookie di sessione: `Secure`, `HttpOnly`, `SameSite` effettivi (DevTools → Application). `php artisan xot:staging:check` li pretende gia' in configurazione (fail-closed, #76 secondo giro); resta la prova sul browser reale.
- [ ] Throttle login/recupero password provato (rate limit Filament e `LoginWidget`).
- [ ] Scheduler attivo in produzione (`schedule:run` ogni minuto) per prune log
      (`model:prune` 04:00, `activitylog:clean --force` 04:15 con `onOneServer()`).
- [ ] Retention log di accesso concordata con Viveracqua prima di qualunque modifica
      al default di 365 giorni (#165): la cancellazione automatica non è reversibile.

## 5. Evidenza di chiusura

Allegare all'offerta: output di `composer audit --locked`, output `curl -sI` degli
header, screenshot della configurazione cookie. Senza queste tre evidenze gli AC 1 e 6
della story `Modules/Xot/docs/stories/issue-76-security-hardening.story.md` restano
«parziali» per costruzione, non per difetto del codice.
