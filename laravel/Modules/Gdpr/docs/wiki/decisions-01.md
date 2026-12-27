# decisions-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/adr/0000-template.md`

---
status: proposed
date: YYYY-MM-DD
decision-makers: []
---

# ADR — <decisione in una riga>

## Contesto e problema

Quale fatto verificato rende necessaria la decisione? Chiudi con la domanda a cui risponde.

## Driver della decisione

- <vincolo, rischio o obiettivo>

## Alternative considerate

- <opzione e motivo per cui è seria>
- <opzione e motivo per cui è seria>

## Decisione

Scelta: **<opzione>**, perché <driver principale>.

## Conseguenze

- Positiva: <effetto>
- Negativa/debito: <effetto>

## Conferma

Indica test, static check o controllo ripetibile che dimostra il rispetto della decisione.


---

## Fonte: `docs/adr/0001-account-deletion-deactivates-and-keeps-proof.md`

---
title: "ADR — La cancellazione dell'account (art. 17) disattiva l'utente e conserva la prova"
type: decision
status: accepted
module: Gdpr
tags: [adr, gdpr, art-17, cancellazione, account]
created: 2026-11-24
updated: 2026-11-26
decision-makers: Gdpr module owner
related:
  - ../contracts/delete-account-action.md
  - ../../database/migrations/2026_11_12_000002_add_revocation_columns_to_consents_table.php
---

# ADR: la cancellazione dell'account disattiva l'utente e conserva la prova

## Contesto

- L'interessato può chiedere la cancellazione (GDPR art. 17); il titolare deve però poter dimostrare consensi e revoche (art. 7
  par. 1, art. 30) e, per alcuni progetti, conservare dati per obblighi di legge.
- `BaseUser` non usa `SoftDeletes` né uno scope globale: la purga differita e il back office devono continuare a vedere gli utenti
  cancellati (`Modules/User/app/Actions/Auth/BuildActiveUserProviderAction.php`, docblock).
- Il 12/11/2026 "elimina account" dava 500: `revoked_at`, `revoked_ip_address`, `metadata` non esistevano in `consents`
  (causa e rimedio nel commento di `database/migrations/2026_11_12_000002_add_revocation_columns_to_consents_table.php`; il
  documento `docs/account-deletion-consents-columns.md` è stato tolto dal riordino dei docs del 2026-11-25).
- Domanda: cosa fa, nel modulo condiviso, "cancella il mio account", e cosa resta al progetto?

## Driver della decisione

- Prova: consensi, revoche e richiesta di cancellazione devono restare dimostrabili (art. 7 par. 1, art. 30) anche dopo la chiusura
  dell'account.
- Effetto immediato: dopo «elimina il mio account» nessun accesso (web, API, «ricordami») deve funzionare.
- Agnosticismo: il modulo è condiviso e non conosce i dati personali degli altri moduli (profili, prenotazioni, segnalazioni),
  quindi non può decidere cosa anonimizzare.
- Compatibilità: purga differita e back office devono continuare a vedere gli utenti cancellati; nessuno scope globale sull'utente.
- Atomicità: i passi del modulo devono riuscire o fallire insieme.

## Decisione

`Account\DeleteAccountAction::execute()` (rotta `account.delete`, ability `deleteOwnAccount`):

1. revoca tutti i consensi (`Consent\RevokeGdprConsentsAction`);
2. registra la richiesta come riga `consents` di tipo `account_deletion`, con motivo in `metadata.reason`;
3. valorizza `deleted_at`/`deleted_by` sull'utente (nessun DELETE fisico);
4. revoca token Passport, refresh token e "ricordami" (`Modules\User\Actions\Auth\RevokeUserAccessAction`);
5. segna `deleted_at` sulle activity dell'utente, se il modulo Activity è installato;
6. chiude e invalida la sessione.

L'esclusione dal login sta nel provider utenti del modulo User (`BuildActiveUserProviderAction`), non qui. Nome ed email **non**
vengono toccati: anonimizzare è compito del progetto, che conosce la propria informativa.

## Alternative scartate

- DELETE fisico dell'utente: cancella a cascata anche la prova dei consensi e rompe le chiavi esterne degli altri moduli.
- `SoftDeletes` su `BaseUser`: lo scope globale nasconderebbe gli utenti a back office e purga; il filtro serve solo al login.
- Anonimizzazione nel modulo Gdpr: quali campi anonimizzare dipende dal progetto (profili, prenotazioni, segnalazioni) e il modulo
  non li conosce.

## Conseguenze

