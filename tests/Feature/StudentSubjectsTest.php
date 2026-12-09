<?php

use App\Enums\SubjectModality;
use App\Enums\SubjectStatus;
use App\Livewire\StudentSubjects;
use App\Models\Activity;
use App\Models\Period;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Livewire;

test('guests are redirected from subjects to login', function () {
    $this->get('/subjects')->assertRedirect(route('login'));
});

test('the sidebar shows the subjects option', function () {
    $student = User::factory()->create();

    $this->actingAs($student);

    $this->get('/subjects')
        ->assertOk()
        ->assertSee('Materias');
});

test('students see only their own subjects', function () {
    $student = User::factory()->create();
    $other = User::factory()->create();
    $ownPeriod = Period::factory()->for($student)->create();
    $foreignPeriod = Period::factory()->for($other)->create();
    $own = Subject::factory()->for($ownPeriod)->create(['name' => 'Materia Propia']);
    $foreign = Subject::factory()->for($foreignPeriod)->create(['name' => 'Materia Ajena']);

    $this->actingAs($student);

    $this->get('/subjects')
        ->assertOk()
        ->assertSee('Materia Propia')
        ->assertSee('wire:key="subject-'.$own->id.'"', false)
        ->assertDontSee('wire:key="subject-'.$foreign->id.'"', false);
});

test('students can register a subject in their own period', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();

    $this->actingAs($student);

    Livewire::test(StudentSubjects::class)
        ->set('period_id', (string) $period->id)
        ->set('name', 'Cálculo')
        ->set('professor', 'Dr. Ramos')
        ->set('credits', '4')
        ->set('modality', SubjectModality::InPerson->value)
        ->set('max_grade', '20')
        ->set('min_passing_grade', '10')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas(Subject::class, [
        'period_id' => $period->id,
        'name' => 'Cálculo',
        'credits' => 4,
        'status' => 'pending',
    ]);
});

test('a subject cannot be registered in a period of another user', function () {
    $student = User::factory()->create();
    $other = User::factory()->create();
    $foreignPeriod = Period::factory()->for($other)->create();

    $this->actingAs($student);

    Livewire::test(StudentSubjects::class)
        ->set('period_id', (string) $foreignPeriod->id)
        ->set('name', 'Cálculo')
        ->set('credits', '4')
        ->set('modality', SubjectModality::InPerson->value)
        ->set('max_grade', '20')
        ->set('min_passing_grade', '10')
        ->call('save')
        ->assertHasErrors(['period_id']);
});

test('the minimum passing grade cannot exceed the max grade', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();

    $this->actingAs($student);

    Livewire::test(StudentSubjects::class)
        ->set('period_id', (string) $period->id)
        ->set('name', 'Cálculo')
        ->set('credits', '4')
        ->set('modality', SubjectModality::InPerson->value)
        ->set('max_grade', '20')
        ->set('min_passing_grade', '25')
        ->call('save')
        ->assertHasErrors(['min_passing_grade']);
});

test('the final grade cannot exceed the max grade', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();

    $this->actingAs($student);

    Livewire::test(StudentSubjects::class)
        ->set('period_id', (string) $period->id)
        ->set('name', 'Cálculo')
        ->set('credits', '4')
        ->set('modality', SubjectModality::InPerson->value)
        ->set('max_grade', '20')
        ->set('min_passing_grade', '10')
        ->set('final_grade', '25')
        ->call('save')
        ->assertHasErrors(['final_grade']);
});

test('recording the final grade sets the status automatically', function (string $expectedStatus, string $grade) {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();

    $this->actingAs($student);

    Livewire::test(StudentSubjects::class)
        ->set('period_id', (string) $period->id)
        ->set('name', 'Cálculo')
        ->set('credits', '4')
        ->set('modality', SubjectModality::InPerson->value)
        ->set('max_grade', '20')
        ->set('min_passing_grade', '10')
        ->set('final_grade', $grade)
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas(Subject::class, [
        'period_id' => $period->id,
        'name' => 'Cálculo',
        'status' => $expectedStatus,
    ]);
})->with([
    'passed' => ['passed', '15'],
    'failed' => ['failed', '8'],
]);

test('lowering the scale below existing activity grades is rejected', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create(['max_grade' => 20]);
    Activity::factory()->for($student)->for($subject)->graded(15)->create();

    $this->actingAs($student);

    Livewire::test(StudentSubjects::class)
        ->call('edit', $subject->id)
        ->set('max_grade', '10')
        ->call('save')
        ->assertHasErrors(['max_grade']);
});

test('a zero final grade is preserved and marks the subject failed', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();

    $this->actingAs($student);

    Livewire::test(StudentSubjects::class)
        ->set('period_id', (string) $period->id)
        ->set('name', 'Cálculo')
        ->set('credits', '4')
        ->set('modality', SubjectModality::InPerson->value)
        ->set('max_grade', '20')
        ->set('min_passing_grade', '10')
        ->set('final_grade', '0')
        ->call('save')
        ->assertHasNoErrors();

    $subject = Subject::query()->where('period_id', $period->id)->firstOrFail();

    expect((float) $subject->final_grade)->toBe(0.0)
        ->and($subject->status)->toBe(SubjectStatus::Failed);
});

test('the status cannot be overridden manually when a final grade exists', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->graded(15)->create();

    $this->actingAs($student);

    Livewire::test(StudentSubjects::class)
        ->call('edit', $subject->id)
        ->set('status', 'failed')
        ->call('save')
        ->assertHasNoErrors();

    expect($subject->fresh()->status)->toBe(SubjectStatus::Passed);
});

test('students can update their own subject', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create(['name' => 'Cálculo']);

    $this->actingAs($student);

    Livewire::test(StudentSubjects::class)
        ->call('edit', $subject->id)
        ->set('name', 'Cálculo II')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas(Subject::class, [
        'id' => $subject->id,
        'name' => 'Cálculo II',
    ]);
});

test('students can delete their own subject', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();

    $this->actingAs($student);

    Livewire::test(StudentSubjects::class)
        ->call('delete', $subject->id);

    $this->assertDatabaseMissing(Subject::class, ['id' => $subject->id]);
});

test('students cannot manage subjects of other users', function () {
    $student = User::factory()->create();
    $other = User::factory()->create();
    $foreignPeriod = Period::factory()->for($other)->create();
    $foreign = Subject::factory()->for($foreignPeriod)->create();

    $this->actingAs($student);
    $this->withoutExceptionHandling();

    expect(fn () => Livewire::test(StudentSubjects::class)->call('edit', $foreign->id))
        ->toThrow(ModelNotFoundException::class);

    expect(fn () => Livewire::test(StudentSubjects::class)->call('delete', $foreign->id))
        ->toThrow(ModelNotFoundException::class);

    $this->assertDatabaseHas(Subject::class, ['id' => $foreign->id]);
});
