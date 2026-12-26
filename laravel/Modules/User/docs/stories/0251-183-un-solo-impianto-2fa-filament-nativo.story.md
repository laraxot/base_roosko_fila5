---
document_type: story
updated: 2026-12-16
title: "Un solo impianto 2FA nel modulo User: l'MFA nativa di Filament 5; l'altro e' superato, non cancellato"
status: review
date: 2026-12-11
module: User
epic: docs/planning-artifacts/epics/epic-module-quaeris-open-issues.md
related:
  - ../../../Xot/docs/adr/0047-mfa-mode-per-domain.md
  - ../../../Xot/docs/adr/0080-mfa-challenge-on-every-panel-entry.md
  - ../../../../Quaeris/docs/gara/gestione-account.md
  - ../../../../../docs/planning-artifacts/triage-issue-module-quaeris/verifica-auth.md
issues: [117]
qmd: "bmad story MADR 2FA MFA Filament AppAuthentication TwoFactorAuthenticatableContract deprecated two_factor_secret colonne compatibilita impianto"
---

# Un solo impianto 2FA nel modulo User: l'MFA nativa di Filament 5; l'altro e' superato, non cancellato

Issue: [laraxot/module_quaeris_fila5#117](https://github.com/laraxot/module_quaeris_fila5/issues/117) (REQ-02 del capitolato:
«L'accesso alla piattaforma dovra' essere protetto mediante autenticazione a piu' fattori (MFA)»).

Fase BMAD: Solutioning + Implementation (decisione gia' presa nel codice, qui scritta e resa sorvegliata).

## Context and Problem Statement

Nel modulo User convivevano due impianti 2FA. L'impianto 1 (colonne `two_factor_secret|recovery_codes|confirmed_at`, le interfacce
`TwoFactorAuthenticatableContract` e `TwoFactorAuthenticationProvider`, gli eventi `TwoFactorAuthentication*`) non ha
implementazioni e non c'e' Fortify. L'impianto 2 e' l'MFA nativa di Filament 5, e su questo ramo e' **gia' attivo**:
`BaseUser` implementa `HasAppAuthentication` e `HasAppAuthenticationRecovery`; la modalita' si sceglie per dominio
(`XotData::$multi_factor_authentication`, ADR Xot 0047, default `Required`) e `ApplyMultiFactorAuthenticationToPanelAction`
la applica a ogni pannello con `AppAuthentication::make()->recoverable()`; il Quaeris la dichiara pure nel proprio
`AdminPanelProvider`; la migrazione additiva `2026_12_03_200000_add_app_authentication_columns_to_users_table.php` aggiunge
`app_authentication_secret` e `app_authentication_recovery_codes` con `hasColumn`; `EnsureMultiFactorChallengePassedMiddleware`
(ADR 0049) chiude le sessioni che non hanno passato il codice. Cosa resta del corpo dell'issue: l'impianto 1 e' ancora nel
codice e confonde chi cerca «dov'e' la 2FA», la scelta sulle colonne `two_factor_*` non e' scritta, e manca la prova che
«senza secondo fattore non si entra» e «con un codice di recupero si entra».

Domanda: come si lascia **un solo** impianto senza rompere i progetti che condividono il modulo User?

## Decision Drivers

- Il modulo User e' condiviso con altri progetti (`base_restaurant_fila5` e altri): niente cancellazioni di classi o file, nessun
  cambio di comportamento di default (`MEMORY`: ADR no-orphan-delete; `TwoFactorServiceTest` scrive ancora le colonne `two_factor_*`).
- Un terzo impianto «per accendere la 2FA» e' il modo piu' rapido per averne tre morti: serve una guardia, non solo un commento.
- Mai rimuovere colonne di dati (regola migrazioni: solo aggiunte idempotenti).
- Verificare sul sorgente di Filament, non a memoria (`vendor/filament/filament/src/Auth/MultiFactor/App`).

## Considered Options

- Cancellare le due interfacce, gli eventi e le colonne `two_factor_*` (corpo originale dell'issue).
- Marcare l'impianto 1 `@deprecated` + superseded, tenere colonne e interfacce, sorvegliare con un test che nessuno lo riattivi.
- Introdurre una chiave di config «spenta di default» per accendere l'MFA nativa.
- Non fare niente (l'MFA funziona).

## Decision Outcome

Chosen option: "impianto 1 `@deprecated` e superseded, non cancellato; guardia contro la sua riattivazione", because
rispetta il vincolo del modulo condiviso e chiude la confusione senza toccare dati ne' comportamento.

La terza opzione (chiave spenta di default) e' **scartata perche' superata dai fatti**: l'MFA nativa e' gia' accesa e
obbligatoria per default, con la chiave per dominio che esiste (ADR 0047). Spegnerla di default sarebbe un arretramento
di sicurezza, non una cautela.

Fatto in questa story:

- `TwoFactorAuthenticatableContract` e `TwoFactorAuthenticationProvider`: `@deprecated` con rimando a `HasAppAuthentication` /
  `AppAuthentication`. Non cancellate.
- `multi_factor_authentication => 'required'` scritto **esplicitamente** in `config/local/quaeris/xra.php` e
  `config/it/quaeris/xra.php` (prima dipendeva dal solo default di Xot, rilievo del 2026-12-11 su #117). Comportamento invariato
  (`Required` era gia' il default).
- Guardia `CanonicalMfaSystemTest` (nessun database): nessuna classe di `Modules/*/app` implementa o estende le due interfacce
  superate; le interfacce portano `@deprecated`; i due `xra.php` di Quaeris dichiarano `required`.
- `EnsureMultiFactorChallengePassedMiddlewareTest` (Xot): sessione non verificata di un utente con MFA attiva = logout e
  `AuthenticationException` verso il login del pannello; sessione segnata = passa; utente senza MFA = segnato e passa.
- `MfaRecoveryCodeTest` (User, su database): un codice di recupero valido vale una volta sola, uno sbagliato non consuma quelli
  buoni, i codici sono salvati come hash.

### Decisione provvisoria (ribaltabile)

- **Colonne `two_factor_*`**: restano come **colonne di compatibilita'**, non lette ne' scritte dal codice di produzione (solo
  `$hidden` e PHPDoc di `BaseUser`/`User`, e `TwoFactorServiceTest`); si documenta il perche' qui. Nessuna rimozione.
  Ribalta: il proprietario del modulo User, con una migrazione additiva che le elimini dopo aver migrato `TwoFactorServiceTest` e
  gli eventi `TwoFactorAuthentication*`.
- **Cancellazione delle due interfacce**: **non fatta**. E' la voce dell'issue che resta aperta, e dipende dal proprietario di User.
- **MFA e SSO**: il login SSO passa dal middleware `EnsureMultiFactorChallengePassedMiddleware`, quindi il secondo fattore
  locale vale anche per chi entra con SSO; un'esenzione per IdP (che il gestore ha gia' un suo MFA) e' scelta di #106 e si fa
  nel middleware, non nel callback. Vedi story User 185 (#84).

### Consequences

- Good, because la domanda «dov'e' la 2FA?» ha una sola risposta scritta e verificata da un test.
- Good, because la scelta del dominio e' esplicita e un cambio di default di Xot non la sposta in silenzio.
- Bad, because il codice morto (due interfacce, eventi, enum `TwoFactorStatus` ancora usato da `GetTwoFactorStatusAction`) resta
  finche' il proprietario di User non decide.
- Neutral, because `EnableAppAuthenticationAction`, `ResetMultiFactorCommand` e la pagina profilo (#118) sono invariati.

### Confirmation

- `php -l`, Pint `--test` e PHPStan (coda flock) puliti sui cinque file toccati; uno script in memoria
  (`storage/scratch-lane-j/mfa-guard.php`, non committato) ripete la scansione: 3576 file, 0 dichiaranti, controprova sintetica
  positiva, entrambi gli `xra.php` = `required`, entrambe le interfacce `@deprecated`. Exit 0.
- **Pest non eseguito** (nessun Pest senza via libera; il file d'ambiente dei test non c'e' su questa macchina). I tre file di test
  sono scritti e analizzati, non provati. `MfaRecoveryCodeTest` richiede il database (transazione e `lockForUpdate` nel
  `verifyRecoveryCode()` di Filament): non ha una versione in memoria.

## Acceptance Criteria

- [x] Decidere l'impianto e scriverlo: MFA nativa di Filament 5 (questa story + ADR Xot 0047/0049).
- [x] `User` implementa `HasAppAuthentication` e `HasAppAuthenticationRecovery`; migrazione additiva e idempotente
      (`hasColumn`): gia' su questo ramo, verificato per lettura.
- [ ] Cancellare le due interfacce: **non fatto per decisione** (modulo condiviso); marcate `@deprecated` e sorvegliate.
- [x] Decidere sulle colonne `two_factor_*`: colonne di compatibilita', documentato sopra, nessuna rimozione.
- [x] `multiFactorAuthentication([...])` sul pannello Quaeris con secondo fattore obbligatorio: presente
      (`AdminPanelProvider`, `AdminPanelAuthTest`) e ora dichiarato anche nei due `xra.php`.
- [ ] Test Pest «accesso senza secondo fattore bloccato» e «accesso con codice di recupero»: **scritti, non eseguiti**.
- [ ] Collaudo runtime enrollment -> challenge -> recovery sul database di destinazione: non fatto (serve un ambiente).
- [ ] Migrazione applicata a tutti i database: non verificabile da qui.
- [ ] Sprint key `User/183-un-solo-impianto-2fa` in `docs/sprint-status.yaml`: lo aggiorna il coordinatore.

## Esito

Fatto-parziale. Pest non eseguito; PHPStan e Pint verdi. L'issue **non e' chiudibile** finche' il proprietario di User non decide
sulla cancellazione delle interfacce e non c'e' un collaudo con database.
