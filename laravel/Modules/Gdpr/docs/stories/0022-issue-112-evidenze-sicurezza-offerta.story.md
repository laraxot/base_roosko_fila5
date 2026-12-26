---
document_type: story
updated: 2026-12-16
title: "Issue #112 — Evidenze di sicurezza per l'offerta (REQ-33)"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/112"
status: "external-blocked"
date: 2026-12-16
---

# Story — Evidenze di sicurezza: tabella dichiarabile/non dichiarabile (REQ-33)

## Contesto

Checklist 7.3/7.7. Il capitolato chiede «sistemi di sicurezza coerenti con le migliori
pratiche» (REQ-33) e non nomina cifratura a riposo, WAF, penetration test, ISO 27001 o
SOC 2; la checklist sì. Lo scopo è produrre evidenze, non codice: una voce dichiarata e
falsa è peggio di una voce assente. Decisione su cosa promettere: discussione #108;
domande al fornitore: #105; dipendenze #76 (header), #79/#74 (hosting).

## Decisione

- Si dichiara solo ciò che il repo o un'attestazione scritta del fornitore possono provare.
  Il resto va in «da fare» o resta fuori offerta.
- Cifratura applicativa: verificati due punti (rimisura 2026-12-15) — `Crypt::encrypt`
  in `Modules/Gdpr/app/Models/Event.php` (:178 `payload`, :207 `ip`) e cast
  `'client_secret' => 'encrypted'` in `Modules/User/app/Models/SsoProvider.php:189`
  (segreto OAuth). Nessun altro campo di dominio è cifrato dall'applicazione: i candidati
  in chiaro sono `contacts.email`/`mobile_phone`/`token`
  (`Modules/Quaeris/app/Models/Contact.php:176-179`), cercati in `where(…)` (:313,431) —
  cifrarli a livello applicativo li renderebbe non cercabili. Se il GDPR imponga altro è
  una domanda per il DPO, posta una volta sola nel deliverable — non un fix silenzioso.
  «Un solo punto» era una dichiarazione contestabile in sede di verifica: corretto.
- CSP/HSTS: il middleware `SecurityHeadersMiddleware` è oggi registrato (API in
  `laravel/bootstrap/app.php:33`, pannelli in `XotBasePanelProvider.php:134`): la nota
  storica in REQ-33 («non registrato») è superata, ma la verifica nel browser resta di #76.
- TLS in transito, cifratura a riposo (DB/disco/backup), WAF, penetration test e
  certificazioni dipendono dall'hosting o da lavoro esterno: va chiesta risposta scritta
  (template nel deliverable). Una pagina di marketing non è evidenza.

## Implementazione

- Deliverable: `Modules/Gdpr/docs/security-evidence-matrix.md` — tabella
  dichiarabile/non dichiarabile/da fare per TLS, cifratura a riposo, WAF, pentest,
  certificazioni hosting e proprie, con riferimenti file:riga e provenienza.
- Template di richiesta formale al fornitore nel medesimo documento (sezione dedicata):
  voci, forma attesa della risposta, cosa allegare alla risposta in offerta.
- Nessuna issue di codice aperta per voci «da fare» non richieste dalla gara: restano nel
  piano di adeguamento (#76 per header/browser, #105 per le risposte hosting).

## Verifica

- Integrazione centrale: inviare la richiesta al fornitore, allegare la risposta scritta
  alla matrice e aggiornare lo stato REQ-33 in `docs/contracts/002-matrice-requisiti-gara.md`.
- Completamento quando: risposte del fornitore archiviate, tabella allineata alle
  dichiarazioni effettive in offerta, verifica browser CSP/HSTS chiusa con #76.

## Rimisura 2026-12-16 (swarm, worktree isolato)

- Cifratura applicativa riverificata con grep su tutti i moduli: ancora due punti
  (`Gdpr/Event.php:178,207`, `User/SsoProvider.php:189`), nessun cast `encrypted:*`.
- `composer audit --locked` eseguito sul lock di `dev`: **58 avvisi su 16 pacchetti**,
  exit 1. Matrice, REQ-33 (001 e 002) ed evidenze offerta allineati: dichiarabile e'
  il gate bloccante, non un esito «verde» senza data. Smaltimento: #68.
- Tolte dalle evidenze le contraddizioni: HTTPS e backup non sono piu' «dichiarabili
  oggi» e insieme «in piano»; il testo suggerito per l'offerta non garantisce piu' il
  backup su storage europeo prima di bucket, primo backup esterno e prova di ripristino.
- Archivio backup: cifrato solo se `BACKUP_ARCHIVE_PASSWORD` e' impostata nell'ambiente
  vivo (`config/backup.php:103-105`); dal repo non e' verificabile.
- Richiesta al fornitore: una sola email pronta in
  `Modules/Quaeris/docs/gara/richieste-scritte-hosting-e-github.md` (punti 6-10 per
  #112). Invio, risposta scritta e decisione DPO restano esterni: issue non chiudibile
  dal repository.
