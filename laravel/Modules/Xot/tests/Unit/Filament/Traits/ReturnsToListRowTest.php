<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Livewire\Attributes\Locked;
use Modules\Xot\Filament\Links\RecordAnchor;
use Modules\Xot\Tests\Fixtures\Filament\Resources\ReturnToRowProbeResource;
use Modules\Xot\Tests\Fixtures\Filament\Resources\ReturnToRowProbeResource\Pages\EditReturnToRowProbe;
use Modules\Xot\Tests\Fixtures\Models\Probe;
use Modules\Xot\Tests\XotBaseTestCase;
use PHPUnit\Framework\Assert;

uses(XotBaseTestCase::class);

/*
 * ReturnsToListRow::mountReturnUrl(): "Indietro" da una pagina di lavoro su un record torna alla riga dell'elenco
 * (pagina, filtri, `#record-N`). Le regole degli URL sono di RecordAnchor (RecordAnchorReturnUrl*Test); qui si prova
 * che il trait passa a RecordAnchor la resource, il record, `return_to` e la pagina precedente giusti.
 *
 * @see Modules/Xot/app/Filament/Traits/ReturnsToListRow.php
 * @see Modules/Ptv/docs/adr/0010-indietro-torna-alla-riga-dell-elenco.md
 */

function returnsToListRowUrl(Probe $record, ?string $returnTo = null, ?string $referer = null): string
{
    $query = $returnTo === null ? [] : [RecordAnchor::RETURN_TO_PARAMETER => $returnTo];
    $server = $referer === null ? [] : ['HTTP_REFERER' => $referer];
    app()->instance('request', Request::create('/admin/probes/7/edit', 'GET', $query, [], [], $server));

    $page = new EditReturnToRowProbe;
    $page->record = $record;
    $page->callMountReturnUrl();

    return $page->returnUrl;
}

it('torna all elenco della resource sulla riga del record', function (
    ?string $returnTo,
    ?string $referer,
    string $expected,
): void {
    $expected = str_replace('{index}', ReturnToRowProbeResource::getUrl('index'), $expected);

    Assert::assertSame($expected, returnsToListRowUrl(new Probe(['id' => 7]), $returnTo, $referer));
})->with([
    'accesso diretto' => [null, null, '{index}#record-7'],
    'return_to interno' => ['/admin/probes?page=3', null, '{index}?page=3#record-7'],
    'return_to esterno rifiutato' => ['https://evil.example/x', null, '{index}#record-7'],
    'pagina precedente e l elenco' => [
        null,
        'http://localhost/admin/probes?page=4',
        'http://localhost{index}?page=4#record-7',
    ],
]);

it('senza una chiave del record torna all elenco senza ancora', function (): void {
    Assert::assertSame(ReturnToRowProbeResource::getUrl('index'), returnsToListRowUrl(new Probe));
});

it('blocca returnUrl: e un URL di redirect, il client non lo puo riscrivere', function (): void {
    $attributes = (new ReflectionProperty(EditReturnToRowProbe::class, 'returnUrl'))->getAttributes(Locked::class);

    Assert::assertCount(1, $attributes);
});
