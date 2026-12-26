---
title: "Registro accessi: la stessa query esisteva in quattro copie"
type: story
module: User
status: review
scope: module:User
created: 2026-12-15
updated: 2026-12-15
issue: https://github.com/laraxot/module_quaeris_fila5/issues/178
issues: [178, 165, 76]
requirements: [REQ-27]
related:
  - ../../../app/Actions/Activity/AuthenticationLogQueryAction.php
  - ../../../app/Actions/Activity/ScopeAuthenticationLogsToViewerAction.php
  - ../../../app/Listeners/LogoutListener.php
  - ../../../app/Listeners/OtherDeviceLogoutListener.php
  - ../../../tests/Unit/Filament/AuthenticationLogReadersAreScopedTest.php
  - ../../contracts/authentication-log-query-action.md
qmd: "AuthenticationLog registro accessi duplicazione Action namespace Activity Auth Authentication DRY guardia statica issue 178"
---

# Registro accessi: la stessa query esisteva in quattro copie

Issue: [#178](https://github.com/laraxot/module_quaeris_fila5/issues/178).

## Context and Problem Statement

Il registro degli accessi e' il luogo dove, per REQ-27, deve valere la tracciabilita': chi entra
si registra, e chi legge il registro vede solo quello a cui ha diritto. Il lavoro di
[#165](https://github.com/laraxot/module_quaeris_fila5/issues/165) ha messo quella seconda meta'
in `ScopeAuthenticationLogsToViewerAction`.

Il difetto qui non e' una fuga di dati **oggi**: tutte le copie filtravano su un singolo
autenticabile, e nessuna leggeva piu' del dovuto. Il difetto e' che la regola aveva quattro
corpi. La prossima restrizione ne tocca uno, gli altri tre restano indietro, e nessuno lo
segnala. E' esattamente come e' nato
`Modules/Quaeris/app/Models/Policies/Concerns/ScopesToSurveyTenant.php`: la stessa catena di
appartenenza scritta tre volte aveva cominciato a divergere — una copia leggeva dalla relazione,
una dalla chiave.

## Fatti verificati sul codice (2026-12-15)

Misure prese su `dev`, prima della correzione.

1. **Tre Action con lo stesso corpo**, stessa firma `execute(Model $authenticatable): Builder`,
   stesso `use QueueableAction`, differenti solo per nome, namespace e `@contract`:

   | file | chiamanti in `Modules/` |
   |---|---|
   | `app/Actions/Activity/AuthenticationLogQueryAction.php:26` | **nessuno** |
   | `app/Actions/Auth/GetAuthenticationLogQueryAction.php:28` | **nessuno** |
   | `app/Actions/Authentication/GetAuthenticationLogQueryForAuthenticatableAction.php:26` | `LogoutListener.php:107`, `OtherDeviceLogoutListener.php:38,82` |

   Cioe': l'unica delle tre in uso era quella col nome piu' lungo e nel namespace piu' isolato,
   e le due «naturali» erano codice morto che un contratto in `docs/contracts/` teneva in vita.

2. **La quarta copia stava dentro una sola classe.** In
   `ScopeAuthenticationLogsToViewerAction`, i metodi `execute()` (righe 27-66) e
   `executeForResource()` (righe 75-114) ripetevano la stessa regola parola per parola: lo
   stesso controllo su `super-admin`, lo stesso ciclo su `tenants()->with('users')->get()`, lo
   stesso `whereRaw('1 = 0')`. Qui la duplicazione **e'** di sicurezza: e' il filtro per gestore
   del registro, e restringerne uno solo dei due lascia aperta la risorsa Filament o i widget, a
   seconda di quale si dimentica.

## Decisione

Resta `Actions/Activity/AuthenticationLogQueryAction`, come proponeva la issue: sta accanto a
`ScopeAuthenticationLogsToViewerAction`, l'altra Action che interroga lo stesso registro, e il
namespace `Activity` e' quello del registro.

**Non** si unificano con una classe base astratta: non sono tre varianti di una cosa, sono tre
copie della stessa cosa. Ne resta una.

I due ingressi pubblici di `ScopeAuthenticationLogsToViewerAction` restano due, perche' i
chiamanti partono da due punti diversi — un widget vuole una query nuova, una risorsa Filament ne
riceve una dal framework e puo' solo restringerla — ma la **regola** passa in un metodo privato
solo, `restrict()`.

## Cosa e' stato fatto

- `LogoutListener.php:14,107` e `OtherDeviceLogoutListener.php:12,38,82` chiamano
  `AuthenticationLogQueryAction`.
- Cancellate `Actions/Auth/GetAuthenticationLogQueryAction.php`,
  `Actions/Authentication/GetAuthenticationLogQueryForAuthenticatableAction.php` e la cartella
  `Actions/Authentication/`, rimasta vuota.
- Cancellati i due contratti `docs/contracts/get-authentication-log-query-action.md` e
  `get-authentication-log-query-for-authenticatable-action.md`, e le loro righe in
  `docs/contracts/README.md` e `docs/contracts/index.md` (con la sezione «Registro accessi»,
  rimasta una intestazione di tabella senza righe). Un contratto che descrive una classe che non
  c'e' piu' e' la prossima cosa che qualcuno rimette in piedi.
- Aggiornati i due manuali che le nominavano (`manuals/manuale-admin.md:104`,
  `manuals/manuale-utente-frontoffice.md:122`) e la voce di
  `stories/audit-qualita.story.md:61` che le elencava fra il codice non referenziato.
- `ScopeAuthenticationLogsToViewerAction`: la regola in `restrict()`, gli identificativi
  visibili in `visibleUserIds()`. Comportamento invariato, compreso il caso «identificativo non
  utilizzabile» che continua a negare tutto.

## Come si e' verificato

`Modules/User/tests/Unit/Filament/AuthenticationLogReadersAreScopedTest.php`, quattro casi:

- chi legge il registro passa dallo scope del visualizzatore;
- nessun lettore interroga il modello nudo;
- **nuovo**: `AuthenticationLog::query()` compare in `app/` solo nei due file che la possiedono;
- **nuovo**: quei due file esistono — senza questo caso la guardia qui sopra passerebbe anche
  cancellando l'unica Action rimasta.

Provato nei due sensi: con una quarta copia rimessa in `app/Actions/Auth/`, il terzo caso
fallisce nominando il file; tolta, tornano 4 passati.

## Due trappole incontrate, scritte perche' non ricapitino

1. **`toContain()` prende piu' aghi, non un messaggio.** La guardia scritta per #165 diceva
   `expect($source)->toContain('ScopeAuthenticationLogsToViewerAction', $path.' non usa lo scope
   del visualizzatore')`: Pest cercava **anche** la spiegazione dentro il sorgente, e il test
   falliva per il motivo sbagliato. Per un messaggio si usa `expect($offenders)->toBe([], '...')`.
   E `->not->toContain('a','b')` nega che ci siano **entrambe**: passa con una sola presente, una
   asserzione per voce.
2. **Un controllo troppo letterale rompe quando il codice migliora.** In
   `tests/Unit/Actions/Activity/ScopeAuthenticationLogsToViewerActionTest.php:36`, il caso
   `USER-AUTHLOG-SCOPE-2` cercava `->execute(` in entrambi i chiamanti, ma la risorsa chiama
   `->executeForResource(`, che non contiene quella stringa. L'invariante vera e' «passano dalla
   stessa Action», non «chiamano lo stesso metodo».

## Non fatto, e perche'

Le occorrenze in `docs/digests/overflow-history.md` e `docs/bmad/perfection-brainstorming.md`
restano: sono registri storici: dicono cosa c'era in un certo momento, e riscriverli
cancellerebbe proprio l'informazione per cui esistono.
