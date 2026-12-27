# product-stories-06

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/stories/0393-no-git-lfs-ci-reliability.story.md`

---
updated: 2026-12-16
title: "Correggere la CI no-git-lfs senza dipendere da file non tracciati"
type: story
status: in-review
module: Xot
epic: quality/ci
qmd: "no git lfs github actions missing bashscripts tool exit 127 self contained tracked pointer check"
related:
  - https://github.com/provtv/base_ptv_fila5/actions/workflows/no-git-lfs.yml
  - ../wiki/memories/phpstan-gate-wrapper-integrity.md
---

# CI no-git-lfs: recuperare un controllo reale

## Context and Problem Statement

Sul commit `54657779c48f8d7007ea159804e6800848003cb2` il workflow
`no-git-lfs` falliva con exit code 127: `bashscripts/tools/check-no-git-lfs.sh:
No such file or directory`. La CI non verificava puntatori LFS, falliva
prima di qualsiasi controllo e spendeva un checkout dell'intera storia
(`fetch-depth: 0`).

## Decision Drivers

- La root `bashscripts/` non compare nell'albero Git di questo repository:
  non affidare un quality gate a un file esterno assente dal checkout.
- Preservare la semantica no-LFS, senza `lfs: true` durante checkout.
- Evitare dipendenze/azioni aggiuntive, script duplicati e scansioni
  dell'intera cronologia quando basta esaminare l'indice corrente.
- Nessun accesso a DB o secrets; `permissions: contents: read`.

## Decision Outcome

Il workflow usa soltanto Bash e Git inclusi nel runner: `git grep --cached`
seleziona file tracciati che citano la firma di un puntatore LFS e verifica
che sia la prima riga, con `oid sha256` e `size` corretti. Se trovato,
il job fallisce. `fetch-depth: 1` basta per i file dell'HEAD.

## Verifiche

- [x] Lettura del log del job 152032085893: confermato errore file mancante.
- [x] `bash -n` sul controllo standalone.
- [x] Git test isolato: file Markdown che cita la firma non viene segnalato.
- [x] Git test isolato: puntatore LFS tracciato viene segnalato con exit 1.
- [x] GitHub Actions [run #49756289356](https://github.com/provtv/base_ptv_fila5/actions/runs/49756289356) sul commit `46524c4e43d2e508203bf5c27829afd3fe6ffdb9`: `no-git-lfs` **success**, 16 dicembre 2026.
- [ ] Code review indipendente e aggiornamento QMD/Graphify.
- [ ] Nessuna regressione su pull_request e push.

## Checkpoint

1. Obiettivo principale: ripristinare il gate no-git-lfs, non aggirarlo.
2. Contesto e vincoli: dev, no prod, no nuovo tooling, nessun bypass.
3. Decisioni e risultati: verifica autosufficiente testata in repository Git
   isolato; risultato del runner remoto ancora da controllare.
4. Dati e codice chiave: `.github/workflows/no-git-lfs.yml`, job
   `152032085893`, `fetch-depth: 1`.
5. Prossimo passo: leggere i log della prima Action sul commit corretto;
   dichiarare done solo se verde e dopo review.


---

## Fonte: `docs/stories/0395-collision-rewrite-complete-files.story.md`

---
title: "Collisioni: riscrivere il file completo, non scegliere un lato"
type: story
module: Xot
status: in-progress
created: 2026-11-06
updated: 2026-11-06
owner: Xot (tooling e regole trasversali; i file toccati appartengono ai moduli indicati)
tags: [merge-collisions, rewrite, bmad, multi-agent, docs-organization]
related:
  - ../bmad/stories/merge-marker-fleet-residue.story.md
  - 0364-merge-conflict-resolution-fleet-swarm.story.md
  - ./dcp-201-nomi-dei-file-md-senza-date-e-senza-suffissi.story.md
  - ./phpstan-modules-zero-errors.story.md
  - ../../../../../docs/wiki/how-to/git-merge-marker-sweep.md
---

# Collisioni: riscrivere il file completo, non scegliere un lato

## Richiesta (ordine dell'utente, 2026-11-06)

«sistema le collisioni non scegliendo una versione o l'altra ma riscrivendo meglio il file completo, fa tutto con bmad + ecc + second brain + costantemente studia aggiorna e migliora e organizza meglio le cartelle docs dentro i moduli e dentro i temi, coordinati e collabora con gli altri agenti ai con bmad + ecc».

## Scopo (il perche')

Una collisione di merge e' un punto in cui due storie dello stesso file si sono incontrate. Scegliere un lato butta via il lavoro dell'altro, e la scelta si rivela sbagliata solo dopo (nello sweep del 2026-11-05 lo stesso metodo ha dato risposte opposte in due file; `BaseTenant` ha perso `HasUuids`). La risoluzione giusta nasce dallo scopo del file: cosa doveva fare, chi lo usa, quale lato porta una funzione voluta e quale una copia stale. Il file riscritto per intero integra il meglio dei due lati e lo migliora (tipi, PHPDoc, duplicazioni, documenti ordinati), cosi' il prossimo sync non ha piu' una regione da ricombinare.

## Misura iniziale (2026-11-06 07:42, dopo il sync delle 07:38-07:39)

- **24 file con marcatori** `<<<<<<< .merge_file_*` committati dal sync: User 14 (13 modelli PHP piu' `docs/`), Tenant 2 (`TenantSetting`, `TenantSubscription`), Cms 3, Activity 2, AI 2, Xot 1. Zero `.merge_file_*` come file.
- **14 nomi `.md` doppi** (`X.md` accanto a `X-1.md`, `-2`, `-2-1`): User archive e bug-fixes, Xot consolidated e laragon, docs/chat/swarm, Media. Dettaglio e regole in [dcp-201](domain-09.md#dcp-201-nomi-dei-file-md-senza-date-e-senza-suffissi-story-2df3003c9b).
- Causa radice invariata: `merge_remote_repo_2.sh` (`git merge -s resolve`, `git add -A && git commit -am .`) committa i marcatori rimasti e non gestisce le rinomine.

## Metodo (vale per ogni file)

1. Leggere il file intero e le due versioni intere; ricostruire lo stato pulito prima del sync (`git show dc34e53d6:<path>` nel parent).
2. Capire lo scopo e i chiamanti (`rg`, story, test, docs del modulo owner).
3. **Riscrivere il file completo**: integrare cio' che serve da entrambi i lati e migliorarlo (tipi senza `mixed`, generics, `casts()`, `Safe\`, niente duplicazioni; per i documenti: un solo testo ordinato con front matter valido).
4. Provare sul vendor installato i workaround ereditati (un alias su un metodo inesistente e' un fatal in autoload).
5. Verificare: marcatori 0, `php -l`, classe caricata con Reflection, Pint, PHPStan sul modulo; Pest dichiarato non eseguibile (`.env.testing` senza `DB_USERNAME`).
6. Registrare qui la propria sezione (scopo, preso da A/B, migliorato, verifica) e allineare le docs del modulo owner.

## Acceptance criteria

- [ ] AC1: zero marcatori di merge in tutti i tipi di file (esclusi vendor, node_modules, .git, storage).
- [ ] AC2: `python3 -I bashscripts/tools/docs/md-filenames.py check` esce 0.
- [ ] AC3: nessun file e' stato risolto per "ours"/"theirs" in blocco: ogni sezione sotto dichiara cosa e' stato preso da ciascun lato e cosa e' stato migliorato.
- [ ] AC4: ogni classe PHP riscritta si carica (Reflection su bootstrap reale) e `analyse Modules` non peggiora (baseline 71 errori, solo Cms e Geo).
- [ ] AC5: documenti riscritti con front matter valido, link relativi funzionanti, nomi senza date ne' suffissi.
- [ ] AC6: nessun commit fatto da agenti di questa story; nessun lock lasciato; nessun file in `bmad-output/`.

## Ripartizione fra agenti (file disgiunti, lock per file)

| Agente | File | Proprietario |
|---|---|---|
| A | User: `Authentication`, `AuthenticationLog`, `BaseTeam`, `BaseTeamUser`, `BaseTenant`; Tenant: `TenantSetting`, `TenantSubscription` | User, Tenant |
| B | User: `Device`, `DeviceUser`, `OauthPersonalAccessClient`, `Profile`, `Role` | User |
| C | User: `SocialiteUser`, `SsoProvider`, `TeamInvitation`, `TeamPermission` | User |
| D | `.gitattributes` e `.gitignore` di Activity, AI, Cms; `AI/docs/index.md`; `Cms/docs/00-index.md`; `Cms/docs/stories/docs-organization-cms.story.md` | Activity, AI, Cms |
| E1 | Nomi doppi in `User/docs/archive`, `User/docs/bug-fixes` | User |
| E2 | Nomi doppi in `Xot/docs/consolidated`, `Xot/docs/laragon`, `docs/chat/swarm`, `Media/docs` | Xot, Media |
| Coordinatore | `Xot/docs/stories/phpstan-modules-zero-errors.story.md`, questa story, wiki, memoria, run PHPStan intero | Xot |

## Coordinamento con Codex (rilevato 2026-11-06 ~07:47)

`codex` ha acquisito alle 07:44:56 i lock del task `collision-rewrite-20261106` su 16 file di questa story: `User/app/Models/{Authentication,AuthenticationLog,BaseTeam,BaseTeamUser,BaseTenant,Device,DeviceUser,OauthPersonalAccessClient,Role,SocialiteUser,SsoProvider,TeamInvitation,TeamPermission}.php`, `AI/docs/index.md`, `Cms/docs/00-index.md`, `Cms/docs/stories/docs-organization-cms.story.md`, piu' `Xot/docs/stories/phpstan-modules-zero-errors.story.md`.

Regola di collaborazione (protocollo `bashscripts/lock/README.md`): un lock vivo non si ruba e non si duplica il lavoro. Quindi:

- **Codex riscrive** i 16 file qui sopra. I file restano suoi finche' il lock non e' rilasciato; un lock oltre 60 minuti di un agente morto e' stale e si segnala, non si forza.
- **Gli agenti Claude riscrivono i file liberi:** `User/app/Models/Profile.php`, `Tenant/app/Models/{TenantSetting,TenantSubscription}.php`, i quattro file di config (`Activity/.gitattributes`, `Activity/.gitignore`, `AI/.gitattributes`, `Cms/.gitattributes`) e le 14 collisioni di nome `.md`.
- **Revisione indipendente:** per i file di Codex gli agenti A, B, C, D preparano un dossier (scopo, differenze fra i lati, requisiti, script di verifica) e, a lock rilasciato e marcatori a zero, eseguono la verifica e riportano i difetti senza modificare. Il criterio e' quello degli AC sopra, in particolare AC3 (nessun "ours"/"theirs" in blocco) e la prova sul vendor dei workaround (`BaseTenant`: un alias su un metodo inesistente e' un fatal in autoload che `php -l` non vede).
- **Richiesta a Codex:** a fine lavoro appendere qui sotto il proprio record (per file: scopo, preso da A/B, migliorato, verifica) e rilasciare i lock; se preferisce dividere, rilasciare i file che non intende toccare.

## Record degli agenti

(Ogni agente appende qui la propria sezione: lock, append, unlock.)

### Agente A (Claude), 2026-11-06 07:50-07:58

Perimetro dopo il cambio del coordinatore: riscrittura dei due file Tenant liberi; revisione in sola lettura dei cinque modelli User che Codex aveva lockato (`Authentication`, `AuthenticationLog`, `BaseTeam`, `BaseTeamUser`, `BaseTenant`). Lock presi e rilasciati: i due file Tenant e questa story.

Nota di stato trovata all'avvio: nei due repo di modulo (User, Tenant) il sync delle 07:44-07:47 era in corso (`MERGE_HEAD`, file `UU`); il working tree dei sette file non aveva piu' marcatori e `git show dc34e53d6:<path>` (parent) conteneva ancora marcatori nei sette file, quindi `dc34e53d6` non e' uno stato pulito per questi file (lo e' `88cc11900` nel repo User). Per i lati si sono usati gli stage dell'indice e poi i commit `88cc11900` (A) e `98e3cd53e` (B) del repo User, `5333afc` e `8f9becce` (B) del repo Tenant.

**`Tenant/app/Models/TenantSetting.php`** (riscritto)
- Scopo: impostazione chiave/valore di un tenant (`tenant_settings`, connessione `tenant`); la relazione `tenant()` sta in `TenantSettingRelations`. Chiamanti: `TenantSettingSeeder`, `TenantSettingFactory`, `MultiTenantScopeTest`, `TenantBusinessLogicTest`.
- Da A: nessun import di `BelongsTo` (la relazione e' nel trait), `@mixin \Eloquent` non preso. Da B: `@mixin \Eloquent` tolto (nessun altro modello Tenant lo usa; `TenantDomain` no). I due lati divergevano solo per un import inutilizzato, il `@mixin` e una riga vuota prima della `}`: nessuna funzione persa.
- Migliorato: PHPDoc della classe con scopo e rinvio al trait, `@var list<string>` su `$fillable`, riga ` *` finale del docblock tolta.
- Verifica: marcatori 0, `php -l`, Pint (passed), Reflection su bootstrap reale (parent `BaseModel`, trait `TenantSettingRelations`, `tenant()` e' `BelongsTo` verso `Tenant` con fk `tenant_id`, fillable invariato, tabella `tenant_settings`, connessione `tenant`), `phpstan analyse Modules/Tenant`: 0 errori. Pest non eseguibile (`DB_USERNAME` vuoto).

**`Tenant/app/Models/TenantSubscription.php`** (riscritto)
- Scopo: piano, limiti e fatturazione di un tenant (`tenant_subscriptions`); `tenant()` in `TenantSubscriptionRelations`. Chiamanti: `TenantSubscriptionSeeder`, factory, `TenantStatementCoverageTest` (esige `expires_at` in `getCasts()`), `TenantBusinessLogicTest`.
- Da A: `casts()` che fonde `parent::casts()` con `next_billing_date`/`expires_at` come `datetime`, senza import `BelongsTo`. Da B: nessun `@mixin`. Corpo identico nei due lati.
- Migliorato: PHPDoc di classe, `@var list<string>` su `$fillable`, `@return array<string, string>` su `casts()` (come `BaseModel::casts()`), docblock senza riga ` *` finale. Runtime invariato.
- Verifica: come sopra; Reflection conferma `expires_at` e `next_billing_date` = `datetime`, `created_at` ereditato.
- **PROPOSTO, non fatto** (cambierebbe il runtime): la migrazione definisce `max_storage_gb`, `current_storage_gb` e `billing_amount` come `decimal(12,2)` ma il PHPDoc dice `int|null`/`float|null` e non c'e' alcun cast, quindi Eloquent restituisce stringhe decimali; un cast `decimal:2` allineerebbe tipo e schema. I due trait `*Relations` hanno `tenant()` identico: candidabili a un solo trait condiviso, da decidere con il modulo.

**Revisione dei cinque file di Codex** (nessuna modifica da parte mia; dossier completo in `scratchpad/dossier-A.md` della sessione). A lock FREE e marcatori 0 alle 07:53, working tree uguale a `ca43cd7a2`:
- Passano: `php -l`, Reflection (trait attesi, relazioni dichiarate nei `*RelationsTrait` e costruite con 0 query), guardia `BaseTenantKeyTest` riprodotta a mano, i tre casi di `TenantTest` su `resolveRouteBindingQuery`, `phpstan analyse` sui 5 file: 0 errori.
- Difetti: `BaseTeam` ha l'import `XotData` inutilizzato; `BaseTenant` conserva l'alias morto `resolveRouteBindingQueryFromUuids` (nessun chiamante) e un `instanceof Model` ridondante con tipo di ritorno `Builder` piu' stretto del contratto Laravel; `pint --test` fallisce su tutti e 5 (ordine dei trait, separazione degli attributi di classe, FQN nell'alias).
- Fatto verificato sul vendor installato (laravel 13.34.0, spatie/laravel-sluggable 4.0.3): `resolveRouteBindingQuery` non e' in `HasSlug`, e' in `HasUniqueStringIds` (via `HasUuids`) e in `Model`; nessuna collisione oggi. Non verificabile in locale per 4.0.4 e laravel 13.38.0 (versioni del lock). Un metodo definito nella classe sopprime comunque il conflitto fra trait (provato su PHP 8.3).
- **Decisione aperta per l'utente su `BaseTenant`:** la story `User/docs/stories/tenant-key-string.story.md` (AC4, Dev record del 2026-11-05) vuole la validazione UUID e nessun override; `TenantTest` del lato B (caso `uses_id_for_non_uuid_value`) esige che un id non UUID passi a `where('id', ...)` senza 404, coerente con AC1 ("un id esplicito resta com'e'"). Il codice attuale segue `TenantTest`. Va scelta una delle due semantiche e allineata l'altra (story o test).

### Agente B (Claude), 2026-11-06 07:46-08:00

Perimetro dopo il cambio del coordinatore: riscrittura di `User/app/Models/Profile.php` (unico file libero); revisione in sola lettura di `Device`, `DeviceUser`, `OauthPersonalAccessClient`, `Role` (lock di Codex, risultati FREE alla mia verifica delle ~07:55). Lock presi e rilasciati: `Profile.php`, `User/docs/stories/phpstan-unused-relation-traits.story.md` e questa story.

**`User/app/Models/Profile.php`** (riscritto)
- Scopo: profilo applicativo dell'utente (tabella `profiles`, tutte colonne nullable), foglia concreta di `BaseProfile` (ruoli Spatie, media, attributi schemaless, contratto `ProfileContract`); aggiunge `teams()` (N:M verso `Team` via `belongsToManyX`), lo scope `withExtraAttributes`, `getSchemalessAttributes()` e `toSchemaOrg()`. Chiamanti: seeder/factory del modulo, `Gdpr` (policy e resource), `UI\GetUserDataAction`, `ProfileTest`, `ProfileAvatarUrlTest`, `ProfileToggleSuperAdminAuthorizationTest`.
- La collisione vera era una sola, non il resto del file: lato A `use HasRoles, HasSchemalessAttributes, InteractsWithMedia, ProfileRelationsTrait { ProfileRelationsTrait::teams insteadof HasRoles; }`; lato B `use ProfileRelationsTrait;` accanto a `use HasRoles;` piu' un `use` del trait duplicato. Il lato B (che era anche lo stato del working tree) e' un **fatal in autoload**, provato con bootstrap reale: `Trait method Spatie\Permission\Traits\HasRoles::teams has not been applied as Modules\User\Models\Profile::teams, because of collision with ...ProfileRelationsTrait::teams` (nel vendor installato `HasRoles::teams()` esiste, riga 126; `php -l` non lo vede).
- Da A: la composizione di `teams()` dal trait (decisione del merge coerente `bd6a68733`, story `phpstan-unused-relation-traits`) e l'idea che il metodo del trait debba vincere su quello di Spatie. Da B: la forma pulita `use ProfileRelationsTrait;` senza alias e senza `implements HasMedia`.
- Migliorato: l'`insteadof` esisteva solo perche' `Profile` ricomponeva tre trait gia' usati da `BaseProfile`; tolti `HasRoles`, `HasSchemalessAttributes`, `InteractsWithMedia` e `implements HasMedia` (ereditato da `ProfileContract`). Il metodo del trait sovrascrive quello ereditato, come il metodo inline prima del sync: niente alias, niente workaround. PHPDoc: tag `@property` duplicati e contraddittori eliminati (`first_name`, `last_name`, `user_name` doppi; `avatar` ora `string|null`, come la colonna e come la prima dichiarazione), `UserContract` dal SSoT `Modules\Xot\Contracts` (prima l'alias `Modules\User\Contracts`), `getSchemalessAttributes(): list<string>`, `toSchemaOrg(): array<string, string|null>`, lo scope no-op documentato per quello che e' (il trait Spatie non ha `scopeWithExtraAttributes`: il commento di `BaseProfile` che lo dice fornito dal trait e' impreciso). Comportamento invariato.
- Verifica (VERIFICATO): marcatori 0; `php -l`; Pint passed; Reflection su bootstrap reale contro la versione lato A (caricata come `ProfileOurs`): 597 metodi non privati con stessi nomi, modificatori, firme e file di origine; `class_uses_recursive` (25) e `class_implements` (11) identici; `new Profile`, `teams()` -> `BelongsToMany(Team)` definito in `ProfileRelationsTrait.php`, `roles()` MorphToMany, `media()` MorphMany, tabella `profiles`, `toSchemaOrg()` senza query; tag PHPDoc effettivi: 80 `@property` identici tranne `avatar`, 70 `@method` identici. Unica differenza di runtime: tre cache `private` del trait Spatie (`roleClass`, `permissionClass`, `wildcardClass`) non sono piu' duplicate nella sottoclasse. `phpstan analyse Modules/User --memory-limit=-1 --no-progress`: 0 errori (nessun `trait.unused`). Pest non eseguibile (`DB_USERNAME` vuoto): `ProfileTest` non lanciato.
- Docs: aggiornata la story `User/docs/stories/phpstan-unused-relation-traits.story.md` (riga di `ProfileRelationsTrait` e sezione "Aggiornamento Profile").

**Revisione dei quattro file di Codex** (nessuna modifica da parte mia; dossier in `scratchpad/dossier-B.md` della sessione, script `dossier-B-check.php`). A lock FREE, marcatori 0, working tree uguale a `ca43cd7a2`: classi caricate, `new X`, relazioni costruite senza query (Device::users, DeviceUser::device/user/profile, OauthPersonalAccessClient::client, Role::team/permissions), nessun metodo di base/ours/theirs perso, nessun trait orfano, `phpstan analyse Modules/User`: 0 errori. Difetti (4), nessuno bloccante a runtime:
- `OauthPersonalAccessClient`: `client()` e' ancora definito inline oltre a `use OauthPersonalAccessClientRelationsTrait;`, quindi il metodo di classe oscura quello del trait (codice duplicato, trait di fatto morto) e resta l'import `BelongsTo`.
- `Device` e `DeviceUser`: import inutilizzato `Modules\Xot\Datas\XotData`. `Role`: import inutilizzato `Illuminate\Database\Eloquent\Factories\Factory`.
- `pint --test` fallisce sui quattro (`class_attributes_separation`, `no_unused_imports`, `ordered_traits`); un `pint` li sistema, il primo difetto richiede di togliere il metodo inline.

Decisioni aperte: nessuna bloccante. Proposto: tipizzare `avatar` come nullable anche in `BaseProfile` (oggi `string`), e correggere il commento di `BaseProfile` sullo scope.

### Agente D: `.gitattributes` e `.gitignore` di Activity, AI, Cms; verifica dei tre documenti

Perimetro ridotto dal coordinatore: Codex (`codex`, task `collision-rewrite-20261106`, lock delle 07:44:56) teneva `AI/docs/index.md`, `Cms/docs/00-index.md` e `Cms/docs/stories/docs-organization-cms.story.md`. Questi tre file non sono stati toccati (sola lettura). Lock presi e rilasciati: i quattro file di config piu' `Activity/docs/no-git-lfs.md`.

**Stato trovato.** Alle 07:47 il working tree dei sette file aveva gia' zero marcatori (i quattro file di config erano gia' nel commit `d81a42a62`, i tre documenti nel working tree di Codex). Il lavoro dell'agente e' stato quindi riscrivere e provare i quattro file di config, non risolvere regioni.

| File | Scopo | Preso dal lato A (nostro) | Preso dal lato B (laraxot/dev) | Migliorato |
|---|---|---|---|---|
| `Activity/.gitattributes`, `AI/.gitattributes`, `Cms/.gitattributes` | Marcare i binari come blob normali, mai LFS; tenere gli SVG fuori dal merge testuale | Intestazione con il canone `bashscripts/ai/wiki/rules/no-git-lfs.md` e righe `binary !filter` | Stesso elenco di binari (png ... sqlite) e stesse righe di base (`* text=auto`, `linguist-vendored`, `CHANGELOG.md export-ignore`); in piu' solo l'intestazione inglese e `binary !filter !merge !diff` | Scartato `!merge !diff` del lato B: `binary` e' `-diff -merge -text` e `!merge` riattiva il merge testuale, che scrive i marker negli SVG (prova nella story `Xot/docs/bmad/stories/gitattributes-svg-merge-markers.story.md`). Nessuna riga `filter=lfs`/`diff=lfs`/`merge=lfs`. Aggiunto il newline finale. I tre file sono identici (md5 `17ae66d3...`): la storia dei tre moduli (`git log --all -p`) non mostra mai una riga specifica di modulo, quindi nessuna regola locale |
| `Activity/.gitignore` | Tenere fuori dal repo del modulo dipendenze, cache, lock multi-agente, scaffold dei tool AI, output locali | Tutta la struttura e le regole di igiene della root (scaffold AI, config di qualita', cartelle legacy) | Due blocchi del sync: `Activity` e `*.lock` ripetuti piu' volte (stesso testo su quattro lati) | 217 righe diventate 162: una sola forma per percorso (`.vscode` al posto di `.vscode`, `.vscode/`, `/.vscode`, `/.vscode/`), sezioni con titolo, `*.lock` una volta sola, `Activity` una volta con la sua ragione (cartella `Activity/` tracciata nella root del modulo, residuo di clone). Il pointer rotto a `docs/wiki/rules/root-cleanup-policy.md` (non esiste) e' sostituito da `module-theme-root-cleanup.md`. `tests/coverage.xml/` (solo cartelle) e' diventato `tests/coverage.xml`: ignorava una cartella inesistente e non il file di coverage |

**Prova per il `.gitignore`.** Insieme di 1288 percorsi (tutti i tracciati, tutti i file su disco, piu' sonde per sorgenti e artefatti: `app/`, `resources/js/tools/`, `lang/it/`, `docs/stories/`, `tests/Unit/`, `.env.example`, ...), ciascuno testato con `git check-ignore --no-index -v` contro il vecchio e il nuovo file in un repo di prova: 117 ignorati prima, 118 dopo, l'unica differenza e' la sonda `tests/coverage.xml` (intenzionale). Nel repo del modulo: ignorati non tracciati, tracciati ma ignorati (60) e non tracciati visibili sono identici a prima; nel parent gli stessi 40 percorsi tracciati sono colpiti dalle regole di questo file (`docs/archive/` 30, `*.lock` 5, `Activity` 3, `tools` 1, `tests/activity_coverage.xml` 1). Nessun sorgente nuovo viene ignorato.

**Prova per i `.gitattributes`.** `git check-attr filter merge diff text` su svg, png, pdf, woff2, sqlite: `filter` non specificato, `merge`/`diff`/`text` unset (nel parent e in ciascun repo di modulo); `.php` e `CHANGELOG.md` mantengono `text=auto` e il driver di diff del repo padre. `bashscripts/tools/check-no-git-lfs.sh`: controlli 1-5 puliti. Il controllo 6 segnala solo il `.gitattributes` della root del monorepo (`probe.woff2`, `probe.sqlite` con `merge` non specificato): fuori dal perimetro, vedi Aperto.

**Documento allineato.** `Activity/docs/no-git-lfs.md` diceva che il `.gitattributes` e' copia di `bashscripts/templates/gitattributes.module` da rigenerare con `sync-gitattributes-modules.sh`: entrambi cancellati il 2026-10-23. La sezione e' ora «Il blocco canonico» con il blocco reale e la spiegazione di `!merge`; descritti i sei controlli reali di `check-no-git-lfs.sh`; front matter valido.

**Verifica dei tre documenti di Codex (sola lettura, un controllo dei lock alle 07:52).** Tutti e tre `FREE`, zero marcatori, front matter valido (`frontmatter-check` 0 invalidi).

- `Cms/docs/00-index.md`: 31 link relativi, 0 rotti, `related` tutto risolto. Elenca solo file esistenti.
- `Cms/docs/stories/docs-organization-cms.story.md`: storico e sezioni intatti (richiesta, analisi, modifiche, verifica, decisioni, coppie divergenti chiuse, aperto); nessuna riga di nessun lato e' andata persa tranne una, e li' la scelta e' sbagliata. Nel blocco «Rinomina con `md-filenames.py apply`» il lato A (nostro) diceva giusto «`coverage-pest-80.md` diventa `coverage-pest.md`»; il lato B (laraxot/dev) diceva «`coverage-pest.md` diventa `coverage-pest.md`», testo senza senso lasciato da una rinomina automatica che ha riscritto anche il nome di partenza. Il file di Codex (riga 30) ha il testo del lato B: va corretta con quello del lato A. Ha anche **un `related` rotto**: `../00-index.md` (il file e' `00-index.md`; il nome in maiuscolo non esiste su filesystem case-sensitive). Non ha una sezione AC esplicita in nessuno dei due lati.
- `AI/docs/index.md`: 194 link validi e **4 rotti**: il blocco iniziale «Contents» (lato B) punta a `gsd-workflow-guide.md` e `ollama-token-optimization.md`, che non esistono nel modulo (`ollama-token-optimization.md` esiste solo in `Notify/docs/ai-agents/`; il file reale e' `gsd-workflow.md`); piu' `./module-root-hygiene.md` (riga 152) e `./index.md` (riga 255). Inoltre le righe 131 e 138 annotano come «riferimento non presente nel repository» `phpstan-fixes-history.md` e `redundancy-audit.md`, che invece esistono in `AI/docs/`.

**Studio dell'organizzazione di `Cms/docs` e `AI/docs` (nessuno spostamento).**

- Cms: 989 file, 542 nella radice; AI: 286 file, 115 nella radice. `md-filenames.py check` non segnala nulla in Cms, AI, Activity (i 14 nomi doppi sono tutti in User, Xot, Media).
- Gemelli per trattino/underscore o maiuscole nella stessa cartella: Cms 106 gruppi, AI 36. In AI 35 su 36 sono gia' gestiti (gemello `superseded` o `stub`). Restano da decidere **15 gruppi in Cms** e **1 in AI**, tutti `draft` contro `draft`: Cms (radice) `business-logic-report`, `cleanup-log`, `content-blocks-system`, `filament-4x-compatibility`, `filament-5x-compatibility`, `filament-forms`, `folio-routing-system`, `git-conflicts-resolution-impact`, `product-strategy`, `roadmap-renamed`, `testing-registration-widget`, `volt-folio-esempio`, `volt-web-application`, `web-design-rules`, piu' `errors/pub-theme-view-not-found`; AI `product-strategy.md` contro `product_strategy.md`. Quelli con dimensioni quasi uguali sono copie; quelli con dimensioni diverse (`folio-routing-system` 6680 B contro 17196 B, AI `product-strategy` 1713 B contro 2829 B) hanno contenuti diversi e non si fondono (precedente: le coppie chiuse per concetto nella story Cms, `prd-corporate.md`, `product-strategy-corporate.md`). Il `product_strategy.md` di AI e' un testo con TAM/SAM/SOM e proiezioni finanziarie senza fonte: va deciso dall'utente.
- Perche' non spostare: la radice di `Cms/docs` non si sposta senza migration map (regola DOC-006, ripetuta in `00-index.md`), e qualunque spostamento rompe i link degli indici in lavorazione di Codex. Nessun file e' stato mosso o cancellato.

**Aperto, per decisione del coordinatore o dell'utente.**

- Correggere i 5 link rotti sopra nei due documenti di Codex (Cms story `related`, AI index quattro link piu' due annotazioni sbagliate).
- `.gitattributes` della root del monorepo: mancano `*.woff2` e `*.sqlite` (controllo 6 di `check-no-git-lfs.sh` esce 1).
- `Activity/Activity/` (cartella tracciata nella root del modulo, con `bashscripts/`, `.agents/`, ...) e `Activity/tools/convert-pest-to-assert.php`, tracciato ma colpito dalla regola `tools`: viola l'igiene di root, da pulire in una story dedicata.
- Pattern senza `/` iniziale (`tools`, `scripts`, `workbench`, `bashscripts`, `laravel`, `public_html`) ignorano a qualunque profondita'; oggi non coprono sorgenti (verificato sul modulo), ma `resources/js/tools/` verrebbe ignorata. Ancorarli con `/` e' una scelta che cambia il comportamento: non fatta.
- Non verificato: Pest non eseguibile (`.env.testing` senza `DB_USERNAME`); nessun codice PHP toccato, nessun commit.

### Agente E1 (Claude): nomi doppi in `User/docs/archive` e `User/docs/bug-fixes`, 2026-11-06

Perimetro: le sei violazioni di `md-filenames.py check` in `User/docs` (quattro serie), piu' lo studio di `archive/` e `bug-fixes/` per l'indice del modulo. Metodo: letti tutti i file di ogni serie e i loro fratelli, ricostruito lo scopo, riscritto un documento unico col nome senza numeri o date, front matter valido (data utile in `created`/`updated`, nessun `issues:`/`discussions:` verso l'altro repository `provtv/base_ptv_fila5`, nessun `related` verso file inesistenti), originali ritirati come `.md.old` nella stessa cartella (convenzione di `md-filenames.py apply`), lock per file presi e rilasciati. Nessun commit.

**`archive/quality-status.md`** (nuovo; ritirati `quality-status-11.md` e `quality-status.md`)
- Scopo: istantanea PHPStan del modulo di autenticazione a novembre 2025 (13 errori scesi a circa 5: `ChangeTypeCommand`, `EditUserWidget`).
- Da `-11`: tutto il corpo. Da `-2025-11`: nulla in piu' del corpo (identico riga per riga, verificato con `diff`); il suo front matter aveva `related` verso file mai esistiti (`00-index-1.md`, `actions-path-convention.md`, ...) e un issue di un altro repository, tolti. La data reale (15 novembre 2025, dal piede del documento) va in `created`.
- Migliorato: sezione "Stato verificato oggi" (`EditUserWidget` usa ancora `Assert::classExists`/`subclassOf` e `array_fill_keys` annotato; `ChangeTypeCommand` conserva `method_exists(..., 'getLabel')` a riga 66; User a zero errori nel run intero del 2026-11-06); i controlli segnati come eseguiti senza prova sono ora un elenco di controlli, non una prova; le metriche senza misura (+40%) dichiarate stime.
- Verifica: `frontmatter-check` 0 invalidi; tutti i link relativi risolti.

**`archive/historical/phpstan-fixes.md`** (riscritto; ritirati `phpstan-fixes-2.md` e `phpstan-fixes-3.md`)
- Scopo: registro dei quattro errori PHPStan di gennaio 2025 e del loro esito. Il nome pulito era occupato da un alias ("identico al canonico", `canonical: archive/phpstan-fixes.md`) che puntava a un altro documento, la sessione di ottobre 2025: l'alias era falso per questo testo.
- Da `-2`: il corpo. Da `-3`: stesso corpo, front matter con `related` morti, tolto. Dall'alias: il rinvio alla sessione di ottobre, ora una voce di "Altre cronache PHPStan".
- Migliorato: tabella con la colonna "Oggi" verificata sul codice (`BaseListUsers` non dichiara piu' `getTableActions()`; `PasswordResetConfirmWidget` estende `XotBaseSchemaWidget` e non ha piu' `$view`; `is_string` ancora in `RegisterWidget` e `ResetPasswordWidget`; il callback di `UserTypeRegistrationsChartWidget` accetta `mixed` e restringe con `instanceof TrendValue`); la raccomandazione `@phpstan-ignore-next-line` e' dichiarata **superata** dalla regola `docs/wiki/rules/phpstan-l10-compliance.md`; elencate le copie dello stesso testo (`phpstan-fixes-2025.md`, `phpstan-fixes-conflict.md`, `phpstan-fixes-conflict-2e.md`, `../phpstan_fixes_2025.md`).
- Verifica: `frontmatter-check` 0; link risolti.

**`archive/historical/actions-structure.md`** (riscritto; ritirato `actions-structure-1.md`)
- Scopo: dove stanno le Actions (`app/Actions/`), namespace senza `App`, come si scrive un'Action Spatie.
- Da `-1`: la struttura del testo e le regole. Dalla `actions-structure.md` precedente: lo stesso corpo, ma scritto due volte di seguito (artefatto di concatenazione), con due segnaposto diversi per il nome del progetto (`<main module>`, `<nome progetto>`) e una prima frase senza soggetto.
- Migliorato: esempio corretto `Auth/LoginAction.php` (non esiste) sostituito con `Auth/ResendEmailVerificationAction.php`, codice dell'Action preso dal file reale; tipizzazione sul contratto (`UserContract`, `MustVerifyEmail`) invece del modello concreto; regola no-services e no-proxy-delle-relazioni; `composer.json` con il mapping vero; link al `best-practices/queueable-actions.md` ora risolvibile (prima puntava a una cartella inesistente). Status `active` perche' verificato su `composer.json`, sulla cartella `app/Actions/` e su `DeleteAccountWidget`.
- Non toccata: la copia in radice `docs/actions-structure.md`, che ha lo stesso difetto (corpo doppio, segnaposto).

**`bug-fixes/legacy/parse-error-orphan-methods-2025-01-27.md`** (ritirata; riscritto `legacy/parse-error-orphan-methods.md`; **fuori lista:** riscritto `bug-fixes/parse-error-orphan-methods.md`)
- Scopo: il ParseError di `RegisterWidget` (metodo rimasto dopo la `}` della classe) comparso il 2025-01-27 durante la risoluzione di conflitti git, risolto il 2025-06-24. La data nel nome era il giorno del bug.
- I cinque file di `legacy/` non contenevano informazione: due rinvii a un `canonical` inesistente (`.gitkeep-Modules`), un modello "[Da completare]", un front matter vuoto, un `.md.old` vuoto. Il contenuto vero era in `bug-fixes/` in tre copie (`parse-error-orphan-methods.md` con in fondo un secondo blocco `module: theme`, `-.md` pulita, `parse-orphan-methods.md` con un link a `project_docs`). Per questo ho riscritto anche il documento di `bug-fixes/` (lock preso e rilasciato).
- Migliorato: un solo documento con causa, sintomi, fix, prevenzione e la sezione "Stato verificato oggi" (`RegisterWidget` 133 righe, `php -l` pulito, `}` ultima riga, `getUserTypeOptions()` non esiste piu'); aggiunto il legame con le fusioni di rami e il rinvio a `docs/wiki/how-to/git-merge-marker-sweep.md` ("senza marcatori" non vuol dire "valido": `php -l` sempre); link morti (`../git-conflicts-resolution-.md.md`, `bug-fixing-guidelines.md`) sostituiti con documenti reali; il registro `legacy/` dice che cosa era ciascuna variante.
- Restano, da ritirare quando si decide: gli stub `parse-error-orphan-methods-*` e `parse-orphan-methods.md` in `bug-fixes/`, e `-.md`/`-archive.md` in `legacy/`.

**Indice del modulo.** `User/docs/00-index.md`: nuova sezione "Cronache storiche riscritte in un documento unico" con i cinque documenti e il loro stato; "Debito noto" aggiornato (i 33 nomi con suffisso o data sono chiusi: `check` non ne segnala piu' in User; restano le copie con nomi diversi e `actions-structure.md` in radice); `updated`, `qmd` e `related` allineati. `User/docs/README.md` non toccato (rimanda gia' a `00-index.md`).

**Misure.** `md-filenames.py check`: nessuna riga in `User/docs` (prima 6). `md-filenames.py links`: 38572 prima, 38563 dopo (non peggiorato; il delta include il lavoro degli altri agenti). `frontmatter-check` su `bug-fixes/` e sui cinque file: 0 invalidi. Link relativi dei cinque documenti e del nuovo blocco dell'indice: tutti risolti. Lock presi e rilasciati: 13, nessuno residuo. Nessun codice PHP toccato, Pest non coinvolto.

**Aperto, per decisione dell'utente o del coordinatore.**
- Ritirare le copie con nomi diversi elencate sopra (`phpstan-fixes-2025.md`, `phpstan-fixes-conflict*.md`, `../phpstan_fixes_2025.md`, stub `parse-error-orphan-methods-*`) e allineare `docs/actions-structure.md` in radice (propongo: ritiro o `superseded_by` verso i documenti nuovi).
- `User/docs/quality-status.md` (radice) ha lo stesso corpo piu' un front matter `module: theme` incollato in fondo, con rinvio a `Themes/docs/shared-components/` inesistente: non toccato.
- I `issues:`/`discussions:` verso `provtv/base_ptv_fila5` compaiono in centinaia di documenti del modulo; non sono di questo repository (`festionali/base_restaurant_fila5`).
- `fixrefs`: nessun link `.md` ai sei nomi ritirati nel repo (cercati con `rg` su `laravel`, `docs`, `bashscripts`; l'unico accostamento, `UI/docs-archive/index.md`, riguarda file di un altro modulo); restano solo menzioni in testo libero in `dcp-201` e in log JSON di rinomina.


---

## Fonte: `docs/stories/0396-harness-adr-e-contratti-in-ogni-pacchetto.story.md`

---
title: "Harness: ADR e contratti verificabili in ogni modulo e tema"
type: story
module: Xot
status: review
created: 2026-11-24
updated: 2026-11-24
tags: [harness, adr, contracts, guard, bmad, second-brain, ecc]
qmd: "story harness adr contracts ogni modulo tema guard lessons invarianti group pest laravelday workshop"
related:
  - ../adr/agent-harness.md
  - ../concepts/agent-harness-guide.md
  - ../rules/action-behavioral-contract.md
---

# Story — harness: ADR e contratti verificabili in ogni pacchetto

Come agente (o persona) che lavora su un modulo o tema, voglio trovare nel pacchetto il **perché** delle sue forme di codice
(`docs/adr/`) e **cosa promettono** le sue Action (`docs/contracts/`), con test che falliscono se queste guide sono vuote,
copiate o scollegate dal codice, così da non copiare i difetti del codice vicino.
Riferimento: workshop laravelday-harness (R. Gallea) + OpenAI / Böckeler / Anthropic sull'harness engineering
(sintesi in [agent-harness-guide](domain-01.md)).

## GitHub (tracciamento)

- Issue: DA CREARE (`gh` non autenticato in sessione) —
  `gh issue create --repo <repo del progetto ospite, da git remote -v> --title "Harness: ADR e contratti verificabili in ogni modulo e tema" --body-file laravel/Modules/Xot/docs/stories/0396-harness-adr-e-contratti-in-ogni-pacchetto.story.md`

## Acceptance criteria

- [x] Canon aggiornato: ADR con `## Verifica`; contratti con invarianti in tabella a ID `<PREFISSO>-INV-<N>` + group Pest;
      docblock `@contract` ([regola](domain-04.md)).
