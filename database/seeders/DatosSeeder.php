<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('datos')->insert([
            [
                'nombre_empresa' => 'TechCorp',
                'numero_empleado' => 101,
                'ubicacion' => 'Av. Reforma 123',
                'ciudad' => 'Ciudad de México',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre_empresa' => 'InnovaSoft',
                'numero_empleado' => 202,
                'ubicacion' => 'Calle Hidalgo 45',
                'ciudad' => 'Guadalajara',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre_empresa' => 'Global Services',
                'numero_empleado' => 303,
                'ubicacion' => 'Av. Juárez 67',
                'ciudad' => 'Monterrey',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre_empresa' => 'NextGen',
                'numero_empleado' => 404,
                'ubicacion' => 'Blvd. Universitario 89',
                'ciudad' => 'Puebla',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre_empresa' => 'DataSystems',
                'numero_empleado' => 505,
                'ubicacion' => 'Calle Morelos 12',
                'ciudad' => 'Querétaro',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre_empresa' => 'MegaSoft',
                'numero_empleado' => 606,
                'ubicacion' => 'Calle Independencia 33',
                'ciudad' => 'Toluca',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre_empresa' => 'Smart Solutions',
                'numero_empleado' => 707,
                'ubicacion' => 'Av. Central 98',
                'ciudad' => 'León',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre_empresa' => 'CloudNet',
                'numero_empleado' => 808,
                'ubicacion' => 'Calle Juárez 120',
                'ciudad' => 'Mérida',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre_empresa' => 'ITFactory',
                'numero_empleado' => 909,
                'ubicacion' => 'Blvd. Insurgentes 77',
                'ciudad' => 'Tijuana',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre_empresa' => 'FutureTech',
                'numero_empleado' => 1001,
                'ubicacion' => 'Calle Reforma 56',
                'ciudad' => 'Cancún',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
