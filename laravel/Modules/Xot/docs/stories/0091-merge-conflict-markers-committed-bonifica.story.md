---
document_type: story
updated: 2026-12-16
qmd: "merge conflict markers committed bonifica phpstan bootstrap syntax error unexpected token << merge_remote_repo_2 git commit -am antenato pulito ricostruzione dropped wt_extra newline perse ai_conflict_resolver risoluzione ours scarta fix sicurezza BaseUser MFA HasAppAuthentication canAccessPanel is_active password_expires_at TestSmtpPage smtpFormState password #284 migrazione idempotente hasIndex pest-scratch-db"
epic: tooling-quality
title: Bonifica marker di conflitto committati in Modules (112 file PHP, ~820 md, ~30 non-doc)
status: review
module: Xot
---
# Bonifica marker di conflitto committati

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Contesto

Commit `d24d597f8b` ha committato marker di merge non risolti (`<<<<<<< HEAD` /
`=======` / `>>>>>>> laraxot/dev`, inclusi marker `.merge_file_*` annidati) in
43 file PHP sotto `laravel/Modules/`. PHPStan fallisce al bootstrap con
`syntax error, unexpected token "<<"` perché un file `app/` viene autoloadato
durante l'avvio Filament.

## Scope

- Activity, Job, Lang, Media, Notify, UI, User, Xot — file in `app/` e `tests/`.
- Per ogni file: leggere entrambi i lati del conflitto, capire lo scopo della
  modifica, scegliere/accorpare la versione semanticamente corretta, mai
  buttare via una feature.
- File `lang/*.php`: attenzione alla regola "una chiave per riga".

## Acceptance criteria

- [x] Zero occorrenze di `^<{7}|^={7}|^>{7}` in `laravel/Modules/**/*.php` (112 file in HEAD `5c0858b47e` → 0)
- [x] `php -l` verde su tutti i file toccati
- [x] `phpstan analyse Modules` completa e si esegue fino alla fine (vedi Esito)
- [ ] Pest mirato sui test toccati: Job (4 file, 16/16), User MFA + sicurezza e Notify SMTP (10/10) verdi; resta `JobExecuteCoverage50Test` con 2 fallimenti (vedi Esito)

## Esito 2026-12-01

**Stato: review, non done** (Pest non interamente verde).

Causa: il merge `5c0858b47e` ha committato marker in 112 PHP, ~820 md e ~30 file non-doc; il bootstrap PHPStan
cadeva su `unexpected token "<<"`. Metodo e lezioni:
`bashscripts/ai/wiki/memories/git-merge-markers.md#ricostruzione-antenato-misurata`.

Metodo: ricostruzione da `git show HEAD:<file>` (regole, poi antenato pulito) con due misure per file, `dropped` e
`wt_extra`. 67 PHP con entrambe a 0 applicati subito; i 43 con scarti sono andati a 6 lane (Job, Notify lang,
Notify actions, Activity, Lang, Media+UI) che hanno deciso riga per riga. Non PHP: 20 file con regole esplicite,
8 `.gitignore` ripuliti dalle sole righe marker, `User/package.json` e `Notify/composer.json` ricostruiti.

Trovato e corretto lungo la strada:

- 3 test Job (`JobPolicyTest`, `JobPolicyBehaviorTest`, `ScheduleActionsTest`) avevano l'"antenato" su una sola riga
  (newline perse in `d24d597f8b`): passava `php -l` ma era illeggibile. Guardia aggiunta a `validate()` del motore
  (`bashscripts/templates/github/ai_conflict_resolver.py` e copia `.github/scripts/`).
- `Notify/composer.json`: vinse la rimozione di `mailjet/laravel-mailjet` (non usato, non installato).
- `User/package.json`: due oggetti JSON concatenati; tenuto il primo (coerente con `vite.config.js`).
- `Xot/composer.json`: la sync lo aveva riportato a `maatwebsite/excel ^3.1` contro lock 4.0.7: ripristinato `^4.0`
  (`composer validate` senza errori di lock).
- `expectMethod()` definita come funzione libera in `JobExecuteCoverage50Test.php` ma usata da altri 4 file: 13 test
  falliti con `Call to undefined function` se girano da soli. Sostituita da `TestCase::singleExpectation()` (18 chiamate).
