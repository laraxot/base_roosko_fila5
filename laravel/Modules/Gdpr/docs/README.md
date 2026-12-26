---
qmd: "README"
issues: ["https://github.com/laraxot/base_techplanner_fila5/issues/64"]
discussions: []
title: "Gdpr Module Documentation"
type: documentation
tags: [module, documentation, index]
created: 2026-06-05
updated: 2026-11-19
module: Gdpr
---

# Modulo Gdpr

Punto di ingresso della documentazione del modulo. L'elenco completo, file per file,
è in [index.md](./index.md); qui ci sono solo le aree principali.
Prova dei consensi, cookie banner, registrazione con consensi e cancellazione dell'account (GDPR artt. 7, 17 e 13-14) per i
progetti Laraxot. Pacchetto Composer `laraxot/module_gdpr_fila5`, namespace `Modules\Gdpr`, provider `GdprServiceProvider` e
`Providers\Filament\AdminPanelProvider` (pannello `gdpr::admin`).

Il modulo e' condiviso tra progetti: possiede i **meccanismi** (tabelle, Action, banner, form di registrazione), non i testi
legali, i recapiti del titolare o le scelte di conservazione, che sono del progetto ospite (config del tenant, traduzioni, tema).

## Cosa fa oggi (verificato sul codice)

Il modulo **Gdpr** gestisce la conformità privacy dell'ecosistema Laraxot:

- **Consensi** (`Models/Consent`, `Models/Treatment`, `Models/Event`): trattamenti, consensi
  dati/revocati, storico eventi; salvataggio tramite `Actions/SaveGdprConsentsAction` e
  `Actions/UpdateGdprConsentsAction` (listener `Listeners/SaveGdprConsents` sulla registrazione).
- **Cookie** (`Actions/Cookie`, `Datas/CookieData`, `Datas/CookieInventoryData`,
  `Enums/CookieCategory`): inventario cookie, banner e guardia sui cookie impostati.
- **Account** (`Actions/Account`): cancellazione account ed esportazione dati dell'interessato.
- **Pannello Filament** (`Filament/`): risorse per trattamenti, consensi ed eventi.

## Mappa della documentazione

