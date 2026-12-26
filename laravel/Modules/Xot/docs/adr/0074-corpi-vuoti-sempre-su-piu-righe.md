---
title: "I corpi vuoti si scrivono sempre su più righe, mai `{}` in coda alla firma"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-16
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0074 corpo vuoto classe metodo costruttore {} su più righe Pint single_line_empty_body false leggibilità XotBaseDashboard"
---

# I corpi vuoti si scrivono sempre su più righe, mai `{}` in coda alla firma

## Context and Problem Statement

Nei moduli molte classi sono vuote per scelta: estendono una base Xot e ereditano tutto
(`class Dashboard extends XotBaseDashboard {}`). Lo stesso vale per i costruttori con property promotion
(`public function __construct(private Foo $foo) {}`). Il 2026-12-16 erano 655 file con un corpo `{}` sulla riga
della firma. Marco: «non fare `class Dashboard extends XotBaseDashboard {}`, per dare leggibilità».

La forma compatta non nasce da una scelta del progetto: la produce Pint. Il preset `laravel` attiva la regola
php-cs-fixer `single_line_empty_body`, che riduce `{\n}` a `{}`. Nessun `pint.json` (root e 7 moduli) la spegneva,
quindi ogni `pint` riscriveva i corpi espansi a mano. Come rendere la regola vera e stabile?

## Decision Drivers

* Leggendo il file si deve vedere subito dove la classe inizia e finisce, e che è vuota apposta; `{}` in coda a una
  firma lunga (extends + implements, o un costruttore con 5 dipendenze) si perde.
* Una sola forma per tutti i corpi: classe, interfaccia, trait, enum, metodo, costruttore.
* La regola non deve dipendere dalla memoria di chi scrive: il formatter deve produrla, un test deve verificarla.

## Considered Options

1. Correggere a mano i 655 file e lasciare il preset com'è.
2. Spegnere `single_line_empty_body` in ogni `pint.json` e lasciare che Pint espanda i corpi.
3. Mettere un commento segnaposto (`// ...`) in ogni corpo vuoto, così Pint non lo collassa.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Opzione 2 + segnaposto canonico sulle classi: `"single_line_empty_body": false` nelle `rules` di
`laravel/pint.json` e di ogni `pint.json` di modulo o tema. Con la regola spenta, `braces_position` del preset
porta la graffa di apertura a capo e Pint espande da solo i `{}` esistenti.

**Perché `// ...` e non solo le graffe su più righe?** Una classe stub senza membri è un contratto di ereditarietà:
«qui non c'è logica locale, tutto viene dalla base Xot». Il segnaposto `// ...` lo rende evidente a colpo d'occhio
(UX per chi legge il file: non sembra un corpo dimenticato o un merge incompleto). Altri commenti morti
(`//`, `// inherits`, `// empty`) non contano: confondono e non sono la forma condivisa. Metodi e costruttori
con promotion restano `{` + `}` su due righe, senza segnaposto (il corpo vuoto lì è ovvio dalla firma).

```php
class Dashboard extends XotBaseDashboard
{
    // ...
}

public function __construct(private Foo $foo)
{
}
```

L'opzione 1 si romperebbe al primo `pint`. L'opzione 3 da sola (commento senza spegnere la regola) non copre i
metodi e lascia collassare i nuovi file; la si adotta solo per le classi, sopra la regola Pint.

### Consequences

* Buono, perché la forma corretta la produce il formatter: chi lancia `pint` la ottiene senza pensarci.
* Buono, perché la stessa regola vale per i costruttori con promotion (stessa causa, stessa regola).
* Buono, perché `// ...` comunica l'intento (stub intenzionale) meglio di un corpo solo whitespace.
* Cattivo, perché la riformattazione una tantum tocca centinaia di file in 18 repo (solo spazi: nessun cambio di comportamento).
* Neutro: un nuovo `pint.json` di modulo o tema deve ripetere la riga; il gate lo segnala.

### Confirmation

Gate `laravel/Modules/Xot/tests/Unit/Architecture/EmptyBodyMultilineTest.php`: ogni `pint.json` ha
`single_line_empty_body: false`, nessun file di moduli, temi o `app/` ha un corpo `{}` sulla riga della firma, ogni
classe/interfaccia/trait/enum senza membri ha esattamente `// ...` (non altri commenti). Esclusi: `tests/`,
heredoc/nowdoc (fixture). Story `0411` (Pint) + `0412` (placeholder UX).
