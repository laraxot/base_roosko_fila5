# contracts-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/contracts/README.md`

---
title: "Contratti del modulo Gdpr"
type: index
tags: [contracts, actions, gdpr]
created: 2026-11-18
updated: 2026-12-08
---

# Contratti del modulo Gdpr

Cosa promettono le Action del modulo Gdpr che scrivono dati personali o hanno effetti sulla sessione: salvataggio e revoca dei
consensi, cancellazione dell'account, esiti della registrazione. Ogni invariante ha un ID `GDPR-<OPERAZIONE>-INV-<N>`; con un
group Pest si lancia `cd laravel && vendor/bin/pest Modules/Gdpr/tests --group=<ID>`, «— (non dimostrato)» è debito dichiarato.

Quando leggerli: prima di chiamare, modificare o imitare una di queste Action, e prima di aggiungere «per completezza» un
comportamento che la sezione «Non fa» esclude. Formato: `Modules/Xot/docs/rules/action-behavioral-contract.md`; il test
`Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php` controlla sezioni e `@contract` nel docblock.

## Formato

Un file per Action, nome in kebab-case della classe, frontmatter `type: contract` e `action: "<FQCN>"`, sei sezioni nell'ordine:
`Input`, `Output`, `Invarianti` (tabella `ID | Regola | Group Pest`), `Effetti collaterali`, `Errori`, `Non fa`. Il docblock
dell'Action contiene `@see docs/contracts/<file>.md` e `@contract docs/contracts/<file>.md`. Chi cambia il comportamento aggiorna
il contratto nello stesso commit.

## Contratti

- [SaveGdprConsentsAction](contracts-01.md) — prova dei tre consensi della registrazione, solo INSERT; 5 invarianti, tutte con group.
- [RevokeGdprConsentsAction](contracts-01.md) — revoca di tutti i consensi senza cancellare righe; 5 invarianti, con group ma test rosso nell'ultimo esito noto.
- [DeleteAccountAction](contracts-01.md) — art. 17: disattiva l'account, revoca consensi e token, conserva la prova; 5 invarianti, nessun group.
- [UpdateGdprConsentsAction](contracts-01.md) — cambio di consenso dal profilo: delega a Save e aggiunge righe; 1 invariante, nessun group. Nessun chiamante nel repository.
- [SaveRegistrationConsentsAction](contracts-01.md) — percorso legacy del listener `UserRegistered` (sette trattamenti, salta in silenzio i mancanti); 3 invarianti, nessun group. Nessun codice emette l'evento.
- [HandleSuccessfulRegistrationAction](contracts-01.md) — login, mail di verifica non bloccante, notifica, redirect; 4 invarianti, nessun group.
- [HandleRegistrationErrorAction](contracts-01.md) — log dell'errore e avviso generico; 2 invarianti, nessun group. Nessun chiamante nel repository; log con IP e messaggio d'eccezione.

## Stato di copertura (2026-11-26)

| Misura | Valore |
|---|---|
| Contratti completi (sei sezioni, `action` esistente, `@contract` nel docblock) | 7 |
| Invarianti dichiarate | 25 |
| Con group Pest e test non rosso nell'ultimo esito noto | 5 (`GDPR-SAVE-INV-1`…`5`) |
| Con group Pest ma test rosso nell'ultimo esito noto (2026-11-24, non rieseguito) | 5 (`GDPR-REVOKE-INV-1`…`5`) |
| Non dimostrate | 15 (`GDPR-DELETE-INV-1`…`5`, `GDPR-UPDATE-INV-1`, `GDPR-REGCONS-INV-1`…`3`, `GDPR-REGOK-INV-1`…`4`, `GDPR-REGERR-INV-1`…`2`) |

Il 2026-11-26 i tre contratti di Save, Revoke e Delete, già presenti il 2026-11-25, risultavano cancellati dal commit `bb71164f`
(riordino «ceiling 100» dei docs) pur essendo richiesti dal docblock, dall'ADR e dai test: sono stati ripristinati e allineati al
codice. Se quel riordino ricapita, `ActionContractsAreCompleteTest` non lo segnala (controlla solo i file che esistono).

## Backlog contract

Nessuna Action che scrive dati personali o chiama servizi esterni è senza contratto. Restano senza, di proposito:

