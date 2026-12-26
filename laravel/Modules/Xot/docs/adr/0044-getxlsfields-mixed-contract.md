---
title: "getXlsFields — catalogo colonne Excel del Resource"
document_type: decision
updated: 2026-12-16
status: accepted
date: 2026-11-25
decision-makers:
  - architecture
  - product
module: Xot
qmd: "ADR Xot 0044 getXlsFields mixed contract path label CollectionExport ExportXlsAction Resource"
related:
  - ./0076-export-filter-state-merge-parity.md
  - ./0043-design-for-reuse-owner-actions.md
  - ../../../Rating/docs/adr/0005-xls-fields-grouped-by-type.md
  - ../../../IndennitaResponsabilita/docs/adr/0001-xls-export-includes-compila-evaluations.md
  - ../../../../../docs/wiki/memories/xls-export-is-getxlsfields.md
  - ../../../../../bashscripts/ai/wiki/memories/design-for-reuse.md
---

# getXlsFields — catalogo colonne Excel del Resource

## Context and Problem Statement

Ogni lista Filament con header `export_xls` / `export_xlsx` chiede al Resource
**quali colonne** mettere nel foglio. Non è la tabella UI (`getTableColumns`): è un
catalogo export con path `data_get` e policy di intestazione. Come deve essere fatto
`getXlsFields` perché sync Maatwebsite e job Filament restino allineati, e perché
l’Excel mostri ciò che Compila mostra (valutazioni/tot/importi) senza inventare campi?

## Decision Drivers

- Un contratto per entrambi i canali Xot (`ExportXlsAction`, `XotBaseExporter`).
- Colonne dinamiche (rating per anno/type) non possono vivere in `$columns` statici.
- Label host = traduzione Lang; label Compila/rating = titolo esplicito (mai path tecnico).
- Mai `[]` (Xot/5.162): dump attributi o 0 colonne.
- Mai `array_values($fields)`: distrugge le label esplicite.
- Host thin: anagrafica locale + helper owner (Ptv GetAnno, RatingData).

## Considered Options

- Solo lista di path string → rifiutato (rating senza title Compila).
- Solo `path => label` associativo → rifiutato (rompe TransArray sui campi host).
- **Formato misto `array<int|string, string>`** — scelta.

## Decision Outcome

Scelta: **`public static function getXlsFields(array $filters): array<int|string, string>`**,
perché serve sia path tradotti sia intestazioni esplicite sullo stesso array.

### Il senso (perché esiste)

`getTableColumns()` governa la **griglia Filament** (UI, sort, filter inline).
`getXlsFields()` governa il **foglio Excel** della stessa lista: quali attributi/
accessor/relazioni esportare e con quale intestazione. Non è un dump del model
e non è la tabella: è il **contratto di export** del Resource.

Senza di esso `ExportXlsAction` lancia (metodo obbligatorio) e `export_xlsx`
produce 0 colonne. Con `[]` il canale sync dumpa tutti gli attributi Eloquent
(Xot/5.162) — vietato. Quindi: lista esplicita, sempre.

