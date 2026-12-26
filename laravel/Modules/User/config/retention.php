<?php

declare(strict_types=1);

use function Safe\preg_match;
use function Safe\preg_replace;

/*
 * Conservazione dei log di accesso (REQ-27, module_quaeris_fila5#165). Un solo valore per i log di accesso e per le attivita':
 * si legge da `activitylog.delete_records_older_than_days` (config dell'applicazione, che legge `LOG_RETENTION_DAYS`, default 365
 * giorni = i 12 mesi della privacy policy). Se i due valori divergessero, un registro durerebbe piu' dell'altro senza che nessuno
 * l'abbia deciso. La cancellazione non si annulla: cambiarlo e' una decisione presa con il titolare dei dati, non un ritocco
 * (ADR Quaeris `0257-log-accessi-conservazione-e-visibilita`). Fail-closed: un valore non positivo a monte non e' una decisione e
 * non diventa "1 giorno" (la retention piu' distruttiva possibile): si ricade sui 365 dichiarati.
 */
// Valore grezzo validato, non `config()->integer()`: se a monte arriva una
// stringa o un float (cache config vecchia, override), integer() lancia
// mentre la configurazione si carica e l'applicazione non parte. Qui un
// valore non intero, non positivo o sopra il tetto tecnico di 36500 giorni
// (100 anni, lo stesso di AuthenticationLog::prunable()) ricade sui 365
// dichiarati: mai 1 giorno, mai un errore di boot.
$authenticationLogDays = config('activitylog.delete_records_older_than_days', 365);

$superAdminSeesAllRaw = $_ENV['LOG_SUPER_ADMIN_SEES_ALL_LOGS'] ?? $_SERVER['LOG_SUPER_ADMIN_SEES_ALL_LOGS'] ?? null;

