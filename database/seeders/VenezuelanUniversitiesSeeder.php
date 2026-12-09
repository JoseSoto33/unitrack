<?php

namespace Database\Seeders;

use App\Models\Career;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class VenezuelanUniversitiesSeeder extends Seeder
{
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

        foreach ($institutions as $institution) {
            if (! is_array($institution) || ! isset($institution['acronym'], $institution['name'])) {
                continue;
            }

            $acronym = (string) $institution['acronym'];
            $supplement = self::SUPPLEMENT[$acronym] ?? null;

            $university = University::query()->firstOrCreate(
                ['name' => (string) $institution['name']],
                [
                    'acronym' => $acronym,
                    'location' => $supplement['location'] ?? null,
                    'website' => $supplement['website'] ?? null,
                    'created_by' => $admin->id,
                ],
            );

            $careers = is_array($institution['careers'] ?? null) ? $institution['careers'] : [];

            if ($supplement !== null) {
                $careers = array_merge($careers, $supplement['careers']);
            }

            foreach (array_unique($careers) as $title) {
                Career::query()->firstOrCreate(
                    ['university_id' => $university->id, 'title' => (string) $title],
                    ['created_by' => $admin->id],
                );
            }
        }
    }
}
