<?php

use App\Filament\Resources\Careers\Pages\ListCareers;
use App\Filament\Resources\Universities\Pages\ListUniversities;
use App\Models\Career;
use App\Models\Period;
use App\Models\University;
use App\Models\User;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Database\QueryException;
use Livewire\Livewire;

test('a career with periods cannot be deleted', function () {
    $admin = User::factory()->admin()->create();
    $career = Career::factory()->create();
    Period::factory()->for($career)->create();

    expect($admin->can('delete', $career))->toBeFalse();
});

test('a career with enrolled students cannot be deleted', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->create();
    $career = Career::factory()->create();
    $student->careers()->attach($career->id);

    expect($admin->can('delete', $career))->toBeFalse();
});

test('a university with careers cannot be deleted', function () {
    $admin = User::factory()->admin()->create();
    $university = University::factory()->create();
    $university->careers()->attach(Career::factory()->create()->id);

    expect($admin->can('delete', $university))->toBeFalse();
});

test('a career offered by universities cannot be deleted', function () {
    $admin = User::factory()->admin()->create();
    $career = Career::factory()->create();
    $career->universities()->attach(University::factory()->create()->id);

    expect($admin->can('delete', $career))->toBeFalse();
});

test('a university with affiliated users cannot be deleted', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->create();
    $university = University::factory()->create();
    $student->universities()->attach($university->id);

    expect($admin->can('delete', $university))->toBeFalse();
});

test('an unreferenced career can be deleted', function () {
    $admin = User::factory()->admin()->create();
    $career = Career::factory()->create();

    expect($admin->can('delete', $career))->toBeTrue();
});

test('an unreferenced university can be deleted', function () {
    $admin = User::factory()->admin()->create();
    $university = University::factory()->create();

    expect($admin->can('delete', $university))->toBeTrue();
});

test('the database rejects deleting a career with periods', function () {
    $career = Career::factory()->create();
    Period::factory()->for($career)->create();

    expect(fn () => $career->delete())->toThrow(QueryException::class);

    $this->assertDatabaseHas(Career::class, ['id' => $career->id]);
});

test('bulk deletion keeps careers with student history', function () {
    $admin = User::factory()->admin()->create();
    $protected = Career::factory()->create();
    Period::factory()->for($protected)->create();
    $deletable = Career::factory()->create();

    $this->actingAs($admin);

    Livewire::test(ListCareers::class)
        ->callTableBulkAction(DeleteBulkAction::class, [$protected->id, $deletable->id]);

    $this->assertDatabaseHas(Career::class, ['id' => $protected->id]);
    $this->assertDatabaseMissing(Career::class, ['id' => $deletable->id]);
});

test('bulk deletion keeps universities with careers', function () {
    $admin = User::factory()->admin()->create();
    $protected = University::factory()->create();
    $protected->careers()->attach(Career::factory()->create()->id);
    $deletable = University::factory()->create();

    $this->actingAs($admin);

    Livewire::test(ListUniversities::class)
        ->callTableBulkAction(DeleteBulkAction::class, [$protected->id, $deletable->id]);

    $this->assertDatabaseHas(University::class, ['id' => $protected->id]);
    $this->assertDatabaseMissing(University::class, ['id' => $deletable->id]);
});

test('a university with profile students cannot be deleted', function () {
    $admin = User::factory()->admin()->create();
    $university = University::factory()->create();
    User::factory()->create(['university_id' => $university->id]);

    expect($admin->can('delete', $university))->toBeFalse();
});

test('the database rejects deleting a university with profile students', function () {
    $university = University::factory()->create();
    User::factory()->create(['university_id' => $university->id]);

    expect(fn () => $university->delete())->toThrow(QueryException::class);

    $this->assertDatabaseHas(University::class, ['id' => $university->id]);
});
