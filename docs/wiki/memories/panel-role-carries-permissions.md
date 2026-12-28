---
title: "Il ruolo che apre un pannello può portare permessi"
type: memory
created: 2026-12-28
updated: 2026-12-28
qmd: "ruolo pannello weighing admin permessi seeder matrice ruoli accettazione bilance audit crawl per ruolo"
---

# Il ruolo che apre un pannello può portare permessi

## Cosa è successo

La matrice dei ruoli diceva che l'accettazione legge le bilance e basta. In realtà poteva crearle ed eliminarle: per entrare nel pannello serve il ruolo `weighing::admin`, e `WeighingPermissionSeeder` gli dava tutti i permessi del modulo (base #37). I test della matrice erano verdi perché guardavano solo il ruolo operativo.

## Cosa fare

- Provare i permessi con **tutti** i ruoli che l'utente ha davvero, quello operativo e quelli dei pannelli.
- Eseguire `RooskoPermissionSeeder` dopo i seeder dei moduli: svuota i ruoli di pannello.
- Per un controllo completo, aprire ogni indirizzo dei pannelli con ogni ruolo e confrontare con la matrice in `laravel/Modules/Roosko/docs/README.md`.
