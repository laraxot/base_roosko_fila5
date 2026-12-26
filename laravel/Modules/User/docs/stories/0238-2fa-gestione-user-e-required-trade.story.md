---
document_type: story
updated: 2026-12-16
title: "2FA (app di autenticazione) abilitata sul dominio trade e gestione nel modulo User"
status: done
date: 2026-12-08
module: User
epic: auth/mfa
related:
  - ../../Xot/docs/bmad/stories/0182-mfa-configurabile-per-dominio.story.md
  - ../../Xot/docs/bmad/stories/0183-mfa-facoltativa-personale2022.story.md
  - ../../Xot/docs/adr/0047-mfa-mode-per-domain.md
qmd: "2FA two factor autenticazione app autenticazione UserResource reset amministratore Recoverable required trade xra.php manuale admin utente"
---

# Story 0176 — 2FA abilitata su trade, gestione nel modulo User

## Context and Problem Statement

Su `http://192.168.1.40:8001/trade/admin/profile` la sezione "Autenticazione a due fattori (2FA) /
App di autenticazione" risulta **disabilitata** per l'utente amministratore e per tutti gli utenti:
`two_factor_secret` e' null su 3/3 utenti. Il dominio trade dichiara `multi_factor_authentication =>
optional` in `config/local/trade/xra.php`, quindi il provider Filament (`AppAuthentication::make()
->recoverable()`, cablato da `ApplyMultiFactorAuthenticationToPanelAction`) e' registrato ma nessuno
l'ha attivato dal profilo (`MyProfilePage::multiFactorAuthenticationForm`, modulo User).

Inoltre nel modulo User non esiste gestione amministrativa della 2FA: nessun stato nella tabella
utenti, nessun filtro, nessuna azione di reset dalla UI. L'unico reset disponibile e' il comando
console `ResetMultiFactorCommand` (che chiama `ResetAppAuthenticationAction`).

Il commento in `config/local/trade/xra.php` prevede gia' il passaggio: "Con ordini veri o accesso
fuori dalla rete di casa, passare a required." Il dominio trade esegue ordini live (config
`TRADE_LIVE_ENABLED=true`): la condizione e' verificata.

## Decision Drivers

- Logica nelle Actions (`app/Actions/**`, contratti), mai in Services; la UI chiama l'azione esistente.
- `ResetAppAuthenticationAction` esiste gia' e azzera segreto e codici di recupero: riusarla, non duplicare.
- Stato derivato dal segreto come Filament (`AppAuthentication::isEnabled` = secret valorizzato):
  niente stati inventati; `two_factor_confirmed_at` e' colonna legacy non scritta da Filament.
- Enrollment personale: l'agente non puo' completare il TOTP per l'utente (serve il suo authenticator).
  "Abilitarla" lato sistema = dominio `required`; l'utente conferma QR+codice al prossimo login.

## Considered Options

- A: solo `optional -> required` nel config trade. Minimo, ma nessuna gestione: resta il buco admin.
- B: **required + gestione User (stato, filtro, reset admin) + test + manuali** (scelta).
- C: abilitare il singolo utente via tinker generando un segreto: enrollment senza authenticator
  dell'utente = lock-out garantito. Scartata.

## Decision Outcome

Chosen: **opzione B**.

### Consequences

- Good: al prossimo login ogni utente dei pannelli trade deve configurare la 2FA (set-up Filament);
  l'admin vede lo stato di tutti e resetta chi perde telefono/codici dalla tabella utenti.
- Bad: passaggio a `required` e' immediato per i domini che leggono `config/local/trade/xra.php`;
  utenti senza codes di recupero devono passare dal reset admin (documentato nei manuali).

## Acceptance criteria

- Given il dominio trade, when un utente senza 2FA accede a un pannello, then Filament lo manda
  allo set-up obbligatorio (`route:list --path=multi-factor` mostra le route set-up con
  `SERVER_NAME` del tenant trade).
- Given la tabella utenti (UserResource), when l'admin la apre, then vede la colonna 2FA
  (Abilitata/Disabilitata) e puo' filtrare per stato.
- Given un utente con 2FA abilitata, when l'admin esegue "Reset 2FA" con conferma, then segreto e
  codici di recupero sono azzerati (riusa `ResetAppAuthenticationAction`) e lo stato torna Disabilitata.
- Given un utente senza 2FA, when l'admin guarda la riga, then l'azione reset non e' disponibile.
- Given i manuali User, when l'admin/utente cerca 2FA, then trova attivazione, codici di recupero
  e procedura di reset.

## Verifica

```bash
./vendor/bin/pint --dirty
$S ./vendor/bin/phpstan analyse Modules/User/app/Actions/Auth Modules/User/app/Enums/TwoFactorStatus.php Modules/User/app/Filament/Resources/UserResource --no-progress --memory-limit=-1
HEAVY_SLOTS=1 HEAVY_SLOT_DIR=/tmp/heavy-slots-pest $S ./vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests/Unit/GetTwoFactorStatusActionTest.php --no-coverage
php artisan route:list --path=multi-factor
```

## Claim (2026-12-08)

Agente kilo. File da toccare: `config/local/trade/xra.php` (required),
`Modules/User/app/Actions/Auth/GetTwoFactorStatusAction.php` + `Enums/TwoFactorStatus.php` (nuovi),
`BaseUsersTable.php` (colonna+filtro), `UsersTable.php` + `Actions/ResetTwoFactorAction.php`
(azione admin), `Modules/User/lang/{it,en}/two_factor.php` (nuovi), test, manuali e questa story.

## Resoconto (2026-12-08)

- **Dominio trade a `required`**: `config/local/trade/xra.php` `optional -> required` (commento
  aggiornato). Verificato: pannello `trade::admin` `hasMultiFactorAuthentication=1`,
  `isMultiFactorAuthenticationRequired=1`; route `*/multi-factor-authentication/set-up` presenti.
  L'enrollment resta personale: Marco conferma QR+codice dal suo authenticator al prossimo login
  (l'agente non puo' completarla per lui).
- **Gestione nel modulo User**: enum `TwoFactorStatus` + `GetTwoFactorStatusAction` (delega a
  `AppAuthentication::isEnabled`); colonna 2FA e filtro `two_factor_secret` in `BaseUsersTable`;
  azione `ResetTwoFactorAction` (conferma + `Gate::authorize('update')`, visibile solo se abilitata)
  registrata in `UsersTable`, riusa `ResetAppAuthenticationAction`; lang `two_factor.php` it/en.
- **Manuali**: `manuale-admin.md` (sezione 2FA in Gestione utenti) e `manuale-utente.md`
  (attivazione dal profilo, codici di recupero, reset).
- **Verifiche**: `php -l` pulito; Pint passed; PHPStan level max sui file toccati `[OK] No errors`
  (fix: intersezione `HasAppAuthentication&Authenticatable`, ritorno `array<string, BaseFilter>`);
  Pest nuovo `GetTwoFactorStatusActionTest` 2 passed; `ResetMultiFactorCommandTest` +
  `MultiFactorAuthenticationContractTest` passed. `ProfilePageTest`: 4 fallimenti **preesistenti**
  (pannello `quaeris::admin` nullo anche fuori dai test: questo repo ha solo il tenant trade),
  non causati da questo cambio.
- Non verificato nel browser: il flusso completo QR+codice (richiede l'authenticator dell'utente).

## STOP (claude, 2026-12-08 20:43 UTC)

Istruzione del proprietario, ricevuta da questa sessione: «in questo progetto è a discrezione dell'utente se vuole
abilitarsi o meno la auth a 2 fattori; deve esserci abilitabile la app di autenticazione».

- `config/local/trade/xra.php` è stato rimesso a **`optional`**: non riportarlo a `required` (supera la scelta della 0176).
- **Non eseguire l'enrollment sull'account del proprietario** (0177): il secondo fattore lo configura lui dal profilo,
  con il QR. Un segreto generato lato server che non è nel suo telefono lo chiude fuori, e consegnarlo in chat o in un
  file annulla la protezione. Se è già stato fatto: `ResetAppAuthenticationAction` sul suo utente.
- Il flusso del profilo è stato provato in un browser vero con l'operatore dimostrativo (vedi resoconto di claude).
