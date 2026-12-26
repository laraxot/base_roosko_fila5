---
title: "Test del modulo Gdpr indipendenti dal progetto"
type: story
bmad: true
status: complete
created: 2026-11-18
updated: 2026-11-18
owner: module:Gdpr
module: Gdpr
issues: [244]
related: [../../../User/docs/stories/tests-project-independence.story.md, dcp-204-richieste-dell-interessato-cancellazione-dell-account-e-consensi]
tags: [tests, pest, agnostic, laravelpizza, predict, consents, migrations, cookie-consent]
qmd: "gdpr test indipendenti progetto gdprSkipUnlessPageShows gdprSkipUnlessLocale revoked_at consents gdpr_events ip cifrato cookie-consent traduzioni"
---

# Test del modulo Gdpr indipendenti dal progetto

## Contesto

Il modulo Gdpr (registrazione, consensi, cookie) è condiviso da tutti i progetti. In Predict la suite dava
**209 test rossi su 256** se lanciata da sola (84 nel giro completo). Le cause:

1. **Nessun test era legato al TestCase.** Il binding stava in `tests/Pest.php` del modulo, che Pest non carica
   (legge solo `tests/Pest.php` della root). 36 file su 38 giravano senza applicazione: "A facade root has not been set".
2. **Transazioni sulla connessione sbagliata.** Il TestCase apriva la transazione solo su `sqlite`, ma i modelli
   scrivono su `gdpr` e `user` (MySQL). Le righe dei test restavano nel database e al giro dopo i nomi unici dei
   trattamenti andavano in "Duplicate entry".
3. **Test scritti per LaravelPizza.** Testi esatti della pagina di registrazione di LaravelPizza ("Start Your Pizza
   Journey"), lingue che Predict non ha (fr, ru), POST classici su una pagina che registra con Livewire.
4. **Difetti veri del modulo**, elencati sotto.

## Difetti veri corretti

| Difetto | Effetto | Correzione |
|---|---|---|
| `consents` senza `revoked_at`, `revoked_ip_address`, `metadata` | `RevokeGdprConsentsAction`, `HasGdpr::revokeConsent()` e quindi **la cancellazione dell'account** (`DeleteAccountAction`) fallivano con "Unknown column 'revoked_at'" | Migrazione forward-only `2026_11_18_000002_update_consents_table`; fillable e cast (`metadata` array, `accepted_at`/`revoked_at` datetime) sul modello |
| `ConsentFactory` scriveva `subject_type`, `consent_type`, `accepted` | Colonne inesistenti: ogni test con la factory falliva | Factory sulle colonne vere (`user_id`, `user_type` da XotData, `type`, `accepted_at`) |
| `Event`: IP cifrato in una colonna `string(191)` | Il testo cifrato supera i 191 caratteri: MySQL lo troncava e non era più decifrabile | Migrazione `2026_11_18_000003_update_gdpr_events_table` (`ip` → `text`) |
| `Event`: solo mutator `Crypt::encrypt`, nessun accessor; `ip` non fillable | In lettura arrivava il testo cifrato; l'IP non veniva mai salvato | Cast `encrypted` per `ip` e `payload` (cifrati nel database, in chiaro sul modello); `ip` fillable |
| Traduzioni `cookie-consent` del modulo sovrascritte dal pacchetto | Il pacchetto registra il namespace dopo il modulo: nell'inventario cookie la durata usciva come `cookie-consent::texts.duration_days` | `GdprServiceProvider::registerCookieConsentTranslations()`: a app avviata carica i testi del pacchetto e sovrappone quelli del modulo, lingua per lingua |
| Chiavi del banner del pacchetto mancanti in italiano e tedesco | Titolo e pulsanti del banner come chiavi grezze (il pacchetto non ha `it` né `de`) | Aggiunte in `lang/cookie-consent/{it,de}/texts.php` |
| `gdpr::register.consents.privacy_checkbox_html` mancante in italiano | Chiave grezza | Aggiunta (con `terms_checkbox_html`) |
| Migrazioni doppie di `consents` (000001, 000002) e `treatments` (000001) | Due owner per la stessa tabella (regola "una sola migrazione di creazione") | Rinominate `.bak`; restano canoniche `2024_01_01_000005_create_consents_table` e `2024_01_01_000002_create_treatments_table` |

Su Predict il banner cookie è spento (`cookie_banner_on => false`) e la pagina `/it/cookies` è statica, quindi gli
ultimi tre difetti si vedevano solo negli altri progetti. La revoca dei consensi e la cancellazione dell'account
invece riguardano tutti.

## Come si scrive un test Gdpr indipendente dal progetto

- Ogni file dichiara `uses(\Modules\Gdpr\Tests\TestCase::class);`. Il `tests/Pest.php` del modulo non viene caricato.
- Gli helper stanno in `tests/PestHelpers.php`, caricato da composer (`autoload-dev.files`):
  - `gdprSkipUnlessPageShows($uri, $testo)`: salta, con il motivo, se la pagina del progetto non mostra quel testo
    (per i test della copia di un progetto, es. LaravelPizza);
  - `gdprSkipUnlessLocale($lingua)`: salta se la lingua non è attiva nel progetto;
  - `gdprSkipUnlessAcceptsPost($uri)`: salta se l'URI non accetta POST (la registrazione passa da Livewire).
- Il widget di registrazione si prova con `Livewire::test(RegisterWidget::class)` e le sue proprietà pubbliche
  (`first_name`, `email`, `privacy_accepted`, …), metodo `submit`. Prima di ogni prova `RateLimiter::clear('register|127.0.0.1')`.
- Email uniche (`uniqid()`), utenti con `UserContract`, righe utente cercate sulla connessione `user`.
- Carbon è mutabile: `now()->subMinute()` e `now()->addMinute()` vanno presi da due `now()` diversi.

## Da decidere

- Le traduzioni `gdpr::register.*` del modulo condiviso contengono la copia di LaravelPizza ("Start Your Pizza
  Journey", "pizza lovers and developers"). Predict non le mostra perché il tema TwentyOne ha la sua pagina, ma un
  progetto nuovo le erediterebbe. Vanno spostate nel tema di LaravelPizza, lasciando nel modulo testi neutri (#247).

## Risultato

Suite Gdpr in Predict: da 209 rossi a 0 (192 verdi, 63 saltati con il motivo, nessun test "risky").
Predict resta verde (164). Vedi la issue #244.
