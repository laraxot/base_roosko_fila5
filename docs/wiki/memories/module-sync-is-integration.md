---
title: "Riallineare i moduli è un'integrazione: porta anche il lavoro degli altri"
type: memory
created: 2026-12-26
updated: 2026-12-26
qmd: "riallineamento moduli integrazione lavoro altri agenti phpstan rosso media firma geo nominatim ci ferma"
---

# Riallineare i moduli è un'integrazione

## Cosa è successo

Il 26/12/2026 il riallineamento `3369a2af` doveva portare nel base solo la pulizia dei repo dei moduli. Nel frattempo, però, altri avevano lavorato su `dev` di quei moduli:
- Media: firma leggera (`351a759`);
- Geo: budget Nominatim per client (`47c360e`).

Il base ha ricevuto anche quel lavoro, con 18 errori PHPStan:
- `SignatureStatusEnum::Captured` usato dopo che il caso era stato rinominato, un errore fatale al salvataggio di una firma;
- `RateLimiter::hit()` deprecato;
- tipi del gateway.

La CI (PHPStan su tutto `Modules`) li ha fermati. Le correzioni sono state fatte alla sorgente: laraxot/module_media_fila5#69 e module_geo `287ae0f`.

## Lezione

- Prima di riallineare, guarda cosa arriva: `git -C ../module_<m>_fila5 log --oneline <ultimo commit noto>..HEAD`.
- Dopo il riallineamento, lancia PHPStan e Pest **su tutti i moduli riallineati**, non solo su quelli che hai toccato tu.
- Se un errore viene dal lavoro di un altro: correggilo nel repo del modulo con una issue che spiega cosa era rimasto indietro. Le scelte di design che non ti spettano (es. codice di un altro progetto in un modulo condiviso) vanno segnalate nella issue, non riscritte.
- Il controllo in CI su tutto il perimetro è ciò che rende sicuro integrare spesso.

## Collegato

Anche il `.gitignore` del base può nascondere ciò che arriva: [base-gitignore-hid-module-files](base-gitignore-hid-module-files.md). Il 26/12 nascondeva perfino `docs/wiki/rules/` (corretto in `3c25a702`), e l'ha rivelato il controllo dei link in CI.
