---
document_type: story
updated: 2026-12-16
title: "Profilo: 2FA facoltativa attivabile dall'utente, pagina in due schede e testi in italiano"
status: done
date: 2026-12-08
module: User
epic: auth/mfa
related:
  - ./0238-2fa-gestione-user-e-required-trade.story.md
  - ./0239-enrollment-2fa-amministratore.story.md
  - ../../../Xot/docs/adr/0047-mfa-mode-per-domain.md
  - ../../../Xot/docs/stories/0210-mfa-configurabile-per-dominio.story.md
qmd: "profilo trade admin 2FA facoltativa optional attivare app di autenticazione EditProfile UI UX schede aside inlineLabel aiuto password italiano set-up 404 dominio xra.php"
---

# Profilo: 2FA facoltativa attivabile dall'utente, pagina in due schede

## Context and Problem Statement

Il proprietario (2026-12-08): la pagina `multi-factor-authentication/set-up` deve potersi accendere per dominio in
`laravel/config/local/trade`, adesso spenta; chi vuole attiva l'app di autenticazione da `/trade/admin/profile`, e quella
pagina va migliorata. Nella pagina la 2FA stava in fondo, sotto Salva/Indietro, con il comando «Configurazione» (che è
anche il nome di un gruppo del menu), l'aiuto password era in inglese e i campi larghi tutto lo schermo.

Come si offre il secondo fattore senza imporlo, e senza che l'utente debba cercarlo?

## Decision Drivers

- La politica di accesso è del dominio, non del codice condiviso (ADR Xot 0047).
- Il secondo fattore lo configura la persona dal proprio telefono: un segreto generato lato server e consegnato in chat
  non è più un secondo fattore e, se non finisce nell'app, chiude fuori (0177 non va eseguita).
- Solo componenti Filament: nessun blade, CSS o JS nuovo.
- `Auth\EditProfile` serve tutti i pannelli e tutte le modalità: i testi non possono dire «facoltativa» dove è obbligatoria.

## Considered Options

- `required` sul dominio (0176): obbliga tutti al primo accesso. Contraria alla richiesta.
- `disabled`: toglie anche la sezione dal profilo, nessuno può attivarla.
- **`optional` + pagina profilo riorganizzata** (scelta).

## Decision Outcome

Chosen: **`optional` + pagina riorganizzata**, perché è l'unica in cui nessuno è obbligato e chiunque può attivarla.

- Dominio: `'multi_factor_authentication' => 'optional'` in `config/local/trade/xra.php`; per imporla si scrive
  `required` (compare `/trade/admin/multi-factor-authentication/set-up`), per toglierla `disabled`.
- `Auth\EditProfile`: scheda «Account» e scheda «Verifica in due passaggi» (titolo e spiegazione a fianco), etichette
  sopra i campi, larghezza `5xl`, Salva a destra. La spiegazione cambia tra facoltativa e obbligatoria.
- `lang/vendor/filament-panels/it`: «Configurazione» → «Attiva con l'app», «Disabilitato» → «Non attiva», «Abilitato» → «Attiva».
- `PasswordData::getHelperText()`: da inglese scritto nel codice a traduzioni it/en/de (il test esistente lo voleva già in italiano).

La pagina dell'utente è `Auth\EditProfile`, non `MyProfilePage` (quella è `/user/admin/my-profile-page`).

### Consequences

- Good, because la 2FA è visibile senza scorrere su desktop e il comando dice cosa fa.
- Good, because l'aiuto password tradotto vale anche per scadenza e cambio password.
- Bad, because il nuovo layout arriva a ogni progetto che usa `module_user`.
- Bad, because con `optional` un account senza 2FA è protetto dalla sola password. Con ordini veri conviene attivarla.

### Confirmation

- Pest `Modules/User/tests/Feature/EditProfilePageLayoutTest.php` e `UserModulePhpstanFixesTest` (aiuto password).
- Pest `Modules/Trade/tests/Unit/TradeDomainTwoFactorModeTest.php`: fallisce se il dominio trade non è `optional`.
- PHPStan sui file toccati: nessun errore. Pint: passato. PHPMD: solo avvisi preesistenti sul costruttore di `PasswordData`.
- Suite intera del modulo User (2026-12-08): 1545 passati, 69 falliti, 53 saltati. Nessun errore cita i file di questa
  story; senza una corsa di confronto non è dimostrato che fossero tutti già rossi. PHPInsights e coverage non eseguiti.
- Recupero se si perde il telefono (`user:reset-mfa`): uno dei 69 rossi era il suo test, che controllava il database
  prima che il comando partisse (`PendingCommand` in variabile, mancava `run()`). Corretto: 3 passati, il comando azzera.

## Acceptance Criteria

- [x] Il profilo mostra le schede «Account» e «Verifica in due passaggi» con «Attiva con l'app».
- [x] L'aiuto password è in italiano.
- [x] Desktop, 390 px e tema scuro senza scorrimento orizzontale (anteprima renderizzata in processo).
- [x] Sul server `:8001` il dominio è `optional` e `/set-up` risponde 404.
- [x] Flusso reale QR → codice → «Attiva» → disattivazione, in browser.

## Note di coordinamento (2026-12-08)

Tre agenti sullo stesso tema. kilo (0176/0177, lock `0178`) ha riscritto `required` alle 20:45 UTC e tiene il lock su
`config/local/trade/xra.php`: non riportare a `required` senza una richiesta del proprietario. La sessione Claude
`base-trade-fila5-5d` segue `xra.php` e la prova finale in browser. Issue: laraxot/base_trade_fila5#17.

Alle 21:22 UTC il file in lavoro dice ancora `required` (in `HEAD` è `optional`) e il lock di kilo c'è ancora: i primi
due criteri aperti restano aperti. Il lock ha meno di 24 ore, quindi non si forza senza il proprietario.

## Prova in browser (2026-12-08, ore 21:50 UTC)

Operatore dimostrativo, password temporanea poi ripristinata e 2FA azzerata. Lock di kilo su `xra.php` scaduto (oltre 60
minuti): valore rimesso a `optional`. Accesso senza codice → profilo → «Attiva con l'app» → QR e chiave manuale → codice
e password → 8 codici di recupero → «Attiva»; nuovo accesso con richiesta del codice; «Disabilita» (password attuale e
codice) → «Non attiva»; `/multi-factor-authentication/set-up` 404. `TradeDomainTwoFactorModeTest` verde.
