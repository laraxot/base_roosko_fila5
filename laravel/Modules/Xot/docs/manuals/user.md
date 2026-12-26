# Xot — manuale utente normale

## Scopo

Dichiarare onestamente: l'utente normale **non interagisce con Xot**.
È il modulo base sotto tutti gli altri; le schermate che l'utente
vede ogni giorno appartengono ai moduli di dominio (WorkOrder,
Warehouse, Billing, Customer…).

## Accesso

Nessuno diretto. L'unica schermata comune a tutti è il login del
pannello della base. Nella ricognizione del 23 dicembre risultava uno
screenshot reale `docs/manuals/assets/login.webp`: esistenza da
riverificare nel repo prima di linkarlo (limite GitHub 429 in questa
passata).

## Operazioni

Nessuna operazione propria. Se una schermata di dominio non funziona,
il problema si segnala all'admin della base con: schermata, azione
tentata, messaggio d'errore e ora. Non si risolve «in Xot» e l'utente
non deve conoscere nomi di classi base.

## Cosa non può fare

Tutto ciò che riguarda configurazione, moduli, cache, log e
convenzioni: sono strumenti di admin e superadmin.

## Errori frequenti

- Attribuire a Xot funzioni di dominio che stanno nei moduli
  verticali (es. «la commessa è in Xot»: no, è in WorkOrder).
- Chiedere all'utente finale di svuotare cache o controllare moduli:
  è lavoro dell'admin della base.

## Screenshot

Nessuno nuovo da catturare per questo ruolo. Se `login.webp` e
`front-office-home.png` esistono davvero in `docs/manuals/assets/`,
restano gli unici pertinenti; verificarli e indicizzarli in
`screenshots.json`.
