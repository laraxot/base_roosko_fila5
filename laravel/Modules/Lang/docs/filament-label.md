---
issues: []
discussions: []
title: "Gestione automatica delle label in Filament tramite LangServiceProvider"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "AutoLabel etichette filament chiave dal chiamante make lang modello collegato relation_manager sections heading segnaposto"
related:
  - "./italian-text-refined-audit-report.md"
---
# Gestione automatica delle label in Filament tramite LangServiceProvider

## Funzionamento
- LangServiceProvider applica automaticamente la label corretta tramite AutoLabelAction a tutte le colonne, actions e fields Filament.
- Non serve mai usare ->label(): la label viene ricavata dalla chiave di traduzione secondo convenzione.
- Se la traduzione non esiste, il sistema può crearla o segnalarla (fallback).

## Pattern
- Label, heading, help e placeholder SOLO in file di traduzione modulo.
- Convenzione chiavi: `modulo.resource.fields.campo.label` o `modulo.resource.actions.azione.label`.
- Nessuna label hardcoded nei file Filament.

## Anti-pattern
- Uso di ->label() nei componenti Filament.
- Label hardcoded.

## Test di regressione
- Test statico che cerca ->label( nei file Filament.
- Test che verifica la presenza di tutte le chiavi di traduzione.

## Collegamenti
- [docs root](../../../../project_docs/actions.md)
- [docs Xot](../../../Xot/project_docs/MODULE_NAMESPACE_RULES.md)
# Gestione automatica delle label in Filament tramite LangServiceProvider

## Funzionamento
- LangServiceProvider applica automaticamente la label corretta tramite AutoLabelAction a tutte le colonne, actions e fields Filament.
- Non serve mai usare ->label(): la label viene ricavata dalla chiave di traduzione secondo convenzione.
- Se la traduzione non esiste, il sistema può crearla o segnalarla (fallback).

## Pattern
- Label, heading, help e placeholder SOLO in file di traduzione modulo.
- Convenzione chiavi: `modulo.resource.fields.campo.label` o `modulo.resource.actions.azione.label`.
- Nessuna label hardcoded nei file Filament.

## Anti-pattern
- Uso di ->label() nei componenti Filament.
- Label hardcoded.

## Test di regressione
- Test statico che cerca ->label( nei file Filament.
- Test che verifica la presenza di tutte le chiavi di traduzione.

## Collegamenti
- [docs root](../../../../docs/actions.md)
- [docs Xot](../../../Xot/docs/MODULE_NAMESPACE_RULES.md)
- [docs root](../../../../../docs/actions.md)
- [docs Xot](../../../xot/docs/module_namespace_rules.md)

## Da quale file arriva un'etichetta (verificato 2026-12-09)

* La chiave nasce dalla **classe che chiama `make()`** (`GetTransKeyAction` sul frame chiamante), non dalla pagina:
  `WorkerSection` → `ptv::worker_section`; il form di modifica di SchedaDip → `progressioni::scheda_dip_form` (non
  `scheda_form`); un relation manager → il lang del **modello collegato** (`PesiRelationManager` → `progressioni::pesi`).
* Lo stesso file serve anche alla lista di quel modello: testi propri del relation manager in una chiave propria
  (`relation_manager.heading/description`), non in `table.*` (story Progressioni 0058).
* Titoli di sezione: `sections.{nome}.heading`; un valore uguale al nome non si applica (story Lang 0031), quindi
  "lavoratore", "qua", "rep" restano grezzi finche' non si scrive il testo vero.
* In locale ogni visita (anche `Livewire::test`) puo' scrivere voci e creare file (`compila_scheda_po.php`): e'
  voluto. **Mai cancellare voci o file lang** (ADR Lang 0008): un valore inutile diventa `''`, meglio un valore vero
  (`'placeholder' => 'mario@example.com'`).
* Mai `->label('...')` nel codice: un altro agente l'ha rimesso nei relation manager, la guardia
  `Progressioni/tests/Unit/Filament/PesiRelationManagersShowOnePesoTest.php` lo blocca.
