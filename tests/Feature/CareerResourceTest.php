<?php

use App\Filament\Resources\Careers\Pages\CreateCareer;
use App\Filament\Resources\Careers\Pages\EditCareer;
use App\Filament\Resources\Careers\Pages\ListCareers;
use App\Models\Career;
use App\Models\University;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Livewire\Livewire;

test('admins can list careers', function () {
    $admin = User::factory()->admin()->create();
    $careers = Career::factory()->count(3)->create();

    $this->actingAs($admin);

    Livewire::test(ListCareers::class)
        ->assertCanSeeTableRecords($careers);
});

test('students cannot list careers', function () {
    $student = User::factory()->create();

    $this->actingAs($student);

    Livewire::test(ListCareers::class)->assertForbidden();
});

test('admins can create a career with universities', function () {
    $admin = User::factory()->admin()->create();
    $university = University::factory()->create();

    $this->actingAs($admin);

    Livewire::test(CreateCareer::class)
        ->fillForm([
            'title' => 'Ingeniería Informática',
            'universities' => [$university->id],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $career = Career::query()->where('title', 'Ingeniería Informática')->firstOrFail();

    expect($career->created_by)->toBe($admin->id);

    $this->assertDatabaseHas('career_university', [
        'career_id' => $career->id,
        'university_id' => $university->id,
        'modality' => 'presencial',
    ]);
});

test('career creation requires a title', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    Livewire::test(CreateCareer::class)
        ->fillForm(['title' => null])
        ->call('create')
        ->assertHasFormErrors(['title' => 'required']);
});

test('career title must be unique globally', function () {
    $admin = User::factory()->admin()->create();
    $university = University::factory()->create();
    $otherUniversity = University::factory()->create();
    Career::factory()->create(['title' => 'Medicina']);

    $this->actingAs($admin);

    Livewire::test(CreateCareer::class)
        ->fillForm([
            'title' => 'Medicina',
            'universities' => [$otherUniversity->id],
        ])
        ->call('create')
        ->assertHasFormErrors(['title' => 'unique']);
});

test('admins can link a career to several universities', function () {
    $admin = User::factory()->admin()->create();
    $career = Career::factory()->create();
    $universityA = University::factory()->create();
    $universityB = University::factory()->create();

    $this->actingAs($admin);

    Livewire::test(EditCareer::class, ['record' => $career->id])
        ->fillForm(['universities' => [$universityA->id, $universityB->id]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($career->universities()->count())->toBe(2);
});

test('students cannot create careers', function () {
    $student = User::factory()->create();

    $this->actingAs($student);

    Livewire::test(CreateCareer::class)->assertForbidden();
});

test('admins can edit a career', function () {
    $admin = User::factory()->admin()->create();
    $career = Career::factory()->create();

    $this->actingAs($admin);

    Livewire::test(EditCareer::class, ['record' => $career->id])
        ->fillForm(['title' => 'Medicina'])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas(Career::class, [
        'id' => $career->id,
        'title' => 'Medicina',
    ]);
});

test('students cannot edit careers', function () {
    $student = User::factory()->create();
    $career = Career::factory()->create();

    $this->actingAs($student);

    Livewire::test(EditCareer::class, ['record' => $career->id])->assertForbidden();
});

test('admins can delete a career', function () {
    $admin = User::factory()->admin()->create();
    $career = Career::factory()->create();

    $this->actingAs($admin);

    Livewire::test(EditCareer::class, ['record' => $career->id])
        ->callAction(DeleteAction::class);

    $this->assertDatabaseMissing(Career::class, ['id' => $career->id]);
});
