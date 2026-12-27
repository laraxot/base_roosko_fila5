# Manuale utente normale — Modulo UI

## Scopo
**L'utente normale non interagisce direttamente con il modulo UI.**
UI è una libreria di componenti (Blade/Livewire/Filament): non ha un
pannello, una pagina o permessi propri per l'utente finale
(`app/Policies` non esiste). L'utente vede i suoi componenti
(form, tabelle, widget, icone) dentro le schermate dei moduli di
dominio della base ospite (es. clienti, commesse).

## Accesso
Nessun accesso dedicato: si accede all'applicazione ospite con le
credenziali e i ruoli di quella base. UI non aggiunge login né ruoli.

## Operazioni passo passo
Nessuna operazione propria di UI. Le operazioni (compilare un form,
filtrare una tabella) sono documentate nei manuali dei moduli di
dominio che montano quei componenti; le etichette italiane provengono
da `lang/it/` (es. `actions.php`, `blocks.php`, `calendar.php`).

## Cosa non può fare
- Non può configurare componenti, icone, temi o localizzazione.
- Non trova in UI dati di dominio: UI porta solo la presentazione.

## Errori frequenti
- **Etichetta mancante/non tradotta**: chiave assente in `lang/it/`;
  segnalare schermata e testo al superadmin, non è un errore utente.
- **Componente diverso tra due basi**: branding/layout sono della
  base ospite; UI fornisce solo i pezzi comuni.

## Screenshot da catturare
Quando una base ospite gira, con ruolo utente normale e dati demo:
1. Form Filament che usa componenti UI (`app/Filament/Forms`) — dati: record demo.
2. Tabella con filtri/azioni UI (`app/Filament/Tables`, `Actions`) — dati: elenco demo.
3. Widget in dashboard (`app/Filament/Widgets`) — dati: demo.
