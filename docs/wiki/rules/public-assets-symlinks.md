---
title: "Asset pubblici: public_html document root e symlink"
type: rule
created: 2026-12-26
updated: 2026-12-26
qmd: "public_html document root symlink assets themes module-link theme-link vite bundle versionato npm run copy"
---

# Asset pubblici

## Regole

- **`public_html/` è la document root: non si cancella.** `App\Application::publicPath()` punta lì.
- **Tema:** `public_html/themes/<Tema>` è un link relativo, `ln -s ../../laravel/Themes/<Tema>/public`, creato da `php artisan xot:theme-link`.
- **Moduli:** `public_html/assets/<modulo in minuscolo>` è un link relativo, `ln -s ../../laravel/Modules/<Modulo>/public`, creato da `php artisan xot:module-link`.
- **`public_html/assets/.gitignore`** elenca ogni `<modulo>/`. Nel base si versiona solo il link creato dal comando, mai una copia dei file.
- **I bundle compilati sono versionati** nel `public/` del modulo o del tema. `npm run copy` non serve più. `deploy.sh` crea i link; `BUILD_ASSETS=1 ./deploy.sh` ricompila solo se serve.
- **Dopo una modifica ai sorgenti JS/CSS** si ricompila e si fa il commit del bundle insieme ai sorgenti. La CI ricompila (`npm ci && npm run build`) e fallisce se il risultato differisce da quello committato.

## Perché

- **Link relativi:** il contenuto ha un solo posto, il repo del modulo o del tema, e il link funziona in qualunque percorso venga installato il progetto.
- **Bundle versionati:** produzione non ha bisogno di Node.
- **Controllo in CI:** il bundle non resta indietro rispetto ai sorgenti.

Il CSS di TwentyOne scansiona le viste Blade dei moduli (`@source`). Quando si riallineano i moduli il bundle del tema può cambiare, e va ricompilato nel base con lo stesso `composer.lock` della CI.
