<?php

declare(strict_types=1);

namespace Modules\Xot\Checks;

use Illuminate\Support\Facades\Storage;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;
use Throwable;

/**
 * Eta' dell'ultimo backup sul disco di destinazione, su `/health`
 * (REQ-31, module_quaeris_fila5#73).
 *
 * `BackupConfigurationCheck` guarda solo la configurazione e
 * `backup:monitor` gira una volta al giorno: un backup che smette di
 * riuscire restava invisibile al monitor esterno finche' qualcuno non
 * leggeva la mail. Questo controllo legge il file piu' recente sotto
 * `backup.backup.name` sui dischi di destinazione e fallisce se manca
 * o se e' piu' vecchio dell'eta' massima decisa
 * (`continuity.backup.maximum_age_days`, RPO 24 ore), riportando eta'
 * e istante in meta. Non prova che l'archivio si ripristini: primo
 * backup di produzione e restore provato restano evidenze esterne.
 *
 * Fuori dalla produzione e' `ok`, come gli altri controlli di
 * continuita': in sviluppo non c'e' un backup da invecchiare.
 */
class BackupAgeCheck extends Check
{
    public function run(): Result
    {
        $result = Result::make();

        if (! app()->environment('production')) {
            return $result->ok('Non applicabile fuori dalla produzione.')
                ->shortSummary('fuori produzione');
        }

        $name = config('backup.backup.name');
        $disks = config('backup.backup.destination.disks');
        $maximumAgeDays = config('continuity.backup.maximum_age_days');
        if (! is_string($name) || trim($name) === '' || ! is_array($disks) || $disks === []
            || ! is_int($maximumAgeDays) || $maximumAgeDays < 1) {
            return $result->failed('Eta backup non verificabile: nome, dischi di destinazione o eta massima (continuity.backup.maximum_age_days) mancanti.')
                ->shortSummary('non verificabile');
        }

        $newest = null;
        foreach ($disks as $disk) {
            if (! is_string($disk) || $disk === '') {
                continue;
            }
            try {
                foreach (Storage::disk($disk)->allFiles(trim($name, '/')) as $file) {
                    $modified = Storage::disk($disk)->lastModified($file);
                    if ($newest === null || $modified > $newest) {
                        $newest = $modified;
                    }
                }
            } catch (Throwable) {
                return $result->failed("Eta backup non verificabile: disco «{$disk}» non leggibile.")
                    ->shortSummary('disco non leggibile');
            }
        }

        if ($newest === null) {
            return $result->failed('Nessun backup trovato sul disco di destinazione: RPO di 24 ore non dimostrato.')
                ->shortSummary('nessun backup')
                ->meta(['last_backup_at' => null, 'maximum_age_hours' => $maximumAgeDays * 24]);
        }

        $ageHours = (time() - $newest) / 3600;
        $meta = [
            'last_backup_at' => date('c', $newest),
            'age_hours' => round($ageHours, 2),
            'maximum_age_hours' => $maximumAgeDays * 24,
        ];
        if ($ageHours > $maximumAgeDays * 24) {
            return $result->failed(sprintf(
                'Ultimo backup di %.1f ore fa (%s), oltre l eta massima di %d ore (RPO 24 ore).',
                $ageHours,
                $meta['last_backup_at'],
                $maximumAgeDays * 24,
            ))->shortSummary(sprintf('backup di %.1f ore', $ageHours))->meta($meta);
        }

        return $result->ok(sprintf('Ultimo backup di %.1f ore fa (%s).', $ageHours, $meta['last_backup_at']))
            ->shortSummary(sprintf('backup di %.1f ore', $ageHours))
            ->meta($meta);
    }
}
