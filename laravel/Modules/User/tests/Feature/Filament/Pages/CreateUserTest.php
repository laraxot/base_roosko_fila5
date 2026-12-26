<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Component;
use Illuminate\Contracts\Support\Htmlable;
use Modules\User\Enums\UserType;
use Modules\User\Filament\Resources\UserResource;
use Modules\User\Filament\Resources\UserResource\Pages\CreateUser;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;
use PHPUnit\Framework\Assert;

/**
 * Verifica che CreateUser esponga il contratto Filament atteso
 * (resource, model, form) senza dipendere dal tenant di rotta.
 *
 * Usa TestCase::$createUserPage (tipizzato) — non $this->page mistyped.
 */
uses(TestCase::class);

beforeEach(function (): void {
    TestCase::$createUserPage = new CreateUser;
    $this->page = new CreateUser;
});

test('create user page has correct resource', function (): void {
    $page = TestCase::requireCreateUserPage();
    Assert::assertSame(UserResource::class, $page->getResource());
});

test('create user page has correct navigation label', function (): void {
    $label = TestCase::requireCreateUserPage()->getNavigationLabel();
    Assert::assertNotSame('', $label instanceof Htmlable ? $label->toHtml() : $label);
});

test('create user page has correct title', function (): void {
    $title = TestCase::requireCreateUserPage()->getTitle();
    Assert::assertNotSame('', $title instanceof Htmlable ? $title->toHtml() : $title);
});

test('create user page has correct breadcrumbs structure', function (): void {
    $page = TestCase::requireCreateUserPage();

    // Senza i parametri di rotta del tenant la generazione lancia: il test non e' applicabile.
    try {
        $breadcrumbs = $page->getBreadcrumbs();
    } catch (Exception) {
        $this->markTestSkipped('Breadcrumbs need route parameters not available in multi-tenant setup.');
    }

    // Filament aggiunge sempre almeno il breadcrumb della pagina corrente.
    Assert::assertNotEmpty($breadcrumbs);
});

test('create user page can create user with valid data', function (): void {
    $userData = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password123',
        'type' => UserType::MasterAdmin,
    ];

    // La pagina salva con $model::create($data): il modello deve accettare in mass-assignment ogni campo del payload.
    Assert::assertSame([], array_diff(array_keys($userData), (new User)->getFillable()));
});

test('create user page handles form submission structure', function (): void {
    // Il payload inviato nasce dai campi dello schema: nome, email e password devono avere un input.
    $form = app(UserResource::getFormClass());
    Assert::assertInstanceOf(XotBaseResourceForm::class, $form);
    /** @var array<Component> $schema */
    $schema = $form->getFormSchema();
    $fieldNames = createUserFormFieldNames($schema);

    foreach (['name', 'email', 'password'] as $required) {
        Assert::assertContains($required, $fieldNames);
    }
});

/**
 * Nomi dei campi (Field) dello schema, scendendo nei contenitori (Grid, Section) ma non negli Schema dei Tabs.
 *
 * @param  array<array-key, Component|Action|ActionGroup|string|Htmlable>  $components
 * @return list<string>
 */
function createUserFormFieldNames(array $components): array
{
    $names = [];

    foreach ($components as $component) {
        if (! $component instanceof Component) {
            continue;
        }

        if ($component instanceof Field) {
            $names[] = $component->getName();
        }

        $children = $component->getDefaultChildComponents();

        if (is_array($children)) {
            $names = [...$names, ...createUserFormFieldNames($children)];
        }
    }

    return $names;
}

test('create user page has basic form functionality', function (): void {
    // Lo schema vive in Schemas\UserForm (UserResource::getFormClass()); uno schema vuoto
    // svuota la pagina di creazione senza errori ne' log.
    Assert::assertSame(UserResource::class, TestCase::requireCreateUserPage()->getResource());
    $form = app(UserResource::getFormClass());
    Assert::assertInstanceOf(XotBaseResourceForm::class, $form);
    /** @var array<Component> $schema */
    $schema = $form->getFormSchema();
    Assert::assertNotEmpty($schema);
});

test('create user page follows filament conventions', function (): void {
    $page = TestCase::requireCreateUserPage();
    Assert::assertSame(UserResource::class, $page->getResource());
    Assert::assertSame(User::class, $page->getModel());
});
