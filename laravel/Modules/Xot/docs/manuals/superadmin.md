# Xot — manuale superadmin / sviluppatore

## Scopo

Definire il contratto comune Laraxot: ogni modulo eredita classi
base, provider e convenzioni da Xot, così i mattoncini restano
coerenti tra basi diverse.

## Accesso

Codice: `app/` con Actions, Contracts, Datas, Enums, Filament
(Actions/Blocks/Builders/Clusters/Filters/Forms/Infolists/Tables/
Widgets), Models (`XotBaseModel`, `XotBaseUuidModel`, `XotBasePivot`,
`XotBaseTreeModel`, `Extra`), Providers, Traits, ValueObjects —
struttura dichiarata nella ricognizione del 23 dicembre, da
riverificare sul remoto (429 in questa passata).
Documentazione: `docs/00-index.md`, `docs/xotbase-extension-rules.md`,
`docs/contracts/`, `docs/wiki/`, `annotations.md`.

## Operazioni (nomi reali)

- Creare un modulo estendendo `XotBaseServiceProvider` e le classi
  base; mai partire da zero duplicando convenzioni.
- Rispettare naming, strict typing e struttura path dei moduli
  (`docs/struttura-path-moduli.mdc`).
- Prototipi obbligatori: enum di dominio come
  `enum XEnum: string implements HasColor, HasIcon, HasLabel` con
  `EnumTrait` e traduzioni; niente `Http/Controllers` nei moduli
  (back office Filament, front office Folio+Volt, webhook come
  Action invocabile).
- Aggiornare contratti e ADR in `docs/` quando cambia una
  convenzione: una convenzione cambiata solo nel codice è un debito.

## Cosa non può fare

- Mettere logica di dominio in Xot.
- Rompere il contratto base senza aggiornare tutti i moduli che lo
  ereditano (e dichiararlo nelle note di rilascio della base).

## Errori frequenti

- Docs con duplicati e nomi storici (`CHANGELOG.MD`/`changelog.MD`,
  cartelle `parcheggio/`, manuali storici doppi): consolidare nel
  second brain con nomi semantici, rispettando il tetto di 100 file
  `.md` ricorsivi in `docs/` per modulo/tema.
- Screenshot manuali datati: indice `docs/manuals/screenshots.json`
  da tenere allineato a ogni ricattura.
- Dettaglio `composer.json`/`app/` non riverificato: chiudere la
  verifica alla prossima finestra GitHub prima di dichiarare Xot
  «al top».

## Screenshot

Reali dichiarati in `docs/manuals/assets/` (vedi admin.md): nessuna
schermata nuova finché il pannello non cambia; verificare esistenza
e freschezza prima del push.
