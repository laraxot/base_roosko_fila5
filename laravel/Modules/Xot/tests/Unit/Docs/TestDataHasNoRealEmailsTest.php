<?php

declare(strict_types=1);

use Modules\Xot\Tests\TestCase;
use Safe\Exceptions\UrlException;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

use function Safe\base64_decode;
use function Safe\file_put_contents;
use function Safe\inet_pton;
use function Safe\json_encode;
use function Safe\mkdir;
use function Safe\preg_match;
use function Safe\preg_match_all;
use function Safe\preg_replace;
use function Safe\preg_replace_callback;
use function Safe\rmdir;
use function Safe\unlink;

uses(TestCase::class);

/*
 * REQ-38 della gara Viveracqua (module_quaeris_fila5#172): niente dati personali reali negli
 * ambienti di sviluppo e test. Seeder e factory dei moduli usano solo i domini riservati agli
 * esempi (RFC 2606/6761: example.com/.net/.org, .test, .example, .invalid, .localhost).
 *
 * C'era un super-admin con l'email personale di uno sviluppatore in DemoUserSeeder.
 *
 * Quarto giro (#172): la logica sta in helper puri cosi' i test negativi la
 * provano su fixture temporanee. Prima i test guardavano solo l'albero
 * vero: un'evasione nuova non aveva nessun test che la nominasse, e la
 * guardia dichiarava di coprire `laravel/database/` di root mentre il
 * Finder non la matchava (0 file su 2, misurato).
 *
 * Quinto giro (#172): nome/cognome/indirizzo/citta'/CAP/ragione sociale
 * generati a runtime simulano una persona di produzione come un'email
 * plausibile, e format()/parse() invocano gli stessi generatori per nome.
 * Le factory ora usano liste chiuse palesemente di test; letterali codice
 * fiscale, IBAN, cellulare nudo e IPv6 pubblico sono guardati; le radici
 * coprono Factories ovunque e i dati non-PHP in seeders/factories.
 */

/**
 * File PHP di seeder/factory sotto le radici date (Modules + database di root).
 *
 * @param  list<string>  $roots
 * @return list<SplFileInfo>
 */
function datiTestSeedFactoryFiles(array $roots): array
{
    // Il percorso relativo cambia con la radice: sotto Modules e'
    // `Demo/database/factories/...`, sotto la database di root e'
    // `factories/...`. La vecchia regex chiedeva sempre `database/` e
    // la root non veniva mai scansionata. Anche `seeds/` (nome storico
    // Laravel) ed estensione .PHP maiuscola sono la stessa casa.
    // Qualsiasi estensione e qualsiasi cartella seeders/factories/seeds,
    // anche fuori da database/ (app/Factories) e per i dati non-PHP
    // (seeders/dati.json e' lo stesso rischio di un seeder PHP).
    // Sesto giro (#172): anche le migrazioni che seminano un utente e
    // i dotfile nei seeders sono dati di test; Finder di default li
    // salta (ignoreDotFiles) e li faceva evadere.
    $finder = (new Finder)
        ->files()
        ->in($roots)
        ->ignoreDotFiles(false)
        ->path('/(^|\/)(seeders|factories|seeds|migrations)\//i');

    return iterator_to_array($finder, false);
}

/**
 * File di dati di test (fixture) sotto le radici date.
 *
 * @param  list<string>  $roots
 * @return list<SplFileInfo>
 */
function datiTestFixtureFiles(array $roots): array
{
    // Qualsiasi estensione e qualsiasi cartella fixture, ovunque stia:
    // un estratto di produzione in dati.yaml o in __fixtures__/dati.php
    // e' lo stesso rischio di uno in Fixtures/dati.csv.
    $finder = (new Finder)
        ->files()
        ->in($roots)
        ->ignoreDotFiles(false)
        ->path('/(^|\/)(fixtures|__fixtures__|fixture)\//i');

    return iterator_to_array($finder, false);
}

/**
 * Indirizzi email con dominio non riservato nei file dati.
 *
 * @param  iterable<SplFileInfo>  $files
 * @return list<string>
 */
function datiTestEmailOffenders(iterable $files, bool $allowExampleIt = false): array
{
    // Ancorato in coda: il dominio riservato deve essere quello
    // registrabile. Senza ancora, un indirizzo con example.com o .test
    // come sottodominio di un dominio vero passava per riservato.
    $allowed = $allowExampleIt
        ? '/@(?:[a-z0-9-]+\.)*example\.(?:com|net|org|it)$|@(?:[a-z0-9-]+\.)+(?:test|example|invalid|localhost)$/i'
        : '/@(?:[a-z0-9-]+\.)*example\.(?:com|net|org)$|@(?:[a-z0-9-]+\.)+(?:test|example|invalid|localhost)$/i';
    $offenders = [];

    foreach ($files as $file) {
        // Concatenazioni e chr(64) non aggirano: 'mario'.'@'.'dominio-vero'
        // torna un indirizzo, anche con virgolette miste, chr esadecimale
        // o ottale, escape \x40 / \u{40} nelle stringhe doppie.
        // Iterata: 'a' . "@" . 'b' ha due giunte e la prima consuma la
        // virgoletta che serve alla seconda.
        $contents = $file->getContents();
        // Dodicesimo giro: email fullwidth (lettere, chiocciola e punto
        // a tutta larghezza) e' lo stesso indirizzo dopo NFKC.
        if (mb_check_encoding($contents, 'UTF-8') && class_exists(Normalizer::class)) {
            $normalized = Normalizer::normalize($contents, Normalizer::FORM_KC);
            $contents = is_string($normalized) ? $normalized : $contents;
        }
        do {
            $prima = $contents;
            $contents = preg_replace("/(['\"])\s*\.\s*(['\"])/", '', $contents);
        } while ($contents !== $prima);
        $contents = preg_replace('/\\\\?chr\s*\(\s*(?:64|0x40|0100)\s*\)/i', '@', $contents);
        // 'utente'.chr(64).'dominio' lascia quote e punti intorno alla @.
        $contents = preg_replace("/(['\"])\s*\.\s*@/", '@', $contents);
        $contents = preg_replace("/@\s*\.\s*(['\"])/", '@', $contents);
        // Nono giro (#172): escape JSON della chiocciola, chiocciola
        // fullwidth e forma [at]/(at) sono la stessa email.
        $contents = str_replace(['\\x40', '\\u{40}', '\\u0040', "\u{FF20}"], '@', $contents);
        $contents = preg_replace('/\s*[\[\(\{]\s*at\s*[\]\)\}]\s*/i', '@', $contents) ?? $contents;
        // Undicesimo giro (#172): email scritta a parole (at/dot,
        // chiocciola/punto) e' lo stesso indirizzo.
        if (preg_match('/\s+(?:at|chiocciola)\s+/i', $contents) === 1
            && preg_match('/\s+(?:dot|punto)\s+/i', $contents) === 1) {
            $contents = preg_replace('/\s+(?:at|chiocciola)\s+/i', '@', $contents) ?? $contents;
            $contents = preg_replace('/\s+(?:dot|punto)\s+/i', '.', $contents) ?? $contents;
        }
        // Entita' HTML e percent-encoding della chiocciola, e indirizzo
        // composto con implode/sprintf da letterali: stessa scrittura.
        $contents = preg_replace('/&#0*64;|&#x0*40;|&commat;|%40/i', '@', $contents) ?? $contents;
        $contents = preg_replace_callback(
            '/\b(?:implode|join)\s*\(\s*([\'"])@\1\s*,\s*\[([^\]]*)\]/',
            static function (array $m): string {
                preg_match_all('/([\'"])((?:(?!\1).)*)\1/', is_string($m[2]) ? $m[2] : '', $parti);

                return implode('@', $parti[2]);
            },
            $contents,
        );
        $contents = preg_replace_callback(
            '/\bsprintf\s*\(\s*([\'"])((?:%s|[^%\'"])*)\1\s*,\s*([^)]*)\)/',
            static function (array $m): string {
                preg_match_all('/([\'"])((?:(?!\1).)*)\1/', is_string($m[3]) ? $m[3] : '', $argomenti);
                $formato = is_string($m[2]) ? $m[2] : '';
                foreach ($argomenti[2] as $argomento) {
                    $pos = strpos($formato, '%s');
                    if ($pos === false) {
                        break;
                    }
                    $formato = substr_replace($formato, $argomento, $pos, 2);
                }

                return $formato;
            },
            $contents,
        );
        // Domini internazionalizzati: una lettera accentata non nasconde
        // l'indirizzo. Su contenuto non UTF-8 si resta all'ASCII.
        // Anche la parte locale quotata: "utente vero"@dominio e' un
        // indirizzo valido, lo spazio non lo nasconde.
        // Sesto giro (#172): l'underscore nel dominio non nasconde
        // l'indirizzo; un'email in base64 e' la stessa scrittura.
        $pattern = mb_check_encoding($contents, 'UTF-8')
            ? '/(?:[\p{L}0-9._%+-]+|"[^"@]+")@[\p{L}0-9._-]+\.[\p{L}]{2,}/u'
            : '/(?:[A-Za-z0-9._%+-]+|"[^"@]+")@[A-Za-z0-9._-]+\.[A-Za-z]{2,}/';
        if (preg_match_all('/[A-Za-z0-9+\/]{16,}={0,2}/', $contents, $encoded) > 0) {
            foreach ($encoded[0] as $token) {
                try {
                    $decoded = base64_decode($token, true);
                } catch (UrlException) {
                    // Non e' base64 valido: non nasconde niente.
                    continue;
                }
                if (ctype_print($decoded)
                    && preg_match($pattern, $decoded, $decodedMatch) === 1
                    && isset($decodedMatch[0])
                    && preg_match($allowed, $decodedMatch[0]) !== 1) {
                    $offenders[] = $file->getRelativePathname().': email base64 '.$decodedMatch[0];
                }
            }
        }
        preg_match_all($pattern, $contents, $matches);
        foreach ($matches[0] as $email) {
            if (preg_match($allowed, $email) !== 1) {
                $offenders[] = $file->getRelativePathname().': '.$email;
            }
        }
    }

    return $offenders;
}

