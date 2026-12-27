# domain-26

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-sicurezza.md`

---
title: "Lang · Sicurezza"
type: reference
qmd: "Lang Sicurezza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Lang · Sicurezza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [html2pdf security: puntatore](#security-dec9d5b1ab) · `html2pdf/security.md`
- [Troubleshooting definitivo permessi file_put_contents su lang_service.php](#resolution-permissions-lang-service-af97494d68) · `resolution-permissions-lang-service.md`

<a id="security-dec9d5b1ab"></a>

## html2pdf security: puntatore

Fonte `html2pdf/security.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "security"
issues: []
discussions: []
title: "html2pdf security: puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/html2pdf/security.md"
status: draft
~~~

</details>

# Html2Pdf: security

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [security.md](../../../../Media/docs/wiki/reference/raccolta-sicurezza.md#security-dec9d5b1ab)


<a id="resolution-permissions-lang-service-af97494d68"></a>

## Troubleshooting definitivo permessi file_put_contents su lang_service.php

Fonte `resolution-permissions-lang-service.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Troubleshooting definitivo permessi file_put_contents su lang_service.php"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: resolution-permessi-lang-service.md
~~~

</details>

# Troubleshooting definitivo permessi file_put_contents su lang_service.php

## Sintesi della soluzione robusta

1. **Ownership ricorsivo**
   - Tutti i file e le sottodirectory di `Modules/Lang/lang` devono essere di proprietà `www-data:www-data`.
   - Comando:
     ```bash
     sudo chown -R www-data:www-data Modules/Lang/lang
     ```
2. **Permessi sicuri e coerenti**
   - Tutte le directory: `ug+rwx,o+rx` (775)
   - Tutti i file: `ug+rw,o+r-w` (664)
   - Comando:
     ```bash
     sudo find Modules/Lang/lang -type d -exec chmod 775 {} +
     sudo find Modules/Lang/lang -type f -exec chmod 664 {} +
     ```
3. **Motivazione**
   - Garantisce che Apache/PHP (utente www-data) possa sempre leggere/scrivere file lingua.
   - Evita rischi di sicurezza legati a permessi troppo aperti (no 777).
   - Soluzione idempotente: può essere rilanciata senza effetti collaterali.

## Script di manutenzione automatica
Salva come `fix_lang_permissions.sh` e lancia con sudo:
```bash
#!/bin/bash
sudo chown -R www-data:www-data Modules/Lang/lang
sudo find Modules/Lang/lang -type d -exec chmod 775 {} +
sudo find Modules/Lang/lang -type f -exec chmod 664 {} +
echo "Permessi corretti su Modules/Lang/lang."
```

## Troubleshooting
- Se l’errore persiste, verificare che non ci siano ACL o mount di filesystem con restrizioni particolari.
- Verificare che SELinux/AppArmor non blocchino la scrittura.
- Log Apache/PHP possono fornire dettagli aggiuntivi.

## Collegamento rapido
Questa guida risolve in modo definitivo ogni errore di permessi su file lingua generati da script o runtime PHP.

---

**Ultimo aggiornamento: maggio 2025 – Windsurf/Laraxot standard**

[Link diretto dalla root docs](../../../docs/lang_service_permessi.md)
**Ultimo aggiornamento: maggio 2025 – Windsurf/Laraxot standard**

[Link diretto dalla root docs](../../../../docs/lang_service_permessi.md)
**Ultimo aggiornamento: maggio 2025 – Windsurf/Laraxot standard**

[Link diretto dalla root docs](../../../../docs/lang_service_permessi.md)
