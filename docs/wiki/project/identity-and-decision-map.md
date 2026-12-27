---
title: "Roosko — identità del progetto e mappa delle decisioni"
type: project
created: 2026-12-26
updated: 2026-12-27
qmd: "roosko identita progetto invarianti decisioni prese aperte rifiuti impianto rentri fir lineage"
---

# Roosko — identità del progetto e mappa delle decisioni

## Cos'è

Roosko è il gestionale di un impianto di trattamento e cernita dei rifiuti, pericolosi e non. Segue ogni unità di rifiuto lungo tutto il percorso:
1. arrivo con FIR e pesata;
2. etichetta QR o RFID;
3. stoccaggio in una posizione mappata e autorizzata;
4. lavorazione che produce nuove unità legate alle origini;
5. uscita (End of Waste, recupero, smaltimento).

Registro di carico e scarico e trasmissioni RENTRI escono dal lavoro di piazzale, senza ribattere i dati in ufficio. Dettagli: [`PRODUCT.md`](../../../PRODUCT.md), [`SPEC.md`](../../../laravel/Modules/Roosko/docs/SPEC.md).

Utenti: operatore di piazzale (palmare, guanti, scansione), ufficio pesa e accettazione, responsabile tecnico (conformità), amministratore (configurazione dell'impianto), cliente (area riservata).

## Architettura in una riga per modulo

Monolite modulare Laraxot: Laravel 13, Filament 5, `nwidart/laravel-modules`, PHP 8.4. Ogni modulo è un repo `laraxot/module_<nome>_fila5` con il suo pannello in `/{modulo}/admin`.

- **Generici, riusabili fuori dai rifiuti:** Labeling (identificatori, etichette), Weighing (bilance, pesate), Warehouse (magazzini, posizioni, movimenti), Processing (lavorazioni, bilancio di massa, lineage).
- **Normativi:** Waste (EER, autorizzazioni, FIR, registri), Rentri (client delle API RENTRI).
- **Prodotto:** Roosko orchestra tutti gli altri.
- **Condivisi Laraxot:** Xot (basi), User, Tenant, Lang, Geo, UI, Media, Job, Activity, Notify, Cms, Gdpr.
- **Tema pubblico:** TwentyOne.
- **Moduli spenti in `modules_statuses.json`** (presenti ma non caricati): AI, Blog, Comment, Event, Mobile, Rating, Seo.

## Invarianti (se le rompi, il progetto non è più Roosko)

1. **La storia è immutabile:** registro, movimenti e lineage non si modificano, si rettificano.
2. **Prima l'autorizzazione:** un contenitore non entra in un'area che l'autorizzazione dell'impianto non consente per quel codice EER o quella quantità. L'interfaccia non permette ciò che la legge vieta.
3. **Ogni unità d'uscita porta la quota di ogni origine**, anche attraverso più lavorazioni.
4. **I moduli generici non conoscono i rifiuti:** il dominio normativo sta in Waste e Rentri, l'orchestrazione in Roosko.
5. **Logica di business solo in azioni Spatie queueable:** niente Service, niente Job. DTO con spatie/laravel-data, stati come enum con `canTransitionTo()`.
6. **Nessuna etichetta scritta nel codice (`->label()`):** tutto da `lang/{it,en}`, l'italiano è la lingua principale.
7. **Una connessione per modulo:** le chiavi esterne tra moduli sono colonne indicizzate senza vincolo.
8. **Le policy chiudono per difetto:** un'abilità non dichiarata è negata (vedi [memoria](../memories/filament-undeclared-abilities-allowed.md)).

## Decisioni prese

| Decisione | Perché | Riferimento |
|---|---|---|
| Il repo del modulo è la fonte; il base è una copia riallineata | ogni modulo serve più progetti | [regola](../rules/modular-architecture.md) |
| `composer.lock` dell'app versionato | CI e produzione installano le versioni provate; il bundle del tema compilato in CI coincide con quello committato | base #15 |
| PHPStan su tutto `Modules` (app e test) a zero, in CI | ogni nuova segnalazione si corregge alla sorgente; plugin ufficiale di Pest per tipare i test | base #29 |
| PHPStan esclude i moduli spenti, ricavandoli da `modules_statuses.json` | non hanno autoload nell'app; si verificano nel loro repo | base #30 |
| Controllo CI contro i marcatori di conflitto | un merge con conflitti non risolti era arrivato nel base | base #30, [memoria](../memories/conflict-markers-in-base.md) |
| Asset versionati nel `public/` di moduli e tema, serviti via symlink | niente copia (`npm run copy` non serve più) | [regola](../rules/public-assets-symlinks.md) |
| Niente `laravel/tests/`: i test stanno nel modulo | il modulo porta con sé i suoi test | [regola](../rules/modular-architecture.md) |
| Niente git hook: i controlli automatici sono GitHub Actions | gli hook «creano solo rogne» | [regola](../rules/git-workflow.md) |
| `restore` e `forceDelete` negati nelle 28 policy di dominio | Filament consentiva le abilità non dichiarate | xot #160 |
| Segreti da ruotare prima della produzione; la storia git non si riscrive | forward-only | base #13 |
| TCPDF < 7: si aspetta html2pdf; nei PDF nessuna risorsa remota scelta dall'utente | non c'è un aggiornamento applicabile | base #19 |
| **Più impianti in una sola installazione:** dati separati per impianto, ogni utente vede solo i suoi impianti | decisione di Marco del 27/12/2026 | base #18, story Roosko 07 |
| **Area clienti:** il cliente propone le modifiche a numero RENTRI e stato del cantiere, l'impianto le approva | decisione di Marco del 27/12/2026 | base #16, story Roosko 08 |
| Si tengono i 7 pannelli per modulo con l'hub `/admin` (niente pannello unico) | decisione di Marco del 27/12/2026 | base #35 |
| Adapter gateway di altri progetti (Fabrino) fuori dai moduli condivisi: un trait agnostico, ruoli e regole nella configurazione del progetto | decisione di Marco del 27/12/2026 | warehouse #8 |

## Decisioni aperte (chiedere a Marco, non decidere da soli)

- #17: spostare `restaurant::admin` fuori dal modulo User?
- #22: verificare i 15 trait inutilizzati su tutti i progetti prima di toglierli.
- Il worklog di bashscripts scrive in cartelle con la data nel percorso (bashscripts #50).
- Larastan riconosce come config solo `laravel/config`. Per questo Rentri legge l'ambiente con `getenv()`; in alternativa si può aggiungere `configDirectories` in `phpstan.neon`.

## Vincoli di lavoro

- Non modificare dati di produzione; nessuna migrazione distruttiva su ambienti condivisi.
- Nessun deploy in produzione né modifica irreversibile senza autorizzazione.
- Decisioni di business e credenziali: si chiede a una persona.
