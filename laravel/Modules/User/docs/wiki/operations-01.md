# operations-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/security-hardening-runbook.md`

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


---

## Fonte: `docs/wiki/troubleshooting/git-merge-conflict-inventory.md`

---
title: "Git — inventario conflitti merge (User)"
type: troubleshooting
module: User
tags: [git, merge, conflict, user]
created: 2026-04-28
updated: 2026-11-16
qmd: "git merge conflict markers User docs inventory rebase"
related:
  - "./filament-user-creation-pty-error.md"
  - "./git-merge-conflict-inventory-1.md"
  - "./git-push-lfs-missing-objects.md"
  - "./phpstan-module-analysis-memory.md"
  - "./phpstan-widget-property-types.md"
  - "./spatie-permission-team-model-not-configured.md"
  - "./git-merge-conflict-inventory-stato-rinominato.md"
  - "./phpstan-widget-property-types-stato-rinominato.md"
  - "../../bmad/stories/phpstan-conflict-markers-bootstrap.story.md"
  - "../../bmad/stories/committed-conflict-markers.story.md"
status: draft
---

# Git — inventario conflitti merge (User)

## Stato 2026-11-16

- Marker PHP User risolti (bootstrap `UserServiceProvider` + BaseUser/BaseTenant/Socialite/UserForm):
  [phpstan-conflict-markers-bootstrap](../../bmad/stories/phpstan-conflict-markers-bootstrap.story.md).
- Scan marker su `*.php` / `*.blade.php` → **NONE**.
- Aggiorna (non sostituisce) lo storico 2026-07; link da story BMAD e `git-conflicts-resolution.md`.

## Stato 2026-07-08

- **Rebase abortito** su `dev` (328 pick, 623 file `AA`) — causa: tentativo rebase sopra `laraxot/dev` con storico LFS corrotto.
- Dopo `git rebase --abort`: **0** marcatori di inizio conflitto nei `.md` tracciati (`git grep`).
- Push risolto con squash → [git-push-lfs-missing-objects](domain-13.md#git-push-lfs-missing-objects-0ef55ad319).

## Inventario storico (2026-04-28)

File con marker (da risolvere forward-only se riappaiono):

- `docs/archive/historical/volt-folio-logout-error.md`
- `docs/archive/historical/volt-folio-logout.md`
- `docs/phpstan-fixes-roadmap.md`
- `docs/volt-folio-logout-error.md`
- `docs/wiki/README.md`

## Note operative

- Rigenerare lista: `git grep -l '^(<{7})' -- '*.md' 'docs/'`
- Non risolvere in parallelo senza lock; preferire wiki canonico `docs/wiki/` rispetto a duplicati root `docs/*.md`.
- Task dedicato marker doc: `docs/tasks/fix-doc-merge-markers.md`


---

<!-- Contenuto unito da git-merge-conflict-inventory-.md (rimozione date dai nomi file, issue #64) -->

<!-- recovery from broken basename `git-merge-conflict-inventory-.md` after docs-guardian mass rename -->

Stub: il contenuto utile resta nei path datati ripristinati da HEAD. Questo file evita nomi `*-.md`.



---

<!-- Contenuto unito da git-merge-conflict-inventory-28.md (rimozione date dai nomi file, issue #64) -->

# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/User
- Files with conflict markers: 5

## Files

- docs/archive/historical/volt-folio-logout-error.md
- docs/archive/historical/volt-folio-logout.md
- docs/phpstan-fixes-roadmap.md
- docs/volt-folio-logout-error.md
- docs/wiki/README.md

## Notes

- Inventory generated from `rg -l "^(<{7}|={7}|>{7})"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.