// D88 (#165): dichiarazione in forma equivalente (fullwidth `ｔｒｕｅ`,
// virgolette tipografiche, bordi NBSP, invisibili, accento in `sì`) e'
// la stessa dichiarazione nominativa: col confronto esatto valeva
// minimo privilegio in silenzio contro l'intenzione dell'operatore.
// Malformato o segnaposto resta lato stretto, come prima.
$superAdminSeesAllCanonical = null;
if (\is_string($superAdminSeesAllRaw) && mb_check_encoding($superAdminSeesAllRaw, 'UTF-8')) {
    $canonical = $superAdminSeesAllRaw;
    if (class_exists(Normalizer::class)) {
        $normalized = Normalizer::normalize($canonical, Normalizer::FORM_KD);
        $canonical = \is_string($normalized) ? $normalized : $canonical;
    }
    // D111 (#165): omoglifo in `truе` (e cirillica) e' la stessa
    // dichiarazione nominativa, non minimo privilegio in silenzio.
    $canonical = strtr($canonical, [
        "\u{0430}" => 'a', "\u{0435}" => 'e', "\u{043E}" => 'o', "\u{0440}" => 'p',
        "\u{0441}" => 'c', "\u{0445}" => 'x', "\u{0443}" => 'y', "\u{043A}" => 'k',
        "\u{0455}" => 's', "\u{0456}" => 'i', "\u{04BB}" => 'h', "\u{0458}" => 'j',
        "\u{0410}" => 'A', "\u{0412}" => 'B', "\u{0415}" => 'E', "\u{041A}" => 'K',
        "\u{041C}" => 'M', "\u{041D}" => 'H', "\u{041E}" => 'O', "\u{0420}" => 'P',
        "\u{0421}" => 'C', "\u{0422}" => 'T', "\u{0425}" => 'X', "\u{0406}" => 'I',
        "\u{0405}" => 'S', "\u{03B5}" => 'e', "\u{03BF}" => 'o', "\u{03C1}" => 'p',
        "\u{03C4}" => 't', "\u{03B1}" => 'a', "\u{03C2}" => 's',
        // D127 (#165): true small-caps (ᴛʀᴜᴇ) e on armeno (օn) sono la
        // stessa dichiarazione nominativa, non minimo privilegio muto.
        "\u{0585}" => 'o', "\u{0578}" => 'n', "\u{057D}" => 'u',
        "\u{1D00}" => 'a', "\u{0299}" => 'b', "\u{1D04}" => 'c', "\u{1D05}" => 'd',
        "\u{1D07}" => 'e', "\u{A730}" => 'f', "\u{0262}" => 'g', "\u{029C}" => 'h',
        "\u{026A}" => 'i', "\u{1D0A}" => 'j', "\u{1D0B}" => 'k', "\u{029F}" => 'l',
        "\u{1D0D}" => 'm', "\u{0274}" => 'n', "\u{1D0F}" => 'o', "\u{1D18}" => 'p',
        "\u{0280}" => 'r', "\u{A731}" => 's', "\u{1D1B}" => 't', "\u{1D1C}" => 'u',
        "\u{1D20}" => 'v', "\u{1D21}" => 'w', "\u{028F}" => 'y', "\u{1D22}" => 'z',
        // D143: armeno pieno, georgiano e Cherokee come il
        // booleano config D126: la stessa scrittura valeva li' e
        // qui era ignota/invisibile.
        "\u{0561}" => 'a', "\u{0565}" => 'e', "\u{057F}" => 't', "\u{0580}" => 'r', "\u{0575}" => 'y',
        "\u{10D0}" => 'a', "\u{10D4}" => 'e', "\u{10D7}" => 't', "\u{10E0}" => 'r', "\u{10E3}" => 'u',
        "\u{10E1}" => 's', "\u{10DD}" => 'o', "\u{10DC}" => 'n', "\u{10EF}" => 'y',
        "\u{13D4}" => 't', "\u{13A1}" => 'r', "\u{13A6}" => 'u', "\u{13AC}" => 'e',
        "\u{13A9}" => 'y', "\u{13A2}" => 's', "\u{13BE}" => 'o',
        // D159: copto e georgiano maiuscolo (Asomtavruli/
        // Mtavruli) come il booleano config D142: la stessa
        // scrittura valeva li' e qui era ignota/invisibile.
        "\u{2C81}" => 'a', "\u{2C89}" => 'e', "\u{2C9B}" => 'n',
        "\u{2C9F}" => 'o', "\u{2CA5}" => 'c', "\u{2CA7}" => 't',
        "\u{2CA9}" => 'u', "\u{10A0}" => 'a', "\u{10A4}" => 'e',
        "\u{10A7}" => 't', "\u{10AC}" => 'n', "\u{10AD}" => 'o',
        "\u{1C90}" => 'a', "\u{1C94}" => 'e', "\u{1C97}" => 't',
        "\u{1C9C}" => 'n', "\u{1C9D}" => 'o', "\u{1CA0}" => 'r',
        "\u{1CA1}" => 's', "\u{1C98}" => 'i',
        // D175: Cherokee minuscolo, copto/armeno maiuscolo,
        // georgiano Nuskhuri, greco eta/mu/sigma/omega/psi,
        // cirillico esteso e IPA/latino esteso: la stessa
        // scrittura era ignota/invisibile qui.
        "\u{AB70}" => 'a', "\u{AB71}" => 'e', "\u{AB72}" => 'i',
        "\u{AB73}" => 'o', "\u{AB74}" => 'u', "\u{AB75}" => 'v',
        "\u{2C80}" => 'a', "\u{2C82}" => 'b', "\u{2C88}" => 'e',
        "\u{2C8E}" => 'h', "\u{2C92}" => 'i', "\u{2C94}" => 'k',
        "\u{2C98}" => 'm', "\u{2C9A}" => 'n', "\u{2C9E}" => 'o',
        "\u{2CA2}" => 'p', "\u{2CA4}" => 'c', "\u{2CA6}" => 't',
        "\u{2CA8}" => 'u', "\u{2CAC}" => 'x',
        "\u{0531}" => 'a', "\u{0535}" => 'e', "\u{0545}" => 'y',
        "\u{0548}" => 'n', "\u{054D}" => 'u', "\u{054F}" => 't',
        "\u{0550}" => 'r', "\u{0555}" => 'o',
        "\u{2D00}" => 'a', "\u{2D04}" => 'e', "\u{2D07}" => 't',
        "\u{2D08}" => 'i', "\u{2D0C}" => 'n', "\u{2D0D}" => 'o',
        "\u{2D10}" => 'r', "\u{2D11}" => 's', "\u{2D13}" => 'u',
        "\u{03B7}" => 'n', "\u{03BC}" => 'u', "\u{03C3}" => 's',
        "\u{03C9}" => 'w', "\u{03C8}" => 'y',
        "\u{0454}" => 'e', "\u{0404}" => 'E', "\u{04AF}" => 'y',
        "\u{04AE}" => 'Y', "\u{04B3}" => 'x', "\u{04B2}" => 'X',
        "\u{04E9}" => 'o', "\u{04E8}" => 'O', "\u{04D9}" => 'e',
        "\u{04D8}" => 'E', "\u{04CF}" => 'i', "\u{04C0}" => 'I',
        "\u{0251}" => 'a', "\u{0261}" => 'g', "\u{028B}" => 'v',
        "\u{0282}" => 's', "\u{0275}" => 'o', "\u{0259}" => 'e',
        "\u{0254}" => 'c', "\u{0257}" => 'd', "\u{0266}" => 'h',
        "\u{0268}" => 'i', "\u{026B}" => 'l', "\u{0271}" => 'm',
        "\u{0272}" => 'n', "\u{0288}" => 't', "\u{028A}" => 'u',
        "\u{028C}" => 'v', "\u{0292}" => 'z', "\u{0279}" => 'r',
        "\u{028E}" => 'y', "\u{0287}" => 't', "\u{01DD}" => 'e',
        "\u{0250}" => 'a', "\u{0131}" => 'i', "\u{014B}" => 'n',
        "\u{0142}" => 'l', "\u{0111}" => 'd', "\u{0127}" => 'h',
        "\u{0167}" => 't', "\u{0192}" => 'f', "\u{00F8}" => 'o',
        "\u{1D09}" => 'i', "\u{1D0C}" => 'l', "\u{1D0E}" => 'n',
        "\u{1D10}" => 'o', "\u{1D19}" => 'r', "\u{1D1A}" => 'r',
    ]);
    $canonical = preg_replace('/[\p{Cf}\p{Mn}\p{Me}]+/u', '', $canonical);
    // D175 (#165): commento in coda (`true # registro`) come il
    // booleano config D158, non minimo privilegio in silenzio.
    $canonical = preg_replace('/\s+(?:#|\/\/).*$/u', '', (string) $canonical);
    // D143 (#165): bordi markdown/.env (`*true*`) come gli enum.
    $canonical = preg_replace('/^[\p{Z}\s._,:;!?\'\"()\[\]{}<>|«»‹›“”‘’‚„`´*#=+~@\/\\%$^&]+|[\p{Z}\s._,:;!?\'\"()\[\]{}<>|«»‹›“”‘’‚„`´*#=+~@\/\\%$^&]+$/u', '', (string) $canonical);
    $superAdminSeesAllCanonical = strtolower((string) $canonical);
}

