---
title: "Media · Sicurezza"
type: reference
qmd: "Media Sicurezza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Media · Sicurezza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Configurazione della Sicurezza](#security-dec9d5b1ab) · `html2pdf/security.md`
- [Root file policy](#root-file-policy-31f556973f) · `root-file-policy.md`

<a id="security-dec9d5b1ab"></a>

## Configurazione della Sicurezza

Fonte `html2pdf/security.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Configurazione della Sicurezza"
module: "Media"
type: concept
tags: [security]
created: 2026-07-14
updated: 2026-07-14
qmd: "security"
related:
  - "./webm.md"
status: draft
~~~

</details>

# Configurazione della Sicurezza

A partire dalla versione 5.3, `Html2Pdf` ha introdotto un `Security Service` per controllare l'accesso a risorse esterne (immagini, fogli di stile, etc.) e prevenire vulnerabilità.

**Menu di Navigazione:**
*   [Panoramica e Installazione](raccolta-funzionalita-parte-b.md#index-186cf443ba)
*   [Utilizzo Base e Layout](raccolta-funzionalita-parte-b.md#usage-d586d31a41)
*   [Guida agli Stili](raccolta-funzionalita-parte-b.md#styling-b6f1fd2379)
*   [Funzionalità Avanzate](raccolta-funzionalita-parte-b.md#advanced-6832084d7e)
*   [Integrazione con Laravel e Best Practices](raccolta-funzionalita-parte-b.md#laravel-fcf9868e36)

---

## 🛡️ Security Service

Il servizio di sicurezza permette di definire policy per validare gli URI delle risorse esterne.

### Implementazione di una Policy di Sicurezza Personalizzata
È possibile creare una classe che implementa `Spipu\Html2Pdf\Security\SecurityInterface` per definire la propria logica di validazione.

```php
<?php
use Spipu\Html2Pdf\Security\SecurityInterface;

class LaraxotSecurityService implements SecurityInterface
{
    private array $allowedHosts = [];

    public function __construct()
    {
        // Definisci qui gli host considerati sicuri per il progetto
        $this->allowedHosts = [
            'cdn.laraxot.com',
            'images.ptvx.local',
            'fonts.googleapis.com',
        ];
    }

    public function isUriValid(string $uri): bool
    {
        $parsedUrl = parse_url($uri);
        if (!$parsedUrl) {
            return false;
        }

        // Permetti sempre gli URI di tipo 'data' (per immagini Base64)
        if (($parsedUrl['scheme'] ?? '') === 'data') {
            return true;
        }

        // Controlla che lo schema sia http o https
        if (!in_array($parsedUrl['scheme'] ?? '', ['http', 'https'])) {
            return false;
        }

        // Controlla che l'host sia nella whitelist
        $host = $parsedUrl['host'] ?? '';
        return $this->isHostAllowed($host);
    }

    public function isHostAllowed(string $host): bool
    {
        foreach ($this->allowedHosts as $allowedHost) {
            // Usa str_contains per permettere anche sottodomini se necessario
            if (str_contains($host, $allowedHost)) {
                return true;
            }
        }
        return false;
    }

    public function addAllowedHost(string $host): void
    {
        if (!in_array($host, $this->allowedHosts)) {
            $this->allowedHosts[] = $host;
        }
    }
}
```

### Applicare il Servizio di Sicurezza
Una volta creata la classe, puoi associarla all'istanza di `Html2Pdf`.

```php
// In un Service Provider o dove istanzi Html2Pdf
use Spipu\Html2Pdf\Html2Pdf;

$html2pdf = new Html2Pdf('P', 'A4', 'it');

// Applica il servizio di sicurezza personalizzato
$securityService = new LaraxotSecurityService();
$html2pdf->setSecurityService($securityService);
```

### Metodi del Security Service

#### Aggiungere un Host alla Whitelist
```php
// Aggiunge un host specifico dinamicamente
$html2pdf->getSecurityService()->addAllowedHost('special.trusted-site.com');
```

#### Disabilitare il Controllo (Sconsigliato)
Usare questa opzione solo se strettamente necessario e se si ha pieno controllo dell'HTML, poiché espone a rischi.
```php
// DISABILITA il controllo degli host (USA CON ESTREMA CAUTELA)
$html2pdf->getSecurityService()->disableCheckAllowedHosts();
```

---

## 🎯 Best Practices di Sicurezza

#### 1. Usa Whitelist Selettive
Sii il più specifico possibile con gli host consentiti. Evita wildcard ampie.
```php
// ✅ SICURO
$security->addAllowedHost('cdn.trusted-domain.com');

// ❌ RISCHIOSO
// Non c'è un supporto diretto per i wildcard, ma una logica permissiva
// in `isHostAllowed` potrebbe essere pericolosa.
```

#### 2. Privilegia Immagini in Base64
Il metodo più sicuro per includere immagini è tramite URI `data` (Base64), perché non richiede accessi a risorse esterne e viene validato automaticamente come sicuro.
```html
<!-- ✅ RACCOMANDATO -->
<img src="data:image/png;base64,{{ base64_encode($imageData) }}" />
```

#### 3. Sanitizza sempre l'HTML
Se l'HTML proviene da input dell'utente, è **obbligatorio** sanitizzarlo prima di passarlo a `Html2Pdf` per prevenire attacchi XSS o rotture del layout.
```php
// Esempio con una libreria di sanitizzazione
$sanitizedHtml = HtmlSanitizer::sanitize($userInput);

$html2pdf->writeHTML($sanitizedHtml);
```

#### 4. Logging dei Tentativi Falliti
È utile registrare i tentativi di accesso a URI non validi per monitorare potenziali abusi.
```php
// All'interno del metodo isUriValid
public function isUriValid(string $uri): bool
{
    // ... logica di validazione ...

    if (!$isValid) {
        Log::warning('Tentativo di accesso a URI non valido in Html2Pdf', ['uri' => $uri]);
        return false;
    }
    return true;
}
```


<a id="root-file-policy-31f556973f"></a>

## Root file policy

Fonte `root-file-policy.md`

# Root file policy

Updated: 2026-07-08

Root hygiene for this owner follows the project rule: no root .txt files, at most four root .md files, and at most one root .code-workspace named after the module or theme.

Archived root files live in:

- docs/root-txt-files/ (0 files)
- docs/root-md-files/ (3 files)
- docs/root-code-workspace-files/ (1 files)

Current root counts after normalization: 2 markdown files, 1 workspace files.
