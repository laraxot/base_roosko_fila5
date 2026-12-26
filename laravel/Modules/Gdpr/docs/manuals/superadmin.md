# Gdpr — manuale superadmin

Il modulo non definisce funzioni superadmin: nessuna policy e nessun
riferimento a superadmin nel codice censito. Il superadmin della
base ospitante vede le stesse schermate dell'admin
([admin.md](admin.md)) e in più gestisce, fuori dal modulo, chi ha
accesso al pannello `gdpr/admin` (modulo User) e la configurazione
`config/consent.php` sul server.

Cosa non può fare dal modulo: completare la cancellazione account
al posto dell'utente aggirando il secondo fattore, o riscrivere la
prova dei consensi.

Screenshot: stessi dell'admin; nessuna schermata superadmin da
catturare finché il modulo non ne introduce.
