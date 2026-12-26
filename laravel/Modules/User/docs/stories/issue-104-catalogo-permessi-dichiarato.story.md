---
title: "Catalogo dei permessi dichiarato e matrice ruolo-permesso"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/104
status: blocked
date: 2026-12-11
module: User
related:
  - https://github.com/laraxot/module_quaeris_fila5/issues/72
  - https://github.com/laraxot/module_quaeris_fila5/issues/120
---

# Issue #104 — Catalogo dei permessi dichiarato e matrice ruolo-permesso

## Contesto

REQ-20 (numerazione mappa gara: REQ-18) chiede minimo privilegio e need-to-know. La
risposta in gara è la **matrice ruolo → permesso**, non il nome del pacchetto. Oggi la
matrice non è producibile come contratto: `HasSpatiePermission::hasPermissionToOrCreate()`
(`Modules/User/app/Models/Traits/HasSpatiePermission.php:14`) crea il permesso al primo
controllo. Non è un buco di sicurezza — creare non concede — ma il catalogo è un effetto
collaterale: un refuso crea un nome nuovo che nessuno ha e il controllo fallisce in
silenzio. Già fatto in precedenza e ricontrollato qui: comando di sola lettura
`user:permission-matrix` (con `--csv`), rimozione dei `*_doctors` dal seeder canonico.

Misure di questo batch (2026-12-11): 189 chiamate fuori dal trait; 168 nomi letterali
distintivi in 38 file (tutte le chiamate usano letterali, multilinea incluse); il seeder
canonico ne dichiara 23; **divario 145**.

## Decisione

Decision doc: `Modules/User/docs/permessi-catalogo-dichiarato.md`. Piano in due fasi
(quello dell'issue): (1) dichiarare il catalogo completo nel seeder — Appendice A del
decision doc elenca i 145 nomi mancanti; (2) sostituire `hasPermissionToOrCreate` con
`hasPermissionTo` a ondate per modulo, così un nome assente è eccezione visibile e non
riga nuova. Ruoli capitolato proposti: gestore, rilevatore, supervisore, lettore, con
bypass `super-admin`/`{modulo}::admin` (`XotBasePolicy::before()`) dichiarato a parte.
Serve approvazione della matrice **prima** di seminare (riconciliazione epic): per
questo la Fase 1 non è stata eseguita in questo batch.

## Implementazione (in questo batch)

- `laravel/Modules/User/docs/permessi-catalogo-dichiarato.md` — decision doc con stato
  misurato, piano Fase 1/Fase 2, ruoli proposti, Appendice A generata (145 nomi).
- `laravel/Modules/User/tests/Unit/Issue104PermissionCatalogDriftTest.php` — test di
  drift statico (codice `app/` di tutti i moduli vs `PermissionSeeder.php`).
  **Rosso atteso** finché la Fase 1 non è mergiata: è il suo criterio di accettazione.
- Story presente.

Non eseguito (decisione gate): aggiunta dei 145 nomi al seeder, sostituzione dei 189
siti, cancellazione di `PermissionsSeeder`/`RolesSeeder` plurali. Nessuna modifica al
trait o alle policy.

## Verifica (integrazione centrale)

1. `php -l` sul test — già eseguito: OK.
2. Dopo l'approvazione e la Fase 1: Pest sul DB usa-e-getta atteso verde;
   prima della Fase 1 il secondo caso deve fallire elencando i 145 nomi (prova che
   il test misura davvero).
3. PHPStan senza `--level` e Pint sui file toccati.
4. `php artisan user:permission-matrix` in produzione per allegare la matrice all'offerta.

## Residuo

Approvazione committente della matrice → Fase 1 → Fase 2 a ondate. Issue non chiudibile
in questo batch per gate decisionale esplicito dell'epic.
