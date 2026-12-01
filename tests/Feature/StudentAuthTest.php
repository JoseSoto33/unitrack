<?php

use App\Enums\Sex;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\ProfileEdit;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('registration creates a student user and authenticates', function () {
    Livewire::test(Register::class)
        ->set('name', 'Ana Pérez')
        ->set('email', 'ana@example.com')
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123')
        ->call('register')
        ->assertRedirect(route('profile'));

    $user = User::query()->where('email', 'ana@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->role)->toBe('student')
        ->and(Auth::id())->toBe($user->id);
});

test('registration requires a unique email and confirmed password', function () {
    User::factory()->create(['email' => 'ana@example.com']);

    Livewire::test(Register::class)
        ->set('name', 'Ana')
        ->set('email', 'ana@example.com')
        ->set('password', 'password123')
        ->set('password_confirmation', 'other12345')
        ->call('register')
        ->assertHasErrors(['email', 'password']);
});

test('login authenticates with valid credentials', function () {
    $user = User::factory()->create();

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login')
        ->assertRedirect(route('dashboard'));

    expect(Auth::id())->toBe($user->id);
});

test('login rejects wrong credentials', function () {
    $user = User::factory()->create();

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'wrong-password')
        ->call('login')
        ->assertHasErrors(['email'])
        ->assertNoRedirect();

    expect(Auth::check())->toBeFalse();
});

test('authenticated users are redirected away from guest pages', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/login')->assertRedirect();
});

test('guests are redirected from the profile to login', function () {
    $this->get('/profile')->assertRedirect(route('login'));
});

test('profile updates only the own record', function () {
    $user = User::factory()->create();
    $other = User::factory()->create(['name' => 'Other']);

    $this->actingAs($user);

    Livewire::test(ProfileEdit::class)
        ->set('name', 'Ana Actualizada')
        ->set('last_name', 'Pérez')
        ->set('national_id', 'V12345678')
        ->set('bio', 'Estudiante de ingeniería.')
        ->set('sex', Sex::Female->value)
        ->call('save')
        ->assertHasNoErrors();

    $user->refresh();
    $other->refresh();

    expect($user->name)->toBe('Ana Actualizada')
        ->and($user->last_name)->toBe('Pérez')
        ->and($user->national_id)->toBe('V12345678')
        ->and($user->sex)->toBe(Sex::Female)
        ->and($other->name)->toBe('Other');
});

test('national id must be unique across users', function () {
    $user = User::factory()->create();
    User::factory()->create(['national_id' => 'V12345678']);

    $this->actingAs($user);

    Livewire::test(ProfileEdit::class)
        ->set('national_id', 'V12345678')
        ->call('save')
        ->assertHasErrors(['national_id']);
});

test('avatar upload stores the image on the public disk', function () {
    Storage::fake('public');

    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test(ProfileEdit::class)
        ->set('avatar', UploadedFile::fake()->image('avatar.jpg'))
        ->call('save')
        ->assertHasNoErrors();

    $user->refresh();

    expect($user->avatar)->not->toBeNull();
    Storage::disk('public')->assertExists($user->avatar);
});

test('logout invalidates the session', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $this->post('/logout')->assertRedirect(route('login'));

    expect(Auth::check())->toBeFalse();
});