- Pro: l'account è chiuso subito ovunque (web, API, "ricordami") e la prova di consensi, revoca e richiesta resta.
- Contro: i dati personali restano finché il progetto non li anonimizza; serve una purga periodica (non esiste).
- Debito: la transazione è sulla connessione `user`, mentre `Consent` è su `gdpr` e `Activity` su `activity`: l'atomicità vale solo
  se le connessioni puntano allo stesso database.

## Conferma

- A valle, nel modulo User: `cd laravel && vendor/bin/pest Modules/User/tests/Feature/Auth/DeletedAccountAccessTest.php` fallisce se un
  utente con `deleted_at` entra ancora.
- Percorso HTTP completo, nel modulo Fixcity: `vendor/bin/pest Modules/Fixcity/tests/Feature/Privacy/AccountDeletionFromSettingsTest.php`
  (POST `/it/account/delete`: `deleted_at` valorizzato, riga `account_deletion` in `consents`, ospite dopo la risposta; senza
  `confirm` l'account resta). Non prova revoca dei consensi, token e activity.
- Nel modulo Gdpr nessun test esercita `DeleteAccountAction`: solo regola di review. Nessun `forceDelete()` né `delete()` dell'utente
  nell'Action, ability `deleteOwnAccount` e non `delete`; invarianti `GDPR-DELETE-INV-1`…`5` nel
  [contratto](contracts-01.md), tutte senza group.


---

## Fonte: `docs/adr/0002-consent-proof-is-append-only.md`

---
title: "ADR — La prova del consenso è una riga per scelta, mai sovrascritta"
type: decision
status: accepted
module: Gdpr
tags: [adr, gdpr, consenso, art-7, audit]
created: 2026-11-24
updated: 2026-11-26
decision-makers: Gdpr module owner
related:
  - ../contracts/save-gdpr-consents-action.md
  - ../contracts/revoke-gdpr-consents-action.md
  - ../stories/0010-dcp-135-registrazione-documenti-accettati-termini-e-consensi-registrati.story.md
---

# ADR: la prova del consenso è una riga per scelta, mai sovrascritta

## Contesto

- GDPR art. 7 par. 1: il titolare deve poter **dimostrare** che l'interessato ha acconsentito, e a quale testo.
- DCP-135 (2026-10-13): `SaveGdprConsentsAction` creava un `Consent` solo se trovava il `Treatment`; con `Treatment::count() = 0`
  nessuna registrazione lasciava traccia, e il `Consent` non portava la versione del documento accettato.
- DCP-285: `RevokeGdprConsentsAction` scriveva colonne inesistenti (`subject_type`, `revoked_user_agent`) e falliva sempre.
- Un agente che "pulisce" il codice tende a usare `updateOrCreate` per utente e trattamento, a saltare un trattamento mancante o a
  cancellare le righe revocate. Domanda: come si conserva la prova di ogni scelta nel tempo?

## Driver della decisione

- Dimostrabilità: l'art. 7 par. 1 chiede di provare che l'interessato ha acconsentito **e a quale testo**; una riga per scelta, con
  versione del documento, data, IP e user agent, è la prova minima.
- Storia: cambiare idea è un fatto nuovo, non una correzione del vecchio; sovrascrivere cancella proprio la prova di cosa valeva prima.
- Nessun fallimento muto: una registrazione non deve riuscire senza prova (DCP-135, con `Treatment::count() = 0`).
- Revoca dimostrabile (art. 7 par. 3 e art. 30): la revoca deve restare leggibile, quindi si marca la riga e non la si toglie.
- Semplicità: una sola tabella, senza una seconda fonte di storico da tenere allineata.

## Decisione

- `SaveGdprConsentsAction` fa solo `Consent::create`: una riga per ognuno dei tre trattamenti, **anche se rifiutato**
  (`accepted_at` nullo), con `metadata.document_version`, `metadata.document_url`, `metadata.locale`, `ip_address`, `user_agent`.
  `UpdateGdprConsentsAction` delega a lei: cambiare idea dal profilo aggiunge righe.
- Un trattamento mancante si crea da `TREATMENT_DEFAULTS`; uno senza versione riceve `1.0` (stessa classe).
- La revoca (`Consent\RevokeGdprConsentsAction`) è un `UPDATE` di `revoked_at` e `revoked_ip_address` sulle righe non ancora revocate:
  nessuna riga si cancella.
- Lo stato attuale di un consenso è l'ultima riga per trattamento non revocata.

## Alternative scartate

- Una riga per utente e trattamento aggiornata in place (`updateOrCreate`): perde la storia, cioè proprio la prova di cosa era
  stato accettato prima.
- Saltare il trattamento mancante con un warning (comportamento pre DCP-135): la registrazione "riesce" senza prova.
- Cancellare le righe alla revoca: la revoca stessa non sarebbe più dimostrabile (art. 30, registro).
- Tabella di storico separata: due fonti da tenere allineate per un'informazione che una tabella sola già esprime.

## Conseguenze

- Pro: ogni scelta è dimostrabile con data, IP, user agent, versione e lingua.
- Contro: `consents` cresce a ogni modifica; chi legge lo stato deve prendere l'ultima riga, non "la" riga.
- Debito: lo user agent della revoca non si salva (manca `revoked_user_agent`); `Consent\SaveRegistrationConsentsAction` (listener
  `SaveGdprConsents`, sette trattamenti) salta ancora i trattamenti mancanti e scrive `created_by = 'system'`;
  `Account\DeleteAccountAction` usa `updateOrCreate` per la riga `account_deletion` (una per utente, voluto).

## Conferma

- Registrazione (append-only): `cd laravel && vendor/bin/pest Modules/Gdpr/tests --group=GDPR-SAVE-INV-5` (e `GDPR-SAVE-INV-1`…`4`,
  in `tests/Unit/Actions/SaveGdprConsentsActionTest.php`): fallisce se `SaveGdprConsentsAction` aggiorna invece di inserire, salta un
  trattamento o perde la versione. Gli INSERT sono intercettati dall'evento `creating`: il test non prova lo schema reale.
- Revoca senza cancellazioni: `GDPR-REVOKE-INV-1` in `tests/Unit/Actions/RevokeGdprConsentsActionTest.php::test_keeps_the_revoked_consents_as_audit_trail_instead_of_deleting_them`.
  Ultimo esito noto rosso (2026-11-24, DB di prova condiviso indietro: colonna `users.state`), non rieseguito il 2026-11-26: finché
  non torna verde vale la revisione.
- Regola di review: nessun `delete()` né `updateOrCreate` su `Consent` nel flusso di registrazione e di revoca. Unica eccezione
  voluta: la riga `account_deletion` di `Account\DeleteAccountAction`.
- Contratti: [SaveGdprConsentsAction](contracts-01.md), [RevokeGdprConsentsAction](contracts-01.md).


---

## Fonte: `docs/adr/0003-cookie-banner-wired-by-the-module.md`

---
title: "ADR — Il banner cookie è cablato dal provider del modulo, sopra il pacchetto statikbe"
type: decision
status: accepted
module: Gdpr
tags: [adr, gdpr, cookie, banner, provider, middleware]
created: 2026-11-24
updated: 2026-11-26
decision-makers: Gdpr module owner
related:
  - ../stories/0018-dcp-445-guardia-del-cablaggio-del-banner-cookie.story.md
  - ../stories/0019-dcp-454-terze-parti-prima-del-consenso-gravatar-e-openstreetmap.story.md
---

# ADR: il banner cookie è cablato dal provider del modulo, sopra il pacchetto statikbe

## Contesto

- Il banner viene da `statikbe/laravel-cookie-consent`, che porta traduzioni solo en, es, fr, nl, oc e una vista sua.
- Il commit "." `78c4ef9` (un mirror) ha riportato `GdprServiceProvider` a una versione vecchia: `/cookie-policy` con 20 chiavi grezze,
  **nessun banner su nessuna pagina**, terze parti caricate prima della scelta; i test restavano verdi (DCP-445).
- Il flag `cookie_banner_on` è del tenant, e il tenant si conosce solo con la richiesta.
- Domanda: dove e come si attacca il banner perché non sparisca in silenzio?

## Driver della decisione

- Lingue: il pacchetto traduce solo en, es, fr, nl, oc, mentre il modulo serve it, en, de, es; senza le righe del modulo il banner
  mostra le chiavi grezze.
- Ordine di boot: il pacchetto registra il suo namespace dopo il provider, quindi un'aggiunta fatta al boot del provider verrebbe
  coperta.
- Multi-tenant: il flag `cookie_banner_on` è del tenant, che si conosce solo con la richiesta, non all'avvio.
- Nessun fallimento muto: il banner non deve sparire senza che un test se ne accorga (DCP-445: un mirror ha riportato il provider
  indietro, nessun banner su nessuna pagina, test verdi).
- Agnosticismo: il modulo è condiviso tra progetti e non deve richiedere copie di viste e traduzioni in ogni app.

## Decisione

In `app/Providers/GdprServiceProvider.php::boot()`:

- traduzioni `cookie-consent` del modulo (it, en, de, es) aggiunte con `addLines` dentro `app->booted()`, perché il pacchetto
  registra il suo namespace dopo il provider e altrimenti vincerebbe;
- `View::prependNamespace('cookie-consent', resources/views/cookie-consent)`: la vista del modulo prevale (DCP-153);
- `InjectCookieBanner` sempre aggiunto al gruppo `web`, sul kernel HTTP (il kernel risincronizza i gruppi sul router);
- il middleware (`app/Http/Middleware/InjectCookieBanner.php`) valuta `GdprData::make()->cookie_banner_on` **a ogni richiesta**.

## Alternative scartate

- Pubblicare viste e traduzioni del pacchetto nell'app: copie per progetto che invecchiano, e il modulo non sarebbe più agnostico.
- Decidere al boot del provider se registrare il middleware (com'era): dipende da quale tenant è attivo all'avvio, sbagliato in un'app
  multi-tenant.
- Includere il banner a mano nel layout di ogni tema: basta un tema che se ne dimentica.

## Conseguenze

- Pro: un solo punto di cablaggio, testi in quattro lingue, banner per tenant.
- Contro: il provider dipende dall'ordine di boot del pacchetto (`app->booted`); un mirror che riporta indietro il file lo rompe.
- Debito: nessuno noto oltre alla fragilità dei mirror, coperta dalla guardia.

## Conferma

Il cablaggio è rispettato finché `CookieConsentWiringTest` resta verde: è la guardia di DCP-445 e controlla le tre parti della
decisione (testi nelle quattro lingue, vista del modulo, middleware nel gruppo `web`). Punti di cablaggio:
`Modules/Gdpr/app/Providers/GdprServiceProvider.php`, `Modules/Gdpr/app/Http/Middleware/InjectCookieBanner.php`, testi in
`Modules/Gdpr/lang/cookie-consent/{it,en,de,es}/texts.php`, vista in `Modules/Gdpr/resources/views/cookie-consent/index.blade.php`.

## Verifica

`vendor/bin/pest Modules/Gdpr/tests/Unit/Providers/CookieConsentWiringTest.php` (3 test, verdi il 2026-11-24): fallisce se le righe di
`texts.php` non si risolvono nelle quattro lingue, se `cookie-consent::index` non è la vista del modulo o se `InjectCookieBanner` non è
nel gruppo `web`.


---

## Fonte: `docs/adr/README.md`

---
title: "ADR del modulo Gdpr"
type: index
tags: [adr, decisioni, gdpr]
created: 2026-11-18
updated: 2026-12-08
---

# ADR del modulo Gdpr

Il **perché** delle forme di codice del modulo Gdpr che un agente rischia di "semplificare": come si conserva la prova dei
consensi (GDPR art. 7), cosa fa la cancellazione dell'account (art. 17) e dove si attacca il banner dei cookie.

Quando leggerli: prima di toccare `consents`/`treatments`, le Action di `app/Actions/Consent` e `app/Actions/Account`, oppure
`GdprServiceProvider` e `InjectCookieBanner`. Formato e regole (sei sezioni in italiano: Contesto, Driver della decisione, Alternative scartate, Decisione, Conseguenze, Conferma;
nomi senza date): `Modules/Xot/docs/rules/action-behavioral-contract.md` e `Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`.

## Decisioni

- [La prova del consenso è una riga per scelta, mai sovrascritta](decisions-01.md) — solo INSERT alla registrazione, revoca con `revoked_at`, nessun DELETE.
- [La cancellazione dell'account disattiva l'utente e conserva la prova](decisions-01.md) — `deleted_at` + revoca consensi e token; anonimizzare è compito del progetto.
- [Il banner cookie è cablato dal provider del modulo](decisions-01.md) — traduzioni, vista e middleware sopra statikbe, flag del tenant valutato a ogni richiesta.

## Stato di copertura (2026-11-26)

- 3 decisioni, tutte `accepted`, con le sei sezioni e `decision-makers`.
- Conferma: il banner cookie ha un test verde dedicato (`CookieConsentWiringTest`); la prova del consenso ha i group
  `GDPR-SAVE-INV-1`…`5`; la cancellazione dell'account non ha nessun test nel modulo (la prova sta in User e Fixcity) e la revoca ha
  un test rosso nell'ultimo esito noto. Dettaglio nel [README dei contratti](contracts-01.md).
- Nessun ADR superato e nessun file non-decisione in questa cartella.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Gdpr** (repository Git `module_gdpr_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](contracts-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [Architecture Decision Records — Gdpr](decisions-01.md) — active


---

## Fonte: `docs/adr/index.md`

---
title: "Architecture Decision Records — Gdpr"
type: index
unit: Gdpr
status: active
created: 2026-11-26
updated: 2026-11-26
---

# Architecture Decision Records — Gdpr

Indice operativo della cartella owner-local. Il formato e la governance condivisi sono in [Xot](../../../Xot/docs/adr/README.md).

- [0001-account-deletion-deactivates-and-keeps-proof.md](decisions-01.md)
- [0002-consent-proof-is-append-only.md](decisions-01.md)
- [0003-cookie-banner-wired-by-the-module.md](decisions-01.md)
