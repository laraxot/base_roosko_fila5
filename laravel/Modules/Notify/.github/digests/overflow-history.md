---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 196 file oltre target 100.

### `discussions-queue/01-q1-qualita-statica-e-ci/02-soglia-mixed-quale-obiettivo-realistico.md` — Contesto


**Milestone:** [Q1 · Qualità statica e CI](https://github.com/laraxot/module_notify_fila5/milestone/1)

## Contesto

289 occorrenze, molte in driver e config.

## Opzioni

1. Sotto 60 entro la milestone
2. Zero nei contratti pubblici e basta
3. Zero ovunque

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/01-q1-qualita-statica-e-ci/03-ci-unica-per-tutti-i-moduli-o-per-modulo.md` — Contesto


**Milestone:** [Q1 · Qualità statica e CI](https://github.com/laraxot/module_notify_fila5/milestone/1)

## Contesto

Ogni modulo ha il suo repo e le sue regole.

## Opzioni

1. Workflow riusabile in bashscripts
2. Workflow per repo
3. Solo nel progetto host

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/01-q1-qualita-statica-e-ci/04-phpstan-livello-max-anche-sui-test.md` — Contesto


**Milestone:** [Q1 · Qualità statica e CI](https://github.com/laraxot/module_notify_fila5/milestone/1)

## Contesto

I test usano molti fake anonimi.

## Opzioni

1. Sì, stesso livello
2. Livello ridotto su tests/
3. Esclusi

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/01-q1-qualita-statica-e-ci/05-workflow-test-disattivati-chi-li-usa.md` — Contesto


**Milestone:** [Q1 · Qualità statica e CI](https://github.com/laraxot/module_notify_fila5/milestone/1)

## Contesto

Tre workflow spenti e una cartella esterna.

## Opzioni

1. Riattivare quelli utili
2. Toglierli tutti
3. Spostarli in bashscripts

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/01-q1-qualita-statica-e-ci/06-phpmd-e-phpinsights-in-ci-o-solo-in-locale.md` — Contesto


**Milestone:** [Q1 · Qualità statica e CI](https://github.com/laraxot/module_notify_fila5/milestone/1)

## Contesto

Le regole del progetto li vogliono standalone in `tools/`.

## Opzioni

1. CI informativa
2. Solo locale
3. CI bloccante

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/01-q1-qualita-statica-e-ci/07-versione-minima-di-php-del-modulo.md` — Contesto


**Milestone:** [Q1 · Qualità statica e CI](https://github.com/laraxot/module_notify_fila5/milestone/1)

## Contesto

Host su 8.4, workflow vecchi su 8.1.

## Opzioni

1. 8.4
2. 8.3
3. 8.2

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/01-q1-qualita-statica-e-ci/08-config-dei-provider-data-object-o-array-tipizzati.md` — Contesto


**Milestone:** [Q1 · Qualità statica e CI](https://github.com/laraxot/module_notify_fila5/milestone/1)

## Contesto

ConfigHelper restituisce mixed.

## Opzioni

1. Data object per provider
2. Shape phpdoc su array
3. Spatie Laravel Data

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/01-q1-qualita-statica-e-ci/09-quando-un-errore-phpstan-si-puo-accettare-come-debito.md` — Contesto


**Milestone:** [Q1 · Qualità statica e CI](https://github.com/laraxot/module_notify_fila5/milestone/1)

## Contesto

Regola attuale: mai ignore né baseline.

## Opzioni

1. Mai
2. Solo con issue e scadenza
3. Solo nei test

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/01-q1-qualita-statica-e-ci/10-dependabot-e-aggiornamenti-composer.md` — Contesto


**Milestone:** [Q1 · Qualità statica e CI](https://github.com/laraxot/module_notify_fila5/milestone/1)

## Contesto

Nessuna policy scritta.

## Opzioni

1. Dependabot settimanale
2. Aggiornamenti manuali mensili
3. Solo security

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/02-q2-test-e-contratti/01-test-con-database-sqlite-isolato-per-processo-o-mariadb.md` — Contesto


**Milestone:** [Q2 · Test e contratti](https://github.com/laraxot/module_notify_fila5/milestone/2)

## Contesto

XotModuleSchema crea un sqlite per processo.

## Opzioni

1. sqlite isolato
2. MariaDB dedicato
3. Entrambi in CI

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/02-q2-test-e-contratti/02-provider-esterni-nei-test-fake-http-o-sandbox-reali.md` — Contesto


**Milestone:** [Q2 · Test e contratti](https://github.com/laraxot/module_notify_fila5/milestone/2)

## Contesto

Alcuni provider hanno sandbox.

## Opzioni

1. Solo fake
2. Fake + job notturno su sandbox
3. Sandbox in CI

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/02-q2-test-e-contratti/03-che-cosa-e-un-contratto-di-canale.md` — Contesto


**Milestone:** [Q2 · Test e contratti](https://github.com/laraxot/module_notify_fila5/milestone/2)

## Contesto

Oggi ogni canale ha regole proprie.

## Opzioni

1. Interfaccia + test dataset
2. Solo interfaccia
3. Documento

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/02-q2-test-e-contratti/05-test-dei-template-snapshot-o-asserzioni.md` — Contesto


**Milestone:** [Q2 · Test e contratti](https://github.com/laraxot/module_notify_fila5/milestone/2)

## Contesto

Layout mail complessi.

## Opzioni

1. Snapshot HTML
2. Asserzioni mirate
3. Entrambi

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/02-q2-test-e-contratti/06-mutation-testing-pest-mutate-sulle-azioni-critiche.md` — Contesto


**Milestone:** [Q2 · Test e contratti](https://github.com/laraxot/module_notify_fila5/milestone/2)

## Contesto

Utile su normalizzazione numeri e template.

## Opzioni

1. Sì, solo critiche
2. No
3. Più avanti

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/02-q2-test-e-contratti/07-dove-stanno-le-fixture-di-provider.md` — Contesto


**Milestone:** [Q2 · Test e contratti](https://github.com/laraxot/module_notify_fila5/milestone/2)

## Contesto

tests/Fixtures esiste.

## Opzioni

1. tests/Fixtures/<provider>
2. Inline nei test
3. Factory

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/02-q2-test-e-contratti/08-test-di-performance-invii-massivi.md` — Contesto


**Milestone:** [Q2 · Test e contratti](https://github.com/laraxot/module_notify_fila5/milestone/2)

## Contesto

Push a tutti gli utenti, invii record.

## Opzioni

1. Benchmark Pest
2. Non serve
3. Solo in staging

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/02-q2-test-e-contratti/09-test-end-to-end-filament-livewire-per-le-risorse.md` — Contesto


**Milestone:** [Q2 · Test e contratti](https://github.com/laraxot/module_notify_fila5/milestone/2)

## Contesto

Risorse senza test di pagina.

## Opzioni

1. Livewire test per ogni risorsa
2. Solo smoke
3. Browser test

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/02-q2-test-e-contratti/10-come-documentiamo-un-debito-di-test.md` — Contesto


**Milestone:** [Q2 · Test e contratti](https://github.com/laraxot/module_notify_fila5/milestone/2)

## Contesto

Regola: invariante dimostrata o dichiarata.

## Opzioni

1. Issue con label
2. Voce in debt.php
3. Commento nel test

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/03-q3-sicurezza-e-privacy/02-cosa-mostriamo-del-destinatario-nei-log.md` — Contesto


**Milestone:** [Q3 · Sicurezza e privacy](https://github.com/laraxot/module_notify_fila5/milestone/3)

## Contesto

Serve per l'assistenza, ma e' dato personale.

## Opzioni

1. Ultime 3 cifre
2. Hash
3. Completo solo a super-admin

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/03-q3-sicurezza-e-privacy/05-credenziali-provider-per-tenant-dove.md` — Contesto


**Milestone:** [Q3 · Sicurezza e privacy](https://github.com/laraxot/module_notify_fila5/milestone/3)

## Contesto

Multi-tenant con provider diversi.

## Opzioni

1. config per tenant
2. DB cifrato
3. Vault esterno

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/03-q3-sicurezza-e-privacy/06-secret-scanning-e-push-protection-su-github.md` — Contesto


**Milestone:** [Q3 · Sicurezza e privacy](https://github.com/laraxot/module_notify_fila5/milestone/3)

## Contesto

Nessuna policy scritta.

## Opzioni

1. Attivare subito
2. Solo secret scanning
3. No

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/03-q3-sicurezza-e-privacy/07-base-giuridica-per-sms-e-whatsapp-promozionali.md` — Contesto


**Milestone:** [Q3 · Sicurezza e privacy](https://github.com/laraxot/module_notify_fila5/milestone/3)

## Contesto

Serve consenso per canale (art. 130 Codice Privacy).

## Opzioni

1. Consenso registrato nel modulo
2. Gestito dall'host
3. Solo transazionali

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/03-q3-sicurezza-e-privacy/08-registro-dei-trattamenti-chi-lo-mantiene-per-notify.md` — Contesto


**Milestone:** [Q3 · Sicurezza e privacy](https://github.com/laraxot/module_notify_fila5/milestone/3)

## Contesto

Ogni canale e provider e' un trattamento.

## Opzioni

1. docs del modulo
2. Progetto host
3. Modulo Gdpr

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/04-q4-documentazione-e-knowledge/01-docs-quante-pagine-servono-davvero.md` — Contesto


**Milestone:** [Q4 · Documentazione e knowledge](https://github.com/laraxot/module_notify_fila5/milestone/4)

## Contesto

Oggi 1472 file .md in 142 cartelle.

## Opzioni

1. Max 100
2. Max 50 + wiki
3. Solo README + ADR

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/04-q4-documentazione-e-knowledge/02-wiki-github-o-docs-nel-repo.md` — Contesto


**Milestone:** [Q4 · Documentazione e knowledge](https://github.com/laraxot/module_notify_fila5/milestone/4)

## Contesto

Le docs sono nel repo; la wiki GitHub e' vuota.

## Opzioni

1. Solo repo
2. Wiki per guide utente
3. Entrambi sincronizzati

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/04-q4-documentazione-e-knowledge/03-manuale-per-ruolo-o-per-funzione.md` — Contesto


**Milestone:** [Q4 · Documentazione e knowledge](https://github.com/laraxot/module_notify_fila5/milestone/4)

## Contesto

Utenti: super-admin, operatore, sviluppatore.

## Opzioni

1. Per ruolo
2. Per funzione
3. Entrambi

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/04-q4-documentazione-e-knowledge/04-adr-formato-e-numerazione.md` — Contesto


**Milestone:** [Q4 · Documentazione e knowledge](https://github.com/laraxot/module_notify_fila5/milestone/4)

## Contesto

Serve un formato condiviso tra moduli.

## Opzioni

1. MADR
2. Formato libero
3. Come bashscripts

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/04-q4-documentazione-e-knowledge/06-frontmatter-qmd-campi-obbligatori.md` — Contesto


**Milestone:** [Q4 · Documentazione e knowledge](https://github.com/laraxot/module_notify_fila5/milestone/4)

## Contesto

Indice di ricerca QMD.

## Opzioni

1. title, type, tags, related
2. Solo title e tags
3. Nessuno

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/04-q4-documentazione-e-knowledge/07-screenshot-del-manuale-come-li-teniamo-aggiornati.md` — Contesto


**Milestone:** [Q4 · Documentazione e knowledge](https://github.com/laraxot/module_notify_fila5/milestone/4)

## Contesto

Le UI cambiano.

## Opzioni

1. Playwright automatico
2. A mano
3. Solo al rilascio

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/04-q4-documentazione-e-knowledge/08-esempi-di-codice-nelle-docs-testati.md` — Contesto


**Milestone:** [Q4 · Documentazione e knowledge](https://github.com/laraxot/module_notify_fila5/milestone/4)

## Contesto

Esempi che invecchiano.

## Opzioni

1. Estratti dai test
2. A mano
3. Nessun esempio

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/04-q4-documentazione-e-knowledge/09-docs-dei-provider-una-pagina-per-provider.md` — Contesto


**Milestone:** [Q4 · Documentazione e knowledge](https://github.com/laraxot/module_notify_fila5/milestone/4)

## Contesto

12 driver SMS, 4 WhatsApp, 3 Telegram.

## Opzioni

1. Una per provider
2. Tabella unica
3. Solo quelli supportati

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/04-q4-documentazione-e-knowledge/10-cosa-va-in-github-e-cosa-in-docs.md` — Contesto


**Milestone:** [Q4 · Documentazione e knowledge](https://github.com/laraxot/module_notify_fila5/milestone/4)

## Contesto

.github contiene contenuti di altri progetti.

## Opzioni

1. Solo template GitHub
2. Anche guide
3. Mappa in .github/README

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/05-m5-canale-mail/01-tracking-click-redirect-aperto-verso-qualunque-url.md` — Contesto


**Milestone:** [M5 · Canale Mail](https://github.com/laraxot/module_notify_fila5/milestone/5) · **Issue:** #748

## Contesto

app/Http/Controllers/NotificationTrackingController.php::trackClick fa `redirect()->away($request->input('url'))` senza controllo: chiunque puo' usare il dominio del cliente per rimandare a siti di phishing.

## Proposta di partenza

Firmare i link (URL::signedRoute) o accettare solo URL salvati nel log della notifica.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/05-m5-canale-mail/02-tracking-aperture-con-pixel-decidere-se-tenerlo.md` — Contesto


**Milestone:** [M5 · Canale Mail](https://github.com/laraxot/module_notify_fila5/milestone/5) · **Issue:** #750

## Contesto

trackOpen restituisce una GIF di tracciamento; peggiora il recapito ed e' un trattamento di dati.

## Proposta di partenza

Disattivato di default, attivabile per tenant con informativa.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/05-m5-canale-mail/03-engine-duocircle-send-e-try-duplicati.md` — Contesto


**Milestone:** [M5 · Canale Mail](https://github.com/laraxot/module_notify_fila5/milestone/5) · **Issue:** #753

## Contesto

app/Actions/Mail/Engines/Duocircle/SendDuocircleMailAction.php e TryDuocircleMailAction.php.

## Proposta di partenza

Un'azione con modalita' di prova; verificare se il provider e' ancora usato.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/05-m5-canale-mail/05-beautyemaildata-e-config-beautymail-php-pacchetto-ancora-in-.md` — Contesto


**Milestone:** [M5 · Canale Mail](https://github.com/laraxot/module_notify_fila5/milestone/5) · **Issue:** #758

## Contesto

config/beautymail.php e app/Datas/BeautyEmailData.php; riferimento unico.

## Proposta di partenza

Verificare l'uso negli host; rimuovere se morto.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/05-m5-canale-mail/06-spatieemail-ed-emaildataemail-due-mailable-generiche.md` — Contesto


**Milestone:** [M5 · Canale Mail](https://github.com/laraxot/module_notify_fila5/milestone/5) · **Issue:** #761

## Contesto

app/Emails/SpatieEmail.php e EmailDataEmail.php.

## Proposta di partenza

Una mailable generica basata sul template unico.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/05-m5-canale-mail/08-christmasgreetingmailable-e-contenuti-stagionali-nel-modulo.md` — Contesto


**Milestone:** [M5 · Canale Mail](https://github.com/laraxot/module_notify_fila5/milestone/5) · **Issue:** #766

## Contesto

app/Mail/ChristmasGreetingMailable.php e DetermineSeasonalContentViewPathAction: contenuti specifici di un progetto nel modulo condiviso.

## Proposta di partenza

Spostare nel progetto che li usa o renderli configurabili.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/05-m5-canale-mail/10-mailjet-credenziali-del-webhook-nel-percorso.md` — Contesto


**Milestone:** [M5 · Canale Mail](https://github.com/laraxot/module_notify_fila5/milestone/5) · **Issue:** #772

## Contesto

routes: `/notify/mailjet/events/{token}` e `/inbound/{provider}/{token}`: il token finisce nei log di accesso dei server.

## Proposta di partenza

Token in header o firma; rotazione documentata.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/06-m6-canale-sms/01-smsdriverenum-ha-un-solo-caso-su-dodici-driver.md` — Contesto


**Milestone:** [M6 · Canale SMS](https://github.com/laraxot/module_notify_fila5/milestone/6) · **Issue:** #775

## Contesto

app/Enums/SmsDriverEnum.php contiene solo SMSFACTOR, mentre app/Actions/SMS ha 12 azioni.

## Proposta di partenza

Enum allineato ai driver supportati, usato per scegliere l'azione.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/06-m6-canale-sms/05-config-sms-php-chiavi-per-driver-non-documentate.md` — Contesto


**Milestone:** [M6 · Canale SMS](https://github.com/laraxot/module_notify_fila5/milestone/6) · **Issue:** #784

## Contesto

Ogni driver legge chiavi diverse.

## Proposta di partenza

Tabella chiavi per driver nelle docs e validazione all'avvio.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/06-m6-canale-sms/06-traduzione-corrected-send-sms-php-in-lang-it-e-lang-de.md` — Contesto


**Milestone:** [M6 · Canale SMS](https://github.com/laraxot/module_notify_fila5/milestone/6) · **Issue:** #787

## Contesto

Cartella `corrected` dentro lang: residuo di correzione.

## Proposta di partenza

Unire nel file giusto e togliere la cartella.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/06-m6-canale-sms/07-errori-http-dei-provider-sms-messaggi-utili-e-non-sensibili.md` — Contesto


**Milestone:** [M6 · Canale SMS](https://github.com/laraxot/module_notify_fila5/milestone/6) · **Issue:** #790

## Contesto

Le eccezioni includono la risposta completa del provider.

## Proposta di partenza

Messaggio breve con codice; dettagli solo nel log mascherato.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/06-m6-canale-sms/08-timeout-e-retry-per-le-chiamate-http-sms.md` — Contesto


**Milestone:** [M6 · Canale SMS](https://github.com/laraxot/module_notify_fila5/milestone/6) · **Issue:** #793

## Contesto

Http:: senza timeout esplicito in diversi driver.

## Proposta di partenza

Timeout e retry su errori transitori uguali per tutti i driver.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/06-m6-canale-sms/10-invio-sms-a-lista-risultato-per-destinatario.md` — Contesto


**Milestone:** [M6 · Canale SMS](https://github.com/laraxot/module_notify_fila5/milestone/6) · **Issue:** #798

## Contesto

Esiste SendNotificationBulkResultData ma gli SMS non lo usano.

## Proposta di partenza

Esito per destinatario anche per invii multipli.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/07-m7-telegram-whatsapp-e-push/01-whatsappdriverenum-non-corrisponde-alle-azioni.md` — Contesto


**Milestone:** [M7 · Telegram, WhatsApp e Push](https://github.com/laraxot/module_notify_fila5/milestone/7) · **Issue:** #801

## Contesto

Enum: twilio, messagebird, vonage, infobip; azioni: 360dialog, facebook, twilio, vonage.

## Proposta di partenza

Allineare enum e azioni ai provider supportati.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/07-m7-telegram-whatsapp-e-push/02-telegramdriverenum-con-quattro-casi-per-tre-azioni.md` — Contesto


**Milestone:** [M7 · Telegram, WhatsApp e Push](https://github.com/laraxot/module_notify_fila5/milestone/7) · **Issue:** #803

## Contesto

Casi telegram, botapi, laravel-telegram (+1) contro Botman, Nutgram, Official.

## Proposta di partenza

Allineare dopo la scelta del provider unico.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/07-m7-telegram-whatsapp-e-push/03-webhook-telegram-commentato-in-routes.md` — Contesto


**Milestone:** [M7 · Telegram, WhatsApp e Push](https://github.com/laraxot/module_notify_fila5/milestone/7) · **Issue:** #806

## Contesto

routes: rotte `/telegram/webhook/` presenti solo in un commento.

## Proposta di partenza

Togliere il commento o implementare il webhook con segreto.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/07-m7-telegram-whatsapp-e-push/04-config-telegram-php-e-config-whatsapp-php-chiavi-e-default.md` — Contesto


**Milestone:** [M7 · Telegram, WhatsApp e Push](https://github.com/laraxot/module_notify_fila5/milestone/7) · **Issue:** #808

## Contesto

Chiavi non documentate, default vuoti.

## Proposta di partenza

Documentare e validare.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/07-m7-telegram-whatsapp-e-push/05-firebaseandroidnotification-solo-android.md` — Contesto


**Milestone:** [M7 · Telegram, WhatsApp e Push](https://github.com/laraxot/module_notify_fila5/milestone/7) · **Issue:** #811

## Contesto

app/Notifications/FirebaseAndroidNotification.php; iOS e web non coperti.

## Proposta di partenza

Notifica push unica con opzioni per piattaforma.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/07-m7-telegram-whatsapp-e-push/06-pushnotificationdebugdata-in-produzione.md` — Contesto


**Milestone:** [M7 · Telegram, WhatsApp e Push](https://github.com/laraxot/module_notify_fila5/milestone/7) · **Issue:** #813

## Contesto

app/Datas/PushNotificationDebugData.php raccoglie dati di debug degli invii.

## Proposta di partenza

Usarlo solo con flag debug.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/07-m7-telegram-whatsapp-e-push/07-pagine-prova-push-doppie.md` — Contesto


**Milestone:** [M7 · Telegram, WhatsApp e Push](https://github.com/laraxot/module_notify_fila5/milestone/7) · **Issue:** #816

## Contesto

SendPushNotification.php, SendPushNotificationPage.php, SendFirebasePushNotificationPage.php.

## Proposta di partenza

Una pagina.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/07-m7-telegram-whatsapp-e-push/08-pagine-prova-telegram-doppie.md` — Contesto


**Milestone:** [M7 · Telegram, WhatsApp e Push](https://github.com/laraxot/module_notify_fila5/milestone/7) · **Issue:** #819

## Contesto

SendTelegram.php e SendTelegramPage.php.

## Proposta di partenza

Una pagina.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/07-m7-telegram-whatsapp-e-push/09-slack-canale-non-dichiarato-tra-i-supportati.md` — Contesto


**Milestone:** [M7 · Telegram, WhatsApp e Push](https://github.com/laraxot/module_notify_fila5/milestone/7) · **Issue:** #822

## Contesto

SlackNotification.php e SlackNotificationPage.php esistono, ma nessun canale Slack nelle docs o negli enum.

## Proposta di partenza

Decidere: canale supportato (con test) o rimosso.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/07-m7-telegram-whatsapp-e-push/10-dipendenze-composer-dei-provider-messaggistica.md` — Contesto


**Milestone:** [M7 · Telegram, WhatsApp e Push](https://github.com/laraxot/module_notify_fila5/milestone/7) · **Issue:** #824

## Contesto

composer.json richiede irazasyed/telegram-bot-sdk e laravel-notification-channels/telegram oltre a Botman/Nutgram.

## Proposta di partenza

Tenere solo le librerie del provider scelto.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/08-m8-template-i18n-e-contenuti/01-lingue-incomplete-es-21-file-fr-pt-zh-2-pl-ru-hi-1.md` — Contesto


**Milestone:** [M8 · Template, i18n e contenuti](https://github.com/laraxot/module_notify_fila5/milestone/8) · **Issue:** #827

## Contesto

lang/it 92 file, de 60, en 50, es 21, fr 2, pt 2, zh 2, pl 1, ru 1, hi 1.

## Proposta di partenza

Decidere le lingue supportate; completare o togliere le altre.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/08-m8-template-i18n-e-contenuti/02-lang-en-ha-42-file-in-meno-di-lang-it.md` — Contesto


**Milestone:** [M8 · Template, i18n e contenuti](https://github.com/laraxot/module_notify_fila5/milestone/8) · **Issue:** #830

## Contesto

it 92 file, en 50: etichette inglesi mancanti.

## Proposta di partenza

Generare le chiavi mancanti e tradurle.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/08-m8-template-i18n-e-contenuti/03-file-di-lingua-doppi-per-lo-stesso-concetto.md` — Contesto


**Milestone:** [M8 · Template, i18n e contenuti](https://github.com/laraxot/module_notify_fila5/milestone/8) · **Issue:** #832

## Contesto

lang/de: contact-column.php, contact_type.php, contact_type_enum.php, contact-type-enum.php; notification_channel.php, notification_channels.php, notification_channel_enum.php.

## Proposta di partenza

Un file per concetto, nomi in snake_case.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/08-m8-template-i18n-e-contenuti/04-analyzetranslationfiles-comando-con-9-mixed.md` — Contesto


**Milestone:** [M8 · Template, i18n e contenuti](https://github.com/laraxot/module_notify_fila5/milestone/8) · **Issue:** #835

## Contesto

app/Console/Commands/AnalyzeTranslationFiles.php.

## Proposta di partenza

Tipizzare o sostituire con un test di completezza.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/08-m8-template-i18n-e-contenuti/05-variabili-dei-template-documentate-per-tipo-di-notifica.md` — Contesto


**Milestone:** [M8 · Template, i18n e contenuti](https://github.com/laraxot/module_notify_fila5/milestone/8) · **Issue:** #838

## Contesto

Chi scrive un template non sa quali variabili esistono.

## Proposta di partenza

Ogni tipo di notifica dichiara le sue variabili (Data) e le espone all'editor.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/08-m8-template-i18n-e-contenuti/06-template-mancanti-per-una-lingua-fallback-esplicito.md` — Contesto


**Milestone:** [M8 · Template, i18n e contenuti](https://github.com/laraxot/module_notify_fila5/milestone/8) · **Issue:** #841

## Contesto

Comportamento non definito se manca la traduzione del template.

## Proposta di partenza

Fallback alla lingua di default con avviso nel log.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/08-m8-template-i18n-e-contenuti/07-notificationtemplate-18-mixed.md` — Contesto


**Milestone:** [M8 · Template, i18n e contenuti](https://github.com/laraxot/module_notify_fila5/milestone/8) · **Issue:** #843

## Contesto

app/Models/NotificationTemplate.php.

## Proposta di partenza

Cast e tipi precisi per corpo, canali, variabili.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/08-m8-template-i18n-e-contenuti/08-contenuti-di-esempio-in-resources-views-emails-samples.md` — Contesto


**Milestone:** [M8 · Template, i18n e contenuti](https://github.com/laraxot/module_notify_fila5/milestone/8) · **Issue:** #846

## Contesto

Esempi mescolati ai template reali.

## Proposta di partenza

Spostarli nelle docs o nei test.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/08-m8-template-i18n-e-contenuti/09-oggetto-delle-mail-tradotto-e-con-variabili.md` — Contesto


**Milestone:** [M8 · Template, i18n e contenuti](https://github.com/laraxot/module_notify_fila5/milestone/8) · **Issue:** #848

## Contesto

Oggetti fissi in alcuni mailable.

## Proposta di partenza

Oggetto dal template, tradotto.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/08-m8-template-i18n-e-contenuti/10-formati-di-data-e-numero-per-lingua-nei-template.md` — Contesto


**Milestone:** [M8 · Template, i18n e contenuti](https://github.com/laraxot/module_notify_fila5/milestone/8) · **Issue:** #850

## Contesto

Date formattate a mano.

## Proposta di partenza

Helper di formattazione per locale.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/09-m9-filament-admin-e-ux/01-settingpage-impostazioni-notify-senza-validazione.md` — Contesto


**Milestone:** [M9 · Filament admin e UX](https://github.com/laraxot/module_notify_fila5/milestone/9) · **Issue:** #853

## Contesto

app/Filament/Pages/SettingPage.php.

## Proposta di partenza

Validazione dei campi e test di salvataggio.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/09-m9-filament-admin-e-ux/02-dashboard-notify-vuota-o-generica.md` — Contesto


**Milestone:** [M9 · Filament admin e UX](https://github.com/laraxot/module_notify_fila5/milestone/9) · **Issue:** #856

## Contesto

app/Filament/Pages/Dashboard.php.

## Proposta di partenza

Widget con stato invii (vedi Q9).

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/09-m9-filament-admin-e-ux/03-viste-filament-custom-in-resources-views-filament.md` — Contesto


**Milestone:** [M9 · Filament admin e UX](https://github.com/laraxot/module_notify_fila5/milestone/9) · **Issue:** #858

## Contesto

Cartelle clusters, components, pages, resources, tables: da verificare se usano le basi XotBase.

## Proposta di partenza

Ridurre le viste custom dove Filament basta.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/09-m9-filament-admin-e-ux/05-azioni-di-riga-con-conferma-per-gli-invii.md` — Contesto


**Milestone:** [M9 · Filament admin e UX](https://github.com/laraxot/module_notify_fila5/milestone/9) · **Issue:** #862

## Contesto

Inviare da Filament deve chiedere conferma.

## Proposta di partenza

requiresConfirmation su ogni azione che invia.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/09-m9-filament-admin-e-ux/06-messaggi-di-errore-leggibili-nel-pannello.md` — Contesto


**Milestone:** [M9 · Filament admin e UX](https://github.com/laraxot/module_notify_fila5/milestone/9) · **Issue:** #865

## Contesto

Errori dei provider mostrati grezzi.

## Proposta di partenza

Notifica Filament con testo tradotto e codice.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/09-m9-filament-admin-e-ux/07-navigazione-gruppi-e-ordine-del-menu-notify.md` — Contesto


**Milestone:** [M9 · Filament admin e UX](https://github.com/laraxot/module_notify_fila5/milestone/9) · **Issue:** #868

## Contesto

Molte voci senza gruppo coerente.

## Proposta di partenza

Gruppi: Invii, Template, Contatti, Impostazioni, Prove.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/09-m9-filament-admin-e-ux/08-accessibilita-delle-pagine-custom.md` — Contesto


**Milestone:** [M9 · Filament admin e UX](https://github.com/laraxot/module_notify_fila5/milestone/9) · **Issue:** #870

## Contesto

Pagine custom senza etichette ARIA verificate.

## Proposta di partenza

Verifica con axe sulle pagine principali.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/09-m9-filament-admin-e-ux/09-tabelle-colonne-ricercabili-e-ordinabili-coerenti.md` — Contesto


**Milestone:** [M9 · Filament admin e UX](https://github.com/laraxot/module_notify_fila5/milestone/9) · **Issue:** #873

## Contesto

Ogni risorsa decide da sola.

## Proposta di partenza

Regola comune e test di smoke.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/09-m9-filament-admin-e-ux/10-screenshot-automatici-delle-pagine-per-il-manuale.md` — Contesto


**Milestone:** [M9 · Filament admin e UX](https://github.com/laraxot/module_notify_fila5/milestone/9) · **Issue:** #876

## Contesto

Il manuale (Q4) richiede screenshot aggiornati.

## Proposta di partenza

Script Playwright che fotografa le pagine principali.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/10-m10-merge-sync-e-igiene-repo/01-marcatori-di-conflitto-in-36-file.md` — Contesto


**Milestone:** [M10 · Merge, sync e igiene repo](https://github.com/laraxot/module_notify_fila5/milestone/10) · **Issue:** #877

## Contesto

grep `<<<<<<<`/`>>>>>>>` trova 36 file, soprattutto docs/wiki, docs/digests, docs/bmad, docs/project, docs/contracts.

## Proposta di partenza

Risolvere ogni conflitto leggendo i due lati.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/10-m10-merge-sync-e-igiene-repo/02-controllo-in-ci-contro-i-marcatori-di-conflitto.md` — Contesto


**Milestone:** [M10 · Merge, sync e igiene repo](https://github.com/laraxot/module_notify_fila5/milestone/10) · **Issue:** #880

## Contesto

I marcatori arrivano su dev senza segnalazione.

## Proposta di partenza

Passo CI che fallisce se trova marcatori.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/10-m10-merge-sync-e-igiene-repo/04-sync-con-laraxot-dev-procedura-scritta.md` — Contesto


**Milestone:** [M10 · Merge, sync e igiene repo](https://github.com/laraxot/module_notify_fila5/milestone/10) · **Issue:** #885

## Contesto

Merge frequenti da laraxot/dev con conflitti.

## Proposta di partenza

Procedura passo passo nelle docs (pull, conflitti, verifica).

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/10-m10-merge-sync-e-igiene-repo/05-file-grandi-o-binari-tracciati.md` — Contesto


**Milestone:** [M10 · Merge, sync e igiene repo](https://github.com/laraxot/module_notify_fila5/milestone/10) · **Issue:** #888

## Contesto

Esempio ruvector.db (vedi issue dedicata); da cercare altri binari.

## Proposta di partenza

Elenco dei file > 1 MB e decisione per ciascuno.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/10-m10-merge-sync-e-igiene-repo/06-gitignore-del-modulo-casi-mancanti.md` — Contesto


**Milestone:** [M10 · Merge, sync e igiene repo](https://github.com/laraxot/module_notify_fila5/milestone/10) · **Issue:** #891

## Contesto

File .up, .test, db locali finiscono nel repo.

## Proposta di partenza

Aggiornare .gitignore.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/10-m10-merge-sync-e-igiene-repo/07-nomi-file-che-differiscono-solo-per-maiuscole-controllo-in-c.md` — Contesto


**Milestone:** [M10 · Merge, sync e igiene repo](https://github.com/laraxot/module_notify_fila5/milestone/10) · **Issue:** #893

## Contesto

Coppie come NotificationLog.php.up / notificationlog.php.up.

## Proposta di partenza

Script CI che rileva collisioni di maiuscole.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/10-m10-merge-sync-e-igiene-repo/09-template-issue-e-pr-del-modulo.md` — Contesto


**Milestone:** [M10 · Merge, sync e igiene repo](https://github.com/laraxot/module_notify_fila5/milestone/10) · **Issue:** #898

## Contesto

.github/ISSUE_TEMPLATE e pull_request_template esistono ma includono contenuti di altri progetti.

## Proposta di partenza

Template specifici per Notify.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/10-m10-merge-sync-e-igiene-repo/10-branch-protection-su-dev.md` — Contesto


**Milestone:** [M10 · Merge, sync e igiene repo](https://github.com/laraxot/module_notify_fila5/milestone/10) · **Issue:** #900

## Contesto

Push diretti senza controlli.

## Proposta di partenza

Proteggere dev con CI obbligatoria (quando la CI esiste).

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/11-q5-provider-telegram/01-telegram-botman-test-del-payload-e-degli-errori.md` — Contesto


**Milestone:** [Q5 · Provider Telegram](https://github.com/laraxot/module_notify_fila5/milestone/11) · **Issue:** #907

## Contesto

app/Actions/Telegram/SendBotmanTelegramAction.php (176 righe) senza test dedicato del payload.

## Proposta di partenza

Test con Http::fake su successo, chat_id errato, token scaduto.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/11-q5-provider-telegram/02-telegram-nutgram-test-del-payload-e-degli-errori.md` — Contesto


**Milestone:** [Q5 · Provider Telegram](https://github.com/laraxot/module_notify_fila5/milestone/11) · **Issue:** #910

## Contesto

app/Actions/Telegram/SendNutgramTelegramAction.php (172 righe).

## Proposta di partenza

Stessi casi del test Botman, stesso dataset.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/11-q5-provider-telegram/03-telegram-api-ufficiale-test-del-payload-e-degli-errori.md` — Contesto


**Milestone:** [Q5 · Provider Telegram](https://github.com/laraxot/module_notify_fila5/milestone/11) · **Issue:** #913

## Contesto

app/Actions/Telegram/SendOfficialTelegramAction.php (172 righe).

## Proposta di partenza

Stessi casi, piu' messaggi oltre 4096 caratteri.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/11-q5-provider-telegram/04-telegram-messaggi-oltre-4096-caratteri.md` — Contesto


**Milestone:** [Q5 · Provider Telegram](https://github.com/laraxot/module_notify_fila5/milestone/11) · **Issue:** #915

## Contesto

L'API rifiuta testi piu' lunghi.

## Proposta di partenza

Spezzare in piu' messaggi o rifiutare con errore chiaro.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/11-q5-provider-telegram/05-telegram-parse-mode-e-caratteri-speciali.md` — Contesto


**Milestone:** [Q5 · Provider Telegram](https://github.com/laraxot/module_notify_fila5/milestone/11) · **Issue:** #918

## Contesto

Markdown/HTML di Telegram fallisce con caratteri non escapati.

## Proposta di partenza

Escape centralizzato secondo il parse_mode.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/11-q5-provider-telegram/06-telegram-rate-limit-30-messaggi-al-secondo-per-bot.md` — Contesto


**Milestone:** [Q5 · Provider Telegram](https://github.com/laraxot/module_notify_fila5/milestone/11) · **Issue:** #920

## Contesto

Invii a molti utenti superano il limite.

## Proposta di partenza

Throttle nel job.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/11-q5-provider-telegram/07-telegram-chat-id-del-destinatario-da-routenotificationfortel.md` — Contesto


**Milestone:** [Q5 · Provider Telegram](https://github.com/laraxot/module_notify_fila5/milestone/11) · **Issue:** #922

## Contesto

Notifications/Channels/TelegramChannel lancia Exception se manca il metodo.

## Proposta di partenza

Contratto sul notifiable e messaggio chiaro.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/11-q5-provider-telegram/08-telegram-token-del-bot-per-tenant.md` — Contesto


**Milestone:** [Q5 · Provider Telegram](https://github.com/laraxot/module_notify_fila5/milestone/11) · **Issue:** #925

## Contesto

Un solo token in config/telegram.php.

## Proposta di partenza

Token per tenant dalla config del tenant.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/11-q5-provider-telegram/09-telegram-invio-di-file-e-immagini.md` — Contesto


**Milestone:** [Q5 · Provider Telegram](https://github.com/laraxot/module_notify_fila5/milestone/11) · **Issue:** #927

## Contesto

TelegramData gestisce solo testo.

## Proposta di partenza

Supporto sendDocument/sendPhoto con limiti di dimensione.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/11-q5-provider-telegram/10-telegram-telegramdata-tipizzato.md` — Contesto


**Milestone:** [Q5 · Provider Telegram](https://github.com/laraxot/module_notify_fila5/milestone/11) · **Issue:** #929

## Contesto

app/Datas/TelegramData.php: verificare campi e tipi rispetto all'API.

## Proposta di partenza

Campi precisi (chat_id, text, parse_mode, reply_markup).

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/12-q6-provider-whatsapp/01-whatsapp-360dialog-test-del-payload-e-degli-errori.md` — Contesto


**Milestone:** [Q6 · Provider WhatsApp](https://github.com/laraxot/module_notify_fila5/milestone/12) · **Issue:** #930

## Contesto

app/Actions/WhatsApp/Send360dialogWhatsAppAction.php (183 righe, 8 mixed).

## Proposta di partenza

Test con Http::fake su successo, numero non valido, template non approvato.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/12-q6-provider-whatsapp/02-whatsapp-meta-facebook-test-del-payload-e-degli-errori.md` — Contesto


**Milestone:** [Q6 · Provider WhatsApp](https://github.com/laraxot/module_notify_fila5/milestone/12) · **Issue:** #932

## Contesto

SendFacebookWhatsAppAction.php (169 righe, 7 mixed).

## Proposta di partenza

Stessi casi.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/12-q6-provider-whatsapp/03-whatsapp-twilio-test-del-payload-e-degli-errori.md` — Contesto


**Milestone:** [Q6 · Provider WhatsApp](https://github.com/laraxot/module_notify_fila5/milestone/12) · **Issue:** #934

## Contesto

SendTwilioWhatsAppAction.php (154 righe).

## Proposta di partenza

Stessi casi.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/12-q6-provider-whatsapp/04-whatsapp-vonage-test-del-payload-e-degli-errori.md` — Contesto


**Milestone:** [Q6 · Provider WhatsApp](https://github.com/laraxot/module_notify_fila5/milestone/12) · **Issue:** #935

## Contesto

SendVonageWhatsAppAction.php (188 righe).

## Proposta di partenza

Stessi casi.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/12-q6-provider-whatsapp/05-whatsapp-numero-destinatario-in-formato-e-164-senza.md` — Contesto


**Milestone:** [Q6 · Provider WhatsApp](https://github.com/laraxot/module_notify_fila5/milestone/12) · **Issue:** #937

## Contesto

Ogni provider vuole un formato diverso.

## Proposta di partenza

Normalizzazione unica e adattamento per provider.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/12-q6-provider-whatsapp/06-whatsapp-messaggi-con-media-documenti-immagini.md` — Contesto


**Milestone:** [Q6 · Provider WhatsApp](https://github.com/laraxot/module_notify_fila5/milestone/12) · **Issue:** #938

## Contesto

WhatsAppData gestisce solo testo.

## Proposta di partenza

Supporto media con link pubblico e tipo MIME.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/12-q6-provider-whatsapp/07-whatsapp-stati-di-consegna-e-lettura-dal-webhook.md` — Contesto


**Milestone:** [Q6 · Provider WhatsApp](https://github.com/laraxot/module_notify_fila5/milestone/12) · **Issue:** #940

## Contesto

Nessun webhook di stato.

## Proposta di partenza

Endpoint autenticato che aggiorna il log (sent, delivered, read, failed).

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/12-q6-provider-whatsapp/08-whatsapp-parametri-dei-template-e-lingua.md` — Contesto


**Milestone:** [Q6 · Provider WhatsApp](https://github.com/laraxot/module_notify_fila5/milestone/12) · **Issue:** #941

## Contesto

I template Meta richiedono lingua e parametri in ordine.

## Proposta di partenza

WhatsAppTemplateData con nome, lingua, parametri.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/12-q6-provider-whatsapp/09-whatsapp-credenziali-per-tenant.md` — Contesto


**Milestone:** [Q6 · Provider WhatsApp](https://github.com/laraxot/module_notify_fila5/milestone/12) · **Issue:** #943

## Contesto

Credenziali in config/whatsapp.php globali.

## Proposta di partenza

Credenziali per tenant.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/12-q6-provider-whatsapp/10-whatsapp-errori-di-qualita-del-numero-rating-meta.md` — Contesto


**Milestone:** [Q6 · Provider WhatsApp](https://github.com/laraxot/module_notify_fila5/milestone/12) · **Issue:** #944

## Contesto

Meta limita i numeri con bassa qualità.

## Proposta di partenza

Leggere e mostrare lo stato del numero in Filament.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/13-q7-mail-pec-e-allegati/01-pec-invio-con-un-trasporto-dedicato.md` — Contesto


**Milestone:** [Q7 · Mail, PEC e allegati](https://github.com/laraxot/module_notify_fila5/milestone/13) · **Issue:** #945

## Contesto

ContactTypeEnum ha il caso PEC ma nessuna azione invia PEC.

## Proposta di partenza

Trasporto SMTP PEC configurabile per tenant e azione di invio.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/13-q7-mail-pec-e-allegati/02-pec-ricevute-di-accettazione-e-consegna.md` — Contesto


**Milestone:** [Q7 · Mail, PEC e allegati](https://github.com/laraxot/module_notify_fila5/milestone/13) · **Issue:** #947

## Contesto

Il valore legale della PEC sta nelle ricevute.

## Proposta di partenza

Lettura IMAP delle ricevute e collegamento al log.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/13-q7-mail-pec-e-allegati/03-pec-conservazione-di-ricevute-e-messaggi.md` — Contesto


**Milestone:** [Q7 · Mail, PEC e allegati](https://github.com/laraxot/module_notify_fila5/milestone/13) · **Issue:** #949

## Contesto

Le ricevute vanno conservate.

## Proposta di partenza

Salvataggio .eml delle ricevute nel media del tenant.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/13-q7-mail-pec-e-allegati/04-allegati-limite-di-dimensione-totale.md` — Contesto


**Milestone:** [Q7 · Mail, PEC e allegati](https://github.com/laraxot/module_notify_fila5/milestone/13) · **Issue:** #950

## Contesto

Nessun controllo prima dell'invio.

## Proposta di partenza

Limite configurabile; oltre, link di download.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/13-q7-mail-pec-e-allegati/05-allegati-controllo-del-tipo-mime.md` — Contesto


**Milestone:** [Q7 · Mail, PEC e allegati](https://github.com/laraxot/module_notify_fila5/milestone/13) · **Issue:** #952

## Contesto

Il tipo arriva dal nome file.

## Proposta di partenza

Rilevare il MIME dal contenuto e bloccare eseguibili.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/13-q7-mail-pec-e-allegati/06-notifytheme-attachment-pdf-generazione-pdf-degli-allegati.md` — Contesto


**Milestone:** [Q7 · Mail, PEC e allegati](https://github.com/laraxot/module_notify_fila5/milestone/13) · **Issue:** #954

## Contesto

app/Actions/NotifyTheme/Attachment/Pdf.php dipende da NotifyTheme (in dismissione).

## Proposta di partenza

Spostare la generazione PDF su un'azione indipendente dal tema.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/13-q7-mail-pec-e-allegati/07-allegati-inline-immagini-nel-corpo.md` — Contesto


**Milestone:** [Q7 · Mail, PEC e allegati](https://github.com/laraxot/module_notify_fila5/milestone/13) · **Issue:** #955

## Contesto

Le immagini del layout sono link esterni.

## Proposta di partenza

Supporto CID per loghi nel layout.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/13-q7-mail-pec-e-allegati/08-esito-della-consegna-mail-nel-log.md` — Contesto


**Milestone:** [Q7 · Mail, PEC e allegati](https://github.com/laraxot/module_notify_fila5/milestone/13) · **Issue:** #957

## Contesto

MailDeliveryEventData esiste; collegamento al log da verificare.

## Proposta di partenza

Ogni evento aggiorna la riga dell'invio.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/13-q7-mail-pec-e-allegati/09-indirizzo-reply-to-e-mittente-per-tenant.md` — Contesto


**Milestone:** [Q7 · Mail, PEC e allegati](https://github.com/laraxot/module_notify_fila5/milestone/13) · **Issue:** #958

## Contesto

Mittente fisso in config.

## Proposta di partenza

From e Reply-To per tenant con verifica del dominio.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/13-q7-mail-pec-e-allegati/10-invio-aws-ses-pagina-di-prova-senza-azione-di-produzione.md` — Contesto


**Milestone:** [Q7 · Mail, PEC e allegati](https://github.com/laraxot/module_notify_fila5/milestone/13) · **Issue:** #960

## Contesto

Clusters/Test/Pages/SendAwsEmailPage.php esiste, ma nessuna azione SES usata dai flussi reali.

## Proposta di partenza

Decidere: trasporto SES supportato (config + test) o pagina tolta.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/14-q8-sms-e-netfun/01-netfun-mb-convert-encoding-del-testo.md` — Contesto


**Milestone:** [Q8 · SMS e Netfun](https://github.com/laraxot/module_notify_fila5/milestone/14) · **Issue:** #962

## Contesto

SendNetfunSMSAction usa Safe\mb_convert_encoding: verificare la codifica attesa dall'API e gli accenti.

## Proposta di partenza

Test con testo accentato ed emoji.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/14-q8-sms-e-netfun/02-netfun-messaggio-di-errore-con-numero-di-riga.md` — Contesto


**Milestone:** [Q8 · SMS e Netfun](https://github.com/laraxot/module_notify_fila5/milestone/14) · **Issue:** #963

## Contesto

SendNetfunSMSAction:106 compone il messaggio con `__LINE__` e nome classe.

## Proposta di partenza

Messaggio utente pulito; dettagli tecnici nel log.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/14-q8-sms-e-netfun/03-netfun-issuccessfulresponse-basato-su-testo.md` — Contesto


**Milestone:** [Q8 · SMS e Netfun](https://github.com/laraxot/module_notify_fila5/milestone/14) · **Issue:** #965

## Contesto

Controllo di successo su status code e testo della risposta.

## Proposta di partenza

Parsing tipizzato della risposta (NetfunSmsResponseData).

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/14-q8-sms-e-netfun/04-netfun-credenziali-e-mittente-per-tenant.md` — Contesto


**Milestone:** [Q8 · SMS e Netfun](https://github.com/laraxot/module_notify_fila5/milestone/14) · **Issue:** #967

## Contesto

Configurazione globale.

## Proposta di partenza

Lettura dalla config del tenant.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/14-q8-sms-e-netfun/05-quattro-contratti-sms-in-tre-cartelle.md` — Contesto


**Milestone:** [Q8 · SMS e Netfun](https://github.com/laraxot/module_notify_fila5/milestone/14) · **Issue:** #969

## Contesto

SmsActionContract in app/Contracts, app/Contracts/SMS e app/Models/Contracts; piu' SmsProviderContract.

## Proposta di partenza

Un contratto in app/Contracts.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/14-q8-sms-e-netfun/07-plivo-nexmo-smsfactor-provider-ancora-usati.md` — Contesto


**Milestone:** [Q8 · SMS e Netfun](https://github.com/laraxot/module_notify_fila5/milestone/14) · **Issue:** #983

## Contesto

SendPlivoSMSAction, SendNexmoSMSAction, SendSmsFactorSMSAction senza uso documentato.

## Proposta di partenza

Verificare negli host; togliere quelli non usati.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/14-q8-sms-e-netfun/08-sms-numeri-in-blacklist-opt-out-stop.md` — Contesto


**Milestone:** [Q8 · SMS e Netfun](https://github.com/laraxot/module_notify_fila5/milestone/14) · **Issue:** #985

## Contesto

Chi risponde STOP non deve ricevere altri SMS.

## Proposta di partenza

Lista opt-out per numero controllata prima dell'invio.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/14-q8-sms-e-netfun/10-sms-anteprima-con-conteggio-caratteri-in-filament.md` — Contesto


**Milestone:** [Q8 · SMS e Netfun](https://github.com/laraxot/module_notify_fila5/milestone/14) · **Issue:** #990

## Contesto

Chi scrive non vede segmenti e costo.

## Proposta di partenza

Contatore nel form di invio.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/15-q9-merge-laraxot-dev-e-debito-tecnico/01-verifica-post-merge-cosa-controllare-dopo-ogni-sync.md` — Contesto


**Milestone:** [Q9 · Merge laraxot/dev e debito tecnico](https://github.com/laraxot/module_notify_fila5/milestone/15) · **Issue:** #992

## Contesto

Ogni merge da laraxot/dev ha lasciato residui (marcatori, .up, file doppi).

## Proposta di partenza

Checklist eseguibile (script) dopo il merge.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/15-q9-merge-laraxot-dev-e-debito-tecnico/02-file-con-nomi-in-minuscolo-duplicati-dopo-merge.md` — Contesto


**Milestone:** [Q9 · Merge laraxot/dev e debito tecnico](https://github.com/laraxot/module_notify_fila5/milestone/15) · **Issue:** #995

## Contesto

Coppie come notificationlog.php.up/NotificationLog.php.up nate da merge.

## Proposta di partenza

Capire l'origine (core.ignorecase) e impostare il repo.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/15-q9-merge-laraxot-dev-e-debito-tecnico/03-docs-digests-e-bmad-con-contenuti-duplicati-dopo-merge.md` — Contesto


**Milestone:** [Q9 · Merge laraxot/dev e debito tecnico](https://github.com/laraxot/module_notify_fila5/milestone/15) · **Issue:** #997

## Contesto

docs/digests e docs/bmad contenevano marcatori di conflitto.

## Proposta di partenza

Ridurre a un indice e storie attive.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/15-q9-merge-laraxot-dev-e-debito-tecnico/04-test-che-dipendono-da-classi-rinominate-upstream.md` — Contesto


**Milestone:** [Q9 · Merge laraxot/dev e debito tecnico](https://github.com/laraxot/module_notify_fila5/milestone/15) · **Issue:** #999

## Contesto

Esempio: GetTenantConfigValueAction assente in alcuni host.

## Proposta di partenza

Elenco delle dipendenze da altri moduli con versione minima.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/15-q9-merge-laraxot-dev-e-debito-tecnico/05-migrazioni-duplicate-o-archiviate.md` — Contesto


**Milestone:** [Q9 · Merge laraxot/dev e debito tecnico](https://github.com/laraxot/module_notify_fila5/milestone/15) · **Issue:** #1001

## Contesto

Storico di cartelle di migrazioni archiviate (issue #33 chiusa).

## Proposta di partenza

Verificare che non restino migrazioni doppie per la stessa tabella.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/15-q9-merge-laraxot-dev-e-debito-tecnico/06-config-doppie-config-php-e-notify-php.md` — Contesto


**Milestone:** [Q9 · Merge laraxot/dev e debito tecnico](https://github.com/laraxot/module_notify_fila5/milestone/15) · **Issue:** #1004

## Contesto

config/config.php e config/notify.php.

## Proposta di partenza

Una sola config del modulo.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/15-q9-merge-laraxot-dev-e-debito-tecnico/07-workspace-vs-code-nel-repo.md` — Contesto


**Milestone:** [Q9 · Merge laraxot/dev e debito tecnico](https://github.com/laraxot/module_notify_fila5/milestone/15) · **Issue:** #1006

## Contesto

_module_notify_fila5.code-workspace e _notify.code-workspace.

## Proposta di partenza

Toglierli o tenerne uno documentato.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/15-q9-merge-laraxot-dev-e-debito-tecnico/08-package-json-tailwind-e-vite-nel-modulo.md` — Contesto


**Milestone:** [Q9 · Merge laraxot/dev e debito tecnico](https://github.com/laraxot/module_notify_fila5/milestone/15) · **Issue:** #1008

## Contesto

package.json, tailwind.config.js, vite.config.js, postcss.config.js: build frontend del modulo usata?

## Proposta di partenza

Verificare; togliere se gli asset arrivano dal tema.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/15-q9-merge-laraxot-dev-e-debito-tecnico/09-composer-json-dipendenze-senza-versione.md` — Contesto


**Milestone:** [Q9 · Merge laraxot/dev e debito tecnico](https://github.com/laraxot/module_notify_fila5/milestone/15) · **Issue:** #1010

## Contesto

aws/aws-sdk-php "*", irazasyed/telegram-bot-sdk "*", laravel-notification-channels/telegram "*".

## Proposta di partenza

Vincoli di versione espliciti.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/15-q9-merge-laraxot-dev-e-debito-tecnico/10-getting-started-md-e-readme-contenuti-sovrapposti.md` — Contesto


**Milestone:** [Q9 · Merge laraxot/dev e debito tecnico](https://github.com/laraxot/module_notify_fila5/milestone/15) · **Issue:** #1013

## Contesto

Due guide d'ingresso.

## Proposta di partenza

Unire nel README.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/16-q10-multi-tenancy-configurazione-e-runtime/01-tenantnotifiable-modello-eloquent-separato-da-notification.md` — Contesto


**Milestone:** [Q10 · Multi-tenancy, configurazione e runtime](https://github.com/laraxot/module_notify_fila5/milestone/16) · **Issue:** #1015

## Contesto

app/Models/TenantNotifiable.php con relazioni notifications/read/unread proprie.

## Proposta di partenza

Chiarire il ruolo rispetto alle notifiche database standard.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/16-q10-multi-tenancy-configurazione-e-runtime/02-hastenantnotifications-scope-globale-sul-tenant.md` — Contesto


**Milestone:** [Q10 · Multi-tenancy, configurazione e runtime](https://github.com/laraxot/module_notify_fila5/milestone/16) · **Issue:** #1017

## Contesto

Il trait aggiunge uno scope globale e imposta il tenant alla creazione.

## Proposta di partenza

Test che un tenant non vede le notifiche di un altro.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/16-q10-multi-tenancy-configurazione-e-runtime/03-configurazione-provider-per-tenant-un-solo-punto-d-accesso.md` — Contesto


**Milestone:** [Q10 · Multi-tenancy, configurazione e runtime](https://github.com/laraxot/module_notify_fila5/milestone/16) · **Issue:** #1019

## Contesto

Oggi config globale, ConfigHelper, MergesNotifyConfigFromEnv e azione Tenant.

## Proposta di partenza

Un'azione `GetNotifyProviderConfigAction(tenant, canale)` tipizzata.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/16-q10-multi-tenancy-configurazione-e-runtime/04-mail-per-tenant-notifyserviceprovider-legge-la-config-al-boo.md` — Contesto


**Milestone:** [Q10 · Multi-tenancy, configurazione e runtime](https://github.com/laraxot/module_notify_fila5/milestone/16) · **Issue:** #1022

## Contesto

NotifyServiceProvider.php:38 legge `mail` del tenant all'avvio.

## Proposta di partenza

Lettura per richiesta/job, non al boot (code e Octane).

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/16-q10-multi-tenancy-configurazione-e-runtime/05-code-tenant-nel-payload-dei-job.md` — Contesto


**Milestone:** [Q10 · Multi-tenancy, configurazione e runtime](https://github.com/laraxot/module_notify_fila5/milestone/16) · **Issue:** #1024

## Contesto

I job di invio devono ripristinare il tenant.

## Proposta di partenza

Middleware del job che imposta il tenant.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/16-q10-multi-tenancy-configurazione-e-runtime/06-octane-worker-lunghi-stato-statico-nei-driver.md` — Contesto


**Milestone:** [Q10 · Multi-tenancy, configurazione e runtime](https://github.com/laraxot/module_notify_fila5/milestone/16) · **Issue:** #1026

## Contesto

Driver con proprietà statiche o config letta una volta.

## Proposta di partenza

Audit e rimozione dello stato statico.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/16-q10-multi-tenancy-configurazione-e-runtime/07-feature-flag-per-canale-e-tenant.md` — Contesto


**Milestone:** [Q10 · Multi-tenancy, configurazione e runtime](https://github.com/laraxot/module_notify_fila5/milestone/16) · **Issue:** #1028

## Contesto

Canali attivi decisi solo dalla config globale.

## Proposta di partenza

Flag per tenant (Pennant o config).

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/16-q10-multi-tenancy-configurazione-e-runtime/08-validazione-della-configurazione-all-avvio-in-ci.md` — Contesto


**Milestone:** [Q10 · Multi-tenancy, configurazione e runtime](https://github.com/laraxot/module_notify_fila5/milestone/16) · **Issue:** #1031

## Contesto

Errori di config emergono solo all'invio.

## Proposta di partenza

Test che carica la config di esempio di ogni canale.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/16-q10-multi-tenancy-configurazione-e-runtime/09-fuso-orario-del-tenant-per-invii-programmati.md` — Contesto


**Milestone:** [Q10 · Multi-tenancy, configurazione e runtime](https://github.com/laraxot/module_notify_fila5/milestone/16) · **Issue:** #1033

## Contesto

Invii programmati in UTC.

## Proposta di partenza

Fuso del tenant per data/ora di invio.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/16-q10-multi-tenancy-configurazione-e-runtime/10-documentare-le-variabili-d-ambiente-del-modulo.md` — Contesto


**Milestone:** [Q10 · Multi-tenancy, configurazione e runtime](https://github.com/laraxot/module_notify_fila5/milestone/16) · **Issue:** #1035

## Contesto

Variabili sparse fra config, services e provider.

## Proposta di partenza

Tabella unica nelle docs con esempio .env.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

### `discussions-queue/17-q5-pulizia-legacy-e-ridondanze/01-come-verifichiamo-che-una-classe-senza-chiamanti-non-serva-a.md` — Contesto


**Milestone:** [Q5 · Pulizia legacy e ridondanze](https://github.com/laraxot/module_notify_fila5/milestone/17)

## Contesto

Il modulo e' usato da piu' progetti.

## Opzioni

1. Grep su tutti i base_*
2. Deprecare prima di togliere
3. Togliere e vedere

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/17-q5-pulizia-legacy-e-ridondanze/02-deprecazione-quanto-aspettiamo-prima-di-rimuovere.md` — Contesto


**Milestone:** [Q5 · Pulizia legacy e ridondanze](https://github.com/laraxot/module_notify_fila5/milestone/17)

## Contesto

Gli host aggiornano a ritmi diversi.

## Opzioni

1. Subito
2. Una release
3. Un mese

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/17-q5-pulizia-legacy-e-ridondanze/03-file-up-possono-contenere-codice-utile.md` — Contesto


**Milestone:** [Q5 · Pulizia legacy e ridondanze](https://github.com/laraxot/module_notify_fila5/milestone/17)

## Contesto

Sono residui di merge.

## Opzioni

1. Diff prima di togliere
2. Togliere direttamente
3. Archiviare in un branch

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/17-q5-pulizia-legacy-e-ridondanze/04-theme-o-notifytheme-quale-resta.md` — Contesto


**Milestone:** [Q5 · Pulizia legacy e ridondanze](https://github.com/laraxot/module_notify_fila5/milestone/17)

## Contesto

Esiste un comando di migrazione verso MailTemplate.

## Opzioni

1. MailTemplate per tutto
2. NotifyTheme
3. Theme

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/17-q5-pulizia-legacy-e-ridondanze/05-dove-vanno-gli-script-di-utilita-compare-structure-py.md` — Contesto


**Milestone:** [Q5 · Pulizia legacy e ridondanze](https://github.com/laraxot/module_notify_fila5/milestone/17)

## Contesto

Servono a piu' moduli?

## Opzioni

1. bashscripts
2. tools/ del modulo
3. Toglierli

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/17-q5-pulizia-legacy-e-ridondanze/06-nomi-con-maiuscole-diverse-regola-in-ci.md` — Contesto


**Milestone:** [Q5 · Pulizia legacy e ridondanze](https://github.com/laraxot/module_notify_fila5/milestone/17)

## Contesto

Rompono Windows/macOS.

## Opzioni

1. Check in CI
2. Solo pulizia una tantum
3. No

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/17-q5-pulizia-legacy-e-ridondanze/07-contenuti-design-comuni-in-github-dove-spostarli.md` — Contesto


**Milestone:** [Q5 · Pulizia legacy e ridondanze](https://github.com/laraxot/module_notify_fila5/milestone/17)

## Contesto

Sono di Fixcity/Sixteen.

## Opzioni

1. Repo tema Sixteen
2. Repo Fixcity
3. Eliminare

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/17-q5-pulizia-legacy-e-ridondanze/08-un-canale-per-tipo-quale-cartella.md` — Contesto


**Milestone:** [Q5 · Pulizia legacy e ridondanze](https://github.com/laraxot/module_notify_fila5/milestone/17)

## Contesto

app/Channels o app/Notifications/Channels.

## Opzioni

1. app/Channels
2. app/Notifications/Channels
3. Indifferente

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/17-q5-pulizia-legacy-e-ridondanze/09-ridondanza-soglia-per-aprire-una-issue.md` — Contesto


**Milestone:** [Q5 · Pulizia legacy e ridondanze](https://github.com/laraxot/module_notify_fila5/milestone/17)

## Contesto

Duplicati piccoli o grandi.

## Opzioni

1. Sempre
2. Solo classi intere
3. Solo se causano bug

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/17-q5-pulizia-legacy-e-ridondanze/10-todo-nel-codice-ammessi.md` — Contesto


**Milestone:** [Q5 · Pulizia legacy e ridondanze](https://github.com/laraxot/module_notify_fila5/milestone/17)

## Contesto

Oggi ce ne sono senza issue.

## Opzioni

1. Solo con numero issue
2. Mai
3. Sì

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/18-q6-sms-un-contratto-provider-uniformi/01-quali-provider-sms-supportiamo-davvero.md` — Contesto


**Milestone:** [Q6 · SMS: un contratto, provider uniformi](https://github.com/laraxot/module_notify_fila5/milestone/18)

## Contesto

12 azioni, molte probabilmente inutilizzate.

## Opzioni

1. Netfun + Twilio + Agiletelecom
2. Tutti
3. Chiedere agli host

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/18-q6-sms-un-contratto-provider-uniformi/02-fallback-automatico-tra-provider.md` — Contesto


**Milestone:** [Q6 · SMS: un contratto, provider uniformi](https://github.com/laraxot/module_notify_fila5/milestone/18)

## Contesto

Costi e mittenti diversi.

## Opzioni

1. Sì, configurabile
2. No
3. Solo per OTP

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/18-q6-sms-un-contratto-provider-uniformi/03-libphonenumber-come-dipendenza.md` — Contesto


**Milestone:** [Q6 · SMS: un contratto, provider uniformi](https://github.com/laraxot/module_notify_fila5/milestone/18)

## Contesto

Libreria grande ma standard.

## Opzioni

1. Sì
2. Regole proprie
3. Solo per IT

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/18-q6-sms-un-contratto-provider-uniformi/04-ricevute-di-consegna-webhook-o-polling.md` — Contesto


**Milestone:** [Q6 · SMS: un contratto, provider uniformi](https://github.com/laraxot/module_notify_fila5/milestone/18)

## Contesto

I provider differiscono.

## Opzioni

1. Webhook
2. Polling
3. Entrambi

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/18-q6-sms-un-contratto-provider-uniformi/05-costo-sms-lo-registriamo.md` — Contesto


**Milestone:** [Q6 · SMS: un contratto, provider uniformi](https://github.com/laraxot/module_notify_fila5/milestone/18)

## Contesto

Utile per fatturare ai tenant.

## Opzioni

1. Sì per invio
2. Solo totali
3. No

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/18-q6-sms-un-contratto-provider-uniformi/06-mittente-alfanumerico-o-numero.md` — Contesto


**Milestone:** [Q6 · SMS: un contratto, provider uniformi](https://github.com/laraxot/module_notify_fila5/milestone/18)

## Contesto

Regole AGCOM sugli alias.

## Opzioni

1. Alfanumerico registrato
2. Numero
3. Per tenant

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/18-q6-sms-un-contratto-provider-uniformi/07-sms-lunghi-blocco-o-avviso.md` — Contesto


**Milestone:** [Q6 · SMS: un contratto, provider uniformi](https://github.com/laraxot/module_notify_fila5/milestone/18)

## Contesto

Oltre 3 segmenti costano molto.

## Opzioni

1. Blocco oltre N
2. Avviso
3. Nulla

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/18-q6-sms-un-contratto-provider-uniformi/08-ambiente-di-test-provider-finto.md` — Contesto


**Milestone:** [Q6 · SMS: un contratto, provider uniformi](https://github.com/laraxot/module_notify_fila5/milestone/18)

## Contesto

Evitare invii reali in staging.

## Opzioni

1. Driver log
2. Sandbox provider
3. Numeri autorizzati

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/18-q6-sms-un-contratto-provider-uniformi/09-nome-dei-driver-nella-config.md` — Contesto


**Milestone:** [Q6 · SMS: un contratto, provider uniformi](https://github.com/laraxot/module_notify_fila5/milestone/18)

## Contesto

Oggi nomi misti.

## Opzioni

1. nome provider minuscolo
2. classe completa
3. alias

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/18-q6-sms-un-contratto-provider-uniformi/10-otp-via-sms-nel-modulo-o-nell-host.md` — Contesto


**Milestone:** [Q6 · SMS: un contratto, provider uniformi](https://github.com/laraxot/module_notify_fila5/milestone/18)

## Contesto

Caso d'uso frequente.

## Opzioni

1. Nel modulo
2. Nell'host
3. Modulo User

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/19-q7-mail-template-layout-e-recapito/01-un-solo-modello-template-per-tutti-i-canali.md` — Contesto


**Milestone:** [Q7 · Mail: template, layout e recapito](https://github.com/laraxot/module_notify_fila5/milestone/19)

## Contesto

Mail, SMS, push hanno esigenze diverse.

## Opzioni

1. Uno con campi per canale
2. Uno per canale
3. Mail separata

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/19-q7-mail-template-layout-e-recapito/02-editor-dei-template-html-libero-o-blocchi.md` — Contesto


**Milestone:** [Q7 · Mail: template, layout e recapito](https://github.com/laraxot/module_notify_fila5/milestone/19)

## Contesto

Operatori non tecnici.

## Opzioni

1. Blocchi
2. HTML libero
3. Markdown

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/19-q7-mail-template-layout-e-recapito/03-soppressione-per-tenant-o-globale.md` — Contesto


**Milestone:** [Q7 · Mail: template, layout e recapito](https://github.com/laraxot/module_notify_fila5/milestone/19)

## Contesto

Un bounce vale per tutti?

## Opzioni

1. Per tenant
2. Globale per hard bounce
3. Globale

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/19-q7-mail-template-layout-e-recapito/04-provider-mail-preferito.md` — Contesto


**Milestone:** [Q7 · Mail: template, layout e recapito](https://github.com/laraxot/module_notify_fila5/milestone/19)

## Contesto

Mailjet, SMTP, altri.

## Opzioni

1. Mailjet
2. SMTP generico
3. Configurabile per tenant

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/19-q7-mail-template-layout-e-recapito/05-tracking-aperture-lo-usiamo.md` — Contesto


**Milestone:** [Q7 · Mail: template, layout e recapito](https://github.com/laraxot/module_notify_fila5/milestone/19)

## Contesto

Peggiora il recapito e la privacy.

## Opzioni

1. No
2. Solo click
3. Sì

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/19-q7-mail-template-layout-e-recapito/06-layout-mail-nel-tema-o-nel-modulo.md` — Contesto


**Milestone:** [Q7 · Mail: template, layout e recapito](https://github.com/laraxot/module_notify_fila5/milestone/19)

## Contesto

Oggi fallback tema → Notify.

## Opzioni

1. Tema
2. Modulo
3. Entrambi con fallback

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/19-q7-mail-template-layout-e-recapito/07-versioni-template-quante-ne-teniamo.md` — Contesto


**Milestone:** [Q7 · Mail: template, layout e recapito](https://github.com/laraxot/module_notify_fila5/milestone/19)

## Contesto

Storia completa o ultime N.

## Opzioni

1. Tutte
2. Ultime 20
3. Ultime 5

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/19-q7-mail-template-layout-e-recapito/08-mail-transazionali-vs-promozionali.md` — Contesto


**Milestone:** [Q7 · Mail: template, layout e recapito](https://github.com/laraxot/module_notify_fila5/milestone/19)

## Contesto

Regole diverse (consenso, unsubscribe).

## Opzioni

1. Due tipi nel modello
2. Solo transazionali
3. Decide l'host

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/19-q7-mail-template-layout-e-recapito/09-controllo-dns-in-admin-o-da-comando.md` — Contesto


**Milestone:** [Q7 · Mail: template, layout e recapito](https://github.com/laraxot/module_notify_fila5/milestone/19)

## Contesto

Utile al setup.

## Opzioni

1. Pagina admin
2. Comando
3. Entrambi

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/19-q7-mail-template-layout-e-recapito/10-anteprima-dati-finti-o-record-reale.md` — Contesto


**Milestone:** [Q7 · Mail: template, layout e recapito](https://github.com/laraxot/module_notify_fila5/milestone/19)

## Contesto

Privacy vs realismo.

## Opzioni

1. Finti
2. Record scelto
3. Entrambi

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/20-q8-push-whatsapp-e-telegram/03-push-solo-fcm-o-anche-apns-diretto.md` — Contesto


**Milestone:** [Q8 · Push, WhatsApp e Telegram](https://github.com/laraxot/module_notify_fila5/milestone/20)

## Contesto

FCM copre iOS.

## Opzioni

1. Solo FCM
2. Anche APNs
3. Web push in più

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/20-q8-push-whatsapp-e-telegram/04-web-push-browser-nel-modulo.md` — Contesto


**Milestone:** [Q8 · Push, WhatsApp e Telegram](https://github.com/laraxot/module_notify_fila5/milestone/20)

## Contesto

Utile per pannelli.

## Opzioni

1. Sì
2. No
3. Più avanti

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/20-q8-push-whatsapp-e-telegram/05-template-whatsapp-dove-si-gestiscono.md` — Contesto


**Milestone:** [Q8 · Push, WhatsApp e Telegram](https://github.com/laraxot/module_notify_fila5/milestone/20)

## Contesto

Approvati da Meta.

## Opzioni

1. Sincronizzati dal provider
2. A mano
3. Nel modello template unico

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/20-q8-push-whatsapp-e-telegram/07-simulazione-invii-in-staging.md` — Contesto


**Milestone:** [Q8 · Push, WhatsApp e Telegram](https://github.com/laraxot/module_notify_fila5/milestone/20)

## Contesto

Evitare messaggi reali.

## Opzioni

1. Driver log
2. Allowlist destinatari
3. Entrambi

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/20-q8-push-whatsapp-e-telegram/08-consenso-nel-modulo-notify-o-gdpr.md` — Contesto


**Milestone:** [Q8 · Push, WhatsApp e Telegram](https://github.com/laraxot/module_notify_fila5/milestone/20)

## Contesto

Consenso è dominio Gdpr.

## Opzioni

1. Gdpr
2. Notify
3. Contratto condiviso

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/20-q8-push-whatsapp-e-telegram/09-bot-telegram-solo-invio-o-anche-ricezione.md` — Contesto


**Milestone:** [Q8 · Push, WhatsApp e Telegram](https://github.com/laraxot/module_notify_fila5/milestone/20)

## Contesto

Comandi in ingresso.

## Opzioni

1. Solo invio
2. Anche comandi
3. Più avanti

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/20-q8-push-whatsapp-e-telegram/10-priorita-tra-canali-per-uno-stesso-utente.md` — Contesto


**Milestone:** [Q8 · Push, WhatsApp e Telegram](https://github.com/laraxot/module_notify_fila5/milestone/20)

## Contesto

Preferenze utente.

## Opzioni

1. Preferenze utente
2. Ordine fisso
3. Decide la notifica

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/21-q9-filament-amministrazione/01-chi-vede-il-log-degli-invii.md` — Contesto


**Milestone:** [Q9 · Filament: amministrazione](https://github.com/laraxot/module_notify_fila5/milestone/21)

## Contesto

Contiene dati personali.

## Opzioni

1. Solo admin
2. Operatori senza contenuti
3. Tutti

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/21-q9-filament-amministrazione/02-import-contatti-csv-o-anche-excel.md` — Contesto


**Milestone:** [Q9 · Filament: amministrazione](https://github.com/laraxot/module_notify_fila5/milestone/21)

## Contesto

Utenti abituati a Excel.

## Opzioni

1. CSV
2. CSV + XLSX
3. Solo API

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/21-q9-filament-amministrazione/03-dashboard-notify-quali-numeri.md` — Contesto


**Milestone:** [Q9 · Filament: amministrazione](https://github.com/laraxot/module_notify_fila5/milestone/21)

## Contesto

Invii, errori, bounce, costi.

## Opzioni

1. Invii ed errori
2. Anche costi
3. Solo errori

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/21-q9-filament-amministrazione/05-pagine-di-prova-dove-nel-menu.md` — Contesto


**Milestone:** [Q9 · Filament: amministrazione](https://github.com/laraxot/module_notify_fila5/milestone/21)

## Contesto

Cluster Test oggi.

## Opzioni

1. Sotto Impostazioni
2. Cluster Test
3. Solo comando

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/21-q9-filament-amministrazione/06-traduzioni-quali-lingue-obbligatorie.md` — Contesto


**Milestone:** [Q9 · Filament: amministrazione](https://github.com/laraxot/module_notify_fila5/milestone/21)

## Contesto

it ed en oggi.

## Opzioni

1. it + en
2. Solo it
3. it + en + de

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/21-q9-filament-amministrazione/07-azioni-massive-sui-contatti.md` — Contesto


**Milestone:** [Q9 · Filament: amministrazione](https://github.com/laraxot/module_notify_fila5/milestone/21)

## Contesto

Invio a molti rischioso.

## Opzioni

1. Vietate
2. Con conferma doppia
3. Solo export

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/21-q9-filament-amministrazione/08-contatti-modello-notify-o-modulo-dedicato.md` — Contesto


**Milestone:** [Q9 · Filament: amministrazione](https://github.com/laraxot/module_notify_fila5/milestone/21)

## Contesto

Contact vive in Notify.

## Opzioni

1. Notify
2. Modulo CRM/AI
3. Host

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/21-q9-filament-amministrazione/09-ricerca-globale-filament-sui-contatti.md` — Contesto


**Milestone:** [Q9 · Filament: amministrazione](https://github.com/laraxot/module_notify_fila5/milestone/21)

## Contesto

Comodo ma espone dati.

## Opzioni

1. Sì per admin
2. No
3. Sì

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/21-q9-filament-amministrazione/10-screenshot-del-pannello-nel-manuale.md` — Contesto


**Milestone:** [Q9 · Filament: amministrazione](https://github.com/laraxot/module_notify_fila5/milestone/21)

## Contesto

Manuale Q4.

## Opzioni

1. Generati con Playwright
2. A mano
3. Nessuno

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/22-q10-osservabilita-e-affidabilita/01-coda-dedicata-per-notify.md` — Contesto


**Milestone:** [Q10 · Osservabilità e affidabilità](https://github.com/laraxot/module_notify_fila5/milestone/22)

## Contesto

Invii massivi possono rallentare altri job.

## Opzioni

1. Coda notify
2. Coda default
3. Una per canale

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/22-q10-osservabilita-e-affidabilita/02-quanti-tentativi-e-con-che-attesa.md` — Contesto


**Milestone:** [Q10 · Osservabilità e affidabilità](https://github.com/laraxot/module_notify_fila5/milestone/22)

## Contesto

Errori transitori vs definitivi.

## Opzioni

1. 3 con backoff esponenziale
2. 5
3. Per provider

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/22-q10-osservabilita-e-affidabilita/03-monitoraggio-pulse-horizon-o-esterno.md` — Contesto


**Milestone:** [Q10 · Osservabilità e affidabilità](https://github.com/laraxot/module_notify_fila5/milestone/22)

## Contesto

Pulse e' nel progetto.

## Opzioni

1. Pulse
2. Horizon
3. Esterno

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/22-q10-osservabilita-e-affidabilita/04-allarmi-a-chi-e-come.md` — Contesto


**Milestone:** [Q10 · Osservabilità e affidabilità](https://github.com/laraxot/module_notify_fila5/milestone/22)

## Contesto

Mail, Slack, Telegram.

## Opzioni

1. Mail agli admin
2. Telegram
3. Configurabile

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/22-q10-osservabilita-e-affidabilita/05-log-unico-migrare-i-vecchi-dati.md` — Contesto


**Milestone:** [Q10 · Osservabilità e affidabilità](https://github.com/laraxot/module_notify_fila5/milestone/22)

## Contesto

Due tabelle esistenti.

## Opzioni

1. Migrare
2. Solo nuovi
3. Vista unificata

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/22-q10-osservabilita-e-affidabilita/06-idempotenza-dove-si-calcola-la-chiave.md` — Contesto


**Milestone:** [Q10 · Osservabilità e affidabilità](https://github.com/laraxot/module_notify_fila5/milestone/22)

## Contesto

Notifica o canale.

## Opzioni

1. Notifica+destinatario+canale
2. Solo notifica
3. Dal chiamante

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/22-q10-osservabilita-e-affidabilita/07-circuit-breaker-libreria-o-codice-nostro.md` — Contesto


**Milestone:** [Q10 · Osservabilità e affidabilità](https://github.com/laraxot/module_notify_fila5/milestone/22)

## Contesto

Esistono pacchetti.

## Opzioni

1. Cache + contatore
2. Pacchetto
3. No

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/22-q10-osservabilita-e-affidabilita/08-costi-listini-in-config-o-dal-provider.md` — Contesto


**Milestone:** [Q10 · Osservabilità e affidabilità](https://github.com/laraxot/module_notify_fila5/milestone/22)

## Contesto

Non tutti i provider restituiscono il costo.

## Opzioni

1. Dal provider
2. Listino in config
3. Entrambi

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/22-q10-osservabilita-e-affidabilita/09-health-check-anche-via-http.md` — Contesto


**Milestone:** [Q10 · Osservabilità e affidabilità](https://github.com/laraxot/module_notify_fila5/milestone/22)

## Contesto

Per monitor esterni.

## Opzioni

1. Sì, protetto
2. Solo comando
3. No

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.

### `discussions-queue/22-q10-osservabilita-e-affidabilita/10-metriche-per-tenant-o-globali.md` — Contesto


**Milestone:** [Q10 · Osservabilità e affidabilità](https://github.com/laraxot/module_notify_fila5/milestone/22)

## Contesto

Multi-tenant.

## Opzioni

1. Per tenant
2. Globali
3. Entrambe

## Domanda

Quale opzione scegliamo e perché? Rispondete con il numero e un motivo; la decisione finisce in un ADR o nella issue collegata della milestone.
