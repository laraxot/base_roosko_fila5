# Manuale — Firma leggera documenti in Media (AF-8.10)

> Frammento da fondere in `docs/manuals/README.md`/`admin.md` allo
> snapshot (cap 100 .md per docs/: se il repo e al cap, fondere e
> non aggiungere file). Screenshot solo reali da app avviata:
> nessuno in questo lotto, da catturare al collaudo.

Documenti e firma stanno in Media, mai modulo Document separato.
**Modello firma mancante dichiarato**: nel censimento Media
(manuali 25/12) nessun modello/resource di firma risulta. Questo
lotto porta contratto, enum e gateway fail-closed, non un modello
inventato.

- `SignatureStatusEnum` (EnumTrait, lang it/en).
- `RecordDocumentSignatureGatewayAction` /
  `GetDocumentSignatureStatusGatewayAction`: senza modello vero
  (`DocumentSignature`/`Signature` candidati da censire) negano
  sempre; con modello, tenant/documento/hash SHA-256/nome/stato/
  idempotenza obbligatori schema-aware.

Firma leggera = nome, data/ora, hash del contenuto approvato.
Non e FEA/FEQ, nessun valore legale promesso: per quello serve
provider qualificato e decisione esplicita. Prossimo passo:
censire Media sui submodule montati, poi migration additiva del
modello vero dentro Media.

Cosa dire al cliente: solo cio che e collegato e collaudato.
"Da collegare" e una risposta onesta, mai sostituita da numeri o
stati di esempio sul percorso vero.

— Rat-Man 🐀
