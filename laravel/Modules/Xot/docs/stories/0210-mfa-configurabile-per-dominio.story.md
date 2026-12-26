---
document_type: story
updated: 2026-12-16
title: "MFA dei pannelli Filament configurabile per dominio (xra.php): PTVX la spegne, gli altri progetti restano obbligatori"
status: done
date: 2026-12-02
module: Xot
epic: auth/security
related:
  - ../adr/0047-mfa-mode-per-domain.md
  - ./0091-merge-conflict-markers-committed-bonifica.story.md
  - ../../../User/docs/stories/0001-merge-laraxot-dev-tenant-scope-policy.story.md
qmd: "multi factor authentication mfa due fattori set-up redirect XotBasePanelProvider isRequired xra.php XotData dominio config local ptvx disabled optional required AppAuthentication"
---

# MFA dei pannelli Filament configurabile per dominio

## Context and Problem Statement

Dal 2026-12-01 (upstream `laraxot/dev`, commit 2527c37a0) `XotBasePanelProvider::panel()` chiama
`->multiFactorAuthentication([AppAuthentication::make()->recoverable()], isRequired: true)` per **ogni** pannello di
**ogni** progetto che usa Xot. In PTVX il primo accesso a qualunque pannello finisce su
`/progressioni/admin/multi-factor-authentication/set-up` ("Configura l'autenticazione a due fattori"): l'utente
(dipendente PA, accesso interno) non puo' lavorare senza un'app TOTP, che in questo dominio non e' prevista.
Per un altro progetto la stessa riga e' un controllo di sicurezza P0 (story 0091). Come fare in modo che ogni dominio
scelga, senza toccare il codice condiviso a ogni progetto?

## Decision Drivers

- Xot e' condiviso: il comportamento di default non puo' indebolirsi per chi lo ha voluto obbligatorio.
- La scelta e' del **dominio** (`laravel/config/local/<dominio>/`), non del codice: utente ha chiesto di usare un file esistente.
- KISS/DRY: un solo punto (il pannello base) e una sola chiave.
- Tipi espliciti, niente stringhe magiche sparse; PHPStan max.

## Considered Options

1. Togliere la riga da `XotBasePanelProvider` (rompe la sicurezza degli altri progetti).
2. Override di `panel()` nei PanelProvider PTVX (duplicazione in ogni modulo, si perde al prossimo pannello).
3. Chiave booleana `mfa_required` in `xra.php` (non distingue "spenta" da "facoltativa").
4. **Modalita' di dominio `multi_factor_authentication` = `disabled | optional | required` in `xra.php`, letta da `XotData` come enum e applicata al pannello da una Action** (scelta).

## Decision Outcome

Chosen: **opzione 4**.

- `Modules\Xot\Enums\MultiFactorAuthenticationModeEnum` (string-backed): `Disabled`, `Optional`, `Required`.
- `XotData::$multi_factor_authentication` con default `Required` (comportamento upstream invariato per gli altri domini).
- `Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction`: `Disabled` → nessun provider (niente set-up,
  niente challenge); `Optional` → provider senza obbligo; `Required` → provider + `isRequired: true`.
  Stesso schema di `ApplyMetatagToPanelAction`.
- `XotBasePanelProvider::panel()` chiama la Action al posto della riga fissa.
- `laravel/config/local/ptvx/xra.php` (file esistente, config di dominio letta da `XotData`): `'multi_factor_authentication' => 'disabled'`.
- File: `Modules/Xot/app/Enums/MultiFactorAuthenticationModeEnum.php`, `Modules/Xot/app/Actions/Panel/ApplyMultiFactorAuthenticationToPanelAction.php`,
  `Modules/Xot/app/Datas/XotData.php`, `Modules/Xot/app/Providers/Filament/XotBasePanelProvider.php`, test `Modules/Xot/tests/Unit/Actions/Panel/ApplyMultiFactorAuthenticationToPanelActionTest.php`.

### Consequences

- Good, because ogni dominio sceglie in `xra.php`; gli altri progetti non cambiano.
- Good, because `BaseUser` continua a implementare `HasAppAuthentication*`: riattivare l'MFA e' una riga di config.
- Bad, because `optional` serve solo se il pannello offre una pagina profilo dove attivarla (oggi `->profile()` e' commentato).

### Confirmation

- Pest `Modules/Xot/tests/Unit/Actions/Panel/ApplyMultiFactorAuthenticationToPanelActionTest.php` (tre modalita', senza DB).
- PHPStan `Modules/Xot`.
- Manuale: `GET /progressioni/admin` dopo login non redirige piu' a `.../multi-factor-authentication/set-up`.

## Acceptance Criteria

- [x] In PTVX nessun pannello richiede o propone il set-up MFA.
- [x] Senza la chiave in `xra.php` il comportamento resta `required`.
- [x] Valore non valido in `xra.php` → errore chiaro al boot, non un silenzioso "spento".
- [x] Sprint key `Xot/0182-mfa-configurabile-per-dominio` aggiornata in `docs/sprint-status.yaml`

## Esito

- Pest `ApplyMultiFactorAuthenticationToPanelActionTest`: 6 passed (11 assertions), senza DB.
- PHPStan sui 5 file toccati: [OK] No errors. Pint applicato.
- Runtime PTVX: `XotData::make()->multi_factor_authentication` = `disabled`; pannello `progressioni::admin`
  `hasMultiFactorAuthentication()` = false, `isMultiFactorAuthenticationRequired()` = false;
  `route:list --path=multi-factor` → nessuna rotta.
- Valore errato (`'off'`) → `Spatie\LaravelData\Exceptions\CannotCastEnum` al boot.
- `PackagesHaveContractsAndAdrTest`: nessun problema su `Xot/docs/adr`.
- Verifica indipendente (opencode, 2026-12-02): Pest 6 passed / 11 assertions; `route:list --path=multi-factor` vuoto; issue laraxot/module_user_fila5#123 chiusa.

## Aggiornamento 2026-12-04: base_trade_fila5

- Segnalazione: su `http://192.168.1.40:8000/trade/admin` si finiva su `multi-factor-authentication/set-up`.
- Cause: `config/local/trade/xra.php` senza la chiave (vale `required`); migrazione delle colonne 2FA non applicata.
- Scritta la chiave (`optional`) il sito andava in 500: la stringa non veniva convertita nell'enum perche' `make()`
  gira prima dei cast globali di laravel-data. Aggiunto `#[WithCast(EnumCast::class)]`.
- Applicate in avanti, additive: `2026_12_02_000001_add_otp_expires_at_to_users_table`,
  `2026_12_03_200000_add_app_authentication_columns_to_users_table`.
- Verifica: login 200, `multi-factor-authentication/set-up` 404, `/trade/admin` 302 al login; Pest sui test 2FA verdi,
  piu' `XotDataMultiFactorModeTest` (la stessa condizione senza cast riproduce l'errore).
- Non verificato: la sezione 2FA nella pagina profilo vista da un utente collegato.
