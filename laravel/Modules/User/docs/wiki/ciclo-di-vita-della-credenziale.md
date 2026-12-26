---
title: "Ciclo Di Vita Della Credenziale"
type: concept
tags: [auth, password, otp, gara, viveracqua]
created: 2026-12-02
updated: 2026-12-02
qmd: "password scaduta OTP otp_expires_at password_expires_at PasswordExpired PasswordExpiryMiddleware HasPasswordExpiry"
issues: [119, 110]
discussions: []
---

# Ciclo di vita della credenziale

Tre colonne di `users`, tre significati. Non si mescolano.

| Colonna | Significato | Chi la scrive |
|---|---|---|
| `password_expires_at` | Scadenza della password: dopo, si deve cambiarla | `HasPasswordExpiry` su `BaseUser` (creazione e cambio password), la pagina `PasswordExpired`, `user:change-password` |
| `otp_expires_at` | Scadenza del codice temporaneo mandato per email | `SendOtpByUserAction` |
| `is_otp` | La password attuale e' un codice temporaneo da sostituire | `SendOtpByUserAction`, `CreateUser` (password provvisoria dell'admin); torna `false` al cambio |

La durata della password e' `PasswordData::$expires_in` (60 giorni, `config/password.php`),
quella dell'OTP `PasswordData::$otp_expiration_minutes` (5 minuti).

## Cosa succede all'utente

- **Password scaduta o OTP da sostituire**: entra nel pannello e ogni pagina lo porta a
  `PasswordExpired` (`PasswordExpiryMiddleware`, registrato con la pagina da
  `XotBasePanelProvider`). Logout e sfida MFA restano raggiungibili.
- **OTP scaduto**: sulla pagina di cambio il codice non e' piu' accettato
  (`CheckOtpExpiredRule`); si chiede un nuovo codice o il reset della password.
- **Account disattivato** (`is_active = false`) o cancellato: non entra in nessun pannello
  (`BaseUser::canAccessPanel()`). E' l'unico caso di rifiuto.

## Trappola storica

Fino a module_quaeris_fila5#119 l'OTP scriveva la propria scadenza in
`password_expires_at`, e `canAccessPanel()` rifiutava l'accesso quando quella data era
passata: cinque minuti dopo un OTP l'utente era fuori da tutto, senza pagina dove cambiare la
password. Chi aggiunge un'altra scadenza le dia una colonna sua.
