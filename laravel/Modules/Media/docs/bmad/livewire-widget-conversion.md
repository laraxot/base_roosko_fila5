---
title: "Conversione Livewire → Widget — Media (Superata)"
type: pointer
tags: [media, livewire, filament, widget, superseded]
created: 2026-08-25
updated: 2026-12-03
module: Media
canonical: ./livewire-inventory.md
superseded: true
qmd: "Media Livewire widget Clip MediaVideoWidget codice orfano dead code verdetto superseded"
issues: []
discussions: []
related:
  - ./livewire-inventory.md
  - ../stories/0028-media-clip-not-widget.story.md
---

# Media — Livewire → widget Filament (documento superato)

**Canone:** [livewire-inventory.md](./livewire-inventory.md). Il verdetto è
nella story [`0028-media-clip-not-widget.story.md`](../stories/0028-media-clip-not-widget.story.md).

## Cosa proponeva questo documento

La versione del 2026-08-25 proponeva di convertire `Clip`
(`Modules/Media/app/Http/Livewire/Card/Video/Clip.php`, che esponeva
`editClip()` e `updateDataFromModal()` per modificare `title`/`subtitle` di un
media via modale) in un `MediaVideoWidget` sotto
`Media/Filament/Widgets/Videos/`. L'unica motivazione era «il componente
gestisce la riproduzione di video nel modulo Media»: nessuna verifica di **se
e dove** `Clip` fosse effettivamente montato.

## Perché è stata respinta

Verifica del 21/09/2026 (dettagli in [livewire-inventory.md](./livewire-inventory.md)):

- zero hook nel panel provider Filament del modulo
  (`Modules/Media/app/Providers/Filament/AdminPanelProvider.php`, 20 righe,
  nessun `renderHook` — riconfermato il 2026-12-03);
- zero `@livewire('card.video.clip')` o `<livewire:card.video.clip>` in tutto
  il repository;
- zero rotta dedicata;
- zero vista di supporto per il `render()` del componente, che avrebbe cercato
  una vista `.../card.video.clip.edit` inesistente.

`Clip` era codice orfano, non un componente da convertire: costruire un widget
nuovo per codice senza consumatori avrebbe **aggiunto** superficie invece di
ridurla — l'opposto dell'obiettivo della campagna, che era ridurre gli alias
Livewire nel chrome Filament.

## Esito

Nessun `MediaVideoWidget` è stato scritto. `Clip` è stato **rimosso come dead
code** il 21/09/2026: file cancellato, `app/Http/Livewire/_components.json`
svuotato a `[]`, cartelle `Card/Video/` e `Card/` rimosse perché vuote (story
12.1, criteri 4-6). Verifica 2026-12-03: in `Modules/Media/app` non esiste più
alcuna directory `Http/Livewire`, e `Clip` compare solo in documentazione.

L'unico widget del modulo resta
`app/Filament/Resources/MediaResource/Widgets/ConvertWidget.php`, legato a
`MediaResource` per lo stato di conversione, senza alcuna relazione con `Clip`.

## Non seguire più

I checkbox di conversione in `livewire-widget-project-context.md`,
`livewire-widget-tech-spec.md` ed `epics.md` appartengono a questa proposta e
sono superati dalla story 12.1. Le versioni precedenti di questo documento
citavano anche una story `10.1.media-video-widget.story.md`: non esiste più in
`docs/stories/` (verifica 2026-12-03).

Se in futuro emergesse un uso reale di un componente video in front-office, la
story corretta sarebbe valutare **quell'uso concreto**, non anticipare un
widget dashboard senza consumatori.
