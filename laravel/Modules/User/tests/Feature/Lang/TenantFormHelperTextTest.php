<?php

declare(strict_types=1);

use Modules\User\Tests\TestCase;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * «Crea Tenant» aveva i suggerimenti dei campi in inglese scritti nel form («Enter the tenant
 * name», «The tenant domain»): ora vengono da user::tenant_form, in italiano e in inglese (#114).
 */
it('takes the tenant form hints from the lang files', function (): void {
    $form = file_get_contents(__DIR__.'/../../../app/Filament/Resources/TenantResource/Schemas/TenantForm.php');

    expect($form)->not->toContain('->helperText(')
        ->and(trans('user::tenant_form.fields.domain.helper_text', [], 'it'))->toBe('Il sottodominio del tenant.')
        ->and(trans('user::tenant_form.fields.domain.helper_text', [], 'en'))->toBe('The tenant subdomain.');
});
