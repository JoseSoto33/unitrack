<?php

use App\Livewire\ProfileEdit;
use App\Models\University;
use App\Models\User;
use Livewire\Livewire;

test('students can set their university from the catalog', function () {
    $student = User::factory()->create();
    $university = University::factory()->create();

    $this->actingAs($student);

    Livewire::test(ProfileEdit::class)
        ->set('university_id', (string) $university->id)
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas(User::class, [
        'id' => $student->id,
        'university_id' => $university->id,
    ]);
});

test('an unknown university is rejected', function () {
    $student = User::factory()->create();

    $this->actingAs($student);

    Livewire::test(ProfileEdit::class)
        ->set('university_id', '999999')
        ->call('save')
        ->assertHasErrors(['university_id']);
});

test('students can clear their university', function () {
    $university = University::factory()->create();
    $student = User::factory()->create(['university_id' => $university->id]);

    $this->actingAs($student);

    Livewire::test(ProfileEdit::class)
        ->set('university_id', '')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas(User::class, [
        'id' => $student->id,
        'university_id' => null,
    ]);
});
