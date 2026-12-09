<?php

namespace Database\Seeders;

use App\Models\Career;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Seeder;

class VenezuelanUniversitiesSeeder extends Seeder
{
    /**
     * Oferta académica curada desde conocimiento público; el administrador puede corregirla en el panel.
     *
     * @var list<array{name: string, acronym: string, location: string, website: string, careers: list<string>}>
     */
    private const UNIVERSITIES = [
        [
            'name' => 'Universidad Central de Venezuela',
            'acronym' => 'UCV',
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
        [
            'name' => 'Universidad Simón Bolívar',
            'acronym' => 'USB',
            'location' => 'Caracas',
            'website' => 'https://www.usb.ve',
            'careers' => [
                'Ingeniería de Computación', 'Ingeniería Electrónica', 'Ingeniería Mecánica', 'Ingeniería Química',
                'Ingeniería de Materiales', 'Ingeniería de Producción', 'Ingeniería Geofísica', 'Ingeniería de Telecomunicaciones',
                'Arquitectura', 'Urbanismo', 'Biología', 'Química', 'Física', 'Matemáticas',
            ],
        ],
        [
            'name' => 'Universidad Católica Andrés Bello',
            'acronym' => 'UCAB',
            'location' => 'Caracas',
            'website' => 'https://www.ucab.edu.ve',
            'careers' => [
                'Derecho', 'Psicología', 'Comunicación Social', 'Administración', 'Contaduría Pública', 'Economía',
                'Relaciones Industriales', 'Ingeniería Civil', 'Ingeniería Informática', 'Ingeniería Industrial',
                'Ingeniería de Telecomunicaciones', 'Arquitectura', 'Educación', 'Filosofía', 'Letras', 'Enfermería',
            ],
        ],
        [
            'name' => 'Universidad del Zulia',
            'acronym' => 'LUZ',
            'location' => 'Maracaibo',
            'website' => 'https://www.luz.ve',
            'careers' => [
                'Medicina', 'Odontología', 'Veterinaria', 'Enfermería', 'Bioanálisis',
                'Ingeniería Civil', 'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería Química',
                'Ingeniería de Petróleo', 'Ingeniería en Computación', 'Derecho', 'Administración',
                'Contaduría Pública', 'Economía', 'Educación', 'Arquitectura', 'Agronomía', 'Zootecnia',
            ],
        ],
        [
            'name' => 'Universidad de Carabobo',
            'acronym' => 'UC',
            'location' => 'Valencia',
            'website' => 'https://www.uc.edu.ve',
            'careers' => [
                'Medicina', 'Odontología', 'Bioanálisis',
                'Ingeniería Civil', 'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería Química',
                'Ingeniería Industrial', 'Computación', 'Derecho', 'Administración', 'Contaduría Pública',
                'Economía', 'Educación',
            ],
        ],
        [
            'name' => 'Universidad Centroccidental Lisandro Alvarado',
            'acronym' => 'UCLA',
            'location' => 'Barquisimeto',
            'website' => 'https://www.ucla.edu.ve',
            'careers' => [
                'Medicina', 'Veterinaria', 'Agronomía', 'Ingeniería en Informática', 'Ingeniería Agroindustrial',
                'Administración', 'Contaduría Pública',
            ],
        ],
        [
            'name' => 'Universidad de Los Andes',
            'acronym' => 'ULA',
            'location' => 'Mérida',
            'website' => 'https://www.ula.ve',
            'careers' => [
                'Medicina', 'Odontología', 'Farmacia', 'Bioanálisis', 'Enfermería',
                'Ingeniería Civil', 'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería Química',
                'Ingeniería de Sistemas', 'Ingeniería Forestal', 'Derecho', 'Economía', 'Administración',
                'Contaduría Pública', 'Educación', 'Biología', 'Física', 'Química', 'Matemáticas',
            ],
        ],
        [
            'name' => 'Universidad de Oriente',
            'acronym' => 'UDO',
            'location' => 'Cumaná',
            'website' => 'https://www.udo.edu.ve',
            'careers' => [
                'Ingeniería de Sistemas', 'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería de Petróleo',
                'Biología', 'Administración', 'Contaduría Pública', 'Enfermería',
            ],
        ],
        [
            'name' => 'Universidad Nacional Experimental del Táchira',
            'acronym' => 'UNET',
            'location' => 'San Cristóbal',
            'website' => 'https://www.unet.edu.ve',
            'careers' => [
                'Ingeniería Civil', 'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería Industrial',
                'Ingeniería Informática', 'Ingeniería de Telecomunicaciones',
            ],
        ],
        [
            'name' => 'Universidad Nacional Experimental Politécnica Antonio José de Sucre',
            'acronym' => 'UNEXPO',
            'location' => 'Barquisimeto',
            'website' => 'https://www.unexpo.edu.ve',
            'careers' => [
                'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería Industrial', 'Ingeniería Química',
                'Ingeniería Metalúrgica',
            ],
        ],
        [
            'name' => 'Universidad Nacional Abierta',
            'acronym' => 'UNA',
            'location' => 'Caracas',
            'website' => 'https://www.una.edu.ve',
            'careers' => [
                'Administración', 'Contaduría Pública', 'Ingeniería de Sistemas', 'Ingeniería Industrial',
            ],
        ],
        [
            'name' => 'Universidad Pedagógica Experimental Libertador',
            'acronym' => 'UPEL',
            'location' => 'Caracas',
            'website' => 'https://www.upel.edu.ve',
            'careers' => [
                'Educación Preescolar', 'Educación Básica', 'Educación Especial', 'Educación Física',
                'Castellano y Literatura', 'Matemáticas', 'Inglés',
            ],
        ],
        [
            'name' => 'Universidad Metropolitana',
            'acronym' => 'UNIMET',
            'location' => 'Caracas',
            'website' => 'https://www.unimet.edu.ve',
            'careers' => [
                'Ingeniería Civil', 'Ingeniería Eléctrica', 'Ingeniería Mecánica', 'Ingeniería Industrial',
                'Ingeniería de Sistemas', 'Administración', 'Contaduría Pública', 'Economía', 'Derecho', 'Psicología',
            ],
        ],
        [
            'name' => 'Universidad Arturo Michelena',
            'acronym' => 'UAM',
            'location' => 'Valencia',
            'website' => 'https://www.uam.edu.ve',
            'careers' => [
                'Derecho', 'Administración', 'Contaduría Pública', 'Ingeniería Industrial', 'Odontología', 'Bioanálisis',
            ],
        ],
        [
            'name' => 'Universidad José Antonio Páez',
            'acronym' => 'UJAP',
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
        $admin = User::query()->where('email', 'admin@unitrack.test')->first()
            ?? User::factory()->admin()->create(['name' => 'Admin', 'email' => 'admin@unitrack.test']);

        foreach (self::UNIVERSITIES as $data) {
            $university = University::query()->firstOrCreate(
                ['name' => $data['name']],
                [
                    'acronym' => $data['acronym'],
                    'location' => $data['location'],
                    'website' => $data['website'],
                    'created_by' => $admin->id,
                ],
            );

            foreach ($data['careers'] as $title) {
                Career::query()->firstOrCreate(
                    ['university_id' => $university->id, 'title' => $title],
                    ['created_by' => $admin->id],
                );
            }
        }
    }
}
