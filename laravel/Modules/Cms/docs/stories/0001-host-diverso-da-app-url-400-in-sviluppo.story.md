---
title: "http://192.168.1.40:8000/ risponde 400 «Oops! An Error Occurred»: l'host non e' APP_URL e l'ambiente non e' local"
status: review
date: 2026-12-10
module: Cms
decision-makers: [utente]
qmd: "400 Bad Request Oops An Error Occurred trustHosts TrustHosts APP_URL APP_ENV local production 192.168.1.40:8000 php artisan serve host attendibili SEC-007 SEC-018 SuspiciousOperationException"
scope:
  - "diagnosi del 400 sul dev server techplanner (php -S 192.168.1.40:8000, cwd public_html)"
  - "correzione di configurazione dell'ambiente di sviluppo, a carico dell'utente (il file di ambiente non si legge ne' si scrive da agente)"
must_not_change:
  - "laravel/bootstrap/app.php: trustHosts() resta attivo (hardening SEC-007/018)"
  - "nessun host o IP privato aggiunto all'elenco degli host attendibili nel codice"
---

# Un host diverso da APP_URL riceve 400 quando APP_ENV non e' `local`

## Context and Problem Statement

L'utente apre `http://192.168.1.40:8000/` e vede la pagina dell'handler di errore di Symfony: «Oops! An Error Occurred — The server
returned a "400 Bad Request"». Il server e' `php -S 192.168.1.40:8000` con directory di lavoro `public_html` (quindi techplanner/Two,
non FixCity).

Misure del 2026-12-10 (stesso server, sola lettura):

| Richiesta | Esito |
| --- | --- |
| `GET /`, `/it`, `/robots.txt`, `/up` con `Host: 192.168.1.40:8000` | 400 |
| `GET /favicon.ico` (file statico, servito da `php -S` senza passare da Laravel) | 200 |
| stesse rotte con `Host: localhost:8000`, `127.0.0.1:8000`, `techplanner.test` | 400 |
| stesse rotte con `Host: techplanner.local` (e `techplanner.local:8000`) | 302 verso `/it` |

Quindi non e' una pagina rotta: tutto cio' che passa da Laravel risponde 400 a ogni host che non sia `techplanner.local`.
`php artisan config:show app` dice `env=production`, `debug=false`, `url=http://techplanner.local`; non c'e' una cache di
configurazione (`bootstrap/cache/config.php` assente), quindi i valori arrivano dal file di ambiente della macchina.

La causa e' `laravel/bootstrap/app.php`, riga `$middleware->trustHosts();` (aggiunta il 2026-11-01, hardening SEC-007/018): accetta
solo l'host di `APP_URL` e i suoi sottodomini, e risponde 400 agli altri **prima del routing**. Il middleware di Laravel
(`shouldSpecifyTrustedHosts()`) e' spento in ambiente `local` e nei test. Il 400 non finisce in `storage/logs/laravel.log`
perche' Laravel non riporta `SuspiciousOperationException`: per questo la pagina non dice nulla e il log e' vuoto.

## Decision Drivers

- L'hardening contro l'Host header injection (canonical, sitemap, `Location`, link di reset password) deve restare.
- Le prove si fanno senza leggere ne' scrivere il file di ambiente (guard di progetto: i segreti non si toccano).
- `.env.example` dice `APP_ENV=local`: lo sviluppo e' il caso previsto in cui il filtro e' spento.
- Una modifica che ogni sviluppatore deve rifare a mano e' meglio di un host privato fisso nel codice di produzione.

## Considered Options

- `APP_ENV=local` sul solo server di sviluppo (variabile del processo, oppure riga del file di ambiente).
- `APP_URL=http://192.168.1.40:8000`: il filtro accetta quell'host, ma `techplanner.local` smette di funzionare e canonical, sitemap e
  hreflang escono con l'IP.
- Elenco di host attendibili nel codice (`trustHosts(at: ['192.168.1.40'])`) o in `config`/env: un IP privato nel codice di
  produzione, oppure comunque una riga di ambiente da scrivere per macchina.
- Togliere `trustHosts()`: riapre l'Host header injection.
- Registrare nel log ogni host rifiutato: rende la diagnosi immediata, ma i bot che sondano l'IP del server riempirebbero il log.

## Decision Outcome

Chosen option: "`APP_ENV=local` sul solo server di sviluppo, senza toccare il codice", because e' il comportamento gia' previsto
dal progetto per lo sviluppo, non indebolisce il filtro in produzione, non cambia gli URL canonici e si prova senza modificare nulla.

Nessuna modifica al codice: la prova e' stata fatta con il codice com'e'.

### Consequences

- Good, because produzione resta protetta e il codice non cambia.
- Good, because `artisan serve` inoltra `APP_ENV` al figlio (`ServeCommand::$passthroughVariables`): basta riavviarlo dopo aver
  cambiato l'ambiente, senza toccare il codice.
- Bad, because la macchina di sviluppo ha `APP_ENV=production`: con `local` cambiano i comportamenti che dipendono da `isLocal()`
  (e `APP_DEBUG` resta quello del file). Se si vuole provare «come in produzione» da una macchina in LAN, l'alternativa e' `APP_URL`
  uguale all'IP, con i costi della seconda opzione.
- Bad, because il 400 resta muto per chi non conosce il filtro: la pagina e il log non nominano `trustHosts`.

