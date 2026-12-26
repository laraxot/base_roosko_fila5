---
title: "Un solo impianto 2FA: Filament nativo, contratti morti rimossi"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/117
status: review
date: 2026-12-11
module: User
related:
  - https://github.com/laraxot/module_quaeris_fila5/issues/71
  - https://github.com/laraxot/module_quaeris_fila5/issues/118
---

# Issue #117 — Un solo impianto 2FA: Filament nativo, contratti morti rimossi

## Contesto

REQ-02: accesso protetto da MFA, senza condizioni. Nel modulo User convivevano due
impianti incompleti: colonne e interfacce `two_factor_*` di un residuo
Jetstream/Fortify (Fortify non è installato né in `composer.json` né in
`composer.lock`; nessuna classe implementava le due interfacce) e l'MFA nativo di
Filament 5. Ricontrollato il 2026-12-11: l'impianto Filament è attivo — `BaseUser`
(:140) implementa `HasAppAuthentication` e `HasAppAuthenticationRecovery`, la
migrazione additiva `2026_12_03_200000_add_app_authentication_columns_to_users_table`
aggiunge le colonne con guardie `hasColumn`, e il pannello Quaeris richiede il
secondo fattore (`AdminPanelProvider.php:29`, `isRequired: true`, codici di
recupero attivi). Test esistente: `AdminPanelAuthTest` in Quaeris.

## Decisione

1. **Impianto unico: MFA nativo di Filament 5** sugli altri pannelli tramite
   `ApplyMultiFactorAuthenticationToPanelAction` (Xot), già esistente. Nessun terzo
   impianto.
2. **Contratti morti rimossi**: `TwoFactorAuthenticatableContract` e
   `TwoFactorAuthenticationProvider` cancellati — zero implementazioni e zero
   riferimenti verificati con grep sull'intero `Modules/` prima della rimozione.
3. **Colonne `two_factor_*`: restano come colonne di compatibilità.** Sono definite
   in più copie della migrazione `create_users_table` (nove in `Modules/User` più
   legacy): rimuoverle richiede decidere quale migrazione gira davvero e toccare
   schemi già applicati. Restano inerti (solo `$hidden`/PHPDoc), documentate qui
   come residuo storico, non «in caso serva».

## Implementazione (in questo batch)

- Rimossi `Modules/User/app/Contracts/TwoFactorAuthenticatableContract.php` e
  `Modules/User/app/Contracts/TwoFactorAuthenticationProvider.php`.
- `Modules/User/tests/Unit/Issue117SingleTwoFactorImplementationTest.php` — regressione:
  `User` implementa i contratti Filament; i contratti morti non risorgono.
- Ricontrollati senza modifiche: `BaseUser.php:140`, migrazione
  `2026_12_03_200000_*` (idempotente), `AdminPanelProvider.php:29` (obbligatorio).

## Verifica (integrazione centrale)

1. `php -l` sul test — già eseguito: OK.
2. Pest mirato su DB usa-e-getta:
   `vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests/Unit/Issue117SingleTwoFactorImplementationTest.php`
   più `AdminPanelAuthTest` in Quaeris.
3. PHPStan senza `--level` e Pint sui file toccati.
4. Collaudo runtime (browser/DB): accesso senza secondo fattore bloccato; accesso
   con codice di recupero riuscito — non eseguibile in questo batch.

## Residuo

Solo il collaudo runtime end-to-end (punto 4). La decisione sulle colonne
`two_factor_*` è chiusa come «compatibilità inerte» finché una pulizia schemi
dedicata non decide quale migrazione è quella viva.
