# domain-05

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/staging-url-gestori-e-cookie-di-sessione.md`

---
title: "Staging: URL Dedicato Ai Gestori E Cookie Di Sessione Non Condiviso"
type: note
tags: [staging, sicurezza, sessione, m09]
created: 2026-12-20
updated: 2026-12-20
qmd: "Staging URL Dedicato Gestori Cookie Sessione"
issues: [396]
discussions: []
---

# Staging: URL dedicato ai gestori e cookie di sessione non condiviso

Issue: quaeris-tv/base_quaeris_fila5#396 (M09, Norme Tecniche artt. 6, 8.1 i).
Estende [ADR 0058](decisions-02.md)
e il comando `php artisan xot:staging:check`.

## Il buco

Due criteri della issue restavano senza nessun controllo nel codice:

- **URL dedicato per i gestori.** `xot:staging:check` confrontava `APP_URL`
  solo con `STAGING_PRODUCTION_HOSTS`, che elenca gli host dei **database**
  di produzione. Uno staging con `APP_URL` uguale all'indirizzo applicativo di
  produzione (quello che i gestori aprono ogni giorno) usciva verde, perche'
  nessuno aveva dichiarato quale fosse l'indirizzo di produzione.
- **Controlli di accesso distinti.** `SESSION_DOMAIN` non era letto. Con un
  dominio padre (`.ente.it`, oppure `ente.it` quando lo staging e'
  `staging.ente.it`) il browser manda il cookie di sessione dello staging anche
  ai sottodomini fratelli, produzione compresa, e riceve quello di produzione:
  una sessione aperta su un ambiente arriva all'altro. Gli accessi non sono
  distinti se il cookie che li porta e' condiviso.

## La regola

`xot:staging:check` (con `APP_ENV=staging`) esce 1 anche quando:

1. `STAGING_PRODUCTION_APP_HOSTS` e' vuoto: senza l'elenco degli host
   applicativi di produzione non si prova che l'URL dei gestori sia dedicato
   (fail-closed, come gli altri due elenchi);
2. l'elenco contiene un placeholder `__...__` o un wildcard;
3. l'host di `APP_URL` coincide con un host applicativo di produzione (stessa
   normalizzazione degli host database: maiuscole, punto finale, porta);
4. l'host di `APP_URL` e' un dominio padre di un host di produzione
   (staging `ente.it`, produzione `app.ente.it`): i cookie impostati dallo
   staging per il proprio dominio arrivano alla produzione;
5. `SESSION_DOMAIN` e' dichiarato e non e' l'host stesso di `APP_URL`
   (anche col punto iniziale): un dominio padre condivide il cookie con altri
   sottodomini, un dominio diverso e' una configurazione che non regge;
6. `SESSION_DOMAIN`, anche uguale all'host di staging, copre un host di
   produzione (produzione `app.staging.ente.it` sotto `.staging.ente.it`);
7. `SESSION_DOMAIN` e' un placeholder non sostituito;
8. l'host di `APP_URL` e' un **sottodominio** di un host applicativo di
   produzione (produzione `quaeris.ente.it`, staging
   `staging.quaeris.ente.it`). E' il verso opposto del punto 4: un browser
   lascia che un sottodominio imposti cookie per il dominio padre, quindi lo
   staging (o chi lo compromette) puo' piantare un cookie di sessione sulla
   produzione (*cookie tossing*, fissazione di sessione), e riceve ogni cookie
   che la produzione dichiara sul proprio dominio. Lo staging va su un nome
   fratello (`staging.ente.it` accanto a `quaeris.ente.it`) o su un dominio
   separato. Aggiunto il 20/12/2026 (claude-swarm-F).

`SESSION_DOMAIN` vuoto (default Laravel) significa cookie legato al solo host
di staging: e' la configurazione raccomandata e passa.

## Cosa non prova

E' sempre un controllo sulla **configurazione dichiarata**. Non prova che il
DNS dello staging esista, che l'URL sia raggiungibile solo dai gestori, ne'
come i gestori entrano (utenti reali via SSO o account di collaudo dedicati:
decisione MS09-D01 aperta, **Chi:** responsabile tecnico Quaeris e
Viveracqua). L'indirizzo di produzione non e' nel repository: lo compila chi
amministra l'hosting in `STAGING_PRODUCTION_APP_HOSTS`, mai inventato qui.

## Dove sta

- `laravel/config/staging.php`: chiave `production_app_hosts`;
- `laravel/.env.staging.example`: `STAGING_PRODUCTION_APP_HOSTS`, `SESSION_DOMAIN`;
- `Modules\Xot\Actions\Staging\GetStagingViolationsByEnvironmentAction`:
  parametri `sessionDomain` e `productionAppHosts` (null = non passati da un
  chiamante diretto, il comando li passa sempre);
- test: `Modules/Xot/tests/Unit/Actions/Staging/StagingAccessBoundaryTest.php`.


---

## Fonte: `docs/standards/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

# Standard di Codice

Questa cartella contiene gli standard di codice e le convenzioni utilizzate nel progetto.

## File Contenuti

- `coding-standards.md` - Standard di codice generali
- `phpstan-rules.md` - Regole PHPStan specifiche
- `testing-standards.md` - Standard per i test

## Note

Questi standard si applicano a tutti i moduli del progetto e devono essere seguiti per mantenere la coerenza del codice.

## Collegamenti tra versioni di README.md

