# Manuali Xot

Xot è la fondazione di Laraxot: classi base `XotBase*`, trait,
contratti e convenzioni che ogni modulo eredita, così tutti i
mattoncini si incastrano allo stesso modo. **Non ha un utente finale
di dominio**: chi lo usa sono l'amministratore della base e lo
sviluppatore Laraxot.

## Stato: reale e da verificare

- **Reale (staging/README 23 dicembre 2026)**: classi base
  `XotBaseModel`, `XotBaseUuidModel`, `XotBasePivot`,
  `XotBaseMorphPivot`, `XotBaseTreeModel` (più `BaseModel`,
  `BaseTreeModel`, `BaseMorphPivot`); trait e meccanismi trasversali
  (`InteractsWithExtra`, `Extra`); modelli di piattaforma (`Module`,
  `Cache`, `CacheLock`, `Log`, `Session`, `Feed`,
  `InformationSchemaTable`, misure Pulse, storia health check);
  `helpers/`, `stubs/`, `packages/`.
- **Da riverificare**: dettaglio di `app/`, `docs/` e `composer.json`
  (la ricognizione si era fermata a root e `app/Models/` per limite
  GitHub 429, e anche questa passata è stata fermata dal 429);
  esistenza e freschezza degli screenshot in `docs/manuals/assets/`
  con indice `screenshots.json`, e dei manuali storici
  `manuale-utente.md`/`user-manual.md` citati nella ricognizione:
  se esistono, consolidarli in questi quattro file invece di tenere
  doppioni.
- Branch di lavoro dichiarato `dev`; branch di default da verificare
  prima di ogni push.

## Confini (cosa non sta qui)

- **Niente dominio**: clienti, commesse, magazzino e fatture stanno
  nei loro moduli. Se una regola vale per un solo mestiere, non sta
  in Xot.
- **Non è l'interfaccia**: componenti e tema stanno in UI e nei temi
  (es. Sixteen); Xot dà le basi su cui si appoggiano.
- Non sostituisce Laravel o Filament: li specializza con le
  convenzioni Laraxot (prototipi di enum, provider, struttura path).

## Chi interagisce davvero

| Tipo | Chi è | Perché |
|---|---|---|
| Utente normale | **Nessuno: non interagisce** | Xot non espone funzioni di dominio all'utente finale |
| Admin | Amministratore della base | Pannello Xot: moduli, cache, log, sessioni, health, setting |
| Superadmin | Sviluppatore Laraxot | Classi base, convenzioni, contratti, estensioni |

- [user.md](user.md) · [admin.md](admin.md) · [superadmin.md](superadmin.md)

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/check-docs-cap.py` da eseguire prima di ogni push che tocca `docs/`.