/**
 * Generatori faker di dati plausibili (email, telefoni, IP, domini,
 * identificativi) nei file dati.
 *
 * @param  iterable<SplFileInfo>  $files
 * @return list<string>
 */
function datiTestFakerOffenders(iterable $files): array
{
    $generators = [
        'email' => 'faker email non sicura (usare safeEmail)',
        'ipv4|ipv6' => 'faker IP pubblico plausibile (usare localIpv4)',
        'phoneNumber|mobileNumber|e164PhoneNumber|tollFreePhoneNumber|phoneNumberWithExtension' => 'faker telefono plausibile (usare un numero palesemente finto)',
        // companyEmail/freeEmail generano domini veri come email; url/domainName generano domini
        // plausibili che possono esistere ed essere di qualcuno (webhook/share_url di test verso
        // un dominio vero); creditCardNumber/iban/vatNumber/ssn sono identificativi plausibili.
        'companyEmail|freeEmail' => 'faker email aziendale/libera non sicura (usare safeEmail)',
        'url|domainName' => 'faker URL/dominio plausibile (usare un sottodominio example.test)',
        'creditCardNumber|creditCardDetails|iban|vatNumber|vatId|ssn|swiftBicNumber|bankRoutingNumber' => 'faker identificativo finanziario/fiscale plausibile (usare un valore palesemente finto)',
        'taxId' => 'faker codice fiscale plausibile (usare un valore palesemente finto)',
        'bankAccountNumber' => 'faker conto bancario plausibile (usare un valore palesemente finto)',
        // freeEmailDomain e' un dominio vero senza la parte locale;
        // imageUrl e' un URL esterno come url; macAddress/imei sono
        // identificativi di dispositivo plausibili.
        'freeEmailDomain' => 'faker dominio email vero (usare un sottodominio example.test)',
        'imageUrl' => 'faker URL immagine plausibile (usare un sottodominio example.test)',
        'macAddress|imei' => 'faker identificativo di dispositivo plausibile (usare un valore palesemente finto)',
    ];
    $offenders = [];

    foreach ($files as $file) {
        $contents = $file->getContents();
        // Dodicesimo giro: letterali fullwidth o con omoglifi cirillici
        // sono gli stessi codice fiscale/IBAN/cellulare.
        $normalizedContents = $contents;
        if (mb_check_encoding($normalizedContents, 'UTF-8') && class_exists(Normalizer::class)) {
            $normalized = Normalizer::normalize($normalizedContents, Normalizer::FORM_KC);
            $normalizedContents = is_string($normalized) ? $normalized : $normalizedContents;
        }
        $normalizedContents = strtr($normalizedContents, [
            'а' => 'a', 'е' => 'e', 'о' => 'o', 'р' => 'p', 'с' => 'c', 'х' => 'x', 'у' => 'y', 'і' => 'i',
            'А' => 'A', 'В' => 'B', 'Е' => 'E', 'К' => 'K', 'М' => 'M', 'Н' => 'H', 'О' => 'O', 'Р' => 'P', 'С' => 'C', 'Т' => 'T', 'Х' => 'X',
        ]);
        foreach ($generators as $pattern => $message) {
            // Anche la forma dinamica $faker->{'email'}() e quella con
            // commento $faker->/*x*/email() o ->//nota\nemail().
            $regex = '/->\s*(?:\/\*.*?\*\/\s*|\/\/[^\n]*\n\s*)?(?:\{\s*[\'"](?:'.$pattern.')[\'"]\s*\}|(?:'.$pattern.')\b)/s';
            if (preg_match($regex, $contents) === 1) {
                $offenders[] = $file->getRelativePathname().': '.$message;
            }
        }
        // domainWord().'.'.tld() e' domainName costruito a mano.
        if (preg_match('/->\s*domainWord\b/', $contents) === 1
            && preg_match('/->\s*tld\b/', $contents) === 1) {
            $offenders[] = $file->getRelativePathname().': faker dominio plausibile costruito con domainWord+tld (usare un sottodominio example.test)';
        }
        // Letterali plausibili: un IP pubblico o un cellulare italiano
        // scritti in chiaro in un seeder sono dati da giustificare come
        // quelli generati. Privati, riservati e di documentazione
        // (192.0.2.0/24 e gemelli) restano liberi.
        if (preg_match_all('/\b(?:\d{1,3}\.){3}\d{1,3}\b/', $contents, $ips) > 0) {
            foreach ($ips[0] as $ip) {
                if (datiTestIpPubblico($ip)) {
                    $offenders[] = $file->getRelativePathname().': IP pubblico plausibile letterale '.$ip.' (usare un IP privato o di documentazione)';
                }
            }
        }
        // Nono giro (#172): parentesi, raggruppamento 3-4-3 e fisso
        // con prefisso internazionale sono lo stesso recapito. Il
        // numero tutto-zero con prefisso resta palesemente finto.
        $phoneContents = preg_replace('/(?:\+39|0039)(?:[\s.()-]*0)+\b/', '', $normalizedContents) ?? $normalizedContents;
        if (preg_match('/(?:\+39|0039)[\s.-]?\(?3\d{2}\)?[\s.-]?\d{3,4}[\s.-]?\d{3,4}\b/', $phoneContents) === 1
            || preg_match('/(?:\+39|0039)[\s.-]?0\d{1,3}[\s.-]?\d{6,8}\b/', $phoneContents) === 1
            || preg_match('/[\'"]\(3\d{2}\)[\s.-]?\d{3}[\s.-]?\d{4}[\'"]/', $phoneContents) === 1
            || preg_match('/[\'"]3\d{2}[\s.-]\d{3}[\s.-]\d{4}[\'"]/', $phoneContents) === 1
            || preg_match('/[\'"]3\d{2}[\s.-]\d{4}[\s.-]\d{3}[\'"]/', $phoneContents) === 1
            // Tredicesimo giro: cellulare 3-7 e fisso nudo quotati sono
            // lo stesso recapito delle forme con prefisso internazionale.
            || preg_match('/[\'"]3\d{2}[\s.\/-]\d{7}[\'"]/', $phoneContents) === 1
            || preg_match('/[\'"]0\d{1,3}[\s.-](?:\d{6,8}|\d{3,4}[\s.-]\d{3,4})[\'"]/', $phoneContents) === 1
            || preg_match('/[\'"]3\d{9}[\'"]/', $phoneContents) === 1) {
            $offenders[] = $file->getRelativePathname().': cellulare plausibile letterale (usare un numero palesemente finto)';
        }
        // Codice fiscale e IBAN letterali: identificativi plausibili
        // scritti in chiaro, come quelli generati da faker.
        // Sesto giro (#172): minuscolo e spaziato sono gli stessi letterali.
        // Tredicesimo giro: con omocodia le posizioni cifra portano le
        // lettere LMNPQRSTUV, ed e' lo stesso codice fiscale.
        if (preg_match('/\b[A-Z]{6}[\s._-]?[0-9LMNPQRSTUV]{2}[\s._-]?[A-Z][\s._-]?[0-9LMNPQRSTUV]{2}[\s._-]?[A-Z][\s._-]?[0-9LMNPQRSTUV]{3}[\s._-]?[A-Z]\b/i', $normalizedContents) === 1) {
            $offenders[] = $file->getRelativePathname().': codice fiscale plausibile letterale (usare un valore palesemente finto)';
        }
        // Tredicesimo giro: anche un IBAN non italiano (lunghezze EU
        // note) e' un identificativo bancario plausibile letterale.
        if (preg_match('/\b(?:IT\d{2}(?:[ ._-]?[A-Z0-9]){23}|DE\d{2}(?:[ ._-]?[A-Z0-9]){18}|FR\d{2}(?:[ ._-]?[A-Z0-9]){23}|ES\d{2}(?:[ ._-]?[A-Z0-9]){20}|GB\d{2}(?:[ ._-]?[A-Z0-9]){18}|CH\d{2}(?:[ ._-]?[A-Z0-9]){17}|NL\d{2}(?:[ ._-]?[A-Z0-9]){14}|BE\d{2}(?:[ ._-]?[A-Z0-9]){12}|AT\d{2}(?:[ ._-]?[A-Z0-9]){16})\b/i', $normalizedContents) === 1) {
            $offenders[] = $file->getRelativePathname().': IBAN plausibile letterale (usare un valore palesemente finto)';
        }
        // Quattordicesimo giro (#172): anche un IBAN non italiano e' un
        // identificativo plausibile. Candidati compatti o a gruppi di
        // quattro, confermati dal mod-97: un codice alfanumerico
        // qualunque non viene punito, un conto vero si'.
        $ibanCandidati = [];
        foreach (['/\b[A-Z]{2}\d{2}[A-Z0-9]{11,30}\b/i', '/\b[A-Z]{2}\d{2}(?:[ ._-][A-Z0-9]{4}){2,7}(?:[ ._-][A-Z0-9]{1,4})?\b/i'] as $ibanPattern) {
            if (preg_match_all($ibanPattern, $normalizedContents, $ibanMatch) > 0) {
                $ibanCandidati = [...$ibanCandidati, ...$ibanMatch[0]];
            }
        }
        foreach ($ibanCandidati as $ibanCandidato) {
            if (datiTestIbanPlausibile($ibanCandidato)) {
                $offenders[] = $file->getRelativePathname().': IBAN plausibile letterale (usare un valore palesemente finto)';
            }
        }
        // Quindicesimo giro (#172): carta di pagamento letterale con
        // Luhn valido e' lo stesso identificativo plausibile del
        // generatore creditCardNumber. Solo forma quotata, prima
        // cifra da circuito (2-6); numeri di test pubblicati e Luhn
        // non validi restano liberi.
        if (preg_match_all('/[\'"](\d(?:[ -]?\d){12,18})[\'"]/', $normalizedContents, $carte) > 0) {
            foreach ($carte[1] as $carta) {
                $cifre = (string) preg_replace('/[ -]+/', '', $carta);
                if (datiTestCartaPlausibile($cifre)) {
                    $offenders[] = $file->getRelativePathname().': carta di pagamento plausibile letterale (usare un numero di test pubblicato)';
                }
            }
        }
        // IPv6 pubblico letterale: documentazione (2001:db8::/32),
        // loopback, link-local e unique-local restano liberi.
        if (preg_match_all('/(?<![A-Za-z0-9_:])(?:[0-9a-fA-F]{0,4}:){2,7}[0-9a-fA-F]{0,4}(?![A-Za-z0-9_:])/', $contents, $ipv6s) > 0) {
            foreach ($ipv6s[0] as $ipv6) {
                try {
                    $bin = inet_pton($ipv6);
                } catch (Throwable) {
                    continue;
                }
                $primo = ord($bin[0]);
                $secondo = ord($bin[1]);
                $riservato = $ipv6 === '::1' || $ipv6 === '::'
                    || ($primo === 0x20 && $secondo === 0x01 && ord($bin[2]) === 0x0D && ord($bin[3]) === 0xB8)
                    || ($primo === 0xFE && ($secondo & 0xC0) === 0x80)
                    || ($primo & 0xFE) === 0xFC;
                if (! $riservato) {
                    $offenders[] = $file->getRelativePathname().': IPv6 pubblico plausibile letterale (usare un indirizzo di documentazione)';
                    break;
                }
            }
        }
        // format('email') e parse('{{ email }}') invocano il generatore
        // per nome; {'em'.'ail'} lo compone. Stesso generatore.
        $vietati = 'email|phoneNumber|mobileNumber|e164PhoneNumber|tollFreePhoneNumber|phoneNumberWithExtension|bankRoutingNumber|ipv4|ipv6|companyEmail|freeEmail|freeEmailDomain|url|domainName|creditCardNumber|creditCardDetails|iban|vatNumber|vatId|taxId|bankAccountNumber|ssn|swiftBicNumber|imageUrl|macAddress|imei|name|firstName|firstNameMale|firstNameFemale|lastName|address|streetAddress|streetName|secondaryAddress|buildingNumber|city|postcode|company|jobTitle|dateOfBirth|userName|password';
        if (preg_match_all('/->\s*(?:format|parse)\s*\(\s*([\'"])((?:(?!\1).)*)\1/', $contents, $chiamate, PREG_SET_ORDER) > 0) {
            foreach ($chiamate as $chiamata) {
                if (preg_match('/^(?:'.$vietati.')$/', trim($chiamata[2])) === 1
                    || preg_match('/\{\{\s*(?:'.$vietati.')\b/', $chiamata[2]) === 1) {
                    $offenders[] = $file->getRelativePathname().': faker generatore plausibile via format/parse (usare un valore palesemente finto)';
                }
            }
        }
        // Tredicesimo giro: format('em'.'ail') compone lo stesso nome.
        if (preg_match_all('/->\s*(?:format|parse)\s*\(\s*([\'"])([A-Za-z]+)\1\s*\.\s*([\'"])([A-Za-z]+)\3\s*\)/', $contents, $composte, PREG_SET_ORDER) > 0) {
            foreach ($composte as $composta) {
                if (preg_match('/^(?:'.$vietati.')$/', $composta[2].$composta[4]) === 1) {
                    $offenders[] = $file->getRelativePathname().': faker generatore plausibile via format/parse (usare un valore palesemente finto)';
                }
            }
        }
        if (preg_match_all('/->\s*\{\s*([\'"])([A-Za-z]+)\1\s*\.\s*([\'"])([A-Za-z]+)\3\s*\}/', $contents, $dinamici, PREG_SET_ORDER) > 0) {
            foreach ($dinamici as $dinamico) {
                if (preg_match('/^(?:'.$vietati.')$/', $dinamico[2].$dinamico[4]) === 1) {
                    $offenders[] = $file->getRelativePathname().': faker generatore plausibile dinamico composto (usare un valore palesemente finto)';
                }
            }
        }
        // Persona, luogo e societa' generati: solo con ricevitore faker
        // (fake() o $faker, anche con catene unique()/optional()), cosi'
        // $region->name di un model non viene punito.
        // Nono giro (#172): fake('it_IT') e Factory::create('it_IT')
        // sono lo stesso generatore di fake() senza argomenti.
        $persona = '/(?:\bfaker|\bfake\([^)]*\)|Factory::create\([^)]*\))(?:\s*->\s*\w+\([^)]*\))*\s*->\s*(?:\/\*.*?\*\/\s*)?(name|firstNameMale|firstNameFemale|firstName|lastName|address|streetAddress|streetName|secondaryAddress|buildingNumber|city|postcode|company|jobTitle|dateOfBirth|userName|password)\b/s';
        if (preg_match_all($persona, $contents, $generatori) > 0) {
            foreach ($generatori[1] as $generatore) {
                $offenders[] = $file->getRelativePathname().': faker '.$generatore.' plausibile (usare una lista chiusa palesemente di test)';
            }
        }
        // Sesto giro (#172): un alias di faker non cambia il generatore.
        // Undicesimo giro: nemmeno un alias di alias ($g = $f).
        $aliasVars = [];
        do {
            $prima = count($aliasVars);
            $sorgenti = '\$this->faker|\$faker|fake\([^)]*\)|\\\\?Faker\\\\Factory::create\([^)]*\)|Factory::create\([^)]*\)';
            foreach ($aliasVars as $nota) {
                $sorgenti .= '|'.preg_quote($nota, '/');
            }
            if (preg_match_all('/(\$\w+)\s*=\s*(?:'.$sorgenti.')\s*;/', $contents, $alias) > 0) {
                $aliasVars = array_values(array_unique([...$aliasVars, ...datiTestGruppo($alias, 1)]));
            }
            // Dodicesimo giro: alias via clone, parentesi o ternario e'
            // lo stesso generatore.
            foreach ([
                '/(\$\w+)\s*=\s*clone\s+(?:'.$sorgenti.')\s*;/',
                '/(\$\w+)\s*=\s*\(\s*(?:'.$sorgenti.')\s*\)\s*;/',
                '/(\$\w+)\s*=\s*[^;]*\?\s*(?:'.$sorgenti.')\s*:/',
                '/(\$\w+)\s*=\s*[^;]*\?[^;]*:\s*(?:'.$sorgenti.')\s*;/',
                // Tredicesimo giro: alias via array a un elemento.
                '/(\$\w+)\s*=\s*\[\s*(?:'.$sorgenti.')\s*\]\s*\[\s*0\s*\]\s*;/',
            ] as $aliasPattern) {
                if (preg_match_all($aliasPattern, $contents, $alias) > 0) {
                    $aliasVars = array_values(array_unique([...$aliasVars, ...datiTestGruppo($alias, 1)]));
                }
            }
        } while (count($aliasVars) > $prima);
        foreach ($aliasVars as $variabile) {
            if (preg_match_all('/'.preg_quote($variabile, '/').'\s*->\s*(?:'.$vietati.')\b/', $contents, $viaAlias) > 0) {
                foreach (datiTestGruppo($viaAlias, 0) as $chiamata) {
                    $offenders[] = $file->getRelativePathname().': faker generatore plausibile via alias '.$chiamata.' (usare un valore palesemente finto)';
                }
            }
        }
        // Undicesimo giro (#172): metodo invocato tramite variabile
        // assegnata da letterale ($m = 'email'; $faker->$m()).
        if (preg_match_all('/(\$\w+)\s*=\s*([\'"])([A-Za-z]+)\2\s*;/', $contents, $metodi, PREG_SET_ORDER) > 0) {
            foreach ($metodi as $metodo) {
                if (preg_match('/^(?:'.$vietati.')$/', $metodo[3]) === 1
                    && preg_match('/->\s*'.preg_quote($metodo[1], '/').'\b/', $contents) === 1) {
                    $offenders[] = $file->getRelativePathname().': faker generatore plausibile via metodo variabile (usare un valore palesemente finto)';
                }
            }
        }
        // Dodicesimo giro: metodo variabile composto da concatenazione
        // ($m = 'em'.'ail') e' lo stesso generatore.
        if (preg_match_all('/(\$\w+)\s*=\s*([\'"])([A-Za-z]+)\2\s*\.\s*([\'"])([A-Za-z]+)\4\s*;/', $contents, $metodi, PREG_SET_ORDER) > 0) {
            foreach ($metodi as $metodo) {
                if (preg_match('/^(?:'.$vietati.')$/', $metodo[3].$metodo[5]) === 1
                    && preg_match('/->\s*'.preg_quote($metodo[1], '/').'\b/', $contents) === 1) {
                    $offenders[] = $file->getRelativePathname().': faker generatore plausibile via metodo variabile composto (usare un valore palesemente finto)';
                }
            }
        }
    }

    return $offenders;
}

