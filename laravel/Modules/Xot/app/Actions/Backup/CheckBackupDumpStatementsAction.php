<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * Guardia sulle istruzioni di un dump, prima che arrivi a `mysql`
 * (module_quaeris_fila5#169, terzo giro QA avversaria).
 *
 * Un dump di spatie/mysqldump parla solo del database scelto: nomi di tabella
 * non qualificati, nessun `USE`, nessun `CREATE/DROP DATABASE`. La guardia
 * precedente cercava quelle istruzioni solo a inizio riga, quindi bastava
 * scriverle dopo un punto e virgola sulla stessa riga, qualificare la tabella
 * con un altro schema (`CREATE TABLE altro.t`) o nasconderle in un commento
 * eseguibile MySQL (commento eseguibile con USE) per uscire dal bersaglio —
 * nel ripristino di prova (#170) dal database `*_restore_test`, in quello
 * reale dal database confermato dall'operatore.
 *
 * Qui il dump si legge come lo legge MySQL, a pezzi e senza tenerlo in
 * memoria: stringhe, identificatori tra backtick, commenti e commenti
 * eseguibili sono riconosciuti (un `USE` dentro un dato inserito non e'
 * un'istruzione, un `USE` dentro un commento eseguibile si'), e si rifiuta cio' che
 * esce dal database scelto: `USE`, `CREATE/DROP/ALTER DATABASE|SCHEMA|USER`,
 * `GRANT`/`REVOKE`, `SET GLOBAL`, file in lettura/scrittura
 * (`INFILE`/`OUTFILE`/`DUMPFILE`) e ogni oggetto bersaglio qualificato con
 * uno schema (`altro.tabella`) dopo `TABLE`, `VIEW`, `TRIGGER`, `FROM`,
 * `JOIN`, `INTO`, `REFERENCES`, `UPDATE`, `CALL` e simili. Gli alias di
 * colonna (`a.id`), `NEW`/`OLD` nei trigger e i nomi tra backtick restano
 * legittimi, come li scrive mysqldump.
 *
 * Quarto giro QA avversaria (#169): il terzo giro guardava l'inizio
 * dell'istruzione, quindi uscivano dal database un `USE` dopo
 * `DELIMITER $$` (il separatore del client non e' `;` e lo scanner non
 * vedeva piu' inizi di istruzione), un `INSERT INTO altro.t`/`UPDATE
 * altro.t`/`CALL altro.p` nel corpo di trigger, procedure ed eventi, lo
 * SQL dinamico (`PREPARE`/`EXECUTE`), i commenti eseguibili MariaDB
 * (`/*M!...* /`), gli schemi con unicode o che cominciano per cifra, i nomi
 * qualificati tra virgolette doppie e le istruzioni di server (`FLUSH`,
 * `RESET`, `BINLOG`, `SET PERSIST_ONLY`, `CREATE TABLESPACE`...). Ora
 * `DELIMITER` ammette solo `;`/`;;` (come scrive mysqldump), `INTO`,
 * `UPDATE`, `CALL` e `TRUNCATE` introducono un bersaglio ovunque, e
 * `createTableCount()` conta solo le `CREATE TABLE` vere: quelle in
 * commento, in stringa o nel corpo di una procedura non sono tabelle
 * ripristinate e non devono far passare un dry-run vuoto.
 *
 * Quinto giro QA avversaria (#169/#170): il dump entra nel client `mysql`,
 * quindi anche i suoi comandi sono eseguibili (`\!` shell, `source`,
 * `system`, `connect`): un backslash fuori da stringa o un comando client a
 * inizio istruzione sono rifiutati. Una funzione qualificata con un altro
 * schema (`altro.f()`) gira con i diritti del definer e un nome in tre parti
 * (`altro.t.col`) legge fuori dal database scelto: rifiutati entrambi, gli
 * alias `a.id` e `NEW.x` restano legittimi. `LOAD_FILE` e le UDF caricate
 * con `SONAME` leggono il filesystem del server. Nel corpo singolo di
 * eventi/procedure e dopo THEN/ELSE/DO valgono gli stessi divieti di inizio
 * istruzione (`SET GLOBAL`, `FLUSH`, `LOAD`, ...). `tableNames()` espone i
 * nomi delle CREATE TABLE vere e persistenti (le temporanee spariscono a
 * fine sessione e non provano un ripristino): e' l'evidenza post-ripristino,
 * senza regex che contano CREATE citate in commenti o stringhe.
 *
 * Cluster AO QA avversaria (#169): `SET sql_mode = @x` aggirava il controllo
 * sul letterale quando `@x` era stata assegnata prima con
 * `NO_BACKSLASH_ESCAPES`/`ANSI_QUOTES` (o mai assegnata, o da SELECT INTO):
 * il server chiude le stringhe dove la guardia le vede ancora aperte.
 * Ora una variabile applicata a sql_mode deve essere dimostrata nel dump:
 * assegnata da `@@SQL_MODE` (il `@OLD_SQL_MODE` di mysqldump) o da una
 * variabile a sua volta dimostrata, e mai riassegnata ad altro.
 *
 * Cluster CC QA avversaria (#169): MySQL concatena i letterali stringa
 * adiacenti, quindi `SET sql_mode = 'ANSI_' 'QUOTES'` applicava il modo
 * pericoloso mentre la guardia aveva letto solo il primo letterale. Ora
 * il valore si accumula finche' arrivano letterali adiacenti (commenti e
 * introduttore charset compresi) e si giudica la concatenazione intera.
 *
 * Cluster BE QA avversaria (#169): lo stesso aggiramento con `sql_mode`
 * tra backtick, variabile utente quotata (variabile quotata con backtick o apici), letterale
 * esadecimale e `SET sql_mode` nel corpo singolo di routine/evento (dove
 * l'istruzione non e' la prima del dump); `STRAIGHT_JOIN` qualificato,
 * `PREPARE` dopo `REPEAT` e il comando client `print` non erano visti.
 *
 * Cluster CU QA avversaria (#169): la variabile quotata con apici
 * (@'x') entrava nella provenienza sql_mode, quella tra backtick
 * (@`x`) no: una variabile dimostrata da @@SQL_MODE poteva essere
 * riassegnata con @`x` (SET o SELECT ... INTO) a un letterale che
 * cambia la lettura delle stringhe e poi applicata senza rifiuto.
 * Ora @`x` ha la stessa provenienza di @x e @'x', in assegnazione,
 * in INTO e come valore assegnato (anche @@`sql_mode`).
 */
final class CheckBackupDumpStatementsAction
{
    use QueueableAction;

    private string $mode = 'normal';

    private bool $inExecComment = false;

    private bool $escapeNext = false;

    private bool $quotePending = false;

    private string $pending = '';

    private string $word = '';

    private string $ident = '';

    private ?string $statementFirst = null;

    private int $statementTokens = 0;

    private ?string $previousWord = null;

    private bool $pendingTarget = false;

    private bool $awaitingDot = false;

    private bool $seenTable = false;

    private bool $seenTrigger = false;

    private bool $seenIndex = false;

    private bool $seenRename = false;

    private bool $inFromClause = false;

    private int $fromDepth = 0;

    private int $parenDepth = 0;

    private ?string $previousSymbol = null;

    private bool $expectingDelimiter = false;

    private string $delimiterBuffer = '';

    private int $createTableCount = 0;

    private bool $createTableCounted = false;

    private int $bodyDepth = 0;

    private bool $beginPending = false;

    private bool $endPending = false;

    private bool $explainPending = false;

    private bool $renamePending = false;

    private bool $sqlModePending = false;

    private bool $sqlModeConcatPending = false;

    private string $sqlModeAccumulated = '';

    private string $stringContent = '';

    private bool $captureString = false;

    private bool $stringOverflow = false;

    private bool $stringDotPending = false;

    private int $atSigns = 0;

    /** @var list<string> */
    private array $tableNames = [];

    private bool $createNamePending = false;

    private bool $createQualifiedPending = false;

    private bool $createNameAwaitingDot = false;

    private ?string $lastCapturedTable = null;

    private bool $dotPending = false;

    private ?string $afterDotName = null;

    private bool $setContextPending = false;

    /** @var array<string, true> variabili utente dimostrate uguali a @@SQL_MODE */
    private array $sqlModeVars = [];

    private ?string $assignVar = null;

    private ?string $assignValuePending = null;

    /**
     * Con $confine=false la guardia non rifiuta: serve solo a estrarre i nomi
     * delle tabelle attese da un dump gia' confinato dal chiamante
     * (GetBackupDumpTableNamesAction). Il ripristino usa sempre confine=true.
     */
    public function __construct(private readonly bool $confine = true) {}

    /**
     * @param  iterable<int, string>  $chunks  pezzi decompressi del dump, in ordine
     *
     * @throws \RuntimeException se un'istruzione esce dal database scelto o il dump e' incompleto
     */
    public function execute(iterable $chunks): void
    {
        $guard = new self;
        foreach ($chunks as $chunk) {
            $guard->feed($chunk);
        }
        $guard->finish();
    }

    /** @throws \RuntimeException */
    public function feed(string $chunk): void
    {
        $length = \strlen($chunk);
        for ($i = 0; $i < $length; $i++) {
            // Vie rapide per i tratti lunghi (dati inseriti, parole): la
            // semantica resta quella di consume(), carattere per carattere
            // solo dove lo stato puo' cambiare.
            if (! $this->expectingDelimiter && ! $this->quotePending && ! $this->escapeNext && $this->pending === '') {
                if ($this->mode === 'single' || $this->mode === 'double') {
                    $quote = $this->mode === 'single' ? "'" : '"';
                    $run = strcspn($chunk, $quote.'\\', $i);
                    if ($this->captureString && $run > 0) {
                        $this->appendStringContent(substr($chunk, $i, $run));
                    }
                    $i += $run;
                    if ($i >= $length) {
                        break;
                    }
                } elseif ($this->mode === 'backtick') {
                    $run = strcspn($chunk, '`', $i);
                    $this->ident .= substr($chunk, $i, $run);
                    $i += $run;
                    if ($i >= $length) {
                        break;
                    }
                } elseif ($this->mode === 'line') {
                    $newline = strpos($chunk, "\n", $i);
                    if ($newline === false) {
                        break;
                    }
                    $i = $newline;
                } elseif ($this->mode === 'block') {
                    $end = strpos($chunk, '*/', $i);
                    if ($end === false) {
                        // L'ultimo carattere puo' essere lo '*' di chiusura a cavallo.
                        $this->pending = str_ends_with($chunk, '*') ? 'star' : '';
                        break;
                    }
                    $i = $end + 1;
                    $this->mode = 'normal';

                    continue;
                } elseif ($this->mode === 'normal') {
                    $run = strspn($chunk, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789_$', $i);
                    if ($run > 0) {
                        $this->word .= substr($chunk, $i, $run);
                        $i += $run - 1;

                        continue;
                    }
                    if (ctype_space($chunk[$i])) {
                        $this->flushWord();
                        $i += strspn($chunk, " \t\r\n", $i) - 1;

                        continue;
                    }
                }
            }
            $this->consume($chunk[$i]);
        }
    }

    /** CREATE TABLE vere e persistenti viste finora (non in commento, stringa, corpo di routine o temporanee). */
    public function createTableCount(): int
    {
        return $this->createTableCount;
    }

    /**
     * Nomi delle CREATE TABLE vere e persistenti, in ordine, senza duplicati:
     * l'evidenza da confrontare col bersaglio dopo il ripristino (#170).
     *
     * @return list<string>
     */
    public function tableNames(): array
    {
        return $this->tableNames;
    }

    /** @throws \RuntimeException */
    public function finish(): void
    {
        if ($this->quotePending) {
            $this->quotePending = false;
            $this->closeQuote();
        }
        if ($this->mode === 'single' || $this->mode === 'double' || $this->mode === 'backtick' || $this->mode === 'block') {
            throw new \RuntimeException('Dump incompleto: stringa, identificatore o commento non chiuso, non si ripristina.');
        }
        if ($this->inExecComment) {
            throw new \RuntimeException('Dump incompleto: commento eseguibile non chiuso, non si ripristina.');
        }
        $this->flushWord();
        if ($this->expectingDelimiter) {
            $this->finishDelimiter();
        }
    }

    /**
     * DELIMITER e' un comando del client mysql, non SQL: mysqldump lo usa
     * solo come `DELIMITER ;;` intorno a trigger e routine, poi `DELIMITER ;`.
     * Qualunque altro delimitatore ($$, //) cambia dove finisce un'istruzione
     * per il client ma non per questa guardia: `USE altro $$` passerebbe come
     * parola in mezzo a un'altra istruzione. Fail-closed: si rifiuta il dump
     * (quarto giro #170).
     */
    private function finishDelimiter(): void
    {
        $delimiter = trim($this->delimiterBuffer);
        $this->expectingDelimiter = false;
        $this->delimiterBuffer = '';
        if (! \in_array($delimiter, [';', ';;'], true)) {
            $this->reject('DELIMITER '.$delimiter);
        }
        $this->statementFirst = null;
        $this->statementTokens = 0;
        $this->previousWord = null;
        $this->previousSymbol = null;
        $this->pendingTarget = false;
        $this->awaitingDot = false;
    }

    private function consume(string $char): void
    {
        if ($this->quotePending) {
            $this->quotePending = false;
            $quote = match ($this->mode) {
                'single' => "'",
                'double' => '"',
                default => '`',
            };
            if ($char === $quote) {
                if ($this->mode === 'backtick') {
                    $this->ident .= '`';
                }

                return;
            }
            $this->closeQuote();
            // Il carattere corrente appartiene gia' al codice: si riprocessa sotto.
        }

        if ($this->mode === 'single' || $this->mode === 'double') {
            if ($this->escapeNext) {
                $this->escapeNext = false;
                if ($this->captureString) {
                    $this->appendStringContent($char);
                }

                return;
            }
            if ($char === '\\') {
                $this->escapeNext = true;
                if ($this->captureString) {
                    $this->appendStringContent($char);
                }

                return;
            }
            if (($this->mode === 'single' && $char === "'") || ($this->mode === 'double' && $char === '"')) {
                $this->quotePending = true;
            }

            return;
        }

        if ($this->mode === 'backtick') {
            if ($char === '`') {
                $this->quotePending = true;
            } else {
                $this->ident .= $char;
            }

            return;
        }

        if ($this->mode === 'line') {
            if ($char === "\n") {
                $this->mode = 'normal';
            }

            return;
        }

        if ($this->mode === 'block') {
            if ($this->pending === 'star' && $char === '/') {
                $this->pending = '';
                $this->mode = 'normal';
            } else {
                $this->pending = $char === '*' ? 'star' : '';
            }

            return;
        }

        $this->consumeCode($char);
    }

    private function closeQuote(): void
    {
        if ($this->mode === 'backtick') {
            $ident = $this->ident;
            $this->ident = '';
            $this->mode = 'normal';
            $this->processToken('ident', $ident);

            return;
        }
        $this->mode = 'normal';
        $content = $this->captureString ? $this->stringContent : '';
        $this->captureString = false;
        $this->stringContent = '';
        $this->processToken('string', $content);
    }

    private function appendStringContent(string $text): void
    {
        if (\strlen($this->stringContent) + \strlen($text) > 512) {
            $this->stringOverflow = true;
            $text = substr($text, 0, max(0, 512 - \strlen($this->stringContent)));
        }
        $this->stringContent .= $text;
    }

    private function consumeCode(string $char): void
    {
        if ($this->expectingDelimiter) {
            if ($char === "\n") {
                $this->finishDelimiter();
            } else {
                $this->delimiterBuffer .= $char;
            }

            return;
        }

        // Sequenze di apertura commento, anche a cavallo di due pezzi.
        if ($this->pending === 'dash') {
            $this->pending = $char === '-' ? 'dashdash' : '';
            if ($this->pending === 'dashdash') {
                return;
            }
        } elseif ($this->pending === 'dashdash') {
            $this->pending = '';
            if (ctype_space($char)) {
                $this->mode = 'line';

                return;
            }
        } elseif ($this->pending === 'slash') {
            if ($char === '*') {
                $this->pending = 'slashstar';

                return;
            }
            $this->pending = '';
        } elseif ($this->pending === 'slashstar') {
            $this->pending = '';
            if ($char === '!') {
                $this->inExecComment = true;

                return;
            }
            if ($char === 'M') {
                // Commento eseguibile MariaDB /*M!...*/: lo esegue il server,
                // quindi lo scanner lo legge come codice, non come commento.
                $this->pending = 'slashstarm';

                return;
            }
            $this->mode = 'block';
            $this->pending = $char === '*' ? 'star' : '';

            return;
        } elseif ($this->pending === 'slashstarm') {
            $this->pending = '';
            if ($char === '!') {
                $this->inExecComment = true;

                return;
            }
            $this->mode = 'block';
            $this->pending = $char === '*' ? 'star' : '';

            return;
        } elseif ($this->pending === 'star') {
            $this->pending = '';
            if ($char === '/' && $this->inExecComment) {
                $this->inExecComment = false;

                return;
            }
            $this->processToken('symbol', '*');
        }

        if (ctype_alnum($char) || $char === '_' || $char === '$' || \ord($char) >= 0x80) {
            $this->word .= $char;

            return;
        }

        $this->flushWord();

        if ($this->expectingDelimiter) {
            // Il carattere che ha chiuso la parola DELIMITER e' gia' parte
            // del delimitatore dichiarato (es. `DELIMITER;;` senza spazio).
            if ($char === "\n") {
                $this->finishDelimiter();
            } else {
                $this->delimiterBuffer .= $char;
            }

            return;
        }

        match ($char) {
            "'" => $this->mode = 'single',
            '"' => $this->mode = 'double',
            '`' => $this->mode = 'backtick',
            '#' => $this->mode = $this->inExecComment ? 'normal' : 'line',
            '\\' => $this->reject('comando client mysql (backslash: shell, source, connect)'),
            '-' => $this->pending = 'dash',
            '/' => $this->pending = 'slash',
            '*' => $this->pending = $this->inExecComment ? 'star' : '',
            default => $this->processToken('symbol', $char),
        };
        if ($char === '*' && ! $this->inExecComment) {
            $this->processToken('symbol', '*');
        }
        if ($char === "'" || $char === '"') {
            // Il contenuto serve solo a controllare SET sql_mode: catturarlo
            // sempre terrebbe in memoria ogni dato inserito del dump.
            $this->captureString = $this->sqlModePending || $this->sqlModeConcatPending;
            $this->stringContent = '';
            $this->stringOverflow = false;
        }
    }

    private function flushWord(): void
    {
        if ($this->word === '') {
            return;
        }
        $word = $this->word;
        $this->word = '';
        // Numeri e versioni dei commenti eseguibili non sono parole. Un nome
        // che comincia per cifra ma contiene lettere (1altro) e' invece un
        // identificatore MySQL: ignorarlo lasciava passare 1altro.t.
        if (ctype_digit($word)
            || preg_match('/^0[xX][0-9a-fA-F]+$/', $word) === 1
            || preg_match('/^0[bB][01]+$/', $word) === 1
            || preg_match('/^\d+[eE]\d+$/', $word) === 1) {
            // Cluster BE: un letterale numerico/esadecimale applicato a
            // sql_mode e' una stringa travestita, non una misura.
            if ($this->sqlModePending) {
                $this->reject('SET sql_mode da letterale numerico');
            }
            if ($this->assignValuePending !== null) {
                unset($this->sqlModeVars[strtoupper($this->assignValuePending)]);
                $this->assignValuePending = null;
            }

            return;
        }
        $this->processToken('word', $word);
    }

    private function processToken(string $type, string $value): void
    {
        if ($type === 'symbol') {
            $this->processSymbol($value);

            return;
        }

        if ($type === 'string') {
            if ($this->assignValuePending !== null) {
                unset($this->sqlModeVars[strtoupper($this->assignValuePending)]);
                $this->assignValuePending = null;
            }
            if ($this->atSigns === 1) {
                // Cluster BE: variabile utente quotata (@'x'): il nome sta
                // nella stringa, la provenienza si giudica come @x.
                if ($this->sqlModePending) {
                    if (! isset($this->sqlModeVars[strtoupper($value)])) {
                        $this->reject('SET sql_mode da variabile non dimostrata');
                    }
                    $this->sqlModePending = false;
                } elseif ($this->previousWord === 'INTO') {
                    unset($this->sqlModeVars[strtoupper($value)]);
                    $this->assignVar = null;
                } else {
                    $this->assignVar = $value;
                }
            } elseif ($this->sqlModePending || $this->sqlModeConcatPending) {
                // Un sql_mode che cambia come si leggono le stringhe cambia
                // anche cio' che questa guardia ha gia' letto: fail-closed.
                // Cluster CC: MySQL concatena i letterali adiacenti, quindi
                // si giudica l'accumulato e si resta in attesa del prossimo
                // letterale finche' un altro token non chiude il valore.
                $this->sqlModeAccumulated .= $value;
                if ($this->stringOverflow
                    || \strlen($this->sqlModeAccumulated) > 512
                    || preg_match('/ANSI_QUOTES|NO_BACKSLASH_ESCAPES/i', $this->sqlModeAccumulated) === 1) {
                    $this->reject('SET sql_mode che cambia la lettura delle stringhe');
                }
                $this->sqlModePending = false;
                $this->sqlModeConcatPending = true;
            }
            $this->pendingTarget = false;
            $this->awaitingDot = false;
            $this->dotPending = false;
            $this->afterDotName = null;
            $this->previousWord = null;
            $this->previousSymbol = null;
            $this->atSigns = 0;
            // "altro"."t" e' un nome qualificato sotto ANSI_QUOTES: una
            // stringa seguita da un punto non e' SQL valido in nessun modo.
            $this->stringDotPending = true;

            return;
        }

        if ($this->sqlModeConcatPending && ! ($type === 'word' && str_starts_with($value, '_'))) {
            $this->sqlModeConcatPending = false;
            $this->sqlModeAccumulated = '';
        }
        $upper = $type === 'word' ? strtoupper($value) : null;
        $atSigns = $this->atSigns;
        $this->atSigns = 0;
        $this->stringDotPending = false;

        // Cluster AO: provenienza delle variabili utente per sql_mode.
        // RHS di un'assegnazione: dimostrata solo da @@SQL_MODE o da una
        // variabile gia' dimostrata; ogni altro valore la macchia.
        $isAssignValue = $this->assignValuePending !== null;
        if ($isAssignValue) {
            $target = strtoupper((string) $this->assignValuePending);
            if (($atSigns === 2 && $upper === 'SQL_MODE')
                || ($atSigns === 1 && isset($this->sqlModeVars[strtoupper($value)]))) {
                $this->sqlModeVars[$target] = true;
            } else {
                unset($this->sqlModeVars[$target]);
            }
            $this->assignValuePending = null;
        } elseif ($atSigns === 1 && ! $this->dotPending) {
            if ($this->previousWord === 'INTO') {
                // SELECT ... INTO @x: il valore viene dai dati, non e'
                // dimostrato niente.
                unset($this->sqlModeVars[strtoupper($value)]);
                $this->assignVar = null;
            } else {
                $this->assignVar = $value;
            }
        }

        // Nome qualificato: dopo il punto, una parentesi aperta e' una
        // funzione di un altro schema (gira coi diritti del definer), un
        // secondo punto e' un nome in tre parti. Alias a.id e NEW.x no.
        if ($this->dotPending) {
            $this->afterDotName = $value;
            $this->dotPending = false;
        } else {
            $this->afterDotName = null;
        }

        if ($this->createQualifiedPending) {
            // CREATE TABLE altro.t: il nome atteso e' t (in confine la
            // guardia ha gia' rifiutato al punto; in estrazione si registra).
            if ($this->lastCapturedTable !== null) {
                $this->tableNames = array_values(array_filter(
                    $this->tableNames,
                    fn (string $name): bool => $name !== $this->lastCapturedTable,
                ));
            }
            if (! \in_array($value, $this->tableNames, true)) {
                $this->tableNames[] = $value;
            }
            $this->lastCapturedTable = $value;
            $this->createQualifiedPending = false;
            $this->createNameAwaitingDot = false;
        } elseif ($this->createNamePending
            && ! ($upper !== null && \in_array($upper, ['IF', 'NOT', 'EXISTS'], true))) {
            if (! \in_array($value, $this->tableNames, true)) {
                $this->tableNames[] = $value;
            }
            $this->lastCapturedTable = $value;
            $this->createNamePending = false;
            $this->createNameAwaitingDot = true;
        }

        // BEGIN/END di corpo routine: la parola dopo decide (BEGIN
        // TRANSACTION non apre un corpo, END IF non lo chiude).
        if ($this->beginPending) {
            $this->beginPending = false;
            if (! \in_array($upper, ['TRANSACTION', 'WORK'], true)) {
                $this->bodyDepth++;
            }
        }
        if ($this->endPending) {
            $this->endPending = false;
            if (! \in_array($upper, ['IF', 'CASE', 'LOOP', 'WHILE', 'REPEAT'], true)
                && $this->bodyDepth > 0) {
                $this->bodyDepth--;
            }
        }

        if ($this->statementFirst === 'DELIMITER' && $this->statementTokens >= 1) {
            // Il separatore del client diverso da ; nasconde gli inizi di
            // istruzione allo scanner: mysqldump scrive solo ; e ;;.
            $this->reject('DELIMITER diverso da ;');
        }

        if ($this->sqlModePending && $upper !== null && $atSigns === 1) {
            // Cluster AO: da variabile solo se dimostrata uguale a
            // @@SQL_MODE nel dump (il ripristino di mysqldump); assegnata
            // da letterale, da SELECT INTO o mai vista e' un aggiramento.
            if (! isset($this->sqlModeVars[strtoupper($value)])) {
                $this->reject('SET sql_mode da variabile non dimostrata');
            }
            $this->sqlModePending = false;
        }
        if ($this->sqlModePending && $upper !== null && $atSigns === 0
            && ! \in_array($upper, ['SESSION', 'GLOBAL', 'LOCAL', 'PERSIST', 'PERSIST_ONLY', 'SQL_MODE', 'N'], true)
            && ! str_starts_with($value, '_')) {
            $this->reject('SET sql_mode costruito a runtime');
        }
        if ($type === 'ident') {
            // Cluster BE: `sql_mode` tra backtick e variabile quotata
            // @`x` sono lo stesso sql_mode/variabile senza backtick.
            $identUpper = strtoupper($value);
            // Cluster CU: @`x` entra nella provenienza come @x/@'x':
            // come valore assegnato dimostra solo se gia' dimostrata
            // (o @@`sql_mode`), in INTO macchia, altrimenti e' il
            // bersaglio di un'assegnazione da giudicare al simbolo =.
            if ($this->assignValuePending !== null) {
                $target = strtoupper($this->assignValuePending);
                if (($atSigns === 2 && $identUpper === 'SQL_MODE')
                    || ($atSigns === 1 && isset($this->sqlModeVars[$identUpper]))) {
                    $this->sqlModeVars[$target] = true;
                } else {
                    unset($this->sqlModeVars[$target]);
                }
                $this->assignValuePending = null;
            } elseif ($atSigns === 1 && ! $this->dotPending && ! $this->sqlModePending) {
                if ($this->previousWord === 'INTO') {
                    unset($this->sqlModeVars[$identUpper]);
                    $this->assignVar = null;
                } else {
                    $this->assignVar = $value;
                }
            }
            if ($this->sqlModePending && $atSigns === 1) {
                if (! isset($this->sqlModeVars[$identUpper])) {
                    $this->reject('SET sql_mode da variabile non dimostrata');
                }
                $this->sqlModePending = false;
            } elseif ($this->sqlModePending && $identUpper !== 'SQL_MODE') {
                $this->reject('SET sql_mode costruito a runtime');
            }
            if (($this->statementFirst === 'SET' || $this->setContextPending)
                && \in_array($identUpper, ['GLOBAL', 'PERSIST', 'PERSIST_ONLY', 'PASSWORD', 'ROLE'], true)
                && $atSigns !== 1) {
                $this->reject('SET '.$identUpper);
            }
            if (($this->statementFirst === 'SET' || $this->setContextPending)
                && $identUpper === 'SQL_MODE') {
                $this->sqlModePending = true;
            }
        }

        if ($this->explainPending) {
            $this->explainPending = false;
            if ($upper !== null && \in_array($upper, ['SELECT', 'INSERT', 'UPDATE', 'DELETE', 'REPLACE', 'TABLE', 'DESCRIBE', 'DESC', 'WITH'], true)) {
                // EXPLAIN non cambia l'istruzione spiegata: si rivaluta da capo.
                $this->statementFirst = null;
                $this->statementTokens = 0;
            } elseif ($upper === 'EXTENDED' || $upper === 'FORMAT') {
                $this->explainPending = true;
                $this->previousWord = $upper;
                $this->statementTokens++;

                return;
            } else {
                $this->awaitingDot = true;
                $this->previousWord = $upper;
                $this->statementTokens++;

                return;
            }
        }

        if ($this->renamePending) {
            $this->renamePending = false;
            if ($upper !== null && \in_array($upper, ['TO', 'AS'], true)) {
                $this->pendingTarget = true;
                $this->previousWord = $upper;
                $this->statementTokens++;

                return;
            }
            if (\in_array($upper, ['USER', 'DATABASE', 'SCHEMA'], true)) {
                $this->reject('RENAME '.$upper);
            }
            if (! \in_array($upper, ['TABLE', 'TABLES', 'COLUMN', 'INDEX', 'KEY'], true)) {
                // ALTER TABLE t RENAME altro.u: senza TO il bersaglio e' qui.
                $this->awaitingDot = true;
                $this->previousWord = $upper;
                $this->statementTokens++;

                return;
            }
        }

        if ($this->awaitingDot) {
            // Il bersaglio non era qualificato: questa parola si valuta per conto suo.
            $this->awaitingDot = false;
        }

        if ($this->pendingTarget) {
            if ($upper !== null && \in_array($upper, ['IF', 'EXISTS', 'NOT', 'TABLE', 'TABLES'], true)) {
                $this->previousWord = $upper;
                $this->statementTokens++;

                return;
            }
            if ($upper !== null && $this->seenRename
                && \in_array($upper, ['TO', 'AS', 'COLUMN', 'INDEX', 'KEY'], true)) {
                $this->previousWord = $upper;

                return;
            }
            if ($upper !== null && \in_array($upper, ['FROM', 'JOIN', 'WHERE', 'GROUP', 'ORDER', 'LIMIT', 'HAVING', 'UNION', 'VALUES', 'SET', 'ON', 'USING', 'INTO', 'WHEN', 'THEN', 'ELSE', 'END', 'AND', 'OR', 'AS', 'LEFT', 'RIGHT', 'INNER', 'OUTER', 'CROSS', 'SELECT'], true)) {
                // Parola chiave, non un nome di tabella: si valuta per conto
                // suo (SELECT truncate FROM altro.t non deve perdere il FROM).
                $this->pendingTarget = false;
            } else {
                $this->pendingTarget = false;
                $this->awaitingDot = true;
                $this->previousWord = $upper;
                $this->previousSymbol = null;
                $this->statementTokens++;

                return;
            }
        }

        if ($this->statementTokens === 0 && $upper !== null) {
            $this->statementFirst = $upper;
            if ($upper === 'DELIMITER') {
                $this->expectingDelimiter = true;
                $this->delimiterBuffer = '';
                $this->previousWord = $upper;
                $this->statementTokens++;

                return;
            }
            if (\in_array($upper, [
                'USE', 'GRANT', 'REVOKE', 'SHUTDOWN', 'INSTALL', 'UNINSTALL', 'LOAD',
                // SQL dinamico: il testo vero sta in una stringa, la guardia
                // non lo vede e il client lo esegue (quarto giro #170/#169).
                'PREPARE', 'EXECUTE', 'DEALLOCATE',
                // Amministrazione e replicazione: mai in un dump di spatie.
                'BINLOG', 'FLUSH', 'RESET', 'PURGE', 'RESTART', 'CLONE', 'KILL',
                // HANDLER e SHOW leggono fuori dal database scelto e un dump
                // non li scrive mai (quarto giro #169).
                'HANDLER', 'SHOW',
                // Comandi del client mysql e transazioni XA: il client li
                // esegue prima del server (quinto giro #169).
                'SOURCE', 'SYSTEM', 'CONNECT', 'TEE', 'PAGER', 'EDIT', 'CHARSET',
                'STATUS', 'CLEAR', 'EGO', 'GO', 'HELP', 'NOPAGER', 'NOTEE',
                'PROMPT', 'QUIT', 'EXIT', 'REHASH', 'WARNINGS', 'NOWARNING', 'XA', 'PRINT',
            ], true)) {
                $this->reject($upper);
            }
            if ($upper === 'EXPLAIN') {
                $this->explainPending = true;
            }
            if (\in_array($upper, ['UPDATE', 'CALL', 'TRUNCATE', 'DESCRIBE', 'DESC'], true)) {
                $this->pendingTarget = true;
                if ($upper === 'UPDATE') {
                    $this->inFromClause = true;
                    $this->fromDepth = $this->parenDepth;
                }
            }
        }

        if ($upper !== null) {
            $this->checkKeyword($upper, $atSigns);
        } elseif ($this->statementTokens === 1
            && \in_array($this->statementFirst, ['INSERT', 'REPLACE', 'DELETE'], true)) {
            // INSERT altro.tabella senza INTO, DELETE altro.tabella FROM ...
            $this->awaitingDot = true;
        }

        $this->previousWord = $upper;
        $this->previousSymbol = null;
        $this->statementTokens++;
    }

    private function checkKeyword(string $upper, int $atSigns): void
    {
        if (\in_array($upper, ['OUTFILE', 'DUMPFILE', 'INFILE', 'USE', 'GRANT', 'REVOKE'], true)) {
            $this->reject($upper);
        }

        // LOAD_FILE legge il filesystem del server dentro una tabella, SONAME
        // carica una libreria UDF: mai in un dump di spatie (quinto giro).
        if (\in_array($upper, ['LOAD_FILE', 'SONAME'], true)) {
            $this->reject($upper);
        }
        if ($upper === 'TABLESPACE' && \in_array($this->previousWord, ['IMPORT', 'DISCARD'], true)) {
            $this->reject($this->previousWord.' TABLESPACE');
        }
        $wasSetContext = $this->setContextPending;
        if ($this->setContextPending && $upper !== 'SET') {
            $this->setContextPending = false;
            if (\in_array($upper, ['GLOBAL', 'PERSIST', 'PERSIST_ONLY', 'PASSWORD', 'ROLE'], true)
                && $atSigns !== 1) {
                $this->reject('SET '.$upper);
            }
        }

        if ($this->statementTokens === 1
            && \in_array($this->statementFirst, ['INSERT', 'REPLACE', 'DELETE'], true)
            && ! \in_array($upper, ['INTO', 'IGNORE', 'LOW_PRIORITY', 'HIGH_PRIORITY', 'DELAYED', 'FROM'], true)) {
            $this->awaitingDot = true;
        }

        if (\in_array($this->statementFirst, ['CREATE', 'DROP', 'ALTER', 'RENAME'], true)
            && \in_array($upper, ['DATABASE', 'SCHEMA', 'USER', 'ROLE', 'SERVER', 'TABLESPACE', 'INSTANCE'], true)
            && $this->statementTokens <= 5
            && ! \in_array($this->previousWord, ['TABLE', 'VIEW', 'TRIGGER', 'PROCEDURE', 'FUNCTION', 'EVENT'], true)) {
            $this->reject($this->statementFirst.' '.$upper);
        }

        if ($this->statementFirst === 'SET'
            && \in_array($upper, ['GLOBAL', 'PERSIST', 'PERSIST_ONLY', 'PASSWORD', 'ROLE'], true)
            && $atSigns !== 1) {
            // @global e' una variabile utente; GLOBAL e @@GLOBAL sono il server.
            $this->reject('SET '.$upper);
        }

        if (($this->statementFirst === 'SET' || $wasSetContext) && $upper === 'SQL_MODE') {
            // Cluster BE: anche nel corpo singolo di routine/evento, dove
            // SET non e' la prima parola del dump.
            $this->sqlModePending = true;
        }

        if (\in_array($this->statementFirst, ['LOCK', 'UNLOCK'], true) && $upper === 'INSTANCE') {
            $this->reject($this->statementFirst.' INSTANCE');
        }

        // Corpo di routine/trigger/evento: l'istruzione interna non e' la
        // prima del dump, ma per MySQL e' un'istruzione vera. UPDATE/CALL/
        // HANDLER dopo BEGIN/THEN/ELSE/DO/ROW (o dopo la parentesi di una
        // procedura o di un WITH) prendono il loro bersaglio come a inizio
        // istruzione; PREPARE/EXECUTE interni sono SQL dinamico uguale
        // (quarto giro #170, unito a INTO/UPDATE/CALL/TRUNCATE ovunque di #169).
        $routineContext = \in_array($this->previousWord, [
            'BEGIN', 'THEN', 'ELSE', 'DO', 'ROW', 'LOOP', 'REPEAT', 'FOUND', 'SQLEXCEPTION', 'SQLWARNING',
        ], true)
            || ($this->previousSymbol === ')' && \in_array($this->statementFirst, ['CREATE', 'WITH'], true));
        if ($routineContext && \in_array($upper, [
            'PREPARE', 'EXECUTE', 'DEALLOCATE', 'HANDLER',
            // Corpo singolo di evento/procedura o dopo THEN/ELSE/DO: gli
            // stessi divieti di inizio istruzione (quinto giro #169).
            'FLUSH', 'RESET', 'PURGE', 'RESTART', 'CLONE', 'KILL', 'SHUTDOWN',
            'INSTALL', 'UNINSTALL', 'LOAD', 'BINLOG', 'SHOW', 'SOURCE',
            'SYSTEM', 'CONNECT', 'XA',
        ], true)) {
            $this->reject($upper);
        }
        if ($routineContext && $upper === 'SET') {
            $this->setContextPending = true;
        }
        if ($routineContext && \in_array($upper, ['UPDATE', 'CALL'], true)) {
            $this->pendingTarget = true;
            if ($upper === 'UPDATE') {
                $this->inFromClause = true;
                $this->fromDepth = $this->parenDepth;
            }
        }

        if ($upper === 'RENAME' && \in_array($this->statementFirst, ['ALTER', 'RENAME'], true)) {
            // Anche senza TO: `ALTER TABLE t RENAME altro.t` sposta la
            // tabella in un altro schema (quarto giro #170/#169).
            $this->pendingTarget = true;
        }
        if ($upper === 'USER' && $this->previousWord === 'RENAME') {
            $this->reject('RENAME USER');
        }
        if ($upper === 'FEDERATED' && $this->statementFirst === 'CREATE'
            && ($this->previousWord === 'ENGINE' || $this->previousSymbol === '=')) {
            $this->reject('ENGINE=FEDERATED');
        }
        if ($upper === 'DIRECTORY' && \in_array($this->previousWord, ['DATA', 'INDEX'], true)
            && \in_array($this->statementFirst, ['CREATE', 'ALTER'], true)) {
            $this->reject($this->previousWord.' DIRECTORY');
        }

        if ($upper === 'BEGIN'
            && ($this->statementTokens === 0
                || \in_array($this->previousWord, ['THEN', 'ELSE', 'DO', 'ROW', 'LOOP', 'REPEAT'], true)
                || \in_array($this->statementFirst, ['CREATE', 'ALTER'], true))) {
            $this->beginPending = true;
        }
        if ($upper === 'END' && $this->statementTokens === 0) {
            $this->endPending = true;
        }

        if ($this->statementFirst === 'CREATE' && $upper === 'TABLE'
            && $this->statementTokens <= 3 && $this->bodyDepth === 0
            && $this->previousWord !== 'TEMPORARY'
            && ! $this->createTableCounted) {
            // Temporanea esclusa: sparisce a fine sessione, non prova un
            // ripristino e il suo nome non e' evidenza post-ripristino.
            $this->createTableCount++;
            $this->createTableCounted = true;
            $this->createNamePending = true;
        }

        $this->seenTable = $this->seenTable || $upper === 'TABLE' || $upper === 'TABLES';
        $this->seenTrigger = $this->seenTrigger || $upper === 'TRIGGER';
        $this->seenIndex = $this->seenIndex || $upper === 'INDEX';
        $this->seenRename = $this->seenRename || $upper === 'RENAME';
        if ($upper === 'RENAME') {
            $this->renamePending = true;
        }

        if (\in_array($upper, ['WHERE', 'GROUP', 'ORDER', 'LIMIT', 'HAVING', 'UNION', 'VALUES', 'SET'], true)
            && $this->statementTokens > 0) {
            $this->inFromClause = false;
        }

        if (\in_array($upper, ['TABLE', 'TABLES', 'VIEW', 'TRIGGER', 'PROCEDURE', 'FUNCTION', 'EVENT', 'REFERENCES'], true)) {
            $this->pendingTarget = true;
        } elseif ($upper === 'FROM' || $upper === 'JOIN' || $upper === 'STRAIGHT_JOIN') {
            $this->pendingTarget = true;
            $this->inFromClause = true;
            $this->fromDepth = $this->parenDepth;
        } elseif ($upper === 'INTO') {
            // Anche nel corpo di trigger/procedure/eventi: INSERT INTO
            // altro.t non e' a inizio istruzione, ma esce lo stesso.
            $this->pendingTarget = true;
        } elseif ($upper === 'UPDATE' && $this->previousWord !== 'BEFORE' && $this->previousWord !== 'AFTER') {
            $this->pendingTarget = true;
            $this->inFromClause = true;
            $this->fromDepth = $this->parenDepth;
        } elseif ($upper === 'CALL' || $upper === 'TRUNCATE') {
            $this->pendingTarget = true;
        } elseif ($upper === 'USING' && $this->statementFirst === 'DELETE') {
            $this->pendingTarget = true;
        } elseif ($upper === 'LIKE' && $this->statementFirst === 'CREATE' && $this->seenTable) {
            $this->pendingTarget = true;
        } elseif ($upper === 'ON'
            && \in_array($this->statementFirst, ['CREATE', 'DROP'], true)
            && ($this->seenTrigger || $this->seenIndex)) {
            $this->pendingTarget = true;
        } elseif (($upper === 'TO' || $upper === 'AS') && $this->seenRename && $this->previousWord === 'RENAME') {
            $this->pendingTarget = true;
        } elseif ($upper === 'TO' && $this->seenRename && $this->statementFirst === 'RENAME') {
            $this->pendingTarget = true;
        }
    }

    private function processSymbol(string $symbol): void
    {
        if ($symbol !== '@' && ! ctype_space($symbol)) {
            $this->sqlModeConcatPending = false;
            $this->sqlModeAccumulated = '';
        }
        if ($symbol === '@') {
            $this->atSigns++;

            return;
        }
        // Cluster AO: `SET @x = ...` e `@x := ...` aprono l'assegnazione la
        // cui provenienza decide sql_mode; un RHS che non e' una parola
        // (parentesi, segno) macchia la variabile.
        if ($this->assignValuePending !== null) {
            unset($this->sqlModeVars[strtoupper($this->assignValuePending)]);
            $this->assignValuePending = null;
        }
        if ($this->assignVar !== null && $symbol === '='
            && ($this->statementFirst === 'SET' || $this->previousSymbol === ':')) {
            $this->assignValuePending = $this->assignVar;
            $this->assignVar = null;
        } elseif ($this->assignVar !== null && $symbol !== ':') {
            $this->assignVar = null;
        }
        if ($symbol === '.') {
            if ($this->afterDotName !== null) {
                $this->reject('nome in tre parti (altro schema)');
            }
            if ($this->awaitingDot || $this->stringDotPending) {
                $this->reject('oggetto qualificato con un altro schema');
            }
            if ($this->createNameAwaitingDot) {
                $this->createQualifiedPending = true;
                $this->createNameAwaitingDot = false;
            }
            $this->dotPending = true;
            $this->previousSymbol = '.';
            $this->stringDotPending = false;

            return;
        }
        if ($symbol === '(' && $this->afterDotName !== null) {
            $this->reject('funzione qualificata con un altro schema');
        }
        $this->awaitingDot = false;
        $this->stringDotPending = false;
        $this->dotPending = false;
        $this->afterDotName = null;
        $this->createNameAwaitingDot = false;
        $this->atSigns = 0;

        if ($symbol === ';') {
            if ($this->endPending && $this->bodyDepth > 0) {
                $this->bodyDepth--;
            }
            $this->statementFirst = null;
            $this->statementTokens = 0;
            $this->previousWord = null;
            $this->pendingTarget = false;
            $this->seenTable = false;
            $this->seenTrigger = false;
            $this->seenIndex = false;
            $this->seenRename = false;
            $this->inFromClause = false;
            $this->parenDepth = 0;
            $this->previousSymbol = ';';
            $this->createTableCounted = false;
            $this->beginPending = false;
            $this->endPending = false;
            $this->explainPending = false;
            $this->renamePending = false;
            $this->sqlModePending = false;
            $this->createNamePending = false;
            $this->createQualifiedPending = false;
            $this->setContextPending = false;
            $this->assignVar = null;
            $this->assignValuePending = null;

            return;
        }
        if ($symbol === ',') {
            $this->sqlModePending = false;
        }
        if ($symbol === '(') {
            $this->parenDepth++;
            $this->pendingTarget = false;
        } elseif ($symbol === ')') {
            $this->parenDepth = max(0, $this->parenDepth - 1);
        } elseif ($symbol === ','
            && $this->inFromClause
            && $this->parenDepth === $this->fromDepth) {
            $this->pendingTarget = true;
        } elseif ($symbol === ','
            && $this->statementFirst === 'LOCK'
            && $this->parenDepth === 0) {
            $this->pendingTarget = true;
        }
        $this->previousWord = null;
        $this->previousSymbol = $symbol;
    }

    private function reject(string $what): void
    {
        if (! $this->confine) {
            return;
        }
        throw new \RuntimeException(
            "Il dump contiene istruzioni che escono dal database scelto ({$what}): non si ripristina."
        );
    }
}
