---
title: "[STORY] PHPStan cleanup — Media"
type: story
module: Media
status: done
priority: medium
created: 2026-10-06
updated: 2026-12-01
tags: [phpstan, cleanup, bmad, media]
---

# [STORY] PHPStan cleanup — Media

## User Request

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalità, non sull'errore; aumenta la qualità del codice; usa enum al posto delle costanti».

Perimetro: segnalazioni PHPStan (level max) del modulo Media. Errori di partenza: 12 `constantTypeCoverage` (4 action diagnostiche, AwsTest, S3Test), 2 `array.offsetOverwritten`/`assign.overwritten` (diagnostica S3), 1 `assign.overwritten` (ConvertVideoCommand), 2 `assign.overwritten` (AddAttachmentAction x2), 3 `variable.unused` (AwsTest), 1 `variable.unused` (MediaBasePolicy).

## Analysis

**Scopo del codice.** Il modulo gestisce allegati/media (Spatie MediaLibrary), conversioni FFmpeg e una console di diagnostica AWS/S3/CloudFront
(`Test/Pages/S3Test`, `AwsTest`, con la logica estratta in `Actions/Diagnostic/*`).

| File | Cosa faceva davvero | Correzione |
| --- | --- | --- |
| `ConvertVideoCommand` | converte un MP4 in WebM e stampa l'URL. `$format` assegnato due volte; la transcodifica veniva **salvata due volte** (catena diretta + catena via `MediaExporterResolver`) | una assegnazione, una sola catena `MediaExporterResolver::from($export->toDisk($disk))->inFormat($format)->save($file_new)` (meta' del lavoro FFmpeg) |
| `TestBucketPermissionsAction` | sonda i permessi S3 (List/Put/Get/Delete) e restituisce `title/status/data`. `status='info'` iniziale sempre sovrascritto | ritorni diretti in `try/catch` come le action sorelle; titolo in `private const string TITLE` |
| `S3Test::test_s3_permissions` | duplicato di ~60 righe della stessa sonda (l'action non era referenziata da nessuno) | delega a `TestBucketPermissionsAction` (la logica sta nelle Action) |
| `AddAttachmentAction` (2 file identici) | aggiunge un file a una collection e imposta `created_by/updated_by`; `setName()` chiamato due volte (la prima in versione "lenient" sempre sovrascritta) | tenuta la seconda (comportamento effettivo, con `Assert::string`); rimossi import e `@param` duplicato |
| `AwsTest::test_s3_connection` / `test_s3_permissions` | `headBucket`/`listObjectsV2` lanciano `AwsException` in caso di errore: il `Result` non serve | chiamata senza assegnazione (con commento) |
| `AwsTest::test_s3_file_operations` | put -> get -> delete e dichiara `Download: OK`, ma il contenuto scaricato **non veniva mai confrontato** con `$testContent` | **logica mancante implementata**: confronto del `Body` con il contenuto caricato, esito `error` e notifica `danger` se diverso |
| `MediaBasePolicy` | `$xotData = XotData::make()` mai letto (residuo meccanico), la logica e' il bypass `super-admin` | rimosso |
| 12 costanti | non sono insiemi di valori (regione AWS, prefissi file di test, lunghezze di preview) | restano costanti, `private const string|int` |

## Acceptance Criteria

- [x] Costanti dei file segnalati tipizzate nativamente
- [x] `ConvertVideoCommand` esegue una sola transcodifica verso WebM
- [x] La sonda dei permessi S3 esiste in un solo posto (Action) e la pagina la usa
- [x] Il test file-operations AWS verifica il contenuto scaricato
- [x] Nessun `$result`/`$xotData` inutilizzato; nessuna doppia assegnazione
- [x] PHPStan: 0 errori sul modulo Media (run per path e run completo)

## GitHub (tracciamento)

- Issue: TODO (gh non installato su questa macchina)
- Discussion: TODO

Dev story: [2026-10-06-phpstan-cleanup-media.dev.md](./2026-10-06-phpstan-cleanup-media.dev.md)

## Segnalazioni `theCodingMachineSafe.function` nel test di strip dei metadati (2)

`tests/Unit/Actions/Image/StripImageMetadataActionTest.php` usava `getimagesizefromstring` e `imagecolorallocate` nativi, che in
errore ritornano `false` invece di lanciare. Le due funzioni esistono in `Safe\` (thecodingmachine/safe 3.5.0,
`generated/8.x/image.php`) e lanciano `Safe\Exceptions\ImageException`.

| Funzione | Cosa fa nel test | Cambio |
|---|---|---|
| `getimagesizefromstring` | misura la fixture in memoria prima e dopo lo strip (la rotazione EXIF si vede dallo scambio larghezza/altezza) | `use function Safe\getimagesizefromstring;`; il controllo `is_array` resta, perche' il tipo di ritorno Safe e' `?array` |
| `imagecolorallocate` | colora le fixture JPEG e PNG | `use function Safe\imagecolorallocate;`; tolto il ramo `=== false` con `RuntimeException`, che ora e' codice morto: l'errore e' l'`ImageException` di Safe |

Il test prova la stessa cosa di prima: la fixture contiene davvero GPS, `Orientation=6` o chunk `tEXt`/`iTXt` PRIMA dello strip e non li ha DOPO.
Nessun assert e nessuna fixture toccati. Corretti due commenti che dicevano il falso («Safe non lo copre»).

Verifica:

- `php -l` e Pint: ok. `phpstan analyse` sul test e su `StripImageMetadataAction.php`, neon privato: exit 0, `[OK] No errors`.
- Pest sul file: **non eseguibile in questo ambiente**. Muore in `setUp()` (`XotBaseTestCase.php:187`, prima di ogni asserzione) con
  `PDOException 1698 Access denied for user 'forge28'@'localhost'`: `Media\tests\TestCase::$connectionsToTransact` include la
  connessione `mysql`, che `config/localhost/database.php` punta al database `base_trade_test` (`DB_DATABASE_TEST`), che qui non esiste,
  con l'utente di default `forge28`. Il guasto e' identico sul codice precedente. Non ho creato ne' database ne' utenti.
- In sostituzione, script fuori repo che carica il file di test con stub di Pest e chiama gli helper sulle fixture vere:
  `stripActionImageSize` ritorna `[64, 48]` per il JPEG con GPS e `[32, 32]` per il PNG con testo, `stripActionExif` legge ancora
  `45/1, 27/1, 51/1` e `Orientation=6`, `stripActionColor` ritorna `255` per il blu, e dei byte non-immagine producono
  `Safe\Exceptions\ImageException`. L'Action in test non e' stata modificata.

## Seguito 2026-12-01: il test dipendeva da Safe 3.5.0 (6 segnalazioni)

Fase BMAD: dev. Nota in coda alla sezione precedente (commit `76f072d8`), che resta com'era.

**Errori**: 4 `function.notFound` e 2 `return.type`, tutti in
`tests/Unit/Actions/Image/StripImageMetadataActionTest.php` (righe 16, 17, 58, 63, 74).

**Causa radice**: `Safe\getimagesizefromstring` e `Safe\imagecolorallocate` esistono solo da thecodingmachine/safe 3.5.0
(2026-11-26). In questo progetto `vendor` e `composer.lock` hanno la 3.4.0, e il vincolo in `Modules/Xot/composer.json` e' `*`:
il modulo usava un'API che nessun vincolo garantisce. Non e' un falso positivo: a runtime sarebbe un errore fatale.

**Perche' non aggiornare Safe**: la 3.5.0 copre 6 funzioni in piu', fra cui `imagecolorallocate`, usata nativa 6 volte in
`Chart/app/Actions/ExportChartToPngAction.php` e `Quaeris/app/Actions/Charts/Export/ExportFilamentWidgetToPngAction.php`:
6 errori risolti qui, altri 6 (`theCodingMachineSafe.function`) la'. E il modulo e' condiviso fra progetti con versioni diverse.

**Decisione**: il test usa solo funzioni valide con entrambe le versioni.

| Prima | Dopo | Perche' |
|---|---|---|
| `Safe\getimagesizefromstring($bytes)` | `Safe\getimagesize('data://...;base64,'.base64_encode($bytes))` | presente e tipizzata in 3.4.0 e 3.5.0, lancia `ImageException`; la fixture resta in memoria, niente file temporaneo. Stesso idioma di `Quaeris/tests/Support/ChartImageSandbox.php` |
| `Safe\imagecolorallocate(...)` | `imagecolorresolve(...)` | restituisce sempre `int`, nessuna versione di Safe la copre; su un'immagine truecolor da' lo stesso colore |

`imagesx`/`imagesy` scartate: la 3.5.0 le copre e le farebbe segnalare. Nessun assert e nessuna fixture toccati.

**Verifica** (PHP 8.4.21, Safe 3.4.0):

- `php -l` e Pint: ok. `phpstan analyse Modules`: da 6 errori a `[OK] No errors`.
- PHPInsights: code 95,6, complexity 100, architecture 100, style 95,1.
- PHPMD: 4 segnalazioni prima e 4 dopo, le stesse: `@exif_read_data`, complessita' 12 di `stripActionExif()`, accesso statico a
  `Storage` e `Str`. Non introdotte qui e non toccate: sono fuori dalla richiesta.
- Pest non eseguibile in questo ambiente: il database rifiuta l'utente configurato per i test (1045), prima di ogni asserzione.
- In sostituzione, script fuori repo che carica il file di test vero con stub di Pest ed esegue helper e Action su un media in memoria:
  13 controlli su 13 (dimensioni, colori, `ImageException` sui byte non immagine, invarianti 1, 2, 4 e 5). Lo stesso script sul file di
  prima muore con `Call to undefined function Safe\imagecolorallocate()`.
- MEDIA-STRIP-INV-3 (PDF identico) non passa dagli helper modificati e non e' stata rieseguita.

**Aperto**: rieseguire Pest quando le credenziali del database di test saranno a posto.

**Sovrapposizione con `85a91feb` (issue base_quaeris_fila5#281, stesso giorno)**: una sessione parallela ha corretto lo stesso file con
le funzioni native e il controllo del `false` a mano. Con la 3.4.0 da' 0 errori come questa. Non e' stata tenuta perche' il suo
presupposto («Safe non avvolge quelle funzioni») vale solo fino alla 3.4.0: con la 3.5.0 le native tornano
`theCodingMachineSafe.function`, cioe' la segnalazione che `76f072d8` voleva togliere, e il file rimbalzerebbe fra i progetti.
