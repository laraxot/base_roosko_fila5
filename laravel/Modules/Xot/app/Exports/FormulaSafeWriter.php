<?php

declare(strict_types=1);

namespace Modules\Xot\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Excel;
use Maatwebsite\Excel\Files\TemporaryFile;
use Maatwebsite\Excel\Writer;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Iterator;

use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * Writer di Laravel Excel con le formule neutralizzate nei CSV. Il CSV non ha tipi: un testo che comincia per
 * = + - @, tab o CR viene eseguito da chi apre il file. `XotServiceProvider` lo lega al posto di quello di serie, che
 * download, salvataggi e job in coda risolvono dal container. Per XLSX basta il tipo della cella:
 * {@see FormulaSafeValueBinder}.
 */
class FormulaSafeWriter extends Writer
{
    /**
     * La regola, una sola: la usano anche i CSV scritti con `fputcsv`. L'apostrofo rende il testo testo; i numeri,
     * negativi compresi, restano numeri, e così i telefoni `+39 333 1234567`: con sole cifre e spazi non si
     * chiama nulla, e un apostrofo resterebbe nel contatto reimportato.
     */
    public static function neutralise(string $text): string
    {
        // Anche newline, VT, FF, controlli e spazi Unicode prima del segno: un
        // foglio che li ritaglia in importazione non deve trovare la formula.
        $trimmed = preg_replace('/^[\\s\\x00-\\x1F\\x7F\\x{00A0}\\x{1680}\\x{2000}-\\x{200A}\\x{202F}\\x{205F}\\x{3000}\\x{FEFF}]+/u', '', $text);
        $trimmed = \is_string($trimmed) ? $trimmed : ltrim($text, " \t\r\n\v\f");
        $formula = $trimmed !== '' && \in_array($trimmed[0], ['=', '+', '-', '@'], true) && ! is_numeric($trimmed)
            && preg_match('/^\+\d[\d ]*$/D', $trimmed) !== 1;

        return $formula || str_starts_with($text, "\t") || str_starts_with($text, "\r") ? "'".$text : $text;
    }

    /**
     * Parametro senza tipo: in maatwebsite/excel 3.1 `Writer::write()` non lo
     * dichiara, nella 4 e' `Export`. Senza tipo e' compatibile con entrambe
     * (il modulo dichiara `^3.1 || ^4.0`); tipizzato, con la 3.1 ogni download
     * Excel moriva con un fatal di dichiarazione.
     *
     * Il tipo vive nel docblock: e' il contratto della 4 installata (`Writer::write(Export ...)`). Un
     * docblock non carica classi, quindi a runtime con la 3.1 il parametro resta senza tipo come prima.
     *
     * @param  Export  $export
     */
    #[\Override]
    public function write($export, TemporaryFile $temporaryFile, string $writerType): TemporaryFile
    {
        // `$this->spreadsheet` e' nullable sul Writer di Maatwebsite: a questo punto del flusso e'
        // sempre valorizzato, ma se non lo fosse non ci sarebbe nessuna cella da neutralizzare, e
        // iterare su null sarebbe un errore invece che un non-fare-niente.
        if ($writerType === Excel::CSV && $this->spreadsheet instanceof Spreadsheet) {
            foreach (new Iterator($this->spreadsheet) as $sheet) {
                foreach ($sheet->getCellCollection()->getCoordinates() as $coordinate) {
                    $cell = $sheet->getCell($coordinate);
                    $value = $cell->getValue();
                    $text = $value instanceof RichText ? $value->getPlainText() : $value;
                    if (\is_string($text) && ($safe = self::neutralise($text)) !== $text) {
                        $cell->setValueExplicit($safe, DataType::TYPE_STRING);
                    }
                }
            }
        }

        return parent::write($export, $temporaryFile, $writerType);
    }
}
