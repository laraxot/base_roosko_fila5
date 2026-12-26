# Notify — manuale superadmin

## Scopo

Il superadmin rende Notify operativo nell'applicazione ospite:
montaggio e attivazione del modulo, configurazione dei canali
(email, SMS, WhatsApp, Telegram, push FCM) e dei provider,
credenziali nella configurazione dell'ospite, permessi del pannello
tramite modulo User, verifica end-to-end degli invii. WhatsApp ed
Email sono canali dentro Notify: non si montano moduli WhatsApp o
Email separati.

## Accesso

- Accesso amministrativo completo all'applicazione ospite e alla sua
  configurazione (file di config, ambiente, coda). Le credenziali
  dei provider stanno nella configurazione dell'ospite, **mai nel
  repository** e mai in questi manuali.
- Notify richiede Xot, UI, User, Media, Lang e Tenant (dichiarati
  in `module.json`, verificato 2026-12-25): non li sostituisce. Le
  policy stanno in `app/Models/Policies/` (12 file); i permessi
  sulle sezioni Filament vanno concessi ai ruoli del modulo User
  (`super-admin`, `admin`, `moderator`, `editor`, `user`, `guest`).

## Operazioni passo passo

### Montare e attivare il modulo

1. Nelle basi Laraxot montare il modulo come submodule Git in
   `laravel/Modules/Notify` (branch `dev`); in alternativa pacchetto
   Composer `laraxot/module_notify_fila5`.
2. Attivarlo in `modules_statuses.json`.
3. Verificare che provider `NotifyServiceProvider` e pannello
   Filament, dichiarati in `module.json`, risultino registrati
   nell'ospite (sezione Notify visibile a un admin di test).
4. Stack dichiarato: Laravel 13, Filament 5, PHP `^8.3` in
   `module.json` (badge README `^8.4`: da allineare, vedi errori).

### Configurare i canali

1. Canali e opzioni generali in `config/notify.php`; WhatsApp in
   `config/whatsapp.php`, SMS in `config/sms.php`, Telegram in
   `config/telegram.php` (nomi reali verificati). Le classi canale
   sono `WhatsAppChannel`, `SmsChannel`, `TelegramChannel` in
   `app/Channels/`; email e push FCM seguono provider/credenziali
   dell'ospite (provider email dichiarati in `composer.json`, tra
   gli altri Mailgun, Postmark, Mailjet, Resend, Mailtrap; FCM via
   Firebase).
2. Inserire credenziali/chiavi solo nella configurazione/ambiente
   dell'ospite. Non leggerle né citarle da repository pubblici, non
   committarle.
3. Attivare singolarmente solo i canali realmente configurati;
   lasciare spenti quelli senza provider.
4. `NotificationChannel`/`NotificationType` non hanno Resource:
   allineare i dati (seed/config) con i canali tecnici attivi,
   così l'admin non testa canali morti.

### Concedere i permessi

1. Nel modulo User/ospite concedere la gestione Notify solo agli
   admin designati (template, contatti, log, test).
2. Verificare con un account admin di test cosa è visibile e cosa
   no; l'utente normale non deve vedere il pannello Notify.
3. Documentare la mappatura ruoli→sezioni in `docs/`: oggi le policy in `app/Models/Policies/` vanno lette insieme ai
   permessi assegnati in User per ricostruire chi può fare cosa.

### Verificare gli invii end-to-end

1. Con contatto di test, inviare una prova per ogni canale attivo
   dal test del pannello Filament.
2. Controllare ricezione reale, template attivo
   (`NotificationTemplate`/`MailTemplate`, tema `NotifyTheme`) e
   registrazione in `NotificationLog`; per l'email anche eventuale
   risposta in `InboundEmail`.
3. Verificare la coda: il README attuale dichiara invii in coda con
   gestione errori, **da verificare** nell'ospite (worker attivo,
   job processati, errori registrati). Finché non è provato, non
   dichiararlo garantito.
4. Solo dopo le prove, abilitare gli invii reali dei moduli di
   dominio.

### Manutenzione

1. Ruotare le credenziali provider nella configurazione dell'ospite
   quando richiesto; se un segreto è mai finito in un repository
   pubblico, va considerato esposto e ruotato (non citarne il
   valore).
2. Tenere allineati `module.json`, `composer.json` e README
   (versioni PHP/Laravel/Filament, link `docs/00-index.md`).
3. Tenere allineati manuali e codice: Resource reali
   `ContactResource`, `MailTemplateResource`,
   `NotificationResource`, `NotificationLogResource`,
   `NotificationTemplateResource`, `NotifyThemeResource`;
   etichette `lang/it` e rotte da riverificare a app accesa.

## Cosa non può fare

- Non deve mettere credenziali nel repository o nei manuali, né
  montare moduli WhatsApp/Email separati: sono canali di Notify.
- Non sostituisce User (identità/permessi), Media (file/documenti),
  Tenant: li richiede.
- Non decide contenuti/regole di business dei moduli di dominio.
- Non può garantire consegna/lettura lato destinatario: Notify
  traccia invii ed errori (`NotificationLog`), il recapito dipende
  da provider e canale.

## Errori frequenti

- **Canale attivo nel pannello ma invio fallisce**: provider/
  credenziali mancanti o errati nella config dell'ospite; controllare
  `config/notify.php` e il config del canale, poi `NotificationLog`.
- **Admin non vede le sezioni Notify**: permessi non concessi
  dall'ospite/modulo User (policy in `app/Models/Policies/`, permessi assegnati da User).
- **Invii fermi**: coda/worker dell'ospite non attivo; la gestione
  in coda è dichiarata ma da verificare end-to-end.
- **Documentazione irraggiungibile**: link `docs/index.md`
  inesistente; usare `docs/00-index.md`.
- **Versioni incoerenti**: PHP `^8.3` in `module.json` vs badge
  `^8.4` nel README attuale; allineare alla realtà di
  `composer.json`.

## Screenshot da catturare

Nessuno screenshot reale verificato in repo; non inventarne. Quando
l'applicazione gira, ruolo superadmin, dati di esempio, **nessun
segreto visibile** (mascherare chiavi/token):

1. Sezione Notify del pannello Filament vista da superadmin.
2. Elenco canali attivi da configurazione (nessuna Resource
   `NotificationChannel`/`NotificationType` da fotografare).
3. Test di invio per canale (email, SMS, WhatsApp, Telegram, FCM)
   a contatto di test, con esito.
4. `NotificationLog` di un invio riuscito e di uno fallito.
5. Configurazione canali nell'ospite solo come elenco file
   (`config/notify.php`, `config/whatsapp.php`, `config/sms.php`,
   `config/telegram.php`) senza valori di credenziali.
