# Gdpr — Consensi, privacy e protezione dei dati

## Scopo: perché esiste

Ogni applicazione Laraxot che raccoglie dati personali deve poter
dimostrare *chi ha acconsentito a cosa, quando e come*, gestire i
cookie e dare all'utente controllo sui propri dati. Gdpr è il
mattoncino unico che fa questo per tutte le basi, invece di
reimplementare banner, consensi e cancellazioni in ogni progetto.

## Cosa fa

Verificato nel codice: modelli `Consent`, `Treatment`, `Profile`,
`Event`; Actions per account, consensi, cookie, registrazione e
sicurezza (`SaveGdprConsentsAction`, `UpdateGdprConsentsAction`);
configurazione `config/consent.php`; dipendenza
`statikbe/laravel-cookie-consent`; UI Filament (Forms, Pages,
Resources, Widgets) per il pannello privacy.

- Consenso cookie e consensi privacy con registrazione e prova.
- Registro dei trattamenti e profilo privacy dell'utente.
- Flussi account collegati alla privacy, inclusa la cancellazione
  (da verificare end-to-end nella base ospitante).

## Confini: cosa non fa

Non è consulenza legale e non sostituisce DPO, registro dei
trattamenti aziendale o informative redatte da un professionista:
fornisce gli strumenti tecnici. Autenticazione e anagrafica utenti
stanno in User, le notifiche in Notify, i documenti in Media.

## Installazione (submodule Laraxot)

Non è un pacchetto standalone da installare da solo: è un mattoncino
Laraxot, montato come submodule git nella base che lo usa.

```bash
git submodule add git@github.com:laraxot/module_gdpr_fila5.git laravel/Modules/Gdpr
git submodule update --init --recursive
```

Poi attivare il modulo in `laravel/modules_statuses.json` della base,
eseguire le migrazioni e verificare l'avvio con `php artisan about` e
`php artisan module:list` (se disponibile nella base). Dipendenze e
provider seguono le convenzioni Laraxot/Xot della base ospitante.

## Stack

PHP, Laravel, Filament 5, convenzioni Laraxot/Xot; cookie consent via
`statikbe/laravel-cookie-consent`. Versioni esatte in `composer.json`.

## Documentazione

- Indice: [docs/README.md](docs/README.md) e [docs/00-index.md](docs/00-index.md)
- Contratti e decisioni: [docs/contracts/](docs/contracts/), [docs/adr/](docs/adr/)
- Manuali: [docs/manuals/](docs/manuals/)
