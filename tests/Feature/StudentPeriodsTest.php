<?php

use App\Enums\PeriodType;
use App\Livewire\StudentPeriods;
use App\Models\Career;
use App\Models\Period;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Livewire;

test('guests are redirected from periods to login', function () {
    $this->get('/periods')->assertRedirect(route('login'));
});

test('the sidebar shows the periods option', function () {
    $student = User::factory()->create();

    $this->actingAs($student);

    $this->get('/periods')
        ->assertOk()
        ->assertSee('Períodos');
});

test('students see only their own periods', function () {
    $student = User::factory()->create();
    $other = User::factory()->create();
    $ownCareer = Career::factory()->create(['title' => 'Carrera Propia']);
    $foreignCareer = Career::factory()->create(['title' => 'Carrera Ajena']);
    $own = Period::factory()->for($student)->for($ownCareer)->create();
    $foreign = Period::factory()->for($other)->for($foreignCareer)->create();

    $this->actingAs($student);

    $this->get('/periods')
        ->assertOk()
        ->assertSee('Carrera Propia')
        ->assertSee('wire:key="period-'.$own->id.'"', false)
        ->assertDontSee('wire:key="period-'.$foreign->id.'"', false);
});

test('students can register a period for an enrolled career', function () {
    $student = User::factory()->create();
    $career = Career::factory()->create();
    $student->careers()->attach($career->id);

    $this->actingAs($student);

    Livewire::test(StudentPeriods::class)
        ->set('career_id', (string) $career->id)
        ->set('type', PeriodType::Semester->value)
        ->set('number', '2')
        ->set('starts_on', '2026-01-15')
        ->set('ends_on', '2026-06-30')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas(Period::class, [
        'user_id' => $student->id,
        'career_id' => $career->id,
        'type' => PeriodType::Semester->value,
        'number' => 2,
        'is_current' => false,
    ]);
});

test('a period cannot be registered for a career the student is not enrolled in', function () {
    $student = User::factory()->create();
    $career = Career::factory()->create();

    $this->actingAs($student);

    Livewire::test(StudentPeriods::class)
        ->set('career_id', (string) $career->id)
        ->set('type', PeriodType::Semester->value)
        ->set('number', '1')
        ->set('starts_on', '2026-01-15')
        ->set('ends_on', '2026-06-30')
        ->call('save')
        ->assertHasErrors(['career_id']);
});

test('the period end date must be after the start date', function () {
    $student = User::factory()->create();
    $career = Career::factory()->create();
    $student->careers()->attach($career->id);

    $this->actingAs($student);

    Livewire::test(StudentPeriods::class)
        ->set('career_id', (string) $career->id)
        ->set('type', PeriodType::Semester->value)
        ->set('number', '1')
        ->set('starts_on', '2026-06-01')
        ->set('ends_on', '2026-01-01')
        ->call('save')
        ->assertHasErrors(['ends_on']);
});

test('saving a period as current persists the flag', function () {
    $student = User::factory()->create();
    $career = Career::factory()->create();
    $student->careers()->attach($career->id);

    $this->actingAs($student);

    Livewire::test(StudentPeriods::class)
        ->set('career_id', (string) $career->id)
        ->set('type', PeriodType::Annual->value)
        ->set('number', '1')
        ->set('starts_on', '2026-01-15')
        ->set('ends_on', '2026-12-15')
        ->set('is_current', true)
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas(Period::class, [
        'user_id' => $student->id,
        'career_id' => $career->id,
        'is_current' => true,
    ]);
});

test('students can update their own period', function () {
    $student = User::factory()->create();
    $career = Career::factory()->create();
    $student->careers()->attach($career->id);
    $period = Period::factory()->for($student)->for($career)->create([
        'type' => PeriodType::Semester,
        'number' => 1,
    ]);

    $this->actingAs($student);

    Livewire::test(StudentPeriods::class)
        ->call('edit', $period->id)
        ->set('type', PeriodType::Quarterly->value)
        ->set('number', '3')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas(Period::class, [
        'id' => $period->id,
        'type' => PeriodType::Quarterly->value,
        'number' => 3,
    ]);
});

test('a period can be edited after withdrawing from its career', function () {
    $student = User::factory()->create();
    $career = Career::factory()->create();
    $student->careers()->attach($career->id);
    $period = Period::factory()->for($student)->for($career)->create(['number' => 1]);
    $student->careers()->detach($career->id);

    $this->actingAs($student);

    Livewire::test(StudentPeriods::class)
        ->call('edit', $period->id)
        ->set('number', '2')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas(Period::class, [
        'id' => $period->id,
        'career_id' => $career->id,
        'number' => 2,
    ]);
});

test('editing a period still rejects careers the student is not enrolled in', function () {
    $student = User::factory()->create();
    $career = Career::factory()->create();
    $otherCareer = Career::factory()->create();
    $student->careers()->attach($career->id);
    $period = Period::factory()->for($student)->for($career)->create();

    $this->actingAs($student);

    Livewire::test(StudentPeriods::class)
        ->call('edit', $period->id)
        ->set('career_id', (string) $otherCareer->id)
        ->call('save')
        ->assertHasErrors(['career_id']);
});

test('students can delete their own period', function () {
    $student = User::factory()->create();
    $period = Period::factory()->for($student)->create();

    $this->actingAs($student);

    Livewire::test(StudentPeriods::class)
        ->call('delete', $period->id);

    $this->assertDatabaseMissing(Period::class, ['id' => $period->id]);
});

test('students cannot manage periods of other users', function () {
    $student = User::factory()->create();
    $other = User::factory()->create();
    $foreign = Period::factory()->for($other)->create();

    $this->actingAs($student);
    $this->withoutExceptionHandling();

    expect(fn () => Livewire::test(StudentPeriods::class)->call('edit', $foreign->id))
        ->toThrow(ModelNotFoundException::class);

    expect(fn () => Livewire::test(StudentPeriods::class)->call('delete', $foreign->id))
        ->toThrow(ModelNotFoundException::class);

    $this->assertDatabaseHas(Period::class, ['id' => $foreign->id]);
});
