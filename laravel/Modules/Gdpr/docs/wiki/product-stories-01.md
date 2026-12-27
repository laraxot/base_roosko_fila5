# product-stories-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/bmad/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-10-06
updated: 2026-10-06
qmd: "README"
issues: []
discussions: []
---

# Gdpr bmad docs

This folder contains BMAD method documentation for the Gdpr module.

---

## Fonte: `docs/bmad/completion.md`

---
title: "BMAD completion pack — Gdpr"
type: note
status: draft
updated: 2026-10-26
tags: [docs, gdpr, bmad]
qmd: "bmad completion pack   gdpr gdpr"
---
# BMAD completion pack — Gdpr

This is the owner-local BMAD entry point. Cross-owner contracts are in plans/fixcity-completion-architecture.md; the backlog is in docs/completion-backlog.md.

## Architecture

Boundary: consent, export, deletion and retention.
- Inputs, outputs, authorization, persistence owner, failure behavior and localization must be recorded before implementation.
- Reuse XotBase, Queueable Actions, Folio/Volt, Filament schemas and shared theme components where applicable.
- No new Controller, Service, Bootstrap component, duplicate migration or mixed shortcut without an explicit decision.
- Shared files are serialized; owned files are declared in the story before parallel work.

## Brainstorming

- 5 Whys: identify why the current behavior exists before changing it.
- SCAMPER: reuse, simplify and remove duplicated paths before adding abstractions.
- Reverse brainstorm: list privacy, accessibility, migration, localization and provider failure modes.
- Top question: what user or operator promise does this owner protect?

## Stories

- Primary story map: plans/fixcity-completion-epics.md.
- Owner backlog: ../completion-backlog.md.
- New stories must use plans/stories, include Acceptance Criteria, Testing and Owned File/Module Scope.
- Mark work verified only with live evidence; historical status documents are context, not proof.

## Definition of done

- Intended behavior and caller map are documented.
- Focused test/static/UI evidence is recorded, with blockers explicit.
- Localization, security/privacy and accessibility impact are checked.
- Second Brain/Hindsight receives durable corrections and Graphify is updated after code changes.


---

## Fonte: `docs/bmad/decision-log.md`

---
title: "Decision log — Gdpr"
type: decision-log
module: Gdpr
status: active
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, decision-log, gdpr]
qmd: "decision log gdpr"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
  - ./project-context.md
---

# Decision log — Gdpr

## 2026-10-16 — Kit BMAD owner

- **Decisione:** adottare `docs/bmad-planning.md` + `docs/bmad-brainstorming.md` + `docs/bmad/filament-blueprint.md` come SSoT di planning per questo owner.
- **Perche:** rimuovere stub copiati "Ticket Timeline" non pertinenti; allineare second brain e Filament blueprint allo scopo reale.
- **Track:** `bmad-method`


---

## Fonte: `docs/bmad/filament-blueprint.md`

---
title: "Filament Blueprint — Gdpr"
type: filament-blueprint
status: active
module: Gdpr
created: 2026-10-16
updated: 2026-10-19
tags: [bmad, filament, blueprint, gdpr]
qmd: "filament blueprint gdpr xotbase resource widget"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
---

# Scopo

Contratto Filament del modulo **Gdpr**: chrome BO e/o widget FO senza violare
i confini di dominio.

## Regole non negoziabili

1. Estendere solo `XotBaseResource` / `XotBaseWidget` / basi Xot — mai classi Filament dirette.
2. Nessun `->label()` hardcoded: chiavi in `lang/<locale>/` del modulo.
3. Business logic nelle Actions del modulo, non nei form hooks grassi.
4. FO: widget montati esplicitamente; non abusare `discoverWidgets` per chrome.

## Resource / widget

- `ConsentResource`
- `TreatmentResource`
- `Filament\Widgets\Auth\RegisterWidget` — form pubblico di registrazione. Lo monta
  il tema (`components/pages/auth-register.blade.php`), non una pagina meetup del modulo User.
  I consensi si vedono solo se la spunta è visibile: il vestito Sixteen usa il checkbox nativo,
  perché Flowbite fuori da Design Comuni la disegnava bianca su bianco.
  Vedi [register-ux-audit.md](../../../../Themes/Sixteen/docs/auth/register-ux-audit.md).

## Form / Table / Infolist

Preferire triad schema dedicati (`*Form`, `*Table`, `*Infolist`) quando la Resource
cresce oltre pochi campi. Enum tipizzati al posto di option array.

## Policy e tenant

Ogni query Filament rispetta tenant + policy del modello owner. Nessun elenco
cross-tenant per comodita admin.

## Related

