---
created: 2026-12-03
updated: 2026-12-16
status: "accepted"
date: 2026-12-10
decision-makers: [Xot, utente]
title: "ADR — Le interfacce di contratto finiscono in Contract, mai in Interface"
type: decision
module: Xot
qmd: "ADR 0046 contract naming suffix Contract not Interface app/Contracts interfaccia patto dominio PSR bylaw Psr naming conventions PSR-1 PSR-4 PSR-12 Illuminate Contracts TelegramProviderActionContract WhatsAppProviderActionContract MenuFilterContract duplicati merge first resuscitati guardia statica NoInterfaceSuffixTest"
related:
  - ./0016-action-names-get-not-resolve.md
  - ./0011-contract-docblock-reference.md
  - ./0050-view-per-convenzione-mai-dichiarata.md
  - ../../../Notify/docs/adr/0005-contracts-use-contract-suffix-not-interface.md
  - ../../../Notify/docs/stories/0019-merge-laraxot-dev-contract-not-interface.story.md
  - ../../../Notify/docs/bmad/stories/0114-contract-suffix-not-interface-fix.story.md
  - ../../../../../bashscripts/ai/wiki/rules/naming-conventions.md
---

# Le interfacce di contratto finiscono in `Contract`, mai in `Interface`

## Context and Problem Statement

La regola esiste nel wiki (`bashscripts/ai/wiki/rules/naming-conventions.md`, sezione «naming e path dei contratti»)
e in questo ADR dal 2/12/2026, ma e' tornata a essere violata due volte in due settimane, sempre per la stessa strada:

- **25/11**: il merge «chiude merge tenendo il lato locale» ha reintrodotto in Notify `TelegramProviderActionInterface`,
  `WhatsAppProviderActionInterface` e `NotificationDispatcherInterface` accanto ai gemelli `*Contract`, con la stessa firma.
- **2/12**: corretto (story Notify 0019 e 0110: consumatori migrati, tre file eliminati).
- **10/12**: il `first` di `laraxot/dev` (storia senza antenati comuni con quella locale, story Notify 0112 e 0113) ha
  riportato in HEAD i tre file, le sette Action, le due Factory e i sette test che li importano. Misura: i tre file sono
  identici ai gemelli `*Contract` a parte il nome (diff vuoto).

Due interfacce gemelle non sono intercambiabili in PHP: una classe che implementa l'una non soddisfa un type-hint
sull'altra, quindi factory, Action e test si spaccano a seconda di quale nome hanno importato. Fuori da Notify il
censimento statico del 10/12 ha trovato un'altra `*Interface` (`Themes\Sixteen\Contracts\MenuFilterInterface`) e una
cartella vietata (`Modules/Seo/app/Interfaces/`, con un `.bak` di `MetatagDataInterface` gia' migrata a `Contract`).

Perche' `Contract` e non `Interface`, che cosa dice davvero PSR, e come si impedisce che l'errore ritorni?

## Decision Drivers

* Il nome descrive il **patto di dominio** (chi implementa promette `execute(TelegramData): array`), non la parola chiave
  del linguaggio: `interface` e' gia' scritto nel codice.
* Un solo nome per un solo patto: niente duplicati che sembrano alias e non lo sono.
* Coerenza con `app/Contracts/`, con `@contract` nei docblock ([0011](0011-contract-docblock-reference.md)) e con il
  codebase (`UserContract`, `ModelContract`, `SchedaContract`, 68 interfacce `*Contract` censite il 2026-12-10).
* Una regola senza guardia che giri sempre viene annullata dal primo merge che sceglie il lato sbagliato; e le guardie che
  avviano l'app tacciono appena un modulo ha un ParseError (e' successo il 10/12 con i marker di conflitto di Notify).

## Considered Options

* Suffisso `Interface` ovunque (stile PHP-FIG / Symfony).
* Nessun suffisso, solo namespace `Contracts` (stile `Illuminate\Contracts\...`).
* Suffisso `Contract` nel namespace `Contracts` (`Modules\<Modulo>\Contracts\<Nome>Contract`).
* Tenere entrambi i nomi, `*Interface` come alias del `*Contract`.

## Decision Outcome

Chosen option: "suffisso `Contract` nel namespace `Contracts`", because e' l'unica che soddisfa insieme il nome di dominio,
la coerenza con il codice esistente e la verificabilita' meccanica (il suffisso si controlla con una regex, il solo namespace no).

