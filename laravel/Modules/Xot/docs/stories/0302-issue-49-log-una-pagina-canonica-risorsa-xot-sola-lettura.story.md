---
created: 2026-12-15
document_type: story
updated: 2026-12-16
title: "Log: una pagina canonica (Activity), la risorsa Xot in sola lettura senza il filtro che dava errore"
status: review
date: 2026-12-15
module: Xot
related:
  - ../adr/0073-una-pagina-canonica-per-i-log-la-risorsa-xot-resta-in-sola-lettura.md
  - ../../app/Filament/Resources/LogResource/Tables/LogsTable.php
issues: [49]
qmd: "bmad story MADR log viewer LogResource Xot Activity sola lettura filtro level_name DeleteAction Sushi issue 49"
---

# Log: una pagina canonica, la risorsa Xot in sola lettura

Issue: [laraxot/module_quaeris_fila5#49](https://github.com/laraxot/module_quaeris_fila5/issues/49). Fase BMAD: Implementation, giro 4 corsia D.
Delta sopra `a2b4114a4d` (pagina `LogViewer` in Activity e download Folio, gia' su `dev`).

## Context and Problem Statement

Le pagine per leggere i log sono due: `Activity\LogViewer` (completa) e `Xot\LogResource` (primo livello, nome piu' ovvio). La domanda 1 della
issue, «spostare o duplicare?», era senza risposta. Letto il codice: il filtro `level_name` di `LogsTable` punta a una colonna che il modello
Sushi `Log` non ha (solo `id`, `name`, `size`), e le azioni di cancellazione non cancellano nessun file.

## Decision Drivers

- Una sola pagina per cosa; nessun pulsante che inganna; superficie condivisa di Xot non cancellabile; nessun browser disponibile.

## Considered Options

- Cancellare `LogResource`; lasciarla com'e'; tenerla in sola lettura e dichiarare Activity come pagina canonica.

## Decision Outcome

Chosen option: «tenerla in sola lettura e dichiarare Activity canonica» (ADR Xot 0073), because toglie i due difetti certi senza rimuovere
niente agli host senza Activity. `LogsTable` perde `DeleteAction`, `DeleteBulkAction` e il filtro; restano colonne, ricerca e `ViewAction`.
Decisa anche la visibilita': solo il super-admin (`log.viewAny` non e' seminato ne' nella matrice dei ruoli).

### Consequences

- Good, because `/xot/admin/logs` non puo' piu' dare errore SQL dal filtro ne' far credere di cancellare un file.
- Bad, because la voce di menu duplicata resta: nasconderla richiede un browser per verificare il nome di rotta di Activity.
- Neutral, because i dati personali nei log non sono oscurati: la protezione e' l'accesso solo al super-admin.

### Confirmation

Eseguiti: `php -l`, Pint, PHPStan livello 10 su `LogsTable.php` (verdi); `rg` su `DeleteAction|DeleteBulkAction` in `LogResource`: 0
occorrenze (3 su `origin/dev` con `level_name`). Non eseguiti: Pest, la pagina in un browser, i log reali di produzione, la voce di menu
nascosta, la domanda sulle chiavi `messages` (regole 003 e 008 in contraddizione, e' del proprietario delle regole), gli asset Vite di Activity.

## Secondo giro swarm (2026-12-16, worktree swarm-49b)

Decisione mascheramento PII presa e implementata, fail-closed configurabile:
`Modules\Activity\Actions\Log\MaskLogPiiAction`, config
`activity.log_viewer.mask_pii` / env `ACTIVITY_LOG_MASK_PII` (solo un falso
esplicito disattiva; refuso o chiave assente = mascherato). Maschera email,
telefoni, codice fiscale, IBAN, carte, IP e valori password/token/secret/
api-key/Bearer. Applicato in pagina prima di ricerca e filtro (la ricerca
sul valore grezzo non e' un oracolo) e nel download completo in streaming
riga per riga: nessuna delle due vie restituisce il grezzo di difetto.
Limite dichiarato: pattern, non anonimizzazione; accesso resta limitato.

Traduzioni: parita' chiavi `log_viewer` it/en/de/es guardata da test,
label download italiana vera, avviso mascherato/non mascherato in pagina.
CSS/Vite: input `resources/assets` di Activity inesistenti, quindi asset
Vite non registrabile senza rompere il pannello a manifest assente; CSS in
linea resta scostamento dichiarato, con guardia che diventa rossa quando
gli input esisteranno. Blade senza output non escapato, guardato da test.

Residui esterni, non chiudibili da qui: prova browser con log reali,
livello/rotazione in produzione, build e deploy asset Vite, regola chiavi
`messages` del proprietario delle regole. Stima onesta issue: 92%.


## Terzo giro swarm (2026-12-16, worktree swarm-54c)

QA avversaria sul mascheramento del secondo giro, test negativi rossi prima
del fix. Buchi trovati e chiusi:

- `Xot\LogResource` mostrava la coda GREZZA (`LogMutators`): chi aveva
  `log.view` (o il ruolo `xot::admin`, bypass di policy) saltava il
  mascheramento di Activity. Ora la primitiva sta in
  `Modules\Xot\Actions\Log\MaskLogPiiAction`, Activity la estende, e la
  coda Xot esce mascherata con le stesse regole fail-closed.
- Pattern aggirabili: chiavi composte (`access_token` non matcha
  `\btoken\b`), `Authorization: Basic` (restava la credenziale base64),
  Digest, segreti tra virgolette con spazi, cookie, credenziali in URL,
  email URL-encoded, IBAN minuscolo, carte continue, IPv6, JWT, PEM,
  telefoni continui.
- Download: PII nel nome file/header, blocchi PEM riga per riga, riga
  singola enorme (memoria) ora segnaposto fail-closed.
- Lo stato della pagina Log non porta piu' il contenuto grezzo della coda.

Residui esterni invariati: decisione DPO su chi accede ai log, prova
browser con log reali, livello/rotazione/retention in produzione, asset
Vite/CSS in linea, regola chiavi `messages`, nomi file nell'albero
(id opachi, decisione separata). Stima onesta issue: 95%, non chiudibile
da codice senza le verifiche esterne.

## Quarto giro swarm (2026-12-17, worktree swarm-195d)

QA avversaria con probe sintetico e test negativi rossi prima del fix.
Buchi chiusi:

- `Authorization: Token/ApiKey <valore>`: il pattern generico mascherava
  solo lo schema e lasciava il valore. Ora ogni schema Authorization
  maschera il valore; `Basic <base64>` nudo e `Bearer: <valore>` inclusi.
- Prefissi chiave noti mancanti: `sk-`/`sk-ant-`, `glpat-`, `hf_`, `npm_`.
- IBAN con trattini (restavano gruppi), carta con punti, chiavi
  `otp`/`totp`/`cvv`/`cvc`, credenziali URL con utente vuoto
  (`redis://:pass@host`), header `PGP PRIVATE KEY BLOCK`.
- Coda tagliata senza newline (riga unica piu' grande della finestra):
  Activity `ReadLogTailAction` restituiva il frammento parziale, dove la
  chiave di un segreto puo' stare prima del taglio e il valore dopo.
  Ora contenuto vuoto fail-closed. Stesso taglio nella coda Xot
  `LogMutators`: via la prima riga parziale, senza newline niente.

Verifiche: negativi rossi prima (6 rossi su mask/tail/#195), poi cluster
log Activity+Xot e #195 verdi, PHPStan/Pint puliti sui file toccati.
Limiti dichiarati invariati: pattern non e' anonimizzazione (nomi, email
`[at]`, codice fiscale con spazi, password con spazi non quotata restano
fuori), nomi file nell'albero grezzi (id opachi, decisione separata).

Residui esterni invariati: decisione DPO su chi accede ai log, prova
browser con log reali, livello/rotazione/retention in produzione, asset
Vite/CSS in linea, regola chiavi `messages`. Completamento onesto: 96%
(da 95%), non chiudibile da codice senza verifiche esterne/decisione DPO.