### Confirmation

Provato il 2026-12-10, due modi, nessun file modificato e nessun server esistente toccato:

- In-process (`Request::create` + kernel HTTP): `192.168.1.40:8000` con `env=production` -> 400; stesso host con `APP_ENV=local`
  -> 302 `http://192.168.1.40:8000/it`; con `APP_URL=http://192.168.1.40:8000` -> 302.
- HTTP reale su due server temporanei solo su loopback (poi chiusi): senza variabile `/` e `/it` -> 400; con `APP_ENV=local`
  `/it` -> 200.

Verifica indipendente (seconda sessione, 17:07), stessa conclusione e tre fatti in piu':

- Catena originale dell'eccezione, con l'handler reale e un renderer in coda: `BadRequestHttpException «Bad request.»` <-
  `SuspiciousOperationException: Untrusted Host "192.168.1.40"`, sollevata da `Request::getHost()` chiamato in
  `HandleCors::hasMatchingPath()`, subito dopo `TrustHosts::handle()`. Con `Host: localhost` identica. Cambiando la sola `APP_ENV`
  (`production` -> `local`) lo stesso GET passa da 400 a 200.
- I server in ascolto sono **due**, entrambi con `APP_ENV=production` nell'ambiente del processo e lo stesso 400: `:8000`
  (`php artisan serve --host=192.168.1.40`, terminale interattivo dell'utente) e `:8080`, nato dopo. Vanno riavviati tutti e due.
- `APP_ENV` non e' esportata dalle shell dell'utente: arriva dalla configurazione dell'app, che `artisan serve` inoltra al figlio.
  Quindi anche `composer dev` (che lancia `php artisan serve` senza opzioni, su `127.0.0.1`) prende 400 finche' l'ambiente della
  macchina dice `production`.

Per l'utente, nella cartella `laravel/`:

```bash
# Ctrl+C sui due artisan serve (:8000 e :8080) e riavvio: la configurazione attuale e' gia' local
php artisan serve --host=192.168.1.40 --port=8000
curl -s -o /dev/null -w '%{http_code}\n' http://192.168.1.40:8000/it     # atteso 200
```

Se la configurazione tornasse a `production`, il prefisso `APP_ENV=local` davanti al comando segue lo stesso principio (variabile del
processo inoltrata da `artisan serve`), ma NON l'ho provato attraverso `artisan serve`: la prova diretta e' su `php -S`.

Non c'e' un test Pest: in `runningUnitTests()` il filtro e' spento per costruzione, quindi non si puo' provare dentro la suite.

## Esito

Causa provata due volte: dalle sonde (A/B in-process e HTTP su loopback) e dall'eccezione reale incollata dall'utente dal browser:
`SuspiciousOperationException: Untrusted Host "192.168.1.40"` da `Request::getHost()` in `HandleCors`, dopo `TrustHosts.php:77`,
che Laravel converte in `BadRequestHttpException` (400).

Stato alle 17:12: la configurazione e' gia' stata portata a `APP_ENV=local` (e `APP_DEBUG=true`) da altra mano intorno alle 17:09;
l'ho verificato con `php artisan config:show app`, senza leggere il file. Il 400 pero' dura: `:8000` (`artisan serve` avviato alle
17:00:43) e `:8080` (17:02:40) sono processi gia' in vita, e `artisan serve` inoltra al figlio `APP_ENV` dal proprio ambiente
(`ServeCommand::$passthroughVariables`) senza rileggerla dal file: restano a `production` finche' non si riavviano. Un `artisan serve`
nuovo, con la configurazione attuale, risponde 200 con `Host: 192.168.1.40:8000` (provato su loopback, server poi chiuso).

Azione residua, dell'utente: fermare (Ctrl+C) e riavviare i due `artisan serve`; non ho toccato i processi in esecuzione.
Nota di metodo: dopo aver cambiato `APP_ENV` serve SEMPRE il riavvio di `artisan serve`; il ricaricamento automatico sul file
rispawna il solo figlio, che eredita comunque la variabile vecchia dal padre.

Chiuso alle 17:14, sul server vivo: l'utente ha riavviato `:8000` (`artisan serve --host=192.168.1.40 --port=8000`, `APP_ENV=local`
nel processo) e, da `http://192.168.1.40:8000`, `/it`, `/en`, `/up`, `/robots.txt` rispondono 200, come `Host: techplanner.local /it`.

Scoperto dopo il riavvio, **non legato all'host** (il filtro lo supera): `/sitemap.xml` risponde 500 con
`SQLSTATE[42S02] Table 'techplanner_data.articles' doesn't exist`, da `Modules/Blog/app/View/Composers/Queries/ThemeArticleQueries.php:159`.
`php artisan migrate:status` (sola lettura) dice 54 migrazioni `Pending` su `techplanner_data`, tra cui `2024_01_01_000011_create_articles_table`
e `2026_10_26_add_content_type_to_articles`. Non applicate: il database dei dati e' sacro e lanciare `migrate` e' decisione dell'utente.
Non ho passato in rassegna le altre rotte FO per vedere quante altre dipendono da tabelle mancanti.

Aperto per il titolare (gia' elencato in `docs/stories/0013-project-improvement-waves.story.md`): in produzione `APP_URL` deve essere il
dominio reale e gli alias (`www`, altri domini) vanno dichiarati con `trustHosts(at: [...])`.
