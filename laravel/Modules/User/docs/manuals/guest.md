# Manuale guest — User

## Chi sei come guest
Sei un visitatore non autenticato: User è il modulo identità
Laraxot, quindi sei un suo utente reale. Da guest arrivi alle
superfici di accesso; dopo l'autenticazione diventi
[utente normale](user.md).

## Cosa puoi fare davvero
- Accedere con le credenziali fornite dalla base ospite (login web;
  login social/OAuth se la base lo configura: modelli
  `SocialiteUser`, Passport citati nel README verificato).
- Chiedere il reset della password (`PasswordReset`) seguendo il
  collegamento ricevuto via email (invio tramite Notify/base).
- Accettare un invito a un team (`TeamInvitation`) se la base
  espone il flusso di accettazione prima del login: **da verificare
  a app accesa** in quale ordine avvengono invito e registrazione.
- Registrarti solo se la base ospite espone la registrazione
  pubblica: non è provato che User la imponga o la vieti.

## Cosa NON puoi fare
- Nessun accesso a profilo, dispositivi, team o pannello Filament
  prima dell'autenticazione.
- Nessuna policy dedicata nel modulo (`app/Policies` assente nelle
  letture verificate): ruoli/permessi (`Role`/`Permission`) sono
  assegnati dall'admin (vedi [admin.md](admin.md)); un ruolo
  superadmin di modulo non è provato.
- Non inserire mai codici o password ricevuti da terzi: il reset
  valido parte solo dalla pagina di accesso della base.

## Screenshot da catturare
1. Login web — guest, utente demo.
2. Richiesta reset password e conferma invio — guest.
3. Login social (se configurato) — guest, senza credenziali reali.
4. Accettazione invito team — guest/invitato demo.
Nessuno screenshot guest verificato in repo in questo passaggio.

## Manuali collegati
- [Indice](README.md) · [Utente](user.md) · [Admin](admin.md) · [Superadmin](superadmin.md)
