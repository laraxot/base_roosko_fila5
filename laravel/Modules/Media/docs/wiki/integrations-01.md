# integrations-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/_integration/convert.md`

---
issues: []
discussions: []
title: "convert"
module: "Media"
type: concept
tags: [convert]
created: 2026-07-14
updated: 2026-07-14
qmd: "convert"
related:
  - "../wiki/reference/raccolta-funzionalita.md#webm-799765b2be"
---
# convert

<!-- Contenuto migrato da _docs/convert.txt -->

https://tobyokeke.com/how-to-convert-uploaded-videos-in-laravel-1d605baf5033

https://stackoverflow.com/questions/76302960/convert-large-video-files-with-php-ffmpeg

->addFilter(['-filter:a', 'volumedetect', '-f', 'null'])

https://gist.github.com/Nks/b3b1cd7398a560eda8ddb7e37901869e?permalink_comment_id=3450216

---

## Fonte: `docs/ffmpeg-integration.md`

---
issues: []
discussions: []
title: "Integrazione di FFmpeg nel Modulo Media"
module: "Media"
type: concept
tags: [ffmpeg, integration]
created: 2026-07-14
updated: 2026-07-14
qmd: "ffmpeg integration"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
# Integrazione di FFmpeg nel Modulo Media

Questa guida documenta l'integrazione del pacchetto [protonemedia/laravel-ffmpeg](https://github.com/protonemedia/laravel-ffmpeg) all'interno del modulo Media, basandosi sulle seguenti risorse:

- GitHub: https://github.com/protonemedia/laravel-ffmpeg
- Protone Media Blog: https://protone.media/en/blog/how-to-use-ffmpeg-in-your-laravel-projects
- Laracasts Discuss: https://laracasts.com/discuss/channels/laravel/laravel-ffmpeg
- Laravel News: https://laravel-news.com/laravel-ffmpeg-tools
- Medium: https://medium.com/@rlmc/converting-videos-with-ffmpeg-and-laravel-workflow-eb1d8eb0ef7b
- Laracasts Discuss: https://laracasts.com/discuss/channels/laravel/in-regards-to-laravel-ffmpeg
- StackOverflow: https://stackoverflow.com/questions/65087821/how-to-use-or-import-ffmpeg-in-a-laravel-controller
- ElegantLaravel: https://www.elegantlaravel.com/article/integrate-ffmpeg-into-laravel-a-step-by-step-guide
- StackOverflow: https://stackoverflow.com/questions/59264745/how-can-i-use-ffmpeg-in-laravel-6-with-this-config

## 1. Installazione
```bash
composer require protonemedia/laravel-ffmpeg
php artisan vendor:publish --provider="ProtoneMedia\LaravelFFMpeg\Support\ServiceProvider"
```

## 2. Configurazione
Il file di configurazione `config/laravel-ffmpeg.php` permette di definire i dischi, i formati e le opzioni di conversione.

## 3. Utilizzo Base
```php
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

FFMpeg::open('path/to/video.mp4')
    ->export()
    ->toDisk('videos')
    ->inFormat(new \ProtoneMedia\LaravelFFMpeg\Format\Video\X264)
    ->save('exported-video.mp4');
```

### Esempio in Action
```php
namespace Modules\Media\Actions;

use Spatie\QueueableAction\QueueableAction;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

class ConvertVideoAction extends QueueableAction
{
    public function handle(string $path): void
    {
        FFMpeg::open($path)
            ->export()
            ->toDisk('s3')
            ->inFormat(new \ProtoneMedia\LaravelFFMpeg\Format\Audio\Mp3)
            ->save($this->getOutputPath($path));
    }
}
```

## 4. Best Practices
- Eseguire le conversioni in background con Spatie QueueableActions.
- Gestire le eccezioni e monitorare il progresso.
- Scegliere formati e bitrate adeguati.

## 5. Risorse Esterne

