<?php

declare(strict_types=1);

use Modules\Notify\Tests\TestCase;

uses(TestCase::class);

/*
 * Liste e form dei template: le lang italiane avevano segnaposto uguali ai nomi dei campi e il
 * pannello mostrava «New Template», «Mailable», «Subject» (#114).
 */
it('translates the template lists and form', function (string $key, string $italian): void {
    expect(trans('notify::'.$key, [], 'it'))->toBe($italian)
        ->and(trans('notify::'.$key, [], 'en'))->not->toBe('notify::'.$key);
})->with([
    ['mail_template.actions.create.label', 'Nuovo template'],
    ['mail_templates.fields.mailable.label', 'Classe email'],
    ['mail_template_form.fields.subject.label', 'Oggetto'],
    ['html_layout_path_select.fields.html_layout_path.label', 'Layout HTML'],
    ['notification_templates.fields.is_active.label', 'Attivo'],
]);
