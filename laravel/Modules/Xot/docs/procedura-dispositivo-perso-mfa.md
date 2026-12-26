---
title: "Procedura dispositivo perso — riattivazione MFA"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/118
status: draft
date: 2026-12-11
---

# Procedura dispositivo perso (MFA)

REQ-02 (module_quaeris_fila5#118): l'MFA obbligatoria richiede una procedura scritta per
l'utente che perde il dispositivo. Senza, l'utente resta bloccato fuori dalla piattaforma.

## Quando si applica

- Telefono perso/rubato/sostituito senza migrazione dell'app di autenticazione
- App di autenticazione cancellata/disinstallata
- Codici di recupero esauriti e dispositivo non disponibile

## Procedura

### 1. Segnalazione (fuori banda)

L'utente contatta il supporto tramite un canale **diverso dalla piattaforma**:
- Email di supporto registrata
- Telefono del gestore convenzionato

L'utente NON deve poter riattivare l'MFA da solo senza verifica: un attaccante con la
password non deve poter sbloccare il secondo fattore.

### 2. Verifica identità

Il supporto verifica:
1. Email e telefono registrati sul profilo utente
2. Una domanda di conoscenza (gestore di appartenenza, ruolo)
3. Prova di possesso della casella email aziendale (link di conferma a `users.email`)

Se la verifica fallisce → **non procedere**. Escalation al responsabile piattaforma.

### 3. Reset MFA

Un amministratore con accesso al pannello admin:
1. Disabilita temporaneamente l'MFA per l'utente
   - Filament: `multiFactorAuthentication(..., isRequired: false)` per il panel, oppure
   - Reset diretto del provider state per l'utente (vendor Filament: `AppAuthentication` state)
2. L'utente accede con password + eventuale OTP email (ADR Xot 0049)
3. Banner/pagina profilo mostra "MFA non attiva" con descrizione obbligatoria

### 4. Ri-iscrizione

L'utente, da pagina profilo (`User\EditProfile`):
1. Sezione MFA → "Abilita app di autenticazione"
2. Scansiona QR + salva codici di recupero fuori dal dispositivo
3. Conferma con un codice OTP dal nuovo dispositivo

### 5. Registrazione

Annotare nel registro di supporto:
- Data/ora segnalazione e reset
- Operatore che ha eseguito il reset
- Metodo di verifica usato
- Data ri-iscrizione completata

## SLA

| Fase | Target |
|---|---|
| Segnalazione → verifica | 1 ora lavorativa |
| Verifica → reset | 1 ora lavorativa |
| Reset → ri-iscrizione utente | a carico utente, assistenza entro 4 ore lavorative |

## Sicurezza

- **Mai** comunicare codici di recupero via email/telefono
- **Mai** riattivare MFA senza verifica fuori banda
- Ogni reset è **loggato** (activity log) con operatore e timestamp
- Se l'utente non ripresenta il dispositivo entro 7 giorni, l'account resta in stato MFA-pending e viene segnalato al gestore

## Note tecniche

- Pagina profilo: `Modules\User\Filament\Pages\Auth\EditProfile` (collegata in `XotBasePanelProvider:106`)
- Provider MFA Quaeris: `AppAuthentication::make()->recoverable()` (codici di recupero inclusi)
- Domain MFA: `XotData::make()->multi_factor_authentication` (ADR Xot 0047)
- Chi ha l'MFA attiva entra solo dopo il codice, da qualunque login (ADR Xot 0049)