- **GitHub**: [protonemedia/laravel-ffmpeg](https://github.com/protonemedia/laravel-ffmpeg) – Codice sorgente e documentazione ufficiale.
- **Protone Media Blog**: Guida dettagliata all'uso in Laravel con esempi pratici (https://protone.media/en/blog/how-to-use-ffmpeg-in-your-laravel-projects).
- **Laracasts Discuss (1)**: Discussione su import e utilizzo di FFMpeg in Laravel (https://laracasts.com/discuss/channels/laravel/laravel-ffmpeg).
- **Laravel News**: Panoramica degli strumenti Laravel FFmpeg Tools (https://laravel-news.com/laravel-ffmpeg-tools).
- **Medium**: Workflow di conversione video con job in Laravel (https://medium.com/@rlmc/converting-videos-with-ffmpeg-and-laravel-workflow-eb1d8eb0ef7b).
- **Laracasts Discuss (2)**: Approfondimenti e best practice per l'integrazione (https://laracasts.com/discuss/channels/laravel/in-regards-to-laravel-ffmpeg).
- **StackOverflow (1)**: Esempio di import in controller con facade FFMpeg (https://stackoverflow.com/questions/65087821/how-to-use-or-import-ffmpeg-in-a-laravel-controller).
- **ElegantLaravel**: Guida step-by-step all'integrazione nel progetto (https://www.elegantlaravel.com/article/integrate-ffmpeg-into-laravel-a-step-by-step-guide).
- **StackOverflow (2)**: Configurazioni specifiche per Laravel 6 (https://stackoverflow.com/questions/59264745/how-can-i-use-ffmpeg-in-laravel-6-with-this-config).

## Collegamenti Utili
- [Guida GitHub](https://github.com/protonemedia/laravel-ffmpeg)
- [Report PHPStan livello 1](phpstan/level_1.md)
- [Documentazione Modulo Media](module_media.md)

---

## Fonte: `docs/wiki/_integration/convert.md`

---
title: "convert"
module: "Media"
type: concept
tags: [convert]
created: 2026-07-14
updated: 2026-07-14
qmd: "convert"
related:
  - "../reference/raccolta-conoscenza.md#webm-c22ea36f01"
---
# convert

<!-- Contenuto migrato da _docs/convert.txt -->

https://tobyokeke.com/how-to-convert-uploaded-videos-in-laravel-1d605baf5033

https://stackoverflow.com/questions/76302960/convert-large-video-files-with-php-ffmpeg

->addFilter(['-filter:a', 'volumedetect', '-f', 'null'])

https://gist.github.com/Nks/b3b1cd7398a560eda8ddb7e37901869e?permalink_comment_id=3450216

---

## Fonte: `docs/wiki/_integration/stream-3.md`

---
module: theme
topic: __stream
canonical: ../../../../Themes/docs/shared-components/.gitkeep-Modules
---

See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep-Modules


---

## Fonte: `docs/wiki/integrations/ffmpeg-integration.md`

---
issues: []
discussions: []
title: "Integrazione di FFmpeg nel Modulo Media"
module: "Media"
type: concept
tags: [ffmpeg, integration]
created: 2026-07-14
updated: 2026-07-14
qmd: "ffmpeg integration"
related:
  - "./webm.md"
---
# Integrazione di FFmpeg nel Modulo Media

Questa guida documenta l'integrazione del pacchetto [protonemedia/laravel-ffmpeg](https://github.com/protonemedia/laravel-ffmpeg) all'interno del modulo Media, basandosi sulle seguenti risorse:

- GitHub: https://github.com/protonemedia/laravel-ffmpeg
- Protone Media Blog: https://protone.media/en/blog/how-to-use-ffmpeg-in-your-laravel-projects
- Laracasts Discuss: https://laracasts.com/discuss/channels/laravel/laravel-ffmpeg
- Laravel News: https://laravel-news.com/laravel-ffmpeg-tools
- Medium: https://medium.com/@rlmc/converting-videos-with-ffmpeg-and-laravel-workflow-eb1d8eb0ef7b
- Laracasts Discuss: https://laracasts.com/discuss/channels/laravel/in-regards-to-laravel-ffmpeg
- StackOverflow: https://stackoverflow.com/questions/65087821/how-to-use-or-import-ffmpeg-in-a-laravel-controller
- ElegantLaravel: https://www.elegantlaravel.com/article/integrate-ffmpeg-into-laravel-a-step-by-step-guide
- StackOverflow: https://stackoverflow.com/questions/59264745/how-can-i-use-ffmpeg-in-laravel-6-with-this-config

## 1. Installazione
```bash
composer require protonemedia/laravel-ffmpeg
php artisan vendor:publish --provider="ProtoneMedia\LaravelFFMpeg\Support\ServiceProvider"
```

## 2. Configurazione
Il file di configurazione `config/laravel-ffmpeg.php` permette di definire i dischi, i formati e le opzioni di conversione.

## 3. Utilizzo Base
```php
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

FFMpeg::open('path/to/video.mp4')
    ->export()
    ->toDisk('videos')
    ->inFormat(new \ProtoneMedia\LaravelFFMpeg\Format\Video\X264)
    ->save('exported-video.mp4');
```

### Esempio in Action
```php
namespace Modules\Media\Actions;

use Spatie\QueueableAction\QueueableAction;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

class ConvertVideoAction extends QueueableAction
{
    public function handle(string $path): void
    {
        FFMpeg::open($path)
            ->export()
            ->toDisk('s3')
            ->inFormat(new \ProtoneMedia\LaravelFFMpeg\Format\Audio\Mp3)
            ->save($this->getOutputPath($path));
    }
}
```

## 4. Best Practices
- Eseguire le conversioni in background con Spatie QueueableActions.
- Gestire le eccezioni e monitorare il progresso.
- Scegliere formati e bitrate adeguati.

## 5. Risorse Esterne

- **GitHub**: [protonemedia/laravel-ffmpeg](https://github.com/protonemedia/laravel-ffmpeg) – Codice sorgente e documentazione ufficiale.
- **Protone Media Blog**: Guida dettagliata all'uso in Laravel con esempi pratici (https://protone.media/en/blog/how-to-use-ffmpeg-in-your-laravel-projects).
- **Laracasts Discuss (1)**: Discussione su import e utilizzo di FFMpeg in Laravel (https://laracasts.com/discuss/channels/laravel/laravel-ffmpeg).
- **Laravel News**: Panoramica degli strumenti Laravel FFmpeg Tools (https://laravel-news.com/laravel-ffmpeg-tools).
- **Medium**: Workflow di conversione video con job in Laravel (https://medium.com/@rlmc/converting-videos-with-ffmpeg-and-laravel-workflow-eb1d8eb0ef7b).
- **Laracasts Discuss (2)**: Approfondimenti e best practice per l'integrazione (https://laracasts.com/discuss/channels/laravel/in-regards-to-laravel-ffmpeg).
- **StackOverflow (1)**: Esempio di import in controller con facade FFMpeg (https://stackoverflow.com/questions/65087821/how-to-use-or-import-ffmpeg-in-a-laravel-controller).
- **ElegantLaravel**: Guida step-by-step all'integrazione nel progetto (https://www.elegantlaravel.com/article/integrate-ffmpeg-into-laravel-a-step-by-step-guide).
- **StackOverflow (2)**: Configurazioni specifiche per Laravel 6 (https://stackoverflow.com/questions/59264745/how-can-i-use-ffmpeg-in-laravel-6-with-this-config).

## Collegamenti Utili
- [Guida GitHub](https://github.com/protonemedia/laravel-ffmpeg)
- [Report PHPStan livello 1](phpstan/level_1.md)
- [Documentazione Modulo Media](module_media.md)

---

## Fonte: `docs/wiki/integrations/laravel-13-upgrade.md`

---
issues: []
discussions: []
title: "Upgrade Laravel 13 - Media 🐄✨"
module: "Media"
type: concept
tags: [laravel, 13, upgrade]
created: 2026-07-14
updated: 2026-07-14
qmd: "laravel 13 upgrade"
related:
  - "./webm.md"
---
# Upgrade Laravel 13 - Media 🐄✨

## 🎯 Visione Architetturale
L'upgrade a Laravel 13 per il modulo **Media** non è un mero aggiornamento tecnico, ma un atto di purificazione zen. Seguendo i dettami della **Super Mucca**, ogni riga di codice è stata meditata per raggiungere la massima indipendenza.

## 🧘 Principi Applicati
1.  **Isolamento (SOLID)**: Il modulo dichiara ora esplicitamente le proprie dipendenze, riducendo l'accoppiamento con il core.
2.  **Semplicità (KISS)**: Rimossi i wrapper obsoleti e le dipendenze ridondanti.
3.  **Memoria (Documentation)**: Questo documento funge da memoria persistente dell'evoluzione del modulo.

## 🛠️ Modifiche Eseguite
- [x] **PHP ^8.4**: Allineamento ai requisiti di Laravel 13.
- [x] **composer.json**: Aggiornato con `laravel/framework: ^13.0` e `nwidart/laravel-modules: ^13.0`.
- [x] **Namespacing**: Verificata la conformità PSR-4.
- [x] **Configurazione**: Sincronizzate le nuove opzioni di Laravel 13.

## 🚀 Quality Gates (Target)
- **PHPStan**: Level 10 (Zero tolleranza errori).
- **Complexity**: Inferiore a 10 (PHPMD).
- **Pest**: Coverage > 80% (In progress).

## 📝 Note Operative
L'aggiornamento richiede l'esecuzione di `composer go` dalla root per consolidare le dipendenze merged.

---
**Status**: Purificato e Pronto per il Futuro.

---

## Fonte: `docs/wiki/topics/api-integration.md`

---
title: "Topic api-integration"
type: digest
status: active
qmd: "digest ceiling 100 api-integration"
---

# Topic api-integration

Sintesi automatica di 4 documenti (chiave `api-integration`).

## API Integration

_Fonte: `api-integration.md`_

# API Integration

## API Integration

_Fonte: `bmad/api-integration.md`_

# API Integration

## API Integration

_Fonte: `wiki/api-integration.md`_

# API Integration

## API Integration

_Fonte: `wiki/integrations/api-integration.md`_

# API Integration
