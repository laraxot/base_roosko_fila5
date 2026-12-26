<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Pages;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Artisan;
use InvalidArgumentException;
use Modules\Job\Actions\Console\AssertAllowedArtisanCommandAction;
use Modules\Job\Filament\Widgets\ClockWidget;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;

class JobStatus extends XotBasePage
{
    // Etichetta, gruppo, icona e ordine nel menu dal file di lingua della pagina.
    use NavigationLabelTrait;
    use SuperAdminOnlyTrait;

    /**
     * Comando => cancella dati (chiede conferma). Verificati sul server, story Job 0031.
     *
     * @var array<string, bool>
     */
    private const array COMMANDS = [
        'queue:clear' => true,
        'queue:failed' => false,
        'queue:flush' => true,
        'queue:prune-batches' => true,
        'queue:prune-failed' => true,
        'queue:restart' => false,
        'queue:retry all' => false,
        'worker:check' => false,
        'route:list' => false,
    ];

    public string $out = '';

    public function getHeaderWidgets(): array
    {
        return [
            ClockWidget::make(),
        ];
    }

    /**
     * Esegue solo i comandi esposti dai pulsanti (match esatto, nessun argomento libero).
     *
     * canAccess() protegge l'apertura della pagina, non le chiamate Livewire gia' montate:
     * l'autorizzazione va quindi ripetuta qui.
     *
     * @throws AuthorizationException se l'utente non e' super-admin
     */
    public function artisan(string $cmd): void
    {
        if (! static::canAccess()) {
            throw new AuthorizationException;
        }

        $this->out = '';

        try {
            app(AssertAllowedArtisanCommandAction::class)->execute($cmd, $this->getAllowedCommands());
        } catch (InvalidArgumentException) {
            return;
        }

        Artisan::call($cmd);
        $this->out .= Artisan::output();
    }

    /**
     * Allowlist a match esatto (ADR 0001): i nomi dei pulsanti, senza passare dalle traduzioni.
     *
     * @return list<string>
     */
    public function getAllowedCommands(): array
    {
        return array_keys(self::COMMANDS);
    }

    public function getViewData(): array
    {
        return [
            'acts' => $this->getActs(),
        ];
    }

    /**
     * Pulsanti della pagina: comandi verificati sul server (story Job 0031). L'etichetta e' la descrizione in italiano;
     * `danger` = cancella dati, chiede conferma. Esclusi perche' non utilizzabili da un pulsante: `queue:forget` e
     * `queue:retry-batch` (vogliono un ID), `queue:listen`/`queue:work` (restano appesi), `queue:monitor` (vuole le code).
     *
     * @return list<object{name: string, label: string, danger: bool}>
     */
    public function getActs(): array
    {
        $out = [];
        foreach (self::COMMANDS as $name => $danger) {
            $label = __('job::job_status.commands.'.str_replace([':', ' '], '_', $name));
            $out[] = (object) ['name' => $name, 'label' => is_string($label) ? $label : $name, 'danger' => $danger];
        }

        return $out;
    }
}
