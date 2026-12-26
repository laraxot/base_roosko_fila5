# Notify — manuale admin

## Scopo

L'admin gestisce nel pannello Filament di Notify ciò che serve a
consegnare bene le comunicazioni decise dai moduli di dominio:
template di notifica ed email versionati (`NotificationTemplate`,
`MailTemplate`), temi (`NotifyTheme`), contatti destinatari
(`Contact`), tipi e canali (`NotificationType`,
`NotificationChannel`), log degli invii (`NotificationLog`) ed email
in entrata (`InboundEmail`), più i test di invio. WhatsApp ed Email
sono canali dentro Notify, non moduli separati da amministrare
altrove.

## Accesso

- Accesso al pannello Filament dell'applicazione ospite con un
  account a cui l'ospite/modulo User ha concesso la gestione di
  Notify. Le policy esistono in `app/Models/Policies/` (12 file:
  `ContactPolicy`, `MailTemplatePolicy`, `MailTemplateLogPolicy`,
  `MailTemplateVersionPolicy`, `NotificationPolicy`,
  `NotificationLogPolicy`, `NotificationTemplatePolicy`,
  `NotificationTemplateVersionPolicy`, `NotificationTypePolicy`,
  `NotifyThemePolicy`, `NotifyThemeablePolicy`,
  `NotifyBasePolicy`); ruoli e permessi sono assegnati dal modulo
  User, quindi voci visibili e azioni consentite dipendono dai
  permessi concessi all'account. Se una sezione manca, non è un errore di
  Notify: chiedere al superadmin.
- Resource reali (`app/Filament/Resources/`, verificato
  2026-12-25): `ContactResource`, `MailTemplateResource`,
  `NotificationResource`, `NotificationLogResource`,
  `NotificationTemplateResource`, `NotifyThemeResource`. Non
  esistono Resource per `NotificationType`, `NotificationChannel`,
  `InboundEmail`: non cercarle nel menu. Etichette italiane esatte
  (`lang/it`) non riverificate: qui si usano i nomi dei modelli.

## Operazioni passo passo

### Gestire un template di notifica

1. Aprire nel pannello la sezione dei template di notifica
   (`NotificationTemplate`).
2. Creare o aprire il template; modificare i contenuti previsti dal
   modello, sapendo che i testi di business restano responsabilità
   del modulo di dominio che chiede l'invio.
3. Salvare: i template sono versionati, quindi la modifica crea una
   nuova versione; verificare che la versione attiva sia quella
   voluta prima di un invio reale.
4. Fare un test di invio (sotto) a un contatto di test.

### Gestire un template email e il tema

1. Aprire la sezione template email (`MailTemplate`, template su
   database via Spatie) e modificare oggetto/corpo secondo i campi
   reali del modello.
2. Se si usa un tema, aprirlo in `NotifyTheme` e verificare che il
   template lo richiami correttamente.
3. Salvare (nuova versione) e inviare un test a una casella di test;
   controllare resa e link prima dell'uso reale.

### Gestire i contatti destinatari

1. Aprire la sezione contatti (`Contact`).
2. Creare/correggere il contatto con indirizzo email, numero per
   SMS/WhatsApp e riferimento Telegram secondo i campi reali.
3. Un contatto con dati errati è la prima causa di mancata consegna:
   dopo la correzione, ripetere il test sul canale interessato.

### Tipi e canali di notifica

`NotificationType` e `NotificationChannel` sono modelli, ma **non**
hanno una Resource Filament dimostrata: l'admin non li gestisce da
pannello finché non viene esposta. L'attivazione tecnica dei canali
(email, SMS, WhatsApp, Telegram, push FCM) è configurazione
superadmin (`config/notify.php`, `config/whatsapp.php`,
`config/sms.php`, `config/telegram.php`); dal pannello l'admin
verifica l'esito in `NotificationResource`/`NotificationLogResource`.

### Test di invio

1. Usare la funzione di test del pannello Filament (gestione e test
   invii sono la superficie dichiarata del modulo).
2. Scegliere canale e contatto **di test**, mai un cliente reale.
3. Inviare e verificare: ricezione sul canale, contenuto dal
   template attivo, registrazione in `NotificationLog`.
4. Se il test fallisce, annotare canale, template, contatto e ora,
   e passare al superadmin: provider e credenziali non sono
   correggibili dall'admin.

### Consultare log ed email in entrata

1. Aprire `NotificationLog` e cercare per destinatario/canale/data
   per rispondere a «la notifica è partita?».
2. `InboundEmail` è un modello senza Resource dimostrata: le email
   in entrata non si consultano da pannello finché non viene
   esposta; chiedere al superadmin.
3. Distinguere «inviato da Notify» da «ricevuto/letto»: il log prova
   l'invio e gli errori registrati, non la lettura dell'utente.

## Cosa non può fare

- Non configura provider, chiavi o credenziali: stanno nella
  configurazione dell'applicazione ospite, mai nel repository
  (superadmin).
- Non attiva il modulo né i canali a livello tecnico
  (`modules_statuses.json`, config dei canali): superadmin.
- Non gestisce identità/permessi (modulo User), file/documenti
  (Media), tenant (Tenant).
- Non decide contenuti e regole di business: li definiscono i
  moduli di dominio; l'admin cura template, contatti e consegna.
- Non deve usare contatti reali per i test.

## Errori frequenti

- **Template modificato ma invio vecchio**: versione attiva non
  aggiornata; verificare la versione di
  `NotificationTemplate`/`MailTemplate` in uso e ritestare.
- **Consegna fallita su un solo canale**: contatto incompleto per
  quel canale (es. manca numero WhatsApp) o canale non attivo;
  controllare `Contact`, configurazione canale (superadmin),
  `NotificationLog`.
- **Email in spam / non ricevuta**: verificare log, indirizzo
  contatto e tema/template; se l'invio risulta partito, il problema
  è provider/recapito: superadmin.
- **Sezione del pannello mancante**: permesso non concesso
  dall'ospite/modulo User (le policy sono in `app/Models/Policies/`).
- **Link documentazione rotto**: `docs/index.md` non esiste;
  l'indice vero è `docs/00-index.md` (correzione in README manuali).

## Screenshot da catturare

Nessuno screenshot reale verificato in repo; non inventarne. Quando
l'applicazione gira, ruolo admin con dati di esempio non personali:

1. Pannello Filament, sezione template di notifica
   (`NotificationTemplate`): elenco con un template di esempio.
2. Modifica template email (`MailTemplate`) con tema `NotifyTheme`.
3. Elenco/modifica contatti (`Contact`) con contatto di test.
4. Tipi e canali (`NotificationType`, `NotificationChannel`) con
   canali email/SMS/WhatsApp/Telegram/FCM.
5. Test di invio: schermata di invio a contatto di test e esito.
6. Log invii (`NotificationLog`) filtrato su un invio di test.
7. Solo se esposta in futuro: email in entrata (`InboundEmail`),
   oggi senza Resource.
