---
title: "Etichette Segnaposto Nei File Di Lingua"
type: guide
module: Lang
tags: [i18n, lang, label, filament, autolabel]
created: 2026-12-23
updated: 2026-12-23
qmd: "etichette segnaposto label uguale al nome del campo check-lang-label-segnaposto correggi baseline AutoLabelAction"
issues: [1284]
discussions: []
related:
  - ./stories/0031-label-uguale-al-nome-del-campo.story.md
  - ./stories/0066-autolabel-non-scrive-segnaposto-a-ogni-visita.story.md
---

# Etichette segnaposto nei file di lingua

## Cos'e'

Una voce `'label' => 'nome_campo'` il cui valore e' **uguale alla chiave che la
contiene**:

```php
'fields' => [
    'submitdate' => [
        'label' => 'submitdate',   // segnaposto
    ],
],
```

La scrive `AutoLabelAction` in locale quando la traduzione manca (voluto,
story 0066). A runtime non viene applicata (story 0031): al suo posto si vede
l'etichetta che Filament ricava dal nome **inglese** del campo («Submitdate»),
anche nel pannello italiano e tedesco. Quindi non e' un testo rotto a vista, e'
una traduzione che manca.

## Il controllo

`.github/check-lang-label-segnaposto.php`, senza vendor ne' Laravel. Legge i
file con il tokenizzatore e **non li esegue**: un file che non e' un letterale
`return [...]` di soli dati (per esempio chi chiama `merge_translation_files()`)
e' contato come "non letto" e non viene toccato.

| Comando | Cosa fa |
|---|---|
| `php .github/check-lang-label-segnaposto.php` | gate: nessun file puo' avere piu' segnaposto di `.github/lang-label-segnaposto-baseline.txt`; l'elenco puo' solo accorciarsi |
| `... --conta` | conteggio per file, per modulo e lingua, totale |
| `... --correggi=Quaeris --prova` | elenca cosa correggerebbe e perche', e cosa resta e perche' |
| `... --correggi=Quaeris` | scrive i testi certi cambiando **solo** i valori delle etichette (il resto del file resta identico, commenti compresi) |
| `... --aggiorna-baseline` | riallinea l'elenco dopo una correzione |

Gira in `guard.yml` e in `.github/local-ci.sh`, con i suoi test in
`bin/test-check-lang-label-segnaposto.py` (alberi sintetici).

Perimetro: `laravel/Modules/<Modulo>/lang/<lingua>/<gruppo>.php`. Solo `label`:
`placeholder`, `helper_text` e `description` uguali alla chiave sono un altro
debito (story 0066) e qui non si contano.

## Quando la correzione e' certa

Nella stessa lingua e nello stesso modulo:

1. **Stessa chiave, stessa sezione.** Se tutte le etichette vere che il modulo
   usa gia' per `fields.col_size` dicono la stessa cosa («Dimensione colonna»),
   quella e' la traduzione. E' il caso del plurale (`question_charts.php`) che
   ha il segnaposto e del singolare che ha il testo.
2. **Parola ovvia**, da una tabella corta dentro lo script (`PAROLE_OVVIE`) per
   italiano, inglese e tedesco: `id`, `email`, `width`, `title`, `created_at`,
   le azioni `save`, `delete`, `edit`... Solo nomi il cui significato non cambia
   con la schermata. Vale anche quando il modulo usa due testi diversi
   («ID»/«Id»).

Non si correggono mai:

- le chiavi in `ESCLUSE`: le voci del menu utente `actions.billing/profile/register/logout`
  (cercate nel namespace della pagina da `AutoLabelAction`: e' un altro difetto
  della #1284, vanno tolte, non tradotte) e i nomi generici `fields.label`,
  `fields.value`, `fields.create`;
- i codici di domanda LimeSurvey (`739792X1740X40912`): il testo sta nel
  questionario, non nel file di lingua;
- le chiavi che nel modulo hanno due o piu' testi diversi, e quelle che il
  modulo non traduce da nessuna parte. Il significato di un campo che non si
  conosce non si inventa.

## Misura (Quaeris, 2026-12-23)

Prima: 2.529 etichette segnaposto nel modulo (it 1.260, en 986, de 283).
Corrette 692 (488 dalla stessa chiave nel modulo, 204 parole ovvie). Restano
1.837:

| Motivo | Voci |
|---|---|
| codice di domanda LimeSurvey | 658 |
| nessuna traduzione nel modulo | 563 |
| due o piu' testi diversi nel modulo | 353 |
| voci del menu utente (AutoLabel) | 241 |
| nomi generici esclusi | 22 |

Tutto il monorepo: 3.946 prima, 3.254 dopo, in 421 file; 22 file non letti.
Numeri riproducibili con `--conta` e `--correggi=Quaeris --prova`.

## Chi aggiunge un campo

Scrive l'etichetta vera nelle tre lingue. Se il gate segnala un file con piu'
segnaposto dell'elenco, la correzione e' il testo, non `--aggiorna-baseline`.
