---
title: "Manuale utente User"
type: user-manual
status: active
module: User
updated: 2026-11-30
---

# Manuale utente User

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel manuale actor-oriented.
User gestisce identità, autenticazione, ruoli, permessi e team.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite | Login, registrazione, reset password, verifica email e social login (se configurato). |
| Utente autenticato | Aggiorna profilo, email e password; entra solo nei pannelli ammessi dai suoi ruoli. |
| Membro di team | Opera sul team corrente secondo membership e policy. |
| Admin | Entra nel pannello `admin`; le operazioni restano soggette alle policy. |
| Super-admin | Entra in ogni pannello e supera le policy compatibili. |

Il tema non deve duplicare redirect o autorizzazioni di User. Un account cancellato non entra in nessun pannello.

## Evidenza visuale

![Pagina reale di login del modulo User](assets/auth-login.png)

Pagina reale di login del modulo User.
