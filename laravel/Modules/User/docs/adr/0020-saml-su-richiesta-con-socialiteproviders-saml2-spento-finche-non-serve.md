---
title: "ADR — SAML: adeguabilita' su richiesta, con socialiteproviders/saml2, non installato finche' un gestore non lo chiede"
type: decision
created: 2026-12-15
status: "accepted"
date: 2026-12-15
module: User
decision-makers: [User module owner]
updated: 2026-12-15
qmd: "SAML SSO REQ-03 socialiteproviders/saml2 lightsaml fail-closed adeguabilita broker auth0 metadata IdP secondo fattore callback"
---

# SAML: adeguabilita' su richiesta, con `socialiteproviders/saml2`, non installato finche' un gestore non lo chiede

## Context and Problem Statement

REQ-03 del capitolato: «Ove tecnicamente previsto dai sistemi del singolo gestore, dovra' essere supportata l'integrazione con sistemi
di Single Sign-On (SSO), secondo modalita' tecniche concordate con il gestore» (laraxot/module_quaeris_fila5#84, #122). La clausola e'
condizionata: serve la capacita', non un SAML attivo. Stato misurato il 2026-12-15 su `origin/dev`:

- OAuth/OIDC c'e': Socialite con `google|microsoft|github|auth0` (`routes/socialite.php`), tutti `active => false`; il ritorno e' la
  pagina Folio del tema (#122); `domain_whitelist` e `role_mapping` sono letti (`GetDomainAllowListAction`,
  `SetDefaultRolesBySocialiteUserAction`); il vincolo «un solo gestore» c'e' ed e' spento di default (`sso_require_single_tenant`).
- SAML non c'e': nessun pacchetto in `composer.json` (ne' in `composer.lock`).
- `composer.lock` ha `socialiteproviders/manager` 4.10.0, `laravel/socialite` 5.33.0, `laravel/framework` 13.46.0, piattaforma PHP `^8.3`;
  la macchina di sviluppo ha PHP 8.4.28. **Il PHP di produzione non e' noto da qui.**
- `decision-84-sso.md` e `risposte-discussioni.md` dicono gia' «piano in offerta, codice quando un gestore lo chiede», ma non dicono
  **con cosa**, **a quali condizioni** e **come si spegne**. Senza questo, la prima richiesta di un gestore diventa una scelta fatta di fretta
  su codice che gestisce firme XML.

Quale pacchetto, quando, con quale comportamento a prova di errore?

## Decision Drivers

- Clausola condizionata: installare codice che nessuno usa aumenta la superficie d'attacco (la validazione di firme XML e' storicamente
  il punto debole dei collegamenti SAML) senza dare niente.
- Riusare il percorso gia' collaudato dagli altri provider: callback Folio, `ProcessCallbackAction`, allowlist dei domini, mappa dei ruoli,
  vincolo singolo gestore, secondo fattore locale. Un SAML con rotte e middleware propri duplicherebbe tutto questo.
- Compatibilita' dichiarata con Laravel 13 e PHP della piattaforma, e manutenzione viva.
- Fail-closed: senza configurazione completa il provider non si offre e non parte.
- Non si inventano fatti esterni: nessun IdP, nessun certificato, nessun gestore che l'abbia chiesto.

## Considered Options

Verificato il 2026-12-15 su Packagist e GitHub (sola lettura):

- **`socialiteproviders/saml2`**: 4.13.0 del 2026-12-12, MIT, repo non archiviato, ultimo push 2026-12-12. Si innesta su Socialite (stesso
  `SocialiteProviders\Manager` gia' nel lock). Richiede PHP `^8.4` dalla 4.12; la 4.10.0 richiede `^8.0`. Dipende da `litesaml/lightsaml`,
  `guzzlehttp/psr7`, `symfony/psr-http-message-bridge` `^7.0 || ^8.0` (nel lock c'e' la 8.2.1). Configura l'IdP da URL dei metadati o da
  certificato; ha `InvalidSignatureException`. Il callback e' GET (HTTP-Redirect) di default, POST se la rotta e' POST.
- **`24slides/laravel-saml2`** (oggi `scaler-tech/laravel-saml2`): 2.5.2 del 2026-02-15, vincolo `illuminate/support` fino a `^12.0`: **nessun
  vincolo per Laravel 13**. Porta rotte, middleware e tenancy propri. Scartato per la prima ragione e per la duplicazione.
- **`aacotroneo/laravel-saml2`**: ultima release 2019, ultimo push 2022. Scartato.
- **Broker davanti all'IdP del gestore** (Auth0, gia' presente come driver, o Keycloak): l'IdP SAML del gestore e' federato dal broker, che ci
  parla in OIDC. Nessun pacchetto nuovo. Costo e contratto del broker non sono una decisione del repo.
