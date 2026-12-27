# product-stories-02

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/stories/0183-sync-unrelated-histories-repair.story.md`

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
| lane-lang-ui (24/11 ~16:40 UTC) | `Modules/Lang/app/**`, `Modules/UI/app/**` (+ `Job/JobResource`, `Gdpr/HasGdpr` nello stesso giro) | **fatto.** Marker azzerati in `app/`: Lang 12, UI 9, Job 1, Gdpr 1. Strategia: empty-HEAD→blob pulito `ORIG_HEAD`/`laraxot/dev` (non il solo frammento theirs, che tronca il file); Gdpr docblock → `@see HasGdprTraitTest`. Feature tenute: `SaveTransAction`, blocchi UI (`GetAllBlocksAction` / `GetLocalizedBlockDataAction`). Nessun `require Xot/routes/empty.php`. `php -l` OK su tutti. |
| lane-notify-media (24/11 ~16:40 UTC) | `Modules/Notify/app/**`, `Modules/Media/app/**` | **fatto.** Marker azzerati in `app/`: Notify 9, Media 7. Stessa strategia blob pulito. Feature tenute: Mailjet (`CreateMailjetTransportAction`), S3/CloudFront (`TestCloudFrontConnectionAction`, `S3Test`). Nessun `empty.php`. `php -l` OK su tutti. |
| claude (quarto coordinatore, 24/11 17:10 UTC, sessione `analyse Modules`) | `Modules/Xot/app/Models/Policies/Concerns/RequiresOperationalPermissions.php`; `Modules/Notify/tests/Unit/**` e `Notify/docs/parcheggio/tests/**` | **Dipendenze allineate**: `composer update -W` reale, 0 rimozioni; Excel `^4.0` deciso con la storia; exit 255 = `post-autoload-dump` su app con `use` duplicato in User `EmailVerificationController`, lock e vendor gia' scritti. **`trait.unused`, evidenze a due metodi (`rg -P` + `/bin/grep`, 24/11 17:07):** `RequiresOperationalPermissions` ha 32 consumatori in Roosko e un test locale che la usa, l'ADR `module-admin-role-policy-bypass` la nomina: **non parcheggiare**, ripristinata live con ignore motivato (nell'HEAD di Xot c'era gia' un ignore dentro un blocco con marker, stessa direzione). `HasCustomRelations` (quaeris 2, workorder 1) e `HasCommonScopes` (workorder 1) cablate dalla lane in `XotBaseModel`/`NotificationTemplate`: giusto, e la `scopeActive` inline di `NotificationTemplate` e' identica a quella del trait, va tolta. `HasSchemalessAttributes`: nessun consumer di produzione, solo fixture di test in 9 progetti e un probe in workorder, quindi la regola 42 (riferimenti zero) non e' soddisfatta: decide la lane. Notify: tolti i dummy e i test delle tre trait parcheggiate (`tests/Unit/Traits/*`, un test case in `NotifyCoverage100RemainingTest` e uno in `NotifyHighestMissCoverageTest`) con un `rm` unico, fuori regola 42: i quattro file sono ora in `Notify/docs/parcheggio/tests/Unit/Traits/*.zero_used` (sha1 uguale al blob di HEAD), i due test case solo in `git show HEAD:`. **Alla lane Notify:** aggiungere queste righe alla tabella `.zero_used` del README parcheggio (non l'ho toccato: caldo e con marker nel front matter). La copia parcheggiata di `RequiresOperationalPermissions` ora e' ridondante. |
| claude (terzo coordinatore, seguito delle 16:30 UTC) | misura, prompt `bashscripts/docs/prompts/37-phpstan.md` e `59-conflitti-git.md` (sezione "Dopo un resolver automatico"); nessuna scrittura su codice | **Quarta occorrenza: confermata dal boot di PHPStan.** Alle 16:13 `analyse Modules/Geo` e' morto in 5 s con `Application bootstrap failed ... unexpected token "<<"` (stack da `XotBaseServiceProvider::register`): marker nel `HEAD` di Activity (`ActivityServiceProvider.php`), Gdpr (`HasGdpr.php`), 26 file PHP di Lang e poi 10 di Media, committati da `merge_remote_repo_2.sh laraxot` (terminale dell'utente, pts/1). La sync di questo progetto e' finita alle 16:22:09 e in quel momento i file PHP/JSON/neon con marker erano **0** (`rg -P` e `grep -E`, controprova positiva riuscita). La sync del progetto gemello `base_laravelpizza_fila5` gira ancora e spinge sugli stessi remoti: lo zero vale al momento della misura. **Run 16:22:31-16:22:49, ambiente di default:** exit 1 (letto dal mio file `.exit`), JSON valido con `totals.file_errors` = 86 e `errors` = 0, stderr senza `severe`/`incomplete`. Sono 85 in Geo (`HasCoordinatePicker` ripetuto per 9 classi, `HasAddresses` e `GeographicalScopes` nel contesto dei fixture: `missingType.iterableValue` 64, `missingType.generics` 11, `argument.type` 10) e 1 in Activity (`tests/fixtures/CanPaginateHarness.php:63`, `property.notFound` su `$defaultPerPageOption`): 13 posizioni distinte. `->group('<ID>-INV-n')`: 34 occorrenze nei 59 file del backup, 0 mancanti. Alle 16:24:17, a run finita, un altro scrittore ha riscritto in 10 ms `CanPaginateHarness.php`, `HasCoordinatePicker.php` e 4 fixture Geo (`*TestModel`, `*PhpstanProbe`): sono i punti della run, quindi **li lascio a lui** (lane-cms-geo-notify) e rimisuro con una run dietro il gate a file fermi da 120 s. Aperto per l'utente: le 7 sonde `*PhpstanProbe*`/`GeoPhpstanProbeModel` di Geo tornano dai merge (docs `no-phpstan-probe-policy.md`: tolte 27/07 e 24/09) e cancellarle riporta `trait.unused` su `HasAddresses`, `GeographicalScopes`, `SushiToJsons`, `HasPlaceTrait` (nessun utente reale): decidere insieme se eliminare anche i trait morti. `HandlesCoordinatesProbe` NON e' una sonda PHPStan (host dei metodi protetti per `HandlesCoordinatesTest`): tenerla. |
| claude (quinto coordinatore, 24/11 ~17:35, sessione `analyse Modules`, a sync finita) | **S1** `Modules/User/lang/**` (27 `array.duplicateKey` + `passport_stats.php` con `return` doppio); **S2** `Xot/app/Datas/MetatagData.php:515`, `Xot/app/Filament/Resources/Pages/XotBaseListRecords.php:112`, `Xot/app/Filament/Widgets/XotBaseSchemaWidget.php:92`, `Xot/app/Models/Traits/RelationX.php:115`; **S3** `UI/app/Traits/TableLayoutTrait.php` (`trait.unused`) | in corso, un subagente per slice, scope disgiunti, gate mtime 120 s. **Baseline 17:31, ambiente di default:** 36 errori in 19 file (User 28, Xot 7, UI 1; `array.duplicateKey` 27, `assign.overwritten` 5, `deadCode.unreachable` 3, `trait.unused` 1), zero `phpstan.parse`, nessuno dei 19 file toccato nei 5 minuti prima del run. Ultimo commit pulito del root: `dd46996a4` (0 marker PHP; `SYNC_BASE` per questo albero). Ho riparato i due `return new class` doppi delle migrazioni User (`fix_profiles_id_autoincrement`, `create_users_table` 2026_11_17); gli altri 8 file con parse error li avevano gia' sistemati i lane. **Aperto, non toccato:** (1) `User/database/migrations` ha 7 `create_users_table` che il base pulito non aveva (2024_01_01_00000{1,2,6,7}, 2026_02_13_17213{5,6}, 2026_11_12_120000): risuscitati dalla sync, violano "una tabella una migrazione", da guardare uno per uno; (2) `User/lang/it/attach_role.php`: l'unione ha tenuto chiavi segnaposto (`placeholder`/`description` uguali al nome della chiave, `icon`, `navigation` in inglese) che il codice non usa (`AttachRoleAction.php:32,34,43,44` legge solo 4 chiavi) e che `en` non ha; il base `dd46996a4` e' la versione curata, 11 chiavi come `en`; (3) manca `User/lang/de/attach_role.php`. |
| claude (quinto coordinatore, 24/11 19:25, `analyse Modules`, dopo l'uscita del sync) | **Claim attuale:** i 7 test con marker in `UI/tests/` (`Arch/debt.php`, `Unit/GetUserDataActionTest`, `UiGapCloser100Test`, `UiHighestMissCoverageTest`, `Unit/Models/{Component,Theme,Asset}ModelTest`). Lascio ai loro claim: `.gitignore` e JS di User (lane-markers-non-php), docs di User/UI/Notify/Media/Lang (lane-markers-non-php, lane-nested-markers, lane-docs-audit). | **Esito dello swarm da 8 lane (18:00-19:00).** `analyse Modules` = 0 errori, exit 0 (17:53 e di nuovo 19:17, con il sync fermo). Il sync ha **ri-fuso e squashato** Notify (18:04), UI (18:27), User (18:28), Lang (19:05) e fatto `git push -u laraxot HEAD:dev`: il lavoro sui marker di quei moduli e' stato riscritto (User 0 -> 1.407, Notify 2.919 -> 1.247 -> 41, UI -> 134). La storia dei moduli e' ora di 1-4 commit: **le uniche copie sono i backup in scratchpad**. Reggono e verificati: Cms 0, Geo 0, Job/AI/Meetup/Rating/Themes 0. Regressioni senza marker corrette: Tenant `GetEnteDataAction`/`EnteData` (`Safe\preg_replace` tornato indietro, ora `Str::of()->replaceMatches`), Xot `InitialsAvatarProvider`; parcheggiati 14 file in Job e 5 in Xot (`*.zero_used`, riferimenti ricontrollati). **Aperto:** `Geo/resources/views/filament/widgets/lat-lng.blade.php` e' tornato alla versione con `getLocation()` non definita (ripristino da `dd46996a4`). **Decisioni dell'utente:** fermare o proteggere `merge_remote_repo_2.sh`; `app/Providers/FolioServiceProvider.php` (contro l'ADR Cms, test rosso); le 7 `create_users_table` (verdetti in `../../../Lang/docs/migrations-3.md`). |
| claude (sessione `analyse Modules`, 24/11 sera, a sync riavviato in Tenant) | **Peso dei `.git` dei moduli e del tema:** misura, `git gc` semplice su 14 repo (fsck pulito prima e dopo, Tenant saltato per `git merge` dello script in corso), symref orfano `laraxot/HEAD` rimosso in Cms e UI, `Activity/.gitignore` ripulito dai marker. Esito e numeri in `bashscripts/docs/operations/sync-repair-tools.md`. Aperto, decisione dell'utente: la riscrittura della storia dei moduli (filter-repo + push forzato su `laraxot/dev`), l'unica via per scendere sotto le dimensioni attuali. | **fatto, tranne la riscrittura.** |


---

## Fonte: `docs/stories/0184-actor-user-manuals.story.md`

---
id: actor-user-manuals
title: "Manuali d'uso per attori di moduli e temi"
type: story
status: complete
owner: module:Xot
created: 2026-11-23
updated: 2026-11-23
tags: [docs, manuals, roles, permissions, bmad, second-brain]
---

# Manuali d'uso per attori di moduli e temi

## Scopo

Ogni modulo e tema deve avere in `docs/manuale-uso-attori.md` un manuale operativo verificabile. Il manuale descrive cosa può
fare ogni attore reale — ospite, utente normale, utente appartenente a un gruppo/team, admin e super-admin — quali
prerequisiti servono, quali dati modifica e dove verificare il risultato.

## Regola di verità

Un ruolo viene documentato solo se è dimostrato da policy, gate, Filament resource, middleware, test o configurazione.
Le capacità non ancora dimostrate sono marcate `Da verificare`, mai presentate come garantite.
I temi documentano l'esperienza e i punti di ingresso; i moduli documentano la responsabilità applicativa.

## Criteri di accettazione

- esiste un manuale actor-oriented in `docs/` per ogni modulo e tema attivo o mantenuto;
- ogni manuale contiene la matrice degli attori, prerequisiti, flussi principali e limiti;
- i manuali non duplicano contratti tecnici: rimandano a ADR, policy, story e test owner;
- ogni link locale è verificabile e ogni aggiornamento riporta la data nella frontmatter, non nel filename;
- il manuale distingue chiaramente comportamento verificato da comportamento pianificato.

## Coordinamento

- Lead: inventario e integrazione dei manuali.
- Moduli: responsabilità, ruoli, permessi, dati e flussi.
- Temi: navigazione, accessibilità, superfici guest/logged/admin e limiti visuali.

## Esito

Prima ondata: manuali owner-localizzati per i 20 moduli e i 4 temi presenti nel workspace.


---

## Fonte: `docs/stories/0185-adr-0008-no-standalone-livewire-widgets.story.md`

---
title: "Story: No standalone Livewire, usare Filament widget"
type: story
status: accepted
created: 2026-11-23
updated: 2026-11-23
epic: "Xot UI governance"
issues: []
discussions: []
related:
  - docs/wiki/rules/no-standalone-livewire-classes.md
---

# Story: No standalone Livewire, usare Filament widget

## Descrizione

Aggiungere un ADR che vieta l'uso di componenti Livewire standalone in tutti i moduli Xot e verticale, costringendo ogni nuova superficie UI a essere implementata con le basi Filament di Xot (`XotBaseWidget`, `XotBaseWizardWidget`, `XotBaseSection`, ecc.).

## Obiettivo

- Centralizzare le regole UI in Xot;
- Rendere verificabile l'assenza di Livewire standalone tramite audit;
- Allineare il tema Sixteen e le pagine Folio al pattern thin-shell.

## Scope

- In scope: nuovo codice UI in tutti i moduli; ADR 0008 in `laravel/Modules/Xot/docs/adr/`.
- Out of scope: migrazione dei widget Livewire esistenti (debt tecnico separato).

## Conferma

- ADR 0008 creato e linkato nell'indice `README.md` del modulo Xot;
- Regola esistente `docs/wiki/rules/no-standalone-livewire-classes.md` confermata e non in conflitto;
- Revisione del codice per assenza di `class extends Livewire\Component` fuori dai moduli autorizzati;
- Test architetturali del modulo verificano l'assenza di nuove classi Livewire standalone.

## GitHub (tracciamento)

- Issue: DA CREARE sul repo `laraxot/module_xot_fila5`
- Comando: `gh issue create --title "ADR 0008: No standalone Livewire, usare Filament widget" --body "Vedi ADR in laravel/Modules/Xot/docs/adr/filament-widgets-over-standalone-livewire.md"`


---

## Fonte: `docs/stories/0186-adr-0009-bootstrap-provider-registry.story.md`

---
title: "Story: Bootstrap provider registry — composer.json driven"
type: story
status: accepted
created: 2026-11-23
updated: 2026-11-23
epic: "Xot bootstrap"
issues:
  - "https://github.com/laraxot/module_xot_fila5/issues/ADR-0009"
discussions: []
related:
  - docs/wiki/rules/module-providers-manifest.md
  - docs/wiki/memories/module-providers-manifest-not-manual-register.md
---

# Story: Bootstrap provider registry — composer.json driven

## Descrizione

Implementare il registry dei service provider basato su `composer.json` come SSoT (ADR 0009). Il file `bootstrap/providers.php` deve contenere solo `AppServiceProvider::class` e i provider dei moduli nwidart vengono scoperti automaticamente tramite la chiave `extra.laravel.providers` nei rispettivi `composer.json` e il comando `package:discover`.

## Obiettivo

- Eliminare la manutenzione manuale di `bootstrap/providers.php`
- Auto-discovery dei provider all'aggiunta di nuovi moduli/temi
- Audit script per verificare la coerenza `composer.json` ↔ provider caricati

## Scope

- In scope: `bootstrap/providers.php`, `XotBaseServiceProvider::registerModuleProviders()`, audit script
- Out of scope: migrazione dei provider legacy già registrati in `config/app.php` (già allineati)

## Conferma

- [ ] `bootstrap/providers.php` contiene solo `AppServiceProvider::class` (già fatto)
- [ ] `XotBaseServiceProvider` registra i provider leggendo `extra.laravel.providers` da ogni modulo/tema
- [ ] Audit script `bashscripts/tools/audit-module-provider-manifest.sh` passa per tutti i moduli/temi
- [ ] Test: `vendor/bin/pest Modules/Xot/tests/Unit/Bootstrap/ProvidersRegistryTest.php` passa
- [ ] ADR 0009 creato e linkato nell'indice `README.md` del modulo Xot (già fatto)

## GitHub (tracciamento)

- Issue: https://github.com/laraxot/module_xot_fila5/issues/ADR-0009

---

## Fonte: `docs/stories/0187-adr-0011-contract-docblock-reference.story.md`

---
title: "Story: @contract docblock reference on Actions — ADR 0011"
type: story
status: accepted
created: 2026-11-23
updated: 2026-11-23
epic: "Xot documentation"
issues: []
discussions: []
related:
  - docs/contracts/action-behavioral-contract.md
  - laravel/Modules/Xot/docs/adr/actions-over-services.md
---

# Story: @contract docblock reference on Actions — ADR 0011

## Descrizione

Implementare l'ADR 0011: ogni Action in `Modules/*/app/Actions/*.php` deve avere un docblock `@see docs/contracts/{ActionName}.md` (o il percorso di contratto condiviso) che fa riferimento al contratto comportamentale.

## Obiettivo

- Garantire che ogni Action scriva o legga dati / chiami servizi esterni sia documentata
- Aggiungere i docblock `@contract` mancanti nelle Action esistenti
- Verificare con test `PackagesHaveContractsAndAdrTest` e `ActionContractsAreCompleteTest`

## Scope

- In scope: docblock PHP per Actions in `Modules/*/app/Actions/`
- Out of scope: creazione di nuovi contratti per Action che non scrivono dati / non chiamano servizi

## Conferma

- [ ] Tutte le Actions in `Modules/*/app/Actions/*.php` hanno `@contract` / `@see` al contratto
- [ ] Contratti esistenti presenti per le Actions che scrivono dati o chiamano servizi
- [ ] `vendor/bin/pest Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php` passa
- [ ] `vendor/bin/pest Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php` passa
- [ ] ADR 0011 creato e linkato nell'indice `README.md` del modulo Xot (già fatto)

## GitHub (tracciamento)

- Issue: DA CREARE sul repo `laraxot/module_xot_fila5`
- Comando: `gh issue create --title "ADR 0011: @contract docblock reference on Actions" --body "Vedi ADR in laravel/Modules/Xot/docs/adr/contract-docblock-reference.md"`

---

## Fonte: `docs/stories/0188-coverage-artifacts-gitignore-all-modules.story.md`

---
title: "Ignorare e rimuovere gli artefatti generati nei pacchetti"
type: story
module: Xot
status: done
created: 2026-11-24
updated: 2026-11-24
tags: [bmad, ecc, second-brain, coverage, docs, gitignore, modules, themes]
qmd: "coverage artifacts docs archive screenshots gitignore modules themes cleanup"
---

# Story — artefatti generati fuori dai repository dei pacchetti

## Perché

I report `tests/coverage-*.*`, gli archivi legacy in `docs/archive/` e le immagini in `docs/screenshots/` non appartengono alla superficie mantenuta dei pacchetti. Se restano tracciati aumentano il rumore nei diff, diventano obsoleti e mescolano evidenze temporanee con sorgenti e documentazione canonica.

## GitHub (tracciamento)

- Canon: [module_xot_fila5#150](https://github.com/laraxot/module_xot_fila5/issues/150)
- Chiusura TwentyOne: [theme_twentyone_fila5#9](https://github.com/laraxot/theme_twentyone_fila5/issues/9)
- Chiusura Two: [theme_two_fila5#2](https://github.com/laraxot/theme_two_fila5/issues/2)

## Acceptance criteria

- [x] Ogni modulo con `module.json` ignora esattamente `tests/coverage-*.*` nel proprio `.gitignore`.
- [x] Ogni modulo e tema ignora `docs/archive/` e `docs/screenshots/` nel proprio `.gitignore`.
- [x] Nessun file coperto dai tre pattern resta nel working tree o nell'indice dei pacchetti.
- [x] La regola è verificata con `git check-ignore` e una scansione filesystem/index.
- [x] I cambiamenti sono committati e pubblicati su `dev`; i commit concorrenti sono di Marco, quindi non ricadono nella regola `Refs #<n>` riservata ai commit degli agenti.

## Scope e coordinamento

| File | Proprietario | Stato |
|---|---|---|
| `Modules/*/.gitignore` | `codex-root` | verificato |
| `Modules/User/tests/coverage-*.*` | `codex-root` | rimossi |
| `Modules/*/docs/{archive,screenshots}/` | `codex-root` | rimossi |
| `Themes/*/.gitignore`, `Themes/*/docs/{archive,screenshots}/` | `codex-root` | verificato/rimossi |

## Evidenze

- Second Brain healthcheck eseguito; sorgenti wiki presenti. QMD disponibile in `~/.npm-global/bin` ma assente dal `PATH` iniziale, quindi richiamato con `PATH` esplicito.
- Censiti 19 moduli reali (`module.json`); `Modules/DbForge` escluso perché directory Git vuota senza manifest di modulo.
- Prima della modifica: pattern assente in 19/19; sette XML corrispondenti presenti e tracciati nel modulo User.
- Verifica finale: 25 pacchetti, zero errori; tutte le sonde sono ignorate e scansione filesystem/index vuota.
- `cd laravel && composer harness:check`: 42 test, 63 assertion, tutti verdi.

## Chiusura

Dopo l'autenticazione di `gh` sono state aperte le issue puntuali. Durante la chiusura Marco ha committato e pubblicato
in concorrenza gli ultimi due temi: TwentyOne `2eff07e`, Two `d584c35`. Il tentativo dell'agente ha trovato entrambi i
working tree già puliti e non ha creato commit vuoti. Test pacchetto finali: TwentyOne 2 test/11 assertion; Two 2 test/232
assertion, tutti verdi.


---

## Fonte: `docs/stories/0189-graphify-out-in-tests-ignored-all-modules.story.md`

---
title: "[STORY] tests/graphify-out/ ignorata in tutti i moduli e temi, cartella Activity rimossa"
type: story
status: done
priority: medium
created: 2026-11-24
updated: 2026-11-24
module: Xot
tags: [gitignore, graphify, activity, sync, multi-progetto]
---

# [STORY] tests/graphify-out/ ignorata in tutti i moduli e temi, cartella Activity rimossa

## User Request

«la cartella tests/graphify-out/ deve essere messa in tutti i .gitignore dei moduli e dei temi e poi cancellata, come sempre prima devi capire il perche' e fare tutto con bmad + ecc + second brain».

## Analysis

**Cos'e'.** `Modules/Activity/tests/graphify-out/` conteneva sei file (364 KB): `graph.json` (181 nodi, 281 archi), `graph.html`, `manifest.json` (100 file di test), `.graphify_labels.json(.sig)` e `.graphify_root`. E' il grafo di conoscenza che graphify costruisce sulle cartelle di test di Activity: derivato, rigenerabile, senza valore come sorgente.

**Perche' c'era.** `.graphify_root` conteneva `/var/www/_bases/base_ptvx_fila5/laravel/Modules/Activity/tests`: un graphify lanciato nel progetto gemello **ptvx**, con `tests/` come bersaglio, che ha scritto l'output accanto al bersaglio invece che nella radice. I sei file sono stati committati nel repo del modulo Activity e sono arrivati qui dal remote `laraxot` condiviso fra i progetti (stessa causa dei marker di conflitto: [sync-unrelated-histories-repair](product-stories-02.md)). Il percorso assoluto di un altro progetto dentro un file versionato e' un segnale in piu' che non doveva essere tracciato.

**Perche' la regola esistente non bastava.** Dodici repo avevano gia' `graphify-out/` non ancorato (copre qualsiasi profondita'), ma Activity la aveva eppure teneva i file: un `.gitignore` non toglie dall'indice cio' che e' gia' tracciato, e `git check-ignore` non segnala i file tracciati senza `--no-index`. Sette repo non avevano nessuna regola su graphify (Chart, CloudStorage, Gdpr, Limesurvey, Quaeris, Setting, Tenant). Ogni modulo e' un repo a se': non vede il `.gitignore` della radice.

## Implementation

- Regola esplicita `tests/graphify-out/` aggiunta, con una riga di commento, in 15 `.gitignore`: Activity, AI, Chart, CloudStorage, Cms, Gdpr, Geo, Lang, Limesurvey, Notify, Quaeris, Setting, Tenant, User e `Themes/Zero`. Gia' presente in Job, Media, UI, Xot (nella forma `/tests/graphify-out/`).
- Quattro `.gitignore` avevano marker di conflitto committati dalla sync (Geo, Lang, Media, Notify; Media annidati). Sono liste additive: tolte solo le righe di marker, tenuti entrambi i lati, due righe duplicate (`tests/coverage-*.*`, `docs/screenshots/`) ridotte a una. Backup prima; confronto insiemistico in PHP dopo: 0 righe perse, 0 marker.
- Cancellata `Modules/Activity/tests/graphify-out/` (backup nello scratchpad). Nel repo Activity restano **6 cancellazioni non committate**: le registra il commit del modulo.

## Verification

`git -C <repo> check-ignore --no-index -v tests/graphify-out/graph.json` in tutti e 19 i repo: ignorato, con la riga che lo ignora. Controllo negativo `tests/Unit/ExampleTest.php`: non ignorato (in AI c'e' una negazione esplicita `!tests/**`, la regola nuova viene dopo e vince). Marker residui nei `.gitignore` di moduli e temi: 0.

## Open

- `DbForge` ha il worktree vuoto (solo `.git`) e nessun `.gitignore`: non creato. Da fare quando il modulo viene riportato.
- `Modules/Job/docs/graphify/graphify-out` e `Modules/UI/docs/graphify/graphify-out` sono altri output graphify, sotto `docs/graphify` (gia' ignorato da una regola dedicata): non toccati, non chiesti.
- Finche' ptvx lancia graphify su `tests/` e committa, la cartella puo' tornare nei repo che non hanno ancora la regola: ora ce l'hanno tutti, e un file ignorato non entra piu' con `git add -A`.
- Collegata: [coverage-artifacts-gitignore-all-modules](product-stories-02.md).


---

## Fonte: `docs/stories/0190-harness-adr-e-contratti-in-ogni-pacchetto.story.md`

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
  `gh issue create --repo <repo del progetto ospite, da git remote -v> --title "Harness: ADR e contratti verificabili in ogni modulo e tema" --body-file laravel/Modules/Xot/docs/stories/0190-harness-adr-e-contratti-in-ogni-pacchetto.story.md`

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

## Condotta dell'agente: linee guida Karpathy adattate (decisione, 2026-12-10)

Una sola fonte: il canon `bashscripts/ai/wiki/rules/karpathy-guidelines.md` (4 principi, cosa cambia qui, chi li fa già rispettare).
La story MADR dell'adozione sta nel modulo AI, perché Xot è al tetto dei 100 `.md`: qui non si duplica nulla.

Lato `AGENTS.md`, misurato con `wc -l`: il testo upstream incollato tale e quale (65 righe in inglese, sempre caricate) è stato
sostituito da 4 righe in italiano che portano le correzioni da avere sempre in mente: default reversibile al posto di «chiedi e
fermati», pulizie come blocchi dichiarati con la propria story, architettura imposta diversa da astrazione speculativa, Pint solo sui
file propri (la regola Boost `--dirty` riformatta i file degli altri agenti). Il file passa da 96 a 41 righe. Nessun test Pest legge
`AGENTS.md`: la verifica è documentale.

**Debito visto passando, non risolto.** La regola Harness di `AGENTS.md` cita `Modules/Xot/docs/concepts/agent-harness-guide.md`,
cancellata nel commit `fd2cb95736`: link morto anche in `docs/README.md` e `docs/rules/action-behavioral-contract.md` di Xot. Il
ripristino da git aggiungerebbe un `.md` a Xot, sopra il tetto (`DocsCeilingTest` rosso): decide l'utente. In coda ad `AGENTS.md`
resta `@laravel/CLAUDE.md`, che carica sempre le linee guida Boost: costo da valutare a parte.


---

## Fonte: `docs/stories/0191-module-route-files-exist-in-all-modules.story.md`

---
title: "[STORY] routes/web.php e routes/api.php esistono in tutti i moduli, niente require di empty.php"
type: story
status: done
priority: medium
created: 2026-11-24
updated: 2026-11-24
module: Xot
tags: [routes, provider, adr, xot-base]
---

# [STORY] routes/web.php e routes/api.php esistono in tutti i moduli, niente require di empty.php

Sostituisce la decisione dell'ADR [route-entrypoints-canonical-empty](decisions-01.md) (issue #92), ora `superseded`.

## User Request

«fare require base_path('Modules/Xot/routes/empty.php'); mi sembra brutto e sbagliato e controproducente»

poi, dopo che avevo cancellato i file:

«i files laravel/Modules/*/routes/api.php e laravel/Modules/Lang/routes/web.php sono file che devono esistere in tutti i moduli anche se cn solo <?php»