/** IBAN plausibile: forma paese+controllo+BBAN e mod-97 uguale a 1. */
/**
 * Le catture di un gruppo di `preg_match_all()` (ordine di difetto), solo stringhe: con un
 * pattern composto a runtime le catture arrivano come `array|null`.
 *
 * @return list<string>
 */
function datiTestGruppo(mixed $matches, int $gruppo): array
{
    $valori = is_array($matches) && is_array($matches[$gruppo] ?? null) ? $matches[$gruppo] : [];

    return array_values(array_filter($valori, is_string(...)));
}

function datiTestIbanPlausibile(string $candidato): bool
{
    $iban = strtoupper((string) preg_replace('/[ ._-]+/', '', $candidato));
    if (preg_match('/^[A-Z]{2}\d{2}[A-Z0-9]{11,30}$/', $iban) !== 1) {
        return false;
    }
    $riordinato = substr($iban, 4).substr($iban, 0, 4);
    $resto = 0;
    foreach (str_split($riordinato) as $carattere) {
        $valore = ctype_digit($carattere) ? $carattere : (string) (ord($carattere) - 55);
        foreach (str_split($valore) as $cifra) {
            $resto = ($resto * 10 + (int) $cifra) % 97;
        }
    }

    return $resto === 1;
}

/** Carta plausibile: 13-19 cifre, circuito 2-6, Luhn valido, non un numero di test pubblicato. */
function datiTestCartaPlausibile(string $cifre): bool
{
    $lunghezza = strlen($cifre);
    if ($lunghezza < 13 || $lunghezza > 19 || ! ctype_digit($cifre)
        || ! in_array($cifre[0], ['2', '3', '4', '5', '6'], true)) {
        return false;
    }
    // Numeri di test pubblicati dai circuiti/provider: palesemente finti.
    if (in_array($cifre, [
        '4111111111111111', '4242424242424242', '4000056655665556',
        '378282246310005', '371449635398431', '6011111111111117',
        '6011000990139424', '3530111333300000', '3566002020360505',
        '5555555555554444', '2223003122003222', '6759649826438453',
    ], true)) {
        return false;
    }
    $somma = 0;
    foreach (str_split(strrev($cifre)) as $indice => $carattere) {
        $cifra = (int) $carattere;
        if ($indice % 2 === 1) {
            $cifra *= 2;
            if ($cifra > 9) {
                $cifra -= 9;
            }
        }
        $somma += $cifra;
    }

    return $somma % 10 === 0;
}

