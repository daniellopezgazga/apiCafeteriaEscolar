<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('clientes')->insert([
            'nombre' => 'Ana Martínez Peña',
            'telefono' => '9711000001',
            'tipo' => 'alumno',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('clientes')->insert([
            'nombre' => 'Luis Hernández Núñez',
            'telefono' => '9711000002',
            'tipo' => 'alumno',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('clientes')->insert([
            'nombre' => 'Carla Ñáñez Ruiz',
            'telefono' => '9711000003',
            'tipo' => 'docente',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}
