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
