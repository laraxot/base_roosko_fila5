<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;
use Modules\Notify\Emails\SpatieEmail;
use Modules\Notify\Filament\Forms\Components\HtmlLayoutPathSelect;
use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * #427, ADR 0008: i layout «Buone feste 2026» del tema Two si scelgono nella select del MailTemplate e
 * passano per il vero SpatieEmail (spatie/laravel-database-mail-templates): HTML e testo semplice.
 */
dataset('christmas 2026 layouts', [
    'natale-2026-1-mascotte.html',
    'natale-2026-2-biglietto.html',
    'natale-2026-3-lettera.html',
    'natale-2026-4-calendario.html',
    'natale-2026-5-essenziale.html',
    'natale-2026-6-mascotte-chiusura.html',
    'natale-2026-7-mascotte-raggi-x.html',
]);

beforeEach(function (): void {
    Config::set('xra.pub_theme', 'Two');
});

test('the layout is offered by the html layout select of the mail template', function (string $layout): void {
    Assert::assertArrayHasKey($layout, HtmlLayoutPathSelect::make()->getOptions());
})->with('christmas 2026 layouts');

test('SpatieEmail renders the template inside the layout', function (string $layout): void {
    $slug = 'pest-natale-2026-'.uniqid();
    MailTemplate::query()->create([
        'mailable' => SpatieEmail::class,
        'slug' => $slug,
        'subject' => ['it' => 'Buone feste da Sottana Service'],
        'html_template' => ['it' => '<p>Gentile cliente, grazie per quest&#39;anno.</p>'],
        'text_template' => ['it' => 'Gentile cliente, grazie per quest’anno.'],
        'html_layout_path' => $layout,
    ]);
    $record = new class extends Model
    {
        protected $guarded = [];
    };

    $html = (new SpatieEmail($record, $slug))->render();

    Assert::assertStringContainsString('Gentile cliente, grazie per quest', $html);
    Assert::assertStringContainsString('24 dicembre', $html);
    Assert::assertStringContainsString('7 gennaio', $html);
    Assert::assertStringNotContainsString('8 gennaio', $html);
    Assert::assertStringNotContainsString('{{', $html);
})->with('christmas 2026 layouts');
