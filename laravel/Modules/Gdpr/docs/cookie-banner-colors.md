---
title: "Colori del banner dei cookie: marchio del progetto o tema"
type: reference
module: Gdpr
status: active
created: 2026-12-26
updated: 2026-12-26
issue: "https://github.com/laraxot/base_roosko_fila5/issues/35"
qmd: "banner cookie colore primario marchio filament_primary gdpr-primary bs-primary contrasto AA GetCookieBannerColorsAction"
---

# Colori del banner dei cookie

Il banner (`resources/views/cookie-consent/index.blade.php`) usa tre variabili CSS:

| Variabile | Dove | Ripiego |
|---|---|---|
| `--gdpr-primary` | sfondo e bordo dei pulsanti, bordo della barra, casella spuntata | `--bs-primary` del tema, poi `#0057ad` |
| `--gdpr-on-primary` | testo sui pulsanti pieni | `#fff` |
| `--gdpr-primary-text` | link e pulsante a contorno su fondo bianco | `--bs-primary`, poi `#0057ad` |

## Chi le imposta

`Actions/Cookie/GetCookieBannerColorsAction` le ricava dal **marchio dichiarato dal progetto**, la chiave `filament_primary` di
`config/local/<tenant>/metatag.php`: è la stessa che colora i pulsanti dei pannelli Filament (`MetatagData::getFilamentColors()`).

- **Nessun `filament_primary`:** l'Action restituisce `null` e il banner resta com'era: blu di Bootstrap Italia (`--bs-primary`)
  nei temi che lo definiscono, blu istituzionale altrove. FixCity, Quaeris e gli altri progetti PA non cambiano.
- **Con `filament_primary`:** `--gdpr-primary` è lo shade 600 della palette, come i pulsanti dei pannelli. `--gdpr-on-primary` è
  bianco se raggiunge il contrasto AA (4,5:1), altrimenti `#1a1a1a`. `--gdpr-primary-text` è il primo shade dal 600 in giù
  leggibile su bianco. Il marchio vale sopra `--bs-primary`: il progetto l'ha dichiarato.

I valori finiscono nel blocco `<style>` del banner (non in un attributo `style`, così una CSP con nonce resta possibile) e sono
accettati solo come esadecimali o funzioni colore (`oklch(...)`, `rgb(...)`).

Esempio: Roosko dichiara la palette teal con `#0f766e` (colore del logo) sullo shade 600; banner e pulsanti dei pannelli hanno lo
stesso verde petrolio, con testo chiaro a 5,2:1.

## Testo nascosto

Il link «Maggiori informazioni» ha un testo per gli screen reader («(Cookie policy)»). Il banner definisce da sé la classe
`.visually-hidden` dentro `.gdpr-cookiebar`: nelle pagine senza le classi del tema (pagine d'errore, ingressi pubblici minimi)
il testo si vedeva.

## Test

`tests/Unit/Actions/GetCookieBannerColorsActionTest.php`: nessun marchio = `null`; marchio scuro = testo bianco; marchio chiaro
(`yellow`) = testo scuro e link su uno shade più scuro; i token arrivano nel banner.
