<?php

use App\Filament\Widgets\ProfileSummaryWidget;
use App\Models\Activity;
use App\Models\Period;
use App\Models\Subject;
use App\Models\User;
use Livewire\Livewire;

test('the general average uses recorded subject final grades normalized to 0-100', function () {
    $admin = User::factory()->admin()->create();
    $period = Period::factory()->for($admin)->create();
    Subject::factory()->for($period)->create(['max_grade' => 20, 'final_grade' => 15]);
    Subject::factory()->for($period)->create(['max_grade' => 100, 'final_grade' => 80]);
    Activity::factory()->for($admin)->create(['grade' => 5]);

    $this->actingAs($admin);

    Livewire::test(ProfileSummaryWidget::class)
        ->assertSee('77.50');
});

test('activity grades alone do not populate the general average', function () {
    $admin = User::factory()->admin()->create();
    Activity::factory()->for($admin)->create(['grade' => 18]);

    $this->actingAs($admin);

    Livewire::test(ProfileSummaryWidget::class)
        ->assertSee('—');
});
