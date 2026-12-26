---
created: 2026-12-11
document_type: story
updated: 2026-12-16
title: "Contratti con suffisso Contract anche fuori da Notify, guardia statica su tutti i moduli e temi"
status: review
date: 2026-12-10
module: Xot
decision-makers: [Xot, utente]
related:
  - ../adr/0046-contracts-suffix-contract-not-interface.md
  - ../../../Notify/docs/bmad/stories/0114-contract-suffix-not-interface-fix.story.md
  - ../../../Notify/docs/stories/0019-merge-laraxot-dev-contract-not-interface.story.md
  - 0221-xotbase-subclasses-no-view-no-navigationicon.story.md
qmd: "contratti suffisso Contract mai Interface guardia statica MenuFilterInterface Sixteen Seo Interfaces PSR bylaw naming Psr merge first resuscitati scanner XotBase navigationSort navigationGroup"
scope:
  - "Themes/Sixteen/app: MenuFilterInterface -> MenuFilterContract (file, 5 usi)"
  - "Modules/Seo/app/Interfaces: .gitkeep e MetatagDataInterface.php.bak (residui della cartella vietata)"
  - "Modules/Xot/tests/Unit/Architecture/NoInterfaceSuffixTest.php (guardia statica nuova, senza boot)"
  - "Modules/Xot/docs/adr/0046-contracts-suffix-contract-not-interface.md (aggiornamento MADR)"
  - "Modules/Notify/docs/**/*.md fuori da adr/ e bmad/stories/, solo file senza marker di conflitto"
  - "bashscripts/tools/filament/xotbase-declarations-scan.py (scanner statico, handoff alla 0193)"
must_not_change:
  - "Modules/Notify/app, tests, docs/adr, docs/bmad/stories: claim della story Notify 0114"
  - "$view e $navigationIcon nelle sottoclassi XotBase*, marker di conflitto di Notify: claim della story Xot 0193"
  - "Interfacce di libreria (Spatie, Intervention, Psr, Symfony) e interfacce di capacita' (Has*, Can*)"
  - "Le 20 interfacce di app/Contracts senza suffisso (famiglia Jetstream/Fortify di User): decisione del modulo owner, non rename automatico"
---

# Contratti con suffisso Contract anche fuori da Notify, guardia statica su tutti i moduli e temi

## Context and Problem Statement

L'utente ha ordinato (10/12/2026): «sbagliato fare `Modules\Notify\Contracts\TelegramProviderActionInterface`, corretto
`...TelegramProviderActionContract`, capisci da solo il perche', la logica, il senso, studia meglio php psr, cerca e
sistema errori simili, aggiorna le docs/adr, fa tutto con bmad + second brain». La regola esiste gia' (ADR Xot 0046,
wiki `naming-conventions.md`) ed era gia' stata applicata il 2/12 (story Notify 0019 e 0110): il 10/12 il `first` di
`laraxot/dev` ha riportato in HEAD le tre `*Interface`, le Action, le Factory e i test che le usano. Notify ha la sua
guardia (`ContractsUseContractSuffixTest`), ma copre solo Notify e dipende da Pest; fuori da Notify il censimento
statico del 10/12 trova un'altra `*Interface` (Sixteen `MenuFilterInterface`) e una cartella vietata `app/Interfaces/`
(Seo). Come si impedisce che l'errore ritorni, in qualunque modulo, dopo il prossimo merge?

## Decision Drivers

- ADR Xot 0046: un patto = un nome = un file; due interfacce gemelle non sono intercambiabili in PHP.
- Le guardie che avviano l'app diventano mute appena un modulo ha un ParseError (oggi i marker di Notify: 660 file in HEAD,
  20 PHP): serve una guardia statica, senza boot e senza database.
- Un solo claim per ambito: Notify e' della story 0114, `$view`/`$navigationIcon` della 0193 (stesso prompt, altri agenti).
- Dati sacri e git solo in avanti: nessun reset, nessun push, nessuna cancellazione fuori dal perimetro del fix.

## Considered Options

