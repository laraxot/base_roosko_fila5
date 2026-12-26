<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Concerns;

/**
 * Pagina del cluster Test unificata in un'altra: fuori dal menu, il vecchio URL resta valido e
 * reindirizza alla pagina canonica (eventualmente con un parametro preselezionato).
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
trait RedirectsToCanonicalPage
{
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->redirect(static::canonicalUrl());
    }

    abstract public static function canonicalUrl(): string;
}
