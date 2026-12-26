---
title: "Pagina profilo e MFA: superficie di iscrizione disponibile"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/118
status: in-progress
date: 2026-12-11
owner_module: Xot
requirements:
  - REQ-02
  - REQ-36
---

# Issue #118 — Pagina profilo e MFA

## Contesto

REQ-02 richiede MFA. In Filament 5 l'iscrizione al secondo fattore (App authentication, codici
di recupero) sta sulla pagina profilo. Oggi `->profile()` è disattivato in
`XotBasePanelProvider` (classe base di tutti i pannelli).

**STATO RILEVATO (2026-12-11):**
- `XotBasePanelProvider.php:106`: `->profile(EditProfile::class, isSimple: false)` — **LIVE**
- `Modules/User/.../EditProfile.php`: extends `XotBaseEditProfile`, forma con account + MFA section
- `Modules/Quaeris/.../AdminPanelProvider.php:29-31`: `multiFactorAuthentication([AppAuthentication::make()->recoverable()], isRequired: true)`
- `XotBaseMainPanelProvider`: `->profile(null, true)` — **ancora presente ma NON esteso da nessuno**

Quindi per Quaeris la superficie esiste già. Resta:
1. Decidere destino `XotBaseMainPanelProvider` (shared-file — proposta)
2. Procedura dispositivo perso (doc — qui sotto creato)
3. Test Pest sulla rotta profilo Quaeris (non esiste)
4. Disposizione delle altre 3 pagine profilo (`XotBaseEditProfile`, `MyProfilePage`, `Gdpr EditProfile`)

## Decisione

**Pagina profilo canonica**: `Modules\User\Filament\Pages\Auth\EditProfile` (vibe check: usa
`XotBaseEditProfile` → Filament `EditProfile`; password rule del progetto; MFA section personalizzata
con stato abilitata/obbligatoria).

Le altre 3 pagine NON vengono cancellate in questo batch:
- `XotBaseEditProfile`: base astratta, è corretta come astrazione per i moduli — **tenere**
- `MyProfilePage`: pagina custom per panel admin principale (`XotBaseMainPanelProvider`) — vedi proposta
- `Gdpr EditProfile`: profilo con consenso GDPR — **fuori scope**, resta per pannello Gdpr

**`XotBaseMainPanelProvider`**: non modificare ora (shared-file). Proposta in SHARED-FILE PROPOSALS:
deprecare con `@deprecated` e policy di rimozione dopo verifica nessun pannello root lo usi in
produzione. Alternativa: documentare come "panel admin root per app host".

## Implementazione

**File creati:**
- `/mnt/nas07/var/www/_bases/base_quaeris_fila5/laravel/Modules/Xot/docs/procedura-dispositivo-perso-mfa.md` — procedura operativa
- `/mnt/nas07/var/www/_bases/base_quaeris_fila5/laravel/Modules/Quaeris/tests/Feature/Filament/Issue118ProfileRouteTest.php` — test Pest rotta profilo

**File NON modificati (shared-file proibiti):**
- `XotBasePanelProvider.php` — già corretto (`EditProfile::class, isSimple: false`)
- `XotBaseMainPanelProvider.php` — proposta sotto

## Procedura dispositivo perso

Vedi `Modules/Xot/docs/procedura-dispositivo-perso-mfa.md`.

Sintesi:
1. Utente contatta supporto (canale fuori banda: email/telefono registrati)
2. Supporto verifica identità (2 domande dal profilo + prova di possesso email)
3. Admin disabilita MFA per l'utente (`multi_factor_authentication` → disabled per dominio, o reset provider)
4. Utente si ri-iscrive da pagina profilo con nuovo dispositivo
5. SLA: 4 ore lavorative

## Verifica

**Per integrazione centrale:**
```bash
# 1. Test rotta profilo Quaeris (se app presente)
vendor/bin/pest Modules/Quaeris/tests/Feature/Filament/Issue118ProfileRouteTest.php

# 2. Verifica manuale browser
# Login Quaeris → menu utente → "Il mio profilo" → sezione MFA visibile →
# "Abilita app di autenticazione" → QR code + codici di recupero

# 3. php -l
php -l laravel/Modules/Xot/docs/procedura-dispositivo-perso-mfa.md  # n/a (md)
php -l laravel/Modules/Quaeris/tests/Feature/Filament/Issue118ProfileRouteTest.php
```

## Blocco residuo

- **Decision-needed**: `XotBaseMainPanelProvider` — decisione rimozione vs documentazione come panel root. Proposta in report.
- **Test non eseguito**: nessun Pest/artisan con DB consentito in questo batch. Test scritto, va lanciato in integrazione.

## Decisioni assunte

- Pagina profilo canonica: `User\EditProfile` (già collegata in `XotBasePanelProvider:106`)
- `XotBaseEditProfile`: tenere (base astratta corretta)
- Procedura dispositivo perso: documentata ora, prima dell'attivazione forzata MFA su tutti i pannelli