- Rinominare solo le tre interfacce di Notify (perimetro della 0114).
- Rinominare anche gli altri casi e aggiungere una guardia statica globale (scelta).
- Aggiungere anche una regola «ogni interfaccia di `Contracts/` finisce in `Contract`» con allowlist (non adesso).

## Decision Outcome

Chosen option: "rinominare gli altri casi e aggiungere una guardia statica globale", because il censimento mostra che
l'errore `*Interface` e' limitato (1 caso fuori da Notify) e che la causa della ricomparsa e' l'assenza di una guardia
che giri sempre, non la mancanza di una regola.

La terza opzione resta fuori: 20 interfacce di `app/Contracts` non finiscono in `Contract` (Jetstream/Fortify di User,
`PathGenerator` di Media, `SentimentAnalyzer` di AI...). Sono un'altra famiglia di scarto dalla regola, con nomi che
rispecchiano contratti di libreria: serve la decisione del modulo owner, non un rename a tappeto.

### Consequences

- Good, because la regola vale su tutti i moduli e temi e si controlla in meno di un secondo senza avviare l'app.
- Good, because la guardia dice quale file e' il colpevole anche quando il boot e' rotto.
- Bad, because finche' la 0114 non chiude le `*Interface` di Notify la guardia e' rossa su quei 3 file (e' corretto: sono presenti).
- Neutral, because le interfacce senza suffisso e non di capacita' restano un censimento da portare ai moduli owner.

### Confirmation

`./vendor/bin/pest Modules/Xot/tests/Unit/Architecture/NoInterfaceSuffixTest.php` (test puro, nessun DB); `php -l` sui file
PHP toccati; `rg` sui nomi vecchi in `Themes/Sixteen` vuoto.

## Acceptance Criteria

- [x] `MenuFilterInterface` non esiste piu': `MenuFilterContract` in `Themes/Sixteen/app/Contracts`, 5 usi aggiornati.
- [x] `Modules/Seo/app/Interfaces/` non esiste piu'.
- [x] Guardia statica `NoInterfaceSuffixTest`: verde fuori da Notify, rossa solo sui file Notify ancora aperti nella 0114.
- [x] ADR Xot 0046 aggiornato (MADR 4.0.0 inglese): PSR, ricorrenza, guardia, debito reale.
- [x] Docs di Notify: nessun nome `*Interface` dei contratti rinominati nei file senza marker, fuori da `adr/` e `bmad/stories/`.
- [x] Handoff alla 0193 con il censimento statico di `$view`, `$navigationIcon`, `$navigationSort`, `$navigationGroup`.
- [x] Sprint key `Xot/contract-suffix-guard` aggiornata in `docs/sprint-status.yaml`.

## Esito

Eseguito il 2026-12-10, in parallelo alle story Notify 0114 (Notify) e Xot 0193 (`$view`/`$navigationIcon`): nessun file di loro perimetro toccato.

**Fatto e verificato**

- Sixteen: `MenuFilterInterface` -> `MenuFilterContract` (file + 5 usi, docblock corrotto da un vecchio merge ripulito). `php -l` pulito su 6 file; PHPStan: nessuna classe sconosciuta, restano 50 errori di tipo (`mixed`/`iterable`) gia' presenti, non confrontati con una baseline pre-rename.
- Seo: `app/Interfaces/` rimossa (`.gitkeep` e `MetatagDataInterface.php.bak`, la versione senza docblock del `MetatagDataContract` che esiste gia'; nessun riferimento nel codice).
- Guardia `Modules/Xot/tests/Unit/Architecture/NoInterfaceSuffixTest.php`: 3 passed, senza boot ne' DB. Provata in negativo sui quattro file com'erano in HEAD (`git show`): li rileva tutti, rileva `Interfaces/`, nessun falso positivo su `*Contract`, capacita', `InterfaceHelper`, commenti.
- ADR Xot 0046 riscritto in MADR 4.0.0 inglese: PSR verificato alla fonte (il bylaw «Interface» vale solo per `Psr\`), ricorrenza del 10/12, debito reale (20 interfacce senza suffisso, non lo stesso errore). Non e' tra gli offender di `AdrsAreMadrFormatTest`.
- Docs: 54 file e 211 sostituzioni dei nomi rinominati (saltati i file con marker, adr, stories, prompts, digests, report di coverage, e i blocchi che mostrano il vecchio nome come errore); in piu' le frasi che prescrivevano il suffisso sbagliato («Usare il suffisso `Interface` per tutte le interfacce», `contracts-architecture*`, `locations-standards*`, `path-and-interface*`) corrette dove il file non ha marker.

**Non fatto / da sapere**

- Restano con il vecchio nome i file con marker di conflitto (`contracts-architecture*.md`, `wiki/integrations/*-consolidated.md`): vanno bonificati insieme ai marker, non prima.
- Un `sed` mio ha toccato per errore l'mtime di `0114-...story.md` e di `docs/digests/overflow-history.md` (esclusione sbagliata: `grep -r` stampa percorsi senza `./`). Contenuto verificato identico (0114: 0 occorrenze dei pattern, 6752 byte come prima; digest: nessun diff git).
- Pest di Notify e di Sixteen non eseguiti: il boot dell'app e' rotto dai marker di Notify (`php artisan` fallisce in `discoverResources()`).
- Gate rossi preesistenti e non miei: `AdrsAreMadrFormatTest` (AI/0001, Cms/0001, Geo/0006, Xot/0049-mfa), `AdrFilenamesAreNumberedTest` (9 ADR non numerati Cms/Geo), gate story (decine di story senza `## Context and Problem Statement`).
- **Nuovo e dell'altro agente**: `Notify/docs/adr/0005-...md` e' datato 2026-12-10 ma usa intestazioni italiane: rompe `AdrsAreMadrFormatTest` (data >= 2026-12-09 impone MADR inglese). Inoltre dice «`Interface` e' una convenzione Symfony, non PSR»: il bylaw PHP-FIG la impone per i pacchetti `Psr\`, va precisato (vedi ADR 0046).

## Handoff alla story 0193 (`$view` / `$navigationIcon`)

Dati dallo scanner statico `bashscripts/tools/filament/xotbase-declarations-scan.py <radice laravel>` (eredita fino a `XotBase*`, nessun boot):

- Alle 15:58: `$view` 54, `$navigationIcon` 41, `$navigationSort` 11 (Cms 3, User 7, Xot 1), `$navigationGroup` 1 (User). Alle 16:15: `$view` 0, `$navigationIcon` 0; **restano `$navigationSort` 11 e `$navigationGroup` 1**, stessa famiglia (la base ricava label/gruppo/sort dal lang) e fuori dal loro piano.
- **Rischio aperto**: `Filament\Pages\XotBasePage` e `XotBaseDashboard` non definiscono `getNavigationIcon()` (non usano `NavigationLabelTrait`). Le 27 pagine/dashboard che dichiaravano l'icona (proprieta' viva, non morta) ora non hanno piu' alcuna icona finche' la base non la ricava dal lang.
- Chiave lang `navigation.icon` letta senza boot per le 41 classi: 9 non l'hanno in `it` (`AI\FineTuning`, `Geo\LocationMapTable`, `Blog\Dashboard` e `Lang\Dashboard` solo in `en`, `Notify` Firebase/SpatieEmail/Slack x2, `Xot\BaseSettingPage`); alcune hanno nel lang un valore diverso dal dichiarato (es. `SendEmailPage` `paper-airplane` -> `envelope`; `SendSmsPage` `device-phone-mobile` -> `chat-bubble-left-right`; `SendTelegram` -> `notify-telegram-animated`); due valori non sono SVG (`notify::clusters.test` = `Test`, `Xot\MainDashboard` = `heroicon-o-collection`, inesistente in heroicons v2).
- `NavigationLabelTrait` usa `transFunc`, che **scrive nel lang** un valore spazzatura se la chiave manca (`persistGeneratedTransFuncLabel`): per le pagine semplici leggere con `trans($key)` senza persistere, con la property legacy come ripiego finche' i lang non sono migrati.
- Le guardie che avviano l'app (`ViewIsResolvedByClassGuardTest`, `NoServicesTest`) tacciono con un ParseError: la guardia nuova su `$navigationIcon` conviene statica come `NoInterfaceSuffixTest`.

