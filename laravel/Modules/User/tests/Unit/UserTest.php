<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Hash;
use Modules\User\Enums\UserType;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;

<<<<<<< .merge_file_XCDOi7
/**
 * @property User $subjectUser
 */
uses(TestCase::class);

beforeEach(function (): void {
    $this->subjectUser = User::factory()->create([
=======
uses(TestCase::class);

/**
 * Utente su cui girano i test di questo file.
 *
 * Era una proprieta' dinamica impostata in `beforeEach()` (`$this->subjectUser`), con sopra
 * un `@property User $subjectUser` appeso alla riga `uses(TestCase::class)`: un docblock su
 * un'istruzione non documenta niente, ne' per PHP ne' per PHPStan, ed e' il motivo per cui
 * quel tentativo di tipizzazione non aveva effetto. Dentro una closure di Pest `$this` e'
 * `Pest\PendingCalls\TestCall` (`@mixin PHPUnit\Framework\TestCase`), non la TestCase del
 * modulo: la proprieta' non esiste per l'analizzatore e il valore letto e' `mixed`.
 *
 * `createOne()` e non `create()`: `create()` e' dichiarato `TModel|Collection<int, TModel>`
 * perche' con `count()` restituisce una collezione; qui serve un singolo model, ed e' il
 * motivo per cui `Hash::check('...', $user->password)` risultava "string attesa, mixed dato".
 */
function userTestSubject(): User
{
    return User::factory()->createOne([
>>>>>>> .merge_file_QDKBlM
        'type' => UserType::MasterAdmin,
        'email' => fake()->unique()->safeEmail(),
        'password' => Hash::make('password123'),
    ]);
}

test('user can be created', function (): void {
<<<<<<< .merge_file_XCDOi7
    expect($this->subjectUser->email)->not->toBeEmpty();
    expect($this->subjectUser->type)->toBe(UserType::MasterAdmin);
});

test('user has correct type casting', function (): void {
    expect($this->subjectUser->type)->toBe(UserType::MasterAdmin);
});

test('user password is hashed', function (): void {
    expect(Hash::check('password123', $this->subjectUser->password))->toBeTrue();
    expect(Hash::check('wrongpassword', $this->subjectUser->password))->toBeFalse();
});

test('user can change password', function (): void {
    $this->subjectUser->update(['password' => Hash::make('newpassword123')]);

    $user = User::findOrFail($this->subjectUser->id);
=======
    $user = userTestSubject();

    expect($user->email)->not->toBeEmpty();
    expect($user->type)->toBe(UserType::MasterAdmin);
});

test('user has correct type casting', function (): void {
    expect(userTestSubject()->type)->toBe(UserType::MasterAdmin);
});

test('user password is hashed', function (): void {
    $user = userTestSubject();

    expect(Hash::check('password123', $user->password))->toBeTrue();
    expect(Hash::check('wrongpassword', $user->password))->toBeFalse();
});

test('user can change password', function (): void {
    $subject = userTestSubject();

    $subject->update(['password' => Hash::make('newpassword123')]);

    $user = User::findOrFail($subject->id);
>>>>>>> .merge_file_QDKBlM
    expect(Hash::check('newpassword123', $user->password))->toBeTrue();
    expect(Hash::check('password123', $user->password))->toBeFalse();
});

test('user can be updated', function (): void {
<<<<<<< .merge_file_XCDOi7
    $this->subjectUser->update([
=======
    $user = userTestSubject();

    $user->update([
>>>>>>> .merge_file_QDKBlM
        'email' => 'updated@example.com',
        'type' => UserType::BoUser,
    ]);

<<<<<<< .merge_file_XCDOi7
    $this->subjectUser->refresh();

    expect($this->subjectUser->email)->toBe('updated@example.com');
    // 'type' e' la colonna figlio di Parental (childTypes): nessun cast enum, dopo refresh() e' stringa.
    expect($this->subjectUser->type)->toBe(UserType::BoUser->value);
});

test('user can be deleted', function (): void {
    $userId = $this->subjectUser->id;

    $this->subjectUser->delete();
=======
    $user->refresh();

    expect($user->email)->toBe('updated@example.com');
    // 'type' e' la colonna figlio di Parental (childTypes): nessun cast enum, dopo refresh() e' stringa.
    expect($user->type)->toBe(UserType::BoUser->value);
});

test('user can be deleted', function (): void {
    $user = userTestSubject();
    $userId = $user->id;

    $user->delete();
>>>>>>> .merge_file_QDKBlM

    expect(User::find($userId))->toBeNull();
});

test('user has fillable attributes', function (): void {
<<<<<<< .merge_file_XCDOi7
    $fillable = $this->subjectUser->getFillable();
=======
    $fillable = userTestSubject()->getFillable();
>>>>>>> .merge_file_QDKBlM

    expect($fillable)->toContain('email');
    expect($fillable)->toContain('password');
    expect($fillable)->toContain('type');
});

test('user has hidden attributes', function (): void {
<<<<<<< .merge_file_XCDOi7
    $hidden = $this->subjectUser->getHidden();
=======
    $hidden = userTestSubject()->getHidden();
>>>>>>> .merge_file_QDKBlM

    expect($hidden)->toContain('password');
    expect($hidden)->toContain('remember_token');
});

test('user can be found by email', function (): void {
<<<<<<< .merge_file_XCDOi7
    $foundUser = User::where('email', $this->subjectUser->email)->firstOrFail();
    expect($foundUser->id)->toBe($this->subjectUser->id);
=======
    $user = userTestSubject();

    $foundUser = User::where('email', $user->email)->firstOrFail();
    expect($foundUser->id)->toBe($user->id);
>>>>>>> .merge_file_QDKBlM
});

test('user can be found by type', function (): void {
    $user = userTestSubject();

    $admins = User::where('type', UserType::MasterAdmin)->get();

    expect($admins)->toHaveCount(1);
<<<<<<< .merge_file_XCDOi7
    expect($admins->firstOrFail()->id)->toBe($this->subjectUser->id);
=======
    expect($admins->firstOrFail()->id)->toBe($user->id);
>>>>>>> .merge_file_QDKBlM
});

test('user can be created with different types', function (): void {
    $boUser = User::factory()->createOne(['type' => UserType::BoUser]);
    $customerUser = User::factory()->createOne(['type' => UserType::CustomerUser]);

    expect($boUser->type)->toBe(UserType::BoUser);
    expect($customerUser->type)->toBe(UserType::CustomerUser);
});

test('user has timestamps', function (): void {
<<<<<<< .merge_file_XCDOi7
    expect($this->subjectUser->created_at)->not->toBeNull();
    expect($this->subjectUser->updated_at)->not->toBeNull();
=======
    $user = userTestSubject();

    expect($user->created_at)->not->toBeNull();
    expect($user->updated_at)->not->toBeNull();
>>>>>>> .merge_file_QDKBlM
});

// Lo skip resta, ma dichiarato con il modificatore di Pest invece che con
// `$this->markTestSkipped()`: dentro la closure `$this` non e' la TestCase, e il metodo
// risultava inesistente. Controprova del motivo dello skip: `Modules\User\Models\User` non
// usa `SoftDeletes` (nessun `use SoftDeletes` ne' nel model ne' in `BaseUser`).
test('user soft delete functionality', function (): void {
    expect(class_uses_recursive(User::class))
        ->not->toContain(Illuminate\Database\Eloquent\SoftDeletes::class);
})->skip('User model does not implement SoftDeletes trait');
