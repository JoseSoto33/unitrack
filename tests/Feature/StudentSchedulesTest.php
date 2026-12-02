<?php

use App\Enums\DayOfWeek;
use App\Enums\SubjectModality;
use App\Livewire\StudentSchedules;
use App\Models\ClassDay;
use App\Models\Period;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\TimeRange;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Livewire;

test('guests are redirected from schedules to login', function () {
    $this->get('/schedules')->assertRedirect(route('login'));
});

test('the sidebar shows the schedules option', function () {
    $student = User::factory()->create();

    $this->actingAs($student);

    $this->get('/schedules')
        ->assertOk()
        ->assertSee('Horarios');
});

test('the grid tab renders the weekly matrix by default', function () {
    $student = User::factory()->create();

    $this->actingAs($student);

    $this->get('/schedules')
        ->assertOk()
        ->assertSee('Cuadro de horario')
        ->assertSee('wire:name="schedule-grid"', false)
        ->assertSee('No hay bloques de horario en este período.');
});

test('students see only their own schedules in the list tab', function () {
    $student = User::factory()->create();
    $other = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();
    $own = Schedule::factory()->for($student)->for($subject)->create();
    $foreign = Schedule::factory()->for($other)->create();

    $this->actingAs($student);

    Livewire::test(StudentSchedules::class)
        ->set('tab', 'list')
        ->assertSee('wire:key="schedule-'.$own->id.'"', false)
        ->assertDontSee('wire:key="schedule-'.$foreign->id.'"', false);
});

test('students can register a schedule with days and ranges', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();

    $this->actingAs($student);

    Livewire::test(StudentSchedules::class)
        ->set('subject_id', (string) $subject->id)
        ->set('classDays.0.day_of_week', (string) DayOfWeek::Monday->value)
        ->set('classDays.0.modality', SubjectModality::InPerson->value)
        ->set('classDays.0.timeRanges.0.starts_at', '09:00')
        ->set('classDays.0.timeRanges.0.ends_at', '10:30')
        ->call('save')
        ->assertHasNoErrors();

    $schedule = Schedule::query()->where('subject_id', $subject->id)->firstOrFail();

    expect($schedule->user_id)->toBe($student->id);

    $this->assertDatabaseHas(ClassDay::class, [
        'schedule_id' => $schedule->id,
        'day_of_week' => DayOfWeek::Monday->value,
        'modality' => SubjectModality::InPerson->value,
    ]);

    $this->assertDatabaseHas(TimeRange::class, [
        'starts_at' => '09:00',
        'ends_at' => '10:30',
    ]);
});

test('a schedule cannot be registered in a subject of another user', function () {
    $student = User::factory()->create();
    $other = User::factory()->create();
    $foreignPeriod = Period::factory()->for($other)->create();
    $foreignSubject = Subject::factory()->for($foreignPeriod)->create();

    $this->actingAs($student);

    Livewire::test(StudentSchedules::class)
        ->set('subject_id', (string) $foreignSubject->id)
        ->set('classDays.0.day_of_week', (string) DayOfWeek::Monday->value)
        ->set('classDays.0.modality', SubjectModality::InPerson->value)
        ->set('classDays.0.timeRanges.0.starts_at', '09:00')
        ->set('classDays.0.timeRanges.0.ends_at', '10:00')
        ->call('save')
        ->assertHasErrors(['subject_id']);
});

test('the same weekday cannot be repeated', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();

    $this->actingAs($student);

    Livewire::test(StudentSchedules::class)
        ->set('subject_id', (string) $subject->id)
        ->set('classDays.0.day_of_week', (string) DayOfWeek::Monday->value)
        ->set('classDays.0.modality', SubjectModality::InPerson->value)
        ->set('classDays.0.timeRanges.0.starts_at', '09:00')
        ->set('classDays.0.timeRanges.0.ends_at', '10:00')
        ->call('addClassDay')
        ->set('classDays.1.day_of_week', (string) DayOfWeek::Monday->value)
        ->set('classDays.1.modality', SubjectModality::Online->value)
        ->set('classDays.1.timeRanges.0.starts_at', '11:00')
        ->set('classDays.1.timeRanges.0.ends_at', '12:00')
        ->call('save')
        ->assertHasErrors(['classDays']);
});

test('a range shorter than 30 minutes is rejected', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();

    $this->actingAs($student);

    Livewire::test(StudentSchedules::class)
        ->set('subject_id', (string) $subject->id)
        ->set('classDays.0.day_of_week', (string) DayOfWeek::Monday->value)
        ->set('classDays.0.modality', SubjectModality::InPerson->value)
        ->set('classDays.0.timeRanges.0.starts_at', '09:00')
        ->set('classDays.0.timeRanges.0.ends_at', '09:15')
        ->call('save')
        ->assertHasErrors(['classDays.0.timeRanges']);
});

test('a range ending before it starts is rejected', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();

    $this->actingAs($student);

    Livewire::test(StudentSchedules::class)
        ->set('subject_id', (string) $subject->id)
        ->set('classDays.0.day_of_week', (string) DayOfWeek::Monday->value)
        ->set('classDays.0.modality', SubjectModality::InPerson->value)
        ->set('classDays.0.timeRanges.0.starts_at', '10:00')
        ->set('classDays.0.timeRanges.0.ends_at', '09:00')
        ->call('save')
        ->assertHasErrors(['classDays.0.timeRanges']);
});

