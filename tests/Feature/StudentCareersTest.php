<?php

use App\Livewire\StudentCareers;
use App\Models\Career;
use App\Models\University;
use App\Models\User;
use Livewire\Livewire;

test('guests are redirected from careers to login', function () {
    $this->get('/careers')->assertRedirect(route('login'));
});

test('the sidebar shows the student options', function () {
    $student = User::factory()->create();

    $this->actingAs($student);

    $this->get('/careers')
        ->assertOk()
        ->assertSee('Dashboard')
        ->assertSee('Carreras')
        ->assertSee('Perfil');
});

test('students see only their own enrollments', function () {
    $student = User::factory()->create();
    $other = User::factory()->create();
    $university = University::factory()->create();
    $ownCareer = Career::factory()->create(['title' => 'Carrera Propia']);
    $foreignCareer = Career::factory()->create(['title' => 'Carrera Ajena']);
    $student->careers()->attach($ownCareer->id, ['university_id' => $university->id]);
    $other->careers()->attach($foreignCareer->id, ['university_id' => $university->id]);

    $this->actingAs($student);

    $this->get('/careers')
        ->assertOk()
        ->assertSee('Carrera Propia')
        ->assertSee('wire:key="enrollment-'.$ownCareer->id.'"', false)
        ->assertDontSee('wire:key="enrollment-'.$foreignCareer->id.'"', false);
});

test('enrolling creates the pivot with university and in progress status', function () {
    $student = User::factory()->create();
    $university = University::factory()->create();
    $career = Career::factory()->create();
    $university->careers()->attach($career->id);

    $this->actingAs($student);

    Livewire::test(StudentCareers::class)
        ->set('university_id', (string) $university->id)
        ->set('career_id', (string) $career->id)
        ->set('started_at', '2026-01-15')
        ->call('enroll')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('career_user', [
        'user_id' => $student->id,
        'career_id' => $career->id,
        'university_id' => $university->id,
        'status' => 'in_progress',
        'started_at' => '2026-01-15',
    ]);
});

test('a career not offered by the university is rejected', function () {
    $student = User::factory()->create();
    $university = University::factory()->create();
    $career = Career::factory()->create();

    $this->actingAs($student);

    Livewire::test(StudentCareers::class)
        ->set('university_id', (string) $university->id)
        ->set('career_id', (string) $career->id)
        ->call('enroll')
        ->assertHasErrors(['career_id']);
});

test('the same career cannot be enrolled twice at the same university', function () {
    $student = User::factory()->create();
    $university = University::factory()->create();
    $career = Career::factory()->create();
    $university->careers()->attach($career->id);
    $student->careers()->attach($career->id, ['university_id' => $university->id]);

    $this->actingAs($student);

    Livewire::test(StudentCareers::class)
        ->set('university_id', (string) $university->id)
        ->set('career_id', (string) $career->id)
        ->call('enroll')
        ->assertHasErrors(['career_id']);
});

test('students can update the status and dates of their enrollment', function () {
    $student = User::factory()->create();
    $university = University::factory()->create();
    $career = Career::factory()->create();
    $student->careers()->attach($career->id, ['university_id' => $university->id]);

    $this->actingAs($student);

    Livewire::test(StudentCareers::class)
        ->call('edit', $career->id)
        ->set('status', 'graduated')
        ->set('edit_started_at', '2022-01-15')
        ->set('edit_finished_at', '2026-06-30')
        ->call('update')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('career_user', [
        'user_id' => $student->id,
        'career_id' => $career->id,
        'status' => 'graduated',
        'started_at' => '2022-01-15',
        'finished_at' => '2026-06-30',
    ]);
});

test('the finish date cannot be before the start date', function () {
    $student = User::factory()->create();
    $career = Career::factory()->create();
    $student->careers()->attach($career->id);

    $this->actingAs($student);

    Livewire::test(StudentCareers::class)
        ->call('edit', $career->id)
        ->set('status', 'in_progress')
        ->set('edit_started_at', '2026-06-01')
        ->set('edit_finished_at', '2026-01-01')
        ->call('update')
        ->assertHasErrors(['edit_finished_at']);
});

test('a finish date without a start date is accepted', function () {
    $student = User::factory()->create();
    $career = Career::factory()->create();
    $student->careers()->attach($career->id);

    $this->actingAs($student);

    Livewire::test(StudentCareers::class)
        ->call('edit', $career->id)
        ->set('status', 'graduated')
        ->set('edit_started_at', '')
        ->set('edit_finished_at', '2026-06-30')
        ->call('update')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('career_user', [
        'user_id' => $student->id,
        'career_id' => $career->id,
        'started_at' => null,
        'finished_at' => '2026-06-30',
    ]);
});

test('students can withdraw from their enrollment', function () {
    $student = User::factory()->create();
    $career = Career::factory()->create();
    $student->careers()->attach($career->id);

    $this->actingAs($student);

    Livewire::test(StudentCareers::class)
        ->call('withdraw', $career->id);

    $this->assertDatabaseMissing('career_user', [
        'user_id' => $student->id,
        'career_id' => $career->id,
    ]);
});