/** IP IPv4 pubblico plausibile: fuori da privati, riservati e documentazione. */
function datiTestIpPubblico(string $ip): bool
{
    $ottetti = array_map(intval(...), explode('.', $ip));
    if (count($ottetti) !== 4 || max($ottetti) > 255) {
        return false;
    }
    [$a, $b, $c] = $ottetti;

    return ! (
        $a === 0 || $a === 10 || $a === 127 || $a >= 224
        || ($a === 169 && $b === 254)
        || ($a === 172 && $b >= 16 && $b <= 31)
        || ($a === 192 && $b === 168)
        || ($a === 192 && $b === 0 && $c === 2)
        || ($a === 198 && $b === 51 && $c === 100)
        || ($a === 203 && $b === 0 && $c === 113)
        || ($a === 198 && ($b === 18 || $b === 19))
    );
}

test('seeder e factory dei moduli non contengono indirizzi email veri', function (): void {
    // Anche `laravel/database/` di root: DatabaseSeeder/UserFactory stanno li', fuori dai moduli.
    $files = datiTestSeedFactoryFiles([base_path('Modules'), base_path('database')]);

    expect(datiTestEmailOffenders($files))->toBe([]);
});

/*
 * Anche i file di dati dei test (fixture CSV/JSON/SQL: dove finisce un estratto di produzione "per comodita'") seguono la
 * stessa regola. ADR Quaeris 0252-dati-di-test-solo-sintetici (module_quaeris_fila5#172). Ammesso in piu' dei domini riservati:
 * `example.it`, il dominio di prova gia' usato dalle fixture di import contatti; non e' riservato da RFC 2606, ma il nome dice
 * che e' un esempio. Ogni altro dominio in una fixture e' un indirizzo da giustificare o sostituire.
 */