- **2026-12-02, esecuzione dal vivo di `merge_remote_repo_2.sh laraxot`:** il merge `-s resolve` in conflitto lascia i marker nel
  worktree (etichette `.merge_file_XXXXXX`) e la catena `commit -am . && fetch && merge && push` si ferma prima del push, quindi
  i marker non partono; li chiude pero' in un commit il run successivo. Subito dopo, un resolver esterno ha tolto i marker
  scegliendo in silenzio il lato **nostro** su 5 file `UU` e scartando correzioni di `laraxot/dev`:
  - `Notify/.../TestSmtpPage.php`: tornava a `fill()` con tutta la config SMTP, **password compresa** (incidente #284,
    screenshot pubblicato). Ripristinato il lato loro (`smtpFormState()` senza segreti): `TestSmtpPagePasswordNotPrefilledTest` verde.
  - `User/app/Models/BaseUser.php`: perdeva MFA (`HasAppAuthentication*`) e i controlli P0 di `canAccessPanel()` (account
    disattivato, password scaduta); la base li aveva entrambi, il nostro li aveva persi. Ripristinato il lato loro; le regole
    `restaurant::admin` (altro progetto, nessun pannello `restaurant` qui) restano fuori. Con questo `MultiFactorAuthenticationContractTest`
    e `SecurityCriticalPathsTest` passano (10 passed).
  - `User/tests/Unit/SecurityCriticalPathsTest.php`: i due test dei controlli P0 erano spariti con il codice.
  - `Xot/docs/adr/0040-bmad-stories-numbered-filenames.md` e `Xot/docs/adr/index.md`: restano sul lato nostro (NNNN a 4 cifre,
    coerente con la regola del repo); l'indice ha meno righe del lato loro, da unire a mano.
  Controllo ripetibile: per ogni file `UU`, confrontare `cksum` del worktree con `git show :2:<file>` e `:3:<file>`.
- `Activity/database/migrations/2024_01_01_000002_create_activity_table.php`: `->change()->index()` su `subject_id` senza controllo
  causava `Duplicate key name 'activity_log_subject_id_index'` a ogni riesecuzione; ora `hasIndex('subject_id')` come per `causer_id`.
- `MultiFactorAuthenticationContractTest` mancava di `uses(TestCase::class)`: `app()` era un Container nudo (`runningInConsole()`).
- 4 errori PHPStan su file nuovi: migrazione `add_filament_app_authentication_to_users_table` (`$model_class` e closure
  non `static` per usare `$this`), `MultiFactorAuthenticationContractTest` (PHPDoc `hasRole`), 2 costanti Xot tipate.

Verifica:

- PHPStan `Modules`, cache fredda, level max: run delle 21:32 `errors 0 / file_errors 0`. Run delle 21:39: 1 errore in
  `Incentivi/tests/Unit/Actions/UpdateActivitiesEmployeesActionTest.php`, file riscritto da un altro agente 8 secondi
  dopo (21:39:29); sul file attuale `[OK] No errors`. Non c'e' una misura completa unica dopo l'ultima modifica altrui.
- Pest via `bashscripts/tools/pest-scratch-db.sh` (MariaDB locale usa e getta, 0 scratch rimasti): `JobPolicyTest`,
  `JobPolicyBehaviorTest`, `ScheduleFormCoverage100Test`, `JobScheduleFormCoverageTest` 16 passed (526 assertions).

Non risolto, da assegnare:

- `JobExecuteCoverage50Test` (2 fallimenti): (1) `getFormSchemaOld()` chiamato staticamente su `FailedJobResource`;
  (2) pretende `app/Http/Livewire` ritirata, ma la story Job 0023 la tiene finche' non chiude la 0005.
- ~54 `.md` con marker restano (Notify 26, Activity 10, Lang 5, UI 4, Tenant 3, ...): un altro processo ne ha risolti 683
  nel frattempo, non li ho toccati.
- Causa radice non toccata: `merge_remote_repo_2.sh` e' protetto da ADR; un merge lasciato aperto viene chiuso dal
  `git commit -am .` del run successivo.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).