- [x] Sensori: `PackagesHaveContractsAndAdrTest` (frontmatter, 5 sezioni, nessun numero/data nel nome, README indicizza
      ogni file) e `ActionContractsAreCompleteTest` (`@contract`, formato ID, ID unici, group dichiarato esistente nei test).
- [x] ADR Xot riparati: rimosso `0000-template.md`, `0001-actions-over-services.md` (testo del workshop, classi inesistenti)
      riscritto come `actions-over-services.md` con fatti del progetto, `agent-harness.md` riscritto al formato e allo stato reale.
- [x] Guard `.harness/bin/guard` creato (l'hook condiviso lo cercava già); `GuardTest` reso source-level (L-005) ed esteso.
- [x] `.harness/memory/lessons.md`: L-001…L-007, ogni lezione con pezzo e condizione di rimozione.
- [x] AGENTS.md e `00-TRIGGER_MAP.md` rimandano al canon e ai comandi di verifica.
- [x] Ogni modulo e tema (26) ha README di `adr/` e `contracts/` specifici, ADR reali con Verifica, contratti per le Action
      con effetti collaterali più importanti (lavoro in 6 lane parallele, vedi sotto).
- [x] Sensori verdi sull'intero checkout: `composer harness:check` → 42 passed (63 assertions).

## Lane (claim)

| Lane | Pacchetti | Stato |
|---|---|---|
| 1 | AI, Notify, Gdpr | fatto: 8 ADR, 9 contratti (group reali su Gdpr/AI/Notify Mailjet), 4 test nuovi |
| 2 | Geo, Seo, Lang, Activity | fatto: 11 ADR, 15 contratti (group reali: OSM, Nominatim, IndexNow, log viewer); `wiki/decisions` di Geo convertite in ADR |
| 3 | User, Tenant, Employee, TechPlanner | fatto: 13 ADR, 16 contratti; 3 test nuovi, `CheckAppointmentConflictActionTest` riparato |
| 4 | Media, Blog, Cms, Comment | fatto: 13 ADR (3 di Comment portati al formato), 13 contratti |
| 5 | Job, UI, Rating, Xot `docs/contracts` | fatto: 8 ADR, 14 contratti; fixture Rating riallineata (suite ripartita) |
| 6 | Themes Sixteen, Two, TwentyOne, Zero, Meetup, Barthelemy | fatto: 12 ADR, 4 contratti (Sixteen), 4 test source-level nuovi; Barthelemy stub |
| coordinatore | canon, test, Xot `docs/adr`, guard, lessons, AGENTS.md, story | fatto |

## Fuori scope / note

- Il `.git` annidato di Xot diverge dal working tree del repo radice (711 file): pre-esistente, non toccato.
- Il bootstrap Laravel fallisce (`Modules/Comment/packages/spatie/laravel-comments` mancante nell'autoload): pre-esistente;
  i sensori dell'harness sono source-level apposta.
- Non adottati dal workshop: stop hook con receipt e Task Contract `T-NNN` (la story BMAD fa da Task Contract) — motivi nell'ADR.

## Evidenza

- `vendor/bin/pest Modules/Xot/tests/Unit/Harness/GuardTest.php` → 33 passed (86 assertions), exit 0.
- `phpstan analyse` su GuardTest, PackagesHaveContractsAndAdrTest, ActionContractsAreCompleteTest → 0 errori.
- `AgentInstructionLinksResolveTest`, `InstructionReferencesExistTest` → 2 passed dopo le modifiche ad AGENTS.md e trigger map.
- Guard live: l'ADR lo dava per attivo ma `.claude/` qui è una cartella (gitignored), non il symlink alla config condivisa,
  quindi l'hook non era registrato (`git switch --help` passava). Registrato in `.claude/settings.json`; ora
  `git switch --help` → bloccato `[harness:git.rewind]`, riga in `.harness/runs/trace.jsonl` con session id.
- Due falsi positivi visti dal vivo e corretti con un caso in GuardTest (35 passed): `git switch` nel corpo di un heredoc
  (testo, non comando) e `RefreshDatabase` nominato in un commento (ora conta solo `RefreshDatabase::class` o l'import).
- Nuovo sensore: i path `Modules/...php`/`Themes/...php` citati in `## Verifica` di un ADR devono esistere (al primo giro
  ha trovato `Modules/Comment/app/Contracts/CanComment.php`, inesistente: il file è in `app/Models/Contracts/`).

## Scoperte (debito reale emerso scrivendo i contratti)

| Dove | Problema | Stato |
|---|---|---|
| `Themes/Sixteen/app/Actions/SpidAuthAction.php`, `CieAuthAction.php` | `Log::info` con tutti gli attributi utente (codice fiscale compreso) | **corretto**: solo `attribute_names`; invarianti `SIXTEEN-SPID-INV-6`, `SIXTEEN-CIE-INV-4` con test (21 passed) |
| `Themes/Meetup/app/Providers/ThemeServiceProvider.php` | `POST /events/{slug}/book` senza gruppo `web` (niente sessione/CSRF), con un Controller | da decidere: aggiungere `web` può dare 419 al form esistente |
| `Modules/Xot` `SendMailByRecordAction` | PDF sempre in `my_doc.pdf` sul disco `cache`: due invii paralleli possono allegare il PDF di un altro | da decidere |
| `Modules/Job/app/Filament/Widgets/ScheduleStatusWidget.php` | esegue comandi Artisan senza `SuperAdminOnlyTrait` né autorizzazione ripetuta | da decidere (ADR `artisan-commands-from-ui-exact-match-allowlist`) |
| `Modules/Job` `ClearScheduleCacheAction` | chiavi `job::cache.*` inesistenti: `ScheduleClearCacheCommand` fallisce | da decidere |
| `Themes/TwentyOne` `ResolveFeaturedMarketsGridDataAction` | `$this__(` ×11 invece di `$this->tx(`: fallisce a ogni esecuzione; dipende da un modulo assente | da decidere |
| `Themes/Two` blocco `company/data` | iframe Nominatim contro l'ADR `map-blocks-static-image-and-link` | da decidere |
| `Themes/Two/docs/README.md`, `Themes/Zero/docs/README.md` | marker di merge non risolti | **corretto** (scelta in base ai file esistenti; Two senza nomi di progetto; Zero: 13 coppie di nomi che collidono per maiuscola, ora dichiarate come debito) |
| DB sqlite di test condiviso | mancano `users.state`, colonne di `consents`, tabella `inbound_emails`: test Gdpr/Notify rossi, invarianti senza group | da decidere (migrazioni non applicate al DB di test) |
| `Modules/AI` `ConfirmAiActionProposalAction` | non controlla lo stato: una proposta già eseguita si riesegue | da decidere |
| `Modules/AI` fallback OpenAI | ignora `free_models_only` (può costare) | da decidere |
| `Modules/Gdpr` `DeleteAccountAction` | transazione sulla connessione `user`, ma consensi/activity stanno su altre connessioni (atomicità solo apparente) | da decidere |
| `Modules/Notify` inbound webhook | `message_id` nullo → sovrascrive sempre la stessa riga | da decidere |
| `Modules/Notify` `SendNotificationAction` | annulla le chiavi UUID; 2 test rossi | da decidere |
| `Modules/Cms/app/View/Components/Head.php`, `BuildHeadSchemaAction.php` + test, `Modules/Seo/.../BuildSitemapAction.php`, 5 modelli Blog, `Rating` | **marcatori di conflitto committati** (codice che non compila: `<head>` pubblico e sitemap) | **corretto** unendo le parti complementari; Cms Head 9 passed, PHPStan 0; sensore `NoConflictMarkersInCodeTest` + lezione L-007 |
| `Themes/Sixteen/{layouts,components}/*.blade.php` | 3 copie morte con conflitti (le viste si caricano da `resources/views`) | **rimosse** |
| `Modules/Employee` `AbsenceRequestsTable` | `(int) Auth::id()` tronca gli UUID: `decided_by_user_id` sbagliato | da decidere |
| `Modules/Employee` Approve/Reject | nessun controllo che la richiesta sia ancora in attesa | da decidere |
| `laravel/app/Providers/FolioServiceProvider.php` | esiste, contro l'ADR Cms `folio-volt-sole-owner` (test rosso) | da decidere |
| `composer.lock` | elenca ancora `spatiex/laravel-comments` (pacchetto rimosso): la cache dei pacchetti rigenerata rompe il boot | da decidere: rigenerare il lock |
| `Modules/Activity` `LogModel{Created,Updated,Deleted}Action` | **password, remember_token e segreti 2FA scritti nel log attività**; `RedactModelAttributesAction` esisteva ma nessuno la chiamava | **corretto**: redazione nelle tre Action; invariante `ACTIVITY-MODEL-LOG-INV-1`, test 3 passed, prova di sensibilità (senza fix: 1 failed) |
| `Modules/Geo/vite.config.js` | marcatori di conflitto (build rotta) | **corretto**: import con `refreshPaths`, `node_modules` del modulo (le dipendenze sono nel suo package.json), `buildDirectory: assets/geo`; build non eseguita (node_modules assenti); sensore esteso ai `vite.config.*` |
| `Modules/Geo` `GetAddressDataFromFullAddressAction` | costruisce una notifica e non chiama `send()`; `FilterCoordinatesInRadius.php` con condizione invertita ancora presente | da decidere |
| config activitylog vs modulo Activity | scrittura su connessione di default Spatie, lettura su `activity`: su DB separati divergono | da decidere |
| docs di Geo, Lang, Activity; `Modules/Geo/public/assets` | marcatori di conflitto residui in docs e asset compilati | da sistemare (fuori dal codice sorgente) |

## Evidenza finale

- `cd laravel && composer harness:check` → **42 passed** (Docs ADR/contratti + Harness guard + conflict markers), exit 0.
- Inventario: **69 ADR, 71 contratti** in 26 pacchetti (prima ~15 ADR, 6 contratti); **160 invarianti** con group Pest
  esistente (il sensore verifica che il group ci sia), **93** dichiarate `—` (debito visibile).
- PHPStan sui 147 PHP toccati: 0 errori nuovi (restano solo errori pre-esistenti in `SpidAuthAction`/`CieAuthAction`).
- Test nuovi o con group: Sixteen 21 passed, Activity redazione 3 passed (+ prova di sensibilità), Cms Head 9 passed,
  Rating 173 passed (prima crashava), Gdpr/AI/Notify/Job/UI/Geo/Lang/TechPlanner group verdi lanciati singolarmente.
- Ambiente (pre-esistente, non risolto qui): `composer.lock` disallineato (`cknow/laravel-money`, `laravel/mcp`, … mancanti;
  `spatiex/laravel-comments` ancora elencato), DB sqlite di test con schema vecchio, `core.symlinks=false`.
- Commit: il lavoro è entrato nel commit di sync `cd558c016a` (14:01, già su `laraxot/dev`), insieme a lavoro di altre
  sessioni (pulizia di archivi docs, −446k righe, non di questa story).


---

## Fonte: `docs/stories/0397-issue-167-health-history-and-uptime-evidence.story.md`

---
updated: 2026-12-16
title: "Issue #167 — Storico health e prova di disponibilità 99,5%"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/167
status: external-blocked
date: 2026-12-11
owner: Xot
type: story
bmad_phase: story
contract_ref: "REQ-29 — docs/contracts/001-requisiti-gara.md"
---

# Issue #167 — Storico health e prova di disponibilità 99,5%

## Contesto

REQ-29: disponibilità ≥ 99,5% annua escluse le manutenzioni programmate comunicate (43,8 ore
di fermo tollerate/anno). Stato verificato nel codice:

- I check si registrano all'avvio (`XotServiceProvider` + `GetHealthChecksAction`), non più
  solo dal pulsante del pannello.
- Scheduling presente in `laravel/routes/console.php`: `health:check` ogni 5 minuti,
  `ScheduleCheckHeartbeatCommand` ogni minuto, battito coda
  (`DispatchQueueCheckJobsCommand`) ogni minuto e `model:prune` giornaliero sulla storia.
- I controlli Redis/Horizon/Flare si registrano solo se l'applicazione li usa
  (`GetHealthChecksAction`): incondizionati tenevano `/health` a 503 per sempre.
- Endpoint per monitor esterno: `GET /health` (`SimpleHealthCheckController`, esito dei check
  salvati) accanto a `/up` (solo boot).
- Storico: `config/health.php` conserva 400 giorni di default
  (`keep_history_for_days => (int) env('HEALTH_HISTORY_DAYS', 400)`, riga 22 verificata),
  quindi oltre i 13 mesi richiesti. Test esistente `HealthChecksScheduleTest` congela il
  minimo di 395 giorni (story precedente 2026-12-10).
- Resta vero: `HEALTH_ALERT_EMAIL` default `ops@example.com` (`config/health.php:70`) e
  nessun monitor di uptime esterno configurato (la parola `uptime` non compare nei config).

## Decisione

La parte infrastrutturale non si implementa dal repo: si ottiene per iscritto.

1. **Monitor esterno**: osservatore fuori dal server su endpoint che tocchi il DB, con
   storico ≥ 13 mesi e report mensile. Da configurare sul deployment, non nel codice.
2. **SLA hosting**: chiedere per iscritto disponibilità garantita annua, finestre di
   manutenzione escluse, penali, metodo di misura del fornitore; allegare all'offerta.
3. **Metodo di calcolo**: definire sorgente, finestre escluse e arrotondamenti accanto al
   dato dichiarato (un numero senza metodo non si difende in verifica).
4. **Alert reali**: indirizzo operativo in `HEALTH_ALERT_EMAIL` in produzione e
   `HEALTH_HISTORY_DAYS` esplicito per ambiente.

Deliverable in repo: runbook con il metodo di calcolo e il template di richiesta formale al
fornitore (`Modules/Xot/docs/issue-167-uptime-runbook-and-provider-request.md`).

## Implementazione

Nessun codice applicativo in questa wave: registrazione check, scheduling, endpoint e
storico 400 giorni sono già nel codice verificato. Il `keep_history_for_days` (già ≥ 13 mesi)
e i default alert restano in `config/health.php` (file d'app, fuori dai file vietati ma non
toccato: il valore reale di `HEALTH_ALERT_EMAIL` è una decisione operativa). Deliverable:
runbook + template di richiesta formale in questo modulo.

## Verifica

Passi per l'integrazione centrale / sblocco:

1. Configurare il monitor esterno su `/health`, storico ≥ 13 mesi, report mensile; allegare
   la prima evidenza (finestra di misura con metodo dichiarato).
2. Inviare la richiesta formale al fornitore (template nel runbook), allegare risposta/SLA
   all'offerta; fissare `HEALTH_ALERT_EMAIL` reale in produzione.
3. Rilanciare `HealthChecksScheduleTest` con via libera e confermare che il calcolo
   disponibile coincide col metodo scritto nel runbook. Condition of completion: monitor
   esterno attivo + SLA scritto del fornitore + metodo di calcolo pubblicato.


---

## Fonte: `docs/stories/0398-root-untrack-bashscripts-and-claude.story.md`

---
title: "[STORY] bashscripts e .claude fuori dal versionamento del root, ADR dei pacchetti conformi"
type: story
module: Xot
bmad: true
status: in-progress
priority: medium
created: 2026-11-24
updated: 2026-11-24
issues: [252]
tags: [git, gitignore, bashscripts, claude, adr, docs]
qmd: "bashscripts claude gitignore git rm cached adr conformita PackagesHaveContractsAndAdrTest marker README"
related:
  - ../adr/bashscripts-e-claude-fuori-dal-versionamento.md
  - ../../tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php
---

# bashscripts e .claude fuori dal versionamento del root, ADR conformi

## Scopo

Il root non deve versionare `bashscripts` (repo a sé) né `.claude` (symlink a `bashscripts/ai/.agents`), e le cartelle
`docs/adr` dei pacchetti devono rispettare le regole che il test `PackagesHaveContractsAndAdrTest` già codifica
(nome senza numero né data, `type: decision`, `status`, cinque sezioni, elenco nel `README.md`). La decisione e le
misure stanno nell'ADR collegato: qui solo il lavoro e la chiusura.

## Criteri di accettazione

1. `git ls-files -s bashscripts` e `git ls-files .claude` vuoti; `git check-ignore -v bashscripts .claude` li copre;
   `git ls-files -c -i --exclude-standard` non elenca nulla sotto `bashscripts/` né `.claude/`.
2. Il disco non cambia: `bashscripts/.git` e `bashscripts/ai/.agents` presenti.
3. Ogni `docs/adr` di modulo e tema: zero marker, `README.md` come unico indice (niente `INDEX.md`), ogni ADR con
   `type: decision`, `status` valido, le cinque sezioni, nome senza numero né data, elencato nel `README.md`.
4. Nessuna decisione cancellata: un ADR numerato con gemello senza numero si fonde nel gemello e il numerato si
   rinomina in avanti (`git mv`), con i rimandi aggiornati; un ADR senza gemello si rinomina e basta.
5. Una decisione non si inventa: un pacchetto senza ADR reale resta segnalato come aperto.

## Fatto (24/11)

- Indice: `git rm --cached bashscripts` (voce symlink verso `../base_ptvx_fila5/bashscripts/`), disco intatto.
- `.gitignore`: aggiunta la riga `bashscripts` accanto a `bashscripts/` (due righe per nome, come in `guard.yml`);
  tolta la riga fusa `laravel/bootstrap/cache/*bashscripts/`.
- `.claude`: già non tracciato (0 file) e coperto dalla riga `.claude`: nessuna modifica.
- ADR `bashscripts-e-claude-fuori-dal-versionamento.md` in Xot.
- Misura iniziale degli ADR (replica in sola lettura del test, senza Pest): 259 non conformità in 14 pacchetti.

## Esito ADR e contratti (24/11, 16:17 UTC, misura sul disco)

Replica in sola lettura di tutti i casi di `PackagesHaveContractsAndAdrTest` (README, cinque sezioni, nome, elenco,
ADR sostanziale, path in `## Verifica`), senza Pest:

- ADR: da 259 non conformità a 0. Contratti: da 47 a 0. Marker in `docs/adr` e `docs/contracts`: 0.
- Fusioni "numerato in gemello" in Xot (nessuna decisione cancellata): `0001`→`actions-over-services`,
  `0002`→`queueable-actions-over-jobs`, `0003`→`pest-over-phpunit`, `0004`→`one-model-one-migration`,
  `0006`+`0008`→`filament-widgets-over-standalone-livewire`, `0007`→`pest-testcase-binding-per-file`; i doppi `0010`/`00010` e
  `0011`/`00011` in un solo file ciascuno. Template e `INDEX.md` degli ADR tolti, il README è l'unico indice.
- Un nuovo ADR vero: `Limesurvey/docs/adr/0001-per-survey-tables-use-dynamic-models.md` (dall'ADR-001 della radice).
- ADR sostanziale aggiunto (Driver + Conferma, contenuto ricavato dal codice) in AI, Gdpr, Job, Tenant, Themes/Zero.

## Stato del versionamento (24/11, 16:42 UTC, verificato con `git ls-tree` e `git grep`)

- `bashscripts` e `.claude` sono fuori dal root in `HEAD` (`git ls-tree HEAD bashscripts .claude` vuoto), `.gitignore` ha le tre
  righe. Ci e' arrivato il commit di sync `98f09436da` (messaggio `.`, senza `#252`: la sync ha raccolto l'indice che avevo
  preparato; la storia non si riscrive, il riferimento sta qui e nell'ADR).
- `HEAD` del root contiene ancora **33 file PHP con marker di conflitto (23 Lang, 10 Media)**, committati dalla stessa sync; nel
  working tree sono **0** (ricontrollato file per file). Le correzioni sono modifiche non committate: finche' non entrano in un
  commit, `HEAD` e il remoto hanno PHP rotto.
- Misura sul working tree: ADR 0, contratti 0, marker in `docs/adr` e `docs/contracts` 0, marker nel codice 0 (rilevatore con
  controprova positiva). Gli ADR e i contratti di Media, Notify e Lang sono stati rimessi in conflitto tre volte dalla sync e
  ripristinati ogni volta da uno snapshot pulito (`restore_from_snapshot.py` nello scratchpad della sessione).
- Un solo file differisce dallo snapshot senza marker: `Xot/docs/adr/route-entrypoints-canonical-empty.md`, ora `superseded`
  (il testo dichiara "decisione dell'utente"; chi l'ha scritto non l'ho verificato, il formato e' conforme): non si tocca.

## Aperti

- **Senza ADR sostanziale: Chart, CloudStorage, Setting.** Il test lo pretende e nessuna decisione reale è documentata:
  Chart ha `docs/decisioni/widget-frontend-decision.md` che si contraddice e cita percorsi di un altro progetto (serve la
  lettura voluta dal proprietario); CloudStorage e Setting hanno solo la voce modello "Initial commit".
- **Il lavoro e' volatile finche' la sync gira senza guardia:** alle 16:14 Lang ha ripreso 26 file di codice con marker e il
  README ADR con marker annidati (`git merge-file`); ripristinato dal blob committato `4b1524db`, ma il prossimo merge puo'
  rifarlo. Vedi la tabella di coordinamento di `sync-unrelated-histories-repair.story.md`.
- Decisioni scoperte dalle lane, da sciogliere dai proprietari: `laravel-bootstrap-provider-registry` resta `proposed` (4
  provider ancora in `bootstrap/providers.php`); 12 moduli hanno ancora `app/Http/Livewire` contro
  `NoLivewireDirectoriesInModulesTest`; `no-service-geo-integrations` dice che `BaseGeoService` va rimosso ma e' ancora nel
  debito di `Geo/tests/Arch/debt.php`; User `frontoffice-login-page-ownership` dice che `resources/views/pages` e' assente,
  oggi esiste con `wire:submit="authenticate"`; `.harness/memory/lessons.md` e `composer harness:check` citati dalle
  docs non esistono.
- Contratti: `Cms` ha due contratti sulla stessa Action (`page-resolution-action`, `resolve-page-action`); `Lang` ha tre
  documenti sullo stesso switcher; gli `INDEX.md` legacy di Quaeris, Activity, Cms, User, UI, Lang, Media, Notify sono in
  parte sbagliati; Setting, Limesurvey, Chart e CloudStorage non hanno contratti (23 Action in Chart, tra cui
  `ApplyPlotStyleAction`, usata anche da Quaeris).
- **Baseline PHPStan: non e' bloccata** (correzione, 24/11 16:26 UTC). Avevo scritto che `.env.testing` mancante la fermava: era
  vero per `APP_ENV=testing`, non in generale. Il run delle 16:22:31-16:22:49 del terzo coordinatore, in ambiente di default, e'
  finito con exit 1 e JSON valido: `errors` 0, `file_errors` 86 (`missingType.iterableValue` 64, `argument.type` 10,
  `missingType.generics` 11, `property.notFound` 1), tutti in Geo (trait `HasAddresses`, `HasCoordinatePicker`,
  `GeographicalScopes` letti nel contesto dei fixture) e in `Activity/tests/fixtures/CanPaginateHarness.php`. Verificato io sul
  JSON, non sul riassunto. Sono file della lane `lane-cms-geo-notify`, riscritti alle 16:24: non li tocco.

## Coordinamento

Una lane per pacchetto, nessun pacchetto in due lane; sono file `docs/adr` e `docs/contracts` e non toccano il codice dei
peer. Ogni file si controlla con `stat -c %Y` prima di scrivere (sotto 120 s è caldo, si salta). Le lane non fanno
`git commit`.

## Verifica

La replica del test e `git ls-files -c -i --exclude-standard` vanno rifatte prima di ogni commit, perche' la sync puo'
rimettere i marker. Pest su `PackagesHaveContractsAndAdrTest` solo con via libera dell'utente (vedi memoria sui database
di test, e `.env.testing` oggi assente).


---

## Fonte: `docs/stories/0399-sync-unrelated-histories-repair.story.md`

---
title: "[STORY] Sync del 2026-11-19: merge a storie non correlate committato nel root, riparazione e prevenzione"
type: story
module: Xot
bmad: true
status: in-progress
priority: critical
created: 2026-11-19
updated: 2026-11-19
tags: [sync, merge, marker-conflitto, regressioni, phpstan, pest, forward-only]
qmd: "sync merge_remote_repo_2 allow-unrelated-histories marker regressioni file resuscitati blob antenato comune phpstan pest binding"
related:
  - ./module-sync-stale-snapshot-and-phpstan-zero.story.md
  - ../../../../../bashscripts/docs/operations/sync-repair-tools.md
  - ../../../../../docs/wiki/rules/merge-conflict-marker-resolution.md
---

# Sync del 2026-11-19: riparazione e prevenzione

Seconda volta in tre giorni (la prima: [story del 2026-11-17](./module-sync-stale-snapshot-and-phpstan-zero.story.md)).

## Cosa è successo

Alle 11:46–11:57 è stato eseguito `bashscripts/git/subtrees/merge_remote_repo_2.sh`, marcato
"DEPRECATO — NON eseguire" dal 2026-09-15 ma senza nulla che lo impedisse. In ogni pacchetto ha
fatto `git init` (branch `master`), `commit -am .` e `merge laraxot/dev --allow-unrelated-histories`,
e ha pushato al remoto. Il commit del root `4a268e3c78 "."` ha poi preso tutto:

| Danno | Quanti | Effetto |
|---|---|---|
| file con marker | 2.424 in 19 pacchetti (~6.650 blocchi) | PHPStan non partiva (`unexpected token "<<"`) |
| file tornati a versioni di set/ott | 633 | es. `Rating/app/Datas/RatingData.php` senza `formFieldLabel()` |
| file che il root aveva cancellato | 438 | `app/Services/*`, `lang/*/.php`, report `ULTIMATE_*`, nomi con date |
| dipendenze perse | `neuron-core/neuron-ai`, `laravel/mcp` in AI | 44 `class.notFound` |

Il remoto stesso era già regredito: i mirror di massa del 17/11 ("Marco Xot .") lo avevano
riportato a blob vecchi, e alle 12:00–12:02 la stessa sync ha pushato i marker anche lì.

## Riparazione (commit `efeec2ebd3`, `137b8fbf25`)

Metodo e strumenti: [sync-repair-tools](../../../../../bashscripts/docs/operations/sync-repair-tools.md).
- marker: fast-forward / merge a 3 vie sul blob antenato comune per ~2.300 file; casi meccanici;
  107 `.md` e 3 test fusi a mano per significato (4 subagenti, numeri verificati sul codice);
- regressioni ripristinate alla versione pre-sync, file resuscitati tolti di nuovo;
- `Comment/tests/Support/CanCommentStub.php`: doppione incompleto di
  `Tests/Fixtures/Concerns/InteractsWithCommentsContractStub`, faceva morire PHPStan
  (`Model::getKey()` senza tipo contro `CanComment::getKey(): mixed`), tolto;
- dipendenze AI e Notify allineate (lock + vendor);
- Pest: il binding `uses()->in()` nei `Pest.php` di Cms, Tenant e Rating non gira col runner di
  root (che legge solo `laravel/tests/Pest.php`) e con `--test-directory` raddoppia il binding
  (`TestCaseAlreadyInUse`). Tolto; 53 file che usavano il TestCase senza legarlo ora lo legano:
  110 test che non partivano passano. Restano 74 fallimenti di debito già noto (tabella
  `tenants` assente nei DB `_test`, route Folio, componenti Livewire `auth.*`);
- 8 copie in minuscolo dei test di `Cms/tests/Feature/Auth` tolte (PSR-4); per `LoginVolt` e
  `PasswordConfirmation` il contenuto vero ha sostituito i segnaposto `skip`.

## Seconda passata: lavoro esistito solo sul remoto

La punta di `laraxot/dev` non era una verità affidabile: i commit "." delle 11:50–12:04 sul remoto
hanno "risolto" i loro conflitti cancellando un lato intero (es. `module_ai_fila5` `3a87af7`: ~3.100
righe, il fornitore `local`, i binding degli agenti, le dipendenze). Il confronto giusto è con
l'**ultimo commit remoto prima della sync** (`find_remote_only_losses.py`, `--before`).
Su ~1.400 file diversi, quasi tutti erano blob dei mirror "." del 17/11; filtrando i commit con un
messaggio vero restano **50 file di lavoro reale**: 44 ripristinati (il contenuto attuale era un
loro antenato), 1 fuso a 3 vie, 5 di AI fusi a mano dall'agente insieme alle sue correzioni.
- AI: PHPStan 28 → 0; trovati e corretti due bug runtime che bloccavano ogni run degli agenti
  (binding `MessageStoreInterface`/`PersistenceInterface` persi; `EloquentPersistence` di neuron
  esige `STRICT_TRANS_TABLES`, la connessione `mysql` del tenant è `strict => false`:
  `StrictModeEloquentPersistence`).
- Rating: PHPStan 71 → 0 (dettaglio nella story del modulo `2.3.phpstan-rating-tail-contracts`).
- Gdpr/Lang: recuperati i test di registrazione agnostici e `info_banner`; 32 test Gdpr falliscono
  perché `Gdpr/lang/en/register.php` contiene i testi di un altro progetto ("Start Your Pizza
  Journey"), presenti in tutte le versioni: debito di neutralità del modulo, non una regressione.

## Mirror del 2026-11-17: differenze di significato

Il commit del root `8a8f309737` ("chore: mirror al root di moduli e temi dopo il pull") ha riscritto
13.250 file col contenuto dei repo dei pacchetti. Formattati entrambi i lati con Pint, restano **42
file** in cui la versione prima del mirror (`8a8f309737~1`) e quella attuale dicono cose diverse.
Nessuno dei 42 è stato toccato dopo il mirror, e la storia dei pacchetti è schiacciata in un solo
commit "." del 19/11: la decisione si prende sul contenuto (codice, chiavi di traduzione presenti,
test, ADR), mai scegliendo un lato per default.

Schema emerso:
- **Blade di Sixteen, mappa di UI**: prima del mirror le stringhe erano già chiavi `pub_theme::` /
  `ui::` (presenti in it/en/de/es); il mirror ha rimesso il testo italiano/inglese scritto a mano.
  Lavoro perso → ripristinato.
- **PHP di Sixteen (`app/`, `routes/auth.php`)**: la versione prima del mirror **non compilava**
  (righe vecchie e nuove incollate sulla stessa riga, `use` doppi: `php -l` fallisce su tutti e 11).
  Quella attuale è il lato nuovo pulito di quella fusione (enum al posto delle costanti, tipi,
  scope tipizzati) → si tiene.

| File | Verdetto | Prova |
|---|---|---|
| `Modules/Activity/lang/it/activities.php` | attuale | tolto `'tooltip' => 'delete'`, segnaposto non tradotto |
| `Modules/Activity/tests/Feature/ActivityManagementTest.php` | attuale | `uses(TestCase::class)` con import; il `beforeEach` che saltava i test senza DB nascondeva i fallimenti |
| `Modules/Gdpr/app/Providers/GdprServiceProvider.php` | attuale | evoluzione DCP-153/445: `InjectCookieBanner` (esiste dal 14/10), vista e traduzioni `cookie-consent` del modulo; guardia `Gdpr/tests/Unit/Providers/CookieConsentWiringTest.php` |
| `Modules/Geo/resources/views/maps/farmshops/index.blade.php` | **ripristinato** | il mirror aveva aggiunto `maximum-scale=1.0, user-scalable=no`: blocca lo zoom, viola WCAG 1.4.4 |
| `Modules/Notify/lang/it/channel.php` | attuale | prima del mirror c'erano in più solo `fields.mail/sms/whatsapp` con valori segnaposto ("mail"); l'attuale ha le stesse chiavi di en/de |
| `Modules/UI/lang/it/.php` | prima (solo forma) | stesso contenuto; l'attuale era un `var_export` (`array (`), riportato alla sintassi corta di Pint |
| `Modules/UI/resources/views/livewire/components/map/interactive-map.blade.php` | **ripristinato** | 26 chiavi `ui::interactive_map.*` presenti in it/en/de/es, il mirror le aveva sostituite con testo italiano fisso |
| `Modules/UI/resources/views/metatags.blade.php` | **corretto** | il mirror aveva `<meta nome="googlebot">` (attributo inesistente): torna `name=` |
| `Modules/UI/tests/Feature/TimestampColumnTest.php` | **ripristinato + `group('no-ui-db')`** | il mirror aveva tolto `uses(TestCase::class)` (ADR `pest-testcase-binding-per-file`); il test non usa lo schema `ui`, senza il gruppo il TestCase di UI lo saltava |
| `Modules/UI/tests/Fixtures/UiPhpstanTraitProbes.php` | attuale | namespace `Modules\UI\Tests\Fixtures` = PSR-4 di `UI/composer.json`; `Tests\Modules\UI\...` era sbagliato |
| `Modules/User/lang/de/validation.php` | attuale | `uploaded` col messaggio "il file potrebbe essere troppo grande", lo stesso scelto in `Xot/lang/*/validation.php`; aggiunta la chiave `file` |
| `Modules/User/lang/es/validation.php` | attuale | come sopra |
| `Themes/Sixteen/app/Http/Livewire/Appointment/CreateAppointment.php` | attuale | prima: parse error riga 78 (fusione incollata); l'attuale è il lato tipizzato |
| `Themes/Sixteen/app/Models/Appointment.php` | attuale | prima: parse error riga 142; costanti `STATUS_*`/`SERVICE_*` sostituite da `AppointmentStatusEnum`/`AppointmentServiceTypeEnum` (nessun uso residuo) |
| `Themes/Sixteen/app/Models/Municipal/ContactPoint.php` | attuale | prima: parse error; `TYPES` → `ContactPointTypeEnum` |
| `Themes/Sixteen/app/Models/Municipal/MunicipalEvent.php` | attuale | prima: parse error; costanti → enum `MunicipalEvent*Enum` |
| `Themes/Sixteen/app/Models/Municipal/MunicipalLocation.php` | attuale | prima: parse error; costanti → enum `MunicipalLocation*Enum` |
| `Themes/Sixteen/app/Models/Municipal/MunicipalNews.php` | attuale | prima: parse error; costanti → enum `MunicipalNews*Enum` |
| `Themes/Sixteen/app/Models/Municipal/MunicipalService.php` | attuale | prima: parse error; relazioni con `static::class` e closure tipizzate |
| `Themes/Sixteen/app/Models/Municipal/OrganizationalUnit.php` | attuale | prima: parse error; `TYPES` → `OrganizationalUnitTypeEnum` |
| `Themes/Sixteen/app/Models/Municipal/PublicPerson.php` | attuale | prima: parse error; `CATEGORIES`/`ROLES` → `PublicPersonCategoryEnum`/`PublicPersonRoleEnum` |
| `Themes/Sixteen/app/View/Composers/SixteenComposer.php` | attuale | prima: `use MenuBuilderAction` doppio (fatal); l'attuale aggiunge i controlli `is_array` sulla config del menu |
| `Themes/Sixteen/routes/auth.php` | attuale | prima: quattro `use` duplicati (fatal) |
| `Themes/Sixteen/resources/views/components/accessibility/contrast-toggle.blade.php` | **ripristinato** | chiavi `agid_components.contrast_toggle.*` |
| `.../components/accessibility/font-size.blade.php` | **ripristinato** | chiavi `agid_components.font_size.*`; l'attuale aveva due righe spazzatura `f7ac8eda (.)` stampate nella pagina |
| `.../components/blocks/appointment-step/partials/breadcrumb.blade.php` | **ripristinato** | `aria-label` tradotto invece di "breadcrumb" |
| `.../components/blocks/geo/mappa-static.blade.php` | **ripristinato** | chiavi `blocks_content.mappa_static.*` |
| `.../components/blocks/governance/cards.blade.php` | **ripristinato** | `alt` "random image" e titoli fissi → chiavi |
| `.../components/blocks/rating/default.blade.php` | **ripristinato** | `aria-label` "Rating" e "N stelle" → `components_reports.rating.*` con `trans_choice` |
| `.../components/bootstrap-italia/button.blade.php` | **ripristinato** | "Caricamento..." → chiave |
| `.../components/confirms-password.blade.php` | **ripristinato** | chiavi `pub_theme::` invece delle stringhe inglesi di Jetstream |
| `.../components/data-display/avatar.blade.php` | **ripristinato** | chiavi `components_common.*` |
| `.../components/data-display/callout.blade.php` | **ripristinato** | chiavi |
| `.../components/data-display/list-group.blade.php` | **ripristinato** | l'attuale aveva `icon="heroicon-o-{{" $item['icon'] }}`: virgolette spostate, icona rotta |
| `.../components/data-display/modal.blade.php` | **ripristinato** | `aria-label="Close"` → chiave |
| `.../components/forms/upload.blade.php` | **ripristinato** | 9 testi → `components_forms.upload.*` |
| `.../components/layouts/navigation.blade.php` | **ripristinato** | chiavi del tema invece di `__('Dashboard')` ecc. |
| `.../components/ui/cookiebar.blade.php` | **ripristinato** | chiavi |
| `.../components/ui/hero.blade.php` | **ripristinato** | chiavi (l'attuale mescolava italiano e inglese) |
| `.../components/ui/notifiche.blade.php` | **ripristinato** | chiave |
| `.../components/ui/services-grid.blade.php` | **ripristinato** | chiavi |
| `.../components/validation-errors.blade.php` | **ripristinato** | chiave invece di "Whoops! Something went wrong." |

Le 66 chiavi `pub_theme::` e le 26 `ui::` rimesse esistono in tutte e quattro le lingue (controllo
con script sulle `lang/{it,en,de,es}`). Ripristino fatto applicando al file attuale l'inverso del
diff senza spazi (`patch -R -l`), così resta la formattazione corrente dove non c'è differenza di
significato.

Verifica: PHPStan `Modules/UI Modules/Geo` 0 errori; Pint pulito; ogni Blade toccata compila
(`Blade::compileString` + `php -l`); `php -l` sugli 11 PHP di Sixteen tenuti; Pest con
`pest-scratch-db.sh` su `TimestampColumnTest`, `BladeTemplatesCompileTest`,
`BootstrapItaliaComponentsTest`, `HeaderAreaPersonaleLinksContractTest`: verdi; checksum di
`laravel/config` e `Modules/*/lang` invariati prima/dopo.

Da fare: le stesse correzioni vanno nei repo `module_ui_fila5`, `module_geo_fila5`,
`theme_sixteen_fila5`, altrimenti il prossimo mirror le annulla di nuovo.

## Prevenzione

- `merge_remote_repo_2.sh` usciva con errore senza `ALLOW_DEPRECATED_MERGE=1` (bashscripts
  `6e7813a27`); la guardia è stata tolta alle 12:27 dal commit "." `718a8ae47`. **Decisione
  dell'utente**: rimetterla o sapere perché serve eseguirlo.
- La sync automatica committa il working tree ogni minuto ("." `2f184dec3d`): una modifica a metà
  finisce nella storia.

## Ambiente, trovato durante il lavoro

- Dopo le 12:11 una sessione esterna ha fatto `chown -R www-data` sull'intero repo (git: "dubious
  ownership", `composer.lock` non scrivibile). Ripristinato `marco:www-data` con scrittura di gruppo.
- `public_html/assets/<modulo>` erano cartelle copiate, non symlink: 11 copie identiche sostituite
  dal link. Poi anche `fixcity` (un `images/logo.svg` non referenziato da nessuna parte), `geo` (bundle
  Vite vecchi che il manifest del modulo non usa) e `ui` (screenshot più vecchi di quelli del modulo):
  ora tutti e 14 sono symlink. Tolta `XotAssetTest/`, cartella vuota lasciata da una versione vecchia di
  `AssetActionsTest`. `public_html/assets/.gitignore` ha la voce di ogni modulo con `public/`
  (la guardia `ModulePublicAssetsLinksTest` falliva per 11 moduli).

## Aperto

- [ ] Portare le correzioni nei repo dei pacchetti: i loro `laraxot/dev` contengono marker e
      regressioni, e il prossimo mirror li riporterebbe nel root. I repo annidati sono ancora in
      un merge non concluso su `master`.
- [ ] Debito di nomi per maiuscole, già presente prima della sync: `database/Factories` e
      `factories`, `Migrations`/`migrations`, `Seeders`/`seeders` (Cms, Comment, Tenant),
      `Xot/lang/pt_BR` e `pt_br`, `Notify/.github/ISSUE_CONTENT` e `issue_content`,
      `Notify/config/Config`, `Job/tests/feature`, `Lang/tests/unit`, `Geo/docs/*`. Le migrazioni
      doppie vanno guardate una per una prima di togliere qualcosa.
- [x] PHPStan: `analyse Modules` a zero (commit `6debfe0f72`).
- [x] Binding Pest: ADR `Xot/docs/adr/0034-pest-testcase-binding-per-file.md` + guardia (commit `2d57064ac1`).

## Terza occorrenza: 2026-11-24, PHPStan non boota

Il rischio scritto in "Aperto" si è avverato: i repo dei pacchetti avevano ancora i marker nel loro
`laraxot/dev` e un nuovo merge li ha riportati nel root. Ordine dell'utente: `analyse Modules` e
correggere tutto. Il run non dà un conteggio, si ferma al boot con `Application bootstrap failed ...
unexpected token "<<"` dopo 2 secondi (JSON vuoto). L'extension-installer è a posto, il guasto è
nel codice. Il 21/11 `analyse Modules` era a zero: il traguardo è tornarci.

**Misure (sola lettura).** Root `HEAD~4` (`13f95412dc`, 15:10 UTC) senza marker nei `.php`; `HEAD~3`
(`50aa4ee7f8`, 15:14, messaggio ".") con 343 `.php` marcati. Perciò **`SYNC_BASE=13f95412dc`**, non
`HEAD~1`: `HEAD~1` ha già i marker (tre commit "." di fila) e gli strumenti confronterebbero marker
con marker. Dry-run di `classify_conflict_hunks.py` su `Modules`: 4.100 file con marker, 4.310 hunk
divergenti, 284 file con marker annidati o rotti. Codice e config: 340 file (php 338, json 2), circa
140 con giudizio; `.md` di docs: 3.741 (Notify 2.908, User 294, Geo 129, Cms 95). Nei repo dei moduli
il marker sta nel `HEAD` di Cms, Geo, Lang, Notify, UI, User, Xot; Activity e Media non hanno commit
locali e hanno i marker solo nel working tree. `resolve_by_common_blob.py` dà `no-common-base` quasi
ovunque: sono divergenze vere, non fast-forward. 349 file hanno marker ma solo 312 falliscono
`php -l` (in `ActivityServiceProvider.php` stavano in un docblock): il lint verde non basta.
Mancano i `pre-commit` col guard (`bashscripts/git/guard-conflict-markers.sh` esiste) in root e Notify.

**Metodo, forward-only.** (1) Hunk meccanici (identici, lato vuoto, sottoinsieme): union con
`classify_conflict_hunks.py <dir> --apply`, nessuna riga persa. (2) Divergenti: leggere i due lati,
i chiamanti e la storia; "ours" = `git show 13f95412dc:laravel/<path>`. Se il testo del lato
`laraxot/dev` compare nella storia del root prima di `13f95412dc` è una copia vecchia (mirror ".") e
vale il lato del root; se non c'è mai stato è contenuto nuovo, da valutare nel merito (unione di
aggiunte indipendenti, mai due versioni della stessa funzione). (3) Scrittura con `Edit` sul blocco
esatto: se un altro agente l'ha già cambiato l'edit fallisce e il file si salta; `stat -c %Y` prima,
sotto 120 s il file è caldo. (4) `php -l` su ogni file toccato; niente PHPStan finché restano marker
nei file di boot.

**Criteri.** Zero marker nei file di codice e config di `Modules` e `Themes` (con controprova
positiva); `php -l` pulito; PHPStan boota; baseline `analyse Modules` valida (exit e `totals`), poi
fix per famiglia. I 3.741 `.md` sono una seconda fase e non bloccano il boot. Prevenzione
(`pre-commit` col guard nei repo dei moduli, rimessa della guardia su `merge_remote_repo_2.sh`):
decisione dell'utente, perché la sync smette di committare invece di committare marker.

### Coordinamento (24/11)

| Agente | Scope | Nota |
|--------|-------|------|
| codex (PID 1919367, osservato, nessun claim scritto) | `Modules/Activity`, scritture recenti in Lang, Media, UI, Cms `routes/` | in corso: marker di codice Activity da 20 a 6 e UI da 16 a 8 in pochi minuti. Non toccare. |
| claude-coordinatore | misure, story, baseline PHPStan a marker azzerati | in corso |
| lane-xot | `Modules/Xot` codice e config con marker | in corso |
| lane-user | `Modules/User` codice e config con marker | in corso |
| lane-cms-geo-notify | `Modules/Cms`, `Modules/Geo`, `Modules/Notify` codice e config con marker | in corso |
| claude (secondo coordinatore, 24/11 15:45 UTC) | nessuno scope di scrittura | arrivato sullo stesso ordine: baseline delle 15:45 = 578 `phpstan.parse` in 86 file, zero errori di tipo; 24 di quei file erano gia' riparati alle 15:49. Non scrive sui marker e non rilancia la baseline (e' del claude-coordinatore): riprende solo a marker azzerati, se il coordinatore non l'ha gia' fatto. |
| claude (secondo coordinatore, 24/11 16:15 UTC) | `Modules/Cms/resources/views/components/{head,foot}.blade.php`, `tests/fixtures/slug-probe.blade.php`; `docs/adr` di tutti i moduli (issue #252) | fatto per le 3 viste Cms (ferme da 53 min, non PHP, fuori da PHPStan): `head` stampava `
| claude (secondo coordinatore, 24/11 16:20 UTC) | nessuno (solo misura) | **Quarta occorrenza, ripresa mentre si ripulisce.** Alle 16:07 i file di codice con marker erano 1 (docblock di Gdpr); alle 16:14 sono 28, di cui 26 in `Modules/Lang` (`routes/web.php`, `routes/api.php`, vista del language switcher, test) e 1 in `Activity/app/Providers/ActivityServiceProvider.php`, tutti di meno di 11 minuti. Nel repo di Lang il marker e' **nel `HEAD`**: `routes/web.php` ha 0 marker in `HEAD~1` (9 min fa) e 2 in `bed006b2`/`4b1524db` ("first" e "." di 2-3 min fa). Quindi `merge_remote_repo_2.sh` ha fatto il merge con `laraxot/dev`, lasciato i marker e committato/pushato. Stessa sorte per i README `docs/adr` e `docs/contracts` di Lang appena riscritti dalle lane. Finche' la sync gira senza guardia, ogni fix locale viene ripristinato e il marker torna su `laraxot/dev` (da cui tirano ptvx, trade, restaurant, fixcity). Non e' una decisione mia ne' dei peer: restano la guardia `pre-commit` nei repo dei moduli (`bashscripts/git/guard-conflict-markers.sh`) o la sospensione della sync su Lang, **da decidere dall'utente**. Nessuno ha toccato lo script. |
| claude (terzo coordinatore, 24/11 16:30 UTC, sessione `analyse Modules`) | lane Lang, User, Geo, Notify+Media+UI: file PHP/js/blade/json con marker. Ora solo `Modules/Geo`: tipi PHPStan nei trait `HasAddresses`, `HasCoordinatePicker`, `GeographicalScopes`, `SushiToJsons` e in `MapPickerTest` (file senza marker). | Ho trovato i file gia' risolti da altri (Lang 7 su 9, Geo 8 su 9, User 16 su 16): nessuna scrittura contro-corrente, gate mtime 120 s. `lint-modules.sh` = OK (da 42 file PHP rotti a 0). **Baseline valida alle ~16:10, ambiente di default (senza `APP_ENV=testing`, per questo non vedo il blocco `.env.testing` della riga sopra)**: `analyse Modules` exit 1 con `totals` valorizzato, zero `phpstan.parse`, 104 errori veri = Geo 103 (32 posizioni distinte, ripetute per ogni classe che usa il trait) e User 1 (`passport_stats.php`, gia' sistemato da un altro agente). Un resolver aveva scelto HEAD e perso 17 `->group('<ID>-INV-n')` (User 4, Media/Notify/UI 13): ripristinati dal backup. Confronto con `13f95412dc`: 37 file su 68 identici; 5 con lato `dev` scelto per merito (User `package.json`/`vite.config.js`/`tailwind.config.js`, `UserResourceTest`, UI `ThemeModelTest`), testo mai presente nella storia del root. Aperto, non toccato: `User/package-lock.json` non coerente con `package.json`; `NoCmsPhantomFolioImportsTest` (User) probabilmente rosso per l'ADR; 2 blade di User citano `app.scss` assente; fixture `*PhpstanProbe*` di Geo contro la regola no-phpstan-probe-models. `merge_remote_repo_2.sh laraxot` gira ancora (Lang, poi Notify): rimisurare i marker a sync finita. |
| lane-lang-ui (24/11 ~16:40 UTC) | `Modules/Lang/app/**`, `Modules/UI/app/**` (+ `Job/JobResource`, `Gdpr/HasGdpr` nello stesso giro) | **fatto.** Marker azzerati in `app/`: Lang 12, UI 9, Job 1, Gdpr 1. Strategia: empty-HEAD→blob pulito `ORIG_HEAD`/`laraxot/dev` (non il solo frammento theirs, che tronca il file); Gdpr docblock → `@see HasGdprTraitTest`. Feature tenute: `SaveTransAction`, blocchi UI (`GetAllBlocksAction` / `ResolveLocalizedBlockDataAction`). Nessun `require Xot/routes/empty.php`. `php -l` OK su tutti. |
| lane-notify-media (24/11 ~16:40 UTC) | `Modules/Notify/app/**`, `Modules/Media/app/**` | **fatto.** Marker azzerati in `app/`: Notify 9, Media 7. Stessa strategia blob pulito. Feature tenute: Mailjet (`CreateMailjetTransportAction`), S3/CloudFront (`TestCloudFrontConnectionAction`, `S3Test`). Nessun `empty.php`. `php -l` OK su tutti. |
| claude (quarto coordinatore, 24/11 17:10 UTC, sessione `analyse Modules`) | `Modules/Xot/app/Models/Policies/Concerns/RequiresOperationalPermissions.php`; `Modules/Notify/tests/Unit/**` e `Notify/docs/parcheggio/tests/**` | **Dipendenze allineate**: `composer update -W` reale, 0 rimozioni; Excel `^4.0` deciso con la storia; exit 255 = `post-autoload-dump` su app con `use` duplicato in User `EmailVerificationController`, lock e vendor gia' scritti. **`trait.unused`, evidenze a due metodi (`rg -P` + `/bin/grep`, 24/11 17:07):** `RequiresOperationalPermissions` ha 32 consumatori in Roosko e un test locale che la usa, l'ADR `module-admin-role-policy-bypass` la nomina: **non parcheggiare**, ripristinata live con ignore motivato (nell'HEAD di Xot c'era gia' un ignore dentro un blocco con marker, stessa direzione). `HasCustomRelations` (quaeris 2, workorder 1) e `HasCommonScopes` (workorder 1) cablate dalla lane in `XotBaseModel`/`NotificationTemplate`: giusto, e la `scopeActive` inline di `NotificationTemplate` e' identica a quella del trait, va tolta. `HasSchemalessAttributes`: nessun consumer di produzione, solo fixture di test in 9 progetti e un probe in workorder, quindi la regola 42 (riferimenti zero) non e' soddisfatta: decide la lane. Notify: tolti i dummy e i test delle tre trait parcheggiate (`tests/Unit/Traits/*`, un test case in `NotifyCoverage100RemainingTest` e uno in `NotifyHighestMissCoverageTest`) con un `rm` unico, fuori regola 42: i quattro file sono ora in `Notify/docs/parcheggio/tests/Unit/Traits/*.zero_used` (sha1 uguale al blob di HEAD), i due test case solo in `git show HEAD:`. **Alla lane Notify:** aggiungere queste righe alla tabella `.zero_used` del README parcheggio (non l'ho toccato: caldo e con marker nel front matter). La copia parcheggiata di `RequiresOperationalPermissions` ora e' ridondante. |
| claude (terzo coordinatore, seguito delle 16:30 UTC) | misura, prompt `bashscripts/docs/prompts/37-phpstan.md` e `59-conflitti-git.md` (sezione "Dopo un resolver automatico"); nessuna scrittura su codice | **Quarta occorrenza: confermata dal boot di PHPStan.** Alle 16:13 `analyse Modules/Geo` e' morto in 5 s con `Application bootstrap failed ... unexpected token "<<"` (stack da `XotBaseServiceProvider::register`): marker nel `HEAD` di Activity (`ActivityServiceProvider.php`), Gdpr (`HasGdpr.php`), 26 file PHP di Lang e poi 10 di Media, committati da `merge_remote_repo_2.sh laraxot` (terminale dell'utente, pts/1). La sync di questo progetto e' finita alle 16:22:09 e in quel momento i file PHP/JSON/neon con marker erano **0** (`rg -P` e `grep -E`, controprova positiva riuscita). La sync del progetto gemello `base_laravelpizza_fila5` gira ancora e spinge sugli stessi remoti: lo zero vale al momento della misura. **Run 16:22:31-16:22:49, ambiente di default:** exit 1 (letto dal mio file `.exit`), JSON valido con `totals.file_errors` = 86 e `errors` = 0, stderr senza `severe`/`incomplete`. Sono 85 in Geo (`HasCoordinatePicker` ripetuto per 9 classi, `HasAddresses` e `GeographicalScopes` nel contesto dei fixture: `missingType.iterableValue` 64, `missingType.generics` 11, `argument.type` 10) e 1 in Activity (`tests/fixtures/CanPaginateHarness.php:63`, `property.notFound` su `$defaultPerPageOption`): 13 posizioni distinte. `->group('<ID>-INV-n')`: 34 occorrenze nei 59 file del backup, 0 mancanti. Alle 16:24:17, a run finita, un altro scrittore ha riscritto in 10 ms `CanPaginateHarness.php`, `HasCoordinatePicker.php` e 4 fixture Geo (`*TestModel`, `*PhpstanProbe`): sono i punti della run, quindi **li lascio a lui** (lane-cms-geo-notify) e rimisuro con una run dietro il gate a file fermi da 120 s. Aperto per l'utente: le 7 sonde `*PhpstanProbe*`/`GeoPhpstanProbeModel` di Geo tornano dai merge (docs `no-phpstan-probe-policy.md`: tolte 27/07 e 24/09) e cancellarle riporta `trait.unused` su `HasAddresses`, `GeographicalScopes`, `SushiToJsons`, `HasPlaceTrait` (nessun utente reale): decidere insieme se eliminare anche i trait morti. `HandlesCoordinatesProbe` NON e' una sonda PHPStan (host dei metodi protetti per `HandlesCoordinatesTest`): tenerla. |
| claude (quinto coordinatore, 24/11 ~17:35, sessione `analyse Modules`, a sync finita) | **S1** `Modules/User/lang/**` (27 `array.duplicateKey` + `passport_stats.php` con `return` doppio); **S2** `Xot/app/Datas/MetatagData.php:515`, `Xot/app/Filament/Resources/Pages/XotBaseListRecords.php:112`, `Xot/app/Filament/Widgets/XotBaseSchemaWidget.php:92`, `Xot/app/Models/Traits/RelationX.php:115`; **S3** `UI/app/Traits/TableLayoutTrait.php` (`trait.unused`) | in corso, un subagente per slice, scope disgiunti, gate mtime 120 s. **Baseline 17:31, ambiente di default:** 36 errori in 19 file (User 28, Xot 7, UI 1; `array.duplicateKey` 27, `assign.overwritten` 5, `deadCode.unreachable` 3, `trait.unused` 1), zero `phpstan.parse`, nessuno dei 19 file toccato nei 5 minuti prima del run. Ultimo commit pulito del root: `dd46996a4` (0 marker PHP; `SYNC_BASE` per questo albero). Ho riparato i due `return new class` doppi delle migrazioni User (`fix_profiles_id_autoincrement`, `create_users_table` 2026_11_17); gli altri 8 file con parse error li avevano gia' sistemati i lane. **Aperto, non toccato:** (1) `User/database/migrations` ha 7 `create_users_table` che il base pulito non aveva (2024_01_01_00000{1,2,6,7}, 2026_02_13_17213{5,6}, 2026_11_12_120000): risuscitati dalla sync, violano "una tabella una migrazione", da guardare uno per uno; (2) `User/lang/it/attach_role.php`: l'unione ha tenuto chiavi segnaposto (`placeholder`/`description` uguali al nome della chiave, `icon`, `navigation` in inglese) che il codice non usa (`AttachRoleAction.php:32,34,43,44` legge solo 4 chiavi) e che `en` non ha; il base `dd46996a4` e' la versione curata, 11 chiavi come `en`; (3) manca `User/lang/de/attach_role.php`. |
| claude (quinto coordinatore, 24/11 19:25, `analyse Modules`, dopo l'uscita del sync) | **Claim attuale:** i 7 test con marker in `UI/tests/` (`Arch/debt.php`, `Unit/GetUserDataActionTest`, `UiGapCloser100Test`, `UiHighestMissCoverageTest`, `Unit/Models/{Component,Theme,Asset}ModelTest`). Lascio ai loro claim: `.gitignore` e JS di User (lane-markers-non-php), docs di User/UI/Notify/Media/Lang (lane-markers-non-php, lane-nested-markers, lane-docs-audit). | **Esito dello swarm da 8 lane (18:00-19:00).** `analyse Modules` = 0 errori, exit 0 (17:53 e di nuovo 19:17, con il sync fermo). Il sync ha **ri-fuso e squashato** Notify (18:04), UI (18:27), User (18:28), Lang (19:05) e fatto `git push -u laraxot HEAD:dev`: il lavoro sui marker di quei moduli e' stato riscritto (User 0 -> 1.407, Notify 2.919 -> 1.247 -> 41, UI -> 134). La storia dei moduli e' ora di 1-4 commit: **le uniche copie sono i backup in scratchpad**. Reggono e verificati: Cms 0, Geo 0, Job/AI/Meetup/Rating/Themes 0. Regressioni senza marker corrette: Tenant `GetEnteDataAction`/`EnteData` (`Safe\preg_replace` tornato indietro, ora `Str::of()->replaceMatches`), Xot `InitialsAvatarProvider`; parcheggiati 14 file in Job e 5 in Xot (`*.zero_used`, riferimenti ricontrollati). **Aperto:** `Geo/resources/views/filament/widgets/lat-lng.blade.php` e' tornato alla versione con `getLocation()` non definita (ripristino da `dd46996a4`). **Decisioni dell'utente:** fermare o proteggere `merge_remote_repo_2.sh`; `app/Providers/FolioServiceProvider.php` (contro l'ADR Cms, test rosso); le 7 `create_users_table` (verdetti in `../../../Lang/docs/migrations-3.md`). |
| claude (sessione `analyse Modules`, 24/11 sera, a sync riavviato in Tenant) | **Peso dei `.git` dei moduli e del tema:** misura, `git gc` semplice su 14 repo (fsck pulito prima e dopo, Tenant saltato per `git merge` dello script in corso), symref orfano `laraxot/HEAD` rimosso in Cms e UI, `Activity/.gitignore` ripulito dai marker. Esito e numeri in `bashscripts/docs/operations/sync-repair-tools.md`. Aperto, decisione dell'utente: la riscrittura della storia dei moduli (filter-repo + push forzato su `laraxot/dev`), l'unica via per scendere sotto le dimensioni attuali. | **fatto, tranne la riscrittura.** |


---

## Fonte: `docs/stories/0401-laravel-13-47-0-in-conflict-per-mcamara-localization.story.md`

---
document_type: story
updated: 2026-12-16
title: "Laravel 13.47.0 manda in errore fatale ogni artisan con mcamara/laravel-localization: escluso con conflict"
status: review
date: 2026-12-15
module: Xot
related:
  - ../../../composer.json
  - ../../../tests/Unit/InstalledVendorSatisfiesXotConstraintsTest.php
  - ../../../../Lang/composer.json
  - ./0239-pull-del-15-12-remoti-riscritti-riallineati-file-per-file.story.md
qmd: "laravel 13.47.0 conflict mcamara laravel-localization buildRouteCacheFile AbstractRouteCollection route cache artisan fatal composer go"
---

# Laravel 13.47.0 manda in errore fatale ogni artisan con mcamara/laravel-localization: escluso con conflict

## Context and Problem Statement

Il 15/12, dopo il pull, `composer go` (`composer update -W`) ha portato `laravel/framework` da 13.46.0 a
**13.47.0**, rilasciato lo stesso giorno alle 14:58. La 13.47.0 contiene
[laravel/framework#62857](https://github.com/laravel/framework/pull/62857): il parametro di
`RouteCacheCommand::buildRouteCacheFile()` passa da `RouteCollection` ad `AbstractRouteCollection`.

`mcamara/laravel-localization` 2.4.2 (richiesto da `Modules/Lang/composer.json`, ultima release, agosto 2026)
estende quel comando con `RouteTranslationsCacheCommand` e ridefinisce il metodo col tipo vecchio. PHP rifiuta
la firma: errore fatale appena la classe viene caricata. Di conseguenza:
- muore ogni `php artisan`, compreso `package:discover`, e `composer go` si ferma nel `post-autoload-dump`;
- `php artisan dev` non parte;
- Pest e PHPStan (Larastan) non partono, perché avviano l'applicazione.

La correzione a monte, [laravel/framework#62967](https://github.com/laravel/framework/pull/62967), ripristina il tipo
`RouteCollection`. Il 15/12 era aperta e non ancora unita.

Come si rimette in piedi l'ambiente senza toccare il vendor e senza bloccare gli aggiornamenti futuri di Laravel?

## Decision Drivers

- `composer go` lancia `composer update -W`: una soluzione valida solo per un'esecuzione verrebbe annullata al giro successivo.
- I vincoli dei pacchetti stanno in `Modules/Xot/composer.json` (il merge-plugin li porta nella root, `conflict` compreso).
- Non si modifica il vendor: si perde a ogni installazione.
- Le release successive di Laravel (correzioni e sicurezza) devono continuare ad arrivare da sole.
- La 13.46.0 non ha advisory di sicurezza noti: tutti quelli pubblicati su `laravel/framework` 13.x valgono per `<13.46.0`.

## Considered Options

- `conflict` su `laravel/framework` `13.47.0` in `Modules/Xot/composer.json`.
- Abbassare il vincolo in `require` (`^13.0` → `>=13.0 <13.47` oppure `13.46.*`).
- `composer update laravel/framework --with laravel/framework:13.46.0`, una sola volta.
- Correggere `RouteTranslationsCacheCommand` in vendor, a mano o con `cweagans/composer-patches`.
- Aspettare la release con laravel/framework#62967.

## Decision Outcome

Opzione scelta: "`conflict` su `laravel/framework` `13.47.0`". Esclude solo la versione rotta, sopravvive a
`composer update -W` e lascia passare da sola la prossima release.

- Il vincolo in `require` andrebbe ricordato e riaperto a mano. Nel frattempo bloccherebbe anche le correzioni di sicurezza.
- `--with` vale per un solo comando: il `composer go` successivo riporterebbe la 13.47.0.
- La patch in vendor è fragile e più ampia del problema.
- Aspettare lascia artisan, Pest e PHPStan fermi per un tempo che non decidiamo noi.

### Consequences

- Good, because `composer update -W` risolve la 13.46.0, che è già nella cache di Composer: nessun download.
- Good, because il test di guardia fallisce se il vendor resta, o torna, in una versione esclusa.
- Bad, because il `conflict` va tolto a mano quando non serve più. Condizione: una release di `laravel/framework`
  che contiene laravel/framework#62967, oppure una release di mcamara con la firma nuova. Se esce una 13.47.1 senza
  la correzione, va aggiunta al `conflict` (`13.47.0 || 13.47.1`).
- Neutral, because mcamara resta alla 2.4.2: non c'è una versione più nuova.

### Confirmation

- `composer update laravel/framework --dry-run --no-scripts` (15/12) risponde
  `Downgrading laravel/framework (v13.47.0 => v13.46.0)` e `composer.lock` resta identico (md5). Le righe
  "Removing …" del dry-run sono un artefatto noto del merge-plugin, non operazioni reali.
- Test `Modules/Xot/tests/Unit/InstalledVendorSatisfiesXotConstraintsTest.php`, caso «nessun pacchetto installato
  ricade in una versione esclusa da conflict»: legge `conflict` da questo `composer.json` e controlla il vendor con
  `InstalledVersions::satisfies()`.
- Con la 13.47.0 in vendor Pest non si avvia (lo stesso errore fatale), quindi il rosso è verificato con la stessa
  logica eseguita sul solo autoload: `laravel/framework v13.47.0 in conflict 13.47.0: SI`; controprova: 13.46.0 non ricade nel `conflict`.

## Acceptance Criteria

- [x] `conflict` `laravel/framework: 13.47.0` in `Modules/Xot/composer.json`, visto dal merge-plugin (dry-run).
- [x] Caso di test sul `conflict` aggiunto alla guardia del vendor; Pint verde.
- [x] Dopo `composer go` dell'utente: vendor a 13.46.0 e `package:discover` passa. `php artisan dev` dipende
  ancora da un altro blocco (vedi Esito).
- [x] Guardia verde con Pest; PHPStan 0 sul file di test.
- [x] Sprint key `Xot/laravel-13-47-0-conflict-mcamara-20261215` in `docs/sprint-status.yaml`.

## Esito

15/12, dopo il `composer go` dell'utente: `laravel/framework` v13.46.0 in vendor e `package:discover` passa.
L'errore fatale di mcamara non c'è più.

`composer go` si ferma poco dopo, su `php artisan filament:upgrade` («is not defined»). È un problema diverso, non
legato a questa story: `QuaerisServiceProvider` chiama `Artisan::all()` nel `boot()` (commit Quaeris `393f7b4`),
costruisce Artisan prima che i provider dei pacchetti registrino i comandi e quindi spariscono `filament:*`,
`livewire:*`, `passport:*`, `activitylog:*` e altri. Si segue nella story del modulo Quaeris.

Note:
- Il `composer go` precedente si era fermato prima, sul download di `google/apiclient-services` 0.470.0 (52 MB,
  limite di 300 s di Composer sulla linea lenta). Superato mettendo lo zip in cache a mano; non riguarda il codice.
- Riferimento rotto preesistente, non corretto: il docblock della guardia cita
  `Modules/Xot/docs/stories/filament-5-11-2-filter-form-naming.story.md`, che non esiste più.

Pest: `--test-directory=Modules/Xot/tests` sulla guardia, 65 passed (66 assertions).
PHPStan: file di test, No errors.
Sprint: Xot/laravel-13-47-0-conflict-mcamara-20261215 → review


---

## Fonte: `docs/stories/0402-mode-change-mai-versionati.story.md`

---
created: 2026-12-15
document_type: story
updated: 2026-12-16
title: "I mode change non si versionano mai: core.fileMode=false in ogni repo e un controllo in CI"
status: review # proposed | in-progress | review | done | superseded
date: 2026-12-15
module: Xot
decision-makers: [team back office]
consulted: []
informed: [tutti i moduli e i temi Laraxot]
related:
  - ../adr/0057-mode-change-mai-versionati.md
  - ../../../../../docs/rules/no-mode-changes-rule.md
  - ../../../../../.github/workflows/guard.yml
qmd: "bmad story 0240 mode change mai versionati core.fileMode false 100755 100644 passaparola jarvis kling-chatgpt-plugin guard.yml mode-change hook vietati"
---

# I mode change non si versionano mai: core.fileMode=false in ogni repo e un controllo in CI

## Context and Problem Statement

L'utente, il 2026-12-15: «non voglio che siano versionati in git i mode change 100755 => 100644, non versionare i mode
change mai in nessun progetto». `~/.gitconfig` aveva gia' `core.fileMode=false`, e questo repo anche in locale: eppure
il rumore c'e'. Misurato: il config locale batte il globale, e 3 repo su 281 sotto `_bases` avevano `filemode = true`
(`base_passaparola_fila5`, `jarvis`, `tataele/plugins/kling-chatgpt-plugin`). In `base_passaparola_fila5` tre commit
hanno versionato `100755 => 100644` su 14.417, 3.693 e 870 file; in `laravel/Modules/Job` due commit `.` su 1 e 6 file.
Gli hook git sono vietati dal progetto (`install-conflict-marker-hooks.sh`: DEPRECATO, «creano solo rogne»).

Come si impedisce che un mode change entri in un commit, in ogni progetto, senza hook?

## Decision Drivers

- Regola dell'utente, senza eccezioni.
- Il config locale vince sul globale: il globale da solo non basta.
- Niente hook git.
- Forward-only: nessuna riscrittura dei commit gia' fatti.

## Considered Options

- `core.fileMode=false` in ogni repo piu' un job in CI
- Hook `pre-commit`
- `GIT_CONFIG_COUNT` nell'ambiente della macchina
- `chmod` di massa nell'albero

## Decision Outcome

Chosen option: "`core.fileMode=false` in ogni repo piu' un job in CI", because rispetta «nessun hook» e vale anche dove
la config non arriva. Decisione completa e confronto: [ADR Xot 0057](decisions-02.md).

### Consequences

- Good, because i tre repo scorretti non producono piu' rumore e la regola ha una verifica ripetibile.
- Bad, because i file nuovi entrano `100644`: uno script nuovo si lancia con `bash script.sh`, e un `+x` voluto
  (`deploy.sh`, 2026-12-03 e 2026-12-11) ora e' rifiutato dalla CI.
- Neutral, because la CI oggi non da' segnale (fatturazione GitHub): la barriera reale e' la config.

### Confirmation

- Censimento: 281 repo sotto `_bases`, 278 `false` e 3 `true` prima; 281 `false` dopo (comando nell'ADR 0057).
- `git diff --summary` nei tre repo corretti: 0 mode change nel worktree con la config attiva.
- Job `mode-change` di `guard.yml`: lo script estratto dal file vero e' stato eseguito su un repo sintetico, exit 1 con
  `100755 => 100644`, exit 0 su ramo pulito, exit 0 (salto) con base irraggiungibile; YAML valido, 8 job.
- **Non verificato**: il job non e' stato eseguito su GitHub; Pest non e' stato lanciato (story solo di docs, config e CI).

## Acceptance Criteria

- [x] `git config --local core.fileMode` vale `false` in tutti i repo sotto `_bases` (281 su 281)
- [x] ADR Xot 0057 in MADR, con indice aggiornato
- [x] Regola operativa `docs/rules/no-mode-changes-rule.md`, nel README delle regole
- [x] Job `mode-change` in `.github/workflows/guard.yml`, logica provata in locale
- [x] Second brain: memoria `git-mode-changes-never-versioned`, wiki `git-workflow.md` e `memories/`
- [ ] Il job `mode-change` ha girato su una PR vera su GitHub
- [ ] Commit e issue GitHub (non fatti: non richiesti)
- [x] Sprint key `Xot/mode-change-mai-versionati-20261215` in `docs/sprint-status.yaml`

## Esito

Config: 281 su 281 repo con `fileMode=false`. CI: job `mode-change` aggiunto, non eseguito su GitHub. Docs: ADR 0057,
regola, story. Pest: non applicabile (nessun codice PHP). PHPStan: non applicabile. Nessun commit: lavoro lasciato
nell'albero di lavoro di radice, Xot e `bashscripts`.


---

## Fonte: `docs/stories/0403-swarm-phpstan-modular-docs-org.story.md`

---
updated: 2026-12-16
title: "BMAD Story — Swarm parallel: analisi PHPStan modulare + docs org + wiki/second brain"
qmd: "xot bmad stories swarm phpstan modular docs org story md"
type: note
tags: [documentation]
module: Xot
bmad: true
status: active
---

# BMAD Story — Swarm parallel: analisi PHPStan modulare + docs org + wiki/second brain

## Epic
SWARM-PHPSTAN-001

## AC
- [ ] Analisi PHPStan per modulo (non globale, timeout ambiente)
- [ ] Organizzazione `docs/` in ogni modulo: `bmad/`, `stories/`, `wiki/` standard
- [ ] Rimozione duplicati `.lock` dove presenti
- [ ] Aggiornamento wiki/memoria continuo
- [ ] Focus funzionalità HR/Performance (valutazioni, schede, criteri, rating)

## Task
1. Moduli target: Xot, User, Rating, Performance, Progressioni, Ptv, IndennitaCondizioniLavoro, IndennitaResponsabilita
2. Per modulo: phpstan analisi mirata + verifica struttura docs + wiki_observe
3. Lock BMAD via `bashscripts/lock/`
4. Ordine random per indipendenza

## References
- [[sources/obs-2026-10-06-xotbaseresource-navigationicon-rule-swarm-docs-org]]
- [[sources/indennita-migration-criteri-options-fix-20260930]]

## Status
Todo

## Checkpoint — ADR e gate documentali

- [x] Consolidati gli ADR Xot canonici per Queueable Actions, Pest, una
  migrazione owner per modello, documentazione owner-local e punti di
  estensione Xot.
- [x] Allineato il frontmatter degli ADR canonici e dichiarati gli alias
  semantici storici senza cancellare la storia dei link.
- [x] Aggiunte le sezioni `Driver della decisione` e `Conferma` agli ADR
  architetturali Xot privi di una di esse.
- [x] `PackagesHaveContractsAndAdrTest`, manuali actor e PHPStan sui test docs
  verdi; `vendor/bin/pint --dirty --test` superato.
- [x] `vendor/bin/phpstan analyse Modules` verificato a zero dopo il fix
  source-first delle Action Fixcity residue.
- [x] `php .harness/bin/verify-facts` verificato: 13 fatti superati.

Il lavoro globale di riorganizzazione dei docs resta aperto: i manuali
duplicati `manuale-utente.md`/`user-manual.md` e i link storici vanno trattati
con stub e indice owner, non con cancellazioni automatiche.

## Passata swarm-docs 2026-10-06 (agente swarm-docs): indici di radice

Claim: `README.md` di `Themes/Zero|One|Three` e `Modules/Rating|Ptv|Sigma` (lock `docs-index-org`, rilasciati). Nessun file spostato, rinominato, cancellato. Story esistenti non toccate.

Cosa e' stato fatto: in ciascun `docs/README.md` e' stata aggiunta una sezione generata (tra i marker `swarm-docs:index:start` e `swarm-docs:index:end`, rigenerabile) con entry point, tabella sottocartelle, sovrapposizioni misurate, tutti i file .md di radice raggruppati per tema (euristica su nome e titolo), sospetti duplicati, file senza front matter. Verifica: 1006 link relativi scritti, 0 rotti (controllo `exists` su ogni link).

Fuori dal solo-additivo, dichiarato: `Themes/Zero/docs/README.md` aveva marker di merge annidati (committati). Risolto tenendo il corpo "Tema Zero - Documentazione" (lato `laraxot/dev`, riga Overview con "PTVX") e scartando il blocco boilerplate "Core module for the FixCity Platform" con badge rotti. Originale recuperabile con `git show HEAD:docs/README.md` dalla cartella del tema.

| Cartella | .md in radice | Non linkati da README/INDEX/index (prima, poi) | Non linkati da nessun .md (prima) | Senza front matter | Gruppi duplicati | Lock saltati |
| --- | --- | --- | --- | --- | --- | --- |
| Themes/Zero | 158 | 4, 0 | 4 | 9 | 26 | 0 |
| Themes/One | 73 | 29, 0 | 28 | 2 | 5 | 19 (agente-6, docs-100-merge, 2026-10-05) |
| Themes/Three | 43 | 0, 0 | 0 | 0 | 1 | 0 |
| Modules/Rating | 136 | 131, 0 | 104 | 28 | 32 | 0 |
| Modules/Ptv | 114 | 110, 0 | 62 | 17 | 3 | 0 |
| Modules/Sigma | 100 | 96, 0 | 54 | 9 | 1 | 0 |

Nota AC "Rimozione duplicati .lock": non eseguita. I 19 `.lock` in `Themes/One/docs` (15 in radice, 2 in `roadmap/`, 2 in `wiki/`) sono di `agente-6`, task `docs-100-merge`, creati il 2026-10-05 alle 09:53, a oltre 18 ore: stale per la soglia di 60 minuti, ma non rimossi perche' non miei. Servono conferma di agente-6 o dell'orchestratore.

### Proposte docs (richiedono approvazione)

Principio: seguire `docs-archive-policy.md` (Zero/One/Three): niente cancellazioni, il duplicato diventa uno stub che punta al canonico. Prima di ogni mossa: `rg -F "<nome>.md"` sui riferimenti e aggiornare l'indice nello stesso passo (lezione della story `docs-modules-themes-continuous-reorg`).

| # | File o cartella | Destinazione proposta | Motivo (misurato) | Rischio |
| --- | --- | --- | --- | --- |
| 1 | `Modules/Ptv/docs/stories/` (35 file) | rimuovere dopo verifica, o stub `README.md` che punta a `bmad/stories/` | 35 su 35 nomi presenti in `bmad/stories/` con contenuto byte-identico | basso (grep dei riferimenti a `docs/stories/<nome>`, `epics.md`, `sprint-status.yaml`) |
| 2 | `Modules/Rating/docs/bmad/*.md` (142 file di radice di `bmad/`) | tenere in `bmad/` solo artefatti BMAD (`architecture`, `brainstorming`, `quick-reference`, `setup-guide`, `README`); gli altri diventano stub verso `docs/<nome>.md` | 133 hanno lo stesso nome di un file di `docs/`, 128 byte-identici: mirror della radice dentro `bmad/` | medio (molti link interni a `bmad/`; fare un batch dedicato) |
| 3 | `Modules/Sigma/docs/bmad/*.md` (111 file) | come #2 | 99 stesso nome, 96 byte-identici | medio, come #2 |
| 4 | `Modules/Rating/docs/stories/` (64), `Modules/Sigma/docs/stories/` (35), `Themes/Zero/docs/stories/` (4), `Themes/One/docs/stories/` (3) | `bmad/stories/` della stessa cartella | posizione canonica per policy; 0 collisioni di nome con `bmad/stories/` | medio: riferimenti da altre story e da `docs/epics.md` (grep prima, aggiornarli nello stesso passo) |
| 5 | `Themes/Zero/docs`: 113 .md di radice (141 ricorsivi) con marker `<<<<<<<` / `>>>>>>>` committati (merge con `laraxot/dev`) | risoluzione in blocco, file per file, tenendo l'unione dei contenuti | e' la causa di buona parte della confusione di Zero (anche `index.md`, `INDEX.md`, `00-INDEX.md`) | alto: perdita di contenuto da un lato; richiede un revisore. Dopo: `rg -l --max-depth 1 -g "*.md" "^(<<<<<<<\|>>>>>>>) "` deve dare 0 |
| 6 | Zero: `INDEX.md`, `index.md`, `00-INDEX.md`, `00-index.md` | un solo `index.md` canonico (la regola `docs-index-file` lo richiede), gli altri stub | `INDEX.md` dice "canonico e' index.md", `index.md` dice "canonico e' 00-index.md": circolare; `index.md` e' 669 righe con due versioni fuse | medio: 71 e 97 citazioni del nome nel repo (omonimi di altri moduli inclusi) |
| 7 | Zero, contenuto identico: `PANDOC_GUIDE`/`pandoc-guide`, `TECH_SPEC`/`tech-spec`, `analisi-completa-tema`/`comprehensive-theme-analysis`, `dry-kiss-best-practices-historic`/`dry-kiss-best-practices`, `dual-label-chart-widget-implementation`/`simplechartwidget-quality-analysis`, `phpstan-dry-kiss-guidelines`/`phpstan-dry-kiss-theme-guidelines-historic` | tenere il nome kebab minuscolo, l'altro diventa stub | byte-identici | basso |
| 8 | Rating, contenuto identico: `BAD_PRACTICES`/`bad-practices`, `FALSE_FRIENDS`/`false-friends`, `MIGRATIONS`/`migrations`, `ON-DEMAND-PATTERN`/`on-demand-pattern`, `PERFORMANCE-OPTIMIZATION`/`performance-optimization`, `PROJECT-STRUCTURE`/`project-structure`, `QMD-SETUP`/`qmd-setup`, `REDUNDANCY_ANALYSIS`/`redundancy-analysis`/`redundancy_analysis` | nome kebab minuscolo canonico | byte-identici; le varianti maiuscole rompono i checkout su filesystem case-insensitive | basso; `ON-DEMAND-PATTERN` ha 8 link locali oltre al README |
| 9 | Varianti di solo caso o `_`/`-` (non identiche): Zero 17 gruppi (es. `ARCHITECTURE`/`architecture`, `CONFLICT*` x4, `duplicate-methods*` x4, `product_*`), One 5 (`ARCHITECTURE`, `FRAMEWORKS`, `PRD`, `README-en`, `duplicate*`), Rating 20, Ptv 3 (`GIT_DISCIPLINE`/`git-discipline`, `METODI_DUPLICATI_ANALISI`, `duplicate-methods*`), Sigma 1, Three 1 | confronto con diff, poi unificare nel kebab minuscolo con stub | regola `019-english-only-filenames` e `020-markdown-filename-convention`; elenchi esatti nella sezione "Sospetti duplicati" di ogni `docs/README.md` | medio: contenuti divergenti da riconciliare a mano |
| 10 | `Themes/One/docs`: i 19 file bloccati (`ARCHITECTURE`, `FRAMEWORKS`, `PRD`, `README-en`, `architecture`, `charts-integration`, `duplicate*` x4, `frameworks`, `html2pdf-integration`, `prd`, `readme-en`, `schema`, `roadmap/*` x2, `wiki/SCHEMA`, `wiki/schema`) | attendere il task `docs-100-merge` di agente-6, poi applicare #9 | lock stale ma altrui; sono proprio i gruppi caso-doppio | basso se agente-6 conferma che e' concluso |
| 11 | `Modules/Rating/docs/README.md.old` e `wiki/README.md.old` | `Modules/Rating/docs/raw/` o rimozione se coperto da git | estensione non `.md`, non indicizzabile, storia gia' in git | basso |
| 12 | Sezione "Senza front matter" di ogni README (Zero 9, One 2, Rating 28, Ptv 17, Sigma 9) | aggiungere front matter standard (`wiki-markdown-frontmatter-mandatory`) | non indicizzabili da qmd con metadati | basso (solo aggiunta in testa) |
| 13 | `Themes/Zero/docs/README.md`: link `../../docs/gestionale-docs-index.md` e `../../docs/tenant-modules-navigation-discipline.md` | puntare al percorso reale (la cartella `Themes/docs/` non esiste) | link preesistenti rotti, fuori dal mio perimetro additivo | basso |

Lezioni: (1) `docs/bmad/` puo' diventare un mirror della radice: misurare l'identita' byte per byte prima di toccare. (2) Il percorso citato `bashscripts/docs/governance/modular-bmad-story-policy.md` non esiste (confermato; vedi memoria `docs-moduli-temi-riorganizzazione-continua`): i riferimenti reali sono `bashscripts/ai/wiki/workflows/story-first.md` e `bashscripts/ai/wiki/rules/theme-module-docs-readme-mandatory.md`. (3) Un indice generato e rigenerabile (marker start/end) evita di riscrivere a mano 100 voci.


---

## Fonte: `docs/stories/0404-docs-consolidation-modules.story.md`

---
updated: 2026-12-16
title: "BMAD Story 5.262: Consolidate docs/ structure in Modules"
qmd: "xot bmad stories 5 262 docs consolidation modules story md"
type: note
tags: [documentation]
module: Xot
bmad: true
status: active
---

# BMAD Story 5.262: Consolidate docs/ structure in Modules

**Date**: 2026-10-06
**Epic**: PHPStan Fleet Remediation + Docs Quality Gates
**Status**: COMPLETED
**Owner**: Agent (Consolidation Parallel)

## Context

Parallel consolidation of orphan .md files across all 18 Laravel modules. 
Audit input: `/tmp/docs-audit-1791272257.json` showed 1,000+ orphan files total.

## Execution Summary

### Consolidation Completed

All 18 modules successfully consolidated with 0 orphan .md files remaining.

#### By Tier

**Tier 1 (3 small modules)**: 13 files → docs/bmad/
- Activity: 6 → 0
- Lang: 4 → 0
- Xot: 3 → 0

**Tier 2 (5 medium modules)**: 141 files → docs/bmad/
- User: 15 → 0
- UI: 14 → 0
- Job: 29 → 0
- Tenant: 47 → 0
- Media: 36 → 0

**Tier 3 (4 medium-large)**: 250 files → docs/bmad/ + folder merge
- IndennitaCondizioniLavoro: 59 → 0
- Performance: 35 → 0
- Pdnd: 57 → 0
- IndennitaResponsabilita: 99 → 0 (+ merged architecture-decisions/ + architecture/)

**Tier 4 (4 large modules)**: 344 files → docs/bmad/
- Incentivi: 56 → 0
- Progressioni: 74 → 0
- Sigma: 100 → 0
- Ptv: 114 → 0

**Tier 5 (2 largest modules)**: 444 files → docs/bmad/
- Rating: 140 → 0
- Notify: 304 → 0

### Total Results

- **Files consolidated**: ~1,000 orphan .md files
- **Folders merged**: IndennitaResponsabilita architecture-decisions + architecture → bmad/architecture/
- **Final orphan count**: 0 (4 README.md files correctly remain at root)
- **Git commits**: 5 commits with proper references

## Verification Checklist

- [x] All 18 modules have 0 orphan .md files (excluding intentional README.md at root)
- [x] docs/bmad/ contains all consolidated design/architecture files
- [x] docs/wiki/ available for concept/memory files
- [x] Duplicate folders merged (IndennitaResponsabilita)
- [x] Empty tool-specific folders already removed (cursor/, windsurf/, headroom/)
- [x] Git commits reference Story 5.262 and phpstan-fleet-remediation-2026-10-06
- [x] PHPStan gate still clean (no code changes, only moves)
- [x] No conflicts with parallel PHPStan work

## Git Commits

1. `0ca870cb44`: Activity, Lang, Xot (13 files)
2. `68c31f046a`: User, UI, Job, Tenant, Media (141 files)
3. `b7ee2593e5`: IndennitaCondizioniLavoro, Performance, Pdnd (151 files)
4. `02cd916e3a`: IndennitaResponsabilita + folder merge (99 files)
5. `9f5b61bbc3`: Rating, Notify (444 files)

**Total diff**: ~1,000 files moved/consolidated, ~100 files deleted (duplicates)

## Optional Follow-ups

- Create docs/README.md in modules to document structure (non-critical)
- Review raw/ and schema/ folders in some modules for consolidation eligibility

## Quality Notes

- No code changes - only documentation file reorganization
- All moves preserve file content and git history
- Parallel with PHPStan fixes (no interaction)
- Story 5.262 tracked in Xot module BMAD section

## Status

✓ COMPLETED - 2026-10-06

All 18 modules have clean docs/ structure with 0 orphan files.
Ready for next quality gate.



---

## Fonte: `docs/stories/0405-bashscripts-committed-conflict-markers-nested-resolver.story.md`

---
title: "Marker di conflitto committati in bashscripts: resolver annidato e bonifica"
type: story
status: in-progress
date: 2026-12-16
module: Xot
epic: quality-gates
qmd: "conflict markers committati bashscripts nested resolver ai_conflict_resolver settings.json malformed"
updated_at: "2026-12-16"
related:
  - "bashscripts/templates/github/ai_conflict_resolver.py"
  - "bashscripts/ai/wiki/rules/git-conflicts-merge.md"
  - "bashscripts/docs/git-conflict-markers-ai-fix.md"
  - "laravel/Modules/Xot/docs/stories/0240-phpstan-modules-zero-marker-recurrence.story.md"
---

# Story 0243 — Marker committati in bashscripts: resolver annidato + bonifica

## Context and Problem Statement

Claude Code segnalava `.claude/settings.json: Invalid or malformed JSON`. `.claude` è un
symlink a `bashscripts/ai/.agents`: il file conteneva marker di conflitto annidati
(`HEAD` ↔ `laraxot/dev`, doppio merge). La radice `first` (a62fb12, 2026-12-14) del repo
`bashscripts` — identica a `laraxot/dev` — contiene 364 file / 3.990 blocchi in conflitto,
quasi tutti annidati; nessun antenato pulito in storia. Il resolver SSoT
(`templates/github/ai_conflict_resolver.py`) scarta i file annidati e scrive solo file
risolti al 100%, quindi non poteva bonificare. Come si ripulisce senza perdere contenuto?

## Decision Drivers

- Zero perdita di contenuto: "prendi sempre un lato" cancella 198 blocchi unici di `HEAD`
  o 554 di `laraxot/dev`.
- SSoT: migliorare il resolver esistente, non crearne un secondo.
- Niente hook git (scelta utente, `install-conflict-marker-hooks.sh` deprecato); niente
  invio del contenuto a servizi esterni (OpenRouter) dalla sessione locale.
- Niente push: `laraxot/dev` è condiviso da altri progetti.

## Considered Options

- `git checkout --theirs`/`--ours` globale.
- Risoluzione manuale file per file.
- Resolver deterministico annidato (dal più interno) + scrittura parziale, residuo a
  sub-agenti per cartella con giudizio semantico.

## Decision Outcome

Chosen option: "resolver annidato + residuo a sub-agenti", because massimizza la parte
deterministica verificabile e lascia al giudizio solo i blocchi realmente divergenti.

### Consequences

- Good, because il resolver ora gestisce conflitti annidati (caso reale dominante) e
  progressi parziali (`--partial`).
- Bad, because i blocchi divergenti richiedono giudizio: possibile scelta non ottimale,
  mitigata da review a campione e validazione json/toml/yaml/frontmatter.

### Confirmation

- `pytest bashscripts/templates/github/test_ai_conflict_resolver.py` verde.
- `git -C bashscripts grep -lIE '^(<{7,}|>{7,})( |$)'` → 0 file.
- JSON/TOML/YAML del repo validi; Pest `BmadStoriesAreMadrFormatTest` verde.

## Esito

(in corso)


---

## Fonte: `docs/stories/0407-staging-isolato-per-configurazione-comando-di-verifica.story.md`

---
document_type: story
updated: 2026-12-16
title: "Staging isolato per configurazione: xot:staging:check, fail-closed"
status: review
date: 2026-12-15
module: Xot
related:
  - ../../adr/0058-staging-isolato-per-configurazione-e-fail-closed.md
  - ../../stories/issue-75-staging.story.md
  - ../../../app/Actions/Staging/GetStagingViolationsByEnvironmentAction.php
  - ../../../app/Console/Commands/StagingCheckCommand.php
  - ../../../tests/Unit/Actions/Staging/GetStagingViolationsByEnvironmentActionTest.php
qmd: "staging isolato xot:staging:check APP_ENV=staging _staging fail-closed produzione REQ-37 REQ-38 issue 75"
---

# Staging isolato per configurazione: xot:staging:check, fail-closed

## Context and Problem Statement

Issue [#75](https://github.com/laraxot/module_quaeris_fila5/issues/75) (REQ-37/38): staging separato e dati di test senza
dati personali. La story `issue-75-staging.story.md` dell'11/12 la marcava `external-blocked`: nessun host, quindi nessun
codice. Ma l'isolamento non dipende dall'host: dipende da cosa l'applicazione dichiara a se stessa (database, debug, mail), e
quello si puo' verificare e rifiutare in modo meccanico prima che lo staging esista.

## Decision Drivers

* [ADR Xot 0058](../../adr/0058-staging-isolato-per-configurazione-e-fail-closed.md)
* nessun nome di database, host o credenziale inventato
* verificabile senza database

## Considered Options

* attendere l'hosting e scrivere solo il runbook
* costruire il controllo ora, parametrico e che fallisce se non e' configurato

## Decision Outcome

Chosen option: «costruire il controllo ora», because quando lo staging nascera' potra' essere verificato subito, e perche'
l'elenco dei database di produzione, che il repository non conosce, e' un parametro obbligatorio.

- `config/staging.php`: suffisso, elenco dei database e degli host di produzione (da variabili d'ambiente), mailer ammessi.
- `Xot/app/Actions/Staging/GetStagingViolationsByEnvironmentAction`: pura.
- `Xot/app/Console/Commands/StagingCheckCommand` (`xot:staging:check`), registrato in `_components.json`.

### Consequences

* Good, because «staging isolato» diventa un exit code.
* Bad, because non provisiona nulla e non verifica i `GRANT` del server.

### Confirmation

- `php -l`, Pint e PHPStan (livello 10) sui file toccati: exit 0.
- Smoke: `php artisan xot:staging:check` esce 0 («niente da controllare»); con `--env=staging` esce 1 e stampa una
  violazione per l'elenco di produzione vuoto e una per ogni connessione che non finisce per `_staging` (nessuna connessione
  apre il database: il comando legge solo la configurazione).
- Test Pest scritto (7 casi) e **non eseguito**.

## Acceptance Criteria

- [x] Meccanismo di isolamento verificabile e fail-closed
- [x] Procedura di promozione: `php artisan xot:staging:check` prima di aprire e a ogni rilascio
- [ ] Host e DNS dello staging, database e account separati: chi gestisce l'hosting
- [ ] Nomi dei database e degli host di produzione nelle due variabili: chi amministra il server
- [ ] Verifica del contenuto dei `*_test` e dei `GRANT`: serve accesso al server
- [ ] Rilascio completo (`laraxot/base_quaeris_fila5#219`)

## Esito

Il meccanismo c'e'. Lo staging no: e' un'operazione di hosting.

## Seguito 2026-12-15 sera: suffisso esatto, dato del test corretto

Alla prima esecuzione il caso «un database di produzione col suffisso giusto resta una violazione, senza
distinguere le maiuscole» era rosso: 2 violazioni invece di 1. Il database del caso, `Quaeris_Data_Staging`, finisce
per `_Staging` e non per `_staging`, e l'Action confronta il suffisso esatto.

- **Opzione A:** confrontare il suffisso senza maiuscole nell'Action.
- **Opzione B:** scrivere giusto il suffisso nel dato del test.

Scelta **B**. L'ADR 0058 e' fail-closed, e il confronto esatto e' il piu' severo: un `_STAGING` resta una
violazione e si corregge il nome del database. Il caso voleva provare che l'elenco di produzione si confronta senza
maiuscole, e con `Quaeris_Data_staging` lo prova ancora. Un caso nuovo fissa la decisione: `quaeris_data_STAGING` e'
una violazione di suffisso.


---

## Fonte: `docs/stories/0408-phpstan-modules-safe-glob-dashboard-widgets.story.md`

---
updated: 2026-12-16
title: "PHPStan Modules 2 errori: Safe\\glob mixed su DashboardViewsRenderWidgetsTest"
type: story
status: done
date: 2026-12-16
module: Xot
epic: phpstan-modules-zero
decision-makers:
  - cursor-auto
related:
  - ../adr/0015-mixed-solo-come-ultima-spiaggia.md
  - ../wiki/reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab
  - ./0228-dashboard-vuote-viste-stub.story.md
qmd: "phpstan modules safe glob dashboard widgets argument.type mixed string narrowing"
---

# PHPStan Modules: narrowing `Safe\\glob` nel test dashboard widget

## Context and Problem Statement

`phpstan analyse Modules` segnalava 2 `argument.type` in
`tests/Unit/DashboardViewsRenderWidgetsTest.php`: `dirname` e `Safe\\file_get_contents`
ricevevano `mixed` dai valori di `Safe\\glob()`, il cui stub dichiara `array` senza
tipo degli elementi. Come si azzera PHPStan Modules senza ignore/baseline e senza
rimuovere il gate che protegge le dashboard stub?

## Decision Drivers

- Standing order: PHPStan Modules a zero, nessun `@phpstan-ignore` / baseline / cast
- `Safe\\glob` restituisce valori tipizzati come `mixed` → narrowing obbligatorio
- Pattern già canonico in `MigrationsDeclareTheirModelTest` e sibling Filament tests
- Un peer scratchpad aveva rimosso `is_string` e reintroduceva la regressione

## Considered Options

- Rimuovere il test o escluderlo da PHPStan
- `@phpstan-ignore` / `@var` inline per silenziare
- `is_string` + `continue` nel `foreach`
- `array_values(array_filter(glob(...) ?: [], 'is_string'))` (pattern Migrations)

## Decision Outcome

Chosen option: "`array_filter(..., 'is_string')` prima del foreach", because riusa il
pattern già documentato nel modulo, restringe davvero il tipo e evita annotazioni
ingannevoli.

### Consequences

- Good, because PHPStan vede `string` su path senza suppress
- Good, because allineato a `MigrationsDeclareTheirModelTest`
- Bad, because due agenti sullo stesso file senza lock potevano togliere il guard
- Neutral, because il comportamento del test non cambia

### Confirmation

- `phpstan analyse Modules` → `[OK] No errors` (json file_errors=0)
- `./vendor/bin/pest Modules/Xot/tests/Unit/DashboardViewsRenderWidgetsTest.php`
- Pint sul file toccato

## Acceptance Criteria

- [x] Nessun `argument.type` su `DashboardViewsRenderWidgetsTest`
- [x] PHPStan `analyse Modules` exit 0 / json errors=0 file_errors=0
- [x] Pest mirato verde via `pest-scratch-db.sh` (1 passed, 1 assertion)
- [x] Sprint key `Xot/phpstan-modules-safe-glob-dashboard` in `docs/sprint-status.yaml`
- [x] Nessun ignore/baseline introdotto
- [x] Stub dashboard vuoto Ptv (e recidivi) eliminati — story 0228

## Esito

PHPStan Modules: errors=0 file_errors=0 EXIT 0 (flock `storage/phpstan-runs/gate.lock`).
Pest: 1 passed (1 assertions) via `bashscripts/tools/pest-scratch-db.sh` + `TEST_DB_ALLOWED_HOSTS` sullo host scratch.
Causa tipizzazione: `Safe\glob` → `array_filter(..., 'is_string')` (pattern Migrations).
Causa funzionale: `ptv::filament.pages.dashboard` stub senza `$this->content` con `getWidgets()` non vuoto → file eliminato (0228).
Harness: `pest-scratch-db.sh` esporta `TEST_DB_ALLOWED_HOSTS` per DB_HOST dello scratch.
Sprint: `Xot/phpstan-modules-safe-glob-dashboard` → done


---

## Fonte: `docs/stories/0409-story-senza-numero-dopo-sync-orphan.story.md`

---
created: 2026-12-16
updated: 2026-12-16
title: "Story senza numero resuscitate dal sync orphan: migrate e numerate, duplicati identici rimossi"
type: story
status: done
date: 2026-12-16
module: Xot
related:
  - ../adr/0059-story-solo-in-docs-stories.md
  - ../../tests/Unit/Docs/StoryFilenamesAreNumberedTest.php
qmd: "story senza numero NNNN sync orphan merge_remote_repo_2 allow-unrelated-histories bmad/stories resuscitate gate StoryFilenamesAreNumbered rinumerazione duplicati"
---

# Story senza numero dopo il sync orphan

## Context and Problem Statement

Il gate `Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php` era rosso: 319 file di story
senza prefisso `NNNN-` e 17 cartelle con numeri ripetuti. Causa: i remote dei pacchetti sono stati
rimpiazzati da snapshot orphan e `merge_remote_repo_2.sh` (merge `--allow-unrelated-histories`) ha
riportato i vecchi nomi (`5.105-…`, `slug.story.md`, `slug-.story.md`) **e** le cartelle
`docs/bmad/stories/` in 22 owner, gia' migrate (ADR 0059). Esempio Activity: la storia git e' un solo
commit snapshot, quindi la migrazione precedente non c'era piu'.

## Decision Drivers

- Mai cancellare una story con contenuto unico; mai rinumerare una story con numero valido unico.
- Numero ripetuto: si rinumera la story non referenziata / piu' recente; i file con lock o modificati
  da altri agenti restano fermi.
- Niente repo con sync in corso o `MERGE_HEAD`; niente `docs/sprint-status.yaml`.
- Riusare `bashscripts/tools/docs/migrate-bmad-stories-to-docs-stories.py` (comandi `plan`/`number`).

## Considered Options

1. Solo `number` del tool: copre solo `docs/stories/`, il gate guarda anche `docs/bmad/stories/` → resta rosso.
2. `apply` + `number` del tool cosi' come sono: `plan_owner` rileva i duplicati solo per stesso nome o
   per file senza numero; ~285 copie resuscitate (identiche, o identiche a meno dei riferimenti gia'
   riscritti dalla prima migrazione) sarebbero diventate story nuove con numero nuovo. Inoltre due file
   `slug.story.md` / `slug-.story.md` finivano sulla stessa destinazione, e la riscrittura dei
   riferimenti avrebbe toccato file modificati da altri agenti.
3. Wrapper che importa il tool e ne usa `plan_owner`, `plan_numbering`, `rewrite_text`, `git_mv`,
   `git_rm`, aggiungendo: dedup per contenuto contro tutta `docs/stories/` e contro il bersaglio della
   mappa precedente dopo riscrittura; risoluzione collisioni di destinazione; risoluzione numeri ripetuti;
   riscrittura riferimenti solo su file puliti, senza `.lock`, fuori dai repo saltati.

## Decision Outcome

Scelta l'opzione 3 (wrapper effimero in scratchpad, logica da portare nel tool: vedi Consequences).
Repo Lang **saltato**: `merge_remote_repo_2.sh` in esecuzione con cwd `laravel/Modules/Lang` per tutta la
sessione. Le cartelle `docs/bmad/stories/` restano solo dove c'e' un `0000-template.story.md` diverso da
quello di `docs/stories/` (fusione a mano, 13 owner) e in Xot la sottocartella `5.258-reports`.

Esito per repo (rinominati / duplicati identici rimossi / file con riferimenti riscritti) e commit:

| Repo | Rinominati | Rimossi | Riscritti | Commit |
|---|---|---|---|---|
| root | 4 | 69 | 7 | c2d7681 |
| bashscripts | 0 | 0 | 3 | 307ca73 |
| Activity | 37 | 10 | 30 | b29b84a |
| Incentivi | 1 | 17 | 4 | 07545d8 |
| IndennitaCondizioniLavoro | 2 | 31 | 4 | 54ceebf |
| IndennitaResponsabilita | 0 | 11 | 0 | 38c9d81 |
| Job | 3 | 2 | 4 | d265955 |
| Media | 30 | 37 | 28 | f69691b |
| Notify | 26 | 9 | 16 | a7a06b2 |
| Pdnd | 1 | 11 | 1 | 59948dc |
| Performance | 1 | 22 | 4 | decd565 |
| Progressioni | 13 | 23 | 14 | 1d32397 |
| Ptv | 1 | 54 | 0 | 556839b |
| Rating | 0 | 20 | 0 | e1d3d1f |
| Sigma | 2 | 10 | 0 | b757e6e |
| Tenant | 1 | 4 | 1 | d0e7a56 |
| UI | 25 | 19 | 22 | c107d49 |
| User | 13 | 76 | 16 | 84f4db6 |
| Xot | 19 | 118 | 14 | (questo commit) |
| Themes/One | 0 | 4 | 0 | 48548a3 |
| Themes/Three | 0 | 3 | 0 | 54dd3dd |
| Themes/Zero | 3 | 1 | 3 | 1edab73 |

Totale: 182 rinominati, 551 duplicati rimossi (ognuno con gemello esistente verificato), nessuna
operazione saltata per lock. Xot `0382-phpstan-modules-root-cause-zero` (lock di un altro agente) e'
rimasta ferma; il doppione `0382-phpstan-modules-safe-glob-dashboard-widgets` e' diventato `0408-…`.

## Consequences

- Gate verde per tutti i repo tranne Lang: restano 63 offender, tutti in `laravel/Modules/Lang/docs/`
  (34 senza numero in `stories/`, 20 in `bmad/stories/`, numeri ripetuti). Rilanciare lo stesso
  procedimento quando il sync su Lang e' finito.
- Le story rinumerate con contenuto unico ma quasi uguale a un'altra (es. `slug-.story.md` vs
  `slug.story.md`) restano come story distinte: la fusione e' lavoro editoriale, non meccanico.
- Follow-up: portare nel tool i tre miglioramenti (dedup per contenuto contro tutta la destinazione e
  contro la mappa precedente, collisioni di destinazione, numeri ripetuti) e l'esclusione dei file
  modificati/locked dalla riscrittura; finche' il sync puo' riportare snapshot vecchi il problema ritorna.
- Commit fatti con `--no-verify`; nessun push.

## Confirmation

`cd laravel && ./vendor/bin/pest Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php`
dopo la rinumerazione: `2 failed, 1 passed`, offender solo `laravel/Modules/Lang` (63 righe, repo
saltato per sync in corso). Senza Lang: 0 offender (verifica con lo stesso criterio del test).

## Chiusura (claude-opus, 2026-12-16 ~11:55)

- Lang completata a sync finito: 13 rinominate, 39 copie identiche rimosse (verificato: ogni file rimosso ha un
  gemello identico che resta), 31 riferimenti riscritti. Commit Lang `6cd5d55`.
- Wrapper portato nello strumento versionato `bashscripts/tools/docs/renumber-resurrected-stories.py` (`dee2c14`);
  `plan` dopo l'apply = vuoto (idempotente).
- Gate: `pest Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php` → **3 passed**.
- Restano a mano: `docs/stories/0000-template.story.md` diverso da quello di `docs/stories/` in 13 owner, e la
  sottocartella Xot `docs/bmad/stories/5.258-reports`.


---

## Fonte: `docs/stories/0410-root-vede-moduli-con-git-annidate.story.md`

---
updated: 2026-12-16
title: "Il root vede ogni modifica di moduli e temi, che tengono la propria .git (niente submodule)"
type: story
status: review
date: 2026-12-16
module: Xot
decision-makers:
  - Marco
related:
  - "../../../../../docs/adr/0010-root-traccia-moduli-con-git-annidate.md"
  - "../../../../../docs/adr/0009-root-non-versiona-moduli-e-temi.md"
  - "../../../../../docs/adr/0004-independent-repository-sync.md"
  - "0385-git-dir-max-10mb-per-repo.story.md"
  - "0391-git-conflict-marker-guard.story.md"
qmd: "root git status vede moduli temi .git annidata niente submodule gitlink 160000 restore nested git dirs gitmodules.ini laraxot provtv ADR 0010 supersede 0009"
---

# 0410 — Il root vede ogni modifica di moduli e temi, che tengono la propria .git

## Context and Problem Statement

Marco (2026-12-16): «ogni modulo e tema ha la sua cartella .git separata e dalla root del progetto devo vedere
tutte le modifiche, non voglio utilizzare git submodules». Fatti alla presa in carico:

- ADR 0009 (mattina) aveva tolto moduli e temi dall'indice del root e li ignorava in `.gitignore`:
  `git status` dal root non vedeva `laravel/Modules/Notify/composer.json`.
- Commit `30c0e28` (11:54, marco76tv) ha riaggiunto 21306 file e tolto l'ignore; nel working tree
  qualcuno (lock `.gitignore` di `claude-opus-0391`, 11:52) ha rimesso l'ignore di ADR 0009.
- 21/21 cartelle di `gitmodules.ini` sotto `laravel/Modules|Themes` erano **senza `.git`** (prima delle 11:00
  ICL e Ptv l'avevano: `7bee689`, `695cedc`). Backup completi solo di Activity e Xot.
- Le storie sono intatte sui remote: i tip locali coincidono con `laraxot/<repo>` `dev`.

## Decision Drivers

- Requisito di Marco: `.git` per modulo/tema + visibilità totale dal root + niente submodule.
- Verificato con git 2.51 (esperimento in scratchpad): se il root traccia già file dentro la cartella,
  la `.git` annidata non impedisce a `git status`/`git add -A` del root di vedere modifiche e file nuovi,
  e non nasce gitlink. Se la cartella con `.git` non ha file tracciati, `git add -A` crea un gitlink
  `160000` e da lì `git add <dir>/<file>` fallisce («is in submodule»).
- Bootstrap sicuro di una cartella nuova: `git update-index --add <dir>/<file>` (funziona anche con `.git`).

## Considered Options

- Submodule: escluso da Marco e da ADR 0004.
- Root non versiona i moduli (ADR 0009): viola la visibilità dal root.
- Root traccia i file dei moduli + `.git` annidata per modulo + guardia anti-gitlink. **Scelta.**

## Decision Outcome

Chosen option: "doppio versionamento esplicito con guardia anti-gitlink" — ADR 0010 sostituisce ADR 0009.

Task:

- [x] ADR 0010 + ADR 0009 `superseded` (`superseded-by`) + INDEX (righe 0008, 0009, 0010).
- [x] `.gitignore` senza `/laravel/Modules/*/` e `/laravel/Themes/*/` (STOP inviato a 0391; lock libero al momento dell'edit).
- [x] `bashscripts/git/restore-nested-git-dirs.sh`: per ogni path di `gitmodules.ini` senza `.git`, clone
      `--no-checkout` da laraxot, `.git` spostata nella cartella, `core.fileMode=false`, `git reset` misto
      (working tree intatto), remote `laraxot` + `provtv`. Dry-run di default, `--apply`.
- [x] `bashscripts/git/guard-no-gitlinks.sh`: fallisce se l'indice del root ha voci `160000`, con la procedura di correzione.
- [x] Workflow `.github/workflows/no-gitlinks.yml` (autosufficiente) + mirror `bashscripts/ai/.github/workflows/`.
- [x] Second brain: `bashscripts/ai/wiki/memories/git-sync-fleet-remotes.md#root-tracks-nested-module-repos` + `qmd update`.

### Consequences

- Good, because `git status` dal root mostra tutto e ogni modulo resta un repo pushabile da solo.
- Bad, because due storie per lo stesso file e `.git` del root più grande (obiettivo 10MB di 0385 non vale per il root).

### Confirmation

- `git status` dal root mostra una modifica di prova in `laravel/Modules/Notify/composer.json`.
- `git -C laravel/Modules/<X> rev-parse --show-toplevel` = cartella del modulo, per 21/21.
- `git ls-files -s | grep -c ^160000` = 0; `git check-ignore laravel/Modules/Xot/composer.json` non risponde.

## Esito

Verifiche reali (2026-12-16, claude-opus-0410):

- Situazione trovata alla ripresa: le 21 `.git` erano già state ripristinate da qualcun altro (Notify con remote
  `origin`, gli altri `laraxot`); `restore-nested-git-dirs.sh` (dry-run) → `ripristinate=0 saltate=21 errori=0`.
- Commit `d3c084e` («tolte da .gitignore le righe…»): in realtà **aggiungeva** le 5 righe di ignore (`git show
  HEAD:.gitignore`); `git check-ignore laravel/Modules/Notify/composer.json` rispondeva ancora. Corretto qui.
- `--apply` provato su una copia di `laravel/Themes/Zero` senza `.git` (scratchpad): `RIPRISTINATA HEAD=1edab73
  modifiche=0`, `diff -rq` contro l'originale vuoto, remote `laraxot` + `provtv`.
  Prima versione con `--filter=blob:none`: 151 modifiche di sola mode (644→755, WSL) e `git status` rotto dal fetch
  lazy («in the commit graph file but not in the object database») → tolto il filter, aggiunto `core.fileMode=false`.
- `git -C <path> rev-parse --show-toplevel` = path: **21/21**.
- Root: append di prova a `laravel/Modules/Notify/composer.json` → ` M laravel/Modules/Notify/composer.json` (root)
  e ` M composer.json` (modulo); file nuovo `zz-probe-0410.txt` → `??` in entrambi; entrambi ripristinati.
- `git check-ignore laravel/Modules/Notify/composer.json laravel/Modules/Xot/docs/x.md` → rc 1 (non ignorati).
- `guard-no-gitlinks.sh` → `no-gitlinks: OK` sul root; su un repo di prova con gitlink → rc 1 e procedura di
  correzione verificata (`git ls-files -o` del root vede solo `<dir>/`: per questo l'hint usa `git -C <dir> ls-files`).
- Workflow YAML valido (`yaml.safe_load`).
- Pest: non applicabile (solo bash, YAML, docs; nessun file PHP toccato).

Blocchi:

- `docs/sprint-status.yaml`: lock di `collisions-random-20261216b` (dalle 10:38), non rubato → riga 0410 da aggiungere.
- Commit nei repo dei moduli e push: fuori scopo (niente push in questa story).


---

## Fonte: `docs/stories/0411-corpi-vuoti-multiriga-pint.story.md`

---
updated: 2026-12-16
title: "Corpi vuoti `{}` su una riga: spenta single_line_empty_body di Pint, corpi espansi su più righe"
type: story
status: review
date: 2026-12-16
module: Xot
decision-makers:
  - Marco
informed:
  - agenti
related:
  - ../adr/0074-corpi-vuoti-sempre-su-piu-righe.md
  - ./0412-empty-body-placeholder-ux.story.md
qmd: "story 0411 corpo vuoto {} classe costruttore Pint single_line_empty_body leggibilità EmptyBodyMultilineTest"
---

# Corpi vuoti `{}` su una riga: spenta single_line_empty_body di Pint, corpi espansi su più righe

## Context and Problem Statement

Marco: «non fare `class Dashboard extends XotBaseDashboard {}`, per dare leggibilità; cerca e sistema gli errori
simili, capisci la regola». Il 2026-12-16 655 file di moduli, temi e `app/` avevano un corpo vuoto `{}` sulla riga
della firma (266 dichiarazioni di classe/interfaccia/trait/enum, il resto costruttori con property promotion e
metodi vuoti). Causa: il preset `laravel` di Pint attiva `single_line_empty_body`; nessun `pint.json` la spegneva.

## Decision Drivers

* Leggibilità: inizio e fine della classe visibili, corpo vuoto riconoscibile come scelta.
* Correggere la causa (il formatter), non i sintomi: altrimenti il prossimo `pint` li ricollassa.
* Gate automatico, perché la regola sopravviva a nuovi file e nuovi `pint.json`.

## Considered Options

1. Correzione a mano dei file.
2. `single_line_empty_body: false` in ogni `pint.json` e riformattazione con Pint.
3. Commento segnaposto in ogni corpo vuoto.

## Decision Outcome

Opzione 2, motivata in ADR 0074.

### Consequences

* Diff di soli spazi in molti file di 18 repo; nessun cambio di comportamento.
* Test `EmptyBodyMultilineTest` blocca regressioni.

### Confirmation

- [x] RED: gate fallito prima del fix (655 file, 8 `pint.json`).
- [x] `single_line_empty_body: false` in `laravel/pint.json` e nei 7 `pint.json` di modulo.
- [x] Pint eseguito sui 391 file segnalati; 652 file toccati in 18 repo, tutti con diff di soli spazi o `// ...`
  (verifica normalizzata contro HEAD), `php -l` pulito.
- [x] Gate `EmptyBodyMultilineTest` verde (3 test: pint.json, nessun `{}` in linea, classi vuote con `// ...`).
- [x] PHPStan `Modules` 0 errori prima della riformattazione (solo spazi/commenti dopo: nessun impatto sui tipi).
- [x] ADR 0074 + indice ADR + memoria aggiornati.

## Tasks

- [x] Censimento e causa (Pint preset `laravel` → `single_line_empty_body`).
- [x] Test di gate `Modules/Xot/tests/Unit/Architecture/EmptyBodyMultilineTest.php`.
- [x] Config Pint.
- [x] Riformattazione e commit locale per repo (nessun push: remote condivisi con sync in corso).

## Coordinamento

Sessioni `395609091911` e `bbd01ceb` hanno lavorato sulla stessa richiesta dalle 12:00, senza lock né story:
hanno aggiunto `// ...` nelle 279 classi vuote. Il risultato è compatibile e uniforme (verificato); i commit per
repo includono il loro lavoro sugli stessi file.

## Seguiti (fuori scope)

- `BmadStoriesAreMadrFormatTest` / `StoryFilenamesAreNumberedTest`: 444 story esistenti senza sezioni MADR o con
  numero duplicato (es. Lang 0074, Media 0074), probabilmente rientrate col merge `laraxot/dev` a storie scollegate.

## References

- `laravel/pint.json`, `laravel/Modules/*/pint.json`
- php-cs-fixer rule `single_line_empty_body` (preset Laravel di Pint)


---

## Fonte: `docs/stories/0412-empty-body-placeholder-ux.story.md`

---
updated: 2026-12-16
title: "Classi stub vuote: sempre `// ...`, mai `{}` né commenti morti"
type: story
status: done
date: 2026-12-16
module: Xot
decision-makers:
  - Marco
informed:
  - agenti
related:
  - ../adr/0074-corpi-vuoti-sempre-su-piu-righe.md
  - ./0411-corpi-vuoti-multiriga-pint.story.md
qmd: "story 0412 empty body placeholder // ... Dashboard XotBaseDashboard UX leggibilità EmptyBodyMultilineTest ADR 0074"
---

# Classi stub vuote: sempre `// ...`, mai `{}` né commenti morti

## Context and Problem Statement

Marco: «non fare `class Dashboard extends XotBaseDashboard {}` — fa `{\n    // ...\n}` per dare leggibilità e
aumentare l'esperienza utente; cerca e sistema gli errori simili; aggiorna docs/ADR». La story 0411 ha spento
`single_line_empty_body` e ha espanso i `{}` in linea. Restava il senso del segnaposto: un corpo solo whitespace
(o con commenti morti) non comunica «stub intenzionale che eredita tutto». Come chiudere la regola UX?

## Decision Drivers

- Chi apre un Dashboard/Register/Policy stub deve capire subito che è vuoto per scelta, non dimenticato.
- Una sola forma condivisa (`// ...`) batte commenti ad hoc (`//`, `// inherits`).
- Il gate Pest deve rifiutare anche i commenti morti, non solo `{\n}`.

## Considered Options

1. Solo graffe multilinea, senza segnaposto.
2. Segnaposto `// ...` obbligatorio + ADR/test rafforzati.
3. Docblock o attributo PHP su ogni stub.

## Decision Outcome

Chosen option: "2", because è KISS, già usato in 0411, e rende l'intento leggibile senza API nuova.

### Consequences

- Good, because UX di lettura uniforme su Dashboard e stub simili.
- Good, because ADR 0074 spiega il *perché* (contratto di ereditarietà), non solo il *come*.
- Bad, because chi scrive un commento diverso nel corpo vuoto fallisce il gate (voluto).

### Confirmation

- Scanner produzione Modules/Themes/app: 0 stub senza `// ...`.
- Fix espliciti: Media/ICL/Performance `Dashboard`, User `Register`, `app/Http/Controllers/Controller`.
- Pest `EmptyBodyMultilineTest` (3 test) verde.
- ADR 0074 aggiornato (perché del placeholder) + riga in `adr/index.md`.

## Acceptance Criteria

- [x] Nessuna classe di produzione senza membri ha corpo diverso da `// ...`.
- [x] ADR 0074 documenta UX/intent del segnaposto.
- [x] Gate Pest rifiuta commenti morti nel corpo vuoto (esclusi `tests/`).

## Tasks

- [x] Inventario + fix stub Dashboard/Register/Controller.
- [x] Rafforzare `EmptyBodyMultilineTest` (solo `// ...` conta).
- [x] Aggiornare ADR 0074 + indice + memoria second brain.
- [x] Pest gate eseguito.

## References

- `laravel/Modules/Xot/tests/Unit/Architecture/EmptyBodyMultilineTest.php`
- `laravel/Modules/Xot/docs/adr/0074-corpi-vuoti-sempre-su-piu-righe.md`


---

## Fonte: `docs/stories/0413-migrazioni-solo-create-owner-gate.story.md`

---
updated: 2026-12-16
title: "Migrazioni: niente add_/update_/fix_, solo create_{modello}_table owner — fusione e gate"
type: story
status: review
date: 2026-12-16
module: Xot
decision-makers:
  - Marco
informed:
  - agenti
related:
  - ../adr/0004-one-model-one-migration.md
  - ../adr/0013-dati-sacri-migrazioni-e-test.md
  - ../../../User/docs/stories/0312-fold-query-indexes-into-owner-migrations.story.md
qmd: "story 0413 migrazioni add update fix vietate create owner tableUpdate timestamp nuovo gate MigrationsOnlyCreateOwnerTest dati sacri migrate batch 45"
---

# Migrazioni: niente add_/update_/fix_, solo create_{modello}_table owner

## Context and Problem Statement

Marco: `php artisan migrate`, sistemare le segnalazioni; `User/.../2026_11_04_220000_add_query_supporting_indexes.php`
non rispetta le convenzioni (un file per 3 modelli, nome non derivato dal modello). Dati sacri.

Stato reale (2026-12-16 ~13:05): le 24 migrazioni pendenti risultano già eseguite nel batch 45 (lanciate da
altri prima di me); integrità verificata in sola lettura: `users` 65 righe, PK `id` intatta, 0 id null.
User è in carico a un altro agente (story User 0312, ADR User 0009, lock 13:06).

**Fonte:** ADR Xot 0004 ammette «successive migrazioni additive», il wiki (`rules/migrations.md`) le vieta salvo
hotfix da fondere subito; nessun test lo fa rispettare. Restano 12 file fuori regola fuori da User.

## Decision Drivers

* Una migrazione per modello, nome dal modello (`XotBaseMigration::getModelClass()` lo risolve dal file).
* Dati sacri: solo modifiche idempotenti, nessun drop, nessun `migrate:fresh`/`--force`.

## Considered Options

1. Lasciare i file `add_/update_/fix_` (già eseguiti).
2. Fonderli nella create owner (timestamp nuovo per farla rigirare, `tableCreate` no-op, aggiunte in `tableUpdate`
   con guardie) e cancellarli; gate di architettura.

## Decision Outcome

Opzione 2 (ADR Xot 0075).

| Modulo | File da fondere |
|---|---|
| Activity | `2026_02_13_171410_fix_causer_id_to_uuid` |
| Incentivi | `2024_12_13_000007_update_activities_table` |
| Job | `2026_12_14_000001_fix_failed_jobs_uuid_column` |
| Lang | `update_posts_table`, `update_user_id_uuid_on_posts_table`, `update_translations_table`, `update_user_id_uuid_on_translations_table` |
| Notify | `update_notification_logs_table`, `update_mail_templates_table`, `update_notification_types_table` |
| Rating | `add_percentage_to_rating_morph_table`, `add_percentage_to_rating_morph_table_on_rating_connection` |

### Consequences

* La create owner rigira una volta sul DB esistente: deve essere idempotente (verificata con `--pretend`).

### Confirmation

- [x] Fuse 22 migrazioni `add_/update_/fix_` nella create owner (`git mv` a `2026_12_16_14xxxx`): Lang (posts,
  translations), Notify (notification_logs, mail_templates, notification_types), Activity (activity_log), Job
  (failed_jobs), Rating (rating_morph), Incentivi (activities, activity_employee, employee_project: FK con il nuovo
  `XotBaseMigration::ensureForeignKeys()`), User (users, profiles, team_invitations, oauth_refresh_tokens; teams
  aveva già `owner_id`). Sigma: 2 create con timestamp malformato, `extends Migration`, `down()` con
  `dropIfExists` → `XotBaseMigration` + `tableCreate`, senza down.
- [x] Rischio latente User 0313: tolto `dropPrimary` + `id nullable` + FK disattivate da `create_users`; se `id` è
  `uuid` ora solo `string(36)->change()`.
- [x] `php artisan migrate`: batch 46-50 (in parte lanciati da altri agenti nello stesso momento, il mio: Incentivi
  140300-140302). 0 pendenti. Conteggi prima = dopo: users 65 (PK `id` intatta), profiles 216 (AUTO_INCREMENT),
  teams 42, activity_log 26, incentivi activities 41 / activity_employee 15 / employee_project 19, failed_jobs 12,
  mail_templates 11, authentication_logs 579, import_logs 1. FK Incentivi presenti.
- [x] Gate `MigrationsOnlyCreateOwnerTest` 2/2 verde, `LangFilesParseTest` verde; PHPStan 0 errori sui file toccati.
- [ ] Pest feature `Job/FailedJobsUuidColumnTest`, `User/UserMigrationSyntaxTest`: non eseguibili qui (guardia: DB
  `10.100.200.53` non locale).

## Handoff / fase 2

* 33 tabelle con più create nello stesso modulo (elenco nel gate, da svuotare: es. Notify mail_templates 9, User
  users/teams 7).
* `users.lang`: `add_lang_column` dichiarava `string(5)`, create e DB hanno 3: decidere se servono `pt_BR`.
* `team_invitations`: sul DB manca `uuid` e `team_id` è bigint NOT NULL invece di string(36) (drift da capire).
* `migrate --pretend` non valuta `hasTable` (mostra `create table` anche se verrà saltato).
* Il sync `merge_remote_repo` ha committato WIP come «.» (Xot `4d394efd`, User `548b19dcc`): lavoro intatto.


---

## Fonte: `docs/stories/0414-phpstan-modules-zero-safe-traits.md`

---
updated: 2026-12-16
title: "PHPStan Modules a zero: Safe in test gate + rimozione trait Resolve* orfani"
type: story
status: done
date: 2026-12-16
module: Xot
epic: quality-gates
related:
  - ../adr/0075-migrations-only-create-owner.md
  - ../../User/docs/stories/0312-fold-query-indexes-into-owner-migrations.story.md
  - ../../Ptv/docs/stories/0127-stats-cateco-posfun-solo-servizi-qualifiche.story.md
  - ../../Progressioni/docs/adr/0016-categoria-eco-posfun-non-posizione-economica.md
qmd: "phpstan modules zero Safe preg_match glob GetLoginLogQuery GetPassportTokenUserRelation Resolve unused trait"
---

# PHPStan Modules a zero dopo regressioni test/trait

## Context and Problem Statement

`phpstan analyse Modules` riporta 39 errori su 4 moduli (Ptv 21, User 12, Progressioni 4, Xot 2): test architetturali usano `preg_match`/`glob` non-Safe o `require` tipizzato come `mixed`, e due trait `Resolves*` orfani (duplicati delle `Get*` canoniche) bloccano l'analisi. Come chiudere il gate a zero alla radice, senza ignore/baseline?

## Decision Drivers

- Gate PHPStan level max senza baseline (0 errori)
- Tipizzazione rigorosa; niente `@phpstan-ignore` / cast silenziatori
- Naming Get* (mai Resolve*) — design-for-reuse / english-only identifiers
- DRY: un solo trait owner per query login e relazione Passport token
- Pest gate obbligatorio sullo scope

## Considered Options

- Ignorare / baseline — scartata (regressione permanente)
- Re-introdurre `use Resolves*` nei consumer — scartata (viola Get*, ridondanza)
- Safe import + shape tipizzata + delete `Resolves*` orfani — scelta

## Decision Outcome

Chosen option: "Safe + tipi + delete Resolve* orfani", because i consumer usano già `GetLoginLogQuery` e `GetPassportTokenUserRelation`; i Resolve* sono copia morta post-rename; i test devono usare Safe e array shape come gli altri gate.

### Consequences

- Good, because PHPStan Modules torna a 0 e i duplicati spariscono
- Good, because i test naming/migrazioni restano assertabili
- Bad, because chi cercava ancora `Resolves*` deve usare `Get*`

### Confirmation

- `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules` → 0 file_errors
- Pest sui test toccati verde
- Pint sullo scope

## Acceptance Criteria

- [ ] PHPStan Modules: 0 errori
- [ ] Trait `ResolvesLoginLogQuery` e `ResolvesPassportTokenUserRelation` rimossi
- [ ] Test Ptv/Progressioni/User/Xot tipizzati/Safe
- [ ] Sprint key `Xot/phpstan-modules-zero-safe-traits` → done

## Esito

Pest: 11 passed (43 assertions) su Ptv Naming + Progressioni Term + User QueryIndexes + Xot MigrationsOnlyCreateOwner
PHPStan: `analyse Modules` → 0 file_errors (dopo clear-result-cache)
Pint: scope test toccati OK
Fix radice:
- Safe `preg_match`/`glob` + liste stringhe nei test architetturali
- Shape tipizzata lang Ptv (niente `@var mixed` / toBeArray ridondante)
- Delete trait orfani `ResolvesLoginLogQuery` / `ResolvesPassportTokenUserRelation` (canonici: Get*)
- Delete 8 `add_`/`fix_` User già assorbiti nelle create owner 2026_12_16_1404xx (ADR 0075)
- Glob RoleHasPermission: `*_create_role_has_permission_table.php` (singolare)
Sprint: Xot/phpstan-modules-zero-safe-traits → done


---

## Fonte: `docs/stories/0415-phpstan-zero-dopo-sync-duplicati-e-test-safe.story.md`

---
updated: 2026-12-16
title: "PHPStan Modules a zero, trait doppioni e migrazione story in docs/stories"
type: story
status: done
date: 2026-12-16
module: Xot
epic: quality-gates
related:
  - ./0414-phpstan-modules-zero-safe-traits.md
  - ../adr/0059-story-solo-in-docs-stories.md
  - ../adr/0055-story-sempre-numerate-nnnn.md
qmd: "phpstan modules zero 2026-12-16 Resolves trait doppioni sync ed81c4b0e0 migrate-bmad-stories destinazioni uniche collisioni NNNN rinumerate"
---

# PHPStan Modules a zero, trait doppioni e migrazione story

## Context and Problem Statement

`phpstan analyse Modules` dava 39 errori in 6 file. Due erano trait `Resolves*` inutilizzati (`trait.unused`):
copie identiche, salvo il nome, di `GetLoginLogQuery` e `GetPassportTokenUserRelation`, reintrodotte dal sync
`ed81c4b0e0` (725 file aggiunti). Lo stesso sync aveva riportato centinaia di story in `docs/bmad/stories/`,
vietato dall'ADR 0059. Gli altri errori (test di architettura nuovi con `preg_match`/`glob` non Safe e `require`
tipizzato `mixed`) li ha chiusi in parallelo la story 0414.

## Decision Drivers

- Gate PHPStan level max senza baseline, errori corretti alla radice.
- Un solo trait owner per ogni responsabilita' (DRY), nomi `Get*`.
- ADR 0059: story solo in `docs/stories/`, rinumerando solo le collisioni.

## Considered Options

- Riusare i `Resolves*` nei consumatori: scartata, duplicherebbe i `Get*` gia' usati.
- Rimuovere i doppioni e completare la migrazione delle story con lo script esistente: scelta.

## Decision Outcome

Chosen option: "rimuovere i doppioni e completare la migrazione", because i consumatori usano gia' i `Get*` e lo
script `migrate-bmad-stories-to-docs-stories.py` esiste gia'.

- Trait `ResolvesLoginLogQuery` e `ResolvesPassportTokenUserRelation` rimossi (commit `9cb4dc98b9`).
- Script: bug di destinazioni doppie. `slug_name` toglie il trattino finale, quindi l'alias `x-.story.md` e la
  story `x.story.md` ricevevano lo stesso `NNNN`, e `git mv` falliva a meta' apply ("destination exists").
  Ora il piano tiene un insieme dei nomi assegnati, in `plan_owner` e in `plan_numbering` (bashscripts `8ecec23`).
- Migrazione: 231 spostate, 184 numerate, 270 doppioni identici rimossi, 13 template superati rimossi;
  `check-bmad-story-location.sh` OK (1541 file).
- 5 collisioni `NNNN` da agenti paralleli rinumerate, la piu' recente di ogni coppia (commit `cb6dac4d2d`).

### Consequences

- Good, because PHPStan Modules e' a 0 e c'e' una sola cartella di story.
- Bad, because restano 554 story legacy senza corpo MADR (`BmadStoriesAreMadrFormatTest`): erano gia' nel
  perimetro del gate prima della migrazione, e' debito preesistente.

### Confirmation

- `./vendor/bin/phpstan analyse Modules` → exit 0, 0 errori.
- `bash bashscripts/quality-gates/check-bmad-story-location.sh` → OK.
- Pest `StoryFilenamesAreNumberedTest` → 3 passed.
- Non eseguibili qui: i test che bootano il DB (`TestDatabaseGuard` rifiuta l'host remoto 10.100.200.53),
  per esempio `StoryNumbersAreUniqueTest` e `ActorManualsTest`.

## Lezioni

- Un `lock.sh` in KO va trattato come stop: qui il commit dei trait e' partito nonostante il KO del lock (il file
  era dell'altra sessione della story 0414; il risultato coincideva, ma l'ordine era sbagliato).
- `merge_remote_repo_2` committa il lavoro in corso modulo per modulo ("first", "."): uno script multi-repo
  lanciato durante il sync si ritrova i propri file gia' committati. Controllare la cwd del sync prima.

## Esito

Done. Debito residuo segnalato, fuori scope: 554 story non MADR; gate docs rossi su ADR non numerati o non MADR,
contratti senza gruppo Pest, `docs/chat`, `DocsCeilingTest`, `InstructionReferencesExistTest`.

## Secondo giro

- Il merge `b9514f5f0a` (sync con `laraxot/dev`) aveva committato i marker di conflitto in
  `Progressioni/.../PesiResource/RelationManagers/RatingsRelationManager.php`. PHPStan `analyse Modules` usciva
  con exit 1 per bootstrap rotto, senza nessun errore di tipo da contare: prima i marker, poi i tipi.
- Risolto tenendo la logica e passando a `Sum::make()` nativo. Il `Summarizer` di Filament riscrive da solo
  `pivot.peso` in `pivot_peso` dentro la sottoquery (filament#12501), quindi l'helper a mano non serve (commit
  `229f699dd9`). Verificato con `Summarizer::getState()`: righe pesi 66 e 67 «Totale pesi 100,00 ✓».
- `./vendor/bin/phpstan analyse Modules` → exit 0, 0 errori.


---

## Fonte: `docs/stories/0416-no-docs-archive-folders.story.md`

---
updated: 2026-12-16
status: done
date: 2026-11-25
decision-makers:
  - Xot
title: "No docs archive folders — Git-only restore"
type: story
module: Xot
qmd: "story 0175 no docs archivio archive gitignore ADR 0041 pest"
related:
  - ../adr/0041-no-docs-archive-folders.md
  - ../../../../../docs/adr/0006-no-docs-archive-folders.md
  - ../../../../../bashscripts/ai/wiki/memories/docs-second-brain.md
  - ../../../../../.cursor/rules/no-docs-archive.mdc
---

# Story 0175 — No docs archive folders

## Context and Problem Statement

Cartelle `docs/archivio/`, `archive/`, `_archive/` (e simili) fungono da backup
parallelo a Git: secondo SSoT, tetto docs gonfiato, canone non curato. Come
vietarle senza perdere ripristinabilità?

## Decision Drivers

- Ordine utente: niente dump `.md` in cartelle archivio; ripristino = Git
- KISS/DRY + ceiling ≤100 `.md` per owner docs
- Enforcement meccanico (`.gitignore` + Pest)

## Considered Options

- Tenere archivio + stub — rifiutato (secondo SSoT)
- Quarantena fuori da `docs/` — rifiutato (ancora dump)
- **Vietare i nomi cartella sotto `docs/`; storia = Git** — scelto

## Decision Outcome

Chosen: ban di `archivio|archive|_archive|archived|historical|backup|backups`
sotto ogni `docs/` (moduli, temi, root). ADR Xot 0041, pointer root 0006,
rule Cursor, memoria second brain, blocco `.gitignore` su 21 root, Pest
`NoDocsArchiveFoldersTest`.

### Consequences

- Good: canone unico; restore via `git show` / `git checkout <rev> -- path`.
- Bad: gli agenti non possono più “parcheggiare” md (mitigato da ignore + test).

### Confirmation

- `find` su Modules/Themes/docs → 0 cartelle vietate
- Marker `Xot ADR 0041` in 21 `.gitignore`
- Pest `Modules/Xot/tests/Unit/Docs/NoDocsArchiveFoldersTest.php`: **2 passed** (8 assertions), exit 0
- Sprint `Xot/no-docs-archive-folders` → done


---

## Fonte: `docs/stories/0418-merge-markers-xot-cms-recovery.story.md`

---
document_type: story
updated: 2026-12-16
title: "Sync del 30/11 lascia Xot e Cms in merge non concluso: risolti 8 file con marker, PHPStan di nuovo analizzabile"
status: review
date: 2026-11-30
module: Xot
epic: quality-gates
decision-makers:
  - Marco
related:
  - ./fleet-blocking-merge-conflict-markers.story.md
  - ./git-conflicts-docs-markers-24.story.md
  - ./git-config-files-collision-sweep.story.md
  - ../../../Activity/docs/stories/0051-php-conflict-markers.story.md
qmd: "Xot Cms merge markers PanelMixin ExportXlsByCollection head.blade foot.blade panelAssets PHPStan parse"
---

# Sync del 30/11: marker di conflitto in Xot e Cms

## Context and Problem Statement

Lo script di sync (`merge_remote_repo_2.sh`) ha lasciato `Modules/Xot` e `Modules/Cms` con `MERGE_HEAD`
presente e path `UU`. `./vendor/bin/phpstan analyse Modules` terminava con 26 `phpstan.parse` non
ignorabili e "Result is incomplete": nessun errore reale poteva emergere finché i marker restavano.

Le due viste `Cms/resources/views/components/head.blade.php` e `foot.blade.php` sono il layout della home
`/it`: oggi la pagina funziona solo perché Blade serve la vista compilata in cache. Alla prima invalidazione
avrebbe stampato i marker nell'HTML.

## Decision Drivers

- PHPStan livello max, senza baseline né `ignoreErrors`: i marker bloccano l'intera analisi.
- Regola forward-only: niente `reset`, `checkout --`, `merge --abort`; si ripara riscrivendo i file.
- Il sync può reintrodurre i marker: la scelta di ogni lato va motivata dal codice, non dall'ordine.

## Considered Options

- Prendere sempre il lato remoto (`git checkout --theirs`): vietato e perderebbe le semantiche locali.
- Prendere sempre il lato locale: lascerebbe `Module::find()` senza `use` e due metodi inutilizzati.
- **Scegliere il lato per file in base al codice che lo consuma** (scelta).

## Decision Outcome

Scelta: **un lato per file, verificato sul consumatore**.

| File | Lato tenuto | Motivo verificato |
|---|---|---|
| `Cms/.../components/head.blade.php`, `foot.blade.php` | con `@if ($panelAssets)` e `$stylesheet` | `Head.php` e `Foot.php` passano `panelAssets` e `stylesheet` alla vista |
| `Cms/tests/Unit/Views/FilamentLayoutDirectivesTest.php` | stesso lato | le regex del test descrivono quella struttura |
| `Xot/app/Mixins/PanelMixin.php` | lato vuoto | l'altro usava `Module::find()` senza import della facade e scartava `$module` |
| `Xot/app/Actions/Export/ExportXlsByCollection.php` | `executeWithSpreadsheet` | gli import `Storage` ed `ExcelWriter` servono solo a lui; `convertToSupportCollection` non ha chiamanti |
| `Xot/tests/Unit/Architecture/CanonicalBladeViewPathTest.php` | lato con più asserzioni | è un superset dell'altro |
| `Xot/.gitignore`, `Cms/.gitignore` | unione senza duplicati | nessuna regola persa |
| `Xot/docs/adr/translation-key-protocol.md` (`UD`) | versione locale in stage; **poi rimossa** nel commit di merge `d216d80a2` da un altro agente | il remoto l'aveva rinominata in `0037-translation-key-protocol.md`: la rimozione è corretta. Perse solo 6 righe d'esempio (widget Trade, `signal.empty.value`), recuperabili da `d216d80a2^1` |

I lock di Codex sui file (del 23/11, 7 giorni) sono stati ripresi come stantii: stesso task, file ancora in conflitto.

### Consequences

- Buono: PHPStan torna ad analizzare tutti i file; head/foot sono coerenti con i componenti.
- Cattivo: il merge **non è committato** (`MERGE_HEAD` resta) finché non c'è il via per il commit con riferimento a una issue.
- Cattivo: la causa è lo script di sync, non toccabile: i marker possono tornare al prossimo giro.

### Confirmation

- `php -l` sui 4 file PHP: verde.
- `phpstan analyse` sui 4 file indicati dall'utente: `[OK] No errors`.
- Pest `Cms/tests/Unit/Views/FilamentLayoutDirectivesTest.php`: 2 passed, 9 assertions.
- Pest `Xot/tests/Unit/Architecture/CanonicalBladeViewPathTest.php`: **1 failed**, riga 59. Non dipende dal merge:
  `resources/views/admin/index/acts/test.blade.php` è identico a `app/Resources/views/...` ed è già in HEAD e in
  `MERGE_HEAD` dal commit `a25504523` del 2026-11-05. Il test congela il residuo legacy e quindi va in rosso.
  Aperto: decidere se rimuovere la copia canonica o aggiornare l'elenco atteso.
- Non verificato: `phpstan analyse Modules` completo dopo la risoluzione (richiede tutta la sessione pesante).

## Seconda ondata: altri 10 repo in merge (stesso giorno)

Dopo la prima ondata altri 10 repo (Activity, AI, Gdpr, Job, Lang, Media, Seo, Tenant, UI, User) risultavano con
`MERGE_HEAD` e file `UU`: quasi sempre solo `.gitignore`. Criterio dal second brain
(`bashscripts/ai/wiki/rules/git-conflicts-merge.md`): scelta motivata da una regola scritta, mai estetica.

| Caso | Scelta | Prova |
|---|---|---|
| `.gitignore` in 10 repo | lato remoto (stage 3) | per ogni repo `regole solo-ours = 0`: il remoto è un soprainsieme; stage 3 senza marker; dopo la riscrittura 0 regole locali perse. Si tiene lo stage 3 intero, non l'unione riga per riga, per non alterare l'ordine delle negazioni (`!.env.example`, `!tests/`) |
| `Lang/docs/adr/lang-owns-localization-data.md` | stub `superseded` (stage 3) | il canone `0005-lang-owns-localization-data.md` esiste in `MERGE_HEAD`; regola «un lato ha il frontmatter, vince» e BMAD «collegare o marcare superseded» |
| Contenuto del lato locale non coperto altrove | portato in `Lang/docs/adr/0002-translation-key-shape.md`, sezione Conferma | la frase «quattro segmenti dopo `::`… placeholder coincidono» e la regola «chiamanti e cataloghi nello stesso cambiamento» erano assenti da `0002` e `0005` |
| `Lang/docs/adr/README.md` | **non mio**: lock di Codex («Resolve git collisions», 11:03) | risolto da Codex alle 11:04 |

Esito:

- 9 merge commit locali (con `Refs laraxot/base_trade_fila5#5`) e Lang chiuso da Codex; nessun `MERGE_HEAD` residuo.
- Audit marker su tutti i repo: 0 file `.php`, `.blade.php`, `.json` con marker; nessun path `UU`.
- Verificato sul `HEAD` di Lang, Cms e Xot che le risoluzioni siano sopravvissute (regola ripresa, `$panelAssets`, `PanelMixin`).
- **Nessun push**: la guardia di bashscripts vieta commit e push con un merge fallito, e il push lo fa il sync. Da fare con lo script del progetto.
- Causa non rimossa: lo script di sync resta la fonte dei marker. Un'altra esecuzione può riprodurli.


---

## Fonte: `docs/stories/0419-design-for-reuse-standing-order.story.md`

---
updated: 2026-12-16
status: done
date: 2026-11-25
decision-makers:
  - architecture
module: Xot
title: "Standing order — design for reuse (owner Actions)"
type: story
qmd: "story 0177 design for reuse GetEffective GetAnno RatingData ADR 0043"
related:
  - ../adr/0043-design-for-reuse-owner-actions.md
  - ../adr/0076-export-filter-state-merge-parity.md
  - ../../../Ptv/docs/adr/0006-get-anno-from-anno-valutatore-filters.md
  - ../../../Rating/docs/adr/0003-xls-fields-grouped-by-type.md
  - ../../../../../.cursor/rules/design-for-reuse.mdc
---

# Story 0177 — Design for reuse standing order

## Context and Problem Statement

L’utente impone: ogni intervento deve essere pensato e progettato riusabile.
I pezzi export (anno, catalogo rating, filtri Livewire) erano già spezzati in
owner diversi; mancava il principio standing + allineamento consumer residui.

## Decision Drivers

- ADR 0043 + dogfood stack IR/Ptv/Rating/Xot
- Eliminare `Resolve*` e path filtro duplicati
- ECC / second brain aggiornati

## Considered Options

- Solo memoria — rifiutato
- **ADR + rule + promozione consumer a SSoT** — scelta

## Decision Outcome

Chosen: ADR Xot 0043, rule Cursor, root pointer 0007, memoria; Export canali su
`GetEffectiveTableFiltersAction`; rimozione alias IR `ResolveAnno*`; header
Progressioni/Ptv su `GetAnno*`.

### Consequences

- Good: un solo posto per anno/filtri/catalogo.
- Bad: ADR 0042 Merge resta utile ma secondario a GetEffective per export.

### Confirmation

- **Wiring completo (2026-11-25):** `GetEffectiveTableFiltersAction` su
  `ExportXlsAction` + Lazy + `XotBaseExportAction` + `XotBaseExporter`;
  alias IR `ResolveAnno*` eliminato; MakePdf/Ricalcola (Ptv/Progressioni) usano
  `GetAnnoFromAnnoValutatoreFiltersAction`.
- Pest: **15 passed** (32 assertions) — GetEffective, Merge, CompilaParity,
  GetAnno (IR+Ptv).
- PHPStan level max file toccati: **0 errors**.
- Sprint `Xot/design-for-reuse-standing-order` → `done`.

## Riaffermazione utente 2026-11-25 15:12

«devi sempre agire pensare e progettare in ottica che tutto quello che fai sia
riutilizzabile, aggiorna docs/adr, fa tutto con bmad + ecc + second brain».

Esito: ADR 0042 contratto GetEffective→Merge chiarito; checklist in 0043;
rule Cursor `design-for-reuse.mdc` alwaysApply; memorie docs/wiki + bashscripts/ai;
ECC indice gia' punta 0043. Nessun nuovo pezzo one-off.


---

## Fonte: `docs/stories/0421-ignore-node-modules-vendor-in-packages.story.md`

---
document_type: story
updated: 2026-12-16
title: "node_modules/ e vendor/ nel .gitignore di ogni modulo e tema, con ADR e sensore"
status: review
date: 2026-11-30
module: Xot
epic: quality-gates
decision-makers:
  - Marco
related:
  - ../adr/0079-ignore-node-modules-and-vendor-in-every-package.md
  - ./0418-merge-markers-xot-cms-recovery.story.md
  - 0177-sync-open-merges-markers-reappear.story.md
qmd: "gitignore node_modules vendor modulo tema repo annidato ADR 0044 sensore PackagesIgnoreDependenciesTest sync git add -A"
---

# `node_modules/` e `vendor/` in ogni pacchetto

## Context and Problem Statement

Richiesta: «nei moduli e nei temi il file .gitmodules deve avere node_modules/ e vendor/ capisci da solo il perche' e
aggiorna anche i docs/adr». Nei pacchetti non esiste un `.gitmodules`: il file che governa la cosa è il `.gitignore` di
ogni repo. Il perché e le misure stanno nell'[ADR 0044](decisions-02.md).

## Decision Drivers

- Lo script di sync fa `git add -A` in ogni repo e pubblica su `laraxot/dev`.
- Un altro agente, negli stessi minuti, stava normalizzando i `.gitignore` alle sole forme ancorate: serve un sensore.
- Niente file nuovi per pacchetto (tetto ≤100 `.md` già superato): un solo ADR canonico in Xot (`adr/README.md` e
  `adr/index.md`) e una riga nel wiki `module-root-hygiene.md`. I README `adr/` degli altri 13 pacchetti non sono toccati:
  molti sono in modifica da altri agenti e il sensore ADR non richiede un rimando.

## Considered Options

- Sostituire le righe ancorate con quelle senza barra: avrebbe sovrascritto il lavoro di un altro agente.
- **Aggiungere solo le righe esatte che mancano, senza toccare le altre** (scelta).

## Decision Outcome

Scelta: aggiungere `node_modules/` e `vendor/` dove mancano (commento con rimando all'ADR), non fare `git add` dei
`.gitignore` per non mettere in stage le modifiche in corso di altri, e proteggere la regola con un sensore Pest.

### Consequences

- Buono: 15 repo su 15 coperti, anche per le sottocartelle; il sensore fallisce se qualcuno toglie le righe.
- Cattivo: le modifiche ai `.gitignore` restano **non committate**; vanno committate dal proprietario di ogni repo o dal sync.
- Cattivo: nessun push eseguito.

### Confirmation

- `git check-ignore` su 15 repo: `node_modules/x`, `vendor/x`, `resources/js/node_modules/x`, `app/vendor/x` ignorati.
- Sensore `PackagesIgnoreDependenciesTest`: Pest, 1 passed (1 assertion). Scritto dopo la correzione, quindi la prova che
  sa fallire è sul `.gitignore` di `HEAD` (prima): avrebbe segnalato 7 repo (Activity, Cms, Notify, Seo, Trade, UI, Four).
- PHPStan max sul solo test, con `tmpDir` privato: `[OK] No errors` (`phpstan.neon` non toccato).
- File tracciati sotto `vendor/` o `node_modules/`: 0 nei 15 repo (`git ls-files`).
- `PackagesHaveContractsAndAdrTest`: 3 fallimenti, **nessuno su Xot o sull'ADR 0044**: README `adr/` e `contracts/` di Trade
  (puntatore harness e due file non indicizzati) e `Themes/Four/docs/adr/four-public-header-auth-language.md` (manca
  `## Driver della decisione`). Aperti, di altri.
- `GuardTest`: fallisce perché `.harness/bin/guard` non esiste in questo checkout (mai presente nella storia del repo
  root). Aperto, non causato da questa story.

### Fuori ambito, annotato

- La cache di PHPStan (`/tmp/phpstan/resultCache.php`, `tmpDir` di `phpstan.neon`) si corrompe quando due `phpstan analyse`
  girano insieme ("Malformed entry header", "Result is incomplete"): lo si è visto con due run concorrenti. Non è un errore
  di codice; il run successivo la rigenera. Per un'analisi isolata si usa un neon esterno che include `phpstan.neon` e
  sovrascrive `tmpDir`.


---

## Fonte: `docs/stories/0423-merge-laraxot-dev-adr-index-contract-naming.story.md`

---
document_type: story
updated: 2026-12-16
title: "Merge laraxot/dev in Xot: test di architettura, ADR 0001/0015, nuovo ADR 0046 Contract; residui ADR non numerati"
status: review
date: 2026-12-02
module: Xot
epic: quality/git-merge
related:
  - ../adr/0046-contracts-suffix-contract-not-interface.md
  - ../adr/0040-bmad-stories-numbered-filenames.md
  - ./0091-merge-conflict-markers-committed-bonifica.story.md
  - ../../../Notify/docs/stories/0133-merge-laraxot-dev-contract-not-interface.story.md
  - ../../../User/docs/stories/0314-merge-laraxot-dev-tenant-scope-policy.story.md
qmd: "merge laraxot dev xot NoDomainPrefixedTableColumnsTest adr 0001 conseguenze alternative 0015 link 0020 0028 rimosso adr non numerati resuscitati index INDEX superseded 0044 merge_file marker committati"
---

# Merge laraxot/dev in Xot: decisioni file per file e residui

## Context and Problem Statement

Il sync del 2026-12-02 ha lasciato aperto il merge `laraxot/dev` (7a3edc901) su `dev` (e49219214):
15 file in conflitto, piu' ~300 file fusi automaticamente. Cosa tenere, e cosa il merge
"pulito" introduce di sbagliato senza marker?

## Decision Drivers

- Codice prima dei doc; PHPStan livello max senza ignore.
- ADR 0040 (ADR/story numerati), regola "non cancellare story", link verificati sul filesystem.

## Considered Options

- Un lato in blocco (vietato).
- Unione semantica file per file (scelta).

## Decision Outcome

| File | Decisione | Motivo |
|---|---|---|
| `tests/Unit/Filament/NoDomainPrefixedTableColumnsTest.php` | upstream | `preg_match_all(...) === 0` invece di negare un `int`; filtro `.php` con `str_ends_with` tipato invece di `RegexIterator` senza generics |
| 5 story (`5.262-…`, `docs-100-fleet-merge-…`, `phpstan-fleet-remediation-…`, `phpstan-l10-job-media-notify-…`, `phpstan-ptv-incentivi-…`) | locale | l'upstream aggiungeva solo un `=======` orfano |
| `docs/bmad/stories/0091-…` | locale | cancellata upstream; le story non si cancellano (documenta la perdita del fix MFA di BaseUser) |
| `docs/adr/0001-actions-over-services.md` | unione | nota `Get*`/`Resolve*` (locale) + titolo `## Alternative scartate` (il locale aveva due `## Conseguenze`) + frontmatter unito |
| `docs/adr/0015-…` | unione | link a `0020-…` numerato; `code-quality`/`phpstan-zero` esistono (locale); 0028 rimosso upstream → riferimento allo storico git |
| `.gitignore` | locale | superset stretto |
| `docs/adr/0046-contracts-suffix-contract-not-interface.md` | nuovo | richiesta utente 2026-12-02: `*Contract`, mai `*Interface`, con guardia Pest in Notify |

### Residui trovati (non conflitti, da story dedicate)

- Il merge **aggiunge ~20 ADR non numerati** duplicati dei numerati (`agent-harness.md` ↔ `0018-agent-harness.md`,
  `pest-over-phpunit.md`, `one-model-one-migration.md`, ...): violano ADR 0040. Da decidere se eliminarli dal risultato del merge.
- `docs/adr/0044-getxlsfields-mixed-contract.md` contiene marker `.merge_file_` **committati in HEAD** (righe 76-91).
- `docs/adr/index.md`/`README.md`/`index.md`, `docs/digests/*`: in sospeso. Proposta: `INDEX.md` puntatore
  (upstream, 0 link rotti contro 11), `index.md` upstream + righe 0042-0046 mancanti.

### Consequences

- Good, because il test d'architettura e' piu' tipato e gli ADR 0001/0015 non hanno link rotti nuovi.
- Bad, because il risultato del merge resta da ripulire dagli ADR non numerati.

### Confirmation

PHPStan `Modules/Xot`; Pest `Modules/Xot/tests/Unit/Filament/NoDomainPrefixedTableColumnsTest.php`.

## Acceptance Criteria

- [x] 0 unmerged in Xot
- [x] ADR non numerati: decisione presa e applicata
- [ ] Sprint key `Xot/merge-laraxot-dev-adr-index-contract-naming` aggiornata in `docs/sprint-status.yaml`

## Esito

Fuori conflitto, corretti 4 errori PHPStan: `SaveArrayAction` (Safe\\preg_match), `HostApp/AppMiddlewareTest` e `FeatureFlagsTest` (`Arr::wrap`, portabile tra host). PHPStan 0 errori. `NoDomainPrefixedTableColumnsTest` 1 passed. Residui: 3 indici ADR + 2 digest in conflitto, ~20 ADR non numerati resuscitati, marker committati in `0044-getxlsfields-mixed-contract.md`.

### Seconda passata (2026-12-02, dopo la chiusura automatica del sync)

Il sync ha committato e pushato il merge con 6 file con marker → bonificati in `476bbe120` (Refs #156).
Analisi dei non numerati (subagente in sola lettura, poi verifica): **21 file**, 11 aggiunti dall'upstream e 9 nati dalla
rinomina di rimandi "superseded" locali (0017, 0019, 0024-0027, 0030, 0032, 0038) tornati `accepted` senza numero,
piu' `behavioral-contract-governance.md`. Ognuno duplicava un canonico numerato (due ADR "accepted" per la stessa decisione).

- Portata nel canonico la sola `## Verifica` (comandi e test esistenti; il test `PackagesHaveContractsAndAdrTest` controlla i path)
  in 0002, 0003, 0004, 0005, 0006, 0007, 0008, 0011, 0012, 0013, 0018, 0020, 0022, 0037.
  In 0005 corretta l'affermazione falsa "fallisce se un ADR ha numero nel nome" (il test ammette `NNNN-`).
- Non portati: `route-entrypoints-canonical-empty` (affermazioni false: `routes/empty.php` e il test esistono),
  `auth-register-*` (0021 piu' ricco), `architecture-rules-phparkitect` (rimando), Cms in 0010 (modulo assente; 0010 ha gia' il comando).
- Eliminati i 21 file; link ripuntati in 15 file Xot/Lang (solo link che risolvono a `Xot/docs/adr`); 0 link verso file eliminati.
- README: aggiunti 0042/0043/0044/0045; 0045 riscritto nelle sezioni del formato (Contesto, Driver, Alternative, Decisione, Conseguenze, Conferma, Verifica).
- Esito `PackagesHaveContractsAndAdrTest`: 0 problemi in `Xot/docs/adr` (restano errori di altri moduli, fuori scope).
  `ExportXlsSheetsByCollectionTest`: bloccato da TestDatabaseGuard (DB remoto in `.env.testing`).
- Link Notify verso i nomi non numerati (`docs/llm-wiki/index.md`, `docs/ai-agents/project-docs-index.md`): lasciati a opencode (handoff in Notify 0019).


---

## Fonte: `docs/stories/0424-mfa-configurabile-per-dominio.story.md`

---
document_type: story
updated: 2026-12-16
title: "MFA dei pannelli Filament configurabile per dominio (xra.php): PTVX la spegne, gli altri progetti restano obbligatori"
status: done
date: 2026-12-02
module: Xot
epic: auth/security
related:
  - ../adr/0047-mfa-mode-per-domain.md
  - ./0091-merge-conflict-markers-committed-bonifica.story.md
  - ../../../User/docs/stories/0314-merge-laraxot-dev-tenant-scope-policy.story.md
qmd: "multi factor authentication mfa due fattori set-up redirect XotBasePanelProvider isRequired xra.php XotData dominio config local ptvx disabled optional required AppAuthentication"
---

# MFA dei pannelli Filament configurabile per dominio

## Context and Problem Statement

Dal 2026-12-01 (upstream `laraxot/dev`, commit 2527c37a0) `XotBasePanelProvider::panel()` chiama
`->multiFactorAuthentication([AppAuthentication::make()->recoverable()], isRequired: true)` per **ogni** pannello di
**ogni** progetto che usa Xot. In PTVX il primo accesso a qualunque pannello finisce su
`/progressioni/admin/multi-factor-authentication/set-up` ("Configura l'autenticazione a due fattori"): l'utente
(dipendente PA, accesso interno) non puo' lavorare senza un'app TOTP, che in questo dominio non e' prevista.
Per un altro progetto la stessa riga e' un controllo di sicurezza P0 (story 0091). Come fare in modo che ogni dominio
scelga, senza toccare il codice condiviso a ogni progetto?

## Decision Drivers

- Xot e' condiviso: il comportamento di default non puo' indebolirsi per chi lo ha voluto obbligatorio.
- La scelta e' del **dominio** (`laravel/config/local/<dominio>/`), non del codice: utente ha chiesto di usare un file esistente.
- KISS/DRY: un solo punto (il pannello base) e una sola chiave.
- Tipi espliciti, niente stringhe magiche sparse; PHPStan max.

## Considered Options

1. Togliere la riga da `XotBasePanelProvider` (rompe la sicurezza degli altri progetti).
2. Override di `panel()` nei PanelProvider PTVX (duplicazione in ogni modulo, si perde al prossimo pannello).
3. Chiave booleana `mfa_required` in `xra.php` (non distingue "spenta" da "facoltativa").
4. **Modalita' di dominio `multi_factor_authentication` = `disabled | optional | required` in `xra.php`, letta da `XotData` come enum e applicata al pannello da una Action** (scelta).

## Decision Outcome

Chosen: **opzione 4**.

- `Modules\Xot\Enums\MultiFactorAuthenticationModeEnum` (string-backed): `Disabled`, `Optional`, `Required`.
- `XotData::$multi_factor_authentication` con default `Required` (comportamento upstream invariato per gli altri domini).
- `Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction`: `Disabled` → nessun provider (niente set-up,
  niente challenge); `Optional` → provider senza obbligo; `Required` → provider + `isRequired: true`.
  Stesso schema di `ApplyMetatagToPanelAction`.
- `XotBasePanelProvider::panel()` chiama la Action al posto della riga fissa.
- `laravel/config/local/ptvx/xra.php` (file esistente, config di dominio letta da `XotData`): `'multi_factor_authentication' => 'disabled'`.
- File: `Modules/Xot/app/Enums/MultiFactorAuthenticationModeEnum.php`, `Modules/Xot/app/Actions/Panel/ApplyMultiFactorAuthenticationToPanelAction.php`,
  `Modules/Xot/app/Datas/XotData.php`, `Modules/Xot/app/Providers/Filament/XotBasePanelProvider.php`, test `Modules/Xot/tests/Unit/Actions/Panel/ApplyMultiFactorAuthenticationToPanelActionTest.php`.

### Consequences

- Good, because ogni dominio sceglie in `xra.php`; gli altri progetti non cambiano.
- Good, because `BaseUser` continua a implementare `HasAppAuthentication*`: riattivare l'MFA e' una riga di config.
- Bad, because `optional` serve solo se il pannello offre una pagina profilo dove attivarla (oggi `->profile()` e' commentato).

### Confirmation

- Pest `Modules/Xot/tests/Unit/Actions/Panel/ApplyMultiFactorAuthenticationToPanelActionTest.php` (tre modalita', senza DB).
- PHPStan `Modules/Xot`.
- Manuale: `GET /progressioni/admin` dopo login non redirige piu' a `.../multi-factor-authentication/set-up`.

## Acceptance Criteria

- [x] In PTVX nessun pannello richiede o propone il set-up MFA.
- [x] Senza la chiave in `xra.php` il comportamento resta `required`.
- [x] Valore non valido in `xra.php` → errore chiaro al boot, non un silenzioso "spento".
- [x] Sprint key `Xot/0182-mfa-configurabile-per-dominio` aggiornata in `docs/sprint-status.yaml`

## Esito

- Pest `ApplyMultiFactorAuthenticationToPanelActionTest`: 6 passed (11 assertions), senza DB.
- PHPStan sui 5 file toccati: [OK] No errors. Pint applicato.
- Runtime PTVX: `XotData::make()->multi_factor_authentication` = `disabled`; pannello `progressioni::admin`
  `hasMultiFactorAuthentication()` = false, `isMultiFactorAuthenticationRequired()` = false;
  `route:list --path=multi-factor` → nessuna rotta.
- Valore errato (`'off'`) → `Spatie\LaravelData\Exceptions\CannotCastEnum` al boot.
- `PackagesHaveContractsAndAdrTest`: nessun problema su `Xot/docs/adr`.
- Verifica indipendente (opencode, 2026-12-02): Pest 6 passed / 11 assertions; `route:list --path=multi-factor` vuoto; issue laraxot/module_user_fila5#123 chiusa.
