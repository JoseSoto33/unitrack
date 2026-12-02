<?php

use App\Livewire\StudentCalendar;
use App\Models\Activity;
use App\Models\Period;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

test('guests are redirected from calendar to login', function () {
    $this->get('/calendar')->assertRedirect(route('login'));
});

test('the sidebar shows the calendar option', function () {
    $student = User::factory()->create();

    $this->actingAs($student);

    $this->get('/calendar')
        ->assertOk()
        ->assertSee('Calendario');
});

test('the month grid shows only own activities', function () {
    $this->travelTo(Carbon::create(2026, 6, 15));

    $student = User::factory()->create();
    $other = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();
    Activity::factory()->for($student)->for($subject)->create([
        'title' => 'Actividad Propia',
        'assigned_on' => '2026-06-01',
        'due_at' => '2026-06-20 10:00',
    ]);
    Activity::factory()->for($other)->create([
        'title' => 'Actividad Ajena',
        'assigned_on' => '2026-06-01',
        'due_at' => '2026-06-21 10:00',
    ]);

    $this->actingAs($student);

    $this->get('/calendar')
        ->assertOk()
        ->assertSee('Actividad Propia')
        ->assertDontSee('Actividad Ajena');
});

test('the subject filter narrows the calendar', function () {
    $this->travelTo(Carbon::create(2026, 6, 15));

    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subjectA = Subject::factory()->for($period)->create();
    $subjectB = Subject::factory()->for($period)->create();
    Activity::factory()->for($student)->for($subjectA)->create([
        'title' => 'Actividad de A',
        'assigned_on' => '2026-06-01',
        'due_at' => '2026-06-20 10:00',
    ]);
    Activity::factory()->for($student)->for($subjectB)->create([
        'title' => 'Actividad de B',
        'assigned_on' => '2026-06-01',
        'due_at' => '2026-06-21 10:00',
    ]);

    $this->actingAs($student);

    Livewire::test(StudentCalendar::class)
        ->set('subject_id', (string) $subjectA->id)
        ->assertSee('Actividad de A')
        ->assertDontSee('Actividad de B');
});

test('the delivery status filter shows only delivered activities', function () {
    $this->travelTo(Carbon::create(2026, 6, 15));

    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();
    Activity::factory()->for($student)->for($subject)->create([
        'title' => 'Actividad Entregada',
        'assigned_on' => '2026-06-01',
        'due_at' => '2026-06-20 10:00',
        'delivered_at' => '2026-06-10 09:00',
    ]);
    Activity::factory()->for($student)->for($subject)->create([
        'title' => 'Actividad Pendiente',
        'assigned_on' => '2026-06-01',
        'due_at' => '2026-06-25 10:00',
        'delivered_at' => null,
    ]);

    $this->actingAs($student);

    Livewire::test(StudentCalendar::class)
        ->set('status', 'delivered')
        ->assertSee('Actividad Entregada')
        ->assertDontSee('Actividad Pendiente');
});

test('selecting a day lists the activities due that day', function () {
    $this->travelTo(Carbon::create(2026, 6, 15));

    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();
    $own = Activity::factory()->for($student)->for($subject)->create([
        'assigned_on' => '2026-06-01',
        'due_at' => '2026-06-20 10:00',
    ]);
    $otherDay = Activity::factory()->for($student)->for($subject)->create([
        'assigned_on' => '2026-06-01',
        'due_at' => '2026-06-21 10:00',
    ]);

    $this->actingAs($student);

    Livewire::test(StudentCalendar::class)
        ->call('selectDay', '2026-06-20')
        ->assertSee('wire:key="day-activity-'.$own->id.'"', false)
        ->assertDontSee('wire:key="day-activity-'.$otherDay->id.'"', false);
});

test('selecting an activity shows its detail', function () {
    $this->travelTo(Carbon::create(2026, 6, 15));

    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();
    $activity = Activity::factory()->for($student)->for($subject)->create([
        'title' => 'Examen Final',
        'assigned_on' => '2026-06-01',
        'due_at' => '2026-06-20 10:00',
    ]);

    $this->actingAs($student);

    Livewire::test(StudentCalendar::class)
        ->call('selectActivity', $activity->id)
        ->assertSee('Detalle de actividad')
        ->assertSee('Examen Final')
        ->assertSee('Sin calificar');
});

test('students cannot open activities of other users', function () {
    $student = User::factory()->create();
    $other = User::factory()->create();
    $foreign = Activity::factory()->for($other)->create();

    $this->actingAs($student);
    $this->withoutExceptionHandling();

    expect(fn () => Livewire::test(StudentCalendar::class)->call('selectActivity', $foreign->id))
        ->toThrow(ModelNotFoundException::class);
});

test('month navigation shows activities of the next month', function () {
    $this->travelTo(Carbon::create(2026, 6, 15));

    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();
    $subject = Subject::factory()->for($period)->create();
    Activity::factory()->for($student)->for($subject)->create([
        'title' => 'Actividad de Julio',
        'assigned_on' => '2026-06-20',
        'due_at' => '2026-07-10 10:00',
    ]);

    $this->actingAs($student);

    Livewire::test(StudentCalendar::class)
        ->assertDontSee('Actividad de Julio')
        ->call('nextMonth')
        ->assertSee('Actividad de Julio');
});

test('advancing from the last day of a long month lands on the next month', function () {
    $this->travelTo(Carbon::create(2026, 1, 31));

    $student = User::factory()->create();

    $this->actingAs($student);

    Livewire::test(StudentCalendar::class)
        ->assertSet('currentMonth', '2026-01')
        ->call('nextMonth')
        ->assertSet('currentMonth', '2026-02');
});

test('going back from the last day of a long month lands on the previous month', function () {
    $this->travelTo(Carbon::create(2026, 3, 31));

    $student = User::factory()->create();

    $this->actingAs($student);

    Livewire::test(StudentCalendar::class)
        ->assertSet('currentMonth', '2026-03')
        ->call('previousMonth')
        ->assertSet('currentMonth', '2026-02');
});
