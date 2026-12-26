---
title: "Autenticazione a due fattori (2FA)"
document_type: note
status: active
updated: 2026-12-16
module: User
concept: Two-Factor Authentication
last_updated: 2026-12-08
qmd: "2FA MFA due fattori app di autenticazione Filament dominio xra.php disabled optional required profilo EditProfile set-up redirect app_authentication_secret reset"
---

# Autenticazione a due fattori (2FA)

È l'MFA ad app (TOTP) di Filament: `AppAuthentication::make()->recoverable()`. Non esistono servizi o middleware nostri.

## Chi decide: il dominio

`'multi_factor_authentication'` in `config/local/<dominio>/xra.php` (ADR Xot 0047, applicata da
`Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction`).

| Valore | `/<modulo>/admin/multi-factor-authentication/set-up` | Profilo | Effetto |
|---|---|---|---|
| `disabled` | non esiste | nessuna sezione | nessuno può attivarla |
| `optional` | 404 | sezione con «Attiva con l'app» | la attiva chi vuole |
| `required` (default se manca la chiave) | esiste | sezione | chi non l'ha viene mandato al set-up prima di entrare |

**Trade: `optional`**, per decisione del proprietario (2026-12-08). Si cambia solo su sua richiesta; la guardia è
`Modules/Trade/tests/Unit/TradeDomainTwoFactorModeTest.php`.

## Dove l'utente la gestisce

`/<modulo>/admin/profile` = `Modules\User\Filament\Pages\Auth\EditProfile`. **Non** è `MyProfilePage`
(`/user/admin/my-profile-page`): sono due pagine diverse.

Attivazione: «Attiva con l'app» → QR o chiave a mano → codice di 6 cifre + password attuale → codici di recupero.

## Dati

- Segreto: `users.app_authentication_secret`; codici: `users.app_authentication_recovery_codes` (cifrati).
- Le colonne `two_factor_*` sono legacy: Filament non le scrive. Filtrare su `two_factor_secret` non trova nessuno.
- «Attiva» = segreto presente (`AppAuthentication::isEnabled()`).

## Telefono perso

Codice di recupero al login; senza codici, un amministratore azzera con `php artisan user:reset-mfa --email=... --ticket=...` (riferimento della richiesta, obbligatorio)
(`Actions\Auth\ResetAppAuthenticationAction`).

## Errori da non rifare

- Non attivare la 2FA **per conto** di una persona generando il segreto sul server: consegnarlo in chat o in un file
  annulla il secondo fattore e, se non entra nel suo telefono, la chiude fuori.
- Non passare un dominio a `required` perché lo suggerisce un commento nella config: è una scelta del proprietario.
- In una prova a runtime non basta rimettere il pannello a `optional` in memoria: il middleware dell'obbligo è già
  agganciato alle rotte al momento della registrazione.

## Collegamenti

- [Architettura User](./Architecture.md)
- Story [0179](../stories/0240-profilo-2fa-facoltativa-ui.story.md)
