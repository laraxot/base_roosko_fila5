---
title: "GetDomainAllowListAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-12-16
action: "Modules\\User\\Actions\\Socialite\\GetDomainAllowListAction"
qmd: "GetDomainAllowListAction allowlist domini socialite config domain_allowlist login SSO"
---

# GetDomainAllowListAction

Restituisce la lista dei domini ammessi al login SSO: `config('socialite.domain_allowlist')` **piu'** la `domain_whitelist` del provider attivo in `sso_providers` agganciato per solo `name` normalizzato (trim/minuscolo, anche su righe gia' salvate) quando il provider e' noto (#121; `type` e' la categoria e unirebbe le whitelist di gestori diversi). Senza provider noto, unione di tutti i provider attivi (compatibilita' legacy). Codice: `app/Actions/Socialite/GetDomainAllowListAction.php`.

## Input

- Nessuno. Riceve per iniezione `Illuminate\Support\Arr`, usato per `wrap()`.

## Output

- `array<int, string>`: lista indicizzata. Vuota se la config è assente o di tipo non gestito.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-ALLOW-INV-1 | Una stringa diventa lista di un elemento. Prova nel codice: `execute()`, ramo `is_string`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:31`. | — (non dimostrato) |
| SOCIALITE-ALLOW-INV-3 | `hasConfiguredAllowList()` distingue filtro mai scritto da filtro scritto ma effettivamente vuoto (voci invalide/disattivate): il secondo chiude cancello e ruoli, non riapre a ogni dominio (#121, quarto giro). | `SsoProviderAdversarialTest` |
| SOCIALITE-ALLOW-INV-2 | Elementi non scalari né `Stringable` sono scartati; resta una lista indicizzata. Prova nel codice: `execute()`, `array_filter`. Test esistente senza group: `SocialiteUtilityActionsTest.php:39,47`. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna eccezione propria.

## Non fa

- Normalizza ogni voce (config stringa/lista e tabella) con `SsoProvider::normalizeDomain()`: trim, minuscolo, `@` iniziale e punto finale tolti, voci non-dominio scartate, `*` conservata come «tutti i domini».
- Chiamante in produzione: `IsUserAllowedAction`.