| Area | Dove |
|------|------|
| Indice completo dei file | [index.md](./index.md) |
| Panoramica e business logic | [gdpr-module-overview.md](wiki/reference/raccolta-interfaccia.md#gdpr-module-overview-ae7f4f071f), [business-logic-overview.md](wiki/reference/raccolta-interfaccia.md#business-logic-overview-08162978a7) |
| Architettura | [architecture.md](wiki/reference/raccolta-architettura.md#architecture-4e03c430fc), [architecture-rules.md](wiki/reference/raccolta-architettura.md#architecture-rules-0166b43811), [architecture/](./architecture/) |
| Consensi e cookie | [consents.md](wiki/reference/raccolta-funzionalita-parte-a.md#consents-4dfe1a24ec), [cookie-consent.md](wiki/topics/cookie-consent.md), [consent/](./consent/), [_integration/](./_integration/) |
| Pacchetti integrati | [packages/](./packages/) |
| Generazione PDF | [html2pdf/README.md](./html2pdf/README.md), [gdpr-pdf-reports.md](wiki/reference/raccolta-sicurezza.md#gdpr-pdf-reports-a5af0bd255) |
| Modelli e migrazioni | [data-models.md](wiki/reference/raccolta-architettura.md#data-models-597474d653), [models/](./models/), [migrations.md](wiki/reference/raccolta-architettura.md#migrations-e1c370534d) |
| Test | [testing.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-c7f6993de0), [testing/](./testing/) |
| Qualità (PHPStan, DRY/KISS) | [phpstan-fixes.md](wiki/topics/phpstan-fixes.md), [analysis/](./analysis/), [code-quality-report.md](wiki/reference/raccolta-verifiche.md#code-quality-report-8a6fa1e0a7) |
| Roadmap | [roadmap/README.md](./roadmap/README.md), [development/](./development/) |
| Story BMAD | [stories/](./stories/), [bmad/README.md](./bmad/README.md) — audit corrente: [stories/0020-audit-qualita.story.md](./stories/0020-audit-qualita.story.md) |
| Task | [tasks/](./tasks/) |
| Wiki / second brain | [wiki/README.md](./wiki/README.md), [llm-wiki/](./llm-wiki/) |
| Materiale importato (non canonico) | [raw/README.md](./raw/README.md), [root-md-files/](./root-md-files/) |

## Guide operative

- [Getting Started](wiki/reference/raccolta-funzionalita-parte-b.md#getting-started-f007f6cb65) — installazione e configurazione
- [Contributing](wiki/reference/raccolta-funzionalita-parte-a.md#contributing-0b82d9a8fc) — workflow di sviluppo e checklist
- [On-Demand Pattern](wiki/reference/raccolta-architettura.md#on-demand-pattern-f9bad3ffd7) — caricamento efficiente della documentazione
- [QMD Setup](wiki/reference/raccolta-strumenti.md#qmd-setup-b64aa36846) — ricerca locale
- [Performance](wiki/reference/raccolta-interfaccia.md#performance-optimization-b51caf660a) — metriche e best practice
- [Project Structure](wiki/reference/raccolta-funzionalita.md#project-structure-0bdeee35a5) — layout delle cartelle
- [AI Methodologies](wiki/reference/raccolta-funzionalita.md#ai-methodologies-10cbe47840)
- Link di ricerca: [cloudflare](wiki/reference/raccolta-funzionalita-parte-a.md#cloudflare-bb58ee4203), [filament](wiki/reference/raccolta-interfaccia.md#filament-d8de7d19cd), [google-analytics](wiki/reference/raccolta-funzionalita-parte-b.md#google-analytics-c21d128884), [links](./links.md), [repo](wiki/reference/raccolta-funzionalita-parte-c.md#repo-3efbeeee5b)

## Dipendenze

- [Xot](../../Xot/docs/README.md) — classi base XotBase
- [User](../../User/docs/README.md) — soggetti dei consensi
- [Activity](../../Activity/docs/README.md) — log attività

## Convenzioni dei nomi

Niente date nei nomi di file e cartelle (la data va nel frontmatter `created:`),
kebab-case minuscolo. Vedi [file-naming-rules.md](wiki/reference/raccolta-funzionalita-parte-b.md#file-naming-rules-775b95674a).
| Funzione | Dove | Pagina |
|---|---|---|
| Prova dei consensi: una riga `consents` per scelta, revoca con `revoked_at` | `Actions/SaveGdprConsentsAction`, `Actions/Consent/*`, trait `HasGdpr` | [consents.md](wiki/reference/raccolta-funzionalita-parte-a.md#consents-4dfe1a24ec) |
| Registrazione con tre consensi (privacy, termini, marketing) | `Filament/Widgets/Auth/RegisterWidget` | [registration.md](registration.md), [register-widget-copy-ownership.md](register-widget-copy-ownership.md) |
| Cancellazione dell'account (soft delete + revoca) | `Actions/Account/DeleteAccountAction`, rotta `account.delete` | [account-deletion.md](account-deletion.md) |
| Banner cookie e inventario dei cookie | `GdprServiceProvider`, `Http/Middleware/InjectCookieBanner`, `Actions/Cookie/GetCookieInventoryAction` | [cookie-banner.md](wiki/reference/raccolta-funzionalita-parte-a.md#cookie-banner-e6a6a958e3) |
| Back office di trattamenti, consensi, eventi, profili | `Filament/Resources/*`, `Filament/Pages/SettingPage` | [admin-panel.md](admin-panel.md) |

Non c'e' ancora: export dei dati dell'interessato, registro delle richieste, job di purga, DPIA, procedura di violazione
(vedi [data-subject-rights.md](data-subject-rights.md) e [roadmap.md](wiki/reference/raccolta-storie-e-requisiti.md#roadmap-51abe96bc4)).

## Dipendenze

- Pacchetto: `statikbe/laravel-cookie-consent` (il modulo ne sostituisce traduzioni e vista del banner).
- Moduli: `Xot` (base: `XotBaseServiceProvider`, `XotBaseResource`, `XotBaseMigration`), `Tenant` (config per tenant),
  `User` (utente, `CreateUserAction`, token), `UI`. `Activity` e' opzionale (cancellazione dell'account).

## Dove leggere

- Mappa di tutti i documenti: [00-index.md](00-index.md).
- Perche' il codice e' fatto cosi': [adr/README.md](adr/README.md). Cosa promettono le Action: [contracts/README.md](contracts/README.md).
- Regole per chi tocca il modulo: [conventions.md](conventions.md). Debito noto: [code-quality.md](code-quality.md).
