# Gdpr — manuale utente normale

Scopo: dare, negare e revocare i consensi e gestire i propri dati.

Accesso: nessuna sezione autonoma; interagisci nel banner cookie,
in registrazione e nella pagina profilo dell'applicazione ospitante.

## Operazioni

1. Banner cookie: accetta o rifiuta le categorie proposte; la scelta
   viene registrata come consenso con prova (modelli `Consent`/`Event`).
2. Registrazione: compila i consensi richiesti dal modulo
   (`lang/it/register.php`, `consent_form.php`).
3. Profilo privacy: rivedi i consensi dati e revocali
   (`lang/it/profile.php`).
4. Cancellazione account: percorso `/{lang}/account/delete`,
   richiede login e secondo fattore (MFA); non cancella fisicamente:
   soft-delete, revoca consensi e token, audit trail
   (`routes/web.php`, `DeleteAccountAction`). Il flusso va verificato
   end-to-end nella base ospitante prima di prometterlo agli utenti.

## Cosa non puoi fare

Vedere consensi di altri, modificare finalità di trattamento,
entrare nel pannello `gdpr/admin`. Chi non ha un account interagisce
solo col banner cookie: non ha profilo privacy né cancellazione.

## Errori frequenti

Cancellazione bloccata se MFA non completata; consenso non salvato
se il banner viene chiuso senza scelta.

## Screenshot

Reali (manifesto `screenshots.json`, 2026-12-01): `assets/gdpr-profile.webp`,
`assets/gdpr-profile-delete-account.png`, `assets/gdpr-login.webp`.
Da catturare: banner cookie da ospite e revoca consenso dal profilo,
come da tabella in [README.md](README.md).
