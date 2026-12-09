<?php

use App\Enums\UniversityType;
use App\Models\Career;
use App\Models\University;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\VenezuelanUniversitiesSeeder;
use Illuminate\Support\Facades\Hash;

test('the seeder populates venezuelan universities and their careers', function () {
    User::factory()->admin()->create();

    $this->seed(VenezuelanUniversitiesSeeder::class);

    expect(University::query()->count())->toBeGreaterThanOrEqual(173)
        ->and(Career::query()->count())->toBeGreaterThan(100);

    $ucv = University::query()->where('acronym', 'UCV')->firstOrFail();
    $medicina = Career::query()->where('title', 'Medicina')->firstOrFail();

    expect($ucv->type)->toBe(UniversityType::Autonomous)
        ->and($ucv->location)->toBe('Caracas, Distrito Capital')
        ->and($medicina->area_conocimiento)->toBe('Ciencias de la Salud');

    $this->assertDatabaseHas('career_university', [
        'career_id' => $medicina->id,
        'university_id' => $ucv->id,
        'modality' => 'presencial',
    ]);
});

test('the seeder is idempotent', function () {
    User::factory()->admin()->create();

    $this->seed(VenezuelanUniversitiesSeeder::class);

    $universities = University::query()->count();
    $careers = Career::query()->count();

    $this->seed(VenezuelanUniversitiesSeeder::class);

    expect(University::query()->count())->toBe($universities)
        ->and(Career::query()->count())->toBe($careers);
});

test('the catalog seeder requires an existing admin and creates no accounts', function () {
    expect(fn () => $this->seed(VenezuelanUniversitiesSeeder::class))
        ->toThrow(RuntimeException::class);

    expect(User::query()->count())->toBe(0);
});

test('the development admin password comes from configuration', function () {
    config(['app.seed_admin_password' => 'clave-segura-123']);

    $this->seed(DatabaseSeeder::class);

    $admin = User::query()->where('email', 'admin@unitrack.test')->firstOrFail();

    expect(Hash::check('clave-segura-123', $admin->password))->toBeTrue();
});
