---
title: "Staging: URL Dedicato Ai Gestori E Cookie Di Sessione Non Condiviso"
type: note
tags: [staging, sicurezza, sessione, m09]
created: 2026-12-20
updated: 2026-12-20
qmd: "Staging URL Dedicato Gestori Cookie Sessione"
issues: [396]
discussions: []
---

# Staging: URL dedicato ai gestori e cookie di sessione non condiviso

Issue: quaeris-tv/base_quaeris_fila5#396 (M09, Norme Tecniche artt. 6, 8.1 i).
Estende [ADR 0058](adr/0058-staging-isolato-per-configurazione-e-fail-closed.md)
e il comando `php artisan xot:staging:check`.

## Il buco

Due criteri della issue restavano senza nessun controllo nel codice:

- **URL dedicato per i gestori.** `xot:staging:check` confrontava `APP_URL`
  solo con `STAGING_PRODUCTION_HOSTS`, che elenca gli host dei **database**
  di produzione. Uno staging con `APP_URL` uguale all'indirizzo applicativo di
  produzione (quello che i gestori aprono ogni giorno) usciva verde, perche'
  nessuno aveva dichiarato quale fosse l'indirizzo di produzione.
- **Controlli di accesso distinti.** `SESSION_DOMAIN` non era letto. Con un
  dominio padre (`.ente.it`, oppure `ente.it` quando lo staging e'
  `staging.ente.it`) il browser manda il cookie di sessione dello staging anche
  ai sottodomini fratelli, produzione compresa, e riceve quello di produzione:
  una sessione aperta su un ambiente arriva all'altro. Gli accessi non sono
  distinti se il cookie che li porta e' condiviso.

## La regola

`xot:staging:check` (con `APP_ENV=staging`) esce 1 anche quando:

1. `STAGING_PRODUCTION_APP_HOSTS` e' vuoto: senza l'elenco degli host
   applicativi di produzione non si prova che l'URL dei gestori sia dedicato
   (fail-closed, come gli altri due elenchi);
2. l'elenco contiene un placeholder `__...__` o un wildcard;
3. l'host di `APP_URL` coincide con un host applicativo di produzione (stessa
   normalizzazione degli host database: maiuscole, punto finale, porta);
4. l'host di `APP_URL` e' un dominio padre di un host di produzione
   (staging `ente.it`, produzione `app.ente.it`): i cookie impostati dallo
   staging per il proprio dominio arrivano alla produzione;
5. `SESSION_DOMAIN` e' dichiarato e non e' l'host stesso di `APP_URL`
   (anche col punto iniziale): un dominio padre condivide il cookie con altri
   sottodomini, un dominio diverso e' una configurazione che non regge;
6. `SESSION_DOMAIN`, anche uguale all'host di staging, copre un host di
   produzione (produzione `app.staging.ente.it` sotto `.staging.ente.it`);
7. `SESSION_DOMAIN` e' un placeholder non sostituito;
8. l'host di `APP_URL` e' un **sottodominio** di un host applicativo di
   produzione (produzione `quaeris.ente.it`, staging
   `staging.quaeris.ente.it`). E' il verso opposto del punto 4: un browser
   lascia che un sottodominio imposti cookie per il dominio padre, quindi lo
   staging (o chi lo compromette) puo' piantare un cookie di sessione sulla
   produzione (*cookie tossing*, fissazione di sessione), e riceve ogni cookie
   che la produzione dichiara sul proprio dominio. Lo staging va su un nome
   fratello (`staging.ente.it` accanto a `quaeris.ente.it`) o su un dominio
   separato. Aggiunto il 20/12/2026 (claude-swarm-F).

`SESSION_DOMAIN` vuoto (default Laravel) significa cookie legato al solo host
di staging: e' la configurazione raccomandata e passa.

## Cosa non prova

E' sempre un controllo sulla **configurazione dichiarata**. Non prova che il
DNS dello staging esista, che l'URL sia raggiungibile solo dai gestori, ne'
come i gestori entrano (utenti reali via SSO o account di collaudo dedicati:
decisione MS09-D01 aperta, **Chi:** responsabile tecnico Quaeris e
Viveracqua). L'indirizzo di produzione non e' nel repository: lo compila chi
amministra l'hosting in `STAGING_PRODUCTION_APP_HOSTS`, mai inventato qui.

## Dove sta

- `laravel/config/staging.php`: chiave `production_app_hosts`;
- `laravel/.env.staging.example`: `STAGING_PRODUCTION_APP_HOSTS`, `SESSION_DOMAIN`;
- `Modules\Xot\Actions\Staging\GetStagingViolationsByEnvironmentAction`:
  parametri `sessionDomain` e `productionAppHosts` (null = non passati da un
  chiamante diretto, il comando li passa sempre);
- test: `Modules/Xot/tests/Unit/Actions/Staging/StagingAccessBoundaryTest.php`.
