# Manuali Gdpr — indice

Scopo del modulo: consensi cookie e privacy, prova del consenso,
finalità di trattamento, eventi, profilo privacy e cancellazione
account. Pannello Filament `gdpr/admin` (provider
`Modules\Gdpr\Providers\Filament\AdminPanelProvider` in `module.json`).

## Stato reale e pianificato

Reale nel codice censito: modelli `Consent`, `Treatment`, `Profile`,
`Event`; Actions `SaveGdprConsentsAction`, `UpdateGdprConsentsAction`
e azioni account/cookie/registrazione/sicurezza; `config/consent.php`;
dipendenza `statikbe/laravel-cookie-consent`; UI Filament (Forms,
Pages, Resources, Widgets).

Da verificare nella base ospitante, non promesso dal modulo da solo:
flusso di cancellazione account end-to-end (soft-delete, revoca
consensi e token, audit trail) e resa del banner cookie sul front
office della base. Nessuna funzione superadmin è pianificata in
questo manuale perché nessuna è presente nel codice censito.

## Ruoli veri

Il modulo non definisce ruoli propri nel codice censito (nessuna
cartella `app/Policies`, nessun riferimento a superadmin): chi entra
nel pannello lo decide la base ospitante con il modulo User.

| Ruolo | Interagisce? | Dove |
|---|---|---|
| Ospite / utente normale | Sì | Banner cookie, registrazione, profilo privacy, cancellazione account: [user.md](user.md) |
| Admin della base | Sì | Pannello `gdpr/admin`: [admin.md](admin.md) |
| Superadmin della base | Come admin, nessuna funzione in più nel modulo | [superadmin.md](superadmin.md) |
| DPO / consulente privacy esterno | No schermata dedicata verificata | Riceve evidenze dall'admin; non è un ruolo del modulo |
| Admin di altri moduli senza accesso al pannello | No | Vede solo gli effetti (es. consenso registrato) |

## Confini

Non è consulenza legale e non sostituisce DPO, registro dei
trattamenti aziendale o informative redatte da un professionista:
fornisce gli strumenti tecnici. Autenticazione e anagrafica utenti
stanno in User, le notifiche in Notify, i documenti in Media
(Document e firma stanno dentro Media, mai in un modulo separato).

## Screenshot

Reali secondo il manifesto in repo `docs/manuals/screenshots.json`
(catturati il 2026-12-01 su istanza di prova): `assets/gdpr-*.webp`
(login, dashboard, consents, treatments, profiles, events, setting,
profile) e `assets/gdpr-profile-delete-account.png`. Il manuale
esteso `manuale-utente.md` resta la fonte lunga.

Da catturare, esattamente:

| File da produrre | Ruolo | Schermata | Dati | Deve vedersi |
|---|---|---|---|---|
| `assets/gdpr-cookie-banner-guest.webp` | Ospite, senza login | Home pubblica della base con banner cookie | Nessun dato personale | Categorie proposte e scelta accetta/rifiuta |
| `assets/gdpr-consent-detail.webp` | Admin della base | Dettaglio singolo consenso in `gdpr/admin` | Utente sintetico, una finalità | Utente, finalità, data e prova collegata |
| `assets/gdpr-consent-revoke.webp` | Utente normale | Profilo privacy con consenso attivo | Consenso sintetico attivo | Azione di revoca e suo esito |

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/check-docs-cap.mjs` da eseguire prima di ogni push che tocca `docs/`.
