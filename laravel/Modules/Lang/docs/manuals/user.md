# Lang — manuale utente normale

Scopo: usare l'applicazione nella tua lingua.

Accesso: selettore lingua dell'applicazione ospitante
(`LanguageSwitcherWidget`), anche senza login se la base lo espone.

## Operazioni

1. Apri il selettore lingua e scegli la lingua: l'URL diventa
   localizzato e i testi dell'interfaccia cambiano.
2. Se una voce resta in un'altra lingua, è una traduzione mancante:
   segnala pagina e voce all'admin, non è un tuo errore.

## Cosa non puoi fare

Modificare traduzioni, aggiungere lingue, entrare nell'editor admin.

## Errori frequenti

Lingua cambiata ma alcuni contenuti restano nella lingua originale:
Lang traduce l'interfaccia; i contenuti di modello si traducono solo
se il modello di dominio è traducibile (`TranslatableModel`) e la
traduzione è stata inserita. Testi liberi degli utenti non vengono
tradotti automaticamente.

## Screenshot

Nessuno reale in repo. Da catturare: selettore aperto da ospite e
stessa pagina dopo il cambio (tabella in [README.md](README.md)).
