---
created: 2026-12-03
document_type: story
updated: 2026-12-16
title: "MFA facoltativa sul dominio personale2022 e attivabile dal profilo del pannello principale"
status: done
date: 2026-12-02
module: Xot
epic: auth/mfa
related:
  - 0210-mfa-configurabile-per-dominio.story.md
  - ../adr/0047-mfa-mode-per-domain.md
qmd: "MFA multi factor authentication facoltativa optional personale2022 prov tv local xra.php set-up redirect profilo XotBaseMainPanelProvider dominio"
---

# MFA facoltativa su personale2022

## Context and Problem Statement

Su `personale2022.prov.tv.local` il login porta a `/progressioni/admin/multi-factor-authentication/set-up`.
Il dominio legge `config/local/tv/prov/personale2022/xra.php` (verificato con `GetTenantConfigPathAction`),
che non ha `multi_factor_authentication`, quindi vale il default `required` (story 0182, ADR 0047).
L'utente chiede MFA **facoltativa** e configurabile per dominio.

Facoltativa ha senso solo se l'utente puo' attivarla: la gestione MFA di Filament sta nella pagina profilo, che
esiste solo nel pannello principale `/admin` (`XotBaseMainPanelProvider::profile()`), e quel pannello non applica
la modalita' MFA (non estende `XotBasePanelProvider`). Con la sola config, "optional" = nessuno puo' attivarla.

## Decision Drivers

- Configurazione per dominio nel file esistente `xra.php` (nessun file nuovo).
- Un'unica fonte della modalita' per tutti i pannelli, `XotData::$multi_factor_authentication`.
- Nessun cambio per i domini che non dichiarano la chiave, salvo chiudere il buco di `/admin` (sotto).

## Considered Options

1. Solo `xra.php` = `optional` (MFA non attivabile da nessuna parte).
2. **`xra.php` = `optional` + `ApplyMultiFactorAuthenticationToPanelAction` anche nel pannello principale** (scelta).
3. Aggiungere `->profile()` a ogni pannello modulo (tocca tutti i pannelli, profilo duplicato).

Nota emersa in analisi: il pannello `admin` ha `profile=false` (`->profile(null, true)` non registra pagine); il profilo
reale e' `User\MyProfilePage`, senza gestione MFA. Va quindi aggiunta anche li' (schema `multiFactorAuthenticationForm`,
stesso componente di Filament `SetUpRequiredMultiFactorAuthentication`).

## Decision Outcome

Chosen: **opzione 2**.

### Consequences

- Good, because su personale2022 nessun redirect forzato; chi vuole attiva l'MFA da `/admin/profile` e i pannelli
  modulo la chiedono al login solo a chi l'ha attivata.
- Bad, because sui domini `required` anche `/admin` ora impone il set-up (prima era aggirabile da li'): e' un
  cambio di comportamento, voluto.

### Confirmation

- `SERVER_NAME=personale2022.prov.tv.local php artisan route:list --path=multi-factor`: nessuna route `set-up` obbligata.
- Pest `Modules/Xot/tests/Unit/Actions/Panel/ApplyMultiFactorAuthenticationToPanelActionTest.php` + PHPStan Xot.

## Esito

- `config/local/tv/prov/personale2022/xra.php`: `multi_factor_authentication => optional`.
- `XotBaseMainPanelProvider`: applica `ApplyMultiFactorAuthenticationToPanelAction` (modalita' del dominio).
- `User\MyProfilePage` + `my-profile.blade.php`: sezione "Autenticazione a due fattori (2FA)" quando il pannello ha MFA.
- Verifiche (CLI con `SERVER_NAME`):
  - personale2022: tutti i pannelli `mfa=true required=false`; route `set-up` = 0; profilo renderizzato con la sezione 2FA, utente non modificato.
  - ptvx (`disabled`): profilo senza sezione 2FA.
  - dominio senza chiave (`required`): route `set-up` presenti, ora anche `admin/multi-factor-authentication/set-up` (cambio voluto).
- Pest: `Xot/tests/Unit/Providers/MainPanelMultiFactorAuthenticationTest.php` 3/3, `ApplyMultiFactorAuthenticationToPanelActionTest.php` 6/6. PHPStan ok, Pint ok.
- Non verificato: il flusso completo nel browser (attiva app, scansiona QR, login con codice).

## Verifica indipendente (opencode, 2026-12-02)

- `SERVER_NAME=personale2022.prov.tv.local php artisan tinker`: `mode=optional`, `tenant=local/tv/prov/personale2022`.
- Tutti i pannelli (incluso `progressioni::admin`): `hasMultiFactorAuthentication=1`, `isMultiFactorAuthenticationRequired=0`.
- `php artisan route:list --path=multi-factor`: nessuna route `set-up` → nessun redirect forzato.
- Pest: `MainPanelMultiFactorAuthenticationTest` 3 passed / 6 assertions; `ApplyMultiFactorAuthenticationToPanelActionTest` 6 passed / 11 assertions.
- PHPStan sui 3 file (MainPanelProvider, PanelProvider, Action): `[OK] No errors`; `php -l` OK.
- Commit: config root `18d94af8f5`; provider Xot `156fcc922`.
- Residuo: il flusso browser di attivazione 2FA (QR + codice) non è stato esercitato; la sezione è resa da `MyProfilePage` quando il pannello ha MFA.