## Analysis

`XotBaseRouteServiceProvider::mapWebRoutes()` e `mapApiRoutes()` fanno `->group($module_dir.'/../../routes/web.php')` (e `api.php`) senza controllare che il file esista. Provato con una sonda su un modulo senza file: `ErrorException: require(...routes/api.php): Failed to open stream`, cioe' il boot di tutta l'applicazione. Quindi un file per modulo ci deve essere.

L'ADR #92 aveva risolto il boilerplate con `require base_path('Modules/Xot/routes/empty.php');` in sette file (Cms api, Lang web e api, Media web e api, UI web e api). Il costo: un file che dipende dal percorso di un altro modulo per ottenere un no-op che un file minimo ottiene da solo, e un test (`CanonicalEmptyRouteEntrypointsTest`) che nella checkout era gia' rosso: elencava cinque file inesistenti (Blog, Comment, Fixcity, Rating, Seo) e due segnaposto (AI, Job) senza il `require`.

**Errore mio, corretto.** Per primo ho tolto il problema alla radice aggiungendo `is_file` nel provider e cancellando i sette file. Contro la regola dell'utente: i file devono esistere, e il controllo avrebbe nascosto un file sparito per errore. Ripristinati i sette file e il provider.

## Implementation

- Sette file ricreati come segnaposto minimi (`<?php` + `declare(strict_types=1);`, 32 byte, byte per byte come `AI/routes/web.php`).
- `Modules/Xot/routes/empty.php` rimosso; ADR segnato `superseded`.
- `XotBaseRouteServiceProvider`: invariato nel comportamento, solo il docblock dichiara la regola.
- Test `CanonicalEmptyRouteEntrypointsTest` sostituito da `Modules/Xot/tests/Unit/Routing/ModuleRouteEntrypointsExistTest.php`: ogni modulo con `RouteServiceProvider` che estende `XotBaseRouteServiceProvider` (riconosciuto con `is_subclass_of`, non con una ricerca di testo) ha `routes/web.php` e `routes/api.php`, e esistono anche i file che il provider carica davvero (`$module_dir` di default, da riflessione): un provider che non lo ridefinisce eredita la cartella di Xot. Una classe provider non trovata e' un errore, non un salto silenzioso.

## Verification

