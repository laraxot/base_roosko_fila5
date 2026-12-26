---
created: 2026-12-11
document_type: story
updated: 2026-12-16
title: "Le Resolve* tornate su dev: spostare e non copiare, guardia estesa a trait e concern (ADR 0016, #320)"
status: review
date: 2026-12-11
module: Xot
epic: naming
decision-makers: [owner]
consulted: []
informed: []
related:
  - ../adr/0016-action-names-get-not-resolve.md
  - ../../../Geo/docs/adr/0008-get-by-vs-resolve-naming.md
  - ../../tests/Unit/Actions/NoResolveActionNamingTest.php
qmd: "bmad story MADR xot ADR 0016 Resolve Action Get rinomina copia non spostamento fcacb90d63 issue 320 Resolves trait concern guardia"
---

# Le Resolve* tornate su dev: spostare e non copiare, guardia estesa a trait e concern

## Context and Problem Statement

L'ADR Xot 0016 (2026-11-25) vieta `Resolve*Action` e, per trait e concern, `Resolves*`: lettura e
derivazione si chiamano `Get*`. Il 2026-12-11 `dev` aveva ancora **25 file** col nome vietato sotto
`laravel/Modules/*/app/`, e 8 di loro avevano anche il gemello `Get*`, con chiamanti su entrambi. Lo ha fatto
notare l'utente a proposito di `ResolveComuneFromCapAction` (corretto: `GetComuneByCapAction`): «capisci il
perche', il prototipo, la convenzione, il senso, cerca e sistema errori simili, aggiorna le docs/adr».

Perche' era successo? Il commit `fcacb90d63` (2026-11-30) ha **copiato** le classi in `Get*` invece di
spostarle: gli originali sono rimasti e hanno continuato a ricevere chiamanti. Il test guardia
`NoResolveActionNamingTest` avrebbe fallito, ma nessuno lo vede (Pest non gira in questo ambiente, la CI non
blocca) e non guardava trait e concern. In piu' l'ADR Geo 0008, scritto lo stesso giorno, ammetteva `Resolve*`
«per le risoluzioni da contesto»: il contrario dell'ADR 0016.

## Decision Drivers

- L'ADR 0016 e' accettato: non si rimette in discussione il verbo.
- Nessuna logica deve andare persa: i gemelli vanno confrontati prima di essere tolti.
- Un rename a meta' (classe spostata, chiamante no) rompe l'avvio: serve un'unica mappa applicata a tutto.
- Il checkout e' condiviso con altre sessioni: non si committano i loro file sporchi.
- Pest e' fermo (credenziali reali in `.env.testing`): la verifica deve usare strumenti statici.

## Considered Options

- Lasciare `Resolve*` come alias che delega al `Get*` (come faceva Tenant).
- Spostare tutto a `Get*`, togliere i gemelli e migrare i chiamanti con una mappa fissa.
- Rinominare solo le 17 classi senza gemello e rinviare le altre.

## Decision Outcome

Chosen option: "spostare tutto a `Get*` con una mappa fissa", because un alias riproduce il problema (un nome
vietato con chiamanti) e rinviare lascia i gemelli divergere.

Cosa e' stato fatto (2026-12-11, issue #320):

- 18 file senza gemello spostati con `git mv` (AI 2, Cms 9, Quaeris 4 compreso il concern, User 2, Xot 1);
- 8 gemelli `Resolve*` tolti: dopo la normalizzazione del nome il codice e' identico a quello del `Get*`
  (cambiavano solo i docblock `@contract`); il `ResolveTenantConfigValueAction` era un alias che delegava;
- 4 trait/concern `Resolves*` → `Get*` (ADR 0016 punto 3), solo il nome della classe; i metodi interni
  (`resolveActingUser()` e simili) non sono toccati;
- test: 2 `Resolve*Test` gemelli tolti (sottoinsiemi dei `Get*Test`), 10 rinominati;
- contratti: `resolve-*-action.md` → `get-*-action.md` (ADR 0016 punto 5), compresi 8 contratti di User che
  descrivevano classi gia' `Get*`; il docblock di UI puntava a un contratto che non esisteva;
- 201 file riscritti con una sola mappa (25 nomi Pascal, 29 kebab) e `\b`; i documenti che raccontano la storia
  del naming sono stati corretti a mano, `digests/` ed `errors/` lasciati come storia;
- ADR Geo 0008 corretto (non ammette piu' `Resolve*`), ADR Xot 0016 con la sezione di ripristino, indice `ecc`;
- `NoResolveActionNamingTest`: due test nuovi, `Resolve*Action.php` ovunque sotto `app/` e `Resolves*` (trait).

### Consequences

- Good, because `find` e `rg` sul nome vietato tornano vuoti e un solo nome per classe ha chiamanti.
- Good, because la guardia ora vede anche trait e concern.
- Bad, because i worktree delle corsie (`r2-*`, `wave2-*`, `r2-int`) hanno altri `Resolve*` nuovi (per esempio
  `Geo/.../ResolveComuneFromCapAction`): vanno rinominati quando si integrano.
- Bad, because `Cms\Datas\ResolvePageData` e i metodi `resolve*()` restano: l'ADR 0016 parla di Action e di
  concern, non di DTO e di metodi. Se si vuole estendere, e' una decisione a parte.
- Neutral, because UI e Cms hanno ora lo stesso nome corto `GetLocalizedBlockDataAction` in namespace diversi;
  la costante stringa di UI e il suo test sono allineati.

### Confirmation

- `find`/`rg` sulle quattro condizioni del test guardia, sul working tree: vuoti.
- `php -l` sui 100 PHP toccati; PHPStan livello 10 sugli stessi file, exit 0 (un errore preesistente,
  `json_encode` non sicuro in `ReplayIdempotentResponseAction::payloadHash`, corretto con `Safe\json_encode`);
  Pint: solo `ordered_imports`/`ordered_traits` riportati a posto sui 4 file toccati dal rename.
- Pest NON eseguito (TEST-01): la guardia e' stata replicata con `find`/`grep`.

## Acceptance Criteria

- [x] Nessun `Resolve*Action.php` e nessun `Resolves*.php` sotto `app/` dei moduli.
- [x] Gemelli tolti, chiamanti sul `Get*`, nessun `use` duplicato, nessun contratto kebab orfano.
- [x] ADR Geo 0008 e story #144 allineati all'ADR 0016; ADR 0016 con la sezione di ripristino.
- [x] Test guardia esteso a trait e concern.
- [ ] Eseguire `NoResolveActionNamingTest` e i test dei moduli toccati in un ambiente che lo consenta.
- [ ] Rinominare i `Resolve*` dei worktree delle corsie all'integrazione.
- [ ] Far girare la guardia in CI in modo che blocchi (oggi un test rosso passa inosservato).

**Chiudibile: si', per il codice su `dev`; no per i tre punti aperti sopra.**

## Esito

2026-12-11. Sweep eseguito su `dev`, issue laraxot/base_quaeris_fila5#320. Verifiche statiche verdi, nessun
database toccato, nessun test Pest lanciato.