test('le fixture di dati dei test non contengono indirizzi email veri', function (): void {
    $files = datiTestFixtureFiles([base_path('Modules'), base_path('database')]);

    expect(datiTestEmailOffenders($files, allowExampleIt: true))->toBe([]);
});

/*
 * Il controllo sui letterali non basta (#172, secondo giro): `$faker->email` genera domini veri
 * (gmail e simili) a runtime, quindi un seed di test riempiva il database di indirizzi
 * indistinguibili da dati personali reali pur senza nessun letterale nel codice. Stessa cosa per
 * `phoneNumber()`: numeri plausibili, potenzialmente di persone vere. Le factory usano
 * `safeEmail()` (domini example.* riservati) e telefoni palesemente finti.
 */
test('seeder e factory non generano email o telefoni plausibili con faker', function (): void {
    $files = datiTestSeedFactoryFiles([base_path('Modules'), base_path('database')]);

    expect(datiTestFakerOffenders($files))->toBe([]);
});

/*
 * Test negativi quarto giro: ogni evasione e' piantata in un albero
 * temporaneo con la stessa forma del repository (Modules/ + database/ di
 * root) e deve essere nominata dalla guardia. Gli indirizzi offender sono
 * costruiti per concatenazione: in questo file non sta nessun indirizzo
 * plausibile letterale.
 */

/** @return array{string, string, string} radice, Modules, database di root */
function datiTestFixtureTree(): array
{
    $root = sys_get_temp_dir().'/dati-test-172-'.bin2hex(random_bytes(6));
    mkdir($root.'/Modules/Demo/database/factories', 0777, true);
    mkdir($root.'/Modules/Demo/database/seeders', 0777, true);
    mkdir($root.'/database/factories', 0777, true);
    mkdir($root.'/database/seeders', 0777, true);

    return [$root, $root.'/Modules', $root.'/database'];
}

function datiTestPulisci(string $root): void
{
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST,
    );
    foreach ($it as $file) {
        if ($file instanceof \SplFileInfo) {
            ($file->isLink() || ! $file->isDir()) ? unlink($file->getPathname()) : rmdir($file->getPathname());
        }
    }
    rmdir($root);
}

test('guardia dati test vede root database, seeds e estensione PHP maiuscola', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $bad = 'utente@'.'azienda-'.'reale'.'.it';
        file_put_contents($database.'/seeders/BadSeeder.php', "<?php\n\$email = '{$bad}';\n");
        mkdir($modules.'/Demo/database/seeds', 0777, true);
        file_put_contents($modules.'/Demo/database/seeds/BadSeed.php', "<?php\n\$email = '{$bad}';\n");
        file_put_contents($modules.'/Demo/database/factories/BadFactory.PHP', "<?php\n\$email = '{$bad}';\n");

        $offenders = datiTestEmailOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(3);
    } finally {
        datiTestPulisci($root);
    }
});