* Interfaccia-contratto: `Modules\<Modulo>\Contracts\<Nome>Contract`, file `app/Contracts/<Nome>Contract.php`.
* Mai `*Interface`, mai `app/Interfaces/`.
* Eccezione: interfacce di **capacita'** (predicato) senza suffisso, sempre in `app/Contracts/` (`HasTableFunctions`, `CanComment`).
* Trovato un `*Interface`: si rinomina in avanti in `*Contract` (PSR-4: file e classe cambiano insieme), si aggiornano
  `use`, `implements`, type-hint, `::class` e stringhe nei test, si elimina il file vecchio (lo storico e' git). Se il
  `*Contract` esiste gia' con la stessa firma, il `*Interface` e' un duplicato: si migrano i consumatori e si elimina.
* Le interfacce di libreria (`Psr\Log\LoggerInterface`, Spatie, Intervention, Symfony) restano come sono: non sono nostre.

### Che cosa dice PSR (verificato il 2026-12-10)

* Il bylaw PHP-FIG «PSR Naming Conventions» dice «Interfaces MUST be suffixed by Interface», ma e' intitolato «Naming
  conventions for code released by PHP FIG»: vale per i pacchetti `Psr\...` (`Psr\Log\LoggerInterface`). Non e' una regola
  per il codice applicativo, e non e' una regola di PSR-1, PSR-4 o PSR-12.
* PSR-1 (nomi di classe in StudlyCaps), PSR-12 (formattazione) e PSR-4 (autoload) **non impongono alcun suffisso**: `Contract`
  non viola PSR, ma non discende nemmeno da PSR. La scelta e' di progetto, ereditata da Laravel (`Illuminate\Contracts`).
* PSR-4 ha invece un effetto pratico sul rename: nome di classe e nome di file devono coincidere (su Linux, anche nelle
  maiuscole). Rinominare l'interfaccia vuol dire rinominare il file, non solo la riga `interface`.
* Fonte: <https://www.php-fig.org/bylaws/psr-naming-conventions/>.

### Consequences

* Good, because un patto = un nome = un file; factory (`TelegramActionFactory`, `WhatsAppActionFactory`) e Action concordano.
* Good, because la guardia statica rende la regola verificabile su tutti i moduli e temi anche a boot rotto.
* Good, because il debito dichiarato in origine (Pdnd `AnprRequestInterface`, Activity `ActivityRecorderInterface`, Job
  `TaskInterface`) e' gia' stato migrato: al 2026-12-10 nessun `*Interface` resta in `Modules/*/app` e `Themes/*/app`.
* Bad, because `Contract` non e' una regola PSR: chi arriva da Symfony/PHP-FIG si aspetta `Interface`, quindi la regola va
  scritta e verificata, non data per ovvia.
* Bad, because restano 20 interfacce senza suffisso e non di capacita' (19 in `app/`, 1 in `tests/`): 12 della famiglia
  Jetstream/Fortify di User (`CreatesNewUsers`, `AddsTeamMembers`, `TwoFactorAuthenticationProvider`, ...) che rispecchiano
  i nomi dei contratti del pacchetto, piu' `Commentable`, `SupportsCommentNotifications`, `CommentTransformer` (Comment),
  `PathGenerator` (Media), `SentimentAnalyzer` (AI), `CoordinatePickerArrayShapes` (Geo), `MobilePushNotification` (Notify,
  rename gia' pendente nella #987) e `TenantContextSetter` (test di Tenant). Non e' lo stesso errore (non finiscono in
  `Interface`) e non si rinominano a tappeto: decide il modulo owner, caso per caso.
* Neutral, because `CanReceivePushNotifications` e le altre interfacce di capacita' restano fuori dalla regola del suffisso.

### Confirmation

```bash
# guardia statica globale: nessun avvio dell'app, nessun database
cd laravel && ./vendor/bin/pest Modules/Xot/tests/Unit/Architecture/NoInterfaceSuffixTest.php
# atteso vuoto, ovunque
rg -n '^\s*(public\s+)?interface\s+\w+Interface\b' laravel/Modules laravel/Themes --glob '*.php' --glob '!**/vendor/**'
# guardia di Notify (allowlist #987 per le interfacce di capacita' ancora da rinominare)
./vendor/bin/pest Modules/Notify/tests/Unit/Contracts/ContractsUseContractSuffixTest.php
```

La guardia statica e' stata verificata anche in negativo: applicata ai quattro file com'erano in HEAD il 10/12
(`TelegramProviderActionInterface`, `WhatsAppProviderActionInterface`, `NotificationDispatcherInterface`,
`MenuFilterInterface`) li rileva tutti e quattro, e rileva una cartella `Interfaces/`; non scatta su `*Contract`,
sulle interfacce di capacita', su una classe `InterfaceHelper` o su un commento.

## Pros and Cons of the Options

### Suffisso `Interface` ovunque

* Good, because e' la convenzione dei pacchetti PHP-FIG e Symfony, nota a chiunque.
* Bad, because contraddice tutto il codebase Laraxot e la wiki, e descrive il costrutto del linguaggio invece del patto.

### Nessun suffisso, solo namespace `Contracts`

* Good, because e' lo stile di `Illuminate\Contracts`.
* Bad, because non si controlla con una regex: `Foo` in `Contracts/` e `Foo` in `Models/` sono indistinguibili, e le 20
  interfacce senza suffisso di oggi mostrano che scivola in disordine.

### Suffisso `Contract` nel namespace `Contracts`

* Good, because dice nel nome che cos'e' (un patto) e si verifica meccanicamente.
* Bad, because non e' PSR e va documentato (questo ADR).

### Tenere entrambi i nomi

* Bad, because sono due tipi PHP distinti, non un alias: rompe i type-hint e le factory (e' lo stato che il merge ha creato).

## More Information

* Il `first` di `laraxot/dev` ricrea alberi vecchi: ogni regola di nome deve avere una guardia **statica** e senza allowlist,
  che fallisce con il nome del file anche quando l'app non parte (stessa lezione dell'ADR [0050](0050-view-per-convenzione-mai-dichiarata.md)).
* Story: [0194](../digests/stories-aperte.md) (fuori da Notify, guardia),
  Notify [0019](../../../Notify/docs/wiki/reference/raccolta-storie-e-requisiti.md#0019-merge-laraxot-dev-contract-not-interface-story-e117e59dc7),
  [0114](../../../Notify/docs/bmad/stories/0114-contract-suffix-not-interface-fix.story.md) (Notify) e ADR Notify
  [0005](../../../Notify/docs/adr/0005-contracts-use-contract-suffix-not-interface.md).
* Da rivedere se un pacchetto PHP-FIG (`Psr\...`) viene esteso da codice nostro: li' il suffisso `Interface` e' quello del pacchetto.
