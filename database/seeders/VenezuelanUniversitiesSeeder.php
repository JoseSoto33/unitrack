<?php

namespace Database\Seeders;

use App\Enums\CareerModality;
use App\Enums\UniversityType;
use App\Models\Career;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class VenezuelanUniversitiesSeeder extends Seeder
{
    /**
     * @var array<string, string>
     */
    private const MPPEU_TYPES = [
        'Autónoma' => 'autonomous',
        'Experimental' => 'experimental',
        'Privada' => 'private',
        'Politécnica' => 'polytechnic',
        'Tecnológica' => 'technological',
        'Instituto Universitario' => 'institute',
        'Colegio Universitario' => 'college',
        'Otro' => 'other',
    ];

    /**
     * @var array<string, string>
     */
    private const SQL_TYPES = [
        'Pública Autónoma' => 'autonomous',
        'Pública Experimental' => 'experimental',
        'Privada' => 'private',
    ];

    /**
     * Ubicación, web y carreras curadas para las universidades más conocidas;
     * se combinan con la oferta académica del portal MPPEU.
     *
     * @var array<string, array{location: string, website: string, careers: list<string>}>
     */
    private const SUPPLEMENT = [
        'UCV' => [
            'location' => 'Caracas',
            'website' => 'https://www.ucv.ve',
            'careers' => [
                'Medicina', 'Enfermería', 'Odontología', 'Farmacia', 'Bioanálisis', 'Veterinaria',
                'Ingeniería Civil', 'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería Química',
                'Ingeniería de Petróleo', 'Ingeniería de Telecomunicaciones', 'Computación',
                'Arquitectura', 'Urbanismo', 'Derecho', 'Psicología', 'Economía', 'Administración',
                'Contaduría Pública', 'Comunicación Social', 'Educación', 'Biología', 'Física', 'Química', 'Matemáticas',
            ],
        ],
        'USB' => [
            'location' => 'Caracas',
            'website' => 'https://www.usb.ve',
            'careers' => [
                'Ingeniería de Computación', 'Ingeniería Electrónica', 'Ingeniería Mecánica', 'Ingeniería Química',
                'Ingeniería de Materiales', 'Ingeniería de Producción', 'Ingeniería Geofísica', 'Ingeniería de Telecomunicaciones',
                'Arquitectura', 'Urbanismo', 'Biología', 'Química', 'Física', 'Matemáticas',
            ],
        ],
        'UCAB' => [
            'location' => 'Caracas',
            'website' => 'https://www.ucab.edu.ve',
            'careers' => [
                'Derecho', 'Psicología', 'Comunicación Social', 'Administración', 'Contaduría Pública', 'Economía',
                'Relaciones Industriales', 'Ingeniería Civil', 'Ingeniería Informática', 'Ingeniería Industrial',
                'Ingeniería de Telecomunicaciones', 'Arquitectura', 'Educación', 'Filosofía', 'Letras', 'Enfermería',
            ],
        ],
        'LUZ' => [
            'location' => 'Maracaibo',
            'website' => 'https://www.luz.ve',
            'careers' => [
                'Medicina', 'Odontología', 'Veterinaria', 'Enfermería', 'Bioanálisis',
                'Ingeniería Civil', 'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería Química',
                'Ingeniería de Petróleo', 'Ingeniería en Computación', 'Derecho', 'Administración',
                'Contaduría Pública', 'Economía', 'Educación', 'Arquitectura', 'Agronomía', 'Zootecnia',
            ],
        ],
        'UC' => [
            'location' => 'Valencia',
            'website' => 'https://www.uc.edu.ve',
            'careers' => [
                'Medicina', 'Odontología', 'Bioanálisis',
                'Ingeniería Civil', 'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería Química',
                'Ingeniería Industrial', 'Computación', 'Derecho', 'Administración', 'Contaduría Pública',
                'Economía', 'Educación',
            ],
        ],
        'UCLA' => [
            'location' => 'Barquisimeto',
            'website' => 'https://www.ucla.edu.ve',
            'careers' => [
                'Medicina', 'Veterinaria', 'Agronomía', 'Ingeniería en Informática', 'Ingeniería Agroindustrial',
                'Administración', 'Contaduría Pública',
            ],
        ],
        'ULA' => [
            'location' => 'Mérida',
            'website' => 'https://www.ula.ve',
            'careers' => [
                'Medicina', 'Odontología', 'Farmacia', 'Bioanálisis', 'Enfermería',
                'Ingeniería Civil', 'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería Química',
                'Ingeniería de Sistemas', 'Ingeniería Forestal', 'Derecho', 'Economía', 'Administración',
                'Contaduría Pública', 'Educación', 'Biología', 'Física', 'Química', 'Matemáticas',
            ],
        ],
        'UDO' => [
            'location' => 'Cumaná',
            'website' => 'https://www.udo.edu.ve',
            'careers' => [
                'Ingeniería de Sistemas', 'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería de Petróleo',
                'Biología', 'Administración', 'Contaduría Pública', 'Enfermería',
            ],
        ],
        'UNET' => [
            'location' => 'San Cristóbal',
            'website' => 'https://www.unet.edu.ve',
            'careers' => [
                'Ingeniería Civil', 'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería Industrial',
                'Ingeniería Informática', 'Ingeniería de Telecomunicaciones',
            ],
        ],
        'UNEXPO' => [
            'location' => 'Barquisimeto',
            'website' => 'https://www.unexpo.edu.ve',
            'careers' => [
                'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería Industrial', 'Ingeniería Química',
                'Ingeniería Metalúrgica',
            ],
        ],
        'UNA' => [
            'location' => 'Caracas',
            'website' => 'https://www.una.edu.ve',
            'careers' => [
                'Administración', 'Contaduría Pública', 'Ingeniería de Sistemas', 'Ingeniería Industrial',
            ],
        ],
        'UPEL' => [
            'location' => 'Caracas',
            'website' => 'https://www.upel.edu.ve',
            'careers' => [
                'Educación Preescolar', 'Educación Básica', 'Educación Especial', 'Educación Física',
                'Castellano y Literatura', 'Matemáticas', 'Inglés',
            ],
        ],
        'UNIMET' => [
            'location' => 'Caracas',
            'website' => 'https://www.unimet.edu.ve',
            'careers' => [
                'Ingeniería Civil', 'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería Industrial',
                'Ingeniería de Sistemas', 'Administración', 'Contaduría Pública', 'Economía', 'Derecho', 'Psicología',
            ],
        ],
        'UAM' => [
            'location' => 'Valencia',
            'website' => 'https://www.uam.edu.ve',
            'careers' => [
                'Derecho', 'Administración', 'Contaduría Pública', 'Ingeniería Industrial', 'Odontología', 'Bioanálisis',
            ],
        ],
        'UJAP' => [
            'location' => 'Valencia',
            'website' => 'https://www.ujap.edu.ve',
            'careers' => [
                'Derecho', 'Administración', 'Contaduría Pública', 'Psicología', 'Ingeniería Industrial',
            ],
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::query()->where('role', 'admin')->first();

        if ($admin === null) {
            throw new RuntimeException('No existe un usuario administrador. Ejecuta primero DatabaseSeeder (php artisan db:seed) antes de sembrar los catálogos.');
        }

        $contents = file_get_contents(__DIR__.'/data/mppeu_universities.json');

        if ($contents === false) {
            throw new RuntimeException('No se pudo leer database/seeders/data/mppeu_universities.json.');
        }

        $institutions = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($institutions)) {
            throw new RuntimeException('El archivo de datos del MPPEU no tiene el formato esperado.');
        }

        $sql = require __DIR__.'/data/sql_universities.php';

        $sqlByName = [];

        foreach ($sql['universities'] as $university) {
            $sqlByName[mb_strtolower(trim($university['name']))] = $university;
        }

        $universities = [];

        foreach ($institutions as $institution) {
            if (! is_array($institution) || ! isset($institution['acronym'], $institution['name'], $institution['type'])) {
                continue;
            }

            $name = (string) $institution['name'];
            $key = mb_strtolower(trim($name));
            $acronym = (string) $institution['acronym'];
            $supplement = self::SUPPLEMENT[$acronym] ?? null;
            $overlay = $sqlByName[$key] ?? null;

            $universities[$key] = University::query()->firstOrCreate(
                ['name' => $name],
                [
                    'acronym' => $acronym,
                    'type' => $overlay !== null
                        ? (self::SQL_TYPES[$overlay['tipo']] ?? UniversityType::Other->value)
                        : (self::MPPEU_TYPES[(string) $institution['type']] ?? UniversityType::Other->value),
                    'location' => $overlay !== null ? $overlay['ciudad_sede'].', '.$overlay['estado'] : ($supplement['location'] ?? null),
                    'website' => $supplement['website'] ?? null,
                    'created_by' => $admin->id,
                ],
            );
        }

        foreach ($sql['universities'] as $university) {
            $key = mb_strtolower(trim($university['name']));

            if (isset($universities[$key])) {
                continue;
            }

            $universities[$key] = University::query()->firstOrCreate(
                ['name' => $university['name']],
                [
                    'acronym' => $university['acronym'],
                    'type' => self::SQL_TYPES[$university['tipo']] ?? UniversityType::Other->value,
                    'location' => $university['ciudad_sede'].', '.$university['estado'],
                    'created_by' => $admin->id,
                ],
            );
        }

        $careers = [];

        foreach ($sql['careers'] as $career) {
            $careers[$career['nombre']] = Career::query()->firstOrCreate(
                ['title' => $career['nombre']],
                [
                    'area_conocimiento' => $career['area_conocimiento'],
                    'grado_academico' => $career['grado_academico'],
                    'created_by' => $admin->id,
                ],
            );
        }

        $link = function (University $university, string $title) use (&$careers, $admin): void {
            $career = $careers[$title] ??= Career::query()->firstOrCreate(['title' => $title], ['created_by' => $admin->id]);

            $university->careers()->syncWithoutDetaching([$career->id => ['modality' => CareerModality::InPerson->value]]);
        };

        foreach ($institutions as $institution) {
            if (! is_array($institution) || ! isset($institution['name'], $institution['acronym'])) {
                continue;
            }

            $university = $universities[mb_strtolower(trim((string) $institution['name']))] ?? null;

            if ($university === null) {
                continue;
            }

            $titles = is_array($institution['careers'] ?? null) ? $institution['careers'] : [];
            $titles = array_merge($titles, self::SUPPLEMENT[(string) $institution['acronym']]['careers'] ?? []);

            foreach (array_unique($titles) as $title) {
                $link($university, (string) $title);
            }
        }

        foreach ($sql['links'] as $group) {
            $university = University::query()->where('acronym', $group['acronym'])->first();

            if ($university === null) {
                continue;
            }

            foreach ($group['careers'] as $title) {
                $link($university, $title);
            }
        }
    }
}
