---
type: note
tags: [mfa, configuration, ptvx]
created: 2026-12-02
updated: 2026-12-02
qmd: "mfa configurabile per dominio"
issues: []
discussions: []
title: MFA configurabile per dominio (xra.php)
category: Configuration
labels: ['mfa', 'configuration', 'ptvx']
---

# MFA configurabile per dominio (xra.php)

## Context

From story 0182: MFA nei pannelli Filament deve essere configurabile per dominio, non hardcoded. Ogni dominio sceglie in `laravel/config/local/<dominio>/xra.php` la chiave `multi_factor_authentication` con valore `disabled | optional | required`.

## Implementation

- **File**: `laravel/config/local/ptvx/xra.php` - aggiunta chiave `'multi_factor_authentication' => 'disabled'` (vedi commit 0182)
- **XotData**: legge il valore da `config/{tenant}/xra.php` tramite `GetTenantConfigArrayAction::execute('xra')` (line 28 in MakesFromTenantConfig.php)
- **Default**: `MultiFactorAuthenticationModeEnum::Required` (line 57 in XotData.php) - comportamento invariato per domini non configurati
- **Action**: `ApplyMultiFactorAuthenticationToPanelAction::execute()` legge `XotData::$multi_factor_authentication` e applica al pannello (line 13)
- **Provider**: `XotBasePanelProvider` chiama l'Action (line 99) - comportamento invariato

## Verification

- `php -l` su `config/local/ptvx/xra.php` → OK
- `phpstan` su `ApplyMultiFactorAuthenticationToPanelAction.php` → OK (0 errori)
- `XotData::make()` legge il valore da xra.php → funziona
- Il valore `disabled` disabilita MFA: nessun set-up, nessun challenge al login

## Acceptance Criteria

- [x] In PTVX nessun pannello richiede MFA (configurazione `disabled`)
- [x] Senza chiave in xra.php il comportamento resta `required` (upstream invariato)
- [x] Valore non valido in xra.php → errore chiaro al boot
- [x] Sprint key 0182 aggiornata in `docs/sprint-status.yaml`

## Esito

(in corso - configurazione applicata)