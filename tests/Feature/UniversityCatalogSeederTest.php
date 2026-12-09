<?php

use App\Models\Career;
use App\Models\University;
use Database\Seeders\VenezuelanUniversitiesSeeder;

test('the seeder populates venezuelan universities and their careers', function () {
    $this->seed(VenezuelanUniversitiesSeeder::class);

    expect(University::query()->count())->toBeGreaterThanOrEqual(15)
        ->and(Career::query()->count())->toBeGreaterThan(100);

    $ucv = University::query()->where('acronym', 'UCV')->firstOrFail();

    $this->assertDatabaseHas(Career::class, [
        'university_id' => $ucv->id,
        'title' => 'Medicina',
    ]);
});

test('the seeder is idempotent', function () {
    $this->seed(VenezuelanUniversitiesSeeder::class);

    $universities = University::query()->count();
    $careers = Career::query()->count();

    $this->seed(VenezuelanUniversitiesSeeder::class);

    expect(University::query()->count())->toBe($universities)
        ->and(Career::query()->count())->toBe($careers);
});
