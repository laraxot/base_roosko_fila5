# Notify — manuale utente normale

## Scopo

L'utente normale **non usa Notify direttamente**: ne è il
destinatario. Notify è il mattoncino che consegna le comunicazioni
decise dai moduli di dominio dell'applicazione (per esempio un avviso,
una conferma, un promemoria) sui canali email, SMS, WhatsApp,
Telegram e push FCM. WhatsApp ed Email sono canali dentro Notify,
non applicazioni separate.

Nel repository non risulta un'interfaccia dedicata all'utente finale
per Notify (le superfici reali sono il pannello Filament di gestione
e i canali di consegna; le policy stanno in `app/Models/Policies/`
(12 file, es. `ContactPolicy`, `MailTemplatePolicy`,
`NotificationLogPolicy`, `NotifyBasePolicy`) e ruoli/permessi
sono assegnati dal modulo User). Questo manuale
dice quindi esplicitamente cosa l'utente normale vede e cosa no,
senza inventare funzioni.

## Accesso

- Nessun accesso a Notify: non c'è un login, una pagina o un menu
  «Notify» per l'utente normale.
- L'utente accede, se previsto, all'applicazione ospite con le
  credenziali gestite dal modulo User; Notify non gestisce identità
  e permessi.
- Le notifiche arrivano sugli indirizzi/numeri/account che
  l'applicazione conosce (lato gestione: contatti `Contact`).

## Operazioni passo passo

### Ricevere una notifica email

1. L'applicazione genera l'evento (modulo di dominio) e chiede a
   Notify la consegna sul canale email.
2. Notify compone il messaggio dal template (`MailTemplate`, con
   tema `NotifyTheme` se configurato) e lo invia tramite il provider
   configurato dall'ospite.
3. L'utente legge l'email nella propria casella. Eventuali risposte
   in entrata sono tracciate lato gestione come `InboundEmail`.

### Ricevere SMS, WhatsApp o Telegram

1. L'applicazione chiede la consegna sul canale scelto
   (`SmsChannel`, `WhatsAppChannel`, `TelegramChannel` in
   `app/Channels/`).
2. Il messaggio arriva sul numero/account registrato come contatto.
3. L'utente lo legge nell'app del canale; Notify non fornisce una
   chat propria.

### Ricevere una notifica push

1. Se l'applicazione ospite usa push FCM (Firebase Cloud Messaging)
   e l'utente ha concesso il permesso sul dispositivo, la notifica
   arriva sul dispositivo.
2. Toccandola si apre l'applicazione ospite, non Notify.

### Se una notifica non arriva

1. Controllare spam/promozioni (email) e che numero/account del
   canale siano quelli registrati nell'applicazione.
2. Verificare permessi notifiche sul dispositivo (push).
3. Contattare l'assistenza dell'applicazione ospite indicando
   canale, data/ora attesa e contenuto atteso: l'admin può cercare
   l'invio in `NotificationLog`. L'utente normale non può consultare
   i log da solo.

## Cosa non può fare

- Non può aprire il pannello Filament di Notify, modificare template
  (`NotificationTemplate`, `MailTemplate`), temi (`NotifyTheme`),
  contatti (`Contact`), tipi/canali (`NotificationType`,
  `NotificationChannel`) né consultare `NotificationLog` o
  `InboundEmail`: sono operazioni admin.
- Non può attivare/disattivare canali o provider: è configurazione
  dell'applicazione ospite (superadmin).
- Non può scegliere da Notify mittente, testi di business o regole
  di invio: li decidono i moduli di dominio.
- Eventuali preferenze di ricezione (se l'ospite le offre) stanno
  nell'applicazione ospite, non in un'interfaccia Notify verificata.

## Errori frequenti

- **«Non ricevo le email»**: spesso spam, indirizzo contatto errato
  o provider non configurato dall'ospite. L'admin verifica in
  `NotificationLog` e nei dati `Contact`.
- **«WhatsApp/SMS al numero sbagliato»**: il numero registrato come
  contatto non è aggiornato; va corretto lato gestione/ospite.
- **«Push mai arrivate»**: permesso notifiche negato sul dispositivo
  o canale FCM non attivo nell'ospite.
- **«Voglio disattivare tutto da Notify»**: non esiste un pannello
  utente Notify; la richiesta va all'applicazione ospite.

## Screenshot da catturare

Nessuno screenshot reale verificato in repo; non inventarne. Quando
l'applicazione gira, catturare con dati di esempio non personali:

1. Email ricevuta di esempio (casella di test, ruolo: destinatario)
   generata da un `MailTemplate` con `NotifyTheme`.
2. Messaggio WhatsApp di test ricevuto (numero di test, ruolo:
   destinatario) via `WhatsAppChannel`.
3. SMS di test ricevuto (numero di test) via `SmsChannel`.
4. Messaggio Telegram di test ricevuto (account di test) via
   `TelegramChannel`.
5. Notifica push FCM su dispositivo di test, se il canale è attivo
   nell'ospite.
