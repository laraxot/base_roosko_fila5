# Lang — manuale admin

Scopo: testi dell'interfaccia completi e coerenti in ogni lingua,
senza toccare il codice dei moduli proprietari dei testi.

Accesso: pannello Filament della base, sezione Lang (ruoli e
permessi li decide la base con User; il modulo non definisce ruoli
propri).

## Operazioni (risorse reali)

1. File di traduzione (`TranslationFileResource`): elenco file per
   modulo e lingua; apri il file da correggere.
2. Editor traduzioni: modifica i valori, non le chiavi; salva e
   ricontrolla la schermata interessata nell'applicazione.
3. Sincronizzazione chiavi: allinea le chiavi tra lingue quando un
   modulo aggiunge testi; poi traduci i valori nuovi.
4. Dashboard e `SettingPage`: stato e impostazioni esposte.

## Cosa non puoi fare

Tradurre automaticamente (nessuna traduzione automatica verificata
nel modulo); cambiare testi che stanno nel codice senza passare dal
file di lingua del modulo proprietario; abilitare nuove lingue dal
solo editor se la base non le configura.

## Errori frequenti

Chiave rinominata in una lingua sola; segnaposto (`:nome`, `:count`)
cancellati nella traduzione.

## Screenshot

Nessuno reale in repo. Da catturare: elenco
`TranslationFileResource`, editor con chiave mancante, `SettingPage`
(tabella in [README.md](README.md)).