- Planning: [bmad-planning.md](domain-05.md#bmad-planning-225477bf64)
- Brainstorming: [bmad-brainstorming.md](domain-05.md#bmad-brainstorming-e796c49dcf)


---

## Fonte: `docs/bmad/livewire-inventory.md`

---
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire inventory"
issues: []
discussions: []
title: "Inventario Http/Livewire → Filament widget — Gdpr"
type: inventory
module: Gdpr
status: approved
track: campaign
related:
  - ./livewire-widget-architecture.md
  - ./livewire-widget-project-context.md
  - ./livewire-widget-decision-log.md
  - ./livewire-widget-epics.md
  - ../stories/12.1.gdpr-owns-legal-pages.story.md
  - ../../../User/docs/bmad/livewire-inventory.md
---

# Inventario: Livewire HTTP → Filament — modulo Gdpr

**Solo documentazione. Nessun PHP toccato in questo audit.**

Questo file è la SSoT del modulo Gdpr per la campagna di conversione Livewire → Filament widget. Formato e metodo sono ripresi da [Modules/Cms/docs/bmad/livewire-inventory.md](../../../Cms/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-inventory-2296922195) e [Modules/User/docs/bmad/livewire-inventory.md](../../../User/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-inventory-2296922195).

## Metodo (codice, non assunzione)

```bash
find Modules/Gdpr/app/Http/Livewire Modules/Gdpr/app/Livewire -type f -name '*.php'
find Modules/Gdpr -iname '*livewire*' -not -path '*/vendor/*'
find Modules/Gdpr -path '*/vendor/*' -prune -o -name '*.php' -print | xargs grep -l 'extends.*\(Component\|Livewire\)'
grep -rn "@livewire" Modules/Gdpr/resources/views
grep -rln "<livewire:" Modules/Gdpr/resources/views
find Modules/Gdpr/app/Filament/Widgets -type f
ls Modules/Gdpr/resources/views/pages
grep -rn 'terms.of.service\|TermsOfService' Modules/Gdpr Modules/User/app/Providers/Filament/AdminPanelProvider.php
```

## Classi Livewire trovate: zero

`Modules/Gdpr/app/Http/Livewire/` esiste ma contiene solo `_components.json` con contenuto `[]` (array vuoto: nessun componente registrato). `Modules/Gdpr/app/Livewire/` non esiste. Il grep `extends.*(Component|Livewire)` su tutti i `.php` del modulo non restituisce nessun file. **Il modulo Gdpr non possiede oggi alcun componente Livewire.**

## La nota "moved into Gdpr" nel provider User NON è implementata

`Modules/User/app/Providers/Filament/AdminPanelProvider.php:34-39` contiene un blocco commentato:

```php
/*-- moved into Gdpr
 * FilamentView::registerRenderHook(
 * PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
 * fn (): string => Blade::render('@livewire(\'terms-of-service\')'),
 * );
 */
```

La verifica mostra che lo spostamento **non è mai avvenuto**:

- Il componente `terms-of-service` vive ancora in User: `Modules/User/app/Http/Livewire/TermsOfService.php` (e il gemello `PrivacyPolicy.php` nella stessa cartella).
- Esistono già i widget sostitutivi in User: `Modules/User/app/Filament/Widgets/TermsOfServiceWidget.php:13-15` ("Sostituisce il vecchio Livewire `Modules\User\Http\Livewire\TermsOfService`") e `Modules/User/app/Filament/Widgets/PrivacyPolicyWidget.php:16-18` (analogo per privacy).
- Il provider Gdpr non registra alcun hook legal: `Modules/Gdpr/app/Providers/Filament/AdminPanelProvider.php` (30 righe) contiene solo `FilamentAsset::register` del CSS cookie-consent (righe 20-26) e `return $panel` (riga 28). Nessun render hook, nessun widget esplicito.

Conclusione: Gdpr non ha "ereditato" `terms-of-service`; l'ownership delle pagine legal resta formalmente in User (componente HTTP orfano + widget gemello già esistente). La decisione BMAD corretta è quella già tracciata: le pagine legal appartengono concettualmente a Gdpr come **pagine/viste**, mai come widget dashboard — vedi story [12.1](../stories/12.1.gdpr-owns-legal-pages.story.md) e il blocco User (Epic 10.4) per il ritiro dell'HTTP.

## Widget Filament esistenti nel modulo: 2 (auth/registration)

`find Modules/Gdpr/app/Filament/Widgets -type f` restituisce due file, entrambi in `Auth/`:

| Widget | File | Estende | Righe | Note |
|---|---|---|---|---|
| `Filament\Widgets\Auth\RegisterWidget` | `app/Filament/Widgets/Auth/RegisterWidget.php` | `XotBaseWidget` (riga 27) | 122 | Form di registrazione GDPR-compliant: proprietà pubbliche validabili (`privacy_accepted`, `terms_accepted`, `marketing_consent`, `first_name`, `email`, `password`…) righe 29-54; `canView() = ! Auth::check()` righe 56-59; `getView()` → `'filament.widgets.auth.register'` righe 61-64 (nome vista **senza** prefisso `gdpr::`, risolta da tema/app); `submit()` righe 72-106 valida consensi (`ValidateGdprConsentAction`) e crea l'utente in transazione `DB::connection('user')` |
| `Filament\Widgets\Auth\GdprConsentForm` | `app/Filament/Widgets/Auth/GdprConsentForm.php` | `XotBaseSchemaWidget` (riga 27) | 122 | Stessa superficie pubblica di `RegisterWidget` (consensi + campi), `canView() = ! Auth::check()` righe 56-59; variante schema-based dello stesso form |

Entrambi sono **già** Filament widget (cioè componenti Livewire nel senso Filament del termine): non sono candidati di conversione, sono l'approdo già avvenuto. Sono auto-scoperti nel panel `gdpr::admin` dal `discoverWidgets` di `Modules/Xot/app/Providers/Filament/XotBasePanelProvider.php:134-137`, ma `canView()` li rende invisibili sulla dashboard autenticata (mostrano solo a guest).

## Verifica del montaggio: zero hit in produzione

| Meccanismo | Dove si cerca | Esito |
|---|---|---|
| `@livewire(...)` / `<livewire:` nelle viste del modulo | `grep -rn "@livewire" Modules/Gdpr/resources/views` e `grep -rln "<livewire:"` | Zero hit in entrambi i casi |
| Riferimenti ai due widget fuori dai test | `grep -rn 'RegisterWidget\|GdprConsentForm'` | I test Livewire restano in `Modules/Gdpr/tests/Feature/Auth/`. In produzione `RegisterWidget` è montato da `Themes/Sixteen/resources/views/components/pages/auth-register.blade.php` |
| Pagina pubblica register | `Themes/Sixteen/resources/views/components/pages/auth-register.blade.php` | Monta `RegisterWidget`. Il JSON tenant `pages/auth/auth.register.json` è il blocco CMS dello slug `auth.register`. La pagina Folio User non monta più `UserForm` (classe inesistente). |
| Render hook nel chrome Filament | Lettura integrale di `Modules/Gdpr/app/Providers/Filament/AdminPanelProvider.php` | Nessun hook (solo asset CSS, righe 20-26) |
| Rotta esplicita | `Modules/Gdpr/routes/web.php` (7 righe), `routes/api.php` (7 righe) | Entrambi solo commenti, nessuna rotta |
| Pagina Folio/Volt del modulo | `ls Modules/Gdpr/resources/views/pages` | Cartella assente: nessuna rotta Folio contribuita da Gdpr |

## Classificazione

| Classe | Alias/hook | Gemello widget | Cluster | Nota |
|---|---|---|---|---|
| — | — | — | — | Nessuna classe `Http\Livewire` nel modulo: niente da classificare |

I due widget `Auth/` non entrano nella classificazione A/B/C perché **non sono componenti HTTP da convertire**: sono già Filament widget.

**Cluster A: zero candidati.** Nessun componente Livewire HTTP di Gdpr è montato nel chrome di un panel (e non esiste alcun componente HTTP).

**Cluster B: zero candidati.** Non c'è nessun HTTP orfano con gemello widget da ritirare *in questo modulo* (il caso `TermsOfService`/`PrivacyPolicy` riguarda User, non Gdpr).

**Cluster C: zero componenti.** Niente pagine a tutto schermo da escludere.

## Verdetto

Nessuna story di conversione widget in Gdpr: zero candidati reali nei Cluster A/B/C. Resta valida la story di ownership [12.1](../stories/12.1.gdpr-owns-legal-pages.story.md) (legal pages di pertinenza Gdpr come pagine, non widget) e la dipendenza dal ritiro dei componenti HTTP in User (Epic 10.4). Il riferimento stantio a `Gdpr\...\UserForm` nella pagina Folio register è documentato qui come fatto verificato, non come story.

## Riferimenti correlati (non SSoT, coerenti col verdetto)

- [livewire-widget-architecture.md](./livewire-widget-architecture.md)
- [livewire-widget-brainstorming.md](./livewire-widget-brainstorming.md)
- [livewire-widget-decision-log.md](./livewire-widget-decision-log.md)
- [livewire-widget-epics.md](./livewire-widget-epics.md)
- [livewire-widget-prd.md](product-stories-01.md)
- [livewire-widget-product-brief.md](./livewire-widget-product-brief.md)
- [livewire-widget-project-context.md](./livewire-widget-project-context.md)
- [livewire-widget-tech-spec.md](./livewire-widget-tech-spec.md)
- [livewire-widget-ux.md](./livewire-widget-ux.md)

## Successo

- [x] Inventario completo del modulo (0 classi `Http\Livewire`, verificato con find + grep)
- [x] Verifica montaggio in tutto il repo (provider, blade, rotte, Folio, test)
- [x] Nota "moved into Gdpr" del provider User verificata e smentita con citazioni file:riga
- [x] 2 widget Filament auth documentati (scoperti, `canView` guest-only, montati solo nei test)
- [x] Nessuna story di conversione creata (zero candidati reali)


---

## Fonte: `docs/bmad/livewire-widget-prd.md`

---
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget prd"
issues: []
discussions: []
title: "PRD — Gdpr legal da User"
type: prd
module: Gdpr
related:
  - ./livewire-inventory.md
status: draft
---

# PRD Gdpr

### FR-D001 [MUST] Privacy/Terms non rinascono come widget dashboard.
### FR-D002 [SHOULD] Se User 10.4 cancella HTTP, Gdpr ha già (o riceve) le route/viste legal.
### FR-D003 [MUST] `RegisterWidget` / `GdprConsentForm` restano widget, non HTTP.

Il form pubblico monta `RegisterWidget` da `Themes/Sixteen/resources/views/components/pages/auth-register.blade.php`. Vedi [livewire-inventory.md](product-stories-01.md).


---

## Fonte: `docs/bmad/plans/completion-plan.md`

# Piano di completamento — Gdpr

## Scopo
Gestire consenso, revoca, preferenze e tracciabilità necessari alla protezione dei dati personali.

## Piano BMAD

1. Mappare consenso, prove, revoca, policy e punti di integrazione con User e Cms.
2. Garantire che ogni decisione sia auditabile, minimizzata e non aggirabile dall'interfaccia.
3. Verificare Actions, contratti, Data, eventi e test di confine.
4. Completare `SettingPage` e `GdprConfigData` senza campi ipotetici o credenziali.
5. Eseguire gate di qualità e documentare i rischi residui di conformità.

## Criteri di accettazione
Consensi e revoche sono distinguibili, temporalmente tracciabili, verificabili nei test e non espongono dati oltre lo scopo.



---

## Fonte: `docs/bmad/stories/gdpr.001-foundation.story.md`

---
title: "Gdpr — Fondazione BMAD + PHPStan zero"
id: "gdpr.001-foundation"
module: Gdpr
type: story
status: todo
priority: high
created: 2026-11-04
---

# Gdpr.001 — Fondazione BMAD

## Contesto

Il modulo Gdpr ha molti test feature (RegistrationTest, GdprBusinessLogicTest,
RegisterPageFeatureTest, RegisterWidgetTest, ecc.) ma zero stories BMAD.
Esiste documentazione in `docs/` ma non organizzata secondo il pattern BMAD.

## Obiettivo

Formalizzare le stories BMAD per il modulo Gdpr.

## Acceptance criteria

- [ ] PHPStan zero errori su `Modules/Gdpr`
- [ ] `docs/bmad/prd.md` creato con requisiti GDPR compliance
- [ ] Coverage Pest ≥ 70%
- [ ] Tutti i test esistenti passano green
- [ ] Wiki aggiornata con schema consensi

## Note tecniche

- Modulo gestisce registrazione utente con consensi GDPR
- Non duplicare scope User per autenticazione
- Consent data va in `Datas/ConsentData.php` (spatie/laravel-data)


---

## Fonte: `docs/bmad/stories/gdpr.002-consent-export.story.md`

---
title: "Gdpr — Gestione consensi + export dati + right-to-forget"
id: "gdpr.002-consent-export"
module: Gdpr
type: story
status: todo
priority: high
created: 2026-11-04
---

# Gdpr.002 — Consensi, export dati, cancellazione

## Contesto

Il modulo Gdpr gestisce la registrazione con consensi ma non ha implementato
l'export dati personali (richiesto da GDPR Art. 20) né la cancellazione account
(Art. 17 - right to erasure).

## Obiettivo

Implementare export dati personali e cancellazione account nel rispetto GDPR.

## Acceptance criteria

- [ ] `ExportUserDataAction` che raccoglie tutti i dati dell'utente (User, Trade, Activity)
- [ ] Export in formato JSON scaricabile dall'utente
- [ ] `DeleteUserAccountAction` che anonimizza i dati personali (non cancella i log)
- [ ] `ConsentRecord` model che traccia chi ha dato quale consenso e quando
- [ ] `RevokeConsentAction` per revoca singolo consenso
- [ ] Tutti i dati personali nei log sono hashed/anonymized
- [ ] PHPStan zero errori su tutti i file nuovi
- [ ] Test Pest per export e cancellazione

## Note tecniche

- Usa `spatie/laravel-personal-data-export` già installato nel progetto
- `DeleteUserAccountAction` usa anonimizzazione, non cancellazione fisica
- `ConsentRecord` usa `spatie/laravel-activitylog` per immutabilità


---

## Fonte: `docs/bmad/stories/gdpr.003-filament-panel.story.md`

---
title: "Gdpr — Filament panel: gestione consensi e audit"
id: "gdpr.003-filament-panel"
module: Gdpr
type: story
status: todo
priority: medium
created: 2026-11-04
---

# Gdpr.003 — Filament Panel Gdpr

## Filament Blueprint

```
AdminPanelProvider (app/Providers/Filament/AdminPanelProvider.php)
│
├── Resources
│   ├── ConsentTypeResource       → tipi di consenso (cookie, marketing, ecc.)
│   └── UserConsentLogResource    → storico consensi per utente (read-only)
│
└── Pages
    ├── DataExportRequestPage     → richiesta export dati personali
    └── DataRetentionSettingsPage → policy retention per tipo di dato
```

## Acceptance criteria

- [ ] `AdminPanelProvider` creato con `$name = 'Gdpr'`
- [ ] `ConsentTypeResource` con CRUD per tipi di consenso
- [ ] `UserConsentLogResource` read-only con filtri per utente/data/tipo
- [ ] `DataExportRequestPage` per richiedere export (triggera `ExportUserDataAction`)
- [ ] Tutte le classi Filament estendono XotBase*
- [ ] PHPStan zero errori sul pannello
- [ ] Test Pest per almeno 2 pagine

## Note tecniche

- Nessun dato personale in chiaro nell'interfaccia admin
- Export dati disponibile solo all'utente interessato (non all'admin)
- Log consensi immutabili: solo append, mai delete


---

## Fonte: `docs/roadmap/00-index.md`

---
title: "00 Index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "00 Index"
issues: []
discussions: []
---

# Roadmap Index - Gdpr

## Scope

Questo piano copre il module **Gdpr** e le sue integrazioni principali.

## Files

- [Current State](domain-05.md#01-current-state-811aadb00c)
- [Goals](domain-05.md#02-goals-7e5101f2fd)
- [Workstreams](domain-05.md#03-workstreams-054ff2df00)
- [Milestones](domain-05.md#04-milestones-43de9a6aa3)
- [Risks](05-risks.md)

## Note operative

- Tenere il piano aggiornato con cambiamenti architetturali.
- Inserire date reali e owner quando disponibili.

---

## Fonte: `docs/roadmap/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

# Gdpr Module Roadmap

> "GDPR compliance system for the Laraxot ecosystem with data protection, consent management, and privacy features."

## 🎯 Vision

Provide a **complete GDPR compliance** toolkit that includes:

- ✅ Data protection measures
- ✅ Consent management
- ✅ Right to be forgotten
- ✅ Data export tools
- ✅ Privacy policies
- ✅ Cookie management

## 📊 Current Status

### Overall Progress: 65% Complete

| Category | Status | Progress |
|----------|--------|----------|
| Data Protection | ✅ Complete | 100% |
| Consent Management | 🔄 In Progress | 70% |
| Right to be Forgotten | ✅ Complete | 100% |
| Data Export | 🔄 In Progress | 60% |
| Privacy Policies | 🔄 In Progress | 50% |
| Cookie Management | 🔄 In Progress | 40% |

## 🏗️ Key Features

### 1. Data Protection
- Data encryption
- Data masking
- Access controls
- Audit logging
- Data retention

### 2. Consent Management
- Consent collection
- Consent tracking
- Consent withdrawal
- Consent preferences
- Consent analytics

### 3. Right to be Forgotten
- Data deletion
- Account deletion
- Data anonymization
- Confirmation process
- Deletion logging

### 4. Data Export
- User data export
- Data portability
- Multiple formats
- Export scheduling
- Export analytics

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []


---

## Fonte: `docs/roadmap/index.md`

---
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
---

# Roadmap Index - Gdpr

## Scope

Questo piano copre il module **Gdpr** e le sue integrazioni principali.

## Files

- [Current State](current-state.md)
- [Goals](goals.md)
- [Workstreams](workstreams.md)
- [Milestones](milestones.md)
- [Risks](05-risks.md)

## Note operative

- Tenere il piano aggiornato con cambiamenti architetturali.
- Inserire date reali e owner quando disponibili.

---

## Fonte: `docs/stories/0001-gdpr-phpstan-fix.story.md`

---
updated: 2026-09-26
qmd: "01.Gdpr phpstan fix.story"
issues: []
discussions: []
id: gdpr-phpstan-l10-fix
slug: gdpr-phpstan-l10-fix
title: "Gdpr module — PHPStan level max fix (mixed cast + array_diff typing)"
type: story
module: Gdpr
scope: [module:Gdpr, project:base_workorder_fila5]
status: done
priority: High
created: 2026-09-06
tags: [phpstan, gdpr, level-max, mixed, type-safety]
---

# Gdpr — PHPStan level max fix

Riferimenti correlati: `Modules/Gdpr/docs/stories/phpstan-Gdpr-fix.md`,
`Modules/Gdpr/docs/stories/0007-gdpr-mixed-type-reduction.story.md`,
`Modules/Xot/docs/stories/18.12.gdpr-phpstan-l10-fix.story.md` (story precedente
piazzata per errore in Xot da uno swarm precedente; questa story nel modulo owner
la sostituisce/aggiorna, non la cancella).

## Problema

Baseline (`./vendor/bin/phpstan analyse Modules/Gdpr --memory-limit=-1`, cache pulita):
**4 errori**:

1. `app/Models/Traits/HasGdpr.php:66,81,169` — `Cannot cast mixed to string`
   (`cast.string`): `(string) $this->getKey()` — `Model::getKey()` è tipizzato
   `@return mixed` in Eloquent; il cast diretto a stringa è genuinamente non
   sicuro (una chiave primaria composita/oggetto romperebbe la cache key senza
   errore visibile).
2. `tests/PestHelpers.php:24` — `ignore.unmatchedLine (non-ignorable)`: un
   `@phpstan-ignore-next-line` residuo su `$test = test();` non copriva più
   nessun errore reale (falso positivo storico, ormai risolto dagli stub Pest).

Durante il fix, la rimozione di un `@var` illegittimo (vietato dalle regole
PHPStan del progetto: "Do not use assert() or inline @var PHPDoc tag to
override PHPStan's inferred type") ha fatto emergere un **quinto errore reale
preesistente e mascherato**:

3. `app/Models/Traits/HasGdpr.php` (`getMissingRequiredConsents()`) —
   `array_diff()` riceveva `array<mixed>` da
   `$this->activeConsents()->pluck('type')->toArray()` dietro un `@var
   array<string>` che nascondeva il tipo reale inferito da PHPStan
   (`argument.type`).

## Solution

- Introdotti due metodi `protected` riutilizzabili in `HasGdpr`:
  - `gdprKeyAsString(): string` — narrowing esplicito di `getKey()` (mixed) a
    `string|int` via `match(true)`, con `RuntimeException` per tipi di chiave
    non supportati (nessun cast silenzioso, nessun `@phpstan-ignore`).
  - `gdprConsentCacheKey(string $type): string` — costruisce la cache key
    riusando `gdprKeyAsString()`, eliminando la duplicazione presente in 3
    punti (`hasGivenConsent`, `hasGivenConsentWithoutCache`,
    `clearConsentCache`).
- `getMissingRequiredConsents()`: sostituito l'`@var` illegittimo con un
  `foreach` + `is_string()` che filtra realmente i valori non stringa
  restituiti da `pluck('type')`, invece di dichiarare per decreto un tipo che
  PHPStan non poteva verificare.
- `tests/PestHelpers.php`: rimosso il commento `@phpstan-ignore-next-line`
  morto su `gdprTest()` (riga 23); il secondo ignore (su
  `HigherOrderTapProxy`) resta, verificato ancora necessario.
- `phpunit.xml`: `bootstrap="vendor/autoload.php"` era rotto (il modulo non ha
  un proprio `vendor/` in questo monorepo) — corretto in
  `bootstrap="../../vendor/autoload.php"`, allineato al pattern già usato da
  Notify/Xot/UI/Lang/Tenant. Senza questo fix `./vendor/bin/pest -c
  Modules/Gdpr/phpunit.xml` non parte affatto ("Cannot open bootstrap
  script").
- Aggiunti test unitari in `tests/Unit/Traits/HasGdprTraitTest.php` che
  esercitano via Reflection i due nuovi metodi (`gdprConsentCacheKey` con id
  stringa e id intero, `gdprKeyAsString` con tipo di chiave non supportato →
  `RuntimeException`), senza toccare il DB (i metodi leggono solo l'attributo
  `id` in memoria sulla fixture `HasGdprDummy`).

Nessuna modifica a `phpstan.neon` (di proprietà utente, non toccato). Nessun
nuovo `@phpstan-ignore`.

## Acceptance criteria

- [x] `./vendor/bin/phpstan analyse Modules/Gdpr --memory-limit=-1` → 0 errori
      (baseline: 4, poi 5 emerso dal fix del punto 3, chiuso a 0).
- [x] Nessun `mixed` cast silenzioso introdotto; tipi narrowed con verifiche
      reali (`is_string`/`is_int`) o eccezioni esplicite.
- [x] `./tools/phpmd.sh Modules/Gdpr/app/Models/Traits/HasGdpr.php text
      phpmd.xml` → 0 issue (incluso il `MissingImport` emerso durante lo
      sviluppo, risolto importando `RuntimeException`).
- [x] Pest: nuovi test aggiunti per i metodi introdotti; coverage del trait
      non diminuita (vedi `docs/coverage.md`).
- [x] Git sync sul remote reale del modulo (`laraxot`), senza force-push.

## Note per chi riprende questa story

- Il modulo condivide `tests/Pest.php` root del monorepo, che fa `glob()` su
  `Modules/*/tests/Pest.php` e (indirettamente, via bootstrap) su tutti i
  `PestHelpers.php` degli altri moduli: un altro modulo con un file PHP rotto
  a metà edit blocca *tutti* i Pest run, incluso quello scoped a Gdpr. Non è
  un bug di questa story; se càpita, verificare con `php -l
  Modules/*/tests/Pest.php Modules/*/tests/PestHelpers.php` e ritentare.


---

## Fonte: `docs/stories/0003-xotbaseresourcetable-model-audit-gdpr-batch.story.md`

---
tags: [documentation]
qmd: "xotbaseresourcetable model audit gdpr batch.story"
issues: []
discussions: []
title: "XotBaseResourceTable $model audit — Gdpr batch"
type: story
module: Gdpr
epic: null
story_id: null
slug: xotbaseresourcetable-model-audit-gdpr-batch
status: done
created: '2026-09-11'
updated: '2026-09-11'
repository: "https://github.com/laraxot/module_gdpr_fila5.git"
github_issue: null
github_discussion: null
estimated_effort: "1 batch (6 file)"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "app/Filament/Clusters/Profile/Resources/ConsentResource/Tables/ConsentsTable.php"
  - "app/Filament/Clusters/Profile/Resources/ProfileResource/Tables/ProfilesTable.php"
  - "app/Filament/Resources/ConsentResource/Tables/ConsentsTable.php"
  - "app/Filament/Resources/EventResource/Tables/EventsTable.php"
  - "app/Filament/Resources/ProfileResource/Tables/ProfilesTable.php"
  - "app/Filament/Resources/TreatmentResource/Tables/TreatmentsTable.php"
related:
  - "../../../Xot/docs/stories/xotbaseresourcetable-model-property-and-column-audit.story.md"
---

# Story: XotBaseResourceTable $model audit — Gdpr batch

**Owner cross-modulo**: [`Modules/Xot/docs/stories/xotbaseresourcetable-model-property-and-column-audit.story.md`](../../../Xot/docs/stories/xotbaseresourcetable-model-property-and-column-audit.story.md)
— story "ombrello" che governa l'audit sulle 99 classi `*Table extends XotBaseResourceTable` in 15
moduli (fase 1 = `$model` esplicito, fase 2 = audit colonne, fase 3 = redesign UX per modulo, backlog).
Questa story documenta l'esecuzione del batch **Gdpr** (fase 1 + fase 2 + una porzione di fase 3, a basso
rischio) senza duplicare l'owner: nessuna modifica al file owned dall'umbrella
(`Modules/Xot/app/Filament/Resources/Tables/XotBaseResourceTable.php`).

**Fase BMAD**: Qualita del codice (contratto esplicito `$model` su `XotBaseResourceTable`) + verifica
schema + micro-miglioria UX tabelle. Nessuna modifica di logica applicativa, nessuna migrazione DB
eseguita.

**Contesto**: audit trasversale al monorepo per aggiungere `protected static string $model = X::class;` a
ogni classe `*Table extends XotBaseResourceTable` (oggi il contratto e' implicito), verificare le chiavi
di `getTableColumns()` contro lo schema DB reale, e applicare migliorie UX additive a basso rischio.
Batch assegnato: modulo `Gdpr`, 6 file.

**Race multi-agente osservata**: all'avvio di questo batch i 6 file risultavano gia' modificati
(working tree) con `$model` aggiunto ma non committati, senza `.lock` attivo. Durante l'esecuzione un
altro agente (stesso autore Git, sessione parallela) ha committato quelle stesse modifiche
(`179fe4f feat(tables): aggiunge $model esplicito...`, riferisce la story owner sopra) includendo anche
`phone`/`type` `->sortable()` su `Clusters/Profile/.../ProfilesTable.php` — identiche, per costruzione,
alle migliorie decise indipendentemente in questo batch per la copia gemella in `Resources/`. Nessun
conflitto: il commit altrui e' stato riletto con `git show` prima di proseguire, invece di sovrascriverlo
alla cieca ([[multi-agent-same-repo-race]]).

## File in scope

- `app/Filament/Clusters/Profile/Resources/ConsentResource/Tables/ConsentsTable.php`
- `app/Filament/Clusters/Profile/Resources/ProfileResource/Tables/ProfilesTable.php`
- `app/Filament/Resources/ConsentResource/Tables/ConsentsTable.php`
- `app/Filament/Resources/EventResource/Tables/EventsTable.php`
- `app/Filament/Resources/ProfileResource/Tables/ProfilesTable.php`
- `app/Filament/Resources/TreatmentResource/Tables/TreatmentsTable.php`

## Task 1 — `protected static string $model`

Gia' presente su tutti e 6 i file al momento in cui questa sessione ha iniziato il batch (nessun file
`.lock` trovato, working tree con le 6 modifiche non committate — probabilmente un passaggio precedente
dello stesso audit). Verificato per ciascuno contro la Resource sorella autorevole (stessa cartella, senza
`/Tables/`), che dichiara `protected static ?string $model = X::class;` esplicito:

| Table file | Model dichiarato | Resource sorella (autorevole) | Match |
|---|---|---|---|
| Clusters/Profile/.../ConsentResource/Tables/ConsentsTable.php | `Modules\Gdpr\Models\Consent` | `app/Filament/Clusters/Profile/Resources/ConsentResource.php:16` | si |
| Clusters/Profile/.../ProfileResource/Tables/ProfilesTable.php | `Modules\Gdpr\Models\Profile` | `app/Filament/Clusters/Profile/Resources/ProfileResource.php:16` | si |
| Resources/ConsentResource/Tables/ConsentsTable.php | `Modules\Gdpr\Models\Consent` | `app/Filament/Resources/ConsentResource.php:18` | si |
| Resources/EventResource/Tables/EventsTable.php | `Modules\Gdpr\Models\Event` | `app/Filament/Resources/EventResource.php:18` | si |
| Resources/ProfileResource/Tables/ProfilesTable.php | `Modules\Gdpr\Models\Profile` | `app/Filament/Resources/ProfileResource.php:17` | si |
| Resources/TreatmentResource/Tables/TreatmentsTable.php | `Modules\Gdpr\Models\Treatment` | `app/Filament/Resources/TreatmentResource.php:18` | si |

Nessuna divergenza trovata: nessun caso di nome-file-non-affidabile (niente Activitys/Activities-style
ambiguita' in questo modulo).

## Task 2 — verifica `getTableColumns()` contro schema reale

Verifica con `php artisan tinker` (sola lettura: `Schema::connection($conn)->getColumnListing($table)` +
`SHOW TABLES`), connessione usata dai model Gdpr: `gdpr` → database fisico `quaeris_data`.

### Consent (entrambe le copie, contenuto identico) — tabella `consents`, connessione `gdpr`

Colonne reali: `id, treatment_id, subject_id, user_type, user_id, type, accepted_at, ip_address,
user_agent, created_at, updated_at, updated_by, created_by, deleted_at, deleted_by, metadata, revoked_at,
revoked_ip_address`.

- `treatment.name` — relazione (punto nel nome), saltata come da istruzioni.
- `subject_id`, `accepted_at`, `revoked_at`, `id`, `created_at`, `updated_at` — tutte presenti. **OK,
  nessuna colonna sospetta.**

### Profile (entrambe le copie, contenuto identico) — tabella `profiles`, connessione `gdpr`

Colonne reali nel DB `quaeris_data` interrogato: `id, post_type, bio, created_at, updated_at, created_by,
updated_by, deleted_by, first_name, surname, email, phone, address, user_id, last_name, tax_code,
vat_number, deleted_at, uuid`.

- `first_name`, `last_name`, `email`, `phone`, `id`, `created_at`, `updated_at` — presenti. OK.
- `is_active` e `type` — **non presenti nell'elenco colonne di questo DB locale**, MA verificate come
  colonne legittime dello schema canonico: definite in modo consistente in 6 migration del modulo `User`
  (`Modules/User/database/migrations/{2022_01_01_000000,2026_01_01_000000,2026_03_12_172000,
  2026_04_20_173500,2026_04_28_120000,2026_09_01_150108}_create_profiles_table.php`, tutte con
  `$table->string('type')->index()->nullable();` e `$table->boolean('is_active')->default(true);`), e
  presenti nel cast di `Modules\User\Models\BaseProfile::casts()` (`'is_active' => 'boolean'`) da cui
  `Modules\Gdpr\Models\Profile` eredita. Conclusione: **non e' un campo rinominato/rimosso**, e' il
  database locale `quaeris_data` (connessione `gdpr`) che non ha ancora applicato le migration piu'
  recenti del modulo `User` per la tabella `profiles`. Non rimosso (nessuna certezza al 100% richiesta
  dalle istruzioni, anzi evidenza opposta: la colonna e' attesa). Nessuna azione sul codice; segnalazione
  per chi gestisce l'ambiente/i seed di `quaeris_data`. **Non e' stato eseguito alcun comando di
  migrazione**, come da vincolo del task.

### Treatment — tabella `treatments`, connessione `gdpr`

Colonne reali: `id, active, required, name, description, documentVersion, documentUrl, weight, created_at,
updated_at, updated_by, created_by, deleted_at, deleted_by`.

- `name`, `active`, `required`, `documentVersion`, `documentUrl`, `weight`, `created_at`, `updated_at` —
  tutte presenti. **OK, nessuna colonna sospetta.**

### Event — tabella attesa `gdpr_events`, connessione `gdpr`

`Schema::connection('gdpr')->hasTable('gdpr_events')` → `no`. La tabella non esiste nel DB locale
`quaeris_data`, nonostante la migration `database/migrations/2024_01_01_000001_create_gdpr_events_table.php`
sia presente nel modulo (probabile ambiente locale non completamente migrato — non e' stato lanciato
alcun comando di migrazione per verificarlo/risolverlo, come da vincolo). Verifica fatta contro le colonne
**definite nella migration** invece che via `Schema::getColumnListing` (impossibile a tabella assente):
`id, treatment_id, consent_id, subject_id, ip, action, payload` + timestamps/soft-delete standard
(`created_at, updated_at, created_by, updated_by, deleted_at, deleted_by`).

- `action`, `subject_id`, `created_at`, `consent_id`, `treatment_id`, `id`, `updated_at` — tutte presenti
  nella definizione di migration. **OK, nessuna colonna sospetta** (limite: verifica contro la
  definizione di migration, non contro uno schema DB realmente applicato, perche' la tabella non esiste
  in questo ambiente).

## Task 3 — migliorie UX additive applicate

Criterio: solo dove il tipo di colonna lo giustifica chiaramente e il rischio e' minimo; nessuna colonna
rimossa; nessuna nuova classe Column condivisa creata (rischio di collisione con altri batch paralleli su
`Modules/UI/app/Filament/Tables/Columns/PersonColumn.php` — riutilizzabile in un giro successivo se si
decide di aggregare `first_name`/`last_name`/`email` di `ProfilesTable` in un'unica colonna "Person",
non fatto qui per restare a basso rischio).

- `app/Filament/Clusters/Profile/Resources/ProfileResource/Tables/ProfilesTable.php` e
  `app/Filament/Resources/ProfileResource/Tables/ProfilesTable.php` (stesso contenuto):
  - `phone`: aggiunto `->sortable()` (mancava, testo semplice ovviamente ordinabile, pattern gia' usato
    per `first_name`/`last_name`/`email` nello stesso file).
  - `type`: aggiunto `->sortable()` (stesso motivo; nessun cast enum reale trovato su `Profile`/
    `BaseProfile` per giustificare `->badge()`, quindi non aggiunto per non supporre semantica non
    verificata).
- `app/Filament/Resources/TreatmentResource/Tables/TreatmentsTable.php`:
  - `documentVersion`: aggiunto `->sortable()` (testo semplice, mancava, pattern gia' usato su `name`).
  - `documentUrl`: aggiunto `->url(fn (Treatment $record): ?string => $record->documentUrl)
    ->openUrlInNewTab()` — colonna semanticamente un URL (schema.org `url`), ora cliccabile invece di solo
    testo copiabile; additivo, non tocca il dato, Filament non renderizza il link se il valore e' vuoto.

Nessuna modifica a `ConsentsTable.php` (entrambe le copie) ed `EventsTable.php`: gia' saturi di
`searchable()`/`sortable()`/`dateTime()`/`badge()` dove pertinente, nessun gap individuato senza
supporre semantica non verificata.

## Verifica

- `php -l` su tutti e 3 i file effettivamente modificati (i restanti 3 non sono stati toccati in questo
  turno oltre al gia' presente `$model`): OK, nessun errore di sintassi.
- `vendor/bin/phpstan analyse` sui 6 file del batch (dalla dir `laravel`): **`[OK] No errors`**.

## Dev Agent Record

### Completion Notes List

- 2026-09-11: audit Task 1 (verificato, gia' presente), Task 2 (verificato via tinker/migration, nessuna
  colonna rimossa, 2 osservazioni documentate su ambiente `quaeris_data` disallineato), Task 3 (4 edit
  additive in 2 file), PHPStan pulito, commit+push sul repo separato del modulo `Gdpr` (remote `laraxot`).

### File List

- `app/Filament/Clusters/Profile/Resources/ConsentResource/Tables/ConsentsTable.php` (solo `$model`, gia'
  presente, non toccato in questo turno)
- `app/Filament/Clusters/Profile/Resources/ProfileResource/Tables/ProfilesTable.php` (`$model` gia'
  presente + `phone`/`type` sortable)
- `app/Filament/Resources/ConsentResource/Tables/ConsentsTable.php` (solo `$model`, gia' presente, non
  toccato in questo turno)
- `app/Filament/Resources/EventResource/Tables/EventsTable.php` (solo `$model`, gia' presente, non
  toccato in questo turno)
- `app/Filament/Resources/ProfileResource/Tables/ProfilesTable.php` (`$model` gia' presente +
  `phone`/`type` sortable)
- `app/Filament/Resources/TreatmentResource/Tables/TreatmentsTable.php` (`$model` gia' presente +
  `documentVersion` sortable + `documentUrl` cliccabile)

## Perche' niente `github_issue`/`epic`/`story_id`

Batch di audit meccanico trasversale a piu' moduli, assegnato direttamente (non tramite epic/PRD di
prodotto in `docs/planning-artifacts/epics.md`, che copre solo Epic 1-3 Quaeris). La story owner in
`Modules/Xot` (vedi sopra) ha anch'essa `github_issue: null`/`github_discussion: null` — stessa
motivazione, non duplicata qui. Coerente anche con le altre story narrative gia' presenti in questo
modulo senza frontmatter/riferimenti GitHub (`0007-gdpr-mixed-type-reduction.story.md`,
`0006-docs-index-audit.story.md`).


---

## Fonte: `docs/stories/0004-gdpr-owns-legal-pages.story.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "12.1.gdpr owns legal pages.story"
issues: []
discussions: []
id: "12.1"
epic: 12
title: "Gdpr possiede Privacy/Terms"
slug: gdpr-owns-legal-pages
status: ready-for-dev
scope: module:Gdpr
github:
  repository: https://github.com/laraxot/module_gdpr_fila5
  issues: https://github.com/laraxot/module_gdpr_fila5/issues/41
  discussions: https://github.com/laraxot/module_gdpr_fila5/discussions/42
  issue_status: "aperta"
related:
  - ../bmad/livewire-inventory.md
  - ../../User/docs/stories/10.4.retire-gdpr-profile-livewire.story.md
---

# 12.1 Ownership legal

**Non implementare ora** (e non duplicare User 10.4).

## GitHub (tracciamento)

| Risorsa | Ruolo |
|---------|-------|
| [#41](https://github.com/laraxot/module_gdpr_fila5/issues/41) | issue |
| [User #100](https://github.com/laraxot/module_user_fila5/issues/100) | campagna User HTTP |
| [#42](https://github.com/laraxot/module_gdpr_fila5/discussions/42) | discussion |

```bash
gh -R laraxot/module_gdpr_fila5 issue create --title "12.1 Gdpr possiede Privacy/Terms (no widget KPI)" --body "Canon: laravel/Modules/Gdpr/docs/stories/0004-gdpr-owns-legal-pages.story.md"
```

## Acceptance Criteria

1. Inventario: nessuna classe HTTP Gdpr da convertire.
2. Prima del delete User: grep legal views/route in Gdpr.
3. Nessun PrivacyPolicyWidget dashboard.


---

## Fonte: `docs/stories/0015-dcp-136a-cookie-banner-stato-reale-audit-visivo.story.md`

---
id: dcp-136a
title: "DCP-136a: stato reale del banner cookie e audit visivo"
type: story
document_type: story
category: bmad-story
epic: dc-parity-v2
status: ready-for-dev
priority: P1
owner: module:Gdpr
module: Gdpr
tags: [cookie, banner, gdpr, audit-visivo, bmad]
created: "2026-10-14"
updated: "2026-10-14"
qmd: "cookie banner stato reale middleware CookieConsentMiddleware cookie_banner_on audit visivo DCP-136 figlia"
issues: []
discussions: []
related:
  - ./0011-dcp-136-cookie-inventario-informazione-e-guardia-sui-cookie-impostati.story.md
date_originale_nome_file: 2026-10-14
---

# DCP-136a: stato reale del banner cookie e audit visivo

Storia figlia di DCP-136. Perimetro: solo il modulo `Gdpr` (config, provider, lang `cookie-consent`) e la verifica visiva delle pagine pubbliche. Nessun cambio al tema.

## Richiesta

Verificare cosa l'utente vede davvero sul banner dei cookie, decidere se la storia madre è ancora valida e chiudere la discrepanza prima di intervenire su codice o inventario.

## Analisi (scopo del codice, non solo il messaggio)

- Lo scopo del banner è dare informativa e raccogliere il consenso prima di cookie non tecnici (Garante, linee guida cookie 10.6.2021, par. 7.1). Un banner inutile non protegge nessuno; uno assente quando serve viola la norma.
- `Modules/Gdpr/app/Providers/GdprServiceProvider.php` registra `Statikbe\CookieConsent\CookieConsentMiddleware` nel gruppo `web` quando `GdprData::cookie_banner_on` è `true`.
- `GdprData` (`Modules/Gdpr/app/Datas/GdprData.php:233`) ha `cookie_banner_on = true` di default.
- Il middleware del pacchetto (`vendor/statikbe/laravel-cookie-consent`) inserisce la vista `cookie-consent::index` prima di `</body>` in ogni risposta HTML, salvo `ignored_paths` (vuoto in `config/cookie-consent.php`).
- DCP-136 afferma il contrario ("nessun banner in alcuna pagina", "codice morto"). Il riferimento a `Themes/Sixteen` non è valido: il tema non esiste in `laravel/Themes/` (presenti: Meetup, Trattoria, TwentyOne, Zero).

Conclusione di analisi: la registrazione c'è ed è attiva di default. Il fatto "il banner non esce" di DCP-136 è stato osservato in un altro momento o con altro ambiente, quindi va riverificato, non assunto.

## Modifiche previste

1. Verifica HTML: richiedere le pagine pubbliche (`/it`, `/en`, `/it/auth/login`, `/it/tickets`) in ambiente locale e cercare il marker del banner (`cookie-consent-modal`) prima di `</body>`. Registrare output.
2. Verifica visiva: screenshot desktop e mobile del banner (contrasto WCAG AA, focus, pulsanti "Accetta solo i necessari" / "Accetta tutti"). Ogni difetto va annotato con file e riga.
3. Decisione: se il banner è attivo, confermare che i cookie non tecnici non vengono impostati prima del consenso; se non deve essere attivo, impostare `cookie_banner_on = false` con motivazione scritta nella storia.
4. Aggiornare DCP-136 con una nota di verifica datata (non riscrivere le sue righe, come da policy).

## Verifica

- Output reale di `curl` / screenshot allegati alla storia al momento della chiusura.
- `php -l` sui file PHP toccati, PHPStan, PHPMD, PHPInsights e Pest del modulo Gdpr, come da regole del repo.

## Decisioni aperte

- Banner attivo (con categorie) oppure solo informativa tecnica senza banner: decide il titolare. Serve la risposta prima della chiusura.

## Aperto

- `Modules/Gdpr/lang/cookie-consent` ha solo `en` e `it`; le lingue `de`, `es`, `fr`, `ru` del modulo non hanno la traduzione del pacchetto.


---

## Fonte: `docs/stories/0017-placeholder-translations-cleanup.story.md`

---
type: story
slug: placeholder-translations-cleanup
title: "Via le traduzioni segnaposto dai file di lingua"
status: done
created: 2026-11-10
updated: 2026-11-10
related:
  - "../../../Lang/docs/stories/0063-placeholder-translations.story.md"
---

# Via le traduzioni segnaposto dai file di lingua

Rimosse le voci `helper_text`, `placeholder`, `description`, `tooltip`, `label`, `heading` e `hint` uguali al nome del
campo. Le aveva scritte il salvataggio automatico delle chiavi mancanti (`AutoLabelAction`, solo in locale) e
comparivano in produzione come testo sotto e dentro i campi. Eliminati anche i file `.php` senza nome.

Strumento: `php artisan lang:clean-placeholders {Modulo} [--dry-run]` (modulo Lang). Tocca solo i file di soli
dati: quelli che chiamano funzioni restano come sono.


---

## Fonte: `docs/stories/0018-dcp-445-guardia-del-cablaggio-del-banner-cookie.story.md`

---
id: dcp-445
title: "DCP-445: guardia del cablaggio del banner cookie dopo il provider riportato indietro da un mirror"
type: story
status: done
module: Gdpr
created: 2026-11-12
updated: 2026-11-12
tags: [bmad, story, gdpr, cookie, banner, provider, mirror, guardia]
qmd: "cookie banner GdprServiceProvider mirror 78c4ef9 prependNamespace InjectCookieBanner CookieConsentWiringTest chiavi grezze cookie-policy"
related:
  - ./0015-dcp-136a-cookie-banner-stato-reale-audit-visivo.story.md
  - ./0011-dcp-136-cookie-inventario-informazione-e-guardia-sui-cookie-impostati.story.md
  - ./cookiebar-bootstrap-italia-integration.story.md
  - ../cookie-banner.md
  - ../../../../Themes/Sixteen/docs/stories/0028-front-office-production-readiness-audit.story.md
issues: []
discussions: ["https://github.com/laraxot/theme_sixteen_fila5/discussions/94"]
---

# DCP-445: guardia del cablaggio del banner cookie

Status: **done** (chiusa il 2026-11-11 nell'audit L-09; documentata qui il 2026-11-12). Confronto con le altre decisioni dell'audit: discussion
[#94](https://github.com/laraxot/theme_sixteen_fila5/discussions/94), riga R-1. Dettaglio tecnico e trappola: `docs/cookie-banner.md`, trappola 7.

## Richiesta

Utente, 2026-11-11: controllare integralmente il front office, da loggato e da non loggato, per andare in produzione; correggere ciò che non si vede
come dovrebbe.

## Misurato (prima)

Il commit «.» `78c4ef9` del repo del modulo (un mirror dell'altra macchina) ha riportato `GdprServiceProvider` a una versione vecchia: senza
`app->booted` con `addLines`, senza `prependNamespace` della vista e senza `InjectCookieBanner` nel gruppo `web`. Risultato:

- `/cookie-policy` con 20 chiavi grezze (`cookie-consent::texts.policy_title` e simili);
- **nessun banner su nessuna pagina**;
- le terze parti (tile OSM, Gravatar) caricate prima di qualunque scelta del cittadino;
- i test del banner restavano verdi, perché non avviavano il provider.

## Soluzione

| Dove | Cosa |
|---|---|
| `Modules/Gdpr/app/Providers/GdprServiceProvider.php` | ripristinato **in avanti** da `78c4ef9^`, insieme a `lang/cookie-consent/{it,en,de,es}/texts.php` (mai `checkout` né `reset`) |
| `Modules/Gdpr/tests/Unit/Providers/CookieConsentWiringTest.php` | guardia nuova, 3 test, che prova il **cablaggio** e non il codice del provider |
| `Modules/Gdpr/docs/cookie-banner.md` | trappola 7 e riga di guardia |

I tre test della guardia:

1. ogni riga di `texts.php` si risolve via `trans()` nelle quattro lingue servite (it, en, de, es), non nella chiave grezza; il test richiede più di 100
   righe controllate, così non passa a vuoto;
2. la vista del banner del modulo ha la precedenza su quella del pacchetto (`cookie-consent::index` si risolve sotto `Modules/Gdpr/resources/views/cookie-consent/`);
3. `InjectCookieBanner` è registrato nel gruppo middleware `web`.

## Criteri di accettazione

- [x] `/cookie-policy` mostra i testi, non le chiavi, in it, en, de, es.
- [x] Il banner è iniettato nelle pagine del gruppo `web`.
- [x] Una guardia diventa rossa se il provider torna alla versione vecchia (documentato in `cookie-banner.md`).
- [x] La guardia dichiara `uses(TestCase::class)`: Pest legge solo `laravel/tests/Pest.php`, quindi senza `uses()` il test girerebbe su un container vuoto.

## Verifica

Si lancia dalla radice del monorepo:

```
bashscripts/tools/pest-scratch-db.sh Modules/Gdpr/tests/Unit/Providers/CookieConsentWiringTest.php
```

Esito del 2026-11-12: 3 test passati, 9 asserzioni, 1,6 s (DB di prova, nessuna scrittura sul DB di sviluppo). La prova al contrario (guardia rossa con il
provider vecchio) è quella registrata in `docs/cookie-banner.md` il 2026-11-11: oggi non l'ho rifatta.

## Non coperto

- Le terze parti prima del consenso (avatar Gravatar e tile OpenStreetMap) non sono cambiate: cambiano comportamento e base giuridica e serve una
  decisione. Vedi DCP-454 (nel modulo Gdpr, da decidere).
- La guardia prova il cablaggio, non l'aspetto del banner: per la resa visiva vale ancora DCP-136a.

## Lezione

Un mirror può riportare indietro un file senza che nessun test lo noti, quando i test esistenti non avviano quel file. Un test sul **cablaggio** (cosa
risolve il container, cosa c'è nel gruppo di middleware) è l'unico che si accorge di un provider sostituito. Stessa famiglia di DCP-447 (Sixteen).


---

## Fonte: `docs/stories/0019-dcp-454-terze-parti-prima-del-consenso-gravatar-e-openstreetmap.story.md`

---
id: dcp-454
title: "DCP-454: terze parti caricate prima del consenso (avatar Gravatar e tile OpenStreetMap)"
type: story
status: done
module: Gdpr
created: 2026-11-12
updated: 2026-11-17
tags: [bmad, story, gdpr, cookie, consenso, gravatar, openstreetmap, terze-parti, csp, decisione]
qmd: "terze parti prima del consenso gravatar avatar md5 email tile openstreetmap cookie banner solo tecnici csp informativa UX-04 UX-09 DEC-69 CMT-022"
related:
  - ./0018-dcp-445-guardia-del-cablaggio-del-banner-cookie.story.md
  - ./0011-dcp-136-cookie-inventario-informazione-e-guardia-sui-cookie-impostati.story.md
  - ./0015-dcp-136a-cookie-banner-stato-reale-audit-visivo.story.md
  - ../../../Fixcity/docs/stories/dcp-200-registro-unico-delle-decisioni-aperte.story.md
  - ../../../../Themes/Sixteen/docs/stories/0028-front-office-production-readiness-audit.story.md
issues: ["https://github.com/laraxot/theme_sixteen_fila5/issues/106"]
discussions: ["https://github.com/laraxot/theme_sixteen_fila5/discussions/94", "https://github.com/laraxot/theme_sixteen_fila5/discussions/107"]
---

# DCP-454: terze parti caricate prima del consenso

## Decisione e implementazione (2026-11-17)

Il titolare (Marco) ha chiesto «la scelta migliore, studiando prima». Fonti studiate:

- **LG Muenchen, 3 O 17493/20 (20 gennaio 2022)**: mandare l'IP del visitatore a un terzo senza consenso e' illecito quando il
  terzo non serve (i font si possono ospitare in casa): l'interesse legittimo non regge. Stesso schema per Gravatar.
- **OSMF Tile Usage Policy**: proxy con cache ammesso (sconsigliato ma regolato): User-Agent con contatto, Referer inoltrato,
  Cache-Control/Expires rispettati e almeno 7 giorni, richieste condizionali, nessun pre-scaricamento, attribuzione visibile.
- **OSMF Nominatim Usage Policy**: massimo 1 richiesta al secondo per tutta l'app, cache obbligatoria, autocompletamento
  vietato, «set up a proxy and enable caching if at all possible», servizio spegnibile senza aggiornare il software.

Scelta: **nessuna richiesta a terzi dal browser prima della scelta**, senza peggiorare il servizio.

| Terzo | Prima | Ora | Dove |
|---|---|---|---|
| Gravatar | URL con md5 dell'email in testata e commenti | iniziali (o foto del profilo); interruttore `comments.gravatar.enabled`, spento per Fixcity, acceso di default per gli altri progetti | `Modules/Comment` (CommentConfigData, InteractsWithComments), `config/local/fixcity/comments.php` |
| Tile OSM | `{a,b,c}.tile.openstreetmap.org` dal browser | `/api/geo/tiles/osm/{z}/{x}/{y}.png`, cache su disco, conditional GET | `Modules/Geo` (FetchOsmTileAction, OsmTileController) |
| Nominatim | dal browser, anche mentre si digita (vietato dalla policy) | `/api/geo/nominatim/{search,reverse}`, 1 req/s globale, cache 30 giorni, solo Invio o pulsante | `Modules/Geo` (QueryNominatimAction, NominatimController, map/controls/search.js) |
| Attribuzione | solo «Leaflet» | «© OpenStreetMap contributors» (e Esri, HOT sugli strati scelti) | `Modules/Geo/resources/js/components/map/layers.js` |

Il modulo Geo resta agnostico: le mappe usano il proxy solo se il layout lo dichiara su `<html data-geo-tile-url data-geo-nominatim-url>`
(il tema Sixteen lo fa in `layouts/main`); senza, usano gli indirizzi pubblici. Le rotte stanno in `routes/api.php` di Geo
(gruppo `api`: niente sessione ne' cookie). `GeoServiceProvider` ora registra il proprio RouteServiceProvider: senza
`$module_ns` la base registrava quello di Xot e le rotte di Geo non erano mai state caricate (difetto di fondo da correggere a
parte: con `$module_ns` cambierebbero anche migrazioni, eventi e traduzioni caricati).

Strati della mappa scelti dall'utente (satellitare/topografica Esri, umanitaria OpenStreetMap France): restano diretti, perche'
partono solo per una scelta esplicita; informativa e cookie policy lo dicono.

### Verifica

- Playwright, 13 pagine (anonimo): **0 richieste a domini terzi** prima della scelta (prima: tile OSM su home, elenco, dettaglio).
- Mappa dell'elenco: 16 tile serviti dal proxy (200), attribuzione OSM visibile.
- `Modules/Geo/tests/Feature/OsmProxyTest.php` (11 test): User-Agent con contatto, Referer, cache minima 7 giorni, 304, copia
  scaduta se OSM e' giu', 404 fuori griglia, parametri filtrati, 422/503, 1 richiesta al secondo.
- `Themes/Sixteen/tests/Feature/NoThirdPartyBeforeConsentTest.php`: proxy dichiarato, nessun indirizzo di terzi nell'HTML.
- `Modules/Comment/tests/Feature/FrontOfficeCommentThreadTest.php`: iniziali e nessun gravatar.com con l'interruttore spento.
- Informativa (`config/local/fixcity/lang/*/policy.md`, 4 lingue) e cookie policy (`Modules/Gdpr/lang/cookie-consent/*/texts.php`)
  riscritte: barra, informativa e comportamento dicono la stessa cosa. Tolte anche le righe superate su Google Fonts (font gia'
  ospitati in casa, nessun preconnect) e staticmap.openstreetmap.de (solo in una vista senza rotte).

### Criteri di accettazione

- [x] Decisione presa dal titolare (2026-11-17).
- [x] Guardia: senza scelta nessuna richiesta a gravatar.com e tile.openstreetmap.org (test e misura nel browser).
- [x] Barra cookie e informativa dicono la stessa cosa.
- [x] Misura nel browser a rete tracciata: 0 richieste a domini terzi prima della scelta.

## Storia (analisi del 2026-11-12)

Status allora: **da decidere** (2026-11-12). Fase BMAD: Analysis fatta (audit F, UX-04 e UX-09, 2026-11-11); nessuna modifica di comportamento. Registro: DEC-69 in DCP-200.

## Cosa succede oggi (misurato nell'audit, non rimisurato oggi)

| Servizio | Dove | Cosa parte prima di qualunque scelta del cittadino |
|---|---|---|
| `www.gravatar.com` | blog, dettaglio del ticket, header da loggato | richiesta dell'avatar: nell'HTML c'è l'**hash md5 dell'email**; il servizio terzo riceve anche IP e user agent |
| `*.tile.openstreetmap.org` | mappe | richiesta dei tile: il servizio terzo riceve IP e user agent |

La barra cookie dice «solo cookie tecnici» senza citare questi terzi. Non sono cookie: sono richieste a un servizio esterno che avvengono comunque.

## Perché non l'ho cambiato

Cambia il **comportamento** (l'avatar o la mappa non compaiono finché il cittadino non sceglie) e la **base giuridica** dichiarata nell'informativa. È una scelta del titolare con il DPO,
non del tema. Il lavoro tecnico di entrambe le strade è piccolo; sbagliare la scelta no.

## Opzioni (DEC-69)

| Opzione | Cosa cambia | Costo |
|---|---|---|
| (a) **Non chiamare il terzo finché non c'è una scelta**: iniziali locali al posto di Gravatar, segnaposto o mappa locale al posto dei tile OSM, il servizio parte dopo il consenso | nessun dato al terzo senza scelta; l'utente vede meno finché non sceglie | la mappa è una funzione centrale del wizard (passo 2): serve un'alternativa locale o un consenso esplicito per la mappa |
| (b) **Proxy lato server** per l'avatar (Gravatar visto dal solo server) | l'IP del cittadino non arriva a Gravatar, ma l'hash dell'email sì | un servizio da mantenere; cache; l'hash resta un dato personale |
| (c) **Lasciare e dichiarare**: citare Gravatar e OpenStreetMap nell'informativa, nel registro dei cookie/terze parti (DCP-136) e nella CSP | nessun cambio di funzione | dipende dalla base giuridica scelta: se è il consenso, (c) non basta |

La sessione che ha documentato l'audit indica nel rapporto «decisione CMT-022: proxy lato server o iniziali locali, oppure citarlo nell'informativa e nella CSP». Proposta di lavoro, non decisione:
(a) per Gravatar (le iniziali locali sono un costo trascurabile), (c) o consenso esplicito per i tile della mappa finché non c'è un'alternativa locale.

## Cosa NON faccio

Non tocco `GdprServiceProvider`, il banner (DCP-445) né i template che richiamano i servizi; non cambio la CSP; non modifico l'informativa.

## Criteri di accettazione (quando si decide)

- [ ] DEC-69 decisa dal titolare e dal DPO nel registro DCP-200.
- [ ] Una guardia che prova che, senza scelta, nessuna richiesta parte verso `gravatar.com` e `tile.openstreetmap.org` (o che, se si sceglie (c), l'informativa e la CSP li citano).
- [ ] La barra cookie e l'informativa dicono la stessa cosa dei terzi.
- [ ] Misura nel browser a rete tracciata: 0 richieste a domini terzi prima della scelta (se si sceglie (a)).

## Verifica

Nessuna correzione in questa story. Il comportamento descritto è quello dell'audit del 2026-11-11 e va riprodotto prima di decidere.


---

## Fonte: `docs/stories/0021-register-copy-project-agnostic.story.md`

---
type: story
slug: register-copy-project-agnostic
title: "Registrazione: testi neutri e test su cio' che il modulo possiede"
status: done
created: 2026-11-19
updated: 2026-11-19
related:
  - "../register-widget-copy-ownership.md"
  - "0017-placeholder-translations-cleanup.story.md"
---

# Registrazione: testi neutri e test su cio' che il modulo possiede

## Contesto

`lang/*/register.php` conteneva fin dalla prima versione i testi promozionali di un altro progetto
("Start Your Pizza Journey 🍕", "Create Your FREE Account", "No credit card required - 100% FREE forever!",
vantaggi, statistiche, chiavi SEO su meetup Laravel). 32 test Gdpr fallivano: rendevano `/<lingua>/auth/register`
e cercavano quei testi, ma la pagina e' del tema ospite, che ne mostra altri. Regole violate:
`docs/wiki/rules/project-agnostic.md`, `docs/wiki/rules/module-documentation-neutrality.md`.

## Analisi (causa)

- Il `RegisterWidget` rende la vista che `XotBaseWidget::resolveView()` trova per prima: `pub_theme::` poi `gdpr::`.
  Il suo `getView()` (nome senza namespace) non veniva mai chiamato: rimosso.
- Nessun codice del monorepo legge `title`, `subtitle`, `benefits.*`, `stats.*`, `social_proof`, `clickbait.*`,
  `seo.*`: le leggevano solo i test. Erano testi di pagina, non del form.
- La vista di riserva del modulo usava `form.*` per le etichette mentre `validationAttributes()` usa
  `fields.*.label` (campo e messaggio d'errore con parole diverse) e passava `url` a `consents.privacy_policy`,
  stringa senza segnaposto: il link all'informativa spariva.
- `it/register.php` non aveva 5 chiavi presenti in en/de/es; de/es non avevano `register.submit|submitting`.
- Altri test fallivano per motivi propri: `users` cercata sulla connessione di default invece di `user`; email fissa
  `test@example.com` gia' usata da un altro test; ordinamento dei trattamenti che includeva quelli di sistema.

## Fatto

- [x] Testi neutri in it/en/de/es (e fr/ru) per `title`, `subtitle`, `submit`, `submitting`, `register.*`,
      `form.cta_*`, `success`, `success_message` (non nomina piu' le "segnalazioni" di un progetto), `error_message` (it).
- [x] Rimossi `stats`, `benefits`, `social_proof`, `clickbait`, `seo`, `sections.trust_badges`,
      `sections.benefits` e i file `lang/*/new-keys.php` (solo testi promozionali, mai letti).
- [x] `gdpr.php` en/it: sottotitolo, pulsante e `marketing_hint` neutri; refusi `(UE]`, `6(1](b]` corretti.
- [x] Stesse 80 chiavi in it/en/de/es (esclusa l'impalcatura `navigation`/`label`/`plural_label`).
- [x] Vista di riserva: etichette `fields.*.label`, consensi `*_label` + link a informativa/condizioni.
- [x] Test riscritti per cercare etichette e consensi del form, non titolo/vantaggi/link al login della pagina.
- [x] Guardia nuova `tests/Feature/RegisterWidgetContractTest.php`: contratto su vista risolta e vista di riserva
      in 4 lingue, parita' delle chiavi, nessuna parola di un progetto nei file di lingua, ogni chiave usata dal codice
      tradotta in ogni lingua.
- [x] Doc: `register-widget-copy-ownership.md`; i doc che descrivevano la vecchia copy marcati come superati.

## Verifica

- Pest (runner scratch): prima 31 falliti / 196 passati; dopo 0 falliti / 237 passati (14 skipped, 3 risky
  preesistenti: test senza asserzioni). Test Fixcity sulla registrazione: 21/21 verdi.
- PHPStan `Modules/Gdpr`: 0 errori.
- Checksum di `laravel/config` invariato prima/dopo la suite; quello di `Modules/*/lang` cambia solo per le modifiche
  volute ai file Gdpr.

## Punti aperti

- Un progetto ospite che usava le chiavi rimosse deve portarle nel proprio tema o in `lang/vendor/gdpr/`.
- FixCity, se vuole ripristinare "prima di inviare una segnalazione" nel messaggio di successo, lo sovrascrive in
  `laravel/lang/vendor/gdpr/<lingua>/register.php` (fuori dal modulo).
- `lang/it/account.php` (`account_deleted`) parla di "segnalazioni aperte": e' testo di un progetto, da valutare
  insieme all'azione di cancellazione account.
- `tests/TestCase.php` transa solo la connessione `sqlite`: sulle connessioni MySQL i dati dei test restano nel
  database (e' la causa della collisione su `test@example.com`).
- I test sulla pagina sono ripetuti in 5 file (`RegisterPage*`, `RegistrationPageTest`, `Auth/RegisterPageTest`):
  da accorpare.


---

## Fonte: `docs/stories/0022-issue-112-evidenze-sicurezza-offerta.story.md`

---
document_type: story
updated: 2026-12-16
title: "Issue #112 — Evidenze di sicurezza per l'offerta (REQ-33)"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/112"
status: "external-blocked"
date: 2026-12-16
---

# Story — Evidenze di sicurezza: tabella dichiarabile/non dichiarabile (REQ-33)

## Contesto

Checklist 7.3/7.7. Il capitolato chiede «sistemi di sicurezza coerenti con le migliori
pratiche» (REQ-33) e non nomina cifratura a riposo, WAF, penetration test, ISO 27001 o
SOC 2; la checklist sì. Lo scopo è produrre evidenze, non codice: una voce dichiarata e
falsa è peggio di una voce assente. Decisione su cosa promettere: discussione #108;
domande al fornitore: #105; dipendenze #76 (header), #79/#74 (hosting).

## Decisione

- Si dichiara solo ciò che il repo o un'attestazione scritta del fornitore possono provare.
  Il resto va in «da fare» o resta fuori offerta.
- Cifratura applicativa: verificati due punti (rimisura 2026-12-15) — `Crypt::encrypt`
  in `Modules/Gdpr/app/Models/Event.php` (:178 `payload`, :207 `ip`) e cast
  `'client_secret' => 'encrypted'` in `Modules/User/app/Models/SsoProvider.php:189`
  (segreto OAuth). Nessun altro campo di dominio è cifrato dall'applicazione: i candidati
  in chiaro sono `contacts.email`/`mobile_phone`/`token`
  (`Modules/Quaeris/app/Models/Contact.php:176-179`), cercati in `where(…)` (:313,431) —
  cifrarli a livello applicativo li renderebbe non cercabili. Se il GDPR imponga altro è
  una domanda per il DPO, posta una volta sola nel deliverable — non un fix silenzioso.
  «Un solo punto» era una dichiarazione contestabile in sede di verifica: corretto.
- CSP/HSTS: il middleware `SecurityHeadersMiddleware` è oggi registrato (API in
  `laravel/bootstrap/app.php:33`, pannelli in `XotBasePanelProvider.php:134`): la nota
  storica in REQ-33 («non registrato») è superata, ma la verifica nel browser resta di #76.
- TLS in transito, cifratura a riposo (DB/disco/backup), WAF, penetration test e
  certificazioni dipendono dall'hosting o da lavoro esterno: va chiesta risposta scritta
  (template nel deliverable). Una pagina di marketing non è evidenza.

## Implementazione

- Deliverable: `Modules/Gdpr/docs/security-evidence-matrix.md` — tabella
  dichiarabile/non dichiarabile/da fare per TLS, cifratura a riposo, WAF, pentest,
  certificazioni hosting e proprie, con riferimenti file:riga e provenienza.
- Template di richiesta formale al fornitore nel medesimo documento (sezione dedicata):
  voci, forma attesa della risposta, cosa allegare alla risposta in offerta.
- Nessuna issue di codice aperta per voci «da fare» non richieste dalla gara: restano nel
  piano di adeguamento (#76 per header/browser, #105 per le risposte hosting).

## Verifica

- Integrazione centrale: inviare la richiesta al fornitore, allegare la risposta scritta
  alla matrice e aggiornare lo stato REQ-33 in `docs/contracts/002-matrice-requisiti-gara.md`.
- Completamento quando: risposte del fornitore archiviate, tabella allineata alle
  dichiarazioni effettive in offerta, verifica browser CSP/HSTS chiusa con #76.

## Rimisura 2026-12-16 (swarm, worktree isolato)

- Cifratura applicativa riverificata con grep su tutti i moduli: ancora due punti
  (`Gdpr/Event.php:178,207`, `User/SsoProvider.php:189`), nessun cast `encrypted:*`.
- `composer audit --locked` eseguito sul lock di `dev`: **58 avvisi su 16 pacchetti**,
  exit 1. Matrice, REQ-33 (001 e 002) ed evidenze offerta allineati: dichiarabile e'
  il gate bloccante, non un esito «verde» senza data. Smaltimento: #68.
- Tolte dalle evidenze le contraddizioni: HTTPS e backup non sono piu' «dichiarabili
  oggi» e insieme «in piano»; il testo suggerito per l'offerta non garantisce piu' il
  backup su storage europeo prima di bucket, primo backup esterno e prova di ripristino.
- Archivio backup: cifrato solo se `BACKUP_ARCHIVE_PASSWORD` e' impostata nell'ambiente
  vivo (`config/backup.php:103-105`); dal repo non e' verificabile.
- Richiesta al fornitore: una sola email pronta in
  `Modules/Quaeris/docs/gara/richieste-scritte-hosting-e-github.md` (punti 6-10 per
  #112). Invio, risposta scritta e decisione DPO restano esterni: issue non chiudibile
  dal repository.


---

## Fonte: `docs/stories/tests-project-independence.story.md`

---
title: "Test del modulo Gdpr indipendenti dal progetto"
type: story
bmad: true
status: complete
created: 2026-11-18
updated: 2026-11-18
owner: module:Gdpr
module: Gdpr
issues: [244]
related: [../../../User/docs/stories/tests-project-independence.story.md, dcp-204-richieste-dell-interessato-cancellazione-dell-account-e-consensi]
tags: [tests, pest, agnostic, laravelpizza, predict, consents, migrations, cookie-consent]
qmd: "gdpr test indipendenti progetto gdprSkipUnlessPageShows gdprSkipUnlessLocale revoked_at consents gdpr_events ip cifrato cookie-consent traduzioni"
---

# Test del modulo Gdpr indipendenti dal progetto

## Contesto

Il modulo Gdpr (registrazione, consensi, cookie) è condiviso da tutti i progetti. In Predict la suite dava
**209 test rossi su 256** se lanciata da sola (84 nel giro completo). Le cause:

1. **Nessun test era legato al TestCase.** Il binding stava in `tests/Pest.php` del modulo, che Pest non carica
   (legge solo `tests/Pest.php` della root). 36 file su 38 giravano senza applicazione: "A facade root has not been set".
2. **Transazioni sulla connessione sbagliata.** Il TestCase apriva la transazione solo su `sqlite`, ma i modelli
   scrivono su `gdpr` e `user` (MySQL). Le righe dei test restavano nel database e al giro dopo i nomi unici dei
   trattamenti andavano in "Duplicate entry".
3. **Test scritti per LaravelPizza.** Testi esatti della pagina di registrazione di LaravelPizza ("Start Your Pizza
   Journey"), lingue che Predict non ha (fr, ru), POST classici su una pagina che registra con Livewire.
4. **Difetti veri del modulo**, elencati sotto.

## Difetti veri corretti

| Difetto | Effetto | Correzione |
|---|---|---|
| `consents` senza `revoked_at`, `revoked_ip_address`, `metadata` | `RevokeGdprConsentsAction`, `HasGdpr::revokeConsent()` e quindi **la cancellazione dell'account** (`DeleteAccountAction`) fallivano con "Unknown column 'revoked_at'" | Migrazione forward-only `2026_11_18_000002_update_consents_table`; fillable e cast (`metadata` array, `accepted_at`/`revoked_at` datetime) sul modello |
| `ConsentFactory` scriveva `subject_type`, `consent_type`, `accepted` | Colonne inesistenti: ogni test con la factory falliva | Factory sulle colonne vere (`user_id`, `user_type` da XotData, `type`, `accepted_at`) |
| `Event`: IP cifrato in una colonna `string(191)` | Il testo cifrato supera i 191 caratteri: MySQL lo troncava e non era più decifrabile | Migrazione `2026_11_18_000003_update_gdpr_events_table` (`ip` → `text`) |
| `Event`: solo mutator `Crypt::encrypt`, nessun accessor; `ip` non fillable | In lettura arrivava il testo cifrato; l'IP non veniva mai salvato | Cast `encrypted` per `ip` e `payload` (cifrati nel database, in chiaro sul modello); `ip` fillable |
| Traduzioni `cookie-consent` del modulo sovrascritte dal pacchetto | Il pacchetto registra il namespace dopo il modulo: nell'inventario cookie la durata usciva come `cookie-consent::texts.duration_days` | `GdprServiceProvider::registerCookieConsentTranslations()`: a app avviata carica i testi del pacchetto e sovrappone quelli del modulo, lingua per lingua |
| Chiavi del banner del pacchetto mancanti in italiano e tedesco | Titolo e pulsanti del banner come chiavi grezze (il pacchetto non ha `it` né `de`) | Aggiunte in `lang/cookie-consent/{it,de}/texts.php` |
| `gdpr::register.consents.privacy_checkbox_html` mancante in italiano | Chiave grezza | Aggiunta (con `terms_checkbox_html`) |
| Migrazioni doppie di `consents` (000001, 000002) e `treatments` (000001) | Due owner per la stessa tabella (regola "una sola migrazione di creazione") | Rinominate `.bak`; restano canoniche `2024_01_01_000005_create_consents_table` e `2024_01_01_000002_create_treatments_table` |

Su Predict il banner cookie è spento (`cookie_banner_on => false`) e la pagina `/it/cookies` è statica, quindi gli
ultimi tre difetti si vedevano solo negli altri progetti. La revoca dei consensi e la cancellazione dell'account
invece riguardano tutti.

## Come si scrive un test Gdpr indipendente dal progetto

- Ogni file dichiara `uses(\Modules\Gdpr\Tests\TestCase::class);`. Il `tests/Pest.php` del modulo non viene caricato.
- Gli helper stanno in `tests/PestHelpers.php`, caricato da composer (`autoload-dev.files`):
  - `gdprSkipUnlessPageShows($uri, $testo)`: salta, con il motivo, se la pagina del progetto non mostra quel testo
    (per i test della copia di un progetto, es. LaravelPizza);
  - `gdprSkipUnlessLocale($lingua)`: salta se la lingua non è attiva nel progetto;
  - `gdprSkipUnlessAcceptsPost($uri)`: salta se l'URI non accetta POST (la registrazione passa da Livewire).
- Il widget di registrazione si prova con `Livewire::test(RegisterWidget::class)` e le sue proprietà pubbliche
  (`first_name`, `email`, `privacy_accepted`, …), metodo `submit`. Prima di ogni prova `RateLimiter::clear('register|127.0.0.1')`.
- Email uniche (`uniqid()`), utenti con `UserContract`, righe utente cercate sulla connessione `user`.
- Carbon è mutabile: `now()->subMinute()` e `now()->addMinute()` vanno presi da due `now()` diversi.

## Da decidere

- Le traduzioni `gdpr::register.*` del modulo condiviso contengono la copia di LaravelPizza ("Start Your Pizza
  Journey", "pizza lovers and developers"). Predict non le mostra perché il tema TwentyOne ha la sua pagina, ma un
  progetto nuovo le erediterebbe. Vanno spostate nel tema di LaravelPizza, lasciando nel modulo testi neutri (#247).

## Risultato

Suite Gdpr in Predict: da 209 rossi a 0 (192 verdi, 63 saltati con il motivo, nessun test "risky").
Predict resta verde (164). Vedi la issue #244.
