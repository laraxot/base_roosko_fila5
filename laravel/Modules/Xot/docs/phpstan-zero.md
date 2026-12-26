---
title: "phpstan zero 2026 09 07"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-26
qmd: "phpstan zero 2026 09 07"
issues: []
discussions: []
---

# PHPStan Zero — Xot Module (2026-09-07)

**Status:** COMPLETED (Fase 6 — Second brain + docs)
**Story:** 18.12.phpstan-zero-per-module
**Agent:** AI agent (collaborazione multi-agente, index.md)
**Module directory:** laravel/Modules/Xot (repo git indipendente)

## Fasi completate
0. Ricognizione (git blame, lettura file)
1. BMAD story (file creato: /tmp/xot_phpstan_story.md + docs/stories/)
2. Validazione (swarm index.md, nessun conflitto)
3. Implementazione (3 file, 6 errori → 0)
4. Quality gate (syntax OK, PHPStan 0, no suppress / no `@phpstan-ignore`)
5. Sincronizzazione git (fetch laraxot/dev, merge -s resolve, push -u laraxot dev — no --force)
6. Documentazione (questo file)

## Errori corretti (causa rimossa, non sintomo)
- `ArtisanAction.php`: `nullCoalesce.offset` — `?? []` su array già definito (preg_match_all);
  `argument.type` — `@var view-string` prima di `view()` (no cast forzato)
- `File/FileAction.php`: `ignore.unmatchedLine` — `@phpstan-ignore-next-line` orfano rimosso;
  `@var array<string, mixed>` con commento breve per payload `dddx()` (non restringibile, non pigro)
- `docs/wiki/templates/module-admin-panel-provider.stub.php`: syntax error namespace `{Module}` → `Xot`

## Regole inviolabili rispettate
- `phpstan.neon` MAI toccato (solo lettura, proprietario)
- Nessuna `@phpstan-ignore*`, baseline, `ignoreErrors`
- `declare(strict_types=1)` mantenuto
- `mixed` solo con motivazione esplicita (commento presente)
- Git solo avanti (`fetch laraxot/dev`, `push -u laraxot dev`, NO `revert/reset/rebase/force`)
- Nessun branch creato
- Operazioni dentro `laravel/Modules/Xot/` (repo indipendente)
- Commit su richiesta esplicita (formato: `fix(xot): ... [story: 18.12]`)
- Coverage: quality gate ripetuto dopo merge, antes/post verificato

## Coordinamento multi-agente
- `docs/chat/INDEX.md`: Xot presente in swarm (migration-foreignidfor, phpstan-modules-zero)

- `docs/chat/index.md`: Xot presente in swarm (migration-foreignidfor, phpstan-modules-zero)
- Nessun conflitto con `phpstan-metalwork-claim` (chiuso) o `platform-duplicate-assignment-standdown`
- Lock per-file rispettato (solo file Xot toccati)

## Asserzioni sempre vere nei test (`staticMethod.alreadyNarrowedType`)

PHPStan segnala un'asserzione che e' vera per costruzione. Si decide caso per caso cosa doveva provare:

- **Contratto di valori** (backing value di un enum, id storici): dataset Pest `(case, valore)` con
  `assertSame($value, $case->value)` e `assertSame($case, Enum::from($value))` — controllo reale, andata e ritorno.
- **Contratto di classe** (l'enum implementa `HasLabel`/`HasColor`/`HasIcon`): `Safe\class_implements(Enum::class)`
  o `ReflectionClass::implementsInterface()`, non `assertInstanceOf` su ogni case.
- **Tautologie** (`count(...) >= 0`, letterale confrontato con se stesso, `instanceof` gia' garantito dal tipo di
  ritorno o da un'asserzione precedente): si sostituiscono con il comportamento vero (es. contenuto e ordinamento
  delle righe) o si rimuovono se il test verifica gia' altro. Mai indebolire la copertura.
- **Contatori di rifiuti** con `Assert::fail()` nel `try`: `expect(fn)->toThrow(Exception::class)` per ogni ingresso.
- **Walker di copertura** (`tests/Module*Coverage.php`, `FilamentSchemaCoverage`): il contatore `$executed`
  incrementato in ogni ramo e verificato con `>= 0` e' stato rimosso. Un test che chiama solo il walker e non
  trova nulla da verificare risulta *risky* in Pest: e' corretto, non prova niente. Nota: i `catch (\Throwable)`
  dei walker inghiottono anche i fallimenti delle asserzioni interne (`assertKeyedSchema`, ...): da rivedere.
- **Modulo opzionale assente** (es. `Modules\AI` non installato): dataset con nomi di classe stringa e
  `markTestSkipped()` se `class_exists()` e' falso; le scansioni del monorepo usano `Module::allEnabled()`.