test('guardia dati test non si lascia ingannare dal dominio riservato in testa', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        // example.com / .test come sottodominio di un dominio vero: il
        // dominio registrabile e' quello in coda, non quello riservato.
        $bad1 = 'utente@example.com.'.'azienda'.'.it';
        $bad2 = 'utente@foo.test.'.'azienda'.'.it';
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', "<?php\n\$a = '{$bad1}';\n\$b = '{$bad2}';\n");

        $offenders = datiTestEmailOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBe(2);
    } finally {
        datiTestPulisci($root);
    }
});

test('guardia dati test normalizza concatenazioni miste, chr esadecimale ed escape', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $domain = 'azienda'.'.it';
        $code = "<?php\n"
            ."\$a = 'utente' . \"@\" . '{$domain}';\n"
            ."\$b = 'utente'.chr(0x40).'{$domain}';\n"
            ."\$c = \"utente\\x40{$domain}\";\n";
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', $code);

        $offenders = datiTestEmailOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(3);
    } finally {
        datiTestPulisci($root);
    }
});

test('guardia dati test vede generatori faker dinamici, commentati ed equivalenti', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $code = "<?php\n"
            ."\$a = \$faker->{'email'}();\n"
            ."\$b = \$faker->/*x*/phoneNumber();\n"
            ."\$c = \$faker->freeEmailDomain();\n"
            ."\$d = \$faker->imageUrl();\n"
            ."\$e = \$faker->macAddress();\n"
            ."\$f = \$faker->domainWord().'.'.\$faker->tld();\n";
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', $code);

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(6);
    } finally {
        datiTestPulisci($root);
    }
});

test('guardia dati test vede IP pubblico e cellulare plausibili letterali', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $ip = '8.8.'.'8.8';
        $phone = '+39 '.'333 '.'123 '.'4567';
        file_put_contents($modules.'/Demo/database/seeders/BadSeeder.php', "<?php\n\$ip = '{$ip}';\n\$tel = '{$phone}';\n");

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(2);
    } finally {
        datiTestPulisci($root);
    }
});

test('guardia fixture vede __fixtures__, yaml e fixture php', function (): void {
    [$root, $modules] = datiTestFixtureTree();
    try {
        $bad = 'utente@'.'azienda-'.'reale'.'.it';
        mkdir($modules.'/Demo/tests/__fixtures__', 0777, true);
        mkdir($modules.'/Demo/tests/Fixtures', 0777, true);
        file_put_contents($modules.'/Demo/tests/__fixtures__/dati.yaml', "email: {$bad}\n");
        file_put_contents($modules.'/Demo/tests/Fixtures/dati.php', "<?php\nreturn ['email' => '{$bad}'];\n");

        $offenders = datiTestEmailOffenders(datiTestFixtureFiles([$modules]), allowExampleIt: true);

        expect(count($offenders))->toBe(2);
    } finally {
        datiTestPulisci($root);
    }
});

test('guardia dati test lascia passare i valori riservati e palesemente finti', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $code = "<?php\n"
            ."\$a = \$faker->safeEmail();\n"
            ."\$b = 'utente@sub.example.com';\n"
            ."\$c = 'https://'.'slug'.'.example.test/webhook';\n"
            ."\$d = \$faker->localIpv4();\n"
            ."\$e = 'utente.test.1';\n"
            ."\$f = '192.0.2.1';\n"
            ."\$g = '0000000000';\n";
        file_put_contents($modules.'/Demo/database/factories/GoodFactory.php', $code);
        file_put_contents($database.'/seeders/GoodSeeder.php', "<?php\n\$email = 'test@example.com';\n");

        $files = datiTestSeedFactoryFiles([$modules, $database]);

        expect(datiTestEmailOffenders($files))->toBe([])
            ->and(datiTestFakerOffenders($files))->toBe([]);
    } finally {
        datiTestPulisci($root);
    }
});

/*
 * Quinto giro (#172): il quarto guardava email/telefoni/IP/domini, ma
 * una factory che genera nome, cognome, indirizzo, citta', CAP e ragione
 * sociale a runtime simula una persona di produzione allo stesso modo, e
 * format()/parse() di Faker invocano gli stessi generatori per nome.
 * Letterali: codice fiscale, IBAN, cellulare nudo e IPv6 pubblico in un
 * seeder sono dati da giustificare come quelli generati. Gli offender
 * sono costruiti per concatenazione, nessun letterale plausibile qui.
 */

test('quinto giro guardia vede format parse dinamici e commento slash', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $code = "<?php\n"
            ."\$a = \$faker->format('email');\n"
            ."\$b = \$faker->parse('{{ phoneNumber }}');\n"
            ."\$c = \$faker->{'em'.'ail'}();\n"
            ."\$d = \$faker->// nota\nemail();\n";
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', $code);

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(4);
    } finally {
        datiTestPulisci($root);
    }
});

test('quinto giro guardia vede generatori persona luogo e societa', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $code = "<?php\n"
            ."\$a = fake()->name();\n"
            ."\$b = \$this->faker->firstName;\n"
            ."\$c = \$this->faker->unique()->company();\n"
            ."\$d = \$this->faker->address();\n"
            ."\$e = \$this->faker->city();\n"
            ."\$f = \$this->faker->postcode();\n"
            ."\$g = \$this->faker->streetName();\n"
            ."\$h = \$region->name;\n";
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', $code);

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        // Sette generatori faker; $region->name e' un model, non faker.
        expect(count($offenders))->toBe(7);
    } finally {
        datiTestPulisci($root);
    }
});

test('quinto giro guardia vede letterali fiscali bancari e di rete', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $cf = 'RSSMRA'.'80A01'.'H501U';
        $iban = 'IT60'.'X05428'.'11101'.'000000123456';
        $mobile = '333'.'1234567';
        $ipv6 = '2606:4700:4700::'.'1111';
        $code = "<?php\n\$a = '{$cf}';\n\$b = '{$iban}';\n\$c = '{$mobile}';\n\$d = '{$ipv6}';\n";
        file_put_contents($modules.'/Demo/database/seeders/BadSeeder.php', $code);

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(4);
    } finally {
        datiTestPulisci($root);
    }
});

test('quinto giro guardia email vede forme codificate e composte', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $domain = 'azienda'.'.it';
        $code = "<?php\n"
            ."\$a = '\"utente vero\"@{$domain}';\n"
            ."\$b = 'utente&#64;{$domain}';\n"
            ."\$c = 'utente%40{$domain}';\n"
            ."\$d = implode('@', ['utente', '{$domain}']);\n";
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', $code);

        $offenders = datiTestEmailOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(4);
    } finally {
        datiTestPulisci($root);
    }
});

test('quinto giro guardia copre factories ovunque e dati non php', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $bad = 'utente@'.'azienda-'.'reale'.'.it';
        mkdir($modules.'/Demo/app/Factories', 0777, true);
        file_put_contents($modules.'/Demo/app/Factories/BadFactory.php', "<?php\n\$email = '{$bad}';\n");
        file_put_contents($modules.'/Demo/database/seeders/dati.json', json_encode(['email' => $bad]));
        mkdir($database.'/fixtures', 0777, true);
        file_put_contents($database.'/fixtures/dati.csv', "email\n{$bad}\n");

        $seedOffenders = datiTestEmailOffenders(datiTestSeedFactoryFiles([$modules, $database]));
        $fixtureOffenders = datiTestEmailOffenders(datiTestFixtureFiles([$modules, $database]), allowExampleIt: true);

        expect(count($seedOffenders))->toBeGreaterThanOrEqual(2)
            ->and(count($fixtureOffenders))->toBeGreaterThanOrEqual(1);
    } finally {
        datiTestPulisci($root);
    }
});

