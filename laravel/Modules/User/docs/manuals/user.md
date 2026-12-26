# Manuale utente normale — User




## Scopo

Accedere all'applicazione ospite e gestire la propria identità:
account (`User`), profilo (`Profile`), dispositivi collegati
(`Device`), sessioni/log di autenticazione (`AuthenticationLog`),
password (`PasswordReset`), appartenenza ai team (`Team`,
`TeamUser`, `TeamInvitation`, `Membership`) e login social
(`SocialProvider`, `SocialiteUser`, `SsoProvider`).

## Accesso

1. Apri l'applicazione ospite. Il pannello del modulo è
   `/user/admin` (login `/user/admin/login`, rilevato dagli
   screenshot reali in `assets/`); le pagine pubbliche del
   frontoffice appartengono al tema ospitante.
2. Accedi con le credenziali dell'account oppure, se l'ospite lo ha
   abilitato, con un provider social/OAuth configurato
   (`config/socialite.php`, provider in `module.json` e
   `app/Providers/` secondo il README verificato).
3. Se hai dimenticato la password, usa il reset password
   (`PasswordReset`); le comunicazioni arrivano tramite Notify,
   non da User direttamente.

## Operazioni passo passo

### Profilo
1. Dopo il login apri l'area profilo dell'app ospite.
2. Aggiorna i dati del tuo `Profile` e salva.
3. Verifica che le modifiche compaiano ricaricando la pagina.

### Dispositivi e accessi
1. Apri l'elenco dispositivi collegati (`Device`).
2. Controlla i log di autenticazione (`AuthenticationLog`) per
   accessi che non riconosci.
3. Se un dispositivo non è tuo, scollegalo se l'ospite espone
   l'azione e cambia password; in caso contrario avvisa un admin.

### Team e inviti
1. Se ricevi un invito (`TeamInvitation`), aprilo dal canale
   previsto dall'ospite (notifiche via Notify).
2. Accetta solo se riconosci team e mittente: l'accettazione crea
   l'appartenenza (`TeamUser`/`Membership`).
3. Da quel momento i permessi del team si sommano ai tuoi ruoli
   (`Role`/`Permission`) secondo la configurazione dell'ospite.

### Login social
1. Nella schermata di accesso scegli il provider social abilitato.
2. Completa l'autorizzazione presso il provider.
3. Al ritorno, l'account social risulta collegato
   (`SocialiteUser`); se l'email coincide con un account esistente,
   segui le indicazioni dell'ospite per non creare duplicati.

## Cosa non puoi fare

- Non puoi assegnarti ruoli o permessi (`Role`, `Permission`):
  li gestisce un admin.
- Non puoi creare o configurare tenant/organizzazioni: è il modulo
  Tenant, non User.
- Non gestisci qui contratti, timbrature o ferie: è Employee.
- Non puoi vedere credenziali OAuth altrui né token Passport di
  altri utenti.

## Errori frequenti

- **Password rifiutata dopo il reset**: il link di `PasswordReset`
  può essere scaduto o già usato; richiedine uno nuovo.
- **Login social crea un secondo account**: email social diversa da
  quella dell'account esistente; accedi prima con le credenziali e
  collega il provider dal profilo, se l'ospite lo consente.
- **Invito team non arriva**: le notifiche passano da Notify;
  controlla spam e chiedi all'admin di verificare `TeamInvitation`.
- **Accesso negato a una sezione**: manca un permesso; non è un
  guasto del login, chiedi all'admin il ruolo corretto.
- **Dispositivo sconosciuto nei log**: cambia password e avvisa un
  admin; non ignorare `AuthenticationLog` anomali.

## Screenshot da catturare

Reali già in repo: `assets/auth-login.png`,
`assets/user-admin-login.webp`, `assets/user-admin-my-profile.webp`
(catture 2026-12-01, metadati in `screenshots.json`). Da catturare
ancora, ruolo utente normale, dati fittizi: reset password, elenco
dispositivi/log, invito team, scelta provider social.


