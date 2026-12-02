<?php

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\UserResource;
use App\Models\University;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

test('admins can manage users but students cannot', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->create();
    $other = User::factory()->create();

    expect($admin->can('viewAny', User::class))->toBeTrue()
        ->and($admin->can('create', User::class))->toBeTrue()
        ->and($admin->can('update', $other))->toBeTrue()
        ->and($admin->can('delete', $other))->toBeTrue()
        ->and($student->can('viewAny', User::class))->toBeFalse()
        ->and($student->can('create', User::class))->toBeFalse()
        ->and($student->can('update', $other))->toBeFalse()
        ->and($student->can('delete', $other))->toBeFalse();
});

test('admins cannot delete themselves', function () {
    $admin = User::factory()->admin()->create();

    expect($admin->can('delete', $admin))->toBeFalse();
});

test('students cannot access the users resource', function () {
    $student = User::factory()->create();

    $this->actingAs($student)->get('/admin/users')->assertForbidden();
});

test('admins can list users', function () {
    $admin = User::factory()->admin()->create();
    $users = User::factory()->count(3)->create();

    $this->actingAs($admin);

    Livewire::test(ListUsers::class)
        ->assertCanSeeTableRecords($users->push($admin));
});

test('admins can create a user with a hashed password', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'Nuevo Estudiante',
            'email' => 'nuevo@example.com',
            'password' => 'password123',
            'role' => 'student',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertRedirect(UserResource::getUrl('index'));

    $user = User::query()->where('email', 'nuevo@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->role)->toBe('student')
        ->and(Hash::check('password123', $user->password))->toBeTrue();
});

test('creating a user requires a unique email', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->create(['email' => 'nuevo@example.com']);

    $this->actingAs($admin);

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'Otro',
            'email' => 'nuevo@example.com',
            'password' => 'password123',
            'role' => 'student',
        ])
        ->call('create')
        ->assertHasFormErrors(['email']);
});

test('editing a user without password keeps the current hash', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();
    $hash = $user->password;

    $this->actingAs($admin);

    Livewire::test(EditUser::class, ['record' => $user->id])
        ->fillForm(['name' => 'Nombre Editado', 'password' => null])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertRedirect(UserResource::getUrl('index'));

    $user->refresh();

    expect($user->name)->toBe('Nombre Editado')
        ->and($user->password)->toBe($hash);
});

test('admins cannot demote themselves', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    Livewire::test(EditUser::class, ['record' => $admin->id])
        ->fillForm(['role' => 'student'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($admin->refresh()->role)->toBe('admin');
});

test('the delete action is hidden for the own record', function () {
    $admin = User::factory()->admin()->create();
    $other = User::factory()->create();

    $this->actingAs($admin);

    Livewire::test(ListUsers::class)
        ->assertTableActionHidden(DeleteAction::class, $admin)
        ->assertTableActionVisible(DeleteAction::class, $other);
});

test('admins can delete other users', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    $this->actingAs($admin);

    Livewire::test(EditUser::class, ['record' => $user->id])
        ->callAction(DeleteAction::class);

    $this->assertDatabaseMissing(User::class, ['id' => $user->id]);
});

test('bulk deletion cannot remove the active admin', function () {
    $admin = User::factory()->admin()->create();
    $other = User::factory()->create();

    $this->actingAs($admin);

    Livewire::test(ListUsers::class)
        ->callTableBulkAction(DeleteBulkAction::class, [$admin->id, $other->id]);

    $this->assertDatabaseHas(User::class, ['id' => $admin->id]);
    $this->assertDatabaseMissing(User::class, ['id' => $other->id]);
});

test('the selected role persists when creating a user', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'Nuevo Admin',
            'email' => 'nuevo-admin@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas(User::class, [
        'email' => 'nuevo-admin@example.com',
        'role' => 'admin',
    ]);
});

test('admins can change the role of another user', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->create();

    $this->actingAs($admin);

    Livewire::test(EditUser::class, ['record' => $student->id])
        ->fillForm(['role' => 'admin'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($student->refresh()->role)->toBe('admin');
});

test('users who created catalog entries cannot be deleted', function () {
    $admin = User::factory()->admin()->create();
    $creator = User::factory()->create();
    University::factory()->create(['created_by' => $creator->id]);

    expect($admin->can('delete', $creator))->toBeFalse();

    $this->actingAs($admin);

    Livewire::test(ListUsers::class)
        ->assertTableActionHidden(DeleteAction::class, $creator)
        ->callTableBulkAction(DeleteBulkAction::class, [$creator->id]);

    $this->assertDatabaseHas(User::class, ['id' => $creator->id]);
});