- `Consent\CollectGdprConsentsAction`: funzione pura (tre booleani in un array), nessun effetto.
- `Validation\ValidateGdprConsentAction`: solo validazione, nessuna scrittura.
- `Validation\ValidateUserDataAction`: sola lettura di `users` per rifiutare un'email già registrata; il messaggio rivela che
  l'email esiste (enumerazione degli account), compromesso da decidere con la privacy del progetto ospite.
- `Cookie\GetCookieInventoryAction`: legge la configurazione, nessuna scrittura (il perché del banner è nell'ADR del cookie banner).

## Backlog test

Invarianti senza group Pest, in ordine di rischio per la privacy:

- `GDPR-DELETE-INV-1`…`5`: nessun test del modulo esercita `DeleteAccountAction`. Prova indiretta fuori pacchetto:
  `Modules/Fixcity/tests/Feature/Privacy/AccountDeletionFromSettingsTest.php` (copre INV-3, INV-4 in parte, INV-5 in parte; senza
  group). Serve un test nel modulo Gdpr su transazione, ability `deleteOwnAccount`, `metadata.reason` e token revocati.
- `GDPR-REVOKE-INV-1`…`5`: riportare verde `tests/Unit/Actions/RevokeGdprConsentsActionTest.php` (la `UserFactory` scrive
  `users.state`, assente nel DB di prova condiviso) e convertirlo in Pest.
- `GDPR-REGOK-INV-1`…`4`, `GDPR-REGERR-INV-1`…`2`: i test esistenti controllano solo la firma per riflessione.
- `GDPR-REGCONS-INV-1`…`3`, `GDPR-UPDATE-INV-1`: il test del listener usa un'Action finta.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Gdpr** (repository Git `module_gdpr_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](decisions-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.


---

## Fonte: `docs/contracts/_template.md`

---
type: contract
status: proposed
action: <FQCN>
---

# <operazione> — contratto comportamentale

Classe o superficie: `<FQCN>`  
Riferimento nel codice: `@contract docs/contracts/<file>.md`

## Input

- <input e validazione>

## Output

- <risultato osservabile>

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `<MODULE>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |

Gli ID sono stabili: un test Pest li usa come `group` (`--group=<MODULE>-INV-1`).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- `<eccezione/status>` — <condizione>

## Non fa

- <confine esplicito del contratto>



---

## Fonte: `docs/contracts/delete-account-action.md`

---
title: "Contratto — DeleteAccountAction"
type: contract
action: "Modules\\Gdpr\\Actions\\Account\\DeleteAccountAction"
module: Gdpr
status: active
tags: [contract, action, gdpr, cancellazione, art-17]
created: 2026-11-24
updated: 2026-11-26
related:
  - ../adr/0001-account-deletion-deactivates-and-keeps-proof.md
---

# DeleteAccountAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Account/DeleteAccountAction.php`. Perché disattiva invece di cancellare:
[ADR cancellazione dell'account](decisions-01.md).

Ripristinato il 2026-11-26: il file era stato cancellato dal commit `bb71164f` (riordino dei docs «ceiling 100»).

## Input

- `__invoke(Request $request)`: rotta `account.delete` (`Route::match(['get', 'post'], '/{lang}/account/delete')`,
  `routes/web.php` riga 11), utente autenticato, campi `confirm` (deve valere `cancella`) e `reason` (facoltativo, max 1000).
- `execute(BaseUser $user, string $reason = '')`: uso diretto da un'altra Action del progetto ospite.

## Output

- `__invoke`: redirect a `/{locale}`. GET: senza fare nulla. POST: con flash `status` = `gdpr::account.flash.account_deleted`.
- `execute`: `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GDPR-DELETE-INV-1 | Autorizza con l'ability `deleteOwnAccount` (`BaseUserPolicy`), mai con `delete` (che è del back office: un amministratore non cancella l'account altrui da qui). | — (non dimostrato: `SignedInUserAuthPagesTest` prova la policy, non che l'Action la usi) |
| GDPR-DELETE-INV-2 | Revoca consensi, riga `account_deletion`, `deleted_at`/`deleted_by`, revoca token e activity girano dentro `DB::connection('user')->transaction()`: un'eccezione lascia l'utente attivo. | — (non dimostrato) |
| GDPR-DELETE-INV-3 | L'utente non viene cancellato fisicamente: si valorizza `deleted_at` (`BaseUser` non usa `SoftDeletes`). | — (non dimostrato nel pacchetto; prova indiretta in `Modules/Fixcity/tests/Feature/Privacy/AccountDeletionFromSettingsTest.php`, senza group) |
| GDPR-DELETE-INV-4 | La richiesta di cancellazione resta come riga di `consents` di tipo `account_deletion` con IP, user agent e motivo in `metadata.reason`. | — (non dimostrato nel pacchetto; stessa prova indiretta in Fixcity, che controlla l'esistenza della riga ma non IP né motivo) |
| GDPR-DELETE-INV-5 | Dopo il commit la sessione è chiusa e invalidata, il token CSRF rigenerato. | — (non dimostrato nel pacchetto; Fixcity controlla `assertGuest()`, non invalidazione e token) |

Nessun test del modulo Gdpr esercita questa Action (`rg DeleteAccountAction` nei test: solo Fixcity e User). L'effetto a valle,
un account con `deleted_at` non entra più, è provato da `Modules/User/tests/Feature/Auth/DeletedAccountAccessTest.php`.

## Effetti collaterali

Nell'ordine, dentro la transazione sulla connessione `user`:

1. `RevokeGdprConsentsAction` (vedi il suo contratto).
2. `Treatment::firstOrCreate(['name' => 'account_deletion'])` e `Consent::updateOrCreate` su `user_id` + `user_type` +
   `treatment_id`: una sola riga per utente, l'unica eccezione alla regola «solo INSERT» dei consensi (ADR).
3. `deleted_at = now()` e `deleted_by` (utente autenticato, altrimenti l'utente stesso) con `save()`.
4. `RevokeUserAccessAction` del modulo User: token Passport, refresh token, «ricordami».
5. Se la classe `Modules\Activity\Models\Activity` esiste: `UPDATE` di `deleted_at` sulle activity dove `subject_id` e
   `subject_type` sono dell'utente.

Dopo il commit: `Auth::logout()`, `session()->invalidate()`, `session()->regenerateToken()`.

## Errori

- `abort(401)` senza utente autenticato; `AuthorizationException` (403) se la policy nega (INV-1); `ValidationException` se
  `confirm` non è `cancella` (nessuna modifica).
- Eccezione nella transazione: rollback della connessione `user` e l'utente resta attivo (INV-2). Limite noto: `Consent` e
  `Treatment` stanno sulla connessione `gdpr` e `Activity` su `activity`; sono coperti dal rollback solo se puntano allo stesso
  database di `user`. Una transazione per connessione non è atomica tra database diversi: non imitare.

## Non fa

- Non cancella né anonimizza nome, email o altri dati personali: lo fa il progetto ospite dopo la chiamata.
- Non purga gli account cancellati dopo un periodo di conservazione (`gdpr.config.retention` non è letta da nessun codice).
- Non manda email di conferma.
- Non esclude l'utente dal login: lo fa il provider utenti del modulo User (`BuildActiveUserProviderAction`).
- Non gestisce accesso (art. 15) né portabilità (art. 20): nessun export esiste nel modulo.


---

## Fonte: `docs/contracts/handle-registration-error-action.md`

---
title: "Contratto — HandleRegistrationErrorAction"
type: contract
action: "Modules\\Gdpr\\Actions\\Registration\\HandleRegistrationErrorAction"
module: Gdpr
status: active
tags: [contract, action, gdpr, registrazione, log, privacy]
created: 2026-11-26
updated: 2026-11-26
---

# HandleRegistrationErrorAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Registration/HandleRegistrationErrorAction.php`.

Stato d'uso: oggi **nessun codice la chiama** (`rg HandleRegistrationErrorAction`: solo la classe e il suo test). Né
`RegisterWidget` né `GdprConsentForm` la usano. Il contratto fissa cosa promette se qualcuno la collega, e cosa non va esteso.

## Input

- `execute(\Exception $e, XotBaseWidget $widget)`: l'eccezione della registrazione fallita. `$widget` non è usato nel corpo.
- Impliciti: IP e user agent della richiesta corrente.

## Output

- Nessuno (`void`). Non rilancia l'eccezione e non fa redirect.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GDPR-REGERR-INV-1 | L'errore è sempre scritto a livello `error` nel log prima di avvisare la persona. | — (non dimostrato) |
| GDPR-REGERR-INV-2 | La persona vede solo i testi generici `gdpr::register.error` e `gdpr::register.error_message`: il messaggio dell'eccezione non va mai nella notifica. | — (non dimostrato) |

Test: `tests/Unit/Actions/HandleRegistrationErrorActionTest.php` controlla solo che `execute` sia pubblico e abbia due
parametri (riflessione): non prova nessuna delle due regole.

## Effetti collaterali

Nell'ordine:

1. `Log::error('Registration failed: '.$e->getMessage(), ['exception' => $e, 'trace', 'ip', 'user_agent'])`.
2. `Filament\Notifications\Notification` di tipo `danger`, in sessione.

## Errori

- Nessuna eccezione propria. Se il log o la notifica falliscono, l'eccezione arriva al chiamante.

## Non fa

- Non fa rollback: la transazione della registrazione è del chiamante.
- Non distingue gli errori (utente duplicato, database giù, posta): messaggio unico.
- Non cancella né anonimizza i dati già salvati prima dell'errore.

Limite noto (privacy): il log contiene IP, user agent, stack trace e il messaggio dell'eccezione. Per una `QueryException` quel
messaggio include l'SQL con i valori legati (email, nome) e finisce in chiaro nel log applicativo. Prima di collegare l'Action,
decidere cosa si può scrivere nel log e per quanto tempo (nel modulo non c'è alcuna retention dei log: la chiave
`gdpr.config.retention` non è letta da nessun codice). Nel frattempo non imitare questo schema di log in codice nuovo.


---

## Fonte: `docs/contracts/handle-successful-registration-action.md`

---
title: "Contratto — HandleSuccessfulRegistrationAction"
type: contract
action: "Modules\\Gdpr\\Actions\\Registration\\HandleSuccessfulRegistrationAction"
module: Gdpr
status: active
tags: [contract, action, gdpr, registrazione, sessione, email]
created: 2026-11-26
updated: 2026-11-26
---

# HandleSuccessfulRegistrationAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Registration/HandleSuccessfulRegistrationAction.php`. Chiamanti: `Filament/Widgets/Auth/RegisterWidget.php`
(riga 161) e `GdprConsentForm.php` (riga 100), dopo che utente e consensi sono stati salvati.

## Input

- `execute(User $user, XotBaseWidget $widget)`: l'utente appena creato e il widget Livewire che ha ricevuto il form.

## Output

- Nessuno (`void`). L'effetto è la sessione autenticata e il redirect del widget.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GDPR-REGOK-INV-1 | L'utente appena registrato entra in sessione (`Auth::login`) prima di ogni altro passo, anche se la mail di verifica poi fallisce. | — (non dimostrato) |
| GDPR-REGOK-INV-2 | Un errore del server di posta non fa fallire la registrazione già salvata: l'eccezione è inviata a `report()` e non risale; il cittadino può chiedere un nuovo link da `verification.notice`. | — (non dimostrato) |
| GDPR-REGOK-INV-3 | Il redirect va alla pagina che richiedeva l'accesso (`redirectIntended`) e, in mancanza, all'URL di `GetPostLoginUrlAction` (area personale localizzata); mai a `route('dashboard')`, che nel front office risponde 404. | — (non dimostrato) |
| GDPR-REGOK-INV-4 | I testi della notifica di successo vengono da `gdpr::register.success` e `gdpr::register.success_message`: nessuna stringa nel codice. | — (non dimostrato) |

Test: `tests/Unit/Actions/HandleSuccessfulRegistrationActionTest.php` controlla solo che `execute` sia pubblico e abbia due
parametri (riflessione): non prova nessuna delle quattro regole.

## Effetti collaterali

Nell'ordine:

1. `Auth::login($user)` (sessione web, senza «ricordami»).
2. `ResendEmailVerificationAction->execute($user)` del modulo User: invio della mail con il link di verifica (servizio di posta),
   dentro `try/catch (\Throwable)` con `report($exception)`.
3. `Filament\Notifications\Notification` di successo, in sessione.
4. `$widget->redirectIntended(default: GetPostLoginUrlAction->execute())`.

## Errori

- Gli errori della mail non risalgono (INV-2). Qualsiasi altra eccezione (`Auth::login`, notifica, calcolo dell'URL) arriva al
  chiamante, che in `RegisterWidget` non la gestisce: l'utente è già salvato ma la pagina mostra un errore.

## Non fa

- Non crea l'utente e non salva consensi (`SaveGdprConsentsAction`, chiamata prima dal widget).
- Non verifica l'email: la persona è autenticata con l'email ancora non verificata finché non usa il link. Quali aree richiedono
  `verified` lo decide il progetto ospite.
- Non registra la registrazione nell'activity log (`LogRegistrationAction` del modulo User, chiamata dal widget).
- Non gestisce gli errori di registrazione (`HandleRegistrationErrorAction`, oggi senza chiamanti).


---

## Fonte: `docs/contracts/index.md`

---
title: "Behavioral and surface contracts — Gdpr"
type: index
unit: Gdpr
status: active
created: 2026-11-26
updated: 2026-12-24
---

# Behavioral and surface contracts — Gdpr

Indice operativo della cartella owner-local. Il formato e la governance condivisi sono in [Xot](../../../Xot/docs/contracts/README.md).

- [delete-account-action.md](contracts-01.md)
- [handle-registration-error-action.md](contracts-01.md)
- [handle-successful-registration-action.md](contracts-01.md)
- [revoke-gdpr-consents-action.md](contracts-01.md)
- [save-gdpr-consents-action.md](contracts-01.md)
- [save-registration-consents-action.md](contracts-01.md)
- [update-gdpr-consents-action.md](contracts-01.md)

## Altre voci

- Use [Xot contract authoring standard](../../../Xot/docs/contracts/contract-authoring-standard.md) and the shared template. Legacy behavior is documented as-is and is not a model for new code.


---

## Fonte: `docs/contracts/revoke-gdpr-consents-action.md`

---
title: "Contratto — RevokeGdprConsentsAction"
type: contract
action: "Modules\\Gdpr\\Actions\\Consent\\RevokeGdprConsentsAction"
module: Gdpr
status: active
tags: [contract, action, gdpr, consenso, revoca, art-7]
created: 2026-11-24
updated: 2026-11-26
related:
  - ../adr/0002-consent-proof-is-append-only.md
---

# RevokeGdprConsentsAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Consent/RevokeGdprConsentsAction.php` (GDPR art. 7 par. 3). Perché la revoca non cancella righe:
[ADR prova del consenso](decisions-01.md).

Ripristinato il 2026-11-26: il file era stato cancellato dal commit `bb71164f` (riordino dei docs «ceiling 100»).

## Input

- `execute(BaseUser $user)`: l'utente di cui si revocano i consensi.
- Impliciti: l'IP della richiesta corrente (`request()->ip()`) e l'utente autenticato (`auth()->id()`).

Unico chiamante: `Account\DeleteAccountAction` (riga 72, passo 1 della cancellazione). `Models/Traits/HasGdpr::revokeConsent()`
(riga 119) non passa da questa Action (`rg RevokeGdprConsentsAction`): revoca per tipo con codice proprio.

## Output

- Nessuno (`void`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GDPR-REVOKE-INV-1 | Revoca = `UPDATE` di `revoked_at`, `revoked_ip_address`, `updated_by`: nessuna riga di `consents` viene cancellata (traccia per l'art. 30). Una `DELETE` renderebbe la revoca stessa non dimostrabile. | `GDPR-REVOKE-INV-1` |
| GDPR-REVOKE-INV-2 | Tocca solo le righe con `revoked_at` nullo: una revoca precedente conserva data e IP originali. | `GDPR-REVOKE-INV-2` |
| GDPR-REVOKE-INV-3 | L'utente si riconosce da `user_id` + `user_type` in entrambe le forme (classe, scritta da `SaveGdprConsentsAction`; alias morph, scritto da `HasGdpr::giveConsent`); i consensi di un altro utente non si toccano. | `GDPR-REVOKE-INV-3` |
| GDPR-REVOKE-INV-4 | Scrive solo colonne che esistono in `consents` (DCP-285): mai `subject_type` né `revoked_user_agent`. | `GDPR-REVOKE-INV-4` |
| GDPR-REVOKE-INV-5 | Un utente senza consensi non è un errore: 0 righe aggiornate, nessuna riga creata. | `GDPR-REVOKE-INV-5` |

Test: `tests/Unit/Actions/RevokeGdprConsentsActionTest.php`, classe PHPUnit con `#[Group]` per metodo (il test 1 prova INV-2,
INV-3 e INV-4 perché esegue l'UPDATE reale; il test 2 INV-1; il test 3 INV-5). Ultimo esito noto: rosso il 2026-11-24 nel DB di
prova condiviso, perché la `UserFactory` scrive `users.state` che quella tabella non ha (errore prima di arrivare all'Action).
Non rieseguito il 2026-11-26: finché non torna verde il group seleziona il test ma non dimostra la regola.

## Effetti collaterali

- Una sola query: `UPDATE consents SET revoked_at = now(), revoked_ip_address = <ip>, updated_by = <auth id o id utente>
  WHERE user_id = ? AND user_type IN (alias morph, classe) AND revoked_at IS NULL`.

## Errori

- Le eccezioni del database arrivano al chiamante. Un utente senza consensi non è un errore (INV-5).

## Non fa

- Non salva lo user agent della revoca: manca la colonna `revoked_user_agent` (richiesta di schema in DCP-285).
- Non revoca un solo trattamento: revoca tutto.
- Non cancella l'utente né i suoi dati (`Account\DeleteAccountAction`).
- Non crea una riga che registri la revoca: la prova è la colonna `revoked_at` stessa.
- Non apre una transazione e non notifica l'utente.


---

## Fonte: `docs/contracts/save-gdpr-consents-action.md`

---
title: "Contratto — SaveGdprConsentsAction"
type: contract
action: "Modules\\Gdpr\\Actions\\SaveGdprConsentsAction"
module: Gdpr
status: active
tags: [contract, action, gdpr, consenso, art-7]
created: 2026-11-18
updated: 2026-11-26
related:
  - ../adr/0002-consent-proof-is-append-only.md
---

# SaveGdprConsentsAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SaveGdprConsentsAction.php`. Perché le righe non si sovrascrivono mai:
[ADR prova del consenso](decisions-01.md).

Ripristinato il 2026-11-26: il file era stato cancellato dal commit `bb71164f` (riordino dei docs «ceiling 100») mentre il
docblock dell'Action, l'ADR e i test continuavano a citarlo.

## Input

- `execute(User $user, array $consents, ?string $ipAddress = null, ?string $userAgent = null)`.
- `$user`: `Modules\User\Models\User`; si leggono solo `id` e la classe (non serve un utente salvato).
- `$consents`: `privacy_accepted`, `terms_accepted`, `marketing_consent` (`bool`); una chiave assente vale «rifiutato».
- IP e user agent: se `null`, quelli della richiesta corrente (`request()->ip()`, `request()->userAgent()`).

Chiamanti: `Filament/Widgets/Auth/RegisterWidget.php` e `GdprConsentForm.php` (le scelte arrivano da `CollectGdprConsentsAction`) e
`UpdateGdprConsentsAction`, che delega qui.

## Output

- Nessuno (`void`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GDPR-SAVE-INV-1 | Per ognuno dei tre trattamenti (`privacy_policy`, `terms_conditions`, `marketing_consent`) si scrive una riga di `consents`, accettato o rifiutato. Se manca anche una sola riga la registrazione non lascia la prova completa. | `GDPR-SAVE-INV-1` |
| GDPR-SAVE-INV-2 | Ogni riga porta `metadata.document_version` mai vuota, `metadata.locale`, `ip_address` e `user_agent`: senza versione non si dimostra quale testo è stato accettato. | `GDPR-SAVE-INV-2` |
| GDPR-SAVE-INV-3 | `accepted_at` è valorizzato solo se la scelta è vera; un rifiuto resta una riga con `accepted_at` nullo, mai una riga assente o accettata. | `GDPR-SAVE-INV-3` |
| GDPR-SAVE-INV-4 | Un trattamento mancante si crea da `TREATMENT_DEFAULTS` e uno senza versione riceve `1.0`: la prova non si salta mai in silenzio (art. 7 par. 1). | `GDPR-SAVE-INV-4` |
| GDPR-SAVE-INV-5 | Solo INSERT: una seconda chiamata aggiunge righe e non aggiorna né cancella le precedenti. | `GDPR-SAVE-INV-5` |

Test: `tests/Unit/Actions/SaveGdprConsentsActionTest.php` (intercetta gli INSERT su `consents` con l'evento `creating` e li
blocca: prova le righe che l'Action scriverebbe, non lo schema reale della tabella).

## Effetti collaterali

Nell'ordine, per ognuno dei tre trattamenti:

1. `Treatment::firstOrCreate(['name' => …], TREATMENT_DEFAULTS[…])`.
2. Se il trattamento esistente non ha `documentVersion`: `forceFill(['documentVersion' => '1.0'])->save()`.
3. `Consent::create` con `user_id`, `user_type` (classe), `treatment_id`, `type`, `accepted_at`, `subject_id`, `created_by` e
   `updated_by` (= id dell'utente), `ip_address`, `user_agent`, `metadata` (`document_version`, `document_url`, `locale`).

Poi una riga `Log::debug('GDPR consents saved via action', …)` con `user_id`, `ip` e le scelte.

## Errori

- Le eccezioni del database arrivano al chiamante: la registrazione deve fallire, non riuscire senza prova (INV-1).
- Nessuna validazione: una scelta mancante diventa un rifiuto, non un errore (INV-3).
- Un trattamento fuori da `TREATMENT_DEFAULTS` darebbe `Log::warning` e verrebbe saltato; con la mappa fissa a tre voci il
  ramo oggi non è raggiungibile.

## Non fa

- Non valida le scelte obbligatorie: lo fanno il form di registrazione e `Validation\ValidateGdprConsentAction`.
- Non revoca né aggiorna consensi esistenti (`Consent\RevokeGdprConsentsAction`).
- Non scrive i sette trattamenti del listener `SaveGdprConsents`: quelli li scrive `Consent\SaveRegistrationConsentsAction`
  (vedi il suo contratto: salta in silenzio i trattamenti mancanti, da non imitare).
- Non apre una transazione propria: nel `RegisterWidget` gira dentro `DB::connection('user')->transaction()` (riga 151), ma la
  tabella `consents` è sulla connessione del modulo, quindi l'atomicità vale solo se le connessioni puntano allo stesso database.
- Non manda email e non decide dove vanno le persone dopo la registrazione.

Limite noto: il `Log::debug` finale scrive IP e scelte del cittadino nel log applicativo (dato personale, livello debug): non
imitarlo in codice nuovo e non lasciare il livello debug acceso in produzione. Le descrizioni dei tre trattamenti in
`TREATMENT_DEFAULTS` sono testo italiano nel codice (non passano dai file di lingua).


---

## Fonte: `docs/contracts/save-registration-consents-action.md`

---
title: "Contratto — SaveRegistrationConsentsAction"
type: contract
action: "Modules\\Gdpr\\Actions\\Consent\\SaveRegistrationConsentsAction"
module: Gdpr
status: active
tags: [contract, action, gdpr, consenso, listener, legacy]
created: 2026-11-26
updated: 2026-11-26
related:
  - ../adr/0002-consent-proof-is-append-only.md
  - save-gdpr-consents-action.md
---

# SaveRegistrationConsentsAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Consent/SaveRegistrationConsentsAction.php`. Chiamante: il listener `Listeners/SaveGdprConsents` (evento
`Modules\User\Events\UserRegistered`).

**Comportamento legacy**: documentato com'è, non è il modello per codice nuovo. Il percorso che fa fede per la prova del consenso
alla registrazione è `SaveGdprConsentsAction` ([contratto](contracts-01.md)), che non salta nulla in silenzio.

Stato d'uso: nessun codice di produzione lancia `UserRegistered` (`rg "new UserRegistered|UserRegistered::dispatch"` fuori dai
test: nessun risultato); `RegisterWidget` salva i consensi chiamando direttamente `SaveGdprConsentsAction`. Questa Action oggi
parte solo se un progetto ospite emette l'evento.

## Input

- `execute(User $user, array $formData, ?string $ipAddress = null, ?string $userAgent = null)`.
- `$formData`: dati grezzi del form; si leggono i campi `privacy_policy_accepted`, `terms_accepted`, `data_processing_accepted`,
  `marketing_consent`, `profiling_consent`, `analytics_consent`, `third_party_consent`.
- IP e user agent: nessun default alla richiesta corrente (se `null` restano `null` nella riga).

## Output

- Nessuno (`void`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GDPR-REGCONS-INV-1 | Solo INSERT (`Consent::create`): una chiamata aggiunge righe, non aggiorna né cancella quelle esistenti. | — (non dimostrato) |
| GDPR-REGCONS-INV-2 | Una riga per ogni campo **presente** nel form (`isset`), accettato o rifiutato (`accepted_at` nullo per il rifiuto); un campo assente non produce nessuna riga. | — (non dimostrato) |
| GDPR-REGCONS-INV-3 | Le righe portano `ip_address` e `user_agent` ricevuti e `created_by`/`updated_by` = `'system'`. | — (non dimostrato) |

Test: `tests/Unit/Listeners/SaveGdprConsentsTest.php` prova solo che il listener delega all'Action con gli stessi argomenti
(Action finta): il comportamento dell'Action non ha test.

## Effetti collaterali

1. Una `SELECT` su `treatments` per i sette nomi noti.
2. `Consent::create` per ogni campo presente il cui trattamento esiste.
3. `Log::debug('GDPR consents saved for user registration', …)` con `user_id`, `ip` e l'elenco dei campi mappati.

## Errori

- Le eccezioni del database arrivano al chiamante (il listener).
- Nessuna validazione: un valore non booleano è convertito con `(bool)`.

## Non fa

- Non crea i trattamenti mancanti.
- Non scrive `metadata` (né `document_version` né `locale`): la riga non dice quale testo è stato accettato.
- Non revoca né aggiorna consensi esistenti.
- Non valida che i consensi obbligatori siano accettati.

Limiti noti:

- Un trattamento assente da `treatments` viene saltato **in silenzio**, senza log né errore: la registrazione risulta riuscita
  senza prova per quel consenso. È l'errore che DCP-135 ha corretto in `SaveGdprConsentsAction`, qui rimasto (ADR
  [prova del consenso](decisions-01.md), sezione Conseguenze).
- `created_by`/`updated_by` valgono la stringa `'system'`: un commento di `SaveGdprConsentsAction` dice che quelle colonne sono
  uuid e che una stringa veniva rifiutata da MariaDB/MySQL. Nessun test esercita questo percorso su un database reale, quindi
  non si sa se oggi fallisce.
- Il `Log::debug` scrive `user_id` e IP nel log applicativo (dato personale).


---

## Fonte: `docs/contracts/update-gdpr-consents-action.md`

---
title: "Contratto — UpdateGdprConsentsAction"
type: contract
action: "Modules\\Gdpr\\Actions\\UpdateGdprConsentsAction"
module: Gdpr
status: active
tags: [contract, action, gdpr, consenso, profilo]
created: 2026-11-26
updated: 2026-11-26
related:
  - ../adr/0002-consent-proof-is-append-only.md
  - save-gdpr-consents-action.md
---

# UpdateGdprConsentsAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/UpdateGdprConsentsAction.php`. Cambiare idea sul consenso (dal profilo) **aggiunge** righe: perché è nell'
[ADR prova del consenso](decisions-01.md).

Stato d'uso: nessun codice di produzione nel repository la chiama (`rg UpdateGdprConsentsAction`: solo la classe). È un punto
di ingresso per i progetti ospite.

## Input

- `execute(User $user, array $consents, ?string $ipAddress = null, ?string $userAgent = null)`: gli stessi argomenti di
  `SaveGdprConsentsAction` (`privacy_accepted`, `terms_accepted`, `marketing_consent`).

## Output

- Nessuno (`void`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GDPR-UPDATE-INV-1 | Non aggiorna mai una riga esistente: delega a `SaveGdprConsentsAction` e quindi aggiunge una riga per trattamento, così la storia delle scelte resta la prova (art. 7). | — (non dimostrato: `GDPR-SAVE-INV-5` prova la regola sulla Action a cui delega, non questa) |

## Effetti collaterali

- Quelli di `SaveGdprConsentsAction` (vedi il suo contratto): `Treatment::firstOrCreate`, tre `Consent::create`, un `Log::debug`.

## Errori

- Quelli di `SaveGdprConsentsAction`: le eccezioni del database arrivano al chiamante.

## Non fa

- Non revoca: per ritirare tutti i consensi serve `Consent\RevokeGdprConsentsAction`.
- Non confronta la scelta nuova con l'ultima: una chiamata con gli stessi valori aggiunge comunque tre righe.
- Non controlla che l'utente autenticato sia `$user`: l'autorizzazione è del chiamante.
- Non calcola lo stato attuale: chi legge deve prendere l'ultima riga non revocata per trattamento.
