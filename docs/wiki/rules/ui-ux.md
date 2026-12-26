---
title: "UI/UX: come si progetta e si verifica un'interfaccia di Roosko"
type: rule
created: 2026-12-26
updated: 2026-12-26
qmd: "ui ux filament 5 impeccable taste-skill ui-ux-pro-max operate modalita marchio tabelle filtri azioni stati vuoti dashboard screenshot verifica telefono"
---

# UI/UX

## Le tre lenti

Ogni cambiamento d'interfaccia si valuta con tre strumenti:
- [impeccable](https://github.com/pbakaus/impeccable): audit in 5 dimensioni (accessibilità, prestazioni, temi, responsive, coerenza), critique, `detect`;
- [taste-skill](https://github.com/Leonxlnx/taste-skill): niente UI generica, parole semplici;
- [ui-ux-pro-max](https://github.com/nextlevelbuilder/ui-ux-pro-max-skill): pattern e sistema di design per il tipo di prodotto.

Primo audit e punteggi: [`Modules/Roosko/docs/audit/ui-ux.md`](../../../laravel/Modules/Roosko/docs/audit/ui-ux.md). Il lavoro in corso è nella story 06 di Roosko.

## Regole

- **Modalità per superficie.**
  - I pannelli (personale, cliente) sono *Operate*: familiarità, coerenza, densità, colore solo per stato e azione primaria, movimento rapido (150-250 ms) e solo per i cambi di stato.
  - La pagina d'ingresso pubblica è *Persuade* leggera: offerta e passo successivo chiari in tre secondi.
- **Il brief vince.**
  - Marchio: verde petrolio del logo (`#0f766e`), impostato con `filament_primary` in `config/local/roosko/metatag.php`. Il componente di Filament si usa così com'è, senza reinventare controlli standard.
  - Una sola famiglia sans (Inter, come Filament).
- **Una cosa dominante per schermata.** Una dashboard parte dal compito («cosa devo fare adesso?»), non da una griglia di numeri uguali. Ogni conteggio porta alla lista già filtrata.
- **Tabelle.**
  - I filtri non coprono i dati (richiudibili o a tendina) e il loro reset non sembra un'eliminazione.
  - Un solo vocabolario di azioni di riga in tutti i pannelli.
  - Le azioni distruttive non stanno in rosso pieno su ogni riga.
  - Gli stati vuoti spiegano e propongono l'azione.
- **Numeri.** Formattati nella lingua dell'utente, senza decimali che non servono.
- **Telefono prima.**
  - L'operatore lavora col palmare: ogni pagina si controlla a 390 px. Il primo schermo mostra il dato o l'azione, non i controlli.
  - Bersagli touch ≥ 44 px.
- **Moduli condivisi agnostici.** Un default si cambia in Xot o UI solo se migliora tutti i progetti; altrimenti diventa un'impostazione che il progetto accende.
- **Funzioni di Filament 5 usate per quello che valgono:** notifiche nel database, avviso di modifiche non salvate, SPA, ricerca globale con scorciatoia, stati vuoti, `ActionGroup`, tabelle impilate sul telefono.

## Come si verifica

1. **App vera:** server di sviluppo e database di demo, vedi [ripresa del contesto](../project/context-recovery.md). Login con l'utente di prova e la verifica in due passaggi; mai l'account di una persona.
2. **Schermate** prima e dopo, a 1440 px e a 390 px, di ogni pagina toccata, **guardandole**. Contano anche: console senza errori, nessun overflow orizzontale, nessuna chiave di traduzione in vista.
3. **`impeccable detect`** sulle viste toccate.
4. **PHPStan e Pest** come per ogni altro cambiamento.
5. Se una schermata dei manuali cambia, la si aggiorna con lo strumento dei manuali, sempre da app vera.
