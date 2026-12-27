# product-stories-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/bmad/audit.md`

---
created: 2026-12-01
title: "Audit BMAD — User"
type: audit
status: review
updated: 2026-11-16
module: User
qmd: "audit BMAD User sintesi finding P0 P1 PHPStan Pest"
---

# Audit BMAD — User

SSoT dettagliata: [audits/user-audit.md](./audits/user-audit.md) · scopo: [purpose.md](domain-12.md#purpose-700e645eb4)

**In una frase:** chi è chi e cosa può fare: utenti, ruoli, permessi, team, OAuth, accesso ai pannelli.

**Lo scopo:** User risponde a tre domande e non ad altre: chi sei, cosa puoi fare, per conto di chi. Tutto il resto che si sa di una persona appartiene al dominio, non a User.

## Inventario misurato (2026-11-16)

| Voce | N |
|---|---:|
| PHP `app/` | 713 |
| Test PHP | 233 |
| Models | 123 |
| Policy | 39 |
| Resource | 37 (35 file `*Resource.php` ricontati il 2026-11-19) |
| Widget | 31 |
| Actions | 90 (di cui 83 in `app/Actions`, il resto in `app/Filament/**/Actions`) |
| Services | 0 |
| Migration | 83 |
| Lang IT | 264 |
| `->label('..')` letterali | 24 |
| `@phpstan-ignore` | 1 |
| Policy con `return true` | 8 (2026-11-16; ricontati il 2026-11-19: 4 file policy con `return true`) |
| Marker di conflitto | 0 |

## Top finding

- **P0-U1** `user::admin` scavalca `RolePolicy/PermissionPolicy/TeamPolicy` (before → true, verificato a runtime): escalation — `Xot/app/Models/Policies/XotBasePolicy.php:21; User/app/Models/Policies/RolePolicy.php`
- **P0-U2** `PermissionPolicy` view/create/update/delete = true (solo `viewAny` false) — `User/app/Models/Policies/PermissionPolicy.php:25,33,41,50`
- **P1-U3** 18 policy scrivono su DB durante l'autorizzazione (`hasPermissionToOrCreate`) — `User/app/Models/Traits/HasSpatiePermission.php:14`
- **P1-U4** `restaurant::admin` cablato nel core HR (`canAccessPanel`, `ADMIN_ROLES`) — `User/app/Models/BaseUser.php:~298,~318`; `ADMIN_ROLES` in `User/app/Models/Policies/BaseUserPolicy.php:27`

## Gate

- PHPStan `Modules/User`: **0 errori** (17:08).
- Pest: skip documentato: DB di test `10.100.200.53:3306` irraggiungibile (TCP chiuso) e `Xot/tests/Support/TestDatabaseGuard.php:63` rifiuta DB non `*_test`; i test con DB restano appesi al connect MySQL (timeout 150 s osservato). Nessun test contro il MySQL locale (dati sacri).
- Security/runtime: story figlie su finding P0/P1 dell'audit dettagliato.

## Seguito

[epics.md](domain-12.md#epics-b7fd8ae987) · [decision-log.md](product-stories-01.md) · [story](product-stories-03.md) · [piano](./piano-miglioramento.md) · [ECC](domain-05.md)


---

## Fonte: `docs/bmad/citizen-auth-flow-contract-07.md`

---
title: "User — contratto flusso autenticazione cittadino"
type: bmad-flow-contract
status: static-audit-complete-runtime-pending
module: User
created: 2026-10-07
updated: 2026-10-07
tags: [bmad, auth, registration, login, verification, citizen]
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/572"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/573"
related:
  - ../../../Fixcity/docs/bmad/citizen-journey-audit-2026-10-07.md
  - ../../../../Themes/Sixteen/docs/bmad/citizen-journey-presentation-contract-2026-10-07.md
---

# Contratto auth cittadino

## Flusso

`register -> consenso/validazione -> verifica email -> login -> intended URL -> area personale`.

Il modulo User possiede identità e autenticazione. Sixteen possiede la composizione
visuale delle pagine; Gdpr possiede i dati di consenso; Notify possiede la consegna.

## Evidenze

- Widget runtime: `Modules/User/Filament/Widgets/Auth/RegisterWidget.php` e `LoginWidget.php`.
- View pubbliche attive: `Themes/Sixteen/resources/views/pages/auth/register.blade.php`,
  `login.blade.php`, `verify.blade.php`.
- Test: `Modules/User/tests/Feature/UserAuthenticationTest.php`,
  `AuthComponentsTest.php`, `LoginTranslationParityTest.php` e route CMS.
- Redirect guest locale: `Modules/Fixcity/tests/Feature/Pages/TicketGuestLocaleRedirectTest.php`.

## Gap runtime

Il codice e i test statici dimostrano componenti e contratti, ma non dimostrano da soli
la registrazione completa, la mail di verifica, il login con account verificato e il
ritorno alla URL intended. Questi passaggi devono essere collaudati in un ambiente con
database e mail sink funzionanti.

## Gate

- form registrazione: errori inline, consenso obbligatorio, password e duplicati;
- verifica: link valido, link scaduto, reinvio limitato;
- login: credenziali errate, account inattivo/non verificato, remember, intended;
- lingua: `it`, `en`, `de`, `es`, nessun testo hardcoded nella pagina attiva;
- accessibilità: label, focus, error summary, tastiera e target 44px.


---

## Fonte: `docs/bmad/citizen-auth-flow-contract.md`

---
title: "citizen-auth-flow-contract.md"
status: superseded
source_of_truth: false
qmd: "superseded stub bad rename recovery citizen-auth-flow-contract.md"
superseded_by: related dated original under docs/
updated: 2026-11-17
---

<!-- recovery from broken basename `citizen-auth-flow-contract-.md` after docs-guardian mass rename -->

Stub: il contenuto utile resta nei path datati ripristinati da HEAD. Questo file evita nomi `*-.md`.



---

<!-- Contenuto unito da citizen-auth-flow-contract-.md (rimozione date dai nomi file, issue #64) -->

Vedi [citizen-auth-flow-contract.md](product-stories-01.md).


---

<!-- Contenuto unito da citizen-auth-flow-contract-07.md (rimozione date dai nomi file, issue #64) -->

# Contratto auth cittadino

## Flusso

`register -> consenso/validazione -> verifica email -> login -> intended URL -> area personale`.

Il modulo User possiede identità e autenticazione. Sixteen possiede la composizione
visuale delle pagine; Gdpr possiede i dati di consenso; Notify possiede la consegna.

## Evidenze

- Widget runtime: `Modules/User/Filament/Widgets/Auth/RegisterWidget.php` e `LoginWidget.php`.
- View pubbliche attive: `Themes/Sixteen/resources/views/pages/auth/register.blade.php`,
  `login.blade.php`, `verify.blade.php`.
- Test: `Modules/User/tests/Feature/UserAuthenticationTest.php`,
  `AuthComponentsTest.php`, `LoginTranslationParityTest.php` e route CMS.
- Redirect guest locale: `Modules/Fixcity/tests/Feature/Pages/TicketGuestLocaleRedirectTest.php`.

## Gap runtime

Il codice e i test statici dimostrano componenti e contratti, ma non dimostrano da soli
la registrazione completa, la mail di verifica, il login con account verificato e il
ritorno alla URL intended. Questi passaggi devono essere collaudati in un ambiente con
database e mail sink funzionanti.

## Gate

- form registrazione: errori inline, consenso obbligatorio, password e duplicati;
- verifica: link valido, link scaduto, reinvio limitato;
- login: credenziali errate, account inattivo/non verificato, remember, intended;
- lingua: `it`, `en`, `de`, `es`, nessun testo hardcoded nella pagina attiva;
- accessibilità: label, focus, error summary, tastiera e target 44px.


---

## Fonte: `docs/bmad/decision-log.md`

---
title: "Decision log — SuperAdmin widget"

title: "Decision log: SuperAdmin widget"
type: decision-log
module: User
status: active
related:
  - ./project-context.md
  - ./livewire-widget-project-context.md
  - ./brainstorming.md
  - ./livewire-widget-brainstorming.md
  - ./architecture.md
  - ./livewire-inventory.md
  - ./epics.md
---

# Decision log — SuperAdmin Livewire → Filament widget

  - ./filament-blueprint.md
updated: 2026-10-26
tags: [docs, user, bmad]
qmd: "decision log   superadmin livewire → filament widget user"

# Decision log: User

**Scopo:** User e' il confine di identita' del cittadino e dell'operatore (auth, OAuth localizzato, profilo, RBAC/tenant): i temi vestono le pagine, Fixcity/Gdpr possiedono dominio e consensi, User possiede login/registrazione e i contratti Filament/Socialite.

## Hub (solo link)

- Standing PHPStan: [phpstan-modules-zero-standing-order](../../../Xot/docs/wiki/reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab)
- `graphify-out/`: [graphify-out-gitignore](../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#graphify-out-gitignore-e95f5cad3b)
- UI admin/FO auth: [filament-blueprint.md](product-stories-01.md)

## [2026-10-20] Gate PHPStan Modules zero; Filament blueprint SSoT UI admin

- **Decisione:** gate `analyse Modules` a zero; auth/OAuth/widget e Resource User si progettano solo via [filament-blueprint.md](product-stories-01.md) (XotBase, chiavi Lang, PHPStan alla sorgente).
- **Track:** hub sopra.

## [2026-10-20] Google OAuth FO = route con `lang` + binding controller corretto

- **Perché:** da `/it/auth/login` il cittadino deve andare a
  `/it/auth/login/google` (stesso contesto lingua; callback
  `GOOGLE_REDIRECT_URI` con `/it/`).
- **Cosa:** `oauth.redirect` = `{lang}/auth/login/{provider}`. Bottone Sixteen e
  widget usano `route(..., ['lang' => $locale])`. I fallback Folio sono stati
  rimossi (DCP-269, vedi sotto). I controller dichiarano
  `string $lang, string $provider` e tipizzano `Illuminate\Http\Request`
  (non la Facade): altrimenti `$provider` riceve `it`.
- **Non fare:** `route('oauth.redirect')` senza `lang`; OAuth in new tab;
  stub Folio che abortisce 404 sul callback localizzato; Facade `Request`
  negli `__invoke` OAuth.
- **Piano:** [oauth-login-locale-fix](../../../../Themes/Sixteen/docs/bmad/plans/oauth-login-locale-fix.md);
  [google-auth-login.md](product-stories-01.md).

## [2026-10-20] Google: giro completo nella lingua del cittadino (DCP-269)

- **Perché:** `GOOGLE_REDIRECT_URI` è unico (`/it/…/callback`): chi parte da `/en/` rientrava in italiano; un provider o una lingua inventati davano 500
  o una lingua fantasma; un `abort(404)` nei fallback Folio rompeva `route('login')` in tutta l'app.
- **Cosa:** vincoli su `{lang}` e `{provider}` in `routes/socialite.php`; lingua d'ingresso in sessione (`SESSION_LANG_KEY`) ripristinata dal callback;
  `RedirectToLoginAction` rimanda a `/{lang}/auth/login`; chiavi `login-failed`/`user-not-allowed`/`registration-not-enabled` anche in en/es;
  rimossi i 4 fallback Folio.
- **Non fare:** `abort()`/`redirect` al livello superiore di una vista Folio; ridefinire `GOOGLE_REDIRECT_URI` per lingua senza registrare ogni URI in Google Cloud Console.
- **Aperto fuori dal codice:** credenziali Google reali in produzione (oggi `client_id` segnaposto). Story:
  [dcp-269](domain-12.md#dcp-269-login-google-localizzato-e-rientro-nella-lingua-stor-b40ba0872a).

## [2026-10-20] Password login rivelabile = Filament `revealable()`

- **Perché:** su `/it/auth/login` il cittadino deve poter mostrare/nascondere la
  password senza un toggle Alpine del tema.
- **Cosa:** `UserForm::getLoginFormSchema()` tiene
  `TextInput::make('password')->password()->revealable()`. Suffix action
  Filament (`showPassword` / `hidePassword`). Il tema Sixteen veste solo il
  flex dell'occhio nello shell `.auth-login-card` (lo sheet FO non dipinge
  `.fi-input-wrp` in `data-dc`).
- **Non fare:** toggle custom, `type` Alpine a mano, Resource nel tema.
- **Guardrail:** `LoginPasswordRevealableTest`; blueprint
  [filament-blueprint.md](product-stories-01.md); docs Filament
  [revealable password inputs](https://filamentphp.com/docs/5.x/forms/text-input#revealable-password-inputs).

## [2026-10-19] Schema `users` in UserData, connessione `user`

- **Perché:** la registrazione inserisce `type` (Parental, `customer_user`).
  Su `fixcity.eu` la connessione `user` puntava a `fixcity_data`, la cui
  tabella `users` non ha `type`. Gli utenti stanno su `fixcity_user`.
- **Senso:** `UserData` è la tabella `users` che si può leggere.
  `createColumns` la crea intera. `updateColumns` è lo stesso elenco e
  aggiunge una colonna solo se manca. Non è un secondo DTO di creazione
  e non è un catalogo di closure.
- **Cosa:** `UserData` dichiara le colonne. La migration
  `create_users_table` non ha `$model_class`: dal nome file
  `XotBaseMigration` risolve `Modules\Fixcity\Models\User`.
  L'alias host `config/eu/fixcity` si risolve nel tenant canonico
  `local/fixcity`, l'unica config che Laravel carica.
- **Non fare:** aggiungere `type` alla tabella legacy di `fixcity_data`.
  Non creare una migration per un campo. `2026_10_18_133309_create_users_is_active_column`
  faceva `Schema::table` su `fixcity_data` e si fermava perché `is_active` c'era già.
  Il campo vive in `UserData::updateColumns`. Il file è `.php.old`: Laravel non lo carica, la storia resta.

## [2026-10-18] UserContract boundary nei consumer Auth

- **Perché:** confrontare / tipizzare `BaseUser` lega il consumer all'astratta
  interna; Fixcity (e altri tenant) possono fornire un `User` concreto che
  implementa `UserContract` senza che il consumer conosca la gerarchia.
- **Cosa:** `RecordAuthenticationLogAction` tipizza
  `UserContract&HasAuthentications`; listener Login/Failed/OtherDevice usano
  `instanceof UserContract` (+ `HasAuthentications`), mai `instanceof BaseUser`.
- **Docs:** [`../wiki/concepts/usercontract-boundary.md`](domain-13.md#usercontract-boundary-17f576fd0c),
  [`../bmad-second-brain.md`](domain-02.md), Xot
  `user-contract-boundary`, Sixteen D18.
- **Guardrail:** `RecordAuthenticationLogActionTest` (source contract).

## [2026-10-18] Login i18n: chiavi mancanti su FO

- **Sintomo prod:** `user::auth.login.google.button.text` e
  `pub_theme::accessibility.title.text` grezzi su `/it/auth/login`.
- **Fix:** contratto `.text` per accessibilità (it/en/de/es); DE non deve
  riscrivere `login.google` senza `button`; `login.php` senza placeholder
  inglesi (`Missing…`, `authenticate`); login FO senza helper_text di
  `user_form` (solo label).
- **Guardrail:** `AuthLoginTranslationContractTest` include
  `login.google.button.text`.

## [2026-10-18] Login i18n: catalogo unico per il contratto della vista

**Decision:** la vista Sixteen `components/pages/auth-login.blade.php` e il
widget Filament condividono il contratto `user::auth.login.*`. Ogni lingua
servita (`it`, `en`, `de`, `es`) deve fornire i nodi `.text` per titolo,
intro, social, submit, password dimenticata, registrazione e stato loading,
oltre a `auth.actions.login.success/error`.

**Rationale:** i cataloghi contenevano forme incompatibili (stringa semplice,
array con `.text`, chiavi duplicate e catalogo `login_widget` incompleto).
Laravel risolve l'ultima chiave PHP duplicata: una traduzione presente solo
nella prima definizione è quindi assente a runtime. Il test di contratto copre
tutte e quattro le lingue e 80 asserzioni.

**Filament Blueprint:** `LoginWidget` resta thin; schema/etichette restano
nella SSoT `user_form`, mentre `login_widget` contiene solo il contratto dei
campi ausiliari. Nessuna label hardcoded: anche il pulsante Google usa il
catalogo `auth`.

# Decision log: SuperAdmin Livewire → Filament widget

## [2026-09-21] Superman / Clark Kent, gli altri SVG restano

**Decision:** il toggle usa `user::superman` (`superman.svg`) e `user::clark-kent` (`clark-kent.svg`). Non si cancellano `superadmin.svg`, `negate-superadmin.svg`, `user-super-admin.svg`, `user-negate-super-admin.svg`, `superman.svg`, `clark-kent.svg`.

**Rationale:** super-admin è l’identità svelata; negate-super-admin è lo stesso privilegio sotto mentite spoglie. Occhiali vs cappa si leggono a 16px. Filename con `user-` nel modulo `user` diventano `user-user-*` e non si usano nel `icon=`. Nessuno scudo/logo registrato: outline originale.

## [2026-09-21] Vista convenzionale, niente pin `$view`

**Decision:** una sola blade `super-admin.blade.php`. `XotBaseWidget::resolveView()` + `GetViewByClassAction` la trovano da sole. Rimossa `super-admin-toggle`.

**Rationale:** DRY. Il pin esisteva solo perché la vista convenzionale aveva perso il prefisso `user-`. Sistemata quella, il secondo file era rumore. Test: asserire il path dello scudo (`M12 3l7 3v5c0…`), non un generico `<svg>` (il loading indicator di `icon-button` è già un SVG).

## [2026-09-21] Icone Filament = set auto-registrato `user-`

**Decision:** `x-filament::icon-button` con `user-superadmin` / `user-negate-superadmin`. I nomi senza prefisso (`super-admin`) cercano il set default: `blade-icons.fallback` è `''`, quindi bottone vuoto senza errore.

**Rationale:** [Filament 5 icons](https://filamentphp.com/docs/5.x/styling/icons) + [icon-button](https://filamentphp.com/docs/5.x/components/icon-button). Custom SVG = `{prefix}-{filename}`. Qui prefix = `user`. Stroke `currentColor` sul root, come Heroicon: il panel non ha `viteTheme()`, solo classi `fi-*`.

## [2026-09-21] Emblema hero outline, non corona ruotata

**Decision:** il toggle SuperAdmin usa due SVG originali outline (`user-super-admin` / `user-negate-super-admin`): scudo a goccia, anello-nucleo, fulmine. Attivo = nucleo acceso + flare; negato = stesso scudo spento + barra. Animazione CSS dentro la SVG, spenta con `prefers-reduced-motion`. Vista `super-admin-hero` perché i nomi `@svg('user::svg…')` non esistono nel set Blade Icons (`prefix-filename`).

**Rationale:** privilegio elevato = emblema da supereroe, non un pezzo degli scacchi né un logo registrato. Outline + `currentColor` resta chrome Filament. Il moto è ambientale (respiro), non un loader.

## [2026-09-21] Due icone distinte, non re ruotato

**Decision:** il toggle SuperAdmin nel user menu usa due SVG di dominio già nel modulo (`user-superadmin` corona / `user-negate-superadmin` corona barrata), colori Filament `warning` / `danger`. Si abbandona `fas-chess-king` + `rotate-180`.

**Rationale:** lo stesso glifo ruotato è un rebus, non uno stato. Il re degli scacchi è un pezzo di gioco; il ruolo è privilegio elevato vs privilegio revocato. La corona è il metaforo giusto; la barra è il “no” universale. Le SVG esistevano già inutilizzate: DRY. Il marcatore di test passa da `rotate-180` a `data-super-admin-state`. FR-001 e [ux-design.md](domain-12.md#ux-design-e30e2dc4b5) aggiornati; trait e hook invariati.

## [2026-09-21] Track Quick Flow

**Decision:** questo slice è Quick Flow (4 story, un epic). Si producono comunque brief, PRD, architecture, UX, tech-spec perché l’utente ha chiesto il pacchetto BMAD completo, restando su scope piccolo.

**Rationale:** requisiti chiari, un modulo, nessun DB nuovo. Un PRD Enterprise sarebbe rumore.

## [2026-09-21] Widget via render hook, non dashboard

**Decision:** il widget si monta solo su `PanelsRenderHook::USER_MENU_BEFORE` (oggi `panels::user-menu.before`). Non entra in `$panel->widgets()` / griglia dashboard.

**Rationale:** è un controllo di identità nel chrome del panel, non un KPI. `discoverWidgets` su `Modules/User/app/Filament/Widgets` lo troverebbe: `static $isDiscovered = false`.

## [2026-09-21] XotBaseWidget, non XotBaseSchemaWidget

**Decision:** niente form. Un click sull’icona chiama `toggleSuperAdmin()` e redirect 303 sulla URL corrente.

**Rationale:** oggi il Livewire non ha schema. `XotBaseSchemaWidget` è per form/auth. DRY: non inventare un form per un toggle.

## [2026-09-21] Business logic resta sul profilo

**Decision:** nessuna Action nuova. Si continua a chiamare `XotData::make()->getProfileModel()->toggleSuperAdmin()`.

**Rationale:** il trait `IsProfileTrait` è già la SSoT (scambio `super-admin` ↔ `negate-super-admin`). Duplicare in una Action sarebbe teatro.

## [2026-09-21] AdminPanelProvider è l’unico punto di montaggio

**Decision:** la story 9.2 tocca **solo** `AdminPanelProvider.php`. Si sostituisce `Blade::render("@livewire('profile.super-admin')")` con il FQCN del widget. L’hook `team.change` non si tocca.

**Rationale:** due hook distinti sullo stesso `USER_MENU_BEFORE`. Mescolarli in una story crea conflitti di lock.

## [2026-09-21] GitHub issue/discussion

**Decision:** tracciamento reale su `laraxot/module_user_fila5`: issue [#100](https://github.com/laraxot/module_user_fila5/issues/100), discussion [#101](https://github.com/laraxot/module_user_fila5/discussions/101). Ogni story 9.x e 10.x punta a questi due URL.

**Rationale:** [016-github-issue-discussion-in-every-story.md](../../../../../docs/wiki/rules/016-github-issue-discussion-in-every-story.md). `gh` autenticato il 2026-09-21.

## [2026-09-21] Campagna widget-only (14 Livewire)

**Decision:** inventario completo in [livewire-inventory.md](product-stories-01.md). Epic 9 resta SuperAdmin; Epic 10 chiude team, social (widget esistente), gemelli auth, DeleteAccount, Privacy/Terms. Nessun PHP in questa sessione.

**Rationale:** il 500 `filament-jet` è un fallimento di **contenitore**, non di un solo componente. Due stack UI sullo stesso chrome sono un rischio di identità.

## [2026-09-21] Gemello esistente batte classe nuova

**Decision:** `SocialLoginWidget` e i widget Auth coprono Cluster B. 10.2/10.3 ritirano HTTP, non riscrivono login.

**Rationale:** ADR-C002. Un terzo login è un bug di sicurezza.

## [2026-09-21] ViewCopyAction vietata in render

**Decision:** nessun `ViewCopyAction` nei componenti UI User dopo Epic 10.

**Rationale:** mutazione disco a request. Theming = deploy, non `render()`.

## [2026-09-21] Riconciliazione analisi parallele

**Decision:** un canone [livewire-inventory.md](product-stories-01.md). Epic 9+10. Niente Epic 11. Niente `ButtonsWidget`. I file `conversion-inventory`, `advantages-*`, `consolidation-*` e le story `10.1.socialite` / `11.1` sono stub.

**Tenuto:** categoria chrome vs pagina; grep Notify vendor; 403 post-click vs `canView`; Buttons/Change non 500 oggi; security delete; ritiro HTTP dopo smoke; gap route FO vs panel su SocialLoginWidget.

**Scartato:** widget senza round-trip Livewire; `/admin` ancora rotto; UI/Lang in questa campagna; Socialite P3; nuova classe social 1:1; 303 team come epic proprio.

## [2026-09-21] Icone SuperAdminWidget invisibili — root cause morph map

**Sintomo:** `SuperAdminWidget` renderizzava `<div>` vuota per utenti super-admin — le icone `@svg('user-super-admin')`/`user-negate-super-admin` non apparivano mai nel chrome `USER_MENU_BEFORE`.

**Root cause (verificata, non ipotizzata):** `IsProfileTrait::isSuperAdmin()` chiama `$this->user->hasRole('super-admin')`, dove `Profile::user` risolve `Modules\Quaeris\Models\User` (la user class canonica, `XotData::getUserClass()`). La morph map registrata da `TenantServiceProvider::buildMorphMap()` leggeva `config('morph_map')` con `'user' => Modules\User\Models\User` (classe padre) — Quaeris\ServiceProvider la mappava correttamente a `Quaeris\Models\User` in `boot()`, ma il provider Tenant sovrascriveva dopo. Risultato: `Quaeris\User::getMorphClass()` = FQCN, mentre `model_has_role.model_type` contiene `'user'` → query `roles()` filtrava il morph sbagliato → ruoli invisibili → widget vuoto.

**Decision:** in `buildMorphMap()` forzare `$typedMap['user'] = XotData::make()->getUserClass()` dopo il loop config — la chiave 'user' è sempre la classe canonica dell'install, mai la voce stantia. Allineato `config/localhost/morph_map.php`.

**Data debt:** `model_has_role` contiene ancora 40 righe con `model_type='Modules\Quaeris\Models\User'` (scritte prima del fix) — richiedono `UPDATE model_has_role SET model_type='user' WHERE model_type='Modules\Quaeris\Models\User'`. Non eseguita: scrittura DB da approvare.

**Verifica:** tinker — `getMorphClass()='user'`, `isSuperAdmin()=true`, widget renderizza `data-super-admin-state` (LEN 2293).

**Rationale:** regola contract-pattern — i morph alias devono puntare alla classe canonica, non a superclassi. Il fix è nel punto singolo di costruzione della mappa, non per-callsite.

## [2026-09-21] Icone SuperAdminWidget invisibili: root cause morph map

**Sintomo:** `SuperAdminWidget` renderizzava `<div>` vuota per utenti super-admin: le icone `@svg('user-super-admin')`/`user-negate-super-admin` non apparivano mai nel chrome `USER_MENU_BEFORE`.

**Root cause (verificata, non ipotizzata):** `IsProfileTrait::isSuperAdmin()` chiama `$this->user->hasRole('super-admin')`, dove `Profile::user` risolve `Modules\Quaeris\Models\User` (la user class canonica, `XotData::getUserClass()`). La morph map registrata da `TenantServiceProvider::buildMorphMap()` leggeva `config('morph_map')` con `'user' => Modules\User\Models\User` (classe padre): Quaeris\ServiceProvider la mappava correttamente a `Quaeris\Models\User` in `boot()`, ma il provider Tenant sovrascriveva dopo. Risultato: `Quaeris\User::getMorphClass()` = FQCN, mentre `model_has_role.model_type` contiene `'user'` → query `roles()` filtrava il morph sbagliato → ruoli invisibili → widget vuoto.

**Decision:** in `buildMorphMap()` forzare `$typedMap['user'] = XotData::make()->getUserClass()` dopo il loop config: la chiave 'user' è sempre la classe canonica dell'install, mai la voce stantia. Allineato `config/localhost/morph_map.php`.

**Data debt:** `model_has_role` contiene ancora 40 righe con `model_type='Modules\Quaeris\Models\User'` (scritte prima del fix): richiedono `UPDATE model_has_role SET model_type='user' WHERE model_type='Modules\Quaeris\Models\User'`. Non eseguita: scrittura DB da approvare.

**Verifica:** tinker: `getMorphClass()='user'`, `isSuperAdmin()=true`, widget renderizza `data-super-admin-state` (LEN 2293).

**Rationale:** regola contract-pattern: i morph alias devono puntare alla classe canonica, non a superclassi. Il fix è nel punto singolo di costruzione della mappa, non per-callsite.

## [2026-09-22] Campagna "module-excellence" additiva, non sovrascrittura

**Decision:** aperta una nuova campagna BMAD in `docs/bmad/` con prefisso
`module-excellence-*` (product-brief, prd, architecture, brainstorming) e
Epic 12/13/14 aggiunti in coda a [epics.md](domain-12.md#epics-b7fd8ae987), invece di
riscrivere `prd.md`/`architecture.md`/`product-brief.md`/`brainstorming.md`
esistenti (che restano scoped a Epic 9 SuperAdmin, come da
[README.md](domain-12.md#readme-5ed3023f34)).

**Rationale:** i file senza prefisso sono gia' la SSoT di una campagna in
corso (9.8 in-progress, 10.4 blocked) con lock attivi di altre sessioni.
Sovrascriverli avrebbe cancellato requisiti in uso. La richiesta utente
("studia a fondo il modulo User... perfezione assoluta") ha uno scope
whole-module, non Epic-9-scoped: merita artefatti propri, collegati ma
distinti, sullo stesso pattern gia' visto in questo file per la campagna
Livewire (`livewire-widget-*` prefix accanto ai file scoped Epic 9).

**Perche' Epic 12 e non 11:** l'epic 11 esiste gia' come story singola
(`11.1.team-change-widget.story.md`, correttamente `superseded_by:
10.1`) — numero occupato anche se la story e' superseded. 9 e 10 sono

10.1`): numero occupato anche se la story e' superseded. 9 e 10 sono
attivi. Il primo numero libero verificato e' 12.

**Quali doc sono canone vs candidati a pulizia futura (non eseguita in
questa sessione):**
- Canone: tutto cio' che e' citato da `module-excellence-prd.md` con
  fonte esplicita (grep, comando eseguito, lettura diretta).
- Candidati a una futura story di pulizia (Epic 12, non eseguita qui):
  i 270 file `*phpstan*.md` corrotti (originali vanno tenuti, i
  duplicati rigenerati da script rotto vanno elencati per cancellazione
  manuale futura), `docs/permissions.md` attuale (contenuto di un altro
  modulo, va sostituito non semplicemente cancellato), `docs/scopo.md`
  (duplicato di `purpose.md`).

**Scope esplicito:** solo documentazione. Nessun file di codice toccato,
nessuna story esistente (9.x/10.x/11.1) rinumerata o cancellata, nessuna
azione DB. Le 24 nuove story sono tutte `status: backlog`.

**Fonte:** 5 ricerche parallele in sola lettura (`Agent
subagent_type: fork`), 2026-09-22 — dettaglio completo in

subagent_type: fork`), 2026-09-22: dettaglio completo in
[module-excellence-brainstorming.md](domain-12.md#module-excellence-brainstorming-4ebf3802b0).

## [2026-09-22] Riconciliazione numerazione con campagna gemella perfection

**Decision:** scoperta a posteriori una seconda campagna whole-module
(`perfection-*`, stesso scope di `module-excellence`, prodotta in parallelo
senza coordinamento — verosimilmente un fork Agent della stessa richiesta

senza coordinamento: verosimilmente un fork Agent della stessa richiesta
utente). Nessun file di `module-excellence` toccato: Epic 12-14 restano suoi.
La campagna `perfection` ha rinumerato il proprio draft (Epic 12-16 →
15-19, mai promosso a file story individuali) per evitare collisione,
mantenendo Epic 11 (sicurezza) invariata. Dettaglio completo in
[perfection-decision-log.md](product-stories-01.md).

**Rationale:** stesso principio gia' applicato sopra per Epic 12 vs 11 —

**Rationale:** stesso principio gia' applicato sopra per Epic 12 vs 11 -
primo numero libero verificato sul filesystem, non assunto dall'indice
`epics.md`. Le due campagne restano additive fra loro come lo sono verso
Epic 9/10.

## [2026-09-22] Riconciliazione con la campagna concorrente "perfection-" (sessione parallela)

**Sintomo:** verifica finale (Fase C del piano) ha trovato, oltre ai 24 file
`12.x`-`14.x` di questa campagna, un secondo set di file non tracciato in git
scritto da un'altra sessione concorrente sullo stesso working tree: doc
`bmad/perfection-{plan,brainstorming,architecture,prd,epics,decision-log}.md`
e `bmad/filament-ux-{brainstorming,architecture}.md`, piu' story file
`docs/stories/11.[1-5]-*.story.md` (formato id con trattino, sicurezza) e un
secondo gruppo di file **`12.1`-`12.6`** con prefisso `filament-ux-*`
(`12.1.filament-xotbase-inheritance.story.md` ... `12.6.policies-resources-
linking.story.md`) che collidono numericamente con i nostri `12.1`-`12.6`.

**Origine:** quella sessione ha rilevato per prima questo lavoro (i suoi
timestamp per `perfection-epics.md`/`decision-log.md` sono successivi ai
nostri di alcuni minuti) e ha gia' documentato la riconciliazione nella sua
`perfection-decision-log.md` (entry "Riconciliazione numerazione con
campagna module-excellence"): ha lasciato **intatti** tutti i file di questa
campagna, e ha rinumerato la propria prosa `perfection-epics.md` da Epic
12-16 a **Epic 15-19**, mantenendo solo Epic 11 (sicurezza) con file story
individuali gia' scritti prima della scoperta.

**Gap residuo non causato da noi:** i 6 file `12.1`-`12.6` prefissati
`filament-ux-*` sono un artefatto orfano della fase *precedente* alla
rinumerazione di quella sessione (scritti insieme ai file
`bmad/filament-ux-*.md`, prima che la campagna adottasse il prefisso
`perfection-` ed Epic 15) — la sua stessa nota di verifica li dichiara
implicitamente superati ("le altre story Epic 12-16 non hanno file
dedicato"), ma non li ha rinominati/rimossi fisicamente.

**Decision:** nessuna azione su quei 6 file da questa sessione — non sono di

`perfection-` ed Epic 15): la sua stessa nota di verifica li dichiara

**Decision:** nessuna azione su quei 6 file da questa sessione: non sono di
nostra proprieta', potrebbero essere ancora in scrittura, e la regola
progetto vieta di cancellare/rinominare documentazione di un'altra sessione
senza conferma. I nostri 24 file (`12.1.phpstan-docs-corruption-cleanup.md`
... `14.8.provtv-remote-issue-tracker-divergence.story.md`) restano invariati
e sono gia' l'unico set con tracciamento GitHub reale (issue #103, #105-116,
discussion #104) per l'epic 12-14 — nessuna rinumerazione necessaria da parte

discussion #104) per l'epic 12-14: nessuna rinumerazione necessaria da parte
nostra, confermato anche dalla verifica indipendente dell'altra sessione.
Segnalato qui solo come nota di igiene per una futura story di pulizia
(candidato naturale: story 12.3 "archive-folders-consolidation" o una nuova
story dedicata, non aperta ora).

**Verifica:** `ls ../stories/ | grep -oE '^1[1-4]\.[0-9]+'` mostra le uniche
collisioni residue essere quei 6 file orfani `12.x` + il file dash `11.1-*`
contro il gia'-superseded `11.1.team-change-widget.story.md` — entrambe
generate e di competenza della sessione "perfection-", non di questa.
Fonte: `bmad/perfection-decision-log.md` (letto integralmente prima di
scrivere questa entry, per [[le-story-del-modulo-si-leggono-prima]]).

contro il gia'-superseded `11.1.team-change-widget.story.md`: entrambe

## [2026-10-18] LaravelLocalization: firma dei metodi URL

- **Sintomo:** il login su `/it/auth/login` generava `UnsupportedLocaleException`
  con locale `/it` (auth già riuscita; falliva il redirect Livewire).
- **Causa:** `getLocalizedURL($locale, $url)` riceve il **locale** per primo;
  `getLocalizedURL('/' . app()->getLocale())` passava `'/it'` come locale.
  `localizeURL($url, $locale)` è il wrapper corretto (URL per primo).
- **Decisione:** per localizzare un URL usare `localizeURL($url[, $locale])`;
  usare `getLocalizedURL($locale, $url)` solo con locale esplicito supportato.
- **Fix:** `LoginWidget` usa `localizeURL(..., $locale)` con locale trim/validato
  (submit Livewire su `/livewire-*` senza segmento lingua).
- **Fonte API:** [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)

## [2026-10-18] authentication_logs su connessione `user`

- **Decisione:** `authentication_logs` vive su `DB_DATABASE_USER` (`fixcity_user`),
  non su `fixcity_data`.
- **Motivo:** model `AuthenticationLog` → `BaseModel::$connection = 'user'`;
  audit auth accanto a `users` / devices / OAuth.
- **Sintomo prod:** connection name `user` ma database `fixcity_data` + tabella
  assente → 500 su failed login.
- **Fix:** migration owner esplicita; duplicato `.php.old`;
  `RecordAuthenticationLogAction` non fa crashare il login se la tabella manca.
- **Artefatto:** [authentication-logs-connection-ownership.md](domain-12.md#authentication-logs-connection-ownership-713e1d9f61)

## [2026-10-18] permissions su connessione `user`

- **Decisione:** `permissions` (+ cluster Spatie roles/pivots) vive su
  `DB_DATABASE_USER` (`fixcity_user`), non su `fixcity_data`.
- **Motivo:** identity/authorization è dominio User; model `Permission` /
  `Role` → `$connection = 'user'`; Spatie carica la tabella a ogni `can()`.
- **Sintomo prod:** `GET /it/tickets/1` → Connection `user` ma database
  `fixcity_data` + tabella assente → 500 in `BuildTicketTimelineAction`.
- **Fix:** migration canoniche `create_*`; soft-guard timeline;
  fail-safe `DB_DATABASE_USER`; `config:clear` in deploy.
- **Artefatto:** [permissions-connection-ownership.md](domain-12.md#permissions-connection-ownership-6d2e20097e)

## [2026-10-20] PHPStan swarm: ordine permanente e helper test

- **Decisione:** ogni turn non banale con qualita' in scope esegue la catena PHPStan → fix sorgente → docs/prompt senza conferma; helper Pest solo su `Modules/User/tests/TestCase.php` (FQCN nei test), mai `scanFiles` sul neon.
- **Perche:** User e' hub auth/OAuth/Livewire→Widget; errori qui moltiplicano falsi verdi su Lang/Cms se si zittisce. Vittoria = `totals` 0 + `[OK] No errors` sul run del coordinatore.
- **Track:** [filament-blueprint](product-stories-01.md), memoria [phpstan-modules-zero-standing-order](../../../Xot/docs/wiki/reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab), story [12.1.phpstan-docs-corruption-cleanup](domain-12.md#12-1-phpstan-docs-corruption-cleanup-story-8f78a0b7e4).

## [2026-10-20] Gate PHPStan Modules: rieseguito OK (audit docs)

- **Verifica:** `cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/User Modules/Comment Modules/Notify Modules/Activity` → exit 0, `[OK] No errors` (config unica `laravel/phpstan.neon`).
- **Docs:** `md-filenames.py check` su `docs/` → 0 violazioni date/suffissi; legacy maiuscole in radice segnalate, nessuna rinomina (tool `name` non propone alias sicuri).
- **Track:** [phpstan-fixes.md](testing-quality-01.md), [00-INDEX.md](domain-01.md) (misura modulo), hub [phpstan-modules-zero-gate](../../../Xot/docs/stories/phpstan-modules-zero-gate.story.md).

## [2026-10-26] DCP-285 policy utenti, mail di reset, verify, revoca consensi

- **Policy utenti:** amministra gli utenti solo chi ha `super-admin` (via `before()`), `admin` o `user::admin`; gli altri vedono e aggiornano solo se stessi; nessuno si cancella da solo, super-admin compreso; un amministratore di modulo non modifica ne' cancella un super-admin. Registrata con `Gate::policy(BaseUser::class, UserPolicy::class)` perche' la classe di autenticazione reale (`Modules\Fixcity\Models\User`) non aveva nessuna policy e Filament, senza policy, consente tutto. Le abilita' collettive e secondarie sono definite perche' Filament le concede quando il metodo manca. Story [dcp-285](domain-12.md#dcp-285-correttezza-di-policy-utenti-reset-password-e-revoca-e83695fa35).
- **Auto-cancellazione cittadino:** `DeleteAccountAction` (Gdpr) fa `Gate::authorize('delete', $user)` sul proprio utente e ora e' negata per costruzione: serve una capacita' dedicata (`deleteOwnAccount`) quando il titolare decide DEC-10/D-01.
- **Mail di reset:** il testo di default lo possiede User (`EnsureResetPasswordMailTemplateAction`, `user::reset_password_email.*` in it/en/de/es), non Notify; mai sovrascrivere un testo personalizzato.
- **Reinvio verifica email:** l'evento `Verified` si lancia solo dopo aver controllato id e hash, mai su un reinvio (`ResendEmailVerificationAction`).
- **Revoca consensi:** si riconosce l'utente da `user_id` + `user_type` (classe e alias morph), mai da `subject_type`. Lo user agent della revoca richiede la colonna `revoked_user_agent`: SCHEMA-DA-CHIEDERE, nessuna migrazione creata.

## Audit source-first 2026-11-16

Decisioni proposte dall'audit. Formato: ADR breve (stato, impatto, decisione, perché, evidenza).

### ADR-USER-01 — Ruoli, permessi e team: solo super-admin

- **Data:** 2026-11-16
- **Stato:** PROPOSTA (da approvare dal titolare del modulo; nessun codice cambiato dall'audit)
- **Impatto:** Alto
- **Decisione:** `RolePolicy` e `PermissionPolicy` sovrascrivono `before()` come `BaseUserPolicy` (solo `super-admin`); `PermissionPolicy` torna a tutto `false`. `TeamPolicy` ammette solo `ownsTeam`.
- **Perché:** Il bypass ADR `{modulo}::admin` (Xot) vale per il contenuto del modulo, non per i privilegi del sistema: chi amministra gli utenti non deve poter modificare chi comanda.
- **Evidenza:** [audits/user-audit.md](./audits/user-audit.md)

### ADR-USER-02 — Permessi seminati, non creati a runtime

- **Data:** 2026-11-16
- **Stato:** PROPOSTA (da approvare dal titolare del modulo; nessun codice cambiato dall'audit)
- **Impatto:** Medio
- **Decisione:** `hasPermissionToOrCreate` sparisce dalle policy: i permessi nascono da seeder additivo.
- **Perché:** Un controllo di autorizzazione non scrive su DB (replica, race, tabella che cresce).
- **Evidenza:** [audits/user-audit.md](./audits/user-audit.md)

### ADR-USER-03 — Ruoli amministrativi da config

- **Data:** 2026-11-16
- **Stato:** PROPOSTA (da approvare dal titolare del modulo; nessun codice cambiato dall'audit)
- **Impatto:** Medio
- **Decisione:** `restaurant::admin` esce da `BaseUser::canAccessPanel` e `ADMIN_ROLES`; elenco in `config/user.php`.
- **Perché:** Il core User serve PTVX (HR); i nomi di ruolo di altri domini non vanno nel codice.
- **Evidenza:** [audits/user-audit.md](./audits/user-audit.md)

## [2026-11-16] P1 chiuso — niente import Cms nelle Folio pages User

- **Decisione:** in PTVX Cms resta assente; User non importa `PageSlugMiddleware` / `Cms\Models\Page`. Area personale usa `middleware(['auth'])`. Rimossa cartella Folio phantom `resources/views/pages/pages/` (archivio CMS). Owner Folio FO = FolioVolt; App `FolioServiceProvider` stub no-op.
- **Gate:** Pest `tests/Unit/NoCmsPhantomFolioImportsTest.php`.
- **Non fare:** reintrodurre `Modules/Cms` o montare Folio da User.



---

## Fonte: `docs/bmad/epics/epic-1-identity-core.md`

---
title: "Epic 1 — Superficie pubblica di identità: login, logout, creazione utente, Passport"
type: epic
tags: [bmad, user, epic, auth, passport, socialite]
created: 2026-09-28
updated: 2026-09-28
qmd: "User epic superficie pubblica identita login logout creazione utente passport socialite duplicazioni"
module: User
status: proposed
related:
  - ./module-roadmap.md
  - ../architecture.md
  - ../brainstorming.md
  - ../prd.md
  - ../../../Xot/docs/bmad-method.md
---

# Epic 1 — Superficie pubblica di identità

> **SUMMARY**: epic che porta a una sola sorgente i punti d'ingresso autenticazione e creazione utente del modulo User (login, logout, `CreateUserAction`, `GetPermissionModelAction`), allinea le Resource OAuth2 del cluster `Passport` alle Action esistenti e rende unica la sorgente delle migrazioni. Scope limitato a `Modules/User`.

## Numero e nome

Epic 1 — "User public surface: un solo login, un solo logout, una sola creazione utente".

## Perché ora

L'epic nasce dalle duplicazioni elencate in [../brainstorming.md](domain-12.md#brainstorming-7630b6d385) (A1–A5): ogni entry point duplicato moltiplica traduzioni da allineare, test da mantenere e superficie esposta ad altri moduli. Il modulo ha già 187 file di test: aggiungere un quinto percorso di login non è sostenibile.

## Scope

**In scope**

- Login: `app/Http/Livewire/Auth/Login.php`, `app/Filament/Pages/Auth/Login.php`, `app/Filament/Widgets/Auth/LoginWidget.php`, `app/Filament/Widgets/LoginWidget.php`.
- Logout: `app/Http/Livewire/Auth/Logout.php`, `app/Http/Livewire/Auth/AuthLogout.php`, `app/Filament/Widgets/LogoutWidget.php`, `app/Filament/Widgets/Auth/AuthLogoutWidget.php`.
- Creazione utente: `app/Actions/CreateUserAction.php`, `app/Actions/User/CreateUserAction.php`, `app/Actions/Socialite/CreateUserAction.php`.
- Permessi: `app/Actions/GetPermissionModelAction.php` e `app/Actions/Shield/GetPermissionModelAction.php` con i consumatori in `app/Actions/Shield/`.
- Passport: `app/Filament/Clusters/Passport/` e `app/Actions/Passport/` (9 Action).
- Migrazioni: `database/migrations/`, `database/Database/Migrations/`, `database/migrations/_bak/`, `database/migrations/_legacy/`.
- Traduzioni: `resources/lang/{it,en,es,fr,hi,zh}` per le schermate auth toccate.

**Fuori scope**

- Team, tenant e RBAC oltre il minimo necessario ai contratti toccati.
- Modifiche a moduli consumatori: eventuali adattamenti sono story separate.
- Pulizia dei file congelati `.Jetstream`/`.old`/`.bak` (A6): trattata come story dedicata, non dentro questa epic.

## Acceptance Criteria

1. **Login unico**: un solo percorso di login è dichiarato SSoT; gli altri diventano wrapper che delegano o sono rimossi. Verifica: `grep -rn 'class Login' app/` non restituisce più di una classe attiva, e `tests/Feature/UserAuthenticationTest.php`, `tests/Unit/Filament/Widgets/LoginWidgetTest.php`, `tests/Unit/Filament/Widgets/AuthLoginTranslationContractTest.php` restano verdi.
2. **Logout unico**: idem per `Logout`/`AuthLogout`, con `tests/Unit/Listeners/LogoutListenerBehaviorTest.php` e `tests/Feature/Authentication/ApiLogoutControllerTest.php` verdi.
3. **Creazione utente unica**: `app/Actions/User/CreateUserAction.php` è il SSoT; le varianti root e Socialite delegano con dati espliciti. Copertura: `tests/Unit/Actions/User/CreateUserActionTest.php` e `tests/Feature/Actions/Socialite/RegisterOauthUserActionTest.php`.
4. **Permessi**: una sola `GetPermissionModelAction`; `tests/Unit/SpatiePermissionTeamConfigTest.php` e `tests/Unit/Actions/AdditionalActionsTest.php` verdi.
5. **Passport**: ogni Resource del cluster `Passport` invoca una Action in `app/Actions/Passport/`, senza logica inline. Copertura: `tests/Feature/Filament/Clusters/Passport/Resources/OauthAccessTokenResourceTest.php`, `tests/Feature/Filament/Clusters/Passport/Pages/PassportDashboardNewCredentialsTest.php`, `tests/Unit/Actions/Passport/*`.
6. **Migrazioni uniche**: una sola directory sorgente per i tipi del modulo; `_bak` e `_legacy` non vengono applicate. Copertura: `tests/Feature/MigrateDbTest.php`, `tests/Feature/Database/Migrations/UserMigrationSyntaxTest.php`.
7. **Traduzioni**: le schermate auth modificate hanno chiavi presenti in tutte e 6 le lingue, senza stringhe hardcoded.
8. **Qualità**: `./vendor/bin/pint` pulito, PHPStan su `Modules/User` senza regressioni, Pest verde in ambiente non produzione (host `10.100.200.15` escluso).
9. **Documentazione allineata**: [../architecture.md](domain-12.md#architecture-93fb08bfac) e [../brainstorming.md](domain-12.md#brainstorming-7630b6d385) aggiornati; esito in `docs/sprint-status.yaml`.

## Rischi

- Rimuovere un entry point può rompere link diretti (`wire:`) o route: mitigazione = `grep` su `resources/views` e su `app/Filament/Resources` prima della rimozione.
- La riorganizzazione di `CreateUserAction` tocca i flussi social: mitigazione = test Socialite come gate.
- Le directory `_bak`/`_legacy` possono contenere l'unica versione aggiornata di una migrazione: verificare con diff prima di scegliere la sorgente.

## Tracciabilità

- Epiche di roadmap: [module-roadmap.md](domain-12.md#module-roadmap-2025dc0a4b) — "Epic A — Contratto e architettura", "Epic C — UX e integrazione".
- Requisiti: [../prd.md](domain-12.md#prd-79802d22a0), contesto: [../project-context.md](domain-12.md#project-context-ea3f0ed968).
- Metodo: [bmad-method.md](domain-12.md#bmad-method-58f06866a8).
- Stato di avanzamento: story in `../../stories/` (non create in questa campagna).


---

## Fonte: `docs/bmad/filament-blueprint.md`

---
title: "Filament Blueprint: User"
type: filament-blueprint
status: active
module: User
created: 2026-10-16
updated: 2026-10-20
tags: [bmad, filament, blueprint, user]
qmd: "filament blueprint user xotbase resource widget"
related:
  - ../bmad-planning.md
  - ../wiki/reference/raccolta-storie-e-requisiti.md#bmad-brainstorming-e796c49dcf
---

# Scopo

Contratto Filament del modulo **User**: chrome BO e/o widget FO senza violare
i confini di dominio.

## Regole non negoziabili

1. Estendere solo `XotBaseResource` / `XotBaseWidget` / basi Xot: mai classi Filament dirette.
2. Nessun `->label()` hardcoded: chiavi in `lang/<locale>/` del modulo.
3. Business logic nelle Actions del modulo, non nei form hooks grassi.
4. FO: widget montati esplicitamente; non abusare `discoverWidgets` per chrome.
5. `resources/views/pages/auth/register.blade.php` tiene solo il nome rotta `register`
   e include il componente civico del tema. Il guscio visuale e il widget consensi
   non sono di User.
6. Il nome `@volt` di una pagina FO è univoco. Il fragment è `md5(nome)` ed è
   condiviso da ogni blade che lo ripete: un prototipo non può chiamarsi
   `auth.login` o `auth.register`. Vedi [volt-errors.md](domain-13.md#volt-errors-2662fdc495).

## Resource / widget

- `BaseUserResource`
- `BaseProfileResource`
- `AuthenticationLogResource`

## Form / Table / Infolist

Preferire triad schema dedicati (`*Form`, `*Table`, `*Infolist`) quando la Resource
cresce oltre pochi campi. Enum tipizzati al posto di option array.

`is_active` e `users.type` sono colonne di `UserData`. La Resource le legge dal modello.
Un campo non nasce da una migration `*_column`.

La colonna `users.type` è il discriminante Parental dichiarato in `UserData`.
In tabella si mostra con la chiave di traduzione del modulo, non con una label
nel form. La registrazione del cittadino persiste `customer_user`.

«Ricordami» è `Checkbox::make('remember')` nello stesso schema: il controllo è
`input.fi-checkbox-input` di Filament, non un checkbox scritto nel tema.

La password del login è `TextInput::password()->revealable()` in
`Widgets/Auth/Schemas/UserForm::getLoginFormSchema()`. Mostra e nascondi sono
le suffix action di Filament (`showPassword`, `hidePassword`), non un toggle
scritto nel tema. Contratto: [revealable password inputs](https://filamentphp.com/docs/5.x/forms/text-input#revealable-password-inputs).

«Ricordami» è `Checkbox::make('remember')` nello stesso schema
([Filament Checkbox](https://filamentphp.com/docs/5.x/forms/checkbox)). Il tema
Sixteen deve solo ripristinare `appearance` sotto `data-dc` (D26); non sostituire
il campo con markup custom.

OAuth FO: URL con `route('oauth.redirect', ['provider' => $driver, 'lang' => $locale])`
perché la rotta è `{lang}/auth/login/{provider}` (`routes/socialite.php`).
Il bottone Google del tema e `SocialLoginWidget::getRedirectUrl()` rispettano
questo contratto; vedi [google-auth-login.md](product-stories-01.md).

La callback FO non è una Resource, una Page Filament o un widget duplicato:
`Themes/Sixteen/resources/views/pages/auth/login/[provider]/callback.blade.php`
è la pagina Folio+Volt e delega a `ProcessCallbackAction`. User possiede la policy
OAuth; non aggiungere una callback controller-based o una seconda implementazione
in Filament/Livewire.

La migration `create_users_table` non dichiara `$model_class`. Il modello della
Resource e quello della migration sono la stessa classe ricavata dal nome file.

## Policy e tenant

Ogni query Filament rispetta tenant + policy del modello owner. Nessun elenco
cross-tenant per comodita admin.

## PHPStan

Widget auth/OAuth e Resource User condividono **`laravel/phpstan.neon` solo** (agenti: mai altri `.neon`, ignore o baseline). Gate: `cd laravel && ./vendor/bin/phpstan analyse Modules` a **zero** senza conferma.

Prima del fix: leggere questo blueprint (scopo UI) e il contratto del widget/Resource; poi tipizzare alla **sorgente**: **mai zittire** (`@phpstan-ignore`, baseline, exclude).

Track: [phpstan-modules-zero-standing-order](../../../Xot/docs/wiki/reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab), [00-start.md](../../../../../bashscripts/docs/prompts/00-start.md#ordine-permanente-dellutente), [11-phpstan.md](../../../../../bashscripts/docs/prompts/11-phpstan.md). Ratchet basi Filament: [NeverExtendFilamentDirectlyTest.php](../../../Xot/tests/Unit/Filament/NeverExtendFilamentDirectlyTest.php). Glob `*Service.php` non confonde Livewire (`TermsOfService.php`). `graphify-out/`: [graphify-out-gitignore](../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#graphify-out-gitignore-e95f5cad3b).

## Related

- Planning: [bmad-planning.md](../bmad-planning.md)
- Brainstorming: [bmad-brainstorming.md](domain-12.md#bmad-brainstorming-e796c49dcf)
- Decision log: [decision-log.md](domain-12.md#decision-log-844831935a)


---

## Fonte: `docs/bmad/google-auth-login.md`

---
type: bmad-initiative
status: active
created: 2026-10-17
updated: 2026-10-26
initiative_id: kp-google-auth-login
related:
  - module: User
  - module: Fixcity
  - ./filament-blueprint.md
  - ./decision-log.md
  - ../../../../Themes/Sixteen/docs/bmad/plans/oauth-login-locale-fix.md
summary: |
  Login Google sul FO pubblico: stesso prefisso lingua della pagina login.
  Entry `/it/auth/login/google`, callback `/it/auth/login/google/callback`.
references:
  - laravel/Modules/User/app/Filament/Widgets/Auth/LoginWidget.php
  - laravel/Modules/User/routes/socialite.php
  - laravel/Themes/Sixteen/resources/views/components/utilities/google-button.blade.php
title: "Google auth login: senso e contratto"
tags: [docs, user, bmad]
qmd: "google auth login   senso e contratto user"
---

# Google auth login: senso e contratto

## Perché

Il cittadino apre `/it/auth/login`. «Accedi con Google» deve restare in italiano
nel path (`/it/auth/login/google`). Google Cloud Console ha
`GOOGLE_REDIRECT_URI=…/it/auth/login/google/callback`. Entry e callback senza
`lang` spezzano il contesto lingua e falliscono la verifica redirect URI.

## SSoT

| Pezzo | Dove |
|-------|------|
| Route named | `oauth.redirect` in `routes/socialite.php`; `oauth.callback` in the Sixteen Folio page |
| Redirect / callback | `RedirectToProviderController` / Folio callback → `ProcessCallbackAction` |
| Bottone FO Sixteen | `components/utilities/google-button.blade.php` → `route(..., ['lang' => $locale])` |
| Widget dominio | `LoginWidget` / `SocialLoginWidget::getRedirectUrl()` |

La callback è una pagina Folio+Volt redirect-only. Il controllo del provider e il redirect vivono dentro `mount()` del componente Volt,
non nel livello globale del Blade: Folio può quindi scoprire `name('oauth.callback')` senza eseguire un `abort()` durante la scansione delle named
route. La precedente decisione DCP-269 vietava gli stub Folio con logica al livello globale; non vieta questa implementazione.

## Vincoli di rotta

`{lang}` = lingue di `laravellocalization.supportedLocales`; `{provider}` = `google|microsoft|github` (quelli di `SocialLoginWidget`).
Un valore inventato è un 404 a tema, non un 500 né una lingua fantasma.

## La lingua attraversa Google

`GOOGLE_REDIRECT_URI` è uno solo (`/it/…/callback`). `RedirectToProviderController` salva la lingua d'ingresso in sessione
(`ProcessCallbackSession::KEY`), il callback la ripristina (validata) e `RedirectToLoginAction` rimanda a
`/{lang}/auth/login` con l'errore. Il blocco d'errore lo stampa il widget (`filament/widgets/auth/login.blade.php`).

## Senza chiavi: l'errore lo dà il nostro sistema (DCP-271)

Se mancano `client_id`, `client_secret` o `redirect` (vuoti o segnaposto), il clic su «Accedi con Google» **non** arriva a Google
(prima: «Missing required parameter: client_id»), ma torna a `/{lang}/auth/login` con un errore nostro. Story:
[DCP-271](domain-12.md#dcp-271-google-senza-chiavi-errore-nostro-con-guida-story-5dd4b08e48).

| Pezzo | Dove |
|-------|------|
| «Configurato» (SSoT) | `GetMissingProviderSettingsAction`: elenca le variabili mancanti (`GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`). `config()->has('services.google')` è sempre vero perché `config/services.php` dichiara la chiave con `env()` = null |
| Rifiuto | `ValidateProviderAction` lancia `ProviderNotConfigured` (entry e callback); l'eccezione si rende da sola in un redirect al login e si registra come `warning` |
| Guida | `GetProviderSetupGuideAction` + chiavi `user::auth.provider-setup-guide` e `provider-setup-lan-hint` (it, en, de, es) |
| URI da registrare | `GetProviderRedirectUriAction`: uno solo, nella lingua predefinita (`/it/auth/login/google/callback`), usato anche dalla pagina del back office |

**Chi vede cosa.** Con `APP_DEBUG=true` l'errore è la guida completa (cosa manca, dove creare le chiavi, dove impostarle).
Senza debug il cittadino legge un messaggio gentile, senza nomi di variabili né URL di console. La riga di log è sempre `warning`.
Il pulsante resta visibile (DCP-269 ne prova l'href); nasconderlo in produzione se non configurato è una decisione di prodotto.

**Dove si creano le chiavi (Google).** Google Cloud Console > Google Auth Platform > Clients > Create client > Web application
(`https://console.developers.google.com/auth/clients`). Prima vanno compilati Branding e Audience. Microsoft:
`https://entra.microsoft.com` > App registrations.

**Dove si impostano (due modi, convergono in `services.*`).**
1. `.env`: `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`, poi `php artisan config:clear`.
2. Back office: `/user/admin/socialite-provider-settings-page` (scrive `storage/app/private/socialite-config.php`).

**Trappola LAN.** Google rifiuta come URI di reindirizzamento gli IP grezzi (`http://192.168.1.40:8000/...`) e l'`http` fuori da
localhost. In sviluppo si registra `http://localhost:PORTA/it/auth/login/google/callback` e si apre il sito da `localhost`
(per esempio con un tunnel SSH); in produzione serve un dominio `https` con suffisso pubblico. La guida lo dice quando l'host non è accettabile.

## Fuori dal codice

Il `client_id` visto sul pubblico (2026-10-20) è il segnaposto `google-client-id.apps.googleusercontent.com`: serve la coppia reale in
`GOOGLE_CLIENT_ID`/`GOOGLE_CLIENT_SECRET` di produzione e `https://fixcity.eu/it/auth/login/google/callback` registrato in Google Cloud Console.

## Binding `{lang}` + `{provider}`

I controller Socialite devono dichiarare **entrambi** i parametri di rotta:

```php
public function __invoke(Request $request, string $lang, string $provider): RedirectResponse
```

Con solo `$provider`, Laravel legava il segmento `it` a `$provider` →
`ProviderNotConfigured("it")`. Usare `Illuminate\Http\Request`, non la Facade.

## Non fare

- `route('oauth.redirect', ['provider' => 'google'])` senza `lang`
- Aprire OAuth in un nuovo tab (rompe state/session)
- Nuovi controller o duplicare la logica Socialite nel tema
- Tipizzare la Facade `Request` nel `__invoke` OAuth

---

## Fonte: `docs/bmad/livewire-inventory.md`

---
title: "Inventario piattaforma — Livewire HTTP → Filament widget"

title: "Inventario piattaforma: Livewire HTTP → Filament widget"
type: inventory
module: User
status: implemented
track: livewire-to-filament-widget
related:
  - ./advantages-filament-only.md
  - ./livewire-widget-admin-panel-provider.md
  - ./livewire-widget-project-context.md
  - ./livewire-widget-architecture.md
  - ./livewire-widget-prd.md
  - ./livewire-widget-tech-spec.md
  - ../stories/9.1.super-admin-widget.story.md
  - ../stories/9.2.admin-panel-provider-hook.story.md
  - ../stories/9.3.remove-livewire-superadmin.story.md
  - ../stories/9.4.super-admin-widget-tests.story.md
  - ../stories/10.1.team-change-widget.story.md
  - ../stories/10.2.socialite-buttons-widget.story.md
  - ../stories/10.3.retire-auth-livewire-twins.story.md
  - ../stories/10.4.retire-gdpr-profile-livewire.story.md
  - ../stories/11.1.team-change-widget.story.md
updated: 2026-10-13
tags: [docs, user, bmad]
qmd: "inventario piattaforma: livewire http → filament widget user"
---

# Inventario piattaforma: Livewire HTTP → Filament widget

**SSoT cross-modulo.** Fonte canonica unica per la campagna di conversione Livewire HTTP → widget Filament.
Ogni modulo mantiene il proprio inventario locale in `docs/bmad/livewire-inventory.md`; questo file
coordina le decisioni di piattaforma e il verdetto per ogni componente.

## Metodo

Per ogni classe in `Modules/<Mod>/app/Http/Livewire` (e `Modules/<Mod>/app/Livewire`) sono stati
verificati, sull’intero repository:

```bash
find Modules/<Mod> -path '*/vendor/*' -prune -o -name '*.php' -path '*Livewire*' -print
grep -rn "@livewire(" Modules/<Mod> --include="*.blade.php"
grep -rn "<livewire:" Modules/<Mod> --include="*.blade.php"
grep -rn "Livewire::component" Modules/<Mod>
grep -rn "Http\\Livewire\\" Modules/<Mod>
grep -rnE "profile\.super-admin|team\.change|socialite\.buttons" --include="*.php" --include="*.blade.php" .
find Modules/<Mod>/routes -type f
find Modules/<Mod>/app/Filament/Widgets -type f
find Modules/<Mod>/resources/views/pages -type f   # rotte Folio/Volt
cat Modules/<Mod>/app/Http/Livewire/_components.json  # cache alias Livewire
```

Verifica di montaggio: hook Filament (`FilamentView::registerRenderHook` nei PanelProvider), direttiva
`@livewire`, tag `<livewire>`, registrazione esplicita, routing (incluso quali file `routes/*.php` sono
davvero caricati da `XotBaseRouteServiceProvider`), pagine Folio, viste Blade, test. Verifica gemelli:
widget Filament esistenti in `Modules/<Mod>/app/Filament/Widgets` (auto-discovery in
`XotBasePanelProvider::discoverWidgets`, `Modules/Xot/app/Providers/Filament/XotBasePanelProvider.php:134`).

## Religione piattaforma

Constitution: [Xot livewire-widget-project-context](../../Xot/docs/bmad/livewire-widget-project-context.md).

1. Filament 5 è il panel. Un widget Filament **è** Livewire (`XotBaseWidget`). Si elimina il guscio
   `Http\Livewire` sbagliato, non Livewire.
2. Chrome (user menu, login-after) → `XotBaseWidget`, hook FQCN, `$isDiscovered = false`.
3. KPI dashboard → widget Filament standard (discoverable).
4. Pagina FO / token / legal / profilo ≠ widget forzato. HTTP gemello di widget esistente = **ritiro**.
5. Estendere `XotBaseWidget` / `XotBaseSchemaWidget`, mai `Filament\Widgets\Widget` o
   `Livewire\Component` nudo per UI admin.
6. Non convertire `XotBaseComponent`: è la base storica HTTP, non un controllo da montare.
7. `ViewCopyAction` vietata in `render()`.
8. Documentazione nel **modulo proprietario** (`docs/bmad/`), non in User.

## Verdetto per modulo

| Modulo | Http/Livewire | Verdetto | Canone |
|--------|---------------|----------|--------|
| **User** | 15 classi (14 `Http/Livewire` + `Livewire/Logout`), 3 hook panel | ✅ chrome convertito (9.x, 10.1–10.2) + auth HTTP ritirata (10.3); restano 4 classi su disco (Cluster C → 10.4 + `Livewire/Logout` orfano) | [User](product-stories-01.md) |
| **UI** | DarkModeSwitcher, Toast | ritiro HTTP; widget già SSoT | [UI](../../UI/docs/bmad/livewire-inventory.md) |
| **Lang** | Change, Switcher | ritiro HTTP; `LanguageSwitcherWidget` | [Lang](../../Lang/docs/bmad/livewire-inventory.md) |
| **Xot** | `XotBaseComponent` + alias orfani | **non** convertire la base; 12.1 alias | [Xot](../../Xot/docs/bmad/livewire-inventory.md) |
| **Notify** | nessuno HTTP; hook vendor | FQCN su `DatabaseNotifications`; non forkare | [Notify](../../Notify/docs/bmad/livewire-inventory.md) |
| **Job** | Status, Schedule/*, Broad (`dd`) | ritiro orfani P0 Broad | [Job](../../Job/docs/bmad/livewire-inventory.md) |
| **Quaeris** | QuestionChart + QuestionCharts (Widget in HTTP) | spostare, non clonare | [Quaeris](../../Quaeris/docs/bmad/livewire-inventory.md) |
| **Geo** | Test, FormSearchAddressCategories | FO / test ≠ widget dashboard | [Geo](../../Geo/docs/bmad/livewire-inventory.md) |
| **Cms** | Page/Show | pagina FO, non KPI | [Cms](../../Cms/docs/bmad/livewire-inventory.md) |
| **Media** | Card/Video/Clip | FO video, non KPI | [Media](../../Media/docs/bmad/livewire-inventory.md) |
| **Gdpr** | zero HTTP; accoglie legal User | no `PrivacyPolicyWidget` | [Gdpr](../../Gdpr/docs/bmad/livewire-inventory.md) |
| Chart, Setting, Tenant, Activity, AI, CloudStorage, DbForge, Limesurvey | zero classi HTTP | inventory = gate, nessun epic | `Modules/<Mod>/docs/bmad/livewire-inventory.md` |

## Cluster A — chrome. Convertito.

| **UI** | DarkModeSwitcher, Toast | ritiro HTTP; widget già SSoT | [UI](../../../UI/docs/bmad/livewire-inventory.md) |
| **Lang** | Change, Switcher | ritiro HTTP; `LanguageSwitcherWidget` | [Lang](../../../Lang/docs/bmad/livewire-inventory.md) |
| **Notify** | nessuno HTTP; hook vendor | FQCN su `DatabaseNotifications`; non forkare | [Notify](../../../Notify/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-inventory-2296922195) |
| **Job** | Status, Schedule/*, Broad (`dd`) | ritiro orfani P0 Broad | [Job](../../../Job/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-inventory-2296922195) |
| **Geo** | Test, FormSearchAddressCategories | FO / test ≠ widget dashboard | [Geo](../../../Geo/docs/bmad/livewire-inventory.md) |
| **Cms** | Page/Show | pagina FO, non KPI | [Cms](../../../Cms/docs/bmad/livewire-inventory.md) |
| **Media** | Card/Video/Clip | FO video, non KPI | [Media](../../../Media/docs/bmad/livewire-inventory.md) |
| **Gdpr** | zero HTTP; accoglie legal User | no `PrivacyPolicyWidget` | [Gdpr](../../../Gdpr/docs/bmad/livewire-inventory.md) |

## Cluster A: chrome. Convertito.

| Modulo | Classe HTTP | Hook | Widget | Story | Stato |
|--------|-------------|------|--------|-------|-------|
| User | `Profile\SuperAdmin` | `user-menu.before` | `SuperAdminWidget` | **9.x** | ✅ hook FQCN + file HTTP eliminato (verificato 2026-09-21) |
| User | `Team\Change` | `user-menu.before` | `TeamChangeWidget` | **10.1** | ✅ hook FQCN + file HTTP eliminato (verificato 2026-09-21) |
| User | `Socialite\Buttons` | `auth.login.form.after` | `SocialLoginWidget` (nessun terzo widget) | **10.2** | ✅ hook FQCN + file HTTP eliminato (verificato 2026-09-21) |

`AdminPanelProvider` monta **solo FQCN** (`AdminPanelProvider.php:25-38`, tre hook su
`SocialLoginWidget::class`, `TeamChangeWidget::class`, `SuperAdminWidget::class` — mappa completa in

`SocialLoginWidget::class`, `TeamChangeWidget::class`, `SuperAdminWidget::class`: mappa completa in
[livewire-widget-admin-panel-provider.md](domain-12.md#livewire-widget-admin-panel-provider-071579a0cd)).

⚠️ **Residuo verificato 2026-09-21:** la cache `app/Http/Livewire/_components.json` (1 riga) elenca
ancora **14 alias**, compresi quelli delle classi già eliminate (`auth.*`, `profile.super-admin`,
`socialite.buttons`, `team.change`). Non è una fonte di verità ma va rigenerata o eliminata con la
cartella: finché esiste, un `Livewire::component` discovery basato su cache può resuscitare alias
morti. Coperta dal residuo della story 10.4.

## Cluster B — ritirare HTTP.

## Cluster B: ritirare HTTP.

| Modulo | Classe | Gemello | Nota |
|--------|--------|---------|------|
| User | `Auth\Login` | `LoginWidget` | ✅ eliminata 2026-09-21 (era senza route: `web_tall.php` mai caricato) |
| User | `Auth\Register` | `RegisterWidget` | ✅ eliminata (aveva `ViewCopyAction` in `render()`) |
| User | `Auth\Logout` / `AuthLogout` | scegliere **un** `LogoutWidget` | ✅ classi eliminate; ⚠️ SSoT logout ancora aperto: esistono sia `Filament/Widgets/LogoutWidget.php` sia `Filament/Widgets/Auth/LogoutWidget.php` (AC 10.3 #4) |
| User | `Auth\Verify` | nessun widget | ✅ eliminata; FO/Volt è altro epic |
| User | `Passwords\Email/Reset/Confirm` | Forgot / Reset / Confirm widgets | ✅ eliminate; ⚠️ SSoT reset ancora aperto: `PasswordResetWidget`, `ResetPasswordWidget`, `PasswordResetConfirmWidget` convivono (AC 10.3 #5) |
| UI | `DarkModeSwitcher` | `DarkModeSwitcherWidget` | gemello morto; Filament 5 ha dark mode nativo |
| UI | `Toast` | nessuno | ritiro se grep resta solo la classe |
| Lang | `Change`, `Switcher` | `LanguageSwitcherWidget` | due HTTP identici + un widget = tre switcher |
| Job | `Broad` | nessuno | `dd('fine')` in `notifyEvent`; P0 locale |
| Job | `Job\Status` | Page `JobStatus` | contenuto di Page instradata; ritiro classe + vista |
| Job | `Schedule\Status` | nessuno | viste AdminLTE senza rotta |
| Job | `Schedule\Crud` | `ScheduleResource` | Resource Filament già SSoT per scheduling |
| Geo | `Test` | nessuno | WIP vuoto |
| Geo | `FormSearchAddressCategories` | View Component | FO indirizzi, non KPI dashboard |
| Cms | `Page/Show` | nessuno | pagina FO (slug, cache, theme) |
| Media | `Card/Video/Clip` | nessuno | FO video + modal; nessun punto di montaggio vivo |

## Cluster C — profilo / Gdpr / orfani.

## Cluster C: profilo / Gdpr / orfani.

| Modulo | Classe | Destinazione | Story |
|--------|--------|--------------|-------|
| User | `Profile\DeleteAccount` | widget/pagina profilo; password confirm; `DeleteUserAction` locked | **10.4** (blocked) |
| User | `PrivacyPolicy` / `TermsOfService` | delete User; Gdpr | **10.4** (blocked) |
| User | `Livewire\Logout` (`app/Livewire`, non `Http/Livewire`) | ritiro: orfano verificato, gemelli `LogoutWidget`/`Auth\LogoutWidget` | residuo 10.3 |

## Gap verificato: Buttons vs SocialLoginWidget (10.2)

| | `Http/Livewire/Socialite/Buttons` | `Auth/SocialLoginWidget` |
|---|---|---|
| Config | `config('filament-socialite.providers')` | `config('services.{google,microsoft,github}.client_id')` |
| Route click | `socialite.oauth.redirect` | `socialite.oauth.fo.redirect` (**FO**, non panel) |
| Markup | `x-filament::button` + `user::auth.login-via` | card custom + `user::auth.login.or_continue_with` |

Chiuso: `SocialLoginWidget::$redirectRoute` default `socialite.oauth.redirect` (panel). FO: `socialite.oauth.fo.redirect`. Vista usa `getRedirectUrl()`. Zero `SocialiteButtonsWidget`.

## Team/Change: rischio redirect (10.1)

`switchTeam()` fa `redirect($path, 303)` da un metodo pubblico Livewire puro. Un `XotBaseWidget` è
comunque un componente Livewire sotto il cofano, quindi il meccanismo dovrebbe restare identico — ma
`TeamChangeWidget::switchTeam()` replica i quattro effetti HTTP (contratto, `TeamSwitched`, lang, 303). Il widget è Livewire: il redirect da metodo pubblico resta valido.

## Audit per classe — modulo User (verificato su disco 2026-09-21)

comunque un componente Livewire sotto il cofano, quindi il meccanismo dovrebbe restare identico: ma

## Audit per classe: modulo User (verificato su disco 2026-09-21)

`find Modules/User -name '*.php' -path '*Livewire*'` (esclusi vendor/build/graphify-out) restituisce
oggi **4 classi applicative + 1 test**. Le altre 11 classi HTTP (tutto `Auth\*`, `Profile\SuperAdmin`,
`Team\Change`, `Socialite\Buttons`) risultano **eliminate dal working tree** (`git status`: `D`), con
`tests/Unit/Http/Livewire/RetiredChromeLivewireTest.php` che fissa l’assenza dei tre chrome.

### Classi ancora su disco (4)

| Classe | File | Estende | Vista | Montaggio verificato |
|--------|------|---------|-------|----------------------|
| `Http\Livewire\PrivacyPolicy` | `app/Http/Livewire/PrivacyPolicy.php` (34 righe) | `Livewire\Component` (r. 13) | `user::livewire.privacy-policy` (r. 21), layout `filament::components.layouts.base` (r. 28) | **zero hit**: nessun `@livewire('privacy-policy')`, `<livewire:privacy-policy>`, rotta o Folio page la monta. Gemello `Filament\Widgets\PrivacyPolicyWidget` (r. 18: `extends XotBaseWidget`) già esistente → Cluster C/B, ritiro in 10.4 |
| `Http\Livewire\TermsOfService` | `app/Http/Livewire/TermsOfService.php` (34 righe) | `Livewire\Component` (r. 10) | `user::livewire.terms-of-service` (r. 25) | **zero hit** su alias `terms-of-service` fuori dalla cache; contiene ancora `testfunction()` → `dddx('wip')` (rr. 30-33). Gemello `TermsOfServiceWidget` → ritiro in 10.4 |
| `Http\Livewire\Profile\DeleteAccount` | `app/Http/Livewire/Profile/DeleteAccount.php` (63 righe) | `Livewire\Component` (r. 14) | `user::livewire.profile.delete-account` (r. 21) | **zero hit** su alias `profile.delete-account`. `destroy()` (rr. 26-62) chiama `DeleteUserAction::execute()` (r. 49) — il gemello `DeleteAccountWidget` esiste ma chiama `->run()` inesistente (`DeleteAccountWidget.php:53`): bug aperto, vedi story 10.4 |

| `Http\Livewire\Profile\DeleteAccount` | `app/Http/Livewire/Profile/DeleteAccount.php` (63 righe) | `Livewire\Component` (r. 14) | `user::livewire.profile.delete-account` (r. 21) | **zero hit** su alias `profile.delete-account`. `destroy()` (rr. 26-62) chiama `DeleteUserAction::execute()` (r. 49): il gemello `DeleteAccountWidget` esiste ma chiama `->run()` inesistente (`DeleteAccountWidget.php:53`): bug aperto, vedi story 10.4 |
| `Livewire\Logout` | `app/Livewire/Logout.php` (50 righe, **non** `Http/Livewire`) | `Livewire\Component` (r. 15) | `user::livewire.logout` (r. 48) | **zero hit**: nessun FQCN `Modules\User\Livewire\Logout`, nessuna vista, nessuna rotta lo monta. La rotta reale è `Route::post('/logout', LogoutController::class)` in `routes/web.php:14`. Orfano da ritirare; gemelli widget `LogoutWidget` (×2, SSoT da scegliere in 10.3) |

### File non-classe rimasti nella cartella

| File | Tipo | Azione |
|------|------|--------|
| `app/Http/Livewire/_components.json` | cache alias (14 alias, incluse classi già eliminate) | rigenerare/eliminare con la cartella |
| `app/Http/Livewire/LogoutOtherBrowserSessions.test` | sorgente disattivato | eliminare con la cartella |
| `app/Http/Livewire/Modals/UsersOverview.wip` | WIP | eliminare o promuovere fuori da `Http/Livewire` |
| `app/Http/Livewire/Profile/DeleteAccount.php.no` | backup disattivato | eliminare |
| `app/Livewire/RegistrationForm.to_widget` | nota di conversione (116 righe) | eliminare a conversione conclusa |
| `resources/views/livewire/socialite/buttons.blade.php` | vista orfana (classe eliminata) | eliminare (residuo 10.2) |
| `resources/views/livewire/team/change.blade.php` | vista orfana (classe eliminata) | eliminare (residuo 10.1) |
| `resources/views/livewire/{logout,privacy-policy,terms-of-service,registration-form,toast}.blade.php`, `livewire/profile/delete-account.blade.php`, `livewire/modals/users-overview.blade.php` | viste delle classi residue/orfane | eliminare insieme alle classi (10.4 / residuo 10.3) |

### Verifica di montaggio (dove si è cercato)

| Meccanismo | Dove | Esito 2026-09-21 |
|------------|------|------------------|
| Render hook chrome | `app/Providers/Filament/AdminPanelProvider.php` (42 righe) | Solo FQCN: `SocialLoginWidget` (rr. 25-28), `TeamChangeWidget` (rr. 30-33), `SuperAdminWidget` (rr. 35-38). Zero alias. Mappa: [livewire-widget-admin-panel-provider.md](domain-12.md#livewire-widget-admin-panel-provider-071579a0cd) |
| `@livewire('alias')` in Blade | grep repo-wide su `profile.super-admin`, `team.change`, `socialite.buttons`, `privacy-policy`, `terms-of-service`, `profile.delete-account`, `logout` | Unici hit residui: la cache `_components.json` e i nomi vista `user::livewire.*` interni alle classi stesse |
| `<livewire:*>` tag | `resources/views` + `Themes` | Nessun tag verso le classi User residue |
| Rotte | `routes/web.php` (carica `socialite.php`, r. 11; `LogoutController`, r. 14); `routes/auth.php` interamente commentato; `routes/web_tall.php` **mai caricato** da `XotBaseRouteServiceProvider` (carica solo `web.php` e `api.php`, `XotBaseRouteServiceProvider.php:59,73`) | Nessuna rotta viva verso classi Livewire HTTP |
| Pagine Folio/Volt | `resources/views/pages/` esiste (auth/, profile/, dashboard/, notifications/, pages/, learn/, genesis/) | Montano solo FQCN widget (`NotificationsCenterWidget`, `PasswordExpiredWidget`, `Gdpr\...\UserForm`) — nessun componente HTTP |

| Pagine Folio/Volt | `resources/views/pages/` esiste (auth/, profile/, dashboard/, notifications/, pages/, learn/, genesis/) | Montano solo FQCN widget (`NotificationsCenterWidget`, `PasswordExpiredWidget`, `Gdpr\...\UserForm`): nessun componente HTTP |
| Test | `tests/Unit/Http/Livewire/RetiredChromeLivewireTest.php` | Fissa assenza di `SuperAdmin`, `Change`, `Buttons` HTTP e dello stub `SocialiteButtonsWidget` |

### Residui aperti (non bloccanti il Cluster A)

- `_components.json` obsoleto (vedi sopra).
- `tests/Unit/UserGapAttackCoverageTest.php` referenzia ancora `Http\Livewire\Auth\Passwords\Reset` e `Auth\Register` (classi eliminate): da aggiornare o rimuovere nel residuo di 10.3.
- SSoT logout/reset: decisione documentata in 10.3, **cancellazione fisica del widget perdente
  ancora aperta** — convivono `Widgets/LogoutWidget.php` e `Widgets/Auth/LogoutWidget.php`,
  e tre widget reset (`PasswordResetWidget`, `ResetPasswordWidget`, `PasswordResetConfirmWidget`).
- `DeleteAccountWidget::destroy()` usa `->run()` inesistente su `DeleteUserAction` (bug, story 10.4).
- **Fuori scope ma critico** (documentato in 10.3 Dev Agent Record): `Auth\LoginWidget` oggi non
  renderizzabile — `lang/it/login.php` troncato (ritorna `int`) e

  ancora aperta**: convivono `Widgets/LogoutWidget.php` e `Widgets/Auth/LogoutWidget.php`,
  renderizzabile: `lang/it/login.php` troncato (ritorna `int`) e
  `resources/views/filament/widgets/auth/login.blade.php` troncato a una riga; danno da commit
  `0701a777a`. Richiede fix dedicato.

## Vantaggi di avere solo widget (non anche HTTP)

| Vantaggio | Fatto nel repo |
|-----------|----------------|
| FQCN vs alias | `@livewire('team.change')` non è visibile a PHPStan; `TeamChangeWidget::class` sì |
| Un namespace vista | `user::filament.widgets…` / GetViewByClassAction. Fine `filament-jet::` |
| Discovery + `$isDiscovered` | Chrome fuori dalla dashboard; KPI dentro |
| Lang / XotBase | stesso albero dei Resource |
| Niente `ViewCopyAction` in `render()` | Register/Verify/password HTTP scrivono il tema a ogni hit |
| Un login | due implementazioni = due bug di sicurezza |
| Confine modulo | legal in Gdpr, campanelle in Notify |

Falso (scartato): “il widget evita il round-trip Livewire”. Falso: il widget *è* Livewire
(`CanBeLazy` incluso). Il guadagno è il contratto panel, non i millisecondi.

Falso (scartato, 2026-08-25): “oggi `/admin` è rotto”. Le viste chrome sono già su `user::`
([filament_errors.md](domain-11.md#filament-errors-e897e180d3)). L’urgenza è la **classe di difetto**, non il 500 attuale.

## Perché è urgente

Onestà: Buttons e Change **non** 500-ano oggi. SuperAdmin ha già esploso. Stesso montaggio stringa,
stesso file provider.

1. Tre alias nel chrome = `/admin` single point of failure al prossimo rename/hint path.
2. `ViewCopyAction` in produzione = I/O e race, non theming.
3. `TermsOfService::testfunction()` → `dddx('wip')`.
4. Login HTTP orfano + `LoginWidget` = superficie auth doppia.
5. Costo basso ora (hook FQCN); sale a ogni Blade/test che cita l’alias.

## Regressione 2026-10-07: il chrome è tornato agli alias

Il punto 1 si è avverato. Il merge `9e9cc9a5b` (07/10 11:19) ha unito una linea di storia
vecchia (`e17ad6342`, radice "first" del 28/09) e ne ha preso `AdminPanelProvider.php`:
di nuovo `@livewire('profile.super-admin')` e `@livewire('team.change')`, con i file HTTP
ritirati ricomparsi in `app/Http/Livewire/`. Risultato in locale l'08/10:
`/admin` → *No hint path defined for [filament-jet]* da `Profile\SuperAdmin::render()`.

Come si riconosce la versione buona: non la più recente, ma quella conforme a questo
documento (42 righe, tre hook FQCN, zero alias). Controllando la storia commit per commit
con quel criterio, l'ultima conforme è `45c62e86c` (07/10 06:42); dal merge in poi nessuna
lo è. Il provider è stato ripristinato verbatim da `45c62e86c` l'08/10.

Lo stesso merge ha tolto `HasTeamsContract` da `BaseUser`, che coincideva byte per byte con
la linea vecchia: `TeamChangeWidget::mount()` lanciava per ogni utente autenticato, quindi
il chrome si rompeva dopo il login invece che prima. Ripristinato verbatim da `45c62e86c`
l'08/10: le altre differenze erano solo stile yoda e due `use`. Verificato:
`BaseUserTeamContractTest` verde, i tre widget chrome renderizzano da autenticato.

Residui dello stesso merge, non ancora ripristinati: `TeamChangeWidget::switchTeam()` ha
perso il parametro `int|string`, `lang/it/team_change_widget.php` ha perso tre chiavi, i file
HTTP ritirati (`Profile\SuperAdmin`, `Team\Change`, `Socialite\Buttons`) sono ricomparsi.

Il fix vive solo nel working tree locale finché non arriva su `laraxot/module_user_fila5`:
un nuovo pull può ricancellarlo.

## Successo piattaforma

- [x] Zero alias `@livewire('…')` nel chrome User (`AdminPanelProvider` = FQCN, verificato 2026-09-21: rr. 25-38)
- [ ] `app/Http/Livewire` vuoto dove il gemello widget esiste (restano `PrivacyPolicy`, `TermsOfService`, `Profile\DeleteAccount` → 10.4; `app/Livewire/Logout` orfano → residuo 10.3; cache `_components.json` e file `.no`/`.wip`/`.test`/`.to_widget` da eliminare)
- [ ] Zero `ViewCopyAction` / `dddx` UI User (`dddx('wip')` ancora in `TermsOfService.php:32`)
- [x] Un SocialLoginWidget, due route (FO vs panel) via `$redirectRoute`
- [ ] `/admin` 200 senza hint path (vhost locale non verificato in questa sessione)
- [x] Ogni modulo ha `docs/bmad/livewire-inventory.md` come SSoT locale


---

## Fonte: `docs/bmad/perfection-brainstorming.md`

---
title: "Brainstorming — Perfezione assoluta del modulo User"

title: "Brainstorming: Perfezione assoluta del modulo User"
type: brainstorming
module: User
status: done
related:
  - ./perfection-prd.md
  - ./perfection-architecture.md
  - ./perfection-epics.md
  - ./perfection-decision-log.md
  - ./epics.md
  - ./decision-log.md
updated: 2026-10-07
tags: [docs, user, bmad]
qmd: "brainstorming: audit a 360 gradi, modulo user verso la perfezione assoluta user"
---

# Brainstorming: audit a 360 gradi, modulo User verso la perfezione assoluta

## Metodo

Audit read-only, 7 dimensioni indipendenti, eseguito da agenti `general-purpose` con
tool reali (Bash/Read/Grep, verificati `tool_uses > 0` in ogni notifica). Nessun file
modificato, nessuna scrittura su DB, nessuna migration eseguita. Ogni finding qui sotto
è citato a `file:riga` con il comando/verifica reale che lo ha prodotto — dove un claim

è citato a `file:riga` con il comando/verifica reale che lo ha prodotto: dove un claim
di documentazione preesistente non era riproducibile nel codice attuale, l'ho segnalato
esplicitamente (git/codice batte la doc, standing order #3).

Copre l'intero modulo (112 model, 357 file Filament, 57 Actions, 310 test, 103
migration, 3832 file `docs/`), non solo la campagna Epic 9/10 (SuperAdmin widget +
ritiro Livewire) già in corso — quella campagna resta autonoma e non viene toccata.

---

## 1. Sicurezza (identity/auth) — la dimensione più critica

### 1.1 CRITICO — `UserPolicy` bypassa l'autorizzazione su view/create/update/delete

`laravel/Modules/User/app/Models/Policies/UserPolicy.php` estende `UserBasePolicy`
(pass-through vuoto verso `XotBasePolicy`) invece di `BaseUserPolicy.php` (classe
sorella quasi omonima, ben scritta, a controllo di ruolo — `hasRole(['super-admin',
'admin','hr-manager'])` — ma **mai estesa da nessuno**, `grep -rln "extends

ritiro Livewire) già in corso: quella campagna resta autonoma e non viene toccata.


## 1. Sicurezza (identity/auth): la dimensione più critica

### 1.1 CRITICO: `UserPolicy` bypassa l'autorizzazione su view/create/update/delete

sorella quasi omonima, ben scritta, a controllo di ruolo: `hasRole(['super-admin',
'admin','hr-manager'])`: ma **mai estesa da nessuno**, `grep -rln "extends
BaseUserPolicy"` → 0 risultati, dead code).

Risultato: `view()`, `create()`, `update()`, `delete()` ritornano tutti `true`
incondizionatamente per qualunque coppia utente/target. Verificato che Laravel
auto-discover la policy per convenzione (`{namespace}\Policies\{Model}Policy`,
`grep -rln "Gate::policy(\|protected \$policies"` sui Providers → zero registrazioni
esplicite, quindi la policy attiva è quella auto-scoperta). `UserResource.php`
(Filament) non ha override (`canEdit`/`canDelete`/`authorize(` → 0 risultati), quindi
eredita l'autorizzazione di default basata su Policy.

**Impatto:** qualunque utente autenticato che ottenga lo UUID di un altro utente puo',
navigando a `/…/users/{uuid}/edit`: vedere il profilo di qualsiasi utente, cambiarne
email/password (**account takeover**), eliminarne l'account — admin inclusi, nessun
self-check.

**Causa strutturale:** naming collision `BaseUserPolicy` / `UserBasePolicy` — due
classi quasi identiche nel nome, ruoli opposti. Pattern già noto in memoria di
progetto (`filament-hook-naming-collision.md`), qui si ripete sulle Policy.

### 1.2 CRITICO — nessun rate limiting sul login

`grep -rn "throttle"` in tutto il modulo → un solo risultato, dentro
`laravel/Modules/User/routes/auth.php`, il cui intero contenuto (righe 4-26) e'
avvolto in un blocco di commento (`/* ... */`) — morto/inattivo. `grep -rn

email/password (**account takeover**), eliminarne l'account: admin inclusi, nessun

**Causa strutturale:** naming collision `BaseUserPolicy` / `UserBasePolicy`: due

### 1.2 CRITICO: nessun rate limiting sul login

avvolto in un blocco di commento (`/* ... */`): morto/inattivo. `grep -rn
"RateLimiter::\|tooManyAttempts\|hit("` in `app/` → 0 risultati. `LoginWidget.php` /
`BaseAuthWidget.php` (i componenti Filament che gestiscono davvero il login) non
contengono `HasRateLimitedForms` ne' logica di throttling propria.

**Impatto:** nessuna protezione contro brute-force/credential-stuffing sul form di
login reale.

### 1.3 ALTO — cancellazione account (GDPR) non fa cascade, lascia PII orfane

Nessun modulo `Gdpr` in questo repo (`find laravel/Modules -iname "*gdpr*"` → vuoto).
Unico punto di cancellazione: `laravel/Modules/User/app/Actions/User/
DeleteUserAction.php` — fa solo `$this->authGuard->logout()` (guard/sessione

### 1.3 ALTO: cancellazione account (GDPR) non fa cascade, lascia PII orfane

DeleteUserAction.php`: fa solo `$this->authGuard->logout()` (guard/sessione
corrente) e `$user->delete()` (hard delete, `SoftDeletes` commentato in
`BaseUser.php`).

Le migration di `oauth_access_tokens`, `oauth_auth_codes`, `socialite_user` usano
`$table->foreignIdFor($userClass,'user_id')` **senza** `.constrained()`/
`.cascadeOnDelete()` — nessun vincolo FK reale (verificato leggendo per intero
`2023_01_01_000003_create_oauth_access_tokens_table.php` e
`..._create_socialite_user_table.php`). `UserObserver::deleting()` pulisce solo il

`.cascadeOnDelete()`: nessun vincolo FK reale (verificato leggendo per intero
`..._create_socialite_users_table.php`). `UserObserver::deleting()` pulisce solo il
personal team. `RevokeAllUserTokensAction.php` esiste gia' ma non e' mai chiamata da
`DeleteUserAction` (unico consumer: `OauthAccessTokenResource.php`, azione manuale
admin).

**Impatto:** dopo "elimina account" restano righe orfane con PII (email, nome,
avatar, token) in `profiles`, `socialite_user`, `authentications`, `model_has_role`;
token OAuth/Passport restano `revoked=false`.

### 1.4 ALTO — token OAuth Socialite salvati in chiaro

### 1.4 ALTO: token OAuth Socialite salvati in chiaro

`laravel/Modules/User/app/Models/SocialiteUser.php`: proprieta' `token` e' `fillable`
ma **nessun cast** (`'token' => 'encrypted'` assente). La colonna `socialite_user.
token` (TEXT) contiene il token OAuth del provider esterno (Google/Facebook/...) in
chiaro.

### 1.5 MEDIO — mass assignment strutturale dormiente

### 1.5 MEDIO: mass assignment strutturale dormiente

`laravel/Modules/User/app/Actions/CreateUserAction.php` (top-level) fa
`User::create([...$attributes, ...($this->data ?? [])])`. `Modules\User\Datas\
CreateUserData` espone come proprieta' settabili `is_active`, `email_verified_at`,
`password_expires_at`, `is_otp`, `type`, `state`, incluso `id` — tutti `fillable` su
`BaseUser`. Nessun caller reale oggi (solo test), ma landmine se collegato a un
endpoint di registrazione self-service senza whitelisting.

### 1.6 MEDIO — naming collision `BaseUserPolicy` vs `UserBasePolicy`

Vedi 1.1 — causa strutturale del bug critico, va risolta insieme al fix.

### 1.7 BASSO — schema drift `model_has_permission` vs `model_has_permissions`

Sulla connessione `user` coesistono entrambe le tabelle (singolare/plurale), 0 righe
ciascuna — solo `model_has_role` (singolare) e' in uso con 482 righe. Duplicazione di

`password_expires_at`, `is_otp`, `type`, `state`, incluso `id`: tutti `fillable` su

### 1.6 MEDIO: naming collision `BaseUserPolicy` vs `UserBasePolicy`

Vedi 1.1: causa strutturale del bug critico, va risolta insieme al fix.

### 1.7 BASSO: schema drift `model_has_permission` vs `model_has_permissions`

ciascuna: solo `model_has_role` (singolare) e' in uso con 482 righe. Duplicazione di
schema da ripulire, non exploitable ora.

### Verifiche pulite (nessun finding)

- **Data debt morph map** (da `decision-log.md`, voce 2026-09-21): 40 righe stantie
  `model_type='Modules\Quaeris\Models\User'` riguardano il tenant **Quaeris**, non
  questa installazione. Verifica read-only su Ptv (`SELECT ... GROUP BY` via tinker,
  connessione `user`, host 10.100.200.53): `model_has_role` ha **482/482 righe con
  `model_type='user'`, zero righe stantie**. Il debito descritto nel decision-log non
  e' (piu') presente su Ptv.
- Mass assignment diretto: `$fillable` esiste, niente `$guarded=[]` pericoloso;
  `password`/`remember_token`/`two_factor_*` in `$hidden`.
- Hashing password: cast `'password' => 'hashed'` commentato ma hashing forzato via
  mutator esplicito in `BaseUser.php` — rischio mitigato a livello model.

  mutator esplicito in `BaseUser.php`: rischio mitigato a livello model.
- Log dati sensibili: `ProfileEditVoltComponent.php` logga solo `password_length`,
  mai il valore.

---

## 2. Architettura (Models/Datas/Contracts/Traits/Actions)

### 2.1 ALTO — 3 classi `CreateUserAction` duplicate, responsabilita' sovrapposte

- `Actions\CreateUserAction` — validazione + welcome email + audit log, model
  concreto (`User`).
- `Actions\User\CreateUserAction` — one-liner `app(User::class)->create($data)`,
  model concreto, usato da `Datas/CreateUserData.php`.
- `Actions\Socialite\CreateUserAction` — **corretta**: `UserContract` +
  `XotData::make()->getUserClass()`, pattern SSoT gia' presente nel modulo, solo non
  applicato ovunque.

### 2.2 ALTO — `app/Adapters/**` e' codice morto byte-identico ad `app/Actions/**`

### 2.1 ALTO: 3 classi `CreateUserAction` duplicate, responsabilita' sovrapposte

- `Actions\CreateUserAction`: validazione + welcome email + audit log, model
- `Actions\User\CreateUserAction`: one-liner `app(User::class)->create($data)`,
- `Actions\Socialite\CreateUserAction`: **corretta**: `UserContract` +

### 2.2 ALTO: `app/Adapters/**` e' codice morto byte-identico ad `app/Actions/**`

3 coppie di classi duplicate (`Otp/Hasher.php`, `EmailDomainAnalyzer.php`,
`UserNameFieldsResolver.php`), zero caller in produzione (unico consumer: il proprio
test dedicato), ciascuna con test suite propria duplicata. `diff` conferma differenza
di solo namespace.

### 2.3 MEDIO — 4 punti type-hintano `User` concreto invece di `UserContract`

### 2.3 MEDIO: 4 punti type-hintano `User` concreto invece di `UserContract`

- `app/Actions/CreateUserAction.php:45` `handle(): User`
- `app/Actions/User/CreateUserAction.php:19` `execute(array $data): User`
- `app/Actions/Activity/LogRegistrationAction.php:19` `execute(User $user, ...)`
- `app/Observers/UserObserver.php:25,67` `created(User $user)`, `deleting(User $user)`
  (Observer legato a evento Eloquent — severita' bassa, accettabile)

  (Observer legato a evento Eloquent: severita' bassa, accettabile)

Contro 20 Actions che usano correttamente `UserContract`. Contro-esempio virtuoso:
`app/Actions/Socialite/CreateUserAction.php:20-31`.

### 2.4 ALTO — fallback hardcoded a modulo di progetto specifico

`app/Datas/DeviceData.php:78-80` — `DeviceData::getSynchronizationId()` genera un

### 2.4 ALTO: fallback hardcoded a modulo di progetto specifico

`app/Datas/DeviceData.php:78-80`: `DeviceData::getSynchronizationId()` genera un
fatal error garantito in questo progetto: `Class "Modules\Egea\Models\Synchronization"
not found` (Egea e' un modulo di un progetto sibling, non presente qui). Altri
riferimenti cross-modulo (`Tenant`, `Media`, `Notify`) sono dipendenze infrastrutturali
legittime, non leak specifici di progetto.

### 2.5 confermato conforme — boundary XotBase

### 2.5 confermato conforme: boundary XotBase

Tutte le 6 hit iniziali di un grep grezzo `extends Resource|Page|Widget` risalgono a
XotBase una volta verificata la classe genitore effettiva (alias `use ... as
EditRecord` che maschera il nome, ma tecnicamente conforme). L'unica vera estensione
diretta di Filament (`BaseAuthWidget.php.no:10 extends Widget`) e' in un file
disabilitato (`.php.no`, fuori autoload) — dead code che violerebbe la regola se
riattivato.

### 2.6 confermato conforme — SSoT morph map

disabilitato (`.php.no`, fuori autoload): dead code che violerebbe la regola se

### 2.6 confermato conforme: SSoT morph map

`laravel/Modules/Tenant/app/Providers/TenantServiceProvider.php:179-194`
(`buildMorphMap`) contiene il fix gia' descritto in `decision-log.md`: forza
`$typedMap['user'] = XotData::make()->getUserClass()` dopo il loop config.
`IsProfileTrait::user()` usa correttamente la stessa SSoT per la relazione
`belongsTo`. Nessun altro punto in `Modules/User` costruisce/consuma una morph map
propria in conflitto.

### 2.7 BASSO — migration `_bak/` clutter non eseguibile ma pericoloso

### 2.7 BASSO: migration `_bak/` clutter non eseguibile ma pericoloso

`database/migrations/_bak/2026_02_13_172135_add_lang_column.php` duplica esattamente
il nome del migration live. Verificato non eseguibile (`glob()` non ricorsivo in
`nwidart/laravel-modules`), ma resta landmine se la logica di loading cambia.

---

## 3. Qualita' codice / Filament (357 file)

### 3.1 ALTA — PHPMD e PHPInsights entrambi inutilizzabili in questo ambiente

- `laravel/phpmd.phar` (3.16MB): `PharException: manifest cannot be larger than
  100 MB` — phar corrotto/troncato.
- `vendor/bin/phpmd` (fallback): `Declaration of PDepend\...\PdependExtension::load()
  must be compatible with Symfony\...\ExtensionInterface::load()` — conflitto
  versione pdepend/symfony-di.
- `laravel/phpinsights.phar` — 0 byte (mai scaricato). Fallback `php artisan insights`
  fallito al 99% (1281/1282) con `ComposerNotFound: composer.lock not found` —
  `laravel/composer.lock` non esiste sul filesystem, `--disable-security-check` non
  previene il fatal.

**Nessun dato PHPMD/PHPInsights ottenibile** — gate di qualita' incompleto per
l'intero repo, non solo User.

### 3.2 ALTA — PHPStan "0 errori" con 11 soppressioni inline nascoste

### 3.1 ALTA: PHPMD e PHPInsights entrambi inutilizzabili in questo ambiente

  100 MB`: phar corrotto/troncato.
  must be compatible with Symfony\...\ExtensionInterface::load()`: conflitto
- `laravel/phpinsights.phar`: 0 byte (mai scaricato). Fallback `php artisan insights`
  fallito al 99% (1281/1282) con `ComposerNotFound: composer.lock not found` -

**Nessun dato PHPMD/PHPInsights ottenibile**: gate di qualita' incompleto per

### 3.2 ALTA: PHPStan "0 errori" con 11 soppressioni inline nascoste

`php -d memory_limit=2048M ./vendor/bin/phpstan analyse --memory-limit=-1
--no-progress Modules/User` → `[OK] No errors` (level 10/max, verificato reale). Ma
11 `@phpstan-ignore` inline in `Modules/User/app`, di cui **7 concentrate in
`Modules/User/app/Models/Traits/HasTeams.php`** (righe 97, 184, 186, 188, 190, 192 —

`Modules/User/app/Models/Traits/HasTeams.php`** (righe 97, 184, 186, 188, 190, 192 -
`method.notFound`, `return.type`, `property.nonObject`, `argument.type`). Lo "zero"
non e' pulizia totale, e' pulizia + soppressione mirata su un file hot-spot (lo
stesso file e' flaggato anche da Pint).

### 3.3 Pint --test — FAIL, 5 file, 18 fixer

### 3.3 Pint --test: FAIL, 5 file, 18 fixer

`app/Models/Models/BaseUser.php` (3 fixer: `braces`, `braces_position`,
`blank_lines_before_namespace`) e `app/Models/Traits/HasTeams.php` (4 fixer:
`braces`, `unary_operator_spaces`, `braces_position`,
`not_operator_with_successor_space`) — gli stessi 2 file applicativi coinvolti nel
punto 3.2. 3 file di test con violazioni minori.

### 3.4 XotBase compliance — quasi 100%, verificato per famiglia

Tables 39/39, Forms 40/40, List Pages 33/33, Edit Pages 28/28, Create Pages 22/22,
View Pages 28/28, RelationManagers 22/22, Widgets 26/26 — tutti verificati con
controllo dei falsi positivi (alias `use X as Y`, glob che matcha Columns invece di
Table class). Unica violazione reale: `BaseAuthWidget.php.no` (vedi 2.5), dead code.

### 3.5 BASSO — inconsistenza architetturale `getTableColumns` posizionamento

`not_operator_with_successor_space`): gli stessi 2 file applicativi coinvolti nel

### 3.4 XotBase compliance: quasi 100%, verificato per famiglia

View Pages 28/28, RelationManagers 22/22, Widgets 26/26: tutti verificati con

### 3.5 BASSO: inconsistenza architetturale `getTableColumns` posizionamento

76 file totali con `getTableColumns`, la stragrande maggioranza su `Tables/
*Table.php` dedicate. 4 eccezioni con l'hook sulla root della Resource/Widget:
`OauthAccessTokenResource.php:166`, `OauthPersonalAccessClientResource.php:39`,
`SsoProviderResource.php:30`, `RecentLoginsWidget.php:35` (widget, contesto diverso).
Le prime 3 sono Resource nei Cluster Passport/Socialite sul pattern monolitico
pre-separazione `Tables/` — non hard-violation (`XotBaseResource` permette entrambi),
debito di migrazione verso il pattern usato dalle altre 39 Resource.

### 3.6 confermato — 0 violazioni reali "array una chiave per riga" in scope

pre-separazione `Tables/`: non hard-violation (`XotBaseResource` permette entrambi),

### 3.6 confermato: 0 violazioni reali "array una chiave per riga" in scope

Regex mirata su `app/Filament` + `app/Actions`: tutti i match sono falsi positivi
(riga commentata, arrow function `fn(...) => ...`). **Fuori scope pero' trovato per
caso**: `Modules/User/lang/it/login.php:7-11` ha array annidati multi-chiave su riga
singola — violazione reale, ma fuori dal perimetro Filament/Actions di questo check.

### 3.7 MEDIO — 41 `->label()` espliciti, 17 file, contro convenzione

singola: violazione reale, ma fuori dal perimetro Filament/Actions di questo check.

### 3.7 MEDIO: 41 `->label()` espliciti, 17 file, contro convenzione

Contraddice la memoria di progetto "label autoconfigurate via LangServiceProvider".
Hotspot: `ClientsRelationManager.php` (5), `OauthPersonalAccessClientResource.php`
(5), `TokensRelationManager.php` (5), `OauthDeviceCodeResource.php` (4).

### 3.8 MEDIO — Livewire residuo, doc `livewire-inventory.md` con claim non riproducibili

### 3.8 MEDIO: Livewire residuo, doc `livewire-inventory.md` con claim non riproducibili

3 classi attive in `app/Http/Livewire` (`PrivacyPolicy.php`, `TermsOfService.php`,
`Profile/DeleteAccount.php`) + `app/Livewire/Logout.php` orfano, come gia'
documentato. **Confermato reale:** `dddx('wip')` attivo in `TermsOfService.php:32`
dentro un metodo `testfunction()` — debug code in produzione.

**Contraddetto dal codice attuale** (git batte la doc, standing order #3):
- Doc dice "`DeleteAccountWidget::destroy()` usa `->run()` inesistente" — verificato
  `DeleteAccountWidget.php:53` usa `app(DeleteUserAction::class)->execute(...)`. File
  riscritto nel commit `63d53469f8` (2026-09-21, stessa data della doc) — claim non
  riproducibile.
- Doc dice "`lang/it/login.php` troncato (ritorna int)" — file attuale: 33 righe,
  struttura array valida, ultima modifica 2026-09-15 (precedente alla doc).
- Doc dice "`login.blade.php` troncato a una riga" — file attuale: 116 righe, ben
  formato.

**Gap:** `livewire-inventory.md` (base della story 10.4) contiene almeno 2 claim di
bug non riscontrabili oggi — da verificare/correggere prima di usarla come base di
lavoro per 10.4 (attualmente `blocked`).

### 3.9 BASSO — dead code, glob del task intercetta solo 5 di ~19 file morti

dentro un metodo `testfunction()`: debug code in produzione.

- Doc dice "`DeleteAccountWidget::destroy()` usa `->run()` inesistente": verificato
  riscritto nel commit `63d53469f8` (2026-09-21, stessa data della doc): claim non
- Doc dice "`lang/it/login.php` troncato (ritorna int)": file attuale: 33 righe,
- Doc dice "`login.blade.php` troncato a una riga": file attuale: 116 righe, ben

bug non riscontrabili oggi: da verificare/correggere prima di usarla come base di

### 3.9 BASSO: dead code, glob del task intercetta solo 5 di ~19 file morti

Pattern richiesto (`*.bak|*.orig|*Old.php|*Legacy.php|*V2.php`): 5 file `.bak`. Find
allargata mostra molti altri: 4 `.old` (`Contracts/CanComment.php.old`,
`Contracts/PassportHasApiTokensContract.php.old`, `Models/OauthAccessToken.php.old`,
`Models/Traits/HasRelations.php.old`), 1 `.to_xot`, 1 `.backup-20251015-092511`, 2
`.no` (incl. `BaseAuthWidget.php.no`), 1 `.corrected`
(`Widgets/LogoutWidget.php.corrected`), oltre a `.wip`/`.test`/`.md`/`.json` sparsi
dentro `app/Filament`.

### 3.10 BASSO — 3 helper Actions fuori convenzione QueueableAction

### 3.10 BASSO: 3 helper Actions fuori convenzione QueueableAction

56/57 file in `app/Actions` usano `QueueableAction`. 3 eccezioni (`Otp/Hasher.php`,
`Socialite/Utils/EmailDomainAnalyzer.php`, `Socialite/Utils/
UserNameFieldsResolver.php`) sono helper/value-object senza `execute()`, ambiguita'
con la regola no-services/Actions-only.

### 3.11 file orfano — `app/Models/Models/BaseUser.php`

Namespace errato `Modules\User\Models\Models`, versione vecchia/minimale rispetto a
`Models/BaseUser.php`. Non referenziato da autoload utile trovato — candidato a

### 3.11 file orfano: `app/Models/Models/BaseUser.php`

`Models/BaseUser.php`. Non referenziato da autoload utile trovato: candidato a
rimozione (memoria "il duplicato si cancella, non si preserva").

---

## 4. Test coverage (310 test)

### 4.1 ALTO — `UserPolicy` (la policy bypassata, vedi 1.1) ha zero copertura

### 4.1 ALTO: `UserPolicy` (la policy bypassata, vedi 1.1) ha zero copertura

`grep -rl "\bUserPolicy\b" tests/` → 0 risultati. La combinazione "logica permissiva
+ zero test" ha permesso al bug 1.1 di restare invisibile.

### 4.2 ALTO — intero namespace `Actions/Shield/*` sistematicamente scoperto

### 4.2 ALTO: intero namespace `Actions/Shield/*` sistematicamente scoperto

9/57 Actions a zero riferimenti in test, tutte confermate `QueueableAction`+
`execute()`: `Authentication/GetAuthenticationLogQueryForAuthenticatableAction`,
`GetPermissionModelAction` (**e** il suo duplicato quasi identico in `Shield/`),
`Notification/IsNotificationSchemaReadableAction`,
`Shield/ResolveExclusionsConfigurationAction`,
`Shield/ResolveFilamentUserConfigurationAction`,
`Shield/ResolvePermissionsConfigurationAction`,
`Shield/ResolveShieldAuthenticationConfigurationAction`,
`Shield/ResolveShieldResourceConfigurationAction`,
`Shield/ResolveSuperAdminConfigurationAction`.

### 4.3 ALTO — 4 test skippati per un bug gia' risolto (skip stale)

`tests/Feature/Filament/Widgets/Auth/LoginWidgetTest.php:60,81,94,115` — skip con
commento "blocked by pre-existing bug: login.blade.php truncated ... story 10.3".
Verifica statica: `login.blade.php` e' oggi 116 righe ben formate, `lang/it/
login.php` ritorna un array valido. Il bug citato risulta gia' risolto (coerente con
3.8) — questi 4 test bloccano copertura reale del `LoginWidget` senza motivo attuale.

### 4.3 ALTO: 4 test skippati per un bug gia' risolto (skip stale)

`tests/Feature/Filament/Widgets/Auth/LoginWidgetTest.php:60,81,94,115`: skip con
3.8): questi 4 test bloccano copertura reale del `LoginWidget` senza motivo attuale.

### 4.4 10 model pivot/junction a zero riferimenti in test

`Membership`, `ModelHasPermission`, `ModelHasRole`, `ModelRole`, `PermissionRole`,
`PermissionUser`, `PersonalAccessToken`, `ProfileTeam`, `RoleHasPermission`,
`TenantUser` — tutti hanno factory ma zero uso in test (verificato per riferimento di

`TenantUser`: tutti hanno factory ma zero uso in test (verificato per riferimento di
classe, non solo nome file, per evitare falsi negativi).

### 4.5 16/38 Policy solo "can be instantiated", zero assert su logica reale

`PoliciesTest.php` smoke-testa l'istanziazione di 16 policy; solo `RolePolicy` e
`TeamPolicy` hanno test comportamentale reale (`UserPolicyBehaviorTest.php`). 19
policy a zero riferimenti.

### 4.6 6 trait a zero riferimenti anche indiretti

`HasModules`, `HasSocialite`, `HasTeamsMembershipAdministration`, `HasTenants`,
`InteractsWithTenant`, `IsTenant`.

### 4.7 nessun guard test architetturale

Zero risultati per `arch()` (Pest architecture preset) o file `*Arch*`. Mancano
guard test per: array one-key-per-line (regola solo in `.cursor/rules/`, non
eseguibile), Form/Column parity, no-`RefreshDatabase` (oggi vera "per fortuna", non
garantita — vedi memoria `regola-senza-test-regredisce`), XotBase-only extension,
policy coverage minimo.

### 4.8 positivo — factory 1:1 perfetto

38/38 model concreti hanno factory corrispondente, nessun gap, nessuna orfana.

### 4.9 positivo — 0 occorrenze `RefreshDatabase`

Conforme alla regola dati sacri, nessuna violazione trovata (21 skip/dead test in 11
file, in gran parte skip condizionali legittimi su schema mancante — 4 dei quali

garantita: vedi memoria `regola-senza-test-regredisce`), XotBase-only extension,

### 4.8 positivo: factory 1:1 perfetto


### 4.9 positivo: 0 occorrenze `RefreshDatabase`

file, in gran parte skip condizionali legittimi su schema mancante: 4 dei quali
sono lo skip stale del punto 4.3).

### 4.10 duplicazione infrastruttura test

`tests/Helpers.php` (787 righe) vs `tests/Support/helpers.php` (530 righe) — diff

`tests/Helpers.php` (787 righe) vs `tests/Support/helpers.php` (530 righe): diff
mostra sovrapposizione quasi totale.

### 4.11 contaminazione cartella test

`tests/Unit/graphify-out/cache/ast/v0.9.33/` — cache AST di `graphify` finita dentro

`tests/Unit/graphify-out/cache/ast/v0.9.33/`: cache AST di `graphify` finita dentro
`tests/Unit/` invece che in `graphify-out/` a root progetto.

---

## 5. Performance

### 5.1 ALTO — N+1 attivo e confermato — `OauthClientResource` (cluster Passport)

`Filament/Clusters/Passport/Resources/OauthClientResource.php:31-48` — `table()`

### 5.1 ALTO: N+1 attivo e confermato: `OauthClientResource` (cluster Passport)

`Filament/Clusters/Passport/Resources/OauthClientResource.php:31-48`: `table()`
override reale (invocato da Filament) con `TextColumn::make('owner.name')` su
relazione polimorfica `owner`, **nessun** `getEloquentQuery()` override in tutto il
file (95 righe). Ogni riga della lista OAuth Clients lazy-loada `owner`
individualmente. Il resource gemello non-cluster ha lo stesso pattern colonne ma
**correttamente** eager-loadato — il fix e' gia' lo standard nel modulo, solo
applicato in modo incoerente.

### 5.2 ALTO — `PassportStatsWidget` — polling 5s default, 5 COUNT non cachate

**correttamente** eager-loadato: il fix e' gia' lo standard nel modulo, solo

### 5.2 ALTO: `PassportStatsWidget`: polling 5s default, 5 COUNT non cachate

Ne' il widget ne' `XotBaseStatsOverviewWidget` sovrascrivono `$pollingInterval`
(default Filament `'5s'` via `CanPoll`). 5 query COUNT/aggregate non cachate eseguite
ogni 5 secondi per ogni utente con la dashboard Passport aperta.

### 5.3 ALTO — cache assente su tutto il modulo (0/357 file)

### 5.3 ALTO: cache assente su tutto il modulo (0/357 file)

Zero `Cache::`/`remember()`/`cache()` in tutto `app/`. Colpisce in particolare
`UsersChartWidget.php:94-103` e `UserTypeRegistrationsChartWidget.php:54-60` (query
`Trend` GROUP BY per day, fino a 90 giorni, ad ogni render). Nota positiva: entrambi
hanno `pollingInterval = null`, quindi non c'e' repolling automatico.

### 5.4 MEDIO — 2 notifiche su 3 non in coda

### 5.4 MEDIO: 2 notifiche su 3 non in coda

`Notifications/Auth/ResetPassword.php` e `VerifyEmail.php` estendono le classi base
Laravel (non `ShouldQueue`), inviano mail in modo sincrono bloccando la request.
Confronto corretto: `Otp.php` implementa `ShouldQueue` esplicitamente.

### 5.5 MEDIO — bulk action con UPDATE per-utente in loop invece di batch

### 5.5 MEDIO: bulk action con UPDATE per-utente in loop invece di batch

Duplicato in `OauthAccessTokenResource.php:145-152` e `:293-300` (il secondo blocco
e' dead code, vedi 5.7): `RevokeAllUserTokensAction::execute()` fa una `UPDATE ...
WHERE user_id = ?` per ogni utente selezionato invece di `whereIn(...)->update(...)`.

### 5.6 MEDIO — eager loading dichiarato ma mai usato, 4 resource su 17

### 5.6 MEDIO: eager loading dichiarato ma mai usato, 4 resource su 17

`TeamUserResource.php:24` (`with(['team','user'])`), `TenantUserResource.php:24`
(`with(['tenant','user'])`), `TeamInvitationResource.php:41` (`with(['team'])`),
`AuthenticationLogResource.php:27` (`with(['authenticatable'])`, relazione
polimorfica — 1 query extra per ogni `authenticatable_type` distinto) — le rispettive
Table class mostrano solo ID raw, mai le relazioni caricate. Query sprecate ad ogni
load di lista.

### 5.7 MEDIO — 144 righe di codice morto duplicato su hook tabella

`OauthAccessTokenResource.php:166-309` — `getTableColumns()`, `getTableFilters()`,

polimorfica: 1 query extra per ogni `authenticatable_type` distinto): le rispettive

### 5.7 MEDIO: 144 righe di codice morto duplicato su hook tabella

`OauthAccessTokenResource.php:166-309`: `getTableColumns()`, `getTableFilters()`,
`getTableActions()`, `getTableBulkActions()` mai invocati (la classe ha gia' un
override completo di `table()` righe 38-165). Duplica in modo non sincronizzato la
stessa logica di revoca-token del punto 5.5. Coerente con story gemella gia'
tracciata: `xotbaseresourcetable-dead-code-duplicate-table-classes-followup.story.md`.

### 5.8 BASSO — `save()` ridondante dopo `sync()` in bulk action

`PermissionResource/Pages/ListPermissions.php:90-105` — `save()` dopo `sync()` in
loop genera una UPDATE inutile per ogni record selezionato.

### 5.9 BASSO — N+1 bounded su RelationManager

`UserResource/RelationManagers/OauthTokensRelationManager.php:34-35` — colonna
`client.name` senza eager load, ma impatto limitato (righe annidate nella vista di
un singolo User, ≤ paginazione).

### 5.10 nota metodologica importante — dead code silenzioso da wiring Filament

### 5.8 BASSO: `save()` ridondante dopo `sync()` in bulk action

`PermissionResource/Pages/ListPermissions.php:90-105`: `save()` dopo `sync()` in

### 5.9 BASSO: N+1 bounded su RelationManager

`UserResource/RelationManagers/OauthTokensRelationManager.php:34-35`: colonna

### 5.10 nota metodologica importante: dead code silenzioso da wiring Filament

Un `getTableColumns()` scritto su una `ListRecords` page **non viene mai chiamato**
se la Resource non ha un proprio `table()` override (Filament passa da
`getTableClass()` → la classe `*Table` dedicata, vedi
`XotBaseListRecords.php:17-21`). Due finding iniziali (`RoleResource/Pages/
ListRoles.php:27`, `BaseProfileResource/Pages/ListProfiles.php:32-78` — quest'ultimo

ListRoles.php:27`, `BaseProfileResource/Pages/ListProfiles.php:32-78`: quest'ultimo
con un `$record->update()` pericoloso dentro una callback colonna) sono stati
**declassati** dopo verifica: sono dead code silenzioso, non bug attivi in
produzione. Resta comunque igiene del codice da bonificare (codice pericoloso che
sembra vivo).

---

## 6. Schema / migrazioni (103 file)

*(sintesi dal report dell'agente eloquent — findings principali, testo integrale
dell'agente conservato nella cronologia task del run)*

- **Drift UUID/PK cross-modulo**: `profiles.id` in `Modules\Ptv` e in `Modules\User`
  non condividono lo stesso pattern di generazione — rischio di incoerenza tra
  installazioni che montano entrambi i moduli.
- **FK cascade mancante** sulla maggior parte delle tabelle (confermato anche
  dall'audit sicurezza, punto 1.3, per `oauth_access_tokens`/`socialite_user`) —
  fanno eccezione `team_user` e `team_permissions`, che hanno vincoli FK reali.
- **Morph map confermata corretta** anche dal punto di vista schema (coerente con
  2.6): risoluzione per-tenant, nessun FQCN hardcoded nello schema.
- **`BaseTenant.php`** — gap nella generazione UUID segnalato, da verificare insieme

*(sintesi dal report dell'agente eloquent: findings principali, testo integrale

  non condividono lo stesso pattern di generazione: rischio di incoerenza tra
  dall'audit sicurezza, punto 1.3, per `oauth_access_tokens`/`socialite_user`) -
- **`BaseTenant.php`**: gap nella generazione UUID segnalato, da verificare insieme
  al punto 15.1/15.3 (drift profiles).
- **Clutter migration directory**: file relitto `.boh`/`.wip`/`.old` oltre al gia'
  noto `_bak/` (punto 2.7).
- **Colonne status-come-stringa senza cast enum**: multiple tabelle usano stringhe
  libere per campi di stato invece di enum PHP nativi/cast, rischio di valori
  incoerenti non validati a livello applicativo.
- **Schema drift** `model_has_permission`/`model_has_permissions` (vedi 1.7) e'
  visibile anche qui come tabelle duplicate a livello migration.

---

## 7. Documentazione (`docs/`, 3832 file, 60 cartelle)

### 7.1 CRITICO (per volume) — bug di self-nesting/naming patologico, 626 file (~16%)

### 7.1 CRITICO (per volume): bug di self-nesting/naming patologico, 626 file (~16%)

- 612 file vivono dentro un path con una cartella ripetuta immediatamente su se
  stessa (`X/X/...`). Hotspot: 573 file sotto `2fa/2fa/...` (dentro `-integration/`
  e `_integration/`), 39 sotto `bmad/bmad/...` (annidato fino a **8 livelli**:
  `bmad/bmad/bmad/bmad/bmad/bmad/bmad/bmad`).
- `docs/docs/` (nesting a 4 livelli): confermato reale — diff tra

- `docs/docs/` (nesting a 4 livelli): confermato reale: diff tra
  `docs/docs/decisions/2fa-user-model-decision.md` e
  `docs/docs/docs/docs/decisions/2fa-user-model-decision.md` e' **vuoto** (contenuto
  identico, solo path duplicato).
- 46 file con nome base >100 caratteri (fino a 190), frasi intere come nome file
  (es. `Users should carefully review and align their data columns before
  uploading.md`).
- 15 file con spazi nel nome — violazione grave della convenzione kebab-case.

- 15 file con spazi nel nome: violazione grave della convenzione kebab-case.
- **Causa radice probabile**: un tool di generazione automatica di documentazione
  (verosimilmente un'integrazione AI che genera nomi file da frammenti di
  testo/errore invece che da un titolo breve) auto-invocato ricorsivamente su
  cartelle gia' processate, copiandole dentro se stesse e concatenando frammenti di
  frase nei nomi ad ogni passaggio. Affligge praticamente ogni cartella controllata
  (root `docs/`, `decisions/`, `archive/`, `-integration/`, `_integration/`, `bmad/`,
  `stories/`, `bug-fixes/`).

### 7.2 `docs/index.md` stale

8608 byte, ultima modifica 2026-01-24 (8 mesi fa), contenuto parzialmente
corrotto/duplicato (sezione `## Note` due volte). Elenca solo 6 cartelle
(`guides/`, `api/`, `architecture/`, `database/`, `troubleshooting/`, `deployment`)
— non menziona nessuna delle cartelle piu' popolose: `bmad` (382 file), `errori`
(353), `features` (228), `rector` (203), `roadmap` (177), `analysis` (141), `fixes`
(136), `testing` (118).

### 7.3 bug `.gitignore` — righe senza ancoraggio, gia' tracciato

- non menziona nessuna delle cartelle piu' popolose: `bmad` (382 file), `errori`

### 7.3 bug `.gitignore`: righe senza ancoraggio, gia' tracciato

`docs/.gitignore` righe 13-14 (`archive/**`, `legacy/**`) senza slash iniziale
(`/archive/**`), quindi non ancorate alla root di `docs/`. **Story gia' esistente**
in `docs/sprint-status.yaml` (root, righe 52125-52130):
`5.37-gitignore-archive-legacy-bug-user`, status `backlog`, owner `null` — da

`5.37-gitignore-archive-legacy-bug-user`, status `backlog`, owner `null`: da
riassegnare, non serve una nuova story.

### 7.4 cluster di cartelle sovrapposte (naming)

`bugfix`/`bugs`/`bug-fixes`/`bug-tracking`/`fixes`/`fixed` si sovrappongono
concettualmente; `archive`/`_archive`/`archive` (varianti case/underscore)
idem; `docs/docs` (vedi 7.1). Proposta (mai cancellare, solo merge/link/superseded):
designare `bugs/` (41 file, il piu' popoloso verificato) come cartella canonica per
il cluster bug*; `errori/` (353 file, 330 non sovrapposti) trattata a se', stesso
genere di contenuto ma non duplicato diretto.

### 7.5 47 file stub/placeholder (<100 byte)

Confermati scaffold auto-generati vuoti di contenuto (es. `docs/adr/README.md`: 66
byte, `# adr\n\nAuto-generated directory documentation.`), non documentazione persa
— coerente con memoria di progetto `tiny-scaffold-docs-pattern.md`.

### 7.6 naming convention — 19 file con suffisso numerico

`business-logic-analysis-1.md`, `dry-kiss-analysis-1.md`,
`architecture/architecture-1.md` — pattern classico di tool che duplica invece di

- coerente con memoria di progetto `tiny-scaffold-docs-pattern.md`.

### 7.6 naming convention: 19 file con suffisso numerico

`business-logic-analysis-documentation-themes.md`, `dry-kiss-analysis-modulo-user.md`,
`architecture/architecture-1.md`: pattern classico di tool che duplica invece di
sovrascrivere. Zero violazioni per data nel nome (`YYYY-MM-DD`). La violazione piu'
grave resta il punto 7.1 (nomi >100 caratteri, spazi).

---

## Sintesi per severita' (cross-dimensione)

| Severita' | Count | Dimensioni coinvolte |
|---|---:|---|
| CRITICO | 2 (+1 per volume: 7.1) | Sicurezza (1.1, 1.2), Documentazione (7.1) |
| ALTO | 11 | Sicurezza (1.3, 1.4), Architettura (2.1, 2.2, 2.4), Qualita' (3.1, 3.2), Test (4.1, 4.2, 4.3), Performance (5.1, 5.2, 5.3), Schema |
| MEDIO | ~14 | tutte le dimensioni |
| BASSO | ~15 | tutte le dimensioni |

**Collegamenti cross-dimensione rilevanti:**
- 1.1 (UserPolicy bypass) e 4.1 (zero test su UserPolicy) sono lo stesso problema
  visto da due angolazioni: la mancanza di test ha permesso al bug di restare
  invisibile.
- 1.3 (GDPR no-cascade) dipende dal fix schema (FK cascade mancanti, sezione 6) —

- 1.3 (GDPR no-cascade) dipende dal fix schema (FK cascade mancanti, sezione 6) -
  un fix Actions-only senza FK non e' sufficiente per garanzia strutturale.
- 2.1/2.2 (duplicazione CreateUserAction/Adapters) e 3.10 (helper fuori convenzione
  Actions) sono la stessa area di debito: consolidamento namespace `Actions/`.
  Vedi anche [[requisito-atterra-nel-modulo-del-meccanismo]] per il criterio di dove
  far atterrare la story di consolidamento.
- 3.8 (claim doc non riproducibili) blocca la story esistente `10.4` (gia'
  `blocked`) — la doc va corretta prima di sbloccarla.

  `blocked`): la doc va corretta prima di sbloccarla.


---

## Fonte: `docs/bmad/perfection-decision-log.md`

---
title: "Decision log — Perfezione assoluta del modulo User"

title: "Decision log: Perfezione assoluta del modulo User"
type: decision-log
module: User
status: living
track: perfection-campaign
related:
  - ./perfection-prd.md
  - ./perfection-architecture.md
  - ./perfection-epics.md
  - ./perfection-brainstorming.md
  - ./decision-log.md
---

# Decision log: audit "perfezione assoluta" — 2026-09-22

updated: 2026-10-07
tags: [docs, user, bmad]
qmd: "decision log: audit 'perfezione assoluta'   2026-09-22 user"

# Decision log: audit "perfezione assoluta": 2026-09-22

## [2026-09-22] Scope: audit dell'intero modulo, non solo la campagna widget

**Decision:** richiesta utente ("studia a fondo il modulo User... porta alla
perfezione assoluta... solo documentare") coperta con un audit a 7 dimensioni
indipendenti (sicurezza, architettura, qualita' codice/Filament, test, performance,
schema/migrazioni, documentazione), separato dalla campagna Epic 9/10 gia' in
corso (SuperAdmin widget + ritiro Livewire), che resta autonoma e non viene
toccata.

**Rationale:** Epic 9/10 copre solo il chrome UI del toggle SuperAdmin e la
migrazione Livewire→Filament; il modulo ha 112 model, 357 file Filament, 59
migration, 310 test — la richiesta di "perfezione assoluta" implica l'intero

migration, 310 test: la richiesta di "perfezione assoluta" implica l'intero
modulo, non un sottoinsieme gia' in lavorazione.

## [2026-09-22] Metodo: subagent paralleli, solo general-purpose

**Decision:** i 7 audit sono stati eseguiti con `subagent_type: general-purpose`,
non con i tipi specializzati (`laravel-architecture-reviewer`,
`laravel-security-auditor`, ecc.).

**Rationale:** i 7 agenti specializzati lanciati inizialmente hanno restituito
risultati completamente **hallucinati** — narrazione di comandi mai eseguiti,

risultati completamente **hallucinati**: narrazione di comandi mai eseguiti,
verificato via ispezione diretta dei transcript JSONL (zero blocchi `tool_use` in
tutti e 7, solo `thinking`/`text`). Un test diagnostico con `general-purpose`
(comando reale via Bash, output verificato) ha confermato che quel tipo di agente
esegue davvero i tool. Tutti i 7 audit sono stati rilanciati con
`general-purpose` e un prompt che richiede esplicitamente l'uso reale dei tool;
ogni risultato incorporato in questa campagna ha `tool_uses > 0` verificato nella
notifica di completamento (33-73 tool call reali per agente, 96843-159969 token
per agente).

**Nota per sessioni future:** non fidarsi dei risultati di
`laravel-architecture-reviewer`/`laravel-code-reviewer`/`laravel-security-
auditor`/`laravel-testing-expert`/`laravel-documentation-engineer`/
`eloquent-specialist`/`laravel-performance-optimizer` senza verificare
`tool_uses > 0` nella notifica — potrebbe essere un problema di ambiente
specifico di questa sessione, non necessariamente riproducibile sempre, ma il
costo di verifica e' basso e l'impatto di un falso report e' alto.

## [2026-09-22] Disclosure pubblica dei finding di sicurezza critici — NON creato issue/discussion pubblico

`tool_uses > 0` nella notifica: potrebbe essere un problema di ambiente

## [2026-09-22] Disclosure pubblica dei finding di sicurezza critici: NON creato issue/discussion pubblico

**Decision:** i finding RQ-SEC-001 (bypass totale autorizzazione `UserPolicy`,
account takeover) e RQ-SEC-002 (nessun rate limiting login) **non sono stati
pubblicati** come issue/discussion GitHub pubblici, contrariamente al pattern
esistente "1 issue + 1 discussion per campagna" (precedente: #100/#101 per Epic
9/10). Tutto il contenuto resta solo nei file locali `docs/bmad/perfection-*.md` e
`docs/stories/11.x-*.story.md`, non ancora committati/pushati sul repo remoto.

**Rationale:** verificato (`gh repo view laraxot/module_user_fila5 --json
visibility` → `"PUBLIC"`) che il repo del modulo e' **pubblico**. Un issue
GitHub pubblico con path di exploit dettagliato per una vulnerabilita' di
account-takeover non ancora corretta sarebbe una disclosure irresponsabile —
chiunque potrebbe leggerlo e sfruttarlo prima che il fix sia deployato. Questa e'
un'azione visibile a terzi e difficile da revocare (anche cancellando l'issue,
GitHub la mantiene nella cronologia/API e puo' essere stata indicizzata) — rientra

account-takeover non ancora corretta sarebbe una disclosure irresponsabile -
GitHub la mantiene nella cronologia/API e puo' essere stata indicizzata): rientra
esplicitamente nella categoria di azioni che richiedono conferma esplicita
dell'utente prima di procedere, non una decisione che un agente deve prendere da
solo silenziosamente.

**Raccomandazione per l'utente (azione non eseguita, da decidere):**
1. Per RQ-SEC-001/002 (critici): considerare una **GitHub Security Advisory**
   privata (funzione nativa GitHub per repo pubblici, visibile solo ai
   maintainer finche' non viene pubblicata) invece di un issue pubblico.
2. Per il resto della campagna (architettura, qualita', performance, test,
   schema, documentazione — nessuno di questi e' una vulnerabilita' sfruttabile):

   schema, documentazione: nessuno di questi e' una vulnerabilita' sfruttabile):
   si puo' procedere con il pattern normale issue+discussion pubblico senza
   rischio di disclosure, se l'utente conferma.
3. In alternativa, tracciare tutto solo internamente (`sprint-status.yaml` +
   `docs/bmad/`) senza mai pubblicare su GitHub, se il repo pubblico non e'
   il canale di lavoro preferito per debito noto non ancora risolto.

**Non deciso in questa sessione** — richiede input esplicito dell'utente, non

**Non deciso in questa sessione**: richiede input esplicito dell'utente, non
presunto.

## [2026-09-22] Numerazione epic: 11-16, non riuso di 9/10

**Decision:** le nuove epic partono da 11 (dopo Epic 10 esistente), non
riutilizzano o rinumerano nulla di esistente.

**Rationale:** standing order BMAD — mai cancellare/rinumerare story esistenti;

**Rationale:** standing order BMAD: mai cancellare/rinumerare story esistenti;
Epic 9/10 hanno gia' 8 story tracciate in `sprint-status.yaml` con stati reali
(done/in-progress/blocked), toccarle avrebbe rotto la cronologia.

## [2026-09-22] Prefisso `perfection-` per i nuovi file BMAD

**Decision:** tutti i nuovi documenti usano il prefisso `perfection-` (
`perfection-brainstorming.md`, `perfection-prd.md`, ecc.) invece di sovrascrivere
`brainstorming.md`/`prd.md`/`architecture.md`/`epics.md`/`decision-log.md`
esistenti (che restano la SSoT della campagna Epic 9/10).

**Rationale:** evitare collisione/confusione fra le due campagne; entrambe restano
leggibili e referenziabili separatamente.

## [2026-09-22] File story completi solo per Epic 11 in questa sessione

**Decision:** solo le 5 story di Epic 11 (sicurezza, priorita' massima) hanno un
file `.story.md` individuale con AC completi in `docs/stories/`. Le altre 34
story (Epic 12-16) sono documentate nella tabella di `perfection-epics.md` con
status `backlog`, senza file dedicato.

**Rationale:** bilanciamento fra completezza richiesta ("documenta tutto quello
che c'e' da fare") e costo di produrre 39 file story completi in una sola
sessione. Le story di Epic 11 sono le piu' urgenti (vulnerabilita' attive) e
quindi le piu' probabili ad essere reclamate per prima in una sessione di
esecuzione futura — meritano di essere gia' pronte (`backlog` → promuovibili a
`ready-for-dev` senza ulteriore lavoro di stesura). Le altre restano comunque
completamente descritte (intent, severita', citazioni file:riga nel
brainstorming) — non e' un gap di documentazione, e' una scelta di dove investire
il dettaglio massimo prima dell'esecuzione.

## [2026-09-22] Data debt morph map — riverificato, non presente su Ptv

esecuzione futura: meritano di essere gia' pronte (`backlog` → promuovibili a
brainstorming): non e' un gap di documentazione, e' una scelta di dove investire

## [2026-09-22] Data debt morph map: riverificato, non presente su Ptv

**Decision:** il data debt documentato in `decision-log.md` (40 righe stantie
`model_has_role.model_type='Modules\Quaeris\Models\User'`) e' stato riverificato
con una query read-only reale su questa installazione (Ptv): 482/482 righe hanno
`model_type='user'` corretto, zero righe stantie. Il debito riguardava il tenant
Quaeris, non questo. Nessuna azione necessaria su Ptv per questo punto specifico.

**Rationale:** modulo condiviso fra progetti (Sigma/Ptv/Fila5/Quaeris): un data
debt osservato su un tenant non implica lo stesso stato su un altro (memoria
[[moduli-condivisi-fra-progetti]], [[il-morph-map-e-per-tenant]]).

## [2026-09-22] Nessuna scrittura DB, nessuna migration eseguita

**Decision:** confermato a fine sessione: nessun file `app/`, `database/`,
`config/`, `routes/`, `lang/` modificato; unica query eseguita e' stata una
`SELECT ... GROUP BY` via tinker per il punto sopra. Vincolo "dati sacri"
rispettato integralmente.

## [2026-09-22] Riconciliazione numerazione con campagna module-excellence

**Sintomo:** dopo aver scritto le 5 story file di Epic 11
(`docs/stories/11.[1-5]-*.story.md`) e completato `perfection-epics.md` con
Epic 11-16, un controllo `ls docs/stories/ | grep -oE '^[0-9]+\.[0-9]+'`
ha rivelato 24 file `12.1.*` fino a `14.8.*` gia' presenti su disco, scritti
alle 12:19:49 — circa 90 secondi dopo i file di questa sessione (12:18:19) —

alle 12:19:49: circa 90 secondi dopo i file di questa sessione (12:18:19) -
insieme a `docs/bmad/module-excellence-{product-brief,prd,architecture,
brainstorming}.md` e a modifiche gia' fatte a `README.md`/`decision-log.md`/
`epics.md` (i file canone, non quelli con prefisso `perfection-`).

**Origine (non accertata con certezza, ma verosimile):** il contenuto di
`decision-log.md` entry "Campagna module-excellence additiva" cita
letteralmente "5 ricerche parallele in sola lettura (Agent subagent_type:
fork)" — lo stesso meccanismo di fork usato in questa sessione. Ipotesi piu'

fork)": lo stesso meccanismo di fork usato in questa sessione. Ipotesi piu'
probabile: un `Agent` con `subagent_type: "fork"` lanciato prima della
compattazione del contesto di questa conversazione, di cui il riassunto
post-compattazione non ha conservato traccia, ha proseguito in background con
un proprio nome di campagna (`module-excellence` invece di `perfection`) ed e'
terminato scrivendo tutti i suoi artefatti indipendentemente. Alternativa non
esclusa: sessione Claude Code concorrente dell'utente sullo stesso checkout
(pattern gia' noto, vedi [[verify-before-edit-concurrent-sessions]]). In
nessuno dei due casi il contenuto va trattato come spurio: e' stato prodotto
con lo stesso rigore (fonti citate a file:riga, `status: approved` sul suo
PRD, 24 story tutte `backlog`, nessuna scrittura di codice/DB).

**Decision:** nessun file di `module-excellence` e' stato toccato, cancellato
o rinumerato. Il draft di questa campagna (`perfection-epics.md`, mai
promosso a file story individuali per Epic 12-16 prima di questo momento) e'
stato rinumerato: Epic 12→15, 13→16, 14→17, 15→18, 16→19. Epic 11 resta
invariata (nessuna collisione reale — l'unica story 11.1 pre-esistente e'

invariata (nessuna collisione reale: l'unica story 11.1 pre-esistente e'
gia' `superseded_by: 10.1`). Aggiunto un blocco "Cross-reference
module-excellence" a ogni epic rinumerata per segnalare sovrapposizioni
tematiche reali (Epic 19 vs Epic 12 module-excellence su docs hygiene, Epic
15 vs Epic 13 module-excellence su code quality, Epic 17 vs 13.5/13.6 su test
coverage) senza eseguire alcun merge — la riconciliazione dei contenuti resta

coverage) senza eseguire alcun merge: la riconciliazione dei contenuti resta
per la fase di esecuzione, non per questa sessione di sola documentazione.

**Rationale:** standing order "non cancellare ne' rinumerare story esistenti:
collegarle o marcarle superseded" si applica a story gia' esistenti/tracciate;
il draft interno di `perfection-epics.md` per Epic 12-16 non era ancora stato
promosso a file individuali ne' referenziato da `sprint-status.yaml`, quindi
rinumerarlo prima della promozione e' l'azione meno distruttiva — l'alternativa
(rinumerare `module-excellence`, gia' completa di 24 file story individuali e
gia' linkata da `README.md`) avrebbe richiesto toccare e rinominare 24 file
oltre a 3 file canone condivisi. Riferimento: [[le-story-del-modulo-si-leggono-prima]]
— lezione applicata qui prima di scrivere altro, non dopo.

rinumerarlo prima della promozione e' l'azione meno distruttiva: l'alternativa
- lezione applicata qui prima di scrivere altro, non dopo.

**Verifica:** `ls docs/stories/ | grep -oE '^(1[1-9]|20)\.[0-9]+' | sort -u`
non mostra piu' collisioni fra i due prefissi di campagna dopo la correzione
di `perfection-epics.md` (i file individuali 12.x-14.x restano di proprieta'
esclusiva di module-excellence, nessun file 15.x-19.x esiste ancora su disco
per questa campagna — solo tabella in `perfection-epics.md`, come da nota

per questa campagna: solo tabella in `perfection-epics.md`, come da nota
"story dedicato completo solo per Epic 11").

## [2026-09-22] Chiusura riconciliazione: confermata analisi di module-excellence, verificato GitHub reale

**Decision:** letta integralmente l'entry di `decision-log.md` "Riconciliazione
con la campagna concorrente 'perfection-' (sessione parallela)" — conferma

con la campagna concorrente 'perfection-' (sessione parallela)": conferma
indipendente, dall'altro lato, della stessa riconciliazione fatta qui.
Attribuisce correttamente i 6 file orfani `docs/stories/12.[1-6].filament-ux-
*.story.md` (+ `bmad/filament-ux-{architecture,brainstorming}.md`) a un
tentativo precedente di questa stessa campagna (prefisso "filament-ux",
Epic 12 "Audit UI/Filament modulo User"), abbandonato quando questa sessione
e' passata al prefisso `perfection-` e alla numerazione Epic 11+15-19.
Nessuna azione ulteriore su quei 6 file: non vengono cancellati ne'
rinominati (standing order), restano un candidato di pulizia futura gia'
segnalato dall'altra sessione.

**GitHub verificato (non assunto):** `gh issue list`/`gh api discussions/104`
confermano reali issue #103 (parent), #105-116, discussion #104 per
`module-excellence` (Epic 12-14) — nessuna hallucination. Fra queste, #113

`module-excellence` (Epic 12-14): nessuna hallucination. Fra queste, #113
("~30 Policy senza permesso nel seeder, silent-deny") e' adiacente ma
qualitativamente diversa dai finding RQ-SEC-001/002 di questa campagna: un
gap di permessi mancanti fallisce chiudendo l'accesso (silent-deny), mentre
UserPolicy bypass e assenza rate-limiting falliscono aprendo un percorso di
privilege escalation attivo. La presenza di issue pubbliche gia' aperte su
temi adiacenti non cambia la decisione presa sopra ("Decision" GitHub
disclosure, non ancora pubblicata): i due RQ-SEC critici restano non
pubblicati, in attesa di input esplicito dell'utente.

**Stato finale a fine sessione:** nessuna ulteriore collisione di numerazione
residua. Le due campagne (`perfection` Epic 11/15-19, `module-excellence`
Epic 12-14) sono reciprocamente coerenti, entrambe tracciate in
`docs/sprint-status.yaml` (chiavi `User/11.x`-`User/19.x`), lock rilasciati,
second brain aggiornato (`qmd update` eseguito, 53 nuovi + 47 aggiornati file
indicizzati).


---

## Fonte: `docs/bmad/setup-guide.md`

---
title: "User — BMAD Setup Guide"
description: "Setup e configurazione BMAD per il modulo User"
module: "User"
alias: "user"
documentation_date: "2026-05-27"
bmad_version: "6.2.0"
---

# User — BMAD Setup Guide

## Scopo

Rendere ripetibile e verificabile l'uso del BMAD Method per il modulo User.

## Cosa è "BMAD" qui (Business Logic)

In questo modulo, BMAD serve a:
- **Centralizzare le decisioni di identità**: provider auth, social, 2FA sono definiti in PRD
- **Abilitare l'audit trail**: ogni azione utente viene tracciata in AuthenticationLog
- **Supportare la sicurezza**: PHPStan level 10, code review, test coprono la sicurezza
- **Facilitare la multi-tenancy**: configurazioni tenant isolate

## Struttura Directory (Canonical)

- **`_bmad/`**: moduli/agent/skills + configurazione
- **`_bmad-output/`**: artefatti generati (contesto, prd, architettura, ui spec, ecc.)
- **`docs/bmad/`**: questa documentazione

## Configurazione Lingua e Output

- **`_bmad/config.yaml`**: lingua output documenti + cartella output
- **`_bmad/config.user.yaml`**: preferenze utente (lingua comunicazione, nome)

## Verifica Minima ("Funziona")

La verifica pratica è: gli artefatti vanno dove devono andare, e le skill risultano invocabili.

- **skills disponibili**: cartella `_bmad/` presente e popolata
- **output**: la cartella `_bmad-output/` contiene almeno `project-context.md`
- **lingua**: le config utente/progetto non si resettano dopo update

## Check Post-Update (Anti-Regressione)

Dopo un update, ricontrollare che non si sia "spaccata" la coerenza tra moduli:
- Configurazioni provider auth coerenti tra moduli
- PHPStan level 10 passa
- Test suite passa
- Database connection `user` configurato correttamente

## Manutenzione (DRY + KISS)

- mantenere **un'unica fonte** per:
  - setup: questo file
  - comandi rapidi: `quick-reference.md`
- evitare duplicati in altre cartelle docs: negli altri indici usare link relativi a questi due file

## Vedi Anche

- [quick-reference](domain-12.md#quick-reference-82a7904bc7)
- [Project Context](../../_bmad-output/project-context.md)

---

*User · BMAD Setup Guide · data 2026-05-27*

---

## Fonte: `docs/roadmap/bottlenecks.md`

---
title: "Colli di Bottiglia - Modulo User"
type: concept
tags: [bottlenecks]
created: 2026-07-14
updated: 2026-07-14
qmd: "bottlenecks colli di bottiglia - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index.md"
  - "./00-index.md"
  - "./00-overview.md"
  - "./01-current-state.md"
  - "./01-now.md"
  - "./02-goals.md"
  - "./02-next.md"
  - "./03-later.md"
---

# Colli di Bottiglia - Modulo User

## 1. Autenticazione 2FA [70%]
### Problema
- Setup 2FA complesso
- Recovery process non ottimizzato
- Performance SMS OTP bassa
### Soluzione Step-by-Step
1. **Ottimizzare Setup 2FA [Q2 2024]**
   ```php
   class TwoFactorSetup extends Component
   {
       public function setupGoogle2FA(): array
       {
           return cache()->remember("2fa_setup_{$this->user->id}", 300, function() {
               $google2fa = app('pragmarx.google2fa');
               return [
                   'secret' => $google2fa->generateSecretKey(),
                   'qr_code' => $google2fa->getQRCodeInline(
                       config('app.name'),
                       $this->user->email,
                       $secret
                   )
               ];
           });
       }
   }
   ```
2. **Recovery System [Q2 2024]**
   class TwoFactorRecovery
       public function generateCodes(): array
           $codes = collect(range(1, 8))->map(function() {
               return Str::random(10);
           })->all();

           $this->user->recovery_codes = encrypt($codes);
           $this->user->save();
           return $codes;
3. **SMS Optimization [Q3 2024]**
   class SMSProvider
       public function sendBatch(array $messages): void
           $chunks = array_chunk($messages, 100);
           foreach ($chunks as $chunk) {
               dispatch(new SendSMSBatchJob($chunk));
           }
## 2. Gestione Permessi [60%]
- Cache permessi inefficiente
- Troppe query per verifica ruoli
- Scalabilità limitata
1. **Cache Optimization [Q2 2024]**
   class Permission extends Model
       public function getCachedPermissions(): Collection
           return cache()->tags(['permissions'])
               ->remember("user_{$this->id}_permissions", 3600, function() {
                   return $this->permissions()
                       ->with('roles')
                       ->get();
               });
2. **Query Optimization [Q2 2024]**
   class Role extends Model
       public function scopeWithPermissions($query)
           return $query->select(['id', 'name'])
               ->with(['permissions' => function($q) {
                   $q->select('id', 'name', 'guard_name');
               }]);
3. **Batch Operations [Q3 2024]**
   class PermissionService
       public function syncUserPermissions(User $user, array $permissions): void
           DB::transaction(function() use ($user, $permissions) {
               $user->permissions()->sync($permissions);
               cache()->tags(['permissions'])->flush();
## 3. Social Authentication [60%]
- Integrazioni multiple non ottimizzate
- Gestione token inefficiente
- Sync dati utente lento
1. **Provider Management [Q2 2024]**
   class SocialiteManager
       public function resolveProvider(string $provider): Provider
           return cache()->remember("social_provider_{$provider}", 3600, function() use ($provider) {
               return Socialite::buildProvider(
                   config("services.{$provider}")
               );
2. **Token Storage [Q2 2024]**
   class TokenRepository
       public function storeToken(User $user, string $provider, array $token): void
           Redis::hset(
               "user:{$user->id}:tokens",
               $provider,
               encrypt($token)
           );
3. **User Sync [Q3 2024]**
   class SocialSync
       public function syncUserData(User $user, array $socialData): void
           dispatch(new SyncUserDataJob($user, $socialData))
               ->onQueue('sync')
               ->delay(now()->addSeconds(5));
## 4. API Performance [70%]
- Rate limiting non ottimizzato
- Response caching inefficiente
- Token validation lenta
1. **Rate Limiting [Q2 2024]**
   class RateLimitingMiddleware
       public function handle($request, $next)
           $key = $request->user()?->id ?? $request->ip();
           return Redis::throttle("api:{$key}")
               ->allow(60)
               ->every(60)
               ->then(
                   fn() => $next($request),
                   fn() => response()->json(['error' => 'Too Many Requests'], 429)
2. **Response Caching [Q2 2024]**
   class UserController
       public function index()
           return cache()->tags(['api', 'users'])
               ->remember('users.all', 300, function() {
                   return User::paginate(20);
3. **Token Validation [Q3 2024]**
   class TokenValidator
       public function validateToken(string $token): bool
           return cache()->remember("token_valid_{$token}", 60, function() use ($token) {
               return $this->performValidation($token);
## Metriche di Successo
### Performance
- Auth Time: <500ms
- Permission Check: <50ms
- API Response: <100ms
- Token Validation: <10ms
### Sicurezza
- 2FA Setup Success: >95%
- Failed Auth Rate: <1%
- Token Compromise: 0
- Permission Errors: <0.1%
### Scalabilità
- Concurrent Users: 10k+
- API Requests/s: 1000+
- Cache Hit Ratio: >90%
- DB Load: <50%
## Note
- Priorità a sicurezza e performance
- Monitoraggio continuo metriche
- Testing automatizzato
- Documentazione aggiornata
## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../Gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../User/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../ui/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../Lang/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../Job/docs/wiki/reference/raccolta-interfaccia.md#bottlenecks-47e430327f)
* [bottlenecks.md](../../../Media/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../patient/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../gdpr/project_docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/project_docs/bottlenecks.md)
* [bottlenecks.md](../../../xot/project_docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/project_docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../user/project_docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../ui/project_docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../lang/project_docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../job/project_docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../media/project_docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../patient/project_docs/roadmap/bottlenecks.md)


---

## Fonte: `docs/stories/0001-merge-laraxot-dev-tenant-scope-policy.story.md`

---
document_type: story
updated: 2026-12-16
title: "Merge laraxot/dev in User: scope tenant della policy, migrazione MFA e test unificati a mano"
status: in-progress
date: 2026-12-02
module: User
epic: quality/git-merge
related:
  - ../../../Xot/docs/stories/0091-merge-conflict-markers-committed-bonifica.story.md
  - ../../../../../bashscripts/ai/wiki/rules/git-conflicts-merge.md
qmd: "merge laraxot dev user policy tenant scope inSameTenantScope tenantKeys migrazione app_authentication static closure mfa test conflitti"
---

# Merge laraxot/dev in User: scope tenant della policy, migrazione MFA e test unificati a mano

## Context and Problem Statement

Il sync `merge_remote_repo_2.sh laraxot` del 2026-12-02 ha lasciato aperto il merge
`laraxot/dev` (ee894c3e9) su `dev` (2c393d305) nel repo User: 7 file in conflitto.
Entrambi i lati avevano implementato **la stessa correzione di sicurezza**
(module_quaeris_fila5#110: un admin legato a un gestore agisce solo sugli utenti dei propri
gestori) in modo indipendente, con nomi e query diversi. Quale versione e' corretta, e cosa
di ciascun lato va conservato?

## Decision Drivers

- Sicurezza: la policy deve dare la stessa risposta in ogni pannello e non deve fallire in SQL.
- Nessuna regressione di boot/migrazione (dati sacri: solo migrazioni additive e idempotenti).
- Gate: PHPStan livello max senza ignore/cast, Pest verde.
- Forward-only: niente `--ours/--theirs`, decisione per file motivata.

## Considered Options

- Tenere in blocco un lato (vietato: ogni lato ha un difetto reale).
- Unione semantica file per file (scelta).

## Decision Outcome

Chosen: **unione semantica file per file**:

| File | Decisione | Motivo verificato |
|---|---|---|
| `app/Models/Policies/BaseUserPolicy.php` | implementazione upstream (`inSameTenantScope`, `tenantKeys` con `getQualifiedKeyName()` + `withoutGlobalScopes()`) + `@see` a questa story | il lato locale usava `getKeyName()` non qualificato: nel `pluck` su BelongsToMany con pivot dotata di `id` la colonna e' ambigua; senza `withoutGlobalScopes()` la risposta dipende dal tenant del pannello corrente. Nessun chiamante esterno di `inTenantScope` (rg). |
| `tests/Unit/Policies/UserPolicyTenantScopeTest.php` | intestazione/issue upstream + chiave mappa con `SafeStringCastAction` (locale) | `(int)` su `mixed` di `getAuthIdentifier()` e' un cast a vuoto; docblock `hasRole` allineato a `UserContract::hasRole`. |
| `database/migrations/2026_12_01_000001_add_filament_app_authentication_to_users_table.php` | lato locale | upstream usa `static function` ma chiama `$this->hasColumn()` → fatal "Using $this when not in object context"; senza `$model_class` esplicito `XotBaseMigration::getModelClass()` non deriva il modello da un nome `add_..._to_users_table`. |
| `tests/Unit/MultiFactorAuthenticationContractTest.php` | lato locale | usa `app(Panel::class)`: serve `uses(TestCase::class)` (`tests/Pest.php` non lega TestCase); docblock `hasRole` piu' preciso. |
| `.gitignore`, `docs/README.md`, `docs/digests/overflow-history.md` | vedi sezione Esito | documentazione/config, dopo il codice. |

### Consequences

- Good, because la policy resta corretta in multi-pannello e la migrazione gira.
- Bad, because il metodo protetto locale `inTenantScope` sparisce: eventuali override futuri usano `inSameTenantScope`.

### Confirmation

`php -l`, PHPStan `Modules/User`, Pest `Modules/User/tests` (host di sviluppo, non 10.100.200.15).

## Acceptance Criteria

- [ ] Nessun marker nei file User; `git diff --name-only --diff-filter=U` vuoto.
- [ ] PHPStan `Modules/User` 0 errori.
- [ ] Pest `tests/Unit/Policies/UserPolicyTenantScopeTest.php` e `MultiFactorAuthenticationContractTest.php` verdi.
- [ ] Sprint key `User/merge-laraxot-dev-tenant-scope-policy` aggiornata in `docs/sprint-status.yaml`

## Esito

PHPStan `Modules/Notify Modules/User Modules/Xot`: **0 errori** (2026-12-02). Pest: `UserPolicyTenantScopeTest` 7 passed; `MultiFactorAuthenticationContractTest` non eseguibile qui (TestDatabaseGuard rifiuta `.env.testing` → 10.100.200.53). Trovato e corretto anche `app/Models/BaseUser.php`: merge "pulito" con `use` MFA duplicati → fatal al boot. Merge User: 0 unmerged, **non ancora committato**.


---

## Fonte: `docs/stories/0148-tenant-key-string.story.md`

---
title: "User: chiave stringa del tenant coerente fra tenants e tenant_user"
type: story
status: in-progress
priority: P1
created: 2026-11-05
updated: 2026-11-05
module: User
depends_on: []
related:
  - tenancy-pannelli
  - area-cliente-cantieri
  - ./tenancy-chiave-stringa-scope-qualificato.story.md
owned_scope: [app/Models/BaseTenant.php, database/migrations/2023_01_01_000003_create_tenant_user_table.php, database/migrations/2026_01_01_000002_create_tenant_user_table.php]
tags: [tenancy, tenant, migration, uuid]
qmd: "user tenant tenant_user tenant_id stringa uuid HasUuids HasSlug resolveRouteBindingQuery BaseTenant"
---
# User: chiave stringa del tenant coerente fra tenants e tenant_user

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

## Story

Come **sviluppatore che usa la tenancy di Filament con `Modules\User\Models\Tenant`**
voglio **che un tenant creato senza id abbia una chiave valida e che la tabella ponte la possa contenere**
così da **poter associare gli utenti ai tenant (`$user->tenants()`) e far funzionare `getTenants()` e `canAccessTenant()`**.

## Perché

- `tenants.id` è `string` (`BaseTenant`: `$incrementing = false`, `$keyType = 'string'`), ma nessuno la generava: senza un id esplicito l'insert falliva.
- `tenant_user.tenant_id` era `foreignId` (intero): un id stringa non ci stava, quindi l'appartenenza utente-tenant non si poteva salvare.

## Acceptance criteria

1. `BaseTenant` usa `HasUuids`: un tenant creato senza id riceve un UUID; un id esplicito resta com'è.
2. `tenant_user.tenant_id` è `string(36)` con indice nelle nuove installazioni.
3. Sulle installazioni esistenti con `tenant_id` intero la migrazione lo converte in `string(36)`.
4. `BaseTenant` si carica senza conflitti tra `HasUuids` e `HasSlug`; la risoluzione
   mantiene la validazione dell'UUID per chiavi univoche e il comportamento slug.
5. I test verificano il caricamento del model e i contratti di key/slug pertinenti.

## Dev agent record

- 2026-11-05 — Claude: `HasUuids` in `BaseTenant`; `tenant_id` stringa in entrambe le migrazioni di `tenant_user` con conversione in `tableUpdate` quando il tipo è intero. `php -l` ok; Pest/PHPStan da eseguire con vendor.
- 2026-11-05 — Il Pest del trait tenancy ha rilevato un fatal in fase di autoload:
  `HasSlug` e `HasUuids` dichiarano entrambi `resolveRouteBindingQuery`. La correzione
  deve mantenere la generazione slug, la validazione UUID e il route binding Filament
  configurato con `slugAttribute: 'slug'`; implementazione in corso, il file model è
  temporaneamente lockato dalla story `user-model-relationships-to-traits`.

## Effetto collaterale su un figlio con chiave intera (trovato il 2026-11-10)

`HasUuids` in `BaseTenant` vale anche per `Modules\<nome progetto>\Models\Customer`, l'unico altro figlio, che
dichiara `$keyType = 'int'` e `$incrementing = true` su `customers.id` `int unsigned auto_increment`.
`HasUniqueStringIds` scavalca quelle proprieta': `uniqueIds() = ["id"]`, `getKeyType() = 'string'`,
`getIncrementing() = false` (verificato con tinker). Conseguenze:

- in inserimento Laravel (`Model::performInsert`, `setUniqueIds()`) scrive un UUID in `customers.id` e non
  legge l'id generato dal DB: "Nuovo cliente" fallisce in strict mode o, senza strict, tronca l'UUID in un
  intero (collisioni possibili);
- `whereKey($customer)` lega la chiave come stringa (`` `customers`.`id` = '10' ``): lo ha rilevato
  `<nome progetto>/tests/Feature/Filament/TenantSwitcherListsAllUserCustomersTest.php:52`.

Correzione proposta, in attesa di decisione: dettagli in
`laravel/Modules/<nome progetto>/docs/stories/<nome progetto>-tenant-switcher-lists-all-user-customers.story.md`,
sezione "Seguito 2026-11-10".

Risolto lato <nome progetto> il 2026-11-10: `Customer::uniqueIds()` restituisce `[]` (estensione prevista da Laravel
per `HasUuids`), `BaseTenant` non toccata. Chi aggiunge un altro figlio di `BaseTenant` con chiave intera deve
fare lo stesso. Test: `laravel/Modules/<nome progetto>/tests/Unit/Models/CustomerIntegerKeyTest.php`.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0166-user-test-suite-green.story.md`

---
title: "Suite Pest del modulo User verde in CI"
type: story
bmad: true
status: review
created: 2026-11-10
owner: module:User
module: User
related: [QA-01, SEC-05, dcp-285, issue-97]
tags: [tests, ci, pest, mariadb, policy, security]
qmd: "user test suite green story pest"
---
# Suite Pest del modulo User verde in CI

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

CI `Pest (User)` del 2026-11-10: **149 failed**, 57 skipped, 1292 passed. Job con `DB_CONNECTION=mariadb`,
connessione `user` su un database di test dell'applicazione host, `QUEUE_CONNECTION=sync`, `CACHE_STORE=array`.
`xot:build-test-sqlite` costruisce solo lo SQLite condiviso: il database MariaDB del test host
nasce vuoto e veniva migrato solo dal primo test che estende `Tests\TestCase` (root).

I due commit "mirror al root" (`becb0d58bd`, `9fd38b4912`) hanno riportato indietro alcune correzioni
nei file del modulo: per un test rosso su qualcosa gia' sistemato si confronta con la versione pre-mirror.

Nessun test e' stato cancellato. I test non girano in locale (PHP 8.3, niente `vendor/`): ogni file toccato
e' passato da `php -l`; la verifica e' la prossima CI.

## Cause, file, correzione

| Causa | File | Correzione | Test (stima) |
|---|---|---|---|
| Schema MariaDB del test host assente finche' non gira un `Tests\TestCase` | `tests/TestCase.php` | `beginDatabaseTransaction()` lancia `migrate --force` una volta per processo prima delle transazioni (non su sqlite); `connectionsToTransact` sulle connessioni effettive | 11 |
| `assertDatabaseHas` sulla connessione di default (`mariadb`) per modelli della connessione `user` | `tests/Unit/Models/{Device,Permission,Profile,Team,Tenant}Test.php` | terzo argomento `'user'` | 21 |
| `teams()` su BaseUser e' la relazione Spatie (MorphToMany su `model_has_role`, "Unknown column 'role'"); l'appartenenza e' `membershipTeams()` | `tests/Unit/HasTeamsTraitTest.php`, `tests/Unit/Models/Traits/HasTeamsTest.php`, `tests/Unit/HasTeamsTraitPestTest.php`, `tests/Feature/UserBusinessLogicTest.php` | test su `membershipTeams()`; `allTeams()` = posseduti + membri (2) | 20 |
| Proprietario senza `['*']` in `teamPermissions()` (Jetstream) | `app/Models/Traits/HasTeams.php` | owner -> `['*']`, coerente con `hasTeamPermission()` | 1 |
| `ownsTeam(null)` restituisce `false`, non lancia | `tests/Unit/HasTeamsTraitTest.php` | asserzione aggiornata | 1 |
| Scope Spatie dichiarati come `scopeRole()`: `method_exists($m, 'role')` e' falso | `tests/Unit/Models/{Permission,Profile}Test.php` | `hasNamedScope()` | 6 |
| `created_by`/`updated_by` sono UUID (foreignIdFor User): `'user123'` scartato da MariaDB | `tests/Unit/Models/PermissionTest.php` | costanti UUID valide | 3 |
| `personal_team` castato a boolean | `tests/Unit/Models/TeamTest.php` | `assertTrue/False` | 2 |
| **Bug**: `tenants.settings` JSON senza cast ("Array to string conversion") | `app/Models/BaseTenant.php`, `app/Models/Tenant.php` | cast `settings => array`, `trial_ends_at => datetime` | 1 |
| **Bug**: TenantFactory calcolava lo slug dal nome casuale anche quando il test passa `name` | `database/factories/TenantFactory.php` | slug lasciato a HasSlug | 3 |
| `toHaveMethod()` di Pest falliva (`str_contains` su `false`); connessione `user` non `default` | `tests/Unit/TenantTest.php` | `method_exists()`; `'user'` | 5 |
| UserType/LanguageEnum restituiscono il valore tradotto, non la chiave | `tests/Unit/Enums/EnumClassesTest.php`, `tests/Unit/UserTypeTest.php`, `tests/Unit/Datas/UserDatasAndEnumsCoverageTest.php` | confronto con `trans()`; "Inglese" in locale it | 8 |
| `SystemRole::SuperAdmin` vale `'%'` (enum non usato altrove) | `tests/Unit/Enums/EnumClassesTest.php` | asserzione aggiornata | 1 |
| LoginWidget delega lo schema a `UserForm::getLoginFormSchema()` (Checkbox `remember`), vista `user::filament.widgets.login` | `tests/Unit/Filament/Widgets/LoginWidgetTest.php` | test riscritti sul comportamento attuale | 4 |
| `type` e' la colonna figlio di Parental (stringa); media model del progetto; label "Password" | `tests/Unit/UserTest.php`, `tests/Feature/UserModelTest.php`, `tests/Feature/PasswordDataLabelsTest.php` | asserzioni aggiornate | 3 |
| **Bug sicurezza**: il mutator salvava in chiaro le password lunghe >= 32 caratteri | `app/Models/Traits/BaseUserMutators.php` | si conserva solo un valore gia' hashato (`password_get_info`), il resto si hasha | 2 |
| **Bug**: `lastLoginIp()`/`previousLoginIp()` senza ordinamento | `app/Models/Traits/HasAuthenticationLogTrait.php` | `latest('login_at')` nei metodi (non sulla relazione, per non bloccare l'ordinamento delle tabelle) | 3 |
| **Bug**: Socialite `LoginUserAction` ignorava la relazione caricata, `getAttribute('deleted_at')` con `preventAccessingMissingAttributes` | `app/Actions/Socialite/LoginUserAction.php` | relazione caricata o query; null -> InvalidArgumentException; non Authenticatable -> LogicException; `deleted_at` dagli attributi grezzi | 10 |
| Chiave config `socialite.domain_allowlist` (non `filament-socialite.*`) | `tests/Feature/Actions/IsUserAllowedActionTest.php`, `tests/Unit/Actions/IsUserAllowedActionTest.php` | chiave aggiornata | 1 |
| **Bug**: `socialite.registration = null` disattivava la registrazione | `app/Actions/Socialite/IsRegistrationEnabledAction.php` | null -> default `true` | 1 |
| Componente `auth-header` nel namespace del modulo | `tests/Feature/AuthComponentsTest.php` | `user::components.auth-header` | 2 |
| **Bug** issue #97: associa client OAuth solo con `user_id`; `DetachAction` su MorphMany | `app/Filament/Resources/UserResource/RelationManagers/ClientsRelationManager.php` | `owner()->associate()`; azione `dissociateClient` che azzera owner e `user_id` | 2 |
| `XotBaseResource::getFormSchema()` e' final e vuoto: schema in `Schemas\*Form` | `tests/Feature/Filament/Resources/UserResourceTest.php`, `tests/Unit/UserExecuteCoverage50Test.php` | schema letto da `getFormClass()` | 10 |
| Asserzioni su metodi mai esistiti (`dehydrateSecret`, `providerClientId`, `tokenLifetime`; verificato con `git log -S`) | `tests/Unit/UserExecuteCoverage50Test.php` | asserzioni tolte, resto del test invariato | 2 |
| Vista `livewire/team/change.blade.php` del componente ritirato ancora presente (nessun riferimento) | `resources/views/livewire/team/change.blade.php` | rimossa | 1 |
| Vista TeamChange: `current_team_id` con `preventAccessingMissingAttributes`; test leggeva `getData()['view']` | `resources/views/filament/widgets/team/change.blade.php`, `tests/Feature/Filament/Widgets/Team/TeamChangeWidgetTest.php` | attributi grezzi; `$view->name()` | 3 |
| Pannello `admin` riservato ad admin/super-admin | `tests/Feature/Models/UserModelTest.php` | atteso `false` per un utente senza ruoli | 1 |
| **Bug schema**: `team_invitations.user_id` dichiarato dal model ma mai creato | `database/migrations/2026_11_10_000000_add_user_id_to_team_invitations_table.php` (nuova, additiva) | colonna `uuid` nullable indicizzata | 5 |
| Relazione inviti si chiama `teamInvitations()` | `tests/Feature/TeamManagementBusinessLogicInvitationsTest.php` | asserzione su HasMany | 1 |
| `joined_at` non e' fra i `withPivot` di `Team::users()` | `tests/Feature/TeamManagementTest.php` | letto dalla riga `team_user` | 1 |
| **Bug**: `GetUserTeamsOptionAction` invertiva nome/id e non aveva il placeholder | `app/Actions/Team/GetUserTeamsOptionAction.php` | `['' => '--- Select ---', id => nome]` | 4 |
| **Bug sicurezza** DCP-285: `before()` di XotBasePolicy lascia passare `user::admin` su tutto (ripristino, modifica di un super-admin) | `app/Models/Policies/BaseUserPolicy.php` | `before()` concede a priori solo al super-admin; `user::admin` segue le regole di ADMIN_ROLES | 5 |
| RolePolicy riserva la gestione dei ruoli al super-admin | `tests/Unit/UserPolicyBehaviorTest.php` | attese `false` | 1 |
| `$user->profile` usa la classe Profile risolta dall'applicazione host | `tests/Unit/UserModelsTest.php` | profilo creato con `XotData::getProfileClass()` | 1 |
| Confine contrattuale: `instanceof BaseUser` in runtime | `app/Actions/Auth/BuildActiveUserProviderAction.php` | `instanceof UserContract` | 1 |
| Fixture con hash fittizio di 30 caratteri | `tests/Unit/AuthenticationBusinessLogicTest.php` | hash bcrypt reale | 1 |
| Mirror `becb0d58bd` aveva riportato i messaggi `uploaded` con `:attribute` (test di integrazione del progetto host) | `lang/de/validation.php`, `lang/es/validation.php` | ripristinata la versione pre-mirror (anche `file` in de) | integrazione host |

Totale stimato: circa 135 dei 149.

## Rimasti aperti

| Test | Motivo |
|---|---|
| `SuperAdminWidgetTest` (4) | Il profilo viene da `XotData::getProfileModel()` e il ruolo e' assegnato al `Modules\User\Models\User`: da verificare in CI se `hasRole` vede il ruolo (morph class / team id Spatie). Non correggibile alla cieca. |
| `LoginTranslationParityTest` (1) | La pagina di login usa una chiave di traduzione del tema o modulo host, fuori scope. |
| `NotificationsCenterWidgetTest` redirect guest (1) | `/it/area-personale/notifications` da 404: la rotta/pagina sta nel tema o nel JSON CMS (fuori scope, regola pagine del tema). |
| `ClientCredentialsTest` (1) | `Invalid key supplied`: in CI mancano le chiavi Passport (`passport:keys` o `PASSPORT_PRIVATE_KEY`/`PUBLIC_KEY` nel workflow). |
| `DeletedAccountAccessTest` refresh token (1) | Gia' corretto a monte (subquery in RevokeUserAccessAction): verificare alla prossima CI. |
| `EmailVerificationFlowTest` (1) | Gia' corretto a monte (HasVerifiedIdentityAction legge gli attributi grezzi). |

## Fuori dal modulo User (da fare altrove)

- `.github/workflows/ci.yml`: generare le chiavi Passport per il job Pest (`php artisan passport:keys --force`).
- `Modules/Xot/app/Models/Policies/XotBasePolicy.php`: il bypass `{modulo}::admin` vale per ogni policy; le policy che proteggono
  privilegi (utenti, ruoli) devono sovrascrivere `before()` come fa ora `BaseUserPolicy`. Valutare un elenco di eccezioni nella base.
- `Modules/Xot/tests/XotModuleSchema.php` usa `Schema::hasTable()` sulla connessione di default anche per migration di altre connessioni.

## Secondo giro (CI run 42910837863)

CI `Pest (User)` sul commit `6b2a90c9bd`: **26 failed, 74 risky**, 6 todos, 52 skipped, 1419 passed (stessi 26 nel run 42912501538).

| Causa | File | Correzione | Test |
|---|---|---|---|
| Il mutator ora conserva solo hash veri: il finto hasher restituiva 60 `a`, riasate dal model | `tests/Unit/Actions/Otp/SendOtpByUserActionTest.php` | il mock restituisce un hash bcrypt reale | 1 |
| Fixture del token non implementa `ScopeAuthorizable` (tipo di ritorno di `UserContract::token()`, Passport 13) | `tests/Unit/Actions/Socialite/Fixtures/DeletableAccessTokenFixture.php` | `implements ScopeAuthorizable` (`can`/`cant`) | 1 |
| **Bug** (merge `d76139ee13`): `GetNewPasswordAction` generava la password ma non la salvava piu' | `app/Actions/User/GetNewPasswordAction.php` | salva `Hash::make()` con `forceFill()->save()`, restituisce il chiaro; senza `once()` (rigenerazioni successive diverse) | 2 |
| **Bug**: `belongsToTeam()` leggeva la relazione `membershipTeams` in cache, cieca dopo un `attach()` | `app/Models/Traits/HasTeams.php` | query su `team_user` (`teamUsers()->where('team_id')->exists()`) | 1 |
| Pivot `TeamUser` casta `permissions` ad array: il test passava JSON, codificato due volte | `tests/Unit/HasTeamsTraitTest.php` | array al posto di `json_encode` | 1 |
| `Profile::extra` e' `SchemalessAttributes`, non array | `tests/Unit/Models/ProfileTest.php` | `->extra->all()` | 1 |
| `tenants.settings` castato ad array (giro 1): JSON passato a mano codificato due volte; slug sempre generato da HasSlug | `tests/Unit/Models/TenantTest.php` | array; slug atteso `test-tenant` | 2 |
| **Bug**: `getFilamentAvatarUrl()` restituiva `''` senza media (img vuota) | `app/Models/BaseTenant.php` | `null` quando non c'e' l'avatar | 1 |
| **Bug schema**: `oauth_refresh_tokens.access_token_id` creata con `foreignIdFor(OauthAccessToken)`: chiave stringa -> colonna uuid(36), id Passport (80) troncato su connessioni non strict; revoca e rotazione dei refresh token non trovavano nulla | `database/migrations/2020_01_01_000003_create_oauth_refresh_tokens_table.php`, `database/migrations/2026_11_10_000001_fix_access_token_id_on_oauth_refresh_tokens_table.php` (nuova, additiva, idempotente) | `string('access_token_id', 100)`; la nuova porta a varchar le tabelle esistenti | 1 |
| Risposta API logout: messaggio con refuso e intera sessione nel JSON | `app/Http/Controllers/Api/LogoutController.php` | `Successfully logged out.` e `data.user_id` (non piu' `session()->all()`) | 1 |
| Filament 5: `Section::getChildComponents()` costruisce lo schema figlio e vuole il container Livewire; `created_at` e' un `TextEntry`, non un `Field` | `tests/TestCase.php`, `tests/Support/helpers.php`, `tests/Support/helpers-extended.php` | componenti letti da `getDefaultChildComponents()`; ricerca per nome anche su `Entry` | 7 |
| URL della pagina CMS e' `area-personale/notifiche` | `tests/Feature/Filament/Widgets/NotificationsCenterWidgetTest.php` | URL aggiornato | 1 |
| Ruoli assegnati a `Modules\User\Models\User`, il profilo guarda l'utente del progetto (morph class diversa) | `tests/Feature/Filament/Widgets/SuperAdminWidgetTest.php` | ruolo assegnato all'utente di `XotData::getUserClass()` e test su quello | 4 |
| La pagina di login e' del tema con le frasi del progetto | `tests/Feature/LoginTranslationParityTest.php` | verifica CTA inglesi e assenza di chiavi grezze | 1 |
| Chiave `user::password.fields.password_confirmation.label` assente (in it il merge aveva tolto `fields`): label di ripiego dagli attributi di validazione del progetto host (`conferma password`) | `lang/it/password.php`, `lang/en/password.php`, `lang/de/password.php` | sezione `fields` con `password` e `password_confirmation` | 1 |

Rischiosi (74): 49 erano test "can be instantiated" senza asserzioni; ora usano `expect(...)->toBeInstanceOf()`
(`tests/Unit/Models/AdditionalModelsTest.php` 21, `tests/Unit/Datas/DataClassesTest.php` 12,
`tests/Unit/Datas/AdditionalDatasTest.php` 11, `tests/Unit/Console/ConsoleCommandsTest.php` 5). I ~25 restanti sono sparsi
(un test o due per file) e restano da sistemare uno per uno.

### Rimasti aperti

- `app/Models/Traits/HasTeams.php:211` usa gia' `new Collection($items)->unique()` (sintassi PHP 8.4, preesistente): `php -l` 8.3 locale fallisce, la CI (8.4) no.
- Da verificare alla prossima CI: refresh token (dipende dalla nuova migration), SuperAdminWidget (morph class utente del progetto).


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0173-phpstan-test-wave-user-b.story.md`

---
title: "STORY — test User scritti per API inesistenti: placeholder skip invece di corpi non eseguibili"
type: story
status: done
date: 2026-11-25
module: User
decision-makers:
qmd: "phpstan test wave user skip placeholder specifica non implementata RefreshDatabase SoftDeletes Team memberships api users"
related: ["user-test-igiene-phpunit-testcase-e-svuotati", "user-test-senza-refresh-database"]
---


# Test User per API inesistenti: placeholder skip invece di corpi non eseguibili

## Context and Problem Statement

Un'ondata PHPStan sui test del modulo ha trovato file scritti per API che il codice non ha mai avuto
(classi PHPUnit su `Tests\TestCase` con `RefreshDatabase`, che sul progetto e' vietato perche' i test girano su MySQL
senza `migrate:fresh`). Ogni `Model::factory()->create()` letto come `mixed` nascondeva chiamate a metodi inesistenti
(per esempio `Team::memberships()`, `roles()`, `userHasRole()`, `restore()` su un modello senza `SoftDeletes`).

## Decision Drivers

- `RefreshDatabase` e `migrate:fresh` sono vietati nei test del modulo (dati reali su MySQL).
- PHPStan non deve piu' leggere chiamate a metodi che i modelli non hanno.
- Un test che non puo' fallire e' copertura apparente.

## Considered Options

- Riparare i corpi: richiede di implementare API assenti (`Team::roles()`, `restore()` senza `SoftDeletes`, rotte `api/users`).
- Cancellare i file: perde la specifica che qualcuno voleva.
- Placeholder `->skip('<motivo>')` con docblock e recupero da git (scelta).

## Decision Outcome

Il corpo di quei test non si ripara: il file diventa un solo test Pest con `->skip('<motivo>')` e un docblock che
nomina cosa manca, dove sta la copertura valida e come recuperare il corpo originale da git. Quando l'API esistera',
il corpo si riscrive in Pest su `Modules\User\Tests\TestCase`, non si ripristina com'era.

## Placeholder risultanti (`rg -n -F -e '->skip(' Modules/User/tests`)

| File | Cosa manca | Copertura valida |
|---|---|---|
| `tests/Feature/TeamManagementBusinessLogicTest.php` | `Team::memberships()`, `roles()`, `invitations()`, `userHasRole()`, `restore()` | `TeamManagementTest.php`, `TeamManagementInvitationsTest.php`, `TeamManagementBusinessLogicInvitationsTest.php` |
| `tests/Unit/Models/RoleTest.php` | costanti `Role::ROLE_*` | `tests/Unit/RoleTest.php` |
| `tests/Unit/Models/UserTest.php` | `restore()` (nessun `SoftDeletes`) | `Unit/UserTest.php`, `Unit/UserModelTest.php`, `Unit/Models/BaseUserTest.php`, `Unit/Models/UserBusinessLogicTest.php` |
| `tests/Feature/Api/UserApiTest.php` | rotte e controller `api/users` (DCP-252) | nessuna |
| `tests/Feature/Filament/Pages/ListUsersTest.php` | sette metodi tabella di `ListUsers` (`getTableQuery()`, `canSelectRecords()`, ...) | non verificata |
| `tests/Feature/Filament/Widgets/Auth/LoginWidgetTest.php` | blade di login troncata (bug preesistente) | non verificata |
| `tests/Feature/ChangeProfilePasswordTest.php`, `tests/Unit/UserTest.php`, `tests/Feature/UserModelTest.php` | rotta `change-password` dei profili; `SoftDeletes` sul model User | non verificata |

### Consequences

- Un test `skip` non e' copertura: va riscritto o cancellato alla fonte quando la funzionalita' esiste o e' definitivamente scartata
  (igiene dei test nel backlog: `user-test-igiene-phpunit-testcase-e-svuotati` e `user-test-senza-refresh-database`, in `backlog.md`).
- Mai `RefreshDatabase` ne' `migrate:fresh` nei test del modulo; si parte da `Modules\User\Tests\TestCase`.
- I placeholder portano `@see Modules/User/docs/stories/0173-phpstan-test-wave-user-b.story.md`: il numero di questa story e il suo percorso compaiono in quei docblock.

### Confirmation

Eseguita sul codice: i quattro file che citano la story esistono e contengono un solo `it(...)->skip(...)`;
il conteggio dei `->skip(` nei test del modulo e' 21 righe in 9 file (`rg -n -F -e '->skip(' Modules/User/tests`).


---

## Fonte: `docs/stories/0174-roles-teams-scoping-disabled-by-override.md`

---
id: story-user-roles-teams-scoping-disabled-by-override
slug: roles-teams-scoping-disabled-by-override
title: "Story: il team scoping dei ruoli e' disattivato da un override di roles()"
description: "config/permission.php dichiara 'teams' => true, ma Modules/User/app/Models/Traits/HasRoles.php sovrascrive roles() senza il vincolo sul team. Un ruolo assegnato per un team vale in tutti i tenant, e nessun punto del codice chiama setPermissionsTeamId()."
document_type: story
category: bmad
scope: module:User
status: ready-for-dev
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: high
epic: security
epic_title: "Autorizzazioni e isolamento fra tenant"
created_at: '2026-08-07'
updated_at: '2026-08-07'
tags: [bmad, story, user, spatie-permission, teams, multi-tenant, security]
related:
  - ../../../../config/permission.php
  - ../../app/Models/Traits/HasRoles.php
  - ../../../Quaeris/docs/stories/19-15-retire-legacy-top-level-question-chart-resource.md
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
  discussions: https://github.com/laraxot/module_user_fila5/discussions
---

# Story: il team scoping dei ruoli e' disattivato da un override di `roles()`

## GitHub (tracciamento)

Repository letto con `cd laravel/Modules/User && git remote -v`:
**`laraxot/module_user_fila5`**.

| Risorsa | Stato | URL |
|---|---|---|
| Issue | DA CREARE | https://github.com/laraxot/module_user_fila5/issues |
| Discussion | DA CREARE | https://github.com/laraxot/module_user_fila5/discussions |

`gh` non e' autenticato in questa sessione e i repository sono privati.

## Story

Come **responsabile della sicurezza di una piattaforma multi-tenant**, voglio
**che un ruolo assegnato a un utente dentro un tenant valga solo dentro quel
tenant**, cosi' che **l'isolamento fra clienti non dipenda da quale schermata si
sta guardando**.

## Problema

`config/permission.php:136` dichiara:

```php
'teams' => true,
```

Con `teams` attivo, Spatie applica al `roles()` di ogni modello il vincolo sul
team corrente:

```php
->wherePivot($teamsKey, getPermissionsTeamId())
->where(fn ($q) => $q->whereNull($teamField)->orWhere($teamField, getPermissionsTeamId()))
```

`Modules/User/app/Models/Traits/HasRoles.php:23-30` sovrascrive `roles()` e **quel
vincolo sparisce**:

```php
return $this->belongsToManyX(Role::class, $pivotTable, 'model_id', 'role_id')
    ->where('model_type', self::class);
```

Restano solo `model_id` e `model_type`. Nessun filtro sul team.

Secondo elemento: **nessun punto del codice chiama `setPermissionsTeamId()`**
(unica occorrenza in tutto il repo: un test che legge soltanto il registrar).
Il pannello Filament configura la tenancy (`AdminPanelProvider.php:31`,
`->tenant($tenant_class, slugAttribute: 'slug')`) senza toccare il team id di Spatie.

Le due cose insieme producono lo stato osservato:

| team id corrente | `hasRole('super-admin')` |
|---|---|
| `null` (stato di oggi) | `true` |
| `1` | `false` |
| `10` (tenant `ats`) | `false` |

Tutte le righe di `roles.team_id` valgono `1`.

Quindi oggi il sistema **non nega nulla per errore**, ma per la ragione sbagliata:
il team id non viene mai impostato. La configurazione dice "isolamento per team",
il codice dice "nessun isolamento", e i due sono d'accordo solo per caso.

Due conseguenze, opposte fra loro:

1. **Sicurezza, adesso**: un ruolo assegnato per il team 1 vale in *tutti* i tenant.
   Chi assegna un ruolo dentro un cliente lo sta assegnando ovunque.
2. **Fragilita', domani**: il giorno in cui qualcuno allinea il team id al tenant —
   che e' la cosa corretta con `teams => true` — tutti i controlli di ruolo
   iniziano a rispondere `false` senza sollevare errori. Le funzioni protette da
   `hasRole()` spariscono dalla UI in silenzio. Il primo sintomo osservato sara'
   un pulsante che non c'e' piu', non un messaggio di errore.

## Utenti e permessi

- **Super-admin**: oggi `hasRole('super-admin')` risponde `true` in ogni tenant.
  E' il comportamento atteso per questo ruolo, ma lo si ottiene per assenza di
  scoping, non per una regola dichiarata.
- **Ruoli di tenant** (tutti gli altri): assegnati dentro un cliente, valgono in
  tutti. E' il difetto vero.
- La story non concede permessi: li restringe. Va pianificata con una misura di
  chi perde cosa, prima di attivarla.

## Solution Overview

1. **Decidere la semantica**, e scriverla: i ruoli sono per team (tenant) o globali?
   Non e' una scelta tecnica, e oggi non e' dichiarata da nessuna parte.
2. Se sono **per team**: rimuovere l'override di `roles()` (o riscriverlo
   includendo il vincolo sul team, se `belongsToManyX` serve per altro), e
   impostare `setPermissionsTeamId()` nel punto in cui il tenant viene risolto —
   middleware del panel o listener sull'evento di cambio tenant.
3. Prevedere il **ruolo trasversale**: `super-admin` deve valere ovunque. Con Spatie
   si ottiene con `team_id = null` sulla riga del pivot, che il vincolo
   `whereNull($teamField)` ammette esplicitamente. Va migrato il dato esistente:
   oggi tutte le righe hanno `team_id = 1`.
4. Se sono **globali**: portare `'teams' => false` in configurazione e cancellare
   la colonna dal modello mentale. Una configurazione che dichiara una feature non
   usata e' una trappola per il prossimo che la legge e si fida.
5. **Test di regressione prima del cambio**: elencare tutti i punti che chiamano
   `hasRole`, `can`, `hasPermissionTo`, e per ciascuno il comportamento atteso
   dentro e fuori dal tenant.

## Dev Notes

- L'override e' motivato (`belongsToManyX` e' il pattern del modulo) ma incompleto:
  la story non chiede di abbandonare `belongsToManyX`, chiede di non perdere il
  vincolo che Spatie aggiungeva.
- `self::class` dentro un trait risolve alla classe che lo usa, quindi il filtro
  `model_type` e' corretto: non e' quello il difetto.
- Il difetto e' emerso durante la verifica di un guard `hasRole('super-admin')` su
  un widget Filament del modulo Quaeris (vedi story correlata): il guard funziona
  oggi e smetterebbe di funzionare al primo allineamento del team id.
- Migrazione dati: `roles.team_id` e la colonna team sul pivot `model_has_roles`
  vanno guardate insieme. Il DB non e' in sola lettura qui, a differenza di
  LimeSurvey, ma resta un dato di produzione: nessuna operazione distruttiva.

## Acceptance Criteria

- [ ] La semantica dei ruoli (per team o globale) e' scritta in un documento del
      modulo, non dedotta dal codice
- [ ] `config/permission.php` e il comportamento reale di `roles()` concordano
- [ ] Se i ruoli sono per team: un utente con ruolo nel tenant A non ha quel ruolo
      nel tenant B, verificato con un test
- [ ] `super-admin` continua a valere in ogni tenant, verificato con un test
- [ ] Nessuna funzione oggi accessibile diventa inaccessibile senza che il
      cambiamento sia elencato nella story
- [ ] `setPermissionsTeamId()` viene chiamato in un solo punto, dichiarato

## Testing

- Test Pest sui tre casi: ruolo nel tenant corrente, ruolo in un altro tenant,
  ruolo globale (`team_id = null`).
- Prova manuale: stesso utente su due tenant del pannello, verifica della presenza
  o assenza delle azioni protette.
- Prima del merge: censimento dei chiamanti di `hasRole`/`can` con il comportamento
  atteso, allegato alla issue.

## Blocker

- Il punto 1 e' una decisione di prodotto, non tecnica: senza quella, ogni
  implementazione e' una scommessa.
- Serve una finestra di verifica su dati reali: il cambio tocca l'autorizzazione
  di tutti i moduli, non solo di User.
- `gh` non autenticato: issue e discussion non creabili da questa sessione.

## Note

- Trovato il 2026-08-07 durante la verifica adversarial di un fix su
  `Modules/Quaeris`. Non e' un difetto di Quaeris: e' del layer di autorizzazione,
  e per questo la story vive in `module:User`.
- Il difetto e' del tipo peggiore: oggi non produce sintomi. Si manifesta solo
  quando qualcuno fa la cosa giusta.


---

## Fonte: `docs/stories/0175-form-column-parity.story.md`

---
title: "Story: parita' Forms/Components ↔ Tables/Columns (User)"
status: done
scope: module:User
type: architecture
updated: 2026-09-01
qmd: "user form column parity UserColumn SingleRoleSelectColumn"
---

# Story: parita' Forms/Components ↔ Tables/Columns (User)

## User story

Come sviluppatore del modulo User,
voglio `UserColumn` e `SingleRoleSelectColumn` come gemelli di `UserSection` e `SingleRoleSelect`,
allineandomi alla regola piattaforma gia' applicata in Ptv.

## Acceptance criteria

- [x] `UserColumn` raggruppa `first_name`, `last_name`, `email`
- [x] `SingleRoleSelectColumn` riusa le stesse opzioni di `SingleRoleSelect`
- [x] Test `FormColumnParityTest` verde
- [x] Documentazione [form-column-parity.md](../form-column-parity.md)

## Riferimenti

- [form-column-parity.md](../form-column-parity.md)
- [Ptv form-column-parity.md](../../Ptv/docs/form-column-parity.md)


---

## Fonte: `docs/stories/0176-docs-index-audit.story.md`

---
title: "Story: audit indice documentazione (Modules/User/docs)"
status: done
scope: module:User
type: docs
updated: 2026-09-03
qmd: "user docs index audit duplicati storico"
---

# Story: audit indice documentazione (Modules/User/docs)

## User story

Come manutentore del modulo User, voglio un `docs/index.md` organizzato per argomento su tutti i ~3238 file `.md` presenti, cosi' da poter trovare la documentazione corrente senza scorrere manualmente le cartelle `archive/`, `legacy/`, `wiki-archive/` e le decine di varianti duplicate (`-1`, `_underscore`, `.deprecated`, snapshot datati).

## Acceptance criteria

- [x] `docs/index.md` creato/aggiornato con 26 sezioni tematiche e link relativi a 1170 file attivi (root + sottocartelle)
- [x] Nessun file `.md` esistente rinominato, spostato o cancellato
- [x] Duplicati e contenuto storico raggruppati sotto "Storico / da consolidare" (cartelle di archivio in blocco con conteggio, varianti root/sottocartella per cluster, nomi anomali, snapshot datati/deprecati)
- [x] Tutti i link verificati puntare a file realmente esistenti (0 link rotti su 1170 univoci)

## Riferimenti

- [../index.md](domain-06.md)


---

## Fonte: `docs/stories/0177-profile-contract-migration.story.md`

# Story 2.1: User/Profile Contract Migration — User Module

**Status**: awaiting-analysis  
**Module**: User (core, used by Lang + others)  
**Pattern**: Replace Quaeris\Profile with Xot\Contracts\ProfileContract  
**Effort**: TBD (depends on scope)  
**Owned by**: TBD (high priority)

## Rationale

User module contains ProfileContract. Earlier session (Lang fix 2026-09-06) replaced Quaeris\Profile with XotContract globally. Need to verify User module itself exports the correct contract and that all references are updated.

## Discovery

- Lang module: Replaced Quaeris\Profile with Xot\Contracts\ProfileContract FQCN
- User module: Need to scan for:
  - Old Quaeris\Profile references
  - ProfileContract interface definition
  - FQCN consistency across module

## Workflow

1. **Scan for Quaeris\Profile**:
   ```bash
   grep -r "Quaeris\\Profile" Modules/User --include="*.php"
   ```

2. **Catalog findings**:
   - Count occurrences
   - Identify files needing update
   - Check if ProfileContract exists + is correct

3. **Create sub-stories if scope > 5 files**:
   - Split by directory (Models, Contracts, Actions, etc.)

4. **Fix**:
   - Replace all `Quaeris\Profile` with `Xot\Contracts\ProfileContract` (or proper FQCN)
   - Update imports
   - Verify type hints

5. **Verify**:
   ```bash
   phpstan analyse Modules/User --no-progress
   pest Modules/User/tests -c Modules/User/phpunit.xml --no-coverage
   ```

## Success Criteria

- Zero Quaeris\Profile references (grep returns 0 hits)
- PHPStan: 0 errors (post-Cms unblock)
- ProfileContract properly exported
- All consumers (Lang, etc.) still work

## Notes

- This may be already complete (prior session fixed Lang)
- If complete, mark as "verified clean" and close
- Otherwise, scope the real work needed

## Related Stories

- **Lang fix (done)**: `Lang/docs/stories/4.1.profile-contract.md` (reference if exists)


---

## Fonte: `docs/stories/0178-user-passport-create-client-credentials-button.md`

---
id: story-user-passport-create-client-credentials-button
slug: story-user-passport-create-client-credentials-button
title: "STORY — Pulsante 'Nuovo cliente OAuth' nella Passport Dashboard, senza SSH"
description: "Oggi creare un client OAuth con credenziali funzionanti (client_id + client_secret) richiede php artisan passport:client --client via SSH. L'amministratore di questo server non ha accesso SSH. La pagina Create esistente (OauthClientResource) crea il record ma senza secret — non produce credenziali utilizzabili. Aggiungere un pulsante alla Passport Dashboard che generi un client credentials grant client funzionante direttamente dall'admin panel."
document_type: story
category: bmad
scope: module:User
github_id: module_user_fila5#85
status: review
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: medium
created_at: '2026-09-03'
updated_at: '2026-09-03'
tags: [bmad, story, user, passport, oauth, admin, super-admin, invii]
related:
  - ../../laravel/Modules/User/app/Filament/Clusters/Passport/Pages/PassportDashboard.php
  - ../../laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthClientResource.php
  - ../../laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthClientResource/Pages/CreateOauthClient.php
  - ../../laravel/Modules/Xot/app/Actions/ExecuteArtisanCommandAction.php
  - ../../laravel/Modules/Quaeris/app/Console/Commands/AssociatePassportClientToUser.php
  - ../../laravel/Modules/Quaeris/docs/stories/quaeris-bulk-invite-job-resilience.md
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
  discussions: https://github.com/laraxot/module_user_fila5/discussions
---

# STORY — Pulsante "Nuovo cliente OAuth" nella Passport Dashboard

## Contesto

Emerso durante il ripristino del servizio invii automatici dopo il trasloco
server (vedi
[quaeris-bulk-invite-job-resilience.md](../../laravel/Modules/Quaeris/docs/stories/quaeris-bulk-invite-job-resilience.md)):
l'amministratore di questo server **non ha accesso SSH**. Onboardare un
nuovo cliente (es. un quinto cliente oltre ad ATS/Clara/Smat/Vivaservizi)
richiede oggi 3 passi, di cui uno bloccato:

1. Creare l'account utente — già possibile via UI, nessun problema
2. **Creare le credenziali OAuth con `php artisan passport:client --client`
   — BLOCCATO, richiede SSH**
3. Associare il client all'utente (`user_id`) — già possibile via UI,
   il form di modifica del client OAuth ha già questo campo

## Problema

### Perché la pagina "Crea" esistente non basta

`OauthClientResource` ha già una pagina di creazione
(`CreateOauthClient`), ma usa il form generico
(`XotBaseCreateRecord`/`getFormSchemaOld()`): `name`, `user_id`,
`redirect`, `provider` — **nessun campo secret, nessuna logica che lo
generi**. Un client creato da lì avrebbe `secret = null` e non
funzionerebbe mai per autenticarsi. Verificato nel codice: in tutto il
progetto, `Laravel\Passport\ClientRepository` (la classe che genera e
hasha correttamente il secret) è referenziata solo nei file di test,
mai nel codice applicativo.

### Perché `ExecuteArtisanCommandAction` non è la soluzione giusta

Esiste già un meccanismo per eseguire comandi artisan da UI
(`Modules\Xot\Actions\ExecuteArtisanCommandAction`, usato dalla stessa
Passport Dashboard per `passport:keys`/`install`/`purge`/`hash`), ma:

- Confronta il comando con una whitelist a **stringa esatta**
  (`in_array($command, $this->allowedCommands, true)`). `passport:client
  --client --name="X"` cambia ad ogni cliente (il nome varia), non è
  compatibile con un confronto a stringa fissa senza aprire un problema
  di sicurezza (interpolare un nome arbitrario dentro una stringa di
  comando shell è un rischio di injection reale, verificato:
  `Process::command("php artisan {$command}")` costruisce il comando
  come stringa).
- Anche risolvendo la whitelist, resterebbe comunque un giro non
  necessario: chiamare `ClientRepository::createClientCredentialsGrantClient()`
  direttamente in PHP è più semplice, più sicuro (nessuna
  interpolazione di stringhe in un comando shell) ed è la stessa identica
  logica che il comando artisan invoca internamente (verificato nel
  sorgente vendor di Passport, `ClientCommand::createClientCredentialsClient()`).

## Solution Overview

Nuovo pulsante "Nuove credenziali" nella Passport Dashboard esistente
(`PassportDashboard.php`, accanto a Passport Keys/Install/Purge/Hash),
gestito da un form Filament che chiede solo il nome del cliente, poi
chiama direttamente:

```php
app(\Laravel\Passport\ClientRepository::class)
    ->createClientCredentialsGrantClient($name);
```

Nessun comando shell, nessuna whitelist da estendere, nessun rischio di
injection. Il `client_id` e il `client_secret` (visibile solo una volta,
Passport v13 salva il secret hashato — stesso comportamento del comando
da terminale) compaiono in una notifica/modale Filament, da copiare
subito.

## Acceptance Criteria

- AC1: sulla Passport Dashboard compare un'azione "Nuove credenziali" che
  apre un form con un solo campo obbligatorio, il nome del cliente.
- AC2: al submit, viene creato un client OAuth reale con grant
  `client_credentials` (`Laravel\Passport\ClientRepository::
  createClientCredentialsGrantClient()`), verificabile: il record compare
  in `oauth_clients` con un `secret` valorizzato (hashato).
- AC3: `client_id` e `client_secret` in chiaro vengono mostrati **una
  sola volta**, in una notifica o modale Filament — non salvati in
  nessun log, non recuperabili una seconda volta dalla UI (coerente con
  l'hashing di Passport v13).
- AC4: l'azione è visibile ed eseguibile **solo da utenti con ruolo
  `super-admin`** (pattern esistente nel progetto,
  `hasRole('super-admin')` — vedi `SurveyPdfPolicy.php`,
  `RegenImg2.php`, e la story
  `quaeris-question-chart-edit-button.md`).
- AC5: nessun comando shell eseguito — verificabile leggendo il codice
  dell'azione, nessuna chiamata a `Process::`/`Artisan::call` con un
  nome interpolato.
- AC6: il client creato è immediatamente utilizzabile: un test end-to-end
  (anche solo manuale) con quel client_id/secret contro `/oauth/token`
  restituisce un access token valido.
- AC7: Pest: (a) il client creato ha `client_credentials` grant e un
  secret hashato non nullo; (b) l'azione è nascosta/non eseguibile per un
  utente non super-admin; (c) il nome è obbligatorio (validazione form).
- AC8: PHPStan pulito sui file toccati.

## Tasks/Subtasks

- [x] Task 1: aggiunta l'azione "Nuove credenziali" a `PassportDashboard.php`
      con form (campo nome) e chiamata diretta a
      `ClientRepository::createClientCredentialsGrantClient()`
- [x] Task 2: client_id/client_secret mostrati in una notifica Filament
      persistente (`->persistent()`) dopo la creazione, una tantum
- [x] Task 3: gating `hasRole('super-admin')` sull'azione — sia in
      visibilità (`->visible()`) sia in esecuzione (`Assert::true(...)`
      dentro l'`->action()`, difesa in profondità)
- [x] Task 4: test Pest — AC7(a) coperto ed eseguito (verde); AC7(b)/(c)
      (visibilità dell'azione per super-admin/non-super-admin) scritti ma
      **bloccati da un problema preesistente del DB di test**, non
      causato da questa story: vedi Dev Notes
- [x] Task 5 (parziale): verificato dal vivo dall'utente in locale —
      il pulsante crea davvero un client `client_credentials` (screenshot,
      notifica con client_id/secret coerente), l'abbinamento tramite il
      campo `user_id` sull'edit del client OAuth funziona ed è stato
      confermato anche via query diretta sul database (`user_id`
      valorizzato correttamente sull'utente scelto). **Non ancora
      verificato**: una vera richiesta a `/oauth/token` con quelle
      credenziali — bloccato dall'assenza delle chiavi Passport in locale
      (story `quaeris-bulk-invite-job-resilience.md`, stesso problema
      noto). Da chiudere quando le chiavi saranno disponibili (locale o
      produzione).

## Dev Notes

- **Blocco test preesistente, scoperto durante Task 4**: la tabella
  `profiles` nel DB di test (`geek_quaeris_backup_server_23_10_2025_test`,
  uno snapshot di ottobre 2025) non ha la colonna `uuid`, aggiunta da
  migration successive (2026-04-28 modulo User, 2026-08-06 modulo
  Quaeris) mai applicate a quel DB. Il mount di una pagina Filament crea
  un `Profile` per l'utente autenticato e fallisce con `Unknown column
  'uuid' in field list`. Verificato che le migration dichiarano
  davvero la colonna — il DB di test è semplicemente indietro, non un
  problema del codice di questa story. Fix (una `migrate` sul DB di
  test condiviso) fuori scope: non isolato a questa story, potenziale
  impatto su altri test in corso. I 2 test AC7(b)/(c) sono scritti,
  con il corpo reale commentato (non cancellato) e uno
  `Assert::markTestSkipped()` che spiega il blocco — riattivabili non
  appena il DB di test viene risincronizzato.
- **Non in scope**: rivedere l'accesso all'intera Passport Dashboard
  (oggi nessun controllo di ruolo esplicito trovato sulla pagina — anche
  `passport:keys`/`install`/`purge`/`hash` sono apparentemente
  raggiungibili da qualunque utente autenticato sul pannello). Gap
  preesistente, più ampio di questa story — da valutare a parte se
  serve.
- Lock prima di ogni edit: `bash bashscripts/lock/lock.sh <path> <task-id> <agent-id>`.

### References

- [Source: laravel/Modules/User/app/Filament/Clusters/Passport/Pages/PassportDashboard.php#L146-L151]
  pattern esistente per le azioni Passport (passport_keys), da seguire
  per coerenza
- [Source: laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthClientResource.php#L39-L51]
  form generico esistente, senza generazione secret — perché non basta
- [Source: laravel/vendor/laravel/passport/src/Console/ClientCommand.php]
  logica originale del comando artisan, `--client` non richiede altre
  domande interattive oltre al nome se passato come opzione
- [Source: laravel/vendor/laravel/passport/src/ClientRepository.php#L141]
  `createClientCredentialsGrantClient(string $name): Client`
- [Source: laravel/Modules/Xot/app/Actions/ExecuteArtisanCommandAction.php]
  whitelist esistente, perché non è la via giusta per questo caso
- [Source: laravel/Modules/Quaeris/app/Console/Commands/AssociatePassportClientToUser.php]
  passo 3 (associazione utente), già possibile via UI oggi

## Dev Agent Record

### Agent Model Used

Claude Sonnet 5

### Completion Notes List

- Story creata 2026-09-03, nata durante il ripristino del servizio invii
  automatici (vedi story collegata) — l'utente non ha accesso SSH al
  server nuovo e ha bisogno di poter onboardare futuri clienti dalla UI.
  Verificato nel codice che la via "whitelist di comandi shell" non è
  adatta (nome cliente dinamico, rischio injection) — la via corretta è
  chiamare `ClientRepository` direttamente in PHP.
- **Decisione 2026-09-03**: azione rinominata da "Nuovo cliente" a "Nuove
  credenziali" — coerente con la terminologia già usata dall'utente in
  `extras/passport_tutorial_txt`. Confermato di NON unire questo passo
  con l'associazione all'account (passo 3): tenerli separati permette in
  futuro di revocare l'abbinamento credenziali↔account senza toccare le
  credenziali stesse, e riduce il rischio di perdere il secret (mostrato
  una tantum) distraendosi con la scelta dell'utente nello stesso form.
- **Implementazione 2026-09-03**: Task 1-4 completati. PHPStan pulito su
  produzione e test. Scoperto durante il Task 4 (non un difetto di
  questa story) che il DB di test è uno snapshot di ottobre 2025, indietro
  di alcune migration reali — vedi Dev Notes. Task 5 (verifica manuale
  end-to-end) resta da fare, richiede l'accesso al pannello reale.
- **Verifica manuale 2026-09-03 (locale)**: l'utente ha usato il pulsante
  dal vivo, creazione riuscita (screenshot), abbinamento tramite `user_id`
  confermato anche via query diretta sul DB. Durante la prova sono emerse
  due scoperte **indipendenti da questa story**, non ancora tracciate in
  una story/issue propria — segnalate all'utente, decisione in sospeso:
  1. `UserResource\RelationManagers\ClientsRelationManager.php` mostra i
     client di un utente tramite la relazione `clients()` (`owner_id`/
     `owner_type`, polimorfica), ma la sua stessa azione
     "associateExistingClient" scrive su `user_id` — le due colonne non
     sono sincronizzate, quella tab mostra sempre una lista
     vuota/incompleta indipendentemente da abbinamenti reali fatti altrove
     (verificato: nessun punto della logica applicativa reale legge
     `owner_id`/`owner_type` su `OauthClient`, solo quella tab — bug
     cosmetico, non funzionale).
  2. Sul server di produzione, la lista completa "Client OAuth" mostra
     solo i 4 client di default creati da `passport:install` (Personal
     Access Client, Password Grant Client) — **nessuno dei client_id
     storici usati dai clienti reali (ATS/Clara/Smat/Vivaservizi, con
     credenziali negli script `extras/`) risulta presente**. Ipotesi in
     discussione con l'utente: il database sulla connessione `user`
     (dove vive `oauth_clients`, separata dal DB applicativo principale)
     potrebbe non essere stato ripristinato da un backup reale durante il
     trasloco server, a differenza del DB principale.

### File List

- `laravel/Modules/User/app/Filament/Clusters/Passport/Pages/PassportDashboard.php` (modificato — nuova azione `new_credentials`)
- `laravel/Modules/User/lang/it/passport_dashboard.php` (modificato — nuove chiavi `actions.new_credentials`, `fields.client_name`, `messages.credentials_created`)
- `laravel/Modules/User/lang/en/passport_dashboard.php` (modificato — stesse chiavi, EN)
- `laravel/Modules/User/tests/Feature/Filament/Clusters/Passport/Pages/PassportDashboardNewCredentialsTest.php` (nuovo — AC7a verde, AC7b/c skip per blocco DB di test)

## GitHub (tracciamento)

Repository del modulo, letto con `cd laravel/Modules/User && git remote -v`:
**`laraxot/module_user_fila5`**.

| Risorsa | Stato | Link |
|---|---|---|
| Issue (modulo) | aperta | https://github.com/laraxot/module_user_fila5/issues/85 |
| Issue (root, mirror) | aperta | https://github.com/laraxot/base_quaeris_fila5/issues/181 |
| Issue correlata (gestione manuale associazione client↔utente, 2026-09-15) | aperta | https://github.com/laraxot/module_user_fila5/issues/97 |
| Issue correlata (bottone "Nuove credenziali" scomparso, cancellato da commit 9d2362d94, 2026-09-15) | aperta | https://github.com/laraxot/module_user_fila5/issues/98 |


---

## Fonte: `docs/stories/0179-user-profile-volt-instanceof-wrong-user-class.md`

---
id: story-user-profile-volt-instanceof-wrong-user-class
slug: story-user-profile-volt-instanceof-wrong-user-class
title: "STORY — ProfileEditVoltComponent controllava instanceof contro la classe User sbagliata"
description: "config/auth.php configura Modules\\Quaeris\\Models\\User come auth model reale, non Modules\\User\\Models\\User (commentato sopra). Le due classi sono sorelle, entrambe figlie di Modules\\User\\Models\\BaseUser, non genitore/figlio. ProfileEditVoltComponent.php controllava instanceof Modules\\User\\Models\\User in tutti e 4 i metodi: sempre falso a runtime per l'utente autenticato reale."
document_type: story
category: bmad
scope: module:User
status: review
version: 1.1.0
language: it-IT
ecosystem: Laraxot
priority: high
created_at: '2026-09-03'
updated_at: '2026-09-04'
tags: [bmad, story, user, phpstan, auth, volt, livewire, production-bug]
related:
  - ../../laravel/Modules/User/app/View/Pages/ProfileEditVoltComponent.php
  - ../../laravel/Modules/User/app/Models/BaseUser.php
  - ../../laravel/Modules/User/app/Models/User.php
  - ../../laravel/Modules/Quaeris/app/Models/User.php
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
---

# STORY — ProfileEditVoltComponent controllava instanceof contro la classe User sbagliata

## Contesto

Emersa due volte, in modo indipendente, in due sessioni concorrenti lo stesso
giorno (2026-09-03/04): un `phpstan analyse Modules` di routine segnalava 4
errori `cast.string` / `argument.type` / `method.nonObject` su
`ProfileEditVoltComponent.php` (mount/updateProfile/updatePassword/deleteAccount).

## Problema

`config/auth.php`:

```php
//'model' => env('AUTH_MODEL', Modules\User\Models\User::class),
'model' => Modules\Quaeris\Models\User::class,
```

Il model di auth reale e' `Modules\Quaeris\Models\User`, non
`Modules\User\Models\User`. Le due classi sono **sorelle**, entrambe
`extends Modules\User\Models\BaseUser` — non genitore/figlio.

`ProfileEditVoltComponent.php` faceva `Assert::isInstanceOf($user,
\Modules\User\Models\User::class, ...)` in tutti e 4 i metodi — **sempre
falso** per l'utente autenticato reale. In 3 metodi su 4 l'errore era
mascherato da un `/** @var User $user */` inline (pattern che le istruzioni
stesse di PHPStan vietano esplicitamente: "Do not use assert() or inline @var
PHPDoc tag to override PHPStan's inferred type") — l'assert falliva comunque
a runtime, l'override serviva solo a zittire l'analizzatore. Il quarto metodo
(`deleteAccount`) non aveva l'override ed e' quello che ha fatto emergere i
4 errori PHPStan che hanno acceso l'indagine.

**Effetto a runtime**: ogni tentativo reale di aggiornare il profilo,
cambiare password o cancellare l'account finiva nel blocco `catch`
generico — verosimilmente non funzionante per nessun utente autenticato in
produzione.

## Come e' stata risolta (due volte, riconciliata)

Una sessione ha corretto il file nella sua working tree e committato
(`module_user_fila5@d4647f7e`, versione piu' snella del file, senza i blocchi
`Log::error` estesi). Una seconda sessione (questa), partita da una working
tree che aveva gia' una riscrittura del file piu' ricca (con logging
strutturato) non derivata da quel commit, ha trovato lo stesso bug
indipendentemente (misurando `config/auth.php` da zero) e applicato lo stesso
principio di fix alla propria versione del file, preservando il logging gia'
presente:

- Narrowing contro `BaseUser` (l'antenato comune reale), non `User`, in tutti
  e 4 i metodi — con `if (! $user instanceof BaseUser) { throw new
  RuntimeException(...); }`: `instanceof` nativo narrowa per PHPStan senza
  bisogno di `@var`, a differenza di `Assert::isInstanceOf()` (nessun bridge
  `phpstan-webmozart-assert` installato in questo progetto).
- Rimossi tutti gli override `@var User $user` (compresi 2 aggiunti per
  errore da questa sessione stessa nel primo giro, prima di scoprire il fix
  gia' committato altrove — vedi Dev Agent Record).
- Query di unicita' email: da `User::where(...)` (classe concreta
  hardcoded) a `$user::where(...)` (late static binding sull'istanza gia'
  narrowata).
- `BaseUser.php`: aggiunta `@property string $id` (mancante, presente solo
  sulla sottoclasse `User`); 5 `@property \DateTime|null` corrette in
  `Carbon|null` (Eloquent castta davvero a Carbon, il docblock mentiva).
- `$user->password` e' `string|null` su `BaseUser` (giustamente, non tutti
  gli utenti hanno una password hash — es. social login): aggiunto un vero
  controllo `null === $currentHash` prima di `Hash::check()` invece di un
  altro `@var`/assert non narrowante.

## Acceptance Criteria

- AC1: nessun controllo `instanceof`/`Assert::isInstanceOf` contro
  `Modules\User\Models\User` in `ProfileEditVoltComponent.php` — solo contro
  `BaseUser` (l'antenato comune reale).
- AC2: nessun `@var User $user` (o annotazione equivalente) usato per
  aggirare il narrowing di PHPStan su questo file.
- AC3: `phpstan analyse Modules/User` pulito.
- AC4: `BaseUser.php` dichiara `@property string $id` e usa `Carbon|null`
  (non `\DateTime|null`) per i campi data.
- AC5 (non verificato in questa sessione — DB di test con nota separata,
  vedi [[env-sqlite-manca-suite-non-eseguibile]]): un test Pest end-to-end
  che autentica un utente reale (`Modules\Quaeris\Models\User`) e chiama
  `updateProfile()`/`updatePassword()`/`deleteAccount()` deve passare senza
  finire nel catch generico.

## Tasks/Subtasks

- [x] Task 1: narrowing `BaseUser` nei 4 metodi, rimosso `@var User`
- [x] Task 2: `$user::where()` al posto di `User::where()` hardcoded
- [x] Task 3: `BaseUser.php` — `@property string $id` + 5x `Carbon|null`
- [x] Task 4: null-check reale su `$user->password` prima di `Hash::check()`
- [x] Task 5: PHPStan pulito su `Modules/User` (verificato, 0 errori)
- [ ] Task 6: AC5, test Pest end-to-end — bloccato, vedi Dev Notes

## Dev Notes

- **Suite Pest non affidabile su questo modulo in questa sessione**: con
  `.env.testing` presente e DB `_test` raggiungibile, 417/813 test passano
  ma 396 falliscono con `A facade root has not been set.` /
  `Target class [config] does not exist.` **anche su file mai toccati e in
  isolamento** (verificato: `SendNotificationActionTest.php` nel modulo
  Notify, zero relazione con questo fix, stesso identico fallimento). Non
  diagnosticato in questa sessione — vedi memoria second-brain
  `env-sqlite-manca-suite-non-eseguibile.md` (aggiornata 2026-09-04). AC5
  resta aperto per questo motivo, non per un difetto del fix.
- **Collisione multi-sessione reale su questo file**: vedi commit
  `module_user_fila5@d4647f7e` (altra sessione, versione piu' snella del
  file) e questo stesso fix (versione con logging esteso). Le due versioni
  del file **non sono state riconciliate a livello di riga**: restano due
  varianti dello stesso principio di fix, applicate a due basi di codice
  locali diverse. Chi tocca ancora questo file deve rileggerlo prima di
  editare, non assumere quale delle due versioni sia "quella buona" —
  entrambe lo sono, per il proprio insieme di feature circostanti.
- Root cause reale del bug, non solo sintomo PHPStan: `config/auth.php`
  verificato riga per riga, non per sentito dire.

### References

- [Source: laravel/config/auth.php#L71-L72] — model di auth reale
- [Source: laravel/Modules/Quaeris/app/Models/User.php] — `class User
  extends BaseUser` (sorella, non figlia, di `Modules\User\Models\User`)
- [Source: module_user_fila5@d4647f7e] — fix indipendente della stessa
  sessione gemella, stessa diagnosi, versione del file piu' snella

## Dev Agent Record

### Agent Model Used

Claude Sonnet 5

### Completion Notes List

- **Errore proprio, corretto nella stessa sessione**: il primo giro di
  lavoro (partito solo da `phpstan analyse Modules`, senza controllare
  `git log`/`docs/chat` prima di editare) ha aggiunto 2 `@var User $user`
  per zittire i 4 errori PHPStan — esattamente l'anti-pattern che questa
  story esiste per rimuovere. Scoperto rileggendo `docs/implementation-
  artifacts/sprint-status.yaml` (entry gia' presente da un'altra sessione)
  e verificando `git diff HEAD` sul repo del modulo User, che ha git proprio
  (non submodule): la working tree era gia' indietro rispetto a un fix
  reale committato altrove. Rimossi i 2 `@var` propri e applicato il fix
  corretto (BaseUser, non un cast cosmetico) alla versione locale del file.
- Verificato indipendentemente `config/auth.php` da zero (non fidandosi
  della sola diagnosi altrui) prima di procedere — confermato: stessa
  conclusione.

### File List

- `laravel/Modules/User/app/View/Pages/ProfileEditVoltComponent.php` (fix)
- `laravel/Modules/User/app/Models/BaseUser.php` (fix docblock: `$id` +
  `Carbon|null`)

## Aggiornamento 2026-09-10 (subagent-quaeris-user, terza occorrenza indipendente)

Task assegnato come "4 errori PHPStan cast.string/argument.type/method.nonObject
su `ProfileEditVoltComponent.php`" (righe 142/348/353/362), senza riferimento a
questa story. Prima di editare, cercata story esistente sul tema (procedura
BMAD obbligatoria) — trovata questa. La working tree di **questa** sessione
aveva ancora il bug originale (`Assert::isInstanceOf($user,
\Modules\User\Models\User::class, ...)` sempre falso a runtime, mascherato da
`/** @var User $user */` in 3 metodi su 4, `deleteAccount()` senza override e
quindi quello che emergeva su PHPStan) — conferma che il fix descritto sopra
non era ancora arrivato in questa copia del modulo (git repo proprio per
modulo, non submodule; vedi nota "Collisione multi-sessione reale" sopra).

**Primo errore proprio**: nel primissimo giro, senza aver ancora letto questa
story, ho aggiunto `/** @var User $user */` a `updateProfile()` e
`deleteAccount()` per zittire PHPStan — esattamente l'anti-pattern che AC2 di
questa story vieta. Trovata la story cercando `phpstan` in
`Modules/User/docs/stories/` come da procedura, riletta, rimossi i 2 `@var`
propri e applicato il fix corretto.

Fix applicato (stesso principio della sezione sopra, adattato a questa
versione del file con logging esteso):

- Tutti e 4 i metodi (`mount`, `updateProfile`, `updatePassword`,
  `deleteAccount`): `Assert::isInstanceOf($user, User::class, ...)` →
  `if (! $user instanceof BaseUser) { throw new InvalidArgumentException(...); }`
  (narrowing nativo, nessun `@var` residuo). Import `Modules\User\Models\User`
  sostituito con `Modules\User\Models\BaseUser`.
- `updateProfile()`: `User::where('email', ...)` (classe hardcoded) →
  `$user::where('email', ...)` (late static binding sull'istanza narrowata).
- `updatePassword()` e `deleteAccount()`: `$user->password` su `BaseUser` è
  `string|null` (non tutti gli utenti hanno hash — social login). Aggiunto
  `$currentPasswordHash = $user->password; if (null === $currentPasswordHash) {
  throw new InvalidArgumentException(...); }` prima di ogni `Hash::check()`,
  al posto del cast/assert non narrowante.
- **Non è stato necessario** toccare `BaseUser.php`: a differenza di quanto
  registrato sopra (Task 3, "`@property string $id` mancante"), in questa
  copia del modulo `$id` risolve già a un tipo utilizzabile per PHPStan senza
  docblock aggiuntivo — verificato empiricamente (0 errori senza modificare
  `BaseUser.php`), non per assunzione.

Verifica: `cd laravel && ./vendor/bin/phpstan analyse
Modules/User/app/View/Pages/ProfileEditVoltComponent.php --no-progress
--memory-limit=-1` → `[OK] No errors` (da 4 errori). `php -l` pulito.

File toccati in questo aggiornamento: solo
`laravel/Modules/User/app/View/Pages/ProfileEditVoltComponent.php`.


---

## Fonte: `docs/stories/0180-xotbaseresourcetable-model-audit-batch-user-oauth.story.md`

---
title: "Audit $model + schema colonne su 13 XotBaseResourceTable (OAuth/Passport/Permission)"
type: story
module: User
epic: null
story_id: null
slug: xotbaseresourcetable-model-audit-batch-user-oauth
status: done
cold_gate: null
created: '2026-09-11'
updated: '2026-09-11'
repository: "https://github.com/laraxot/module_user_fila5.git"
github_issue: "https://github.com/laraxot/module_user_fila5/issues/90"
github_discussion: null
estimated_effort: "2-3h"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "app/Filament/Resources/ClientResource/Tables/OauthClientsTable.php"
  - "app/Filament/Resources/DeviceResource/Tables/DevicesTable.php"
  - "app/Filament/Resources/FeatureResource/Tables/FeaturesTable.php"
  - "app/Filament/Resources/OauthAccessTokenResource/Tables/OauthAccessTokensTable.php"
  - "app/Filament/Resources/OauthAuthCodeResource/Tables/OauthAuthCodesTable.php"
  - "app/Filament/Resources/OauthClientResource/Tables/ClientsTable.php"
  - "app/Filament/Resources/OauthClientResource/Tables/OauthClientsTable.php"
  - "app/Filament/Resources/OauthPersonalAccessClientResource/Tables/OauthPersonalAccessClientsTable.php"
  - "app/Filament/Resources/OauthRefreshTokenResource/Tables/OauthRefreshTokensTable.php"
  - "app/Filament/Resources/PasswordResetResource/Tables/PasswordResetsTable.php"
  - "app/Filament/Resources/PermissionResource/Tables/PermissionsTable.php"
  - "app/Filament/Resources/PersonalAccessTokenResource/Tables/OauthAccessTokensTable.php"
  - "app/Filament/Resources/PersonalAccessTokenResource/Tables/PersonalAccessTokensTable.php"
related:
  - "app/Filament/Resources/OauthClientResource.php"
  - "app/Filament/Resources/ClientResource.php"
  - "app/Models/Permission.php"
  - "app/Models/Device.php"
  - "database/migrations/2026_09_01_150112_create_permissions_table.php"
---

# Audit $model + schema colonne su 13 XotBaseResourceTable (OAuth/Passport/Permission)

## Story

Come sviluppatore che mantiene le Resource Filament del modulo User, voglio che ogni
classe `XotBaseResourceTable` dichiari esplicitamente il proprio `$model` (copiato
dalla Resource sorella, mai indovinato dal nome del file) e che le colonne in
`getTableColumns()` siano verificate contro lo schema reale della connessione
corretta, cosi' che non si scoprano a runtime colonne inesistenti o Table duplicate
mai usate.

## Contesto / Baseline

Batch assegnato: 13 file `XotBaseResourceTable` sotto `app/Filament/Resources/*`
(cluster OAuth/Passport, Device, Feature, PasswordReset, Permission,
PersonalAccessToken). All'apertura del batch, `git status` nel repo del modulo
mostrava questi 13 file (insieme ad altri ~24 non in questo batch) gia' modificati
nel working tree con la property `protected static string $model` aggiunta — lavoro
di un batch/agente precedente in esecuzione in parallelo sullo stesso repo. Verificato
uno per uno (vedi sotto) che il valore di `$model` gia' presente e' corretto contro
la Resource sorella; nessuna riscrittura necessaria per il Task 1.

Durante il lavoro, un secondo batch parallelo ("fase 3 audit: piccoli affinamenti
UX colonne", commit `89efff94`) ha fatto merge su `dev` aggiungendo
`->searchable()->sortable()` anche su `display_name` in `PermissionsTable.php` —
proprio la colonna che questa story segnala come inesistente nello schema reale.
Corretto (rimossi i due modificatori, colonna lasciata visibile) e documentato
con commento su GitHub issue #90, vedi Dev Agent Record.

Comando chiave per la verifica schema (NON la connessione di default — questo modulo
usa la connessione `user`, DB `quaeris_user`, diversa dalla connessione `mysql` di
default, DB `quaeris_data`):

```
Illuminate\Support\Facades\Schema::connection($model->getConnectionName())->getColumnListing($table)
```

## Acceptance Criteria

1. Ogni file della lista ha `protected static string $model = X::class;` con `X`
   verificato contro `getModel()`/`$model` della Resource sorella (mai dedotto dal
   nome del file Table).
2. Ogni colonna diretta (senza punto) in `getTableColumns()` e' verificata contro
   `Schema::connection(...)->getColumnListing()` sul model+connessione corretti;
   le colonne sospette sono documentate con file:riga, non rimosse d'iniziativa.
3. Migliorie UX additive solo dove il dato e' confermato esistente e a basso
   rischio (nessuna rimozione di colonne esistenti).
4. `php -l` pulito sui file toccati, `vendor/bin/phpstan analyse` a 0 errori sui 13
   file della lista.
5. Findings strutturali (schema mismatch, dead code) tracciati su GitHub issue
   collegata, non lasciati solo in questo file.

## Esplicitamente fuori scope

- Modificare `app/Filament/Resources/OauthClientResource.php` (la Resource, non la
  Table) anche se e' la causa radice del mismatch di colonne trovato su
  `OauthClientResource/Tables/ClientsTable.php` — file fuori dalla lista assegnata.
- Modificare `app/Models/Permission.php` (`$fillable`) o aggiungere una migration
  per `display_name`/`description` — decisione di design che richiede risposta
  esplicita (aggiungere le colonne vs rimuovere il campo), non un fix meccanico.
- Sanare il drift di migrazione su `devices.uuid` (nessuna `migrate` eseguita, per
  regola "i dati sono sacri" — mai comandi che scrivono sul DB in questo batch).
- Cancellare i due file Table duplicati/dead-code trovati — solo segnalati.

## Tasks / Subtasks

- [x] Task 1 — Verificare/confermare `$model` sui 13 file contro la Resource
  sorella (letta con `Read`, non indovinata). (AC: 1)
- [x] Task 2 — Risolvere il model+tabella reale di ciascun file via tinker
  (`new $model()->getTable()` + `getConnectionName()`) e confrontare
  `getTableColumns()` con `Schema::connection(...)->getColumnListing()`. (AC: 2)
- [x] Task 3 — Aggiungere `->sortable()`/`->searchable()` dove il dato reale lo
  giustifica e il rischio e' minimo. (AC: 3)
- [x] Task 4 — `php -l` + `vendor/bin/phpstan analyse` sui 13 file. (AC: 4)
- [x] Task 5 — Aprire issue GitHub con i findings strutturali, collegarla qui.
  (AC: 5)

## Dev Notes

- [Source: app/Filament/Resources/ClientResource.php#L30-L41] — `getModel()` e'
  dinamico: `Passport::clientModel()` con fallback a `Laravel\Passport\Client`.
  Verificato via tinker che a runtime risolve `Modules\User\Models\OauthClient`
  (connessione `user`).
- [Source: app/Filament/Resources/OauthClientResource.php#L20] — `$model` e'
  hardcoded a `Laravel\Passport\Client` (connessione di default `mysql`), diverso
  dal model dinamico usato da `ClientResource`.
- [Source: app/Filament/Resources/DeviceResource.php#L12] — `$model = Device::class`.
- [Source: app/Filament/Resources/FeatureResource.php#L18] — `$model = Feature::class`.
- [Source: app/Filament/Resources/OauthAccessTokenResource.php#L18] — `$model =
  OauthAccessToken::class`.
- [Source: app/Filament/Resources/OauthAuthCodeResource.php#L27] — `$model =
  OauthAuthCode::class`.
- [Source: app/Filament/Resources/OauthPersonalAccessClientResource.php#L16] —
  `$model = OauthPersonalAccessClient::class`.
- [Source: app/Filament/Resources/OauthRefreshTokenResource.php#L25] — `$model =
  OauthRefreshToken::class`.
- [Source: app/Filament/Resources/PasswordResetResource.php#L15] — `$model =
  PasswordReset::class`.
- [Source: app/Filament/Resources/PermissionResource.php#L20] — `$model =
  Permission::class`.
- [Source: app/Filament/Resources/PersonalAccessTokenResource.php#L13] — `$model =
  OauthAccessToken::class`.
- [Source: Modules/Xot/app/Filament/Resources/XotBaseResource.php#L185-L200] —
  `getTableClass()` risolve la Table attiva per convenzione:
  `static::class . '\Tables\\' . Str::plural(class_basename(static::getModel())) .
  'Table'`. Usato per identificare le due coppie di Table duplicate come dead code.
- [Source: tinker `Schema::connection('user')->getColumnListing('permissions')`] —
  colonne reali: `id,name,guard_name,created_at,updated_at,updated_by,created_by`.
  `display_name`/`description` (in `app/Models/Permission.php` `$fillable` e in
  `PermissionsTable.php`) non esistono.
- [Source: database/migrations/2026_09_01_150112_create_permissions_table.php] —
  migration owner post-consolidamento, commento esplicito "Colonne unione viste
  nei duplicati non presenti qui: nessuna" — conferma che `display_name`/
  `description` non sono mai state nello schema intenzionale.
- [Source: tinker `Schema::connection('user')->getColumnListing('devices')`] —
  colonne reali senza `uuid`, nonostante la migration di CREATE
  (`2023_01_01_000000_create_devices_table.php`) lo preveda e il model
  (`app/Models/Device.php` `$fillable`/`casts()`/PHPDoc) lo dichiari. Drift di
  migrazione, non refuso della Table.
- [Source: tinker `Schema::connection('user')/'mysql'->getColumnListing('oauth_clients')`]
  — su connessione `user` (model `Modules\User\Models\OauthClient`): colonne
  `grant_types`,`redirect_uris`,`owner_id`,`owner_type` presenti. Su connessione
  `mysql` (model `Laravel\Passport\Client`, quella dichiarata da
  `OauthClientResource`): quelle 4 colonne NON esistono, ne' `updated_by`/
  `created_by`.

## Testing

```bash
cd /var/www/_bases/base_quaeris_fila5/laravel
php -l Modules/User/app/Filament/Resources/ClientResource/Tables/OauthClientsTable.php
php -l Modules/User/app/Filament/Resources/PermissionResource/Tables/PermissionsTable.php
vendor/bin/phpstan analyse \
  Modules/User/app/Filament/Resources/ClientResource/Tables/OauthClientsTable.php \
  Modules/User/app/Filament/Resources/DeviceResource/Tables/DevicesTable.php \
  Modules/User/app/Filament/Resources/FeatureResource/Tables/FeaturesTable.php \
  Modules/User/app/Filament/Resources/OauthAccessTokenResource/Tables/OauthAccessTokensTable.php \
  Modules/User/app/Filament/Resources/OauthAuthCodeResource/Tables/OauthAuthCodesTable.php \
  Modules/User/app/Filament/Resources/OauthClientResource/Tables/ClientsTable.php \
  Modules/User/app/Filament/Resources/OauthClientResource/Tables/OauthClientsTable.php \
  Modules/User/app/Filament/Resources/OauthPersonalAccessClientResource/Tables/OauthPersonalAccessClientsTable.php \
  Modules/User/app/Filament/Resources/OauthRefreshTokenResource/Tables/OauthRefreshTokensTable.php \
  Modules/User/app/Filament/Resources/PasswordResetResource/Tables/PasswordResetsTable.php \
  Modules/User/app/Filament/Resources/PermissionResource/Tables/PermissionsTable.php \
  Modules/User/app/Filament/Resources/PersonalAccessTokenResource/Tables/OauthAccessTokensTable.php \
  Modules/User/app/Filament/Resources/PersonalAccessTokenResource/Tables/PersonalAccessTokensTable.php \
  --no-progress
```

Esito reale (2026-09-11): `php -l` senza errori sui 2 file editati; PHPStan
`[OK] No errors` sui 13 file. Nessuna migration/seed/write DB eseguita — solo
`Schema::getColumnListing()` in lettura via `artisan tinker`.

## Dependency Maps

Non blocca ne' e' bloccata da altre story note. Genera pero' 4 follow-up impliciti
(vedi issue GitHub #90): fix `OauthClientResource::$model`, decisione su
`Permission::display_name`/`description`, sanare `devices.uuid`, pulizia dead code.
Nessuno di questi e' stato aperto come story separata in questo turno — solo
tracciato nell'issue, per rispettare lo scope della lista assegnata.

## Owned File/Module Scope

Questo batch tocca **solo** 2 dei 13 file con modifiche di codice (miglioria UX
additiva, vedi File List); gli altri 11 sono stati letti e verificati ma lasciati
invariati perche' gia' corretti (Task 1 gia' fatto da altro batch) o perche' un
edit sicuro non era identificabile (colonne sospette da non toccare senza
certezza al 100%).

## Learnings from Previous Stories

- `Schema::getColumnListing()` senza specificare la connessione del model usa la
  connessione di default (`mysql`/`quaeris_data`), che in questo modulo puo'
  essere un DB diverso da quello reale del model (`user`/`quaeris_user`). Va
  sempre passato `Schema::connection($model->getConnectionName())`, altrimenti il
  risultato e' silenziosamente sbagliato (nel caso di `features` e' risultato un
  array vuoto invece di un errore, facile da scambiare per "tabella vuota di
  colonne" invece che "connessione sbagliata").
- Un ParseError con marker di merge (`<<<<<<< HEAD`) in un altro modulo
  (`Modules/Activity`) ha temporaneamente rotto il boot di `artisan tinker`
  (Filament `discoverResources()` autoload-a tutte le Resource di tutti i moduli
  abilitati). Il marker e' sparito da solo pochi minuti dopo (altra sessione in
  parallelo lo ha risolto) — coerente con la nota di memoria "i marker di merge
  vivono sul remote / race multi-agente sullo stesso repo": non e' stato un bug
  introdotto da questo batch, ne' e' stato "riparato" da questo batch.

## Dev Agent Record

### Agent Model Used

Claude Sonnet 5

### Completion Notes List

- 2026-09-11: Verificati i 13 `$model` contro le Resource sorelle (gia' presenti,
  corretti, aggiunti da altro batch parallelo — nessuna riscrittura necessaria).
- 2026-09-11: Verificate le colonne reali via `Schema::connection(...)` per tutti
  i model coinvolti; trovati 3 problemi strutturali (schema mismatch
  `OauthClientResource`, colonne fantasma `Permission::display_name`/
  `description`, drift `devices.uuid`) e 2 Table duplicate/dead-code — tutti
  documentati, nessuno modificato senza certezza al 100%.
- 2026-09-11: Applicate 2 migliorie UX additive a basso rischio (vedi File List).
- 2026-09-11: Aperta issue GitHub laraxot/module_user_fila5#90 con tutti i
  findings.
- 2026-09-11: Merge parallelo ha reintrodotto `->searchable()->sortable()` su
  `display_name` (colonna inesistente) in `PermissionsTable.php`; rimossi i due
  modificatori (colonna lasciata visibile), commentato inline con link
  all'issue, e postato un commento di aggiornamento su issue #90.

### File List

- `app/Filament/Resources/ClientResource/Tables/OauthClientsTable.php` (modificato:
  `->sortable()` su `owner_id`, `->searchable()->sortable()` su `owner_type`)
- `app/Filament/Resources/PermissionResource/Tables/PermissionsTable.php`
  (modificato: `->searchable()->sortable()` su `guard_name`)
- `app/Filament/Resources/DeviceResource/Tables/DevicesTable.php` (solo letto/verificato)
- `app/Filament/Resources/FeatureResource/Tables/FeaturesTable.php` (solo letto/verificato)
- `app/Filament/Resources/OauthAccessTokenResource/Tables/OauthAccessTokensTable.php` (solo letto/verificato)
- `app/Filament/Resources/OauthAuthCodeResource/Tables/OauthAuthCodesTable.php` (solo letto/verificato)
- `app/Filament/Resources/OauthClientResource/Tables/ClientsTable.php` (solo letto/verificato, findings segnalati)
- `app/Filament/Resources/OauthClientResource/Tables/OauthClientsTable.php` (solo letto/verificato, dead code segnalato)
- `app/Filament/Resources/OauthPersonalAccessClientResource/Tables/OauthPersonalAccessClientsTable.php` (solo letto/verificato)
- `app/Filament/Resources/OauthRefreshTokenResource/Tables/OauthRefreshTokensTable.php` (solo letto/verificato)
- `app/Filament/Resources/PasswordResetResource/Tables/PasswordResetsTable.php` (solo letto/verificato)
- `app/Filament/Resources/PersonalAccessTokenResource/Tables/OauthAccessTokensTable.php` (solo letto/verificato)
- `app/Filament/Resources/PersonalAccessTokenResource/Tables/PersonalAccessTokensTable.php` (solo letto/verificato, dead code segnalato)
