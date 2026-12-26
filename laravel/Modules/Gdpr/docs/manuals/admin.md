# Gdpr — manuale admin

Scopo: dimostrare in ogni momento chi ha consentito a cosa e quando.

Accesso: pannello Filament `gdpr/admin` con account abilitato dalla
base ospitante (ruoli e permessi li decide la base con User; il
modulo non definisce ruoli propri).

## Operazioni (risorse reali in `app/Filament/Resources`)

1. Dashboard: stato generale del modulo.
2. Consensi (`ConsentResource`): elenco, creazione e dettaglio dei
   consensi raccolti; verifica utente, finalità e data.
3. Trattamenti (`TreatmentResource`): finalità di trattamento
   dichiarate; creane una prima di raccogliere consensi su di essa.
4. Profili (`ProfileResource`): profili privacy degli utenti.
5. Eventi (`EventResource`): eventi di consenso, la prova storica.
6. Impostazioni (`SettingPage`) e EditProfile per il proprio profilo.

## Cosa non puoi fare

Cancellare fisicamente un account dal pannello (il flusso è
soft-delete dal percorso utente), riscrivere la prova storica degli
eventi. I testi legali delle informative non si improvvisano qui:
restano responsabilità del titolare/DPO.

## Errori frequenti

Consenso senza trattamento collegato; testi del banner non aggiornati
dopo una nuova finalità (`lang/it/texts.php`,
`inject_cookie_banner.php`).

## Screenshot

Reali (manifesto `screenshots.json`, 2026-12-01):
`assets/gdpr-dashboard.webp`, `gdpr-consents-list.webp`,
`gdpr-consents-create.webp`, `gdpr-treatments-list.webp`,
`gdpr-profiles-list.webp`, `gdpr-events-list.webp`,
`gdpr-setting.webp`. Da catturare: dettaglio singolo consenso con
prova, come da tabella in [README.md](README.md).
