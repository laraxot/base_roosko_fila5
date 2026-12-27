# Manuale guest — UI

## Chi sei come guest
Sei un visitatore non autenticato di una base Laraxot. UI è la
libreria di componenti/design system (Blade, Livewire, Filament):
non ha pagine, pannelli, policy (`app/Policies` assente, verificato
26 dicembre 2026) né funzioni proprie per te.

## Cosa puoi fare davvero
- Usare le pagine pubbliche della base ospite (es. accesso,
  registrazione se la base la espone): i campi, bottoni e messaggi
  che vedi possono essere componenti UI, ma la funzione è della
  base/User, non di UI.
- Beneficiare di icone, traduzioni (`lang/it`) e componenti coerenti
  nelle schermate pubbliche.

## Cosa NON puoi fare
- Nessuna amministrazione UI da guest o da utente normale: il vero
  utilizzatore è lo sviluppatore/superadmin che compone i componenti
  (vedi [superadmin.md](superadmin.md)).
- Accessibilità e temi chiaro/scuro sono dichiarati ma da verificare
  componente per componente: non promessi in questo manuale.

## Screenshot da catturare
1. Pagina di accesso pubblica con componenti UI — guest, dati demo.
2. Form pubblico con errori di validazione — guest.
3. Stessa pagina in tema chiaro e scuro, solo se la base li espone.
Nessuno screenshot referenziato: `docs/manuals/` contiene solo i
4 manuali, nessun asset verificato (26 dicembre 2026).

## Manuali collegati
- [Indice](README.md) · [Utente](user.md) · [Admin](admin.md) · [Superadmin](superadmin.md)
