<?php

use App\Filament\Widgets\AcademicStatsWidget;
use App\Filament\Widgets\ActivitiesTrendWidget;
use App\Filament\Widgets\DeliveryStatusWidget;
use App\Filament\Widgets\ProfileSummaryWidget;
use App\Filament\Widgets\RecentActivitiesWidget;
use App\Models\Activity;
use App\Models\Period;
use App\Models\Subject;
use App\Models\User;
use Livewire\Livewire;

test('admins see the redesigned dashboard', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    $this->get('/admin')
        ->assertOk()
        ->assertSee('Actividades recientes')
        ->assertSee('Promedio general')
        ->assertSee($admin->name);
});

test('students cannot see the dashboard', function () {
    $student = User::factory()->create();

    $this->actingAs($student)->get('/admin')->assertForbidden();
});

test('the stats widget renders the academic counters', function () {
    $admin = User::factory()->admin()->create();
    $period = Period::factory()->for($admin)->create();
    Subject::factory()->for($period)->count(2)->create();
    Activity::factory()->for($admin)->create(['due_at' => now()->addDays(3)]);
    Activity::factory()->for($admin)->create(['due_at' => now()->subDays(3)]);

    $this->actingAs($admin);

    Livewire::test(AcademicStatsWidget::class)
        ->assertSee('Materias')
        ->assertSee('Pendientes')
        ->assertSee('Vencidas');
});

test('the chart widgets render', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    Livewire::test(ActivitiesTrendWidget::class)->assertOk();
    Livewire::test(DeliveryStatusWidget::class)->assertOk();
});

test('the recent activities table shows only own activities', function () {
    $admin = User::factory()->admin()->create();
    $own = Activity::factory()->for($admin)->count(2)->create();
    $foreign = Activity::factory()->count(2)->create();

    $this->actingAs($admin);

    Livewire::test(RecentActivitiesWidget::class)
        ->assertCanSeeTableRecords($own)
        ->assertCanNotSeeTableRecords($foreign);
});

test('the profile widget shows the user and the grade average', function () {
    $admin = User::factory()->admin()->create();
    $period = Period::factory()->for($admin)->create();
    Subject::factory()->for($period)->create(['max_grade' => 20, 'final_grade' => 15]);

    $this->actingAs($admin);

    Livewire::test(ProfileSummaryWidget::class)
        ->assertSee($admin->name)
        ->assertSee($admin->email)
        ->assertSee('Promedio general')
        ->assertSee('75.00');
});
