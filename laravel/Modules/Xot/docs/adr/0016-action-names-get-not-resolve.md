---
updated: 2026-12-16
status: accepted
date: 2026-11-25
decision-makers: [Xot]
title: "ADR — I nomi delle Queueable Action non iniziano con Resolve"
type: decision
module: Xot
qmd: "ADR 0016 action naming Get not Resolve QueueableAction convention"
related:
  - ../bmad/stories/action-names-resolve-to-get.story.md
  - ../../../Geo/docs/adr/0008-get-by-vs-resolve-naming.md
  - ../../Progressioni/docs/adr/0011-action-names-get-not-resolve.md
  - ../../Ptv/docs/adr/0003-get-not-resolve-naming.md
  - ../../Ptv/docs/bmad/stories/5.249-rename-resolvescategori-ecocoloader-to-get.story.md
  - ../../Sigma/docs/adr/0001-action-names-get-not-resolve.md
  - ../../../../../bashscripts/ai/wiki/memories/action-names-get-not-resolve.md
---

<!-- Fact-gate: edit ADR esistente; related cross-link Progressioni/Sigma/memoria;
     user: Action Get non Resolve + docs/adr. -->

# I nomi delle Queueable Action non iniziano con `Resolve`

## Contesto

Nel codebase esistevano decine di `Resolve*Action`. Il verbo **Resolve** e'
ambiguo (routing CMS, DI, path) e non allinea la convenzione gia' dominante
delle Action di lettura (`Get*Action`, `Count*Action`, `List*Action`).

## Driver della decisione

- Convenzione unica e ricercabile: lettura/derivazione → **`Get*`**
- Evitare falsi positivi di naming e drift tra moduli
- Allineamento a Spatie Queueable Action + Laraxot (`actions-over-services`)

## Alternative scartate

- Tenere `Resolve*` per "calcolo/derivazione" e `Get*` per "fetch" — troppa
  soggettivita', viola la regola utente
- Prefissi `Fetch*` / `Lookup*` — meno presenti nel repo

## Decisione

1. **Vietato** creare nuove classi `*Action` il cui nome inizia con `Resolve`.
2. Le Action di lettura/derivazione usano **`Get*`** (es.
   `GetCategoriaEcoByProproAction`, `GetLastEsperienzaAtAction`).
3. **Stessa regola sui Concern/trait Filament** di lettura: mai `Resolve*` /
   `Resolves*` (es. `GetCategoriaEcoColumn`, non `ResolvesCategoriaEcoColumn`)
   — Ptv 0003 (riferimento non presente in questo checkout).
4. Altri verbi restano ammessi quando descrivono l'effetto: `Update*`,
   `Refresh*`, `Count*`, `List*`, `Send*`, `Build*`, …
5. I file contratto kebab-case seguono il nome classe:
   `get-categoria-eco-by-propro-action.md` (non `resolve-…`).

## Conseguenze

- Positivo: naming prevedibile; grep `Resolve*Action` deve restare vuoto in
  `Modules/*/app/Actions`.
- Negativo: rename ampia (26 classi Modules, 2026-11-25); riferimenti docs
  storici possono citare ancora il vecchio nome in audit/wiki — aggiornare
  al tocco.

## Conferma

```bash
find laravel/Modules -path '*/app/Actions/*' -name 'Resolve*Action.php'
# atteso: vuoto
rg -n 'class Resolve\w+Action' laravel/Modules --glob '*Action.php'
# atteso: vuoto
test ! -f laravel/Modules/Ptv/app/Filament/Resources/SchedaResource/Pages/Concerns/ResolvesCategoriaEcoColumn.php
# atteso: assente (SSoT = GetCategoriaEcoColumn)
find laravel/Modules -path '*/app/*' \( -name 'Resolve*Action.php' -o -name 'Resolves[A-Z]*.php' \)
# atteso: vuoto (anche fuori da app/Actions e per trait/concern; test: NoResolveActionNamingTest)
```

## Ripristino 2026-12-11 (issue #320)

La conferma sopra non teneva: il 2026-12-11 `dev` aveva di nuovo **25 file** `Resolve*`/`Resolves*` sotto
`app/` dei moduli, 8 dei quali con il gemello `Get*` duplicato e chiamanti su entrambi.

**Causa.** Il commit `fcacb90d63` (2026-11-30) ha *copiato* le classi in `Get*` invece di spostarle. Il test
guardia era rosso ma non visibile (Pest non gira in questo ambiente, la CI non blocca) e controllava solo
`app/Actions`, mai trait e concern. L'ADR Geo 0008 ammetteva inoltre `Resolve*` «per le risoluzioni da
contesto», contro il punto 1 di questo ADR.

**Regola operativa.** Un rename si fa con `git mv` e un'unica mappa nome vecchio → nome nuovo applicata a
codice, test, contratti e docs; mai copiando. Prima di togliere un gemello si confronta il codice dopo la
normalizzazione del nome. Per i lookup per chiave scalare vale `Get{Entita}By{Chiave}Action` (prototipo
`GetCoordinatesByAddressAction`, applicato a `GetComuneByCapAction`).

**Cosa e' cambiato.** 18 file spostati, 8 gemelli tolti, 4 trait/concern rinominati, 12 test e 10 contratti
allineati, 201 file riscritti; il test guardia ora copre `Resolve*Action.php` ovunque sotto `app/` e `Resolves*`.
Dettaglio e verifiche: story [0199](../digests/stories-aperte.md).
Restano fuori `Cms\Datas\ResolvePageData` (un DTO) e i metodi `resolve*()`: questo ADR parla di classi Action e di
concern.
