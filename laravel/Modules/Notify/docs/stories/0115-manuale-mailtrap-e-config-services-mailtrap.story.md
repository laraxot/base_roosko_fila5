---
document_type: story
updated: 2026-12-16
title: "Manuale Mailtrap con screenshot pubblici e voce services.mailtrap mancante nei comandi di prova"
status: review
date: 2026-12-11
module: Notify
epic: manuals
decision-makers: [owner]
consulted: []
informed: []
related:
  - ../manuals/manuale-mailtrap.md
  - ../contracts/check-mail-dns-action.md
  - 0027-mailtrap-sdk-bridge-study.story.md
qmd: "bmad story MADR notify mailtrap manuale screenshot sandbox live sending services.mailtrap api_key notify:test-mail notify:check-dns cloudflare"
---

# Manuale Mailtrap con screenshot pubblici e voce services.mailtrap mancante nei comandi di prova

## Context and Problem Statement

L'utente ha chiesto di studiare Mailtrap e migliorare `docs/manuals` con screenshot reali su come impostarlo al meglio.
Stato trovato (2026-12-11): `manuals/` aveva solo il manuale utente; le note su Mailtrap erano sparse (contratti,
story 0027) e la sezione Mailtrap di `integrations/README.md` e' **obsoleta** (variabili `MAILTRAP_HOST/PORT/...` e un
`app/Services/MailtrapService.php`, mentre il codice usa l'SDK e `MAILTRAP_API_KEY`). Piu' grave: `notify:test-mail` e
`notify:test-mailtrap` leggono `config('services.mailtrap.api_key')`, **che non era definito in nessun file** (`NULL`), quindi
uscivano sempre con «not configured» anche con la chiave nel `.env`. Come si documenta bene un servizio il cui dashboard
non e' raggiungibile da un agente, e quale correzione serve perche' i comandi funzionino?

## Decision Drivers

- Il repository e' pubblico e una schermata con la password e' gia' stata tolta (#284): nessun dato di account in un'immagine.
- `mailtrap.io/home` e' il dashboard con accesso, dietro un controllo anti-bot Cloudflare: non si aggira.
- Le pagine di `docs.mailtrap.io` sono pubbliche e raggiungibili con una richiesta normale.
- Documentare cio' che il codice fa davvero (verificato), non cio' che si ricorda.
- DRY: collegare contratti e story esistenti, non duplicarli.

## Considered Options

- **A.** Manuale con screenshot delle pagine pubbliche della documentazione, piu' correzione minima della config.
- **B.** Chiedere all'utente le proprie credenziali e catturare il dashboard reale.
- **C.** Screenshot del dashboard con valori coperti a mano, da un account dell'utente.

## Decision Outcome

Chosen option: **A**, because e' l'unica che si puo' fare senza credenziali ne' aggiramento di controlli e senza rischio di
perdite. B e' scartata (non si chiedono password in chat, ne' si entra in un account altrui). C resta come passo
successivo per l'utente, con la procedura scritta nel manuale («Cosa non va mai in un'immagine»).

### Consequences

- Good, because esiste `manuals/manuale-mailtrap.md` (170 righe, 4 figure reali, fonti, tabella dei sintomi con i messaggi veri del codice).
- Good, because `notify:test-mail` ora arriva fino alla chiamata API quando la chiave e' presente (test Pest in rosso prima, verde dopo).
- Bad, because non ci sono schermate del dashboard con l'account: le figure mostrano la documentazione, non l'interfaccia dell'utente.
- Bad, because `integrations/README.md` resta obsoleto (fuori dal perimetro `manuals/`, solo segnalato).
- Neutral, because la voce sta in `laravel/config/services.php` (config dell'applicazione): ogni installazione del modulo condiviso deve avere la stessa voce.

### Confirmation

- `php artisan test Modules/Notify/tests/Unit/Console/Commands/SendTestMailConfigurationTest.php` : **rosso** prima («null is of type array»), **verde** dopo (2 passed con il test di posizione).
- Link e immagini del manuale verificati con script: nessuno mancante; nome file senza data.
- Le quattro immagini sono state viste una per una dopo il ritaglio del banner cookie.

## Acceptance Criteria

- [x] `manuals/manuale-mailtrap.md` con passi, impostazione per ambiente, controllo DNS e sintomi.
- [x] Screenshot reali solo di pagine pubbliche, con fonte e data di cattura, senza dati di account.
- [x] `config('services.mailtrap')` definita; `.env.example` con le due variabili vuote.
- [ ] Screenshot del dashboard su account di prova (decisione e azione dell'utente).
- [ ] Aggiornare o togliere la sezione Mailtrap obsoleta di `integrations/README.md`.
- [x] Nessuna voce in `docs/sprint-status.yaml`: il file e' libero e fermo (ultimo stato «global_errors: 111»), tracciare qui la story e' sufficiente.

## Esito

Fatto il 2026-12-11. Pest: `SendTestMailConfigurationTest` + `SendTestMailOwnershipTest` 2 passed (6 assertions). Il modulo Notify
ha un merge in corso (`MERGE_HEAD`) di altri: nessun commit eseguito da questa story, i file nuovi sono: `docs/manuals/manuale-mailtrap.md`,
quattro PNG in `docs/manuals/assets/`, questo file, `tests/Unit/Console/Commands/SendTestMailConfigurationTest.php`; modificati
fuori da Notify: `laravel/config/services.php`, `laravel/.env.example`.

`[ATTESA-UMANO]`: vuoi che io catturi anche il dashboard? Serve che sia tu ad aprire l'account di prova in un Chrome locale
(io non vedo ne' chiedo le credenziali) e a dirmi quando e' pronto; copro io i valori prima di salvare le immagini.
