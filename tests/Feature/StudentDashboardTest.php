<?php

use App\Livewire\StudentDashboard;
use App\Models\Activity;
use App\Models\Career;
use App\Models\Period;
use App\Models\Subject;
use App\Models\User;
use Livewire\Livewire;

test('guests are redirected from the student dashboard to login', function () {
    $this->get('/dashboard')->assertRedirect(route('login'));
});

test('students see their own dashboard data', function () {
    $student = User::factory()->create();
    $career = Career::factory()->create();
    $student->careers()->attach($career->id);
    $period = Period::factory()->for($student)->current()->create();
    Subject::factory()->for($period)->create();
    Activity::factory()->for($student)->create(['title' => 'Entrega propia', 'due_at' => now()->addDays(2)]);
    Activity::factory()->create(['title' => 'Entrega ajena', 'due_at' => now()->addDays(2)]);

    $this->actingAs($student);

    $this->get('/dashboard')
        ->assertOk()
        ->assertSee('Dashboard')
        ->assertSee('Entrega propia')
        ->assertDontSee('Entrega ajena');
});

test('admins can view their own student dashboard', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    $this->get('/dashboard')->assertOk();
});

test('the dashboard counters reflect own academic data', function () {
    $student = User::factory()->create();
    $career = Career::factory()->create();
    $student->careers()->attach($career->id);
    $period = Period::factory()->for($student)->current()->create();
    Subject::factory()->for($period)->count(2)->create();
    Activity::factory()->for($student)->create(['due_at' => now()->addDays(2)]);
    Activity::factory()->for($student)->create(['due_at' => now()->subDays(2)]);

    $this->actingAs($student);

    $stats = Livewire::test(StudentDashboard::class)->instance()->stats();

    expect($stats['careers'])->toBe(1)
        ->and($stats['activePeriods'])->toBe(1)
        ->and($stats['subjects'])->toBe(2)
        ->and($stats['pending'])->toBe(1)
        ->and($stats['overdue'])->toBe(1);
});

test('upcoming deliveries are ordered by due date', function () {
    $student = User::factory()->create();
    Activity::factory()->for($student)->create(['title' => 'Entrega tarde', 'due_at' => now()->addDays(5)]);
    Activity::factory()->for($student)->create(['title' => 'Entrega pronto', 'due_at' => now()->addDays(2)]);

    $this->actingAs($student);

    Livewire::test(StudentDashboard::class)
        ->assertSeeInOrder(['Entrega pronto', 'Entrega tarde']);
});

test('overdue activities are excluded from upcoming deliveries', function () {
    $student = User::factory()->create();
    Activity::factory()->for($student)->create(['title' => 'Entrega vencida', 'due_at' => now()->subDays(2)]);
    Activity::factory()->for($student)->create(['title' => 'Entrega futura', 'due_at' => now()->addDays(2)]);

    $this->actingAs($student);

    Livewire::test(StudentDashboard::class)
        ->assertSee('Entrega futura')
        ->assertDontSee('Entrega vencida');
});
