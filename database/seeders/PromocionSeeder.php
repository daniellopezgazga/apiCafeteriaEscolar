<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PromocionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('promociones')->insert([
            'titulo' => 'Combo torta y refresco',
            'descripcion' => 'Llévate una torta y un refresco con descuento durante toda la semana.',
            'fecha' => '2026-11-09',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('promociones')->insert([
            'titulo' => 'Café a mitad de precio',
            'descripcion' => 'Todos los cafés a mitad de precio antes de las 9:00 de la mañana.',
            'fecha' => '2026-11-10',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('promociones')->insert([
            'titulo' => 'Menú del día',
            'descripcion' => 'Hoy el menú del día incluye sopa, guisado y agua fresca.',
            'fecha' => '2026-11-11',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}
