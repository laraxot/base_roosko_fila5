---
title: "Inventario documentazione dei moduli"
module: Xot
type: audit
updated: 2026-11-30
---

# Inventario documentazione dei moduli

Audit dell'albero Git del branch `dev` (commit `61b23a2`) eseguito il 2026-11-30.
Questo documento è un indice di evidenze, non una descrizione di funzionalità: le
capacità restano quelle indicate nei manuali owner e verificate dai riferimenti che
contengono. L'inventario precedente (2026-11-23) elencava 20 moduli, tra cui sette non
presenti in questa installazione, e ometteva Trade: è stato rifatto sull'albero reale.

## Copertura rilevata

Tutti i 14 moduli in `laravel/Modules` e il tema `laravel/Themes/Four` hanno:

- `docs/manuale-uso-attori.md`;
- `docs/manuals/manuale-utente.md` e `docs/manuals/manuale-utente.pdf`;
- almeno un'immagine PNG in `docs/manuals/assets/`;
- `docs/adr/README.md` e almeno un ADR oltre al README;
- `docs/contracts/README.md`.

Tutti i moduli tranne Trade hanno anche `docs/manuals/user-manual.md` (sintesi breve).

| Pacchetto | Manuale attori | Manuale MD/PDF | Screenshot manuale | ADR (escluso README) | Contract (esclusi README, INDEX, template) |
| --- | --- | --- | --- | ---: | ---: |
| AI | sì | sì / sì | `front-office-home.png` | 3 | 1 |
| Activity | sì | sì / sì | `front-office-home.png` | 3 | 0 |
| Cms | sì | sì / sì | `front-office-home.png` | 3 | 5 |
| Gdpr | sì | sì / sì | `front-office-home.png` | 5 | 1 |
| Job | sì | sì / sì | `front-office-home.png` | 4 | 1 |
| Lang | sì | sì / sì | `front-office-home.png` | 5 | 3 |
| Media | sì | sì / sì | `front-office-home.png` | 4 | 1 |
| Notify | sì | sì / sì | `front-office-home.png` | 4 | 1 |
| Seo | sì | sì / sì | `front-office-home.png` | 4 | 1 |
| Tenant | sì | sì / sì | `front-office-home.png` | 4 | 0 |
| Trade | sì | sì / sì | `trade-login.png` | 5 | 0 |
| UI | sì | sì / sì | `front-office-home.png` | 4 | 0 |
| User | sì | sì / sì | `auth-login.png` | 4 | 3 |
| Xot | sì | sì / sì | `front-office-home.png` | 27 | 4 |
| Tema Four | sì | sì / sì | `front-office-home.png`, `home-live-2026-11-23.png`, `home-live-2026-11-23-header-fixed.png` | 4 | 2 |

## Evidenza degli screenshot

Gli asset sono file PNG presenti nel repository. Confrontando gli SHA dei blob Git:

- i 12 `front-office-home.png` dei moduli sono tutti diversi tra loro (nessuna copia
  byte-identica), ma mostrano la stessa superficie: il front office condiviso, non
  una UI propria del modulo; i manuali lo dichiarano nella didascalia;
- `Trade/docs/manuals/assets/trade-login.png` è identico a
  `Trade/docs/manuale/img/login.png`, uno degli screenshot tracciati in
  `Trade/docs/manuale/img/manifest.json`;
- `Themes/Four/docs/manuals/assets/front-office-home.png` pesa 921 byte ed è un asset
  storico, non uno screenshot dell'header attuale.

Screenshot specifici di modulo, oltre a quelli di Trade, esistono in
`Activity/docs/screenshots/event-detail-page.png` e `Notify/docs/test-smtp-page.jpg`:
i rispettivi `user-manual.md` li usano.

## Collegamenti nei manuali

I manuali in `docs/manuals/` puntano al codice con percorsi relativi: da
`docs/manuals/` il codice del modulo si raggiunge con `../../app/...`, `../../tests/...`
e `../../routes/...`, gli altri documenti del modulo con `../<file>.md`. Il controllo del
2026-11-30 ha corretto 43 link che usavano un solo `../` e immagini che puntavano a
percorsi inesistenti (`Themes/Sixteen`, `screenshots/` fuori da `docs/`).

## Mancanze e debito documentale

Nessuna mancanza del contratto minimo per i 15 pacchetti. Non risultano file `.bak` o
`.old` sotto `docs/contracts/`. Restano da trattare:

- screenshot specifici di modulo per i 12 moduli che usano `front-office-home.png`,
  da sostituire solo dopo una cattura reale del percorso owner;
- la conferma su un'installazione in esecuzione delle capacità che i manuali marcano
  come non verificate.

## Verifiche ripetibili

Comandi eseguiti dalla root del repository:

```bash
find laravel/Modules -mindepth 1 -maxdepth 1 -type d -printf '%f\n' | sort
find laravel/Modules/*/docs/manuals laravel/Themes/*/docs/manuals -maxdepth 1 -type f
find laravel/Modules/*/docs/adr -maxdepth 1 -type f
find laravel/Modules/*/docs/contracts -maxdepth 1 -type f
git ls-files -s laravel/Modules/*/docs/manuals/assets/*.png
```

Test owner da eseguire da `laravel/`:

```bash
./vendor/bin/pest --test-directory=Modules/Xot/tests \
  Modules/Xot/tests/Unit/Docs/ActorManualsTest.php \
  Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php \
  Modules/Xot/tests/Unit/Docs/ModuleDocsAreProjectAgnosticTest.php
```

`ActorManualsTest` verifica la presenza del Markdown, del PDF e di almeno un PNG per
ogni modulo e tema mantenuto; il test ADR/contracts verifica cartelle, README,
struttura minima degli ADR e almeno un ADR sostanziale per package;
`ModuleDocsAreProjectAgnosticTest` impedisce che i docs di modulo nominino
un'installazione specifica.
