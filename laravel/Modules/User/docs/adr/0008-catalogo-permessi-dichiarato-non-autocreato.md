---
title: "ADR — Il controllo di un permesso non crea il permesso"
type: decision
created: 2026-12-15
status: "accepted"
date: 2026-12-15
module: User
decision-makers: [User module owner]
updated: 2026-12-15
qmd: "hasPermissionToOrCreate findOrCreate catalogo permessi dichiarato PermissionDoesNotExist fail-closed auto_create_missing"
---

# Il controllo di un permesso non crea il permesso

## Context and Problem Statement

`HasSpatiePermission::hasPermissionToOrCreate()` chiamava `Permission::findOrCreate()` prima di verificare. La tabella
`permissions` si popolava con qualunque stringa una policy controllasse, in produzione, al primo controllo: un refuso creava una
riga nuova e il controllo falliva in silenzio (laraxot/module_quaeris_fila5#104, REQ-18). Il fix del 2026-11 (`4362e42d5c`) era nato
per evitare il 500 `PermissionDoesNotExist` quando il catalogo non era seminato. Dal 2026-12-11 il catalogo e' dichiarato: `PermissionSeeder`
contiene tutti i nomi letterali controllati e `Issue104PermissionCatalogDriftTest` fallisce se ne manca uno.

## Decision Drivers

- Il catalogo dei permessi e' un contratto dichiarato, non un effetto collaterale.
- Nessun 500 per un permesso non seminato: i controlli sono su policy, in ogni richiesta.
- Negare un permesso che nessuno possiede ha lo stesso esito della vecchia creazione: nessun accesso concesso o tolto.
- Il modulo e' condiviso con altri progetti che possono non avere seminato il catalogo.

## Considered Options

- Sostituire `hasPermissionToOrCreate` con `hasPermissionTo` nei 170 punti di chiamata: ogni permesso non seminato diventa un 500.
- Lasciare la creazione: il catalogo continua a crescere per refusi.
- Spegnere la creazione senza interruttore: un progetto che non ha seminato non ha un modo di tornare indietro.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Il metodo resta (nome compreso, per non toccare `UserContract` e le 170 chiamate) ma non crea piu' il permesso di default: chiama
`hasPermissionTo()`, cattura `PermissionDoesNotExist`, scrive un solo `Log::warning` per guard e permesso e nega. La creazione
storica e' dietro `config('permission.auto_create_missing')` (`PERMISSION_AUTO_CREATE_MISSING`), `false` di default.

### Consequences

- La tabella `permissions` smette di crescere per refusi; un permesso non dichiarato si vede nel log.
- Un permesso nuovo, non ancora seminato, non compare nell'editor dei ruoli finche' non si esegue il seeder: l'accesso resta
  negato, e' un costo operativo, non di sicurezza.
- Un progetto che condivide il modulo e non ha seminato il catalogo ripristina il comportamento con
  `PERMISSION_AUTO_CREATE_MISSING=true`.

### Confirmation

`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php`: di default non crea, non lancia, nega, una riga di log;
con la chiave accesa crea come prima. `Issue104PermissionCatalogDriftTest` tiene il catalogo allineato alle policy.
Test scritti, non eseguiti in questo giro (nessun Pest).
