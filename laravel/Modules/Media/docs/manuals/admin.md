# Media — manuale admin

Scopo: libreria file ordinata, conversioni funzionanti e nessun
upload orfano.

Accesso: pannello Filament della base, sezione Media (ruoli e
permessi li decide la base con User; il modulo non definisce ruoli
propri).

## Operazioni (risorse reali)

1. Media (`MediaResource`): cerca per nome/tipo, apri il dettaglio,
   verifica metadati e collegamenti.
2. Conversioni (`MediaConvertResource`): stato delle conversioni
   immagine/video; una conversione fallita va letta, non ignorata.
3. Upload temporanei (`TemporaryUploadResource`): file caricati e
   non ancora collegati; sono il primo posto dove guardare se un
   utente dice «ho caricato ma non c'è».
4. Dashboard e `SettingPage`: stato e impostazioni esposte.
5. Documenti e firma: stanno in Media; non cercare un modulo
   Document separato. Nel codice censito non risulta un
   modello/resource di firma: prima di descrivere un flusso di firma
   agli utenti, verificalo nella base ospitante.

## Cosa non puoi fare

Cambiare credenziali storage/S3 dal pannello (configurazione
server); recuperare file cancellati fisicamente fuori dal modulo;
attribuire valore legale a una firma dal solo fatto che il file è in
Media.

## Errori frequenti

Conversione video lunga scambiata per bloccata; upload temporaneo
scaduto prima del salvataggio del form.

## Screenshot

Nessuno reale in repo. Da catturare: elenco `MediaResource`,
dettaglio con conversioni, elenco `TemporaryUploadResource`,
`SettingPage` (tabella in [README.md](README.md)).
