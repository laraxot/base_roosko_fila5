<?php

declare(strict_types=1);

namespace Modules\Job\Actions;

use Modules\Job\Models\FailedJob;
use Spatie\QueueableAction\QueueableAction;

use function Safe\json_decode;
use function Safe\preg_match;
use function Safe\preg_match_all;

/**
 * Traduce un failed job in parole: che job, per chi, su cosa, che errore, dove e un suggerimento (story Job 0030).
 *
 * Non deserializza il payload (le classi potrebbero non esistere più): legge il testo serializzato con regex.
 */
class DescribeFailedJobAction
{
    use QueueableAction;

    /** Codici e classi riconosciuti → chiave di `job::failed_jobs.hints.*`. */
    private const array HINTS = [
        '/\b1265\b|Data truncated/i' => 'data_truncated',
        '/\b1062\b|Duplicate entry/i' => 'duplicate_entry',
        '/\b1054\b|Unknown column/i' => 'unknown_column',
        '/\b1146\b|Base table or view not found/i' => 'missing_table',
        '/\b2002\b|Connection refused/i' => 'connection_refused',
        '/ModelNotFoundException|No query results for model/' => 'model_not_found',
        '/MaxAttemptsExceededException|has been attempted too many times|timed out/i' => 'timeout',
    ];

    /**
     * @return array{job: string, target: string|null, subject: string|null, exception: string, message: string, location: string|null, frames: list<string>, hint: string|null}
     */
    public function execute(FailedJob $failedJob): array
    {
        $payload = $this->payload($failedJob->getAttributes()['payload'] ?? null);
        $displayName = $payload['displayName'] ?? null;
        $data = $payload['data'] ?? null;
        $command = is_array($data) && is_string($data['command'] ?? null) ? $data['command'] : '';
        $rawTrace = $failedJob->getAttributes()['exception'] ?? '';
        $trace = is_string($rawTrace) ? $rawTrace : '';
        $firstLine = trim(strtok($trace, "\n") ?: '');

        $exception = '';
        $message = $firstLine;
        $location = null;
        if (preg_match('/^([\w\\\\]+(?:Exception|Error|Exceeded)\w*): (.*?)(?: in (\/\S+):(\d+))?$/s', $firstLine, $m) === 1) {
            $exception = class_basename($m[1] ?? '');
            $message = $m[2] ?? '';
            $location = ($m[3] ?? '') !== '' ? $this->shortPath($m[3] ?? '').':'.($m[4] ?? '') : null;
        }

        $frames = [];
        preg_match_all('/^#\d+ (\/\S+?)\((\d+)\): (.+)$/m', $trace, $all, PREG_SET_ORDER);
        foreach ($all as $frame) {
            $entryPoint = in_array(basename($frame[1]), ['artisan', 'index.php'], true);
            $line = $this->shortPath($frame[1]).':'.$frame[2].' — '.$frame[3];
            if (! $entryPoint && ! str_contains($frame[1], '/vendor/') && ! in_array($line, $frames, true) && count($frames) < 5) {
                $frames[] = $line;
            }
        }

        $target = null;
        if (preg_match('/s:5:"class";s:\d+:"([^"]+)";s:2:"id";(?:a:\d+:\{i:0;)?(?:s:\d+:"([^"]+)"|i:(\d+))/', $command, $t) === 1) {
            $target = class_basename($t[1] ?? '').' '.(($t[2] ?? '') !== '' ? ($t[2] ?? '') : ($t[3] ?? ''));
        }
        $subject = preg_match('/s:5:"title";s:\d+:"([^"]*)"/', $command, $s) === 1 ? ($s[1] ?? null) : null;

        $hint = null;
        foreach (self::HINTS as $pattern => $key) {
            if ($firstLine !== '' && preg_match($pattern, $firstLine) === 1) {
                $hint = $key;
                break;
            }
        }

        return [
            'job' => is_string($displayName) && $displayName !== '' ? class_basename($displayName) : 'Job',
            'target' => $target,
            'subject' => $subject,
            'exception' => $exception,
            'message' => $message,
            'location' => $location,
            'frames' => $frames,
            'hint' => $hint,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(mixed $raw): array
    {
        if (is_array($raw)) {
            return $this->stringKeys($raw);
        }
        if (! is_string($raw) || $raw === '') {
            return [];
        }
        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $this->stringKeys($decoded) : [];
    }

    /**
     * @param  array<mixed>  $values
     * @return array<string, mixed>
     */
    private function stringKeys(array $values): array
    {
        $out = [];
        foreach ($values as $key => $value) {
            $out[(string) $key] = $value;
        }

        return $out;
    }

    /** Percorso dalla radice dell'app (`…/laravel/Modules/x.php` → `Modules/x.php`): toglie il server, che cambia fra host. */
    private function shortPath(string $path): string
    {
        $pos = strpos($path, '/laravel/');

        return $pos === false ? $path : substr($path, $pos + 9);
    }
}
