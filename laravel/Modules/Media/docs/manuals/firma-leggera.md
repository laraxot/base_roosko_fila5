# Manuale — Firma leggera documenti in Media (AF-8.10)

> Frammento da fondere in `docs/manuals/README.md`/`admin.md` allo
> snapshot (cap 100 .md per docs/: se il repo è al cap, fondere e
> non aggiungere file). Screenshot solo reali da app avviata:
> nessuno in questo lotto, da catturare al collaudo.

Documenti e firma stanno in Media, mai modulo Document separato.

Novità top6 A: il modello vero ora esiste —
`Modules\Media\Models\DocumentSignature` con tabella
`document_signatures` (ditta, documento, nome firmatario, hash
SHA-256, stato, chiave idempotenza, data/ora firma). Prima il
gateway era fail-closed perché il modello mancava (dichiarato
nel top5); ora il contratto è completo nel codice.

Ma attenzione, onestà prima di tutto: **il gateway resta spento
finché env e boot non sono provati** — modulo montato, migration
applicata, connection `media` configurata e test Pest eseguiti.
Finché quel collaudo non passa, al cliente si dice "da
collegare", mai "firmato" inventato.

- `SignatureStatusEnum` (EnumTrait, lang it/en): in attesa,
  firmato, rifiutata, scaduta, revocata.
- `RecordDocumentSignatureGatewayAction` /
  `GetDocumentSignatureStatusGatewayAction`: tenant, documento,
  hash, nome, stato e idempotenza obbligatori; stessa chiave e
  stesso hash = già registrata, hash diverso = negata.
- Firma leggera = nome, data/ora, hash del contenuto approvato.
  Non è FEA/FEQ, nessun valore legale promesso: per quello serve
  provider qualificato e decisione esplicita.

Cosa dire al cliente: solo ciò che è collegato e collaudato.
"Da collegare" è una risposta onesta, mai sostituita da numeri o
stati di esempio sul percorso vero.

— Rat-Man 🐀
