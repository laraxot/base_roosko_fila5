# Manuali Notify — indice

Modulo: `laraxot/module_notify_fila5` (Notify, notifiche multi-canale
Laraxot). WhatsApp ed Email sono **canali dentro Notify**, mai moduli
top-level separati: non esiste un modulo WhatsApp o Email da montare
accanto a Notify.

## Cosa fa Notify (verificato)

Dalla README preparata e verificata del modulo e dalla struttura reale
del repository (`app/Channels`, `app/Emails`, `app/Mail`,
`app/Notifications`, `app/Filament`, `app/Models`, `config/`,
`routes/`, `lang/`, `docs/`):

- Canali email, SMS, WhatsApp, Telegram e push FCM, attivabili
  singolarmente (`WhatsAppChannel`, `SmsChannel`, `TelegramChannel` in
  `app/Channels/`; configurazioni `config/whatsapp.php`,
  `config/sms.php`, `config/telegram.php`, `config/notify.php`).
- Template di notifica ed email versionati (`NotificationTemplate`,
  `MailTemplate` e relative versioni), temi (`NotifyTheme`), contatti
  destinatari (`Contact`).
- Log invii ed email in entrata (`NotificationLog`, `InboundEmail`),
  tipi e canali modellati (`NotificationType`, `NotificationChannel`).
- Provider email multipli dichiarati in `composer.json` (tra gli altri
  Mailgun, Postmark, Mailjet, Resend, Mailtrap), template email su
  database via Spatie, pannello Filament di gestione e test invii.
- Non decide i contenuti di business, non gestisce identità/permessi
  (modulo User), file/documenti (modulo Media), tenant (modulo
  Tenant): li richiede, come dichiarato in `module.json`.

## Tipi di utente che interagiscono davvero, e perché

| Tipo | Interagisce? | Perché |
|---|---|---|
| Utente normale | **Solo come destinatario**, fuori dal pannello | Riceve email/SMS/WhatsApp/Telegram/push generati dai moduli di dominio. Nel repository non risulta un'interfaccia utente finale dedicata a Notify: le superfici reali sono il pannello Filament di gestione e i canali di consegna. Vedi [user.md](user.md). |
| Admin | **Sì, nel pannello Filament** | Gestisce template (`NotificationTemplate`, `MailTemplate`), temi (`NotifyTheme`), contatti (`Contact`), tipi/canali (`NotificationType`, `NotificationChannel`), consulta log (`NotificationLog`, `InboundEmail`) e fa test di invio. Vedi [admin.md](admin.md). |
| Superadmin | **Sì, a livello di applicazione ospite** | Attiva il modulo, configura provider e canali (`config/notify.php`, `config/whatsapp.php`, `config/sms.php`, `config/telegram.php`), credenziali nella configurazione dell'ospite (mai nel repository), permessi tramite modulo User. Vedi [superadmin.md](superadmin.md). |

### Ruoli e permessi (verificato 2026-12-25, branch `dev`)

Le policy esistono, ma in `app/Models/Policies/` (12 file:
`ContactPolicy`, `MailTemplatePolicy`, `MailTemplateLogPolicy`,
`MailTemplateVersionPolicy`, `NotificationPolicy`,
`NotificationLogPolicy`, `NotificationTemplatePolicy`,
`NotificationTemplateVersionPolicy`, `NotificationTypePolicy`,
`NotifyThemePolicy`, `NotifyThemeablePolicy`, `NotifyBasePolicy`),
non in `app/Policies`. Ruoli e assegnazione permessi stanno nel
modulo User (ruoli seminati: `super-admin`, `admin`, `moderator`,
`editor`, `user`, `guest`, guard `web`): Notify non semina ruoli
propri. Se un'operazione non è visibile, il permesso non è stato
concesso a quel ruolo in User.

Resource Filament reali in `app/Filament/Resources/`:
`ContactResource`, `MailTemplateResource`, `NotificationResource`,
`NotificationLogResource`, `NotificationTemplateResource`,
`NotifyThemeResource`. **Non** esistono Resource per
`NotificationType`, `NotificationChannel` e `InboundEmail`: tipi,
canali ed email in entrata non sono operazioni di pannello
dimostrate (modelli presenti in `app/Models/`, insieme a
`ChannelConversation`, `ChannelMessage`, `ChannelContactIdentity`,
`EmailTemplate`, `MailTemplateLog`, `Notification`,
`TenantNotifiable`, `Theme`: conversazioni/canali social e doppioni
template/tema da documentare o consolidare, vedi errori).
`app/Filament/` contiene Actions, Clusters, Forms, Pages, Resources,
Tables: nessun Widgets dimostrato.
`module.json` richiede Xot, UI, User, Media, Lang, Tenant,
`phpVersion: ^8.3`, provider `NotifyServiceProvider` e
`Modules\Notify\Providers\Filament\AdminPanelProvider`;
`composer.json` non dichiara alcun vincolo `php`.

