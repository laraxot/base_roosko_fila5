---
title: "Il .gitignore del base nascondeva file versionati nei moduli"
type: memory
created: 2026-12-26
updated: 2026-12-26
qmd: "gitignore base nasconde file modulo tenant tests trait unused verde locale rosso ci check-ignore"
---

# Il `.gitignore` del base nascondeva file dei moduli

## Cosa è successo

In CI PHPStan segnalava `trait.unused` su `Tenant\Models\Traits\BelongsToTenant`, mentre in locale era verde. L'unico uso del trait è la sonda `Tenant/tests/Fixtures/Traits/BelongsToTenantProbe.php`. Una riga del `.gitignore` del base, presente dal primo commit, escludeva tutta `laravel/Modules/Tenant/tests/`: la cartella esisteva in locale ma non nel repo (base #31).

## Cosa si è fatto

Riga tolta, test di Tenant versionati. La suite di Tenant non era mai girata nel base e in questo ambiente aveva 122 fallimenti: la sistemazione è in laraxot/module_tenant_fila5#59.

## Ancora aperto

Altri file versionati nei repo dei moduli sono ignorati nel base. Quasi tutti sono esclusi dal `.gitignore` del modulo stesso:
- `graphify-out/` (circa 250 file);
- Notify `.github/discussions-queue/` (circa 220);
- `docs/scripts` di Geo;
- `*.code-workspace`;
- `resources/lang` di UI e Activity.

Vanno tolti dall'indice dei repo dei moduli, non riaggiunti nel base.

## Come controllare

```bash
git -C ../module_<m>_fila5 ls-files | sed "s|^|laravel/Modules/<M>/|" | git check-ignore --no-index -v --stdin
```
