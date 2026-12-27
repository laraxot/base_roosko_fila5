# Contribuire a Roosko

Le regole complete stanno nel second brain del progetto: `docs/wiki/` (parti da `docs/wiki/index.md`).

## In breve

- **Branch:** si lavora solo su `dev`. Niente branch di lavoro né pull request; si va solo avanti, senza riscrivere la storia.
- **Issue:** ogni lavoro ha la sua issue, con l'avanzamento in percentuale; ogni commit la cita (`Refs #N`).
- **Moduli:** il codice dei moduli si corregge nel repo del modulo (`laraxot/module_<nome>_fila5`), poi si riallinea il base.
- **Test:** stanno nella cartella `tests` del modulo, mai in `laravel/tests/`.
- **Controlli:** prima di ogni commit devono passare:
  - PHPStan a zero su `Modules`, senza ignore né baseline;
  - Pest;
  - PHPMD e PHPInsights (`laravel/tools/`).
- **Conflitti git:** si risolvono a mano, capendo cosa fanno entrambi i lati, mai con uno script.
- **Git hook:** niente. I controlli automatici sono in GitHub Actions (`.github/workflows/tests.yml`).
- **Documenti:** nei nomi dei file `.md` e delle cartelle non vanno date; le date stanno nel frontmatter.
- **Sicurezza:** i problemi si segnalano come indicato in `SECURITY.md`, non in una issue pubblica.
