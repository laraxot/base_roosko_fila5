---
title: "Architettura modulare: il repo del modulo è la fonte"
type: rule
created: 2026-12-26
updated: 2026-12-26
qmd: "architettura modulare nwidart repo modulo fonte riallineare base test nel modulo azioni spatie data enum connessione label"
---

# Architettura modulare

## Il repo del modulo è la fonte

Ogni cartella `laravel/Modules/<Modulo>` è la copia di `laraxot/module_<modulo>_fila5`, branch `dev`. Lo stesso vale per `laravel/Themes/TwentyOne` (`laraxot/theme_twentyone_fila5`).
- Si corregge **nel repo del modulo**, con la sua issue, e poi si riallinea il base.
- Una modifica fatta solo nel base va persa al prossimo riallineamento, e gli altri progetti non la ricevono.
- I moduli condivisi (Xot, User, Tenant, …) devono restare agnostici: niente codice specifico di Roosko.

### Riallineare il base

```bash
cd base_roosko_fila5
M=Waste; m=waste; W=$(mktemp -d)
git -C ../module_${m}_fila5 archive HEAD | tar -x -C $W
# 1. elimina dal base i file che il modulo non ha più
comm -13 <(cd $W && find . -type f -o -type l | sed 's|^\./||' | sort) \
         <(git ls-files laravel/Modules/$M | sed "s|^laravel/Modules/$M/||" | sort) \
  | sed "s|^|laravel/Modules/$M/|" | xargs -r -d '\n' git rm -q --
# 2. copia il resto e ripristina i permessi (vedi la regola git)
cp -a $W/. laravel/Modules/$M/
```

Dopo il riallineamento:
- verifica che non ci siano marcatori di conflitto;
- lancia `php -l` sui file cambiati, la suite del modulo e PHPStan;
- fai il commit nel base citando le issue dei moduli.

Se un file del modulo non compare in `git status`, controlla `git check-ignore -v <file>`. Un `.gitignore` del base può nascondere file che il modulo versiona ([memoria](../memories/base-gitignore-hid-module-files.md)).

## Test

- I test stanno in `laravel/Modules/<Modulo>/tests` (Pest). **Non** si usa `laravel/tests/`.
- Ogni modulo ha il suo `TestCase` su `XotBaseTestCase`. Lo schema si prepara con `XotModuleSchema::ensure(...)`, il database con `prepareSharedSqliteForTesting()`.
- Un test che dipende da un modulo opzionale salta quel caso quando il modulo è spento. Non fallisce e non viene cancellato.

## Regole di codice

- **Logica di business** solo in azioni `spatie/laravel-queueable-action`: niente Service, niente Job.
- **DTO** con `spatie/laravel-data`; stati come enum con `canTransitionTo()`.
- **Classi base:**
  - modelli: `BaseModel` del modulo, che estende `XotBaseModel`;
  - risorse e pagine Filament: classi `XotBase*`, mai le classi Filament direttamente;
  - policy: `XotBasePolicy`, oppure `UserBasePolicy` con i trait di `Xot\Models\Policies\Concerns`.
- **Etichette** solo da `lang/{it,en}`, mai `->label()`.
- **Connessioni:** una per modulo. Le chiavi esterne tra moduli sono colonne indicizzate senza vincolo.
- **Tipi:** `mixed` solo come ultima spiaggia. Prima tipi precisi, contratti, generics e array shape, poi validazione dei dati esterni ([memoria](../memories/source-first-before-fix.md)).
- **DRY e KISS:** prima di scrivere, cerca se esiste già. Una regola o una funzione ha una sola fonte.

## Tema

Nel tema niente pagine specifiche di un modulo né varianti per lingua: si usa la pagina generica `[container0]`. Vedi [`Themes/TwentyOne/docs/no-predict-specific-pages.md`](../../../laravel/Themes/TwentyOne/docs/no-predict-specific-pages.md).