* [README.md](docs/laravel-app/phpstan/README.md)
* [README.md](docs/laravel-app/README.md)
* [README.md](docs/moduli/struttura/README.md)
* [README.md](docs/moduli/README.md)
* [README.md](docs/moduli/manutenzione/README.md)
* [README.md](docs/moduli/core/README.md)
* [README.md](docs/moduli/installati/README.md)
* [README.md](docs/moduli/comandi/README.md)
* [README.md](docs/phpstan/README.md)
* [README.md](docs/README.md)
* [README.md](docs/module-links/README.md)
* [README.md](docs/troubleshooting/git-conflicts/README.md)
* [README.md](docs/tecnico/laraxot/README.md)
* [README.md](docs/modules/README.md)
* [README.md](docs/conventions/README.md)
* [README.md](docs/amministrazione/backup/README.md)
* [README.md](docs/amministrazione/monitoraggio/README.md)
* [README.md](docs/amministrazione/deployment/README.md)
* [README.md](docs/translations/README.md)
* [README.md](docs/roadmap/README.md)
* [README.md](docs/ide/cursor/README.md)
* [README.md](docs/implementazione/api/README.md)
* [README.md](docs/implementazione/testing/README.md)
* [README.md](docs/implementazione/pazienti/README.md)
* [README.md](docs/implementazione/ui/README.md)
* [README.md](docs/implementazione/dental/README.md)
* [README.md](docs/implementazione/core/README.md)
* [README.md](docs/implementazione/reporting/README.md)
* [README.md](docs/implementazione/isee/README.md)
* [README.md](docs/it/README.md)
* [README.md](laravel/vendor/mockery/mockery/docs/README.md)
* [README.md](../../../reporting/docs/README.md)
* [README.md](../../../gdpr/docs/phpstan/README.md)
* [README.md](../../../notify/docs/phpstan/README.md)
* [README.md](../../../xot/docs/filament/README.md)
* [README.md](../../../xot/docs/phpstan/README.md)
* [README.md](../../../xot/docs/exceptions/README.md)
* [README.md](domain-07.md#readme-c3185c252e)
* [README.md](../../../xot/docs/conventions/README.md)
* [README.md](../../../xot/docs/development/README.md)
* [README.md](../../../dental/docs/README.md)
* [README.md](../../../user/docs/phpstan/README.md)
* [README.md](../../../ui/docs/phpstan/README.md)
* [README.md](../../../ui/docs/themes/README.md)
* [README.md](../../../ui/docs/components/README.md)
* [README.md](../../../lang/docs/phpstan/README.md)
* [README.md](../../../job/docs/phpstan/README.md)
* [README.md](../../../media/docs/phpstan/README.md)
* [README.md](../../../tenant/docs/phpstan/README.md)
* [README.md](../../../activity/docs/phpstan/README.md)
* [README.md](../../../patient/docs/README.md)
* [README.md](../../../patient/docs/standards/README.md)
* [README.md](../../../patient/docs/value-objects/README.md)
* [README.md](../../../Cms/docs/blocks/README.md)
* [README.md](../../../Cms/docs/README.md)
* [README.md](../../../Cms/docs/standards/README.md)
* [README.md](../../../Cms/docs/content/README.md)
* [README.md](../../../Cms/docs/frontoffice/README.md)
* [README.md](../../../Cms/docs/components/README.md)
* [README.md](../../../../themes/two/docs/README.md)
* [README.md](../../../../themes/one/docs/README.md)

# Standard Xot: Ereditarietà dei Modelli

## Gestione campi e Single Table Inheritance (STI)

> **Nota importante:**
> Con Single Table Inheritance (STI), **tutti i campi usati dai modelli specializzati devono essere presenti nella tabella base** (`users`).
> Se aggiungi un campo (es. `certifications`), aggiorna la migration della tabella `users` e documenta la modifica.
> Esempio di errore tipico: `Unknown column 'certifications' in 'field list'`.

## Collegamenti
- [Modello Doctor (Patient)](../../../patient/docs/models/doctor.md)
- [Gestione campi e migrazioni con STI (README Patient)](../../../patient/docs/README.md)
- [DoctorResource: Step Informazioni Personali (Patient)](../../../patient/docs/filament/resources/doctor-resource.md)
- [Struttura progetto e STI (Patient)](../../../patient/docs/architecture/struttura-progetto.md)
- [Migrazioni e database (Patient)](../../../patient/docs/database/migrations.md)

## Regola generale

- I modelli specializzati (es. Doctor, Patient, ecc.) **devono** estendere il modello User del proprio modulo, **mai** Model o BaseModel direttamente.
- Devono usare sempre il trait `\Parental\HasParent` per il corretto funzionamento dello STI (Single Table Inheritance) con tighten/parental.
- Tutta la logica comune va nel modello User, mentre i modelli specializzati contengono solo le specificità.

**Esempio corretto:**
```php
namespace Modules\Patient\Models;

use Parental\HasParent;

class Doctor extends User
{
    use HasParent;
    // ...
}
```

## Moduli che applicano questa regola
// Aggiungere qui altri moduli se necessario


---

## Fonte: `docs/templates/richiesta-staging-dedicato.md`

---
title: "Richiesta formale: ambiente staging dedicato"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/75
status: external-blocked
date: 2026-12-11
requirements:
  - REQ-37
  - REQ-38
---

# Richiesta formale: Ambiente Staging Dedicato

Da inviare al provider di hosting / responsabile infrastruttura.

## Oggetto

Provisioning ambiente staging dedicato per piattaforma Quaeris (REQ-37, REQ-38 capitolato Viveracqua).

## Richiesta

Si richiede la creazione di un ambiente staging **separato** dalla produzione con:

1. **Host database separato** (non stesso server): `db-staging` vs `db-prod`
2. **Tre database dedicati** con nomi `*_staging`:
   - `quaeris_data_staging` (dati applicativi: customer, survey, contatti, risposte)
   - `quaeris_users_staging` (utenti, ruoli, permessi, tenant)
   - `quaeris_survey_staging` (LimeSurvey: sondaggi, domande, risposte)
3. **Account database con privilegi minimi**:
   - `GRANT ALL ON quaeris_*_staging.* TO 'quaeris_staging'@'%';`
   - **NESSUN** privilegio su database produzione
4. **File ambiente**: `.env.staging` (non tracciato in git) con:
   - `APP_ENV=staging`
   - `DB_HOST=db-staging`
   - `DB_DATABASE=quaeris_data_staging`
   - `DB_DATABASE_USERS=quaeris_users_staging`
   - `DB_DATABASE_SURVEY=quaeris_survey_staging`
   - `DB_USERNAME=quaeris_staging`
   - `DB_PASSWORD=<generata>`

## Motivazione

- REQ-37: "ambiente di staging/test logicamente separato dalla produzione per configurazione, integrazione e collaudo"
- REQ-38: "niente dati personali reali in sviluppo e test, salvo autorizzazione del gestore"
- Incidente 2026-10-20: test ha ricreato `quaeris_data_test` su server condiviso
- CI attuale usa MySQL effimero nel job — non è staging persistente per integrazione end-to-end

## Verifiche post-provisioning

1. Connessione da rete staging: `php artisan migrate --env=staging` OK
2. Seeder sintetico: `php artisan db:seed --env=staging` → dati @example.com, no PII reali
3. Test no-real-email: `vendor/bin/pest Modules/Quaeris/tests/Feature/Gara/TestDataHasNoRealEmailsTest.php` passa
4. Accesso negato a DB produzione dall'account staging

## Contatto

Responsabile piattaforma Quaeris — canale operativo dedicato.


---

## Fonte: `docs/theme-assets-workflow.md`

---
title: "Theme Assets Workflow - CSS/JS Frontend"
type: note
status: active
updated: 2026-11-18
tags: [docs, xot, assets, themes, symlink, deploy]
qmd: "theme assets workflow css js frontend build xot symlink public_html themes npm run copy obsoleto theme-link module-link"
related:
  - ../app/Console/Commands/ThemeLinkCommand.php
  - ../app/Console/Commands/ModuleLinkCommand.php
---
# Asset dei temi: build nel tema, servizio per symlink

**Regola:** CSS e JS del front office si modificano nella cartella del tema (`laravel/Themes/<Tema>/resources`), si
compilano lì, e il risultato va in `laravel/Themes/<Tema>/public`. Nessuna copia verso la document root:
**`npm run copy` non esiste più e non va usato** — copiare i file in `public_html/` romperebbe il symlink e
lascerebbe asset vecchi.

## Struttura

```
base_quaeris_fila5/
├── laravel/Themes/<Tema>/
│   ├── resources/      sorgenti CSS/JS
│   └── public/         asset compilati da Vite (outDir)
└── public_html/        DOCUMENT ROOT — non va mai cancellata
    ├── themes/<Tema>  -> ../../laravel/Themes/<Tema>/public   (symlink relativo)
    └── assets/xot     -> ../../laravel/Modules/Xot/public     (symlink relativo)
```

## Come arrivano al browser

```
public_html/themes/<Tema>   ->   ../../laravel/Themes/<Tema>/public      (symlink relativo)
public_html/assets/<modulo> ->   ../../laravel/Modules/<Modulo>/public   (symlink relativo)
```

## ⚠️ NON Fare Mai
❌ **NON modificare** `/public/css/` o `/public/js/` direttamente
❌ **NON usare** `npm run build` dalla root Laravel
niente `npm run copy`: `public_html/themes/<Tema>` è un symlink a `../../laravel/Themes/<Tema>/public`

## ✅ Processo Corretto
1. **Modifica sorgenti** in `/Themes/[Theme]/resources/`
2. **Build assets** con `npm run build` dalla cartella tema
3. niente `npm run copy`: `public_html/themes/<Tema>` è un symlink a `../../laravel/Themes/<Tema>/public`
4. **Verifica risultato** nel browser
- `@vite([...], 'themes/<Tema>')` legge `public_html/themes/<Tema>/manifest.json`, cioè il manifest del tema.
- `public_html` è la document root: non si cancella né si svuota mai.
- I symlink sono **relativi** (restano validi se il progetto cambia percorso) e si creano una volta per
  installazione, in due modi:
  - `deploy.sh` (funzione `link_public_asset`), in modo idempotente. Se al posto del link c'è una cartella
    vera (vecchia copia o vecchia build), lo script la sposta fuori dalla document root in
    `$DEPLOY_ASSETS_BACKUP_DIR` (non la cancella) e la sostituisce con il link.
  - i comandi artisan `php artisan xot:theme-link` e `php artisan xot:module-link` (con `--dry-run` per
    provare). Davanti a una cartella vera o a un link che punta altrove avvisano e la saltano: per
    sostituirla serve `--force`, dopo averne controllato il contenuto. Sorgenti:
    `app/Console/Commands/ThemeLinkCommand.php`, `app/Console/Commands/ModuleLinkCommand.php`.
    I comandi aggiungono anche il nome del link al `.gitignore` della cartella del docroot: il link non si
    committa, lo crea ogni installazione.

**Perché un symlink e non `npm run copy`:**

- **Una sola copia degli asset.** L'output della build è versionato nel repository del tema (`Themes/<Tema>/public`),
  quindi ciò che si committa è ciò che si serve. Con la copia, `public_html` andava fuori sincronia appena qualcuno
  dimenticava il comando.
- **Niente passo manuale nel deploy.** Basta il `git pull` del tema.
- **Il web server vede solo `public`.** I sorgenti del tema (`resources`, `node_modules`, script) restano fuori dalla
  document root.

## Lavorare su un tema

```bash
cd laravel/Themes/<Tema>
npm install      # prima volta
npm run dev      # sviluppo con hot reload
npm run build    # produzione: scrive in ./public (servito dal symlink)
```

Vale per ogni tema: si lavora sempre dalla cartella del tema, mai dalla root Laravel.

## package.json e vite.config.js del tema

```json
{
  "scripts": {
    "dev": "vite",
    "build": "vite build",
    "watch": "vite build --watch"
  }
}
```

```javascript
export default defineConfig({
  build: {
    outDir: 'public'
  }
});
```

Lo script `copy` è stato tolto da `package.json` dei temi: non serve più.

## Non fare

- Non modificare a mano i file compilati in `Themes/<Tema>/public` o in `public_html/`.
- Non lanciare `npm run build` dalla root Laravel per gli asset di un tema.
- Non sostituire i symlink di `public_html/` con copie dei file, e non cancellare `public_html/`.
- Non aggiungere uno script `copy` al `package.json` del tema.

## Asset dei moduli: stessa regola

Ogni modulo che espone file al browser li tiene in `Modules/<Modulo>/public`, versionata nel repository del modulo:
ad esempio Geo (build Vite, `outDir: './public'`), Xot (css del pannello), un modulo di dominio con le sue icone
(`public/svg` -> `../resources/svg`).

- `deploy.sh` e `xot:module-link` creano un link per ogni `Modules/*/public`. Il nome è in minuscolo perché gli URL
  lo sono (`/assets/geo/...`), e così resta uguale al namespace usato da `AssetAction`
  (`xot::css/x.css` -> `/assets/xot/css/x.css`).
- `public_html/assets/.gitignore` elenca `<modulo>/` (e la stessa voce senza barra, perché git vede un symlink come un
  file): il repository radice non versiona i link, che sono un prodotto del deploy, né il loro contenuto, che
  appartiene al modulo. Il test `Modules/Xot/tests/Unit/Deploy/ModulePublicAssetsLinksTest.php` fallisce se un modulo
  con `public/` manca dall'elenco.
- `AssetAction` cerca prima in `Modules/<Modulo>/public` e restituisce l'URL sotto `/assets/<modulo>` senza copiare;
  la copia da `resources/` resta solo come ripiego per i moduli non ancora migrati.
- Una cartella vera trovata al posto del link (vecchia copia o vecchia build) viene spostata da `deploy.sh` fuori dalla
  document root, in `$DEPLOY_ASSETS_BACKUP_DIR` (default sotto `$HOME`, vedi l'intestazione di `deploy.sh`), e
  sostituita dal link. `public_html` non si tocca.

Modulo nuovo con asset pubblici: crea `Modules/<Modulo>/public`, aggiungi `<modulo>/` e `<modulo>` a
`public_html/assets/.gitignore`, esegui `deploy.sh` o `php artisan xot:module-link` (o il `ln -s` a mano in sviluppo).

## Problemi comuni

| Sintomo | Causa | Cosa fare |
| --- | --- | --- |
| `ViteManifestNotFoundException` per `themes/<Tema>` | Manca il symlink o la build del tema | Controlla `ls -la public_html/themes/`; esegui `deploy.sh` o `php artisan xot:theme-link`; `npm run build` nel tema |
| Modifiche non visibili dopo la build | `public_html/themes/<Tema>` è una cartella vera (copia vecchia) o il link è rotto | `ls -la public_html/themes`: se è una cartella normale, rinominala e ricrea il link con `xot:theme-link` (o `--force`); svuota la cache del browser (Ctrl+F5) |
| CSS vecchio dopo una modifica | Build del tema non eseguita o non committata | `npm run build` nel tema e commit di `public/` |
| Icone di un modulo mancanti (`/assets/<modulo>/svg/*.svg`) | Manca `public_html/assets/<modulo>` | Lo crea `deploy.sh` o `php artisan xot:module-link` (link a `Modules/<Modulo>/public`) |
| Campo mappa assente nei pannelli (`assets/geo/manifest.json`) | Manca `public_html/assets/geo` o la build Geo non è committata | `deploy.sh` o `xot:module-link`; in sviluppo `cd Modules/Geo && ../../node_modules/.bin/vite build` e commit di `public/` |
| Errori di build | Dipendenze o ambiente | `npm install` nella cartella del tema; verificare versioni di Node/npm; controllare la sintassi Sass/JS, `build.outDir` in `vite.config.js` (deve essere `public`) e le dipendenze in `package.json` |


---

## Fonte: `docs/traits/relation-x.md`

---
title: "RelationX: belongsToManyX, morphToManyX, tableMorphMany"
type: reference
status: active
module: Xot
qmd: "RelationX belongsToManyX morphToManyX tableMorphMany pivot cross-database guessPivot many-to-many"
updated: 2026-12-09
---

# RelationX (`Modules\Xot\Models\Traits\RelationX`)

Trait gia' incluso in `XotBaseModel`: ogni modello del progetto lo eredita (vedi [models.md](domain-04.md)).

## Regola

**Per le many-to-many non si usa `$this->belongsToMany()`: si usa `$this->belongsToManyX()`** (per le polimorfiche `morphToManyX()`).
Il metodo sceglie la classe pivot, la tabella (anche su un altro database) e i campi pivot al posto dello sviluppatore, cosi' ogni modulo si comporta allo stesso modo.

```php
public function tags(): BelongsToMany
{
    return $this->belongsToManyX(Tag::class);                    // pivot dedotto dai nomi dei due modelli
}
```

## Metodi

| Metodo | Cosa fa |
|---|---|
| `belongsToManyX(string $related, ?string $_table = null, ..., ?string $pivotClass = null)` | chiama `belongsToMany` con tabella qualificata, `->using($pivot::class)`, `->withPivot(<fillable del pivot>)`, `->withTimestamps()`. Pivot = `$pivotClass` (per i nomi fuori convenzione, es. `*Pivot`) oppure dedotto. I parametri chiave sono passati tali e quali. |
| `morphToManyX(string $related, string $name, ..., ?string $pivotClass = null)` | come sopra per `morphToMany`; la classe pivot e' `$pivotClass` oppure `<Related>Morph` per convenzione. |
| `tableMorphMany(string $related, string $typeColumn = 'tbl', string $idColumn = 'id_tbl')` | `hasMany` filtrato sul nome della tabella del padre (`where tbl = $this->getTable()`): il padre sta in una tabella condivisa (es. log) e le righe sono riconosciute da due colonne. Non e' un morph di Laravel: non usa il morph map, quindi non dipende dal morph class del tenant. |
| `guessPivot()`, `guessMorphPivot()`, `guessPivotFullClass()` | risoluzione della classe pivot, pubblici per i test e per i casi speciali. |

## Come si trova il pivot

1. Nome pivot = nomi base dei due modelli in ordine alfabetico, concatenati (`Event` + `Performer` = `EventPerformer`); per i morph = `<Related>Morph`.
2. Si cerca la classe nel namespace del modello padre, poi in quello del correlato, poi risalendo ai parent del padre (se un parent finisce per `Morph` si usa il suo namespace).
3. La classe pivot **deve esistere** (estende `XotBasePivot` o `XotBaseMorphPivot`); `Assert` fallisce se il risultato non e' un `Pivot`/`MorphPivot`.
4. Il secondo argomento `$_table` esiste per compatibilita' con la firma di Laravel: la tabella viene sempre dal pivot (`$pivot->getTable()`).

## Nome della relazione

Laravel deduce il nome dal backtrace saltando solo `belongsToMany`/`morphToMany`: senza correzione ogni relazione
si chiamava `belongsToManyX`. `relationXCaller()` usa il metodo del modello (`ratings`, `projects`…), salvo `$relation` esplicito.

## Perche' sempre X (ADR 0052)

Una sola forma: pivot come fonte di tabella e campi, timestamp, cross-database. Le chiamate a mano divergevano
(ICL: una senza timestamp, una con meno campi pivot).

## Cross-database

Se pivot, modello padre e correlato non stanno nello stesso database, la tabella diventa `database.tabella`. Con SQLite (test) la tabella resta invariata,
perche' SQLite non supporta la sintassi `database.table`.

## Guardie

- `tests/Unit/Models/Traits/TableMorphManyTest.php` (filtro su `tbl`, colonne personalizzate).
- `tests/Unit/XotRelationManageStatesCoverageTest.php` usa `belongsToManyX`.
- `tests/Unit/Models/Traits/ManyToManyOnlyViaRelationXTest.php`: nessuna `->belongsToMany(`, `->morphToMany(`, `->morphedByMany(` in `Modules/*/app` fuori da RelationX (ADR [0052](decisions-02.md)).


---

## Fonte: `docs/widgets/deprecated-resource-widget.md`

---
title: "DeprecatedResourceWidget: avviso 'deprecato, utilizzare …' in testa a un elenco"
module: Xot
type: reference
qmd: "DeprecatedResourceWidget widget deprecato utilizzare risorsa sostitutiva pulsante getHeaderWidgets scheda_criteri ratings Locked"
related:
  - ../../../Progressioni/docs/adr/0015-pesi-per-criterio-e-gruppo-posizioni.md
---

# DeprecatedResourceWidget

Avviso in testa a una pagina elenco i cui dati restano solo come storico: "Deprecato: utilizzare <risorsa>" e
pulsante "Vai a <risorsa>".

```php
protected function getHeaderWidgets(): array
{
    return [
        DeprecatedResourceWidget::make([
            'replacementResource' => RatingResource::class,
        ]),
    ];
}
```

* Va nella **pagina** elenco (`getHeaderWidgets()` e' un metodo di Page, non di Resource).
* `replacementResource` e' `#[Locked]`: il client non puo' cambiare la destinazione.
* View per convenzione `xot::filament.widgets.deprecated-resource`; testi in `xot::deprecated_resource_widget`.
* Uso: `Progressioni\...\SchedaCriteriResource\Pages\ListSchedaCriteris` (→ Ratings).
* Test: `Xot/tests/Unit/Filament/DeprecatedResourceWidgetTest.php`.


---

## Fonte: `docs/wiki/AGENTS.md`

---
title: "Istruzioni Agenti Per Le Wiki Di Moduli E Temi"
type: rule
tags: [agents, llm-wiki, documentation]
created: 2026-04-15
updated: 2026-12-16
qmd: "istruzioni agenti wiki moduli temi ingest query lint"
issues: [179]
discussions: []
---

# Wiki di moduli e temi: istruzioni per gli agenti

Fonte unica per `docs/wiki/` (e `docs/llm-wiki/`, dove esiste) di ogni modulo e tema: gli
`AGENTS.md` delle singole wiki rimandano qui. Segue il pattern *LLM Wiki* di Karpathy.

## Cartelle

- `docs/raw/`: fonti grezze, sola lettura. Non si modificano e non si cancellano.
- `docs/wiki/`: pagine scritte dagli agenti; `index.md` è il catalogo, `log.md` registra gli ingest.
- `_archive/` e `_templates/` dentro la wiki, dove esistono, restano intatte.
- Le story non stanno nella wiki ma in `docs/stories/` ([ADR 0059](decisions-02.md)).

## Regole

- Un concetto, una pagina: prima di crearne una, cerca quella esistente.
- Ciò che riguarda un solo modulo o tema sta nella sua wiki. Ciò che è trasversale sta in
  [docs/](../../../../../docs/index.md), alla radice del repository, e dal modulo si linka.
- Se una fonte nuova contraddice una pagina non sovrascrivere: annota la contraddizione
  nella pagina (sezione «Contraddizioni») e chiedi.
- Ogni pagina ha almeno un link uscente che apre un file esistente.
- Nomi dei file e frontmatter:
  [convenzione dei file markdown](../../../../../docs/rules/convenzione-file-md-rule.md)
  (`title`, `created`, `updated` obbligatori, verificati in CI).
- Un ingest, un commit: `docs: {azione} {descrizione}`, con la issue GitHub nell'oggetto.

## Workflow

- **Ingest**: leggi la fonte in `raw/`, estrai concetti ed entità, crea o aggiorna le pagine,
  aggiorna `index.md` e `log.md`.
- **Query**: parti da `index.md`, leggi le pagine pertinenti, rispondi citandole.
- **Lint**: cerca contraddizioni, pagine orfane, affermazioni scadute e link rotti; riporta i
  percorsi.


---

## Fonte: `docs/wiki/best-practices/readme.md`

---
qmd: "readme"
issues: []
discussions: []
title: "Readme"
type: reference
tags: [wiki, no-frontmatter-fix]
created: 2026-08-24
updated: 2026-08-24
---

# Best Practices

## Laraxot Framework Standards

### Models
- ALWAYS extend module's BaseModel
- NEVER extend Eloquent\Model directly
- Use `declare(strict_types=1);` in all files
- Implement `casts()` method, not `$casts` property

### Filament Resources
- ALWAYS extend XotBaseResource
- NEVER use `->label()` method
- Return associative arrays from `getFormSchema()`
- Use enum classes instead of hardcoded options

### Migrations
- Use anonymous classes extending XotBaseMigration
- NEVER implement `down()` method
- Always check existence with `hasTable()` and `hasColumn()`
- Copy original migration with new timestamp for column additions

### Translations
- Use expanded structure ALWAYS
- NEVER remove existing keys
- Maintain consistency across all languages (IT/EN/DE)
- Use snake_case for all keys

## Code Quality
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- Complete PHPDoc annotations
- Use Safe library for unsafe functions
- Follow PSR-12 coding standards

## Documentation
- All files in docs/ must be lowercase (except README.md)
- Create bidirectional links between related documents
- Update both module and root documentation
- Include practical examples in all guides

---

<!-- Merged from readme.md, which collided with this file on case-insensitive filesystems. -->

<!-- Merged from README.md, which collided with this file on case-insensitive filesystems. -->

---
module: theme
topic: readme
canonical: ../../../../Themes/docs/shared-components/README-Modules.md
---

See canonical documentation: ../../../../Themes/docs/shared-components/README-Modules.md


---

## Fonte: `docs/wiki/concepts/index.md`

---
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
---

# Xot Module - concepts Index

## Purpose
Index for Xot module concepts.

## On-Demand Loading

```bash
qmd search "Xot concepts" --limit 5
```

## Asset pubblici (2026-11-12)

- [public-html-symlink-assets.md](domain-05.md): `public_html/assets/<modulo>` e `public_html/themes/<Tema>` sono symlink relativi; `.gitignore` con `<nome>/` tiene il link e ignora le copie

## Moduli & skeleton (2026-07-27)

- [module-theme-root-hygiene.md](./module-theme-root-hygiene.md) — root lowercase, workspace, IDE folders vietate
- [module-providers-dual-registration-mandatory.md](./module-providers-dual-registration-mandatory.md) — **min 2 provider** in `module.json` + `composer.json`
- [module-filament-panel-triad.md](./module-filament-panel-triad.md) — **SSoT** trinità panel
- [module-config-php-religion.md](./module-config-php-religion.md) — **obbligatorio** `Modules/{M}/config/config.php`
- [module-config-icon-svg.md](./module-config-icon-svg.md) — `resources/svg/icon.svg` → `{alias}-icon`
- [module-admin-panel-provider-mandatory.md](./module-admin-panel-provider-mandatory.md) — `AdminPanelProvider` + doppia registrazione
- [module-dashboard-page-mandatory.md](./module-dashboard-page-mandatory.md) — **obbligatorio** `app/Filament/Pages/Dashboard.php`
- [module-providers-dual-registration-mandatory.md](./module-providers-dual-registration-mandatory.md) — `module.json` + `composer.json`
- [module-model-artifact-parity.md](./module-model-artifact-parity.md) — N modelli = N migrate + factory + seeder
- [composer-root-skeleton-modular.md](./composer-root-skeleton-modular.md) — Root Composer minimo
- [module-testcase-xotbase-hierarchy.md](./module-testcase-xotbase-hierarchy.md) — TestCase → XotBaseTestCase

## Migrazioni & Filament

- [migration-foreign-id-for.md](./migration-foreign-id-for.md) — FK via modello
- [xotbase-filament-widget-hierarchy.md](./xotbase-filament-widget-hierarchy.md)
- [no-app-support-queueable-actions.md](./no-app-support-queueable-actions.md) — Actions, non Services

## PHPStan & qualità

- [xotbasemodel-get-class-name.md](./xotbasemodel-get-class-name.md) — sibling model nel namespace leaf (`static::getClassName`)
- [phpstan-trait-probes.md](./phpstan-trait-probes.md) — trait `unused` → probe host
- [trend-action-delegation.md](./trend-action-delegation.md) — Action come confine
- [Ridondanze cross-cutting (hub)](./ridondanze-cross-cutting-codebase.md)

## Composer

- [composer-merge-plugin-modules-only.md](./composer-merge-plugin-modules-only.md) — merge solo moduli, mai temi

## See Also

- [Root Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- Hub temi: [runtime-config-religion-hub](../../../../Themes/docs/shared-components/runtime-config-religion-hub.md)
- Audit: `bash bashscripts/tools/audit-module-config-php.sh`

---
*Updated: 2026-07-27*


---

## Fonte: `docs/wiki/concepts/public-html-symlink-assets.md`

---
title: "Asset di moduli e temi in public_html: symlink, non copie"
type: concept
module: Xot
status: active
created: 2026-11-12
updated: 2026-11-18
tags: [public_html, symlink, assets, temi, moduli, gitignore, deploy, AssetAction]
qmd: "public_html assets modulo symlink gitignore temi themes copia AssetAction deploy"
related:
  - ../../theme-assets-workflow.md
  - ../../console/commands/xot-asset-links.md
  - ../../../../../Themes/Two/docs/wiki/concepts/public-asset-deployment.md
  - ../../../../../../docs/audit/RELEASE.md
---

# Asset di moduli e temi in `public_html`: symlink, non copie

## La regola

`public_html` è la document root e non si cancella. Gli asset di temi e moduli ci arrivano **solo con symlink
relativi**:

| In `public_html` | Comando (da dentro la cartella padre) | Comando artisan |
|---|---|---|
| `themes/<Tema>` | `ln -s ../../laravel/Themes/<Tema>/public <Tema>` | `php artisan xot:theme-link` |
| `assets/<modulo in minuscolo>` | `ln -s ../../laravel/Modules/<Modulo>/public <modulo>` | `php artisan xot:module-link` |

Accanto a ciascuna cartella c'è un `.gitignore` con due righe per nome, come le scrive
`EnsureGitignoreEntriesAction` (usata dai due comandi):

```gitignore
# public_html/assets/.gitignore
geo/
geo
# ... due righe per ogni modulo
```

## Perché

- **Una sola copia.** Il file sta nel modulo (o nel tema) e solo lì. Prima si copiava (`npm run copy`,
  `vendor:publish`, `AssetAction`) e le copie si disallineavano: `laravel/public` aveva 50 file vecchi mai serviti,
  `public_html/themes/Two` era rimasta indietro rispetto alla build.
- **Versionato con il codice che lo usa.** Il modulo porta con sé i suoi asset: chi aggiorna il modulo aggiorna
  anche quelli, nello stesso commit.
- **Build visibile subito.** `npm run build` scrive in `<Modulo|Tema>/public` (per Geo: `outDir: './public'`); il sito
  la vede senza altri passi e l'URL resta `/assets/<modulo>/...` o `/themes/<Tema>/...`.
- **Relativo, quindi portabile.** `../../laravel/...` funziona in qualsiasi cartella venga clonato il progetto
  (locale, staging, produzione), senza percorsi assoluti.

### Perché il `.gitignore` con la barra finale

Per git un symlink è un file, non una cartella. Il pattern `geo/` vale solo per le cartelle, quindi:

- una **cartella vera** con quel nome (copia lasciata da `vendor:publish`, `npm run copy`, una vecchia installazione)
  corrisponde al pattern ed è **ignorata**: non può finire nel repo per sbaglio e non sporca `git status`;
- il **symlink** `public_html/assets/geo` non corrisponde a `geo/`. In questo repository i link esistenti sono
  **tracciati** (`git add -f`): chi clona trova già i link e il sito funziona senza comandi. La seconda riga (`geo`,
  senza barra) non tocca i file già tracciati; serve a che `xot:module-link` / `xot:theme-link` trovino il
  `.gitignore` già completo e non lo modifichino sul server, dove una modifica locale bloccherebbe il `git pull`
  del rilascio.

## Cosa fa il codice

- `XotBaseServiceProvider::registerPublicAssets()` non registra `vendor:publish` se `assets/<modulo>` è già un symlink
  (copiare ogni file su se stesso lo troncherebbe).
- `AssetAction` (`modulo::img/logo.png`) **non copia più nulla** (dal 2026-11-17): restituisce l'URL
  `/assets/<modulo minuscolo>/img/logo.png`, servito dal symlink. Il file deve quindi stare in
  `Modules/<Modulo>/public/`, non solo in `resources/`. Prima la copia a ogni richiesta scriveva attraverso il symlink:
  modificava file versionati del modulo e falliva («Failed to open stream») se il link mancava.
- `Modules/Xot/tests/Unit/PublicAssetsAreSymlinkedTest.php` controlla la regola senza avviare l'applicazione:
  symlink e voce nel `.gitignore` per ogni modulo con `public/` e per ogni tema con una build, voce nel `.gitignore`
  anche per i moduli senza `public/`.
- `deploy.sh`, passo «Symlink nella document root»: crea i symlink mancanti, corregge quelli che puntano altrove e
  sposta in `storage/backups` (non cancella) una vecchia cartella trovata al posto del link.

## Aggiungere un modulo con asset pubblici

```bash
cd laravel && php artisan xot:module-link --module=NuovoModulo   # crea il link e le due righe nel .gitignore
cd ../public_html/assets && git add -f nuovomodulo .gitignore     # il link si versiona: un clone funziona subito
```

Verifica: `git ls-files -s public_html/assets/nuovomodulo` mostra modo `120000` (symlink).


---

## Fonte: `docs/wiki/memories/bmad-module-documentation-baseline.md`

---
title: "Baseline BMAD per i moduli PTVX"
type: memory
status: active
created: 2026-09-28
updated: 2026-12-16
tags: [bmad, modules, architecture, brainstorming, epics, stories, second-brain]
qmd: "BMAD moduli architecture brainstorming epics stories baseline documentazione"
---

# Baseline BMAD per i moduli PTVX

Il 2026-09-28 è stata creata una baseline BMAD locale per i 18 moduli con
`module.json` sotto `laravel/Modules/`. Per ogni modulo sono stati creati quattro
artefatti nei docs del modulo:

- `docs/bmad/architecture/module-boundary.md`;
- `docs/bmad/brainstorming/module-opportunities.md`;
- `docs/bmad/epics/module-roadmap.md`;
- `docs/stories/NNNN-module-bmad-audit*.story.md` (ADR Xot 0059: solo `docs/stories/`).
  In Xot i numeri della migrazione 2026-12-16 sono `0234-module-bmad-audit-baseline.story.md`
  e `0262-module-bmad-audit.story.md`.

I conteggi PHP/test e le aree `app/` sono inventario statico verificato; le ipotesi
di dominio sono marcate come domande da validare e non come fatti. Le story restano
`ready-for-dev` finché API pubbliche, flussi critici, test e gate del singolo modulo
non vengono verificati. Non sono stati sovrascritti i 594 artefatti BMAD già esistenti.


---

## Fonte: `docs/wiki/memories/index.md`

---
title: "Xot Memories Index"
type: index
module: Xot
tags: [xot, memories, testcase, phpstan]
created: 2026-05-11
updated: 2026-06-10
qmd: "Xot memories index testcase hierarchy nwidart dev-only"
issues:
  - "https://github.com/laraxot/module_xot_fila5/issues/33"
discussions:
  - "https://github.com/laraxot/module_xot_fila5/discussions/34"
---

# Xot Module - memories Index

## Purpose
Index for Xot module memories.

## On-Demand Loading

```bash
qmd search "Xot memories" --limit 5
```

## Memories

- [testcase-hierarchy-nwidart-dev-only](./testcase-hierarchy-nwidart-dev-only.md) — `Nwidart\Modules\Tests\BaseTestCase` non e' disponibile nel package installato; usare `XotBaseTestCase`.
- [module-app-only-directory-structure](./module-app-only-directory-structure.md) — cartelle root modulo vietate; tutto il PHP sotto `app/`.
- [phpstan-single-neon-config](./phpstan-single-neon-config.md) — solo `laravel/phpstan.neon`, mai altri `.neon`.
- [phpstan-remediation-swarm](./phpstan-remediation-swarm.md) — memoria remediation PHPStan multi-agente.
- [tabella-appartiene-alla-resource-non-alla-pagina](domain-08.md#tabella-appartiene-alla-resource-non-alla-pagina-d5551b6123) — la tabella la costruisce la Resource; `getTable*` su una List page e' fatal o silenziosamente morto.
- [header-actions-doppi-filament-5](domain-08.md#header-actions-doppi-filament-a675bbee60) — page header e table header sono due barre distinte: da qui il doppio pulsante "Crea".
- [traduzioni-placeholder-navigation](domain-10.md#traduzioni-placeholder-navigation-0449af9209) — i placeholder nascono da `persistGeneratedTransFuncLabel()`, non da una svista: e' un difetto permanente e silenzioso.
- [merge-marker-spazzatura-worktree](domain-10.md#merge-marker-spazzatura-worktree-2c3ed26bfe) — i marker di merge possono essere spazzatura del worktree, non contenuto di HEAD.
- [phpstan-modules-zero-standing-order](domain-11.md#phpstan-modules-zero-standing-order-470eb105ab) — ordine permanente: parse→flock→tipi; vittoria = JSON 0 + banner OK + exit 0; dopo lo zero continua boy scout.

## See Also
- [Root Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-06-10*


---

## Fonte: `docs/wiki/readme.md`

---
qmd: "xot wiki readme md"
title: "Xot - readme.md"

title: "Xot - README.md"
module: Xot
bmad: true
status: active
---
# LLM Wiki (module)

Questa cartella contiene la wiki curata del modulo **Xot** per uso LLM.

Usa `docs/` come sorgente raw e `docs/wiki/` come livello compilato/sintetico.

## Cosa mettere qui

- sintesi riusabili
- convenzioni e guardrail del modulo
- pagine indice e log cronologico

## Struttura consigliata

- `docs/raw/` sorgenti originali (se presenti)
- `docs/wiki/` pagine compilate per LLM
- `docs/wiki/index.md` indice
- `docs/wiki/log.md` log append-only

QMD: [https://github.com/tobi/qmd](https://github.com/tobi/qmd)


---

## Fonte: `docs/wiki/redundancy-audit.md`

---
title: "audit ridondanza monorepo 2026-05-26"
module: Xot
type: audit
status: approved
tags: [redundancy, audit, ptvx]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - concepts/code-redundancy-philosophy.md
  - concepts/redundancy-catalog.md
  - redundancy-report.md
  - redundancy-audit-2026-05-21.md
---

# Audit ridondanza — 2026-05-26 (PTVX)

> Scan read-only su `laravel/Modules/*`, `laravel/Themes/*`. Filosofia: [code-redundancy-philosophy.md](concepts/code-redundancy-philosophy.md).

## Riepilogo esecutivo

| Severità | N. | Esempi |
|----------|---:|--------|
| **P0 — runtime / autoload** | 9 | `.php.up` Notify; doppio `LoginWidget`; Passport/Socialite doppio albero |
| **P1 — architettura** | 12 | Composer spurii; temi One/Zero; template Notify; trait UI duplicati |
| **P2 — docs / rumore** | 8+ | Decine di md Filament migrazione; index duplicati Notify |

## P0 — intervento immediato

| ID | Finding | Path | Azione |
|----|---------|------|--------|
| P0-1 | Backup Filament obsoleti | `Modules/Notify/app/**/*.php.up` (9 file) | **delete** dopo diff con `.php` canonico |
| P0-2 | Doppio LoginWidget | `User/.../Widgets/LoginWidget.php` vs `.../Auth/LoginWidget.php` | **merge** — runtime: `Auth\LoginWidget` (`UserServiceProvider`) |
| P0-3 | OAuth resource duplicate | `User/Resources/OauthPersonalAccessClientResource.php` + `Clusters/Passport/Resources/...` | **delete** copia fuori cluster |
| P0-4 | Socialite duplicate | `SsoProviderResource`, `SocialProviderResource`, `SocialiteUserResource` (×2 alberi) | **delete** root `Resources/` |
| P0-5 | composer.json spurio | `User/resources/views/composer.json` | **delete/move** |
| P0-6 | composer.json spurio | `Xot/app/Services/composer.json` | **delete** |

## P1 — architettura e confini

| ID | Finding | Owner doc |
|----|---------|-----------|
| P1-1 | `MailTemplate` vs `NotificationTemplate` | [Notify](../Notify/docs/wiki/concepts/code-redundancy-notify.md) |
| P1-2 | `TableLayoutTrait` ×2 namespace | [UI](../UI/docs/wiki/concepts/code-redundancy-ui.md) |
| P1-3 | Login blade One ≈ Zero | [One](../../../Themes/One/docs/wiki/concepts/code-redundancy-theme.md) |
| P1-4 | `Theme_One` vs `One` | Themes — perplessità #2 in filosofia |
| P1-5 | `UserResource` omonimo Ptv/User | Documentare namespace |
| P1-6 | `CriteriOptionResource` ×3 | Ptv — valutare base condivisa |
| P1-7 | ColumnBuilder ×2 in Xot | [redundancy-report.md](redundancy-report.md) §1 |
| P1-8 | XotBaseRelationManager ×2 path | [redundancy-report.md](redundancy-report.md) §5 |

## P2 — documentazione

- Notify: `filament-pages.md` / `filament_pages.md`, `index.md` / `INDEX.md`, cluster migrazione Filament.
- User: 40+ file passport-cluster*.
- Azione: [module-docs-deduplication.md](../../../../../docs/wiki/how-to/module-docs-deduplication.md), stub on-demand.

## Schede owner (moduli / temi)

| Owner | Scheda |
|-------|--------|
| Notify | [code-redundancy-notify.md](../../Notify/docs/wiki/concepts/code-redundancy-notify.md) |
| User | [code-redundancy-user.md](../../User/docs/wiki/concepts/code-redundancy-user.md) |
| UI | [code-redundancy-ui.md](../../UI/docs/wiki/concepts/code-redundancy-ui.md) |
| Theme One | [code-redundancy-theme.md](../../../Themes/One/docs/wiki/concepts/code-redundancy-theme.md) |
| Theme Zero | [code-redundancy-theme.md](../../../Themes/Zero/docs/wiki/concepts/code-redundancy-theme.md) |

## Ordine di esecuzione consigliato

1. Delete tutti `Notify/**/*.php.up`
2. User: consolidare Auth widgets + cluster Passport/Socialite
3. Delete composer.json spurii
4. Spike P1 Notify template / Ptv CriteriOption
5. Batch dedup docs (script `dedup_module_docs.py`)

## Storico audit

- [2026-05-21](redundancy-audit-2026-05-21.md) — scan precedente (Fixcity tracker)
