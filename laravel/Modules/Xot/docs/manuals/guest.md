# Manuale guest — Xot

## Chi sei come guest
Sei un visitatore non autenticato. Xot è la fondazione Laraxot
(classi base `XotBase*`, trait, contratti, convenzioni): non ha
utente finale e nessuna funzione di dominio per te.

## Cosa puoi fare davvero
- Vedere la schermata di login del pannello della base (screenshot
  reale esistente: `docs/manuals/assets/login.webp`, indice
  `docs/manuals/screenshots.json`) e autenticarti se hai
  credenziali di amministrazione.

## Cosa NON puoi fare
- Nessun accesso a moduli, cache, log, sessioni, health, setting o
  comandi artisan da guest: sono superfici admin
  (vedi [admin.md](admin.md)).
- Nessuna policy/ruolo guest proprio di Xot dimostrato: identità e
  permessi sono di User/base.
- L'esito esatto su URL admin da guest (redirect o negato) dipende
  dalla base: **da verificare a app accesa**.

## Screenshot
Esistente e referenziabile: `assets/login.webp` (login pannello).
Da catturare: URL admin Xot aperto da guest (esito reale), solo se
diverso dal login già fotografato. Non usare mockup.

## Manuali collegati
- [Indice](README.md) · [Utente](user.md) · [Admin](admin.md) · [Superadmin](superadmin.md)
