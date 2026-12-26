---
title: "ADR — I layout email stagionali sono email-safe: tabelle, PNG/GIF generati da SVG, solo la variabile body"
type: decision
status: "accepted"
date: 2026-12-11
created: 2026-12-11
updated: 2026-12-11
decision-makers: [Marco Sottana]
module: Notify
qmd: "adr notify layout email natale email-safe svg gif gmail outlook mustache body mascotte elefante emoji html_layout_path"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/427"
related:
  - ../../../../Themes/Two/docs/stories/0015-mail-layouts-natale-2026.story.md
  - ../../../../Themes/Two/docs/mail-layouts-natale-2026/README.md
---

# I layout email stagionali sono email-safe

## Context and Problem Statement

Un MailTemplate sceglie il proprio layout HTML (`html_layout_path`) tra i file `.html` di
`Themes/<tema attivo>/resources/mail-layouts`, e spatie/laravel-database-mail-templates lo rende con
Mustache. Per Natale 2026 servivano layout belli, con la mascotte (l'elefante con il cappello da
Babbo Natale), SVG leggermente animati e nessuna emoji.

C'erano già 16 layout natalizi nel tema Sixteen, ma il tema attivo è Two e ne vede uno solo, tramite
symlink. Avevano tre difetti strutturali:

- **Effetti che i client non rendono:** glassmorphism (`backdrop-filter`), SVG inline, animazioni CSS ed
  emoji. Gmail scarta gli `<svg>` e non mostra immagini `.svg`, Outlook desktop non rende SVG, e nessun
  client supporta `backdrop-filter`. Il destinatario vedeva un layout spoglio o rotto.
- **Variabili mai valorizzate:** `{{ company_name }}`, `{{ year }}`, `{{ unsubscribe_url }}` non sono
  passate da `SpatieEmail`, quindi il footer arrivava con campi vuoti.
- **Nessun test.**

## Decision Drivers

- La mail arriva a clienti (studi dentistici e veterinari): conta ciò che vedono in Gmail, Outlook e Apple Mail, non nel browser.
- L'informazione chiave (chiusura 24/12/2026 – 07/01/2027, riapertura 08/01/2027) deve stare nella prima schermata e funzionare anche senza immagini.
- La grafica resta modificabile in un solo punto.

## Considered Options

1. Riusare i layout del tema Sixteen.
2. SVG inline animati nel layout.
3. **Sorgenti SVG versionate, esportate in GIF animata o PNG; layout a tabelle generati da un solo script.**

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Opzione 3.

- **Mascotte:** l'elefante è un SVG animato con CSS, un loop da 2,4 s in cui tutte le durate dividono
  il loop. Chrome headless ne rende 16 fotogrammi, codificati in una GIF da 300 KB a 1200×640 (2×).
  - Gmail, Apple Mail e Outlook.com mostrano l'animazione; Outlook desktop mostra il primo
    fotogramma, che è una posa completa.
  - Un SVG inline è ammesso solo come decorazione, dentro `<!--[if !mso]>` e con `aria-hidden`.
- **Icone:** SVG a tratto su griglia 48 (calendario, busta, telefono, fiocco, orologio, spunta, stella)
  più tre illustrazioni (corona, agrifoglio, pallina), esportate in PNG 2× trasparenti. Niente emoji.
- **Layout:** tabelle, stili inline, condizionali Outlook (VML per i bottoni), `color-scheme` con
  regole dark mode, preheader, `alt` su ogni immagine, contrasto del testo almeno 4,5:1, nessuno
  scorrimento orizzontale da 320 a 640 px.
- **Variabili:** l'unica variabile Mustache è `{{{ body }}}` (il testo del MailTemplate). I dati del
  brand (indirizzo, P.IVA, telefono) sono fissi nel layout, come l'URL assoluto `https://sottana.com`:
  in CLI `url()` darebbe `APP_URL`.
- **Cinque archetipi**, ricavati dalle email natalizie di riferimento (Really Good Emails, rapidmail,
  Mailbakery, Stripo):
  - mascotte, hero illustrato animato;
  - biglietto, corona in verde e oro;
  - lettera personale;
  - calendario, avviso orari con i due mesi;
  - essenziale, minimal con icone a tratto.

### Consequences

- Buono: la mail si legge uguale nei client principali; le date si leggono anche con le immagini bloccate; i test impediscono emoji, SVG nel contenuto e variabili mancanti.
- Cattivo: GIF e PNG vanno rigenerati quando cambia la sorgente (procedura nel README del tema).
- Le date sono scritte nel layout: per Natale 2027 si rigenera da `gen_layouts.py`.

### Confirmation

- `Themes/Two/tests/Unit/ChristmasMailLayouts2026Test.php`:
  - un solo `body` e nessun'altra variabile;
  - il render Mustache non lascia tag;
  - nessuna emoji;
  - immagini assolute esistenti con alt e dimensioni;
  - niente `backdrop-filter` né SVG nel contenuto;
  - date presenti, GIF animata e sotto 400 KB, calendario con i 15 giorni di chiusura e la riapertura.
- `Modules/Notify/tests/Feature/Mail/ChristmasLayoutsThroughSpatieEmailTest.php`: i 7 layout sono nella select `HtmlLayoutPathSelect` e passano per il vero `SpatieEmail`.

## Aggiornamento 2026-12-11: versioni 6 e 7

Due nuove versioni della mascotte, fatte secondo l'[ADR 0009](0009-new-mail-layout-versions-improve-not-reuse.md):

- `natale-2026-6-mascotte-chiusura`: l'elefante chiude lo studio, con la checklist di radioprotezione prima delle ferie;
- `natale-2026-7-mascotte-raggi-x`: l'elefante ai raggi X, con il quiz delle feste.

Le regole di questo ADR valgono anche per loro. Il file `.ics` per il calendario è servito come
`application/octet-stream`: si scarica e si apre, ma iOS Mail potrebbe non proporre «Aggiungi a
Calendario» finché nginx non lo serve come `text/calendar`.
