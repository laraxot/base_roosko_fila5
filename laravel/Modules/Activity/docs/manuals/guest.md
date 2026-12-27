# Activity — audit trail e log attività — manuale ospite (non loggato)

## Chi sei

Sei un visitatore senza accesso: non hai fatto login, oppure sei un
cliente finale della ditta senza account nel pannello. Questo manuale
dice esattamente cosa vedi e cosa non vedi in Activity da non
loggato, senza promettere schermate che non esistono.

## Cosa vedi

Solo la pagina di accesso al pannello (login) e le pagine pubbliche dell'app Fabrino (landing), che stanno nel modulo Fabrino/User, non qui.

## Cosa non vedi

Il registro attività, snapshot ed eventi memorizzati: sono dati interni di audit. Da non loggato non esiste nessuna schermata Activity, nessuna ricerca nel log, nessun download.

## Cosa devi fare

Se sei un cliente o un visitatore: non devi fare nulla in Activity. Se ti serve una prova di un'azione (es. quando è stato modificato un documento), chiedila alla ditta: la consulta un admin dal pannello. Se sei un utente della ditta, accedi con le tue credenziali (modulo User): le tue azioni vengono registrate automaticamente, senza che tu debba compilare nulla.

## Privacy e limiti onesti

Il log può contenere chi ha fatto cosa e quando: per questo non è mai pubblico. Gli attributi sensibili vengono oscurati prima della registrazione (`RedactModelAttributesAction`), ma la consultazione resta riservata ad admin/superadmin con permessi.

## Screenshot

Nessun mockup. Screenshot reali o da catturare con app in esecuzione
e dati demo:

- [ ] `activity-guest-login.webp` — pagina di login pannello, non loggato (esiste già reale: `assets/activity-admin-login.webp`, cattura 2026-12-01 da `screenshots.json`; riusare quella, non ricatturare un mockup)

## Altri manuali

- [Indice manuali Activity](README.md)
- [Utente normale](user.md)
- [Admin](admin.md)
- [Superadmin](superadmin.md)