- **Installarlo subito, spento**: scartata, vedi i driver.

## Decision Outcome

Chosen option: "`socialiteproviders/saml2`, installato solo su richiesta scritta di un gestore", because e' l'unico candidato verificato
compatibile con lo stack (Socialite + Laravel 13), mantenuto, e che riusa il percorso di callback esistente senza rotte parallele.

Condizioni per installarlo (tutte): (1) un gestore lo chiede per iscritto, con l'URL dei metadati del suo IdP; (2) si legge il PHP di
produzione: `^8.4` consente `^4.13`, `^8.3` consente `~4.10.0`; (3) c'e' un IdP di prova per eseguire la prova di rifiuto; (4) se l'IdP del
gestore e' federabile da un broker che l'offerente gia' usa, si propone prima quello, perche' non aggiunge codice.

Comportamento a prova di errore, da rispettare quando lo si installa:

- `saml2` entra in `config/social-providers.php` con `'active' => false` e in `routes/socialite.php` e nelle pagine di ritorno dei temi insieme
  (il test `OauthProviderSetAlignmentTest` tiene i due elenchi uguali).
- «Configurato» per SAML non e' `client_id`/`client_secret`/`redirect`: sono i metadati dell'IdP. Oggi `GetMissingProviderSettingsAction`
  pretende quei tre valori per qualunque provider, quindi `ValidateProviderAction` lancerebbe `ProviderNotConfigured` per `saml2`: **fail-closed
  per costruzione**, e va adeguata (metadati al posto dei tre valori, solo per `saml2`) nello stesso rilascio dell'installazione, non prima.
- Si usano **i metadati dell'IdP da URL** (consigliato dal pacchetto, perche' la rotazione del certificato non interrompe il servizio),
  con `entityid` esplicito se i metadati hanno piu' descrittori. Mai un certificato incollato nel codice.
- Un'asserzione con firma non valida **non crea ne' accede nessun utente**: l'eccezione e' registrata e l'utente torna al login. La prova di
  questo comportamento si scrive ed esegue con l'IdP di prova **prima** di accendere il provider: non e' stata eseguita, il pacchetto non e'
  installato.
- Dopo l'asserzione l'utente attraversa lo stesso `ProcessCallbackAction` degli altri provider: allowlist dei domini, mappa dei ruoli,
  `registration`, `sso_require_single_tenant` e **secondo fattore locale** valgono senza eccezioni. Il callback non segna mai la sessione come
  gia' verificata (guardia: `SsoCallbackNeverSkipsLocalMfaTest`).
- Se l'IdP usa il binding POST, serve una rotta POST dedicata fuori dal CSRF del gruppo `web`, **solo** per il percorso di ritorno SAML; non si
  allenta il CSRF altrove.

Fino ad allora SAML e' dichiarato in offerta come **adeguabilita'**, non come funzione attiva, e il codice non lo contiene.

### Consequences

- Good, because la superficie di attacco resta quella di oggi finche' nessuno chiede SAML, e la prima richiesta ha una risposta gia' decisa.
- Good, because il gestore con un IdP federabile non aspetta un rilascio.
- Bad, because la prima richiesta SAML richiede un rilascio (installazione, lock, prova con un IdP) e il PHP di produzione deve essere noto.
- Neutral, because il versionamento dei pacchetti qui sopra e' una fotografia del 2026-12-15 e va riletto al momento dell'installazione.

### Confirmation

Guardie esistenti: `OauthProviderSetAlignmentTest` (i provider ammessi sono esattamente `auth0|github|google|microsoft`, quindi `saml2` non
si offre senza passare da qui) e, nuova, `SsoCallbackNeverSkipsLocalMfaTest` (il callback non salta il secondo fattore). Test scritti, non
eseguiti (nessun Pest); la logica e' stata riprodotta fuori da Pest.
Non verificato: il pacchetto non e' stato installato ne' eseguito; il PHP di produzione; il comportamento a firma non valida; qualunque IdP.
Dato esterno mancante: la richiesta scritta di un gestore e i suoi metadati.
