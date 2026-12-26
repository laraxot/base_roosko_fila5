---
created: 2026-12-11
document_type: note
updated: 2026-12-17
id: gdpr-security-evidence-matrix
title: "Matrice evidenze di sicurezza per l'offerta (REQ-33)"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/112"
status: "evidence-draft"
date: 2026-12-16
---

# Matrice evidenze di sicurezza — dichiarabile / non dichiarabile / da fare

REQ-33 chiede «sistemi di sicurezza coerenti con le migliori pratiche» e non nomina
cifratura a riposo, WAF, penetration test, ISO 27001, SOC 2: li nomina la checklist.
Regola (discussione #108): si dichiara solo ciò che il repo prova o che il fornitore
attesta per iscritto; il resto è «da fare» o tace. Una voce dichiarata e falsa è peggio
di una voce assente.

## Matrice (stato misurato 2026-12-16)

| Voce | Dichiarabile | Evidenza |
|---|---|---|
| TLS in transito | **da attestare, con riserva** | `URL::forceScheme('https')` solo se `XotData::forceSSL()` (`Modules/Xot/app/Providers/XotServiceProvider.php:347-349`): dipende dalla configurazione del tenant. `SecurityHeadersMiddleware.php:46` manda HSTS solo su richieste già HTTPS. Il redirect HTTP→HTTPS non è nel codice (commentato sotto in `XotServiceProvider.php`, «da fare in htaccess»): dipende dal server. Chiedere conferma scritta (vedi template sotto). |
| Cifratura a riposo DB/disco/backup | **da attestare** | DB e disco non visibili dal repo: dipendono dall'hosting (#105/#166). L'archivio backup e' cifrato solo se `BACKUP_ARCHIVE_PASSWORD` e' impostata nell'ambiente vivo (`laravel/config/backup.php:103-105`, #73/#170): dal repo non si sa se lo sia, quindi non si dichiara finche' non e' verificato sul server. |
| Cifratura applicativa puntuale | **sì, circoscritta — due punti** | `Crypt::encrypt` in `Modules/Gdpr/app/Models/Event.php:178` (`payload`) e `:207` (`ip`); cast `'client_secret' => 'encrypted'` in `Modules/User/app/Models/SsoProvider.php:945` (segreto OAuth, non dato personale). Nessun altro. Non contare `LimeQuestion::$encrypted`/`LimeParticipantAttributeName::$encrypted`: sono colonne LimeSurvey, non cifratura fatta da noi. |
| Vulnerabilità note delle dipendenze | **sì, il gate; gate verde alla rimisura 2026-12-17** | `.github/workflows/test.yml:230` esegue `composer audit --locked --abandoned=report --format=plain` come passo **bloccante**. Rimisura 2026-12-17 su `dev` attuale (quinto giro #112): **2 righe di avviso (1 advisoryId unici) su 1 pacchetti** (audit exit 0): avvisi valinor e guzzle chiusi: `cuyz/valinor` e' a 2.8.1 nel lock, `guzzlehttp/guzzle` e' a 7.19.1 nel lock; resta solo `tecnickcom/tcpdf` medium ignorato con eccezione firmata fino al 2027-03-16 (html2pdf resta su ^6.11), contato in due righe perche' l'eccezione e' dichiarata in entrambi i blocchi ignore di `composer.json` (composer vecchie e nuove), ma l'advisoryId unico e' uno; piu' un pacchetto abbandonato di sviluppo senza sostituto (`symplify/rule-doc-generator-contracts`, in report con `--abandoned=report`, non blocca). In offerta si dichiara il gate e la data, mai dipendenze pulite. |
| Avvisi su vulnerabilità scoperte dopo il rilascio | **sì, con riserva** | Dependabot alerts acceso sui tre repo (rimisurato via API la sera del 2026-12-16, #68): base 2 aperti nel manifest legacy Geo, module_quaeris e module_xot zero. La riserva e' il manifest legacy, non l'accensione. |
| Header CSP/HSTS | **sì, con riserva** | `SecurityMiddleware` registrato su `web` (`laravel/bootstrap/app.php:28`), `SecurityHeadersMiddleware` su API (`:33`) e pannelli (`XotBasePanelProvider.php:134`). HSTS (solo su HTTPS) e CSP provati in suite (`Modules/Xot/tests/Unit/Http/SecurityHeadersTest.php`), throttle 429 provato (`SecurityMiddlewareThrottleTest.php`), `style-src` ammette unpkg per leaflet.css (#76 al 90%). Residuo #76: giro browser su staging/sito reale e cookie di sessione in produzione: in offerta si dice «configurati e provati in suite», non «verificati in produzione». |
| WAF | **non dichiarabile** | Nessuna riga in codice/config/rotte: promessa del fornitore di hosting o lavoro da fare. |
| Penetration test periodici | **non dichiarabile** | Nessun test eseguito. Il registro evidenze #191 (`Modules/Quaeris/app/Actions/SecurityOperations/BuildSecurityEvidenceRegisterAction.php`) predispone tipi VA/pen test con scadenza annuale, timer incidenti 24h senza invio e pacchetto audit 20 giorni, ma e' spento di difetto (`security_operations.enabled` falso, `evidence` vuota in `Modules/Quaeris/config/config.php`): predisposizione, non evidenza. Da fare con fornitore se la gara lo richiede (decisione commerciale). |
| Certificazioni hosting (ISO 27001, SOC 2…) | **da attestare** | Esistono come parole in documenti di roadmap: valgono solo le attestazioni del fornitore. |
| Certificazioni nostre | **non dichiarabile** | Nessuna. Il registro #191 prevede il tipo ISO 27001 o equivalente, oggi senza evidenze dichiarate: finché non esistono, non si dichiarano. |
| Password policy | **sì** | Policy attiva forte (min 8, maiuscole/minuscole/numeri/simboli, password non compromesse, scadenza 60 giorni provata per esecuzione in `PasswordExpiryFlowTest`). Dettaglio in #76. |
| Throttle login/API | **sì** | Filament rateLimit su login/reset/registrazione; limiter API Quaeris per client OAuth (`GetRateLimitKeyAction`, #162); 429 provato in suite (#76). |
| MFA | **sì, il vincolo; no, la prova operativa** | TOTP obbligatoria sui pannelli e sulle rotte Quaeris fuori dal pannello (`EnsureMultiFactorChallengePassedMiddleware`, `Modules/Quaeris/routes/web.php`, #84: recovery privilegiati fail-closed, SSO senza MFA locale bloccato se non concordato). Enrollment/recovery su account privilegiati veri e accordo SSO per gestore restano da provare (#191, registro spento di difetto). |

## Domanda GDPR aperta (un solo punto, #112 ultimo bullet)

`Modules/Gdpr/app/Models/Event.php` e il cast su `SsoProvider.client_secret` sono gli unici
due punti che cifrano: restano in chiaro nel database i campi di dominio con dati
personali — candidati dalle tabelle: `contacts.email`, `contacts.mobile_phone`,
`contacts.token` (`Modules/Quaeris/app/Models/Contact.php:183-186`), usati in ricerche e
join (`Contact.php:320,324,341-342,358,438`: `where('email',…)`, `where('token',…)`).
Cifrarli a livello applicativo li renderebbe non cercabili: è una decisione di progetto
del DPO/titolare, non un fix di questa issue. Va posta una volta sola, con esito scritto,
prima di dichiarare qualsiasi cifratura oltre i due punti sopra.

## Template — richiesta formale al fornitore di hosting

Oggetto: attestazioni di sicurezza per offerta gara Viveracqua (programma piattaforma).

> In relazione alla piattaforma ospitata presso la vostra infrastruttura, ai fini della
> risposta alla gara Viveracqua Vi chiediamo conferma scritta, con riferimento all'ambiente
> di produzione e, ove esistente, di staging:
>
> 1. **TLS in transito**: versione minima e cifrari supportati; dove avviene la
>    terminazione TLS; eventuale HSTS forzato a livello di edge.
> 2. **Cifratura a riposo**: database, dischi/volume e backup (algoritmo e gestione chiavi);
>    regione di conservazione dei dati e dei backup.
> 3. **WAF**: presenza, modalità (rilevamento/blocco), copertura delle rotte applicative.
> 4. **Penetration test**: esiti degli ultimi test sull'infrastruttura ospitante e cadenza.
> 5. **Certificazioni**: ISO/IEC 27001, SOC 2 o equivalenti vigenti, con ente certificatore e
>    data di emissione; elenco dei sub-processor coinvolti nel trattamento.
> 6. **Schermatura e monitoraggio**: rilevamento intrusioni/log applicativi e tempi di
>    notifica in caso di incidente (#105, #166, #167).
>
> La risposta scritta (non una pagina di marketing) verrà allegata alla documentazione di
> gara come evidenza. In mancanza di un punto, Vi chiediamo di dichiararlo esplicitamente:
> una voce assente è negoziabile, una voce falsa no.

Nota (#112, rimisura 2026-12-16): le voci 1-5 sono gia' fuse nella **stessa email** delle
cinque domande su regioni/sub-processor in
`Modules/Quaeris/docs/gara/richieste-scritte-hosting-e-github.md` (#166, punti 6-9), e la
voce 6 e' il punto 10 dello stesso testo: una sola richiesta da inviare, non due.

## Cosa resta da fare

- Inviare la richiesta, archiviare la risposta scritta e allineare questa matrice e lo
  stato REQ-33 in `docs/contracts/002-matrice-requisiti-gara.md`.
- Chiudere il residuo #76 (10%): giro browser CSP/HSTS su staging/sito reale e cookie di sessione in produzione; i test in suite sono gia' verdi.
- Decisione DPO sulla cifratura applicativa oltre `Event` (punto sopra).
- Aprire issue di codice solo per le voci «da fare» che la gara richiede davvero.
- Mantenere verde il gate `composer audit` rimisurato il 2026-12-17 su `dev` attuale (**2 righe di avviso (1 advisoryId unici) su 1 pacchetti** (audit exit 0), #68, valinor a 2.8.1 nel lock, solo tcpdf eccepite fino al 2027-03-16): nessuna frase in offerta puo' dire che le dipendenze sono pulite finche' resta tcpdf eccepite.
