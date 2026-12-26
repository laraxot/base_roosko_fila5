---
title: "UI · Strumenti"
type: reference
qmd: "UI Strumenti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Strumenti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [git conflicts resolution summary](#git-conflicts-resolution-summary-9fda2151cf) · `git-conflicts-resolution-summary.md`
- [Agenti: wiki UI](#agents-5697e42d78) · `llm-wiki/AGENTS.md`
- [mcp integration](#mcp-integration-00993b43a2) · `mcp-integration.md`
- [mcp server recommended](#mcp-server-recommended-f8a928a871) · `mcp-server-recommended.md`
- [Integrazione dei Server MCP con il Modulo UI](#mcp-integration-35f2392031) · `mcp_integration.md`
- [MCP Server Consigliati per il Modulo UI](#mcp-server-recommended-1a40b1adf4) · `mcp_server_recommended.md`
- [Regole per i prompt di UI](#prompt-rules-link-71d9abed53) · `prompt-rules-link.md`
- [pulse](#pulse-81debcca44) · `prompts/pulse.md`
- [vscode php setup](#vscode-php-setup-ae5ebe2ec6) · `vscode-php-setup.md`
- [vscode php setup](#vscode-php-setup-1817774272) · `vscode_php_setup.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-59dabd9b50) · `wiki/agent-confidence-discipline.md`
- [Massima confidenza agente](#agent-confidence-protocol-022cefdbef) · `wiki/agent-confidence-protocol.md`
- [agent edit discipline](#agent-edit-discipline-2c50971781) · `wiki/agent-edit-discipline.md`
- [agents](#agents-34947056f5) · `wiki/agents.md`
- [Topic git-push](#git-push-a5386e89bb) · `wiki/topics/git-push.md`

<a id="git-conflicts-resolution-summary-9fda2151cf"></a>

## git conflicts resolution summary

Fonte `git-conflicts-resolution-summary.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "git conflicts resolution summary"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "git conflicts resolution summary"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitti Git - Modulo UI

## Data Risoluzione
4 Agosto 2025 - 11:23:35

## File Risolti

### Documentazione
- `docs/README.md` - Documentazione principale modulo UI
- `docs/components.md` - Documentazione componenti UI

### Configurazione Componenti
- `app/View/Components/_components.json` - Configurazione componenti

## Modifiche Applicate

### Sistema Componenti UI
Il modulo UI ora include documentazione aggiornata per:
- **Componenti Blade**: Sistema completo di componenti riutilizzabili
- **Layout System**: Layout responsive e modulari
- **Design System**: Guidelines e standard di design
- **Component Library**: Libreria completa di componenti

### Architettura Componenti
La documentazione copre:
- Struttura gerarchica dei componenti
- Naming convention per componenti
- Props e slot management
- Composizione e riutilizzabilità

### Configurazione JSON
Il file `_components.json` definisce:
- Registrazione automatica componenti
- Metadata per ciascun componente
- Dipendenze e relazioni
- Configurazioni di rendering

## Conformità Standards

Tutti i file risolti rispettano:
- ✅ Documentazione completa componenti
- ✅ Naming convention corrette
- ✅ Struttura modulare
- ✅ Principi DRY e KISS

## Collegamenti

- [Documentazione Root UI](../../../../docs/modules/ui.md)
- [Components Documentation](raccolta-interfaccia-parte-b.md#components-000ec40866)
- [Design System Guidelines](../../../../docs/design-system.md)

---
*Aggiornato automaticamente dopo risoluzione conflitti Git*


<a id="agents-5697e42d78"></a>

## Agenti: wiki UI

Fonte `llm-wiki/AGENTS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agenti: wiki UI"
type: reference
created: 2026-12-16
updated: 2026-12-16
~~~

</details>

# AGENTS.md — wiki UI

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#documenti-condensati-a67bf47cb7).


<a id="mcp-integration-00993b43a2"></a>

## mcp integration

Fonte `mcp-integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "mcp integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp integration"
issues: []
discussions: []
status: draft
~~~

</details>

# Integrazione dei Server MCP con il Modulo UI

## Panoramica

Questo documento fornisce linee guida per l'integrazione dei server MCP (Model Context Protocol) con il modulo UI, seguendo le regole di sviluppo e le convenzioni di codice stabilite per i progetti base_<nome progetto>_fila5_mono.

## Server MCP Consigliati

Per il modulo UI, si consigliano i seguenti server MCP:

### 1. Puppeteer

**Scopo**: Automazione del browser per testing, screenshot e interazioni con l'interfaccia utente.

**Casi d'uso**:
- Generazione automatica di screenshot per documentazione
- Testing automatico dell'interfaccia utente
- Estrazione di contenuti da pagine web
- Verifica della compatibilità cross-browser

**Esempio di implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Actions;

use Modules\AI\Services\Contracts\MCPServiceContract;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GenerateUIScreenshotsAction
{
    /**
     * @param MCPServiceContract $mcpService
     */
    public function __construct(
        private readonly MCPServiceContract $mcpService
    ) {
    }

    /**
     * Genera screenshot delle interfacce UI.
     *
     * @param array<string> $routes Percorsi delle route da catturare
     * @param string $outputDir Directory di output per gli screenshot
     * @param array<string, mixed> $options Opzioni aggiuntive per Puppeteer
     *
     * @return array<string, string> Mappa di route => percorso screenshot
     */
    public function execute(array $routes, string $outputDir, array $options = []): array
    {
        $results = [];

        // Assicurati che la directory di output esista
        if (!file_exists($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        foreach ($routes as $route) {
            try {
                $url = route($route);
                $fileName = Str::slug($route) . '.png';
                $outputPath = $outputDir . '/' . $fileName;

                Log::info("Generating screenshot for route: {$route}", [
                    'url' => $url,
                    'output_path' => $outputPath
                ]);

                $screenshotPath = $this->mcpService->puppeteer()->captureScreenshot(
                    $url,
                    $outputPath,
                    array_merge([
                        'fullPage' => true,
                        'type' => 'png',
                        'omitBackground' => false
                    ], $options)
                );

                if ($screenshotPath) {
                    $results[$route] = $screenshotPath;
                    Log::info("Screenshot generated successfully", [
                        'route' => $route,
                        'path' => $screenshotPath
                    ]);
                } else {
                    Log::error("Failed to generate screenshot", [
                        'route' => $route
                    ]);
                }
            } catch (\Exception $e) {
                Log::error("Exception while generating screenshot", [
                    'route' => $route,
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        return $results;
    }
}
```

### 2. Filesystem

**Scopo**: Gestione dei file per asset UI, temi e configurazioni.

**Casi d'uso**:
- Gestione dei file di tema
- Lettura e scrittura di file di configurazione UI
- Gestione degli asset (CSS, JS, immagini)
- Backup e ripristino delle configurazioni UI

**Esempio di implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Services;

use Modules\AI\Services\Contracts\MCPServiceContract;
use Illuminate\Support\Facades\Log;

class ThemeFileService
{
    /**
     * @param MCPServiceContract $mcpService
     */
    public function __construct(
        private readonly MCPServiceContract $mcpService
    ) {
    }

    /**
     * Legge un file di tema.
     *
     * @param string $themeName Nome del tema
     * @param string $filePath Percorso relativo del file all'interno del tema
     *
     * @return string|null Contenuto del file o null se non trovato
     */
    public function readThemeFile(string $themeName, string $filePath): ?string
    {
        $fullPath = $this->getThemePath($themeName) . '/' . $filePath;

        try {
            $content = $this->mcpService->filesystem()->readFile($fullPath);

            return $content ?: null;
        } catch (\Exception $e) {
            Log::error("Failed to read theme file", [
                'theme' => $themeName,
                'file' => $filePath,
                'message' => $e->getMessage()
            ]);

            return null;
        }
    }

    /**
     * Scrive un file di tema.
     *
     * @param string $themeName Nome del tema
     * @param string $filePath Percorso relativo del file all'interno del tema
     * @param string $content Contenuto da scrivere
     *
     * @return bool True se l'operazione è riuscita, false altrimenti
     */
    public function writeThemeFile(string $themeName, string $filePath, string $content): bool
    {
        $fullPath = $this->getThemePath($themeName) . '/' . $filePath;

        try {
            // Assicurati che la directory esista
            $directory = dirname($fullPath);
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            return $this->mcpService->filesystem()->writeFile($fullPath, $content);
        } catch (\Exception $e) {
            Log::error("Failed to write theme file", [
                'theme' => $themeName,
                'file' => $filePath,
                'message' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Elenca i file di un tema.
     *
     * @param string $themeName Nome del tema
     * @param string $directory Directory relativa all'interno del tema
     *
     * @return array<int, array<string, mixed>> Lista dei file
     */
    public function listThemeFiles(string $themeName, string $directory = ''): array
    {
        $fullPath = $this->getThemePath($themeName);

        if ($directory) {
            $fullPath .= '/' . $directory;
        }

        try {
            return $this->mcpService->filesystem()->listDirectory($fullPath);
        } catch (\Exception $e) {
            Log::error("Failed to list theme files", [
                'theme' => $themeName,
                'directory' => $directory,
                'message' => $e->getMessage()
            ]);

            return [];
        }
    }

    /**
     * Ottiene il percorso completo di un tema.
     *
     * @param string $themeName Nome del tema
     *
     * @return string Percorso completo del tema
     */
    private function getThemePath(string $themeName): string
    {
        return base_path('Themes/' . $themeName);
    }
}
```

### 3. Redis

**Scopo**: Caching di componenti UI e configurazioni.

**Casi d'uso**:
- Caching di componenti UI renderizzati
- Memorizzazione di configurazioni UI
- Gestione dello stato dell'interfaccia utente
- Throttling delle richieste di rendering

**Esempio di implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Services;

use Modules\AI\Services\Contracts\MCPServiceContract;
use Illuminate\Support\Facades\Log;

class UICacheService
{
    /**
     * @param MCPServiceContract $mcpService
     */
    public function __construct(
        private readonly MCPServiceContract $mcpService
    ) {
    }

    /**
     * Memorizza un componente UI renderizzato in cache.
     *
     * @param string $componentName Nome del componente
     * @param array<string, mixed> $props Proprietà del componente
     * @param string $renderedHtml HTML renderizzato
     * @param int $ttl Tempo di vita in secondi
     *
     * @return bool True se l'operazione è riuscita, false altrimenti
     */
    public function cacheComponent(string $componentName, array $props, string $renderedHtml, int $ttl = 3600): bool
    {
        $cacheKey = $this->generateComponentCacheKey($componentName, $props);

        try {
            return $this->mcpService->redis()->set(
                $cacheKey,
                [
                    'html' => $renderedHtml,
                    'cached_at' => now()->toIso8601String()
                ],
                $ttl
            );
        } catch (\Exception $e) {
            Log::error("Failed to cache UI component", [
                'component' => $componentName,
                'message' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Recupera un componente UI renderizzato dalla cache.
     *
     * @param string $componentName Nome del componente
     * @param array<string, mixed> $props Proprietà del componente
     *
     * @return string|null HTML renderizzato o null se non trovato
     */
    public function getCachedComponent(string $componentName, array $props): ?string
    {
        $cacheKey = $this->generateComponentCacheKey($componentName, $props);

        try {
            $cached = $this->mcpService->redis()->get($cacheKey);

            if ($cached && isset($cached['html'])) {
                return $cached['html'];
            }

            return null;
        } catch (\Exception $e) {
            Log::error("Failed to get cached UI component", [
                'component' => $componentName,
                'message' => $e->getMessage()
            ]);

            return null;
        }
    }

    /**
     * Invalida la cache di un componente UI.
     *
     * @param string $componentName Nome del componente
     * @param array<string, mixed> $props Proprietà del componente
     *
     * @return bool True se l'operazione è riuscita, false altrimenti
     */
    public function invalidateComponentCache(string $componentName, array $props = []): bool
    {
        if (empty($props)) {
            // Invalida tutti i componenti con questo nome
            $pattern = "ui_component_{$componentName}_*";

            try {
                $keys = $this->mcpService->redis()->keys($pattern);

                foreach ($keys as $key) {
                    $this->mcpService->redis()->delete($key);
                }

                return true;
            } catch (\Exception $e) {
                Log::error("Failed to invalidate UI component cache", [
                    'component' => $componentName,
                    'message' => $e->getMessage()
                ]);

                return false;
            }
        } else {
            // Invalida un componente specifico
            $cacheKey = $this->generateComponentCacheKey($componentName, $props);

            try {
                return $this->mcpService->redis()->delete($cacheKey);
            } catch (\Exception $e) {
                Log::error("Failed to invalidate UI component cache", [
                    'component' => $componentName,
                    'message' => $e->getMessage()
                ]);

                return false;
            }
        }
    }

    /**
     * Genera una chiave di cache per un componente UI.
     *
     * @param string $componentName Nome del componente
     * @param array<string, mixed> $props Proprietà del componente
     *
     * @return string Chiave di cache
     */
    private function generateComponentCacheKey(string $componentName, array $props): string
    {
        $propsHash = md5(json_encode($props));

        return "ui_component_{$componentName}_{$propsHash}";
    }
}
```

### 4. Sequential Thinking

**Scopo**: Analisi e ottimizzazione dell'interfaccia utente.

**Casi d'uso**:
- Analisi dell'accessibilità dell'interfaccia utente
- Generazione di suggerimenti per migliorare l'UX
- Analisi delle performance dell'interfaccia utente
- Ottimizzazione dei componenti UI

**Esempio di implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Actions;

use Modules\AI\Services\Contracts\MCPServiceContract;
use Illuminate\Support\Facades\Log;
use Modules\UI\DataObjects\UIAnalysisData;

class AnalyzeUIAccessibilityAction
{
    /**
     * @param MCPServiceContract $mcpService
     */
    public function __construct(
        private readonly MCPServiceContract $mcpService
    ) {
    }

    /**
     * Analizza l'accessibilità di una pagina UI.
     *
     * @param string $url URL della pagina da analizzare
     *
     * @return UIAnalysisData I dati dell'analisi
     */
    public function execute(string $url): UIAnalysisData
    {
        try {
            // Estrai il contenuto HTML della pagina
            $html = $this->mcpService->puppeteer()->extractContent($url, 'html');

            if (!$html) {
                Log::error("Failed to extract HTML content", [
                    'url' => $url
                ]);

                return new UIAnalysisData(
                    score: 0,
                    issues: ['Failed to extract HTML content'],
                    suggestions: ['Check if the URL is accessible']
                );
            }

            // Analizza l'accessibilità con sequential-thinking
            $analysis = $this->mcpService->sequentialThinking()->analyze(
                $html,
                ['accessibility', 'usability', 'performance']
            );

            $accessibilityScore = $analysis['accessibility']['score'] ?? 0;
            $accessibilityIssues = $analysis['accessibility']['issues'] ?? [];
            $suggestions = $analysis['accessibility']['suggestions'] ?? [];

            return new UIAnalysisData(
                score: $accessibilityScore,
                issues: $accessibilityIssues,
                suggestions: $suggestions
            );
        } catch (\Exception $e) {
            Log::error("Exception during UI accessibility analysis", [
                'url' => $url,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return new UIAnalysisData(
                score: 0,
                issues: ['Analysis failed: ' . $e->getMessage()],
                suggestions: ['Try again later or contact support']
            );
        }
    }
}
```

## Integrazione con Livewire e Volt

Per integrare i server MCP con Livewire e Volt nel modulo UI, è possibile creare componenti che utilizzano i server MCP:

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Http\Livewire;

use Livewire\Component;
use Modules\AI\Services\Contracts\MCPServiceContract;
use Modules\UI\Services\UICacheService;

class CachedUIComponent extends Component
{
    /**
     * @var string
     */
    public string $componentName;

    /**
     * @var array<string, mixed>
     */
    public array $componentProps = [];

    /**
     * @var int
     */
    public int $cacheTtl = 3600;

    /**
     * @var bool
     */
    public bool $forceRefresh = false;

    /**
     * Monta il componente.
     *
     * @param string $componentName
     * @param array<string, mixed> $componentProps
     * @param int $cacheTtl
     *
     * @return void
     */
    public function mount(string $componentName, array $componentProps = [], int $cacheTtl = 3600): void
    {
        $this->componentName = $componentName;
        $this->componentProps = $componentProps;
        $this->cacheTtl = $cacheTtl;
    }

    /**
     * Forza l'aggiornamento del componente.
     *
     * @return void
     */
    public function refresh(): void
    {
        $this->forceRefresh = true;
    }

    /**
     * Renderizza il componente.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        /** @var MCPServiceContract $mcpService */
        $mcpService = app(MCPServiceContract::class);

        /** @var UICacheService $uiCacheService */
        $uiCacheService = app(UICacheService::class);

        $html = null;

        if (!$this->forceRefresh) {
            $html = $uiCacheService->getCachedComponent($this->componentName, $this->componentProps);
        }

        if ($html === null) {
            // Renderizza il componente
            $html = view("ui::components.{$this->componentName}", $this->componentProps)->render();

            // Memorizza in cache
            $uiCacheService->cacheComponent($this->componentName, $this->componentProps, $html, $this->cacheTtl);
        }

        return view('ui::livewire.cached-ui-component', [
            'html' => $html
        ]);
    }
}
```

```php
<?php

declare(strict_types=1);

use function Livewire\Volt\{state, computed, mount};
use Modules\AI\Services\Contracts\MCPServiceContract;
use Modules\UI\Actions\AnalyzeUIAccessibilityAction;

state([
    'url' => '',
    'isAnalyzing' => false,
    'analysisResult' => null
]);

$mount = function (string $url = '') {
    $this->url = $url;
};

$analyze = function () {
    $this->isAnalyzing = true;

    try {
        /** @var AnalyzeUIAccessibilityAction $analyzeAction */
        $analyzeAction = app(AnalyzeUIAccessibilityAction::class);

        $this->analysisResult = $analyzeAction->execute($this->url);
    } catch (\Exception $e) {
        $this->addError('analysis', $e->getMessage());
    } finally {
        $this->isAnalyzing = false;
    }
};

?>

<div>
    <div class="mb-4">
        <label for="url" class="block text-sm font-medium text-gray-700">URL da analizzare</label>
        <div class="mt-1 flex rounded-md shadow-sm">
            <input type="text" wire:model="url" id="url" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="https://example.com">
            <button wire:click="analyze" wire:loading.attr="disabled" class="ml-3 inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <span wire:loading.remove wire:target="analyze">Analizza</span>
                <span wire:loading wire:target="analyze">Analisi in corso...</span>
            </button>
        </div>
        @error('analysis') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
    </div>

    @if($analysisResult)
        <div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Risultati dell'analisi di accessibilità</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">URL: {{ $url }}</p>
            </div>
            <div class="border-t border-gray-200">
                <dl>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Punteggio di accessibilità</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            <div class="flex items-center">
                                <span class="mr-2">{{ $analysisResult->score }}/100</span>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $analysisResult->score }}%"></div>
                                </div>
                            </div>
                        </dd>
                    </div>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Problemi rilevati</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            @if(count($analysisResult->issues) > 0)
                                <ul class="border border-gray-200 rounded-md divide-y divide-gray-200">
                                    @foreach($analysisResult->issues as $issue)
                                        <li class="pl-3 pr-4 py-3 flex items-center justify-between text-sm">
                                            <div class="w-0 flex-1 flex items-center">
                                                <svg class="flex-shrink-0 h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                </svg>
                                                <span class="ml-2 flex-1 w-0 truncate">{{ $issue }}</span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-green-500">Nessun problema rilevato</span>
                            @endif
                        </dd>
                    </div>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Suggerimenti</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            @if(count($analysisResult->suggestions) > 0)
                                <ul class="border border-gray-200 rounded-md divide-y divide-gray-200">
                                    @foreach($analysisResult->suggestions as $suggestion)
                                        <li class="pl-3 pr-4 py-3 flex items-center justify-between text-sm">
                                            <div class="w-0 flex-1 flex items-center">
                                                <svg class="flex-shrink-0 h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                                <span class="ml-2 flex-1 w-0 truncate">{{ $suggestion }}</span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-gray-500">Nessun suggerimento disponibile</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    @endif
</div>
```

## Conclusione

L'integrazione dei server MCP con il modulo UI consente di migliorare significativamente le funzionalità del modulo, fornendo automazione del browser per testing e screenshot, gestione efficiente dei file per asset UI, caching di componenti UI e analisi dell'interfaccia utente. Seguendo le linee guida e gli esempi forniti in questo documento, è possibile implementare queste funzionalità in modo conforme alle regole di sviluppo stabilite per i progetti base_<nome progetto>_fila5_mono.


<a id="mcp-server-recommended-f8a928a871"></a>

## mcp server recommended

Fonte `mcp-server-recommended.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "mcp server recommended"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp server recommended"
issues: []
discussions: []
status: draft
~~~

</details>

# MCP Server Consigliati per il Modulo UI

## Scopo del Modulo
Gestione interfaccia utente, componenti, asset e frontend.

## Server MCP Consigliati
- `filesystem`: Per gestione asset, immagini, file statici.
- `fetch`: Per recupero dati dinamici da API.
- `memory`: Per stato temporaneo dell'interfaccia (es. wizard, step form).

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
- Personalizza la configurazione per esigenze di frontend avanzato.


<a id="mcp-integration-35f2392031"></a>

## Integrazione dei Server MCP con il Modulo UI

Fonte `mcp_integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Integrazione dei Server MCP con il Modulo UI"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "integrazione dei server mcp con il modulo ui ui"
~~~

</details>

# Integrazione dei Server MCP con il Modulo UI

## Panoramica

Questo documento fornisce linee guida per l'integrazione dei server MCP (Model Context Protocol) con il modulo UI, seguendo le regole di sviluppo e le convenzioni di codice stabilite per i progetti base_predict_fila3_mono.

## Server MCP Consigliati

Per il modulo UI, si consigliano i seguenti server MCP:

### 1. Puppeteer

**Scopo**: Automazione del browser per testing, screenshot e interazioni con l'interfaccia utente.

**Casi d'uso**:
- Generazione automatica di screenshot per documentazione
- Testing automatico dell'interfaccia utente
- Estrazione di contenuti da pagine web
- Verifica della compatibilità cross-browser

**Esempio di implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Actions;

use Modules\AI\Services\Contracts\MCPServiceContract;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GenerateUIScreenshotsAction
{
    /**
     * @param MCPServiceContract $mcpService
     */
    public function __construct(
        private readonly MCPServiceContract $mcpService
    ) {
    }

    /**
     * Genera screenshot delle interfacce UI.
     *
     * @param array<string> $routes Percorsi delle route da catturare
     * @param string $outputDir Directory di output per gli screenshot
     * @param array<string, mixed> $options Opzioni aggiuntive per Puppeteer
     *
     * @return array<string, string> Mappa di route => percorso screenshot
     */
    public function execute(array $routes, string $outputDir, array $options = []): array
    {
        $results = [];

        // Assicurati che la directory di output esista
        if (!file_exists($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        foreach ($routes as $route) {
            try {
                $url = route($route);
                $fileName = Str::slug($route) . '.png';
                $outputPath = $outputDir . '/' . $fileName;

                Log::info("Generating screenshot for route: {$route}", [
                    'url' => $url,
                    'output_path' => $outputPath
                ]);

                $screenshotPath = $this->mcpService->puppeteer()->captureScreenshot(
                    $url,
                    $outputPath,
                    array_merge([
                        'fullPage' => true,
                        'type' => 'png',
                        'omitBackground' => false
                    ], $options)
                );

                if ($screenshotPath) {
                    $results[$route] = $screenshotPath;
                    Log::info("Screenshot generated successfully", [
                        'route' => $route,
                        'path' => $screenshotPath
                    ]);
                } else {
                    Log::error("Failed to generate screenshot", [
                        'route' => $route
                    ]);
                }
            } catch (\Exception $e) {
                Log::error("Exception while generating screenshot", [
                    'route' => $route,
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        return $results;
    }
}
```

### 2. Filesystem

**Scopo**: Gestione dei file per asset UI, temi e configurazioni.

**Casi d'uso**:
- Gestione dei file di tema
- Lettura e scrittura di file di configurazione UI
- Gestione degli asset (CSS, JS, immagini)
- Backup e ripristino delle configurazioni UI

**Esempio di implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Services;

use Modules\AI\Services\Contracts\MCPServiceContract;
use Illuminate\Support\Facades\Log;

class ThemeFileService
{
    /**
     * @param MCPServiceContract $mcpService
     */
    public function __construct(
        private readonly MCPServiceContract $mcpService
    ) {
    }

    /**
     * Legge un file di tema.
     *
     * @param string $themeName Nome del tema
     * @param string $filePath Percorso relativo del file all'interno del tema
     *
     * @return string|null Contenuto del file o null se non trovato
     */
    public function readThemeFile(string $themeName, string $filePath): ?string
    {
        $fullPath = $this->getThemePath($themeName) . '/' . $filePath;

        try {
            $content = $this->mcpService->filesystem()->readFile($fullPath);

            return $content ?: null;
        } catch (\Exception $e) {
            Log::error("Failed to read theme file", [
                'theme' => $themeName,
                'file' => $filePath,
                'message' => $e->getMessage()
            ]);

            return null;
        }
    }

    /**
     * Scrive un file di tema.
     *
     * @param string $themeName Nome del tema
     * @param string $filePath Percorso relativo del file all'interno del tema
     * @param string $content Contenuto da scrivere
     *
     * @return bool True se l'operazione è riuscita, false altrimenti
     */
    public function writeThemeFile(string $themeName, string $filePath, string $content): bool
    {
        $fullPath = $this->getThemePath($themeName) . '/' . $filePath;

        try {
            // Assicurati che la directory esista
            $directory = dirname($fullPath);
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            return $this->mcpService->filesystem()->writeFile($fullPath, $content);
        } catch (\Exception $e) {
            Log::error("Failed to write theme file", [
                'theme' => $themeName,
                'file' => $filePath,
                'message' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Elenca i file di un tema.
     *
     * @param string $themeName Nome del tema
     * @param string $directory Directory relativa all'interno del tema
     *
     * @return array<int, array<string, mixed>> Lista dei file
     */
    public function listThemeFiles(string $themeName, string $directory = ''): array
    {
        $fullPath = $this->getThemePath($themeName);

        if ($directory) {
            $fullPath .= '/' . $directory;
        }

        try {
            return $this->mcpService->filesystem()->listDirectory($fullPath);
        } catch (\Exception $e) {
            Log::error("Failed to list theme files", [
                'theme' => $themeName,
                'directory' => $directory,
                'message' => $e->getMessage()
            ]);

            return [];
        }
    }

    /**
     * Ottiene il percorso completo di un tema.
     *
     * @param string $themeName Nome del tema
     *
     * @return string Percorso completo del tema
     */
    private function getThemePath(string $themeName): string
    {
        return base_path('Themes/' . $themeName);
    }
}
```

### 3. Redis

**Scopo**: Caching di componenti UI e configurazioni.

**Casi d'uso**:
- Caching di componenti UI renderizzati
- Memorizzazione di configurazioni UI
- Gestione dello stato dell'interfaccia utente
- Throttling delle richieste di rendering

**Esempio di implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Services;

use Modules\AI\Services\Contracts\MCPServiceContract;
use Illuminate\Support\Facades\Log;

class UICacheService
{
    /**
     * @param MCPServiceContract $mcpService
     */
    public function __construct(
        private readonly MCPServiceContract $mcpService
    ) {
    }

    /**
     * Memorizza un componente UI renderizzato in cache.
     *
     * @param string $componentName Nome del componente
     * @param array<string, mixed> $props Proprietà del componente
     * @param string $renderedHtml HTML renderizzato
     * @param int $ttl Tempo di vita in secondi
     *
     * @return bool True se l'operazione è riuscita, false altrimenti
     */
    public function cacheComponent(string $componentName, array $props, string $renderedHtml, int $ttl = 3600): bool
    {
        $cacheKey = $this->generateComponentCacheKey($componentName, $props);

        try {
            return $this->mcpService->redis()->set(
                $cacheKey,
                [
                    'html' => $renderedHtml,
                    'cached_at' => now()->toIso8601String()
                ],
                $ttl
            );
        } catch (\Exception $e) {
            Log::error("Failed to cache UI component", [
                'component' => $componentName,
                'message' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Recupera un componente UI renderizzato dalla cache.
     *
     * @param string $componentName Nome del componente
     * @param array<string, mixed> $props Proprietà del componente
     *
     * @return string|null HTML renderizzato o null se non trovato
     */
    public function getCachedComponent(string $componentName, array $props): ?string
    {
        $cacheKey = $this->generateComponentCacheKey($componentName, $props);

        try {
            $cached = $this->mcpService->redis()->get($cacheKey);

            if ($cached && isset($cached['html'])) {
                return $cached['html'];
            }

            return null;
        } catch (\Exception $e) {
            Log::error("Failed to get cached UI component", [
                'component' => $componentName,
                'message' => $e->getMessage()
            ]);

            return null;
        }
    }

    /**
     * Invalida la cache di un componente UI.
     *
     * @param string $componentName Nome del componente
     * @param array<string, mixed> $props Proprietà del componente
     *
     * @return bool True se l'operazione è riuscita, false altrimenti
     */
    public function invalidateComponentCache(string $componentName, array $props = []): bool
    {
        if (empty($props)) {
            // Invalida tutti i componenti con questo nome
            $pattern = "ui_component_{$componentName}_*";

            try {
                $keys = $this->mcpService->redis()->keys($pattern);

                foreach ($keys as $key) {
                    $this->mcpService->redis()->delete($key);
                }

                return true;
            } catch (\Exception $e) {
                Log::error("Failed to invalidate UI component cache", [
                    'component' => $componentName,
                    'message' => $e->getMessage()
                ]);

                return false;
            }
        } else {
            // Invalida un componente specifico
            $cacheKey = $this->generateComponentCacheKey($componentName, $props);

            try {
                return $this->mcpService->redis()->delete($cacheKey);
            } catch (\Exception $e) {
                Log::error("Failed to invalidate UI component cache", [
                    'component' => $componentName,
                    'message' => $e->getMessage()
                ]);

                return false;
            }
        }
    }

    /**
     * Genera una chiave di cache per un componente UI.
     *
     * @param string $componentName Nome del componente
     * @param array<string, mixed> $props Proprietà del componente
     *
     * @return string Chiave di cache
     */
    private function generateComponentCacheKey(string $componentName, array $props): string
    {
        $propsHash = md5(json_encode($props));

        return "ui_component_{$componentName}_{$propsHash}";
    }
}
```

### 4. Sequential Thinking

**Scopo**: Analisi e ottimizzazione dell'interfaccia utente.

**Casi d'uso**:
- Analisi dell'accessibilità dell'interfaccia utente
- Generazione di suggerimenti per migliorare l'UX
- Analisi delle performance dell'interfaccia utente
- Ottimizzazione dei componenti UI

**Esempio di implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Actions;

use Modules\AI\Services\Contracts\MCPServiceContract;
use Illuminate\Support\Facades\Log;
use Modules\UI\DataObjects\UIAnalysisData;

class AnalyzeUIAccessibilityAction
{
    /**
     * @param MCPServiceContract $mcpService
     */
    public function __construct(
        private readonly MCPServiceContract $mcpService
    ) {
    }

    /**
     * Analizza l'accessibilità di una pagina UI.
     *
     * @param string $url URL della pagina da analizzare
     *
     * @return UIAnalysisData I dati dell'analisi
     */
    public function execute(string $url): UIAnalysisData
    {
        try {
            // Estrai il contenuto HTML della pagina
            $html = $this->mcpService->puppeteer()->extractContent($url, 'html');

            if (!$html) {
                Log::error("Failed to extract HTML content", [
                    'url' => $url
                ]);

                return new UIAnalysisData(
                    score: 0,
                    issues: ['Failed to extract HTML content'],
                    suggestions: ['Check if the URL is accessible']
                );
            }

            // Analizza l'accessibilità con sequential-thinking
            $analysis = $this->mcpService->sequentialThinking()->analyze(
                $html,
                ['accessibility', 'usability', 'performance']
            );

            $accessibilityScore = $analysis['accessibility']['score'] ?? 0;
            $accessibilityIssues = $analysis['accessibility']['issues'] ?? [];
            $suggestions = $analysis['accessibility']['suggestions'] ?? [];

            return new UIAnalysisData(
                score: $accessibilityScore,
                issues: $accessibilityIssues,
                suggestions: $suggestions
            );
        } catch (\Exception $e) {
            Log::error("Exception during UI accessibility analysis", [
                'url' => $url,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return new UIAnalysisData(
                score: 0,
                issues: ['Analysis failed: ' . $e->getMessage()],
                suggestions: ['Try again later or contact support']
            );
        }
    }
}
```

## Integrazione con Livewire e Volt

Per integrare i server MCP con Livewire e Volt nel modulo UI, è possibile creare componenti che utilizzano i server MCP:

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Http\Livewire;

use Livewire\Component;
use Modules\AI\Services\Contracts\MCPServiceContract;
use Modules\UI\Services\UICacheService;

class CachedUIComponent extends Component
{
    /**
     * @var string
     */
    public string $componentName;

    /**
     * @var array<string, mixed>
     */
    public array $componentProps = [];

    /**
     * @var int
     */
    public int $cacheTtl = 3600;

    /**
     * @var bool
     */
    public bool $forceRefresh = false;

    /**
     * Monta il componente.
     *
     * @param string $componentName
     * @param array<string, mixed> $componentProps
     * @param int $cacheTtl
     *
     * @return void
     */
    public function mount(string $componentName, array $componentProps = [], int $cacheTtl = 3600): void
    {
        $this->componentName = $componentName;
        $this->componentProps = $componentProps;
        $this->cacheTtl = $cacheTtl;
    }

    /**
     * Forza l'aggiornamento del componente.
     *
     * @return void
     */
    public function refresh(): void
    {
        $this->forceRefresh = true;
    }

    /**
     * Renderizza il componente.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        /** @var MCPServiceContract $mcpService */
        $mcpService = app(MCPServiceContract::class);

        /** @var UICacheService $uiCacheService */
        $uiCacheService = app(UICacheService::class);

        $html = null;

        if (!$this->forceRefresh) {
            $html = $uiCacheService->getCachedComponent($this->componentName, $this->componentProps);
        }

        if ($html === null) {
            // Renderizza il componente
            $html = view("ui::components.{$this->componentName}", $this->componentProps)->render();

            // Memorizza in cache
            $uiCacheService->cacheComponent($this->componentName, $this->componentProps, $html, $this->cacheTtl);
        }

        return view('ui::livewire.cached-ui-component', [
            'html' => $html
        ]);
    }
}
```

```php
<?php

declare(strict_types=1);

use function Livewire\Volt\{state, computed, mount};
use Modules\AI\Services\Contracts\MCPServiceContract;
use Modules\UI\Actions\AnalyzeUIAccessibilityAction;

state([
    'url' => '',
    'isAnalyzing' => false,
    'analysisResult' => null
]);

$mount = function (string $url = '') {
    $this->url = $url;
};

$analyze = function () {
    $this->isAnalyzing = true;

    try {
        /** @var AnalyzeUIAccessibilityAction $analyzeAction */
        $analyzeAction = app(AnalyzeUIAccessibilityAction::class);

        $this->analysisResult = $analyzeAction->execute($this->url);
    } catch (\Exception $e) {
        $this->addError('analysis', $e->getMessage());
    } finally {
        $this->isAnalyzing = false;
    }
};

?>

<div>
    <div class="mb-4">
        <label for="url" class="block text-sm font-medium text-gray-700">URL da analizzare</label>
        <div class="mt-1 flex rounded-md shadow-sm">
            <input type="text" wire:model="url" id="url" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="https://example.com">
            <button wire:click="analyze" wire:loading.attr="disabled" class="ml-3 inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <span wire:loading.remove wire:target="analyze">Analizza</span>
                <span wire:loading wire:target="analyze">Analisi in corso...</span>
            </button>
        </div>
        @error('analysis') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
    </div>

    @if($analysisResult)
        <div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Risultati dell'analisi di accessibilità</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">URL: {{ $url }}</p>
            </div>
            <div class="border-t border-gray-200">
                <dl>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Punteggio di accessibilità</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            <div class="flex items-center">
                                <span class="mr-2">{{ $analysisResult->score }}/100</span>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $analysisResult->score }}%"></div>
                                </div>
                            </div>
                        </dd>
                    </div>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Problemi rilevati</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            @if(count($analysisResult->issues) > 0)
                                <ul class="border border-gray-200 rounded-md divide-y divide-gray-200">
                                    @foreach($analysisResult->issues as $issue)
                                        <li class="pl-3 pr-4 py-3 flex items-center justify-between text-sm">
                                            <div class="w-0 flex-1 flex items-center">
                                                <svg class="flex-shrink-0 h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                </svg>
                                                <span class="ml-2 flex-1 w-0 truncate">{{ $issue }}</span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-green-500">Nessun problema rilevato</span>
                            @endif
                        </dd>
                    </div>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Suggerimenti</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            @if(count($analysisResult->suggestions) > 0)
                                <ul class="border border-gray-200 rounded-md divide-y divide-gray-200">
                                    @foreach($analysisResult->suggestions as $suggestion)
                                        <li class="pl-3 pr-4 py-3 flex items-center justify-between text-sm">
                                            <div class="w-0 flex-1 flex items-center">
                                                <svg class="flex-shrink-0 h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                                <span class="ml-2 flex-1 w-0 truncate">{{ $suggestion }}</span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-gray-500">Nessun suggerimento disponibile</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    @endif
</div>
```

## Conclusione

L'integrazione dei server MCP con il modulo UI consente di migliorare significativamente le funzionalità del modulo, fornendo automazione del browser per testing e screenshot, gestione efficiente dei file per asset UI, caching di componenti UI e analisi dell'interfaccia utente. Seguendo le linee guida e gli esempi forniti in questo documento, è possibile implementare queste funzionalità in modo conforme alle regole di sviluppo stabilite per i progetti base_predict_fila3_mono.


<a id="mcp-server-recommended-1a40b1adf4"></a>

## MCP Server Consigliati per il Modulo UI

Fonte `mcp_server_recommended.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "MCP Server Consigliati per il Modulo UI"
type: note
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
status: superseded
superseded_by: mcp-server-recommended.md
~~~

</details>

# MCP Server Consigliati per il Modulo UI

## Scopo del Modulo
Gestione interfaccia utente, componenti, asset e frontend.

## Server MCP Consigliati
- `filesystem`: Per gestione asset, immagini, file statici.
- `fetch`: Per recupero dati dinamici da API.
- `memory`: Per stato temporaneo dell'interfaccia (es. wizard, step form).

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
- Personalizza la configurazione per esigenze di frontend avanzato.


<a id="prompt-rules-link-71d9abed53"></a>

## Regole per i prompt di UI

Fonte `prompt-rules-link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Regole per i prompt di UI"
type: reference
tags: [ui, prompts, xot]
created: 2026-09-26
updated: 2026-12-23
qmd: "Regole per i prompt di UI Laraxot ui prompts xot"
issues:
  - "https://github.com/laraxot/base_predict_fila5/issues/221"
discussions:
  - "https://github.com/laraxot/base_predict_fila5/discussions/222"
~~~

</details>

# Regole per i prompt di UI

Per distinguere i prompt su una riga dalle guide Markdown e riusare i controlli di qualità, consulta le [regole condivise di Xot](../../../../Xot/docs/wiki/reference/raccolta-strumenti.md#prompt-rules-29bc5668d4).


<a id="pulse-81debcca44"></a>

## pulse

Fonte `prompts/pulse.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "pulse"
type: note
status: draft
updated: 2026-10-23
tags: [docs, ui, prompts]
qmd: "pulse ui"
~~~

</details>

studia a fondo
https://github.com/KTanAug21/example-custom-pulse-card
https://filamentexamples.com/project/branded-filament-panel-with-sidebar-profile-card
https://dev.to/giacomomasseron/laravel-pulse-card-for-clean-architecture-usecase-4kl1
https://benjamincrozat.com/best-laravel-pulse-custom-cards
https://daily.dev/posts/custom-laravel-pulse-cards-hcez4zvdo
https://freek.dev/2614-creating-a-custom-laravel-pulse-card
https://filamentphp.com/plugins/dotswan-laravel-pulse
https://fly.io/laravel-bytes/custom-laravel-pulse-cards/
https://github.com/dotswan/filament-laravel-pulse
https://filamentphp.com/plugins/ralphjsmit-pulse
https://filamentphp.com/plugins/codewithdennis-advanced-components
https://github.com/ejntaylor/activitylog-pulse


ruvector.db deve essere in ogni .gitignore delle root dei moduli e dei temi


<a id="vscode-php-setup-ae5ebe2ec6"></a>

## vscode php setup

Fonte `vscode-php-setup.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "vscode php setup"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "vscode php setup"
issues: []
discussions: []
status: draft
~~~

</details>

# Configurazione VSCode per PHP e Filament

## Estensioni Essenziali

### 1. PHP
- PHP Intelephense
- PHP Debug
- PHP DocBlocker
- PHP Namespace Resolver
- PHP Constructor
- Better PHPUnit

### 2. Filament
- Filament PHP
- Laravel Blade Formatter
- Laravel Blade Snippets
- Laravel Extra Intellisense

### 3. Utilità
- Git Lens
- Git History
- EditorConfig
- DotENV
- Error Lens

## Configurazione PHP

```json
// settings.json
{
    // PHP Intelephense
    "intelephense.files.maxSize": 5000000,
    "intelephense.environment.phpVersion": "8.2",
    "intelephense.completion.insertUseDeclaration": true,
    "intelephense.completion.fullyQualifyGlobalConstantsAndFunctions": false,
    "intelephense.trace.server": "messages",
    "intelephense.diagnostics.undefinedTypes": false,
    "intelephense.diagnostics.undefinedFunctions": false,
    "intelephense.diagnostics.undefinedConstants": false,
    "intelephense.diagnostics.undefinedClassConstants": false,
    "intelephense.diagnostics.undefinedMethods": false,
    "intelephense.diagnostics.undefinedProperties": false,
    "intelephense.diagnostics.undefinedVariables": false,

    // PHP DocBlocker
    "php-docblocker.useShortNames": true,
    "php-docblocker.qualifyClassNames": true,
    "php-docblocker.author": {
        "name": "il progetto Team",
        "email": "dev@<nome progetto>.com"
    },

    // PHP Format
    "php.suggest.basic": false,
    "php.validate.enable": false,
    "[php]": {
        "editor.defaultFormatter": "bmewburn.vscode-intelephense-client",
        "editor.formatOnSave": true,
        "editor.formatOnPaste": true,
        "editor.codeActionsOnSave": {
            "source.fixAll.php": true
        }
    }
}
```

## Configurazione Filament

```json
// settings.json
{
    // Filament Plugin
    "filamentphp.snippets.enabled": true,
    "filamentphp.validation.enabled": true,
    "filamentphp.intelephense.enabled": true,
    "filamentphp.format.enabled": true,
    "editor.snippetSuggestions": "top",

    // Blade
    "[blade]": {
        "editor.defaultFormatter": "shufo.vscode-blade-formatter",
        "editor.formatOnSave": true
    },
    "bladeFormatter.format.sortTailwindcssClasses": true,
    "bladeFormatter.format.sortHtmlAttributes": "alphabetical"
}
```

## Snippets Personalizzati

```json
// filament.code-snippets
{
    "Filament Resource": {
        "prefix": "fil-resource",
        "body": [
            "<?php",
            "",
            "namespace ${1:Namespace};",
            "",
            "use Modules\\\\Xot\\\\Filament\\\\Resources\\\\XotBaseResource;",
            "use Filament\\\\Forms;",
            "use Filament\\\\Tables;",
            "",
            "class ${2:Name}Resource extends XotBaseResource",
            "{",
            "    protected static ?string \\$model = ${2:Name}::class;",
            "",
            "    public static function getFormSchema(): array",
            "    {",
            "        return [",
            "            $0",
            "        ];",
            "    }",
            "}",
            ""
        ]
    }
}
```

## Debug Configuration

```json
// launch.json
{
    "version": "0.2.0",
    "configurations": [
        {
            "name": "Listen for Xdebug",
            "type": "php",
            "request": "launch",
            "port": 9003,
            "pathMappings": {
                "/ tasks.json
{
    "version": "2.0.0",
    "tasks": [
        {
            "label": "Run PHPUnit Test",
            "type": "shell",
            "command": "./vendor/bin/phpunit ${file}",
            "group": {
                "kind": "test",
                "isDefault": true
            },
            "presentation": {
                "reveal": "always",
                "panel": "new"
            }
        }
    ]
}
```

## Best Practices

### 1. Organizzazione Workspace
```plaintext
.vscode/
├── settings.json
├── launch.json
├── tasks.json
└── snippets/
    ├── php.code-snippets
    └── filament.code-snippets
```

### 2. Keybindings Consigliati
```json
// keybindings.json
[
    {
        "key": "ctrl+shift+i",
        "command": "namespaceResolver.import",
        "when": "editorTextFocus"
    },
    {
        "key": "ctrl+shift+s",
        "command": "namespaceResolver.sort",
        "when": "editorTextFocus"
    }
]
```

### 3. Workspace Esclusioni
```json
// settings.json
{
    "files.exclude": {
        "vendor/": true,
        "node_modules/": true,
        ".phpunit.cache/": true,
        "bootstrap/cache/": true
    },
    "search.exclude": {
        "vendor/": true,
        "node_modules/": true
    }
}
```

## Troubleshooting

### 1. Performance
- Disabilita estensioni non necessarie
- Aumenta memoria disponibile per VSCode
- Usa workspace esclusioni

### 2. Debug
- Verifica configurazione Xdebug
- Controlla mappatura path
- Usa Error Lens per debug visuale

### 3. Intellisense
- Rigenera index Intelephense
- Verifica configurazione namespace
- Controlla file composer.json

## Collegamenti
- [VSCode Filament Plugin](raccolta-interfaccia-parte-g.md#vscode-filament-plugin-08da23b1a0)
- [Development Tools](development-tools.md)
- [Coding Standards](coding-standards.md)

## Vedi Anche
- [VSCode Documentation](https://code.visualstudio.com/docs)
- [PHP Intelephense](https://intelephense.com)
- [Filament Documentation](https://filamentphp.com/docs)
# Configurazione VSCode per PHP e Filament

## Estensioni Essenziali

### 1. PHP
- PHP Intelephense
- PHP Debug
- PHP DocBlocker
- PHP Namespace Resolver
- PHP Constructor
- Better PHPUnit

### 2. Filament
- Filament PHP
- Laravel Blade Formatter
- Laravel Blade Snippets
- Laravel Extra Intellisense

### 3. Utilità
- Git Lens
- Git History
- EditorConfig
- DotENV
- Error Lens

## Configurazione PHP

```json
// settings.json
{
    // PHP Intelephense
    "intelephense.files.maxSize": 5000000,
    "intelephense.environment.phpVersion": "8.2",
    "intelephense.completion.insertUseDeclaration": true,
    "intelephense.completion.fullyQualifyGlobalConstantsAndFunctions": false,
    "intelephense.trace.server": "messages",
    "intelephense.diagnostics.undefinedTypes": false,
    "intelephense.diagnostics.undefinedFunctions": false,
    "intelephense.diagnostics.undefinedConstants": false,
    "intelephense.diagnostics.undefinedClassConstants": false,
    "intelephense.diagnostics.undefinedMethods": false,
    "intelephense.diagnostics.undefinedProperties": false,
    "intelephense.diagnostics.undefinedVariables": false,

    // PHP DocBlocker
    "php-docblocker.useShortNames": true,
    "php-docblocker.qualifyClassNames": true,
    "php-docblocker.author": {
        "name": "il progetto Team",
        "email": "dev@<nome progetto>.com"
    },

    // PHP Format
    "php.suggest.basic": false,
    "php.validate.enable": false,
    "[php]": {
        "editor.defaultFormatter": "bmewburn.vscode-intelephense-client",
        "editor.formatOnSave": true,
        "editor.formatOnPaste": true,
        "editor.codeActionsOnSave": {
            "source.fixAll.php": true
        }
    }
}
```

## Configurazione Filament

```json
// settings.json
{
    // Filament Plugin
    "filamentphp.snippets.enabled": true,
    "filamentphp.validation.enabled": true,
    "filamentphp.intelephense.enabled": true,
    "filamentphp.format.enabled": true,
    "editor.snippetSuggestions": "top",

    // Blade
    "[blade]": {
        "editor.defaultFormatter": "shufo.vscode-blade-formatter",
        "editor.formatOnSave": true
    },
    "bladeFormatter.format.sortTailwindcssClasses": true,
    "bladeFormatter.format.sortHtmlAttributes": "alphabetical"
}
```

## Snippets Personalizzati

```json
// filament.code-snippets
{
    "Filament Resource": {
        "prefix": "fil-resource",
        "body": [
            "<?php",
            "",
            "namespace ${1:Namespace};",
            "",
            "use Modules\\\\Xot\\\\Filament\\\\Resources\\\\XotBaseResource;",
            "use Filament\\\\Forms;",
            "use Filament\\\\Tables;",
            "",
            "class ${2:Name}Resource extends XotBaseResource",
            "{",
            "    protected static ?string \\$model = ${2:Name}::class;",
            "",
            "    public static function getFormSchema(): array",
            "    {",
            "        return [",
            "            $0",
            "        ];",
            "    }",
            "}",
            ""
        ]
    }
}
```

## Debug Configuration

```json
// launch.json
{
    "version": "0.2.0",
    "configurations": [
        {
            "name": "Listen for Xdebug",
            "type": "php",
            "request": "launch",
            "port": 9003,
            "pathMappings": {
                "/ tasks.json
{
    "version": "2.0.0",
    "tasks": [
        {
            "label": "Run PHPUnit Test",
            "type": "shell",
            "command": "./vendor/bin/phpunit ${file}",
            "group": {
                "kind": "test",
                "isDefault": true
            },
            "presentation": {
                "reveal": "always",
                "panel": "new"
            }
        }
    ]
}
```

## Best Practices

### 1. Organizzazione Workspace
```plaintext
.vscode/
├── settings.json
├── launch.json
├── tasks.json
└── snippets/
    ├── php.code-snippets
    └── filament.code-snippets
```

### 2. Keybindings Consigliati
```json
// keybindings.json
[
    {
        "key": "ctrl+shift+i",
        "command": "namespaceResolver.import",
        "when": "editorTextFocus"
    },
    {
        "key": "ctrl+shift+s",
        "command": "namespaceResolver.sort",
        "when": "editorTextFocus"
    }
]
```

### 3. Workspace Esclusioni
```json
// settings.json
{
    "files.exclude": {
        "vendor/": true,
        "node_modules/": true,
        ".phpunit.cache/": true,
        "bootstrap/cache/": true
    },
    "search.exclude": {
        "vendor/": true,
        "node_modules/": true
    }
}
```

## Troubleshooting

### 1. Performance
- Disabilita estensioni non necessarie
- Aumenta memoria disponibile per VSCode
- Usa workspace esclusioni

### 2. Debug
- Verifica configurazione Xdebug
- Controlla mappatura path
- Usa Error Lens per debug visuale

### 3. Intellisense
- Rigenera index Intelephense
- Verifica configurazione namespace
- Controlla file composer.json

## Collegamenti
- [VSCode Filament Plugin](raccolta-interfaccia-parte-g.md#vscode-filament-plugin-08da23b1a0)
- [Development Tools](development-tools.md)
- [Coding Standards](coding-standards.md)

## Vedi Anche
- [VSCode Documentation](https://code.visualstudio.com/docs)
- [PHP Intelephense](https://intelephense.com)
- [Filament Documentation](https://filamentphp.com/docs)


<a id="vscode-php-setup-1817774272"></a>

## vscode php setup

Fonte `vscode_php_setup.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "vscode php setup"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "vscode php setup"
issues: []
discussions: []
status: draft
~~~

</details>

# Configurazione VSCode per PHP e Filament

## Estensioni Essenziali

### 1. PHP
- PHP Intelephense
- PHP Debug
- PHP DocBlocker
- PHP Namespace Resolver
- PHP Constructor
- Better PHPUnit

### 2. Filament
- Filament PHP
- Laravel Blade Formatter
- Laravel Blade Snippets
- Laravel Extra Intellisense

### 3. Utilità
- Git Lens
- Git History
- EditorConfig
- DotENV
- Error Lens

## Configurazione PHP

```json
// settings.json
{
    // PHP Intelephense
    "intelephense.files.maxSize": 5000000,
    "intelephense.environment.phpVersion": "8.2",
    "intelephense.completion.insertUseDeclaration": true,
    "intelephense.completion.fullyQualifyGlobalConstantsAndFunctions": false,
    "intelephense.trace.server": "messages",
    "intelephense.diagnostics.undefinedTypes": false,
    "intelephense.diagnostics.undefinedFunctions": false,
    "intelephense.diagnostics.undefinedConstants": false,
    "intelephense.diagnostics.undefinedClassConstants": false,
    "intelephense.diagnostics.undefinedMethods": false,
    "intelephense.diagnostics.undefinedProperties": false,
    "intelephense.diagnostics.undefinedVariables": false,

    // PHP DocBlocker
    "php-docblocker.useShortNames": true,
    "php-docblocker.qualifyClassNames": true,
    "php-docblocker.author": {
        "name": "il progetto Team",
        "email": "dev@<nome progetto>.com"
    },

    // PHP Format
    "php.suggest.basic": false,
    "php.validate.enable": false,
    "[php]": {
        "editor.defaultFormatter": "bmewburn.vscode-intelephense-client",
        "editor.formatOnSave": true,
        "editor.formatOnPaste": true,
        "editor.codeActionsOnSave": {
            "source.fixAll.php": true
        }
    }
}
```

## Configurazione Filament

```json
// settings.json
{
    // Filament Plugin
    "filamentphp.snippets.enabled": true,
    "filamentphp.validation.enabled": true,
    "filamentphp.intelephense.enabled": true,
    "filamentphp.format.enabled": true,
    "editor.snippetSuggestions": "top",

    // Blade
    "[blade]": {
        "editor.defaultFormatter": "shufo.vscode-blade-formatter",
        "editor.formatOnSave": true
    },
    "bladeFormatter.format.sortTailwindcssClasses": true,
    "bladeFormatter.format.sortHtmlAttributes": "alphabetical"
}
```

## Snippets Personalizzati

```json
// filament.code-snippets
{
    "Filament Resource": {
        "prefix": "fil-resource",
        "body": [
            "<?php",
            "",
            "namespace ${1:Namespace};",
            "",
            "use Modules\\\\Xot\\\\Filament\\\\Resources\\\\XotBaseResource;",
            "use Filament\\\\Forms;",
            "use Filament\\\\Tables;",
            "",
            "class ${2:Name}Resource extends XotBaseResource",
            "{",
            "    protected static ?string \\$model = ${2:Name}::class;",
            "",
            "    public static function getFormSchema(): array",
            "    {",
            "        return [",
            "            $0",
            "        ];",
            "    }",
            "}",
            ""
        ]
    }
}
```

## Debug Configuration

```json
// launch.json
{
    "version": "0.2.0",
    "configurations": [
        {
            "name": "Listen for Xdebug",
            "type": "php",
            "request": "launch",
            "port": 9003,
            "pathMappings": {
                "/var/www/html/base_<nome progetto>": "${workspaceFolder}"
            }
        }
    ]
}
```

## Tasks Personalizzati

```json
// tasks.json
{
    "version": "2.0.0",
    "tasks": [
        {
            "label": "Run PHPUnit Test",
            "type": "shell",
            "command": "./vendor/bin/phpunit ${file}",
            "group": {
                "kind": "test",
                "isDefault": true
            },
            "presentation": {
                "reveal": "always",
                "panel": "new"
            }
        }
    ]
}
```

## Best Practices

### 1. Organizzazione Workspace
```plaintext
.vscode/
├── settings.json
├── launch.json
├── tasks.json
└── snippets/
    ├── php.code-snippets
    └── filament.code-snippets
```

### 2. Keybindings Consigliati
```json
// keybindings.json
[
    {
        "key": "ctrl+shift+i",
        "command": "namespaceResolver.import",
        "when": "editorTextFocus"
    },
    {
        "key": "ctrl+shift+s",
        "command": "namespaceResolver.sort",
        "when": "editorTextFocus"
    }
]
```

### 3. Workspace Esclusioni
```json
// settings.json
{
    "files.exclude": {
        "vendor/": true,
        "node_modules/": true,
        ".phpunit.cache/": true,
        "bootstrap/cache/": true
    },
    "search.exclude": {
        "vendor/": true,
        "node_modules/": true
    }
}
```

## Troubleshooting

### 1. Performance
- Disabilita estensioni non necessarie
- Aumenta memoria disponibile per VSCode
- Usa workspace esclusioni

### 2. Debug
- Verifica configurazione Xdebug
- Controlla mappatura path
- Usa Error Lens per debug visuale

### 3. Intellisense
- Rigenera index Intelephense
- Verifica configurazione namespace
- Controlla file composer.json

## Collegamenti
- [VSCode Filament Plugin](raccolta-interfaccia-parte-g.md#vscode-filament-plugin-08da23b1a0)
- [Development Tools](development-tools.md)
- [Coding Standards](coding-standards.md)

## Vedi Anche
- [VSCode Documentation](https://code.visualstudio.com/docs)
- [PHP Intelephense](https://intelephense.com)
- [Filament Documentation](https://filamentphp.com/docs)


<a id="agent-confidence-discipline-59dabd9b50"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `wiki/agent-confidence-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
status: approved
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/<nome repository>/issues/152"
qmd: "disciplina agenti per massimizzare la confidenza ui"
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.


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
qmd: "massima confidenza agente ui"
~~~

</details>

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.


<a id="agent-edit-discipline-2c50971781"></a>

## agent edit discipline

Fonte `wiki/agent-edit-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: agent-edit-discipline
canonical: ../../../Themes/docs/shared-components/agent-edit-discipline.md
title: "agent edit discipline"
type: note
status: stub
updated: 2026-10-08
tags: [docs, ui, wiki]
qmd: "agent edit discipline ui"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/agent-edit-discipline.md


<a id="agents-34947056f5"></a>

## agents

Fonte `wiki/agents.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: AGENTS
canonical: ../../../../Themes/docs/shared-components/AGENTS-Modules.md
title: "agents"
type: note
status: stub
updated: 2026-10-08
tags: [docs, ui, wiki]
qmd: "agents ui"
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/AGENTS-Modules.md


<a id="git-push-a5386e89bb"></a>

## Topic git-push

Fonte `wiki/topics/git-push.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic git-push"
type: digest
status: active
qmd: "digest ceiling 100 git-push"
~~~

</details>

# Topic git-push

Sintesi automatica di 3 documenti (chiave `git-push`).

## UI Module — Git Push & Quality Gates (2026-07-28)

_Fonte: `git-push-recovery.md`_

# UI Module — Git Push & Quality Gates (2026-07-28)

## Summary

Remote git repository corruption resolved. 18 commits pushed successfully to `provtv/dev`. All merge conflicts resolved. PHPStan L10 validation passed (0 errors).

## Resolution Steps

### 1. Merge Conflict Resolution ✅

**File:** `docs/code-quality-improvement-report.md`

Resolved 4 merge marker sections:

| Section | Location | HEAD Version | Strategy | Result |
|---------|----------|-------------|----------|--------|
| Metadata | Lines 7–28 | 2026-07-27 | Kept HEAD (more recent) | ✅ |
| GitHub docs | Lines 35–47 | Detailed section | Kept HEAD (more informative) | ✅ |
| PHPStan checklist | Lines 104–108 | [x] Done mark | Kept HEAD (work completed) | ✅ |
| Gate PHPStan | Lines 117–124 | Explicit instructions | Kept HEAD (comprehensive) | ✅ |

**Merge markers removed:** All cleaned, file now valid YAML + Markdown
**Commit:** `39b58863 resolve: merge conflicts in code-quality-improvement-report.md (keep HEAD)`

### 2. Git Push to Remote ✅

**Command:**
```bash
git push provtv dev

## Git push UI — history unrelated (laraxot ↔ provtv) + loop automatico

_Fonte: `wiki/troubleshooting/git-push-dual-remote-unrelated.md`_

# Git push UI — history unrelated (laraxot ↔ provtv) + loop automatico

## Perché

`Modules/UI` ha due remote:

- `laraxot` → `laraxot/module_ui_fila5`
- `provtv` → `provtv/module_ui_fila5`

Stesso pattern del caso [User](../../../../User/docs/wiki/troubleshooting/git-push-dual-remote-unrelated.md): `provtv/dev` è fermo su un commit orfano (`dfbb8305`, autore `marco76tv`, msg ".", ~2200 file nel diff — snapshot completo, non un semplice gap), `git merge-base HEAD provtv/dev` fallisce (unrelated). `laraxot/dev` invece resta allineato.

## Scoperta aggiuntiva 2026-07-23: non è un evento singolo, è un loop

A differenza del caso User (diagnosticato una volta, poi fermo), su UI il ri-merge di `provtv/dev` è **ricorrente**: nella stessa sessione, la risoluzione completa dei marker di conflitto (verificata 0 marker, `php -l` pulito, push su `laraxot` riuscito) è stata **reintrodotta due volte** da un processo che rilancia periodicamente merge/rebase con `provtv/dev` — visibile in `git reflog` come `pull --rebase provtv dev (start)` / `rebase (abort)` intercalati a commit vuoti `.` dallo stesso autore. Un tentativo di `git push provtv dev` per allineare direttamente il remote stantio (bypassando il merge) è stato rifiutato come non-fast-forward nonostante localmente risultasse un FF pulito — causa non determinata (branch protection? mirror non standard?).

## Cosa fare / non fare

| Scenario | Azione |
|----------|--------|
| Solo `laraxot` da pubblicare | push normale, verificato a

## Git push — oggetti LFS mancanti

_Fonte: `wiki/troubleshooting/git-push-lfs-missing-objects.md`_

# Git push — oggetti LFS mancanti

## Sintomo

Da `laravel/Modules/UI`:

```bash
git push -u laraxot dev
```

Errore tipico:

```text
Git LFS upload failed:
  (missing) resources/svg/flags/it.svg (15777a0d...)
  ...
hint: Your push was rejected due to missing or corrupt local objects.
error: failed to push some refs to 'github.com:laraxot/module_ui_fila5.git'
```

Spesso centinaia di file (`svg`, `png`, `jpeg`) risultano **missing** sia in locale (`.git/lfs/objects/`) sia su GitHub (404 al `git lfs fetch`).

## Perché succede

1. Commit storici contengono **puntatori LFS** (blob Git da ~133 byte), non il file reale.
2. I blob LFS referenziati **non sono mai stati caricati** sul remote (o sono stati persi).
3. Il working tree ha file reali, ma con **OID diverso** da quello nei puntatori storici → non si può ricostruire lo store LFS dai file attuali.
4. `.gitattributes` attuale traccia solo `*.psd`; lo storico può comunque referenziare LFS su immagini vecchie.
