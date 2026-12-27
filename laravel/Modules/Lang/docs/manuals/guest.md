# Lang — manuale ospite (guest, senza login)

Interagisci col selettore lingua dell'applicazione ospitante
(`LanguageSwitcherWidget`), se la base lo espone anche senza login:
apri il selettore, scegli la lingua, l'URL diventa localizzato e i
testi dell'interfaccia cambiano. Stessa esperienza dell'utente
registrato per questa funzione: [user.md](user.md).

## Cosa non puoi fare

Modificare traduzioni, aggiungere lingue, entrare nell'editor admin
([admin.md](admin.md)). Se una voce resta in un'altra lingua è una
traduzione mancante: segnala pagina e voce all'admin. I contenuti
liberi non vengono tradotti automaticamente.

## Screenshot

Reali in repo: nessuno Lang (solo `assets/front-office-home.png`,
superficie condivisa). Da catturare:

| File da produrre | Ruolo | Schermata | Dati | Deve vedersi |
|---|---|---|---|---|
| `assets/lang-switcher-open.webp` | Ospite | Home ospitante, selettore aperto | Lingue abilitate nella base | Elenco lingue selezionabili |
| `assets/lang-page-after-switch.webp` | Ospite | Stessa pagina dopo cambio lingua | Stessa pagina | URL localizzato e testi cambiati |

Indice manuali: [README.md](README.md).