## Manuali

- [user.md](user.md) — utente normale (destinatario).
- [admin.md](admin.md) — amministratore del pannello.
- [superadmin.md](superadmin.md) — superamministratore / ospite.

## Screenshot

In `docs/manuals/assets/` esistono solo screenshot della
documentazione Mailtrap (`mailtrap-docs-*.png`) e cartelle
`natale-2026/`, `provider-email/`: **non** sono screenshot del
pannello Notify e non vanno presentati come tali. Nessuno screenshot
reale del pannello è verificato: ogni manuale contiene la sezione
«Screenshot da catturare» con schermata, ruolo e dati esatti.

## Errori noti (file, evidenza, correzione esatta proposta)

1. **Link documentazione inesistente** — File: `README.md` attuale
   del repository. Evidenza: il link punta a `docs/index.md`, che non
   esiste; l'indice vero è `docs/00-index.md` (come nella README
   preparata verificata). Correzione: sostituire `docs/index.md` con
   `docs/00-index.md` in ogni occorrenza.
2. **Versione PHP incoerente** — File: `README.md` attuale vs
   `module.json`. Evidenza: badge README `^8.4`, `module.json`
   dichiara PHP `^8.3`. Correzione: allineare il badge a `^8.3`
   oppure aggiornare `module.json`/`composer.json` se il minimo reale
   è 8.4, verificato 2026-12-25: `composer.json` non dichiara vincolo `php`
   e `module.json` dichiara `phpVersion: ^8.3`, quindi il badge
   `^8.4` è quello da correggere (o da giustificare).
3. **Invii in coda non verificati end-to-end** — File: `README.md`
   attuale. Evidenza: dichiara invii in coda con gestione errori;
   la README preparata lo marca «da verificare» nell'applicazione
   ospite. Correzione: verificare con un invio reale in coda
   (worker attivo, log in `NotificationLog`) e poi confermare o
   correggere la frase.
4. **Policy fuori posto** — Le policy esistono in
   `app/Models/Policies/` invece che in `app/Policies/` (convenzione
   Laravel/Filament). Correzione: spostarle in `app/Policies/` o
   documentare perché stanno lì e come sono registrate; mappare
   ruoli User → permessi → Resource in `docs/`.
5. **Screenshot pannello assenti** — In `docs/manuals/assets/` solo
   immagini Mailtrap/natale/provider-email. Correzione: catturare le
   schermate elencate nei manuali in `docs/manuals/assets/` con nomi
   semantici e referenziarle.
6. **File manuali obsoleti/duplicati — segnalati, NON cancellati**:
   `docs/manuals/manuale-utente.md`, `docs/manuals/user-manual.md`,
   `docs/manuals/manuale-utente.pdf` duplicano `user.md` con nomi
   vecchi. Da assorbire in `user.md` e poi rimuovere con decisione
   esplicita; restano invece i topicali
   `configurazione-provider-email.md`, `manuale-mailtrap.md`,
   `natale-2026-layout-email.md`, da indicizzare qui.
7. **`app/Http/Controllers/` presente** — Confine Laraxot: niente
   controller nei moduli (back office Filament, front office
   Folio+Volt, webhook = Queueable Action invokabile instradata,
   prototipo `routes/api.php` di questo stesso modulo).
   Correzione: censire i controller, migrarli ad Action/Filament e
   rimuovere la cartella.
8. **Doppioni semantici nei modelli** — `EmailTemplate` accanto a
   `MailTemplate`, `Theme` accanto a `NotifyTheme`,
   `ChannelConversation`/`ChannelMessage`/`ChannelContactIdentity`
   non documentati. Correzione: audit modelli, un solo canonico per
   concetto, gli altri assorbiti; documentare le conversazioni
   canale se sono funzione reale (WhatsApp/Telegram in entrata).
9. **`composer.json` senza vincolo `php`** e `module.json` con
   `keywords: []`. Correzione: dichiarare `php: ^8.3` coerente con
   `module.json` e popolare le keywords.

Documentazione esistente da cui partire: indice `docs/00-index.md`,
canali `docs/notification-channels-implementation.md` e `docs/email/`,
decisioni `docs/adr/`, contratti `docs/contracts/`, second brain
`docs/wiki/` e `docs/bmad/` (dalla README preparata verificata).

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/check-docs-cap.mjs` da eseguire prima di ogni push che tocca `docs/`.
