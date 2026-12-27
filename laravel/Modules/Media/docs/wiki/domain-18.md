# domain-18

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-strumenti.md`

---
title: "Media · Strumenti"
type: reference
qmd: "Media Strumenti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Media · Strumenti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [QMD Setup: Module Media](#qmd-setup-b64aa36846) · `QMD-SETUP.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-48e1c9807b) · `agent-confidence-discipline.md`
- [Massima confidenza agente](#agent-confidence-protocol-90e3946804) · `agent-confidence-protocol.md`
- [agent edit discipline: puntatore](#agent-edit-discipline-b255247561) · `agent-edit-discipline.md`
- [Configuration](#configuration-ab78ec9b49) · `configuration.md`
- [Risoluzione dei Conflitti Git nel Modulo Media](#conflitti-merge-risolti-risoluzione-git-modulo-media-2fb5161263) · `conflitti-merge-risolti-risoluzione-git-modulo-media.md`
- [git conflict resolution](#git-conflict-resolution-c07f1dea9b) · `git-conflict-resolution.md`
- [Handoff multi-org sync (STORY-003)](#git-multi-org-sync-handoff-caa8b356a5) · `git-multi-org-sync-handoff.md`
- [Media {{TYPE^}} LLM Wiki Agent Instructions](#agents-5697e42d78) · `llm-wiki/AGENTS.md`
- [Media {{TYPE^}} LLM Wiki Agent Instructions](#agents-06e19313a1) · `llm-wiki/agents.md`
- [MCP Server Configuration - Media Module](#mcp-configuration-c715fd125d) · `mcp-configuration.md`
- [Server MCP consigliati per il modulo Media](#mcp-server-consigliati-modulo-media-63d24eecb0) · `mcp-server-consigliati-modulo-media.md`
- [Server MCP consigliati per il modulo Media](#mcp-server-consigliati-81bcf4e254) · `mcp-server-consigliati.md`
- [MCP Server Consigliati per il Modulo Media](#mcp-server-recommended-consigliati-modulo-media-367a4c422a) · `mcp-server-recommended-consigliati-modulo-media.md`
- [MCP Server Consigliati per il Modulo Media](#mcp-server-recommended-f8a928a871) · `mcp-server-recommended.md`
- [Server MCP consigliati per il modulo Media](#mcp-server-consigliati-81d280d4f0) · `mcp_server_consigliati.md`
- [MCP Server Consigliati per il Modulo Media](#mcp-server-recommended-1a40b1adf4) · `mcp_server_recommended.md`
- [No AI/tool scaffold directories in module tree](#no-ai-tool-scaffold-dirs-00691c6c10) · `no-ai-tool-scaffold-dirs.md`
- [Git LFS vietato: linea guida e prototipo .gitattributes](#no-git-lfs-d89610fbd1) · `no-git-lfs.md`
- [Study](#study-86bfa96103) · `prompts/study.md`
- [QMD Setup: Module Media](#qmd-setup-aae4857211) · `qmd-setup.md`
- [Media {{TYPE^}} LLM Wiki Agent Instructions](#agents-254792b8f5) · `wiki/AGENTS.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-59dabd9b50) · `wiki/agent-confidence-discipline.md`
- [Massima confidenza agente](#agent-confidence-protocol-022cefdbef) · `wiki/agent-confidence-protocol.md`
- [agent edit discipline: puntatore](#agent-edit-discipline-2c50971781) · `wiki/agent-edit-discipline.md`
- [Agent instructions](#agents-34947056f5) · `wiki/agents.md`
- [Git Conflict Inventory](#git-merge-conflict-inventory-537ef5e8b0) · `wiki/troubleshooting/git-merge-conflict-inventory.md`

<a id="qmd-setup-b64aa36846"></a>

## QMD Setup: Module Media

Fonte `QMD-SETUP.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "QMD SETUP"
issues: []
discussions: []
title: "QMD Setup: Module Media"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [qmd, search, docs, performance]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# QMD Setup per Module **Media**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in `.qmd/index.yml` che include tutti i moduli.

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
\`\`\`bash
qmd search "<topic>" -c media
# Cerca solo in ./laravel/Modules/Media/docs/wiki/
\`\`\`

**Ricerca globale** (tutto il progetto):
\`\`\`bash
qmd search "<topic>"
# Cerca in docs/wiki/ + tutti i moduli
\`\`\`

### Cache Location

- **Cache path**: ${HOME}/.cache/qmd-cache/
- **Fuori dal repo**: ✅ OK: non committata
- **Pulizia cache**: `rm -rf ~/.cache/qmd-cache/`

### Performance Tips

1. **Rebuild index dopo modifiche**:
\`\`\`bash
qmd index rebuild --force
\`\`\`

2. **Usa -c per limitare scope**:
\`\`\`bash
qmd search "form" -c media  # Solo questo modulo
\`\`\`

3. **Evita query troppo generiche**: più specifico = risultati migliori

## Integrazione con l'On-Demand Pattern

## Troubleshooting

| Problema | Soluzione |
|----------|-----------|
| Risultati non aggiornati | `qmd index rebuild --force` |
| Ricerca lenta | Limita con `-c media` |
| Cache corrotta | `rm -rf ~/.cache/qmd-cache/` |

## Riferimenti

- [Global QMD Config](../qmd.md) (root docs)
- [Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](domain-07.md#on-demand-pattern-f9bad3ffd7)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*


<a id="agent-confidence-discipline-48e1c9807b"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `agent-confidence-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "agent confidence discipline"
issues: []
discussions: []
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
status: approved
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/152"
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.


<a id="agent-confidence-protocol-90e3946804"></a>

## Massima confidenza agente

Fonte `agent-confidence-protocol.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "agent confidence protocol"
issues: []
discussions: []
title: "Massima confidenza agente"
type: reference
status: approved
tags: [agents, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../../../docs/wiki/rules/agent-confidence-protocol.md"
~~~

</details>

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.


<a id="agent-edit-discipline-b255247561"></a>

## agent edit discipline: puntatore

Fonte `agent-edit-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "agent edit discipline"
issues: []
discussions: []
title: agent edit discipline: puntatore
type: reference
updated: 2026-05-21
status: draft
~~~

</details>

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

## Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Context overflow / Autocompact: [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)
- Deduplica docs: [../../../../docs/wiki/how-to/module-docs-deduplication.md](../../../../docs/wiki/how-to/module-docs-deduplication.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)


<a id="configuration-ab78ec9b49"></a>

## Configuration

Fonte `configuration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Configuration"
module: "Media"
type: concept
tags: [configuration]
created: 2026-07-14
updated: 2026-07-14
qmd: "configuration"
related:
  - "./webm.md"
status: draft
~~~

</details>

# Configuration


<a id="conflitti-merge-risolti-risoluzione-git-modulo-media-2fb5161263"></a>

## Risoluzione dei Conflitti Git nel Modulo Media

Fonte `conflitti-merge-risolti-risoluzione-git-modulo-media.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Risoluzione dei Conflitti Git nel Modulo Media"
module: "Media"
type: concept
tags: [conflitti, merge, risolti, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "conflitti merge risolti 1"
related:
  - "./webm.md"
status: superseded
superseded_by: conflitti-merge-risolti.md
~~~

</details>

# Risoluzione dei Conflitti Git nel Modulo Media

## Panoramica

Questo documento descrive i conflitti di merge Git risolti nel modulo Media e fornisce esempi delle soluzioni adottate. La risoluzione dei conflitti è stata effettuata seguendo le linee guida generali del progetto, con particolare attenzione alla tipizzazione forte, alla documentazione completa e alla coerenza del codice.

## Collegamenti con la Documentazione Principale

Per una panoramica generale sulla risoluzione dei conflitti Git nel progetto, consultare:

- [Risoluzione Conflitti Git](../../../../../docs/risoluzione_conflitti_git.md)
- [Report completo di intervento](../../../../../docs/logs/conflict_resolution_report.md)
- [Gestione Git con Script Bash](../../../../../docs/bashscripts/gestione_git.md)

## Collegamenti alle Risoluzioni Specifiche

- [Risoluzione conflitto VideoEntry](domain-09.md#risoluzione-conflitti-video-entry-d784d033a9)
- [Risoluzione conflitto MediaConvertResource](../../../../../docs/media_convert_resource_conflict.md)

## File Risolti

### 1. TemporaryUploadPathGenerator.php

**Problema**: Conflitto nella definizione dei metodi e nella gestione dei percorsi dei file temporanei.

**Soluzione**: È stata mantenuta l'implementazione più recente con percorsi basati su ID e prefissi configurabili, aggiungendo documentazione PHPDoc completa.

```php
/**
 * Ottiene un percorso base univoco per il media dato.
 *
 * @param \Modules\Media\Models\Media $media Il modello media per cui generare il percorso base
 */
protected function getBasePath(Media $media): string
{
    Assert::string($prefix = config('media-library.prefix', ''));
    Assert::string($id = $media->getKey());
    $key = md5($media->uuid.$id);

    if ($prefix !== '') {
        return $prefix.'/'.$key;
    }

    return $key;
}
```

### 2. ConvertVideoByMediaConvertAction.php

**Problema**: Conflitto nell'implementazione del metodo `execute()` con differenze nel ritorno della funzione e nella gestione delle notifiche.

**Soluzione**: È stata combinata l'implementazione che include le notifiche Filament con la documentazione PHPDoc completa e il controllo degli errori più dettagliato.

```php
/**
 * Esegue la conversione del video.
 *
 * @param ConvertData $data I dati di configurazione per la conversione
 * @param MediaConvert $record Il record MediaConvert che tiene traccia della conversione
 *
 * @throws \Exception Se il file non esiste o se mancano parametri essenziali
 *
 * @return string|null L'URL del file convertito o null in caso di errore
 */
public function execute(ConvertData $data, MediaConvert $record): ?string
{
    $starting_time = microtime(true);

    if (!$data->exists()) {
        throw new \Exception('Il file non esiste');
    }

    // Resto dell'implementazione...
}
```

### 3. MediaConvert.php

**Problema**: Conflitto nei metodi getter che accedono alle proprietà del media collegato.

**Soluzione**: È stata adottata la sintassi con l'operatore di accesso sicuro alle proprietà nullable (`?->`) per una maggiore leggibilità e robustezza, aggiungendo documentazione PHPDoc chiara.

```php
/**
 * Ottiene il disco di storage dal media collegato.
 */
public function getDiskAttribute(?string $value): ?string
{
    return $this->media?->disk;
}

/**
 * Ottiene il percorso del file originale dal media collegato.
 */
public function getFileAttribute(?string $value): ?string
{
    return $this->media?->id.'/'.$this->media?->file_name;
}
```

### 4. ConvertVideoByConvertDataAction.php

**Problema**: Conflitto nell'implementazione del metodo principale con differenze nella gestione dell'output e nelle notifiche.

**Soluzione**: È stata integrata la versione con le notifiche Filament e il tracciamento del progresso, mantenendo i controlli di validità più rigorosi.

### 5. SubtitleService.php

**Problema**: Conflitto nella modalità di aggiornamento del modello Eloquent nel metodo `upateModel()`. Le versioni in conflitto differivano nella gestione dell'assegnazione e nell'utilizzo di `tap($this->model)->update($up)`.

**Intento funzionale**: Garantire che il modello venga aggiornato in modo atomico e che l'istanza aggiornata venga sempre assegnata correttamente alla proprietà. L'obiettivo è mantenere la robustezza, evitare duplicazioni e assicurare coerenza con il resto della codebase.

**Decisione architetturale**: È stata adottata la versione che utilizza `tap($this->model)->update($up)`, eliminando linee ridondanti e mantenendo lo stile coerente. Questa scelta garantisce che l'oggetto model sia sempre aggiornato e pronto per un utilizzo successivo.

Per approfondimenti generali sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../docs/risoluzione_conflitti_git.md).

---

**Collegamento bidirezionale:** questo file è referenziato anche nella documentazione principale in `/docs/risoluzione_conflitti_git.md`.

```php
/**
 * @return array<int, array<string, float|int|string|mixed>>
 *
 * @psalm-return list{0?: array{sentence_i: int<0, max>, item_i: int<0, max>, start: float|int, end: float|int, time: string, text: mixed},...}
 */
public function getFromXml(): array
{
    // Implementazione...
}
```

**Problema**: Conflitto nella definizione dei tipi di ritorno PHPDoc per il metodo `getFromXml()` con diverse versioni di tipizzazione dei dati.

**Soluzione**: È stata adottata la versione con la tipizzazione più dettagliata e completa, preservando anche il commento psalm che fornisce informazioni più specifiche sulla struttura dell'array.

```php
/**
 * @return array<int, array{
 *  start: int,
 *  end: int,
 *  text: string,
 * }>
 *
 * @psalm-return array<int, array{
 *  start: int,
 *  end: int,
 *  text: string,
 * }>
 */
public function getFromXml($xmlFile)
{
    // Implementazione...
}
```

### 6. ConvertVideoAction.php

**Problema**: Conflitto nella gestione degli import e nella struttura del metodo execute. Le versioni in conflitto differivano nell'ordine degli import e nella presenza di linee vuote superflue tra i blocchi di codice.

**Intento funzionale**: Garantire chiarezza e leggibilità, mantenendo la coerenza con il resto del modulo e assicurando che la logica di conversione video sia atomica e facilmente manutenibile.

**Decisione architetturale**: È stata adottata la versione che mantiene gli import ordinati e privi di duplicazioni, eliminando linee vuote inutili e assicurando che la logica del metodo sia compatta e leggibile. Nessuna modifica funzionale è stata introdotta, ma solo miglioramenti di stile e mantenibilità.

Per approfondimenti generali sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../docs/risoluzione_conflitti_git.md).

---

**Collegamento bidirezionale:** questo file è referenziato anche nella documentazione principale in `/docs/risoluzione_conflitti_git.md`.

### 6. VideoStream.php

**Problema**: Conflitto nella modalità di restituzione del percorso del file convertito. Le versioni in conflitto differivano nell'utilizzo di `Storage::disk()->url()` vs `Storage::disk()->path()`.

**Intento funzionale**: Standardizzare la modalità di restituzione dei percorsi file in tutto il modulo Media.

**Decisione architetturale**: È stata adottata la versione che utilizza `Storage::disk($disk_mp4)->path($file_new)` per mantenere coerenza con le altre azioni di conversione e per evitare la generazione di URL quando non necessaria.

Per approfondimenti generali sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../docs/risoluzione_conflitti_git.md).

### 7. VideoStream.php

**Problema**: Conflitto nella costruzione e inizializzazione del servizio VideoStream, con differenze nell'implementazione delle tipizzazioni e nel metodo di ottenere il MIME type.

**Soluzione**: È stata adottata la versione più robusta che determina il MIME type in base all'estensione del file anziché utilizzare il metodo `mimeType()` di Laravel. Questo approccio è più efficiente e riduce la dipendenza da metodi esterni potenzialmente instabili.

```php
/**
 * Initialize the video stream.
 *
 * @param  string $disk  The disk storage name
 * @param  string $path  The path to the video file
 *
 * @throws Exception If the file does not exist or other errors
 */
public function __construct(string $disk, string $path)
{
    $filesystem = Storage::disk($disk);

    if (! $filesystem->exists($path)) {
        throw new Exception("File does not exist at path: {$path}");
    }

    // Determina il MIME type in base all'estensione del file
    $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mime = $this->mimeTypes[$extension] ?? 'application/octet-stream';

    // Resto dell'implementazione...
}
```

### 8. MediaResource.php

**Problema**: Conflitto nella struttura dello schema del form per la risorsa Media, con differenze nell'uso di chiavi nominate vs componenti Filament direttamente.

**Soluzione**: È stata adottata la versione più moderna e conforme alle convenzioni Filament, utilizzando i componenti direttamente senza chiavi nominate, mantenendo l'icona di navigazione e le funzionalità complete.

```php
protected static ?string $model = Media::class;
protected static ?string $navigationIcon = 'fas-photo-film';

/**
 * @return array<string, \Filament\Forms\Components\Component>
 */
public static function getFormSchema(): array
{
    return [
        FileUpload::make('file')
            ->hint(static::trans('fields.file_hint'))
            ->storeFileNamesIn('original_file_name')
            ->visibility('private')
            ->required()
            ->columnSpanFull(),
        Radio::make('attachment_type'),
        TextInput::make('name')
            ->translateLabel()
            ->hint(static::trans('fields.name.hint'))
            ->autocomplete(false)
            ->maxLength(255)
            ->columnSpanFull(),
    ];
}
```

### 9. test.blade.php

**Problema**: Conflitto nelle variabili utilizzate nel template Blade per accedere alle proprietà degli oggetti, con errori di sintassi nelle proprietà.

**Soluzione**: È stata adottata la versione che utilizza correttamente le proprietà dell'oggetto con il riferimento `->id` invece della versione incompleta `->` che causava errori di sintassi.

```blade
<h4>[{{ $change_cat->id }}]{{ $change_cat->title }}</h4>
@foreach ($changes->where('id_cat', $change_cat->id) as $change)
    <h5>[{{ $change->id }}]{{ $change->title }}</h5>

    <div class="btn-group btn-group-toggle">
        <x-filament-forms::field-wrapper.label class="btn btn-danger">
            <input type="radio" wire:model="qty.{{ $change_cat->id }}.{{ $change->id }}"
                name="qty[{{ $change_cat->id }}][{{ $change->id }}]" autocomplete="off" value="-1">
            @if (isset($qty[$change_cat->id][$change->id]) && $qty[$change_cat->id][$change->id] == -1)
                [-]
            @else
                -
            @endif
        </label>
        <!-- Resto dell'implementazione... -->
    </div>
@endforeach
```

### 10. MediaConvertResource.php

**Problema**: Conflitto tra tre versioni della stessa risorsa Filament, con differenze nell'implementazione dello schema del form e nella navigazione.

**Soluzione**: È stata adottata la versione che segue le best practice Filament più recenti, unendo la completezza della documentazione PHPDoc di una versione con la struttura moderna della definizione del form dell'altra versione.

```php
protected static ?string $model = MediaConvert::class;
protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

/**
 * Restituisce lo schema del form per la risorsa MediaConvert.
 * @return array<int, \Filament\Forms\Components\Component>
 */
public static function getFormSchema(): array
{
    return [
        Radio::make('format')
            ->options([
                'webm' => 'webm',
                // 'webm02' => 'webm02',
            ])
            ->inline()
            ->inlineLabel(false),
        Radio::make('codec_video')
            ->options([
                'libvpx-vp9' => 'libvpx-vp9',
                'libvpx-vp8' => 'libvpx-vp8',
            ])
            ->inline()
            ->inlineLabel(false),
        // Resto dell'implementazione...
    ];
}
```

Per dettagli completi sulla risoluzione di MediaConvertResource, vedere [documentazione dedicata](../../../../../docs/media_convert_resource_conflict.md).

### 11. Merge.php

**Problema**: Conflitti storici nella gestione dei driver di Intervention Image, nella modalità di composizione delle immagini e nella gestione dei parametri di input/output.

**Intento funzionale**: Garantire una composizione orizzontale delle immagini robusta, efficiente e compatibile con la pipeline Media, mantenendo la massima leggibilità e manutenibilità del codice.

**Decisione architetturale**: È stata adottata la versione che utilizza il driver Gd di Intervention Image, con gestione esplicita delle dimensioni della canvas e posizionamento progressivo delle immagini. La soluzione mantiene la compatibilità con l'ecosistema Laravel e assicura la massima chiarezza del flusso di composizione.

Per approfondimenti generali sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../docs/risoluzione_conflitti_git.md).

---

**Collegamento bidirezionale:** questo file è referenziato anche nella documentazione principale in `/docs/risoluzione_conflitti_git.md`.

### 10. VideoEntry.php

**Decisione architetturale**: È stata adottata la versione che utilizza il driver Gd di Intervention Image, con gestione esplicita delle dimensioni della canvas e posizionamento progressivo delle immagini. La soluzione mantiene la compatibilità con l'ecosistema Laravel e assicura la massima chiarezza del flusso di composizione.

Per approfondimenti generali sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../docs/risoluzione_conflitti_git.md).

### 12. VideoEntry.php

**Problema**: Conflitto nell'implementazione del componente VideoEntry, con differenze nella gestione dei tipi e nella formattazione.

**Soluzione**: È stata adottata l'implementazione più robusta con controlli di tipo completi e documentazione dettagliata, mantenendo la coerenza stilistica senza linee vuote superflue. Per dettagli completi, vedere [documentazione dedicata](domain-09.md#risoluzione-conflitti-video-entry-d784d033a9).

## Principi di Risoluzione Applicati

Nella risoluzione dei conflitti sono stati applicati i seguenti principi:

1. **Tipizzazione Forte**: Mantenere e migliorare la tipizzazione dei parametri e dei valori di ritorno.
2. **Documentazione Completa**: Aggiungere o preservare la documentazione PHPDoc dettagliata.
3. **Robustezza**: Preferire implementazioni che gestiscono correttamente i casi limite.
4. **Compatibilità**: Assicurare la compatibilità con il resto del sistema, in particolare con Filament.
5. **Modernità**: Adottare funzionalità moderne di PHP come l'operatore `?->`.
6. **Leggibilità**: Migliorare la leggibilità del codice con nomi descrittivi e commenti utili.

## Verifica e Test

Dopo la risoluzione, i file sono stati verificati con:

1. **Analisi Statica**: Esecuzione di PHPStan per identificare errori di tipo.
2. **Test Funzionali**: Verifica delle funzionalità principali tramite test manuali.

## Best Practices Future

Per prevenire o gestire meglio i conflitti Git in futuro:

1. **Lavoro su File Separati**: Evitare modifiche simultanee agli stessi file da parte di diversi sviluppatori.
2. **Pull Frequenti**: Aggiornare regolarmente la propria copia di lavoro con gli ultimi cambiamenti.
3. **Commit Piccoli e Frequenti**: Preferire commit più piccoli e ben documentati.
4. **Documentazione**: Documentare le decisioni prese durante la risoluzione dei conflitti.
5. **Standardizzazione**: Seguire le convenzioni di codice e documentazione del progetto.

## Riferimenti

- [Documentazione Laravel FFMpeg](https://github.com/protonemedia/laravel-ffmpeg)
- [PHP 8.x Nullsafe Operator](https://www.php.net/manual/en/migration80.new-features.php#migration80.new-features.nullsafe-operator)

- [PHPStan Documentation](https://phpstan.org/user-guide/getting-started)

## Conflitti nell'integrazione FFmpeg (15/06/2024)

I problemi di conflitto nei file relativi all'integrazione di FFmpeg erano principalmente legati a:

1. **Duplicazione di importazioni**: Diversi namespace erano importati più volte.
2. **Incoerenza nelle restituzioni**: Alcune azioni convertivano i path in URL, altre restituivano solo il path.
3. **Spazi bianchi e linee vuote eccessive**: Lo stile di codice era inconsistente.

### Azioni intraprese

#### 1. File `Merge.php`
- Rimossi duplicati delle importazioni
- Eliminati spazi e linee vuote eccessive
- Mantenuta una struttura coerente con il pattern utilizzato in altre azioni

#### 2. File `ConvertVideoAction.php`
- Ordinato e deduplicato le importazioni
- Standardizzato a `Storage::disk($disk_mp4)->path($file_new)` per coerenza
- Uniformato lo stile di codice

### Documentazione

Per maggiori dettagli, consultare il [documento dedicato alla risoluzione dei conflitti FFmpeg](domain-09.md#risoluzione-conflitti-ffmpeg-24b92a1245).


<a id="git-conflict-resolution-c07f1dea9b"></a>

## git conflict resolution

Fonte `git-conflict-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "git conflict resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "git conflict resolution"
issues: []
discussions: []
created_at: '2026-07-31'
status: draft
~~~

</details>

# Audit collisioni Git committate in bashscripts

Risoluzione deterministica per singolo blocco: lato non vuoto, superset, metadata `updated` più recente, quindi HEAD come spareggio conservativo.

| File | Blocchi | Decisioni | SHA-256 prima → dopo |
|---|---:|---|---|
| `laravel/Modules/Media/docs/code-quality-improvement-report.md` | 1 | shorter_tiebreak=1 | `dd69871c8241` → `1753fade1da4` |


<a id="git-multi-org-sync-handoff-caa8b356a5"></a>

## Handoff multi-org sync (STORY-003)

Fonte `git-multi-org-sync-handoff.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "git multi org sync handoff"
title: "Handoff multi-org sync (STORY-003)"
type: handoff
tags: [git, multi-org, bmad, story-003]
created: 2026-07-21
updated: 2026-07-23
module: "Media"
issues:
  - "https://github.com/provtv/module_media_fila5/issues/13"
discussions:
  - "https://github.com/provtv/base_ptv_fila5/discussions/204"
status: draft
~~~

</details>

# Handoff: multi-org sync (STORY-003)

## Scopo

Allineare questo owner ai remote raggiungibili (**0 0**, working tree clean) e documentare decisioni di sessione 2026-07-21.

## Perché

Un tree dirty o un remote dietro/avanti **non** è sincronizzato, anche se l’altro org è a posto. Su PTVX i path vivono in `gitmodules.ini` con org `provtv` (+ `laraxot` se esiste).

## Link

| Tipo | URL |
|------|-----|
| Issue owner | https://github.com/provtv/module_media_fila5/issues/13 |
| Discussion | https://github.com/provtv/base_ptv_fila5/discussions/204 |
| Hub base issue | https://github.com/provtv/base_ptv_fila5/issues/203 |
| Hub base discussion | https://github.com/provtv/base_ptv_fila5/discussions/204 |
| Story monorepo | `docs/stories/STORY-003-multi-org-sync-geo-boundary-bashscripts.md` |

## Regole rapide

1. `cd` owner → `git remote -v` → fetch tutti → merge senza force → push tutti
2. Dopo edit PHP: phpstan/phpmd/phpinsights scoped (prompt `02-gitmodules-sync.md`)
3. Mai `git restore`: forward-only
4. UI: non reintrodurre `InteractiveMap` (dominio Geo)

## Note owner

Sync multi-org verificato (dirty tree + env S3/Intervention v4 nella sessione).

## Stato sync 2026-07-23

- Remotes: `laraxot` + `provtv` (entrambi `git@github.com:.../module_media_fila5.git`), entrambi **reachable**.
- Working tree già pulito al check (nessun commit locale da fare in questo giro).
- `laraxot/dev`: **0 avanti / 0 dietro**: già allineato.
- `provtv/dev`: eravamo **3 commit avanti** (`688021b` merge da laraxot, `d0a6177`, `d7f0ecc` release 0.0.3-dev.10), merge-base presente (storia correlata, non unrelated) → `git push provtv dev` fast-forward `ee8c47f..688021b`, nessun conflitto.
- Nessun merge/rebase necessario, nessuna risoluzione di conflitti.
- Nota: una sessione precedente (2026-07-22 ~23:05, vedi `docs/chat/multi-agent-standing-coordination.md`) aveva segnalato Media come `DIVERGE`; al check odierno la situazione risultava già risolta/allineata (probabile fix di un'altra sessione nel frattempo).
- Finale `git status`: `On branch dev`, up to date con `provtv/dev` e `laraxot/dev`, working tree clean.


<a id="agents-5697e42d78"></a>

## Media {{TYPE^}} LLM Wiki Agent Instructions

Fonte `llm-wiki/AGENTS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Media {{TYPE^}} LLM Wiki Agent Instructions"
module: "Media"
type: concept
tags: [AGENTS]
created: 2026-07-14
updated: 2026-07-14
qmd: "agents"
related:
  - "./webm.md"
status: draft
~~~

</details>

# Media {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** Media
> **Scope:** Media-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Media Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links
- Use wikilinks: `[[concepts/page]]`

### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

## When to Use Module Wiki vs Project Wiki

### Create Module Page If:
- Concept is unique to Media
- Pattern is Media-specific
- Decision only affects Media

### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

## Workflows

### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

## Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

## Quality Checklist

### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

## Related Documentation

- [Project Wiki Integration](../README.md)
- [Project Wiki Agent Instructions](domain-18.md#agents-254792b8f5)
- [Module Documentation](../../../README.md)

---

<!-- Merged from agents.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Agent instructions"
type: reference
tags: [agents, coding-agent, llm-wiki]
created: 2026-07-01
updated: 2026-07-01
qmd: "istruzioni agenti LLM wiki modulo"
issues: []
discussions: []
related:
  - ./coding-agent-manifests.md
---

# Media {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** Media
> **Scope:** Media-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Media Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links
- Use wikilinks: `[[concepts/page]]`

### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

## When to Use Module Wiki vs Project Wiki

### Create Module Page If:
- Concept is unique to Media
- Pattern is Media-specific
- Decision only affects Media

### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

## Workflows

### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

## Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

## Quality Checklist

### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

## Related Documentation

- [Project Wiki Integration](../README.md)
- [Project Wiki Agent Instructions](domain-18.md#agents-254792b8f5)
- [Module Documentation](../../../README.md)
---
- [Module Documentation](../../../README.md)


<a id="agents-06e19313a1"></a>

## Media {{TYPE^}} LLM Wiki Agent Instructions

Fonte `llm-wiki/agents.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Media {{TYPE^}} LLM Wiki Agent Instructions"
module: "Media"
type: concept
tags: [AGENTS]
created: 2026-07-14
updated: 2026-07-14
qmd: "agents"
related:
  - "./webm.md"
status: draft
~~~

</details>

# Media {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** Media
> **Scope:** Media-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Media Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links
- Use wikilinks: `[[concepts/page]]`

### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

## When to Use Module Wiki vs Project Wiki

### Create Module Page If:
- Concept is unique to Media
- Pattern is Media-specific
- Decision only affects Media

### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

## Workflows

### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

## Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

## Quality Checklist

### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

## Related Documentation

- [Project Wiki Integration](../README.md)
- [Project Wiki Agent Instructions](domain-18.md#agents-254792b8f5)
- [Module Documentation](../../../README.md)

---

<!-- Merged from agents.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Agent instructions"
type: reference
tags: [agents, coding-agent, llm-wiki]
created: 2026-07-01
updated: 2026-07-01
qmd: "istruzioni agenti LLM wiki modulo"
issues: []
discussions: []
---
related:
  - "./webm.md"
---
# Media {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** Media
> **Scope:** Media-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Media Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links
- Use wikilinks: `[[concepts/page]]`

### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

## When to Use Module Wiki vs Project Wiki

### Create Module Page If:
- Concept is unique to Media
- Pattern is Media-specific
- Decision only affects Media

### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

## Workflows

### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

## Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

## Quality Checklist

### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

## Related Documentation

- [Project Wiki Integration](../README.md)
- [Project Wiki Agent Instructions](domain-18.md#agents-254792b8f5)
- [Module Documentation](../../../README.md)


<a id="mcp-configuration-c715fd125d"></a>

## MCP Server Configuration - Media Module

Fonte `mcp-configuration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "MCP Server Configuration - Media Module"
module: "Media"
type: concept
tags: [mcp, configuration]
created: 2026-07-14
updated: 2026-07-14
qmd: "mcp configuration"
related:
  - "./webm.md"
status: draft
~~~

</details>

# MCP Server Configuration - Media Module


**Status**: ✅ Configured
**MCP Servers**: Asana, ClickUp, Filesystem, Database, Redmine (Planned)

---

## 📋 Overview

The Media module's MCP configuration enables AI assistants to interact with:
- **Asana Work Graph** - Task and project management
- **ClickUp Workspace** - Advanced task workflows and time tracking
- **Redmine** - Project management (planned, requires self-hosted instance)
- **Filesystem** - Direct file access
- **Database** - SQLite queries for data inspection

---

## 🔧 Configuration

### Active MCP Servers

```json
{
  "mcpServers": {
    "asana": {
      "command": "npx",
      "args": ["mcp-remote", "https://mcp.asana.com/sse"],
      "description": "Asana Work Graph integration"
    },
    "clickup": {
      "command": "npx",
      "args": ["-y", "mcp-remote", "https://mcp.clickup.com/mcp"],
      "description": "ClickUp workspace integration"
    },
    "filesystem": {
      "command": "npx",
      "args": ["-y", "@modelcontextprotocol/server-filesystem", "/var/www/_bases/base_<nome progetto>/laravel"],
      "description": "Access to Media module files"
    },
    "database": {
      "command": "npx",
      "args": ["-y", "@bytebase/dbhub"],
      "env": {
        "DATABASE_URL": "sqlite:///var/www/_bases/base_<nome progetto>/laravel/database/database.sqlite"
      },
      "description": "SQLite database queries"
    }
  }
}
```

---

## 🚀 Usage Examples

### Asana Integration
```bash
# Create task
"Create task in '<nome progetto> - Media Module' project: 'Increase test coverage to 90%'"

# Update status
"Update task 'Reduce PHPStan suppressions' status to 'In Progress'"

# Log time
"Log 3 hours on task 'Consolidate documentation'"
```

### ClickUp Integration
```bash
# Create task
"Create task in 'Media Development' space: 'Increase test coverage to 90%'"

# Update status
"Update task 'Reduce PHPStan suppressions' status to 'In Progress'"

# Log time
"Log 3 hours on task 'Consolidate documentation'"
```

### Redmine Integration (Planned)
```bash
# Create issue
"Create issue in project 'Media Module': task 'Increase test coverage to 90%' (Priority: Medium)"
```

---

## 📊 MCP Servers Comparison

| Server | Status | Auth | Best For |
|--------|--------|------|----------|
| **Asana** | ✅ Active | OAuth | Established workflows |
| **ClickUp** | ✅ Active | OAuth | Time tracking, reports |
| **Redmine** | 🔄 Planned | API Key | Self-hosted, custom workflows |
| **Filesystem** | ✅ Active | N/A | Direct file access |
| **Database** | ✅ Active | N/A | Schema inspection |

---

## 📝 Best Practices

1. **Task Naming Convention**: Include module prefix `[Media]`
2. **Tagging**: Use consistent tags across platforms
3. **Use Asana for**: Established workflows, team collaboration
4. **Use ClickUp for**: Time tracking, executive reports
5. **Use Redmine for**: Self-hosted requirements (when implemented)

---

## 📚 Related Documentation

- [Asana MCP Configuration](../../../../docs/mcp-asana-configuration.md)
- [ClickUp MCP Configuration](../../../../docs/mcp-clickup-configuration.md)
- [Redmine MCP Configuration](../../../../docs/mcp-redmine-configuration.md)
- [Media Module Roadmap](./roadmap-[date].md)

---

## 🔄 Updates

- **[DATE]**: Added ClickUp support
- **[DATE]**: Planned Redmine integration
- **Servers Active**: 4 (Asana, ClickUp, Filesystem, Database)

---

**Module**: Media (File & Asset Management)
**MCP Version**: 2.0.0
---
**Last Review**: 31 Gennaio 2026


<a id="mcp-server-consigliati-modulo-media-63d24eecb0"></a>

## Server MCP consigliati per il modulo Media

Fonte `mcp-server-consigliati-modulo-media.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Server MCP consigliati per il modulo Media"
module: "Media"
type: concept
tags: [mcp, server, consigliati, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "mcp server consigliati 1"
related:
  - "./webm.md"
status: superseded
superseded_by: mcp-server-consigliati.md
~~~

</details>

# Server MCP consigliati per il modulo Media

## Scopo del modulo
Gestione, manipolazione e automazione di file e media.

## Server MCP consigliati
- **filesystem**: Per leggere/scrivere file, gestire asset e media.
- **fetch**: Per recuperare dati o file da fonti esterne.
- **memory**: Per mantenere stato tra operazioni di manipolazione file/media.
- **everything**: Per avere tutte le funzionalità MCP disponibili.

## Esempio di configurazione MCP
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] },
    "everything": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-everything"] }
  }
}
```

**Nota:**
Aggiungi solo i server che realmente ti servono per il tuo workflow.


<a id="mcp-server-consigliati-81bcf4e254"></a>

## Server MCP consigliati per il modulo Media

Fonte `mcp-server-consigliati.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Server MCP consigliati per il modulo Media"
module: "Media"
type: concept
tags: [mcp, server, consigliati]
created: 2026-07-14
updated: 2026-07-14
qmd: "mcp server consigliati"
related:
  - "./webm.md"
status: draft
~~~

</details>

# Server MCP consigliati per il modulo Media

## Scopo del modulo
Gestione, manipolazione e automazione di file e media.

## Server MCP consigliati
- **filesystem**: Per leggere/scrivere file, gestire asset e media.
- **fetch**: Per recuperare dati o file da fonti esterne.
- **memory**: Per mantenere stato tra operazioni di manipolazione file/media.
- **everything**: Per avere tutte le funzionalità MCP disponibili.

## Esempio di configurazione MCP
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] },
    "everything": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-everything"] }
  }
}
```

**Nota:**
Aggiungi solo i server che realmente ti servono per il tuo workflow.


<a id="mcp-server-recommended-consigliati-modulo-media-367a4c422a"></a>

## MCP Server Consigliati per il Modulo Media

Fonte `mcp-server-recommended-consigliati-modulo-media.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "MCP Server Consigliati per il Modulo Media"
module: "Media"
type: concept
tags: [mcp, server, recommended, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "mcp server recommended 1"
related:
  - "./webm.md"
status: superseded
superseded_by: mcp-server-recommended.md
~~~

</details>

# MCP Server Consigliati per il Modulo Media

## Scopo del Modulo
Gestione media, upload, conversioni e streaming.

## Server MCP Consigliati
- `filesystem`: Per gestione file media, upload e conversioni.
- `fetch`: Per recupero o invio media a servizi esterni.
- `memory`: Per caching temporaneo durante le operazioni di conversione.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}
```

## Note
- Personalizza la configurazione per esigenze di streaming o CDN.


<a id="mcp-server-recommended-f8a928a871"></a>

## MCP Server Consigliati per il Modulo Media

Fonte `mcp-server-recommended.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "MCP Server Consigliati per il Modulo Media"
module: "Media"
type: concept
tags: [mcp, server, recommended]
created: 2026-07-14
updated: 2026-07-14
qmd: "mcp server recommended"
related:
  - "./webm.md"
status: draft
~~~

</details>

# MCP Server Consigliati per il Modulo Media

## Scopo del Modulo
Gestione media, upload, conversioni e streaming.

## Server MCP Consigliati
- `filesystem`: Per gestione file media, upload e conversioni.
- `fetch`: Per recupero o invio media a servizi esterni.
- `memory`: Per caching temporaneo durante le operazioni di conversione.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}
```

## Note
- Personalizza la configurazione per esigenze di streaming o CDN.


<a id="mcp-server-consigliati-81d280d4f0"></a>

## Server MCP consigliati per il modulo Media

Fonte `mcp_server_consigliati.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Server MCP consigliati per il modulo Media"
module: "Media"
type: concept
tags: [mcp, server, consigliati]
created: 2026-07-14
updated: 2026-07-14
qmd: "mcp server consigliati"
related:
  - "./webm.md"
status: superseded
superseded_by: mcp-server-consigliati.md
~~~

</details>

# Server MCP consigliati per il modulo Media

## Scopo del modulo
Gestione, manipolazione e automazione di file e media.

## Server MCP consigliati
- **filesystem**: Per leggere/scrivere file, gestire asset e media.
- **fetch**: Per recuperare dati o file da fonti esterne.
- **memory**: Per mantenere stato tra operazioni di manipolazione file/media.
- **everything**: Per avere tutte le funzionalità MCP disponibili.

## Esempio di configurazione MCP
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] },
    "everything": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-everything"] }
  }
}
```

**Nota:**
Aggiungi solo i server che realmente ti servono per il tuo workflow.


<a id="mcp-server-recommended-1a40b1adf4"></a>

## MCP Server Consigliati per il Modulo Media

Fonte `mcp_server_recommended.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "MCP Server Consigliati per il Modulo Media"
module: "Media"
type: concept
tags: [mcp, server, recommended]
created: 2026-07-14
updated: 2026-07-14
qmd: "mcp server recommended"
related:
  - "./webm.md"
status: superseded
superseded_by: mcp-server-recommended.md
~~~

</details>

# MCP Server Consigliati per il Modulo Media

## Scopo del Modulo
Gestione media, upload, conversioni e streaming.

## Server MCP Consigliati
- `filesystem`: Per gestione file media, upload e conversioni.
- `fetch`: Per recupero o invio media a servizi esterni.
- `memory`: Per caching temporaneo durante le operazioni di conversione.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}
```

## Note
- Personalizza la configurazione per esigenze di streaming o CDN.


<a id="no-ai-tool-scaffold-dirs-00691c6c10"></a>

## No AI/tool scaffold directories in module tree

Fonte `no-ai-tool-scaffold-dirs.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "no ai tool scaffold dirs"
issues: []
discussions: []
title: No AI/tool scaffold directories in module tree
status: draft
~~~

</details>

# Perché queste cartelle non devono esistere qui

Regola canonica: [module-theme-root-cleanup.md: Rule 5](../../../../docs/wiki/rules/module-theme-root-cleanup.md).

Rimosse in questo modulo: `_docs/`, `scripts/`, `bashscripts/`, `docs/archive|archived|legacy|workbench/`, `.circleci/`, `.claude-audit/`, `tests/.claude-audit/`, `_bmad-output/`, `test-results/`, `.devcontainer/`, `.kilocode/`, `.kiro/`, `.ralph/` (dove presenti) e aggiunte al `.gitignore` di questo modulo.

**Perché**: questo modulo vive anche come repo Git indipendente (multi-repo); ogni agente/tool AI o pipeline CI che gira in quella root scrive lì la propria cache/scaffold locale (skill `.kiro/`, output `_bmad-output/`, stato `.ralph/`, audit `.claude-audit/`, log `test-results/`), ignorando che quella root è in realtà un sotto-albero del monorepo con le proprie convenzioni: `docs/` unica per la conoscenza riusabile, `bashscripts/` unica alla root del monorepo, `build/` unico per gli artefatti generati. Un secondo posto per la stessa categoria di contenuto è entropia, non struttura: se il tool lo rigenera, il `.gitignore` aggiornato lo tiene fuori dal tracking invece di doverlo ripulire ogni sessione.


<a id="no-git-lfs-d89610fbd1"></a>

## Git LFS vietato: linea guida e prototipo .gitattributes

Fonte `no-git-lfs.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: "Git LFS vietato: linea guida e prototipo .gitattributes"
type: guideline
module: Media
updated: 2026-09-01
qmd: "git lfs vietato gitattributes prototipo binari blob normali media puntatori immagini"
status: draft
~~~

</details>

# Git LFS non si usa in questo progetto

Vale per il repo root, per `bashscripts/` e per ogni modulo e tema. Questo modulo non fa
eccezione.

## La regola

I binari: immagini, font, PDF, archivi: si versionano come **blob git normali**.

Vietato:

- aggiungere `filter=lfs diff=lfs merge=lfs` in un qualunque `.gitattributes`;
- eseguire `git lfs install` o `git lfs track` dentro questo repo;
- committare come contenuto di un file il testo `version https://git-lfs.github.com/spec/v1`.

## Perche'

Non e' una preferenza di stile, e' il risultato di incidenti ripetuti.

- **Gli asset sono piccoli.** Circa 10 MB in tutto il progetto: LFS non porta nessun
  beneficio e aggiunge un punto di rottura.
- **I puntatori orfani.** LFS ha prodotto piu' volte file il cui contenuto committato era
  il testo del puntatore invece del binario. Il push viene respinto con
  `GH008: unknown Git LFS objects`, e a runtime immagini e SVG sono rotti.
- **Il workflow multi-org lo rende irrecuperabile.** Questo progetto pubblica su due
  organizzazioni (`laraxot` e `provtv`). Gli oggetti LFS non erano presenti su entrambe:
  un puntatore che punta a un oggetto che nessun remote ha e' un file perduto.

## Il prototipo

Fonte unica: `bashscripts/templates/gitattributes.module`. Il `.gitattributes` di questo
modulo ne e' una copia identica e **non va modificato a mano**: si modifica il prototipo e
si rilancia il sync, altrimenti alla propagazione successiva la modifica sparisce.

```bash
bash bashscripts/templates/sync-gitattributes-modules.sh
```

```gitattributes
# Prototipo .gitattributes per laravel/Modules/* e laravel/Themes/*
# Canon: bashscripts/ai/wiki/rules/no-git-lfs.md
# Sync:  bash bashscripts/templates/sync-gitattributes-modules.sh
#
# Git LFS VIETATO. I binari sono blob git normali.
# Mai: filter=lfs / diff=lfs / merge=lfs

* text=auto

*.css linguist-vendored
*.scss linguist-vendored
*.js linguist-vendored
CHANGELOG.md export-ignore

# Binari come blob git normali: NIENTE git-lfs.
# `binary` disattiva diff e normalizzazione di fine riga.
# `!filter` annulla un eventuale filter.lfs ereditato dalla configurazione di sistema:
# e' questa la protezione vera, perche' filter.lfs.* puo' restare installato sulla
# macchina per altri progetti e senza `!filter` verrebbe applicato anche qui.
*.png binary !filter
*.jpg binary !filter
*.jpeg binary !filter
*.gif binary !filter
*.webp binary !filter
*.ico binary !filter
*.svg binary !filter
*.pdf binary !filter
*.zip binary !filter
*.woff binary !filter
*.woff2 binary !filter
*.ttf binary !filter
*.eot binary !filter
*.otf binary !filter
*.mp4 binary !filter
*.psd binary !filter
*.phar binary !filter
*.db binary !filter
*.sqlite binary !filter
```

### Perche' `binary !filter` e non solo `binary`

`binary` disattiva diff e normalizzazione di fine riga, ma **non** impedisce a un filtro
LFS di intervenire. `!filter` annulla per path qualunque `filter.lfs` ereditato.

Serve davvero: su questa macchina `filter.lfs.*` e' installato a livello **system**
(`git config --system`) e serve ad altri progetti: `base_predict_fila5` ha 38 file
legittimamente in LFS. Non si disinstalla il pacchetto. Cio' che tiene questo monorepo
fuori da LFS non e' l'assenza del filtro, e' il `!filter` del prototipo.

### Una sola `.gitattributes` per modulo

Solo la root del modulo puo' averne una. Una `.gitattributes` in una sottocartella
sovrascrive la policy per i path che copre, ed e' il modo in cui LFS e' rientrato dalla
finestra le altre volte. Lo script di sync le cancella.

## Verifica

```bash
bash bashscripts/tools/check-no-git-lfs.sh
```

Esce 0 se pulito, 1 con l'elenco. Controlla sei cose: righe `filter=lfs` attive nei
`.gitattributes` (le righe di commento del prototipo citano la stringa e sono escluse),
marker di conflitto negli stessi file, puntatori nei file committati, file tracciati da
LFS, hook LFS in `.git/hooks/`, e testo di puntatore annegato dentro artefatti di build.

Due trappole che quel controllo evita e che a mano si sbagliano:

1. **`grep filter=lfs` da 12 risultati anche quando tutto e' pulito**, perche' il
   prototipo cita la stringa nella propria intestazione. Va cercata la riga *attiva*:
   `grep "^[^#]*filter=lfs"`.
2. **Invocare `git lfs` ricrea cio' che si sta verificando.** Un `git lfs ls-files` di
   controllo riscrive `lfs.repositoryformatversion` nel config locale. Se la sezione
   `[lfs]` ricompare dopo un check, l'ha creata il check.

## Se LFS e' rientrato

Ripulire i `.gitattributes` non basta: `git lfs install` lascia hook e configurazione
dentro `.git/`, che nessuna ricerca sui file versionati trova. Il monorepo ha un repo per
la root, uno per `laravel/`, uno per `bashscripts/` e uno per ogni modulo e tema: la
bonifica va ripetuta su ognuno.

```bash
for d in . laravel bashscripts laravel/Modules/*/ laravel/Themes/*/; do
  [ -e "$d/.git" ] || continue
  (cd "$d" && git lfs uninstall --local)
  (cd "$d" && git config --local --remove-section lfs 2>/dev/null)
done
```

`--local` e' la parola chiave: agisce sul singolo repository e non tocca l'installazione
di sistema.

## Se un file e' diventato un puntatore

In un conflitto fra un lato puntatore e un lato con contenuto reale, si tiene **sempre il
contenuto reale**. Se entrambi i lati sono puntatori, si recupera dalla cache locale:

```bash
oid=$(sed -n 's|^oid sha256:||p' path/al/file.svg | head -1)
cp ".git/lfs/objects/${oid:0:2}/${oid:2:2}/$oid" path/al/file.svg
```

Il caso peggiore non e' il puntatore ma il **blob ibrido**: le tre righe del puntatore e,
subito sotto, il payload reale, nato da un merge risolto concatenando invece di scegliere.
`git lfs ls-files` non lo elenca perche' non e' un puntatore valido, il file si apre e
sembra pieno, ma nessun parser lo accetta. Si riconosce dalla dimensione: pesa esattamente
il payload piu' l'intestazione.

## Non tutto cio' che sembra rotto viene da LFS

Verificato su questo progetto il 1 settembre 2026: **1355 fra immagini e PDF esaminati per
magic number, zero puntatori**. Le 43 immagini con header non valido avevano due cause
diverse, nessuna delle due LFS:

- **39** erano placeholder da 3 byte con dentro la stringa `png`, artefatti di un test
  finiti committati;
- **4** erano stub markdown a cui era rimasta l'estensione `.png` / `.jpg`, prodotti da una
  de-duplicazione che aveva sostituito il binario con un rimando a un percorso canonico
  mai esistito. Recuperate dalla storia del modulo.

Prima di dare la colpa a LFS conviene guardare i primi byte del file: un puntatore comincia
con `version https://git-lfs.github.com/spec/v1`, e qualunque altra cosa e' un altro
problema.

## Canone

`bashscripts/ai/wiki/rules/no-git-lfs.md`: regola completa, storico degli incidenti e
procedura per gli oggetti mancanti in push.


<a id="study-86bfa96103"></a>

## Study

Fonte `prompts/study.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "study"
issues: []
discussions: []
title: 'Study'
module: Media
type: reference
slug: study
description: 'studia molto a fondo https://github.com/protonemedia/laravel-ffmpeg e aggiorna le tue cartelle docs, le tue rules, le tue memories e le tue skills'
tags: [migrato-da-txt, media]
converted_from: study.txt
created: 2026-08-24
updated: 2026-08-24
status: draft
~~~

</details>

studia molto a fondo https://github.com/protonemedia/laravel-ffmpeg  e aggiorna le tue cartelle docs, le tue rules, le tue memories e le tue skills

→ studio consolidato in:
- `ffmpeg-integration.md` (overview integrazione)
- `ffmpeg-usage.md` (pattern canonici di utilizzo)


<a id="qmd-setup-aae4857211"></a>

## QMD Setup: Module Media

Fonte `qmd-setup.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "qmd setup"
issues: []
discussions: []
title: "QMD Setup: Module Media"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [qmd, search, docs, performance]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# QMD Setup per Module **Media**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in `.qmd/index.yml` che include tutti i moduli.

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
\`\`\`bash
qmd search "<topic>" -c media
# Cerca solo in ./laravel/Modules/Media/docs/wiki/
\`\`\`

**Ricerca globale** (tutto il progetto):
\`\`\`bash
qmd search "<topic>"
# Cerca in docs/wiki/ + tutti i moduli
\`\`\`

### Cache Location

- **Cache path**: ${HOME}/.cache/qmd-cache/
- **Fuori dal repo**: ✅ OK: non committata
- **Pulizia cache**: `rm -rf ~/.cache/qmd-cache/`

### Performance Tips

1. **Rebuild index dopo modifiche**:
\`\`\`bash
qmd index rebuild --force
\`\`\`

2. **Usa -c per limitare scope**:
\`\`\`bash
qmd search "form" -c media  # Solo questo modulo
\`\`\`

3. **Evita query troppo generiche**: più specifico = risultati migliori

## Integrazione con l'On-Demand Pattern

## Troubleshooting

| Problema | Soluzione |
|----------|-----------|
| Risultati non aggiornati | `qmd index rebuild --force` |
| Ricerca lenta | Limita con `-c media` |
| Cache corrotta | `rm -rf ~/.cache/qmd-cache/` |

## Riferimenti

- [Global QMD Config](../qmd.md) (root docs)
- [Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](domain-06.md#on-demand-pattern-1df90351a0)
---
- [On-Demand Pattern](domain-07.md#on-demand-pattern-f9bad3ffd7)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*


<a id="agents-254792b8f5"></a>

## Media {{TYPE^}} LLM Wiki Agent Instructions

Fonte `wiki/AGENTS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Media {{TYPE^}} LLM Wiki Agent Instructions"
module: "Media"
type: concept
tags: [AGENTS]
created: 2026-07-14
updated: 2026-07-14
qmd: "agents"
related:
  - "./webm.md"
status: superseded
superseded_by: ../llm-wiki/AGENTS.md
~~~

</details>

# Media {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** Media
> **Scope:** Media-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Media Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links
- Use wikilinks: `[[concepts/page]]`

### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

## When to Use Module Wiki vs Project Wiki

### Create Module Page If:
- Concept is unique to Media
- Pattern is Media-specific
- Decision only affects Media

### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

## Workflows

### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

## Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

## Quality Checklist

### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

## Related Documentation

- [Project Wiki Integration](../README.md)
- [Project Wiki Agent Instructions](domain-18.md#agents-254792b8f5)
- [Module Documentation](../../../README.md)

---

<!-- Merged from agents.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Agent instructions"
type: reference
tags: [agents, coding-agent, llm-wiki]
created: 2026-07-01
updated: 2026-07-01
qmd: "istruzioni agenti LLM wiki modulo"
issues: []
discussions: []
related:
  - ./coding-agent-manifests.md
---

# Media {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** Media
> **Scope:** Media-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Media Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links
- Use wikilinks: `[[concepts/page]]`

### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

## When to Use Module Wiki vs Project Wiki

### Create Module Page If:
- Concept is unique to Media
- Pattern is Media-specific
- Decision only affects Media

### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

## Workflows

### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

## Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

## Quality Checklist

### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

## Related Documentation

- [Project Wiki Integration](../README.md)
- [Project Wiki Agent Instructions](domain-18.md#agents-254792b8f5)
- [Module Documentation](../../../README.md)
---
- [Module Documentation](../../../README.md)


<a id="agent-confidence-discipline-59dabd9b50"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `wiki/agent-confidence-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Disciplina agenti per massimizzare la confidenza"
type: alias
status: superseded
canonical: "bmad/agent-confidence-discipline.md"
qmd: "agent-confidence-discipline alias superseded"
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Documento identico al canonico: [agent-confidence-discipline.md](domain-17.md#agent-confidence-discipline-376e6c84d5).

Canonico: `laravel/Modules/Media/docs/bmad/agent-confidence-discipline.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="agent-confidence-protocol-022cefdbef"></a>

## Massima confidenza agente

Fonte `wiki/agent-confidence-protocol.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Massima confidenza agente"
type: reference
status: approved
tags: [agents, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../../../../docs/wiki/rules/agent-confidence-protocol.md"
qmd: "massima confidenza agente media"
~~~

</details>

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.


<a id="agent-edit-discipline-2c50971781"></a>

## agent edit discipline: puntatore

Fonte `wiki/agent-edit-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: agent edit discipline: puntatore
type: reference
updated: 2026-05-21
status: draft
tags: [docs, media, wiki]
qmd: "disciplina edit e qualità (puntatore) media"
~~~

</details>

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

## Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Context overflow / Autocompact: [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)
- Deduplica docs: [../../../../docs/wiki/how-to/module-docs-deduplication.md](../../../../../docs/wiki/how-to/module-docs-deduplication.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)


<a id="agents-34947056f5"></a>

## Agent instructions

Fonte `wiki/agents.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agent instructions"
type: reference
tags: [agents, coding-agent, llm-wiki]
created: 2026-07-01
updated: 2026-07-01
qmd: "istruzioni agenti LLM wiki modulo"
issues: []
discussions: []
related:
  - "./webm.md"
status: draft
~~~

</details>

# Media {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** Media
> **Scope:** Media-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Media Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links
- Use wikilinks: `[[concepts/page]]`

### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

## When to Use Module Wiki vs Project Wiki

### Create Module Page If:
- Concept is unique to Media
- Pattern is Media-specific
- Decision only affects Media

### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

## Workflows

### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

## Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

## Quality Checklist

### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

## Related Documentation

- [Project Wiki Integration](../README.md)
- [Project Wiki Agent Instructions](domain-18.md#agents-254792b8f5)
- [Module Documentation](../../../README.md)

---

<!-- Merged from agents.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Agent instructions"
type: reference
tags: [agents, coding-agent, llm-wiki]
created: 2026-07-01
updated: 2026-07-01
qmd: "istruzioni agenti LLM wiki modulo"
issues: []
discussions: []
related:
  - ./coding-agent-manifests.md
---

# Media {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** Media
> **Scope:** Media-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Media Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links
- Use wikilinks: `[[concepts/page]]`

### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

## When to Use Module Wiki vs Project Wiki

### Create Module Page If:
- Concept is unique to Media
- Pattern is Media-specific
- Decision only affects Media

### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

## Workflows

### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

## Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

## Quality Checklist

### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

## Related Documentation

- [Project Wiki Integration](../README.md)
- [Project Wiki Agent Instructions](domain-18.md#agents-254792b8f5)
- [Module Documentation](../../../README.md)


<a id="git-merge-conflict-inventory-537ef5e8b0"></a>

## Git Conflict Inventory

Fonte `wiki/troubleshooting/git-merge-conflict-inventory.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Git Conflict Inventory"
module: "Media"
type: concept
tags: [git, merge, conflict, inventory]
created: 2026-07-14
updated: 2026-07-14
qmd: "git merge conflict inventory"
related:
  - "./webm.md"
status: draft
~~~

</details>

# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/Media
- Files with conflict markers: 1

## Files

- docs/wiki/README.md

## Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.