test('quinto giro valori chiusi e riservati restano liberi', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $code = "<?php\n"
            ."\$a = \$faker->randomElement(['Utente Test Uno', 'Utente Test Due']);\n"
            ."\$b = '0000000000';\n"
            ."\$c = '2001:db8::1';\n"
            ."\$d = \$faker->dateTime()->format('Y-m-d');\n"
            ."\$e = \$region->name;\n"
            ."\$f = '+39 000 0000000';\n";
        file_put_contents($modules.'/Demo/database/factories/GoodFactory.php', $code);

        $files = datiTestSeedFactoryFiles([$modules, $database]);

        expect(datiTestEmailOffenders($files))->toBe([])
            ->and(datiTestFakerOffenders($files))->toBe([]);
    } finally {
        datiTestPulisci($root);
    }
});

/*
 * Sesto giro (#172): taxId e bankAccountNumber sono i generatori it_IT
 * di codice fiscale e conto, firstNameMale/Female e secondaryAddress
 * la stessa persona/indirizzo; un alias di faker non cambia il
 * generatore; CF minuscolo e IBAN spaziato sono gli stessi letterali;
 * dominio con underscore, email in base64, migrazione che semina un
 * utente e dotfile nei seeders non devono evadere la guardia.
 */

test('sesto giro guardia vede generatori fiscali bancari e persona it_IT', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $code = "<?php\n"
            ."\$a = \$faker->taxId();\n"
            ."\$b = \$faker->bankAccountNumber();\n"
            ."\$c = \$faker->vatId();\n"
            ."\$d = \$faker->firstNameMale();\n"
            ."\$e = \$faker->firstNameFemale();\n"
            ."\$f = \$faker->secondaryAddress();\n"
            ."\$g = \$faker->format('taxId');\n";
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', $code);

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(7);
    } finally {
        datiTestPulisci($root);
    }
});

test('sesto giro guardia vede alias faker e letterali fiscali varianti', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $cf = 'rssmra'.'80a01'.'h501u';
        $iban = 'it60 '.'x05428 '.'11101 '.'000000123456';
        $code = "<?php\n"
            ."\$f = \$this->faker;\n"
            ."\$a = \$f->name();\n"
            ."\$b = \$f->email();\n"
            ."\$c = '{$cf}';\n"
            ."\$d = '{$iban}';\n";
        file_put_contents($modules.'/Demo/database/seeders/BadSeeder.php', $code);

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(4);
    } finally {
        datiTestPulisci($root);
    }
});

test('sesto giro guardia email vede underscore base64 migrazioni e dotfile', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $domain = 'azienda'.'_reale'.'.it';
        $bad = 'utente@'.'azienda-'.'reale'.'.it';
        $encoded = base64_encode($bad);
        mkdir($modules.'/Demo/database/migrations', 0777, true);
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', "<?php\n\$a = 'utente@{$domain}';\n\$b = '{$encoded}';\n");
        file_put_contents($modules.'/Demo/database/migrations/2026_01_01_000001_seed_admin.php', "<?php\n\$email = '{$bad}';\n");
        file_put_contents($modules.'/Demo/database/seeders/.dati.json', json_encode(['email' => $bad]));

        $offenders = datiTestEmailOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(4);
    } finally {
        datiTestPulisci($root);
    }
});

/*
 * Nono giro (#172): fake() con locale, Factory::create() e alias da
 * fake(locale) sono lo stesso generatore persona; tollFree,
 * phoneNumberWithExtension e bankRoutingNumber sono telefono/conto
 * plausibili come quelli gia' guardati. Escape JSON della
 * chiocciola, chiocciola fullwidth e forma [at] sono la stessa
 * email; telefoni con parentesi/raggruppamento diverso o fisso con
 * prefisso internazionale, codice fiscale spaziato e IBAN con
 * trattini sono gli stessi letterali.
 */

test('nono giro guardia vede fake con locale factory create e generatori equivalenti', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $code = "<?php\n"
            ."\$a = fake('it_IT')->name();\n"
            ."\$b = fake('it_IT')->firstName;\n"
            ."\$c = \\Faker\\Factory::create('it_IT')->lastName();\n"
            ."\$f = fake('it_IT');\n"
            ."\$d = \$f->city();\n";
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', $code);
        // Un offender per pattern e per file: generatori equivalenti
        // in file distinti, cosi' ognuno deve essere nominato.
        foreach (['tollFreePhoneNumber', 'phoneNumberWithExtension', 'bankRoutingNumber'] as $index => $generator) {
            file_put_contents(
                $modules."/Demo/database/factories/BadGenerator{$index}Factory.php",
                "<?php\n\$x = \$faker->{$generator}();\n",
            );
        }

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(7);
    } finally {
        datiTestPulisci($root);
    }
});

test('nono giro guardia email vede escape json fullwidth e forma at', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $domain = 'azienda'.'-reale'.'.it';
        file_put_contents(
            $modules.'/Demo/database/seeders/dati.json',
            '{"email":"utente\\u0040'.$domain.'"}',
        );
        $code = "<?php\n"
            ."\$a = 'utente\u{FF20}{$domain}';\n"
            ."\$b = 'utente [at] {$domain}';\n"
            ."\$c = 'utente(at){$domain}';\n";
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', $code);

        $offenders = datiTestEmailOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(4);
    } finally {
        datiTestPulisci($root);
    }
});

test('nono giro guardia vede telefoni varianti codice fiscale spaziato e iban trattini', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $cf = 'RSSMRA '.'80A01 '.'H501U';
        $iban = 'IT60-'.'X05428-'.'11101-'.'000000123456';
        $phones = ['(333) 123 4567', '333 1234 567', '+39 02 12345678'];
        foreach ($phones as $index => $phone) {
            file_put_contents(
                $modules."/Demo/database/seeders/BadPhone{$index}Seeder.php",
                "<?php\n\$tel = '{$phone}';\n",
            );
        }
        file_put_contents(
            $modules.'/Demo/database/seeders/BadFiscalSeeder.php',
            "<?php\n\$a = '{$cf}';\n\$b = '{$iban}';\n",
        );

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(5);
    } finally {
        datiTestPulisci($root);
    }
});

/*
 * Undicesimo giro (#172): codice fiscale e IBAN con punti/underscore
 * sono gli stessi letterali; un alias di alias di faker e un metodo
 * invocato tramite variabile assegnata da letterale sono lo stesso
 * generatore; email scritta a parole (at/dot, chiocciola/punto) e'
 * lo stesso indirizzo.
 */

test('undicesimo giro guardia vede letterali con punti alias a catena e metodo variabile', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $cf = 'RSSMRA.'.'80A01.'.'H501U';
        $iban = 'IT60_'.'X05428_'.'11101_'.'000000123456';
        $code = "<?php\n"
            ."\$a = '{$cf}';\n"
            ."\$b = '{$iban}';\n"
            ."\$f = \$this->faker;\n"
            ."\$g = \$f;\n"
            ."\$c = \$g->name();\n"
            ."\$m = 'email';\n"
            ."\$d = \$faker->\$m();\n";
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', $code);

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(4);
    } finally {
        datiTestPulisci($root);
    }
});

