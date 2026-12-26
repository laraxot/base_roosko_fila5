---
title: "Lo staging si dichiara isolato per configurazione, e senza l'elenco della produzione non si apre"
status: "accepted"
date: 2026-12-15
decision-makers: [agente, su mandato dell'utente del 2026-12-15]
consulted: [docs/planning-artifacts/staging-policy.md (ramo claude/quaeris-issues-random), Xot/tests/Support/TestDatabaseGuard.php]
informed: [responsabile tecnico, hosting]
qmd: "ADR 0058 staging isolato APP_ENV=staging database suffisso _staging elenco produzione fail-closed xot:staging:check REQ-37 REQ-38 issue 75"
---

# Lo staging si dichiara isolato per configurazione, e senza l'elenco della produzione non si apre

## Context and Problem Statement

REQ-37 chiede uno staging «logicamente separato» dalla produzione; REQ-38, niente dati personali reali nei test. Oggi non c'e'
nessuno staging e, quando ci sara', il rischio concreto e' lo stesso dei test: una copia della configurazione di produzione, quindi
gli stessi database, `APP_DEBUG` acceso, e mail vere ai contatti veri. Il progetto ha gia' una guardia per i test
(`TestDatabaseGuard`: il database deve finire per `_test`, l'host essere locale), ma nessuna per lo staging. Come si impedisce, in
modo verificabile, che uno staging mal configurato tocchi la produzione?

## Decision Drivers

* il fatto da evitare e' uno solo e silenzioso: un'istanza «staging» che scrive nei database veri
* il nome del database e' l'unico separatore affidabile, come per i `*_test`
* i nomi veri dei database e degli host di produzione non stanno nel repository: li conosce chi gestisce il server
* un controllo che passa quando manca l'informazione non protegge: deve fallire

## Considered Options

* solo documentazione (la policy gia' scritta)
* una guardia di bootstrap che blocca l'avvio dell'applicazione
* un comando di verifica sulla configurazione, lanciato prima di aprire lo staging e a ogni promozione, che esce 1 su qualunque violazione

## Decision Outcome

Chosen option: "comando di verifica `xot:staging:check` su un'Action pura", because si prova senza database ne' rete, non puo' fermare
per sbaglio la produzione (fuori da `APP_ENV=staging` non fa niente) e non richiede di toccare il bootstrap di ogni richiesta.

Con `APP_ENV=staging` e' una violazione (exit 1):

1. `APP_DEBUG` acceso;
2. `STAGING_PRODUCTION_DATABASES` **vuoto**: senza l'elenco della produzione non si puo' escludere che staging la usi (fail-closed);
3. un database non sqlite il cui nome non finisce per `staging.database_suffix` (`_staging`), o che compare nell'elenco della produzione;
4. un host che compare in `STAGING_PRODUCTION_HOSTS` (facoltativo);
5. un mailer fuori da `staging.allowed_mailers` (`log`, `array`).

I valori stanno in `config/staging.php` e nelle variabili d'ambiente, mai nel repository. Nessun valore e' stato inventato: l'elenco
di produzione parte vuoto.

### Consequences

* Good, because lo staging si dichiara isolato con un comando e un exit code, ripetibile a ogni promozione.
* Good, because l'assenza dell'elenco di produzione blocca, non lascia passare.
* Bad, because vale per **ogni** connessione configurata, anche quelle che lo staging non usa: nel checkout di sviluppo molte hanno
  nomi segnaposto (`forge13`, `forge86`...) e in staging vanno ridefinite o l'esito resta rosso. E' voluto: una connessione
  dimenticata e' proprio il modo in cui si tocca la produzione.
* Bad, because e' un controllo sulla configurazione dichiarata: non vede un `GRANT` del server su altri schemi (quello e'
  `SHOW GRANTS` sul server).
* Neutral, because non crea ne' provisiona lo staging: host, database e credenziali sono decisioni di hosting.

### Confirmation

`Modules/Xot/tests/Unit/Actions/Staging/GetStagingViolationsByEnvironmentActionTest.php` (7 casi, senza database).
`php artisan xot:staging:check --env=staging` esce 1 finche' `STAGING_PRODUCTION_DATABASES` e' vuoto e con un database che non
finisce per `_staging`; senza `--env=staging` esce 0.

## More Information

Dati esterni che mancano e chi li possiede: host e DNS dello staging (responsabile tecnico / hosting), nomi dei database e degli
host di produzione da mettere nelle due variabili (chi amministra il server), account DB dello staging con `GRANT` solo sui propri
schemi (idem), pipeline di promozione (`laraxot/base_quaeris_fila5#219`).

Estensione quaeris-tv/base_quaeris_fila5#396: URL dedicato ai gestori (`STAGING_PRODUCTION_APP_HOSTS`, obbligatorio) e
`SESSION_DOMAIN` non condiviso con la produzione, in
[staging-url-gestori-e-cookie-di-sessione.md](../wiki/reference/raccolta-funzionalita.md#staging-url-gestori-e-cookie-di-sessione-0eaa2aa21b).