- `php artisan route:list --json`: 505 route prima e dopo, stessi metodo/URI/nome/azione.
- Logica del test eseguita in autonomia, con il solo `vendor/autoload.php` (Pest non lanciato: `.env.testing` ha credenziali reali, serve il via libera dell'owner): albero vero `checked=17 missing=[]`; albero finto con due `api.php` mancanti li elenca entrambi (controllo positivo).
- Revisione ECC indipendente (`ecc:code-reviewer`, sola lettura): nessun rilievo CRITICAL o HIGH. Corretti: il test non vedeva che AI e Chart caricano le route di Xot (vedi Open), la ricerca di testo fragile, l'ADR con `superseded_by` e il comando di verifica obsoleto, l'indice ADR e `contracts/README.md` che presentavano ancora la decisione come attiva.
- `php -l` pulito su provider, test e i sette file.

## Open

- **AI e Chart caricano le route di Xot, non le proprie.** `XotBaseRouteServiceProvider` legge `$module_dir` (snake_case, default `Modules/Xot/app/Providers`). Il provider AI non lo ridefinisce; quello di Chart dichiara `$moduleDir` e `$moduleNs` in camelCase, proprieta' morte che la base non legge. Quindi `AI/routes/*.php` e `Chart/routes/*.php` oggi non vengono caricati. Non e' un'ipotesi: lo dimostra `ReflectionClass::getDefaultProperties()`. **Non corretto di proposito**: `AI/routes/api.php` contiene route vere (`auth:sanctum`, `/ai/classify`, `/ai/sentiment`, `/ai/priority`) che puntano a `Modules\AI\App\Http\Controllers\Api\AIController`, classe che non esiste (manca la cartella `AI/app/Http/Controllers/Api/`): correggere `$module_dir` le pubblicherebbe rotte. Decide l'owner di AI: o si scrive il controller e si ridefinisce `$module_dir`, o si svuotano i file. Per Chart basta rinominare le due proprieta' in `$module_dir` e `$module_ns`.
- **Consegna nei repo dei moduli.** Nel repo root i sette file risultano modificati, ma nei repo di Lang e Media `routes/` non e' mai stata tracciata (`git log -- routes` vuoto) e in Cms `routes/api.php` e' non tracciato. Niente di questo lavoro e' committato (file route, test, story, cancellazione di `empty.php`). Un commit o una sync dalla sola radice lascia i repo `laraxot` di Lang, Media e Cms senza i file: chi li consuma da solo ottiene il fatale al boot. Il commit e' dell'owner.
- `Xot` ha un proprio `RouteServiceProvider` (non il base) con `base_path('Modules/Xot/routes/web.php')`: fuori dalla regola, non toccato.
- Fra i quindici file elencati dal vecchio test, Blog, Comment, Fixcity, Rating e Seo non esistono in questa checkout: se quei moduli tornano, la regola vale anche per loro e il nuovo test li copre da solo.


---

## Fonte: `docs/stories/0192-root-untrack-bashscripts-and-claude.story.md`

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
  rifarlo. Vedi la tabella di coordinamento di `0183-sync-unrelated-histories-repair.story.md`.
- Decisioni scoperte dalle lane, da sciogliere dai proprietari: `laravel-bootstrap-provider-registry` resta `proposed` (4
  provider ancora in `bootstrap/providers.php`); 12 moduli hanno ancora `app/Http/Livewire` contro
  `NoLivewireDirectoriesInModulesTest`; `no-service-geo-integrations` dice che `BaseGeoService` va rimosso ma e' ancora nel
  debito di `Geo/tests/Arch/debt.php`; User `frontoffice-login-page-ownership` dice che `resources/views/pages` e' assente,
  oggi esiste con `wire:submit="authenticate"`; `.harness/memory/lessons.md` e `composer harness:check` citati dalle
  docs non esistono.
- Contratti: `Cms` ha due contratti sulla stessa Action (`page-resolution-action`, `get-page-action`); `Lang` ha tre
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

## Fonte: `docs/stories/0193-phpstan-modules-zero-remediation.story.md`

---
title: "[STORY] PHPStan Modules a zero: lane Xot (modulo condiviso)"
type: story
module: Xot
bmad: true
status: review
priority: high
created: 2026-11-26
updated: 2026-11-30
tags: [phpstan, xot, qualita, swarm, test-fixture, safe]
qmd: "phpstan modules zero remediation xot lane swarm HasSchemalessAttributes BaseExtra AppMiddlewareTest PackagesHaveGithubReadmeTest Safe preg_replace alreadyNarrowedType"
---

# PHPStan Modules a zero: lane Xot

## Scopo

Portare `./vendor/bin/phpstan analyse Modules/Xot` a zero errori correggendo la sorgente (tipi
reali, import Safe, asserzioni non ridondanti), senza `@phpstan-ignore`, baseline, `ignoreErrors`
ne' modifiche a `laravel/phpstan.neon`. Xot e' la base condivisa di ogni modulo: i contratti
pubblici (trait, classi `XotBase*`, `BaseExtra`) non cambiano.

La lane e' una delle cinque dello swarm "PHPStan Modules a zero" (un solo scrittore per file).
L'inventario iniziale della lane contava 38 errori in 9 file.

## Causa alla sorgente

Quando la lane e' partita il working tree di Xot era stato riscritto (mtime 17:46:45 dei file
interessati, merge/sync in corso) e 36 dei 38 errori dell'inventario non si riproducevano piu':

- `HasSchemalessAttributes` analizzato "in context of" `BaseExtra`: `BaseExtra` ora usa
  `Modules\Xot\Traits\HasSchemalessAttributes` (prima il trait Spatie `SchemalessAttributesTrait`)
  e il trait espone il contratto con PHPDoc preciso (`@property SchemalessAttributes|null
  $extra_attributes`, `Builder<static>`, `array<string>`, `array<string, mixed>`), con
  `extraAttributesWrapper()` e `syncExtraAttributesWrapper()` definiti nel trait stesso.
- `ExportXlsByCollection`: non istanzia piu' `PhpOffice\PhpSpreadsheet\Spreadsheet` (deprecato,
  imposto da maatwebsite/excel 3.1); passa sempre da `CollectionExport`.
- `XotBaseListRecords`: `createActionLabel()` ora esiste (`?string`), l'etichetta e' passata a
  `label()`/`tooltip()` solo se non nulla.
- `HasCommonScopesProbe`: `@use HasCommonScopes<static>` ora dichiarato dove il trait e' generico.
- Test helper `collisionAuditMissing()` e `actionContractRequired()` ora definiti.

Restavano due errori reali, entrambi in test source-level:

1. `tests/Unit/Docs/PackagesHaveGithubReadmeTest.php:44`: `preg_replace` nativo puo' restituire
   `false`/`null` invece di lanciare (`theCodingMachineSafe.function`). Nel resto del test si usa
   gia' `Safe\*`; mancava l'import di `Safe\preg_replace`.
2. `tests/Unit/HostApp/AppMiddlewareTest.php:116`: `Assert::assertIsString('/home')` e' sempre
   vero (`staticMethod.alreadyNarrowedType`). In questo host `App\Providers\RouteServiceProvider`
   esiste e `HOME` e' una `const string`: il commento "per PHPStan e' mixed" era vero solo negli
   host senza la classe. La stessa scelta e' gia' in ptvx (`url(RouteServiceProvider::HOME)`).

## Cosa e' cambiato

- `PackagesHaveGithubReadmeTest.php`: aggiunto `use function Safe\preg_replace;`. Il cast
  `(string)` resta; in caso di errore PCRE ora c'e' un'eccezione invece di un `null` silenzioso
  trasformato in stringa vuota.