test('undicesimo giro guardia email vede forma a parole at dot e chiocciola punto', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $domain = 'azienda'.'-reale';
        $code = "<?php\n"
            ."\$a = 'utente at {$domain} dot it';\n"
            ."\$b = 'utente chiocciola {$domain} punto it';\n";
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', $code);

        $offenders = datiTestEmailOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(2);
    } finally {
        datiTestPulisci($root);
    }
});

/*
 * Dodicesimo giro (#172): letterali fullwidth o con omoglifi cirillici
 * sono gli stessi codice fiscale/IBAN/cellulare/email; un alias faker
 * via clone, parentesi o ternario e un metodo variabile composto da
 * concatenazione sono lo stesso generatore.
 */

test('dodicesimo giro guardia vede letterali fullwidth e omoglifi', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $cf = "\u{FF32}\u{FF33}\u{FF33}\u{FF2D}\u{FF32}\u{FF21}\u{FF18}\u{FF10}\u{FF21}\u{FF10}\u{FF11}\u{FF28}\u{FF15}\u{FF10}\u{FF11}\u{FF35}";
        $iban = 'IT60'."\u{0425}".'05428'.'11101'.'000000123456';
        $phone = "\u{FF13}\u{FF13}\u{FF13}\u{FF11}\u{FF12}\u{FF13}\u{FF14}\u{FF15}\u{FF16}\u{FF17}";
        $code = "<?php\n\$a = '{$cf}';\n\$b = '{$iban}';\n\$c = '{$phone}';\n";
        file_put_contents($modules.'/Demo/database/seeders/BadSeeder.php', $code);

        $domain = 'azienda'.'-reale';
        $emailCode = "<?php\n\$a = 'utente\u{FF20}{$domain}\u{FF0E}it';\n";
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', $emailCode);

        $files = datiTestSeedFactoryFiles([$modules, $database]);

        expect(count(datiTestFakerOffenders($files)))->toBeGreaterThanOrEqual(3)
            ->and(count(datiTestEmailOffenders($files)))->toBeGreaterThanOrEqual(1);
    } finally {
        datiTestPulisci($root);
    }
});

test('dodicesimo giro guardia vede alias indiretti e metodo variabile composto', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $code = "<?php\n"
            ."\$f = clone \$this->faker;\n"
            ."\$a = \$f->name();\n"
            ."\$g = (\$this->faker);\n"
            ."\$b = \$g->city();\n"
            ."\$h = \$cond ? \$this->faker : fake();\n"
            ."\$c = \$h->company();\n"
            ."\$m = 'em'.'ail';\n"
            ."\$d = \$faker->\$m();\n";
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', $code);

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(4);
    } finally {
        datiTestPulisci($root);
    }
});

/*
 * Tredicesimo giro (#172): codice fiscale con omocodia (lettere al posto
 * delle cifre), IBAN non italiano, fisso nudo e cellulare 3-7, format()
 * composto per concatenazione e alias faker via array sono gli stessi
 * dati plausibili/generatori delle forme gia' guardate.
 */

test('tredicesimo giro guardia vede omocodia iban estero telefoni e alias indiretti', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        // Omocodia: 8->U, 0->L, 1->M, 5->R nelle posizioni cifra.
        $cf = 'RSSMRA'.'UL'.'A'.'LM'.'H'.'RLM'.'U';
        $iban = 'DE89'.'37040044'.'0532013000';
        $code = "<?php\n"
            ."\$a = '{$cf}';\n"
            ."\$b = '{$iban}';\n"
            ."\$c = \$faker->format('em'.'ail');\n"
            ."\$f = [\$this->faker][0];\n"
            ."\$d = \$f->name();\n";
        file_put_contents($modules.'/Demo/database/factories/BadFactory.php', $code);
        $fisso = '06 '.'1234 '.'5678';
        file_put_contents($modules.'/Demo/database/seeders/BadSeeder.php', "<?php\n\$tel = '{$fisso}';\n");
        $mobile = '333 '.'1234567';
        file_put_contents($database.'/seeders/BadSeeder.php', "<?php\n\$tel = '{$mobile}';\n");

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));
        $joined = implode("\n", $offenders);

        expect($joined)->toContain('codice fiscale plausibile letterale')
            ->and($joined)->toContain('IBAN plausibile letterale')
            ->and($joined)->toContain('format/parse')
            ->and($joined)->toContain('via alias')
            ->and(count(array_filter($offenders, static fn (string $o): bool => str_contains($o, 'cellulare plausibile letterale'))))->toBe(2);
    } finally {
        datiTestPulisci($root);
    }
});

/*
 * Quattordicesimo giro (#172): un IBAN non italiano letterale in un
 * seeder e' lo stesso identificativo plausibile di uno italiano; la
 * guardia guardava solo il prefisso IT. Il controllo e' sul mod-97,
 * cosi' un codice alfanumerico qualunque non viene punito.
 */

test('quattordicesimo giro guardia vede iban estero plausibile', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $ibanCompatto = 'DE89'.'37040044'.'0532013000';
        $ibanSpaziato = 'FR14 '.'2004 '.'1010 '.'0505 '.'0001 '.'3M02 '.'606';
        $code = "<?php\n\$a = '{$ibanCompatto}';\n\$b = '{$ibanSpaziato}';\n";
        file_put_contents($modules.'/Demo/database/seeders/BadSeeder.php', $code);

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count($offenders))->toBeGreaterThanOrEqual(2);
    } finally {
        datiTestPulisci($root);
    }
});

/*
 * Quindicesimo giro (#172): una carta di pagamento letterale con
 * checksum Luhn valido in un seeder e' lo stesso identificativo
 * plausibile del generatore faker creditCardNumber gia' guardato.
 * I numeri di test pubblicati dai circuiti e i Luhn non validi
 * restano liberi: un codice numerico qualunque non viene punito.
 */

test('quindicesimo giro guardia vede carta di pagamento letterale', function (): void {
    [$root, $modules, $database] = datiTestFixtureTree();
    try {
        $cartaSpaziata = '4539 '.'1488 '.'0343 '.'6467';
        $cartaCompatta = '45391488'.'03436467';
        $cartaTest = '4242 '.'4242 '.'4242 '.'4242';
        $nonCarta = '4539 '.'1488 '.'0343 '.'6468';
        $code = "<?php\n\$a = '{$cartaSpaziata}';\n\$b = '{$cartaCompatta}';\n"
            ."\$c = '{$cartaTest}';\n\$d = '{$nonCarta}';\n";
        file_put_contents($modules.'/Demo/database/seeders/BadSeeder.php', $code);

        $offenders = datiTestFakerOffenders(datiTestSeedFactoryFiles([$modules, $database]));

        expect(count(array_filter(
            $offenders,
            static fn (string $o): bool => str_contains($o, 'carta di pagamento plausibile letterale'),
        )))->toBe(2);
    } finally {
        datiTestPulisci($root);
    }
});