return [
    // D17 (#165): il super-admin nominativo vede tutti i log di default;
    // false/0/off/no espliciti = minimo privilegio (propri + colleghi).
    // Valore malformato: lato stretto, mai tutti i log per un refuso.
    // D40 (#165): un host che imposta $_ENV tipizzato (true/1) dichiara
    // la stessa cosa della stringa; prima valeva minimo privilegio in
    // silenzio. false/0/malformato restano lato stretto.
    'super_admin_sees_all_logs' => $superAdminSeesAllRaw === null
        || $superAdminSeesAllRaw === true
        || $superAdminSeesAllRaw === 1
        || $superAdminSeesAllRaw === 1.0
        // D175 (#165): sinonimi affermativi e forma numerica con
        // zeri del booleano config D142/D158 (`attiva`, `enabled`,
        // `01`, `1.0`): stessa dichiarazione nominativa, segnaposto
        // e malformato restano lato stretto.
        || (\is_string($superAdminSeesAllCanonical) && (\in_array($superAdminSeesAllCanonical, ['1', 'true', '(true)', 'yes', 'on', 'vero', 'vera', 'si', 'attiva', 'attivo', 'attivata', 'attivato', 'accesa', 'acceso', 'abilitato', 'abilitata', 'enabled', 'enable', 'active', 'activated'], true)
            || preg_match('/\A0*1(?:\.0+)?\z/', $superAdminSeesAllCanonical) === 1)),
    'authentication_log_days' => \is_int($authenticationLogDays) && $authenticationLogDays >= 1 && $authenticationLogDays <= 36500
        ? $authenticationLogDays
        : 365,
];
