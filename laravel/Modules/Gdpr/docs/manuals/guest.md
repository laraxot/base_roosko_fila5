# Gdpr — manuale ospite (guest, senza login)

Interagisci davvero, ma solo col banner cookie della base ospitante:
accetti o rifiuti le categorie proposte e la scelta viene registrata
come consenso con prova (modelli `Consent`/`Event`).

## Operazioni

1. Apri una pagina pubblica della base: se il banner compare, scegli
   accetta/rifiuta per le categorie proposte; chiuderlo senza scelta
   non salva un consenso.
2. Per cambiare idea da ospite, usa il meccanismo di riapertura del
   banner se la base lo espone; il profilo privacy e la revoca
   dettagliata richiedono un account: [user.md](user.md).

## Cosa non puoi fare

Nessun profilo privacy, nessuna cancellazione account (richiede login
e MFA), nessuna vista dei consensi altrui, nessun accesso al pannello
`gdpr/admin` ([admin.md](admin.md)).

## Screenshot

Reali in repo: nessuno del banner da ospite. Da catturare:

| File da produrre | Ruolo | Schermata | Dati | Deve vedersi |
|---|---|---|---|---|
| `assets/gdpr-cookie-banner-guest.webp` | Ospite, senza login | Home pubblica con banner cookie | Nessun dato personale | Categorie e scelta accetta/rifiuta |
| `assets/gdpr-cookie-banner-reopen-guest.webp` | Ospite, dopo una scelta | Stessa pagina, banner riaperto | Scelta precedente | Categorie con stato salvato |

Indice manuali: [README.md](README.md).
