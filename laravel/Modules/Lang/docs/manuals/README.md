# Manuali Lang — indice

Scopo: internazionalizzazione e traduzioni dell'interfaccia, editor
admin, sincronizzazione chiavi, selettore lingua. Provider
`Modules\Lang\Providers\Filament\AdminPanelProvider` in `module.json`.

## Stato reale e pianificato

Reale nel codice censito: modelli `Translation`,
`TranslationFile`, `LanguageLine`, `TranslatableModel`; Actions per
leggere/scrivere file di traduzione, sincronizzare e unire le
chiavi, pubblicare, elencare locale traducibili e opzioni lingua;
dipendenze `mcamara/laravel-localization`,
`lara-zeus/spatie-translatable`, `rinvex/countries`,
`spatie/laravel-sluggable`; `TranslationFileResource`, editor delle
traduzioni e `LanguageSwitcherWidget`.

Non presente / non promesso: traduzione automatica dei testi;
traduzione dei contenuti inseriti dagli utenti, salvo modelli di
dominio dichiarati traducibili e già tradotti (vedi user.md).

## Ruoli veri

Il modulo non definisce ruoli propri nel codice censito (nessuna
cartella `app/Policies`, nessun riferimento a superadmin): chi entra
nel pannello `admin` lo decide la base ospitante con il modulo User.

| Ruolo | Interagisce? | Dove |
|---|---|---|
| Ospite / utente normale | Sì | Selettore lingua della base: [user.md](user.md) |
| Admin della base | Sì | Editor traduzioni: [admin.md](admin.md) |
| Superadmin della base | Come admin, nessuna funzione in più | [superadmin.md](superadmin.md) |
| Traduttore esterno senza account | No | Nessun accesso anonimo all'editor verificato |

## Confini

Non decide i testi: fornisce strumenti e convenzioni. I testi di
dominio restano nei moduli proprietari (`lang/` di ciascun modulo);
Lang li raccoglie e li rende modificabili. Documenti e firma stanno
in Media, non qui.

## Screenshot

Solo `docs/manuals/assets/front-office-home.png`, superficie
condivisa, non una schermata Lang: non usarla come prova del modulo.
Nessuno screenshot Lang reale in repo. Da catturare, esattamente:

| File da produrre | Ruolo | Schermata | Dati | Deve vedersi |
|---|---|---|---|---|
| `assets/lang-switcher-open.webp` | Ospite | Home ospitante, selettore aperto | Lingue abilitate nella base | Elenco lingue selezionabili |
| `assets/lang-page-after-switch.webp` | Ospite | Stessa pagina dopo cambio lingua | Stessa pagina | URL localizzato e testi cambiati |
| `assets/lang-translation-files-list.webp` | Admin della base | Elenco `TranslationFileResource` | File reali della base | Modulo e lingua per riga |
| `assets/lang-translation-editor-missing-key.webp` | Admin della base | Editor traduzioni | 1 chiave mancante di esempio | Chiave evidenziata e campo valore |
| `assets/lang-setting.webp` | Admin della base | `SettingPage` | — | Opzioni esposte in UI |

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/check-docs-cap.mjs` da eseguire prima di ogni push che tocca `docs/`.
