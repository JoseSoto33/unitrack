<?php

use App\Enums\DayOfWeek;
use App\Enums\SubjectModality;
use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Activities\Pages\CreateActivity;
use App\Filament\Resources\Careers\CareerResource;
use App\Filament\Resources\Careers\Pages\CreateCareer;
use App\Filament\Resources\Periods\Pages\CreatePeriod;
use App\Filament\Resources\Periods\PeriodResource;
use App\Filament\Resources\Schedules\Pages\CreateSchedule;
use App\Filament\Resources\Schedules\ScheduleResource;
use App\Filament\Resources\Subjects\Pages\CreateSubject;
use App\Filament\Resources\Subjects\SubjectResource;
use App\Filament\Resources\Universities\Pages\CreateUniversity;
use App\Filament\Resources\Universities\Pages\EditUniversity;
use App\Filament\Resources\Universities\UniversityResource;
use App\Models\Career;
use App\Models\Period;
use App\Models\Subject;
use App\Models\University;
use App\Models\User;
use Livewire\Livewire;

test('creating a university returns to the list', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    Livewire::test(CreateUniversity::class)
        ->fillForm(['name' => 'Universidad Central'])
        ->call('create')
        ->assertRedirect(UniversityResource::getUrl('index'));
});

test('creating a career returns to the list', function () {
    $admin = User::factory()->admin()->create();
    $university = University::factory()->create();

    $this->actingAs($admin);

    Livewire::test(CreateCareer::class)
        ->fillForm(['universities' => [$university->id], 'title' => 'Ingeniería'])
        ->call('create')
        ->assertRedirect(CareerResource::getUrl('index'));
});

test('creating a period returns to the list', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    Livewire::test(CreatePeriod::class)
        ->fillForm([
            'career_id' => Career::factory()->create()->id,
            'type' => 'semester',
            'number' => 1,
            'starts_on' => '2026-01-15',
            'ends_on' => '2026-06-30',
        ])
        ->call('create')
        ->assertRedirect(PeriodResource::getUrl('index'));
});

test('creating a subject returns to the list', function () {
    $admin = User::factory()->admin()->create();
    $period = Period::factory()->for($admin)->create();

    $this->actingAs($admin);

    Livewire::test(CreateSubject::class)
        ->fillForm([
            'period_id' => $period->id,
            'name' => 'Programación',
            'credits' => 4,
            'modality' => SubjectModality::InPerson->value,
            'max_grade' => 20,
            'min_passing_grade' => 10,
            'status' => 'pending',
        ])
        ->call('create')
        ->assertRedirect(SubjectResource::getUrl('index'));
});

test('creating an activity returns to the list tab', function () {
    $admin = User::factory()->admin()->create();
    $period = Period::factory()->for($admin)->create();
    $subject = Subject::factory()->for($period)->create();

    $this->actingAs($admin);

    Livewire::test(CreateActivity::class)
        ->fillForm([
            'subject_id' => $subject->id,
            'title' => 'Examen parcial',
            'type' => 'exam',
            'modality' => 'individual',
            'assigned_on' => '2026-02-01',
            'due_at' => '2026-02-15 23:59:00',
            'percentage' => 20,
        ])
        ->call('create')
        ->assertRedirect(ActivityResource::getUrl('index', ['view' => 'list']));
});

test('creating a schedule returns to the list tab', function () {
    $admin = User::factory()->admin()->create();
    $period = Period::factory()->for($admin)->create();
    $subject = Subject::factory()->for($period)->create();

    $this->actingAs($admin);

    Livewire::test(CreateSchedule::class)
        ->fillForm([
            'subject_id' => $subject->id,
            'classDays' => [
                [
                    'day_of_week' => DayOfWeek::Monday->value,
                    'modality' => SubjectModality::InPerson->value,
                    'timeRanges' => [['starts_at' => '07:00', 'ends_at' => '08:00']],
                ],
            ],
        ])
        ->call('create')
        ->assertRedirect(ScheduleResource::getUrl('index', ['view' => 'list']));
});

test('editing a university returns to the list', function () {
    $admin = User::factory()->admin()->create();
    $university = University::factory()->create();

    $this->actingAs($admin);

    Livewire::test(EditUniversity::class, ['record' => $university->id])
        ->fillForm(['name' => 'Universidad Actualizada'])
        ->call('save')
        ->assertRedirect(UniversityResource::getUrl('index'));
});

test('create and create another stays on the form', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    Livewire::test(CreateUniversity::class)
        ->fillForm(['name' => 'Universidad Central'])
        ->call('createAnother')
        ->assertHasNoFormErrors()
        ->assertNoRedirect();
});
