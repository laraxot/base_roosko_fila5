---
title: "Controlli di qualità: PHPStan a zero, Pest, PHPMD, PHPInsights, CI"
type: rule
created: 2026-12-26
updated: 2026-12-26
qmd: "quality gates phpstan zero livello max pest phpmd phpinsights ci github actions ignore baseline"
---

# Controlli di qualità

## Regole

- **PHPStan a zero** su tutto `Modules`, app e test: `cd laravel && php vendor/bin/phpstan analyse Modules`. Livello max, Larastan, `phpstan-safe-rule`, plugin ufficiale `pestphp/pest-plugin-phpstan`. La CI fallisce alla prima segnalazione.
- **Niente scorciatoie:** niente `@phpstan-ignore`, niente baseline, niente `ignoreErrors` per nascondere errori, niente codice scritto solo per far tacere l'analisi. Davanti a un errore si va alla sorgente: a cosa serve quel codice, cosa doveva fare, perché. Si corregge la causa.
- **Asserzioni tautologiche:** un'asserzione che PHPStan dimostra sempre vera (`count() >= 0`, `instanceof` su un case di enum) non verifica nulla. Si sostituisce con un controllo del comportamento, oppure, per i contratti di valore (valori degli enum), con un dataset Pest di coppie (case, valore).
- **Pest:** la suite del modulo toccato resta verde. Un test non si indebolisce né si cancella per farlo passare.
- **PHPMD e PHPInsights:** per regola di Marco ogni modifica passa anche da questi due strumenti. Sono standalone in `laravel/tools/`, mai da Composer (#34):
  - `tools/phpmd.sh <percorsi>` scarica PHPMD 3.0.0 (PHAR ufficiale, SHA-256 fissato nel wrapper) e usa `laravel/phpmd.ruleset.xml` e `laravel/phpmd.baseline.xml`. Exit: `0` pulito, `2` rilievi nuovi, `1` errore.
  - `tools/phpinsights.sh <cartella> --min-quality=… --min-complexity=… --min-architecture=… --min-style=…` installa PHPInsights v2.15.1 da `tools/phpinsights/composer.lock` e usa `laravel/phpinsights.php`. Senza `--min-*` esce sempre 0.
  - Un ruleset e una config soltanto. Ogni regola tolta o allentata ha il suo perché scritto nel file: contraddice Pint, PHPStan o l'architettura Laraxot, oppure è un falso positivo misurato.
  - **Debito noto, non nascosto:** sui 7 moduli di dominio restano 117 rilievi PHPMD dopo le correzioni nei repo dei moduli (132 nel base finché non vengono riallineati; 84 voci di baseline): complessità, accoppiamento, `$_modello` delle policy. Sono elencati e motivati nel [rapporto](../../../laravel/Modules/Roosko/docs/audit/phpmd-phpinsights.md). La baseline serve a fermare i rilievi nuovi e può solo calare. Un rilievo corretto si toglie con `tools/phpmd.sh <7 app> --update-baseline` nello stesso commit; non si aggiungono voci a mano. Per PHPStan resta il divieto di baseline.
- **`php -l`** su ogni file PHP cambiato o copiato.

## CI (`.github/workflows/`)

- **Un solo workflow, `tests.yml`**, su push e PR verso `dev`: Pest dei 7 moduli di dominio, PHPStan su tutto `Modules`, bundle Vite (Geo, Roosko, TwentyOne), concorrenza su MariaDB, marcatori di conflitto, link dei bootstrap. È il gate canonico: un controllo nuovo (PHPMD, PHPInsights, Pint, copertura) si aggiunge qui come job bloccante, non in un secondo workflow.
- Audit del 2026-12-26 ([#33](https://github.com/laraxot/base_roosko_fila5/issues/33)): tolti gli altri 23 workflow, ereditati da altri progetti. Non partivano mai su `dev` (`main`/`master`, percorsi senza `laravel/`, solo PR o release), duplicavano `tests.yml`, facevano commit automatici su `dev`, oppure fingevano di controllare: `comprehensive-quality.yml` chiudeva ogni passo con `|| true` ed era verde con 330 test falliti su 331. Tolte anche le configurazioni di release (release-please, semantic-release): niente release, niente PR.
- Job `phpmd-phpinsights` (#34), senza `composer install` dell'app:
  - PHPMD sulle 7 cartelle `app` di dominio: fallisce su un rilievo fuori baseline e su una baseline con voci già risolte;
  - PHPInsights per modulo, con soglie uguali ai punteggi misurati il 2026-12-26.
    - Quando un punteggio sale, si alza la soglia nel job.
    - Una soglia scende solo con un commit che dice quale codice nuovo l'ha abbassata e perché: i punteggi sono medie, e una funzione nuova legittima può spostarli di qualche decimo.
    - Esempio del 2026-12-27: complessità di Roosko da 89,0 a 88,8 per la dashboard «Da fare» (#35); di Warehouse da 92,3 a 88,7 per gli adapter gateway Fabrino (2321e59, c5eb3d3), con la loro collocazione da decidere nel repo di Warehouse.
- Un passo con `|| true` o un `if [ -f tool ]` che salta in silenzio non è un controllo: un job o fallisce davvero o non c'è.
- Prima di `composer install` i job creano `storage/framework/{cache,sessions,views}`. Il composer interno di composer-merge-plugin lancia `package:discover` anche con `--no-scripts`.

## Perché

Il progetto è condiviso da persone e agenti. Una regola che non è in CI si degrada.

A dicembre 2026 PHPStan su `Modules` riportava 5.843 segnalazioni:
- il 98% nei test, che non erano tipati;
- 18 file non si potevano analizzare per i marcatori di conflitto.

Portarlo a zero ha fatto emergere difetti reali: abilità delle policy aperte, un glob non ricorsivo che non trovava gli enum, test che non verificavano nulla.
