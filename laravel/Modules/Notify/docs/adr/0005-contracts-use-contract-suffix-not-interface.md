---
title: "ADR — I contratti Notify finiscono in Contract, mai in Interface"
type: decision
status: accepted
date: 2026-12-10
decision-makers: [Notify module owner]
created: 2026-12-10
updated: 2026-12-10
qmd: "notify contratti Contract mai Interface TelegramProviderActionContract WhatsAppProviderActionContract NotificationDispatcherContract suffisso naming psr"
module: Notify
---

# I contratti Notify finiscono in `Contract`, mai in `Interface`

## Context and Problem Statement

Il prompt `docs/prompts/01.md` segnala l'errore: `Modules\Notify\Contracts\TelegramProviderActionInterface` è sbagliato, `TelegramProviderActionContract` è corretto. In `app/Contracts/` coesistevano tre coppie di interfacce gemelle con la stessa firma: `TelegramProviderAction{Interface,Contract}`, `WhatsAppProviderAction{Interface,Contract}`, `NotificationDispatcher{Interface,Contract}`. Le Factory e le Action Telegram/WhatsApp avevano marker di conflitto aperti (`HEAD` = `*Interface`, `laraxot/dev` = `*Contract`).

## Decision Drivers

- La regola è già decisa dall'[ADR Xot 0046](../../../Xot/docs/adr/0046-contracts-suffix-contract-not-interface.md): un patto di dominio si chiama `<Nome>Contract` e vive in `app/Contracts/`; mai `<Nome>Interface`, mai `app/Interfaces/`.
- PSR-1/PSR-12 non impongono alcun suffisso per le interfacce: `Interface` è una convenzione (stile Symfony), non una regola PSR. La parola chiave `interface` è già nel codice: il nome deve descrivere il **patto** (chi implementa promette `execute(TelegramData): array`), non il costrutto del linguaggio.
- Due interfacce con la stessa firma e nomi diversi **non sono intercambiabili in PHP**: una classe che implementa l'una non soddisfa un type-hint sull'altra. Tenere entrambi i duplicati rompe `TelegramActionFactory`/`WhatsAppActionFactory` e i type-hint delle Action.
- Coerenza con tutto il codebase Laraxot: `UserContract`, `ModelContract`, `SchedaContract`, `SmsActionContract`.

## Considered Options

- **Tenere entrambi i nomi** (`*Interface` come alias): in PHP sono due tipi distinti, non un alias; rompe type-hint e factory (stato prima del fix).
- **Suffisso `Interface` ovunque**: contrario all'ADR Xot 0046 e alla convenzione consolidata del codebase.
- **Rinominare in `*Contract` anche le interfacce di librerie esterne** (`Psr\Log\LoggerInterface`, Symfony `TransportInterface`, Spatie `MailTemplateInterface`): sono contratti di terzi, non patti del modulo; restano invariate.
- **Un solo nome `*Contract` per patto, i gemelli `*Interface` eliminati.**

## Decision Outcome

Chosen option: "un solo nome `*Contract` per patto, i gemelli `*Interface` eliminati", because è l'unica che rende factory e Action concordi sullo stesso tipo PHP ed è la regola già fissata dall'ADR Xot 0046 per tutto il codebase.

- `Modules\Notify\Contracts\TelegramProviderActionContract`, `WhatsAppProviderActionContract`, `NotificationDispatcherContract` sono gli unici contratti provider/dispatcher di Notify; i gemelli `*Interface` sono eliminati (lo storico è git).
- Factory (`TelegramActionFactory`, `WhatsAppActionFactory`) e Action (`Send*TelegramAction`, `Send*WhatsAppAction`) usano solo i nomi `*Contract` in `use`, `implements`, type-hint e docblock, con `@see` all'ADR Xot 0046.
- Eccezione confermata: le interfacce di **capacità** senza suffisso in `app/Contracts/` (`CanReceivePushNotifications`, `MobilePushNotification`) restano nell'allowlist chiusa della guardia Pest in attesa del rename #987; ogni nuova interfaccia senza `Contract` fa fallire il test.

### Consequences

- Good, because un patto = un nome = un file: factory e Action concordano, i type-hint non si spaccano più.
- Good, because la guardia `ContractsUseContractSuffixTest` (gruppo `NOTIFY-CONTRACT-NAMING-INV-1`) rende la regola verificabile ai merge successivi.
- Bad, because chi aveva importato `*Interface` in codice esterno non versionato deve migrare (nessuno nel monorepo, verificato con `rg`).
- Neutral, because il debito residuo fuori da Notify (ADR Xot 0046) — `Pdnd` (`AnprRequestInterface`, `AnprServiceInterface`), `Activity` (`ActivityRecorderInterface`), `Job` (`TaskInterface`) — si migra nelle story dei moduli owner.

### Confirmation

- `rg -n '^\s*interface\s+\w+Interface\b' laravel/Modules/Notify/app --glob '*.php'` → atteso vuoto.
- `cd laravel && vendor/bin/pest Modules/Notify/tests/Unit/Contracts/ContractsUseContractSuffixTest.php --group=NOTIFY-CONTRACT-NAMING-INV-1` → fallisce se un `*Interface` ricompare o se un duplicato viene reintrodotto.
- `cd laravel && vendor/bin/phpstan analyse Modules/Notify` → 0 errori sui file toccati.
- Story BMAD: [0114](../bmad/stories/0114-contract-suffix-not-interface-fix.story.md).
