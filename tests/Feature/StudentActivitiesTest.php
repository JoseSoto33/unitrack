<?php

use App\Enums\ActivityModality;
use App\Enums\ActivityType;
use App\Livewire\StudentActivities;
use App\Models\Activity;
use App\Models\Period;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Livewire;

test('guests are redirected from activities to login', function () {
    $this->get('/activities')->assertRedirect(route('login'));
});

test('the sidebar shows the activities option', function () {
    $student = User::factory()->create();

    $this->actingAs($student);

    $this->get('/activities')
        ->assertOk()
        ->assertSee('Actividades');
});

test('students see only their own activities', function () {
    $student = User::factory()->create();
    $other = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();
    $own = Activity::factory()->for($student)->for($subject)->create(['title' => 'Actividad Propia']);
    $foreign = Activity::factory()->for($other)->create(['title' => 'Actividad Ajena']);

    $this->actingAs($student);

    $this->get('/activities')
        ->assertOk()
        ->assertSee('Actividad Propia')
        ->assertSee('wire:key="activity-'.$own->id.'"', false)
        ->assertDontSee('wire:key="activity-'.$foreign->id.'"', false);
});

test('students can register an activity with a derived net value', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create(['max_grade' => 20]);

    $this->actingAs($student);

    Livewire::test(StudentActivities::class)
        ->set('subject_id', (string) $subject->id)
        ->set('title', 'Quiz 1')
        ->set('type', ActivityType::Quiz->value)
        ->set('modality', ActivityModality::Individual->value)
        ->set('assigned_on', '2026-01-10')
        ->set('due_at', '2026-01-20T23:59')
        ->set('percentage', '25')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas(Activity::class, [
        'user_id' => $student->id,
        'subject_id' => $subject->id,
        'title' => 'Quiz 1',
        'percentage' => 25,
        'net_value' => 5,
    ]);
});

test('an activity cannot be registered in a subject of another user', function () {
    $student = User::factory()->create();
    $other = User::factory()->create();
    $foreignPeriod = Period::factory()->for($other)->create();
    $foreignSubject = Subject::factory()->for($foreignPeriod)->create();

    $this->actingAs($student);

    Livewire::test(StudentActivities::class)
        ->set('subject_id', (string) $foreignSubject->id)
        ->set('title', 'Quiz 1')
        ->set('type', ActivityType::Quiz->value)
        ->set('modality', ActivityModality::Individual->value)
        ->set('assigned_on', '2026-01-10')
        ->set('due_at', '2026-01-20T23:59')
        ->set('percentage', '25')
        ->call('save')
        ->assertHasErrors(['subject_id']);
});

test('the due date cannot be before the assigned date', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();

    $this->actingAs($student);

    Livewire::test(StudentActivities::class)
        ->set('subject_id', (string) $subject->id)
        ->set('title', 'Quiz 1')
        ->set('type', ActivityType::Quiz->value)
        ->set('modality', ActivityModality::Individual->value)
        ->set('assigned_on', '2026-01-20')
        ->set('due_at', '2026-01-10T10:00')
        ->set('percentage', '25')
        ->call('save')
        ->assertHasErrors(['due_at']);
});

test('the sum of percentages per subject cannot exceed 100', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();
    Activity::factory()->for($student)->for($subject)->create(['percentage' => 60]);

    $this->actingAs($student);

    Livewire::test(StudentActivities::class)
        ->set('subject_id', (string) $subject->id)
        ->set('title', 'Quiz 2')
        ->set('type', ActivityType::Quiz->value)
        ->set('modality', ActivityModality::Individual->value)
        ->set('assigned_on', '2026-01-10')
        ->set('due_at', '2026-01-20T23:59')
        ->set('percentage', '50')
        ->call('save')
        ->assertHasErrors(['percentage']);
});

test('editing an activity excludes its own percentage from the sum', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();
    $activity = Activity::factory()->for($student)->for($subject)->create(['percentage' => 60]);

    $this->actingAs($student);

    Livewire::test(StudentActivities::class)
        ->call('edit', $activity->id)
        ->set('percentage', '70')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas(Activity::class, [
        'id' => $activity->id,
        'percentage' => 70,
    ]);
});

test('the grade cannot exceed the subject max grade', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create(['max_grade' => 20]);

    $this->actingAs($student);

    Livewire::test(StudentActivities::class)
        ->set('subject_id', (string) $subject->id)
        ->set('title', 'Quiz 1')
        ->set('type', ActivityType::Quiz->value)
        ->set('modality', ActivityModality::Individual->value)
        ->set('assigned_on', '2026-01-10')
        ->set('due_at', '2026-01-20T23:59')
        ->set('percentage', '25')
        ->set('grade', '25')
        ->call('save')
        ->assertHasErrors(['grade']);
});

test('a zero grade is preserved', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create(['max_grade' => 20]);

    $this->actingAs($student);

    Livewire::test(StudentActivities::class)
        ->set('subject_id', (string) $subject->id)
        ->set('title', 'Quiz 1')
        ->set('type', ActivityType::Quiz->value)
        ->set('modality', ActivityModality::Individual->value)
        ->set('assigned_on', '2026-01-10')
        ->set('due_at', '2026-01-20T23:59')
        ->set('percentage', '25')
        ->set('grade', '0')
        ->call('save')
        ->assertHasNoErrors();

    $activity = Activity::query()->where('subject_id', $subject->id)->firstOrFail();

    expect((float) $activity->grade)->toBe(0.0);
});

test('students can update their own activity', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();
    $activity = Activity::factory()->for($student)->for($subject)->create(['title' => 'Quiz 1']);

    $this->actingAs($student);

    Livewire::test(StudentActivities::class)
        ->call('edit', $activity->id)
        ->set('title', 'Quiz 2')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas(Activity::class, [
        'id' => $activity->id,
        'title' => 'Quiz 2',
    ]);
});

test('students can delete their own activity', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();
    $activity = Activity::factory()->for($student)->for($subject)->create();

    $this->actingAs($student);

    Livewire::test(StudentActivities::class)
        ->call('delete', $activity->id);

    $this->assertDatabaseMissing(Activity::class, ['id' => $activity->id]);
});

test('students cannot manage activities of other users', function () {
    $student = User::factory()->create();
    $other = User::factory()->create();
    $foreign = Activity::factory()->for($other)->create();

    $this->actingAs($student);
    $this->withoutExceptionHandling();

    expect(fn () => Livewire::test(StudentActivities::class)->call('edit', $foreign->id))
        ->toThrow(ModelNotFoundException::class);

    expect(fn () => Livewire::test(StudentActivities::class)->call('delete', $foreign->id))
        ->toThrow(ModelNotFoundException::class);

    $this->assertDatabaseHas(Activity::class, ['id' => $foreign->id]);
});