test('ranges of the same day cannot overlap', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();

    $this->actingAs($student);

    Livewire::test(StudentSchedules::class)
        ->set('subject_id', (string) $subject->id)
        ->set('classDays.0.day_of_week', (string) DayOfWeek::Monday->value)
        ->set('classDays.0.modality', SubjectModality::InPerson->value)
        ->set('classDays.0.timeRanges.0.starts_at', '09:00')
        ->set('classDays.0.timeRanges.0.ends_at', '10:00')
        ->call('addTimeRange', 0)
        ->set('classDays.0.timeRanges.1.starts_at', '09:30')
        ->set('classDays.0.timeRanges.1.ends_at', '10:30')
        ->call('save')
        ->assertHasErrors(['classDays.0.timeRanges']);
});

test('a range cannot overlap another subject of the same day and period', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subjectA = Subject::factory()->for($period)->create();
    $subjectB = Subject::factory()->for($period)->create();
    $schedule = Schedule::factory()->for($student)->for($subjectA)->create();
    $classDay = ClassDay::factory()->for($schedule)->create(['day_of_week' => DayOfWeek::Monday, 'modality' => SubjectModality::InPerson]);
    TimeRange::factory()->for($classDay)->create(['starts_at' => '09:00', 'ends_at' => '10:00']);

    $this->actingAs($student);

    Livewire::test(StudentSchedules::class)
        ->set('subject_id', (string) $subjectB->id)
        ->set('classDays.0.day_of_week', (string) DayOfWeek::Monday->value)
        ->set('classDays.0.modality', SubjectModality::InPerson->value)
        ->set('classDays.0.timeRanges.0.starts_at', '09:30')
        ->set('classDays.0.timeRanges.0.ends_at', '10:30')
        ->call('save')
        ->assertHasErrors(['classDays.0.timeRanges']);
});

test('adjacent ranges of different subjects are allowed', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subjectA = Subject::factory()->for($period)->create();
    $subjectB = Subject::factory()->for($period)->create();
    $schedule = Schedule::factory()->for($student)->for($subjectA)->create();
    $classDay = ClassDay::factory()->for($schedule)->create(['day_of_week' => DayOfWeek::Monday, 'modality' => SubjectModality::InPerson]);
    TimeRange::factory()->for($classDay)->create(['starts_at' => '09:00', 'ends_at' => '10:00']);

    $this->actingAs($student);

    Livewire::test(StudentSchedules::class)
        ->set('subject_id', (string) $subjectB->id)
        ->set('classDays.0.day_of_week', (string) DayOfWeek::Monday->value)
        ->set('classDays.0.modality', SubjectModality::InPerson->value)
        ->set('classDays.0.timeRanges.0.starts_at', '10:00')
        ->set('classDays.0.timeRanges.0.ends_at', '11:00')
        ->call('save')
        ->assertHasNoErrors();
});

test('editing a schedule replaces its days and ranges', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();
    $schedule = Schedule::factory()->for($student)->for($subject)->create();
    $classDay = ClassDay::factory()->for($schedule)->create(['day_of_week' => DayOfWeek::Monday, 'modality' => SubjectModality::InPerson]);
    TimeRange::factory()->for($classDay)->create(['starts_at' => '07:00', 'ends_at' => '08:00']);

    $this->actingAs($student);

    Livewire::test(StudentSchedules::class)
        ->call('edit', $schedule->id)
        ->set('classDays.0.day_of_week', (string) DayOfWeek::Tuesday->value)
        ->set('classDays.0.timeRanges.0.starts_at', '10:00')
        ->set('classDays.0.timeRanges.0.ends_at', '11:00')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas(ClassDay::class, [
        'schedule_id' => $schedule->id,
        'day_of_week' => DayOfWeek::Tuesday->value,
    ]);
    $this->assertDatabaseMissing(ClassDay::class, [
        'schedule_id' => $schedule->id,
        'day_of_week' => DayOfWeek::Monday->value,
    ]);
    $this->assertDatabaseHas(TimeRange::class, [
        'starts_at' => '10:00',
        'ends_at' => '11:00',
    ]);
});

test('deleting a schedule cascades its days and ranges', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();
    $schedule = Schedule::factory()->for($student)->for($subject)->create();
    $classDay = ClassDay::factory()->for($schedule)->create(['day_of_week' => DayOfWeek::Monday]);
    $range = TimeRange::factory()->for($classDay)->create();

    $this->actingAs($student);

    Livewire::test(StudentSchedules::class)
        ->call('delete', $schedule->id);

    $this->assertDatabaseMissing(Schedule::class, ['id' => $schedule->id]);
    $this->assertDatabaseMissing(ClassDay::class, ['id' => $classDay->id]);
    $this->assertDatabaseMissing(TimeRange::class, ['id' => $range->id]);
});

test('students cannot manage schedules of other users', function () {
    $student = User::factory()->create();
    $other = User::factory()->create();
    $foreign = Schedule::factory()->for($other)->create();

    $this->actingAs($student);
    $this->withoutExceptionHandling();

    expect(fn () => Livewire::test(StudentSchedules::class)->call('edit', $foreign->id))
        ->toThrow(ModelNotFoundException::class);

    expect(fn () => Livewire::test(StudentSchedules::class)->call('delete', $foreign->id))
        ->toThrow(ModelNotFoundException::class);

    $this->assertDatabaseHas(Schedule::class, ['id' => $foreign->id]);
});