I filtri entrano come `$filters` (non come query builder): servono a scegliere
**quale catalogo dinamico** (rating dell'anno, criteri Performance) appendere
all'anagrafica fissa. Le **righe** le decide la query filtrata della lista;
le **colonne** le decide solo `getXlsFields`.


### Semantica delle entry

| Entry | Path cella (`data_get`) | Intestazione Excel |
|-------|-------------------------|-------------------|
| Chiave **intera** `0 => 'matr'` | valore `'matr'` | `TransArrayAction` su `{$page}.fields` |
| Chiave **stringa** `'ratings_by_id.52.xls_export_value' => 'Totale Punti'` | chiave | valore (bypassa Lang) |

Pipeline (canali parity-safe):

```
ListRecords (header export_xls / export_xlsx)
  → GetEffectiveTableFiltersAction (applied|deferred + Merge + query anni)
  → Resource::getXlsFields($filters)          ← QUESTO metodo (catalogo)
  → [A] CollectionExport (export_xls, sync)  |  [B] XotBaseExporter::resolveColumns (export_xlsx, job)
       path  = chiave stringa ? chiave : valore
       label = chiave stringa ? valore : TransArray(page.fields)
       cella = data_get($record, path)  (+ CollectionExport::castCell)
```

Regole:

1. **Resource = owner del catalogo host** (anagrafica + glue); pezzi di dominio
   nell’owner (anno → Ptv `GetAnno*`, rating → `RatingData::getXlsFieldsForYear`).
2. Senza filtri necessari (es. anno): restituire **solo anagrafica**, mai `[]`.
3. Path rating export: `ratings_by_id.{id}.xls_export_value` (+ `.pivot.note` se Select).
4. Eager: `ratings`, `ratings.children`, `ratingMorphs` (`XlsFieldsExporter::modifyQuery`).
5. Canali lazy/table che fanno `array_values` o saltano GetEffective **non** sono
   parity-safe (label esplicite perse / anno assente).

### Compila ≠ path Excel (stesso dominio, stringhe diverse)

| Contesto | Path | Label |
|----------|------|-------|
| Form Compila | `ratings.{id}.pivot.value` / `.note` | `RatingData::formFieldLabel` |
| Cella Excel | `ratings_by_id.{id}.xls_export_value` | stessa `formFieldLabel` (chiave stringa) |

Non è `getTableColumns()`: la tabella lista può omettere tot/importi; l’Excel del
catalogo rating li include perché sono criteri readonly nel pivot, non attributi host.

### Consequences

- Buono, perché un metodo spiega tutto l’Excel; Compila e export condividono
  **identità di dominio e label**, non la stessa stringa path.
- Cattivo, perché il formato misto confonde chi si aspetta solo `list<string>`.
- Neutro, perché i Resource flat (ICL, Progressioni base) usano solo chiavi intere.

### Confirmation

- Stub: `Modules/Xot/tests/Unit/Exports/ResourceWithXlsFieldsStub.php`
- Pest: `XotBaseExporterTest`, IR `GetXlsFieldsCompilaParityTest`
- PHPStan: Resource che espongono `getXlsFields`
- Memoria: `bashscripts/ai/wiki/memories/pdf-xls-export.md#export-xls-ratings-titles-filament-native`

## Inventario consumer (2026-11-25)

| Modulo / Resource | Pattern colonne | Dinamico |
|---|---|---|
| IR `IndennitaResponsabilitaResource` (+ STI figli) | list anagrafica + `RatingData::getXlsFieldsForYear` (assoc path→label) | anno/type da filtri |
| ICL `CondizioniLavoroResource` | solo list path host (`tot`, gg, …) | no |
| Progressioni `ProgressioniResource` | solo list path host (gg_*, perf) | criteri commentati |
| Ptv `BaseSchedaResource` | solo list path host | criteri commentati |
| Performance `Individuale*` | list host + nomi criterio come path + SaveTrans label | anno `stabi_repar_anno` |
| Performance `Organizzativa` / `IndividualeAdm` | solo list path host | no |

Dogfood riuso (ADR 0043): anno → Ptv `GetAnno*`; rating → `RatingData`; filtri export → Xot `GetEffective*`.
Performance ancora usa `Arr::get` + query criterio inline: candidato promozione a Data/Action owner Performance (non in questa ADR).

## Anti-pattern

- Inventare `totale_punti` / `importo_mese_*` come attributi host quando vivono sul pivot rating.
- `array_keys($fields)` per validare i path (rompe le entry a chiave intera): usare `is_string($k) ? $k : $v`.
- Filtrare rating con `classToAlias(FQCN)` sulla lista base STI.
- Leggere solo `tableFilters` ignorando deferred / anni query.