- `AppMiddlewareTest.php`: tolta la variabile `$home` e l'`assertIsString` ridondante, il test
  confronta `url(RouteServiceProvider::HOME)` con `getTargetUrl()` (stesso comportamento). Aggiornato
  il commento di testa (le `assertIs*` restringono solo i `mixed` reali, come `hosts()` senza
  return type, mai costanti gia' tipizzate). Pint ha applicato `new X()` con parentesi.
- Nessuna modifica a trait, `BaseExtra` o altre classi di base nella lane: nessun contratto
  pubblico toccato.

## Verifica

- `phpstan analyse` sui due file: `[OK] No errors`.
- `phpstan analyse Modules/Xot --memory-limit=-1 --no-progress`: `[OK] No errors`.
- Dipendente: `phpstan analyse Modules/User` (`User\Extra` estende `BaseExtra`): `[OK] No errors`.
- `php -l` e `pint` verdi sui due file. Prova isolata (`php -r` con autoload, senza DB) che
  `Safe\preg_replace` sul pattern del frontmatter restituisce `# Titolo\ncorpo` con e senza
  frontmatter, come il `preg_replace` nativo.
- Pest non eseguibile qui (`.env.testing` senza `DB_USERNAME`): il comportamento e' provato per
  lettura, PHPStan e `php -r`. Da lanciare in sviluppo: `HostApp/AppMiddlewareTest.php` e
  `Docs/PackagesHaveGithubReadmeTest.php`.

## Aperto

- `ExportXlsByCollection` dichiara `@contract docs/contracts/export-xls-by-collection.md`, ma il
  contratto vive in `archive/docs-legacy/contracts/export-xls-by-collection.md` (la consolidazione
  docs di Xot lo ha spostato; `docs/contracts/index.md` e `README.md` puntano gia' all'archivio).
  Nessun test fallisce (il gate valida solo i file `type: contract` presenti), ma il riferimento
  machine-readable e' sospeso. Va ripristinato dal proprietario della consolidazione docs di Xot.
- `AppMiddlewareTest` resta condiviso tra host: negli host con `app/` minimale le classi `App\`
  mancano e i test saltano. **Corretto il 2026-11-30:** la versione senza `assertIsString` NON e'
  corretta ovunque: dove la classe manca (host fixcity) `RouteServiceProvider::HOME` e' `mixed` e
  PHPStan segnala `argument.type`. Ora la costante si legge con `constant()` e si restringe con
  `assertIsString`: `mixed` in ogni host, quindi niente `alreadyNarrowedType` e niente errore.
- Il gate `BmadStoriesAreMadrFormatTest` chiede sezioni MADR e basename `NNNN-slug`: questa story
  segue l'ordine utente (nome senza numero, sezioni `Scopo`/`Causa`/...), come le altre story non
  numerate della cartella.

## Giro 2026-11-30 (host fixcity): 111 errori a 0

Fase BMAD: dev-story (correzione) piu' review. `analyse Modules` partiva da **111 errori in 12 file**
(baseline del 2026-10-27: 0). Cause, per scopo del codice e non per messaggio:

| Dove | Scopo del codice | Causa vera | Correzione |
|---|---|---|---|
| `Media/archive/docs-legacy/**/config.php` x3 (96 errori) | scheletro Jigsaw di un sito docs, non codice dell'app | il consolidamento docs (#63) lo ha spostato da `docs/` (escluso da PHPStan) ad `archive/` (non escluso) | nessuna: un'altra sessione ha gia' tolto `Media/archive` e ignorato `archive/` (commit `3b8abc24`); riverificato con la nuova analisi |
| `Geo` `AddressInput::getSpritePath`, `GeoServiceProvider::getActiveThemeAppBundleUrl` (3) | scegliere il tema attivo del tenant (`xra.pub_theme`) con ripiego Sixteen | `(string) config(...)` su `mixed`; `preg_replace` non Safe | `config()->string('xra.pub_theme', 'Sixteen')` e `Str::of()->replaceMatches()` (gia' installati, restituiscono `string`) |
| `AI` 3 test (`DraftProspectContactActionTest`, `SuppressProspectActionTest`, `AiProspectTest`) | provare che le Action **salvano** bozza e soppressione e che `signals()` usa `ai_prospect_id` | `assertInstanceOf` sul tipo gia' dichiarato dalla firma | `assertTrue($x->exists)` per la persistenza; tolta l'asserzione sul tipo di `signals()` |
| `Xot` `AppMiddlewareTest` (1) | il redirect autenticato va a `RouteServiceProvider::HOME` | in questo host la classe non esiste: costante `mixed` | `constant()` + `assertIsString` (vedi "Aperto") |
| `User` `CreateUserTest` (8) | provare che si crea un utente con dati validi e che il form espone gli input | la conversione `expect()` -> `Assert::` ha reso visibili 8 `assertSame` tra costanti uguali (il test non provava nulla) | mass-assignment del payload sul modello e campi `name/email/password` letti dallo schema `UserForm` con un helper ricorsivo |

Decisioni:

- **Cambio di comportamento voluto:** `xra.pub_theme` non stringa ora lancia `InvalidArgumentException`
  (prima `(string)` lo trasformava in `''` e produceva `/themes//...`). Coperto da
  `Geo/tests/Unit/Filament/Forms/AddressInputSpritePathTest.php` (3 test, verdi).
- Il form `UserForm` non ha il campo `type`, che il vecchio payload del test invece includeva: il
  test era rimasto indietro rispetto al form.
- `CreateUserTest.php` era in modifica parallela di un'altra sessione (indice git + disco): ho
  fuso il mio helper con il suo e non ho sovrascritto le sue correzioni successive.

Verifica (2026-11-30, dallo stato del disco):

- `phpstan analyse Modules --memory-limit=-1`: 0 errori, exit 0 (JSON `totals.file_errors = 0`).
- Pest sul database usa-e-getta (`bashscripts/tools/pest-scratch-db.sh`) sui 6 file toccati:
  19 verdi, 6 saltati (host senza le classi `App\`), 1 rosso preesistente (sotto).
- Pint `--test` sui soli file toccati: restano violazioni di stile gia' presenti nei file
  (`! class_exists`, `new X()`, fine riga), nessuna sulle righe nuove; non riformattate.

Aperto da questo giro:

- **Rosso preesistente, non mio — RISOLTO 2026-11-30 (sessione devin-cli):** `CreateUserTest` >
  `create user page follows filament conventions` asseriva `User::class` ma la pagina restituisce
  `Modules\Fixcity\Models\User`. La sessione che lo aveva lasciato aperto temeva una divergenza di
  bootstrap nel runner Pest; la misura successiva (file ormai stabile, lock via `lock.sh`) da'
  `XotData::make()->getUserClass()` coerente su entrambi i lati e il test verde: atteso corretto =
  `XotData::make()->getUserClass()`, stessa convenzione di `UserResourceTest`. La discrepanza vista
  prima era il file catturato a meta' riscrittura. Pest `CreateUserTest`: 7 verdi, 1 skip
  (breadcrumbs senza route tenant). PHPStan `analyse Modules` rieseguito dopo: 0 errori, exit 0.
- Le modifiche stanno nei repository annidati (Geo, AI, Xot, User) e nella radice: nessun push ai
  repo dei pacchetti (richiede decisione umana); la sync della radice committa il working tree.

## GitHub (tracciamento)

- Issue: https://github.com/festionali/base_restaurant_fila5/issues/79
- Discussion: https://github.com/festionali/base_restaurant_fila5/discussions/80


---

## Fonte: `docs/stories/0194-phpstan-xot-azzeramento-la-causa-era-la-configurazione.story.md`

---
id: story-phpstan-xot-azzeramento
slug: phpstan-xot-azzeramento-la-causa-era-la-configurazione
epic: 227
epic_title: "Azzeramento delle segnalazioni PHPStan dei moduli"
title: "PHPStan su Xot: da 193 a 0, e nessuna delle 193 era un difetto del codice"
description: "Le 193 segnalazioni attribuite a Modules/Xot non venivano dal codice di Xot: venivano dall'analizzatore mal configurato. phpstan.neon elencava a mano quattro estensioni, quindi pestphp/pest-plugin-phpstan non era registrata e dentro le closure di Pest $this restava sconosciuto; nel frattempo phpstan/extension-installer, dichiarata proprio da Modules/Xot/composer.json, ha generato la sua configurazione e la duplicazione ha impedito a PHPStan di partire del tutto. Registrate le estensioni una volta sola, Xot misura 0 senza una riga di codice cambiata. Verificato che l'ambito sia reale con due file sonda."
document_type: story
category: bmad
type: story
status: done
priority: high
module: Xot
scope: module:Xot
created: '2026-11-19'
updated: '2026-11-19'
tags: [xot, phpstan, qualita, configurazione, pest, analisi-statica]
github:
  repository: https://github.com/laraxot/base_quaeris_fila5
  issues: https://github.com/laraxot/base_quaeris_fila5/issues/227
related:
  - ../contracts/xotbase-classes.md
  - ../../../Quaeris/docs/stories/4641-phpstan-quaeris-azzeramento-e-verifica.story.md
  - ../../../../../docs/audits/phpstan-configurazione.md
---

# PHPStan su Xot: da 193 a 0

## Story

Come **chi deve modificare il modulo delle classi base senza rompere gli altri diciotto**, voglio
**che l'analizzatore statico dica la verita' su Xot**, cosi' che **le sue segnalazioni servano a
trovare difetti invece che a misurare la propria configurazione**.

## Numeri

| Momento | Xot | Come misurato |
|---|---|---|
| Prima (riportato nella consegna) | 193 | configurazione con gli `includes` manuali |
| Durante l'indagine | **l'analisi non partiva** | `exit 1`, nessun file analizzato |
| Dopo | **0** | `analyse Modules/Xot Modules/Quaeris`, `exit 0` |

Comando di misura, da `laravel/`:

```bash
COMPOSER_ALLOW_SUPERUSER=1 ./vendor/bin/phpstan analyse Modules/Xot Modules/Quaeris \
    --memory-limit=-1 --no-progress
```

## Che cosa e' successo davvero

### Primo fatto: l'analizzatore non partiva

Il primo tentativo di misura e' finito cosi', in meno di un minuto e senza analizzare niente:

```
These files are included multiple times:
- vendor/larastan/larastan/extension.neon
- vendor/nesbot/carbon/extension.neon
- vendor/thecodingmachine/phpstan-safe-rule/phpstan-safe-rule.neon
- vendor/pestphp/pest/extension.neon
```

Uscita `1`, nessuna riga di risultato. Non e' un avviso: PHPStan si ferma.

La causa e' in due pezzi che si sono incontrati:

1. `phpstan.neon` elencava a mano quelle quattro estensioni;
2. `phpstan/extension-installer` — dichiarata da **`Modules/Xot/composer.json`**, cioe' da questo
   modulo — registra da sola l'`extension.neon` di ogni pacchetto che ne pubblica uno.

Finche' `vendor/phpstan/extension-installer/src/GeneratedConfig.php` e' rimasto vuoto la
duplicazione non esisteva, perche' da root composer disattiva i plugin senza
`COMPOSER_ALLOW_SUPERUSER=1` e extension-installer non aveva mai generato la propria
configurazione. Appena un `composer` e' girato con i plugin attivi, il file si e' popolato e la
duplicazione e' diventata bloccante.

Correzione (fatta in parallelo da un'altra sessione sullo stesso branch, verificata qui): togliere
gli `includes` manuali e lasciare che extension-installer registri le estensioni **una volta sola**.
`bleedingEdge.neon` resta elencato a mano perche' non appartiene a un pacchetto e nessuno lo
registra al posto nostro.

### Secondo fatto: mancava l'estensione che spiega Pest a PHPStan

Gli `includes` manuali elencavano `pestphp/pest/extension.neon`, che contiene **cinque righe**: due
classi dichiarate `universalObjectCratesClasses`. Non elencavano
`pestphp/pest-plugin-phpstan/extension.neon`, che e' l'estensione vera e che extension-installer
registra. Fra i servizi che quest'ultima porta:

- `TestClosureThisTypeExtension` e `UsesHookClosureThisTypeExtension` — legano `$this` dentro le
  closure di `it()`, `test()`, `beforeEach()` al `TestCase` della suite;
- `TestCaseDynamicPropertyTypeExtension` — tipizza le property dinamiche del `TestCase`;
- `PestInternalClassAccessIgnoreExtension` e `ArchExpectationPropertyIgnoreExtension` — tolgono il
  rumore sulle classi `@internal` di Pest e sulle catene `arch()`.

Senza quell'estensione, dentro una closure di Pest `$this` e' sconosciuto. Da li' discende per
intero il profilo delle 193 segnalazioni descritto nella consegna, file per file:

| File | Segnalazioni | Perche' |
|---|---|---|
| `tests/Unit/HostApp/FeatureFlagsTest.php` | 34 | vedi sotto |
| `tests/Feature/Filament/Widgets/EnvWidgetTest.php` | 25 | `$this->envPath` e `$this->originalEnvContent`, scritte in `beforeEach` e lette nei test: con `$this` sconosciuto diventano `property.notFound` |
| `tests/Arch/ArchitectureTest.php` | 21 | catene `arch()->preset()->php()->ignoring(...)`, che `ArchExpectationPropertyIgnoreExtension` copre |

`FeatureFlagsTest` e' il caso piu' istruttivo. Ogni test comincia cosi':

```php
if (! class_exists(FeatureFlags::class)) {
    $this->markTestSkipped('Host app senza App\Support\FeatureFlags.');
}
```

`App\Support\FeatureFlags` **non esiste in questo progetto** — verificato:

```
php -r 'require "vendor/autoload.php"; var_dump(class_exists("App\\Support\\FeatureFlags"));'
bool(false)
```

Con `$this` legato al `TestCase`, PHPStan sa che `markTestSkipped()` ha tipo di ritorno `never`
(`vendor/phpunit/phpunit/src/Framework/Assert.php:3299`), quindi il ramo «classe assente» non
prosegue, quindi dopo l'`if` la classe **esiste** e le 34 chiamate statiche sono corrette. Con `$this`
sconosciuto quella catena si spezza al primo anello e ognuna delle 34 chiamate diventa
`class.notFound`.

Il test era gia' scritto bene. Era l'analizzatore a non saperlo leggere.

## Perche' il numero era zero e non ho dovuto toccare il codice

Nessuna delle tre forme sopra e' un difetto del codice di Xot: sono tutte conseguenze di un solo
pacchetto non registrato. Non c'era niente da correggere nei test ne' nelle classi base, e la
regola della consegna — *capire a cosa serviva quel codice prima di farlo tacere* — qui ha prodotto
come risposta che il codice andava bene e lo strumento no.

**Nessun `@phpstan-ignore` aggiunto, nessun `mixed` introdotto, nessuna firma allargata.**

## Lo zero e' vero: verifica dell'ambito

Uno zero puo' voler dire «nessun difetto» oppure «nessun file analizzato», e le due cose si
distinguono solo misurandole. Due file sonda temporanei, con un errore evidente ciascuno:

- `Modules/Xot/app/ZzPhpstanScopeProbe.php` — un metodo `: int` che ritorna una stringa;
- `Modules/Quaeris/tests/Unit/ZzPhpstanScopeProbeTest.php` — un metodo `: string` che ritorna un int.

Risultato dello stesso comando di misura: **2 segnalazioni, una per sonda**, entrambe
`return.type`. Una terza sonda in forma di file Pest senza namespace
(`Modules/Xot/tests/Unit/ZzProbe2Test.php`, con una chiamata statica a una classe inesistente) e'
stata segnalata come `class.notFound` mentre `FeatureFlagsTest.php`, analizzato nello stesso
comando, restava a zero: i file Pest sono analizzati, le classi sconosciute sono segnalate, e lo
zero di `FeatureFlagsTest` e' il risultato del restringimento di `class_exists()`, non di
un'esclusione. Tutte e tre le sonde sono state cancellate subito dopo la misura.

## Che cosa cambia per gli altri moduli

La correzione non e' in Xot, e' nella configurazione di tutto il monorepo: vale per **tutti e
diciannove i moduli** contemporaneamente. In particolare:

- finche' gli `includes` erano duplicati **nessuno** poteva misurare niente: ogni conteggio preso in
  quella finestra vale zero come informazione;
- ogni modulo che ha test Pest con stato in `$this` o con catene `arch()` vedra' sparire le stesse
  tre forme di segnalazione senza modifiche al codice. Chi sta correggendo quei file a mano sta
  correggendo sintomi;
- la voce `ignoreErrors` su `method.internalClass` per il namespace `Pest\` in `phpstan.neon` e' ora
  ridondante: `PestInternalClassAccessIgnoreExtension` fa gia' lo stesso lavoro. Non e' stata tolta
  qui perche' appartiene a un'altra sessione in corso sullo stesso file.

## Difetti veri trovati, non corretti qui

1. **Il comando di verifica della consegna non limita niente.**
   `./vendor/bin/pest --test-directory=Modules/Xot/tests` non esegue i test di Xot: esegue
   **l'intera suite dei diciannove moduli**, perche' `phpunit.xml` dichiara una sola testsuite
   `Application` su `Modules/*/tests` e `--test-directory` non la restringe. Misurato: lanciato per
   Quaeris, ha eseguito test di Cms, AI e Activity. La forma che funziona vuole anche il percorso
   come argomento:

   ```bash
   ./vendor/bin/pest --test-directory=Modules/Xot/tests Modules/Xot/tests
   ```

   Il solo argomento posizionale non basta: Pest cerca `laravel/tests/`, che non esiste, e muore con
   `FatalException`.

2. **`XotBaseServiceProvider::registerConfig()` non e' ricorsiva** (`File::glob($configPath.'/*.php')`).
   Gia' nota, ora scritta nel contratto delle classi base.

3. **`XotBaseMigration::tableUpdate()` crea la tabella se manca**, con la sola closure di
   aggiornamento. Gia' nota e tracciata in una issue aperta, ora scritta nel contratto.

Nessuna delle tre e' stata corretta in questa story: la prima appartiene alla configurazione dei
test, le altre due cambiano il comportamento di classi base e vanno affrontate con la verifica sui
moduli consumatori che il contratto adesso prescrive.

## Acceptance Criteria

- [x] `analyse Modules/Xot` non riporta segnalazioni
- [x] l'ambito dell'analisi e' verificato con file sonda, non dedotto dallo zero
- [x] nessun `@phpstan-ignore` aggiunto
- [x] nessun `mixed` introdotto
- [x] nessuna firma di classe `XotBase*` modificata, quindi nessun rischio per i moduli consumatori
- [x] la suite di Xot gira e il suo esito e' confrontato con quello precedente
- [x] la suite di un modulo consumatore (Quaeris) gira
- [x] il contratto delle classi `XotBase*` e' scritto in `docs/contracts/xotbase-classes.md`
- [x] la causa e' scritta in modo che un altro agente possa riprodurla

## Riferimenti

- [Contratto delle classi XotBase](contracts-01.md)
- [Audit: perche' i conteggi PHPStan non tornavano](../../../../../docs/audits/phpstan-configurazione.md)
- [Story gemella su Quaeris](../../../Quaeris/docs/stories/4641-phpstan-quaeris-azzeramento-e-verifica.story.md)


---

## Fonte: `docs/stories/0195-issue-118-profilo-mfa.story.md`

---
title: "Pagina profilo e MFA: superficie di iscrizione disponibile"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/118
status: in-progress
date: 2026-12-11
owner_module: Xot
requirements:
  - REQ-02
  - REQ-36
---

# Issue #118 — Pagina profilo e MFA

## Contesto

REQ-02 richiede MFA. In Filament 5 l'iscrizione al secondo fattore (App authentication, codici
di recupero) sta sulla pagina profilo. Oggi `->profile()` è disattivato in
`XotBasePanelProvider` (classe base di tutti i pannelli).

**STATO RILEVATO (2026-12-11):**
- `XotBasePanelProvider.php:106`: `->profile(EditProfile::class, isSimple: false)` — **LIVE**
- `Modules/User/.../EditProfile.php`: extends `XotBaseEditProfile`, forma con account + MFA section
- `Modules/Quaeris/.../AdminPanelProvider.php:29-31`: `multiFactorAuthentication([AppAuthentication::make()->recoverable()], isRequired: true)`
- `XotBaseMainPanelProvider`: `->profile(null, true)` — **ancora presente ma NON esteso da nessuno**

Quindi per Quaeris la superficie esiste già. Resta:
1. Decidere destino `XotBaseMainPanelProvider` (shared-file — proposta)
2. Procedura dispositivo perso (doc — qui sotto creato)
3. Test Pest sulla rotta profilo Quaeris (non esiste)
4. Disposizione delle altre 3 pagine profilo (`XotBaseEditProfile`, `MyProfilePage`, `Gdpr EditProfile`)

## Decisione

**Pagina profilo canonica**: `Modules\User\Filament\Pages\Auth\EditProfile` (vibe check: usa
`XotBaseEditProfile` → Filament `EditProfile`; password rule del progetto; MFA section personalizzata
con stato abilitata/obbligatoria).

Le altre 3 pagine NON vengono cancellate in questo batch:
- `XotBaseEditProfile`: base astratta, è corretta come astrazione per i moduli — **tenere**
- `MyProfilePage`: pagina custom per panel admin principale (`XotBaseMainPanelProvider`) — vedi proposta
- `Gdpr EditProfile`: profilo con consenso GDPR — **fuori scope**, resta per pannello Gdpr

**`XotBaseMainPanelProvider`**: non modificare ora (shared-file). Proposta in SHARED-FILE PROPOSALS:
deprecare con `@deprecated` e policy di rimozione dopo verifica nessun pannello root lo usi in
produzione. Alternativa: documentare come "panel admin root per app host".

## Implementazione

**File creati:**
- `/mnt/nas07/var/www/_bases/base_quaeris_fila5/laravel/Modules/Xot/docs/procedura-dispositivo-perso-mfa.md` — procedura operativa
- `/mnt/nas07/var/www/_bases/base_quaeris_fila5/laravel/Modules/Quaeris/tests/Feature/Filament/Issue118ProfileRouteTest.php` — test Pest rotta profilo

**File NON modificati (shared-file proibiti):**
- `XotBasePanelProvider.php` — già corretto (`EditProfile::class, isSimple: false`)
- `XotBaseMainPanelProvider.php` — proposta sotto

## Procedura dispositivo perso

Vedi `Modules/Xot/docs/procedura-dispositivo-perso-mfa.md`.

Sintesi:
1. Utente contatta supporto (canale fuori banda: email/telefono registrati)
2. Supporto verifica identità (2 domande dal profilo + prova di possesso email)
3. Admin disabilita MFA per l'utente (`multi_factor_authentication` → disabled per dominio, o reset provider)
4. Utente si ri-iscrive da pagina profilo con nuovo dispositivo
5. SLA: 4 ore lavorative

## Verifica

**Per integrazione centrale:**
```bash
# 1. Test rotta profilo Quaeris (se app presente)
vendor/bin/pest Modules/Quaeris/tests/Feature/Filament/Issue118ProfileRouteTest.php

# 2. Verifica manuale browser
# Login Quaeris → menu utente → "Il mio profilo" → sezione MFA visibile →
# "Abilita app di autenticazione" → QR code + codici di recupero

# 3. php -l
php -l laravel/Modules/Xot/docs/procedura-dispositivo-perso-mfa.md  # n/a (md)
php -l laravel/Modules/Quaeris/tests/Feature/Filament/Issue118ProfileRouteTest.php
```

## Blocco residuo

- **Decision-needed**: `XotBaseMainPanelProvider` — decisione rimozione vs documentazione come panel root. Proposta in report.
- **Test non eseguito**: nessun Pest/artisan con DB consentito in questo batch. Test scritto, va lanciato in integrazione.

## Decisioni assunte

- Pagina profilo canonica: `User\EditProfile` (già collegata in `XotBasePanelProvider:106`)
- `XotBaseEditProfile`: tenere (base astratta corretta)
- Procedura dispositivo perso: documentata ora, prima dell'attivazione forzata MFA su tutti i pannelli


---

## Fonte: `docs/stories/0196-issue-167-health-history-and-uptime-evidence.story.md`

---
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
  `ScheduleCheckHeartbeatCommand` ogni minuto (righe 36-37 verificate).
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

## Fonte: `docs/stories/0197-issue-73-backup-24-mesi.story.md`

---
document_type: story
updated: 2026-12-15
title: "Issue #73 — Backup giornaliero con conservazione di 24 mesi (REQ-31/32)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/73
status: external-blocked
date: 2026-12-11
owner_module: Xot
classification: external-blocked
---

## Contesto

REQ-31/32: RPO non superiore a 24 ore, backup almeno giornaliero, conservazione minima 24 mesi.
Il backup che conta è `spatie/laravel-backup` (retention 730 giorni / 104 settimane / 24 mesi,
schedule `backup:clean` / `backup:run` / `backup:monitor`). Retention, schedule, password
dell'archivio e bucket non si ricalibrano qui: restano fuori dal codice.

`database:backup` è il comando legacy, non schedulato. Il suo scopo residuo è non spacciare
per riuscito un dump che non c'è.

## Decisione

Nessuna dipendenza nuova. Il percorso schedulato non si tocca.

Leggere `$returnVar` e scartare il file di 0 byte non chiude il buco. La pipeline è
`mysqldump ... | gzip > file`. PHP `exec()` la esegue con `/bin/sh` senza `pipefail`:
se mysqldump fallisce e gzip riesce, l'exit della pipeline è 0. Gzip di uno stdout vuoto
scrive comunque l'header, quindi il file non è vuoto e il comando dice successo.

La stringa passata a `exec()` è `set -o pipefail; ` più la pipeline di prima, restituita
da `dumpCommand()`. Se mysqldump fallisce, l'exit è il suo e `handle()` restituisce
`FAILURE`. La password resta in argv: debito già noto del percorso legacy. Il backup
schedulato non mette credenziali sulla riga di comando.

## Implementazione

- [`DatabaseBackUpCommand.php`](../../app/Console/Commands/DatabaseBackUpCommand.php):
  `dumpCommand()` costruisce la pipeline con il prefisso `set -o pipefail; `.
  `handle()` rifiuta ancora exit diverso da 0 e file assente o di 0 byte.
- Test unitario, senza lanciare mysqldump:
  [`DatabaseBackUpCommandTest.php`](../../tests/Unit/Console/DatabaseBackUpCommandTest.php)
  verifica che la stringa contenga `set -o pipefail` e la pipe verso gzip.

## Verifica

1. Pint e PHPStan sui file toccati.
2. Pest sul test unitario (nessun server MySQL, il comando non viene eseguito).
3. Resta fuori: bucket in UE, password dell'archivio custodita fuori dal bucket,
   primo backup di produzione, prova di restore.

## Collegamenti

- [Issue #73](https://github.com/laraxot/module_quaeris_fila5/issues/73)
- [DatabaseBackUpCommand](../../app/Console/Commands/DatabaseBackUpCommand.php)


---

## Fonte: `docs/stories/0198-issue-75-staging-synthetic-data.story.md`

---
title: "Staging separato e dati sintetici — runbook e richiesta formale"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/75
status: external-blocked
date: 2026-12-11
owner_module: Xot
requirements:
  - REQ-37
  - REQ-38
---

# Issue #75 — Staging separato e dati sintetici

## Contesto

REQ-37/38: ambiente staging/test logicamente separato dalla produzione per integrazione e
collaudo; niente dati personali reali in sviluppo/test salvo autorizzazione.

**Stato misurato (2026-12-11):**
- Audit esistente: `docs/audit/issue-75-staging-and-synthetic-data-audit.md` (external-blocked, evidence-needed)
- CI usa MySQL effimero nel job (`.github/workflows/test.yml`), ma non gira (#62)
- Nessun host/database staging persistente separato dalla produzione
- Database `*_test` sullo stesso server, account con privilegi ampi (incidente 2026-10-20: test ha ricreato `quaeris_data_test`)
- Factory/seeder esistono ma non garantiscono assenza PII reali
- `.env.testing` assente; `.env.example` e `.env` presenti
- Nessun runbook promozione staging → produzione

## Decisione

**external-blocked.** Non si può provisionare infrastruttura dal repo. Deliverable di questo batch:
1. Runbook operativo in `Modules/Xot/docs/runbook-staging-synthetic-data.md` (creato qui)
2. Template richiesta formale al provider hosting per staging dedicato
3. Procedura dati sintetici (utilizzando factory esistenti, NO dump produzione)
4. Test Pest esistente per "no real emails in factory/seeder" (non duplicato)
5. Matrice REQ-37/38 aggiornata — proposta in SHARED-FILE PROPOSALS (docs/contracts/)

## File creati

- `Modules/Xot/docs/runbook-staging-synthetic-data.md` — runbook completo
- `Modules/Xot/docs/templates/richiesta-staging-dedicato.md` — template formale

**File esistenti (non duplicati):**
- `docs/audit/issue-75-staging-and-synthetic-data-audit.md` — audit (evidenza non dimostrata)
- `docs/audit/maintenance-log.md` — registro manutenzioni
- `Modules/Quaeris/database/factories/` — factory Customer, Contact, SurveyPdf
- `Modules/Quaeris/tests/Feature/Gara/TestDataHasNoRealEmailsTest.php` — test no PII in factory

## Runbook sintetico

Vedi `Modules/Xot/docs/runbook-staging-synthetic-data.md` (contenuto sotto).

## Template richiesta formale (staging dedicato)

Vedi `Modules/Xot/docs/templates/richiesta-staging-dedicato.md`.

## Verifica

**Per integrazione centrale:**
```bash
# Nessun codice da lanciare (external-blocked).
# Quando staging è provisionato:
# 1. Verificare host/database separati
# 2. Eseguire test no-PII
# vendor/bin/pest Modules/Quaeris/tests/Feature/Gara/TestDataHasNoRealEmailsTest.php
```

## Blocco residuo esterno

**external-blocked** — serve:
1. Hosting provider: host/database staging separati con credenziali dedicate
2. Rotazione credenziali già esposte (account DB test con privilegi ampi)
3. CI funzionante (#62)
4. Runbook promozione verificabile (oggi solo `deploy.sh` che crea symlink asset)

**Condizione di completamento:** staging persistente separato, database con credenziali distinte,
dati sintetici verificati no-PII, runbook promozione documentato.

## Decisioni assunte

- NO dump produzione per staging: solo factory/seeder sintetici
- Test no-real-email esiste già (non duplicato)
- Runbook in modulo Xot (owner infra), non Quaeris
- Matrice REQ-37/38: proposta in SHARED-FILE PROPOSALS


---

## Fonte: `docs/stories/0199-issue-75-staging.story.md`

---
title: "Ambiente di staging separato e dati sintetici"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/75
status: external-blocked
date: 2026-12-11
owner_module: Xot
requirements:
  - REQ-37
  - REQ-38
---

# Issue #75 — Staging separato e dati di test senza dati personali

## Contesto

REQ-37/38: ambiente di staging/test logicamente separato dalla produzione per configurazione,
integrazione e collaudo; niente dati personali reali in sviluppo/test salvo autorizzazione del
gestore con misure di protezione.

**Stato verificato (2026-12-11, batch B8c):**
- Separazione oggi per host e tenant (`config/<host>/`), non per ambiente: nessun deploy/compose
  di staging nel repo.
- Locale: `.env.testing` presente con database dedicati
  (`DB_DATABASE=quaeris_data_test`, `DB_DATABASE_LIMESURVEY=quaeris_limesurvey_test`,
  utente `quaeris_user_test`) — separati dai DB applicativi, ma sullo stesso server MySQL.
- CI: workflow `.github/workflows/test.yml` con MySQL usa-e-getta nel job (issue #62: la CI «non
  gira» — stato da ricontrollare in integrazione).
- Non è verificabile da questo batch se i DB `*_test` contengano dati personali reali
  (vietato l'accesso DB in batch) né se l'account test possa eliminare DB altrui.

## Decisione

**external-blocked per il provisioning; deliverable doc in questo batch.** Creare uno staging
vero (host, database, credenziali separati) è un'operazione infrastrutturale fuori dal codice:
richiede hosting decision (#73/#69) e accesso al server. Inventare nel repo un compose di
staging non verificato darebbe falsa evidenza. Il deliverable onesto è il runbook di
provisioning e generazione dati sintetici qui sotto, più la verifica locale già possibile
(credenziali test separate nei nomi DB/utente in `.env.testing`).

**Runbook staging (da eseguire a sblocco hosting):**
1. Host separato (o stesso host, vhost+DB+utente distinti): `staging.<dominio>`, database
   `quaeris_staging`, `quaeris_limesurvey_staging` — mai gli stessi della produzione.
2. Utenti DB con privilegi solo sui propri database (`GRANT ... ON quaeris_staging.*`,
   `quaeris_limesurvey_staging.*`); nessun `DROP DATABASE` su schema altrui. Rotazione delle
   credenziali già condivise in `.env.testing` storici (password riusate tra ambienti).
3. Deploy dal branch `dev` (mai dalla produzione), migrazioni + seed sintetici, smoke test
   login/MFA/export prima del via libera alla promozione.
4. **Generazione dati sintetici**: script dedicato (da scrivere a sblocco, non ora) che crea
   anagrafiche finte (nomi/codici fiscali generati), rilevazioni e risposte complete; oppure
   copia dalla produzione con anonimizzazione irreversibile (hash degli identificativi,
   rimozione email/telefoni) approvata dal gestore. Mai dump produzione → test in chiaro.
5. **Promozione**: configurazioni e nuove integrazioni si collaudano in staging; checklist in
   `docs/audit/runbook-dr.md` + questo runbook; rollback via `artisan down` con annuncio (#171).
6. **Caso eccezionale** (dati reali autorizzati): autorizzazione scritta del gestore, accesso
   limitato, cancellazione a fine collaudo, registrazione nel log manutenzioni (#171).

## Implementazione (questo batch)

- Questa story (include il runbook operativo sopra).
- Nessun codice modificato: `.env.testing` non va editato in batch (credenziali), lo staging
  non si provisiona da codice.

## Verifica

**Per integrazione centrale / a sblocco hosting:**
```bash
# 1. Utenti DB test limitati ai propri database (verifica su server, non in batch):
#    SHOW GRANTS per quaeris_user_test: solo quaeris_data_test.*, quaeris_limesurvey_test.*
# 2. Contenuto DB *_test: verificare assenza dati personali reali (conteggi su contacts/users)
# 3. CI: workflow test.yml verde (#62 dipendenza attiva)
```

## Blocco residuo esterno

**external-blocked** — serve:
1. Decisione hosting (#73/#69): dove vive lo staging, chi lo amministra.
2. Creazione host/DB/utenti separati + rotazione credenziali esposte (operazione server).
3. Verifica contenuto DB `*_test` (accesso DB vietato in batch).
4. CI funzionante (#62): senza CI verde, il «test» in staging locale non è un gate.

**Condizione di completamento:** staging raggiungibile con credenziali separate, dataset
sintetico generato da procedura scritta, promozione collaudata una volta end-to-end.

## Decisioni assunte

- Nessun compose/config di staging inventato nel repo finché l'hosting non è deciso.
- `.env.testing` locale: nomi DB/utente già separati — da completare con verifica GRANT e
  rotazione password a sblocco.
- Dati sintetici generati, mai dump produzione in chiaro su ambienti non autorizzati.


---

## Fonte: `docs/stories/0200-issue-76-security-hardening.story.md`

---
document_type: story
updated: 2026-12-16
title: "Issue #76 — Security hardening e tracciabilità degli accessi"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/76"
status: "in-progress"
owner: "Xot/User/Activity"
---

# Story — Security hardening e tracciabilità degli accessi

## User story

Come gestore della piattaforma, voglio che accessi, cookie, header e limiti di richiesta
siano protetti e verificabili, così da rispettare REQ-27 e REQ-33 senza rompere Filament,
Livewire o i client API.

## Acceptance criteria

1. Gli header di sicurezza sono presenti su web, API e pagine dei pannelli Filament.
2. Le API non ricevono il controllo CSRF destinato alle pagine web.
3. I log di autenticazione sono leggibili dal solo gestore competente e non modificabili.
4. La policy password effettiva è forte e il login/recupero password hanno rate limit.
5. Il prune dei log è schedulato senza doppia esecuzione e senza prompt interattivo.
6. La configurazione di produzione documenta cookie Secure, HttpOnly, SameSite e durata.
7. Restano tracciate separatamente le evidenze che richiedono staging/hosting o aggiornamento
   delle dipendenze; nessuna di queste viene dichiarata completata senza prova.

## Evidence map

| AC | Evidenza |
|---|---|
| 1–2 | `bootstrap/app.php`, `SecurityHeadersMiddleware`; pannelli modulo in `XotBasePanelProvider`; panel `admin` in `XotBaseMainPanelProvider` (2026-12-15); test `Xot/tests/Unit/Http/SecurityHeadersTest.php` e `Xot/tests/Unit/Providers/MainPanelSecurityHeadersTest.php` |
| 3 | `User/AuthenticationLogPolicy`, `ScopeAuthenticationLogsToViewerAction`, test Quaeris dedicato |
| 4 | `User/PasswordData`, rate limit Filament e `LoginWidget` |
| 5 | `routes/console.php` con `onOneServer()` e `withoutOverlapping()` |
| 6 | `config/session.php` e variabili documentate in `.env.example` |
| 7 | Issue #76: staging/browser, hosting e audit dipendenze ancora aperti |

## Non-scope

Non si forza `SESSION_SECURE_COOKIE=true` nell'esempio HTTP locale e non si aggiornano
`composer.lock` o pacchetti npm senza una revisione separata degli advisory e una run CI.

## Verification

Audit locale eseguito il 2026-12-11 sul worktree condiviso:

- `php -l` è passato su middleware, bootstrap, provider Filament, `PasswordData`, policy,
  action di isolamento e scheduler.
- La verifica statica conferma la separazione header/CSRF: `SecurityMiddleware` è sul gruppo
  `web`, `SecurityHeadersMiddleware` su `api` e sui pannelli Filament.
- `vendor/bin/pest Modules/Xot/tests/Unit/Http/SecurityHeadersTest.php` non parte: il bootstrap
  Pest si interrompe perché `laravel/tests/` non esiste; non è quindi evidenza di test verdi.
- `composer audit --locked` non ha rilevato vulnerabilità, ma termina con exit 1 per il pacchetto
  abbandonato `symplify/rule-doc-generator-contracts`; la decisione di sostituzione/upgrade va
  trattata separatamente.
- `npm audit --omit=dev` non è eseguibile nel root Laravel perché manca un lockfile npm; non si
  inventa un risultato aggregato per i package dei moduli.

Restano gate operativi o decisionali:

- prova browser su staging/sito reale degli header, CSP, Filament e Livewire;
- conferma hosting HTTPS e valori effettivi di `SESSION_SECURE_COOKIE` e della durata sessione;
- scelta e gestione del pacchetto Composer abbandonato;
- lockfile/scope npm da definire prima di rendere ripetibile un audit npm.

Nessun gate esterno viene dichiarato completato senza la relativa evidenza. Nessuna issue viene
chiusa da questa story.

## Aggiornamento 2026-12-11 — batch B2

### Contesto

L'audit dipendenze è stato rieseguito il 2026-12-11 (`composer audit --locked` da
`laravel/`): **nessun advisory aperto**; resta 1 pacchetto abbandonato dev
(`symplify/rule-doc-generator-contracts`, nessun replacement suggerito). I 25 advisory del
2026-12-01 sono rientrati con l'aggiornamento del lockfile (filament v5.12.5,
livewire v4.4.12, laravel v13.46.0 da `composer.lock`).

### Decisione

L'AC 6 (cookie di sessione documentati) è coperta dal runbook operativo
[`../../../User/docs/security-hardening-runbook.md`](../../../User/docs/security-hardening-runbook.md):
valori attesi in produzione (`SESSION_SECURE_COOKIE=true`, `SESSION_ENCRYPT=true` solo su
HTTPS), comandi di verifica degli header su sito/API/pannelli e checklist staging.
Nessun valore è stato imposto nel repo: `.env.example` resta per lo sviluppo HTTP locale.

### Implementazione

- Runbook nuovo in `Modules/User/docs/security-hardening-runbook.md` (ambiente,
  verifica header, audit composer ripetibile, punti aperti npm/abbandonato).
- Nessun codice modificato: header, throttle, password e audit sono già implementati e
  coperti dai test esistenti (`Xot/tests/Unit/Http/SecurityHeadersTest.php`,
  `Modules/Quaeris/tests/Feature/Gara/AuthenticationLogVisibilityPerCustomerTest.php`).

### Verifica (integrazione centrale)

1. Su staging/produzione: eseguire la checklist del runbook (header con `curl`,
   giro browser completo Filament/Livewire, cookie di sessione effettivi su HTTPS).
2. Decidere la sorte del pacchetto abbandonato (rimozione/upgrade del tooling dev).
3. Definire lo scope npm (lockfile) prima di dichiarare un audit npm ripetibile.
4. Aggiornare la retention dei log di accesso solo con accordo Viveracqua (#165): oggi 365
   giorni di difetto, cancellazione automatica non reversibile.

## Aggiornamento 2026-12-15 — panel admin

### Contesto

I pannelli dei moduli mandano gli header di sicurezza perché
[`XotBasePanelProvider`](../../app/Providers/Filament/XotBasePanelProvider.php)
registra `SecurityHeadersMiddleware` dopo i middleware di Filament e prima di
`authMiddleware`. Il pannello `admin` non estende quel provider: lo costruisce
[`XotBaseMainPanelProvider`](../../app/Providers/Filament/XotBaseMainPanelProvider.php),
e il suo stack si fermava a `DispatchServingFilamentEvent`. Le pagine di `/admin`
restavano senza CSP, HSTS e X-Frame-Options (REQ-33, issue #76). L'audit del
2026-12-11 diceva «pannelli Filament» e copriva solo i pannelli modulo.

### Decisione

Stessa classe e stesso punto dello stack dei pannelli modulo. La policy degli header
non cambia. Restano fuori `SESSION_SECURE_COOKIE`, `bootstrap/app.php` e gli altri pannelli.

### Implementazione

- `XotBaseMainPanelProvider`: `SecurityHeadersMiddleware` nello stack `middleware`,
  dopo `DispatchServingFilamentEvent`, prima di `authMiddleware`.
- Test di lettura del sorgente, senza boot applicativo:
  [`MainPanelSecurityHeadersTest`](../../tests/Unit/Providers/MainPanelSecurityHeadersTest.php).

### Verifica

Eseguita il 2026-12-15 da `laravel/`, solo sui file PHP toccati:

- `vendor/bin/pint` su provider e test: passed.
- `vendor/bin/phpstan analyse --no-progress` sugli stessi file: nessun errore.
- `vendor/bin/pest --test-directory=Modules/Xot/tests` sul test nuovo esce 1 prima
  delle asserzioni: `phpunit.xml` chiede il coverage e Xdebug non è in modalità
  `coverage` (`XDEBUG_MODE=coverage ... has to be set`). Con `XDEBUG_MODE=off` e
  `--no-coverage` il test passa: 1 test, 3 asserzioni. L'asserzione non è stata
  indebolita. Il test non avvia l'applicazione.

Restano esterni, e non chiudono il controllo di gara: prova browser o staging di header,
CSP, Filament e Livewire; `composer audit`.

## Il pannello admin deve potersi caricare

Gli header erano già nello stack, ma la classe non passava il parse: tre marker di merge
nel menu profilo. Senza classe, `/admin` non registra `SecurityHeadersMiddleware` e il
gestore non arriva alla pagina da cui attiva il secondo fattore.

Risoluzione: restano i due riferimenti (ADR 0047 e la story MFA facoltativa). L'URL del
profilo si calcola al render del menu, non durante il boot del provider: a quel punto le
rotte non ci sono e `getUrl()` fallirebbe. Il link `#` del debug tenancy è stato scartato
perché toglieva quella pagina. Password policy e throttle non sono stati riaperti.

## Aggiornamento 2026-12-16 — ripresa swarm

Story: `docs/stories/issue-76-security-hardening-header-password-throttle.story.md`.
Gap chiusi: regola password sul componente centrale `PasswordData` (prima solo
`EditProfile` la applicava), `getFormSchema()` allineato alla policy, unpkg in
CSP `style-src` (leaflet.css della mappa UI era bloccato), worker/manifest
espliciti. Test nuovi eseguiti: HSTS solo HTTPS, login panel `admin`, throttle
429 login web, policy password su componente e validator. Restano esterni
staging/browser, cookie produzione e retention #165.


---

## Fonte: `docs/stories/0201-eloquent-collection-alias.story.md`

---
title: "Eloquent Collection sempre importata come EloquentCollection"
type: story
module: Xot
status: done
updated: 2026-12-14
issue: 431
related:
  - ../adr/0056-eloquent-collection-sempre-con-alias.md
---

# Eloquent Collection sempre importata come EloquentCollection

## Richiesta (Marco, 14/12/2026)

«Quando facciamo `use Illuminate\Database\Eloquent\Collection;` facciamo sempre
`use Illuminate\Database\Eloquent\Collection as EloquentCollections;` — capisci da solo il perché.»

Assunzione dichiarata: alias **`EloquentCollection`** (singolare), come i 31 file che già lo usavano e come Laravel
stesso nel framework; il plurale nel messaggio è letto come refuso (una classe è una collezione). Se serve il plurale,
il cambio è meccanico (test + stesso script).

## Perché

Vedi ADR Xot 0056: due classi `Collection` con contratti diversi; il nome nudo nasconde quale, crea conflitti quando
servono entrambe e confonde generics PHPStan e Pint.

## Fatto

- 119 file convertiti in 17 moduli/temi con uno script basato su `token_get_all` (import, identificatori non preceduti
  da `->`/`::`/`function`, docblock; non i nomi qualificati né le stringhe): 533 sostituzioni, `php -l` su tutti.
- PHPStan sugli stessi 119 file: 49 errori prima e 49 dopo, identici (preesistenti).
- Pint: non eseguito sull'intero file per non riformattare righe altrui; 4 file ora mostrano `fully_qualified_strict_types`
  perché il nome `Collection` è diventato libero per i FQCN scritti a mano (Support o Staudenmeir): pulizia da story a parte.
- `PivotContract`: allineato anche il commento che rendeva «usato» l'import.
- Gate `Modules/Xot/tests/Unit/Architecture/EloquentCollectionAliasTest.php`: fallisce senza la conversione, passa con.


---

## Fonte: `docs/stories/0202-export-filter-state-merge-parity.story.md`

---
document_type: story
updated: 2026-12-16
title: "MergeListTableFilterStateAction — parity export canali"
status: done
date: 2026-11-25
module: Xot
qmd: "bmad story MergeListTableFilterStateAction export_xls export_xlsx parity"
related:
  - ../adr/0076-export-filter-state-merge-parity.md
---

# MergeListTableFilterStateAction

## Context and Problem Statement

export_xls mergeava getTableFilterState; export_xlsx no. Come unificare?

## Decision Drivers

- Stesso array filtri a getXlsFields
- Helper generico per nome filtro

## Considered Options

- Solo ExportXlsAction — rifiutato
- Action Xot condivisa — scelta

## Decision Outcome

Chosen: **`MergeListTableFilterStateAction`** in ExportXlsAction + XotBaseExporter::getColumns.

### Consequences

- Good, because parity canali
- Neutral, because job async resta su options

### Confirmation

Pest source + PHPStan

## Acceptance Criteria

- [x] Action + ADR 0042
- [x] Entrambi i canali
- [x] Pest + PHPStan

## Esito

Pest: MergeListTableFilterStateActionTest **2 passed**
PHPStan: Action + ExportXlsAction + XotBaseExporter — **[OK]**
Sprint: `Xot/0176-export-filter-state-merge-parity` → done


---

## Fonte: `docs/stories/0203-merge-markers-xot-cms-recovery.story.md`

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
  - ./0236-fleet-blocking-merge-conflict-markers.story.md
  - ./0231-git-conflicts-docs-markers-24.story.md
  - ./0366-git-config-files-collision-sweep.story.md
  - ../../../Activity/docs/stories/0015-php-conflict-markers.story.md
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
| `Lang/docs/adr/0005-lang-owns-localization-data.md` | stub `superseded` (stage 3) | il canone `0005-lang-owns-localization-data.md` esiste in `MERGE_HEAD`; regola «un lato ha il frontmatter, vince» e BMAD «collegare o marcare superseded» |
| Contenuto del lato locale non coperto altrove | portato in `Lang/docs/adr/0002-translation-key-shape.md`, sezione Conferma | la frase «quattro segmenti dopo `::`… placeholder coincidono» e la regola «chiamanti e cataloghi nello stesso cambiamento» erano assenti da `0002` e `0005` |
| `Lang/docs/adr/README.md` | **non mio**: lock di Codex («Resolve git collisions», 11:03) | risolto da Codex alle 11:04 |

Esito:

- 9 merge commit locali (con `Refs laraxot/base_trade_fila5#5`) e Lang chiuso da Codex; nessun `MERGE_HEAD` residuo.
- Audit marker su tutti i repo: 0 file `.php`, `.blade.php`, `.json` con marker; nessun path `UU`.
- Verificato sul `HEAD` di Lang, Cms e Xot che le risoluzioni siano sopravvissute (regola ripresa, `$panelAssets`, `PanelMixin`).
- **Nessun push**: la guardia di bashscripts vieta commit e push con un merge fallito, e il push lo fa il sync. Da fare con lo script del progetto.
- Causa non rimossa: lo script di sync resta la fonte dei marker. Un'altra esecuzione può riprodurli.


---

## Fonte: `docs/stories/0204-design-for-reuse-standing-order.story.md`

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
  - ../../../Rating/docs/adr/0005-xls-fields-grouped-by-type.md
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

## Fonte: `docs/stories/0205-getxlsfields-mixed-contract.story.md`

---
document_type: story
updated: 2026-12-16
title: "getXlsFields — contratto misto path/label (SSoT Xot)"
status: done
date: 2026-11-25
module: Xot
qmd: "bmad story getXlsFields mixed contract ExportXls CollectionExport philosophy"
related:
  - ../adr/0044-getxlsfields-mixed-contract.md
  - ../adr/0076-export-filter-state-merge-parity.md
  - ../../../IndennitaResponsabilita/docs/adr/0001-xls-export-includes-compila-evaluations.md
---

# getXlsFields — senso e contratto

## Context and Problem Statement

L’utente chiede di capire a fondo `getXlsFields` sulle Filament Resource: non è
`getTableColumns`, è il catalogo Excel. Come formalizzare il senso e il formato
misto così che ogni host (IR, Performance, …) lo riusi senza reinventarlo?

## Decision Drivers

- Un contratto per export_xls e export_xlsx
- Label Compila esplicite vs TransArray host
- Documentazione grepabile (ADR), non solo memoria

## Considered Options

- Solo memoria pdf-xls-export — insufficiente come SSoT formale
- ADR Xot 0044 sul contratto misto — scelta

## Decision Outcome

Chosen: **ADR Xot 0044** + story; IR già thin con `getXlsFieldsForYear`.

### Consequences

- Good, because filosofia e tabella entry int/string sono canoniche
- Bad, because Resource con docblock `list<string>` restano da allineare

### Confirmation

Pest source IR CompilaParity + Xot stub; PHPStan IR Resource

## Acceptance Criteria

- [x] ADR 0044 MADR
- [x] INDEX Xot
- [x] Test allineati a `getXlsFieldsForYear`
- [x] Pest + PHPStan scope

## Esito

Pest: 8 passed (29 assertions) — GetXlsFieldsContractTest + GetXlsFieldsCompilaParityTest + RatingDataGetXlsFieldsGroupedByTypeTest  
PHPStan: IR Resource + RatingData + CollectionExport OK (0 errors)  
Sprint: `Xot/0178-getxlsfields-mixed-contract` → done

## Analisi approfondita 2026-11-25 15:16

Utente: «quello che esce sull'xls … c'e' getXlsFields … analizza meglio …
capisci il senso».

Senso confermato in ADR 0044: catalogo Excel ≠ tabella UI; formato misto;
pipeline GetEffective → Resource → CollectionExport/Exporter; inventario
moduli (IR dinamico RatingData; ICL/Progressioni/Ptv flat; Performance criteri
inline = debito riuso). Memoria `xls-export-is-getxlsfields` allineata a 0044.


---

## Fonte: `docs/stories/0206-ignore-node-modules-vendor-in-packages.story.md`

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
  - ./0266-merge-markers-xot-cms-recovery.story.md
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

## Fonte: `docs/stories/0207-phpstan-modules-zero-mergefile-markers.story.md`

---
document_type: story
updated: 2026-12-16
title: "PHPStan Modules zero — merge-file markers fleet cleanup"
status: done
date: 2026-12-01
module: Xot
qmd: "bmad story phpstan modules zero merge-file conflict markers fleet cleanup swarm"
related:
  - ../adr/0015-mixed-solo-come-ultima-spiaggia.md
  - 0149-phpstan-modules-zero-swarm.story.md
---

# PHPStan Modules zero — merge-file markers fleet cleanup

## Context and Problem Statement

I commit "." del 2026-12-01 (056e428d14, 5c0858b47e) hanno committato il output di
`git merge-file` eseguito da una sync tra checkout `_bases/` diversi: 864 file in
HEAD con marker `<<<<<<<`/`>>>>>>>` e 231 file con marker `.merge_file_*` solo nel
worktree. PHPStan falliva al bootstrap (`syntax error, unexpected token "<<"`).

Obiettivo: zero marker in `laravel/Modules/**/*.php`, PHPStan Modules senza
errori, senza perdere lavoro WIP non correlato (reorg docs in corso).

## Decision Drivers

- Il lato "ours" di `git merge-file` = contenuto di questo checkout = autorevole.
- Il lato "theirs" = versione di un altro `_bases/` checkout = da scartare.
- Per i file con marker annidati (doppi passaggi merge-file) l'ultimo blob
  pulito in storia è la risoluzione precedente riuscita.
- PHPStan level max, nessun baseline, nessun `@phpstan-ignore`.

## Acceptance criteria

- [x] Zero file `.php` con marker in `laravel/Modules` (2026-12-01).
- [x] `phpstan analyse Modules` → 0 errori, exit 0, verificato il 2026-12-01.
- [x] File non-PHP con marker: 1087 → **0** repo-wide (2026-12-01, `rg '^<{7,}|^>{7,}'` = 0; ours-ricorsivo + blob pulito + fix frontmatter + strip orfani).
- [x] Pest gate documentato: `NoConflictMarkersInCodeTest` passa; gli altri test mirati non sono conclusivi perché `TestDatabaseGuard` rifiuta `10.100.200.53` e due asserzioni docs rilevano debito preesistente. Nessun test ha toccato il database remoto.

## Giro 2026-12-01

- Root cause: marker `.merge_file_*` producevano il parse error di bootstrap; il codice PHP è stato risolto preservando il contenuto valido.
- Correzioni semantiche PHPStan: payload ANPR tipizzato e validato, contratti Filament di `HasXotTable` esplicitati, fixture di test tipizzate con PHPDoc.
- Verifica finale: `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules` → `[OK] No errors`.
- Prompt PHP architettura: corretti due riferimenti documentali obsoleti verso l'ADR User numerato; `qmd update` resta da eseguire dopo la stabilizzazione dei docs concorrenti.

## Notes

- Resolver canonico: `bashscripts/templates/github/ai_conflict_resolver.py`
  (140 file risolti; 532 nested/malformed + 410 dirty saltati).
- 36 file PHP risolti manualmente: 23 con lato ours (verificato vs blob storici),
  13 con ultimo blob pulito (c4ff0df34/d24d597f8/5ebda7174/1ed54f34f).
- `phpstan.neon`: esclusi `Modules/*/lang/**/test*.php` (file gitignored locali).
- Debito legacy scoperto (non toccato): `Modules/User/database/Database/Migrations/`
  duplicata vs `database/migrations/` + decine di migration con stesso nome.


---

## Fonte: `docs/stories/0208-gara-dipendenze-con-segnalazioni-di-sicurezza.story.md`

---
created: 2026-12-04
document_type: story
updated: 2026-12-16
title: "Dipendenze con segnalazioni di sicurezza: aggiornate di patch"
status: done
date: 2026-12-02
module: Xot
related:
  - ../../../CloudStorage/docs/stories/0001-boot-classmap-google-apiclient.story.md
qmd: "composer audit filament symfony vulnerabilita lock patch dependabot issue 68 REQ-33"
---

# Dipendenze con segnalazioni di sicurezza: aggiornate di patch

## Context and Problem Statement

`composer audit --locked` segnalava 25 avvisi di sicurezza su 13 pacchetti `filament/*` e
`symfony/*`, e Dependabot e' spento sui due repo principali (laraxot/module_quaeris_fila5#68).
Come si porta il lock fuori dagli avvisi senza trascinare cambi di versione non richiesti?

## Decision Drivers

- il lock tracciato e' quello che va in produzione
- solo patch: nessun cambio di comportamento atteso
- il lock dipende dal merge-plugin: un aggiornamento fatto male toglie i `require-dev` dei moduli

## Considered Options

- `composer update` dei soli pacchetti segnalati, vincolati alla patch, con `--minimal-changes`
- `composer update` di `filament/*` e `symfony/*` senza vincoli
- aspettare Dependabot

## Decision Outcome

Chosen: **aggiornamento mirato e vincolato**, because senza vincoli `symfony/http-foundation`
saliva a 8.2.0 (minor).

### Consequences

- Good, because `composer audit --locked` non riporta piu' avvisi di sicurezza.
- Good, because cambiano 19 pacchetti, tutti di patch: Filament 5.12.0 -> 5.12.4, Symfony
  8.1.10/11 -> 8.1.12/13. Stessi 381 pacchetti, stesso `content-hash`.
- Bad, because senza Dependabot il prossimo avviso si scopre solo lanciando l'audit a mano.
- Neutral, because resta il pacchetto abbandonato `symplify/rule-doc-generator-contracts`,
  per il quale `composer audit` esce ancora con codice 1.

### Confirmation

`composer audit --locked`, confronto del lock con `HEAD` pacchetto per pacchetto e
`composer validate`, il 2026-12-02. PHPStan e test: quelli di CI sulla PR; il job Pest di CI
resta verde anche con test falliti, quindi non fa da prova.

Due trappole, se si rifa': `composer update --dry-run` mostra 93 rimozioni che non esistono (il
merge-plugin non unisce i `require-dev`), e in un worktree `coolsam/panel-modules` prende come
versione il nome del ramo se manca `COMPOSER_ROOT_VERSION=dev-dev`.

## Acceptance Criteria

- [x] Nessun avviso di sicurezza da `composer audit --locked`
- [ ] Dependabot alerts accesi su `base_quaeris_fila5` e `module_quaeris_fila5` (proprietario)
- [ ] Verificati i tre avvisi `vite` su `module_xot_fila5` (proprietario)
- [ ] Decisione su `.github/dependabot.yml` per gli aggiornamenti di versione

## Esito

Lock aggiornato. La issue resta aperta: i riquadri rimasti richiedono i permessi di
proprietario del repository.


---

## Fonte: `docs/stories/0209-merge-laraxot-dev-adr-index-contract-naming.story.md`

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
  - ../../../Notify/docs/stories/0019-merge-laraxot-dev-contract-not-interface.story.md
  - ../../../User/docs/stories/0001-merge-laraxot-dev-tenant-scope-policy.story.md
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

## Fonte: `docs/stories/0210-mfa-configurabile-per-dominio.story.md`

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
  - ../../../User/docs/stories/0001-merge-laraxot-dev-tenant-scope-policy.story.md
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

## Aggiornamento 2026-12-04: base_trade_fila5

- Segnalazione: su `http://192.168.1.40:8000/trade/admin` si finiva su `multi-factor-authentication/set-up`.
- Cause: `config/local/trade/xra.php` senza la chiave (vale `required`); migrazione delle colonne 2FA non applicata.
- Scritta la chiave (`optional`) il sito andava in 500: la stringa non veniva convertita nell'enum perche' `make()`
  gira prima dei cast globali di laravel-data. Aggiunto `#[WithCast(EnumCast::class)]`.
- Applicate in avanti, additive: `2026_12_02_000001_add_otp_expires_at_to_users_table`,
  `2026_12_03_200000_add_app_authentication_columns_to_users_table`.
- Verifica: login 200, `multi-factor-authentication/set-up` 404, `/trade/admin` 302 al login; Pest sui test 2FA verdi,
  piu' `XotDataMultiFactorModeTest` (la stessa condizione senza cast riproduce l'errore).
- Non verificato: la sezione 2FA nella pagina profilo vista da un utente collegato.


---

## Fonte: `docs/stories/0211-mfa-facoltativa-personale2022.story.md`

---
created: 2026-12-03
document_type: story
updated: 2026-12-16
title: "MFA facoltativa sul dominio personale2022 e attivabile dal profilo del pannello principale"
status: done
date: 2026-12-02
module: Xot
epic: auth/mfa
related:
  - 0210-mfa-configurabile-per-dominio.story.md
  - ../adr/0047-mfa-mode-per-domain.md
qmd: "MFA multi factor authentication facoltativa optional personale2022 prov tv local xra.php set-up redirect profilo XotBaseMainPanelProvider dominio"
---

# MFA facoltativa su personale2022

## Context and Problem Statement

Su `personale2022.prov.tv.local` il login porta a `/progressioni/admin/multi-factor-authentication/set-up`.
Il dominio legge `config/local/tv/prov/personale2022/xra.php` (verificato con `GetTenantConfigPathAction`),
che non ha `multi_factor_authentication`, quindi vale il default `required` (story 0182, ADR 0047).
L'utente chiede MFA **facoltativa** e configurabile per dominio.

Facoltativa ha senso solo se l'utente puo' attivarla: la gestione MFA di Filament sta nella pagina profilo, che
esiste solo nel pannello principale `/admin` (`XotBaseMainPanelProvider::profile()`), e quel pannello non applica
la modalita' MFA (non estende `XotBasePanelProvider`). Con la sola config, "optional" = nessuno puo' attivarla.

## Decision Drivers

- Configurazione per dominio nel file esistente `xra.php` (nessun file nuovo).
- Un'unica fonte della modalita' per tutti i pannelli, `XotData::$multi_factor_authentication`.
- Nessun cambio per i domini che non dichiarano la chiave, salvo chiudere il buco di `/admin` (sotto).

## Considered Options

1. Solo `xra.php` = `optional` (MFA non attivabile da nessuna parte).
2. **`xra.php` = `optional` + `ApplyMultiFactorAuthenticationToPanelAction` anche nel pannello principale** (scelta).
3. Aggiungere `->profile()` a ogni pannello modulo (tocca tutti i pannelli, profilo duplicato).

Nota emersa in analisi: il pannello `admin` ha `profile=false` (`->profile(null, true)` non registra pagine); il profilo
reale e' `User\MyProfilePage`, senza gestione MFA. Va quindi aggiunta anche li' (schema `multiFactorAuthenticationForm`,
stesso componente di Filament `SetUpRequiredMultiFactorAuthentication`).

## Decision Outcome

Chosen: **opzione 2**.

### Consequences

- Good, because su personale2022 nessun redirect forzato; chi vuole attiva l'MFA da `/admin/profile` e i pannelli
  modulo la chiedono al login solo a chi l'ha attivata.
- Bad, because sui domini `required` anche `/admin` ora impone il set-up (prima era aggirabile da li'): e' un
  cambio di comportamento, voluto.

### Confirmation

- `SERVER_NAME=personale2022.prov.tv.local php artisan route:list --path=multi-factor`: nessuna route `set-up` obbligata.
- Pest `Modules/Xot/tests/Unit/Actions/Panel/ApplyMultiFactorAuthenticationToPanelActionTest.php` + PHPStan Xot.

## Esito

- `config/local/tv/prov/personale2022/xra.php`: `multi_factor_authentication => optional`.
- `XotBaseMainPanelProvider`: applica `ApplyMultiFactorAuthenticationToPanelAction` (modalita' del dominio).
- `User\MyProfilePage` + `my-profile.blade.php`: sezione "Autenticazione a due fattori (2FA)" quando il pannello ha MFA.
- Verifiche (CLI con `SERVER_NAME`):
  - personale2022: tutti i pannelli `mfa=true required=false`; route `set-up` = 0; profilo renderizzato con la sezione 2FA, utente non modificato.
  - ptvx (`disabled`): profilo senza sezione 2FA.
  - dominio senza chiave (`required`): route `set-up` presenti, ora anche `admin/multi-factor-authentication/set-up` (cambio voluto).
- Pest: `Xot/tests/Unit/Providers/MainPanelMultiFactorAuthenticationTest.php` 3/3, `ApplyMultiFactorAuthenticationToPanelActionTest.php` 6/6. PHPStan ok, Pint ok.
- Non verificato: il flusso completo nel browser (attiva app, scansiona QR, login con codice).

## Verifica indipendente (opencode, 2026-12-02)

- `SERVER_NAME=personale2022.prov.tv.local php artisan tinker`: `mode=optional`, `tenant=local/tv/prov/personale2022`.
- Tutti i pannelli (incluso `progressioni::admin`): `hasMultiFactorAuthentication=1`, `isMultiFactorAuthenticationRequired=0`.
- `php artisan route:list --path=multi-factor`: nessuna route `set-up` → nessun redirect forzato.
- Pest: `MainPanelMultiFactorAuthenticationTest` 3 passed / 6 assertions; `ApplyMultiFactorAuthenticationToPanelActionTest` 6 passed / 11 assertions.
- PHPStan sui 3 file (MainPanelProvider, PanelProvider, Action): `[OK] No errors`; `php -l` OK.
- Commit: config root `18d94af8f5`; provider Xot `156fcc922`.
- Residuo: il flusso browser di attivazione 2FA (QR + codice) non è stato esercitato; la sezione è resa da `MyProfilePage` quando il pannello ha MFA.


---

## Fonte: `docs/stories/0212-sheets-export-maatwebsite-3x.story.md`

---
document_type: story
updated: 2026-12-16
title: "Export Excel a piu' fogli: Interface Maatwebsite\\Excel\\Concerns\\Export not found con maatwebsite/excel 3.x"
status: done
date: 2026-12-02
module: Xot
epic: export/xls
related:
  - ../adr/0044-getxlsfields-mixed-contract.md
qmd: "Interface Maatwebsite Excel Concerns Export not found SheetsExport WithMultipleSheets maatwebsite excel 3.x 4.x polyfill class_alias export xls piu fogli schede personale2022"
---

# SheetsExport e maatwebsite/excel 3.x

## Context and Problem Statement

Export Excel delle schede (`personale2022.prov.tv.local/progressioni/admin/schedas`, anno 2026): 500
`Interface "Maatwebsite\Excel\Concerns\Export" not found` in `SheetsExport.php:13`.

L'export a piu' fogli (un foglio per `type`, commit Xot e49219214 del 2026-12-02) fa
`SheetsExport implements Export, WithMultipleSheets`. `Concerns\Export` esiste solo da maatwebsite/excel 4.x
(dove `Excel::download(Export $export)` lo richiede e `WithMultipleSheets` non lo estende). Xot dichiara
`"maatwebsite/excel": "^3.1"` e `composer.lock` e' gitignored: lo sviluppo ha 4.0.7, il server 3.x.

## Decision Drivers

- Il server deve funzionare senza `composer update` (non fattibile da qui, e cambia dipendenze).
- Stesso codice valido su 3.x e 4.x; nessun cambio a `ExportXlsAction`.
- Nessuna interfaccia di Concerns presente in entrambe le versioni estende `Export` in 4.x senza effetti sull'export.

## Considered Options

1. Togliere `Export` (rompe la 4.x: `download()` lo tipizza).
2. Ripiegare su un foglio solo quando manca `Export` (perde la feature sul server).
3. **Alias: se `Concerns\Export` non esiste, `class_alias` verso l'interfaccia vuota `Xot\Contracts\ExcelExportPolyfillContract`** (scelta).
4. Allineare le versioni (constraint `^4` + lock versionato + `composer update` sul server): soluzione strutturale, fuori portata qui.

## Decision Outcome

Chosen: **opzione 3**, con l'opzione 4 segnalata come lavoro di infrastruttura.

### Consequences

- Good, because l'export a piu' fogli funziona sul server cosi' com'e' e in sviluppo.
- Bad, because l'alias definisce un nome nel namespace del vendor; se il server passa a 4.x non scatta (interface_exists true).
- Bad, because la divergenza 3.x/4.x resta: altri usi di API solo-4.x romperanno allo stesso modo.

### Confirmation

- `Xot/tests/Unit/Exports/SheetsExportMaatwebsiteCompatibilityTest.php` 2/2: 4.x implementa `Export`; 3.x simulata in un processo con autoloader senza `Export` → la classe si carica.
- Controprova: col file originale la stessa simulazione da `Interface "Maatwebsite\Excel\Concerns\Export" not found` (errore del server).
- xlsx reale 4.x (modelli in memoria, niente DB): 2 fogli, intestazioni tradotte, celle numeriche (tipo `n`).
- PHPStan/Pint ok. `ExportXlsSheetsByCollectionTest` non eseguibile qui (guardia DB remoto 10.100.200.53, preesistente).

## Esito

Fix in Xot; il server riceve la correzione al prossimo aggiornamento del modulo Xot. Non verificato sul server.

### Addendum 2026-12-11: conflitto committato risolto dal lato sbagliato

`SheetsExport.php` e il suo test erano committati con marker di conflitto (merge `laraxot/dev` in `dev`). Una
ripulitura automatica ha tenuto sempre il lato `laraxot/dev`, che non ha l'alias e fa implementare alla classe solo
`ExcelExportPolyfillContract`. Con maatwebsite/excel 4.0.7 (quello di `composer.lock` qui) `Excel::download(Export $export)`
avrebbe lanciato `TypeError` al click su Esporta. PHPStan lo segnalava (`argument.type` in
`ExportXlsSheetsByCollection`); i test no, perche' asserivano `instanceof ExcelExportPolyfillContract`.

Ripristinato il lato di `dev` (alias + `implements Export`); il test ora asserisce `instanceof Export`, vero su 3.x
(alias) e su 4.x (interfaccia reale). Controprova: la versione scartata non e' `Export` su 4.0.7 (`false`), quella
ripristinata si' (`true`). `SheetsExportMaatwebsiteCompatibilityTest` 2/2, PHPStan Modules 0 errori.

Aperto: la divergenza con `laraxot/dev` resta, e allo stesso sync il conflitto si ripresenta finche' l'alias non e' nel
modulo Xot upstream. Spingere nel repo del modulo e' una decisione del proprietario.


---

## Fonte: `docs/stories/0213-restore-maatwebsite-excel-v4-constraint.story.md`

---
document_type: story
updated: 2026-12-16
title: "Fix maatwebsite/excel ^4.0 in Xot composer.json dopo merge laraxot"
status: done
date: 2026-12-02
module: Xot
epic: deps/composer
qmd: "maatwebsite excel composer constraint merge revert export xls SheetsExport"
---

# Context and Problem Statement

Export XLS su `personale2022.prov.tv.local` falliva con `Interface "Maatwebsite\Excel\Concerns\Export" not found` (`SheetsExport`). Il merge `17d66330da` ha revertito `Modules/Xot/composer.json` da `^4.0` a `^3.1`, cancellando l'allineamento del commit `c3109b9028` (excel 4.x + phpspreadsheet 5.x).

# Decision Drivers

- Codice installato e vendor locale: `maatwebsite/excel 4.0.7` — `^3.1` lo esclude.
- `^4.0` era lo stato voluto pre-merge.

# Considered Options

1. Ripristinare `^4.0` (scelto).
2. Lasciare `^3.1` e downgrader codice (rifiutato: phpspreadsheet 5 richiesto da PHPStan).

# Decision Outcome

`Modules/Xot/composer.json`: `maatwebsite/excel: ^3.1 → ^4.0`.

# Consequences

- `composer update`/install sui deploy risolve 4.x; niente downgrade.
- Il deploy produzione deve comunque reinstallare le dipendenze: il package era assente nel vendor di `personale2022` (codice deployato, dep no).

# Confirmation

`git diff c3109b9028 HEAD -- Modules/Xot/composer.json` → solo questa riga divergeva; ora allineato.

# Esito

Ripristinato `^4.0`. Durante il cleanup il worktree conteneva una risoluzione incompleta di un altro agente
(`SheetsExport.php` con marker `.merge_file_*`, `use Export` rimosso e alias morto): il diff e' stato preservato in
`/tmp/opencode/sheets-export-uncommitted.diff` e il file e' stato riallineato a mano alla versione polyfill di
`5b14dc855`, senza `git checkout/restore`. Il test `builds a loadable multi-sheet export...` e' stato mantenuto.

# Acceptance Criteria

- [x] Constraint `^4.0` ripristinato
- [ ] `composer install` eseguito sul deploy (operazione server, fuori repo)


---

## Fonte: `docs/stories/0214-console-commands-autoregistration.story.md`

---
document_type: story
updated: 2026-12-16
title: "Comandi console autoregistrati: via gli elenchi a mano dai provider"
status: done
date: 2026-12-04
module: Xot
epic: architecture/providers
qmd: "story Xot 0186 console commands autoregistration provider _components.json module_dir AI Trade"
related:
  - ../adr/0048-console-commands-are-autoregistered.md
---

# Comandi console autoregistrati

## Context and Problem Statement

Segnalazione di Marco (2026-12-04): `TradeServiceProvider` registrava a mano i comandi che `XotBaseServiceProvider`
registra gia'. Lo stesso errore stava in Trade (due provider), AI e Xot; la causa era la cache `_components.json`
vecchia o vuota e, in AI, `$module_dir` non dichiarato.

## Decision Drivers

- Nessun comando deve sparire; nessun elenco duplicato.

## Considered Options

Vedi ADR Xot 0048.

## Decision Outcome

Via gli elenchi da `TradeServiceProvider`, `NotificationServiceProvider`, `AIServiceProvider` e `XotServiceProvider`;
`$module_dir` dichiarato in AI; cache di Xot (22), AI (7) e Trade (34) rigenerate.

## Consequences

- 421 comandi prima, tutti presenti; 7 in piu' (elenco nell'ADR 0048).
- Aperto: le rotte API di AI puntano a un controller inesistente (ADR 0048, Conseguenze).

## Confirmation

- `CommandAutoregistrationTest` e `ConsoleComponentsCacheTest`: 3 verdi.
- `php artisan list` confrontato prima e dopo: 0 comandi spariti, 7 nuovi.


---

## Fonte: `docs/stories/0215-adopt-madr-4.story.md`

---
document_type: story
updated: 2026-12-16
title: "ADR e story adottano MADR 4.0.0, con template ripristinato e gate Pest"
status: done
date: 2026-12-09
module: Xot
epic: docs-governance
decision-makers: [utente, claude-opus-5.5]
consulted: [adr.github.io/madr]
informed: [tutti i moduli e temi]
related:
  - ../adr/0049-adopt-madr-4.md
  - ../adr/0039-bmad-stories-use-madr.md
  - ../adr/0000-template.md
  - ./0000-template.story.md
  - ../../tests/Unit/Docs/AdrsAreMadrFormatTest.php
qmd: "story 0187 MADR 4.0.0 adozione ADR template 0000 ripristinato gate AdrsAreMadrFormatTest status superseded by ADR-NNNN debito story legacy"
---

# ADR e story adottano MADR 4.0.0, con template ripristinato e gate Pest

## Context and Problem Statement

L'utente chiede (2026-12-09) di studiare <https://adr.github.io/madr/> e adottarlo sempre. Misura sul codice: 108 ADR numerati, 89 con intestazioni italiane (regola 2 di ADR 0039), 13 MADR inglese, 6 fuori formato; `Xot/docs/adr/0000-template.md`, citato da 38 file, cancellato dal sync `17d66330da`; nessun test sul corpo degli ADR. Come si rende MADR 4.0.0 lo standard unico e verificabile senza riscritture di massa?

## Decision Drivers

* Standard pubblico alla lettera (MADR 4.0.0, 2024-09-17).
* Stessa grammatica per ADR e story.
* Gate meccanico con ratchet, nessuna riscrittura di massa.

## Considered Options

* ADR 0049 + template MADR 4.0.0 + gate Pest con debito congelato
* Migrare subito tutti gli 89 ADR italiani
* Solo documentazione, senza gate

## Decision Outcome

Chosen option: "ADR 0049 + template MADR 4.0.0 + gate Pest con debito congelato", because fissa lo standard per tutto il nuovo, rende il debito misurabile e rispetta la regola boy-scout.

### Consequences

* Good, because ogni ADR nuovo è verificato da Pest (sezioni, `Chosen option`, status MADR).
* Good, because il gate ha già trovato uno status non MADR (Xot ADR 0034), corretto in `"superseded by ADR-0007"`.
* Bad, because 89 ADR italiani restano da migrare al tocco.
* Good, because i 6 ADR fuori formato sono stati convertiti in MADR 4.0.0 (secondo passo, stesso giorno) e la lista di debito del gate è stata eliminata.

### Confirmation

`cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/AdrsAreMadrFormatTest.php` → 6/6 verdi insieme a `AdrFilenamesAreNumberedTest` (sezioni, `Chosen option`, status MADR, frontmatter YAML chiuso, basename numerato).

## More Information

* Supera parzialmente ADR-0039 (regola 2: intestazioni italiane per gli ADR).
* Debito trovato e lasciato fuori perimetro: `BmadStoriesAreMadrFormatTest` fallisce con 241 story legacy non MADR (molte in `Activity`, modificate nel working tree da un altro agente); `AdrFilenamesAreNumberedTest` falliva per 26 ADR non numerati: sistemato (vedi sotto). Il sync `17d66330da` ha cancellato anche ADR Xot numerati (0014, 0023, 0028, 0031, 0033, 0035…): da verificare se intenzionale (cfr. `d7fbbd38b`).
* `Modules/Xot/docs` ha 191 `.md`, sopra il tetto 100 di ADR 0045 (debito preesistente; questo lavoro aggiunge 3 file).

## Acceptance Criteria

- [x] ADR Xot 0049 in formato MADR 4.0.0
- [x] `Xot/docs/adr/0000-template.md` ripristinato come template MADR 4.0.0 completo
- [x] Template story allineato (Chosen option, RACI, Pros and Cons / More Information)
- [x] Gate `AdrsAreMadrFormatTest.php` verde
- [x] Second brain aggiornato + `qmd update`
- [x] Sprint key `Xot/0187-adopt-madr-4` in `docs/sprint-status.yaml`

## Esito

Pest: `AdrsAreMadrFormatTest` 5 passed. PHPStan: vedi chiusura. Sprint: Xot/0187-adopt-madr-4 → done.

### Conversione dei 6 ADR fuori formato (2026-12-09)

* `laravel/Modules/Sigma/docs/adr/0001-action-names-get-not-resolve.md` e `laravel/Modules/Progressioni/docs/adr/0011-action-names-get-not-resolve.md`: MADR con contesto, opzioni ed esito; ognuno copre solo il proprio modulo e rimanda a Xot ADR 0016.
* `laravel/Modules/Ptv/docs/adr/0004-idcolumn-filament-tables.md`: tolta la rinomina `Resolves*` → `Get*`, che è un'altra decisione (Ptv ADR 0003); corretti i link `related`. Trovate 9 `TextColumn::make('id')` in Ptv, poi sostituite con `IDColumn` in 9 file: PHPStan `Modules/Ptv` OK; Pest `IDColumnAnchorTest` 3/3. `BaseSchedasTableTest` non è stato eseguito: lo blocca la guardia sul DB remoto (`10.100.200.53`).
* `laravel/Modules/Ptv/docs/adr/0007-getxlsfields-is-the-scheda-export-contract.md`: aggiunte Decision Drivers, Considered Options, `Chosen option`, Confirmation.
* `laravel/Modules/Rating/docs/adr/0005-xls-fields-grouped-by-type.md`: lo stub è stato sostituito dal contenuto originale recuperato da git (`85b64b60b7`), con status `"superseded by ADR-0003"`. Aveva lo stesso numero 0003 del successore: rinumerato `0005-xls-fields-grouped-by-type.md`. Anche `rating-morph-model-type-dual-form-permanent.md`, che non aveva numero, è diventato `0006-…`; i link sono aggiornati in 13 file.
* `laravel/Themes/Zero/docs/adr/0004-presentation-only.md`: MADR minimale; rimanda a Zero ADR 0002, che sviluppa la regola.

### ADR non numerati ricresciuti dal sync (2026-12-09)

* 23 ADR senza numero in Lang, User, Media, UI e Activity erano copie vecchie (aggiornate il 21-24/11) di ADR numerati più recenti (26/11). Li ha reintrodotti il merge `laraxot/dev` del 2026-12-02, dopo che `d7fbbd38b` li aveva già cancellati. Sono stati eliminati e i link ripuntati al gemello numerato in 18 file; i registri storici (`UI/docs/digests/aliases-removed.md`) sono rimasti invariati.
* Unico contenuto che c'era solo nella copia vecchia: la sezione Verifica di `activity-audit-is-append-oriented.md`, portata in `Activity/docs/adr/0001-activity-audit-is-append-oriented.md` sotto Conferma.
* Eliminati anche 2 stub rotti con frontmatter `---title:` non valido e numero già occupato: `Lang/docs/adr/0009-cambio-lingua-con-url-localizzato.md` e `Media/docs/adr/0006-upload-temporanei-con-percorso-scopato-e-policy.md`. Eliminato anche `Activity/docs/adr/index-2.md`, indice vecchio duplicato di `index.md`.
* Rating: `rating-morph-model-type-dual-form-permanent.md` → `0006-…`.
* Nuovo controllo nel gate: frontmatter YAML chiuso.
* **Causa radice ancora aperta:** finché i repository `laraxot/dev` dei moduli contengono le copie vecchie, il prossimo sync le riporterà. Il gate le segnalerà; la cancellazione va propagata a monte con il push dei moduli.


---

## Fonte: `docs/stories/0216-bashscripts-git-objects-diet.story.md`

---
document_type: story
updated: 2026-12-16
title: "bashscripts: fuori da git runtime agenti e vendored di terze parti (7237 → 3200 file)"
status: done
date: 2026-12-09
module: Xot
epic: git-objects-slimming
decision-makers: [utente, claude-opus-5.5]
consulted: []
informed: [flotta fila5]
related:
  - ./0215-adopt-madr-4.story.md
  - ../../../../../bashscripts/ai/wiki/memories/adr-numbered-madr-template.md
qmd: "story 0188 bashscripts git oggetti troppi vendored gitignore todos shell-snapshots tasks runtime bmad gsd claude-flow skill terze parti credenziali oscurate"
---

# bashscripts: fuori da git runtime agenti e vendored di terze parti

## Context and Problem Statement

`bashscripts/.git` aveva 30.000 oggetti (23.223 blob, 6.507 tree, 89 commit) con 7.237 file tracciati, contro l'obiettivo < 10.000 oggetti per repo (memoria `git-slim-regrows-via-sync`). Il peso non era la storia (89 commit) ma il numero di file: `ai/` ne conteneva 6.822. Cosa va tolto da git, cosa si può unire e cosa non dovrebbe esserci?

## Decision Drivers

* In git solo ciò che è nostro e non si rigenera: regole, memorie, wiki, script, skill di progetto.
* Lo stato runtime degli agenti non è documentazione e può contenere dati sensibili.
* Le copie di terze parti si reinstallano con gli installer (BMAD, GSD, claude-flow, plugin Anthropic).
* Gli agenti leggono `.claude` → `bashscripts/ai/.agents`: lì i file devono restare sul disco.
* Nessuna riscrittura della storia (forward-only).

## Considered Options

* Untrack + `.gitignore` di runtime e vendored, file di `.agents` lasciati sul disco, copie morte in `wiki` cancellate
* Solo `ai/wiki/skills` (nessun impatto sugli agenti)
* Shallow/gc senza toccare l'albero

## Decision Outcome

Chosen option: "Untrack + `.gitignore` di runtime e vendored, file di `.agents` lasciati sul disco, copie morte in `wiki` cancellate", because è quanto l'utente ha scelto ("Tutto il vendored") e riduce l'albero del 56%; lo shallow da solo non regge, perché il sync fa ricrescere la storia.

Fatto (staged in `bashscripts`, non committato):

| Categoria | Percorsi | File |
|---|---|---|
| Runtime agenti | `ai/wiki/todos`, `ai/wiki/shell-snapshots`, `ai/wiki/context-mode/sessions`, `ai/{.agents,wiki}/tasks/<uuid>/`, `ai/.agents/snapshots/<hash>/` (repo git di checkpoint) | ~460 |
| Vendored in `.agents` (restano sul disco) | `skills/{bmad,bmod,gsd}*` (45), `get-shit-done`, `bmad-skills`, `command/`, `commands/{gsd,BMad,sparc,swarm,hive-mind,flow-nexus,github,…}`, `helpers/` (claude-flow) | ~2.100 |
| Copie morte in `wiki` (cancellate) | 288 skill di terze parti in `ai/wiki/skills/*/` (docx/pptx/xlsx Anthropic, impeccable, ckm, marketing…), `ai/wiki/commands/gsd`, sottocartelle di `ai/wiki/bmad-skills`, `ai/wiki/helpers` | ~1.700 |
| Unite | `ai/.agents/prompts` era un sottoinsieme esatto di `ai/wiki/prompts`: ora è un symlink | 89 |

Tenuti perché nostri: le 632 skill `.md` di primo livello in `ai/wiki/skills`, `bmad-planning-orchestrator` e `build-provenance-attestation` (personalizzate PTVX), gli 18 `.md` consolidati di `ai/wiki/bmad-skills` (richiamati da `00-TRIGGER_MAP.md`), `commands/bmad` (personalizzato), `gsd-local-patches`.

### Consequences

* Good, because l'albero passa da 7.237 a 3.200 file (2.924 blob distinti): un clone nuovo o uno shallow ha circa 3.600 oggetti, sotto il tetto di 10.000.
* Good, because l'indice QMD del wiki perde circa 1.700 file di terze parti che inquinavano le ricerche.
* Bad, because sulle altre macchine, dopo il sync, i file vendored spariscono dal disco: vanno rilanciati gli installer di BMAD (`npx bmad-method install`), GSD e claude-flow.
* Neutral, because i 30.000 oggetti già nella storia restano finché non si committa, si pusha e si rifà lo shallow del clone (memoria `git-slim-regrows-via-sync`).

### Confirmation

* `git -C bashscripts ls-files | wc -l` → 3200; `git -C bashscripts diff --cached --shortstat` → 4040 file, -603.412 righe.
* Nessun symlink rotto (`find . -maxdepth 4 -xtype l` vuoto) e nessun riferimento rotto nelle regole, eccetto uno in `bmad-workflow.md`, già corretto.

## More Information

* **Sicurezza:** in `ai/.agents/docs/agents-guide.md` (righe 723, 727, 740) e `ai/wiki/how-to/modules-ops.md:689` c'erano password DB reali in chiaro, presenti dal commit `947d0e26` (2026-11-25). Ora sono oscurate. I repository `laraxot/bashscripts_fila5` e `provtv/bashscripts_fila5` sono privati, ma le password restano nella storia: vanno ruotate.
* **Candidati non toccati (script o regole da confermare):** `fix/archive/nested-copy-2025` (40 script di risoluzione conflitti, copia annidata), `docs/superseded` (10), `ai/.agents/{windsurf,plugins,bmad-v6,skill-resources}` (192, probabilmente vendored), `trading/` e `design-comuni/` (fuori tema per bashscripts), i report una tantum alla radice di `ai/.agents` (`CLEANUP_COMPLETE.md`, `CONSOLIDATION_PLAN.md`, …).
* Duplicati residui: 280 blob condivisi da 484 path (`windsurf`, `bmad-v6`, `work-prompts` duplicati al loro interno).

## Acceptance Criteria

- [x] Runtime e vendored fuori da git, con `.gitignore`
- [x] Agenti funzionanti: i file di `.agents` sono ancora sul disco
- [x] Credenziali in chiaro oscurate
- [x] Commit + push di `bashscripts` (`e1f6bde7`, fatto dall'utente)
- [x] Shallow del clone dopo il push (0 ahead): `.git` da 71 MB / 30.500 oggetti a 15 MB / 3.332 oggetti
- [x] Sprint key `Xot/0188-bashscripts-git-objects-diet`

## Esito

Pest: non applicabile (solo tooling e docs). Shallow 2026-12-09: backup `.git` (tgz nello scratchpad di sessione), `fetch --depth=1 laraxot dev` con HEAD == `laraxot/dev`, `reflog expire` + `gc --prune=now --aggressive` + commit-graph → 15 MB, 3.332 oggetti, 1 pack, `fsck --connectivity-only` pulito. Rischio: un merge con copie a storia completa (`merge_remote_repo_2.sh`) fa ricrescere la storia; in quel caso si rifà lo shallow con 0 ahead. Sprint: Xot/0188-bashscripts-git-objects-diet → done.

### Mantenimento ≤ 20 MB (2026-12-09)

* Obiettivo dell'utente: `bashscripts/.git` ≤ 20 MB. Le cartelle ignorate possono ricomparire sul disco (in alcuni progetti servono); conta solo che non siano versionate. Nessun gate Pest: è stato rifiutato.
* Tutti i 3.949 percorsi eliminati sono coperti da `.gitignore` (`git check-ignore`). Fanno eccezione gli 89 di `ai/.agents/prompts`, oggi un symlink.
* `.gitignore` non basta da solo: un merge che porta file tracciati li reintroduce. Per questo c'è `bashscripts/tools/git/untrack-ignored.sh`: in dry-run elenca i file tracciati ma ignorati; con `--fix` esegue `git rm --cached` (i file restano sul disco) (lanciato a mano; niente git hook: l'utente non li vuole, hook rimosso). Controlla anche il peso: sopra `GIT_MAX_MB` (default 20) stampa la procedura di shallow. Primo uso: tolti 7 file di `trading/skills/vendor`.
* Rischio dello shallow (cfr. `tools/git/slim-module-theme-git.sh`): un merge con una copia che non discende dal commit di confine non trova un merge-base e i file diventano add/add. Rimedio: `git fetch --unshallow laraxot dev` prima di quel merge, poi rifare lo shallow.
