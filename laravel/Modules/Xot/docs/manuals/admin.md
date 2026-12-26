# Xot — manuale admin

## Scopo

Tenere in salute la base ospite: moduli attivi, cache, log, sessioni,
impostazioni, health check. Non dati di dominio: quelli si gestiscono
nei moduli verticali.

## Accesso

Pannello Xot della base (percorsi tipo `/xot/admin/...` secondo
`docs/manuals/screenshots.json` nella ricognizione del 23 dicembre:
riverificare i percorsi reali nella base montata prima di scriverli
in una guida cliente).

## Operazioni (nomi reali dichiarati)

- Moduli: `modules` — quali moduli sono attivi nella base.
- Cache e lock: `caches`, `cache-locks`.
- Log: `logs`; sessioni: `sessions`; salute: `health`.
- Impostazioni: `setting`; ambiente: `env`; metatag ed extra.
- Comandi artisan da pannello: `artisan-commands-manager` — usarlo
  con cautela: è uno strumento da admin tecnico, non da utente.

## Cosa non può fare

- Modificare classi base e convenzioni (superadmin/sviluppatore).
- Gestire dati di dominio dei singoli moduli da qui.
- Esporre `env`, log o sessioni a ruoli non tecnici: contengono
  informazioni sensibili della piattaforma.

## Errori frequenti

- Modulo non attivo dopo l'aggiunta di un submodule: controllare
  `modules` e `modules_statuses.json` della base.
- Cache stale dopo un deploy: svuotare da `caches`, non a mano sul
  server.
- Health check rosso scambiato per guasto di dominio: leggere prima
  `health` e `logs`, poi coinvolgere il modulo interessato.

## Screenshot

Nella ricognizione del 23 dicembre risultavano screenshot reali in
`docs/manuals/assets/` (`modules.webp`, `logs.webp`, `caches.webp`,
`health-page.webp`, `sessions.webp`, `setting.webp`, `xot-admin-*.png`)
con indice `screenshots.json`. **Non riverificati in questa passata**
(429): prima del push, controllare che i file esistano, che mostrino
l'interfaccia attuale e che non contengano dati reali; ricatturare
solo ciò che è cambiato, aggiornando l'indice.
